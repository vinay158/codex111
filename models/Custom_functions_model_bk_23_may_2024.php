<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Custom_functions_model extends CI_Model{
	
	public function saveLeadTransferData($order_id = ""){
		
		if(!empty($order_id)){
			
			$this->db->where('id',1);
			$multi_location =  $this->query_model->getbyTable('tblconfigcalendar');
			
			$this->db->select('type_lead_transfer');
			$elastic_email_api = $this->query_model->getBySpecific('tbl_elastic_mail','id',1);
			
			if($multi_location[0]->field_value == 1){
				if(!empty($elastic_email_api) && $elastic_email_api[0]->type_lead_transfer == 1){
					
					$this->db->select('location_id');
					$order_location_detail = $this->query_model->getBySpecific('tblorders','id',$order_id);
					
					$selected_location_id = (isset($order_location_detail[0]->location_id) && !empty($order_location_detail[0]->location_id)) ? $order_location_detail[0]->location_id : '';
					
					if(!empty($selected_location_id) && !empty($order_location_detail)){
						
						$lead_transfer_url = $this->query_model->getBySpecific('tbl_lead_transfer_urls','location_id',$selected_location_id);
						
						if(!empty($lead_transfer_url) && !empty($lead_transfer_url[0]->location_site_url)){
							
							$this->sendLeadDataPostRequest($lead_transfer_url[0]->location_site_url, $order_id);
							
						}
					}
				}
			}
			
			
		}
		
		//die('passed record');
	}
	
	
	public function sendLeadDataPostRequest($location_site_url, $order_id){
		
		if(!empty($location_site_url) && !empty($order_id)){
			
			$order_detail = $this->query_model->getBySpecific('tblorders','id',$order_id);
			
			if(!empty($order_detail)){
				
				
				$program_name = "";
				if(isset($order_detail[0]->program_id) && !empty($order_detail[0]->program_id)){
					
					$this->db->select(array('id','program'));
					$program_detail = $this->query_model->getBySpecific('tblprogram','id',$order_detail[0]->program_id);
					
					if(!empty($program_detail) && !empty($program_detail[0]->program)){
						$program_name = trim($program_detail[0]->program);
					}
				}
				
				//unset order id for save new record
				unset($order_detail[0]->id);
				
				$order_detail[0]->location_id = NULL;
				$order_detail[0]->program_id = NULL;
				$order_detail[0]->program_name = $program_name;
				
				$jsonData = json_encode($order_detail[0]);
				
				$endpoint_url = rtrim($location_site_url, '/').'/webhook/save_transferd_lead';
				
				$curl = curl_init();
				
				curl_setopt_array($curl, array(
				  CURLOPT_URL => $endpoint_url,
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => '',
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 0,
				  CURLOPT_FOLLOWLOCATION => true,
				  CURLOPT_SSL_VERIFYHOST => FALSE,
				  CURLOPT_SSL_VERIFYPEER => FALSE,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => 'POST',
				  CURLOPT_POSTFIELDS => $jsonData,
				  CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json'
				  ),
				));

				$response = curl_exec($curl);

				curl_close($curl);
				
				if(!empty($response)){
					//echo '<pre>response'; print_r(json_decode($response)); 
				}
				//die('sadfadsf');
			}
			
		}
	}
	
	
public function get_product_attribute_values($attribute_id = ""){
	$result = array();
	if(!empty($attribute_id)){
		
		$this->db->order_by('pos','ASC');
		$this->db->select(array('id','title'));
		$this->db->where('attribute_id',$attribute_id);
		$product_attributes_values = $this->query_model->getBySpecific('tbl_product_attribute_values','published',1); 
		
		
		if(!empty($product_attributes_values)){
			foreach($product_attributes_values as $product_attributes_value){
				$result[$product_attributes_value->id] = $product_attributes_value->title;
			}
		}
	}
	
	return $result;
}


public function get_product_main_image($product_id = ""){
	$image_url = "";
	if(!empty($product_id)){
		
		$this->db->select('image');
		$this->db->where('main_image',1);
		$product_image = $this->query_model->getBySpecific('tbl_product_images','product_id',$product_id);
		
		if(!empty($product_image)){
			$image_url = base_url().'upload/products/thumb/'.$product_image[0]->image;
		}
	}
	
	return $image_url;
}


public function get_total_products_by_cat_id($category_id = ""){
	$total_products = 0;
	
	if(!empty($category_id)){
		$this->db->where('category_id',$category_id);
		$this->db->where('published',1);
		$result = $this->db->get('tbl_products')->num_rows();
		
		$total_products = $result;
	}
	return $total_products;
}


public function getProductPriceHtml($product_id = ""){
	$result = array();
	
	if(!empty($product_id)){
		
		$this->db->where('published',1);
		$this->db->select(array('is_varible_product','price','tax'));
		$product = $this->query_model->getBySpecific('tbl_products','id',$product_id);
		
		if(!empty($product)){
			
			$result['is_varible_product'] = $product[0]->is_varible_product;
			if($product[0]->is_varible_product == 0){
				$result['price'] = $this->product_price_with_tax($product[0]->price,$product[0]->tax);
			}elseif($product[0]->is_varible_product == 1){
				$this->db->where('price != ',0);
				$this->db->limit(1);
				$this->db->select('price');
				$this->db->order_by('price','asc');
				$min_price = $this->query_model->getBySpecific('tbl_product_variants','product_id',$product_id);
				
				$min_price_value = !empty($min_price) ? $this->product_price_with_tax($min_price[0]->price,$product[0]->tax) : '';
				
				$this->db->where('price != ',0);
				$this->db->limit(1);
				$this->db->select('price');
				$this->db->order_by('price','desc');
				$max_price = $this->query_model->getBySpecific('tbl_product_variants','product_id',$product_id);
				
				$max_price_value = !empty($max_price) ? $this->product_price_with_tax($max_price[0]->price,$product[0]->tax) : '';
				
				if($min_price_value != $max_price_value){
					$result['min_price'] = $min_price_value;
					$result['max_price'] = $max_price_value;
				}else{
					$result['min_price'] = $min_price_value;
				}
			}
		}
		
		$price_html = "";
		if(isset($result['is_varible_product'])){
			if($result['is_varible_product'] == 1){
				if(isset($result['min_price']) && isset($result['max_price'])){
					$price_html = $this->query_model->getSiteCurrencyTypeForAdmin().$result['min_price'].' - '.$this->query_model->getSiteCurrencyTypeForAdmin().$result['max_price'];
				}else{
					$price_html = !empty($result['min_price']) ?  $this->query_model->getSiteCurrencyTypeForAdmin().$result['min_price'] : '';
				}
			}else{
				$price_html = !empty($result['price']) ? $this->query_model->getSiteCurrencyTypeForAdmin().$result['price'] : '';
			}
		}
		
		return $price_html;
	}
}



