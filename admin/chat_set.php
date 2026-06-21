<?php
@header('Content-Type: text/html; charset=UTF-8');
include("../includes/common.php");
include './head.php';
$title='客服系统设置';

$avatar_path = ROOT . 'assets/img/cs_avatar/';
$avatar_url = '../assets/img/cs_avatar/';

if(!is_dir($avatar_path)){
    mkdir($avatar_path, 0755, true);
}

$assets_dir = ROOT . 'admin/assets/';
if(!is_dir($assets_dir)){
    mkdir($assets_dir, 0755, true);
}

$names_config = [];
$names_file = $assets_dir . 'chat_cs_names.json';
if(file_exists($names_file)){
    $names_config = json_decode(file_get_contents($names_file), true);
    if(!$names_config) $names_config = [];
}

$avatar_config = ['avatars' => []];
$avatar_file = $assets_dir . 'chat_avatar.json';
if(file_exists($avatar_file)){
    $avatar_config = json_decode(file_get_contents($avatar_file), true);
    if(!$avatar_config) $avatar_config = ['avatars' => []];
    if(!isset($avatar_config['avatars'])) $avatar_config['avatars'] = [];
}

$auto_reply_file = $assets_dir . 'chat_auto_reply.json';
$auto_reply_config = [];
if(file_exists($auto_reply_file)){
    $auto_reply_config = json_decode(file_get_contents($auto_reply_file), true);
    if(!$auto_reply_config) $auto_reply_config = ['keywords' => [], 'shortcuts' => []];
}

$banned_words_file = $assets_dir . 'chat_banned_words.json';
$banned_words_config = [];
if(file_exists($banned_words_file)){
    $banned_words_config = json_decode(file_get_contents($banned_words_file), true);
    if(!$banned_words_config) $banned_words_config = ['words' => []];
}
?>
<style>
/* ============== 容器样式 ============== */
.settings-container {
    padding: 24px;
    max-width: 960px;
    margin: 0 auto;
}

/* ============== 标签页导航 ============== */
.settings-tabs {
    display: flex;
    gap: 4px;
    background: #f8fafc;
    padding: 6px;
    border-radius: 14px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}

.settings-tab {
    flex: 1;
    min-width: 100px;
    padding: 12px 20px;
    border: none;
    background: transparent;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    color: #64748b;
    cursor: pointer;
    transition: all 0.25s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.settings-tab:hover {
    background: #f1f5f9;
    color: #3b82f6;
}

.settings-tab.active {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.settings-tab.active i {
    color: #fff;
}

.settings-tab i {
    font-size: 14px;
    color: #94a3b8;
}

/* ============== 卡片样式 ============== */
.settings-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.04);
    border: 1px solid #f1f5f9;
    overflow: hidden;
    margin-bottom: 20px;
}

.card-header {
    padding: 18px 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(180deg, #fafbfc 0%, #ffffff 100%);
}

.card-title {
    font-size: 15px;
    font-weight: 600;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-title i {
    color: #3b82f6;
}

.card-actions {
    display: flex;
    gap: 8px;
}

.card-body {
    padding: 20px;
}

/* ============== 表单样式 ============== */
.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.form-label .required {
    color: #ef4444;
    font-size: 12px;
}

.form-control {
    width: 100%;
    padding: 12px 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    color: #0f172a;
    background: #fafbfc;
    transition: all 0.2s;
    box-sizing: border-box;
}

.form-control:focus {
    outline: none;
    border-color: #3b82f6;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.08);
}

.form-control::placeholder {
    color: #94a3b8;
}

.form-help {
    font-size: 12px;
    color: #94a3b8;
    margin-top: 6px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.form-help code {
    padding: 2px 6px;
    background: #f1f5f9;
    border-radius: 4px;
    font-size: 11px;
    color: #64748b;
}

/* ============== 按钮样式 ============== */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 10px 20px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    border: none;
    transition: all 0.25s;
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
}

.btn-primary:disabled {
    background: #cbd5e1;
    box-shadow: none;
    cursor: not-allowed;
}

.btn-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.btn-success:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

.btn-danger:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
}

.btn-outline {
    background: #fff;
    color: #64748b;
    border: 1.5px solid #e2e8f0;
}

.btn-outline:hover {
    border-color: #3b82f6;
    color: #3b82f6;
    background: rgba(59, 130, 246, 0.04);
}

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
    border-radius: 8px;
}

