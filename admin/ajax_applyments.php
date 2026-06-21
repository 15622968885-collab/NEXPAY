<?php
/**
 * 进件管理AJAX接口
**/
include("../includes/common.php");
include '../includes/function.php';
include '../includes/com.func.php';

if($islogin != 1){
    exit(json_encode(['code'=>-1, 'msg'=>'请先登录']));
}

use lib\Applyments\CommUtil;

$action = isset($_GET['act']) ? $_GET['act'] : '';

switch($action){
case 'channel_list':
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 15;
    $keyword = isset($_POST['keyword']) ? trim($_POST['keyword']) : '';
    $offset = ($page - 1) * $limit;
    
    $where = '1=1';
    $params = [];
    
    if($keyword){
        $where .= ' AND (name LIKE :keyword OR code LIKE :keyword)';
        $params[':keyword'] = '%'.$keyword.'%';
    }
    
    $count = $DB->getColumn("SELECT count(*) FROM pre_applyments_channel WHERE {$where}", $params);
    
    $list = $DB->getAll("SELECT A.*, (SELECT count(*) FROM pre_applyments_merchant WHERE channel_id=A.id) as merchant_count FROM pre_applyments_channel A WHERE {$where} ORDER BY A.sort ASC, A.id DESC LIMIT {$offset}, {$limit}", $params);
    
    $pagination = buildPagination($count, $limit, $page);
    
    exit(json_encode(['code'=>0, 'list'=>$list, 'count'=>$count, 'pagination'=>$pagination]));
    break;

case 'channel_get':
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $row = CommUtil::getChannel($id);
    if(!$row){
        exit(json_encode(['code'=>-1, 'msg'=>'渠道不存在']));
    }
    exit(json_encode(['code'=>0, 'data'=>$row]));
    break;

case 'channel_save':
    $action_type = isset($_POST['action']) ? $_POST['action'] : 'add';
    
    $data = [
        'name' => isset($_POST['name']) ? trim($_POST['name']) : '',
        'code' => isset($_POST['code']) ? trim($_POST['code']) : '',
        'type' => isset($_POST['type']) ? trim($_POST['type']) : '',
        'plugin' => isset($_POST['plugin']) ? trim($_POST['plugin']) : '',
        'rate' => isset($_POST['rate']) ? floatval($_POST['rate']) : 100,
        'fee' => isset($_POST['fee']) ? floatval($_POST['fee']) : 0,
        'status' => isset($_POST['status']) ? intval($_POST['status']) : 0,
        'sort' => isset($_POST['sort']) ? intval($_POST['sort']) : 0,
        'remark' => isset($_POST['remark']) ? trim($_POST['remark']) : '',
        'form_template' => isset($_POST['form_template']) ? trim($_POST['form_template']) : '',
        'gid_limit' => isset($_POST['gid_limit']) ? $_POST['gid_limit'] : []
    ];
    
    if(empty($data['name'])){
        exit(json_encode(['code'=>-1, 'msg'=>'请输入渠道名称']));
    }
    if(empty($data['code'])){
        exit(json_encode(['code'=>-1, 'msg'=>'请输入渠道编码']));
    }
    if(!preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $data['code'])){
        exit(json_encode(['code'=>-1, 'msg'=>'渠道编码格式不正确']));
    }
    if(empty($data['type'])){
        exit(json_encode(['code'=>-1, 'msg'=>'请选择渠道类型']));
    }
    
    if($action_type == 'add'){
        $result = CommUtil::createChannel($data);
    } else {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $result = CommUtil::updateChannel($id, $data);
    }
    
    exit(json_encode($result));
    break;

case 'channel_delete':
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $result = CommUtil::deleteChannel($id);
    exit(json_encode($result));
    break;

