<?php
/**
 * 安全口令管理
**/
include("../includes/common.php");

use lib\SecurityToken;
use lib\AdminLoginLogger;
use lib\AdminSessionManager;

$securityToken = new SecurityToken();
$loginLogger = new AdminLoginLogger();
$sessionManager = new AdminSessionManager();

if(isset($_GET['act'])){
    header('Content-Type: application/json; charset=utf-8');
    
    if($_GET['act'] == 'get_config'){
        $configs = $DB->getAll("SELECT config_key, config_value FROM `pre_admin_security_config`");
        $result = [];
        foreach($configs as $row){
            $result[$row['config_key']] = $row['config_value'];
        }
        exit(json_encode(['code'=>0, 'data'=>$result]));
    }
    
    if($_GET['act'] == 'save_config'){
        $configs = $_POST['configs'] ?? [];
        
        if(empty($configs)){
            exit(json_encode(['code'=>-1, 'msg'=>'没有接收到配置数据']));
        }
        
        try {
            foreach($configs as $key => $value){
                $DB->exec(
                    "UPDATE `pre_admin_security_config` SET config_value=?, updated_time=NOW() WHERE config_key=?",
                    [$value, $key]
                );
            }
            
            exit(json_encode(['code'=>0, 'msg'=>'保存成功']));
        } catch(Exception $e) {
            exit(json_encode(['code'=>-1, 'msg'=>'保存失败: ' . $e->getMessage()]));
        }
    }
    
    if($_GET['act'] == 'get_token_info'){
        $adminUser = $conf['admin_user'];
        $tokenInfo = $securityToken->getTokenInfo($adminUser);
        
        if($tokenInfo){
            unset($tokenInfo['token_secret']);
            unset($tokenInfo['token_salt']);
            exit(json_encode(['code'=>0, 'data'=>$tokenInfo]));
        }else{
            exit(json_encode(['code'=>0, 'data'=>null]));
        }
    }
    
    if($_GET['act'] == 'create_token'){
        $tokenType = intval($_POST['token_type'] ?? 1);
        $adminUser = $conf['admin_user'];
        
        try {
            $result = $securityToken->createToken($adminUser, $tokenType);
            exit(json_encode(['code'=>0, 'msg'=>'创建成功', 'data'=>$result]));
        } catch(Exception $e) {
            exit(json_encode(['code'=>-1, 'msg'=>'创建失败: ' . $e->getMessage()]));
        }
    }
    
    if($_GET['act'] == 'enable_token'){
        $adminUser = $conf['admin_user'];
        
        try {
            $securityToken->enableToken($adminUser);
            exit(json_encode(['code'=>0, 'msg'=>'启用成功']));
        } catch(Exception $e) {
            exit(json_encode(['code'=>-1, 'msg'=>'启用失败: ' . $e->getMessage()]));
        }
    }
    
    if($_GET['act'] == 'disable_token'){
        $adminUser = $conf['admin_user'];
        
        try {
            $securityToken->disableToken($adminUser);
            exit(json_encode(['code'=>0, 'msg'=>'禁用成功']));
        } catch(Exception $e) {
            exit(json_encode(['code'=>-1, 'msg'=>'禁用失败: ' . $e->getMessage()]));
        }
    }
    
    if($_GET['act'] == 'reset_token'){
        $adminUser = $conf['admin_user'];
        
        try {
            $result = $securityToken->updateToken($adminUser);
            exit(json_encode(['code'=>0, 'msg'=>'重置成功', 'data'=>$result]));
        } catch(Exception $e) {
            exit(json_encode(['code'=>-1, 'msg'=>'重置失败: ' . $e->getMessage()]));
        }
    }
    
    if($_GET['act'] == 'unlock_account'){
        $adminUser = $conf['admin_user'];
        
        try {
            $securityToken->unlockAccount($adminUser);
            exit(json_encode(['code'=>0, 'msg'=>'解锁成功']));
        } catch(Exception $e) {
            exit(json_encode(['code'=>-1, 'msg'=>'解锁失败: ' . $e->getMessage()]));
        }
    }
    
    if($_GET['act'] == 'get_login_logs'){
        $page = intval($_GET['page'] ?? 1);
        $pageSize = intval($_GET['page_size'] ?? 20);
        
        $filters = [];
        if(!empty($_GET['admin_user'])){
            $filters['admin_user'] = $_GET['admin_user'];
        }
        if(!empty($_GET['login_ip'])){
            $filters['login_ip'] = $_GET['login_ip'];
        }
        if(isset($_GET['login_status']) && $_GET['login_status'] !== ''){
            $filters['login_status'] = $_GET['login_status'];
        }
        if(!empty($_GET['date_start'])){
            $filters['date_start'] = $_GET['date_start'];
        }
        if(!empty($_GET['date_end'])){
            $filters['date_end'] = $_GET['date_end'];
        }
        
        $result = $loginLogger->getLoginLogs($page, $pageSize, $filters);
        
        exit(json_encode(['code'=>0, 'data'=>$result]));
    }
    
    if($_GET['act'] == 'get_login_stats'){
        $days = intval($_GET['days'] ?? 7);
        $stats = $loginLogger->getLoginStats($days);
        
        exit(json_encode(['code'=>0, 'data'=>$stats]));
    }
    
    if($_GET['act'] == 'get_active_sessions'){
        $adminUser = $conf['admin_user'];
        $sessions = $sessionManager->getActiveSessions($adminUser);
        
        exit(json_encode(['code'=>0, 'data'=>$sessions]));
    }
    
    if($_GET['act'] == 'invalidate_session'){
        $sessionId = $_POST['session_id'] ?? '';
        if(empty($sessionId)){
            exit(json_encode(['code'=>-1, 'msg'=>'会话ID不能为空']));
        }
        
        try {
            $sessionManager->invalidateSession($sessionId);
            exit(json_encode(['code'=>0, 'msg'=>'会话已失效']));
        } catch(Exception $e) {
            exit(json_encode(['code'=>-1, 'msg'=>'注销失败: ' . $e->getMessage()]));
        }
    }
    
    if($_GET['act'] == 'clean_old_logs'){
        $days = intval($_POST['days'] ?? 90);
        
        try {
            $count = $loginLogger->cleanOldLogs($days);
            exit(json_encode(['code'=>0, 'msg'=>"已清理{$count}条日志"]));
        } catch(Exception $e) {
            exit(json_encode(['code'=>-1, 'msg'=>'清理失败: ' . $e->getMessage()]));
        }
    }
    
    exit(json_encode(['code'=>-1, 'msg'=>'未知操作']));
}

