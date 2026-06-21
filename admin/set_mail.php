<?php
/**
 * 邮箱与短信设置
**/
include("../includes/common.php");
$title='邮箱与短信设置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();
$wxpay_channel = $DB->getAll("SELECT * FROM pre_weixin WHERE type=0");

if(isset($_GET['testmail'])){
	$mail_name = $conf['mail_recv']?$conf['mail_recv']:$conf['mail_name'];
	if(!empty($mail_name)){
		$result=send_mail($mail_name,'邮件发送测试。','这是一封测试邮件！<br/><br/>来自：'.$siteurl);
		if($result==1)
			showmsg('邮件发送成功！',1);
		else
			showmsg('邮件发送失败！'.$result,3);
	}else
		showmsg('您还未设置邮箱！',3);
}
?>
<style>
.settings-container {padding: 24px; max-width: 1400px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
</style>
<div class="settings-container">
<div id="mail-settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">发信邮箱</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
	<div class="form-group">
	  <label class="col-sm-2 control-label">发信模式</label>
	  <div class="col-sm-10"><select class="form-control" name="mail_cloud" default="<?php echo $conf['mail_cloud']?>"><option value="0">SMTP发信</option><option value="1">搜狐Sendcloud</option><option value="2">阿里云邮件推送</option><option value="3">思云网络邮件推送</option></select></div>
	</div><br/>
	<div id="frame_set1" style="<?php echo $conf['mail_cloud']>1?'display:none;':null; ?>">
	<div class="form-group">
	  <label class="col-sm-2 control-label">SMTP服务器</label>
	  <div class="col-sm-10"><input type="text" name="mail_smtp" value="<?php echo $conf['mail_smtp']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">SMTP端口</label>
	  <div class="col-sm-10"><input type="text" name="mail_port" value="<?php echo $conf['mail_port']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">邮箱账号</label>
	  <div class="col-sm-10"><input type="text" name="mail_name" value="<?php echo $conf['mail_name']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">邮箱密码</label>
	  <div class="col-sm-10"><input type="text" name="mail_pwd" value="<?php echo $conf['mail_pwd']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">连接超时</label>
	  <div class="col-sm-10"><input type="number" name="mail_timeout" value="<?php echo isset($conf['mail_timeout']) ? $conf['mail_timeout'] : 30; ?>" class="form-control" min="5" max="120" placeholder="单位：秒，建议30秒"/><font color="gray">SMTP服务器连接超时时间，单位秒。QQ邮箱建议设置30秒以上</font></div>
	</div><br/>
	</div>
	<div id="frame_set2" style="<?php echo $conf['mail_cloud']==0?'display:none;':null; ?>">
	<div class="form-group">
	  <label class="col-sm-2 control-label">API_USER</label>
	  <div class="col-sm-10"><input type="text" name="mail_apiuser" value="<?php echo $conf['mail_apiuser']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">API_KEY</label>
	  <div class="col-sm-10"><input type="text" name="mail_apikey" value="<?php echo $conf['mail_apikey']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">发信邮箱</label>
	  <div class="col-sm-10"><input type="text" name="mail_name2" value="<?php echo $conf['mail_name2']; ?>" class="form-control"/></div>
	</div><br/>
	</div>
	<div class="form-group">
	  <label class="col-sm-2 control-label">收信邮箱</label>
	  <div class="col-sm-10"><input type="text" name="mail_recv" value="<?php echo $conf['mail_recv']; ?>" class="form-control" placeholder="不填默认为发信邮箱"/></div>
	</div><br/>
	<div class="form-group">
	  <div class="col-sm-offset-2 col-sm-10"><input type="submit" name="submit" value="修改" class="btn btn-primary form-control"/><br/><?php if($conf['mail_name']){?>[<a href="set_mail.php?testmail=1">给 <?php echo $conf['mail_recv']?$conf['mail_recv']:$conf['mail_name']?> 发一封测试邮件</a>]<?php }?>
	 </div><br/>
	</div>
  </form>
</div>
<div class="panel-footer">
<span class="glyphicon glyphicon-info-sign"></span>
使用普通模式发信时，建议使用QQ邮箱，SMTP服务器smtp.qq.com，端口465，密码不是QQ密码也不是邮箱独立密码，是QQ邮箱设置界面生成的<a href="https://service.mail.qq.com/detail/0/75" target="_blank" rel="noreferrer">授权码</a>。<br/>阿里云邮件推送：<a href="https://www.aliyun.com/product/directmail" target="_blank" rel="noreferrer">点此进入</a>｜<a href="https://usercenter.console.aliyun.com/#/manage/ak" target="_blank" rel="noreferrer">获取AK/SK</a>
</div>
</div>
<script>
$("select[name='mail_cloud']").change(function(){
	if($(this).val() == 0){
		$("#frame_set1").show();
		$("#frame_set2").hide();
	}else{
		$("#frame_set1").hide();
		$("#frame_set2").show();
	}
});
</script>
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">短信接口设置</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
	<div class="form-group">
	  <label class="col-sm-2 control-label">接口选择</label>
	  <div class="col-sm-10"><select class="form-control" name="sms_api" default="<?php echo $conf['sms_api']?>"><option value="0">企信通短信接口</option><option value="1">腾讯云短信接口</option><option value="2">阿里云短信接口</option><option value="3">ThinkAPI短信接口</option><option value="4">短信宝短信接口</option><option value="5">思云网络短信接口</option></select></div>
	</div><br/>
	<div class="form-group" id="showAppId" style="<?php echo $conf['sms_api']==0||$conf['sms_api']==3?'display:none;':null; ?>">
	  <label class="col-sm-2 control-label">AppId</label>
	  <div class="col-sm-10"><input type="text" name="sms_appid" value="<?php echo $conf['sms_appid']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">AppKey</label>
	  <div class="col-sm-10"><input type="text" name="sms_appkey" value="<?php echo $conf['sms_appkey']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group" id="showSign" style="<?php echo $conf['sms_api']==0?'display:none;':null; ?>">
	  <label class="col-sm-2 control-label">短信签名内容</label>
	  <div class="col-sm-10"><input type="text" name="sms_sign" value="<?php echo $conf['sms_sign']; ?>" class="form-control"/><font color="green">必须是已添加、并通过审核的短信签名。</font></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">商户注册模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_reg" value="<?php echo $conf['sms_tpl_reg']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">找回密码模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_find" value="<?php echo $conf['sms_tpl_find']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">修改结算账号模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_edit" value="<?php echo $conf['sms_tpl_edit']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">余额不足通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_balance" value="<?php echo $conf['sms_tpl_balance']; ?>" class="form-control" placeholder="留空则不开启"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">用户组到期通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_group" value="<?php echo $conf['sms_tpl_group']; ?>" class="form-control" placeholder="留空则不开启"/></div>
	</div><br/>
	<?php if(class_exists('\\lib\\Complain\\CommUtil')){?><div class="form-group">
	  <label class="col-sm-2 control-label">订单投诉通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_complain" value="<?php echo $conf['sms_tpl_complain']; ?>" class="form-control" placeholder="留空则不开启"/></div>
	</div><br/><?php }?>
	<div class="form-group">
	  <label class="col-sm-2 control-label">新注册商户审核通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_regaudit" value="<?php echo $conf['sms_tpl_regaudit']; ?>" class="form-control" placeholder="留空则不开启"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">商户提现申请通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_apply" value="<?php echo $conf['sms_tpl_apply']; ?>" class="form-control" placeholder="留空则不开启"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">授权域名审核通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_domain" value="<?php echo $conf['sms_tpl_domain']; ?>" class="form-control" placeholder="留空则不开启"/></div>
	</div><br/>
	<?php if(class_exists('\\lib\\WxMchRisk')){?><div class="form-group">
	  <label class="col-sm-2 control-label">渠道商户违规通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_mchrisk" value="<?php echo $conf['sms_tpl_mchrisk']; ?>" class="form-control" placeholder="留空则不开启"/></div>
	</div><br/><?php }?>
	<div class="form-group">
	  <label class="col-sm-2 control-label">风控检测通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_risk" value="<?php echo $conf['sms_tpl_risk']; ?>" class="form-control" placeholder="留空则不开启"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">新订单通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_order" value="<?php echo $conf['sms_tpl_order']; ?>" class="form-control" placeholder="留空则不开启"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">结算通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_settle" value="<?php echo $conf['sms_tpl_settle']; ?>" class="form-control" placeholder="留空则不开启"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">登录通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="sms_tpl_login" value="<?php echo $conf['sms_tpl_login']; ?>" class="form-control" placeholder="留空则不开启"/></div>
	</div><br/>
	<div class="form-group">
	  <div class="col-sm-offset-2 col-sm-10"><input type="submit" name="submit" value="修改" class="btn btn-primary form-control"/><br/>
	 </div><br/>
	</div>
  </form>
</div>
<div class="panel-footer">
<span class="glyphicon glyphicon-info-sign"></span>
腾讯云短信接口：<a href="https://console.cloud.tencent.com/sms/smslist" target="_blank" rel="noreferrer">点此进入</a><br/>阿里云短信接口：<a href="https://dysms.console.aliyun.com/dysms.htm" target="_blank" rel="noreferrer">点此进入</a><br/>ThinkAPI短信接口：<a href="https://www.kancloud.cn/topthink-doc/think-api/2203721" target="_blank" rel="noreferrer">点此进入</a>，签名内容处填写签名ID<br/>企信通短信接口：<a href="http://sms.php.gs/" target="_blank" rel="noreferrer">点此进入</a><br/>
短信宝短信接口：<a href="https://www.smsbao.com/" target="_blank" rel="noreferrer">点此进入</a>，模板ID处写模板内容（不含签名，验证码用{code}代替）<br/>
短信验证码模板只需要1个验证码变量code即可。
</div>
</div>
</div>
</div>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
var items = $("select[default]");
for (i = 0; i < items.length; i++) {
	$(items[i]).val($(items[i]).attr("default")||0);
}
$("select[name='sms_api']").change(function(){
	if($(this).val() == 0){
		$("#showAppId").hide();
		$("#showSign").hide();
	}else if($(this).val() == 3){
		$("#showAppId").hide();
		$("#showSign").show();
	}else{
		$("#showAppId").show();
		$("#showSign").show();
	}
});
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
