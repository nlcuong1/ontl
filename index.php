<?php
	session_start();
	date_default_timezone_set('Asia/Ho_Chi_Minh');

	include_once("config.php");
	include_once("core/core.php");
	include_once("core/fckeditor.php");
	include_once('core/classes/module.class.php');
	include_once('core/classes/db.class.php');

	error_reporting(E_ERROR);
	// ini_set('error_reporting', 30711);
	// ini_set("display_errors",1);
	global $db;

	// Load config from databse
	if(1){
		$sql = "SELECT Name, Value FROM tbl_sys_config";
		$row = $db->getAll($sql);
		foreach ($row as $k=>$v){
			$_SESSION[$v['Name']] = $v['Value'];
		}
		define("PAGE_WELCOME", $_SESSION['welcome']);
		define("PAGE_TITLE", $_SESSION['page_title']);
		define("PAGE_KEYWORD", $_SESSION['page_keyword']);
		define("PAGE_DESCRIPTION", $_SESSION['page_description']);
	}
	if(isset($_GET['district'])){
		$_SESSION['district'] = $_GET['district'];
	}



	// Language proccess...
	if(!isset($_SESSION['lang_id'])){
		$sql = "SELECT * FROM tbl_sys_lang WHERE name = 'Vietnamse'";
		$row = $db->getRow($sql);
		$_SESSION['lang_id'] = $row['id'];
		$_SESSION['lang_file'] = $row['config_file'];
		$_SESSION['flag'] = $row['flag'];
	}
	else{
		if(isset($_GET['LangID']))
			$sql = "SELECT * FROM tbl_sys_lang WHERE id = '".mysql_real_escape_string($_GET['LangID'])."'";
		else
			$sql = "SELECT * FROM tbl_sys_lang WHERE id =' ".$_SESSION['lang_id']."'";
		$row = $db->getRow($sql);
		$lang_code = str_replace(".conf","",$row['config_file']);
		if($row == '')
			return;
		$_SESSION['lang_id'] = $row['id'];
		$_SESSION['lang_file'] = $row['config_file'];
		$_SESSION['lang_code'] = $lang_code;
		$_SESSION['flag'] = $row['flag'];
	}

	// ---------------------------------------------------------------- //
	// ----- PHẦN CODE CŨ ĐÃ ĐƯỢC THAY THẾ BẰNG 1 DÒNG DUY NHẤT ------ //
	// ---------------------------------------------------------------- //
	loadModule($_GET['mod'] ? $_GET['mod'] : 'admin', $_GET['task']);

?>