<?php
/**
 * 缓存配置页面 - 支持Redis和数据库双模式
 */
include("../includes/common.php");
$title = '缓存配置';
include './head.php';

// 处理AJAX请求
if(isset($_GET['act'])) {
    header('Content-Type: application/json; charset=utf-8');
    $act = $_GET['act'];
    
    try {
        switch($act) {
            case 'test_redis':
                // 测试Redis连接
                $host = isset($_POST['host']) ? trim($_POST['host']) : '127.0.0.1';
                $port = isset($_POST['port']) ? (int)$_POST['port'] : 6379;
                $password = isset($_POST['password']) ? trim($_POST['password']) : '';
                $database = isset($_POST['database']) ? (int)$_POST['database'] : 0;
                
                $result = \lib\Cache::testRedis($host, $port, $password, $database);
                exit(json_encode($result));
                break;
                
            case 'save_config':
                // 保存配置
                $cache_type = isset($_POST['cache_type']) ? trim($_POST['cache_type']) : 'database';
                $redis_host = isset($_POST['redis_host']) ? trim($_POST['redis_host']) : '127.0.0.1';
                $redis_port = isset($_POST['redis_port']) ? (int)$_POST['redis_port'] : 6379;
                $redis_password = isset($_POST['redis_password']) ? trim($_POST['redis_password']) : '';
                $redis_database = isset($_POST['redis_database']) ? (int)$_POST['redis_database'] : 0;
                $redis_prefix = isset($_POST['redis_prefix']) ? trim($_POST['redis_prefix']) : 'pay_';
                
                // 验证缓存类型
                if (!in_array($cache_type, ['database', 'redis'])) {
                    $cache_type = 'database';
                }
                
                // 如果选择Redis，先测试连接
                if ($cache_type === 'redis') {
                    $testResult = \lib\Cache::testRedis($redis_host, $redis_port, $redis_password, $redis_database);
                    if (!$testResult['success']) {
                        exit(json_encode(['success' => false, 'message' => 'Redis连接测试失败: ' . $testResult['message']]));
                    }
                }
                
                // 保存配置到数据库
                $configs = [
                    'cache_type' => $cache_type,
                    'redis_host' => $redis_host,
                    'redis_port' => $redis_port,
                    'redis_password' => $redis_password,
                    'redis_database' => $redis_database,
                    'redis_prefix' => $redis_prefix
                ];
                
                foreach ($configs as $key => $value) {
                    $exists = $DB->getColumn("SELECT k FROM pre_config WHERE k=:key", [':key' => $key]);
                    if ($exists) {
                        $DB->exec("UPDATE pre_config SET v=:value WHERE k=:key", [':key' => $key, ':value' => $value]);
                    } else {
                        $DB->exec("INSERT INTO pre_config (k, v) VALUES (:key, :value)", [':key' => $key, ':value' => $value]);
                    }
                }
                
                // 更新缓存
                $CACHE->update();
                
                exit(json_encode(['success' => true, 'message' => '配置保存成功']));
                break;
                
            case 'clear_cache':
                // 清空缓存
                $CACHE->flush();
                $CACHE->update();
                exit(json_encode(['success' => true, 'message' => '缓存已清空']));
                break;
                
            case 'get_stats':
                // 获取缓存统计
                $stats = $CACHE->stats();
                exit(json_encode(['success' => true, 'data' => $stats]));
                break;
                
            default:
                exit(json_encode(['success' => false, 'message' => '未知操作']));
        }
    } catch (Exception $e) {
        exit(json_encode(['success' => false, 'message' => '操作失败: ' . $e->getMessage()]));
    }
}

// 获取当前配置
$cache_type = isset($conf['cache_type']) ? $conf['cache_type'] : 'database';
$redis_host = isset($conf['redis_host']) ? $conf['redis_host'] : '127.0.0.1';
$redis_port = isset($conf['redis_port']) ? $conf['redis_port'] : 6379;
$redis_password = isset($conf['redis_password']) ? $conf['redis_password'] : '';
$redis_database = isset($conf['redis_database']) ? $conf['redis_database'] : 0;
$redis_prefix = isset($conf['redis_prefix']) ? $conf['redis_prefix'] : 'pay_';

