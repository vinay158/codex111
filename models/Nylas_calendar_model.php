<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Nylas_calendar_model extends CI_Model{
	
	public  function appointment_calendar($nylas_calendar_api){
		
		$auth_code = $this->nylas_authorize_code($nylas_calendar_api);
			
		if(!empty($auth_code)){
			
			$access_token = $this->nylas_authorize_access_token($auth_code,$nylas_calendar_api);
			
			$calendar_result = $this->nylas_create_virtual_calendar($access_token,$nylas_calendar_api);
			
			if(isset($calendar_result['calendar_id']) && !empty($calendar_result['calendar_id'])){
				$updateData = array('access_token'=>$access_token,'calendar_id'=>$calendar_result['calendar_id'],'account_id'=>$calendar_result['account_id']);
				$this->query_model->update('tbl_nylas_calendar_api', 1, $updateData);
			}
			
			
			
		}
		
		
	}
	
	
	public  function location_appointment_calendar($nylas_calendar_api,$location_detail){
		//echo '<pre>nylas_calendar_api'; print_r($nylas_calendar_api);
		//echo '<pre>location_detail'; print_r($location_detail); 
		
		$nylas_calendar_api->account_email = $location_detail->nylas_calendar_account_email;
		$nylas_calendar_api->account_name = $location_detail->nylas_calendar_account_name;
		//echo '<pre>nylas_calendar_api'; print_r($nylas_calendar_api);
		$auth_code = $this->nylas_authorize_code($nylas_calendar_api);
		
		if(!empty($auth_code)){
			
			$access_token = $this->nylas_authorize_access_token($auth_code,$nylas_calendar_api);
			
			$calendar_result = $this->nylas_create_virtual_calendar($access_token,$nylas_calendar_api);
			
			if(isset($calendar_result['calendar_id']) && !empty($calendar_result['calendar_id'])){
				$updateData = array('nylas_calendar_access_token'=>$access_token,'nylas_calendar_calendar_id'=>$calendar_result['calendar_id'],'nylas_calendar_account_id'=>$calendar_result['account_id']);
				$this->query_model->update('tblcontact', $location_detail->id, $updateData);
			}
			
		}
		
		
	}
	
	
	public function nylas_authorize_code($nylas_calendar_api){
		
		$auth_code = '';
		$nylas_api_server_url = $this->get_nylas_api_server_url();
		
			$curl = curl_init();

			curl_setopt_array($curl, array(
			 // CURLOPT_URL => 'https://api.nylas.com/connect/authorize',
			 
			 CURLOPT_URL => $nylas_api_server_url.'/connect/authorize',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
				"client_id": "'.$nylas_calendar_api->client_id.'",
				"provider": "nylas",
				"scopes": "calendar", 
				"email": "'.$nylas_calendar_api->account_email.'",
				"name": "'.$nylas_calendar_api->account_name.'",
				"settings": {}
				}',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: text/plain'
			  ),
			));

			$response = curl_exec($curl);

			curl_close($curl);
			
			if(!empty($response)){
				$response = json_decode($response);
				
				if(isset($response->code) && !empty($response->code)){
					$auth_code = $response->code;
				}else{
					if(isset($response->error) && !empty($response->error)){
						//echo $response->message; die;
					}
				}
				
			}
		
		return $auth_code;
	}
	
public function nylas_authorize_access_token($auth_code,$nylas_calendar_api){
			$access_token = '';
			$nylas_api_server_url = $this->get_nylas_api_server_url();
			$curl = curl_init();

			curl_setopt_array($curl, array(
			 // CURLOPT_URL => 'https://api.nylas.com/connect/token',
			 
			  CURLOPT_URL => $nylas_api_server_url.'/connect/token',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
				"client_id": "'.$nylas_calendar_api->client_id.'",
				"client_secret": "'.$nylas_calendar_api->client_secret.'",
				"code": "'.$auth_code.'"
				}',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: text/plain'
			  ),
			));

			$response = curl_exec($curl);

			curl_close($curl);
			
			if(!empty($response)){
				$response = json_decode($response);
				//echo '<pre>response'; print_r($response); die;
				if(isset($response->access_token) && !empty($response->access_token)){
					$access_token = $response->access_token;
				}else{
					if(isset($response->error) && !empty($response->error)){
						//echo $response->message; die;
					}
				}
				
			}
			
		return $access_token;
}
	
	
	
public function nylas_create_virtual_calendar($access_token,$nylas_calendar_api){
			$nylas_api_server_url = $this->get_nylas_api_server_url();
			$timezone = $this->query_model->getCurrentDateTimeZone();
			$result = array();
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  //CURLOPT_URL => 'https://api.nylas.com/calendars',
			  
			  CURLOPT_URL => $nylas_api_server_url.'/calendars',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
					"name":"'.$nylas_calendar_api->account_name.'",
					"description":"",
					"location":"",
					"timezone":"'.$timezone.'"
				}',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: text/plain',
				"Authorization: Bearer $access_token"
			  ),
			));

			$response = curl_exec($curl);

			curl_close($curl);
			
			if(!empty($response)){
				$response = json_decode($response);
				//echo '<pre>response'; print_r($response);
				if(isset($response->id) && !empty($response->id)){
					$result['calendar_id'] = $response->id;
					$result['account_id'] = $response->account_id;
				}else{
					if(isset($response->error) && !empty($response->error)){
						echo $response->message; die;
					}
				}
				
			}
			
		return $result;
}

	
	
public function nylas_create_calendar_event($access_token,$calendar_id){
			$nylas_api_server_url = $this->get_nylas_api_server_url();
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  //CURLOPT_URL => 'https://api.nylas.com/events',
			  
			  CURLOPT_URL => $nylas_api_server_url.'/events',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
							"title":"Good Flow Yoga 11",
							"when" : {
								"start_time": 1598281200,
								"end_time": 1598284800
							},
							"location": "Yoga Studio 5 Westlake",
							"calendar_id": "'.$calendar_id.'",
							"participants": [
								{
									"email": "kat@spacetech.com",
									"name": "Katherine Johnson"
								}
							]
						}',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: text/plain',
				"Authorization: Bearer $access_token"
			  ),
			));

			$response = curl_exec($curl);

			curl_close($curl);
			
			if(!empty($response)){
				$response = json_decode($response);
				//echo '<pre>response'; print_r($response); die;
				if(isset($response->access_token) && !empty($response->access_token)){
					$access_token = $response->access_token;
				}else{
					if(isset($response->error) && !empty($response->error)){
						echo $response->message; die;
					}
				}
				
			}
			
		return true;
}	

public function getNylasSchedulingPages($access_tokens,$nylas_calendar_api,$request_action = ""){
	
	$scheduling_pages = array();
	
	if($nylas_calendar_api->type == 1){
		$i = 1;
		foreach($access_tokens as $access_token => $location_name){
			
			$scheduling_pages[$i] = $this->nylas_scheduling_pages($access_token,$nylas_calendar_api,$location_name,$request_action);
		$i++;
		}
	}
	//echo '<pre>scheduling_pages'; print_r($scheduling_pages); die;
	return $scheduling_pages;
}

	public function nylas_scheduling_pages($access_token,$nylas_calendar_api,$location_name,$request_action = ""){
		
		$schedulingPagesArr = array();
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://api.schedule.nylas.com/manage/pages',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'GET',
			  CURLOPT_HTTPHEADER => array(
				"Authorization: Bearer $access_token"
			  ),
			));

			$response = curl_exec($curl);

			curl_close($curl);
			
			if(!empty($response)){
				$scheduling_pages = json_decode($response);
				
				if(!empty($scheduling_pages)){
					foreach($scheduling_pages as $scheduling_page){
						
						if($request_action == "update_schedule_page"){
							
							$schedule_timezone = $scheduling_page->config->timezone;
							$dojo_timezone = $this->query_model->getCurrentDateTimeZone();
							
							if($schedule_timezone != $dojo_timezone){
								$updateEventData = array('updated_events'=>"");
								$this->query_model->update('tbl_nylas_calendar_api', 1, $updateEventData);
								
							}
							
							$is_updated = 0;
							
							$this->db->select('updated_events');
							$selected_events = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
							$selected_events = $selected_events[0];
							$updatedEventArr = array();
							if(!empty($selected_events->updated_events)){
								
								$updated_events = unserialize($selected_events->updated_events);
								foreach($updated_events as $event_id){
									$updatedEventArr[$event_id] = $event_id;
									if(in_array($scheduling_page->id ,$updated_events)){
										$is_updated = 1;
									}
								}
							}
							
							if($is_updated == 0){
								
								$schedulingPagesArr[$scheduling_page->id] = $scheduling_page;
								$schedulingPagesArr[$scheduling_page->id]->access_token = $access_token;
								
								$updatedEventArr[$scheduling_page->id] = $scheduling_page->id;
								$updateData = array('updated_events'=>serialize($updatedEventArr));
								$this->query_model->update('tbl_nylas_calendar_api', 1, $updateData);
								
							}
							
						}else{ 
							$schedulingPagesArr[$scheduling_page->id]['id'] = $scheduling_page->id;
							$schedulingPagesArr[$scheduling_page->id]['name'] = ($nylas_calendar_api->multi_calendar_check == 1) ? $scheduling_page->config->event->title.' - '.$location_name : $scheduling_page->config->event->title ;
							$schedulingPagesArr[$scheduling_page->id]['slug'] = $scheduling_page->slug;
							$schedulingPagesArr[$scheduling_page->id]['access_token'] = $access_token;
							$schedulingPagesArr[$scheduling_page->id]['slug'] = $scheduling_page->slug;
							//$schedulingPagesArr[$scheduling_page->id]['location'] = $scheduling_page->config->event->location;
							//$schedulingPagesArr[$scheduling_page->id]['event_name'] = ($nylas_calendar_api->multi_calendar_check == 1) ? $scheduling_page->config->event->title : $scheduling_page->config->event->title ;
						}
						
					}
				}
			}
		
		return $schedulingPagesArr;
	}


	
