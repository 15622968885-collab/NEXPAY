<?php
/**
 * 数据库备份管理 - SaaS风格
 */
include("../includes/common.php");
$title='数据库备份';

// AJAX处理 - 必须在head.php之前，避免HTML内容污染JSON输出
$my = isset($_GET['my']) ? $_GET['my'] : null;
$backupDir = ROOT . 'backup/';
if(!is_dir($backupDir)) @mkdir($backupDir, 0755, true);

// ========== PHP原生数据库导出 ==========
function exportDatabase($dbconfig){
	global $DB;
	$sql = "-- 数据库备份\n-- 时间: " . date('Y-m-d H:i:s') . "\n-- 数据库: {$dbconfig['dbname']}\n\nSET NAMES utf8mb4;\n\n";

	// 获取所有表
	$tables = $DB->getAll("SHOW TABLES");
	$dbName = $dbconfig['dbname'];
	$qz = $dbconfig['dbqz'];

	foreach($tables as $row){
		$table = current($row);
		if(strpos($table, $qz) !== 0) continue;

		$create = $DB->getRow("SHOW CREATE TABLE `{$table}`");
		if($create){
			$sql .= "-- 表结构: {$table}\n";
			$sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
			$sql .= $create['Create Table'] . ";\n\n";
		}

		$sql .= "-- 表数据: {$table}\n";
		$offset = 0;
		$limit = 500;
		while(true){
			$rows = $DB->getAll("SELECT * FROM `{$table}` LIMIT {$offset}, {$limit}");
			if(!$rows) break;
			foreach($rows as $data){
				$fields = array_map(function($v){ return "`{$v}`"; }, array_keys($data));
				$values = array_map(function($v){
					if($v === null) return 'NULL';
					return "'" . str_replace(["'", "\\"], ["''", "\\\\"], $v) . "'";
				}, array_values($data));
				$sql .= "INSERT INTO `{$table}` (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $values) . ");\n";
			}
			$offset += $limit;
		}
		$sql .= "\n";
	}
	return $sql;
}

if($my == 'create'){
	@ob_clean();
	@header('Content-Type: application/json; charset=UTF-8');
	$filename = 'backup_' . date('Ymd_His') . '_' . substr(md5(uniqid()), 0, 6) . '.sql';
	$filepath = $backupDir . $filename;
	try{
		$sqlContent = exportDatabase($dbconfig);
		if(strlen($sqlContent) > 1024 * 1024){
			$gzipped = gzencode($sqlContent, 6);
			$filename = $filename . '.gz';
			$filepath = $backupDir . $filename;
			file_put_contents($filepath, $gzipped);
		}else{
			file_put_contents($filepath, $sqlContent);
		}
		$size = filesize($filepath);
		exit(json_encode(['code' => 0, 'msg' => '备份成功', 'filename' => $filename, 'size' => $size]));
	}catch(Exception $e){
		exit(json_encode(['code' => -1, 'msg' => '备份失败: ' . $e->getMessage()]));
	}
}

if($my == 'delete'){
	@header('Content-Type: application/json; charset=UTF-8');
	$file = basename($_GET['file'] ?? '');
	if($file && preg_match('/^backup_\d{8}_\d{6}_[a-f0-9]{6}\.sql(\.gz)?$/', $file)){
		$path = $backupDir . $file;
		if(file_exists($path) && unlink($path)){
			exit(json_encode(['code' => 0, 'msg' => '删除成功']));
		}
	}
	exit(json_encode(['code' => -1, 'msg' => '删除失败']));
}

if($my == 'restore'){
	@header('Content-Type: application/json; charset=UTF-8');
	$file = basename($_GET['file'] ?? '');
	if(!$file || !preg_match('/^backup_\d{8}_\d{6}_[a-f0-9]{6}\.sql(\.gz)?$/', $file)){
		exit(json_encode(['code' => -1, 'msg' => '文件名格式错误']));
	}
	$path = $backupDir . $file;
	if(!file_exists($path)) exit(json_encode(['code' => -1, 'msg' => '备份文件不存在']));
	try{
		if(pathinfo($file, PATHINFO_EXTENSION) === 'gz'){
			$content = gzdecode(file_get_contents($path));
		}else{
			$content = file_get_contents($path);
		}
		if($content === false) throw new Exception('无法读取备份文件');
		$statements = explode(";\n", $content);
		$count = 0;
		$DB->beginTransaction();
		foreach($statements as $stmt){
			$stmt = trim($stmt);
			if(empty($stmt) || strpos($stmt, '--') === 0) continue;
			$DB->exec($stmt);
			$count++;
		}
		$DB->commit();
		exit(json_encode(['code' => 0, 'msg' => "恢复成功，共执行 {$count} 条SQL语句"]));
	}catch(Exception $e){
		$DB->rollBack();
		exit(json_encode(['code' => -1, 'msg' => '恢复失败: ' . $e->getMessage()]));
	}
}

