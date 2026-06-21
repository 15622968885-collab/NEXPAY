<?php
/**
 * 插件自动安装API
 * 支持支付插件和功能性插件两种类型
 * 优化版本：增强错误处理、下载验证、ZIP完整性检查
 */

include '../includes/common.php';
if(!defined('IN_CRONLITE')) define('IN_CRONLITE', true);

@header('Content-Type: application/json; charset=UTF-8');

$act = $_GET['act'] ?? '';

$conf_row = $DB->getRow("SELECT * FROM pre_config WHERE k='shop_config' limit 1");
$shop_config = $conf_row ? json_decode($conf_row['v'], true) : [];
$auth_domains = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];
$auth_api = $shop_config['auth_api'] ?? 'https://auth.ge-bai.cn';

// Support frontend-specified domain
if (!empty($_POST['auth_domain'])) {
    $auth_api = $_POST['auth_domain'];
}
// Validate auth_api against allowed domains
if (!in_array($auth_api, $auth_domains)) {
    $auth_api = $auth_domains[0];
}

$plugin_dir = ROOT . 'plugins_extension/';
$pay_plugin_dir = ROOT . 'plugins/';
$temp_dir = ROOT . 'cache/plugin_temp/';
$log_dir = ROOT . 'cache/plugin_logs/';

function json_exit($code, $msg, $data = []){
    exit(json_encode(['code' => $code, 'msg' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE));
}

function write_log($message, $level = 'INFO') {
    global $log_dir;
    if (!is_dir($log_dir)) {
        @mkdir($log_dir, 0777, true);
    }
    $log_file = $log_dir . 'install_' . date('Ymd') . '.log';
    $log_msg = '[' . date('Y-m-d H:i:s') . '] [' . $level . '] ' . $message . "\n";
    @file_put_contents($log_file, $log_msg, FILE_APPEND);
}

function del_dir($dir) {
    if (!is_dir($dir)) return;
    try {
        $files = @scandir($dir);
        if ($files === false) return;
        foreach ($files as $f) {
            if ($f != '.' && $f != '..') {
                $path = $dir . '/' . $f;
                if (is_dir($path)) {
                    del_dir($path);
                } else {
                    @unlink($path);
                }
            }
        }
        @rmdir($dir);
    } catch (Exception $e) {
        write_log('删除目录失败: ' . $dir . ' - ' . $e->getMessage(), 'ERROR');
    }
}

function copy_dir($src, $dst) {
    if (!is_dir($dst)) {
        if (!@mkdir($dst, 0777, true)) {
            write_log('创建目标目录失败: ' . $dst, 'ERROR');
            return false;
        }
    }
    
    try {
        $files = @scandir($src);
        if ($files === false) {
            write_log('读取源目录失败: ' . $src, 'ERROR');
            return false;
        }
        
        foreach ($files as $f) {
            if ($f != '.' && $f != '..') {
                $src_path = $src . '/' . $f;
                $dst_path = $dst . '/' . $f;
                if (is_dir($src_path)) {
                    if (!copy_dir($src_path, $dst_path)) {
                        return false;
                    }
                } else {
                    if (!@copy($src_path, $dst_path)) {
                        write_log('复制文件失败: ' . $src_path . ' -> ' . $dst_path, 'ERROR');
                        return false;
                    }
                    @chmod($dst_path, 0644);
                }
            }
        }
        return true;
    } catch (Exception $e) {
        write_log('复制目录异常: ' . $e->getMessage(), 'ERROR');
        return false;
    }
}

function ensureDirectory($dir, $perm = 0777) {
    if (!is_dir($dir)) {
        if (!@mkdir($dir, $perm, true)) {
            return false;
        }
    }
    if (!is_writable($dir)) {
        @chmod($dir, $perm);
    }
    return is_writable($dir);
}

function getPluginTypeInfo($auth_api, $item_id, $token, $uid){
    $url = $auth_api . '/shop_api.php?act=item_detail&type=plugin&id=' . intval($item_id);
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_USERAGENT => 'PluginInstaller/2.0'
    ]);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        write_log('获取插件信息失败: ' . $error, 'ERROR');
    }
    
    if ($http_code == 200 && $response) {
        $data = json_decode($response, true);
        if ($data && $data['code'] == 0) {
            return $data['data'];
        }
    }
    return null;
}