public function updateNylasSchedulingPage($scheduling_page,$nylas_calendar_api){
	
	if($nylas_calendar_api->type == 1 && !empty($scheduling_page)){
		$access_token = $scheduling_page->access_token;
		$scheduling_page_id = $scheduling_page->id;
		//$event_name = $scheduling_page['event_name'];
		//$timezone = $this->query_model->getCurrentDateTimeZone();
		//echo '<pre>scheduling_page_object'; print_r($scheduling_page); die;
		$scheduling_page_object = json_encode($scheduling_page);
		
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://api.schedule.nylas.com/manage/pages/'.$scheduling_page_id,
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'PUT',
			  CURLOPT_POSTFIELDS =>"$scheduling_page_object",
			  CURLOPT_HTTPHEADER => array(
				"Authorization: Bearer $access_token",
				'Content-Type: application/json'
			  ),
			));

			$response = curl_exec($curl);

			curl_close($curl);
			
			if(!empty($response)){
				$response = json_decode($response);
				//echo '<prE>response'; print_r($response); die;
				if(isset($response->id) && isset($response->config->event->title) ){
					//echo 'Updated event id -'.$response->id.' and event name is -'.$response->config->event->title.'<br/>';
				}
			}
	}
}


public function getNylasCalendarEvents($calendar_ids,$nylas_calendar_api){
	
	if($nylas_calendar_api->type == 1){
		$i = 1;
		foreach($calendar_ids as $access_token => $calendar_id){
			$this->nylas_events_by_calendar_id($calendar_id,$access_token,$nylas_calendar_api);
		$i++;
		}
	}
	return true;
}

public function get_nylas_api_server_url(){
	
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	
	$nylas_api_server_url = 'https://api.nylas.com';
	if(!empty($nylas_calendar_api)){
		if($nylas_calendar_api[0]->type == 1 && !empty($nylas_calendar_api[0]->api_server_url)){
			$nylas_api_server_url = $nylas_calendar_api[0]->api_server_url;
		}
	}
	
	return $nylas_api_server_url;
}
public function nylas_events_by_calendar_id($calendar_id,$access_token,$nylas_calendar_api){
	
	if(!empty($calendar_id) && !empty($access_token)){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		$nylas_api_server_url = $this->get_nylas_api_server_url();
		
		$curl = curl_init();

		curl_setopt_array($curl, array(
		  //CURLOPT_URL => 'https://api.nylas.com/events?calendar_id='.$calendar_id,
		  
		  CURLOPT_URL => $nylas_api_server_url.'/events?calendar_id='.$calendar_id,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'GET',
		  CURLOPT_HTTPHEADER => array(
			'Content-Type: application/json',
			"Authorization: Bearer $access_token"
		  ),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		
		if(!empty($response)){
			$response = json_decode($response);
			
			foreach($response as $event){
				
				$eventData = array();
				$eventData['event_id'] = $event->id;
				$eventData['calendar_id'] = $event->calendar_id;
				$eventData['start_time'] = isset($event->when->start_time) ? date('Y-m-d H:i:s',$event->when->start_time) : '' ;
				$eventData['end_time'] = isset($event->when->end_time) ? date('Y-m-d H:i:s',$event->when->end_time) : '' ;
				
				if(isset($event->participants) && !empty($event->participants)){
					$i = 1;
					$other_participants = array();
					foreach($event->participants as $participant){
						
						if($i == 1){
							$eventData['participant_name'] = $participant->name;
							$eventData['participant_email'] = $participant->email;
						}else{
							if($i != 2){
								$other_participants[] = $participant->email;
							}
						}
						$i++;
					}
					
					$eventData['other_participants'] = !empty($other_participants) ? serialize($other_participants) : '';
					
				}
				
				$description = !empty($event->description) ? trim($event->description) : '';
				$description = trim(substr($description, 0, strpos($description, "To make changes")));
				$serial_number = str_replace(array('Serial Number: ','Unique Lead: '),'',$description);
				$serial_number = !empty($serial_number) ? hex2bin($serial_number) : '';
				
				if(!empty($serial_number)){
					$serial_number = explode('~',$serial_number);
					$eventData['lead_type'] = isset($serial_number[0]) ? $serial_number[0] : '';
					$eventData['lead_id'] = isset($serial_number[1]) ? $serial_number[1] : '';
					
				}
				
				$eventData['created'] = date('Y-m-d H:i:s');
				
				$exit_record = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$eventData['event_id']);
				
				if(empty($exit_record)){
					$this->query_model->insertData('tbl_nylas_calendar_events', $eventData);
					
					echo 'Inserted new event id -'.$eventData['event_id'].'<br/>';
				}
				
				//echo '<pre>eventData'; print_r($eventData); die;
			}
		}
	}
		
}

public function nylas_create_webhook($client_id,$client_secret,$webhook_url,$password=""){
		$nylas_api_server_url = $this->get_nylas_api_server_url();
		$curl = curl_init();

			curl_setopt_array($curl, array(
			 // CURLOPT_URL => "https://api.nylas.com/a/$client_id/webhooks/",
			 
			  CURLOPT_URL => $nylas_api_server_url."/a/$client_id/webhooks/",
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_USERPWD => $client_secret . ":" . $password,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
				"callback_url": "'.$webhook_url.'",
				"triggers": ["event.created","event.updated","event.deleted"],
				"state": "active"
			}',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json',
				//'Authorization: Basic OXBpeDJnb3A4Y3EyeTBqY2E5dDZpdWJpcTo=' 
			  ),
			));

			$response = curl_exec($curl);

			curl_close($curl);
			
			if(!empty($response)){
				$response = json_decode($response);
				
				if(isset($response->id) && !empty($response->id)){
					$updateData['is_webhook_created'] = 1;
					$this->query_model->update('tbl_nylas_calendar_api', 1, $updateData);
				}
			}
}

