<?php
include '../includes/common.php';
define('IN_CRONLITE', true);
include '../includes/func_helper.php';
checkProFeature('插件市场');
$title='插件市场';

$conf_row = $DB->getRow("SELECT * FROM pre_config WHERE k='shop_config' limit 1");
$shop_config = $conf_row ? json_decode($conf_row['v'], true) : [];

$app_uid = isset($shop_config['app_uid']) ? $shop_config['app_uid'] : 3;

include './head.php';
?>

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { background: #f5f7fa; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }

.page-container { padding: 20px; max-width: 1400px; margin: 0 auto; }

.page-header {
    background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%);
    border-radius: 12px;
    padding: 28px 32px;
    margin-bottom: 20px;
    color: #fff;
}
.page-header .title-row { display: flex; justify-content: space-between; align-items: center; }
.page-header .title { font-size: 24px; font-weight: 600; }
.page-header .subtitle { font-size: 14px; opacity: 0.85; margin-top: 6px; }
.page-header .actions { display: flex; gap: 12px; }

.header-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 20px;
    height: 38px;
    font-size: 14px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
    border: none;
    text-decoration: none;
}
.header-btn-outline {
    background: rgba(255,255,255,0.2);
    color: #fff;
    backdrop-filter: blur(10px);
}
.header-btn-outline:hover { background: rgba(255,255,255,0.3); }

