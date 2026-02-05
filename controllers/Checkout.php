<?php 
require 'vendor/autoload.php';

use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller as AnetController;


if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Checkout extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		
		$payment_gateway_is_active = $this->custom_functions_model->checkAnyPaymentGatewayIsActive();
		$shopping_cart_is_active = $this->custom_functions_model->shopping_cart_is_active();
		
		if($payment_gateway_is_active == 1 && $shopping_cart_is_active == 1){
			
		}else{
			redirect('/');
		}
		
	}
	
	public function index()
	{
		
		$data = array();
		$this->db->select(array('country_code'));
		$data['site_setting_detail'] = $this->query_model->getBySpecific('tblsite','id',1);
		
		$data['site_settings'] = $this->query_model->getBySpecific('tblsite','id',1);
		
		//$data['stripePayment'] = $this->query_model->getStripePaymentKeys();
		
		$selected_country_code = $data['site_setting_detail'][0]->country_code;
		
		$this->db->select('id');
		$country_detail = $this->query_model->getBySpecific('countries_list','country_code',$selected_country_code);
		$data['selected_country_id'] = isset($country_detail[0]->id) ? $country_detail[0]->id : '';
		
		$data['states_list'] = array();
		
		if(!empty($country_detail)){
			$this->db->where('is_city_empty',0);
			$this->db->select(array('id','name'));
			$data['states_list'] = $this->query_model->getBySpecific('states_list','country_id',$country_detail[0]->id);
		}
		
		
		$data['shipping_detail'] = $this->query_model->getBySpecific('tbl_product_shipping_taxes','id',1);
		
		$clientToken = '';
		$brainTreeDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
		
		if(!empty($brainTreeDetail)){
			if($brainTreeDetail[0]->braintree_payment == 1){
				
				$braintree_merchant_id = $brainTreeDetail[0]->braintree_merchant_id;
				$braintree_public_key = $brainTreeDetail[0]->braintree_public_key;
				$braintree_private_key = $brainTreeDetail[0]->braintree_private_key;
				
				include("./vendor/lib/Braintree.php");
				
				
				try {
					$gateway = new Braintree\Gateway([
										'environment' => $brainTreeDetail[0]->braintree_payment_mode,
										'merchantId' => $braintree_merchant_id,
										'publicKey' => $braintree_public_key,
										'privateKey' => $braintree_private_key
									]);
					
					$clientToken = $gateway->clientToken()->generate();
				
				} catch (Braintree\Exception\Authentication $e) {
					echo 'Authentication Error ! '. $e->getMessage(); die;
				}
				
		
			}
			
		}
					
			$data['clientToken'] = $clientToken;
			
					
			// Stripe SCA
			$data['stripePayment'] = $this->query_model->getStripePaymentKeys();
			
			$data['paymentDetail'] = $this->query_model->getbySpecific('tbl_payments','id',1);
			
		
		//$this->load->view('products/checkout', $data);
		
		$front_layout_type = $this->query_model->site_front_layout_type();
		$data['front_layout_type'] = $front_layout_type;
		if($front_layout_type == "new_layout_v1"){
			$this->load->view('layouts/'.$front_layout_type.'/products/checkout', $data);
		}else{
			$this->load->view('products/checkout', $data);
		}
		
		
	}
	
	
	public function save_product_orders(){
		$_POST['submit'] = "submit";
		if(isset($_POST['submit'])){
			//echo '<pre>_POST'; print_r($_POST); die;
			$cart_items = $this->session->userdata('cart');

			//echo '<pre>cart_items'; print_r($cart_items); die;
			// checking hunney Post
			$this->query_model->checkHunneyPost($_POST);
			
			if(!empty($cart_items)){
				
				/*if($_SERVER['HTTP_HOST'] == "localhost"){
					$paymentResponse = array('res'=>1,'status'=>'Successful','order_unique_id'=>1338364882);
					
					//$this->updateProductQty($paymentResponse);
					$this->generateOrderPdf($paymentResponse);
					$this->sendOrderMailAndSMS($paymentResponse);
					
					die('sdf');
				}*/
				
				$response = $this->getProductCartOrderAmountValid($cart_items, $_POST);
				
				if($response['is_same_amount'] == 1 && isset($response['cart']) && !empty($response['cart'])){
					
					$response = $response['cart'];
					
					$paymentDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
					
					$order_id = $this->saveOrder($_POST, $response);
					
					//$this->db->select(array('id','order_unique_id','name'));
					$order_detail = $this->query_model->getBySpecific('tbl_product_orders','id',$order_id);
					
					if(!empty($order_detail)){
						
						$order_detail = $order_detail[0];
						
						if($paymentDetail[0]->authorize_net_payment == 1){
							
							$paymentResponse = $this->authorizedPaymentGateway($_POST, $response, $order_detail);
							
						}elseif($paymentDetail[0]->braintree_payment == 1){
							
							$paymentResponse = $this->braintreePaymentGateway($_POST, $response, $order_detail);
							
						}elseif($paymentDetail[0]->stripe_payment == 1){
							
							$paymentResponse = $this->stripePaymentGateway($_POST, $response, $order_detail);
							
						}elseif($paymentDetail[0]->stripe_ideal_payment == 1){
							die('something went wrong... please contact to site owener!');
							/*** pending intrigation need sandbox api key ***/
							$paymentResponse = $this->stripeIdealPaymentGateway($_POST, $response, $order_detail);
							
						}elseif($paymentDetail[0]->paypal_payment == 1){
							
							$paymentResponse = $this->paypalPaymentGateway($_POST, $response, $order_detail);
							
						}elseif($paymentDetail[0]->gocardless_payment == 1){
							
							$paymentResponse = $this->gocardlessPaymentGateway($_POST, $response, $order_detail);
							
						}
						
						
						$is_payment_redirect = 0;
						if(isset($paymentResponse['res']) && $paymentResponse['res'] == 1){
							if(isset($paymentResponse['is_redirect_payment']) && $paymentResponse['is_redirect_payment'] == 1){
								if(isset($paymentResponse['redirect_url']) && !empty($paymentResponse['redirect_url'])){
									$is_payment_redirect = 1;
								}
							}
						}
						
						
						if($is_payment_redirect == 1){
							redirect($paymentResponse['redirect_url']);
						}else{
							
							$this->updatePaymentStatus($paymentResponse);
							
							$paymentResponseSession = array('paymentResponseSession' => $paymentResponse);
							$this->session->set_userdata($paymentResponseSession);
							
							redirect('order-thankyou');
							
							
						}
						
					}
					
				}
			}else{
				redirect('cart');
			}
			
			
		}
		
		
		
	}
	
	
	public function save_payment_response(){
		
		$paymentResponse = $this->session->userdata('paymentResponseSession');
		
		$this->updatePaymentStatus($paymentResponse);
		
		if(isset($paymentResponse['payment_method'])){
			
			if($paymentResponse['payment_method'] == "paypal"){
				$this->session->unset_userdata('paypal_order_unique_id');
				if (isset($_COOKIE['paypal_order_unique_id'])) {
					unset($_COOKIE['paypal_order_unique_id']); 
					setcookie('paypal_order_unique_id', null, -1, '/'); 
				}
				
			}elseif($paymentResponse['payment_method'] == "gocardless"){
				
				$this->session->unset_userdata('gocardless_order_unique_id');
				if (isset($_COOKIE['gocardless_order_unique_id'])) {
					unset($_COOKIE['gocardless_order_unique_id']); 
					setcookie('gocardless_order_unique_id', null, -1, '/'); 
				}
			}
		}
		
		redirect('order-thankyou');
	}
	
	public function saveOrder($postData = array(), $cartData = array()){
		
		if(!empty($postData) && isset($cartData['items']) && !empty($cartData['items'])){
			
			date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
			
			$productOrder = array();
			$productOrder['order_unique_id'] = mt_rand();
			
			$productOrder['name'] = $postData['name'];
			$productOrder['email'] = $postData['email'];
			$productOrder['phone'] = $postData['phone'];
			$productOrder['address'] = $postData['address'];
			$productOrder['country'] = $postData['country'];
			$productOrder['state'] = $this->custom_functions_model->get_state_name_by_id($postData['state']);
			$productOrder['city'] = $postData['city'];
			$productOrder['zip'] = $postData['zip'];
			
			$productOrder['total_amount'] = $cartData['total'];
			$productOrder['product_amount'] = $cartData['product_amount'];
			$productOrder['tax_amount'] = $cartData['tax'];
			$productOrder['tax_percent'] = $cartData['tax_percent'];
			$productOrder['subtotal'] = $cartData['subtotal'];
			$productOrder['coupon_id'] = $cartData['coupon_id'];
			$productOrder['coupon_code'] = $cartData['coupon_code'];
			$productOrder['coupon_amount'] = $cartData['coupon_amount'];
			$productOrder['shipping_amount'] = $cartData['shipping_amount'];
			$productOrder['credit_card_fees_amount'] = $cartData['credit_card_fees_amount'];
			$productOrder['transaction_id'] = '';
			$productOrder['trans_status'] = 'failed';
			$productOrder['is_delete'] = 1;
			$productOrder['created'] = date('Y-m-d H:i:s');
			$productOrder['updated_at'] = date('Y-m-d H:i:s');
			$ipAddress = $this->query_model->getCountryNameToIpAddress();
			$productOrder['ip_address'] = $ipAddress['client_ip_address'];
			$productOrder['client_country_name'] = $ipAddress['client_country_name'];
			
			$this->query_model->insertData('tbl_product_orders',$productOrder);
			$order_id = $this->db->insert_id();
			
			if(!empty($order_id)){
				
				foreach($cartData['items'] as $order_item){
					
						$orderItemData =  array();
						$orderItemData['order_id'] = $order_id;
						$orderItemData['product_id'] = $order_item['product_id'];
						$orderItemData['product_name'] = $this->custom_functions_model->get_product_name_by_id($order_item['product_id']);
						$orderItemData['product_price'] = $order_item['product_price'];
						$orderItemData['original_price'] = (isset($order_item['original_price']) && !empty($order_item['original_price'])) ? $order_item['original_price'] : $order_item['product_price'];
						$orderItemData['qty'] = $order_item['qty'];
						$orderItemData['sku'] = $order_item['sku'];
						$orderItemData['product_total_amount'] = $order_item['total_price'];
						$orderItemData['is_varible_product'] = $order_item['is_varible_product'];
						$orderItemData['variant_id'] = isset($order_item['variant_id']) ? $order_item['variant_id'] : '';
						$orderItemData['variant_name'] = isset($order_item['variant_name']) ? $order_item['variant_name'] : '';
						$orderItemData['discount_title'] = isset($order_item['discount_title']) ? $order_item['discount_title'] : '';
						$orderItemData['discount_percent'] = isset($order_item['discount_percent']) ? $order_item['discount_percent'] : '';
						
						$this->query_model->insertData('tbl_product_order_items',$orderItemData);
					}
			}
			
		}
		
		return $order_id;
	}
	
	public function authorizedPaymentGateway($postData = array(), $cartData = array(),$order_detail = array()){
		
		if(!empty($postData) && !empty($cartData) && !empty($order_detail)){
			
			
			$paymentResponse = array();
			$paymentResponse['res'] = 0;
			$paymentResponse['message'] = '';
			$paymentResponse['status'] = 'failed';
			$paymentResponse['transaction_id'] = '';
			$paymentResponse['order_unique_id'] = $order_detail->order_unique_id;
			
			$authorizeDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
			
			$LOGINKEY = $authorizeDetail[0]->authorize_loginkey;// x_login

			$TRANSKEY = $authorizeDetail[0]->authorize_transkey;//x_tran_key
			
			 /* Create a merchantAuthenticationType object with authentication details 
				retrieved from the constants file 
			*/
				   
				$merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
				$merchantAuthentication->setName($LOGINKEY);
				$merchantAuthentication->setTransactionKey($TRANSKEY);
				
				
				
				/*** checking marchant detail ************/
				$merchant_request = new AnetAPI\GetMerchantDetailsRequest();
				$merchant_request->setMerchantAuthentication($merchantAuthentication);
				
				$authorize_url = \net\authorize\api\constants\ANetEnvironment::SANDBOX;
				if($authorizeDetail[0]->authorize_payment_mode == "production"){
					$authorize_url = \net\authorize\api\constants\ANetEnvironment::PRODUCTION;
				}
				
				$marchant_controller = new AnetController\GetMerchantDetailsController($merchant_request);
				$marchant_response = $marchant_controller->executeWithApiResponse($authorize_url);
				
				$authAccountResponse = array();
				$authAccountResponse['res'] = 0;
				$authAccountResponse['marchant_error'] = '';
				if (($marchant_response != null) && ($marchant_response->getMessages()->getResultCode() == "Ok"))
				{
					
					if($marchant_response->getisTestMode() == 1 && $authorizeDetail[0]->authorize_payment_mode == "production"){
						$authAccountResponse['marchant_error'] = 'Account is in Test mode please change it to Live Mode.';
					}elseif($marchant_response->getisTestMode() == 0 && $authorizeDetail[0]->authorize_payment_mode == "sandbox"){
						$authAccountResponse['marchant_error'] = 'Account is in Live mode please change it to Test Mode.';
					}else{
						$authAccountResponse['res'] = 1;
					}
					
				}else{
					$authAccountResponse['marchant_error'] = $marchant_response->getMessages()->getmessage()[0]->gettext();
				}
				
				if(isset($authAccountResponse['res']) && $authAccountResponse['res'] == 0){
					
					$paymentResponse['res'] = 2;
					$paymentResponse['message'] =  $authAccountResponse['marchant_error'];
					
					return $paymentResponse;
							
					/*$authAccountResponse['result'] = 0;
					$authAccountResponse['error_msg'] = $authAccountResponse['marchant_error'];
					$authAccountResponse['error_message'] = '<h1 class="payment_result">'.$this->query_model->getStaticTextTranslation('payment_failure').'</h1>'.'<p class="payment_result">'.$this->query_model->getStaticTextTranslation('error_string').': '.$authAccountResponse['marchant_error'].'<br>'.$this->query_model->getStaticTextTranslation('press_go_back_button').'</p>';
					
					$thankyoupage = $this->query_model->getbySpecific('tbl_form_thankyou_pages', 'id', 12);
						
					$authAccountResponse['thankyou_msg'] = !empty($thankyoupage) ? $thankyoupage[0]->description : '';
					
					$this->load->view("upsell_thankyou_page", $authAccountResponse);
					
					die();*/
				}
				
				
				/************** end Code **************/
				$userName = $this->custom_functions_model->getUserFirstAndLastNameByUsername($order_detail->name);
				// Set the transaction's refId
				$time = $order_detail->order_unique_id;
				$refId = 'ref' . $time;
				
				$creditCardNumber = urlencode($postData['credit_card_number']);
				$expDateMonth =urlencode( $postData['exp_month']);		
				// Month must be padded with leading zero
				$padDateMonth = str_pad($expDateMonth, 2, '0', STR_PAD_LEFT);		
				$expDateYear =urlencode( $postData['exp_year']);
				$cvv2Number = urlencode($postData['cvv']);
				
				
				
				// Create the payment data for a credit card
				$creditCard = new AnetAPI\CreditCardType();
				$creditCard->setCardNumber($creditCardNumber);
				$creditCard->setExpirationDate($expDateYear."-".$padDateMonth);
				$creditCard->setCardCode($cvv2Number);

				// Add the payment data to a paymentType object
				$paymentOne = new AnetAPI\PaymentType();
				$paymentOne->setCreditCard($creditCard);

				// Create order information
				$order = new AnetAPI\OrderType();
				$order->setInvoiceNumber($time);
				$order->setDescription("Order : ".$order_detail->order_unique_id);
				
				
				 // Set the customer's Bill To address
				$customerAddress = new AnetAPI\CustomerAddressType();
				$customerAddress->setFirstName($userName['first_name']);
				$customerAddress->setLastName($userName['last_name']);

				// Set the customer's identifying information
				$customerData = new AnetAPI\CustomerDataType();
				$customerData->setType("individual");
				$customerData->setId($time);
				$customerData->setEmail($order_detail->email);

				// Create a TransactionRequestType object and add the previous objects to it
				$transactionRequestType = new AnetAPI\TransactionRequestType();
				$transactionRequestType->setTransactionType("authCaptureTransaction");
				$transactionRequestType->setAmount($order_detail->total_amount);
				$transactionRequestType->setOrder($order);
				$transactionRequestType->setPayment($paymentOne);
				$transactionRequestType->setBillTo($customerAddress);
				$transactionRequestType->setCustomer($customerData);

				// Assemble the complete transaction request
				$request = new AnetAPI\CreateTransactionRequest();
				$request->setMerchantAuthentication($merchantAuthentication);
				$request->setRefId($refId);
				$request->setTransactionRequest($transactionRequestType);
				
				// Create the controller and get the response
				$controller = new AnetController\CreateTransactionController($request);
				$authorize_payment_url = \net\authorize\api\constants\ANetEnvironment::SANDBOX;
				if($authorizeDetail[0]->authorize_payment_mode == "production"){
					$authorize_payment_url = \net\authorize\api\constants\ANetEnvironment::PRODUCTION;
				}
				
				$response = $controller->executeWithApiResponse($authorize_payment_url);
				
				
				
				if ($response != null) {
					// Check to see if the API request was successfully received and acted upon
					if ($response->getMessages()->getResultCode() == "Ok") {
						// Since the API request was successful, look for a transaction response
						// and parse it to display the results of authorizing the card
						$tresponse = $response->getTransactionResponse();
					
						if ($tresponse != null && $tresponse->getMessages() != null) {
							//$trans_text = "<br/> Successfully created transaction with Transaction ID: " . $tresponse->getTransId() . "\n";
						   
							$payment_status = ucfirst($response->getMessages()->getMessage()[0]->getText());
							$payment_status = str_replace('.','',$payment_status);
							
							$paymentResponse['res'] = 1;
							$paymentResponse['message'] = $this->query_model->getStaticTextTranslation('payment').' '.$payment_status;
							$paymentResponse['status'] = $payment_status;
							$paymentResponse['transaction_id'] = $tresponse->getTransId();
							
							/*$updateOrderData = array();
							$updateOrderData['transaction_id'] = $tresponse->getTransId();
							$updateOrderData['status'] = 'confirmed';
							$updateOrderData['trans_status'] = $payment_status;
							$this->query_model->update('tbl_product_orders', $order_detail->id, $updateOrderData);*/
							
						} else {
						   
							if ($tresponse->getErrors() != null) {
								
								$paymentResponse['res'] = 2;
								$paymentResponse['message'] = $tresponse->getErrors()[0]->getErrorText();
							}
						}
						// Or, print errors if the API request wasn't successful
					} else {
					   
						$tresponse = $response->getTransactionResponse();
					
						if ($tresponse != null && $tresponse->getErrors() != null) {
							
							$paymentResponse['res'] = 2;
							$paymentResponse['message'] = $tresponse->getErrors()[0]->getErrorText(); 
							
						} else {
							
							$error_msg = $this->query_model->getAuthorizedPaymentCardError($response->getMessages()->getMessage()[0]->getText());
							
							$paymentResponse['res'] = 2;
							$paymentResponse['message'] =  $error_msg;
							
						}
					}
				}
			
			
			return $paymentResponse;
		}
		
	}
	
	
	public function braintreePaymentGateway($postData = array(), $cartData = array(),$order_detail = array()){
		
		if(!empty($postData) && !empty($cartData) && !empty($order_detail)){
			
			include("./vendor/lib/Braintree.php");
			
			$brainTreeDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
		
			$braintree_merchant_id = $brainTreeDetail[0]->braintree_merchant_id;
			$braintree_public_key = $brainTreeDetail[0]->braintree_public_key;
			$braintree_private_key = $brainTreeDetail[0]->braintree_private_key;
			
			$currency_type = $this->query_model->getSiteCurrencyTypeForPaymentGateway();
			$site_currency_type = $this->query_model->getSiteCurrencyType();
			
			$card_info = [
							'cardholderName' =>mysqli_real_escape_string($this->db->conn_id,$postData['card_name']),
							'number' =>mysqli_real_escape_string($this->db->conn_id,$postData['credit_card_number']),
							'expirationMonth' =>mysqli_real_escape_string($this->db->conn_id,$postData['exp_month']),
							'expirationYear' =>mysqli_real_escape_string($this->db->conn_id,$postData['exp_year']),
							'cvv' =>mysqli_real_escape_string($this->db->conn_id,$postData['cvv']),
							 'options' => [
									'verifyCard' => true
								]
						];
						
						
			$gateway = new Braintree\Gateway([
							'environment' => $brainTreeDetail[0]->braintree_payment_mode,
							'merchantId' => $braintree_merchant_id,
							'publicKey' => $braintree_public_key,
							'privateKey' => $braintree_private_key
						]);
			
			$clientToken = $gateway->clientToken()->generate();
			
			$nonceFromTheClient = isset($postData['payment_method_nonce']) ? $postData['payment_method_nonce'] : '';
			
			//$nonceFromTheClient = $payment_method_nonce;
		
			//$braintree_useremail = isset($order_detail->email) ? $order_detail->email : '';
			//$braintree_userphone = isset($order_detail->phone) ? $order_detail->phone : '';
			
			$userName = $this->custom_functions_model->getUserFirstAndLastNameByUsername($order_detail->name);
		
			$error_results = array();
			
			$result = $gateway->customer()->create([
				'firstName' => $userName['first_name'],
				'lastName' => $userName['last_name'],
				'email' => $order_detail->email,
				'phone' => $order_detail->phone,
				'creditCard' => $card_info,
				'paymentMethodNonce' => $nonceFromTheClient
			]);
			
			
			$clientId = '';
			$clientToken = '';
			
			$paymentResponse = array();
			$paymentResponse['res'] = 0;
			$paymentResponse['message'] = '';
			$paymentResponse['status'] = 'failed';
			$paymentResponse['transaction_id'] = '';
			$paymentResponse['order_unique_id'] = $order_detail->order_unique_id;
			
			if($result->success){
				
					 $clientId = $result->customer->id;
					 $clientToken = $result->customer->paymentMethods[0]->token;
					 $description = "Order : ".$order_detail->order_unique_id;
					  
					 
					 $payment_result = $gateway->transaction()->sale(['amount'=>$order_detail->total_amount,
						//'creditCard'=>$card_info,
						'orderId' => $description,
						'customer' => [
								'firstName' => $userName['first_name'],
								'lastName' => $userName['last_name'],
								'email' => $order_detail->email
							  ],
						'paymentMethodToken' => $clientToken,
						//'paymentMethodNonce' => $nonceFromTheClient,
						//'billing' => $billing,
						'options'=>[
									'submitForSettlement' => true, 
									'storeInVaultOnSuccess' => true,
									['amexRewards' => ['currencyIsoCode' =>$currency_type,'currencyAmount'=>$order_detail->total_amount]]
								]
					]);
				
					
					if(isset($payment_result->success) && isset($payment_result->transaction->id)){
						if($payment_result->success && $payment_result->transaction->id){
							//$paymentResult = $this->query_model->getStaticTextTranslation('payment_success').': ';
							
							$sattlement_result = $gateway->transaction()->submitForSettlement($payment_result->transaction->id);
							
							$paymentResponse['res'] = 1;
							$paymentResponse['message'] = $this->query_model->getStaticTextTranslation('payment').' Success';
							$paymentResponse['status'] = 'Success';
							$paymentResponse['transaction_id'] = $payment_result->transaction->id;
							
							/*$updateOrderData = array();
							$updateOrderData['transaction_id'] = $payment_result->transaction->id;
							$updateOrderData['status'] = 'confirmed';
							$updateOrderData['trans_status'] = 'Success';
							$this->query_model->update('tbl_product_orders', $order_detail->id, $updateOrderData);*/
							
							//echo '<pre>sattlement_result'; print_r($sattlement_result);
							//echo '<pre>sattlement_result'; print_r($sattlement_result);
						}
					}else{
						$payment_error = (isset($payment_result->_attributes['message']) && !empty($payment_result->_attributes['message'])) ? $payment_result->_attributes['message'] : $result->message;
						
						$paymentResponse['res'] = 2;
						$paymentResponse['message'] = $payment_error;
					}
					
			}else{
				
				$paymentResponse['res'] = 2;
				$paymentResponse['message'] =  $result->message;
			}
							
						
			return $paymentResponse;
		}
	}
	
	
	public function stripePaymentGateway($postData = array(), $cartData = array(),$order_detail = array()){
		
		if(!empty($postData) && !empty($cartData) && !empty($order_detail)){
			
			$stripeData = $this->query_model->getStripePaymentKeys();
			$currency_type = $this->query_model->getSiteCurrencyTypeForPaymentGateway();
			
			$payment_intent_status_result = 0;
			if($stripeData['stripe_payment'] == 1 && $stripeData['stripe_sca_payment'] == 1){
				
				$description = 'Order: '.$order_detail->order_unique_id;
				
				$paymentIntentResult = $this->query_model->retrive_payment_intent($_POST, $stripeData['stripe_secret_key'],$description);
				
				if(!empty($paymentIntentResult) && $paymentIntentResult['status'] == "succeeded"){
					$payment_intent_status_result = 2;
					
				}else{
					$payment_intent_status_result = 1;
					die("something went wrong");
				}
					
			}
			
			$balance_transaction = '';
			$payment_status = '';
			$clientId = '';
			$clientToken = '';
			$payment_error = '';
			
			$paymentResponse = array();
			$paymentResponse['res'] = 0;
			$paymentResponse['message'] = '';
			$paymentResponse['status'] = 'failed';
			$paymentResponse['transaction_id'] = '';
			$paymentResponse['order_unique_id'] = $order_detail->order_unique_id;
				
			if($payment_intent_status_result == 2){
				
				//$balance_transaction = $paymentIntentResult['balance_transaction'];
				$payment_intent_id_data = (isset($paymentIntentResult['response']->result->id) && !empty($paymentIntentResult['response']->result->id)) ? $paymentIntentResult['response']->result->id : uniqid();
				
				$balance_transaction = (isset($paymentIntentResult['balance_transaction']) && !empty($paymentIntentResult['balance_transaction'])) ? $paymentIntentResult['balance_transaction'] : $payment_intent_id_data;
				
				$payment_status = $paymentIntentResult['status'];
				
				$paymentResponse['res'] = 1;
				$paymentResponse['message'] = $this->query_model->getStaticTextTranslation('payment').' '.$payment_status;
				$paymentResponse['status'] = $payment_status;
				$paymentResponse['transaction_id'] = $balance_transaction;
				
				/*$updateOrderData = array();
				$updateOrderData['transaction_id'] = $balance_transaction;
				$updateOrderData['status'] = 'confirmed';
				$updateOrderData['trans_status'] = $payment_status;
				
				$this->query_model->update('tbl_product_orders', $order_detail->id, $updateOrderData);*/
				
				
			}elseif($payment_intent_status_result == 0){

				$stripePaymentDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
				
				$stripe_payment = $stripePaymentDetail[0]->stripe_payment;
				$multi_stripe_check = $stripePaymentDetail[0]->multi_stripe_check;
				
				$multiLocationData = $this->query_model->getbyTable("tblconfigcalendar");
				
				$this->db->select(array('id'));
				$mainLocationDetail = $this->query_model->getBySpecific('tblcontact','main_location',1);
				
				if($multiLocationData[0]->field_value == 1 && $multi_stripe_check == 1){
					
					$location_id = $mainLocationDetail[0]->id;
					
					$contact_detail = $this->query_model->getbySpecific('tblcontact','id',$location_id);
					if(!empty($contact_detail)){
						$stripe_secret_key = $contact_detail[0]->stripe_secret_key;
						$stripe_publishable_key = $contact_detail[0]->stripe_publishable_key;
					}
				}else{
					$stripe_secret_key = $stripePaymentDetail[0]->stripe_secret_key;
					$stripe_publishable_key = $stripePaymentDetail[0]->stripe_publishable_key;
				}
			
			
				
					/****************Stripe payment*******************/
				
					
					include('./vendor/stripe-latest/init.php');
					
					$params = array(
							"private_test_key" => $stripe_secret_key,
							"public_test_key"  => $stripe_publishable_key
						);	

					\Stripe\Stripe::setApiKey($params['private_test_key']);
					$pubkey = $params['public_test_key'];
					
					
					$card_error = 0;
					
					try{
						$generateToken = \Stripe\Token::create(
							array(
								"card" => array(
									"name" => mysqli_real_escape_string($this->db->conn_id,$postData['card_name']),
									"number" => mysqli_real_escape_string($this->db->conn_id,$postData['credit_card_number']),
									"exp_month" =>mysqli_real_escape_string($this->db->conn_id,$postData['exp_month']),
									"exp_year" =>mysqli_real_escape_string($this->db->conn_id,$postData['exp_year']),
									"cvc" => mysqli_real_escape_string($this->db->conn_id,$postData['cvv']),
								)
							)
						);
					} catch(Stripe\Error\Authentication $e) {
					
						$payment_error = $e->getMessage();
						$card_error = 1;
						$paymentResponse['res'] = 2;
						$paymentResponse['message'] = 'Invalid API Key provided';
						
					} catch(Stripe\Error\Card $e) {			

						/*$payment_error = $e->getMessage();
						$results['result'] = 0;
						$results['error_msg'] = $payment_error;
						$card_error = 1;
						$results['payment_error_reason'] = $payment_error;*/
						$payment_error = $e->getMessage();
						$card_error = 1;
						$paymentResponse['res'] = 2;
						$paymentResponse['message'] = $payment_error;
						
					}
					
				
					//$stripeToken = isset($generateToken['id']) ? $generateToken['id'] : '';
					
					$description = 'Order '.$order_detail->order_unique_id;	
					
					if($card_error == 0){
						$stripeToken = isset($generateToken->id) ? $generateToken->id : ''; 
						
						//$stripe_username = isset($_POST['name']) ? $_POST['name'] : '';		
						//$stripe_userphone = isset($_POST['phone']) ? $_POST['phone'] : '';
						$customer = \Stripe\Customer::create(array(
											'source'   => $stripeToken,
											'email'    => $order_detail->email,
											'name'    => $order_detail->name,
											'phone'    => $order_detail->phone,
											'description'     => $description,
											//'account_balance' => $amount_cents,
										)
									);
								
							$clientId = !empty($customer) ? $customer->id : '';
							$stripeToken = isset($generateToken->id) ? $generateToken->id : '';
							
					}
					
					
					if(isset($stripeToken) && !empty($stripeToken) && $card_error == 0)
					{
					
						
						$amount_cents = str_replace(".","",$order_detail->total_amount);  // Chargeble amount
						
						//$invoiceid = mt_rand( 10000000, 99999999);                      // Invoice ID
						
						try {
							$payment_result = \Stripe\Charge::create(array(		 
								  "amount" => $amount_cents,
								  "currency" => $currency_type,
								 // 'email'    => $_POST['email'],
								  //"source" => $stripeToken,
								  "customer" => $clientId,
								  "receipt_email" => $order_detail->email,
								  "description" => $description)			  
							);
						
							// Payment has succeeded, no exceptions were thrown or otherwise caught				
							
							if(!empty($payment_result)){
								if(isset($payment_result->balance_transaction) && $payment_result->balance_transaction != ''){	
									
									$balance_transaction = $payment_result->balance_transaction;
									$payment_status = $payment_result->status;
									
									$paymentResponse['res'] = 1;
									$paymentResponse['message'] = $this->query_model->getStaticTextTranslation('payment').' '.$payment_status;
									$paymentResponse['status'] = $payment_status;
									$paymentResponse['transaction_id'] = $balance_transaction;
									
									/*$updateOrderData = array();
									$updateOrderData['transaction_id'] = $balance_transaction;
									$updateOrderData['status'] = 'confirmed';
									$updateOrderData['trans_status'] = $payment_status;
									
									$this->query_model->update('tbl_product_orders', $order_detail->id, $updateOrderData);*/
									
									
								}
							}
							
						} catch(Stripe\Error\InvalidRequest $e) {			
							
							$payment_error = $e->getMessage();
							$paymentResponse['res'] = 2;
							$paymentResponse['message'] = $payment_error;
						
						} 
						
				}else{
					
					$paymentResponse['res'] = 2;
					$paymentResponse['message'] = $payment_error;
					
				}
			}
			
			return $paymentResponse;
		
		}
		
	}
	
	public function stripeIdealPaymentGateway($postData = array(), $cartData = array(),$order_detail = array()){
		
		if(!empty($postData) && !empty($cartData) && !empty($order_detail)){
			
			$currency_type = $this->query_model->getSiteCurrencyTypeForPaymentGateway();
			
			$stripePaymentDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
		
			$stripe_payment = $stripePaymentDetail[0]->stripe_ideal_payment;
			$stripe_secret_key = $stripePaymentDetail[0]->stripe_ideal_secret_key;
			$stripe_publishable_key = $stripePaymentDetail[0]->stripe_ideal_publishable_key;
			
			
			$params = array(
					"private_test_key" => $stripe_secret_key,
					"public_test_key"  => $stripe_publishable_key
				);	
			
			include('./vendor/stripe-latest/init.php');
			
			\Stripe\Stripe::setApiKey($params['private_test_key']);

			$owner_name = isset($postData['account_holder_name']) ? $postData['account_holder_name'] : '';
			$owner_bank_name = isset($postData['bank_name']) ? $postData['bank_name'] : '';
			$owner_email = isset($order_detail->email) ? $order_detail->email : '';
			$owner_phone = isset($order_detail->phone) ? $order_detail->phone : '';
			
			//$_POST['amount'] = number_format($_POST['amount'],2);
			$amount_cents = str_replace(".","",$order_detail->total_amount);  // Chargeble amount
				
			$createSource = \Stripe\Source::create([
			  "type" => "ideal",
			  "amount" => $amount_cents,
			  "currency" => $currency_type,
			  "ideal" => [
				'bank' => $owner_bank_name
				],
			"redirect" => [
				'return_url' => base_url().'checkout/slPkIdlPteymSvdj'
				//'return_url' => base_url().'dojocartpayment/stripe_ideal_payment_webhook'
				],
			  "owner" => [
				"name" => $owner_name,
				"email" => $owner_email,
				"phone" => $owner_phone,
				"verified_name" => $owner_name,
				"verified_email" => $owner_email,
				"verified_phone" => $owner_phone,
			  ]
			]);
		
		
		echo '<pre>createSource'; print_r($createSource); die;
		
			if(!empty($createSource)){
				
				$postData['order_id'] = $order_detail->id;
				
				$stripeIdealDojocartFormData = array('stripeIdealDojocartFormData' => $postData);
				$this->session->set_userdata($stripeIdealDojocartFormData);
				
				if(isset($createSource->redirect->url) && !empty($createSource->redirect->url)){
					redirect($createSource->redirect->url);
				}
			}
			
		}
}


	public function slPkIdlPteymSvdj(){
		
		$source_id = (isset($_GET['source']) && !empty($_GET['source'])) ? $_GET['source'] : '';
		
		echo 'source_id==>'.$source_id; die;
	}


	public function gocardlessPaymentGateway($postData = array(), $cartData = array(),$order_detail = array()){
			
		if(!empty($postData) && !empty($cartData) && !empty($order_detail)){
			
			$currency_type = $this->query_model->getSiteCurrencyTypeForPaymentGateway();
			
			$goCardlessDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
			
			$gocardless_access_token = $goCardlessDetail[0]->gocardless_access_token;
			
			if(!empty($gocardless_access_token) && $goCardlessDetail[0]->gocardless_payment == 0){
				die('something went wrong please contact to site owner');
			}
			
			//$uniqueID = uniqid();
			$uniqueID = $order_detail->order_unique_id;
			
			if(isset($postData) && !empty($postData)){
				
				$unwanted_fields = array('card_name','credit_card_number','cvv','exp_month','exp_year','fax','miniform','website','payment_method_nonce');
				foreach($postData as $k => $v){
					
					if(!in_array($k,$unwanted_fields)){
						$insertPostData = array();
						$insertPostData['order_unique_id'] = $uniqueID;
						$insertPostData['field'] = $k;
						$insertPostData['value'] = (!empty($v) && is_array($v)) ? serialize($v) :  $v;
						$this->query_model->insertData('tbl_paypal_custom_fields',$insertPostData);
					}
					
				}
			}
			
			$gocardless_order_unique_id = array('gocardless_order_unique_id' => $uniqueID);
			$this->session->set_userdata($gocardless_order_unique_id);
			$cookie_name = "gocardless_order_unique_id";
			$cookie_value = $uniqueID;
			setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/"); // 86400 = 1 day
			
			
			require 'vendor/gocardless/lib/loader.php';
			require 'vendor/gocardless/autoloader.php';
			
			
			if($goCardlessDetail[0]->gocardless_payment_mode == "live"){
				$client = new \GoCardlessPro\Client(array(
				  'access_token' => $gocardless_access_token,
				  'environment'  => \GoCardlessPro\Environment::LIVE
				));
			}else{
				$client = new \GoCardlessPro\Client(array(
				  'access_token' => $gocardless_access_token,
				  'environment'  => \GoCardlessPro\Environment::SANDBOX
				));
			}
			
			
			/*$username = explode(' ',$_POST['name']);
			$user_first_name = isset($username[0]) ? $username[0] : '';
			$user_last_name = isset($username[1]) ? $username[1] : '';*/
			
			$userName = $this->custom_functions_model->getUserFirstAndLastNameByUsername($order_detail->name);
			$description = "Order : ".$uniqueID;
			$amount_cents = str_replace(".","",$order_detail->total_amount);
			
			//$p_error = '';
			//$error_results = array();
			$paymentResponse = array();
			$paymentResponse['res'] = 0;
			$paymentResponse['message'] = '';
			$paymentResponse['status'] = 'failed';
			$paymentResponse['transaction_id'] = '';
			$paymentResponse['payment_method'] = 'gocardless';
			$paymentResponse['order_unique_id'] = $order_detail->order_unique_id;
			
			$billing_request = $client->billingRequests()->create([
						  "params" => [
							"payment_request" => [
							  "description" => $description,
							  "amount" =>$amount_cents,
							  "currency" => $currency_type,
							  "app_fee" => $amount_cents,
							],
							"mandate_request" => [
							  "scheme" => "bacs"
							]
						  ]
						]);
						
			
			
			if(isset($billing_request->id) && !empty($billing_request->id)){
				
				$billingRequestFlows = $client->billingRequestFlows()->create([
							  "params" => [
								"redirect_uri" => base_url()."cardless-order-thankyou",
								"exit_uri" => base_url()."checkout/gocardless_cancel",
								"prefilled_customer" => [
									  "given_name" => $userName['first_name'],
									  "family_name" => $userName['last_name'],
									  "email" => $_POST['email']
									],
								"links" => [
								  "billing_request" => $billing_request->id
								]
							  ]
							]);
				
				//echo '<pre>billingRequestFlows'; print_r($billingRequestFlows);
				if(isset($billingRequestFlows->id) && !empty($billingRequestFlows->id) && isset($billingRequestFlows->authorisation_url) && !empty($billingRequestFlows->authorisation_url)){
					
					$redirect_url = $billingRequestFlows->authorisation_url;
					
					if(!empty($redirect_url)){
						$billing_records = array('billing_request_flow_id'=>$billingRequestFlows->id);
						
						
						$orderRecord = array('order_type'=>'product_orders','order_id'=>$order_detail->id,'created_date'=>date('Y-m-d H:i:s'));
						foreach($orderRecord as $k => $v){
							$insertPostData = array();
							$insertPostData['order_unique_id'] = $uniqueID;
							$insertPostData['field'] = $k;
							$insertPostData['value'] = $v;
							$this->query_model->insertData('tbl_paypal_custom_fields',$insertPostData);
						}
						
						if(isset($billing_records) && !empty($billing_records)){
							foreach($billing_records as $k => $v){
								$insertPostData = array();
								$insertPostData['order_unique_id'] = $uniqueID;
								$insertPostData['field'] = $k;
								$insertPostData['value'] = $v;
								$this->query_model->insertData('tbl_paypal_custom_fields',$insertPostData);
							}
						}
							
							
						$paymentResponse['res'] = 1;
						$paymentResponse['is_redirect_payment'] = 1;
						$paymentResponse['redirect_url'] = $redirect_url;
						//$paymentResponse['billing_records'] = $billing_records;
					
					}else{
						$paymentResponse['message'] = 'Something went wrong';
					}
					
				}else{
					$paymentResponse['message'] = 'Error in billing request flow';
				}
			
			}else{
				
				$paymentResponse['message'] = 'Error in billing request';
				
			}
			
			
			return $paymentResponse;
		}
	}
	
	
	public function gocardless_thankyou(){
			
			$data = array();
			$data['controller_name'] = 'checkout';
			$order_unique_id = $this->query_model->gocardless_order_unique_id();
			
			
			$this->load->view('gocardless_thankyou', $data);
	}
	
	public function gocardless_success(){
		
		$order_unique_id = $this->query_model->gocardless_order_unique_id();
		
		$paymentResponse = array();
		$paymentResponse['res'] = 2;
		$paymentResponse['message'] = '';
		$paymentResponse['status'] = 'failed';
		$paymentResponse['transaction_id'] = '';
		$paymentResponse['order_unique_id'] = $order_unique_id;
		$paymentResponse['payment_method'] = 'gocardless';
		
		if(!empty($order_unique_id) ){
			
			$this->db->select(array('id','order_unique_id'));
			$order_detail = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$order_unique_id);
			
			if(!empty($order_detail)){
				
				/*$this->db->select(array('field','value'));
				$this->db->where('field','payment_id');
				$custom_fields = $this->query_model->getBySpecific('tbl_paypal_custom_fields','order_unique_id',$order_unique_id);
				
				$this->db->select(array('field','value'));
				$this->db->where('field','payment_action');
				$custom_fields = $this->query_model->getBySpecific('tbl_paypal_custom_fields','order_unique_id',$order_unique_id);
				
				$transaction_id = !empty($custom_fields) ? $custom_fields[0]->value : '';
				$payment_status = !empty($custom_fields) ? $custom_fields[0]->value : 'success';*/
				
				//$payment_status = "success";
				
				/*$updateOrderData = array();
				//$updateOrderData['transaction_id'] = $tresponse->getTransId();
				$updateOrderData['status'] = 'confirmed';
				$updateOrderData['trans_status'] = $payment_status;
				$this->query_model->update('tbl_product_orders', $order_detail[0]->id, $updateOrderData);*/
				
				$payment_result = $this->getGocardlessPaymentStatus($order_unique_id,'success');
				
				$payment_status =  (isset($payment_result['payment_status'])) ? $payment_result['payment_status'] : 'success';
				
				$paymentResponse['res'] = 1;
				$paymentResponse['message'] = $this->query_model->getStaticTextTranslation('payment').' '.$payment_status;
				$paymentResponse['status'] = $payment_status;
				$paymentResponse['transaction_id'] = (isset($payment_result['transaction_id'])) ? $payment_result['transaction_id'] : '';
				
			
			}
		}
		
		
		
		$paymentResponseSession = array('paymentResponseSession' => $paymentResponse);
		$this->session->set_userdata($paymentResponseSession);
		
		redirect('payment-response');
	}
	
	public function gocardless_cancel(){
		
		$order_unique_id = $this->query_model->gocardless_order_unique_id();
		
		$paymentResponse = array();
		$paymentResponse['res'] = 2;
		$paymentResponse['message'] = '';
		$paymentResponse['status'] = 'failed';
		$paymentResponse['transaction_id'] = '';
		$paymentResponse['payment_method'] = 'gocardless';
		$paymentResponse['order_unique_id'] = $order_unique_id;
		
		
		if(!empty($order_unique_id) ){
			
			$this->db->select(array('id','order_unique_id'));
			$order_detail = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$order_unique_id);
			
			if(!empty($order_detail)){
				
				$payment_result = $this->getGocardlessPaymentStatus($order_unique_id,'success');
				
				$payment_status =  (isset($payment_result['payment_status'])) ? $payment_result['payment_status'] : 'failed';
				
				//$paymentResponse = array();
				$paymentResponse['res'] = 2;
				$paymentResponse['message'] = 'cancelled';
				$paymentResponse['status'] = $payment_status;
				$paymentResponse['transaction_id'] =  (isset($payment_result['transaction_id'])) ? $payment_result['transaction_id'] : '';
			}
		}
		
		//echo '<pre>paymentResponse'; print_r($paymentResponse); die;
		
		$paymentResponseSession = array('paymentResponseSession' => $paymentResponse);
		$this->session->set_userdata($paymentResponseSession);
		
		redirect('payment-response');
	}
	
	
	public function getGocardlessPaymentStatus($order_unique_id, $response_type = "failed"){
		$result = array();
		$result['transaction_id'] = '';
		$result['payment_status'] = $response_type;
		
		
		if(!empty($order_unique_id)){
			
			$this->db->select(array('field','value'));
			$this->db->where('field','payment_id');
			$payment_id_custom_fields = $this->query_model->getBySpecific('tbl_paypal_custom_fields','order_unique_id',$order_unique_id);
			
			$this->db->select(array('field','value'));
			$this->db->where('field','payment_action');
			$payment_action_custom_fields = $this->query_model->getBySpecific('tbl_paypal_custom_fields','order_unique_id',$order_unique_id);
			
			$result['transaction_id'] = !empty($payment_id_custom_fields) ? $payment_id_custom_fields[0]->value : '';
			$result['payment_status'] = !empty($payment_action_custom_fields) ? $payment_action_custom_fields[0]->value : '';
		}
		
		return $result;
	}
	
	public function paypalPaymentGateway($postData = array(), $cartData = array(),$order_detail = array()){
			
		if(!empty($postData) && !empty($cartData) && !empty($order_detail)){
			
			$currency_type = $this->query_model->getSiteCurrencyTypeForPaymentGateway();
			
			$paypalDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
			
			$paypal_payment = $paypalDetail[0]->paypal_payment;
			$paypal_payment_mode = $paypalDetail[0]->paypal_payment_mode;
			$paypal_client_id = $paypalDetail[0]->paypal_client_id;
			$paypal_secret_key = $paypalDetail[0]->paypal_secret_key;
			
			//$uniqueID = uniqid();
			$uniqueID = $order_detail->order_unique_id;
			
			
			if(isset($postData) && !empty($postData)){
				
				$unwanted_fields = array('card_name','credit_card_number','cvv','exp_month','exp_year','fax','miniform','website','payment_method_nonce');
				foreach($postData as $k => $v){
					
					if(!in_array($k,$unwanted_fields)){
						$insertPostData = array();
						$insertPostData['order_unique_id'] = $uniqueID;
						$insertPostData['field'] = $k;
						$insertPostData['value'] = (!empty($v) && is_array($v)) ? serialize($v) :  $v;
						$this->query_model->insertData('tbl_paypal_custom_fields',$insertPostData);
					}
					
				}
			}
			
			$paypal_order_unique_id = array('paypal_order_unique_id' => $uniqueID);
			$this->session->set_userdata($paypal_order_unique_id);
			$cookie_name = "paypal_order_unique_id";
			$cookie_value = $uniqueID;
			setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/"); // 86400 = 1 day
			
			
					require 'vendor/PayPal-PHP-SDK/autoload.php';
					$paypal_setting = array(
							'mode' => $paypal_payment_mode,
							'http.ConnectionTimeOut' => 1000, //Specify the max request time in seconds
							'log.LogEnabled' => true, //Whether want to log to a file
							'log.FileName' => 'application/logs/paypal.log', //Specify the file that want to write on
							'log.LogLevel' => 'FINE' //Available option 'FINE', 'INFO', 'WARN' or 'ERROR'
						);

					$apiContext = new \PayPal\Rest\ApiContext(
									new \PayPal\Auth\OAuthTokenCredential(
										$paypal_client_id,     // ClientID
										$paypal_secret_key      // ClientSecret
									)
							);
							
					$apiContext->setConfig($paypal_setting);
						
					$payer = new \PayPal\Api\Payer();
					$payer->setPaymentMethod('paypal');
					
					$description = "Order : ".$uniqueID;
					$total_amount = $order_detail->total_amount;
					
					$item = new \PayPal\Api\Item();
					$item->setName($description) 
					->setCurrency($currency_type)
					->setQuantity(1)
					->setPrice($total_amount); 
					
					$item_list = new \PayPal\Api\ItemList();
					$item_list->setItems(array($item));
					
					$amount = new \PayPal\Api\Amount();
					$amount->setCurrency($currency_type)
						->setTotal($total_amount);
						
					$transaction = new \PayPal\Api\Transaction();
					$transaction->setAmount($amount)
						->setItemList($item_list)
						->setDescription($description)
						->setCustom($uniqueID);
					
					$redirect_urls = new \PayPal\Api\RedirectUrls();
					$redirect_urls->setReturnUrl(base_url().'checkout/paypal_success') /** Specify return URL **/
						->setCancelUrl(base_url().'checkout/paypal_cancel');

					 $payment = new \PayPal\Api\Payment();
					 $payment->setIntent('Sale')
							->setPayer($payer)
							->setRedirectUrls($redirect_urls)
							->setTransactions(array($transaction));
							
					//echo '<pre>payment'; print_r($payment); die;

					/*$p_error = '';
					$error_results = array();*/
					
					$paymentResponse = array();
					$paymentResponse['res'] = 0;
					$paymentResponse['message'] = '';
					$paymentResponse['status'] = 'failed';
					$paymentResponse['transaction_id'] = '';
					$paymentResponse['payment_method'] = 'paypal';
					$paymentResponse['order_unique_id'] = $order_detail->order_unique_id;
					
					try {
						$payment->create($apiContext);
						//echo '<pre>payment'.print_r($payment); 

						//echo "\n\nRedirect user to approval_url: " . $payment->getApprovalLink() . "\n";
					}
					catch (\PayPal\Exception\PayPalConnectionException $ex) {
						// This will print the detailed information on the exception.
						//REALLY HELPFUL FOR DEBUGGING
						//echo '<prE>ex'; print_r($ex); die;
						$p_error = $ex->getData(); 
						$p_error = json_decode($p_error);
						$p_error = $p_error->error_description;
						
						$paymentResponse['message'] = $p_error;
					}


					if(!empty($payment->getLinks())){
						foreach($payment->getLinks() as $link) {
							if($link->getRel() == 'approval_url') {
								$redirect_url = $link->getHref();
								
								$paymentResponse['res'] = 1;
								$paymentResponse['is_redirect_payment'] = 1;
								$paymentResponse['redirect_url'] = $redirect_url;
								
								
								$orderRecord = array('order_type'=>'product_orders','order_id'=>$order_detail->id,'created_date'=>date('Y-m-d H:i:s'));
								foreach($orderRecord as $k => $v){
									$insertPostData = array();
									$insertPostData['order_unique_id'] = $uniqueID;
									$insertPostData['field'] = $k;
									$insertPostData['value'] = $v;
									$this->query_model->insertData('tbl_paypal_custom_fields',$insertPostData);
								}
								
								break;
							}
						}
					}		
					
			return $paymentResponse;
		}
		
	}
	
	
	public function paypal_success(){
		
		$paymentResponse = array();
		$paymentResponse['res'] = 2;
		$paymentResponse['message'] = '';
		$paymentResponse['status'] = 'failed';
		$paymentResponse['transaction_id'] = '';
		$paymentResponse['payment_method'] = 'paypal';
		
		
		$paypalDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
			
		$paypal_payment = $paypalDetail[0]->paypal_payment;
		$paypal_payment_mode = $paypalDetail[0]->paypal_payment_mode;
		$paypal_client_id = $paypalDetail[0]->paypal_client_id;
		$paypal_secret_key = $paypalDetail[0]->paypal_secret_key;
		
		$payment_id = (isset($_GET['paymentId']) && !empty($_GET['paymentId'])) ? $_GET['paymentId'] : '';
		$payer_id = (isset($_GET['PayerID']) && !empty($_GET['PayerID'])) ? $_GET['PayerID'] : '';
		$token = (isset($_GET['token']) && !empty($_GET['token'])) ? $_GET['token'] : '';
		
		if(!empty($payment_id) &&  !empty($payer_id)){
			
			require 'vendor/PayPal-PHP-SDK/autoload.php';
			
			$paypal_setting = array(
					'mode' => $paypal_payment_mode,
					'http.ConnectionTimeOut' => 1000, //Specify the max request time in seconds
					'log.LogEnabled' => true, //Whether want to log to a file
					'log.FileName' => 'application/logs/paypal.log', //Specify the file that want to write on
					'log.LogLevel' => 'FINE' //Available option 'FINE', 'INFO', 'WARN' or 'ERROR'
				);

			$apiContext = new \PayPal\Rest\ApiContext(
							new \PayPal\Auth\OAuthTokenCredential(
								$paypal_client_id,     // ClientID
								$paypal_secret_key      // ClientSecret
							)
					);
						
			$apiContext->setConfig($paypal_setting);
			
			$payment = new \PayPal\Api\Payment();
			$payment = $payment->get($payment_id, $apiContext);
			$execution = new \PayPal\Api\PaymentExecution();
			$execution->setPayerId($payer_id);
			/**Execute the payment **/
			$result = $payment->execute($execution, $apiContext);
			
			
			if(isset($result->transactions[0]->custom) && !empty($result->transactions[0]->custom)){
				
				$order_unique_id = $result->transactions[0]->custom;
				
				if(!empty($order_unique_id) && $result->getState() == 'approved'){
					
					$payment_status = "success";
					
					/*$updateOrderData = array();
					$updateOrderData['transaction_id'] = $payment_id;
					$updateOrderData['status'] = 'confirmed';
					$updateOrderData['trans_status'] = $payment_status;
					$this->query_model->update('tbl_product_orders', $order_detail[0]->id, $updateOrderData);*/
					
					//$paymentResponse = array();
					$paymentResponse['res'] = 1;
					$paymentResponse['order_unique_id'] = $order_unique_id;
					$paymentResponse['message'] = $this->query_model->getStaticTextTranslation('payment').' '.$payment_status;
					$paymentResponse['status'] = $payment_status;
					$paymentResponse['transaction_id'] = $payment_id;
				}
				//echo 'order_unique_id--->'. $order_unique_id;
			}
			//echo '<pre>result'; print_r($result); die;
		}
		
		$paymentResponseSession = array('paymentResponseSession' => $paymentResponse);
		$this->session->set_userdata($paymentResponseSession);
		
		redirect('payment-response');
		
	}
	
	public function paypal_cancel(){
		$paymentResponse = array();
		$paymentResponse['res'] = 2;
		$paymentResponse['message'] = '';
		$paymentResponse['status'] = 'failed';
		$paymentResponse['transaction_id'] = '';
		$paymentResponse['payment_method'] = 'paypal';
		
		
		$paypalDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
			
		$paypal_payment = $paypalDetail[0]->paypal_payment;
		$paypal_payment_mode = $paypalDetail[0]->paypal_payment_mode;
		$paypal_client_id = $paypalDetail[0]->paypal_client_id;
		$paypal_secret_key = $paypalDetail[0]->paypal_secret_key;
		
		$token = (isset($_GET['token']) && !empty($_GET['token'])) ? $_GET['token'] : '';
		
		$order_unique_id = $this->session->userdata('paypal_order_unique_id');
		if(empty($order_unique_id)){
			$order_unique_id = isset($_COOKIE['paypal_order_unique_id']) ? $_COOKIE['paypal_order_unique_id'] : '';
		}
		
		if(!empty($order_unique_id) ){
			
			$this->db->select(array('id','order_unique_id'));
			$order_detail = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$order_unique_id);
			
			if(!empty($order_detail)){
				
				$payment_status = "failed";
				
				//$paymentResponse = array();
				$paymentResponse['order_unique_id'] = $order_unique_id;
				$paymentResponse['res'] = 2;
				$paymentResponse['message'] = 'cancelled';
				$paymentResponse['status'] = $payment_status;
				$paymentResponse['transaction_id'] = '';
			}
		}
		
		$paymentResponseSession = array('paymentResponseSession' => $paymentResponse);
		$this->session->set_userdata($paymentResponseSession);
		
		redirect('payment-response');
		
		
	}
	
	public function getProductCartOrderAmountValid($cart_items, $postData){
		
		$result = array();
		$result['is_same_amount'] = 0;
		
		$errors = array();
		$site_currency_type = $this->query_model->getSiteCurrencyType();
		
		$shipping_detail = $this->query_model->getBySpecific('tbl_product_shipping_taxes','id',1);
		
		$total_amount = 0;
		$subtotal = 0;
		$tax_amount = 0;
		$product_amount = 0;
		$shipping_amount = 0;
		foreach($cart_items as $item){
			$subtotal += $item['total_price'];
			$total_amount += $item['total_price'];
			$product_amount += $item['total_price'];
		}
		
		//echo 'subtotal=>'.$subtotal.'<br/>';
		//echo 'total_amount=>'.$total_amount.'<br/>';
		$tax_percent = 0;
		if($shipping_detail[0]->is_tax_apply == 1 &&  $shipping_detail[0]->tax_type == "tax_on_cart" && !empty($shipping_detail[0]->tax_percent)){
			
			$tax_amount = ($subtotal * $shipping_detail[0]->tax_percent) / 100;
									
			$total_amount += $tax_amount;
			$subtotal += $tax_amount;
			
			$tax_percent = $shipping_detail[0]->tax_percent;
		}
		
		$shipping_amount = ($shipping_detail[0]->shipping_type == "flat_rate" && !empty($shipping_detail[0]->shipping_amount)) ? $shipping_detail[0]->shipping_amount : 0;
		
		$total_amount += $shipping_amount;
		
		$credit_card_total_fees = 0;
		if($shipping_detail[0]->is_card_fees_apply == 1){
			$credit_card_total_fees =   $this->custom_functions_model->get_credit_card_fees_amount($total_amount);
			$total_amount += $credit_card_total_fees;
		}
		
		$coupon_amount = 0;
		$coupon_code = '';
		$coupon_id = '';
		if(isset($_POST['coupon_code']) && !empty($_POST['coupon_code']) && isset($_POST['coupon_discount']) && !empty($_POST['coupon_discount'])){
			$_POST['subtotal_amount'] = $subtotal;
			$_POST['total_amount'] = $total_amount;
			$coupon_response = $this->custom_functions_model->getProductCouponCodeResult($_POST);
			
			if(isset($coupon_response['status']) && $coupon_response['status'] == 1){
				$coupon_code = (isset($_POST['coupon_code']) && !empty($_POST['coupon_code'])) ? $_POST['coupon_code'] : '';
				$coupon_amount = (isset($coupon_response['discount']) && !empty($coupon_response['discount'])) ? $coupon_response['discount'] : 0;
				$coupon_id = (isset($coupon_response['coupon_id']) && !empty($coupon_response['coupon_id'])) ? $coupon_response['coupon_id'] : 0;
			}
		}
		
		$total_amount = $total_amount - $coupon_amount;
		
		if(isset($_POST['amount']) && !empty($_POST['amount']) && (int)$total_amount == (int)$_POST['amount']){
			
			$result['is_same_amount'] = 1;
			$result['cart']['items'] = $cart_items;
			$result['cart']['product_amount'] = $this->custom_functions_model->price_number_format($product_amount);
			$result['cart']['tax'] = $this->custom_functions_model->price_number_format($tax_amount);
			$result['cart']['tax_percent'] = $tax_percent;
			$result['cart']['subtotal'] = $this->custom_functions_model->price_number_format($subtotal);
			$result['cart']['coupon_code'] = $coupon_code;
			$result['cart']['coupon_amount'] = $coupon_amount;
			$result['cart']['coupon_id'] = $coupon_id;
			$result['cart']['shipping_amount'] = $this->custom_functions_model->price_number_format($shipping_amount);
			$result['cart']['credit_card_fees_amount'] = $this->custom_functions_model->price_number_format($credit_card_total_fees);
			$result['cart']['total'] = $this->custom_functions_model->price_number_format($total_amount);
		}else{
			$this->load->model('trial_model');
			
			$errors['error'] = 'amount not matched..';
			$errors['backend amount'] = $site_currency_type.$total_amount; 
			$errors['frontend amount'] = isset($_POST['amount']) ? $site_currency_type.$_POST['amount'] : '';
			
			$this->trial_model->saveSpamLeads($_POST, $errors);
			
			$this->query_model->redirectSpamOrder();
		}
		
		return $result;
		
	}
	
	
	public function updatePaymentStatus($paymentResponse){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		if(!empty($paymentResponse)){
			if(isset($paymentResponse['res'])){
				if($paymentResponse['res'] == 1){
					
					$updateOrderData = array();
					$updateOrderData['transaction_id'] = $paymentResponse['transaction_id'];
					$updateOrderData['status'] = 'confirmed';
					$updateOrderData['is_delete'] = 0;
					$updateOrderData['is_payment_response'] = 1;
					$updateOrderData['trans_status'] = $paymentResponse['status'];
					$updateOrderData['updated_at'] = date('Y-m-d H:i:s');
					
					$this->query_model->updateData('tbl_product_orders', 'order_unique_id', $paymentResponse['order_unique_id'], $updateOrderData);
					
					/*** SNED MAIL & SMS **********/
					
					$this->updateProductQty($paymentResponse);
					$this->generateOrderPdf($paymentResponse);
					$this->sendOrderMailAndSMS($paymentResponse);
					
					
				}elseif($paymentResponse['res'] == 2){
					$updateOrderData = array();
					//$updateOrderData['transaction_id'] = $paymentResponse['transaction_id'];
					$updateOrderData['status'] = 'failed';
					$updateOrderData['is_delete'] = 0;
					$updateOrderData['is_payment_response'] = 2;
					$updateOrderData['trans_status'] = 'failed';
					$updateOrderData['payment_fail_reason'] = $paymentResponse['message'];
					$updateOrderData['updated_at'] = date('Y-m-d H:i:s');
					
					$this->query_model->updateData('tbl_product_orders', 'order_unique_id', $paymentResponse['order_unique_id'], $updateOrderData);
					
				}
			}
		}
		
		//echo '<pre>paymentResponse'; print_r($paymentResponse); die;
	}
	
	
