<?php
/**
 * 公告设置 - SaaS风格
**/
include("../includes/common.php");
$title='公告设置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$my=isset($_GET['my'])?$_GET['my']:null;

// 处理AJAX请求
if($my=='add'){
	$content = trim($_POST['content'] ?? '');
	$sort = intval($_POST['sort'] ?? 50);
	$color = trim($_POST['color'] ?? '');

	if(empty($content)){
		exit(json_encode(['code'=>-1, 'msg'=>'公告内容不能为空']));
	}

	$sds=$DB->exec("INSERT INTO `pre_anounce` (`content`, `color`, `sort`, `addtime`, `status`) VALUES (?, ?, ?, NOW(), 1)", [$content, $color, $sort]);
	if($sds){
		exit(json_encode(['code'=>0, 'msg'=>'添加成功']));
	}else{
		exit(json_encode(['code'=>-1, 'msg'=>'添加失败：'.$DB->error()]));
	}
}

if($my=='edit'){
	$id = intval($_POST['id'] ?? 0);
	$content = trim($_POST['content'] ?? '');
	$sort = intval($_POST['sort'] ?? 50);
	$color = trim($_POST['color'] ?? '');

	if(empty($content)){
		exit(json_encode(['code'=>-1, 'msg'=>'公告内容不能为空']));
	}

	$sds=$DB->exec("UPDATE `pre_anounce` SET `content`=?, `color`=?, `sort`=? WHERE `id`=?", [$content, $color, $sort, $id]);
	if($sds !== false){
		exit(json_encode(['code'=>0, 'msg'=>'修改成功']));
	}else{
		exit(json_encode(['code'=>-1, 'msg'=>'修改失败：'.$DB->error()]));
	}
}

if($my=='delete'){
	$id = intval($_GET['id'] ?? 0);
	$sds=$DB->exec("DELETE FROM `pre_anounce` WHERE `id`=?", [$id]);
	if($sds){
		exit(json_encode(['code'=>0, 'msg'=>'删除成功']));
	}else{
		exit(json_encode(['code'=>-1, 'msg'=>'删除失败']));
	}
}

if($my=='toggle'){
	$id = intval($_GET['id'] ?? 0);
	$status = intval($_GET['status'] ?? 1);
	$sds=$DB->exec("UPDATE `pre_anounce` SET `status`=? WHERE `id`=?", [$status, $id]);
	if($sds !== false){
		exit(json_encode(['code'=>0, 'msg'=>'状态更新成功']));
	}else{
		exit(json_encode(['code'=>-1, 'msg'=>'状态更新失败']));
	}
}

if($my=='get'){
	$id = intval($_GET['id'] ?? 0);
	$row = $DB->getRow("SELECT * FROM pre_anounce WHERE id=?", [$id]);
	if($row){
		exit(json_encode(['code'=>0, 'data'=>$row]));
	}else{
		exit(json_encode(['code'=>-1, 'msg'=>'公告不存在']));
	}
}

// 获取公告列表
$list = $DB->getAll("SELECT * FROM pre_anounce ORDER BY sort ASC, id DESC");
?>
<style>
.notice-container{padding:24px;max-width:1200px;margin:0 auto;}
.page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;}
.page-title{font-size:24px;font-weight:600;color:var(--text-primary);display:flex;align-items:center;gap:10px;}
.page-title i{color:var(--primary-color);}

