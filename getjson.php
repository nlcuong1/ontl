<?php
	error_reporting(E_ALL);
	ini_set('error_reporting', 30711);
	ini_set("display_errors",0);
	$data = file_get_contents('ward.json');
	$obj = json_decode($data);
	var_dump(json_decode($data));
?>