.btn-group {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

/* ============== 头像网格 ============== */
.avatar-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
    gap: 12px;
    margin-top: 14px;
}

.avatar-item {
    position: relative;
    width: 90px;
    height: 90px;
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.25s;
}

.avatar-item:hover {
    border-color: rgba(59, 130, 246, 0.4);
    transform: scale(1.02);
}

.avatar-item.selected {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
}

.avatar-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-item .check-icon {
    position: absolute;
    top: 6px;
    right: 6px;
    width: 22px;
    height: 22px;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 12px;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.4);
}

.avatar-item.selected .check-icon {
    display: flex;
}

.avatar-upload {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border: 2px dashed #cbd5e1;
    background: #fafbfc;
}

.avatar-upload:hover {
    border-color: #3b82f6;
    background: rgba(59, 130, 246, 0.04);
}

.avatar-upload i {
    font-size: 28px;
    color: #94a3b8;
    margin-bottom: 4px;
}

.avatar-upload span {
    font-size: 11px;
    color: #94a3b8;
}

/* ============== 名称标签 ============== */
.name-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 12px;
}

.name-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.08) 0%, rgba(99, 102, 241, 0.08) 100%);
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 20px;
    font-size: 13px;
    color: #3b82f6;
    transition: all 0.2s;
}

.name-tag:hover {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
}

.name-tag .remove-btn {
    color: #94a3b8;
    cursor: pointer;
    transition: color 0.2s;
}

.name-tag .remove-btn:hover {
    color: #ef4444;
}

/* ============== 关键词与违禁词列表 ============== */
.keyword-list, .banned-list, .shortcut-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.keyword-item, .banned-item, .shortcut-item {
    display: flex;
    align-items: stretch;
    gap: 10px;
    padding: 14px;
    background: #fafbfc;
    border: 1px solid #f1f5f9;
    border-radius: 12px;
    transition: all 0.2s;
}

.keyword-item:hover, .banned-item:hover, .shortcut-item:hover {
    background: #f1f5f9;
    border-color: #e2e8f0;
}

.keyword-item.disabled, .shortcut-item.disabled {
    opacity: 0.5;
}

.keyword-item input, .banned-item input, .shortcut-item input {
    flex: 1;
    min-width: 0;
}

.keyword-item .reply-input, .shortcut-item .reply-input {
    flex: 2;
}

.keyword-item textarea, .shortcut-item textarea {
    flex: 2;
    min-height: 60px;
    resize: vertical;
}

.keyword-item .actions, .banned-item .actions, .shortcut-item .actions {
    display: flex;
    flex-direction: column;
    gap: 6px;
    align-self: center;
}

/* ============== 开关按钮 ============== */
.switch {
    position: relative;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.switch-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: #cbd5e1;
    border-radius: 24px;
    transition: all 0.3s;
}

.switch-slider:before {
    position: absolute;
    content: '';
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background: #fff;
    border-radius: 50%;
    transition: all 0.3s;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
}

.switch input:checked + .switch-slider {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}

.switch input:checked + .switch-slider:before {
    transform: translateX(20px);
}

.switch-group {
    display: flex;
    flex-direction: column;
    gap: 16px;
    padding: 16px;
    background: #fafbfc;
    border-radius: 12px;
    border: 1px solid #f1f5f9;
}

.switch-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 14px;
    color: #334155;
}

/* ============== 分类标签 ============== */
.category-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.category-tab {
    padding: 8px 16px;
    background: #f1f5f9;
    border: none;
    border-radius: 20px;
    font-size: 13px;
    color: #64748b;
    cursor: pointer;
    transition: all 0.2s;
}

.category-tab:hover {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
}

.category-tab.active {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #fff;
}

.category-tab.active:hover {
    transform: translateY(-1px);
}

/* ============== 统计信息 ============== */
.stat-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}

.stat-card {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.06) 0%, rgba(99, 102, 241, 0.06) 100%);
    border: 1px solid rgba(59, 130, 246, 0.15);
    border-radius: 12px;
    padding: 16px;
    text-align: center;
}

