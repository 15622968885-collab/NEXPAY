<?php
include("../includes/common.php");
$title = 'AI助手配置';
include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$ai_provider = getSetting('ai_provider', true) ?: 'deepseek';
$ai_model = getSetting('ai_model', true) ?: '';
$ai_apikey = getSetting('ai_apikey', true);
$ai_openai_key = getSetting('ai_openai_key', true);
$ai_openai_url = getSetting('ai_openai_url', true);
$ai_claude_key = getSetting('ai_claude_key', true);
$ai_wenxin_key = getSetting('ai_wenxin_key', true);
$ai_wenxin_secret = getSetting('ai_wenxin_secret', true);
$ai_qwen_key = getSetting('ai_qwen_key', true);
$ai_zhipu_key = getSetting('ai_zhipu_key', true);
$ai_kimi_key = getSetting('ai_kimi_key', true);
$ai_custom_key = getSetting('ai_custom_key', true);
$ai_custom_url = getSetting('ai_custom_url', true);
$ai_custom_model = getSetting('ai_custom_model', true);
$ai_custom_format = getSetting('ai_custom_format', true) ?: 'openai';
$ai_user_enable = getSetting('ai_user_enable', true);

$providers = [
    'deepseek' => [
        'name' => 'DeepSeek',
        'icon' => 'deepseek.svg',
        'desc' => '国产大模型，性价比高，响应快速',
        'color' => '#4D6BFE',
        'models' => ['deepseek-chat' => 'DeepSeek Chat', 'deepseek-coder' => 'DeepSeek Coder'],
        'default_model' => 'deepseek-chat',
        'key_field' => 'ai_apikey',
        'key_label' => 'API 密钥',
        'key_placeholder' => 'sk-xxxxxxxxxxxxxxxx',
        'key_help' => '在 <a href="https://platform.deepseek.com/api_keys" target="_blank">DeepSeek开放平台</a> 获取 API Key'
    ],
    'openai' => [
        'name' => 'OpenAI',
        'icon' => 'openai.svg',
        'desc' => 'GPT系列模型，功能强大，全球领先',
        'color' => '#10a37f',
        'models' => ['gpt-4o' => 'GPT-4o', 'gpt-4o-mini' => 'GPT-4o Mini', 'gpt-4-turbo' => 'GPT-4 Turbo', 'gpt-3.5-turbo' => 'GPT-3.5 Turbo'],
        'default_model' => 'gpt-4o-mini',
        'key_field' => 'ai_openai_key',
        'key_label' => 'API 密钥',
        'key_placeholder' => 'sk-xxxxxxxxxxxxxxxx',
        'key_help' => '在 <a href="https://platform.openai.com/api-keys" target="_blank">OpenAI平台</a> 获取 API Key',
        'extra_fields' => [
            'ai_openai_url' => [
                'label' => '自定义API地址',
                'placeholder' => 'https://api.openai.com（留空使用默认）',
                'help' => '支持OpenAI兼容接口，如Azure、第三方代理等'
            ]
        ]
    ],
    'claude' => [
        'name' => 'Claude (Anthropic)',
        'icon' => 'claude.svg',
        'desc' => 'Anthropic出品，擅长长文本和复杂推理',
        'color' => '#D97706',
        'models' => ['claude-3-5-sonnet-20241022' => 'Claude 3.5 Sonnet', 'claude-3-opus-20240229' => 'Claude 3 Opus', 'claude-3-haiku-20240307' => 'Claude 3 Haiku'],
        'default_model' => 'claude-3-5-sonnet-20241022',
        'key_field' => 'ai_claude_key',
        'key_label' => 'API 密钥',
        'key_placeholder' => 'sk-ant-xxxxxxxxxxxxxxxx',
        'key_help' => '在 <a href="https://console.anthropic.com/" target="_blank">Anthropic控制台</a> 获取 API Key'
    ],
    'wenxin' => [
        'name' => '文心一言 (百度)',
        'icon' => 'wenxin.svg',
        'desc' => '百度出品，中文理解能力强',
        'color' => '#2932E1',
        'models' => ['ernie-4.0-8k' => 'ERNIE 4.0', 'ernie-3.5-8k' => 'ERNIE 3.5', 'ernie-speed-8k' => 'ERNIE Speed'],
        'default_model' => 'ernie-4.0-8k',
        'key_field' => 'ai_wenxin_key',
        'key_label' => 'API Key',
        'key_placeholder' => 'xxxxxxxxxxxxxxxx',
        'key_help' => '在 <a href="https://console.bce.baidu.com/qianfan/" target="_blank">百度智能云</a> 获取',
        'extra_fields' => [
            'ai_wenxin_secret' => [
                'label' => 'Secret Key',
                'placeholder' => 'xxxxxxxxxxxxxxxx',
                'help' => '文心一言需要同时配置 API Key 和 Secret Key'
            ]
        ]
    ],
    'qwen' => [
        'name' => '通义千问 (阿里)',
        'icon' => 'qwen.svg',
        'desc' => '阿里云出品，多模态能力强',
        'color' => '#FF6A00',
        'models' => ['qwen-turbo' => '通义千问-Turbo', 'qwen-plus' => '通义千问-Plus', 'qwen-max' => '通义千问-Max'],
        'default_model' => 'qwen-turbo',
        'key_field' => 'ai_qwen_key',
        'key_label' => 'API 密钥',
        'key_placeholder' => 'sk-xxxxxxxxxxxxxxxx',
        'key_help' => '在 <a href="https://dashscope.console.aliyun.com/" target="_blank">阿里云DashScope</a> 获取 API Key'
    ],
    'zhipu' => [
        'name' => '智谱AI (ChatGLM)',
        'icon' => 'zhipu.svg',
        'desc' => '清华技术，国产大模型领先者',
        'color' => '#1E40AF',
        'models' => ['glm-4' => 'GLM-4', 'glm-4-flash' => 'GLM-4-Flash', 'glm-4-plus' => 'GLM-4-Plus', 'glm-3-turbo' => 'GLM-3-Turbo'],
        'default_model' => 'glm-4-flash',
        'key_field' => 'ai_zhipu_key',
        'key_label' => 'API 密钥',
        'key_placeholder' => 'xxxxxxxxxxxxxxxx.xxxxxxxx',
        'key_help' => '在 <a href="https://open.bigmodel.cn/" target="_blank">智谱AI开放平台</a> 获取 API Key'
    ],
    'kimi' => [
        'name' => 'Kimi (月之暗面)',
        'icon' => 'kimi.svg',
        'desc' => '超长上下文，支持20万字输入',
        'color' => '#6366F1',
        'models' => ['moonshot-v1-8k' => 'Moonshot V1 8K', 'moonshot-v1-32k' => 'Moonshot V1 32K', 'moonshot-v1-128k' => 'Moonshot V1 128K'],
        'default_model' => 'moonshot-v1-8k',
        'key_field' => 'ai_kimi_key',
        'key_label' => 'API 密钥',
        'key_placeholder' => 'sk-xxxxxxxxxxxxxxxx',
        'key_help' => '在 <a href="https://platform.moonshot.cn/" target="_blank">Moonshot开放平台</a> 获取 API Key'
    ],
    'custom' => [
        'name' => '自定义接口',
        'icon' => 'custom.svg',
        'desc' => '支持OpenAI兼容格式的第三方接口',
        'color' => '#6B7280',
        'models' => [],
        'default_model' => '',
        'key_field' => 'ai_custom_key',
        'key_label' => 'API 密钥（可选）',
        'key_placeholder' => '留空或输入API密钥',
        'key_help' => '如果接口需要认证，请填写API密钥',
        'extra_fields' => [
            'ai_custom_url' => [
                'label' => '接口地址',
                'placeholder' => 'https://your-api.com/v1/chat/completions',
                'help' => '填写完整的API接口地址',
                'required' => true
            ],
            'ai_custom_model' => [
                'label' => '模型名称',
                'placeholder' => 'gpt-3.5-turbo',
                'help' => '填写要使用的模型名称'
            ],
            'ai_custom_format' => [
                'label' => '接口格式',
                'type' => 'select',
                'options' => ['openai' => 'OpenAI兼容格式'],
                'help' => '目前支持OpenAI兼容格式'
            ]
        ]
    ]
];
?>
<style>
.ai-settings-container {padding: 24px; max-width: 1000px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--primary-color);}
.provider-grid {display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px; margin-bottom: 24px;}
.provider-card {border: 2px solid var(--border-lighter); border-radius: 12px; padding: 16px; cursor: pointer; transition: all 0.2s; background: var(--bg-primary);}
.provider-card:hover {border-color: var(--primary-color); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1);}
.provider-card.active {border-color: var(--primary-color); background: linear-gradient(135deg, rgba(var(--primary-color-rgb), 0.05) 0%, rgba(var(--primary-color-rgb), 0.1) 100%);}
.provider-card-header {display: flex; align-items: center; gap: 12px; margin-bottom: 8px;}
.provider-card-icon {width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: var(--fill-blank);}
.provider-card-icon img {width: 24px; height: 24px;}
.provider-card-name {font-size: 14px; font-weight: 600; color: var(--text-primary);}
.provider-card-desc {font-size: 12px; color: var(--text-secondary); line-height: 1.4;}
.provider-card-check {position: absolute; top: 8px; right: 8px; width: 20px; height: 20px; border-radius: 50%; background: var(--primary-color); display: none; align-items: center; justify-content: center;}
.provider-card.active .provider-card-check {display: flex;}
.config-section {background: var(--bg-primary); border-radius: 12px; padding: 24px; margin-bottom: 20px; border: 1px solid var(--border-lighter);}
.config-section-title {font-size: 16px; font-weight: 600; color: var(--text-primary); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;}
.config-section-title i {color: var(--primary-color);}
.form-group-config {margin-bottom: 16px;}
.form-group-config label {display: block; font-size: 13px; font-weight: 500; color: var(--text-primary); margin-bottom: 6px;}
.form-group-config .form-control {width: 100%;}
.form-group-config .help-text {font-size: 12px; color: var(--text-secondary); margin-top: 4px;}
.model-select-grid {display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 8px;}
.model-option {border: 2px solid var(--border-lighter); border-radius: 8px; padding: 10px 12px; cursor: pointer; transition: all 0.2s; text-align: center; font-size: 13px;}
.model-option:hover {border-color: var(--primary-color);}
.model-option.active {border-color: var(--primary-color); background: rgba(var(--primary-color-rgb), 0.1); color: var(--primary-color); font-weight: 500;}
.api-input-group {display: flex; gap: 12px;}
.api-input-group input {flex: 1;}
.help-box {background: var(--fill-blank); border-radius: 8px; padding: 16px; margin-top: 20px;}
.help-box h4 {font-size: 14px; font-weight: 600; color: var(--text-primary); margin: 0 0 12px; display: flex; align-items: center; gap: 8px;}
.help-box h4 i {color: var(--primary-color);}
.help-box ul {margin: 0; padding-left: 20px; color: var(--text-secondary); font-size: 13px; line-height: 1.8;}
.help-box a {color: var(--primary-color);}
.test-section {margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border-lighter);}
.test-input-group {display: flex; gap: 12px; margin-bottom: 12px;}
.test-input-group input {flex: 1;}
.test-result {background: var(--fill-blank); border-radius: 8px; padding: 16px; min-height: 60px; font-size: 13px; line-height: 1.6; color: var(--text-primary);}
.test-result.loading {display: flex; align-items: center; justify-content: center; color: var(--text-secondary);}
.test-result.loading::after {content: ''; width: 20px; height: 20px; border: 2px solid var(--border-lighter); border-top-color: var(--primary-color); border-radius: 50%; animation: spin 1s linear infinite;}
.status-badge {display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;}
.status-badge.success {background: rgba(103, 194, 58, 0.1); color: var(--success-color);}
.status-badge.error {background: rgba(245, 108, 108, 0.1); color: var(--danger-color);}
@keyframes spin {to {transform: rotate(360deg);}}
.btn-action {display: inline-flex; align-items: center; gap: 6px;}
.section-divider {height: 1px; background: var(--border-lighter); margin: 24px 0;}
.switch-group {display: flex; flex-direction: column; gap: 16px;}
.switch-item {display: flex; align-items: center; justify-content: space-between; padding: 16px; background: var(--fill-blank); border-radius: 10px; border: 1px solid var(--border-lighter);}
.switch-info {flex: 1;}
.switch-label {font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 4px;}
.switch-desc {font-size: 12px; color: var(--text-secondary); line-height: 1.5;}
.switch-toggle {position: relative; display: inline-block; width: 48px; height: 26px; flex-shrink: 0;}
.switch-toggle input {opacity: 0; width: 0; height: 0;}
.switch-slider {position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: var(--border-color); transition: 0.3s; border-radius: 26px;}
.switch-slider:before {position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: 0.3s; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.1);}
.switch-toggle input:checked + .switch-slider {background-color: var(--primary-color);}
.switch-toggle input:checked + .switch-slider:before {transform: translateX(22px);}
</style>
<div class="ai-settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">AI助手配置</h3></div>
<div class="panel-body">
    <div class="config-section">
        <div class="config-section-title"><i class="ri-robot-line"></i> 选择AI服务商</div>
        <div class="provider-grid">
            <?php foreach($providers as $key => $provider): ?>
            <div class="provider-card <?php echo $ai_provider == $key ? 'active' : ''; ?>" data-provider="<?php echo $key; ?>" onclick="selectProvider('<?php echo $key; ?>')">
                <div class="provider-card-header">
                    <div class="provider-card-icon">
                        <img src="assets/<?php echo $provider['icon']; ?>" alt="<?php echo $provider['name']; ?>" onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22%236B7280%22><path d=%22M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z%22/></svg>'">
                    </div>
                    <div class="provider-card-name"><?php echo $provider['name']; ?></div>
                </div>
                <div class="provider-card-desc"><?php echo $provider['desc']; ?></div>
                <div class="provider-card-check"><i class="ri-check-line" style="color: #fff; font-size: 12px;"></i></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <form id="aiConfigForm" onsubmit="return saveConfig(this)">
        <input type="hidden" name="ai_provider" id="ai_provider" value="<?php echo htmlspecialchars($ai_provider); ?>">
        
        <div class="config-section">
            <div class="config-section-title"><i class="ri-settings-3-line"></i> 功能开关</div>
            <div class="switch-group">
                <div class="switch-item">
                    <div class="switch-info">
                        <div class="switch-label">管理员后台AI助手</div>
                        <div class="switch-desc">开启后，管理员后台将显示AI助手悬浮按钮，可使用AI分析平台数据</div>
                    </div>
                    <label class="switch-toggle">
                        <input type="checkbox" name="ai_admin_enable" id="ai_admin_enable" value="1" <?php echo getSetting('ai_admin_enable', true) ? 'checked' : ''; ?>>
                        <span class="switch-slider"></span>
                    </label>
                </div>
                <div class="switch-item">
                    <div class="switch-info">
                        <div class="switch-label">用户端AI助手</div>
                        <div class="switch-desc">开启后，用户后台将显示AI助手悬浮按钮，用户可使用AI分析自己的订单和数据</div>
                    </div>
                    <label class="switch-toggle">
                        <input type="checkbox" name="ai_user_enable" id="ai_user_enable" value="1" <?php echo $ai_user_enable ? 'checked' : ''; ?>>
                        <span class="switch-slider"></span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="config-section" id="modelSection">
            <div class="config-section-title"><i class="ri-cpu-line"></i> 选择模型</div>
            <div class="model-select-grid" id="modelSelect">
            </div>
            <input type="hidden" name="ai_model" id="ai_model" value="<?php echo htmlspecialchars($ai_model); ?>">
        </div>

        <div class="config-section" id="apiKeySection">
            <div class="config-section-title"><i class="ri-key-2-line"></i> API配置</div>
            <div id="apiKeyFields">
            </div>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-action" id="saveBtn"><i class="ri-save-line"></i> 保存配置</button>
        </div>
    </form>

    <div class="help-box">
        <h4><i class="ri-information-line"></i> 使用说明</h4>
        <ul>
            <li>配置 API 密钥后，管理后台右下角将显示 AI 助手悬浮按钮</li>
            <li>AI 助手可以分析今日营业额、订单趋势、商户数据、结算情况等</li>
            <li>每次对话独立分析，不会保存历史记录</li>
            <li>建议选择响应速度快、成本低的模型，如 DeepSeek、GLM-4-Flash 等</li>
            <li>自定义接口支持所有 OpenAI 兼容格式的第三方服务</li>
        </ul>
    </div>

    <div class="test-section">
        <h4 style="font-size: 14px; font-weight: 600; color: var(--text-primary); margin: 0 0 12px;"><i class="ri-test-tube-line" style="color: var(--primary-color);"></i> 连接测试</h4>
        <div class="test-input-group">
            <input type="text" id="testQuestion" placeholder="输入测试问题，例如：你好，请简单介绍一下你自己" class="form-control"/>
            <button class="btn btn-primary btn-action" id="testBtn" onclick="testConnection()"><i class="ri-send-plane-line"></i> 测试</button>
        </div>
        <div id="testResult" class="test-result">
            <span style="color: var(--text-secondary);">点击测试按钮验证 API 配置是否正确</span>
        </div>
    </div>
