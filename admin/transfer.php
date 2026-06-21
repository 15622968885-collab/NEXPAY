<?php
include("../includes/common.php");
$title=_elang('transfer.title');
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
?>
<style>
tbody tr>td:nth-child(5){max-width:300px;word-break: break-all;}
.dates{max-width: 120px;}
</style>
<link href="../assets/css/datepicker.css" rel="stylesheet">
  <div class="container-fluid" style="padding-top:70px;">
    <div class="col-md-12 center-block" style="float: none;">
      <div class="panel panel-primary">
        <div class="panel-body">
          <form onsubmit="return searchSubmit()" method="GET" class="form-inline" id="searchToolbar">
            <div class="form-group">
              <label><?php echo _elang('transfer.search'); ?></label>
              <select name="column" class="form-control"><option value="biz_no"><?php echo _elang('transfer.trade_no'); ?></option><option value="out_biz_no"><?php echo _elang('transfer.merchant_trade_no'); ?></option><option value="pay_order_no"><?php echo _elang('transfer.api_trade_no'); ?></option><option value="account"><?php echo _elang('transfer.pay_account'); ?></option><option value="username"><?php echo _elang('transfer.name'); ?></option><option value="money"><?php echo _elang('transfer.pay_amount'); ?></option></select>
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="value" placeholder="<?php echo _elang('transfer.search_content'); ?>" value="">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="uid" style="width: 100px;" placeholder="<?php echo _elang('transfer.merchant_id'); ?>" value="">
            </div>
            <div class="form-group">
              <div class="input-group input-daterange">
                <input type="text" id="starttime" name="starttime" class="form-control dates" placeholder="<?php echo _elang('transfer.start_date'); ?>" autocomplete="off" title="">
                <span class="input-group-addon" onclick="$('#starttime').val('');$('#endtime').val('');" title="<?php echo _elang('common.clear'); ?>"><i class="ri-arrow-right-line"></i></span>
                <input type="text" id="endtime" name="endtime" class="form-control dates" placeholder="<?php echo _elang('transfer.end_date'); ?>" autocomplete="off" title="">
              </div>
            </div>
            <div class="form-group">
              <select name="type" class="form-control"><option value=""><?php echo _elang('transfer.all_pay_methods'); ?></option><option value="alipay"><?php echo _elang('transfer.alipay'); ?></option><option value="wxpay"><?php echo _elang('transfer.wechat'); ?></option><option value="qqpay"><?php echo _elang('transfer.qq_wallet'); ?></option><option value="bank"><?php echo _elang('transfer.bank_card'); ?></option></select>
            </div>
            <div class="form-group">
              <select name="dstatus" class="form-control"><option value="-1"><?php echo _elang('transfer.all_status'); ?></option><option value="0"><?php echo _elang('transfer.processing'); ?></option><option value="1"><?php echo _elang('transfer.transfer_success'); ?></option><option value="2"><?php echo _elang('transfer.transfer_failed'); ?></option><option value="3"><?php echo _elang('transfer.pending'); ?></option></select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="ri-search-line"></i> <?php echo _elang('transfer.search'); ?></button>
            <div class="btn-group">
              <a href="./transfer_add.php" class="btn btn-success"><i class="ri-add-line"></i> <?php echo _elang('transfer.add_payment'); ?></a>
              <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="caret"></span>
              </button>
              <ul class="dropdown-menu">
                <li><a href="./transfer_red.php"><i class="ri-red-packet-line"></i> <?php echo _elang('transfer.create_redpack'); ?></a></li>
                <li><a href="./transfer_export.php"><i class="ri-download-line"></i> <?php echo _elang('transfer.export_record'); ?></a></li>
              </ul>
            </div>
            <a href="javascript:searchClear()" class="btn btn-default" title="<?php echo _elang('transfer.refresh_record'); ?>"><i class="ri-refresh-line"></i></a>
            <div class="btn-group" role="group">
              <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo _elang('transfer.batch_operation'); ?> <span class="caret"></span></button>
              <ul class="dropdown-menu"><li><a href="javascript:operation(1)"><i class="ri-checkbox-circle-line"></i> <?php echo _elang('transfer.change_to_success'); ?></a></li><li><a href="javascript:operation(2)"><i class="ri-close-circle-line"></i> <?php echo _elang('transfer.change_to_failed'); ?></a></li><li><a href="javascript:operation(3)"><i class="ri-delete-bin-line"></i> <?php echo _elang('transfer.delete_record'); ?></a></li></ul>
            </div>
            <button type="button" onclick="statistics()" class="btn btn-info"><i class="ri-bar-chart-box-line"></i> <?php echo _elang('transfer.statistics'); ?></button>
          </form>
          <div class="table-responsive" style="margin-top: 16px;">
            <table id="listTable"></table>
          </div>
        </div>
      </div>
    </div>
  </div>
