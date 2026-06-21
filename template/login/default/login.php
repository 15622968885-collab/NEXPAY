<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8" />
    <title>登录 | <?php echo $conf['sitename']?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <!-- Element Plus CSS -->
    <link rel="stylesheet" href="../assets/vue/index.css" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
    a, a:link, a:visited, a:hover, a:active {
    text-decoration: none;
    color: inherit;
    }
    </style>
    <style>
        :root {
            --primary-blue: #1890FF;
            --primary-blue-dark: #0050B3;
            --primary-blue-light: #E6F7FF;
            --success-green: #52C41A;
            --warning-orange: #FA8C16;
            --error-red: #FF4D4F;
            --text-dark: #262626;
            --text-gray: #8C8C8C;
            --text-light: #BFBFBF;
            --border-gray: #D9D9D9;
            --border-light: #F0F0F0;
            --bg-white: #FFFFFF;
            --bg-gray: #F5F5F5;
            --bg-blue-light: #E6F7FF;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.16);
            --radius-sm: 4px;
            --radius-md: 6px;
            --radius-lg: 8px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'PingFang SC', 'Hiragino Sans GB', 'Microsoft YaHei', sans-serif;
            background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-blue-light) 100%);
            min-height: 100vh;
            color: var(--text-dark);
        }
        
        .login-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
            overflow-x: hidden;
        }
        
        .login-left {
            width: 45%;
            background: var(--bg-white);
            display: flex;
            flex-direction: column;
            padding: 60px 80px;
            position: relative;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 80px;
        }
        
        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-dark) 100%);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .welcome-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .welcome-title {
            font-size: 48px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 24px;
            color: var(--text-dark);
        }
        
        .welcome-title span {
            color: var(--primary-blue);
        }
        
        .welcome-subtitle {
            font-size: 18px;
            line-height: 1.6;
            color: var(--text-gray);
            margin-bottom: 48px;
            max-width: 400px;
        }
        
        .feature-list {
            list-style: none;
        }
        
        .feature-list li {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-size: 16px;
            color: var(--text-dark);
        }
        
        .feature-list i {
            color: var(--primary-blue);
            margin-right: 12px;
            font-size: 18px;
        }
        
        .login-right {
            width: 55%;
            background: var(--bg-white);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            border-left: 1px solid var(--border-light);
        }
        
        .login-form-container {
            width: 100%;
            max-width: 480px;
        }
        
        .login-form-header {
            margin-bottom: 48px;
            text-align: center;
        }
        
        .login-form-title {
            font-size: 32px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        
        .login-form-subtitle {
            font-size: 16px;
            color: var(--text-gray);
        }
        
        .form-tabs {
            display: flex;
            background: var(--bg-gray);
            border-radius: var(--radius-lg);
            padding: 4px;
            margin-bottom: 32px;
        }
        
        .form-tab {
            flex: 1;
            padding: 12px 24px;
            text-align: center;
            font-size: 15px;
            font-weight: 500;
            color: var(--text-gray);
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            border: none;
            background: transparent;
        }
        
        .form-tab:hover {
            color: var(--primary-blue);
        }
        
        .form-tab.active {
            background: var(--bg-white);
            color: var(--primary-blue);
            box-shadow: var(--shadow-sm);
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-dark);
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-gray);
            z-index: 1;
        }
        
        .el-input {
            width: 100%;
        }
        
        .el-input__inner {
            padding-left: 44px !important;
            height: 48px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-gray);
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        .el-input__inner:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 2px rgba(24, 144, 255, 0.1);
        }
        
        .el-button {
            width: 100%;
            height: 48px;
            border-radius: var(--radius-md);
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .el-button--primary {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
        }
        
        .el-button--primary:hover {
            background: var(--primary-blue-dark);
            border-color: var(--primary-blue-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .captcha-container {
            border: 1px solid var(--border-gray);
            border-radius: var(--radius-md);
            overflow: hidden;
            background: var(--bg-white);
        }
        
        .captcha-loading {
            padding: 24px;
            text-align: center;
            color: var(--text-gray);
        }
        
        .quick-login-section {
            margin-top: 32px;
            text-align: center;
        }
        
        .quick-login-title {
            font-size: 14px;
            color: var(--text-gray);
            margin-bottom: 20px;
            position: relative;
        }
        
        .quick-login-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 30%;
            height: 1px;
            background: var(--border-gray);
        }
        
        .quick-login-title::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            width: 30%;
            height: 1px;
            background: var(--border-gray);
        }
        
        .quick-login-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        
        .quick-login-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-white);
            border: 1px solid var(--border-gray);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .quick-login-btn:hover {
            border-color: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }
        
        .quick-login-btn i {
            font-size: 24px;
        }
        
        .alipay-btn:hover {
            border-color: #1677FF;
        }
        
        .qq-btn:hover {
            border-color: #0BB2FF;
        }
        
        .wx-btn:hover {
            border-color: #07C160;
        }
        
        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 32px;
        }
        
        .footer-link {
            color: var(--primary-blue);
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        
        .page-footer {
            margin-top: 48px;
            text-align: center;
            color: var(--text-gray);
            font-size: 14px;
        }
        
        .page-footer a {
            color: var(--text-dark);
            text-decoration: none;
        }
        
        @media (max-width: 1024px) {
            .login-left {
                padding: 40px;
            }
            
            .login-right {
                padding: 40px;
            }
            
            .welcome-title {
                font-size: 40px;
            }
        }
        
        @media (max-width: 768px) {
            body {
                background: var(--bg-white);
            }
            
            .login-wrapper {
                flex-direction: column;
                min-height: 100vh;
            }
            
            .login-left {
                width: 100%;
                padding: 40px 30px;
                border-bottom: 1px solid var(--border-light);
            }
            
            .logo-container {
                margin-bottom: 40px;
            }
            
            .welcome-section {
                align-items: center;
                text-align: center;
            }
            
            .welcome-title {
                font-size: 36px;
            }
            
            .welcome-subtitle {
                font-size: 16px;
            }
            
            .login-right {
                width: 100%;
                padding: 40px 30px;
                border-left: none;
            }
            
            .login-form-container {
                max-width: 100%;
            }
            
            .form-tabs {
                margin-bottom: 24px;
            }
        }
        
        @media (max-width: 480px) {
            .login-left, .login-right {
                padding: 30px 20px;
            }
            
            .login-form-title {
                font-size: 28px;
            }
            
            .form-tabs {
                flex-direction: column;
                gap: 8px;
            }
            
            .form-tab {
                padding: 14px;
            }
            
            .quick-login-buttons {
                gap: 16px;
            }
            
            .quick-login-btn {
                width: 44px;
                height: 44px;
            }
        }
        
        .text-center { text-align: center; }
        .mb-4 { margin-bottom: 1rem; }
        .mb-6 { margin-bottom: 1.5rem; }
        .mt-2 { margin-top: 0.5rem; }
        .mt-4 { margin-top: 1rem; }
        .mt-6 { margin-top: 1.5rem; }
        .mt-8 { margin-top: 2rem; }
        .hidden { display: none; }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-left">
        <div class="logo-container">
            <div class="logo-text"><?php echo $conf['sitename']?></div>
        </div>
        
        <div class="welcome-section">
            <h1 class="welcome-title"><?php echo _elang('login.welcome_use'); ?><br><span><?php echo $conf['sitename']?></span></h1>
            <p class="welcome-subtitle"><?php echo _elang('login.secure_payment_desc'); ?></p>
            
            <ul class="feature-list">
                <li><i class="fas fa-shield-alt"></i> <?php echo _elang('login.bank_level_encryption'); ?></li>
                <li><i class="fas fa-bolt"></i> <?php echo _elang('login.millisecond_payment'); ?></li>
                <li><i class="fas fa-chart-line"></i> <?php echo _elang('login.real_time_data'); ?></li>
                <li><i class="fas fa-headset"></i> <?php echo _elang('login.support_24_7'); ?></li>
            </ul>
        </div>
    </div>
    
    <div class="login-right">
        <div class="login-form-container">
            <div class="login-form-header">
                <h2 class="login-form-title"><?php echo _elang('login.merchant_login'); ?></h2>
                <p class="login-form-subtitle"><?php echo _elang('login.please_enter_merchant_info'); ?></p>
            </div>
            
            <?php if(!$conf['close_keylogin']): ?>
            <div class="form-tabs">
                <a href="<?php echo $loginBasePath?>login.php" class="form-tab <?php echo $_GET['m']!='key'?'active':''; ?>">
                    <i class="fas fa-key"></i> <?php echo _elang('login.password_login'); ?>
                </a>
                <a href="<?php echo $loginBasePath?>login.php?m=key" class="form-tab <?php echo $_GET['m']=='key'?'active':''; ?>">
                    <i class="fas fa-user-lock"></i> <?php echo _elang('login.key_login'); ?>
                </a>
            </div>
            <?php endif; ?>
            
            <form name="form" class="form-validation" method="post" action="<?php echo $loginBasePath?>login.php">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token?>">
                
                <?php if($_GET['m']=='key'): ?>
                <input type="hidden" name="type" value="0"/>
                <div class="form-group">
                    <label class="form-label"><?php echo _elang('login.merchant_id'); ?></label>
                    <div class="input-with-icon">
                        <i class="input-icon fas fa-id-card"></i>
                        <input type="text" name="user" placeholder="<?php echo _elang('login.enter_merchant_id'); ?>" class="el-input__inner" onkeydown="if(event.keyCode==13){submitLogin('0', this.value, document.querySelector('input[name=pass]').value)}">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label"><?php echo _elang('login.merchant_key'); ?></label>
                    <div class="input-with-icon">
                        <i class="input-icon fas fa-lock"></i>
                        <input type="password" name="pass" placeholder="<?php echo _elang('login.enter_merchant_key'); ?>" class="el-input__inner" onkeydown="if(event.keyCode==13){submitLogin('0', document.querySelector('input[name=user]').value, this.value)}">
                    </div>
                </div>
                <?php else: ?>
                <input type="hidden" name="type" value="1"/>
                <div class="form-group">
                    <label class="form-label"><?php echo _elang('login.email_or_phone'); ?></label>
                    <div class="input-with-icon">
                        <i class="input-icon fas fa-user"></i>
                        <input type="text" name="user" placeholder="<?php echo _elang('login.enter_email_or_phone'); ?>" class="el-input__inner" onkeydown="if(event.keyCode==13){submitLogin('1', this.value, document.querySelector('input[name=pass]').value)}">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label"><?php echo _elang('login.login_password'); ?></label>
                    <div class="input-with-icon">
                        <i class="input-icon fas fa-lock"></i>
                        <input type="password" name="pass" placeholder="<?php echo _elang('login.enter_login_password'); ?>" class="el-input__inner" onkeydown="if(event.keyCode==13){submitLogin('1', document.querySelector('input[name=user]').value, this.value)}">
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if($conf['captcha_open_login']==1): ?>
                <div class="form-group">
                    <label class="form-label"><?php echo _elang('login.security_verify'); ?></label>
                    <div class="captcha-container" id="captcha">
                        <div id="captcha_text"><?php echo _elang('login.loading_captcha'); ?></div>
                        <div id="captcha_wait" class="captcha-loading">
                            <div class="loading">
                                <div class="loading-dot"></div>
                                <div class="loading-dot"></div>
                                <div class="loading-dot"></div>
                                <div class="loading-dot"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="captchaform"></div>
                <?php endif; ?>
                
                <button type="button" class="el-button el-button--primary" id="submit" onclick="handleLogin()">
                    <i class="fas fa-sign-in-alt"></i> <?php echo _elang('login.login_now'); ?>
                </button>
                
                <div class="form-footer">
                    <a href="<?php echo $loginBasePath?>findpwd.php" class="footer-link">
                        <i class="fas fa-unlock-alt"></i> <?php echo _elang('login.find_password'); ?>
                    </a>
                    <?php if($conf['reg_open']!=0): ?>
                    <a href="<?php echo $loginBasePath?>reg.php" class="footer-link">
                        <i class="fas fa-user-plus"></i> <?php echo _elang('login.register_merchant'); ?>
                    </a>
                    <?php endif; ?>
                </div>
                
                <?php if($conf['login_alipay']>0 || $conf['login_alipay']==-1 || $conf['login_qq']>0 || $conf['login_wx']>0 || $conf['login_wx']==-1): ?>
                <div class="quick-login-section">
                    <div class="quick-login-title"><?php echo _elang('login.quick_login'); ?></div>
                    <div class="quick-login-buttons">
                        <?php if($conf['login_alipay']>0 || $conf['login_alipay']==-1): ?>
                        <div class="quick-login-btn alipay-btn" onclick="connect('alipay')" title="<?php echo _elang('login.alipay_quick_login'); ?>">
                            <i class="fab fa-alipay" style="color: #1677FF;"></i>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($conf['login_qq']>0): ?>
                        <div class="quick-login-btn qq-btn" onclick="connect('qq')" title="<?php echo _elang('login.qq_quick_login'); ?>">
                            <i class="fab fa-qq" style="color: #0BB2FF;"></i>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($conf['login_wx']>0 || $conf['login_wx']==-1): ?>
                        <div class="quick-login-btn wx-btn" onclick="connect('wx')" title="<?php echo _elang('login.wechat_quick_login'); ?>">
                            <i class="fab fa-weixin" style="color: #07C160;"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="page-footer">
                    <p>© <?php echo date("Y")?> <a href="/"><?php echo $conf['sitename']?></a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?php echo $cdnpublic?>jquery/3.4.1/jquery.min.js"></script>
<script src="<?php echo $cdnpublic?>layer/3.1.1/layer.js"></script>
<script src="<?php echo $cdnpublic?>jsencrypt/3.5.4/jsencrypt.min.js"></script>
<script src="https://static.geetest.com/static/tools/gt.js"></script>
<script>
window.appendChildOrg = Element.prototype.appendChild;
Element.prototype.appendChild = function() {
    if(arguments[0].tagName == 'SCRIPT'){
        arguments[0].setAttribute('referrerpolicy', 'no-referrer');
        if(arguments[0].src && arguments[0].src.indexOf('http://') === 0){
            arguments[0].src = arguments[0].src.replace('http://', 'https://');
        }
    }
    return window.appendChildOrg.apply(this, arguments);
};
</script>
<script src="https://static.geetest.com/v4/gt4.js"></script>
<script>
const PUBLIC_KEY_PEM = `<?php echo base64ToPem($conf['public_key'], 'PUBLIC KEY')?>`;
var captcha_open = <?php echo $conf['captcha_open_login']==1?'1':'0'; ?>;
var captchaObj = null;
var captchaResult = null;
var loginBasePath = '<?php echo $loginBasePath?>';
var langMessages = {
    please_complete_verify: '<?php echo _elang('login.please_complete_verify'); ?>',
    please_complete_security_verify: '<?php echo _elang('login.please_complete_security_verify'); ?>',
    account_password_empty: '<?php echo _elang('login.account_password_empty'); ?>',
    id_key_empty: '<?php echo _elang('login.id_key_empty'); ?>',
    server_error_retry: '<?php echo _elang('login.server_error_retry'); ?>'
};

<?php if($conf['captcha_open_login']==1): ?>
var handlerEmbed = function (captchaObj) {
    captchaObj.appendTo('#captcha');
    captchaObj.onReady(function () {
        $("#captcha_wait").hide();
    }).onSuccess(function () {
        var result = captchaObj.getValidate();
        if (!result) {
            return layer.msg(langMessages.please_complete_verify, {icon: 2});
        }
        captchaResult = result;
        window.captchaObj = captchaObj;
    });
};

$(document).ready(function(){
    $.ajax({
        url: loginBasePath + "ajax.php?act=captcha&type=login",
        type: "get",
        cache: false,
        dataType: "json",
        success: function (data) {
            if(data.enabled == 0) return;
            $('#captcha_text').hide();
            $('#captcha_wait').show();
            if(data.version == 1){
                initGeetest4({
                    captchaId: data.gt,
                    product: 'popup',
                    protocol: 'https://',
                    riskType: 'slide',
                    hideSuccess: true,
                    nativeButton: {width: '100%'}
                }, handlerEmbed);
            }else{
                initGeetest({
                    gt: data.gt,
                    challenge: data.challenge,
                    new_captcha: data.new_captcha,
                    product: "popup",
                    width: "100%",
                    offline: !data.success,
                }, handlerEmbed);
            }
        }
    });
});
<?php else: ?>
$(document).ready(function(){});
<?php endif; ?>

function handleLogin() {
    var type = $("input[name='type']").val();
    var user = $("input[name='user']").val();
    var pass = $("input[name='pass']").val();
    
    if(user=='' || pass==''){
        layer.msg(type==1 ? langMessages.account_password_empty : langMessages.id_key_empty, {icon: 2});
        return false;
    }
    submitLogin(type, user, pass);
}

function submitLogin(type, user, pass){
    if(captcha_open == 1 && !captchaResult){
        layer.msg(langMessages.please_complete_security_verify, {icon: 2});
        return false;
    }
    
    var csrf_token = $("input[name='csrf_token']").val();
    var enc_type = '0';
    
    if(PUBLIC_KEY_PEM != ''){
        const enc = new JSEncrypt();
        enc.setPublicKey(PUBLIC_KEY_PEM);
        pass = enc.encrypt(pass);
        if(pass) enc_type = '1';
    }
    
    var ii = layer.load(2, {shade:[0.1,'#fff']});
    
    $.ajax({
        type: "POST",
        dataType: "json",
        data: {
            type: type, 
            user: user, 
            pass: pass, 
            enc: enc_type, 
            csrf_token: csrf_token, 
            ...captchaResult
        },
        url: loginBasePath + "ajax.php?act=login",
        success: function (data) {
            layer.close(ii);
            if (data.code == 0) {
                layer.msg(data.msg, {icon: 1, time: 1500});
                setTimeout(function(){ 
                    window.location.href = data.url; 
                }, 1500);
            } else {
                layer.msg(data.msg, {icon: 2});
                if(captchaObj) captchaObj.reset();
                captchaResult = null;
            }
        },
        error: function () {
            layer.close(ii);
            layer.msg(langMessages.server_error_retry, {icon: 2});
        }
    });
}

function connect(type){
    var ii = layer.load(2, {shade:[0.1,'#fff']});
    $.ajax({
        type: "POST",
        url: loginBasePath + "ajax.php?act=connect",
        data: {type:type},
        dataType: 'json',
        success: function(data) {
            layer.close(ii);
            if(data.code == 0){
                window.location.href = data.url;
            }else{
                layer.msg(data.msg, {icon: 2});
            }
        }
    });
}
</script>
</body>
</html>
