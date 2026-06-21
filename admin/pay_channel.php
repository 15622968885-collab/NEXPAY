<?php
include("../includes/common.php");
$title=_elang('pay_channel.title');
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

if(!function_exists('isPluginEnabled')){
    function isPluginEnabled($identifier){
        $data_file = ROOT . 'plugins_extension/' . $identifier . '/.data.json';
        if(is_file($data_file)){
            $data = json_decode(file_get_contents($data_file), true);
            return isset($data['enabled']) ? (bool)$data['enabled'] : false;
        }
        return false;
    }
}

$gateway_lock_file = ROOT . 'plugins_extension/gateway_lock/lock.txt';
$gateway_locked = isPluginEnabled('gateway_lock') && is_file($gateway_lock_file);
?>
<style>
.type-logo{width: 18px;margin-top: -2px;padding-right: 4px;}
.gateway-lock-alert{background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%); border: 1px solid #fc8181; border-radius: 8px; padding: 16px 20px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;}
.gateway-lock-alert .lock-icon{width: 40px; height: 40px; background: #e53e3e; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px;}
.gateway-lock-alert .lock-content h4{margin: 0 0 4px 0; color: #c53030; font-size: 16px; font-weight: 600;}
.gateway-lock-alert .lock-content p{margin: 0; color: #742a2a; font-size: 13px;}
.gateway-locked .btn{opacity: 0.5; cursor: not-allowed !important; pointer-events: none;}
</style>
  <div class="container-fluid" style="padding-top:70px;">
    <div class="col-md-10 center-block" style="float: none;">
<?php if($gateway_locked): ?>
<div class="gateway-lock-alert">
    <div class="lock-icon"><i class="ri-lock-line"></i></div>
    <div class="lock-content">
        <h4><?php echo _elang('pay_channel.gateway_lock_enabled'); ?></h4>
        <p><?php echo _elang('pay_channel.gateway_lock_desc'); ?></p>
    </div>
</div>
<?php endif; ?>
<?php
$paytype = [];
$type_select = '';
$rs = $DB->getAll("SELECT * FROM pre_type ORDER BY id ASC");
foreach($rs as $row){
	$paytype[$row['id']] = $row['showname'];
	$type_select .= '<option value="'.$row['id'].'">'.$row['showname'].'</option>';
}
unset($rs);

$plugin_select = '';
$rs = $DB->getAll("SELECT name,showname FROM pre_plugin WHERE types LIKE '%pay%' ORDER BY name ASC");
foreach($rs as $row){
	$plugin_select .= '<option value="'.$row['name'].'">'.$row['showname'].'</option>';
}
unset($rs);

$list = $DB->getAll("SELECT A.*,B.name typename FROM pre_channel A LEFT JOIN pre_type B ON A.type=B.id ORDER BY A.id ASC");
?>
<div class="modal" id="modal-store" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content animated flipInX">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="modal-title"><i class="ri-add-circle-line"></i> <?php echo _elang('pay_channel.channel_modify_add'); ?></h4>
      </div>
      <div class="modal-body">
        <form class="form-horizontal" id="form-store">
          <input type="hidden" name="action" id="action"/>
          <input type="hidden" name="id" id="id"/>
          <div class="form-group">
            <label class="col-sm-3 control-label"><?php echo _elang('pay_channel.display_name'); ?></label>
            <div class="col-sm-9">
              <input type="text" class="form-control" name="name" id="name" placeholder="<?php echo _elang('pay_channel.display_name_placeholder'); ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label"><?php echo _elang('pay_channel.pay_method'); ?></label>
            <div class="col-sm-9">
              <select name="type" id="type" class="form-control" onchange="changeType()">
                <option value="0"><?php echo _elang('pay_channel.select_pay_method'); ?></option><?php echo $type_select; ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label"><?php echo _elang('pay_channel.pay_plugin'); ?></label>
            <div class="col-sm-9">
              <select name="plugin" id="plugin" class="form-control">
                <option value="0"><?php echo _elang('pay_channel.select_pay_plugin'); ?></option><?php echo $plugin_select; ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label"><?php echo _elang('pay_channel.share_rate'); ?></label>
            <div class="col-sm-9">
              <div class="input-group"><input type="text" class="form-control" name="rate" id="rate" value="100" placeholder="<?php echo _elang('pay_channel.share_rate_placeholder'); ?>"><span class="input-group-addon">%</span></div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label"><?php echo _elang('pay_channel.channel_cost'); ?></label>
            <div class="col-sm-9">
              <div class="input-group"><input type="text" class="form-control" name="costrate" id="costrate" value="" placeholder="<?php echo _elang('pay_channel.channel_cost_placeholder'); ?>"><span class="input-group-addon">%</span></div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label"><?php echo _elang('pay_channel.min_pay_amount'); ?></label>
            <div class="col-sm-9">
              <input type="text" class="form-control" name="paymin" id="paymin" value="" placeholder="<?php echo _elang('pay_channel.min_pay_amount_placeholder'); ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label"><?php echo _elang('pay_channel.max_pay_amount'); ?></label>
            <div class="col-sm-9">
              <input type="text" class="form-control" name="paymax" id="paymax" value="" placeholder="<?php echo _elang('pay_channel.max_pay_amount_placeholder'); ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label"><?php echo _elang('pay_channel.daily_limit'); ?></label>
            <div class="col-sm-9">
              <input type="text" class="form-control" name="daytop" id="daytop" value="0" placeholder="<?php echo _elang('pay_channel.daily_limit_placeholder'); ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label"><?php echo _elang('pay_channel.daily_max_orders'); ?></label>
            <div class="col-sm-9">
              <input type="text" class="form-control" name="daymaxorder" id="daymaxorder" value="0" placeholder="<?php echo _elang('pay_channel.daily_max_orders_placeholder'); ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label"><?php echo _elang('pay_channel.fee_deduct_mode'); ?></label>
            <div class="col-sm-9">
              <select name="mode" id="mode" class="form-control" onchange="changeMode()">
                <option value="0"><?php echo _elang('pay_channel.balance_deduct'); ?></option>
                <option value="1"><?php echo _elang('pay_channel.order_add_fee'); ?></option>
              </select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _elang('pay_channel.close'); ?></button>
        <button type="button" class="btn btn-primary" id="store" onclick="save()"><i class="ri-save-line"></i> <?php echo _elang('pay_channel.save'); ?></button>
      </div>
    </div>
  </div>
</div>

<div class="panel panel-primary">
  <div class="panel-heading" style="display: flex; justify-content: space-between; align-items: center;">
    <span class="panel-title" style="margin: 0;"><?php echo _elang('pay_channel.channel_list'); ?></span>
    <a class="btn btn-primary btn-sm" onclick="addframe()"><i class="ri-add-circle-line"></i> <?php echo _elang('pay_channel.add_channel'); ?></a>
  </div>
  <div class="table-responsive <?php echo $gateway_locked ? 'gateway-locked' : ''; ?>">
    <table class="table table-striped">
      <thead><tr><th><?php echo _elang('pay_channel.id'); ?></th><th><?php echo _elang('pay_channel.name'); ?></th><th><?php echo _elang('pay_channel.pay_method'); ?></th><th><?php echo _elang('pay_channel.pay_plugin'); ?></th><th><?php echo _elang('pay_channel.today_income'); ?></th><th><?php echo _elang('pay_channel.success_rate'); ?></th><th><?php echo _elang('pay_channel.status'); ?></th><th><?php echo _elang('pay_channel.operation'); ?></th></tr></thead>
      <tbody>
<?php
foreach($list as $res)
{
if($gateway_locked){
    echo '<tr><td><span style="font-weight:600;">'.$res['id'].'</span></td><td>'.$res['name'].'</td><td><img src="/assets/icon/'.$res['typename'].'.ico" class="type-logo" onerror="this.style.display=\'none\'">'.$paytype[$res['type']].'</td><td><a href="javascript:showPlugin(\''.$res['plugin'].'\')">'.$res['plugin'].'</a></td><td>['._elang('pay_channel.refresh').']</td><td>['._elang('pay_channel.refresh').']</td><td>'.($res['status']==1?'<span class="label label-success" style="opacity:0.5;cursor:not-allowed;">'._elang('pay_channel.enabled').'</span>':'<span class="label label-warning" style="opacity:0.5;cursor:not-allowed;">'._elang('pay_channel.disabled').'</span>').'</td><td><span class="btn btn-xs btn-info" style="opacity:0.5;cursor:not-allowed;">'._elang('pay_channel.edit').'</span>&nbsp;<span class="btn btn-xs btn-default" style="opacity:0.5;cursor:not-allowed;">'._elang('pay_channel.copy').'</span>&nbsp;<span class="btn btn-xs btn-primary" style="opacity:0.5;cursor:not-allowed;">'._elang('pay_channel.config').'</span>&nbsp;<span class="btn btn-xs btn-danger" style="opacity:0.5;cursor:not-allowed;">'._elang('pay_channel.delete').'</span>&nbsp;<span class="btn btn-xs btn-default" style="opacity:0.5;cursor:not-allowed;">'._elang('pay_channel.test').'</span></td></tr>';
}else{
    echo '<tr><td><span style="font-weight:600;">'.$res['id'].'</span></td><td>'.$res['name'].'</td><td><img src="/assets/icon/'.$res['typename'].'.ico" class="type-logo" onerror="this.style.display=\'none\'">'.$paytype[$res['type']].'</td><td><a href="javascript:showPlugin(\''.$res['plugin'].'\')">'.$res['plugin'].'</a></td><td><a onclick="getAll(1,'.$res['id'].',this)" style="color:var(--primary-color);cursor:pointer;" title="'._elang('pay_channel.click_get_latest').'">['._elang('pay_channel.refresh').']</a></td><td><a onclick="getSuccessRate('.$res['id'].',this)" style="color:var(--primary-color);cursor:pointer;" title="'._elang('pay_channel.click_get_latest').'">['._elang('pay_channel.refresh').']</a></td><td>'.($res['status']==1?'<a class="label label-success" style="cursor:pointer;" onclick="setStatus('.$res['id'].',0)">'._elang('pay_channel.enabled').'</a>':'<a class="label label-warning" style="cursor:pointer;" onclick="setStatus('.$res['id'].',1)">'._elang('pay_channel.disabled').'</a>').'</td><td><a class="btn btn-xs btn-info" onclick="editframe('.$res['id'].')"><i class="ri-edit-line"></i> '._elang('pay_channel.edit').'</a>&nbsp;<a class="btn btn-xs btn-default" onclick="copyframe('.$res['id'].')"><i class="ri-file-copy-line"></i> '._elang('pay_channel.copy').'</a>&nbsp;<a class="btn btn-xs btn-primary" onclick="editInfo('.$res['id'].')"><i class="ri-settings-3-line"></i> '._elang('pay_channel.config').'</a>&nbsp;<a class="btn btn-xs btn-danger" onclick="delItem('.$res['id'].')"><i class="ri-delete-bin-line"></i> '._elang('pay_channel.delete').'</a>&nbsp;<a onclick="testpay('.$res['id'].')" class="btn btn-xs btn-default"><i class="ri-test-tube-line"></i> '._elang('pay_channel.test').'</a></td></tr>';
}
}
?>
      </tbody>
    </table>
  </div>
</div>
    </div>
  </div>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
<?php if($gateway_locked): ?>
var gatewayLocked = true;
function gatewayLockAlert(){
    layer.alert('<?php echo _elang("pay_channel.gateway_lock_alert"); ?>', {
        icon: 0,
        title: '<i class="ri-lock-line"></i> <?php echo _elang("pay_channel.gateway_lock_enabled"); ?>'
    });
}
<?php else: ?>
var gatewayLocked = false;
<?php endif; ?>
var LANG = {
    add_channel_title: '<?php echo _elang("pay_channel.add_channel_title"); ?>',
    edit_channel_title: '<?php echo _elang("pay_channel.edit_channel_title"); ?>',
    copy_channel_title: '<?php echo _elang("pay_channel.copy_channel_title"); ?>',
    select_pay_plugin: '<?php echo _elang("pay_channel.select_pay_plugin"); ?>',
    ensure_not_empty: '<?php echo _elang("pay_channel.ensure_not_empty"); ?>',
    select_pay_method_alert: '<?php echo _elang("pay_channel.select_pay_method_alert"); ?>',
    select_pay_plugin_alert: '<?php echo _elang("pay_channel.select_pay_plugin_alert"); ?>',
    server_error: '<?php echo _elang("pay_channel.server_error"); ?>',
    confirm_delete: '<?php echo _elang("pay_channel.confirm_delete"); ?>',
    confirm_delete_title: '<?php echo _elang("pay_channel.confirm_delete_title"); ?>',
    config_api_key: '<?php echo _elang("pay_channel.config_api_key"); ?>',
    plugin_name: '<?php echo _elang("pay_channel.plugin_name"); ?>',
    plugin_desc: '<?php echo _elang("pay_channel.plugin_desc"); ?>',
    plugin_url: '<?php echo _elang("pay_channel.plugin_url"); ?>',
    plugin_path: '<?php echo _elang("pay_channel.plugin_path"); ?>',
    plugin_detail: '<?php echo _elang("pay_channel.plugin_detail"); ?>',
    test_pay: '<?php echo _elang("pay_channel.test_pay"); ?>',
    order_name: '<?php echo _elang("pay_channel.order_name"); ?>',
    order_amount: '<?php echo _elang("pay_channel.order_amount"); ?>',
    pay_test: '<?php echo _elang("pay_channel.pay_test"); ?>'
};

function addframe(){
	$("#modal-store").modal('show');
	$("#modal-title").html("<i class='ri-add-circle-line'></i> " + LANG.add_channel_title);
	$("#action").val("add");
	$("#id").val('');
	$("#name").val('');
	$("#rate").val('100');
	$("#costrate").val('');
	$("#type").val(0);
	$("#plugin").val(0);
	$("#daytop").val(0);
	$("#daymaxorder").val(0);
	$("#paymin").val('');
	$("#paymax").val('');
	$("#mode").val(0);
}
function changeType(selectedPlugin){
	var typeid = $("#type").val();
	$("#plugin").empty();
	$("#plugin").append('<option value="0">' + LANG.select_pay_plugin + '</option>');
	if(typeid == 0) return;
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=getPlugins&typeid='+typeid,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				$.each(data.data, function(i, item){
					$("#plugin").append('<option value="'+item.name+'">'+item.showname+'</option>');
				});
				if(selectedPlugin){
					$("#plugin").val(selectedPlugin);
				}
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert(LANG.server_error);
		}
	});
}
function editframe(id){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=getChannel&id='+id,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				$("#modal-store").modal('show');
				$("#modal-title").html("<i class='ri-edit-line'></i> " + LANG.edit_channel_title);
				$("#action").val("edit");
				$("#id").val(data.data.id);
				$("#name").val(data.data.name);
				$("#rate").val(data.data.rate);
				$("#costrate").val(data.data.costrate);
				$("#type").val(data.data.type);
				$("#daytop").val(data.data.daytop);
				$("#daymaxorder").val(data.data.daymaxorder);
				$("#paymin").val(data.data.paymin);
				$("#paymax").val(data.data.paymax);
				$("#mode").val(data.data.mode);
				changeType(data.data.plugin);
				changeMode()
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
}
function copyframe(id){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=getChannel&id='+id,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				$("#modal-store").modal('show');
				$("#modal-title").html("<i class='ri-file-copy-line'></i> " + LANG.copy_channel_title);
				$("#action").val("copy");
				$("#id").val(data.data.id);
				$("#name").val(data.data.name);
				$("#rate").val(data.data.rate);
				$("#costrate").val(data.data.costrate);
				$("#type").val(data.data.type);
				$("#daytop").val(data.data.daytop);
				$("#daymaxorder").val(data.data.daymaxorder);
				$("#paymin").val(data.data.paymin);
				$("#paymax").val(data.data.paymax);
				$("#mode").val(data.data.mode);
				changeType(data.data.plugin);
				changeMode()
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
}
function save(){
	if($("#name").val()==''||$("#rate").val()==''){
		showErrorAlert(LANG.ensure_not_empty);return false;
	}
	if($("#type").val()==0){
		showErrorAlert(LANG.select_pay_method_alert);return false;
	}
	if($("#plugin").val()==0 || $("#plugin").val()==null){
		showErrorAlert(LANG.select_pay_plugin_alert);return false;
	}
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_pay.php?act=saveChannel',
		data : $("#form-store").serialize(),
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.closeAll();
				$("#modal-store").modal('hide');
				showSuccessAlert(data.msg);
				setTimeout(function(){ searchSubmit(); }, 1500);
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert(LANG.server_error);
		}
	});
}
function delItem(id) {
	showConfirm(LANG.confirm_delete, LANG.confirm_delete_title, function(){
	  $.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=delChannel&id='+id,
		dataType : 'json',
		success : function(data) {
			if(data.code == 0){
				layer.closeAll();
				searchSubmit();
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			showErrorAlert(LANG.server_error);
			return false;
		}
	  });
	});
}
function setStatus(id,status) {
	$.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=setChannel&id='+id+'&status='+status,
		dataType : 'json',
		success : function(data) {
			if(data.code == 0){
				searchSubmit();
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			showErrorAlert(LANG.server_error);
			return false;
		}
	});
}
function editInfo(id){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=channelInfo&id='+id,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				var area = [$(window).width() > 520 ? '520px' : '100%', ';max-height:100%'];
				layer.open({
				  type: 1,
				  area: area,
				  title: '<i class="ri-settings-3-line"></i> ' + LANG.config_api_key,
				  skin: 'layui-layer-rim',
				  content: data.data
				});
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert(LANG.server_error);
		}
	});
}
function saveInfo(id){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_pay.php?act=saveChannelInfo&id='+id,
		data : $("#form-info").serialize(),
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.closeAll();
				showSuccessAlert(data.msg);
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert(LANG.server_error);
		}
	});
}
function showPlugin(name){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=getPlugin&name='+name,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				var item = '<table class="table table-condensed table-hover">';
				item += '<tr><td class="info" style="width:100px;">' + LANG.plugin_name + '</td><td colspan="5">'+data.data.name+'</td></tr><tr><td class="info">' + LANG.plugin_desc + '</td><td colspan="5">'+data.data.showname+'</td></tr><tr><td class="info">' + LANG.plugin_url + '</td><td colspan="5">'+(data.data.link?'<a href="'+data.data.link+'" target="_blank" rel="noreferrer">'+data.data.author+'</a>':data.data.author)+'</td></tr><tr><td class="info">' + LANG.plugin_path + '</td><td colspan="5">/plugins/'+data.data.name+'/</td></tr>';
				item += '</table>';
				layer.open({
				  type: 1,
				  shadeClose: true,
				  title: '<i class="ri-plug-line"></i> ' + LANG.plugin_detail,
				  content: item
				});
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert(LANG.server_error);
		}
	});
}
function getAll(type, channel, obj){
	var ii = layer.load();
	$.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=getChannelMoney&type='+type+'&channel='+channel,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				$(obj).html(data.money);
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert(LANG.server_error);
		}
	});
}
function getSuccessRate(channel, obj) {
	var ii = layer.load();
	$.ajax({
		type: 'GET',
		url: 'ajax_pay.php?act=getSuccessRate&channel=' + channel,
		dataType: 'json',
		success: function(data) {
			layer.close(ii);
			if (data.code == 0) {
				$(obj).html(data.data);
			} else {
				showErrorAlert(data.msg);
			}
		},
		error: function(data) {
			layer.close(ii);
			showErrorAlert(LANG.server_error);
		}
	});
}
function testpay(id) {
	var ii = layer.open({
		area: ['400px'],
		title: '<i class="ri-test-tube-line"></i> ' + LANG.test_pay,
		content: '<div style="padding:15px;"><div class="form-group"><div class="input-group"><span class="input-group-addon"><i class="ri-shopping-cart-line"></i></span><input class="form-control" placeholder="' + LANG.order_name + '" value="' + LANG.pay_test + '" name="test_name" type="text"></div></div><div class="form-group"><div class="input-group"><span class="input-group-addon"><i class="ri-money-cny-circle-line"></i></span><input class="form-control" placeholder="' + LANG.order_amount + '" value="1" name="test_money" type="text"></div></div></div>',
		yes: function(){
			var name = $("input[name='test_name']").val();
			var money = $("input[name='test_money']").val();
			$.ajax({
				type : 'POST',
				url : 'ajax_pay.php?act=testpay',
				data : {channel:id, name:name, money:money},
				dataType : 'json',
				success : function(data) {
					if(data.code == 0){
						layer.close(ii);
						window.open(data.url);
					}else{
						showErrorAlert(data.msg);
					}
				},
				error:function(data){
					showErrorAlert(LANG.server_error);
					return false;
				}
			});
		}
	});
}
function searchSubmit(){
	window.location.reload();
}
function changeMode(){
}
$(function () {
	$('[data-toggle="popover"]').popover()
})
</script>
