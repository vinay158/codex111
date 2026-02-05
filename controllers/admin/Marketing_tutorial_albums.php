<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Marketing_tutorial_albums extends CI_Controller {	
	function __construct(){
		parent::__construct();
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }		
		$this->load->model('marketing_tutorial_album_model');
		$this->load->library('UploadHandler');
	}

	public function index()
	{
		
		redirect('admin/marketing-tutorials');
	}
	
	
	public function sortthis(){
	
	$menu = $_POST['menu'];
	for ($i = 0; $i < count($menu); $i++) {

	$this->db->query("UPDATE `tbl_marketing_tutorial_galleryname` SET `pos`=" . $i . " WHERE `id`='" . $menu[$i] . "'") or die(mysqli_error($this->db->conn_id));
	}
	}
	
	public function sortgallery(){
		//echo "here";exit;
		//print_r($_POST);exit;
		$menu = $_POST['menu'];
		for ($i = 0; $i < count($menu); $i++) {
		$this->db->query("UPDATE `tbl_marketing_tutorial_media` SET `pos`=" . $i . " WHERE `id`='" . $menu[$i] . "'") or die(mysqli_error($this->db->conn_id));
		}
	}
	
	public function add(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$data['title'] = "Video Album";
			$data['cat'] = $this->query_model->getGalleryCategory("gallery");
			
			$this->db->select(array('cat_id','cat_name','cat_type'));
			$data['marketing_tutorial_cat'] = $this->query_model->getBySpecific('tblcategory','cat_type','marketing_tutorials');
			$data['course_id'] = (isset($_GET['course_id']) && !empty($_GET['course_id'])) ? $_GET['course_id'] : '';
			$data['course_detail'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "id", $data['course_id']);
			//echo '<pre>'; print_r($data['course_detail']); die;
			if(isset($_POST['update'])):
						$_POST['type'] = 'lesson';
						$this->marketing_tutorial_album_model->addAlbum();
			endif;
			$this->load->view("admin/marketing_tutorial_album_add", $data);	
		}else{
			redirect('admin/login');
		}
	}
	
	public function add_course(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$data['title'] = "Course";
			$data['cat'] = $this->query_model->getGalleryCategory("gallery");
			
			$this->db->select(array('cat_id','cat_name','cat_type'));
			$data['marketing_tutorial_cat'] = $this->query_model->getBySpecific('tblcategory','cat_type','marketing_tutorials');
			
			if(isset($_POST['update'])):
					$_POST['type'] = 'course';
						$this->marketing_tutorial_album_model->addAlbum();
			endif;
			$this->load->view("admin/marketing_tutorial_album_add", $data);	
		}else{
			redirect('admin/login');
		}
	}
	
	public function edit_course(){
		
	$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{ 
			$data['title_cat1'] = "Video Albums";
			
			$data['album_link_type'] = "marketing_tutorial_albums";
			
			$this->db->select(array('id','published','album','category','cover','pos','marketing_tutorial_cat','cover_img','is_featured','type'));
			$data['course_detail'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "id", $this->uri->segment(4));
			if(empty($data['course_detail'])){
				redirect("admin/marketing-tutorials");
			}
			
			$this->db->order_by('pos','asc');
			$this->db->select(array('id','published','album','category','cover','pos','marketing_tutorial_cat','cover_img','is_featured','type'));
			$data['albums'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "parent_id", $this->uri->segment(4));
			
			$this->db->order_by('pos asc, cat_id desc');
			$this->db->select(array('cat_id','cat_name'));
			$data['cat'] = $this->query_model->getBySpecific('tblcategory','cat_type',"gallery");
			$data['details'] = $this->query_model->getbyID("tbl_marketing_tutorial_galleryname", $this->uri->segment(4));
			
			$this->load->view('admin/marketing_tutorials_edit_course', $data);	
		}else{
			redirect("admin/login");
		}
	}
	
	public function edit(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{							
			if( $this->uri->segment(4) != NULL ){				
				if($this->uri->segment(5)!=NULL){
					 $data_set=$this->db->query("Select cat_name from `tblcategory` where cat_id='".$this->uri->segment(5)."'")->result();									 
					 $data=array();
					 $data['category']='';					 
					 if(is_array($data_set)){
					 	$data['category']=$data_set[0]->cat_name;
					 }
				}else{
					redirect("admin/marketing_tutorial_albums");
				}	 	
				
			$data['title'] = "Gallery";
			$data['link_type'] = "marketing_tutorial_albums";
			$this->db->where("category", $this->uri->segment(5));
			$this->db->select(array('id','album'));
			$data['albums'] = $this->query_model->getbyTable("tbl_marketing_tutorial_galleryname");
			
			$course_id = (isset($_GET['course_id']) && !empty($_GET['course_id'])) ? $_GET['course_id'] : 0;
			$this->db->where("category", $this->uri->segment(5));
			$this->db->select(array('id','album'));
			$this->db->where('type !=','course');
			if(!empty($course_id)){
				$this->db->where('parent_id',$course_id);
			}
			$data['video_albums'] = $this->query_model->getbyTable("tbl_marketing_tutorial_galleryname");
			
			$this->db->order_by('pos asc, id desc');
			$data['media'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $this->uri->segment(4));
			$data['type']='';
			if(is_array($data['media']) && count($data['media'])>0) {
				$data['type']=$data['media'][0]->type;
			}
					
			$this->db->order_by('pos asc, cat_id desc');
			$this->db->select(array('cat_id','cat_name'));
			$data['cat'] = $this->query_model->getBySpecific('tblcategory','cat_type',"gallery");
			
			$data['details'] = $this->query_model->getbyID("tbl_marketing_tutorial_galleryname", $this->uri->segment(4));
			$data['album_id']=$this->uri->segment(4);		

			$data['course_id'] = (isset($_GET['course_id']) && !empty($_GET['course_id'])) ? $_GET['course_id'] : '';
			$data['course_detail'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "id", $data['course_id']);
			
			//echo '<pre>data'; print_r($data); die;
			if(isset($_POST['update'])):			
						//$this->marketing_tutorial_album_model->editAlbum();
			endif;	
				
				$this->load->view("admin/marketing_tutorial_album_edit",$data);			
			
			}else{
				redirect($this->index());
			}
		}else{
			redirect("admin/login");
		}
	}
	
	
	public function ajax_update_album_info(){
		
		parse_str($_POST['formData'], $searcharray);
	
		$result = array();
		$result['res'] = 0;
		if(isset($searcharray['action']) && $searcharray['action'] == "update_album_info"){
			
			$searcharray['text'] = isset($_POST['full_desc']) ? $_POST['full_desc'] : '';
			$searcharray['published'] = (isset($_POST['published']) && !empty($_POST['published'])) ? $_POST['published'] : 0;
			
			$this->marketing_tutorial_album_model->ajaxEditAlbum($searcharray);
			
			$result['res'] = 1;
		}
		
		echo json_encode($result); 	
	}
	
	
	
	/*public function view()
	{
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
			
				$data['title'] = "Video Albums";
				$this->db->order_by("pos", "ASC");
				$data['cat'] = $this->query_model->getGalleryCategory("gallery");
				$data['link_type'] = "onlinedojo_video_albums";
				$this->db->order_by("pos", "ASC");
				$data['blogs'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "category", $this->uri->segment(4));

				// Get Gallery/Video Page title from tbl_studentpagetitle
				$this->db->where('id', 8);
				$data['page_title'] = $this->query_model->getbyTable('tbl_studentpagetitle');			
				
				if($this->uri->segment(4) == 26){
					$this->load->view('admin/onlinedojo_video_album_index', $data);	
				} else {
					redirect('admin/dashboard');
				}
		}
		else
		{
			redirect('admin/login');
		}
	}*/
	
	public function deleteCategory(){
	$id = $_POST['delete-id'];
	$this->db->where("cat_id", $id);
	if($this->db->delete("tblcategory"))
	{
	redirect($this->index());
	}
	else
	{
	echo "<script language='javascript'>alert('Unable to delete category');</script>";
	redirect($this->index());
	}
	}
	
	public function publish(){ 
	$id = $_POST['pub_id'];
	$pub = $_POST['publish_type'];
	//$id = 1;
	//$pub = 1;
	$this->db->where("id", $id);
	if($this->db->update("tbl_marketing_tutorial_galleryname", array("published" => $pub)))
	{	
		echo 1;
		
	}
	} 
	
	public function publish_video(){ 
	$id = $_POST['pub_id'];
	$pub = $_POST['publish_type'];
	//$id = 1;
	//$pub = 1;
	$this->db->where("id", $id);
	if($this->db->update("tbl_marketing_tutorial_media", array("published" => $pub)))
	{	
		echo 1;
		
	}
	}
	
	public function operateMedia(){
		//echo '<pre>POST'; print_r($_POST); die;
	$edit_id = $_POST['edit_id'];
	$media_desc = $_POST['media_desc'];
	$media_url = '';
	if(isset($_POST['media_url']) && !empty($_POST['media_url'])){		
		$upload_handler = new UploadHandler();			
		$cover_link=$upload_handler->getVimeoImage();
		if($cover_link){
			$_POST['cover_link']=$cover_link;
		}
		
		$media_url =$_POST['media_url'];
	}	
	
	$course_id = (isset($_POST['course_id']) && !empty($_POST['course_id'])) ? $_POST['course_id'] : 0;

	
	
	
	$album = $_POST['edit-album'];
 	$album_cover = $_POST['album-cover-val'];
 	
 	$video_id= $_POST['video_id'];
	$video_type= $_POST['video_type'];	
 	
	$cover_link = $_POST['cover_link'];
	
	$redirection = $_POST['redirection'];	
	$success = 0;
	
	$this->db->select('video_id');
	$exit_record = $this->query_model->getBySpecific('tbl_marketing_tutorial_media','id',$edit_id);
	
	if(!empty($exit_record) && $exit_record[0]->video_id != $video_id){
		if($video_type == "youtube"){
			//$media_desc = explode('</title>', explode('<title>', file_get_contents("https://www.youtube.com/watch?v=$video_id"))[1])[0];
			//$media_desc = !empty($media_desc) ? str_replace(' - YouTube','',$media_desc) : '';
			$media_desc = $this->query_model->getYoutubeVideoTitle($video_id);
		}elseif($video_type == "vimeo"){
			$media_desc = $this->query_model->getViemoVideoTitle($video_id);
		}
	}
	
	$this->db->where('is_cover_image', 1);
	$exit_album_cover_page = $this->query_model->getbySpecific('tbl_marketing_tutorial_media','album',$album);
	
	//echo $cover_link; die;
	
	
		if($video_type == "youtube"){
			$cover_link = 'http://img.youtube.com/vi/'.$video_id.'/0.jpg';
			//$cover_img = array('cover'=> $cover_page_url);
		}elseif($video_type == "vimeo"){
			$cover_link=$this->query_model->getViemoVideoImage($video_id);
			//$cover_img = array('cover'=> $cover_page_url);
		}
	
	
		$video_img_type =  (isset($_POST['video_img_type']) && !empty($_POST['video_img_type'])) ? $_POST['video_img_type'] : 'automatically';
		
		$custom_video_thumbnail = isset($_POST['old_custom_thumbnail_img']) ? $_POST['old_custom_thumbnail_img'] : '';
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
		

			if($image_info['width']  >= 250){				
				$new_width = 250;
				$new_height = round((250/$image_info['width'])*$image_info['height']);				
				
				$resize_config['width'] = $new_width;
				$resize_config['height'] = $new_height;
				$this->image_lib->initialize($resize_config);
				$this->image_lib->resize();	
			}
			
			// Tiny Image Campress and resize
			$this->query_model->tinyImageCampressAndResize('upload/class_schedule/'.$custom_video_thumbnail);
			
			$this->query_model->tinyImageCampressAndResize('upload/class_schedule/thumb/'.$custom_video_thumbnail);
									
		}
		
	
	if($media_url){
		$args = array( "desc" => $media_desc,'link'=>htmlentities($media_url) ,'video_id'=>$video_id , 'video_type'=>$video_type,
		'video_img_type'=>$video_img_type,'custom_video_thumbnail'=>$custom_video_thumbnail);		
	}else{
		$args = array( "desc" => $media_desc,'video_img_type'=>$video_img_type,'custom_video_thumbnail'=>$custom_video_thumbnail);
	}		
	if( $album_cover == 1 ):
	$args2 = array( "cover" => $cover_link );
		if($this->query_model->update("tbl_marketing_tutorial_galleryname", $album, $args2)):
			if(empty($_POST['video_id'])){
				$this->db->query('update tbl_marketing_tutorial_media set is_cover_image="" where album ="'.$album.'"  && type="1"')or die(mysqli_error($this->db->conn_id));
			}else{
				$this->db->query('update tbl_marketing_tutorial_media set is_cover_image="" where album ="'.$album.'" && type="2"')or die(mysqli_error($this->db->conn_id));
			}	
			$args=array_merge ($args,array('is_cover_image'=>1));			
			$success++;
		endif;
	endif;
	if( $album_cover == 0 ):
			if(empty($exit_album_cover_page)){
				$args2 = array( "cover" => $cover_link);
			}else{
				$args2 = array( "pos" => 0);
			}
			
		if($this->query_model->update("tbl_marketing_tutorial_galleryname", $album, $args2)):
		
		if(empty($_POST['video_id'])){
			
				$this->db->query('update tbl_marketing_tutorial_media set is_cover_image="" where album ="'.$album.'"  && type="1"')or die(mysqli_error($this->db->conn_id));
		}else{
			  if(empty($exit_album_cover_page)){
			  
				$this->db->query('update tbl_marketing_tutorial_media set is_cover_image="1" where id ="'.$edit_id.'" && type="2"')or die(mysqli_error($this->db->conn_id));
			 } 
		}
			$success++;
		endif;
	endif;
	
	if($this->query_model->update("tbl_marketing_tutorial_media", $edit_id, $args)):
	$success++;
	endif;
	
	if($success>0):
		if(!empty($course_id)){
			redirect($redirection.'?course_id='.$course_id);
		}else{
			redirect($redirection);
		}
	
	endif;
	
	}
	
	public function operateCategory(){
	$title = $_POST['name'];
	$meta_desc = $_POST['meta_desc'];
	$operation = $_POST['operation'];
	$id = $_POST['edit_id'];
	$shared = $_POST['shared'];
	$save = $_POST['submit'];
	//echo $title." ".$operation." ".$id." "." ".$shared." ".$save;
	if(isset($save))
	{
		if( $operation == 'add' )
		{
			$args = array("cat_name" => $title, "meta_desc" => $meta_desc,  "cat_type" => "gallery", "permission" => $shared);
			if($this->query_model->addCategory($args)){
			redirect($this->index());
			}
			else
			{	
				echo "<script language='javascript'>alert('Unable to add category');</script>";
				redirect($this->index());
			}
		}
		elseif( $operation == 'edit' )
		{
			$args = array("cat_name" => $title, "meta_desc" => $meta_desc,  "cat_type" => "gallery", "permission" => $shared);
			$this->db->where("cat_id",$id);
			if($this->query_model->editCategory($args)){
			redirect($this->index());
			}
			else
			{	
				echo "<script language='javascript'>alert('Unable to add category');</script>";
				redirect($this->index());
			}
		}
	}	
	}	
	
	public function deletemedia(){
		$id = $_POST['delete-item-id'];
		$redirect = $_POST['redirect'];	
		$this->db->where("id", $id);
		$link = $this->db->get("tbl_marketing_tutorial_media");
		$row = $link->row_array();		  
		$temp = $row['link'];
		$temp_thumb = $row['link_thumbnail'];
		$this->db->where("id", $id);	
		if( $this->db->delete("tbl_marketing_tutorial_media"))
		{
			if($row['type']!=2){
				$umask=umask(0);
				if(file_exists(dirname($_SERVER['SCRIPT_FILENAME']).'/'.rawurldecode($temp))){				
					unlink(dirname($_SERVER['SCRIPT_FILENAME']).'/'.rawurldecode($temp));
				}
				if(file_exists(dirname($_SERVER['SCRIPT_FILENAME']).'/'.rawurldecode($temp_thumb))){	
					unlink(dirname($_SERVER['SCRIPT_FILENAME']).'/'.rawurldecode($temp_thumb));
				}									
				umask($umask);
			}
		
			redirect("admin/marketing_tutorial_albums/edit/".$redirect);
		}
		else
		{
			echo "<script language='javascript'>alert('Unable to delete media');</script>";
			redirect("admin/marketing_tutorial_albums/edit/".$redirect);
		}
	}

	public function deleteitem(){
	$id = $_POST['delete-item-id'];
	$cat = $_POST['category_loc'];
	
	$this->db->where("id", $id);
	if($this->db->delete("tbl_marketing_tutorial_galleryname"))
	{	if($cat){		
			redirect("admin/marketing_tutorial_albums/view/".$cat);
		}else{
			redirect("admin/marketing_tutorial_albums");
		}		
			
	}
	else
	{
		echo "<script language='javascript'>alert('Unable to delete album');</script>";
	
		if($cat){		
			redirect("admin/marketing_tutorial_albums/view/".$cat);
		}else{
			redirect("admin/marketing_tutorial_albums");
		}
	}
	}
	
	function uploadMedia(){				
								
	if(isset($_POST['submit'])):
		$course_id = (isset($_POST['course_id']) && !empty($_POST['course_id'])) ? $_POST['course_id'] : 0;
		if($_POST['upload-type'] == 1)
			$this->marketing_tutorial_album_model->uploadIt();
		else
			$this->marketing_tutorial_album_model->saveEmbed();
	endif;
	//redirect("admin/onlinedojo_video_albums/view/".$cat);
	if(!empty($course_id)){
		redirect($_POST['referer'].'?course_id='.$course_id);
	}else{
		redirect($_POST['referer']);
	}
	
		
	}
	
	function makecover(){
	$id = $_POST['album'];
	$link = $_POST['cover_link'];
	$this->db->where("id", $id);
	if($this->db->update("tbl_marketing_tutorial_galleryname", array("cover" => $link)))
	{	
		echo 1;
		
	}
	}	
	
	
	 function GetImageFromUrl($link)

    {
	
	$link  = 'http://img.youtube.com/vi/D0E914X75K4/';

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_POST, 0);

    curl_setopt($ch,CURLOPT_URL,$link);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    $result=curl_exec($ch);

    curl_close($ch);

    return $result; die;

    }

    
	
	
	public function sortcategory(){
		//print_r($_POST);EXIT;
		$menu = $_POST['menu'];
		for ($i = 0; $i < count($menu); $i++) {	
			$this->db->query("UPDATE `tblcategory` SET `pos`=" . $i . " WHERE `cat_id`='" . $menu[$i]. "'") or die(mysqli_error($this->db->conn_id));
		}
	}
	
	function getCategory(){
		
		$cat_id = $_POST['cat_id'];
		
		$query = $this->db->get_where('tblcategory', array('cat_id' => $cat_id));
		$categories = $query->result();
		
		//echo '<pre>'; print_r($programs[0]); echo '</pre>';
		
		$data['cat_name'] = $categories[0]->cat_name;
		$data['meta_desc'] = $categories[0]->meta_desc;
		
		echo json_encode($data);
		
	}
	
	
	public function moveOnlineDojoVideos(){
		//echo '<pre>POST'; print_r($_POST); die;
		//if(isset($_POST['submit']) && !empty($_POST['submit'])){
			if(isset($_POST['move_video_type'])){
				
				$video_id = (isset($_POST['video_id']) && !empty($_POST['video_id'])) ? $_POST['video_id'] : '';
				$album_id = (isset($_POST['album_id']) && !empty($_POST['album_id'])) ? $_POST['album_id'] : '';
					
				if(!empty($video_id) && !empty($album_id) ){
					
					
					if($_POST['move_video_type'] == "video_to_album"){
					
						$videoDetail = $this->query_model->getBySpecific('tbl_onlinedojo_videos','id',$video_id);
						
						if(!empty($videoDetail)){
							
							
							
							$videoDetail = $videoDetail[0];
							$online_video_id = $videoDetail->video_id;
							//$online_video_type = $videoDetail->video_type;
						
							$link = '';
							if($videoDetail->video_type == "youtube_video"){
								$link = $videoDetail->youtube_video;
								$online_video_type = 'youtube';
								$video_img = "http://i.ytimg.com/vi/".$online_video_id."/0.jpg";
							}else if($videoDetail->video_type == "vimeo_video"){
								$link = $videoDetail->vimeo_video;
								$online_video_type = 'vimeo';
								$img_src=$this->query_model->getViemoVideoImage($online_video_id);
														
								$video_img = $this->query_model->changeVideoImgPathHttp($img_src);
								
								if (strpos($video_img, 'video_album_cover') !== false) {
									
								}else{
									$img_src_data = explode('_',$video_img);
										
									$img_1 = isset($img_src_data[0]) ? $img_src_data[0] : '';
									$extension = pathinfo($video_img, PATHINFO_EXTENSION);
									
									$video_img = $img_1.'_360x220.'.$extension;
								}
							}else if($videoDetail->video_type == "embed_video"){
								if(!empty($videoDetail->embed_video_text)){
									
									$video_img = base_url().'upload/slider_video/thumb/'.$videoDetail->video_img;
									
									preg_match('/src="([^"]+)"/', $videoDetail->embed_video_text, $match);
									$url = $match[1];
									$link = $url;
									
									if (strpos($link, 'youtube') > 0) {
										$online_video_type = 'youtube';
										
										preg_match("/^(?:http(?:s)?:\/\/)?(?:www\.)?(?:m\.)?(?:youtu\.be\/|youtube\.com\/(?:(?:watch)?\?(?:.*&)?v(?:i)?=|(?:embed|v|vi|user)\/))([^\?&\"'>]+)/", $link, $matches);
		 
										  $online_video_id = isset($matches[1]) ? trim($matches[1]) : '';
										  
										 
										  
									} elseif (strpos($link, 'vimeo') > 0) {
										$online_video_type = 'vimeo';
										 preg_match("/(http?:\/\/)?(www\.)?(player\.)?vimeo\.com\/([a-z]*\/)*([0-9]{6,11})[?]?.*/", $link, $matches);
		 
										$online_video_id = isset($matches[5]) ? trim($matches[5]) : '';
										
										
									}
								}
								
								
							}
							
							$updatedata = array('is_cover_image'=>0);
							$this->db->where('album', $album_id);
							$this->db->update("tbl_marketing_tutorial_media",$updatedata);
							
							$updateCover = array('cover'=>$video_img);
							$this->db->where('id', $album_id);
							$this->db->update("tbl_marketing_tutorial_galleryname",$updateCover);
							
							$updateData = array();
							$updateData['album'] = $album_id;
							$updateData['link'] = $link;
							$updateData['link_thumbnail'] = '';
							$updateData['link_thumbnail_2'] = '';
							$updateData['desc'] = $videoDetail->video_title.'. '.$videoDetail->slide_text;
							$updateData['video_id'] = $online_video_id;
							$updateData['video_type'] = $online_video_type;
							$updateData['is_cover_image'] = 1;
							$updateData['type'] = 2;
							$updateData['pos'] = 0;
							$updateData['category'] = 0;
							$updateData['published'] = $videoDetail->published;
							
							$this->query_model->insertData("tbl_marketing_tutorial_media", $updateData);
							
							$this->db->where("id", $video_id);
							$this->db->delete("tbl_onlinedojo_videos");
							
							redirect("admin/marketing_tutorial_albums");
							
						}
						
						
						
					}else if($_POST['move_video_type'] == "album_to_album"){
						
						if($album_id == "free_floting_video"){
							$videoDetail = $this->query_model->getBySpecific('tbl_marketing_tutorial_media','id',$video_id);
							
							if(!empty($videoDetail)){
								
								$videoDetail = $videoDetail[0];
								$online_video_id = $videoDetail->video_id;
								
								$updateData = array();
								$updateData['video_title'] = $videoDetail->desc;
								$updateData['slide_text'] = '';
								$updateData['video_type'] = $videoDetail->video_type.'_video';
								if($videoDetail->video_type == "youtube"){
									$updateData['youtube_video'] = $videoDetail->link;
									$video_img = "http://i.ytimg.com/vi/".$online_video_id."/0.jpg";
								}elseif($videoDetail->video_type == "vimeo"){
									$updateData['vimeo_video'] = $videoDetail->link;
									$img_src=$this->query_model->getViemoVideoImage($online_video_id);
														
									$video_img = $this->query_model->changeVideoImgPathHttp($img_src);
									
									if (strpos($video_img, 'video_album_cover') !== false) {
										
									}else{
										$img_src_data = explode('_',$video_img);
											
										$img_1 = isset($img_src_data[0]) ? $img_src_data[0] : '';
										$extension = pathinfo($video_img, PATHINFO_EXTENSION);
										
										$video_img = $img_1.'_360x220.'.$extension;
									}
								}
								
								
								$videoimage = '';
								 if(!empty($video_img)){
									
										$videoimg_name = time().'.jpg';
										//copy($video_img, 'upload/slider_video/'.$videoimg_name);
										
										$img = 'upload/slider_video/'.$videoimg_name;
										$this->query_model->copyImageFromUrl($video_img,$img);
										
										$videoimage = $videoimg_name;
										
										// Tiny Image Campress and resize
										$this->query_model->tinyImageCampressAndResize('upload/slider_video/'.$videoimg_name);
								
										
								}
								
								
								
								
								
								$updateData['video_id'] = $videoDetail->video_id;
								$updateData['pos'] = 0;
								$updateData['published'] = $videoDetail->published;
								$updateData['videoimage'] = $videoimage;
								//echo '<pre>updateData'; print_r($updateData); die;
								$this->query_model->insertData("tbl_onlinedojo_videos", $updateData);
								
								$this->db->where("id", $video_id);
								$this->db->delete("tbl_marketing_tutorial_media");
								
								/** code for update cover **/
								$this->db->limit(1);
								$this->db->order_by('id','desc');
								$this->db->where('published',1);
								$lastMedia = $this->query_model->getBySpecific('tbl_marketing_tutorial_media','album',$videoDetail->album);
								
								$video_img = '';
								if(!empty($lastMedia)){
									$lastMedia = $lastMedia[0];
									if($lastMedia->video_type == "youtube"){
										$video_img = "http://i.ytimg.com/vi/".$lastMedia->video_id."/0.jpg";
									}else if($lastMedia->video_type == "vimeo"){
										
										$img_src=$this->query_model->getViemoVideoImage($lastMedia->video_id);
																
										$video_img = $this->query_model->changeVideoImgPathHttp($img_src);
										
										if (strpos($video_img, 'video_album_cover') !== false) {
											
										}else{
											$img_src_data = explode('_',$video_img);
												
											$img_1 = isset($img_src_data[0]) ? $img_src_data[0] : '';
											$extension = pathinfo($video_img, PATHINFO_EXTENSION);
											
											$video_img = $img_1.'_360x220.'.$extension;
										}
									}
								}
								
								$updateCover = array('cover'=>$video_img);
								$this->db->where('id', $videoDetail->album);
								$this->db->update("tbl_marketing_tutorial_galleryname",$updateCover);
								
								redirect("admin/marketing_tutorials");
								
							}
						
						
						}else{
							$videoDetail = $this->query_model->getBySpecific('tbl_marketing_tutorial_media','id',$video_id);
							
							if(!empty($videoDetail)){
								$videoDetail = $videoDetail[0];
								
								$updatedata = array('is_cover_image'=>0);
								$this->db->where('album', $album_id);
								$this->db->update("tbl_marketing_tutorial_media",$updatedata);
								
								$online_video_id = $videoDetail->video_id;
								if($videoDetail->video_type == "youtube"){
									$video_img = "http://i.ytimg.com/vi/".$online_video_id."/0.jpg";
								}else if($videoDetail->video_type == "vimeo"){
									
									$img_src=$this->query_model->getViemoVideoImage($online_video_id);
															
									$video_img = $this->query_model->changeVideoImgPathHttp($img_src);
									
									if (strpos($video_img, 'video_album_cover') !== false) {
										
									}else{
										$img_src_data = explode('_',$video_img);
											
										$img_1 = isset($img_src_data[0]) ? $img_src_data[0] : '';
										$extension = pathinfo($video_img, PATHINFO_EXTENSION);
										
										$video_img = $img_1.'_360x220.'.$extension;
									}
								}
								
								
								$updateCover = array('cover'=>$video_img);
								$this->db->where('id', $album_id);
								$this->db->update("tbl_marketing_tutorial_galleryname",$updateCover);
								
								$updateData = array();
								$updateData['album'] = $album_id;
								$updateData['is_cover_image'] = 1;
								$updateData['pos'] = 0;
								
								$this->query_model->update("tbl_marketing_tutorial_media", $video_id , $updateData);
								
								redirect("admin/marketing_tutorial_albums/edit/".$album_id.'/26');
								
							}
							
							
						}
					}
					
				}
			}
		//}
		
	}
	
	
	