public function updateNylasEventByEventId($event_id,$account_id,$access_token = ''){
	
	if($_SERVER['HTTP_HOST'] == "localhost"){
		$access_token = "m0CGSgZJcTLwckFDXbN9PlVhJEOQ0q";
	}
	
	if(!empty($event_id) && !empty($account_id) && !empty($access_token)){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		$nylas_api_server_url = $this->get_nylas_api_server_url();
		
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  //CURLOPT_URL => "https://api.nylas.com/events/$event_id",
			  CURLOPT_URL => $nylas_api_server_url."/events/$event_id",
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'GET',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json',
				"Authorization: Bearer $access_token"
			  ),
			));

			$response = curl_exec($curl);

			curl_close($curl);
			if(!empty($response)){
				
				$event = json_decode($response);
				//echo '<pre>event'; print_r($event); die; 
				if(isset($event->id) && !empty($event->id)){
					
						$this->db->select('participant_email');
						$this->db->where('event_status','confirmed');
						$allEventEmails = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$event->id);
						$eventEmailsArr = array();
						if(!empty($allEventEmails)){
							foreach($allEventEmails as $event_email){
								$eventEmailsArr[$event_email->participant_email] = $event_email->participant_email;
							}
						}
						
						$participantsEmails = array();
						if(isset($event->participants) && !empty($event->participants)){
							foreach($event->participants as $participant){
								$participant_email = trim($participant->email);
								$participantsEmails[$participant_email] = $participant_email;
							}
						}
						
						$is_cancel_event = 0;
						$cancelled_email = '';
						if(!empty($eventEmailsArr) && !empty($participantsEmails)){
							foreach($eventEmailsArr as $booked_email){
								
								if(!in_array($booked_email, $participantsEmails)){
									$is_cancel_event = 1;
									$cancelled_email = $booked_email;
									//echo 'booked_email=====>'.$booked_email;
								}
							}	
						}
						
						
						//echo '<pre>eventEmailsArr'; print_r($eventEmailsArr); die;
						
						$eventData = array();
						$eventData['event_id'] = $event->id;
						$eventData['calendar_id'] = $event->calendar_id;
						$eventData['account_id'] = $account_id;
						$eventData['event_location'] = isset($event->location) ? $event->location : '';
						//$eventData['event_owner'] = isset($event->owner) ? $event->owner : '';
						$event_owner = isset($event->owner) ? $event->owner : '';
						$event_owner_email = '';
						$participant_email = '';
						$event_status = isset($event->status) ? $event->status : '';
						$eventData['event_status'] = $event_status;
						$eventData['event_title'] = isset($event->title) ? $event->title : '';
						$eventData['start_time'] = isset($event->when->start_time) ? date('Y-m-d H:i:s',$event->when->start_time) : '' ;
						$eventData['end_time'] = isset($event->when->end_time) ? date('Y-m-d H:i:s',$event->when->end_time) : '' ;
						
						if(!empty($event_owner)){
							if (preg_match('/<(.*?)>/', $event_owner, $match) == 1) {
								$event_owner_email = $match[1];
								$event_owner = str_replace(array('<','>',$event_owner_email),'',$event_owner);
							}
						}
						
						
						$eventData['event_owner'] = $event_owner;
						$eventData['event_owner_email'] = $event_owner_email;
						$url_query_string = '';
						$location_name = '';
						if(isset($event->participants) && !empty($event->participants)){
							$i = 1;
							$other_participants = array();
							foreach($event->participants as $participant){
								
								if($i == 1){
									$eventData['participant_name'] = trim($participant->name);
									$eventData['participant_email'] = trim($participant->email);
									//$eventData['participant_phone'] = trim($participant->phone_number);
									
									$participant_phone_number = '';
									if(isset($participant->phone_number) && !empty($participant->phone_number)){
									    $participant_phone_number = $participant->phone_number;
										$location_name = trim($participant->comment);
									}else{
										$description = !empty($event->description) ? trim($event->description) : '';
										$participant_phone_number = trim(substr($description, 0, strpos($description, "Location:")));
										$participant_phone_number =  str_replace(array('Phone Number:','<br>'),'',trim($participant_phone_number));
										
										$location_name = trim(str_replace(array('Phone Number:','<br>',$participant_phone_number,'Location:'),'',$description));
										
									}
									$eventData['participant_phone'] = trim($participant_phone_number);
									$participant_email = $eventData['participant_email']; 
									
									
									$url_query_string .= '?prefilled=true&name='.trim($participant->name).'&email='.trim($participant->email).'&phone_number='.$participant_phone_number;
								}else{
									if($i != 2){
										$other_participants[] = $participant->email;
									}
								}
								$i++;
								
								
							}
							
							$eventData['other_participants'] = !empty($other_participants) ? serialize($other_participants) : '';
							
						}
						
						/*$description = !empty($event->description) ? trim($event->description) : '';
						$phone_number = trim(substr($description, 0, strpos($description, "To make changes")));
						$phone_number =  str_replace(array('Phone Number:'),'',trim($phone_number));*/
						
						$this->db->select(array('type','multi_calendar_check'));
						$nylas_calendar_api = $this->query_model->getByTable('tbl_nylas_calendar_api');
						
						$location_id = 0;
						if($nylas_calendar_api[0]->type == 1){
							if($nylas_calendar_api[0]->multi_calendar_check == 1){
								
								/*$location_name =  substr($phone_number, strpos($phone_number, 'Location:'));
								
								$phone_number = str_replace($location_name,'',$phone_number);
								$location_name = trim(str_replace(array('Location:','<br>'),'',trim($location_name)));*/
								
								if(!empty($location_name)){
									if($_SERVER['HTTP_HOST'] == "localhost"){
										$location_name = "dojo multi nylas";
									}
									$this->db->select(array('id'));
									$location_detail = $this->query_model->getBySpecific('tblcontact','name',$location_name);
									
									$location_id = !empty($location_detail) ? $location_detail[0]->id : 0;
									
									
								}
							}
						}
						
						$eventData['location_id'] = $location_id;
						
						/*$eventData['participant_phone'] = !empty($phone_number) ? trim(str_replace('<br>','',$phone_number)) : '';
						if(!empty($eventData['participant_phone'])){
							$url_query_string .= '&phone='.trim($phone_number);
						}*/
						
						if(!empty($eventData['location_id'])){
							$this->db->select(array('name'));
							$location_detail = $this->query_model->getBySpecific('tblcontact','id',$eventData['location_id']);
							$location_detail_name = !empty($location_detail) ? $location_detail[0]->name : '';
							$url_query_string .= '&comment='.trim($location_detail_name).'&comment_readonly=true';
						}
						
						/*$description = trim(substr($description, 0, strpos($description, "To make changes")));
						$serial_number = str_replace(array('Phone Number:'.$phone_number,'Serial Number:','Unique Lead:'),'',$description);
						if(!empty($serial_number)){
							$url_query_string .= '&serial_number='.trim($serial_number);
						}
						$serial_number = !empty($serial_number) ? hex2bin(trim($serial_number)) : '';
						
						if(!empty($serial_number)){
							
							$serial_number = explode('~',$serial_number);
							$eventData['lead_type'] = isset($serial_number[0]) ? $serial_number[0] : '';
							$eventData['lead_id'] = isset($serial_number[1]) ? $serial_number[1] : '';
							
						}*/
						
						$url_query_string = str_replace(' ','%20',$url_query_string);
						$reschedule_url = '';
						$cancel_url = '';
						/*preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $event->description, $eventUrls);
						if(isset($eventUrls[0]) && !empty($eventUrls[0])){
							foreach($eventUrls[0] as $url){
								if(!empty($url)){
									$request_url = parse_url($url);
									if(isset($request_url['path']) && !empty($request_url['path'])){
										if (strpos($request_url['path'], '/reschedule/') !== false) {
											$reschedule_url = $request_url['scheme'] . '://' . $request_url['host'] . (isset($request_url['path'])?$request_url['path']:'').$url_query_string;
										}elseif (strpos($request_url['path'], '/cancel/') !== false) {
											$cancel_url = $request_url['scheme'] . '://' . $request_url['host'] . (isset($request_url['path'])?$request_url['path']:'').$url_query_string;
										}
									}
								}
								
							} 
						}*/
						
						
						$eventData['event_reschedule_url'] = $reschedule_url;
						$eventData['event_cancel_url'] = $cancel_url;
						
						$eventData['created'] = date('Y-m-d H:i:s');
						//echo '<pre>eventData'; print_r($eventData); die;
						$eventType = array();
						if(isset($eventData['lead_type']) && !empty($eventData['lead_type']) && isset($eventData['lead_id']) && !empty($eventData['lead_id'])){
							//$eventData['lead_id'] = 370;
							$this->db->order_by('id','desc');
							$this->db->limit(1);
							$this->db->select(array('id','event_id','event_status','lead_id','lead_type'));
							$this->db->where('event_status','confirmed');
							$this->db->where('lead_id',$eventData['lead_id']);
							$exit_old_event = $this->query_model->getBySpecific('tbl_nylas_calendar_events','lead_type',$eventData['lead_type']);
							//echo '<prE>exit_old_event'; print_r($exit_old_event); die;
							if(!empty($exit_old_event)){
								$eventType['exit_event'] = 1;
								$eventType['exit_event_type'] = (isset($event->status) && $event->status == "cancelled") ? "cancelled" : 'reschedule';
								$eventType['exit_event_id'] = $exit_old_event[0]->event_id;
								
							}
						}
						
						if($is_cancel_event == 1 && !empty($cancelled_email)){
							$participant_email = $cancelled_email;
							$event_status = "cancelled";
						}
						
						if(!empty($participant_email)){
						    $this->db->where('participant_email',$participant_email);
						}
						$event_record = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$eventData['event_id']);
						
						if(empty($event_record)){
							
							if(isset($eventType['exit_event']) && $eventType['exit_event'] == 1){
								if(isset($eventType['exit_event_type']) && $eventType['exit_event_type'] == "reschedule"){
									$exit_event_id = (isset($eventType['exit_event_id']) && !empty($eventType['exit_event_id'])) ? $eventType['exit_event_id'] : '';
									
									$updateEventData = array('event_status'=>'cancelled');
									$this->query_model->update('tbl_nylas_calendar_events', $exit_old_event[0]->id, $updateEventData);
									
									$eventData['canceled_event_id'] = $exit_event_id;
								}
							}
							
							$this->query_model->insertData('tbl_nylas_calendar_events', $eventData);
							
							if(!empty($participant_email)){
    						    $this->db->where('participant_email',$participant_email);
    						}
							$event_record = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$eventData['event_id']);
							
							
							
							
							if(!empty($event_record)){
								
								$event_record = $event_record[0];
								
								$template_type = (isset($eventType['exit_event_type']) && $eventType['exit_event_type'] == "reschedule") ? 'reschedule_event' : "day_1";
								/*if($event_record->event_status == "cancelled"){
									$template_type = "cancel_event";
								}*/
								
								sleep(30);
								$this->updateNylasRescheduleUrl($event_record->id,$event_record->event_id,$url_query_string);
								
								$this->sendEventEmailToSparkpostApi($event_record,$template_type,$event_id,$access_token); 
								$this->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
								
							}
							
						}else{
							
							$event_record = $event_record[0];
							//echo '<pre>event_record'; print_r($event_record); die;
							/*if($_SERVER['HTTP_HOST'] == "localhost"){
								
								$template_type = "cancel_event";
								$this->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
								
								//die('passnew msg');
							}*/
							
							
							if($event_status == "cancelled"){
								
								$template_type = "cancel_event";
								
								//sleep(30);
								$this->updateNylasRescheduleUrl($event_record->id,$event_record->event_id,$url_query_string);
								
								$this->sendEventEmailToSparkpostApi($event_record,$template_type,$event_id,$access_token); 
								$this->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
								
								$updateEventData = array('event_status'=>'cancelled');
								$this->query_model->update('tbl_nylas_calendar_events', $event_record->id, $updateEventData);
								
								
							}
							
						}
					
					
					
					
					
					if($_SERVER['HTTP_HOST'] == "localhost"){
						
						//echo '<pre>event_record'; print_r($event_record); die;
						$template_type = "day_1";
						//$this->sendEventEmailToSparkpostApi($event_record,$template_type,$event_id,$access_token); 	
						$this->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
					}
					
					/*$template_type = "day_1";
					$this->sendEventEmailToSparkpostApi($event_record,$template_type,$event_id,$access_token); 
					$this->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
					*/
					
				} // die('result pass');
			}
	}
}

