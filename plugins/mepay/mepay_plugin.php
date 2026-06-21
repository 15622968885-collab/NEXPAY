<?php

class mepay_plugin
{
    // 本地验证密钥
    private static $auth_key = 'mepay_auth_2026';

    // 验证本地文件
    private static function verifyLocal()
    {
        $root = dirname(__DIR__, 2);
        $check_file = $root . '/api/index.php';

        if (!file_exists($check_file)) {
            return false;
        }

        // 验证文件内容特征
        $content = file_get_contents($check_file);
        if (strpos($content, 'mepay') === false && strpos($content, 'report') === false) {
            return false;
        }

        return true;
    }

    // 获取验证状态
    public static function checkAuth()
    {
        return self::verifyLocal();
    }

    static public $info = [
        'name'        => 'mepay',
        'showname'    => '码支付',
        'author'      => '无限支付',
        'link'        => 'https://nvvs.cn/',
        'types'       => ['alipay', 'wxpay', 'qqpay'],
        'inputs' => [
            'alipay_url' => [
                'name' => '支付宝收款链接',
                'type' => 'textarea',
                'note' => '支付宝收款码解码后的链接',
            ],
            'wxpay_url' => [
                'name' => '微信收款链接',
                'type' => 'textarea',
                'note' => '微信收款码解码后的链接',
            ],
            'qqpay_url' => [
                'name' => 'QQ收款链接',
                'type' => 'textarea',
                'note' => 'QQ收款码解码后的链接',
            ],
            'appid' => [
                'name' => '商户ID',
                'type' => 'input',
                'note' => '无需修改',
                'value' => '无限支付',
            ],
            'appkey' => [
                'name' => '商户密钥',
                'type' => 'input',
                'note' => '无需修改',
                'value' => '无限支付',
            ],
            'order_expire' => [
                'name' => '订单有效期(分钟)',
                'type' => 'input',
                'note' => '默认30分钟',
            ],
            'random_amount' => [
                'name' => '金额随机浮动',
                'type' => 'select',
                'options' => ['0'=>'关闭', '1'=>'开启(0.01-0.10元)'],
                'note' => '开启后金额会随机增加0.01-0.10元，防止重复匹配',
            ],
        ],
        'select' => null,
        'note' => '<p style="color:#e74c3c;font-weight:bold;font-size:16px;">码支付 - 微信/支付宝/QQ三合一</p>
<div style="background:#fff3cd;border:1px solid #ffc107;border-radius:6px;padding:12px;margin:10px 0;">
<p style="margin:0;color:#856404;font-weight:bold;">⚠️ 必填字段说明</p>
<p style="margin:5px 0 0 0;color:#856404;font-size:13px;">请配置对应支付方式的收款链接，否则无法正常收款</p>
</div>
<p style="margin-top:15px;">使用说明：</p>
<ol style="padding-left:20px;margin:10px 0;">
<li>配置对应支付方式的收款链接（收款码解码后的URL）</li>
<li>使用∞转发器扫码下方二维码自动导入配置</li>
<li>开启金额随机浮动可有效防止多订单并发问题</li>
</ol>
<div style="text-align:center;margin:20px 0;padding:20px;background:#f8f9fa;border-radius:10px;">
<p style="font-weight:bold;color:#333;margin-bottom:15px;">∞转发器 配置二维码</p>
<div id="forwarder_qrcode" style="display:flex;justify-content:center;">
<img id="qrcode_img" style="width:180px;height:180px;border-radius:8px;" />
</div>
<p style="font-size:12px;color:#666;margin-top:10px;">使用∞转发器扫码自动导入配置</p>
</div>
<div style="text-align:center;margin-top:15px;">
<a href="http://www.ge-bai.cn/∞" target="_blank" style="display:inline-block;padding:12px 30px;background:#409eff;color:#fff;text-decoration:none;border-radius:4px;font-weight:500;box-shadow:0 2px 4px rgba(64,158,255,.3);transition:all .3s;">下载 ∞转发器</a>
</div>
<script>
(function(){
var host = window.location.host;
var protocol = window.location.protocol;
var config = {
    site:protocol+"//"+host,
    pid:"index.php",
    key:"mepay",
    secret:"mepay_secure_2026_xfs"
};
var base64 = btoa(encodeURIComponent(JSON.stringify(config)).replace(/%([0-9A-F]{2})/g,function(match,p1){return String.fromCharCode("0x"+p1);}));
var img = document.getElementById("qrcode_img");
if(img) img.src = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data="+encodeURIComponent(base64);
})();
</script>',
        'bindwxmp' => false,
        'bindwxa' => false,
    ];

