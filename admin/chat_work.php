<?php
include("../includes/common.php");
include './head.php';
$title='客服工作台';

$cs_config = ['avatar' => '', 'name' => '在线客服'];

$assets_dir = ROOT . 'admin/assets/';
if(!is_dir($assets_dir)){
    mkdir($assets_dir, 0755, true);
}

$avatar_file = $assets_dir . 'chat_avatar.json';
$names_file = $assets_dir . 'chat_cs_names.json';

if(file_exists($avatar_file)){
    $avatar_config = json_decode(file_get_contents($avatar_file), true);
    if($avatar_config && isset($avatar_config['avatars']) && !empty($avatar_config['avatars'])){
        $cs_config['avatar'] = $avatar_config['avatars'][array_rand($avatar_config['avatars'])];
    }
}

if(file_exists($names_file)){
    $names_config = json_decode(file_get_contents($names_file), true);
    if($names_config && isset($names_config['names']) && !empty($names_config['names'])){
        $cs_config['name'] = $names_config['names'][array_rand($names_config['names'])];
    }
}
?>
<style>
/* ============== 工作台容器 ============== */
.cs-workbench {
    position: relative;
    height: calc(100vh - 110px);
    min-height: 600px;
    margin-top: 16px;
    border-radius: 18px;
    background: linear-gradient(135deg, #eef2ff 0%, #f5f7fb 60%, #f8fafc 100%);
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.04);
    overflow: hidden;
    display: flex;
}

.cs-workbench::before {
    content: '';
    position: absolute;
    top: -120px;
    right: -120px;
    width: 360px;
    height: 360px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.18) 0%, transparent 70%);
    pointer-events: none;
    z-index: 0;
}

.cs-workbench::after {
    content: '';
    position: absolute;
    bottom: -160px;
    left: 30%;
    width: 420px;
    height: 420px;
    background: radial-gradient(circle, rgba(139, 92, 246, 0.10) 0%, transparent 70%);
    pointer-events: none;
    z-index: 0;
}

/* ============== 移动端标签栏 ============== */
.cs-mobile-tabs {
    display: none;
    position: relative;
    z-index: 5;
    background: #fff;
    border-bottom: 1px solid #e2e8f0;
    padding: 8px 12px;
    gap: 6px;
}

.cs-mobile-tabs button {
    flex: 1;
    padding: 10px 8px;
    border: none;
    background: transparent;
    color: #64748b;
    font-size: 13px;
    font-weight: 500;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.cs-mobile-tabs button.active {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
}

.cs-mobile-tabs button i {
    font-size: 14px;
}

/* ============== 三栏布局 ============== */
.cs-col {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    background: #ffffff;
    margin: 16px 0;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.04);
    overflow: hidden;
    min-width: 0;
}

.cs-col-left {
    width: 320px;
    flex-shrink: 0;
    margin-left: 16px;
}

.cs-col-middle {
    flex: 1;
    margin: 16px 12px;
    min-width: 0;
}

.cs-col-right {
    width: 300px;
    flex-shrink: 0;
    margin-right: 16px;
    overflow-y: auto;
}

/* ============== SaaS风格弹窗 ============== */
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
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 
        0 10px 40px rgba(15, 23, 42, 0.12),
        0 1px 3px rgba(15, 23, 42, 0.06);
    border: 1px solid #f1f5f9;
    min-width: 280px;
    max-width: 400px;
    animation: toastSlideIn 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    overflow: hidden;
}

@keyframes toastSlideIn {
    from {
        opacity: 0;
        transform: translateX(100%);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes toastFadeOut {
    from {
        opacity: 1;
        transform: translateX(0);
    }
    to {
        opacity: 0;
        transform: translateX(100%);
    }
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

.cs-toast.success .cs-toast-icon { 
    background: rgba(16, 185, 129, 0.1); 
    color: #10b981; 
}
.cs-toast.warning .cs-toast-icon { 
    background: rgba(245, 158, 11, 0.1); 
    color: #f59e0b; 
}
.cs-toast.error .cs-toast-icon { 
    background: rgba(239, 68, 68, 0.1); 
    color: #ef4444; 
}
.cs-toast.info .cs-toast-icon { 
    background: rgba(59, 130, 246, 0.1); 
    color: #3b82f6; 
}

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

/* ============== 关键词检测样式 ============== */
.cs-keyword-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.cs-keyword-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
    color: #94a3b8;
    font-size: 12px;
    width: 100%;
}

.cs-keyword-empty i {
    font-size: 20px;
    margin-bottom: 6px;
}

.cs-keyword-item {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.08) 0%, rgba(99, 102, 241, 0.08) 100%);
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 16px;
    cursor: pointer;
    transition: all 0.2s;
}

.cs-keyword-item:hover {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
    border-color: rgba(59, 130, 246, 0.4);
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.15);
}

.cs-keyword-text {
    font-size: 12px;
    color: #3b82f6;
    font-weight: 500;
}

.cs-keyword-count {
    font-size: 11px;
    color: #64748b;
    background: rgba(148, 163, 184, 0.15);
    padding: 2px 6px;
    border-radius: 10px;
}

.cs-keyword-item:hover .cs-keyword-count {
    background: rgba(59, 130, 246, 0.2);
    color: #3b82f6;
}

.cs-keyword-add {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border: 1.5px dashed #cbd5e1;
    border-radius: 16px;
    color: #94a3b8;
    cursor: pointer;
    transition: all 0.2s;
}

.cs-keyword-add:hover {
    border-color: #3b82f6;
    color: #3b82f6;
    background: rgba(59, 130, 246, 0.05);
}

/* ============== 左侧 - 会话列表 ============== */
.cs-panel-header {
    padding: 18px 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    position: relative;
}

.cs-cs-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 600;
    font-size: 16px;
    box-shadow: 0 4px 10px rgba(59, 130, 246, 0.25);
    overflow: hidden;
    flex-shrink: 0;
}

.cs-cs-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cs-panel-header-info {
    flex: 1;
    min-width: 0;
}

.cs-panel-header-title {
    font-size: 15px;
    font-weight: 600;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 6px;
}

.cs-panel-header-title i {
    font-size: 12px;
    color: #94a3b8;
    cursor: pointer;
    transition: color 0.2s;
}

.cs-panel-header-title i:hover {
    color: #3b82f6;
}

