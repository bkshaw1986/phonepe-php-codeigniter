<?php defined('BASEPATH') OR exit('No direct script access allowed');

class PaymentInitiate extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->library('phonepe'); // Load our custom library
    }
	public function index() {
		  $orderId    = "ORDER_" . time(); // unique order
        $amount     = 100;  // 1000 = ₹10.00
        $redirectUrl= base_url('payment-success');
        $message    = "Test Order Payment";

        // Build request
        $payRequest = $this->phonepe->createPayRequest($orderId, $amount, $redirectUrl, $message);

        // Initiate payment
        $result = $this->phonepe->initiatePayment($payRequest);

        if($result['success']) {
            redirect($result['redirectUrl']); // CI3 helper instead of raw header()
        } else {
            echo $result['error'];
        }

		//$this->load->view('PaymentInitiate');
	}
}
?>