<?php
include("../includes/common.php");
$title=_elang('order_page.title');
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$type_select = '<option value="">'._elang('order_page.pay_method').'</option>';
$rs = $DB->getAll("SELECT * FROM pre_type ORDER BY id ASC");
foreach($rs as $row){
	$type_select .= '<option value="'.$row['id'].'">'.$row['showname'].'</option>';
}
unset($rs);
?>
<link href="../assets/css/datepicker.css" rel="stylesheet">
<style>
#orderItem .orderTitle{word-break:keep-all;}
#orderItem .orderContent{word-break:break-all;}
.dates{max-width: 120px;}
.type-logo{width: 18px;margin-top: -2px;padding-right: 4px;}
.table-condensed > tbody > tr > td{padding: 10px 12px;}
.table-condensed > thead > tr > th{padding: 10px 12px;background: var(--fill-blank);}
</style>
  <div class="container-fluid" style="padding-top:70px;">
    <div class="col-md-12 center-block" style="float: none;">
      <div class="panel panel-primary">
        <div class="panel-body">
          <form onsubmit="return searchSubmit()" method="GET" class="form-inline" id="searchToolbar">
            <input type="hidden" name="subchannel" value="">
            <input type="hidden" name="applyid" value="">
            <div class="form-group">
              <label><?php echo _elang('order_page.search'); ?></label>
              <select name="column" class="form-control"><option value="trade_no"><?php echo _elang('order_page.trade_no'); ?></option><option value="out_trade_no"><?php echo _elang('order_page.out_trade_no'); ?></option><option value="api_trade_no"><?php echo _elang('order_page.api_trade_no'); ?></option><option value="bill_mch_trade_no"><?php echo _elang('order_page.bill_mch_trade_no'); ?></option><option value="bill_trade_no"><?php echo _elang('order_page.bill_trade_no'); ?></option><option value="name"><?php echo _elang('order_page.product_name'); ?></option><option value="money"><?php echo _elang('order_page.order_amount'); ?></option><option value="realmoney"><?php echo _elang('order_page.real_amount'); ?></option><option value="getmoney"><?php echo _elang('order_page.share_amount'); ?></option><option value="domain"><?php echo _elang('order_page.domain'); ?></option><option value="buyer"><?php echo _elang('order_page.buyer'); ?></option><option value="ip"><?php echo _elang('order_page.pay_ip'); ?></option><option value="mobile"><?php echo _elang('order_page.mobile'); ?></option><option value="param"><?php echo _elang('order_page.param'); ?></option></select>
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="value" placeholder="<?php echo _elang('order_page.search_content'); ?>" value="">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="uid" style="width: 100px;" placeholder="<?php echo _elang('order_page.merchant_no'); ?>" value="">
            </div>
            <div class="form-group">
              <select name="type" class="form-control"><?php echo $type_select?></select>
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="channel" style="width: 80px;" placeholder="<?php echo _elang('order_page.channel_id'); ?>" value="">
            </div>
            <div class="form-group">
              <div class="input-group input-daterange">
                <input type="text" id="starttime" name="starttime" class="form-control dates" placeholder="<?php echo _elang('order_page.start_date'); ?>" autocomplete="off" title="<?php echo _elang('order_page.no_time_limit'); ?>">
                <span class="input-group-addon" onclick="$('#starttime').val('');$('#endtime').val('');" title="<?php echo _elang('order_page.clear'); ?>"><i class="fa fa-chevron-right"></i></span>
                <input type="text" id="endtime" name="endtime" class="form-control dates" placeholder="<?php echo _elang('order_page.end_date'); ?>" autocomplete="off" title="<?php echo _elang('order_page.no_time_limit'); ?>">
              </div>
            </div>
            <div class="form-group">
              <select name="dstatus" class="form-control"><option value=""><?php echo _elang('order_page.all_status'); ?></option><optgroup label="<?php echo _elang('order_page.order_status'); ?>"><option value="0"><?php echo _elang('order_page.unpaid'); ?></option><option value="1"><?php echo _elang('order_page.paid'); ?></option><option value="2"><?php echo _elang('order_page.refunded'); ?></option><option value="3"><?php echo _elang('order_page.frozen'); ?></option><option value="4"><?php echo _elang('order_page.preauth'); ?></option></optgroup><optgroup label="<?php echo _elang('order_page.settle_status'); ?>"><option value="settle_1"><?php echo _elang('order_page.pending_settle'); ?></option><option value="settle_2"><?php echo _elang('order_page.settle_success'); ?></option><option value="settle_3"><?php echo _elang('order_page.settle_failed'); ?></option></optgroup></select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="ri-search-line"></i> <?php echo _elang('order_page.search_btn'); ?></button>
            <a href="javascript:searchClear()" class="btn btn-default" title="<?php echo _elang('common.refresh'); ?>"><i class="ri-refresh-line"></i></a>
            <div class="btn-group" role="group">
              <button type="button" id="batchAction" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo _elang('order_page.batch_action'); ?> <span class="caret"></span></button>
              <ul class="dropdown-menu">
                <li><a href="javascript:operation(0)" data-action-type="0"><i class="ri-close-circle-line"></i> <?php echo _elang('order_page.mark_unpaid'); ?></a></li>
                <li><a href="javascript:operation(1)" data-action-type="1"><i class="ri-checkbox-circle-line"></i> <?php echo _elang('order_page.mark_paid'); ?></a></li>
                <li><a href="javascript:operation(5)" data-action-type="5"><i class="ri-refund-line"></i> <?php echo _elang('order_page.api_refund'); ?></a></li>
                <li><a href="javascript:operation(2)" data-action-type="2"><i class="ri-lock-line"></i> <?php echo _elang('order_page.freeze_order'); ?></a></li>
                <li><a href="javascript:operation(3)" data-action-type="3"><i class="ri-lock-unlock-line"></i> <?php echo _elang('order_page.unfreeze_order'); ?></a></li>
                <li><a href="javascript:operation(4)" data-action-type="4"><i class="ri-delete-bin-line"></i> <?php echo _elang('order_page.delete_order'); ?></a></li>
                <li><a href="javascript:operation(7)" data-action-type="7"><i class="ri-notification-line"></i> <?php echo _elang('order_page.re_notify'); ?></a></li>
                <li><a href="javascript:operation(6)" data-action-type="6"><i class="ri-money-cny-circle-line"></i> <?php echo _elang('order_page.confirm_settle'); ?></a></li>
              </ul>
            </div>
            <button type="button" onclick="statistics()" class="btn btn-info"><i class="ri-bar-chart-box-line"></i> <?php echo _elang('order_page.statistics'); ?></button>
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
        <h4 class="modal-title" id="modal-title"><i class="ri-bar-chart-2-line"></i> <?php echo _elang('order_page.order_stats_title'); ?></h4>
      </div>
      <div class="modal-body"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal"><?php echo _elang('common.close'); ?></button>
      </div>
    </div>
  </div>
