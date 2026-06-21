<?php
// 对于授权相关接口，在加载common.php之前设置跳过授权验证标志
$act=isset($_GET['act'])?$_GET['act']:null;
if($act === 'auto_fetch_authcode' || $act === 'proxy_auth_check' || $act === 'save_auth_cache'){
	define('SKIP_AUTH_CHECK', true);
}
include("../includes/common.php");

// 不需要登录验证和Referer检查的接口
$noAuthRequired = ['auto_fetch_authcode', 'proxy_auth_check', 'save_auth_cache'];
if(!in_array($act, $noAuthRequired)){
	if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");
	if(!checkRefererHost())exit('{"code":403}');
}

@header('Content-Type: application/json; charset=UTF-8');

switch($act){
case 'getcount':
	$thtime=date("Y-m-d").' 00:00:00';
	$yestime=date("Y-m-d", strtotime("-1 day")).' 00:00:00';
	$yesetime=date("Y-m-d", strtotime("-1 day")).' 23:59:59';

	$is_pro = \lib\ProCheck::verify();

	$paytype = [];
	$rs = $DB->getAll("SELECT id,name,showname FROM pre_type WHERE status=1");
	foreach($rs as $row){
		$paytype[$row['id']] = $row['showname'];
	}
	unset($rs);

	$channel = [];
	$rs = $DB->getAll("SELECT id,name FROM pre_channel WHERE status=1");
	foreach($rs as $row){
		$channel[$row['id']] = $row['name'];
	}
	unset($rs);

	$tongji_cachetime=getSetting('tongji_cachetime', true);
	$tongji_cache = $CACHE->read('tongji');
	if($tongji_cachetime+300>=time() && $tongji_cache && !isset($_GET['getnew'])){
		$array = unserialize($tongji_cache);
		$count1 = $array['count1'] ?? 0;
		$count2 = $array['count2'] ?? 0;
		$count3 = $array['count3'] ?? 0;
		$count4 = $array['count4'] ?? 0;
		$count5 = $array['count5'] ?? 0;
		$count15 = $array['count15'] ?? 0;
		$count16 = $array['count16'] ?? 0;
		$success_rate = $array['success_rate'] ?? 100;
		$order_today = $array['order_today'] ?? [];
		$usermoney = $array['usermoney'] ?? 0;
		$settlemoney = $array['settlemoney'] ?? 0;
		$todayVsYesterday = $array['todayVsYesterday'] ?? [];
		$settleStats = $array['settleStats'] ?? [];
		$orderStatusData = $array['orderStatusData'] ?? ['completed'=>0,'pending'=>0,'failed'=>0];
		$orderAmountData = $array['orderAmountData'] ?? ['small'=>0,'medium'=>0,'large'=>0];
		$channelRanking = $array['channelRanking'] ?? [];
		$paytypeWeekly = $array['paytypeWeekly'] ?? [];
		$paytypeMonthly = $array['paytypeMonthly'] ?? [];
		$topMerchants = $array['topMerchants'] ?? [];
		$weeklyTrend = $array['weeklyTrend'] ?? ['dates'=>[],'orders'=>[],'money'=>[],'profit'=>[]];
		$monthlyTrend = $array['monthlyTrend'] ?? ['dates'=>[],'orders'=>[],'money'=>[],'profit'=>[]];
		$provinceMapData = $array['provinceMapData'] ?? [];
		$hourlyTrend = $array['hourlyTrend'] ?? ['hours'=>[],'orders'=>[],'money'=>[]];
		$serviceStats = $array['serviceStats'] ?? [];
		$serviceHourlyTrend = $array['serviceHourlyTrend'] ?? ['hours'=>[],'user_msgs'=>[],'cs_msgs'=>[]];
		$serviceProvinceData = $array['serviceProvinceData'] ?? [];
		$sessionStatusData = $array['sessionStatusData'] ?? ['active'=>0,'waiting'=>0,'closed'=>0];
		$serviceRanking = $array['serviceRanking'] ?? [];
		$hotQuestions = $array['hotQuestions'] ?? [];
		$recentSessions = $array['recentSessions'] ?? [];
		$applymentsStats = $array['applymentsStats'] ?? [];
		$payapiStats = $array['payapiStats'] ?? ['enabled'=>false, 'today_orders'=>0, 'today_money'=>0, 'today_fee'=>0, 'total_orders'=>0, 'total_money'=>0, 'total_fee'=>0, 'user_count'=>0];
	}else{
		$count1=$DB->getColumn("SELECT count(*) from pre_order");
		$count2=$DB->getColumn("SELECT count(*) from pre_user");
		$plugincount=$DB->getColumn("SELECT count(*) from pre_plugin");
		if($plugincount<1){
			\lib\Plugin::updateAll();
		}
		$isConvert = $DB->getRow("SELECT * FROM pre_channel WHERE status=1 AND config IS NULL LIMIT 1");
		if($isConvert){
			convert_channel_data();
			\lib\Plugin::updateAll();
		}

		$orderrow=$DB->getRow("SELECT COUNT(*) allnum,COUNT(IF(status>0, 1, NULL)) sucnum FROM pre_order WHERE addtime>='$thtime'");
		$success_rate = 100;
		if($orderrow){
			if($orderrow['allnum'] > 0){
				$success_rate = round($orderrow['sucnum']/$orderrow['allnum']*100,2);
			}
		}

		$count3=$DB->getColumn("SELECT count(*) from pre_order WHERE status=0");
		$count4=$DB->getColumn("SELECT count(*) from pre_order WHERE addtime>='$thtime'");
		$count5=$DB->getColumn("SELECT IFNULL(SUM(realmoney),0) from pre_order WHERE status=1 AND addtime>='$thtime'");

		// 订单状态分布（今日）
		$orderStatusData = [
			'completed' => intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE status=1 AND addtime>='$thtime'")),
			'pending' => intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE status=0 AND addtime>='$thtime'")),
			'failed' => intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE status=-1 AND addtime>='$thtime'"))
		];
		// 订单金额区间分布（今日）
		$orderAmountData = [
			'small' => intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE addtime>='$thtime' AND realmoney>0 AND realmoney<10")),
			'medium' => intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE addtime>='$thtime' AND realmoney>=10 AND realmoney<100")),
			'large' => intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE addtime>='$thtime' AND realmoney>=100"))
		];

		// 自有接口统计数据
		$payapiStats = ['enabled'=>false, 'today_orders'=>0, 'today_money'=>0, 'today_fee'=>0, 'total_orders'=>0, 'total_money'=>0, 'total_fee'=>0, 'user_count'=>0];
		if(\lib\UserPayApi::isUserOpen() || \lib\UserPayApi::isOfficialOpen()){
			\lib\UserPayApi::ensureTables();
			$payapiStats['enabled'] = true;
			$payapiStats['official_open'] = \lib\UserPayApi::isOfficialOpen();
			$payapiStats['user_open'] = \lib\UserPayApi::isUserOpen();
			// 今日自有接口订单
			$payapiStats['today_orders'] = intval($DB->getColumn("SELECT COUNT(*) FROM pre_payapi_log WHERE pay_mode=1 AND addtime>='$thtime'"));
			$payapiStats['today_money'] = round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_payapi_log WHERE pay_mode=1 AND addtime>='$thtime'")), 2);
			$payapiStats['today_fee'] = round(floatval($DB->getColumn("SELECT IFNULL(SUM(fee),0) FROM pre_payapi_log WHERE pay_mode=1 AND addtime>='$thtime'")), 2);
			// 昨日自有接口订单
			$payapiStats['yesterday_orders'] = intval($DB->getColumn("SELECT COUNT(*) FROM pre_payapi_log WHERE pay_mode=1 AND addtime>='$yestime' AND addtime<='$yesetime'"));
			$payapiStats['yesterday_money'] = round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_payapi_log WHERE pay_mode=1 AND addtime>='$yestime' AND addtime<='$yesetime'")), 2);
			// 总计
			$payapiStats['total_orders'] = intval($DB->getColumn("SELECT COUNT(*) FROM pre_payapi_log WHERE pay_mode=1"));
			$payapiStats['total_money'] = round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_payapi_log WHERE pay_mode=1")), 2);
			$payapiStats['total_fee'] = round(floatval($DB->getColumn("SELECT IFNULL(SUM(fee),0) FROM pre_payapi_log WHERE pay_mode=1")), 2);
			// 已配置自有接口的商户数
			$payapiStats['user_count'] = intval($DB->getColumn("SELECT COUNT(DISTINCT uid) FROM pre_user_payapi WHERE status=1"));
			// 官方代收今日订单
			$payapiStats['official_today_orders'] = intval($DB->getColumn("SELECT COUNT(*) FROM pre_payapi_log WHERE pay_mode=0 AND addtime>='$thtime'"));
			$payapiStats['official_today_money'] = round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_payapi_log WHERE pay_mode=0 AND addtime>='$thtime'")), 2);
		}

		$count15=$DB->getColumn("SELECT IFNULL(SUM(profitmoney),0) from pre_order WHERE status=1 AND addtime>='$thtime'");
		$count16=$DB->getColumn("SELECT IFNULL(SUM(profitmoney),0) from pre_order WHERE status=1 AND addtime>='$yestime' AND addtime<='$yesetime'");

		$todayVsYesterday = [
			'today' => [
				'orders' => intval($count4),
				'money' => round(floatval($count5), 2),
				'users' => intval($DB->getColumn("SELECT count(*) from pre_user WHERE addtime>='$thtime'")),
				'income' => round(floatval($count15), 2),
				'cost' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(getmoney),0) from pre_order WHERE status=1 AND addtime>='$thtime'")), 2)
			],
			'yesterday' => [
				'orders' => intval($DB->getColumn("SELECT count(*) from pre_order WHERE addtime>='$yestime' AND addtime<='$yesetime'")),
				'money' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) from pre_order WHERE status=1 AND addtime>='$yestime' AND addtime<='$yesetime'")), 2),
				'users' => intval($DB->getColumn("SELECT count(*) from pre_user WHERE addtime>='$yestime' AND addtime<='$yesetime'"))
			]
		];

		$settleStats = [
			'pending' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_settle WHERE status=0")), 2),
			'success' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_settle WHERE status=1")), 2),
			'today_count' => intval($DB->getColumn("SELECT count(*) FROM pre_settle WHERE addtime>='$thtime'")),
			'today_money' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_settle WHERE status=1 AND addtime>='$thtime'")), 2),
			'today' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_settle WHERE status=1 AND addtime>='$thtime'")), 2),
			'yesterday' => round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_settle WHERE status=1 AND addtime>='$yestime' AND addtime<='$yesetime'")), 2)
		];

		$topMerchants = [];
		$rs = $DB->getAll("SELECT u.uid, u.username, COUNT(o.trade_no) as order_count, SUM(o.realmoney) as total_money
			FROM pre_user u
			LEFT JOIN pre_order o ON u.uid=o.uid AND o.status=1 AND o.addtime>='$thtime'
			GROUP BY u.uid
			HAVING order_count > 0
			ORDER BY total_money DESC LIMIT 10");
		foreach($rs as $row){
			$topMerchants[] = ['uid'=>$row['uid'], 'username'=>$row['username']?:'用户'.$row['uid'], 'order_count'=>intval($row['order_count']), 'total_money'=>round(floatval($row['total_money']), 2), 'avg_money'=>intval($row['order_count'])>0?round(floatval($row['total_money'])/intval($row['order_count']),2):0];
		}
		unset($rs);

		$weeklyStartDate = date("Y-m-d", strtotime("-6 day"));
		$weeklyTrend = ['dates'=>[], 'orders'=>[], 'money'=>[], 'profit'=>[]];
		for($i=6; $i>=0; $i--){
			$weeklyTrend['dates'][] = date("m-d", strtotime("-{$i} day"));
		}
		$weeklyStats = $DB->getAll("SELECT DATE(addtime) as day, COUNT(*) as orders, IFNULL(SUM(realmoney),0) as money, IFNULL(SUM(profitmoney),0) as profit FROM pre_order WHERE status=1 AND addtime>='{$weeklyStartDate} 00:00:00' GROUP BY DATE(addtime) ORDER BY day ASC");
		$weeklyData = [];
		foreach($weeklyStats as $row){
			$weeklyData[$row['day']] = $row;
		}
		for($i=6; $i>=0; $i--){
			$day = date("Y-m-d", strtotime("-{$i} day"));
			if(isset($weeklyData[$day])){
				$weeklyTrend['orders'][] = intval($weeklyData[$day]['orders']);
				$weeklyTrend['money'][] = round(floatval($weeklyData[$day]['money']), 2);
				$weeklyTrend['profit'][] = round(floatval($weeklyData[$day]['profit']), 2);
			}else{
				$weeklyTrend['orders'][] = 0;
				$weeklyTrend['money'][] = 0;
				$weeklyTrend['profit'][] = 0;
			}
		}

		$monthlyStartDate = date("Y-m-d", strtotime("-29 day"));
		$monthlyTrend = ['dates'=>[], 'orders'=>[], 'money'=>[], 'profit'=>[]];
		for($i=29; $i>=0; $i--){
			$monthlyTrend['dates'][] = date("m-d", strtotime("-{$i} day"));
		}
		$monthlyStats = $DB->getAll("SELECT DATE(addtime) as day, COUNT(*) as orders, IFNULL(SUM(realmoney),0) as money, IFNULL(SUM(profitmoney),0) as profit FROM pre_order WHERE status=1 AND addtime>='{$monthlyStartDate} 00:00:00' GROUP BY DATE(addtime) ORDER BY day ASC");
		$monthlyData = [];
		foreach($monthlyStats as $row){
			$monthlyData[$row['day']] = $row;
		}
		for($i=29; $i>=0; $i--){
			$day = date("Y-m-d", strtotime("-{$i} day"));
			if(isset($monthlyData[$day])){
				$monthlyTrend['orders'][] = intval($monthlyData[$day]['orders']);
				$monthlyTrend['money'][] = round(floatval($monthlyData[$day]['money']), 2);
				$monthlyTrend['profit'][] = round(floatval($monthlyData[$day]['profit']), 2);
			}else{
				$monthlyTrend['orders'][] = 0;
				$monthlyTrend['money'][] = 0;
				$monthlyTrend['profit'][] = 0;
			}
		}

		$hourlyTrend = ['hours'=>[], 'orders'=>[], 'money'=>[]];
		$currentHour = intval(date('H'));
		for($h=0; $h<=$currentHour; $h++){
			$hourlyTrend['hours'][] = $h.':00';
		}
		$todayDate = date("Y-m-d");
		$hourlyStats = $DB->getAll("SELECT HOUR(addtime) as hour, COUNT(*) as orders, IFNULL(SUM(realmoney),0) as money FROM pre_order WHERE status=1 AND DATE(addtime)='{$todayDate}' GROUP BY HOUR(addtime) ORDER BY hour ASC");
		$hourlyData = [];
		foreach($hourlyStats as $row){
			$hourlyData[intval($row['hour'])] = $row;
		}
		for($h=0; $h<=$currentHour; $h++){
			if(isset($hourlyData[$h])){
				$hourlyTrend['orders'][] = intval($hourlyData[$h]['orders']);
				$hourlyTrend['money'][] = round(floatval($hourlyData[$h]['money']), 2);
			}else{
				$hourlyTrend['orders'][] = 0;
				$hourlyTrend['money'][] = 0;
			}
		}

		$provinceMapData = [];
		if($is_pro){
			$provinceCoords = [
				'北京' => [116.46, 39.92], '天津' => [117.2, 39.13], '河北' => [114.48, 38.03], '山西' => [112.53, 37.87],
				'内蒙古' => [111.65, 40.82], '辽宁' => [123.38, 41.8], '吉林' => [125.35, 43.88], '黑龙江' => [126.63, 45.75],
				'上海' => [121.48, 31.22], '江苏' => [118.78, 32.04], '浙江' => [120.19, 30.26], '安徽' => [117.27, 31.86],
				'福建' => [119.3, 26.08], '江西' => [115.89, 28.68], '山东' => [117.0, 36.65], '河南' => [113.65, 34.76],
				'湖北' => [114.31, 30.52], '湖南' => [112.98, 28.21], '广东' => [113.23, 23.16], '广西' => [108.33, 22.84],
				'海南' => [110.35, 20.02], '重庆' => [106.54, 29.59], '四川' => [104.06, 30.67], '贵州' => [106.71, 26.57],
				'云南' => [102.73, 25.04], '西藏' => [91.11, 29.97], '陕西' => [108.95, 34.27], '甘肃' => [103.73, 36.03],
				'青海' => [101.74, 36.56], '宁夏' => [106.27, 38.47], '新疆' => [87.68, 43.77], '台湾' => [121.51, 25.05],
				'香港' => [114.17, 22.28], '澳门' => [113.54, 22.19]
			];
			$provinceStats = [];
			$rs = $DB->getAll("SELECT ip, realmoney FROM pre_order WHERE status=1 AND addtime>='$thtime' AND ip IS NOT NULL AND ip != '' LIMIT 100");
			foreach($rs as $row){
				$ip = $row['ip'];
				$money = floatval($row['realmoney']);
				$cityInfo = get_ip_city($ip);
				if($cityInfo){
					foreach($provinceCoords as $province => $coords){
						if(strpos($cityInfo, $province) !== false || strpos($province, $cityInfo) !== false){
							if(!isset($provinceStats[$province])){
								$provinceStats[$province] = ['money' => 0, 'count' => 0];
							}
							$provinceStats[$province]['money'] += $money;
							$provinceStats[$province]['count']++;
							break;
						}
					}
				}
			}
			unset($rs);

			foreach($provinceStats as $province => $stats){
				if(isset($provinceCoords[$province])){
					$provinceMapData[] = [
						'name' => $province,
						'value' => [$provinceCoords[$province][0], $provinceCoords[$province][1], round($stats['money'], 2)],
						'count' => $stats['count']
					];
				}
			}

			usort($provinceMapData, function($a, $b) {
				return $b['value'][2] - $a['value'][2];
			});
		}

		$serviceStats = ['total_users'=>0,'today_users'=>0,'active_users'=>0,'total_messages'=>0,'today_messages'=>0,'unread_messages'=>0,'user_messages'=>0,'cs_messages'=>0,'avg_response_time'=>0,'total_sessions'=>0,'today_sessions'=>0];
		$serviceHourlyTrend = ['hours'=>[],'user_msgs'=>[],'cs_msgs'=>[]];
		$serviceProvinceData = [];
		$sessionStatusData = ['active'=>0,'waiting'=>0,'closed'=>0];
		$serviceRanking = [];
		$hotQuestions = [];
		$recentSessions = [];
		$applymentsStats = ['channel_count'=>0,'total'=>0,'pending'=>0,'approved'=>0,'rejected'=>0,'today'=>0];
		if($is_pro){
			$serviceStats = [
				'total_users' => intval($DB->getColumn("SELECT count(*) from pre_service_users")),
				'today_users' => intval($DB->getColumn("SELECT count(*) from pre_service_users WHERE DATE(create_time)='".date("Y-m-d")."'")),
				'active_users' => intval($DB->getColumn("SELECT count(*) from pre_service_users WHERE last_active >= '".date("Y-m-d H:i:s", strtotime("-30 minutes"))."'")),
				'total_messages' => intval($DB->getColumn("SELECT count(*) from pre_service_messages")),
				'today_messages' => intval($DB->getColumn("SELECT count(*) from pre_service_messages WHERE DATE(send_time)='".date("Y-m-d")."'")),
				'unread_messages' => intval($DB->getColumn("SELECT count(*) from pre_service_messages WHERE sender_type='user' AND is_read=0")),
				'user_messages' => intval($DB->getColumn("SELECT count(*) from pre_service_messages WHERE sender_type='user'")),
				'cs_messages' => intval($DB->getColumn("SELECT count(*) from pre_service_messages WHERE sender_type='cs'")),
				// 计算真实平均响应时间（用户消息到客服回复的时间差，分钟）
			'avg_response_time' => (function() use ($DB) {
				$msgs = $DB->getAll("SELECT user_uuid, sender_type, send_time FROM pre_service_messages ORDER BY user_uuid, send_time ASC");
				$lastUserTime = []; $responseTimes = [];
				foreach($msgs as $msg) {
					$uuid = $msg['user_uuid']; $t = strtotime($msg['send_time']);
					if($msg['sender_type'] == 'user') { $lastUserTime[$uuid] = $t; }
					else if($msg['sender_type'] == 'cs' && isset($lastUserTime[$uuid])) {
						$diff = ($t - $lastUserTime[$uuid]) / 60;
						if($diff >= 0 && $diff <= 1440) { $responseTimes[] = $diff; }
						unset($lastUserTime[$uuid]);
					}
				}
				return count($responseTimes) > 0 ? round(array_sum($responseTimes) / count($responseTimes), 1) : 0;
			})(),
			'total_sessions' => intval($DB->getColumn("SELECT count(DISTINCT user_uuid) from pre_service_messages")),
			'today_sessions' => intval($DB->getColumn("SELECT count(DISTINCT user_uuid) from pre_service_messages WHERE DATE(send_time)='".date("Y-m-d")."'"))
		];

			// 客服消息趋势（按小时 - 今日）
			$serviceHourlyTrend = ['hours'=>[],'user_msgs'=>[],'cs_msgs'=>[]];
			for($h=0; $h<24; $h++){
				$serviceHourlyTrend['hours'][] = sprintf('%02d:00', $h);
				$hourStart = date("Y-m-d ").sprintf('%02d:00:00', $h);
				$hourEnd = date("Y-m-d ").sprintf('%02d:59:59', $h);
				$serviceHourlyTrend['user_msgs'][] = intval($DB->getColumn("SELECT count(*) from pre_service_messages WHERE sender_type='user' AND send_time>='$hourStart' AND send_time<='$hourEnd'"));
				$serviceHourlyTrend['cs_msgs'][] = intval($DB->getColumn("SELECT count(*) from pre_service_messages WHERE sender_type='cs' AND send_time>='$hourStart' AND send_time<='$hourEnd'"));
			}

			// 客服消息趋势（7天）
			$serviceWeeklyTrend = ['dates'=>[],'user_msgs'=>[],'cs_msgs'=>[]];
			$serviceWeeklyStart = date("Y-m-d", strtotime("-6 day"));
			$serviceWeeklyStats = $DB->getAll("SELECT DATE(send_time) as day, sender_type, count(*) as cnt FROM pre_service_messages WHERE send_time>='$serviceWeeklyStart 00:00:00' GROUP BY DATE(send_time), sender_type ORDER BY day ASC");
			$serviceWeeklyData = [];
			foreach($serviceWeeklyStats as $row){
				$day = $row['day'];
				if(!isset($serviceWeeklyData[$day])) $serviceWeeklyData[$day] = ['user'=>0,'cs'=>0];
				if($row['sender_type'] == 'user') $serviceWeeklyData[$day]['user'] = intval($row['cnt']);
				else $serviceWeeklyData[$day]['cs'] = intval($row['cnt']);
			}
			for($i=6; $i>=0; $i--){
				$day = date("Y-m-d", strtotime("-{$i} day"));
				$serviceWeeklyTrend['dates'][] = date("m-d", strtotime($day));
				$serviceWeeklyTrend['user_msgs'][] = $serviceWeeklyData[$day]['user'] ?? 0;
				$serviceWeeklyTrend['cs_msgs'][] = $serviceWeeklyData[$day]['cs'] ?? 0;
			}

			// 客服消息趋势（30天）
			$serviceMonthlyTrend = ['dates'=>[],'user_msgs'=>[],'cs_msgs'=>[]];
			$serviceMonthlyStart = date("Y-m-d", strtotime("-29 day"));
			$serviceMonthlyStats = $DB->getAll("SELECT DATE(send_time) as day, sender_type, count(*) as cnt FROM pre_service_messages WHERE send_time>='$serviceMonthlyStart 00:00:00' GROUP BY DATE(send_time), sender_type ORDER BY day ASC");
			$serviceMonthlyData = [];
			foreach($serviceMonthlyStats as $row){
				$day = $row['day'];
				if(!isset($serviceMonthlyData[$day])) $serviceMonthlyData[$day] = ['user'=>0,'cs'=>0];
				if($row['sender_type'] == 'user') $serviceMonthlyData[$day]['user'] = intval($row['cnt']);
				else $serviceMonthlyData[$day]['cs'] = intval($row['cnt']);
			}
			for($i=29; $i>=0; $i--){
				$day = date("Y-m-d", strtotime("-{$i} day"));
				$serviceMonthlyTrend['dates'][] = date("m-d", strtotime($day));
				$serviceMonthlyTrend['user_msgs'][] = $serviceMonthlyData[$day]['user'] ?? 0;
				$serviceMonthlyTrend['cs_msgs'][] = $serviceMonthlyData[$day]['cs'] ?? 0;
			}

			// 客服会话状态分布
			$activeUuids = $DB->getAll("SELECT user_uuid, MAX(send_time) as last_msg FROM pre_service_messages WHERE send_time >= '".date("Y-m-d H:i:s", strtotime("-1 hour"))."' GROUP BY user_uuid");
			$serviceStats['active_sessions'] = count($activeUuids);
			$sessionStatusData = [
				'active' => count($activeUuids),
				'waiting' => intval($DB->getColumn("SELECT count(DISTINCT user_uuid) from pre_service_messages WHERE sender_type='user' AND is_read=0")),
				'closed' => max(0, $serviceStats['total_sessions'] - count($activeUuids) - intval($DB->getColumn("SELECT count(DISTINCT user_uuid) from pre_service_messages WHERE sender_type='user' AND is_read=0")))
			];

			// 客服活跃排行（基于真实消息数据）
			$serviceRanking = [];
			$rankingData = $DB->getAll("SELECT user_uuid, COUNT(*) as msg_count, MIN(send_time) as first_time, MAX(send_time) as last_time FROM pre_service_messages GROUP BY user_uuid ORDER BY msg_count DESC LIMIT 5");
			foreach($rankingData as $idx => $row) {
				$duration = strtotime($row['last_time']) - strtotime($row['first_time']);
				$durationStr = $duration < 60 ? $duration.'秒' : ($duration < 3600 ? round($duration/60).'分钟' : round($duration/3600,1).'小时');
				$serviceRanking[] = [
					'name' => '用户'.substr($row['user_uuid'], 0, 8),
					'msg_count' => intval($row['msg_count']),
					'avg_time' => $durationStr,
					'first_time' => $row['first_time']
				];
			}

			// 热门咨询问题（基于真实用户消息中提取的问题）
			$hotQuestions = [];
			// 提取包含问号或疑问词的用户消息
			$questionMsgs = $DB->getAll("SELECT message_content FROM pre_service_messages WHERE sender_type='user' AND (message_content LIKE '%?%' OR message_content LIKE '%？%' OR message_content LIKE '%怎么%' OR message_content LIKE '%如何%' OR message_content LIKE '%为什么%' OR message_content LIKE '%吗%') ORDER BY id DESC LIMIT 500");
			$questionCounts = [];
			foreach($questionMsgs as $msg) {
				$content = trim($msg['message_content']);
				// 取前12个字作为问题摘要
				$summary = mb_strlen($content) > 12 ? mb_substr($content, 0, 12) . '...' : $content;
				$questionCounts[$summary] = ($questionCounts[$summary] ?? 0) + 1;
			}
			arsort($questionCounts);
			$topQuestions = array_slice($questionCounts, 0, 5, true);
			$rank = 1;
			foreach($topQuestions as $question => $count) {
				$hotQuestions[] = ['question' => $question, 'count' => $count, 'rank' => $rank++];
			}
			if(count($hotQuestions) == 0) {
				$hotQuestions = [['question'=>'暂无咨询问题数据','count'=>0,'rank'=>1]];
			}

			// 实时会话（基于真实消息数据）
			$recentSessions = [];
			$sessionData = $DB->getAll("SELECT user_uuid, COUNT(*) as msg_count, MIN(send_time) as start_time, MAX(send_time) as last_time FROM pre_service_messages WHERE send_time >= '".date("Y-m-d H:i:s", strtotime("-24 hours"))."' GROUP BY user_uuid ORDER BY last_time DESC LIMIT 5");
			foreach($sessionData as $row) {
				$duration = strtotime($row['last_time']) - strtotime($row['start_time']);
				$durationStr = $duration < 60 ? $duration.'秒' : ($duration < 3600 ? round($duration/60).'分钟' : round($duration/3600,1).'小时');
				$idle = time() - strtotime($row['last_time']);
				$status = $idle < 600 ? 'active' : ($idle < 3600 ? 'waiting' : 'closed');
				$recentSessions[] = [
					'user' => '用户'.substr($row['user_uuid'], 0, 8),
					'msg_count' => intval($row['msg_count']),
					'duration' => $durationStr,
					'last_time' => $row['last_time'],
					'status' => $status
				];
			}

			// 客服地理分布（使用与交易数据相同的get_ip_city函数）
			$serviceProvinceData = [];
			$userIps = $DB->getAll("SELECT user_ip FROM pre_service_users WHERE user_ip IS NOT NULL AND user_ip != ''");
			$provinceCoords = [
				'北京'=>[116.4,39.9],'上海'=>[121.4,31.2],'广东'=>[113.2,23.1],'江苏'=>[118.7,32.0],'浙江'=>[120.1,30.2],
				'山东'=>[117.0,36.6],'河南'=>[113.6,34.7],'四川'=>[104.0,30.6],'湖北'=>[114.3,30.5],'湖南'=>[112.9,28.2],
				'福建'=>[119.3,26.0],'安徽'=>[117.2,31.8],'河北'=>[114.5,38.0],'陕西'=>[108.9,34.2],'辽宁'=>[123.4,41.8],
				'江西'=>[115.9,28.6],'重庆'=>[106.5,29.5],'云南'=>[102.7,25.0],'广西'=>[108.3,22.8],'山西'=>[112.5,37.8],
				'黑龙江'=>[126.6,45.7],'吉林'=>[125.3,43.8],'贵州'=>[106.7,26.6],'甘肃'=>[103.8,36.0],'海南'=>[110.3,20.0],
				'青海'=>[101.7,36.6],'台湾'=>[121.5,25.0],'内蒙古'=>[111.6,40.8],'新疆'=>[87.6,43.8],'西藏'=>[91.1,29.7],
				'宁夏'=>[106.3,38.5],'天津'=>[117.2,39.1],'香港'=>[114.2,22.3],'澳门'=>[113.5,22.2]
			];
			$provinceStats = [];
			foreach($userIps as $u) {
				$ip = $u['user_ip'];
				$cityInfo = get_ip_city($ip);
				if($cityInfo) {
					foreach($provinceCoords as $province => $coords) {
						if(strpos($cityInfo, $province) !== false || strpos($province, $cityInfo) !== false) {
							$provinceStats[$province] = ($provinceStats[$province] ?? 0) + 1;
							break;
						}
					}
				}
			}
			foreach($provinceStats as $province => $count) {
				if(isset($provinceCoords[$province])) {
					$coord = $provinceCoords[$province];
					$serviceProvinceData[] = ['name'=>$province,'value'=>[$coord[0],$coord[1],$count],'count'=>$count];
				}
			}
			usort($serviceProvinceData, function($a, $b) {
				return $b['value'][2] - $a['value'][2];
			});

			if(class_exists('\\lib\\Applyments\\CommUtil')){
				try {
					$applymentsStats['channel_count'] = intval($DB->getColumn("SELECT COUNT(*) FROM pre_applyments_channel WHERE status=1"));
					$applymentsStats['total'] = intval($DB->getColumn("SELECT COUNT(*) FROM pre_applyments_merchant"));
					$applymentsStats['pending'] = intval($DB->getColumn("SELECT COUNT(*) FROM pre_applyments_merchant WHERE status=1"));
					$applymentsStats['approved'] = intval($DB->getColumn("SELECT COUNT(*) FROM pre_applyments_merchant WHERE status=2 OR status=4"));
					$applymentsStats['rejected'] = intval($DB->getColumn("SELECT COUNT(*) FROM pre_applyments_merchant WHERE status=3"));
					$applymentsStats['today'] = intval($DB->getColumn("SELECT COUNT(*) FROM pre_applyments_merchant WHERE DATE(addtime)='".date('Y-m-d')."'"));
				} catch(Exception $e) {}
			}
		}

		$usermoney=$DB->getColumn("SELECT SUM(money) FROM pre_user WHERE money!='0.00'");
		$settlemoney=$DB->getColumn("SELECT SUM(money) FROM pre_settle");

		$today=date("Y-m-d");
		$rs=$DB->query("SELECT type,channel,realmoney,profitmoney from pre_order where status=1 and date>='$today'");
		$order_paytype = [];
		$order_channel = [];
		$profit_paytype = [];
		foreach($paytype as $id=>$type){
			$order_paytype[$id]=0;
			$profit_paytype[$id]=0;
		}
		foreach($channel as $id=>$type){
			$order_channel[$id]=0;
		}
		while($row = $rs->fetch())
		{
			$order_paytype[$row['type']]+=$row['realmoney'];
			$order_channel[$row['channel']]+=$row['realmoney'];
			if(!empty($row['profitmoney'])){
				$profit_paytype[$row['type']]+=$row['profitmoney'];
			}
		}
		foreach($order_paytype as $k=>$v){
			$order_paytype[$k] = round($v,2);
		}
		foreach($order_channel as $k=>$v){
			$order_channel[$k] = round($v,2);
		}
		foreach($profit_paytype as $k=>$v){
			$profit_paytype[$k] = round($v,2);
		}
		$allmoney=0;
		foreach($order_paytype as $order){
			$allmoney+=$order;
		}
		$allprofit=0;
		foreach($profit_paytype as $money){
			$allprofit+=$money;
		}

		$order_today['all']=round($allmoney,2);
		$order_today['profit_all']=round($allprofit,2);
		$order_today['paytype']=$order_paytype;
		$order_today['channel']=$order_channel;
		$order_today['profit_paytype']=$profit_paytype;

		// 通道成功率排行（今日各通道数据）
		$channelRanking = [];
		foreach($channel as $cid=>$cname){
			$allnum = intval($DB->getColumn("SELECT COUNT(*) FROM pre_order WHERE channel='{$cid}' AND addtime>='{$thtime}'"));
			$sucnum = intval($DB->getColumn("SELECT COUNT(*) FROM pre_order WHERE channel='{$cid}' AND status=1 AND addtime>='{$thtime}'"));
			$money = floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) FROM pre_order WHERE channel='{$cid}' AND status=1 AND addtime>='{$thtime}'"));
			$rate = $allnum > 0 ? round($sucnum / $allnum * 100, 1) : 0;
			$channelRanking[] = ['name'=>$cname, 'rate'=>$rate, 'money'=>round($money,2), 'total'=>$allnum, 'success'=>$sucnum];
		}
		usort($channelRanking, function($a, $b) {
			if ($b['total'] != $a['total']) return $b['total'] - $a['total'];
			return $b['rate'] - $a['rate'];
		});

		// 支付通道占比 - 7天真实数据
		$paytypeWeekly = [];
		foreach($paytype as $id=>$name){
			$paytypeWeekly[$id] = 0;
		}
		$weekStart = date("Y-m-d", strtotime("-6 day"));
		$rs = $DB->query("SELECT type, IFNULL(SUM(realmoney),0) as money FROM pre_order WHERE status=1 AND addtime>='{$weekStart} 00:00:00' GROUP BY type");
		while($row = $rs->fetch()){
			if(isset($paytype[$row['type']])){
				$paytypeWeekly[$row['type']] = round(floatval($row['money']), 2);
			}
		}
		// 支付通道占比 - 30天真实数据
		$paytypeMonthly = [];
		foreach($paytype as $id=>$name){
			$paytypeMonthly[$id] = 0;
		}
		$monthStart = date("Y-m-d", strtotime("-29 day"));
		$rs = $DB->query("SELECT type, IFNULL(SUM(realmoney),0) as money FROM pre_order WHERE status=1 AND addtime>='{$monthStart} 00:00:00' GROUP BY type");
		while($row = $rs->fetch()){
			if(isset($paytype[$row['type']])){
				$paytypeMonthly[$row['type']] = round(floatval($row['money']), 2);
			}
		}

		saveSetting('tongji_cachetime',time());
		$CACHE->save('tongji',serialize([
			"count1"=>$count1,
			"count2"=>$count2,
			"count3"=>$count3,
			"count4"=>$count4,
			"count5"=>$count5,
			"count15"=>$count15,
			"count16"=>$count16,
			"success_rate"=>$success_rate,
			"usermoney"=>$usermoney,
			"settlemoney"=>$settlemoney,
			"order_today"=>$order_today,
			"todayVsYesterday"=>$todayVsYesterday,
			"settleStats"=>$settleStats,
			"orderStatusData"=>$orderStatusData,
			"orderAmountData"=>$orderAmountData,
			"channelRanking"=>$channelRanking,
			"paytypeWeekly"=>$paytypeWeekly,
			"paytypeMonthly"=>$paytypeMonthly,
			"topMerchants"=>$topMerchants,
			"weeklyTrend"=>$weeklyTrend,
			"monthlyTrend"=>$monthlyTrend,
			"hourlyTrend"=>$hourlyTrend,
			"provinceMapData"=>$provinceMapData,
			"serviceStats"=>$serviceStats,
			"serviceHourlyTrend"=>$serviceHourlyTrend,
			"serviceProvinceData"=>$serviceProvinceData,
			"sessionStatusData"=>$sessionStatusData,
			"serviceRanking"=>$serviceRanking,
			"hotQuestions"=>$hotQuestions,
			"recentSessions"=>$recentSessions,
			"applymentsStats"=>$applymentsStats,
			"payapiStats"=>$payapiStats
		]));
	}

	$result=[
		"code"=>0,
		"paytype"=>$paytype,
		"channel"=>$channel,
		"count1"=>$count1,
		"count2"=>$count2,
		"count3"=>$count3,
		"count4"=>$count4,
		"count5"=>$count5,
		"count15"=>$count15,
		"count16"=>$count16,
		"usermoney"=>round($usermoney,2),
		"settlemoney"=>round($settlemoney,2),
		"success_rate"=>$success_rate,
		"order_today"=>$order_today,
		"order"=>[],
		"todayVsYesterday"=>$todayVsYesterday,
		"settleStats"=>$settleStats,
		"orderStatusData"=>$orderStatusData,
		"orderAmountData"=>$orderAmountData,
		"channelRanking"=>$channelRanking,
		"paytypeWeekly"=>$paytypeWeekly,
		"paytypeMonthly"=>$paytypeMonthly,
		"topMerchants"=>$is_pro?$topMerchants:[],
		"weeklyTrend"=>$weeklyTrend,
		"monthlyTrend"=>$monthlyTrend,
		"hourlyTrend"=>$hourlyTrend,
		"provinceMapData"=>$is_pro?$provinceMapData:[],
		"serviceStats"=>$is_pro?$serviceStats:['total_users'=>0,'today_users'=>0,'active_users'=>0,'total_messages'=>0,'today_messages'=>0,'unread_messages'=>0,'user_messages'=>0,'cs_messages'=>0,'avg_response_time'=>0,'total_sessions'=>0,'today_sessions'=>0],
		"serviceHourlyTrend"=>$is_pro?$serviceHourlyTrend:['hours'=>[],'user_msgs'=>[],'cs_msgs'=>[]],
		"serviceWeeklyTrend"=>$is_pro?$serviceWeeklyTrend:['dates'=>[],'user_msgs'=>[],'cs_msgs'=>[]],
		"serviceMonthlyTrend"=>$is_pro?$serviceMonthlyTrend:['dates'=>[],'user_msgs'=>[],'cs_msgs'=>[]],
		"serviceProvinceData"=>$is_pro?$serviceProvinceData:[],
		"sessionStatusData"=>$is_pro?$sessionStatusData:['active'=>0,'waiting'=>0,'closed'=>0],
		"serviceRanking"=>$is_pro?$serviceRanking:[],
		"hotQuestions"=>$is_pro?$hotQuestions:[],
		"recentSessions"=>$is_pro?$recentSessions:[],
		"applymentsStats"=>$is_pro?$applymentsStats:['channel_count'=>0,'total'=>0,'pending'=>0,'approved'=>0,'rejected'=>0,'today'=>0],
		"payapiStats"=>$payapiStats,
		"is_pro"=>$is_pro,
		"systemInfo"=>[
			"version"=>defined('SYS_VERSION')?SYS_VERSION:'1.0.0',
			"php"=>PHP_VERSION,
			"mysql"=>$DB->getColumn("SELECT VERSION()")
		]
	];
	for($i=1;$i<7;$i++){
		$day = date("Ymd", strtotime("-{$i} day"));
		if($order_tongji = $CACHE->read('order_'.$day)){
			$result["order"][$day] = unserialize($order_tongji);
		}else{
			break;
		}
	}
	exit(json_encode($result));
	break;