.cs-dropdown {
    position: absolute;
    top: calc(100% + 8px);
    right: 16px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(15, 23, 42, 0.12), 0 1px 3px rgba(15, 23, 42, 0.06);
    border: 1px solid #f1f5f9;
    min-width: 140px;
    padding: 6px 0;
    display: none;
    z-index: 100;
    animation: dropdownIn 0.2s ease-out;
}

@keyframes dropdownIn {
    from { opacity: 0; transform: translateY(-8px); }
    to { opacity: 1; transform: translateY(0); }
}

.cs-dropdown.show {
    display: block;
}

.cs-dropdown-item {
    padding: 10px 16px;
    font-size: 13px;
    color: #334155;
    cursor: pointer;
    transition: background 0.2s;
}

.cs-dropdown-item:hover {
    background: #f8fafc;
}

.cs-dropdown-divider {
    height: 1px;
    background: #f1f5f9;
    margin: 6px 0;
}

.cs-panel-header-sub {
    font-size: 12px;
    color: #94a3b8;
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.cs-panel-header-actions {
    display: flex;
    gap: 4px;
}

.cs-icon-btn {
    width: 30px;
    height: 30px;
    border: none;
    background: transparent;
    color: #94a3b8;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
}

.cs-icon-btn:hover {
    background: #f1f5f9;
    color: #3b82f6;
}

/* 标签切换 (会话/话术) */
.cs-tabs {
    display: flex;
    padding: 0 20px;
    border-bottom: 1px solid #f1f5f9;
    gap: 24px;
    flex-shrink: 0;
}

.cs-tab {
    padding: 12px 0;
    font-size: 14px;
    font-weight: 500;
    color: #94a3b8;
    cursor: pointer;
    position: relative;
    transition: color 0.2s;
    background: none;
    border: none;
}

.cs-tab.active {
    color: #3b82f6;
    font-weight: 600;
}

.cs-tab.active::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #3b82f6 0%, #6366f1 100%);
    border-radius: 2px 2px 0 0;
}

/* 工具栏 */
.cs-list-toolbar {
    padding: 10px 16px;
    display: flex;
    align-items: center;
    gap: 8px;
    border-bottom: 1px solid #f1f5f9;
    flex-shrink: 0;
}

.cs-tab-content {
    height: calc(100% - 100px);
    overflow-y: auto;
}