</div>
<template id="statistics">
<div style="padding: 10px 0;">
  <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 16px;">
    <div style="background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%); border-radius: 8px; padding: 16px; color: #fff;">
      <div style="font-size: 13px; opacity: 0.9;">订单总金额</div>
      <div style="font-size: 24px; font-weight: 600; margin-top: 4px;">¥ {totalMoney}</div>
    </div>
    <div style="background: linear-gradient(135deg, #67C23A 0%, #85ce61 100%); border-radius: 8px; padding: 16px; color: #fff;">
      <div style="font-size: 13px; opacity: 0.9;">已支付金额</div>
      <div style="font-size: 24px; font-weight: 600; margin-top: 4px;">¥ {successMoney}</div>
    </div>
    <div style="background: linear-gradient(135deg, #E6A23C 0%, #ebb563 100%); border-radius: 8px; padding: 16px; color: #fff;">
      <div style="font-size: 13px; opacity: 0.9;">未支付金额</div>
      <div style="font-size: 24px; font-weight: 600; margin-top: 4px;">¥ {unpaidMoney}</div>
    </div>
    <div style="background: linear-gradient(135deg, #F56C6C 0%, #f78989 100%); border-radius: 8px; padding: 16px; color: #fff;">
      <div style="font-size: 13px; opacity: 0.9;">已退款金额</div>
      <div style="font-size: 24px; font-weight: 600; margin-top: 4px;">¥ {refundMoney}</div>
    </div>
  </div>
  <div style="border-top: 1px solid var(--border-lighter); padding-top: 16px;">
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
      <div style="text-align: center; padding: 12px; background: var(--fill-blank); border-radius: 8px;">
        <div style="font-size: 20px; font-weight: 600; color: var(--primary-color);">{totalCount}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">订单总数</div>
      </div>
      <div style="text-align: center; padding: 12px; background: var(--fill-blank); border-radius: 8px;">
        <div style="font-size: 20px; font-weight: 600; color: var(--success-color);">{successCount}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">已支付订单</div>
      </div>
      <div style="text-align: center; padding: 12px; background: var(--fill-blank); border-radius: 8px;">
        <div style="font-size: 20px; font-weight: 600; color: var(--warning-color);">{unpaidCount}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">未支付订单</div>
      </div>
      <div style="text-align: center; padding: 12px; background: var(--fill-blank); border-radius: 8px;">
        <div style="font-size: 20px; font-weight: 600; color: var(--danger-color);">{refundCount}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">已退款订单</div>
      </div>
      <div style="text-align: center; padding: 12px; background: var(--fill-blank); border-radius: 8px;">
        <div style="font-size: 20px; font-weight: 600; color: var(--primary-color);">¥ {platformProfit}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">总收入利润</div>
      </div>
      <div style="text-align: center; padding: 12px; background: var(--fill-blank); border-radius: 8px;">
        <div style="font-size: 20px; font-weight: 600; color: var(--success-color);">{successRate}%</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">订单成功率</div>
      </div>
    </div>
  </div>