public function updateNylasRescheduleUrl($id,$event_id,$url_query_string = ''){
	
	$file_name = 'reminders.txt';
	
	$reminder_file_path = "upload/nylas_event_ics_files/$event_id/$file_name";
	
	if (file_exists($reminder_file_path)) {
		
		$bookingdata = '';
		$myfile = fopen("upload/nylas_event_ics_files/$event_id/$file_name", "r") or die("Unable to open file!");
		$bookingdata =  fread($myfile,filesize("upload/nylas_event_ics_files/$event_id/$file_name"));
		fclose($myfile);
		
		if(!empty($bookingdata)){
			
			$bookingdata = json_decode($bookingdata);
			$updateEventData = array();
			//$updateEventData['event_reschedule_url'] = 'https://schedule.nylas.com/'.$bookingdata->schedular_slug.'/reschedule/'.$bookingdata->edit_hash.$url_query_string;
			$updateEventData['event_cancel_url'] = 'https://schedule.nylas.com/'.$bookingdata->schedular_slug.'/cancel/'.$bookingdata->edit_hash.$url_query_string;
			$updateEventData['edit_hash'] = $bookingdata->edit_hash;
			$this->query_model->updateData('tbl_nylas_calendar_events','id', $id, $updateEventData);
		}
	}
}


public function sendEventEmailToSparkpostApi($event_record = '',$template_type,$event_id,$access_token = ''){
	
	if($_SERVER['HTTP_HOST'] == "localhost"){
		$access_token = "m0CGSgZJcTLwckFDXbN9PlVhJEOQ0q";
	}
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
	$elasticEmailDetail =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
	$active_local_email = $this->query_model->is_active_local_email_autoresponder();
	$appointment_calendar_api = $this->query_model->appointment_calendar_api();
	
	$emailAutoReseponderApi = array();
	if($appointment_calendar_api['type'] == 1 && $appointment_calendar_api['calendar_api'] == "dojo_calendar"){
		
		$this->db->select(array('is_active_campaign','is_mailchimp'));
		$dojo_calendar_api  = $this->query_model->getbySpecific('tbl_dojo_calendar_api', 'id', 1);
		
		if(!empty($dojo_calendar_api)){
			if($dojo_calendar_api[0]->is_active_campaign == 1){
				$emailAutoReseponderApi['email_api'] = 'active_campaign';
			}elseif($dojo_calendar_api[0]->is_mailchimp == 1){
				$emailAutoReseponderApi['email_api'] = 'mailchimp';
			}
		}
	}
	
	//echo '<pre>appointment_calendar_api'; print_r($emailAutoReseponderApi); die;
	$check_active_email_api = $this->query_model->checkActiveEmailApi();
	
	$flow_table_name = (isset($check_active_email_api['flow_table_name']) && !empty($check_active_email_api['flow_table_name'])) ? $check_active_email_api['flow_table_name'] : '';
		
	$template_table_name = (isset($check_active_email_api['template_table_name']) && !empty($check_active_email_api['template_table_name'])) ? $check_active_email_api['template_table_name'] : '';
	
	$active_api = (isset($check_active_email_api['active_api']) && !empty($check_active_email_api['active_api'])) ? $check_active_email_api['active_api'] : '';
	
	$is_email_api_active = 0;
	if(!empty($sparkPostDetail) && $sparkPostDetail[0]->type == 1 && !empty($sparkPostDetail[0]->api_key)){
		$is_email_api_active = 1;
	}elseif(!empty($elasticEmailDetail) && $elasticEmailDetail[0]->type == 1 && !empty($elasticEmailDetail[0]->api_key)){
		$is_email_api_active = 1;
	}
	
	if($active_local_email == 1){
		$is_email_api_active = 1;
	}
	
		if($is_email_api_active == 1){
			
			if($is_email_api_active == 1){
				
				if(!empty($event_record)){
					//echo '<pre>event_record=>'; print_r($event_record); die;
					$lead_type = (isset($event_record->lead_type) && !empty($event_record->lead_type)) ? $event_record->lead_type : '';
					$lead_id = (isset($event_record->lead_id) && !empty($event_record->lead_id)) ? $event_record->lead_id : '';
					$user_name = (isset($event_record->participant_name) && !empty($event_record->participant_name)) ? $event_record->participant_name : '';
					$user_email = (isset($event_record->participant_email) && !empty($event_record->participant_email)) ? $event_record->participant_email : '';
					$participant_email = $user_email;
					
					$table_name = "tblorders";
					if($lead_type == "contact_us"){
						$table_name = "tblcontactusleads";
					}
					
					//$this->db->select(array('id','phone','email'));
					//$order_detail = $this->query_model->getBySpecific($table_name,'id',$lead_id);
					//echo '<prE>order_detail'; print_r($order_detail); die;
					
					//if(!empty($order_detail)){
						
						//$order_detail = $order_detail[0];
						
						$sparkpost_mail_flow = $this->query_model->getBySpecific($flow_table_name,'is_calendar_flow',1);
						
						$this->db->limit(1);
						$this->db->order_by('id','desc');
						$this->db->select(array('id','name','email'));
						//$this->db->where('lead_id',$order_detail->id);
						$this->db->where('email_api',$check_active_email_api['active_api']);
						$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$event_record->participant_email);
						
						//echo '<pre>sparkpost_user_detail'; print_r($sparkpost_user_detail); die;
						
						if(empty($sparkpost_user_detail)){
							$sparkPostUserArr = array();
							$sparkPostUserArr['name'] = $event_record->participant_name;
							$sparkPostUserArr['email'] =  $event_record->participant_email;
							$sparkPostUserArr['lead_type'] = $event_record->lead_type;
							$sparkPostUserArr['lead_id'] = $event_record->lead_id;
							$sparkPostUserArr['mail_template_type'] = $template_type;
							$sparkPostUserArr['is_stop_mail'] = 0;
							$sparkPostUserArr['email_flows_status'] = "pending";
							$sparkPostUserArr['created'] = date('Y-m-d H:i:s');
							$sparkPostUserArr['last_updated_date'] = date('Y-m-d H:i:s');
							if(!empty($sparkpost_mail_flow)){
								$sparkPostUserArr['mail_flow_id'] = $sparkpost_mail_flow[0]->id;
							}
							$sparkPostUserArr['email_api'] = $check_active_email_api['active_api'];
							
							if($active_local_email == 1){
								//$sparkPostUserArr['is_local_email_user'] = 1;
							}
							
							$this->query_model->insertData('tbl_sparkpost_mail_users',$sparkPostUserArr);
							
							$this->db->limit(1);
							$this->db->order_by('id','desc');
							$this->db->select(array('id','name','email'));
							//$this->db->where('lead_id',$order_detail->id);
							$this->db->where('email_api',$check_active_email_api['active_api']);
							$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$event_record->participant_email);
						}
						
						//echo '<pre>sparkpost_user_detail==>'; print_r($sparkpost_user_detail); die;
						
						$multi_elastic_result = $this->query_model->elasticEmailSingleOrMultiLocation($event_record->location_id);
						//echo '<pre>multi_elastic_result'; print_r($multi_elastic_result); die;
						
						
						if(!empty($sparkpost_mail_flow) && !empty($sparkpost_user_detail)){
							
							$this->db->select(array('id','mail_flow_id','template_type'));
							$this->db->where("status",1);
							$this->db->where("mail_flow_id",$sparkpost_mail_flow[0]->id);
							$this->db->where("template_type !=","reschedule_event");
							$this->db->where("template_type !=","cancel_event");
							//$this->db->where("template_type !=","day_1");
							$this->db->where("template_type >",$template_type);
							$this->db->order_by('template_type','desc');
							$this->db->limit(1);
							$last_email_flow = $this->query_model->getByTable($template_table_name);
							
							$last_email_template_type = !empty($last_email_flow) ? $last_email_flow[0]->template_type : $template_type;
							
							
							$this->db->where('status',1);
							$mail_template_type = $template_type;
							$this->db->where('template_type',$mail_template_type);
							$sparkpost_mail_template = $this->query_model->getBySpecific($template_table_name,'mail_flow_id',$sparkpost_mail_flow[0]->id);
							
							if(!empty($sparkpost_mail_template)){
								
								$mail_subject = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->subject, $event_record->event_id,$participant_email);
								
								$mail_template = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->description, $event_record->event_id,$participant_email);
								
							//echo '<pre>mail_template'; print_r($mail_template); die;	
								
								
								/*if (!file_exists('upload/nylas_event_ics_files/'.$event_record->event_id)) { 
								
									$event_ics_file = $this->nylas_generate_event_ics_file($event_id,$access_token);
								}else{
									
									$event_ics_file = "invite.ics";
								}*/
								
								if($template_type == "day_1" || $template_type == "cancel_event" || $template_type == "reschedule_event"){
									
									$event_ics_file = '';
									if($appointment_calendar_api['type'] == 1){
										if($appointment_calendar_api['calendar_api'] == "dojo_calendar"){
											$event_ics_file = $this->dojo_calendar_generate_event_ics_file($event_id,$participant_email);
										}elseif($appointment_calendar_api['calendar_api'] == "nylas_calendar"){
											$event_ics_file = $this->nylas_generate_event_ics_file($event_id,$access_token);
										}
									}
								}else{
									$event_ics_file = 'invite.ics';
								}
								
								
								
								$requestData = array(
													'recipient_name' => $user_name,
													'recipient_email' => $user_email,
													'subject' => $mail_subject,
													'mail_template' => $mail_template,
													'mail_template_id' => $sparkpost_mail_template[0]->template_id,
													'is_calendar_template' => 1,
													'event_ics_file' => $event_ics_file,
													'event_id' => $event_record->event_id,
													'template_id' => $sparkpost_mail_template[0]->id,
													'participant_email' => $participant_email
													);
							
								$this->load->model("elastic_mail_model");
								$this->load->model("local_mail_model");
								$this->load->model("sparkpost_mail_model");
								
								if(!empty($emailAutoReseponderApi)){
									
									$request_result['response'] = 1;
									$request_result['transaction_id'] = '';
									$request_result['email_id'] = uniqid();
									
									if($emailAutoReseponderApi['email_api'] == "active_campaign"){
										
										$this->sendBookingOnActiveCampaign($event_record->id);
									
									}elseif($emailAutoReseponderApi['email_api'] == "mailchimp"){
										
										$this->sendBookingOnMailchimp($event_record->id);
									}
									
								}else{
									
									if($check_active_email_api['active_api'] == "elastic_mail"){
									
										$request_result = $this->elastic_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
									}elseif($check_active_email_api['active_api'] == "local_email"){
										
										$request_result = $this->local_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
										
									}else{
										
										$request_result = $this->sparkpost_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
									}
								}
						
								
								
								if(isset($request_result['response']) && $request_result['response'] == 1){
												
									if(isset($request_result['email_id']) && !empty($request_result['email_id'])){
										
										$insertData = array();
										$insertData['user_id'] = $sparkpost_user_detail[0]->id;
										$insertData['sent_email_id'] = $request_result['email_id'];
										$insertData['transaction_id'] = isset($request_result['transaction_id']) ? $request_result['transaction_id'] : '';
										$insertData['is_rejected_email'] = isset($request_result['is_rejected_email']) ? $request_result['is_rejected_email'] : 0;
										$insertData['is_accepted_email'] = isset($request_result['is_accepted_email']) ? $request_result['is_accepted_email'] : 1;
										$insertData['mail_flow_id'] = $sparkpost_mail_flow[0]->id;
										$insertData['mail_template_type'] = $mail_template_type;
										$insertData['created'] = date('Y-m-d H:i:s');
										$insertData['calendar_event_id'] = $event_record->event_id;
										$insertData['booking_id'] = $event_record->id;
										$insertData['user_type'] = 'user';
										
										$this->query_model->insertData('tbl_sparkpost_sent_mails', $insertData);
										
										
										$updateEventData = array();
										$updateEventData['email_template_type'] = $mail_template_type;
										$updateEventData['email_flows_status'] = ($mail_template_type == $last_email_template_type || $mail_template_type == "cancel_event") ? 'all_sent' : 'pending';
										$updateEventData['email_flow_id'] = $sparkpost_mail_flow[0]->id;
										$updateEventData['email_last_updated_date'] = date('Y-m-d H:i:s');
										//echo '<pre>updateEventData'; print_r($updateEventData); die;
										$this->query_model->update('tbl_nylas_calendar_events', $event_record->id, $updateEventData);
									}
								}
								
								
								/************ Admin Email ***********/
													
								$admin_mail_subject = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->admin_subject, $event_record->event_id,$participant_email);
										
								$admin_mail_template = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->admin_description, $event_record->event_id,$participant_email);
								
								//$event_ics_file = $this->nylas_generate_event_ics_file($event_id,$access_token);
								$this->db->select(array('title','email'));
								$site_setting = $this->query_model->getBySpecific('tblsite','id',1);
								
								$admin_user_name = $site_setting[0]->title;
								
								$admin_user_email = ($_SERVER['HTTP_HOST'] == "localhost") ? 'dojodeveloper158@gmail.com' : $site_setting[0]->email;
								
								$this->db->select(array('type','multi_calendar_check','multi_contact_email_checkbox'));
								$nylas_api_detail = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
								
								$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($event_record->location_id);
								
								
								if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id']) && $appointment_calendar_api['multi_contact_email_checkbox'] == 1){
									$this->db->select(array('id','email'));
									$contact_detail = $this->query_model->getBySpecific('tblcontact','id',$multi_nylas_result['location_id']);
									$admin_user_email = !empty($contact_detail) ? $contact_detail[0]->email : $site_setting[0]->email;
								}
								
								/*if($multi_elastic_result['is_multi_elastic_email'] == 1  && !empty($multi_elastic_result['location_id'])){
									$this->db->select(array('id','email'));
									$contact_detail = $this->query_model->getBySpecific('tblcontact','id',$multi_elastic_result['location_id']);
									$admin_user_email = !empty($contact_detail) ? $contact_detail[0]->email : $site_setting[0]->email;
								}
								
								if($active_local_email == 1){
									$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($event_record->location_id);
									if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
										$this->db->select(array('id','email'));
										$contact_detail = $this->query_model->getBySpecific('tblcontact','id',$multi_nylas_result['location_id']);
										$admin_user_email = !empty($contact_detail) ? $contact_detail[0]->email : $site_setting[0]->email;
										
									}
								}*/
								
								
								
								//echo $admin_user_email; die;
								$requestData = array(
											'recipient_name' => $admin_user_name,
											'recipient_email' => $admin_user_email,
											'subject' => $admin_mail_subject,
											'mail_template' => $admin_mail_template,
											'mail_template_id' => $sparkpost_mail_template[0]->admin_template_id,
											'is_calendar_template' => 1,
											'event_ics_file' => $event_ics_file,
											'event_id' => $event_record->event_id,
											'template_id' => $sparkpost_mail_template[0]->id,
											'is_admin_mail' => 1,
											'participant_email' => $participant_email
											);
											
								if($check_active_email_api['active_api'] == "elastic_mail"){
									
									//$this->load->model("elastic_mail_model");
									
									//$request_result = $this->elastic_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
									
									$request_result = $this->local_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
									
								}elseif($check_active_email_api['active_api'] == "local_email"){
								
									//$this->load->model("local_mail_model");
									$request_result = $this->local_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
									
								}else{
									
									//$this->load->model("sparkpost_mail_model");
									
									$request_result = $this->sparkpost_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
								}
								
								
								if(isset($request_result['response']) && $request_result['response'] == 1){
												
									if(isset($request_result['email_id']) && !empty($request_result['email_id'])){
										
										$insertData = array();
										$insertData['user_id'] = $sparkpost_user_detail[0]->id;
										$insertData['sent_email_id'] = $request_result['email_id'];
										$insertData['transaction_id'] = isset($request_result['transaction_id']) ? $request_result['transaction_id'] : '';
										$insertData['is_rejected_email'] = isset($request_result['is_rejected_email']) ? $request_result['is_rejected_email'] : 0;
										$insertData['is_accepted_email'] = isset($request_result['is_accepted_email']) ? $request_result['is_accepted_email'] : 1;
										$insertData['mail_flow_id'] = $sparkpost_mail_flow[0]->id;
										$insertData['mail_template_type'] = $mail_template_type;
										$insertData['created'] = date('Y-m-d H:i:s');
										$insertData['calendar_event_id'] = $event_record->event_id;
										$insertData['booking_id'] = $event_record->id;
										$insertData['user_type'] = 'admin';
										
										$this->query_model->insertData('tbl_sparkpost_sent_mails', $insertData);
									}
								}
								
							}
						}
						//die('passs1');
						//echo '<pre>sparkpost_mail_flow'; print_r($insertData); die;
						
					//}
				}
			}
		}
}

