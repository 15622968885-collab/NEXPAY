<?php
include("../includes/common.php");
$title='模板设置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();
$mblist = \lib\Template::getList();
$login_list = \lib\Template::getUserTemplateList();
?>
<div class="container-fluid" style="padding-top:70px;">
    <div class="col-md-10 center-block" style="float: none;">
<style>
.mblist{margin-bottom: 20px;}
.mblist img{height: 110px; border-radius: 8px; border: 2px solid transparent; transition: all 0.3s;}
.mblist img:hover{border-color: #409eff; transform: scale(1.02);}
.mblist .template-name{font-size: 13px; color: #606266; margin-top: 6px;}
.mblist .template-current{font-size: 12px; color: #67c23a; margin-top: 2px;}
</style>
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">首页模板设置</h3></div>
<div class="panel-body">
  <h4 style="margin-bottom: 20px;">当前使用模板：</h4>
  <div class="row text-center">
	  <div class="col-xs-6 col-sm-4">
		<img class="img-responsive img-thumbnail img-rounded" src="/template/index/<?php echo $conf['template']?>/preview.png" onerror="this.src='/assets/img/NoImg.png'">
	  </div>
	  <div class="col-xs-6 col-sm-4" style="text-align:left;">
		<p>模板名称：<?php echo $conf['template']?></p>
	  </div>
  </div>
  <hr/>
  <h4>更换模板：</h4>
  <div class="row text-center">
  <?php foreach($mblist as $template){?>
	  <div class="col-xs-6 col-sm-4 mblist">
		<a href="javascript:changeTemplate('<?php echo $template?>', 'index')"><img class="img-responsive img-thumbnail img-rounded" src="/template/index/<?php echo $template?>/preview.png" onerror="this.src='/assets/img/NoImg.png'" title="点击更换到该模板"><br/><span class="template-name"><?php echo $template?></span></a>
		<?php if($conf['template'] == $template){?><div class="template-current"><i class="ri-checkbox-circle-line"></i> 当前使用</div><?php }?>
	  </div>
  <?php }?>
  </div>
</div>
</div>

<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">登录模板设置</h3></div>
<div class="panel-body">
  <h4>当前使用模板：</h4>
  <div class="row text-center">
	  <div class="col-xs-6 col-sm-4">
		<img class="img-responsive img-thumbnail img-rounded" src="/template/login/<?php echo !empty($conf['login_template'])?$conf['login_template']:'default'?>/preview.png" onerror="this.src='/assets/img/NoImg.png'">
	  </div>
	  <div class="col-xs-6 col-sm-4" style="text-align:left;">
		<p>模板名称：<?php echo !empty($conf['login_template'])?$conf['login_template']:'default'?></p>
	  </div>
  </div>
  <hr/>
  <h4>更换模板：</h4>
  <div class="row text-center">
  <?php foreach($login_list as $template){?>
	  <div class="col-xs-6 col-sm-4 mblist">
		<a href="javascript:changeTemplate('<?php echo $template?>', 'login')"><img class="img-responsive img-thumbnail img-rounded" src="/template/login/<?php echo $template?>/preview.png" onerror="this.src='/assets/img/NoImg.png'" title="点击更换到该模板"><br/><span class="template-name"><?php echo $template?></span></a>
		<?php if(!empty($conf['login_template']) && $conf['login_template'] == $template){?><div class="template-current"><i class="ri-checkbox-circle-line"></i> 当前使用</div><?php }?>
	  </div>
  <?php }?>
  </div>
</div>
</div>
    </div>
</div>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
function changeTemplate(template, type){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	var postData = {};
	if(type === 'login'){
		postData.login_template = template;
	} else {
		postData.template = template;
	}
	
	$.ajax({
		type : 'POST',
		url : 'ajax.php?act=set',
		data : postData,
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				showSuccessAlert('更换模板成功！', '成功', function(){
				  window.location.reload()
				});
			}else{
				showErrorAlert(data.msg);
			}
		},
		error:function(data){
			layer.close(ii);
			showErrorAlert('服务器错误或网络异常，请稍后重试');
			return false;
		}
	});
	return false;
}
</script>
</body>
</html>