</div>
</template>
<a style="display: none;" href="" id="vurl" rel="noreferrer" target="_blank"></a>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script src="../assets/vendor/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
<script src="../assets/vendor/bootstrap-datepicker/1.10.0/locales/bootstrap-datepicker.zh-CN.min.js"></script>
<script src="../assets/js/bootstrap-table.min.js"></script>
<script src="../assets/js/bootstrap-table-page-jump-to.min.js"></script>
<script src="../assets/js/custom.js"></script>
<script>
var langTexts = {
    sysOrderNo: '<?php echo _elang('order_page.sys_order_no'); ?>',
    merchOrderNo: '<?php echo _elang('order_page.merch_order_no'); ?>',
    merchantId: '<?php echo _elang('order_page.merchant_id'); ?>',
    websiteDomain: '<?php echo _elang('order_page.website_domain'); ?>',
    productName: '<?php echo _elang('order_page.product_name'); ?>',
    orderAmount: '<?php echo _elang('order_page.order_amount'); ?>',
    actualPay: '<?php echo _elang('order_page.actual_pay_share'); ?>',
    payMethodChannel: '<?php echo _elang('order_page.pay_method_channel'); ?>',
    payIpAccount: '<?php echo _elang('order_page.pay_ip_account'); ?>',
    extParam: '<?php echo _elang('order_page.param'); ?>',
    createFinishTime: '<?php echo _elang('order_page.create_finish_time'); ?>',
    payStatus: '<?php echo _elang('order_page.pay_status'); ?>',
    action: '<?php echo _elang('order_page.action'); ?>',
    clickDetail: '<?php echo _elang('order_page.order_detail'); ?>',
    unpaid: '<?php echo _elang('order_page.unpaid'); ?>',
    paid: '<?php echo _elang('order_page.paid'); ?>',
    refunded: '<?php echo _elang('order_page.refunded'); ?>',
    frozen: '<?php echo _elang('order_page.frozen'); ?>',
    preauth: '<?php echo _elang('order_page.preauth'); ?>',
    pendingSettle: '<?php echo _elang('order_page.pending_settle'); ?>',
    settleSuccess: '<?php echo _elang('order_page.settle_success'); ?>',
    settleFailed: '<?php echo _elang('order_page.settle_failed'); ?>',
    pendingTransfer: '<?php echo _elang('order_page.pending_transfer'); ?>',
    transferSuccess: '<?php echo _elang('order_page.transfer_success'); ?>',
    transferFailed: '<?php echo _elang('order_page.transfer_failed'); ?>',
    orderInfo: '<?php echo _elang('order_page.order_info'); ?>',
    channelTradeNo: '<?php echo _elang('order_page.channel_trade_no'); ?>',
    userTradeNo: '<?php echo _elang('order_page.user_trade_no'); ?>',
    payMethodLabel: '<?php echo _elang('order_page.pay_method_label'); ?>',
    payChannel: '<?php echo _elang('order_page.pay_channel'); ?>',
    customSubchannel: '<?php echo _elang('order_page.custom_subchannel'); ?>',
    actualPayAmount: '<?php echo _elang('order_page.actual_pay_amount'); ?>',
    merchantShare: '<?php echo _elang('order_page.merchant_share'); ?>',
    feeProfit: '<?php echo _elang('order_page.fee_profit'); ?>',
    createTime: '<?php echo _elang('order_page.create_time'); ?>',
    finishTime: '<?php echo _elang('order_page.finish_time'); ?>',
    refundTime: '<?php echo _elang('order_page.refund_time'); ?>',
    blacklist: '<?php echo _elang('order_page.blacklist'); ?>',
    orderStatusLabel: '<?php echo _elang('order_page.order_status_label'); ?>',
    notifyStatus: '<?php echo _elang('order_page.notify_status'); ?>',
    notifySuccess: '<?php echo _elang('order_page.notify_success'); ?>',
    notifyFailed: '<?php echo _elang('order_page.notify_failed'); ?>',
    notified: '<?php echo _elang('order_page.notified'); ?>',
    times: '<?php echo _elang('order_page.times'); ?>',
    orderAction: '<?php echo _elang('order_page.order_action'); ?>',
    reNotifyAsync: '<?php echo _elang('order_page.re_notify_async'); ?>',
    reNotifySync: '<?php echo _elang('order_page.re_notify_sync'); ?>',
    viewSubOrders: '<?php echo _elang('order_page.view_sub_orders'); ?>',
    orderDetail: '<?php echo _elang('order_page.order_detail'); ?>',
    markUnpaid: '<?php echo _elang('order_page.mark_unpaid'); ?>',
    markPaid: '<?php echo _elang('order_page.mark_paid'); ?>',
    apiRefund: '<?php echo _elang('order_page.api_refund'); ?>',
    manualRefund: '<?php echo _elang('order_page.manual_refund'); ?>',
    freezeOrder: '<?php echo _elang('order_page.freeze_order'); ?>',
    unfreezeOrder: '<?php echo _elang('order_page.unfreeze_order'); ?>',
    reNotify: '<?php echo _elang('order_page.re_notify'); ?>',
    deleteOrder: '<?php echo _elang('order_page.delete_order'); ?>',
    confirmSettle: '<?php echo _elang('order_page.confirm_settle'); ?>',
    manualFill: '<?php echo _elang('order_page.manual_fill'); ?>',
    authFundPay: '<?php echo _elang('order_page.auth_fund_pay'); ?>',
    authFundUnfreeze: '<?php echo _elang('order_page.auth_fund_unfreeze'); ?>',
    redPacketRetry: '<?php echo _elang('order_page.red_packet_retry'); ?>',
    manualRefundConfirm: '<?php echo _elang('order_page.manual_refund_confirm'); ?>',
    manualRefundDesc: '<?php echo _elang('order_page.manual_refund_desc'); ?>',
    refundAmount: '<?php echo _elang('order_page.refund_amount'); ?>',
    inputRefundAmount: '<?php echo _elang('order_page.input_refund_amount'); ?>',
    payPassword: '<?php echo _elang('order_page.pay_password'); ?>',
    inputPayPassword: '<?php echo _elang('order_page.input_pay_password'); ?>',
    amountNotEmpty: '<?php echo _elang('order_page.amount_not_empty'); ?>',
    amountOrPwdNotEmpty: '<?php echo _elang('order_page.amount_or_pwd_not_empty'); ?>',
    passwordNotEmpty: '<?php echo _elang('order_page.password_not_empty'); ?>',
    apiRefundConfirm: '<?php echo _elang('order_page.api_refund_confirm'); ?>',
    apiRefundDesc: '<?php echo _elang('order_page.api_refund_desc'); ?>',
    confirmDeleteOrder: '<?php echo _elang('order_page.confirm_delete_order'); ?>',
    confirm: '<?php echo _elang('order_page.confirm'); ?>',
    cancel: '<?php echo _elang('order_page.cancel'); ?>',
    serverError: '<?php echo _elang('order_page.server_error'); ?>',
    requestTimeout: '<?php echo _elang('order_page.request_timeout'); ?>',
    noOrderSelected: '<?php echo _elang('order_page.no_order_selected'); ?>',
    zeroOrders: '<?php echo _elang('order_page.zero_orders'); ?>',
    operationFailed: '<?php echo _elang('order_page.operation_failed'); ?>',
    fillOrderConfirm: '<?php echo _elang('order_page.fill_order_confirm'); ?>',
    addBlacklist: '<?php echo _elang('order_page.add_blacklist'); ?>',
    ipAddress: '<?php echo _elang('order_page.ip_address'); ?>',
    payAccount: '<?php echo _elang('order_page.pay_account'); ?>',
    validity: '<?php echo _elang('order_page.validity'); ?>',
    days: '<?php echo _elang('order_page.days'); ?>',
    permanent: '<?php echo _elang('order_page.permanent'); ?>',
    remark: '<?php echo _elang('order_page.remark'); ?>',
    optional: '<?php echo _elang('order_page.optional'); ?>',
    subOrderList: '<?php echo _elang('order_page.sub_order_list'); ?>',
    unsettled: '<?php echo _elang('order_page.unsettled'); ?>',
    settled: '<?php echo _elang('order_page.settled'); ?>',
    yuan: '<?php echo _elang('order_page.yuan'); ?>',
    executable: '<?php echo _elang('order_page.executable'); ?>',
    items: '<?php echo _elang('order_page.items'); ?>',
    totalAmount: '<?php echo _elang('order_page.total_amount'); ?>',
    paidAmount: '<?php echo _elang('order_page.paid_amount'); ?>',
    unpaidAmount: '<?php echo _elang('order_page.unpaid_amount'); ?>',
    refundAmountLabel: '<?php echo _elang('order_page.refund_amount_label'); ?>',
    totalCount: '<?php echo _elang('order_page.total_count'); ?>',
    paidCount: '<?php echo _elang('order_page.paid_count'); ?>',
    unpaidCount: '<?php echo _elang('order_page.unpaid_count'); ?>',
    refundCount: '<?php echo _elang('order_page.refund_count'); ?>',
    totalProfit: '<?php echo _elang('order_page.total_profit'); ?>',
    successRate: '<?php echo _elang('order_page.success_rate'); ?>',
};

