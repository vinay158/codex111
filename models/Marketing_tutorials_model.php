<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Marketing_tutorials_model extends CI_Model{
	
	var $table = 'tblsite';	
	
	
	
	
	public function get_dojo_vimeo_domain_url(){
		
		$url = 'http://localhost/dojo_vimeo_v1/';
		
		if($_SERVER['HTTP_HOST'] != "localhost"){
			
			$url = 'https://marketing-tutorials.dojoonlinemarketing.com/';
		}
		return $url;
	}
	
	
	
	public function get_tutorials($type = ''){
		
		if(!empty($type)){
			$dojo_vimeo_domain_url = $this->get_dojo_vimeo_domain_url();
			$result = array();
			
			$url = $dojo_vimeo_domain_url.'site/get_tutorials/'.$type;
			
			$result = $this->curlRequestGet($url);
			
			return $result;
		}
		
	}
	
	
	
	
	
	public function get_tutorial_videos($album_id = '',$type = ''){
		
		if(!empty($album_id) && !empty($type)){
			$dojo_vimeo_domain_url = $this->get_dojo_vimeo_domain_url();
			$result = array();
			
			$url = $dojo_vimeo_domain_url.'site/get_tutorial_videos/'.$type.'/'.$album_id;
			
			$result = $this->curlRequestGet($url);
			
			return $result;
			
		}
		
	}
	
	
	
	
	public function count_watched_videos($album_id = ''){
		
		if(!empty($album_id)){
			
			$dojo_vimeo_domain_url = $this->get_dojo_vimeo_domain_url();
			$result = array();
			
			$url = $dojo_vimeo_domain_url.'site/count_watched_videos/'.$album_id;
			//echo $url; die;
			$request = curl_init($url); // initiate curl object
			curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
			curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
			
			curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
			curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
			curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);
			//curl_setopt($request, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 

			$response = (string)curl_exec($request); // execute curl post and store results in $response
			$error_msg = curl_error($request);
			curl_close($request); // close curl object
			
			if(!empty($response)){
				
				$result = json_decode($response,true);
				
				
			}
		//	echo '<pre>result'; print_r($result); die;
			return $result;
		}
	}
	
	
public function get_dashboard_tutorial_videos(){
			
		$dojo_vimeo_domain_url = $this->get_dojo_vimeo_domain_url();
		$result = array();
		
		$url = $dojo_vimeo_domain_url.'site/get_dashboard_tutorial_videos';
		
		$result = $this->curlRequestGet($url);
			
		return $result;
}


	public function dashboard_video_popup($postData){
		
		$dojo_vimeo_domain_url = $this->get_dojo_vimeo_domain_url();
		$result = array();
		
		
		$url = $dojo_vimeo_domain_url.'site/dashboard_video_popup';
		
		
		$result = $this->curlRequestPost($url,$postData);
			
		return $result;
		
	}
	
	public function watched_album_videos($postData){
		
		$dojo_vimeo_domain_url = $this->get_dojo_vimeo_domain_url();
		$result = array();
		
		
		$url = $dojo_vimeo_domain_url.'site/watched_album_videos';
		
		$result = $this->curlRequestPost($url,$postData);
			
		return $result;
	}
	
	public function get_video_detail($postData){
		
		$dojo_vimeo_domain_url = $this->get_dojo_vimeo_domain_url();
		$result = array();
		
		
		$url = $dojo_vimeo_domain_url.'site/get_video_detail';
		
		$result = $this->curlRequestPost($url,$postData);
			
		return $result;
	}
	
	
	
	
	
	public function curlRequestGet($url){
		
		$result = array();
		
		$request = curl_init($url); // initiate curl object
		curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
		curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
		
		curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
		curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
		curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

		$response = (string)curl_exec($request); // execute curl post and store results in $response
		$error_msg = curl_error($request);
		curl_close($request); // close curl object
		
		if(!empty($response)){
			
			$result = json_decode($response);
			
			
		}
		
		return $result;
	}
	
	public function curlRequestPost($url, $postData){
		
		$result = array();
		
		$request = curl_init($url); // initiate curl object
		curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
		curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
		
		curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
		curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
		curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($request, CURLOPT_CUSTOMREQUEST, 'POST');
		curl_setopt($request, CURLOPT_POSTFIELDS, $postData);
		

		$response = (string)curl_exec($request); // execute curl post and store results in $response
		$error_msg = curl_error($request);
		curl_close($request); // close curl object
		
		if(!empty($response)){
			
			$result = json_decode($response);
			
			
		}
		
		return $result;
	}
	
}