<?php
/**
 * 修改密码
**/
include("../includes/common.php");
$title='修改密码';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();
?>
<style>
.settings-container {padding: 24px; max-width: 600px; margin: 0 auto;}
.form-row {display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;}
.form-tip {font-size: 12px; color: var(--ant-text-color-secondary); margin-top: 6px; line-height: 1.5;}
.form-actions {margin-top: 24px; padding-top: 24px; border-top: 1px solid #f0f0f0; display: flex; gap: 12px; flex-wrap: wrap;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
</style>
<div class="settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">修改管理员密码</h3></div>
<div class="panel-body">
  <form action="ajax.php?act=set_admin_pwd" method="post" class="form-horizontal" role="form">
    <div class="form-group">
	  <label class="control-label">管理员账号</label>
	  <input type="text" name="user" value="<?php echo $conf['admin_user']; ?>" class="form-control"/>
	</div>
	<div class="form-group">
	  <label class="control-label">原密码</label>
	  <input type="password" name="oldpwd" value="" class="form-control" required/>
	</div>
	<div class="form-group">
	  <label class="control-label">新密码</label>
	  <input type="password" name="pwd" value="" class="form-control" required/>
	</div>
	<div class="form-group">
	  <label class="control-label">确认新密码</label>
	  <input type="password" name="pwd2" value="" class="form-control" required/>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="修改密码" class="btn btn-primary"/>
	</div>
  </form>
</div>
</div>

<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">修改支付密码</h3></div>
<div class="panel-body">
  <form action="ajax.php?act=set_pay_pwd" method="post" class="form-horizontal" role="form">
    <div class="form-group">
	  <label class="control-label">新支付密码</label>
	  <input type="password" name="paypwd" value="" class="form-control"/>
	  <div class="form-tip">留空则不设置支付密码</div>
	</div>
	<div class="form-group">
	  <label class="control-label">确认支付密码</label>
	  <input type="password" name="paypwd2" value="" class="form-control"/>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="修改支付密码" class="btn btn-primary"/>
	</div>
  </form>
</div>
</div>
</div>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
$('form').submit(function(){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : $(this).attr('action'),
		data : $(this).serialize(),
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				showSuccessAlert(data.msg || '修改成功！', '成功', function(){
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
});
</script>
</body>
</html>