</div>
</div>
</div>

<script>
var providers = <?php echo json_encode($providers); ?>;
var currentProvider = '<?php echo $ai_provider; ?>';
var currentModel = '<?php echo $ai_model; ?>';
var currentConfig = {
    ai_apikey: '<?php echo addslashes($ai_apikey); ?>',
    ai_openai_key: '<?php echo addslashes($ai_openai_key); ?>',
    ai_openai_url: '<?php echo addslashes($ai_openai_url); ?>',
    ai_claude_key: '<?php echo addslashes($ai_claude_key); ?>',
    ai_wenxin_key: '<?php echo addslashes($ai_wenxin_key); ?>',
    ai_wenxin_secret: '<?php echo addslashes($ai_wenxin_secret); ?>',
    ai_qwen_key: '<?php echo addslashes($ai_qwen_key); ?>',
    ai_zhipu_key: '<?php echo addslashes($ai_zhipu_key); ?>',
    ai_kimi_key: '<?php echo addslashes($ai_kimi_key); ?>',
    ai_custom_key: '<?php echo addslashes($ai_custom_key); ?>',
    ai_custom_url: '<?php echo addslashes($ai_custom_url); ?>',
    ai_custom_model: '<?php echo addslashes($ai_custom_model); ?>',
    ai_custom_format: '<?php echo addslashes($ai_custom_format); ?>'
};