.cs-script-list {
    padding: 12px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.cs-script-item {
    padding: 14px;
    background: #fafbfc;
    border: 1px solid #f1f5f9;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s;
}

.cs-script-item:hover {
    background: #f1f5f9;
    border-color: #e2e8f0;
    transform: translateX(4px);
}

.cs-script-phrase {
    font-size: 14px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 6px;
}

.cs-script-reply {
    font-size: 13px;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 8px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.cs-script-category {
    display: inline-block;
    padding: 2px 8px;
    background: rgba(59, 130, 246, 0.08);
    border-radius: 10px;
    font-size: 11px;
    color: #3b82f6;
}

.cs-checkbox {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #64748b;
    cursor: pointer;
    user-select: none;
}

.cs-checkbox input {
    width: 14px;
    height: 14px;
    accent-color: #3b82f6;
    cursor: pointer;
}

.cs-mini-btn {
    padding: 4px 10px;
    font-size: 12px;
    color: #ef4444;
    background: transparent;
    border: 1px solid #fecaca;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.cs-mini-btn:hover {
    background: #fef2f2;
    border-color: #ef4444;
}

/* 客户列表 */
.cs-user-list {
    flex: 1;
    overflow-y: auto;
    padding: 8px 0;
}

.cs-user-item {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    cursor: pointer;
    transition: all 0.2s;
    border-left: 3px solid transparent;
}

.cs-user-item:hover {
    background: #f8fafc;
}

.cs-user-item.active {
    background: linear-gradient(90deg, rgba(59, 130, 246, 0.08) 0%, transparent 100%);
    border-left-color: #3b82f6;
}

.cs-user-item.active::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: linear-gradient(180deg, #3b82f6 0%, #6366f1 100%);
    border-radius: 0 2px 2px 0;
}

.cs-user-item .user-checkbox {
    position: absolute;
    left: 6px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 2;
}

.cs-user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 600;
    font-size: 14px;
    flex-shrink: 0;
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
}

.cs-user-avatar.color-1 { background: linear-gradient(135deg, #f43f5e 0%, #ec4899 100%); }
.cs-user-avatar.color-2 { background: linear-gradient(135deg, #06b6d4 0%, #0ea5e9 100%); }
.cs-user-avatar.color-3 { background: linear-gradient(135deg, #10b981 0%, #14b8a6 100%); }
.cs-user-avatar.color-4 { background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%); }
.cs-user-avatar.color-5 { background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%); }
.cs-user-avatar.color-6 { background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%); }

.cs-user-content {
    flex: 1;
    min-width: 0;
}

.cs-user-name-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 4px;
    gap: 8px;
}

.cs-user-name {
    font-size: 14px;
    font-weight: 600;
    color: #0f172a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.cs-user-time {
    font-size: 11px;
    color: #94a3b8;
    flex-shrink: 0;
}

.cs-user-preview {
    font-size: 12px;
    color: #64748b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    padding-right: 20px;
}

.cs-user-badge {
    position: absolute;
    right: 20px;
    bottom: 12px;
    min-width: 18px;
    height: 18px;
    padding: 0 5px;
    background: linear-gradient(135deg, #ef4444 0%, #f43f5e 100%);
    color: #fff;
    font-size: 11px;
    font-weight: 600;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
}

.cs-user-item .user-checkbox {
    position: absolute;
    left: 4px;
    top: 50%;
    transform: translateY(-50%);
}

/* ============== 中间 - 聊天区 ============== */
.cs-chat-header {
    padding: 16px 24px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
    background: linear-gradient(180deg, #ffffff 0%, #fafbff 100%);
}

.cs-chat-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.cs-chat-title h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #0f172a;
}

.cs-chat-title-sub {
    font-size: 12px;
    color: #94a3b8;
}

.cs-chat-actions {
    display: flex;
    gap: 4px;
}

.cs-chat-content {
    flex: 1;
    overflow-y: auto;
    padding: 24px;
    background:
        radial-gradient(circle at 20% 30%, rgba(99, 102, 241, 0.04) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(59, 130, 246, 0.04) 0%, transparent 50%),
        #fafbff;
    scroll-behavior: smooth;
}

.cs-message {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
    max-width: 75%;
    animation: messageIn 0.3s ease-out;
}

@keyframes messageIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

.cs-message.cs {
    align-self: flex-start;
}

.cs-message.user {
    flex-direction: row-reverse;
    margin-left: auto;
}

.cs-message-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 600;
    font-size: 13px;
    flex-shrink: 0;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.cs-message.cs .cs-message-avatar {
    background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
}

.cs-message.user .cs-message-avatar {
    background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
}

.cs-message-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cs-message-bubble {
    padding: 12px 16px;
    border-radius: 14px;
    font-size: 14px;
    line-height: 1.6;
    color: #1e293b;
    word-wrap: break-word;
    position: relative;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}

.cs-message.cs .cs-message-bubble {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #fff;
    border-top-left-radius: 4px;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
}

.cs-message.user .cs-message-bubble {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-top-right-radius: 4px;
}

.cs-message-time {
    font-size: 11px;
    color: #94a3b8;
    margin-top: 6px;
    padding: 0 4px;
}

.cs-message.user .cs-message-time {
    text-align: right;
}

.cs-message-actions {
    margin-top: 4px;
    opacity: 0;
    transition: opacity 0.2s;
}

.cs-message:hover .cs-message-actions {
    opacity: 1;
}

.cs-msg-delete {
    background: none;
    border: none;
    color: #94a3b8;
    font-size: 11px;
    cursor: pointer;
    padding: 2px 6px;
    border-radius: 4px;
    transition: all 0.2s;
}

.cs-msg-delete:hover {
    background: #fef2f2;
    color: #ef4444;
}

.cs-typing {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.cs-typing span {
    width: 6px;
    height: 6px;
    background: #94a3b8;
    border-radius: 50%;
    animation: typing 1.2s infinite;
}

.cs-typing span:nth-child(2) { animation-delay: 0.2s; }
.cs-typing span:nth-child(3) { animation-delay: 0.4s; }

@keyframes typing {
    0%, 60%, 100% { transform: translateY(0); opacity: 0.4; }
    30% { transform: translateY(-4px); opacity: 1; }
}

/* 快捷回复栏 */
.cs-quick-reply {
    padding: 8px 20px;
    background: #fff;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
    overflow-x: auto;
    white-space: nowrap;
    scrollbar-width: thin;
}

.cs-quick-reply::-webkit-scrollbar {
    height: 4px;
}

.cs-quick-reply::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 2px;
}

.cs-quick-tag {
    padding: 6px 12px;
    font-size: 12px;
    color: #475569;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    flex-shrink: 0;
}

.cs-quick-tag:hover {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(99, 102, 241, 0.1) 100%);
    color: #3b82f6;
    border-color: rgba(59, 130, 246, 0.3);
}

/* 输入区 */
.cs-chat-input {
    padding: 16px 20px;
    background: #fff;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

.cs-input-wrapper {
    flex: 1;
    display: flex;
    align-items: center;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 24px;
    padding: 0 16px;
    transition: all 0.2s;
}

.cs-input-wrapper:focus-within {
    background: #fff;
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.08);
}

.cs-input-action {
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    padding: 6px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.cs-input-action:hover {
    color: #3b82f6;
    background: rgba(59, 130, 246, 0.08);
}

.cs-input-wrapper input {
    flex: 1;
    border: none;
    background: transparent;
    padding: 10px 8px;
    font-size: 14px;
    color: #0f172a;
    outline: none;
}

.cs-input-wrapper input::placeholder {
    color: #94a3b8;
}

.cs-send-btn {
    width: 44px;
    height: 44px;
    border: none;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    flex-shrink: 0;
}

.cs-send-btn:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
}

.cs-send-btn:active:not(:disabled) {
    transform: translateY(0);
}

.cs-send-btn:disabled {
    background: #cbd5e1;
    box-shadow: none;
    cursor: not-allowed;
}

.cs-send-btn i {
    font-size: 16px;
    margin-left: 2px;
}

/* ============== 右侧 - 客户信息 ============== */
.cs-profile {
    text-align: center;
    padding: 28px 20px 20px;
    border-bottom: 1px solid #f1f5f9;
    position: relative;
    background: linear-gradient(180deg, rgba(99, 102, 241, 0.04) 0%, transparent 100%);
}

.cs-profile-avatar {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 28px;
    margin: 0 auto 12px;
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.3);
    position: relative;
}

.cs-profile-avatar::after {
    content: '';
    position: absolute;
    bottom: 4px;
    right: 4px;
    width: 14px;
    height: 14px;
    background: #10b981;
    border: 3px solid #fff;
    border-radius: 50%;
}

.cs-profile-name {
    font-size: 16px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 4px;
}

.cs-profile-sub {
    font-size: 12px;
    color: #94a3b8;
}

/* 咨询历史 */
.cs-section {
    padding: 20px;
    border-bottom: 1px solid #f1f5f9;
}

.cs-section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.cs-section-title {
    font-size: 14px;
    font-weight: 600;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 6px;
}

.cs-section-title i {
    color: #3b82f6;
    font-size: 14px;
}

.cs-section-more {
    font-size: 12px;
    color: #94a3b8;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 2px;
    transition: color 0.2s;
}

.cs-section-more:hover {
    color: #3b82f6;
}

.cs-history-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
}

.cs-history-item {
    aspect-ratio: 1;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
    cursor: pointer;
    transition: all 0.2s;
    color: #fff;
    position: relative;
    overflow: hidden;
}

.cs-history-item::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(255, 255, 255, 0.15);
    opacity: 0;
    transition: opacity 0.2s;
}

.cs-history-item:hover::before {
    opacity: 1;
}

.cs-history-item:hover {
    transform: translateY(-2px);
}

