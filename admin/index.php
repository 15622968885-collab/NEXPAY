<?php
include("../includes/common.php");

if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

\lib\SecureCore::refreshLicense($DB);

$isPro = \lib\ProCheck::forceVerify();

$version_info = [
    'version_type' => $isPro ? 'pro' : 'free', 
    'is_pro' => $isPro, 
    'expire_time' => 0, 
    'expire_date' => '', 
    'packages' => [], 
    'app_name' => '',
    'fetched' => true
];

$menu_config = [
    'home' => [
        'title' => _elang('menu.platform_home'),
        'icon' => 'home',
        'items' => [
            ['title' => _elang('menu.console'), 'url' => './view.php'],
            ['title' => _elang('menu.business_report'), 'url' => './report.php'],
            ['title' => _elang('menu.data_screen'), 'url' => './bigdata.php']
        ]
    ],
    'order' => [
        'title' => _elang('menu.payment_order'),
        'icon' => 'order',
        'items' => [
            ['title' => _elang('menu.order_management'), 'url' => './order.php'],
            ['title' => _elang('menu.export_order'), 'url' => './export.php'],
            ['title' => _elang('menu.payer_stats'), 'url' => './buyerstat.php'],
            ['title' => _elang('menu.blacklist_management'), 'url' => './blacklist.php'],
            ['title' => _elang('menu.split_rule'), 'url' => './ps_receiver.php', 'pro' => true],
            ['title' => _elang('menu.split_record'), 'url' => './ps_order.php', 'pro' => true]
        ]
    ],
    'payment' => [
        'title' => _elang('menu.payment_management'),
        'icon' => 'payment',
        'items' => [
            ['title' => _elang('menu.settlement_management'), 'url' => './slist.php'],
            ['title' => _elang('menu.batch_settle'), 'url' => './settle.php', 'pro' => true],
            ['title' => _elang('menu.payment_record'), 'url' => './transfer.php'],
            ['title' => _elang('menu.add_payment'), 'url' => './transfer_add.php'],
            ['title' => _elang('menu.create_redpack'), 'url' => './transfer_red.php', 'pro' => true],
            ['title' => _elang('menu.export_payment'), 'url' => './transfer_export.php']
        ]
    ],
    'merchant' => [
        'title' => _elang('menu.merchant_management'),
        'icon' => 'merchant',
        'items' => [
            ['title' => _elang('menu.user_list'), 'url' => './ulist.php'],
            ['title' => _elang('menu.user_group_settings'), 'url' => './glist.php'],
            ['title' => _elang('menu.user_group_purchase'), 'url' => './group.php', 'pro' => true],
            ['title' => _elang('menu.fund_detail'), 'url' => './record.php'],
            ['title' => _elang('menu.payment_stats'), 'url' => './ustat.php']
        ]
    ],
    'payapi' => [
        'title' => _elang('menu.payment_interface'),
        'icon' => 'payapi',
        'items' => [
            ['title' => _elang('menu.payment_channel'), 'url' => './pay_channel.php'],
            ['title' => '自有接口配置', 'url' => './payapi_config.php'],
            ['title' => '手续费规则', 'url' => './fee_config.php'],
            ['title' => '接口调用日志', 'url' => './payapi_log.php'],
            ['title' => _elang('menu.payment_method'), 'url' => './pay_type.php'],
            ['title' => _elang('menu.payment_plugin'), 'url' => './pay_plugin.php'],
            ['title' => _elang('menu.channel_polling'), 'url' => './pay_roll.php', 'pro' => true],
            ['title' => _elang('menu.wechat_mp_mini'), 'url' => './pay_weixin.php'],
            ['title' => _elang('menu.wework_kf_config'), 'url' => './pay_wework.php']
        ]
    ],
    'setting' => [
        'title' => _elang('menu.system_settings'),
        'icon' => 'setting',
        'items' => [
            ['title' => _elang('menu.site_config'), 'url' => './set_site.php'],
            ['title' => _elang('menu.payment_config'), 'url' => './set_pay.php'],
            ['title' => _elang('menu.risk_config'), 'url' => './set_risk.php', 'pro' => true],
            ['title' => _elang('menu.settle_config'), 'url' => './set_settle.php'],
            ['title' => _elang('menu.transfer_config'), 'url' => './set_transfer.php'],
            ['title' => _elang('menu.oauth_config'), 'url' => './set_oauth.php'],
            ['title' => _elang('menu.notice_config'), 'url' => './set_notice.php'],
            ['title' => _elang('menu.cert_config'), 'url' => './set_certificate.php'],
            ['title' => _elang('menu.announcement_config'), 'url' => './gonggao.php'],
            ['title' => _elang('menu.mail_sms_config'), 'url' => './set_mail.php'],
            ['title' => _elang('menu.logo_upload'), 'url' => './set_upimg.php'],
            ['title' => _elang('menu.cron_config'), 'url' => './set_cron.php', 'pro' => true],
            ['title' => _elang('menu.login_path_config'), 'url' => './set_adminpath.php', 'pro' => true],
            ['title' => _elang('menu.token_management'), 'url' => './security_token_manage.php'],
            ['title' => _elang('menu.watermark_management'), 'url' => './watermark.php'],
            ['title' => 'AI助手配置', 'url' => './set_ai.php']
        ]
    ],
    'template' => [
        'title' => _elang('menu.template_settings'),
        'icon' => 'template',
        'items' => [
            ['title' => _elang('menu.home_template_config'), 'url' => './set_hometemplate.php'],
            ['title' => _elang('menu.login_template_config'), 'url' => './set_logintemplate.php']
        ]
    ],
    'other' => [
        'title' => _elang('menu.other_features'),
        'icon' => 'other',
        'items' => [
            ['title' => _elang('menu.risk_record'), 'url' => './risk.php'],
            ['title' => _elang('menu.login_log'), 'url' => './log.php'],
            ['title' => _elang('menu.data_clean'), 'url' => './clean.php', 'pro' => true],
            ['title' => _elang('menu.get_user_token'), 'url' => './gettoken.php'],
            ['title' => '缓存配置', 'url' => './set_cache.php'],
            ['title' => '数据库备份', 'url' => './data_backup.php'],
            ['title' => '系统安全卫士', 'url' => './security_guard.php']
        ]
    ],
    'service' => [
        'title' => _elang('menu.customer_service'),
        'icon' => 'service',
        'items' => [
            ['title' => _elang('menu.cs_workbench'), 'url' => './chat_work.php'],
            ['title' => _elang('menu.cs_chat_config'), 'url' => './chat_set.php'],
            ['title' => _elang('menu.cs_keyword'), 'url' => './chat_keyword.php']
        ]
    ],
    'plugin' => [
        'title' => _elang('menu.app_store'),
        'icon' => 'plugin',
        'items' => [
            ['title' => _elang('menu.plugin_management'), 'url' => './plugin_local.php', 'pro' => true],
            ['title' => _elang('menu.plugin_market'), 'url' => './plugin_shop.php', 'pro' => true],
            ['title' => _elang('menu.template_center'), 'url' => './template_shop.php', 'pro' => true],
            ['title' => _elang('menu.my_purchase'), 'url' => './my_items.php', 'pro' => true]
        ]
    ],
    'update' => [
        'title' => _elang('menu.online_update'),
        'icon' => 'update',
        'url' => './update.php'
    ]
];

if($conf['pay_domain_forbid']==1 || $conf['pay_domain_open']==1){
    $menu_config['merchant']['items'][] = ['title' => _elang('menu.auth_domain'), 'url' => './domain.php'];
}
if($conf['reg_open']==2){
    $menu_config['merchant']['items'][] = ['title' => _elang('menu.invite_code_management'), 'url' => './invitecode.php'];
}
if(class_exists('\\lib\\AlipaySATF\\AlipaySATF')){
    $menu_config['payment']['items'][] = ['title' => _elang('menu.satf_transfer'), 'url' => './satf_transfer.php', 'pro' => true];
}
if(file_exists(SYSTEM_ROOT.'lib/Applyments/CommUtil.php')){
    $menu_config['payapi']['items'][] = ['title' => _elang('menu.entry_channel_management'), 'url' => './applyments_channel.php', 'pro' => true];
    $menu_config['payapi']['items'][] = ['title' => _elang('menu.entry_merchant_management'), 'url' => './applyments_merchant.php', 'pro' => true];
}
if(class_exists('\\lib\\Complain\\CommUtil')){
    $menu_config['other']['items'][] = ['title' => _elang('menu.payment_complaint'), 'url' => './complain.php', 'pro' => true];
}
if(class_exists('\\lib\\WxMchRisk')){
    $menu_config['other']['items'][] = ['title' => _elang('menu.merchant_violation'), 'url' => './mchrisk.php', 'pro' => true];
}

$is_pro = $version_info['is_pro'];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link href="../assets/img/favicon.ico" rel="icon">
    <title><?php echo $conf['title']?> - <?php echo _elang('admin_center.payment_management_center'); ?></title>
    <meta name="keywords" content="<?=$conf['keywords']?>"/>
    <meta name="description" content="<?=$conf['description']?>"/>
    <link rel="stylesheet" href="./assets/css/admin-element.css?v=1.3">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css"></noscript>
    <?php echo \lib\Authorization::getJsCheckScript(); ?>
    <script>
    var LANG_DATA = <?php 
        $jsonLang = json_encode($LANG_DATA, JSON_UNESCAPED_SLASHES);
        echo $jsonLang !== false ? $jsonLang : '{}';
    ?>;
    var CURRENT_LANG = '<?php echo htmlspecialchars($CURRENT_LANG, ENT_QUOTES, 'UTF-8'); ?>';
    function _l(key, args) {
        var keys = key.split('.');
        var value = LANG_DATA;
        for (var i = 0; i < keys.length; i++) {
            if (value && value.hasOwnProperty(keys[i])) {
                value = value[keys[i]];
            } else {
                return key;
            }
        }
        if (args !== undefined && args !== null) {
            if (!Array.isArray(args)) args = [args];
            return value.replace(/%s/g, function() { return args.length ? args.shift() : '%s'; });
        }
        return value;
    }
    </script>
    <style>