function selectProvider(provider) {
    currentProvider = provider;
    $('#ai_provider').val(provider);
    
    $('.provider-card').removeClass('active');
    $('.provider-card[data-provider="' + provider + '"]').addClass('active');
    
    updateModelSelect();
    updateApiKeyFields();
}

function updateModelSelect() {
    var provider = providers[currentProvider];
    var $container = $('#modelSelect');
    $container.empty();
    
    if (provider.models && Object.keys(provider.models).length > 0) {
        $('#modelSection').show();
        var defaultModel = currentModel || provider.default_model;
        
        $.each(provider.models, function(value, label) {
            var isActive = (value === defaultModel) ? 'active' : '';
            $container.append('<div class="model-option ' + isActive + '" data-model="' + value + '" onclick="selectModel(\'' + value + '\')">' + label + '</div>');
        });
        
        if (!currentModel || !provider.models[currentModel]) {
            selectModel(provider.default_model);
        } else {
            selectModel(currentModel);
        }
    } else {
        $('#modelSection').hide();
        $('#ai_model').val('');
    }
}

function selectModel(model) {
    currentModel = model;
    $('#ai_model').val(model);
    $('.model-option').removeClass('active');
    $('.model-option[data-model="' + model + '"]').addClass('active');
}

function updateApiKeyFields() {
    var provider = providers[currentProvider];
    var $container = $('#apiKeyFields');
    $container.empty();
    
    var html = '<div class="form-group-config">';
    html += '<label>' + provider.key_label + '</label>';
    html += '<div class="api-input-group">';
    html += '<input type="password" name="' + provider.key_field + '" id="' + provider.key_field + '" value="' + (currentConfig[provider.key_field] || '') + '" class="form-control" placeholder="' + provider.key_placeholder + '"/>';
    html += '<button type="button" class="btn btn-default" onclick="toggleVisibility(\'' + provider.key_field + '\')"><i class="ri-eye-off-line" id="' + provider.key_field + '_eye"></i></button>';
    html += '</div>';
    html += '<span class="help-text">' + provider.key_help + '</span>';
    html += '</div>';
    
    if (provider.extra_fields) {
        $.each(provider.extra_fields, function(fieldName, field) {
            html += '<div class="form-group-config">';
            html += '<label>' + field.label + '</label>';
            
            if (field.type === 'select') {
                html += '<select name="' + fieldName + '" id="' + fieldName + '" class="form-control">';
                $.each(field.options, function(optVal, optLabel) {
                    var selected = (currentConfig[fieldName] === optVal) ? 'selected' : '';
                    html += '<option value="' + optVal + '" ' + selected + '>' + optLabel + '</option>';
                });
                html += '</select>';
            } else {
                html += '<input type="text" name="' + fieldName + '" id="' + fieldName + '" value="' + (currentConfig[fieldName] || '') + '" class="form-control" placeholder="' + field.placeholder + '"/>';
            }
            
            html += '<span class="help-text">' + field.help + '</span>';
            html += '</div>';
        });
    }
    
    $container.html(html);
}