$title='安全口令管理';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
?>

<style>
.security-card {
    background: #fff;
    border-radius: 2px;
    box-shadow: 0 1px 2px -2px rgba(0, 0, 0, 0.16), 0 3px 6px 0 rgba(0, 0, 0, 0.12), 0 5px 12px 4px rgba(0, 0, 0, 0.09);
    margin-bottom: 16px;
}
.security-card-header {
    padding: 16px 24px;
    border-bottom: 1px solid #f0f0f0;
    font-size: 16px;
    font-weight: 500;
    color: rgba(0, 0, 0, 0.85);
}
.security-card-body {
    padding: 24px;
}
.token-display {
    background: #f5f5f5;
    border: 1px solid #d9d9d9;
    border-radius: 2px;
    padding: 12px 16px;
    font-family: 'Courier New', monospace;
    font-size: 18px;
    font-weight: bold;
    letter-spacing: 2px;
    text-align: center;
    margin: 16px 0;
}
.qrcode-container {
    text-align: center;
    margin: 16px 0;
}
.qrcode-container img {
    max-width: 200px;
    border: 1px solid #d9d9d9;
    padding: 8px;
    border-radius: 2px;
}
.status-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 2px;
    font-size: 12px;
    font-weight: 500;
}
.status-enabled {
    background-color: #f6ffed;
    color: #52c41a;
    border: 1px solid #b7eb8f;
}
.status-disabled {
    background-color: #fafafa;
    color: rgba(0, 0, 0, 0.65);
    border: 1px solid #d9d9d9;
}
.status-locked {
    background-color: #fff2f0;
    color: #ff4d4f;
    border: 1px solid #ffccc7;
}
.config-item {
    margin-bottom: 20px;
}
.config-item label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: rgba(0, 0, 0, 0.85);
}
.config-item .help-text {
    font-size: 12px;
    color: rgba(0, 0, 0, 0.45);
    margin-top: 4px;
}
</style>

