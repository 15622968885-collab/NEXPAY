<?php
@header('Content-Type: text/html; charset=UTF-8');
include("../includes/common.php");
include './head.php';
$title=_elang('menu.cs_keyword');
?>
<style>
/* ============== 容器样式 ============== */
.keyword-container {
    padding: 24px;
}

/* ============== 头部 ============== */
.keyword-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 12px;
}

.keyword-title {
    font-size: 18px;
    font-weight: 600;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}

.keyword-title i {
    color: #3b82f6;
}

.keyword-actions {
    display: flex;
    gap: 8px;
}

.keyword-search-box {
    display: flex;
    align-items: center;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 8px 14px;
    gap: 8px;
    min-width: 240px;
}

.keyword-search-box i {
    color: #94a3b8;
}

.keyword-search-box input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 14px;
    color: #0f172a;
    outline: none;
}

.keyword-search-box input::placeholder {
    color: #94a3b8;
}

/* ============== 卡片样式 ============== */
.keyword-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.04);
    border: 1px solid #f1f5f9;
    overflow: hidden;
}

.keyword-card-header {
    padding: 16px 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.keyword-card-title {
    font-size: 14px;
    font-weight: 600;
    color: #0f172a;
}

.keyword-card-count {
    font-size: 12px;
    color: #64748b;
    background: #f1f5f9;
    padding: 2px 8px;
    border-radius: 10px;
}

.keyword-list {
    padding: 12px;
}

.keyword-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s;
}

.keyword-item:hover {
    background: #f8fafc;
}

.keyword-item.active {
    background: linear-gradient(90deg, rgba(59, 130, 246, 0.08) 0%, transparent 100%);
}

.keyword-rank {
    width: 24px;
    height: 24px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 600;
    background: #f1f5f9;
    color: #64748b;
}

.keyword-rank.top-1 {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    color: #fff;
}

.keyword-rank.top-2 {
    background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
    color: #fff;
}

.keyword-rank.top-3 {
    background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
    color: #fff;
}

.keyword-word {
    flex: 1;
    font-size: 14px;
    font-weight: 500;
    color: #0f172a;
}

.keyword-count-bar {
    flex: 1;
    height: 6px;
    background: #f1f5f9;
    border-radius: 3px;
    overflow: hidden;
}

.keyword-count-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #60a5fa 0%, #3b82f6 100%);
    border-radius: 3px;
    transition: width 0.5s ease;
}

.keyword-count {
    width: 48px;
    text-align: right;
    font-size: 13px;
    font-weight: 600;
    color: #3b82f6;
    font-feature-settings: "tnum";
}

.keyword-add-time {
    font-size: 12px;
    color: #94a3b8;
}

.keyword-actions-cell {
    display: flex;
    gap: 4px;
}

.keyword-action-btn {
    width: 28px;
    height: 28px;
    border: none;
    background: transparent;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #94a3b8;
    transition: all 0.2s;
}

.keyword-action-btn:hover {
    background: #f1f5f9;
    color: #3b82f6;
}

.keyword-action-btn.delete:hover {
    background: #fef2f2;
    color: #ef4444;
}

.keyword-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 48px;
    color: #94a3b8;
}

.keyword-empty i {
    font-size: 40px;
    margin-bottom: 12px;
    color: #cbd5e1;
}

.keyword-empty-text {
    font-size: 14px;
}