// 获取缓存统计
$stats = $CACHE->stats();
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="ri-database-2-line"></i> 缓存配置
                    </h3>
                </div>
                <div class="panel-body">
                    <!-- 缓存状态卡片 -->
                    <div class="row" style="margin-bottom: 20px;">
                        <div class="col-md-4">
                            <div class="panel panel-info" style="margin-bottom: 0;">
                                <div class="panel-heading" style="padding: 15px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <i class="ri-server-line" style="font-size: 24px;"></i>
                                        <div>
                                            <div style="font-size: 12px; opacity: 0.8;">当前缓存类型</div>
                                            <div style="font-size: 18px; font-weight: 600;">
                                                <?php echo $cache_type === 'redis' ? 'Redis缓存' : '数据库缓存'; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="panel panel-success" style="margin-bottom: 0;">
                                <div class="panel-heading" style="padding: 15px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <i class="ri-key-2-line" style="font-size: 24px;"></i>
                                        <div>
                                            <div style="font-size: 12px; opacity: 0.8;">数据库缓存条数</div>
                                            <div style="font-size: 18px; font-weight: 600;"><?php echo $stats['db_count']; ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="panel <?php echo $stats['redis_connected'] ? 'panel-success' : 'panel-warning'; ?>" style="margin-bottom: 0;">
                                <div class="panel-heading" style="padding: 15px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <i class="ri-flashlight-line" style="font-size: 24px;"></i>
                                        <div>
                                            <div style="font-size: 12px; opacity: 0.8;">Redis状态</div>
                                            <div style="font-size: 18px; font-weight: 600;">
                                                <?php 
                                                if (!extension_loaded('redis')) {
                                                    echo '扩展未安装';
                                                } elseif ($stats['redis_connected']) {
                                                    echo '已连接';
                                                } else {
                                                    echo '未连接';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 配置表单 -->
                    <form id="cacheForm" class="form-horizontal">
                        <div class="panel" style="margin-bottom: 15px;">
                            <div class="panel-heading" style="padding: 12px 15px;">
                                <h4 style="margin: 0; font-size: 14px;">
                                    <i class="ri-settings-3-line"></i> 基础设置
                                </h4>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="col-sm-3 control-label">缓存类型</label>
                                    <div class="col-sm-6">
                                        <select class="form-control" name="cache_type" id="cache_type">
                                            <option value="database" <?php echo $cache_type === 'database' ? 'selected' : ''; ?>>数据库缓存（默认）</option>
                                            <option value="redis" <?php echo $cache_type === 'redis' ? 'selected' : ''; ?> <?php echo !class_exists('Redis') ? 'disabled' : ''; ?>>
                                                Redis缓存 <?php echo !class_exists('Redis') ? '(扩展未安装)' : ''; ?>
                                            </option>
                                        </select>
                                        <span class="help-block">Redis缓存性能更高，适合高并发场景</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Redis配置 -->
                        <div class="panel" id="redis_config_panel" style="margin-bottom: 15px; <?php echo $cache_type !== 'redis' ? 'display:none;' : ''; ?>">
                            <div class="panel-heading" style="padding: 12px 15px;">
                                <h4 style="margin: 0; font-size: 14px;">
                                    <i class="ri-flashlight-line"></i> Redis配置
                                </h4>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="col-sm-3 control-label">Redis主机</label>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control" name="redis_host" id="redis_host" value="<?php echo htmlspecialchars($redis_host); ?>" placeholder="127.0.0.1">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-3 control-label">Redis端口</label>
                                    <div class="col-sm-6">
                                        <input type="number" class="form-control" name="redis_port" id="redis_port" value="<?php echo $redis_port; ?>" placeholder="6379">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-3 control-label">Redis密码</label>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control" name="redis_password" id="redis_password" value="<?php echo htmlspecialchars($redis_password); ?>" placeholder="留空表示无密码">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-3 control-label">Redis数据库</label>
                                    <div class="col-sm-6">
                                        <input type="number" class="form-control" name="redis_database" id="redis_database" value="<?php echo $redis_database; ?>" min="0" max="15" placeholder="0">
                                        <span class="help-block">Redis默认有16个数据库（0-15）</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-3 control-label">键前缀</label>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control" name="redis_prefix" id="redis_prefix" value="<?php echo htmlspecialchars($redis_prefix); ?>" placeholder="pay_">
                                        <span class="help-block">用于区分不同应用的缓存键</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-sm-9 col-sm-offset-3">
                                        <button type="button" class="btn btn-info" onclick="testRedis()">
                                            <i class="ri-link"></i> 测试连接
                                        </button>
                                        <span id="test_result" style="margin-left: 10px;"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-9 col-sm-offset-3">
                                <button type="button" class="btn btn-primary" onclick="saveConfig()">
                                    <i class="ri-save-line"></i> 保存配置
                                </button>
                                <button type="button" class="btn btn-danger" onclick="clearCache()">
                                    <i class="ri-delete-bin-line"></i> 清空缓存
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Redis统计信息 -->
                    <?php if ($stats['redis_connected']): ?>
                    <div class="panel" style="margin-top: 20px;">
                        <div class="panel-heading" style="padding: 12px 15px;">
                            <h4 style="margin: 0; font-size: 14px;">
                                <i class="ri-bar-chart-line"></i> Redis状态
                            </h4>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <?php if (isset($stats['redis_info'])): ?>
                                <div class="col-md-3">
                                    <div style="text-align: center; padding: 15px; background: var(--fill-blank); border-radius: 8px;">
                                        <div style="font-size: 12px; color: var(--text-secondary);">内存使用</div>
                                        <div style="font-size: 20px; font-weight: 600; color: var(--primary-color);"><?php echo $stats['redis_info']['used_memory']; ?></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="text-align: center; padding: 15px; background: var(--fill-blank); border-radius: 8px;">
                                        <div style="font-size: 12px; color: var(--text-secondary);">连接客户端</div>
                                        <div style="font-size: 20px; font-weight: 600; color: var(--success-color);"><?php echo $stats['redis_info']['connected_clients']; ?></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="text-align: center; padding: 15px; background: var(--fill-blank); border-radius: 8px;">
                                        <div style="font-size: 12px; color: var(--text-secondary);">键数量</div>
                                        <div style="font-size: 20px; font-weight: 600; color: var(--warning-color);"><?php echo isset($stats['redis_keys']) ? $stats['redis_keys'] : 'N/A'; ?></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="text-align: center; padding: 15px; background: var(--fill-blank); border-radius: 8px;">
                                        <div style="font-size: 12px; color: var(--text-secondary);">运行时间(秒)</div>
                                        <div style="font-size: 20px; font-weight: 600; color: var(--info-color);"><?php echo $stats['redis_info']['uptime_in_seconds']; ?></div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- 使用说明 -->
                    <div class="panel" style="margin-top: 20px;">
                        <div class="panel-heading" style="padding: 12px 15px;">
                            <h4 style="margin: 0; font-size: 14px;">
                                <i class="ri-information-line"></i> 使用说明
                            </h4>
                        </div>
                        <div class="panel-body">
                            <div style="color: var(--text-secondary); line-height: 1.8;">
                                <p><strong>数据库缓存：</strong>默认模式，无需额外配置，适合中小规模应用。</p>
                                <p><strong>Redis缓存：</strong>高性能缓存模式，适合高并发场景。需要服务器安装Redis扩展和Redis服务。</p>
                                <p><strong>注意事项：</strong></p>
                                <ul style="margin-left: 20px;">
                                    <li>切换缓存类型后，系统会自动同步数据</li>
                                    <li>Redis缓存可以显著降低数据库压力</li>
                                    <li>如果Redis连接失败，系统会自动降级到数据库缓存</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// 切换缓存类型显示/隐藏Redis配置
$('#cache_type').change(function() {
    if ($(this).val() === 'redis') {
        $('#redis_config_panel').slideDown();
    } else {
        $('#redis_config_panel').slideUp();
    }
});

// 测试Redis连接
function testRedis() {
    var host = $('#redis_host').val();
    var port = $('#redis_port').val();
    var password = $('#redis_password').val();
    var database = $('#redis_database').val();
    
    $('#test_result').html('<span style="color: var(--text-secondary);"><i class="ri-loader-4-line ri-spin"></i> 测试中...</span>');
    
    $.ajax({
        url: '?act=test_redis',
        type: 'POST',
        data: {
            host: host,
            port: port,
            password: password,
            database: database
        },
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                $('#test_result').html('<span style="color: var(--success-color);"><i class="ri-check-line"></i> ' + res.message + '</span>');
            } else {
                $('#test_result').html('<span style="color: var(--danger-color);"><i class="ri-close-line"></i> ' + res.message + '</span>');
            }
        },
        error: function() {
            $('#test_result').html('<span style="color: var(--danger-color);"><i class="ri-close-line"></i> 请求失败</span>');
        }
    });
}

