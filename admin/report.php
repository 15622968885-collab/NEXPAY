<?php
define('IN_ADMIN', true);
include("../includes/common.php");
$title = _elang('report.business_report');
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
?>
    <style>
        .report-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;}
        .report-title{font-size:18px;font-weight:600;color:var(--text-primary);display:flex;align-items:center;gap:8px;}
        .report-title i{color:var(--primary-color);}
        .header-tools{display:flex;align-items:center;gap:10px;}
        .month-picker{display:flex;align-items:center;gap:8px;background:var(--white);border:1px solid var(--border-color);border-radius:8px;padding:6px 14px;}
        .month-picker input{width:130px;border:none;outline:none;font-size:14px;color:var(--text-primary);background:transparent;cursor:pointer;}
        
        .kpi-row{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px;}
        .kpi-card{background:var(--white);border-radius:10px;padding:20px;border:1px solid var(--border-lighter);transition:all 0.3s;}
        .kpi-card:hover{box-shadow:0 4px 16px rgba(0,0,0,0.08);}
        .kpi-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
        .kpi-label{font-size:13px;color:var(--text-secondary);}
        .kpi-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#fff;}
        .kpi-icon.blue{background:linear-gradient(135deg,#409EFF,#66b1ff);}
        .kpi-icon.green{background:linear-gradient(135deg,#67C23A,#85ce61);}
        .kpi-icon.orange{background:linear-gradient(135deg,#E6A23C,#ebb563);}
        .kpi-icon.purple{background:linear-gradient(135deg,#9b59b6,#b07cc6);}
        .kpi-value{font-size:28px;font-weight:700;color:var(--text-primary);margin-bottom:4px;}
        .kpi-value .unit{font-size:14px;font-weight:400;color:var(--text-secondary);}
        .kpi-sub{display:flex;align-items:center;gap:16px;font-size:12px;color:var(--text-secondary);}
        .kpi-rate{color:#67C23A;}
        .kpi-dot{width:6px;height:6px;border-radius:50%;display:inline-block;}
        .kpi-dot.green{background:#67C23A;}
        .kpi-dot.red{background:#F56C6C;}
        
        .info-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;}
        .info-card{background:var(--white);border-radius:10px;border:1px solid var(--border-lighter);overflow:hidden;}
        .info-header{padding:14px 20px;border-bottom:1px solid var(--border-lighter);font-size:15px;font-weight:500;color:var(--text-primary);}
        .info-body{padding:16px 20px;}
        .info-row{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border-lighter);}
        .info-row:last-child{border-bottom:none;}
        .info-label{font-size:13px;color:var(--text-regular);}
        .info-val{font-size:15px;font-weight:600;color:var(--text-primary);}
        .info-val.green{color:#67C23A;}
        .info-val.blue{color:#409EFF;}
        
        .detail-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;}
        .detail-card{background:var(--white);border-radius:10px;border:1px solid var(--border-lighter);overflow:hidden;}
        .detail-header{padding:14px 20px;border-bottom:1px solid var(--border-lighter);font-size:14px;font-weight:500;color:var(--text-primary);display:flex;align-items:center;gap:6px;}
        .detail-header i{color:var(--primary-color);}
        .detail-body{padding:16px 20px;}
        .detail-row{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px dashed var(--border-lighter);}
        .detail-row:last-child{border-bottom:none;}
        .detail-label{font-size:13px;color:var(--text-secondary);}
        .detail-val{font-size:14px;font-weight:600;color:var(--text-primary);}
        .detail-extra{font-size:11px;color:var(--text-placeholder);margin-left:6px;}
        .detail-dots{display:flex;align-items:center;gap:8px;margin-top:4px;}
        
        @media(max-width:1200px){.kpi-row{grid-template-columns:repeat(2,1fr);}.info-grid,.detail-grid{grid-template-columns:1fr;}}
        @media(max-width:768px){.kpi-row{grid-template-columns:1fr;}}
    </style>
</head>
<body>
<div class="page-container">
    <div class="report-header">
        <div class="report-title"><i class="ri-file-chart-line"></i> <?php echo _elang('report.business_report'); ?></div>
        <div class="header-tools">
            <div class="month-picker">
                <i class="ri-calendar-line" style="color:var(--text-secondary)"></i>
                <input type="month" id="monthPicker" value="<?php echo date('Y-m'); ?>" min="2020-01" max="<?php echo date('Y-m'); ?>" onchange="changeMonth(this.value)">
            </div>
            <button class="el-button el-button--default el-button--small" onclick="exportExcel()"><i class="ri-file-excel-line"></i> <?php echo _elang('report.export_excel'); ?></button>
            <button class="el-button el-button--primary el-button--small" onclick="refreshData()"><i class="ri-refresh-line"></i> <?php echo _elang('common.refresh'); ?></button>
        </div>
    </div>

    <div style="font-size:15px;font-weight:500;color:var(--text-primary);margin-bottom:16px;"><?php echo _elang('admin_report.monthly_overview'); ?></div>

    <div class="kpi-row">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label"><?php echo _elang('admin_report.monthly_amount'); ?></span>
                <div class="kpi-icon blue"><i class="ri-money-cny-circle-line"></i></div>
            </div>
            <div class="kpi-value"><span class="unit">¥</span><span id="monthMoney">-</span></div>
            <div class="kpi-sub">
                <span id="moneyRate" class="kpi-rate"><span class="kpi-dot green"></span>0% <?php echo _elang('admin_report.vs_last_month'); ?></span>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label"><?php echo _elang('admin_report.monthly_orders'); ?></span>
                <div class="kpi-icon green"><i class="ri-file-list-3-line"></i></div>
            </div>
            <div class="kpi-value" id="monthOrders">-</div>
            <div class="kpi-sub">
                <span id="orderRate" class="kpi-rate"><span class="kpi-dot green"></span>0% <?php echo _elang('admin_report.vs_last_month'); ?></span>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label"><?php echo _elang('admin_report.monthly_profit'); ?></span>
                <div class="kpi-icon orange"><i class="ri-funds-line"></i></div>
            </div>
            <div class="kpi-value"><span class="unit">¥</span><span id="monthProfit">-</span></div>
            <div class="kpi-sub">
                <span><span class="kpi-dot green"></span><?php echo _elang('admin_dashboard.income'); ?>¥<span id="monthIncome">0</span> <span class="kpi-dot red"></span><?php echo _elang('admin_dashboard.cost'); ?>¥<span id="monthCost">0</span></span>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label"><?php echo _elang('admin_report.monthly_withdraw'); ?></span>
                <div class="kpi-icon purple"><i class="ri-exchange-dollar-line"></i></div>
            </div>
            <div class="kpi-value"><span class="unit">¥</span><span id="monthSettle">-</span></div>
            <div class="kpi-sub">
                <span id="settleRate" class="kpi-rate"><span class="kpi-dot green"></span>0% <?php echo _elang('admin_report.vs_last_month'); ?></span>
            </div>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <div class="info-header"><?php echo _elang('admin_report.merchant_overview'); ?></div>
            <div class="info-body">
                <div class="info-row"><span class="info-label"><?php echo _elang('admin_dashboard.total_merchants'); ?></span><span class="info-val" id="totalMerchants">-</span></div>
                <div class="info-row"><span class="info-label"><?php echo _elang('admin_report.today_new'); ?></span><span class="info-val green" id="todayNewMerchants">+0</span></div>
                <div class="info-row"><span class="info-label"><?php echo _elang('admin_report.monthly_new'); ?></span><span class="info-val green" id="monthNewMerchants">+0</span></div>
            </div>
        </div>
        <div class="info-card">
            <div class="info-header"><?php echo _elang('admin_report.pending_items'); ?></div>
            <div class="info-body">
                <div class="info-row"><span class="info-label"><?php echo _elang('admin_report.pending_settle'); ?></span><span class="info-val" id="pendingSettleCount">0</span></div>
                <div class="info-row"><span class="info-label"><?php echo _elang('admin_report.pending_merchant'); ?></span><span class="info-val" id="pendingUserCount">0</span></div>
                <div class="info-row"><span class="info-label"><?php echo _elang('admin_report.unprocessed_complaint'); ?></span><span class="info-val" id="complaintCount">0</span></div>
            </div>
        </div>
        <div class="info-card">
            <div class="info-header"><?php echo _elang('admin_report.cumulative_data'); ?></div>
            <div class="info-body">
                <div class="info-row"><span class="info-label"><?php echo _elang('admin_dashboard.total_transaction'); ?></span><span class="info-val blue" id="allMoney">¥0.00</span></div>
                <div class="info-row"><span class="info-label"><?php echo _elang('admin_dashboard.total_orders'); ?></span><span class="info-val" id="allOrders">0 <?php echo _elang('admin_dashboard.count_unit'); ?></span></div>
                <div class="info-row"><span class="info-label"><?php echo _elang('admin_report.cumulative_profit'); ?></span><span class="info-val blue" id="allProfit">¥0.00</span></div>
            </div>
        </div>
    </div>

    <div style="font-size:15px;font-weight:500;color:var(--text-primary);margin-bottom:16px;"><?php echo _elang('admin_report.monthly_detail'); ?></div>

    <div class="detail-grid">
        <div class="detail-card">
            <div class="detail-header"><i class="ri-bar-chart-box-line"></i> <?php echo _elang('admin_report.trade_data'); ?></div>
            <div class="detail-body">
                <div class="detail-row"><span class="detail-label"><?php echo _elang('admin_report.trade_success_amount'); ?></span><span class="detail-val" id="tradeSuccessMoney">¥0.00</span></div>
                <div class="detail-row"><span class="detail-label"><?php echo _elang('admin_report.trade_success_count'); ?></span><span class="detail-val" id="tradeSuccessCount">0 <?php echo _elang('admin_dashboard.count_unit'); ?></span></div>
                <div class="detail-row"><span class="detail-label"><?php echo _elang('admin_report.trade_profit'); ?></span><span class="detail-val" id="tradeProfit">¥0.00<div class="detail-dots"><span class="kpi-dot green"></span><span class="detail-extra"><?php echo _elang('admin_dashboard.income'); ?>¥<span id="tradeIncome">0</span></span><span class="kpi-dot red"></span><span class="detail-extra"><?php echo _elang('admin_dashboard.cost'); ?>¥<span id="tradeCost">0</span></span></div></span></div>
            </div>
        </div>
        <div class="detail-card">
            <div class="detail-header"><i class="ri-hand-coin-line"></i> <?php echo _elang('admin_report.withdraw_data'); ?></div>
            <div class="detail-body">
                <div class="detail-row"><span class="detail-label"><?php echo _elang('admin_report.withdraw_success_amount'); ?></span><span class="detail-val" id="settleSuccessMoney">¥0.00</span></div>
                <div class="detail-row"><span class="detail-label"><?php echo _elang('admin_report.withdraw_success_count'); ?></span><span class="detail-val" id="settleSuccessCount">0 <?php echo _elang('admin_dashboard.count_unit'); ?></span></div>
                <div class="detail-row"><span class="detail-label"><?php echo _elang('admin_report.withdraw_profit'); ?></span><span class="detail-val" id="settleProfit">¥0.00</span></div>
            </div>
        </div>
        <div class="detail-card">
            <div class="detail-header"><i class="ri-more-line"></i> <?php echo _elang('admin_report.other_data'); ?></div>
            <div class="detail-body">
                <div class="detail-row"><span class="detail-label"><?php echo _elang('report.refund_amount'); ?></span><span class="detail-val" id="refundMoney">¥0.00</span></div>
                <div class="detail-row"><span class="detail-label"><?php echo _elang('admin_report.refund_count'); ?></span><span class="detail-val" id="refundCount">0 <?php echo _elang('admin_dashboard.count_unit'); ?></span></div>
                <div class="detail-row"><span class="detail-label"><?php echo _elang('admin_report.monthly_new_merchant'); ?></span><span class="detail-val" id="newMerchantCount">0</span></div>
            </div>
        </div>
    </div>
</div>

<script>
var currentData = null;

function animateVal(id, val, prefix, suffix){
    var el = document.getElementById(id);
    if(!el) return;
    prefix = prefix || '';
    suffix = suffix || '';
    var start = 0;
    var end = parseFloat(val) || 0;
    var isFloat = !Number.isInteger(end);
    var t0 = null;
    function step(t){
        if(!t0) t0 = t;
        var p = Math.min((t - t0) / 1200, 1);
        var e = 1 - Math.pow(1 - p, 3);
        var cur = start + (end - start) * e;
        if(isFloat){
            el.textContent = prefix + (cur >= 10000 ? (cur/10000).toFixed(2) + _l('common.wan') : cur.toFixed(2)) + suffix;
        } else {
            el.textContent = prefix + Math.floor(cur).toLocaleString() + suffix;
        }
        if(p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
}

function loadData(){
    var month = document.getElementById('monthPicker').value;
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'ajax.php?act=get_report&month=' + encodeURIComponent(month), true);
    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
            try{
                var d = JSON.parse(xhr.responseText);
                if(d.code === 0){
                    currentData = d.data;
                    updateUI(d.data);
                }
            }catch(e){}
        }
    };
    xhr.send();
}

function refreshData(){
    loadData();
}

function updateUI(d){
    var m = d.month || {};
    var mt = d.merchant || {};
    var p = d.pending || {};
    var t = d.total || {};
    var dt = d.detail || {};
    
    animateVal('monthMoney', m.money || 0);
    animateVal('monthOrders', m.orders || 0, '', '');
    animateVal('monthProfit', m.profit || 0);
    animateVal('monthIncome', m.income || 0);
    animateVal('monthCost', m.cost || 0);
    animateVal('monthSettle', m.settle || 0);
    
    updateRate('moneyRate', m.rate_money);
    updateRate('orderRate', m.rate_orders);
    updateRate('settleRate', m.rate_settle);
    
    animateVal('totalMerchants', mt.total || 0, '', '');
    document.getElementById('todayNewMerchants').textContent = '+' + (mt.today_new || 0);
    document.getElementById('monthNewMerchants').textContent = '+' + (mt.month_new || 0);
    
    document.getElementById('pendingSettleCount').textContent = p.settle || 0;
    document.getElementById('pendingUserCount').textContent = p.user || 0;
    document.getElementById('complaintCount').textContent = p.complaint || 0;
    
    document.getElementById('allMoney').textContent = '¥' + formatNum(t.money || 0);
    document.getElementById('allOrders').textContent = (t.orders || 0) + ' ' + _l('admin_dashboard.count_unit');
    document.getElementById('allProfit').textContent = '¥' + formatNum(t.profit || 0);
    
    document.getElementById('tradeSuccessMoney').textContent = '¥' + formatNum(dt.trade_success_money || 0);
    document.getElementById('tradeSuccessCount').textContent = (dt.trade_success_count || 0) + ' ' + _l('admin_dashboard.count_unit');
    document.getElementById('tradeProfit').textContent = '¥' + formatNum(dt.trade_profit || 0);
    document.getElementById('tradeIncome').textContent = formatNum(dt.trade_income || 0);
    document.getElementById('tradeCost').textContent = formatNum(dt.trade_cost || 0);
    
    document.getElementById('settleSuccessMoney').textContent = '¥' + formatNum(dt.settle_success_money || 0);
    document.getElementById('settleSuccessCount').textContent = (dt.settle_success_count || 0) + ' ' + _l('admin_dashboard.count_unit');
    document.getElementById('settleProfit').textContent = '¥' + formatNum(dt.settle_profit || 0);
    
    document.getElementById('refundMoney').textContent = '¥' + formatNum(dt.refund_money || 0);
    document.getElementById('refundCount').textContent = (dt.refund_count || 0) + ' ' + _l('admin_dashboard.count_unit');
    document.getElementById('newMerchantCount').textContent = (mt.month_new || 0);
}

function updateRate(id, val){
    var el = document.getElementById(id);
    if(!el) return;
    val = val || 0;
    var cls = val >= 0 ? 'green' : 'red';
    el.innerHTML = '<span class="kpi-dot '+cls+'"></span>' + Math.abs(val).toFixed(1) + '% ' + _l('admin_report.vs_last_month');
}

function formatNum(n){
    n = parseFloat(n) || 0;
    return n >= 10000 ? (n / 10000).toFixed(2) + _l('common.wan') : n.toFixed(2);
}

function changeMonth(month){
    loadData();
}

function exportExcel(){
    var month = document.getElementById('monthPicker').value;
    window.location.href = 'ajax.php?act=export_report&month=' + encodeURIComponent(month) + '&t=' + Date.now();
}

document.addEventListener('DOMContentLoaded', loadData);
</script>
</body>
</html>
