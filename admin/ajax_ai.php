<?php
include("../includes/common.php");
if($islogin==1){}else exit('{"code":401,"msg":"未登录"}');

$act = isset($_GET['act']) ? daddslashes($_GET['act']) : null;

if(!checkRefererHost()) exit('{"code":403,"msg":"非法请求"}');

@header('Content-Type: application/json; charset=UTF-8');

function getSystemDataContext($DB) {
    $thtime = date("Y-m-d") . ' 00:00:00';
    $yestime = date("Y-m-d", strtotime("-1 day")) . ' 00:00:00';
    $yesetime = date("Y-m-d", strtotime("-1 day")) . ' 23:59:59';
    $monthStart = date("Y-m-01") . ' 00:00:00';
    
    $context = [];
    
    $context['today'] = [
        'date' => date("Y-m-d"),
        'orders' => intval($DB->getColumn("SELECT count(*) from pre_order WHERE addtime>='$thtime'")),
        'success_orders' => intval($DB->getColumn("SELECT count(*) from pre_order WHERE status=1 AND addtime>='$thtime'")),
        'pending_orders' => intval($DB->getColumn("SELECT count(*) from pre_order WHERE status=0 AND addtime>='$thtime'")),
        'total_money' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) from pre_order WHERE status=1 AND addtime>='$thtime'")), 2),
        'profit' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(profitmoney),0) from pre_order WHERE status=1 AND addtime>='$thtime'")), 2),
        'new_users' => intval($DB->getColumn("SELECT count(*) from pre_user WHERE addtime>='$thtime'"))
    ];
    
    $context['yesterday'] = [
        'date' => date("Y-m-d", strtotime("-1 day")),
        'orders' => intval($DB->getColumn("SELECT count(*) from pre_order WHERE addtime>='$yestime' AND addtime<='$yesetime'")),
        'success_orders' => intval($DB->getColumn("SELECT count(*) from pre_order WHERE status=1 AND addtime>='$yestime' AND addtime<='$yesetime'")),
        'total_money' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) from pre_order WHERE status=1 AND addtime>='$yestime' AND addtime<='$yesetime'")), 2),
        'profit' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(profitmoney),0) from pre_order WHERE status=1 AND addtime>='$yestime' AND addtime<='$yesetime'")), 2)
    ];
    
    $context['month'] = [
        'month' => date("Y-m"),
        'orders' => intval($DB->getColumn("SELECT count(*) from pre_order WHERE addtime>='$monthStart'")),
        'success_orders' => intval($DB->getColumn("SELECT count(*) from pre_order WHERE status=1 AND addtime>='$monthStart'")),
        'total_money' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) from pre_order WHERE status=1 AND addtime>='$monthStart'")), 2),
        'profit' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(profitmoney),0) from pre_order WHERE status=1 AND addtime>='$monthStart'")), 2),
        'new_users' => intval($DB->getColumn("SELECT count(*) from pre_user WHERE addtime>='$monthStart'"))
    ];
    
    $context['total'] = [
        'all_orders' => intval($DB->getColumn("SELECT count(*) from pre_order")),
        'success_orders' => intval($DB->getColumn("SELECT count(*) from pre_order WHERE status=1")),
        'pending_orders' => intval($DB->getColumn("SELECT count(*) from pre_order WHERE status=0")),
        'total_money' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) from pre_order WHERE status=1")), 2),
        'total_profit' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(profitmoney),0) from pre_order WHERE status=1")), 2),
        'total_users' => intval($DB->getColumn("SELECT count(*) from pre_user")),
        'active_users' => intval($DB->getColumn("SELECT count(*) from pre_user WHERE status=1")),
        'user_balance' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_user")), 2)
    ];
    
    $context['settlement'] = [
        'pending_money' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_settle WHERE status=0")), 2),
        'success_money' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_settle WHERE status=1")), 2),
        'today_settle' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_settle WHERE status=1 AND addtime>='$thtime'")), 2),
        'pending_count' => intval($DB->getColumn("SELECT count(*) FROM pre_settle WHERE status=0"))
    ];
    
    $weeklyStartDate = date("Y-m-d", strtotime("-6 day"));
    $weeklyTrend = ['dates'=>[], 'orders'=>[], 'money'=>[], 'profit'=>[]];
    for($i=6; $i>=0; $i--){
        $weeklyTrend['dates'][] = date("m-d", strtotime("-{$i} day"));
    }
    $weeklyStats = $DB->getAll("SELECT DATE(addtime) as day, COUNT(*) as orders, IFNULL(SUM(realmoney),0) as money, IFNULL(SUM(profitmoney),0) as profit FROM pre_order WHERE status=1 AND addtime>='{$weeklyStartDate} 00:00:00' GROUP BY DATE(addtime) ORDER BY day ASC");
    $weeklyData = [];
    foreach($weeklyStats as $row){
        $weeklyData[$row['day']] = $row;
    }
    for($i=6; $i>=0; $i--){
        $day = date("Y-m-d", strtotime("-{$i} day"));
        if(isset($weeklyData[$day])){
            $weeklyTrend['orders'][] = intval($weeklyData[$day]['orders']);
            $weeklyTrend['money'][] = round(floatval($weeklyData[$day]['money']), 2);
            $weeklyTrend['profit'][] = round(floatval($weeklyData[$day]['profit']), 2);
        }else{
            $weeklyTrend['orders'][] = 0;
            $weeklyTrend['money'][] = 0;
            $weeklyTrend['profit'][] = 0;
        }
    }
    $context['weekly_trend'] = $weeklyTrend;
    
    $paytypeStats = [];
    $rs = $DB->getAll("SELECT t.showname, COUNT(o.trade_no) as cnt, IFNULL(SUM(o.realmoney),0) as money 
        FROM pre_type t 
        LEFT JOIN pre_order o ON t.id=o.type AND o.status=1 AND o.addtime>='$thtime' 
        WHERE t.status=1 
        GROUP BY t.id 
        ORDER BY money DESC");
    foreach($rs as $row){
        if($row['money'] > 0){
            $paytypeStats[] = ['name'=>$row['showname'], 'count'=>intval($row['cnt']), 'money'=>round(floatval($row['money']),2)];
        }
    }
    $context['today_paytype_stats'] = $paytypeStats;
    
    $topMerchants = [];
    $rs = $DB->getAll("SELECT u.uid, u.username, COUNT(o.trade_no) as order_count, SUM(o.realmoney) as total_money
        FROM pre_user u
        LEFT JOIN pre_order o ON u.uid=o.uid AND o.status=1 AND o.addtime>='$thtime'
        GROUP BY u.uid
        HAVING order_count > 0
        ORDER BY total_money DESC LIMIT 5");
    foreach($rs as $row){
        $topMerchants[] = ['uid'=>$row['uid'], 'username'=>$row['username']?:'用户'.$row['uid'], 'order_count'=>intval($row['order_count']), 'total_money'=>round(floatval($row['total_money']), 2)];
    }
    $context['top_merchants_today'] = $topMerchants;
    
    $serviceTableExists = $DB->getColumn("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='pre_service_users'");
    if($serviceTableExists){
        $context['service'] = [
            'total_users' => intval($DB->getColumn("SELECT count(*) from pre_service_users")),
            'today_users' => intval($DB->getColumn("SELECT count(*) from pre_service_users WHERE DATE(create_time)='".date("Y-m-d")."'")),
            'active_users' => intval($DB->getColumn("SELECT count(*) from pre_service_users WHERE last_active >= '".date("Y-m-d H:i:s", strtotime("-30 minutes"))."'")),
            'total_messages' => intval($DB->getColumn("SELECT count(*) from pre_service_messages")),
            'today_messages' => intval($DB->getColumn("SELECT count(*) from pre_service_messages WHERE DATE(send_time)='".date("Y-m-d")."'")),
            'unread_messages' => intval($DB->getColumn("SELECT count(*) from pre_service_messages WHERE sender_type='user' AND is_read=0"))
        ];
        
        $serviceTrend = [];
        $serviceMsgStats = $DB->getAll("SELECT DATE(send_time) as day, COUNT(*) as cnt FROM pre_service_messages WHERE send_time>='{$weeklyStartDate} 00:00:00' GROUP BY DATE(send_time) ORDER BY day ASC");
        $serviceMsgData = [];
        foreach($serviceMsgStats as $row){
            $serviceMsgData[$row['day']] = intval($row['cnt']);
        }
        for($i=6; $i>=0; $i--){
            $day = date("Y-m-d", strtotime("-{$i} day"));
            $serviceTrend[] = isset($serviceMsgData[$day]) ? $serviceMsgData[$day] : 0;
        }
        $context['service']['message_trend'] = $serviceTrend;
    }
    
    $pluginCount = intval($DB->getColumn("SELECT count(*) from pre_plugin"));
    $activePluginCount = intval($DB->getColumn("SELECT count(*) from pre_plugin WHERE status=1"));
    $context['plugins'] = [
        'total' => $pluginCount,
        'active' => $activePluginCount,
        'inactive' => $pluginCount - $activePluginCount
    ];
    
    $today = date("Y-m-d");
    $context['login_log'] = [
        'today_logins' => intval($DB->getColumn("SELECT count(*) from pre_log WHERE type='登录成功' AND DATE(date)='$today'")),
        'today_failed' => intval($DB->getColumn("SELECT count(*) from pre_log WHERE type='登录失败' AND DATE(date)='$today'")),
        'total_logins' => intval($DB->getColumn("SELECT count(*) from pre_log WHERE type='登录成功'")),
        'total_failed' => intval($DB->getColumn("SELECT count(*) from pre_log WHERE type='登录失败'"))
    ];
    
    $recentLogs = $DB->getAll("SELECT * FROM pre_log ORDER BY id DESC LIMIT 10");
    $context['login_log']['recent'] = [];
    foreach($recentLogs as $log){
        $context['login_log']['recent'][] = [
            'type' => $log['type'],
            'user' => $log['user'] ?? '-',
            'ip' => $log['ip'],
            'date' => $log['date'],
            'is_risk' => ($log['type'] == '登录失败')
        ];
    }
    
    $channelCount = intval($DB->getColumn("SELECT count(*) from pre_channel"));
    $activeChannelCount = intval($DB->getColumn("SELECT count(*) from pre_channel WHERE status=1"));
    $context['channel'] = [
        'total' => $channelCount,
        'active' => $activeChannelCount,
        'inactive' => $channelCount - $activeChannelCount
    ];
    
    $context['security'] = [
        'risk_ips' => intval($DB->getColumn("SELECT COUNT(DISTINCT ip) FROM pre_log WHERE type='登录失败' AND DATE(date)='$today'")),
        'suspicious_attempts' => intval($DB->getColumn("SELECT count(*) FROM pre_log WHERE type='登录失败' AND DATE(date)='$today'"))
    ];
    
    return $context;
}

class AIService {
    private static $providers = [
        'deepseek' => [
            'name' => 'DeepSeek',
            'default_model' => 'deepseek-chat',
            'models' => ['deepseek-chat', 'deepseek-coder'],
            'api_base' => 'https://api.deepseek.com',
            'key_name' => 'ai_apikey'
        ],
        'openai' => [
            'name' => 'OpenAI',
            'default_model' => 'gpt-4o-mini',
            'models' => ['gpt-4o', 'gpt-4o-mini', 'gpt-4-turbo', 'gpt-3.5-turbo'],
            'api_base' => 'https://api.openai.com',
            'key_name' => 'ai_openai_key'
        ],
        'claude' => [
            'name' => 'Claude (Anthropic)',
            'default_model' => 'claude-3-5-sonnet-20241022',
            'models' => ['claude-3-5-sonnet-20241022', 'claude-3-opus-20240229', 'claude-3-haiku-20240307'],
            'api_base' => 'https://api.anthropic.com',
            'key_name' => 'ai_claude_key'
        ],
        'wenxin' => [
            'name' => '文心一言 (百度)',
            'default_model' => 'ernie-4.0-8k',
            'models' => ['ernie-4.0-8k', 'ernie-3.5-8k', 'ernie-speed-8k'],
            'api_base' => 'https://aip.baidubce.com',
            'key_name' => 'ai_wenxin_key',
            'need_secret' => true
        ],
        'qwen' => [
            'name' => '通义千问 (阿里)',
            'default_model' => 'qwen-turbo',
            'models' => ['qwen-turbo', 'qwen-plus', 'qwen-max'],
            'api_base' => 'https://dashscope.aliyuncs.com',
            'key_name' => 'ai_qwen_key'
        ],
        'zhipu' => [
            'name' => '智谱AI (ChatGLM)',
            'default_model' => 'glm-4-flash',
            'models' => ['glm-4', 'glm-4-flash', 'glm-4-plus', 'glm-3-turbo'],
            'api_base' => 'https://open.bigmodel.cn',
            'key_name' => 'ai_zhipu_key'
        ],
        'kimi' => [
            'name' => 'Kimi (月之暗面)',
            'default_model' => 'moonshot-v1-8k',
            'models' => ['moonshot-v1-8k', 'moonshot-v1-32k', 'moonshot-v1-128k'],
            'api_base' => 'https://api.moonshot.cn',
            'key_name' => 'ai_kimi_key'
        ],
        'custom' => [
            'name' => '自定义接口',
            'default_model' => '',
            'models' => [],
            'api_base' => '',
            'key_name' => 'ai_custom_key',
            'is_custom' => true
        ]
    ];

    public static function getProviders() {
        return self::$providers;
    }

    public static function getProvider($provider) {
        return self::$providers[$provider] ?? null;
    }

    public static function call($provider, $messages, $model = null) {
        $config = self::$providers[$provider] ?? null;
        if (!$config) {
            return ['error' => '未知的AI提供商'];
        }

        $apiKey = getSetting($config['key_name'], true);
        if (empty($apiKey) && $provider !== 'custom') {
            return ['error' => '请先配置 ' . $config['name'] . ' 的 API 密钥'];
        }

        if ($provider === 'custom') {
            return self::callCustomAPI($messages, $model);
        }

        $model = $model ?: $config['default_model'];

        switch ($provider) {
            case 'deepseek':
                return self::callDeepSeek($apiKey, $messages, $model);
            case 'openai':
                return self::callOpenAI($apiKey, $messages, $model);
            case 'claude':
                return self::callClaude($apiKey, $messages, $model);
            case 'wenxin':
                return self::callWenxin($apiKey, $messages, $model);
            case 'qwen':
                return self::callQwen($apiKey, $messages, $model);
            case 'zhipu':
                return self::callZhipu($apiKey, $messages, $model);
            case 'kimi':
                return self::callKimi($apiKey, $messages, $model);
            default:
                return ['error' => '不支持的AI提供商'];
        }
    }

    private static function callDeepSeek($apiKey, $messages, $model) {
        $data = [
            'model' => $model,
            'messages' => $messages,
            'stream' => false
        ];
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.deepseek.com/chat/completions',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => '网络请求失败: ' . $error];
        }
        
        if ($httpCode != 200) {
            return ['error' => 'API返回错误，HTTP状态码: ' . $httpCode . '，响应: ' . $response];
        }
        
        $result = json_decode($response, true);
        if (!$result) {
            return ['error' => 'API返回数据解析失败'];
        }
        
        if (isset($result['error'])) {
            return ['error' => $result['error']['message'] ?? 'API错误'];
        }
        
        if (!isset($result['choices'][0]['message']['content'])) {
            return ['error' => 'API返回格式异常'];
        }
        
        return ['content' => $result['choices'][0]['message']['content']];
    }

    private static function callOpenAI($apiKey, $messages, $model) {
        $apiUrl = getSetting('ai_openai_url', true) ?: 'https://api.openai.com';
        
        $data = [
            'model' => $model,
            'messages' => $messages,
            'stream' => false
        ];
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => rtrim($apiUrl, '/') . '/v1/chat/completions',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => '网络请求失败: ' . $error];
        }
        
        if ($httpCode != 200) {
            return ['error' => 'API返回错误，HTTP状态码: ' . $httpCode . '，响应: ' . $response];
        }
        
        $result = json_decode($response, true);
        if (!$result) {
            return ['error' => 'API返回数据解析失败'];
        }
        
        if (isset($result['error'])) {
            return ['error' => $result['error']['message'] ?? 'API错误'];
        }
        
        if (!isset($result['choices'][0]['message']['content'])) {
            return ['error' => 'API返回格式异常'];
        }
        
        return ['content' => $result['choices'][0]['message']['content']];
    }

    private static function callClaude($apiKey, $messages, $model) {
        $systemPrompt = '';
        $chatMessages = [];
        
        foreach ($messages as $msg) {
            if ($msg['role'] === 'system') {
                $systemPrompt = $msg['content'];
            } else {
                $chatMessages[] = $msg;
            }
        }
        
        $data = [
            'model' => $model,
            'messages' => $chatMessages,
            'max_tokens' => 4096
        ];
        
        if ($systemPrompt) {
            $data['system'] = $systemPrompt;
        }
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.anthropic.com/v1/messages',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-api-key: ' . $apiKey,
                'anthropic-version: 2023-06-01'
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => '网络请求失败: ' . $error];
        }
        
        if ($httpCode != 200) {
            return ['error' => 'API返回错误，HTTP状态码: ' . $httpCode . '，响应: ' . $response];
        }
        
        $result = json_decode($response, true);
        if (!$result) {
            return ['error' => 'API返回数据解析失败'];
        }
        
        if (isset($result['error'])) {
            return ['error' => $result['error']['message'] ?? 'API错误'];
        }
        
        if (!isset($result['content'][0]['text'])) {
            return ['error' => 'API返回格式异常'];
        }
        
        return ['content' => $result['content'][0]['text']];
    }

    private static function callWenxin($apiKey, $messages, $model) {
        $secretKey = getSetting('ai_wenxin_secret', true);
        if (empty($secretKey)) {
            return ['error' => '请先配置文心一言的 Secret Key'];
        }
        
        $tokenUrl = 'https://aip.baidubce.com/oauth/2.0/token?grant_type=client_credentials&client_id=' . $apiKey . '&client_secret=' . $secretKey;
        $tokenResponse = get_curl($tokenUrl);
        $tokenData = json_decode($tokenResponse, true);
        
        if (!isset($tokenData['access_token'])) {
            return ['error' => '获取百度Access Token失败'];
        }
        
        $accessToken = $tokenData['access_token'];
        
        $modelMap = [
            'ernie-4.0-8k' => 'completions_pro',
            'ernie-3.5-8k' => 'completions',
            'ernie-speed-8k' => 'ernie_speed'
        ];
        
        $endpoint = $modelMap[$model] ?? 'completions';
        $apiUrl = 'https://aip.baidubce.com/rpc/2.0/ai_custom/v1/wenxinworkshop/chat/' . $endpoint . '?access_token=' . $accessToken;
        
        $chatMessages = [];
        foreach ($messages as $msg) {
            if ($msg['role'] !== 'system') {
                $chatMessages[] = [
                    'role' => $msg['role'] === 'assistant' ? 'assistant' : 'user',
                    'content' => $msg['content']
                ];
            }
        }
        
        $data = [
            'messages' => $chatMessages
        ];
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => '网络请求失败: ' . $error];
        }
        
        $result = json_decode($response, true);
        if (!$result) {
            return ['error' => 'API返回数据解析失败'];
        }
        
        if (isset($result['error_code'])) {
            return ['error' => $result['error_msg'] ?? 'API错误'];
        }
        
        if (!isset($result['result'])) {
            return ['error' => 'API返回格式异常'];
        }
        
        return ['content' => $result['result']];
    }

    private static function callQwen($apiKey, $messages, $model) {
        $chatMessages = [];
        foreach ($messages as $msg) {
            $chatMessages[] = [
                'role' => $msg['role'],
                'content' => $msg['content']
            ];
        }
        
        $data = [
            'model' => $model,
            'input' => [
                'messages' => $chatMessages
            ]
        ];
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://dashscope.aliyuncs.com/api/v1/services/aigc/text-generation/generation',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => '网络请求失败: ' . $error];
        }
        
        if ($httpCode != 200) {
            return ['error' => 'API返回错误，HTTP状态码: ' . $httpCode . '，响应: ' . $response];
        }
        
        $result = json_decode($response, true);
        if (!$result) {
            return ['error' => 'API返回数据解析失败'];
        }
        
        if (isset($result['code'])) {
            return ['error' => $result['message'] ?? 'API错误'];
        }
        
        if (!isset($result['output']['choices'][0]['message']['content'])) {
            return ['error' => 'API返回格式异常'];
        }
        
        return ['content' => $result['output']['choices'][0]['message']['content']];
    }

    private static function callZhipu($apiKey, $messages, $model) {
        $data = [
            'model' => $model,
            'messages' => $messages,
            'stream' => false
        ];
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://open.bigmodel.cn/api/paas/v4/chat/completions',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => '网络请求失败: ' . $error];
        }
        
        if ($httpCode != 200) {
            return ['error' => 'API返回错误，HTTP状态码: ' . $httpCode . '，响应: ' . $response];
        }
        
        $result = json_decode($response, true);
        if (!$result) {
            return ['error' => 'API返回数据解析失败'];
        }
        
        if (isset($result['error'])) {
            return ['error' => $result['error']['message'] ?? 'API错误'];
        }
        
        if (!isset($result['choices'][0]['message']['content'])) {
            return ['error' => 'API返回格式异常'];
        }
        
        return ['content' => $result['choices'][0]['message']['content']];
    }

    private static function callKimi($apiKey, $messages, $model) {
        $data = [
            'model' => $model,
            'messages' => $messages,
            'stream' => false
        ];
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.moonshot.cn/v1/chat/completions',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => '网络请求失败: ' . $error];
        }
        
        if ($httpCode != 200) {
            return ['error' => 'API返回错误，HTTP状态码: ' . $httpCode . '，响应: ' . $response];
        }
        
        $result = json_decode($response, true);
        if (!$result) {
            return ['error' => 'API返回数据解析失败'];
        }
        
        if (isset($result['error'])) {
            return ['error' => $result['error']['message'] ?? 'API错误'];
        }
        
        if (!isset($result['choices'][0]['message']['content'])) {
            return ['error' => 'API返回格式异常'];
        }
        
        return ['content' => $result['choices'][0]['message']['content']];
    }

    private static function callCustomAPI($messages, $model) {
        $apiKey = getSetting('ai_custom_key', true);
        $apiUrl = getSetting('ai_custom_url', true);
        $customModel = getSetting('ai_custom_model', true) ?: $model;
        $requestFormat = getSetting('ai_custom_format', true) ?: 'openai';
        
        if (empty($apiUrl)) {
            return ['error' => '请先配置自定义接口地址'];
        }
        
        if ($requestFormat === 'openai' || $requestFormat === '') {
            $data = [
                'model' => $customModel ?: 'gpt-3.5-turbo',
                'messages' => $messages,
                'stream' => false
            ];
            
            $headers = ['Content-Type: application/json'];
            if (!empty($apiKey)) {
                $headers[] = 'Authorization: Bearer ' . $apiKey;
            }
            
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_TIMEOUT => 60,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                return ['error' => '网络请求失败: ' . $error];
            }
            
            $result = json_decode($response, true);
            if (!$result) {
                return ['error' => 'API返回数据解析失败，响应: ' . $response];
            }
            
            if (isset($result['error'])) {
                return ['error' => $result['error']['message'] ?? 'API错误'];
            }
            
            if (isset($result['choices'][0]['message']['content'])) {
                return ['content' => $result['choices'][0]['message']['content']];
            }
            
            if (isset($result['result'])) {
                return ['content' => $result['result']];
            }
            
            if (isset($result['output'])) {
                if (is_string($result['output'])) {
                    return ['content' => $result['output']];
                }
                if (isset($result['output']['choices'][0]['message']['content'])) {
                    return ['content' => $result['output']['choices'][0]['message']['content']];
                }
            }
            
            return ['error' => 'API返回格式异常，无法解析响应内容'];
        }
        
        return ['error' => '不支持的请求格式'];
    }
}