// 保存配置
function saveConfig() {
    var formData = $('#cacheForm').serialize();
    
    layer.msg('保存中...', {icon: 16, time: 0, shade: [0.3, '#000']});
    
    $.ajax({
        url: '?act=save_config',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(res) {
            layer.closeAll();
            if (res.success) {
                layer.msg(res.message, {icon: 1});
                setTimeout(function() {
                    location.reload();
                }, 1000);
            } else {
                layer.msg(res.message, {icon: 2});
            }
        },
        error: function() {
            layer.closeAll();
            layer.msg('请求失败', {icon: 2});
        }
    });
}

// 清空缓存
function clearCache() {
    layer.confirm('确定要清空所有缓存吗？', {
        title: '确认操作',
        btn: ['确定', '取消']
    }, function() {
        layer.msg('清空中...', {icon: 16, time: 0, shade: [0.3, '#000']});
        
        $.ajax({
            url: '?act=clear_cache',
            type: 'POST',
            dataType: 'json',
            success: function(res) {
                layer.closeAll();
                if (res.success) {
                    layer.msg(res.message, {icon: 1});
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    layer.msg(res.message, {icon: 2});
                }
            },
            error: function() {
                layer.closeAll();
                layer.msg('请求失败', {icon: 2});
            }
        });
    });
}
</script>
</body>
</html>
