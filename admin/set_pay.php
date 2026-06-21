<?php
include("../includes/common.php");
$title=_elang('menu.payment_config');
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();
$alipay_channel = $DB->getAll("SELECT * FROM pre_channel WHERE plugin='alipay' OR plugin='alipaysl' OR plugin='alipayd'");
?>
<style>
.settings-container {padding: 24px; max-width: 1400px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
.section-divider {border-top: 1px solid #f0f0f0; padding-top: 16px; margin: 20px 0 16px;}
.section-divider h4 {color: #409EFF; font-size: 15px; margin: 0;}
</style>
<div class="settings-container">
<div id="pay-settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title"><?php echo _elang('settings.basic_config'); ?></h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
    <div class="form-row">
	<div class="form-group">
	  <label class="control-label"><?php echo _elang('settings.max_pay_amount'); ?></label>
	  <input type="text" name="pay_maxmoney" value="<?php echo $conf['pay_maxmoney']; ?>" class="form-control"/>
	</div>
	<div class="form-group">
	  <label class="control-label"><?php echo _elang('settings.min_pay_amount'); ?></label>
	  <input type="text" name="pay_minmoney" value="<?php echo $conf['pay_minmoney']; ?>" class="form-control"/>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label"><?php echo _elang('settings.product_block_keywords'); ?></label>
	  <input type="text" name="blockname" value="<?php echo $conf['blockname']; ?>" class="form-control"/>
	  <div class="form-tip"><?php echo _elang('settings.product_block_keywords_tip'); ?></div>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label"><?php echo _elang('settings.product_block_display'); ?></label>
	  <input type="text" name="blockalert" value="<?php echo $conf['blockalert']; ?>" class="form-control" placeholder="<?php echo _elang('settings.product_block_display_placeholder'); ?>"/>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label"><?php echo _elang('settings.product_name_custom'); ?></label>
	  <input type="text" name="ordername" value="<?php echo $conf['ordername']; ?>" class="form-control" placeholder="<?php echo _elang('settings.default_use_original'); ?>"/>
	  <div class="form-tip"><?php echo _elang('settings.product_name_custom_tip'); ?></div>
	</div>
	<div class="form-group">
	  <label class="control-label"><?php echo _elang('settings.scan_page_hide_product_name'); ?></label>
	  <select class="form-control" name="pageordername" default="<?php echo $conf['pageordername']?>"><option value="0"><?php echo _elang('settings.no'); ?></option><option value="1"><?php echo _elang('settings.yes'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label"><?php echo _elang('settings.callback_remove_product_name'); ?></label>
	  <select class="form-control" name="notifyordername" default="<?php echo $conf['notifyordername']?>"><option value="0"><?php echo _elang('settings.no'); ?></option><option value="1"><?php echo _elang('settings.yes'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label"><?php echo _elang('settings.no_qq_block_payment'); ?></label>
	  <select class="form-control" name="forceqq" default="<?php echo $conf['forceqq']?>"><option value="0"><?php echo _elang('settings.no'); ?></option><option value="1"><?php echo _elang('settings.yes'); ?></option></select>
	</div>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="<?php echo _elang('settings.save_settings'); ?>" class="btn btn-primary"/>
	</div>
  </form>
</div>
</div>
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title"><?php echo _elang('settings.multi_domain_config'); ?></h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
    <div class="form-row">
	<div class="form-group form-group-full">
	  <label class="control-label"><?php echo _elang('settings.site_url_alipay'); ?></label>
	  <input type="text" name="localurl_alipay" value="<?php echo $conf['localurl_alipay']; ?>" class="form-control" placeholder="<?php echo _elang('settings.leave_empty_default_current'); ?>"/>
	  <div class="form-tip"><?php echo _elang('settings.site_url_alipay_tip'); ?></div>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label"><?php echo _elang('settings.site_url_wechat'); ?></label>
	  <input type="text" name="localurl_wxpay" value="<?php echo $conf['localurl_wxpay']; ?>" class="form-control" placeholder="<?php echo _elang('settings.leave_empty_default_current'); ?>"/>
	  <div class="form-tip"><?php echo _elang('settings.site_url_wechat_tip'); ?></div>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label"><?php echo _elang('settings.wechat_mini_pay_path'); ?></label>
	  <input type="text" name="wxminipay_path" value="<?php echo $conf['wxminipay_path']; ?>" class="form-control" placeholder="留空默认为pages/pay/pay"/>
	</div>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="<?php echo _elang('settings.save_settings'); ?>" class="btn btn-primary"/>
	</div>
  </form>
</div>
</div>
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title"><?php echo _elang('settings.amount_random_config'); ?></h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
    <div class="form-row">
	<div class="form-group">
	  <label class="control-label"><?php echo _elang('settings.amount_random_start'); ?></label>
	  <input type="text" name="pay_payaddstart" value="<?php echo $conf['pay_payaddstart']; ?>" class="form-control" placeholder="<?php echo _elang('settings.order_full_amount_random'); ?>"/>
	</div>
	<div class="form-group">
	  <label class="control-label"><?php echo _elang('settings.min_pay_amount'); ?></label>
	  <input type="text" name="pay_payaddmin" value="<?php echo $conf['pay_payaddmin']; ?>" class="form-control" placeholder="负数为减少"/>
	</div>
	<div class="form-group">
	  <label class="control-label"><?php echo _elang('settings.max_pay_amount'); ?></label>
	  <input type="text" name="pay_payaddmax" value="<?php echo $conf['pay_payaddmax']; ?>" class="form-control" placeholder="负数为减少"/>
	</div>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="<?php echo _elang('settings.save_settings'); ?>" class="btn btn-primary"/>
	</div>
  </form>
</div>
</div>
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title"><?php echo _elang('menu.payment_config'); ?></h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
    <div class="form-row">
	<div class="form-group">
	  <label class="control-label">支付宝电脑网站支付使用扫码模式</label>
	  <select class="form-control" name="alipay_paymode" default="<?php echo $conf['alipay_paymode']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	  <div class="form-tip">开启后，如果使用支付宝"电脑网站支付"，则直接显示二维码</div>
	</div>
	<div class="form-group">
	  <label class="control-label">支付宝直付通&微信收付通结算时间</label>
	  <select class="form-control" name="direct_settle_time" default="<?php echo $conf['direct_settle_time']?>"><option value="0">支付后立即结算</option><option value="1">支付后延迟24小时结算</option></select>
	  <div class="form-tip">如设置延迟结算，需定时访问计划任务里面的url才可以结算</div>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label">支付宝扫码链接替换地址</label>
	  <input type="text" name="alipay_qrcode_url" value="<?php echo $conf['alipay_qrcode_url']; ?>" class="form-control" placeholder="留空则不进行替换"/>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label">微信扫码链接替换地址</label>
	  <input type="text" name="wxpay_qrcode_url" value="<?php echo $conf['wxpay_qrcode_url']; ?>" class="form-control" placeholder="留空则不进行替换"/>
	</div>
	<div class="form-group">
	  <label class="control-label">黑名单支付订单后操作</label>
	  <select class="form-control" name="black_payact" default="<?php echo $conf['black_payact']?>"><option value="0">无</option><option value="1">订单不回调</option></select>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label">支付宝&微信分账描述</label>
	  <input type="text" name="profits_desc" value="<?php echo $conf['profits_desc']; ?>" class="form-control" placeholder="默认为空"/>
	</div>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="<?php echo _elang('settings.save_settings'); ?>" class="btn btn-primary"/>
	</div>
  </form>
</div>
</div>
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">支付宝快捷登录相关设置</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
    <div class="form-row">
	<div class="form-group form-group-full">
	  <label class="control-label">网页快捷登录通道</label>
	  <select class="form-control" name="alipay_web_login" default="<?php echo $conf['alipay_web_login']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><?php foreach($alipay_channel as $channel){echo '<option value="'.$channel['id'].'">'.$channel['name'].'</option>';} ?></select>
	  <div class="form-tip">用于非支付宝官方插件的生活号支付时使用。需在支付宝应用内配置<b>授权回调地址</b></div>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label">支付宝官方插件也用上述通道登录</label>
	  <select class="form-control" name="alipay_web_login_all" default="<?php echo $conf['alipay_web_login_all']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label">支付宝小程序通道</label>
	  <select class="form-control" name="alipay_mini_login" default="<?php echo $conf['alipay_mini_login']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><?php foreach($alipay_channel as $channel){echo '<option value="'.$channel['id'].'">'.$channel['name'].'</option>';} ?></select>
	</div>
	<div class="form-group">
	  <label class="control-label">支付宝手机网站支付前快捷登录</label>
	  <select class="form-control" name="alipay_wappaylogin" default="<?php echo $conf['alipay_wappaylogin']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">支付宝当面付支付前快捷登录</label>
	  <select class="form-control" name="alipay_qrpaylogin" default="<?php echo $conf['alipay_qrpaylogin']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">支付宝快捷登录获取用户手机号</label>
	  <select class="form-control" name="alipay_getmobile" default="<?php echo $conf['alipay_getmobile']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">支付宝加密AES密钥</label>
	  <input type="text" name="alipay_aes_key" value="<?php echo $conf['alipay_aes_key']; ?>" class="form-control" placeholder="在支付宝应用-接口内容加密方式配置"/>
	</div>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="<?php echo _elang('settings.save_settings'); ?>" class="btn btn-primary"/>
	</div>
  </form>
</div>
</div>
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">商户支付功能设置</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
    <div class="form-row">
	<div class="form-group">
	  <label class="control-label">开启余额充值</label>
	  <select class="form-control" name="recharge" default="<?php echo $conf['recharge']?>"><option value="1"><?php echo _elang('settings.open'); ?></option><option value="0"><?php echo _elang('settings.close'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">注册/充值/购买会员收款商户ID</label>
	  <input type="text" name="reg_pay_uid" value="<?php echo $conf['reg_pay_uid']; ?>" class="form-control" placeholder="<?php echo _elang('settings.fill_merchant_uid'); ?>"/>
	</div>
	<div class="form-group">
	  <label class="control-label">开启聚合收款码</label>
	  <select class="form-control" name="onecode" default="<?php echo $conf['onecode']?>"><option value="1"><?php echo _elang('settings.open'); ?></option><option value="0"><?php echo _elang('settings.close'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">开启授权支付域名添加</label>
	  <select class="form-control" name="pay_domain_open" default="<?php echo $conf['pay_domain_open']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">未授权支付域名禁止支付</label>
	  <select class="form-control" name="pay_domain_forbid" default="<?php echo $conf['pay_domain_forbid']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">开启商户后台自助退款</label>
	  <select class="form-control" name="user_refund" default="<?php echo $conf['user_refund']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">订单退款手续费承担方</label>
	  <select class="form-control" name="refund_fee_type" default="<?php echo $conf['refund_fee_type']?>"><option value="0">平台（默认）</option><option value="1">商户</option></select>
	</div>
	</div>
	<div class="section-divider"><h4>手续费设置</h4></div>
	<div class="form-row">
	<div class="form-group">
	  <label class="control-label">手续费低于多少元时</label>
	  <div class="input-group"><input type="text" name="payfee_lessthan" value="<?php echo $conf['payfee_lessthan']; ?>" class="form-control" placeholder="手续费低于"/><span class="input-group-addon">元</span></div>
	</div>
	<div class="form-group">
	  <label class="control-label">最低扣除多少元</label>
	  <div class="input-group"><input type="text" name="payfee_mincost" value="<?php echo $conf['payfee_mincost']; ?>" class="form-control" placeholder="最低扣除"/><span class="input-group-addon">元</span></div>
	</div>
	</div>
	<div class="section-divider"><h4>邀请返现</h4></div>
	<div class="form-row">
	<?php if(class_exists('\\lib\\Applyments\\CommUtil')){?><div class="form-group">
	  <label class="control-label">开启商户后台添加分账规则（仅进件商户）</label>
	  <select class="form-control" name="user_profitsharing" default="<?php echo $conf['user_profitsharing']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div><?php }?>
	<div class="form-group">
	  <label class="control-label">邀请返现功能</label>
	  <select class="form-control" name="invite_open" default="<?php echo $conf['invite_open']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">邀请分成比例计算类型</label>
	  <select class="form-control" name="invite_order_type" default="<?php echo $conf['invite_order_type']?>"><option value="0">按订单金额（默认）</option><option value="1">按手续费金额</option><option value="2">按手续费利润</option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">邀请分成比例</label>
	  <div class="input-group"><input type="text" name="invite_rate" value="<?php echo $conf['invite_rate']; ?>" class="form-control"/><span class="input-group-addon">%</span></div>
	</div>
	<div class="form-group">
	  <label class="control-label">邀请返现不能超过订单手续费</label>
	  <select class="form-control" name="invite_order_fee" default="<?php echo $conf['invite_order_fee']?>"><option value="0">是（默认）</option><option value="1">否</option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">邀请返现分成时机</label>
	  <select class="form-control" name="invite_mode" default="<?php echo $conf['invite_mode']?>"><option value="0">每笔订单立即返现（默认）</option><option value="1">每日0点定时返现</option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">购买会员邀请分成比例</label>
	  <div class="input-group"><input type="text" name="invite_groupbuy_rate" value="<?php echo $conf['invite_groupbuy_rate']; ?>" class="form-control" placeholder="留空为不分成"/><span class="input-group-addon">%</span></div>
	</div>
	<?php if(class_exists('\\lib\\Applyments\\CommUtil')){?><div class="form-group">
	  <label class="control-label">进件邀请分成比例</label>
	  <div class="input-group"><input type="text" name="invite_apply_rate" value="<?php echo $conf['invite_apply_rate']; ?>" class="form-control" placeholder="留空为不分成"/><span class="input-group-addon">%</span></div>
	</div><?php }?>
	</div>
	<div class="section-divider"><h4>保证金设置</h4></div>
	<div class="form-row">
	<?php if(class_exists('\\lib\\WxMchRisk')){?><div class="form-group">
	  <label class="control-label">用户中心开启渠道商户违规记录</label>
	  <select class="form-control" name="mchrisk_open" default="<?php echo $conf['mchrisk_open']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div><?php }?>
	<div class="form-group">
	  <label class="control-label">开启商户保证金功能</label>
	  <select class="form-control" name="user_deposit" default="<?php echo $conf['user_deposit']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">商户保证金最低充值金额</label>
	  <div class="input-group"><input type="text" name="user_deposit_min" value="<?php echo $conf['user_deposit_min']; ?>" class="form-control" placeholder="<?php echo _elang('settings.leave_empty_no_limit'); ?>"/><span class="input-group-addon">元</span></div>
	</div>
	<div class="form-group">
	  <label class="control-label">商户保证金最少冻结天数</label>
	  <input type="text" name="user_deposit_day" value="<?php echo $conf['user_deposit_day']; ?>" class="form-control" placeholder="留空则不校验最少冻结天数"/>
	</div>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="<?php echo _elang('settings.save_settings'); ?>" class="btn btn-primary"/>
	</div>
  </form>
</div>
</div>
<?php if(class_exists('\\lib\\Complain\\CommUtil')){?><div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">支付交易投诉相关配置</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
    <div class="form-row">
	<div class="form-group">
	  <label class="control-label">投诉记录获取范围</label>
	  <select class="form-control" name="complain_range" default="<?php echo $conf['complain_range']?>"><option value="0">仅本站订单相关投诉</option><option value="1">全部投诉记录</option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">用户中心开启交易投诉处理功能</label>
	  <select class="form-control" name="complain_open" default="<?php echo $conf['complain_open']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">自动冻结与解冻被投诉订单</label>
	  <select class="form-control" name="complain_freeze_order" default="<?php echo $conf['complain_freeze_order']?>"><option value="0"><?php echo _elang('settings.no'); ?></option><option value="1"><?php echo _elang('settings.yes'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">投诉自动回复并处理</label>
	  <select class="form-control" name="complain_auto_reply" default="<?php echo $conf['complain_auto_reply']?>"><option value="0"><?php echo _elang('settings.no'); ?></option><option value="1">自动回复并处理</option><option value="2">只自动回复(仅微信)</option></select>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label">投诉自动回复内容</label>
	  <input type="text" name="complain_auto_reply_con" value="<?php echo $conf['complain_auto_reply_con']; ?>" class="form-control"/>
	</div>
	<div class="form-group">
	  <label class="control-label">投诉自动拉黑支付账号</label>
	  <select class="form-control" name="complain_auto_black" default="<?php echo $conf['complain_auto_black']?>"><option value="0"><?php echo _elang('settings.no'); ?></option><option value="1"><?php echo _elang('settings.yes'); ?></option></select>
	</div>
	<div class="form-group">
	  <label class="control-label">投诉自动拉黑支付IP</label>
	  <select class="form-control" name="complain_auto_ipblack" default="<?php echo $conf['complain_auto_ipblack']?>"><option value="0"><?php echo _elang('settings.no'); ?></option><option value="1">拉黑3天</option><option value="2">拉黑5天</option><option value="3">拉黑7天</option></select>
	</div>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="<?php echo _elang('settings.save_settings'); ?>" class="btn btn-primary"/>
	</div>
  </form>
</div>
</div><?php }?>
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">支付宝/微信支付合单支付配置</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
    <div class="form-row">
	<div class="form-group form-group-full">
	  <label class="control-label">微信开启合单支付</label>
	  <select class="form-control" name="wxcombine_open" default="<?php echo $conf['wxcombine_open']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	  <div class="form-tip">只支持微信官方支付V3和服务商版插件，可将大额订单分为多个子单进行合单支付</div>
	</div>
	<div class="form-group form-group-full">
	  <label class="control-label">支付宝开启合单支付</label>
	  <select class="form-control" name="alicombine_open" default="<?php echo $conf['alicombine_open']?>"><option value="0"><?php echo _elang('settings.close'); ?></option><option value="1"><?php echo _elang('settings.open'); ?></option></select>
	  <div class="form-tip">只支持支付宝直付通版插件，可将大额订单分为多个子单进行合单支付</div>
	</div>
	<div class="form-group">
	  <label class="control-label">合单支付最小金额</label>
	  <input type="text" name="wxcombine_minmoney" value="<?php echo $conf['wxcombine_minmoney']; ?>" class="form-control" placeholder="超过该金额进行合单支付"/>
	</div>
	<div class="form-group">
	  <label class="control-label">合单支付子单最大金额</label>
	  <input type="text" name="wxcombine_submoney" value="<?php echo $conf['wxcombine_submoney']; ?>" class="form-control" placeholder="子单超过该金额则增加子单数量"/>
	</div>
	</div>
	<div class="form-actions">
	  <input type="submit" name="submit" value="<?php echo _elang('settings.save_settings'); ?>" class="btn btn-primary"/>
	</div>
  </form>
</div>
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
function saveSetting(obj){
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
</script>
</body>
</html>