if($my == 'download'){
	$file = basename($_GET['file'] ?? '');
	if(!$file || !preg_match('/^backup_\d{8}_\d{6}_[a-f0-9]{6}\.sql(\.gz)?$/', $file)) exit('文件不存在');
	$path = $backupDir . $file;
	if(!file_exists($path)) exit('文件不存在');
	header('Content-Description: File Transfer');
	header('Content-Type: application/octet-stream');
	header('Content-Disposition: attachment; filename="' . $file . '"');
	header('Content-Length: ' . filesize($path));
	readfile($path);
	exit;
}

include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

// 获取备份列表
$backupFiles = [];
if(is_dir($backupDir)){
	$files = scandir($backupDir);
	foreach($files as $f){
		if($f === '.' || $f === '..') continue;
		$path = $backupDir . $f;
		if(is_file($path) && preg_match('/^backup_\d{8}_\d{6}_[a-f0-9]{6}\.sql(\.gz)?$/', $f)){
			$backupFiles[] = [
				'name' => $f,
				'size' => filesize($path),
				'time' => filemtime($path),
				'is_gz' => pathinfo($f, PATHINFO_EXTENSION) === 'gz',
			];
		}
	}
	// 按时间降序
	usort($backupFiles, function($a, $b){ return $b['time'] - $a['time']; });
}

