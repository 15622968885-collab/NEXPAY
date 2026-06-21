<?php
/**
 * 进件渠道管理
**/
include("../includes/common.php");
define('IN_CRONLITE', true);
include(SYSTEM_ROOT.'func_helper.php');
checkProFeature('进件渠道管理');
$title='进件渠道管理';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

use lib\Applyments\CommUtil;

$plugins = [];
$rs = $DB->getAll("SELECT name, showname FROM pre_plugin ORDER BY name ASC");
foreach($rs as $row){
    $plugins[$row['name']] = $row['showname'];
}
unset($rs);

$formTemplates = CommUtil::getFormConfigs();
$groups = $DB->getAll("SELECT gid, name FROM pre_user_group ORDER BY gid ASC");
?>

<div class="modal" id="modal-store" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content animated flipInX">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="modal-title">添加进件渠道</h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="form-store">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" id="id">
                    <div class="form-group">
                        <label class="col-sm-2 control-label">渠道名称<span style="color:red;">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="name" id="name" placeholder="请输入渠道名称" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">渠道编码<span style="color:red;">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="code" id="code" placeholder="唯一标识，如：alipay_direct" required>
                            <span class="help-block">唯一标识，只能包含字母、数字和下划线</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">渠道类型<span style="color:red;">*</span></label>
                        <div class="col-sm-10">
                            <select class="form-control" name="type" id="type" required>
                                <option value="">请选择渠道类型</option>
                                <option value="alipay">支付宝</option>
                                <option value="wechat">微信支付</option>
                                <option value="other">其他</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">所属插件</label>
                        <div class="col-sm-10">
                            <select class="form-control" name="plugin" id="plugin">
                                <option value="">请选择支付插件</option>
                                <?php foreach($plugins as $name => $showname){ ?>
                                <option value="<?php echo $name; ?>"><?php echo $showname; ?> (<?php echo $name; ?>)</option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">表单模板</label>
                        <div class="col-sm-10">
                            <select class="form-control" name="form_template" id="form_template">
                                <option value="">不使用模板</option>
                                <?php foreach($formTemplates as $template){ ?>
                                <option value="<?php echo $template['code']; ?>"><?php echo $template['name']; ?> (<?php echo $template['code']; ?>)</option>
                                <?php } ?>
                            </select>
                            <span class="help-block">选择模板后会自动填充表单配置</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">默认费率</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="number" class="form-control" name="rate" id="rate" value="100" step="0.01" min="0" max="100">
                                <span class="input-group-addon">%</span>
                            </div>
                            <span class="help-block">商户进件时的默认费率</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">进件费用</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="number" class="form-control" name="fee" id="fee" value="0" step="0.01" min="0">
                                <span class="input-group-addon">元</span>
                            </div>
                            <span class="help-block">用户进件时需要支付的费用，0为免费</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">用户组限制</label>
                        <div class="col-sm-10">
                            <select class="form-control" name="gid_limit[]" id="gid_limit" multiple>
                                <?php foreach($groups as $group){ ?>
                                <option value="<?php echo $group['gid']; ?>"><?php echo $group['name']; ?></option>
                                <?php } ?>
                            </select>
                            <span class="help-block">不选择则所有用户组都可使用</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">排序</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" name="sort" id="sort" value="0" style="width:100px;">
                            <span class="help-block">数字越小越靠前</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">状态</label>
                        <div class="col-sm-10">
                            <select class="form-control" name="status" id="status">
                                <option value="0">禁用</option>
                                <option value="1">启用</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">备注</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" name="remark" id="remark" rows="3" placeholder="备注信息"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">取消</button>
                <button type="button" class="btn btn-primary" onclick="saveStore()">保存</button>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid" style="padding:15px;">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">进件渠道管理</h3>
        </div>
        <div class="panel-body">
            <div class="row" style="margin-bottom:15px;">
                <div class="col-md-8">
                    <button class="btn btn-primary" onclick="addStore()"><i class="fa fa-plus"></i> 添加渠道</button>
                </div>
                <div class="col-md-4 text-right">
                    <div class="input-group">
                        <input type="text" class="form-control" id="search-keyword" placeholder="搜索渠道名称或编码">
                        <span class="input-group-btn">
                            <button class="btn btn-default" onclick="loadList()"><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>渠道名称</th>
                            <th>渠道编码</th>
                            <th>渠道类型</th>
                            <th>所属插件</th>
                            <th>默认费率</th>
                            <th>进件费用</th>
                            <th>商户数量</th>
                            <th>状态</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody id="list-body">
                        <tr><td colspan="10" class="text-center">加载中...</td></tr>
                    </tbody>
                </table>
            </div>
            <div id="pagination" class="text-right"></div>
        </div>
    </div>
</div>

<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
var page = 1;
var limit = 15;
var typeNames = {'alipay':'支付宝', 'wechat':'微信支付', 'other':'其他'};

function loadList(){
    var keyword = $('#search-keyword').val();
    $.ajax({
        type: 'POST',
        url: 'ajax_applyments.php?act=channel_list',
        data: {page: page, limit: limit, keyword: keyword},
        dataType: 'json',
        success: function(data){
            if(data.code == 0){
                var html = '';
                if(data.list.length == 0){
                    html = '<tr><td colspan="10" class="text-center">暂无数据</td></tr>';
                } else {
                    $.each(data.list, function(i, item){
                        var statusClass = item.status == 1 ? 'label-success' : 'label-default';
                        var statusText = item.status == 1 ? '启用' : '禁用';
                        var typeName = typeNames[item.type] || item.type;
                        html += '<tr>';
                        html += '<td>'+item.id+'</td>';
                        html += '<td>'+item.name+'</td>';
                        html += '<td><code>'+item.code+'</code></td>';
                        html += '<td>'+typeName+'</td>';
                        html += '<td>'+(item.plugin || '-')+'</td>';
                        html += '<td>'+item.rate+'%</td>';
                        html += '<td>'+(item.fee > 0 ? '¥'+item.fee : '免费')+'</td>';
                        html += '<td>'+item.merchant_count+'</td>';
                        html += '<td><span class="label '+statusClass+'">'+statusText+'</span></td>';
                        html += '<td>';
                        html += '<a href="javascript:;" class="btn btn-xs btn-info" onclick="editStore('+item.id+')">编辑</a> ';
                        html += '<a href="javascript:;" class="btn btn-xs btn-danger" onclick="deleteStore('+item.id+')">删除</a>';
                        html += '</td>';
                        html += '</tr>';
                    });
                }
                $('#list-body').html(html);
                $('#pagination').html(data.pagination);
            }
        }
    });
}

function addStore(){
    $('#form-store')[0].reset();
    $('input[name="action"]').val('add');
    $('#code').prop('readonly', false);
    $('#modal-title').text('添加进件渠道');
    $('#modal-store').modal('show');
}

function editStore(id){
    var loadIndex = layer.load(2);
    $.ajax({
        type: 'POST',
        url: 'ajax_applyments.php?act=channel_get',
        data: {id: id},
        dataType: 'json',
        success: function(data){
            layer.close(loadIndex);
            if(data.code == 0){
                $('input[name="action"]').val('edit');
                $('input[name="id"]').val(data.data.id);
                $('input[name="name"]').val(data.data.name);
                $('input[name="code"]').val(data.data.code);
                $('input[name="code"]').prop('readonly', true);
                $('select[name="type"]').val(data.data.type);
                $('select[name="plugin"]').val(data.data.plugin);
                $('input[name="rate"]').val(data.data.rate);
                $('input[name="fee"]').val(data.data.fee);
                $('input[name="sort"]').val(data.data.sort);
                $('select[name="status"]').val(data.data.status);
                $('textarea[name="remark"]').val(data.data.remark);
                if(data.data.gid_limit && data.data.gid_limit.length > 0){
                    $('select[name="gid_limit[]"]').val(data.data.gid_limit);
                }
                $('#modal-title').text('编辑进件渠道');
                $('#modal-store').modal('show');
            } else {
                layer.msg(data.msg, {icon: 2});
            }
        }
    });
}

function saveStore(){
    var formData = $('#form-store').serialize();
    var loadIndex = layer.load(2);
    $.ajax({
        type: 'POST',
        url: 'ajax_applyments.php?act=channel_save',
        data: formData,
        dataType: 'json',
        success: function(data){
            layer.close(loadIndex);
            if(data.code == 0){
                layer.msg(data.msg, {icon: 1}, function(){
                    $('#modal-store').modal('hide');
                    loadList();
                });
            } else {
                layer.msg(data.msg, {icon: 2});
            }
        }
    });
}

function deleteStore(id){
    layer.confirm('确定要删除该渠道吗？', {btn: ['确定', '取消']}, function(){
        var loadIndex = layer.load(2);
        $.ajax({
            type: 'POST',
            url: 'ajax_applyments.php?act=channel_delete',
            data: {id: id},
            dataType: 'json',
            success: function(data){
                layer.close(loadIndex);
                if(data.code == 0){
                    layer.msg(data.msg, {icon: 1});
                    loadList();
                } else {
                    layer.msg(data.msg, {icon: 2});
                }
            }
        });
    });
}

function goPage(p){
    page = p;
    loadList();
}

$(function(){
    loadList();
});
</script>