.stat-label {
    font-size: 12px;
    color: #64748b;
    margin-bottom: 4px;
}

.stat-value {
    font-size: 24px;
    font-weight: 700;
    color: #3b82f6;
    font-feature-settings: "tnum";
}

/* ============== 空状态 ============== */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px;
    color: #94a3b8;
}

.empty-state i {
    font-size: 40px;
    margin-bottom: 12px;
    opacity: 0.5;
}

.empty-state-title {
    font-size: 14px;
    font-weight: 500;
    color: #64748b;
    margin-bottom: 4px;
}

.empty-state-desc {
    font-size: 12px;
    text-align: center;
}

/* ============== Toast弹窗样式 ============== */
.cs-toast-overlay {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.cs-toast {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 20px;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 10px 40px rgba(15, 23, 42, 0.12), 0 1px 3px rgba(15, 23, 42, 0.06);
    border: 1px solid #f1f5f9;
    min-width: 280px;
    max-width: 400px;
    animation: toastSlideIn 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    overflow: hidden;
}

@keyframes toastSlideIn {
    from { opacity: 0; transform: translateX(100%); }
    to { opacity: 1; transform: translateX(0); }
}

@keyframes toastFadeOut {
    from { opacity: 1; transform: translateX(0); }
    to { opacity: 0; transform: translateX(100%); }
}

.cs-toast.fade-out {
    animation: toastFadeOut 0.3s ease-out forwards;
}

.cs-toast::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    border-radius: 4px 0 0 4px;
}