public function sendTwilioMsgFromTwilioApi($event_record = '',$template_type){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	$appointment_calendar_api = $this->query_model->appointment_calendar_api();
	
	if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1 && !empty($appointment_calendar_api) && $appointment_calendar_api['type'] == 1){
		
		if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
			//echo '<pre>msg event_record'; print_r($event_record); die;
			if(!empty($event_record)){
				
				$lead_type = (isset($event_record->lead_type) && !empty($event_record->lead_type)) ? $event_record->lead_type : '';
				$lead_id = (isset($event_record->lead_id) && !empty($event_record->lead_id)) ? $event_record->lead_id : '';
				$user_name = (isset($event_record->participant_name) && !empty($event_record->participant_name)) ? $event_record->participant_name : '';
				$user_email = (isset($event_record->participant_email) && !empty($event_record->participant_email)) ? $event_record->participant_email : '';
				$participant_email = $user_email;
				
				$table_name = "tblorders";
				if($lead_type == "contact_us"){
					$table_name = "tblcontactusleads";
				}
				
				if($_SERVER['HTTP_HOST'] == "localhost"){
					//$event_record->participant_phone = '3472270005';
				}
				//$this->db->select(array('id','phone'));
				//$order_detail = $this->query_model->getBySpecific($table_name,'id',$lead_id);
			
				//if(!empty($order_detail)){
					
					//$order_detail = $order_detail[0];
				
					$multi_twilio_result = $this->query_model->twilioSingleOrMultiLocation($event_record->location_id);
					$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($event_record->location_id);
					//echo '<pre>multi_twilio_result'; print_r($multi_twilio_result); die;
					$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
					$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','appointment_calendar_sms');
					
					$participant_phone = str_replace(array('(',')','-',' '),'',$event_record->participant_phone);
					$this->db->select(array('id','name','phone','location_id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
					$this->db->limit(1);
					$this->db->order_by('id','desc');
					//if($multi_nylas_result['is_multi_nylas'] == 1){
						if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
							$this->db->where('location_id',$multi_twilio_result['location_id']);
						}else{
							$this->db->where('location_id',0);
						}
					//}
					
					$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users',"REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '(', ''), ')', ''), '(', ''), '-', ''), '(', ''), ')', ''), '(', '') = ",$participant_phone);
					
					//echo '<pre>twilio_user_detail'; print_r($twilio_user_detail); die;
					//$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$event_record->participant_phone);
					
					$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
					$this->db->limit(1);
					$this->db->where('chat_conversation_sid !=',Null);
					$main_twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users',"REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '(', ''), ')', ''), '(', ''), '-', ''), '(', ''), ')', ''), '(', '') = ",$participant_phone);
					
					$twilioChatSidArr = array();
					if(!empty($main_twilio_user_detail) && !empty($main_twilio_user_detail[0]->chat_conversation_sid)){
						$twilioChatSidArr['chat_service_sid'] = $main_twilio_user_detail[0]->chat_service_sid;
						$twilioChatSidArr['chat_conversation_sid'] = $main_twilio_user_detail[0]->chat_conversation_sid;
						$twilioChatSidArr['chat_participant_sid'] = $main_twilio_user_detail[0]->chat_participant_sid;
					}
					
					if(empty($twilio_user_detail)){
						
						$twilioUserArr = array();
						$twilioUserArr['name'] = $event_record->participant_name;
						$twilioUserArr['phone'] =  $event_record->participant_phone;
						$twilioUserArr['email'] =  $event_record->participant_email;
						$twilioUserArr['lead_type'] =  $event_record->lead_type;
						$twilioUserArr['lead_id'] =  $event_record->lead_id;
						//$twilioUserArr['calendar_event_id'] =  $event_record->event_id;
						$twilioUserArr['msg_template_type'] =  $template_type;
						$twilioUserArr['lead_created'] = date('Y-m-d H:i:s');
						$twilioUserArr['last_updated_date'] = date('Y-m-d H:i:s');
						$twilioUserArr['sms_flows_status'] = 'pending';
						$twilioUserArr['sms_flow_id'] = $twilio_sms_flows[0]->id;
						if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
							$twilioUserArr['location_id'] = $multi_twilio_result['location_id'];
						}
						
						if(!empty($twilioChatSidArr)){
							$twilioUserArr['chat_service_sid'] = $twilioChatSidArr['chat_service_sid'];
							$twilioUserArr['chat_conversation_sid'] = $twilioChatSidArr['chat_conversation_sid'];
							$twilioUserArr['chat_participant_sid'] = $twilioChatSidArr['chat_participant_sid'];
						}
						
						$this->query_model->insertData('twilio_sms_users',$twilioUserArr);
						$twilio_user_id = $this->db->insert_id();
						
						$this->db->select(array('id','name','phone','location_id'));
						$this->db->limit(1);
						$this->db->order_by('id','desc');
						//if($multi_nylas_result['is_multi_nylas'] == 1){
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
						//}
						
						$participant_phone = str_replace(array('(',')','-',' '),'',$event_record->participant_phone);
						$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users',"REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '(', ''), ')', ''), '(', ''), '-', ''), '(', ''), ')', ''), '(', '') = ",$participant_phone);
						//$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$event_record->participant_phone);
						
					}else{
						
						if(!empty($twilioChatSidArr) && empty($twilio_user_detail[0]->chat_service_sid)  && empty($twilio_user_detail[0]->chat_conversation_sid)){
							$updateTwilioUserData = array();
							$updateTwilioUserData['chat_service_sid'] = $twilioChatSidArr['chat_service_sid'];
							$updateTwilioUserData['chat_conversation_sid'] = $twilioChatSidArr['chat_conversation_sid'];
							$updateTwilioUserData['chat_participant_sid'] = $twilioChatSidArr['chat_participant_sid'];
							$this->query_model->update('twilio_sms_users', $twilio_user_detail[0]->id, $updateTwilioUserData);
							
							
						}
						
						
						//echo '<pre>twilio_user_detail===>'; print_r($twilio_user_detail); die;
					}
					//echo '<pre>twilio_user_detail===>'; print_r($twilio_user_detail);
					if(!empty($twilio_user_detail)){
						
						
						if(!empty($twilio_sms_flows)){
							
							//$updateTwilioUserData = array('sms_flow_id' => $twilio_sms_flows[0]->id);
							//$this->query_model->update('twilio_sms_users', $twilio_user_detail[0]->id, $updateTwilioUserData);
							
							//$multi_twilio_result = $this->query_model->twilioSingleOrMultiLocation($twilio_user_detail[0]->location_id);
							//echo '<pre>multi_twilio_result'; print_r($multi_twilio_result); die;
							
							$this->db->select(array('id','sms_flow_id','template_type'));
							$this->db->where("status",1);
							$this->db->where("sms_flow_id",$twilio_sms_flows[0]->id);
							$this->db->where("template_type !=","reschedule_event");
							$this->db->where("template_type !=","cancel_event");
							//$this->db->where("template_type !=","day_1");
							$this->db->where("template_type >",$template_type);
							$this->db->order_by('template_type','desc');
							$this->db->limit(1);
							$last_sms_flow = $this->query_model->getByTable('tbl_twilio_sms_templates');
							
							$last_sms_template_type = !empty($last_sms_flow) ? $last_sms_flow[0]->template_type : $template_type;
							
							$twilio_sms_template = $template_type;
							$this->db->where('template_type',$twilio_sms_template);
							$twilio_sms_flow_template = $this->query_model->getBySpecific('tbl_twilio_sms_templates','sms_flow_id',$twilio_sms_flows[0]->id);
							
							if(!empty($twilio_sms_flows) && !empty($twilio_sms_flow_template)){
								
								$user_first_name = '';
								if(!empty($user_name)){
									$user_first_name = explode(' ',$user_name);
									$user_first_name = $user_first_name[0];
								}
								
								
								$formData = array('name'=>$user_first_name,'phone'=> $twilio_user_detail[0]->phone,'location'=>'','last_name'=>'','email'=>$user_email,'program'=>'','message'=>'','nylas_event_id'=>$event_record->event_id);
								$formData['multi_twilio_result'] = $multi_twilio_result;
								$formData['participant_email'] = $event_record->participant_email;
								$msg_template = $this->query_model->replaceAutoResponderVaribles($twilio_sms_flow_template[0]->msg_template, $formData, '');
								//echo $msg_template; die;
								$twilio_user_id = $twilio_user_detail[0]->id;
								$message = $msg_template;
								
								$insertData = array();
								$insertData['sender_by'] = 'admin';
								$insertData['admin_id'] = 1;
								$insertData['sms_users_id'] = $twilio_user_id;
								$insertData['message'] = $message;
								$insertData['template_msg_type'] = $twilio_sms_template;
								$insertData['template_msg_status'] = 'sent';
								$insertData['created'] = date('Y-m-d H:i:s');
								$insertData['calendar_event_id'] = $event_record->event_id;
								$insertData['booking_id'] = $event_record->id;
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$insertData['location_id'] = $multi_twilio_result['location_id'];
								}
								
								
								$this->query_model->insertData('twilio_sms_messenger',$insertData);
								$twilio_sms_msg_id = $this->db->insert_id();
								
								
								$updateData = array();
								$updateData['last_updated_date']  =  date('Y-m-d H:i:s');
								$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateData);
								
								$phone = $twilio_user_detail[0]->phone;
								$author_name = 'Dojo Admin';
								
								$msgData = array('twilio_user_id' => $twilio_user_id,'reciever_by'=>'student','phone'=>$phone,'msg_type'=>'admin_to_student','message'=>$message,'twilio_sms_msg_id'=>$twilio_sms_msg_id,'author_name'=>$author_name,'twilio_user_name'=>$user_name,'multi_twilio_result'=>$multi_twilio_result);
								
								$this->query_model->sendMsgTwilioChatApi($msgData);
								
								$updateEventData = array();
								$updateEventData['msg_template_type'] = $twilio_sms_template;
								$updateEventData['sms_flows_status'] = ($twilio_sms_template == $last_sms_template_type) ? 'all_sent' : 'pending';
								$updateEventData['sms_flow_id'] = $twilio_sms_flows[0]->id;
								$updateEventData['last_updated_date'] = date('Y-m-d H:i:s');
								$this->query_model->update('tbl_nylas_calendar_events', $event_record->id, $updateEventData);
								
								
								/******** SEND ADMIN SMS ****/
								
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$multi_twilio_result['twilio_admin_phone_number']));
								}else{
									$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$twilioChatApi[0]->twilio_admin_phone_number));
								}
								
								$this->db->where('phone',$admin_phone_number);
								//if($multi_nylas_result['is_multi_nylas'] == 1){
									if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
										$this->db->where('location_id',$multi_twilio_result['location_id']);
									}else{
										$this->db->where('location_id',0);
									}
								//}
								$adminUserRecord = $this->query_model->getBySpecific('twilio_sms_users','conversation_type','admin');
								//echo '<pre>adminUserRecord'; print_r($adminUserRecord); die;
								if(!empty($adminUserRecord)){
									$twilio_admin_user_id = $adminUserRecord[0]->id;
									$admin_user_type = "edit"; 
									
									//$admin_msg_template = $this->query_model->replaceAutoResponderVaribles($twilio_sms_flow_template[0]->admin_msg_template, $formData, '');
									
									
									$formData = array('name'=>$user_name,'phone'=> $twilio_user_detail[0]->phone,'location'=>'','last_name'=>'','email'=>$user_email,'program'=>'','message'=>'','twilio_msg_user_id'=>$twilio_user_id,'nylas_event_id'=>$event_record->event_id);
									$formData['multi_twilio_result'] = $multi_twilio_result;
									$formData['participant_email'] = $event_record->participant_email;
									$admin_msg_template = $this->query_model->replaceAutoResponderVaribles($twilio_sms_flow_template[0]->admin_msg_template, $formData, '');
									
									
									unset($formData['twilio_msg_user_id']);
									$admin_msg_template_cms = $this->query_model->replaceAutoResponderVaribles($twilio_sms_flow_template[0]->admin_msg_template, $formData, '');
									
									
									$insertSMSData = array();
									$insertSMSData['sender_by'] = 'student';
									$insertSMSData['admin_id'] = $twilio_admin_user_id;
									$insertSMSData['sms_users_id'] = $twilio_user_id;
									$insertSMSData['message'] = $admin_msg_template_cms;
									$insertSMSData['template_msg_type'] = $twilio_sms_template;
									$insertSMSData['template_msg_status'] = 'sent';
									$insertSMSData['created'] = date('Y-m-d H:i:s');
									$insertSMSData['calendar_event_id'] = $event_record->event_id;
									$insertSMSData['booking_id'] = $event_record->id;
									if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
										$insertSMSData['location_id'] = $multi_twilio_result['location_id'];
									}
								
									$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
									$admin_twilio_sms_msg_id = $this->db->insert_id();
									
									//$admin_phone = (!empty($twilio_user_detail) && !empty($twilio_user_detail[0]->phone)) ? $twilio_user_detail[0]->phone : '';
									$admin_phone = trim(str_replace(array("(",")"," ","-"),'',$adminUserRecord[0]->phone));
									$admin_author_name = 'user_'.$twilio_user_id;
									//$admin_msg_template = 'hello ad1';
									$adminMsgData = array('twilio_user_id' => $twilio_admin_user_id,'reciever_by'=>'admin','phone'=>$admin_phone,'msg_type'=>'student_to_admin','message'=>$admin_msg_template,'twilio_sms_msg_id'=>$admin_twilio_sms_msg_id,'author_name'=>$admin_author_name,'twilio_user_name'=>$adminUserRecord[0]->name,'twilio_returened_user_id'=>$twilio_user_id,'multi_twilio_result'=>$multi_twilio_result);
									//echo '<prE>adminMsgData'; print_r($adminMsgData);
									$this->query_model->sendMsgTwilioChatApi($adminMsgData);
									//die('swend msg');
									
								}
								
								
								
							}
						}
						
					//die('pass=>');	
					}
					
				//}
			}
		}
	}
		
	}
	