public function getProductDefaultPrice($product_id = ""){
	$result = array();
	
	if(!empty($product_id)){
		
		$this->db->where('published',1);
		$this->db->select(array('is_varible_product','price','tax'));
		$product = $this->query_model->getBySpecific('tbl_products','id',$product_id);
		
		if(!empty($product)){
			
			$result['is_varible_product'] = $product[0]->is_varible_product;
			
			if($product[0]->is_varible_product == 0){
				$result['min_price'] = $this->product_price_with_tax($product[0]->price,$product[0]->tax);
			}elseif($product[0]->is_varible_product == 1){
				$this->db->where('price != ',0);
				$this->db->limit(1);
				$this->db->select(array('id','price'));
				$this->db->order_by('price','asc');
				$min_price = $this->query_model->getBySpecific('tbl_product_variants','product_id',$product_id);
				
				$min_price_value = !empty($min_price) ? $this->product_price_with_tax($min_price[0]->price,$product[0]->tax) : '';
				
				$this->db->where('price != ',0);
				$this->db->limit(1);
				$this->db->select(array('id','price'));
				$this->db->order_by('price','desc');
				$max_price = $this->query_model->getBySpecific('tbl_product_variants','product_id',$product_id);
				
				$max_price_value = !empty($max_price) ? $this->product_price_with_tax($max_price[0]->price,$product[0]->tax) : '';
				
				if($min_price_value != $max_price_value){
					$result['min_price'] = $min_price_value;
					$result['max_price'] = $max_price_value;
					$result['varinat_id'] = $min_price[0]->id;
				}else{
					$result['min_price'] = $min_price_value;
				}
			}
		}
		
		
		return $result;
	}
}

public function getProductAttributeNames($attributes = ""){
	
	$attributeNamesArr = array();
	if(!empty($attributes)){
		$attributes = json_decode($attributes, true);
		if(!empty($attributes)){
			foreach($attributes as $attribute_id){
				
				$this->db->select(array('id','title'));
				$this->db->where('published',1);
				$attribute_detail = $this->query_model->getBySpecific('tbl_product_attributes','id',$attribute_id);
				
				if(!empty($attribute_detail)){
					$attributeNamesArr[$attribute_detail[0]->id] = $attribute_detail[0]->title;
				}
				
			}
		}
	}
	
	return $attributeNamesArr;
}

public function get_varinat_name_to_ids($product_attributes = ""){
	$variantNameArr = array();
	if(!empty($product_attributes)){
		foreach($product_attributes as $attribute_id => $attribute_value_id){
			$this->db->select(array('title'));
			$this->db->where('published',1);
			$attribute_detail = $this->query_model->getBySpecific('tbl_product_attributes','id',$attribute_id);
			
			$this->db->select(array('title'));
			$this->db->where('published',1);
			$attribute_value_detail = $this->query_model->getBySpecific('tbl_product_attribute_values','id',$attribute_value_id);
			
			if(!empty($attribute_detail) && !empty($attribute_value_detail)){
				$variantNameArr[] = ucfirst($attribute_detail[0]->title).'-'.ucfirst($attribute_value_detail[0]->title);
			}
		}
	}
	
	$variant_name = !empty($variantNameArr) ? implode(', ',$variantNameArr) : '';
	
	return $variant_name;
}

public function getProductVariants($product_id = "",$variant_id = ""){
	
	if(!empty($variant_id)){
		$this->db->where('id',$variant_id);
	}
	$product_vaiants = $this->query_model->getBySpecific('tbl_product_variants','product_id',$product_id);
	
	return $product_vaiants;
}

public function product_price_with_tax($price,$tax){
	
	$this->db->select(array('is_tax_apply','tax_type'));
	$tax_method = $this->query_model->getBySpecific('tbl_product_shipping_taxes','id',1);
	
	$product_price = $price;
	if(!empty($tax_method) && !empty($tax)){
		if($tax_method[0]->is_tax_apply == 1 && $tax_method[0]->tax_type == "tax_on_per_product"){
			$product_tax = ($product_price * $tax) / 100;
			$product_price = $product_price + $product_tax;
		}
	}
	
	$product_price = $this->price_number_format($product_price);
	
	return $product_price;
}

public function price_number_format($price){
	
	//$price = is_float($price) ? number_format($price,2) : $price;
	$price = number_format($price,2);
	
	return $price;
}

public function get_product_name_by_id($product_id = ""){
	$product_name = "";
	if(!empty($product_id)){
		$this->db->select('title');
		$product = $this->query_model->getBySpecific('tbl_products','id',$product_id);
		
		$product_name = !empty($product) ? ucfirst($product[0]->title) : '';
	}
	
	return $product_name;
}


public function get_product_slug_by_id($product_id = ""){
	$product_slug = "";
	
	if(!empty($product_id)){
		
		$this->db->select('slug');
		$product = $this->query_model->getBySpecific('tbl_products','id',$product_id);
		
		$product_slug = !empty($product) ? base_url().'product/'.$product[0]->slug : '';
	}
	
	return $product_slug;
}
	