<div class="container" style="padding-top:70px;">
    <div class="col-md-12 center-block" style="float: none;">
        
        <ul class="nav nav-tabs" style="margin-bottom: 20px;">
            <li class="active"><a href="#tab-config" data-toggle="tab">基本配置</a></li>
            <li><a href="#tab-token" data-toggle="tab">口令管理</a></li>
            <li><a href="#tab-logs" data-toggle="tab">登录日志</a></li>
            <li><a href="#tab-sessions" data-toggle="tab">会话管理</a></li>
        </ul>
        
        <div class="tab-content">
            <div class="tab-pane active" id="tab-config">
                <div class="security-card">
                    <div class="security-card-header">安全口令配置</div>
                    <div class="security-card-body">
                        <form id="configForm">
                            <div class="config-item">
                                <label>启用安全口令</label>
                                <select name="security_token_enabled" class="form-control" style="width:200px;">
                                    <option value="0">关闭</option>
                                    <option value="1">开启</option>
                                </select>
                                <div class="help-text">开启后,登录时需要验证安全口令</div>
                            </div>
                            
                            <div class="config-item">
                                <label>默认口令类型</label>
                                <select name="default_token_type" class="form-control" style="width:200px;">
                                    <option value="1">静态安全口令</option>
                                    <option value="2">谷歌验证器</option>
                                </select>
                                <div class="help-text">选择默认的安全口令验证方式</div>
                            </div>
                            
                            <div class="config-item">
                                <label>最大失败尝试次数</label>
                                <input type="number" name="max_failed_attempts" value="5" min="1" max="10" class="form-control" style="width:200px;">
                                <div class="help-text">超过此次数后账户将被锁定</div>
                            </div>
                            
                            <div class="config-item">
                                <label>账户锁定时长(秒)</label>
                                <input type="number" name="lock_duration" value="1800" min="60" class="form-control" style="width:200px;">
                                <div class="help-text">账户被锁定后的持续时间</div>
                            </div>
                            
                            <div class="config-item">
                                <label>会话超时时间(秒)</label>
                                <input type="number" name="session_timeout" value="7200" min="300" class="form-control" style="width:200px;">
                                <div class="help-text">用户无操作自动登出时间</div>
                            </div>
                            
                            <div class="config-item">
                                <label>安全口令长度</label>
                                <input type="number" name="token_length" value="6" min="4" max="8" class="form-control" style="width:200px;">
                                <div class="help-text">静态安全口令的位数</div>
                            </div>
                            
                            <div class="config-item">
                                <label>谷歌验证器发行者名称</label>
                                <input type="text" name="google_issuer" value="支付管理系统" class="form-control" style="width:300px;">
                                <div class="help-text">显示在谷歌验证器中的应用名称</div>
                            </div>
                            
                            <div class="config-item">
                                <label>登录日志保留天数</label>
                                <input type="number" name="login_log_retention" value="90" min="7" max="365" class="form-control" style="width:200px;">
                                <div class="help-text">超过此天数的日志将被自动清理</div>
                            </div>
                            
                            <div class="config-item">
                                <label>启用IP白名单</label>
                                <select name="ip_whitelist_enabled" class="form-control" style="width:200px;">
                                    <option value="0">关闭</option>
                                    <option value="1">开启</option>
                                </select>
                                <div class="help-text">开启后,只有白名单中的IP可以登录</div>
                            </div>
                            
                            <div class="config-item">
                                <label>IP白名单列表</label>
                                <textarea name="ip_whitelist" placeholder="多个IP用逗号分隔,支持CIDR格式如: 192.168.1.0/24" class="form-control" style="width:400px;height:100px;"></textarea>
                                <div class="help-text">留空表示不限制IP</div>
                            </div>
                            
                            <div class="config-item">
                                <label>启用安全告警</label>
                                <select name="security_alert_enabled" class="form-control" style="width:200px;">
                                    <option value="0">关闭</option>
                                    <option value="1">开启</option>
                                </select>
                                <div class="help-text">开启后,异常登录将发送邮件告警</div>
                            </div>
                            
                            <div class="config-item">
                                <label>安全告警邮箱</label>
                                <input type="email" name="alert_email" placeholder="接收安全告警的邮箱地址" class="form-control" style="width:300px;">
                            </div>
                            
                            <button type="button" class="btn btn-primary" onclick="saveConfig()">保存配置</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="tab-pane" id="tab-token">
                <div class="security-card">
                    <div class="security-card-header">安全口令管理</div>
                    <div class="security-card-body" id="tokenManagement">
                        <div style="text-align:center;padding:40px;">
                            <i class="fa fa-spinner fa-spin" style="font-size:30px;"></i>
                            <p style="margin-top:10px;">加载中...</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="tab-pane" id="tab-logs">
                <div class="security-card">
                    <div class="security-card-header">登录日志查询</div>
                    <div class="security-card-body">
                        <form id="logFilterForm" style="margin-bottom:20px;">
                            <div class="form-inline">
                                <div class="form-group" style="margin-right:15px;">
                                    <label>用户名</label>
                                    <input type="text" name="admin_user" placeholder="用户名" class="form-control">
                                </div>
                                <div class="form-group" style="margin-right:15px;">
                                    <label>IP地址</label>
                                    <input type="text" name="login_ip" placeholder="IP地址" class="form-control">
                                </div>
                                <div class="form-group" style="margin-right:15px;">
                                    <label>状态</label>
                                    <select name="login_status" class="form-control">
                                        <option value="">全部</option>
                                        <option value="1">成功</option>
                                        <option value="0">失败</option>
                                    </select>
                                </div>
                                <button type="button" class="btn btn-primary" onclick="loadLoginLogs()">查询</button>
                            </div>
                        </form>
                        
                        <table class="table table-striped table-hover table-bordered" id="loginLogsTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>用户名</th>
                                    <th>登录类型</th>
                                    <th>状态</th>
                                    <th>IP地址</th>
                                    <th>登录地点</th>
                                    <th>设备信息</th>
                                    <th>失败原因</th>
                                    <th>登录时间</th>
                                </tr>
                            </thead>
                            <tbody id="loginLogsBody">
                            </tbody>
                        </table>
                        
                        <div id="logsPagination" style="text-align:center;margin-top:20px;"></div>
                    </div>
                </div>
            </div>
            
            <div class="tab-pane" id="tab-sessions">
                <div class="security-card">
                    <div class="security-card-header">活跃会话管理</div>
                    <div class="security-card-body">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th>会话ID</th>
                                    <th>登录IP</th>
                                    <th>设备信息</th>
                                    <th>创建时间</th>
                                    <th>最后活跃</th>
                                    <th>过期时间</th>
                                    <th>操作</th>
                                </tr>
                            </thead>
                            <tbody id="activeSessionsBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

