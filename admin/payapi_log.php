<?php
include("../includes/common.php");
$title='接口调用日志';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
?>
<style>
.settings-container {padding: 24px; max-width: 1400px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
.stat-box {display:flex;gap:15px;margin-bottom:20px;flex-wrap:wrap;}
.stat-item {flex:1;min-width:160px;padding:16px;border-radius:8px;background:#fff;border:1px solid #e2e8f0;}
.stat-item .label{font-size:13px;color:#718096;}
.stat-item .value{font-size:22px;font-weight:600;margin-top:6px;color:#2d3748;}
.stat-item.official{border-left:4px solid #3182ce;}
.stat-item.self{border-left:4px solid #38a169;}
.stat-item.fee{border-left:4px solid #dd6b20;}
.filter-bar{display:flex;gap:10px;margin-bottom:15px;flex-wrap:wrap;align-items:flex-end;}
.filter-bar .form-group{margin-bottom:0;}
.filter-bar .form-control{width:auto;min-width:120px;}
</style>
<div class="settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">接口调用日志与统计 <a href="./payapi_config.php" class="btn btn-primary btn-sm pull-right">返回接口配置</a></h3></div>
<div class="panel-body">

    <div class="stat-box" id="statsBox">
        <div class="stat-item official"><div class="label">官方代收订单数</div><div class="value" id="officialNum">-</div></div>
        <div class="stat-item official"><div class="label">官方代收金额</div><div class="value" id="officialMoney">-</div></div>
        <div class="stat-item self"><div class="label">自有接口订单数</div><div class="value" id="selfNum">-</div></div>
        <div class="stat-item self"><div class="label">自有接口金额</div><div class="value" id="selfMoney">-</div></div>
        <div class="stat-item fee"><div class="label">平台手续费收入</div><div class="value" id="totalFee">-</div></div>
    </div>

    <div class="filter-bar">
        <div class="form-group"><label>商户ID</label><input type="text" name="uid" class="form-control" placeholder="商户ID"></div>
        <div class="form-group"><label>支付模式</label><select name="pay_mode" class="form-control"><option value="">全部</option><option value="0">官方代收</option><option value="1">自有接口</option></select></div>
        <div class="form-group"><label>状态</label><select name="status" class="form-control"><option value="">全部</option><option value="0">待处理</option><option value="1">成功</option><option value="2">失败</option></select></div>
        <div class="form-group"><label>订单号</label><input type="text" name="trade_no" class="form-control" placeholder="订单号"></div>
        <div class="form-group"><label>开始日期</label><input type="date" name="startdate" class="form-control"></div>
        <div class="form-group"><label>结束日期</label><input type="date" name="enddate" class="form-control"></div>
        <button class="btn btn-primary" onclick="loadList(1)">查询</button>
        <button class="btn btn-default" style="color:#333" onclick="resetFilter()">重置</button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead><tr><th>ID</th><th>商户</th><th>订单号</th><th>支付方式</th><th>插件</th><th>支付模式</th><th>金额</th><th>手续费</th><th>状态</th><th>回调状态</th><th>IP</th><th>时间</th></tr></thead>
            <tbody id="logList"></tbody>
        </table>
    </div>
    <div id="pager" style="text-align:center;margin-top:15px;"></div>
</div>
</div>
</div>
<?php include './foot.php';?>
<script>
var currentPage=1, totalPages=1;
function getFilters(){
    return {
        uid:$('[name=uid]').val(),
        pay_mode:$('[name=pay_mode]').val(),
        status:$('[name=status]').val(),
        trade_no:$('[name=trade_no]').val(),
        startdate:$('[name=startdate]').val(),
        enddate:$('[name=enddate]').val(),
    };
}
function loadList(page){
    currentPage=page||1;
    var data=getFilters();data.page=currentPage;data.limit=20;
    $.ajax({type:'POST',dataType:'json',data:data,url:'ajax.php?act=payapi_log_list',success:function(res){
        if(res.code==0){
            var list = res.data || [];
            var html='';
            if(!list || list.length==0){
                html='<tr><td colspan="12" style="text-align:center;color:#999;padding:30px;">暂无日志</td></tr>';
            }else{
                list.forEach(function(r){
                    var modeBadge=r.pay_mode==1?'<span class="label label-success">自有接口</span>':'<span class="label label-primary">官方代收</span>';
                    var statusBadge=['<span class="label label-default">待处理</span>','<span class="label label-success">成功</span>','<span class="label label-danger">失败</span>'][r.status];
                    var callbackBadge=['<span class="label label-default">未回调</span>','<span class="label label-success">成功</span>','<span class="label label-danger">失败</span>'][r.callback_status];
                    html+='<tr>'+
                        '<td>'+r.id+'</td>'+
                        '<td>'+(r.username||r.account||r.uid)+'('+r.uid+')</td>'+
                        '<td>'+r.trade_no+'</td>'+
                        '<td>'+r.type+'</td>'+
                        '<td>'+r.plugin+'</td>'+
                        '<td>'+modeBadge+'</td>'+
                        '<td>¥'+r.money+'</td>'+
                        '<td>¥'+r.fee+'</td>'+
                        '<td>'+statusBadge+'</td>'+
                        '<td>'+callbackBadge+'</td>'+
                        '<td>'+r.ip+'</td>'+
                        '<td>'+r.addtime+'</td>'+
                    '</tr>';
                });
            }
            $('#logList').html(html);
            totalPages=Math.ceil(res.count/res.limit);
            renderPager(res.count);
        }
    }});
}
function renderPager(count){
    var html='共'+count+'条，第'+currentPage+'/'+(totalPages||1)+'页 ';
    if(currentPage>1) html+='<button class="btn btn-xs btn-default" style="color:#333" onclick="loadList('+(currentPage-1)+')">上一页</button> ';
            if(currentPage<totalPages) html+='<button class="btn btn-xs btn-default" style="color:#333" onclick="loadList('+(currentPage+1)+')">下一页</button>';
    $('#pager').html(html);
}
function loadStats(){
    var data=getFilters();
    $.ajax({type:'POST',dataType:'json',data:data,url:'ajax.php?act=payapi_log_stats',success:function(res){
        if(res.code==0){
            var officialNum=0,officialMoney=0,selfNum=0,selfMoney=0,totalFee=0;
            (res.data.mode_stats||[]).forEach(function(s){
                if(s.pay_mode==0){officialNum=s.num;officialMoney=s.money;}
                else if(s.pay_mode==1){selfNum=s.num;selfMoney=s.money;}
                totalFee+=parseFloat(s.fee);
            });
            $('#officialNum').text(officialNum);
            $('#officialMoney').text('¥'+officialMoney);
            $('#selfNum').text(selfNum);
            $('#selfMoney').text('¥'+selfMoney);
            $('#totalFee').text('¥'+totalFee.toFixed(2));
        }
    }});
}
function resetFilter(){
    $('.filter-bar [name]').val('');
    loadList(1);loadStats();
}
$(function(){loadList(1);loadStats();});
</script>
