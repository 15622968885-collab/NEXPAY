<?php
require dirname(dirname(__DIR__)) . '/includes/common.php';

function bills($address, $timeout) {
    // 参数验证
    if (empty($address) || !is_numeric($timeout)) {
        return [];
    }
    
    $end_timestamp = time() * 1000;
    $start_timestamp = (time() - $timeout - 5) * 1000;
    $url = 'https://apilist.tronscan.org/api/token_trc20/transfers?direction=in&limit=300&start=0&start_timestamp=' . $start_timestamp . '&end_timestamp=' . $end_timestamp . '&relatedAddress=' . urlencode($address);
    
    // 获取API数据
    $response = @file_get_contents($url);
    if ($response === false) {
        return [];
    }
    
    $resp = json_decode($response, true);
    if (!is_array($resp) || !isset($resp['token_transfers']) || !is_array($resp['token_transfers'])) {
        return [];
    }
    
    $data = [];
    foreach ($resp['token_transfers'] as $v) {
        // 验证必要字段
        if (!isset($v['finalResult']) || $v['finalResult'] != 'SUCCESS') {
            continue;
        }
        if (!isset($v['quant']) || !is_numeric($v['quant'])) {
            continue;
        }
        
        $data[] = [
            'money' => floatval($v['quant']) / 1000000
        ];
    }
    return $data;
}

function orders($channel_id, $timeout) {
    global $DB;
    
    // 参数验证
    if (!is_numeric($channel_id) || !is_numeric($timeout)) {
        return [];
    }
    
    $sql = 'SELECT * FROM `pre_order` WHERE `channel` = ? AND `status` = 0 AND UNIX_TIMESTAMP(`addtime`) + ? >= ?';
    $stmt = $DB->prepare($sql);
    $stmt->execute([$channel_id, ($timeout + 5), time()]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!is_array($orders)) {
        return [];
    }
    
    $data = [];
    foreach ($orders as $order) {
        if (!isset($order['usdtpro']) || empty($order['usdtpro'])) {
            continue;
        }
        $money_key = (string) $order['usdtpro'];
        $data[$money_key] = $order;
    }
    return $data;
}

// 主程序
try {
    // 检查命令行参数
    if (!isset($argv[1]) || !is_numeric($argv[1])) {
        exit('错误：缺少通道ID参数或参数无效' . PHP_EOL);
    }
    
    $channel_id = intval($argv[1]);
    
    // 获取通道配置
    $sql = 'SELECT * FROM `pre_channel` WHERE `plugin` = ? AND `id` = ?';
    $stmt = $DB->prepare($sql);
    $stmt->execute(['usdtpro', $channel_id]);
    $channel = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$channel) {
        exit('错误：通道不存在' . PHP_EOL);
    }
    
    // 解析配置
    $channel_config = json_decode($channel['config'], true);
    if (!is_array($channel_config)) {
        exit('错误：通道配置格式错误' . PHP_EOL);
    }
    
    $address = isset($channel_config['address']) ? trim($channel_config['address']) : '';
    $timeout = isset($channel_config['timeout']) ? intval($channel_config['timeout']) : 300;
    
    if (empty($address)) {
        exit('错误：USDT地址未配置' . PHP_EOL);
    }
    
    // 获取账单和订单
    $bills = bills($address, $timeout);
    $orders = orders($channel['id'], $timeout);
    
    if (empty($bills)) {
        exit('没有找到新的支付记录' . PHP_EOL);
    }
    
    $processed = 0;
    foreach ($bills as $bill) {
        if (!isset($bill['money']) || !is_numeric($bill['money'])) {
            continue;
        }
        
        $money_key = (string) round($bill['money'], 6);
        if (!isset($orders[$money_key])) {
            continue;
        }
        
        $order = $orders[$money_key];
        
        // 检查processNotify函数是否存在
        if (!function_exists('processNotify')) {
            exit('错误：processNotify函数不存在' . PHP_EOL);
        }
        
        // 处理回调
        processNotify($order);
        $processed++;
        echo '成功回调 订单号：' . (isset($order['trade_no']) ? $order['trade_no'] : '未知') . PHP_EOL;
    }
    
    if ($processed == 0) {
        echo '没有匹配的订单需要处理' . PHP_EOL;
    } else {
        echo '共处理 ' . $processed . ' 个订单' . PHP_EOL;
    }
    
} catch (Exception $e) {
    exit('错误：' . $e->getMessage() . PHP_EOL);
}