public function get_product_basic_fields($product_id = ""){
	$result = array();
	
	if(!empty($product_id)){
		
		$this->db->select(array('title','slug'));
		$product = $this->query_model->getBySpecific('tbl_products','id',$product_id);
		
		$result['title'] = !empty($product) ? ucfirst($product[0]->title) : '';
		$result['url'] = !empty($product) ?  base_url().'product/'.$product[0]->slug : '';
		$result['main_image'] = $this->get_product_main_image($product_id);
		
		
	}
	
	return $result;
}


public function explodeVarintNames($variant_name = ""){
	$variantNamesArr = array();
	if(!empty($variant_name)){
		$variant_name_datas = explode(',',$variant_name);
		
		if(!empty($variant_name_datas)){
			$i = 1;
			foreach($variant_name_datas as $variant_data){
				$variant_data = explode('-',$variant_data);
				
				$variantNamesArr[$i]['attribute_name'] = $variant_data[0];
				$variantNamesArr[$i]['attribute_value'] = $variant_data[1];
				
				$i++;
			}
		}
	}
	
	return $variantNamesArr;
}


public function getProductCouponCodeResult(){
	
	$result = array('status' => 0, 'discount' => '','coupon_id' =>'');
	$is_updated_cart = (isset($_POST['is_updated_cart']) && !empty($_POST['is_updated_cart'])) ? $_POST['is_updated_cart'] : 0;
	if(isset($_POST['coupon_code']) && !empty($_POST['coupon_code'])){
		
		$total_amount = (isset($_POST['total_amount']) && !empty($_POST['total_amount'])) ? $_POST['total_amount'] : 0;
		$subtotal_amount = (isset($_POST['subtotal_amount']) && !empty($_POST['subtotal_amount'])) ? $_POST['subtotal_amount'] : 0;
			
			$this->db->where('published',1);
			$coupon = $this->query_model->getbySpecific("tbl_product_coupons",'title',$_POST['coupon_code']);
			
			$currentDate = date('Y-m-d'); 
					
			if(!empty($coupon) && !empty($total_amount) && !empty($subtotal_amount)){
				
				$is_user_can_apply_coupon = 0;
				if(!empty($coupon[0]->minimum_cart_amount)){
					if($coupon[0]->minimum_cart_amount <= $subtotal_amount){
						$is_user_can_apply_coupon = 1;
					}
				}
				
				if($is_user_can_apply_coupon == 1){
					
					if(!empty($coupon[0]->start_date) && $coupon[0]->start_date <= $currentDate && !empty($coupon[0]->end_date) && $coupon[0]->end_date >= $currentDate){
						
						
						$discountAmount = $coupon[0]->discount_amount;
						if($coupon[0]->discount_type == "percent"){
							
							$discountAmount = ($coupon[0]->discount_percent * $subtotal_amount) / 100;
							$discountAmount = number_format($discountAmount,2);
						}
						
						if($discountAmount <= $subtotal_amount){
							$result = array('status' => 1,'discount_type'=> $coupon[0]->discount_type,'discount_percent'=> $coupon[0]->discount_percent,  'discount' => $discountAmount,'coupon_id' =>$coupon[0]->id);
						}else{
							$result = array('status' => 4, 'discount' => '','coupon_id' =>'');
						}
						
					}else{
						$result = array('status' => 2, 'discount' => '','coupon_id' =>'');
					}
				}else{
					$result = array('status' => 4, 'discount' => '','coupon_id' =>'');
				}
			}
		
	}else{
		
		if($is_updated_cart == 1){
			$result = array('status' => 3, 'discount' => '','coupon_id' =>'');
		}
	}
	
	return $result;
}


public function get_state_name_by_id($state_id = ""){
	$state_name = "";
	if(!empty($state_id)){
		$this->db->select('name');
		$state = $this->query_model->getBySpecific('states_list','id',$state_id);
		
		$state_name = !empty($state) ? ucfirst($state[0]->name) : '';
	}
	
	return $state_name;
}

public function shopping_cart_is_active(){
	
	$this->db->select('is_shopping_cart');
	$shopping_cart = $this->query_model->getbySpecific('tbl_product_shipping_taxes', 'id', 1);
	
	return !empty($shopping_cart) ? $shopping_cart[0]->is_shopping_cart : 0;
}

public function getUserFirstAndLastNameByUsername($username = ""){
	$username = "dojo dev new user";
	$result = array();
	$result['first_name'] = $username;
	$result['last_name'] = '';
	
	if(!empty($username)){
		$username = explode(' ',$username);
		
		$result['first_name'] = isset($username[0]) ? $username[0] : '';
		unset($username[0]);
		$result['last_name'] = trim(implode(' ',$username));
		
	}
	
	return $result;
}

public function checkAnyPaymentGatewayIsActive(){
	$result = 0;
	
	$paymentDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
	
	if($paymentDetail[0]->authorize_net_payment == 1 || $paymentDetail[0]->braintree_payment == 1  || $paymentDetail[0]->stripe_payment == 1  || $paymentDetail[0]->stripe_ideal_payment == 1  || $paymentDetail[0]->paypal_payment == 1   || $paymentDetail[0]->gocardless_payment == 1 ) {
		
		$result = 1;
		
	}
	
	return $result;
}

public function getCountryCodeToCountryName($country_code = ""){
	$country_name = "";
	if(!empty($country_code)){
		$this->db->select('name');
		$country = $this->query_model->getBySpecific('countries_list','country_code',$country_code);
		
		$country_name = !empty($country) ? ucfirst($country[0]->name) : '';
	}
	
	return $country_name;
}

public function sendProductOrderSMS($order = "",$template_type=""){
	
	if(!empty($order->phone)){
		
		$this->send_order_user_sms($order,'user','user_order_confirmation');
	
	}
	
	$this->send_order_user_sms($order,'admin','admin_order_confirmation');
	
	
	
}

