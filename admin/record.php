<?php
include("../includes/common.php");
$title=_elang('menu.fund_detail');
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
?>
<style>
.dates{max-width: 120px;}
@media screen and (max-width: 767px) {
.table-responsive {
    overflow-y: auto;
}
}
</style>
<link href="../assets/css/datepicker.css" rel="stylesheet">
  <div class="container-fluid" style="padding-top:70px;">
    <div class="col-md-12 center-block" style="float: none;">
      <div class="panel panel-primary">
        <div class="panel-body">
          <form onsubmit="return searchSubmit()" method="GET" class="form-inline" id="searchToolbar">
            <div class="form-group">
              <label><?php echo _elang('common.search'); ?></label>
              <select name="column" class="form-control"><option value="type"><?php echo _elang('record.operation_type'); ?></option><option value="money"><?php echo _elang('record.change_amount'); ?></option><option value="trade_no"><?php echo _elang('record.related_order'); ?></option></select>
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="value" placeholder="<?php echo _elang('common.search'); ?>">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="uid" style="width: 100px;" placeholder="<?php echo _elang('record.merchant_no'); ?>" value="">
            </div>
            <div class="form-group">
              <div class="input-group input-daterange">
                <input type="text" id="starttime" name="starttime" class="form-control dates" placeholder="<?php echo _elang('order_page.start_date'); ?>" autocomplete="off" title="<?php echo _elang('order_page.no_time_limit'); ?>">
                <span class="input-group-addon" onclick="$('#starttime').val('');$('#endtime').val('');" title="<?php echo _elang('order_page.clear'); ?>"><i class="ri-arrow-right-line"></i></span>
                <input type="text" id="endtime" name="endtime" class="form-control dates" placeholder="<?php echo _elang('order_page.end_date'); ?>" autocomplete="off" title="<?php echo _elang('order_page.no_time_limit'); ?>">
              </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="ri-search-line"></i> <?php echo _elang('common.search'); ?></button>
            <a href="javascript:searchClear()" class="btn btn-default" title="<?php echo _elang('record.refresh_list'); ?>"><i class="ri-refresh-line"></i></a>
            <button type="button" onclick="statistics()" class="btn btn-info"><i class="ri-bar-chart-box-line"></i> <?php echo _elang('order_page.statistics'); ?></button>
            <a href="./record_export.php" class="btn btn-default"><i class="ri-download-line"></i> <?php echo _elang('ulist_page.export'); ?></a>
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
        <h4 class="modal-title"><i class="ri-bar-chart-2-line"></i> <?php echo _elang('record.fund_stats'); ?></h4>
      </div>
      <div class="modal-body"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal"><?php echo _elang('common.close'); ?></button>
      </div>
    </div>
  </div>
</div>

<template id="statistics-template">
<div style="padding: 10px 0;">
  <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 16px;">
    <div style="background: linear-gradient(135deg, #67C23A 0%, #85ce61 100%); border-radius: 8px; padding: 16px; color: #fff;">
      <div style="font-size: 13px; opacity: 0.9;">增加金额</div>
      <div style="font-size: 24px; font-weight: 600; margin-top: 4px;">¥ {incMoney}</div>
    </div>
    <div style="background: linear-gradient(135deg, #F56C6C 0%, #f78989 100%); border-radius: 8px; padding: 16px; color: #fff;">
      <div style="font-size: 13px; opacity: 0.9;">减少金额</div>
      <div style="font-size: 24px; font-weight: 600; margin-top: 4px;">¥ {decMoney}</div>
    </div>
    <div style="background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%); border-radius: 8px; padding: 16px; color: #fff;">
      <div style="font-size: 13px; opacity: 0.9;">总计金额</div>
      <div style="font-size: 24px; font-weight: 600; margin-top: 4px;">¥ {totalMoney}</div>
    </div>
  </div>
