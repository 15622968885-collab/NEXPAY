<?php
include("../includes/common.php");
$title=_elang('slist.title');
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
?>
  <div class="container-fluid" style="padding-top:70px;">
    <div class="col-md-12 center-block" style="float: none;">
      <div class="panel panel-primary">
        <div class="panel-body">
          <form onsubmit="return searchSubmit()" method="GET" class="form-inline" id="searchToolbar">
            <input type="hidden" class="form-control" name="batch">
            <div class="form-group">
              <label><?php echo _elang('slist.search'); ?></label>
              <input type="text" class="form-control" name="value" placeholder="<?php echo _elang('slist.account_name_placeholder'); ?>">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="uid" style="width: 100px;" placeholder="<?php echo _elang('slist.merchant_id'); ?>" value="">
            </div>
            <div class="form-group">
              <select name="type" class="form-control"><option value="0"><?php echo _elang('slist.all_settle_methods'); ?></option><option value="1"><?php echo _elang('slist.alipay'); ?></option><option value="2"><?php echo _elang('slist.wechat'); ?></option><option value="3"><?php echo _elang('slist.qq_wallet'); ?></option><option value="4"><?php echo _elang('slist.bank_card'); ?></option></select>
            </div>
            <div class="form-group">
              <select name="dstatus" class="form-control"><option value="-1"><?php echo _elang('slist.all_status'); ?></option><option value="0"><?php echo _elang('slist.pending'); ?></option><option value="1"><?php echo _elang('slist.completed'); ?></option><option value="2"><?php echo _elang('slist.settling'); ?></option><option value="3"><?php echo _elang('slist.failed'); ?></option></select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="ri-search-line"></i> <?php echo _elang('slist.search'); ?></button>
            <a href="settle.php" class="btn btn-success"><i class="ri-money-cny-box-line"></i> <?php echo _elang('slist.batch_settle'); ?></a>
            <a href="javascript:searchClear()" class="btn btn-default" title="<?php echo _elang('slist.refresh_list'); ?>"><i class="ri-refresh-line"></i></a>
            <div class="btn-group" role="group">
              <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo _elang('slist.batch_modify'); ?> <span class="caret"></span></button>
              <ul class="dropdown-menu"><li><a href="javascript:operation(0)"><i class="ri-time-line"></i> <?php echo _elang('slist.pending'); ?></a></li><li><a href="javascript:operation(1)"><i class="ri-checkbox-circle-line"></i> <?php echo _elang('slist.completed'); ?></a></li><li><a href="javascript:operation(2)"><i class="ri-loader-line"></i> <?php echo _elang('slist.settling'); ?></a></li><li><a href="javascript:operation(3)"><i class="ri-close-circle-line"></i> <?php echo _elang('slist.failed'); ?></a></li><li><a href="javascript:operation(4)"><i class="ri-delete-bin-line"></i> <?php echo _elang('slist.delete_record'); ?></a></li></ul>
            </div>
          </form>
          <div class="table-responsive" style="margin-top: 16px;">
            <table id="listTable"></table>
          </div>
        </div>
      </div>
    </div>
  </div>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script src="/assets/vendor/jquery.qrcode/1.0/jquery.qrcode.min.js"></script>
<script src="../assets/js/bootstrap-table.min.js"></script>
<script src="../assets/js/bootstrap-table-page-jump-to.min.js"></script>
<script src="../assets/js/custom.js"></script>
<script>
var LANG = {
    id: '<?php echo _elang("slist.id"); ?>',
    merchant_id: '<?php echo _elang("slist.merchant_id"); ?>',
    settle_method: '<?php echo _elang("slist.settle_method"); ?>',
    manual: '<?php echo _elang("slist.manual"); ?>',
    settle_account_name: '<?php echo _elang("slist.settle_account_name"); ?>',
    settle_amount_real: '<?php echo _elang("slist.settle_amount_real"); ?>',
    create_time: '<?php echo _elang("slist.create_time"); ?>',
    complete_time: '<?php echo _elang("slist.complete_time"); ?>',
    status: '<?php echo _elang("slist.status"); ?>',
    pending: '<?php echo _elang("slist.pending"); ?>',
    completed: '<?php echo _elang("slist.completed"); ?>',
    settling: '<?php echo _elang("slist.settling"); ?>',
    failed: '<?php echo _elang("slist.failed"); ?>',
    confirm_receive: '<?php echo _elang("slist.confirm_receive"); ?>',
    fill_fail_reason: '<?php echo _elang("slist.fill_fail_reason"); ?>',
    operation: '<?php echo _elang("slist.operation"); ?>',
    change_status: '<?php echo _elang("slist.change_status"); ?>',
    alipay: '<?php echo _elang("slist.alipay"); ?>',
    wechat: '<?php echo _elang("slist.wechat"); ?>',
    qq_wallet: '<?php echo _elang("slist.qq_wallet"); ?>',
    bank_card: '<?php echo _elang("slist.bank_card"); ?>',
    payment_institution: '<?php echo _elang("slist.payment_institution"); ?>',
    no_record_selected: '<?php echo _elang("slist.no_record_selected"); ?>',
    request_timeout: '<?php echo _elang("slist.request_timeout"); ?>',
    operation_failed: '<?php echo _elang("slist.operation_failed"); ?>',
    server_error: '<?php echo _elang("glist.server_error"); ?>',
    confirm_delete_return: '<?php echo _elang("slist.confirm_delete_return"); ?>',
    confirm: '<?php echo _elang("common.confirm"); ?>',
    cancel: '<?php echo _elang("common.cancel"); ?>',
    fill_fail_reason_title: '<?php echo _elang("slist.fill_fail_reason_title"); ?>',
    fill_fail_reason_success: '<?php echo _elang("slist.fill_fail_reason_success"); ?>',
    modify_data: '<?php echo _elang("slist.modify_data"); ?>',
    ensure_not_empty: '<?php echo _elang("slist.ensure_not_empty"); ?>',
    save_success: '<?php echo _elang("slist.save_success"); ?>',
    save: '<?php echo _elang("slist.save"); ?>',
    scan_qrcode_wechat: '<?php echo _elang("slist.scan_qrcode_wechat"); ?>',
    delete_record: '<?php echo _elang("slist.delete_record"); ?>'
};

