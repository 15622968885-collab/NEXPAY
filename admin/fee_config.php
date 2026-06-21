<?php
include("../includes/common.php");
$title='手续费规则配置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
$types = $DB->getAll("SELECT id,name,showname FROM pre_type ORDER BY id ASC");
?>
<style>
.settings-container {padding: 24px; max-width: 1400px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}
</style>
<div class="settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">手续费规则配置 <a href="./payapi_config.php" class="btn btn-default btn-sm pull-right">返回接口配置</a></h3></div>
<div class="panel-body">
    <div style="margin-bottom:15px;">
        <button class="btn btn-success btn-sm" onclick="showAddModal()"><i class="fa fa-plus"></i> 添加规则</button>
        <span style="margin-left:15px;color:#999;font-size:13px;">规则匹配优先级：支付方式精确匹配 > 全部，支付模式精确匹配 > 全部，金额范围从大到小</span>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead><tr><th>ID</th><th>规则名称</th><th>支付方式</th><th>适用模式</th><th>金额范围</th><th>手续费类型</th><th>手续费值</th><th>限制</th><th>状态</th><th>操作</th></tr></thead>
            <tbody id="ruleList"></tbody>
        </table>
    </div>
</div>
</div>
</div>

<!-- 新增/编辑弹窗 -->
<div class="modal-mask" id="editModal" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);z-index:9999;display:none;">
    <div style="background:#fff;border-radius:8px;width:600px;max-width:90%;margin:50px auto;padding:24px;max-height:85vh;overflow-y:auto;">
        <h4 id="modalTitle" style="margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #eee;">添加手续费规则</h4>
        <form id="editForm" onsubmit="return false;">
            <input type="hidden" name="id" value="">
            <div class="form-group"><label>规则名称</label><input type="text" name="name" class="form-control" required></div>
            <div class="form-group"><label>支付方式</label>
                <select name="pay_type" class="form-control">
                    <option value="0">全部</option>
                    <?php foreach($types as $t){ echo '<option value="'.$t['id'].'">'.$t['showname'].'</option>'; }?>
                </select>
            </div>
            <div class="form-group"><label>适用模式</label>
                <select name="pay_mode" class="form-control">
                    <option value="2">全部</option>
                    <option value="0">官方代收</option>
                    <option value="1">自有接口</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>最小金额(0=不限)</label><input type="number" step="0.01" name="min_money" class="form-control" value="0"></div></div>
                <div class="col-md-6"><div class="form-group"><label>最大金额(0=不限)</label><input type="number" step="0.01" name="max_money" class="form-control" value="0"></div></div>
            </div>
            <div class="form-group"><label>手续费类型</label>
                <select name="fee_type" class="form-control">
                    <option value="0">百分比</option>
                    <option value="1">固定金额</option>
                </select>
            </div>
            <div class="form-group"><label>手续费值</label><input type="number" step="0.01" name="fee_value" class="form-control" value="0" required><small class="form-text text-muted">百分比时填0-100，固定金额时填具体金额</small></div>
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>最低手续费(0=不限)</label><input type="number" step="0.01" name="fee_min" class="form-control" value="0"></div></div>
                <div class="col-md-6"><div class="form-group"><label>最高手续费(0=不限)</label><input type="number" step="0.01" name="fee_max" class="form-control" value="0"></div></div>
            </div>
            <div class="form-group"><label>状态</label>
                <select name="status" class="form-control">
                    <option value="1">启用</option>
                    <option value="0">禁用</option>
                </select>
            </div>
            <div style="text-align:right;margin-top:20px;">
                <button type="button" class="btn btn-default" style="color:#333" onclick="closeModal()">取消</button>
                <button type="button" class="btn btn-primary" onclick="saveRule()">保存</button>
            </div>
        </form>
    </div>