.cs-toast.success::before { background: linear-gradient(180deg, #10b981 0%, #059669 100%); }
.cs-toast.warning::before { background: linear-gradient(180deg, #f59e0b 0%, #d97706 100%); }
.cs-toast.error::before { background: linear-gradient(180deg, #ef4444 0%, #dc2626 100%); }
.cs-toast.info::before { background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%); }

.cs-toast-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 14px;
}

.cs-toast.success .cs-toast-icon { background: rgba(16, 185, 129, 0.1); color: #10b981; }
.cs-toast.warning .cs-toast-icon { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
.cs-toast.error .cs-toast-icon { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
.cs-toast.info .cs-toast-icon { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }

.cs-toast-content {
    flex: 1;
    min-width: 0;
}

.cs-toast-title {
    font-size: 14px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 2px;
}

.cs-toast-message {
    font-size: 13px;
    color: #64748b;
    line-height: 1.5;
}

.cs-toast-close {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 20px;
    height: 20px;
    border: none;
    background: transparent;
    color: #94a3b8;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 12px;
}

.cs-toast-close:hover {
    background: #f1f5f9;
    color: #0f172a;
}

/* ============== 响应式 ============== */
@media (max-width: 768px) {
    .settings-container {
        padding: 16px;
    }
    
    .settings-tab {
        min-width: 80px;
        padding: 10px 12px;
        font-size: 12px;
    }
    
    .keyword-item, .banned-item, .shortcut-item {
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .keyword-item .actions, .banned-item .actions, .shortcut-item .actions {
        flex-direction: row;
        align-self: flex-end;
    }
    
    .keyword-item .reply-input, .shortcut-item .reply-input {
        flex: 1;
        min-width: 100%;
    }
}
</style>

<div class="settings-container">
    <!-- Toast容器 -->
    <div class="cs-toast-overlay" id="toastOverlay"></div>

    <!-- 标签页导航 -->
    <div class="settings-tabs">
        <button class="settings-tab active" onclick="showTab('basic')">
            <i class="fa fa-cog"></i> 基础设置
        </button>
        <button class="settings-tab" onclick="showTab('avatar')">
            <i class="fa fa-user-circle"></i> 客服形象
        </button>
        <button class="settings-tab" onclick="showTab('shortcut')">
            <i class="fa fa-comment-smile"></i> 快捷回复
        </button>
        <button class="settings-tab" onclick="showTab('keywords')">
            <i class="fa fa-keyboard"></i> 关键词回复
        </button>
        <button class="settings-tab" onclick="showTab('banned')">
            <i class="fa fa-ban"></i> 违禁词管理
        </button>
    </div>

    <!-- 基础设置 -->
    <div id="tab-basic" class="tab-content">
        <div class="settings-card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa fa-cog"></i> 基础设置
                </div>
            </div>
            <div class="card-body">
                <form id="settingsForm">
                    <div class="form-group">
                        <label class="form-label">
                            自动刷新间隔（秒）
                            <span class="required">*</span>
                        </label>
                        <input type="number" class="form-control" id="refreshSeconds" name="refresh_seconds" min="1" max="30" required placeholder="请输入刷新间隔" style="max-width: 200px;">
                        <p class="form-help">
                            <i class="fa fa-info-circle"></i>
                            取值范围1-30，数值越小实时性越高，服务器压力越大，建议设置为3-5秒
                        </p>
                    </div>
                    <div class="form-group">
                        <label class="form-label">提示音设置</label>
                        <div class="form-control" style="background: #f1f5f9; padding: 10px 14px;">
                            <code>assets/message.mp3</code>
                        </div>
                        <p class="form-help">
                            <i class="fa fa-info-circle"></i>
                            系统统一使用此文件作为新消息提示音，请确保文件存在
                        </p>
                    </div>
                    <div class="form-group">
                        <label class="form-label">功能开关</label>
                        <div class="switch-group">
                            <div class="switch-item">
                                <span>客服功能首页开关</span>
                                <label class="switch">
                                    <input type="checkbox" id="homeEnabled" name="home_enabled">
                                    <span class="switch-slider"></span>
                                </label>
                            </div>
                            <div class="switch-item">
                                <span>用户后台开关</span>
                                <label class="switch">
                                    <input type="checkbox" id="userEnabled" name="user_enabled">
                                    <span class="switch-slider"></span>
                                </label>
                            </div>
                        </div>
                        <p class="form-help">
                            <i class="fa fa-info-circle"></i>
                            关闭后对应功能将不可用
                        </p>
                    </div>
                    <div class="form-group">
                        <button type="button" class="btn btn-primary" onclick="saveSettings()">
                            <i class="fa fa-save"></i> 保存设置
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 客服形象 -->
    <div id="tab-avatar" class="tab-content" style="display:none;">
        <div class="settings-card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa fa-user-circle"></i> 客服头像配置
                </div>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">选择客服头像</label>
                    <p class="form-help">
                        <i class="fa fa-info-circle"></i>
                        选择客服头像，将在聊天窗口中显示给用户
                    </p>
                    <div class="avatar-grid" id="avatarGrid">
                        <div class="avatar-item avatar-upload" onclick="uploadAvatar()">
                            <i class="fa fa-plus"></i>
                            <span>上传</span>
                        </div>
                    </div>
                    <input type="file" id="avatarInput" accept="image/*" style="display:none" onchange="handleAvatarUpload(this)">
                </div>
            </div>
        </div>

        <div class="settings-card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa fa-user-tag"></i> 客服名称池
                </div>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">客服随机名称列表</label>
                    <p class="form-help">
                        <i class="fa fa-info-circle"></i>
                        每行一个名称，系统将随机选择一个作为客服名称
                    </p>
                    <textarea class="form-control names-textarea" id="csNames" placeholder="小美&#10;小客服&#10;在线客服&#10;客服小助手" rows="4"></textarea>
                    <div class="name-tags" id="nameTags"></div>
                </div>
                <div class="form-group">
                    <button type="button" class="btn btn-primary" onclick="saveAvatarConfig()">
                        <i class="fa fa-save"></i> 保存形象配置
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 快捷回复 -->
    <div id="tab-shortcut" class="tab-content" style="display:none;">
        <div class="settings-card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa fa-comment-smile"></i> 快捷回复话术
                </div>
                <div class="card-actions">
                    <button class="btn btn-outline btn-sm" onclick="addShortcut()">
                        <i class="fa fa-plus"></i> 添加话术
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="stat-row">
                    <div class="stat-card">
                        <div class="stat-label">话术总数</div>
                        <div class="stat-value" id="shortcutCount">0</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">启用状态</div>
                        <div class="stat-value" id="shortcutActive">0</div>
                    </div>
                </div>

                <div class="category-tabs" id="shortcutCategories">
                    <button class="category-tab active" data-category="all">全部</button>
                    <button class="category-tab" data-category="greeting">问候语</button>
                    <button class="category-tab" data-category="faq">常见问题</button>
                    <button class="category-tab" data-category="closing">结束语</button>
                    <button class="category-tab" data-category="other">其他</button>
                </div>

                <div class="shortcut-list" id="shortcutList">
                    <div class="empty-state">
                        <i class="fa fa-comment-smile"></i>
                        <div class="empty-state-title">暂无快捷回复</div>
                        <div class="empty-state-desc">点击上方「添加话术」按钮创建快捷回复</div>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <button type="button" class="btn btn-primary" onclick="saveShortcuts()">
                        <i class="fa fa-save"></i> 保存快捷回复
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 关键词回复 -->
    <div id="tab-keywords" class="tab-content" style="display:none;">
        <div class="settings-card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa fa-keyboard"></i> 关键词自动回复
                </div>
                <div class="card-actions">
                    <button class="btn btn-outline btn-sm" onclick="addKeyword()">
                        <i class="fa fa-plus"></i> 添加关键词
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <p class="form-help">
                        <i class="fa fa-info-circle"></i>
                        当用户消息包含关键词时，系统将自动回复对应内容
                    </p>
                </div>

                <div class="keyword-list" id="keywordList">
                    <div class="empty-state">
                        <i class="fa fa-keyboard"></i>
                        <div class="empty-state-title">暂无关键词规则</div>
                        <div class="empty-state-desc">点击上方「添加关键词」按钮创建规则</div>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <button type="button" class="btn btn-primary" onclick="saveKeywords()">
                        <i class="fa fa-save"></i> 保存配置
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 违禁词管理 -->
    <div id="tab-banned" class="tab-content" style="display:none;">
        <div class="settings-card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa fa-ban"></i> 违禁词管理
                </div>
                <div class="card-actions">
                    <button class="btn btn-outline btn-sm" onclick="addBannedWord()">
                        <i class="fa fa-plus"></i> 添加违禁词
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <p class="form-help">
                        <i class="fa fa-info-circle"></i>
                        包含违禁词的消息将被拦截，不会发送给客服
                    </p>
                </div>

                <div class="banned-list" id="bannedList">
                    <div class="empty-state">
                        <i class="fa fa-ban"></i>
                        <div class="empty-state-title">暂无违禁词</div>
                        <div class="empty-state-desc">点击上方「添加违禁词」按钮添加</div>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <button type="button" class="btn btn-primary" onclick="saveBannedWords()">
                        <i class="fa fa-save"></i> 保存配置
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
var keywordsData = <?php echo json_encode($auto_reply_config['keywords'] ?? []); ?>;
var bannedWordsData = <?php echo json_encode($banned_words_config['words'] ?? []); ?>;
var shortcutsData = <?php echo json_encode($auto_reply_config['shortcuts'] ?? []); ?>;
var selectedAvatars = <?php echo json_encode($avatar_config['avatars'] ?? []); ?>;
var csNames = <?php echo json_encode($names_config['names'] ?? []); ?>;

window.onload = function() {
    getSettings();
    renderKeywords();
    renderBannedWords();
    renderShortcuts();
    loadAvatars();
    loadCsNames();
};

// 标签页切换
function showTab(tab) {
    $('.settings-tab').removeClass('active');
    $('.tab-content').hide();
    $('button.settings-tab:contains("' + getTabName(tab) + '")').addClass('active');
    $('#tab-' + tab).show();
    
    // 刷新统计
    if (tab === 'shortcut') {
        updateShortcutStats();
    }
}

function getTabName(tab) {
    var names = {
        'basic': '基础设置',
        'avatar': '客服形象',
        'shortcut': '快捷回复',
        'keywords': '关键词回复',
        'banned': '违禁词管理'
    };
    return names[tab] || tab;
}

// 基础设置
function getSettings() {
    $.ajax({
        url: '../chat_api.php?action=get_settings',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                $('#refreshSeconds').val(res.data.refresh_seconds);
                $('#homeEnabled').prop('checked', res.data.home_enabled == 1);
                $('#userEnabled').prop('checked', res.data.user_enabled == 1);
            }
        }
    });
}

function saveSettings() {
    var formData = $('#settingsForm').serialize();
    
    $.ajax({
        url: '../chat_api.php?action=save_settings',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                showToast(res.msg, 'success', '保存成功');
            } else {
                showToast(res.msg, 'error');
            }
        },
        error: function() {
            showToast('网络错误，请稍后重试', 'error');
        }
    });
}

// 头像管理
function loadAvatars() {
    $.ajax({
        url: '../chat_api.php?action=get_avatars',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                var html = '<div class="avatar-item avatar-upload" onclick="uploadAvatar()"><i class="fa fa-plus"></i><span>上传</span></div>';
                res.data.forEach(function(avatar) {
                    var selected = selectedAvatars.indexOf(avatar) !== -1 ? 'selected' : '';
                    html += '<div class="avatar-item ' + selected + '" onclick="selectAvatar(\'' + avatar + '\')">';
                    html += '<img src="../assets/img/cs_avatar/' + avatar + '" alt="">';
                    html += '<div class="check-icon"><i class="fa fa-check"></i></div>';
                    html += '</div>';
                });
                $('#avatarGrid').html(html);
            }
        }
    });
}

function uploadAvatar() {
    $('#avatarInput').click();
}

function handleAvatarUpload(input) {
    if (input.files && input.files[0]) {
        var formData = new FormData();
        formData.append('avatar', input.files[0]);
        
        $.ajax({
            url: '../chat_api.php?action=upload_avatar',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                if (res.code === 1) {
                    if(res.data && res.data.filename){
                        if(selectedAvatars.indexOf(res.data.filename) === -1){
                            selectedAvatars.push(res.data.filename);
                        }
                    }
                    showToast('上传成功', 'success');
                    loadAvatars();
                } else {
                    showToast(res.msg, 'error');
                }
            }
        });
    }
}

function selectAvatar(avatar) {
    var index = selectedAvatars.indexOf(avatar);
    if (index === -1) {
        selectedAvatars.push(avatar);
    } else {
        selectedAvatars.splice(index, 1);
    }
    $('.avatar-item img[src$="' + avatar + '"]').parent().toggleClass('selected');
}

// 客服名称
function loadCsNames() {
    if (csNames && csNames.length > 0) {
        $('#csNames').val(csNames.join('\n'));
        renderNameTags();
    }
}

function renderNameTags() {
    var names = $('#csNames').val().split('\n').map(function(n) { return n.trim(); }).filter(function(n) { return n.length > 0; });
    var html = '';
    names.forEach(function(name, index) {
        html += '<div class="name-tag">' + name + '<span class="remove-btn" onclick="removeCsName(' + index + ')"><i class="fa fa-times"></i></span></div>';
    });
    $('#nameTags').html(html);
}

function removeCsName(index) {
    var names = $('#csNames').val().split('\n').map(function(n) { return n.trim(); }).filter(function(n) { return n.length > 0; });
    names.splice(index, 1);
    $('#csNames').val(names.join('\n'));
    renderNameTags();
}

function saveAvatarConfig() {
    var names = $('#csNames').val().split('\n').map(function(n) { return n.trim(); }).filter(function(n) { return n.length > 0; });
    
    $.ajax({
        url: '../chat_api.php?action=save_avatar_config',
        type: 'POST',
        data: {
            avatars: selectedAvatars,
            names: names
        },
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                showToast(res.msg, 'success', '保存成功');
                csNames = names;
            } else {
                showToast(res.msg, 'error');
            }
        },
        error: function() {
            showToast('网络错误', 'error');
        }
    });
}