case 'check_auth_status':
	$authCacheFile = SYSTEM_ROOT . 'includes/cache/auth_verify.cache';
	$has_cache = file_exists($authCacheFile);
	exit(json_encode(['code' => 0, 'has_cache' => $has_cache]));
	break;

case 'proxy_version_check':
	$domain = isset($_POST['domain']) ? trim($_POST['domain']) : '';
	if(empty($domain)){
		// 使用更可靠的域名获取方式
		if(function_exists('get_current_domain')){
			$domain = get_current_domain();
		}
		if(empty($domain) && isset($_SERVER['HTTP_HOST'])){
			$domain = $_SERVER['HTTP_HOST'];
		}
		if(empty($domain) && isset($_SERVER['SERVER_NAME'])){
			$domain = $_SERVER['SERVER_NAME'];
		}
	}
	$app_uid = isset($_POST['app_uid']) ? intval($_POST['app_uid']) : 3;
	$force_refresh = isset($_REQUEST['force_refresh']) ? intval($_REQUEST['force_refresh']) : 0;

	$versionCacheFile = SYSTEM_ROOT . 'cache/version_info.cache';
	if(!$force_refresh && file_exists($versionCacheFile)){
		$cacheContent = @file_get_contents($versionCacheFile);
		if($cacheContent){
			$cacheData = @json_decode($cacheContent, true);
			if($cacheData && isset($cacheData['expire_time']) && $cacheData['expire_time'] > time()){
				$cacheData['data']['from_cache'] = true;
				exit(json_encode([
					'code' => 0,
					'msg' => 'from cache',
					'data' => $cacheData['data']
				]));
			}
		}
	}

	if($force_refresh && file_exists($versionCacheFile)){
		@unlink($versionCacheFile);
	}

	$apis = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];
	$lastError = '';

	foreach($apis as $apiUrl){
		$url = $apiUrl . '/shop_api.php?act=check_version';

		if(function_exists('curl_init')){
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['app_uid' => $app_uid, 'domain' => $domain]));
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($ch, CURLOPT_TIMEOUT, 15);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 8);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36');
			curl_setopt($ch, CURLOPT_DNS_CACHE_TIMEOUT, 120);
			curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_WHATEVER);
			$response = curl_exec($ch);
			if(curl_errno($ch)){
				$lastError = curl_error($ch);
				$response = false;
			}
			curl_close($ch);

			if($response){
				$query = json_decode($response, true);
				if(is_array($query) && isset($query['code']) && $query['code'] == 0){
					$cacheDir = dirname($versionCacheFile);
					if(!is_dir($cacheDir)){
						@mkdir($cacheDir, 0755, true);
					}
					$cacheData = [
						'expire_time' => time() + 6 * 60 * 60,
						'data' => $query['data']
					];
					file_put_contents($versionCacheFile, json_encode($cacheData));

					exit(json_encode([
						'code' => 0,
						'msg' => '版本检查成功',
						'data' => $query['data']
					]));
				}
			}
		}
	}

	exit(json_encode(['code' => -1, 'msg' => '版本检查失败: ' . $lastError]));
	break;