</div>
</template>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script src="../assets/vendor/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
<script src="../assets/vendor/bootstrap-datepicker/1.10.0/locales/bootstrap-datepicker.zh-CN.min.js"></script>
<script src="../assets/js/bootstrap-table.min.js"></script>
<script src="../assets/js/bootstrap-table-page-jump-to.min.js"></script>
<script src="../assets/js/custom.js"></script>
<script>
$(document).ready(function(){
	updateToolbar();
	const defaultPageSize = 30;
	const pageNumber = typeof window.$_GET['pageNumber'] != 'undefined' ? parseInt(window.$_GET['pageNumber']) : 1;
	const pageSize = typeof window.$_GET['pageSize'] != 'undefined' ? parseInt(window.$_GET['pageSize']) : defaultPageSize;

	$("#listTable").bootstrapTable({
		url: 'ajax_user.php?act=recordList',
		pageNumber: pageNumber,
		pageSize: pageSize,
		classes: 'table table-striped table-hover',
		columns: [
			{
				field: 'uid',
				title: '商户号',
				formatter: function(value, row, index) {
					return '<span style="font-weight:600;"><a href="./ulist.php?column=uid&value='+value+'" target="_blank">'+value+'</a></span>';
				}
			},
			{
				field: 'type',
				title: '操作类型',
				formatter: function(value, row, index) {
					return row.action==2?'<span class="label label-danger">'+value+'</span>':'<span class="label label-success">'+value+'</span>';
				}
			},
			{
				field: 'money',
				title: '变更金额',
				formatter: function(value, row, index) {
					return row.action==2?'<span style="color:var(--danger-color);font-weight:600;">- '+value+'</span>':'<span style="color:var(--success-color);font-weight:600;">+ '+value+'</span>';
				}
			},
			{
				field: 'oldmoney',
				title: '变更前金额',
				formatter: function(value, row, index) {
					return '¥'+value;
				}
			},
			{
				field: 'newmoney',
				title: '变更后金额',
				formatter: function(value, row, index) {
					return '¥'+value;
				}
			},
			{
				field: 'date',
				title: '时间'
			},
			{
				field: 'trade_no',
				title: '关联订单号',
				formatter: function(value, row, index) {
					if(row.type == '代付' || row.type == '代付退回'){
						return value?'<a href="./transfer.php?bizno='+value+'">'+value+'</a>':'<span style="color:var(--text-secondary);">无</span>';
					}else{
						return value?'<a href="./order.php?column=trade_no&value='+value+'" target="_blank">'+value+'</a>':'<span style="color:var(--text-secondary);">无</span>';
					}
				}
			},
			{
				field: '',
				title: '操作',
				visible: false,
				formatter: function(value, row, index) {
					return '<a class="btn btn-xs btn-danger" onclick="delItem('+row.id+')"><i class="ri-delete-bin-line"></i> 删除</a>';
				}
			},
		],
	})
})
function delItem(id) {
	var confirmobj = layer.confirm('你确实要删除此记录吗？', {
	  btn: ['确定','取消'], icon:0
	}, function(){
	  $.ajax({
		type : 'GET',
		url : 'ajax_user.php?act=delRecord&id='+id,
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
			layer.msg('服务器错误');
			return false;
		}
	  });
	}, function(){
	  layer.close(confirmobj);
	});
}
function statistics(){
    var ii = layer.load(2, {shade:[0.1,'#fff']});
    $.ajax({
        type : 'POST',
        url : 'ajax_user.php?act=record_stats',
        data: $('#searchToolbar').serializeArray(),
        dataType : 'json',
        success : function(data) {
            layer.close(ii);
            if(data.code == 0){
                var element = $('#modal-statistics');
                var htmlContent = $("#statistics-template").html().replace(/\{(\w+)\}/g, function (match, key) {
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
$(document).ready(function(){
	$('.input-datepicker, .input-daterange').datepicker({
        format: 'yyyy-mm-dd',
		autoclose: true,
        clearBtn: true,
        language: 'zh-CN'
    });
})
</script>
