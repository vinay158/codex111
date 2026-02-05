<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Video_tutorials extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$this->load->model("marketing_tutorials_model");
	}
	
	public function index()
	{
		
	if($this->session->userdata['user_level'] != 1){ 
			$usrePermissions = $this->query_model->getUserPermission($this->session->userdata('userid'));// vinay 19/11
			
			if(strstr($usrePermissions[0]->slug, 'admin/video-tutorials')){
				
			}else{
				redirect("admin/dashboard");
			}
		} 
		
		$is_logged_in = $this->session->userdata('is_logged_in');
			if(!empty($is_logged_in) && $is_logged_in == true)
			{ 
				
				$data['title'] = "Marketing Tutorials";
				$data['link_type'] = "video-tutorials";
				
				$data['dojo_vimeo_domain_url'] = $this->marketing_tutorials_model->get_dojo_vimeo_domain_url();
				
				$result = $this->marketing_tutorials_model->get_tutorials('video-tutorials');
				
				
				
				$data['featured_album'] = (isset($result->featured_album) && !empty($result->featured_album)) ? $result->featured_album : '';
				$data['albums'] = (isset($result->albums) && !empty($result->albums)) ? $result->albums : '';
				$data['status'] = (isset($result->status) && !empty($result->status)) ? $result->status : '';
				//echo '<pre>data'; print_r($data); die;
				
				if((!empty($data['featured_album']) && count($data['featured_album']) > 0) || (!empty($data['albums']) &&  count($data['albums']) > 0)){
					
				}else{
					redirect("admin/dashboard");
				}
				
				/*$this->db->select(array('cat_id','cat_name','cat_slug','cat_type'));
				$this->db->where('cat_type','marketing_tutorials');
				$cat_detail = $this->query_model->getBySpecific('tblcategory','cat_slug','video_tutorials');
				
				if(!empty($cat_detail)){
					
					$this->db->where('published',1);
					$this->db->where('is_featured',1);
					$data['featured_album'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "marketing_tutorial_cat", $cat_detail[0]->cat_id);
					
					
					$this->db->order_by('pos','asc');
					$this->db->where('published',1);
					$this->db->where('parent_id',0);
					$data['albums'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "marketing_tutorial_cat", $cat_detail[0]->cat_id);
				}*/
				
				$this->load->view('admin/video_tutorials_index', $data);	
			}else{
				redirect("admin/login");
			}
	}
	
public function album_detail(){
	
	if($this->uri->segment(3) != ""){
		$is_logged_in = $this->session->userdata('is_logged_in');
			if(!empty($is_logged_in) && $is_logged_in == true){ 
				$data['link_type'] = "video-tutorials";
				
				$data['dojo_vimeo_domain_url'] = $this->marketing_tutorials_model->get_dojo_vimeo_domain_url();
				
				$result = $this->marketing_tutorials_model->get_tutorial_videos($this->uri->segment(3),'video-tutorials');
				
				foreach($result as $key => $val){
					$data[$key] = $val;
				}
				//echo '<pre>data'; print_r($data); die;
				
				//echo '<pre>result'; print_r($result); die('passss');
				/*$this->db->select(array('cat_id','cat_name','cat_slug','cat_type'));
				$this->db->where('cat_type','marketing_tutorials');
				$cat_detail = $this->query_model->getBySpecific('tblcategory','cat_slug','video_tutorials');
				
				if(!empty($cat_detail)){
					$data['marketing_tutorial_cat_id'] = $cat_detail[0]->cat_id;
					$this->db->select(array('id','album','type','parent_id'));
					$this->db->where('published',1);
					$this->db->where('id',$this->uri->segment(3));
					$main_album = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "marketing_tutorial_cat", $cat_detail[0]->cat_id);
					
					$this->db->select(array('id','album'));
					$this->db->order_by('pos','asc');
					$this->db->where('published',1);
					//$this->db->where('id !=',$this->uri->segment(3));
					if(!empty($main_album) && $main_album[0]->type == "course"){
						$this->db->where('parent_id',$this->uri->segment(3));
					}else{
						$this->db->where('id',$this->uri->segment(3));
					}
					$other_albums = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "marketing_tutorial_cat", $cat_detail[0]->cat_id);
					//echo '<pre>other_albums'; print_r($other_albums); die;
					if(!empty($main_album)){
						
						$this->db->select(array('id','desc','video_id','video_type'));
						$this->db->order_by('pos','asc');
						$this->db->where('published',1);
						$main_album_videos = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $main_album[0]->id);
						
						$data['main_album']['album'] = !empty($main_album) ? $main_album[0] : '';
						$data['main_album']['videos'] = !empty($main_album_videos) ? $main_album_videos : '';
					}
					
					if(!empty($other_albums)){
						$i = 1;
						foreach($other_albums as $other_album){
							$this->db->select(array('id','desc','video_id','video_type'));
							$this->db->order_by('pos','asc');
							$this->db->where('published',1);
							$other_album_videos = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $other_album->id);
							//echo '<pre>other_album_videos'; print_r($other_album); die;
							if($main_album[0]->type == "course"){
								$data['other_album'][$other_album->id]['is_main_album'] = ($i == 1) ? 1 : 0;
							}else{
								$data['other_album'][$other_album->id]['is_main_album'] = ($this->uri->segment(3) == $other_album->id) ? 1 : 0;
							}
							
							$data['other_album'][$other_album->id]['album'] = $other_album;
							$data['other_album'][$other_album->id]['videos'] = !empty($other_album_videos) ? $other_album_videos : '';
						
							$i++;
						}
						
					}
				//echo '<pre>'; print_r($data['other_album']); die;	
					
					$this->db->select(array('id','album'));
					$this->db->order_by('pos','asc');
					$this->db->where('published',1);
					$data['resources'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "marketing_tutorial_cat", $cat_detail[0]->cat_id);
					
					
				}*/
				
				$this->load->view('admin/video_tutorials_detail', $data);
				
			}else{
				redirect("admin/login");
			}
	}
}

	
}