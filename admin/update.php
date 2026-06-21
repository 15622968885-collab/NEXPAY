<?php
include("../includes/common.php");
$title='在线更新';

// 防止PHP执行超时
if(function_exists('set_time_limit')){
    set_time_limit(0);
}

// 强制验证授权状态（不使用缓存）
$forceAuthResult = \lib\Authorization::forceVerify();
if ($forceAuthResult === false) {
    include './head.php';
    ?>
    <div class="error-box" style="margin:20px;padding:20px;background:#fff3f3;border:1px solid #ffcaca;border-radius:4px;color:#e74c3c;">
        <h3>授权验证失败</h3>
        <p>您的授权码无效或已过期，无法使用在线更新功能。</p>
        <p>请检查 includes/authcode.php 中的授权码是否正确。</p>
        <p>当前域名: <?php echo htmlspecialchars(function_exists('get_current_domain') ? get_current_domain() : $_SERVER['HTTP_HOST']); ?></p>
        <p>当前授权码: <?php echo htmlspecialchars(defined('authcode') ? authcode : '未定义'); ?></p>
        <p><a href="?clear_auth_cache=1" class="layui-btn layui-btn-sm">清除缓存重试</a></p>
    </div>
    <?php
    include './foot.php';
    exit;
}

include './head.php';

// ==================== 更新线路管理（与 update_ajax.php 保持一致） ====================
if(!function_exists('getUpdateServerList')){
    function getUpdateServerList(){
        return [
            'main' => [
                'name' => '主线路',
                'url'  => 'https://auth.ge-bai.cn'
            ],
            'backup1' => [
                'name' => '备用线路一',
                'url'  => 'https://auth.nvvs.cn'
            ]
        ];
    }
}
if(!function_exists('getActiveUpdateServers')){
    function getActiveUpdateServers(){
        $allServers = getUpdateServerList();
        $selected = getSetting('update_server');
        if(empty($selected)) $selected = 'main';
        $ordered = [];
        if(isset($allServers[$selected])){
            $ordered[] = $allServers[$selected]['url'];
        }
        foreach($allServers as $key => $server){
            if($key !== $selected){
                $ordered[] = $server['url'];
            }
        }
        return $ordered;
    }
}
// ====================

function update_version(){
    $domain = function_exists('get_current_domain') ? get_current_domain() : '';
    if(empty($domain) && !empty($_SERVER["HTTP_HOST"])){
        $domain = $_SERVER["HTTP_HOST"];
    }
    if(empty($domain) && !empty($_SERVER["SERVER_NAME"])){
        $domain = $_SERVER["SERVER_NAME"];
    }

    // 使用配置中的线路列表
    $auth_servers = getActiveUpdateServers();
    $last_error = '';
    $response = null;
    $used_server = '';

    foreach($auth_servers as $auth_server){
        $url = $auth_server."/check.php?url=".urlencode($domain)."&authcode=".authcode."&ver=".VERSION."&app_uid=3";
        $response = get_curl($url);

        if(!empty($response)){
            $query = json_decode($response, true);
            if(is_array($query) && isset($query['data'])){
                $used_server = $auth_server;
                break;
            }
        }
        $last_error = '服务器 ' . $auth_server . ' 无响应';
        $response = null;
    }

    if(empty($response)){
        return array(
            'code' => -1,
            'msg' => '无法连接到授权服务器，请检查网络连接。' . $last_error,
            'local_version' => VERSION,
            'ver' => '未知',
            'version' => '未知',
            'uplog' => '无法获取更新信息',
            'version_list' => array(),
            'incremental_update' => 0,
            'total_versions' => 0,
            'debug_domain' => $domain,
            'debug_authcode' => defined('authcode') ? authcode : '未定义'
        );
    }

    $query = json_decode($response, true);

    if(!is_array($query) || !isset($query['data'])){
        return array(
            'code' => -1,
            'msg' => '授权服务器返回数据格式错误',
            'local_version' => VERSION,
            'ver' => '未知',
            'version' => '未知',
            'uplog' => '服务器返回数据异常',
            'version_list' => array(),
            'incremental_update' => 0,
            'total_versions' => 0,
            'debug_response' => htmlspecialchars(substr($response, 0, 500))
        );
    }

    $decoded = authcode(base64_decode($query['data']), 'DECODE', 'wuxianzhifu');

    if(empty($decoded)){
        $decoded_raw = base64_decode($query['data']);
        return array(
            'code' => -1,
            'msg' => '数据解密失败，请检查授权站auth_key配置是否为 wuxianzhifu',
            'local_version' => VERSION,
            'ver' => '未知',
            'version' => '未知',
            'uplog' => '解密失败，授权站auth_key可能与客户端不匹配',
            'version_list' => array(),
            'incremental_update' => 0,
            'total_versions' => 0,
            'debug_domain' => $domain,
            'debug_authcode' => defined('authcode') ? authcode : '未定义',
            'debug_server' => $used_server
        );
    }

    $result = json_decode($decoded, true);

    if(!is_array($result)){
        return array(
            'code' => -1,
            'msg' => '解密后的数据格式错误',
            'local_version' => VERSION,
            'ver' => '未知',
            'version' => '未知',
            'uplog' => '数据格式错误',
            'version_list' => array(),
            'incremental_update' => 0,
            'total_versions' => 0
        );
    }

    if(isset($result['code']) && $result['code'] == '-1'){
        $result['debug_domain'] = $domain;
        $result['debug_authcode'] = defined('authcode') ? authcode : '未定义';
        $result['debug_server'] = $used_server;
        $result['debug_msg'] = '授权验证失败！请检查：1.授权站数据库auth_site表中是否有此域名和authcode的记录 2.auth_app表中app_uid=3的auth_key是否为wuxianzhifu';
    }
    
    $result['local_version'] = VERSION;
    if(!isset($result['version_list'])) $result['version_list'] = array();
    if(!isset($result['incremental_update'])) $result['incremental_update'] = 0;
    if(!isset($result['total_versions'])) $result['total_versions'] = count($result['version_list']);
    
    return $result;
}

