<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhonePe\payments\v2\standardCheckout\StandardCheckoutClient;
use PhonePe\payments\v2\models\request\builders\StandardCheckoutPayRequestBuilder;
use PhonePe\Env;
use PhonePe\common\exceptions\PhonePeException;

class Phonepe {

    protected $client;

    public function __construct() {
        // Credentials (you can move these to config later)
        $clientId     = "SU2508142330127202840056";  
        $clientVersion= 1;
        $clientSecret = "894bd2c5-f3dd-4dd9-acc5-ed1601b97796";
        $env          = Env::PRODUCTION;   // Use Env::STAGE for development and Env::PRODUCTION for live 

        // Initialize SDK client
        $this->client = StandardCheckoutClient::getInstance(
            $clientId,
            $clientVersion,
            $clientSecret,
            $env
        );
    }

    // Build a payment request
    public function createPayRequest($orderId, $amount, $redirectUrl, $message = '') {
        return StandardCheckoutPayRequestBuilder::builder()
            ->merchantOrderId($orderId)
            ->amount($amount) // amount in paisa
            ->redirectUrl($redirectUrl)
            ->message($message)
            ->build();
    }

    // Initiate payment
    public function initiatePayment($payRequest) {
        try {
            $response = $this->client->pay($payRequest);

            if ($response->getState() === "PENDING") {
                // Return redirect URL to controller
                return [
                    'success' => true,
                    'redirectUrl' => $response->getRedirectUrl()
                ];
            } else {
                return [
                    'success' => false,
                    'error'   => "Payment initiation failed: " . $response->getState()
                ];
            }

        } catch (PhonePeException $e) {
            return [
                'success' => false,
                'error'   => "Error initiating payment: " . $e->getMessage()
            ];
        }
    }
}
