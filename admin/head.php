<?php
@header('Content-Type: text/html; charset=UTF-8');

if(!isset($version_info)){
    $isPro = \lib\ProCheck::verify();
    $version_info = [
        'version_type' => $isPro ? 'pro' : 'free', 
        'is_pro' => $isPro, 
        'expire_time' => 0, 
        'expire_date' => '', 
        'packages' => [], 
        'app_name' => ''
    ];
}


if($islogin==1){}else exit("<script language='javascript'>window.location.href='login.php';</script>");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title><?php echo $conf['title']?> - 支付管理中心</title>
    <link rel="stylesheet" href="./assets/css/admin-element.css?v=1.3">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css">
    <link href="/assets/vendor/twitter-bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="../assets/css/bootstrap-table.css?v=1" rel="stylesheet"/>
    <link href="/assets/vendor/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"/>
    <script src="/assets/vendor/modernizr/2.8.3/modernizr.min.js"></script>
    <script src="/assets/vendor/jquery/3.4.1/jquery.min.js"></script>
    <script src="/assets/vendor/twitter-bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="/assets/vendor/layer/3.1.1/layer.js"></script>
    <script src="../assets/js/bootstrap-table.min.js"></script>
    <script src="../assets/js/custom.js"></script>
    <?php echo \lib\Authorization::getJsCheckScript(); ?>
    <!--[if lt IE 9]>
    <script src="/assets/vendor/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="/assets/vendor/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