.page-loading{position:fixed;top:0;left:0;right:0;bottom:0;background:#fff;display:flex;align-items:center;justify-content:center;z-index:99999;}
.infinity-loader{position:relative;width:280px;height:220px;display:flex;flex-direction:column;align-items:center;justify-content:center;}
.infinity-bg,.infinity-glow{position:absolute;width:180px;height:90px;top:30px;left:50%;transform:translateX(-50%);}
.infinity-svg{width:100%;height:100%;}
.infinity-track{stroke:#e6f0ff;stroke-width:3;}
.infinity-path{stroke:url(#infinityGradient);stroke-width:3;stroke-linecap:round;stroke-dasharray:300;stroke-dashoffset:300;animation:infinityDraw 4s ease-in-out infinite;}
@keyframes infinityDraw{0%{stroke-dashoffset:600;}50%{stroke-dashoffset:0;}100%{stroke-dashoffset:-600;}}
.infinity-particles{position:absolute;width:180px;height:90px;top:30px;left:50%;transform:translateX(-50%);pointer-events:none;}
.particle{position:absolute;width:5px;height:5px;border-radius:50%;background:#409eff;animation:particleMove 5s linear infinite;}
.p1{animation-delay:0s;}.p2{animation-delay:0.8s;}.p3{animation-delay:1.6s;}.p4{animation-delay:2.4s;}.p5{animation-delay:3.2s;}.p6{animation-delay:4s;}
@keyframes particleMove{0%{left:50px;top:45px;opacity:0;transform:scale(0);}12.5%{left:30px;top:28px;opacity:1;transform:scale(1);}25%{left:50px;top:20px;opacity:1;transform:scale(1);}37.5%{left:75px;top:32px;opacity:1;transform:scale(1);}50%{left:90px;top:45px;opacity:1;transform:scale(1);}62.5%{left:110px;top:58px;opacity:1;transform:scale(1);}75%{left:140px;top:45px;opacity:1;transform:scale(1);}87.5%{left:125px;top:32px;opacity:1;transform:scale(1);}100%{left:90px;top:45px;opacity:0;transform:scale(0);}}
.loader-text{margin-top:110px;text-align:center;position:relative;z-index:1;}
.text-main{display:block;font-size:26px;font-weight:600;color:#303133;letter-spacing:4px;}
.text-sub{display:block;font-size:11px;color:#909399;letter-spacing:3px;margin-top:6px;font-weight:400;text-transform:uppercase;}
.infinity-loader::before{content:'';position:absolute;width:240px;height:120px;top:15px;left:50%;transform:translateX(-50%);background:radial-gradient(ellipse at center,rgba(64,158,255,0.08) 0%,transparent 70%);animation:bgPulse 4s ease-in-out infinite;}
@keyframes bgPulse{0%,100%{opacity:0.6;transform:translateX(-50%) scale(1);}50%{opacity:1;transform:translateX(-50%) scale(1.05);}}
.loading-dots{display:flex;justify-content:center;gap:6px;margin-top:16px;}
.loading-dots span{width:6px;height:6px;border-radius:50%;background:#409eff;animation:dotBounce 1.4s ease-in-out infinite;}
.loading-dots span:nth-child(1){animation-delay:0s;}
.loading-dots span:nth-child(2){animation-delay:0.2s;}
.loading-dots span:nth-child(3){animation-delay:0.4s;}
@keyframes dotBounce{0%,80%,100%{transform:scale(0.6);opacity:0.5;}40%{transform:scale(1);opacity:1;}}
.global-search{position:relative;}
.global-search-input{width:240px;height:36px;padding:0 36px 0 14px;border:1px solid var(--border-color);border-radius:18px;font-size:13px;color:var(--text-primary);background:var(--fill-blank);transition:all 0.3s;}
.global-search-input:focus{outline:none;border-color:var(--primary-color);width:300px;background:var(--white);box-shadow:0 0 0 2px rgba(64,158,255,0.2);}
.global-search-input::placeholder{color:var(--text-placeholder);}
.global-search-icon{position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--text-secondary);font-size:16px;pointer-events:none;}
.search-dropdown{position:absolute;top:calc(100% + 8px);left:0;width:400px;max-height:400px;background:var(--white);border-radius:8px;box-shadow:0 6px 30px rgba(0,0,0,0.15);z-index:1000;display:none;overflow:hidden;}
.search-dropdown.show{display:block;animation:dropdownIn 0.2s ease;}
@keyframes dropdownIn{from{opacity:0;transform:translateY(-10px);}to{opacity:1;transform:translateY(0);}}
.search-result-header{padding:12px 16px;background:var(--fill-light);border-bottom:1px solid var(--border-lighter);font-size:13px;color:var(--text-secondary);}
.search-result-header span{color:var(--primary-color);font-weight:500;}
.search-result-list{max-height:340px;overflow-y:auto;}
.search-result-item{display:flex;align-items:center;padding:12px 16px;cursor:pointer;transition:all 0.2s;border-bottom:1px solid var(--border-lighter);}
.search-result-item:hover{background:rgba(64,158,255,0.08);}
.search-result-item:last-child{border-bottom:none;}
.search-result-icon{width:36px;height:36px;background:linear-gradient(135deg,#409EFF 0%,#66b1ff 100%);border-radius:8px;display:flex;align-items:center;justify-content:center;margin-right:12px;flex-shrink:0;}
.search-result-icon i{color:var(--white);font-size:18px;}
.search-result-content{flex:1;min-width:0;}
.search-result-title{font-size:14px;color:var(--text-primary);font-weight:500;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.search-result-title em{color:var(--primary-color);font-style:normal;font-weight:600;}
.search-result-path{font-size:12px;color:var(--text-secondary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.search-no-result{padding:40px 20px;text-align:center;color:var(--text-secondary);}
.search-no-result i{font-size:48px;color:var(--border-light);margin-bottom:12px;display:block;}
.search-hot-keys{padding:16px;background:var(--fill-light);border-top:1px solid var(--border-lighter);}
.search-hot-keys-title{font-size:13px;color:var(--text-secondary);margin-bottom:10px;}
.search-hot-key{display:inline-block;padding:6px 12px;background:var(--white);border:1px solid var(--border-lighter);border-radius:4px;font-size:13px;color:var(--text-regular);margin-right:8px;margin-bottom:8px;cursor:pointer;transition:all 0.2s;}
.search-hot-key:hover{border-color:var(--primary-color);color:var(--primary-color);}
.user-dropdown-menu{position:absolute;top:100%;right:0;margin-top:8px;min-width:160px;background:var(--white);border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.12);z-index:1000;display:none;overflow:hidden;}
.user-dropdown-menu.show{display:block;animation:dropdownIn 0.2s ease;}
.dropdown-menu-item{display:flex;align-items:center;gap:10px;padding:12px 16px;font-size:14px;color:var(--text-regular);cursor:pointer;transition:all 0.2s;}
.dropdown-menu-item:hover{background:var(--fill-blank);color:var(--primary-color);}
.dropdown-menu-item i{font-size:16px;}
.dropdown-menu-divider{height:1px;background:var(--border-lighter);margin:4px 0;}
.notification-panel{position:absolute;top:100%;right:0;margin-top:8px;width:400px;background:var(--white);border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.12);z-index:1000;display:none;overflow:hidden;}
.notification-panel.show{display:block;animation:dropdownIn 0.2s ease;}
.notification-header{display:flex;align-items:center;justify-content:space-between;padding:16px;border-bottom:1px solid var(--border-lighter);}
.notification-header h4{font-size:15px;font-weight:500;color:var(--text-primary);}
.notification-header a{font-size:13px;color:var(--primary-color);cursor:pointer;}
.notification-list{max-height:400px;overflow-y:auto;}
.notification-item{display:flex;gap:12px;padding:16px;border-bottom:1px solid var(--border-lighter);transition:all 0.2s;align-items:flex-start;position:relative;}
.notification-item:hover{background:var(--fill-blank);}
.notification-item:last-child{border-bottom:none;}
.notification-item.removing{animation:slideOut 0.3s ease forwards;}
@keyframes slideOut{to{opacity:0;transform:translateX(100%);height:0;padding:0;margin:0;overflow:hidden;}}
.notification-icon{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.notification-icon i{font-size:18px;color:var(--white);}
.notification-icon.info{background:linear-gradient(135deg,#409EFF,#66b1ff);}
.notification-icon.success{background:linear-gradient(135deg,#67C23A,#85ce61);}
.notification-icon.warning{background:linear-gradient(135deg,#E6A23C,#ebb563);}
.notification-icon.danger{background:linear-gradient(135deg,#F56C6C,#f78989);}
.notification-content{flex:1;min-width:0;}
.notification-title{font-size:14px;color:var(--text-primary);margin-bottom:4px;font-weight:500;}
.notification-desc{font-size:13px;color:var(--text-secondary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.notification-time{font-size:12px;color:var(--text-placeholder);margin-top:4px;}
.notification-footer{display:flex;align-items:center;gap:8px;margin-top:8px;}
.notification-action{padding:6px 12px;font-size:12px;color:var(--primary-color);background:rgba(64,158,255,0.1);border-radius:4px;cursor:pointer;transition:all 0.2s;white-space:nowrap;}
.notification-action:hover{background:var(--primary-color);color:var(--white);}
.notification-delete{position:absolute;top:12px;right:12px;width:24px;height:24px;display:flex;align-items:center;justify-content:center;color:var(--text-placeholder);cursor:pointer;border-radius:4px;transition:all 0.2s;opacity:0;}
.notification-item:hover .notification-delete{opacity:1;}
.notification-delete:hover{background:rgba(245,108,108,0.1);color:var(--danger-color);}
.notification-empty{padding:40px;text-align:center;color:var(--text-secondary);}
.notification-empty i{font-size:40px;color:var(--border-light);margin-bottom:12px;display:block;}
.version-badge{display:flex;align-items:center;gap:4px;height:28px;padding:0 12px;border-radius:14px;font-size:12px;cursor:pointer;transition:all 0.3s;font-weight:500;}
.version-badge.free{background:linear-gradient(90deg,#6b7280 0%,#9ca3af 50%,#6b7280 100%);color:#fff;}
.version-badge.pro{background:linear-gradient(90deg,#b8860b 0%,#ffd700 50%,#b8860b 100%);color:#fff;}
.version-badge:hover{transform:scale(1.05);box-shadow:0 2px 8px rgba(0,0,0,0.15);}
.notification-badge{display:none;min-width:18px;height:18px;background:linear-gradient(135deg,#F56C6C 0%,#f78989 100%);color:#fff;font-size:11px;font-weight:600;border-radius:9px;position:absolute;top:-4px;right:-4px;align-items:center;justify-content:center;padding:0 5px;border:2px solid var(--white);box-shadow:0 2px 8px rgba(245,108,108,0.4);animation:badgePulse 2s infinite;z-index:10;}
.notification-badge.show{display:flex;}
.notification-badge:empty{display:none;}
@keyframes badgePulse{0%,100%{transform:scale(1)}50%{transform:scale(1.05)}}
@keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
.lang-switch{position:relative;display:flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;cursor:pointer;transition:all 0.2s;color:var(--text-secondary);background:transparent;}
.lang-switch:hover{background:var(--fill-blank);color:var(--primary-color);}
.lang-switch i{font-size:18px;}
.lang-dropdown{position:absolute;top:100%;right:0;margin-top:8px;min-width:140px;background:var(--white);border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.12);z-index:1000;display:none;overflow:hidden;}
.lang-dropdown.show{display:block;animation:dropdownIn 0.2s ease;}
.lang-dropdown-header{padding:10px 14px;font-size:12px;color:var(--text-secondary);border-bottom:1px solid var(--border-lighter);font-weight:500;}
.lang-option{display:flex;align-items:center;gap:10px;padding:10px 14px;cursor:pointer;transition:all 0.2s;}
.lang-option:hover{background:var(--fill-light);}
.lang-option.active{background:rgba(49,130,206,0.1);color:var(--primary-color);}
.lang-flag{font-size:16px;}
.lang-name{font-size:13px;color:var(--text-regular);}
.lang-option.active .lang-name{color:var(--primary-color);font-weight:500;}

.balance-display{display:inline-flex;align-items:center;gap:4px;padding:4px 10px;background:linear-gradient(135deg,rgba(103,194,58,0.08) 0%,rgba(103,194,58,0.04) 100%);border:1px solid rgba(103,194,58,0.15);border-radius:12px;font-size:11px;color:#67C23A;font-weight:500;transition:all 0.2s;}
.balance-display:hover{background:linear-gradient(135deg,rgba(103,194,58,0.12) 0%,rgba(103,194,58,0.08) 100%);border-color:rgba(103,194,58,0.25);}
.balance-display i{font-size:13px;color:#67C23A;}
.balance-display span{color:#67C23A;}

.notification-panel{position:absolute;top:100%;right:0;margin-top:8px;width:400px;background:#ffffff;border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.12);z-index:10000;display:none;overflow:hidden;border:1px solid #e4e7ed;}
.notification-panel.show{display:block;animation:dropdownIn 0.2s ease;}

.lang-dropdown{position:absolute;top:100%;right:0;margin-top:8px;min-width:140px;background:#ffffff;border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.12);z-index:10000;display:none;overflow:hidden;border:1px solid #e4e7ed;}
.lang-dropdown.show{display:block;animation:dropdownIn 0.2s ease;}
.lang-dropdown-header{padding:10px 14px;font-size:12px;color:#909399;border-bottom:1px solid #e4e7ed;font-weight:500;background:#f5f7fa;}
.lang-option{display:flex;align-items:center;gap:10px;padding:10px 14px;cursor:pointer;transition:all 0.2s;background:#ffffff;color:#606266;}
.lang-option:hover{background:#f5f7fa;color:#409EFF;}
.lang-option.active{background:rgba(64,158,255,0.08);color:#409EFF;}

.user-dropdown-menu{position:absolute;top:100%;right:0;margin-top:8px;min-width:160px;background:#ffffff;border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.12);z-index:10000;display:none;overflow:hidden;border:1px solid #e4e7ed;}

/* 标签页系统样式 */
.tab-bar{display:flex;align-items:flex-end;height:44px;background:var(--fill-blank);padding:0 12px;gap:4px;overflow-x:auto;flex-shrink:0;scroll-behavior:smooth;-webkit-overflow-scrolling:touch;}
.tab-bar::-webkit-scrollbar{height:4px;}
.tab-bar::-webkit-scrollbar-thumb{background:var(--border-light);border-radius:2px;}
.tab-bar::-webkit-scrollbar-track{background:transparent;}
.tab-bar-wrapper{display:flex;align-items:flex-end;flex:1;overflow:hidden;position:relative;}
.tab-bar-scroll{display:flex;align-items:flex-end;gap:4px;overflow-x:auto;scroll-behavior:smooth;-webkit-overflow-scrolling:touch;flex:1;padding:6px 0 0 0;}
.tab-bar-scroll::-webkit-scrollbar{height:0;}
.tab-scroll-btn{display:none;align-items:center;justify-content:center;width:28px;height:28px;border-radius:6px;background:var(--fill-blank);color:var(--text-secondary);cursor:pointer;flex-shrink:0;transition:all 0.2s;margin-bottom:4px;}
.tab-scroll-btn:hover{background:var(--fill-light);color:var(--primary-color);}
.tab-scroll-btn.show{display:flex;}
.tab-item{display:flex;align-items:center;gap:8px;height:34px;padding:0 16px;background:var(--white);border-radius:8px 8px 0 0;font-size:13px;color:var(--text-regular);cursor:pointer;transition:all 0.2s ease;white-space:nowrap;flex-shrink:0;position:relative;user-select:none;border:1px solid var(--border-lighter);border-bottom:none;margin-bottom:-1px;z-index:1;}
.tab-item:hover{background:#f8fafc;color:var(--text-primary);}
.tab-item.active{background:var(--white);color:var(--primary-color);box-shadow:0 -2px 8px rgba(64,158,255,0.1);z-index:2;border-color:var(--primary-light);border-bottom:1px solid var(--white);}
.tab-item.active:hover{color:var(--primary-color);}
.tab-item-icon{font-size:14px;opacity:0.8;}
.tab-item.active .tab-item-icon{opacity:1;}
.tab-item-title{max-width:120px;overflow:hidden;text-overflow:ellipsis;}
.tab-item-close{display:flex;align-items:center;justify-content:center;width:18px;height:18px;border-radius:4px;font-size:14px;opacity:0.5;transition:all 0.2s;margin-left:4px;}
.tab-item-close:hover{opacity:1;background:rgba(0,0,0,0.06);transform:scale(1.1);}
.tab-item.active .tab-item-close:hover{background:rgba(64,158,255,0.15);color:#F56C6C;}
.tab-actions{display:flex;align-items:center;gap:4px;margin-left:auto;padding-left:12px;flex-shrink:0;}
.tab-action-btn{display:flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:6px;background:transparent;border:none;color:var(--text-secondary);cursor:pointer;transition:all 0.2s;}
.tab-action-btn:hover{background:var(--fill-blank);color:var(--primary-color);}
.tab-action-btn i{font-size:16px;}
.tab-context-menu{position:fixed;background:var(--white);border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.15);z-index:10001;min-width:140px;padding:6px 0;display:none;border:1px solid var(--border-lighter);}
.tab-context-menu.show{display:block;animation:dropdownIn 0.2s ease;}
.tab-context-item{display:flex;align-items:center;gap:10px;padding:10px 16px;font-size:13px;color:var(--text-regular);cursor:pointer;transition:all 0.2s;}
.tab-context-item:hover{background:var(--fill-blank);color:var(--primary-color);}
.tab-context-item i{font-size:15px;}
.tab-context-divider{height:1px;background:var(--border-lighter);margin:4px 0;}
.tab-more-menu{position:fixed;min-width:150px;background:var(--white);border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.15);z-index:10001;padding:6px 0;display:none;border:1px solid var(--border-lighter);}
.tab-more-menu.show{display:block;animation:dropdownIn 0.2s ease;}
.tab-more-item{display:flex;align-items:center;gap:10px;padding:10px 16px;font-size:13px;color:var(--text-regular);cursor:pointer;transition:all 0.2s;}
.tab-more-item:hover{background:var(--fill-blank);color:var(--primary-color);}
.tab-more-item i{font-size:15px;}
.tab-more-divider{height:1px;background:var(--border-lighter);margin:4px 0;}
.main-content{position:relative;flex:1;overflow:hidden;background:var(--white);border-top:1px solid var(--border-lighter);}
.iframe-container{position:absolute;top:0;left:0;right:0;bottom:0;visibility:hidden;opacity:0;transition:opacity 0.15s ease;}
.iframe-container.active{visibility:visible;opacity:1;}
.iframe-container iframe{width:100%;height:100%;border:none;background:var(--fill-blank);}
.tab-item.adding{animation:tabAdd 0.3s ease;}
@keyframes tabAdd{from{transform:scale(0.8);opacity:0;}to{transform:scale(1);opacity:1;}}
.tab-item.closing{animation:tabClose 0.2s ease forwards;}
@keyframes tabClose{to{transform:scale(0.8);opacity:0;width:0;padding:0;margin:0;overflow:hidden;}}
@media(max-width:992px){
.header-left .breadcrumb{display:none;}
.header-actions{gap:4px;}
.global-search{display:none;}
.version-badge{display:none;}
.balance-display{display:none;}
.user-name{display:none;}
}
@media(max-width:768px){
.tab-bar{height:40px;padding:0 8px;}
.tab-bar-scroll{padding:4px 0 0 0;gap:2px;}
.tab-item{height:30px;padding:0 12px;font-size:12px;gap:4px;border-radius:6px 6px 0 0;}
.tab-item-title{max-width:60px;}
.tab-item-icon{font-size:12px;}
.tab-item-close{width:16px;height:16px;font-size:12px;}
.tab-actions{padding-left:8px;gap:2px;}
.tab-action-btn{width:26px;height:26px;}
.tab-action-btn i{font-size:14px;}
.main-header{padding:0 10px;}
.header-right{gap:6px;}
.action-btn{width:32px;height:32px;}
.notification-btn{width:32px;height:32px;}
.user-dropdown{padding:4px;}
.user-avatar{width:28px;height:28px;}
.user-dropdown>i{display:none;}
}
    </style>
</head>
<body>
<div class="page-loading" id="pageLoading">
    <svg style="position:absolute;width:0;height:0;">
        <defs>
            <linearGradient id="infinityGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" style="stop-color:#409eff"/>
                <stop offset="50%" style="stop-color:#66b1ff"/>
                <stop offset="100%" style="stop-color:#409eff"/>
            </linearGradient>
        </defs>
    </svg>
    <div class="infinity-loader">
        <div class="infinity-bg">
            <svg viewBox="0 0 200 100" class="infinity-svg">
                <path class="infinity-track" d="M50,50 C50,20 80,20 100,50 C120,80 150,80 150,50 C150,20 120,20 100,50 C80,80 50,80 50,50" fill="none" stroke-width="4"/>
            </svg>
        </div>
        <div class="infinity-glow">
            <svg viewBox="0 0 200 100" class="infinity-svg">
                <path class="infinity-path" d="M50,50 C50,20 80,20 100,50 C120,80 150,80 150,50 C150,20 120,20 100,50 C80,80 50,80 50,50" fill="none" stroke-width="4"/>
            </svg>
        </div>
        <div class="infinity-particles">
            <span class="particle p1"></span>
            <span class="particle p2"></span>
            <span class="particle p3"></span>
            <span class="particle p4"></span>
            <span class="particle p5"></span>
            <span class="particle p6"></span>
        </div>
        <div class="loader-text">
            <span class="text-main">ulimitx</span>
            <span class="text-sub">Loading...</span>
        </div>
        <div class="loading-dots">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>

<div class="admin-container">
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>
    <div class="main-sidebar" id="mainSidebar">
        <div class="sidebar-logo">
            <img src="../assets/img/favicon.ico" alt="Logo">
        </div>
        <nav class="sidebar-nav">
            <?php 
            $iconMap = [
                'home' => 'ri-home-4-line',
                'order' => 'ri-file-list-3-line',
                'payment' => 'ri-money-dollar-circle-line',
                'merchant' => 'ri-user-3-line',
                'payapi' => 'ri-bank-card-line',
                'setting' => 'ri-settings-3-line',
                'template' => 'ri-layout-line',
                'other' => 'ri-more-line',
                'service' => 'ri-customer-service-2-line',
                'plugin' => 'ri-app-store-line',
                'update' => 'ri-upload-cloud-line'
            ];
            $first = true;
            foreach($menu_config as $key => $menu): 
                $iconClass = $iconMap[$key] ?? 'ri-menu-line';
            ?>
            <div class="nav-item <?php echo $first ? 'active' : ''; ?>" data-menu="<?php echo $key; ?>" <?php echo isset($menu['url']) ? 'data-url="'.$menu['url'].'"' : ''; ?>>
                <i class="<?php echo $iconClass; ?>"></i>
            </div>
            <?php 
                $first = false;
            endforeach; 
            ?>
        </nav>
    </div>

    <div class="sub-sidebar" id="subSidebar">
        <div class="sub-sidebar-header">
            <span class="sub-sidebar-title" id="subSidebarTitle"><?php echo _elang('menu.platform_home'); ?></span>
        </div>
        <div class="sub-sidebar-menu" id="subSidebarMenu">
            <?php 
            $firstMenu = array_key_first($menu_config);
            $firstMenuData = $menu_config[$firstMenu];
            if(isset($firstMenuData['items'])):
                foreach($firstMenuData['items'] as $idx => $item):
            ?>
            <div class="menu-item <?php echo $idx === 0 ? 'active' : ''; ?>" data-url="<?php echo $item['url']; ?>">
                <span><?php echo $item['title']; ?></span>
                <?php if(isset($item['pro']) && $item['pro'] && !$is_pro): ?>
                <span class="pro-badge">PRO</span>
                <?php endif; ?>
            </div>
            <?php 
                endforeach;
            endif;
            ?>
        </div>
    </div>

    <div class="main-area">
        <header class="main-header">
            <div class="header-left">
                <button class="mobile-menu-btn" onclick="toggleMobileSidebar()">
                    <i class="ri-menu-line"></i>
                </button>
                <div class="breadcrumb">
                    <span class="breadcrumb-item"><?php echo _elang('header.home'); ?></span>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active" id="currentPageTitle"><?php echo _elang('menu.console'); ?></span>
                </div>
                <div class="header-actions">
                    <button class="action-btn tooltip" data-tooltip="<?php echo _elang('common.refresh'); ?>" onclick="refreshIframe()">
                        <i class="ri-refresh-line"></i>
                    </button>
                    <button class="action-btn tooltip" data-tooltip="<?php echo _elang('header.fullscreen'); ?>" onclick="toggleFullscreen()">
                        <i class="ri-fullscreen-line"></i>
                    </button>
                </div>
            </div>
            <div class="header-right">
                <div class="global-search">
                    <input type="text" class="global-search-input" placeholder="<?php echo _elang('search.placeholder'); ?>" id="globalSearchInput">
                    <i class="ri-search-line global-search-icon"></i>
                    <div class="search-dropdown" id="searchDropdown">
                        <div class="search-result-header" id="searchResultHeader"></div>
                        <div class="search-result-list" id="searchResultList"></div>
                    </div>
                </div>
                <div class="balance-display" id="balanceDisplay" onclick="showUpgradeModal()" style="cursor:pointer;">
                    <i class="ri-wallet-3-line"></i>
                    <span><?php echo _elang('header.balance_label'); ?>: ¥<span id="authBalance">--</span></span>
                </div>
                <div class="version-badge <?php echo $is_pro ? 'pro' : 'free'; ?>" onclick="showUpgradeModal()">
                    <i class="<?php echo $is_pro ? 'ri-vip-crown-fill' : 'ri-user-line'; ?>"></i>
                    <span><?php echo $is_pro ? _elang('header.pro_version') : _elang('header.free_version'); ?></span>
                </div>
                <div class="lang-switch" onclick="toggleLangMenu(event)">
                    <i class="ri-global-line"></i>
                    <div class="lang-dropdown" id="langDropdown">
                        <div class="lang-dropdown-header"><?php echo _elang('header.switch_language'); ?></div>
                        <div class="lang-option <?php echo $CURRENT_LANG == 'zh_cn' ? 'active' : ''; ?>" data-lang="zh_cn">
                            <span class="lang-flag">🇨🇳</span>
                            <span class="lang-name"><?php echo _elang('header.simplified_chinese'); ?></span>
                        </div>
                        <div class="lang-option <?php echo $CURRENT_LANG == 'zh_tw' ? 'active' : ''; ?>" data-lang="zh_tw">
                            <span class="lang-flag">🇹🇼</span>
                            <span class="lang-name"><?php echo _elang('header.traditional_chinese'); ?></span>
                        </div>
                        <div class="lang-option <?php echo $CURRENT_LANG == 'en' ? 'active' : ''; ?>" data-lang="en">
                            <span class="lang-flag">🇺🇸</span>
                            <span class="lang-name"><?php echo _elang('header.english'); ?></span>
                        </div>
                        <div class="lang-option <?php echo $CURRENT_LANG == 'ru' ? 'active' : ''; ?>" data-lang="ru">
                            <span class="lang-flag">🇷🇺</span>
                            <span class="lang-name"><?php echo _elang('header.russian'); ?></span>
                        </div>
                        <div class="lang-option <?php echo $CURRENT_LANG == 'vi' ? 'active' : ''; ?>" data-lang="vi">
                            <span class="lang-flag">🇻🇳</span>
                            <span class="lang-name"><?php echo _elang('header.vietnamese'); ?></span>
                        </div>
                        <div class="lang-option <?php echo $CURRENT_LANG == 'id' ? 'active' : ''; ?>" data-lang="id">
                            <span class="lang-flag">🇮🇩</span>
                            <span class="lang-name"><?php echo _elang('header.indonesian'); ?></span>
                        </div>
                        <div class="lang-option <?php echo $CURRENT_LANG == 'fr' ? 'active' : ''; ?>" data-lang="fr">
                            <span class="lang-flag">🇫🇷</span>
                            <span class="lang-name"><?php echo _elang('header.french'); ?></span>
                        </div>
                        <div class="lang-option <?php echo $CURRENT_LANG == 'es' ? 'active' : ''; ?>" data-lang="es">
                            <span class="lang-flag">🇪🇸</span>
                            <span class="lang-name"><?php echo _elang('header.spanish'); ?></span>
                        </div>
                    </div>
                </div>
                <div class="notification-btn" onclick="toggleNotification(event)">
                    <i class="ri-notification-3-line"></i>
                    <span class="notification-badge" id="notificationBadge"></span>
                    <div class="notification-panel" id="notificationPanel">
                        <div class="notification-header">
                            <h4><?php echo _elang('notification.title'); ?></h4>
                            <a href="javascript:;" onclick="markAllRead(event)"><?php echo _elang('notification.mark_all_read'); ?></a>
                        </div>
                        <div class="notification-list">
                            <div class="notification-empty">
                                <i class="ri-notification-off-line"></i>
                                <p><?php echo _elang('notification.no_new_notification'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="user-dropdown" onclick="toggleUserMenu(event)">
                    <img id="userAvatarImg" src="<?php echo !empty($conf['kfqq']) ? 'https://q4.qlogo.cn/headimg_dl?dst_uin='.$conf['kfqq'].'&spec=100' : '../assets/img/user.png'; ?>" class="user-avatar" onerror="this.src='../assets/img/user.png'">
                    <span class="user-name"><?php echo $user; ?></span>
                    <i class="ri-arrow-down-s-line"></i>
                    <div class="user-dropdown-menu" id="userDropdownMenu">
                        <div class="dropdown-menu-item" onclick="handleDropdownAction(event, './set_account.php', _l('menu.change_password'))">
                            <i class="ri-lock-password-line"></i>
                            <span><?php echo _elang('menu.change_password'); ?></span>
                        </div>
                        <div class="dropdown-menu-divider"></div>
                        <div class="dropdown-menu-item" onclick="handleDropdownAction(event, null, null, 'logout')">
                            <i class="ri-logout-box-r-line"></i>
                            <span><?php echo _elang('common.logout'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="tab-bar" id="tabBar">
            <button class="tab-scroll-btn" id="tabScrollLeft" onclick="TabManager.scrollLeft()"><i class="ri-arrow-left-s-line"></i></button>
            <div class="tab-bar-scroll" id="tabBarScroll"></div>
            <button class="tab-scroll-btn" id="tabScrollRight" onclick="TabManager.scrollRight()"><i class="ri-arrow-right-s-line"></i></button>
            <div class="tab-actions">
                <button class="tab-action-btn" onclick="TabManager.closeCurrent()" title="关闭当前标签"><i class="ri-close-line"></i></button>
                <button class="tab-action-btn" onclick="TabManager.closeOthers()" title="关闭其他标签"><i class="ri-subtract-line"></i></button>
                <button class="tab-action-btn" onclick="TabManager.refreshCurrent()" title="刷新当前标签"><i class="ri-refresh-line"></i></button>
                <button class="tab-action-btn" id="tabMoreBtn" title="更多操作"><i class="ri-more-fill"></i></button>
            </div>
        </div>
        <div class="tab-more-menu" id="tabMoreMenu">
            <div class="tab-more-item" onclick="TabManager.closeCurrent()"><i class="ri-close-line"></i><span>关闭当前标签</span></div>
            <div class="tab-more-item" onclick="TabManager.closeOthers()"><i class="ri-subtract-line"></i><span>关闭其他标签</span></div>
            <div class="tab-more-item" onclick="TabManager.closeRight()"><i class="ri-arrow-right-line"></i><span>关闭右侧标签</span></div>
            <div class="tab-more-divider"></div>
            <div class="tab-more-item" onclick="TabManager.closeAll()"><i class="ri-close-circle-line"></i><span>关闭全部标签</span></div>
        </div>

        <main class="main-content" id="mainContent">
        </main>
    </div>
</div>

<div class="tab-context-menu" id="tabContextMenu">
    <div class="tab-context-item" onclick="TabManager.contextAction('refresh')"><i class="ri-refresh-line"></i><span>刷新</span></div>
    <div class="tab-context-divider"></div>
    <div class="tab-context-item" onclick="TabManager.contextAction('close')"><i class="ri-close-line"></i><span>关闭</span></div>
    <div class="tab-context-item" onclick="TabManager.contextAction('closeOthers')"><i class="ri-subtract-line"></i><span>关闭其他</span></div>
    <div class="tab-context-item" onclick="TabManager.contextAction('closeRight')"><i class="ri-arrow-right-line"></i><span>关闭右侧</span></div>
    <div class="tab-context-item" onclick="TabManager.contextAction('closeAll')"><i class="ri-close-circle-line"></i><span>关闭全部</span></div>
    <div class="tab-context-divider"></div>
    <div class="tab-context-item" onclick="TabManager.contextAction('pin')"><i class="ri-pushpin-line"></i><span>固定标签</span></div>
</div>

<script>
var menuConfig = <?php echo json_encode($menu_config); ?>;
var isPro = <?php echo $is_pro ? 'true' : 'false'; ?>;
var currentMenu = 'home';
var currentPage = _l('menu.console');

var menuSearchData = [
    {title: _l('menu.console'), path: './view.php', category: _l('menu.platform_home'), icon: 'ri-dashboard-line'},
    {title: _l('menu.business_report'), path: './report.php', category: _l('menu.platform_home'), icon: 'ri-file-chart-line'},
    {title: _l('menu.data_screen'), path: './bigdata.php', category: _l('menu.platform_home'), icon: 'ri-pie-chart-line'},
    {title: _l('menu.order_management'), path: './order.php', category: _l('menu.payment_order'), icon: 'ri-file-list-3-line'},
    {title: _l('menu.export_order'), path: './export.php', category: _l('menu.payment_order'), icon: 'ri-download-line'},
    {title: _l('menu.payer_stats'), path: './buyerstat.php', category: _l('menu.payment_order'), icon: 'ri-user-search-line'},
    {title: _l('menu.blacklist_management'), path: './blacklist.php', category: _l('menu.payment_order'), icon: 'ri-forbid-line'},
    {title: _l('menu.split_rule'), path: './ps_receiver.php', category: _l('menu.payment_order'), icon: 'ri-share-line'},
    {title: _l('menu.split_record'), path: './ps_order.php', category: _l('menu.payment_order'), icon: 'ri-file-transfer-line'},
    {title: _l('menu.settlement_management'), path: './slist.php', category: _l('menu.payment_management'), icon: 'ri-money-dollar-box-line'},
    {title: _l('menu.batch_settle'), path: './settle.php', category: _l('menu.payment_management'), icon: 'ri-stack-line'},
    {title: _l('menu.payment_record'), path: './transfer.php', category: _l('menu.payment_management'), icon: 'ri-exchange-line'},
    {title: _l('menu.add_payment'), path: './transfer_add.php', category: _l('menu.payment_management'), icon: 'ri-add-circle-line'},
    {title: _l('menu.create_redpack'), path: './transfer_red.php', category: _l('menu.payment_management'), icon: 'ri-gift-line'},
    {title: _l('menu.export_payment'), path: './transfer_export.php', category: _l('menu.payment_management'), icon: 'ri-file-download-line'},
    {title: _l('menu.satf_transfer'), path: './satf_transfer.php', category: _l('menu.payment_management'), icon: 'ri-shield-transfer-line'},
    {title: _l('menu.user_list'), path: './ulist.php', category: _l('menu.merchant_management'), icon: 'ri-group-line'},
    {title: _l('menu.user_group_settings'), path: './glist.php', category: _l('menu.merchant_management'), icon: 'ri-team-line'},
    {title: _l('menu.user_group_purchase'), path: './group.php', category: _l('menu.merchant_management'), icon: 'ri-shopping-cart-line'},
    {title: _l('menu.fund_detail'), path: './record.php', category: _l('menu.merchant_management'), icon: 'ri-money-cny-box-line'},
    {title: _l('menu.payment_stats'), path: './ustat.php', category: _l('menu.merchant_management'), icon: 'ri-bar-chart-line'},
    {title: _l('menu.auth_domain'), path: './domain.php', category: _l('menu.merchant_management'), icon: 'ri-link'},
    {title: _l('menu.invite_code_management'), path: './invitecode.php', category: _l('menu.merchant_management'), icon: 'ri-key-line'},
    {title: _l('menu.payment_channel'), path: './pay_channel.php', category: _l('menu.payment_interface'), icon: 'ri-git-branch-line'},
    {title: '自有接口配置', path: './payapi_config.php', category: _l('menu.payment_interface'), icon: 'ri-settings-3-line'},
    {title: '手续费规则', path: './fee_config.php', category: _l('menu.payment_interface'), icon: 'ri-percent-line'},
    {title: '接口调用日志', path: './payapi_log.php', category: _l('menu.payment_interface'), icon: 'ri-file-list-3-line'},
    {title: _l('menu.payment_method'), path: './pay_type.php', category: _l('menu.payment_interface'), icon: 'ri-bank-card-line'},
    {title: _l('menu.payment_plugin'), path: './pay_plugin.php', category: _l('menu.payment_interface'), icon: 'ri-plug-line'},
    {title: _l('menu.channel_polling'), path: './pay_roll.php', category: _l('menu.payment_interface'), icon: 'ri-repeat-line'},
    {title: _l('menu.wechat_mp_mini'), path: './pay_weixin.php', category: _l('menu.payment_interface'), icon: 'ri-wechat-line'},
    {title: _l('menu.wework_kf_config'), path: './pay_wework.php', category: _l('menu.payment_interface'), icon: 'ri-wechat-channels-line'},
    {title: _l('menu.entry_channel_management'), path: './applyments_channel.php', category: _l('menu.payment_interface'), icon: 'ri-git-repository-line'},
    {title: _l('menu.entry_merchant_management'), path: './applyments_merchant.php', category: _l('menu.payment_interface'), icon: 'ri-user-add-line'},
    {title: _l('menu.site_config'), path: './set_site.php', category: _l('menu.system_settings'), icon: 'ri-settings-4-line'},
    {title: _l('menu.payment_config'), path: './set_pay.php', category: _l('menu.system_settings'), icon: 'ri-bank-card-2-line'},
    {title: _l('menu.risk_config'), path: './set_risk.php', category: _l('menu.system_settings'), icon: 'ri-shield-check-line'},
    {title: _l('menu.settle_config'), path: './set_settle.php', category: _l('menu.system_settings'), icon: 'ri-money-dollar-circle-line'},
    {title: _l('menu.transfer_config'), path: './set_transfer.php', category: _l('menu.system_settings'), icon: 'ri-send-plane-line'},
    {title: _l('menu.oauth_config'), path: './set_oauth.php', category: _l('menu.system_settings'), icon: 'ri-login-circle-line'},
    {title: _l('menu.notice_config'), path: './set_notice.php', category: _l('menu.system_settings'), icon: 'ri-notification-2-line'},
    {title: _l('menu.cert_config'), path: './set_certificate.php', category: _l('menu.system_settings'), icon: 'ri-user-follow-line'},
    {title: _l('menu.announcement_config'), path: './gonggao.php', category: _l('menu.system_settings'), icon: 'ri-megaphone-line'},
    {title: _l('menu.mail_sms_config'), path: './set_mail.php', category: _l('menu.system_settings'), icon: 'ri-mail-line'},
    {title: _l('menu.logo_upload'), path: './set_upimg.php', category: _l('menu.system_settings'), icon: 'ri-image-line'},
    {title: _l('menu.cron_config'), path: './set_cron.php', category: _l('menu.system_settings'), icon: 'ri-time-line'},
    {title: _l('menu.login_path_config'), path: './set_adminpath.php', category: _l('menu.system_settings'), icon: 'ri-route-line'},
    {title: _l('menu.token_management'), path: './security_token_manage.php', category: _l('menu.system_settings'), icon: 'ri-key-2-line'},
    {title: _l('menu.watermark_management'), path: './watermark.php', category: _l('menu.system_settings'), icon: 'ri-water-flash-line'},
    {title: _l('menu.home_template_config'), path: './set_hometemplate.php', category: _l('menu.template_settings'), icon: 'ri-layout-top-line'},
    {title: _l('menu.login_template_config'), path: './set_logintemplate.php', category: _l('menu.template_settings'), icon: 'ri-layout-bottom-line'},
    {title: _l('menu.risk_record'), path: './risk.php', category: _l('menu.other_features'), icon: 'ri-shield-line'},
    {title: _l('menu.login_log'), path: './log.php', category: _l('menu.other_features'), icon: 'ri-file-history-line'},
    {title: _l('menu.data_clean'), path: './clean.php', category: _l('menu.other_features'), icon: 'ri-delete-bin-line'},
    {title: _l('menu.get_user_token'), path: './gettoken.php', category: _l('menu.other_features'), icon: 'ri-user-heart-line'},
    {title: '缓存配置', path: './set_cache.php', category: _l('menu.other_features'), icon: 'ri-database-2-line'},
    {title: '系统安全卫士', path: './security_guard.php', category: _l('menu.other_features'), icon: 'ri-shield-check-line'},
    {title: _l('menu.payment_complaint'), path: './complain.php', category: _l('menu.other_features'), icon: 'ri-chat-delete-line'},
    {title: _l('menu.merchant_violation'), path: './mchrisk.php', category: _l('menu.other_features'), icon: 'ri-error-warning-line'},
    {title: _l('menu.cs_workbench'), path: './chat_work.php', category: _l('menu.customer_service'), icon: 'ri-headphone-line'},
    {title: _l('menu.cs_chat_config'), path: './chat_set.php', category: _l('menu.customer_service'), icon: 'ri-chat-settings-line'},
    {title: '关键词热度', path: './chat_keyword.php', category: _l('menu.customer_service'), icon: 'ri-tag-line'},
    {title: _l('menu.plugin_management'), path: './plugin_local.php', category: _l('menu.app_store'), icon: 'ri-puzzle-line'},
    {title: _l('menu.plugin_market'), path: './plugin_shop.php', category: _l('menu.app_store'), icon: 'ri-store-2-line'},
    {title: _l('menu.template_center'), path: './template_shop.php', category: _l('menu.app_store'), icon: 'ri-layout-grid-line'},
    {title: _l('menu.my_purchase'), path: './my_items.php', category: _l('menu.app_store'), icon: 'ri-shopping-bag-line'},
    {title: _l('menu.online_update'), path: './update.php', category: _l('menu.system_settings'), icon: 'ri-upload-cloud-line'},
    {title: _l('menu.change_password'), path: './set_account.php', category: _l('menu.personal_center'), icon: 'ri-lock-password-line'}
];

var hotSearchKeys = _l('search.hot_keys_admin').split(',');

var TabManager = {
    tabs: [],
    activeTabId: null,
    contextTabId: null,
    maxTabs: 15,
    storageKey: 'admin_tabs_state',
    
    init: function(){
        this.restoreState();
        if(this.tabs.length === 0){
            this.addTab('./view.php', _l('menu.console'), 'ri-dashboard-line');
        } else {
            this.render();
            if(this.activeTabId){
                var container = document.getElementById('iframe_' + this.activeTabId);
                if(container){
                    container.classList.add('active');
                }
                var tab = this.tabs.find(function(t){ return t.id === TabManager.activeTabId; });
                if(tab){
                    document.getElementById('currentPageTitle').textContent = tab.title;
                    currentPage = tab.title;
                }
                this.updateSidebarActiveById(this.activeTabId);
            }
        }
        this.bindEvents();
    },
    
    generateId: function(){
        return 'tab_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    },
    
    addTab: function(url, title, icon){
        if(!url || !title) return;
        
        var existingTab = this.tabs.find(function(t){ return t.url === url; });
        if(existingTab){
            this.switchTab(existingTab.id);
            return existingTab.id;
        }
        
        if(this.tabs.length >= this.maxTabs){
            this.closeTab(this.tabs[0].id);
        }
        
        var id = this.generateId();
        var tab = {
            id: id,
            url: url,
            title: title,
            icon: icon || 'ri-file-line',
            pinned: false,
            createdAt: Date.now()
        };
        
        this.tabs.push(tab);
        this.createIframe(tab);
        this.switchTab(id);
        this.render();
        this.saveState();
        
        return id;
    },
    
    createIframe: function(tab){
        var container = document.createElement('div');
        container.className = 'iframe-container';
        container.id = 'iframe_' + tab.id;
        
        var iframe = document.createElement('iframe');
        iframe.src = tab.url;
        iframe.setAttribute('frameborder', '0');
        iframe.setAttribute('allowfullscreen', '');
        
        container.appendChild(iframe);
        document.getElementById('mainContent').appendChild(container);
    },
    
    switchTab: function(id){
        var tab = this.tabs.find(function(t){ return t.id === id; });
        if(!tab) return;
        
        this.activeTabId = id;
        
        var containers = document.querySelectorAll('.iframe-container');
        containers.forEach(function(c){ c.classList.remove('active'); });
        
        var activeContainer = document.getElementById('iframe_' + id);
        if(activeContainer){
            activeContainer.classList.add('active');
        }
        
        document.getElementById('currentPageTitle').textContent = tab.title;
        currentPage = tab.title;
        
        this.render();
        this.saveState();
        this.updateSidebarActive(tab.url, tab.title);
    },
    
    closeTab: function(id){
        var tab = this.tabs.find(function(t){ return t.id === id; });
        if(!tab) return;
        
        if(tab.pinned){
            return;
        }
        
        var index = this.tabs.findIndex(function(t){ return t.id === id; });
        var wasActive = this.activeTabId === id;
        
        var tabEl = document.querySelector('[data-tab-id="' + id + '"]');
        if(tabEl){
            tabEl.classList.add('closing');
        }
        
        setTimeout(function(){
            var container = document.getElementById('iframe_' + id);
            if(container){
                container.remove();
            }
            
            TabManager.tabs = TabManager.tabs.filter(function(t){ return t.id !== id; });
            
            if(wasActive && TabManager.tabs.length > 0){
                var newIndex = Math.min(index, TabManager.tabs.length - 1);
                TabManager.switchTab(TabManager.tabs[newIndex].id);
            } else if(TabManager.tabs.length === 0){
                TabManager.addTab('./view.php', _l('menu.console'), 'ri-dashboard-line');
            }
            
            TabManager.render();
            TabManager.saveState();
        }, 200);
    },
    
    closeCurrent: function(){
        if(this.activeTabId){
            this.closeTab(this.activeTabId);
        }
    },
    
    closeOthers: function(){
        var self = this;
        var activeId = this.activeTabId;
        this.tabs.slice().forEach(function(tab){
            if(tab.id !== activeId && !tab.pinned){
                self.closeTab(tab.id);
            }
        });
    },
    
    closeRight: function(id){
        var self = this;
        if(!id){
            id = this.activeTabId;
        }
        var index = this.tabs.findIndex(function(t){ return t.id === id; });
        if(index === -1) return;
        
        this.tabs.slice(index + 1).forEach(function(tab){
            if(!tab.pinned){
                self.closeTab(tab.id);
            }
        });
    },
    
    closeAll: function(){
        var self = this;
        var tabsToClose = this.tabs.filter(function(t){ return !t.pinned; });
        tabsToClose.forEach(function(tab){
            self.closeTab(tab.id);
        });
    },
    
    refreshCurrent: function(){
        var container = document.getElementById('iframe_' + this.activeTabId);
        if(container){
            var iframe = container.querySelector('iframe');
            if(iframe){
                iframe.src = iframe.src;
            }
        }
    },
    
    refreshTab: function(id){
        var container = document.getElementById('iframe_' + id);
        if(container){
            var iframe = container.querySelector('iframe');
            if(iframe){
                iframe.src = iframe.src;
            }
        }
    },
    
    togglePin: function(id){
        var tab = this.tabs.find(function(t){ return t.id === id; });
        if(tab){
            tab.pinned = !tab.pinned;
            this.render();
            this.saveState();
        }
    },
    
    render: function(){
        var self = this;
        var tabBarScroll = document.getElementById('tabBarScroll');
        
        var tabsHtml = '';
        this.tabs.forEach(function(tab){
            var isActive = tab.id === self.activeTabId;
            var pinIcon = tab.pinned ? '<i class="ri-pushpin-fill" style="font-size:10px;color:#409EFF;margin-right:4px;"></i>' : '';
            tabsHtml += '<div class="tab-item ' + (isActive ? 'active' : '') + '" data-tab-id="' + tab.id + '" onclick="TabManager.switchTab(\'' + tab.id + '\')">' +
                pinIcon +
                '<i class="tab-item-icon ' + tab.icon + '"></i>' +
                '<span class="tab-item-title">' + tab.title + '</span>' +
                (tab.pinned ? '' : '<span class="tab-item-close" onclick="event.stopPropagation();TabManager.closeTab(\'' + tab.id + '\')"><i class="ri-close-line"></i></span>') +
            '</div>';
        });
        
        tabBarScroll.innerHTML = tabsHtml;
        this.updateScrollButtons();
        this.scrollToActiveTab();
    },
    
    scrollLeft: function(){
        var tabBarScroll = document.getElementById('tabBarScroll');
        tabBarScroll.scrollBy({left: -150, behavior: 'smooth'});
    },
    
    scrollRight: function(){
        var tabBarScroll = document.getElementById('tabBarScroll');
        tabBarScroll.scrollBy({left: 150, behavior: 'smooth'});
    },
    
    updateScrollButtons: function(){
        var tabBarScroll = document.getElementById('tabBarScroll');
        var leftBtn = document.getElementById('tabScrollLeft');
        var rightBtn = document.getElementById('tabScrollRight');
        
        if(tabBarScroll.scrollWidth > tabBarScroll.clientWidth){
            if(tabBarScroll.scrollLeft > 0){
                leftBtn.classList.add('show');
            } else {
                leftBtn.classList.remove('show');
            }
            if(tabBarScroll.scrollLeft < tabBarScroll.scrollWidth - tabBarScroll.clientWidth - 5){
                rightBtn.classList.add('show');
            } else {
                rightBtn.classList.remove('show');
            }
        } else {
            leftBtn.classList.remove('show');
            rightBtn.classList.remove('show');
        }
    },
    
    scrollToActiveTab: function(){
        var self = this;
        setTimeout(function(){
            var activeTab = document.querySelector('.tab-item.active');
            var tabBarScroll = document.getElementById('tabBarScroll');
            if(activeTab && tabBarScroll){
                var scrollLeft = activeTab.offsetLeft - tabBarScroll.clientWidth / 2 + activeTab.offsetWidth / 2;
                tabBarScroll.scrollTo({left: Math.max(0, scrollLeft), behavior: 'smooth'});
            }
            self.updateScrollButtons();
        }, 50);
    },
    
    bindEvents: function(){
        var self = this;
        var contextMenu = document.getElementById('tabContextMenu');
        var moreMenu = document.getElementById('tabMoreMenu');
        var moreBtn = document.getElementById('tabMoreBtn');
        
        var tabBarScroll = document.getElementById('tabBarScroll');
        if(tabBarScroll){
            tabBarScroll.addEventListener('scroll', function(){
                self.updateScrollButtons();
            });
        }
        
        if(moreBtn && moreMenu){
            moreBtn.addEventListener('click', function(e){
                e.stopPropagation();
                var rect = moreBtn.getBoundingClientRect();
                moreMenu.style.left = (rect.right - 150) + 'px';
                moreMenu.style.top = (rect.bottom + 4) + 'px';
                moreMenu.classList.toggle('show');
            });
        }
        
        document.addEventListener('click', function(e){
            if(!e.target.closest('.tab-item') && !e.target.closest('.tab-context-menu')){
                contextMenu.classList.remove('show');
            }
            if(!e.target.closest('.tab-more-menu') && !e.target.closest('#tabMoreBtn')){
                moreMenu.classList.remove('show');
            }
        });
        
        document.addEventListener('contextmenu', function(e){
            var tabItem = e.target.closest('.tab-item');
            if(tabItem){
                e.preventDefault();
                var tabId = tabItem.getAttribute('data-tab-id');
                self.contextTabId = tabId;
                
                contextMenu.style.left = e.clientX + 'px';
                contextMenu.style.top = e.clientY + 'px';
                contextMenu.classList.add('show');
            }
        });
        
        document.addEventListener('keydown', function(e){
            if(e.ctrlKey || e.metaKey){
                if(e.key === 'w'){
                    e.preventDefault();
                    self.closeCurrent();
                } else if(e.key === 't'){
                    e.preventDefault();
                    self.addTab('./view.php', _l('menu.console'), 'ri-dashboard-line');
                } else if(e.key >= '1' && e.key <= '9'){
                    e.preventDefault();
                    var index = parseInt(e.key) - 1;
                    if(self.tabs[index]){
                        self.switchTab(self.tabs[index].id);
                    }
                }
            }
        });
    },
    
    contextAction: function(action){
        var id = this.contextTabId;
        document.getElementById('tabContextMenu').classList.remove('show');
        
        switch(action){
            case 'refresh':
                this.refreshTab(id);
                break;
            case 'close':
                this.closeTab(id);
                break;
            case 'closeOthers':
                var self = this;
                this.tabs.slice().forEach(function(tab){
                    if(tab.id !== id && !tab.pinned){
                        self.closeTab(tab.id);
                    }
                });
                break;
            case 'closeRight':
                this.closeRight(id);
                break;
            case 'closeAll':
                this.closeAll();
                break;
            case 'pin':
                this.togglePin(id);
                break;
        }
    },
    
    saveState: function(){
        try {
            var state = {
                tabs: this.tabs.map(function(t){ return { url: t.url, title: t.title, icon: t.icon, pinned: t.pinned }; }),
                activeIndex: this.tabs.findIndex(function(t){ return t.id === TabManager.activeTabId; })
            };
            localStorage.setItem(this.storageKey, JSON.stringify(state));
        } catch(e) {}
    },
    
    restoreState: function(){
        try {
            var state = JSON.parse(localStorage.getItem(this.storageKey));
            if(state && state.tabs && state.tabs.length > 0){
                var self = this;
                state.tabs.forEach(function(tab, index){
                    var id = self.generateId();
                    var newTab = {
                        id: id,
                        url: tab.url,
                        title: tab.title,
                        icon: tab.icon || 'ri-file-line',
                        pinned: tab.pinned || false,
                        createdAt: Date.now() + index
                    };
                    self.tabs.push(newTab);
                    self.createIframe(newTab);
                    
                    if(index === state.activeIndex || (state.activeIndex < 0 && index === 0)){
                        self.activeTabId = id;
                    }
                });
            }
        } catch(e) {
            console.warn('Failed to restore tabs state:', e);
        }
    },
    
    updateSidebarActiveById: function(id){
        var tab = this.tabs.find(function(t){ return t.id === id; });
        if(tab){
            this.updateSidebarActive(tab.url, tab.title);
        }
    },
    
    updateSidebarActive: function(url, title){
        var urlPath = url.split('?')[0];
        var foundMenu = null;
        var foundItem = null;
        
        for(var menuKey in menuConfig){
            var menu = menuConfig[menuKey];
            if(menu.url && (menu.url === url || menu.url.indexOf(urlPath) !== -1)){
                foundMenu = menuKey;
                break;
            }
            if(menu.items){
                for(var i = 0; i < menu.items.length; i++){
                    var item = menu.items[i];
                    if(item.url === url || item.url.indexOf(urlPath) !== -1 || item.title === title){
                        foundMenu = menuKey;
                        foundItem = item;
                        break;
                    }
                }
            }
            if(foundMenu) break;
        }
        
        if(foundMenu){
            var navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(function(n){ n.classList.remove('active'); });
            var activeNav = document.querySelector('.nav-item[data-menu="' + foundMenu + '"]');
            if(activeNav) activeNav.classList.add('active');
            
            currentMenu = foundMenu;
            
            if(menuConfig[foundMenu].items){
                renderSubMenu(foundMenu, false);
                expandSubSidebar();
                
                setTimeout(function(){
                    var menuItems = document.querySelectorAll('.menu-item');
                    menuItems.forEach(function(m){ m.classList.remove('active'); });
                    if(foundItem){
                        var activeMenu = document.querySelector('.menu-item[data-url="' + foundItem.url + '"]');
                        if(activeMenu) activeMenu.classList.add('active');
                    }
                }, 50);
            } else {
                collapseSubSidebar();
            }
        }
    }
};

document.addEventListener('DOMContentLoaded', function(){
    setTimeout(function(){
        document.getElementById('pageLoading').style.display = 'none';
    }, 200);
    
    var savedTheme = localStorage.getItem('theme');
    if(savedTheme === 'dark'){
        document.body.classList.add('dark-mode');
        document.getElementById('themeIcon').className = 'ri-sun-line';
    }
    
    initSidebarNav();
    initGlobalSearch();
    initLangSwitch();
    initProFeatures();
    TabManager.init();
    updateAvatar();
    
    setTimeout(function(){
        initAuthSystem();
    }, 1000);
});

window.addEventListener('resize', function(){
    if(!isMobile()){
        var sidebar = document.getElementById('mainSidebar');
        var subSidebar = document.getElementById('subSidebar');
        var overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.remove('show');
        subSidebar.classList.remove('mobile-show');
        overlay.classList.remove('show');
    }
});

var AuthManager = {
    initialized: false,
    lastSync: 0,
    syncInterval: 30 * 60 * 1000,
    
    init: function() {
        if (this.initialized) return;
        this.initialized = true;
        this.syncAll();
    },
    
    syncAll: function() {
        var now = Date.now();
        var lastSync = parseInt(localStorage.getItem('auth_last_sync') || '0');
        
        if (now - lastSync < this.syncInterval) {
            this.loadBalanceFromCache();
            return;
        }
        
        this.checkAndSyncVersion();
    },
    
    loadBalanceFromCache: function() {
        var cache = checkLoginCache();
        var balanceEl = document.getElementById('authBalance');
        if(balanceEl && cache){
            balanceEl.textContent = parseFloat(cache.rmb).toFixed(2);
        }
    },
    
    checkAndSyncVersion: function() {
        var self = this;
        var xhr = new XMLHttpRequest();
        xhr.timeout = 10000;
        xhr.open('POST', 'ajax.php?act=proxy_version_check', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    var res = JSON.parse(xhr.responseText);
                    if (res.code == 0 && res.data) {
                        var localIsPro = VERSION_INFO.is_pro;
                        var remoteIsPro = res.data.is_pro;
                        
                        if (localIsPro !== remoteIsPro) {
                            self.saveVersionToCache(res.data);
                        } else {
                            localStorage.setItem('auth_last_sync', Date.now().toString());
                            localStorage.setItem('version_sync_time', Date.now().toString());
                        }
                        
                        self.loadBalanceIfLoggedIn();
                    }
                } catch (e) {}
            }
        };
        xhr.ontimeout = function() {};
        xhr.onerror = function() {};
        xhr.send('app_uid=' + APP_UID + '&domain=' + location.hostname);
    },
    
    loadBalanceIfLoggedIn: function() {
        var token = localStorage.getItem('shop_token');
        var uid = localStorage.getItem('shop_uid');
        
        if (!token || !uid) return;
        
        var balanceEl = document.getElementById('authBalance');
        if(!balanceEl) return;
        
        var xhr = new XMLHttpRequest();
        xhr.timeout = 8000;
        xhr.open('POST', 'ajax.php?act=proxy_get_user_info', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    var res = JSON.parse(xhr.responseText);
                    if (res.code == 0 && res.data) {
                        saveLoginCache({user: res.data.user || uid, rmb: res.data.rmb || 0});
                        balanceEl.textContent = parseFloat(res.data.rmb).toFixed(2);
                    }
                } catch (e) {}
            }
        };
        xhr.send('uid=' + uid + '&token=' + token);
    },
    
    saveVersionToCache: function(versionData) {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'ajax.php?act=save_version_info', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                localStorage.setItem('auth_last_sync', Date.now().toString());
                localStorage.setItem('version_sync_time', Date.now().toString());
                if (VERSION_INFO.is_pro !== versionData.is_pro) {
                    location.reload();
                }
            }
        };
        xhr.send('version_data=' + encodeURIComponent(JSON.stringify(versionData)));
    }
};

function initAuthSystem() {
    AuthManager.init();
}

function initSidebarNav(){
    var navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(function(item){
        item.addEventListener('click', function(){
            var menuKey = this.getAttribute('data-menu');
            var directUrl = this.getAttribute('data-url');
            
            navItems.forEach(function(n){ n.classList.remove('active'); });
            this.classList.add('active');
            
            if(directUrl){
                openPage(directUrl, menuConfig[menuKey].title, false);
                if(isMobile()){
                    closeMobileSidebar();
                } else {
                    collapseSubSidebar();
                }
            } else {
                currentMenu = menuKey;
                renderSubMenu(menuKey);
                if(isMobile()){
                    var subSidebar = document.getElementById('subSidebar');
                    subSidebar.classList.add('mobile-show');
                } else {
                    expandSubSidebar();
                }
            }
        });
    });
}

function renderSubMenu(menuKey, autoOpen){
    var menu = menuConfig[menuKey];
    if(!menu) return;
    
    document.getElementById('subSidebarTitle').textContent = menu.title;
    
    var menuHtml = '';
    if(menu.items){
        menu.items.forEach(function(item, idx){
            var hasPro = item.pro && !isPro;
            menuHtml += '<div class="menu-item fade-in ' + (idx === 0 ? 'active' : '') + '" data-url="' + item.url + '" ' + (hasPro ? 'data-pro="true"' : '') + ' style="animation-delay: ' + (idx * 0.05) + 's">';
            menuHtml += '<span>' + item.title + '</span>';
            if(hasPro){
                menuHtml += '<span class="pro-badge">PRO</span>';
            }
            menuHtml += '</div>';
        });
    }
    
    var subSidebarMenu = document.getElementById('subSidebarMenu');
    subSidebarMenu.innerHTML = menuHtml;
    
    var menuItems = subSidebarMenu.querySelectorAll('.menu-item');
    menuItems.forEach(function(item){
        item.addEventListener('click', function(){
            var url = this.getAttribute('data-url');
            var title = this.querySelector('span').textContent;
            
            menuItems.forEach(function(m){ m.classList.remove('active'); });
            this.classList.add('active');
            
            openPage(url, title, false);
            if(isMobile()){
                closeMobileSidebar();
            }
        });
    });
    
    if(autoOpen !== false && menu.items && menu.items.length > 0){
        var firstItem = menu.items[0];
        if(!(firstItem.pro && !isPro)){
            openPage(firstItem.url, firstItem.title, false);
        }
    }
}

function isProFeatureUrl(url){
    if(isPro) return false;
    
    var urlPath = url.split('?')[0];
    
    for(var menuKey in menuConfig){
        var menu = menuConfig[menuKey];
        if(menu.items){
            for(var i = 0; i < menu.items.length; i++){
                var item = menu.items[i];
                if(item.pro && (item.url === url || item.url.indexOf(urlPath) !== -1 || url.indexOf(item.url.split('?')[0]) !== -1)){
                    return true;
                }
            }
        }
        if(menu.url && menu.pro && (menu.url === url || menu.url.indexOf(urlPath) !== -1)){
            return true;
        }
    }
    return false;
}

function openPage(url, title, updateSidebar){
    if(isProFeatureUrl(url)){
        TabManager.addTab('./sys_page.php?feature=' + encodeURIComponent(title || ''), title || '专业版功能', 'ri-vip-crown-line');
        return;
    }
    
    var icon = 'ri-file-line';
    var urlPath = url.split('?')[0];
    for(var i = 0; i < menuSearchData.length; i++){
        if(menuSearchData[i].path === url || menuSearchData[i].path === urlPath || menuSearchData[i].title === title){
            icon = menuSearchData[i].icon;
            break;
        }
    }
    
    TabManager.addTab(url, title, icon);
}

function updateSidebarActive(url, title){
    var urlPath = url.split('?')[0];
    var foundMenu = null;
    var foundItem = null;
    
    for(var menuKey in menuConfig){
        var menu = menuConfig[menuKey];
        if(menu.url && (menu.url === url || menu.url.indexOf(urlPath) !== -1)){
            foundMenu = menuKey;
            break;
        }
        if(menu.items){
            for(var i = 0; i < menu.items.length; i++){
                var item = menu.items[i];
                if(item.url === url || item.url.indexOf(urlPath) !== -1 || item.title === title){
                    foundMenu = menuKey;
                    foundItem = item;
                    break;
                }
            }
        }
        if(foundMenu) break;
    }
    
    if(foundMenu){
        var navItems = document.querySelectorAll('.nav-item');
        navItems.forEach(function(n){ n.classList.remove('active'); });
        var activeNav = document.querySelector('.nav-item[data-menu="' + foundMenu + '"]');
        if(activeNav) activeNav.classList.add('active');
        
        currentMenu = foundMenu;
        
        if(menuConfig[foundMenu].items){
            renderSubMenu(foundMenu);
            expandSubSidebar();
            
            setTimeout(function(){
                var menuItems = document.querySelectorAll('.menu-item');
                menuItems.forEach(function(m){ m.classList.remove('active'); });
                if(foundItem){
                    var activeMenu = document.querySelector('.menu-item[data-url="' + foundItem.url + '"]');
                    if(activeMenu) activeMenu.classList.add('active');
                }
            }, 50);
        } else {
            collapseSubSidebar();
        }
    }
}

function refreshIframe(){
    TabManager.refreshCurrent();
}

function toggleFullscreen(){
    var icon = document.querySelector('.action-btn[onclick="toggleFullscreen()"] i');
    if(!document.fullscreenElement){
        document.documentElement.requestFullscreen();
        if(icon) icon.className = 'ri-fullscreen-exit-line';
    } else {
        document.exitFullscreen();
        if(icon) icon.className = 'ri-fullscreen-line';
    }
}

function expandSubSidebar(){
    document.getElementById('subSidebar').classList.remove('collapsed');
}

function collapseSubSidebar(){
    document.getElementById('subSidebar').classList.add('collapsed');
}

function isMobile(){
    return window.innerWidth <= 992;
}

function toggleMobileSidebar(){
    var sidebar = document.getElementById('mainSidebar');
    var subSidebar = document.getElementById('subSidebar');
    var overlay = document.getElementById('sidebarOverlay');
    if(isMobile()){
        var isOpen = sidebar.classList.contains('show');
        if(isOpen){
            closeMobileSidebar();
        } else {
            sidebar.classList.add('show');
            subSidebar.classList.add('mobile-show');
            overlay.classList.add('show');
        }
    }
}

function closeMobileSidebar(){
    var sidebar = document.getElementById('mainSidebar');
    var subSidebar = document.getElementById('subSidebar');
    var overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.remove('show');
    subSidebar.classList.remove('mobile-show');
    overlay.classList.remove('show');
}

function toggleUserMenu(e){
    if(e) e.stopPropagation();
    var menu = document.getElementById('userDropdownMenu');
    var panel = document.getElementById('notificationPanel');
    panel.classList.remove('show');
    menu.classList.toggle('show');
}

function handleDropdownAction(e, url, title, action){
    if(e) e.stopPropagation();
    document.getElementById('userDropdownMenu').classList.remove('show');
    if(url && title){
        openPage(url, title);
    } else if(action === 'logout'){
        logout();
    }
}

function toggleNotification(e){
    if(e) e.stopPropagation();
    var panel = document.getElementById('notificationPanel');
    var menu = document.getElementById('userDropdownMenu');
    menu.classList.remove('show');
    panel.classList.toggle('show');
    if(panel.classList.contains('show')){
        loadNotifications();
    }
}

function toggleLangMenu(e){
    e.stopPropagation();
    var dropdown = document.getElementById('langDropdown');
    dropdown.classList.toggle('show');
}

function switchLanguage(lang){
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax.php?act=switchLanguage', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
            try {
                var res = JSON.parse(xhr.responseText);
                if(res.code === 0){
                    location.reload();
                } else {
                    alert(res.msg || _l('message.language_switch_failed'));
                }
            } catch(e){
                alert(_l('message.language_switch_failed'));
            }
        }
    };
    xhr.send('lang=' + lang);
}

function initLangSwitch(){
    document.querySelectorAll('.lang-option').forEach(function(option){
        option.addEventListener('click', function(e){
            e.stopPropagation();
            e.preventDefault();
            var lang = this.dataset.lang;
            if(lang){
                switchLanguage(lang);
            }
        });
    });
}

document.addEventListener('click', function(e){
    if(!e.target.closest('.lang-switch')){
        document.getElementById('langDropdown').classList.remove('show');
    }
});

function loadNotifications(){
    var list = document.querySelector('.notification-list');
    var badge = document.getElementById('notificationBadge');
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'ajax.php?act=get_notifications', true);
    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
            try {
                var data = JSON.parse(xhr.responseText);
                if(data.code === 0 && data.list && data.list.length > 0){
                    var dismissedIds = JSON.parse(localStorage.getItem('dismissed_notifications') || '[]');
                    var filteredList = data.list.filter(function(item){
                        return dismissedIds.indexOf(item.id) === -1;
                    });

                    if(filteredList.length === 0){
                        showNotificationEmpty();
                        return;
                    }

                    var html = '';
                    filteredList.forEach(function(item){
                        html += '<div class="notification-item" data-id="'+item.id+'">';
                        html += '<div class="notification-icon '+item.type+'"><i class="'+item.icon+'"></i></div>';
                        html += '<div class="notification-content">';
                        html += '<div class="notification-title">'+item.title+'</div>';
                        html += '<div class="notification-desc">'+item.desc+'</div>';
                        html += '<div class="notification-time">'+item.time+'</div>';
                        html += '<div class="notification-footer">';
                        if(item.action_url && item.action_text){
                            html += '<div class="notification-action" onclick="goToPage(\''+item.action_url+'\', \''+item.title+'\')">'+item.action_text+'</div>';
                        }
                        html += '</div></div>';
                        html += '<div class="notification-delete" onclick="deleteNotification(\''+item.id+'\')"><i class="ri-close-line"></i></div>';
                        html += '</div>';
                    });
                    list.innerHTML = html;
                    var count = filteredList.length;
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.classList.add('show');
                } else {
                    showNotificationEmpty();
                }
            } catch(e) {
                showNotificationEmpty();
            }
        }
    };
    xhr.send();
}

function showNotificationEmpty(){
    var list = document.querySelector('.notification-list');
    list.innerHTML = '<div class="notification-empty"><i class="ri-notification-off-line"></i><p>暂无新通知</p></div>';
    var badge = document.getElementById('notificationBadge');
    if(badge){
        badge.textContent = '';
        badge.classList.remove('show');
    }
}

function deleteNotification(id){
    var item = document.querySelector('.notification-item[data-id="'+id+'"]');
    if(item){
        item.classList.add('removing');
        setTimeout(function(){
            item.remove();
            var items = document.querySelectorAll('.notification-item');
            var badge = document.getElementById('notificationBadge');
            if(items.length === 0){
                showNotificationEmpty();
            } else if(badge) {
                var count = items.length;
                badge.textContent = count > 99 ? '99+' : count;
            }
        }, 300);
    }

    var dismissedIds = JSON.parse(localStorage.getItem('dismissed_notifications') || '[]');
    if(dismissedIds.indexOf(id) === -1){
        dismissedIds.push(id);
        localStorage.setItem('dismissed_notifications', JSON.stringify(dismissedIds));
    }

    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'ajax.php?act=delete_notification&id='+id, true);
    xhr.send();
}

function goToPage(url, title){
    document.getElementById('notificationPanel').classList.remove('show');
    openPage(url, title);
}

function handleNotification(id){
    console.log('处理通知:', id);
}

function markAllRead(e){
    if(e) e.stopPropagation();
    var items = document.querySelectorAll('.notification-item');
    var allIds = [];
    items.forEach(function(item){
        allIds.push(item.getAttribute('data-id'));
        setTimeout(function(){
            item.classList.add('removing');
        }, index * 50);
    });
    setTimeout(function(){
        showNotificationEmpty();
    }, items.length * 50 + 300);

    var dismissedIds = JSON.parse(localStorage.getItem('dismissed_notifications') || '[]');
    allIds.forEach(function(id){
        if(dismissedIds.indexOf(id) === -1){
            dismissedIds.push(id);
        }
    });
    localStorage.setItem('dismissed_notifications', JSON.stringify(dismissedIds));

    var badge = document.querySelector('.notification-badge');
    if(badge) badge.style.display = 'none';
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'ajax.php?act=mark_notifications_read', true);
    xhr.send();
}

document.addEventListener('click', function(e){
    if(!e.target.closest('.user-dropdown')){
        document.getElementById('userDropdownMenu').classList.remove('show');
    }
    if(!e.target.closest('.notification-btn')){
        document.getElementById('notificationPanel').classList.remove('show');
    }
    
    var dropdownItem = e.target.closest('.dropdown-menu-item');
    if(dropdownItem){
        e.stopPropagation();
        var url = dropdownItem.getAttribute('data-url');
        var title = dropdownItem.getAttribute('data-title');
        var action = dropdownItem.getAttribute('data-action');
        
        if(url && title){
            openPage(url, title);
            document.getElementById('userDropdownMenu').classList.remove('show');
        } else if(action === 'logout'){
            logout();
        }
    }
});

function initGlobalSearch(){
    var input = document.getElementById('globalSearchInput');
    var dropdown = document.getElementById('searchDropdown');
    var resultHeader = document.getElementById('searchResultHeader');
    var resultList = document.getElementById('searchResultList');
    
    input.addEventListener('focus', function(){
        if(this.value.trim() === ''){
            showHotKeys();
        }
    });
    
    input.addEventListener('input', function(){
        var keyword = this.value.trim().toLowerCase();
        if(keyword === ''){
            showHotKeys();
            return;
        }
        var results = searchMenu(keyword);
        renderResults(results, keyword);
    });
    
    input.addEventListener('keydown', function(e){
        if(e.keyCode === 27){
            hideDropdown();
        }
    });
    
    document.addEventListener('click', function(e){
        if(!e.target.closest('.global-search')){
            hideDropdown();
        }
    });
    
    function showHotKeys(){
        resultHeader.style.display = 'none';
        var html = '<div class="search-hot-keys"><div class="search-hot-keys-title">' + _l('search.hot_search') + '</div>';
        hotSearchKeys.forEach(function(key){
            html += '<span class="search-hot-key">' + key + '</span>';
        });
        html += '</div>';
        resultList.innerHTML = html;
        dropdown.classList.add('show');
        
        resultList.querySelectorAll('.search-hot-key').forEach(function(item){
            item.addEventListener('click', function(){
                input.value = this.textContent;
                input.dispatchEvent(new Event('input'));
            });
        });
    }
    
    function searchMenu(keyword){
        var results = [];
        menuSearchData.forEach(function(item){
            var titleMatch = item.title.toLowerCase().indexOf(keyword) !== -1;
            var categoryMatch = item.category.toLowerCase().indexOf(keyword) !== -1;
            if(titleMatch || categoryMatch){
                var score = 0;
                if(item.title.toLowerCase() === keyword){
                    score = 100;
                } else if(item.title.toLowerCase().indexOf(keyword) === 0){
                    score = 80;
                } else if(titleMatch){
                    score = 60;
                } else if(categoryMatch){
                    score = 40;
                }
                results.push(Object.assign({}, item, {score: score}));
            }
        });
        results.sort(function(a, b){ return b.score - a.score; });
        return results;
    }
    
    function renderResults(results, keyword){
        if(results.length === 0){
            resultHeader.style.display = 'none';
            resultList.innerHTML = '<div class="search-no-result"><i class="ri-search-line"></i><p>' + _l('search.no_related_page') + '</p></div>';
            dropdown.classList.add('show');
            return;
        }
        
        resultHeader.innerHTML = _l('search.found_pages', [results.length]);
        resultHeader.style.display = 'block';
        
        var html = '';
        results.forEach(function(item){
            var highlightedTitle = item.title.replace(new RegExp('(' + keyword + ')', 'gi'), '<em>$1</em>');
            html += '<div class="search-result-item" data-path="' + item.path + '" data-title="' + item.title + '">';
            html += '<div class="search-result-icon"><i class="' + item.icon + '"></i></div>';
            html += '<div class="search-result-content">';
            html += '<div class="search-result-title">' + highlightedTitle + '</div>';
            html += '<div class="search-result-path">' + item.category + ' / ' + item.title + '</div>';
            html += '</div></div>';
        });
        resultList.innerHTML = html;
        dropdown.classList.add('show');
        
        resultList.querySelectorAll('.search-result-item').forEach(function(item){
            item.addEventListener('click', function(){
                var path = this.getAttribute('data-path');
                var title = this.getAttribute('data-title');
                openPage(path, title);
                hideDropdown();
                input.value = '';
            });
        });
    }
    
    function hideDropdown(){
        dropdown.classList.remove('show');
    }
}

function initProFeatures(){
    if(!isPro){
        document.querySelectorAll('[data-pro="true"]').forEach(function(el){
            el.style.cursor = 'pointer';
        });
    }
}

function logout(){
    if(confirm(_l('common.confirm_logout'))){
        window.location.href = 'login.php?logout';
    }
}

var AUTH_API = 'https://auth.nvvs.cn/shop_api.php';
var APP_UID = 3;
var LOGIN_CACHE_KEY = 'shop_login_cache';
var LOGIN_CACHE_EXPIRE = 24 * 60 * 60 * 1000;
var VERSION_INFO = <?php echo json_encode($version_info); ?>;

function checkLoginCache(){
    var cache = localStorage.getItem(LOGIN_CACHE_KEY);
    if(cache){
        try {
            var data = JSON.parse(cache);
            if(data.expire > Date.now()){
                return data;
            } else {
                localStorage.removeItem(LOGIN_CACHE_KEY);
            }
        } catch(e){
            localStorage.removeItem(LOGIN_CACHE_KEY);
        }
    }
    return null;
}

function saveLoginCache(data){
    var cache = {
        user: data.user || '',
        rmb: data.rmb || 0,
        expire: Date.now() + LOGIN_CACHE_EXPIRE
    };
    localStorage.setItem(LOGIN_CACHE_KEY, JSON.stringify(cache));
}

function clearLoginCache(){
    localStorage.removeItem(LOGIN_CACHE_KEY);
    localStorage.removeItem('shop_token');
    localStorage.removeItem('shop_uid');
    localStorage.removeItem('shop_qq');
}

function updateAvatar(){
    var avatarImg = document.getElementById('userAvatarImg');
    if(!avatarImg) return;
    
    var shopQQ = localStorage.getItem('shop_qq');
    if(shopQQ){
        avatarImg.src = 'https://q4.qlogo.cn/headimg_dl?dst_uin=' + shopQQ + '&spec=100';
    }
}

function showUpgradeModal(){
    var modal = document.getElementById('upgradeModalOverlay');
    if(modal){
        modal.classList.add('show');
        renderAccountSection();
        fetchLatestVersionInfo(true);
    }
}

function fetchLatestVersionInfo(forceRefresh){
    var priceArea = document.getElementById('priceListArea');
    if(priceArea){
        priceArea.innerHTML = '<div style="text-align:center;padding:20px;color:#999;"><i class="ri-loader-4-line" style="font-size:24px;animation:spin 1s linear infinite;"></i><p style="margin-top:10px;">' + _l('upgrade.getting_packages') + '</p></div>';
    }
    
    var xhr = new XMLHttpRequest();
    xhr.timeout = 15000;
    var url = 'ajax.php?act=proxy_version_check';
    if(forceRefresh){
        url += '&force_refresh=1';
    }
    xhr.open('POST', url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4){
            if(xhr.status === 200){
                try {
                    var res = JSON.parse(xhr.responseText);
                    if(res.code == 0 && res.data){
                        VERSION_INFO = res.data;
                        saveVersionToCacheSilent(res.data);
                        renderPriceList();
                    } else {
                        renderPriceList();
                    }
                } catch(e){
                    renderPriceList();
                }
            } else {
                renderPriceList();
            }
        }
    };
    xhr.ontimeout = function() {
        console.log('Fetch version info timeout');
        renderPriceList();
    };
    xhr.onerror = function() {
        console.log('Fetch version info error');
        renderPriceList();
    };
    xhr.send('app_uid=' + APP_UID + '&domain=' + location.hostname);
}

function closeUpgradeModal(){
    var modal = document.getElementById('upgradeModalOverlay');
    if(modal) modal.classList.remove('show');
}

function renderAccountSection(){
    var section = document.getElementById('accountSection');
    if(!section) return;
    var token = localStorage.getItem('shop_token');
    var uid = localStorage.getItem('shop_uid');
    
    if(token && uid){
        fetchUserInfo();
    } else {
        section.innerHTML = '<button class="account-login-btn" onclick="showLoginModal()">' + _l('upgrade.login_auth_account') + '</button>';
    }
}

function fetchUserInfo(){
    var section = document.getElementById('accountSection');
    var token = localStorage.getItem('shop_token');
    var uid = localStorage.getItem('shop_uid');
    
    var cache = checkLoginCache();
    if(cache){
        section.innerHTML = '<div class="account-info"><div><div class="account-user">' + _l('upgrade.account_label') + '<span>' + cache.user + '</span></div><div class="account-balance">' + _l('upgrade.balance_label') + '¥' + cache.rmb + '</div></div></div><div class="account-actions"><button class="btn-logout" onclick="doLogout()">' + _l('upgrade.logout_button') + '</button><button class="btn-switch" onclick="switchAccount()">' + _l('upgrade.switch_account') + '</button></div>';
        document.getElementById('authBalance').textContent = parseFloat(cache.rmb).toFixed(2);
    } else {
        section.innerHTML = '<div style="text-align:center;padding:10px;color:#999;">' + _l('upgrade.getting_user_info') + '</div>';
    }
    
    var xhr = new XMLHttpRequest();
    xhr.timeout = 15000;
    xhr.open('POST', 'ajax.php?act=proxy_get_user_info', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
            try {
                var res = JSON.parse(xhr.responseText);
                if(res.code == 0){
                    saveLoginCache({user: res.data.user || uid, rmb: res.data.rmb || 0});
                    section.innerHTML = '<div class="account-info"><div><div class="account-user">' + _l('upgrade.account_label') + '<span>' + (res.data.user || uid) + '</span></div><div class="account-balance">' + _l('upgrade.balance_label') + '¥' + res.data.rmb + '</div></div></div><div class="account-actions"><button class="btn-logout" onclick="doLogout()">' + _l('upgrade.logout_button') + '</button><button class="btn-switch" onclick="switchAccount()">' + _l('upgrade.switch_account') + '</button></div>';
                    document.getElementById('authBalance').textContent = parseFloat(res.data.rmb).toFixed(2);
                } else {
                    if(!cache) section.innerHTML = '<button class="account-login-btn" onclick="showLoginModal()">' + _l('upgrade.login_auth_account') + '</button>';
                }
            } catch(e){
                if(!cache) section.innerHTML = '<button class="account-login-btn" onclick="showLoginModal()">' + _l('upgrade.login_auth_account') + '</button>';
            }
        }
    };
    xhr.ontimeout = function() {
        console.log('Fetch user info timeout');
        if(!cache) section.innerHTML = '<button class="account-login-btn" onclick="showLoginModal()">' + _l('upgrade.login_auth_account') + '</button>';
    };
    xhr.onerror = function() {
        console.log('Fetch user info error');
        if(!cache) section.innerHTML = '<button class="account-login-btn" onclick="showLoginModal()">' + _l('upgrade.login_auth_account') + '</button>';
    };
    xhr.send('uid=' + uid + '&token=' + token);
}

function doLogout(){
    if(confirm(_l('common.confirm_logout'))){
        clearLoginCache();
        renderAccountSection();
        renderPriceList();
        document.getElementById('authBalance').textContent = '--';
        resetAvatar();
    }
}

function resetAvatar(){
    var avatarImg = document.getElementById('userAvatarImg');
    if(!avatarImg) return;
    var defaultQQ = '<?php echo !empty($conf["kfqq"]) ? $conf["kfqq"] : ""; ?>';
    if(defaultQQ){
        avatarImg.src = 'https://q4.qlogo.cn/headimg_dl?dst_uin=' + defaultQQ + '&spec=100';
    } else {
        avatarImg.src = '../assets/img/user.png';
    }
}

function switchAccount(){
    clearLoginCache();
    showLoginModal();
}

function renderPriceList(){
    var packages = VERSION_INFO.packages || [];
    var html = '';
    
    var isPro = VERSION_INFO.is_pro;
    var versionBadge = document.querySelector('.version-badge');
    if(versionBadge){
        versionBadge.className = 'version-badge ' + (isPro ? 'pro' : 'free');
        versionBadge.innerHTML = '<i class="' + (isPro ? 'ri-vip-crown-fill' : 'ri-user-line') + '"></i><span>' + (isPro ? _l('header.pro_version') : _l('header.free_version')) + '</span>';
    }
    
    var doUpgradeBtn = document.getElementById('doUpgradeBtn');
    if(doUpgradeBtn){
        doUpgradeBtn.textContent = isPro ? _l('upgrade.renew') : _l('upgrade.buy_now');
    }
    
    if(isPro){
        var expireText = VERSION_INFO.expire_time > 0 ? _l('upgrade.valid_until', VERSION_INFO.expire_date) : _l('upgrade.permanent');
        html = '<div class="pkg-card" style="text-align:center;border-color:#52c41a;background:#f6ffed;"><div class="pkg-name" style="color:#52c41a;">✓ ' + _l('upgrade.already_pro') + '</div><div style="font-size:12px;color:#999;margin-top:8px;">' + expireText + '</div></div>';
        
        if(VERSION_INFO.expire_time > 0 && packages.length > 0){
            html += '<div style="font-size:12px;color:#888;margin:12px 0 8px;text-align:center;">— ' + _l('upgrade.renew_extend') + ' —</div>';
            html += packages.map(function(pkg, idx){
                var discount = pkg.price > pkg.sale_price ? Math.round((pkg.price - pkg.sale_price) / pkg.price * 100) : 0;
                return '<div class="pkg-card' + (idx === 0 ? ' active' : '') + '" data-id="' + pkg.id + '" data-price="' + pkg.sale_price + '" onclick="selectPackage(this)">' +
                    (discount > 0 ? '<span class="pkg-tag">' + _l('upgrade.save_percent', discount) + '</span>' : '') +
                    '<div class="pkg-name">' + pkg.name + '</div>' +
                    '<div class="pkg-price"><span class="sale">¥' + pkg.sale_price + '<small>/' + pkg.duration_text + '</small></span>' +
                    (pkg.price > pkg.sale_price ? '<span class="orig">¥' + pkg.price + '</span>' : '') + '</div></div>';
            }).join('');
        }
    } else if(packages.length > 0){
        html = packages.map(function(pkg, idx){
            var discount = pkg.price > pkg.sale_price ? Math.round((pkg.price - pkg.sale_price) / pkg.price * 100) : 0;
            return '<div class="pkg-card' + (idx === 0 ? ' active' : '') + '" data-id="' + pkg.id + '" data-price="' + pkg.sale_price + '" onclick="selectPackage(this)">' +
                (discount > 0 ? '<span class="pkg-tag">' + _l('upgrade.save_percent', discount) + '</span>' : '') +
                '<div class="pkg-name">' + pkg.name + '</div>' +
                '<div class="pkg-price"><span class="sale">¥' + pkg.sale_price + '<small>/' + pkg.duration_text + '</small></span>' +
                (pkg.price > pkg.sale_price ? '<span class="orig">¥' + pkg.price + '</span>' : '') + '</div></div>';
        }).join('');
    } else {
        html = '<div class="pkg-card" style="text-align:center;color:#999;">' + _l('upgrade.no_packages') + '</div>';
    }
    
    document.getElementById('priceListArea').innerHTML = html;
}

function selectPackage(el){
    document.querySelectorAll('.pkg-card').forEach(function(item){ item.classList.remove('active'); });
    el.classList.add('active');
}

function showLoginModal(){
    var loginHtml = '<div style="padding:25px;text-align:center;">' +
        '<h3 style="margin:0 0 20px;color:#333;">' + _l('upgrade.login_auth_account') + '</h3>' +
        '<p style="color:#999;font-size:13px;margin-bottom:20px;">' + _l('upgrade.login_to_buy_desc') + '</p>' +
        '<input type="text" id="loginUser" placeholder="' + _l('common.username') + '" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:4px;margin-bottom:10px;box-sizing:border-box;">' +
        '<input type="password" id="loginPass" placeholder="' + _l('common.password') + '" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:4px;margin-bottom:15px;box-sizing:border-box;">' +
        '<button onclick="doLogin()" style="width:100%;padding:12px;background:linear-gradient(135deg,#faad14 0%,#d48806 100%);color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:15px;">' + _l('login.login_button') + '</button>' +
        '<p style="margin-top:15px;font-size:12px;color:#999;">' + _l('upgrade.no_account_register') + '<a href="https://auth.nvvs.cn" target="_blank" style="color:#1890ff;">' + _l('upgrade.go_register_link') + '</a></p></div>';
    
    var modal = document.createElement('div');
    modal.id = 'loginModal';
    modal.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:100000;display:flex;justify-content:center;align-items:center;';
    modal.innerHTML = '<div style="background:#fff;border-radius:8px;width:350px;position:relative;"><button onclick="closeLoginModal()" style="position:absolute;top:10px;right:10px;background:none;border:none;font-size:20px;cursor:pointer;color:#999;">&times;</button>' + loginHtml + '</div>';
    document.body.appendChild(modal);
    modal.addEventListener('click', function(e){ if(e.target === modal) closeLoginModal(); });
}

function closeLoginModal(){
    var modal = document.getElementById('loginModal');
    if(modal) modal.remove();
}

function doLogin() {
    var user = document.getElementById('loginUser').value;
    var pass = document.getElementById('loginPass').value;
    if (!user || !pass) { alert(_l('common.please_input_credentials')); return; }
    var btn = event.target;
    btn.disabled = true;
    btn.textContent = _l('common.logging_in');
    var xhr = new XMLHttpRequest();
    xhr.timeout = 15000;
    xhr.open('POST', 'ajax.php?act=proxy_login', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            btn.disabled = false;
            btn.textContent = _l('login.login_button');
            if (xhr.status === 200) {
                try {
                    var res = JSON.parse(xhr.responseText);
                    if (res.code == 0) {
                        localStorage.setItem('shop_token', res.data.token);
                        localStorage.setItem('shop_uid', res.data.uid);
                        localStorage.setItem('shop_qq', user);
                        saveLoginCache({user: user, rmb: res.data.rmb});
                        alert(_l('upgrade.login_success_balance', res.data.rmb));
                        closeLoginModal();
                        renderAccountSection();
                        updateAvatar();
                    } else {
                        alert(res.msg || _l('login.login_failed'));
                    }
                } catch (e) { alert(_l('common.parse_error')); }
            } else { alert(_l('common.network_error')); }
        }
    };
    xhr.ontimeout = function() {
        btn.disabled = false;
        btn.textContent = _l('login.login_button');
        alert(_l('common.network_timeout'));
    };
    xhr.onerror = function() {
        btn.disabled = false;
        btn.textContent = _l('login.login_button');
        alert(_l('common.network_error'));
    };
    xhr.send('user=' + encodeURIComponent(user) + '&pass=' + encodeURIComponent(pass) + '&app_uid=' + APP_UID);
}

function doBuy(packageId, contact) {
    var token = localStorage.getItem('shop_token');
    var uid = localStorage.getItem('shop_uid');
    var btn = document.getElementById('doUpgradeBtn');
    btn.disabled = true;
    btn.textContent = _l('common.processing');
    var xhr = new XMLHttpRequest();
    xhr.timeout = 15000;
    xhr.open('POST', 'ajax.php?act=proxy_buy_pro', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            btn.disabled = false;
            btn.textContent = VERSION_INFO.is_pro ? _l('upgrade.renew') : _l('upgrade.buy_now');
            if (xhr.status === 200) {
                try {
                    var res = JSON.parse(xhr.responseText);
                    if (res.code == 0) {
                        var cache = checkLoginCache();
                        if (cache) { saveLoginCache({user: cache.user, rmb: res.data.balance}); }
                        alert(res.msg || _l('message.syncing_auth'));
                        syncVersionInfo();
                    } else { alert(res.msg || _l('common.operation_failed')); }
                } catch (e) { alert(_l('common.parse_error')); }
            } else { alert(_l('common.network_error')); }
        }
    };
    xhr.ontimeout = function() {
        btn.disabled = false;
        btn.textContent = VERSION_INFO.is_pro ? _l('upgrade.renew') : _l('upgrade.buy_now');
        alert(_l('common.network_timeout'));
    };
    xhr.onerror = function() {
        btn.disabled = false;
        btn.textContent = VERSION_INFO.is_pro ? _l('upgrade.renew') : _l('upgrade.buy_now');
        alert(_l('common.network_error'));
    };
    xhr.send('uid=' + uid + '&token=' + token + '&app_uid=' + APP_UID + '&domain=' + location.hostname + '&package_id=' + packageId + '&contact=' + encodeURIComponent(contact));
}

function syncVersionInfo() {
    var xhr = new XMLHttpRequest();
    xhr.timeout = 15000;
    xhr.open('POST', 'ajax.php?act=proxy_version_check', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                var res = JSON.parse(xhr.responseText);
                if (res.code == 0 && res.data) {
                    saveVersionToCache(res.data);
                } else {
                    location.reload();
                }
            } catch (e) {
                location.reload();
            }
        } else if (xhr.readyState === 4) {
            location.reload();
        }
    };
    xhr.ontimeout = function() {
        console.log('Sync version info timeout');
        location.reload();
    };
    xhr.onerror = function() {
        console.log('Sync version info error');
        location.reload();
    };
    xhr.send('app_uid=' + APP_UID + '&domain=' + location.hostname + '&force_refresh=1');
}

function saveVersionToCacheSilent(versionData) {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax.php?act=save_version_info', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.send('version_data=' + encodeURIComponent(JSON.stringify(versionData)));
}

function saveVersionToCache(versionData) {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax.php?act=save_version_info', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            location.reload();
        }
    };
    xhr.send('version_data=' + encodeURIComponent(JSON.stringify(versionData)));
}

document.addEventListener('click', function(e){
    if(e.target.id === 'doUpgradeBtn' || e.target.closest('#doUpgradeBtn')){
        var selectedPkg = document.querySelector('.pkg-card.active');
        if(!selectedPkg || !selectedPkg.dataset.id){ alert(_l('common.please_select_package')); return; }
        var packageId = selectedPkg.dataset.id;
        var price = parseFloat(selectedPkg.dataset.price);
        var contact = document.getElementById('contactInput') ? document.getElementById('contactInput').value : '';
        var token = localStorage.getItem('shop_token');
        var uid = localStorage.getItem('shop_uid');
        if(!token || !uid){ showLoginModal(); return; }
        var actionText = VERSION_INFO.is_pro ? _l('upgrade.renew_pro') : _l('upgrade.buy_pro');
        if(!confirm(_l('upgrade.confirm_purchase', actionText) + '\n\n' + _l('upgrade.price_label', price) + '\n' + _l('upgrade.payment_method_balance') + '\n\n' + _l('upgrade.deduct_notice'))){ return; }
        doBuy(packageId, contact);
    }
    
    if(e.target.id === 'upgradeModalOverlay'){
        closeUpgradeModal();
    }
});

function loadAuthBalance(){
    var token = localStorage.getItem('shop_token');
    var uid = localStorage.getItem('shop_uid');
    var balanceEl = document.getElementById('authBalance');
    if(!balanceEl) return;
    
    if(!token || !uid){
        balanceEl.textContent = '--';
        return;
    }
    
    var cache = checkLoginCache();
    if(cache){
        balanceEl.textContent = parseFloat(cache.rmb).toFixed(2);
    }
    
    var xhr = new XMLHttpRequest();
    xhr.timeout = 15000;
    xhr.open('POST', 'ajax.php?act=proxy_get_user_info', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
            try {
                var res = JSON.parse(xhr.responseText);
                if(res.code == 0){
                    saveLoginCache({user: res.data.user || uid, rmb: res.data.rmb || 0});
                    balanceEl.textContent = parseFloat(res.data.rmb).toFixed(2);
                } else {
                    if(!cache) balanceEl.textContent = '--';
                }
            } catch(e){
                if(!cache) balanceEl.textContent = '--';
            }
        }
    };
    xhr.ontimeout = function() {
        if(!cache) balanceEl.textContent = '--';
        console.log('Balance load timeout');
    };
    xhr.onerror = function() {
        if(!cache) balanceEl.textContent = '--';
        console.log('Balance load error');
    };
    xhr.send('uid=' + uid + '&token=' + token);
}
</script>

<div class="upgrade-modal-overlay" id="upgradeModalOverlay">
    <div class="upgrade-box">
        <div class="upgrade-header">
            <button class="upgrade-close" onclick="closeUpgradeModal()">&times;</button>
            <h3><?php echo _elang('upgrade.upgrade_pro'); ?></h3>
            <p><?php echo _elang('upgrade.unlock_all_features'); ?></p>
        </div>
        <div class="upgrade-body">
            <div class="upgrade-left">
                <h4><?php echo _elang('upgrade.pro_benefits'); ?></h4>
                <ul class="feature-list">
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.data_screen_display'); ?></li>
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.batch_settle_func'); ?></li>
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.split_rule_config'); ?></li>
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.channel_polling_func'); ?></li>
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.cs_workbench_func'); ?></li>
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.entry_management_func'); ?></li>
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.risk_detection_config'); ?></li>
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.cron_task_config'); ?></li>
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.create_redpack_func'); ?></li>
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.data_cleaning_func'); ?></li>
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.remove_logo'); ?></li>
                    <li><span class="check-icon">✓</span> <?php echo _elang('upgrade.dedicated_support'); ?></li>
                </ul>
            </div>
            <div class="upgrade-right">
                <div class="account-section" id="accountSection"></div>
                <div class="price-section">
                    <div class="price-label"><?php echo _elang('upgrade.select_package'); ?></div>
                    <div id="priceListArea"></div>
                </div>
                <div class="info-section">
                    <div class="info-label"><?php echo _elang('upgrade.auth_domain_label'); ?></div>
                    <div class="info-value"><?php echo function_exists('get_current_domain') ? get_current_domain() : (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '-'); ?></div>
                </div>
                <div class="info-section">
                    <div class="info-label"><?php echo _elang('upgrade.payment_method_label'); ?></div>
                    <div class="pay-tabs">
                        <div class="pay-tab active"><?php echo _elang('upgrade.balance_payment'); ?></div>
                    </div>
                </div>
                <input type="text" class="contact-input" placeholder="<?php echo _elang('upgrade.contact_optional'); ?>" id="contactInput">
                <button class="btn-upgrade" id="doUpgradeBtn"><?php echo $is_pro ? _elang('upgrade.renew') : _elang('upgrade.buy_now'); ?></button>
            </div>
        </div>
    </div>
</div>

<style>
.upgrade-modal-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:99999;display:none;justify-content:center;align-items:center;}
.upgrade-modal-overlay.show{display:flex;}
.upgrade-box{width:680px;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.2);}
.upgrade-header{background:linear-gradient(135deg,#0a0a0a 0%,#1a1a1a 40%,#2d2d2d 70%,#3d3d3d 100%);padding:24px 30px;position:relative;overflow:hidden;}
.upgrade-header::before{content:'';position:absolute;top:0;left:0;right:0;bottom:0;background:linear-gradient(135deg,rgba(212,175,55,0.15) 0%,rgba(184,134,11,0.1) 50%,rgba(218,165,32,0.2) 100%);pointer-events:none;}
.upgrade-header h3{margin:0 0 6px;font-size:20px;color:#d4af37;font-weight:600;position:relative;z-index:1;}
.upgrade-header p{margin:0;font-size:13px;color:rgba(212,175,55,0.7);position:relative;z-index:1;}
.upgrade-close{position:absolute;top:16px;right:16px;width:28px;height:28px;border-radius:50%;background:rgba(212,175,55,0.1);border:none;color:rgba(212,175,55,0.6);font-size:18px;cursor:pointer;z-index:1;}
.upgrade-close:hover{background:rgba(212,175,55,0.2);color:#d4af37;}
.upgrade-body{display:flex;padding:24px 30px;gap:30px;}
.upgrade-left{flex:1;}
.upgrade-left h4{margin:0 0 16px;font-size:14px;color:#333;font-weight:600;}
.feature-list{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(2,1fr);gap:8px;}
.feature-list li{display:flex;align-items:center;gap:8px;font-size:13px;color:#555;padding:8px 0;}
.check-icon{color:#52c41a;font-weight:bold;font-size:14px;}
.upgrade-right{width:240px;}
.price-section{margin-bottom:16px;}
.price-label,.info-label{font-size:12px;color:#888;margin-bottom:8px;}
.info-section{margin-bottom:14px;}
.info-value{background:#f8f8f8;padding:10px 12px;border-radius:6px;font-size:13px;color:#333;}
.pay-tabs{display:flex;gap:8px;}
.pay-tab{flex:1;padding:8px;text-align:center;background:#f8f8f8;border-radius:6px;font-size:12px;color:#666;cursor:pointer;}
.pay-tab.active{background:#fff3e0;color:#faad14;border:1px solid #ffd591;}
.contact-input{width:100%;padding:10px 12px;border:1px solid #e8e8e8;border-radius:6px;font-size:13px;margin-bottom:14px;box-sizing:border-box;}
.contact-input:focus{outline:none;border-color:#faad14;}
.btn-upgrade{width:100%;padding:12px;background:linear-gradient(135deg,#faad14 0%,#d48806 100%);color:#fff;border:none;border-radius:6px;font-size:14px;font-weight:600;cursor:pointer;}
.btn-upgrade:hover{opacity:0.9;}
.pkg-card{padding:12px;border:1px solid #e8e8e8;border-radius:8px;cursor:pointer;margin-bottom:8px;transition:all 0.2s;position:relative;}
.pkg-card:hover{border-color:#faad14;}
.pkg-card.active{border-color:#faad14;background:#fffbf0;}
.pkg-card .pkg-name{font-size:13px;color:#333;margin-bottom:4px;}
.pkg-card .pkg-price{display:flex;align-items:baseline;gap:6px;}
.pkg-card .pkg-price .sale{font-size:18px;font-weight:600;color:#faad14;}
.pkg-card .pkg-price .sale small{font-size:11px;font-weight:400;color:#999;}
.pkg-card .pkg-price .orig{font-size:12px;color:#bbb;text-decoration:line-through;}
.pkg-card .pkg-tag{position:absolute;top:-6px;right:8px;background:#ff4d4f;color:#fff;font-size:10px;padding:2px 6px;border-radius:8px;}
.account-section{background:#f8f8f8;border-radius:8px;padding:12px;margin-bottom:14px;}
.account-info{display:flex;justify-content:space-between;align-items:center;}
.account-user{font-size:13px;color:#333;}
.account-user span{color:#faad14;font-weight:600;}
.account-balance{font-size:12px;color:#666;margin-top:4px;}
.account-actions{display:flex;gap:8px;margin-top:10px;}
.btn-logout{flex:1;padding:6px;background:#fff;border:1px solid #ddd;border-radius:4px;font-size:12px;color:#666;cursor:pointer;}
.btn-logout:hover{border-color:#faad14;color:#faad14;}
.btn-switch{flex:1;padding:6px;background:#fff;border:1px solid #faad14;border-radius:4px;font-size:12px;color:#faad14;cursor:pointer;}
.btn-switch:hover{background:#fff3e0;}
.account-login-btn{width:100%;padding:10px;background:linear-gradient(135deg,#faad14 0%,#d48806 100%);color:#fff;border:none;border-radius:6px;font-size:13px;cursor:pointer;}
.account-login-btn:hover{opacity:0.9;}
</style>

<div id="aiAssistantWidget" style="display:none;">
    <div class="ai-fab-button" id="aiFabButton" onclick="toggleAiChat()">
        <div class="ai-fab-icon">
            <img src="assets/deepseek.svg" width="28" height="28" alt="AI助手" style="filter:brightness(0) invert(1);">
        </div>
        <div class="ai-fab-pulse"></div>
    </div>
    
    <div class="ai-chat-window" id="aiChatWindow">
        <div class="ai-chat-header">
            <div class="ai-chat-title">
                <div class="ai-avatar">
                    <img src="assets/deepseek.svg" width="24" height="24" alt="AI助手" style="filter:brightness(0) invert(1);">
                </div>
                <div class="ai-title-text">
                    <span class="ai-name">AI助手</span>
                    <span class="ai-status">智能数据分析助手</span>
                </div>
            </div>
            <div class="ai-chat-actions">
                <button class="ai-action-btn" onclick="clearAiChat()" title="清空对话">
                    <i class="ri-delete-bin-line"></i>
                </button>
                <button class="ai-action-btn" onclick="toggleAiChat()" title="关闭">
                    <i class="ri-close-line"></i>
                </button>
            </div>
        </div>
        
        <div class="ai-chat-messages" id="aiChatMessages">
            <div class="ai-welcome">
                <div class="ai-welcome-icon">
                    <img src="assets/deepseek.svg" width="32" height="32" alt="AI助手" style="filter:brightness(0) invert(1);">
                </div>
                <div class="ai-welcome-title">你好，我是 AI助手</div>
                <div class="ai-welcome-desc">我可以帮你分析营业额、订单趋势、商户数据等系统信息</div>
                <div class="ai-quick-questions">
                    <div class="ai-quick-btn" onclick="sendQuickQuestion('今天的营业额是多少？')">今日营业额</div>
                    <div class="ai-quick-btn" onclick="sendQuickQuestion('分析一下本周的订单趋势')">订单趋势</div>
                    <div class="ai-quick-btn" onclick="sendQuickQuestion('待处理的结算有多少？')">结算情况</div>
                    <div class="ai-quick-btn" onclick="sendQuickQuestion('今天新增了多少商户？')">商户统计</div>
                </div>
            </div>
        </div>
        
        <div class="ai-chat-input-area">
            <div class="ai-input-wrapper">
                <input type="text" id="aiChatInput" placeholder="输入你的问题..." onkeypress="handleAiInputKeypress(event)">
                <button class="ai-send-btn" id="aiSendBtn" onclick="sendAiMessage()">
                    <i class="ri-send-plane-fill"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.ai-fab-button{position:fixed;right:24px;bottom:24px;width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#409EFF 0%,#66b1ff 100%);box-shadow:0 4px 20px rgba(64,158,255,0.4);cursor:pointer;z-index:9998;display:flex;align-items:center;justify-content:center;transition:all 0.3s cubic-bezier(0.4,0,0.2,1);}
.ai-fab-button:hover{transform:scale(1.1);box-shadow:0 6px 28px rgba(64,158,255,0.5);}
.ai-fab-button.active{transform:rotate(180deg);}
.ai-fab-icon{color:#fff;font-size:24px;transition:transform 0.3s;}
.ai-fab-pulse{position:absolute;width:100%;height:100%;border-radius:50%;background:rgba(64,158,255,0.4);animation:aiPulse 2s infinite;}
@keyframes aiPulse{0%{transform:scale(1);opacity:0.5;}50%{transform:scale(1.2);opacity:0;}100%{transform:scale(1);opacity:0;}}
.ai-chat-window{position:fixed;right:24px;bottom:96px;width:380px;height:520px;background:var(--white);border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,0.15);z-index:9997;display:none;flex-direction:column;overflow:hidden;border:1px solid var(--border-lighter);animation:aiSlideIn 0.3s ease;}
.ai-chat-window.show{display:flex;}
@keyframes aiSlideIn{from{opacity:0;transform:translateY(20px) scale(0.95);}to{opacity:1;transform:translateY(0) scale(1);}}
.ai-chat-header{display:flex;align-items:center;justify-content:space-between;padding:14px 16px;background:linear-gradient(135deg,#409EFF 0%,#66b1ff 100%);color:#fff;}
.ai-chat-title{display:flex;align-items:center;gap:12px;}
.ai-avatar{width:36px;height:36px;background:rgba(255,255,255,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:20px;}
.ai-title-text{display:flex;flex-direction:column;}
.ai-name{font-size:15px;font-weight:600;}
.ai-status{font-size:11px;opacity:0.85;}
.ai-chat-actions{display:flex;gap:8px;}
.ai-action-btn{width:28px;height:28px;border-radius:6px;background:rgba(255,255,255,0.15);border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;}
.ai-action-btn:hover{background:rgba(255,255,255,0.25);}
.ai-chat-messages{flex:1;padding:16px;overflow-y:auto;background:var(--fill-light);}
.ai-welcome{text-align:center;padding:20px;}
.ai-welcome-icon{width:56px;height:56px;margin:0 auto 12px;background:linear-gradient(135deg,#409EFF 0%,#66b1ff 100%);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:28px;color:#fff;}
.ai-welcome-title{font-size:16px;font-weight:600;color:var(--text-primary);margin-bottom:6px;}
.ai-welcome-desc{font-size:13px;color:var(--text-secondary);margin-bottom:16px;}
.ai-quick-questions{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;}
.ai-quick-btn{padding:6px 12px;background:var(--white);border:1px solid var(--border-color);border-radius:6px;font-size:12px;color:var(--text-regular);cursor:pointer;transition:all 0.2s;}
.ai-quick-btn:hover{border-color:var(--primary-color);color:var(--primary-color);background:rgba(64,158,255,0.05);}
.ai-message{display:flex;gap:10px;margin-bottom:12px;animation:aiMsgIn 0.3s ease;}
@keyframes aiMsgIn{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
.ai-message.user{flex-direction:row-reverse;}
.ai-msg-avatar{width:28px;height:28px;border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:14px;}
.ai-message.assistant .ai-msg-avatar{background:linear-gradient(135deg,#409EFF 0%,#66b1ff 100%);color:#fff;}
.ai-message.user .ai-msg-avatar{background:var(--primary-color);color:#fff;}
.ai-msg-content{max-width:80%;padding:10px 14px;border-radius:8px;font-size:13px;line-height:1.6;}
.ai-message.assistant .ai-msg-content{background:var(--white);color:var(--text-primary);border:1px solid var(--border-lighter);}
.ai-message.user .ai-msg-content{background:linear-gradient(135deg,#409EFF 0%,#66b1ff 100%);color:#fff;}
.ai-msg-content pre{background:rgba(0,0,0,0.05);padding:8px;border-radius:6px;overflow-x:auto;font-size:12px;margin:8px 0;}
.ai-msg-content code{background:rgba(0,0,0,0.05);padding:2px 6px;border-radius:4px;font-size:12px;}
.ai-message.user .ai-msg-content pre,.ai-message.user .ai-msg-content code{background:rgba(255,255,255,0.2);}
.ai-typing{display:flex;gap:4px;padding:10px 14px;background:var(--white);border-radius:8px;border:1px solid var(--border-lighter);width:fit-content;}
.ai-typing span{width:6px;height:6px;background:var(--text-placeholder);border-radius:50%;animation:aiTyping 1.4s infinite;}
.ai-typing span:nth-child(2){animation-delay:0.2s;}
.ai-typing span:nth-child(3){animation-delay:0.4s;}
@keyframes aiTyping{0%,60%,100%{transform:translateY(0);}30%{transform:translateY(-4px);}}
.ai-chat-input-area{padding:12px 16px;background:var(--white);border-top:1px solid var(--border-lighter);}
.ai-input-wrapper{display:flex;gap:8px;align-items:center;}
#aiChatInput{flex:1;height:36px;padding:0 12px;border:1px solid var(--border-color);border-radius:8px;font-size:13px;outline:none;transition:all 0.2s;background:var(--fill-blank);}
#aiChatInput:focus{border-color:var(--primary-color);box-shadow:0 0 0 2px rgba(64,158,255,0.1);background:var(--white);}
.ai-send-btn{width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,#409EFF 0%,#66b1ff 100%);border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;}
.ai-send-btn:hover{transform:scale(1.05);}
.ai-send-btn:disabled{opacity:0.5;cursor:not-allowed;}
body.dark-mode .ai-chat-window{background:var(--white);}
body.dark-mode .ai-chat-messages{background:var(--fill-blank);}
body.dark-mode .ai-message.assistant .ai-msg-content{background:var(--fill-light);border-color:var(--border-lighter);}
body.dark-mode .ai-typing{background:var(--fill-light);border-color:var(--border-lighter);}
body.dark-mode #aiChatInput{background:var(--fill-blank);border-color:var(--border-color);color:var(--text-primary);}
@media(max-width:480px){.ai-chat-window{right:12px;left:12px;width:auto;bottom:80px;height:calc(100vh - 160px);}.ai-fab-button{right:16px;bottom:16px;}}
</style>

<script>
var aiIsLoading = false;
var aiProviderConfig = {
    provider: 'deepseek',
    name: 'DeepSeek',
    icon: 'assets/deepseek.svg'
};

var aiProviderNames = {
    'deepseek': 'DeepSeek',
    'openai': 'OpenAI',
    'claude': 'Claude',
    'wenxin': '文心一言',
    'qwen': '通义千问',
    'zhipu': '智谱AI',
    'kimi': 'Kimi',
    'custom': 'AI助手'
};

function initAiAssistant(){
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'ajax_ai.php?act=get_config', true);
    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
            try {
                var res = JSON.parse(xhr.responseText);
                if(res.code === 0 && res.data && res.data.enable){
                    aiProviderConfig.provider = res.data.provider || 'deepseek';
                    aiProviderConfig.name = aiProviderNames[aiProviderConfig.provider] || 'AI助手';
                    aiProviderConfig.icon = 'assets/' + aiProviderConfig.provider + '.svg';
                    updateAiProviderUI();
                    document.getElementById('aiAssistantWidget').style.display = 'block';
                }
            } catch(e) {}
        }
    };
    xhr.send();
}

function updateAiProviderUI(){
    var icon = aiProviderConfig.icon;
    var name = aiProviderConfig.name;
    
    var fabIcon = document.querySelector('#aiFabButton .ai-fab-icon img');
    if(fabIcon) { fabIcon.src = icon; fabIcon.alt = name; }
    
    var headerAvatar = document.querySelector('.ai-chat-header .ai-avatar img');
    if(headerAvatar) { headerAvatar.src = icon; headerAvatar.alt = name; }
    
    var headerName = document.querySelector('.ai-chat-header .ai-name');
    if(headerName) headerName.textContent = name;
    
    var welcomeIcon = document.querySelector('.ai-welcome-icon img');
    if(welcomeIcon) { welcomeIcon.src = icon; welcomeIcon.alt = name; }
    
    var welcomeTitle = document.querySelector('.ai-welcome-title');
    if(welcomeTitle) welcomeTitle.textContent = '你好，我是 ' + name;
}

function toggleAiChat(){
    var btn = document.getElementById('aiFabButton');
    var win = document.getElementById('aiChatWindow');
    btn.classList.toggle('active');
    win.classList.toggle('show');
    if(win.classList.contains('show')){
        document.getElementById('aiChatInput').focus();
    }
}

function sendQuickQuestion(question){
    document.getElementById('aiChatInput').value = question;
    sendAiMessage();
}

function handleAiInputKeypress(e){
    if(e.key === 'Enter' && !e.shiftKey){
        e.preventDefault();
        sendAiMessage();
    }
}

function sendAiMessage(){
    var input = document.getElementById('aiChatInput');
    var message = input.value.trim();
    if(!message || aiIsLoading) return;
    
    input.value = '';
    
    addAiMessage('user', message);
    showAiTyping();
    
    aiIsLoading = true;
    document.getElementById('aiSendBtn').disabled = true;
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax_ai.php?act=chat', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4){
            aiIsLoading = false;
            document.getElementById('aiSendBtn').disabled = false;
            hideAiTyping();
            
            if(xhr.status === 200){
                try {
                    var res = JSON.parse(xhr.responseText);
                    if(res.code === 0){
                        addAiMessage('assistant', res.data.content);
                    } else {
                        addAiMessage('assistant', '抱歉，出现错误：' + (res.msg || '未知错误'));
                    }
                } catch(e){
                    addAiMessage('assistant', '抱歉，响应解析失败，请稍后重试。');
                }
            } else {
                addAiMessage('assistant', '抱歉，网络请求失败，请检查网络连接。');
            }
        }
    };
    xhr.send('message=' + encodeURIComponent(message));
}

function addAiMessage(role, content){
    var container = document.getElementById('aiChatMessages');
    var welcome = container.querySelector('.ai-welcome');
    if(welcome) welcome.remove();
    
    var msgDiv = document.createElement('div');
    msgDiv.className = 'ai-message ' + role;
    
    var avatar = document.createElement('div');
    avatar.className = 'ai-msg-avatar';
    avatar.innerHTML = role === 'user' ? '<i class="ri-user-line"></i>' : '<img src="' + aiProviderConfig.icon + '" width="18" height="18" alt="' + aiProviderConfig.name + '" style="filter:brightness(0) invert(1);">';
    
    var contentDiv = document.createElement('div');
    contentDiv.className = 'ai-msg-content';
    contentDiv.innerHTML = formatAiContent(content);
    
    msgDiv.appendChild(avatar);
    msgDiv.appendChild(contentDiv);
    container.appendChild(msgDiv);
    
    container.scrollTop = container.scrollHeight;
}

function formatAiContent(content){
    content = content.replace(/```(\w*)\n?([\s\S]*?)```/g, function(match, lang, code){
        return '<pre><code>' + code.trim() + '</code></pre>';
    });
    content = content.replace(/`([^`]+)`/g, '<code>$1</code>');
    content = content.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
    content = content.replace(/\n/g, '<br>');
    return content;
}

function showAiTyping(){
    var container = document.getElementById('aiChatMessages');
    var typingDiv = document.createElement('div');
    typingDiv.className = 'ai-message assistant';
    typingDiv.id = 'aiTypingIndicator';
    typingDiv.innerHTML = '<div class="ai-msg-avatar"><img src="' + aiProviderConfig.icon + '" width="18" height="18" alt="' + aiProviderConfig.name + '" style="filter:brightness(0) invert(1);"></div><div class="ai-typing"><span></span><span></span><span></span></div>';
    container.appendChild(typingDiv);
    container.scrollTop = container.scrollHeight;
}

function hideAiTyping(){
    var typing = document.getElementById('aiTypingIndicator');
    if(typing) typing.remove();
}

function clearAiChat(){
    var container = document.getElementById('aiChatMessages');
    container.innerHTML = '<div class="ai-welcome">' +
        '<div class="ai-welcome-icon"><img src="' + aiProviderConfig.icon + '" width="32" height="32" alt="' + aiProviderConfig.name + '" style="filter:brightness(0) invert(1);"></div>' +
        '<div class="ai-welcome-title">你好，我是 ' + aiProviderConfig.name + '</div>' +
        '<div class="ai-welcome-desc">我可以帮你分析营业额、订单趋势、商户数据等系统信息</div>' +
        '<div class="ai-quick-questions">' +
        '<div class="ai-quick-btn" onclick="sendQuickQuestion(\'今天的营业额是多少？\')">今日营业额</div>' +
        '<div class="ai-quick-btn" onclick="sendQuickQuestion(\'分析一下本周的订单趋势\')">订单趋势</div>' +
        '<div class="ai-quick-btn" onclick="sendQuickQuestion(\'待处理的结算有多少？\')">结算情况</div>' +
        '<div class="ai-quick-btn" onclick="sendQuickQuestion(\'今天新增了多少商户？\')">商户统计</div>' +
        '</div></div>';
}

document.addEventListener('DOMContentLoaded', function(){
    initAiAssistant();
});
</script>
</body>
</html>