.el-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 20px;
    height: 36px;
    font-size: 14px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
    border: 1px solid #dcdfe6;
    background: #fff;
    color: #606266;
    text-decoration: none;
}
.el-button:hover { color: #409EFF; border-color: #409EFF; }
.el-button--primary { background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%); border: none; color: #fff; }
.el-button--primary:hover { opacity: 0.9; transform: translateY(-1px); }
.el-button--success { background: linear-gradient(135deg, #67C23A 0%, #85ce61 100%); border: none; color: #fff; }
.el-button--danger { background: linear-gradient(135deg, #F56C6C 0%, #f78989 100%); border: none; color: #fff; }

.user-bar {
    background: #fff;
    border-radius: 12px;
    padding: 16px 24px;
    margin-bottom: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.user-bar .user-info { display: flex; align-items: center; gap: 15px; }
.user-bar .user-info .avatar {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: bold;
    font-size: 18px;
}
.user-bar .user-info .name { font-weight: 600; color: #303133; font-size: 15px; }
.user-bar .balance-tag {
    background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%);
    padding: 10px 20px;
    border-radius: 20px;
    color: #fff;
    font-weight: 600;
    font-size: 14px;
}

.filter-bar {
    background: #fff;
    border-radius: 12px;
    padding: 16px 24px;
    margin-bottom: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    display: flex;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
}
.filter-bar .search-input {
    flex: 1;
    max-width: 320px;
    height: 40px;
    padding: 0 16px;
    border: 2px solid #e4e7ed;
    border-radius: 10px;
    font-size: 14px;
    transition: all 0.3s;
}
.filter-bar .search-input:focus { outline: none; border-color: #409EFF; box-shadow: 0 0 0 3px rgba(64,158,255,0.1); }

.plugin-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }

.plugin-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    transition: all 0.3s;
}
.plugin-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.12); }

.plugin-card .card-thumb {
    height: 180px;
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e7ed 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
.plugin-card .card-thumb img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 20px;
    background: #fff;
}
.plugin-card .card-thumb i { font-size: 56px; color: #c0c4cc; }
.plugin-card .card-thumb .type-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    backdrop-filter: blur(10px);
}
.plugin-card .card-thumb .type-badge.payment {
    background: rgba(128,0,128,0.85);
    color: #fff;
}
.plugin-card .card-thumb .type-badge.extension {
    background: rgba(64,158,255,0.9);
    color: #fff;
}

.plugin-card .card-content { padding: 20px; }
.plugin-card .card-title {
    font-size: 16px;
    font-weight: 600;
    color: #303133;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.plugin-card .card-title .version {
    font-size: 12px;
    color: #909399;
    font-weight: normal;
    background: #f5f7fa;
    padding: 2px 8px;
    border-radius: 4px;
}
.plugin-card .card-desc {
    font-size: 13px;
    color: #606266;
    line-height: 1.6;
    height: 42px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}
.plugin-card .card-meta {
    display: flex;
    gap: 16px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #f0f0f0;
    font-size: 12px;
    color: #909399;
}
.plugin-card .card-meta i { margin-right: 4px; }

.plugin-card .card-footer {
    padding: 16px 20px;
    background: #fafafa;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.plugin-card .card-footer .price {
    font-size: 20px;
    font-weight: bold;
    background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.plugin-card .card-footer .price.free {
    background: linear-gradient(135deg, #67C23A 0%, #85ce61 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-size: 14px;
}
.plugin-card .card-footer .install-btn {
    padding: 8px 24px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
    background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%);
    color: #fff;
}
.plugin-card .card-footer .install-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(64,158,255,0.4); }

.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 30px;
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}
.pagination .page-btn {
    min-width: 36px;
    height: 36px;
    padding: 0 12px;
    border: 1px solid #e4e7ed;
    background: #fff;
    border-radius: 8px;
    font-size: 14px;
    color: #606266;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.pagination .page-btn:hover { border-color: #409EFF; color: #409EFF; }
.pagination .page-btn.active {
    background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%);
    border-color: transparent;
    color: #fff;
}
.pagination .page-btn:disabled { opacity: 0.5; cursor: not-allowed; }
.pagination .page-info { color: #909399; font-size: 13px; margin: 0 12px; }

.progress-modal { padding: 24px; text-align: center; }
.progress-modal .progress-title { font-size: 16px; color: #303133; margin-bottom: 20px; font-weight: 500; }
.progress-modal .progress-bar-wrap { background: #f5f7fa; border-radius: 10px; height: 12px; overflow: hidden; margin-bottom: 16px; }
.progress-modal .progress-bar { height: 100%; background: linear-gradient(90deg, #409EFF 0%, #66b1ff 100%); border-radius: 10px; transition: width 0.3s; }
.progress-modal .progress-text { font-size: 14px; color: #606266; }

.empty-state { text-align: center; padding: 80px 20px; background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
.empty-state i { font-size: 64px; color: #c0c4cc; margin-bottom: 20px; }
.empty-state p { font-size: 15px; color: #909399; }

.domain-switch { position: relative; display: inline-block; width: 100px; height: 32px; }
.domain-switch input { opacity: 0; width: 0; height: 0; }
.domain-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, #409EFF, #66b1ff); border-radius: 16px; transition: all 0.3s; }
.domain-slider:before { position: absolute; content: ""; height: 26px; width: 26px; left: 3px; bottom: 3px; background: #fff; border-radius: 50%; transition: all 0.3s; box-shadow: 0 2px 4px rgba(0,0,0,0.2); }
.domain-switch input:checked + .domain-slider { background: linear-gradient(135deg, #E6A23C, #ebb563); }
.domain-switch input:checked + .domain-slider:before { transform: translateX(68px); }
.domain-label { position: absolute; top: 50%; transform: translateY(-50%); font-size: 11px; color: #fff; font-weight: 500; pointer-events: none; }
.domain-label-primary { left: 10px; }
.domain-label-backup { right: 10px; }

@media (max-width: 768px) {
    .page-container { padding: 12px; }
    .plugin-grid { grid-template-columns: 1fr; }
    .page-header { padding: 20px; }
    .page-header .title { font-size: 20px; }
}
</style>

<div class="page-container">
    <div class="page-header">
        <div class="title-row">
            <div>
                <h1 class="title">🛒 插件市场</h1>
                <p class="subtitle">发现优质插件，一键安装到本地</p>
            </div>
            <div class="actions">
                <a href="./plugin_local.php" class="header-btn header-btn-outline">
                    <i class="layui-icon layui-icon-util" style="margin-right: 6px;"></i> 本地插件
                </a>
            </div>
        </div>
    </div>

    <div class="user-bar" id="userBar" style="display:none;">
        <div class="user-info">
            <div class="avatar" id="userAvatar">U</div>
            <div>
                <div class="name" id="userName">用户名</div>
                <div style="font-size:12px;color:#909399;">已登录授权账号</div>
            </div>
        </div>
        <div class="balance-tag">
            <i class="layui-icon layui-icon-rmb"></i> 余额：<span id="userBalance">0.00</span> 元
        </div>
        <button class="el-button el-button--danger" id="logoutBtn">退出登录</button>
    </div>

    <div class="user-bar" id="loginBar">
        <div style="display:flex;align-items:center;gap:15px;">
            <div style="width:44px;height:44px;border-radius:12px;background:#f5f7fa;display:flex;align-items:center;justify-content:center;">
                <i class="layui-icon layui-icon-username" style="font-size:22px;color:#c0c4cc;"></i>
            </div>
            <div>
                <div style="font-weight:600;color:#303133;font-size:15px;">您还未登录</div>
                <div style="font-size:12px;color:#909399;">登录后可购买和安装插件</div>
            </div>
        </div>
        <button class="el-button el-button--primary" id="showLoginBtn">登录授权账号</button>
    </div>

    <div class="filter-bar">
        <input type="text" class="search-input" id="searchKeyword" placeholder="搜索插件名称或描述...">
        <button class="el-button el-button--primary" id="searchBtn">🔍 搜索</button>
        <button class="el-button" id="resetBtn">重置</button>
        <div style="flex:1;"></div>
        <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#606266;">
            <span>授权线路</span>
            <label class="domain-switch" title="切换授权线路">
                <input type="checkbox" id="domainSwitch">
                <span class="domain-slider">
                    <span class="domain-label domain-label-primary">主线路</span>
                    <span class="domain-label domain-label-backup">备用</span>
                </span>
            </label>
            <span id="domainLabel" style="color:#409EFF;font-weight:500;">auth.ge-bai.cn</span>
        </div>
        <div id="pageInfo" style="color:#909399;font-size:13px;"></div>
    </div>

    <div id="pluginList">
        <div class="empty-state">
            <i class="layui-icon layui-icon-loading layui-anim layui-anim-rotate layui-anim-loop"></i>
            <p>加载中...</p>
        </div>
    </div>
    
    <div class="pagination" id="pagination" style="display:none;"></div>
</div>

<script type="text/javascript" src="../assets/iframe/libs/layui/layui.js"></script>
<script>
var AUTH_DOMAINS = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];
var APP_UID = <?php echo $app_uid; ?>;
var currentDomainIndex = parseInt(localStorage.getItem('auth_domain_index') || '0');
var userData = null;
var allPlugins = [];
var currentPage = 1;
var pageSize = 12;
var filteredPlugins = [];

function getAuthApi(){
    return AUTH_DOMAINS[currentDomainIndex] + '/shop_api.php';
}

function getCurrentAuthDomain(){
    return AUTH_DOMAINS[currentDomainIndex];
}

function switchDomain(){
    currentDomainIndex = (currentDomainIndex + 1) % AUTH_DOMAINS.length;
    localStorage.setItem('auth_domain_index', currentDomainIndex);
    updateDomainUI();
    console.log('切换到域名: ' + AUTH_DOMAINS[currentDomainIndex]);
}

function updateDomainUI(){
    var label = document.getElementById('domainLabel');
    var sw = document.getElementById('domainSwitch');
    if(label) label.textContent = AUTH_DOMAINS[currentDomainIndex].replace('https://', '');
    if(sw) sw.checked = currentDomainIndex === 1;
}

function apiRequest(act, params, method, callback, failCallback){
    var triedDomains = 0;
    var maxTry = AUTH_DOMAINS.length;
    
    function doRequest(){
        var apiUrl = getAuthApi() + '?act=' + act;
        params.app_uid = APP_UID;
        
        var ajaxOpts = {
            url: apiUrl,
            data: params,
            type: method || 'GET',
            dataType: 'json',
            timeout: 15000,
            success: function(res){
                if(callback) callback(res);
            },
            error: function(xhr, status, error){
                triedDomains++;
                if(triedDomains < maxTry){
                    switchDomain();
                    doRequest();
                } else {
                    if(failCallback) failCallback(error || '网络错误');
                }
            }
        };
        
        if(method === 'POST'){
            ajaxOpts.type = 'POST';
        }
        
        $.ajax(ajaxOpts);
    }
    
    doRequest();
}

layui.use(['layer', 'form'], function(){
    var $ = layui.jquery;
    var layer = layui.layer;
    var form = layui.form;

    function checkLogin(){
        var token = localStorage.getItem('shop_token');
        var uid = localStorage.getItem('shop_uid');
        if(token && uid){
            apiRequest('check_login', {token: token, uid: uid}, 'POST', function(res){
                if(res.code == 0){
                    userData = res.data;
                    userData.token = token;
                    showUserInfo();
                } else {
                    clearLogin();
                }
            }, function(){ clearLogin(); });
        }
    }

    function showUserInfo(){
        if(userData){
            $('#userAvatar').text(userData.user.charAt(0).toUpperCase());
            $('#userName').text(userData.user);
            $('#userBalance').text(parseFloat(userData.rmb).toFixed(2));
            $('#userBar').show();
            $('#loginBar').hide();
        }
    }

    function clearLogin(){
        userData = null;
        localStorage.removeItem('shop_token');
        localStorage.removeItem('shop_uid');
        $('#userBar').hide();
        $('#loginBar').show();
    }

    function loadPlugins(page){
        page = page || 1;
        currentPage = page;
        
        apiRequest('plugin_list', {page: page}, 'GET', function(res){
            if(res.code == 0){
                allPlugins = res.data.list || [];
                var total = res.data.total || allPlugins.length;
                var totalPages = res.data.total_page || Math.ceil(total / pageSize);
                
                $('#pageInfo').text('共 ' + total + ' 个插件');
                renderPlugins(allPlugins);
                renderPagination(total, totalPages, page);
            } else {
                $('#pluginList').html('<div class="empty-state"><i class="layui-icon layui-icon-face-cry"></i><p>' + (res.msg || '加载失败') + '</p></div>');
            }
        }, function(error){
            $('#pluginList').html('<div class="empty-state"><i class="layui-icon layui-icon-close"></i><p>网络错误：' + error + '</p></div>');
        });
    }

    function renderPagination(total, totalPages, page){
        if(totalPages <= 1){
            $('#pagination').hide();
            return;
        }
        
        var html = '';
        html += '<button class="page-btn" onclick="goToPage(' + (page - 1) + ')" ' + (page <= 1 ? 'disabled' : '') + '>&lt;</button>';
        
        var startPage = Math.max(1, page - 2);
        var endPage = Math.min(totalPages, page + 2);
        
        if(startPage > 1){
            html += '<button class="page-btn" onclick="goToPage(1)">1</button>';
            if(startPage > 2) html += '<span class="page-info">...</span>';
        }
        
        for(var i = startPage; i <= endPage; i++){
            html += '<button class="page-btn ' + (i == page ? 'active' : '') + '" onclick="goToPage(' + i + ')">' + i + '</button>';
        }
        
        if(endPage < totalPages){
            if(endPage < totalPages - 1) html += '<span class="page-info">...</span>';
            html += '<button class="page-btn" onclick="goToPage(' + totalPages + ')">' + totalPages + '</button>';
        }
        
        html += '<button class="page-btn" onclick="goToPage(' + (page + 1) + ')" ' + (page >= totalPages ? 'disabled' : '') + '>&gt;</button>';
        html += '<span class="page-info">第 ' + page + '/' + totalPages + ' 页</span>';
        
        $('#pagination').html(html).show();
    }

    window.goToPage = function(page){
        if(page < 1) return;
        loadPlugins(page);
        $('html, body').animate({scrollTop: 0}, 300);
    };

    function renderPlugins(list){
        if(!list || list.length == 0){
            $('#pluginList').html('<div class="empty-state"><i class="layui-icon layui-icon-face-surprised"></i><p>暂无插件</p></div>');
            return;
        }
        var html = '<div class="plugin-grid">';
        list.forEach(function(item){
            var priceHtml = item.is_free 
                ? '<span class="price free"><i class="layui-icon layui-icon-ok-circle"></i> 免费</span>'
                : '<span class="price">¥' + item.price + '</span>';
            var thumbHtml = item.thumb 
                ? '<img src="' + item.thumb + '" alt="' + item.name + '">'
                : '<i class="layui-icon layui-icon-util"></i>';
            var pluginType = item.plugin_type || 'extension';
            var typeLabel = pluginType === 'payment' ? '支付插件' : '功能插件';
            var typeClass = pluginType === 'payment' ? 'payment' : 'extension';
            html += '<div class="plugin-card">' +
                '<div class="card-thumb">' + thumbHtml + 
                    '<span class="type-badge ' + typeClass + '">' + typeLabel + '</span>' +
                '</div>' +
                '<div class="card-content">' +
                    '<div class="card-title">' + item.name + '<span class="version">v' + item.version + '</span></div>' +
                    '<div class="card-desc">' + (item.description || '暂无描述') + '</div>' +
                    '<div class="card-meta">' +
                        '<span><i class="layui-icon layui-icon-user"></i>' + (item.author || '官方') + '</span>' +
                        '<span><i class="layui-icon layui-icon-download-circle"></i>' + (item.download_count || 0) + '</span>' +
                    '</div>' +
                '</div>' +
                '<div class="card-footer">' + priceHtml +
                    '<button class="install-btn" onclick="installPlugin(' + item.id + ', \'' + item.name.replace(/'/g, "\\'") + '\', ' + item.is_free + ', ' + item.price + ', \'' + pluginType + '\')">安装</button>' +
                '</div></div>';
        });
        html += '</div>';
        $('#pluginList').html(html);
    }

    window.installPlugin = function(id, name, isFree, price, pluginType){
        if(!userData){
            layer.msg('请先登录', {icon: 0, anim: 6});
            return;
        }
        
        pluginType = pluginType || 'extension';
        var typeLabel = pluginType === 'payment' ? '支付插件' : '功能插件';
        var msg = isFree ? '确定安装' + typeLabel + ' "' + name + '" ？' : '确定购买并安装' + typeLabel + ' "' + name + '" ？\n\n价格：¥' + price + '\n当前余额：¥' + userData.rmb;
        
        layer.confirm(msg, {icon: 3, title: '确认安装', btn: ['确定', '取消']}, function(idx){
            layer.close(idx);
            
            var progressIndex = layer.open({
                type: 1,
                title: '安装进度',
                area: ['420px', '220px'],
                closeBtn: 0,
                shadeClose: false,
                content: '<div class="progress-modal">' +
                    '<div class="progress-title">正在安装：' + name + '</div>' +
                    '<div class="progress-bar-wrap"><div class="progress-bar" id="progressBar" style="width:0%"></div></div>' +
                    '<div class="progress-text" id="progressText">准备中...</div></div>'
            });
            
            apiRequest('buy', {uid: userData.uid, token: userData.token, type: 'plugin', item_id: id}, 'POST', function(buyRes){
                if(buyRes.code != 0 && buyRes.msg != '您已购买过此商品'){
                    layer.close(progressIndex);
                    layer.msg(buyRes.msg || '购买失败', {icon: 2, anim: 6});
                    return;
                }
                
                if(buyRes.data && buyRes.data.balance){
                    userData.rmb = buyRes.data.balance;
                    showUserInfo();
                }
                
                $.post('plugin_install.php?act=install', {
                    item_id: id,
                    token: userData.token,
                    uid: userData.uid,
                    plugin_type: pluginType,
                    auth_domain: getCurrentAuthDomain()
                }, function(res){
                    if(res.code == 0){
                        $('#progressBar').css('width', '100%');
                        $('#progressText').text('安装完成！');
                        setTimeout(function(){
                            layer.close(progressIndex);
                            layer.msg('安装成功', {icon: 1, time: 1500}, function(){
                                window.location.href = './plugin_local.php';
                            });
                        }, 500);
                    } else {
                        layer.close(progressIndex);
                        layer.msg(res.msg || '安装失败', {icon: 2, anim: 6});
                    }
                }, 'json').fail(function(){
                    layer.close(progressIndex);
                    layer.msg('安装请求失败', {icon: 2});
                });
                
            }, function(error){
                layer.close(progressIndex);
                layer.msg('购买请求失败: ' + error, {icon: 2});
            });
        });
    };

    $('#searchBtn').click(function(){
        var keyword = $('#searchKeyword').val().toLowerCase();
        if(!keyword){
            loadPlugins(1);
            return;
        }
        
        apiRequest('plugin_list', {page: 1}, 'GET', function(res){
            if(res.code == 0){
                allPlugins = res.data.list || [];
                var filtered = allPlugins.filter(function(p){
                    return p.name.toLowerCase().indexOf(keyword) > -1 || (p.description && p.description.toLowerCase().indexOf(keyword) > -1);
                });
                $('#pageInfo').text('搜索结果：' + filtered.length + ' 个');
                renderPlugins(filtered);
                $('#pagination').hide();
            }
        });
    });

    $('#resetBtn').click(function(){
        $('#searchKeyword').val('');
        loadPlugins(1);
    });

    $('#searchKeyword').keydown(function(e){
        if(e.keyCode == 13) $('#searchBtn').click();
    });

    $(document).on('click', '#showLoginBtn', function(){
        layer.open({
            type: 1,
            title: '登录授权账号',
            area: ['420px', '320px'],
            shadeClose: true,
            content: '<div style="padding:24px;"><div style="margin-bottom:20px;padding:14px;background:linear-gradient(135deg,#409EFF 0%,#66b1ff 100%);border-radius:10px;color:#fff;font-size:13px;"><i class="layui-icon layui-icon-about"></i> 请使用授权站账号登录</div>' +
                '<form class="layui-form" id="loginForm">' +
                '<div class="layui-form-item"><label class="layui-form-label">用户名</label><div class="layui-input-block"><input type="text" name="user" class="layui-input" placeholder="请输入用户名" required></div></div>' +
                '<div class="layui-form-item"><label class="layui-form-label">密码</label><div class="layui-input-block"><input type="password" name="pass" class="layui-input" placeholder="请输入密码" required></div></div>' +
                '<div class="layui-form-item"><div class="layui-input-block"><button class="layui-btn layui-btn-fluid" style="background:linear-gradient(135deg,#409EFF 0%,#66b1ff 100%);border-radius:8px;" lay-submit lay-filter="loginSubmit">登 录</button></div></div></form></div>',
            success: function(){
                form.render();
                form.on('submit(loginSubmit)', function(data){
                    var load = layer.load(2, {shade: [0.3, '#000']});
                    data.field.app_uid = APP_UID;
                    apiRequest('login', data.field, 'POST', function(res){
                        layer.close(load);
                        if(res.code == 0){
                            userData = res.data;
                            localStorage.setItem('shop_token', res.data.token);
                            localStorage.setItem('shop_uid', res.data.uid);
                            showUserInfo();
                            layer.closeAll();
                            layer.msg('登录成功', {icon: 1});
                        } else {
                            layer.msg(res.msg, {icon: 2, anim: 6});
                        }
                    }, function(error){
                        layer.close(load);
                        layer.msg('网络错误: ' + error, {icon: 2});
                    });
                    return false;
                });
            }
        });
    });

    $(document).on('click', '#logoutBtn', function(){
        var token = localStorage.getItem('shop_token');
        var uid = localStorage.getItem('shop_uid');
        if(uid) apiRequest('logout', {token: token, uid: uid}, 'POST');
        clearLogin();
        layer.msg('已退出登录', {icon: 1});
    });

    checkLogin();
    loadPlugins(1);

    // 初始化线路切换
    updateDomainUI();
    $('#domainSwitch').on('change', function(){
        currentDomainIndex = this.checked ? 1 : 0;
        localStorage.setItem('auth_domain_index', currentDomainIndex);
        updateDomainUI();
        layer.msg('已切换到' + (currentDomainIndex === 0 ? '主线路' : '备用线路') + ': ' + AUTH_DOMAINS[currentDomainIndex].replace('https://', ''), {icon: 1, time: 1500});
    });
});
</script>
</body>
</html>
