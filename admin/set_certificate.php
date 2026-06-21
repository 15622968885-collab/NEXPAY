<?php
/**
 * 实名认证设置
**/
include("../includes/common.php");
$title='实名认证设置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();
$alipay_channel = $DB->getAll("SELECT * FROM pre_channel WHERE plugin='alipay'");
?>
<style>
.settings-container {padding: 24px; max-width: 1400px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
</style>
<div class="settings-container">
<div id="certificate-settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">实名认证接口</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
    <div class="form-group">
	  <label class="col-sm-3 control-label">是否开启实名认证</label>
	  <div class="col-sm-9"><select class="form-control" name="cert_open" default="<?php echo $conf['cert_open']?>"><option value="0">关闭</option><option value="1">支付宝身份验证</option><option value="3">支付宝实名信息验证</option><option value="5">阿里云金融级实人认证</option><option value="4">微信扫码实名认证</option><option value="2">手机号三要素实名认证</option><option value="6">思云网络实名认证</option></select></div>
	</div><br/>
	<div id="setform2" style="<?php echo $conf['cert_open']!=1&&$conf['cert_open']!=3?'display:none;':null; ?>">
    <div class="form-group">
	  <label class="col-sm-3 control-label">支付宝通道选择</label>
	  <div class="col-sm-9"><select class="form-control" name="cert_channel" default="<?php echo $conf['cert_channel']?>"><option value="0">关闭</option><?php foreach($alipay_channel as $channel){echo '<option value="'.$channel['id'].'">'.$channel['name'].'</option>';} ?></select><font color="green">请先添加支付插件为alipay的支付通道</font></div>
	</div><br/>
	</div>
	<div id="setform3" style="<?php echo $conf['cert_open']!=2?'display:none;':null; ?>">
    <div class="form-group">
	  <label class="col-sm-3 control-label">APPCODE</label>
	  <div class="col-sm-9"><input type="text" name="cert_appcode" value="<?php echo $conf['cert_appcode']; ?>" class="form-control" placeholder=""/></div>
	</div><br/>
	</div>
	<div id="setform4" style="<?php echo $conf['cert_open']!=4?'display:none;':null; ?>">
    <div class="form-group">
	  <label class="col-sm-3 control-label">腾讯云SecretId</label>
	  <div class="col-sm-9"><input type="text" name="cert_qcloudid" value="<?php echo $conf['cert_qcloudid']; ?>" class="form-control" placeholder=""/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">腾讯云SecretKey</label>
	  <div class="col-sm-9"><input type="text" name="cert_qcloudkey" value="<?php echo $conf['cert_qcloudkey']; ?>" class="form-control" placeholder=""/></div>
	</div><br/>
	</div>
	<div id="setform5" style="<?php echo $conf['cert_open']!=5?'display:none;':null; ?>">
    <div class="form-group">
	  <label class="col-sm-3 control-label">阿里云AccessKeyId</label>
	  <div class="col-sm-9"><input type="text" name="cert_aliyunid" value="<?php echo $conf['cert_aliyunid']; ?>" class="form-control" placeholder=""/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">阿里云AccessKeySecret</label>
	  <div class="col-sm-9"><input type="text" name="cert_aliyunkey" value="<?php echo $conf['cert_aliyunkey']; ?>" class="form-control" placeholder=""/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">阿里云认证场景ID</label>
	  <div class="col-sm-9"><input type="text" name="cert_aliyunsceneid" value="<?php echo $conf['cert_aliyunsceneid']; ?>" class="form-control" placeholder="阿里云金融级实人认证-接入设置里面"/></div>
	</div><br/>
	</div>
	<div id="setform_siyun" style="<?php echo $conf['cert_open']!=6?'display:none;':null; ?>">
    <div class="form-group">
	  <label class="col-sm-3 control-label">思云网络AppID</label>
	  <div class="col-sm-9"><input type="text" name="cert_siyun_appid" value="<?php echo $conf['cert_siyun_appid']; ?>" class="form-control" placeholder="思云网络应用AppID"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">思云网络AppSecret</label>
	  <div class="col-sm-9"><input type="text" name="cert_siyun_appkey" value="<?php echo $conf['cert_siyun_appkey']; ?>" class="form-control" placeholder="思云网络应用AppSecret"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">认证方式</label>
	  <div class="col-sm-9"><select class="form-control" name="cert_siyun_type" default="<?php echo $conf['cert_siyun_type']?>"><option value="0">二要素身份校验</option><option value="1">人脸核身（增强版）</option></select><font color="green">二要素：仅校验姓名与身份证号；人脸核身：需要用户进行人脸识别活体检测</font></div>
	</div><br/>
	</div>
	<div id="setform1" style="<?php echo $conf['cert_open']==0?'display:none;':null; ?>">
	<div class="form-group">
	  <label class="col-sm-3 control-label">开启企业认证方式</label>
	  <div class="col-sm-9"><select class="form-control" name="cert_corpopen" default="<?php echo $conf['cert_corpopen']?>"><option value="0">关闭</option><option value="1">开启</option></select></div>
	</div><br/>
	<div id="setform6" style="<?php echo $conf['cert_corpopen']!=1?'display:none;':null; ?>">
	<div class="form-group">
	  <label class="col-sm-3 control-label">企业信息校验接口APPCODE</label>
	  <div class="col-sm-9"><input type="text" name="cert_appcode2" value="<?php echo $conf['cert_appcode2']; ?>" class="form-control" placeholder=""/></div>
	</div><br/>
	</div>
	<div class="form-group">
	  <label class="col-sm-3 control-label">商户强制认证</label>
	  <div class="col-sm-9"><select class="form-control" name="cert_force" default="<?php echo $conf['cert_force']?>"><option value="0">关闭</option><option value="1">开启</option></select><font color="green">开启后商户必须实名认证，才能正常使用支付接口收款</font></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">认证收费金额</label>
	  <div class="col-sm-9"><input type="text" name="cert_money" value="<?php echo $conf['cert_money']; ?>" class="form-control" placeholder="留空则不收费"/><font color="green">如果填写，则每次认证收取该金额，从商户余额中扣除</font></div>
	</div><br/>
	</div>
	<div class="form-group">
	  <div class="col-sm-offset-3 col-sm-9"><input type="submit" name="submit" value="修改" class="btn btn-primary form-control"/><br/>
	 </div>
	</div>
  </form>
</div>
<div class="panel-footer">
<span class="glyphicon glyphicon-info-sign"></span>
支付宝身份验证：需签约"APP支付宝登录"产品，并添加"身份认证初始化服务"和"身份认证开始认证"接口。<br/>
支付宝实名信息验证：需签约"APP支付宝登录"产品，并添加"身份认证初始化服务"和"身份认证开始认证"接口。<br/>
微信扫码实名认证：使用腾讯云人脸核身，需开通<a href="https://console.cloud.tencent.com/faceid" target="_blank" rel="noreferrer">人脸核身</a>产品。<br/>
手机号三要素实名认证：使用阿里云市场API，<a href="https://market.aliyun.com/products/57000002/cmapi00033669.html" target="_blank" rel="noreferrer">点此进入</a>。<br/>
阿里云金融级实人认证：<a href="https://www.aliyun.com/product/cloudauth" target="_blank" rel="noreferrer">点此进入</a>。<br/>
思云网络实名认证：支持二要素身份校验和人脸核身，<a href="https://sms.siyun223.com/" target="_blank" rel="noreferrer">点此进入控制台</a>。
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
$("select[name='cert_open']").change(function(){
	var val = $(this).val();
	if(val == 0){
		$("#setform1").hide();
		$("#setform2").hide();
		$("#setform3").hide();
		$("#setform4").hide();
		$("#setform5").hide();
		$("#setform_siyun").hide();
	}else{
		$("#setform1").show();
		if(val == 1 || val == 3){
			$("#setform2").show();
		}else{
			$("#setform2").hide();
		}
		if(val == 2){
			$("#setform3").show();
		}else{
			$("#setform3").hide();
		}
		if(val == 4){
			$("#setform4").show();
		}else{
			$("#setform4").hide();
		}
		if(val == 5){
			$("#setform5").show();
		}else{
			$("#setform5").hide();
		}
		if(val == 6){
			$("#setform_siyun").show();
		}else{
			$("#setform_siyun").hide();
		}
	}
});
$("select[name='cert_corpopen']").change(function(){
	if($(this).val() == 1){
		$("#setform6").show();
	}else{
		$("#setform6").hide();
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