public function nylas_generate_event_ics_file($event_id,$access_token){
	
	$file_name = '';
	$nylas_api_server_url = $this->get_nylas_api_server_url();
		$curl = curl_init();

			curl_setopt_array($curl, array(
			  //CURLOPT_URL => 'https://api.nylas.com/events/to-ics',
			  
			  CURLOPT_URL => $nylas_api_server_url.'/events/to-ics',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
			   "event_id": "'.$event_id.'",
			   "ics_options": {
				   "ical_uid": "globally_unique_no_spaces",
				   "method": "request",
				   "prodid": "-//Acme//Generated-ICS"
			 }
			}',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json',
				"Authorization: Bearer $access_token"
			  ),
			));

			$response = curl_exec($curl);

			curl_close($curl);
			
			if(!empty($response)){
				$response = json_decode($response, true); 
				$event_ics_file_data = (isset($response['ics']) && !empty($response['ics']))  ? $response['ics'] : '';
			
				if(!empty($event_ics_file_data)){
					
					$this->db->select(array('id','event_id','event_location','event_status'));
					$event_detail = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$event_id);
					
					if(!empty($event_detail)){
						$event_ics_file_data = str_replace('LOCATION:'.$event_detail[0]->event_location,'',$event_ics_file_data);
					}
					
					if (!file_exists('upload/nylas_event_ics_files/'.$event_id)) { 
						mkdir('upload/nylas_event_ics_files/'.$event_id, 0777, true);
					}
					
					$file_name = 'invite.ics';
					$icsfile = fopen("upload/nylas_event_ics_files/$event_id/$file_name", "w") or die("Unable to open file!");
					fwrite($icsfile, $event_ics_file_data);
					fclose($icsfile);
				}
				
			}
			
			return $file_name;
}

