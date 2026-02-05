<?php 
class Reviews extends CI_Controller{
	
	function __construct(){
		parent::__construct();
		
		
	}
	
	function index(){
		
		
		$data['reviews'] =  $this->query_model->getbySpecific('tbl_review_api', 'id', 1);
		
		$data['front_embed_code'] = '';
		$selected_location_slug = '';
		if($this->uri->segment(2) != ""){
			
			$selected_location_slug = $this->uri->segment(2);
		}else{
			
			
			if($data['reviews'][0]->type == 1 && $data['reviews'][0]->multi_social_reviews_check == 1 ){
				
				$this->db->limit(1);
				$this->db->select(array('id','name','slug'));
				$this->db->where("published", 1);
				$this->db->where("main_location", 1);
				$this->db->where("front_embed_code is NOT NULL", NULL, FALSE);
				$default_location = $this->query_model->getbyTable("tblcontact");
				
				if(empty($default_location)){
					$this->db->limit(1);
					$this->db->select(array('id','name','slug'));
					$this->db->where("published", 1);
					$this->db->where("location_type", 'regular_link');
					$this->db->where("front_embed_code is NOT NULL", NULL, FALSE);
					$this->db->order_by('pos', 'asc');
					$default_location = $this->query_model->getbyTable("tblcontact");
				}
				//echo '<pre>default_location'; print_r($default_location); die;
				if(empty($default_location)){
					redirect(base_url());
				}
				
				$selected_location_slug = !empty($default_location) ? $default_location[0]->slug : '';
			}
			
			
		}
		
		$data['selected_location_slug'] = $selected_location_slug;
		
		if($data['reviews'][0]->type == 1){
			
			
			$this->db->where('id',1);
			$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
			
			$this->db->where('id',9);
			$multi_social_field =  $this->query_model->getbyTable('tblconfigcalendar');
			
			$facebook_reviews = '';
			$google_reviews = '';
			if($multi_social_field[0]->field_value == 1 && $data['multi_location'][0]->field_value == 1){
				
				$this->db->select(array('id','name','main_location','google_reviews','facebook_reviews'));
				$location_detail =  $this->query_model->getMainLocation("tblcontact");
				
				$facebook_reviews = !empty($location_detail) ? $location_detail[0]->facebook_reviews : '';
				$google_reviews =  !empty($location_detail) ? $location_detail[0]->google_reviews : '';
			}else{
				
				$this->db->select(array('google_reviews','facebook_reviews'));
				$site_setting =  $this->query_model->getbyTable("tblsite");
				
				$facebook_reviews = !empty($site_setting) ? $site_setting[0]->facebook_reviews : '';
				$google_reviews =  !empty($site_setting) ? $site_setting[0]->google_reviews : '';
			}
			
			$data['facebook_reviews'] = $facebook_reviews;
			$data['google_reviews'] = $google_reviews;
			
			
			$this->db->where("published", 1);
			$this->db->where("location_type", 'regular_link');
			if($data['multi_location'][0]->field_value == 1){
				$this->db->where("main_location", 0);
			}
			$this->db->order_by('pos', 'asc');
			$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
			
			
			if($data['reviews'][0]->multi_social_reviews_check == 1 ){
					
				if($data['multi_location'][0]->field_value == 1){
					
					
					
					$this->db->select(array('id','name','slug'));
					$this->db->where("published", 1);
					$this->db->where("location_type", 'regular_link');
					$this->db->where("front_embed_code is NOT NULL", NULL, FALSE);
					$this->db->order_by('pos', 'asc');
					$data['allSocialLocations'] = $this->query_model->getbyTable("tblcontact");
					
					
					//echo '<pre>allSocialLocations'; print_r($data['allSocialLocations']); die;
					$this->db->select(array('slug','front_embed_code'));
					$location_review = $this->query_model->getBySpecific('tblcontact','slug',$selected_location_slug);
					
					$data['front_embed_code'] =  (!empty($location_review) && !empty($location_review[0]->front_embed_code)) ? $location_review[0]->front_embed_code : '';
					
				}
			}else{ 
				if(!empty($data['reviews'][0]->front_embed_code)){
					$data['front_embed_code'] = $data['reviews'][0]->front_embed_code;
				}else{
					redirect(base_url());
				}
				
			}
				
				
			$this->load->view('reviews',$data);
		}else{
			redirect(base_url());
		}

	}
	
	
/*public function get_reviews(){
		
		$data['reviews'] =  $this->query_model->getbySpecific('tbl_review_api', 'id', 1);
		
			if($data['reviews'][0]->type == 1 && !empty($data['reviews'][0]->google_place_id)){
				
				
				$this->db->where('id',1);
				$multi_location =  $this->query_model->getbyTable('tblconfigcalendar');
			
				$this->db->where("published", 1);
				$this->db->where("location_type", 'regular_link');
				if($multi_location[0]->field_value == 1){
					$this->db->where("main_location", 0);
				}
				$this->db->order_by('pos', 'asc');
				$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
				
				$this->load->view('get_reviews',$data);
			}
	}*/
	
/*public function ajax_save_google_reviews(){
    
    $insertData['author_name'] = (isset($_POST['author_name']) && !empty($_POST['author_name'])) ? $_POST['author_name'] : '';
    $insertData['profile_photo_url'] = (isset($_POST['profile_photo_url']) && !empty($_POST['profile_photo_url'])) ? $_POST['profile_photo_url'] : '';
    $insertData['rating'] = (isset($_POST['rating']) && !empty($_POST['rating'])) ? $_POST['rating'] : 0;
    $insertData['text'] = (isset($_POST['text']) && !empty($_POST['text'])) ? $this->remove_emoji($_POST['text']) : '';
    $insertData['time'] = (isset($_POST['time']) && !empty($_POST['time'])) ? date('Y-m-d H:i:s', $_POST['time']) : '';
    $insertData['relative_time_description'] = (isset($_POST['relative_time_description']) && !empty($_POST['relative_time_description'])) ? $_POST['relative_time_description'] : '';
    $insertData['created_at'] = date('Y-m-d H:i:s');
   // echo '<pre>'; print_r($insertData); die;
    if(!empty( $insertData['time'])){
        $this->db->select(array('id','time'));
        $record_exit = $this->query_model->getbySpecific('tbl_google_reviews', 'time',  $insertData['time']);
        if(empty($record_exit) && $insertData['rating'] > 4){
            $this->query_model->insertData('tbl_google_reviews',$insertData);
			
			$updateData['last_reviewed']  = date('Y-m-d H:i:s');
			$this->query_model->update('tbl_review_api', 1, $updateData);
        }
    
    }
    
}*/

public function ajax_google_reviews_store(){
    $action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
    $reviews = (isset($_POST['reviews']) && !empty($_POST['reviews'])) ? $_POST['reviews'] : '';
   //  echo '<pre>'; print_r($reviews); 
    if($action == "save_google_reviews" && !empty($reviews)){
        foreach($reviews as $review){
            $insertData = array();
             $insertData['author_name'] = (isset($review['author_name']) && !empty($review['author_name'])) ? $review['author_name'] : '';
            $insertData['profile_photo_url'] = (isset($review['profile_photo_url']) && !empty($review['profile_photo_url'])) ? $review['profile_photo_url'] : '';
            $insertData['rating'] = (isset($review['rating']) && !empty($review['rating'])) ? $review['rating'] : 0;
            $insertData['text'] = (isset($review['text']) && !empty($review['text'])) ? $this->remove_emoji($review['text']) : '';
            $insertData['time'] = (isset($review['time']) && !empty($review['time'])) ? date('Y-m-d H:i:s', $review['time']) : '';
            $insertData['relative_time_description'] = (isset($review['relative_time_description']) && !empty($review['relative_time_description'])) ? $review['relative_time_description'] : '';
            $insertData['created_at'] = date('Y-m-d H:i:s');
            //echo '<pre>'; print_r($insertData); 
            if(!empty( $insertData['time'])){
                $this->db->select(array('id','time','author_name'));
                $this->db->where('author_name',$insertData['author_name']);
                $record_exit = $this->query_model->getbySpecific('tbl_google_reviews', 'time',  $insertData['time']);
                
                if(empty($record_exit) && $insertData['rating'] > 4){
                    $this->query_model->insertData('tbl_google_reviews',$insertData);
        			
                }
            }
           
        }
        
        $updateData['last_reviewed']  = date('Y-m-d H:i:s');
        $this->query_model->update('tbl_review_api', 1, $updateData);
    }
}


function remove_emoji($string) {

    // Match Emoticons
    $regex_emoticons = '/[\x{1F600}-\x{1F64F}]/u';
    $clear_string = preg_replace($regex_emoticons, '', $string);

    // Match Miscellaneous Symbols and Pictographs
    $regex_symbols = '/[\x{1F300}-\x{1F5FF}]/u';
    $clear_string = preg_replace($regex_symbols, '', $clear_string);

    // Match Transport And Map Symbols
    $regex_transport = '/[\x{1F680}-\x{1F6FF}]/u';
    $clear_string = preg_replace($regex_transport, '', $clear_string);

    // Match Miscellaneous Symbols
    $regex_misc = '/[\x{2600}-\x{26FF}]/u';
    $clear_string = preg_replace($regex_misc, '', $clear_string);

    // Match Dingbats
    $regex_dingbats = '/[\x{2700}-\x{27BF}]/u';
    $clear_string = preg_replace($regex_dingbats, '', $clear_string);

    return $clear_string;
}

	

}