// 数据库信息
$dbName = $dbconfig['dbname'];
$dbSize = $DB->getColumn("SELECT ROUND(SUM(data_length+index_length)/1024/1024,2) FROM information_schema.tables WHERE table_schema='{$dbName}'");
$tableCount = $DB->getColumn("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='{$dbName}'");
$backupCount = count($backupFiles);
?>
<style>
.db-wrap{padding:28px;max-width:1200px;margin:0 auto;}
.db-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:12px;}
.db-head-left{display:flex;align-items:center;gap:14px;}
.db-head-icon{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;color:#fff;font-size:22px;box-shadow:0 4px 12px rgba(16,185,129,.3);}
.db-head-title{font-size:22px;font-weight:700;color:var(--text-primary);line-height:1.2;}
.db-head-sub{font-size:13px;color:var(--text-secondary);margin-top:2px;}
.db-info-bar{background:var(--bg-white);border-radius:12px;padding:16px 20px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;box-shadow:var(--shadow-sm);border:1px solid var(--border-light);font-size:13px;color:var(--text-secondary);}
.db-info-bar i{color:var(--primary-color);width:16px;text-align:center;margin-right:4px;}
.db-info-bar strong{color:var(--text-primary);font-weight:600;}
.db-card{background:var(--bg-white);border-radius:12px;box-shadow:var(--shadow-sm);border:1px solid var(--border-light);overflow:hidden;margin-bottom:24px;}
.db-card-head{padding:16px 20px;border-bottom:1px solid var(--border-light);display:flex;justify-content:space-between;align-items:center;}
.db-card-title{font-size:15px;font-weight:700;color:var(--text-primary);display:flex;align-items:center;gap:8px;}
.db-card-title i{color:var(--primary-color);}
.db-card-body{padding:20px;}
.db-btn{display:inline-flex;align-items:center;gap:6px;padding:10px 24px;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;border:none;transition:all .25s;text-decoration:none;}
.db-btn-primary{background:linear-gradient(135deg,#10b981,#34d399);color:#fff;box-shadow:0 2px 8px rgba(16,185,129,.25);}
.db-btn-primary:hover{transform:translateY(-1px);box-shadow:0 4px 14px rgba(16,185,129,.35);}
.db-btn-danger{background:#fef2f2;color:#ef4444;}
.db-btn-danger:hover{background:#fee2e2;}
.db-table{width:100%;border-collapse:collapse;}
.db-table th{padding:12px 16px;text-align:left;font-size:12px;font-weight:600;color:var(--text-secondary);background:var(--bg-gray);border-bottom:1px solid var(--border-light);}
.db-table td{padding:11px 16px;font-size:13px;color:var(--text-regular);border-bottom:1px solid var(--border-light);vertical-align:middle;}
.db-table tr:hover td{background:#f8fafc;}
.db-badge{padding:2px 10px;border-radius:4px;font-size:11px;font-weight:500;}
.db-badge.gz{background:#fef3c7;color:#d97706;}
.db-badge.sql{background:#dbeafe;color:#2563eb;}
.db-empty{text-align:center;padding:40px 20px;color:var(--text-secondary);}
.db-empty i{font-size:40px;opacity:.4;margin-bottom:10px;display:block;}
.db-actions{display:flex;gap:6px;}
.db-actions a,.db-actions button{padding:6px 12px;border-radius:6px;font-size:12px;text-decoration:none;border:none;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:4px;}
.db-act-download{background:#dbeafe;color:#2563eb;}
.db-act-download:hover{background:#bfdbfe;}
.db-act-restore{background:#d1fae5;color:#059669;}
.db-act-restore:hover{background:#a7f3d0;}
.db-act-delete{background:#fee2e2;color:#dc2626;}
.db-act-delete:hover{background:#fecaca;}
.db-loading{text-align:center;padding:20px;color:var(--text-secondary);}
.db-loading i{animation:spin 1s linear infinite;}
@keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
</style>

<div class="db-wrap">
	<div class="db-head">
		<div class="db-head-left">
			<div class="db-head-icon"><i class="fa fa-database"></i></div>
			<div>
				<div class="db-head-title">数据库备份</div>
				<div class="db-head-sub">创建、管理、恢复数据库备份</div>
			</div>
		</div>
		<button class="db-btn db-btn-primary" id="createBackupBtn"><i class="fa fa-plus-circle"></i> 立即备份</button>
	</div>

	<div class="db-info-bar">
		<span><i class="fa fa-database"></i> <strong><?php echo $dbName?></strong></span>
		<span><i class="fa fa-table"></i> <strong><?php echo $tableCount?></strong> 张表</span>
		<span><i class="fa fa-expand"></i> <strong><?php echo $dbSize ?: '未知'?></strong> MB</span>
		<span><i class="fa fa-file-archive-o"></i> <strong><?php echo $backupCount?></strong> 个备份</span>
	</div>

	<div class="db-card">
		<div class="db-card-head">
			<div class="db-card-title"><i class="fa fa-list-alt"></i> 备份文件列表</div>
			<span style="font-size:12px;color:var(--text-secondary);">备份目录: backup/</span>
		</div>
		<div class="db-card-body" style="padding:0;">
			<?php if(empty($backupFiles)): ?>
			<div class="db-empty">
				<i class="fa fa-inbox"></i>
				<p>暂无备份文件，点击上方"立即备份"创建</p>
			</div>
			<?php else: ?>
			<table class="db-table">
				<thead>
					<tr>
						<th>文件名</th>
						<th style="width:80px;">类型</th>
						<th style="width:100px;">大小</th>
						<th style="width:160px;">创建时间</th>
						<th style="width:180px;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($backupFiles as $bf): 
						$sizeFormatted = $bf['size'] > 1048576 ? round($bf['size']/1048576, 2).' MB' : round($bf['size']/1024, 1).' KB';
					?>
					<tr>
						<td><code style="font-size:12px;"><?php echo htmlspecialchars($bf['name'])?></code></td>
						<td><span class="db-badge <?php echo $bf['is_gz']?'gz':'sql'?>"><?php echo $bf['is_gz']?'GZip':'SQL'?></span></td>
						<td><?php echo $sizeFormatted?></td>
						<td><?php echo date('Y-m-d H:i:s', $bf['time'])?></td>
						<td>
							<div class="db-actions">
								<a href="?my=download&file=<?php echo urlencode($bf['name'])?>" class="db-act-download"><i class="fa fa-download"></i> 下载</a>
								<button class="db-act-restore" onclick="restoreBackup('<?php echo $bf['name']?>')"><i class="fa fa-undo"></i> 恢复</button>
								<button class="db-act-delete" onclick="deleteBackup('<?php echo $bf['name']?>')"><i class="fa fa-trash"></i> 删除</button>
							</div>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<?php endif; ?>
		</div>
	</div>
</div>

<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
$('#createBackupBtn').on('click', function(){
	var btn = $(this);
	btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> 备份中...');
	$.ajax({
		type: 'POST',
		url: '?my=create',
		dataType: 'json',
		success: function(d){
			if(d.code === 0){
				layer.msg(d.msg, {icon:1, time:1500}, function(){ location.reload(); });
			}else{
				layer.msg(d.msg, {icon:2});
				btn.prop('disabled', false).html('<i class="fa fa-plus-circle"></i> 立即备份');
			}
		},
		error: function(){
			layer.msg('网络错误', {icon:2});
			btn.prop('disabled', false).html('<i class="fa fa-plus-circle"></i> 立即备份');
		}
	});
});

function deleteBackup(file){
	layer.confirm('确定要删除此备份文件吗？', {icon:3, btn:['确定','取消']}, function(){
		$.ajax({
			type: 'POST',
			url: '?my=delete&file=' + encodeURIComponent(file),
			dataType: 'json',
			success: function(d){
				if(d.code === 0){ layer.msg(d.msg, {icon:1, time:1500}, function(){ location.reload(); }); }
				else{ layer.msg(d.msg, {icon:2}); }
			}
		});
	});
}

function restoreBackup(file){
	layer.confirm('<div style="color:#ef4444;font-weight:600;margin-bottom:8px;">⚠ 危险操作</div>恢复备份将覆盖当前数据库数据，建议先创建当前备份！<br>确定要恢复此备份吗？', {
		icon:0, btn:['确认恢复','取消'], area:['400px','auto']
	}, function(){
		var ii = layer.load(2);
		$.ajax({
			type: 'POST',
			url: '?my=restore&file=' + encodeURIComponent(file),
			dataType: 'json',
			success: function(d){
				layer.close(ii);
				if(d.code === 0){ layer.msg(d.msg, {icon:1, time:3000}, function(){ location.reload(); }); }
				else{ layer.msg(d.msg, {icon:2}); }
			},
			error: function(){
				layer.close(ii);
				layer.msg('网络错误', {icon:2});
			}
		});
	});
}
</script>
</body>
</html>