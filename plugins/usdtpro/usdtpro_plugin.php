<?php
/*
ALTER TABLE `pay_order` ADD `usdtpro` DECIMAL(10,5) NULL; 
*/
class usdtpro_plugin
{
    public static $info = [
        'name'        => 'usdtpro',
        'showname'    => 'USDTPRO V2',
        'author'      => 'QQ1606621674',
        'link'        => '',
        'types'       => ['usdt', 'qqpay'],
        'inputs' => [
            'address' => [
                'name' => 'USDT TRC20地址',
                'type' => 'input',
                'note' => '',
            ],
            'rate' => [
                'name' => '汇率 $1 = ￥?',
                'type' => 'input',
                'note' => '',
            ],
            'timeout' => [
                'name' => '超时时间（秒）',
                'type' => 'input',
                'note' => '',
            ],
        ],
        'select' => null,
        'note' => '宝塔定时任务监控<br>任务类型：Shell脚本<br>执行周期：N秒 3秒（这里根据实际情况调节）<br>执行用户：www<br>脚本内容：<br>php /www/wwwroot/网站目录/plugins/usdtpro/monitor.php 通道ID<br>',
        'bindwxmp' => false,
        'bindwxa' => false,
    ];
    
    public static function submit() {
        global $order, $channel, $DB;
        
        // 验证必要参数
        if (!isset($order) || !isset($channel) || !isset($DB)) {
            return ['type' => 'error', 'msg' => '系统参数错误'];
        }
        
        // 获取汇率
        $rate = isset($channel['rate']) ? floatval($channel['rate']) : 0;
        if ($rate <= 0) {
            $rate = 7.0;
        }
        
        // 计算USDT金额
        if (!isset($order['realmoney']) || !is_numeric($order['realmoney'])) {
            return ['type' => 'error', 'msg' => '订单金额错误'];
        }
        $unique_usdt = round(floatval($order['realmoney']) / $rate, 6);
        
        // 计算超时时间
        $timeout = isset($channel['timeout']) ? intval($channel['timeout']) : 0;
        $timeout = $timeout * 3;
        if ($timeout <= 0) {
            $timeout = 600;
        }
        
        // 检查重复金额并调整
        $sql = 'SELECT * FROM `pre_order` WHERE `channel` = ? AND `usdtpro` = ? AND UNIX_TIMESTAMP(`addtime`) + ? >= ?';
        while (true) {
            $stmt = $DB->prepare($sql);
            $stmt->execute([$order['channel'], $unique_usdt, $timeout, time()]);
            $same = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$same) {
                break;
            }
            $unique_usdt += 0.000001;
        }
        
        // 更新订单
        $sql = 'UPDATE `pre_order` SET `usdtpro` = ? WHERE `trade_no` = ?';
        $stmt = $DB->prepare($sql);
        $result = $stmt->execute([$unique_usdt, $order['trade_no']]);
        
        if (!$result) {
            return ['type' => 'error', 'msg' => '更新订单失败'];
        }
        
        return ['type' => 'jump', 'url' => '/pay/leader/' . TRADE_NO . '/'];
    }
    
    public static function leader() {
        global $order, $channel, $cdnpublic;
        
        // 验证必要参数
        if (!isset($order) || !isset($channel)) {
            sysmsg('系统参数错误');
        }
        
        // 获取交易号
        $trade_no = isset($order['trade_no']) ? $order['trade_no'] : '';
        if (empty($trade_no)) {
            sysmsg('订单号不存在');
        }
        
        // 获取USDT地址
        $address = isset($channel['address']) ? trim($channel['address']) : '';
        if (empty($address)) {
            sysmsg('USDT地址未配置');
        }
        
        // 获取USDT金额
        $usdt = isset($order['usdtpro']) ? floatval($order['usdtpro']) : null;
        if (empty($usdt) || $usdt <= 0) {
            $rate = isset($channel['rate']) ? floatval($channel['rate']) : 0;
            if ($rate <= 0) {
                $rate = 7.0;
            }
            if (!isset($order['realmoney']) || !is_numeric($order['realmoney'])) {
                sysmsg('订单金额错误');
            }
            $usdt = round(floatval($order['realmoney']) / $rate, 6);
        }
        
        // 计算剩余时间
        $add_time = isset($order['addtime']) ? strtotime($order['addtime']) : 0;
        if ($add_time <= 0) {
            sysmsg('订单时间错误');
        }
        
        $timeout = isset($channel['timeout']) ? intval($channel['timeout']) : 300;
        $timeout_time = $add_time + $timeout;
        $rest_time = $timeout_time - time();
        
        if ($rest_time <= 0) {
            sysmsg('订单超时');
        }
        
        // 加载模板
        require __DIR__ . '/leader.php';
    }
}