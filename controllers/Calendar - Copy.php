<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Calendar extends CI_Controller {

	public function index($slug = '')
	{
		$data = array();
		$data['action'] = 'add_event';
		$data['schedule_page_slug'] = $this->uri->segment(2);
		$this->load->view('appointment_calendar', $data);
		
	}
	
	public function cancel()
	{
		
		$data = array();
		$data['action'] = 'cancel_event';
		$nylas_domain_url = 'https://schedule.nylas.com';
		$data['iframe_url'] = (isset($_SERVER['REQUEST_URI']) && !empty($_SERVER['REQUEST_URI'])) ? str_replace('/calendar',$nylas_domain_url,$_SERVER['REQUEST_URI']) : '';
	
		$this->load->view('appointment_calendar', $data);
		
	}
	
	public function reschedule()
	{
		$data = array();
		$data['action'] = 'reschedule_event';
		$nylas_domain_url = 'https://schedule.nylas.com';
		$data['iframe_url'] = (isset($_SERVER['REQUEST_URI']) && !empty($_SERVER['REQUEST_URI'])) ? str_replace('/calendar',$nylas_domain_url,$_SERVER['REQUEST_URI']) : '';
		$this->load->view('appointment_calendar', $data);
		
	}
	
	
	public function thankyou(){
		$data = array();
		$this->load->view('appointment_calendar_thankyou', $data);
	}
	

}