.cs-history-item.h1 { background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%); }
.cs-history-item.h2 { background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); }
.cs-history-item.h3 { background: linear-gradient(135deg, #34d399 0%, #10b981 100%); }
.cs-history-item.h4 { background: linear-gradient(135deg, #fb923c 0%, #f97316 100%); }

.cs-history-item i {
    font-size: 18px;
    position: relative;
    z-index: 1;
}

.cs-history-item span {
    font-size: 10px;
    position: relative;
    z-index: 1;
}

/* 满意度评分 */
.cs-rating {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 16px;
}

.cs-rating-card {
    padding: 14px;
    border-radius: 12px;
    text-align: center;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.06) 0%, rgba(59, 130, 246, 0.06) 100%);
    border: 1px solid rgba(99, 102, 241, 0.1);
}

.cs-rating-card.warn {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.06) 0%, rgba(249, 115, 22, 0.06) 100%);
    border-color: rgba(245, 158, 11, 0.15);
}

.cs-rating-label {
    font-size: 11px;
    color: #64748b;
    margin-bottom: 6px;
}

.cs-rating-value {
    font-size: 22px;
    font-weight: 700;
    color: #3b82f6;
    font-feature-settings: "tnum";
}

.cs-rating-card.warn .cs-rating-value {
    color: #f59e0b;
}

.cs-rating-bars {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.cs-rating-row {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 12px;
}

.cs-rating-stars {
    color: #94a3b8;
    width: 36px;
    flex-shrink: 0;
    font-feature-settings: "tnum";
}

.cs-rating-bar {
    flex: 1;
    height: 6px;
    background: #f1f5f9;
    border-radius: 3px;
    overflow: hidden;
}

.cs-rating-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #60a5fa 0%, #3b82f6 100%);
    border-radius: 3px;
    transition: width 0.6s ease;
}

/* 空状态 */
.cs-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    color: #94a3b8;
    text-align: center;
}

.cs-empty i {
    font-size: 48px;
    color: #cbd5e1;
    margin-bottom: 12px;
}

.cs-empty .text {
    font-size: 13px;
}

/* ============== 滚动条 ============== */
.cs-user-list::-webkit-scrollbar,
.cs-chat-content::-webkit-scrollbar,
.cs-col-right::-webkit-scrollbar {
    width: 6px;
}

.cs-user-list::-webkit-scrollbar-track,
.cs-chat-content::-webkit-scrollbar-track,
.cs-col-right::-webkit-scrollbar-track {
    background: transparent;
}

.cs-user-list::-webkit-scrollbar-thumb,
.cs-chat-content::-webkit-scrollbar-thumb,
.cs-col-right::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 3px;
}

.cs-user-list::-webkit-scrollbar-thumb:hover,
.cs-chat-content::-webkit-scrollbar-thumb:hover,
.cs-col-right::-webkit-scrollbar-thumb:hover {
    background: #cbd5e1;
}

/* ============== 响应式 ============== */
@media (max-width: 1200px) {
    .cs-col-right {
        width: 260px;
    }
    .cs-col-left {
        width: 280px;
    }
}

@media (max-width: 992px) {
    .cs-workbench {
        flex-direction: column;
        height: auto;
        min-height: 500px;
    }

    .cs-mobile-tabs {
        display: flex;
    }

    .cs-col {
        margin: 0;
        border-radius: 0;
        box-shadow: none;
        width: 100% !important;
        display: none;
    }

    .cs-col-left, .cs-col-middle, .cs-col-right {
        display: none;
    }

    .cs-col.cs-show {
        display: flex;
    }

    .cs-col-left { order: 1; }
    .cs-col-middle { order: 2; }
    .cs-col-right { order: 3; }

    .cs-col-middle {
        min-height: 500px;
    }

    .cs-workbench {
        border-radius: 12px;
    }

    .cs-message {
        max-width: 88%;
    }
}

@media (max-width: 576px) {
    .cs-chat-header {
        padding: 12px 16px;
    }
    .cs-chat-content {
        padding: 16px;
    }
    .cs-chat-input {
        padding: 12px;
    }
    .cs-message-avatar {
        width: 32px;
        height: 32px;
        font-size: 12px;
    }
    .cs-message-bubble {
        font-size: 13px;
        padding: 10px 12px;
    }
    .cs-history-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .cs-col-left {
        min-height: 400px;
    }
}
</style>