function downloadWithFallback($auth_domains, $path, $params, $timeout = 300) {
    $last_error = '';
    
    foreach ($auth_domains as $index => $domain) {
        $url = $domain . '/shop_api.php?' . http_build_query(array_merge(['act' => 'download'], $params));
        
        write_log('尝试从线路' . ($index + 1) . '下载: ' . $domain);
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_USERAGENT => 'PluginInstaller/2.0',
            CURLOPT_ENCODING => '',
            CURLOPT_HTTPHEADER => [
                'Accept: application/octet-stream',
                'Cache-Control: no-cache'
            ]
        ]);
        $data = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $content_type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        $error = curl_error($ch);
        $errno = curl_errno($ch);
        curl_close($ch);
        
        if ($error) {
            $last_error = $error;
            write_log('线路' . ($index + 1) . '下载失败: ' . $error . ' (errno: ' . $errno . ')', 'ERROR');
            continue;
        }
        
        if ($http_code != 200) {
            $last_error = 'HTTP错误: ' . $http_code;
            write_log('线路' . ($index + 1) . 'HTTP错误: ' . $http_code, 'ERROR');
            continue;
        }
        
        if (empty($data)) {
            $last_error = '下载内容为空';
            write_log('线路' . ($index + 1) . '下载内容为空', 'ERROR');
            continue;
        }
        
        // 检查是否是错误响应（JSON格式）
        if (strlen($data) < 1000 && substr($data, 0, 1) === '{') {
            $json = @json_decode($data, true);
            if ($json && isset($json['code']) && $json['code'] != 0) {
                $last_error = $json['msg'] ?? '下载失败';
                write_log('线路' . ($index + 1) . '返回错误: ' . $last_error, 'ERROR');
                continue;
            }
        }
        
        // 验证ZIP文件头
        $zip_header = substr($data, 0, 4);
        if ($zip_header !== "PK\x03\x04" && $zip_header !== "PK\x05\x06" && $zip_header !== "PK\x07\x08") {
            $last_error = '下载的文件不是有效的ZIP格式';
            write_log('线路' . ($index + 1) . '文件格式无效，ZIP头: ' . bin2hex($zip_header), 'ERROR');
            continue;
        }
        
        write_log('线路' . ($index + 1) . '下载成功，大小: ' . strlen($data) . ' bytes');
        return ['success' => true, 'data' => $data, 'domain' => $domain];
    }
    
    return ['success' => false, 'error' => $last_error ?: '所有线路下载失败'];
}

