<?php defined('BASEPATH') OR exit('No direct script access allowed');

//cms
$route['default_controller']	 = 'Home';
$route['customer-details']		 = 'CustomerDetails';
$route['checkout-details']		 = 'CheckoutDetails';
$route['payment-initiate']		 = 'PaymentInitiate';
$route['payment-success']		 = 'PaymentSuccess';
$route['payment-failed']		 = 'PaymentFailed';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
