<?php
include '../includes/common.php';
define('IN_CRONLITE', true);
include '../includes/func_helper.php';
checkProFeature('我的购买');
$title='我的购买';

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
.page-header .shop-stats { display: flex; gap: 30px; margin-top: 20px; }
.page-header .shop-stat-item { text-align: center; }
.page-header .shop-stat-item .num { font-size: 28px; font-weight: bold; }
.page-header .shop-stat-item .label { font-size: 12px; opacity: 0.8; }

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

.action-bar {
    background: #fff;
    border-radius: 12px;
    padding: 16px 24px;
    margin-bottom: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    display: flex;
    gap: 15px;
    align-items: center;
}
.action-bar .selected-info { color: #909399; font-size: 13px; margin-left: auto; }
.action-bar .selected-info span { color: #409EFF; font-weight: bold; }

.items-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }

.item-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    transition: all 0.3s;
    position: relative;
}
.item-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.12); }
.item-card.selected { border: 2px solid #409EFF; }
.item-card .card-checkbox { position: absolute; top: 12px; left: 12px; z-index: 10; }

.item-card .card-thumb {
    height: 140px;
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e7ed 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.item-card .card-thumb img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 20px;
    background: #fff;
}
.item-card .card-thumb i { font-size: 48px; color: #c0c4cc; }
.item-card .card-thumb .type-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    backdrop-filter: blur(10px);
}
.item-card .card-thumb .type-badge.plugin { background: rgba(102,126,234,0.9); color: #fff; }
.item-card .card-thumb .type-badge.template { background: rgba(17,153,142,0.9); color: #fff; }
.item-card .card-thumb .type-badge.payment { background: rgba(128,0,128,0.9); color: #fff; }
.item-card .card-thumb .type-badge.extension { background: rgba(102,126,234,0.9); color: #fff; }

.item-card .card-content { padding: 20px; }
.item-card .card-title {
    font-size: 16px;
    font-weight: 600;
    color: #303133;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.item-card .card-title .version {
    font-size: 12px;
    color: #909399;
    font-weight: normal;
    background: #f5f7fa;
    padding: 2px 8px;
    border-radius: 4px;
}
.item-card .card-meta {
    display: flex;
    gap: 16px;
    margin-top: 12px;
    font-size: 12px;
    color: #909399;
}
.item-card .card-meta i { margin-right: 4px; }

.item-card .card-footer {
    padding: 16px 20px;
    background: #fafafa;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.item-card .card-footer .type-tags { display: flex; gap: 8px; }
.item-card .card-footer .type-tag {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
}
.item-card .card-footer .type-tag.plugin { background: rgba(64,158,255,0.1); color: #409EFF; }
.item-card .card-footer .type-tag.template { background: rgba(103,194,58,0.1); color: #67C23A; }
.item-card .card-footer .type-tag.payment { background: rgba(128,0,128,0.1); color: #800080; }
.item-card .card-footer .type-tag.extension { background: rgba(64,158,255,0.1); color: #409EFF; }
.item-card .card-footer .btn-group { display: flex; gap: 8px; }
.item-card .card-footer .install-btn {
    padding: 8px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
    background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
}
.item-card .card-footer .install-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(64,158,255,0.4); }
.item-card .card-footer .delete-btn {
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 14px;
    border: 1px solid #dcdfe6;
    background: #fff;
    color: #909399;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.item-card .card-footer .delete-btn:hover { border-color: #F56C6C; color: #F56C6C; }

.empty-state { text-align: center; padding: 80px 20px; background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
.empty-state i { font-size: 64px; color: #c0c4cc; margin-bottom: 20px; }
.empty-state h3 { font-size: 18px; color: #606266; margin-bottom: 10px; }
.empty-state p { font-size: 14px; color: #909399; margin-bottom: 20px; }

.login-prompt { text-align: center; padding: 60px 20px; }
.login-prompt .icon-box {
    width: 100px;
    height: 100px;
    margin: 0 auto 20px;
    background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.login-prompt .icon-box i { font-size: 50px; color: #fff; }
.login-prompt h3 { font-size: 20px; color: #303133; margin-bottom: 10px; }
.login-prompt p { font-size: 14px; color: #909399; margin-bottom: 25px; }

@media (max-width: 768px) {
    .page-container { padding: 12px; }
    .items-grid { grid-template-columns: 1fr; }
    .page-header { padding: 20px; }
    .page-header .title { font-size: 20px; }
}
</style>

<div class="page-container">
    <div class="page-header">
        <div class="title-row">
            <div>
                <h1 class="title">📦 我的购买</h1>
                <p class="subtitle">管理您已购买的插件和模板，支持一键安装到服务器</p>
            </div>
        </div>
        <div class="shop-stats">
            <div class="shop-stat-item">
                <div class="num" id="total_items">-</div>
                <div class="label">已购总数</div>
            </div>
            <div class="shop-stat-item">
                <div class="num" id="plugin_count">-</div>
                <div class="label">插件数量</div>
            </div>
            <div class="shop-stat-item">
                <div class="num" id="template_count">-</div>
                <div class="label">模板数量</div>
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
                <div style="font-size:12px;color:#909399;">登录后查看您的购买记录</div>
            </div>
        </div>
        <button class="el-button el-button--primary" id="showLoginBtn">登录授权账号</button>
    </div>

    <div class="action-bar" id="actionBar" style="display:none;">
        <form class="layui-form" id="actionForm">
            <input type="checkbox" id="selectAll" lay-skin="primary" lay-filter="selectAll" title="全选">
        </form>
        <button class="el-button el-button--danger" id="deleteSelected" disabled>
            <i class="layui-icon layui-icon-delete"></i> 删除选中
        </button>
        <span class="selected-info">已选择 <span id="selectedCount">0</span> 项</span>
    </div>

    <div id="itemsContainer">
        <div class="empty-state" id="loadingState">
            <i class="layui-icon layui-icon-loading layui-anim layui-anim-rotate layui-anim-loop"></i>
            <p>加载中...</p>
        </div>
    </div>
</div>

<script type="text/javascript" src="../assets/iframe/libs/layui/layui.js"></script>
<script>
var AUTH_DOMAINS = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];
var APP_UID = <?php echo $app_uid; ?>;
var currentDomainIndex = 0;
var userData = null;
var allItems = [];

function getAuthApi(){
    return AUTH_DOMAINS[currentDomainIndex] + '/shop_api.php';
}

function switchDomain(){
    currentDomainIndex = (currentDomainIndex + 1) % AUTH_DOMAINS.length;
    console.log('切换到域名: ' + AUTH_DOMAINS[currentDomainIndex]);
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

layui.use(['layer', 'form', 'element'], function(){
    var $ = layui.jquery;
    var layer = layui.layer;
    var form = layui.form;
    var element = layui.element;

    function checkLogin(){
        var token = localStorage.getItem('shop_token');
        var uid = localStorage.getItem('shop_uid');
        if(token && uid){
            apiRequest('check_login', {token: token, uid: uid}, 'POST', function(res){
                if(res.code == 0){
                    userData = res.data;
                    userData.token = token;
                    showUserInfo();
                    loadItems();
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
        $('#itemsContainer').html('<div class="login-prompt"><div class="icon-box"><i class="layui-icon layui-icon-username"></i></div><h3>请先登录</h3><p>登录后查看您的购买记录</p><button class="el-button el-button--primary" id="showLoginBtn2">登录授权账号</button></div>');
    }

    function loadItems(){
        apiRequest('my_items', {uid: userData.uid, token: userData.token}, 'POST', function(res){
            if(res.code == 0){
                allItems = res.data.list || [];
                var pluginCount = allItems.filter(function(i){ return i.type == 'plugin'; }).length;
                var templateCount = allItems.filter(function(i){ return i.type == 'template'; }).length;
                $('#total_items').text(allItems.length);
                $('#plugin_count').text(pluginCount);
                $('#template_count').text(templateCount);
                renderItems(allItems);
                if(allItems.length > 0) $('#actionBar').show();
            } else {
                $('#itemsContainer').html('<div class="empty-state"><i class="layui-icon layui-icon-face-cry"></i><h3>加载失败</h3><p>' + (res.msg || '未知错误') + '</p></div>');
            }
        }, function(error){
            $('#itemsContainer').html('<div class="empty-state"><i class="layui-icon layui-icon-close"></i><h3>网络错误</h3><p>' + error + '</p></div>');
        });
    }

    function renderItems(list){
        if(!list || list.length == 0){
            $('#itemsContainer').html('<div class="empty-state"><i class="layui-icon layui-icon-inbox"></i><h3>暂无购买记录</h3><p>前往插件市场或模板中心选购</p><a href="./plugin_shop.php" class="el-button el-button--primary" style="margin-top:15px;">前往插件市场</a></div>');
            return;
        }
        var html = '<div class="items-grid">';
        list.forEach(function(item){
            if(!item || !item.type) return;
            
            var typeClass = item.type == 'plugin' ? 'plugin' : 'template';
            var typeName = item.type == 'plugin' ? '插件' : '模板';
            var itemName = item.name || '未知项目';
            var itemVersion = item.version || '1.0.0';
            var itemTime = item.create_time || '未知时间';
            var itemId = item.item_id || 0;
            var recordId = item.id || 0;
            var itemThumb = item.thumb || '';
            var pluginType = item.plugin_type || 'extension';
            
            var thumbHtml = '';
            if(itemThumb){
                thumbHtml = '<img src="' + itemThumb + '">';
            } else {
                var typeIcon = item.type == 'plugin' ? 'layui-icon-util' : 'layui-icon-template';
                thumbHtml = '<i class="layui-icon ' + typeIcon + '"></i>';
            }
            
            var typeTagHtml = '';
            if(item.type == 'plugin'){
                var ptClass = pluginType == 'payment' ? 'payment' : 'extension';
                var ptName = pluginType == 'payment' ? '支付插件' : '功能插件';
                typeTagHtml = '<span class="type-tag ' + ptClass + '">' + ptName + '</span>';
            } else {
                typeTagHtml = '<span class="type-tag template">模板</span>';
            }
            
            html += '<div class="item-card" data-id="' + recordId + '" data-type="' + item.type + '" data-item-id="' + itemId + '">' +
                '<div class="card-checkbox"><input type="checkbox" lay-skin="primary" lay-filter="itemCheck" value="' + recordId + '" data-type="' + item.type + '"></div>' +
                '<div class="card-thumb">' + thumbHtml + '<span class="type-badge ' + typeClass + '">' + typeName + '</span></div>' +
                '<div class="card-content">' +
                    '<div class="card-title">' + itemName + '<span class="version">v' + itemVersion + '</span></div>' +
                    '<div class="card-meta">' +
                        '<span><i class="layui-icon layui-icon-time"></i>' + itemTime + '</span>' +
                    '</div>' +
                '</div>' +
                '<div class="card-footer">' +
                    '<div class="type-tags">' + typeTagHtml + '</div>' +
                    '<div class="btn-group">' +
                        '<button class="install-btn" onclick="installItem(\'' + item.type + '\',' + itemId + ',\'' + itemName.replace(/'/g, "\\'") + '\',\'' + pluginType + '\')"><i class="layui-icon layui-icon-download-circle"></i> 安装</button>' +
                        '<button class="delete-btn" onclick="deleteSingle(' + recordId + ',\'' + item.type + '\',\'' + itemName.replace(/'/g, "\\'") + '\')"><i class="layui-icon layui-icon-delete"></i></button>' +
                    '</div>' +
                '</div></div>';
        });
        html += '</div>';
        $('#itemsContainer').html(html);
        form.render();
    }

    window.installItem = function(type, itemId, name, pluginType){
        if(!userData) return;
        
        var typeLabel = type == 'plugin' ? '插件' : '模板';
        var installType = pluginType || 'extension';
        
        layer.confirm('确定要安装' + typeLabel + '【' + name + '】到服务器吗？<br><span style="color:#909399;font-size:12px;">安装后将自动解压到对应目录</span>', {
            icon: 3, 
            title: '确认安装',
            btn: ['确定安装', '取消']
        }, function(index){
            layer.close(index);
            
            var progressIndex = layer.open({
                type: 1,
                title: '安装进度',
                area: ['420px', '240px'],
                closeBtn: 0,
                shadeClose: false,
                content: '<div style="padding:24px;text-align:center;">' +
                    '<div style="margin-bottom:20px;font-size:16px;font-weight:600;color:#303133;">正在安装：' + name + '</div>' +
                    '<div style="background:#f5f7fa;border-radius:10px;height:12px;overflow:hidden;margin-bottom:16px;">' +
                    '<div id="installProgress" style="height:100%;background:linear-gradient(90deg,#409EFF 0%,#66b1ff 100%);border-radius:10px;transition:width 0.3s;width:0%;"></div></div>' +
                    '<div id="installStatus" style="font-size:14px;color:#606266;">准备中...</div></div>'
            });
            
            $('#installProgress').css('width', '20%');
            $('#installStatus').text('正在下载...');
            
            $.ajax({
                url: 'plugin_install.php?act=install',
                type: 'POST',
                data: {
                    item_id: itemId,
                    token: userData.token,
                    uid: userData.uid,
                    plugin_type: installType
                },
                dataType: 'json',
                timeout: 300000,
                success: function(res){
                    if(res.code == 0){
                        $('#installProgress').css('width', '100%');
                        $('#installStatus').html('<span style="color:#67c23a;"><i class="layui-icon layui-icon-ok-circle"></i> 安装成功！</span>');
                        
                        setTimeout(function(){
                            layer.close(progressIndex);
                            layer.msg(typeLabel + '安装成功', {icon: 1, time: 2000}, function(){
                                layer.confirm('安装成功！是否前往插件管理查看？', {
                                    icon: 1,
                                    title: '安装完成',
                                    btn: ['前往查看', '关闭']
                                }, function(idx){
                                    layer.close(idx);
                                    window.location.href = 'plugin_local.php';
                                });
                            });
                        }, 800);
                    } else {
                        layer.close(progressIndex);
                        layer.msg(res.msg || '安装失败', {icon: 2, anim: 6});
                    }
                },
                error: function(xhr, status, error){
                    layer.close(progressIndex);
                    if(status === 'timeout'){
                        layer.msg('安装超时，请稍后重试', {icon: 2});
                    } else {
                        layer.msg('安装失败：' + (error || '网络错误'), {icon: 2});
                    }
                }
            });
        });
    };

    window.deleteSingle = function(id, type, name){
        layer.confirm('确定要删除【' + name + '】的购买记录吗？', {icon: 3, title: '确认删除'}, function(idx){
            layer.close(idx);
            var load = layer.load(2, {shade: [0.3, '#000']});
            apiRequest('delete_item', {uid: userData.uid, token: userData.token, id: id, type: type}, 'POST', function(res){
                layer.close(load);
                if(res.code == 0){
                    layer.msg('删除成功', {icon: 1});
                    loadItems();
                } else {
                    layer.msg(res.msg || '删除失败', {icon: 2});
                }
            }, function(error){
                layer.close(load);
                layer.msg('网络错误: ' + error, {icon: 2});
            });
        });
    };

    form.on('checkbox(selectAll)', function(data){
        var checked = data.elem.checked;
        $('input[lay-filter="itemCheck"]').prop('checked', checked);
        form.render('checkbox');
        updateSelectedCount();
    });

    form.on('checkbox(itemCheck)', function(){
        updateSelectedCount();
    });

    function updateSelectedCount(){
        var count = $('input[lay-filter="itemCheck"]:checked').length;
        $('#selectedCount').text(count);
        $('#deleteSelected').prop('disabled', count == 0);
    }

    $('#deleteSelected').click(function(){
        var ids = [];
        $('input[lay-filter="itemCheck"]:checked').each(function(){
            ids.push($(this).val());
        });
        if(ids.length == 0) return;
        
        layer.confirm('确定要删除选中的 ' + ids.length + ' 条记录吗？', {icon: 3, title: '确认删除'}, function(idx){
            layer.close(idx);
            var load = layer.load(2, {shade: [0.3, '#000']});
            var success = 0, failed = 0;
            var completed = 0;
            
            ids.forEach(function(id){
                apiRequest('delete_item', {uid: userData.uid, token: userData.token, id: id}, 'POST', function(res){
                    completed++;
                    if(res.code == 0) success++; else failed++;
                    if(completed == ids.length){
                        layer.close(load);
                        layer.msg('删除完成，成功 ' + success + ' 条，失败 ' + failed + ' 条', {icon: success > 0 ? 1 : 2});
                        loadItems();
                    }
                }, function(error){
                    completed++;
                    failed++;
                    if(completed == ids.length){
                        layer.close(load);
                        layer.msg('删除完成，成功 ' + success + ' 条，失败 ' + failed + ' 条', {icon: 2});
                        loadItems();
                    }
                });
            });
        });
    });

    $(document).on('click', '#showLoginBtn, #showLoginBtn2', function(){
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
                            loadItems();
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
});
</script>
</body>
</html>
