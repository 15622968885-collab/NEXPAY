<?php
include("../includes/common.php");

@header('Content-Type: application/json; charset=UTF-8');

// 防止PHP执行超时，处理大文件下载和长耗时操作
if(function_exists('set_time_limit')){
    set_time_limit(0);
}
if(function_exists('ignore_user_abort')){
    ignore_user_abort(true);
}

define('UPDATE_DEBUG', false);

// 下载重试次数
define('DOWNLOAD_RETRY_TIMES', 3);
// 下载超时（秒）
define('DOWNLOAD_TIMEOUT', 600);
// 锁定超时（秒）- 30分钟后自动释放
define('LOCK_TIMEOUT', 1800);

// 定义可用的更新线路
define('UPDATE_SERVERS', serialize([
    'main' => [
        'name' => '主线路',
        'url'  => 'https://auth.ge-bai.cn'
    ],
    'backup1' => [
        'name' => '备用线路一',
        'url'  => 'https://auth.nvvs.cn'
    ]
]));

function json_exit($code, $msg, $data = []){
    exit(json_encode(['code' => $code, 'msg' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE));
}

// ==================== 并发锁机制 ====================

/**
 * 获取更新锁文件路径
 */
function getLockFilePath(){
    $dir = ROOT . 'cache';
    if(!is_dir($dir)){
        @mkdir($dir, 0777, true);
    }
    return $dir . '/update_lock.json';
}

/**
 * 尝试获取更新锁
 * @return array ['locked' => bool, 'locker' => array|null]
 */
function acquireUpdateLock(){
    $lockFile = getLockFilePath();
    $lockData = null;

    if(file_exists($lockFile)){
        $lockData = json_decode(file_get_contents($lockFile), true);
        if(is_array($lockData)){
            $elapsed = time() - ($lockData['time'] ?? 0);
            // 锁定超时则自动释放
            if($elapsed < LOCK_TIMEOUT){
                return ['locked' => false, 'locker' => $lockData];
            }
        }
    }

    // 创建/刷新锁
    $lockData = [
        'pid'      => getmypid(),
        'time'     => time(),
        'ip'       => real_ip(0),
        'session'  => session_id(),
        'action'   => 'update'
    ];
    file_put_contents($lockFile, json_encode($lockData), LOCK_EX);
    return ['locked' => true, 'locker' => null];
}

/**
 * 释放更新锁
 */
function releaseUpdateLock(){
    $lockFile = getLockFilePath();
    // 只释放自己的锁
    if(file_exists($lockFile)){
        $lockData = json_decode(file_get_contents($lockFile), true);
        if(is_array($lockData) && $lockData['session'] === session_id()){
            @unlink($lockFile);
        }
    }
}

/**
 * 检查当前是否有锁（不获取）
 */
function checkUpdateLock(){
    $lockFile = getLockFilePath();
    if(!file_exists($lockFile)) return null;
    $lockData = json_decode(file_get_contents($lockFile), true);
    if(!is_array($lockData)) return null;
    $elapsed = time() - ($lockData['time'] ?? 0);
    if($elapsed >= LOCK_TIMEOUT){
        @unlink($lockFile);
        return null;
    }
    return $lockData;
}

// ==================== 更新线路管理 ====================

/**
 * 获取已配置的更新线路列表
 */
function getUpdateServerList(){
    $servers = unserialize(UPDATE_SERVERS);
    if(!is_array($servers)) $servers = [];
    return $servers;
}

/**
 * 获取当前选中的更新线路
 * 返回 [主线路 url, 备用线路1 url, ...]
 */
function getActiveUpdateServers(){
    $allServers = getUpdateServerList();
    $selected = getSetting('update_server');
    if(empty($selected)) $selected = 'main';

    // 按用户选择排序：选中的线路优先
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

/**
 * 切换更新线路
 */
function switchUpdateServer($key){
    $allServers = getUpdateServerList();
    if(!isset($allServers[$key])){
        return false;
    }
    saveSetting('update_server', $key);
    return true;
}

// ==================== 远程文件检测 ====================

function getRemoteFileSize($url){
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_NOBODY => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
    ]);
    curl_exec($ch);
    $size = curl_getinfo($ch, CURLINFO_CONTENT_LENGTH_DOWNLOAD);
    curl_close($ch);
    return $size > 0 ? $size : 0;
}

