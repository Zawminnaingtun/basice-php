<?php 
date_default_timezone_set("Asia/Yangon");
// echo date("Y-m-d");
// echo date("Y-m-d H:i:s");

// $today = new DateTime();
// $today -> modify("+5 day");
// $today -> modify("-2 month");
// echo $today -> format("Y-m-d H:i:s");

$start = new DateTime("2022-01-01");
$end = new DateTime("2022-12-31");
$diff = $end -> diff($start);
echo $diff -> days;