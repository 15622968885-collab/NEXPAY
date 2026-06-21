<?php
/**
 * 中转代理设置
**/
include("../includes/common.php");
$title='中转代理设置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();
?>
<style>
.settings-container {padding: 24px; max-width: 1400px; margin: 0 auto;}
.form-row {display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;}
.form-tip {font-size: 12px; color: var(--ant-text-color-secondary); margin-top: 6px; line-height: 1.5;}
.form-actions {margin-top: 24px; padding-top: 24px; border-top: 1px solid #f0f0f0; display: flex; gap: 12px; flex-wrap: wrap;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
</style>
<div class="settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">中转代理设置</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
    <div class="form-row">
	<div class="form-group">
	  <label class="control-label">开启代理</label>
	  <select class="form-control" name="proxy_open" default="<?php echo $conf['proxy_open']?>"><option value="0">关闭</option><option value="1">开启</option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">代理类型</label>
	  <select class="form-control" name="proxy_type" default="<?php echo $conf['proxy_type']?>"><option value="http">HTTP</option><option value="socks5">SOCKS5</option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">代理服务器</label>
	  <input type="text" name="proxy_server" value="<?php echo $conf['proxy_server']; ?>" class="form-control" placeholder="IP或域名"/>
	</div>
	<div class="form-group">
	  <label class="control-label">代理端口</label>
	  <input type="text" name="proxy_port" value="<?php echo $conf['proxy_port']; ?>" class="form-control"/>
	</div>
	<div class="form-group">
	  <label class="control-label">代理用户名</label>
	  <input type="text" name="proxy_user" value="<?php echo $conf['proxy_user']; ?>" class="form-control"/>
	</div>
	<div class="form-group">
	  <label class="control-label">代理密码</label>
	  <input type="password" name="proxy_pwd" value="<?php echo $conf['proxy_pwd']; ?>" class="form-control"/>
	</div>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="保存设置" class="btn btn-primary"/>
	</div>
  </form>
</div>
</div>
</div>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
var items = $("select[default]");
for (i = 0; i < items.length; i++) {
	$(items[i]).val($(items[i]).attr("default")||0);
}
function saveSetting(obj){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax.php?act=set',
		data : $(obj).serialize(),
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				showSuccessAlert('设置保存成功！', '成功', function(){
				  window.location.reload()
				});
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert('服务器错误或网络异常，请稍后重试');
			return false;
		}
	});
	return false;
}
</script>
</body>
</html>
