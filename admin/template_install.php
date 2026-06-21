<?php
/**
 * 模板自动安装API
 * 支持首页模板和登录模板两种类型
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

$template_dir = ROOT . 'template/';
$temp_dir = ROOT . 'cache/template_temp/';
$log_dir = ROOT . 'cache/template_logs/';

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

function getTemplateInfo($auth_api, $item_id, $token, $uid){
    $url = $auth_api . '/shop_api.php?act=item_detail&type=template&id=' . intval($item_id);
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_USERAGENT => 'TemplateInstaller/2.0'
    ]);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        write_log('获取模板信息失败: ' . $error, 'ERROR');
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
            CURLOPT_USERAGENT => 'TemplateInstaller/2.0',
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
    $template_type = trim($_POST['template_type'] ?? 'index');
    
    write_log('开始安装模板，item_id: ' . $item_id . ', template_type: ' . $template_type);
    
    if ($item_id <= 0) json_exit(-1, '缺少模板ID');
    if (empty($token) || empty($uid)) json_exit(-1, '请先登录');
    
    // 获取模板信息
    $template_info = getTemplateInfo($auth_api, $item_id, $token, $uid);
    if ($template_info && isset($template_info['template_type'])) {
        $template_type = $template_info['template_type'];
    }
    
    $template_code = $template_info['code'] ?? '';
    $template_name = $template_info['name'] ?? '';
    
    $valid_types = ['index', 'login', 'home'];
    if (!in_array($template_type, $valid_types)) {
        $template_type = 'index';
    }
    
    $target_base_dir = $template_dir . $template_type . '/';
    
    // 检查并创建临时目录
    if (!ensureDirectory($temp_dir)) {
        json_exit(-1, '无法创建临时目录，请检查 cache 目录权限');
    }
    
    // 清理旧的临时文件
    $old_files = glob($temp_dir . 'template_' . $item_id . '_*.zip');
    if ($old_files) {
        foreach ($old_files as $old_file) {
            @unlink($old_file);
        }
    }
    
    $temp_file = $temp_dir . 'template_' . $item_id . '_' . time() . '.zip';

    // 下载模板
    write_log('开始下载模板...');
    $download_result = downloadWithFallback($auth_domains, '/shop_api.php', [
        'uid' => $uid,
        'token' => $token,
        'type' => 'template',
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
        json_exit(-1, '保存文件失败，请检查 cache/template_temp 目录权限');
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
    
    write_log('解压完成，开始查找模板文件...');
    
    // 删除临时ZIP文件
    @unlink($temp_file);
    
    $source_dir = null;
    $identifier = null;
    
    // 分析解压目录结构
    $has_php = false;
    $dir_count = 0;
    $first_dir = null;
    $files_in_root = [];
    
    $extract_contents = @scandir($extract_dir);
    if ($extract_contents === false) {
        del_dir($extract_dir);
        json_exit(-1, '无法读取解压目录');
    }
    
    foreach ($extract_contents as $f) {
        if ($f == '.' || $f == '..') continue;
        $path = $extract_dir . $f;
        if (is_dir($path)) {
            $dir_count++;
            if (!$first_dir) $first_dir = $f;
        } else {
            $files_in_root[] = $f;
            if (pathinfo($f, PATHINFO_EXTENSION) === 'php') {
                $has_php = true;
            }
        }
    }
    
    write_log('解压目录分析: 目录数=' . $dir_count . ', 根目录PHP文件=' . ($has_php ? '是' : '否') . ', 第一个目录=' . $first_dir);
    
    // 智能判断源目录
    if ($has_php || $dir_count == 0) {
        // 根目录有PHP文件或没有子目录，直接使用解压目录
        $source_dir = $extract_dir;
    } elseif ($dir_count == 1 && $first_dir) {
        // 只有一个子目录，使用该子目录
        $source_dir = $extract_dir . $first_dir;
    } else {
        // 多个子目录，检查是否有特定标识
        $found = false;
        foreach ($extract_contents as $f) {
            if ($f == '.' || $f == '..') continue;
            $path = $extract_dir . $f;
            if (is_dir($path)) {
                // 检查是否包含模板文件
                $sub_files = @scandir($path);
                if ($sub_files) {
                    foreach ($sub_files as $sf) {
                        if (pathinfo($sf, PATHINFO_EXTENSION) === 'php') {
                            $source_dir = $path;
                            $found = true;
                            break 2;
                        }
                    }
                }
            }
        }
        if (!$found) {
            $source_dir = $extract_dir;
        }
    }
    
    // 确定模板标识符
    if (!empty($template_code)) {
        $identifier = $template_code;
    } else {
        $identifier = 'template_' . $item_id;
    }
    
    // 清理标识符
    $identifier = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $identifier);
    if (empty($identifier)) {
        $identifier = 'template_' . $item_id;
    }
    
    write_log('模板标识符: ' . $identifier . ', 源目录: ' . $source_dir);
    
    // 确保模板根目录存在
    if (!ensureDirectory($template_dir)) {
        del_dir($extract_dir);
        json_exit(-1, '无法创建模板根目录: ' . $template_dir);
    }
    
    $target_dir = $target_base_dir . $identifier;
    
    // 备份已存在的模板
    if (is_dir($target_dir)) {
        $backup_dir = ROOT . 'cache/template_backup/' . $identifier . '_' . date('YmdHis');
        if (!is_dir(dirname($backup_dir))) {
            @mkdir(dirname($backup_dir), 0777, true);
        }
        if (!@rename($target_dir, $backup_dir)) {
            del_dir($extract_dir);
            json_exit(-1, '备份旧模板失败，请检查目录权限');
        }
        write_log('已备份旧模板到: ' . $backup_dir);
    }
    
    // 确保目标目录存在且可写
    if (!ensureDirectory($target_base_dir)) {
        del_dir($extract_dir);
        json_exit(-1, '无法创建模板类型目录: ' . $target_base_dir);
    }
    
    if (!is_writable($target_base_dir)) {
        del_dir($extract_dir);
        json_exit(-1, '模板目录无写入权限: ' . $target_base_dir . '，请手动设置权限为777');
    }
    
    // 复制文件
    write_log('开始复制文件到: ' . $target_dir);
    $copy_result = copy_dir($source_dir, $target_dir);
    
    if (!$copy_result || !is_dir($target_dir)) {
        del_dir($extract_dir);
        json_exit(-1, '安装失败，复制文件失败。请检查目录权限: ' . $target_base_dir);
    }
    
    // 验证安装结果
    $file_count = 0;
    $target_contents = @scandir($target_dir);
    if ($target_contents) {
        foreach ($target_contents as $f) {
            if ($f != '.' && $f != '..') $file_count++;
        }
    }
    
    if ($file_count == 0) {
        del_dir($extract_dir);
        @del_dir($target_dir);
        json_exit(-1, '安装失败，目标目录为空');
    }
    
    // 清理解压目录
    del_dir($extract_dir);
    
    write_log('模板安装成功: ' . $identifier . ', 文件数: ' . $file_count);
    
    json_exit(0, '模板安装成功', [
        'identifier' => $identifier,
        'name' => $template_name ?: $identifier,
        'version' => $template_info['version'] ?? '1.0.0',
        'type' => $template_type,
        'path' => 'template/' . $template_type . '/' . $identifier . '/',
        'file_count' => $file_count
    ]);
}

if ($act === 'check_installed') {
    $identifier = trim($_POST['identifier'] ?? '');
    $template_type = trim($_POST['template_type'] ?? 'index');
    
    if (empty($identifier)) json_exit(-1, '缺少模板标识符');
    
    $valid_types = ['index', 'login', 'home'];
    if (!in_array($template_type, $valid_types)) {
        $template_type = 'index';
    }
    
    $target_dir = $template_dir . $template_type . '/' . $identifier;
    
    if (is_dir($target_dir)) {
        json_exit(0, '已安装', [
            'installed' => true, 
            'version' => '1.0.0',
            'type' => $template_type
        ]);
    }
    
    json_exit(0, '未安装', ['installed' => false]);
}

if ($act === 'get_item_info') {
    $item_id = intval($_GET['item_id'] ?? 0);
    $token = trim($_GET['token'] ?? '');
    $uid = trim($_GET['uid'] ?? '');
    
    if ($item_id <= 0) json_exit(-1, '缺少模板ID');
    
    $template_info = getTemplateInfo($auth_api, $item_id, $token, $uid);
    if ($template_info) {
        json_exit(0, '获取成功', $template_info);
    }
    
    json_exit(-1, '获取模板信息失败');
}

json_exit(-1, '无效操作');
