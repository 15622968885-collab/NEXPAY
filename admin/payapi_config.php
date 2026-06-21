<?php
include("../includes/common.php");
$title='自有接口配置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

// 确保表和配置项已创建
\lib\UserPayApi::ensureTables();

$conf=$CACHE->pre_fetch();
// 默认模式强制为官方代收（0），如果未设置则用0
$default_mode = isset($conf['payapi_default_mode']) ? intval($conf['payapi_default_mode']) : 0;
?>
<style>
.settings-container {padding: 24px; max-width: 1200px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
.section-divider {border-top: 1px solid #f0f0f0; padding-top: 16px; margin: 20px 0 16px;}
.section-divider h4 {color: #409EFF; font-size: 15px; margin: 0;}

/* switch 开关样式（与项目统一） */
.switch {
    position: relative;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
    display: inline-block;
}
.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.switch-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: #cbd5e1;
    border-radius: 24px;
    transition: all 0.3s;
}
.switch-slider:before {
    position: absolute;
    content: '';
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background: #fff;
    border-radius: 50%;
    transition: all 0.3s;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
}
.switch input:checked + .switch-slider {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}
.switch input:checked + .switch-slider:before {
    transform: translateX(20px);
}

.switch-row {display:flex; align-items:center; justify-content:space-between; padding:14px 16px; border-bottom:1px solid #f0f0f0;}
.switch-row:last-child{border-bottom:none;}
.switch-row:hover {background:#fafbfc;}
.switch-desc {color:#999; font-size:13px; margin-top:4px;}
.switch-group-box {background:#fafbfc; border-radius:12px; border:1px solid #f1f5f9; padding:8px 16px;}
</style>
<div class="settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">自有支付接口配置</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">

    <div class="section-divider"><h4><i class="fa fa-toggle-on"></i> 功能开关</h4></div>

    <div class="switch-group-box">
    <div class="switch-row">
      <div>
        <div style="font-weight:500;">开启官方代收</div>
        <div class="switch-desc">允许商户使用平台官方支付通道代收款项，平台收取手续费</div>
      </div>
      <label class="switch">
        <input type="checkbox" name="payapi_official_open" value="1" <?php echo !empty($conf['payapi_official_open'])?'checked':''?>>
        <span class="switch-slider"></span>
      </label>
    </div>

    <div class="switch-row">
      <div>
        <div style="font-weight:500;">开启用户自有接口</div>
        <div class="switch-desc">允许商户配置并使用自己的支付接口直接收款，平台从商户余额扣除手续费</div>
      </div>
      <label class="switch">
        <input type="checkbox" name="payapi_user_open" value="1" <?php echo !empty($conf['payapi_user_open'])?'checked':''?>>
        <span class="switch-slider"></span>
      </label>
    </div>

    <div class="switch-row">
      <div>
        <div style="font-weight:500;">默认支付模式</div>
        <div class="switch-desc">商户未指定支付模式时的默认选择（默认官方代收）</div>
      </div>
      <select name="payapi_default_mode" class="form-control" style="width:150px;">
        <option value="0" <?php echo $default_mode==0?'selected':''?>>官方代收</option>
        <option value="1" <?php echo $default_mode==1?'selected':''?>>自有接口</option>
      </select>
    </div>
    </div>

    <div class="section-divider"><h4><i class="fa fa-percent"></i> 手续费设置</h4></div>

    <div class="switch-group-box">
    <div class="switch-row">
      <div>
        <div style="font-weight:500;">从平台余额扣除手续费</div>
        <div class="switch-desc">使用自有接口时，自动从商户平台余额中扣除手续费</div>
      </div>
      <label class="switch">
        <input type="checkbox" name="payapi_fee_deduct_balance" value="1" <?php echo !empty($conf['payapi_fee_deduct_balance'])?'checked':''?>>
        <span class="switch-slider"></span>
      </label>
    </div>

    <div class="switch-row">
      <div>
        <div style="font-weight:500;">余额不足阻止交易</div>
        <div class="switch-desc">当商户平台余额不足以支付手续费时，阻止交易并提示充值</div>
      </div>
      <label class="switch">
        <input type="checkbox" name="payapi_balance_insufficient_block" value="1" <?php echo !empty($conf['payapi_balance_insufficient_block'])?'checked':''?>>
        <span class="switch-slider"></span>
      </label>
    </div>

    <div class="switch-row">
      <div>
        <div style="font-weight:500;">结算页显示手续费</div>
        <div class="switch-desc">在用户结算页面显示手续费金额及计算方式</div>
      </div>
      <label class="switch">
        <input type="checkbox" name="payapi_fee_show" value="1" <?php echo !empty($conf['payapi_fee_show'])?'checked':''?>>
        <span class="switch-slider"></span>
      </label>
    </div>
    </div>

    <div class="form-group" style="margin-top:20px;">
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> 保存设置</button>
      <a href="./fee_config.php" class="btn btn-default"><i class="fa fa-percent"></i> 手续费规则配置</a>
      <a href="./payapi_log.php" class="btn btn-default"><i class="fa fa-list"></i> 接口调用日志</a>
    </div>
  </form>
</div>
</div>
</div>
<script>
function saveSetting(form){
    var data = $(form).serializeArray();
    var postData = {};
    data.forEach(function(item){ postData[item.name] = item.value; });
    // checkbox 未勾选时补0
    ['payapi_official_open','payapi_user_open','payapi_fee_deduct_balance','payapi_balance_insufficient_block','payapi_fee_show'].forEach(function(k){
        if(!postData[k]) postData[k] = '0';
    });
    $.ajax({
        type:'POST', dataType:'json',
        data:postData,
        url:'ajax.php?act=payapi_config_save',
        success:function(data){
            if(data.code==0){
                layer.msg('保存成功', {icon:1});
            }else{
                layer.alert(data.msg, {icon:2});
            }
        },
        error:function(){
            layer.alert('请求失败，请检查网络', {icon:2});
        }
    });
    return false;
}
</script>
<?php include './foot.php';?>
