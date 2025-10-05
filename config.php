<?php
function is_mobile()
{
    if(isset($_SERVER["HTTP_X_WAP_PROFILE"]))
        return true;
   if(preg_match('/wap.|.wap/i',$_SERVER["HTTP_ACCEPT"]))
        return true;

    if(isset($_SERVER["HTTP_USER_AGENT"]))
    {
        $user_agents = array(
            'midp', 'java', 'opera mini', 'opera mobi', 'mobi', 'nokia',
            'midp', 'midp', 'j2me', 'avantg', 'docomo', 'novarra', 'palmos',
            'palmsource', '240x320', 'opwv', 'chtml', 'pda', 'windows ce',
            'mmp\/', 'blackberry', 'mib\/', 'symbian', 'wireless', 'nokia',
            'hand', 'mobi', 'phone', 'cdm', 'up.b', 'audio', 'SIE-', 'SEC-',
            'samsung', 'HTC', 'mot-', 'mitsu', 'sagem', 'sony', 'alcatel',
            'lg', 'erics', 'vx', 'NEC', 'philips', 'mmm', 'xx', 'panasonic',
            'sharp', 'wap', 'sch', 'rover', 'pocket', 'benq', 'java', 'pt',
            'pg', 'vox', 'amoi', 'bird', 'compal', 'kg', 'voda', 'sany',
            'kdd', 'dbt', 'sendo', 'sgh', 'jb', 'dddi', 'iphone', 'ipad',
            'android', 'Android'
        );
        $user_agents = implode('|', $user_agents );
        if (preg_match("/$user_agents/i", $_SERVER["HTTP_USER_AGENT"]))
            return true;
    }
    return false;
}

//Define multi language

define("MULTI_LANGUAGE",false);
define("_IS_MOBILE_",is_mobile());

// Define site info
define("SITE_URL", "http://".$_SERVER['SERVER_NAME'].":80/");
define("SITE_DIR", "./");
define("CATEGORIES", 'categories');
define("ARTICLE", 'articles');
// Define database info
define("DB_NAME", "ontl");
define("DB_USER", "root");
define("DB_PASSWORD", "");
?>
