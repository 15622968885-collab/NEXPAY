<?php
/**
 * 进件商户管理
**/
include("../includes/common.php");
define('IN_CRONLITE', true);
include(SYSTEM_ROOT.'func_helper.php');
checkProFeature('进件商户管理');
$title='进件商户管理';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

use lib\Applyments\CommUtil;

$channels = CommUtil::getChannelList();
?>
<style>
.panel-body {
    min-height: 800px;
}
.table-responsive {
    min-height: 650px;
}
.modal-body {
    max-height: 70vh;
    overflow-y: auto;
}
.form-inline .form-control {
    z-index: 1000;
}
.action-menu-popup {
    display: none;
    position: fixed;
    z-index: 99999;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.175);
    padding: 5px 0;
    min-width: 140px;
}
.action-menu-popup li {
    list-style: none;
}
.action-menu-popup li a {
    display: block;
    padding: 6px 20px;
    color: #333;
    text-decoration: none;
    font-size: 13px;
    white-space: nowrap;
    cursor: pointer;
}
.action-menu-popup li a:hover {
    background: #f5f5f5;
}
.action-menu-popup .divider {
    height: 1px;
    margin: 5px 0;
    background: #e5e5e5;
}
.action-btn {
    width: 100%;
}
</style>

<div class="modal" id="modal-detail" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">商户详情</h4>
            </div>
            <div class="modal-body" id="detail-body"></div>
        </div>
    </div>
</div>

<div class="container-fluid" style="padding:15px;">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">进件商户管理</h3>
        </div>
        <div class="panel-body">
            <div class="row" style="margin-bottom:15px;">
                <div class="col-md-6">
                    <button class="btn btn-success" onclick="exportData()"><i class="fa fa-download"></i> 导出数据</button>
                </div>
                <div class="col-md-6">
                    <form class="form-inline" onsubmit="return false;">
                        <select class="form-control" id="search-channel" onchange="loadList()">
                            <option value="">全部渠道</option>
                            <?php foreach($channels as $channel){ ?>
                            <option value="<?php echo $channel['id']; ?>"><?php echo $channel['name']; ?></option>
                            <?php } ?>
                        </select>
                        <select class="form-control" id="search-status" onchange="loadList()">
                            <option value="">全部状态</option>
                            <option value="0">待提交</option>
                            <option value="1">审核中</option>
                            <option value="2">已通过</option>
                            <option value="3">已驳回</option>
                            <option value="4">已签约</option>
                        </select>
                        <div class="input-group">
                            <input type="text" class="form-control" id="search-keyword" placeholder="搜索商户名称">
                            <span class="input-group-btn">
                                <button class="btn btn-default" onclick="loadList()"><i class="fa fa-search"></i></button>
                            </span>
                        </div>
                    </form>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="check-all" onclick="checkAll()"></th>
                            <th>ID</th>
                            <th>商户名称</th>
                            <th>进件渠道</th>
                            <th>子商户号</th>
                            <th>联系人</th>
                            <th>联系电话</th>
                            <th>费率</th>
                            <th>服务费</th>
                            <th>支付状态</th>
                            <th>审核状态</th>
                            <th>支付开关</th>
                            <th>创建时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody id="list-body">
                        <tr><td colspan="14" class="text-center">加载中...</td></tr>
                    </tbody>
                </table>
            </div>
            <div id="pagination" class="text-right"></div>
        </div>
    </div>
</div>

<script>
var page = 1;
var limit = 15;
var statusTexts = ['待提交', '审核中', '已通过', '已驳回', '已签约'];
var statusClasses = ['label-default', 'label-info', 'label-success', 'label-danger', 'label-primary'];
var businessTypes = ['个体工商户', '企业'];

