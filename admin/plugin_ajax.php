<?php
include("../includes/common.php");
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$act=isset($_GET['act'])?daddslashes($_GET['act']):null;

if(!checkRefererHost())exit('{"code":403}');

@header('Content-Type: application/json; charset=UTF-8');

$plugin_dir = ROOT . 'plugins_extension/';

function getPluginDataFile($identifier){
    global $plugin_dir;
    return $plugin_dir . $identifier . '/.data.json';
}

function getPluginLocalData($identifier){
    $file = getPluginDataFile($identifier);
    if(is_file($file)){
        $data = json_decode(file_get_contents($file), true);
        return is_array($data) ? $data : [];
    }
    return [];
}

function savePluginLocalData($identifier, $data){
    $file = getPluginDataFile($identifier);
    $dir = dirname($file);
    if(!is_dir($dir)) @mkdir($dir, 0755, true);
    return file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
}

function getPluginStatus($identifier){
    $data = getPluginLocalData($identifier);
    return isset($data['enabled']) ? (bool)$data['enabled'] : false;
}

function setPluginStatus($identifier, $enabled){
    $data = getPluginLocalData($identifier);
    $data['enabled'] = (bool)$enabled;
    $data['updated_at'] = date('Y-m-d H:i:s');
    return savePluginLocalData($identifier, $data);
}

function getPluginConfigData($identifier){
    $data = getPluginLocalData($identifier);
    return isset($data['config']) ? $data['config'] : [];
}

function setPluginConfigData($identifier, $config){
    $data = getPluginLocalData($identifier);
    $data['config'] = $config;
    $data['updated_at'] = date('Y-m-d H:i:s');
    return savePluginLocalData($identifier, $data);
}

function deletePluginData($identifier){
    $file = getPluginDataFile($identifier);
    if(is_file($file)) @unlink($file);
    return true;
}

function getPluginConfigFile($identifier){
    global $plugin_dir;
    $config_file = $plugin_dir . $identifier . '/plugin.json';
    if(is_file($config_file)){
        return json_decode(file_get_contents($config_file), true);
    }
    return false;
}

function rrmdir($dir) {
    if (is_dir($dir)) {
        $objects = scandir($dir);
        foreach ($objects as $object) {
            if ($object != "." && $object != "..") {
                if (is_dir($dir . "/" . $object))
                    rrmdir($dir . "/" . $object);
                else
                    unlink($dir . "/" . $object);
            }
        }
        rmdir($dir);
    }
}