public function order_thankyou(){
	
	$paymentResponse = $this->session->userdata('paymentResponseSession');
	
	if(isset($paymentResponse['order_unique_id']) && !empty($paymentResponse['order_unique_id'])){
		
		$order_unique_id = $paymentResponse['order_unique_id'];
		
		$order_detail = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$order_unique_id);
		
		$page_type = ($paymentResponse['res'] == 1) ? 'product_success' : 'product_failed';
		
		$thankyoupage = $this->query_model->getbySpecific('tbl_form_thankyou_pages', 'page_type', $page_type);
		
		
		$results = array();
		$results['result'] = ($paymentResponse['res'] == 1) ? 1 : 0;
		$results['error_msg'] = $paymentResponse['message'];
		$results['thankyou_msg'] = !empty($thankyoupage) ? $thankyoupage[0]->description : '';
		
		if($_SERVER['HTTP_HOST'] != "localhost"){
			
			//$this->session->unset_userdata('cart');
			//$this->session->unset_userdata('paymentResponseSession');
		}
		
		//$this->load->view("upsell_thankyou_page", $results);
		
		$front_layout_type = $this->query_model->site_front_layout_type();
		$results['front_layout_type'] = $front_layout_type;
		if($front_layout_type == "new_layout_v1"){
			$this->load->view('layouts/'.$front_layout_type.'/upsell_thankyou_page', $results);
		}else{
			$this->load->view('upsell_thankyou_page', $results);
		}
		
		
		
	}
	
}