<script>
$(document).ready(function(){
    loadConfig();
    loadTokenInfo();
    loadLoginLogs();
    loadActiveSessions();
});

function loadConfig(){
    $.get('?act=get_config', function(data){
        if(data.code === 0){
            var configs = data.data;
            
            for(var key in configs){
                var input = $('[name="' + key + '"]');
                if(input.length > 0){
                    input.val(configs[key]);
                }
            }
        }
    });
}

function saveConfig(){
    var configs = {};
    
    $('#configForm input, #configForm select, #configForm textarea').each(function(){
        configs[$(this).attr('name')] = $(this).val();
    });
    
    var loadIndex = layer.load(1);
    
    $.ajax({
        url: '?act=save_config',
        type: 'POST',
        data: {configs: configs},
        dataType: 'json',
        success: function(data){
            layer.close(loadIndex);
            if(data.code === 0){
                layer.msg('保存成功', {icon: 1, time: 2000});
            }else{
                layer.msg(data.msg || '保存失败', {icon: 2, time: 3000});
            }
        },
        error: function(xhr, status, error){
            layer.close(loadIndex);
            layer.alert('请求失败: ' + error + '<br>请检查网络连接', {icon: 2});
        }
    });
}

function loadTokenInfo(){
    $.get('?act=get_token_info', function(data){
        if(data.code === 0){
            renderTokenManagement(data.data);
        }
    });
}