function showActionMenu(btn){
    $('.action-menu-popup').remove();
    $(document).off('.actionMenu');

    var id = $(btn).data('id');
    var status = $(btn).data('status');
    var sub_status = $(btn).data('sub_status');

    var html = '<ul class="action-menu-popup" data-menu-id="'+id+'" data-menu-status="'+status+'" data-menu-sub_status="'+sub_status+'">';
    html += '<li><a href="javascript:;" class="menu-item" data-action="viewDetail"><i class="fa fa-eye"></i> 查看详情</a></li>';
    if(status == 0 || status == 3){
        html += '<li><a href="javascript:;" class="menu-item" data-action="submitApply"><i class="fa fa-paper-plane"></i> 提交审核</a></li>';
    }
    if(status == 2 || status == 4){
        html += '<li><a href="javascript:;" class="menu-item" data-action="toggleSubStatus"><i class="fa fa-power-off"></i> '+(sub_status == 1 ? '关闭支付' : '开启支付')+'</a></li>';
    }
    html += '<li class="divider"></li>';
    html += '<li><a href="javascript:;" class="menu-item" data-action="updateStatus"><i class="fa fa-edit"></i> 修改状态</a></li>';
    html += '<li><a href="javascript:;" class="menu-item" data-action="deleteItem"><i class="fa fa-trash"></i> 删除</a></li>';
    html += '</ul>';

    $('body').append(html);

    var $btn = $(btn);
    var offset = $btn.offset();
    var menuWidth = 160;

    $('.action-menu-popup').css({
        top: offset.top + $btn.outerHeight() + 2,
        left: offset.left + $btn.outerWidth() - menuWidth
    }).show();

    setTimeout(function(){
        $(document).on('click.actionMenu', function(e){
            var $target = $(e.target);
            var $menu = $('.action-menu-popup');

            if($target.closest('.action-menu-popup').length){
                var $item = $target.closest('.menu-item');
                if($item.length){
                    var id = $menu.data('menu-id');
                    var action = $item.data('action');
                    $menu.remove();
                    $(document).off('.actionMenu');

                    switch(action){
                        case 'viewDetail': viewDetail(id); break;
                        case 'submitApply': submitApply(id); break;
                        case 'toggleSubStatus':
                            var sub_status = $menu.data('menu-sub_status');
                            toggleSubStatus(id, sub_status == 1 ? 0 : 1);
                            break;
                        case 'updateStatus': updateStatus(id); break;
                        case 'deleteItem': deleteItem(id); break;
                    }
                }
            } else if(!$target.closest('.action-btn').length){
                $menu.remove();
                $(document).off('.actionMenu');
            }
        });
    }, 0);
}

