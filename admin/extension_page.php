<?php
include("../includes/common.php");

if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

if(!function_exists('isPluginEnabled')){
    function isPluginEnabled($identifier){
        $data_file = ROOT . 'plugins_extension/' . $identifier . '/.data.json';
        if(is_file($data_file)){
            $data = json_decode(file_get_contents($data_file), true);
            return isset($data['enabled']) ? (bool)$data['enabled'] : false;
        }
        return false;
    }
}

$plugin = daddslashes($_GET['plugin'] ?? '');

if(empty($plugin)){
    exit('<script>alert("插件标识符不能为空");history.back();</script>');
}

$plugin_dir = ROOT . 'plugins_extension/' . $plugin . '/';
$config_file = $plugin_dir . 'plugin.json';

if(!is_file($config_file)){
    exit('<script>alert("插件不存在");history.back();</script>');
}

$plugin_config = json_decode(file_get_contents($config_file), true);

if(!isPluginEnabled($plugin)){
    exit('<script>alert("插件已禁用，请先启用插件后再进行管理操作。");history.back();</script>');
}

if(empty($plugin_config['admin_page']) || !is_file($plugin_dir . $plugin_config['admin_page'])){
    exit('<script>alert("该插件没有管理页面");history.back();</script>');
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    include $plugin_dir . $plugin_config['admin_page'];
    exit();
}

$title = $plugin_config['name'] . ' - 插件配置';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="../assets/iframe/libs/layui/css/layui.css">
    <style>
        body { background: #f5f7fa; margin: 0; padding: 0; }
        .ant-message{position:fixed;top:8px;left:0;right:0;z-index:9999999999;pointer-events:none;font-size:14px;text-align:center;}
        .ant-message-notice{display:inline-block;padding:10px 16px;background:#fff;border-radius:2px;box-shadow:0 3px 6px -4px rgba(0, 0, 0, 0.12), 0 6px 16px 0 rgba(0, 0, 0, 0.08), 0 9px 28px 8px rgba(0, 0, 0, 0.05);pointer-events:all;}
        .ant-message-custom-content{display:flex;align-items:center;}
        .ant-message-success .anticon{color:#52c41a;}
        .ant-message-error .anticon{color:#ff4d4f;}
        .ant-message-warning .anticon{color:#faad14;}
        .ant-message-info .anticon,.ant-message-loading .anticon{color:#1890ff;}
        .ant-message .anticon{margin-right:8px;font-size:16px;}
    </style>
    <script src="../assets/iframe/libs/layui/layui.js"></script>
    <script>
    function showMessage(message, type, duration, callback) {
        type = type || 'info';
        duration = duration || 3000;
        var id = 'ant-message-' + Date.now();
        var iconHtml = '';
        if(type == 'success'){
            iconHtml = '<svg viewBox="0 0 1024 1024" width="16" height="16" fill="#52c41a"><path d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448 448-200.6 448-448S759.4 64 512 64zm193.5 278.6l-210.6 292c-12.7 17.7-39 17.7-51.7 0L318.5 484.9c-3.8-5.3 0-12.7 6.5-12.7h46.9c10.3 0 19.9 5 25.9 13.3l71.2 98.8 157.2-218c6-8.4 15.7-13.3 25.9-13.3H699c6.5 0 10.3 7.4 6.5 12.7z"/></svg>';
        }else if(type == 'warning'){
            iconHtml = '<svg viewBox="0 0 1024 1024" width="16" height="16" fill="#faad14"><path d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448 448-200.6 448-448S759.4 64 512 64zm-32 232c0-4.4 3.6-8 8-8h48c4.4 0 8 3.6 8 8v272c0 4.4-3.6 8-8 8h-48c-4.4 0-8-3.6-8-8V296zm32 440a48.01 48.01 0 010-96 48.01 48.01 0 010 96z"/></svg>';
        }else if(type == 'error'){
            iconHtml = '<svg viewBox="0 0 1024 1024" width="16" height="16" fill="#ff4d4f"><path d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448 448-200.6 448-448S759.4 64 512 64zm165.4 618.2l-66-.3L512 563.4l-99.4 118.5-66.1.3c-4.4 0-8-3.5-8-8 0-1.9.7-3.7 1.9-5.2l130.1-155L340.5 359a8.32 8.32 0 01-1.9-5.2c0-4.4 3.6-8 8-8l66.1.3L512 464.6l99.4-118.5 66-.3c4.4 0 8 3.5 8 8 0 1.9-.7 3.7-1.9 5.2L553.5 514l130 155c1.2 1.5 1.9 3.3 1.9 5.2 0 4.4-3.6 8-8 8z"/></svg>';
        }else{
            iconHtml = '<svg viewBox="0 0 1024 1024" width="16" height="16" fill="#1890ff"><path d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448 448-200.6 448-448S759.4 64 512 64zm32 664c0 4.4-3.6 8-8 8h-48c-4.4 0-8-3.6-8-8V456c0-4.4 3.6-8 8-8h48c4.4 0 8 3.6 8 8v272zm-32-344a48.01 48.01 0 010-96 48.01 48.01 0 010 96z"/></svg>';
        }
        var messageHtml = '<div id="' + id + '" class="ant-message" style="opacity:0;transform:translateY(-100%);transition:all .3s;"><div class="ant-message-notice"><div class="ant-message-notice-content"><div class="ant-message-custom-content ant-message-' + type + '"><span class="anticon">' + iconHtml + '</span><span>' + message + '</span></div></div></div></div>';
        document.body.insertAdjacentHTML('beforeend', messageHtml);
        setTimeout(function(){
            document.getElementById(id).style.opacity = '1';
            document.getElementById(id).style.transform = 'translateY(0)';
        }, 10);
        if(duration > 0){
            setTimeout(function(){
                closeMessage(id, callback);
            }, duration);
        }
    }
    function closeMessage(id, callback){
        var el = document.getElementById(id);
        if(el){
            el.style.opacity = '0';
            el.style.transform = 'translateY(-100%)';
            setTimeout(function(){
                el.remove();
                if(callback) callback();
            }, 300);
        }
    }
    </script>
</head>
<body>
<?php include $plugin_dir . $plugin_config['admin_page']; ?>
</body>
</html>