function renderTokenManagement(tokenInfo){
    var html = '';
    
    if(!tokenInfo){
        html = '<div style="text-align:center;padding:40px;">' +
            '<p style="margin-bottom:20px;">您还未创建安全口令</p>' +
            '<button class="btn btn-primary" onclick="createToken(1)">创建静态口令</button> ' +
            '<button class="btn btn-success" onclick="createToken(2)">创建谷歌验证器</button>' +
            '</div>';
    }else{
        var statusBadge = '';
        if(tokenInfo.is_enabled == 1){
            if(tokenInfo.lock_until && new Date(tokenInfo.lock_until) > new Date()){
                statusBadge = '<span class="status-badge status-locked">已锁定</span>';
            }else{
                statusBadge = '<span class="status-badge status-enabled">已启用</span>';
            }
        }else{
            statusBadge = '<span class="status-badge status-disabled">未启用</span>';
        }
        
        var tokenTypeText = tokenInfo.token_type == 1 ? '静态安全口令' : '谷歌验证器';
        var otherTypeText = tokenInfo.token_type == 1 ? '谷歌验证器' : '静态安全口令';
        var otherTypeValue = tokenInfo.token_type == 1 ? 2 : 1;
        
        html = '<div class="row">' +
            '<div class="col-md-6">' +
            '<div class="security-card">' +
            '<div class="security-card-header">口令信息</div>' +
            '<div class="security-card-body">' +
            '<p><strong>口令类型：</strong>' + tokenTypeText + '</p>' +
            '<p><strong>状态：</strong>' + statusBadge + '</p>' +
            '<p><strong>失败次数：</strong>' + tokenInfo.failed_attempts + '</p>' +
            '<p><strong>创建时间：</strong>' + tokenInfo.created_time + '</p>';
        
        if(tokenInfo.last_used_time){
            html += '<p><strong>最后使用：</strong>' + tokenInfo.last_used_time + '</p>';
        }
        
        if(tokenInfo.lock_until && new Date(tokenInfo.lock_until) > new Date()){
            html += '<p><strong>锁定至：</strong>' + tokenInfo.lock_until + '</p>';
        }
        
        html += '<div style="margin-top:20px;">';
        
        if(tokenInfo.is_enabled == 1){
            html += '<button class="btn btn-danger" onclick="disableToken()">禁用口令</button> ';
        }else{
            html += '<button class="btn btn-primary" onclick="enableToken()">启用口令</button> ';
        }
        
        html += '<button class="btn btn-warning" onclick="resetToken()">重置口令</button> ';
        
        if(tokenInfo.lock_until && new Date(tokenInfo.lock_until) > new Date()){
            html += '<button class="btn btn-info" onclick="unlockAccount()">解锁账户</button>';
        }
        
        html += '</div></div></div></div>';
        
        if(tokenInfo.token_type == 2 && tokenInfo.google_secret){
            html += '<div class="col-md-6">' +
                '<div class="security-card">' +
                '<div class="security-card-header">谷歌验证器</div>' +
                '<div class="security-card-body">' +
                '<p><strong>密钥：</strong><code style="background:#f5f5f5;padding:2px 8px;border-radius:2px;">' + tokenInfo.google_secret + '</code></p>' +
                '<p style="margin-top:10px;font-size:12px;color:#666;">请使用谷歌验证器扫描下方二维码或手动输入密钥</p>' +
                '<div class="qrcode-container">' +
                '<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent('otpauth://totp/' + encodeURIComponent('<?php echo $conf["admin_user"]?>') + '?secret=' + tokenInfo.google_secret + '&issuer=<?php echo urlencode($conf["title"])?>') + '" alt="QR Code">' +
                '</div></div></div></div>';
        }
        
        html += '</div>';
        
        html += '<div class="security-card" style="margin-top:20px;">' +
            '<div class="security-card-header">切换口令类型</div>' +
            '<div class="security-card-body">' +
            '<p>当前使用：<strong>' + tokenTypeText + '</strong></p>' +
            '<p style="margin-bottom:15px;">切换后将生成新的' + otherTypeText + '，原口令将失效</p>' +
            '<button class="btn btn-info" onclick="switchTokenType(' + otherTypeValue + ')">切换为' + otherTypeText + '</button>' +
            '</div></div>';
    }
    
    $('#tokenManagement').html(html);
}