function checkDiskSpace($dest, $neededBytes){
    $free = @disk_free_space(dirname($dest));
    if($free === false) return true;
    return $free > ($neededBytes + 50 * 1024 * 1024);
}

function validateZipFile($file){
    if(!file_exists($file) || filesize($file) < 100){
        return false;
    }
    $zip = new ZipArchive();
    $ret = $zip->open($file);
    if($ret !== true){
        if(UPDATE_DEBUG){
            error_log("ZIP validation failed for {$file}: code={$ret}");
        }
        return false;
    }
    for($i = 0; $i < $zip->numFiles; $i++){
        $stat = $zip->statIndex($i);
        if($stat === false){
            $zip->close();
            return false;
        }
    }
    $zip->close();
    return true;
}

function update_version(){
    $domain = function_exists('get_current_domain') ? get_current_domain() : '';
    if(empty($domain) && !empty($_SERVER["HTTP_HOST"])){
        $domain = $_SERVER["HTTP_HOST"];
    }
    if(empty($domain) && !empty($_SERVER["SERVER_NAME"])){
        $domain = $_SERVER["SERVER_NAME"];
    }

    // 获取当前选中的线路列表（按优先级排序）
    $auth_servers = getActiveUpdateServers();
    $last_error = '';
    $response = null;

    foreach($auth_servers as $auth_server){
        $url = $auth_server."/check.php?url=".urlencode($domain)."&authcode=".authcode."&ver=".VERSION."&app_uid=3";

        if(UPDATE_DEBUG){
            error_log("Update Check URL: " . $url);
        }

        $response = get_curl($url);

        if(!empty($response)){
            $query = json_decode($response, true);
            if(is_array($query) && isset($query['data'])){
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
            'total_versions' => 0
        );
    }

    $query = json_decode($response, true);

    if(!is_array($query)){
        return array(
            'code' => -1,
            'msg' => '授权服务器返回数据格式错误',
            'local_version' => VERSION,
            'ver' => '未知',
            'version' => '未知',
            'uplog' => '服务器返回: ' . htmlspecialchars(substr($response, 0, 200)),
            'version_list' => array(),
            'incremental_update' => 0,
            'total_versions' => 0
        );
    }

    if(!isset($query['data'])){
        return array(
            'code' => -1,
            'msg' => '授权服务器返回数据缺少data字段',
            'local_version' => VERSION,
            'ver' => '未知',
            'version' => '未知',
            'uplog' => '返回内容: ' . htmlspecialchars(json_encode($query)),
            'version_list' => array(),
            'incremental_update' => 0,
            'total_versions' => 0
        );
    }

    $decoded = authcode(base64_decode($query['data']), 'DECODE', 'wuxianzhifu');

    if(empty($decoded)){
        return array(
            'code' => -1,
            'msg' => '数据解密失败，请检查授权密钥是否正确',
            'local_version' => VERSION,
            'ver' => '未知',
            'version' => '未知',
            'uplog' => '解密密钥可能不匹配',
            'version_list' => array(),
            'incremental_update' => 0,
            'total_versions' => 0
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
            'uplog' => '解密内容: ' . htmlspecialchars(substr($decoded, 0, 200)),
            'version_list' => array(),
            'incremental_update' => 0,
            'total_versions' => 0
        );
    }

    $result['local_version'] = VERSION;

    if(!isset($result['version_list'])){
        $result['version_list'] = array();
    }
    if(!isset($result['incremental_update'])){
        $result['incremental_update'] = 0;
    }
    if(!isset($result['total_versions'])){
        $result['total_versions'] = count($result['version_list']);
    }
    
    return $result;
}

function zipExtractWithList($src, $dest, &$extractedFiles = []){
    // 定义更新时需要排除的文件列表（保护用户配置）
    $excludeFiles = [
        'includes/authcode.php',  // 授权码文件 - 必须保护
        'config.php',             // 数据库配置文件
        'install/install.lock',   // 安装锁定文件
    ];
    
    $zip = new ZipArchive();
    if ($zip->open($src) === true) {
        for($i = 0; $i < $zip->numFiles; $i++){
            $stat = $zip->statIndex($i);
            $filename = $stat['name'];
            
            // 检查是否在排除列表中
            $shouldExclude = false;
            foreach($excludeFiles as $excludeFile){
                if($filename === $excludeFile || strpos($filename, $excludeFile . '/') === 0){
                    $shouldExclude = true;
                    if(UPDATE_DEBUG){
                        error_log("Update: Skipping protected file: {$filename}");
                    }
                    break;
                }
            }
            
            if(!$shouldExclude){
                $extractedFiles[] = $filename;
            }
        }
        
        // 解压时排除特定文件
        for($i = 0; $i < $zip->numFiles; $i++){
            $stat = $zip->statIndex($i);
            $filename = $stat['name'];
            
            $shouldExclude = false;
            foreach($excludeFiles as $excludeFile){
                if($filename === $excludeFile){
                    $shouldExclude = true;
                    break;
                }
            }
            
            if(!$shouldExclude){
                $zip->extractTo($dest, $filename);
            }
        }
        
        $zip->close();
        return true;
    }
    return false;
}

function deldir($dir) {
    if(!is_dir($dir)) return false;
    $dh = opendir($dir);
    while ($file = readdir($dh)) {
        if($file != "." && $file != "..") {
            $fullpath = $dir . "/" . $file;
            if(!is_dir($fullpath)) {
                unlink($fullpath);
            } else {
                deldir($fullpath);
            }
        }
    }
    closedir($dh);
    return rmdir($dir);
}

function updateVersionFile($new_version){
    $version_file = ROOT . 'includes/version.php';
    $content = "<?php\ndefine('VERSION', '".$new_version."');\n?>";
    $written = file_put_contents($version_file, $content);
    if($written === false){
        error_log("Failed to write version file: " . $version_file);
    }
    return $written !== false;
}

function downloadFileWithRetry($url, $dest, &$progressData, $maxRetries = DOWNLOAD_RETRY_TIMES){
    $lastError = '';
    for($attempt = 1; $attempt <= $maxRetries; $attempt++){
        if(UPDATE_DEBUG){
            error_log("Download attempt {$attempt}/{$maxRetries}: {$url}");
        }
        if(downloadFileWithProgress($url, $dest, $progressData)){
            return true;
        }
        $lastError = "下载尝试 {$attempt}/{$maxRetries} 失败";
        @unlink($dest);
        if($attempt < $maxRetries){
            usleep(1000000);
        }
    }
    error_log("Download failed after {$maxRetries} retries: {$url} - {$lastError}");
    return false;
}

function downloadFileWithProgress($url, $dest, &$progressData){
    $fp = fopen($dest, 'w');
    if(!$fp) return false;
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_FILE => $fp,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT => DOWNLOAD_TIMEOUT,
        CURLOPT_CONNECTTIMEOUT => 30,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        CURLOPT_REFERER => 'https://' . (function_exists('get_current_domain') ? get_current_domain() : ($_SERVER['HTTP_HOST'] ?? '')),
        CURLOPT_NOPROGRESS => false,
        CURLOPT_PROGRESSFUNCTION => function($resource, $downloadSize, $downloaded, $uploadSize, $uploaded) use (&$progressData){
            if($downloadSize > 0){
                $progressData['total'] = $downloadSize;
                $progressData['downloaded'] = $downloaded;
                $progressData['percent'] = round(($downloaded / $downloadSize) * 100, 1);
            }
            return 0;
        }
    ]);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    $errno = curl_errno($ch);
    curl_close($ch);
    fclose($fp);
    
    if($result === false || $httpCode != 200){
        $errorMsg = "HTTP Code: {$httpCode}";
        if(!empty($error)){
            $errorMsg .= ", cURL Error ({$errno}): {$error}";
        }
        error_log("Download failed: {$url} - {$errorMsg}");
        @unlink($dest);
        return false;
    }
    
    $fileSize = filesize($dest);
    if($fileSize < 100){
        error_log("Downloaded file too small: {$dest} - {$fileSize} bytes");
        @unlink($dest);
        return false;
    }
    
    return true;
}