public function send_order_user_sms($order = "",$reciever_by = "user",$template_type){
	
	
	if(!empty($order)){
		
		$this->db->where('is_delete',0);
		$order = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$order->order_unique_id);
		$order = $order[0];
		
		$this->db->where('published',1);
		$this->db->where('type','sms');
		$twilio_sms_template = $this->query_model->getBySpecific('tbl_product_order_templates','template_type',$template_type);
		
		
		$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	
		if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1 && !empty($twilio_sms_template)){
			
			if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
				
				
				include_once './vendor/Twilio/autoload.php';
				include_once("./vendor/Twilio/Rest/Client.php");
				
				$sid    = $twilioChatApi[0]->sid; # test sid
				$token  = $twilioChatApi[0]->token;# test token
				
				$twilio = new Twilio\Rest\Client($sid, $token,$twilioChatApi[0]->api_server_url);
				
				$is_multi_location = $this->query_model->getBySpecific('tblconfigcalendar','id',1);
				
				$this->db->select('id');
				$mainLocationDetail = $this->query_model->getBySpecific('tblcontact','main_location',1);
				
				$selected_location_id = !empty($mainLocationDetail) ? $mainLocationDetail[0]->id : 0;
				$multi_twilio_result = $this->query_model->twilioSingleOrMultiLocation($selected_location_id);
				
				$phone_number = $order->phone;
				
				
				if($reciever_by == "admin"){
					
					$clientPhoneNumber = trim(str_replace(array("(",")"," ","-"),'',$multi_twilio_result['twilio_admin_phone_number']));
					
				}else{
					
					$clientPhoneNumber = trim(str_replace(array("(",")"," ","-"),'',$phone_number));
					
					$clientPhoneNumber = (substr($clientPhoneNumber, 0, 1) === '0') ? substr($clientPhoneNumber, 1) : $clientPhoneNumber;
					
					if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
						$clientPhoneNumber = str_replace($multi_twilio_result['country_phone_code'],'',$clientPhoneNumber);
						$clientPhoneNumber = $multi_twilio_result['country_phone_code'].$clientPhoneNumber;
					}else{ 
						$clientPhoneNumber = str_replace($twilioChatApi[0]->country_phone_code,'',$clientPhoneNumber);
						$clientPhoneNumber = $twilioChatApi[0]->country_phone_code.$clientPhoneNumber;
					}
					
				}
				
				
				$extraContentArr = array();
				$msg_body = $this->custom_functions_model->replaceOrderInfoKeywords($twilio_sms_template[0]->description, $order,$extraContentArr);
				
				
				try{
					
					$result = $twilio->messages->create(
									// Where to send a text message (your cell phone?)
									$clientPhoneNumber,
									array(
										'from' => $twilioChatApi[0]->from_phone_number,
										'body' => $msg_body
									)
								);
								
					
					if(isset($result->sid) && !empty($result->sid)){
						
						$insertData = array();
						$insertData['order_id'] = $order->id;
						$insertData['sent_id'] = $result->sid;
						$insertData['transaction_id'] = '';
						$insertData['type'] = 'sms';
						$insertData['order_status'] = $order->status;
						$insertData['user_type'] = $reciever_by;
						$insertData['template_type'] = $template_type;
						$insertData['created'] = date('Y-m-d H:i:s');
						
						$this->query_model->insertData('tbl_product_order_emails', $insertData);
					}
					
				}catch (Exception $e) {
					//echo 'Caught exception: ',  $e->getMessage(), "\n"; die;
				}
				
				
		
			}
		}
			
	}
	
}


