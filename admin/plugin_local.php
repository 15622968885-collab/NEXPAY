<?php
define('IN_ADMIN', true);
include("../includes/common.php");
$title = '插件管理';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$plugin_dir = ROOT . 'plugins_extension/';
$pay_plugin_dir = ROOT . 'plugins/';
$plugins = [];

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

function getPluginStatus($identifier){
    $data = getPluginLocalData($identifier);
    return isset($data['enabled']) ? (bool)$data['enabled'] : false;
}

function getPluginConfigData($identifier){
    $data = getPluginLocalData($identifier);
    return isset($data['config']) ? $data['config'] : [];
}

if(is_dir($plugin_dir)){
    $dirs = scandir($plugin_dir);
    foreach($dirs as $dir){
        if($dir == '.' || $dir == '..' || $dir == '.gitkeep' || $dir == '.gitignore') continue;
        if(strpos($dir, '.') === 0) continue;

        $plugin_path = $plugin_dir . $dir . '/';
        $config_file = $plugin_path . 'plugin.json';

        if(is_file($config_file)){
            $config = json_decode(file_get_contents($config_file), true);
            if($config){
                $config['path'] = $dir;

                $icon = $config['icon'] ?? '';
                if(strpos($icon, 'http://') === 0 || strpos($icon, 'https://') === 0){
                    $config['icon_path'] = $icon;
                } elseif(strpos($icon, 'data:') === 0){
                    $config['icon_path'] = $icon;
                } elseif(!empty($icon)){
                    $icon_file = $plugin_path . $icon;
                    if(is_file($icon_file)){
                        $img_info = @getimagesize($icon_file);
                        $img_mime = $img_info ? $img_info['mime'] : 'image/png';
                        $img_base64 = base64_encode(file_get_contents($icon_file));
                        $config['icon_path'] = 'data:' . $img_mime . ';base64,' . $img_base64;
                    } else {
                        $config['icon_path'] = '';
                    }
                } else {
                    $config['icon_path'] = '';
                }

                $config['enabled'] = getPluginStatus($config['identifier']);
                $config['installed'] = true;
                $config['plugin_type'] = 'extension';
                $config['saved_config'] = getPluginConfigData($config['identifier']);

                $plugins[] = $config;
            }
        }
    }
}

