<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Photo_gallery extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		//$this->load->model("setting_model");
		
	}
	
	public function index(){
		
	$data['user_level']=$this->session->userdata['user_level'];
	$is_logged_in = $this->session->userdata('is_logged_in');

	if(!empty($is_logged_in) && $is_logged_in == true){
		$data['title'] = "Gallery";
		$data['detail'] =  $this->query_model->getbySpecific('tbl_photo_gallery', 'id', 1);
		$data['selected_images'] = array();
		if(!empty($data['detail'])){
			$data['detail'] = $data['detail'][0];
			
			$this->db->order_by('id','desc');
			$data['selected_images'] = $this->query_model->getbySpecific('tbl_photo_gallery_images', 'photo_gallery_id', $data['detail']->id);
			
		} else{
			$data['detail'] = array();
		}
		
		
		
		if(isset($_POST['update'])) :
			//echo '<pre>'; print_r($_POST); die;
			if(!empty($data['detail'])){
				$updateData['title']  = isset($_POST['title']) ? $_POST['title'] : '';
				$updateData['is_display_gallery']  = (isset($_POST['is_display_gallery']) && !empty($_POST['is_display_gallery'])) ? $_POST['is_display_gallery'] : 0;
				$updateData['gallery_layout_type']  = (isset($_POST['gallery_layout_type']) && !empty($_POST['gallery_layout_type'])) ? $_POST['gallery_layout_type'] : 'thumbnails';
				$this->query_model->update('tbl_photo_gallery', 1, $updateData);
			} else{
				$insertData['title']  = isset($_POST['title']) ? $_POST['title'] : '';
				$insertData['is_display_gallery']  = (isset($_POST['is_display_gallery']) && !empty($_POST['is_display_gallery'])) ? $_POST['is_display_gallery'] : 0;
				$insertData['gallery_layout_type']  = (isset($_POST['gallery_layout_type']) && !empty($_POST['gallery_layout_type'])) ? $_POST['gallery_layout_type'] : 'thumbnails';
				$this->query_model->insertData('tbl_photo_gallery',$insertData);
			}
			
			$photo_gallery_detail = $this->query_model->getbySpecific('tbl_photo_gallery', 'id', 1);
			
			if(!empty($photo_gallery_detail)){
				
				if(isset($_POST['photo_gallery']) && !empty($_POST['photo_gallery'])){
					foreach($_POST['photo_gallery'] as $image){
						if(!empty($image)){
							$this->db->where('photo_gallery_id',$photo_gallery_detail[0]->id);
							$record_exit = $this->query_model->getbySpecific('tbl_photo_gallery_images', 'image', $image);
							
							if(empty($record_exit)){
								$insertData = array();
								$insertData['photo_gallery_id']  = $photo_gallery_detail[0]->id;
								$insertData['image']  = $image;
								$this->query_model->insertData('tbl_photo_gallery_images',$insertData);
							}
						}
						
					}
				}
			}
			
			
			redirect('admin/photo-gallery');
		endif;
			$this->load->view("admin/photo_gallery", $data);
		}else{
			redirect('admin/login');
		}
	}
	
	
	
	public function ajax_request(){
		
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		
		$response = array();
		$response['res'] = 0;
		if(!empty($action)){
			if($action == "delete_image"){
				
				$file_name = (isset($_POST['file_name']) && !empty($_POST['file_name'])) ? $_POST['file_name'] : '';
				$photo_gallery_id = (isset($_POST['photo_gallery_id']) && !empty($_POST['photo_gallery_id'])) ? $_POST['photo_gallery_id'] : '';
				
				if($photo_gallery_id > 0 && !empty($file_name)){
					
					$this->db->where('photo_gallery_id',$photo_gallery_id);
					$record_exit = $this->query_model->getbySpecific('tbl_photo_gallery_images', 'image', $file_name);
					
					if(!empty($record_exit)){
						
						$dir=pathinfo(BASEPATH);
						$main_img=$dir['dirname'].'/upload/photo_galleries/'.$file_name;
						if(file_exists($main_img)){
							unlink($main_img);
						}
						
						
						$thumb_img=$dir['dirname'].'/upload/photo_galleries/thumb/'.$file_name;	
						if(file_exists($thumb_img)){
							unlink($thumb_img);
						}
						
						$this->db->where("id", $record_exit[0]->id);
						$this->db->delete('tbl_photo_gallery_images');
					}
					
				}
				$response['res'] = 1;
			}elseif($action == "upload_image"){
				
				$image_full_path = '';
				if(isset($_FILES['file']['name']) && !empty($_FILES['file']['name'])){
					
					  $file_name = $_FILES['file']['name'];
					  $file_size =$_FILES['file']['size'];
					  $file_tmp =$_FILES['file']['tmp_name'];
					  $file_type=$_FILES['file']['type'];
					  
					  $file_name = str_replace(' ', '-', $file_name);
					  $file_name = preg_replace('/[^A-Za-z0-9\-.]/', '', $file_name);
					  
					 
					  
					  if($file_size > 10485760){
						 $errors='File size must be excately 10 MB';
					  }
					
					  if(empty($errors)==true){
						  
						$dir_path = '';
						
						$folder_path = 'upload/photo_galleries/';
						$upload_dir = $dir_path.$folder_path;
						
						$moved  = move_uploaded_file($file_tmp,$upload_dir.$file_name);
						
						if( $moved ) {
							 // echo "Successfully uploaded";   
							$image_full_path = $file_name;
							
							$imageType = str_replace('image/','',$file_type);
							if($imageType == 'png'){
								$this->query_model->resize_and_crop_png_staff($folder_path.$file_name, $folder_path.'/thumb/'.$file_name, 400, 400);
							}elseif($imageType == 'gif'){
								$this->query_model->resize_and_crop_gif_staff($folder_path.$file_name, $folder_path.'/thumb/'.$file_name, 400, 400);
							} else {
								$this->query_model->resize_and_crop_staff($folder_path.$file_name, $folder_path.'/thumb/'.$file_name, 400, 400);
							}
							
							$response['type'] = 'upload_img';
							$response['result'] = $image_full_path;
							$response['res'] = 1;
							
						} else {
							//$upload_max_size = ini_get('upload_max_filesize');
						  //echo $upload_max_size."=>Not uploaded because of error #".$_FILES["file"]["error"].'==>';
						}
					}else{
						$response['type'] = 'upload_img';
						$response['result'] = $errors;
						$response['res'] = 2;
					}
				  
				}
				
			}
		}
		
		echo json_encode($response); die;
	}
	
	
}