public function dojo_calendar_generate_event_ics_file($event_id = '',$participant_email = ''){
	
	$file_name = '';
	if(!empty($event_id) && !empty($participant_email)){
		
		$this->db->order_by('id','desc');
		$this->db->select(array('id','participant_name','participant_email'));
		$this->db->where('event_status','confirmed');
		$booked_appointments = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$event_id);
		
		$this->db->limit(1);
		$this->db->order_by('id','desc');
		$this->db->where('participant_email',$participant_email);
		//$this->db->where('event_status','confirmed');
		$this->db->select(array('id','schedular_id','start_time','end_time','created','event_status','participant_name','participant_email'));
		$latest_appointments = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$event_id);
		//echo '<pre>latest_appointments'; print_r($latest_appointments); die;
		
		if(!empty($latest_appointments)){
			
			$scheduler_id = $latest_appointments[0]->schedular_id;
			$this->db->select(array('title','location','timezone','location_id'));
			$scheduler_detail = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','id',$scheduler_id);
			
			$scheduler_title = !empty($scheduler_detail) ? $scheduler_detail[0]->title : '';
			$scheduler_location = !empty($scheduler_detail) ? $scheduler_detail[0]->location : '';
			$scheduler_location_id = !empty($scheduler_detail) ? $scheduler_detail[0]->location_id : '';
			$scheduler_timezone = !empty($scheduler_detail) ? $scheduler_detail[0]->timezone : '';
			$start_time = $latest_appointments[0]->start_time;
			$end_time = $latest_appointments[0]->end_time;
			$last_modified = $latest_appointments[0]->created;
			$participant_name = $latest_appointments[0]->participant_name;
			$participant_email = $latest_appointments[0]->participant_email;
			
			$start_time_format = date('Ymd',strtotime($start_time)).'T'.date('His',strtotime($start_time)).'Z';
			$end_time_format = date('Ymd',strtotime($end_time)).'T'.date('His',strtotime($end_time)).'Z';
			$last_modified_time_format = date('Ymd',strtotime($last_modified)).'T'.date('His',strtotime($last_modified)).'Z';

$this->db->select(array('from_email','title','email'));
$site_setting = $this->query_model->getbyTable('tblsite');

$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($scheduler_location_id);
if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
	
	$this->db->select(array('email'));
	$location_detail = $this->query_model->getBySpecific('tblcontact','id',$multi_nylas_result['location_id']);
			
	$admin_email_address = !empty($location_detail) ? $location_detail[0]->email : $site_setting[0]->email;
}else{
	$admin_email_address = $site_setting[0]->email;
}

$this->db->select(array('title'));
$site_setting = $this->query_model->getbyTable('tblsite');
$site_title = $site_setting[0]->title;

$sequence = !empty($booked_appointments) ? count($booked_appointments) : 1;
//$organizer_email_address = "kanishk.zaveri@hotmail.com";

//date_default_timezone_set($scheduler_timezone);		
$ics_data = 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Acme//Generated-ICS
CALSCALE:GREGORIAN
METHOD:REQUEST
BEGIN:VEVENT
SUMMARY:'.$scheduler_title.'
CLASS:PUBLIC
LAST-MODIFIED:'.$last_modified_time_format.'
SEQUENCE:'.$sequence.'
DTSTART;TZID='.$scheduler_timezone.':'.$start_time_format.'
DTEND;TZID='.$scheduler_timezone.':'.$end_time_format.'
ATTENDEE;CN='.$participant_name.':'.$participant_email.'
ORGANIZER;CN='.$site_title.':'.$admin_email_address.'
LOCATION:'.$scheduler_location.'
DESCRIPTION:'.$scheduler_title.' \nDate and Time - '.date('M d, Y h:i A',strtotime($start_time)).' to '.date('h:i A',strtotime($end_time)).'\nVenue - '.$scheduler_location.'\n
STATUS:'.strtoupper($latest_appointments[0]->event_status).'
TRANSP:OPAQUE
END:VEVENT
END:VCALENDAR';

//ORGANIZER:'.$organizer_email_address.'

/*
ATTENDEE;CN='.$participant_name.':'.$participant_email.'
ATTENDEE;CN='.$participant_name.':dojodeveloper158@gmail.com
ORGANIZER;CN='.$site_title.'-sch :'.$organizer_email_address.'


TZID:'.$scheduler_timezone.'

ATTENDEE;CN=client user:developertest085@gmail.com
ATTENDEE;CN=client user:dojodeveloper158@gmail.com
SEQUENCE:'.$sequence.'
ATTENDEE;CN="'.$participant_name.'";CUTYPE=INDIVIDUAL;PARTSTAT=NEEDS-ACTION;ROLE=R
 EQ-PARTICIPANT;RSVP=TRUE;SCHEDULE-AGENT=SERVER:mailto:'.$participant_email.'
 ATTENDEE;CN="'.$site_title.'";CUTYPE=INDIVIDUAL;PARTSTAT
 =NEEDS-ACTION;ROLE=REQ-PARTICIPANT;RSVP=TRUE;SCHEDULE-AGENT=SERVER:mailto:
 '.$organizer_email_address.'
foreach($booked_appointments as $booked_appointment){

$ics_data .= 'ATTENDEE;CN="'.$booked_appointment->participant_name.'";CUTYPE=INDIVIDUAL;PARTSTAT=NEEDS-ACTION;ROLE=
REQ-PARTICIPANT;RSVP=TRUE;SCHEDULE-AGENT=SERVER:mailto:'.$booked_appointment->participant_email;
}*/


						
			if (!file_exists('upload/nylas_event_ics_files/'.$event_id)) { 
				mkdir('upload/nylas_event_ics_files/'.$event_id, 0777, true);
			}
			
			$file_name = 'invite.ics';
			$icsfile = fopen("upload/nylas_event_ics_files/$event_id/$file_name", "w") or die("Unable to open file!");
			fwrite($icsfile, $ics_data);
			fclose($icsfile);
			
			
		}
	}
	
	return $file_name;
}