case 'save_version_info':
	$version_data = isset($_POST['version_data']) ? $_POST['version_data'] : null;
	if(!$version_data){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}

	$version_data = json_decode($version_data, true);
	if(!$version_data || !isset($version_data['is_pro'])){
		exit(json_encode(['code' => -2, 'msg' => '数据格式错误']));
	}

	$versionCacheFile = SYSTEM_ROOT . 'cache/version_info.cache';
	$cacheData = [
		'expire_time' => time() + 6 * 60 * 60,
		'data' => $version_data
	];

	$cacheDir = dirname($versionCacheFile);
	if(!is_dir($cacheDir)){
		@mkdir($cacheDir, 0755, true);
	}

	file_put_contents($versionCacheFile, json_encode($cacheData));

	exit(json_encode(['code' => 0, 'msg' => '保存成功', 'data' => $version_data]));
	break;

case 'get_version_info':
	$versionCacheFile = SYSTEM_ROOT . 'cache/version_info.cache';
	$version_info = ['version_type' => 'free', 'is_pro' => false, 'expire_time' => 0, 'expire_date' => '', 'packages' => []];

	if(file_exists($versionCacheFile)){
		$cacheContent = @file_get_contents($versionCacheFile);
		if($cacheContent){
			$cacheData = @json_decode($cacheContent, true);
			if($cacheData && isset($cacheData['data'])){
				if(!isset($cacheData['expire_time']) || $cacheData['expire_time'] > time()){
					$version_info = $cacheData['data'];
				} else {
					@unlink($versionCacheFile);
				}
			}
		}
	}

	exit(json_encode(['code' => 0, 'data' => $version_info]));
	break;