$(document).ready(function(){
	updateToolbar();
	const defaultPageSize = 30;
	const pageNumber = typeof window.$_GET['pageNumber'] != 'undefined' ? parseInt(window.$_GET['pageNumber']) : 1;
	const pageSize = typeof window.$_GET['pageSize'] != 'undefined' ? parseInt(window.$_GET['pageSize']) : defaultPageSize;

	$("#listTable").bootstrapTable({
		url: 'ajax_order.php?act=orderList',
		pageNumber: pageNumber,
		pageSize: pageSize,
		classes: 'table table-striped table-hover',
		uniqueId: 'trade_no',
		columns: [
			{
				field: '',
				checkbox: true
			},
			{
				field: 'trade_no',
				title: langTexts.sysOrderNo+'<br/>'+langTexts.merchOrderNo,
				formatter: function(value, row, index) {
					return '<a href="javascript:showOrder(\''+value+'\')" title="'+langTexts.clickDetail+'" style="font-weight:500;">'+value+'</a><br/><span style="color:var(--text-secondary);">'+row.out_trade_no+'</span>';
				}
			},
			{
				field: 'uid',
				title: langTexts.merchantId+'<br/>'+langTexts.websiteDomain,
				formatter: function(value, row, index) {
					return '<a href="./ulist.php?my=search&column=uid&value='+value+'" target="_blank">'+value+'</a><br/><a onclick="openlink(\'http://'+row.domain+'\')" style="color:var(--text-secondary);">'+row.domain+'</a>';
				}
			},
			{
				field: 'name',
				title: langTexts.productName+'<br/>'+langTexts.orderAmount,
				formatter: function(value, row, index) {
					return value+'<br/><span style="color:var(--danger-color);font-weight:600;">¥'+row.money+'</span>';
				}
			},
			{
				field: 'realmoney',
				title: langTexts.actualPay,
				formatter: function(value, row, index) {
					return value!=null?'<span style="color:var(--danger-color);font-weight:600;">¥'+value+'</span><br/><span style="color:var(--success-color);font-weight:600;">¥'+row.getmoney+'</span>':'-';
				}
			},
			{
				field: 'type',
				title: langTexts.payMethodChannel,
				formatter: function(value, row, index) {
					return row.typename ? '<img src="/assets/icon/'+row.typename+'.ico" class="type-logo" onerror="this.style.display=\'none\'">'+row.typeshowname+'(<a href="./pay_channel.php?kw='+row.channel+'" target="_blank" title="'+row.channelname+'">'+row.channel+'</a>)<br/><span style="color:var(--text-secondary);">'+row.plugin+'</span>' : '-';
				}
			},
			{
				field: 'ip',
				visible: false,
				cellStyle: function(value, row, index) {
					return {css:{"max-width":"150px","word-break":"break-all"}};
				},
				title: langTexts.payIpAccount,
				formatter: function(value, row, index) {
					return '<a href="https://m.ip138.com/iplookup.asp?ip='+value+'" target="_blank" rel="noreferrer">'+value+'</a>&nbsp;<a href="javascript:addBlackList(1,\''+row.ip+'\')" class="btn btn-xs btn-default"><i class="ri-forbid-line"></i></a><br/>'+(row.buyer?row.buyer+'&nbsp;<a href="javascript:addBlackList(0,\''+row.buyer+'\')" class="btn btn-xs btn-default"><i class="ri-forbid-line"></i></a>':'&nbsp;');
				}
			},
			{
				field: 'param',
				title: langTexts.extParam,
				visible: false,
			},
			{
				field: 'addtime',
				title: langTexts.createFinishTime,
				formatter: function(value, row, index) {
					return value+'<br/>'+(row.endtime?'<span style="color:var(--text-secondary);">'+row.endtime+'</span>':'&nbsp;');
				}
			},
			{
				field: 'status',
				title: langTexts.payStatus,
				formatter: function(value, row, index) {
					var text = '';
					if(value == '1'){
						text = '<span class="label label-success">'+langTexts.paid+'</span>';
					}else if(value == '2'){
						text = '<span class="label label-danger">'+langTexts.refunded+'</span>';
						if(row.refundmoney > 0 && row.refundmoney < row.realmoney){
							text += '<br/><span style="color:var(--danger-color);font-size:12px;">('+row.refundmoney+langTexts.yuan+')</span>';
						}
					}else if(value == '3'){
						text = '<span class="label label-info">'+langTexts.frozen+'</span>';
					}else if(value == '4'){
						text = '<span class="label label-warning">'+langTexts.preauth+'</span>';
					}else{
						text = '<span class="label label-primary">'+langTexts.unpaid+'</span>';
					}
					if(row.plugin=='alipayd' || row.plugin=='wxpaynp'){
						if(row.settle == '1'){
							text += '<br/><span style="color:var(--text-secondary);font-size:12px;">'+langTexts.pendingSettle+'</span>';
						}else if(row.settle == '2'){
							text += '<br/><span style="color:var(--success-color);font-size:12px;">'+langTexts.settleSuccess+'</span>';
						}else if(row.settle == '3'){
							text += '<br/><span style="color:var(--danger-color);font-size:12px;">'+langTexts.settleFailed+'</span>';
						}
					}else if(row.plugin=='alipayrp'){
						if(row.settle == '1'){
							text += '<br/><span style="color:var(--text-secondary);font-size:12px;">'+langTexts.pendingTransfer+'</span>';
						}else if(row.settle == '2'){
							text += '<br/><span style="color:var(--success-color);font-size:12px;">'+langTexts.transferSuccess+'</span>';
						}else if(row.settle == '3'){
							text += '<br/><span style="color:var(--danger-color);font-size:12px;">'+langTexts.transferFailed+'</span>';
						}
					}
					return text;
				}
			},
			{
				field: 'status',
				title: langTexts.action,
				formatter: function(value, row, index) {
					let html = '<div class="btn-group dropdown-group" role="group"><button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">'+langTexts.action+' <span class="caret"></span></button><ul class="dropdown-menu dropdown-menu-right">';
					if((row.plugin=='alipayd' || row.plugin=='wxpaynp') && (row.settle=='1'||row.settle=='3')){
						html += '<li><a href="javascript:alipaydSettle(\''+row.trade_no+'\')"><i class="ri-money-cny-circle-line"></i> '+langTexts.confirmSettle+'</a></li>';
					}
					else if(row.plugin=='alipayrp' && (row.settle=='1'||row.settle=='3')){
						html += '<li><a href="javascript:alipayRedPacketTansfer(\''+row.trade_no+'\')"><i class="ri-red-packet-line"></i> '+langTexts.redPacketRetry+'</a></li>';
					}
					if(value == '1'){
						html+= '<li><a href="javascript:setStatus(\''+row.trade_no+'\', 0)"><i class="ri-close-circle-line"></i> '+langTexts.markUnpaid+'</a></li><li><a href="javascript:apirefund(\''+row.trade_no+'\')"><i class="ri-refund-line"></i> '+langTexts.apiRefund+'</a></li><li><a href="javascript:refund(\''+row.trade_no+'\')"><i class="ri-hand-coin-line"></i> '+langTexts.manualRefund+'</a></li><li><a href="javascript:freeze(\''+row.trade_no+'\')"><i class="ri-lock-line"></i> '+langTexts.freezeOrder+'</a></li><li role="separator" class="divider"></li><li><a href="javascript:callnotify(\''+row.trade_no+'\')"><i class="ri-notification-line"></i> '+langTexts.reNotify+'</a></li><li><a href="javascript:setStatus(\''+row.trade_no+'\', 5)"><i class="ri-delete-bin-line"></i> '+langTexts.deleteOrder+'</a></li>';
					}else if(value == '2'){
						html+= '<li><a href="javascript:setStatus(\''+row.trade_no+'\', 0)"><i class="ri-close-circle-line"></i> '+langTexts.markUnpaid+'</a></li><li><a href="javascript:apirefund(\''+row.trade_no+'\')"><i class="ri-refund-line"></i> '+langTexts.apiRefund+'</a></li><li><a href="javascript:setStatus(\''+row.trade_no+'\', 1)"><i class="ri-checkbox-circle-line"></i> '+langTexts.markPaid+'</a></li><li role="separator" class="divider"></li><li><a href="javascript:callnotify(\''+row.trade_no+'\')"><i class="ri-notification-line"></i> '+langTexts.reNotify+'</a></li><li><a href="javascript:setStatus(\''+row.trade_no+'\', 5)"><i class="ri-delete-bin-line"></i> '+langTexts.deleteOrder+'</a></li>';
					}else if(value == '3'){
						html+= '<li><a href="javascript:unfreeze(\''+row.trade_no+'\')"><i class="ri-lock-unlock-line"></i> '+langTexts.unfreezeOrder+'</a></li><li><a href="javascript:apirefund(\''+row.trade_no+'\')"><i class="ri-refund-line"></i> '+langTexts.apiRefund+'</a></li><li role="separator" class="divider"></li><li><a href="javascript:callnotify(\''+row.trade_no+'\')"><i class="ri-notification-line"></i> '+langTexts.reNotify+'</a></li><li><a href="javascript:setStatus(\''+row.trade_no+'\', 5)"><i class="ri-delete-bin-line"></i> '+langTexts.deleteOrder+'</a></li>';
					}else{
						if(value == '4'){
							html += '<li><a href="javascript:alipayPreAuthPay(\''+row.trade_no+'\')"><i class="ri-bank-card-line"></i> '+langTexts.authFundPay+'</a></li>';
							html += '<li><a href="javascript:alipayUnfreeze(\''+row.trade_no+'\')"><i class="ri-lock-unlock-line"></i> '+langTexts.authFundUnfreeze+'</a></li><li role="separator" class="divider"></li>';
						}
						html+= '<li><a href="javascript:setStatus(\''+row.trade_no+'\', 1)"><i class="ri-checkbox-circle-line"></i> '+langTexts.markPaid+'</a></li><li role="separator" class="divider"></li><li><a href="javascript:fillorder(\''+row.trade_no+'\')"><i class="ri-add-circle-line"></i> '+langTexts.manualFill+'</a></li><li><a href="javascript:setStatus(\''+row.trade_no+'\', 5)"><i class="ri-delete-bin-line"></i> '+langTexts.deleteOrder+'</a></li>';
					}
					html += '</ul></div>';
					return html;
				}
			},
		],
		onLoadSuccess: function(data) {
			$('.dropdown-group').on('show.bs.dropdown', function (e) {
				var btnPos = $(e.target)[0].getBoundingClientRect();
				var screenWidth = $(window).width();
				var screenHeight = $(window).height();
				var childrenWidth = $(e.target).children('.dropdown-menu').width();
				var childrenHeight = $(e.target).children('.dropdown-menu').height();
				var top = btnPos.bottom;
				if(top + childrenHeight + 12 > screenHeight){
					top = btnPos.top - childrenHeight - 12;
				}
				var left = btnPos.left;
				if(left + childrenWidth + 7 > screenWidth){
					left = screenWidth - childrenWidth - 7;
				}
				$(e.target).children('.dropdown-menu').css({position:'fixed', top:top, left:left});
			});
		}
	})
})