public function sendOrderMailAndSMS($response){
	
	if(isset($response['res']) && $response['res'] == 1 && isset($response['order_unique_id']) && $response['order_unique_id']){
		$order_unique_id = $response['order_unique_id'];
		
		$this->db->where('is_delete',0);
		$this->db->select(array('id','order_unique_id','name','email','phone'));
		$order = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$order_unique_id);
		
		if(!empty($order)){
			$order = $order[0];
			
			/**** SEND EMAIL *****/
			if(!empty($order->email)){
				
				$this->load->model("elastic_mail_model");
				$this->load->model("local_mail_model");
				
				/**** sending client email ****/
				$requestData = array(
									'order_id' => $order->id,
									'order_unique_id' => $order_unique_id,
									'template_type' => 'user_order_confirmation'
								);
				
				$request_result = $this->elastic_mail_model->requestSparkPostApi('send_product_order_mail',$requestData);
				
				
				/**** sending admin email ****/
				$extraContentArr  = array();
				$this->local_mail_model->sendProductOrderMailToAdmin('send_product_order_mail','admin_order_confirmation',$order->id,$extraContentArr);
				
			}
			
			/**** SEND SMS *****/
			$this->custom_functions_model->sendProductOrderSMS($order);
			
		}
		
	}
}


public function updateProductQty($response){
	
	if(isset($response['res']) && $response['res'] == 1 && isset($response['order_unique_id']) && $response['order_unique_id']){
		$order_unique_id = $response['order_unique_id'];
		
		$this->db->where('is_delete',0);
		$this->db->select(array('id','order_unique_id'));
		$order = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$order_unique_id);
		
		if(!empty($order)){
			
			$order = $order[0];
			
			$this->db->select(array('product_id','qty','is_varible_product','variant_id'));
			$order_items = $this->query_model->getBySpecific('tbl_product_order_items','order_id',$order->id);
			
			if(!empty($order_items)){
				foreach($order_items as $item){
					
					$this->db->select(array('id','qty'));
					$product_detail = $this->query_model->getBySpecific('tbl_products','id',$item->product_id);
					
					if(!empty($product_detail)){
						if($item->is_varible_product == 1){
							
							$this->db->select(array('id','qty'));
							$this->db->where('product_id',$item->product_id);
							$productVariantDetail = $this->query_model->getBySpecific('tbl_product_variants','id',$item->variant_id);
							
							if(!empty($productVariantDetail)){
								$new_Qty = $productVariantDetail[0]->qty - $item->qty;
								
								$updateProductVariantData = array();
								$updateProductVariantData['qty'] = $new_Qty;
						
								$this->query_model->updateData('tbl_product_variants', 'id', $item->variant_id, $updateProductVariantData);
							}
						}else{
							$new_Qty = $product_detail[0]->qty - $item->qty;
							
							$updateProductData = array();
							$updateProductData['qty'] = $new_Qty;
					
							$this->query_model->updateData('tbl_products', 'id', $item->product_id, $updateProductData);
							
						}
					}
				}
			}
			
		}
	}
}