public function replaceOrderInfoKeywords($data, $order = ""){
	
	$content = $data;
	
	if(!empty($order)){
		
			$this->db->select(array('title','sitelogo'));
			$site_setting = $this->query_model->getbyTable('tblsite');
			$site_title = $site_setting[0]->title;
			$site_logo = '<img src="'.base_url().$site_setting[0]->sitelogo.'" style="width: 100px;">';
			
			$metaVaribles = $this->query_model->getByTable('tblmetavariable');
			$meta_varibles = $metaVaribles[0];
			
			$site_url = !empty($meta_varibles->url) ? rtrim($meta_varibles->url,'/') : '';
		
			$this->db->select(array('fb','email','instagram','youtube','yelp','google_reviews','from_email','replyto_email'));
			$site_setting = $this->query_model->getbyTable("tblsite");
			//echo '<pre>site_setting'; print_r($site_setting); die;
			$school_facebook_url = $site_setting[0]->fb;
			$school_email_address = $site_setting[0]->email;
			
			$is_multi_social_icon = $this->query_model->getBySpecific('tblconfigcalendar','id',9);
			$is_multi_location = $this->query_model->getBySpecific('tblconfigcalendar','id',1);
			
			$locationData = array();
			$locationData['SITE_TITLE'] = $site_title;
			$locationData['SCHOOL_OWNER_NAME'] = !empty($meta_varibles->meta_school_owner_name) ? $meta_varibles->meta_school_owner_name : ' ';
			$locationData['SCHOOL_URL'] = $site_url;
			$locationData['SCHOOL_LOCATION_FACEBOOK_URL'] = !empty($site_setting[0]->fb) ? $site_setting[0]->fb : ' ';
			$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'] = !empty($site_setting[0]->instagram) ? $site_setting[0]->instagram : ' ';
			$locationData['SCHOOL_LOCATION_YOUTUBE_URL'] = !empty($site_setting[0]->youtube) ? $site_setting[0]->youtube : ' ';
			$locationData['SCHOOL_LOCATION_YELP_URL'] = !empty($site_setting[0]->yelp) ? $site_setting[0]->yelp : ' ';
			$locationData['SCHOOL_MASTER_INSTRUCTOR'] = !empty($meta_varibles->main_instructor) ? $meta_varibles->main_instructor : ' ';
			
			$this->db->select('id');
			$mainLocationDetail = $this->query_model->getBySpecific('tblcontact','main_location',1);
			
			$selected_location_id = !empty($mainLocationDetail) ? $mainLocationDetail[0]->id : 0;
			$is_multi_record_exit = 0;
			if($is_multi_location[0]->field_value == 1){
				
				$this->db->select(array('id','name','address','suite','city','state','zip','phone','email','fb','instagram','youtube','yelp','google_reviews','main_instructor','nylas_calendar_school_owner_name'));
				$location_detail = $this->query_model->getBySpecific('tblcontact','id',$selected_location_id);
				
				if(!empty($location_detail)){
					
					$is_multi_record_exit = 1;
					
					$locationData['SCHOOL_LOCATION_NAME'] = !empty($location_detail[0]->name) ? $location_detail[0]->name : ' ';
					$locationData['SCHOOL_LOCATION_PHONE_NUMBER'] = !empty($location_detail[0]->phone) ? $location_detail[0]->phone : ' ';
					$locationData['SCHOOL_LOCATION_EMAIL'] = !empty($location_detail[0]->email) ? $location_detail[0]->email : ' ';
					$locationData['SCHOOL_LOCATION_ADDRESS'] = !empty($location_detail[0]->address) ? $location_detail[0]->address :' ';
					$locationData['SCHOOL_LOCATION_SUITE'] = !empty($location_detail[0]->suite) ? $location_detail[0]->suite : ' ';
					$locationData['SCHOOL_LOCATION_CITY'] = !empty($location_detail[0]->city) ? $location_detail[0]->city : ' ';
					$locationData['SCHOOL_LOCATION_STATE'] = !empty($location_detail[0]->state) ? $location_detail[0]->state : ' ';
					$locationData['SCHOOL_LOCATION_ZIP_CODE'] = !empty($location_detail[0]->zip) ? $location_detail[0]->zip : ' ';
					$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'] = !empty($location_detail[0]->main_instructor) ? $location_detail[0]->main_instructor : $meta_varibles->main_instructor;
					$locationData['SCHOOL_OWNER_NAME'] = !empty($location_detail[0]->nylas_calendar_school_owner_name) ? $location_detail[0]->nylas_calendar_school_owner_name : $meta_varibles->meta_school_owner_name;
					
					if($is_multi_social_icon[0]->field_value == 1){
						
						//$locationData['SCHOOL_LOCATION_GOOGLE_REVIEWS_URL'] = $location_detail[0]->google_reviews;
						$locationData['SCHOOL_LOCATION_FACEBOOK_URL'] = !empty($location_detail[0]->fb) ? $location_detail[0]->fb : ' ';
						$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'] = !empty($location_detail[0]->instagram) ? $location_detail[0]->instagram : ' ';
						$locationData['SCHOOL_LOCATION_YOUTUBE_URL'] = !empty($location_detail[0]->youtube) ? $location_detail[0]->youtube : ' ';
						$locationData['SCHOOL_LOCATION_YELP_URL'] = !empty($location_detail[0]->yelp) ? $location_detail[0]->yelp : ' ';
						
					}
				}
			}
			
			if($is_multi_record_exit == 0){
				
				$locationData['SCHOOL_LOCATION_NAME'] = !empty($meta_varibles->meta_school_name) ? $meta_varibles->meta_school_name : ' ';
				$locationData['SCHOOL_LOCATION_PHONE_NUMBER'] = !empty($meta_varibles->phone) ? $meta_varibles->phone : ' ';
				$locationData['SCHOOL_LOCATION_EMAIL'] = $school_email_address;
				$locationData['SCHOOL_LOCATION_ADDRESS'] = ' ';
				$locationData['SCHOOL_LOCATION_SUITE'] = !empty($meta_varibles->suite) ? $meta_varibles->suite : ' ';
				$locationData['SCHOOL_LOCATION_CITY'] = !empty($meta_varibles->meta_city) ? $meta_varibles->meta_city : ' ';
				$locationData['SCHOOL_LOCATION_STATE'] = !empty($meta_varibles->meta_state) ? $meta_varibles->meta_state : ' ';
				$locationData['SCHOOL_LOCATION_ZIP_CODE'] = !empty($meta_varibles->zip) ? $meta_varibles->zip : ' ';
				$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'] = !empty($meta_varibles->main_instructor) ? $meta_varibles->main_instructor : ' ';
			}
			
			
		
			$order_date = date('m-d-Y H:i A', strtotime($order->created));
			
			$total_amount = $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->total_amount);
			
			$order_info_html = $this->getOrderInfoHtmlByOrderID($order);
			$country_name = $this->getCountryCodeToCountryName($order->country);
			$order_pdf_link = $this->custom_functions_model->getOrderInvoicePdfUrl($order->invoice_pdf_name);
			
			$user_first_name = explode(' ',$order->name);
			$user_first_name = (isset($user_first_name[0]) && !empty($user_first_name[0])) ? ucfirst($user_first_name[0]) : '';
			
			
			$product_name_text = "";
			$this->db->select(array('product_name'));
			$order_items = $this->query_model->getBySpecific('tbl_product_order_items','order_id',$order->id);
			if(!empty($order_items)){
				$total_item = count($order_items);
				$product_name_text .= $order_items[0]->product_name;
				$other_text = ($total_item > 2) ? 'products' : 'product';
				$product_name_text .= ($total_item > 1) ? ' (+ '.($total_item - 1).' '.$other_text.')' : '';
			}
			
			
			$content = str_replace(
							array('{FIRSTNAME}', '{FULL_NAME}', '{EMAIL}', '{PHONE}', '{ADDRESS}', '{CITY}', '{STATE}', '{ZIP_CODE}','{COUNTRY}','{ORDER_NUMBER}', '{ORDER_DATE}', '{ORDER_TOTAL}', '{ORDER_STATUS}', '{ORDER_PAYMENT_STATUS}', '{ORDER_INFO}', '{ORDER_PDF_LINK}','{SITE_TITLE}','{SCHOOL_OWNER_NAME}','{SCHOOL_MASTER_INSTRUCTOR}','{SCHOOL_URL}','{SCHOOL_LOCATION_NAME}','{SCHOOL_LOCATION_PHONE_NUMBER}','{SCHOOL_LOCATION_EMAIL}','{SCHOOL_LOCATION_ADDRESS}','{SCHOOL_LOCATION_SUITE}','{SCHOOL_LOCATION_CITY}','{SCHOOL_LOCATION_STATE}','{SCHOOL_LOCATION_ZIP_CODE}','{SCHOOL_LOCATION_FACEBOOK_URL}','{SCHOOL_LOCATION_INSTAGRAM_URL}','{SCHOOL_LOCATION_YOUTUBE_URL}','{SCHOOL_LOCATION_YELP_URL}','{SCHOOL_LOCATION_MASTER_INSTRUCTOR}','{MAIN_INSTRUCTOR}','#SITE_LOGO','#URL_SCHOOL','#FIRSTNAME', '#FULL_NAME', '#EMAIL', '#PHONE', '#ADDRESS', '#CITY', '#STATE', '#ZIP_CODE','#COUNTRY','#ORDER_NUMBER', '#ORDER_DATE', '#ORDER_TOTAL', '#ORDER_STATUS', '#ORDER_PAYMENT_STATUS', '#ORDER_INFO', '#ORDER_PDF_LINK','#SITE_TITLE','#SCHOOL_OWNER_NAME','#SCHOOL_MASTER_INSTRUCTOR','#SCHOOL_URL','#SCHOOL_LOCATION_NAME','#SCHOOL_LOCATION_PHONE_NUMBER','#SCHOOL_LOCATION_EMAIL','#SCHOOL_LOCATION_ADDRESS','#SCHOOL_LOCATION_SUITE','#SCHOOL_LOCATION_CITY','#SCHOOL_LOCATION_STATE','#SCHOOL_LOCATION_ZIP_CODE','#SCHOOL_LOCATION_FACEBOOK_URL','#SCHOOL_LOCATION_INSTAGRAM_URL','#SCHOOL_LOCATION_YOUTUBE_URL','#SCHOOL_LOCATION_YELP_URL','#SCHOOL_LOCATION_MASTER_INSTRUCTOR','#MAIN_INSTRUCTOR','#ORDER_PRODUCT_NAMES'),
							array($user_first_name,$order->name,$order->email,$order->phone,$order->address,$order->city,$order->state,$order->zip,$country_name,$order->order_unique_id,$order_date,$total_amount,ucfirst($order->status),ucfirst($order->trans_status),$order_info_html,$order_pdf_link,$locationData['SITE_TITLE'],$locationData['SCHOOL_OWNER_NAME'],$locationData['SCHOOL_MASTER_INSTRUCTOR'],$locationData['SCHOOL_URL'],$locationData['SCHOOL_LOCATION_NAME'],$locationData['SCHOOL_LOCATION_PHONE_NUMBER'],$locationData['SCHOOL_LOCATION_EMAIL'],$locationData['SCHOOL_LOCATION_ADDRESS'],$locationData['SCHOOL_LOCATION_SUITE'],$locationData['SCHOOL_LOCATION_CITY'],$locationData['SCHOOL_LOCATION_STATE'],$locationData['SCHOOL_LOCATION_ZIP_CODE'],$locationData['SCHOOL_LOCATION_FACEBOOK_URL'],$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'],$locationData['SCHOOL_LOCATION_YOUTUBE_URL'],$locationData['SCHOOL_LOCATION_YELP_URL'],$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],$site_logo,$site_url,$user_first_name,$order->name,$order->email,$order->phone,$order->address,$order->city,$order->state,$order->zip,$country_name,$order->order_unique_id,$order_date,$total_amount,ucfirst($order->status),ucfirst($order->trans_status),$order_info_html,$order_pdf_link,$locationData['SITE_TITLE'],$locationData['SCHOOL_OWNER_NAME'],$locationData['SCHOOL_MASTER_INSTRUCTOR'],$locationData['SCHOOL_URL'],$locationData['SCHOOL_LOCATION_NAME'],$locationData['SCHOOL_LOCATION_PHONE_NUMBER'],$locationData['SCHOOL_LOCATION_EMAIL'],$locationData['SCHOOL_LOCATION_ADDRESS'],$locationData['SCHOOL_LOCATION_SUITE'],$locationData['SCHOOL_LOCATION_CITY'],$locationData['SCHOOL_LOCATION_STATE'],$locationData['SCHOOL_LOCATION_ZIP_CODE'],$locationData['SCHOOL_LOCATION_FACEBOOK_URL'],$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'],$locationData['SCHOOL_LOCATION_YOUTUBE_URL'],$locationData['SCHOOL_LOCATION_YELP_URL'],$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],$product_name_text), 
							$content
							);
		
		
		
		return $content;
		
	}
}