function switchTokenType(newType){
    var typeText = newType == 1 ? '静态安全口令' : '谷歌验证器';
    
    layer.confirm('切换后原口令将失效，确定要切换为' + typeText + '吗?', {icon: 3, title:'提示'}, function(index){
        $.ajax({
            url: '?act=create_token',
            type: 'POST',
            data: {token_type: newType},
            dataType: 'json',
            success: function(data){
                layer.close(index);
                
                if(data.code === 0){
                    var result = data.data;
                    var content = '';
                    
                    if(result.token_type == 1){
                        content = '<div style="text-align:center;padding:20px;">' +
                            '<p style="margin-bottom:10px;"><strong>您的新静态安全口令：</strong></p>' +
                            '<div class="token-display">' + result.token + '</div>' +
                            '<p style="color:#ff4d4f;font-size:12px;">请妥善保管此口令,系统不会再次显示!</p>' +
                            '</div>';
                    }else{
                        content = '<div style="text-align:center;padding:20px;">' +
                            '<p style="margin-bottom:10px;"><strong>新的谷歌验证器密钥：</strong></p>' +
                            '<div class="token-display">' + result.google_secret + '</div>' +
                            '<div class="qrcode-container">' +
                            '<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(result.qrcode_url) + '" alt="QR Code">' +
                            '</div>' +
                            '<p style="color:#ff4d4f;font-size:12px;">请使用谷歌验证器扫描二维码或手动输入密钥!</p>' +
                            '</div>';
                    }
                    
                    layer.open({
                        type: 1,
                        title: '切换成功',
                        area: ['450px', 'auto'],
                        content: content,
                        btn: ['我已保存'],
                        yes: function(index){
                            layer.close(index);
                            loadTokenInfo();
                        }
                    });
                }else{
                    layer.msg(data.msg || '切换失败', {icon: 2});
                }
            },
            error: function(xhr, status, error){
                layer.close(index);
                layer.msg('请求失败: ' + error, {icon: 2});
            }
        });
    });
}

