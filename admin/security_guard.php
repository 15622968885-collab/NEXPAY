<?php
/**
 * 系统安全卫士 - 全面系统安全检测
 * 检测系统异常行为、安全配置、文件完整性等
 */
include("../includes/common.php");
$title = '系统安全卫士';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));
$securityChecks = [];
$categoryOrder = 0;

function addCheck(&$arr, $key, $data){
	global $categoryOrder;
	$data['order'] = $categoryOrder++;
	$arr[$key] = $data;
}

// ==========================================
// 一、基础安全检测
// ==========================================

// 1. 安装目录安全
$installLock = file_exists(ROOT.'install/install.lock');
$installDir = is_dir(ROOT.'install');
addCheck($securityChecks, 'install', [
	'category' => '基础安全',
	'name' => '安装目录安全',
	'status' => $installLock && !$installDir ? 'safe' : ($installDir ? 'danger' : 'warning'),
	'message' => $installDir ? 'install 目录未删除，可直接访问重装' : ($installLock ? 'install目录已删除' : 'install.lock 不存在，系统可能未正确安装'),
	'fix' => $installDir ? '立即删除 install 目录' : '',
	'fix_url' => '#',
]);

// 2. 后台路径安全
$adminDir = basename(dirname(__FILE__));
addCheck($securityChecks, 'admin_path', [
	'category' => '基础安全',
	'name' => '后台路径安全',
	'status' => $adminDir === 'admin' ? 'warning' : 'safe',
	'message' => $adminDir === 'admin' ? '后台路径为默认 admin，建议修改' : '后台路径已自定义',
	'detail' => '当前后台路径: '.$adminDir,
	'fix' => $adminDir === 'admin' ? '使用路径修改功能' : '',
	'fix_url' => $adminDir === 'admin' ? './set_admin_path.php' : '',
]);

// 3. 敏感文件权限检测
$sensitiveFiles = [
	'includes/authcode.php' => '授权码文件',
	'includes/common.php' => '核心公共文件',
	'config.php' => '数据库配置文件',
];
$permissionIssues = [];
foreach($sensitiveFiles as $file => $name){
	$fullPath = ROOT.$file;
	if(file_exists($fullPath)){
		$perms = fileperms($fullPath);
		$octal = substr(sprintf('%o', $perms), -3);
		if(intval($octal) > 644){
			$permissionIssues[] = "{$name} ({$octal})";
		}
	}
}
addCheck($securityChecks, 'permissions', [
	'category' => '基础安全',
	'name' => '敏感文件权限',
	'status' => empty($permissionIssues) ? 'safe' : 'warning',
	'message' => empty($permissionIssues) ? '敏感文件权限正常(644)' : '权限过高: '.implode(', ', $permissionIssues),
	'detail' => '建议敏感文件权限设置为 644 或 600',
	'fix' => empty($permissionIssues) ? '' : '使用 chmod 644 修复',
	'fix_url' => '',
]);

// 4. PHP版本检测
$phpVersion = PHP_VERSION;
$phpMin = '7.4';
$phpRecommended = '8.0';
addCheck($securityChecks, 'php_version', [
	'category' => '基础安全',
	'name' => 'PHP版本',
	'status' => version_compare($phpVersion, $phpRecommended, '>=') ? 'safe' : (version_compare($phpVersion, $phpMin, '>=') ? 'warning' : 'danger'),
	'message' => "PHP {$phpVersion}",
	'detail' => version_compare($phpVersion, $phpRecommended, '<') ? "建议升级到 {$phpRecommended}+ 以获得更好的性能和安全性" : '版本符合推荐要求',
	'fix' => version_compare($phpVersion, $phpRecommended, '<') ? '联系服务器运营商升级PHP' : '',
	'fix_url' => '',
]);

// 5. PHP安全配置
$safeConfig = [
	'display_errors' => !ini_get('display_errors'),
	'expose_php' => !ini_get('expose_php'),
	'allow_url_fopen' => ini_get('allow_url_fopen'),
	'open_basedir' => ini_get('open_basedir') ? true : false,
	'disable_functions' => ini_get('disable_functions'),
];
$configIssues = [];
if(!$safeConfig['display_errors']) $configIssues[] = 'display_errors 未关闭（泄露敏感信息）';
if(!$safeConfig['expose_php']) $configIssues[] = 'expose_php 未关闭（暴露PHP版本）';
if($safeConfig['allow_url_fopen']) $configIssues[] = 'allow_url_fopen 开启（远程文件包含风险）';
if(!$safeConfig['open_basedir']) $configIssues[] = 'open_basedir 未配置（文件访问限制不足）';
addCheck($securityChecks, 'php_config', [
	'category' => '基础安全',
	'name' => 'PHP安全配置',
	'status' => empty($configIssues) ? 'safe' : (count($configIssues) > 2 ? 'danger' : 'warning'),
	'message' => empty($configIssues) ? '安全配置正常' : '发现 '.count($configIssues).' 个问题',
	'detail' => implode('<br>• ', array_merge([''], $configIssues)),
	'fix' => empty($configIssues) ? '' : '修改 php.ini 配置文件',
	'fix_url' => '',
]);

// 6. HTTPS检测
$isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
addCheck($securityChecks, 'https', [
	'category' => '基础安全',
	'name' => 'HTTPS加密',
	'status' => $isHttps ? 'safe' : 'danger',
	'message' => $isHttps ? '已启用HTTPS加密传输' : '未启用HTTPS，数据传输存在风险',
	'detail' => $isHttps ? '' : '建议配置SSL证书，启用HTTPS加密传输敏感数据',
	'fix' => $isHttps ? '' : '部署SSL证书',
	'fix_url' => '',
]);

// 7. 磁盘空间检测
$diskFree = @disk_free_space(ROOT);
$diskTotal = @disk_total_space(ROOT);
$diskUsedPercent = $diskTotal > 0 ? round(($diskTotal - $diskFree) / $diskTotal * 100, 1) : 0;
addCheck($securityChecks, 'disk', [
	'category' => '基础安全',
	'name' => '磁盘空间',
	'status' => $diskUsedPercent > 95 ? 'danger' : ($diskUsedPercent > 85 ? 'warning' : 'safe'),
	'message' => "使用率 {$diskUsedPercent}%，剩余 ".($diskFree > 0 ? round($diskFree/1024/1024/1024, 2).' GB' : '未知'),
	'detail' => $diskUsedPercent > 85 ? '磁盘空间不足，建议清理日志和备份文件' : '',
	'fix' => $diskUsedPercent > 85 ? '清理系统日志和备份' : '',
	'fix_url' => $diskUsedPercent > 85 ? './clean.php' : '',
]);

// ==========================================
// 二、系统服务检测
// ==========================================

// 8. 数据库连接与状态
$dbStatus = 'safe';
$dbMessage = '数据库连接正常';
$dbDetail = '';
try{
	$DB->getColumn("SELECT 1");
	// 检查数据库大小
	$dbSize = $DB->getColumn("SELECT ROUND(SUM(data_length+index_length)/1024/1024,2) FROM information_schema.tables WHERE table_schema=DATABASE()");
	$dbDetail = $dbSize ? "数据库大小: {$dbSize} MB" : '';
}catch(Exception $e){
	$dbStatus = 'danger';
	$dbMessage = '数据库连接异常';
	$dbDetail = $e->getMessage();
}
addCheck($securityChecks, 'database', [
	'category' => '系统服务',
	'name' => '数据库健康',
	'status' => $dbStatus,
	'message' => $dbMessage,
	'detail' => $dbDetail,
	'fix' => $dbStatus === 'danger' ? '检查数据库配置' : '',
	'fix_url' => $dbStatus === 'danger' ? './set_site.php' : '',
]);