switch($act){

case 'toggle':
    $identifier = daddslashes($_POST['identifier'] ?? '');
    $enable = intval($_POST['enable'] ?? 0);

    if(empty($identifier)){
        exit('{"code":-1,"msg":"插件标识符不能为空"}');
    }

    $config = getPluginConfigFile($identifier);
    if(!$config){
        exit('{"code":-1,"msg":"插件不存在"}');
    }

    if($enable){
        if(!empty($config['install']) && is_file($plugin_dir . $identifier . '/' . $config['install'])){
            try {
                include $plugin_dir . $identifier . '/' . $config['install'];
            } catch(Exception $e) {
                exit('{"code":-1,"msg":"安装脚本执行失败：' . $e->getMessage() . '"}');
            }
        }
    }

    setPluginStatus($identifier, $enable);

    exit('{"code":0,"msg":"'.($enable ? '插件已启用' : '插件已禁用').'"}');

break;

case 'delete':
    $identifier = daddslashes($_POST['identifier'] ?? '');

    if(empty($identifier)){
        exit('{"code":-1,"msg":"插件标识符不能为空"}');
    }

    $config = getPluginConfigFile($identifier);
    if(!$config){
        exit('{"code":-1,"msg":"插件不存在"}');
    }

    deletePluginData($identifier);

    if(!empty($config['uninstall']) && is_file($plugin_dir . $identifier . '/' . $config['uninstall'])){
        try {
            include $plugin_dir . $identifier . '/' . $config['uninstall'];
        } catch(Exception $e) {

        }
    }

    $plugin_path = $plugin_dir . $identifier;
    if(is_dir($plugin_path)){
        rrmdir($plugin_path);
    }

    exit('{"code":0,"msg":"插件已删除"}');

break;

case 'config':
    $identifier = daddslashes($_POST['identifier'] ?? '');

    if(empty($identifier)){
        exit('{"code":-1,"msg":"插件标识符不能为空"}');
    }

    $config = getPluginConfigFile($identifier);
    if(!$config){
        exit('{"code":-1,"msg":"插件不存在"}');
    }

    $config_data = [];

    if(!empty($config['config']['settings'])){
        foreach($config['config']['settings'] as $setting){
            $key = $setting['key'];
            $config_data[$key] = $_POST[$key] ?? ($setting['default'] ?? '');
        }
    }

    setPluginConfigData($identifier, $config_data);
    exit('{"code":0,"msg":"配置已保存"}');

break;

case 'get_config':
    $identifier = daddslashes($_GET['identifier'] ?? '');

    if(empty($identifier)){
        exit('{"code":-1,"msg":"插件标识符不能为空"}');
    }

    $saved_config = getPluginConfigData($identifier);

    exit('{"code":0,"data":' . json_encode($saved_config) . '}');

break;

case 'test_api':
    $identifier = daddslashes($_POST['identifier'] ?? '');
    $api_url = trim(daddslashes($_POST['api_url'] ?? ''));

    if(empty($api_url)){
        exit('{"code":-1,"msg":"API地址不能为空"}');
    }

    $test_url = rtrim($api_url, '/') . '/plugin.php?name=' . $identifier . '&route=merchant/check_login';

    $start_time = microtime(true);
    $response = @get_curl($test_url);
    $end_time = microtime(true);
    $time_ms = round(($end_time - $start_time) * 1000, 2);

    if($response !== false){
        $result = json_decode($response, true);
        if(isset($result['code'])){
            exit(json_encode([
                'code' => 0,
                'msg' => '连接成功',
                'data' => [
                    'status' => 'success',
                    'response_code' => intval($result['code']),
                    'response_msg' => $result['msg'] ?? '',
                    'time_ms' => $time_ms,
                    'url' => $test_url
                ]
            ], JSON_UNESCAPED_UNICODE));
        } else {
            exit(json_encode([
                'code' => 0,
                'msg' => '连接成功但响应格式异常',
                'data' => [
                    'status' => 'warning',
                    'raw_response' => mb_substr($response, 0, 200),
                    'time_ms' => $time_ms
                ]
            ], JSON_UNESCAPED_UNICODE));
        }
    } else {
        exit(json_encode([
            'code' => -1,
            'msg' => '连接失败，请检查域名是否正确且服务器可访问',
            'data' => [
                'status' => 'error',
                'url' => $test_url
            ]
        ], JSON_UNESCAPED_UNICODE));
    }

break;

case 'list':
    $plugins = [];

    if(is_dir($plugin_dir)){
        $dirs = scandir($plugin_dir);
        foreach($dirs as $dir){
            if($dir == '.' || $dir == '..' || $dir == '.gitkeep' || $dir == '.gitignore') continue;
            if(strpos($dir, '.') === 0) continue;

            $config_file = $plugin_dir . $dir . '/plugin.json';
            if(is_file($config_file)){
                $config = json_decode(file_get_contents($config_file), true);
                if($config){
                    $config['path'] = $dir;
                    $config['enabled'] = getPluginStatus($config['identifier']);
                    $config['installed'] = true;
                    $config['saved_config'] = getPluginConfigData($config['identifier']);
                    $plugins[] = $config;
                }
            }
        }
    }

    exit('{"code":0,"data":' . json_encode($plugins, JSON_UNESCAPED_UNICODE) . '}');

break;

default:
    exit('{"code":-4,"msg":"No Act"}');
break;
}