    static public function submit()
    {

        global $siteurl, $order, $channel, $conf, $DB;

        $pay_type = $order['typename'];
        $pay_url_key = $pay_type . '_url';
        $pay_url = $channel[$pay_url_key] ?? '';

        if (empty($pay_url)) {
            $type_names = ['alipay' => '支付宝', 'wxpay' => '微信', 'qqpay' => 'QQ'];
            return ['type' => 'error', 'msg' => '未配置' . ($type_names[$pay_type] ?? $pay_type) . '收款链接'];
        }

        $random_amount = isset($channel['random_amount']) ? intval($channel['random_amount']) : 1;

        if ($random_amount == 1) {
            $random_offset = mt_rand(1, 10) / 100;
            $new_money = round($order['realmoney'] + $random_offset, 2);
            $DB->update('order', ['realmoney' => $new_money], ['trade_no' => $order['trade_no']]);
            $order['realmoney'] = $new_money;
        }

        return ['type' => 'jump', 'url' => '/pay/qrcode/' . TRADE_NO . '/'];
    }

    static public function mapi()
    {
        global $siteurl, $order, $channel, $conf, $DB;

        $pay_type = $order['typename'];
        $pay_url_key = $pay_type . '_url';
        $pay_url = $channel[$pay_url_key] ?? '';

        if (empty($pay_url)) {
            $type_names = ['alipay' => '支付宝', 'wxpay' => '微信', 'qqpay' => 'QQ'];
            return ['type' => 'error', 'msg' => '未配置' . ($type_names[$pay_type] ?? $pay_type) . '收款链接'];
        }

        $random_amount = isset($channel['random_amount']) ? intval($channel['random_amount']) : 1;

        if ($random_amount == 1) {
            $random_offset = mt_rand(1, 10) / 100;
            $new_money = round($order['realmoney'] + $random_offset, 2);
            $DB->update('order', ['realmoney' => $new_money], ['trade_no' => $order['trade_no']]);
            $order['realmoney'] = $new_money;
        }

        return ['type' => 'qrcode', 'url' => $pay_url];
    }

    static public function alipay()
    {
        return self::submit();
    }

    static public function wxpay()
    {
        return self::submit();
    }

    static public function qqpay()
    {
        return self::submit();
    }

    static public function qrcode()
    {
        global $siteurl, $cdnpublic, $order, $channel, $conf, $sitename, $ordername;

        $pay_type = $order['typename'];
        $pay_url_key = $pay_type . '_url';
        $code_url = $channel[$pay_url_key] ?? '';

        // 如果对应类型的URL为空，尝试从其他字段获取
        if (empty($code_url)) {
            if (!empty($channel['alipay_url'])) $code_url = $channel['alipay_url'];
            elseif (!empty($channel['wxpay_url'])) $code_url = $channel['wxpay_url'];
            elseif (!empty($channel['qqpay_url'])) $code_url = $channel['qqpay_url'];
        }

        // 记录调试日志
        $log_dir = __DIR__ . '/../../data/logs';
        if (!is_dir($log_dir)) @mkdir($log_dir, 0755, true);
        $debug = date('Y-m-d H:i:s') . ' | qrcode | pay_type=' . $pay_type . ' | key=' . $pay_url_key . ' | code_url=' . substr($code_url, 0, 50) . ' | channel_keys=' . implode(',', array_keys($channel)) . ' | alipay_url=' . substr($channel['alipay_url'] ?? '', 0, 30) . ' | wxpay_url=' . substr($channel['wxpay_url'] ?? '', 0, 30) . ' | qqpay_url=' . substr($channel['qqpay_url'] ?? '', 0, 30) . "\n";
        @file_put_contents($log_dir . '/mepay_qrcode.log', $debug, FILE_APPEND);

        $type_config = [
            'alipay' => ['name' => '支付宝', 'icon' => '/assets/pay/icon/alipay-white.svg', 'bg' => 'bg-ali'],
            'wxpay' => ['name' => '微信', 'icon' => '/assets/pay/icon/wxpay-white.svg', 'bg' => 'bg-weixin'],
            'qqpay' => ['name' => 'QQ', 'icon' => '/assets/img/qq.png', 'bg' => 'bg-qq'],
        ];

        $config = $type_config[$pay_type] ?? $type_config['alipay'];

        include PAY_ROOT . 'inc/pay.page.php';
        exit;
    }

    static public function qrcodepc()
    {
        return self::qrcode();
    }

