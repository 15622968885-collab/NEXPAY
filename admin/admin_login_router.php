<?php
/**
 * 管理员登录动态路由
 * 用于处理自定义登录路径的访问
 */

$verifycode = 1;
$login_limit_count = 5;
$login_limit_file = '@login.lock';

if(!function_exists("imagecreate") || !file_exists('code.php'))$verifycode=0;
include("../includes/common.php");

$admin_login_path_enabled = isset($conf['admin_login_path_enabled']) ? $conf['admin_login_path_enabled'] : '0';
$admin_login_path = isset($conf['admin_login_path']) ? trim($conf['admin_login_path']) : '';

if($admin_login_path_enabled != '1' || empty($admin_login_path)){
    http_response_code(404);
    echo '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>404 Not Found</title>
    <style>
        body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;background:#f0f2f5;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0}
        .container{text-align:center;padding:40px;background:#fff;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.1);max-width:400px}
        h1{color:#ff4d4f;font-size:72px;margin:0 0 10px}
        h2{color:#333;font-size:24px;margin:0 0 20px}
        p{color:#666;margin:0}
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <h2>页面不存在</h2>
        <p>您访问的页面不存在或已被移除</p>
    </div>
</body>
</html>';
    exit;
}

$request_uri = $_SERVER['REQUEST_URI'];
$path_match = false;

if(isset($_GET['path'])){
    $request_path = $_GET['path'];
    if($request_path === $admin_login_path){
        $path_match = true;
    }
}

if(!$path_match){
    if(preg_match('/\/' . preg_quote($admin_login_path, '/') . '(\.php)?/i', $request_uri)){
        $path_match = true;
    }
}

if(!$path_match){
    $clientip_check = real_ip($conf['ip_type'] ?? 2);
    $DB->insert('log', [
        'uid' => 0, 
        'type' => '非法访问登录路由', 
        'date' => 'NOW()', 
        'ip' => $clientip_check,
        'data' => '请求URI: ' . substr($request_uri, 0, 200)
    ]);
    http_response_code(404);
    echo '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>404 Not Found</title>
    <style>
        body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;background:#f0f2f5;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0}
        .container{text-align:center;padding:40px;background:#fff;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.1);max-width:400px}
        h1{color:#ff4d4f;font-size:72px;margin:0 0 10px}
        h2{color:#333;font-size:24px;margin:0 0 20px}
        p{color:#666;margin:0}
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <h2>页面不存在</h2>
        <p>您访问的页面不存在或已被移除</p>
    </div>
</body>
</html>';
    exit;
}

$_GET['path'] = $admin_login_path;

include dirname(__FILE__) . '/login.php';