</div>
</div>
<?php include './foot.php';?>
<script>
function loadList(){
    $.ajax({type:'POST',dataType:'json',url:'ajax.php?act=fee_rule_list',success:function(data){
        if(data.code==0){
            var list = data.data || [];
            var html='';
            if(!list || list.length==0){
                html='<tr><td colspan="10" style="text-align:center;color:#999;padding:30px;">暂无规则</td></tr>';
            }else{
                list.forEach(function(r){
                    var range = (r.min_money>0?'≥'+r.min_money:'不限')+' ~ '+(r.max_money>0?'≤'+r.max_money:'不限');
                    var limit = '';
                    if(r.fee_min>0) limit+='最低'+r.fee_min+'元 ';
                    if(r.fee_max>0) limit+='最高'+r.fee_max+'元';
                    if(!limit) limit='-';
                    var statusBadge = r.status==1?'<span class="label label-success">启用</span>':'<span class="label label-default">禁用</span>';
                    html+='<tr>'+
                        '<td>'+r.id+'</td>'+
                        '<td>'+r.name+'</td>'+
                        '<td>'+r.type_name+'</td>'+
                        '<td>'+r.mode_name+'</td>'+
                        '<td>'+range+'</td>'+
                        '<td>'+r.fee_type_name+'</td>'+
                        '<td>'+r.rule_text+'</td>'+
                        '<td>'+limit+'</td>'+
                        '<td>'+statusBadge+'</td>'+
                        '<td>'+
                            '<button class="btn btn-xs btn-default" onclick="toggleStatus('+r.id+','+(r.status==1?0:1)+')">'+(r.status==1?'禁用':'启用')+'</button> '+
                            '<button class="btn btn-xs btn-primary" onclick="editRule('+r.id+')">编辑</button> '+
                            '<button class="btn btn-xs btn-danger" onclick="delRule('+r.id+')">删除</button>'+
                        '</td>'+
                    '</tr>';
                });
            }
            $('#ruleList').html(html);
        }
    }});
}
function showAddModal(){
    $('#modalTitle').text('添加手续费规则');
    $('#editForm')[0].reset();
    $('#editForm [name=id]').val('');
    $('#editModal').show();
}
function editRule(id){
    $.ajax({type:'POST',dataType:'json',data:{},url:'ajax.php?act=fee_rule_list',success:function(data){
        if(data.code==0){
            var list = data.data || [];
            var r = list.find(function(x){return x.id==id;});
            if(r){
                $('#modalTitle').text('编辑规则：'+r.name);
                $('#editForm [name=id]').val(r.id);
                $('#editForm [name=name]').val(r.name);
                $('#editForm [name=pay_type]').val(r.pay_type);
                $('#editForm [name=pay_mode]').val(r.pay_mode);
                $('#editForm [name=min_money]').val(r.min_money);
                $('#editForm [name=max_money]').val(r.max_money);
                $('#editForm [name=fee_type]').val(r.fee_type);
                $('#editForm [name=fee_value]').val(r.fee_value);
                $('#editForm [name=fee_min]').val(r.fee_min);
                $('#editForm [name=fee_max]').val(r.fee_max);
                $('#editForm [name=status]').val(r.status);
                $('#editModal').show();
            }
        }
    }});
}
function saveRule(){
    var id=$('#editForm [name=id]').val();
    var act=id?'fee_rule_update':'fee_rule_add';
    $.ajax({type:'POST',dataType:'json',data:$('#editForm').serialize(),url:'ajax.php?act='+act,success:function(data){
        layer.msg(data.msg,{icon:data.code==0?1:2});
        if(data.code==0){closeModal();loadList();}
    }});
}
function toggleStatus(id,status){
    $.ajax({type:'POST',dataType:'json',data:{id:id,status:status},url:'ajax.php?act=fee_rule_status',success:function(data){
        layer.msg(data.msg,{icon:data.code==0?1:2});loadList();
    }});
}
function delRule(id){
    layer.confirm('确定删除此规则？',{title:'确认'},function(idx){
        $.ajax({type:'POST',dataType:'json',data:{id:id},url:'ajax.php?act=fee_rule_delete',success:function(data){
            layer.msg(data.msg,{icon:data.code==0?1:2});loadList();layer.close(idx);
        }});
    });
}
function closeModal(){$('#editModal').hide();}
$(function(){loadList();});
</script>