if ($act === 'install') {
    $item_id = intval($_POST['item_id'] ?? 0);
    $token = trim($_POST['token'] ?? '');
    $uid = trim($_POST['uid'] ?? '');
    $plugin_type = trim($_POST['plugin_type'] ?? 'extension');
    
    write_log('开始安装插件，item_id: ' . $item_id . ', plugin_type: ' . $plugin_type);
    
    if ($item_id <= 0) json_exit(-1, '缺少插件ID');
    if (empty($token) || empty($uid)) json_exit(-1, '请先登录');
    
    // 获取插件信息
    $plugin_info = getPluginTypeInfo($auth_api, $item_id, $token, $uid);
    if ($plugin_info && isset($plugin_info['plugin_type'])) {
        $plugin_type = $plugin_info['plugin_type'];
    }
    
    $is_pay_plugin = ($plugin_type === 'payment' || $plugin_type === 'pay');
    $target_base_dir = $is_pay_plugin ? $pay_plugin_dir : $plugin_dir;
    
    // 检查并创建临时目录
    if (!ensureDirectory($temp_dir)) {
        json_exit(-1, '无法创建临时目录，请检查 cache 目录权限');
    }
    
    // 清理旧的临时文件
    $old_files = glob($temp_dir . 'plugin_' . $item_id . '_*.zip');
    if ($old_files) {
        foreach ($old_files as $old_file) {
            @unlink($old_file);
        }
    }
    
    $temp_file = $temp_dir . 'plugin_' . $item_id . '_' . time() . '.zip';
    
    // 下载插件
    write_log('开始下载插件...');
    $download_result = downloadWithFallback($auth_domains, '/shop_api.php', [
        'uid' => $uid,
        'token' => $token,
        'type' => 'plugin',
        'item_id' => $item_id
    ]);
    
    if (!$download_result['success']) {
        json_exit(-1, '下载失败: ' . $download_result['error']);
    }
    
    $data = $download_result['data'];
    write_log('下载完成，文件大小: ' . strlen($data) . ' bytes');
    
    // 保存临时文件
    $write_result = @file_put_contents($temp_file, $data);
    if ($write_result === false) {
        json_exit(-1, '保存文件失败，请检查 cache/plugin_temp 目录权限');
    }
    
    // 验证文件大小
    clearstatcache();
    $file_size = @filesize($temp_file);
    if ($file_size != strlen($data)) {
        @unlink($temp_file);
        json_exit(-1, '文件保存不完整，请重试');
    }
    
    write_log('文件保存成功: ' . $temp_file . ' (' . $file_size . ' bytes)');
    
    // 检查ZipArchive扩展
    if (!class_exists('ZipArchive')) {
        @unlink($temp_file);
        json_exit(-1, '服务器缺少ZipArchive扩展，请联系服务器管理员安装');
    }
    
    // 创建解压目录
    $extract_dir = $temp_dir . 'extract_' . $item_id . '_' . time() . '/';
    if (!ensureDirectory($extract_dir)) {
        @unlink($temp_file);
        json_exit(-1, '无法创建解压目录');
    }
    
    // 打开ZIP文件
    $zip = new ZipArchive;
    $open_result = $zip->open($temp_file);
    
    if ($open_result !== true) {
        @unlink($temp_file);
        del_dir($extract_dir);
        
        $error_messages = [
            ZipArchive::ER_EXISTS => '文件已存在',
            ZipArchive::ER_INCONS => 'ZIP文件不一致或已损坏',
            ZipArchive::ER_INVAL => '无效的参数',
            ZipArchive::ER_MEMORY => '内存分配失败',
            ZipArchive::ER_NOENT => '文件不存在',
            ZipArchive::ER_NOZIP => '不是有效的ZIP文件',
            ZipArchive::ER_OPEN => '无法打开文件',
            ZipArchive::ER_READ => '读取错误',
            ZipArchive::ER_SEEK => '定位错误',
        ];
        
        $error_msg = $error_messages[$open_result] ?? '未知错误 (代码: ' . $open_result . ')';
        write_log('ZIP打开失败: ' . $error_msg, 'ERROR');
        json_exit(-1, '无法打开ZIP文件: ' . $error_msg . '。请确保下载的文件完整，或联系管理员检查服务器配置');
    }
    
    // 解压文件
    write_log('开始解压ZIP文件...');
    $extract_result = $zip->extractTo($extract_dir);
    $zip->close();
    
    if (!$extract_result) {
        @unlink($temp_file);
        del_dir($extract_dir);
        json_exit(-1, 'ZIP解压失败，请检查目录权限或磁盘空间');
    }
    
    write_log('解压完成，开始查找插件文件...');
    
    // 删除临时ZIP文件
    @unlink($temp_file);
    
    $source_dir = null;
    $identifier = null;
    $plugin_config = null;
    
    if ($is_pay_plugin) {
        // 支付插件查找逻辑
        foreach (scandir($extract_dir) as $f) {
            if ($f == '.' || $f == '..') continue;
            $dir_path = $extract_dir . $f;
            if (is_dir($dir_path)) {
                $plugin_file = $dir_path . '/' . $f . '_plugin.php';
                if (is_file($plugin_file)) {
                    $source_dir = $dir_path;
                    $identifier = $f;
                    break;
                }
                foreach (scandir($dir_path) as $subf) {
                    if ($subf == '.' || $subf == '..') continue;
                    $subdir_path = $dir_path . '/' . $subf;
                    if (is_dir($subdir_path)) {
                        $sub_plugin_file = $subdir_path . '/' . $subf . '_plugin.php';
                        if (is_file($sub_plugin_file)) {
                            $source_dir = $subdir_path;
                            $identifier = $subf;
                            break 2;
                        }
                    }
                }
            }
        }
        
        if (!$source_dir) {
            foreach (scandir($extract_dir) as $f) {
                if ($f == '.' || $f == '..') continue;
                $plugin_file = $extract_dir . $f . '/' . $f . '_plugin.php';
                if (is_file($plugin_file)) {
                    $source_dir = $extract_dir . $f;
                    $identifier = $f;
                    break;
                }
            }
        }
        
        if (!$source_dir) {
            $json_file = $extract_dir . 'plugin.json';
            if (is_file($json_file)) {
                $plugin_config = json_decode(file_get_contents($json_file), true);
                if ($plugin_config && !empty($plugin_config['identifier'])) {
                    $identifier = $plugin_config['identifier'];
                    $source_dir = $extract_dir;
                }
            }
        }
        
        if (!$source_dir || !$identifier) {
            del_dir($extract_dir);
            json_exit(-1, '支付插件缺少必要的插件文件（{name}_plugin.php），请检查插件包是否完整');
        }
        
    } else {
        // 功能性插件查找逻辑
        foreach (scandir($extract_dir) as $f) {
            if ($f == '.' || $f == '..') continue;
            $config = $extract_dir . $f . '/plugin.json';
            if (is_file($config)) {
                $plugin_config = json_decode(file_get_contents($config), true);
                $source_dir = $extract_dir . $f;
                break;
            }
        }
        
        if (!$plugin_config && is_file($extract_dir . 'plugin.json')) {
            $plugin_config = json_decode(file_get_contents($extract_dir . 'plugin.json'), true);
            $source_dir = $extract_dir;
        }
        
        if (!$plugin_config) {
            del_dir($extract_dir);
            json_exit(-1, '功能性插件缺少plugin.json配置文件，请检查插件包是否完整');
        }
        if (empty($plugin_config['identifier']) || empty($plugin_config['name'])) {
            del_dir($extract_dir);
            json_exit(-1, '插件配置缺少identifier或name字段');
        }
        
        $identifier = $plugin_config['identifier'];
    }
    
    $target_dir = $target_base_dir . $identifier;
    
    // 备份已存在的插件
    if (is_dir($target_dir)) {
        $backup_dir = ROOT . 'cache/plugin_backup/' . $identifier . '_' . date('YmdHis');
        if (!is_dir(dirname($backup_dir))) {
            @mkdir(dirname($backup_dir), 0777, true);
        }
        if (!@rename($target_dir, $backup_dir)) {
            del_dir($extract_dir);
            json_exit(-1, '备份旧插件失败，请检查目录权限');
        }
        write_log('已备份旧插件到: ' . $backup_dir);
    }
    
    // 确保目标目录存在且可写
    if (!ensureDirectory($target_base_dir)) {
        del_dir($extract_dir);
        json_exit(-1, '无法创建插件目录，请检查权限: ' . $target_base_dir);
    }
    
    // 复制文件
    write_log('开始复制文件到: ' . $target_dir);
    $copy_result = copy_dir($source_dir, $target_dir);
    
    if (!$copy_result || !is_dir($target_dir)) {
        del_dir($extract_dir);
        @del_dir($target_dir);
        json_exit(-1, '安装失败，复制文件到目标目录失败。请检查目录权限: ' . $target_base_dir);
    }
    
    // 验证安装结果
    $file_count = 0;
    foreach (scandir($target_dir) as $f) {
        if ($f != '.' && $f != '..') $file_count++;
    }
    
    if ($file_count == 0) {
        del_dir($extract_dir);
        @del_dir($target_dir);
        json_exit(-1, '安装失败，目标目录为空');
    }
    
    // 清理解压目录
    del_dir($extract_dir);
    
    write_log('插件安装成功: ' . $identifier . ', 文件数: ' . $file_count);
    
    if ($is_pay_plugin) {
        $plugin_php_file = $target_dir . '/' . $identifier . '_plugin.php';
        if (!is_file($plugin_php_file)) {
            json_exit(-1, '安装失败，支付插件文件不存在');
        }
        
        \lib\Plugin::updateAll();
        
        json_exit(0, '支付插件安装成功', [
            'identifier' => $identifier,
            'name' => $identifier,
            'version' => '1.0.0',
            'type' => 'payment',
            'path' => 'plugins/' . $identifier . '/',
            'file_count' => $file_count
        ]);
        
    } else {
        if (!is_file($target_dir . '/plugin.json')) {
            json_exit(-1, '安装失败，配置文件不存在');
        }
        
        $install_key = 'plugin_' . $identifier . '_enable';
        if (!isset($conf[$install_key]) && is_file($target_dir . '/install.php')) {
            include $target_dir . '/install.php';
        }
        
        json_exit(0, '安装成功', [
            'identifier' => $identifier,
            'name' => $plugin_config['name'],
            'version' => $plugin_config['version'] ?? '1.0.0',
            'type' => 'extension',
            'path' => 'plugins_extension/' . $identifier . '/',
            'file_count' => $file_count
        ]);
    }
}