case 'save_auth_cache':
	$auth_data = isset($_POST['auth_data']) ? trim($_POST['auth_data']) : null;
	if(!$auth_data){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}

	$authCacheFile = SYSTEM_ROOT . 'includes/cache/auth_verify.cache';
	$cacheDir = dirname($authCacheFile);
	if(!is_dir($cacheDir)){
		@mkdir($cacheDir, 0755, true);
	}

	file_put_contents($authCacheFile, $auth_data);

	exit(json_encode(['code' => 0, 'msg' => '授权缓存保存成功']));
	break;

case 'proxy_auth_check':
	$authcode = defined('authcode') ? authcode : '';
	// 使用更可靠的域名获取方式
	$domain = function_exists('get_current_domain') ? get_current_domain() : '';
	if(empty($domain) && isset($_SERVER['HTTP_HOST'])){
		$domain = $_SERVER['HTTP_HOST'];
	}
	if(empty($domain) && isset($_SERVER['SERVER_NAME'])){
		$domain = $_SERVER['SERVER_NAME'];
	}
	$app_uid = '3';

	if(empty($authcode)){
		exit(json_encode(['code' => -1, 'msg' => '授权码未配置']));
	}

	$apis = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];
	$lastError = '';

	foreach($apis as $apiUrl){
		$url = $apiUrl . '/check.php?url=' . urlencode($domain) . '&authcode=' . urlencode($authcode) . '&app_uid=' . $app_uid;

		$response = null;
		if(function_exists('curl_init')){
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($ch, CURLOPT_TIMEOUT, 10);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36');
			$response = curl_exec($ch);
			if(curl_errno($ch)){
				$lastError = curl_error($ch);
				$response = false;
			}
			curl_close($ch);
		}

		if($response){
			$query = json_decode($response, true);
			if(is_array($query) && isset($query['data'])){
				$authCacheFile = SYSTEM_ROOT . 'includes/cache/auth_verify.cache';
				$cacheDir = dirname($authCacheFile);
				if(!is_dir($cacheDir)){
					@mkdir($cacheDir, 0755, true);
				}
				file_put_contents($authCacheFile, $query['data']);

				exit(json_encode([
					'code' => 0,
					'msg' => '授权验证成功',
					'api' => $apiUrl,
					'data' => $query['data']
				]));
			}
		}
	}

	exit(json_encode(['code' => -1, 'msg' => '授权验证失败: ' . $lastError]));
	break;

case 'auto_fetch_authcode':
	// 自动获取授权码并写入authcode.php文件
	$domain = function_exists('get_current_domain') ? get_current_domain() : '';
	if(empty($domain) && isset($_SERVER['HTTP_HOST'])){
		$domain = $_SERVER['HTTP_HOST'];
	}
	if(empty($domain) && isset($_SERVER['SERVER_NAME'])){
		$domain = $_SERVER['SERVER_NAME'];
	}
	$app_uid = '3';

	$apis = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];
	$lastError = '';
	$authcodeFile = SYSTEM_ROOT . 'includes/authcode.php';

	foreach($apis as $apiUrl){
		// 尝试从授权服务器获取授权码
		$url = $apiUrl . '/check.php?url=' . urlencode($domain) . '&authcode=&app_uid=' . $app_uid . '&auto_fetch=1';

		$response = null;
		if(function_exists('curl_init')){
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($ch, CURLOPT_TIMEOUT, 15);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36');
			$response = curl_exec($ch);
			if(curl_errno($ch)){
				$lastError = curl_error($ch);
				$response = false;
			}
			curl_close($ch);
		}

		if($response){
			$query = json_decode($response, true);
			if(is_array($query)){
				// 方式1：直接返回JSON格式（auto_fetch模式）
				if(isset($query['code']) && $query['code'] == '1' && isset($query['authcode']) && !empty($query['authcode'])){
					$newAuthcode = $query['authcode'];

					// 写入authcode.php文件
					$content = "<?php\n\$authcode='" . addslashes($newAuthcode) . "';\n?>";
					if(file_put_contents($authcodeFile, $content)){
						exit(json_encode([
							'code' => 0,
							'msg' => '授权码获取成功！',
							'authcode' => $newAuthcode,
							'api' => $apiUrl
						]));
					}else{
						exit(json_encode(['code' => -1, 'msg' => '写入授权码文件失败，请检查文件权限']));
					}
				}

				// 方式2：加密格式 {"data": base64_encode(authcode(...))}
				if(isset($query['data'])){
					$decoded = \lib\Authorization::decryptData($query['data']);
					if($decoded){
						$data = json_decode($decoded, true);
						if(is_array($data) && isset($data['code']) && $data['code'] == '1' && isset($data['authcode']) && !empty($data['authcode'])){
							$newAuthcode = $data['authcode'];
							$content = "<?php\n\$authcode='" . addslashes($newAuthcode) . "';\n?>";
							if(file_put_contents($authcodeFile, $content)){
								exit(json_encode([
									'code' => 0,
									'msg' => '授权码获取成功！',
									'authcode' => $newAuthcode,
									'api' => $apiUrl
								]));
							}
						}
					}
				}

				// 如果返回错误信息
				if(isset($query['msg'])){
					$lastError = $query['msg'];
				}
			}
		}
	}

	exit(json_encode(['code' => -1, 'msg' => '无授权记录或获取失败: ' . ($lastError ?: '请确认该域名已在授权站注册')]));
	break;

case 'proxy_get_user_info':
	$uid = isset($_POST['uid']) ? trim($_POST['uid']) : '';
	$token = isset($_POST['token']) ? trim($_POST['token']) : '';
	$app_uid = isset($_POST['app_uid']) ? intval($_POST['app_uid']) : 3;

	if(empty($uid) || empty($token)){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}

	$apis = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];

	foreach($apis as $apiUrl){
		$url = $apiUrl . '/shop_api.php?act=get_user_info&uid=' . urlencode($uid) . '&token=' . urlencode($token) . '&app_uid=' . $app_uid;

		if(function_exists('curl_init')){
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($ch, CURLOPT_TIMEOUT, 10);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36');
			$response = curl_exec($ch);
			if(curl_errno($ch)){
				$response = false;
			}
			curl_close($ch);

			if($response){
				$query = json_decode($response, true);
				if(is_array($query)){
					exit(json_encode($query));
				}
			}
		}
	}

	exit(json_encode(['code' => -1, 'msg' => '获取用户信息失败']));
	break;

case 'proxy_login':
	$user = isset($_POST['user']) ? trim($_POST['user']) : '';
	$pass = isset($_POST['pass']) ? trim($_POST['pass']) : '';
	$app_uid = isset($_POST['app_uid']) ? intval($_POST['app_uid']) : 3;

	if(empty($user) || empty($pass)){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}

	$apis = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];

	foreach($apis as $apiUrl){
		$url = $apiUrl . '/shop_api.php?act=login';

		if(function_exists('curl_init')){
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['user' => $user, 'pass' => $pass, 'app_uid' => $app_uid]));
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($ch, CURLOPT_TIMEOUT, 10);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36');
			$response = curl_exec($ch);
			if(curl_errno($ch)){
				$response = false;
			}
			curl_close($ch);

			if($response){
				$query = json_decode($response, true);
				if(is_array($query)){
					exit(json_encode($query));
				}
			}
		}
	}

	exit(json_encode(['code' => -1, 'msg' => '登录失败']));
	break;