.keyword-empty-hint {
    font-size: 12px;
    margin-top: 4px;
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

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
    border-radius: 8px;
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

.btn-outline:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* ============== 统计卡片 ============== */
.keyword-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.keyword-stat-card {
    background: #fff;
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    border: 1px solid #f1f5f9;
}

.keyword-stat-label {
    font-size: 12px;
    color: #64748b;
    margin-bottom: 6px;
}

.keyword-stat-value {
    font-size: 24px;
    font-weight: 700;
    color: #0f172a;
    font-feature-settings: "tnum";
}

.keyword-stat-trend {
    font-size: 11px;
    color: #10b981;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 2px;
}

.keyword-stat-trend.negative {
    color: #ef4444;
}

/* ============== 表格样式 ============== */
.keyword-table {
    width: 100%;
    border-collapse: collapse;
}

.keyword-table th,
.keyword-table td {
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #f1f5f9;
}

.keyword-table th {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.keyword-table tbody tr:hover {
    background: #f8fafc;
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

@media (max-width: 768px) {
    .keyword-container {
        padding: 16px;
    }
    
    .keyword-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .keyword-search-box {
        min-width: auto;
    }
    
    .keyword-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .keyword-table th:nth-child(4),
    .keyword-table td:nth-child(4) {
        display: none;
    }
}
</style>

<div class="keyword-container">
    <!-- Toast容器 -->
    <div class="cs-toast-overlay" id="toastOverlay"></div>

    <div class="keyword-header">
        <div class="keyword-title">
            <i class="fa fa-tags"></i>
            <span><?php echo _elang('menu.cs_keyword'); ?></span>
        </div>
        <div class="keyword-actions">
            <button class="btn btn-outline btn-sm" onclick="recalculateKeywords()" id="refreshBtn">
                <i class="fa fa-refresh"></i> <?php echo _elang('menu.refresh_hot'); ?>
            </button>
            <div class="keyword-search-box">
                <i class="fa fa-search"></i>
                <input type="text" id="keywordSearch" placeholder="<?php echo _elang('common.search'); ?>...">
            </div>
        </div>
    </div>

    <div class="keyword-stats">
        <div class="keyword-stat-card">
            <div class="keyword-stat-label"><?php echo _elang('menu.total'); ?></div>
            <div class="keyword-stat-value" id="statTotal">0</div>
            <div class="keyword-stat-trend">
                <i class="fa fa-arrow-up"></i> <?php echo _elang('menu.today_add'); ?>
            </div>
        </div>
        <div class="keyword-stat-card">
            <div class="keyword-stat-label"><?php echo _elang('menu.total_count'); ?></div>
            <div class="keyword-stat-value" id="statTotalCount">0</div>
            <div class="keyword-stat-trend">
                <i class="fa fa-arrow-up"></i> +12%
            </div>
        </div>
        <div class="keyword-stat-card">
            <div class="keyword-stat-label"><?php echo _elang('menu.hot_keywords'); ?></div>
            <div class="keyword-stat-value" id="statHot">0</div>
            <div class="keyword-stat-trend">
                <i class="fa fa-flame"></i> TOP10
            </div>
        </div>
        <div class="keyword-stat-card">
            <div class="keyword-stat-label"><?php echo _elang('menu.today_add'); ?></div>
            <div class="keyword-stat-value" id="statToday">0</div>
            <div class="keyword-stat-trend">
                <i class="fa fa-plus-circle"></i> <?php echo _elang('menu.count'); ?>
            </div>
        </div>
    </div>

    <div class="keyword-card">
        <div class="keyword-card-header">
            <div class="keyword-card-title"><?php echo _elang('menu.keyword_hot_rank'); ?></div>
            <div class="keyword-card-count" id="keywordCount">0 <?php echo _elang('menu.keywords'); ?></div>
        </div>
        <div class="keyword-list" id="keywordList">
            <div class="keyword-empty">
                <i class="fa fa-tags"></i>
                <div class="keyword-empty-text"><?php echo _elang('menu.no_keyword_data'); ?></div>
                <div class="keyword-empty-hint"><?php echo _elang('menu.click_add_keyword'); ?></div>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    loadKeywords();
    
    $('#keywordSearch').on('input', function() {
        let keyword = $(this).val().trim();
        filterKeywords(keyword);
    });
});

function loadKeywords() {
    $.ajax({
        url: '../chat_api.php?action=get_all_keywords',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                let keywords = res.data;
                renderKeywords(keywords);
                updateStats(keywords);
            }
        }
    });
}

function renderKeywords(keywords) {
    if (keywords.length === 0) {
        $('#keywordList').html(`
            <div class="keyword-empty">
                <i class="fa fa-tags"></i>
                <div class="keyword-empty-text"><?php echo _elang('menu.no_keyword_data'); ?></div>
                <div class="keyword-empty-hint"><?php echo _elang('menu.click_add_keyword'); ?></div>
            </div>
        `);
        return;
    }
    
    let maxCount = 0;
    keywords.forEach(function(item) {
        if (item.count > maxCount) maxCount = item.count;
    });
    
    let html = '<table class="keyword-table"><thead><tr><th><?php echo _elang('menu.rank'); ?></th><th><?php echo _elang('menu.keywords'); ?></th><th><?php echo _elang('menu.hot'); ?></th><th><?php echo _elang('menu.add_time'); ?></th><th><?php echo _elang('common.action'); ?></th></tr></thead><tbody>';
    
    keywords.forEach(function(item, index) {
        let rankClass = index < 3 ? 'top-' + (index + 1) : '';
        let percentage = maxCount > 0 ? Math.round((item.count / maxCount) * 100) : 0;
        
        html += '<tr>';
        html += '<td><span class="keyword-rank ' + rankClass + '">' + (index + 1) + '</span></td>';
        html += '<td><span class="keyword-word">' + item.keyword + '</span></td>';
        html += '<td style="width:120px;">';
        html += '<div class="keyword-count-bar"><div class="keyword-count-bar-fill" style="width:' + percentage + '%"></div></div>';
        html += '<div class="keyword-count">' + (item.count || 0) + '</div>';
        html += '</td>';
        html += '<td><span class="keyword-add-time">' + (item.add_time || '-') + '</span></td>';
        html += '<td>';
        html += '<div class="keyword-actions-cell">';
        html += '<button class="keyword-action-btn delete" title="<?php echo _elang('common.delete'); ?>" onclick="deleteKeyword(\'' + item.keyword + '\')"><i class="fa fa-trash"></i></button>';
        html += '</div>';
        html += '</td>';
        html += '</tr>';
    });
    
    html += '</tbody></table>';
    
    $('#keywordList').html(html);
}