function loadList(){
    var channel_id = $('#search-channel').val();
    var status = $('#search-status').val();
    var keyword = $('#search-keyword').val();
    $.ajax({
        type: 'POST',
        url: 'ajax_applyments.php?act=merchant_list',
        data: {page: page, limit: limit, channel_id: channel_id, status: status, keyword: keyword},
        dataType: 'json',
        success: function(data){
            if(data.code == 0){
                var html = '';
                if(data.list.length == 0){
                    html = '<tr><td colspan="14" class="text-center">暂无数据</td></tr>';
                } else {
                    $.each(data.list, function(i, item){
                        var payStatusClass = item.pay_status == 1 ? 'label-success' : 'label-warning';
                        var payStatusText = item.pay_status == 1 ? '已支付' : '未支付';
                        var subStatusClass = item.sub_status == 1 ? 'label-success' : 'label-default';
                        var subStatusText = item.sub_status == 1 ? '开启' : '关闭';
                        
                        html += '<tr>';
                        html += '<td><input type="checkbox" class="check-item" value="'+item.id+'"></td>';
                        html += '<td>'+item.id+'</td>';
                        html += '<td>'+item.mch_name+'</td>';
                        html += '<td>'+(item.channel_name || '-')+'</td>';
                        html += '<td>'+(item.out_mchid || '-')+'</td>';
                        html += '<td>'+(item.contact_name || '-')+'</td>';
                        html += '<td>'+(item.contact_phone || '-')+'</td>';
                        html += '<td>'+(item.rate || '0')+'%</td>';
                        html += '<td>';
                        var fee = parseFloat(item.fee || 0);
                        if(fee > 0){
                            if(item.pay_status == 1){
                                html += '<span style="color:#52c41a;">已付 ¥'+fee.toFixed(2)+'</span>';
                            } else {
                                html += '<span style="color:#ff4d4f;">待付 ¥'+fee.toFixed(2)+'</span>';
                            }
                        } else {
                            html += '<span style="color:#999;">免费</span>';
                        }
                        html += '</td>';
                        html += '<td><span class="label '+payStatusClass+'">'+payStatusText+'</span></td>';
                        html += '<td><span class="label '+statusClasses[item.status]+'">'+statusTexts[item.status]+'</span></td>';
                        html += '<td><span class="label '+subStatusClass+'">'+subStatusText+'</span></td>';
                        html += '<td>'+item.addtime+'</td>';
                        html += '<td>';
                        html += '<button type="button" class="btn btn-xs btn-info action-btn" data-id="'+item.id+'" data-status="'+item.status+'" data-sub_status="'+item.sub_status+'" onclick="showActionMenu(this)">操作 <span class="caret"></span></button>';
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

function checkAll(){
    $('.check-item').prop('checked', $('#check-all').prop('checked'));
}

function viewDetail(id){
    $.ajax({
        type: 'POST',
        url: 'ajax_applyments.php?act=merchant_detail',
        data: {id: id},
        dataType: 'json',
        success: function(res){
            if(res.code == 0){
                var d = res.data;
                var html = '<table class="table table-bordered">';
                html += '<tr><th width="120">商户名称</th><td>'+d.mch_name+'</td>';
                html += '<th width="120">商户简称</th><td>'+(d.mch_shortname || '-')+'</td></tr>';
                html += '<tr><th>进件渠道</th><td>'+(d.channel_name || '-')+'</td>';
                html += '<th>子商户号</th><td>'+(d.out_mchid || '-')+'</td></tr>';
                html += '<tr><th>联系人</th><td>'+(d.contact_name || '-')+'</td>';
                html += '<th>联系电话</th><td>'+(d.contact_phone || '-')+'</td></tr>';
                html += '<tr><th>联系邮箱</th><td colspan="3">'+(d.contact_email || '-')+'</td></tr>';
                html += '<tr><th>商户类型</th><td>'+businessTypes[d.business_type]+'</td>';
                html += '<th>商户费率</th><td>'+(d.rate || '0')+'%</td></tr>';
                html += '<tr><th>营业执照号</th><td>'+(d.business_license || '-')+'</td>';
                html += '<th>法人姓名</th><td>'+(d.legal_name || '-')+'</td></tr>';
                html += '<tr><th>开户银行</th><td>'+(d.bank_name || '-')+'</td>';
                html += '<th>银行账号</th><td>'+(d.bank_account || '-')+'</td></tr>';
                html += '<tr><th>地址</th><td colspan="3">'+(d.province || '')+(d.city || '')+(d.district || '')+(d.address || '')+'</td></tr>';
                html += '<tr><th>审核状态</th><td colspan="3"><span class="label '+statusClasses[d.status]+'">'+statusTexts[d.status]+'</span>';
                if(d.reject_reason){
                    html += ' <span class="text-danger">驳回原因：'+d.reject_reason+'</span>';
                }
                html += '</td></tr>';
                if(d.sign_url){
                    html += '<tr><th>签约链接</th><td colspan="3"><a href="'+d.sign_url+'" target="_blank" class="btn btn-sm btn-primary">前往签约</a></td></tr>';
                }
                html += '<tr><th>创建时间</th><td>'+d.addtime+'</td>';
                html += '<th>更新时间</th><td>'+d.updatetime+'</td></tr>';
                html += '</table>';
                $('#detail-body').html(html);
                $('#modal-detail').modal('show');
            } else {
                layer.msg(res.msg, {icon: 2});
            }
        }
    });
}

function updateStatus(id){
    var html = '<div style="padding:20px;">' +
        '<select class="form-control" id="statusSelect">' +
        '<option value="0">待提交</option>' +
        '<option value="1">审核中</option>' +
        '<option value="2">已通过</option>' +
        '<option value="3">已驳回</option>' +
        '<option value="4">已签约</option>' +
        '</select>' +
        '</div>';
    
    layer.open({
        title: '修改状态',
        type: 1,
        content: html,
        btn: ['确定', '取消'],
        yes: function(index, layero){
            var status = $('#statusSelect').val();
            layer.close(index);
            $.ajax({
                type: 'POST',
                url: 'ajax_applyments.php?act=merchant_update_status',
                data: {id: id, status: status},
                dataType: 'json',
                success: function(res){
                    if(res.code == 0){
                        layer.msg(res.msg, {icon: 1});
                        loadList();
                    } else {
                        layer.msg(res.msg, {icon: 2});
                    }
                }
            });
        }
    });
}

function toggleSubStatus(id, status){
    $.ajax({
        type: 'POST',
        url: 'ajax_applyments.php?act=merchant_sub_status',
        data: {id: id, sub_status: status},
        dataType: 'json',
        success: function(res){
            if(res.code == 0){
                layer.msg(res.msg, {icon: 1});
                loadList();
            } else {
                layer.msg(res.msg, {icon: 2});
            }
        }
    });
}

function submitApply(id){
    layer.confirm('确定提交审核吗？', {btn: ['确定', '取消']}, function(){
        $.ajax({
            type: 'POST',
            url: 'ajax_applyments.php?act=merchant_submit',
            data: {id: id},
            dataType: 'json',
            success: function(res){
                if(res.code == 0){
                    layer.msg(res.msg, {icon: 1});
                    loadList();
                } else {
                    layer.msg(res.msg, {icon: 2});
                }
            }
        });
    });
}

function deleteItem(id){
    layer.confirm('确定删除该商户吗？', {icon: 3}, function(index){
        layer.close(index);
        $.ajax({
            type: 'POST',
            url: 'ajax_applyments.php?act=merchant_delete',
            data: {id: id},
            dataType: 'json',
            success: function(res){
                if(res.code == 0){
                    layer.msg(res.msg, {icon: 1});
                    loadList();
                } else {
                    layer.msg(res.msg, {icon: 2});
                }
            }
        });
    });
}

function exportData(){
    var channel_id = $('#search-channel').val();
    var status = $('#search-status').val();
    window.location.href = 'ajax_applyments.php?act=merchant_export&channel_id='+channel_id+'&status='+status;
}

function goPage(p){
    page = p;
    loadList();
}

$(function(){
    loadList();
});
</script>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