// 快捷回复
function renderShortcuts() {
    if (shortcutsData.length === 0) {
        $('#shortcutList').html(`
            <div class="empty-state">
                <i class="fa fa-comment-smile"></i>
                <div class="empty-state-title">暂无快捷回复</div>
                <div class="empty-state-desc">点击上方「添加话术」按钮创建快捷回复</div>
            </div>
        `);
        return;
    }
    
    var html = '';
    shortcutsData.forEach(function(item, index) {
        var disabled = item.enabled ? '' : 'disabled';
        html += '<div class="shortcut-item ' + disabled + '">';
        html += '<input type="text" class="form-control" placeholder="快捷短语（如：您好）" value="' + (item.phrase || '') + '" onchange="updateShortcut(' + index + ', \'phrase\', this.value)">';
        html += '<textarea class="form-control reply-input" placeholder="回复内容" onchange="updateShortcut(' + index + ', \'reply\', this.value)">' + (item.reply || '') + '</textarea>';
        html += '<select class="form-control" style="max-width: 120px;" onchange="updateShortcut(' + index + ', \'category\', this.value)">';
        html += '<option value="greeting"' + (item.category === 'greeting' ? ' selected' : '') + '>问候语</option>';
        html += '<option value="faq"' + (item.category === 'faq' ? ' selected' : '') + '>常见问题</option>';
        html += '<option value="closing"' + (item.category === 'closing' ? ' selected' : '') + '>结束语</option>';
        html += '<option value="other"' + (item.category === 'other' || !item.category ? ' selected' : '') + '>其他</option>';
        html += '</select>';
        html += '<label class="switch"><input type="checkbox" ' + (item.enabled ? 'checked' : '') + ' onchange="updateShortcut(' + index + ', \'enabled\', this.checked)"><span class="switch-slider"></span></label>';
        html += '<div class="actions">';
        html += '<button class="btn btn-outline btn-sm" onclick="editShortcut(' + index + ')"><i class="fa fa-edit"></i></button>';
        html += '<button class="btn btn-danger btn-sm" onclick="removeShortcut(' + index + ')"><i class="fa fa-trash"></i></button>';
        html += '</div>';
        html += '</div>';
    });
    
    $('#shortcutList').html(html);
    updateShortcutStats();
}