function updateStats(keywords) {
    let total = keywords.length;
    let totalCount = keywords.reduce(function(sum, item) {
        return sum + (parseInt(item.count) || 0);
    }, 0);
    let hot = keywords.filter(function(item) {
        return parseInt(item.count) > 0;
    }).slice(0, 10).length;
    
    $('#statTotal').text(total);
    $('#statTotalCount').text(totalCount);
    $('#statHot').text(hot);
    $('#keywordCount').text(total + ' <?php echo _elang('menu.keywords'); ?>');
    
    let today = new Date().toDateString();
    let todayCount = keywords.filter(function(item) {
        return item.add_time && new Date(item.add_time).toDateString() === today;
    }).length;
    $('#statToday').text(todayCount);
}

function filterKeywords(keyword) {
    $.ajax({
        url: '../chat_api.php?action=get_all_keywords',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                let keywords = res.data;
                if (keyword) {
                    keywords = keywords.filter(function(item) {
                        return item.keyword.indexOf(keyword) > -1;
                    });
                }
                renderKeywords(keywords);
            }
        }
    });
}

function deleteKeyword(keyword) {
    if (!confirm('<?php echo _elang('menu.confirm_delete'); ?>「' + keyword + '」?')) {
        return;
    }
    
    $.ajax({
        url: '../chat_api.php?action=delete_keyword',
        type: 'POST',
        data: { keyword: keyword },
        dataType: 'json',
        success: function(res) {
            if (res.code === 1) {
                showToast('<?php echo _elang('menu.delete_success'); ?>', 'success');
                loadKeywords();
            } else {
                showToast(res.msg, 'error');
            }
        }
    });
}

function recalculateKeywords() {
    let btn = document.getElementById('refreshBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-refresh fa-spin"></i> <?php echo _elang('menu.calculating'); ?>';
    }
    
    $.ajax({
        url: '../chat_api.php?action=recalculate_keywords',
        type: 'POST',
        dataType: 'json',
        success: function(res) {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-refresh"></i> <?php echo _elang('menu.refresh_hot'); ?>';
            }
            if (res.code === 1) {
                showToast(res.msg, 'success');
                loadKeywords();
            } else {
                showToast(res.msg, 'error');
            }
        },
        error: function() {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-refresh"></i> <?php echo _elang('menu.refresh_hot'); ?>';
            }
            showToast('<?php echo _elang('menu.network_error'); ?>', 'error');
        }
    });
}

function showToast(message, type = 'info') {
    let icons = {
        success: 'fa-check-circle',
        warning: 'fa-exclamation-circle',
        error: 'fa-times-circle',
        info: 'fa-info-circle'
    };
    
    let toast = document.createElement('div');
    toast.className = 'cs-toast ' + type;
    toast.innerHTML = `
        <div class="cs-toast-icon">
            <i class="fa ${icons[type]}"></i>
        </div>
        <div class="cs-toast-content">
            <div class="cs-toast-message">${message}</div>
        </div>
        <button class="cs-toast-close" onclick="this.parentElement.classList.add('fade-out'); setTimeout(() => this.parentElement.remove(), 300);">
            <i class="fa fa-times"></i>
        </button>
    `;
    
    if (!document.getElementById('toastOverlay')) {
        let overlay = document.createElement('div');
        overlay.id = 'toastOverlay';
        overlay.className = 'cs-toast-overlay';
        document.body.appendChild(overlay);
    }
    
    document.getElementById('toastOverlay').appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('fade-out');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
</script>

<?php include './foot.php'; ?>