public function deleteVideoCustomImage(){
		
		if(count($_POST)>0){			
			//echo '<pre>'; print_r($_POST); die;			
			$id = $_POST['number'];
			
			$query = $this->db->query("update tbl_marketing_tutorial_media set custom_video_thumbnail='' where id=".$id."");
			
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
	


	
	public function ajaxSaveAlbumCoverImage(){
		$file = '';
		if(isset($_FILES['file']['name']) && !empty($_FILES['file']['name'])){
			//$_FILES['file']['name'] = time().$_FILES['file']['name'];
				//$file = $_FILES['file'];
				$this->load->library('image_lib');
	
				$config['upload_path'] = 'upload/class_schedule/';
				$config['allowed_types'] = 'gif|jpg|png';
	
				$this->load->library('upload', $config);
	
				if ( $this->upload->do_upload('file')){
					$image_data = $this->upload->data();
					$file = $image_data['file_name'];
				}
	
				$resize_config['source_image'] = 'upload/class_schedule/'.$file;
				$get_size = getimagesize($resize_config['source_image']);
	
				$image_info = array(
					'width' => $get_size[0],
					'height' => $get_size[1]
				);
	
				$resize_config['create_thumb'] = FALSE;
	
				$resize_config['new_image'] = 'upload/class_schedule/thumb/'.$file;
				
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
				$this->query_model->tinyImageCampressAndResize('upload/class_schedule/'.$file);
				
				$this->query_model->tinyImageCampressAndResize('upload/class_schedule/thumb/'.$file);
		
			}
		echo  trim($file);	
	}
	
	
	
public function deleteAlbumCoverImage(){
		
		if(count($_POST)>0){			
			//echo '<pre>'; print_r($_POST); die;			
			$id = $_POST['number'];
			
			$query = $this->db->query("update tbl_marketing_tutorial_galleryname set cover_img='' where id=".$id."");
			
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
	
}