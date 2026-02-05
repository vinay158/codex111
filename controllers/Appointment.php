<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Appointment extends CI_Controller {
	
	function __construct(){

		parent::__construct();
		
		$appointment_calendar_api = $this->query_model->appointment_calendar_api();
		
		if($appointment_calendar_api['type'] == 1 && $appointment_calendar_api['calendar_api'] == "dojo_calendar"){
			
		}else{
			return redirect('/');
		}
		
		$this->load->model('nylas_calendar_model');

	}

	public function index(){
		
		/*$edit_hash = 'e409409c22725602a4dc393f57863783';
		$event_record = $this->query_model->getBySpecific('tbl_nylas_calendar_events','edit_hash',$edit_hash);
		$event_record  = $event_record[0];
		$event_id = $event_record->event_id;
		//$this->custom_functions_model->syncBookingOnGoogleCalender($event_record,$event_id);
		$this->custom_functions_model->cancelBookingOnGoogleCalender($event_record,$event_id);
		die('sadfasdf');*/
		
		
		$data = $this->get_dojo_calendar($this->uri->segment(2),'default');
		
		$data['name'] = (isset($_GET['name']) && !empty($_GET['name'])) ? $_GET['name'] : '';
		$data['email'] = (isset($_GET['email']) && !empty($_GET['email'])) ? $_GET['email'] : '';
		$data['phone'] = (isset($_GET['phone']) && !empty($_GET['phone'])) ? $_GET['phone'] : '';
		$data['location_id'] = (isset($_GET['location_id']) && !empty($_GET['location_id'])) ? $_GET['location_id'] : '';
		$type = (isset($_GET['type']) && !empty($_GET['type'])) ? $_GET['type'] : '';
		
		$data['form_autofilled'] = (!empty($data['name']) && !empty($data['email']) || $type == "iframe") ? 1 : 0;
		$data['request_type'] = 'new_appointment';
		//$this->load->view('dojo_appointment_calendar', $data);
		
		$front_layout_type = $this->query_model->site_front_layout_type();
		$data['front_layout_type'] = $front_layout_type;
		if($front_layout_type == "new_layout_v1"){
			$this->load->view('layouts/'.$front_layout_type.'/dojo_appointment_calendar', $data);
		}else{
			$this->load->view('dojo_appointment_calendar', $data);
		}
		
	}
	
	public function cancel(){
		$data = array();
		
		$edit_hash = $this->uri->segment(4);
		
		if(!empty($edit_hash)){
			
			$appointment_detail = $this->query_model->getBySpecific('tbl_nylas_calendar_events','edit_hash',$edit_hash);
			//echo '<pre>appointment_detail===>'; print_r($appointment_detail); die;
			if(!empty($appointment_detail)){
				$appointment_detail = $appointment_detail[0];
				
				$scheduler = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','id',$appointment_detail->schedular_id);
				$scheduler = !empty($scheduler) ? $scheduler[0] : array();
				$data['appointment_detail'] = $appointment_detail;
				$data['scheduler'] = !empty($scheduler) ? $scheduler : array();
				
				$user_can_cancel_event = 0;
				if(!empty($scheduler)){
					
					date_default_timezone_set($scheduler->timezone);
					
					$event_start_time = $appointment_detail->start_time;
					$min_cancel_notice_time = $scheduler->min_cancel_notice;
					$min_cancel_notice_type = $scheduler->min_cancel_notice_type;
					
					
					$min_cancel_minutes = 0;
					if($min_cancel_notice_type == "minutes"){
						$min_cancel_minutes = $min_cancel_notice_time;
					}elseif($min_cancel_notice_type == "hours"){
						$min_cancel_minutes = $min_cancel_notice_time * 60;
					}elseif($min_cancel_notice_type == "days"){
						$min_cancel_minutes = $min_cancel_notice_time * 24 * 60;
					}
					
					$current_time = date('Y-m-d H:i:s');
					$cancelled_time = date('Y-m-d H:i:s',strtotime("- $min_cancel_minutes minutes",strtotime($event_start_time)));
					
					if($current_time <= $cancelled_time){
						$user_can_cancel_event = 1;
					}
					//echo $user_can_cancel_event.'==>'.$current_time.'===>'.$event_start_time.'===>'.$cancelled_time; die;
				}
				
				$data['user_can_cancel_event'] = $user_can_cancel_event;
			
				
				//$this->load->view('dojo_appointment_cancel', $data);
				$front_layout_type = $this->query_model->site_front_layout_type();
				$data['front_layout_type'] = $front_layout_type;
				if($front_layout_type == "new_layout_v1"){
					$this->load->view('layouts/'.$front_layout_type.'/dojo_appointment_cancel', $data);
				}else{
					$this->load->view('dojo_appointment_cancel', $data);
				}
			}else{
				$data['error_msg_heading'] = "Sorry, we couldn't cancel your booking.";
				$data['error_msg_text'] = '{ "message": "No matching booking could be found.", "type": "invalid_edit_hash" }';
				$this->load->view('dojo_appointment_error_page', $data);
			}
		}
		
	}
	
	public function reschedule(){
		
		$edit_hash = $this->uri->segment(4);
		$data = array();
		if(!empty($edit_hash)){
			$appointment_detail = $this->query_model->getBySpecific('tbl_nylas_calendar_events','edit_hash',$edit_hash);
			
			if(!empty($appointment_detail)){
				$appointment_detail = $appointment_detail[0];
				
				$data = $this->get_dojo_calendar($this->uri->segment(2),'default');
				
				$data['name'] = $appointment_detail->participant_name;
				$data['email'] = $appointment_detail->participant_email;
				$data['phone'] = $appointment_detail->participant_phone;
				
				$data['form_autofilled'] = 1;
				$data['request_type'] = 'reschedule';
				$data['edit_hash'] = $edit_hash;
				$data['appointment_detail'] = $appointment_detail;
				
				
				//$this->load->view('dojo_appointment_calendar', $data);
				$front_layout_type = $this->query_model->site_front_layout_type();
				$data['front_layout_type'] = $front_layout_type;
				if($front_layout_type == "new_layout_v1"){
					$this->load->view('layouts/'.$front_layout_type.'/dojo_appointment_calendar', $data);
				}else{
					$this->load->view('dojo_appointment_calendar', $data);
				}
			}else{
				$data['error_msg_heading'] = "Sorry, we couldn't reschedule your booking.";
				$data['error_msg_text'] = '{ "message": "No matching booking could be found.", "type": "invalid_edit_hash" }';
				
				$this->load->view('dojo_appointment_error_page', $data);
			}
		}
	}
	
	public function get_dojo_calendar($slug = '', $request_type = ''){
		
		$data = array();
		$schedule_page_slug = $slug;
		
		$scheduler = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','slug',$schedule_page_slug);
		
		if(!empty($schedule_page_slug) && !empty($scheduler)){
			
			
			$scheduler = $scheduler[0];
			
			date_default_timezone_set($scheduler->timezone);
			
			$start_date = date('Y-m-d');
			if($scheduler->min_booking_notice_type == "days"){
				
				$min_booking_notice_days = $scheduler->min_booking_notice;
				$start_date = date('Y-m-d',strtotime("+$min_booking_notice_days days"));
				
			}
			
			if($scheduler->future_limit_type == "days"){ 
				$furture_limit_days = $scheduler->future_limit - 1;
				$end_date = date('Y-m-d', strtotime("+ $furture_limit_days days"));
			}elseif($scheduler->future_limit_type == "weeks"){
				$end_date = date('Y-m-d', strtotime("+ ".$scheduler->future_limit." weeks"));
			}elseif($scheduler->future_limit_type == "months"){
				$end_date = date('Y-m-d', strtotime("+ ".$scheduler->future_limit." months"));
			}
			
			
			$schedule_times =  $this->query_model->getBySpecific('tbl_dojo_calendar_scheduler_times','scheduler_id',$scheduler->id);
			$weekDays = array();
			if(!empty($schedule_times)){
				foreach($schedule_times as $schedule_time){
					$week_days = !empty($schedule_time->days) ? unserialize($schedule_time->days) : '';
					if(!empty($week_days)){
						foreach($week_days as $week_day){
							$week_day = trim($week_day);
							$weekDays[$week_day] = $week_day;
						}
					}
				}
			}
			
			
			$scheduler_dates = array();
			
			$begin = new DateTime($start_date);
			$end = new DateTime($end_date);

			$interval = DateInterval::createFromDateString('1 day');
			$period = new DatePeriod($begin, $interval, $end);
			
			foreach ($period as $dt) {
				if(!empty($weekDays) && in_array($dt->format("l"),$weekDays)){
					$scheduler_dates[$dt->format("Y-m-d")] = $dt->format("Y-m-d");
				}
				
			}
			
			
			$data['scheduler_dates'] = $scheduler_dates;
			$data['scheduler_week_days'] = $weekDays;
			$data['scheduler'] = $scheduler;
			
			//echo '<pre>data'; print_r($data); die;
			
			$this->db->where('id',1);
			$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
			$appointment_calendar_api = $this->query_model->appointment_calendar_api();
			
			$allContacts = array();
			if($appointment_calendar_api['type'] == 1){
					
				if($appointment_calendar_api['multi_calendar_check'] == 1 && $data['multi_location'][0]->field_value == 1){
					
					$allContacts = $this->query_model->getNylasMultiLocations();
					
				}
			}
			$data['allContacts'] = $allContacts;
			
			$data['schedular_url'] = base_url().'appointment/'.$scheduler->slug;
			
			return $data;
		}else{
			
			$data['error_msg_heading'] = "Sorry, we couldn't create your booking.";
			$data['error_msg_text'] = '{ "message": "No matching schedular could be found.", "type": "invalid_schedular" }';
				
			$this->load->view('dojo_appointment_error_page', $data);
		}
		
		
	}
	
public function ajax_request(){
	
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	
	if($action == "available_schedular_times"){
		
		$schedular_id = (isset($_POST['schedular_id']) && !empty($_POST['schedular_id'])) ? $_POST['schedular_id'] : 0;
		$schedular_date = (isset($_POST['schedular_date']) && !empty($_POST['schedular_date'])) ? $_POST['schedular_date'] : '';
		if(!empty($schedular_id) && !empty($schedular_date)){
			
			
			$result = array();
			$result['res'] = 0;
			$scheduler = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','id',$schedular_id);
			
			if(!empty($scheduler)){
				
				$scheduler = $scheduler[0];
				
				date_default_timezone_set($scheduler->timezone);
				
				if($scheduler->duration_type == "minutes"){ 
					$duration_minutes = $scheduler->duration;
				}elseif($scheduler->duration_type == "hours"){
					$duration_minutes = $scheduler->duration * 60;
				}
				
				
				$schedular_week_day = date('l', strtotime($schedular_date));
				$schedule_times =  $this->query_model->getBySpecific('tbl_dojo_calendar_scheduler_times','scheduler_id',$schedular_id);
				
				$available_schedulars = array();
				$schedularTimes = array();
				if(!empty($schedule_times)){
					$i = 0;
					foreach($schedule_times as $schedule_time){
						$week_days = !empty($schedule_time->days) ? unserialize($schedule_time->days) : '';
						if(!empty($week_days)){
							foreach($week_days as $week_day){
								$week_day = trim($week_day);
								if($schedular_week_day == $week_day){
									//$available_schedulars[$week_day][$i] = $schedule_time;
									
									$start_date = $schedule_time->start_time;
									$end_time = $schedule_time->end_time;
									$new_end_time = date('H:i:s', strtotime($end_time. " -$duration_minutes minutes"));
									
									$range=range(strtotime($start_date),strtotime($new_end_time),$duration_minutes * 60);
									
									foreach($range as $time){
										$sch_time = date("H:i",$time);
										$schedularTimes[$schedule_time->id][$sch_time] = date("h:i A",$time);
									}
									
									
								}
							
							}
						}
					$i++;
					}
				}
				
				/*$schedularTimes = array();
				
				if(isset($available_schedulars[$schedular_week_day]) && !empty($available_schedulars[$schedular_week_day])){
					
					foreach($available_schedulars[$schedular_week_day] as $schedular_time){
						
						$start_date = $schedular_time->start_time;
						$end_time = $schedular_time->end_time;
						
						$range=range(strtotime($start_date),strtotime($end_time),$duration_minutes * 60);
						foreach($range as $time){
							$time = date("H:i",$time);
							$schedularTimes[$schedular_time->id][$time] = $time;
						}
						
					}
					
				}*/
				
				
				$current_date = date('Y-m-d');
				$schedular_date = date('Y-m-d',strtotime($schedular_date));
				$seelcetd_current_date = 0;
				
				if($current_date == $schedular_date){
					if($scheduler->min_booking_notice_type == "hours"){ 
						$min_booking_minutes = $scheduler->min_booking_notice * 60;
						$current_time = date('H:i');
						$minmum_booking_time = date('H:i',strtotime("+$min_booking_minutes minutes"));
						
						$seelcetd_current_date = 1;
					}
					
				}
				
				$avaiableTimes = array();
				
				if(!empty($schedularTimes)){
					
					$this->db->select(array('id','start_time'));
					$this->db->where('location_id',$scheduler->location_id);
					$this->db->where('schedular_id',$schedular_id);
					$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d') = ", $schedular_date);
					$booked_appointments = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_status','confirmed');
					
					
					$bookedTimes = array();
					$bufferTimes = array();
					$schedular_buffer_minutes = 0;
					$schedular_buffer_minutes = 0;
					if($scheduler->buffer_time_type == "minutes"){
						$schedular_buffer_minutes = $scheduler->buffer_time;
					}elseif($scheduler->buffer_time_type == "hours"){
						$schedular_buffer_minutes = $scheduler->buffer_time * 60;
					}
					
					if(!empty($booked_appointments)){
						foreach($booked_appointments as $booked_appointment){
							$appointment_time = date('H:i',strtotime($booked_appointment->start_time));
							$bookedTimes[$appointment_time][$booked_appointment->id] = $appointment_time;
							
							if(!empty($schedular_buffer_minutes) && $schedular_buffer_minutes > 0){
								if($duration_minutes >= $schedular_buffer_minutes){
									$before_time = date('H:i',strtotime("-$duration_minutes minutes",strtotime($appointment_time)));
									$after_time = date('H:i',strtotime("+$duration_minutes minutes",strtotime($appointment_time)));
									
									$bufferTimes[$before_time] = $before_time;
									$bufferTimes[$after_time] = $after_time;
								}else{
									$repeat_duration_minutes = $schedular_buffer_minutes / $duration_minutes;
									$avg_repeat = floor($repeat_duration_minutes);
									$repeatations_time = ($repeat_duration_minutes > $avg_repeat) ? $avg_repeat + 1 : $avg_repeat;
									
								
									
									for($i = 1; $i <= $repeatations_time; $i++){
										
										$buffer_duration_minutes = $duration_minutes * $i;
											
										$before_time = date('H:i',strtotime("-$buffer_duration_minutes minutes",strtotime($appointment_time)));
										$after_time = date('H:i',strtotime("+$buffer_duration_minutes minutes",strtotime($appointment_time)));
										
										$bufferTimes[$before_time] = $before_time;
										$bufferTimes[$after_time] = $after_time;
									}
									
								}
							}
							//echo $scheduler->buffer_time_type.'===>'.$scheduler->buffer_time; die;
						}
					}
					//echo '<pre>bufferTimes'; print_r($bufferTimes); die;
					$result['res'] = 1;
					foreach($schedularTimes as $schedular_time){
						if(!empty($schedular_time)){
							foreach($schedular_time as $key => $time){
								$show_time = 1;
								
								if(isset($bookedTimes[$key]) && !empty($bookedTimes[$key]) && count($bookedTimes[$key]) >= $scheduler->attendee_capacity){
									$show_time = 0;
								}elseif($seelcetd_current_date == 1){
									$event_time = date('H:i',strtotime($time));
									$show_time = ($event_time > $minmum_booking_time) ? 1 : 0;
								}
								
								if(!empty($bufferTimes) && $show_time == 1){
									$show_time = (!in_array($key,$bufferTimes)) ? 1 : 0;
								}
								
								if($show_time == 1){
									$avaiableTimes[$key] = $time;
								}
								
							}
						}
					}
					
					ksort($avaiableTimes);
				}
				//echo '<pre>avaiableTimes'; print_r($avaiableTimes); die;
				$result['avaiable_times'] = $avaiableTimes;
				$result['schedular_date'] = $schedular_date;
				$result['scheduler'] = $scheduler;
			}
			
		}
		
		$this->load->view('dojo_appointment_calendar_times', $result);
		
	}elseif($action == "appt_event_info"){
		$schedular_id = (isset($_POST['schedular_id']) && !empty($_POST['schedular_id'])) ? $_POST['schedular_id'] : 0;
		$schedular_date = (isset($_POST['schedular_date']) && !empty($_POST['schedular_date'])) ? $_POST['schedular_date'] : '';
		$schedular_time = (isset($_POST['schedular_time']) && !empty($_POST['schedular_time'])) ? $_POST['schedular_time'] : '';
		
		if(!empty($schedular_id) && !empty($schedular_date) && !empty($schedular_time)){
			$result = array();
			$result['res'] = 0;
			
			$this->db->select(array('id','title','slug','location','timezone','duration_type','duration'));
			$scheduler = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','id',$schedular_id);
			
			if(!empty($scheduler)){ 
			
				//date_default_timezone_set($scheduler->timezone);
				
				$result['res'] = 1;
				$result['schedular']['id'] = $scheduler[0]->id;
				$result['schedular']['title'] = $scheduler[0]->title;
				$result['schedular']['slug'] = $scheduler[0]->slug;
				$result['schedular']['location'] = $scheduler[0]->location;
				$result['schedular']['timezone'] = $scheduler[0]->timezone;
				$result['schedular']['day_text'] = date('l',strtotime($schedular_date));
				$result['schedular']['date_text'] = date('F d, Y',strtotime($schedular_date));
				$result['schedular']['date'] = $schedular_date;
				
				if($scheduler[0]->duration_type == "minutes"){ 
					$duration_minutes = $scheduler[0]->duration;
					
				}elseif($scheduler[0]->duration_type == "hours"){
					$duration_minutes = $scheduler[0]->duration * 60;
				}
				
				$result['schedular']['start_time'] = $schedular_time;
				$result['schedular']['end_time'] = date('h:i A', strtotime("+ $duration_minutes minutes", strtotime($schedular_time)));
				
			}
			
			echo json_encode($result); die;
		}
		
	}elseif($action == "save_dojo_appt_booking_form"){
		
		
		$appointment_calendar_api = $this->query_model->appointment_calendar_api();
		
		if($appointment_calendar_api['type'] == 1 && $appointment_calendar_api['calendar_api'] == "dojo_calendar"){
			
			parse_str($_POST['formData'], $formData);
			//echo '<pre>formData'; print_r($formData); die;
			unset($_POST);
			$_POST = $formData;
			$_POST['calendar_api'] = 'dojo_calendar';
			//echo '<pre>POST'; print_r($_POST); die;
			// checking hunney Post
			$errors = $this->query_model->checkHunneyPost($_POST);
			$result = array();
			$result['res'] = 0;
			$result['error_type'] = '';
			
			if(!empty($errors)){
				$result['error_type'] = 'spam_error';
				$result['errors'] = $errors;
			}else{
				
				$edit_hash = (isset($_POST['edit_hash']) && !empty($_POST['edit_hash'])) ? $_POST['edit_hash'] : '';
				
				$appointment_detail = $this->query_model->getBySpecific('tbl_nylas_calendar_events','edit_hash',$edit_hash);
				if(!empty($appointment_detail)){
					$appointment_detail = $appointment_detail[0];
					$event_id = $appointment_detail->event_id;
					$updateEventData = array();
					$updateEventData['event_status'] = 'cancelled';
					$updateEventData['cancel_reason'] = 'Cancelled this booking because of reschedule.';
					$this->query_model->updateData('tbl_nylas_calendar_events', 'edit_hash', $edit_hash , $updateEventData);
					
					/*$template_type = "cancel_event";
					$this->nylas_calendar_model->sendEventEmailToSparkpostApi($appointment_detail,$template_type,$event_id,''); 	
					$this->nylas_calendar_model->sendTwilioMsgFromTwilioApi($appointment_detail,$template_type); */
				}
				//die('new');
				
				$dojo_calendar_api = $this->query_model->getbySpecific('tbl_dojo_calendar_api', 'id', 1);
				
				//$result['res'] = 1;
				
				$schedular_id = (isset($_POST['schedular_id']) && !empty($_POST['schedular_id'])) ? $_POST['schedular_id'] : 0;
			
				$this->db->select(array('id','title','slug','timezone','location_id','location'));
				$schedular_detail = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','id',$schedular_id);
				
				if(!empty($schedular_detail)){
					
					date_default_timezone_set($schedular_detail[0]->timezone);
				
					
					$eventData = array();
					$eventData['participant_name'] = (isset($_POST['name']) && !empty($_POST['name'])) ? $_POST['name'] : '';
					$eventData['participant_email'] = (isset($_POST['form_email_2']) && !empty($_POST['form_email_2'])) ? $_POST['form_email_2'] : '';
					$eventData['participant_phone'] = (isset($_POST['phone']) && !empty($_POST['phone'])) ? $_POST['phone'] : '';
					//$eventData['location_id'] = (isset($_POST['school']) && !empty($_POST['school'])) ? $_POST['school'] : 0;
					$eventData['location_id'] = ($appointment_calendar_api['multi_calendar_check'] == 1) ? $schedular_detail[0]->location_id : 0;
					$eventData['schedular_id'] = $schedular_id;
					
					$eventData['calendar_api'] = $_POST['calendar_api'];
					
					$booking_date = (isset($_POST['booking_date']) && !empty($_POST['booking_date'])) ? $_POST['booking_date'] : '';
					
					$eventData['start_time'] = (!empty($booking_date) && isset($_POST['booking_start_time']) && !empty($_POST['booking_start_time'])) ? date('Y-m-d H:i:s', strtotime($booking_date .' '.$_POST['booking_start_time'])) : '';
					$eventData['end_time'] = (!empty($booking_date) && isset($_POST['booking_end_time']) && !empty($_POST['booking_end_time'])) ? date('Y-m-d H:i:s', strtotime($booking_date .' '.$_POST['booking_end_time'])) : '';
					
					$eventData['event_id'] = rtrim(strtr(base64_encode($schedular_id.'-'.$eventData['start_time']), '+/', '-_'), '=');
					$eventData['event_status'] = (isset($_POST['booking_status']) && !empty($_POST['booking_status'])) ? $_POST['booking_status'] : 'confirmed';
					$eventData['event_title'] = $schedular_detail[0]->title;
					$eventData['event_location'] = $schedular_detail[0]->location;
					
					//echo base64_decode(str_pad(strtr($eventData['event_id'], '-_', '+/'), 4 - ((strlen($eventData['event_id']) % 4) ?: 4), '=', STR_PAD_RIGHT));	
					
					$eventData['edit_hash'] = md5(uniqid($eventData['event_id'].time(), true));
					
					$eventData['event_reschedule_url'] = base_url().'appointment/'.$schedular_detail[0]->slug.'/reschedule/'.$eventData['edit_hash'];
					$eventData['event_cancel_url'] = base_url().'appointment/'.$schedular_detail[0]->slug.'/cancel/'.$eventData['edit_hash'];
					$eventData['created'] = date('Y-m-d H:i:s');
					
					if(!empty($edit_hash) && !empty($appointment_detail)){
						$eventData['canceled_event_id'] = $edit_hash;
					}
					
					$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($eventData['location_id']);
					
					if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
						$this->db->where('location_id',$multi_nylas_result['location_id']);
					}else{
						$this->db->where('location_id',0);
					}
					$this->db->where('participant_email',$eventData['participant_email']);
					$event_record = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$eventData['event_id']);
					
					$event_id = '';
					
					if(empty($event_record)){
						
						$result['res'] = 1;
						$result['thank_you_text'] = $dojo_calendar_api[0]->thank_you_text;
						$result['thank_you_text_secondary'] = $dojo_calendar_api[0]->thank_you_text_secondary;
						$this->query_model->insertData('tbl_nylas_calendar_events', $eventData);
						
						if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
							$this->db->where('location_id',$multi_nylas_result['location_id']);
						}else{
							$this->db->where('location_id',0);
						}
						$this->db->where('participant_email',$eventData['participant_email']);
						$event_record = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$eventData['event_id']);
						
						if(!empty($event_record)){
							$event_record = $event_record[0];
							$event_id = !empty($event_record) ? $event_record->event_id : '';
							
							if(!empty($edit_hash) && !empty($appointment_detail)){
								$template_type = "reschedule_event";
							}else{
								$template_type = "day_1";
							}
							
							
							//$event_record = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$event_id);
							$this->custom_functions_model->syncBookingOnGoogleCalender($event_record,$event_id);
							//echo '<pre>event_record'; print_r($event_record); die;
							$this->nylas_calendar_model->sendEventEmailToSparkpostApi($event_record,$template_type,$event_id,''); 	
							$this->nylas_calendar_model->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
							
							
							//die('all done');
						}
						
						
					}else{
						$event_record = $event_record[0];
						$event_id = !empty($event_record) ? $event_record->event_id : '';
						
						$result['res'] = 0;
						$result['error_type'] = 'duplicate_participant';
						$result['error_msg_text_1'] = "Sorry, we couldn't create your booking.";
						$result['error_msg_text_2'] = 'You are already attending this event';
						
					}
					
					if($_SERVER['HTTP_HOST'] == "localhost"){
						
						//$template_type = "day_1";
						
						//$this->nylas_calendar_model->sendEventEmailToSparkpostApi($event_record,$template_type,$event_id,''); 	
						//$this->nylas_calendar_model->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
					}
					
					
				}
						
			}
			//die('passs');
			echo json_encode($result); die;
		}
		
	}elseif($action == "cancel_appointment"){
		parse_str($_POST['formData'], $formData);
		
		$edit_hash = (isset($formData['edit_hash']) && !empty($formData['edit_hash'])) ? $formData['edit_hash'] : '';
		$cancel_reason = (isset($formData['cancel_reason']) && !empty($formData['cancel_reason'])) ? $formData['cancel_reason'] : '';
		$request_type = (isset($_POST['request_type']) && !empty($_POST['request_type'])) ? $_POST['request_type'] : '';
		
		$result = array();
		$result['res'] = 0;
		
		if(!empty($edit_hash)){
			$this->db->where('event_status !=','cancelled');
			$event_record = $this->query_model->getBySpecific('tbl_nylas_calendar_events','edit_hash',$edit_hash);
			
			if(!empty($event_record)){
				
				$event_record = $event_record[0];
				$event_id = $event_record->event_id;
				$updateData = array();
				$updateData['cancel_reason'] = $cancel_reason;
				$updateData['event_status'] = 'cancelled';
				if($request_type == "delete"){
					$updateData['is_delete'] = 1;
				}
				
				

				$this->query_model->update('tbl_nylas_calendar_events', $event_record->id, $updateData);
				
				$template_type = "cancel_event";
				
				
				$this->custom_functions_model->cancelBookingOnGoogleCalender($event_record,$event_id);
				
				$this->nylas_calendar_model->sendEventEmailToSparkpostApi($event_record,$template_type,$event_id,''); 	
				$this->nylas_calendar_model->sendTwilioMsgFromTwilioApi($event_record,$template_type); 
				
				$result['res'] = 1;
				
				$result['thank_you_text'] = ($request_type == "delete") ?  'Appointment deleted' : 'Appointment cancelled';
				$result['thank_you_text_secondary'] = ($request_type == "delete") ?  'Your appointment has been deleted' :  'Your appointment has been cancelled';
			}else{
				$result['res'] = 0;
				$result['error_type'] = 'already_cancelled';
				$result['error_msg_text_1'] =  ($request_type == "delete") ?  "Sorry, we couldn't delete your appointment." : "Sorry, we couldn't cancel your appointment.";
				$result['error_msg_text_2'] =  ($request_type == "delete") ?  'You have already deleted your appointment' : 'You have already cancelled your appointment';
			}
			
			
		}
		
		echo json_encode($result); die;
	}
}
	

}