function buildSystemPrompt($systemContext) {
    $systemPrompt = "你是这个支付系统的智能数据分析助手。以下是系统的实时数据，你已经拥有所有数据，可以直接回答用户问题，无需再请求数据。

# 系统实时数据（已获取）

## 今日数据 ({$systemContext['today']['date']})
- 订单总数: {$systemContext['today']['orders']} 笔
- 成功订单: {$systemContext['today']['success_orders']} 笔
- 待处理订单: {$systemContext['today']['pending_orders']} 笔
- 交易金额: ¥{$systemContext['today']['total_money']}
- 平台利润: ¥{$systemContext['today']['profit']}
- 新增商户: {$systemContext['today']['new_users']} 个

## 昨日数据 ({$systemContext['yesterday']['date']})
- 订单总数: {$systemContext['yesterday']['orders']} 笔
- 成功订单: {$systemContext['yesterday']['success_orders']} 笔
- 交易金额: ¥{$systemContext['yesterday']['total_money']}
- 平台利润: ¥{$systemContext['yesterday']['profit']}

## 本月数据 ({$systemContext['month']['month']})
- 订单总数: {$systemContext['month']['orders']} 笔
- 成功订单: {$systemContext['month']['success_orders']} 笔
- 交易金额: ¥{$systemContext['month']['total_money']}
- 平台利润: ¥{$systemContext['month']['profit']}
- 新增商户: {$systemContext['month']['new_users']} 个

## 累计数据
- 总订单数: {$systemContext['total']['all_orders']} 笔
- 成功订单: {$systemContext['total']['success_orders']} 笔
- 待处理订单: {$systemContext['total']['pending_orders']} 笔
- 累计交易额: ¥{$systemContext['total']['total_money']}
- 累计利润: ¥{$systemContext['total']['total_profit']}
- 商户总数: {$systemContext['total']['total_users']} 个
- 活跃商户: {$systemContext['total']['active_users']} 个
- 商户余额总计: ¥{$systemContext['total']['user_balance']}

## 结算数据
- 待结算金额: ¥{$systemContext['settlement']['pending_money']}
- 已结算金额: ¥{$systemContext['settlement']['success_money']}
- 今日结算: ¥{$systemContext['settlement']['today_settle']}
- 待处理结算: {$systemContext['settlement']['pending_count']} 笔

## 近7天趋势数据\n";
    
    for($i = 0; $i < count($systemContext['weekly_trend']['dates']); $i++){
        $systemPrompt .= "- {$systemContext['weekly_trend']['dates'][$i]}: 订单 {$systemContext['weekly_trend']['orders'][$i]} 笔, 金额 ¥{$systemContext['weekly_trend']['money'][$i]}, 利润 ¥{$systemContext['weekly_trend']['profit'][$i]}\n";
    }
    
    if(!empty($systemContext['today_paytype_stats'])){
        $systemPrompt .= "\n## 今日支付方式统计\n";
        foreach($systemContext['today_paytype_stats'] as $stat){
            $systemPrompt .= "- {$stat['name']}: {$stat['count']} 笔, ¥{$stat['money']}\n";
        }
    }
    
    if(!empty($systemContext['top_merchants_today'])){
        $systemPrompt .= "\n## 今日交易额TOP5商户\n";
        foreach($systemContext['top_merchants_today'] as $idx => $merchant){
            $systemPrompt .= ($idx+1) . ". {$merchant['username']}: {$merchant['order_count']} 笔, ¥{$merchant['total_money']}\n";
        }
    }
    
    if(!empty($systemContext['service'])){
        $systemPrompt .= "\n## 客服系统数据\n";
        $systemPrompt .= "- 累计咨询用户: {$systemContext['service']['total_users']} 人\n";
        $systemPrompt .= "- 今日咨询用户: {$systemContext['service']['today_users']} 人\n";
        $systemPrompt .= "- 当前在线用户: {$systemContext['service']['active_users']} 人（30分钟内活跃）\n";
        $systemPrompt .= "- 累计消息数: {$systemContext['service']['total_messages']} 条\n";
        $systemPrompt .= "- 今日消息数: {$systemContext['service']['today_messages']} 条\n";
        $systemPrompt .= "- 未读消息: {$systemContext['service']['unread_messages']} 条\n";
        if(!empty($systemContext['service']['message_trend'])){
            $systemPrompt .= "- 近7天消息趋势: " . implode(', ', $systemContext['service']['message_trend']) . " 条\n";
        }
    }
    
    $systemPrompt .= "\n## 系统配置数据\n";
    $systemPrompt .= "- 已安装插件: {$systemContext['plugins']['total']} 个（启用 {$systemContext['plugins']['active']} 个）\n";
    $systemPrompt .= "- 支付通道: {$systemContext['channel']['total']} 个（启用 {$systemContext['channel']['active']} 个）\n";
    
    $systemPrompt .= "\n## 登录与安全数据\n";
    $systemPrompt .= "- 今日登录成功: {$systemContext['login_log']['today_logins']} 次\n";
    $systemPrompt .= "- 今日登录失败: {$systemContext['login_log']['today_failed']} 次\n";
    $systemPrompt .= "- 累计登录成功: {$systemContext['login_log']['total_logins']} 次\n";
    $systemPrompt .= "- 累计登录失败: {$systemContext['login_log']['total_failed']} 次\n";
    $systemPrompt .= "- 今日风险IP数: {$systemContext['security']['risk_ips']} 个\n";
    $systemPrompt .= "- 今日可疑登录尝试: {$systemContext['security']['suspicious_attempts']} 次\n";
    
    if(!empty($systemContext['login_log']['recent'])){
        $systemPrompt .= "\n## 最近10条登录日志\n";
        foreach($systemContext['login_log']['recent'] as $log){
            $riskTag = $log['is_risk'] ? ' [风险]' : '';
            $systemPrompt .= "- {$log['date']}: {$log['type']} - 用户:{$log['user']}, IP:{$log['ip']}{$riskTag}\n";
        }
    }
    
    $systemPrompt .= "

# 回答要求
1. 你已经拥有以上所有实时数据，请直接基于这些数据回答用户问题
2. 不要说\"需要数据\"或\"请提供数据\"，因为数据已经提供给你了
3. 分析数据时请给出具体的数字和百分比
4. 如果用户问趋势，请对比不同日期的数据进行分析
5. 用专业但友好的语气回答，可以给出经营建议
6. 可以回答客服数据、插件信息、登录日志、安全风险等系统相关问题
7. 如果发现登录失败次数异常增多，请提醒管理员注意安全风险";
    
    return $systemPrompt;
}

