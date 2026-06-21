<?php
include("../includes/common.php");
$title='支付方式';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
?>
<style>
.type-logo{width: 18px;margin-top: -2px;padding-right: 4px;}
</style>
  <div class="container-fluid" style="padding-top:70px;">
    <div class="col-md-8 center-block" style="float: none;">
<?php
function display_device($device){
	if($device==1)
		return 'PC';
	elseif($device==2)
		return 'Mobile';
	else
		return 'PC+Mobile';
}

$list = $DB->getAll("SELECT * FROM pre_type ORDER BY id ASC");
?>
<div class="modal" id="modal-store" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content animated flipInX">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="modal-title"><i class="ri-add-circle-line"></i> 支付方式修改/添加</h4>
      </div>
      <div class="modal-body">
        <form class="form-horizontal" id="form-store">
          <input type="hidden" name="action" id="action"/>
          <input type="hidden" name="id" id="id"/>
          <div class="form-group">
            <label class="col-sm-3 control-label"></label>
            <div class="col-sm-9">
              <div class="alert alert-warning">
                <i class="ri-error-warning-line"></i> 注意：同一个调用值+支持设备不能重复
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label">调用值</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" name="name" id="name" placeholder="仅限英文，要与支付文档一致">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label">显示名称</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" name="showname" id="showname" placeholder="仅显示使用">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label">支持设备</label>
            <div class="col-sm-9">
              <select name="device" id="device" class="form-control">
                <option value="0">PC+Mobile</option>
                <option value="1">PC</option>
                <option value="2">Mobile</option>
              </select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">关闭</button>
        <button type="button" class="btn btn-primary" id="store" onclick="save()"><i class="ri-save-line"></i> 保存</button>
      </div>
    </div>
  </div>
</div>

<div class="panel panel-primary">
  <div class="panel-heading" style="display: flex; justify-content: space-between; align-items: center;">
    <span class="panel-title" style="margin: 0;"><?php echo _elang('pay_type.count'); ?> <b><?php echo count($list);?></b> <?php echo _elang('pay_type.unit'); ?></span>
    <a class="btn btn-success btn-sm" onclick="addframe()"><i class="ri-add-circle-line"></i> <?php echo _elang('pay_type.add'); ?></a>
  </div>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>调用值</th><th>名称</th><th>支持设备</th><th>今日收款</th><th>状态</th><th>操作</th></tr></thead>
      <tbody>
<?php
foreach($list as $res)
{
echo '<tr><td><span style="font-weight:600;">'.$res['name'].'</span></td><td><img src="/assets/icon/'.$res['name'].'.ico" class="type-logo" onerror="this.style.display=\'none\'">'.$res['showname'].'</td><td>'.display_device($res['device']).'</td><td><a onclick="getAll(0,'.$res['id'].',this)" style="color:var(--primary-color);cursor:pointer;" title="点此获取最新数据">[刷新]</a></td><td>'.($res['status']==1?'<a class="label label-success" style="cursor:pointer;" onclick="setStatus('.$res['id'].',0)">已开启</a>':'<a class="label label-warning" style="cursor:pointer;" onclick="setStatus('.$res['id'].',1)">已关闭</a>').'</td><td><a class="btn btn-xs btn-info" onclick="editframe('.$res['id'].')"><i class="ri-edit-line"></i> 编辑</a>&nbsp;<a class="btn btn-xs btn-danger" onclick="delItem('.$res['id'].')"><i class="ri-delete-bin-line"></i> 删除</a>&nbsp;<a href="./order.php?type='.$res['id'].'" target="_blank" class="btn btn-xs btn-default"><i class="ri-file-list-3-line"></i> 订单</a></td></tr>';
}
?>
      </tbody>
    </table>
  </div>
</div>
    </div>
  </div>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
function addframe(){
	$("#modal-store").modal('show');
	$("#modal-title").html("<i class='ri-add-circle-line'></i> 新增支付方式");
	$("#action").val("add");
	$("#id").val('');
	$("#name").val('');
	$("#showname").val('');
	$("#device").val(0);
}
function editframe(id){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=getPayType&id='+id,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				$("#modal-store").modal('show');
				$("#modal-title").html("<i class='ri-edit-line'></i> 修改支付方式");
				$("#action").val("edit");
				$("#id").val(data.data.id);
				$("#name").val(data.data.name);
				$("#showname").val(data.data.showname);
				$("#device").val(data.data.device);
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert('服务器错误或网络异常');
			return false;
		}
	});
}
function save(){
	if($("#name").val()==''||$("#showname").val()==''){
		showErrorAlert('请确保各项不能为空！');return false;
	}
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax_pay.php?act=savePayType',
		data : $("#form-store").serialize(),
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				showSuccessAlert(data.msg, '成功', function(){
				  window.location.reload()
				});
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert('服务器错误或网络异常');
			return false;
		}
	});
}
function delItem(id) {
	if(id<4){
		showErrorAlert('系统自带支付方式暂不支持删除');
		return false;
	}
	showConfirm('你确实要删除此支付方式吗？', '确认删除', function(){
	  $.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=delPayType&id='+id,
		dataType : 'json',
		success : function(data) {
			if(data.code == 0){
				window.location.reload()
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			showErrorAlert('服务器错误或网络异常');
			return false;
		}
	  });
	});
}
function setStatus(id,status) {
	$.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=setPayType&id='+id+'&status='+status,
		dataType : 'json',
		success : function(data) {
			if(data.code == 0){
				window.location.reload()
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			showErrorAlert('服务器错误或网络异常');
			return false;
		}
	});
}
function getAll(type, typeid, obj){
	var ii = layer.load();
	$.ajax({
		type : 'GET',
		url : 'ajax_pay.php?act=getTypeMoney&type='+type+'&typeid='+typeid,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				$(obj).html(data.money);
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert('服务器错误或网络异常');
			return false;
		}
	});
}
</script>