<div class="modal" id="modal-statistics" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content animated flipInX">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="modal-title"><i class="ri-bar-chart-2-line"></i> <?php echo _elang('transfer.pay_statistics'); ?></h4>
      </div>
      <div class="modal-body"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal"><?php echo _elang('transfer.close'); ?></button>
      </div>
    </div>
  </div>
</div>
<template id="statistics">
<div style="padding: 10px 0;">
  <div style="display: grid; grid-template-columns: repeat(1, 1fr); gap: 16px; margin-bottom: 16px;">
    <div style="background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%); border-radius: 8px; padding: 16px; color: #fff;">
      <div style="font-size: 13px; opacity: 0.9;"><?php echo _elang('transfer.total_transfer_amount'); ?></div>
      <div style="font-size: 24px; font-weight: 600; margin-top: 4px;">¥ {totalMoney}</div>
    </div>
  </div>
  <div style="border-top: 1px solid var(--border-lighter); padding-top: 16px;">
    <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px;">
      <div style="text-align: center; padding: 12px; background: var(--fill-blank); border-radius: 8px;">
        <div style="font-size: 20px; font-weight: 600; color: var(--primary-color);">{totalCount}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;"><?php echo _elang('transfer.total_count'); ?></div>
      </div>
      <div style="text-align: center; padding: 12px; background: var(--fill-blank); border-radius: 8px;">
        <div style="font-size: 20px; font-weight: 600; color: var(--warning-color);">{status0count}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;"><?php echo _elang('transfer.processing'); ?></div>
      </div>
      <div style="text-align: center; padding: 12px; background: var(--fill-blank); border-radius: 8px;">
        <div style="font-size: 20px; font-weight: 600; color: var(--success-color);">{status1count}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;"><?php echo _elang('transfer.transfer_success_count'); ?></div>
      </div>
      <div style="text-align: center; padding: 12px; background: var(--fill-blank); border-radius: 8px;">
        <div style="font-size: 20px; font-weight: 600; color: var(--danger-color);">{status2count}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;"><?php echo _elang('transfer.transfer_failed_count'); ?></div>
      </div>
      <div style="text-align: center; padding: 12px; background: var(--fill-blank); border-radius: 8px;">
        <div style="font-size: 20px; font-weight: 600; color: var(--primary-color);">{status3count}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;"><?php echo _elang('transfer.pending_count'); ?></div>
      </div>
    </div>
  </div>
