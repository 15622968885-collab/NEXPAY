<?php

/**
 * 水印管理
 */
include "../includes/common.php";

use lib\Watermark;

$title = '水印管理';

$watermark = new Watermark($DB);

$act = isset($_GET['act']) ? $_GET['act'] : '';

if ($act === 'get_config') {
    header('Content-Type: application/json; charset=utf-8');
    exit(json_encode([
        'code' => 0,
        'data' => $watermark->getConfig()
    ]));
}

if ($act === 'save_config') {
    header('Content-Type: application/json; charset=utf-8');
    
    $result = $watermark->saveConfig($_POST);
    
    if ($result) {
        if (isset($CACHE)) {
            $CACHE->clear();
        }
        exit(json_encode(['code' => 0, 'msg' => '保存成功']));
    }
    
    exit(json_encode(['code' => -1, 'msg' => '保存失败']));
}

if ($act === 'toggle') {
    header('Content-Type: application/json; charset=utf-8');
    $enabled = (bool)$_POST['enabled'];
    
    $result = $watermark->toggle($enabled);
    
    if ($result) {
        if (isset($CACHE)) {
            $CACHE->clear();
        }
        exit(json_encode([
            'code' => 0,
            'msg' => $enabled ? '水印已启用' : '水印已禁用'
        ]));
    }
    
    exit(json_encode(['code' => -1, 'msg' => '操作失败']));
}

if ($act === 'check_table') {
    header('Content-Type: application/json; charset=utf-8');
    
    if (!$watermark->isTableExists()) {
        exit(json_encode([
            'code' => -1,
            'msg' => '水印功能未安装，请先访问 /install/install_watermark.php'
        ]));
    }
    
    exit(json_encode(['code' => 0, 'msg' => '已安装']));
}

include './head.php';

if ($islogin !== 1) {
    exit("<script language='javascript'>window.location.href='./login.php';</script>");
}

if (!$watermark->isTableExists()) {
    ?>
    <div class="panel panel-warning">
        <div class="panel-heading">
            <h3 class="panel-title">功能未安装</h3>
        </div>
        <div class="panel-body">
            <p>水印功能尚未安装，请先执行安装程序。</p>
            <p><a href="../install/install_watermark.php" class="btn btn-primary">前往安装</a></p>
        </div>
    </div>
    <?php
    include './foot.php';
    exit;
}

$config = $watermark->getConfig();
$fieldLabels = $watermark->getFieldLabels();

$enabled = $config['enabled'];
$contentFields = $config['content_fields'];
$fontSize = $config['font_size'];
$color = $config['color'];
$opacity = $config['opacity'];
$rotate = $config['rotate'];
$densityX = $config['density_x'];
$densityY = $config['density_y'];
$zIndex = $config['z_index'];
$contentTemplate = $config['content_template'];
?>

<style>
.watermark-container {
    padding: 24px;
    max-width: 1200px;
    margin: 0 auto;
}

