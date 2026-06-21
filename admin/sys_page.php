<?php
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

@header('Content-Type: text/html; charset=UTF-8');
include("../includes/common.php");

if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$feature_name = isset($_GET['feature']) ? trim($_GET['feature']) : '';

\lib\Authorization::renderProRequired($feature_name);