case 'proxy_buy_pro':
	$uid = isset($_POST['uid']) ? trim($_POST['uid']) : '';
	$token = isset($_POST['token']) ? trim($_POST['token']) : '';
	$app_uid = isset($_POST['app_uid']) ? intval($_POST['app_uid']) : 3;
	$domain = isset($_POST['domain']) ? trim($_POST['domain']) : '';
	$package_id = isset($_POST['package_id']) ? intval($_POST['package_id']) : 0;
	$contact = isset($_POST['contact']) ? trim($_POST['contact']) : '';

	if(empty($uid) || empty($token) || empty($domain) || empty($package_id)){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}

	$apis = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];

	foreach($apis as $apiUrl){
		$url = $apiUrl . '/shop_api.php?act=buy_pro';

		if(function_exists('curl_init')){
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
				'uid' => $uid,
				'token' => $token,
				'app_uid' => $app_uid,
				'domain' => $domain,
				'package_id' => $package_id,
				'contact' => $contact
			]));
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($ch, CURLOPT_TIMEOUT, 15);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36');
			$response = curl_exec($ch);
			if(curl_errno($ch)){
				$response = false;
			}
			curl_close($ch);

			if($response){
				$query = json_decode($response, true);
				if(is_array($query)){
					exit(json_encode($query));
				}
			}
		}
	}

	exit(json_encode(['code' => -1, 'msg' => '购买失败']));
	break;

case 'sync_version_info':
	$versionCacheFile = SYSTEM_ROOT . 'cache/version_info.cache';
	// 使用更可靠的域名获取方式
	$domain = function_exists('get_current_domain') ? get_current_domain() : '';
	if(empty($domain) && isset($_SERVER['HTTP_HOST'])){
		$domain = $_SERVER['HTTP_HOST'];
	}
	if(empty($domain) && isset($_SERVER['SERVER_NAME'])){
		$domain = $_SERVER['SERVER_NAME'];
	}
	$app_uid = 3;

	$apis = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];

	foreach($apis as $apiUrl){
		$url = $apiUrl . '/shop_api.php?act=check_version&app_uid=' . $app_uid . '&domain=' . urlencode($domain);

		if(function_exists('curl_init')){
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($ch, CURLOPT_TIMEOUT, 10);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36');
			$response = curl_exec($ch);
			if(curl_errno($ch)){
				$response = false;
			}
			curl_close($ch);

			if($response){
				$query = json_decode($response, true);
				if(is_array($query) && $query['code'] == 0){
					$cacheData = [
						'expire_time' => time() + 21600,
						'data' => $query['data']
					];
					@file_put_contents($versionCacheFile, json_encode($cacheData));
					exit(json_encode($query));
				}
			}
		}
	}

	exit(json_encode(['code' => -1, 'msg' => '同步失败']));
	break;

case 'set':
	if(isset($_POST['localurl'])){
		if(!empty($_POST['localurl']) && (substr($_POST['localurl'],0,4)!='http' || substr($_POST['localurl'],-1)!='/'))exit('{"code":-1,"msg":"回调专用网址格式错误"}');
	}
	if(isset($_POST['apiurl'])){
		if(!empty($_POST['apiurl']) && (substr($_POST['apiurl'],0,4)!='http' || substr($_POST['apiurl'],-1)!='/'))exit('{"code":-1,"msg":"用户对接网址格式错误"}');
	}
	if(isset($_POST['login_apiurl'])){
		if(!empty($_POST['login_apiurl']) && (substr($_POST['login_apiurl'],0,4)!='http' || substr($_POST['login_apiurl'],-1)!='/'))exit('{"code":-1,"msg":"聚合登录API接口地址格式错误"}');
	}
	foreach($_POST as $k=>$v){
		saveSetting($k, $v);
	}
	$ad=$CACHE->clear();
	if($ad)exit('{"code":0,"msg":"succ"}');
	else exit('{"code":-1,"msg":"修改设置失败['.$DB->error().']"}');
break;
case 'set_login_template':
	$login_template = isset($_POST['login_template']) ? trim($_POST['login_template']) : '';
	if(empty($login_template) || !preg_match('/^[a-zA-Z0-9_]+$/', $login_template)){
		exit('{"code":-1,"msg":"模板名称格式错误"}');
	}
	$template_dir = ROOT . 'template/login/' . $login_template;
	if(!is_dir($template_dir)){
		exit('{"code":-1,"msg":"登录模板不存在"}');
	}
	saveSetting('login_template', $login_template);
	$CACHE->clear();
	exit('{"code":0,"msg":"succ"}');
break;
case 'toggle_plugin':
	$name = isset($_POST['name']) ? trim($_POST['name']) : '';
	$status = isset($_POST['status']) ? intval($_POST['status']) : 1;
	if(empty($name) || !preg_match('/^[a-zA-Z0-9_]+$/', $name)){
		exit('{"code":-1,"msg":"插件名称格式错误"}');
	}
	$plugin = $DB->getRow("SELECT * FROM pre_plugin WHERE name=:name", [':name'=>$name]);
	if(!$plugin){
		exit('{"code":-1,"msg":"插件不存在"}');
	}
	$DB->update('plugin', ['status'=>$status], ['name'=>$name]);
	$CACHE->clear();
	exit('{"code":0,"msg":"succ"}');
break;
case 'setGonggao':
	$id=intval($_GET['id']);
	$status=intval($_GET['status']);
	$sql = "UPDATE pre_anounce SET status='$status' WHERE id='$id'";
	if($DB->exec($sql))exit('{"code":0,"msg":"修改状态成功！"}');
	else exit('{"code":-1,"msg":"修改状态失败['.$DB->error().']"}');
break;
case 'delGonggao':
	$id=intval($_GET['id']);
	$sql = "DELETE FROM pre_anounce WHERE id='$id'";
	if($DB->exec($sql))exit('{"code":0,"msg":"删除公告成功！"}');
	else exit('{"code":-1,"msg":"删除公告失败['.$DB->error().']"}');
break;
case 'iptype':
	$result = [
	['name'=>'0_X_FORWARDED_FOR', 'ip'=>real_ip(0), 'city'=>get_ip_city(real_ip(0))],
	['name'=>'1_X_REAL_IP', 'ip'=>real_ip(1), 'city'=>get_ip_city(real_ip(1))],
	['name'=>'2_REMOTE_ADDR', 'ip'=>real_ip(2), 'city'=>get_ip_city(real_ip(2))]
	];
	exit(json_encode($result));
break;

case 'setArticle':
	$id=intval($_GET['id']);
	$active=intval($_GET['active']);
	$DB->exec("update pre_article set active='$active' where id='{$id}'");
	exit('{"code":0,"msg":"succ"}');
break;
case 'article_upload':
	$file_name = $_FILES['imgFile']['name'];
	$tmp_name = $_FILES['imgFile']['tmp_name'];
	$temp_arr = explode(".", $file_name);
	$file_ext = array_pop($temp_arr);
	$file_ext = strtolower(trim($file_ext));
	$allowedExts = array('gif', 'jpg', 'jpeg', 'png', 'bmp', 'webp');
	if (in_array($file_ext, $allowedExts) === false) {
		exit('{"error":1,"message":"上传文件扩展名是不允许的扩展名。"}');
	}
	if ($_FILES['imgFile']['size'] > 2 * 1024 * 1024) {
		exit('{"error":1,"message":"文件大小不能超过2MB。"}');
	}
	$finfo = finfo_open(FILEINFO_MIME_TYPE);
	$mimeType = finfo_file($finfo, $tmp_name);
	finfo_close($finfo);
	$allowedMimes = array(
		'gif' => 'image/gif',
		'jpg' => 'image/jpeg',
		'jpeg' => 'image/jpeg',
		'png' => 'image/png',
		'bmp' => 'image/bmp',
		'webp' => 'image/webp'
	);
	if (!isset($allowedMimes[$file_ext]) || $mimeType !== $allowedMimes[$file_ext]) {
		exit('{"error":1,"message":"文件MIME类型验证失败。"}');
	}
	$imageInfo = @getimagesize($tmp_name);
	if ($imageInfo === false) {
		exit('{"error":1,"message":"无效的图片文件。"}');
	}
	$uploadDir = ROOT . 'assets/img/article/';
	if (!is_dir($uploadDir)) {
		mkdir($uploadDir, 0755, true);
	}
	$filename = bin2hex(random_bytes(16)) . '.' . $file_ext;
	$fileurl = '/assets/img/article/' . $filename;
	$filepath = $uploadDir . $filename;
	if(move_uploaded_file($tmp_name, $filepath)){
		chmod($filepath, 0644);
		exit('{"error":0,"url":"'.$fileurl.'"}');
	}else{
		exit('{"error":1,"message":"上传失败，请确保有本地写入权限"}');
	}
break;

case 'testproxy':
	$conf['proxy_server'] = trim($_POST['proxy_server']);
	$conf['proxy_port'] = $_POST['proxy_port'];
	$conf['proxy_user'] = trim($_POST['proxy_user']);
	$conf['proxy_pwd'] = trim($_POST['proxy_pwd']);
	$conf['proxy_type'] = $_POST['proxy_type'];
	try{
		check_proxy('https://dl.amh.sh/ip.htm');
	}catch(Exception $e){
		try{
			check_proxy('https://myip.ipip.net/');
		}catch(Exception $e){
			exit('{"code":-1,"msg":"'.$e->getMessage().'"}');
		}
	}
	exit('{"code":0}');
break;
case 'switch_lang':
	$lang = isset($_POST['lang']) ? trim($_POST['lang']) : '';
	$supportedLangs = ['zh_cn', 'zh_tw', 'en', 'ru', 'vi', 'id', 'fr', 'es'];
	if(!in_array($lang, $supportedLangs)) {
		exit(json_encode(['code' => -1, 'msg' => 'Invalid language']));
	}
	$_SESSION['user_lang'] = $lang;
	$secure = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
	setcookie('user_lang', $lang, time() + 86400 * 365, '/', '', $secure, true);
	exit(json_encode(['code' => 0, 'msg' => 'Success', 'lang' => $lang]));
break;

case 'get_notifications':
	$notifications = [];

	$upgradeReminders = $DB->getAll("SELECT id, content, addtime FROM pre_message WHERE type='upgrade_reminder' AND addtime>='".date("Y-m-d")." 00:00:00.' ORDER BY addtime DESC LIMIT 10");
	foreach($upgradeReminders as $row){
		$notifications[] = [
			'id' => 'upgrade_'.$row['id'],
			'type' => 'warning',
			'icon' => 'ri-vip-crown-line',
			'title' => '商户升级提醒',
			'desc' => strip_tags($row['content']),
			'time' => $row['addtime'],
			'action_url' => './index.php',
			'action_text' => '查看详情'
		];
	}

	$pendingSettles = $DB->getAll("SELECT s.id, s.uid, s.money, s.addtime, u.username FROM pre_settle s LEFT JOIN pre_user u ON s.uid=u.uid WHERE s.status=0 ORDER BY s.addtime DESC LIMIT 5");
	foreach($pendingSettles as $row){
		$notifications[] = [
			'id' => 'settle_'.$row['id'],
			'type' => 'warning',
			'icon' => 'ri-money-dollar-circle-line',
			'title' => '提现申请',
			'desc' => ($row['username'] ?: '用户'.$row['uid']).' 申请提现 ¥'.round(floatval($row['money']), 2),
			'time' => $row['addtime'],
			'action_url' => './slist.php',
			'action_text' => '去处理'
		];
	}

	$frozenOrders = $DB->getColumn("SELECT count(*) from pre_order WHERE status=3 AND addtime>='".date("Y-m-d")." 00:00:00'");
	if($frozenOrders > 0){
		$notifications[] = [
			'id' => 'frozen_orders',
			'type' => 'danger',
			'icon' => 'ri-forbid-line',
			'title' => '冻结订单',
			'desc' => '今日有 '.$frozenOrders.' 笔订单被冻结',
			'time' => date('Y-m-d H:i:s'),
			'action_url' => './order.php?status=3',
			'action_text' => '查看详情'
		];
	}

	$notifyFail = $DB->getColumn("SELECT count(*) from pre_order WHERE status=1 AND notify<0 AND addtime>='".date("Y-m-d")." 00:00:00'");
	if($notifyFail > 0){
		$notifications[] = [
			'id' => 'notify_fail',
			'type' => 'info',
			'icon' => 'ri-notification-off-line',
			'title' => '回调失败',
			'desc' => '今日有 '.$notifyFail.' 笔订单回调失败',
			'time' => date('Y-m-d H:i:s'),
			'action_url' => './order.php?notify=-1',
			'action_text' => '查看详情'
		];
	}

	$newUsers = $DB->getColumn("SELECT count(*) from pre_user WHERE addtime>='".date("Y-m-d")." 00:00:00'");
	if($newUsers > 0){
		$notifications[] = [
			'id' => 'new_users',
			'type' => 'success',
			'icon' => 'ri-user-add-line',
			'title' => '新用户注册',
			'desc' => '今日新增 '.$newUsers.' 位商户',
			'time' => date('Y-m-d H:i:s'),
			'action_url' => './ulist.php',
			'action_text' => '查看用户'
		];
	}

	$pendingOrders = $DB->getColumn("SELECT count(*) from pre_order WHERE status=0 AND addtime>='".date("Y-m-d")." 00:00:00'");
	if($pendingOrders > 10){
		$notifications[] = [
			'id' => 'pending_orders',
			'type' => 'warning',
			'icon' => 'ri-time-line',
			'title' => '待处理订单',
			'desc' => '今日有 '.$pendingOrders.' 笔订单待处理',
			'time' => date('Y-m-d H:i:s'),
			'action_url' => './order.php?status=0',
			'action_text' => '去处理'
		];
	}

	exit(json_encode(['code' => 0, 'list' => $notifications]));