function createToken(tokenType){
    var typeText = tokenType == 1 ? '静态安全口令' : '谷歌验证器';
    
    layer.confirm('确定要创建' + typeText + '吗?', {icon: 3, title:'提示'}, function(index){
        $.ajax({
            url: '?act=create_token',
            type: 'POST',
            data: {token_type: tokenType},
            dataType: 'json',
            success: function(data){
                layer.close(index);
                
                if(data.code === 0){
                    var result = data.data;
                    var content = '';
                    
                    if(result.token_type == 1){
                        content = '<div style="text-align:center;padding:20px;">' +
                            '<p style="margin-bottom:10px;"><strong>您的静态安全口令：</strong></p>' +
                            '<div class="token-display">' + result.token + '</div>' +
                            '<p style="color:#ff4d4f;font-size:12px;">请妥善保管此口令,系统不会再次显示!</p>' +
                            '</div>';
                    }else{
                        content = '<div style="text-align:center;padding:20px;">' +
                            '<p style="margin-bottom:10px;"><strong>谷歌验证器密钥：</strong></p>' +
                            '<div class="token-display">' + result.google_secret + '</div>' +
                            '<div class="qrcode-container">' +
                            '<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(result.qrcode_url) + '" alt="QR Code">' +
                            '</div>' +
                            '<p style="color:#ff4d4f;font-size:12px;">请使用谷歌验证器扫描二维码或手动输入密钥!</p>' +
                            '</div>';
                    }
                    
                    layer.open({
                        type: 1,
                        title: '创建成功',
                        area: ['450px', 'auto'],
                        content: content,
                        btn: ['我已保存'],
                        yes: function(index){
                            layer.close(index);
                            loadTokenInfo();
                        }
                    });
                }else{
                    layer.msg(data.msg || '创建失败', {icon: 2});
                }
            },
            error: function(xhr, status, error){
                layer.close(index);
                layer.msg('请求失败: ' + error, {icon: 2});
            }
        });
    });
}

function enableToken(){
    $.post('?act=enable_token', function(data){
        if(data.code === 0){
            layer.msg('启用成功', {icon: 1});
            loadTokenInfo();
        }else{
            layer.msg(data.msg || '启用失败', {icon: 2});
        }
    });
}

function disableToken(){
    layer.confirm('确定要禁用安全口令吗?', {icon: 3, title:'提示'}, function(index){
        $.post('?act=disable_token', function(data){
            layer.close(index);
            if(data.code === 0){
                layer.msg('禁用成功', {icon: 1});
                loadTokenInfo();
            }else{
                layer.msg(data.msg || '禁用失败', {icon: 2});
            }
        });
    });
}

function resetToken(){
    layer.confirm('重置后原口令将失效,确定要重置吗?', {icon: 3, title:'提示'}, function(index){
        $.post('?act=reset_token', function(data){
            layer.close(index);
            
            if(data.code === 0){
                var result = data.data;
                var content = '';
                
                if(result.token){
                    content = '<div style="text-align:center;padding:20px;">' +
                        '<p style="margin-bottom:10px;"><strong>您的新静态安全口令：</strong></p>' +
                        '<div class="token-display">' + result.token + '</div>' +
                        '<p style="color:#ff4d4f;font-size:12px;">请妥善保管此口令,系统不会再次显示!</p>' +
                        '</div>';
                }else{
                    content = '<div style="text-align:center;padding:20px;">' +
                        '<p style="margin-bottom:10px;"><strong>新的谷歌验证器密钥：</strong></p>' +
                        '<div class="token-display">' + result.google_secret + '</div>' +
                        '<div class="qrcode-container">' +
                        '<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(result.qrcode_url) + '" alt="QR Code">' +
                        '</div>' +
                        '<p style="color:#ff4d4f;font-size:12px;">请重新扫描二维码或手动输入密钥!</p>' +
                        '</div>';
                }
                
                layer.open({
                    type: 1,
                    title: '重置成功',
                    area: ['450px', 'auto'],
                    content: content,
                    btn: ['我已保存'],
                    yes: function(index){
                        layer.close(index);
                        loadTokenInfo();
                    }
                });
            }else{
                layer.msg(data.msg || '重置失败', {icon: 2});
            }
        });
    });
}