public function generateOrderPdf($response){
	
	if(isset($response['res']) && $response['res'] == 1 && isset($response['order_unique_id']) && $response['order_unique_id']){
		
		$order_unique_id = $response['order_unique_id'];
		
		$invoice_full_html = $this->custom_functions_model->getOrderInvoiceHtml($order_unique_id);
		
		$pdf_name = 'order-'.$order_unique_id;
				
		ob_end_clean();
		
		require 'vendor/mpdf/autoload.php';

		$mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8','autoLangToFont' => false]);
		
		$mpdf->debug = false;
	
		$mpdf->SetHTMLHeader('');

		$mpdf->SetHTMLFooter('');
		
		$mpdf->SetDisplayMode('fullpage');
		//$mpdf->SetAutoFont('');
		
		$stylesheet  = '';
		$stylesheet .= $this->curl_get_file_contents(base_url().'css/v5/bootstrap.min.css');
		
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->WriteHTML($invoice_full_html, 2);
		
		$mpdf->Output('upload/invoices/'.$pdf_name.'.pdf','F');
		
		$pdf_url = base_url().'upload/invoices/'.$pdf_name.'.pdf';
		$pdf_file_path = 'upload/invoices/'.$pdf_name.'.pdf';
		
		
		if(file_exists($pdf_file_path)){
			//$pdfLink = $pdf_url;
			
			$updateOrderData = array();
			$updateOrderData['invoice_pdf_name'] = $pdf_name;

			$this->query_model->updateData('tbl_product_orders', 'order_unique_id', $order_unique_id, $updateOrderData);
			
		} 
		
		
	}
}


public function curl_get_file_contents($URL){
    $c = curl_init();
    curl_setopt($c, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($c, CURLOPT_SSL_VERIFYHOST, FALSE);
    curl_setopt($c, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($c, CURLOPT_URL, $URL);
    $contents = curl_exec($c);
    curl_close($c);

    if ($contents) return $contents;
    else return FALSE;
}



}


