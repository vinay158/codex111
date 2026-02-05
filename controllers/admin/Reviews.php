<?php 
class Reviews extends CI_Controller{
	
	function __construct(){
		parent::__construct();
		
		
	}
	
	function index(){
		
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		
		if($data['user_level'] != 1){
			$userPermissions = $this->query_model->getUserPermission($this->session->userdata('userid'));
			if(!empty($userPermissions) && strstr($userPermissions[0]->slug, 'admin/social-reviews')){
				
			}else{
				redirect('admin/dashboard');
			}
			
		}
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$data['title'] = "Reviews";
			
			$data['detail'] =  $this->query_model->getbySpecific('tbl_review_api', 'id', 1);
			
			$this->db->where('id',1);
			$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
			
			$selected_location_slug = '';
			$data['response'] = 0;
			$data['embed_code'] = '';
			if($this->uri->segment(3) != ""){
				
				$selected_location_slug = $this->uri->segment(3);
			}else{
				
				
				if($data['detail'][0]->type == 1 && $data['detail'][0]->multi_social_reviews_check == 1 ){
					$this->db->limit(1);
					$this->db->select(array('id','name','slug'));
					$this->db->where("published", 1);
					$this->db->where("location_type", 'regular_link');
					$this->db->where("embed_code is NOT NULL", NULL, FALSE);
					$this->db->order_by('pos', 'asc');
					$default_location = $this->query_model->getbyTable("tblcontact");
					
					if(empty($default_location)){
						redirect(base_url().'admin/dashboard');
					}
				
					//$selected_location_slug = !empty($default_location) ? $default_location[0]->slug : '';
					$selected_location_slug = '';
				}
				
			}
			
			$data['selected_location_slug'] = $selected_location_slug;
			
			if($data['detail'][0]->type == 1){
				
				
				if($data['detail'][0]->multi_social_reviews_check == 1 ){
					
					
					
					if($data['multi_location'][0]->field_value == 1){
						
						
						
						$this->db->select(array('id','name','slug'));
						$this->db->where("published", 1);
						$this->db->where("location_type", 'regular_link');
						$this->db->where("embed_code is NOT NULL", NULL, FALSE);
						$this->db->order_by('pos', 'asc');
						$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
						
						$data['embed_code'] = '';
						if(!empty($selected_location_slug)){
							$this->db->select(array('slug','embed_code'));
							$location_review = $this->query_model->getBySpecific('tblcontact','slug',$selected_location_slug);
							
							$data['embed_code'] =  (!empty($location_review) && !empty($location_review[0]->embed_code)) ? $location_review[0]->embed_code : '';
						}
						
					}
				}else{
					if(!empty($data['detail'][0]->embed_code)){
						$data['embed_code'] = $data['detail'][0]->embed_code;
					}else{
						redirect(base_url().'admin/dashboard');
					}
					
				}
				
				
		
				$this->load->view('admin/reviews',$data);
				
			}else{
				redirect(base_url().'admin/dashboard');
			}
			
		}

	}
	

}