<div class="cs-workbench">
    <!-- 移动端标签 -->
    <div class="cs-mobile-tabs">
        <button class="active" data-target="left">
            <i class="fa fa-comments"></i> 会话
        </button>
        <button data-target="middle">
            <i class="fa fa-commenting"></i> 聊天
        </button>
        <button data-target="right">
            <i class="fa fa-user-circle"></i> 客户
        </button>
    </div>

    <!-- 左侧：会话列表 -->
    <div class="cs-col cs-col-left cs-show" id="panelLeft">
        <div class="cs-panel-header">
            <div class="cs-cs-avatar" id="csAvatar">
                <?php if(!empty($cs_config['avatar'])): ?>
                <img src="../assets/img/cs_avatar/<?php echo $cs_config['avatar']; ?>" alt="">
                <?php else: ?>
                <?php echo mb_substr($cs_config['name'], 0, 1); ?>
                <?php endif; ?>
            </div>
            <div class="cs-panel-header-info">
                <div class="cs-panel-header-title" onclick="toggleCsDropdown()">
                    <span><?php echo $cs_config['name']; ?></span>
                    <i class="fa fa-chevron-down" id="csDropdownIcon"></i>
                </div>
                <div class="cs-panel-header-sub">在线客服 · 等待接听</div>
            </div>
            <!-- 客服下拉菜单 -->
            <div class="cs-dropdown" id="csDropdown">
                <div class="cs-dropdown-item">当前在线</div>
                <div class="cs-dropdown-divider"></div>
                <div class="cs-dropdown-item" onclick="goToChatConfig()">客服配置</div>
                <div class="cs-dropdown-item" onclick="openKeywordPage()">关键词管理</div>
            </div>
            <div class="cs-panel-header-actions">
                <button class="cs-icon-btn" title="刷新" onclick="loadUserList()">
                    <i class="fa fa-refresh"></i>
                </button>
            </div>
        </div>

        <div class="cs-tabs">
            <button class="cs-tab active" data-tab="session">会话</button>
            <button class="cs-tab" data-tab="script">话术</button>
        </div>

        <!-- 会话列表 -->
        <div class="cs-tab-content" id="tabSession">
            <div class="cs-list-toolbar">
                <label class="cs-checkbox">
                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                    <span>全选</span>
                </label>
                <button class="cs-mini-btn" onclick="deleteSelectedUsers()">
                    <i class="fa fa-trash"></i> 删除
                </button>
            </div>

            <div class="cs-user-list" id="userList">
                <div class="cs-empty">
                    <i class="fa fa-spinner fa-spin"></i>
                    <div class="text">正在加载...</div>
                </div>
            </div>
        </div>

        <!-- 话术列表 -->
        <div class="cs-tab-content" id="tabScript" style="display:none;">
            <div class="cs-script-list" id="scriptList">
                <div class="cs-empty">
                    <i class="fa fa-spinner fa-spin"></i>
                    <div class="text">正在加载...</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 中间：聊天区 -->
    <div class="cs-col cs-col-middle" id="panelMiddle">
        <div class="cs-chat-header">
            <div class="cs-chat-title">
                <div>
                    <h3 id="chatTitle">在线客服</h3>
                    <div class="cs-chat-title-sub" id="chatSubtitle">请选择一个用户开始对话</div>
                </div>
            </div>
            <div class="cs-chat-actions">
                <button class="cs-icon-btn" id="deleteCurrentUserBtn" style="display:none;" onclick="deleteCurrentUser()" title="删除当前用户">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </div>

        <div class="cs-chat-content" id="chatContent">
            <div class="cs-empty">
                <i class="fa fa-comments-o"></i>
                <div class="text">选择一个用户开始对话</div>
            </div>
        </div>

        <div class="cs-quick-reply" id="quickReply" style="display:none;">
            <span class="cs-quick-tag"><i class="fa fa-smile-o"></i> 您好</span>
            <span class="cs-quick-tag"><i class="fa fa-question-circle"></i> 请问还在吗</span>
            <span class="cs-quick-tag"><i class="fa fa-clock-o"></i> 稍等片刻</span>
            <span class="cs-quick-tag"><i class="fa fa-check"></i> 感谢您的咨询</span>
        </div>

        <div class="cs-chat-input" id="chatInput" style="display:none;">
            <div class="cs-input-wrapper">
                <button class="cs-input-action" title="表情">
                    <i class="fa fa-smile-o"></i>
                </button>
                <input type="text" id="messageInput" placeholder="请输入消息...">
                <button class="cs-input-action" title="附件">
                    <i class="fa fa-paperclip"></i>
                </button>
            </div>
            <button class="cs-send-btn" id="sendBtn" onclick="sendMessage()" title="发送">
                <i class="fa fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <!-- 右侧：客户信息 -->
    <div class="cs-col cs-col-right" id="panelRight">
        <div class="cs-profile">
            <div class="cs-profile-avatar" id="profileAvatar">
                <i class="fa fa-user"></i>
            </div>
            <div class="cs-profile-name" id="profileName">客户姓名</div>
            <div class="cs-profile-sub" id="profileSub">IP: --</div>
        </div>

        <div class="cs-section">
            <div class="cs-section-header">
                <div class="cs-section-title">
                    <i class="fa fa-history"></i> 对话统计
                </div>
            </div>
            <div class="cs-history-grid">
                <div class="cs-history-item h1">
                    <i class="fa fa-comments"></i>
                    <span>总消息</span>
                    <em id="statTotalMsgs" style="font-size:14px;font-style:normal;font-weight:600;margin-top:2px;">0</em>
                </div>
                <div class="cs-history-item h2">
                    <i class="fa fa-headphones"></i>
                    <span>客服消息</span>
                    <em id="statCsMsgs" style="font-size:14px;font-style:normal;font-weight:600;margin-top:2px;">0</em>
                </div>
                <div class="cs-history-item h3">
                    <i class="fa fa-user"></i>
                    <span>用户消息</span>
                    <em id="statUserMsgs" style="font-size:14px;font-style:normal;font-weight:600;margin-top:2px;">0</em>
                </div>
                <div class="cs-history-item h4">
                    <i class="fa fa-star"></i>
                    <span>满意度</span>
                    <em id="statSatisfaction" style="font-size:14px;font-style:normal;font-weight:600;margin-top:2px;">0.0</em>
                </div>
            </div>
        </div>

        <div class="cs-section">
            <div class="cs-section-header">
                <div class="cs-section-title">
                    <i class="fa fa-tags"></i> 关键词检测
                </div>
                <div class="cs-section-more" onclick="openKeywordPage()">
                    管理 <i class="fa fa-angle-right"></i>
                </div>
            </div>
            <div class="cs-keyword-list" id="keywordList">
                <div class="cs-keyword-empty">
                    <i class="fa fa-tags"></i>
                    <span>暂无关键词数据</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast弹窗容器 -->
<div class="cs-toast-overlay" id="toastOverlay"></div>

<script>
let currentUserUuid = '';
let refreshSeconds = 3;
let csTipAudio = '/assets/message.mp3';
let lastUserUnreadCount = {};
let selectedUsers = new Set();
let csAvatar = '<?php echo $cs_config['avatar']; ?>';
let csName = '<?php echo $cs_config['name']; ?>';
let lastMessageIds = [];
let lastScrollHeight = 0;
let wasAtBottom = true;

