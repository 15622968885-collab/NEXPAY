<?php
$verifycode = 1;
$login_limit_count = 5;
$login_limit_file = '@login.lock';

if(!function_exists("imagecreate") || !file_exists('code.php'))$verifycode=0;
include("../includes/common.php");

$admin_login_path_enabled = isset($conf['admin_login_path_enabled']) ? $conf['admin_login_path_enabled'] : '0';
$admin_login_path = isset($conf['admin_login_path']) ? trim($conf['admin_login_path']) : '';

$is_logout_request = isset($_GET['logout']);

if(!$is_logout_request && $admin_login_path_enabled == '1' && !empty($admin_login_path)){
    $current_script = basename($_SERVER['SCRIPT_NAME']);
    $request_path = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '';
    $request_uri = $_SERVER['REQUEST_URI'];
    $valid_access = false;
    if(preg_match('/\/' . preg_quote($admin_login_path, '/') . '(\.php)?/i', $request_uri)){
        $valid_access = true;
    }
    if(isset($_GET['path']) && $_GET['path'] === $admin_login_path){
        $valid_access = true;
    }
    if(!$valid_access){
        $clientip_check = real_ip($conf['ip_type'] ?? 2);
        $DB->insert('log', [
            'uid' => 0,
            'type' => '非法访问登录页',
            'date' => 'NOW()',
            'ip' => $clientip_check,
            'data' => '请求URI: ' . substr($request_uri, 0, 200)
        ]);
        http_response_code(404);
        echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>404 Not Found</title><style>body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;background:#f5f7fa;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0}.container{text-align:center;padding:40px;background:#fff;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.1);max-width:400px}h1{color:#f56c6c;font-size:72px;margin:0 0 10px}h2{color:#303133;font-size:24px;margin:0 0 20px}p{color:#909399;margin:0}</style></head><body><div class="container"><h1>404</h1><h2>页面不存在</h2><p>您访问的页面不存在或已被移除</p></div></body></html>';
        exit;
    }
}

use lib\SecurityToken;
use lib\AdminLoginLogger;
use lib\AdminSessionManager;

$securityToken = new SecurityToken();
$loginLogger = new AdminLoginLogger();
$sessionManager = new AdminSessionManager();

header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');