case 'merchant_list':
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 15;
    $channel_id = isset($_POST['channel_id']) ? intval($_POST['channel_id']) : 0;
    $status = isset($_POST['status']) && $_POST['status'] !== '' ? intval($_POST['status']) : null;
    $keyword = isset($_POST['keyword']) ? trim($_POST['keyword']) : '';
    $offset = ($page - 1) * $limit;
    
    $where = '1=1';
    $params = [];
    
    if($channel_id > 0){
        $where .= ' AND A.channel_id = :channel_id';
        $params[':channel_id'] = $channel_id;
    }
    if($status !== null){
        $where .= ' AND A.status = :status';
        $params[':status'] = $status;
    }
    if($keyword){
        $where .= ' AND (A.mch_name LIKE :keyword OR A.contact_name LIKE :keyword OR A.contact_phone LIKE :keyword OR A.out_mchid LIKE :keyword)';
        $params[':keyword'] = '%'.$keyword.'%';
    }
    
    $count = $DB->getColumn("SELECT count(*) FROM pre_applyments_merchant A WHERE {$where}", $params);
    
    $list = $DB->getAll("SELECT A.*, B.name as channel_name, C.username as merchant_username FROM pre_applyments_merchant A LEFT JOIN pre_applyments_channel B ON A.channel_id=B.id LEFT JOIN pre_user C ON A.uid=C.uid WHERE {$where} ORDER BY A.id DESC LIMIT {$offset}, {$limit}", $params);
    
    $pagination = buildPagination($count, $limit, $page);
    
    exit(json_encode(['code'=>0, 'list'=>$list, 'count'=>$count, 'pagination'=>$pagination]));
    break;

case 'merchant_get':
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $row = CommUtil::getMerchant($id);
    if(!$row){
        exit(json_encode(['code'=>-1, 'msg'=>'商户不存在']));
    }
    exit(json_encode(['code'=>0, 'data'=>$row]));
    break;

case 'merchant_detail':
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $row = $DB->getRow("SELECT A.*, B.name as channel_name, C.username as merchant_username FROM pre_applyments_merchant A LEFT JOIN pre_applyments_channel B ON A.channel_id=B.id LEFT JOIN pre_user C ON A.uid=C.uid WHERE A.id=:id", [':id'=>$id]);
    if(!$row){
        exit(json_encode(['code'=>-1, 'msg'=>'商户不存在']));
    }
    exit(json_encode(['code'=>0, 'data'=>$row]));
    break;

case 'merchant_save':
    $action_type = isset($_POST['action']) ? $_POST['action'] : 'add';
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    $data = [
        'channel_id' => isset($_POST['channel_id']) ? intval($_POST['channel_id']) : 0,
        'uid' => isset($_POST['uid']) && $_POST['uid'] ? intval($_POST['uid']) : null,
        'mch_name' => isset($_POST['mch_name']) ? trim($_POST['mch_name']) : '',
        'mch_shortname' => isset($_POST['mch_shortname']) ? trim($_POST['mch_shortname']) : '',
        'contact_name' => isset($_POST['contact_name']) ? trim($_POST['contact_name']) : '',
        'contact_phone' => isset($_POST['contact_phone']) ? trim($_POST['contact_phone']) : '',
        'contact_email' => isset($_POST['contact_email']) ? trim($_POST['contact_email']) : '',
        'business_type' => isset($_POST['business_type']) ? intval($_POST['business_type']) : 0,
        'business_license' => isset($_POST['business_license']) ? trim($_POST['business_license']) : '',
        'legal_name' => isset($_POST['legal_name']) ? trim($_POST['legal_name']) : '',
        'legal_idcard' => isset($_POST['legal_idcard']) ? trim($_POST['legal_idcard']) : '',
        'bank_name' => isset($_POST['bank_name']) ? trim($_POST['bank_name']) : '',
        'bank_account' => isset($_POST['bank_account']) ? trim($_POST['bank_account']) : '',
        'bank_holder' => isset($_POST['bank_holder']) ? trim($_POST['bank_holder']) : '',
        'province' => isset($_POST['province']) ? trim($_POST['province']) : '',
        'city' => isset($_POST['city']) ? trim($_POST['city']) : '',
        'district' => isset($_POST['district']) ? trim($_POST['district']) : '',
        'address' => isset($_POST['address']) ? trim($_POST['address']) : '',
        'category' => isset($_POST['category']) ? trim($_POST['category']) : '',
        'rate' => isset($_POST['rate']) ? floatval($_POST['rate']) : null,
    ];
    
    if(empty($data['channel_id']) || empty($data['mch_name'])){
        exit(json_encode(['code'=>-1, 'msg'=>'请填写必填信息']));
    }
    
    if($action_type == 'add'){
        $result = CommUtil::createMerchant($data);
    } else {
        $result = CommUtil::updateMerchant($id, $data);
    }
    
    exit(json_encode($result));
    break;