function addShortcut() {
    shortcutsData.push({ phrase: '', reply: '', category: 'other', enabled: true });
    renderShortcuts();
}

function updateShortcut(index, field, value) {
    shortcutsData[index][field] = value;
    updateShortcutStats();
}

function editShortcut(index) {
    var item = shortcutsData[index];
    var phrase = prompt('修改快捷短语:', item.phrase);
    if (phrase !== null) {
        shortcutsData[index].phrase = phrase;
        renderShortcuts();
    }
}

function removeShortcut(index) {
    shortcutsData.splice(index, 1);
    renderShortcuts();
}

function updateShortcutStats() {
    var total = shortcutsData.length;
    var active = shortcutsData.filter(function(item) { return item.enabled; }).length;
    $('#shortcutCount').text(total);
    $('#shortcutActive').text(active);
}

function saveShortcuts() {
    shortcutsData = shortcutsData.filter(function(item) {
        return item.phrase && item.phrase.trim() !== '' && item.reply && item.reply.trim() !== '';
    });
    
    $.ajax({
        url: '../chat_api.php?action=save_shortcuts',
        type: 'POST',
        data: { shortcuts: JSON.stringify(shortcutsData) },
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                showToast(res.msg, 'success', '保存成功');
            } else {
                showToast(res.msg, 'error');
            }
        },
        error: function() {
            showToast('网络错误', 'error');
        }
    });
}