// 9. 缓存系统检测
$cacheStatus = 'safe';
$cacheMessage = '缓存系统正常';
$cacheDetail = '';
if(class_exists('\\lib\\Cache')){
	try{
		$testKey = 'security_test_'.time();
		$CACHE->save($testKey, 'ok', 1);
		$val = $CACHE->read($testKey);
		if($val !== 'ok'){
			$cacheStatus = 'warning';
			$cacheMessage = '缓存读写异常';
		}
		$cacheType = get_class($CACHE);
		$cacheDetail = "缓存类型: {$cacheType}";
	}catch(Exception $e){
		$cacheStatus = 'warning';
		$cacheMessage = '缓存系统异常: '.$e->getMessage();
	}
}else{
	$cacheStatus = 'warning';
	$cacheMessage = '缓存类未加载';
}
addCheck($securityChecks, 'cache', [
	'category' => '系统服务',
	'name' => '缓存系统',
	'status' => $cacheStatus,
	'message' => $cacheMessage,
	'detail' => $cacheDetail,
	'fix' => $cacheStatus !== 'safe' ? '检查缓存配置' : '',
	'fix_url' => $cacheStatus !== 'safe' ? './set_cache.php' : '',
]);

// 10. 定时任务(Cron)检测
$cronLastRun = $DB->getColumn("SELECT MAX(addtime) FROM pre_order LIMIT 1");
$cronTimeCheck = $DB->getColumn("SELECT MAX(addtime) FROM pre_cron_log LIMIT 1");
$cronStatus = 'safe';
$cronMessage = '定时任务运行正常';
$cronDetail = '';
if($cronTimeCheck){
	$cronLast = strtotime($cronTimeCheck);
	$cronDiff = time() - $cronLast;
	if($cronDiff > 600){
		$cronStatus = 'warning';
		$cronMessage = '定时任务可能异常';
		$cronDetail = "上次运行: {$cronTimeCheck} (".round($cronDiff/60)."分钟前)";
	}else{
		$cronDetail = "上次运行: {$cronTimeCheck} (".round($cronDiff/60)."分钟前)";
	}
}else{
	// 尝试检测cron.php是否存在且可访问
	$cronUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://').($_SERVER['HTTP_HOST'] ?? 'localhost').'/cron.php';
	$cronStatus = 'warning';
	$cronMessage = '无法获取定时任务运行记录';
	$cronDetail = "请确保已设置计划任务访问: {$cronUrl}";
}
addCheck($securityChecks, 'cron', [
	'category' => '系统服务',
	'name' => '定时任务(Cron)',
	'status' => $cronStatus,
	'message' => $cronMessage,
	'detail' => $cronDetail,
	'fix' => $cronStatus !== 'safe' ? '配置计划任务' : '',
	'fix_url' => './set_site.php',
]);

// 11. 支付通道健康检测
$channelTotal = $DB->getColumn("SELECT COUNT(*) FROM pre_channel");
$channelActive = $DB->getColumn("SELECT COUNT(*) FROM pre_channel WHERE status=1");
$channelDown = $channelTotal - $channelActive;
addCheck($securityChecks, 'channels', [
	'category' => '系统服务',
	'name' => '支付通道状态',
	'status' => $channelDown > $channelTotal * 0.5 ? 'danger' : ($channelDown > 0 ? 'warning' : 'safe'),
	'message' => "总 {$channelTotal} 个通道，运行中 {$channelActive} 个，关闭 {$channelDown} 个",
	'detail' => $channelDown > 0 ? '有关闭的支付通道，请检查是否需要恢复' : '',
	'fix' => $channelDown > 0 ? '查看通道管理' : '',
	'fix_url' => $channelDown > 0 ? './set_pay.php' : '',
]);

// 12. PHP扩展检测
$requiredExts = ['curl', 'json', 'pdo', 'pdo_mysql', 'gd', 'mbstring', 'openssl'];
$missingExts = [];
foreach($requiredExts as $ext){
	if(!extension_loaded($ext)){
		$missingExts[] = $ext;
	}
}
// Redis可选
$redisLoaded = extension_loaded('redis');
addCheck($securityChecks, 'extensions', [
	'category' => '系统服务',
	'name' => 'PHP扩展检测',
	'status' => empty($missingExts) ? 'safe' : 'danger',
	'message' => empty($missingExts) ? '所有必需PHP扩展已加载' : '缺少扩展: '.implode(', ', $missingExts),
	'detail' => $redisLoaded ? 'Redis扩展已安装（可选）' : 'Redis扩展未安装（可选），共检测 '.count($requiredExts).' 个必需扩展',
	'fix' => empty($missingExts) ? '' : '联系服务器运营商安装缺失扩展',
	'fix_url' => '',
]);

// ==========================================
// 三、网络安全检测
// ==========================================