public function getOrderInfoHtmlByOrderID($order){
	
	$order_info_html = "";
			
		$order_items = $this->query_model->getBySpecific('tbl_product_order_items','order_id',$order->id);
		if(!empty($order_items)){
			
			$order_info_html .= '<table style="width: 100%;border-spacing: 0;">
				<thead style="background: #F9FAFC !important;">
					<tr style="text-transform: uppercase;">
						<td style="padding: 15px 0; border-block:1px solid #D7DAE0;width: 120px;text-align: center;"></td>
						<td style="padding: 15px 0; border-block:1px solid #D7DAE0;">Product</td>
						<td style="padding: 15px 0; border-block:1px solid #D7DAE0;">Attributes</td>
						<td style="padding: 15px 0; border-block:1px solid #D7DAE0; width: 80px;">Qty</td>
						<td style="padding: 15px 0; border-block:1px solid #D7DAE0; text-align: end; width: 120px;">Unit Price</td>
						<td style="padding: 15px 15px; border-block:1px solid #D7DAE0; text-align: end; width: 120px;">Amount</td>
					</tr>
				</thead>
				<tbody>';
				
			foreach($order_items as $product_key => $item){ 
			
				$productInfo = $this->custom_functions_model->get_product_basic_fields($item->product_id);
				
				$variantNameInfo = (isset($item->variant_name)) ? $this->custom_functions_model->explodeVarintNames($item->variant_name) : '';
				
				$order_info_html .= '<tr>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important;">
						<p style="font-weight: 700; color: #1A1C21;text-align: center;"><a href="'.$productInfo['url'].'" target="_blank" style="color:#1A1C21;text-decoration: none;"><img src="'.$productInfo['main_image'].'" alt="'.$productInfo['title'].'" style="width:80px"></a></p>
						</td>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important;">
						<p style="font-weight: 700; color: #1A1C21;"><a href="'.$productInfo['url'].'" target="_blank" style="color:#1A1C21;text-decoration: none;">'.$item->product_name.'</a></p>

						</td>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important;">';
					
					if(!empty($variantNameInfo)){ 
							//$order_info_html .= '<ul class="attribute_information" style="list-style:none; padding-left:10px">';
						 foreach($variantNameInfo as $key => $variant_info){
							$order_info_html .= '<p><b>'.$variant_info['attribute_name'].': </b>'.$variant_info['attribute_value'].'</p>';
						 }
						//$order_info_html .= '</ul>';
					 } 					
					
					$order_info_html .= '</td>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important;">
						<p style="font-weight: 700; color: #1A1C21;">'.$item->qty.'</p>
						</td>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important; text-align: end;">
						<p style="font-weight: 700; color: #1A1C21;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item->product_price).'</p>
						</td>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important; text-align: end;">
						<p style="font-weight: 700; color: #1A1C21;padding-right: 15px;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item->product_total_amount).'</p>
						</td>
					</tr>';
				}	
				
				$order_info_html .= '</tbody>
				<tfoot>
					<tr>
						<td style="padding: 12px 0;">&nbsp;</td>
						<td colspan="2" style="padding: 12px 0;">&nbsp;</td>
						<td colspan="3" style="">
						<table style="width: 100%;border-spacing: 0;">
							<tbody>';
							
				
				//$subtotal_amount = (!empty($order->tax_amount) && $order->tax_amount > 0) ? $order->product_amount+$order->tax_amount :  $order->product_amount;
				
				$order_info_html .= '<tr>
									<th style="padding: 12px 0;text-align: start; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">Subtotal</th>
									<td style="padding: 12px 0;text-align: end; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->product_amount).'</td>
								</tr>';
								
				if(!empty($order->tax_amount) && $order->tax_amount > 0){ 
						$order_info_html .= '<tr>
							<th style="padding: 12px 0;text-align: start; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">Tax ('.$this->custom_functions_model->get_order_tax_percent_value($order->tax_percent).'%)</th>
							<td style="padding: 12px 0;text-align: end; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->tax_amount).'</td>
						</tr>';
				}
					
						
						if(!empty($order->coupon_amount) && $order->coupon_amount > 0){
								$order_info_html .= '<tr>
									<th style="padding: 12px 0;text-align: start; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">Coupon Discount</th>
									<td style="padding: 12px 0;text-align: end; color:#50C878;border-bottom: 1px solid #D7DAE0 !important;">-'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->coupon_amount).'</td>
								</tr>';
						}
						
						///if(!empty($order->shipping_amount) && $order->shipping_amount > 0){
							
						$shipping_amount = ($order->shipping_amount > 0) ? $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->shipping_amount) : 'Free';
						
							$order_info_html .= '<tr>
									<th style="padding: 12px 0;text-align: start; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">Shipping</th>
									<td style="padding: 12px 0;text-align: end; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">'.$shipping_amount.'</td>
								</tr>';
						//}		
							
						$order_info_html .= '</tbody>
							<tfoot>
								<tr>
									<th style="padding: 12px 0 30px 0;text-align: start; color: #1A1C21;font-size: 20px;">Total</th>
									<th style="padding: 12px 0 30px 0;text-align: end; color: #1A1C21;font-size: 20px;"><b>'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->total_amount).'</b></th>
								</tr>
							</tfoot>
						</table>
						</td>
					</tr>
				</tfoot>
			</table>'; 
			
			
		}
		
	return $order_info_html;
}