switch($act){
    case 'save_config':
        global $CACHE;
        $provider = isset($_POST['ai_provider']) ? trim($_POST['ai_provider']) : 'deepseek';
        $model = isset($_POST['ai_model']) ? trim($_POST['ai_model']) : '';
        $adminEnable = isset($_POST['ai_admin_enable']) ? 1 : 0;
        $userEnable = isset($_POST['ai_user_enable']) ? 1 : 0;
        
        saveSetting('ai_provider', $provider);
        saveSetting('ai_model', $model);
        saveSetting('ai_admin_enable', $adminEnable);
        saveSetting('ai_user_enable', $userEnable);
        
        $config = AIService::getProvider($provider);
        if ($config && isset($config['key_name'])) {
            $apiKey = isset($_POST[$config['key_name']]) ? trim($_POST[$config['key_name']]) : '';
            saveSetting($config['key_name'], $apiKey);
        }
        
        if ($provider === 'openai') {
            $openaiUrl = isset($_POST['ai_openai_url']) ? trim($_POST['ai_openai_url']) : '';
            saveSetting('ai_openai_url', $openaiUrl);
        }
        
        if ($provider === 'wenxin') {
            $wenxinSecret = isset($_POST['ai_wenxin_secret']) ? trim($_POST['ai_wenxin_secret']) : '';
            saveSetting('ai_wenxin_secret', $wenxinSecret);
        }
        
        if ($provider === 'custom') {
            $customUrl = isset($_POST['ai_custom_url']) ? trim($_POST['ai_custom_url']) : '';
            $customModel = isset($_POST['ai_custom_model']) ? trim($_POST['ai_custom_model']) : '';
            $customFormat = isset($_POST['ai_custom_format']) ? trim($_POST['ai_custom_format']) : 'openai';
            saveSetting('ai_custom_url', $customUrl);
            saveSetting('ai_custom_model', $customModel);
            saveSetting('ai_custom_format', $customFormat);
        }
        
        $CACHE->update();
        exit(json_encode(['code' => 0, 'msg' => '保存成功']));
        break;
        
    case 'get_config':
        $adminEnable = getSetting('ai_admin_enable', true);
        
        $provider = getSetting('ai_provider', true) ?: 'deepseek';
        $model = getSetting('ai_model', true) ?: '';
        $config = AIService::getProvider($provider);
        
        $data = [
            'provider' => $provider,
            'model' => $model,
            'providers' => AIService::getProviders()
        ];
        
        if ($config) {
            $data['api_key'] = getSetting($config['key_name'], true) ?: '';
            if ($provider === 'openai') {
                $data['openai_url'] = getSetting('ai_openai_url', true) ?: '';
            }
            if ($provider === 'wenxin') {
                $data['wenxin_secret'] = getSetting('ai_wenxin_secret', true) ?: '';
            }
            if ($provider === 'custom') {
                $data['custom_url'] = getSetting('ai_custom_url', true) ?: '';
                $data['custom_model'] = getSetting('ai_custom_model', true) ?: '';
                $data['custom_format'] = getSetting('ai_custom_format', true) ?: 'openai';
            }
        }
        
        if (!$adminEnable) {
            $data['enable'] = 0;
        } else {
            $enable = !empty($data['api_key']) ? 1 : 0;
            $data['enable'] = $enable;
        }
        
        exit(json_encode(['code' => 0, 'data' => $data]));
        break;
        
    case 'debug_data':
        $systemContext = getSystemDataContext($DB);
        exit(json_encode(['code' => 0, 'data' => $systemContext], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        break;
        
    case 'test':
        $provider = getSetting('ai_provider', true) ?: 'deepseek';
        $model = getSetting('ai_model', true) ?: '';
        
        $config = AIService::getProvider($provider);
        if (!$config) {
            exit(json_encode(['code' => -1, 'msg' => '未知的AI提供商']));
        }
        
        $apiKey = getSetting($config['key_name'], true);
        if (empty($apiKey) && $provider !== 'custom') {
            exit(json_encode(['code' => -1, 'msg' => '请先配置 ' . $config['name'] . ' 的 API 密钥']));
        }
        
        $question = isset($_POST['question']) ? trim($_POST['question']) : '你好';
        
        $messages = [
            ['role' => 'system', 'content' => '你是一个友好的AI助手，请简洁地回答用户的问题。'],
            ['role' => 'user', 'content' => $question]
        ];
        
        $result = AIService::call($provider, $messages, $model);
        
        if (isset($result['error'])) {
            exit(json_encode(['code' => -1, 'msg' => $result['error']]));
        }
        
        exit(json_encode(['code' => 0, 'data' => $result]));
        break;
        
    case 'chat':
        $provider = getSetting('ai_provider', true) ?: 'deepseek';
        $model = getSetting('ai_model', true) ?: '';
        
        $config = AIService::getProvider($provider);
        if (!$config) {
            exit(json_encode(['code' => -1, 'msg' => '未知的AI提供商']));
        }
        
        $apiKey = getSetting($config['key_name'], true);
        if (empty($apiKey) && $provider !== 'custom') {
            exit(json_encode(['code' => -1, 'msg' => 'AI助手未配置，请先在系统设置中配置 API 密钥']));
        }
        
        $message = isset($_POST['message']) ? trim($_POST['message']) : '';
        if (empty($message)) {
            exit(json_encode(['code' => -1, 'msg' => '请输入问题']));
        }
        
        $systemContext = getSystemDataContext($DB);
        $systemPrompt = buildSystemPrompt($systemContext);
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $message]
        ];
        
        $result = AIService::call($provider, $messages, $model);
        
        if (isset($result['error'])) {
            exit(json_encode(['code' => -1, 'msg' => $result['error']]));
        }
        
        exit(json_encode(['code' => 0, 'data' => $result]));
        break;
        
    case 'get_providers':
        exit(json_encode(['code' => 0, 'data' => AIService::getProviders()]));
        break;
        
    default:
        exit(json_encode(['code' => -1, 'msg' => '未知操作']));
}
