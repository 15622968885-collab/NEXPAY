<?php
define('IN_ADMIN', true);
include("../includes/common.php");
$title = _elang('menu.console');
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

// 检查必要的系统配置
$config_tips = [];
if(!isset($conf['reg_open']) || $conf['reg_open'] == 0){
    $config_tips[] = [
        'title' => '开放注册',
        'url' => './set_site.php',
        'desc' => '未开启开放注册，用户无法自助注册账号'
    ];
}
if(!isset($conf['test_open']) || $conf['test_open'] == 0){
    $config_tips[] = [
        'title' => '测试支付',
        'url' => './set_site.php',
        'desc' => '未开启测试支付，商户无法体验支付流程'
    ];
}
if(!isset($conf['recharge']) || $conf['recharge'] == 0){
    $config_tips[] = [
        'title' => '余额充值',
        'url' => './set_pay.php',
        'desc' => '未开启余额充值，商户无法使用余额充值功能'
    ];
}
?>
    <style>
        .config-tip-bar{background: linear-gradient(135deg, #0066ff 0%, #007bff 100%);border-radius:10px;margin-bottom:16px;padding:16px 20px;display:flex;align-items:center;gap:16px;flex-wrap:wrap;box-shadow:0 4px 15px rgba(102,126,234,0.3);animation:configTipIn 0.5s ease;}
        @keyframes configTipIn{from{opacity:0;transform:translateY(-10px);}to{opacity:1;transform:translateY(0);}}
        .config-tip-icon{width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
        .config-tip-icon i{font-size:20px;color:#fff;}
        .config-tip-content{flex:1;min-width:200px;}
        .config-tip-title{font-size:14px;font-weight:600;color:#fff;margin-bottom:4px;}
        .config-tip-items{display:flex;flex-wrap:wrap;gap:8px;}
        .config-tip-item{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;background:rgba(255,255,255,0.15);border-radius:6px;font-size:12px;color:#fff;text-decoration:none;transition:all 0.2s;}
        .config-tip-item:hover{background:rgba(255,255,255,0.3);color:#fff;transform:translateY(-1px);}
        .config-tip-item i{font-size:14px;}
        .config-tip-item .badge{display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;border-radius:50%;background:#F56C6C;color:#fff;font-size:10px;font-weight:600;}
        .config-tip-close{width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,0.15);border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;flex-shrink:0;}
        .config-tip-close:hover{background:rgba(245,108,108,0.5);transform:rotate(90deg);}
        @media(max-width:768px){.config-tip-bar{padding:12px 16px;flex-direction:column;align-items:flex-start;gap:10px;}.config-tip-items{width:100%;}}
        .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;}
        .page-title{font-size:18px;font-weight:600;color:var(--text-primary);display:flex;align-items:center;gap:8px;}
        .page-title i{color:var(--primary-color);}
        .header-right{display:flex;align-items:center;gap:12px;}
        
        .notice-bar{background:linear-gradient(90deg,#409EFF,#66b1ff);border-radius:6px;margin-bottom:16px;overflow:hidden;transition:all 0.3s;}
        .notice-bar-header{display:flex;align-items:center;padding:8px 14px;color:#fff;cursor:pointer;user-select:none;}
        .notice-bar-icon{width:20px;height:20px;border-radius:4px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;margin-right:10px;font-size:12px;}
        .notice-bar-text{flex:1;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .notice-bar-text a{color:#fff;text-decoration:none;}
        .notice-bar-text a:hover{text-decoration:underline;}
        .notice-bar-badge{font-size:10px;padding:2px 6px;background:rgba(255,255,255,0.2);border-radius:3px;margin-left:10px;}
        .notice-bar-toggle{width:20px;height:20px;border-radius:4px;background:transparent;border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;}
        .notice-bar-toggle:hover{background:rgba(255,255,255,0.2);}
        .notice-bar-toggle i{transition:transform 0.3s;}
        .notice-bar.expanded .notice-bar-toggle i{transform:rotate(180deg);}
        .notice-bar-close{width:20px;height:20px;border-radius:4px;background:transparent;border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;margin-left:6px;}
        .notice-bar-close:hover{background:rgba(245,108,108,0.5);}
        .notice-bar-body{display:none;background:rgba(255,255,255,0.1);border-top:1px solid rgba(255,255,255,0.1);}
        .notice-bar.expanded .notice-bar-body{display:block;}
        .notice-bar-list{list-style:none;padding:0;margin:0;max-height:180px;overflow-y:auto;}
        .notice-bar-list::-webkit-scrollbar{width:4px;}
        .notice-bar-list::-webkit-scrollbar-thumb{background:rgba(255,255,255,0.3);border-radius:2px;}
        .notice-bar-item{display:flex;align-items:center;gap:10px;padding:10px 14px;border-bottom:1px solid rgba(255,255,255,0.1);color:#fff;cursor:pointer;transition:background 0.2s;}
        .notice-bar-item:last-child{border-bottom:none;}
        .notice-bar-item:hover{background:rgba(255,255,255,0.1);}
        .notice-bar-item-icon{width:18px;height:18px;border-radius:4px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-size:10px;flex-shrink:0;}
        .notice-bar-item-content{flex:1;min-width:0;}
        .notice-bar-item-title{font-size:12px;font-weight:500;margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .notice-bar-item-title a{color:#fff;text-decoration:none;}
        .notice-bar-item-desc{font-size:11px;opacity:0.8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .notice-bar-item-date{font-size:10px;opacity:0.6;white-space:nowrap;}
        .notice-bar-dots{display:flex;gap:4px;margin-left:10px;}
        .notice-bar-dot{width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,0.4);cursor:pointer;transition:all 0.2s;}
        .notice-bar-dot.active{background:#fff;width:14px;border-radius:3px;}
        
        .kpi-row{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px;}
        .kpi-card{background:var(--white);border-radius:10px;padding:20px;display:flex;align-items:flex-start;gap:16px;transition:all 0.3s;border:1px solid var(--border-lighter);}
        .kpi-card:hover{box-shadow:0 4px 16px rgba(0,0,0,0.08);transform:translateY(-2px);}
        .kpi-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;color:#fff;flex-shrink:0;}
        .kpi-icon.blue{background:linear-gradient(135deg,#409EFF,#66b1ff);}
        .kpi-icon.green{background:linear-gradient(135deg,#67C23A,#85ce61);}
        .kpi-icon.orange{background:linear-gradient(135deg,#E6A23C,#ebb563);}
        .kpi-icon.purple{background:linear-gradient(135deg,#9b59b6,#b07cc6);}
        .kpi-info{flex:1;}
        .kpi-label{font-size:13px;color:var(--text-secondary);margin-bottom:8px;}
        .kpi-value{font-size:28px;font-weight:700;color:var(--text-primary);line-height:1.2;}
        .kpi-value .unit{font-size:14px;font-weight:400;color:var(--text-secondary);}
        .kpi-footer{display:flex;align-items:center;gap:12px;margin-top:10px;font-size:12px;color:var(--text-secondary);}
        .kpi-trend{display:inline-flex;align-items:center;gap:3px;padding:2px 6px;border-radius:4px;}
        .kpi-trend.up{color:#67C23A;background:rgba(103,194,58,0.1);}
        .kpi-trend.down{color:#F56C6C;background:rgba(245,108,108,0.1);}
        
        .main-grid{display:grid;grid-template-columns:1fr 380px;gap:20px;margin-bottom:20px;}
        .card{background:var(--white);border-radius:10px;border:1px solid var(--border-lighter);overflow:hidden;}
        .card-header{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border-lighter);}
        .card-title{font-size:15px;font-weight:500;color:var(--text-primary);display:flex;align-items:center;gap:6px;}
        .card-title i{color:var(--primary-color);font-size:16px;}
        .card-body{padding:20px;}
        .chart-wrap{height:320px;}
        
        .bottom-grid{display:grid;grid-template-columns:1fr 380px;gap:20px;}
        
        .rank-list{list-style:none;padding:0;margin:0;}
        .rank-item{display:flex;align-items:center;padding:12px 0;border-bottom:1px solid var(--border-lighter);}
        .rank-item:last-child{border-bottom:none;}
        .rank-num{width:24px;height:24px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;margin-right:12px;background:var(--fill-blank);color:var(--text-secondary);}
        .rank-num.top1{background:linear-gradient(135deg,#FFD700,#FFA500);color:#fff;}
        .rank-num.top2{background:linear-gradient(135deg,#C0C0C0,#A9A9A9);color:#fff;}
        .rank-num.top3{background:linear-gradient(135deg,#CD7F32,#8B4513);color:#fff;}
        .rank-info{flex:1;min-width:0;}
        .rank-name{font-size:13px;color:var(--text-primary);font-weight:50;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
        .rank-sub{font-size:12px;color:var(--text-secondary);margin-top:2px;}
        .rank-val{font-size:15px;font-weight:600;color:var(--primary-color);}
        
        .sys-list{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
        .sys-item{display:flex;align-items:center;gap:10px;padding:12px;background:var(--fill-blank);border-radius:8px;}
        .sys-icon{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;color:#fff;}
        .sys-icon.blue{background:rgba(64,158,255,0.15);color:#409EFF;}
        .sys-icon.green{background:rgba(103,194,58,0.15);color:#67C23A;}
        .sys-icon.orange{background:rgba(230,162,60,0.15);color:#E6A23C;}
        .sys-icon.purple{background:rgba(155,89,182,0.15);color:#9b59b6;}
        .sys-label{font-size:12px;color:var(--text-secondary);}
        .sys-val{font-size:15px;font-weight:600;color:var(--text-primary);}
        
        .data-table{width:100%;border-collapse:collapse;}
        .data-table th{background:var(--fill-blank);padding:10px 14px;text-align:left;font-size:13px;font-weight:500;color:var(--text-secondary);border-bottom:1px solid var(--border-lighter);}
        .data-table td{padding:10px 14px;font-size:13px;color:var(--text-regular);border-bottom:1px solid var(--border-lighter);}
        .data-table tbody tr:hover{background:var(--fill-light);}
        .data-table .today-row{background:rgba(64,158,255,0.04);}
        .data-table .today-row td{font-weight:500;}
        .data-table .num{text-align:right;font-weight:600;color:var(--primary-color);}
        
        @media(max-width:1200px){.kpi-row{grid-template-columns:repeat(2,1fr);}.main-grid,.bottom-grid{grid-template-columns:1fr;}}
        @media(max-width:768px){.kpi-row{grid-template-columns:1fr;}.sys-list{grid-template-columns:1fr;}.notice-bar-dots{display:none;}.notice-bar-badge{display:none;}}
		.page-header {margin: 0px 0 20px;!important}
    </style>
</head>
<body>
<div class="page-container">
    <?php if(!empty($config_tips)): ?>
    <div class="config-tip-bar" id="configTipBar">
        <div class="config-tip-icon"><i class="ri-settings-3-line"></i></div>
        <div class="config-tip-content">
            <div class="config-tip-title">系统配置提醒</div>
            <div class="config-tip-items">
                <?php foreach($config_tips as $tip): ?>
                <a href="<?php echo $tip['url']; ?>" class="config-tip-item" title="<?php echo $tip['desc']; ?>">
                    <span class="badge">!</span>
                    <span>去配置<?php echo $tip['title']; ?></span>
                    <i class="ri-arrow-right-s-line"></i>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <button class="config-tip-close" onclick="closeConfigTip()"><i class="ri-close-line"></i></button>
    </div>
    <script>
    function closeConfigTip(){
        var el = document.getElementById('configTipBar');
        if(el){
            el.style.transition = 'all 0.3s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-20px)';
            setTimeout(function(){ el.style.display = 'none'; }, 300);
        }
        try{
            localStorage.setItem('config_tip_closed', '1');
        }catch(e){}
    }
    (function(){
        try{
            if(localStorage.getItem('config_tip_closed') === '1'){
                var el = document.getElementById('configTipBar');
                if(el) el.style.display = 'none';
            }
        }catch(e){}
    })();
    </script>
    <?php endif; ?>
    <div class="notice-bar" id="noticeBar" style="display:none;">
        <div class="notice-bar-header" onclick="toggleNoticeBar()">
            <div class="notice-bar-icon"><i class="ri-megaphone-line"></i></div>
            <div class="notice-bar-text" id="noticeBarText">加载中...</div>
            <div class="notice-bar-dots" id="noticeBarDots"></div>
            <button class="notice-bar-toggle" onclick="event.stopPropagation();toggleNoticeBar()"><i class="ri-arrow-down-s-line"></i></button>
            <button class="notice-bar-close" onclick="event.stopPropagation();closeNoticeBar()"><i class="ri-close-line"></i></button>
        </div>
        <div class="notice-bar-body">
            <ul class="notice-bar-list" id="noticeBarList"></ul>
        </div>
    </div>
    
    <div class="page-header">
        <div class="page-title"><i class="ri-dashboard-line"></i> <?php echo _elang('menu.dashboard'); ?></div>
        <div class="header-right">
            <div style="display:flex;align-items:center;gap:8px;background:var(--fill-blank);border-radius:8px;padding:4px;">
                <button class="time-btn active" data-range="7"><?php echo _elang('dashboard.last_days', 7); ?></button>
                <button class="time-btn" data-range="30"><?php echo _elang('dashboard.last_days', 30); ?></button>
            </div>
            <button class="el-button el-button--default el-button--small" id="refreshBtn"><i class="ri-refresh-line"></i> <?php echo _elang('common.refresh'); ?></button>
        </div>
    </div>

    <div class="kpi-row">
        <div class="kpi-card">
            <div class="kpi-icon blue"><i class="ri-money-cny-circle-line"></i></div>
            <div class="kpi-info">
                <div class="kpi-label"><?php echo _elang('admin_dashboard.today_total_amount'); ?></div>
                <div class="kpi-value"><span class="unit">¥</span><span id="todayMoney">-</span></div>
                <div class="kpi-footer">
                    <span><?php echo _elang('dashboard.yesterday'); ?> ¥<span id="yesterdayMoney">-</span></span>
                    <span id="moneyTrend" class="kpi-trend up"><i class="ri-arrow-up-s-line"></i><span>--</span></span>
                </div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon green"><i class="ri-file-list-3-line"></i></div>
            <div class="kpi-info">
                <div class="kpi-label"><?php echo _elang('admin_dashboard.today_order_count'); ?></div>
                <div class="kpi-value" id="todayOrders">-</div>
                <div class="kpi-footer">
                    <span><?php echo _elang('dashboard.yesterday'); ?> <span id="yesterdayOrders">-</span> <?php echo _elang('admin_dashboard.count_unit'); ?></span>
                    <span id="orderTrend" class="kpi-trend up"><i class="ri-arrow-up-s-line"></i><span>--</span></span>
                </div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon orange"><i class="ri-funds-line"></i></div>
            <div class="kpi-info">
                <div class="kpi-label"><?php echo _elang('admin_dashboard.today_platform_profit'); ?></div>
                <div class="kpi-value"><span class="unit">¥</span><span id="todayProfit">-</span></div>
                <div class="kpi-footer">
                    <span><?php echo _elang('admin_dashboard.income'); ?>¥<span id="todayIncome">-</span></span>
                    <span><?php echo _elang('admin_dashboard.cost'); ?>¥<span id="todayCost">-</span></span>
                </div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon purple"><i class="ri-exchange-dollar-line"></i></div>
            <div class="kpi-info">
                <div class="kpi-label"><?php echo _elang('admin_dashboard.today_withdraw'); ?></div>
                <div class="kpi-value"><span class="unit">¥</span><span id="todaySettle">-</span></div>
                <div class="kpi-footer">
                    <span><?php echo _elang('admin_dashboard.pending_review'); ?> <span id="pendingSettle">-</span> <?php echo _elang('admin_dashboard.count_unit'); ?></span>
                    <span id="settleTrend" class="kpi-trend up"><i class="ri-arrow-up-s-line"></i><span>--</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- 自有接口统计区域 -->
    <div id="payapiStatsSection" style="display:none;">
        <div class="kpi-row" style="margin-top:0;">
            <div class="kpi-card">
                <div class="kpi-icon" style="background:linear-gradient(135deg,#38a169,#2f855a);"><i class="ri-plug-line"></i></div>
                <div class="kpi-info">
                    <div class="kpi-label">今日自有接口订单</div>
                    <div class="kpi-value"><span id="payapiTodayOrders">-</span><span class="unit">笔</span></div>
                    <div class="kpi-footer">
                        <span>金额 ¥<span id="payapiTodayMoney">-</span></span>
                        <span>手续费 ¥<span id="payapiTodayFee">-</span></span>
                    </div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon" style="background:linear-gradient(135deg,#3182ce,#2c5282);"><i class="ri-bank-line"></i></div>
                <div class="kpi-info">
                    <div class="kpi-label">今日官方代收订单</div>
                    <div class="kpi-value"><span id="payapiOfficialOrders">-</span><span class="unit">笔</span></div>
                    <div class="kpi-footer">
                        <span>金额 ¥<span id="payapiOfficialMoney">-</span></span>
                    </div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon" style="background:linear-gradient(135deg,#dd6b20,#c05621);"><i class="ri-user-settings-line"></i></div>
                <div class="kpi-info">
                    <div class="kpi-label">已配置自有接口商户</div>
                    <div class="kpi-value"><span id="payapiUserCount">-</span><span class="unit">家</span></div>
                    <div class="kpi-footer">
                        <span>累计订单 <span id="payapiTotalOrders">-</span> 笔</span>
                        <span>累计金额 ¥<span id="payapiTotalMoney">-</span></span>
                    </div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon" style="background:linear-gradient(135deg,#9b59b6,#b07cc6);"><i class="ri-money-cny-circle-line"></i></div>
                <div class="kpi-info">
                    <div class="kpi-label">累计手续费收入</div>
                    <div class="kpi-value"><span class="unit">¥</span><span id="payapiTotalFee">-</span></div>
                    <div class="kpi-footer">
                        <span>昨日订单 <span id="payapiYesterdayOrders">-</span> 笔</span>
                        <span>昨日金额 ¥<span id="payapiYesterdayMoney">-</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="main-grid">
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="ri-line-chart-line"></i> <?php echo _elang('admin_dashboard.trend_days'); ?><span id="rangeLabel">7</span><?php echo _elang('admin_dashboard.trend_days_suffix'); ?></div>
                <div style="display:flex;gap:16px;font-size:12px;color:var(--text-secondary);">
                    <span><i class="ri-checkbox-circle-fill" style="color:#409EFF;"></i> <?php echo _elang('dashboard.order_count'); ?></span>
                    <span><i class="ri-checkbox-circle-fill" style="color:#67C23A;"></i> <?php echo _elang('admin_dashboard.platform_income'); ?></span>
                </div>
            </div>
            <div class="card-body" style="padding:0;"><div id="trendChart" class="chart-wrap"></div></div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="ri-pie-chart-line"></i> <?php echo _elang('dashboard.channel_distribution'); ?></div>
            </div>
            <div class="card-body" style="padding:0;"><div id="pieChart" class="chart-wrap"></div></div>
        </div>
    </div>

    <div class="bottom-grid">
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="ri-bar-chart-grouped-line"></i> <?php echo _elang('admin_dashboard.merchant_rank'); ?></div>
            </div>
            <div class="card-body">
                <ul class="rank-list" id="merchantRank">
                    <li class="rank-item"><div class="rank-name text-muted"><?php echo _elang('dashboard.loading'); ?></div></li>
                </ul>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="ri-information-line"></i> <?php echo _elang('admin_dashboard.system_info'); ?></div>
            </div>
            <div class="card-body">
                <div class="sys-list">
                    <div class="sys-item"><div class="sys-icon blue"><i class="ri-code-box-line"></i></div><div><div class="sys-label"><?php echo _elang('admin_dashboard.system_version'); ?></div><div class="sys-val" id="sysVersion">-</div></div></div>
                    <div class="sys-item"><div class="sys-icon green"><i class="ri-database-2-line"></i></div><div><div class="sys-label">PHP <?php echo _elang('admin_dashboard.version'); ?></div><div class="sys-val" id="phpVersion">-</div></div></div>
                    <div class="sys-item"><div class="sys-icon orange"><i class="ri-server-line"></i></div><div><div class="sys-label">MySQL <?php echo _elang('admin_dashboard.version'); ?></div><div class="sys-val" id="mysqlVersion">-</div></div></div>
                    <div class="sys-item"><div class="sys-icon purple"><i class="ri-time-line"></i></div><div><div class="sys-label"><?php echo _elang('admin_dashboard.server_time'); ?></div><div class="sys-val" id="serverTime">-</div></div></div>
                    <div class="sys-item"><div class="sys-icon blue"><i class="ri-user-3-line"></i></div><div><div class="sys-label"><?php echo _elang('admin_dashboard.total_merchants'); ?></div><div class="sys-val" id="totalUsers">-</div></div></div>
                    <div class="sys-item"><div class="sys-icon green"><i class="ri-shopping-cart-line"></i></div><div><div class="sys-label"><?php echo _elang('admin_dashboard.total_orders'); ?></div><div class="sys-val" id="totalOrders">-</div></div></div>
                    <div class="sys-item"><div class="sys-icon orange"><i class="ri-money-dollar-circle-line"></i></div><div><div class="sys-label"><?php echo _elang('admin_dashboard.total_transaction'); ?></div><div class="sys-val" id="totalMoney">-</div></div></div>
                    <div class="sys-item"><div class="sys-icon purple"><i class="ri-shield-check-line"></i></div><div><div class="sys-label"><?php echo _elang('admin_dashboard.system_status'); ?></div><div class="sys-val" style="color:#67C23A;"><?php echo _elang('admin_dashboard.running_normal'); ?></div></div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-top:20px;">
        <div class="card-header">
            <div class="card-title"><i class="ri-table-line"></i> <?php echo _elang('admin_dashboard.pay_method_stats'); ?></div>
            <button class="el-button el-button--default el-button--small" id="refreshBtn2"><i class="ri-refresh-line"></i> <?php echo _elang('common.refresh'); ?></button>
        </div>
        <div class="card-body" style="padding:0;overflow-x:auto;">
            <table class="data-table">
                <thead><tr id="paytypeHead"><th><?php echo _elang('report.date'); ?></th></tr></thead>
                <tbody id="paytypeBody"><tr><td colspan="100" class="text-center text-muted" style="padding:40px;"><?php echo _elang('dashboard.loading'); ?></td></tr></tbody>
            </table>
        </div>
    </div>
</div>

<script src="../assets/js/echarts.min.js"></script>
<script>
var trendChart, pieChart;
var currentRange = 7;
var currentData = null;
var noticeData = [];
var noticeIndex = 0;
var noticeTimer = null;

function loadRemoteNotice(){
    var noticeBar = document.getElementById('noticeBar');
    
    fetch('ajax.php?act=get_remote_notice', {method: 'GET'})
        .then(function(res){ return res.json(); })
        .then(function(data){
            if(data.code === 1 && data.data && data.data.length > 0){
                noticeData = data.data;
                noticeBar.style.display = 'block';
                renderNoticeBar();
                startNoticeCarousel();
            }
        })
        .catch(function(err){});
}

function renderNoticeBar(){
    var noticeBarText = document.getElementById('noticeBarText');
    var noticeBarDots = document.getElementById('noticeBarDots');
    var noticeBarList = document.getElementById('noticeBarList');
    
    if(noticeData.length === 0) return;
    
    var item = noticeData[noticeIndex];
    var isNew = isToday(item.date);
    
    var textHtml = '';
    if(item.domain){
        textHtml = '<a href="' + item.domain + '" target="_blank">' + item.title + '</a>';
    } else {
        textHtml = item.title;
    }
    if(isNew){
        textHtml += '<span class="notice-bar-badge">广告</span>';
    }
    noticeBarText.innerHTML = textHtml;
    
    var dotsHtml = '';
    for(var i = 0; i < noticeData.length && i < 5; i++){
        dotsHtml += '<div class="notice-bar-dot ' + (i === noticeIndex ? 'active' : '') + '" onclick="event.stopPropagation();goToNotice(' + i + ')"></div>';
    }
    noticeBarDots.innerHTML = dotsHtml;
    
    var listHtml = '';
    noticeData.forEach(function(item, index){
        listHtml += '<li class="notice-bar-item" onclick="window.open(\'' + (item.domain || '#') + '\', \'_blank\')">';
        listHtml += '<div class="notice-bar-item-icon"><i class="ri-notification-3-line"></i></div>';
        listHtml += '<div class="notice-bar-item-content">';
        listHtml += '<div class="notice-bar-item-title">' + item.title + '</div>';
        if(item.content){
            listHtml += '<div class="notice-bar-item-desc">' + item.content + '</div>';
        }
        listHtml += '</div>';
        if(item.date){
            listHtml += '<div class="notice-bar-item-date">' + item.date.split(' ')[0] + '</div>';
        }
        listHtml += '</li>';
    });
    noticeBarList.innerHTML = listHtml;
}

function startNoticeCarousel(){
    if(noticeData.length <= 1) return;
    
    noticeTimer = setInterval(function(){
        noticeIndex = (noticeIndex + 1) % noticeData.length;
        renderNoticeBar();
    }, 5000);
}

function stopNoticeCarousel(){
    if(noticeTimer){
        clearInterval(noticeTimer);
        noticeTimer = null;
    }
}

function goToNotice(index){
    stopNoticeCarousel();
    noticeIndex = index;
    renderNoticeBar();
    startNoticeCarousel();
}

function toggleNoticeBar(){
    var noticeBar = document.getElementById('noticeBar');
    noticeBar.classList.toggle('expanded');
}

function closeNoticeBar(){
    var noticeBar = document.getElementById('noticeBar');
    stopNoticeCarousel();
    noticeBar.style.display = 'none';
}

function isToday(dateStr){
    if(!dateStr) return false;
    var d = new Date(dateStr);
    var today = new Date();
    return d.toDateString() === today.toDateString();
}

function initCharts() {
    trendChart = echarts.init(document.getElementById('trendChart'));
    pieChart = echarts.init(document.getElementById('pieChart'));
    
    trendChart.setOption({
        tooltip: {trigger: 'axis', backgroundColor: '#fff', borderColor: '#ebeef5', borderWidth: 1, textStyle: {color: '#303133'}, axisPointer: {type: 'cross'}},
        legend: {data: [_l('dashboard.order_count'), _l('admin_dashboard.platform_income')], bottom: 0, textStyle: {color: '#606266'}},
        grid: {left: '3%', right: '4%', bottom: '15%', top: '10%', containLabel: true},
        xAxis: {type: 'category', boundaryGap: false, data: [], axisLine: {lineStyle: {color: '#dcdfe6'}}, axisLabel: {color: '#606266', fontSize: 11}},
        yAxis: [
            {type: 'value', name: _l('dashboard.order_count'), axisLine: {show: false}, axisTick: {show: false}, axisLabel: {color: '#909399'}, splitLine: {lineStyle: {color: '#f0f0f0'}}},
            {type: 'value', name: _l('dashboard.income_amount'), axisLine: {show: false}, axisTick: {show: false}, axisLabel: {color: '#909399'}, splitLine: {show: false}}
        ],
        series: [
            {name: _l('dashboard.order_count'), type: 'line', smooth: true, symbol: 'circle', symbolSize: 5, data: [], itemStyle: {color: '#409EFF'}, areaStyle: {color: new echarts.graphic.LinearGradient(0,0,0,1,[{offset:0,color:'rgba(64,158,255,0.25)'},{offset:1,color:'rgba(64,158,255,0.02)'}])}},
            {name: _l('admin_dashboard.platform_income'), type: 'line', smooth: true, symbol: 'circle', symbolSize: 5, yAxisIndex: 1, data: [], itemStyle: {color: '#67C23A'}}
        ]
    });
    
    pieChart.setOption({
        tooltip: {trigger: 'item', backgroundColor: '#fff', borderColor: '#ebeef5', borderWidth: 1, textStyle: {color: '#303133'}, formatter: '{b}: ¥{c} ({d}%)'},
        legend: {orient: 'vertical', right: '5%', top: 'center', textStyle: {color: '#606266', fontSize: 12}},
        series: [{name: _l('dashboard.channel_distribution'), type: 'pie', radius: ['45%', '70%'], center: ['38%', '50%'], avoidLabelOverlap: false, label: {show: false}, emphasis: {label: {show: true, fontSize: 14, fontWeight: 'bold'}}, labelLine: {show: false}, itemStyle: {borderColor: '#fff', borderWidth: 2}, data: []}]
    });
}

function loadData() {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'ajax.php?act=getcount', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                var d = JSON.parse(xhr.responseText);
                if (d.code === 0) {
                    currentData = d;
                    updateUI(d);
                }
            } catch (e) {}
        }
    };
    xhr.send();
}

function updateUI(d) {
    animateVal('todayMoney', d.count5 || d.today_money || 0);
    animateVal('todayOrders', d.count4 || d.today_orders || 0);
    animateVal('todayProfit', d.count15 || d.today_profit || 0);

    var settleStats = d.settleStats || {};
    animateVal('todaySettle', settleStats.today || 0);

    var yesterday = d.yesterday || {};
    document.getElementById('yesterdayMoney').textContent = formatNum(yesterday.money || d.yesterday_money || 0);
    document.getElementById('yesterdayOrders').textContent = yesterday.orders || d.yesterday_orders || 0;

    var todayVsYesterday = d.todayVsYesterday || {};
    var todayData = todayVsYesterday.today || {};
    document.getElementById('todayIncome').textContent = formatNum(todayData.income || d.today_income || 0);
    document.getElementById('todayCost').textContent = formatNum(todayData.cost || d.today_cost || 0);
    document.getElementById('pendingSettle').textContent = d.count3 || d.pending_settle || 0;

    var yesterdayData = todayVsYesterday.yesterday || {};
    setTrend('moneyTrend', todayData.money || d.today_money || 0, yesterdayData.money || d.yesterday_money || 0);
    setTrend('orderTrend', todayData.orders || d.today_orders || 0, yesterdayData.orders || d.yesterday_orders || 0);
    setTrend('settleTrend', settleStats.today || 0, settleStats.yesterday || 0);

    var systemInfo = d.systemInfo || {};
    document.getElementById('sysVersion').textContent = systemInfo.version || '-';
    document.getElementById('phpVersion').textContent = systemInfo.php || '<?php echo PHP_VERSION;?>';
    document.getElementById('mysqlVersion').textContent = systemInfo.mysql || '-';
    document.getElementById('serverTime').textContent = '<?php echo date("Y-m-d H:i:s");?>';

    animateVal('totalUsers', d.count2 || d.user_total || d.count_user || 0);
    animateVal('totalOrders', d.count1 || d.order_total || d.count_order || 0);
    document.getElementById('totalMoney').textContent = '¥' + formatNum(d.count6 || d.money_total || d.count_money || 0);

    // 自有接口统计数据
    var payapiStats = d.payapiStats || {};
    if(payapiStats.enabled){
        document.getElementById('payapiStatsSection').style.display = 'block';
        document.getElementById('payapiTodayOrders').textContent = payapiStats.today_orders || 0;
        document.getElementById('payapiTodayMoney').textContent = formatNum(payapiStats.today_money || 0);
        document.getElementById('payapiTodayFee').textContent = formatNum(payapiStats.today_fee || 0);
        document.getElementById('payapiOfficialOrders').textContent = payapiStats.official_today_orders || 0;
        document.getElementById('payapiOfficialMoney').textContent = formatNum(payapiStats.official_today_money || 0);
        document.getElementById('payapiUserCount').textContent = payapiStats.user_count || 0;
        document.getElementById('payapiTotalOrders').textContent = payapiStats.total_orders || 0;
        document.getElementById('payapiTotalMoney').textContent = formatNum(payapiStats.total_money || 0);
        document.getElementById('payapiTotalFee').textContent = formatNum(payapiStats.total_fee || 0);
        document.getElementById('payapiYesterdayOrders').textContent = payapiStats.yesterday_orders || 0;
        document.getElementById('payapiYesterdayMoney').textContent = formatNum(payapiStats.yesterday_money || 0);
    }

    updateTrend();
    updatePie(d);
    updateMerchantRank(d);
    updatePaytypeTable(d);
}

function animateVal(id, val) {
    var el = document.getElementById(id);
    if (!el) return;
    var start = 0, end = parseFloat(val) || 0, isFloat = (end % 1 !== 0), t0 = null;
    function step(t) {
        if (!t0) t0 = t;
        var p = Math.min((t - t0) / 1200, 1);
        var e = 1 - Math.pow(1 - p, 3);
        var cur = start + (end - start) * e;
        if (isFloat) {
            el.textContent = (cur >= 10000 ? (cur / 10000).toFixed(2) + _l('common.wan') : cur.toFixed(2));
        } else {
            el.textContent = Math.floor(cur).toLocaleString();
        }
        if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
}

function setTrend(id, today, yesterday) {
    var el = document.getElementById(id);
    if (!el) return;
    var diff = 0;
    if (yesterday > 0) {
        diff = ((today - yesterday) / yesterday * 100).toFixed(1);
    } else {
        diff = today > 0 ? 100 : 0;
    }
    el.className = 'kpi-trend ' + (diff >= 0 ? 'up' : 'down');
    el.innerHTML = '<i class="ri-arrow-' + (diff >= 0 ? 'up' : 'down') + '-s-line"></i><span>' + Math.abs(diff) + '%</span>';
}

function formatNum(n) {
    n = parseFloat(n) || 0;
    return n >= 10000 ? (n / 10000).toFixed(2) + _l('common.wan') : n.toFixed(2);
}

function updateTrend() {
    if (!currentData) {
        console.log('No data loaded yet');
        return;
    }
    var data = currentRange === 30 ? currentData.monthlyTrend : currentData.weeklyTrend;
    if (!data || !data.dates) {
        console.log('No trend data available');
        return;
    }
    document.getElementById('rangeLabel').textContent = currentRange;
    trendChart.setOption({
        xAxis: {data: data.dates},
        series: [{data: data.orders}, {data: data.money}]
    });
}

function updatePie(d) {
    if (!d.paytype || !d.order_today) return;
    var list = [];
    var colors = ['#409EFF', '#67C23A', '#E6A23C', '#F56C6C', '#9b59b6', '#17a2b8', '#fd7e14', '#20c997'];
    var todayPaytype = d.order_today.paytype || {};
    for (var k in d.paytype) {
        var v = todayPaytype[k] || 0;
        if (v > 0) {
            list.push({name: d.paytype[k], value: v, itemStyle: {color: colors[list.length % colors.length]}});
        }
    }
    pieChart.setOption({
        series: [{data: list}]
    });
}

function updateMerchantRank(d) {
    if (!d.topMerchants || d.topMerchants.length <= 0) {
        document.getElementById('merchantRank').innerHTML = '<li class="rank-item"><div class="rank-name text-muted">' + _l('common.no_data') + '</div></li>';
        return;
    }
    var html = '';
    for (var i = 0; i < d.topMerchants.length; i++) {
        var m = d.topMerchants[i];
        var cls = i === 0 ? 'top1' : i === 1 ? 'top2' : i === 2 ? 'top3' : '';
        html += '<li class="rank-item">';
        html += '<div class="rank-num ' + cls + '">' + (i + 1) + '</div>';
        html += '<div class="rank-info"><div class="rank-name">' + m.username + '</div><div class="rank-sub">' + m.order_count + '笔 · 均价¥' + formatNum(m.avg_money) + '</div></div>';
        html += '<div class="rank-val">¥' + formatNum(m.total_money) + '</div></li>';
    }
    document.getElementById('merchantRank').innerHTML = html;
}

function updatePaytypeTable(d) {
    var thead = document.getElementById('paytypeHead');
    var tbody = document.getElementById('paytypeBody');
    thead.innerHTML = '<th>' + _l('report.date') + '</th>';
    tbody.innerHTML = '';
    if (!d.paytype) {
        tbody.innerHTML = '<tr><td colspan="100" class="text-center text-muted" style="padding:40px;">' + _l('common.no_data') + '</td></tr>';
        return;
    }
    var keys = [];
    for (var k in d.paytype) {
        keys.push(k);
        thead.innerHTML += '<th>' + d.paytype[k] + '</th>';
    }
    thead.innerHTML += '<th class="num">' + _l('admin_dashboard.total') + '</th>';
    if (d.order_today) {
        var row = '<tr class="today-row"><td><strong>' + _l('admin_dashboard.today') + '</strong></td>';
        var tot = 0;
        var todayPaytype = d.order_today.paytype || {};
        for (var i = 0; i < keys.length; i++) {
            var k = keys[i];
            var v = todayPaytype[k] || 0;
            row += '<td>' + v + '</td>';
            tot += parseFloat(v) || 0;
        }
        row += '<td class="num">¥' + formatNum(d.order_today.all || tot) + '</td></tr>';
        tbody.innerHTML += row;
    }
    if (d.order) {
        for (var date in d.order) {
            var o = d.order[date];
            if (!o) continue;
            var row = '<tr><td>' + date + '</td>';
            var tot = 0;
            var orderPaytype = o.paytype || {};
            for (var i = 0; i < keys.length; i++) {
                var k = keys[i];
                var v = orderPaytype[k] || 0;
                row += '<td>' + v + '</td>';
                tot += parseFloat(v) || 0;
            }
            row += '<td class="num">¥' + formatNum(o.all || tot) + '</td></tr>';
            tbody.innerHTML += row;
        }
    }
    if (tbody.innerHTML === '') {
        tbody.innerHTML = '<tr><td colspan="' + (keys.length + 2) + '" class="text-center text-muted" style="padding:40px;">' + _l('admin_dashboard.no_historical_data') + '</td></tr>';
    }
}

function refreshData() {
    loadData();
}

window.addEventListener('resize', function() {
    if (trendChart) trendChart.resize();
    if (pieChart) pieChart.resize();
});

document.addEventListener('DOMContentLoaded', function() {
    initCharts();
    loadData();
    loadRemoteNotice();
    setInterval(loadData, 120000);

    var timeBtns = document.querySelectorAll('.time-btn');
    for (var i = 0; i < timeBtns.length; i++) {
        (function(btn) {
            btn.onclick = function() {
                for (var j = 0; j < timeBtns.length; j++) {
                    timeBtns[j].classList.remove('active');
                }
                btn.classList.add('active');
                currentRange = parseInt(btn.getAttribute('data-range'));
                document.getElementById('rangeLabel').textContent = currentRange;
                updateTrend();
            };
        })(timeBtns[i]);
    }

    document.getElementById('refreshBtn').onclick = refreshData;
    document.getElementById('refreshBtn2').onclick = refreshData;

    var btns = document.querySelectorAll('.time-btn');
    for (var i = 0; i < btns.length; i++) {
        var b = btns[i];
        b.style.cssText = 'padding:6px 16px;border:none;border-radius:6px;cursor:pointer;font-size:13px;color:var(--text-secondary);background:transparent;transition:all 0.2s;';
        b.onmouseover = function() {
            if (!this.classList.contains('active')) this.style.color = 'var(--primary-color)';
        };
        b.onmouseout = function() {
            if (!this.classList.contains('active')) this.style.color = 'var(--text-secondary)';
        };
    }
});
</script>
<style>.time-btn.active{color:#fff!important;background:var(--primary-color)!important;}</style>
</body>
</html>