break;

case 'mark_notifications_read':
	exit(json_encode(['code' => 0]));
break;

case 'delete_notification':
	$id = isset($_GET['id']) ? trim($_GET['id']) : '';
	exit(json_encode(['code' => 0]));
break;

case 'get_auth_balance':
	$apis = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];
	$app_uid = 3;
	$balance = 0;
	// 使用更可靠的域名获取方式
	$domain = function_exists('get_current_domain') ? get_current_domain() : '';
	if(empty($domain) && isset($_SERVER['HTTP_HOST'])){
		$domain = $_SERVER['HTTP_HOST'];
	}
	if(empty($domain) && isset($_SERVER['SERVER_NAME'])){
		$domain = $_SERVER['SERVER_NAME'];
	}

	foreach($apis as $auth_api){
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $auth_api . '/shop_api.php?act=get_balance');
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['app_uid' => $app_uid, 'domain' => $domain]));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT, 10);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		$response = curl_exec($ch);
		if(curl_errno($ch)){
			$response = false;
		}
		curl_close($ch);

		if($response){
			$data = json_decode($response, true);
			if($data && isset($data['code']) && $data['code'] == 0 && isset($data['balance'])){
				$balance = $data['balance'];
				break;
			}
		}
	}

	exit(json_encode(['code' => 0, 'balance' => $balance]));
break;

case 'proxy_shop_api':
	$act = isset($_GET['api_act']) ? trim($_GET['api_act']) : '';
	if(empty($act)){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}
	
	$params = $_POST;
	$result = proxyShopApiRequest($act, $params, $_SERVER['REQUEST_METHOD'] === 'POST' ? 'POST' : 'GET');
	exit(json_encode($result));
break;

case 'shop_plugin_list':
	$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
	$result = proxyShopApiRequest('plugin_list', ['page' => $page]);
	exit(json_encode($result));
break;

case 'shop_template_list':
	$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
	$result = proxyShopApiRequest('template_list', ['page' => $page]);
	exit(json_encode($result));
break;

case 'shop_check_login':
	$token = isset($_POST['token']) ? trim($_POST['token']) : '';
	$uid = isset($_POST['uid']) ? trim($_POST['uid']) : '';
	if(empty($token) || empty($uid)){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}
	$result = proxyShopApiRequest('check_login', ['token' => $token, 'uid' => $uid], 'POST');
	exit(json_encode($result));
break;

case 'shop_login':
	$user = isset($_POST['user']) ? trim($_POST['user']) : '';
	$pass = isset($_POST['pass']) ? trim($_POST['pass']) : '';
	if(empty($user) || empty($pass)){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}
	$result = proxyShopApiRequest('login', ['user' => $user, 'pass' => $pass], 'POST');
	exit(json_encode($result));
break;

case 'shop_logout':
	$token = isset($_POST['token']) ? trim($_POST['token']) : '';
	$uid = isset($_POST['uid']) ? trim($_POST['uid']) : '';
	$result = proxyShopApiRequest('logout', ['token' => $token, 'uid' => $uid], 'POST');
	exit(json_encode($result));
break;

case 'shop_buy':
	$uid = isset($_POST['uid']) ? trim($_POST['uid']) : '';
	$token = isset($_POST['token']) ? trim($_POST['token']) : '';
	$type = isset($_POST['type']) ? trim($_POST['type']) : '';
	$item_id = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;
	if(empty($uid) || empty($token) || empty($type) || empty($item_id)){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}
	$result = proxyShopApiRequest('buy', ['uid' => $uid, 'token' => $token, 'type' => $type, 'item_id' => $item_id], 'POST');
	exit(json_encode($result));
break;

case 'shop_my_items':
	$uid = isset($_POST['uid']) ? trim($_POST['uid']) : '';
	$token = isset($_POST['token']) ? trim($_POST['token']) : '';
	if(empty($uid) || empty($token)){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}
	$result = proxyShopApiRequest('my_items', ['uid' => $uid, 'token' => $token], 'POST');
	exit(json_encode($result));
break;

case 'shop_item_detail':
	$type = isset($_GET['type']) ? trim($_GET['type']) : '';
	$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
	if(empty($type) || empty($id)){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}
	$result = proxyShopApiRequest('item_detail', ['type' => $type, 'id' => $id]);
	exit(json_encode($result));
break;

case 'shop_check_bought':
	$uid = isset($_POST['uid']) ? trim($_POST['uid']) : '';
	$token = isset($_POST['token']) ? trim($_POST['token']) : '';
	$type = isset($_POST['type']) ? trim($_POST['type']) : '';
	$item_id = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;
	if(empty($uid) || empty($token) || empty($type) || empty($item_id)){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}
	$result = proxyShopApiRequest('check_bought', ['uid' => $uid, 'token' => $token, 'type' => $type, 'item_id' => $item_id], 'POST');
	exit(json_encode($result));
break;

case 'shop_delete_item':
	$uid = isset($_POST['uid']) ? trim($_POST['uid']) : '';
	$token = isset($_POST['token']) ? trim($_POST['token']) : '';
	$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
	$type = isset($_POST['type']) ? trim($_POST['type']) : '';
	if(empty($uid) || empty($token) || empty($id)){
		exit(json_encode(['code' => -1, 'msg' => '参数错误']));
	}
	$result = proxyShopApiRequest('delete_item', ['uid' => $uid, 'token' => $token, 'id' => $id, 'type' => $type], 'POST');
	exit(json_encode($result));
break;

case 'get_report':
	$month = isset($_GET['month']) ? trim($_GET['month']) : date('Y-m');
	$year = substr($month, 0, 4);
	$mon = substr($month, 5, 2);

	// 缓存机制：报表数据缓存5分钟
	$reportCacheKey = 'report_' . $month;
	$reportCacheTime = 300; // 5分钟缓存
	$reportCache = $CACHE->read($reportCacheKey);
	$reportCacheData = $reportCache ? @unserialize($reportCache) : null;
	
	// 如果有缓存且未过期，直接返回缓存数据
	if($reportCacheData && isset($reportCacheData['expire_time']) && $reportCacheData['expire_time'] > time() && !isset($_GET['refresh'])){
		exit(json_encode([
			'code' => 0,
			'data' => $reportCacheData['data'],
			'cached' => true
		]));
	}

	$monthStart = $year . '-' . $mon . '-01 00:00:00';
	$lastDay = date('t', strtotime($month . '-01'));
	$monthEnd = $year . '-' . $mon . '-' . $lastDay . ' 23:59:59';

	$prevMonth = date('Y-m', strtotime($month . '-01 -1 month'));
	$prevMonthStart = substr($prevMonth, 0, 4) . '-' . substr($prevMonth, 5, 2) . '-01 00:00:00';
	$prevLastDay = date('t', strtotime($prevMonth . '-01'));
	$prevMonthEnd = substr($prevMonth, 0, 4) . '-' . substr($prevMonth, 5, 2) . '-' . $prevLastDay . ' 23:59:59';

	$monthMoney = round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) FROM pre_order WHERE status=1 AND addtime>='$monthStart' AND addtime<='$monthEnd'")), 2);
	$monthOrders = intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE status=1 AND addtime>='$monthStart' AND addtime<='$monthEnd'"));
	$monthProfit = round(floatval($DB->getColumn("SELECT IFNULL(SUM(profitmoney),0) FROM pre_order WHERE status=1 AND addtime>='$monthStart' AND addtime<='$monthEnd'")), 2);
	$monthIncome = round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) FROM pre_order WHERE status=1 AND addtime>='$monthStart' AND addtime<='$monthEnd'")) * ($conf['profit_rate'] / 100), 2);
	$monthCost = $monthMoney - $monthIncome;
	$monthSettle = round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_settle WHERE status=1 AND endtime>='$monthStart' AND endtime<='$monthEnd'")), 2);

	$prevMonthMoney = round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) FROM pre_order WHERE status=1 AND addtime>='$prevMonthStart' AND addtime<='$prevMonthEnd'")), 2);
	$prevMonthOrders = intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE status=1 AND addtime>='$prevMonthStart' AND addtime<='$prevMonthEnd'"));
	$prevMonthSettle = round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_settle WHERE status=1 AND endtime>='$prevMonthStart' AND endtime<='$prevMonthEnd'")), 2);

	$totalMerchants = intval($DB->getColumn("SELECT count(*) FROM pre_user WHERE enable=1"));
	$todayNewMerchants = intval($DB->getColumn("SELECT count(*) FROM pre_user WHERE addtime>=CURDATE()"));
	$monthNewMerchants = intval($DB->getColumn("SELECT count(*) FROM pre_user WHERE addtime>='$monthStart'"));

	$pendingSettleCount = intval($DB->getColumn("SELECT count(*) FROM pre_settle WHERE status=0"));
	$pendingUserCount = intval($DB->getColumn("SELECT count(*) FROM pre_user WHERE enable=0"));
	$complaintCount = 0;

	$allMoney = round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) FROM pre_order WHERE status=1")), 2);
	$allOrders = intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE status=1"));
	$allProfit = round(floatval($DB->getColumn("SELECT IFNULL(SUM(profitmoney),0) FROM pre_order WHERE status=1")), 2);

	$tradeSuccessMoney = $monthMoney;
	$tradeSuccessCount = $monthOrders;
	$tradeProfit = $monthProfit;
	$settleSuccessMoney = $monthSettle;
	$settleSuccessCount = intval($DB->getColumn("SELECT count(*) FROM pre_settle WHERE status=1 AND endtime>='$monthStart' AND endtime<='$monthEnd'"));
	$settleProfit = round($settleSuccessMoney * ($conf['profit_rate'] / 100), 2);
	$refundMoney = round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) FROM pre_order WHERE status IN(4,5) AND addtime>='$monthStart' AND addtime<='$monthEnd'")), 2);
	$refundCount = intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE status IN(4,5) AND addtime>='$monthStart' AND addtime<='$monthEnd'"));

	$reportData = [
		'month' => [
			'money' => $monthMoney,
			'orders' => $monthOrders,
			'profit' => $monthProfit,
			'income' => $monthIncome,
			'cost' => $monthCost,
			'settle' => $monthSettle,
			'rate_money' => $prevMonthMoney > 0 ? (($monthMoney - $prevMonthMoney) / $prevMonthMoney * 100) : 0,
			'rate_orders' => $prevMonthOrders > 0 ? (($monthOrders - $prevMonthOrders) / $prevMonthOrders * 100) : 0,
			'rate_settle' => $prevMonthSettle > 0 ? (($monthSettle - $prevMonthSettle) / $prevMonthSettle * 100) : 0
		],
		'merchant' => [
			'total' => $totalMerchants,
			'today_new' => $todayNewMerchants,
			'month_new' => $monthNewMerchants
		],
		'pending' => [
			'settle' => $pendingSettleCount,
			'user' => $pendingUserCount,
			'complaint' => $complaintCount
		],
		'total' => [
			'money' => $allMoney,
			'orders' => $allOrders,
			'profit' => $allProfit
		],
		'detail' => [
			'trade_success_money' => $tradeSuccessMoney,
			'trade_success_count' => $tradeSuccessCount,
			'trade_profit' => $tradeProfit,
			'trade_income' => $monthIncome,
			'trade_cost' => $monthCost,
			'settle_success_money' => $settleSuccessMoney,
			'settle_success_count' => $settleSuccessCount,
			'settle_profit' => $settleProfit,
			'refund_money' => $refundMoney,
			'refund_count' => $refundCount
		]
	];

	// 保存缓存
	$cacheDataToSave = [
		'data' => $reportData,
		'expire_time' => time() + $reportCacheTime
	];
	$CACHE->save($reportCacheKey, serialize($cacheDataToSave), $reportCacheTime);

	exit(json_encode([
		'code' => 0,
		'data' => $reportData
	]));
break;