if ($act === 'check_installed') {
    $identifier = trim($_POST['identifier'] ?? '');
    $plugin_type = trim($_POST['plugin_type'] ?? 'extension');
    
    if (empty($identifier)) json_exit(-1, '缺少插件标识符');
    
    $is_pay_plugin = ($plugin_type === 'payment' || $plugin_type === 'pay');
    
    if ($is_pay_plugin) {
        $plugin_file = $pay_plugin_dir . $identifier . '/' . $identifier . '_plugin.php';
        if (is_file($plugin_file)) {
            $config = \lib\Plugin::getConfig($identifier);
            json_exit(0, '已安装', [
                'installed' => true, 
                'version' => '1.0.0',
                'type' => 'payment',
                'showname' => $config ? $config['showname'] : $identifier
            ]);
        }
    } else {
        $config_file = $plugin_dir . $identifier . '/plugin.json';
        if (is_file($config_file)) {
            $config = json_decode(file_get_contents($config_file), true);
            json_exit(0, '已安装', [
                'installed' => true, 
                'version' => $config['version'] ?? '1.0.0',
                'type' => 'extension'
            ]);
        }
    }
    
    json_exit(0, '未安装', ['installed' => false]);
}

if ($act === 'get_item_info') {
    $item_id = intval($_GET['item_id'] ?? 0);
    $token = trim($_GET['token'] ?? '');
    $uid = trim($_GET['uid'] ?? '');
    
    if ($item_id <= 0) json_exit(-1, '缺少插件ID');
    
    $plugin_info = getPluginTypeInfo($auth_api, $item_id, $token, $uid);
    if ($plugin_info) {
        json_exit(0, '获取成功', $plugin_info);
    }
    
    json_exit(-1, '获取插件信息失败');
}

json_exit(-1, '无效操作');
