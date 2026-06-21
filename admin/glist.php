<?php
include("../includes/common.php");
$title=_elang('glist.title');
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
?>
  <div class="container-fluid" style="padding-top:70px;">
    <div class="col-md-10 center-block" style="float: none;">
<?php

$paytype = [];
$rs = $DB->getAll("SELECT * FROM pre_type WHERE status=1 ORDER BY id ASC");
foreach($rs as $row){
	$paytype[$row['id']] = $row['showname'];
}
unset($rs);

function display_info($info){
	global $paytype;
	$result = '';
	$arr = json_decode($info, true);
	foreach($arr as $k=>$v){
		if($v['channel']==0)continue;
		$result .= $paytype[$k].'('.$v['channel'].'):'.$v['rate'].',';
	}
	return substr($result,0,-1);
}

$list = $DB->getAll("SELECT * FROM pre_group ORDER BY gid ASC");
?>
<div class="panel panel-primary">
  <div class="panel-heading"><h3 class="panel-title"><?php echo _elang('glist.group_count'); ?> <b><?php echo count($list);?></b> <?php echo _elang('glist.group_unit'); ?>&nbsp;<span class="pull-right"><a href="./gedit.php?act=add" class="btn btn-success btn-xs"><i class="ri-add-line"></i> <?php echo _elang('glist.add'); ?></a></span></h3></div>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th><?php echo _elang('glist.gid'); ?></th><th><?php echo _elang('glist.group_name'); ?></th><th><?php echo _elang('glist.channel_rate'); ?></th><th><?php echo _elang('glist.operation'); ?></th></tr></thead>
      <tbody>
<?php
foreach($list as $res)
{
echo '<tr><td><span style="font-weight:600;">'.$res['gid'].'</span></td><td>'.$res['name'].'</td><td>'.display_info($res['info']).'</td><td><a class="btn btn-xs btn-default" href="./ulist.php?gid='.$res['gid'].'"><i class="ri-user-line"></i> '._elang('glist.users').'</a>&nbsp;<a class="btn btn-xs btn-info" href="./gedit.php?act=edit&gid='.$res['gid'].'"><i class="ri-edit-line"></i> '._elang('glist.edit').'</a>&nbsp;<a class="btn btn-xs btn-danger" onclick="delItem('.$res['gid'].')"><i class="ri-delete-bin-line"></i> '._elang('glist.delete').'</a></td></tr>';
}
?>
      </tbody>
    </table>
  </div>
  <div class="panel-footer">
    <i class="ri-information-line"></i> <?php echo _elang('glist.default_group_tip'); ?>
  </div>
</div>
    </div>
  </div>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
function delItem(id) {
	if(id==0){
		layer.msg('<?php echo _elang("glist.system_group_no_delete"); ?>');
		return false;
	}
	var confirmobj = layer.confirm('<?php echo _elang("glist.confirm_delete"); ?>', {
	  btn: ['<?php echo _elang("common.confirm"); ?>','<?php echo _elang("common.cancel"); ?>'], icon:0
	}, function(){
	  $.ajax({
		type : 'GET',
		url : 'ajax_user.php?act=delGroup&gid='+id,
		dataType : 'json',
		success : function(data) {
			if(data.code == 0){
				window.location.reload()
			}else{
				layer.alert(data.msg, {icon: 2});
			}
		},
		error:function(data){
			layer.close(ii);
			layer.msg('<?php echo _elang("glist.server_error"); ?>');
		}
	  });
	}, function(){
	  layer.close(confirmobj);
	});
}
</script>
