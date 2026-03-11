<?php

header('Content-Type: image/png');
readfile('short_logo.png');

$logfile = fopen("log.txt", "a") or die("Can not find the file");
$date = date("Y-m-d H:i:s", time());
$ip = $_SERVER['REMOTE_ADDR'];
$entry = 'Opened at ' . $date . ' from ' . $ip . PHP_EOL;
fwrite($logfile, $entry);
fclose($logfile);
?>