:root {
    --primary-color: #409EFF;
    --primary-light: #66b1ff;
    --primary-dark: #337ecc;
    --success-color: #67C23A;
    --warning-color: #E6A23C;
    --danger-color: #F56C6C;
    --info-color: #909399;
    --text-primary: #303133;
    --text-regular: #606266;
    --text-secondary: #909399;
    --text-placeholder: #C0C4CC;
    --border-color: #DCDFE6;
    --border-light: #E4E7ED;
    --border-lighter: #EBEEF5;
    --fill-blank: #F5F7FA;
    --fill-light: #FAFAFA;
    --white: #FFFFFF;
    --black: #000000;
    --card-radius: 8px;
    --card-shadow: 0 2px 12px 0 rgba(0, 0, 0, 0.06);
    --transition-duration: 0.3s;
}
html { background: var(--fill-blank); }
body {
    font-family: 'Inter', 'PingFang SC', 'Microsoft YaHei', 'Helvetica Neue', Helvetica, Arial, sans-serif;
    font-size: 14px;
    color: var(--text-primary);
    background-color: var(--fill-blank);
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}
a { color: var(--primary-color); text-decoration: none; transition: color var(--transition-duration); }
a:hover { color: var(--primary-light); text-decoration: none; }
a:focus { text-decoration: none; }
.container-fluid { padding: 20px; }
.center-block { float: none !important; margin: 0 auto; }
.form-inline { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-bottom: 16px; }
.form-inline .form-group { display: flex; align-items: center; gap: 8px; margin-bottom: 0; }
.form-inline .form-group label { margin-bottom: 0; white-space: nowrap; font-size: 13px; color: var(--text-secondary); }
.form-control {
    display: block;
    width: 100%;
    height: 36px;
    padding: 6px 12px;
    font-size: 14px;
    line-height: 1.5;
    color: var(--text-primary);
    background-color: var(--white);
    background-image: none;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    transition: all 0.2s;
    box-sizing: border-box;
}
.form-control:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 2px rgba(64, 158, 255, 0.2); }
.form-control:hover { border-color: var(--primary-light); }
.form-control::placeholder { color: var(--text-placeholder); }
select.form-control {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23909399' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 12px;
    padding-right: 32px;
    padding-left: 12px;
    cursor: pointer;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
select.form-control:focus {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23409eff' d='M6 3L11 8H1z'/%3E%3C/svg%3E");
}
.input-sm, .form-control.input-sm, select.input-sm {
    height: 36px !important;
    padding: 6px 12px !important;
    padding-right: 32px !important;
    font-size: 14px !important;
    line-height: 1.5 !important;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.input-lg, .form-control.input-lg {
    height: 44px !important;
    padding: 10px 16px !important;
    font-size: 16px !important;
}
.input-group { position: relative; display: flex; width: 100%; align-items: stretch; }
.input-group .form-control { flex: 1; width: 1%; min-width: 0; }
.input-group .form-control:first-child { border-top-right-radius: 0; border-bottom-right-radius: 0; }
.input-group .form-control:last-child { border-top-left-radius: 0; border-bottom-left-radius: 0; }
.input-group .form-control:not(:first-child):not(:last-child) { border-radius: 0; }
.input-group-addon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 80px;
    height: 36px;
    padding: 6px 16px;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.5;
    color: var(--text-regular);
    text-align: center;
    background-color: var(--fill-blank);
    border: 1px solid var(--border-color);
    white-space: nowrap;
    box-sizing: border-box;
    flex-shrink: 0;
    cursor: pointer;
    transition: all 0.2s;
}
.input-group-addon.w-auto { min-width: auto; padding: 6px 8px; }
.input-group-addon.w-sm { min-width: 40px; }
.input-group-addon.w-md { min-width: 80px; }
.input-group-addon.w-lg { min-width: 100px; }
.input-group-addon:first-child { border-right: 0; border-radius: 6px 0 0 6px; }
.input-group-addon:last-child { border-left: 0; border-radius: 0 6px 6px 0; }
.input-group-addon:not(:first-child):not(:last-child) { border-radius: 0; border-left: 0; border-right: 0; }
.input-group-addon + .form-control { border-top-left-radius: 0; border-bottom-left-radius: 0; }
.form-control + .input-group-addon { border-top-right-radius: 0; border-bottom-right-radius: 0; }
.input-group-addon + .input-group-addon { border-left: 0; }
.input-group-addon i, .input-group-addon .fa { font-size: 14px; line-height: 1; }
.input-group-addon a { color: var(--text-regular); text-decoration: none; }
.input-group-addon a:hover { color: var(--primary-color); }
.input-daterange { display: flex; align-items: stretch; }
.input-daterange input { width: 120px; }
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 500;
    border-radius: 6px;
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    line-height: 1.5;
    white-space: nowrap;
}
.btn:focus, .btn:active:focus { outline: none; }
.btn-primary { background: var(--primary-color); color: #fff; border-color: var(--primary-color); }
.btn-primary:hover, .btn-primary:focus { background: var(--primary-light); border-color: var(--primary-light); color: #fff; }
.btn-success { background: var(--success-color); color: #fff; border-color: var(--success-color); }
.btn-success:hover, .btn-success:focus { background: #85ce61; border-color: #85ce61; color: #fff; }
.btn-danger { background: var(--danger-color); color: #fff; border-color: var(--danger-color); }
.btn-danger:hover, .btn-danger:focus { background: #f78989; border-color: #f78989; color: #fff; }
.btn-warning { background: var(--warning-color); color: #fff; border-color: var(--warning-color); }
.btn-warning:hover, .btn-warning:focus { background: #ebb563; border-color: #ebb563; color: #fff; }
.btn-info { background: var(--primary-color); color: #fff; border-color: var(--primary-color); }
.btn-info:hover, .btn-info:focus { background: var(--primary-light); border-color: var(--primary-light); color: #fff; }
.btn-default { background: var(--white); color: var(--text-regular); border-color: var(--border-color); }
.btn-default:hover, .btn-default:focus { color: var(--primary-color); border-color: var(--primary-color); background: var(--white); }
.btn-white { background: var(--white); color: var(--text-regular); border-color: var(--border-color); }
.btn-white:hover, .btn-white:focus { color: var(--primary-color); border-color: var(--primary-color); }
.btn-link { background: transparent; color: var(--primary-color); border: none; padding: 0; }
.btn-link:hover, .btn-link:focus { color: var(--primary-light); text-decoration: none; }
.btn-xs, .btn-sm { padding: 4px 12px; font-size: 12px; height: 28px; border-radius: 4px; }
.btn-xs { padding: 2px 8px; font-size: 12px; height: 24px; }
.btn-lg { padding: 10px 20px; font-size: 15px; height: 42px; border-radius: 8px; }
.btn-block { display: flex; width: 100%; }
.btn-group { display: inline-flex; }
.btn-group .btn { border-radius: 0; }
.btn-group .btn:first-child { border-radius: 6px 0 0 6px; }
.btn-group .btn:last-child { border-radius: 0 6px 6px 0; }
.btn-group .btn:not(:last-child) { border-right: none; }
.btn-group .dropdown-toggle { display: inline-flex; align-items: center; }
.caret { display: inline-block; width: 0; height: 0; margin-left: 4px; vertical-align: middle; border-top: 4px solid currentColor; border-right: 4px solid transparent; border-left: 4px solid transparent; }
.dropdown-menu {
    position: absolute;
    top: 100%;
    left: 0;
    z-index: 1050;
    display: none;
    float: left;
    min-width: 160px;
    padding: 8px 0;
    margin: 4px 0 0;
    font-size: 14px;
    text-align: left;
    list-style: none;
    background-color: var(--white);
    border: 1px solid var(--border-lighter);
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
}
.dropdown-menu > li > a {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    clear: both;
    font-weight: normal;
    line-height: 1.5;
    color: var(--text-regular);
    white-space: nowrap;
    text-decoration: none;
    transition: all 0.2s;
}
.dropdown-menu > li > a:hover { background-color: var(--fill-blank); color: var(--primary-color); }
.dropdown-menu > .active > a, .dropdown-menu > .active > a:hover { color: var(--primary-color); background-color: rgba(64, 158, 255, 0.1); }
.dropdown-menu .divider { height: 1px; background: var(--border-lighter); margin: 8px 0; }
.open > .dropdown-menu { display: block; }
.label {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    font-size: 11px;
    font-weight: 500;
    line-height: 1.5;
    border-radius: 4px;
    text-align: center;
    white-space: nowrap;
}
.label-primary { background: rgba(64, 158, 255, 0.1); color: var(--primary-color); border: 1px solid rgba(64, 158, 255, 0.2); }
.label-success { background: rgba(103, 194, 58, 0.1); color: var(--success-color); border: 1px solid rgba(103, 194, 58, 0.2); }
.label-warning { background: rgba(230, 162, 60, 0.1); color: var(--warning-color); border: 1px solid rgba(230, 162, 60, 0.2); }
.label-danger { background: rgba(245, 108, 108, 0.1); color: var(--danger-color); border: 1px solid rgba(245, 108, 108, 0.2); }
.label-info { background: rgba(64, 158, 255, 0.1); color: var(--primary-color); border: 1px solid rgba(64, 158, 255, 0.2); }
.label-default { background: var(--fill-blank); color: var(--text-secondary); border: 1px solid var(--border-color); }
.badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    font-size: 12px;
    font-weight: 500;
    line-height: 1;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    background-color: var(--danger-color);
    border-radius: 10px;
}
.table {
    width: 100%;
    border-collapse: collapse;
    background-color: var(--white);
    border-radius: 8px;
    overflow: hidden;
}
.table > thead > tr > th {
    padding: 14px 16px;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-secondary);
    background-color: var(--fill-blank);
    border-bottom: 1px solid var(--border-lighter);
    text-align: left;
    white-space: nowrap;
}
.table > tbody > tr > td {
    padding: 14px 16px;
    font-size: 13px;
    color: var(--text-primary);
    border-bottom: 1px solid var(--border-lighter);
    vertical-align: middle;
}
.table > tbody > tr:hover > td { background-color: var(--fill-light); }
.table-striped > tbody > tr:nth-of-type(odd) { background-color: var(--fill-light); }
.table-striped > tbody > tr:nth-of-type(odd):hover > td { background-color: var(--fill-blank); }
.table-responsive { overflow-x: auto; }
.table > tbody > tr > td .btn { margin: 2px; }
.pagination {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding-left: 0;
    margin: 16px 0;
}
.pagination > li { display: inline-flex; }
.pagination > li > a, .pagination > li > span {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 32px;
    height: 32px;
    padding: 0 10px;
    font-size: 13px;
    color: var(--text-regular);
    text-decoration: none;
    background-color: var(--white);
    border: 1px solid var(--border-color);
    border-radius: 6px;
    margin: 0 2px;
    transition: all 0.2s;
}
.pagination > li > a:hover { color: var(--primary-color); border-color: var(--primary-color); }
.pagination > .active > a, .pagination > .active > a:hover { z-index: 3; color: #fff; cursor: default; background-color: var(--primary-color); border-color: var(--primary-color); }
.pagination > .disabled > a, .pagination > .disabled > a:hover { color: var(--text-placeholder); cursor: not-allowed; background-color: var(--white); border-color: var(--border-color); }
.alert {
    padding: 12px 16px;
    margin-bottom: 16px;
    border: 1px solid transparent;
    border-radius: 6px;
    font-size: 14px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}
.alert-success { color: var(--success-color); background-color: rgba(103, 194, 58, 0.1); border-color: rgba(103, 194, 58, 0.2); }
.alert-info { color: var(--primary-color); background-color: rgba(64, 158, 255, 0.1); border-color: rgba(64, 158, 255, 0.2); }
.alert-warning { color: var(--warning-color); background-color: rgba(230, 162, 60, 0.1); border-color: rgba(230, 162, 60, 0.2); }
.alert-danger { color: var(--danger-color); background-color: rgba(245, 108, 108, 0.1); border-color: rgba(245, 108, 108, 0.2); }
.close { float: right; font-size: 18px; font-weight: normal; line-height: 1; color: var(--text-secondary); text-shadow: none; opacity: 1; filter: none; transition: color 0.2s; }
.close:hover { color: var(--text-primary); }
.modal-content {
    position: relative;
    background-color: var(--white);
    border: none;
    border-radius: 12px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    outline: 0;
}
.modal-header {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border-lighter);
    background-color: var(--fill-light);
    border-radius: 12px 12px 0 0;
}
.modal-title { margin: 0; font-size: 16px; font-weight: 600; color: var(--text-primary); }
.modal-body { padding: 20px; position: relative; }
.modal-footer {
    padding: 12px 20px;
    border-top: 1px solid var(--border-lighter);
    text-align: right;
    background-color: var(--fill-light);
    border-radius: 0 0 12px 12px;
}
.modal-footer .btn + .btn { margin-left: 8px; }
.nav-tabs {
    border-bottom: 1px solid var(--border-lighter);
    margin-bottom: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    background: var(--fill-light);
    padding: 8px 12px 0;
    border-radius: 8px 8px 0 0;
}
.nav-tabs > li { float: none; margin-bottom: 0; }
.nav-tabs > li > a {
    padding: 10px 18px;
    line-height: 1.5;
    font-size: 13px;
    color: var(--text-secondary);
    border: none;
    border-radius: 6px 6px 0 0;
    background: transparent;
    text-decoration: none;
    transition: all 0.2s;
    display: block;
}
.nav-tabs > li > a:hover { color: var(--primary-color); background: rgba(64, 158, 255, 0.08); }
.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus { color: #fff; background: var(--primary-color); border: none; }
.tab-content { padding: 0; }
.tab-pane { display: none; }
.tab-pane.active { display: block; }
.tab-pane > .panel { margin-bottom: 0; border-radius: 0 0 8px 8px; }
.panel {
    border: none;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    background-color: var(--white);
    margin-bottom: 20px;
    overflow: hidden;
    transition: box-shadow 0.2s;
}
.panel:hover { box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1); }
.panel-heading { padding: 16px 20px; border-bottom: 1px solid var(--border-lighter); background-color: var(--fill-light); }
.panel-title { font-size: 16px; font-weight: 600; color: var(--text-primary); margin: 0; display: flex; align-items: center; gap: 8px; }
.panel-title::before { content: ''; width: 4px; height: 16px; background: var(--primary-color); border-radius: 2px; }
.panel-body { padding: 20px; }
.panel-footer { padding: 12px 20px; background-color: var(--fill-light); border-top: 1px solid var(--border-lighter); }
.panel-info .panel-heading { background-color: rgba(64, 158, 255, 0.1); }
.panel-info .panel-title { color: var(--primary-color); }
.panel-info .panel-title::before { background: var(--primary-color); }
.panel-success .panel-heading { background-color: rgba(103, 194, 58, 0.1); }
.panel-success .panel-title { color: var(--success-color); }
.panel-success .panel-title::before { background: var(--success-color); }
.panel-warning .panel-heading { background-color: rgba(230, 162, 60, 0.1); }
.panel-warning .panel-title { color: var(--warning-color); }
.panel-warning .panel-title::before { background: var(--warning-color); }
.panel-danger .panel-heading { background-color: rgba(245, 108, 108, 0.1); }
.panel-danger .panel-title { color: var(--danger-color); }
.panel-danger .panel-title::before { background: var(--danger-color); }
.panel-primary .panel-heading { background: linear-gradient(135deg, #409EFF 0%, #66b1ff 100%); }
.panel-primary .panel-title { color: #fff; }
.panel-primary .panel-title::before { background: rgba(255,255,255,0.8); }
.list-group { padding-left: 0; margin-bottom: 16px; }
.list-group-item {
    position: relative;
    display: flex;
    align-items: center;
    padding: 12px 16px;
    margin-bottom: 0;
    background-color: var(--white);
    border: 1px solid var(--border-lighter);
    transition: background 0.2s;
}
.list-group-item:first-child { border-radius: 8px 8px 0 0; }
.list-group-item:last-child { margin-bottom: 0; border-radius: 0 0 8px 8px; }
.list-group-item:hover { background-color: var(--fill-light); }
.progress { height: 8px; margin-bottom: 16px; overflow: hidden; background-color: var(--fill-blank); border-radius: 4px; }
.progress-bar { float: left; width: 0; height: 100%; font-size: 12px; line-height: 8px; color: #fff; text-align: center; background-color: var(--primary-color); transition: width 0.4s ease; }
.progress-bar-success { background-color: var(--success-color); }
.progress-bar-warning { background-color: var(--warning-color); }
.progress-bar-danger { background-color: var(--danger-color); }
.well { min-height: 20px; padding: 16px; margin-bottom: 16px; background-color: var(--fill-blank); border: 1px solid var(--border-lighter); border-radius: 8px; box-shadow: none; }
.well-lg { padding: 24px; }
.well-sm { padding: 8px; }
hr { margin-top: 16px; margin-bottom: 16px; border: 0; border-top: 1px solid var(--border-lighter); }
.checkbox, .radio { position: relative; display: block; margin-top: 0; margin-bottom: 8px; }
.checkbox label, .radio label { min-height: 20px; padding-left: 24px; margin-bottom: 0; font-weight: normal; cursor: pointer; }
.checkbox input[type="checkbox"], .radio input[type="radio"] { position: absolute; margin-left: -20px; }
.help-block { display: block; margin-top: 0; margin-bottom: 0; color: var(--text-secondary); font-size: 12px; min-height: 24px; }
.has-error .form-control { border-color: var(--danger-color); }
.has-error .control-label { color: var(--danger-color); }
.has-success .form-control { border-color: var(--success-color); }
.has-success .control-label { color: var(--success-color); }
.has-warning .form-control { border-color: var(--warning-color); }
.has-warning .control-label { color: var(--warning-color); }
.breadcrumb { padding: 8px 0; margin-bottom: 16px; list-style: none; background-color: transparent; border-radius: 4px; }
.breadcrumb > li { display: inline-block; }
.breadcrumb > li + li::before { padding: 0 8px; color: var(--border-color); content: "/"; }
.breadcrumb > .active { color: var(--text-secondary); }
.breadcrumb > li a { color: var(--text-regular); text-decoration: none; }
.breadcrumb > li a:hover { color: var(--primary-color); }
.pull-right { float: right !important; }
.pull-left { float: left !important; }
.text-primary { color: var(--primary-color); }
.text-success { color: var(--success-color); }
.text-warning { color: var(--warning-color); }
.text-danger { color: var(--danger-color); }
.text-info { color: var(--primary-color); }
.text-muted { color: var(--text-secondary); }
.text-center { text-align: center; }
.text-left { text-align: left; }
.text-right { text-align: right; }
.clearfix::after { content: ''; display: table; clear: both; }
.animated { -webkit-animation-duration: .3s; animation-duration: .3s; }
.flipInX { -webkit-animation-name: flipInX; animation-name: flipInX; }
@-webkit-keyframes flipInX {
    0% { -webkit-transform: perspective(400px) rotateX(90deg); transform: perspective(400px) rotateX(90deg); opacity: 0; }
    40% { -webkit-transform: perspective(400px) rotateX(-10deg); transform: perspective(400px) rotateX(-10deg); }
    70% { -webkit-transform: perspective(400px) rotateX(10deg); transform: perspective(400px) rotateX(10deg); }
    100% { -webkit-transform: perspective(400px) rotateX(0); transform: perspective(400px) rotateX(0); opacity: 1; }
}
@keyframes flipInX {
    0% { -webkit-transform: perspective(400px) rotateX(90deg); transform: perspective(400px) rotateX(90deg); opacity: 0; }
    40% { -webkit-transform: perspective(400px) rotateX(-10deg); transform: perspective(400px) rotateX(-10deg); }
    70% { -webkit-transform: perspective(400px) rotateX(10deg); transform: perspective(400px) rotateX(10deg); }
    100% { -webkit-transform: perspective(400px) rotateX(0); transform: perspective(400px) rotateX(0); opacity: 1; }
}
.layui-layer { border-radius: 12px!important; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2)!important; }
.layui-layer-title { height: 56px; line-height: 56px; padding: 0 24px; font-size: 16px; font-weight: 500; color: var(--text-primary); background-color: var(--white)!important; border-bottom: 1px solid var(--border-lighter)!important; border-radius: 12px 12px 0 0!important; }
.layui-layer-btn { padding: 12px 20px; border-top: 1px solid var(--border-lighter); background-color: var(--white); border-radius: 0 0 12px 12px; }
.layui-layer-btn a { height: 36px; line-height: 36px; padding: 0 20px; border-radius: 6px; font-size: 14px; }
.layui-layer-btn .layui-layer-btn0 { background-color: var(--primary-color)!important; border-color: var(--primary-color)!important; color: #fff!important; }
.layui-layer-btn .layui-layer-btn0:hover { background-color: var(--primary-light)!important; border-color: var(--primary-light)!important; }
.layui-layer-btn .layui-layer-btn1 { background-color: var(--white)!important; border-color: var(--border-color)!important; color: var(--text-regular)!important; }
.layui-layer-btn .layui-layer-btn1:hover { color: var(--primary-color); border-color: var(--primary-color); }
.layui-layer-content { color: var(--text-primary); font-size: 14px; }
.layui-layer-msg { border: none!important; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15)!important; }
.layui-layer-hui { background-color: rgba(0,0,0,0.8)!important; border-radius: 8px!important; }
.layui-layer-loading .layui-layer-content { background: transparent; }
.layui-layer-rim { border: none!important; }
.bootstrap-table .fixed-table-container { border: 1px solid var(--border-lighter); border-radius: 8px; overflow: hidden; }
.bootstrap-table .fixed-table-toolbar { margin-bottom: 16px; }
.bootstrap-table .fixed-table-pagination { padding: 12px 16px; }
.bootstrap-table .table { border: none; margin: 0; }
.bootstrap-table .table thead th { border-bottom: 1px solid var(--border-lighter); }
.bootstrap-table .table tbody tr:last-child td { border-bottom: none; }
.bootstrap-table .pagination { margin: 0; }
.bootstrap-table .page-list { display: inline-flex; align-items: center; gap: 8px; }
.bootstrap-table .page-list .btn-group { display: inline-flex; }
.bootstrap-table .fixed-table-pagination .pagination-detail { font-size: 13px; color: var(--text-secondary); }
.bootstrap-table .fixed-table-pagination .page-list .btn { padding: 4px 12px; font-size: 12px; }
.bootstrap-table .fixed-table-pagination .page-list .dropup .dropdown-menu { margin-bottom: 4px; }
.bootstrap-table .fixed-table-pagination .btn-group .btn:first-child { border-radius: 6px 0 0 6px; }
.bootstrap-table .fixed-table-pagination .btn-group .btn:last-child { border-radius: 0 6px 6px 0; }
.bootstrap-table .search input { height: 36px; padding: 6px 12px; font-size: 14px; border: 1px solid var(--border-color); border-radius: 6px; transition: all 0.2s; }
.bootstrap-table .search input:focus { border-color: var(--primary-color); box-shadow: 0 0 0 2px rgba(64, 158, 255, 0.2); outline: none; }
.bootstrap-table .fixed-table-toolbar .bs-bars, .bootstrap-table .fixed-table-toolbar .search, .bootstrap-table .fixed-table-toolbar .columns { display: inline-flex; align-items: center; }
.bootstrap-table .fixed-table-toolbar .columns .btn { padding: 6px 12px; font-size: 13px; }
.bootstrap-table .fixed-table-toolbar .columns .btn.active { background: var(--primary-color); border-color: var(--primary-color); color: #fff; }
.bootstrap-table .fixed-table-body .table tbody tr.selected td { background-color: rgba(64, 158, 255, 0.1); }
.bootstrap-table .fixed-table-body .table tbody tr.selected:hover td { background-color: rgba(64, 158, 255, 0.15); }
.bootstrap-table .fixed-table-container .table thead th .both { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23909399' d='M6 3L3 6h6L6 3zM6 9L3 6h6L6 9z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right center; padding-right: 20px; }
.bootstrap-table .fixed-table-container .table thead th .asc { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23409EFF' d='M6 3L3 6h6L6 3z'/%3E%3C/svg%3E"); }
.bootstrap-table .fixed-table-container .table thead th .desc { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23409EFF' d='M6 9L3 6h6L6 9z'/%3E%3C/svg%3E"); }
.datepicker { border-radius: 8px; border: 1px solid var(--border-lighter); box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12); }
.datepicker table tr td, .datepicker table tr th { border-radius: 4px; }
.datepicker table tr td.active, .datepicker table tr td.active:hover, .datepicker table tr td.active.disabled, .datepicker table tr td.active.disabled:hover { background-color: var(--primary-color)!important; border-color: var(--primary-color)!important; }
.datepicker table tr td.day:hover, .datepicker table tr td.day.focused { background: var(--fill-blank); }
.datepicker thead tr:first-child th:hover { background: var(--fill-blank); }
.datepicker .datepicker-switch:hover, .datepicker .prev:hover, .datepicker .next:hover { background: var(--fill-blank); }
.layui-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 0 20px; height: 38px; font-size: 14px; border-radius: 6px; cursor: pointer; transition: all 0.3s; border: 1px solid transparent; text-decoration: none; white-space: nowrap; }
.layui-btn-primary { background: var(--white); border-color: var(--border-color); color: var(--text-regular); }
.layui-btn-primary:hover { border-color: var(--primary-color); color: var(--primary-color); }
.layui-btn-normal { background: var(--primary-color); border-color: var(--primary-color); color: #fff; }
.layui-btn-normal:hover { background: var(--primary-light); border-color: var(--primary-light); }
.layui-btn-danger { background: var(--danger-color); border-color: var(--danger-color); color: #fff; }
.layui-btn-danger:hover { background: #f78989; border-color: #f78989; }
.layui-btn-warm { background: var(--warning-color); border-color: var(--warning-color); color: #fff; }
.layui-btn-warm:hover { background: #ebb563; border-color: #ebb563; }
.layui-btn-sm { height: 32px; padding: 0 16px; font-size: 13px; }
.layui-btn-xs { height: 26px; padding: 0 10px; font-size: 12px; }
.layui-btn-lg { height: 44px; padding: 0 28px; font-size: 16px; }
.layui-btn-fluid { width: 100%; }
.layui-btn-group { display: inline-flex; }
.layui-btn-group .layui-btn { border-radius: 0; margin-left: -1px; }
.layui-btn-group .layui-btn:first-child { border-radius: 6px 0 0 6px; margin-left: 0; }
.layui-btn-group .layui-btn:last-child { border-radius: 0 6px 6px 0; }
.layui-input, .layui-textarea { display: block; width: 100%; height: 38px; padding: 0 12px; font-size: 14px; color: var(--text-primary); background-color: var(--white); background-image: none; border: 1px solid var(--border-color); border-radius: 6px; transition: all 0.2s; box-sizing: border-box; }
.layui-input:focus, .layui-textarea:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 2px rgba(64, 158, 255, 0.2); }
.layui-input:hover, .layui-textarea:hover { border-color: var(--primary-light); }
.layui-input::placeholder, .layui-textarea::placeholder { color: var(--text-placeholder); }
.layui-textarea { min-height: 100px; padding: 10px 12px; line-height: 1.5; resize: vertical; }
.layui-select { height: 38px; }
.layui-form-item { margin-bottom: 20px; }
.layui-form-item .layui-form-label { display: block; margin-bottom: 8px; font-size: 14px; color: var(--text-regular); font-weight: 500; }
.layui-form-select .layui-input { padding-right: 30px; cursor: pointer; }
.layui-form-select dl { border: 1px solid var(--border-lighter); border-radius: 6px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12); }
.layui-form-select dl dd.layui-this { background-color: var(--primary-color); }
.layui-form-checkbox { position: relative; display: inline-flex; align-items: center; cursor: pointer; }
.layui-form-checkbox > input { position: absolute; opacity: 0; }
.layui-form-checkbox > div { display: inline-flex; align-items: center; gap: 6px; padding-left: 24px; position: relative; }
.layui-form-checkbox > div::before { content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; border: 1px solid var(--border-color); border-radius: 4px; background: var(--white); transition: all 0.2s; }
.layui-form-checkbox > input:checked + div::before { background: var(--primary-color); border-color: var(--primary-color); }
.layui-form-checkbox > input:checked + div::after { content: ''; position: absolute; left: 5px; top: 50%; transform: translateY(-50%) rotate(45deg); width: 4px; height: 8px; border: 2px solid #fff; border-top: none; border-left: none; }
.layui-form-switch { position: relative; display: inline-block; width: 50px; height: 26px; cursor: pointer; }
.layui-form-switch > input { position: absolute; opacity: 0; }
.layui-form-switch > div { width: 100%; height: 100%; background: var(--text-placeholder); border-radius: 13px; transition: all 0.2s; position: relative; }
.layui-form-switch > div::after { content: ''; position: absolute; top: 3px; left: 3px; width: 20px; height: 20px; background: #fff; border-radius: 50%; transition: all 0.2s; }
.layui-form-switch > input:checked + div { background: var(--primary-color); }
.layui-form-switch > input:checked + div::after { left: 27px; }
.layui-icon { font-family: 'remixicon' !important; font-style: normal; font-size: 16px; display: inline-flex; align-items: center; justify-content: center; }
.layui-icon-search:before { content: '\f0d1'; }
.layui-icon-refresh:before { content: '\f064'; }
.layui-icon-addition:before { content: '\f0c9'; }
.layui-icon-close:before { content: '\eb99'; }
.layui-icon-ok:before { content: '\f0f5'; }
.layui-icon-delete:before { content: '\f0e9'; }
.layui-icon-edit:before { content: '\f0c5'; }
.layui-icon-username:before { content: '\f0e0'; }
.layui-icon-password:before { content: '\f0e1'; }
.layui-icon-loading { animation: spin 1s linear infinite; }
.layui-icon-loading:before { content: '\f04b'; }
.layui-icon-rmb:before { content: '\f0e6'; }
.layui-icon-template:before { content: '\f0c0'; }
.layui-icon-upload:before { content: '\f0c2'; }
.layui-icon-download:before { content: '\f0c1'; }
.layui-icon-set:before { content: '\f0b4'; }
.layui-icon-rate:before { content: '\f0c8'; }
.layui-icon-left:before { content: '\ea64'; }
.layui-icon-right:before { content: '\ea6e'; }
.layui-icon-top:before { content: '\ea77'; }
.layui-icon-down:before { content: '\ea4e'; }
.layui-anim { animation-duration: 0.3s; animation-fill-mode: both; }
.layui-anim-rotate { animation: spin 1s linear infinite; }
.layui-anim-loop { animation-iteration-count: infinite; }
.layui-tab { margin-bottom: 20px; }
.layui-tab-title { display: flex; border-bottom: 1px solid var(--border-lighter); margin-bottom: 0; list-style: none; padding: 0; }
.layui-tab-title li { padding: 12px 20px; font-size: 14px; color: var(--text-regular); cursor: pointer; position: relative; transition: all 0.2s; }
.layui-tab-title li:hover { color: var(--primary-color); }
.layui-tab-title li.layui-this { color: var(--primary-color); font-weight: 500; }
.layui-tab-title li.layui-this::after { content: ''; position: absolute; bottom: -1px; left: 0; right: 0; height: 2px; background: var(--primary-color); }
.layui-tab-content { padding: 20px 0; }
.layui-tab-item { display: none; }
.layui-tab-item.layui-show { display: block; }
.layui-layer { border-radius: 12px !important; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2) !important; }
.layui-layer-title { height: 56px; line-height: 56px; padding: 0 24px; font-size: 16px; font-weight: 500; color: var(--text-primary); background-color: var(--white) !important; border-bottom: 1px solid var(--border-lighter) !important; border-radius: 12px 12px 0 0 !important; }
.layui-layer-btn { padding: 12px 20px; border-top: 1px solid var(--border-lighter); background-color: var(--white); border-radius: 0 0 12px 12px; }
.layui-layer-btn a { height: 36px; line-height: 36px; padding: 0 20px; border-radius: 6px; font-size: 14px; }
.layui-layer-btn .layui-layer-btn0 { background-color: var(--primary-color) !important; border-color: var(--primary-color) !important; color: #fff !important; }
.layui-layer-btn .layui-layer-btn0:hover { background-color: var(--primary-light) !important; border-color: var(--primary-light) !important; }
.layui-layer-btn .layui-layer-btn1 { background-color: var(--white) !important; border-color: var(--border-color) !important; color: var(--text-regular) !important; }
.layui-layer-btn .layui-layer-btn1:hover { color: var(--primary-color); border-color: var(--primary-color); }
.layui-layer-content { color: var(--text-primary); font-size: 14px; }
.layui-layer-msg { border: none !important; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important; }
.layui-layer-hui { background-color: rgba(0,0,0,0.8) !important; border-radius: 8px !important; }
.layui-layer-loading .layui-layer-content { background: transparent; }
.layui-layer-rim { border: none !important; }
.layui-table { width: 100%; border-collapse: collapse; background-color: var(--white); border-radius: 8px; overflow: hidden; }
.layui-table th, .layui-table td { padding: 12px 16px; font-size: 14px; border-bottom: 1px solid var(--border-lighter); text-align: left; }
.layui-table th { background-color: var(--fill-blank); color: var(--text-secondary); font-weight: 500; }
.layui-table td { color: var(--text-primary); }
.layui-table tbody tr:hover { background-color: var(--fill-light); }
.layui-page { display: flex; align-items: center; gap: 4px; margin: 16px 0; }
.layui-page a, .layui-page span { display: inline-flex; align-items: center; justify-content: center; min-width: 32px; height: 32px; padding: 0 10px; font-size: 13px; color: var(--text-regular); text-decoration: none; background-color: var(--white); border: 1px solid var(--border-color); border-radius: 6px; margin: 0 2px; transition: all 0.2s; }
.layui-page a:hover { color: var(--primary-color); border-color: var(--primary-color); }
.layui-page .layui-this { color: #fff; cursor: default; background-color: var(--primary-color); border-color: var(--primary-color); }
.layui-page .layui-disabled { color: var(--text-placeholder); cursor: not-allowed; background-color: var(--white); border-color: var(--border-color); }
.layui-card { background: var(--white); border-radius: 8px; box-shadow: var(--card-shadow); margin-bottom: 20px; }
.layui-card-header { padding: 16px 20px; border-bottom: 1px solid var(--border-lighter); font-size: 16px; font-weight: 500; color: var(--text-primary); }
.layui-card-body { padding: 20px; }
.layui-badge { display: inline-flex; align-items: center; padding: 2px 8px; font-size: 12px; border-radius: 4px; }
.layui-badge-dot { width: 8px; height: 8px; border-radius: 50%; padding: 0; }
.layui-bg-blue { background-color: var(--primary-color); color: #fff; }
.layui-bg-green { background-color: var(--success-color); color: #fff; }
.layui-bg-orange { background-color: var(--warning-color); color: #fff; }
.layui-bg-red { background-color: var(--danger-color); color: #fff; }
.layui-bg-gray { background-color: var(--text-secondary); color: #fff; }
.layui-bg-black { background-color: var(--text-primary); color: #fff; }
.layui-show { display: block !important; }
.layui-hide { display: none !important; }
.layui-clear { clear: both; }
.layui-clear::after { content: ''; display: table; clear: both; }
.layui-elip { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.layui-unselect { user-select: none; }
.layui-disabled { opacity: 0.5; cursor: not-allowed !important; }

body.dark-mode {
    --text-primary: #E5EAF3;
    --text-regular: #CFD3DC;
    --text-secondary: #A3A6AD;
    --text-placeholder: #8D9095;
    --border-color: #4C4D4F;
    --border-light: #414243;
    --border-lighter: #363637;
    --fill-blank: #1D1D1D;
    --fill-light: #191919;
    --white: #141414;
    --black: #FFFFFF;
    --card-shadow: 0 2px 12px 0 rgba(0, 0, 0, 0.3);
}

body.dark-mode,
body.dark-mode html {
    background-color: #1D1D1D !important;
}

body.dark-mode .page-container {
    background-color: #1D1D1D;
}

body.dark-mode .panel {
    background: var(--white);
    box-shadow: var(--card-shadow);
}

body.dark-mode .panel-heading {
    background: var(--fill-light);
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .panel-body {
    background: var(--white);
}

body.dark-mode .table > thead > tr > th {
    background: var(--fill-blank);
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .table > tbody > tr > td {
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .table > tbody > tr:hover > td {
    background: var(--fill-light);
}

body.dark-mode .form-control {
    background: var(--white);
    border-color: var(--border-color);
    color: var(--text-primary);
}

body.dark-mode .form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 2px rgba(64, 158, 255, 0.3);
}

body.dark-mode .btn-default {
    background: var(--white);
    border-color: var(--border-color);
    color: var(--text-regular);
}

body.dark-mode .btn-default:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
}

body.dark-mode .input-group-addon {
    background: var(--fill-blank);
    border-color: var(--border-color);
    color: var(--text-secondary);
}

body.dark-mode .dropdown-menu {
    background: var(--white);
    border-color: var(--border-lighter);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

body.dark-mode .dropdown-menu > li > a:hover {
    background: var(--fill-blank);
}

body.dark-mode .modal-content {
    background: var(--white);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
}

body.dark-mode .modal-header {
    background: var(--fill-light);
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .modal-footer {
    background: var(--fill-light);
    border-top-color: var(--border-lighter);
}

body.dark-mode .alert {
    border-color: transparent;
}

body.dark-mode .layui-layer {
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4) !important;
}

body.dark-mode .layui-layer-title {
    background-color: var(--white) !important;
    border-bottom-color: var(--border-lighter) !important;
}

body.dark-mode .layui-layer-btn {
    background-color: var(--white);
    border-top-color: var(--border-lighter);
}

body.dark-mode .bootstrap-table .fixed-table-container {
    border-color: var(--border-lighter);
}

body.dark-mode .bootstrap-table .table {
    background: var(--white);
}

body.dark-mode .bootstrap-table .table thead th {
    background: var(--fill-blank);
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .bootstrap-table .table tbody td {
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .bootstrap-table .table tbody tr:hover td {
    background: var(--fill-light);
}

body.dark-mode .bootstrap-table .search input {
    background: var(--white);
    border-color: var(--border-color);
    color: var(--text-primary);
}

body.dark-mode .bootstrap-table .search input:focus {
    border-color: var(--primary-color);
}

body.dark-mode .pagination > li > a,
body.dark-mode .pagination > li > span {
    background: var(--white);
    border-color: var(--border-color);
    color: var(--text-regular);
}

body.dark-mode .pagination > li > a:hover {
    background: rgba(64, 158, 255, 0.1);
    border-color: var(--primary-color);
    color: var(--primary-color);
}

body.dark-mode .pagination > .active > a {
    background: var(--primary-color);
    border-color: var(--primary-color);
}

body.dark-mode .datepicker {
    background: var(--white);
    border-color: var(--border-lighter);
}

body.dark-mode .datepicker table tr td.day:hover {
    background: var(--fill-blank);
}

body.dark-mode .datepicker thead tr:first-child th:hover {
    background: var(--fill-blank);
}

body.dark-mode .list-group-item {
    background: var(--white);
    border-color: var(--border-lighter);
}

body.dark-mode .list-group-item:hover {
    background: var(--fill-light);
}

body.dark-mode .well {
    background: var(--fill-blank);
    border-color: var(--border-lighter);
}

body.dark-mode .progress {
    background: var(--fill-blank);
}

body.dark-mode .close {
    color: var(--text-secondary);
    text-shadow: none;
}

body.dark-mode .close:hover {
    color: var(--text-primary);
}

body.dark-mode .help-block {
    color: var(--text-secondary);
}

body.dark-mode .checkbox label,
body.dark-mode .radio label {
    color: var(--text-regular);
}

body.dark-mode .nav-tabs {
    background: var(--fill-light);
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .nav-tabs > li > a {
    color: var(--text-secondary);
}

body.dark-mode .nav-tabs > li > a:hover {
    color: var(--text-primary);
    background: rgba(64, 158, 255, 0.08);
}

body.dark-mode .nav-tabs > li.active > a {
    color: #fff;
    background: var(--primary-color);
}

body.dark-mode .tab-pane {
    background: transparent;
}

body.dark-mode .card {
    background: var(--white);
    border-color: var(--border-lighter);
}

body.dark-mode .kpi-card {
    background: var(--white);
    border-color: var(--border-lighter);
}

body.dark-mode .data-table th {
    background: var(--fill-blank);
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .data-table td {
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .data-table tbody tr:hover {
    background: var(--fill-light);
}

body.dark-mode .sys-item {
    background: var(--fill-blank);
}

body.dark-mode .rank-item {
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .empty-state i {
    color: var(--border-light);
}

body.dark-mode .layui-card {
    background: var(--white);
    box-shadow: var(--card-shadow);
}

body.dark-mode .layui-card-header {
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .layui-table {
    background: var(--white);
}

body.dark-mode .layui-table th,
body.dark-mode .layui-table td {
    border-bottom-color: var(--border-lighter);
}

body.dark-mode .layui-table tbody tr:hover {
    background: var(--fill-light);
}

body.dark-mode .layui-input,
body.dark-mode .layui-textarea {
    background: var(--white);
    border-color: var(--border-color);
    color: var(--text-primary);
}

body.dark-mode .layui-form-select dl {
    background: var(--white);
    border-color: var(--border-lighter);
}

body.dark-mode select.form-control {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23A3A6AD' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
}

body.dark-mode select.form-control:focus {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23409eff' d='M6 3L11 8H1z'/%3E%3C/svg%3E");
}

.theme-transition,
.theme-transition *,
.theme-transition *::before,
.theme-transition *::after {
    transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease !important;
}

@media (max-width: 768px) {
    .container-fluid { padding: 12px; }
    .form-inline { flex-direction: column; align-items: stretch; }
    .form-inline .form-group { width: 100%; }
    .form-inline .form-control { width: 100%; }
    .btn-group { flex-wrap: wrap; }
    .btn-group .btn { flex: 1; min-width: 80px; }
    .layui-btn { padding: 0 16px; height: 36px; font-size: 13px; }
    .layui-input { height: 36px; }
    .filter-bar { flex-wrap: wrap; }
    .filter-bar .search-input { max-width: 100%; }
}
    </style>
    <script>
    var LANG_DATA = <?php 
        $jsonLang = json_encode($LANG_DATA, JSON_UNESCAPED_SLASHES);
        echo $jsonLang !== false ? $jsonLang : '{}';
    ?>;
    var CURRENT_LANG = '<?php echo htmlspecialchars($CURRENT_LANG, ENT_QUOTES, 'UTF-8'); ?>';
    function _l(key, args) {
        var keys = key.split('.');
        var value = LANG_DATA;
        for (var i = 0; i < keys.length; i++) {
            if (value && value.hasOwnProperty(keys[i])) {
                value = value[keys[i]];
            } else {
                return key;
            }
        }
        if (args !== undefined && args !== null) {
            if (!Array.isArray(args)) args = [args];
            return value.replace(/%s/g, function() { return args.length ? args.shift() : '%s'; });
        }
        return value;
    }
    var _echartsLoaded = false;
    var _echartsCallbacks = [];
    function loadEcharts(callback) {
        if (_echartsLoaded && typeof echarts !== 'undefined') {
            if (callback) callback();
            return;
        }
        if (callback) _echartsCallbacks.push(callback);
        if (!document.getElementById('echarts-script')) {
            var s = document.createElement('script');
            s.id = 'echarts-script';
            s.src = '../assets/js/echarts.min.js';
            s.onload = function() {
                _echartsLoaded = true;
                _echartsCallbacks.forEach(function(cb) { cb(); });
                _echartsCallbacks = [];
            };
            document.head.appendChild(s);
        }
    }
    function convertToTabs(containerSelector, tabTitles) {
        var $container = $(containerSelector);
        if (!$container.length) return;
        var $panels = $container.find('> .panel');
        if ($panels.length === 0) return;
        var tabId = 'tabs-' + Math.random().toString(36).substr(2, 9);
        var $tabNav = $('<ul class="nav nav-tabs" role="tablist" style="margin-bottom: 15px;"></ul>');
        var $tabContent = $('<div class="tab-content"></div>');
        $panels.each(function(index) {
            var $panel = $(this);
            var $heading = $panel.find('.panel-heading');
            var originalTitle = $heading.find('.panel-title').text() || ('Tab ' + (index + 1));
            var tabTitle = originalTitle;
            for (var key in tabTitles) {
                if (originalTitle.indexOf(key) !== -1 || originalTitle === key) {
                    tabTitle = tabTitles[key];
                    break;
                }
            }
            var panelId = tabId + '-panel-' + index;
            var navItemId = tabId + '-nav-' + index;
            var $navItem = $('<li role="presentation"><a href="#' + panelId + '" role="tab" data-toggle="tab">' + tabTitle + '</a></li>');
            if (index === 0) $navItem.addClass('active');
            $tabNav.append($navItem);
            var $tabPane = $('<div role="tabpanel" class="tab-pane" id="' + panelId + '"></div>');
            if (index === 0) $tabPane.addClass('active');
            $heading.remove();
            $tabPane.append($panel.children());
            $tabContent.append($tabPane);
        });
        $container.prepend($tabContent).prepend($tabNav);
        $tabNav.find('a').click(function(e) {
            e.preventDefault();
            $(this).tab('show');
        });
    }
    </script>
    <script>
    (function() {
        var savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
            document.documentElement.classList.add('dark-mode-preload');
        }
        document.addEventListener('DOMContentLoaded', function() {
            if (savedTheme === 'dark') {
                document.body.classList.add('dark-mode');
                document.documentElement.classList.remove('dark-mode-preload');
            }
        });
        
        window.addEventListener('message', function(e) {
            if (e.data && e.data.type === 'themeChange') {
                var theme = e.data.theme;
                localStorage.setItem('theme', theme);
                if (document.body) {
                    document.body.classList.add('theme-transition');
                    if (theme === 'dark') {
                        document.body.classList.add('dark-mode');
                    } else {
                        document.body.classList.remove('dark-mode');
                    }
                    setTimeout(function() {
                        document.body.classList.remove('theme-transition');
                    }, 500);
                }
            }
        });
    })();
    </script>
    <style>
        html.dark-mode-preload,
        html.dark-mode-preload body {
            background-color: #1D1D1D !important;
        }
    </style>
</head>
