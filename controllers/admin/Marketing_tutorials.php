<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Marketing_tutorials extends CI_Controller {
	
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
			//echo '<pre>userpermission==>'; print_r($usrePermissions[0]->slug); die;
			if(strstr($usrePermissions[0]->slug, 'admin/marketing-tutorials')){
				
			}else{
				redirect("admin/dashboard");
			}
			
		} 
		
		
	$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{ 
			$data['title'] = "Marketing Tutorials";
			$data['title_cat1'] = "Video Tutorials";
			$data['title_cat2'] = "Marketing Resources";
			$data['link_type'] = "marketing_tutorials";
			
			$data['album_link_type'] = "marketing_tutorial_albums";
			
			$this->db->select(array('cat_id','cat_name','cat_slug'));
			$marketing_tutorial_cats = $this->query_model->getbySpecific('tblcategory','cat_type','marketing_tutorials');
			
			if(!empty($marketing_tutorial_cats)){
				foreach($marketing_tutorial_cats as $marketing_tutorial_cat){
					$this->db->order_by('pos asc, id desc');
					$this->db->select(array('id','published','album','category','cover','pos','marketing_tutorial_cat','cover_img','is_featured','type'));
					$this->db->where('parent_id',0);
					$this->db->where('marketing_tutorial_cat',$marketing_tutorial_cat->cat_id);
					$data['albums'][$marketing_tutorial_cat->cat_slug] = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "category", 26);
				}
			}
			
			
			$this->db->order_by('pos asc, id desc');
			$this->db->select(array('id','published','album','category','cover','pos','marketing_tutorial_cat','cover_img','is_featured'));
			$data['blogs'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "category", 26);
			//echo '<pre>data'; print_r($data); die;
			
			$this->load->view('admin/marketing_tutorials_index', $data);	
		}else{
			redirect("admin/login");
		}
	}
	public function sortthis(){
	
	$menu = $_POST['menu'];
	for ($i = 0; $i < count($menu); $i++) {

	$this->db->query("UPDATE `tbl_onlinedojo_videos` SET `pos`=" . $i . " WHERE `id`='" . $menu[$i] . "'") or die(mysqli_error($this->db->conn_id));
	}
	}
	
	
		
public function deleteVideoCustomImage(){
		
		if(count($_POST)>0){			
						
			//$photo = $_POST['photo'];
			$id = $_POST['number'];
			
			$query = $this->db->query("update tbl_onlinedojo_videos set custom_video_thumbnail='' where id=".$id."");
			
			if($query)
			{	
				/*$dir=pathinfo(BASEPATH);
				
				$img=$dir['dirname'].'/'.$_POST['image_path'];				
				unlink($img);	*/				
				echo 1;
			}
			else
			{
				echo 0;
			}
		}else{
				echo 0;
		}
	
	}
	

	public function selectFeaturedAlbum(){
		$id = $_POST['album_id'];
		$marketing_tutorial_cat = $_POST['marketing_tutorial_cat'];
		
		$this->db->select(array('id','published','is_featured'));
		$this->db->where('marketing_tutorial_cat',$marketing_tutorial_cat);
		$data['marketing_tutorials'] = $this->query_model->getbyTable('tbl_marketing_tutorial_galleryname');
		
		foreach($data['marketing_tutorials'] as $tutorial_album){
			
			if($tutorial_album->id == $id){
				$this->db->where("id", $tutorial_album->id);
				$this->db->update("tbl_marketing_tutorial_galleryname", array("is_featured" => 1));
			}else{
				$this->db->where("id", $tutorial_album->id);
				$this->db->update("tbl_marketing_tutorial_galleryname", array("is_featured" => 0));
			}	
		} 
		 die;
		
	}
	
	
}