public function getOrderInvoiceHtml($order_unique_id = ""){
	
	$order_html = "";
	
	$this->db->where('is_delete',0);
	//$this->db->select(array('id','order_unique_id','name','email','phone'));
	$order = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$order_unique_id);
	
	if(!empty($order)){
		$order = $order[0];
		
		$order_item_table_html = $this->getOrderItemHtmlForPdf($order);
		
		$order_html_data ='<table width="100%">
		<tbody>
			<tr>
				<td width="40%">
					<p>#SITE_LOGO<p>
					
				</td>
				<td width="20%"></td>
				<td align="right" width="40%">
					<h3 style="font-weight:bold;">INVOICE</h4>
					<h4 style="">{SITE_TITLE}</h4>

					<p >{SCHOOL_LOCATION_EMAIL}</p>

					<p>{SCHOOL_LOCATION_PHONE_NUMBER}</p>
				</td>
			</tr>
		</tbody>
	</table>
	<br/>
	<br/>
	
	
	<table align="left">
	<tr >
	<td>
	<table align="left">
		<tbody>
			<tr>
				<td width="40%">
					<p style="font-weight:bold; font-size:16px">Billng To / Ship To</p>
					<p style="font-size:12px;text-transform:capitalize">{FULL_NAME}</p>
					<p style="font-size:11px">{ADDRESS},</p>
					<p style="font-size:11px">{CITY}, {STATE}, {ZIP_CODE}</p>
					<p style="font-size:11px">{COUNTRY}</p>
					<p style="font-size:11px">Tel No: {PHONE}</p>
					<p style="font-size:11px">Email: {EMAIL}</p>
				</td>
				
			</tr>
		</tbody>
	</table>
	</td>
	<td>
	<table align="right" style="font-size:12px">
		<tbody>
			<tr>
				<td align="left"  width="40%" style="font-weight:bold;padding-bottom:5px">Order No.</td>
				<td align="right"  width="60%" style="padding-bottom:5px">{ORDER_NUMBER}</td>
			</tr>
			<tr>
				<td align="left"  width="40%" style="font-weight:bold;padding-bottom:5px">Order date</td>
				<td align="right"  width="60%" style="padding-bottom:5px">{ORDER_DATE}</td>
			</tr>
		</tbody>
	</table>
	</td>
	</tr>
	</table>
	<br/><br/>
	';
	
	$order_html_data .= $order_item_table_html;
		
		$extraContentArr = array();
		$order_html = $this->custom_functions_model->replaceOrderInfoKeywords($order_html_data, $order,$extraContentArr);
		
		return $order_html;

		}
	}