</div>
</template>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script src="/assets/vendor/jquery.qrcode/1.0/jquery.qrcode.min.js"></script>
<script src="../assets/vendor/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
<script src="../assets/vendor/bootstrap-datepicker/1.10.0/locales/bootstrap-datepicker.zh-CN.min.js"></script>
<script src="../assets/js/bootstrap-table.min.js"></script>
<script src="../assets/js/bootstrap-table-page-jump-to.min.js"></script>
<script src="../assets/js/custom.js"></script>
<script>
var LANG = {
    trade_no: '<?php echo _elang("transfer.trade_no"); ?>',
    third_party_trade_no: '<?php echo _elang("transfer.third_party_trade_no"); ?>',
    merchant_id: '<?php echo _elang("transfer.merchant_id"); ?>',
    admin: '<?php echo _elang("transfer.admin"); ?>',
    pay_method_remark: '<?php echo _elang("transfer.pay_method_remark"); ?>',
    pay_account_name: '<?php echo _elang("transfer.pay_account_name"); ?>',
    pay_amount_cost: '<?php echo _elang("transfer.pay_amount_cost"); ?>',
    submit_time: '<?php echo _elang("transfer.submit_time"); ?>',
    status: '<?php echo _elang("transfer.status"); ?>',
    operation: '<?php echo _elang("transfer.operation"); ?>',
    alipay: '<?php echo _elang("transfer.alipay"); ?>',
    wechat: '<?php echo _elang("transfer.wechat"); ?>',
    qq_wallet: '<?php echo _elang("transfer.qq_wallet"); ?>',
    bank_card: '<?php echo _elang("transfer.bank_card"); ?>',
    transfer_success: '<?php echo _elang("transfer.transfer_success"); ?>',
    transfer_failed: '<?php echo _elang("transfer.transfer_failed"); ?>',
    pending: '<?php echo _elang("transfer.pending"); ?>',
    processing: '<?php echo _elang("transfer.processing"); ?>',
    wait_receive: '<?php echo _elang("transfer.wait_receive"); ?>',
    view_fail_reason: '<?php echo _elang("transfer.view_fail_reason"); ?>',
    redpack_code: '<?php echo _elang("transfer.redpack_code"); ?>',
    query_transfer_status: '<?php echo _elang("transfer.query_transfer_status"); ?>',
    confirm_receive: '<?php echo _elang("transfer.confirm_receive"); ?>',
    change_to_failed: '<?php echo _elang("transfer.change_to_failed"); ?>',
    delete_record: '<?php echo _elang("transfer.delete_record"); ?>',
    get_proof: '<?php echo _elang("transfer.get_proof"); ?>',
    copy: '<?php echo _elang("transfer.copy"); ?>',
    success: '<?php echo _elang("transfer.success"); ?>',
    fail: '<?php echo _elang("transfer.fail"); ?>',
    refund: '<?php echo _elang("transfer.refund"); ?>',
    query_status: '<?php echo _elang("transfer.query_status"); ?>',
    revoke: '<?php echo _elang("transfer.revoke"); ?>',
    server_error: '<?php echo _elang("transfer.server_error"); ?>',
    fail_reason: '<?php echo _elang("transfer.fail_reason"); ?>',
    query_result: '<?php echo _elang("transfer.query_result"); ?>',
    query_failed: '<?php echo _elang("transfer.query_failed"); ?>',
    input_fail_reason: '<?php echo _elang("transfer.input_fail_reason"); ?>',
    confirm_delete: '<?php echo _elang("transfer.confirm_delete"); ?>',
    confirm_refund: '<?php echo _elang("transfer.confirm_refund"); ?>',
    confirm_cancel: '<?php echo _elang("transfer.confirm_cancel"); ?>',
    proof_success: '<?php echo _elang("transfer.proof_success"); ?>',
    click_download: '<?php echo _elang("transfer.click_download"); ?>',
    get_proof_failed: '<?php echo _elang("transfer.get_proof_failed"); ?>',
    no_record_selected: '<?php echo _elang("transfer.no_record_selected"); ?>',
    confirm_delete_selected: '<?php echo _elang("transfer.confirm_delete_selected"); ?>',
    request_timeout: '<?php echo _elang("transfer.request_timeout"); ?>',
    scan_qrcode: '<?php echo _elang("transfer.scan_qrcode"); ?>',
    scan_qrcode_suffix: '<?php echo _elang("transfer.scan_qrcode_suffix"); ?>',
    copy_link: '<?php echo _elang("transfer.copy_link"); ?>',
    copied: '<?php echo _elang("transfer.copied"); ?>',
    confirm: '<?php echo _elang("common.confirm"); ?>',
    cancel: '<?php echo _elang("common.cancel"); ?>'
};

