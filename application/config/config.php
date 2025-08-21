<?php defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Kolkata');
$config['base_url'] = 'http://localhost/phonepe-php-codeigniter/';
$config['index_page'] = '';
$config['uri_protocol']	= 'REQUEST_URI';
$config['url_suffix'] = '';
$config['language']	= 'english';
$config['charset'] = 'UTF-8';
$config['enable_hooks'] = TRUE;
$config['subclass_prefix'] = 'MY_';
//$config['composer_autoload'] = FALSE;
$config['composer_autoload'] = 'vendor/autoload.php';
$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-';
$config['enable_query_strings'] = FALSE;
$config['controller_trigger'] = 'c';
$config['function_trigger'] = 'm';
$config['directory_trigger'] = 'd';
$config['allow_get_array'] = TRUE;
$config['log_threshold'] = 0;
$config['log_path'] = '';
$config['log_file_extension'] = '';
$config['log_file_permissions'] = 0644;
$config['log_date_format'] = 'Y-m-d H:i:s';
$config['error_views_path'] = '';
$config['cache_path'] = '';
$config['cache_query_string'] = FALSE;
$config['encryption_key'] = '';
$config['sess_driver'] = 'files';
$config['sess_cookie_name'] = 'ci_session';
$config['sess_expiration'] = 7200;
$config['sess_save_path'] = sys_get_temp_dir();
$config['sess_match_ip'] = FALSE;
$config['sess_time_to_update'] = 300;
$config['sess_regenerate_destroy'] = FALSE;
$config['cookie_prefix']	= '';
$config['cookie_domain']	= '';
$config['cookie_path']		= '/';
$config['cookie_secure']	= FALSE;
$config['cookie_httponly'] 	= FALSE;
$config['standardize_newlines'] = FALSE;
$config['global_xss_filtering'] = FALSE;
$config['csrf_protection'] = FALSE;
$config['csrf_token_name'] = 'csrf_test_name';
$config['csrf_cookie_name'] = 'csrf_cookie_name';
$config['csrf_expire'] = 7200;
$config['csrf_regenerate'] = TRUE;
$config['csrf_exclude_uris'] = array();
$config['compress_output'] = FALSE;
$config['time_reference'] = 'local';
$config['rewrite_short_tags'] = FALSE;
$config['proxy_ips'] = '';

//phonepe 
$config['phonepe_merchant_id']	= 'M238CXPQG442Y';
if(ENVIRONMENT=='production'){ 
	$config['phonepe_env']				= 'production';
	$config['phonepe_client_id']		= 'SU2508142330127202840056';
	$config['phonepe_secret']			= '894bd2c5-f3dd-4dd9-acc5-ed1601b97796';	
	$config['phonepe_base_url']		= 'https://api.phonepe.com/apis/pg/';
} else {
	$config['phonepe_env']				= 'sandbox';
	$config['phonepe_client_id']		= 'TEST-M238CXPQG442Y_25081';
	$config['phonepe_secret']			= 'MDYyYjRmMWItY2ZhMS00OTNlLTgxOWItMzczZTZjYmI2OGRh';
	$config['phonepe_base_url']		= 'https://api-preprod.phonepe.com/apis/pg-sandbox/';
}
?>