case 'export_report':
	$month = isset($_GET['month']) ? trim($_GET['month']) : date('Y-m');
	$year = substr($month, 0, 4);
	$mon = substr($month, 5, 2);

	$monthStart = $year . '-' . $mon . '-01 00:00:00';
	$lastDay = date('t', strtotime($month . '-01'));
	$monthEnd = $year . '-' . $mon . '-' . $lastDay . ' 23:59:59';

	$monthMoney = round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) FROM pre_order WHERE status=1 AND addtime>='$monthStart' AND addtime<='$monthEnd'")), 2);
	$monthOrders = intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE status=1 AND addtime>='$monthStart' AND addtime<='$monthEnd'"));
	$monthProfit = round(floatval($DB->getColumn("SELECT IFNULL(SUM(profitmoney),0) FROM pre_order WHERE status=1 AND addtime>='$monthStart' AND addtime<='$monthEnd'")), 2);
	$monthSettle = round(floatval($DB->getColumn("SELECT IFNULL(SUM(money),0) FROM pre_settle WHERE status=1 AND endtime>='$monthStart' AND endtime<='$monthEnd'")), 2);
	$totalMerchants = intval($DB->getColumn("SELECT count(*) FROM pre_user WHERE enable=1"));
	$monthNewMerchants = intval($DB->getColumn("SELECT count(*) FROM pre_user WHERE addtime>='$monthStart'"));
	$pendingSettle = intval($DB->getColumn("SELECT count(*) FROM pre_settle WHERE status=0"));
	$allMoney = round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) FROM pre_order WHERE status=1")), 2);
	$allOrders = intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE status=1"));
	$allProfit = round(floatval($DB->getColumn("SELECT IFNULL(SUM(profitmoney),0) FROM pre_order WHERE status=1")), 2);
	$refundMoney = round(floatval($DB->getColumn("SELECT IFNULL(SUM(realmoney),0) FROM pre_order WHERE status IN(4,5) AND addtime>='$monthStart' AND addtime<='$monthEnd'")), 2);
	$refundCount = intval($DB->getColumn("SELECT count(*) FROM pre_order WHERE status IN(4,5) AND addtime>='$monthStart' AND addtime<='$monthEnd'"));

	header('Content-Type: application/vnd.ms-excel; charset=utf-8');
	header('Content-Disposition: attachment; filename="report_' . str_replace('-', '', $month) . '.xls"');
	echo '<html><head><meta charset="utf-8"></head><body>';
	echo '<table border="1" style="border-collapse:collapse;font-family:Arial,sans-serif;">';
	echo '<tr><th colspan="3" style="background:#409EFF;color:#fff;padding:12px;font-size:16px;">经营报表 - ' . $month . '</th></tr>';
	echo '<tr style="background:#f5f7fa;"><th style="padding:8px;">指标</th><th style="padding:8px;">数值</th><th style="padding:8px;">单位</th></tr>';
	echo '<tr><td style="padding:8px;">本月交易额</td><td style="padding:8px;text-align:right;">' . number_format($monthMoney, 2) . '</td><td style="padding:8px;">元</td></tr>';
	echo '<tr><td style="padding:8px;">本月订单数</td><td style="padding:8px;text-align:right;">' . $monthOrders . '</td><td style="padding:8px;">笔</td></tr>';
	echo '<tr><td style="padding:8px;">本月平台净利</td><td style="padding:8px;text-align:right;">' . number_format($monthProfit, 2) . '</td><td style="padding:8px;">元</td></tr>';
	echo '<tr><td style="padding:8px;">本月提现金额</td><td style="padding:8px;text-align:right;">' . number_format($monthSettle, 2) . '</td><td style="padding:8px;">元</td></tr>';
	echo '<tr style="background:#f5f7fa;"><td style="padding:8px;"><strong>商户概况</strong></td><td></td><td></td></tr>';
	echo '<tr><td style="padding:8px;">商户总数</td><td style="padding:8px;text-align:right;">' . $totalMerchants . '</td><td style="padding:8px;">个</td></tr>';
	echo '<tr><td style="padding:8px;">本月新增商户</td><td style="padding:8px;text-align:right;">' . $monthNewMerchants . '</td><td style="padding:8px;">个</td></tr>';
	echo '<tr><td style="padding:8px;">待审核提现</td><td style="padding:8px;text-align:right;">' . $pendingSettle . '</td><td style="padding:8px;">笔</td></tr>';
	echo '<tr style="background:#f5f7fa;"><td style="padding:8px;"><strong>累计数据</strong></td><td></td><td></td></tr>';
	echo '<tr><td style="padding:8px;">累计交易额</td><td style="padding:8px;text-align:right;">' . number_format($allMoney, 2) . '</td><td style="padding:8px;">元</td></tr>';
	echo '<tr><td style="padding:8px;">累计订单数</td><td style="padding:8px;text-align:right;">' . $allOrders . '</td><td style="padding:8px;">笔</td></tr>';
	echo '<tr><td style="padding:8px;">累计平台净利</td><td style="padding:8px;text-align:right;">' . number_format($allProfit, 2) . '</td><td style="padding:8px;">元</td></tr>';
	echo '<tr style="background:#f5f7fa;"><td style="padding:8px;"><strong>其他数据</strong></td><td></td><td></td></tr>';
	echo '<tr><td style="padding:8px;">退款金额</td><td style="padding:8px;text-align:right;">' . number_format($refundMoney, 2) . '</td><td style="padding:8px;">元</td></tr>';
	echo '<tr><td style="padding:8px;">退款笔数</td><td style="padding:8px;text-align:right;">' . $refundCount . '</td><td style="padding:8px;">笔</td></tr>';
	echo '<tr><td colspan="3" style="padding:8px;text-align:center;color:#999;font-size:12px;">导出时间：' . date('Y-m-d H:i:s') . '</td></tr>';
	echo '</table></body></html>';
	break;

case 'switchLanguage':
	$lang = isset($_POST['lang']) ? trim($_POST['lang']) : '';
	$supportedLangs = ['zh_cn', 'zh_tw', 'en', 'ru', 'vi', 'id', 'fr', 'es'];

	if(!in_array($lang, $supportedLangs)){
		exit(json_encode(['code' => -1, 'msg' => '不支持的语言'], JSON_UNESCAPED_UNICODE));
	}

	$result = $LANG->setLanguage($lang);
	if($result){
		exit(json_encode(['code' => 0, 'msg' => '语言切换成功', 'lang' => $lang, 'lang_name' => $LANG->getLangName()], JSON_UNESCAPED_UNICODE));
	}else{
		exit(json_encode(['code' => -2, 'msg' => '语言切换失败'], JSON_UNESCAPED_UNICODE));
	}
	break;

case 'getLanguageData':
	$langData = $LANG->getAll();
	$supportedLangs = $LANG->getSupportedLangs();
	$currentLang = $LANG->getCurrentLang();

	exit(json_encode([
		'code' => 0,
		'data' => $langData,
		'supported_langs' => $supportedLangs,
		'current_lang' => $currentLang
	], JSON_UNESCAPED_UNICODE));
	break;

case 'set_admin_pwd':
	$user = isset($_POST['user']) ? trim($_POST['user']) : '';
	$oldpwd = isset($_POST['oldpwd']) ? trim($_POST['oldpwd']) : '';
	$pwd = isset($_POST['pwd']) ? trim($_POST['pwd']) : '';
	$pwd2 = isset($_POST['pwd2']) ? trim($_POST['pwd2']) : '';

	if(empty($oldpwd) || empty($pwd) || empty($pwd2)){
		exit(json_encode(['code' => -1, 'msg' => '请填写完整信息'], JSON_UNESCAPED_UNICODE));
	}
	if(md5($oldpwd) !== $conf['admin_pwd']){
		exit(json_encode(['code' => -1, 'msg' => '原密码错误'], JSON_UNESCAPED_UNICODE));
	}
	if($pwd !== $pwd2){
		exit(json_encode(['code' => -1, 'msg' => '两次输入的新密码不一致'], JSON_UNESCAPED_UNICODE));
	}
	if(strlen($pwd) < 6){
		exit(json_encode(['code' => -1, 'msg' => '新密码长度不能少于6位'], JSON_UNESCAPED_UNICODE));
	}
	if(!empty($user)){
		saveSetting('admin_user', $user);
	}
	saveSetting('admin_pwd', md5($pwd));
	$CACHE->clear();
	exit(json_encode(['code' => 0, 'msg' => '修改成功'], JSON_UNESCAPED_UNICODE));
	break;

case 'set_pay_pwd':
	$paypwd = isset($_POST['paypwd']) ? trim($_POST['paypwd']) : '';
	$paypwd2 = isset($_POST['paypwd2']) ? trim($_POST['paypwd2']) : '';

	if($paypwd !== $paypwd2){
		exit(json_encode(['code' => -1, 'msg' => '两次输入的支付密码不一致'], JSON_UNESCAPED_UNICODE));
	}
	if(!empty($paypwd) && strlen($paypwd) < 6){
		exit(json_encode(['code' => -1, 'msg' => '支付密码长度不能少于6位'], JSON_UNESCAPED_UNICODE));
	}
	saveSetting('admin_paypwd', $paypwd);
	$CACHE->clear();
	exit(json_encode(['code' => 0, 'msg' => '修改成功'], JSON_UNESCAPED_UNICODE));
	break;

case 'get_cron_stats':
	$table_check = $DB->query("SHOW TABLES LIKE '".DBQZ."_cron_task'");
	if(!$table_check || $table_check->rowCount() == 0){
		exit(json_encode(['code' => -1, 'msg' => '监控功能未安装'], JSON_UNESCAPED_UNICODE));
	}
	$today = date('Y-m-d');
	exit(json_encode(['code' => 0, 'data' => [
		'total_tasks' => intval($DB->getColumn("SELECT COUNT(*) FROM pre_cron_task WHERE status=1")),
		'today_success' => intval($DB->getColumn("SELECT COUNT(*) FROM pre_cron_log WHERE status=1 AND DATE(start_time)=?", [$today])),
		'today_failed' => intval($DB->getColumn("SELECT COUNT(*) FROM pre_cron_log WHERE status=2 AND DATE(start_time)=?", [$today])),
		'today_total' => intval($DB->getColumn("SELECT COUNT(*) FROM pre_cron_log WHERE DATE(start_time)=?", [$today]))
	]], JSON_UNESCAPED_UNICODE));
	break;

case 'get_cron_tasks':
	$table_check = $DB->query("SHOW TABLES LIKE '".DBQZ."_cron_task'");
	if(!$table_check || $table_check->rowCount() == 0){
		exit(json_encode(['code' => -1, 'msg' => '监控功能未安装'], JSON_UNESCAPED_UNICODE));
	}
	$tasks = $DB->getAll("SELECT * FROM pre_cron_task ORDER BY id ASC");
	$data = [];
	foreach($tasks as $task){
		$schedule = $task['schedule_type'] == 0 ? '每日 '.($task['schedule_time'] ?: '00:00') : '间隔 '.($task['schedule_interval'] ?: 60).'秒';
		$data[] = [
			'id' => $task['id'],
			'name' => $task['name'],
			'type' => $task['type'],
			'schedule' => $schedule,
			'last_time' => $task['last_time'] ?: '-',
			'last_status' => ['未执行', '成功', '失败'][$task['last_status']],
			'last_status_raw' => $task['last_status'],
			'fail_count' => $task['fail_count'],
			'status' => ['禁用', '启用'][$task['status']],
			'status_raw' => $task['status']
		];
	}
	exit(json_encode(['code' => 0, 'data' => $data], JSON_UNESCAPED_UNICODE));
	break;

case 'get_cron_logs':
	$table_check = $DB->query("SHOW TABLES LIKE '".DBQZ."_cron_task'");
	if(!$table_check || $table_check->rowCount() == 0){
		exit(json_encode(['code' => -1, 'msg' => '监控功能未安装'], JSON_UNESCAPED_UNICODE));
	}
	$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
	$pagesize = 15;
	$offset = ($page - 1) * $pagesize;
	$logs = $DB->getAll("SELECT * FROM pre_cron_log ORDER BY id DESC LIMIT $offset, $pagesize");
	$data = [];
	foreach($logs as $log){
		$data[] = [
			'task_type' => $log['task_type'],
			'start_time' => $log['start_time'],
			'duration' => $log['duration'] ? $log['duration'].'ms' : '-',
			'status' => ['执行中', '成功', '失败'][$log['status']],
			'status_raw' => $log['status'],
			'result' => mb_substr($log['result'] ?: '-', 0, 60)
		];
	}
	exit(json_encode(['code' => 0, 'data' => $data], JSON_UNESCAPED_UNICODE));
	break;

case 'execute_cron_task':
	$table_check = $DB->query("SHOW TABLES LIKE '".DBQZ."_cron_task'");
	if(!$table_check || $table_check->rowCount() == 0){
		exit(json_encode(['code' => -1, 'msg' => '监控功能未安装'], JSON_UNESCAPED_UNICODE));
	}
	$id = intval($_POST['id']);
	$task = $DB->getRow("SELECT * FROM pre_cron_task WHERE id=:id", [':id'=>$id]);
	if(!$task){
		exit(json_encode(['code' => -1, 'msg' => '任务不存在'], JSON_UNESCAPED_UNICODE));
	}
	$cronkey = isset($conf['cronkey']) ? $conf['cronkey'] : '';
	$taskUrl = isset($task['url']) ? $task['url'] : 'cron.php?do=' . $task['type'];
	$url = $siteurl . $taskUrl . '&key=' . $cronkey;
	$ch = curl_init($url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_TIMEOUT, 300);
	$response = curl_exec($ch);
	$error = curl_error($ch);
	curl_close($ch);
	if($error){
		exit(json_encode(['code' => -1, 'msg' => '执行失败: '.$error], JSON_UNESCAPED_UNICODE));
	}
	exit(json_encode(['code' => 0, 'msg' => '执行成功'], JSON_UNESCAPED_UNICODE));
	break;