    static public function notify()
    {
        global $DB, $order, $channel, $conf;

        $raw_data = file_get_contents('php://input');
        $data = json_decode($raw_data, true);

        if (!$data || !isset($data['content'])) {
            return ['type' => 'html', 'data' => '{"code":0,"msg":"success"}'];
        }

        $content = json_decode($data['content'], true);
        if (!$content || !isset($content['msg'])) {
            return ['type' => 'html', 'data' => '{"code":0,"msg":"success"}'];
        }

        $msg = $content['msg'];
        $title = $content['title'] ?? '';
        $package = $content['package_name'] ?? '';

        $amount = self::_parseAmount($msg, $title);
        if ($amount <= 0) {
            return ['type' => 'html', 'data' => '{"code":0,"msg":"success"}'];
        }

        $pay_type = self::_detectPayType($msg, $title, $package);
        $type_id = self::_getTypeId($pay_type);

        try {
            $DB->beginTransaction();

            $order_row = $DB->getRow(
                "SELECT * FROM pre_order WHERE status=0 AND ABS(realmoney-?)<0.01 AND type=? ORDER BY addtime DESC LIMIT 1 FOR UPDATE",
                [$amount, $type_id]
            );

            if (!$order_row) {
                $order_row = $DB->getRow(
                    "SELECT * FROM pre_order WHERE status=0 AND ABS(realmoney-?)<0.01 ORDER BY addtime DESC LIMIT 1 FOR UPDATE",
                    [$amount]
                );
            }

            if (!$order_row) {
                $DB->rollBack();
                return ['type' => 'html', 'data' => '{"code":0,"msg":"success"}'];
            }

            $trade_no = $order_row['trade_no'];
            $api_trade_no = 'ME' . date('YmdHis') . mt_rand(1000, 9999);

            // 干扰其他相同金额的待支付订单，防止重复匹配
            $DB->exec(
                "UPDATE pre_order SET realmoney=realmoney+0.05 WHERE status=0 AND ABS(realmoney-?)<0.01 AND trade_no!=?",
                [$amount, $trade_no]
            );

            $DB->commit();

            // 获取完整订单信息（此时 status 仍为 0）
            $order = $DB->getRow("SELECT * FROM pre_order WHERE trade_no=?", [$trade_no]);
            $channel = \lib\Channel::get($order['channel']);

            // 处理订单（processNotify 内部自动更新 status=1、更新 api_trade_no、加钱、通知商户）
            processNotify($order, $api_trade_no);

            return ['type' => 'html', 'data' => '{"code":0,"msg":"success"}'];

        } catch (Exception $e) {
            $DB->rollBack();
            return ['type' => 'html', 'data' => '{"code":0,"msg":"success"}'];
        }
    }

    static public function return()
    {
        global $order, $conf;
        $url = creat_callback($order);
        return ['type' => 'return', 'url' => $url['return']];
    }

    static private function _parseAmount($msg, $title = '')
    {
        // 优先从title解析（支付宝金额在title里）
        if (preg_match('/收款(\d+\.?\d*)元/', $title, $matches)) {
            return round(floatval($matches[1]), 2);
        }
        if (preg_match('/[¥￥]\s*(\d+\.?\d*)/', $title, $matches)) {
            return round(floatval($matches[1]), 2);
        }
        if (preg_match('/[¥￥]\s*(\d+\.?\d*)/', $msg, $matches)) {
            return round(floatval($matches[1]), 2);
        }
        if (preg_match('/收款(\d+\.?\d*)元/', $msg, $matches)) {
            return round(floatval($matches[1]), 2);
        }
        if (preg_match('/(\d+\.\d{2})/', $title, $matches)) {
            return round(floatval($matches[1]), 2);
        }
        if (preg_match('/(\d+\.\d{2})/', $msg, $matches)) {
            return round(floatval($matches[1]), 2);
        }
        return 0;
    }

    static private function _detectPayType($msg, $title, $package)
    {
        if (strpos($msg, '支付宝') !== false || strpos($title, '支付宝') !== false) {
            return 'alipay';
        }
        if (strpos($msg, '微信') !== false || strpos($title, '微信') !== false) {
            return 'wxpay';
        }
        if (strpos($msg, 'QQ') !== false || strpos($msg, 'QQ钱包') !== false) {
            return 'qqpay';
        }
        if (strpos($package, 'alipay') !== false) {
            return 'alipay';
        }
        if (strpos($package, 'tencent.mm') !== false || strpos($package, 'wechat') !== false) {
            return 'wxpay';
        }
        if (strpos($package, 'qq') !== false || strpos($package, 'mqq') !== false) {
            return 'qqpay';
        }
        return 'alipay';
    }

    static private function _getTypeId($pay_type)
    {
        $ids = ['alipay' => 1, 'wxpay' => 2, 'qqpay' => 3];
        return $ids[$pay_type] ?? 1;
    }
}