if(isset($_GET['act']) && $_GET['act']=='login'){
  if(!checkRefererHost())exit('{"code":403}');

  if(!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
      exit(json_encode(['code'=>-1,'msg'=>_elang('message.security_verify_failed')]));
  }

  if(isset($_SESSION['last_login_attempt']) && (time() - $_SESSION['last_login_attempt']) < 2) {
      exit(json_encode(['code'=>-1,'msg'=>_elang('message.request_too_frequent')]));
  }
  $_SESSION['last_login_attempt'] = time();

  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $code = trim($_POST['code'] ?? '');
  $enc_type = isset($_POST['enc']) ? $_POST['enc'] : '0';

  $username = substr($username, 0, 50);
  $password = substr($password, 0, 500);
  $username = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');

  if(empty($username) || empty($password)){
    exit(json_encode(['code'=>-1,'msg'=>_elang('message.username_password_empty')]));
  }

  if($verifycode==1){
    if(empty($_SESSION['vc_code']) || empty($code) || strtolower($code) != strtolower($_SESSION['vc_code'])){
      unset($_SESSION['vc_code']);
      $loginLogger->logLogin($username, 1, 0, _elang('message.captcha_error'));
      exit(json_encode(['code'=>-1,'msg'=>_elang('message.captcha_error'),'vcode'=>1]));
    }
    unset($_SESSION['vc_code']);
  }

  $errcount = $DB->getColumn("SELECT count(*) FROM `pre_log` WHERE `ip`=? AND `date`>DATE_SUB(NOW(),INTERVAL 1 DAY) AND `uid`=0 AND `type`='登录失败'", [$clientip]);

  if($errcount >= $login_limit_count && file_exists($login_limit_file)){
    $loginLogger->logLogin($username, 1, 0, _elang('message.multiple_failures_locked'));
    exit(json_encode(['code'=>-1,'msg'=>_elang('message.login_locked_msg'),'vcode'=>($verifycode==1?1:0)]));
  }

  if(!$sessionManager->isIpWhitelisted($clientip)){
    $loginLogger->logLogin($username, 1, 0, _elang('message.ip_not_whitelisted'));
    exit(json_encode(['code'=>-1,'msg'=>_elang('message.access_denied')]));
  }

  if($enc_type == '1'){
    $plain = '';
    $private_key = base64ToPem($conf['private_key'], 'PRIVATE KEY');
    $pkey = openssl_pkey_get_private($private_key);
    if(!$pkey || !openssl_private_decrypt(base64_decode($password), $plain, $pkey, OPENSSL_PKCS1_PADDING)){
      $DB->insert('log', ['uid'=>0, 'type'=>'密码解密失败', 'date'=>'NOW()', 'ip'=>$clientip]);
      $loginLogger->logLogin($username, 1, 0, _elang('message.password_decrypt_failed'));
      exit(json_encode(['code'=>-1,'msg'=>_elang('message.login_failed'),'vcode'=>($verifycode==1?1:0)]));
    }
    $password = $plain;
  }

  if($username == $conf['admin_user'] && md5($password) == $conf['admin_pwd']){
    if($securityToken->isEnabled()){
      $tokenInfo = $securityToken->getTokenInfo($username);
      if($tokenInfo && $tokenInfo['is_enabled'] == 1){
        $_SESSION['pending_admin_user'] = $username;
        $_SESSION['pending_admin_verified'] = true;
        $_SESSION['password_verified_time'] = time();
        $loginLogger->logLogin($username, 1, 1, _elang('message.password_verified_wait_token'));
        exit(json_encode(['code' => 2, 'msg' => _elang('login.security_token_required'), 'token_type' => $tokenInfo['token_type']]));
      }
    }

    $DB->insert('log', ['uid'=>0, 'type'=>'登录后台', 'date'=>'NOW()', 'ip'=>$clientip]);
    $loginLogger->logLogin($username, 1, 1, _elang('message.login_success'));

    $session = md5($username . $conf['admin_pwd'] . $password_hash);
    $expiretime = time() + 2592000;
    $token = authcode("{$username}\t{$session}\t{$expiretime}", 'ENCODE', SYS_KEY);

    $cookie_options = ['expires' => $expiretime, 'path' => '/', 'secure' => isset($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax'];
    if (PHP_VERSION_ID >= 70300) {
        setcookie("admin_token", $token, $cookie_options);
    } else {
        setcookie("admin_token", $token, $cookie_options['expires'], $cookie_options['path'], '', $cookie_options['secure'], $cookie_options['httponly']);
    }
    exit(json_encode(['code'=>0]));
  }else{
    $DB->insert('log', ['uid'=>0, 'type'=>'登录失败', 'date'=>'NOW()', 'ip'=>$clientip]);
    $loginLogger->logLogin($username, 1, 0, _elang('message.username_or_password_wrong'));
    usleep(500000);
    $errcount++;
    $retry_times = $login_limit_count - $errcount;
    if($retry_times < 0) $retry_times = 0;
    if($retry_times <= 0){
      @file_put_contents($login_limit_file, date('Y-m-d H:i:s') . " - IP: $clientip");
      exit(json_encode(['code'=>-1,'msg'=>_elang('message.login_locked_msg'),'vcode'=>($verifycode==1?1:0)]));
    }else{
      exit(json_encode(['code'=>-1,'msg'=>_elang('message.wrong_password_retry').$retry_times._elang('message.retry_times_suffix'),'vcode'=>($verifycode==1?1:0)]));
    }
  }
}elseif(isset($_GET['act']) && $_GET['act']=='verify_token'){
  if(!checkRefererHost())exit('{"code":403}');
  if(!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
      exit(json_encode(['code'=>-1,'msg'=>_elang('message.security_verify_failed')]));
  }
  if(!isset($_SESSION['pending_admin_user']) || !isset($_SESSION['pending_admin_verified']) || !$_SESSION['pending_admin_verified']){
    exit(json_encode(['code'=>-1,'msg'=>_elang('message.session_expired')]));
  }
  if(isset($_SESSION['password_verified_time']) && (time() - $_SESSION['password_verified_time']) > 300){
    unset($_SESSION['pending_admin_user']);
    unset($_SESSION['pending_admin_verified']);
    unset($_SESSION['password_verified_time']);
    exit(json_encode(['code'=>-1,'msg'=>_elang('message.verify_timeout')]));
  }
  $username = $_SESSION['pending_admin_user'];
  $securityTokenInput = trim($_POST['security_token'] ?? '');
  if(empty($securityTokenInput)){
    exit(json_encode(['code'=>-1,'msg'=>_elang('login.security_token_required')]));
  }
  $result = $securityToken->verifyToken($username, $securityTokenInput);
  if($result['success']){
    unset($_SESSION['pending_admin_user']);
    unset($_SESSION['pending_admin_verified']);
    unset($_SESSION['password_verified_time']);
    $DB->insert('log', ['uid'=>0, 'type'=>'登录后台', 'date'=>'NOW()', 'ip'=>$clientip]);
    $loginLogger->logLogin($username, 2, 1, _elang('message.token_verify_success'));
    $password = $conf['admin_pwd'];
    $session = md5($username . $password . $password_hash);
    $expiretime = time() + 2592000;
    $token = authcode("{$username}\t{$session}\t{$expiretime}", 'ENCODE', SYS_KEY);
    $cookie_options = ['expires' => $expiretime, 'path' => '/', 'secure' => isset($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax'];
    if (PHP_VERSION_ID >= 70300) {
        setcookie("admin_token", $token, $cookie_options);
    } else {
        setcookie("admin_token", $token, $cookie_options['expires'], $cookie_options['path'], '', $cookie_options['secure'], $cookie_options['httponly']);
    }
    exit(json_encode(['code'=>0]));
  }else{
    $loginLogger->logLogin($username, 2, 0, $result['message']);
    exit(json_encode(['code'=>-1,'msg'=>$result['message']]));
  }
}elseif(isset($_GET['logout'])){
  if(!checkRefererHost())exit();
  $loginLogger->logLogout(session_id());
  setcookie("admin_token", "", time() - 2592000, '/', '', isset($_SERVER['HTTPS']), true);
  session_destroy();
  $redirect_url = './login.php';
  if($admin_login_path_enabled == '1' && !empty($admin_login_path)){
      if(file_exists(__DIR__ . '/' . $admin_login_path . '.php')){
          $redirect_url = './' . $admin_login_path . '.php';
      }
  }
  exit("<script language='javascript'>window.location.href='" . $redirect_url . "';</script>");
}elseif($islogin==1){
  exit("<script language='javascript'>window.location.href='./index.php';</script>");
}

$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
$csrf_token = $_SESSION['csrf_token'];
$title=_elang('login.login_title');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title><?php echo _elang('login.system_name'); ?> <?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8')?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'PingFang SC', 'Microsoft YaHei', -apple-system, BlinkMacSystemFont, sans-serif;
      font-size: 14px;
      color: #303133;
      background: #ffffff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .login-card {
      width: 100%;
      max-width: 400px;
      background: #ffffff;
      padding: 48px 40px;
    }
    .login-header {
      text-align: center;
      margin-bottom: 40px;
    }
    .login-title {
      font-size: 24px;
      font-weight: 600;
      color: #1f1f1f;
      margin-bottom: 8px;
    }
    .login-subtitle {
      font-size: 14px;
      color: #8c8c8c;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .form-label {
      display: block;
      font-size: 14px;
      color: #1f1f1f;
      margin-bottom: 8px;
      font-weight: 500;
    }
    .input-wrapper {
      position: relative;
    }
    .input-wrapper i.prefix {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #bfbfbf;
      font-size: 18px;
    }
    .form-input {
      width: 100%;
      height: 44px;
      padding: 0 12px 0 40px;
      font-size: 14px;
      color: #1f1f1f;
      background: #ffffff;
      border: 1px solid #d9d9d9;
      border-radius: 6px;
      outline: none;
      transition: all 0.2s;
    }
    .form-input:hover {
      border-color: #1677ff;
    }
    .form-input:focus {
      border-color: #1677ff;
      box-shadow: 0 0 0 2px rgba(22, 119, 255, 0.1);
    }
    .form-input::placeholder {
      color: #bfbfbf;
    }
    .input-wrapper .toggle-pwd {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #bfbfbf;
      cursor: pointer;
      font-size: 18px;
      transition: color 0.2s;
    }
    .input-wrapper .toggle-pwd:hover {
      color: #8c8c8c;
    }
    .captcha-row {
      display: flex;
      gap: 12px;
    }
    .captcha-row .input-wrapper {
      flex: 1;
    }
    .captcha-row .captcha-img {
      width: 110px;
      height: 44px;
      border-radius: 6px;
      overflow: hidden;
      cursor: pointer;
      border: 1px solid #d9d9d9;
      transition: border-color 0.2s;
    }
    .captcha-row .captcha-img:hover {
      border-color: #1677ff;
    }
    .captcha-row .captcha-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .submit-btn {
      width: 100%;
      height: 44px;
      background: #1677ff;
      color: #ffffff;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    .submit-btn:hover {
      background: #4096ff;
    }
    .submit-btn:active {
      background: #0958d9;
    }
    .submit-btn:disabled {
      background: #1677ff;
      opacity: 0.65;
      cursor: not-allowed;
    }
    .submit-btn .spinner {
      width: 18px;
      height: 18px;
      border: 2px solid rgba(255,255,255,0.3);
      border-top-color: #ffffff;
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .error-msg {
      text-align: center;
      color: #ff4d4f;
      font-size: 13px;
      margin-top: 16px;
      min-height: 20px;
    }
    .token-info {
      background: #e6f4ff;
      border: 1px solid #91caff;
      border-radius: 6px;
      padding: 12px 16px;
      margin-bottom: 20px;
      font-size: 13px;
      color: #1677ff;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .token-info i {
      font-size: 16px;
    }
    .token-hint {
      display: flex;
      align-items: center;
      gap: 6px;
      margin-top: 8px;
      font-size: 12px;
      color: #8c8c8c;
    }
    .token-hint i {
      font-size: 14px;
    }
    .token-hint .countdown {
      color: #1677ff;
      font-weight: 500;
      margin-left: 4px;
    }
    .token-type-google {
      background: linear-gradient(135deg, #f0f5ff 0%, #e6f4ff 100%);
      border-color: #91caff;
    }
    .token-type-static {
      background: linear-gradient(135deg, #f6ffed 0%, #e6fffb 100%);
      border-color: #b7eb8f;
    }
    .footer-links {
      text-align: center;
      margin-top: 24px;
      padding-top: 24px;
      border-top: 1px solid #f0f0f0;
    }
    .footer-links a {
      color: #1677ff;
      text-decoration: none;
      font-size: 14px;
      margin: 0 12px;
      transition: color 0.2s;
    }
    .footer-links a:hover {
      color: #4096ff;
    }
    .copyright {
      text-align: center;
      margin-top: 48px;
      color: #8c8c8c;
      font-size: 12px;
    }
    .toast {
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%) translateY(-100%);
      padding: 10px 16px;
      background: #ffffff;
      border-radius: 6px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      display: flex;
      align-items: center;
      gap: 8px;
      z-index: 10000;
      transition: transform 0.3s;
    }
    .toast.show { transform: translateX(-50%) translateY(0); }
    .toast i { font-size: 16px; }
    .toast.success i { color: #52c41a; }
    .toast.error i { color: #ff4d4f; }
    .toast.warning i { color: #faad14; }
    .toast.info i { color: #1677ff; }
    @media (max-width: 480px) {
      .login-card {
        padding: 32px 24px;
      }
      .login-title {
        font-size: 20px;
      }
    }
  </style>
  <script src="../assets/vue/jsencrypt.min.js"></script>
</head>
<body style="background-image: url(./assets/auth.007d2fa1.jpeg);background-repeat: no-repeat;background-size: cover;">
  <div class="login-card">
    <div class="login-header">
      <div class="login-logo"><img alt="logo" src="https://www.ge-bai.cn/assets/nexpay.png" style="width: 50%;margin: 15px;"></div>
      <div class="login-subtitle"><?php echo _elang('login.welcome_login'); ?> <?php echo _elang('login.system_name'); ?></div>
    </div>

    <div id="loginStep1">
      <form id="loginForm" onsubmit="return submitLogin(event)">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

        <div class="form-group">
          <label class="form-label"><?php echo _elang('login.account_label'); ?></label>
          <div class="input-wrapper">
            <i class="ri-user-line prefix"></i>
            <input type="text" id="username" name="username" class="form-input" placeholder="<?php echo _elang('login.username_placeholder'); ?>" autocomplete="off" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label"><?php echo _elang('login.password_label'); ?></label>
          <div class="input-wrapper">
            <i class="ri-lock-line prefix"></i>
            <input type="password" id="password" name="password" class="form-input" placeholder="<?php echo _elang('login.password_placeholder'); ?>" autocomplete="current-password" required>
            <i class="ri-eye-off-line toggle-pwd" onclick="togglePassword()"></i>
          </div>
        </div>

        <?php if($verifycode == 1){ ?>
        <div class="form-group">
          <label class="form-label"><?php echo _elang('login.captcha_label'); ?></label>
          <div class="captcha-row">
            <div class="input-wrapper">
              <i class="ri-key-2-line prefix"></i>
              <input type="text" id="code" name="code" class="form-input" placeholder="<?php echo _elang('login.captcha_placeholder'); ?>" autocomplete="off" maxlength="4" required>
            </div>
            <div class="captcha-img" onclick="refreshCaptcha()" title="<?php echo _elang('login.click_refresh_captcha'); ?>">
              <img id="captchaImg" src="./code.php?r=<?php echo time() ?>" alt="<?php echo _elang('login.captcha_label'); ?>">
            </div>
          </div>
        </div>
        <?php } ?>

        <div class="form-group">
          <button type="submit" id="submitBtn" class="submit-btn"><?php echo _elang('login.login_button'); ?></button>
        </div>

        <div class="error-msg" id="errorMsg"></div>
      </form>
    </div>

    <div id="loginStep2" style="display:none;">
      <div class="token-info" id="tokenTypeInfo">
        <i class="ri-shield-keyhole-line"></i>
        <span><?php echo _elang('login.security_token_required'); ?></span>
      </div>

      <form id="tokenForm" onsubmit="return submitToken(event)">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        <input type="hidden" id="tokenType" value="1">

        <div class="form-group">
          <label class="form-label" id="tokenLabel"><?php echo _elang('login.static_token'); ?></label>
          <div class="input-wrapper">
            <i class="ri-key-line prefix" id="tokenIcon"></i>
            <input type="password" id="securityToken" name="security_token" class="form-input" placeholder="<?php echo _elang('login.input_static_token'); ?>" autocomplete="off" maxlength="6" required inputmode="numeric" pattern="[0-9]{6}">
          </div>
          <div class="token-hint" id="tokenHint" style="display:none;">
            <i class="ri-time-line"></i>
            <span><?php echo _elang('login.dynamic_token_hint'); ?></span>
            <span class="countdown" id="totpCountdown"></span>
          </div>
        </div>

        <div class="form-group">
          <button type="submit" id="tokenSubmitBtn" class="submit-btn"><?php echo _elang('login.verify_button'); ?></button>
        </div>

        <div class="error-msg" id="tokenErrorMsg"></div>
      </form>
    </div>

    <div class="footer-links">
      <a href="../"><?php echo _elang('login.return_home'); ?></a>
    </div>
  </div>

  <div class="copyright">
    <?php echo date('Y'); ?> © <?php echo _elang('login.copyright'); ?>
  </div>

  <div id="toastContainer"></div>

  <script>
    var verifycode = <?php echo $verifycode ?>;
    var loginLimitCount = <?php echo $login_limit_count ?>;
    var retryCount = loginLimitCount;
    var isLocked = false;
    var loading = false;
    var PUBLIC_KEY_PEM = <?php echo json_encode(!empty($conf['public_key']) ? base64ToPem($conf['public_key'], 'PUBLIC KEY') : '') ?>;
    var langTexts = {
        deleteLockFile: '<?php echo _elang('login.delete_lock_file'); ?>',
        usernameOrPasswordEmpty: '<?php echo _elang('message.username_password_empty'); ?>',
        pleaseInputCaptcha: '<?php echo _elang('message.please_input_captcha'); ?>',
        loginSuccessRedirect: '<?php echo _elang('login.login_success_redirect'); ?>',
        staticSecurityToken: '<?php echo _elang('login.input_static_token_placeholder'); ?>'.replace('{static}', '<?php echo _elang('login.static_token'); ?>'),
        googleAuthenticator: '<?php echo _elang('login.google_authenticator_placeholder'); ?>'.replace('{google}', '<?php echo _elang('login.google_token'); ?>'),
        inputGoogleToken: '<?php echo _elang('login.input_google_token'); ?>',
        loginFailed: '<?php echo _elang('login.login_failed'); ?>',
        remainingAttempts: '<?php echo _elang('login.remaining_attempts'); ?>',
        accountLocked: '<?php echo _elang('login.account_locked'); ?>',
        networkErrorRetry: '<?php echo _elang('login.network_error_retry'); ?>',
        verifySuccess: '<?php echo _elang('login.verify_success'); ?>',
        verifyFailed: '<?php echo _elang('login.verify_failed'); ?>',
        securityTokenRequired: '<?php echo _elang('login.security_token_required'); ?>'
    };

    function showToast(message, type) {
      type = type || 'info';
      var toast = document.createElement('div');
      toast.className = 'toast ' + type;
      var iconMap = { success: 'ri-check-circle-line', error: 'ri-close-circle-line', warning: 'ri-error-warning-line', info: 'ri-information-line' };
      toast.innerHTML = '<i class="' + iconMap[type] + '"></i><span>' + message + '</span>';
      document.getElementById('toastContainer').appendChild(toast);
      setTimeout(function() { toast.classList.add('show'); }, 10);
      setTimeout(function() { toast.classList.remove('show'); setTimeout(function() { toast.remove(); }, 300); }, 3000);
    }

    function togglePassword() {
      var input = document.getElementById('password');
      var icon = document.querySelector('.toggle-pwd');
      if(input.type === 'password'){
        input.type = 'text';
        icon.className = 'ri-eye-line toggle-pwd';
      }else{
        input.type = 'password';
        icon.className = 'ri-eye-off-line toggle-pwd';
      }
    }

    function refreshCaptcha() {
      if(loading) return;
      document.getElementById('captchaImg').src = './code.php?r=' + Math.random();
      document.getElementById('code').value = '';
    }

    var totpCountdownInterval = null;
    function startTotpCountdown() {
      if(totpCountdownInterval) {
        clearInterval(totpCountdownInterval);
      }

      function updateCountdown() {
        var now = Math.floor(Date.now() / 1000);
        var remaining = 30 - (now % 30);
        var countdownEl = document.getElementById('totpCountdown');
        if(countdownEl) {
          countdownEl.textContent = '(' + remaining + 's)';
        }
      }

      updateCountdown();
      totpCountdownInterval = setInterval(updateCountdown, 1000);
    }

    function setLoading(isLoading, isTokenStep) {
      loading = isLoading;
      var btn = isTokenStep ? document.getElementById('tokenSubmitBtn') : document.getElementById('submitBtn');
      if(isLoading){
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span>';
      }else{
        btn.disabled = false;
        btn.innerHTML = isTokenStep ? langTexts.verifyButton : langTexts.loginButton;
      }
    }

    function submitLogin(e) {
      e.preventDefault();

      if(isLocked){
        showToast(langTexts.deleteLockFile, 'warning');
        return false;
      }

      var username = document.getElementById('username').value.trim();
      var password = document.getElementById('password').value;
      var code = verifycode == 1 ? document.getElementById('code').value.trim() : '';
      var csrfToken = document.querySelector('input[name="csrf_token"]').value;

      if(!username || !password){
        showToast(langTexts.usernameOrPasswordEmpty, 'error');
        return false;
      }

      if(verifycode == 1 && !code){
        showToast(langTexts.pleaseInputCaptcha, 'error');
        return false;
      }

      setLoading(true, false);
      document.getElementById('errorMsg').innerHTML = '';

      var enc_type = '0';
      if(PUBLIC_KEY_PEM && PUBLIC_KEY_PEM.length > 100){
        try{
          var enc = new JSEncrypt();
          enc.setPublicKey(PUBLIC_KEY_PEM);
          var encrypted = enc.encrypt(password);
          if(encrypted){
            password = encrypted;
            enc_type = '1';
          }
        }catch(err){}
      }

      var formData = new FormData();
      formData.append('username', username);
      formData.append('password', password);
      formData.append('code', code);
      formData.append('enc', enc_type);
      formData.append('csrf_token', csrfToken);

      fetch('?act=login', { method: 'POST', body: formData })
        .then(function(response){ return response.json(); })
        .then(function(data){
          if(data.code === 0){
            showToast(langTexts.loginSuccessRedirect, 'success');
            setTimeout(function(){ window.location.href = 'index.php'; }, 1000);
          }else if(data.code === 2){
            var tokenType = data.token_type || 1;
            document.getElementById('tokenType').value = tokenType;

            var tokenTypeInfo = document.getElementById('tokenTypeInfo');
            var tokenLabel = document.getElementById('tokenLabel');
            var tokenIcon = document.getElementById('tokenIcon');
            var tokenHint = document.getElementById('tokenHint');
            var tokenInput = document.getElementById('securityToken');

            if(tokenType == 1){
              tokenTypeInfo.className = 'token-info token-type-static';
              tokenTypeInfo.innerHTML = '<i class="ri-key-2-line"></i><span>' + langTexts.staticSecurityToken + '</span>';
              tokenLabel.textContent = langTexts.staticToken;
              tokenIcon.className = 'ri-key-2-line prefix';
              tokenInput.placeholder = langTexts.inputStaticToken;
              tokenHint.style.display = 'none';
            }else{
              tokenTypeInfo.className = 'token-info token-type-google';
              tokenTypeInfo.innerHTML = '<i class="ri-smartphone-line"></i><span>' + langTexts.googleAuthenticator + '</span>';
              tokenLabel.textContent = langTexts.googleToken;
              tokenIcon.className = 'ri-smartphone-line prefix';
              tokenInput.placeholder = langTexts.inputGoogleToken;
              tokenHint.style.display = 'flex';
              startTotpCountdown();
            }

            document.getElementById('loginStep1').style.display = 'none';
            document.getElementById('loginStep2').style.display = 'block';
            document.getElementById('securityToken').focus();
            setLoading(false, false);
          }else{
            showToast(data.msg || langTexts.loginFailed, 'error');
            if(data.msg && data.msg.includes('<?php echo _elang('login.attempt_keyword'); ?>')){
              var match = data.msg.match(/(\d+)<?php echo _elang('login.times_keyword'); ?>/);
              if(match){
                retryCount = parseInt(match[1]);
                if(retryCount > 0 && retryCount < loginLimitCount){
                  document.getElementById('errorMsg').innerHTML = langTexts.remainingAttempts + retryCount;
                }
              }
            }
            if(data.msg && data.msg.includes('<?php echo _elang('login.locked_keyword'); ?>')){
              isLocked = true;
              document.getElementById('errorMsg').innerHTML = langTexts.accountLocked;
            }
            if(data.vcode == 1 || (data.msg && data.msg.includes('<?php echo _elang('login.captcha_keyword'); ?>'))){
              refreshCaptcha();
            }
            setLoading(false, false);
          }
        })
        .catch(function(){
          showToast(langTexts.networkErrorRetry, 'error');
          refreshCaptcha();
          setLoading(false, false);
        });

      return false;
    }

    function submitToken(e) {
      e.preventDefault();

      var securityToken = document.getElementById('securityToken').value.trim();
      var csrfToken = document.querySelector('input[name="csrf_token"]').value;

      if(!securityToken){
        showToast(langTexts.securityTokenRequired, 'error');
        return false;
      }

      setLoading(true, true);
      document.getElementById('tokenErrorMsg').innerHTML = '';

      var formData = new FormData();
      formData.append('security_token', securityToken);
      formData.append('csrf_token', csrfToken);

      fetch('?act=verify_token', { method: 'POST', body: formData })
        .then(function(response){ return response.json(); })
        .then(function(data){
          if(data.code === 0){
            showToast(langTexts.verifySuccess, 'success');
            setTimeout(function(){ window.location.href = 'index.php'; }, 1000);
          }else{
            showToast(data.msg || langTexts.verifyFailed, 'error');
            setLoading(false, true);
          }
        })
        .catch(function(){
          showToast(langTexts.networkErrorRetry, 'error');
          setLoading(false, true);
        });

      return false;
    }
  </script>
</body>
</html>
