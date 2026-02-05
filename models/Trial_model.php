<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Trial_model extends CI_Model {

	

	var $table = 'tblpayments';

	

	

	function addTrial_($data, $offer_detail){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		/** geting from, replyto and cc email address **/
		$emailIdManager = $this->query_model->getbyTable('tblsite');
		
		$fromEmailId = (!empty($emailIdManager) && !empty($emailIdManager[0]->from_email)) ? $emailIdManager[0]->from_email : '';
		
		$replyEmailId = (!empty($emailIdManager) && !empty($emailIdManager[0]->replyto_email)) ? $emailIdManager[0]->replyto_email : '';
		
		$cc_email = (!empty($emailIdManager) && !empty($emailIdManager[0]->cc_email)) ? $emailIdManager[0]->cc_email : '';
		/*** end  code **/
		
		$check_mailchimp = $this->query_model->getbySpecific('tblmailchimp', 'id', 1);
		
		$mailchimp_type = 0;
		$mailchimp_template_id = '';
		$mailchimp_api_key = '';
		if(!empty($check_mailchimp)){
			$mailchimp_type = $check_mailchimp[0]->type;
			$mailchimp_template_id = $check_mailchimp[0]->template_id;
			$mailchimp_api_key =  $check_mailchimp[0]->api_key;
		}

		
		
		
		$name = $_POST['name'];
		$last_name = $_POST['last_name'];
		$phone = $_POST['phone'];
		$email = trim($_POST['form_email_2']);


		$program = $_POST['program_id'];

		


		/*
		* checkFormModuleApplyAPI 				
		* this function for using apis according form model 				
		*/				
		
		$this->query_model->checkFormModuleApplyAPI($_POST);
		
		$trial_offer_name = !empty($offer_detail) ? $offer_detail[0]->offer_title : '';
		$trial_offer_amount = (!empty($offer_detail) && $offer_detail[0]->trial == 1) ? '$'.$offer_detail[0]->amount : '';
		$trial_offer_type = (!empty($offer_detail) && $offer_detail[0]->trial == 1) ? 'PAID' : 'FREE';
		
		//echo $trial_offer_name; die;
		$extraContentArr  = array('trial_offer_name' => $trial_offer_name, 'trial_offer_amount' => $trial_offer_amount, 'trial_offer_type'=> $trial_offer_type);
		
		$emailAutoResponder = $this->query_model->checkFormModuleAutoResponder($_POST,$extraContentArr);	
		
		// sending msg by twillio api
		$this->query_model->connectFormToTwillioAPi($_POST,'free_trial',$extraContentArr);
		

		if($program != 0){

			$program_info = $this->query_model->getbyId("tblprogram", $program);

			$program = $program_info[0]->program;	

		}else{

			$program = '';

		}

		

		/* New added */

		if(isset($_POST['school_interest']) && !empty($_POST['school_interest'])){

			$location_info = $this->query_model->getbyId("tblcontact", $_POST['school_interest']);

			$location_name = $location_info[0]->name;

			$location_email = $location_info[0]->email;
			
			

		}else{

			$location_name = '';
			
			

		}
		
		//echo $noreply_email_address; die;
		
		// vinay 16_2
		$site_setting = $this->query_model->getbyTable('tblsite');
		
		if(isset($_POST['location_id']) && !empty($_POST['location_id'])){
				
				$qry = $this->db->query("select * from `tblcontact` where id = ".$_POST['location_id']) or die(mysqli_error($this->db->conn_id));

				$location_data = $qry->row_array();
				
				$site_email = $location_data['email'];
				
				$noreply_email_address = $location_data['email'];
		
		} else{
				$main_location_id = $this->query_model->getMainLocation();
				$qry = $this->db->query("select * from `tblcontact` where id = ".$main_location_id[0]->id) or die(mysqli_error($this->db->conn_id));

				$location_data = $qry->row_array();
				$query1 = $this->query_model->getbyTable('tblsite');
				
				$site_email = trim($query1[0]->email);
				
				$site_setting = $this->query_model->getbyTable('tblsite');	
				$noreply_email_address = $site_setting[0]->email;
		}
		
		
		
		/* End */

		$message = '';

		$amount = $offer_detail[0]->amount;

		$paypalEmail = 'info@websitedojo.com';

								

				if($offer_detail[0]->trial==1){

					$data = array("name" => $name,"last_name"=>$last_name, "phone" => $phone, "email" => $email, "program_of_interest" => $program,"school_of_interest" => $location_name, "amount" => $amount, "message" => $message);

				}

				else{

					$data = array("name" => $name,"last_name"=>$last_name, "phone" => $phone, "email" => $email,  "program_of_interest" => $program,"school_of_interest" => $location_name,"message" => $message);					

					

					$record = $this->query_model->getbySpecific($this->table, 'email', $email);

					if($record){

						

						//$this->query_model->update($this->table, '', $data);	

						$this->db->where('email', $email);

						$this->db->update($this->table, $data);

						

					}else{

						$this->query_model->insertData($this->table, $data);	

					}

			/*** Save Order in orders table **/
		
			$insertOrder = array();
			$insertOrder['name'] =$this->input->post('name');
			$insertOrder['last_name'] =$this->input->post('last_name');
			$insertOrder['email'] =$this->input->post('form_email_2');
			$insertOrder['phone'] =$this->input->post('phone');
			$insertOrder['program_id'] =isset($_POST['program_id']) ? $_POST['program_id'] : 0;
			$insertOrder['child_name'] =(isset($_POST['child_name']) && !empty($_POST['child_name'])) ? $_POST['child_name'] : '';
			$insertOrder['child_age'] =(isset($_POST['child_age']) && !empty($_POST['child_age'])) ? $_POST['child_age'] : '';
			$insertOrder['child_address'] =(isset($_POST['child_address']) && !empty($_POST['child_address'])) ? $_POST['child_address'] : '';
			$insertOrder['child_dob'] =(isset($_POST['child_dob']) && !empty($_POST['child_dob'])) ? $_POST['child_dob'] : '';
			$insertOrder['location_id'] =$this->input->post('location_id');
			$insertOrder['trial_id'] =$this->input->post('trial_id');
			$insertOrder['offer_type'] = 'Free';
			$insertOrder['trans_status'] = 'Success';
			$insertOrder['last_order_id'] = 0;
			$insertOrder['is_unique_trial'] = $this->query_model->isUniqueSpecialOffer();
			$insertOrder['created'] = date('Y-m-d H:i:s');
			//$insertOrder['ip_address'] =isset($_POST['ip_address']) ? $_POST['ip_address'] : '';
			$insertOrder['gdpr_compliant_checkbox'] =isset($_POST['gdpr_compliant_checkbox']) ? $_POST['gdpr_compliant_checkbox'] : 0;
			$ipAddress = $this->query_model->getCountryNameToIpAddress();
			$insertOrder['ip_address'] = $ipAddress['client_ip_address'];
			$insertOrder['client_country_name'] = $ipAddress['client_country_name'];
			$insertOrder['request_detail'] = isset($_SERVER) ? serialize($_SERVER) : '';
			
			$this->query_model->insertData('tblorders', $insertOrder);
			$order_id = $this->db->insert_id();
			if(!empty($order_id)){
				
				$this->custom_functions_model->updateProgramNameInOrder($order_id);
				
				$leadTypeArr = array('lead_type'=>'opt_in_form','lead_id'=>$order_id);
				$this->query_model->saveMsgFromTwilioChatApi($_POST, $leadTypeArr);
				
				
				$leadTypeArr = array('lead_type'=>'opt_in_form','lead_id'=>$order_id);
				$this->query_model->sendEmailFromSparkpostApi($_POST, $leadTypeArr);
				
				$leadTypeArr = array('lead_type'=>'free_trial','lead_id'=>$order_id);
				$fbConvExtraContentArr  = array('name' => $trial_offer_name, 'amount' => 0, 'type'=> 'FREE','coupon_name' => '','coupon_discount' => 0,'grand_total'=>0);
				$this->query_model->sendFbEventConversion($_POST, $leadTypeArr,$fbConvExtraContentArr);
			
				$this->query_model->updateOrderForKabanLeads($order_id,'tblorders','',$_POST);
				
				$current_email_info = $this->query_model->getOrderEmailInfo($_POST['form_email_2'], $_POST['name'] );
				
				$this->query_model->updateKanbanLeadStatusByOrderId($order_id, 'tblorders','intro_booked','free_trial');
					
			}	


					$this->load->library("email");

					$query = $this->query_model->getbyTable('tblsite');

					foreach($query as $row):

					

						$school_name = $row->title;

					endforeach;

					$multi_calendar_qry = $this->db->query("SELECT * FROM tblconfigcalendar where field_name = 'multi_location'");
				$multi_calendar_result = $multi_calendar_qry->result();
				$multi_calendar = $multi_calendar_result[0];				 
				
				
	
			/*********Start CODE FOR ADMIN PHONE MESSAGES ******/
			if(isset($emailAutoResponder['admin_email'])){
				
				$multiple_loc = $this->query_model->getbyTable("tblconfigcalendar");
				if($multiple_loc[0]->field_value == 1){
					$loc_detail = $this->query_model->getbySpecific('tblcontact', 'id',$_POST['location_id']);
					$text_address = $loc_detail[0]->text_address;
				}else{
					/*$loc_detail = $this->query_model->getMainLocation("tblcontact");
					$text_address = $loc_detail[0]->text_address;*/
					$this->db->select('text_address');
					$siteSettingTextAddData = $this->query_model->getbyTable('tblsite');
					$text_address = $siteSettingTextAddData[0]->text_address;
				}
				
				
				
				$adminTextMsgTemplate = $this->query_model->adminTextMessageTemplate($_POST,'free_trial',$extraContentArr);
				$type = '';
				$mes  = isset($adminTextMsgTemplate['admin_text_message_template']) ? $adminTextMsgTemplate['admin_text_message_template'] : '';


				if(!empty($text_address) && !empty($mes)){
					
					//$type = isset($emailAutoResponder['admin_email_subject']) ? $emailAutoResponder['admin_email_subject'] : '';
					
									
				$textMessageData = array('fromEmailId'=>$fromEmailId,'email'=>$email,'cc_email'=>$cc_email,'text_address'=>$text_address,'subject'=>$type,'msg_body'=>$mes);
							
				$this->query_model->sendAdminPhoneMessage($textMessageData);


					/*$config['charset'] = 'iso-8859-1';

					$config['wordwrap'] = TRUE;

					$config['mailtype']="html";

					$this->email->initialize($config);

					//$this->email->from($email);
					if(!empty($fromEmailId)){
						$this->email->from($fromEmailId);
					}
					if(!empty($email)){
						$this->email->reply_to($email);
					}
					if(!empty($cc_email)){
						$this->email->bcc($cc_email);
					}
					

					$this->email->to($text_address);

					$this->email->subject($type);

					
					$this->email->message($mes);

					$this->email->send();*/

					/*$this->email->initialize($config);

					$this->email->from($email);

					$this->email->to('leads@websitedojo.com');

					$this->email->subject($type);

					$this->email->message($mes);					

					$this->email->send(); */
			}		
/********* Ends CODE FOR ADMIN PHONE MESSAGES ******/
					
			// Mail to admin

					

					$type = isset($emailAutoResponder['admin_email_subject']) ? $emailAutoResponder['admin_email_subject'] : '';

					$config['charset'] = 'iso-8859-1';

					$config['wordwrap'] = TRUE;

					$config['mailtype']="html";

					$this->email->initialize($config);

					//$this->email->from($email);
					if(!empty($fromEmailId)){
						$this->email->from($fromEmailId);
					}
					if(!empty($email)){
						$this->email->reply_to($email);
					}
					if(!empty($cc_email)){
						$this->email->bcc($cc_email);
					}
					
					
					$this->email->to($site_email);

					$this->email->subject($type);

										

					$mes  = isset($emailAutoResponder['admin_auto_responder']) ? $emailAutoResponder['admin_auto_responder'] : '';

					$mes .= "<br/>";
					//$mes .= isset($emailAutoResponder['email_signature']) ? $emailAutoResponder['email_signature'] : '';					

					$this->email->message($mes);

					

					$this->email->send();
			}
				// Mailt to admin end

					

					// send email to websitedojo.com

					/*$this->email->initialize($config);

					$this->email->from($email);

					$this->email->to('leads@websitedojo.com');

					$this->email->subject($type);

					$this->email->message($mes);					

					$this->email->send(); */

					

					

			// Email to user
		if(isset($emailAutoResponder['customer_email']) && $emailAutoResponder['customer_email'] == 1){
			$type = isset($emailAutoResponder['customer_email_subject']) ? $emailAutoResponder['customer_email_subject'] : '';

					$cont = "Thank you, your request was accepted! A representative from our school will contact you shortly with more information. old"; 

					$config['charset'] = 'iso-8859-1';

					$config['wordwrap'] = TRUE;

					$config['mailtype']="html";

					$this->email->initialize($config);

					$from_email=trim($this->config->item('email_from'));

					

					/*if(!empty($from_email)){

						$this->email->from($noreply_email_address,$school_name);

					}else{

						$this->email->from($site_email,$school_name);

					} */
					
					$this->email->from($noreply_email_address, $school_name);

					
					//$reply_to_add = str_replace('webmaster','noreply',$_SERVER['SERVER_ADMIN']);
					//$this->email->reply_to($reply_to_add);
					$this->email->reply_to($noreply_email_address, $school_name);

					$this->email->to($email);

					$this->email->subject($type);

												

					$mes  = isset($emailAutoResponder['customer_auto_responder']) ? $emailAutoResponder['customer_auto_responder'] : '';

					//$mes .= "<br/>";
					$mes .= isset($emailAutoResponder['email_signature']) ? $emailAutoResponder['email_signature'] : '';


				

					$this->email->message($mes);

					$this->email->send();	
			}
		
				$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
				$trial_record = $this->query_model->getbySpecific("$tblspecialoffer",'id',$_POST['trial_id']);
				
				$_POST['order_id'] = $order_id;
				$thankYouPageDetail = $this->query_model->getFormModuleThankYouPage($_POST, 'free');
				
				
				if(!empty($trial_record)){
						if($trial_record[0]->third_party_tiral_url_type == 1){
							redirect($trial_record[0]->third_party_trial_url);
						}else{
							$trial_offer_thankyou_url = $this->query_model->getTrialOfferThankyouUrl($_POST);
							redirect(@base_url().$trial_offer_thankyou_url);
							//redirect(@base_url().'starttrial/thankyou');
						}
					}else{
						$trial_offer_thankyou_url = $this->query_model->getTrialOfferThankyouUrl($_POST);
							redirect(@base_url().$trial_offer_thankyou_url);
						//redirect(@base_url().'starttrialsent?status=suc&mode=free');
						//redirect(@base_url().'starttrial/thankyou');
					}

				}

				

				if($this->query_model->insertData($this->table, $data)):

					$last_id = mysqli_insert_id($this->db->conn_id);	
					
					

					$log_message=array();

	    			$log_title = "Test Post : Add entry to database";	    	

		    		$log_message=$data;

		    		$file='payment_test';

		    		$this->fnMakeLog($log_title,$log_message,$file);

					

					// PayPal settings

					$paypal_email = $paypalEmail;

					 					

					$return_url =  @base_url().'starttrialsent?status=suc';

					$cancel_url =  @base_url().'starttrialsent?status=can';

					$notify_url =  @base_url().'starttrialsent?status=ipn';

						

					// Check if paypal request or response

					if (!isset($_POST["txn_id"]) && !isset($_POST["txn_type"])){

					

						// Firstly Append paypal account to querystring

						$querystring = "?business=".urlencode($paypal_email)."&";

					

						// Append amount& currency (£) to quersytring so it cannot be edited in html

					

						//The item name and amount can be brought in dynamically by querying the $_POST['item_number'] variable.

						$querystring .= "item_name=".urlencode("Start Trial")."&";

						$querystring .= "amount=".urlencode($amount)."&";

						$querystring .= "receiver_email=".urlencode($email)."&";



						// Append querystring with custom field

						$querystring .= "custom=".urlencode($last_id)."&";

					

						//loop for posted values and append to querystring

						foreach($_POST as $key => $value){

							$value = urlencode(stripslashes($value));

							$querystring .= "$key=$value&";

						}

					

						// Append paypal return addresses

						$querystring .= "return=".urlencode(stripslashes($return_url))."&";

						$querystring .= "cancel_return=".urlencode(stripslashes($cancel_url))."&";

						$querystring .= "notify_url=".urlencode($notify_url);

						

						$log_message=array();

	    				$log_title = "Redirect page to paypal";	    	

		    			$log_message=$data;

		    			$file='payment_test';

		    			$this->fnMakeLog($log_title,$log_message,$file);

						

						// Redirect to paypal IPN

						header('location:https://www.paypal.com/cgi-bin/webscr'.$querystring);

						exit();

					}

					

				endif;	

			

		

	}	

	

	
	

	function handlePaypalResponse(){

		

		$file='payment_test';

		$log_title = "Response from paypal::I";	

		$this->fnMakeLog($log_title,$_POST,$file);

		$this->fnMakeLog($log_title,$_GET,$file);

		

		if (isset($_POST["txn_id"]) && isset($_POST["txn_type"])){

			

			$data['payment_status'] 	= $_POST['payment_status'];

			$data['txnid']			= $_POST['txn_id'];

			$email 		= $_POST['custom'];

			

			$this->db->where('email', $email);

			$this->db->update($this->table, $data);			

			$this->load->library("email");					

			$query = $this->query_model->getbyTable('tblsite');					

			$qry = $this->db->query("select * from `tblsite` limit 1") or die(mysqli_error($this->db->conn_id));	

			$site_settings = $qry->row_array();

			//echo '<pre>'; print_r($site_settings); echo '</pre>';

			$site_email = $site_settings['email'];	

			$site_title = $site_settings['title'];	

			$config['charset'] = 'iso-8859-1';

			$config['wordwrap'] = TRUE;	

			$config['mailtype'] = "html";					

			// email to customer

	

			$subject = 'Paid Trial Acknowledgement | '.$site_title;

	

			$msg_body  = "Thank you for signing up for the ".$site_title." trial offer. You will receive a separate email with your payment receipt.";
			$msg_body .= "<br/><br/>";
			$msg_body .= "A representative will contact you to schedule your first class. You may also contact the school directly using the contact information at the bottom of this email.";			

	

			$msg_body .= "<br/><br/>";

	

			$msg_body .= $site_title."<br/>";

	

			$msg_body .= $site_settings['phone']."<br/>";

	

			$msg_body .= $site_settings['address']."<br/>";

	

			$msg_body .= $site_settings['city'].", ".$site_settings['state']." ".$site_settings['zip'];

	

			$this->email->initialize($config);

	

			$this->email->from('noreply@websitedojo.com');

	

			$this->email->reply_to($site_email, $site_title);

	

			$this->email->to($email);	

	

			$this->email->subject($subject);	

			$this->email->message($msg_body);	

			$this->email->send();
			

			// email to admin
			
			// get payer detail
			
			$this->db->select('tblpayments.*, tblprogram.program');
			$this->db->from('tblpayments');
			$this->db->join('tblprogram', 'tblprogram.id = tblpayments.program_of_interest', 'left');
			$this->db->where('tblpayments.email', $email);
			$this->db->limit(1);
			
			$query = $this->db->get();		

			$payer_data = $query->row_array();			
			
			$sql = $this->db->last_query();

			$msg_body ="<html><head>";

			$msg_body .= "<link href='http://fonts.googleapis.com/css?family=Raleway:900' rel='stylesheet' type='text/css'>";

			$msg_body.="<style>

			*{ font-size: 14px; font-family:Verdana, Arial, Helvetica, sans-serif;}

			body{ text-align: left; }

			h1{ font-weight:900; color: #006699; font-size: 20px; text-transform:uppercase; font-family: 'Raleway', sans-serif; line-height:20px;margin-top: 5px;}

			h6{ font-size: 14px; color: #006699; line-height:14px;}

			strong{ color:#006699; font-weight:900; }

			</style>";

			$msg_body .= "</head><body>";

			$subject = 'Paid Trial Lead Notification | '.$site_title;
	

		$msg_body  = "<strong>Paid Trial Lead</strong>";		

		$msg_body .= "<br/><br/>";

		$msg_body .= "<strong>Name:</strong> ".$payer_data['name']."<br/>";

		$msg_body .= "<strong>Phone:</strong> ".$payer_data['phone']."<br/>";

		$msg_body .= "<strong>Email:</strong> ".$payer_data['email']."<br/>";

		$msg_body .= "<strong>Age:</strong> ".$payer_data['age']."<br/>";		

		//$msg_body .= "<strong>Paypal email:</strong> ".$_post['payer_email']."<br/>";

		$msg_body .= "<strong>School of Interest:</strong> ".$payer_data['school_of_interest']."<br/>";
		
		$msg_body .= "<strong>Program of Interest:</strong> ".$payer_data['program_of_interest']."<br/>";		

		$msg_body .= "<strong>Message:</strong> ".$payer_data['message']."<br/>";
		
		$msg_body .= "<strong>Payment Amount:</strong> $".$_POST['mc_gross']."<br/>";		

		$msg_body .= '</body></html>';

			$this->email->initialize($config);	

			$this->email->from('noreply@websitedojo.com');	

			$this->email->reply_to($site_email, $site_title);

			$this->email->to($site_email);	
                        
                        $this->email->cc('leads@websitedojo.com');	

			$this->email->subject($subject);

			$this->email->message($msg_body);

			$this->email->send();	

		}

		

	}

	

	function handlePaypalResponse_(){

		$file='payment_test';	



		$log_title = "Response from paypal::I";	

		$this->fnMakeLog($log_title,$_POST,$file);

		$this->fnMakeLog($log_title,$_GET,$file);	

			

		// Check if paypal request or response

		if (isset($_POST["txn_id"]) && isset($_POST["txn_type"])){

					

			// Response from PayPal

			// assign posted variables to local variables

			$data['item_number'] 		= $_POST['item_number'];

			$data['payment_status'] 	= $_POST['payment_status'];

			$data['payment_amount'] 	= $_POST['mc_gross'];

			$data['txn_id']			= $_POST['txn_id'];

			$data['custom'] 		= $_POST['custom'];

			

			///log for testing

			$log_message=array();

	    	$log_title = "Response from paypal::II";	    	

		    $log_message=$data;

		    $this->fnMakeLog($log_title,$log_message,$file);			

		

			// Validate payment (Check unique txnid & correct price)

			$valid_txnid = $this->check_txnid($data['txn_id']);

 			$valid_price = $this->check_price($data['payment_amount'], $data['item_number']);

 			

			// PAYMENT VALIDATED & VERIFIED!

			if($valid_txnid && $valid_price){

				$log_message=array();

	    		$log_title = "Payment verified";	    	

		    	$log_message['valid_txnid']=$valid_txnid;

		    	$log_message['valid_price']=$valid_price;

			    $this->fnMakeLog($log_title,$log_message,$file);

				

				$orderid = $this->editTrial($data, $data['custom']);

				if($orderid){



					$name = $email = $phone = $age = $program = $message = $site_email = $school_name = '';



					$payment_info = $this->getTransactionDetails($data['txn_id']);

											

					if($payment_info) {

						$name = $payment_info['name'];

 						$email = trim($payment_info['email']);

	  					$phone = $payment_info['phone'];

						$age = $payment_info['age'];

						$program = $payment_info['program_of_interest'];

						$location_name = $payment_info['school_of_interest'];

						

						/*$program_info = $this->query_model->getbyId("tblprogram", $payment_info['program_of_interest']);

						$program = $program_info[0]->program;

									

						$location_info = $this->query_model->getbyId("tblcontact", $payment_info['school_of_interest']);

						$location_name = $location_info[0]->name;*/

						

						$location_info = $this->query_model->getbySpecific("tblcontact", "name",$payment_info['school_of_interest']);

						$location_email = $location_info[0]->email;

									

						$query = $this->query_model->getbyTable('tblsite');

						foreach($query as $row):

							$site_email = trim($row->email);

							$school_name = $row->title;

						endforeach;	

							

						if($location_name != ""){

							$site_email = trim($location_email);

						}

						

						$message = $payment_info['message'];

						

						$log_message=array();

						$log_title = "Payment info";

			    		$log_message=$payment_info;

				    	$this->fnMakeLog($log_title,$log_message,$file);

						

					}

							

					// Payment has been made & successfully inserted into the Database

					$this->load->library("email");

					$query = $this->query_model->getbyTable('tblsite');

					foreach($query as $row):

						$site_email = trim($row->email);

						$school_name = $row->title;

					endforeach;



					// Email to site owner

					$type = "Start Trial: $program";

					$config['charset'] = 'iso-8859-1';

					$config['wordwrap'] = TRUE;

					$config['mailtype']="html";

					$this->email->initialize($config);

					$this->email->from($email);

					$this->email->to($site_email);

					$this->email->subject($type);

										

					$mes ="<html><head>";

					$mes .= "<link href='http://fonts.googleapis.com/css?family=Raleway:900' rel='stylesheet' type='text/css'>";

					$mes.="<style>

					*{ font-size: 14px; font-family:Verdana, Arial, Helvetica, sans-serif; color: #333333}

					body{ text-align: left; }

					h1{ font-weight:900; color: #006699; font-size: 20px; text-transform:uppercase; font-family: 'Raleway', sans-serif; line-height:20px;margin-top: 5px;}

					h6{ font-size: 14px; color: #006699; line-height:14px;}

					strong{ color:#006699; font-weight:900; }

					.content{ margin-top: 10px!important;}

					.content .row{ margin: 5px 0;}

					.row .message{ width: 700px; padding-top: 10px; }

					.row .message p{ text-align:justify; margin: 10px 0; margin-bottom: 15px;}

					label{ font-weight:400; }

			

					</style>";

					$mes .= "</head><body>";

					if(isset($location_name) && !empty($location_name)){

						$mes .= "<h1>".$school_name." - ".$location_name."</h1>";	

					}else{

						$mes .= "<h1>".$school_name."</h1>";

					}	

					$mes .= "<strong>Payment Status - Successful</strong>";

										

					$mes .= '<div class="content">';

					$mes .=	'<div class="row"><strong>Name: &nbsp;</strong><label>'.$name.'</label></div>';

					$mes .=	'<div class="row"><strong>Email: &nbsp;</strong><label>'.$email.'</label></div>';

					$mes .=	'<div class="row"><strong>Phone: &nbsp;</strong><label>'.$phone.'</label></div>';

					$mes .=	'<div class="row"><strong>Age: &nbsp;</strong><label>'.$age.'</label></div>';

					if(isset($location_name) && !empty($location_name)){

						$mes .=	'<div class="row"><strong>School Of Interest: &nbsp;</strong><label>'.$school_name.' - '.$location_name.'</label></div>';

					}else{

						$mes .=	'<div class="row"><strong>School Of Interest: &nbsp;</strong><label>'.$school_name.'</label></div>';

					}

					$mes .=	'<div class="row"><strong>Program Of Interest: &nbsp;</strong><label>'.$program.'</label></div>';

										

					$mes .= '<div class="row">';

					$mes .= '<div class="message"><p>'.$message.'</p></div>';

					$mes .= '</div></div>';

				  	$mes .= '</body></html>';

											

					$this->email->message($mes);

					

					$this->email->send();

					

					$log_message=array();

					$log_title = "Email 1";

		    		$log_message['Site owener']='sent';

		    		$log_message['From']=$name;

		    		$log_message['To']=$site_email;		    		

			    	$this->fnMakeLog($log_title,$log_message,$file);

					

					// Email to user

					$type = "$school_name - Start trial";

					$cont = "Congratulations! Your Payment was accepted! A representative from our school will contact you shortly with more information."; 

					$config['charset'] = 'iso-8859-1';

					$config['wordwrap'] = TRUE;

					$config['mailtype']="html";

					$this->email->initialize($config);

					$from_email=$this->config->item('email_from');					

					if(!empty($from_email)){

						$this->email->from($from_email,$school_name);

					}else{

						$this->email->from($site_email,$school_name);

					}					

					

					$this->email->reply_to($site_email);					

					$this->email->to($email);				

					

					$this->email->subject($type);

												

					$mes ="<html><head>";

					$mes .= "<link href='http://fonts.googleapis.com/css?family=Raleway:900' rel='stylesheet' type='text/css'>";

					$mes.="<style>

					*{ font-size: 14px; font-family:Verdana, Arial, Helvetica, sans-serif; color: #333333}

					body{ text-align: left; }

					h1{ font-weight:900; color: #006699; font-size: 20px; text-transform:uppercase; font-family: 'Raleway', sans-serif; line-height:20px;margin: 5px 0;}

					h6{ font-size: 14px; color: #006699; line-height:14px;}

					strong{ color:#006699; font-weight:900; }

					.content{ margin-top: 5px;}

					.content .row{ margin: 5px 0;}

					.row .message{ width: 700px; padding-top: 10px; }

					.row .message p{ text-align:justify; margin: 10px 0; margin-bottom: 15px;}

					label{ font-weight:400; }

			

					</style>";

					$mes .= "</head><body>";

					$mes .= "<h1>".$school_name."</h1>";

					$mes .= "<strong>Payment Status - Successful</strong>";

													

					$mes .= '<div class="row">';

					$mes .= '<div class="message"><p>'.$cont.'</p></div>';

					$mes .= '</div></div>';

				 	$mes .= '</body></html>';

								

					$this->email->message($mes);

					

					$this->email->send();

					

					$log_message=array();

					$log_title = "Email 2";

		    		$log_message['Customer']='sent';

		    		$log_message['From']=$from_email;

		    		$log_message['To']=$email;

			    	$this->fnMakeLog($log_title,$log_message,$file);

				}

			}

		}	

	}

		

	public function editTrial($data,$last_id){

		if(is_array($data)){

	        $sql = mysqli_query($this->db->conn_id,"UPDATE ".$this->table." SET `txnid`='".$data['txn_id']."',`payment_status`='".$data['payment_status']."' WHERE id='$last_id'");

		    return true;

	    }

	    return false;

	}

	

	function getTransactionDetails($tnxid) {		

		$sql = mysqli_query($this->db->conn_id,"SELECT * FROM ".$this->table." WHERE txnid = '$tnxid'");

	    if (mysqli_num_rows($sql) != 0) {

			while ($row = mysqli_fetch_array($sql)) {

				return $row;

			}

	    }

	    

	    return false;

	}

	

	function check_txnid($tnxid){

		$valid_txnid = true;

	    $sql = mysqli_query($this->db->conn_id,"SELECT * FROM ".$this->table." WHERE txnid = '$tnxid'");

		if($row = mysqli_fetch_array($sql)) {

	        $valid_txnid = false;

		}

	    return $valid_txnid;

	}

	

	function check_price($price, $id){

	    $valid_price = false;



	    //you could use the below to check whether the correct price has been paid for the product

		//if so uncomment the below code

	

		$sql = mysqli_query($this->db->conn_id,"SELECT amount FROM ".$this->table." WHERE id = '$id'");

	    if (mysqli_num_rows($sql) != 0) {

			while ($row = mysqli_fetch_array($sql)) {

				$num = (float)$row['amount'];

				if($num == $price){

					$valid_price = true;

				}

			}

	    }

		return $valid_price;

	}

	

	public function fnMakeLog($title,$message_arr,$file) {

		

		$handle = @fopen($_SERVER['DOCUMENT_ROOT']."/demov2/".$file.".log", "a+");



		if($handle){			

			$message = "[".date("Y-m-d H:i:s")."] ".$title."\n";

			fwrite($handle,$message);

			foreach($message_arr as $field=>$value){

				$message = $field." => ".$value."\n";

				fwrite($handle,$message);

			}

			$message = "\n".str_repeat("=",90)."\n";

			fwrite($handle,$message);

			fclose($handle);	

		}

		

		return true; 

	}
	
	
public function getTrialOfferOrderAmountValid($postData = array()){
	//echo '<pre>postData==>'; print_r($postData); die;
	$is_amount_same = 0;
	$total_amount = 0;
	$errors = array();
	
	$site_currency_type = $this->query_model->getSiteCurrencyType();
	
	if(isset($_POST['trial_id']) && !empty($_POST['trial_id']) && isset($_POST['trial_offer_cat_id']) && !empty($_POST['trial_offer_cat_id']) && isset($_POST['amount']) && !empty($_POST['amount'])){
		$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
		$this->db->select(array('id','cat_id','trial','display_trial','amount','sales_taxable','sales_tax_main'));
		$trialDetail = $this->query_model->getBySpecific("$tblspecialoffer",'id',$_POST['trial_id']);
		
		if(!empty($trialDetail)){
			if($trialDetail[0]->id == $_POST['trial_id'] && $trialDetail[0]->cat_id == $_POST['trial_offer_cat_id'] && $trialDetail[0]->trial == 1 && $trialDetail[0]->display_trial == 1 && !empty($trialDetail[0]->amount)){
				
				//$trial_offer_amount = $trialDetail[0]->amount;
				$total_amount =  $trialDetail[0]->amount;
				
				if(isset($_POST['coupon_code']) && !empty($_POST['coupon_code']) && isset($_POST['coupon_discount']) && !empty($_POST['coupon_discount'])){
					
					$is_coupon_valid = 0;
					
					$this->db->where('published', 1);
					$coupon = $this->query_model->getbySpecific("tbl_onlinespecial_promo_codes",'title',$_POST['coupon_code']);
					
					$currentDate = date('Y-m-d'); 
					
					if(!empty($coupon)){
					  if(!empty($coupon[0]->expiry_date) && $coupon[0]->expiry_date >= $currentDate){
						 
						if($coupon[0]->connect_to_trials == "all_trials"){
							$is_coupon_valid = 1;
							//$couponDetail = array('status' => 1,'discount_type'=> $coupon[0]->discount_type,'discount_percent'=> $coupon[0]->discount_percent, 'discount' => $coupon[0]->discount_amount,'coupon_id' =>$coupon[0]->id);
						}else{
							$trialOffers = !empty($coupon[0]->trial_offers) ? unserialize($coupon[0]->trial_offers) : '';
						
							if(!empty($trialOffers)){
								if(in_array($_POST['trial_id'], $trialOffers)){
									
									$is_coupon_valid = 1;
									
								}
							}
						}
						
						if($is_coupon_valid == 1){
							
							if($coupon[0]->discount_type == "percent"){
								
								$discount_amount = ($total_amount * $coupon[0]->discount_percent) / 100;
								
								$total_amount = $total_amount - $discount_amount;
								$total_amount = number_format($total_amount,2,'.','');
							}else{
								
								$discount_amount = $coupon[0]->discount_amount;
								$total_amount = $total_amount - $discount_amount;
							}
							
						}
						
						//echo '<pre>trialDetail'; print_r($trialDetail); die;
					  }
					}
					
				}
			
				
				if($trialDetail[0]->sales_taxable == 1 && !empty($trialDetail[0]->sales_tax_main)){
					$tax_amount = ($total_amount * $trialDetail[0]->sales_tax_main) / 100;
					$total_amount = number_format($total_amount + $tax_amount,2,'.','');;
				}
			}
		}
		
		//$total_amount = 1112;
		if(isset($_POST['amount']) && !empty($_POST['amount']) && (int)$total_amount == (int)$_POST['amount']){
			$is_amount_same = 1;
		}else{
			$errors['error'] = 'amount not matched..';
			$errors['backend amount'] = $site_currency_type.$total_amount; 
			$errors['frontend amount'] = isset($_POST['amount']) ? $site_currency_type.$_POST['amount'] : '';
			$this->saveSpamLeads($_POST, $errors);
			
			$this->query_model->redirectSpamOrder();
		}
		//die('padsfdsaf');
		return $is_amount_same;
	}
	
}

public function getTrialUpsellOrderAmountValid($postData = array()){
	//echo '<pre>postData'; print_r($postData); die;
	$is_amount_same = 0;
	$total_amount = 0;
	$errors = array();
	
	$site_currency_type = $this->query_model->getSiteCurrencyType();
	
	if(isset($_POST['trial_id']) && !empty($_POST['trial_id']) && isset($_POST['upsale_id'][0]) && !empty($_POST['upsale_id'][0]) && isset($_POST['amount']) && !empty($_POST['amount']) && isset($_POST['order_id']) && !empty($_POST['order_id'])){
		
		$this->db->select(array('id','name','phone','email','program_id','location_id','is_sales_tax_apply'));
		$orderDetail = $this->query_model->getBySpecific('tblorders','id',$_POST['order_id']);
		
		if(!empty($orderDetail)){
			//echo '<pre>orderDetail'; print_r($orderDetail); die;
			$_POST['name'] = $orderDetail[0]->name;
			$_POST['phone'] = $orderDetail[0]->phone;
			$_POST['email'] = $orderDetail[0]->email;
			$_POST['program_id'] = $orderDetail[0]->program_id;
			$_POST['location_id'] = $orderDetail[0]->location_id;
			foreach ($_POST['upsale_id'] as $upsale_id ) {
			
				if ( !empty($upsale_id) ){
					$tbl_onlinespecial_upsales = $this->query_model->getTrialOffersUpsellsTableName();
					$this->db->select(array('id','trial_offer_id','up_price','up_title','sales_tax_upsell'));
					$upsellDetail = $this->query_model->getbySpecific("$tbl_onlinespecial_upsales", 'id', $upsale_id);
				
					if(!empty($upsellDetail)){
						 
						$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
						$this->db->select(array('id','cat_id','sales_taxable'));
						$this->db->where("id", $_POST['trial_id']);
						$trialOfferDetail = $this->query_model->getbyTable("$tblspecialoffer");
						
						$upsell_price = $upsellDetail[0]->up_price;
						
						if(!empty($trialOfferDetail) && $trialOfferDetail[0]->sales_taxable == 1 && !empty($upsellDetail[0]->sales_tax_upsell)){
							$tax_amount = ($upsell_price * $upsellDetail[0]->sales_tax_upsell) / 100;
							$upsell_price = $upsell_price + $tax_amount;
							
							$upsell_price = number_format($upsell_price,2);
						}
						
						//$_POST['amount'] = 221;
						if((int)$upsellDetail[0]->up_price == (int)$_POST['amount']){
							$is_amount_same = 1;
						}
					}
				}
			}
		}
		
	}
	
	
	if($is_amount_same == 0){
		
		$errors['error'] = 'amount not matched..';
		$errors['backend amount'] = isset($upsellDetail[0]->up_price) ? $site_currency_type.$upsellDetail[0]->up_price : ''; 
		$errors['frontend amount'] = isset($_POST['amount']) ? $site_currency_type.$_POST['amount'] : '';
		
		$this->saveSpamLeads($_POST, $errors);
		
		$this->query_model->redirectSpamOrder();
	}
	
	return $is_amount_same;
	
}

public function getDojocartOrderAmountValid($postData = array()){
	$is_amount_same = 0;
	$total_amount = 0;
	$errors = array();
	//echo '<pre>POST'; print_r($_POST); 
	$site_currency_type = $this->query_model->getSiteCurrencyType();
	$result = array();
	if(isset($_POST['product_id']) && !empty($_POST['product_id']) &&  isset($_POST['amount']) && !empty($_POST['amount'])){
		
		$this->db->select(array('id','price','show_quantity','payment_type','upsale','published','sales_taxable','sales_tax_main','coupon_code','multi_item_sales_taxable'));
		$dojocartDetail = $this->query_model->getBySpecific('tbl_dojocarts','id',$_POST['product_id']);
		//echo '<pre>dojocartDetail'; print_r($dojocartDetail);
		if(!empty($dojocartDetail)){
			
			//if($dojocartDetail[0]->published == 1 && !empty($dojocartDetail[0]->price)){
			  if($dojocartDetail[0]->published == 1){ 
				
				$product_amount =  $dojocartDetail[0]->price;
				if(isset($_POST['quantity']) && !empty($_POST['quantity']) && $dojocartDetail[0]->show_quantity == 1){
					$product_amount =  $product_amount * $_POST['quantity'];
				}
				
				$result['sub_total'] = $product_amount;
				if($dojocartDetail[0]->sales_taxable == 1 && !empty($dojocartDetail[0]->sales_tax_main)){
					$product_tax = ($product_amount * $dojocartDetail[0]->sales_tax_main) / 100;
					$result['product_tax'] = $product_tax;
				}
				
				$upsellPrices = 0;
				if(isset($_POST['upsell']) && !empty($_POST['upsell']) && $dojocartDetail[0]->upsale == 1){
					foreach($_POST['upsell'] as $upsell){
						if(isset($upsell['id']) && !empty($upsell['id'])){
							
							$this->db->select(array('id','up_price','sales_tax','is_qty_apply'));
							$this->db->where('dojocart_id',$_POST['product_id']);
							$upsell_detail = $this->query_model->getBySpecific('tbl_dojocart_upsales','id',$upsell['id']);
							
							if(!empty($upsell_detail)){
								$upsell_prices = $upsell_detail[0]->up_price;
								if(isset($upsell['qty']) && !empty($upsell['qty'])){
									$upsell_prices = $upsell_detail[0]->up_price * $upsell['qty'];
								}
								
								if(isset($upsell_detail[0]->sales_tax) && !empty($upsell_detail[0]->sales_tax)){
									$upsell_taxes = ($upsell_prices * $upsell_detail[0]->sales_tax) / 100;
									$result['product_tax'] += $upsell_taxes;
								}
								
								$result['sub_total'] += $upsell_prices;
								//$upsellPrices += $upsell_prices;
							}
							
						}
					}
				}
				
				if(!empty($result)){
					$sub_total = (isset($result['sub_total']) && !empty($result['sub_total'])) ? $result['sub_total'] : 0;
					$taxes = (isset($result['product_tax']) && !empty($result['product_tax'])) ? $result['product_tax'] : 0;
					
					$total_amount = $sub_total + $taxes;
					
					if(isset($_POST['coupon_code']) && !empty($_POST['coupon_code']) && isset($_POST['coupon_discount']) && !empty($_POST['coupon_discount'])){
					
						$is_coupon_valid = 0;
						
						
						$this->db->where('dojocart_id', $_POST['product_id']);
						$coupon = $this->query_model->getbySpecific("tbl_dojocart_coupons",'coupon_code_name',$_POST['coupon_code']);
						
						$currentDate = date('Y-m-d'); 
						
						if(!empty($coupon)){
						  if(!empty($coupon[0]->expiry_date) && $coupon[0]->expiry_date >= $currentDate){
							 
							if($coupon[0]->coupon_discount_type == "percent"){
									
									$discount_amount = ($total_amount * $coupon[0]->coupon_discount_percent) / 100;
									
									$total_amount = $total_amount - $discount_amount;
									$total_amount = number_format($total_amount,2,'.','');
								}else{
									
									$discount_amount = $coupon[0]->coupon_discount_amount;
									$total_amount = $total_amount - $discount_amount;
								}
								
							$result['discount_amount'] = $discount_amount;
						  }
						}
						
					}
					
					$result['total_amount'] = $total_amount;
					
					
					
				}
				
			}
		}
		
		//echo '<pre>result'; print_r($result); die;
		
		if(isset($_POST['amount']) && !empty($_POST['amount']) && (int)$total_amount == (int)$_POST['amount']){
			$is_amount_same = 1;
		}else{
			$errors['error'] = 'amount not matched..';
			$errors['backend amount'] = $site_currency_type.$total_amount; 
			$errors['frontend amount'] = isset($_POST['amount']) ? $site_currency_type.$_POST['amount'] : '';
			$this->saveSpamLeads($_POST, $errors);
			
			$this->query_model->redirectSpamOrder();
		}
		//echo $is_amount_same; die;
		return $is_amount_same;
		
	}
	
}

public function getMultiItemDojocartOrderAmountValid($postData = array()){
	
	$is_amount_same = 0;
	$total_amount = 0;
	//$item_taxes = 0;
	$errors = array();
//	echo '<pre>POST'; print_r($_POST); 
	$site_currency_type = $this->query_model->getSiteCurrencyType();
	$result = array();
	if(isset($_POST['product_id']) && !empty($_POST['product_id']) &&  isset($_POST['amount']) && !empty($_POST['amount'])){
		
		$this->db->select(array('id','price','show_quantity','payment_type','upsale','published','sales_taxable','sales_tax_main','coupon_code','multi_item_sales_taxable','dojocart_item'));
		$dojocartDetail = $this->query_model->getBySpecific('tbl_dojocarts','id',$_POST['product_id']);
		//echo '<pre>dojocartDetail'; print_r($dojocartDetail); die;
		if(!empty($dojocartDetail)){
			if($dojocartDetail[0]->published == 1 && $dojocartDetail[0]->dojocart_item == 1){
				
				$itemPrices = 0;
				$taxes = 0;
				$amount = 0;
				if(isset($_POST['dojocartItem']) && !empty($_POST['dojocartItem'])){
					foreach($_POST['dojocartItem'] as $item_id => $items){
						
						$this->db->select(array('id','item_title','item_price','sales_tax'));
						$this->db->where('dojocart_id',$_POST['product_id']);
						$item_detail = $this->query_model->getBySpecific('tbl_dojocart_items','id',$item_id);
						//echo '<pre>item_detail'; print_r($item_detail); 
						if(!empty($item_detail)){
							foreach($items as $item){
								$item_prices = $item_detail[0]->item_price;
								if(isset($item['qty']) && !empty($item['qty'])){
									$item_prices = $item_prices * $item['qty'];
								} 
								
								if(isset($item_detail[0]->sales_tax) && !empty($item_detail[0]->sales_tax)){
									$item_taxes = ($item_prices * $item_detail[0]->sales_tax) / 100;
									
									$taxes += $item_taxes;
								}
								
								$amount += $item_prices;
								
							}
						}
						
					}
					
					$result['product_tax'] = $taxes;
					$result['sub_total'] = $amount;
				}
				
				if($dojocartDetail[0]->sales_taxable == 1 && !empty($dojocartDetail[0]->sales_tax_main) && !empty($amount)){
					$product_tax = ($amount * $dojocartDetail[0]->sales_tax_main) / 100;
					$result['product_tax'] = $product_tax;
				}
			
				if(!empty($result)){
					$sub_total = (isset($result['sub_total']) && !empty($result['sub_total'])) ? $result['sub_total'] : 0;
					$taxes = (isset($result['product_tax']) && !empty($result['product_tax'])) ? $result['product_tax'] : 0;
					
					$total_amount = $sub_total + $taxes;
					
					if(isset($_POST['coupon_code']) && !empty($_POST['coupon_code']) && isset($_POST['coupon_discount']) && !empty($_POST['coupon_discount'])){
					
						$is_coupon_valid = 0;
						
						
						$this->db->where('dojocart_id', $_POST['product_id']);
						$coupon = $this->query_model->getbySpecific("tbl_dojocart_coupons",'coupon_code_name',$_POST['coupon_code']);
						
						$currentDate = date('Y-m-d'); 
						
						if(!empty($coupon)){
						  if(!empty($coupon[0]->expiry_date) && $coupon[0]->expiry_date >= $currentDate){
							 
							if($coupon[0]->coupon_discount_type == "percent"){
									
									$discount_amount = ($total_amount * $coupon[0]->coupon_discount_percent) / 100;
									
									$total_amount = $total_amount - $discount_amount;
									$total_amount = number_format($total_amount,2,'.','');
								}else{
									
									$discount_amount = $coupon[0]->coupon_discount_amount;
									$total_amount = $total_amount - $discount_amount;
								}
								
							$result['discount_amount'] = $discount_amount;
						  }
						}
						
					}
					
					$result['total_amount'] = $total_amount;
					
					
					
				}
				
			}
		}
		
		
		
		if(isset($_POST['amount']) && !empty($_POST['amount']) && (int)$total_amount == (int)$_POST['amount']){
			$is_amount_same = 1;
		}else{
			
			$_POST['name'] = isset($_POST['contact_name'][1]) ? $_POST['contact_name'][1] : '';
			$errors['error'] = 'amount not matched..';
			$errors['backend amount'] = $site_currency_type.$total_amount; 
			$errors['frontend amount'] = isset($_POST['amount']) ? $site_currency_type.$_POST['amount'] : '';
			$this->saveSpamLeads($_POST, $errors);
			
			$this->query_model->redirectSpamOrder();
		}
		
		return $is_amount_same;
		
	}
}

public function saveSpamLeads($data,$errors = array()){
	
	$formData = $this->query_model->setFormDataValueInFormat($_POST);
	
	$error_msg_type = '<ul>';
	foreach($errors as $error_key => $error){
		$error_msg_type .= '<li>Error '. $error_key.' - '.$error.'</li>';
	}
	$error_msg_type .= '</ul>';
	
	$insertDataArr = array();
	$ipAddress = $this->query_model->getCountryNameToIpAddress();
	$insertDataArr['name'] = isset($formData['name']) ? $formData['name'] : '';
	$insertDataArr['email'] = isset($formData['email']) ? $formData['email'] : '';
	$insertDataArr['phone'] = isset($formData['phone']) ? $formData['phone'] : '';
	$insertDataArr['program'] = isset($formData['program']) ? $formData['program'] : '';
	$insertDataArr['school'] = isset($formData['location']) ? $formData['location'] : '';
	
	$insertDataArr['message'] = isset($formData['message']) ? $error_msg_type.' Message : '.$formData['message'] : $error_msg_type;
	$insertDataArr['trial_name'] = isset($formData['trial_name']) ? $formData['trial_name'] : '';
	$insertDataArr['page_url'] = isset($_POST['page_url']) ? $_POST['page_url'] : '';
	$insertDataArr['ip_address'] = isset($ipAddress['client_ip_address']) ? $ipAddress['client_ip_address'] : '';
	$insertDataArr['country_name'] = isset($ipAddress['client_country_name']) ? $ipAddress['client_country_name'] : '';
	$insertDataArr['created_at'] = date('Y-m-d H:i:s');
	$insertDataArr['form_data'] = serialize($data);
	//echo '<pre>insertDataArr'; print_r($insertDataArr); die;
	$this->query_model->insertData("tbl_sp_leads", $insertDataArr);
	
	
}


}