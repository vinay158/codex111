<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class marketing_tutorial_album_model extends CI_Model{
	
	var $table = 'tbl_marketing_tutorial_galleryname';
	
	function addAlbum(){
		
	//echo '<pre>POST'; print_r($_POST); die;
	$album = $_POST['title'];
	$category = $_POST['category'];
	$marketing_tutorial_cat = isset($_POST['marketing_tutorial_cat']) ? $_POST['marketing_tutorial_cat'] : 0;
	$type = isset($_POST['type']) ? $_POST['type'] : 'album';
	$course_id = isset($_POST['course_id']) ? $_POST['course_id'] : 0;
	$parent_id = !empty($course_id) ? $course_id : 0;
	
	$content = isset($_POST['text']) ? $_POST['text'] : '';	
	//$desc = htmlentities($content);
	//$desc = substr($desc, 0, 140);
	$desc = $content;
		
	$published = $_POST['published'];
	
	$pos = $this->getNewRecordPositionNumber('tbl_marketing_tutorial_galleryname',$marketing_tutorial_cat);
	
	$custom_video_thumbnail = '';
	if(isset($_FILES['custom_video_thumbnail']['name']) && !empty($_FILES['custom_video_thumbnail']['name'])){
		$_FILES['custom_video_thumbnail']['name'] = time().$_FILES['custom_video_thumbnail']['name'];
		$this->load->library('image_lib');

		$config['upload_path'] = 'upload/class_schedule/';
		$config['allowed_types'] = 'gif|jpg|png';

		$this->load->library('upload', $config);

		if ( $this->upload->do_upload('custom_video_thumbnail')){
			$image_data = $this->upload->data();
			$custom_video_thumbnail = $image_data['file_name'];
		}

		$resize_config['source_image'] = 'upload/class_schedule/'.$custom_video_thumbnail;
		$get_size = getimagesize($resize_config['source_image']);

		$image_info = array(
			'width' => $get_size[0],
			'height' => $get_size[1]
		);

		$resize_config['create_thumb'] = FALSE;

		$resize_config['new_image'] = 'upload/class_schedule/thumb/'.$custom_video_thumbnail;
		
		//echo '<pre>'; print_r($image_info); echo '</pre>';
	

		if($image_info['width']  >= 500){				
			$new_width = 500;
			$new_height = round((500/$image_info['width'])*$image_info['height']);				
			
			$resize_config['width'] = $new_width;
			$resize_config['height'] = $new_height;
			$this->image_lib->initialize($resize_config);
			$this->image_lib->resize();	
		}
		
		// Tiny Image Campress and resize
		$this->query_model->tinyImageCampressAndResize('upload/class_schedule/'.$custom_video_thumbnail);
		
		$this->query_model->tinyImageCampressAndResize('upload/class_schedule/thumb/'.$custom_video_thumbnail);
								
	}
	
	
	$data = array("album" => $album, "category" => $category, "desc" => $desc, "published" => $published,"marketing_tutorial_cat"=>$marketing_tutorial_cat,'cover_img'=>$custom_video_thumbnail,"pos"=>$pos,"type"=>$type,'parent_id'=>$parent_id);
	
	if($this->query_model->insertData($this->table, $data)):
		if(!empty($parent_id)){
			redirect("admin/marketing_tutorial_albums/edit_course/".$parent_id."/".$marketing_tutorial_cat);
		}else{
			redirect("admin/marketing-tutorials");
		}
		
	endif;
	
	}
	
	function editAlbum(){
	//echo '<pre>'; print_r($_POST); die;
	$album = $_POST['title'];
	$category = $_POST['category'];
	
	$content = $_POST['text'];	
	$desc = htmlentities($content);
	$desc = substr($desc, 0, 140);
	//echo '<pre>'; print_r($_POST); die;
	$marketing_tutorial_cat = isset($_POST['marketing_tutorial_cat']) ? $_POST['marketing_tutorial_cat'] : 0;
	
	$published = $_POST['published'];
	$data = array("album" => $album, "category" => $category, "desc" => $desc, "published" => $published,"marketing_tutorial_cat"=>$marketing_tutorial_cat);
	if($this->query_model->update($this->table, $this->uri->segment(4), $data)):
		redirect("admin/marketing_tutorial_albums/edit/".$this->uri->segment(4).'/'.$this->uri->segment(5));
	endif;
	
	}	
	
	function ajaxEditAlbum($searcharray){
		
		$_POST = $searcharray;
		
		$album = $_POST['title'];
		$category = $_POST['category'];
		
		$type = isset($_POST['type']) ? $_POST['type'] : 'lesson';
		$course_id = isset($_POST['course_id']) ? $_POST['course_id'] : 0;
		$parent_id = !empty($course_id) ? $course_id : 0;
		
		$content =  isset($_POST['text']) ? $_POST['text'] : '';	
		//$desc = htmlentities($content);
		//$desc = substr($desc, 0, 140);
		$desc = $content;
		//echo '<pre>'; print_r($_POST); die;
		
		$published = $_POST['published'];
		$album_id = (isset($_POST['id_of_album']) && !empty($_POST['id_of_album'])) ? $_POST['id_of_album'] : '';
		$marketing_tutorial_cat = isset($_POST['marketing_tutorial_cat']) ? $_POST['marketing_tutorial_cat'] : 0;
		$custom_cover_img = isset($_POST['custom_cover_img']) ? trim($_POST['custom_cover_img']) : '';
		
		$data = array("album" => $album, "category" => $category, "desc" => $desc, "published" => $published,"marketing_tutorial_cat"=>$marketing_tutorial_cat,'cover_img'=>$custom_cover_img,"type"=>$type,'parent_id'=>$parent_id);
		
		if($this->query_model->update($this->table, $album_id, $data)):
			//redirect("admin/onlinedojo_video_albums/edit/".$album_id.'/'.$category);
		endif;
	}
	
	function uploadIt(){
	$desc = $_POST['description'];
	$album =  $_POST['upload_album'];
	$image = $_FILES['userfile']['name'];	
			
		if(!empty($image)){
				$this->load->model('upload_model');
				$path = "upload/";
				if($a = $this->upload_model->upload_image($path)){			
				$data = array(
					'album' => $album,
					'link' => $a,
					'desc' => $desc,
					'type' => 1
				);
				if($this->query_model->insertData("tbl_marketing_tutorial_media",$data)):
					//redirect("admin/onlinedojo_video_albums/edit/".$album);
					return true;
					
				endif;
				}
				else echo "UNABLE TO UPLOAD";
		}
		
	}
	
	function saveEmbed(){
		
		//echo '<pre>POSTsdsd==>'; print_r($_POST); die;
		
		$desc = $_POST['description'];
		$album =  $_POST['upload_album'];
		$video_id= $_POST['video_id'];
		$video_type= $_POST['video_type'];
		$embed =  htmlentities($_POST['embed']);
		$pos = $this->getMediaNewRecordPositionNumber('tbl_marketing_tutorial_media',$album);
		
		$cover_image_blank_update = array('is_cover_image' => 0);
		$this->query_model->updateData('tbl_marketing_tutorial_media','album',$album,$cover_image_blank_update);
		
		if($video_type == "youtube"){
			$cover_page_url = 'http://img.youtube.com/vi/'.$video_id.'/0.jpg';
			$cover_img = array('cover'=> $cover_page_url);
		}elseif($video_type == "vimeo"){
			$cover_page_url=$this->query_model->getViemoVideoImage($video_id);
			$cover_img = array('cover'=> $cover_page_url);
		}
		
		$this->query_model->updateData('tbl_marketing_tutorial_galleryname','id',$album,$cover_img);
		
		if($video_type == "youtube"){
			//$desc = explode('</title>', explode('<title>', file_get_contents("https://www.youtube.com/watch?v=$video_id"))[1])[0];
			//$desc = !empty($desc) ? str_replace(' - YouTube','',$desc) : '';
			$desc = $this->query_model->getYoutubeVideoTitle($video_id);
		}elseif($video_type == "vimeo"){
			$desc = $this->query_model->getViemoVideoTitle($video_id);
		}
		
		$data = array(
		'album' => $album,
		'link' => $embed,
		'desc' => $desc,
		'video_id'=>$video_id,
		'video_type'=>$video_type,	
		'pos'=>$pos,	
		'type' => 2,
		'is_cover_image' => 1
		);
		
		if($this->query_model->insertData("tbl_marketing_tutorial_media",$data)):
			//redirect("admin/onlinedojo_video_albums/edit/".$album);
			return true;
		endif;
		}
		
		
	function insertGalleryImage($img_data=array()){		
		$album=$a=$b=$type='';		
		$a=$img_data['img_path'];
		$b=$img_data['img_path_thumbnail'];
		$c=$img_data['img_path_thumbnail_2'];
		$album=$img_data['album'];
		$type=$img_data['type'];
		
		if(!empty($a)){							
				$data = array(
					'album' => $album,
					'link' => $a,
					'link_thumbnail' => $b,
					'link_thumbnail_2' => $c,									
					'type' => $type
				);
				
				if($this->query_model->insertData("tbl_marketing_tutorial_media",$data)):					
					return true;					
				endif;
				}
				else echo 0;
		}
		
	
public function getNewRecordPositionNumber($table_name,$marketing_tutorial_cat_id){
	
	$pos = 0;
	$this->db->limit(1);
	$this->db->select(array('id','album','pos'));
	$this->db->order_by('pos','asc');
	$record_exit = $this->query_model->getBySpecific($table_name,'marketing_tutorial_cat',$marketing_tutorial_cat_id);
	
	if(!empty($record_exit)){
		$pos = $record_exit[0]->pos - 1;
	}else{
		$pos = 1000;
	}
	
	return $pos;
}

public function getMediaNewRecordPositionNumber($table_name,$album){
	
	$pos = 0;
	$this->db->limit(1);
	$this->db->select(array('id','album','pos'));
	$this->db->order_by('pos','asc');
	$record_exit = $this->query_model->getBySpecific($table_name,'album',$album);
	//echo '<pre>record_exit'; print_r($record_exit); die;
	if(!empty($record_exit)){
		$pos = $record_exit[0]->pos - 1;
	}else{
		$pos = 1000;
	}
	
	return $pos;
}
		
	}