// 关键词回复
function renderKeywords() {
    if (keywordsData.length === 0) {
        $('#keywordList').html(`
            <div class="empty-state">
                <i class="fa fa-keyboard"></i>
                <div class="empty-state-title">暂无关键词规则</div>
                <div class="empty-state-desc">点击上方「添加关键词」按钮创建规则</div>
            </div>
        `);
        return;
    }
    
    var html = '';
    keywordsData.forEach(function(item, index) {
        var disabled = item.enabled ? '' : 'disabled';
        html += '<div class="keyword-item ' + disabled + '">';
        html += '<input type="text" class="form-control" placeholder="关键词" value="' + (item.keyword || '') + '" onchange="updateKeyword(' + index + ', \'keyword\', this.value)">';
        html += '<textarea class="form-control reply-input" placeholder="回复内容" onchange="updateKeyword(' + index + ', \'reply\', this.value)">' + (item.reply || '') + '</textarea>';
        html += '<label class="switch"><input type="checkbox" ' + (item.enabled ? 'checked' : '') + ' onchange="updateKeyword(' + index + ', \'enabled\', this.checked)"><span class="switch-slider"></span></label>';
        html += '<div class="actions">';
        html += '<button class="btn btn-danger btn-sm" onclick="removeKeyword(' + index + ')"><i class="fa fa-trash"></i></button>';
        html += '</div>';
        html += '</div>';
    });
    
    $('#keywordList').html(html);
}

