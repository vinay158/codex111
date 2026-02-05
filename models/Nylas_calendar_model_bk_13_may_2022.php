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
		
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://api.nylas.com/connect/authorize',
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
			
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://api.nylas.com/connect/token',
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
			
			$timezone = $this->query_model->getCurrentDateTimeZone();
			$result = array();
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://api.nylas.com/calendars',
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
			
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://api.nylas.com/events',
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

public function nylas_events_by_calendar_id($calendar_id,$access_token,$nylas_calendar_api){
	
	if(!empty($calendar_id) && !empty($access_token)){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://api.nylas.com/events?calendar_id='.$calendar_id,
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
	
		$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => "https://api.nylas.com/a/$client_id/webhooks/",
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
		
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => "https://api.nylas.com/events/$event_id",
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
				//echo '<prE>event'; print_r($event); die;
				if(isset($event->id) && !empty($event->id)){
				
						$eventData = array();
						$eventData['event_id'] = $event->id;
						$eventData['calendar_id'] = $event->calendar_id;
						$eventData['account_id'] = $account_id;
						$eventData['event_location'] = isset($event->location) ? $event->location : '';
						//$eventData['event_owner'] = isset($event->owner) ? $event->owner : '';
						$event_owner = isset($event->owner) ? $event->owner : '';
						$event_owner_email = '';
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
						if(isset($event->participants) && !empty($event->participants)){
							$i = 1;
							$other_participants = array();
							foreach($event->participants as $participant){
								
								if($i == 1){
									$eventData['participant_name'] = trim($participant->name);
									$eventData['participant_email'] = trim($participant->email);
									
									$url_query_string .= '?prefilled=true&name='.trim($participant->name).'&email='.trim($participant->email);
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
						//$phone_number = trim(substr($description, 0, strpos($description, "Serial Number")));
						$phone_number = trim(substr($description, 0, strpos($description, "To make changes")));
						$phone_number =  str_replace(array('Phone Number:'),'',trim($phone_number));
						$eventData['participant_phone'] = !empty($phone_number) ? trim($phone_number) : '';
						if(!empty($eventData['participant_phone'])){
							$url_query_string .= '&phone='.trim($phone_number);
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
						preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $event->description, $eventUrls);
						//echo '<pre>eventUrls'; print_r($eventUrls); die;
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
						}
						
						
						$eventData['event_reschedule_url'] = $reschedule_url;
						$eventData['event_cancel_url'] = $cancel_url;
						$eventData['created'] = date('Y-m-d H:i:s');
						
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
							
							$event_record = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$eventData['event_id']);
							
							
							
							//echo '<pre>event_record'; print_r($event_record); die;
							if(!empty($event_record)){
								
								$event_record = $event_record[0];
								
								$template_type = (isset($eventType['exit_event_type']) && $eventType['exit_event_type'] == "reschedule") ? 'reschedule_event' : "day_1";
								/*if($event_record->event_status == "cancelled"){
									$template_type = "cancel_event";
								}*/
								
								$this->sendEventEmailToSparkpostApi($event_record,$template_type,$event_id,$access_token); 
								$this->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
								
							}
							
						}else{
							
							$event_record = $event_record[0];
							
							/*if($_SERVER['HTTP_HOST'] == "localhost"){
								
								$template_type = "cancel_event";
								$this->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
								
								//die('passnew msg');
							}*/
							
							
							if($event_status == "cancelled"){
								
								$template_type = "cancel_event";
								
									
								$this->sendEventEmailToSparkpostApi($event_record,$template_type,$event_id,$access_token); 
								$this->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
								
								$updateEventData = array('event_status'=>'cancelled');
								$this->query_model->update('tbl_nylas_calendar_events', $event_record->id, $updateEventData);
								
								
							}
							
						}
						
					//echo $event_status; die; 
					/*$template_type = "day_1";
					$this->sendEventEmailToSparkpostApi($event_record,$template_type,$event_id,$access_token); 
					$this->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
					echo 'event_status=>'.$event_status; 
					die('passs');*/
					
				}
			}
	}
}

