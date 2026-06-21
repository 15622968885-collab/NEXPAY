<?php
define('IN_ADMIN', true);
include("../includes/common.php");
$title='支付插件';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$my=isset($_GET['my'])?$_GET['my']:null;

if($my=='refresh'){
    \lib\Plugin::updateAll();
    exit("<script language='javascript'>alert('刷新插件列表成功！');history.go(-1);</script>");
}

$list = \lib\Plugin::getAll();
?>
</head>
<body>
<div class="page-container">
    <div class="content-card">
        <div class="content-card-header">
            <h3 class="content-card-title">支付插件列表</h3>
            <a href="?my=refresh" class="el-button el-button--primary el-button--small">
                <i class="ri-refresh-line"></i> 刷新插件列表
            </a>
        </div>
        <div class="content-card-body">
            <?php if(empty($list)): ?>
            <div class="table-empty">
                <i class="ri-plug-line"></i>
                <p>暂无支付插件</p>
            </div>
            <?php else: ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>插件名称</th>
                        <th>显示名称</th>
                        <th>作者</th>
                        <th>支付方式</th>
                        <th>转账方式</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($list as $plugin): ?>
                    <tr>
                        <td><span class="text-primary"><?=$plugin['name']?></span></td>
                        <td><?=$plugin['showname']?></td>
                        <td><?=$plugin['author']?></td>
                        <td><?=$plugin['types']?></td>
                        <td><?=$plugin['transtypes']?></td>
                        <td>
                            <button class="el-button el-button--text el-button--small" onclick="viewPlugin('<?=$plugin['name']?>')">
                                <i class="ri-eye-line"></i> 查看
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</div>
<script>
function viewPlugin(name) {
    showToast('插件: ' + name, 'info');
}
</script>
</body>
</html>