$(document).ready(function(){
	updateToolbar();
	const defaultPageSize = 30;
	const pageNumber = typeof window.$_GET['pageNumber'] != 'undefined' ? parseInt(window.$_GET['pageNumber']) : 1;
	const pageSize = typeof window.$_GET['pageSize'] != 'undefined' ? parseInt(window.$_GET['pageSize']) : defaultPageSize;

	$("#listTable").bootstrapTable({
		url: 'ajax_settle.php?act=settleList',
		pageNumber: pageNumber,
		pageSize: pageSize,
		classes: 'table table-striped table-hover',
		columns: [
			{
				field: '',
				checkbox: true
			},
			{
				field: 'id',
				title: LANG.id,
				formatter: function(value, row, index) {
					return '<span style="font-weight:600;">'+value+'</span>';
				}
			},
			{
				field: 'uid',
				title: LANG.merchant_id,
				formatter: function(value, row, index) {
					return '<a href="./ulist.php?column=uid&value='+value+'" target="_blank">'+value+'</a>';
				}
			},
			{
				field: 'type',
				title: LANG.settle_method,
				formatter: function(value, row, index) {
					let typename = '';
					if(value == '1'){
						typename='<img src="/assets/icon/alipay.ico" width="16" onerror="this.style.display=\'none\'">'+LANG.alipay;
					}else if(value == '2'){
						typename='<img src="/assets/icon/wxpay.ico" width="16" onerror="this.style.display=\'none\'">'+LANG.wechat;
					}else if(value == '3'){
						typename='<img src="/assets/icon/qqpay.ico" width="16" onerror="this.style.display=\'none\'">'+LANG.qq_wallet;
					}else if(value == '4'){
						typename='<img src="/assets/icon/bank.ico" width="16" onerror="this.style.display=\'none\'">'+LANG.bank_card;
					}else if(value == '5'){
						typename=LANG.payment_institution;
					}
					if(row.auto!=1) typename+='<span class="label label-default" style="margin-left:4px;">'+LANG.manual+'</span>'
					return typename;
				}
			},
			{
				field: 'account',
				title: LANG.settle_account_name,
				formatter: function(value, row, index) {
					if(row.type == '5'){
						return value+'&nbsp;'+row.username;
					}else{
						return '<span onclick="inputInfo('+row.id+')" style="cursor:pointer;" title="'+LANG.fill_fail_reason+'">'+value+'&nbsp;'+row.username+'</span>';
					}
				}
			},
			{
				field: 'money',
				title: LANG.settle_amount_real,
				formatter: function(value, row, index) {
					return '<span style="font-weight:600;">'+value+'</span>&nbsp;/&nbsp;<span style="font-weight:600;">'+row.realmoney+'</span>';
				}
			},
			{
				field: 'addtime',
				title: LANG.create_time
			},
			{
				field: 'endtime',
				title: LANG.complete_time
			},
			{
				field: 'status',
				title: LANG.status,
				formatter: function(value, row, index) {
					if(value == '1'){
						return '<span class="label label-success">'+LANG.completed+'</span>' + (row.jumpurl ? '<br/><a href="javascript:showQrcode(\''+row.jumpurl+'\')" class="btn btn-xs btn-success"><i class="ri-qr-code-line"></i> '+LANG.confirm_receive+'</a>' : '');
					}else if(value == '2'){
						return '<span class="label label-warning">'+LANG.settling+'</span>';
					}else if(value == '3'){
						return '<a href="javascript:setResult('+row.id+')" title="'+LANG.fill_fail_reason+'"><span class="label label-danger">'+LANG.failed+'</span></a>';
					}else{
						return '<span class="label label-info">'+LANG.pending+'</span>';
					}
				}
			},
			{
				field: '',
				title: LANG.operation,
				formatter: function(value, row, index) {
					return '<select onChange="javascript:setStatus(\''+row.id+'\',this.value)" class="form-control input-sm" style="width:auto;"><option selected>'+LANG.change_status+'</option><option value="0">'+LANG.pending+'</option><option value="1">'+LANG.completed+'</option><option value="2">'+LANG.settling+'</option><option value="3">'+LANG.failed+'</option><option value="4">'+LANG.delete_record+'</option></select>';
				}
			},
		],
	})
})

