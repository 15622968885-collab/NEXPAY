<?php
/**
 * 转账付款设置
**/
include("../includes/common.php");
$title='转账付款设置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();
$alipay_channel = $DB->getAll("SELECT id,name,plugin FROM pre_channel WHERE plugin IN (SELECT name FROM pre_plugin WHERE transtypes LIKE '%alipay%')");
$wxpay_channel = $DB->getAll("SELECT id,name,plugin FROM pre_channel WHERE plugin IN (SELECT name FROM pre_plugin WHERE transtypes LIKE '%wxpay%')");
$qqpay_channel = $DB->getAll("SELECT id,name,plugin FROM pre_channel WHERE plugin IN (SELECT name FROM pre_plugin WHERE transtypes LIKE '%qqpay%')");
$bank_channel = $DB->getAll("SELECT id,name,plugin FROM pre_channel WHERE plugin IN (SELECT name FROM pre_plugin WHERE transtypes LIKE '%bank%')");
?>
<style>
.settings-container {padding: 24px; max-width: 1400px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
</style>
<div class="settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">转账付款配置</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
	<div class="form-group">
	  <label class="col-sm-3 control-label">付款方显示名称</label>
	  <div class="col-sm-9"><input type="text" name="transfer_name" value="<?php echo $conf['transfer_name']; ?>" class="form-control" placeholder="支付宝转账时显示"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">付款默认备注</label>
	  <div class="col-sm-9"><input type="text" name="transfer_desc" value="<?php echo $conf['transfer_desc']; ?>" class="form-control" placeholder="微信和QQ转账时显示"/></div>
	</div><hr/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">支付宝转账接口通道</label>
	  <div class="col-sm-9"><select class="form-control" name="transfer_alipay" default="<?php echo $conf['transfer_alipay']?>" onchange="changeAliChannel(this)"><option value="0">关闭</option><?php foreach($alipay_channel as $channel){echo '<option value="'.$channel['id'].'" plugin="'.$channel['plugin'].'">'.$channel['name'].'</option>';} ?><option value="-1">手动转账</option></select><font color="green">请先添加支付插件为alipay的支付通道。需签约"转账到支付宝账户"产品。<br/>若选择"手动转账"，用户提交代付后为待转账状态，需管理员手动转账并更改状态。</font></div>
	</div><br/>
	<?php if(class_exists('\\lib\\AlipaySATF\\AlipaySATF')){?>
	<div class="form-group">
	  <label class="col-sm-3 control-label">支付宝安全发</label>
	  <div class="col-sm-9"><select class="form-control" name="alipay_satf" default="<?php echo $conf['alipay_satf']?>"><option value="0">关闭</option><option value="1">开启</option></select><font color="green" id="alipay_satf_note" style="display:none">需开通安全发-服务商模式才能使用。<br/>订阅"资金单据状态变更通知"、"资金二级商户KYB代进件状态通知接口"，应用网关地址：<?php echo $siteurl?>pay/appgw/<span class="channelid">0</span>/</font></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">支付宝安全发手续费</label>
	  <div class="col-sm-9"><select class="form-control" name="alipay_satf_fee_type" default="<?php echo $conf['alipay_satf_fee_type']?>"><option value="0">从商户余额扣除手续费（默认）</option><option value="1">手续费转账到指定支付宝账户</option></select></div>
	</div><br/>
	<div id="alipay_satf_fee_type_div" style="display:none">
	<div class="form-group">
	  <label class="col-sm-3 control-label">手续费接收支付宝UID</label>
	  <div class="col-sm-9"><input type="text" name="alipay_satf_fee_account" value="<?php echo $conf['alipay_satf_fee_account']; ?>" class="form-control" placeholder="填写2088开头的支付宝UID"/></div>
	</div><br/>
	</div>
	<?php }?>
	<div class="form-group">
	  <label class="col-sm-3 control-label">微信转账接口通道</label>
	  <div class="col-sm-9"><select class="form-control" name="transfer_wxpay" default="<?php echo $conf['transfer_wxpay']?>"><option value="0">关闭</option><?php foreach($wxpay_channel as $channel){echo '<option value="'.$channel['id'].'" plugin="'.$channel['plugin'].'">'.$channel['name'].'</option>';} ?><option value="-1">手动转账</option></select><font color="green">请先添加支付插件为wxpay或wxpayn的支付通道。需申请"企业付款"（V2插件）或"商家转账"（V3插件）产品。</font></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">微信V3转账产品类型</label>
	  <div class="col-sm-9"><select class="form-control" name="transfer_wxpay_type" default="<?php echo $conf['transfer_wxpay_type']?>"><option value="0">商家转账到零钱（旧）</option><option value="1">商家转账（新）</option></select></div>
	</div><br/>
	<div id="transfer_wxpay_new_div" style="display:none">
	<div class="form-group">
	  <label class="col-sm-3 control-label">微信商家转账-场景ID</label>
	  <div class="col-sm-9"><input type="text" name="transfer_wxpay_scene_id" value="<?php echo $conf['transfer_wxpay_scene_id']; ?>" class="form-control" placeholder=""/><font color="green">可前往"微信商户平台-产品中心-商家转账"中申请。如：1001-现金营销</font></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">微信商家转账-报备信息类型</label>
	  <div class="col-sm-9"><input type="text" name="transfer_wxpay_info_type" value="<?php echo $conf['transfer_wxpay_info_type']; ?>" class="form-control" placeholder=""/><font color="green">请根据产品文档确认当前转账场景下需传入的信息类型，需按要求填入，有多个类型时用|隔开</font></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">微信商家转账-报备信息内容</label>
	  <div class="col-sm-9"><input type="text" name="transfer_wxpay_info_content" value="<?php echo $conf['transfer_wxpay_info_content']; ?>" class="form-control" placeholder=""/><font color="green">请根据信息类型，描述当前这笔转账单的转账背景，有多个类型时用|隔开</font></div>
	</div><br/>
	</div>
	<div class="form-group">
	  <label class="col-sm-3 control-label">QQ钱包转账接口通道</label>
	  <div class="col-sm-9"><select class="form-control" name="transfer_qqpay" default="<?php echo $conf['transfer_qqpay']?>"><option value="0">关闭</option><?php foreach($qqpay_channel as $channel){echo '<option value="'.$channel['id'].'" plugin="'.$channel['plugin'].'">'.$channel['name'].'</option>';} ?><option value="-1">手动转账</option></select><font color="green">请先添加支付插件为qqpay的支付通道。需申请"企业付款"产品。</font></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">银行卡转账接口通道</label>
	  <div class="col-sm-9"><select class="form-control" name="transfer_bank" default="<?php echo $conf['transfer_bank']?>"><option value="0">关闭</option><?php foreach($bank_channel as $channel){echo '<option value="'.$channel['id'].'" plugin="'.$channel['plugin'].'">'.$channel['name'].'</option>';} ?><option value="-1">手动转账</option></select><font color="green">请先添加支付插件为alipay的支付通道。需签约"转账到银行卡"产品。或wxpay插件，签约"付款到银行卡"。</font></div>
	</div><hr/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">用户中心代付功能</label>
	  <div class="col-sm-9"><select class="form-control" name="user_transfer" default="<?php echo $conf['user_transfer']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">用户中心创建红包功能</label>
	  <div class="col-sm-9"><select class="form-control" name="user_transfer_red" default="<?php echo $conf['user_transfer_red']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">最小代付金额限制</label>
	  <div class="col-sm-9"><input type="text" name="transfer_minmoney" value="<?php echo $conf['transfer_minmoney']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">最大代付金额限制</label>
	  <div class="col-sm-9"><input type="text" name="transfer_maxmoney" value="<?php echo $conf['transfer_maxmoney']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">每日对单人最大代付笔数限制</label>
	  <div class="col-sm-9"><input type="text" name="transfer_maxlimit" value="<?php echo $conf['transfer_maxlimit']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">代付手续费</label>
	  <div class="col-sm-9"><div class="input-group"><input type="text" name="transfer_rate" value="<?php echo $conf['transfer_rate']; ?>" class="form-control" placeholder="留空则与结算手续费一样"/><span class="input-group-addon">%</span></div></div>
	</div><br/>
	<div class="form-group">
	  <div class="col-sm-offset-3 col-sm-9"><input type="submit" name="submit" value="修改" class="btn btn-primary form-control"/><br/>
	 </div>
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
function changeAliChannel(obj){
	var channel = $(obj).val()
	$(".channelid").text(channel)
}
$("select[name='alipay_satf']").change(function(){
	if($(this).val() == 1){
		$("#alipay_satf_note").show();
	}else{
		$("#alipay_satf_note").hide();
	}
});
$("select[name='alipay_satf_fee_type']").change(function(){
	if($(this).val() == 1){
		$("#alipay_satf_fee_type_div").show();
	}else{
		$("#alipay_satf_fee_type_div").hide();
	}
});
$("select[name='transfer_wxpay_type']").change(function(){
	if($(this).val() == 1){
		$("#transfer_wxpay_new_div").show();
	}else{
		$("#transfer_wxpay_new_div").hide();
	}
})
$(document).ready(function(){
	$("select[name='transfer_alipay']").change()
	$("select[name='alipay_satf']").change()
	$("select[name='alipay_satf_fee_type']").change()
	$("select[name='transfer_wxpay_type']").change()
})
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