.watermark-header {
    margin-bottom: 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

.watermark-header h2 {
    font-size: 24px;
    font-weight: 600;
    color: var(--ant-text-color);
    margin: 0;
}

.status-switch {
    display: flex;
    align-items: center;
    gap: 12px;
}

.status-label {
    font-size: 14px;
    color: var(--ant-text-color-secondary);
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.status-badge.enabled {
    background: #f6ffed;
    color: #52c41a;
    border: 1px solid #b7eb8f;
}

.status-badge.disabled {
    background: #fff2f0;
    color: #ff4d4f;
    border: 1px solid #ffccc7;
}

.settings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 24px;
}

@media (max-width: 768px) {
    .settings-grid {
        grid-template-columns: 1fr;
    }
    
    .watermark-header {
        flex-direction: column;
        align-items: flex-start;
    }
}

.preview-panel {
    position: relative;
    overflow: hidden;
}

.preview-area {
    height: 300px;
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
    border-radius: 8px;
    position: relative;
    overflow: hidden;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
}

.form-row .form-group {
    margin-bottom: 0;
}

.form-tip {
    font-size: 12px;
    color: var(--ant-text-color-secondary);
    margin-top: 6px;
    line-height: 1.5;
}

.form-actions {
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid #f0f0f0;
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.checkbox-group {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
}

.checkbox-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.checkbox-item input[type="checkbox"] {
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.checkbox-item label {
    margin: 0;
    cursor: pointer;
    font-size: 14px;
    color: var(--ant-text-color);
}

.color-input-wrapper {
    display: flex;
    align-items: center;
    gap: 8px;
}

.color-input-wrapper input[type="color"] {
    width: 40px;
    height: 36px;
    padding: 2px;
    border: 1px solid var(--ant-border-color);
    border-radius: 4px;
    cursor: pointer;
}

.color-input-wrapper input[type="text"] {
    flex: 1;
}
</style>

<div class="watermark-container">
    <div class="watermark-header">
        <h2>水印管理</h2>
        <div class="status-switch">
            <span class="status-label">水印状态：</span>
            <span class="status-badge <?php echo $enabled ? 'enabled' : 'disabled'; ?>" id="statusBadge">
                <?php echo $enabled ? '已启用' : '已禁用'; ?>
            </span>
            <button type="button" class="btn <?php echo $enabled ? 'btn-danger' : 'btn-success'; ?>" id="toggleBtn" onclick="toggleWatermark(<?php echo $enabled ? 0 : 1; ?>)">
                <?php echo $enabled ? '禁用水印' : '启用水印'; ?>
            </button>
        </div>
    </div>

    <div class="settings-grid">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">水印内容配置</h3>
            </div>
            <div class="panel-body">
                <form id="watermarkForm">
                    <div class="form-group">
                        <label class="control-label">水印内容字段</label>
                        <div class="checkbox-group">
                            <?php foreach ($fieldLabels as $field => $label): ?>
                                <div class="checkbox-item">
                                    <input type="checkbox" name="watermark_content_fields[]" value="<?php echo $field; ?>" 
                                        <?php echo in_array($field, $contentFields) ? 'checked' : ''; ?> id="field_<?php echo $field; ?>">
                                    <label for="field_<?php echo $field; ?>"><?php echo $label; ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <p class="form-tip">选择需要显示在水印中的用户信息字段，多个字段将按顺序显示</p>
                    </div>

                    <div class="form-group">
                        <label class="control-label">自定义水印模板</label>
                        <input type="text" name="watermark_content_template" value="<?php echo htmlspecialchars($contentTemplate); ?>" class="form-control" placeholder="例如：{username} - {uid}"/>
                        <p class="form-tip">可选。使用 {字段名} 作为占位符，如 {username}、{uid} 等。留空则使用上方选择的字段拼接</p>
                    </div>
                </form>
            </div>
        </div>

        <div class="panel panel-info preview-panel">
            <div class="panel-heading">
                <h3 class="panel-title">水印预览</h3>
            </div>
            <div class="panel-body">
                <div class="preview-area" id="previewArea"></div>
            </div>
        </div>

        <div class="panel panel-success">
            <div class="panel-heading">
                <h3 class="panel-title">水印样式配置</h3>
            </div>
            <div class="panel-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="control-label">字体大小 (px)</label>
                        <input type="number" name="watermark_font_size" value="<?php echo $fontSize; ?>" class="form-control" min="10" max="50" onchange="updatePreview()"/>
                    </div>
                    <div class="form-group">
                        <label class="control-label">水印颜色</label>
                        <div class="color-input-wrapper">
                            <input type="color" id="colorPicker" value="<?php echo $color; ?>" onchange="document.getElementById('colorText').value=this.value; updatePreview();"/>
                            <input type="text" name="watermark_color" id="colorText" value="<?php echo $color; ?>" class="form-control" placeholder="#000000" onchange="document.getElementById('colorPicker').value=this.value; updatePreview();"/>
                        </div>
                    </div>
                </div>

                <div class="form-row" style="margin-top: 16px;">
                    <div class="form-group">
                        <label class="control-label">透明度 (0-100)</label>
                        <input type="range" name="watermark_opacity" value="<?php echo $opacity; ?>" class="form-control" min="1" max="100" onchange="document.getElementById('opacityValue').textContent=this.value; updatePreview();" style="padding: 6px 0;"/>
                        <span id="opacityValue" style="font-size: 12px; color: #666;"><?php echo $opacity; ?>%</span>
                    </div>
                    <div class="form-group">
                        <label class="control-label">旋转角度</label>
                        <input type="number" name="watermark_rotate" value="<?php echo $rotate; ?>" class="form-control" min="-90" max="90" onchange="updatePreview()"/>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel panel-warning">
            <div class="panel-heading">
                <h3 class="panel-title">水印布局配置</h3>
            </div>
            <div class="panel-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="control-label">水平间距 (px)</label>
                        <input type="number" name="watermark_density_x" value="<?php echo $densityX; ?>" class="form-control" min="50" max="500" onchange="updatePreview()"/>
                    </div>
                    <div class="form-group">
                        <label class="control-label">垂直间距 (px)</label>
                        <input type="number" name="watermark_density_y" value="<?php echo $densityY; ?>" class="form-control" min="50" max="500" onchange="updatePreview()"/>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 16px;">
                    <label class="control-label">层级 (z-index)</label>
                    <input type="number" name="watermark_z_index" value="<?php echo $zIndex; ?>" class="form-control" min="1000" max="99999"/>
                    <p class="form-tip">水印的CSS层级，值越大越靠上。建议使用较大值确保水印在最上层</p>
                </div>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="button" class="btn btn-primary btn-lg" onclick="saveConfig()">
            <i class="fa fa-save"></i> 保存配置
        </button>
        <button type="button" class="btn btn-default btn-lg" onclick="resetConfig()">
            <i class="fa fa-refresh"></i> 重置默认
        </button>
    </div>
</div>

<script>
const fieldLabels = <?php echo json_encode($fieldLabels); ?>;

function updatePreview() {
    const previewArea = document.getElementById('previewArea');
    if (!previewArea) return;
    
    const fontSize = parseInt(document.querySelector('input[name="watermark_font_size"]').value) || 14;
    const color = document.querySelector('input[name="watermark_color"]').value || '#000000';
    const opacity = parseInt(document.querySelector('input[name="watermark_opacity"]').value) || 15;
    const rotate = parseInt(document.querySelector('input[name="watermark_rotate"]').value) || -25;
    const densityX = parseInt(document.querySelector('input[name="watermark_density_x"]').value) || 200;
    const densityY = parseInt(document.querySelector('input[name="watermark_density_y"]').value) || 150;
    
    const checkedFields = [];
    document.querySelectorAll('input[name="watermark_content_fields[]"]:checked').forEach(function(cb) {
        checkedFields.push(cb.value);
    });
    
    let content = checkedFields.map(f => fieldLabels[f] || f).join(' | ');
    if (!content) content = '水印预览';
    
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    
    ctx.font = fontSize + 'px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "PingFang SC", "Microsoft YaHei", sans-serif';
    const textWidth = ctx.measureText(content).width;
    
    const spacingX = Math.max(densityX + textWidth, textWidth + 50);
    const spacingY = Math.max(densityY + fontSize, fontSize + 30);
    
    canvas.width = spacingX;
    canvas.height = spacingY;
    
    ctx.font = fontSize + 'px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "PingFang SC", "Microsoft YaHei", sans-serif';
    ctx.fillStyle = color;
    ctx.globalAlpha = Math.max(0.01, Math.min(1, opacity / 100));
    
    ctx.translate(canvas.width / 2, canvas.height / 2);
    ctx.rotate(rotate * Math.PI / 180);
    ctx.translate(-canvas.width / 2, -canvas.height / 2);
    
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(content, canvas.width / 2, canvas.height / 2);
    
    const dataURL = canvas.toDataURL('image/png');
    
    previewArea.style.backgroundImage = 'url(' + dataURL + ')';
    previewArea.style.backgroundRepeat = 'repeat';
    previewArea.style.backgroundPosition = '0 0';
}

function toggleWatermark(enabled) {
    $.ajax({
        url: '?act=toggle',
        type: 'POST',
        data: { enabled: enabled },
        dataType: 'json',
        success: function(res) {
            if (res.code === 0) {
                showSuccessAlert(res.msg);
                location.reload();
            } else {
                showErrorAlert(res.msg);
            }
        },
        error: function() {
            showErrorAlert('操作失败，请稍后重试');
        }
    });
}

function saveConfig() {
    let formData = $('#watermarkForm').serialize();
    
    formData += '&watermark_font_size=' + document.querySelector('input[name="watermark_font_size"]').value;
    formData += '&watermark_color=' + document.querySelector('input[name="watermark_color"]').value;
    formData += '&watermark_opacity=' + document.querySelector('input[name="watermark_opacity"]').value;
    formData += '&watermark_rotate=' + document.querySelector('input[name="watermark_rotate"]').value;
    formData += '&watermark_density_x=' + document.querySelector('input[name="watermark_density_x"]').value;
    formData += '&watermark_density_y=' + document.querySelector('input[name="watermark_density_y"]').value;
    formData += '&watermark_z_index=' + document.querySelector('input[name="watermark_z_index"]').value;
    
    $.ajax({
        url: '?act=save_config',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(res) {
            if (res.code === 0) {
                showSuccessAlert(res.msg);
            } else {
                showErrorAlert(res.msg);
            }
        },
        error: function() {
            showErrorAlert('保存失败，请稍后重试');
        }
    });
}

function resetConfig() {
    showConfirm('确定要重置为默认配置吗？', '确认重置', function() {
        document.querySelector('input[name="watermark_font_size"]').value = '14';
        document.querySelector('input[name="watermark_color"]').value = '#000000';
        document.getElementById('colorPicker').value = '#000000';
        document.getElementById('colorText').value = '#000000';
        document.querySelector('input[name="watermark_opacity"]').value = '15';
        document.getElementById('opacityValue').textContent = '15%';
        document.querySelector('input[name="watermark_rotate"]').value = '-25';
        document.querySelector('input[name="watermark_density_x"]').value = '200';
        document.querySelector('input[name="watermark_density_y"]').value = '150';
        document.querySelector('input[name="watermark_z_index"]').value = '9999';
        document.querySelector('input[name="watermark_content_template"]').value = '';
        
        document.querySelectorAll('input[name="watermark_content_fields[]"]').forEach(function(cb) {
            cb.checked = (cb.value === 'username' || cb.value === 'uid');
        });
        
        updatePreview();
        showSuccessAlert('已重置为默认配置');
    });
}

$(document).ready(function() {
    updatePreview();
});
</script>

<?php include './foot.php'; ?>