public function getOrderItemHtmlForPdf($order){
	
	$order_info_html = "";
			
		$order_items = $this->query_model->getBySpecific('tbl_product_order_items','order_id',$order->id);
		if(!empty($order_items)){
			
			$order_info_html .= '<table width="100%" border="1">
									<tbody><tr>
										<th width="100px" style="padding: 10px; background-color: #F9FAFC1F;"></th>
										<th width="200px"  style="padding: 10px; background-color: #F9FAFC1F;">Product</th>
										<th  width="200px" style="padding: 10px; background-color: #F9FAFC1F;">Attributes</th>
										<th align="center" width="100px" style="padding: 10px; background-color: #F9FAFC1F;">QTY</th>
										<th align="right" width="100px" style="padding: 10px; background-color: #F9FAFC1F;">Unit Price</th>
										<th align="right" width="100px" style="padding: 10px; background-color: #F9FAFC1F;">Total</th>
									</tr>';
				
			foreach($order_items as $product_key => $item){ 
			
				$productInfo = $this->custom_functions_model->get_product_basic_fields($item->product_id);
				
				$variantNameInfo = (isset($item->variant_name)) ? $this->custom_functions_model->explodeVarintNames($item->variant_name) : '';
				
				$order_info_html .= '<tr>
								  <td style="padding: 5px 10px;"><a href="'.$productInfo['url'].'" target="_blank" style="color:#1A1C21;text-decoration: none;"><img src="'.$productInfo['main_image'].'" alt="'.$productInfo['title'].'" style="width:80px"></a></td>
								  <td style="padding: 5px 10px;"><a href="'.$productInfo['url'].'" target="_blank" style="color:#1A1C21;text-decoration: none;">'.$item->product_name.'</a></td> <td  style="padding: 5px 10px;">';
								  
							if(!empty($variantNameInfo)){ 	  
								 
								$order_info_html .= '<ul style="list-style: none;">';
								
								foreach($variantNameInfo as $key => $variant_info){
									$order_info_html .= '<li style="list-style: none;"><span class="name">'.$variant_info['attribute_name'].' : </span><span class="value">'.$variant_info['attribute_value'].'</span></li>';
								}
								
								$order_info_html .= '</ul>';
							}
							
							$order_info_html .= '</td>
								  <td align="center" style="padding: 5px 10px;">'.$item->qty.'</td>
								  <td align="right" style="padding: 5px 10px;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item->product_price).'</td>
								  <td align="right" style="padding: 5px 10px;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item->product_total_amount).'</td>
								</tr>';
					}				
					
					$order_info_html .= '<tr>
											<td align="right" colspan="5" style="font-weight: bold;padding: 10px 10px; ">Subtotal:</td>
											<td align="right" style="padding: 10px;font-weight: bold; ">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->product_amount).'</td>
										</tr>';
										
					if(!empty($order->tax_amount) && $order->tax_amount > 0){ 
								$order_info_html .= '<tr>
									<td align="right" colspan="5" style="font-weight: bold;padding: 10px 10px; ">Tax ('.$this->custom_functions_model->get_order_tax_percent_value($order->tax_percent).'%):</td>
									<td  align="right" style="padding: 10px;font-weight: bold; ">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->tax_amount).'</td>
								</tr>';
					}

					//$subtotal_amount = (!empty($order->tax_amount) && $order->tax_amount > 0) ? $order->product_amount+$order->tax_amount :  $order->product_amount;
					
					
					if(!empty($order->coupon_amount) && $order->coupon_amount > 0){
								$order_info_html .= '<tr>
									<td align="right" colspan="5" style="font-weight: bold;padding: 10px 10px; ">Coupon Discount:</td>
									<td  align="right" style="padding: 10px;font-weight: bold;color:#50C878; ">-'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->coupon_amount).'</td>
								</tr>';
					}
					
					//if(!empty($order->shipping_amount) && $order->shipping_amount > 0){
						
						$shipping_amount = ($order->shipping_amount > 0) ? $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->shipping_amount) : 'Free';
						
								$order_info_html .= '<tr>
									<td align="right" colspan="5" style="font-weight: bold;padding: 10px 10px; ">Shipping:</td>
									<td  align="right" style="padding: 10px;font-weight: bold; ">'.$shipping_amount.'</td>
								</tr>';
					//}
										
					$order_info_html .= '<tr>
									<td align="right" colspan="5" style="font-weight: bold;padding:10px; font-size:16px ">Total:</td>
									<td align="right" style="padding:10px;font-weight: bold; font-size:16px">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->total_amount).'</td>
								</tr>
							</tbody></table>';
				
				
				
		}
		
	return $order_info_html;
}



public function getOrderInvoicePdfUrl($invoice_pdf_name = ""){
	$pdf_url = "";
	if(!empty($invoice_pdf_name)){
		$pdf_url = '<a href="'.base_url().'upload/invoices/'.$invoice_pdf_name.'.pdf'.'">Click here.</a>';
	}
	
	return $pdf_url;
}


public function get_order_tax_percent_value($tax_percent = ""){
	$tax_percent_value = $tax_percent;
	if(!empty($tax_percent)){
		if ($tax_percent == intval($tax_percent)) {
			$tax_percent_value =  intval($tax_percent); // Output: 10
		} else {
			$tax_percent_value =  number_format($tax_percent, 2); // Output: 10.00
		}
	}
	
	return $tax_percent_value; 
}

}