case 'merchant_delete':
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $result = CommUtil::deleteMerchant($id);
    exit(json_encode($result));
    break;

case 'merchant_update_status':
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $status = isset($_POST['status']) ? intval($_POST['status']) : 0;
    
    $extra = [];
    if(isset($_POST['applyment_id'])) $extra['applyment_id'] = $_POST['applyment_id'];
    if(isset($_POST['out_mchid'])) $extra['out_mchid'] = $_POST['out_mchid'];
    if(isset($_POST['sign_url'])) $extra['sign_url'] = $_POST['sign_url'];
    if(isset($_POST['reject_reason'])) $extra['reject_reason'] = $_POST['reject_reason'];
    
    $result = CommUtil::updateMerchantStatus($id, $status, $extra);
    exit(json_encode($result));
    break;

case 'merchant_sub_status':
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $sub_status = isset($_POST['sub_status']) ? intval($_POST['sub_status']) : 1;
    
    $result = CommUtil::updateMerchantSubStatus($id, $sub_status);
    exit(json_encode($result));
    break;

case 'merchant_submit':
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    $merchant = CommUtil::getMerchant($id);
    if(!$merchant){
        exit(json_encode(['code'=>-1, 'msg'=>'商户不存在']));
    }
    
    if($merchant['status'] != 0 && $merchant['status'] != 3){
        exit(json_encode(['code'=>-1, 'msg'=>'当前状态不允许提交']));
    }
    
    $result = CommUtil::updateMerchantStatus($id, 1);
    exit(json_encode($result));
    break;

case 'merchant_export':
    $channel_id = isset($_GET['channel_id']) ? intval($_GET['channel_id']) : 0;
    $status = isset($_GET['status']) && $_GET['status'] !== '' ? intval($_GET['status']) : null;
    
    $where = '1=1';
    $params = [];
    
    if($channel_id > 0){
        $where .= ' AND A.channel_id = :channel_id';
        $params[':channel_id'] = $channel_id;
    }
    if($status !== null){
        $where .= ' AND A.status = :status';
        $params[':status'] = $status;
    }
    
    $list = $DB->getAll("SELECT A.*, B.name as channel_name FROM pre_applyments_merchant A LEFT JOIN pre_applyments_channel B ON A.channel_id=B.id WHERE {$where} ORDER BY A.id DESC", $params);
    
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename=applyments_'.date('YmdHis').'.csv');
    header('Cache-Control: max-age=0');
    
    echo "\xEF\xBB\xBF";
    echo "ID,商户名称,进件渠道,子商户号,联系人,联系电话,商户类型,费率,状态,创建时间\n";
    
    $statusTexts = ['待提交', '审核中', '已通过', '已驳回', '已签约'];
    $businessTypes = ['个体工商户', '企业'];
    
    foreach($list as $row){
        echo $row['id'].','.$row['mch_name'].','.($row['channel_name'] ?? '').','.($row['out_mchid'] ?? '').','.($row['contact_name'] ?? '').','.($row['contact_phone'] ?? '').','.$businessTypes[$row['business_type']].','.($row['rate'] ?? '0').','.$statusTexts[$row['status']].','.($row['addtime'] ?? '')."\n";
    }
    exit;
    break;

default:
    exit(json_encode(['code'=>-1, 'msg'=>'无效操作']));
}

function buildPagination($total, $limit, $current_page){
    $total_pages = ceil($total / $limit);
    $html = '<ul class="pagination pagination-sm">';
    
    if($current_page > 1){
        $html .= '<li><a href="javascript:goPage(1)">首页</a></li>';
        $html .= '<li><a href="javascript:goPage('.($current_page-1).')">上一页</a></li>';
    }
    
    $start = max(1, $current_page - 2);
    $end = min($total_pages, $current_page + 2);
    
    for($i = $start; $i <= $end; $i++){
        if($i == $current_page){
            $html .= '<li class="active"><a href="javascript:;">'.$i.'</a></li>';
        } else {
            $html .= '<li><a href="javascript:goPage('.$i.')">'.$i.'</a></li>';
        }
    }
    
    if($current_page < $total_pages){
        $html .= '<li><a href="javascript:goPage('.($current_page+1).')">下一页</a></li>';
        $html .= '<li><a href="javascript:goPage('.$total_pages.')">末页</a></li>';
    }
    
    $html .= '</ul>';
    return $html;
}
?>