// Toast弹窗函数
function showToast(message, type = 'info', title = '') {
    let icons = {
        success: 'fa-check-circle',
        warning: 'fa-exclamation-circle',
        error: 'fa-times-circle',
        info: 'fa-info-circle'
    };
    
    let titles = {
        success: '成功',
        warning: '警告',
        error: '错误',
        info: '提示'
    };

    let toast = document.createElement('div');
    toast.className = 'cs-toast ' + type;
    toast.innerHTML = `
        <div class="cs-toast-icon">
            <i class="fa ${icons[type]}"></i>
        </div>
        <div class="cs-toast-content">
            ${title || titles[type] ? `<div class="cs-toast-title">${title || titles[type]}</div>` : ''}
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

// 替换原有弹窗函数
function showSuccessAlert(msg) { showToast(msg, 'success'); }
function showWarningAlert(msg) { showToast(msg, 'warning'); }
function showErrorAlert(msg) { showToast(msg, 'error'); }

window.onload = function() {
    getSettings();
    loadUserList();

    $('#messageInput').keydown(function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    // 移动端标签切换
    document.querySelectorAll('.cs-mobile-tabs button').forEach(function(btn){
        btn.addEventListener('click', function(){
            var target = this.getAttribute('data-target');
            document.querySelectorAll('.cs-mobile-tabs button').forEach(function(b){ b.classList.remove('active'); });
            this.classList.add('active');
            document.querySelectorAll('.cs-col').forEach(function(c){ c.classList.remove('cs-show'); });
            document.getElementById('panel' + target.charAt(0).toUpperCase() + target.slice(1)).classList.add('cs-show');
        });
    });

    // 会话/话术 标签切换
    document.querySelectorAll('.cs-tab').forEach(function(btn){
        btn.addEventListener('click', function(){
            document.querySelectorAll('.cs-tab').forEach(function(b){ b.classList.remove('active'); });
            this.classList.add('active');
            
            var tab = this.getAttribute('data-tab');
            document.querySelectorAll('.cs-tab-content').forEach(function(content){
                content.style.display = 'none';
            });
            
            if(tab === 'session'){
                document.getElementById('tabSession').style.display = 'block';
            } else if(tab === 'script'){
                document.getElementById('tabScript').style.display = 'block';
                loadScripts();
            }
        });
    });

    // 快捷回复标签
    document.querySelectorAll('.cs-quick-tag').forEach(function(tag){
        tag.addEventListener('click', function(){
            var text = this.textContent.trim();
            var input = document.getElementById('messageInput');
            input.value = (input.value ? input.value + ' ' : '') + text;
            input.focus();
        });
    });
};

function getSettings() {
    $.ajax({
        url: '../chat_api.php?action=get_settings',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                refreshSeconds = parseInt(res.data.refresh_seconds);
                setInterval(loadUserList, refreshSeconds * 1000);
                setInterval(function() {
                    if (currentUserUuid) {
                        loadMessages();
                    }
                }, refreshSeconds * 1000);
            }
        }
    });
}

function getAvatarColor(idx) {
    return 'color-' + ((idx % 6) + 1);
}

function getInitial(name) {
    if (!name) return '客';
    return name.charAt(0).toUpperCase();
}

function loadUserList() {
    $.ajax({
        url: '../chat_api.php?action=get_users',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                let users = res.data;
                let html = '';

                if (users.length === 0) {
                    html = '<div class="cs-empty"><i class="fa fa-inbox"></i><div class="text">暂无在线用户</div></div>';
                    selectedUsers.clear();
                    updateSelectAllState();
                } else {
                    users.forEach(function(item, idx) {
                        let activeClass = currentUserUuid === item.user_uuid ? 'active' : '';
                        let unreadHtml = item.unread_count > 0 ? '<span class="cs-user-badge">' + item.unread_count + '</span>' : '';
                        let checkedAttr = selectedUsers.has(item.user_uuid) ? 'checked' : '';
                        let shortId = item.user_uuid.substring(0, 8);
                        let avatarColor = getAvatarColor(idx);
                        
                        // 使用用户真实名字和头像
                        let displayName = item.user_name || '客户 ' + shortId;
                        let initial = item.user_name ? getInitial(item.user_name) : getInitial(shortId);
                        let avatarHtml = '';
                        
                        if (item.user_avatar) {
                            avatarHtml = '<img src="' + item.user_avatar + '" alt="" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">';
                        } else {
                            avatarHtml = initial;
                        }

                        html += '<div class="cs-user-item ' + activeClass + '" onclick="selectUser(\'' + item.user_uuid + '\')">';
                        html += '<input type="checkbox" class="user-checkbox" value="' + item.user_uuid + '" ' + checkedAttr + ' onclick="event.stopPropagation(); toggleUserSelect(\'' + item.user_uuid + '\')">';
                        html += '<div class="cs-user-avatar ' + (item.user_avatar ? '' : avatarColor) + '">' + avatarHtml + '</div>';
                        html += '<div class="cs-user-content">';
                        html += '<div class="cs-user-name-row">';
                        html += '<div class="cs-user-name">' + displayName + '</div>';
                        html += '<div class="cs-user-time">' + (item.last_active ? item.last_active.substring(11, 16) : '') + '</div>';
                        html += '</div>';
                        html += '<div class="cs-user-preview">IP: ' + (item.user_ip || '-') + '</div>';
                        html += '</div>';
                        html += unreadHtml;
                        html += '</div>';

                        if (lastUserUnreadCount[item.user_uuid] === undefined) {
                            lastUserUnreadCount[item.user_uuid] = item.unread_count;
                        } else if (item.unread_count > lastUserUnreadCount[item.user_uuid] && item.unread_count > 0) {
                            playTipAudio();
                            showMessage(displayName + ' 发送了新消息', 'info');
                        }
                        lastUserUnreadCount[item.user_uuid] = item.unread_count;
                    });
                }

                $('#userList').html(html);
                updateSelectAllState();
            }
        }
    });
}

function loadScripts() {
    $.ajax({
        url: '../chat_api.php?action=get_shortcuts',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                let shortcuts = res.data;
                if (shortcuts.length === 0) {
                    $('#scriptList').html(`
                        <div class="cs-empty">
                            <i class="fa fa-comment-smile"></i>
                            <div class="text">暂无快捷话术</div>
                            <div class="text" style="font-size:12px;">在客服配置中添加快捷回复</div>
                        </div>
                    `);
                    return;
                }
                
                let html = '';
                shortcuts.forEach(function(script) {
                    if (!script.enabled) return;
                    html += `
                        <div class="cs-script-item" onclick="useScript('${script.phrase}', '${script.reply.replace(/'/g, "\\'")}')">
                            <div class="cs-script-phrase">${script.phrase}</div>
                            <div class="cs-script-reply">${script.reply}</div>
                            <div class="cs-script-category">${getCategoryName(script.category)}</div>
                        </div>
                    `;
                });
                $('#scriptList').html(html);
            }
        }
    });
}

function getCategoryName(category) {
    let names = {
        'greeting': '问候语',
        'faq': '常见问题',
        'closing': '结束语',
        'other': '其他'
    };
    return names[category] || '其他';
}

function useScript(phrase, reply) {
    document.getElementById('messageInput').value = reply;
    document.querySelectorAll('.cs-tab').forEach(function(b){ b.classList.remove('active'); });
    document.querySelector('.cs-tab[data-tab="session"]').classList.add('active');
    document.querySelectorAll('.cs-tab-content').forEach(function(content){
        content.style.display = 'none';
    });
    document.getElementById('tabSession').style.display = 'block';
}

function toggleSelectAll() {
    let isChecked = $('#selectAll').prop('checked');
    $('.user-checkbox').each(function() {
        let uuid = $(this).val();
        if (isChecked) {
            selectedUsers.add(uuid);
            $(this).prop('checked', true);
        } else {
            selectedUsers.delete(uuid);
            $(this).prop('checked', false);
        }
    });
}

function updateSelectAllState() {
    let total = $('.user-checkbox').length;
    let checked = selectedUsers.size;
    if (total === 0) {
        $('#selectAll').prop('checked', false);
        $('#selectAll').prop('indeterminate', false);
    } else if (checked === total) {
        $('#selectAll').prop('checked', true);
        $('#selectAll').prop('indeterminate', false);
    } else if (checked > 0) {
        $('#selectAll').prop('checked', false);
        $('#selectAll').prop('indeterminate', true);
    } else {
        $('#selectAll').prop('checked', false);
        $('#selectAll').prop('indeterminate', false);
    }
}

function selectUser(userUuid) {
    currentUserUuid = userUuid;
    let shortId = userUuid.substring(0, 8);
    $('#chatTitle').text('与客户 ' + shortId + ' 对话中');
    $('#chatSubtitle').text('正在为客户提供服务');
    $('#chatInput').show();
    $('#quickReply').show();
    $('#deleteCurrentUserBtn').show();

    // 更新右侧客户信息
    $('#profileAvatar').text(shortId.charAt(0).toUpperCase());

    // 调用API获取用户统计信息
    loadUserStats(userUuid);

    loadMessages();
    loadUserList();

    // 移动端自动切换到聊天面板
    if (window.innerWidth <= 992) {
        document.querySelectorAll('.cs-mobile-tabs button').forEach(function(b){ b.classList.remove('active'); });
        document.querySelector('.cs-mobile-tabs button[data-target="middle"]').classList.add('active');
        document.querySelectorAll('.cs-col').forEach(function(c){ c.classList.remove('cs-show'); });
        document.getElementById('panelMiddle').classList.add('cs-show');
    }
}

// 加载用户统计信息
function loadUserStats(userUuid) {
    $.ajax({
        url: '../chat_api.php?action=get_user_stats&user_uuid=' + encodeURIComponent(userUuid),
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                let stats = res.data;
                let userInfo = stats.user_info;
                let shortId = userUuid.substring(0, 8);

                // 更新客户信息头部
                $('#profileName').text('客户 ' + shortId);
                $('#profileSub').text('IP: ' + userInfo.user_ip);

                // 更新咨询历史统计
                $('#statTotalMsgs').text(stats.total_messages);
                $('#statCsMsgs').text(stats.cs_messages);
                $('#statUserMsgs').text(stats.user_messages);
                $('#statSatisfaction').text(stats.satisfaction.toFixed(1));
            }
        }
    });
    
    // 加载关键词统计
    loadKeywordStats(userUuid);
}

// 加载关键词统计
function loadKeywordStats(userUuid) {
    $.ajax({
        url: '../chat_api.php?action=get_keyword_stats&user_uuid=' + encodeURIComponent(userUuid),
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                let keywords = res.data;
                let html = '';
                
                if (keywords.length === 0) {
                    html = '<div class="cs-keyword-empty"><i class="fa fa-tags"></i><span>暂无关键词数据</span></div>';
                } else {
                    keywords.forEach(function(item) {
                        html += '<div class="cs-keyword-item" onclick="addKeywordToLibrary(\'' + item.word + '\')" title="点击归库">';
                        html += '<span class="cs-keyword-text">' + item.word + '</span>';
                        html += '<span class="cs-keyword-count">' + item.count + '</span>';
                        html += '</div>';
                    });
                    html += '<div class="cs-keyword-add" onclick="openKeywordPage()" title="管理关键词"><i class="fa fa-plus"></i></div>';
                }
                
                $('#keywordList').html(html);
            }
        }
    });
}

// 打开关键词管理页面
function openKeywordPage() {
    // 在当前页面跳转，保持侧边栏
    window.location.href = './chat_keyword.php';
}

// 将关键词添加到词库
function addKeywordToLibrary(word) {
    $.ajax({
        url: '../chat_api.php?action=add_keyword',
        type: 'POST',
        data: { word: word },
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                showToast('关键词「' + word + '」已加入词库', 'success');
                // 刷新关键词列表
                if (currentUserUuid) {
                    loadKeywordStats(currentUserUuid);
                }
            } else {
                showErrorAlert(res.msg);
            }
        },
        error: function() {
            showErrorAlert('网络错误');
        }
    });
}

function loadMessages() {
    $.ajax({
        url: '../chat_api.php?action=get_messages',
        type: 'POST',
        data: { user_uuid: currentUserUuid },
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                let messages = res.data;
                let userInfo = res.user_info || {};
                let content = $('#chatContent');
                
                // 记录滚动状态
                let scrollTop = content.scrollTop();
                let scrollHeight = content[0].scrollHeight;
                let clientHeight = content[0].clientHeight;
                let isAtBottom = scrollHeight - scrollTop - clientHeight < 50;
                
                // 获取当前已存在的消息ID
                let existingIds = [];
                content.find('.cs-message[data-id]').each(function() {
                    existingIds.push(String($(this).data('id'))); // 统一转换为字符串
                });

                // 空消息状态处理
                if (messages.length === 0) {
                    if (content.find('.cs-empty').length === 0) {
                        content.html('<div class="cs-empty"><i class="fa fa-commenting-o"></i><div class="text">暂无对话消息</div></div>');
                    }
                    return;
                }

                // 移除空状态提示
                content.find('.cs-empty').remove();

                // 生成消息HTML的辅助函数
                function buildMessageHtml(item) {
                    let senderType = item.sender_type === 'cs' ? 'cs' : 'user';
                    let avatarHtml = '';
                    if (senderType === 'cs') {
                        if (csAvatar) {
                            avatarHtml = '<img src="../assets/img/cs_avatar/' + csAvatar + '" alt="">';
                        } else {
                            avatarHtml = '<i class="fa fa-headphones"></i>';
                        }
                    } else {
                        // 用户消息：使用真实头像
                        if (userInfo.user_avatar) {
                            avatarHtml = '<img src="' + userInfo.user_avatar + '" alt="" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">';
                        } else {
                            avatarHtml = '<i class="fa fa-user"></i>';
                        }
                    }
                    return '<div class="cs-message ' + senderType + '" data-id="' + item.id + '">' +
                        '<div class="cs-message-avatar">' + avatarHtml + '</div>' +
                        '<div>' +
                        '<div class="cs-message-bubble">' + item.message_content + '</div>' +
                        '<div class="cs-message-time">' + item.send_time + '</div>' +
                        '<div class="cs-message-actions"><button class="cs-msg-delete" onclick="deleteMessage(' + item.id + ')"><i class="fa fa-trash"></i> 删除</button></div>' +
                        '</div>' +
                        '</div>';
                }

                // 增量更新：只添加新消息
                let newHtml = '';
                let newIds = [];
                messages.forEach(function(item) {
                    newIds.push(String(item.id));
                    // 只渲染新的或不存在的内容
                    if (!existingIds.includes(String(item.id))) {
                        newHtml += buildMessageHtml(item);
                    }
                });

                // 如果是新消息，追加到末尾
                if (newHtml) {
                    content.append(newHtml);
                }

                // 智能滚动：如果之前在底部，新消息来时自动滚到底部
                if (isAtBottom || messages.length > existingIds.length || existingIds.length === 0) {
                    content.scrollTop(content[0].scrollHeight);
                } else {
                    // 保持当前滚动位置
                    content.scrollTop(scrollTop);
                }
            }
        }
    });
}

function sendMessage() {
    if (!currentUserUuid) {
        showWarningAlert('请先选择一个用户');
        return;
    }

    let message = $('#messageInput').val().trim();
    if (!message) {
        showWarningAlert('请输入回复内容');
        return;
    }

    let $btn = $('#sendBtn');
    $btn.prop('disabled', true);

    $.ajax({
        url: '../chat_api.php?action=send_message',
        type: 'POST',
        data: {
            user_uuid: currentUserUuid,
            sender_type: 'cs',
            message: message
        },
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                $('#messageInput').val('');
                loadMessages();
                // 不再显示发送成功提示
            } else {
                showErrorAlert(res.msg);
            }
            $btn.prop('disabled', false);
        },
        error: function() {
            showErrorAlert('网络错误');
            $btn.prop('disabled', false);
        }
    });
}

function playTipAudio() {
    let audio = new Audio(csTipAudio);
    audio.play().catch(function(err) {
        console.log('提示音播放失败:', err);
    });
}

// 下拉菜单切换
function toggleCsDropdown() {
    let dropdown = document.getElementById('csDropdown');
    let icon = document.getElementById('csDropdownIcon');
    
    if (dropdown.classList.contains('show')) {
        dropdown.classList.remove('show');
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    } else {
        dropdown.classList.add('show');
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    }
}

function goToChatConfig() {
    window.open('./chat_set.php', '_blank');
}

function goToKeywordPage() {
    window.open('./chat_keyword.php', '_blank');
}

// 点击页面其他地方关闭下拉菜单
document.addEventListener('click', function(e) {
    let dropdown = document.getElementById('csDropdown');
    let title = document.querySelector('.cs-panel-header-title');
    if (dropdown && title && !title.contains(e.target)) {
        dropdown.classList.remove('show');
        document.getElementById('csDropdownIcon').classList.remove('fa-chevron-up');
        document.getElementById('csDropdownIcon').classList.add('fa-chevron-down');
    }
});

function deleteMessage(messageId) {
    if (!confirm('确定要删除这条消息吗？')) {
        return;
    }

    $.ajax({
        url: '../chat_api.php?action=delete_message',
        type: 'POST',
        cache: false,
        data: { message_id: messageId },
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                loadMessages();
                showSuccessAlert('删除成功');
            } else {
                showErrorAlert(res.msg);
            }
        },
        error: function() {
            showErrorAlert('网络错误');
        }
    });
}

function deleteCurrentUser() {
    if (!currentUserUuid) {
        showWarningAlert('请先选择一个用户');
        return;
    }

    if (!confirm('确定要删除当前用户及其所有聊天记录吗？')) {
        return;
    }

    $.ajax({
        url: '../chat_api.php?action=delete_user',
        type: 'POST',
        cache: false,
        data: { user_uuid: currentUserUuid },
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                currentUserUuid = '';
                $('#chatTitle').text('在线客服');
                $('#chatSubtitle').text('请选择一个用户开始对话');
                $('#chatInput').hide();
                $('#quickReply').hide();
                $('#deleteCurrentUserBtn').hide();
                $('#chatContent').html('<div class="cs-empty"><i class="fa fa-comments-o"></i><div class="text">选择一个用户开始对话</div></div>');
                selectedUsers.delete(currentUserUuid);
                loadUserList();
                showSuccessAlert('删除成功');
            } else {
                showErrorAlert(res.msg);
            }
        },
        error: function() {
            showErrorAlert('网络错误');
        }
    });
}

function deleteSelectedUsers() {
    if (selectedUsers.size === 0) {
        showWarningAlert('请先选择要删除的用户');
        return;
    }

    if (!confirm('确定要删除选中的 ' + selectedUsers.size + ' 个用户及其所有聊天记录吗？')) {
        return;
    }

    let uuids = Array.from(selectedUsers);

    $.ajax({
        url: '../chat_api.php?action=delete_users',
        type: 'POST',
        cache: false,
        data: { user_uuids: uuids },
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                if (currentUserUuid && selectedUsers.has(currentUserUuid)) {
                    currentUserUuid = '';
                    $('#chatTitle').text('在线客服');
                    $('#chatSubtitle').text('请选择一个用户开始对话');
                    $('#chatInput').hide();
                    $('#quickReply').hide();
                    $('#deleteCurrentUserBtn').hide();
                    $('#chatContent').html('<div class="cs-empty"><i class="fa fa-comments-o"></i><div class="text">选择一个用户开始对话</div></div>');
                }
                selectedUsers.clear();
                loadUserList();
                showSuccessAlert('批量删除成功');
            } else {
                showErrorAlert(res.msg);
            }
        },
        error: function() {
            showErrorAlert('网络错误');
        }
    });
}
</script>
<?php include './foot.php'; ?>
