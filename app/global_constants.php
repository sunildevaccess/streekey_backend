<?php
/* Global constants for site */
define('FFMPEG_CONVERT_COMMAND', '');


define("ADMIN_FOLDER", "admin/");
define('DS', DIRECTORY_SEPARATOR);
define('ROOT', base_path());
define('APP_PATH', app_path());

define("IMAGE_CONVERT_COMMAND", "");

define('WEBSITE_URL', url('/') . '/public/');

define('WEBSITE_JS_URL', WEBSITE_URL . 'js/');
define('WEBSITE_CSS_URL', WEBSITE_URL . 'css/');

define('WEBSITE_FRONT_JS_URL', WEBSITE_URL . 'front/js/');
define('WEBSITE_FRONT_CSS_URL', WEBSITE_URL . 'front/css');
define('WEBSITE_FRONT_IMG_URL', WEBSITE_URL . 'front/images/');
define('WEBSITE_MARKETING_PAGE_IMG_URL', WEBSITE_URL . 'marketing_page/');

define('WEBSITE_IMG_URL', WEBSITE_URL . 'images/');
define('WEBSITE_UPLOADS_ROOT_PATH', ROOT . DS . 'public' . DS);
define('WEBSITE_UPLOADS_URL', WEBSITE_URL);

define('WEBSITE_FRONT_UPLOADS_URL', WEBSITE_UPLOADS_URL . 'slider_images/');

define('WEBSITE_ADMIN_URL', WEBSITE_URL . ADMIN_FOLDER);
define('WEBSITE_ADMIN_IMG_URL', WEBSITE_ADMIN_URL . 'img/');
define('WEBSITE_ADMIN_JS_URL', WEBSITE_ADMIN_URL . 'js/');
define('WEBSITE_ADMIN_FONT_URL', WEBSITE_ADMIN_URL . 'fonts/');
define('WEBSITE_ADMIN_CSS_URL', WEBSITE_ADMIN_URL . 'css/');

define('SETTING_FILE_PATH', APP_PATH . DS . 'settings.php');

define('CK_EDITOR_URL', WEBSITE_UPLOADS_URL . 'ck_editor_images/');
define('CK_EDITOR_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'ck_editor_images' . DS);



define('USER_IMAGE_URL', WEBSITE_UPLOADS_URL . 'user_images/');
define('USER_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'user_images' . DS);


define('TRADE_LICENCE_URL', WEBSITE_UPLOADS_URL . 'trade_license/');
define('TRADE_LICENCE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'trade_license' . DS);



define('IMAGE_ISSUE_LICENCE_URL', WEBSITE_UPLOADS_URL . 'image_issue/');
define('IMAGE_ISSUE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'image_issue' . DS);


define('VEHICLE_IMAGE_URL', WEBSITE_UPLOADS_URL . 'vehicle_images/');
define('VEHICLE_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH . 'vehicle_images' . DS);


define('CATEGORY_IMAGE_URL', WEBSITE_UPLOADS_URL . 'category_images/');
define('CATEGORY_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'category_images' . DS);

define('STORE_IMAGE_URL', WEBSITE_UPLOADS_URL . 'stores_images/');
define('STORE_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH . 'stores_images' . DS);


define('PRODUCT_IMAGE_URL', WEBSITE_UPLOADS_URL . 'product_images/');
define('PRODUCT_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'product_images' . DS);

define('COUPON_IMAGE_URL', WEBSITE_UPLOADS_URL . 'coupon_images/');
define('COUPON_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'coupon_images' . DS);

define('SLIDER_IMAGE_URL', WEBSITE_UPLOADS_URL . 'slider_images/');
define('SLIDER_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'slider_images' . DS);

define('RESIZE_IMAGE_URL', WEBSITE_UPLOADS_URL . 'resize_image/');
define('RESIZE_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'resize_image' . DS);

define('AVATAR_IMAGE_URL', WEBSITE_UPLOADS_URL . 'avatar_images/');
define('AVATAR_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'avatar_images' . DS);

define('STREEKS_IMAGE_URL', WEBSITE_UPLOADS_URL . 'streeks_images/');
define('STREEKS_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'streeks_images' . DS);


define('CMS_IMAGE_URL', WEBSITE_UPLOADS_URL . 'cms_images/');
define('CMS_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'cms_images' . DS);

define('TEAM_MEMBERS_IMAGE_URL', WEBSITE_UPLOADS_URL . 'team_members_images/');
define('TEAM_MEMBERS_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'team_members_images' . DS);

define('BANNER_IMAGE_URL', WEBSITE_UPLOADS_URL . 'banner_images/');
define('BANNER_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'banner_images' . DS);

//////////////// extension 
define('IMAGE_EXTENSION', 'jpeg,jpg,png,gif,bmp');
define('DOCUMENT_EXTENSION', 'doc,docx,pdf,jpeg,jpg,png,gif,bmp');




$config    =    array();

define('ALLOWED_TAGS_XSS', '<a><strong><b><p><br><i><font><img><h1><h2><h3><h4><h5><h6><span><div><em><table><ul><li><section><thead><tbody><tr><td><figure><article>');

define('ADMIN_ID', 1);
define('SUPER_ADMIN_ROLE_ID', 1);
define('CUSTOMER_ROLE_ID', 2);
define('DRIVER_ROLE_ID', 3);
define('VENDOR_ROLE_ID', 4);
define('SUB_ADMIN_ROLE_ID', 5);



define('SITE_FORM_EMAIL', 'ravi@gmail.com');


Config::set('default_language.folder_code', 'eng');
Config::set('default_language.language_code', '1');
Config::set('default_language.name', 'English');

Config::set("Site.currency", "&#2547;");
Config::set("Site.currencyCode", "INR");

Config::set('per_page', array('10' => trans("Default"), '15' => '15', '20' => '20', '30' => '30', '50' => '50', '100' => '100'));

define('streek_status',array('1'=>'Waiting','2' => 'Publish', '3' => 'Active', '4' => 'Ended','5'=>'Cancelled','6'=>'Payment Done','7'=>'No Results'));
define('Game_status',array('0'=>'Waiting','1'=>'Released','2' => 'Started', '3' => 'Released answer'));
define('streek_participant',array('1'=>'Join','2' => 'Lost', '3' => 'Won','4' => 'Amount Refunded'));


define('STREEK_ACTIVE_STATUS',3);
define('STREEK_PUBLISH_STATUS',2);
define('STREEK_COMPELETE_STATUS',6); 



define('GAME_OPTION_IMAGE_URL', WEBSITE_UPLOADS_URL . 'game_option_images/');
define('GAME_OPTION_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'game_option_images' . DS);


define('ACTIVE',1);
define('INACTIVE',0);
define('PENDING',2);

define('STREEK_CANCEL_STATUS', 5);