public function sendEventEmailToSparkpostApi($event_record = '',$template_type,$event_id,$access_token){
	
	if($_SERVER['HTTP_HOST'] == "localhost"){
		$access_token = "m0CGSgZJcTLwckFDXbN9PlVhJEOQ0q";
	}
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
		
		if(!empty($sparkPostDetail)){
			
			if($sparkPostDetail[0]->type == 1 && !empty($sparkPostDetail[0]->api_key)){
				
				if(!empty($event_record)){
					//echo '<pre>event_record'; print_r($event_record); die;
					$lead_type = (isset($event_record->lead_type) && !empty($event_record->lead_type)) ? $event_record->lead_type : '';
					$lead_id = (isset($event_record->lead_id) && !empty($event_record->lead_id)) ? $event_record->lead_id : '';
					$user_name = (isset($event_record->participant_name) && !empty($event_record->participant_name)) ? $event_record->participant_name : '';
					$user_email = (isset($event_record->participant_email) && !empty($event_record->participant_email)) ? $event_record->participant_email : '';
					
					$table_name = "tblorders";
					if($lead_type == "contact_us"){
						$table_name = "tblcontactusleads";
					}
					
					//$this->db->select(array('id','phone','email'));
					//$order_detail = $this->query_model->getBySpecific($table_name,'id',$lead_id);
					//echo '<prE>order_detail'; print_r($order_detail); die;
					
					//if(!empty($order_detail)){
						
						//$order_detail = $order_detail[0];
						
						$sparkpost_mail_flow = $this->query_model->getBySpecific('tbl_sparkpost_mail_flows','is_calendar_flow',1);
						
						$this->db->limit(1);
						$this->db->order_by('id','desc');
						$this->db->select(array('id','name','email'));
						//$this->db->where('lead_id',$order_detail->id);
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
							
							
							$this->query_model->insertData('tbl_sparkpost_mail_users',$sparkPostUserArr);
							
							$this->db->limit(1);
							$this->db->order_by('id','desc');
							$this->db->select(array('id','name','email'));
							//$this->db->where('lead_id',$order_detail->id);
							$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$event_record->participant_email);
						}
					
					//echo '<prE>sparkpost_user_detail'; print_r($sparkpost_user_detail); die;
					
						
						
						if(!empty($sparkpost_mail_flow) && !empty($sparkpost_user_detail)){
							
							$this->db->where('status',1);
							$mail_template_type = $template_type;
							$this->db->where('template_type',$mail_template_type);
							$sparkpost_mail_template = $this->query_model->getBySpecific('tbl_sparkpost_mail_templates','mail_flow_id',$sparkpost_mail_flow[0]->id);
							//echo '<pre>sparkpost_mail_template'; print_r($sparkpost_mail_template); die;
							if(!empty($sparkpost_mail_template)){
								
								$mail_subject = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->subject, $event_record->event_id);
								
								$mail_template = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->description, $event_record->event_id);
								
								//echo $mail_subject;
								//echo $mail_template; die;
								
								
								/*if (!file_exists('upload/nylas_event_ics_files/'.$event_record->event_id)) { 
								
									$event_ics_file = $this->nylas_generate_event_ics_file($event_id,$access_token);
								}else{
									
									$event_ics_file = "invite.ics";
								}*/
								
								$event_ics_file = $this->nylas_generate_event_ics_file($event_id,$access_token);
								
								//die('passs');
								
								$this->load->model("sparkpost_mail_model");
								$requestData = array(
													'recipient_name' => $user_name,
													'recipient_email' => $user_email,
													'subject' => $mail_subject,
													'mail_template' => $mail_template,
													'mail_template_id' => $sparkpost_mail_template[0]->template_id,
													'is_calendar_template' => 1,
													'event_ics_file' => $event_ics_file,
													'event_id' => $event_record->event_id
													);
								
								
								$request_result = $this->sparkpost_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
								
								if(isset($request_result['response']) && $request_result['response'] == 1){
												
									if(isset($request_result['email_id']) && !empty($request_result['email_id'])){
										
										$insertData = array();
										$insertData['user_id'] = $sparkpost_user_detail[0]->id;
										$insertData['sent_email_id'] = $request_result['email_id'];
										$insertData['is_rejected_email'] = $request_result['is_rejected_email'];
										$insertData['is_accepted_email'] = $request_result['is_accepted_email'];
										$insertData['mail_flow_id'] = $sparkpost_mail_flow[0]->id;
										$insertData['mail_template_type'] = $mail_template_type;
										$insertData['created'] = date('Y-m-d H:i:s');
										$insertData['calendar_event_id'] = $event_record->event_id;
										$insertData['user_type'] = 'user';
										
										$this->query_model->insertData('tbl_sparkpost_sent_mails', $insertData);
										
										
										$updateEventData = array();
										$updateEventData['email_template_type'] = $mail_template_type;
										$updateEventData['email_flows_status'] = ($mail_template_type == "day_3") ? 'all_sent' : 'pending';
										$updateEventData['email_flow_id'] = $sparkpost_mail_flow[0]->id;
										$updateEventData['email_last_updated_date'] = date('Y-m-d H:i:s');
										$this->query_model->update('tbl_nylas_calendar_events', $event_record->id, $updateEventData);
									}
								}
								
								
								/************ Admin Email ***********/
								$admin_mail_subject = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->subject, $event_record->event_id);
										
								$admin_mail_template = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->admin_description, $event_record->event_id);
								
								//$event_ics_file = $this->nylas_generate_event_ics_file($event_id,$access_token);
								$this->db->select(array('title','email'));
								$site_setting = $this->query_model->getBySpecific('tblsite','id',1);
								
								$admin_user_name = $site_setting[0]->title;
								$admin_user_email = ($_SERVER['HTTP_HOST'] == "localhost") ? 'dojodeveloper158@gmail.com' : $site_setting[0]->email;
								$this->load->model("sparkpost_mail_model");
								$requestData = array(
													'recipient_name' => $admin_user_name,
													'recipient_email' => $admin_user_email,
													'subject' => $admin_mail_subject,
													'mail_template' => $admin_mail_template,
													'mail_template_id' => $sparkpost_mail_template[0]->admin_template_id,
													'is_calendar_template' => 1,
													'event_ics_file' => $event_ics_file,
													'event_id' => $event_record->event_id
													);
								
								
								$request_result = $this->sparkpost_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
								
								if(isset($request_result['response']) && $request_result['response'] == 1){
												
									if(isset($request_result['email_id']) && !empty($request_result['email_id'])){
										
										$insertData = array();
										$insertData['user_id'] = $sparkpost_user_detail[0]->id;
										$insertData['sent_email_id'] = $request_result['email_id'];
										$insertData['is_rejected_email'] = $request_result['is_rejected_email'];
										$insertData['is_accepted_email'] = $request_result['is_accepted_email'];
										$insertData['mail_flow_id'] = $sparkpost_mail_flow[0]->id;
										$insertData['mail_template_type'] = $mail_template_type;
										$insertData['created'] = date('Y-m-d H:i:s');
										$insertData['calendar_event_id'] = $event_record->event_id;
										$insertData['user_type'] = 'admin';
										
										$this->query_model->insertData('tbl_sparkpost_sent_mails', $insertData);
									}
								}
								
							}
						}
						//echo '<pre>sparkpost_mail_flow'; print_r($insertData); die;
						
					//}
				}
			}
		}
}