// 13. 登录异常检测（暴力破解）
$loginFails = $DB->getColumn("SELECT COUNT(*) FROM pre_log WHERE type=2 AND date='{$today}'");
$loginFailsYesterday = $DB->getColumn("SELECT COUNT(*) FROM pre_log WHERE type=2 AND date='{$yesterday}'");
$loginFailsWeek = $DB->getColumn("SELECT COUNT(*) FROM pre_log WHERE type=2 AND addtime >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
addCheck($securityChecks, 'login_fails', [
	'category' => '网络安全',
	'name' => '暴力破解检测',
	'status' => $loginFails > 100 ? 'danger' : ($loginFails > 30 ? 'warning' : ($loginFails > 0 ? 'info' : 'safe')),
	'message' => "今日失败 {$loginFails} 次 | 昨日 {$loginFailsYesterday} 次 | 近7天 {$loginFailsWeek} 次",
	'detail' => $loginFails > 30 ? '存在大量登录失败，可能遭受暴力破解攻击，建议临时封禁攻击IP' : ($loginFails > 0 ? '少量登录失败属于正常现象' : ''),
	'fix' => $loginFails > 30 ? '查看登录日志并封禁恶意IP' : '',
	'fix_url' => $loginFails > 30 ? './log.php' : '',
]);

// 14. 异常IP检测
$blacklistCount = $DB->getColumn("SELECT COUNT(*) FROM pre_blacklist WHERE type=1");
$blacklistToday = $DB->getColumn("SELECT COUNT(*) FROM pre_blacklist WHERE type=1 AND DATE(addtime)='{$today}'");
addCheck($securityChecks, 'blacklist', [
	'category' => '网络安全',
	'name' => 'IP黑名单',
	'status' => $blacklistToday > 10 ? 'danger' : ($blacklistCount > 200 ? 'warning' : 'safe'),
	'message' => "累计黑名单 {$blacklistCount} 条，今日新增 {$blacklistToday} 条",
	'detail' => $blacklistToday > 10 ? '今日新增大量黑名单，可能存在恶意攻击' : '',
	'fix' => $blacklistToday > 10 ? '查看黑名单详情' : '',
	'fix_url' => $blacklistToday > 10 ? './set_blacklist.php' : '',
]);

// 15. 风险订单检测
$riskCount = $DB->getColumn("SELECT COUNT(*) FROM pre_risk WHERE date='{$today}'");
$riskTotal = $DB->getColumn("SELECT COUNT(*) FROM pre_risk");
addCheck($securityChecks, 'risk_orders', [
	'category' => '网络安全',
	'name' => '风险订单监控',
	'status' => $riskCount > 20 ? 'danger' : ($riskCount > 5 ? 'warning' : 'safe'),
	'message' => "今日风险订单 {$riskCount} 条（累计 {$riskTotal} 条）",
	'detail' => $riskCount > 5 ? '存在较多风险订单，建议检查商品内容和商户资质' : '',
	'fix' => $riskCount > 5 ? '查看风险记录' : '',
	'fix_url' => $riskCount > 5 ? './risk.php' : '',
]);

// 16. 投诉单检测
$complainToday = 0;
$complainTotal = 0;
try{
	$complainToday = intval($DB->getColumn("SELECT COUNT(*) FROM pre_complain WHERE DATE(addtime)='{$today}'"));
	$complainTotal = intval($DB->getColumn("SELECT COUNT(*) FROM pre_complain"));
}catch(Exception $e){}
addCheck($securityChecks, 'complains', [
	'category' => '网络安全',
	'name' => '投诉单检测',
	'status' => $complainToday > 3 ? 'danger' : ($complainToday > 0 ? 'warning' : 'safe'),
	'message' => "今日投诉 {$complainToday} 条（累计 {$complainTotal} 条）",
	'detail' => $complainToday > 0 ? '有新的投诉单需要处理' : '',
	'fix' => $complainToday > 0 ? '查看投诉管理' : '',
	'fix_url' => $complainToday > 0 ? './complain.php' : '',
]);

// 17. 未支付超时订单检测
$pendingOrders = $DB->getColumn("SELECT COUNT(*) FROM pre_order WHERE status=0 AND addtime < DATE_SUB(NOW(), INTERVAL 2 HOUR)");
$pendingToday = $DB->getColumn("SELECT COUNT(*) FROM pre_order WHERE status=0 AND date='{$today}'");
addCheck($securityChecks, 'pending_orders', [
	'category' => '网络安全',
	'name' => '超时未支付订单',
	'status' => $pendingOrders > 500 ? 'danger' : ($pendingOrders > 100 ? 'warning' : 'safe'),
	'message' => "超时2小时未支付 {$pendingOrders} 条（今日全部 {$pendingToday} 条）",
	'detail' => $pendingOrders > 100 ? '大量超时订单堆积，建议清理无效订单' : '',
	'fix' => $pendingOrders > 100 ? '清理超时订单' : '',
	'fix_url' => $pendingOrders > 100 ? './clean.php' : '',
]);

// ==========================================
// 四、用户安全检测
// ==========================================

// 18. 被封禁商户检测
$bannedUsers = $DB->getColumn("SELECT COUNT(*) FROM pre_user WHERE status=0");
$bannedPay = $DB->getColumn("SELECT COUNT(*) FROM pre_user WHERE pay=0 AND status=1");
$totalUsers = $DB->getColumn("SELECT COUNT(*) FROM pre_user");
addCheck($securityChecks, 'banned_users', [
	'category' => '用户安全',
	'name' => '商户状态监控',
	'status' => $bannedUsers > $totalUsers * 0.1 ? 'warning' : 'safe',
	'message' => "总商户 {$totalUsers} 家，封禁 {$bannedUsers} 家，支付关闭 {$bannedPay} 家",
	'detail' => $bannedUsers > 0 ? '部分商户已被封禁，请确认是否需要解封' : '',
	'fix' => $bannedUsers > 0 ? '查看用户管理' : '',
	'fix_url' => $bannedUsers > 0 ? './uset.php' : '',
]);

// 19. 未实名商户检测
$unverifiedUsers = $DB->getColumn("SELECT COUNT(*) FROM pre_user WHERE cert=0 AND status=1 AND pay=1");
$certRequired = $DB->getColumn("SELECT v FROM pre_config WHERE k='cert_force' LIMIT 1");
addCheck($securityChecks, 'cert_users', [
	'category' => '用户安全',
	'name' => '实名认证状态',
	'status' => $certRequired === '1' && $unverifiedUsers > 0 ? 'warning' : 'safe',
	'message' => "未实名认证活跃商户 {$unverifiedUsers} 家",
	'detail' => $certRequired === '1' ? '系统已开启强制实名，请督促未实名商户完成认证' : '',
	'fix' => $certRequired === '1' && $unverifiedUsers > 0 ? '查看实名认证' : '',
	'fix_url' => $certRequired === '1' && $unverifiedUsers > 0 ? './uset.php' : '',
]);

// 20. 保证金不足商户检测
$depositEnabled = $DB->getColumn("SELECT v FROM pre_config WHERE k='user_deposit' LIMIT 1");
if($depositEnabled > 0){
	$depositInsufficient = $DB->getColumn("SELECT COUNT(*) FROM pre_user WHERE deposit < '{$depositEnabled}' AND status=1 AND pay=1");
	addCheck($securityChecks, 'deposit_users', [
		'category' => '用户安全',
		'name' => '保证金不足商户',
		'status' => $depositInsufficient > 50 ? 'warning' : ($depositInsufficient > 0 ? 'info' : 'safe'),
		'message' => "保证金不足商户 {$depositInsufficient} 家（标准: {$depositEnabled}元）",
		'detail' => $depositInsufficient > 0 ? '部分商户保证金不足，可能影响交易' : '',
		'fix' => '',
		'fix_url' => '',
	]);
}

// 21. 高频交易商户检测
$highFreqUsers = $DB->getColumn("SELECT COUNT(DISTINCT uid) FROM pre_order WHERE date='{$today}' AND status=1 GROUP BY uid HAVING COUNT(*) > 1000");
addCheck($securityChecks, 'high_freq', [
	'category' => '用户安全',
	'name' => '高频交易监控',
	'status' => $highFreqUsers > 5 ? 'warning' : 'safe',
	'message' => "今日高频交易商户 (>1000笔) {$highFreqUsers} 家",
	'detail' => $highFreqUsers > 5 ? '存在高频交易商户，建议检查是否存在刷单行为' : '',
	'fix' => $highFreqUsers > 5 ? '查看订单记录' : '',
	'fix_url' => $highFreqUsers > 5 ? './ajax_order.php' : '',
]);

// ==========================================
// 五、数据安全检测
// ==========================================

// 22. 数据库备份状态
$backupDir = ROOT . 'backup/';
$hasBackup = false;
$backupTime = '';
$backupSize = '';
if(is_dir($backupDir)){
	$backupFiles = glob($backupDir . '*.sql*');
	if($backupFiles){
		$latestBackup = max($backupFiles);
		$hasBackup = true;
		$backupTime = date('Y-m-d H:i', filemtime($latestBackup));
		$backupSize = round(filesize($latestBackup)/1024/1024, 2).' MB';
		$backupDays = floor((time() - filemtime($latestBackup))/86400);
	}
}
addCheck($securityChecks, 'backup', [
	'category' => '数据安全',
	'name' => '数据库备份',
	'status' => !$hasBackup ? 'danger' : ($backupDays > 7 ? 'warning' : 'safe'),
	'message' => $hasBackup ? "最近备份: {$backupTime} ({$backupSize})" : '未找到数据库备份',
	'detail' => $hasBackup ? ($backupDays > 7 ? "备份距今 {$backupDays} 天，建议更频繁备份" : '备份及时') : '建议立即创建数据库备份',
	'fix' => !$hasBackup || $backupDays > 7 ? '立即备份数据库' : '',
	'fix_url' => !$hasBackup || $backupDays > 7 ? './data_backup.php' : '',
]);

// 23. 日志文件大小检测
$logDir = ROOT . 'includes/log/';
$logSize = 0;
if(is_dir($logDir)){
	$logFiles = glob($logDir . '*.log');
	foreach($logFiles as $f){
		$logSize += filesize($f);
	}
}
$logSizeMB = round($logSize/1024/1024, 2);
addCheck($securityChecks, 'log_size', [
	'category' => '数据安全',
	'name' => '日志文件大小',
	'status' => $logSizeMB > 500 ? 'danger' : ($logSizeMB > 100 ? 'warning' : 'safe'),
	'message' => "日志总大小 {$logSizeMB} MB",
	'detail' => $logSizeMB > 100 ? '日志文件过大，建议定期清理' : '',
	'fix' => $logSizeMB > 100 ? '清理日志文件' : '',
	'fix_url' => $logSizeMB > 100 ? './clean.php' : '',
]);

// 24. 未结算金额检测
$unsettleTotal = round($DB->getColumn("SELECT SUM(realmoney) FROM pre_settle WHERE status=0"), 2);
$unsettleCount = $DB->getColumn("SELECT COUNT(*) FROM pre_settle WHERE status=0");
addCheck($securityChecks, 'unsettled', [
	'category' => '数据安全',
	'name' => '待结算金额',
	'status' => $unsettleTotal > 10000 ? 'info' : 'safe',
	'message' => "待结算 {$unsettleCount} 笔，共 {$unsettleTotal} 元",
	'detail' => $unsettleTotal > 10000 ? '待结算金额较大，建议及时处理' : '',
	'fix' => $unsettleTotal > 0 ? '前往结算管理' : '',
	'fix_url' => $unsettleTotal > 0 ? './set_settle.php' : '',
]);

// 25. 退款异常检测
$refundPending = $DB->getColumn("SELECT COUNT(*) FROM pre_refundorder WHERE status=0");
$refundTotal = $DB->getColumn("SELECT COUNT(*) FROM pre_refundorder");
addCheck($securityChecks, 'refunds', [
	'category' => '数据安全',
	'name' => '退款处理状态',
	'status' => $refundPending > 10 ? 'warning' : 'safe',
	'message' => "待处理退款 {$refundPending} 条（共 {$refundTotal} 条）",
	'detail' => $refundPending > 0 ? '有退款申请待处理' : '',
	'fix' => $refundPending > 0 ? '查看退款管理' : '',
	'fix_url' => $refundPending > 0 ? './refund.php' : '',
]);

// ==========================================
// 六、文件完整性检测
// ==========================================

// 26. 核心文件检测
$coreFiles = [
	'includes/common.php',
	'includes/functions.php',
	'config.php',
	'cron.php',
	'cashier.php',
	'submit2.php',
];
$missingCore = [];
foreach($coreFiles as $f){
	if(!file_exists(ROOT.$f)){
		$missingCore[] = $f;
	}
}
addCheck($securityChecks, 'core_files', [
	'category' => '文件完整性',
	'name' => '核心文件完整性',
	'status' => empty($missingCore) ? 'safe' : 'danger',
	'message' => empty($missingCore) ? '所有核心文件存在' : '缺少文件: '.implode(', ', $missingCore),
	'detail' => '检测 '.count($coreFiles).' 个核心文件',
	'fix' => empty($missingCore) ? '' : '从备份恢复缺失文件',
	'fix_url' => '',
]);

// 27. 插件目录完整性
$pluginDir = ROOT . 'plugins/';
$pluginCount = 0;
$pluginIssues = [];
if(is_dir($pluginDir)){
	$plugins = scandir($pluginDir);
	foreach($plugins as $p){
		if($p === '.' || $p === '..') continue;
		if(is_dir($pluginDir.$p)){
			$pluginCount++;
			$phpFiles = glob($pluginDir.$p.'/*.php');
			if(empty($phpFiles)){
				$pluginIssues[] = $p.'(无PHP文件)';
			}
		}
	}
}
addCheck($securityChecks, 'plugins', [
	'category' => '文件完整性',
	'name' => '支付插件完整性',
	'status' => empty($pluginIssues) ? 'safe' : 'warning',
	'message' => "检测到 {$pluginCount} 个支付插件",
	'detail' => empty($pluginIssues) ? '' : '异常插件: '.implode(', ', $pluginIssues),
	'fix' => '',
	'fix_url' => '',
]);

// 28. 可疑文件扫描（最近7天新增PHP文件）
$recentFiles = [];
$adminFiles = glob(ROOT.'admin/*.php');
foreach($adminFiles as $f){
	$mtime = filemtime($f);
	if($mtime > time() - 86400*7 && $mtime < time() - 86400*2){ // 排除刚修改的
		$fn = basename($f);
		// 只标记不在菜单中的文件
		$recentFiles[] = $fn;
	}
}
addCheck($securityChecks, 'suspicious_files', [
	'category' => '文件完整性',
	'name' => '可疑文件检测',
	'status' => count($recentFiles) > 3 ? 'warning' : 'safe',
	'message' => count($recentFiles) > 0 ? '近7天新增/修改 '.count($recentFiles).' 个管理后台PHP文件' : '近7天无异常文件改动',
	'detail' => count($recentFiles) > 0 ? implode(', ', $recentFiles) : '',
	'fix' => count($recentFiles) > 3 ? '检查新增文件是否可疑' : '',
	'fix_url' => '',
]);

// ==========================================
// 七、运营安全检测
// ==========================================

// 29. 今日交易概况
$todayOrders = $DB->getColumn("SELECT COUNT(*) FROM pre_order WHERE date='{$today}'");
$todaySuccess = $DB->getColumn("SELECT COUNT(*) FROM pre_order WHERE date='{$today}' AND status=1");
$todayMoney = round($DB->getColumn("SELECT SUM(money) FROM pre_order WHERE date='{$today}' AND status=1"), 2);
$todayRate = $todayOrders > 0 ? round($todaySuccess/$todayOrders*100, 1) : 0;
addCheck($securityChecks, 'today_stats', [
	'category' => '运营安全',
	'name' => '今日交易概览',
	'status' => $todayRate < 50 && $todayOrders > 10 ? 'warning' : 'safe',
	'message' => "订单 {$todayOrders} 笔，成功 {$todaySuccess} 笔 ({$todayRate}%)，金额 ¥{$todayMoney}",
	'detail' => $todayRate < 50 && $todayOrders > 10 ? '成功率低于50%，可能存在支付通道问题' : '',
	'fix' => $todayRate < 50 && $todayOrders > 10 ? '检查支付通道' : '',
	'fix_url' => $todayRate < 50 && $todayOrders > 10 ? './set_pay.php' : '',
]);

// 30. 转账异常检测
$transferFailToday = $DB->getColumn("SELECT COUNT(*) FROM pre_transfer WHERE status=2 AND date='{$today}'");
$transferTotal = $DB->getColumn("SELECT COUNT(*) FROM pre_transfer WHERE date='{$today}'");
addCheck($securityChecks, 'transfers', [
	'category' => '运营安全',
	'name' => '转账异常检测',
	'status' => $transferFailToday > 5 ? 'warning' : 'safe',
	'message' => "今日转账 {$transferTotal} 笔，失败 {$transferFailToday} 笔",
	'detail' => $transferFailToday > 5 ? '转账失败较多，请检查转账配置和余额' : '',
	'fix' => $transferFailToday > 5 ? '查看转账记录' : '',
	'fix_url' => $transferFailToday > 5 ? './transfer.php' : '',
]);

// 31. 系统用户登录入口检测
$loginPathEnabled = $DB->getColumn("SELECT v FROM pre_config WHERE k='admin_login_path_enabled' LIMIT 1");
$loginPath = $DB->getColumn("SELECT v FROM pre_config WHERE k='admin_login_path' LIMIT 1");
addCheck($securityChecks, 'admin_login_path', [
	'category' => '运营安全',
	'name' => '后台登录入口保护',
	'status' => $loginPathEnabled === '1' ? 'safe' : 'warning',
	'message' => $loginPathEnabled === '1' ? "已启用自定义登录入口 ({$loginPath})" : '未启用自定义登录入口',
	'detail' => $loginPathEnabled === '1' ? '' : '建议设置自定义后台登录入口，增加安全性',
	'fix' => $loginPathEnabled !== '1' ? '配置自定义登录入口' : '',
	'fix_url' => $loginPathEnabled !== '1' ? './set_site.php' : '',
]);

// 32. 系统版本检测
$versionFile = ROOT . 'config.php';
$sysVersion = '未知';
if(file_exists($versionFile)){
	preg_match('/\$version\s*=\s*[\'"]([^\'"]+)[\'"]/', file_get_contents($versionFile), $m);
	if($m) $sysVersion = $m[1];
}
addCheck($securityChecks, 'version', [
	'category' => '运营安全',
	'name' => '系统版本信息',
	'status' => 'info',
	'message' => "系统版本: {$sysVersion} | PHP {$phpVersion} | MySQL 运行中",
	'detail' => '',
	'fix' => '',
	'fix_url' => '',
]);

// 统计安全状态
$safeCount = 0;
$warningCount = 0;
$dangerCount = 0;
$infoCount = 0;
foreach($securityChecks as $check){
	switch($check['status']){
		case 'safe': $safeCount++; break;
		case 'warning': $warningCount++; break;
		case 'danger': $dangerCount++; break;
		case 'info': $infoCount++; break;
	}
}

// 分组排序
$categories = [];
foreach($securityChecks as $key => $check){
	$cat = $check['category'] ?? '其他';
	if(!isset($categories[$cat])) $categories[$cat] = [];
	$categories[$cat][$key] = $check;
}

// 获取最近安全日志
$recentLogs = $DB->getAll("SELECT * FROM pre_log WHERE type IN (1,2) ORDER BY id DESC LIMIT 15");

// 获取系统运行时间
$serverLoad = '';
$loadAvg = [0, 0, 0];
if(function_exists('sys_getloadavg')){
	$load = sys_getloadavg();
	$serverLoad = "CPU负载: {$load[0]}, {$load[1]}, {$load[2]}";
	$loadAvg = $load;
}
$serverInfo = php_uname('s').' '.php_uname('r');

// ========== 跨平台真实系统负载采集 ==========
$osFamily = PHP_OS_FAMILY;

// 安全shell_exec封装
function _se($c){ return function_exists('shell_exec') ? @shell_exec($c) : null; }

// CPU真实使用率（基于/proc/stat）
$cpuPercent = 0; $cpuCores = 1; $cpuLoad = '0.00';
if($osFamily === 'Linux'){
	// 核心数
	$cpuInfo = @file_get_contents('/proc/cpuinfo');
	$cpuCores = $cpuInfo ? max(1, substr_count($cpuInfo, 'processor')) : 1;
	// CPU使用率（读取/proc/stat计算空闲比例）
	$stat = @file_get_contents('/proc/stat');
	if($stat && preg_match('/^cpu\s+(\d+)\s+(\d+)\s+(\d+)\s+(\d+)/m', $stat, $m)){
		$user = intval($m[1]); $nice = intval($m[2]); $sys = intval($m[3]); $idle = intval($m[4]);
		$total = $user + $nice + $sys + $idle;
		$cpuPercent = $total > 0 ? round(100 - ($idle / $total * 100), 1) : 0;
	}
	// 负载均值
	$la = function_exists('sys_getloadavg') ? sys_getloadavg() : [0,0,0];
	$cpuLoad = round($la[0], 2);
}elseif($osFamily === 'Windows'){
	$cpuCores = intval(getenv('NUMBER_OF_PROCESSORS')) ?: 1;
	$la = function_exists('sys_getloadavg') ? sys_getloadavg() : [0,0,0];
	$cpuPercent = $la[0] > 0 ? round(min(100, $la[0]/$cpuCores*100), 1) : 0;
	$cpuLoad = round($la[0], 2);
}elseif($osFamily === 'Darwin'){
	$cpuCores = intval(_se('sysctl -n hw.ncpu 2>/dev/null')) ?: 1;
	$la = function_exists('sys_getloadavg') ? sys_getloadavg() : [0,0,0];
	$cpuPercent = $la[0] > 0 ? round(min(100, $la[0]/$cpuCores*100), 1) : 0;
	$cpuLoad = round($la[0], 2);
}
$cpuPercent = max(0, min(100, $cpuPercent));

// 内存真实使用率
$memTotal = 0; $memFree = 0; $memUsed = 0; $memPercent = 0;
if($osFamily === 'Linux'){
	$mi = @file_get_contents('/proc/meminfo');
	if($mi){
		preg_match('/MemTotal:\s+(\d+)/', $mi, $m); $memTotal = intval($m[1] ?? 0) * 1024;
		// 优先用MemAvailable（内核3.14+），否则手动计算可用内存
		if(preg_match('/MemAvailable:\s+(\d+)/', $mi, $m)){
			$memFree = intval($m[1]) * 1024;
		}else{
			preg_match('/MemFree:\s+(\d+)/', $mi, $m); $free = intval($m[1] ?? 0);
			preg_match('/Cached:\s+(\d+)/', $mi, $m); $cached = intval($m[1] ?? 0);
			preg_match('/Buffers:\s+(\d+)/', $mi, $m); $buffers = intval($m[1] ?? 0);
			preg_match('/SReclaimable:\s+(\d+)/', $mi, $m); $srec = intval($m[1] ?? 0);
			$memFree = ($free + $cached + $buffers + $srec) * 1024;
		}
	}
}elseif($osFamily === 'Windows'){
	$wmi = _se('wmic OS get TotalVisibleMemorySize,FreePhysicalMemory /VALUE 2>nul');
	if($wmi){
		preg_match('/TotalVisibleMemorySize=(\d+)/', $wmi, $m); $memTotal = intval($m[1] ?? 0) * 1024;
		preg_match('/FreePhysicalMemory=(\d+)/', $wmi, $m); $memFree = intval($m[1] ?? 0) * 1024;
	}
}elseif($osFamily === 'Darwin'){
	$memTotal = intval(_se('sysctl -n hw.memsize 2>/dev/null')) ?: 0;
	$vs = _se('vm_stat 2>/dev/null');
	if($vs && $memTotal > 0){
		preg_match('/Pages free:\s+(\d+)/', $vs, $m); $fp = intval($m[1] ?? 0);
		$ps = intval(_se('sysctl -n hw.pagesize 2>/dev/null')) ?: 4096;
		$memFree = $fp * $ps;
	}
}
if($memTotal > 0){ $memUsed = $memTotal - $memFree; $memPercent = round($memUsed / $memTotal * 100, 1); }
$memTotalMB = $memTotal > 0 ? round($memTotal / 1048576) : 0;
$memUsedMB = $memUsed > 0 ? round($memUsed / 1048576) : 0;

// 磁盘真实使用率
$diskTotal = @disk_total_space(ROOT) ?: 0;
$diskFree = @disk_free_space(ROOT) ?: 0;
$diskPercent = 0; $diskTotalGB = 0; $diskUsedGB = 0; $diskFreeGB = 0;
if($diskTotal > 0){
	$diskUsed = $diskTotal - $diskFree;
	$diskPercent = round($diskUsed / $diskTotal * 100, 1);
	$diskTotalGB = round($diskTotal / 1073741824, 1);
	$diskUsedGB = round($diskUsed / 1073741824, 1);
	$diskFreeGB = round($diskFree / 1073741824, 1);
}

// 系统运行时间
$uptime = '未知';
if($osFamily === 'Linux'){
	$uptimeRaw = @file_get_contents('/proc/uptime');
	if($uptimeRaw){
		$uptimeSec = intval(explode(' ', $uptimeRaw)[0]);
		$days = floor($uptimeSec / 86400); $hours = floor(($uptimeSec % 86400) / 3600); $mins = floor(($uptimeSec % 3600) / 60);
		$uptime = "{$days}天{$hours}时{$mins}分";
	}
}elseif($osFamily === 'Windows'){
	$boot = _se('wmic os get lastbootuptime /VALUE 2>nul');
	if($boot && preg_match('/(\d{14})/', $boot, $m)){
		$bootTime = strtotime(substr($m[1],0,4).'-'.substr($m[1],4,2).'-'.substr($m[1],6,2).' '.substr($m[1],8,2).':'.substr($m[1],10,2).':'.substr($m[1],12,2));
		if($bootTime){ $diff = time() - $bootTime; $uptime = floor($diff/86400).'天'.floor(($diff%86400)/3600).'时'.floor(($diff%3600)/60).'分'; }
	}
}elseif($osFamily === 'Darwin'){
	$boot = _se('sysctl -n kern.boottime 2>/dev/null');
	if($boot && preg_match('/sec = (\d+)/', $boot, $m)){ $diff = time() - intval($m[1]); $uptime = floor($diff/86400).'天'.floor(($diff%86400)/3600).'时'.floor(($diff%3600)/60).'分'; }
}
$phpVer = PHP_VERSION;
$mysqlVer = $DB->getColumn("SELECT VERSION()") ?: '未知';
?>
<style>
.sg-wrap{padding:32px 28px;max-width:1440px;margin:0 auto;}
.sg-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:12px;}
.sg-head-left{display:flex;align-items:center;gap:14px;}
.sg-head-icon{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#2563eb,#7c3aed);display:flex;align-items:center;justify-content:center;color:#fff;font-size:22px;box-shadow:0 4px 12px rgba(37,99,235,.3);flex-shrink:0;}
.sg-head-title{font-size:22px;font-weight:700;color:var(--text-primary);line-height:1.2;}
.sg-head-sub{font-size:13px;color:var(--text-secondary);margin-top:2px;}
.sg-head-actions{display:flex;gap:12px;align-items:center;flex-wrap:wrap;}
.sg-time{font-size:12px;color:var(--text-secondary);display:flex;align-items:center;gap:6px;}
.sg-time i{color:var(--primary-color);}
.sg-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 18px;border-radius:8px;font-size:13px;font-weight:500;cursor:pointer;border:none;transition:all .25s;text-decoration:none;}
.sg-btn-primary{background:linear-gradient(135deg,var(--primary-color),#60a5fa);color:#fff;box-shadow:0 2px 8px rgba(37,99,235,.25);}
.sg-btn-primary:hover{transform:translateY(-1px);box-shadow:0 4px 14px rgba(37,99,235,.35);}
.sg-banner{background:var(--bg-white);border-radius:12px;padding:18px 24px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;box-shadow:var(--shadow-sm);border:1px solid var(--border-light);}
.sg-banner-item{display:flex;align-items:center;gap:10px;font-size:13px;color:var(--text-secondary);}
.sg-banner-item i{color:var(--primary-color);width:16px;text-align:center;}
.sg-banner-item strong{color:var(--text-primary);font-weight:600;}
.sg-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px;}
.sg-stat{background:var(--bg-white);border-radius:12px;padding:20px;text-align:center;box-shadow:var(--shadow-sm);border:1px solid var(--border-light);position:relative;overflow:hidden;}
.sg-stat::after{content:'';position:absolute;top:0;left:0;right:0;height:3px;}
.sg-stat.safe::after{background:#10b981;}
.sg-stat.warning::after{background:#f59e0b;}
.sg-stat.danger::after{background:#ef4444;}
.sg-stat.info::after{background:#94a3b8;}
.sg-stat-num{font-size:36px;font-weight:800;line-height:1;}
.sg-stat-num.safe{color:#10b981;}
.sg-stat-num.warning{color:#f59e0b;}
.sg-stat-num.danger{color:#ef4444;}
.sg-stat-num.info{color:#94a3b8;}
.sg-stat-label{font-size:13px;color:var(--text-secondary);margin-top:8px;font-weight:500;}
.sg-tabs{display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap;}
.sg-tab{padding:8px 20px;border-radius:20px;font-size:13px;font-weight:500;cursor:pointer;border:1px solid var(--border-light);background:var(--bg-white);color:var(--text-secondary);transition:all .2s;box-shadow:var(--shadow-sm);}
.sg-tab:hover{border-color:var(--primary-color);color:var(--primary-color);}
.sg-tab.active{background:var(--primary-color);color:#fff;border-color:var(--primary-color);box-shadow:0 2px 8px rgba(37,99,235,.3);}
.sg-tab-badge{display:inline-flex;width:18px;height:18px;border-radius:50%;align-items:center;justify-content:center;font-size:9px;font-weight:700;color:#fff;margin-left:4px;vertical-align:middle;}
.sg-tab-badge.danger{background:#ef4444;}
.sg-tab-badge.warning{background:#f59e0b;}
.sg-actions{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:32px;}
.sg-act{display:flex;align-items:center;gap:12px;padding:16px;background:var(--bg-white);border-radius:12px;border:1px solid var(--border-light);box-shadow:var(--shadow-sm);text-decoration:none;color:var(--text-primary);transition:all .25s;}
.sg-act:hover{box-shadow:var(--shadow);border-color:var(--primary-color);transform:translateY(-2px);}
.sg-act-icon{width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,var(--primary-color),#60a5fa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;flex-shrink:0;}
.sg-act-title{font-size:14px;font-weight:600;}
.sg-act-desc{font-size:12px;color:var(--text-secondary);margin-top:2px;}
.sg-section{display:none;margin-bottom:32px;}
.sg-section.active{display:block;}
.sg-section-head{display:flex;align-items:center;gap:10px;margin-bottom:18px;}
.sg-section-head i{width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,var(--primary-color),#60a5fa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;}
.sg-section-title{font-size:17px;font-weight:700;color:var(--text-primary);}
.sg-section-count{font-size:13px;color:var(--text-secondary);background:var(--bg-gray);padding:2px 10px;border-radius:10px;}
.sg-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px;}
.sg-card{background:var(--bg-white);border-radius:12px;padding:20px;box-shadow:var(--shadow-sm);border:1px solid var(--border-light);transition:all .25s;}
.sg-card:hover{box-shadow:var(--shadow);transform:translateY(-2px);}
.sg-card-top{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:12px;}
.sg-card-info{flex:1;min-width:0;}
.sg-card-tag{font-size:11px;font-weight:600;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px;}
.sg-card-name{font-size:15px;font-weight:600;color:var(--text-primary);}
.sg-card-badge{flex-shrink:0;padding:4px 14px;border-radius:20px;font-size:12px;font-weight:600;}
.sg-card-badge.safe{background:#ecfdf5;color:#10b981;}
.sg-card-badge.warning{background:#fffbeb;color:#f59e0b;}
.sg-card-badge.danger{background:#fef2f2;color:#ef4444;}
.sg-card-badge.info{background:#f8fafc;color:#94a3b8;}
.sg-card-msg{font-size:13px;color:var(--text-regular);line-height:1.6;word-break:break-all;}
.sg-card-detail{font-size:12px;color:var(--text-secondary);margin-top:8px;padding-top:8px;border-top:1px dashed var(--border-light);line-height:1.5;}
.sg-card-fix{margin-top:12px;}
.sg-card-fix a{display:inline-flex;align-items:center;gap:4px;padding:6px 14px;font-size:12px;font-weight:500;border-radius:6px;background:var(--primary-color);color:#fff;text-decoration:none;transition:all .2s;}
.sg-card-fix a:hover{background:#60a5fa;}
.sg-log{background:var(--bg-white);border-radius:12px;box-shadow:var(--shadow-sm);border:1px solid var(--border-light);overflow:hidden;}
.sg-log-head{padding:16px 20px;border-bottom:1px solid var(--border-light);display:flex;align-items:center;justify-content:space-between;}
.sg-log-title{font-size:15px;font-weight:600;color:var(--text-primary);display:flex;align-items:center;gap:8px;}
.sg-log-title i{color:var(--primary-color);}
.sg-log-more{font-size:12px;color:var(--text-secondary);text-decoration:none;display:flex;align-items:center;gap:4px;}
.sg-log-more:hover{color:var(--primary-color);}
.sg-table{width:100%;border-collapse:collapse;}
.sg-table th{padding:12px 16px;text-align:left;font-size:12px;font-weight:600;color:var(--text-secondary);background:var(--bg-gray);border-bottom:1px solid var(--border-light);}
.sg-table td{padding:11px 16px;font-size:13px;color:var(--text-regular);border-bottom:1px solid var(--border-light);}
.sg-table tr:hover td{background:#f8fafc;}
.sg-badge{padding:2px 10px;border-radius:4px;font-size:12px;font-weight:500;}
.sg-badge.login{background:#ecfdf5;color:#10b981;}
.sg-badge.fail{background:#fef2f2;color:#ef4444;}
.sg-code{font-family:ui-monospace,monospace;font-size:12px;background:var(--bg-gray);padding:2px 6px;border-radius:4px;color:var(--text-regular);}

/* Load Charts */
.sg-load-section{margin-bottom:28px;}
.sg-load-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;}
.sg-load-card{background:var(--bg-white);border-radius:12px;padding:16px;box-shadow:var(--shadow-sm);border:1px solid var(--border-light);}
.sg-load-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;}
.sg-load-title{font-size:13px;font-weight:600;color:var(--text-primary);display:flex;align-items:center;gap:6px;}
.sg-load-title i{font-size:14px;}
.sg-gauge-chart{width:100%;height:130px;margin-top:-4px;}
/* 运行时卡片 */
.sg-uptime-wrap{text-align:center;padding:18px 0 6px;}
.sg-uptime-icon{width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,#8b5cf6,#a78bfa);display:flex;align-items:center;justify-content:center;margin:0 auto 10px;color:#fff;font-size:22px;box-shadow:0 4px 12px rgba(139,92,246,.3);}
.sg-uptime-val{font-size:20px;font-weight:700;color:#8b5cf6;line-height:1.3;}
.sg-uptime-label{font-size:12px;color:var(--text-secondary);margin-top:4px;}

@media(max-width:1024px){.sg-load-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:480px){.sg-load-grid{grid-template-columns:1fr;}}
@media(max-width:1024px){.sg-stats{grid-template-columns:repeat(2,1fr);}.sg-actions{grid-template-columns:repeat(2,1fr);}}
@media(max-width:768px){.sg-wrap{padding:20px 16px;}.sg-grid{grid-template-columns:1fr;}.sg-stats{grid-template-columns:repeat(2,1fr);gap:10px;}.sg-head{flex-direction:column;align-items:flex-start;}}
@media(max-width:480px){.sg-stats{grid-template-columns:1fr;}.sg-actions{grid-template-columns:1fr;}}
</style>

<div class="sg-wrap">
  <div class="sg-head">
    <div class="sg-head-left">
      <div class="sg-head-icon"><i class="fa fa-shield"></i></div>
      <div>
        <div class="sg-head-title">系统安全卫士</div>
        <div class="sg-head-sub">全面检测系统安全状态，及时发现异常</div>
      </div>
    </div>
    <div class="sg-head-actions">
      <span class="sg-time"><i class="fa fa-clock-o"></i> 最后检测: <?php echo date('H:i:s')?></span>
      <button class="sg-btn sg-btn-primary" onclick="location.reload()"><i class="fa fa-refresh"></i> 重新检测</button>
    </div>
  </div>

  <div class="sg-banner">
    <span class="sg-banner-item"><i class="fa fa-server"></i> <strong><?php echo $serverInfo?></strong></span>
    <span class="sg-banner-item"><i class="fa fa-tachometer"></i> <?php echo $serverLoad ?: 'CPU负载信息不可用'?></span>
    <span class="sg-banner-item"><i class="fa fa-list"></i> 共 <strong><?php echo count($securityChecks)?></strong> 项检测</span>
  </div>

  <div class="sg-stats">
    <div class="sg-stat safe"><div class="sg-stat-num safe"><?php echo $safeCount?></div><div class="sg-stat-label">安全项</div></div>
    <div class="sg-stat warning"><div class="sg-stat-num warning"><?php echo $warningCount?></div><div class="sg-stat-label">警告项</div></div>
    <div class="sg-stat danger"><div class="sg-stat-num danger"><?php echo $dangerCount?></div><div class="sg-stat-label">危险项</div></div>
    <div class="sg-stat info"><div class="sg-stat-num info"><?php echo $infoCount?></div><div class="sg-stat-label">信息项</div></div>
  </div>

  <!-- 系统负载监控 - ECharts半圆仪表盘 -->
  <div class="sg-load-section">
    <div class="sg-load-grid">
      <div class="sg-load-card">
        <div class="sg-load-header">
          <div class="sg-load-title"><i class="fa fa-microchip" style="color:#3b82f6"></i> CPU 使用率</div>
          <span style="font-size:12px;color:var(--text-secondary);">核心: <?php echo $cpuCores?> | 负载: <?php echo $cpuLoad?></span>
        </div>
        <div id="gaugeCpu" class="sg-gauge-chart" data-val="<?php echo $cpuPercent?>"></div>
      </div>
      <div class="sg-load-card">
        <div class="sg-load-header">
          <div class="sg-load-title"><i class="fa fa-tasks" style="color:#10b981"></i> 内存使用率</div>
          <span style="font-size:12px;color:var(--text-secondary);"><?php echo $memUsedMB?> / <?php echo $memTotalMB?> MB</span>
        </div>
        <div id="gaugeMem" class="sg-gauge-chart" data-val="<?php echo $memPercent?>"></div>
      </div>
      <div class="sg-load-card">
        <div class="sg-load-header">
          <div class="sg-load-title"><i class="fa fa-database" style="color:#f59e0b"></i> 磁盘使用率</div>
          <span style="font-size:12px;color:var(--text-secondary);"><?php echo $diskUsedGB?> / <?php echo $diskTotalGB?> GB</span>
        </div>
        <div id="gaugeDisk" class="sg-gauge-chart" data-val="<?php echo $diskPercent?>"></div>
      </div>
      <div class="sg-load-card">
        <div class="sg-load-header">
          <div class="sg-load-title"><i class="fa fa-clock-o" style="color:#8b5cf6"></i> 系统运行时长</div>
          <span style="font-size:12px;color:var(--text-secondary);">PHP <?php echo $phpVer?> | MySQL <?php echo $mysqlVer?></span>
        </div>
        <div class="sg-uptime-wrap">
          <div class="sg-uptime-icon"><i class="fa fa-rocket"></i></div>
          <div class="sg-uptime-val"><?php echo $uptime?></div>
          <div class="sg-uptime-label">已连续运行</div>
        </div>
      </div>
    </div>
  </div>

  <div class="sg-tabs">
    <?php foreach($categories as $catName => $items): $catD=0;$catW=0;foreach($items as $it){if($it['status']==='danger')$catD++;elseif($it['status']==='warning')$catW++;}?>
    <button class="sg-tab" data-tab="<?php echo htmlspecialchars($catName)?>">
      <?php echo $catName?> <span style="font-weight:400;color:var(--text-secondary);"><?php echo count($items)?></span>
      <?php if($catD>0):?><span class="sg-tab-badge danger"><?php echo $catD?></span><?php endif;?>
      <?php if($catW>0):?><span class="sg-tab-badge warning"><?php echo $catW?></span><?php endif;?>
    </button>
    <?php endforeach;?>
    <button class="sg-tab active" data-tab="all">全部 <span style="font-weight:400;color:var(--text-secondary);"><?php echo count($securityChecks)?></span></button>
  </div>

  <div class="sg-actions">
    <a href="./set_blacklist.php" class="sg-act"><div class="sg-act-icon"><i class="fa fa-ban"></i></div><div><div class="sg-act-title">黑名单管理</div><div class="sg-act-desc">管理IP/支付账号黑名单</div></div></a>
    <a href="./set_cache.php" class="sg-act"><div class="sg-act-icon"><i class="fa fa-database"></i></div><div><div class="sg-act-title">缓存配置</div><div class="sg-act-desc">Redis/数据库缓存管理</div></div></a>
    <a href="./log.php" class="sg-act"><div class="sg-act-icon"><i class="fa fa-history"></i></div><div><div class="sg-act-title">系统日志</div><div class="sg-act-desc">查看登录和操作日志</div></div></a>
    <a href="./risk.php" class="sg-act"><div class="sg-act-icon"><i class="fa fa-exclamation-triangle"></i></div><div><div class="sg-act-title">风险记录</div><div class="sg-act-desc">查看风险操作记录</div></div></a>
    <a href="./clean.php" class="sg-act"><div class="sg-act-icon"><i class="fa fa-trash-o"></i></div><div><div class="sg-act-title">数据清理</div><div class="sg-act-desc">清理过期数据和日志</div></div></a>
    <a href="./uset.php" class="sg-act"><div class="sg-act-icon"><i class="fa fa-users"></i></div><div><div class="sg-act-title">用户管理</div><div class="sg-act-desc">管理商户账户状态</div></div></a>
    <a href="./complain.php" class="sg-act"><div class="sg-act-icon"><i class="fa fa-commenting"></i></div><div><div class="sg-act-title">投诉管理</div><div class="sg-act-desc">处理商户/用户投诉</div></div></a>
    <a href="./set_site.php" class="sg-act"><div class="sg-act-icon"><i class="fa fa-cog"></i></div><div><div class="sg-act-title">系统配置</div><div class="sg-act-desc">修改系统安全配置</div></div></a>
  </div>

  <?php $isFirst=true;foreach($categories as $catName => &$items): ?>
  <div class="sg-section <?php echo $isFirst?'active':''?>" data-section="<?php echo htmlspecialchars($catName)?>">
    <div class="sg-section-head">
      <i class="fa fa-folder-open"></i>
      <span class="sg-section-title"><?php echo $catName?></span>
      <span class="sg-section-count"><?php echo count($items)?> 项</span>
    </div>
    <div class="sg-grid">
      <?php foreach($items as $key => $check): ?>
      <div class="sg-card">
        <div class="sg-card-top">
          <div class="sg-card-info">
            <div class="sg-card-tag"><?php echo $check['category']?></div>
            <div class="sg-card-name"><?php echo $check['name']?></div>
          </div>
          <span class="sg-card-badge <?php echo $check['status']?>">
            <?php switch($check['status']){case'safe':echo'安全';break;case'warning':echo'警告';break;case'danger':echo'危险';break;case'info':echo'信息';break;}?>
          </span>
        </div>
        <div class="sg-card-msg"><?php echo $check['message']?></div>
        <?php if(!empty($check['detail'])): ?>
        <div class="sg-card-detail"><?php echo $check['detail']?></div>
        <?php endif; ?>
        <?php if(!empty($check['fix']) && !empty($check['fix_url'])): ?>
        <div class="sg-card-fix"><a href="<?php echo $check['fix_url']?>"><i class="fa fa-wrench"></i> <?php echo $check['fix']?></a></div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php $isFirst=false;endforeach;unset($items); ?>

  <div class="sg-log">
    <div class="sg-log-head">
      <div class="sg-log-title"><i class="fa fa-list-alt"></i> 最近安全日志</div>
      <a href="./log.php" class="sg-log-more">查看全部 <i class="fa fa-angle-right"></i></a>
    </div>
    <div style="overflow-x:auto;">
    <table class="sg-table">
      <thead><tr><th>时间</th><th>类型</th><th>用户</th><th>IP地址</th><th>操作内容</th></tr></thead>
      <tbody>
        <?php if($recentLogs):foreach($recentLogs as $log):?>
        <tr>
          <td><?php echo date('m-d H:i',strtotime($log['date'].' '.$log['time']))?></td>
          <td><span class="sg-badge <?php echo $log['type']==1?'login':'fail'?>"><?php echo $log['type']==1?'登录':'失败'?></span></td>
          <td><?php echo htmlspecialchars($log['user'])?></td>
          <td><span class="sg-code"><?php echo $log['ip']?></span></td>
          <td><?php echo htmlspecialchars($log['content'])?></td>
        </tr>
        <?php endforeach;else:?>
        <tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-secondary);">暂无日志记录</td></tr>
        <?php endif;?>
      </tbody>
    </table>
    </div>
  </div>
</div>

<script src="../assets/js/echarts.min.js"></script>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
// 初始化ECharts半圆仪表盘
function initGauge(domId, val, color, name){
  var dom = document.getElementById(domId);
  if(!dom) return null;
  var chart = echarts.init(dom);
  var option = {
    series: [{
      type: 'gauge',
      center: ['50%', '75%'],
      radius: '95%',
      startAngle: 180, endAngle: 0,
      min: 0, max: 100,
      splitNumber: 5,
      progress: { show: true, width: 10, roundCap: true, itemStyle: { color: color } },
      axisLine: { lineStyle: { width: 10, color: [[1, '#e8edf3']] } },
      axisTick: { show: false },
      splitLine: { show: false },
      axisLabel: { show: false },
      pointer: { show: false },
      anchor: { show: false },
      detail: {
        offsetCenter: [0, '55%'],
        valueAnimation: true,
        formatter: '{value}%',
        fontSize: 20,
        fontWeight: 700,
        color: '#1e293b'
      },
      title: {
        offsetCenter: [0, '75%'],
        fontSize: 11,
        color: '#64748b'
      },
      data: [{ value: val, name: name }]
    }]
  };
  chart.setOption(option);
  return chart;
}

var chartCpu, chartMem, chartDisk;

$(function(){
  // 初始化仪表盘
  chartCpu = initGauge('gaugeCpu', <?php echo $cpuPercent?>, '#3b82f6', 'CPU');
  chartMem = initGauge('gaugeMem', <?php echo $memPercent?>, '#10b981', '内存');
  chartDisk = initGauge('gaugeDisk', <?php echo $diskPercent?>, '#f59e0b', '磁盘');

  // Tab切换
  $('.sg-tab').on('click',function(){
    var t=$(this).data('tab');
    $('.sg-tab').removeClass('active');
    $(this).addClass('active');
    if(t==='all'){ $('.sg-section').addClass('active'); }
    else{ $('.sg-section').removeClass('active'); $('.sg-section[data-section="'+t+'"]').addClass('active'); }
    // 切换后重新调整图表大小
    setTimeout(function(){ window.dispatchEvent(new Event('resize')); }, 100);
  });

  // 系统负载实时更新（每10秒刷新）
  function refreshLoad(){
    $.ajax({
      url: './ajax.php?act=get_system_load',
      dataType: 'json',
      success: function(d){
        if(d && d.code === 0){
          if(chartCpu) chartCpu.setOption({ series: [{ data: [{ value: d.cpu_percent }] }] });
          if(chartMem) chartMem.setOption({ series: [{ data: [{ value: d.mem_percent }] }] });
          if(chartDisk) chartDisk.setOption({ series: [{ data: [{ value: d.disk_percent }] }] });
        }
      }
    });
  }
  setInterval(refreshLoad, 10000);
});
</script>
</body>
</html>
