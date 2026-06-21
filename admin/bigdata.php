<?php
@header('Content-Type: text/html; charset=UTF-8');
include("../includes/common.php");

$is_pro = \lib\ProCheck::verify();

$title='数据大屏';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>数据大屏 - 运营监控中心</title>
    <!-- 在iframe中显示时自动适配 -->
    <script>
        (function() {
            if(window.self !== window.top) {
                document.documentElement.classList.add('in-iframe');
            }
        })();
    </script>
    <script src="../assets/js/echarts.min.js?v=20240612"></script>
    <script src="../assets/js/echarts-gl.min.js?v=20240612"></script>
    <script src="assets/bigdata/js/china.js?v=20240612"></script>
    <script src="/assets/vendor/jquery/3.4.1/jquery.min.js?v=20240612"></script>
    <style>
        /* ========== 科技感深蓝主题 ========== */
        :root {
            --bg-primary: #030b1a;
            --bg-secondary: #0a1628;
            --bg-card: rgba(6, 18, 38, 0.95);
            --accent-cyan: #00f0ff;
            --accent-blue: #4facfe;
            --accent-purple: #a855f7;
            --accent-pink: #f472b6;
            --accent-gold: #fbbf24;
            --accent-green: #34d399;
            --accent-red: #f87171;
            --accent-orange: #f97316;
            --text-primary: #e0f2fe;
            --text-secondary: rgba(224, 242, 254, 0.75);
            --text-muted: rgba(224, 242, 254, 0.45);
            --border-glow: rgba(0, 240, 255, 0.3);
            --card-border: rgba(79, 172, 254, 0.25);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft Yahei", "PingFang SC", -apple-system, BlinkMacSystemFont, sans-serif; }
        html, body { width: 100%; height: 100%; overflow: hidden; background: var(--bg-primary); color: var(--text-primary); }

        /* ========== 背景效果 ========== */
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background:
                radial-gradient(ellipse at 20% 20%, rgba(0, 240, 255, 0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(168, 85, 247, 0.06) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 50%, rgba(79, 172, 254, 0.04) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* ========== 加载动画 - 炫酷科技感 ========== */
        .loading-screen {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: var(--bg-primary);
            display: flex; justify-content: center; align-items: center;
            z-index: 9999;
            overflow: hidden;
        }
        .loading-screen.hidden {
            animation: fadeOutScreen 1s ease forwards;
        }
        @keyframes fadeOutScreen {
            0% { opacity: 1; }
            100% { opacity: 0; pointer-events: none; }
        }
        .loader-container {
            text-align: center;
            position: relative;
        }
        /* 六边形网格背景 */
        .loader-bg {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 400px; height: 400px;
            background-image:
                linear-gradient(30deg, rgba(0, 240, 255, 0.03) 12%, transparent 12.5%, transparent 87%, rgba(0, 240, 255, 0.03) 87.5%, rgba(0, 240, 255, 0.03)),
                linear-gradient(150deg, rgba(0, 240, 255, 0.03) 12%, transparent 12.5%, transparent 87%, rgba(0, 240, 255, 0.03) 87.5%, rgba(0, 240, 255, 0.03)),
                linear-gradient(30deg, rgba(0, 240, 255, 0.03) 12%, transparent 12.5%, transparent 87%, rgba(0, 240, 255, 0.03) 87.5%, rgba(0, 240, 255, 0.03)),
                linear-gradient(150deg, rgba(0, 240, 255, 0.03) 12%, transparent 12.5%, transparent 87%, rgba(0, 240, 255, 0.03) 87.5%, rgba(0, 240, 255, 0.03)),
                linear-gradient(60deg, rgba(79, 172, 254, 0.04) 25%, transparent 25.5%, transparent 75%, rgba(79, 172, 254, 0.04) 75%, rgba(79, 172, 254, 0.04)),
                linear-gradient(60deg, rgba(79, 172, 254, 0.04) 25%, transparent 25.5%, transparent 75%, rgba(79, 172, 254, 0.04) 75%, rgba(79, 172, 254, 0.04));
            background-size: 80px 140px;
            background-position: 0 0, 0 0, 40px 70px, 40px 70px, 0 0, 40px 70px;
            animation: hexMove 20s linear infinite;
            opacity: 0.6;
        }
        @keyframes hexMove {
            0% { background-position: 0 0, 0 0, 40px 70px, 40px 70px, 0 0, 40px 70px; }
            100% { background-position: 80px 140px, 80px 140px, 120px 210px, 120px 210px, 80px 140px, 120px 210px; }
        }
        /* 主加载环 */
        .loader-ring {
            width: 120px; height: 120px;
            position: relative;
            margin: 0 auto;
        }
        .loader-ring::before,
        .loader-ring::after {
            content: '';
            position: absolute;
            border-radius: 50%;
        }
        .loader-ring::before {
            inset: 0;
            border: 3px solid transparent;
            border-top-color: var(--accent-cyan);
            border-right-color: var(--accent-cyan);
            animation: spin 1.2s cubic-bezier(0.68, -0.55, 0.27, 1.55) infinite;
            box-shadow: 0 0 30px var(--accent-cyan), inset 0 0 30px rgba(0, 240, 255, 0.1);
        }
        .loader-ring::after {
            inset: 15px;
            border: 2px solid transparent;
            border-bottom-color: var(--accent-purple);
            border-left-color: var(--accent-blue);
            animation: spin 0.9s cubic-bezier(0.68, -0.55, 0.27, 1.55) infinite reverse;
            box-shadow: 0 0 20px var(--accent-purple);
        }
        /* 内部脉冲 */
        .loader-pulse {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 60px; height: 60px;
            background: radial-gradient(circle, var(--accent-cyan) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulse 1.5s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: translate(-50%, -50%) scale(0.5); opacity: 0.5; }
            50% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
        }
        /* 外部光环 */
        .loader-glow {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 180px; height: 180px;
            border: 1px solid rgba(0, 240, 255, 0.2);
            border-radius: 50%;
            animation: glowExpand 2s ease-in-out infinite;
        }
        .loader-glow:nth-child(2) {
            animation-delay: 0.5s;
            width: 220px; height: 220px;
        }
        @keyframes glowExpand {
            0%, 100% { transform: translate(-50%, -50%) scale(0.8); opacity: 0.3; }
            50% { transform: translate(-50%, -50%) scale(1.1); opacity: 0.6; }
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .loader-text { margin-top: 40px; position: relative; z-index: 2; }
        .loader-text .main {
            font-size: 26px; font-weight: 700;
            color: var(--accent-cyan);
            letter-spacing: 12px;
            text-shadow: 0 0 30px rgba(0, 240, 255, 0.8), 0 0 60px rgba(0, 240, 255, 0.4);
            animation: textGlow 2s ease-in-out infinite;
        }
        @keyframes textGlow {
            0%, 100% { text-shadow: 0 0 30px rgba(0, 240, 255, 0.8), 0 0 60px rgba(0, 240, 255, 0.4); }
            50% { text-shadow: 0 0 40px rgba(0, 240, 255, 1), 0 0 80px rgba(0, 240, 255, 0.6), 0 0 120px rgba(0, 240, 255, 0.3); }
        }
        .loader-text .sub {
            font-size: 12px;
            color: var(--text-muted);
            letter-spacing: 6px;
            margin-top: 12px;
            animation: blink 1s step-end infinite;
        }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        /* 进度条 */
        .loader-progress {
            width: 200px;
            height: 2px;
            background: rgba(0, 240, 255, 0.1);
            margin: 20px auto 0;
            border-radius: 2px;
            overflow: hidden;
        }
        .loader-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--accent-cyan), var(--accent-blue), var(--accent-purple));
            animation: progressMove 2s ease-in-out infinite;
        }
        @keyframes progressMove {
            0% { width: 0%; margin-left: 0; }
            50% { width: 70%; margin-left: 15%; }
            100% { width: 0%; margin-left: 100%; }
        }

        /* ========== 主布局 ========== */
        .main-container { width: 100%; height: 100%; display: flex; flex-direction: column; position: relative; z-index: 1; }

        /* ========== 顶部标题栏 ========== */
        .header {
            height: 80px;
            display: flex; align-items: center; justify-content: center;
            position: relative; z-index: 10; flex-shrink: 0;
            background: linear-gradient(180deg, rgba(6, 18, 38, 0.9) 0%, transparent 100%);
        }
        .header-decoration {
            position: absolute; bottom: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent-cyan), var(--accent-blue), var(--accent-purple), transparent);
            box-shadow: 0 0 20px var(--accent-cyan);
        }
        .header-decoration::before {
            content: '';
            position: absolute; top: -8px; left: 50%; transform: translateX(-50%);
            width: 200px; height: 8px;
            background: radial-gradient(ellipse, var(--accent-cyan), transparent);
            filter: blur(4px);
        }
        .header-content { position: relative; z-index: 2; display: flex; align-items: center; gap: 30px; }
        .header-title {
            font-size: 28px; font-weight: 700; letter-spacing: 10px;
            background: linear-gradient(135deg, #fff 0%, var(--accent-cyan) 50%, var(--accent-blue) 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-shadow: 0 0 30px rgba(0, 240, 255, 0.3);
            filter: drop-shadow(0 0 10px rgba(0, 240, 255, 0.3));
        }
        .header-info { display: flex; align-items: center; gap: 20px; font-size: 13px; color: var(--text-secondary); }
        .header-time { color: var(--accent-cyan); font-weight: 600; font-family: 'DIN Alternate', monospace; font-size: 16px; text-shadow: 0 0 10px rgba(0, 240, 255, 0.5); }
        .header-badge { display: flex; align-items: center; gap: 6px; padding: 4px 12px; background: rgba(0, 240, 255, 0.1); border: 1px solid rgba(0, 240, 255, 0.3); border-radius: 20px; font-size: 11px; }
        .header-badge .count { color: var(--accent-green); font-weight: 700; }
        .fullscreen-btn {
            background: rgba(0, 240, 255, 0.1);
            border: 1px solid rgba(0, 240, 255, 0.3);
            border-radius: 8px;
            color: var(--accent-cyan);
            cursor: pointer;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            width: 32px; height: 32px;
        }
        .fullscreen-btn:hover {
            background: rgba(0, 240, 255, 0.2);
            border-color: rgba(0, 240, 255, 0.6);
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.3);
            transform: scale(1.1);
        }
        .fullscreen-btn svg { width: 16px; height: 16px; }
        .fullscreen-btn.active svg path { d: path('M8 3v3a2 2 0 0 1-2 2H3m18 0h-3a2 2 0 0 1-2-2V3m0 18v-3a2 2 0 0 1 2-2h3M3 16h3a2 2 0 0 1 2 2v3'); }

        /* ========== 全局切换按钮 ========== */
        .global-switch {
            display: flex;
            background: rgba(0, 0, 0, 0.6);
            border-radius: 30px;
            padding: 4px;
            border: 1px solid rgba(0, 240, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 240, 255, 0.2), inset 0 0 20px rgba(0, 0, 0, 0.5);
        }
        .global-switch-btn {
            padding: 10px 28px;
            font-size: 14px; font-weight: 600;
            color: var(--text-muted);
            cursor: pointer;
            border-radius: 26px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            user-select: none;
            position: relative;
            overflow: hidden;
        }
        .global-switch-btn::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s;
        }
        .global-switch-btn:hover::before {
            transform: translateX(100%);
        }
        .global-switch-btn.active {
            color: #fff;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            box-shadow: 0 0 25px rgba(0, 240, 255, 0.5), 0 0 50px rgba(0, 240, 255, 0.2);
            text-shadow: 0 0 10px rgba(255,255,255,0.5);
        }
        .global-switch-btn.active.service {
            background: linear-gradient(135deg, var(--accent-green), var(--accent-cyan));
            box-shadow: 0 0 25px rgba(52, 211, 153, 0.5), 0 0 50px rgba(52, 211, 153, 0.2);
        }
        .global-switch-btn:hover:not(.active) {
            color: var(--text-secondary);
            background: rgba(0, 240, 255, 0.1);
        }
        .switch-icon {
            display: inline-block;
            width: 18px; height: 18px;
            margin-right: 8px;
            vertical-align: middle;
        }

        /* ========== 内容区网格 ========== */
        .content-grid {
            flex: 1; min-height: 0;
            display: grid;
            grid-template-columns: 380px 1fr 380px;
            grid-template-rows: 1fr;
            gap: 16px;
            padding: 16px;
        }

        /* ========== 左右面板 ========== */
        .side-panel { display: flex; flex-direction: column; gap: 16px; min-height: 0; }

        /* ========== 科技感卡片 ========== */
        .card {
            position: relative;
            flex: 1;
            min-height: 200px;
            background: var(--bg-card);
            border: 1px solid var(--card-border);
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.5s ease;
        }
        .card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-cyan), var(--accent-blue), var(--accent-purple));
        }
        .card.service-mode::before {
            background: linear-gradient(90deg, var(--accent-green), var(--accent-cyan), var(--accent-blue));
        }
        .card::after {
            content: '';
            position: absolute; top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(0, 240, 255, 0.02) 0%, transparent 50%);
            pointer-events: none;
        }
        /* 卡片角落装饰 */
        .card-corner { position: absolute; width: 20px; height: 20px; z-index: 3; }
        .card-corner.tl { top: 0; left: 0; border-top: 2px solid var(--accent-cyan); border-left: 2px solid var(--accent-cyan); }
        .card-corner.tr { top: 0; right: 0; border-top: 2px solid var(--accent-cyan); border-right: 2px solid var(--accent-cyan); }
        .card-corner.bl { bottom: 0; left: 0; border-bottom: 2px solid var(--accent-blue); border-left: 2px solid var(--accent-blue); }
        .card-corner.br { bottom: 0; right: 0; border-bottom: 2px solid var(--accent-blue); border-right: 2px solid var(--accent-blue); }

        .card-inner { position: relative; z-index: 2; height: 100%; display: flex; flex-direction: column; }
        .card-title {
            position: relative;
            font-size: 15px; font-weight: 600; color: var(--text-primary);
            padding: 14px 18px;
            border-bottom: 1px solid rgba(0, 240, 255, 0.15);
            display: flex; justify-content: space-between; align-items: center;
            flex-shrink: 0;
        }
        .card-title::before {
            content: '';
            position: absolute; left: 0; bottom: -1px;
            width: 60px; height: 2px;
            background: linear-gradient(90deg, var(--accent-cyan), transparent);
        }
        .card-title-text { display: flex; align-items: center; gap: 8px; }
        .card-title-text::before {
            content: '';
            width: 4px; height: 16px;
            background: linear-gradient(180deg, var(--accent-cyan), var(--accent-blue));
            border-radius: 2px;
            box-shadow: 0 0 8px var(--accent-cyan);
        }
        .card-body { flex: 1; min-height: 0; padding: 14px 18px; overflow: hidden; }

        /* ========== 中间地图区域 ========== */
        .center-map {
            position: relative;
            background: var(--bg-card);
            border: 1px solid var(--card-border);
            border-radius: 8px;
            overflow: hidden;
        }
        .center-map::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-purple), var(--accent-cyan), var(--accent-blue), var(--accent-purple));
            z-index: 10;
        }
        .map-wrapper { width: 100%; height: 100%; position: relative; }
        .map-chart { width: 100%; height: 100%; }

        /* 地图边缘流光 - 增强版 */
        .map-border-glow {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            pointer-events: none;
            z-index: 15;
            border-radius: 8px;
            overflow: hidden;
        }
        .map-border-glow::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            border: 2px solid transparent;
            border-radius: 8px;
            background: linear-gradient(90deg, var(--accent-cyan), var(--accent-purple), var(--accent-blue), var(--accent-cyan)) border-box;
            -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0.6;
            animation: borderPulse 3s ease-in-out infinite;
        }
        @keyframes borderPulse {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 0.8; }
        }
        .glow-particle {
            position: absolute;
            width: 6px; height: 6px;
            background: radial-gradient(circle, #fff 0%, var(--accent-cyan) 50%, transparent 100%);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--accent-cyan), 0 0 20px var(--accent-cyan);
            animation: borderFlow 12s linear infinite;
            opacity: 0;
        }
        .glow-particle:nth-child(1) { animation-delay: 0s; }
        .glow-particle:nth-child(2) { animation-delay: 6s; }
        .glow-particle.purple {
            background: radial-gradient(circle, #fff 0%, var(--accent-purple) 50%, transparent 100%);
            box-shadow: 0 0 10px var(--accent-purple), 0 0 20px var(--accent-purple);
        }
        @keyframes borderFlow {
            0% { top: 0; left: 0; opacity: 0; }
            5% { opacity: 0.8; }
            25% { top: 0; left: calc(100% - 6px); opacity: 0.8; }
            50% { top: calc(100% - 6px); left: calc(100% - 6px); opacity: 0.8; }
            75% { top: calc(100% - 6px); left: 0; opacity: 0.8; }
            95% { opacity: 0.8; }
            100% { top: 0; left: 0; opacity: 0; }
        }

        /* 地图顶部渐变遮罩 */
        .map-overlay-top {
            position: absolute; top: 0; left: 0; right: 0; height: 80px;
            background: linear-gradient(180deg, rgba(3, 11, 26, 0.8) 0%, transparent 100%);
            pointer-events: none; z-index: 5;
        }
        .map-overlay-bottom {
            position: absolute; bottom: 0; left: 0; right: 0; height: 80px;
            background: linear-gradient(0deg, rgba(3, 11, 26, 0.8) 0%, transparent 100%);
            pointer-events: none; z-index: 5;
        }

        /* 地图标题和控制 */
        .map-header {
            position: absolute; top: 16px; left: 50%; transform: translateX(-50%);
            z-index: 10;
            display: flex; align-items: center; gap: 16px;
        }
        .map-title {
            font-size: 16px; font-weight: 600;
            color: var(--accent-cyan);
            text-shadow: 0 0 15px rgba(0, 240, 255, 0.5);
            display: flex; align-items: center; gap: 8px;
        }
        .map-title::before {
            content: '';
            width: 4px; height: 18px;
            background: linear-gradient(180deg, var(--accent-cyan), var(--accent-blue));
            border-radius: 2px;
            box-shadow: 0 0 10px var(--accent-cyan);
        }

        /* 地图扫描线动画 */
        .map-scanline {
            position: absolute; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--accent-cyan), transparent);
            box-shadow: 0 0 20px var(--accent-cyan), 0 0 40px var(--accent-cyan);
            opacity: 0;
            animation: scanMove 5s linear infinite;
            z-index: 6;
            pointer-events: none;
        }
        @keyframes scanMove {
            0% { top: 0; opacity: 0; }
            5% { opacity: 0.8; }
            95% { opacity: 0.8; }
            100% { top: 100%; opacity: 0; }
        }

        /* ========== 切换按钮组 ========== */
        .chart-switch {
            display: flex;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 14px;
            padding: 2px;
            border: 1px solid rgba(0, 240, 255, 0.15);
        }
        .chart-switch-btn {
            padding: 4px 12px;
            font-size: 11px; font-weight: 500;
            color: var(--text-muted);
            cursor: pointer;
            border-radius: 12px;
            transition: all 0.3s;
            user-select: none;
        }
        .chart-switch-btn.active {
            color: #fff;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            box-shadow: 0 0 10px rgba(0, 240, 255, 0.3);
        }
        .chart-switch-btn.active.green {
            background: linear-gradient(135deg, var(--accent-green), #059669);
            box-shadow: 0 0 10px rgba(52, 211, 153, 0.3);
        }
        .chart-switch-btn.active.orange {
            background: linear-gradient(135deg, var(--accent-gold), #d97706);
            box-shadow: 0 0 10px rgba(251, 191, 36, 0.3);
        }
        .chart-switch-btn:hover:not(.active) {
            color: var(--text-secondary);
            background: rgba(0, 240, 255, 0.08);
        }

        /* ========== 核心指标网格 ========== */
        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .kpi-item {
            background: linear-gradient(135deg, rgba(0, 240, 255, 0.05) 0%, rgba(79, 172, 254, 0.02) 100%);
            border: 1px solid rgba(0, 240, 255, 0.15);
            border-radius: 6px;
            padding: 12px 8px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .kpi-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 240, 255, 0.2);
        }
        .kpi-item::before {
            content: '';
            position: absolute; top: 0; left: 0;
            width: 100%; height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent-cyan), transparent);
            opacity: 0.5;
        }
        .kpi-value {
            font-size: 20px; font-weight: 700;
            font-family: "DIN Alternate", monospace;
            color: var(--accent-cyan);
            text-shadow: 0 0 15px rgba(0, 240, 255, 0.4);
            transition: all 0.3s ease;
        }
        .kpi-value.large { font-size: 24px; }
        .kpi-value.green { color: var(--accent-green); text-shadow: 0 0 15px rgba(52, 211, 153, 0.4); }
        .kpi-value.gold { color: var(--accent-gold); text-shadow: 0 0 15px rgba(251, 191, 36, 0.4); }
        .kpi-value.red { color: var(--accent-red); text-shadow: 0 0 15px rgba(248, 113, 113, 0.4); }
        .kpi-value.purple { color: var(--accent-purple); text-shadow: 0 0 15px rgba(168, 85, 247, 0.4); }
        .kpi-label { font-size: 11px; color: var(--text-muted); margin-top: 4px; }

        /* ========== 图表容器 ========== */
        .chart { width: 100%; height: 100%; min-height: 150px; }

        /* ========== 排行榜 ========== */
        .rank-list { list-style: none; }
        .rank-item {
            display: flex; align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 240, 255, 0.08);
            font-size: 13px;
            transition: all 0.3s;
        }
        .rank-item:hover { background: rgba(0, 240, 255, 0.05); padding-left: 8px; }
        .rank-item:last-child { border-bottom: none; }
        .rank-num {
            width: 22px; height: 22px;
            border-radius: 4px;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700;
            margin-right: 12px;
            background: rgba(0, 240, 255, 0.1);
            color: var(--accent-cyan);
            flex-shrink: 0;
        }
        .rank-num.top1 { background: linear-gradient(135deg, #ffd700, #ff8c00); color: #fff; box-shadow: 0 0 12px rgba(255, 215, 0, 0.5); }
        .rank-num.top2 { background: linear-gradient(135deg, #c0c0c0, #a0a0a0); color: #fff; box-shadow: 0 0 12px rgba(192, 192, 192, 0.5); }
        .rank-num.top3 { background: linear-gradient(135deg, #cd7f32, #b87333); color: #fff; box-shadow: 0 0 12px rgba(205, 127, 50, 0.5); }
        .rank-content { flex: 1; display: flex; justify-content: space-between; align-items: center; min-width: 0; }
        .rank-name { color: var(--text-secondary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .rank-value { color: var(--accent-gold); font-weight: 600; font-family: "DIN Alternate", monospace; flex-shrink: 0; margin-left: 12px; }
        .rank-rate { font-size: 12px; margin-right: 12px; }
        .rank-rate.high { color: var(--accent-green); }
        .rank-rate.mid { color: var(--accent-gold); }
        .rank-rate.low { color: var(--accent-red); }

        /* ========== 实时订单表格 ========== */
        .order-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .order-table th {
            background: rgba(0, 240, 255, 0.08);
            color: var(--text-muted);
            padding: 10px 8px;
            text-align: left;
            font-weight: 500;
            border-bottom: 1px solid rgba(0, 240, 255, 0.15);
            white-space: nowrap;
        }
        .order-table td {
            padding: 8px;
            border-bottom: 1px solid rgba(0, 240, 255, 0.06);
            color: var(--text-secondary);
        }
        .order-table tr:hover td { background: rgba(0, 240, 255, 0.05); }
        .status-tag { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 500; }
        .status-tag.success { background: rgba(52, 211, 153, 0.15); color: var(--accent-green); }
        .status-tag.warning { background: rgba(251, 191, 36, 0.15); color: var(--accent-gold); }
        .status-tag.danger { background: rgba(248, 113, 113, 0.15); color: var(--accent-red); }
        .status-tag.info { background: rgba(0, 240, 255, 0.15); color: var(--accent-cyan); }

        /* ========== 无缝滚动 ========== */
        .scroll-area { height: 100%; overflow: hidden; position: relative; }
        .scroll-wrap { animation: scrollUp 25s linear infinite; }
        .scroll-wrap:hover { animation-play-state: paused; }
        @keyframes scrollUp { 0% { transform: translateY(0); } 100% { transform: translateY(-50%); } }

        /* ========== 实时标记 ========== */
        .live-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 11px; color: var(--accent-green); }
        .live-dot { width: 6px; height: 6px; background: var(--accent-green); border-radius: 50%; animation: pulse 1.5s ease-in-out infinite; box-shadow: 0 0 8px var(--accent-green); }
        @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.5; transform: scale(0.8); } }

        /* ========== 入场动画 ========== */
        .anim-left { opacity: 0; transform: translateX(-50px); transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1); }
        .anim-left.visible { opacity: 1; transform: translateX(0); }
        .anim-right { opacity: 0; transform: translateX(50px); transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1); }
        .anim-right.visible { opacity: 1; transform: translateX(0); }
        .anim-top { opacity: 0; transform: translateY(-30px); transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
        .anim-top.visible { opacity: 1; transform: translateY(0); }
        .anim-scale { opacity: 0; transform: scale(0.95); transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
        .anim-scale.visible { opacity: 1; transform: scale(1); }

        /* ========== 隐藏元素 ========== */
        .hidden-charts { position: absolute; width: 0; height: 0; overflow: hidden; opacity: 0; pointer-events: none; }
        .panel-hidden {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            position: absolute !important;
            width: 380px !important;
            z-index: -1 !important;
            transition: opacity 0.4s ease, transform 0.4s ease, visibility 0.4s ease;
        }
        #tradeLeftPanel.panel-hidden, #serviceLeftPanel.panel-hidden { transform: translateX(-40px) !important; }
        #tradeRightPanel.panel-hidden, #serviceRightPanel.panel-hidden { transform: translateX(40px) !important; }
        .side-panel {
            transition: opacity 0.4s ease, transform 0.4s ease, visibility 0.4s ease;
        }

        /* ========== Pro版毛玻璃遮罩 ========== */
        .free-version .pro-lock::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: 100;
            background: rgba(2, 6, 16, 0.55);
            backdrop-filter: blur(12px) saturate(1.2);
            -webkit-backdrop-filter: blur(12px) saturate(1.2);
            border-radius: inherit;
            pointer-events: auto;
            transition: opacity 0.3s ease;
        }
        .free-version .pro-lock::after {
            content: 'PRO';
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            z-index: 101;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 8px;
            color: rgba(0, 240, 255, 0.25);
            text-shadow: 0 0 30px rgba(0, 240, 255, 0.3), 0 0 60px rgba(0, 240, 255, 0.15);
            pointer-events: none;
            user-select: none;
        }
        .free-version .pro-lock:hover::before {
            background: rgba(2, 6, 16, 0.65);
            backdrop-filter: blur(14px) saturate(1.3);
            -webkit-backdrop-filter: blur(14px) saturate(1.3);
        }
        .free-version .pro-lock .card-title,
        .free-version .pro-lock .card-body,
        .free-version .pro-lock .map-wrapper,
        .free-version .pro-lock .map-header {
            filter: blur(4px);
            pointer-events: none;
            user-select: none;
        }
        /* 手机端遮罩适配 */
        @media (max-width: 768px) {
            .free-version .pro-lock::after { font-size: 20px; letter-spacing: 4px; }
        }

        /* ========== iframe内紧凑模式 ========== */
        html.in-iframe .content-grid {
            grid-template-columns: 240px 1fr 240px;
            gap: 8px;
            padding: 8px;
        }
        html.in-iframe .card { min-height: 140px; border-radius: 6px; }
        html.in-iframe .card-title { font-size: 12px; padding: 8px 10px; }
        html.in-iframe .card-title::before { width: 40px; }
        html.in-iframe .card-body { padding: 8px 10px; }
        html.in-iframe .header-title { font-size: 18px; letter-spacing: 3px; }
        html.in-iframe .fullscreen-btn { width: 26px; height: 26px; padding: 4px; }
        html.in-iframe .fullscreen-btn svg { width: 14px; height: 14px; }
        html.in-iframe .kpi-item { padding: 6px; }
        html.in-iframe .kpi-item .kpi-value { font-size: 14px; }
        html.in-iframe .kpi-item .kpi-label { font-size: 9px; }
        html.in-iframe .header { padding: 6px 12px; min-height: 44px; }
        html.in-iframe .global-switch { gap: 4px; }
        html.in-iframe .global-switch-btn { padding: 4px 10px; font-size: 11px; }
        html.in-iframe .global-switch-btn svg { width: 14px; height: 14px; margin-right: 4px; }
        html.in-iframe .center-map { min-height: 360px; border-radius: 6px; }
        html.in-iframe .card-corner { width: 12px; height: 12px; }
        html.in-iframe .rank-item { padding: 6px 0; }
        html.in-iframe .rank-num { width: 20px; height: 20px; font-size: 11px; }
        html.in-iframe .order-table th,
        html.in-iframe .order-table td { padding: 5px 3px; font-size: 10px; }
        html.in-iframe .question-item { padding: 6px 0; }
        html.in-iframe .status-tag { font-size: 9px; padding: 1px 5px; }

        /* ========== 响应式 ========== */
        @media (max-width: 1600px) {
            .content-grid { grid-template-columns: 340px 1fr 340px; }
        }
        @media (max-width: 1400px) {
            .content-grid { grid-template-columns: 300px 1fr 300px; }
            .header-title { font-size: 24px; letter-spacing: 6px; }
        }
        @media (max-width: 1200px) {
            .content-grid { grid-template-columns: 1fr; }
            .side-panel { flex-direction: row; flex-wrap: wrap; }
            .card { min-height: 280px; flex: 1 1 calc(50% - 8px); min-width: 300px; }
        }

        /* ========== 手机端适配 ========== */
        @media (max-width: 768px) {
            body { overflow-y: auto; height: auto; min-height: 100vh; }
            .content-grid {
                grid-template-columns: 1fr !important;
                grid-template-rows: auto;
                gap: 10px;
                padding: 10px;
            }
            .side-panel {
                flex-direction: column !important;
                flex-wrap: nowrap !important;
                gap: 10px;
            }
            .card {
                min-height: 220px !important;
                flex: none !important;
                min-width: auto !important;
            }
            .center-map {
                min-height: 300px !important;
                order: -1;
            }
            .header {
                padding: 10px;
                min-height: auto;
                flex-direction: column;
                gap: 10px;
            }
            .header-title { font-size: 18px !important; letter-spacing: 3px !important; }
            .header-left, .header-right {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 8px;
            }
            .header-time { font-size: 12px; text-align: center; }
            .fullscreen-btn { width: 28px; height: 28px; }
            .global-switch { gap: 6px; }
            .global-switch-btn { padding: 6px 14px; font-size: 12px; }
            .kpi-grid { grid-template-columns: repeat(2, 1fr) !important; }
            .kpi-item { padding: 8px; }
            .kpi-item .kpi-value { font-size: 16px; }
            .kpi-item .kpi-label { font-size: 10px; }
            .card-title { font-size: 13px; padding: 10px 12px; }
            .card-body { padding: 10px 12px; }
            .order-table th, .order-table td { padding: 6px 4px; font-size: 11px; }
            .order-table { font-size: 11px; }
            .rank-item { padding: 8px 0; }
            .rank-name { font-size: 12px; max-width: 120px; }
            .rank-value { font-size: 12px; }
            .question-item { padding: 8px 0; font-size: 12px; }
            .question-count { font-size: 11px; }
            .status-tag { font-size: 10px; padding: 2px 6px; }
            .panel-hidden {
                position: absolute !important;
                width: auto !important;
                left: -9999px;
            }
            /* 手机端只显示当前模式的面板 */
            #serviceLeftPanel:not(.panel-hidden),
            #serviceRightPanel:not(.panel-hidden),
            #tradeLeftPanel:not(.panel-hidden),
            #tradeRightPanel:not(.panel-hidden) {
                position: relative;
                left: 0;
                transform: none !important;
                opacity: 1 !important;
                visibility: visible !important;
            }
            /* 地图标题 */
            .center-map-title { font-size: 14px; }
            /* 加载动画缩小 */
            .loader-ring { width: 80px; height: 80px; }
            .loader-ring::before { width: 60px; height: 60px; }
            .loader-inner { width: 40px; height: 40px; }
            .loader-progress { width: 180px; }
            .loader-text { font-size: 14px; }
            .loader-subtext { font-size: 10px; }
        }
    </style>
</head>
<body id="bigdataBody" class="<?php echo $is_pro ? 'pro-version' : 'free-version'; ?>">
    <!-- 加载动画 -->
    <div class="loading-screen" id="loadingScreen">
        <div class="loader-bg"></div>
        <div class="loader-container">
            <div class="loader-glow"></div>
            <div class="loader-glow"></div>
            <div class="loader-ring">
                <div class="loader-pulse"></div>
            </div>
            <div class="loader-text">
                <span class="main"><?php echo $conf['sitename']?></span>
                <span class="sub">SYSTEM INITIALIZING</span>
            </div>
            <div class="loader-progress">
                <div class="loader-progress-bar"></div>
            </div>
        </div>
    </div>

    <div class="main-container">
        <!-- 顶部标题栏 -->
        <div class="header anim-top" id="headerAnim">
            <div class="header-decoration"></div>
            <div class="header-content">
                <h1 class="header-title"><?php echo $conf['sitename']?> 运营监控中心</h1>
                
                <!-- 全局切换按钮 -->
                <div class="global-switch">
                    <div class="global-switch-btn active" data-mode="trade" onclick="switchGlobalMode('trade')">
                        <svg class="switch-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                        交易数据
                    </div>
                    <div class="global-switch-btn" data-mode="service" onclick="switchGlobalMode('service')">
                        <svg class="switch-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                        客服数据
                    </div>
                </div>
                
                <div class="header-info">
                    <span class="header-time" id="currentTime">--:--:--</span>
                    <span id="currentDate">----年--月--日</span>
                    <div class="header-badge">
                        <span>刷新</span>
                        <span class="count" id="refreshCount">30</span>
                        <span>s</span>
                    </div>
                    <button class="fullscreen-btn" id="fullscreenBtn" onclick="toggleFullscreen()" title="全屏显示">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- 内容区：左面板 + 中间地图 + 右面板 -->
        <div class="content-grid">
            <!-- ===== 左侧面板 - 交易数据 ===== -->
            <div class="side-panel" id="tradeLeftPanel">
                <!-- 核心数据 -->
                <div class="card anim-left" style="transition-delay: 0.15s;" id="leftCard1">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title"><span class="card-title-text">核心数据</span></div>
                        <div class="card-body">
                            <div class="kpi-grid">
                                <div class="kpi-item"><div class="kpi-value" id="count1">0</div><div class="kpi-label">订单总数</div></div>
                                <div class="kpi-item"><div class="kpi-value" id="count2">0</div><div class="kpi-label">商户总数</div></div>
                                <div class="kpi-item"><div class="kpi-value green" id="success_rate">0%</div><div class="kpi-label">支付成功率</div></div>
                                <div class="kpi-item"><div class="kpi-value" id="count4">0</div><div class="kpi-label">今日订单</div></div>
                            </div>
                            <div class="kpi-grid" style="margin-top:12px;">
                                <div class="kpi-item"><div class="kpi-value gold large">¥<span id="count5">0</span></div><div class="kpi-label">今日交易额</div></div>
                                <div class="kpi-item"><div class="kpi-value green large">¥<span id="count15">0</span></div><div class="kpi-label">今日收益</div></div>
                                <div class="kpi-item"><div class="kpi-value gold" id="settle_pending">¥0</div><div class="kpi-label">待结算</div></div>
                                <div class="kpi-item"><div class="kpi-value red" id="abnormal_total">0</div><div class="kpi-label">异常订单</div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 支付通道占比 -->
                <div class="card anim-left" style="transition-delay: 0.3s;" id="leftCard2">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title">
                            <span class="card-title-text">支付通道占比</span>
                            <div class="chart-switch">
                                <div class="chart-switch-btn active" data-mode="7" onclick="switchPayType('7')">7天</div>
                                <div class="chart-switch-btn" data-mode="30" onclick="switchPayType('30')">30天</div>
                            </div>
                        </div>
                        <div class="card-body"><div class="chart" id="payTypeChart"></div></div>
                    </div>
                </div>

                <!-- 交易趋势 -->
                <div class="card anim-left" style="transition-delay: 0.45s;" id="leftCard3">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title">
                            <span class="card-title-text">交易趋势</span>
                            <div class="chart-switch">
                                <div class="chart-switch-btn active" data-mode="7" onclick="switchHourlyTrend('7')">7天</div>
                                <div class="chart-switch-btn" data-mode="30" onclick="switchHourlyTrend('30')">30天</div>
                            </div>
                        </div>
                        <div class="card-body"><div class="chart" id="hourlyTrendChart"></div></div>
                    </div>
                </div>
            </div>

            <!-- ===== 左侧面板 - 客服数据 ===== -->
            <div class="side-panel panel-hidden" id="serviceLeftPanel">
                <!-- 客服核心数据 -->
                <div class="card service-mode anim-left pro-lock" style="transition-delay: 0.15s;">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title"><span class="card-title-text">客服核心数据</span></div>
                        <div class="card-body">
                            <div class="kpi-grid">
                                <div class="kpi-item"><div class="kpi-value green" id="service_total_users">0</div><div class="kpi-label">客服用户</div></div>
                                <div class="kpi-item"><div class="kpi-value" id="service_today_users">0</div><div class="kpi-label">今日新增</div></div>
                                <div class="kpi-item"><div class="kpi-value green" id="service_active_users">0</div><div class="kpi-label">在线用户</div></div>
                                <div class="kpi-item"><div class="kpi-value gold" id="service_today_msgs">0</div><div class="kpi-label">今日消息</div></div>
                            </div>
                            <div class="kpi-grid" style="margin-top:12px;">
                                <div class="kpi-item"><div class="kpi-value" id="service_total_sessions">0</div><div class="kpi-label">总会话数</div></div>
                                <div class="kpi-item"><div class="kpi-value gold" id="service_today_sessions">0</div><div class="kpi-label">今日会话</div></div>
                                <div class="kpi-item"><div class="kpi-value red" id="service_unread">0</div><div class="kpi-label">未读消息</div></div>
                                <div class="kpi-item"><div class="kpi-value green" id="service_avg_time">0分</div><div class="kpi-label">平均响应</div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 消息趋势 -->
                <div class="card service-mode anim-left pro-lock" style="transition-delay: 0.3s;">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title">
                            <span class="card-title-text">消息趋势</span>
                            <div class="chart-switch">
                                <div class="chart-switch-btn active" data-mode="7" onclick="switchServiceHourly('7')">7天</div>
                                <div class="chart-switch-btn" data-mode="30" onclick="switchServiceHourly('30')">30天</div>
                            </div>
                        </div>
                        <div class="card-body"><div class="chart" id="serviceHourlyChart"></div></div>
                    </div>
                </div>

                <!-- 客服排行 -->
                <div class="card service-mode anim-left pro-lock" style="transition-delay: 0.45s;">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title"><span class="card-title-text">活跃用户排行</span></div>
                        <div class="card-body"><div class="scroll-area" id="serviceRankingList"></div></div>
                    </div>
                </div>
            </div>

            <!-- ===== 中间3D地图 ===== -->
            <div class="center-map anim-scale pro-lock" style="transition-delay: 0.2s;" id="centerMap">
                <!-- 边缘流光粒子 -->
                <div class="map-border-glow">
                    <div class="glow-particle"></div>
                    <div class="glow-particle purple"></div>
                </div>
                <div class="map-overlay-top"></div>
                <div class="map-overlay-bottom"></div>
                <div class="map-header">
                    <span class="map-title" id="mapTitle">全国交易分布</span>
                </div>
                <div class="map-wrapper">
                    <div class="map-chart" id="chinaMap3D"></div>
                </div>
            </div>

            <!-- ===== 右侧面板 - 交易数据 ===== -->
            <div class="side-panel" id="tradeRightPanel">
                <!-- 订单状态分布 -->
                <div class="card anim-right" style="transition-delay: 0.15s;" id="rightCard1">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title">
                            <span class="card-title-text">订单状态分布</span>
                            <div class="chart-switch">
                                <div class="chart-switch-btn active" data-mode="status" onclick="switchOrderStatus('status')">按状态</div>
                                <div class="chart-switch-btn green" data-mode="amount" onclick="switchOrderStatus('amount')">按金额</div>
                            </div>
                        </div>
                        <div class="card-body"><div class="chart" id="orderStatusChart"></div></div>
                    </div>
                </div>

                <!-- 通道成功率排行 -->
                <div class="card anim-right" style="transition-delay: 0.3s;" id="rightCard2">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title"><span class="card-title-text">通道成功率排行</span></div>
                        <div class="card-body"><div class="scroll-area" id="channelRankingList"></div></div>
                    </div>
                </div>

                <!-- 实时订单 -->
                <div class="card anim-right" style="transition-delay: 0.45s;" id="rightCard3">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title">
                            <span class="card-title-text">实时订单</span>
                            <span class="live-badge"><span class="live-dot"></span>实时</span>
                        </div>
                        <div class="card-body">
                            <div class="scroll-area">
                                <div class="scroll-wrap" id="orderScrollWrap">
                                    <table class="order-table">
                                        <thead><tr><th>订单号</th><th>商户</th><th>金额</th><th>状态</th><th>时间</th></tr></thead>
                                        <tbody id="orderTableBody"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== 右侧面板 - 客服数据 ===== -->
            <div class="side-panel panel-hidden" id="serviceRightPanel">
                <!-- 会话状态分布 -->
                <div class="card service-mode anim-right pro-lock" style="transition-delay: 0.15s;">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title"><span class="card-title-text">会话状态分布</span></div>
                        <div class="card-body"><div class="chart" id="sessionStatusChart"></div></div>
                    </div>
                </div>

                <!-- 热门问题 -->
                <div class="card service-mode anim-right pro-lock" style="transition-delay: 0.3s;">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title"><span class="card-title-text">热门咨询问题</span></div>
                        <div class="card-body"><div class="scroll-area" id="hotQuestionsList"></div></div>
                    </div>
                </div>

                <!-- 实时会话 -->
                <div class="card service-mode anim-right pro-lock" style="transition-delay: 0.45s;">
                    <div class="card-corner tl"></div>
                    <div class="card-corner tr"></div>
                    <div class="card-corner bl"></div>
                    <div class="card-corner br"></div>
                    <div class="card-inner">
                        <div class="card-title">
                            <span class="card-title-text">实时会话</span>
                            <span class="live-badge"><span class="live-dot"></span>实时</span>
                        </div>
                        <div class="card-body">
                            <div class="scroll-area">
                                <div class="scroll-wrap" id="sessionScrollWrap">
                                    <table class="order-table">
                                        <thead><tr><th>用户</th><th>客服</th><th>消息</th><th>时长</th><th>状态</th></tr></thead>
                                        <tbody id="sessionTableBody"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 隐藏的图表容器 -->
    <div class="hidden-charts">
        <div class="chart" id="chinaMap"></div>
        <div class="chart" id="serviceChinaMap"></div>
        <div class="chart" id="compareChart"></div>
        <div class="chart" id="weeklyTrendChart"></div>
    </div>

    <script>
        const charts = {};
        let currentData = null;
        let refreshCount = 30;
        let refreshTimer = null;
        let currentMapMode = 'trade';
        let currentGlobalMode = 'trade'; // 'trade' 或 'service'
        let mapSwitching = false;

        // 图表切换状态
        let payTypeMode = '7';
        let orderStatusMode = 'status';
        let hourlyTrendMode = '7';
        let serviceHourlyMode = '7';

        // ========== 全局切换 ==========
        function switchGlobalMode(mode) {
            if (mode === currentGlobalMode) return;
            currentGlobalMode = mode;
            currentMapMode = mode;

            // 更新切换按钮状态
            document.querySelectorAll('.global-switch-btn').forEach(function(btn) {
                btn.classList.remove('active', 'service');
                if (btn.dataset.mode === mode) {
                    btn.classList.add('active');
                    if (mode === 'service') btn.classList.add('service');
                }
            });

            // 切换面板显示
            var tradeLeft = document.getElementById('tradeLeftPanel');
            var tradeRight = document.getElementById('tradeRightPanel');
            var serviceLeft = document.getElementById('serviceLeftPanel');
            var serviceRight = document.getElementById('serviceRightPanel');

            if (mode === 'trade') {
                tradeLeft.classList.remove('panel-hidden');
                tradeRight.classList.remove('panel-hidden');
                serviceLeft.classList.add('panel-hidden');
                serviceRight.classList.add('panel-hidden');
                document.getElementById('mapTitle').textContent = '全国交易分布';
            } else {
                tradeLeft.classList.add('panel-hidden');
                tradeRight.classList.add('panel-hidden');
                serviceLeft.classList.remove('panel-hidden');
                serviceRight.classList.remove('panel-hidden');
                document.getElementById('mapTitle').textContent = '全国客服咨询分布';
            }

            // 更新地图 - 强制清除旧数据避免混淆
            render3DMap(true);

            // 更新客服图表
            if (mode === 'service' && currentData) {
                updateServiceCharts(currentData);
            }

            // 触发resize
            setTimeout(function() {
                Object.values(charts).forEach(function(c) { if (c) c.resize(); });
            }, 100);
        }

        // ========== 入场动画 ==========
        function triggerEntryAnimations() {
            setTimeout(function() {
                document.querySelectorAll('.anim-top, .anim-left, .anim-right, .anim-scale').forEach(function(el) {
                    el.classList.add('visible');
                });
            }, 200);
        }

        // ========== 时间更新 ==========
        function updateTime() {
            const now = new Date();
            document.getElementById('currentTime').textContent = now.toTimeString().split(' ')[0];
            const week = ['日', '一', '二', '三', '四', '五', '六'];
            document.getElementById('currentDate').textContent = now.getFullYear() + '年' + String(now.getMonth()+1).padStart(2,'0') + '月' + String(now.getDate()).padStart(2,'0') + '日 星期' + week[now.getDay()];
        }

        function updateRefreshCount() {
            refreshCount--;
            if (refreshCount <= 0) {
                refreshCount = 30; // 改为30秒刷新一次，减少地图闪烁
                loadData();
                loadOrders();
            }
            document.getElementById('refreshCount').textContent = refreshCount;
        }

        // ========== 图表初始化 ==========
        function initCharts() {
            ['payTypeChart', 'orderStatusChart', 'chinaMap', 'hourlyTrendChart', 'weeklyTrendChart', 'compareChart', 'serviceHourlyChart', 'serviceChinaMap', 'sessionStatusChart'].forEach(function(id) {
                var el = document.getElementById(id);
                if (el) charts[id] = echarts.init(el);
            });
            var mapEl = document.getElementById('chinaMap3D');
            if (mapEl) {
                loadChinaGeoJSON(function() {
                    charts.chinaMap3D = echarts.init(mapEl);
                    // 点击或交互后恢复自动旋转
                    function resumeAutoRotate() {
                        if (!charts.chinaMap3D) return;
                        charts.chinaMap3D.setOption({
                            geo3D: {
                                viewControl: {
                                    autoRotate: true,
                                    autoRotateAfterStill: 0.3,
                                    autoRotateSpeed: 1.5
                                }
                            }
                        });
                    }
                    charts.chinaMap3D.on('click', function() {
                        setTimeout(resumeAutoRotate, 200);
                    });
                    charts.chinaMap3D.on('mouseover', function() {
                        // 悬停时暂停旋转
                        charts.chinaMap3D.setOption({
                            geo3D: {
                                viewControl: {
                                    autoRotate: false
                                }
                            }
                        });
                    });
                    charts.chinaMap3D.on('mouseout', function() {
                        // 移出后恢复旋转
                        setTimeout(resumeAutoRotate, 500);
                    });
                    if (currentData) render3DMap(false);
                });
            }
        }

        var chinaGeoLoaded = false;
        function loadChinaGeoJSON(callback) {
            if (chinaGeoLoaded) { if (callback) callback(); return; }
            fetch('assets/bigdata/js/china-geo.json')
                .then(function(response) { return response.json(); })
                .then(function(geoJson) {
                    echarts.registerMap('china', geoJson);
                    chinaGeoLoaded = true;
                    if (callback) callback();
                })
                .catch(function(err) {
                    console.error('Failed to load china-geo.json:', err);
                    chinaGeoLoaded = true;
                    if (callback) callback();
                });
        }

        function getTextColor() { return 'rgba(224, 242, 254, 0.75)'; }
        function getMutedColor() { return 'rgba(224, 242, 254, 0.45)'; }
        function getBorderColor() { return 'rgba(0, 240, 255, 0.25)'; }
        function getSplitLineColor() { return 'rgba(0, 240, 255, 0.08)'; }
        function getChartBgColor() { return 'rgba(6, 18, 38, 0.95)'; }

        // ========== 数据加载 ==========
        function loadData() {
            $.ajax({
                type: "GET",
                url: "ajax.php?act=getcount&getnew=1",
                dataType: 'json',
                success: function(d) {
                    currentData = d;

                    // 交易核心数据
                    animateNumber('count1', d.count1 || 0);
                    animateNumber('count2', d.count2 || 0);
                    animateNumber('count4', d.count4 || 0);
                    document.getElementById('count5').textContent = (d.count5 || 0).toLocaleString();
                    document.getElementById('count15').textContent = (d.count15 || 0).toLocaleString();
                    document.getElementById('success_rate').textContent = (d.success_rate || 0) + '%';

                    var settle = d.settleStats || {};
                    document.getElementById('settle_pending').textContent = '¥' + (settle.pending || 0).toLocaleString();

                    var abnormal = d.abnormalOrders || {};
                    document.getElementById('abnormal_total').textContent = (abnormal.refund || 0) + (abnormal.frozen || 0) + (abnormal.notify_fail || 0);

                    // 客服核心数据
                    var service = d.serviceStats || {};
                    document.getElementById('service_total_users').textContent = service.total_users || 0;
                    document.getElementById('service_today_users').textContent = service.today_users || 0;
                    document.getElementById('service_active_users').textContent = service.active_users || 0;
                    document.getElementById('service_unread').textContent = service.unread_messages || 0;
                    document.getElementById('service_today_msgs').textContent = service.today_messages || 0;
                    document.getElementById('service_avg_time').textContent = (service.avg_response_time || 0) + '分';
                    document.getElementById('service_total_sessions').textContent = service.total_sessions || 0;
                    document.getElementById('service_today_sessions').textContent = service.today_sessions || 0;

                    updateCharts(d);
                    updateServiceCharts(d);
                    render3DMap(false);
                    document.getElementById('loadingScreen').classList.add('hidden');
                    triggerEntryAnimations();
                },
                error: function() {
                    document.getElementById('loadingScreen').classList.add('hidden');
                    triggerEntryAnimations();
                }
            });
        }

        // ========== Pro版防删除保护机制 ==========
        (function initProProtection() {
            var body = document.getElementById('bigdataBody');
            if (!body || body.classList.contains('pro-version')) return;

            // 1. MutationObserver：监听body class变化，防止移除 free-version
            var observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                        if (!body.classList.contains('free-version')) {
                            body.classList.add('free-version');
                        }
                        if (body.classList.contains('pro-version')) {
                            body.classList.remove('pro-version');
                        }
                    }
                });
            });
            observer.observe(body, { attributes: true, attributeFilter: ['class'] });

            // 2. 定时检测：每2秒检查pro-lock元素是否被篡改
            setInterval(function() {
                var locks = document.querySelectorAll('.pro-lock');
                locks.forEach(function(el) {
                    // 如果被强制修改了position或overflow导致遮罩失效，恢复
                    var computed = window.getComputedStyle(el);
                    if (computed.position === 'static') {
                        el.style.position = 'relative';
                    }
                });

                // 检测关键CSS规则是否被删除
                var hasRule = false;
                try {
                    for (var i = 0; i < document.styleSheets.length; i++) {
                        var sheet = document.styleSheets[i];
                        if (!sheet.cssRules) continue;
                        for (var j = 0; j < sheet.cssRules.length; j++) {
                            var rule = sheet.cssRules[j];
                            if (rule.selectorText && rule.selectorText.indexOf('.free-version .pro-lock::before') !== -1) {
                                hasRule = true; break;
                            }
                        }
                        if (hasRule) break;
                    }
                } catch (e) {}

                // 如果CSS规则被删除，动态注入内联样式
                if (!hasRule) {
                    var styleId = '_pro_lock_style_';
                    var existing = document.getElementById(styleId);
                    if (!existing) {
                        var s = document.createElement('style');
                        s.id = styleId;
                        s.textContent = '.free-version .pro-lock::before{content:"";position:absolute;top:0;left:0;right:0;bottom:0;z-index:100;background:rgba(2,6,16,0.55);backdrop-filter:blur(12px);border-radius:inherit;pointer-events:auto}' +
                            '.free-version .pro-lock::after{content:"PRO";position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);z-index:101;font-size:28px;font-weight:800;letter-spacing:8px;color:rgba(0,240,255,0.25);text-shadow:0 0 30px rgba(0,240,255,0.3);pointer-events:none;user-select:none}';
                        document.head.appendChild(s);
                    }
                }
            }, 2000);
        })();

        // ========== 全屏切换 ==========
        function toggleFullscreen() {
            var btn = document.getElementById('fullscreenBtn');
            if (!document.fullscreenElement && !document.webkitFullscreenElement && !document.msFullscreenElement) {
                var docEl = document.documentElement;
                if (docEl.requestFullscreen) docEl.requestFullscreen();
                else if (docEl.webkitRequestFullscreen) docEl.webkitRequestFullscreen();
                else if (docEl.msRequestFullscreen) docEl.msRequestFullscreen();
                btn.classList.add('active');
            } else {
                if (document.exitFullscreen) document.exitFullscreen();
                else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
                else if (document.msExitFullscreen) document.msExitFullscreen();
                btn.classList.remove('active');
            }
        }
        document.addEventListener('fullscreenchange', function() {
            var btn = document.getElementById('fullscreenBtn');
            if (btn) btn.classList.toggle('active', !!document.fullscreenElement);
            setTimeout(function() { Object.values(charts).forEach(function(c) { if (c) c.resize(); }); }, 300);
        });

        function loadOrders() {
            $.ajax({
                type: "POST",
                url: "ajax_order.php?act=orderList",
                data: { limit: 15, offset: 0, sort: 'addtime', order: 'desc' },
                dataType: 'json',
                success: function(res) {
                    if (res && res.rows) renderOrders(res.rows);
                }
            });
        }

        // ========== 数字动画 ==========
        function animateNumber(id, target) {
            var el = document.getElementById(id);
            if (!el) return;
            var current = parseInt(el.textContent.replace(/,/g, '')) || 0;
            if (current === target) return;
            var diff = target - current;
            var steps = 25;
            var stepVal = diff / steps;
            var step = 0;
            var timer = setInterval(function() {
                step++;
                if (step >= steps) {
                    el.textContent = target.toLocaleString();
                    clearInterval(timer);
                } else {
                    el.textContent = Math.round(current + stepVal * step).toLocaleString();
                }
            }, 25);
        }

        // ========== 订单渲染 ==========
        function renderOrders(orders) {
            var wrap = document.getElementById('orderScrollWrap');
            if (!orders || orders.length === 0) {
                wrap.innerHTML = '<table class="order-table"><thead><tr><th>订单号</th><th>商户</th><th>金额</th><th>状态</th><th>时间</th></tr></thead><tbody><tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:20px;">暂无订单</td></tr></tbody></table>';
                return;
            }
            var statusMap = { 0: ['未支付', 'warning'], 1: ['已支付', 'success'], 2: ['已退款', 'danger'], 3: ['已冻结', 'info'] };
            var renderRows = function(list) {
                return list.map(function(o) {
                    var s = statusMap[o.status] || ['未知', 'info'];
                    return '<tr><td title="' + o.trade_no + '">' + (o.trade_no||'').substring(0,12) + '</td><td>' + (o.uid||'--') + '</td><td style="color:var(--accent-cyan);font-weight:600;">¥' + parseFloat(o.money||0).toFixed(2) + '</td><td><span class="status-tag ' + s[1] + '">' + s[0] + '</span></td><td>' + (o.addtime?o.addtime.split(' ')[1]:'--') + '</td></tr>';
                }).join('');
            };
            var rows = renderRows(orders);
            wrap.innerHTML = '<table class="order-table"><thead><tr><th>订单号</th><th>商户</th><th>金额</th><th>状态</th><th>时间</th></tr></thead><tbody>' + rows + rows + '</tbody></table>';
        }

        // ========== 图表更新 ==========
        function updateCharts(d) {
            updatePayTypeChart(d);
            updateOrderStatusChart(d);
            updateHourlyTrend(d.hourlyTrend);
            updateChinaMap(d);
            updateChannelRanking(d.channelRanking);
        }

        function updateServiceCharts(d) {
            updateServiceHourlyChart(d.serviceHourlyTrend);
            updateSessionStatusChart(d);
            updateServiceRanking(d.serviceRanking);
            updateHotQuestions(d.hotQuestions);
            updateRecentSessions(d.recentSessions);
        }

        function getBaseOption() {
            return {
                tooltip: {
                    backgroundColor: getChartBgColor(),
                    borderColor: 'rgba(0, 240, 255, 0.3)',
                    textStyle: { color: '#e0f2fe' }
                },
                grid: { left: '5%', right: '5%', bottom: '10%', top: '15%', containLabel: true }
            };
        }

        function updatePayTypeChart(d) {
            if (!charts.payTypeChart) return;
            // 根据7天/30天模式获取真实数据
            var paytypeData, titleText;
            if (payTypeMode === '30') {
                paytypeData = d.paytypeMonthly || {};
                titleText = '近30天交易额';
            } else {
                paytypeData = d.paytypeWeekly || {};
                titleText = '近7天交易额';
            }
            var paytypeNames = d.paytype || {};

            var data = [];
            var total = 0;
            var colors = ['#fbbf24', '#34d399', '#00f0ff', '#a855f7', '#f472b6'];

            // 遍历支付类型数据
            Object.keys(paytypeData).forEach(function(id) {
                var value = parseFloat(paytypeData[id]) || 0;
                if (value > 0) {
                    var name = paytypeNames[id] || ('支付类型' + id);
                    data.push({ value: value, name: name });
                    total += value;
                }
            });

            var hasData = data.length > 0;

            charts.payTypeChart.setOption({
                ...getBaseOption(),
                tooltip: {
                    trigger: 'item',
                    backgroundColor: getChartBgColor(),
                    borderColor: 'rgba(0, 240, 255, 0.3)',
                    textStyle: { color: '#e0f2fe' },
                    formatter: function(p) {
                        if (!hasData) return '暂无数据';
                        var percent = total > 0 ? (p.value / total * 100).toFixed(1) : 0;
                        return p.name + '<br/>交易额: <b style="color:#00f0ff">¥' + p.value.toFixed(2) + '</b><br/>占比: <b>' + percent + '%</b>';
                    }
                },
                legend: {
                    orient: 'vertical',
                    right: '1%',
                    top: 'center',
                    itemWidth: 10,
                    itemHeight: 10,
                    textStyle: { color: getTextColor(), fontSize: 10 },
                    formatter: function(name) {
                        var val = data.find(function(d) { return d.name === name; });
                        return name + '\n¥' + (val ? val.value.toFixed(2) : '0.00');
                    }
                },
                graphic: hasData ? [] : [{ type: 'text', left: '35%', top: '45%', style: { text: '暂无数据', textAlign: 'center', fill: getMutedColor(), fontSize: 14 } }],
                series: [{
                    type: 'pie',
                    radius: ['40%', '62%'],
                    center: ['30%', '50%'],
                    itemStyle: { borderRadius: 6, borderColor: '#0a1628', borderWidth: 3 },
                    label: {
                        show: true,
                        position: 'center',
                        formatter: hasData ? ('{total|¥' + total.toFixed(2) + '}\n{label|' + titleText + '}') : '',
                        rich: {
                            total: { fontSize: 22, fontWeight: 'bold', color: '#00f0ff', textShadowColor: 'rgba(0, 240, 255, 0.5)', textShadowBlur: 10 },
                            label: { fontSize: 11, color: getMutedColor(), padding: [8, 0, 0, 0] }
                        }
                    },
                    emphasis: {
                        scale: true,
                        scaleSize: 10,
                        label: { show: true, fontSize: 14, fontWeight: 'bold' },
                        itemStyle: { shadowBlur: 20, shadowColor: 'rgba(0, 240, 255, 0.5)' }
                    },
                    data: hasData ? data : [],
                    color: colors
                }]
            }, true);
        }

        function updateOrderStatusChart(d) {
            if (!charts.orderStatusChart) return;

            var isStatusMode = orderStatusMode === 'status';
            var data = [], legendFormatter, tooltipFormatter, centerLabel, total = 0;

            if (isStatusMode) {
                var s = d.orderStatusData || { completed: 0, pending: 0, failed: 0 };
                total = s.completed + s.pending + s.failed;
                data = [
                    { value: s.completed, name: '已完成', itemStyle: { color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{offset: 0, color: '#34d399'}, {offset: 1, color: '#059669'}]) } },
                    { value: s.pending, name: '待处理', itemStyle: { color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{offset: 0, color: '#fbbf24'}, {offset: 1, color: '#d97706'}]) } },
                    { value: s.failed, name: '已失败', itemStyle: { color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{offset: 0, color: '#f87171'}, {offset: 1, color: '#dc2626'}]) } }
                ];
                legendFormatter = function(name) {
                    var val = name === '已完成' ? s.completed : (name === '待处理' ? s.pending : s.failed);
                    return name + ' ' + val;
                };
                centerLabel = '{total|' + total + '}\n{label|总订单}';
            } else {
                var a = d.orderAmountData || { small: 0, medium: 0, large: 0 };
                total = a.small + a.medium + a.large;
                data = [
                    { value: a.small, name: '小额(0-10)', itemStyle: { color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{offset: 0, color: '#60a5fa'}, {offset: 1, color: '#2563eb'}]) } },
                    { value: a.medium, name: '中额(10-100)', itemStyle: { color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{offset: 0, color: '#a78bfa'}, {offset: 1, color: '#7c3aed'}]) } },
                    { value: a.large, name: '大额(100+)', itemStyle: { color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{offset: 0, color: '#fbbf24'}, {offset: 1, color: '#d97706'}]) } }
                ];
                legendFormatter = function(name) {
                    var val = name === '小额(0-10)' ? a.small : (name === '中额(10-100)' ? a.medium : a.large);
                    return name + ' ' + val;
                };
                centerLabel = '{total|' + total + '}\n{label|今日订单}';
            }

            charts.orderStatusChart.setOption({
                ...getBaseOption(),
                tooltip: {
                    trigger: 'item',
                    backgroundColor: getChartBgColor(),
                    borderColor: 'rgba(0, 240, 255, 0.3)',
                    textStyle: { color: '#e0f2fe' },
                    formatter: function(p) {
                        var percent = total > 0 ? (p.value / total * 100).toFixed(1) : 0;
                        return p.name + '<br/>订单数: <b style="color:#00f0ff">' + p.value + '</b> 笔<br/>占比: <b>' + percent + '%</b>';
                    }
                },
                legend: {
                    orient: 'vertical',
                    right: '2%',
                    top: 'center',
                    textStyle: { color: getTextColor(), fontSize: 10 },
                    itemWidth: 10,
                    itemHeight: 10,
                    formatter: legendFormatter
                },
                series: [{
                    type: 'pie',
                    radius: ['42%', '64%'],
                    center: ['32%', '50%'],
                    itemStyle: { borderRadius: 6, borderColor: '#0a1628', borderWidth: 3 },
                    label: {
                        show: true,
                        position: 'center',
                        formatter: centerLabel,
                        rich: {
                            total: { fontSize: 24, fontWeight: 'bold', color: '#00f0ff', textShadowColor: 'rgba(0, 240, 255, 0.5)', textShadowBlur: 10 },
                            label: { fontSize: 11, color: getMutedColor(), padding: [8, 0, 0, 0] }
                        }
                    },
                    emphasis: {
                        scale: true,
                        scaleSize: 10,
                        itemStyle: { shadowBlur: 20, shadowColor: 'rgba(0, 240, 255, 0.5)' }
                    },
                    data: data
                }]
            }, true);
        }

        function updateHourlyTrend(d) {
            if (!charts.hourlyTrendChart) return;

            // 使用后端真实数据：7天用 weeklyTrend，30天用 monthlyTrend
            var trendData = hourlyTrendMode === '30'
                ? (currentData.monthlyTrend || { dates: [], orders: [], money: [] })
                : (currentData.weeklyTrend || { dates: [], orders: [], money: [] });

            var labels = trendData.dates || [];
            var orders = trendData.orders || [];
            var money = trendData.money || [];

            charts.hourlyTrendChart.setOption({
                ...getBaseOption(),
                legend: {
                    data: ['订单数', '交易额'],
                    textStyle: { color: getTextColor(), fontSize: 11 },
                    top: 0,
                    itemGap: 20
                },
                tooltip: {
                    trigger: 'axis',
                    backgroundColor: getChartBgColor(),
                    borderColor: 'rgba(0, 240, 255, 0.3)',
                    textStyle: { color: '#e0f2fe' },
                    axisPointer: { type: 'shadow', shadowStyle: { color: 'rgba(0, 240, 255, 0.1)' } }
                },
                xAxis: {
                    type: 'category',
                    data: labels,
                    axisLabel: { color: getMutedColor(), fontSize: 10, rotate: labels.length > 10 ? 45 : 0 },
                    axisLine: { lineStyle: { color: 'rgba(0, 240, 255, 0.2)' } },
                    axisTick: { show: false }
                },
                yAxis: [
                    {
                        type: 'value',
                        name: '订单',
                        nameTextStyle: { color: getMutedColor(), fontSize: 10, padding: [0, 40, 0, 0] },
                        axisLabel: { color: getMutedColor(), fontSize: 10 },
                        splitLine: { lineStyle: { color: getSplitLineColor() } },
                        axisLine: { show: false },
                        axisTick: { show: false }
                    },
                    {
                        type: 'value',
                        name: '金额',
                        nameTextStyle: { color: getMutedColor(), fontSize: 10, padding: [0, 0, 0, 40] },
                        axisLabel: { color: getMutedColor(), fontSize: 10 },
                        splitLine: { show: false },
                        axisLine: { show: false },
                        axisTick: { show: false }
                    }
                ],
                series: [
                    {
                        name: '订单数',
                        type: 'bar',
                        data: orders,
                        itemStyle: {
                            color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                                {offset: 0, color: '#00f0ff'},
                                {offset: 0.5, color: '#4facfe'},
                                {offset: 1, color: '#1e40af'}
                            ]),
                            borderRadius: [4, 4, 0, 0]
                        },
                        barWidth: '45%',
                        emphasis: { itemStyle: { shadowBlur: 15, shadowColor: 'rgba(0, 240, 255, 0.5)' } }
                    },
                    {
                        name: '交易额',
                        type: 'line',
                        yAxisIndex: 1,
                        data: money,
                        smooth: 0.4,
                        symbol: 'circle',
                        symbolSize: 6,
                        showSymbol: false,
                        lineStyle: {
                            color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{offset: 0, color: '#34d399'}, {offset: 1, color: '#059669'}]),
                            width: 3,
                            shadowBlur: 10,
                            shadowColor: 'rgba(52, 211, 153, 0.5)'
                        },
                        itemStyle: { color: '#34d399', borderColor: '#fff', borderWidth: 2 },
                        areaStyle: {
                            color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                                {offset: 0, color: 'rgba(52, 211, 153, 0.3)'},
                                {offset: 1, color: 'rgba(52, 211, 153, 0.02)'}
                            ])
                        }
                    }
                ]
            }, true);
        }

        function updateServiceHourlyChart(d) {
            if (!charts.serviceHourlyChart) return;

            // 使用后端真实数据：7天用 serviceWeeklyTrend，30天用 serviceMonthlyTrend
            var trendData = serviceHourlyMode === '30'
                ? (currentData.serviceMonthlyTrend || { dates: [], user_msgs: [], cs_msgs: [] })
                : (currentData.serviceWeeklyTrend || { dates: [], user_msgs: [], cs_msgs: [] });

            var labels = trendData.dates || [];
            var userMsgs = trendData.user_msgs || [];
            var csMsgs = trendData.cs_msgs || [];

            charts.serviceHourlyChart.setOption({
                ...getBaseOption(),
                legend: {
                    data: ['用户消息', '客服回复'],
                    textStyle: { color: getTextColor(), fontSize: 11 },
                    top: 0,
                    itemGap: 20
                },
                tooltip: {
                    trigger: 'axis',
                    backgroundColor: getChartBgColor(),
                    borderColor: 'rgba(52, 211, 153, 0.3)',
                    textStyle: { color: '#e0f2fe' },
                    axisPointer: { type: 'shadow', shadowStyle: { color: 'rgba(52, 211, 153, 0.1)' } }
                },
                xAxis: {
                    type: 'category',
                    data: labels,
                    axisLabel: { color: getMutedColor(), fontSize: 10, rotate: labels.length > 10 ? 45 : 0 },
                    axisLine: { lineStyle: { color: 'rgba(52, 211, 153, 0.2)' } },
                    axisTick: { show: false }
                },
                yAxis: {
                    type: 'value',
                    axisLabel: { color: getMutedColor(), fontSize: 10 },
                    splitLine: { lineStyle: { color: 'rgba(52, 211, 153, 0.08)' } },
                    axisLine: { show: false },
                    axisTick: { show: false }
                },
                series: [
                    {
                        name: '用户消息',
                        type: 'bar',
                        data: userMsgs,
                        itemStyle: {
                            color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                                {offset: 0, color: '#34d399'},
                                {offset: 1, color: '#059669'}
                            ]),
                            borderRadius: [4, 4, 0, 0]
                        },
                        barWidth: '35%'
                    },
                    {
                        name: '客服回复',
                        type: 'bar',
                        data: csMsgs,
                        itemStyle: {
                            color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                                {offset: 0, color: '#00f0ff'},
                                {offset: 1, color: '#0284c7'}
                            ]),
                            borderRadius: [4, 4, 0, 0]
                        },
                        barWidth: '35%'
                    }
                ]
            }, true);
        }

        function updateSessionStatusChart(d) {
            if (!charts.sessionStatusChart) return;
            var s = d.sessionStatusData || { active: 0, waiting: 0, closed: 0 };
            var total = s.active + s.waiting + s.closed;

            charts.sessionStatusChart.setOption({
                ...getBaseOption(),
                tooltip: {
                    trigger: 'item',
                    backgroundColor: getChartBgColor(),
                    borderColor: 'rgba(52, 211, 153, 0.3)',
                    textStyle: { color: '#e0f2fe' },
                    formatter: function(p) {
                        var percent = total > 0 ? (p.value / total * 100).toFixed(1) : 0;
                        return p.name + '<br/>会话数: <b style="color:#34d399">' + p.value + '</b><br/>占比: <b>' + percent + '%</b>';
                    }
                },
                legend: {
                    orient: 'vertical',
                    right: '2%',
                    top: 'center',
                    textStyle: { color: getTextColor(), fontSize: 10 },
                    itemWidth: 10,
                    itemHeight: 10
                },
                series: [{
                    type: 'pie',
                    radius: ['42%', '64%'],
                    center: ['32%', '50%'],
                    itemStyle: { borderRadius: 6, borderColor: '#0a1628', borderWidth: 3 },
                    label: {
                        show: true,
                        position: 'center',
                        formatter: '{total|' + total + '}\n{label|总会话}',
                        rich: {
                            total: { fontSize: 24, fontWeight: 'bold', color: '#34d399', textShadowColor: 'rgba(52, 211, 153, 0.5)', textShadowBlur: 10 },
                            label: { fontSize: 11, color: getMutedColor(), padding: [8, 0, 0, 0] }
                        }
                    },
                    emphasis: { scale: true, scaleSize: 10 },
                    data: [
                        { value: s.active, name: '进行中', itemStyle: { color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{offset: 0, color: '#34d399'}, {offset: 1, color: '#059669'}]) } },
                        { value: s.waiting, name: '等待中', itemStyle: { color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{offset: 0, color: '#fbbf24'}, {offset: 1, color: '#d97706'}]) } },
                        { value: s.closed, name: '已结束', itemStyle: { color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{offset: 0, color: '#94a3b8'}, {offset: 1, color: '#64748b'}]) } }
                    ]
                }]
            }, true);
        }

        function updateChinaMap(d) {
            if (!charts.chinaMap) return;
            var data = d.provinceMapData || [];
            charts.chinaMap.setOption({
                tooltip: {
                    trigger: 'item',
                    backgroundColor: getChartBgColor(),
                    borderColor: 'rgba(0, 240, 255, 0.3)',
                    textStyle: { color: '#e0f2fe' },
                    formatter: function(p) {
                        return p.seriesType === 'scatter'
                            ? '<strong>' + p.name + '</strong><br/>交易额: <b style="color:#fbbf24">¥' + (parseFloat(p.value[2]) || 0).toFixed(2) + '</b><br/>订单数: <b style="color:#00f0ff">' + (p.data.count||0) + '</b>笔'
                            : p.name;
                    }
                },
                geo: {
                    map: 'china',
                    roam: false,
                    zoom: 1.2,
                    center: [105, 36],
                    label: { show: false },
                    itemStyle: { areaColor: '#0a1628', borderColor: 'rgba(0, 240, 255, 0.2)', borderWidth: 1 },
                    emphasis: { itemStyle: { areaColor: '#1a2a4a' }, label: { show: true, color: '#e0f2fe' } }
                },
                series: data.length > 0 ? [{
                    type: 'scatter',
                    coordinateSystem: 'geo',
                    data: data.map(function(i) { return { name: i.name, value: i.value, count: i.count }; }),
                    symbolSize: function(v) { return Math.max(8, Math.min(25, v[2] / 50)); },
                    itemStyle: { color: '#fbbf24', shadowBlur: 12, shadowColor: 'rgba(251, 191, 36, 0.6)' },
                    label: { show: true, formatter: '{b}', position: 'right', color: '#e0f2fe', fontSize: 10 }
                }] : []
            });
        }

        function updateChannelRanking(data) {
            var el = document.getElementById('channelRankingList');
            var list = data || [];
            if (list.length === 0) {
                el.innerHTML = '<div style="text-align:center;color:var(--text-muted);padding:30px;">暂无数据</div>';
                return;
            }
            el.innerHTML = '<ul class="rank-list">' + list.slice(0, 8).map(function(item, i) {
                var rateClass = item.rate >= 95 ? 'high' : (item.rate >= 80 ? 'mid' : 'low');
                var numClass = i === 0 ? 'top1' : (i === 1 ? 'top2' : (i === 2 ? 'top3' : ''));
                return '<li class="rank-item">' +
                    '<span class="rank-num ' + numClass + '">' + (i+1) + '</span>' +
                    '<div class="rank-content">' +
                        '<span class="rank-name">' + item.name + '</span>' +
                        '<span><span class="rank-rate ' + rateClass + '">' + item.rate + '%</span><span class="rank-value">¥' + item.money.toLocaleString() + '</span></span>' +
                    '</div>' +
                '</li>';
            }).join('') + '</ul>';
        }

        function updateServiceRanking(data) {
            var el = document.getElementById('serviceRankingList');
            var list = data || [];
            if (list.length === 0) {
                el.innerHTML = '<div style="text-align:center;color:var(--text-muted);padding:30px;">暂无数据</div>';
                return;
            }
            el.innerHTML = '<ul class="rank-list">' + list.slice(0, 8).map(function(item, i) {
                var numClass = i === 0 ? 'top1' : (i === 1 ? 'top2' : (i === 2 ? 'top3' : ''));
                return '<li class="rank-item">' +
                    '<span class="rank-num ' + numClass + '">' + (i+1) + '</span>' +
                    '<div class="rank-content">' +
                        '<span class="rank-name">' + item.name + '</span>' +
                        '<span><span style="color:var(--accent-green);margin-right:12px;">' + item.avg_time + '</span><span class="rank-value">' + item.msg_count + '条</span></span>' +
                    '</div>' +
                '</li>';
            }).join('') + '</ul>';
        }

        function updateHotQuestions(data) {
            var el = document.getElementById('hotQuestionsList');
            var list = data || [];
            if (list.length === 0) {
                el.innerHTML = '<div style="text-align:center;color:var(--text-muted);padding:30px;">暂无数据</div>';
                return;
            }
            el.innerHTML = '<ul class="rank-list">' + list.slice(0, 8).map(function(item, i) {
                var numClass = i === 0 ? 'top1' : (i === 1 ? 'top2' : (i === 2 ? 'top3' : ''));
                return '<li class="rank-item">' +
                    '<span class="rank-num ' + numClass + '">' + (i+1) + '</span>' +
                    '<div class="rank-content">' +
                        '<span class="rank-name">' + item.question + '</span>' +
                        '<span class="rank-value">' + item.count + '次</span>' +
                    '</div>' +
                '</li>';
            }).join('') + '</ul>';
        }

        function updateRecentSessions(data) {
            var wrap = document.getElementById('sessionScrollWrap');
            var list = data || [];
            if (list.length === 0) {
                wrap.innerHTML = '<table class="order-table"><thead><tr><th>用户</th><th>消息</th><th>时长</th><th>最后活跃</th><th>状态</th></tr></thead><tbody><tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:20px;">暂无会话</td></tr></tbody></table>';
                return;
            }
            var statusMap = { active: ['进行中', 'success'], waiting: ['等待中', 'warning'], closed: ['已结束', 'info'] };
            var renderRows = function(list) {
                return list.map(function(s) {
                    var st = statusMap[s.status] || ['未知', 'info'];
                    var lastTime = s.last_time ? s.last_time.substring(11, 16) : '--';
                    return '<tr><td>' + (s.user||'--') + '</td><td>' + (s.msg_count||0) + '条</td><td>' + (s.duration||'--') + '</td><td>' + lastTime + '</td><td><span class="status-tag ' + st[1] + '">' + st[0] + '</span></td></tr>';
                }).join('');
            };
            var rows = renderRows(list);
            wrap.innerHTML = '<table class="order-table"><thead><tr><th>用户</th><th>消息</th><th>时长</th><th>最后活跃</th><th>状态</th></tr></thead><tbody>' + rows + rows + '</tbody></table>';
        }

        // ========== 3D 地图 - 科幻增强版 ========== */
        function get3DMapOption(mode) {
            var isTrade = mode === 'trade';
            var scatterData = isTrade
                ? (currentData.provinceMapData || []).map(function(i) { return { name: i.name, value: i.value, count: i.count }; })
                : (currentData.serviceProvinceData || []).map(function(i) { return { name: i.name, value: i.value, count: i.count }; });

            // 根据模式设置颜色
            var mainColor = isTrade ? '#00f0ff' : '#34d399';
            var scatterColor = isTrade ? '#fbbf24' : '#34d399';
            var glowColor = isTrade ? 'rgba(251, 191, 36, 0.8)' : 'rgba(52, 211, 153, 0.8)';
            var borderColor = isTrade ? 'rgba(0, 240, 255, 0.5)' : 'rgba(52, 211, 153, 0.5)';

            // 计算最大值并从大到小排序
            var maxValue = 0;
            if (scatterData.length > 0) {
                scatterData.forEach(function(item) {
                    var val = isTrade ? (parseFloat(item.value && item.value[2]) || 0) : (parseInt(item.count) || 0);
                    if (val > maxValue) maxValue = val;
                });
                scatterData.sort(function(a, b) {
                    var valA = isTrade ? (parseFloat(a.value && a.value[2]) || 0) : (parseInt(a.count) || 0);
                    var valB = isTrade ? (parseFloat(b.value && b.value[2]) || 0) : (parseInt(b.count) || 0);
                    return valB - valA;
                });
            }

            // 只取前15个省份显示
            var topData = scatterData.slice(0, 15);

            // 生成飞线数据 - 少量
            var flyLinesData = [];
            topData.slice(0, 5).forEach(function(item, idx) {
                var val = isTrade ? (parseFloat(item.value && item.value[2]) || 0) : (parseInt(item.count) || 0);
                var height = maxValue > 0 ? (val / maxValue) * 3 + 0.5 : 0.5;
                flyLinesData.push({
                    coords: [[116.4, 39.9, height], [item.value[0], item.value[1], height]]
                });
            });

            return {
                tooltip: {
                    show: true,
                    formatter: function(p) {
                        if (p.seriesType === 'bar3D' || p.seriesType === 'lines3D') {
                            var amount = parseFloat(p.data && p.data.amount) || 0;
                            var amountStr = amount >= 10000 ? (amount / 10000).toFixed(1) + '万' : amount.toFixed(2);
                            var ratio = parseFloat(p.data && p.data.ratio) || 0;
                            var rank = Math.round(ratio * 100);
                            if (isTrade) {
                                return '<div style="padding:16px 20px;background:rgba(2,8,16,0.95);border:2px solid rgba(0,240,255,0.6);border-radius:4px;box-shadow:0 0 30px rgba(0,240,255,0.3),inset 0 0 20px rgba(0,240,255,0.1);min-width:180px;">' +
                                    '<div style="font-size:11px;color:rgba(0,240,255,0.6);letter-spacing:2px;margin-bottom:8px;">◆ DATA INFO ◆</div>' +
                                    '<div style="font-size:20px;font-weight:bold;color:#00f0ff;margin-bottom:10px;text-shadow:0 0 10px rgba(0,240,255,0.5);">' + p.name + '</div>' +
                                    '<div style="width:100%;height:1px;background:rgba(0,240,255,0.3);margin:10px 0;"></div>' +
                                    '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">' +
                                        '<span style="color:#94a3b8;font-size:12px;">交易金额</span>' +
                                        '<span style="color:#fbbf24;font-size:20px;font-weight:bold;text-shadow:0 0 10px rgba(251,191,36,0.5);">¥' + amountStr + '</span>' +
                                    '</div>' +
                                    '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">' +
                                        '<span style="color:#94a3b8;font-size:12px;">订单数量</span>' +
                                        '<span style="color:#34d399;font-size:14px;font-weight:bold;">' + (p.data.count || 0) + ' 笔</span>' +
                                    '</div>' +
                                    '<div style="display:flex;justify-content:space-between;align-items:center;">' +
                                        '<span style="color:#94a3b8;font-size:12px;">占比排名</span>' +
                                        '<span style="color:#00f0ff;font-size:14px;font-weight:bold;">Top ' + rank + '%</span>' +
                                    '</div>' +
                                  '</div>';
                            } else {
                                return '<div style="padding:16px 20px;background:rgba(2,8,16,0.95);border:2px solid rgba(52,211,153,0.6);border-radius:4px;box-shadow:0 0 30px rgba(52,211,153,0.3),inset 0 0 20px rgba(52,211,153,0.1);min-width:180px;">' +
                                    '<div style="font-size:11px;color:rgba(52,211,153,0.6);letter-spacing:2px;margin-bottom:8px;">◆ SERVICE INFO ◆</div>' +
                                    '<div style="font-size:20px;font-weight:bold;color:#34d399;margin-bottom:10px;text-shadow:0 0 10px rgba(52,211,153,0.5);">' + p.name + '</div>' +
                                    '<div style="width:100%;height:1px;background:rgba(52,211,153,0.3);margin:10px 0;"></div>' +
                                    '<div style="display:flex;justify-content:space-between;align-items:center;">' +
                                        '<span style="color:#94a3b8;font-size:12px;">咨询用户</span>' +
                                        '<span style="color:#34d399;font-size:20px;font-weight:bold;text-shadow:0 0 10px rgba(52,211,153,0.5);">' + Math.round(amount) + ' 人</span>' +
                                    '</div>' +
                                  '</div>';
                            }
                        }
                        return p.name ? '<strong style="color:' + mainColor + '">' + p.name + '</strong>' : '';
                    },
                    backgroundColor: 'transparent',
                    borderColor: 'transparent',
                    borderWidth: 0,
                    textStyle: { color: '#e0f2fe', fontSize: 13 }
                },
                backgroundColor: 'transparent',
                geo3D: {
                    map: 'china',
                    roam: false,
                    silent: false,
                    environment: '#030b1a',
                    shading: 'color',
                    postEffect: { enable: false },
                    temporalSuperSampling: { enable: false },
                    viewControl: {
                        distance: 90,
                        alpha: 50,
                        beta: 10,
                        minAlpha: 30,
                        maxAlpha: 70,
                        minBeta: -180,
                        maxBeta: 180,
                        rotateSensitivity: 0,
                        zoomSensitivity: 0,
                        panSensitivity: 0,
                        autoRotate: true,
                        autoRotateAfterStill: 0.5,
                        autoRotateSpeed: 1.5,
                        damping: 0.9,
                        center: [0, 0, 0]
                    },
                    light: {
                        main: {
                            intensity: 1.2,
                            shadow: false,
                            alpha: 40,
                            beta: 40
                        },
                        ambient: { intensity: 0.7 }
                    },
                    regionHeight: 2,
                    itemStyle: {
                        color: isTrade ? '#0a1a2e' : '#0a1e1a',
                        opacity: 0.9,
                        borderWidth: 1.2,
                        borderColor: borderColor
                    },
                    emphasis: {
                        itemStyle: {
                            color: isTrade ? '#1e3a5e' : '#1a3a2e'
                        },
                        label: {
                            show: true,
                            textStyle: {
                                color: mainColor,
                                fontSize: 12,
                                fontWeight: 'bold',
                                backgroundColor: 'rgba(6, 18, 38, 0.9)',
                                padding: [3, 6],
                                borderRadius: 3
                            }
                        }
                    },
                    label: { show: false },
                    groundPlane: {
                        show: true,
                        color: '#020810'
                    }
                },
                series: topData.length > 0 ? [
                    // 柱状光柱 - 方形光柱，金额显示在顶部
                    {
                        type: 'bar3D',
                        coordinateSystem: 'geo3D',
                        geo3DIndex: 0,
                        data: topData.map(function(item, index) {
                            if (isTrade) {
                                var amount = parseFloat(item.value && item.value[2]) || 0;
                                var ratio = maxValue > 0 ? amount / maxValue : 0;
                                var height = ratio * 4 + 1;
                                return {
                                    name: item.name,
                                    value: [item.value[0], item.value[1], height],
                                    count: parseInt(item.count) || 0,
                                    amount: amount,
                                    ratio: ratio
                                };
                            } else {
                                var count = parseInt(item.count) || 0;
                                var ratio = maxValue > 0 ? count / maxValue : 0;
                                var height = ratio * 4 + 1;
                                return {
                                    name: item.name,
                                    value: [item.value[0], item.value[1], height],
                                    count: count,
                                    amount: count,
                                    ratio: ratio
                                };
                            }
                        }),
                        shading: 'color',
                        barSize: 0.6,
                        bevelSize: 0.05,
                        label: {
                            show: true,
                            distance: 3,
                            position: 'top',
                            formatter: function(p) {
                                if (isTrade) {
                                    var amount = parseFloat(p.data && p.data.amount) || 0;
                                    if (amount >= 10000) {
                                        return '¥' + (amount / 10000).toFixed(1) + '万';
                                    }
                                    return '¥' + amount.toFixed(2);
                                } else {
                                    var count = parseInt(p.data && p.data.count) || 0;
                                    return count + '人';
                                }
                            },
                            textStyle: {
                                color: '#ffffff',
                                fontSize: 11,
                                fontWeight: 'bold',
                                textShadowColor: scatterColor,
                                textShadowBlur: 8
                            }
                        },
                        itemStyle: {
                            color: isTrade ? '#fbbf24' : '#34d399',
                            opacity: 0.75
                        },
                        emphasis: {
                            itemStyle: {
                                color: '#ffffff',
                                opacity: 0.95
                            }
                        }
                    },
                    // 飞线层 - 持续流光
                    {
                        type: 'lines3D',
                        coordinateSystem: 'geo3D',
                        effect: {
                            show: true,
                            period: 3,
                            trailLength: 0.5,
                            color: '#ffffff',
                            trailWidth: 2
                        },
                        lineStyle: {
                            color: scatterColor,
                            width: 1,
                            opacity: 0.5
                        },
                        blendMode: 'lighter',
                        data: flyLinesData
                    }
                ] : []
            };
        }

        function render3DMap(forceClear) {
            if (!chinaGeoLoaded) { setTimeout(function() { render3DMap(forceClear); }, 100); return; }
            if (!charts.chinaMap3D || !currentData) return;
            if (forceClear) {
                charts.chinaMap3D.clear();
            }
            charts.chinaMap3D.setOption(get3DMapOption(currentMapMode), true);
        }

        // ========== 图表切换函数 ==========
        function switchPayType(mode) {
            if (payTypeMode === mode) return;
            payTypeMode = mode;
            var panel = document.querySelector('#payTypeChart').closest('.card');
            if (panel) panel.querySelectorAll('.chart-switch-btn').forEach(function(btn) {
                btn.classList.toggle('active', btn.dataset.mode === mode);
            });
            if (currentData) updatePayTypeChart(currentData);
        }

        function switchOrderStatus(mode) {
            if (orderStatusMode === mode) return;
            orderStatusMode = mode;
            var panel = document.querySelector('#orderStatusChart').closest('.card');
            if (panel) panel.querySelectorAll('.chart-switch-btn').forEach(function(btn) {
                btn.classList.toggle('active', btn.dataset.mode === mode);
                btn.classList.toggle('green', mode === 'amount');
            });
            if (currentData) updateOrderStatusChart(currentData);
        }

        function switchHourlyTrend(mode) {
            if (hourlyTrendMode === mode) return;
            hourlyTrendMode = mode;
            var panel = document.querySelector('#hourlyTrendChart').closest('.card');
            if (panel) panel.querySelectorAll('.chart-switch-btn').forEach(function(btn) {
                btn.classList.toggle('active', btn.dataset.mode === mode);
            });
            if (currentData) updateHourlyTrend(currentData.hourlyTrend);
        }

        function switchServiceHourly(mode) {
            if (serviceHourlyMode === mode) return;
            serviceHourlyMode = mode;
            var panel = document.querySelector('#serviceHourlyChart').closest('.card');
            if (panel) panel.querySelectorAll('.chart-switch-btn').forEach(function(btn) {
                btn.classList.toggle('active', btn.dataset.mode === mode);
            });
            if (currentData) updateServiceHourlyChart(currentData.serviceHourlyTrend);
        }

        // ========== resize ==========
        function handleResize() {
            Object.values(charts).forEach(function(c) {
                if (c) c.resize();
            });
        }

        // ========== 初始化 ==========
        $(document).ready(function() {
            updateTime();
            setInterval(updateTime, 1000);
            initCharts();
            loadData();
            loadOrders();
            refreshTimer = setInterval(updateRefreshCount, 1000);
            window.addEventListener('resize', handleResize);
        });
    </script>
</body>
</html>
