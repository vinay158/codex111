<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Google_calendar extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$this->load->model("setting_model");
		
	}
	
	public function index(){
		require_once 'vendor/google_autoload.php';
		
		$credentials_file_path = 'D:\xampp\htdocs\dojo_demov5\charismatic-sum-477114-d2-4510af5c90e0.json';
		

		putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentials_file_path);

		$client = new Google_Client();
		$client->useApplicationDefaultCredentials();

		// Set the required scope for Google Calendar
		$client->setScopes(['https://www.googleapis.com/auth/calendar']);

		// Refresh token if expired
		if ($client->isAccessTokenExpired()) {
			$client->refreshTokenWithAssertion();
		}
		//echo '<pre>client'; print_r($client); die;
		// Initialize Calendar service
		$service = new Google_Service_Calendar($client);
		
		$calendarId = 'dojodeveloper3@gmail.com'; // or calendar ID like abc123@group.calendar.google.com
		// --- Example: Add or Update Event ---
		$event = new Google_Service_Calendar_Event([
			'summary' => 'Test Appointment 1',
			'description' => 'Booked via PHP Script',
			'start' => [
				'dateTime' => '2025-11-05T11:15:00+05:30',
				'timeZone' => 'Asia/Kolkata',
			],
			'end' => [
				'dateTime' => '2025-11-05T11:30:00+05:30',
				'timeZone' => 'Asia/Kolkata',
			],
		]);

		try {
			// ✅ Insert new event
			$createdEvent = $service->events->insert($calendarId, $event);
			$googleEventId = $createdEvent->getId(); 
			 echo 'googleEventId==>'.$googleEventId; 
			 echo '<pre>createdEvent==>'; print_r($createdEvent); 
			 die;
			echo "✅ Event created: " . $createdEvent->htmlLink;
		} catch (Exception $e) {
			echo "❌ Error creating event: " . $e->getMessage();
		}


	}
	
	
	public function get_dojo_calendar_dates(){
		$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($data['selected_location_id']);
		$data['multi_nylas_result'] = $multi_nylas_result;
		$scheduler = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','slug',$schedule_page_slug);
	}
}