public function sendBookingOnActiveCampaign($event_id = ''){
	
	if(!empty($event_id)){
		
		$activeCampaign = $this->query_model->getbyTable("tbl_active_campaign");
		
		$eventDetail = $this->query_model->getBySpecific('tbl_nylas_calendar_events','id',$event_id);
		
		if(!empty($eventDetail) && $activeCampaign[0]->type == 1){
			//echo '<pre>activeCampaign'; print_r($activeCampaign);
			$eventDetail = $eventDetail[0];
			
			$this->db->select(array('id','name'));
			$main_location = $this->query_model->getBySpecific('tblcontact','main_location',1);
			
			$active_campaign_location = !empty($main_location) ? $main_location[0]->name : '';
			
			if(!empty($eventDetail->location_id) && $eventDetail->location_id > 0){
				$this->db->select(array('id','name'));
				$location_detail = $this->query_model->getBySpecific('tblcontact','id',$eventDetail->location_id);
				
				$active_campaign_location = !empty($location_detail) ? $location_detail[0]->name : $active_campaign_location;
			}
			
			
			$url = 'http://'.$activeCampaign[0]->account_name.'.api-us1.com';
		
			$customFields = $this->query_model->getActiveCampaignCustomFields($activeCampaign);
			
			$exitContact = $this->query_model->checkActiveCampaignContactExists($activeCampaign, $eventDetail->participant_email);
			
			
			
			$tags = '';
			
			$api_action = ($exitContact['contactExit'] == 1) ? "contact_edit" : "contact_add";
			
			$params = array(

				// the API Key can be found on the "Your Settings" page under the "API" tab.
				// replace this with your API Key
				'api_key'      => $activeCampaign[0]->api_key,

				'api_action'   => $api_action,

				'api_output'   => 'serialize',
			);
				
				
				
				$full_name = $eventDetail->participant_name;
					
				$first_name = 'N/A';
				$last_name = 'N/A';
				if(!empty($full_name)){
					$user_full_name = explode(' ',$full_name);
					$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
					
					if(!empty($user_full_name)){
						unset($user_full_name[0]);
					}
					$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
				}
						
				
				// here we define the data we are posting in order to perform an update
				$post = array(
					'email'                    => $eventDetail->participant_email,
					'first_name'               => $first_name,
					'last_name'                => $last_name,
					'phone'                    => $eventDetail->participant_phone,
					'orgname'                  => $active_campaign_location,
					'tags'                     => $tags,
					//'ip4'                    => '127.0.0.1',

					// any custom fields
					//'field[345,0]'           => 'field value', // where 345 is the field ID
					//'field[%PERS_1%,0]'      => 'field value', // using the personalization tag instead (make sure to encode the key)
					//'field[%LOCATION%,0]'      => $formData['location'], // using the personalization tag instead (make sure to encode the key)

					// assign to lists:
					'p['.$activeCampaign[0]->list_id.']'     => $activeCampaign[0]->list_id, // example list ID (REPLACE '123' WITH ACTUAL LIST ID, IE: p[5] = 5)
					'status['.$activeCampaign[0]->list_id.']'              => 1, // 1: active, 2: unsubscribed (REPLACE '123' WITH ACTUAL LIST ID, IE: status[5] = 1)
					//'form'          => 1001, // Subscription Form ID, to inherit those redirection settings
					//'noresponders[123]'      => 1, // uncomment to set "do not send any future responders"
					//'sdate[123]'             => '2009-12-07 06:00:00', // Subscribe date for particular list - leave out to use current date/time
					// use the folowing only if status=1
					'instantresponders['.$activeCampaign[0]->list_id.']' => 1, // set to 0 to if you don't want to sent instant autoresponders
					//'lastmessage[123]'       => 1, // uncomment to set "send the last broadcast campaign"

					//'p[]'                    => 345, // some additional lists?
					//'status[345]'            => 1, // some additional lists?
				);
				
				
				if($exitContact['contactExit'] == 1){
					$post['id'] = $exitContact['contactId'];
				}
				
				if($customFields['location_field'] == 1){
					$post['field[%LOCATION%,0]'] = $active_campaign_location;
				}
				
				
				
				//echo '<pre>post'.time(); print_r($post); die;
				
				// This section takes the input fields and converts them to the proper format
				$query = "";
				foreach( $params as $key => $value ) $query .= urlencode($key) . '=' . urlencode($value) . '&';
				$query = rtrim($query, '& ');

				// This section takes the input data and converts it to the proper format
				$data = "";
				foreach( $post as $key => $value ) $data .= urlencode($key) . '=' . urlencode($value) . '&';
				$data = rtrim($data, '& ');

				// clean up the url
				$url = rtrim($url, '/ ');

				// This sample code uses the CURL library for php to establish a connection,
				// submit your request, and show (print out) the response.
				if ( !function_exists('curl_init') ) die('CURL not supported. (introduced in PHP 4.0.2)');

				// If JSON is used, check if json_decode is present (PHP 5.2.0+)
				if ( $params['api_output'] == 'json' && !function_exists('json_decode') ) {
					die('JSON not supported. (introduced in PHP 5.2.0)');
				}

				
				// define a final API request - GET
				$api = $url . '/admin/api.php?' . $query;

				$request = curl_init($api); // initiate curl object
				curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
				curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
				curl_setopt($request, CURLOPT_POSTFIELDS, $data); // use HTTP POST to send form data
				//curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
				curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

				$response = (string)curl_exec($request); // execute curl post and store results in $response

				// additional options may be required depending upon your server configuration
				// you can find documentation on curl options at http://www.php.net/curl_setopt
				curl_close($request); // close curl object

				if ( !$response ) {
					//die('Nothing was returned. Do you have a connection to Email Marketing server?');
				}

				// This line takes the response and breaks it into an array using:
				// JSON decoder
				//$result = json_decode($response);
				// unserializer
				$result = unserialize($response);
				
				
				// Result info that is always returned
				if(isset($result['result_code']) && $result['result_code'] == 1){
					//$this->saveActiveCampaignAutomationContact($formData['email'],$result,$activeCampaign, $formModelDetail);
				}
			
			
		}
		
	}
}


public function sendBookingOnMailchimp($event_id = ''){
	
	if(!empty($event_id)){
		
		$mailchimp = $this->query_model->getbyTable("tblmailchimp");
		
		$this->db->select(array('mailchimp_template_id'));
		$dojo_calendar_api  = $this->query_model->getbySpecific('tbl_dojo_calendar_api', 'id', 1);
		
		$eventDetail = $this->query_model->getBySpecific('tbl_nylas_calendar_events','id',$event_id);
		
		if(!empty($eventDetail) && $mailchimp[0]->type == 1 && !empty($dojo_calendar_api[0]->mailchimp_template_id)){
			
			$eventDetail = $eventDetail[0];
			
			$mailchimp_template_id = $dojo_calendar_api[0]->mailchimp_template_id;
			$mailchimp_api_key =  $mailchimp[0]->api_key;
			
			include_once 'MailChimp.php';
			
			$participant_name = $eventDetail->participant_name;
			$participant_email = $eventDetail->participant_email;
			if (!empty($participant_name) || !empty($participant_email)) {
				
				$program_name = 'N/A';
				
				$this->db->select(array('id','name'));
				$main_location = $this->query_model->getBySpecific('tblcontact','main_location',1);
				
				$location_name = !empty($main_location) ? $main_location[0]->name : '';
				
				if(!empty($eventDetail->location_id) && $eventDetail->location_id > 0){
					$this->db->select(array('id','name'));
					$location_detail = $this->query_model->getBySpecific('tblcontact','id',$eventDetail->location_id);
					
					$location_name = !empty($location_detail) ? $location_detail[0]->name : $location_name;
				}
				
				$mc = new \Drewm\MailChimp($mailchimp_api_key);
				
				$full_name = (isset($participant_name) && !empty($participant_name)) ? trim($participant_name) : '';
				
				$first_name = 'N/A';
				$last_name = 'N/A';
				if(!empty($full_name)){
					$user_full_name = explode(' ',$full_name);
					$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
					
					if(!empty($user_full_name)){
						unset($user_full_name[0]);
					}
					$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
				}
				
				$mvars = array('optin_ip'=> $_SERVER['REMOTE_ADDR'], 'FNAME' => $first_name,'LNAME'=>$last_name,'PROGRAM' =>$program_name,'SCHOOL' =>$location_name);
			
				$result = $mc->call('lists/subscribe', array(

						'id'                => $mailchimp_template_id,

						'email'             => array('email'=>$participant_email),

						'merge_vars'        => $mvars,

						'double_optin'      => false,

						'send_welcome'      => false

					)

				);
				
				//echo '<pre>result'; print_r($result); die;
			}
		
		}
	}
	
}

}