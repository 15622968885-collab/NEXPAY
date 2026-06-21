<?php
/**
 * 计划任务设置（专业版功能）
**/
include("../includes/common.php");
define('IN_CRONLITE', true);
include(SYSTEM_ROOT.'func_helper.php');
checkProFeature('定时任务');
$title='计划任务设置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();

$table_check = $DB->query("SHOW TABLES LIKE '".DBQZ."_cron_task'");
$monitor_installed = $table_check && $table_check->rowCount() > 0;
?>
<style>
.settings-container {padding: 24px; max-width: 1400px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
.cron-stats {display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap;}
.cron-stat-card {flex: 1; min-width: 150px; padding: 20px 15px; border-radius: 4px; background: #409EFF; color: #fff; text-align: center; box-shadow: 0 2px 12px 0 rgba(0,0,0,0.1);}
.cron-stat-card h4 {margin: 0; font-size: 32px; font-weight: 600;}
.cron-stat-card p {margin: 8px 0 0; opacity: 0.9; font-size: 14px;}
.cron-task-table {width: 100%; margin-bottom: 15px; border-collapse: collapse;}
.cron-task-table th, .cron-task-table td {padding: 12px 10px; border-bottom: 1px solid #EBEEF5; text-align: left;}
.cron-task-table th {background: #F5F7FA; color: #606266; font-weight: 500;}
.cron-task-table tr:hover {background: #F5F7FA;}
.status-badge {padding: 4px 12px; border-radius: 4px; font-size: 12px; display: inline-block;}
.status-enabled {background: #409EFF; color: #fff;}
.status-disabled {background: #C0C4CC; color: #fff;}
.status-success {color: #409EFF; font-weight: 500;}
.status-fail {color: #909399;}
.log-container {max-height: 300px; overflow-y: auto; border: 1px solid #EBEEF5; border-radius: 4px;}
.panel-cron {border: 1px solid #EBEEF5; border-radius: 4px; margin-bottom: 20px; box-shadow: 0 2px 12px 0 rgba(0,0,0,0.1);}
.panel-cron .panel-heading {background: #409EFF; color: #fff; padding: 15px 20px; border-radius: 4px 4px 0 0;}
.panel-cron .panel-heading h3 {margin: 0; font-size: 16px; font-weight: 500;}
.panel-cron .panel-body {padding: 20px; background: #fff;}
.btn-cron-primary {background: #409EFF; border-color: #409EFF; color: #fff;}
.btn-cron-primary:hover {background: #66b1ff; border-color: #66b1ff;}
.btn-cron-default {background: #fff; border: 1px solid #DCDFE6; color: #606266;}
.btn-cron-default:hover {color: #409EFF; border-color: #c6e2ff; background-color: #ecf5ff;}
</style>
<div class="settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">计划任务设置</h3></div>
<div class="panel-body">
  <form onsubmit="return saveSetting(this)" method="post" class="form-horizontal" role="form">
	<div class="form-group">
	  <label class="col-sm-2 control-label">计划任务访问密钥</label>
	  <div class="col-sm-10"><input type="text" name="cronkey" value="<?php echo isset($conf['cronkey'])?$conf['cronkey']:''; ?>" class="form-control"/></div>
	</div><br/>
	<div class="form-group">
	  <div class="col-sm-offset-2 col-sm-10"><input type="submit" name="submit" value="修改" class="btn btn-primary form-control"/><br/>
	 </div>
	</div>
  </form>
</div>
</div>

<?php if($monitor_installed){ ?>
<div class="panel-cron">
<div class="panel-heading"><h3>自动监控设置</h3></div>
<div class="panel-body">
  <form id="monitor-settings-form" class="form-horizontal" role="form">
	<div class="form-group">
	  <label class="col-sm-2 control-label">自动监控开关</label>
	  <div class="col-sm-10">
	    <select class="form-control" name="cron_auto_monitor">
	      <option value="1" <?php echo (isset($conf['cron_auto_monitor'])&&$conf['cron_auto_monitor']==1)?'selected':''; ?>>开启</option>
	      <option value="0" <?php echo (isset($conf['cron_auto_monitor'])&&$conf['cron_auto_monitor']==0)?'selected':''; ?>>关闭</option>
	    </select>
	  </div>
	</div>
	<div class="form-group">
	  <label class="col-sm-2 control-label">监控间隔（秒）</label>
	  <div class="col-sm-10">
	    <input type="number" name="cron_monitor_interval" value="<?php echo isset($conf['cron_monitor_interval'])?$conf['cron_monitor_interval']:60; ?>" class="form-control" min="30"/>
	    <small class="text-muted">建议60秒，服务器crontab每分钟执行一次</small>
	  </div>
	</div>
	<div class="form-group">
	  <label class="col-sm-2 control-label">失败时通知</label>
	  <div class="col-sm-10">
	    <select class="form-control" name="cron_fail_notify">
	      <option value="1" <?php echo (isset($conf['cron_fail_notify'])&&$conf['cron_fail_notify']==1)?'selected':''; ?>>开启</option>
	      <option value="0" <?php echo (isset($conf['cron_fail_notify'])&&$conf['cron_fail_notify']==0)?'selected':''; ?>>关闭</option>
	    </select>
	  </div>
	</div>
	<div class="form-group">
	  <label class="col-sm-2 control-label">最大失败次数</label>
	  <div class="col-sm-10"><input type="number" name="cron_max_fail_count" value="<?php echo isset($conf['cron_max_fail_count'])?$conf['cron_max_fail_count']:3; ?>" class="form-control" min="1"/></div>
	</div><br/>
	<div class="form-group">
	  <div class="col-sm-offset-2 col-sm-10"><button type="submit" class="btn btn-cron-primary form-control">保存监控设置</button></div>
	</div>
  </form>
</div>
</div>

<div class="panel-cron">
<div class="panel-heading"><h3>监控状态 <button class="btn btn-xs btn-cron-default pull-right" onclick="runMonitor()" style="margin-top:-3px;"><i class="fa fa-play"></i> 立即执行监控</button></h3></div>
<div class="panel-body">
  <div class="cron-stats">
    <div class="cron-stat-card card-primary">
      <h4 id="stat-total">-</h4><p>启用任务</p>
    </div>
    <div class="cron-stat-card card-info">
      <h4 id="stat-success">-</h4><p>今日成功</p>
    </div>
    <div class="cron-stat-card card-light">
      <h4 id="stat-failed">-</h4><p>今日失败</p>
    </div>
    <div class="cron-stat-card card-info">
      <h4 id="stat-total-exec">-</h4><p>今日执行</p>
    </div>
  </div>
  <h4 style="color:#606266;font-weight:500;margin-bottom:15px;">任务列表</h4>
  <table class="cron-task-table">
    <thead><tr><th>任务名称</th><th>调度方式</th><th>上次执行</th><th>状态</th><th>失败</th><th>操作</th></tr></thead>
    <tbody id="task-list"></tbody>
  </table>
  <h4 style="color:#606266;font-weight:500;margin:20px 0 15px;">执行日志</h4>
  <div class="log-container">
    <table class="cron-task-table">
      <thead><tr><th>任务</th><th>开始时间</th><th>耗时</th><th>状态</th><th>结果</th></tr></thead>
      <tbody id="log-list"></tbody>
    </table>
  </div>
</div>
</div>

<script>
$(function(){
  loadCronStats();
  loadCronTasks();
  loadCronLogs(1);
});

function loadCronStats(){
  $.get('ajax.php?act=get_cron_stats', function(r){
    if(r.code==0){
      $('#stat-total').text(r.data.total_tasks);
      $('#stat-success').text(r.data.today_success);
      $('#stat-failed').text(r.data.today_failed);
      $('#stat-total-exec').text(r.data.today_total);
    }
  },'json');
}

function loadCronTasks(){
  $.get('ajax.php?act=get_cron_tasks', function(r){
    if(r.code==0){
      var h='';
      r.data.forEach(function(t){
        h+='<tr><td><b>'+t.name+'</b><br><small class="text-muted">'+t.type+'</small></td>';
        h+='<td>'+t.schedule+'</td>';
        h+='<td>'+t.last_time+'<br><small class="'+(t.last_status_raw==1?'status-success':'status-fail')+'">'+t.last_status+'</small></td>';
        h+='<td><span class="status-badge '+(t.status_raw==1?'status-enabled':'status-disabled')+'">'+t.status+'</span></td>';
        h+='<td>'+(t.fail_count>0?'<span class="status-fail">'+t.fail_count+'</span>':'0')+'</td>';
        h+='<td><button class="btn btn-xs btn-success" onclick="executeTask('+t.id+')">执行</button> ';
        h+='<button class="btn btn-xs btn-default" onclick="toggleTask('+t.id+')">切换</button></td></tr>';
      });
      $('#task-list').html(h||'<tr><td colspan="6" class="text-center text-muted">暂无数据</td></tr>');
    }
  },'json');
}

function loadCronLogs(p){
  $.get('ajax.php?act=get_cron_logs&page='+p, function(r){
    if(r.code==0){
      var h='';
      r.data.forEach(function(l){
        h+='<tr><td>'+l.task_type+'</td><td>'+l.start_time+'</td><td>'+l.duration+'</td>';
        h+='<td class="'+(l.status_raw==1?'status-success':'status-fail')+'">'+l.status+'</td>';
        h+='<td title="'+l.result+'">'+(l.result.length>30?l.result.substr(0,30)+'...':l.result)+'</td></tr>';
      });
      $('#log-list').html(h||'<tr><td colspan="5" class="text-center text-muted">暂无日志</td></tr>');
    }
  },'json');
}

function executeTask(id){
  var ii=layer.load(2,{shade:[0.1,'#fff']});
  $.post('ajax.php?act=execute_cron_task',{id:id},function(r){
    layer.close(ii);
    layer.msg(r.code==0?'执行成功':r.msg,{icon:r.code==0?1:2});
    loadCronTasks();loadCronLogs(1);
  },'json');
}

function toggleTask(id){
  $.post('ajax.php?act=toggle_cron_task',{id:id},function(r){
    if(r.code==0) loadCronTasks();
    else layer.msg(r.msg,{icon:2});
  },'json');
}

function runMonitor(){
  var ii=layer.load(2,{shade:[0.1,'#fff']});
  $.post('ajax.php?act=run_cron_monitor',function(r){
    layer.close(ii);
    layer.msg(r.code==0?'监控执行完成':r.msg,{icon:r.code==0?1:2});
    loadCronStats();loadCronTasks();loadCronLogs(1);
  },'json');
}

$('#monitor-settings-form').submit(function(e){
  e.preventDefault();
  var btn = $(this).find('button[type="submit"]');
  var originalText = btn.text();
  btn.prop('disabled', true).text('保存中...');
  $.post('ajax.php?act=save_cron_settings',$(this).serialize(),function(r){
    btn.prop('disabled', false).text(originalText);
    if(r.code==0){
      layer.msg('设置保存成功！',{icon:1,time:1500});
    }else{
      layer.msg(r.msg||'保存失败',{icon:2,time:2000});
    }
  },'json');
});
</script>
<?php }else{ ?>
<div class="alert alert-warning">
  <h4>自动监控功能未安装</h4>
  <p>请先访问 <a href="../install/install_cron.php" target="_blank">/install/install_cron.php</a> 进行安装，安装后可实现自动监控计划任务执行状态。</p>
</div>
<?php } ?>

<div class="panel panel-default">
<div class="panel-heading"><h3 class="panel-title">计划任务URL列表</h3></div>
<div class="panel-body">
<p>订单统计任务（0点后访问一次即可）</p>
<li class="list-group-item"><?php echo $siteurl?>cron.php?do=order&key=<?php echo isset($conf['cronkey'])?$conf['cronkey']:''; ?></li>
<br/>
<p>自动生成结算任务（0点后访问一次即可）</p>
<li class="list-group-item"><?php echo $siteurl?>cron.php?do=settle&key=<?php echo isset($conf['cronkey'])?$conf['cronkey']:''; ?></li>
<br/>
<p>订单异步通知重试任务</p>
<li class="list-group-item"><?php echo $siteurl?>cron.php?do=notify&key=<?php echo isset($conf['cronkey'])?$conf['cronkey']:''; ?></li>
<br/>
<p><strong>自动监控URL（推荐添加到服务器crontab，每分钟执行一次）</strong></p>
<li class="list-group-item"><?php echo $siteurl?>cron.php?do=monitor&key=<?php echo isset($conf['cronkey'])?$conf['cronkey']:''; ?></li>
</div>
</div>
</div>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
function saveSetting(obj){
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		type : 'POST',
		url : 'ajax.php?act=set',
		data : $(obj).serialize(),
		dataType : 'json',
		success : function(data) {
			layer.close(ii);
			if(data.code == 0){
				showSuccessAlert('设置保存成功！', '成功', function(){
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