public function sendTwilioMsgFromTwilioApi($event_record = '',$template_type){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	
	if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
		
		if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
			
			if(!empty($event_record)){
				
				$lead_type = (isset($event_record->lead_type) && !empty($event_record->lead_type)) ? $event_record->lead_type : '';
				$lead_id = (isset($event_record->lead_id) && !empty($event_record->lead_id)) ? $event_record->lead_id : '';
				$user_name = (isset($event_record->participant_name) && !empty($event_record->participant_name)) ? $event_record->participant_name : '';
				$user_email = (isset($event_record->participant_email) && !empty($event_record->participant_email)) ? $event_record->participant_email : '';
				
				$table_name = "tblorders";
				if($lead_type == "contact_us"){
					$table_name = "tblcontactusleads";
				}
				
				//$this->db->select(array('id','phone'));
				//$order_detail = $this->query_model->getBySpecific($table_name,'id',$lead_id);
			
				//if(!empty($order_detail)){
					
					//$order_detail = $order_detail[0];
					
					$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
					$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','appointment_calendar_sms');
					
					$this->db->select(array('id','name','phone'));
					$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$event_record->participant_phone);
					//echo '<pre>twilio_user_detail'; print_r($twilio_user_detail); die;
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
						
						$this->query_model->insertData('twilio_sms_users',$twilioUserArr);
						$twilio_user_id = $this->db->insert_id();
						
						$this->db->select(array('id','name','phone'));
						$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$event_record->participant_phone);
						
					}
					//echo '<pre>twilio_user_detail'; print_r($twilio_user_detail); die;
					if(!empty($twilio_user_detail)){
						
						
						if(!empty($twilio_sms_flows)){
							
							//$updateTwilioUserData = array('sms_flow_id' => $twilio_sms_flows[0]->id);
							//$this->query_model->update('twilio_sms_users', $twilio_user_detail[0]->id, $updateTwilioUserData);
							
							$twilio_sms_template = $template_type;
							$this->db->where('template_type',$twilio_sms_template);
							$twilio_sms_flow_template = $this->query_model->getBySpecific('tbl_twilio_sms_templates','sms_flow_id',$twilio_sms_flows[0]->id);
							
							if(!empty($twilio_sms_flows) && !empty($twilio_sms_flow_template)){
								$formData = array('name'=>$user_name,'phone'=> $twilio_user_detail[0]->phone,'location'=>'','last_name'=>'','email'=>$user_email,'program'=>'','message'=>'','nylas_event_id'=>$event_record->event_id);
								$msg_template = $this->query_model->replaceAutoResponderVaribles($twilio_sms_flow_template[0]->msg_template, $formData, '');
								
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
								
								
								$this->query_model->insertData('twilio_sms_messenger',$insertData);
								$twilio_sms_msg_id = $this->db->insert_id();
								
								
								$updateData = array();
								$updateData['last_updated_date']  =  date('Y-m-d H:i:s');
								$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateData);
								
								$phone = $twilio_user_detail[0]->phone;
								$author_name = 'Dojo Admin';
								
								$msgData = array('twilio_user_id' => $twilio_user_id,'reciever_by'=>'student','phone'=>$phone,'msg_type'=>'admin_to_student','message'=>$message,'twilio_sms_msg_id'=>$twilio_sms_msg_id,'author_name'=>$author_name,'twilio_user_name'=>$user_name);
								
								$this->query_model->sendMsgTwilioChatApi($msgData);
								
								$updateEventData = array();
								$updateEventData['msg_template_type'] = $twilio_sms_template;
								$updateEventData['sms_flows_status'] = ($twilio_sms_template == "day_3") ? 'all_sent' : 'pending';
								$updateEventData['sms_flow_id'] = $twilio_sms_flows[0]->id;
								$updateEventData['last_updated_date'] = date('Y-m-d H:i:s');
								$this->query_model->update('tbl_nylas_calendar_events', $event_record->id, $updateEventData);
								
								
								/******** SEND ADMIN SMS ****/
								
								$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$twilioChatApi[0]->twilio_admin_phone_number));
								$this->db->where('phone',$admin_phone_number);
								$adminUserRecord = $this->query_model->getBySpecific('twilio_sms_users','conversation_type','admin');
								if(!empty($adminUserRecord)){
									$twilio_admin_user_id = $adminUserRecord[0]->id;
									$admin_user_type = "edit"; 
									
									//$admin_msg_template = $this->query_model->replaceAutoResponderVaribles($twilio_sms_flow_template[0]->admin_msg_template, $formData, '');
									
									
									$formData = array('name'=>$user_name,'phone'=> $twilio_user_detail[0]->phone,'location'=>'','last_name'=>'','email'=>$user_email,'program'=>'','message'=>'','twilio_msg_user_id'=>$twilio_user_id,'nylas_event_id'=>$event_record->event_id);
									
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
									
									$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
									$admin_twilio_sms_msg_id = $this->db->insert_id();
									
									//$admin_phone = (!empty($twilio_user_detail) && !empty($twilio_user_detail[0]->phone)) ? $twilio_user_detail[0]->phone : '';
									$admin_phone = trim(str_replace(array("(",")"," ","-"),'',$adminUserRecord[0]->phone));
									$admin_author_name = 'user_'.$twilio_user_id;
									//$admin_msg_template = 'hello ad1';
									$adminMsgData = array('twilio_user_id' => $twilio_admin_user_id,'reciever_by'=>'admin','phone'=>$admin_phone,'msg_type'=>'student_to_admin','message'=>$admin_msg_template,'twilio_sms_msg_id'=>$admin_twilio_sms_msg_id,'author_name'=>$admin_author_name,'twilio_user_name'=>$adminUserRecord[0]->name,'twilio_returened_user_id'=>$twilio_user_id);
									
									$this->query_model->sendMsgTwilioChatApi($adminMsgData);
									
									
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
	
		$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://api.nylas.com/events/to-ics',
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

}