$(document).ready(function(){
	updateToolbar();
	const defaultPageSize = 30;
	const pageNumber = typeof window.$_GET['pageNumber'] != 'undefined' ? parseInt(window.$_GET['pageNumber']) : 1;
	const pageSize = typeof window.$_GET['pageSize'] != 'undefined' ? parseInt(window.$_GET['pageSize']) : defaultPageSize;

	$("#listTable").bootstrapTable({
		url: 'ajax_transfer.php?act=transferList',
		pageNumber: pageNumber,
		pageSize: pageSize,
		classes: 'table table-striped table-hover',
		columns: [
			{
				field: '',
				checkbox: true
			},
			{
				field: 'biz_no',
				title: LANG.trade_no+'<br/>'+LANG.third_party_trade_no,
				formatter: function(value, row, index) {
					return '<span style="font-weight:600;">'+value+'</span><br/><span style="color:var(--text-secondary);">'+row.pay_order_no+'</span>';
				}
			},
			{
				field: 'uid',
				title: LANG.merchant_id,
				formatter: function(value, row, index) {
					return value>0?'<a href="./ulist.php?column=uid&value='+value+'" target="_blank">'+value+'</a>':'<span class="label label-info">'+LANG.admin+'</span>';
				}
			},
			{
				field: 'type',
				title: LANG.pay_method_remark,
				formatter: function(value, row, index) {
					let typename = '';
					if(value == 'alipay'){
						typename='<img src="/assets/icon/alipay.ico" width="16" onerror="this.style.display=\'none\'">'+LANG.alipay;
					}else if(value == 'wxpay'){
						typename='<img src="/assets/icon/wxpay.ico" width="16" onerror="this.style.display=\'none\'">'+LANG.wechat;
					}else if(value == 'qqpay'){
						typename='<img src="/assets/icon/qqpay.ico" width="16" onerror="this.style.display=\'none\'">'+LANG.qq_wallet;
					}else if(value == 'bank'){
						typename='<img src="/assets/icon/bank.ico" width="16" onerror="this.style.display=\'none\'">'+LANG.bank_card;
					}
					return typename+(row.channel>0 ? '(<a href="./pay_channel.php?kw='+row.channel+'" target="_blank">'+row.channel+'</a>)'+'<br/>'+(row.desc?'<span style="color:var(--primary-color);">'+row.desc+'</span>':'')+'' : '');
				}
			},
			{
				field: 'account',
				title: LANG.pay_account_name,
				formatter: function(value, row, index) {
					return ''+value+'<br/>'+row.username+'';
				}
			},
			{
				field: 'money',
				title: LANG.pay_amount_cost,
				formatter: function(value, row, index) {
					return '¥<span style="font-weight:600;">'+value+'</span><br/>¥<span style="font-weight:600;">'+row.costmoney+'</span>';
				}
			},
			{
				field: 'paytime',
				title: LANG.submit_time,
				formatter: function(value, row, index) {
					return (row.addtime ? row.addtime : value)+'<br/>'+value;
				}
			},
			{
				field: 'status',
				title: LANG.status,
				formatter: function(value, row, index) {
					if(value == '1'){
						return '<span class="label label-success">'+LANG.transfer_success+'</span>';
					}else if(value == '2'){
						return '<a href="javascript:showResult(\''+row.biz_no+'\')" title="'+LANG.view_fail_reason+'"><span class="label label-danger">'+LANG.transfer_failed+'</span></a>';
					}else if(value == '3'){
						return '<span class="label label-info">'+LANG.pending+'</span>';
					}else if(value == '4'){
						return '<span class="label label-primary">'+LANG.wait_receive+'</span><br/><a href="javascript:showQrcode(\''+row.jumpurl+'\',\''+row.type+'\')" class="btn btn-xs btn-success"><i class="ri-qr-code-line"></i> '+LANG.redpack_code+'</a>';
					}else{
						return '<a href="javascript:queryStatus(\''+row.biz_no+'\')" title="'+LANG.query_transfer_status+'"><span class="label label-warning">'+LANG.processing+'</span></a>' + (row.jumpurl ? '<br/><a href="javascript:showQrcode(\''+row.jumpurl+'\',\''+row.type+'\')" class="btn btn-xs btn-success"><i class="ri-qr-code-line"></i> '+LANG.confirm_receive+'</a>' : '');
					}
				}
			},
			{
				field: 'status',
				title: LANG.operation,
				formatter: function(value, row, index) {
					let html = '';
					if(row.status == '1'){
						html += '<a href="javascript:setStatusFail(\''+row.biz_no+'\')" class="btn btn-xs btn-warning"><i class="ri-close-circle-line"></i> '+LANG.change_to_failed+'</a> <a href="javascript:delItem(\''+row.biz_no+'\')" class="btn btn-xs btn-danger"><i class="ri-delete-bin-line"></i> '+LANG.delete_record+'</a><br/>';
						if(row.channel > 0){
							html += '<a href="javascript:getProof(\''+row.biz_no+'\')" class="btn btn-xs btn-default"><i class="ri-file-line"></i> '+LANG.get_proof+'</a> ';
						}
						html += '<a href="transfer_add.php?app='+row.type+'&copy='+row.biz_no+'" class="btn btn-xs btn-default"><i class="ri-file-copy-line"></i> '+LANG.copy+'</a>';
					}else if(row.status == '2'){
						html += '<a href="javascript:setStatusSuccess(\''+row.biz_no+'\')" class="btn btn-xs btn-success"><i class="ri-checkbox-circle-line"></i> '+LANG.change_to_success+'</a> <a href="javascript:delItem(\''+row.biz_no+'\')" class="btn btn-xs btn-danger"><i class="ri-delete-bin-line"></i> '+LANG.delete_record+'</a><br/><a href="transfer_add.php?app='+row.type+'&copy='+row.biz_no+'" class="btn btn-xs btn-default"><i class="ri-file-copy-line"></i> '+LANG.copy+'</a>';
					}else if(row.status == '3'){
						html += '<a href="javascript:setStatusSuccess(\''+row.biz_no+'\')" class="btn btn-xs btn-success"><i class="ri-checkbox-circle-line"></i> '+LANG.success+'</a> <a href="javascript:setStatusFail(\''+row.biz_no+'\')" class="btn btn-xs btn-warning"><i class="ri-close-circle-line"></i> '+LANG.fail+'</a><br/>';
						if(row.uid > 0) html += '<a href="javascript:refund(\''+row.biz_no+'\')" class="btn btn-xs btn-warning"><i class="ri-refund-line"></i> '+LANG.refund+'</a>';
						else html += '<a href="javascript:delItem(\''+row.biz_no+'\')" class="btn btn-xs btn-danger"><i class="ri-delete-bin-line"></i> '+LANG.delete_record+'</a>';
						html += ' <a href="transfer_add.php?app='+row.type+'&copy='+row.biz_no+'" class="btn btn-xs btn-default"><i class="ri-file-copy-line"></i> '+LANG.copy+'</a>';
					}else if(row.status == '4'){
						if(row.uid > 0) html += '<a href="javascript:refund(\''+row.biz_no+'\')" class="btn btn-xs btn-warning"><i class="ri-refund-line"></i> '+LANG.refund+'</a>';
						else html += '<a href="javascript:delItem(\''+row.biz_no+'\')" class="btn btn-xs btn-danger"><i class="ri-delete-bin-line"></i> '+LANG.delete_record+'</a>';
					}else{
						html += '<a href="javascript:queryStatus(\''+row.biz_no+'\')" class="btn btn-xs btn-info"><i class="ri-search-line"></i> '+LANG.query_status+'</a> ';
						if(row.jumpurl) html += '<a href="javascript:cancel(\''+row.biz_no+'\')" class="btn btn-xs btn-warning"><i class="ri-close-line"></i> '+LANG.revoke+'</a>';
						else if(row.uid > 0) html += '<a href="javascript:refund(\''+row.biz_no+'\')" class="btn btn-xs btn-warning"><i class="ri-refund-line"></i> '+LANG.refund+'</a>';
						else html += '<a href="javascript:delItem(\''+row.biz_no+'\')" class="btn btn-xs btn-danger"><i class="ri-delete-bin-line"></i> '+LANG.delete_record+'</a>';
						html += '<br/><a href="transfer_add.php?app='+row.type+'&copy='+row.biz_no+'" class="btn btn-xs btn-default"><i class="ri-file-copy-line"></i> '+LANG.copy+'</a>';
					}
					return html;
				}
			},
		],
	})
})
function statistics(){
    var ii = layer.load(2, {shade:[0.1,'#fff']});
    $.ajax({
        type : 'POST',
        url : 'ajax_transfer.php?act=statistics',
        data: $('#searchToolbar').serializeArray(),
        dataType : 'json',
        success : function(data) {
            layer.close(ii);
            if(data.code == 0){
                var element = $('#modal-statistics');
                var htmlContent = $("#statistics").html().replace(/\{(\w+)\}/g, function (match, key) {
                    return data.data[key] || '';
                });
                element.find('.modal-body').html(htmlContent);
                element.modal('show');
            }else{
                layer.alert(data.msg);
            }
        },
        error:function(data){
            layer.close(ii);
            layer.msg(LANG.server_error);
        }
    });
}
function showResult(biz_no) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'GET',
		url : 'ajax_transfer.php?act=transfer_result&biz_no='+biz_no,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.alert(data.msg, {icon:0, title:'<i class="ri-error-warning-line"></i> '+LANG.fail_reason, shadeClose:true});
			}else{
				layer.alert(data.msg, {icon:2});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg(LANG.server_error);
		}
	});
}
function queryStatus(biz_no) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'GET',
		url : 'ajax_transfer.php?act=transfer_query&biz_no='+biz_no,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				searchSubmit();
				layer.alert(data.msg, {title:'<i class="ri-checkbox-circle-line"></i> '+LANG.query_result});
			}else{
				layer.alert(data.msg, {icon:2, title:LANG.query_failed});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg(LANG.server_error);
		}
	});
}
function setStatusSuccess(biz_no){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'post',
		url : 'ajax_transfer.php?act=setTransferStatus',
		data : {biz_no:biz_no, status:'1'},
		dataType : 'json',
		success : function(ret) {
			layer.close(ii);
			if (ret.code != 0) {
				alert(ret.msg);
			}
			searchSubmit();
		},
		error:function(data){
			layer.close(ii);
			layer.msg(LANG.server_error);
		}
	});
}
function setStatusFail(biz_no){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'GET',
		url : 'ajax_transfer.php?act=transfer_result&biz_no='+biz_no,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				var reason = data.msg == '<?php echo _elang("common.unknown"); ?>' ? '' : data.msg;
				layer.prompt({title: '<i class="ri-error-warning-line"></i> '+LANG.input_fail_reason, value: reason, formType: 0}, function(text, index){
					var ii = layer.load(2, {shade:[0.1,'#fff']});
					$.ajax({
						type : 'post',
						url : 'ajax_transfer.php?act=setTransferStatus',
						data : {biz_no:biz_no, status:'2', reason: text},
						dataType : 'json',
						success : function(ret) {
							layer.close(ii);
							if (ret.code != 0) {
								alert(ret.msg);
							}
							layer.closeAll();
							searchSubmit();
						},
						error:function(data){
							layer.close(ii);
							layer.msg(LANG.server_error);
						}
					});
				});
			}else{
				layer.alert(data.msg, {icon:2});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg(LANG.server_error);
		}
	});
	
}
function delItem(biz_no) {
	var confirmobj = layer.confirm(LANG.confirm_delete, {
	  btn: [LANG.confirm,LANG.cancel], icon:0
	}, function(){
	  $.ajax({
		type : 'POST',
		url : 'ajax_transfer.php?act=delTransfer',
		data : {biz_no:biz_no},
		dataType : 'json',
		success : function(data) {
			if(data.code == 0){
				layer.closeAll();
				searchSubmit();
			}else{
				layer.alert(data.msg, {icon: 2});
			}
		},
		error:function(data){
			layer.msg(LANG.server_error);
		}
	  });
	}, function(){
	  layer.close(confirmobj);
	});
}
function refund(biz_no){
	var confirmobj = layer.confirm(LANG.confirm_refund, {
	  btn: [LANG.confirm,LANG.cancel], icon:0
	}, function(){
	  $.ajax({
		type : 'POST',
		url : 'ajax_transfer.php?act=refundTransfer',
		data : {biz_no:biz_no},
		dataType : 'json',
		success : function(data) {
			if(data.code == 0){
				layer.alert(data.msg, {icon:1}, function(){ layer.closeAll();searchSubmit(); });
			}else{
				layer.alert(data.msg, {icon: 2});
			}
		},
		error:function(data){
			layer.msg(LANG.server_error);
		}
	  });
	}, function(){
	  layer.close(confirmobj);
	});
}
function cancel(biz_no){
	var confirmobj = layer.confirm(LANG.confirm_cancel, {
	  btn: [LANG.confirm,LANG.cancel], icon:0
	}, function(){
	  $.ajax({
		type : 'POST',
		url : 'ajax_transfer.php?act=transfer_cancel',
		data : {biz_no:biz_no},
		dataType : 'json',
		success : function(data) {
			if(data.code == 0){
				layer.alert(data.msg, {icon:1}, function(){ layer.closeAll();searchSubmit(); });
			}else{
				layer.alert(data.msg, {icon: 2});
			}
		},
		error:function(data){
			layer.msg(LANG.server_error);
		}
	  });
	}, function(){
	  layer.close(confirmobj);
	});
}
function getProof(biz_no) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_transfer.php?act=transfer_proof',
		data : {biz_no:biz_no},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				if(data.download_url){
					layer.alert(LANG.proof_success+'<a href="'+data.download_url+'" target="_blank">'+LANG.click_download+'</a>', {icon:1, title:'<i class="ri-file-line"></i> '+LANG.get_proof});
				}else{
					layer.alert(data.msg, {icon:1, title:LANG.get_proof});
				}
			}else{
				layer.alert(data.msg, {icon:2, title:LANG.get_proof_failed});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg(LANG.server_error);
		}
	});
}
function operation(status){
	var selected = $('#listTable').bootstrapTable('getSelections');
	if(selected.length == 0){
		layer.msg(LANG.no_record_selected, {time:1500});return;
	}
	if(status == 3 && !confirm(LANG.confirm_delete_selected+selected.length+'<?php echo _elang("common.records_unit"); ?>?')) return;
	var checkbox = new Array();
	$.each(selected, function(key, item){
		checkbox.push(item.biz_no)
	})
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_transfer.php?act=operation',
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
function showQrcode(url, type){
	var typename = type == 'alipay' ? LANG.alipay : LANG.wechat;
	layer.open({
		type: 1,
		title: '<i class="ri-qr-code-line"></i> '+LANG.scan_qrcode+typename+LANG.scan_qrcode_suffix,
		skin: 'layui-layer-rim',
		shadeClose: true,
		content: '<div id="qrcode" class="text-center" style="padding:20px;"></div>',
		btn: [LANG.copy_link, LANG.close],
		success: function(){
			$('#qrcode').qrcode({
				text: url,
				width: 230,
				height: 230,
				foreground: "#000000",
				background: "#ffffff",
				typeNumber: -1
			});
		},
		yes: function(index, layero){
			var textarea = document.createElement("textarea");
			textarea.value = url;
			document.body.appendChild(textarea);
			textarea.select();
			document.execCommand("copy");
			document.body.removeChild(textarea);
			layer.msg(LANG.copied, {icon: 1, time: 900});
		}
	});
}
$(document).ready(function(){
	$('.input-datepicker, .input-daterange').datepicker({
        format: 'yyyy-mm-dd',
		autoclose: true,
        clearBtn: true,
        language: 'zh-CN'
    });
})
</script>