function addKeyword() {
    keywordsData.push({ keyword: '', reply: '', enabled: true });
    renderKeywords();
}

function updateKeyword(index, field, value) {
    keywordsData[index][field] = value;
}

function removeKeyword(index) {
    keywordsData.splice(index, 1);
    renderKeywords();
}

function saveKeywords() {
    keywordsData = keywordsData.filter(function(item) {
        return item.keyword && item.keyword.trim() !== '';
    });
    
    $.ajax({
        url: '../chat_api.php?action=save_keywords',
        type: 'POST',
        data: { keywords: JSON.stringify(keywordsData) },
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                showToast(res.msg, 'success', '保存成功');
            } else {
                showToast(res.msg, 'error');
            }
        },
        error: function() {
            showToast('网络错误', 'error');
        }
    });
}

// 违禁词管理
function renderBannedWords() {
    if (bannedWordsData.length === 0) {
        $('#bannedList').html(`
            <div class="empty-state">
                <i class="fa fa-ban"></i>
                <div class="empty-state-title">暂无违禁词</div>
                <div class="empty-state-desc">点击上方「添加违禁词」按钮添加</div>
            </div>
        `);
        return;
    }
    
    var html = '';
    bannedWordsData.forEach(function(word, index) {
        html += '<div class="banned-item">';
        html += '<input type="text" class="form-control" placeholder="违禁词" value="' + word + '" onchange="updateBannedWord(' + index + ', this.value)">';
        html += '<div class="actions">';
        html += '<button class="btn btn-danger btn-sm" onclick="removeBannedWord(' + index + ')"><i class="fa fa-trash"></i></button>';
        html += '</div>';
        html += '</div>';
    });
    
    $('#bannedList').html(html);
}

function addBannedWord() {
    bannedWordsData.push('');
    renderBannedWords();
}

function updateBannedWord(index, value) {
    bannedWordsData[index] = value;
}

function removeBannedWord(index) {
    bannedWordsData.splice(index, 1);
    renderBannedWords();
}

function saveBannedWords() {
    bannedWordsData = bannedWordsData.filter(function(word) {
        return word && word.trim() !== '';
    });
    
    $.ajax({
        url: '../chat_api.php?action=save_banned_words',
        type: 'POST',
        data: { words: JSON.stringify(bannedWordsData) },
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                showToast(res.msg, 'success', '保存成功');
            } else {
                showToast(res.msg, 'error');
            }
        },
        error: function() {
            showToast('网络错误', 'error');
        }
    });
}

// Toast弹窗
function showToast(message, type = 'info', title = '') {
    var icons = {
        success: 'fa-check-circle',
        warning: 'fa-exclamation-circle',
        error: 'fa-times-circle',
        info: 'fa-info-circle'
    };
    
    var titles = {
        success: '成功',
        warning: '警告',
        error: '错误',
        info: '提示'
    };

    var toast = document.createElement('div');
    toast.className = 'cs-toast ' + type;
    toast.innerHTML = `
        <div class="cs-toast-icon">
            <i class="fa ${icons[type]}"></i>
        </div>
        <div class="cs-toast-content">
            ${title || titles[type] ? '<div class="cs-toast-title">' + (title || titles[type]) + '</div>' : ''}
            <div class="cs-toast-message">${message}</div>
        </div>
        <button class="cs-toast-close" onclick="this.parentElement.classList.add('fade-out'); setTimeout(() => this.parentElement.remove(), 300);">
            <i class="fa fa-times"></i>
        </button>
    `;

    document.getElementById('toastOverlay').appendChild(toast);

    setTimeout(() => {
        toast.classList.add('fade-out');
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

// 替代原有弹窗函数
function showSuccessAlert(msg, title) { showToast(msg, 'success', title); }
function showErrorAlert(msg) { showToast(msg, 'error'); }
</script>