function openlink(full_link){ 
	window.open('javascript:window.name;', '<script>location.replace("'+full_link+'")<\/script>');
}

function statistics(){
    var ii = layer.load(2, {shade:[0.1,'#fff']});
    $.ajax({
        type : 'POST',
        url : 'ajax_order.php?act=statistics',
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
            layer.msg('服务器错误');
        }
    });
}

function operation(status){
	var selected = $('#listTable').bootstrapTable('getSelections');
	if(selected.length == 0){
		layer.msg('未选择订单', {time:1500});return;
	}
	var checkbox = getBatchOperateData(selected, 'trade_no')[status];
	if(checkbox.length == 0){
		layer.msg('要处理的订单数量为0', {time:1500});return;
	}
	if(status == 4 && !confirm('确定要删除已选中的'+checkbox.length+'个订单吗？')) return;
	if(status == 5){
		return batch_apirefund(checkbox);
	}
	if(status == 6){
		return batch_alipayd_settle(checkbox);
	}
	if(status == 7){
		return batch_callnotify(checkbox);
	}
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=operation',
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
			layer.msg('请求超时');
			searchSubmit();
		}
	});
	return false;
}
function showOrder(trade_no) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	var status = ['<span class="label label-primary">未支付</span>','<span class="label label-success">已支付</span>','<span class="label label-danger">已退款</span>','<span class="label label-info">已冻结</span>','<span class="label label-warning">预授权</span>'];
	$.ajax({
		type : 'GET',
		url : 'ajax_order.php?act=order&trade_no='+trade_no,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				var data = data.data;
				var item = '<table class="table table-condensed table-hover" id="orderItem">';
				item += '<tr><td colspan="6" style="text-align:center;background:var(--fill-blank);font-weight:600;" class="orderTitle"><i class="ri-file-list-3-line"></i> 订单信息</td></tr>';
				item += '<tr><td class="info orderTitle" style="width:120px;">系统订单号</td><td colspan="5" class="orderContent">'+data.trade_no+'</td></tr>';
				item += '<tr><td class="info orderTitle">商户订单号</td><td colspan="5" class="orderContent">'+data.out_trade_no+'</td></tr>';
				item += '<tr><td class="info orderTitle">接口订单号</td><td colspan="5" class="orderContent">'+data.api_trade_no+'</td></tr>';
				if(data.bill_mch_trade_no){
					item += '<tr><td class="info orderTitle">渠道交易单号</td><td colspan="5" class="orderContent">'+data.bill_mch_trade_no+'</td></tr>';
				}
				if(data.bill_trade_no){
					item += '<tr><td class="info orderTitle">用户交易单号</td><td colspan="5" class="orderContent">'+data.bill_trade_no+'</td></tr>';
				}
				item += '<tr><td class="info">商户ID</td class="orderTitle"><td colspan="5" class="orderContent"><a href="./ulist.php?my=search&column=uid&value='+data.uid+'" target="_blank">'+data.uid+'</a></td>';
				item += '<tr><td class="info orderTitle">支付方式</td><td colspan="5" class="orderContent">'+(data.typename || '-')+'</td></tr>';
				item += '<tr><td class="info orderTitle">支付通道</td><td colspan="5" class="orderContent"><a href="./pay_channel.php?id='+data.channel+'" target="_blank">'+data.channelname+'</a></td></tr>';
				if(data.subchannel > 0){
					item += '<tr><td class="info orderTitle">自定义子通道</td><td colspan="5" class="orderContent">'+data.subchannelname+'</td></tr>';
				}
				item += '<tr><td class="info orderTitle">商品名称</td><td colspan="5" class="orderContent">'+data.name+'</td></tr>';
				item += '<tr><td class="info orderTitle">订单金额</td><td colspan="5" class="orderContent" style="color:var(--danger-color);font-weight:600;">'+data.money+'</td></tr>';
				item += '<tr><td class="info orderTitle">实际支付金额</td><td colspan="5" class="orderContent" style="color:var(--danger-color);font-weight:600;">'+(data.realmoney || '-')+'</td></tr>';
				item += '<tr><td class="info orderTitle">商户分成金额</td><td colspan="5" class="orderContent" style="color:var(--success-color);font-weight:600;">'+(data.getmoney || '-')+'</td></tr>';
				item += '<tr><td class="info orderTitle">手续费利润</td><td colspan="5" class="orderContent" style="color:var(--primary-color);font-weight:600;">'+(data.profitmoney || '-')+'</td></tr>';
				item += '<tr><td class="info orderTitle">创建时间</td><td colspan="5" class="orderContent">'+data.addtime+'</td></tr>';
				item += '<tr><td class="info orderTitle">完成时间</td><td colspan="5" class="orderContent">'+data.endtime+'</td></tr>';
				if(data.status==2){
					item += '<tr><td class="info orderTitle">退款时间</td><td colspan="5" class="orderContent">'+data.refundtime+'</td></tr>';
				}
				item += '<tr><td class="info orderTitle" title="只有在官方通道支付完成后才能显示">支付账号</td><td colspan="5" class="orderContent">'+data.buyer+(data.buyer!=null?'&nbsp;&nbsp;<a href="javascript:addBlackList(0,\''+data.buyer+'\')" class="btn btn-xs btn-danger">拉黑</a>':'')+'</td></tr>';
				if(data.mobile){
					item += '<tr><td class="info orderTitle">手机号码</td><td colspan="5" class="orderContent">'+data.mobile+'&nbsp;&nbsp;<a href="javascript:addBlackList(0,\''+data.mobile+'\')" class="btn btn-xs btn-danger">拉黑</a></td></tr>';
				}
				item += '<tr><td class="info orderTitle">网站域名</td><td colspan="5" class="orderContent"><a href="http://'+data.domain+'" target="_blank" rel="noreferrer">'+data.domain+'</a></td></tr>';
				item += '<tr><td class="info orderTitle">支付IP</td><td colspan="5" class="orderContent"><a href="https://m.ip138.com/iplookup.asp?ip='+data.ip+'" target="_blank" rel="noreferrer">'+data.ip+'</a>&nbsp;&nbsp;<a href="javascript:addBlackList(1,\''+data.ip+'\')" class="btn btn-xs btn-danger">拉黑</a></td></tr>';
				item += '<tr><td class="info orderTitle">扩展参数</td><td colspan="5" class="orderContent">'+data.param+'</td></tr>';
				item += '<tr><td class="info orderTitle">订单状态</td><td colspan="5" class="orderContent">'+status[data.status]+'</td></tr>';
				if(data.status>0){
					item += '<tr><td class="info orderTitle">通知状态</td><td colspan="5" class="orderContent">'+(data.notify==0?'<span class="label label-success">通知成功</span>':'<span class="label label-danger">通知失败</span>（已通知'+data.notify+'次）')+'</td></tr>';
				}
				item += '<tr><td colspan="6" style="text-align:center;background:var(--fill-blank);font-weight:600;" class="orderTitle"><i class="ri-settings-3-line"></i> 订单操作</td></tr>';
				item += '<tr><td colspan="6"><a href="javascript:callnotify(\''+data.trade_no+'\')" class="btn btn-sm btn-info"><i class="ri-notification-line"></i> 重新通知(异步)</a>&nbsp;<a href="javascript:callreturn(\''+data.trade_no+'\')" class="btn btn-sm btn-default"><i class="ri-refresh-line"></i> 重新通知(同步)</a>'+(data.combine==1?'&nbsp;<a href="javascript:showSubOrders(\''+data.trade_no+'\')" class="btn btn-sm btn-default"><i class="ri-list-check"></i> 查看子订单列表</a>':'')+'</td></tr>';
				item += '</table>';
				var area = [$(window).width() > 480 ? '480px' : '100%', ';max-height:100%'];
				layer.open({
				  type: 1,
				  area: area,
				  title: '<i class="ri-file-list-3-line"></i> 订单详细信息',
				  skin: 'layui-layer-rim',
				  content: item
				});
			}else{
				layer.alert(data.msg);
			}
		},
		error:function(data){
			layer.msg('服务器错误');
			return false;
		}
	});
}
function callnotify(trade_no){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=notify',
		data : {trade_no:trade_no},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				$("#vurl").attr("href",data.url);
				document.getElementById("vurl").click();
				searchSubmit();
			}else{
				layer.alert(data.msg);
			}
		},
		error:function(data){
			layer.msg('服务器错误');
		}
	});
	return false;
}
function callreturn(trade_no){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=notify',
		data : {trade_no:trade_no,isreturn:1},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				$("#vurl").attr("href",data.url);
				document.getElementById("vurl").click();
				searchSubmit();
			}else{
				layer.alert(data.msg);
			}
		},
		error:function(data){
			layer.msg('服务器错误');
		}
	});
	return false;
}
function batch_callnotify(orderids, index){
	index = index || 0;
	if (index >= orderids.length) {
		layer.alert('已成功通知'+orderids.length+'条订单');
		return;
	}
	var trade_no = orderids[index];
	var ii = layer.msg('正在重新通知' + trade_no, {icon: 16, shade: 0.3, time: 0});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=notify',
		data : {trade_no:trade_no, isget:1},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			batch_callnotify(orderids, index + 1);
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function refund(trade_no) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=getmoney',
		data : {trade_no:trade_no},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.open({
					area: ['400px'],
					title: '<i class="ri-refund-line"></i> 手动退款确认',
					content: '<div style="padding:15px;"><p style="margin-bottom:15px;color:var(--text-secondary);">此操作将从该商户扣除订单分成金额，你需要手动退款给购买者。</p><div class="form-group"><div class="input-group"><div class="input-group-addon">退款金额</div><input type="text" class="form-control" name="refund1" value="'+data.money+'" placeholder="请输入退款金额" autocomplete="off"/></div></div></div>',
					yes: function(){
						var money = $("input[name='refund1']").val();
						if(money == ''){
							layer.alert('金额不能为空');return;
						}
						var ii = layer.load(2, {shade:[0.1,'#fff']});
						$.ajax({
							type : 'POST',
							url : 'ajax_order.php?act=refund',
							data : {trade_no:trade_no, money:money},
							dataType : 'json',
							success : function(data) {
								layer.close(ii);
								if(data.code == 0){
									layer.alert(data.msg, {icon:1}, function(){ layer.closeAll();searchSubmit(); });
								}else{
									layer.alert(data.msg, {icon:7});
								}
							},
							error:function(data){
								layer.close(ii);
								layer.msg('服务器错误');
							}
						});
					}
				});
			}else{
				layer.alert(data.msg, {icon:7});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function apirefund(trade_no) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=getmoney',
		data : {trade_no:trade_no,api:"1"},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.open({
					area: ['400px'],
					title: '<i class="ri-refund-line"></i> API退款确认',
					content: '<div style="padding:15px;"><p style="margin-bottom:15px;color:var(--text-secondary);">此操作将直接原路退款该订单，退款金额不能大于订单金额。</p><div class="form-group"><div class="input-group"><div class="input-group-addon">退款金额</div><input type="text" class="form-control" name="refund2" value="'+data.money+'" placeholder="请输入退款金额" autocomplete="off"/></div></div><div class="form-group"><div class="input-group"><div class="input-group-addon">支付密码</div><input type="text" class="form-control" name="paypwd" value="" placeholder="请输入支付密码" autocomplete="off"/></div></div></div>',
					yes: function(){
						var money = $("input[name='refund2']").val();
						var paypwd = $("input[name='paypwd']").val();
						if(money == '' || paypwd == ''){
							layer.alert('金额或密码不能为空');return;
						}
						var ii = layer.load(2, {shade:[0.1,'#fff']});
						$.ajax({
							type : 'POST',
							url : 'ajax_order.php?act=apirefund',
							data : {trade_no:trade_no, money:money, paypwd:paypwd},
							dataType : 'json',
							success : function(data) {
								layer.close(ii);
								if(data.code == 0){
									layer.alert(data.msg, {icon:1}, function(){ layer.closeAll();searchSubmit(); });
								}else{
									layer.alert(data.msg, {icon:7});
								}
							},
							error:function(data){
								layer.close(ii);
								layer.msg('服务器错误');
							}
						});
					}
				});
			}else{
				layer.alert(data.msg, {icon:7});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function batch_apirefund(orderids){
	layer.open({
		area: ['400px'],
		title: '<i class="ri-refund-line"></i> API退款确认',
		content: '<div style="padding:15px;"><p style="margin-bottom:15px;color:var(--text-secondary);">此操作将直接原路退款这'+orderids.length+'条订单，退款金额均为订单实际支付金额。</p><div class="form-group"><div class="input-group"><div class="input-group-addon">支付密码</div><input type="text" class="form-control" name="paypwd" value="" placeholder="请输入支付密码" autocomplete="off"/></div></div></div>',
		yes: function(){
			var paypwd = $("input[name='paypwd']").val();
			if(paypwd == ''){
				layer.alert('密码不能为空');return;
			}
			batch_apirefund_order(orderids, 0, paypwd);
		}
	});
}
function batch_apirefund_order(orderids, index, paypwd){
	if (index >= orderids.length) {
		layer.alert('已成功退款'+orderids.length+'条订单！', {icon: 1}, function(){
			layer.closeAll();searchSubmit();
		});
		return;
	}
	var trade_no = orderids[index];
	var row = $("#listTable").bootstrapTable('getRowByUniqueId', trade_no);
	var money = row.realmoney;
	var ii = layer.msg('正在退款' + trade_no + '（'+money+'元）', {icon: 16, shade: 0.3, time: 0});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=apirefund',
		data : {trade_no:trade_no, money:money, paypwd:paypwd},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			index > 0 && searchSubmit();
			if(data.code == 0){
				batch_apirefund_order(orderids, index + 1, paypwd);
			}else{
				layer.alert(trade_no + data.msg, {icon:7});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function freeze(trade_no) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=freeze',
		data : {trade_no:trade_no},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.alert(data.msg, {icon:1}, function(){ layer.closeAll();searchSubmit(); });
			}else{
				layer.alert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function unfreeze(trade_no) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=unfreeze',
		data : {trade_no:trade_no},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.alert(data.msg, {icon:1}, function(){ layer.closeAll();searchSubmit(); });
			}else{
				layer.alert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function setStatus(trade_no, status) {
	if(status==5){
		var confirmobj = layer.confirm('你确实要删除此订单吗？', {
			btn: ['确定','取消']
		}, function(){
			setStatusDo(trade_no, status);
		});
	}else{
		setStatusDo(trade_no, status);
	}
}
function setStatusDo(trade_no, status) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'get',
		url : 'ajax_order.php',
		data : 'act=setStatus&trade_no=' + trade_no + '&status=' + status,
		dataType : 'json',
		success : function(ret) {
			layer.close(ii);
			if (ret['code'] != 200) {
				alert(ret['msg'] ? ret['msg'] : '操作失败');
			}
			layer.closeAll();
			searchSubmit();
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function fillorder(trade_no) {
	var confirmobj = layer.confirm('此操作将不管该订单是否真的支付，直接改为已支付状态并给商户分成，是否确定？', {
		btn: ['确定','取消'], icon:0
	}, function(){
		var ii = layer.load(2, {shade:[0.1,'#fff']});
		$.ajax({
			type : 'POST',
			url : 'ajax_order.php?act=fillorder',
			data : {trade_no:trade_no},
			dataType : 'json',
			success : function(data) {
				layer.close(ii);
				if(data.code == 0){
					layer.alert(data.msg, {icon:1}, function(){ layer.closeAll();searchSubmit(); });
				}else{
					layer.alert(data.msg);
				}
			},
			error:function(data){
				layer.close(ii);
				layer.msg('服务器错误');
			}
		});
	}, function(){
		layer.close(confirmobj);
	});
}
function alipaydSettle(trade_no) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=alipaydSettle',
		data : {trade_no:trade_no},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.alert(data.msg, {icon:1}, function(){ layer.closeAll();searchSubmit(); });
			}else{
				layer.alert(data.msg, {icon:2});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function batch_alipayd_settle(orderids, index) {
	index = index || 0;
	if (index >= orderids.length) {
		layer.alert('已成功结算'+orderids.length+'条订单！', {icon: 1}, function(){
			layer.closeAll();searchSubmit();
		});
		return;
	}
	var trade_no = orderids[index];
	var ii = layer.msg('正在结算' + trade_no, {icon: 16, shade: 0.3, time: 0});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=alipaydSettle',
		data : {trade_no:trade_no},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			index > 0 && searchSubmit();
			if(data.code == 0){
				batch_alipayd_settle(orderids, index + 1);
			}else{
				layer.alert(trade_no + data.msg, {icon:7});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function alipayPreAuthPay(trade_no) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=alipayPreAuthPay',
		data : {trade_no:trade_no},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.alert(data.msg, {icon:1}, function(){ layer.closeAll();searchSubmit(); });
			}else{
				layer.alert(data.msg, {icon:2});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function alipayUnfreeze(trade_no) {
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=alipayUnfreeze',
		data : {trade_no:trade_no},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.alert(data.msg, {icon:1}, function(){ layer.closeAll();searchSubmit(); });
			}else{
				layer.alert(data.msg, {icon:2});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function addBlackList(stype, scontent){
	var stitle = stype == 1?'IP地址':'支付账号';
	layer.open({
		type: 1,
		area: ['400px'],
		closeBtn: 2,
		title: '<i class="ri-forbid-line"></i> 添加黑名单',
		content: '<div style="padding:15px;"><div class="form-group"><div class="input-group"><div class="input-group-addon">'+stitle+'</div><input class="form-control" type="text" name="add_content" value="'+scontent+'" autocomplete="off" ></div></div><div class="form-group"><div class="input-group"><div class="input-group-addon">有效期</div><input class="form-control" type="text" name="add_days" value="0" autocomplete="off" placeholder="0为永久"><div class="input-group-addon">天</div></div></div><div class="form-group"><div class="input-group"><div class="input-group-addon">备注</div><input class="form-control" type="text" name="add_remark" value="" autocomplete="off" placeholder="选填"></div></div></div>',
		btn: ['确认', '取消'],
		yes: function(){
			var content = $("input[name='add_content']").val();
			var days = $("input[name='add_days']").val();
			var remark = $("input[name='add_remark']").val();
			if(content == ''){
				$("input[name='content']").focus();return;
			}
			var ii = layer.load(2, {shade:[0.1,'#fff']});
			$.ajax({
				type : 'POST',
				url : 'ajax_user.php?act=addBlack',
				data : {type:stype, content:content, days:days, remark:remark},
				dataType : 'json',
				success : function(data) {
					layer.close(ii);
					if(data.code == 0){
						layer.alert(data.msg, {icon:1}, function(){ layer.closeAll(); });
					}else{
						layer.alert(data.msg, {icon:0});
					}
				},
				error:function(data){
					layer.close(ii);
					layer.msg('服务器错误');
				}
			});
		}
	});
}
function alipayRedPacketTansfer(trade_no){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_order.php?act=alipayRedPacketTansfer',
		data : {trade_no:trade_no},
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				layer.alert(data.msg, {icon:1}, function(){ layer.closeAll();searchSubmit(); });
			}else{
				layer.alert(data.msg, {icon:2});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg('服务器错误');
		}
	});
}
function showSubOrders(trade_no){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'GET',
		url : 'ajax_order.php?act=subOrders&trade_no='+trade_no,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				var list = data.data;
				var status = ['<span class="label label-primary">未支付</span>','<span class="label label-success">已支付</span>','<span class="label label-danger">已退款</span>'];
				var settle = ['<span class="label label-info">未结算</span>','<span class="label label-success">已结算</span>'];
				var item = '<table class="table table-condensed table-hover" id="orderItem">';
				item += '<thead><th class="orderTitle">系统订单号</th><th class="orderTitle">接口订单号</th><th class="orderTitle">订单金额</th class="orderTitle"><th class="orderTitle">订单状态</th><th class="orderTitle">结算状态</th></thead><tbody>';
				for(var i=0; i<list.length; i++){
					var statustext = status[list[i].status];
					if(list[i].status == 2 && list[i].refundmoney > 0 && list[i].refundmoney < list[i].money){
						statustext += '<span style="color:var(--danger-color);">('+list[i].refundmoney+')</span>';
					}
					item += '<tr><td>'+list[i].sub_trade_no+'</td><td>'+list[i].api_trade_no+'</td><td style="color:var(--danger-color);font-weight:600;">¥'+list[i].money+'</td><td>'+statustext+'</td><td>'+(data.settle>0?settle[list[i].settle]:'')+'</td></tr>';
				}
				item += '</tbody></table>';
				var area = [$(window).width() > 680 ? '680px' : '100%'];
				layer.open({
				  type: 1,
				  area: area,
				  title: '<i class="ri-list-check"></i> 合单支付 - 子订单列表',
				  skin: 'layui-layer-rim',
				  shadeClose: true,
				  content: item
				});
			}else{
				layer.alert(data.msg);
			}
		},
		error:function(data){
			layer.msg('服务器错误');
			return false;
		}
	});
}
function getBatchOperateData(selections, field) {
	var counts = {
		0: field ? [] : 0,
		1: field ? [] : 0,
		2: field ? [] : 0,
		3: field ? [] : 0,
		4: field ? [] : 0,
		5: field ? [] : 0,
		6: field ? [] : 0,
		7: field ? [] : 0
	};
	selections.forEach(function(row) {
		var status = parseInt(row.status);
		if (status == 1) {
			if (field) {
				counts[0].push(row[field]);
				counts[2].push(row[field]);
				counts[4].push(row[field]);
				counts[5].push(row[field]);
			} else {
				counts[0]++;
				counts[2]++;
				counts[4]++;
				counts[5]++;
			}
		} else if (status == 2) {
			if (field) {
				counts[0].push(row[field]);
				counts[1].push(row[field]);
				counts[4].push(row[field]);
			} else {
				counts[0]++;
				counts[1]++;
				counts[4]++;
			}
		} else if (status == 3) {
			if (field) {
				counts[3].push(row[field]);
				counts[4].push(row[field]);
				counts[5].push(row[field]);
			} else {
				counts[3]++;
				counts[4]++;
				counts[5]++;
			}
		} else {
			if (field) {
				counts[1].push(row[field]);
				counts[4].push(row[field]);
			} else {
				counts[1]++;
				counts[4]++;
			}
		}
		if(row.plugin=='alipayd' || row.plugin=='wxpaynp'){
			if(row.settle == '1' || row.settle == '3'){
				if (field) {
					counts[6].push(row[field]);
				} else {
					counts[6]++;
				}
			}
		}
		if(row.notify != '0'){
			if (field) {
				counts[7].push(row[field]);
			} else {
				counts[7]++;
			}
		}
	});
	return counts;
}
$(document).ready(function(){
	$('.input-datepicker, .input-daterange').datepicker({
        format: 'yyyy-mm-dd',
		autoclose: true,
        clearBtn: true,
        language: 'zh-CN'
    });
	$("#batchAction").click(function(e) {
		e.preventDefault();
		var selections = $('#listTable').bootstrapTable('getSelections'),
			button = $(this);
		var counts = getBatchOperateData(selections);
		button.next('.dropdown-menu').find('a[data-action-type]').each(function() {
			var actionType = $(this).data('action-type');
			var count = counts[actionType];
			var originalText = $(this).text().split('(')[0];
			$(this).text(originalText + (count > 0 ? ' (可执行' + count + '条)' : ' (0)'));
		});
	});
})
</script>