function operation(status){
	var selected = $('#listTable').bootstrapTable('getSelections');
	if(selected.length == 0){
		layer.msg(LANG.no_record_selected, {time:1500});return;
	}
	var checkbox = new Array();
	$.each(selected, function(key, item){
		checkbox.push(item.id)
	})
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_settle.php?act=opslist',
		data : {status:status, checkbox:checkbox},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				searchSubmit();
				layer.alert(data.msg);
			}else{
				layer.alert(data.msg);
			}
		},
		error:function(data){
			layer.msg(LANG.request_timeout);
			searchSubmit();
		}
	});
	return false;
}
function setStatusDo(id, status) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'get',
		url : 'ajax_settle.php',
		data : 'act=setSettleStatus&id=' + id + '&status=' + status,
		dataType : 'json',
		success : function(ret) {
			layer.close(ii);
			if (ret['code'] != 200) {
				alert(ret['msg'] ? ret['msg'] : LANG.operation_failed);
			}
			layer.closeAll();
			searchSubmit();
		},
		error:function(data){
			layer.msg(LANG.server_error);
			return false;
		}
	});
}
function setStatus(id, status) {
	if(status==4){
		var confirmobj = layer.confirm(LANG.confirm_delete_return, {
			btn: [LANG.confirm,LANG.cancel], icon:0
		}, function(){
			setStatusDo(id, status);
		});
	}else{
		setStatusDo(id, status);
	}
}
function setResult(id) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_settle.php?act=settle_result',
		data : {id:id},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.prompt({title: '<i class="ri-error-warning-line"></i> '+LANG.fill_fail_reason_title, value: data.result, formType: 2}, function(text, index){
					var ii = layer.load(2, {shade:[0.1,'#fff']});
				$.ajax({
					type : 'POST',
					url : 'ajax_settle.php?act=settle_setresult',
					data : {id:id,result:text},
					dataType : 'json',
					success : function(data) {
						layer.close(ii);
						if(data.code == 0){
							layer.msg(LANG.fill_fail_reason_success);
						}else{
							layer.alert(data.msg);
						}
					},
					error:function(data){
						layer.msg(LANG.server_error);
						return false;
					}
				});
			});
			}else{
				layer.alert(data.msg);
			}
		},
		error:function(data){
			layer.msg(LANG.server_error);
			return false;
		}
	});
}
function inputInfo(id) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'GET',
		url : 'ajax_settle.php?act=settle_info&id='+id,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.open({
				  type: 1,
				  title: '<i class="ri-edit-line"></i> '+LANG.modify_data,
				  skin: 'layui-layer-rim',
				  content: data.data,
				  success: function(){
					  $("#pay_type").val(data.pay_type);
				  }
				});
			}else{
				layer.alert(data.msg);
			}
		},
		error:function(data){
			layer.msg(LANG.server_error);
			return false;
		}
	});
}
function saveInfo(id) {
	var pay_type=$("#pay_type").val();
	var pay_account=$("#pay_account").val();
	var pay_name=$("#pay_name").val();
	if(pay_account=='' || pay_name==''){layer.alert(LANG.ensure_not_empty);return false;}
	$('#save').val('Loading');
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : "POST",
		url : "ajax_settle.php?act=settle_save",
		data : {id:id,pay_type:pay_type,pay_account:pay_account,pay_name:pay_name},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.closeAll();
				layer.msg(LANG.save_success, {time:800});
				searchSubmit();
			}else{
				layer.alert(data.msg);
			}
			$('#save').val(LANG.save);
		} 
	});
}
function showQrcode(url){
	layer.open({
		type: 1,
		title: '<i class="ri-qr-code-line"></i> '+LANG.scan_qrcode_wechat,
		skin: 'layui-layer-rim',
		shadeClose: true,
		content: '<div id="qrcode" class="text-center" style="padding:20px;"></div>',
		success: function(){
			$('#qrcode').qrcode({
				text: url,
				width: 230,
				height: 230,
				foreground: "#000000",
				background: "#ffffff",
				typeNumber: -1
			});
		}
	});
}
</script>