function unlockAccount(){
    $.post('?act=unlock_account', function(data){
        if(data.code === 0){
            layer.msg('解锁成功', {icon: 1});
            loadTokenInfo();
        }else{
            layer.msg(data.msg || '解锁失败', {icon: 2});
        }
    });
}

function loadLoginLogs(page){
    page = page || 1;
    var params = '?act=get_login_logs&page=' + page + '&page_size=20';
    
    $('#logFilterForm input, #logFilterForm select').each(function(){
        if($(this).val()){
            params += '&' + $(this).attr('name') + '=' + encodeURIComponent($(this).val());
        }
    });
    
    $.get(params, function(data){
        if(data.code === 0){
            renderLoginLogs(data.data);
        }
    });
}

function renderLoginLogs(data){
    var tbody = $('#loginLogsBody');
    tbody.empty();
    
    data.data.forEach(function(log){
        var loginTypeText = log.login_type == 1 ? '密码登录' : '安全口令';
        var statusText = log.login_status == 1 ? '<span style="color:#52c41a;">成功</span>' : '<span style="color:#ff4d4f;">失败</span>';
        
        var tr = '<tr>' +
            '<td>' + log.id + '</td>' +
            '<td>' + (log.admin_user || '-') + '</td>' +
            '<td>' + loginTypeText + '</td>' +
            '<td>' + statusText + '</td>' +
            '<td>' + log.login_ip + '</td>' +
            '<td>' + (log.login_location || '-') + '</td>' +
            '<td>' + (log.device_info || '-') + '</td>' +
            '<td>' + (log.fail_reason || '-') + '</td>' +
            '<td>' + log.login_time + '</td>' +
            '</tr>';
        
        tbody.append(tr);
    });
    
    var paginationHtml = '';
    for(var i = 1; i <= data.total_pages; i++){
        if(i == data.page){
            paginationHtml += '<button class="btn btn-sm btn-primary">' + i + '</button> ';
        }else{
            paginationHtml += '<button class="btn btn-sm btn-default" onclick="loadLoginLogs(' + i + ')">' + i + '</button> ';
        }
    }
    $('#logsPagination').html(paginationHtml);
}

function loadActiveSessions(){
    $.get('?act=get_active_sessions', function(data){
        if(data.code === 0){
            renderActiveSessions(data.data);
        }
    });
}

function renderActiveSessions(sessions){
    var tbody = $('#activeSessionsBody');
    tbody.empty();
    
    if(sessions.length === 0){
        tbody.append('<tr><td colspan="7" style="text-align:center;">暂无活跃会话</td></tr>');
        return;
    }
    
    sessions.forEach(function(session){
        var isActive = new Date(session.last_active_time) > new Date(Date.now() - 300000);
        var statusText = isActive ? '<span style="color:#52c41a;">活跃</span>' : '<span style="color:#faad14;">空闲</span>';
        
        var tr = '<tr>' +
            '<td>' + session.session_id.substring(0, 16) + '...</td>' +
            '<td>' + session.login_ip + '</td>' +
            '<td>' + (session.user_agent || '-').substring(0, 50) + '</td>' +
            '<td>' + session.created_time + '</td>' +
            '<td>' + session.last_active_time + '</td>' +
            '<td>' + session.expire_time + '</td>' +
            '<td>' + statusText + ' <button class="btn btn-xs btn-danger" onclick="invalidateSession(\'' + session.session_id + '\')">注销</button></td>' +
            '</tr>';
        
        tbody.append(tr);
    });
}

function invalidateSession(sessionId){
    layer.confirm('确定要注销此会话吗?', {icon: 3, title:'提示'}, function(index){
        $.ajax({
            url: '?act=invalidate_session',
            type: 'POST',
            data: {session_id: sessionId},
            dataType: 'json',
            success: function(data){
                layer.close(index);
                if(data.code === 0){
                    layer.msg('会话已注销', {icon: 1});
                    loadActiveSessions();
                }else{
                    layer.msg(data.msg || '注销失败', {icon: 2});
                }
            }
        });
    });
}
</script>
