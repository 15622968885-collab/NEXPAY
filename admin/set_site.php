<?php
include("../includes/common.php");
$title=_elang('settings.site_config');
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();
?>
<style>
.settings-container {padding: 24px; max-width: 1400px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
</style>
<div class="settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title"><?php echo _elang('settings.site_config'); ?></h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.site_name'); ?></label>
	  <div class="col-sm-9"><input type="text" name="sitename" value="<?php echo $conf['sitename']; ?>" class="form-control" required/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.home_title'); ?></label>
	  <div class="col-sm-9"><input type="text" name="title" value="<?php echo $conf['title']; ?>" class="form-control" required/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.keywords'); ?></label>
	  <div class="col-sm-9"><input type="text" name="keywords" value="<?php echo $conf['keywords']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.description'); ?></label>
	  <div class="col-sm-9"><input type="text" name="description" value="<?php echo $conf['description']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.org_name'); ?></label>
	  <div class="col-sm-9"><input type="text" name="orgname" value="<?php echo $conf['orgname']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.callback_url'); ?></label>
	  <div class="col-sm-9"><input type="text" name="localurl" value="<?php echo $conf['localurl']; ?>" class="form-control" placeholder="<?php echo _elang('settings.leave_empty_same_site'); ?>"/><font color="green"><?php echo _elang('settings.callback_url_tip'); ?></font></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.api_url'); ?></label>
	  <div class="col-sm-9"><input type="text" name="apiurl" value="<?php echo $conf['apiurl']; ?>" class="form-control" placeholder="<?php echo _elang('settings.leave_empty_same_site'); ?>"/><font color="green"><?php echo _elang('settings.api_url_tip'); ?></font></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.contact_email'); ?></label>
	  <div class="col-sm-9"><input type="text" name="email" value="<?php echo $conf['email']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.customer_qq'); ?></label>
	  <div class="col-sm-9"><input type="text" name="kfqq" value="<?php echo $conf['kfqq']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.group_link'); ?></label>
	  <div class="col-sm-9"><input type="text" name="qqqun" value="<?php echo $conf['qqqun']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.app_download_link'); ?></label>
	  <div class="col-sm-9"><input type="text" name="appurl" value="<?php echo $conf['appurl']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.user_verify_method'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="verifytype" default="<?php echo $conf['verifytype']?>"><option value="0"><?php echo _elang('settings.email_verify'); ?></option><option value="1"><?php echo _elang('settings.phone_verify'); ?></option><option value="2">无需验证</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.open_register'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="reg_open" default="<?php echo $conf['reg_open']?>"><option value="1"><?php echo _elang('settings.open'); ?></option><option value="0"><?php echo _elang('settings.close'); ?></option><option value="2"><?php echo _elang('settings.invite_only'); ?></option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label">注册默认用户组</label>
	  <div class="col-sm-9">
		<select class="form-control" name="reg_gid" default="<?php echo $conf['reg_gid']?>">
			<option value="0">默认用户组</option>
			<?php
			$groups = $DB->getAll("SELECT gid, name FROM pre_group ORDER BY gid ASC");
			foreach($groups as $group){
				echo '<option value="'.$group['gid'].'">'.$group['name'].'</option>';
			}
			?>
		</select>
		<font color="green">新注册用户将自动分配到此用户组，影响费率和权限配置</font>
	  </div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.settle_account_optional'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="reg_input_settle" default="<?php echo $conf['reg_input_settle']?>"><option value="0"><?php echo _elang('settings.no'); ?></option><option value="1"><?php echo _elang('settings.yes'); ?></option></select><font color="green"><?php echo _elang('settings.settle_account_optional_tip'); ?></font></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.register_review'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="user_review" default="<?php echo $conf['user_review']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.register_pay'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="reg_pay" default="<?php echo $conf['reg_pay']?>"><option value="1"><?php echo _elang('settings.open'); ?></option><option value="0"><?php echo _elang('settings.close'); ?></option></select></div>
	</div><br/>
	<div id="reg_pay_div" style="<?php echo $conf['reg_pay']==0?'display:none;':null; ?>">
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.register_pay_amount'); ?></label>
	  <div class="col-sm-9"><input type="text" name="reg_pay_price" value="<?php echo $conf['reg_pay_price']; ?>" class="form-control"/></div>
	</div><br/>
	</div>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.user_edit_api_info'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="user_settings_edit" default="<?php echo $conf['user_settings_edit']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.test_payment'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="test_open" default="<?php echo $conf['test_open']?>"><option value="1"><?php echo _elang('settings.open'); ?></option><option value="0"><?php echo _elang('settings.close'); ?></option></select></div>
	</div><br/>
	<div id="setform3" style="<?php echo $conf['test_open']==0?'display:none;':null; ?>">
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.test_payment_merchant_id'); ?></label>
	  <div class="col-sm-9"><input type="text" name="test_pay_uid" value="<?php echo $conf['test_pay_uid']; ?>" class="form-control" placeholder="<?php echo _elang('settings.fill_merchant_uid'); ?>"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.test_payment_captcha'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="captcha_open_test" default="<?php echo $conf['captcha_open_test']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select></div>
	</div><br/>
	</div>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.geetest_captcha_id'); ?></label>
	  <div class="col-sm-9"><input type="text" name="captcha_id" value="<?php echo $conf['captcha_id']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.geetest_captcha_key'); ?></label>
	  <div class="col-sm-9"><input type="text" name="captcha_key" value="<?php echo $conf['captcha_key']; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.geetest_version'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="captcha_version" default="<?php echo $conf['captcha_version']?>"><option value="0">V3.0</option><option value="1">V4.0</option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.login_captcha'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="captcha_open_login" default="<?php echo $conf['captcha_open_login']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.key_login'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="close_keylogin" default="<?php echo $conf['close_keylogin']?>"><option value="1"><?php echo _elang('settings.close'); ?></option><option value="0"><?php echo _elang('settings.open'); ?></option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.user_center_style'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="user_style" default="<?php echo $conf['user_style']?>"><option value="0"><?php echo _elang('settings.black_style_1'); ?></option><option value="1"><?php echo _elang('settings.black_style_2'); ?></option><option value="2"><?php echo _elang('settings.brown_style_1'); ?></option><option value="3"><?php echo _elang('settings.brown_style_2'); ?></option><option value="4"><?php echo _elang('settings.blue_style_1'); ?></option><option value="5"><?php echo _elang('settings.blue_style_2'); ?></option><option value="6"><?php echo _elang('settings.purple_style_1'); ?></option><option value="7"><?php echo _elang('settings.purple_style_2'); ?></option></select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.static_cdn'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="cdnpublic" default="<?php echo $conf['cdnpublic']?>">
	  <option value="2">ZstaticCDN</option>
	  <option value="4">未闻花名CDN</option>
	  <option value="1">360CDN</option>
	  <option value="0"><?php echo _elang('settings.local'); ?></option>
	  </select></div>
	</div><br/>
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.homepage_mode'); ?></label>
	  <div class="col-sm-9"><select class="form-control" name="homepage" default="<?php echo $conf['homepage']?>"><option value="0"><?php echo _elang('settings.default_homepage'); ?></option><option value="1"><?php echo _elang('settings.redirect_login'); ?></option><option value="2"><?php echo _elang('settings.show_other_url'); ?></option></select></div>
	</div><br/>
	<div id="setform4" style="<?php echo $conf['homepage']!=2?'display:none;':null; ?>">
	<div class="form-group">
	  <label class="col-sm-3 control-label"><?php echo _elang('settings.display_url'); ?></label>
	  <div class="col-sm-9"><input type="text" name="homepage_url" value="<?php echo $conf['homepage_url']; ?>" class="form-control" placeholder="<?php echo _elang('settings.frame_display'); ?>"/></div>
	</div><br/>
	</div>
	<div class="form-group">
	  <div class="col-sm-offset-3 col-sm-9"><input type="submit" name="submit" value="<?php echo _elang('settings.save'); ?>" class="btn btn-primary"/><br/>
	 </div>
	</div>
  </form>
</div>
</div>
</div>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
var LANG = {
    save_success: '<?php echo _elang("settings.save_success"); ?>',
    success: '<?php echo _elang("common.success"); ?>',
    server_error: '<?php echo _elang("settings.server_error"); ?>'
};
var items = $("select[default]");
for (i = 0; i < items.length; i++) {
	$(items[i]).val($(items[i]).attr("default")||0);
}
$("select[name='reg_open']").change(function(){
	if($(this).val() == 0){
		$("#setform1").hide();
	}else{
		$("#setform1").show();
	}
});
$("select[name='reg_pay']").change(function(){
	if($(this).val() == 1){
		$("#reg_pay_div").show();
	}else{
		$("#reg_pay_div").hide();
	}
});
$("select[name='test_open']").change(function(){
	if($(this).val() == 1){
		$("#setform3").show();
	}else{
		$("#setform3").hide();
	}
});
$("select[name='homepage']").change(function(){
	if($(this).val() == 2){
		$("#setform4").show();
	}else{
		$("#setform4").hide();
	}
});
function saveSetting(obj){
	if($("input[name='localurl_alipay']").length>0 && $("input[name='localurl_alipay']").val()!=''){
		checkURL("input[name='localurl_alipay']");
	}
	if($("input[name='localurl_wxpay']").length>0 && $("input[name='localurl_wxpay']").val()!=''){
		checkURL("input[name='localurl_wxpay']");
	}
	if($("input[name='localurl']").length>0 && $("input[name='localurl']").val()!=''){
		checkURL("input[name='localurl']");
	}
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax.php?act=set',
		data : $(obj).serialize(),
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				showSuccessAlert(LANG.save_success, LANG.success, function(){
				  window.location.reload()
				});
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert(LANG.server_error);
			return false;
		}
	});
	return false;
}
function checkURL(obj)
{
	var url = $(obj).val();
	if (url.indexOf(" ")>=0){
		url = url.replace(/ /g,"");
	}
	if (url.toLowerCase().indexOf("http://")<0 && url.toLowerCase().indexOf("https://")<0){
		url = "http://"+url;
	}
	if (url.slice(url.length-1)!="/"){
		url = url+"/";
	}
	$(obj).val(url);
}
</script>
</body>
</html>