case 'toggle_cron_task':
	$table_check = $DB->query("SHOW TABLES LIKE '".DBQZ."_cron_task'");
	if(!$table_check || $table_check->rowCount() == 0){
		exit(json_encode(['code' => -1, 'msg' => '监控功能未安装'], JSON_UNESCAPED_UNICODE));
	}
	$id = intval($_POST['id']);
	$task = $DB->getRow("SELECT status FROM pre_cron_task WHERE id=:id", [':id'=>$id]);
	if(!$task){
		exit(json_encode(['code' => -1, 'msg' => '任务不存在'], JSON_UNESCAPED_UNICODE));
	}
	$newStatus = $task['status'] ? 0 : 1;
	$DB->update('cron_task', ['status'=>$newStatus, 'updated_at'=>'NOW()'], ['id'=>$id]);
	exit(json_encode(['code' => 0], JSON_UNESCAPED_UNICODE));
	break;

case 'run_cron_monitor':
	$table_check = $DB->query("SHOW TABLES LIKE '".DBQZ."_cron_task'");
	if(!$table_check || $table_check->rowCount() == 0){
		exit(json_encode(['code' => -1, 'msg' => '监控功能未安装'], JSON_UNESCAPED_UNICODE));
	}
	$cronkey = isset($conf['cronkey']) ? $conf['cronkey'] : '';
	$url = $siteurl . 'cron.php?do=monitor&key=' . $cronkey;
	$ch = curl_init($url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_TIMEOUT, 300);
	$response = curl_exec($ch);
	$error = curl_error($ch);
	curl_close($ch);
	if($error){
		exit(json_encode(['code' => -1, 'msg' => '执行失败: '.$error], JSON_UNESCAPED_UNICODE));
	}
	exit(json_encode(['code' => 0, 'msg' => '监控执行完成'], JSON_UNESCAPED_UNICODE));
	break;

case 'save_cron_settings':
	foreach($_POST as $k => $v){
		saveSetting($k, $v);
	}
	$CACHE->clear();
	exit(json_encode(['code' => 0, 'msg' => '设置保存成功'], JSON_UNESCAPED_UNICODE));
	break;

case 'get_remote_notice':
	$apis = ['https://auth.ge-bai.cn', 'https://auth.nvvs.cn'];
	$result = null;
	$lastError = '';
	
	foreach($apis as $api){
		$url = $api . '/ajax.php?act=notice';
		
		if(function_exists('curl_init')){
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_TIMEOUT, 10);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36');
			
			$response = curl_exec($ch);
			
			if(curl_errno($ch)){
				$lastError = curl_error($ch);
				$response = false;
			}
			curl_close($ch);
			
			if($response){
				$data = json_decode($response, true);
				if($data && isset($data['code']) && $data['code'] == 1){
					$result = $data;
					break;
				} else {
					$lastError = 'Invalid response: ' . substr($response, 0, 200);
				}
			}
		} else {
			$response = @file_get_contents($url);
			if($response){
				$data = json_decode($response, true);
				if($data && isset($data['code']) && $data['code'] == 1){
					$result = $data;
					break;
				} else {
					$lastError = 'Invalid response from file_get_contents';
				}
			} else {
				$lastError = 'file_get_contents failed';
			}
		}
	}
	
	if($result){
		exit(json_encode($result));
	} else {
		exit(json_encode(['code' => -1, 'msg' => '获取失败: ' . $lastError]));
	}
break;

// ==================== 手续费规则管理 ====================

case 'fee_rule_list':
	$rules = \lib\FeeManager::getRules();
	$types = $DB->getAll("SELECT id,name,showname FROM pre_type ORDER BY id ASC");
	$typeMap = [];
	foreach($types as $t){ $typeMap[$t['id']] = $t['showname']; }
	foreach($rules as &$r){
		$r['type_name'] = $r['pay_type']==0 ? '全部' : ($typeMap[$r['pay_type']] ?? $r['pay_type']);
		$r['mode_name'] = ['官方代收','自有接口','全部'][$r['pay_mode']] ?? '全部';
		$r['fee_type_name'] = $r['fee_type']==0 ? '百分比' : '固定金额';
		$r['rule_text'] = \lib\FeeManager::getRuleText($r);
		$r['status_name'] = $r['status']==1 ? '启用' : '禁用';
	}
	exit(json_encode(['code'=>0, 'data'=>$rules]));
break;

case 'fee_rule_add':
	$data = $_POST;
	unset($data['act']);
	$res = \lib\FeeManager::addRule($data);
	exit(json_encode(['code'=>$res?0:-1, 'msg'=>$res?'添加成功':'添加失败']));
break;

case 'fee_rule_update':
	$id = intval($_POST['id']);
	$data = $_POST;
	unset($data['act'], $data['id']);
	$res = \lib\FeeManager::updateRule($id, $data);
	exit(json_encode(['code'=>$res?0:-1, 'msg'=>$res?'保存成功':'保存失败']));
break;

case 'fee_rule_delete':
	$id = intval($_POST['id']);
	$res = \lib\FeeManager::deleteRule($id);
	exit(json_encode(['code'=>$res?0:-1, 'msg'=>$res?'删除成功':'删除失败']));
break;

case 'fee_rule_status':
	$id = intval($_POST['id']);
	$status = intval($_POST['status']);
	$res = \lib\FeeManager::setRuleStatus($id, $status);
	exit(json_encode(['code'=>$res?0:-1, 'msg'=>$res?'操作成功':'操作失败']));
break;

// ==================== 接口调用日志 ====================

case 'payapi_log_list':
	$page = max(1, intval($_POST['page'] ?? 1));
	$limit = intval($_POST['limit'] ?? 20);
	$filters = [
		'uid' => $_POST['uid'] ?? '',
		'pay_mode' => $_POST['pay_mode'] ?? '',
		'status' => $_POST['status'] ?? '',
		'trade_no' => $_POST['trade_no'] ?? '',
		'startdate' => $_POST['startdate'] ?? '',
		'enddate' => $_POST['enddate'] ?? '',
	];
	$list = \lib\PayApiLogger::getList($page, $limit, $filters);
	$count = \lib\PayApiLogger::getCount($filters);
	foreach($list as &$row){
		$row['pay_mode_name'] = $row['pay_mode']==1 ? '自有接口' : '官方代收';
		$row['status_name'] = ['待处理','成功','失败'][$row['status']] ?? '未知';
		$row['callback_status_name'] = ['未回调','成功','失败'][$row['callback_status']] ?? '未知';
	}
	exit(json_encode(['code'=>0, 'data'=>$list, 'count'=>$count, 'page'=>$page, 'limit'=>$limit]));
break;

case 'payapi_log_stats':
	$startdate = $_POST['startdate'] ?? '';
	$enddate = $_POST['enddate'] ?? '';
	$stats = \lib\PayApiLogger::getStats($startdate, $enddate);
	exit(json_encode(['code'=>0, 'data'=>$stats]));
break;

// ==================== 自有接口配置保存 ====================

case 'payapi_config_save':
	// 确保表和配置项已创建
	\lib\UserPayApi::ensureTables();
	// 允许保存的配置项白名单
	$allowedKeys = [
		'payapi_official_open',
		'payapi_user_open',
		'payapi_fee_deduct_balance',
		'payapi_balance_insufficient_block',
		'payapi_default_mode',
		'payapi_fee_show',
	];
	$saved = false;
	foreach($allowedKeys as $k){
		$v = isset($_POST[$k]) ? $_POST[$k] : '0';
		// checkbox 值处理
		if(in_array($k, ['payapi_official_open','payapi_user_open','payapi_fee_deduct_balance','payapi_balance_insufficient_block','payapi_fee_show'])){
			$v = ($v === '1' || $v === 1) ? '1' : '0';
		}
		// default_mode 只允许 0 或 1
		if($k === 'payapi_default_mode'){
			$v = intval($v) === 1 ? '1' : '0';
		}
		saveSetting($k, $v);
		$saved = true;
	}
	if($saved){
		$CACHE->clear();
		// 强制重建缓存，确保下次读取能拿到最新配置
		$CACHE->pre_fetch();
		exit('{"code":0,"msg":"保存成功"}');
	}
	exit('{"code":-1,"msg":"保存失败"}');
break;

case 'get_system_load':
	if(!function_exists('_se_safe')){ function _se_safe($c){ return function_exists('shell_exec') ? @shell_exec($c) : null; } }
	$osFamily = PHP_OS_FAMILY;

	// CPU真实使用率
	$cpuPercent = 0; $cpuCores = 1;
	if($osFamily === 'Linux'){
		$c = @file_get_contents('/proc/cpuinfo'); $cpuCores = $c ? max(1, substr_count($c, 'processor')) : 1;
		$stat = @file_get_contents('/proc/stat');
		if($stat && preg_match('/^cpu\s+(\d+)\s+(\d+)\s+(\d+)\s+(\d+)/m', $stat, $m)){
			$total = intval($m[1]) + intval($m[2]) + intval($m[3]) + intval($m[4]);
			$cpuPercent = $total > 0 ? round(100 - (intval($m[4]) / $total * 100), 1) : 0;
		}
	}elseif($osFamily === 'Windows'){
		$cpuCores = intval(getenv('NUMBER_OF_PROCESSORS')) ?: 1;
		$la = function_exists('sys_getloadavg') ? sys_getloadavg() : [0,0,0];
		$cpuPercent = $la[0] > 0 ? round(min(100, $la[0]/$cpuCores*100), 1) : 0;
	}elseif($osFamily === 'Darwin'){
		$cpuCores = intval(_se_safe('sysctl -n hw.ncpu 2>/dev/null')) ?: 1;
		$la = function_exists('sys_getloadavg') ? sys_getloadavg() : [0,0,0];
		$cpuPercent = $la[0] > 0 ? round(min(100, $la[0]/$cpuCores*100), 1) : 0;
	}
	$cpuPercent = max(0, min(100, $cpuPercent));

	// 内存
	$memPercent = 0;
	if($osFamily === 'Linux'){
		$mi = @file_get_contents('/proc/meminfo');
		if($mi){
			preg_match('/MemTotal:\s+(\d+)/', $mi, $m); $mt = intval($m[1] ?? 0) * 1024;
			if(preg_match('/MemAvailable:\s+(\d+)/', $mi, $m)){
				$mf = intval($m[1]) * 1024;
			}else{
				preg_match('/MemFree:\s+(\d+)/', $mi, $m); $free = intval($m[1] ?? 0);
				preg_match('/Cached:\s+(\d+)/', $mi, $m); $cached = intval($m[1] ?? 0);
				preg_match('/Buffers:\s+(\d+)/', $mi, $m); $buf = intval($m[1] ?? 0);
				preg_match('/SReclaimable:\s+(\d+)/', $mi, $m); $srec = intval($m[1] ?? 0);
				$mf = ($free + $cached + $buf + $srec) * 1024;
			}
			if($mt > 0) $memPercent = round(($mt - $mf) / $mt * 100, 1);
		}
	}elseif($osFamily === 'Windows'){
		$wmi = _se_safe('wmic OS get TotalVisibleMemorySize,FreePhysicalMemory /VALUE 2>nul');
		if($wmi){ preg_match('/TotalVisibleMemorySize=(\d+)/', $wmi, $m); $mt = intval($m[1] ?? 0) * 1024;
			preg_match('/FreePhysicalMemory=(\d+)/', $wmi, $m); $mf = intval($m[1] ?? 0) * 1024;
			if($mt > 0) $memPercent = round(($mt - $mf) / $mt * 100, 1); }
	}elseif($osFamily === 'Darwin'){
		$mt = intval(_se_safe('sysctl -n hw.memsize 2>/dev/null')) ?: 0;
		$vs = _se_safe('vm_stat 2>/dev/null');
		if($vs && $mt > 0){ preg_match('/Pages free:\s+(\d+)/', $vs, $m); $fp = intval($m[1] ?? 0); $ps = intval(_se_safe('sysctl -n hw.pagesize 2>/dev/null')) ?: 4096;
			$memPercent = $mt > 0 ? round(($mt - $fp * $ps) / $mt * 100, 1) : 0; }
	}

	// 磁盘
	$dt = @disk_total_space(ROOT) ?: 0;
	$df = @disk_free_space(ROOT) ?: 0;
	$diskPercent = $dt > 0 ? round(($dt - $df) / $dt * 100, 1) : 0;

	$la = function_exists('sys_getloadavg') ? sys_getloadavg() : [0,0,0];
	exit(json_encode([
		'code' => 0,
		'cpu_percent' => $cpuPercent,
		'mem_percent' => round($memPercent, 1),
		'disk_percent' => $diskPercent,
		'load_avg' => $la
	]));
break;

default:
	exit('{"code":-4,"msg":"No Act"}');
break;
}
