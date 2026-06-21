<?php
/**
 * 消息提醒设置
**/
include("../includes/common.php");
$title='消息提醒设置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();
$errmsg = $CACHE->read('wxtplerrmsg');
if($errmsg){
	$arr = unserialize($errmsg);
	$errmsg = $arr['time'].' - '.$arr['errmsg'];
}
$errmsg2 = $CACHE->read('mailerrmsg');
if($errmsg2){
	$arr = unserialize($errmsg2);
	$errmsg2 = $arr['time'].' - '.$arr['errmsg'];
}
?>
<style>
.settings-container {padding: 24px; max-width: 1400px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
.wxparam{display: inline;width: 100px; margin: 0 3px;}
</style>
<div class="settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">微信公众号消息</h3></div>
<div class="panel-body">
<?php if($errmsg){?><div class="alert alert-warning">上一次报错信息：<?php echo $errmsg;?></div><?php }?>
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
	<div class="form-group">
	  <label class="col-sm-2 control-label">公众号消息开关</label>
	  <div class="col-sm-10"><select class="form-control" name="wxnotice" default="<?php echo $conf['wxnotice']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">新订单通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="wxnotice_tpl_order" value="<?php echo $conf['wxnotice_tpl_order']; ?>" class="form-control" placeholder="留空则不开启此消息"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">新订单通知模板参数</label>
	  <div class="col-sm-10"><input type="text" name="wxnotice_tpl_order_no" value="<?php echo $conf['wxnotice_tpl_order_no']; ?>" class="form-control wxparam" placeholder="订单编号"/><input type="text" name="wxnotice_tpl_order_name" value="<?php echo $conf['wxnotice_tpl_order_name']; ?>" class="form-control wxparam" placeholder="商品名称"/><input type="text" name="wxnotice_tpl_order_money" value="<?php echo $conf['wxnotice_tpl_order_money']; ?>" class="form-control wxparam" placeholder="订单金额"/><input type="text" name="wxnotice_tpl_order_time" value="<?php echo $conf['wxnotice_tpl_order_time']; ?>" class="form-control wxparam" placeholder="交易时间"/><input type="text" name="wxnotice_tpl_order_outno" value="<?php echo $conf['wxnotice_tpl_order_outno']; ?>" class="form-control wxparam" placeholder="外部订单号"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">结算通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="wxnotice_tpl_settle" value="<?php echo $conf['wxnotice_tpl_settle']; ?>" class="form-control" placeholder="留空则不开启此消息"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">结算通知模板参数</label>
	  <div class="col-sm-10"><input type="text" name="wxnotice_tpl_settle_type" value="<?php echo $conf['wxnotice_tpl_settle_type']; ?>" class="form-control wxparam" placeholder="交易类型"/><input type="text" name="wxnotice_tpl_settle_account" value="<?php echo $conf['wxnotice_tpl_settle_account']; ?>" class="form-control wxparam" placeholder="结算账号"/><input type="text" name="wxnotice_tpl_settle_money" value="<?php echo $conf['wxnotice_tpl_settle_money']; ?>" class="form-control wxparam" placeholder="结算金额"/><input type="text" name="wxnotice_tpl_settle_realmoney" value="<?php echo $conf['wxnotice_tpl_settle_realmoney']; ?>" class="form-control wxparam" placeholder="实际到账"/><input type="text" name="wxnotice_tpl_settle_time" value="<?php echo $conf['wxnotice_tpl_settle_time']; ?>" class="form-control wxparam" placeholder="结算时间"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">登录通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="wxnotice_tpl_login" value="<?php echo $conf['wxnotice_tpl_login']; ?>" class="form-control" placeholder="留空则不开启此消息"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">登录通知模板参数</label>
	  <div class="col-sm-10"><input type="text" name="wxnotice_tpl_login_user" value="<?php echo $conf['wxnotice_tpl_login_user']; ?>" class="form-control wxparam" placeholder="登录帐号"/><input type="text" name="wxnotice_tpl_login_time" value="<?php echo $conf['wxnotice_tpl_login_time']; ?>" class="form-control wxparam" placeholder="登录时间"/><input type="text" name="wxnotice_tpl_login_name" value="<?php echo $conf['wxnotice_tpl_login_name']; ?>" class="form-control wxparam" placeholder="登录平台"/><input type="text" name="wxnotice_tpl_login_ip" value="<?php echo $conf['wxnotice_tpl_login_ip']; ?>" class="form-control wxparam" placeholder="IP地址"/><input type="text" name="wxnotice_tpl_login_iploc" value="<?php echo $conf['wxnotice_tpl_login_iploc']; ?>" class="form-control wxparam" placeholder="IP归属地"/></div>
	</div><br/>
	<?php if(class_exists('\\lib\\Complain\\CommUtil')){?><div class="form-group">
	  <label class="col-sm-2 control-label">交易投诉通知模板ID</label>
	  <div class="col-sm-10"><input type="text" name="wxnotice_tpl_complain" value="<?php echo $conf['wxnotice_tpl_complain']; ?>" class="form-control" placeholder="留空则不开启此消息"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">交易投诉通知模板参数</label>
	  <div class="col-sm-10"><input type="text" name="wxnotice_tpl_complain_order_no" value="<?php echo $conf['wxnotice_tpl_complain_order_no']; ?>" class="form-control wxparam" placeholder="订单编号"/><input type="text" name="wxnotice_tpl_complain_time" value="<?php echo $conf['wxnotice_tpl_complain_time']; ?>" class="form-control wxparam" placeholder="投诉时间"/><input type="text" name="wxnotice_tpl_complain_reason" value="<?php echo $conf['wxnotice_tpl_complain_reason']; ?>" class="form-control wxparam" placeholder="投诉原因"/><input type="text" name="wxnotice_tpl_complain_type" value="<?php echo $conf['wxnotice_tpl_complain_type']; ?>" class="form-control wxparam" placeholder="投诉状态"/><input type="text" name="wxnotice_tpl_complain_name" value="<?php echo $conf['wxnotice_tpl_complain_name']; ?>" class="form-control wxparam" placeholder="商品名称"/></div>
	</div><br/><?php }?>
	<div class="form-group">
	  <label class="col-sm-2 control-label">余额不足提醒模板ID</label>
	  <div class="col-sm-10"><input type="text" name="wxnotice_tpl_balance" value="<?php echo $conf['wxnotice_tpl_balance']; ?>" class="form-control" placeholder="留空则不开启此消息"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-2 control-label">余额不足提醒模板参数</label>
	  <div class="col-sm-10"><input type="text" name="wxnotice_tpl_balance_user" value="<?php echo $conf['wxnotice_tpl_balance_user']; ?>" class="form-control wxparam" placeholder="用户名"/><input type="text" name="wxnotice_tpl_balance_time" value="<?php echo $conf['wxnotice_tpl_balance_time']; ?>" class="form-control wxparam" placeholder="当前时间"/><input type="text" name="wxnotice_tpl_balance_money" value="<?php echo $conf['wxnotice_tpl_balance_money']; ?>" class="form-control wxparam" placeholder="当前余额"/><input type="text" name="wxnotice_tpl_balance_msg" value="<?php echo $conf['wxnotice_tpl_balance_msg']; ?>" class="form-control wxparam" placeholder="温馨提示"/></div>
	</div><br/>
	<div class="form-group">
	  <div class="col-sm-offset-2 col-sm-10"><input type="submit" name="submit" value="修改" class="btn btn-primary form-control"/><br/>
	 </div><br/>
	</div>
  </form>
</div>
<div class="panel-footer">
<span class="glyphicon glyphicon-info-sign"></span>
用于消息提醒的公众号，和快捷登录使用的公众号一样，也即必须同时开启微信快捷登录才可以使用该功能。<br/>
需申请模板消息的模板，不能用订阅消息！模板参数名类似于thingx、character_stringx、amountx等，在微信模板详情页面查看。<br/>
<b>需要用户在用户中心绑定微信快捷登录，并手动开启才能收到。</b>
</div>
</div>
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">管理员接收消息设置</h3></div>
<div class="panel-body">
<?php if($errmsg2){?><div class="alert alert-warning">上一次报错信息：<?php echo $errmsg2;?></div><?php }?>
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
	<div class="form-group">
	  <label class="col-sm-3 control-label">新注册商户待审核提醒</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_regaudit" default="<?php echo $conf['msgconfig_regaudit']?>"><option value="0">关闭</option><option value="1">开启 - 邮件</option><option value="2">开启 - 群机器人</option><option value="3">开启 - 短信</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">商户手动提现提醒</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_apply" default="<?php echo $conf['msgconfig_apply']?>"><option value="0">关闭</option><option value="1">开启 - 邮件</option><option value="2">开启 - 群机器人</option><option value="3">开启 - 短信</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">授权域名待审核提醒</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_domain" default="<?php echo $conf['msgconfig_domain']?>"><option value="0">关闭</option><option value="1">开启 - 邮件</option><option value="2">开启 - 群机器人</option><option value="3">开启 - 短信</option></select></div>
	</div><br/>
	<?php if(class_exists('\\lib\\Complain\\CommUtil')){?><div class="form-group">
	  <label class="col-sm-3 control-label">全部交易投诉通知</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_complain_all" default="<?php echo $conf['msgconfig_complain_all']?>"><option value="0">关闭</option><option value="1">开启 - 邮件</option><option value="2">开启 - 群机器人</option><option value="3">开启 - 短信</option></select></div>
	</div><br/><?php }?>
	<?php if(class_exists('\\lib\\WxMchRisk')){?><div class="form-group">
	  <label class="col-sm-3 control-label">渠道商户违规通知</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_mchrisk_all" default="<?php echo $conf['msgconfig_mchrisk_all']?>"><option value="0">关闭</option><option value="1">开启 - 邮件</option><option value="2">开启 - 群机器人</option><option value="3">开启 - 短信</option></select></div>
	</div><br/><?php }?>
	<div class="form-group">
	  <label class="col-sm-3 control-label">风控检测提醒</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_risk" default="<?php echo $conf['msgconfig_risk']?>"><option value="0">关闭</option><option value="1">开启 - 邮件</option><option value="2">开启 - 群机器人</option><option value="3">开启 - 短信</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">群机器人Webhook地址</label>
	  <div class="col-sm-9"><input type="text" name="msgrobot_url" value="<?php echo $conf['msgrobot_url']; ?>" class="form-control"/><font color="green">仅支持填写企业微信、钉钉、飞书群机器人的Webhook地址</font></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">管理员手机号码</label>
	  <div class="col-sm-9"><input type="text" name="msgrobot_phone" value="<?php echo $conf['msgrobot_phone']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <div class="col-sm-offset-3 col-sm-9"><input type="submit" name="submit" value="修改" class="btn btn-primary form-control"/><br/>
	 </div><br/>
	</div>
  </form>
</div>
</div>
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">用户接收消息设置</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
	<h4 style="text-align: center;">用户接收消息渠道开关</h4>
	<div class="form-group">
	  <label class="col-sm-3 control-label">邮件消息开关</label>
	  <div class="col-sm-9"><select class="form-control" name="mailnotice" default="<?php echo $conf['mailnotice']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">短信消息开关</label>
	  <div class="col-sm-9"><select class="form-control" name="smsnotice" default="<?php echo $conf['smsnotice']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">企业微信/钉钉/飞书群机器人开关</label>
	  <div class="col-sm-9"><select class="form-control" name="robotnotice" default="<?php echo $conf['robotnotice']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/>
	<h4 style="text-align: center;">用户接收消息类型开关</h4>
	<div class="form-group">
	  <label class="col-sm-3 control-label">新订单通知</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_order" default="<?php echo $conf['msgconfig_order']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">结算通知</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_settle" default="<?php echo $conf['msgconfig_settle']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/>
	<?php if(class_exists('\\lib\\Complain\\CommUtil')){?><div class="form-group">
	  <label class="col-sm-3 control-label">交易投诉通知</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_complain" default="<?php echo $conf['msgconfig_complain']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/><?php }?>
	<?php if(class_exists('\\lib\\WxMchRisk')){?><div class="form-group">
	  <label class="col-sm-3 control-label">渠道商户违规通知</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_mchrisk" default="<?php echo $conf['msgconfig_mchrisk']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/><?php }?>
	<div class="form-group">
	  <label class="col-sm-3 control-label">余额不足提醒</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_balance" default="<?php echo $conf['msgconfig_balance']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">用户组到期提醒</label>
	  <div class="col-sm-9"><select class="form-control" name="msgconfig_group" default="<?php echo $conf['msgconfig_group']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/>
  	<div class="form-group">
	  <div class="col-sm-offset-3 col-sm-9"><input type="submit" name="submit" value="修改" class="btn btn-primary form-control"/><br/>
	 </div><br/>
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