function fileGetContentsWithRetry($file, $maxRetries = 3){
    for($attempt = 1; $attempt <= $maxRetries; $attempt++){
        $content = @file_get_contents($file);
        if($content !== false){
            return $content;
        }
        if($attempt < $maxRetries){
            usleep(500000);
        }
    }
    return false;
}

$act = isset($_GET['act']) ? $_GET['act'] : null;

switch($act){
    // ========== 线路管理 ==========
    case 'get_servers':
        $allServers = getUpdateServerList();
        $current = getSetting('update_server');
        if(empty($current)) $current = 'main';
        json_exit(0, '', [
            'servers' => $allServers,
            'current' => $current
        ]);
        break;

    case 'switch_server':
        $key = isset($_POST['key']) ? trim($_POST['key']) : '';
        if(empty($key)){
            json_exit(-1, '参数错误');
        }
        if(switchUpdateServer($key)){
            // 切换后清除缓存，让更新检查使用新线路
            global $CACHE;
            $CACHE->clear();
            json_exit(0, '已切换到 ' . (getUpdateServerList()[$key]['name'] ?? $key));
        } else {
            json_exit(-1, '切换失败，线路不存在');
        }
        break;

    // ========== 并发锁检测 ==========
    case 'check_lock':
        $lockData = checkUpdateLock();
        if($lockData){
            $elapsed = time() - ($lockData['time'] ?? 0);
            $remain = LOCK_TIMEOUT - $elapsed;
            json_exit(0, '', [
                'locked' => true,
                'locker_ip' => $lockData['ip'],
                'elapsed' => $elapsed,
                'remain'  => $remain,
                'remain_text' => gmdate('i:s', $remain)
            ]);
        } else {
            json_exit(0, '', ['locked' => false]);
        }
        break;

    // ========== 检查更新 ==========
    case 'check':
        $ret = update_version();
        json_exit($ret['code'], $ret['msg'], $ret);
        break;
        
    // ========== 下载更新包 ==========
    case 'download':
        // 先检查并发锁
        $lockResult = acquireUpdateLock();
        if(!$lockResult['locked']){
            $locker = $lockResult['locker'];
            $remain = LOCK_TIMEOUT - (time() - $locker['time']);
            json_exit(-2, '当前有其他管理员正在执行更新操作（IP: ' . $locker['ip'] . '，剩余锁定时间约 ' . gmdate('i:s', $remain) . '），请稍后再试');
        }

        $version_index = isset($_GET['index']) ? intval($_GET['index']) : 0;
        
        $ret = update_version();
        if($ret['code'] != 1){
            releaseUpdateLock();
            json_exit(-1, '没有可用的更新');
        }
        
        $version_list = $ret['version_list'];
        if(!isset($version_list[$version_index])){
            releaseUpdateLock();
            json_exit(-1, '版本不存在');
        }
        
        $version_info = $version_list[$version_index];
        $remoteFile = $version_info['file'];
        $zipFile = ROOT . "Archive_v" . $version_info['version'] . ".zip";
        
        $cacheDir = ROOT . 'cache';
        if(!is_dir($cacheDir)){
            @mkdir($cacheDir, 0777, true);
        }
        
        $progressFile = $cacheDir . "/update_progress.json";
        $progressData = ['total' => 0, 'downloaded' => 0, 'percent' => 0, 'status' => 'downloading'];
        
        $remoteSize = getRemoteFileSize($remoteFile);
        if($remoteSize > 0 && !checkDiskSpace($zipFile, $remoteSize)){
            releaseUpdateLock();
            json_exit(-1, '磁盘空间不足，需要至少 ' . round(($remoteSize + 50*1024*1024) / 1024 / 1024, 1) . ' MB 剩余空间');
        }
        
        $downloadSuccess = downloadFileWithRetry($remoteFile, $zipFile, $progressData);
        
        if($downloadSuccess){
            if(!validateZipFile($zipFile)){
                @unlink($zipFile);
                releaseUpdateLock();
                json_exit(-1, '下载的文件损坏，请重试');
            }
            
            file_put_contents($progressFile, json_encode([
                'status' => 'downloaded',
                'file' => $zipFile,
                'version' => $version_info['version'],
                'version_info' => $version_info
            ]));
            json_exit(0, '下载完成', [
                'file' => $zipFile,
                'version' => $version_info['version'],
                'size' => filesize($zipFile)
            ]);
        } else {
            releaseUpdateLock();
            json_exit(-1, '下载失败，请检查网络连接。如持续失败，可尝试手动更新');
        }
        break;
        
    // ========== 查询下载进度 ==========
    case 'progress':
        $progressFile = ROOT . "cache/update_progress.json";
        if(file_exists($progressFile)){
            $data = json_decode(file_get_contents($progressFile), true);
            json_exit(0, '', $data);
        }
        json_exit(0, '', ['status' => 'idle']);
        break;
        
    // ========== 安装更新包 ==========
    case 'install':
        $version_index = isset($_POST['index']) ? intval($_POST['index']) : 0;
        
        $ret = update_version();
        if($ret['code'] != 1){
            json_exit(-1, '没有可用的更新');
        }
        
        $version_list = $ret['version_list'];
        if(!isset($version_list[$version_index])){
            json_exit(-1, '版本不存在');
        }
        
        $version_info = $version_list[$version_index];
        $zipFile = ROOT . "Archive_v" . $version_info['version'] . ".zip";
        
        if(!file_exists($zipFile)){
            json_exit(-1, '更新包不存在，请先下载');
        }
        
        if(!validateZipFile($zipFile)){
            @unlink($zipFile);
            json_exit(-1, '更新包已损坏，请重新下载');
        }
        
        $extractedFiles = [];
        $scriptpath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $scriptpath = substr($scriptpath, 0, strrpos($scriptpath, '/'));
        $admin_path = substr($scriptpath, strrpos($scriptpath, '/') + 1);
        
        if(zipExtractWithList($zipFile, ROOT, $extractedFiles)){
            if($admin_path != 'admin'){
                if(is_dir(ROOT . $admin_path)){
                    deldir(ROOT . $admin_path);
                }
                if(is_dir(ROOT . 'admin')){
                    rename(ROOT . 'admin', ROOT . $admin_path);
                }
            }
            
            $sqlResult = ['success' => 0, 'failed' => 0, 'errors' => []];
            if(!empty($version_info['sql_file']) && file_exists(ROOT . $version_info['sql_file'])){
                $sql_content = fileGetContentsWithRetry(ROOT . $version_info['sql_file']);
                if($sql_content !== false){
                    $sql = explode(';', $sql_content);
                    foreach($sql as $query){
                        $query = trim($query);
                        if(empty($query)) continue;
                        if($DB->query($query)){
                            $sqlResult['success']++;
                        } else {
                            $sqlResult['failed']++;
                            $sqlResult['errors'][] = $DB->error();
                        }
                    }
                }
            }
            
            if(function_exists("opcache_reset")) @opcache_reset();
            
            @unlink($zipFile);
            
            if(!updateVersionFile($version_info['version'])){
                error_log("Warning: Failed to update version file to " . $version_info['version']);
            }
            
            $progressFile = ROOT . "cache/update_progress.json";
            @unlink($progressFile);
            
            // 更新完成后释放锁
            releaseUpdateLock();
            
            json_exit(0, '安装成功', [
                'version' => $version_info['version'],
                'ver' => $version_info['ver'],
                'files' => $extractedFiles,
                'file_count' => count($extractedFiles),
                'sql' => $sqlResult
            ]);
        } else {
            @unlink($zipFile);
            json_exit(-1, '解压失败，请重试');
        }
        break;
        
    // ========== 一键全部更新 ==========
    case 'do_all':
        $lockResult = acquireUpdateLock();
        if(!$lockResult['locked']){
            $locker = $lockResult['locker'];
            $remain = LOCK_TIMEOUT - (time() - $locker['time']);
            json_exit(-2, '当前有其他管理员正在执行更新操作（IP: ' . $locker['ip'] . '，剩余锁定时间约 ' . gmdate('i:s', $remain) . '），请稍后再试');
        }

        $ret = update_version();
        
        if($ret['code'] != 1){
            releaseUpdateLock();
            json_exit(-1, '没有可用的更新');
        }
        
        $version_list = $ret['version_list'];
        if(empty($version_list)){
            releaseUpdateLock();
            json_exit(-1, '没有可用的更新版本');
        }
        
        $allFiles = [];
        $successVersions = [];
        $failedVersions = [];
        $sqlTotal = ['success' => 0, 'failed' => 0];
        
        $scriptpath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $scriptpath = substr($scriptpath, 0, strrpos($scriptpath, '/'));
        $admin_path = substr($scriptpath, strrpos($scriptpath, '/') + 1);
        
        $cacheDir = ROOT . 'cache';
        if(!is_dir($cacheDir)){
            @mkdir($cacheDir, 0777, true);
        }
        
        foreach($version_list as $index => $version_info){
            $remoteFile = $version_info['file'];
            $zipFile = ROOT . "Archive_v" . $version_info['version'] . ".zip";
            
            $progressData = ['total' => 0, 'downloaded' => 0, 'percent' => 0];
            
            if(UPDATE_DEBUG){
                error_log("do_all: processing version {$version_info['ver']} ({$version_info['version']})");
            }
            
            if(!downloadFileWithRetry($remoteFile, $zipFile, $progressData)){
                $failedVersions[] = $version_info['ver'] . ' (下载失败)';
                error_log("do_all: download failed for version {$version_info['ver']}");
                continue;
            }
            
            if(!validateZipFile($zipFile)){
                $failedVersions[] = $version_info['ver'] . ' (文件损坏)';
                @unlink($zipFile);
                error_log("do_all: zip validation failed for version {$version_info['ver']}");
                continue;
            }
            
            $extractedFiles = [];
            if(zipExtractWithList($zipFile, ROOT, $extractedFiles)){
                if($admin_path != 'admin'){
                    if(is_dir(ROOT . $admin_path)){
                        deldir(ROOT . $admin_path);
                    }
                    if(is_dir(ROOT . 'admin')){
                        rename(ROOT . 'admin', ROOT . $admin_path);
                    }
                }
                
                if(!empty($version_info['sql_file']) && file_exists(ROOT . $version_info['sql_file'])){
                    $sql_content = fileGetContentsWithRetry(ROOT . $version_info['sql_file']);
                    if($sql_content !== false){
                        $sql = explode(';', $sql_content);
                        foreach($sql as $query){
                            $query = trim($query);
                            if(empty($query)) continue;
                            if($DB->query($query)){
                                $sqlTotal['success']++;
                            } else {
                                $sqlTotal['failed']++;
                            }
                        }
                    }
                }
                
                updateVersionFile($version_info['version']);
                $successVersions[] = $version_info['ver'];
                $allFiles = array_merge($allFiles, $extractedFiles);
            } else {
                $failedVersions[] = $version_info['ver'] . ' (解压失败)';
                error_log("do_all: extract failed for version {$version_info['ver']}");
            }
            
            @unlink($zipFile);
        }
        
        if(function_exists("opcache_reset")) @opcache_reset();
        
        // 全部完成后释放锁
        releaseUpdateLock();
        
        $msg = '更新完成';
        if(!empty($failedVersions)){
            $msg .= '，部分版本更新失败：' . implode('; ', $failedVersions);
        }
        
        json_exit(0, $msg, [
            'success_versions' => $successVersions,
            'failed_versions' => $failedVersions,
            'files' => array_unique($allFiles),
            'file_count' => count(array_unique($allFiles)),
            'sql' => $sqlTotal
        ]);
        break;
        
    default:
        json_exit(-1, '无效操作');
}
