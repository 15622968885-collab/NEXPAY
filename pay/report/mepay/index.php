<?php
// 码支付回调处理文件 v2
// 修复：回调不匹配问题
// 访问地址: /pay/report/mepay/

$nosession = true;
include("./includes/common.php");

if (function_exists("set_time_limit")) {
    @set_time_limit(0);
}
if (function_exists("ignore_user_abort")) {
    @ignore_user_abort(true);
}

// 记录调试日志
$log_dir = ROOT . 'data/logs/mepay';
if (!is_dir($log_dir)) @mkdir($log_dir, 0755, true);

$raw_data = file_get_contents('php://input');
$debug_log = date('Y-m-d H:i:s') . ' | raw_data=' . $raw_data . "\n";
@file_put_contents($log_dir . '/notify_' . date('Ymd') . '.log', $debug_log, FILE_APPEND);

$data = json_decode($raw_data, true);

if (!$data || !isset($data['content'])) {
    exit('{"code":0,"msg":"success"}');
}

$content = json_decode($data['content'], true);
if (!$content || !isset($content['msg'])) {
    exit('{"code":0,"msg":"success"}');
}

$msg = $content['msg'];
$title = $content['title'] ?? '';
$package = $content['package_name'] ?? '';

// 增强金额解析逻辑
$amount = 0;

// 1. 优先从title解析（支付宝金额通常在title里）
if (preg_match('/收款(\d+\.?\d*)元/', $title, $matches)) {
    $amount = round(floatval($matches[1]), 2);
} elseif (preg_match('/[¥￥]\s*(\d+\.?\d*)/', $title, $matches)) {
    $amount = round(floatval($matches[1]), 2);
} elseif (preg_match('/(\d+\.\d{1,2})元/', $title, $matches)) {
    $amount = round(floatval($matches[1]), 2);
}
// 2. 从msg解析
elseif (preg_match('/[¥￥]\s*(\d+\.?\d*)/', $msg, $matches)) {
    $amount = round(floatval($matches[1]), 2);
} elseif (preg_match('/收款(\d+\.?\d*)元/', $msg, $matches)) {
    $amount = round(floatval($matches[1]), 2);
} elseif (preg_match('/(\d+\.\d{1,2})元/', $msg, $matches)) {
    $amount = round(floatval($matches[1]), 2);
}
// 3. 最后尝试提取任意小数
elseif (preg_match('/(\d+\.\d{1,2})/', $title, $matches)) {
    $amount = round(floatval($matches[1]), 2);
} elseif (preg_match('/(\d+\.\d{1,2})/', $msg, $matches)) {
    $amount = round(floatval($matches[1]), 2);
}

if ($amount <= 0) {
    @file_put_contents($log_dir . '/notify_' . date('Ymd') . '.log', date('Y-m-d H:i:s') . ' | 金额解析失败 | msg=' . $msg . ' | title=' . $title . "\n", FILE_APPEND);
    exit('{"code":0,"msg":"success"}');
}

// 检测支付类型
$pay_type = 'alipay';
$type_id = 1;

if (strpos($msg, '支付宝') !== false || strpos($title, '支付宝') !== false || strpos($package, 'alipay') !== false) {
    $pay_type = 'alipay';
    $type_id = 1;
} elseif (strpos($msg, '微信') !== false || strpos($title, '微信') !== false || strpos($package, 'tencent.mm') !== false || strpos($package, 'wechat') !== false) {
    $pay_type = 'wxpay';
    $type_id = 2;
} elseif (strpos($msg, 'QQ') !== false || strpos($msg, 'QQ钱包') !== false || strpos($package, 'qq') !== false || strpos($package, 'mqq') !== false) {
    $pay_type = 'qqpay';
    $type_id = 3;
}

@file_put_contents($log_dir . '/notify_' . date('Ymd') . '.log', date('Y-m-d H:i:s') . ' | 金额=' . $amount . ' | 类型=' . $pay_type . "\n", FILE_APPEND);

try {
    $DB->beginTransaction();

    // 修复：使用更精确的金额匹配（差值小于0.01元）
    $order_row = $DB->getRow(
        "SELECT * FROM pre_order WHERE status=0 AND ABS(realmoney-?)<0.01 AND type=? ORDER BY addtime ASC LIMIT 1 FOR UPDATE",
        [$amount, $type_id]
    );

    // 如果没有找到对应类型的订单，尝试查找任意类型
    if (!$order_row) {
        $order_row = $DB->getRow(
            "SELECT * FROM pre_order WHERE status=0 AND ABS(realmoney-?)<0.01 ORDER BY addtime ASC LIMIT 1 FOR UPDATE",
            [$amount]
        );
    }

    if (!$order_row) {
        $DB->rollBack();
        @file_put_contents($log_dir . '/notify_' . date('Ymd') . '.log', date('Y-m-d H:i:s') . ' | 无匹配订单 | 金额=' . $amount . "\n", FILE_APPEND);
        exit('{"code":0,"msg":"success"}');
    }

    $trade_no = $order_row['trade_no'];
    $api_trade_no = 'ME' . date('YmdHis') . mt_rand(1000, 9999);

    // 干扰其他相同金额的待支付订单，防止重复匹配
    $DB->exec(
        "UPDATE pre_order SET realmoney=realmoney+ROUND(RAND()*0.1+0.01,2) WHERE status=0 AND ABS(realmoney-?)<0.01 AND trade_no!=?",
        [$amount, $trade_no]
    );

    $DB->commit();

    // 获取完整订单信息（此时 status 仍为 0）
    $order = $DB->getRow("SELECT * FROM pre_order WHERE trade_no=?", [$trade_no]);

    // 获取通道信息
    $channel = \lib\Channel::get($order['channel']);

    // 处理订单（processNotify 内部自动更新 status=1、更新 api_trade_no、加钱、通知商户）
    processNotify($order, $api_trade_no);

    @file_put_contents($log_dir . '/notify_' . date('Ymd') . '.log', date('Y-m-d H:i:s') . ' | 匹配成功 | trade_no=' . $trade_no . ' | 金额=' . $amount . "\n", FILE_APPEND);

    exit('{"code":0,"msg":"success"}');

} catch (Exception $e) {
    $DB->rollBack();
    @file_put_contents($log_dir . '/notify_' . date('Ymd') . '.log', date('Y-m-d H:i:s') . ' | 异常: ' . $e->getMessage() . "\n", FILE_APPEND);
    exit('{"code":0,"msg":"success"}');
}