$ret = update_version();
$head_version_info = $version_info;
$version_info = $ret;
if(isset($head_version_info['is_pro'])){
    $version_info['is_pro'] = $head_version_info['is_pro'];
}
if(isset($head_version_info['version_type'])){
    $version_info['version_type'] = $head_version_info['version_type'];
}

// 获取当前线路信息
$currentServerKey = getSetting('update_server');
if(empty($currentServerKey)) $currentServerKey = 'main';
$allServersList = getUpdateServerList();
$currentServerName = $allServersList[$currentServerKey]['name'] ?? '未知';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>系统更新 - 后台管理</title>
    <link rel="icon" href="../media/<?php echo $C_ico?>" type="image/ico">
    <link rel="stylesheet" href="../assets/iframe/libs/layui/css/layui.css"/>
    <link rel="stylesheet" href="../assets/iframe/module/admin.css?v=318"/>
    <style>
        .version-info { font-weight: bold; font-size: 16px; color: #333; margin: 10px 0; }
        .version-compare { background: linear-gradient(135deg, #f5f7fa 0%, #e4e7ed 100%); padding: 15px; border-radius: 8px; margin: 10px 0; }
        .version-item { display: inline-block; margin-right: 30px; }
        .version-label { color: #666; font-size: 14px; }
        .version-value { color: #333; font-size: 18px; font-weight: bold; }
        .version-new { color: #5FB878; }
        .version-old { color: #FF5722; }
        .scroll-box { width: 100%; max-height: 300px; overflow: auto; background: #f8f8f8; padding: 10px; border-radius: 4px; margin: 5px 0; }
        .version-step { background: #fff; border: 1px solid #e6e6e6; border-radius: 4px; padding: 15px; margin: 10px 0; }
        .version-step.current { border-color: #5FB878; background: #f0fff0; }
        .version-step-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .version-step-number { background: #5FB878; color: #fff; width: 24px; height: 24px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; margin-right: 10px; }
        .version-step-title { font-weight: bold; color: #333; }
        .version-step-badge { padding: 2px 8px; border-radius: 2px; font-size: 12px; }
        .badge-success { background: #5FB878; color: #fff; }
        .badge-info { background: #01AAED; color: #fff; }
        .error-box { background: #fff3f3; border: 1px solid #ffcaca; padding: 15px; border-radius: 4px; margin: 10px 0; color: #e74c3c; }
        .success-box { background: #f0fff0; border: 1px solid #c8ffc8; padding: 15px; border-radius: 4px; margin: 10px 0; color: #27ae60; }
        .warning-box { background: #fffbe6; border: 1px solid #ffe58f; padding: 15px; border-radius: 4px; margin: 10px 0; color: #d48806; }
        
        .progress-modal { padding: 30px; text-align: center; }
        .progress-modal .title { font-size: 16px; font-weight: 600; margin-bottom: 20px; color: #333; }
        .progress-modal .progress-wrap { background: #f0f0f0; border-radius: 10px; height: 20px; overflow: hidden; margin: 15px 0; }
        .progress-modal .progress-bar { height: 100%; background: linear-gradient(90deg, #5FB878, #01AAED); border-radius: 10px; transition: width 0.3s; }
        .progress-modal .progress-text { font-size: 14px; color: #666; }
        .progress-modal .progress-percent { font-size: 24px; font-weight: bold; color: #5FB878; margin: 10px 0; }
        
        .file-list-modal { max-height: 400px; overflow-y: auto; }
        .file-list-modal .file-item { padding: 8px 12px; border-bottom: 1px solid #f0f0f0; font-size: 13px; display: flex; align-items: center; }
        .file-list-modal .file-item:last-child { border-bottom: none; }
        .file-list-modal .file-item i { margin-right: 8px; color: #5FB878; }
        .file-list-modal .file-item.folder i { color: #FFB800; }
        .file-list-modal .file-item.file i { color: #01AAED; }
        .file-list-modal .file-item.sql i { color: #FF5722; }
        .update-summary { background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px; }
        .update-summary h4 { margin: 0 0 10px 0; color: #333; }
        .update-summary .stat { display: flex; gap: 20px; flex-wrap: wrap; }
        .update-summary .stat-item { text-align: center; }
        .update-summary .stat-value { font-size: 24px; font-weight: bold; color: #5FB878; }
        .update-summary .stat-label { font-size: 12px; color: #999; }
        
        .version-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
        .version-badge i { font-size: 14px; }
        .version-badge.pro {
            background: linear-gradient(135deg, #faad14 0%, #ffc53d 100%);
            color: #fff;
            box-shadow: 0 2px 8px rgba(250, 173, 20, 0.3);
        }
        .version-badge.free {
            background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%);
            color: #fff;
            box-shadow: 0 2px 8px rgba(64, 158, 255, 0.3);
        }
        
        /* 线路切换样式 */
        .server-switch-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 10px 0;
        }
        .server-tag {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid #d2d2d2;
            background: #fff;
            color: #666;
        }
        .server-tag:hover {
            border-color: #5FB878;
            color: #5FB878;
        }
        .server-tag.active {
            border-color: #5FB878;
            background: #5FB878;
            color: #fff;
        }
        .server-tag.loading {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .server-status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 6px;
        }
        .server-status-dot.online { background: #5FB878; }
        .server-status-dot.offline { background: #FF5722; }
        .server-status-dot.checking { background: #FFB800; animation: blink 1s infinite; }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        .concurrency-warning {
            background: #fff3e0;
            border: 1px solid #ffcc02;
            color: #e65100;
            padding: 12px 16px;
            border-radius: 6px;
            margin: 10px 0;
            font-size: 13px;
        }
        .concurrency-warning i {
            margin-right: 6px;
        }
    </style>
</head>
<body>
<div class="layui-fluid ew-console-wrapper">
    <!-- 更新线路切换 -->
    <div class="layui-card">
        <div class="layui-card-header">
            更新线路切换
            <span style="font-size:12px;color:#999;margin-left:10px;">当前线路：<strong id="currentServerName"><?php echo $currentServerName; ?></strong></span>
            <span id="serverStatusIndicator" style="float:right;font-size:12px;"></span>
        </div>
        <div class="layui-card-body">
            <div class="server-switch-wrap" id="serverSwitchWrap">
                <?php foreach($allServersList as $key => $srv): ?>
                <span class="server-tag <?php echo $key === $currentServerKey ? 'active' : ''; ?>" 
                      data-key="<?php echo $key; ?>"
                      onclick="switchServer('<?php echo $key; ?>')">
                    <?php echo htmlspecialchars($srv['name']); ?>
                </span>
                <?php endforeach; ?>
                <span style="font-size:12px;color:#999;margin-left:5px;">
                    <i class="layui-icon layui-icon-tips"></i>
                    切换线路后会自动刷新，选中的线路优先连接，连接失败自动切换备用线路
                </span>
            </div>
        </div>
    </div>

    <!-- 更新检查结果 -->
    <div class="layui-card">
        <div class="layui-card-body">
            <div class="version-compare" style="margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <div class="version-item">
                        <span class="version-label">当前版本：</span>
                        <span class="version-value version-old"><?php echo VERSION; ?></span>
                    </div>
                    <div class="version-item">
                        <span class="version-label">最新版本：</span>
                        <span class="version-value version-new"><?php echo is_array($ret['ver']) ? $ret['ver'][0] : $ret['ver']; ?> (Build <?php echo is_array($ret['version']) ? $ret['version'][0] : $ret['version']; ?>)</span>
                    </div>
                    <div class="version-item">
                        <span class="version-label">授权版本：</span>
                        <?php if(!empty($version_info['is_pro'])): ?>
                            <div class="version-badge pro">
                                <i class="ri-vip-crown-fill"></i>
                                <span>专业版</span>
                            </div>
                        <?php else: ?>
                            <div class="version-badge free">
                                <i class="ri-star-fill"></i>
                                <span>免费版</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- 并发锁提示（由JS动态检测） -->
            <div id="concurrencyWarning" style="display:none;"></div>
            
            <?php if($ret['code'] == -1): ?>
                <div class="error-box">
                    <strong>更新检查失败：</strong><br>
                    <?php echo htmlspecialchars($ret['msg']); ?>
                    <?php if(!empty($ret['debug_msg'])): ?>
                        <br><br><strong>调试信息：</strong><br>
                        <span style="color:#666;font-size:12px;">
                        当前域名: <?php echo htmlspecialchars($ret['debug_domain'] ?? '未知'); ?><br>
                        授权码: <?php echo htmlspecialchars($ret['debug_authcode'] ?? '未知'); ?><br>
                        授权服务器: <?php echo htmlspecialchars($ret['debug_server'] ?? '未知'); ?><br>
                        <br><?php echo htmlspecialchars($ret['debug_msg']); ?>
                        </span>
                    <?php endif; ?>
                    <?php if(!empty($ret['debug_response'])): ?>
                        <br><br><strong>服务器响应：</strong><br>
                        <pre style="background:#f5f5f5;padding:10px;overflow:auto;font-size:12px;max-height:200px;"><?php echo $ret['debug_response']; ?></pre>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if($ret['code'] == 1 && $ret['incremental_update'] == 1): ?>
                <div class="warning-box">
                    <strong>递增更新模式</strong><br>
                    检测到您的版本落后较多，需要逐个版本更新。共需要更新 <strong><?php echo $ret['total_versions']; ?></strong> 个版本。
                </div>
                
                <div class="layui-form-label" style="font-weight: bold; padding-left: 0;">更新路线图：</div>
                <div class="scroll-box">
                    <?php foreach($ret['version_list'] as $index => $v): ?>
                        <div class="version-step <?php echo $index == 0 ? 'current' : ''; ?>" data-index="<?php echo $index; ?>">
                            <div class="version-step-header">
                                <div>
                                    <span class="version-step-number"><?php echo $index + 1; ?></span>
                                    <span class="version-step-title"><?php echo htmlspecialchars($v['ver']); ?> (Build <?php echo htmlspecialchars($v['version']); ?>)</span>
                                </div>
                                <span class="version-step-badge badge-<?php echo $index == 0 ? 'success' : 'info'; ?>">
                                    <?php echo $index == 0 ? '即将更新' : '待更新'; ?>
                                </span>
                            </div>
                            <div style="color: #666; font-size: 13px; margin-left: 34px;">
                                <?php echo htmlspecialchars($v['uplog']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="margin: 20px 0;">
                    <button class="layui-btn layui-btn-normal" id="btnStepUpdate">
                        <i class="layui-icon layui-icon-refresh"></i> 逐步更新 (推荐)
                    </button>
                    <button class="layui-btn layui-btn-success" id="btnAllUpdate">
                        <i class="layui-icon layui-icon-ok"></i> 一键全部更新
                    </button>
                </div>
                <p style="color: #999; font-size: 12px;">
                    <strong>逐步更新</strong>：每个版本更新后会暂停，让您确认是否继续<br>
                    <strong>一键更新</strong>：自动完成所有版本的更新，适合网络稳定的环境
                </p>
                
            <?php elseif($ret['code'] == 1): ?>
                <?php if(!empty($ret['version_list'])): ?>
                    <div class="layui-form-label" style="font-weight: bold; padding-left: 0;">版本信息：</div>
                    <div class="scroll-box">
                        <?php $v = $ret['version_list'][0]; ?>
                        <div class="version-step current">
                            <div class="version-step-header">
                                <div>
                                    <span class="version-step-number">1</span>
                                    <span class="version-step-title"><?php echo htmlspecialchars($v['ver']); ?> (Build <?php echo htmlspecialchars($v['version']); ?>)</span>
                                </div>
                                <span class="version-step-badge badge-success">待更新</span>
                            </div>
                            <div style="color: #666; font-size: 13px; margin-left: 34px;">
                                <?php echo htmlspecialchars($v['uplog'] ? $v['uplog'] : $ret['uplog']); ?>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="layui-form-label" style="font-weight: bold; padding-left: 0;">更新日志：</div>
                    <div class="scroll-box">
                        <?php echo $ret['uplogs'] ? $ret['uplogs'] : htmlspecialchars($ret['uplog']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="success-box">
                    <strong>发现新版本！</strong><br>
                    <?php echo $ret['msg']; ?>
                </div>
                <p style="color: #666;margin: 10px 0;">更新过程请勿中断，如果遇到更新失败请联系客服寻求解决方案。</p>
                <button class="layui-btn layui-btn-success layui-btn-sm" id="btnSingleUpdate">
                    <i class="layui-icon layui-icon-refresh"></i> 开始更新
                </button>
            <?php elseif($ret['code'] == 0): ?>
                <div class="success-box">
                    <?php echo $ret['msg']; ?>
                </div>
            <?php else: ?>
                <p style="color: #666;margin: 10px 0;">请检查授权配置是否正确，或联系技术支持。</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script type="text/javascript" src="../assets/iframe/libs/layui/layui.js"></script>
<script type="text/javascript" src="../assets/iframe/js/common.js?v=318"></script>
<script>
layui.use(['layer', 'element'], function(){
    var $ = layui.jquery;
    var layer = layui.layer;
    var element = layui.element;
    
    var versionList = <?php echo json_encode($ret['version_list'] ?? []); ?>;
    var currentIndex = 0;
    var totalVersions = versionList.length;
    
    function formatSize(bytes){
        if(bytes < 1024) return bytes + ' B';
        if(bytes < 1024 * 1024) return (bytes / 1024).toFixed(2) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }
    
    // ==================== 并发锁检测 ====================
    function checkUpdateLock(callback){
        $.ajax({
            url: 'update_ajax.php?act=check_lock',
            type: 'GET',
            dataType: 'json',
            success: function(res){
                if(res.code == 0 && res.data.locked){
                    var warnHtml = '<div class="concurrency-warning">' +
                        '<i class="layui-icon layui-icon-about"></i>' +
                        '<strong>检测到有其他管理员正在执行更新操作</strong><br>' +
                        '发起者IP：' + res.data.locker_ip + '<br>' +
                        '已耗时：' + Math.floor(res.data.elapsed / 60) + '分' + (res.data.elapsed % 60) + '秒，' +
                        '剩余锁定约：' + res.data.remain_text + '<br>' +
                        '<span style="font-size:12px;color:#999;">为防止更新服务器过载，同一时间只允许一个管理员执行更新操作</span>' +
                        '</div>';
                    $('#concurrencyWarning').html(warnHtml).show();
                    if(callback) callback(true, res.data);
                } else {
                    $('#concurrencyWarning').hide();
                    if(callback) callback(false, null);
                }
            }
        });
    }

    // 页面加载时检测一次
    $(function(){
        checkUpdateLock();
    });

    // ==================== 线路切换 ====================
    window.switchServer = function(key){
        var $tag = $('.server-tag[data-key="' + key + '"]');
        if($tag.hasClass('active') || $tag.hasClass('loading')) return;
        
        $('.server-tag').addClass('loading');
        layer.load(2);
        
        $.ajax({
            url: 'update_ajax.php?act=switch_server',
            type: 'POST',
            data: {key: key},
            dataType: 'json',
            success: function(res){
                layer.closeAll('loading');
                $('.server-tag').removeClass('loading');
                if(res.code == 0){
                    layer.msg('线路切换成功，正在刷新...', {icon: 1, time: 1500}, function(){
                        location.reload();
                    });
                } else {
                    layer.msg(res.msg || '切换失败', {icon: 2});
                }
            },
            error: function(){
                layer.closeAll('loading');
                $('.server-tag').removeClass('loading');
                layer.msg('请求失败', {icon: 2});
            }
        });
    };
    
    // ==================== 进度弹窗 ====================
    function showProgressModal(title, callback){
        var modalIndex = layer.open({
            type: 1,
            title: title,
            area: ['450px', '280px'],
            closeBtn: 0,
            shadeClose: false,
            content: '<div class="progress-modal">' +
                '<div class="title">' + title + '</div>' +
                '<div class="progress-percent" id="progressPercent">0%</div>' +
                '<div class="progress-wrap"><div class="progress-bar" id="progressBar" style="width:0%"></div></div>' +
                '<div class="progress-text" id="progressText">准备中...</div>' +
            '</div>'
        });
        
        if(callback) callback(modalIndex);
        return modalIndex;
    }
    
    function updateProgress(percent, text){
        $('#progressBar').css('width', percent + '%');
        $('#progressPercent').text(percent.toFixed(1) + '%');
        if(text) $('#progressText').text(text);
    }
    
    function showFileListModal(result){
        var files = result.files || [];
        var sql = result.sql || {success: 0, failed: 0};
        
        var html = '<div class="update-summary">' +
            '<h4><i class="layui-icon layui-icon-ok-circle" style="color:#5FB878;"></i> 更新完成</h4>' +
            '<div class="stat">' +
                '<div class="stat-item"><div class="stat-value">' + result.version + '</div><div class="stat-label">更新版本</div></div>' +
                '<div class="stat-item"><div class="stat-value">' + files.length + '</div><div class="stat-label">更新文件</div></div>' +
                '<div class="stat-item"><div class="stat-value">' + sql.success + '</div><div class="stat-label">SQL成功</div></div>' +
            '</div>' +
        '</div>';
        
        html += '<div class="layui-tab layui-tab-brief" style="margin:0;">' +
            '<ul class="layui-tab-title">' +
                '<li class="layui-this">更新文件 (' + files.length + ')</li>' +
                '<li>SQL执行结果</li>' +
            '</ul>' +
            '<div class="layui-tab-content">' +
                '<div class="layui-tab-item layui-show">' +
                    '<div class="file-list-modal" style="max-height:250px;overflow-y:auto;border:1px solid #e6e6e6;border-radius:4px;">';
        
        files.forEach(function(file){
            var isFolder = file.endsWith('/');
            var isSql = file.endsWith('.sql');
            var icon = isFolder ? 'layui-icon-folder' : (isSql ? 'layui-icon-engine' : 'layui-icon-file');
            var itemClass = isFolder ? 'folder' : (isSql ? 'sql' : 'file');
            html += '<div class="file-item ' + itemClass + '"><i class="layui-icon ' + icon + '"></i>' + file + '</div>';
        });
        
        html += '</div></div>' +
            '<div class="layui-tab-item">' +
                '<div style="padding:10px;">' +
                    '<p><span style="color:#5FB878;">✓ 成功:</span> ' + sql.success + ' 条</p>' +
                    '<p><span style="color:#FF5722;">✗ 失败:</span> ' + sql.failed + ' 条</p>' +
                '</div>' +
            '</div></div></div>';
        
        layer.open({
            type: 1,
            title: '更新详情',
            area: ['600px', '500px'],
            content: html,
            btn: ['确定'],
            yes: function(idx){
                layer.close(idx);
                location.reload();
            }
        });
    }
    
    function doUpdate(index, isStep){
        if(index >= totalVersions){
            layer.msg('所有版本更新完成！', {icon: 1, time: 2000}, function(){
                location.reload();
            });
            return;
        }
        
        var versionInfo = versionList[index];
        var modalIndex = showProgressModal('正在更新 ' + versionInfo.ver, function(){
            updateProgress(0, '正在下载更新包...');
            
            $.ajax({
                url: 'update_ajax.php?act=download&index=' + index,
                type: 'GET',
                dataType: 'json',
                timeout: 600000,
                success: function(res){
                    if(res.code == -2){
                        // 并发锁定
                        layer.close(modalIndex);
                        layer.alert(res.msg, {icon: 2, title: '更新被阻止'});
                        return;
                    }
                    if(res.code != 0){
                        layer.close(modalIndex);
                        layer.msg(res.msg || '下载失败', {icon: 2});
                        return;
                    }
                    
                    updateProgress(50, '下载完成，正在安装...');
                    
                    $.ajax({
                        url: 'update_ajax.php?act=install',
                        type: 'POST',
                        data: {index: index},
                        dataType: 'json',
                        success: function(res2){
                            layer.close(modalIndex);
                            
                            if(res2.code == 0){
                                if(isStep){
                                    showFileListModal(res2.data);
                                } else {
                                    currentIndex++;
                                    var percent = (currentIndex / totalVersions) * 100;
                                    layer.msg('版本 ' + versionInfo.ver + ' 更新成功', {icon: 1, time: 1000}, function(){
                                        doUpdate(currentIndex, false);
                                    });
                                }
                            } else {
                                layer.msg(res2.msg || '安装失败', {icon: 2});
                            }
                        },
                        error: function(){
                            layer.close(modalIndex);
                            layer.msg('安装请求失败', {icon: 2});
                        }
                    });
                },
                error: function(xhr, status){
                    layer.close(modalIndex);
                    if(status === 'timeout'){
                        layer.msg('下载超时，请重试', {icon: 2});
                    } else {
                        layer.msg('下载失败', {icon: 2});
                    }
                }
            });
        });
    }
    
    function doAllUpdate(){
        var modalIndex = showProgressModal('正在更新所有版本', function(){
            updateProgress(0, '正在下载并安装更新...');
            
            $.ajax({
                url: 'update_ajax.php?act=do_all',
                type: 'GET',
                dataType: 'json',
                timeout: 600000,
                success: function(res){
                    layer.close(modalIndex);
                    
                    if(res.code == -2){
                        // 并发锁定
                        layer.alert(res.msg, {icon: 2, title: '更新被阻止'});
                        return;
                    }
                    
                    if(res.code == 0){
                        showFileListModal({
                            version: res.data.success_versions.join(', '),
                            files: res.data.files,
                            sql: res.data.sql
                        });
                    } else {
                        layer.msg(res.msg || '更新失败', {icon: 2});
                    }
                },
                error: function(){
                    layer.close(modalIndex);
                    layer.msg('更新请求失败', {icon: 2});
                }
            });
        });
    }
    
    // ==================== 更新按钮 - 带并发检测 ====================
    $('#btnSingleUpdate, #btnStepUpdate').click(function(){
        // 先检测并发锁
        checkUpdateLock(function(locked, lockData){
            if(locked){
                layer.confirm(
                    '检测到有其他管理员正在更新（IP: ' + lockData.locker_ip + '），' +
                    '强制更新可能导致数据不一致。<br>确定要继续吗？',
                    {icon: 3, title: '并发警告'},
                    function(idx){
                        layer.close(idx);
                        doUpdate(0, true);
                    }
                );
            } else {
                layer.confirm('确认开始更新吗？更新过程中请勿关闭页面！', 
                    {icon: 3, title: '确认更新'}, 
                    function(idx){
                        layer.close(idx);
                        doUpdate(0, true);
                    }
                );
            }
        });
    });
    
    $('#btnAllUpdate').click(function(){
        checkUpdateLock(function(locked, lockData){
            if(locked){
                layer.confirm(
                    '检测到有其他管理员正在更新（IP: ' + lockData.locker_ip + '），' +
                    '强制更新可能导致数据不一致。<br>确定要继续吗？',
                    {icon: 3, title: '并发警告'},
                    function(idx){
                        layer.close(idx);
                        doAllUpdate();
                    }
                );
            } else {
                layer.confirm('确定要一键更新所有版本吗？更新过程中请勿关闭页面！',
                    {icon: 3, title: '确认更新'},
                    function(idx){
                        layer.close(idx);
                        doAllUpdate();
                    }
                );
            }
        });
    });
});
</script>
</body>
</html>