function toggleVisibility(fieldId) {
    var input = document.getElementById(fieldId);
    var icon = document.getElementById(fieldId + '_eye');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'ri-eye-line';
    } else {
        input.type = 'password';
        icon.className = 'ri-eye-off-line';
    }
}

function saveConfig(form) {
    var btn = document.getElementById('saveBtn');
    var originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="ri-loader-4-line" style="animation: spin 1s linear infinite;"></i> 保存中...';
    
    var formData = $(form).serialize();
    $.ajax({
        url: 'ajax_ai.php?act=save_config',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(res) {
            btn.disabled = false;
            btn.innerHTML = originalText;
            if (res.code == 0) {
                layer.msg('保存成功！', {icon: 1, time: 2000}, function() {
                    location.reload();
                });
            } else {
                layer.msg(res.msg || '保存失败', {icon: 2});
            }
        },
        error: function() {
            btn.disabled = false;
            btn.innerHTML = originalText;
            layer.msg('网络错误', {icon: 2});
        }
    });
    return false;
}

function testConnection() {
    var btn = document.getElementById('testBtn');
    var question = $('#testQuestion').val() || '你好，请简单介绍一下你自己';
    var $result = $('#testResult');
    
    btn.disabled = true;
    $result.addClass('loading').html('');
    
    $.ajax({
        url: 'ajax_ai.php?act=test',
        type: 'POST',
        data: {question: question},
        dataType: 'json',
        success: function(res) {
            btn.disabled = false;
            $result.removeClass('loading');
            if (res.code == 0) {
                $result.html('<div style="margin-bottom: 8px;"><span class="status-badge success"><i class="ri-check-line"></i> 连接成功</span></div>' +
                    '<div>' + res.data.content + '</div>');
            } else {
                $result.html('<div class="status-badge error"><i class="ri-close-line"></i> ' + (res.msg || '连接失败') + '</div>');
            }
        },
        error: function() {
            btn.disabled = false;
            $result.removeClass('loading');
            $result.html('<div class="status-badge error"><i class="ri-close-line"></i> 网络错误</div>');
        }
    });
}

$(document).ready(function() {
    updateModelSelect();
    updateApiKeyFields();
});
</script>
<?php include './foot.php'; ?>
