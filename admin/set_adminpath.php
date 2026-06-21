<?php
/**
 * 后台路径设置（专业版功能）
**/
include("../includes/common.php");
define('IN_CRONLITE', true);
include(SYSTEM_ROOT.'func_helper.php');
checkProFeature('后台路径');
$title='后台路径设置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();

if(isset($_POST['do']) && $_POST['do'] == 'submit'){
	if(!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
		showmsg('安全验证失败，请刷新页面重试', 3);
	}
	$admin_password = trim($_POST['admin_password'] ?? '');
	if(empty($admin_password)){
		showmsg('请输入管理员密码进行验证', 3);
	}
	if(md5($admin_password) !== $conf['admin_pwd']){
		$DB->insert('log', ['uid'=>0, 'type'=>'登录路径修改失败', 'date'=>'NOW()', 'ip'=>$clientip, 'data'=>'密码验证失败']);
		showmsg('管理员密码验证失败', 3);
	}
	$old_path = $conf['admin_login_path'] ?? '';
	$old_enabled = $conf['admin_login_path_enabled'] ?? '0';
	$admin_login_path_enabled = isset($_POST['admin_login_path_enabled']) ? intval($_POST['admin_login_path_enabled']) : 0;
	$admin_login_path = trim($_POST['admin_login_path'] ?? '');
	
	$adminLoginPath = new \lib\AdminLoginPath($DB, $CACHE);
	
	if($admin_login_path_enabled == 1){
		if(empty($admin_login_path)){
			showmsg('启用自定义登录路径时，路径不能为空', 3);
		}
		$validation = $adminLoginPath->validatePath($admin_login_path);
		if(!$validation['valid']){
			showmsg($validation['message'], 3);
		}
	}
	
	if($old_enabled == '1' && !empty($old_path) && ($old_path !== $admin_login_path || $admin_login_path_enabled == 0)){
		$adminLoginPath->removeLoginEntry($old_path);
	}
	
	if($admin_login_path_enabled == 1 && !empty($admin_login_path)){
		$entryResult = $adminLoginPath->createLoginEntry($admin_login_path);
		if(!$entryResult['success']){
			saveSetting('admin_login_path_enabled', 0);
			showmsg('登录入口文件创建失败: ' . $entryResult['message'], 3);
		}
	}
	
	saveSetting('admin_login_path_enabled', $admin_login_path_enabled);
	saveSetting('admin_login_path', $admin_login_path);
	$DB->insert('admin_path_log', [
		'admin_user' => $conf['admin_user'],
		'old_path' => $old_path,
		'new_path' => $admin_login_path,
		'operation_ip' => $clientip,
		'operation_time' => 'NOW()',
		'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500)
	]);
	$DB->insert('log', ['uid'=>0, 'type'=>'修改登录路径', 'date'=>'NOW()', 'ip'=>$clientip, 'data'=>'启用:'.$admin_login_path_enabled.', 路径:'.$admin_login_path]);
	$CACHE->clear();
	showmsg('登录路径设置保存成功！' . ($admin_login_path_enabled == 1 ? '<br/>新登录地址: ' . htmlspecialchars($siteurl . 'admin/' . $admin_login_path . '.php', ENT_QUOTES, 'UTF-8') : ''), 1);
}
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
$csrf_token = $_SESSION['csrf_token'];
$path_logs = $DB->getAll("SELECT * FROM pre_admin_path_log ORDER BY id DESC LIMIT 10");
?>
<style>
.settings-container {padding: 24px; max-width: 1400px; margin: 0 auto;}
.settings-grid {display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px;}
.settings-grid .panel {margin-bottom: 0;}
.form-row {display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;}
.form-tip {font-size: 12px; color: var(--ant-text-color-secondary); margin-top: 6px; line-height: 1.5;}
.form-actions {margin-top: 24px; padding-top: 24px; border-top: 1px solid #f0f0f0; display: flex; gap: 12px; flex-wrap: wrap;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
.panel-info {border-top: 3px solid var(--ant-primary-color);}
.path-status-enabled {color: #52c41a; font-weight: 600;}
.path-status-disabled {color: #ff4d4f;}
.path-preview {background: #f5f5f5; padding: 12px 16px; border-radius: 8px; font-family: monospace; margin-top: 8px; word-break: break-all;}
.path-preview strong {color: #1890ff;}
.log-table {width: 100%; border-collapse: collapse; margin-top: 16px;}
.log-table th, .log-table td {padding: 10px 12px; border: 1px solid #e8e8e8; text-align: left; font-size: 13px;}
.log-table th {background: #fafafa; font-weight: 500;}
.log-table tr:hover {background: #f5f5f5;}
</style>
<div class="settings-container">
<div class="settings-grid">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">管理员登录路径设置</h3></div>
<div class="panel-body">
  <form action="./set_adminpath.php" method="post" class="form-horizontal" role="form">
    <input type="hidden" name="do" value="submit"/>
    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>"/>
    <div class="alert alert-info">
      <svg viewBox="0 0 1024 1024" width="14" height="14" fill="currentColor" style="vertical-align: -2px; margin-right: 4px;"><path d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448 448-200.6 448-448S759.4 64 512 64zm-32 232c0-4.4 3.6-8 8-8h48c4.4 0 8 3.6 8 8v272c0 4.4-3.6 8-8 8h-48c-4.4 0-8-3.6-8-8V296zm32 440a48.01 48.01 0 010-96 48.01 48.01 0 010 96z"/></svg>
      <strong>安全提示：</strong>启用自定义登录路径后，只有通过设置的路径才能访问管理员登录页面，可有效防止暴力破解和未授权访问。
    </div>
    <div class="form-row">
	<div class="form-group">
	  <label class="control-label">启用自定义登录路径</label>
	  <select class="form-control" name="admin_login_path_enabled" id="path_enabled" onchange="togglePathInput()">
	    <option value="0" <?php echo ($conf['admin_login_path_enabled'] ?? '0') == '0' ? 'selected' : ''; ?>>禁用</option>
	    <option value="1" <?php echo ($conf['admin_login_path_enabled'] ?? '0') == '1' ? 'selected' : ''; ?>>启用</option>
	  </select>
	  <div class="form-tip">启用后，只有通过自定义路径才能访问管理员登录页面</div>
	</div>
	<div class="form-group" id="path_input_group">
	  <label class="control-label">自定义登录路径</label>
	  <input type="text" name="admin_login_path" id="admin_login_path" value="<?php echo htmlspecialchars($conf['admin_login_path'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="form-control" placeholder="例如: ADMin123" autocomplete="off"/>
	  <div class="form-tip">只能包含字母、数字、下划线和连字符，长度4-50个字符，区分大小写</div>
	</div>
	<div class="form-group">
	  <label class="control-label">管理员密码验证</label>
	  <input type="password" name="admin_password" value="" class="form-control" placeholder="请输入当前管理员密码以确认修改" required/>
	  <div class="form-tip">为了安全，修改登录路径需要验证管理员密码</div>
	</div>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="保存设置" class="btn btn-primary"/>
	</div>
  </form>
</div>
</div>
<div class="panel panel-info">
<div class="panel-heading"><h3 class="panel-title">当前登录路径预览</h3></div>
<div class="panel-body">
  <?php if(($conf['admin_login_path_enabled'] ?? '0') == '1' && !empty($conf['admin_login_path'])): ?>
  <div class="path-status-enabled">✓ 自定义登录路径已启用</div>
  <div class="path-preview">
    登录地址: <strong><?php echo htmlspecialchars($siteurl, ENT_QUOTES, 'UTF-8'); ?>admin/<?php echo htmlspecialchars($conf['admin_login_path'], ENT_QUOTES, 'UTF-8'); ?>.php</strong>
  </div>
  <div class="alert alert-warning" style="margin-top: 12px;">
    <strong>重要提示：</strong>请牢记此登录地址！启用后，原来的 /admin/login.php 将无法直接访问。
  </div>
  <?php else: ?>
  <div class="path-status-disabled">✗ 自定义登录路径未启用</div>
  <div class="path-preview">
    当前登录地址: <strong><?php echo htmlspecialchars($siteurl, ENT_QUOTES, 'UTF-8'); ?>admin/login.php</strong>
  </div>
  <?php endif; ?>
</div>
</div>
<?php if($path_logs && count($path_logs) > 0): ?>
<div class="panel panel-default">
<div class="panel-heading"><h3 class="panel-title">最近修改记录</h3></div>
<div class="panel-body" style="padding: 0;">
  <table class="log-table">
    <thead>
      <tr>
        <th>时间</th>
        <th>操作IP</th>
        <th>旧路径</th>
        <th>新路径</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($path_logs as $log): ?>
      <tr>
        <td><?php echo htmlspecialchars($log['operation_time'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($log['operation_ip'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo $log['old_path'] ? htmlspecialchars($log['old_path'], ENT_QUOTES, 'UTF-8') : '-'; ?></td>
        <td><?php echo $log['new_path'] ? htmlspecialchars($log['new_path'], ENT_QUOTES, 'UTF-8') : '-'; ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</div>
<?php endif; ?>
</div>
</div>
<script>
function togglePathInput(){
    var enabled = document.getElementById('path_enabled').value;
    var pathInput = document.getElementById('admin_login_path');
    if(enabled == '1'){
        pathInput.removeAttribute('disabled');
        pathInput.setAttribute('required', 'required');
    }else{
        pathInput.setAttribute('disabled', 'disabled');
        pathInput.removeAttribute('required');
    }
}
togglePathInput();
</script>
</body>
</html>