/* 卡片样式 */
.notice-card{background:var(--bg-white);border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.06);margin-bottom:20px;overflow:hidden;}
.card-header{padding:16px 20px;border-bottom:1px solid var(--border-light);display:flex;justify-content:space-between;align-items:center;background:linear-gradient(135deg,#f8fafc 0%,#fff 100%);}
.card-title{font-size:16px;font-weight:600;color:var(--text-primary);display:flex;align-items:center;gap:8px;}
.card-title i{color:var(--primary-color);}
.card-body{padding:20px;}

/* 添加表单 */
.add-form{display:grid;gap:16px;}
.form-row{display:grid;grid-template-columns:1fr 100px 120px;gap:12px;align-items:end;}
.form-row.full{grid-template-columns:1fr;}
.form-group{display:flex;flex-direction:column;gap:6px;}
.form-label{font-size:13px;font-weight:500;color:var(--text-secondary);}
.form-input,.form-textarea{width:100%;padding:10px 14px;border:1px solid var(--border-color);border-radius:8px;font-size:14px;color:var(--text-primary);background:var(--bg-white);transition:all .2s;}
.form-input:focus,.form-textarea:focus{outline:none;border-color:var(--primary-color);box-shadow:0 0 0 3px rgba(var(--primary-rgb),0.1);}
.form-textarea{min-height:80px;resize:vertical;}
.btn-add{padding:10px 24px;background:linear-gradient(135deg,var(--primary-color),#60a5fa);color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;transition:all .2s;}
.btn-add:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(var(--primary-rgb),0.3);}
.btn-add:active{transform:translateY(0);}

/* 公告列表 */
.notice-list{display:flex;flex-direction:column;gap:12px;}
.notice-item{display:flex;align-items:center;gap:16px;padding:16px;background:var(--bg-gray);border-radius:10px;border:1px solid var(--border-light);transition:all .2s;}
.notice-item:hover{border-color:var(--primary-color);box-shadow:0 2px 8px rgba(0,0,0,0.04);}
.notice-icon{width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,var(--primary-color),#60a5fa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;flex-shrink:0;}
.notice-content{flex:1;min-width:0;}
.notice-text{font-size:14px;color:var(--text-primary);line-height:1.5;word-break:break-all;}
.notice-meta{display:flex;align-items:center;gap:12px;margin-top:6px;font-size:12px;color:var(--text-muted);}
.notice-actions{display:flex;gap:8px;flex-shrink:0;}
.btn-action{width:32px;height:32px;border:none;border-radius:6px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;}
.btn-action:hover{transform:scale(1.05);}
.btn-status{background:#dcfce7;color:#16a34a;}
.btn-status.off{background:#fee2e2;color:#dc2626;}
.btn-edit{background:#dbeafe;color:#2563eb;}
.btn-delete{background:#fee2e2;color:#dc2626;}

/* 空状态 */
.empty-state{text-align:center;padding:60px 20px;color:var(--text-muted);}
.empty-state i{font-size:48px;margin-bottom:16px;opacity:0.5;}
.empty-state p{font-size:14px;}

/* 模态框 */
.modal-overlay{position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);display:none;align-items:center;justify-content:center;z-index:9999;padding:20px;}
.modal-content{background:var(--bg-white);border-radius:16px;width:100%;max-width:500px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 40px rgba(0,0,0,0.15);}
.modal-header{padding:20px 24px;border-bottom:1px solid var(--border-light);display:flex;justify-content:space-between;align-items:center;}
.modal-title{font-size:18px;font-weight:600;color:var(--text-primary);}
.modal-close{width:32px;height:32px;border:none;background:var(--bg-gray);border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--text-muted);font-size:18px;}
.modal-close:hover{background:var(--border-light);color:var(--text-primary);}
.modal-body{padding:24px;}
.modal-footer{padding:16px 24px;border-top:1px solid var(--border-light);display:flex;gap:12px;justify-content:flex-end;}
.btn-cancel{padding:10px 20px;background:var(--bg-gray);color:var(--text-secondary);border:none;border-radius:8px;font-size:14px;cursor:pointer;}
.btn-save{padding:10px 20px;background:linear-gradient(135deg,var(--primary-color),#60a5fa);color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;}

/* 颜色选择器 */
.color-picker-wrapper{position:relative;}
.color-preview{width:36px;height:36px;border-radius:8px;border:2px solid var(--border-light);cursor:pointer;display:flex;align-items:center;justify-content:center;}
.color-preview i{color:var(--text-muted);font-size:14px;}
.color-input{position:absolute;top:0;left:0;width:36px;height:36px;opacity:0;cursor:pointer;}

/* 快捷链接 */
.quick-links{display:flex;gap:12px;margin-top:16px;}
.quick-link{flex:1;padding:12px;background:var(--bg-gray);border-radius:8px;text-align:center;text-decoration:none;color:var(--text-secondary);font-size:13px;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:6px;}
.quick-link:hover{background:var(--primary-color);color:#fff;}
.quick-link i{font-size:16px;}

@media (max-width:768px){
	.form-row{grid-template-columns:1fr;}
	.notice-item{flex-direction:column;align-items:flex-start;}
	.notice-actions{width:100%;justify-content:flex-end;}
}
</style>

<div class="notice-container">
	<div class="page-header">
		<div class="page-title"><i class="fa fa-bullhorn"></i> 公告设置</div>
	</div>

	<!-- 添加公告卡片 -->
	<div class="notice-card">
		<div class="card-header">
			<div class="card-title"><i class="fa fa-plus-circle"></i> 添加公告</div>
		</div>
		<div class="card-body">
			<form id="addForm" class="add-form">
				<div class="form-group">
					<label class="form-label">公告内容</label>
					<textarea name="content" class="form-textarea" placeholder="请输入公告内容..." required></textarea>
				</div>
				<div class="form-row">
					<div class="form-group">
						<label class="form-label">排序（数字越小越靠前）</label>
						<input type="number" name="sort" class="form-input" value="50" min="0">
					</div>
					<div class="form-group">
						<label class="form-label">文字颜色</label>
						<div class="color-picker-wrapper">
							<div class="color-preview" id="colorPreview"><i class="fa fa-palette"></i></div>
							<input type="color" name="color" class="color-input" id="colorInput" value="#333333">
						</div>
					</div>
					<button type="submit" class="btn-add"><i class="fa fa-plus"></i> 添加</button>
				</div>
			</form>
		</div>
	</div>

	<!-- 公告列表卡片 -->
	<div class="notice-card">
		<div class="card-header">
			<div class="card-title"><i class="fa fa-list"></i> 公告列表</div>
			<span style="font-size:13px;color:var(--text-muted);">共 <?php echo count($list)?> 条公告</span>
		</div>
		<div class="card-body">
			<?php if(empty($list)):?>
			<div class="empty-state">
				<i class="fa fa-inbox"></i>
				<p>暂无公告，请添加</p>
			</div>
			<?php else:?>
			<div class="notice-list">
				<?php foreach($list as $row):?>
				<div class="notice-item" data-id="<?php echo $row['id']?>">
					<div class="notice-icon"><i class="fa fa-volume-up"></i></div>
					<div class="notice-content">
						<div class="notice-text" style="<?php echo $row['color']?'color:'.$row['color']:''?>"><?php echo htmlspecialchars($row['content'])?></div>
						<div class="notice-meta">
							<span><i class="fa fa-sort-numeric-asc"></i> 排序: <?php echo $row['sort']?></span>
							<span><i class="fa fa-clock-o"></i> <?php echo $row['addtime']?></span>
							<span class="status-badge <?php echo $row['status']==1?'active':'inactive'?>"><?php echo $row['status']==1?'显示中':'已隐藏'?></span>
						</div>
					</div>
					<div class="notice-actions">
						<button class="btn-action btn-status <?php echo $row['status']==1?'':'off'?>" onclick="toggleStatus(<?php echo $row['id']?>, <?php echo $row['status']==1?0:1?>)" title="<?php echo $row['status']==1?'点击隐藏':'点击显示'?>">
							<i class="fa fa-<?php echo $row['status']==1?'eye':'eye-slash'?>"></i>
						</button>
						<button class="btn-action btn-edit" onclick="editNotice(<?php echo $row['id']?>)" title="编辑">
							<i class="fa fa-edit"></i>
						</button>
						<button class="btn-action btn-delete" onclick="deleteNotice(<?php echo $row['id']?>)" title="删除">
							<i class="fa fa-trash"></i>
						</button>
					</div>
				</div>
				<?php endforeach?>
			</div>
			<?php endif?>

			<div class="quick-links">
				<a href="./set_gonggao.php" class="quick-link"><i class="fa fa-window-restore"></i> 弹出公告设置</a>
				<a href="./set_site.php" class="quick-link"><i class="fa fa-cog"></i> 网站信息设置</a>
			</div>
		</div>
	</div>
</div>

<!-- 编辑模态框 -->
<div class="modal-overlay" id="editModal">
	<div class="modal-content">
		<div class="modal-header">
			<div class="modal-title">编辑公告</div>
			<button class="modal-close" onclick="closeModal()">&times;</button>
		</div>
		<div class="modal-body">
			<form id="editForm">
				<input type="hidden" name="id" value="">
				<div class="form-group">
					<label class="form-label">公告内容</label>
					<textarea name="content" class="form-textarea" required></textarea>
				</div>
				<div class="form-group">
					<label class="form-label">排序</label>
					<input type="number" name="sort" class="form-input" min="0">
				</div>
				<div class="form-group">
					<label class="form-label">文字颜色</label>
					<div class="color-picker-wrapper">
						<div class="color-preview" id="editColorPreview"><i class="fa fa-palette"></i></div>
						<input type="color" name="color" class="color-input" id="editColorInput" value="#333333">
					</div>
				</div>
			</form>
		</div>
		<div class="modal-footer">
			<button class="btn-cancel" onclick="closeModal()">取消</button>
			<button class="btn-save" onclick="saveEdit()">保存</button>
		</div>
	</div>
</div>

<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
// 颜色选择器预览
$('#colorInput').on('input', function(){
	var color = $(this).val();
	$('#colorPreview').css('background', color).find('i').hide();
});
$('#editColorInput').on('input', function(){
	var color = $(this).val();
	$('#editColorPreview').css('background', color).find('i').hide();
});

// 添加公告
$('#addForm').on('submit', function(e){
	e.preventDefault();
	var formData = $(this).serialize();
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type: 'POST',
		url: '?my=add',
		data: formData,
		dataType: 'json',
		success: function(data){
			layer.close(ii);
			if(data.code == 0){
				layer.msg(data.msg, {icon:1, time:1500}, function(){
					location.reload();
				});
			}else{
				layer.msg(data.msg, {icon:2});
			}
		},
		error: function(){
			layer.close(ii);
			layer.msg('网络错误', {icon:2});
		}
	});
});

// 切换状态
function toggleStatus(id, status){
	$.ajax({
		type: 'GET',
		url: '?my=toggle&id='+id+'&status='+status,
		dataType: 'json',
		success: function(data){
			if(data.code == 0){
				location.reload();
			}else{
				layer.msg(data.msg, {icon:2});
			}
		}
	});
}

// 编辑公告
function editNotice(id){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type: 'GET',
		url: '?my=get&id='+id,
		dataType: 'json',
		success: function(data){
			layer.close(ii);
			if(data.code == 0){
				var row = data.data;
				$('#editForm [name=id]').val(row.id);
				$('#editForm [name=content]').val(row.content);
				$('#editForm [name=sort]').val(row.sort);
				$('#editForm [name=color]').val(row.color || '#333333');
				if(row.color){
					$('#editColorPreview').css('background', row.color).find('i').hide();
				}else{
					$('#editColorPreview').css('background', '').find('i').show();
				}
				$('#editModal').fadeIn(200);
			}else{
				layer.msg(data.msg, {icon:2});
			}
		}
	});
}

// 保存编辑
function saveEdit(){
	var formData = $('#editForm').serialize();
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type: 'POST',
		url: '?my=edit',
		data: formData,
		dataType: 'json',
		success: function(data){
			layer.close(ii);
			if(data.code == 0){
				layer.msg(data.msg, {icon:1, time:1500}, function(){
					location.reload();
				});
			}else{
				layer.msg(data.msg, {icon:2});
			}
		}
	});
}

// 删除公告
function deleteNotice(id){
	layer.confirm('确定要删除这条公告吗？', {
		btn: ['确定','取消'],
		icon: 3
	}, function(){
		$.ajax({
			type: 'GET',
			url: '?my=delete&id='+id,
			dataType: 'json',
			success: function(data){
				if(data.code == 0){
					layer.msg(data.msg, {icon:1, time:1500}, function(){
						location.reload();
					});
				}else{
					layer.msg(data.msg, {icon:2});
				}
			}
		});
	});
}

// 关闭模态框
function closeModal(){
	$('#editModal').fadeOut(200);
}

// 点击遮罩关闭
$('#editModal').on('click', function(e){
	if(e.target === this) closeModal();
});
</script>
</body>
</html>