if(is_dir($pay_plugin_dir)){
    $dirs = scandir($pay_plugin_dir);
    foreach($dirs as $dir){
        if($dir == '.' || $dir == '..') continue;
        if(strpos($dir, '.') === 0) continue;
        
        $plugin_file = $pay_plugin_dir . $dir . '/' . $dir . '_plugin.php';
        if(is_file($plugin_file)){
            $config = \lib\Plugin::getConfig($dir);
            if($config){
                $plugins[] = [
                    'identifier' => $dir,
                    'name' => $config['showname'] ?? $dir,
                    'version' => '1.0.0',
                    'description' => '支付插件 - ' . ($config['showname'] ?? $dir),
                    'author' => $config['author'] ?? '未知',
                    'type' => 'payment',
                    'plugin_type' => 'payment',
                    'path' => $dir,
                    'icon_path' => '',
                    'enabled' => \lib\Plugin::isEnabled($dir),
                    'installed' => true,
                    'types' => implode(',', $config['types'] ?? []),
                    'transtypes' => implode(',', $config['transtypes'] ?? []),
                    'saved_config' => []
                ];
            }
        }
    }
}
?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css">
    <style>
        .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;}
        .page-title{font-size:18px;font-weight:600;color:var(--text-primary);display:flex;align-items:center;gap:8px;}
        .page-title i{color:var(--primary-color);}
        
        .stat-row{display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-bottom:20px;}
        .stat-box{background:var(--white);border-radius:10px;padding:20px;display:flex;align-items:center;gap:14px;border:1px solid var(--border-lighter);}
        .stat-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;}
        .stat-icon.blue{background:rgba(64,158,255,0.1);color:#409EFF;}
        .stat-icon.green{background:rgba(103,194,58,0.1);color:#67C23A;}
        .stat-icon.orange{background:rgba(230,162,60,0.1);color:#E6A23C;}
        .stat-icon.red{background:rgba(245,108,108,0.1);color:#F56C6C;}
        .stat-icon.purple{background:rgba(128,0,128,0.1);color:#800080;}
        .stat-text h4{font-size:24px;font-weight:600;color:var(--text-primary);margin:0;}
        .stat-text p{font-size:12px;color:var(--text-secondary);margin:4px 0 0 0;}
        
        .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;}
        .filter-btns{display:flex;gap:10px;}
        .filter-btn{padding:6px 16px;border:1px solid var(--border-color);background:var(--white);border-radius:6px;font-size:13px;color:var(--text-regular);cursor:pointer;transition:all 0.2s;}
        .filter-btn:hover,.filter-btn.active{border-color:var(--primary-color);color:var(--primary-color);background:rgba(64,158,255,0.1);}
        
        .plugin-list{background:var(--white);border-radius:10px;border:1px solid var(--border-lighter);overflow:hidden;}
        .plugin-item{display:flex;align-items:center;padding:16px 20px;border-bottom:1px solid var(--border-lighter);transition:background 0.2s;}
        .plugin-item:hover{background:var(--fill-blank);}
        .plugin-item:last-child{border-bottom:none;}
        .plugin-icon{width:48px;height:48px;border-radius:10px;overflow:hidden;flex-shrink:0;margin-right:16px;background:linear-gradient(135deg,#409EFF,#66b1ff);display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;font-weight:600;}
        .plugin-icon.payment{background:linear-gradient(135deg,#800080,#9932CC);}
        .plugin-icon img{width:100%;height:100%;object-fit:cover;}
        .plugin-info{flex:1;min-width:0;}
        .plugin-title{display:flex;align-items:center;gap:8px;margin-bottom:4px;}
        .plugin-title span{font-size:15px;font-weight:600;color:var(--text-primary);}
        .plugin-title .tag{font-size:11px;padding:2px 8px;border-radius:4px;font-weight:400;}
        .tag-type{background:var(--fill-blank);color:var(--text-secondary);}
        .tag-payment{background:rgba(128,0,128,0.1);color:#800080;}
        .tag-extension{background:rgba(64,158,255,0.1);color:#409EFF;}
        .tag-pro{background:var(--primary-color);color:#fff;}
        .tag-enabled{background:rgba(103,194,58,0.1);color:#67C23A;}
        .tag-disabled{background:rgba(230,162,60,0.1);color:#E6A23C;}
        .plugin-desc{font-size:13px;color:var(--text-secondary);line-height:1.5;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
        .plugin-meta{display:flex;gap:16px;margin-top:6px;font-size:12px;color:var(--text-placeholder);}
        .plugin-actions{display:flex;gap:8px;flex-shrink:0;margin-left:16px;}
        .btn-sm{padding:5px 14px;border-radius:5px;font-size:12px;cursor:pointer;transition:all 0.2s;border:1px solid;}
        .btn-enable{background:rgba(103,194,58,0.1);color:#67C23A;border-color:rgba(103,194,58,0.3);}
        .btn-enable:hover{background:#67C23A;color:#fff;}
        .btn-disable{background:rgba(230,162,60,0.1);color:#E6A23C;border-color:rgba(230,162,60,0.3);}
        .btn-disable:hover{background:#E6A23C;color:#fff;}
        .btn-manage{background:rgba(64,158,255,0.1);color:#409EFF;border-color:rgba(64,158,255,0.3);}
        .btn-manage:hover{background:#409EFF;color:#fff;}
        .btn-delete{background:rgba(245,108,108,0.1);color:#F56C6C;border-color:rgba(245,108,108,0.3);}
        .btn-delete:hover{background:#F56C6C;color:#fff;}
        
        .empty-box{text-align:center;padding:80px 20px;}
        .empty-box i{font-size:56px;color:var(--border-light);margin-bottom:16px;}
        .empty-box h3{font-size:16px;color:var(--text-secondary);margin-bottom:8px;font-weight:400;}
        .empty-box p{font-size:13px;color:var(--text-placeholder);margin:0;}
        
        .drawer-mask{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.4);z-index:9998;display:none;opacity:0;transition:opacity 0.3s;}
        .drawer-mask.show{display:block;opacity:1;}
        .drawer{position:fixed;top:0;right:-520px;width:500px;height:100%;background:var(--white);z-index:9999;box-shadow:-4px 0 20px rgba(0,0,0,0.1);transition:right 0.3s ease;display:flex;flex-direction:column;}
        .drawer.show{right:0;}
        .drawer-header{padding:20px 24px;border-bottom:1px solid var(--border-lighter);display:flex;align-items:center;justify-content:space-between;}
        .drawer-header h3{margin:0;font-size:17px;font-weight:600;color:var(--text-primary);}
        .drawer-close{width:32px;height:32px;border-radius:6px;border:none;background:var(--fill-blank);color:var(--text-secondary);font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;}
        .drawer-close:hover{background:var(--border-lighter);color:var(--text-primary);}
        .drawer-body{flex:1;overflow-y:auto;padding:24px;}
        .drawer-footer{padding:16px 24px;border-top:1px solid var(--border-lighter);display:flex;gap:10px;}
        
        .detail-section{margin-bottom:24px;}
        .detail-section h4{font-size:14px;font-weight:600;color:var(--text-primary);margin:0 0 12px 0;padding-bottom:8px;border-bottom:1px solid var(--border-lighter);}
        .detail-row{display:flex;padding:8px 0;font-size:13px;}
        .detail-row label{width:100px;color:var(--text-secondary);flex-shrink:0;}
        .detail-row span{color:var(--text-primary);flex:1;}
        
        .config-form .form-group{margin-bottom:16px;}
        .config-form label{display:block;font-size:13px;color:var(--text-regular);margin-bottom:6px;font-weight:500;}
        .config-form input,.config-form select,.config-form textarea{width:100%;padding:8px 12px;border:1px solid var(--border-color);border-radius:6px;font-size:13px;box-sizing:border-box;transition:border-color 0.2s;background:var(--white);color:var(--text-primary);}
        .config-form input:focus,.config-form select:focus,.config-form textarea:focus{outline:none;border-color:var(--primary-color);}
        .config-form .form-hint{font-size:12px;color:var(--text-placeholder);margin-top:4px;}
        .config-form .switch-wrap{display:flex;align-items:center;gap:10px;}
        .config-form .switch{width:40px;height:20px;appearance:none;background:var(--border-lighter);border-radius:10px;position:relative;cursor:pointer;outline:none;transition:background 0.3s;}
        .config-form .switch:checked{background:var(--primary-color);}
        .config-form .switch::after{content:'';position:absolute;width:16px;height:16px;background:#fff;border-radius:50%;top:2px;left:2px;transition:transform 0.3s;}
        .config-form .switch:checked::after{transform:translateX(20px);}
        
        .route-table{width:100%;border-collapse:collapse;font-size:12px;}
        .route-table th{background:var(--fill-blank);color:var(--text-secondary);font-weight:500;text-align:left;padding:10px 12px;border-bottom:1px solid var(--border-lighter);}
        .route-table td{padding:10px 12px;border-bottom:1px solid var(--border-lighter);vertical-align:middle;}
        .route-table tr:hover td{background:var(--fill-blank);}
        .route-path{font-family:Consolas,Monaco,monospace;font-weight:600;color:var(--primary-color);white-space:nowrap;}
        .route-file{color:var(--text-secondary);font-family:Consolas,Monaco,monospace;font-size:11px;word-break:break-all;}
        .route-list-wrap{max-height:320px;overflow-y:auto;border:1px solid var(--border-lighter);border-radius:8px;}
        
        .modal-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:10000;display:none;align-items:center;justify-content:center;}
        .modal-overlay.show{display:flex;}
        .modal-box{background:var(--white);border-radius:12px;box-shadow:0 20px 60px rgba(0,0,0,0.2);max-width:400px;width:90%;overflow:hidden;animation:modalIn 0.2s ease;}
        @keyframes modalIn{from{transform:scale(0.95);opacity:0;}to{transform:scale(1);opacity:1;}}
        .modal-header{padding:20px 24px;border-bottom:1px solid var(--border-lighter);}
        .modal-header h3{margin:0;font-size:16px;font-weight:600;color:var(--text-primary);}
        .modal-body{padding:20px 24px;font-size:14px;color:var(--text-regular);}
        .modal-footer{padding:16px 24px;border-top:1px solid var(--border-lighter);display:flex;justify-content:flex-end;gap:12px;}
        
        .iframe-modal{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0);z-index:10000;display:none;transition:background 0.3s ease;}
.iframe-modal.show{display:block;background:rgba(0,0,0,0.5);}
.iframe-modal-box{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%) scale(0.9);background:var(--white);border-radius:12px;box-shadow:0 20px 60px rgba(0,0,0,0.3);width:90%;max-width:900px;height:80vh;display:flex;flex-direction:column;overflow:hidden;opacity:0;transition:all 0.3s cubic-bezier(0.4,0,0.2,1);}
.iframe-modal.show .iframe-modal-box{transform:translate(-50%,-50%) scale(1);opacity:1;}
.iframe-modal.closing .iframe-modal-box{transform:translate(-50%,-50%) scale(0.9);opacity:0;}
.iframe-modal.closing{background:rgba(0,0,0,0);}
.iframe-modal-header{padding:16px 20px;border-bottom:1px solid var(--border-lighter);display:flex;align-items:center;justify-content:space-between;flex-shrink:0;cursor:move;user-select:none;background:linear-gradient(135deg,#f8f9fa 0%,#fff 100%);border-radius:12px 12px 0 0;}
.iframe-modal-header:active{cursor:grabbing;}
.iframe-modal-header h3{margin:0;font-size:16px;font-weight:600;color:var(--text-primary);display:flex;align-items:center;gap:8px;}
.iframe-modal-header h3::before{content:'';width:4px;height:18px;background:linear-gradient(180deg,#409EFF,#66b1ff);border-radius:2px;}
.iframe-modal-close{width:36px;height:36px;border-radius:8px;border:none;background:transparent;color:var(--text-secondary);font-size:20px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s ease;position:relative;overflow:hidden;}
.iframe-modal-close::before{content:'';position:absolute;top:50%;left:50%;width:0;height:0;background:rgba(245,108,108,0.1);border-radius:50%;transform:translate(-50%,-50%);transition:all 0.3s ease;}
.iframe-modal-close:hover::before{width:100%;height:100%;}
.iframe-modal-close:hover{color:#F56C6C;transform:rotate(90deg);}
.iframe-modal-close:active{transform:rotate(90deg) scale(0.9);}
.iframe-modal-body{flex:1;overflow:hidden;background:#f5f7fa;}
.iframe-modal-body iframe{width:100%;height:100%;border:none;background:#fff;}
        
        .loading-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,0.9);z-index:10001;display:none;align-items:center;justify-content:center;}
        .loading-overlay.show{display:flex;}
        .loading-spinner{width:40px;height:40px;border:3px solid var(--border-lighter);border-top-color:var(--primary-color);border-radius:50%;animation:spin 0.8s linear infinite;}
        @keyframes spin{to{transform:rotate(360deg);}}
        
        @media(max-width:768px){.stat-row{grid-template-columns:repeat(2,1fr);}.plugin-actions{flex-wrap:wrap;}}
    </style>
</head>
<body>
<div class="page-container">
    <div class="page-header">
        <div class="page-title"><i class="ri-plug-line"></i> 插件管理</div>
        <div style="display:flex;gap:10px;">
            <a href="./plugin_shop.php" class="el-button el-button--primary el-button--small">
                <i class="ri-store-2-line"></i> 插件市场
            </a>
            <a href="./pay_plugin.php" class="el-button el-button--small">
                <i class="ri-bank-card-line"></i> 支付插件管理
            </a>
        </div>
    </div>

    <div class="stat-row">
        <div class="stat-box">
            <div class="stat-icon blue"><i class="ri-app-store-line"></i></div>
            <div class="stat-text">
                <h4><?php echo count($plugins); ?></h4>
                <p>插件总数</p>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-icon green"><i class="ri-checkbox-circle-line"></i></div>
            <div class="stat-text">
                <h4><?php echo count(array_filter($plugins, function($p){ return $p['enabled']; })); ?></h4>
                <p>已启用</p>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-icon orange"><i class="ri-pause-circle-line"></i></div>
            <div class="stat-text">
                <h4><?php echo count(array_filter($plugins, function($p){ return !$p['enabled']; })); ?></h4>
                <p>已禁用</p>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-icon purple"><i class="ri-bank-card-line"></i></div>
            <div class="stat-text">
                <h4><?php echo count(array_filter($plugins, function($p){ return ($p['plugin_type'] ?? 'extension') === 'payment'; })); ?></h4>
                <p>支付插件</p>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-icon blue"><i class="ri-puzzle-line"></i></div>
            <div class="stat-text">
                <h4><?php echo count(array_filter($plugins, function($p){ return ($p['plugin_type'] ?? 'extension') === 'extension'; })); ?></h4>
                <p>功能插件</p>
            </div>
        </div>
    </div>

    <div class="toolbar">
        <div class="filter-btns">
            <button class="filter-btn active" onclick="filterPlugins('all', this)">全部</button>
            <button class="filter-btn" onclick="filterPlugins('extension', this)">功能插件</button>
            <button class="filter-btn" onclick="filterPlugins('payment', this)">支付插件</button>
            <button class="filter-btn" onclick="filterPlugins('enabled', this)">已启用</button>
            <button class="filter-btn" onclick="filterPlugins('disabled', this)">已禁用</button>
        </div>
    </div>

    <div class="plugin-list">
        <?php if(empty($plugins)): ?>
        <div class="empty-box">
            <i class="ri-inbox-line"></i>
            <h3>暂无已安装的插件</h3>
            <p>请将插件目录上传到 /plugins_extension/ 或 /plugins/ 目录下</p>
        </div>
        <?php else: ?>
        <?php foreach($plugins as $plugin): 
            $plugin_type = $plugin['plugin_type'] ?? 'extension';
            $is_payment = $plugin_type === 'payment';
        ?>
        <div class="plugin-item" data-id="<?php echo htmlspecialchars($plugin['identifier']); ?>" data-enabled="<?php echo $plugin['enabled'] ? '1' : '0'; ?>" data-type="<?php echo $plugin_type; ?>">
            <div class="plugin-icon <?php echo $is_payment ? 'payment' : ''; ?>">
                <?php if(!empty($plugin['icon_path'])): ?>
                <img src="<?php echo $plugin['icon_path']; ?>" alt="">
                <?php else: ?>
                <?php echo strtoupper(mb_substr($plugin['name'], 0, 1)); ?>
                <?php endif; ?>
            </div>
            <div class="plugin-info">
                <div class="plugin-title">
                    <span><?php echo htmlspecialchars($plugin['name']); ?></span>
                    <span class="tag <?php echo $plugin['enabled'] ? 'tag-enabled' : 'tag-disabled'; ?>"><?php echo $plugin['enabled'] ? '已启用' : '已禁用'; ?></span>
                    <span class="tag <?php echo $is_payment ? 'tag-payment' : 'tag-extension'; ?>"><?php echo $is_payment ? '支付插件' : '功能插件'; ?></span>
                    <?php if(!$is_payment && !empty($plugin['is_pro'])): ?>
                    <span class="tag tag-pro">专业版</span>
                    <?php endif; ?>
                </div>
                <div class="plugin-desc"><?php echo htmlspecialchars($plugin['description'] ?? '暂无描述'); ?></div>
                <div class="plugin-meta">
                    <span>版本: v<?php echo htmlspecialchars($plugin['version']); ?></span>
                    <span>作者: <?php echo htmlspecialchars($plugin['author'] ?? '未知'); ?></span>
                    <?php if($is_payment && !empty($plugin['types'])): ?>
                    <span>支付方式: <?php echo htmlspecialchars($plugin['types']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="plugin-actions">
                <button class="btn-sm btn-manage" onclick="showPluginDetail('<?php echo $plugin['identifier']; ?>', '<?php echo $plugin_type; ?>')">详情</button>
                <?php if(!$is_payment): ?>
                <?php if($plugin['enabled']): ?>
                <button class="btn-sm btn-disable" onclick="togglePlugin('<?php echo $plugin['identifier']; ?>', 0, '<?php echo $plugin_type; ?>')">禁用</button>
                <?php else: ?>
                <button class="btn-sm btn-enable" onclick="togglePlugin('<?php echo $plugin['identifier']; ?>', 1, '<?php echo $plugin_type; ?>')">启用</button>
                <?php endif; ?>
                <?php endif; ?>
                <?php if(!$is_payment && !empty($plugin['admin_page'])): ?>
                <button class="btn-sm btn-manage" onclick="openPluginConfig('<?php echo $plugin['identifier']; ?>', '<?php echo htmlspecialchars($plugin['name']); ?>')">管理</button>
                <?php endif; ?>
                <button class="btn-sm btn-delete" onclick="deletePlugin('<?php echo $plugin['identifier']; ?>', '<?php echo htmlspecialchars($plugin['name']); ?>', '<?php echo $plugin_type; ?>')">删除</button>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<div class="drawer-mask" id="drawerMask" onclick="closeDrawer()"></div>
<div class="drawer" id="pluginDrawer">
    <div class="drawer-header">
        <h3 id="drawerTitle">插件详情</h3>
        <button class="drawer-close" onclick="closeDrawer()"><i class="ri-close-line"></i></button>
    </div>
    <div class="drawer-body" id="drawerBody"></div>
    <div class="drawer-footer" id="drawerFooter"></div>
</div>

<div class="modal-overlay" id="modalOverlay">
    <div class="modal-box">
        <div class="modal-header"><h3 id="modalTitle">提示</h3></div>
        <div class="modal-body" id="modalBody"></div>
        <div class="modal-footer">
            <button class="el-button el-button--default" onclick="closeModal()">取消</button>
            <button class="el-button el-button--primary" id="modalConfirm">确定</button>
        </div>
    </div>
</div>

<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>

<div class="iframe-modal" id="iframeModal">
    <div class="iframe-modal-box" id="iframeModalBox">
        <div class="iframe-modal-header" id="iframeModalHeader">
            <h3 id="iframeModalTitle">插件配置</h3>
            <button class="iframe-modal-close" onclick="closeIframeModal()"><i class="ri-close-line"></i></button>
        </div>
        <div class="iframe-modal-body">
            <iframe id="pluginConfigIframe" src=""></iframe>
        </div>
    </div>
</div>

<script>
var pluginsData = <?php echo json_encode($plugins, JSON_UNESCAPED_UNICODE); ?>;

function filterPlugins(type, btn){
    document.querySelectorAll('.filter-btn').forEach(function(b){ b.classList.remove('active'); });
    btn.classList.add('active');
    
    document.querySelectorAll('.plugin-item').forEach(function(item){
        if(type === 'all'){
            item.style.display = 'flex';
        } else if(type === 'enabled'){
            item.style.display = item.dataset.enabled === '1' ? 'flex' : 'none';
        } else if(type === 'disabled'){
            item.style.display = item.dataset.enabled === '0' ? 'flex' : 'none';
        } else if(type === 'payment' || type === 'extension'){
            item.style.display = item.dataset.type === type ? 'flex' : 'none';
        }
    });
}

function showPluginDetail(identifier, pluginType){
    var plugin = pluginsData.find(function(p){ return p.identifier === identifier && (p.plugin_type || 'extension') === pluginType; });
    if(!plugin) return;
    
    var isPayment = pluginType === 'payment';
    
    document.getElementById('drawerTitle').textContent = plugin.name + ' - 详情';
    
    var html = '<div class="detail-section"><h4>基本信息</h4>';
    html += '<div class="detail-row"><label>标识符</label><span>' + (plugin.identifier || '-') + '</span></div>';
    html += '<div class="detail-row"><label>版本</label><span>v' + (plugin.version || '-') + '</span></div>';
    html += '<div class="detail-row"><label>作者</label><span>' + (plugin.author || '未知') + '</span></div>';
    html += '<div class="detail-row"><label>类型</label><span>' + (isPayment ? '支付插件' : '功能插件') + '</span></div>';
    if(isPayment){
        html += '<div class="detail-row"><label>目录</label><span>/plugins/' + (plugin.path || '') + '/</span></div>';
    } else {
        html += '<div class="detail-row"><label>目录</label><span>/plugins_extension/' + (plugin.path || '') + '/</span></div>';
    }
    if(isPayment && plugin.types){
        html += '<div class="detail-row"><label>支付方式</label><span>' + plugin.types + '</span></div>';
    }
    if(isPayment && plugin.transtypes){
        html += '<div class="detail-row"><label>转账方式</label><span>' + plugin.transtypes + '</span></div>';
    }
    html += '</div>';
    
    if(!isPayment && plugin.hooks && plugin.hooks.length > 0){
        html += '<div class="detail-section"><h4>已注册钩子 (' + plugin.hooks.length + ')</h4>';
        plugin.hooks.forEach(function(hook){
            html += '<div class="detail-row"><label>' + (hook.name || '-') + '</label><span>' + (hook.function || '-') + '</span></div>';
        });
        html += '</div>';
    }
    
    if(!isPayment && plugin.routes && plugin.routes.length > 0){
        html += '<div class="detail-section"><h4>API路由 (' + plugin.routes.length + ')</h4>';
        html += '<div class="route-list-wrap"><table class="route-table">';
        html += '<thead><tr><th style="width:40%">路由路径</th><th>对应文件</th></tr></thead><tbody>';
        plugin.routes.forEach(function(route){
            html += '<tr><td><span class="route-path">' + (route.path || '-') + '</span></td>';
            html += '<td><span class="route-file">' + (route.file || '-') + '</span></td></tr>';
        });
        html += '</tbody></table></div></div>';
    }
    
    if(!isPayment && plugin.config && plugin.config.settings && plugin.config.settings.length > 0){
        html += '<div class="detail-section"><h4>配置项 (' + plugin.config.settings.length + ')</h4>';
        html += '<form class="config-form" id="configForm">';
        html += '<input type="hidden" name="identifier" value="' + plugin.identifier + '">';
        html += '<input type="hidden" name="plugin_type" value="extension">';
        plugin.config.settings.forEach(function(setting){
            var savedValue = plugin.saved_config && plugin.saved_config[setting.key] !== undefined ? plugin.saved_config[setting.key] : (setting.default || '');
            html += '<div class="form-group"><label>' + setting.name + '</label>';
            if(setting.type === 'switch'){
                html += '<div class="switch-wrap">';
                html += '<input type="checkbox" class="switch" name="' + setting.key + '" value="1" ' + (savedValue == '1' ? 'checked' : '') + '>';
                html += '<span style="font-size:12px;color:#999;">' + (setting.description || '') + '</span></div>';
            } else if(setting.type === 'select'){
                html += '<select name="' + setting.key + '">';
                for(var optKey in setting.options){
                    html += '<option value="' + optKey + '" ' + (savedValue == optKey ? 'selected' : '') + '>' + setting.options[optKey] + '</option>';
                }
                html += '</select>';
                if(setting.description) html += '<div class="form-hint">' + setting.description + '</div>';
            } else if(setting.type === 'textarea'){
                html += '<textarea name="' + setting.key + '" rows="3">' + savedValue + '</textarea>';
                if(setting.description) html += '<div class="form-hint">' + setting.description + '</div>';
            } else {
                html += '<input type="text" name="' + setting.key + '" value="' + savedValue + '" placeholder="' + (setting.description || '') + '">';
            }
            html += '</div>';
        });
        html += '</form></div>';
    }
    
    document.getElementById('drawerBody').innerHTML = html;
    
    var footerHtml = '';
    if(!isPayment && plugin.config && plugin.config.settings && plugin.config.settings.length > 0){
        footerHtml += '<button class="btn-sm btn-enable" style="padding:8px 20px;font-size:13px;" onclick="savePluginConfig()">保存配置</button>';
    }
    if(!isPayment && plugin.admin_page){
        footerHtml += '<button class="btn-sm btn-manage" style="padding:8px 20px;font-size:13px;" onclick="openPluginConfig(\'' + plugin.identifier + '\', \'' + plugin.name + '\');closeDrawer();">打开管理页</button>';
    }
    document.getElementById('drawerFooter').innerHTML = footerHtml;
    
    document.getElementById('drawerMask').classList.add('show');
    document.getElementById('pluginDrawer').classList.add('show');
}

function closeDrawer(){
    document.getElementById('drawerMask').classList.remove('show');
    document.getElementById('pluginDrawer').classList.remove('show');
}

function showLoading(){
    document.getElementById('loadingOverlay').classList.add('show');
}

function hideLoading(){
    document.getElementById('loadingOverlay').classList.remove('show');
}

function showModal(title, body, onConfirm){
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalBody').innerHTML = body;
    document.getElementById('modalOverlay').classList.add('show');
    document.getElementById('modalConfirm').onclick = function(){
        closeModal();
        if(onConfirm) onConfirm();
    };
}

function closeModal(){
    document.getElementById('modalOverlay').classList.remove('show');
}

function showToast(msg, type){
    type = type || 'info';
    var toast = document.createElement('div');
    toast.className = 'toast ' + type;
    var iconMap = {success:'ri-check-circle-line',error:'ri-close-circle-line',warning:'ri-error-warning-line',info:'ri-information-line'};
    toast.innerHTML = '<i class="' + iconMap[type] + '"></i><span>' + msg + '</span>';
    toast.style.cssText = 'position:fixed;top:20px;left:50%;transform:translateX(-50%) translateY(-100%);padding:12px 20px;background:#fff;border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.15);display:flex;align-items:center;gap:10px;z-index:10002;transition:transform 0.3s;';
    document.body.appendChild(toast);
    setTimeout(function(){ toast.style.transform = 'translateX(-50%) translateY(0)'; }, 10);
    setTimeout(function(){
        toast.style.transform = 'translateX(-50%) translateY(-100%)';
        setTimeout(function(){ toast.remove(); }, 300);
    }, 2500);
}

function savePluginConfig(){
    var form = document.getElementById('configForm');
    if(!form) return;
    
    var formData = new FormData(form);
    var data = {};
    formData.forEach(function(value, key){ data[key] = value; });
    
    var switches = form.querySelectorAll('input[type="checkbox"]');
    switches.forEach(function(sw){
        if(!sw.checked) data[sw.name] = '0';
    });
    
    showLoading();
    fetch('plugin_ajax.php?act=config', {method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams(data)})
        .then(function(r){ return r.json(); })
        .then(function(res){
            hideLoading();
            if(res.code == 0){
                showToast('配置保存成功', 'success');
            } else {
                showToast(res.msg || '保存失败', 'error');
            }
        })
        .catch(function(){
            hideLoading();
            showToast('网络错误', 'error');
        });
}

function togglePlugin(identifier, enable, pluginType){
    var action = enable ? '启用' : '禁用';
    showModal('确认操作', '确定要' + action + '此插件吗？', function(){
        showLoading();
        fetch('plugin_ajax.php?act=toggle', {method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'identifier='+encodeURIComponent(identifier)+'&enable='+enable+'&plugin_type='+encodeURIComponent(pluginType)})
            .then(function(r){ return r.json(); })
            .then(function(res){
                hideLoading();
                if(res.code == 0){
                    showToast(res.msg || '操作成功', 'success');
                    setTimeout(function(){ location.reload(); }, 1000);
                } else {
                    showToast(res.msg || '操作失败', 'error');
                }
            })
            .catch(function(){
                hideLoading();
                showToast('网络错误', 'error');
            });
    });
}

function deletePlugin(identifier, name, pluginType){
    var isPayment = pluginType === 'payment';
    var warning = isPayment ? '<br><span style="color:#F56C6C;">注意：删除支付插件可能影响正在使用的支付通道！</span>' : '';
    showModal('删除确认', '确定要删除插件【' + name + '】吗？' + warning + '<br><span style="color:#F56C6C;">此操作将删除插件的所有文件和配置，不可恢复！</span>', function(){
        showLoading();
        fetch('plugin_ajax.php?act=delete', {method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'identifier='+encodeURIComponent(identifier)+'&plugin_type='+encodeURIComponent(pluginType)})
            .then(function(r){ return r.json(); })
            .then(function(res){
                hideLoading();
                if(res.code == 0){
                    showToast(res.msg || '删除成功', 'success');
                    setTimeout(function(){ location.reload(); }, 1000);
                } else {
                    showToast(res.msg || '删除失败', 'error');
                }
            })
            .catch(function(){
                hideLoading();
                showToast('网络错误', 'error');
            });
    });
}

function openPluginConfig(identifier, name){
    var plugin = pluginsData.find(function(p){ return p.identifier === identifier; });
    if(plugin && !plugin.enabled){
        showModal('提示', '插件已禁用，请先启用插件后再进行管理操作。');
        return;
    }
    document.getElementById('iframeModalTitle').textContent = name + ' - 插件配置';
    document.getElementById('pluginConfigIframe').src = './extension_page.php?plugin=' + identifier;
    document.getElementById('iframeModal').classList.add('show');
    document.getElementById('iframeModal').classList.remove('closing');
    resetModalPosition();
}

function closeIframeModal(){
    var modal = document.getElementById('iframeModal');
    modal.classList.add('closing');
    setTimeout(function(){
        modal.classList.remove('show');
        modal.classList.remove('closing');
        document.getElementById('pluginConfigIframe').src = '';
        resetModalPosition();
    }, 300);
}

var dragState = {
    isDragging: false,
    startX: 0,
    startY: 0,
    offsetX: 0,
    offsetY: 0
};

function resetModalPosition(){
    var box = document.getElementById('iframeModalBox');
    if(box){
        box.style.transform = 'translate(-50%, -50%) scale(1)';
        box.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
    }
    dragState.offsetX = 0;
    dragState.offsetY = 0;
}

function initDrag(){
    var header = document.getElementById('iframeModalHeader');
    var box = document.getElementById('iframeModalBox');
    var modal = document.getElementById('iframeModal');
    
    if(!header || !box) return;
    
    header.addEventListener('mousedown', function(e){
        if(e.target.closest('.iframe-modal-close')) return;
        
        dragState.isDragging = true;
        dragState.startX = e.clientX - dragState.offsetX;
        dragState.startY = e.clientY - dragState.offsetY;
        box.style.transition = 'none';
        header.style.cursor = 'grabbing';
        e.preventDefault();
    });
    
    document.addEventListener('mousemove', function(e){
        if(!dragState.isDragging) return;
        
        dragState.offsetX = e.clientX - dragState.startX;
        dragState.offsetY = e.clientY - dragState.startY;
        
        var maxX = window.innerWidth * 0.35;
        var maxY = window.innerHeight * 0.35;
        
        dragState.offsetX = Math.max(-maxX, Math.min(maxX, dragState.offsetX));
        dragState.offsetY = Math.max(-maxY, Math.min(maxY, dragState.offsetY));
        
        box.style.transform = 'translate(calc(-50% + ' + dragState.offsetX + 'px), calc(-50% + ' + dragState.offsetY + 'px)) scale(1)';
    });
    
    document.addEventListener('mouseup', function(){
        if(dragState.isDragging){
            dragState.isDragging = false;
            header.style.cursor = 'move';
            box.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
        }
    });
    
    modal.addEventListener('click', function(e){
        if(e.target === modal){
            closeIframeModal();
        }
    });
    
    document.addEventListener('keydown', function(e){
        if(e.key === 'Escape' && modal.classList.contains('show')){
            closeIframeModal();
        }
    });
}

document.addEventListener('DOMContentLoaded', function(){
    initDrag();
});
</script>
</body>
</html>
