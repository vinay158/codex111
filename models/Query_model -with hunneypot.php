<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Query_model extends CI_Model{
	
	
	public function getSiteUrl(){
		
		$base_url = $this->config->item('base_url');
		$base_url = str_replace(array('http://','https://'), '', $base_url);
		$base_url = rtrim($base_url,'/');
		
		return $base_url;
		//return 'dojoservers.com/~demov5';
	}
	
	function getbyUser($user,$password,$table){
		$this->db->where('user',$user);
		$this->db->where('password',sha1($password));
		$query = $this->db->get($table)->result();
		return $query;
	}
	
	function getbyTable($table){
		
		return $this->db->get($table)->result();
	}
	
	function getbyTableData($table){
		$this->db->where('user !=', ' ');
		return $this->db->get($table)->result();
	}
	
	function update($table,$id,$data){
		     $this->db->where('id',$id);
			$this->db->update($table,$data);
		return TRUE;
	}
	
	function insertData($table,$data){
		
		return $this->db->insert($table,$data);
	}
	
	
	function updateData($table,$field,$fieldValue,$data){
			$this->db->where($field,$fieldValue);
			$this->db->update($table,$data);
		return TRUE;
	}
	
	function insertDataFacility($table,$data){
		return $this->db->insert($table,$data);
	}
	
	function getbyId($table,$id){
		$this->db->where('id',$id);
		return $this->db->get($table)->result();	
	}
	
	
	
	function getbySpecific($table,$field,$data){
		$this->db->where($field,$data);
		return $this->db->get($table)->result();	
	}
	
	function getbySpecificRecord($table,$field,$data,$published){
		$this->db->where($field,$data);		
		$this->db->where('published', $published);
		return $this->db->get($table)->result();
		
	}
	
	function deletebyId($table,$id){
		$this->db->where('id',$id);
		if($this->db->delete($table)):
			$q = $this->db->count_all($table);
			if($q == 0) $this->db->query("TRUNCATE TABLE $table");
			return TRUE;
		endif;
	}
	
	
	function deletebySpecific($table,$field, $value){
		$this->db->where($field,$value);
		if($this->db->delete($table)):
			$q = $this->db->count_all($table);
			if($q == 0) $this->db->query("TRUNCATE TABLE $table");
			return TRUE;
		endif;
	}
	
	// Vinay 10/11
	function getMenuPages($id, $menu_id)
        {
			$result = $this->db->query("select * from tblmenupages where parent_id = '".$id."' AND `menu_id` = '".$menu_id."' ORDER BY sort_order ASC")->result_array();
			return $result;
  
        }
		
		
		
		
		
	function getCategory($args){
            return $this->db->query("select * from tblcategory where cat_type = '".$args."' ORDER BY pos ASC")->result();
	}
        
        function getProgramCategory($args){
            return $this->db->query("select * from tblcategory where cat_type = '".$args."'  AND `published` = 1 ORDER BY pos ASC")->result();
	}
	
	function getGalleryCategory($args){
	return $this->db->query("select * from tblcategory where cat_type = '".$args."' ORDER BY pos ASC")->result();
	}
	function addCategory($args){
	return $this->db->insert('tblcategory', $args);
	}
	function editCategory($args){
	return $this->db->update('tblcategory', $args);
	}
	
	function getFacilityData(){
		return $this->db->query("select * from tblaboutfacilityphoto")->result();
	}
	function getAllPublishedLocation(){
		return $this->db->query("select * from tblcontact where published = 1 ORDER BY pos ASC")->result();
	}
	function getAllPublishedFeaturedLocation(){
		return $this->db->query("select * from tblcontact where published = 1 and featured = 1 ORDER BY pos ASC")->result();
	}
	
	
	// vinay 12/11
	
		
	function getMenuMainPages($id, $menu_id)
        {
			
			// vinay 16/11
			/*$this->db->select('tblmanagepages.slug,tblmenupages.*');
			$this->db->from('tblmanagepages');
			$this->db->join('tblmenupages','tblmenupages.page_id= tblmanagepages.id');
			$this->db->where(array('tblmenupages.parent_id' => $id, 'tblmenupages.menu_id' => $menu_id));
			$this->db->order_by("sort_order","ASC");
			$query=$this->db->get();
			$results = $query->result_array();*/
			
			
		   
		   // $results = $this->db->query("select * from tblmenupages where parent_id = '".$id."' ORDER BY title ASC")->result_array();
			
			
			 $results = $this->db->query("select * from tblmenupages where parent_id = '".$id."' AND menu_id = '".$menu_id."' ORDER BY sort_order ASC")->result_array();
			
			return $results;

            
        }
	
	// vinay 19/11
	function getIsMultiMap(){
				$query = $this->db->get_where('tblconfigcalendar', array('field_name' => 'multi_map'));
				$result = $query->result_array();
				//$IsMultiMap = $result[0]->field_value;
				return $result;
	}
	
	// vinay 19/11
	function getAllMultiLocation(){
	
				$query = $this->db->get_where('tblconfigcalendar', array('field_name' => 'multi_location'));
				$result = $query->result_array();
				//$IsMultiMap = $result[0]->field_value;
				return $result;
				
	}
	
	// vinay 19/11
	function getTotalChild($parent_id){
		
		$countChild = $this->db->query("select count(*) as totalChild from tblmenupages where parent_id = '".$parent_id."'")->result_array();
		return $countChild[0]['totalChild'];
	}
	
	// vinay 19/11
	function getIsAllowMultiFacility(){
	
				$query = $this->db->get_where('tblconfigcalendar', array('field_name' => 'multi_facility'));
				$result = $query->result_array();
				//$IsAllowMultiFacility = $result[0]->field_value;
				
				return $result;
				
				if($IsAllowMultiFacility){
					$this->db->select('tblfacilities.*, tblcontact.name');
					$this->db->from('tblfacilities');
					$this->db->join('tblcontact', 'tblcontact.id = tblfacilities.location_id', 'left');
					$this->db->where('tblfacilities.published', 1);
					$this->db->where('tblfacilities.main_facility', '0');
				
					$query = $this->db->get();
					
					//return $query;
					//echo $this->db->last_query();
					
					$total_facilities = $query->num_rows();
					$facilities = $query->result();	
				}
				
				
	}
	
	// vinay 19/11
	function getIsMultiCalender(){
				$query = $this->db->get_where('tblconfigcalendar', array('field_name' => 'multi_calendar'));
				$result = $query->result_array();
				//$IsMultiMap = $result[0]->field_value;
				return $result;
	}
	
	
	function getIsMultiStaff(){
				$query = $this->db->get_where('tblconfigcalendar', array('field_name' => 'multi_staff'));
				$result = $query->result_array();
				//$IsMultiMap = $result[0]->field_value;
				return $result;
	}
	
	// vinay 19/11
	function getOurProgramsChildPages($parent_id){
	
				$ourProgramsChildPages = $this->db->query("select * from tblmenupages where parent_id = '".$parent_id."' ORDER BY title ASC")->result_array();
			
				//echo '<pre>'; print_r($frontPagesListresults); die;
				return $ourProgramsChildPages ;
				
	}
	
	// vinay 19/11
	function getOurProgramsSubChild($parent_id){
				//$this->db->where('published', 1);
				$getOurProgramsSubChild = $this->db->query("select * from tblmenupages where parent_id = '".$parent_id."' ORDER BY title ASC")->result_array();
			
				//echo '<pre>'; print_r($getOurProgramsSubChild); die;
				return $getOurProgramsSubChild ;
				
	}
	// vinay 19/11
	function getMenuTabPages($slug, $menu_id)
        {
			
			if($slug == "admin/onlinespecial" || $slug == "admin/unique_onlinespecial" || $slug == "admin/appointment-calendar"){
				
				$parent_id = 0;
				if($slug == "admin/onlinespecial" || $slug == "admin/unique_onlinespecial"){
					
					$this->db->select('id');
					$main_tab = $this->query_model->getBySpecific('tblmenupages','slug','admin/website_editor');
					
					$parent_id = !empty($main_tab) ? $main_tab[0]->id : 0;
					
				}
				$resultMainPage = $this->db->query("select * from tblmenupages where slug = '".$slug."' AND `menu_id` = '".$menu_id."' AND `parent_id` = '".$parent_id."' ORDER BY sort_order ASC")->result_array();
			}else{
				$resultMainPage = $this->db->query("select * from tblmenupages where slug = '".$slug."' AND `menu_id` = '".$menu_id."' ORDER BY sort_order ASC")->result_array();
			}
			
			if($resultMainPage){
				$result = $this->db->query("select * from tblmenupages where parent_id = '".$resultMainPage[0]['id']."' AND `menu_id` = '".$menu_id."' ORDER BY sort_order ASC")->result_array();
				return $result;
			} else{
				return '';
			}
  
        }
		
	// vinay 19/11
	
	public function getUserPermission($user_id){
		if($user_id != 1){
			$this->db->where('user_id', $user_id);
			return $this->db->get('tbllinks')->result();
		} else{
			return '';
		}
	}
	
	
	public function getOtherPages($id, $menu_id){
		$mainPages = $this->getMenuMainPages($id,$menu_id);
		
		$otherPages = array();
		foreach($mainPages as $mainPage){
			$pages = $this->getMenuMainPages($mainPage['id'],$menu_id);
			if(empty($pages)){
				$otherPages[] = $mainPage;
			}
		}
		
		return $otherPages;
	}
	
	
	// vinay 20/11
	
	public function getMainLocation(){
			$this->db->where('main_location', 1);
			return $this->db->get('tblcontact')->result();
	}
	
	
	


public function getSubMenuPagesBeforeOnload($id, $menu_id){
	$getSubMenuPagesBeforeOnload = $this->db->query("select id, title, slug from tblmenupages where parent_id = '".$id."' AND `menu_id` = '".$menu_id."' ORDER BY sort_order ASC")->result_array();
	return $getSubMenuPagesBeforeOnload;
}


public function getActivePage($slug){
			
			if(!empty($this->uri->segment(3))){
				$url_slug = $this->uri->segment(1).'/'.$this->uri->segment(2).'/'.$this->uri->segment(3);
			}else{
				$url_slug = $this->uri->segment(1).'/'.$this->uri->segment(2);
			}
			
			
			if($url_slug == $slug){
				return true;
			} else{
				return false;
			}
			
}



public function resize_and_crop($original_image_url, $thumb_image_url, $thumb_w, $thumb_h, $quality=75)
{
    // ACQUIRE THE ORIGINAL IMAGE: http://php.net/manual/en/function.imagecreatefromjpeg.php
    
	/*if($imageType == 'png'){
		$original = imagecreatefrompng($original_image_url);
	} else if($imageType == 'gif'){
		$original = imagecreatefromgif($original_image_url);
	} else{
		$original = imagecreatefromjpeg($original_image_url);
	}*/
	
	$original = imagecreatefromjpeg($original_image_url);
	
	
    if (!$original) return FALSE;

    // GET ORIGINAL IMAGE DIMENSIONS
    list($original_w, $original_h) = getimagesize($original_image_url);

    // RESIZE IMAGE AND PRESERVE PROPORTIONS
    $thumb_w_resize = $thumb_w;
    $thumb_h_resize = $thumb_h;
    if ($original_w > $original_h)
    {
        $thumb_h_ratio  = $thumb_h / $original_h;
        $thumb_w_resize = (int)round($original_w * $thumb_h_ratio);
    }
    else
    {
        $thumb_w_ratio  = $thumb_w / $original_w;
        $thumb_h_resize = (int)round($original_h * $thumb_w_ratio);
    }
    if ($thumb_w_resize < $thumb_w)
    {
        $thumb_h_ratio  = $thumb_w / $thumb_w_resize;
        $thumb_h_resize = (int)round($thumb_h * $thumb_h_ratio);
        $thumb_w_resize = $thumb_w;
    }

    // CREATE THE PROPORTIONAL IMAGE RESOURCE
    $thumb = imagecreatetruecolor($thumb_w_resize, $thumb_h_resize);
    if (!imagecopyresampled($thumb, $original, 0,0,0,0, $thumb_w_resize, $thumb_h_resize, $original_w, $original_h)) return FALSE;

    // ACTIVATE THIS TO STORE THE INTERMEDIATE IMAGE
    // imagejpeg($thumb, 'RAY_temp_' . $thumb_w_resize . 'x' . $thumb_h_resize . '.jpg', 100);

    // CREATE THE CENTERED CROPPED IMAGE TO THE SPECIFIED DIMENSIONS
    $final = imagecreatetruecolor($thumb_w, $thumb_h);

    $thumb_w_offset = 0;
    $thumb_h_offset = 0;
    if ($thumb_w < $thumb_w_resize)
    {
        $thumb_w_offset = (int)round(($thumb_w_resize - $thumb_w) / 2);
    }
    else
    {
        $thumb_h_offset = (int)round(($thumb_h_resize - $thumb_h) / 2);
    }

    if (!imagecopy($final, $thumb, 0,0, $thumb_w_offset, $thumb_h_offset, $thumb_w_resize, $thumb_h_resize)) return FALSE;

    // STORE THE FINAL IMAGE - WILL OVERWRITE $thumb_image_url
    if (!imagejpeg($final, $thumb_image_url, $quality)) return FALSE;
    return TRUE;
}



public function resize_and_crop_png($original_image_url, $thumb_image_url, $thumb_w, $thumb_h, $quality=75)
{
	
	$original = imagecreatefrompng($original_image_url);
	
	
    if (!$original) return FALSE;

    // GET ORIGINAL IMAGE DIMENSIONS
    list($original_w, $original_h) = getimagesize($original_image_url);

    // RESIZE IMAGE AND PRESERVE PROPORTIONS
    $thumb_w_resize = $thumb_w;
    $thumb_h_resize = $thumb_h;
    if ($original_w > $original_h)
    {
        $thumb_h_ratio  = $thumb_h / $original_h;
        $thumb_w_resize = (int)round($original_w * $thumb_h_ratio);
    }
    else
    {
        $thumb_w_ratio  = $thumb_w / $original_w;
        $thumb_h_resize = (int)round($original_h * $thumb_w_ratio);
    }
    if ($thumb_w_resize < $thumb_w)
    {
        $thumb_h_ratio  = $thumb_w / $thumb_w_resize;
        $thumb_h_resize = (int)round($thumb_h * $thumb_h_ratio);
        $thumb_w_resize = $thumb_w;
    }

    // CREATE THE PROPORTIONAL IMAGE RESOURCE
    $thumb = imagecreatetruecolor($thumb_w_resize, $thumb_h_resize);
    if (!imagecopyresampled($thumb, $original, 0,0,0,0, $thumb_w_resize, $thumb_h_resize, $original_w, $original_h)) return FALSE;

    // ACTIVATE THIS TO STORE THE INTERMEDIATE IMAGE
    // imagejpeg($thumb, 'RAY_temp_' . $thumb_w_resize . 'x' . $thumb_h_resize . '.jpg', 100);

    // CREATE THE CENTERED CROPPED IMAGE TO THE SPECIFIED DIMENSIONS
    $final = imagecreatetruecolor($thumb_w, $thumb_h);

    $thumb_w_offset = 0;
    $thumb_h_offset = 0;
    if ($thumb_w < $thumb_w_resize)
    {
        $thumb_w_offset = (int)round(($thumb_w_resize - $thumb_w) / 2);
    }
    else
    {
        $thumb_h_offset = (int)round(($thumb_h_resize - $thumb_h) / 2);
    }

    if (!imagecopy($final, $thumb, 0,0, $thumb_w_offset, $thumb_h_offset, $thumb_w_resize, $thumb_h_resize)) return FALSE;

    // STORE THE FINAL IMAGE - WILL OVERWRITE $thumb_image_url
    if (!imagejpeg($final, $thumb_image_url, $quality)) return FALSE;
    return TRUE;
}



public function resize_and_crop_gif($original_image_url, $thumb_image_url, $thumb_w, $thumb_h, $quality=75)
{
	
	$original = imagecreatefromgif($original_image_url);
	
	
    if (!$original) return FALSE;

    // GET ORIGINAL IMAGE DIMENSIONS
    list($original_w, $original_h) = getimagesize($original_image_url);

    // RESIZE IMAGE AND PRESERVE PROPORTIONS
    $thumb_w_resize = $thumb_w;
    $thumb_h_resize = $thumb_h;
    if ($original_w > $original_h)
    {
        $thumb_h_ratio  = $thumb_h / $original_h;
        $thumb_w_resize = (int)round($original_w * $thumb_h_ratio);
    }
    else
    {
        $thumb_w_ratio  = $thumb_w / $original_w;
        $thumb_h_resize = (int)round($original_h * $thumb_w_ratio);
    }
    if ($thumb_w_resize < $thumb_w)
    {
        $thumb_h_ratio  = $thumb_w / $thumb_w_resize;
        $thumb_h_resize = (int)round($thumb_h * $thumb_h_ratio);
        $thumb_w_resize = $thumb_w;
    }

    // CREATE THE PROPORTIONAL IMAGE RESOURCE
    $thumb = imagecreatetruecolor($thumb_w_resize, $thumb_h_resize);
    if (!imagecopyresampled($thumb, $original, 0,0,0,0, $thumb_w_resize, $thumb_h_resize, $original_w, $original_h)) return FALSE;

    // ACTIVATE THIS TO STORE THE INTERMEDIATE IMAGE
    // imagejpeg($thumb, 'RAY_temp_' . $thumb_w_resize . 'x' . $thumb_h_resize . '.jpg', 100);

    // CREATE THE CENTERED CROPPED IMAGE TO THE SPECIFIED DIMENSIONS
    $final = imagecreatetruecolor($thumb_w, $thumb_h);

    $thumb_w_offset = 0;
    $thumb_h_offset = 0;
    if ($thumb_w < $thumb_w_resize)
    {
        $thumb_w_offset = (int)round(($thumb_w_resize - $thumb_w) / 2);
    }
    else
    {
        $thumb_h_offset = (int)round(($thumb_h_resize - $thumb_h) / 2);
    }

    if (!imagecopy($final, $thumb, 0,0, $thumb_w_offset, $thumb_h_offset, $thumb_w_resize, $thumb_h_resize)) return FALSE;

    // STORE THE FINAL IMAGE - WILL OVERWRITE $thumb_image_url
    if (!imagejpeg($final, $thumb_image_url, $quality)) return FALSE;
    return TRUE;
}

// vinay 02/11
	/*public function getStrReplace($data){
			$metaVaribles = $this->getbyId('tblmetavariable',1);
			
			$this->db->where("published", 1);
			$allLocations = $this->getbyTable("tblcontact");
			$allLocations = count($allLocations);
			foreach($metaVaribles as $metaVarible){
				$school_name = $metaVarible->meta_school_name;
				$city = $metaVarible->meta_city;
				$state = $metaVarible->meta_state;
				$city_state = $metaVarible->meta_city_state;
				$nearby_location1 = $metaVarible->meta_nearbylocation1;
				$nearby_location2 = $metaVarible->meta_nearbylocation2;
				$county = $metaVarible->meta_county;
				$main_martial_arts_style = $metaVarible->meta_main_martial_arts_style;
				$martial_arts_style = $metaVarible->meta_martial_arts_style;
				$trial_offer1 = $metaVarible->trial_offer1;
				$trial_offer2 = $metaVarible->trial_offer2;
				$main_instructor = $metaVarible->main_instructor;
				$est_year = $metaVarible->est_year;
				//$current_location = $metaVarible->current_location;
			}
			
			
			$folder_name = $_SERVER['CONTEXT_PREFIX'];
  			$_SERVER['REQUEST_URI'] = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);
			$pageurl = '';
			if(isset($_SERVER['REQUEST_URI'])){
				$pageurl = explode('/',$_SERVER['REQUEST_URI']);
				if(isset($pageurl[1])){
					$controller_url = $pageurl[1];
				}
			}
			
			$about_slug = $this->query_model->getbySpecific('tblmeta', 'id', 21);
			$about_slug = $about_slug[0]->slug;
			
			$contact_slug = $this->query_model->getbySpecific('tblmeta', 'id', 38);
			$contact_slug = $contact_slug[0]->slug;
			
			$current_location = '';
			$current_city = '';
			if($controller_url == $about_slug || $controller_url == $contact_slug){
					$mutilocation = $this->query_model->getbyTable("tblconfigcalendar");
					
					if($mutilocation[0]->field_value == 1){
						if(!isset($pageurl[2])){
							$location_data = $this->query_model->getMainLocation("tblcontact");	
							$slug = $location_data[0]->slug;
							
						}else{
							$slug = $pageurl[2];
						}
						//$location_slug = str_replace('%27',"'",$this->uri->segment(2));
						$this->db->where("slug", $slug);
						$location_data = $this->query_model->getbyTable("tblcontact");
						$current_location = $location_data[0]->current_city;
						$current_city = $location_data[0]->current_location;
						
					}else{
						$location_data = $this->query_model->getMainLocation("tblcontact");
						$current_location = $location_data[0]->current_city;
						$current_city = $location_data[0]->current_location;
					}
					
			}
			
			
			$content = str_replace(array('{school_name}','{city}','{state}','{city_state}','{nearby_location1}','{nearby_location2}','{county}','{main_martial_arts_style}','{martial_arts_style}','{locations_number} ','{trial_offer1}','{trial_offer2}','{main_instructor}','{est_year}','{current_location}','{current_city}'), array($school_name,$city,$state,$city_state,$nearby_location1,$nearby_location2,$county,$main_martial_arts_style,$martial_arts_style,$allLocations, $trial_offer1, $trial_offer2, $main_instructor, $est_year,$current_location,$current_city), $data);
			
			$content = htmlspecialchars_decode($content);
			
			echo $content;
	}


public function getDescReplace($data){
			$metaVaribles = $this->getbyId('tblmetavariable',1);
			
			$this->db->where("published", 1);
			$allLocations = $this->getbyTable("tblcontact");
			$allLocations = count($allLocations);
			
			
			foreach($metaVaribles as $metaVarible){
				$school_name = $metaVarible->meta_school_name;
				
				$state = $metaVarible->meta_state;
				$city_state = $metaVarible->meta_city_state;
				$nearby_location1 = $metaVarible->meta_nearbylocation1;
				$nearby_location2 = $metaVarible->meta_nearbylocation2;
				$county = $metaVarible->meta_county;
				$main_martial_arts_style = $metaVarible->meta_main_martial_arts_style;
				$martial_arts_style = $metaVarible->meta_martial_arts_style;
				
				$trial_offer1 = $metaVarible->trial_offer1;
				$trial_offer2 = $metaVarible->trial_offer2;
				$main_instructor = $metaVarible->main_instructor;
				$est_year = $metaVarible->est_year;
				$city = $metaVarible->meta_city;
				//$current_location = $metaVarible->current_location;
				
				
			}
			
			$folder_name = $_SERVER['CONTEXT_PREFIX'];
  			$_SERVER['REQUEST_URI'] = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);
			$pageurl = '';
			if(isset($_SERVER['REQUEST_URI'])){
				$pageurl = explode('/',$_SERVER['REQUEST_URI']);
				if(isset($pageurl[1])){
					$controller_url = $pageurl[1];
				}
			}
			
			$about_slug = $this->query_model->getbySpecific('tblmeta', 'id', 21);
			$about_slug = $about_slug[0]->slug;
			
			$contact_slug = $this->query_model->getbySpecific('tblmeta', 'id', 38);
			$contact_slug = $contact_slug[0]->slug;
			
			$current_location = '';
			$current_city = '';
			if($controller_url == $about_slug || $controller_url == $contact_slug){
					$mutilocation = $this->query_model->getbyTable("tblconfigcalendar");
					
					if($mutilocation[0]->field_value == 1){
						if(!isset($pageurl[2])){
							$location_data = $this->query_model->getMainLocation("tblcontact");	
							$slug = $location_data[0]->slug;
							
						}else{
							$slug = $pageurl[2];
						}
						//$location_slug = str_replace('%27',"'",$this->uri->segment(2));
						$this->db->where("slug", $slug);
						$location_data = $this->query_model->getbyTable("tblcontact");
						$current_location = $location_data[0]->current_city;
						$current_city = $location_data[0]->current_location;
						
					}else{
						$location_data = $this->query_model->getMainLocation("tblcontact");
						$current_location = $location_data[0]->current_city;
						$current_city = $location_data[0]->current_location;
					}
					
			}
			
		
			
			$content = str_replace(array('{school_name}','{city}','{state}','{city_state}','{nearby_location1}','{nearby_location2}','{county}','{main_martial_arts_style}','{martial_arts_style}','{locations_number}','{trial_offer1}','{trial_offer2}','{main_instructor}','{est_year}','{current_location}','{current_city}'), array($school_name,$city,$state,$city_state,$nearby_location1,$nearby_location2,$county,$main_martial_arts_style,$martial_arts_style,$allLocations, $trial_offer1, $trial_offer2, $main_instructor, $est_year,$current_location,$current_city), $data);
			
			$content = htmlspecialchars_decode($content);
			
			echo $content;
	}
	



public function getShortDescReplace($data, $data_limit){
			$metaVaribles = $this->getbyId('tblmetavariable',1);
			
			$this->db->where("published", 1);
			$allLocations = $this->getbyTable("tblcontact");
			$allLocations = count($allLocations);
			foreach($metaVaribles as $metaVarible){
				$school_name = $metaVarible->meta_school_name;
				$city = $metaVarible->meta_city;
				$state = $metaVarible->meta_state;
				$city_state = $metaVarible->meta_city_state;
				$nearby_location1 = $metaVarible->meta_nearbylocation1;
				$nearby_location2 = $metaVarible->meta_nearbylocation2;
				$county = $metaVarible->meta_county;
				$main_martial_arts_style = $metaVarible->meta_main_martial_arts_style;
				$martial_arts_style = $metaVarible->meta_martial_arts_style;
				$trial_offer1 = $metaVarible->trial_offer1;
				$trial_offer2 = $metaVarible->trial_offer2;
				$main_instructor = $metaVarible->main_instructor;
				$est_year = $metaVarible->est_year;
				//$current_location = $metaVarible->current_location;
			}
			
			
			
			$folder_name = $_SERVER['CONTEXT_PREFIX'];
  			$_SERVER['REQUEST_URI'] = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);
			$pageurl = '';
			if(isset($_SERVER['REQUEST_URI'])){
				$pageurl = explode('/',$_SERVER['REQUEST_URI']);
				if(isset($pageurl[1])){
					$controller_url = $pageurl[1];
				}
			}
			
			$about_slug = $this->query_model->getbySpecific('tblmeta', 'id', 21);
			$about_slug = $about_slug[0]->slug;
			
			$contact_slug = $this->query_model->getbySpecific('tblmeta', 'id', 38);
			$contact_slug = $contact_slug[0]->slug;
			
			$current_location = '';
			$current_city = '';
			if($controller_url == $about_slug || $controller_url == $contact_slug){
					$mutilocation = $this->query_model->getbyTable("tblconfigcalendar");
					
					if($mutilocation[0]->field_value == 1){
						if(!isset($pageurl[2])){
							$location_data = $this->query_model->getMainLocation("tblcontact");	
							$slug = $location_data[0]->slug;
							
						}else{
							$slug = $pageurl[2];
						}
						//$location_slug = str_replace('%27',"'",$this->uri->segment(2));
						$this->db->where("slug", $slug);
						$location_data = $this->query_model->getbyTable("tblcontact");
						$current_location = $location_data[0]->current_city;
						$current_city = $location_data[0]->current_location;
						
					}else{
						$location_data = $this->query_model->getMainLocation("tblcontact");
						$current_location = $location_data[0]->current_city;
						$current_city = $location_data[0]->current_location;
					}
					
			}
			
		
			
			$content = str_replace(array('{school_name}','{city}','{state}','{city_state}','{nearby_location1}','{nearby_location2}','{county}','{main_martial_arts_style}','{martial_arts_style}','{locations_number} ','{trial_offer1}','{trial_offer2}','{main_instructor}','{est_year}','{current_location}','{current_city}'), array($school_name,$city,$state,$city_state,$nearby_location1,$nearby_location2,$county,$main_martial_arts_style,$martial_arts_style,$allLocations, $trial_offer1, $trial_offer2, $main_instructor, $est_year,$current_location,$current_city), $data);
			
			$content = htmlspecialchars_decode($content);
			
			if(strlen($content) > $data_limit){
				$content = substr($content, 0, $data_limit);
				$content = $content;
			}
			echo $content;
	}
*/
public function checkTestimonials(){
		$this->db->where("published", 1);
		$testimonials = $this->query_model->getbyTable("tbltestimonials");
		return $testimonials;
	}
	
public function checkFeaturedProgramms(){
		$this->db->select('f.*, p.program, c.cat_name');
		$this->db->from('tblfeaturedprogram f');
		$this->db->join('tblprogram p', 'p.id = f.program_id', 'left');
		$this->db->join('tblcategory c', 'c.cat_id = p.category', 'left');
		$this->db->order_by("f.pos", "ASC");		
		$this->db->where('f.published', 1);
		$query = $this->db->get();
		$featuredprograms = $query->result();
		
		return $featuredprograms;
}

public function checkStaffs($location_id){
			$this->db->where("location_id", $location_id);
			$this->db->where("published", 1);
			$ourStaffs = $this->query_model->getbyTable("tblstaff");
			
			return $ourStaffs;
}

public function getMainLocationToSlug($location_slug){
		$this->db->where("slug", $location_slug);
		$location_id = $this->query_model->getbyTable("tblcontact");
		
		return $location_id;
}

public function checkAboutContent($location_id){
		$this->db->where("location_id", $location_id);
		$aboutContent = $this->query_model->getbyTable("tblaboutourschool");
		
		return $aboutContent;
}




public function sbPagesList($mainPagesId, $pageSlug){
		$multiLocation = $this->getAllMultiLocation();
		if($pageSlug == 'about' || $pageSlug == 'contact-us'){
			if($multiLocation[0]['field_value'] == 1){
				$subPages = $this->db->query("select * from tblcontact where published = 1 ORDER BY pos ASC")->result_array();
			}else {
				$subPages = $this->query_model->getMenuMainPages($mainPagesId,3);
			}
		}elseif($pageSlug == 'ourprograms'){
				$subPages = array();
		} else{
			$subPages = $this->query_model->getMenuMainPages($mainPagesId,3);
		}
		
		return $subPages;
}


public function getMapPinAddress($contact_slug, $contact_name, $street_address, $suite, $city, $state, $zip, $currentpageurl){
			
			$viewLocationAddress = '';
			$html = '<div id="content-map">';
			$html .= '<h3  id="firstHeading" class="firstHeading">';
			
			if(!empty($contact_name)){ 
				
				$html .= $this->query_model->replaced_single_comma(addslashes($contact_name));	
			}
				$html .= "</h3>";
			if(!empty($street_address)){ 
				$viewLocationAddress = $street_address;
				$html .= $this->query_model->replaced_single_comma($street_address); 
			}
				
			if(!empty($suite)){ 
				$html .= ', ';
				$html .= $this->query_model->replaced_single_comma($suite); 
				//$viewLocationAddress .= ','.$suite;
			} 
				$html .= '<br>';
			
			if(!empty($city)){ 
				
				$html .= $this->query_model->replaced_single_comma($city);	
				$viewLocationAddress .= ','.$city;
			}
			
			if(!empty($state)){
				$html .= ', ';
				$html .= $this->query_model->replaced_single_comma($state);
				$html .= ' ';
				$viewLocationAddress .= ','.$state;
			}
			
			if(!empty($zip)){ 
				$html .= $zip;
				$viewLocationAddress .= ','.$zip;	
			}
			$html .= '</br>';
			
			$html .= '<a href="https://www.google.com/maps/place/'.urlencode($viewLocationAddress).'" target="_blank">'.$this->query_model->getStaticTextTranslation('view_large_map').'</a>'; 
			
			if(!empty($currentpageurl)){
			
				$html .= '<br><a href="'.$currentpageurl.'/'.addslashes($contact_slug).'" target="_blank">'.$this->query_model->getStaticTextTranslation('view_contact_page').'</a>';
			}
		
			$html .= '</div>';
			
			$html .= '</div>';
			
			return $html;
	}

	 public function userMedia($user_id, $token){
    	$url = 'https://api.instagram.com/v1/users/'.$user_id.'/media/recent/?access_token='.$token;
    	/*$content = file_get_contents($url);
		return $json = json_decode($content, true);*/
		
		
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
				
				$json = json_decode($response, true);
				
				//echo '<prE>json'; print_r($json); die;
			}
			
		return $json;
    }
	
	
	/*public function facebookUserMedia($user_id, $token, $limit){
    	$url = 'https://graph.facebook.com/'.$user_id.'/posts?fields=attachments,id,link,message,type,object_id,status_type,picture,source,from,story,created_time,name&access_token='.$token.'&limit='.$limit;
				$content = file_get_contents($url);
				 $json = json_decode($content, true);
				 return $json;
    }*/
	
	public function facebookUserMedia($user_id, $token, $limit, $page_id){
		$data = '';
		if(!empty($page_id)){
				$url = "https://graph.facebook.com/".$page_id."/feed?fields=attachments,id,link,message,type,object_id,status_type,picture,source,from,story,created_time,name&access_token=".$token;
				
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
					
					$data = json_decode($response, true);
					
				}
				//$data  = file_get_contents($url);
				//$data = json_decode($data, true);
				//echo '<pre>data'; print_r($data); die;
				 return $data;
			} else{
				$url = 'https://graph.facebook.com/'.$user_id.'/posts?fields=attachments,id,link,message,type,object_id,status_type,picture,source,from,story,created_time,name&access_token='.$token.'&limit='.$limit;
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
					
					$data = json_decode($response, true);
					
				}
				// $content = file_get_contents($url);
				// $json = json_decode($content, true);
				 return $json;
			}
    }
	
	public function get_youtube($url){

		 $youtube = "http://www.youtube.com/oembed?url=". $url ."&format=json";
		
		 $curl = curl_init($youtube);
		 curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
		 $return = curl_exec($curl);
		 curl_close($curl);
		 return json_decode($return, true);
	
	 }

	
	
	public function youtubeUserMedia($channel_id, $appKey){
			$content = file_get_contents('https://www.googleapis.com/youtube/v3/search?part=id&channelId='.$channel_id.'&maxResults=10&order=date&key='.$appKey);
			
			$content = json_decode($content, true);
			
			return $content;
	}
	
	public function googlePlusUserMedia($google_plus_id, $appKey){
			$streams = file_get_contents('https://www.googleapis.com/plus/v1/people/'.$google_plus_id.'/activities/public?key='.$appKey);
			$content = json_decode($streams, true);
			
			return $content;
	}
	

public function getMetaUrls($meta_id){
		$this->db->where('id',$meta_id);
		$meta_detail = $this->db->get('tblmeta')->result();
		$meta_detail = $meta_detail[0]->slug;
		return $meta_detail;
}

public function getFindUs($street_address, $suite, $city, $state, $zip){
			$viewLocationAddress = '';
			
			if(!empty($street_address)){ 
				$viewLocationAddress = $street_address;
			}
				
			/*if(!empty($suite)){ 
				$viewLocationAddress .= ' '.$suite;
			} **/
			
			if(!empty($city)){ 
				$viewLocationAddress .= ' '.$city;
			}
			
			if(!empty($state)){
				$viewLocationAddress .= ' '.$state;
			}
			if(!empty($zip)){ 
				$viewLocationAddress .= ' '.$zip;	
			}
			
			
			
			
			$findUsUrl = 'https://www.google.com/maps/place/'.urlencode($viewLocationAddress);
			return $findUsUrl;
	}
	
	
public function getFullAddress($street_address, $suite, $city, $state, $zip){
			$viewLocationAddress = '';
			
			if(!empty($street_address)){ 
				$viewLocationAddress = $street_address;
			}
				
			/**if(!empty($suite)){ 
				$viewLocationAddress .= ','.$suite;
			} **/
			
			if(!empty($city)){ 
				$viewLocationAddress .= ', '.$city;
			}
			
			if(!empty($state)){
				$viewLocationAddress .= ', '.$state;
			}

			if(!empty($zip)){ 
				$viewLocationAddress .= ' '.$zip;	
			}
			
			
			
			return $viewLocationAddress;
	}


public function getMetaPageName($slug){
		$this->db->where('slug',$slug);
		$meta_detail = $this->db->get('tblmeta')->result();
		$meta_page_name = !empty($meta_detail) ? $meta_detail[0]->page_label : '';
		return $meta_page_name;
}


public function getThisMonthNews($month){
		$this->db->where('published',1);
		$this->db->where('timestamp <=', date('Y-m-d'));
		$this->db->like('timestamp', $month);
		$this->db->order_by('timestamp','desc');
		$monthly_news = $this->db->get('tblnews')->result();
		return $monthly_news;
}

public function getThisMonthBlogs($month){
		$this->db->where('hide_from_public_blog', 0);
		$this->db->where('published',1);
		$this->db->where('timestamp <=', date('Y-m-d'));
		$this->db->like('timestamp', $month);
		$this->db->order_by('blog_timestamp','desc');
		$monthly_news = $this->db->get('tblblogs')->result();
		return $monthly_news;
}


public function resize_and_crop_staff($original_image_url, $thumb_image_url, $thumb_w, $thumb_h, $quality=75)
{
	
	$original = imagecreatefromjpeg($original_image_url);
	
	
    if (!$original) return FALSE;

    // GET ORIGINAL IMAGE DIMENSIONS
    list($original_w, $original_h) = getimagesize($original_image_url);
	
	
    // RESIZE IMAGE AND PRESERVE PROPORTIONS
    $thumb_w_resize = $thumb_w;
    $thumb_h_resize = $thumb_h;
	
	
	
    if ($original_w >= $original_h)
    {
		//echo 1;
        $thumb_h_ratio  = $thumb_h / $original_h;
        $thumb_w_resize = (int)round($original_w * $thumb_h_ratio);
	 // $thumb_w_resize = $thumb_w_resize;
    }
   else
    {
			//echo $thumb_h_resize.'==><br>';
     	  $thumb_w_ratio  = $thumb_w / $original_w;
     	  $thumb_h_resize = (int)round($original_h * $thumb_w_ratio);
		//echo $thumb_h_resize.'<br>';
		//$thumb_h_resize = $thumb_h_resize;
    }
    if ($thumb_w_resize < $thumb_w)
    {
		//echo 3;
        $thumb_h_ratio  = $thumb_w / $thumb_w_resize;
        $thumb_h_resize = (int)round($thumb_h * $thumb_h_ratio);
        $thumb_w_resize = $thumb_w;
    }


//	echo $thumb_w_resize.'===>'.$thumb_h_resize; die;

    // CREATE THE PROPORTIONAL IMAGE RESOURCE
    $thumb = imagecreatetruecolor($thumb_w_resize, $thumb_h_resize);
	
	$image_size = getimagesize($original_image_url);
	
	/*$top_margin = 0;
	if($thumb_h_resize > 254 ){
		$top_margin = 50;
	}*/
	
	//echo $thumb_h_resize; die;
    if (!imagecopyresampled($thumb, $original, 0,0,0,0, $thumb_w_resize, $thumb_h_resize, $original_w, $original_h)) return FALSE;

    // ACTIVATE THIS TO STORE THE INTERMEDIATE IMAGE
    // imagejpeg($thumb, 'RAY_temp_' . $thumb_w_resize . 'x' . $thumb_h_resize . '.jpg', 100);

    // CREATE THE CENTERED CROPPED IMAGE TO THE SPECIFIED DIMENSIONS
	
	
    $final = imagecreatetruecolor($thumb_w, $thumb_h);

    $thumb_w_offset = 0;
    $thumb_h_offset = 0;
    if ($thumb_w < $thumb_w_resize)
    {
        $thumb_w_offset = (int)round(($thumb_w_resize - $thumb_w) / 2);
    }
    else
    {
        $thumb_h_offset = (int)round(($thumb_h_resize - $thumb_h) / 2);
    }
	//echo $final.'==>'.$thumb.'===>'.$thumb_w_resize.'===>'.$thumb_h_resize; die;
    if (!imagecopy($final, $thumb, 0,0,$thumb_w_offset, 0, $thumb_w_resize, $thumb_h_resize)) return FALSE;

    // STORE THE FINAL IMAGE - WILL OVERWRITE $thumb_image_url
    if (!imagejpeg($final, $thumb_image_url, $quality)) return FALSE;
	


    return TRUE;
}




public function resize_and_crop_png_staff($original_image_url, $thumb_image_url, $thumb_w, $thumb_h, $quality=100)
{
	
	$original = imagecreatefrompng($original_image_url);
	imageAlphaBlending($original, true); // new line
	imageSaveAlpha($original, true); // new line
	
    if (!$original) return FALSE;

    // GET ORIGINAL IMAGE DIMENSIONS
    list($original_w, $original_h) = getimagesize($original_image_url);

    // RESIZE IMAGE AND PRESERVE PROPORTIONS
    $thumb_w_resize = $thumb_w;
    $thumb_h_resize = $thumb_h;
    if ($original_w >= $original_h)
    {
		//echo 1;
        $thumb_h_ratio  = $thumb_h / $original_h;
        $thumb_w_resize = (int)round($original_w * $thumb_h_ratio);
	 // $thumb_w_resize = $thumb_w_resize;
    }
   else
    {
			//echo $thumb_h_resize.'==><br>';
     	  $thumb_w_ratio  = $thumb_w / $original_w;
     	  $thumb_h_resize = (int)round($original_h * $thumb_w_ratio);
		//echo $thumb_h_resize.'<br>';
		//$thumb_h_resize = $thumb_h_resize;
    }
    if ($thumb_w_resize < $thumb_w)
    {
		//echo 3;
        $thumb_h_ratio  = $thumb_w / $thumb_w_resize;
        $thumb_h_resize = (int)round($thumb_h * $thumb_h_ratio);
        $thumb_w_resize = $thumb_w;
    } 
	// vinay new code
	/*else{
		 $thumb_w_ratio  = $thumb_h / $thumb_h_resize;
        $thumb_w_resize = (int)round($thumb_w * $thumb_w_ratio);
        $thumb_h_resize = $thumb_h;
	}*/

    // CREATE THE PROPORTIONAL IMAGE RESOURCE
    $thumb = imagecreatetruecolor($thumb_w_resize, $thumb_h_resize);
	
	/*$top_margin = 0;
	if($thumb_h_resize > 254 ){
		$top_margin = 50;
	}*/
	
	//new line
	$backgroundColor = imagecolorallocate($thumb, 250, 250, 250);
	imagefill($thumb, 0, 0, $backgroundColor);
	
    if (!imagecopyresampled($thumb, $original, 0,0,0,0, $thumb_w_resize, $thumb_h_resize, $original_w, $original_h)) return FALSE;

    // ACTIVATE THIS TO STORE THE INTERMEDIATE IMAGE
    // imagejpeg($thumb, 'RAY_temp_' . $thumb_w_resize . 'x' . $thumb_h_resize . '.jpg', 100);

    // CREATE THE CENTERED CROPPED IMAGE TO THE SPECIFIED DIMENSIONS
    $final = imagecreatetruecolor($thumb_w, $thumb_h);

    $thumb_w_offset = 0;
    $thumb_h_offset = 0;
    if ($thumb_w < $thumb_w_resize)
    {
        $thumb_w_offset = (int)round(($thumb_w_resize - $thumb_w) / 2);
    }
    else
    {
        $thumb_h_offset = (int)round(($thumb_h_resize - $thumb_h) / 2);
    }

    if (!imagecopy($final, $thumb, 0,0,$thumb_w_offset,0, $thumb_w_resize, $thumb_h_resize)) return FALSE;

    // STORE THE FINAL IMAGE - WILL OVERWRITE $thumb_image_url
    if (!imagejpeg($final, $thumb_image_url, $quality)) return FALSE;
    return TRUE;
}



public function resize_and_crop_gif_staff($original_image_url, $thumb_image_url, $thumb_w, $thumb_h, $quality=75)
{
	
	$original = imagecreatefromgif($original_image_url);
	
	
    if (!$original) return FALSE;

    // GET ORIGINAL IMAGE DIMENSIONS
    list($original_w, $original_h) = getimagesize($original_image_url);

    // RESIZE IMAGE AND PRESERVE PROPORTIONS
    $thumb_w_resize = $thumb_w;
    $thumb_h_resize = $thumb_h;
     if ($original_w >= $original_h)
    {
		//echo 1;
        $thumb_h_ratio  = $thumb_h / $original_h;
        $thumb_w_resize = (int)round($original_w * $thumb_h_ratio);
	 // $thumb_w_resize = $thumb_w_resize;
    }
   else
    {
			//echo $thumb_h_resize.'==><br>';
     	  $thumb_w_ratio  = $thumb_w / $original_w;
     	  $thumb_h_resize = (int)round($original_h * $thumb_w_ratio);
		//echo $thumb_h_resize.'<br>';
		//$thumb_h_resize = $thumb_h_resize;
    }
    if ($thumb_w_resize < $thumb_w)
    {
		//echo 3;
        $thumb_h_ratio  = $thumb_w / $thumb_w_resize;
        $thumb_h_resize = (int)round($thumb_h * $thumb_h_ratio);
        $thumb_w_resize = $thumb_w;
    }

    // CREATE THE PROPORTIONAL IMAGE RESOURCE
    $thumb = imagecreatetruecolor($thumb_w_resize, $thumb_h_resize);
    if (!imagecopyresampled($thumb, $original, 0,0,0,0, $thumb_w_resize, $thumb_h_resize, $original_w, $original_h)) return FALSE;

    // ACTIVATE THIS TO STORE THE INTERMEDIATE IMAGE
    // imagejpeg($thumb, 'RAY_temp_' . $thumb_w_resize . 'x' . $thumb_h_resize . '.jpg', 100);

    // CREATE THE CENTERED CROPPED IMAGE TO THE SPECIFIED DIMENSIONS
    $final = imagecreatetruecolor($thumb_w, $thumb_h);

    $thumb_w_offset = 0;
    $thumb_h_offset = 0;
    if ($thumb_w < $thumb_w_resize)
    {
        $thumb_w_offset = (int)round(($thumb_w_resize - $thumb_w) / 2);
    }
    else
    {
        $thumb_h_offset = (int)round(($thumb_h_resize - $thumb_h) / 2);
    }

    if (!imagecopy($final, $thumb, 0,0,$thumb_w_offset,0, $thumb_w_resize, $thumb_h_resize)) return FALSE;

    // STORE THE FINAL IMAGE - WILL OVERWRITE $thumb_image_url
    if (!imagejpeg($final, $thumb_image_url, $quality)) return FALSE;
    return TRUE;
}


public  function getAllPagesWithLinks(){
			
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		
		$allLocations = $this->query_model->getbyTable("tblcontact");
		
		$mainLocation = $this->query_model->getMainLocation("tblcontact");
		
		$about_slug = $this->query_model->getbySpecific('tblmeta', 'id', 21);
		$about_slug = $about_slug[0];
		
		$contact_slug = $this->query_model->getbySpecific('tblmeta', 'id', 38);
		$contact_slug = $contact_slug[0];
		
		$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
		$program_slug = $program_slug[0];
		
		$start_trial_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$start_trial_slug = $start_trial_slug[0];
		
		$school_slug = $this->query_model->getbySpecific('tblmeta', 'id', 51);
		$school_slug = $school_slug[0];
		
		$multiSchool = $this->query_model->getbyTable("tblconfigcalendar");
		$multiSchool = isset($multiSchool[11]) ? $multiSchool[11]->field_value : 0;
				
		$this->db->where("main_location", 0);
		$allSchoolContacts = $this->query_model->getbyTable("tblcontact");	

		$multi_about_us = $this->query_model->multi_about_us();
				
		$pages = array();
		$add_url = base_url();
		if($multiLocation[0]->field_value == 1 && $multiSchool == 0 && $multi_about_us == 1){
			
			foreach($allLocations as $allLocation){
				$about_url = $about_slug->slug.'/'.$allLocation->slug;
				$pages[$add_url.$about_url] = $about_slug->page_label.'- '.$allLocation->slug;
			}
		} else{
				$about_url = $about_slug->slug.'/'.strtolower(str_replace(' ','-',$mainLocation[0]->city));
				$pages[$add_url.$about_url] = $about_slug->page_label;
		}
		
		$pages[$add_url.'products'] = 'Shop';
		
		$program_nav = $this->query_model->getCategory("programs");
			if(!empty($program_nav)){
				$col = 1;
					foreach($program_nav as $nav_item_prog){
					$this->db->where('published',1);
					$query_subcat=$this->db->query("select `id` from tblprogram where category=".$nav_item_prog->cat_id."");
									$query_subcat=$query_subcat->result();
									
									$cat_name=str_replace(" ",'-',trim($nav_item_prog->cat_name));
									
									
									$published = 1;
									$query_sub = $this->query_model->getbySpecificRecord("tblprogram", "category", $nav_item_prog->cat_id,$published);
									
									if(isset($query_sub) && !empty($query_sub)) {
									$category_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug;
									$pages[$add_url.$category_url] = '<b>'.$nav_item_prog->cat_name.' - <span class="form-module-span-text">Main Cateogry </span></b>';
									
									foreach($query_sub as $subnav_item_prog){						
											$subcat_name=str_replace(" ",'-',trim($subnav_item_prog->program)); 
													  
													$program_page_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug.'/'.$subnav_item_prog->program_slug;
													$pages[$add_url.$program_page_url] = $subnav_item_prog->buttonName;
											 }
											 
									}
							$col++; 
						}
		
					}
					
		
		
		if($multiLocation[0]->field_value == 1 && $multiSchool == 1){
			foreach($allSchoolContacts as $allLocation){
				$school_url = $school_slug->slug.'/'.$allLocation->slug;
				$pages[$add_url.$school_url] = $school_slug->page_label.'- '.$allLocation->name;
			}
		}
		
		
		if($multiLocation[0]->field_value == 1 && $multiSchool == 0){
			foreach($allLocations as $allLocation){
				$contact_url = $contact_slug->slug.'/'.$allLocation->slug;
				$pages[$add_url.$contact_url] = $contact_slug->page_label.'- '.$allLocation->slug;
			}
		} else{
				$contact_url = $contact_slug->slug;
				$pages[$add_url.$contact_url] = $contact_slug->page_label;
		}
		
		$pages[$add_url.$start_trial_slug->slug] = $start_trial_slug->page_label;
		
		$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
		$isUniqueSpecialOffer = $this->query_model->isUniqueSpecialOffer();
		$this->db->order_by('pos', 'asc');
		$this->db->where("published", 1);
		$this->db->where("hide_from_trial_page", 0);
		if($isUniqueSpecialOffer == 1){
			$this->db->where("type", "trial_offer");
		}
		$trial_categories = $this->query_model->getbyTable("$tbl_onlinespecial_categories");
		if(!empty($trial_categories)){
			foreach($trial_categories as $trial_category){
				$trial_category_url = $add_url.$start_trial_slug->slug.'/'.$trial_category->slug;
				$pages[$trial_category_url] = $start_trial_slug->page_label.' ~ '.$trial_category->name;
			}
		}
		
		
		
		$this->db->select(array('id','product_title','slug'));
		$all_dojocart = $this->query_model->getBySpecific("tbl_dojocarts",'published',1);
		if(!empty($all_dojocart)){
			foreach ($all_dojocart as $dojocart_list){
				
				$dojocart_pages_url = 'promo/'.$dojocart_list->slug;
				$pages[$add_url.$dojocart_pages_url] = 'Dojocart- '.$dojocart_list->product_title;
			}
		}
		
		/*$program_nav = $this->query_model->getCategory("programs");
			if(!empty($program_nav)){
				$col = 1;
					foreach($program_nav as $nav_item_prog){
					
					$query_subcat=$this->db->query("select `id` from tblprogram where category=".$nav_item_prog->cat_id."");
									$query_subcat=$query_subcat->result();
									
									$cat_name=str_replace(" ",'-',trim($nav_item_prog->cat_name));
									
									
									$published = 1;
									$query_sub = $this->query_model->getbySpecificRecord("tblprogram", "category", $nav_item_prog->cat_id,$published);
									
									if(isset($query_sub) && !empty($query_sub)) {
									$category_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug;
									$pages[base_url().$category_url] = '<b>'.$nav_item_prog->cat_name.'</b>';
									
									foreach($query_sub as $subnav_item_prog){						
											$subcat_name=str_replace(" ",'-',trim($subnav_item_prog->program)); 
											
											if($subnav_item_prog->landing_checkbox == 1){ 
													$program_url = '';
														if(!empty($subnav_item_prog->landing_program)){
															$program_url = $subnav_item_prog->landing_program;
														}else{
															$program_url = base_url().$subnav_item_prog->landing_page_url;
														}
														
															$program_page_url = $program_url;
															$pages[$program_page_url] = $subnav_item_prog->buttonName;
														
													 } elseif($subnav_item_prog->stand_alone_page == 1){ 
													 		$program_page_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug.'/'.$subnav_item_prog->program_slug;
															$pages[base_url().$program_page_url] = $subnav_item_prog->buttonName;
													  }
											 }
											 
									}
							$col++; 
						}
		
					} */
					
	//	echo '<pre>'; print_r($pages); die;
		return $pages;
		
}


function checkStudentPassword($table,$password,$location_id = null){
		$where = '(password="'.$password.'" or univeral_password = "'.$password.'")';
		
		//$where = '(password="'.$password.'" and id = "'.$location_id.'")';
		$this->db->where($where);
		return $this->db->get($table)->result();	
}

	
	
	
public  function getAllPagesForAddCode(){
		
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		
		$allLocations = $this->query_model->getbyTable("tblcontact");
		
		$mainLocation = $this->query_model->getMainLocation("tblcontact");
		
		$about_slug = $this->query_model->getbySpecific('tblmeta', 'id', 21);
		$about_slug = $about_slug[0];
		
		$contact_slug = $this->query_model->getbySpecific('tblmeta', 'id', 38);
		$contact_slug = $contact_slug[0];
		
		$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
		$program_slug = $program_slug[0];
		
		$start_trial_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$start_trial_slug = $start_trial_slug[0];
                
        $events_slug = $this->query_model->getbySpecific('tblmeta', 'id', 27);
		$events_slug = $events_slug[0];
                
        $student_section_slug = $this->query_model->getbySpecific('tblmeta', 'id', 47);
		$student_section_slug = $student_section_slug[0];
		
		$trial_offer_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$trial_offer_slug = $trial_offer_slug[0];
		
		$school_slug = $this->query_model->getbySpecific('tblmeta', 'id', 51);
		$school_slug = $school_slug[0];
		
		$multiSchool = $this->query_model->getbyTable("tblconfigcalendar");
		$multiSchool = isset($multiSchool[11]) ? $multiSchool[11]->field_value : 0;
		
		$this->db->where("main_location", 0);
		$allSchoolContacts = $this->query_model->getbyTable("tblcontact");
		
		$multi_about_us = $this->query_model->multi_about_us();
		
		//echo '<pre>'; print_r($student_section_slug); die;
		$pages = array();
		
		$add_url = '/';
		$pages[$add_url] = 'Home';
                
                
                
		if($multiLocation[0]->field_value == 1 && $multiSchool == 0 && $multi_about_us == 1){
			foreach($allLocations as $allLocation){
				$about_url = $about_slug->slug.'/'.$allLocation->slug;
				$pages[$add_url.$about_url] = $about_slug->page_label.'- '.$allLocation->slug;
			}
		} else{
				$about_url = $about_slug->slug.'/'.strtolower(str_replace(' ','-',$mainLocation[0]->city));
				$pages[$add_url.$about_url] = $about_slug->page_label;
		}
		
		
		if($multiLocation[0]->field_value == 1 && $multiSchool == 1){
			foreach($allSchoolContacts as $allLocation){
				$school_url = $school_slug->slug.'/'.$allLocation->slug;
				$pages[$add_url.$school_url] = $school_slug->page_label.'- '.$allLocation->name;
			}
		}
		
		$pages[$add_url.$start_trial_slug->slug] = $start_trial_slug->page_label;
				
				$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
				$isUniqueSpecialOffer = $this->query_model->isUniqueSpecialOffer();
				$this->db->order_by('pos', 'asc');
				$this->db->where("published", 1);
				if($isUniqueSpecialOffer == 1){
					$this->db->where("type", "trial_offer");
				}
				$trial_categories = $this->query_model->getbyTable("$tbl_onlinespecial_categories");
				if(!empty($trial_categories)){
					foreach($trial_categories as $trial_category){
						$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
						$this->db->order_by('pos', 'asc');
						$this->db->where("display_trial", 1);
						$trial_offers = $this->query_model->getBySpecific("$tblspecialoffer",'cat_id',$trial_category->id);
						
						$trial_cat_page_url = $start_trial_slug->slug.'/'.$trial_category->slug;
						$pages[$add_url.$trial_cat_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name;
						
						//echo '<pre>trial_offers'; print_r($trial_offers); die;
						if(!empty($trial_offers)){
							foreach($trial_offers as $trial_offer){
								if($trial_offer->trial == 1){
									$payment = $this->query_model->getByTable('tbl_payments');
									if(!empty($payment)){
										
										if($payment[0]->authorize_net_payment == 1 || $payment[0]->braintree_payment == 1 || $payment[0]->stripe_payment == 1 || $payment[0]->stripe_ideal_payment == 1 || $payment[0]->paypal_payment == 1 || $payment[0]->gocardless_payment == 1){
											$authorized_payment_page_url = $start_trial_slug->slug.'/'.$trial_category->slug.'/Paid-'.$trial_offer->id.'/thank-you';
											
											$pages[$add_url.$authorized_payment_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') PAID Thankyou Page';
										}
										
										
									}
								}else{
									
									$free_trial_page_url = $start_trial_slug->slug.'/'.$trial_category->slug.'/Free-'.$trial_offer->id.'/thank-you';
									$pages[$add_url.$free_trial_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') FREE Thankyou Page';
								}
							}
						}
						
						
						
						
					}
					
					
					foreach($trial_categories as $trial_category){
						$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
						$this->db->order_by('pos', 'asc');
						$this->db->where("display_trial", 1);
						$this->db->where("upsale", 1);
						$trialOffers = $this->query_model->getbySpecific("$tblspecialoffer", 'cat_id', $trial_category->id);
						
					if(!empty($trialOffers)){
						foreach($trialOffers as $trialOffer){
							
							$payment = $this->query_model->getByTable('tbl_payments');
							if(!empty($payment)){
								if($payment[0]->authorize_net_payment == 1 || $payment[0]->braintree_payment == 1 || $payment[0]->stripe_payment == 1 || $payment[0]->stripe_ideal_payment == 1 || $payment[0]->paypal_payment == 1 || $payment[0]->gocardless_payment == 1){
									
									$tbl_onlinespecial_upsales = $this->query_model->getTrialOffersUpsellsTableName();
									$upsellDetail = $this->query_model->getbySpecific("$tbl_onlinespecial_upsales",'trial_offer_id',$trialOffer->id);
								
									if(!empty($upsellDetail)){
										$upsell_payment_page_url = $start_trial_slug->slug.'/'.$trial_category->slug.'/Trial-'.$trialOffer->id.'/Upsell/thank-you';
											
										$pages[$add_url.$upsell_payment_page_url] = 'Trial Offer- '.$trial_category->name.' ~ '.$this->query_model->getMetaDescReplace($trialOffer->offer_title).'<br> Upsell: '.$this->query_model->getMetaDescReplace($upsellDetail[0]->up_title);
									}
									
								}
							}
								
							}
						}
					}
					
				}
		
		
		$program_nav = $this->query_model->getCategory("programs");
			if(!empty($program_nav)){
				$col = 1;
					foreach($program_nav as $nav_item_prog){
					$this->db->where('published',1);
					$query_subcat=$this->db->query("select `id` from tblprogram where category=".$nav_item_prog->cat_id."");
									$query_subcat=$query_subcat->result();
									
									$cat_name=str_replace(" ",'-',trim($nav_item_prog->cat_name));
									
									
									$published = 1;
									$this->db->select(array('program_slug','buttonName','program','button1_redirection_type','button2_redirection_type','program_type','redirection_type'));
									$query_sub = $this->query_model->getbySpecificRecord("tblprogram", "category", $nav_item_prog->cat_id,$published);
									
									if(isset($query_sub) && !empty($query_sub)) {
									$category_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug;
									$pages[$add_url.$category_url] = '<b>'.$nav_item_prog->cat_name.'</b>';
									if($nav_item_prog->redirection_type == "thankyou_page"){
										$category_thankyou_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug.'/thank-you';
										$pages[$add_url.$category_thankyou_url] = '<b>'.$nav_item_prog->cat_name.' - Thankyou Page</b>';	
									}
									
									foreach($query_sub as $subnav_item_prog){						
											$subcat_name=str_replace(" ",'-',trim($subnav_item_prog->program)); 
											
										//echo '<pre>subnav_item_prog'; print_R($subnav_item_prog); die;
													  $program_page_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug.'/'.$subnav_item_prog->program_slug;
													$pages[$add_url.$program_page_url] = $subnav_item_prog->buttonName;
												
											$program_thankyou_page_show = 0;
											if($subnav_item_prog->program_type == "program_page"){
												if($subnav_item_prog->redirection_type == "thankyou_page"){
													$program_thankyou_page_show = 1;
												}
											}else{
												if($subnav_item_prog->button1_redirection_type == "thankyou_page" || $subnav_item_prog->button2_redirection_type == "thankyou_page"){
													$program_thankyou_page_show = 1;
												}
											}
											
										if($program_thankyou_page_show == 1){
											$program_thankyou_page_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug.'/'.$subnav_item_prog->program_slug.'/thank-you';
											$pages[$add_url.$program_thankyou_page_url] = $subnav_item_prog->buttonName.' - Thankyou Page';
										}											
											
													
											 }
											 
									}
							$col++; 
						}
		
					}
		
		
		if($multiLocation[0]->field_value == 1  && $multiSchool == 0){
			foreach($allLocations as $allLocation){
				$contact_url = $contact_slug->slug.'/'.$allLocation->slug;
				$contact_thankyou_url = $contact_slug->slug.'/thank-you/'.$allLocation->slug;
				$pages[$add_url.$contact_url] = $contact_slug->page_label.'- '.$allLocation->name;
				$pages[$add_url.$contact_thankyou_url] = $contact_slug->page_label.' Thankyou Page - '.$allLocation->name;
			}
		} else{
				$contact_url = $contact_slug->slug;
				$pages[$add_url.$contact_url] = $contact_slug->page_label;
				foreach($allLocations as $allLocation){
					$contact_thankyou_url = $contact_slug->slug.'/thank-you/'.$allLocation->slug;
					$pages[$add_url.$contact_thankyou_url] = $contact_slug->page_label.' Thankyou Page - '.$allLocation->name;
				}
				
		}			
        
				     
				/*$contact_thanku_page_url = $contact_slug->page.'/send';
				$pages[$add_url.$contact_thanku_page_url] = 'Contact Thank you page';*/
				
				$student_section_thanku_page_url = $contact_slug->page.'/student_send_contact';
				$pages[$add_url.$student_section_thanku_page_url] = 'Student Section Thank you page';
				
				$free_tiral_thanku_page_url = 'starttrialsent?status=suc&mode=free';
				$pages[$add_url.$free_tiral_thanku_page_url] = 'Free Trial Thank you page';



				$paymentDetail = $this->query_model->getbySpecific('tbl_payments','id',1); 
        
				$this->db->where("published", 1);
				$all_dojocart = $this->query_model->getbyTable("tbl_dojocarts");
					foreach ($all_dojocart as $dojocart_list){

						if($paymentDetail[0]->authorize_net_payment == 1 || $paymentDetail[0]->braintree_payment == 1  || $paymentDetail[0]->stripe_payment == 1  || $paymentDetail[0]->stripe_ideal_payment == 1    || $paymentDetail[0]->paypal_payment == 1  || $paymentDetail[0]->gocardless_payment == 1  ){
				          if (!empty($dojocart_list->payment_type && $dojocart_list->payment_type == 'paid') ) {
				                if( !empty($paymentDetail[0]->authorize_net_payment) && $paymentDetail[0]->authorize_net_payment == 1 ){
				                  $action_value = 'dojocartpayment/authorized_payment_gateway/';
				                }

				                if( !empty($paymentDetail[0]->braintree_payment) && $paymentDetail[0]->braintree_payment == 1 ){
				                  $action_value = 'dojocartpayment/brainTreePaymentGateway/';
				                }
								
								if( !empty($paymentDetail[0]->stripe_payment) && $paymentDetail[0]->stripe_payment == 1 ){
				                  $action_value = 'dojocartpayment/stripe_payment_gateway/';
				                }
								
								if( !empty($paymentDetail[0]->stripe_ideal_payment) && $paymentDetail[0]->stripe_ideal_payment == 1 ){
				                  $action_value = 'dojocartpayment/stripe_ideal_payment_gateway/';
				                }
								
								if( !empty($paymentDetail[0]->paypal_payment) && $paymentDetail[0]->paypal_payment == 1 ){
				                  $action_value = 'dojocartpayment/paypal_payment_gateway/';
				                }
								
								if( !empty($paymentDetail[0]->gocardless_payment) && $paymentDetail[0]->gocardless_payment == 1 ){
				                  $action_value = 'dojocartpayment/gocardless_payment_gateway/';
				                }
								
								
				            }else{
				                $action_value = 'dojocartpayment/buyspecial/';
				              }
				      }
				        else{
				          $action_value = 'dojocartpayment/buyspecial/';
				        }


						$dojocart_pages_url = 'promo/'.$dojocart_list->slug;
						$pages[$add_url.$dojocart_pages_url] = 'Dojocart- '.$dojocart_list->product_title;

						/*$dojocart_payment_thanku_page_url = $action_value.$dojocart_list->id;
						$pages[$add_url.$dojocart_payment_thanku_page_url] = 'Dojocart Thank You Page- '.$dojocart_list->product_title;*/
						
						$dojocart_payment_thanku_page_url = 'promo/thank-you/'.$dojocart_list->slug;
						$pages[$add_url.$dojocart_payment_thanku_page_url] = 'Dojocart Thankyou Page- '.$dojocart_list->product_title;
					}
					
				
				/*$authorized_payment_thanku_page_url = 'payment/authorized_payment_gateway';
				$pages[$add_url.$authorized_payment_thanku_page_url] = 'Authorized Payment Thank you page';
				
				$braintree_payment_thanku_page_url = 'payment/brainTreePaymentGateway';
				$pages[$add_url.$braintree_payment_thanku_page_url] = 'BrainTree Payment Thank you page';*/
				
				
                $student_section_news_url = $student_section_slug->slug.'/news';
                $student_section_videos_albums_url = $student_section_slug->slug.'/videos_albums';
                $student_section_videos_url = $student_section_slug->slug.'/videos';
                $student_section_downloads_url = $student_section_slug->slug.'/downloads';
                $student_section_contact_url = $student_section_slug->slug.'/contact';
                $student_section_contact_thankyou_url = $student_section_slug->slug.'/thankyou';
                $student_section_events_url = $events_slug->slug;
                $student_section_referral_rewards_url = $student_section_slug->slug.'/referral_rewards';
                  
                $pages['ALL_Student_Section'] = 'ALL Studentsection';
                $pages[$add_url.$student_section_slug->slug] = 'Studentsection Home';
                $pages[$add_url.$student_section_news_url] = 'Studentsection News';
                $pages[$add_url.$student_section_videos_albums_url] = 'Studentsection Video Album';
                $pages[$add_url.$student_section_videos_url] = 'Studentsection Videos';
                $pages[$add_url.$student_section_downloads_url] = 'Studentsection Download';
                $pages[$add_url.$student_section_events_url] = 'Studentsection Calender';
                $pages[$add_url.$student_section_referral_rewards_url] = 'Studentsection Referral Rewards';
                $pages[$add_url.$student_section_contact_url] = 'Studentsection Contact';
                $pages[$add_url.$student_section_contact_thankyou_url] = 'Studentsection Contact Thankyou Page';
				
				
                
		$blogs_slug = $this->query_model->getbySpecific('tblmeta', 'id', 48);
		$blogs_slug = $blogs_slug[0];
		
		
		$pages[$add_url.$blogs_slug->slug] = $blogs_slug->page_label;
		
		$this->db->order_by("timestamp", "desc"); 
		$blogsLists = $this->query_model->getbySpecific('tblblogs', 'published',1);
		
		foreach($blogsLists as $blogs_list){
			$blog_post_url = $blogs_slug->slug.'/'.$blogs_list->slug;
			$pages[$add_url.$blog_post_url] = $blogs_list->title;
		}			
		//echo '<pre>'; print_r($pages); die;
		return $pages;
}



public function saveWebLeadsOnRainMark($data, $active_rainmaker_tags = null){
		//echo '<pre>data'; print_r($data); die;
		$rainmaker_result = $this->query_model->getbyTable("tblrainmaker");
		
		if($rainmaker_result[0]->multi_rainmaker_check == 1){
				$location_detail = $this->query_model->getLocationIdForRainMarker($data);
			//	$rain_mark = $this->query_model->getbySpecific('tblcontact','id',$data['location_id']);
		}else{
				$location_detail = $rainmaker_result;
		}
		
		
		if(!empty($rainmaker_result)){
			if($rainmaker_result[0]->type == 1 && !empty($location_detail[0]->s_id) && !empty($location_detail[0]->api_key)){
				//echo 'hello===>'.$location_detail[0]->s_id; 
				$RM_SID = trim($location_detail[0]->s_id);
				$RM_APIKEY = trim($location_detail[0]->api_key);
				
				// set form all values in a format way
				$formData = $this->setFormDataValueInFormat($data);
						
				$RM_ACTION = "addWebLead";
				
				$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
				$first_name = 'N/A';
				$last_name = 'N/A';
				if(!empty($full_name)){
					$user_full_name = explode(' ',$full_name);
					$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
					
					if(!empty($user_full_name)){
						unset($user_full_name[0]);
					}
					$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
				}
				
				$RM_FNAME = urlencode($first_name);
				$RM_LNAME = urlencode($last_name);
				
				/*if(isset($data['form_email_2'])){
					$RM_EMAIL = $data['form_email_2'];
				}else{
					$RM_EMAIL = $data['email'];
				} */
				$RM_EMAIL = $formData['email'];
				$RM_MOBILE = urlencode($formData['phone']);
				
				//echo $RM_SID.'====>'.$RM_APIKEY;
				
				
				
				
				$RM_INTERESTS = isset($formData['program']) ? $formData['program'] : '';
				/*if(isset($data['program']) && !empty($data['program'])){
					$program_detail = $this->query_model->getbyId("tblprogram", $data['program']);
					if(!empty($program_detail)){
						$RM_INTERESTS = urlencode($program_detail[0]->program);
						//$RM_INTERESTS = str_replace('%27',"'",$RM_INTERESTS);
					}
					
				}*/
				//$data['category_name']===>$data['program_name'];
				
				$RM_LOCATION = isset($formData['location']) ? $formData['location'] : '';
				/*if(isset($data['school_interest']) && !empty($data['school_interest'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','id',$data['school_interest']);
					$RM_LOCATION = urlencode($location_detail[0]->name);
				}
				
				if(isset($data['location_id']) && !empty($data['location_id'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','id',$data['location_id']);
					$RM_LOCATION = urlencode($location_detail[0]->name);
				}
				
				if(isset($data['school']) && !empty($data['school'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','name',$data['school']);
					$RM_LOCATION = urlencode($location_detail[0]->name);
				}*/
				
				$RM_COMMENTS = '';
				if(isset($formData['message']) && !empty($formData['message'])){
					$RM_COMMENTS = urlencode($formData['message']);
				}elseif(isset($formData['program']) && !empty($formData['program'])){
					//$postURL .= "&comments=" . $RM_INTERESTS;
					$RM_COMMENTS = urlencode('Program Of Interest - '.$RM_INTERESTS);
				}elseif(isset($formData['category_name']) && !empty($formData['category_name'])){
					//$postURL .= "&comments=" . $data['category_name'];
					$RM_COMMENTS = urlencode('Category Of Interest - '.$formData['category_name']);
				}elseif(isset($formData['program_name']) && !empty($formData['program_name'])){
					//$postURL .= "&comments=" . $data['program_name'];
					$RM_COMMENTS = urlencode('Program Of Interest - '.$formData['program_name']);
				}
				
				
				$tags = $this->query_model->formModuleTagsInSerializeForApis($active_rainmaker_tags);
				if(!empty($tags)){
					$tags = urlencode($tags);
				}
				
				
				$RM_URL = "https://addmembers.com/RainMaker/api/?";
					
				$postURL = $RM_URL . "action=" . $RM_ACTION . "&SID=" . $RM_SID . "&apikey=" . $RM_APIKEY . "&fname=" . $RM_FNAME;
					$postURL .= "&lname=" . $RM_LNAME . "&email=" . $RM_EMAIL . "&mobile=" . $RM_MOBILE;
					$postURL .= "&comments=" . $RM_COMMENTS;
					$postURL .= "&tags=" . $tags;
				
				//echo '<pre>POST'; print_R($formData);
				//echo $postURL; die;
				$result = $this->query_model->get_rainmark_data($postURL);
				//echo '<prE>result'; print_r($result); die;
				return $result;
				
			}
		}
}



public function saveWebLeadsOnMindbody($data){
		
		$mindbody_result = $this->query_model->getbyTable("tbl_mindbody");
		
		$mindBodyApi = array();
		
		if(!empty($mindbody_result)){
			
			$mindBodyApi['type'] = $mindbody_result[0]->type;
			$mindBodyApi['multi_mindbody_check'] = $mindbody_result[0]->multi_mindbody_check;
			
			if($mindbody_result[0]->multi_mindbody_check == 1){
				$location_detail = $this->query_model->getLocationIdForRainMarker($data);
				
				$mindBodyApi['api_key'] = (isset($location_detail[0]->mindbody_api_key) && !empty($location_detail[0]->mindbody_api_key)) ? $location_detail[0]->mindbody_api_key : '';
				$mindBodyApi['site_id'] = (isset($location_detail[0]->mindbody_site_id) && !empty($location_detail[0]->mindbody_site_id)) ? $location_detail[0]->mindbody_site_id : '';
			}else{
					$location_detail = $mindbody_result;
					
					$mindBodyApi['api_key'] = (isset($mindbody_result[0]->api_key) && !empty($mindbody_result[0]->api_key)) ? $mindbody_result[0]->api_key : '';
					$mindBodyApi['site_id'] = (isset($mindbody_result[0]->site_id) && !empty($mindbody_result[0]->site_id)) ? $mindbody_result[0]->site_id : '';
			}
		}
		
		
		
		if(!empty($mindbody_result)){
			if($mindBodyApi['type'] == 1 && !empty($mindBodyApi['api_key']) && !empty($mindBodyApi['site_id'])){
				
				$formData = $this->setFormDataValueInFormat($data);
				
				$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
				$first_name = 'N/A';
				$last_name = 'N/A';
				if(!empty($full_name)){
					$user_full_name = explode(' ',$full_name);
					$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
					
					if(!empty($user_full_name)){
						unset($user_full_name[0]);
					}
					$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
				}
				//$first_name = "dev d";
				$postData['FirstName'] = $first_name;
				$postData['LastName'] = $last_name;
				$postData['Email'] = $formData['email'];
				$postData['WorkPhone'] = isset($formData['phone']) ? $formData['phone'] : '99999999';
				$postData['MobilePhone'] = isset($formData['phone']) ? $formData['phone'] : '99999999';
				$postData['State'] = 'N/A';
				$postData['AddressLine1'] = 'N/A';
				$postData['City'] = 'N/A';
				$postData['PostalCode'] = 'N/A';
				$postData['BirthDate'] = '1997-01-01';
				$postData['ReferredBy'] = 'Website Dojo';
				$postData['IsProspect'] = true;
				$postData['Notes'] = (isset($formData['program']) && !empty($formData['program'])) ? $formData['program'] : '';
				if(empty($postData['Notes']) && isset($formData['message']) && !empty($formData['message'])){
					$postData['Notes'] = $formData['message'];
				}
				
				$data_string = json_encode($postData);
				//$data_string = '['.$data_string.']';
				//echo $data_string; die;		
				$curl = curl_init();

					curl_setopt_array($curl, array(
					  CURLOPT_URL => 'https://api.mindbodyonline.com/public/v6/client/addclient',
					  CURLOPT_RETURNTRANSFER => true,
					  CURLOPT_ENCODING => '',
					  CURLOPT_MAXREDIRS => 10,
					  CURLOPT_TIMEOUT => 0,
					  CURLOPT_FOLLOWLOCATION => true,
					  CURLOPT_SSL_VERIFYHOST => FALSE,
					  CURLOPT_SSL_VERIFYPEER => FALSE,
					  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					  CURLOPT_CUSTOMREQUEST => 'POST',
					  CURLOPT_POSTFIELDS => $data_string,
					  CURLOPT_HTTPHEADER => array(
						'Content-Type: application/json',
						'API-Key: '.$mindBodyApi['api_key'],
						'SiteId: '.$mindBodyApi['site_id']
					  ),
					));

					$response = curl_exec($curl);

					curl_close($curl);
					
				if(!empty($response)){
					$response = json_decode($response);
				}
				//echo '<pre>response'; print_r($response);
				//echo '<pre>postData'; print_r($postData); die;
			}
		}
}

public function saveWebLeadsOnKickSite($data){

		//echo '<pre>old data'; print_R($data); die;
		// set form all values in a format way
		$formData = $this->setFormDataValueInFormat($data);
		
		$kicksite_result = $this->query_model->getbyTable("tbl_kicksite");

		if (!empty($kicksite_result)) {	
			if($kicksite_result[0]->multi_kicksite_check == 1){

					$location_detail = $this->query_model->getLocationIdForKickSite($data);
			}else{

					$location_detail = $kicksite_result;
			}
		}
		
		$comments = '';
		if(isset($formData['message']) && !empty($formData['message'])){
			$comments = $formData['message'];
		}elseif(isset($formData['program']) && !empty($formData['program'])){
			$comments = $formData['program'];
		}elseif(isset($formData['category_name']) && !empty($formData['category_name'])){
			$comments = $this->query_model->getStaticTextTranslation('category_interest').' - '.$formData['category_name'];
		}elseif(isset($formData['program_name']) && !empty($formData['program_name'])){
			$comments = $this->query_model->getStaticTextTranslation('program_interest').' - '.$formData['program_name'];
		}
		

		//$PROGRAM_INTERESTS = isset($formData['program']) ? $formData['program'] : '';
		
		
		if(!empty($kicksite_result)){

			if($kicksite_result[0]->type == 1 && !empty($location_detail[0]->ks_url) && !empty($location_detail[0]->ks_client_id) && !empty($location_detail[0]->ks_client_secret)){

				$ks_url = trim($location_detail[0]->ks_url);
				$ks_token = trim($location_detail[0]->ks_token);
				$ks_client_id = trim($location_detail[0]->ks_client_id);
				$ks_client_secret = trim($location_detail[0]->ks_client_secret);
				
				//echo $ks_url.'===>'.$ks_client_id.'===>'.$ks_client_secret; die;
				
				$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
				$first_name = 'Website Dojo';
				$last_name = 'Leads';
				if(!empty($full_name)){
					$user_full_name = explode(' ',$full_name);
					$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
					
					if(!empty($user_full_name)){
						unset($user_full_name[0]);
					}
					$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
				}
				
				$ks_fname = $first_name;
				$ks_lname = $last_name;
				$ks_email = $formData['email'];
				
				

				$ks_mobile = (isset($formData['phone']) && !empty($formData['phone'])) ? str_replace(' ','',$formData['phone']) : '';

				$address1 = isset($data['address'])? $data['address'] : '';

				$address2 = isset($data['address_line2'])? $data['address_line2'] : '';

				$city = isset($data['city'])? $data['city'] : '';

				$state = isset($data['state'])? $data['state'] : '';

				$zip = isset($data['zip'])? $data['zip'] : '';

			
				$curl = curl_init();
				
				curl_setopt_array($curl, array(
				  CURLOPT_URL => $location_detail[0]->ks_url.'/oauth/token',
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => '',
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 0,
				  CURLOPT_FOLLOWLOCATION => true,
				  CURLOPT_SSL_VERIFYHOST => false,
				  CURLOPT_SSL_VERIFYPEER => false,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => 'POST',
				  CURLOPT_POSTFIELDS => array('grant_type' => 'client_credentials','client_id' => $location_detail[0]->ks_client_id,'client_secret' => $location_detail[0]->ks_client_secret),
				));

				$response = curl_exec($curl);

				curl_close($curl);
				//echo '<pre>response'; print_r($response); die;
				if(!empty($response)){
					
					$response = json_decode($response, true);
					if(isset($response['access_token']) && !empty($response['access_token'])){
						$access_token = $response['access_token'];
						
						$requestData = array();
						$requestData['prospect']['first_name'] = $ks_fname;
						$requestData['prospect']['last_name'] = $ks_lname;
						$requestData['prospect']['phone'] = $ks_mobile;
						$requestData['prospect']['email'] = $ks_email;
						$requestData['prospect']['comments'] = $comments;
						
						$request_data_json =  json_encode($requestData); 
						
						
						$curl = curl_init();
						curl_setopt_array($curl, array(
						  CURLOPT_URL => $location_detail[0]->ks_url.'/v1/prospects',
						  CURLOPT_RETURNTRANSFER => true,
						  CURLOPT_ENCODING => '',
						  CURLOPT_MAXREDIRS => 10,
						  CURLOPT_TIMEOUT => 0,
						  CURLOPT_FOLLOWLOCATION => true,
						  CURLOPT_SSL_VERIFYHOST => false,
						  CURLOPT_SSL_VERIFYPEER => false,
						  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
						  CURLOPT_CUSTOMREQUEST => 'POST',
						  CURLOPT_POSTFIELDS =>$request_data_json,
						  CURLOPT_HTTPHEADER => array(
							'Authorization: Bearer '.$access_token,
							'Content-Type: application/json'
						  ),
						));
						
						$response = curl_exec($curl);

						curl_close($curl);
						//echo $response; die;
						
					}
				}
				
			


				}
			}

		//die('passssssss');
}



public function saveWebLeadsOnKickSite_OldFunctionality($data){

		//echo '<pre>old data'; print_R($data); 
		// set form all values in a format way
		$formData = $this->setFormDataValueInFormat($data);
		
		//echo '<pre>new data'; print_R($data); die;
		$kicksite_result = $this->query_model->getbyTable("tbl_kicksite");

		if (!empty($kicksite_result)) {	
			if($kicksite_result[0]->multi_kicksite_check == 1){

					$location_detail = $this->query_model->getLocationIdForKickSite($data);
			}else{

					$location_detail = $kicksite_result;
			}
		}
		
		

		$PROGRAM_INTERESTS = isset($formData['program']) ? $formData['program'] : '';
		/*if(isset($data['program']) && !empty($data['program'])){
			$program_detail = $this->query_model->getbyId("tblprogram", $data['program']);
			if(!empty($program_detail)){
				$PROGRAM_INTERESTS = $program_detail[0]->program;
				
			}
			
		}*/
		//echo $PROGRAM_INTERESTS;
		//echo '<pre>formData'; print_r($formData); die;
		//echo '<pre>location_detail'; print_r($location_detail); die;
		if(!empty($kicksite_result)){

			if($kicksite_result[0]->type == 1 && !empty($location_detail[0]->ks_url) && !empty($location_detail[0]->ks_token)){

				$ks_url = trim($location_detail[0]->ks_url);
				$ks_token = trim($location_detail[0]->ks_token);
				//echo $ks_token; die;
				
				$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
				$first_name = 'Website Dojo';
				$last_name = 'Leads';
				if(!empty($full_name)){
					$user_full_name = explode(' ',$full_name);
					$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
					
					if(!empty($user_full_name)){
						unset($user_full_name[0]);
					}
					$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
				}
				
				$ks_fname = $first_name;
				$ks_lname = $last_name;
				$ks_email = $formData['email'];
				
				

				$ks_mobile = (isset($formData['phone']) && !empty($formData['phone'])) ? str_replace(' ','',$formData['phone']) : '';

				$address1 = isset($data['address'])? $data['address'] : '';

				$address2 = isset($data['address_line2'])? $data['address_line2'] : '';

				$city = isset($data['city'])? $data['city'] : '';

				$state = isset($data['state'])? $data['state'] : '';

				$zip = isset($data['zip'])? $data['zip'] : '';

			
			if(!empty($ks_fname)){
				/*$data = array(
					"token" => $ks_token, 
					"first_name" => $ks_fname, 
					"last_name" => $ks_lname,
					 //"academy" => $PROGRAM_INTERESTS,
					 //"extra_info" => $PROGRAM_INTERESTS, 
					 "email" => $ks_email, 
					 "phone" => $ks_mobile,
					 "comments" => $PROGRAM_INTERESTS,
					 "address" => array(
						 	"street" => $address1, 
						 	"street2" => $address2,
						 	"city" => $city,
						 	"state" => $state,
						 	"zip" => $zip
					 	)
					 );*/
					 
					
			}else{
				/*$ks_fname = 'Null';
				$data = array(
					"token" => $ks_token, 
					"first_name" => $ks_fname, 
					 "email" => $ks_email,
					 "comments" => $PROGRAM_INTERESTS,
					 );*/
					 
				
			}
			
			$data = array(
					//'k_2f4a1fe8879efb771a214d55c2a7c49e4cb657a0_3389' => '',
					'token' => $ks_token,
					'bizbuilder_form_order' => array(
							'bizbuilder_form_order_items_attributes'=> array(
								'0' => array(
									'person_attributes' => array(
										'first_name'=>$ks_fname,
										'last_name'=>$ks_lname,
										'contact_info_attributes'=> array(
												'email_addresses_attributes' => array(
													'address' =>$ks_email
													),
												'phone_numbers_attributes' => array(
													'number' =>$ks_mobile
													)
												),
										)
									)
								)
							),
					'commit' => 'Submit'
					 );
				
			
				
				//$data_string = json_encode($data);
				
				$data_string = urldecode(http_build_query($data));
				
				$ch = curl_init($ks_url);                                                                     
				curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");                                                                     
				curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);                                                                  
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      
				curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);                                                                      
				curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);                                                                      
				/*curl_setopt($ch, CURLOPT_HTTPHEADER, array(                                                                          
				    'Content-Type: application/json',                                                                                
				    'Content-Length: ' . strlen($data_string))                                                                       
				);  */
				curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-type: multipart/form-data"));				
				                                                                                                                     
				$result = curl_exec($ch);
				$err = curl_error($ch);

				curl_close($ch);
				//echo '<pre>'; print_r($result); die;


				}
			}


}

public function Check_KickSiteOn(){
	$kicksite = $this->query_model->getbyTable("tbl_kicksite");
		if(!empty($kicksite)){
			$check_type = $kicksite[0]->type;
		}else{
			$check_type = 0;
		}
	
	return $check_type;

	}


public function get_rainmark_data($url){
		//echo $url; die;
		$ch = curl_init();
		$timeout = 5;
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
		$data = curl_exec($ch);
		curl_close($ch);
		
		return $data;
}


public function getLocationIdForRainMarker($data){
			if(!empty($data)){
				$location_detail = '';
				if(isset($data['school_interest']) && !empty($data['school_interest'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','id',$data['school_interest']);
				}elseif(isset($data['location_id']) && !empty($data['location_id'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','id',$data['location_id']);
				}elseif(isset($data['school']) && !empty($data['school'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','name',$data['school']);
				}
				//echo '<pre>'; print_r($location_detail); die;
				return $location_detail;
			}
}



public function getLocationIdForKickSite($data){
	
			if(!empty($data)){
				$location_detail = '';
				if(isset($data['school_interest']) && !empty($data['school_interest'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','id',$data['school_interest']);
				}elseif(isset($data['location_id']) && !empty($data['location_id'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','id',$data['location_id']);
				}elseif(isset($data['school']) && !empty($data['school'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','name',$data['school']);
				}
				
				return $location_detail;
			}
}




public function getChangeUrl($url){
		
		
	if(!empty($url)){
		$trial_offer_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$trial_offer_slug = $trial_offer_slug[0];
		
		$setting = $this->query_model->getbyTable('tblsite');
		$setting = $setting[0];
		
		if (preg_match('/~/',$url)){
			$link = explode('/',$url);
			unset($link[0]);
			unset($link[1]);
			unset($link[2]);
			unset($link[3]);
			
			if($trial_offer_slug->slug == $link[4]){
				$offer_url = '';
				if($setting->tiral_url_type == 1){
					$main_link = $setting->another_trial_url;
				}else{
					$main_link  = base_url().implode('/',$link); 
				}
			}else{
				$main_link  = base_url().implode('/',$link); 
			}
		//	echo '<pre>';print_r( $link); echo '<br>'; 
			return $main_link;
		}else{
			$link = explode('/',$url);
			unset($link[0]);
			unset($link[1]);
			unset($link[2]);
			
			if($trial_offer_slug->slug == $link[3]){
				$offer_url = '';
				if($setting->tiral_url_type == 1){
					$main_link = $setting->another_trial_url;
				}else{
					$main_link  = base_url().implode('/',$link); 
				}
			}else{
				$main_link  = base_url().implode('/',$link); 
			}
			
				
			
			return $main_link;
		}
	} else{
		return '';
	}

}


public function getRefferalUrl(){
		if($this->session->userdata('refferal_url') != ''){
			return $this->session->userdata('refferal_url');
		} else{
			return base_ur();
		}
}


public function getSiteSetting(){
		//	$filePath = $this->session->userdata('refferal_url').'siteservices/getSettingData';
			//echo $filePath; die;
		//	 $setting = file_get_contents($filePath);
			// print_r($setting); die;
			$setting = $this->query_model->getbyTable("tblsite");
   			 return $setting;
}


public function getSchoolDetail(){
			
			 if(isset($_POST['location_id'])){

				$contact_detail = $this->query_model->getbySpecific('tblcontact', 'id', $_POST['location_id']);
		
			} else{
		
				$contact_detail = $this->query_model->getMainLocation();
			}
			
			return $contact_detail; 
}


public function getTrialOfferDetail(){
			
			if(!empty($_POST['trial_id'])){
				$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
				
				$offer_detail = $this->query_model->getbySpecific("$tblspecialoffer", 'id', $_POST['trial_id']);
				return $offer_detail;
			}else{
				return '';
			}
}


public function getStrReplace($data){
			$metaVaribles = $this->getbyId('tblmetavariable',1);
			
			$this->db->where("published", 1);
			$allLocations = $this->getbyTable("tblcontact");
			$allLocations = count($allLocations);
			foreach($metaVaribles as $metaVarible){
				$school_name = $metaVarible->meta_school_name;
				$city = $metaVarible->meta_city;
				$state = $metaVarible->meta_state;
				$city_state = $metaVarible->meta_city_state;
				$nearby_location1 = $metaVarible->meta_nearbylocation1;
				$nearby_location2 = $metaVarible->meta_nearbylocation2;
				$county = $metaVarible->meta_county;
				$main_martial_arts_style = $metaVarible->meta_main_martial_arts_style;
				$martial_arts_style = $metaVarible->meta_martial_arts_style;
				$trial_offer1 = $metaVarible->trial_offer1;
				$trial_offer2 = $metaVarible->trial_offer2;
				$main_instructor = $metaVarible->main_instructor;
				$est_year = $metaVarible->est_year;
				$current_location = $metaVarible->current_location;
				$url = $metaVarible->url;
				$street = $metaVarible->street;
				$suite = $metaVarible->suite;
				$zip = $metaVarible->zip;
				$phone = $metaVarible->phone;
			}
			
			$site_currency_type = $this->query_model->getSiteCurrencyType();
			
			$content = str_replace(array('{school_name}','{city}','{state}','{city_state}','{nearby_location1}','{nearby_location2}','{county}','{main_martial_arts_style}','{martial_arts_style}','{locations_number} ','{trial_offer1}','{trial_offer2}','{main_instructor}','{est_year}','{current_location}','{url}','{street}','{suite}','{zip}','{phone}','{currency}'), array($school_name,$city,$state,$city_state,$nearby_location1,$nearby_location2,$county,$main_martial_arts_style,$martial_arts_style,$allLocations, $trial_offer1, $trial_offer2, $main_instructor, $est_year,$current_location,$url,$street,$suite,$zip,$phone,$site_currency_type), $data);
			
			
			$content = htmlspecialchars_decode($content);
			
			echo $content;
	}


public function getDescReplace($data,$is_nested_location = 0,$location_id = 0,$request_type = ""){
	
			$metaVaribles = $this->getbyId('tblmetavariable',1);
			
			$this->db->where("published", 1);
			$allLocations = $this->getbyTable("tblcontact");
			$allLocations = count($allLocations);
			
			$location_detail = array();
			if($is_nested_location == 1 && $location_id > 0){
				$this->db->select(array('id','name','slug','address','suite','city','state','zip','phone','email'));
				$this->db->where('published',1);
				$this->db->where('school_location_type','nested');
				$location_detail = $this->query_model->getBySpecific('tblcontact','id',$location_id);
				if(!empty($location_detail)){
					$location_detail = $location_detail[0];
				}
			}
			
			
			foreach($metaVaribles as $metaVarible){
				
				$school_name = !empty($location_detail) ? $location_detail->name: $metaVarible->meta_school_name;
				
				$state = !empty($location_detail) ? $location_detail->state: $metaVarible->meta_state;
				$city_state = $metaVarible->meta_city_state;
				$nearby_location1 = $metaVarible->meta_nearbylocation1;
				$nearby_location2 = $metaVarible->meta_nearbylocation2;
				$county = $metaVarible->meta_county;
				$main_martial_arts_style = $metaVarible->meta_main_martial_arts_style;
				$martial_arts_style = $metaVarible->meta_martial_arts_style;
				
				$trial_offer1 = $metaVarible->trial_offer1;
				$trial_offer2 = $metaVarible->trial_offer2;
				$main_instructor = $metaVarible->main_instructor;
				$est_year = $metaVarible->est_year;
				$city = !empty($location_detail) ? $location_detail->city: $metaVarible->meta_city;
				$current_location = $metaVarible->current_location;
				$url = $metaVarible->url;
				$street = !empty($location_detail) ? $location_detail->address: $metaVarible->street;
				$suite = !empty($location_detail) ? $location_detail->suite: $metaVarible->suite;
				$zip = !empty($location_detail) ? $location_detail->zip: $metaVarible->zip;
				$phone =  !empty($location_detail) ? $location_detail->phone: $metaVarible->phone;
				
			}
			
			$site_currency_type = $this->query_model->getSiteCurrencyType();
			
			$currentLocationDetail = $this->query_model->getCurrentLocationCityStateName();
			$current_city_state = isset($currentLocationDetail['current_city_state']) ? $currentLocationDetail['current_city_state'] : '';
			
			$content = str_replace(array('{school_name}','{city}','{state}','{city_state}','{nearby_location1}','{nearby_location2}','{county}','{main_martial_arts_style}','{martial_arts_style}','{locations_number}','{trial_offer1}','{trial_offer2}','{main_instructor}','{est_year}','{current_location}','{url}','{street}','{suite}','{zip}','{phone}','{CITY, ST}','{currency}'), array($school_name,$city,$state,$city_state,$nearby_location1,$nearby_location2,$county,$main_martial_arts_style,$martial_arts_style,$allLocations, $trial_offer1, $trial_offer2, $main_instructor, $est_year,$current_location,$url,$street,$suite,$zip,$phone,$current_city_state,$site_currency_type), $data);
			
			$content = htmlspecialchars_decode($content);
			
			$this->db->select(array('allow_multilanguage','multilanguages'));
			$multi_langages_setting = $this->query_model->getByTable('tblsite');
			
			if($multi_langages_setting[0]->allow_multilanguage == 1 && !empty($multi_langages_setting[0]->multilanguages)){
				$content = str_replace(array('<br>','<br/>','<br />'),'<span class="line-break-span"></span> ',$content);
			}
			
			if($request_type == "return-request"){
				return $content;
			}else{
				echo $content;
			}
	}
	



public function getShortDescReplace($data, $data_limit){
			$metaVaribles = $this->getbyId('tblmetavariable',1);
			
			$this->db->where("published", 1);
			$allLocations = $this->getbyTable("tblcontact");
			$allLocations = count($allLocations);
			foreach($metaVaribles as $metaVarible){
				$school_name = $metaVarible->meta_school_name;
				$city = $metaVarible->meta_city;
				$state = $metaVarible->meta_state;
				$city_state = $metaVarible->meta_city_state;
				$nearby_location1 = $metaVarible->meta_nearbylocation1;
				$nearby_location2 = $metaVarible->meta_nearbylocation2;
				$county = $metaVarible->meta_county;
				$main_martial_arts_style = $metaVarible->meta_main_martial_arts_style;
				$martial_arts_style = $metaVarible->meta_martial_arts_style;
				$trial_offer1 = $metaVarible->trial_offer1;
				$trial_offer2 = $metaVarible->trial_offer2;
				$main_instructor = $metaVarible->main_instructor;
				$est_year = $metaVarible->est_year;
				$current_location = $metaVarible->current_location;
				$url = $metaVarible->url;
				$street = $metaVarible->street;
				$suite = $metaVarible->suite;
				$zip = $metaVarible->zip;
				$phone = $metaVarible->phone;
			}
			
			$site_currency_type = $this->query_model->getSiteCurrencyType();
			
			$content = str_replace(array('{school_name}','{city}','{state}','{city_state}','{nearby_location1}','{nearby_location2}','{county}','{main_martial_arts_style}','{martial_arts_style}','{locations_number} ','{trial_offer1}','{trial_offer2}','{main_instructor}','{est_year}','{current_location}','{url}','{street}','{suite}','{zip}','{phone}','{currency}'), array($school_name,$city,$state,$city_state,$nearby_location1,$nearby_location2,$county,$main_martial_arts_style,$martial_arts_style,$allLocations, $trial_offer1, $trial_offer2, $main_instructor, $est_year,$current_location,$url,$street,$suite,$zip,$phone,$site_currency_type), $data);
			
			$content = htmlspecialchars_decode($content);
			
			if(strlen($content) > $data_limit){
				$content = substr($content, 0, $data_limit);
				$content = $content;
			}
			
			$this->db->select(array('allow_multilanguage','multilanguages'));
			$multi_langages_setting = $this->query_model->getByTable('tblsite');
			
			if($multi_langages_setting[0]->allow_multilanguage == 1 && !empty($multi_langages_setting[0]->multilanguages)){
				$content = str_replace(array('<br>','<br/>','<br />'),'<span class="line-break-span"></span> ',$content);
			}
			echo $content;
	}

public  function getTrialOfferUrl($main_url){
	
		$newBaseUrl = $this->query_model->getBaseUrl();
		$setting = $this->query_model->getbyTable('tblsite');
		$setting = $setting[0];
		$offer_url = '';
			if($setting->tiral_url_type == 1){
				$offer_url = $setting->another_trial_url;
			}else{
				if($setting->link_third_party_url == 1){
					$offer_url = $main_url;
				}else{
					$offer_url = $newBaseUrl.$main_url;
				}
			}
			
			return $offer_url;
			
}


public function getSocialIcons(){
			$social_detail =$this->query_model->getbyTable("tblconfigcalendar");
			//echo '<pre>'; print_r($social_detail); die;
			$social_icon_data = '';
			if($social_detail[8]->field_value == 1){
				$social_icon_data = $this->query_model->getMainLocation();
			}else{
				$social_icon_data = $this->query_model->getbyTable("tblsite");
			}
			
			
			return $social_icon_data;
}

public function getSocialContactIcons($location_data){
			$social_detail =$this->query_model->getbyTable("tblconfigcalendar");
			//echo '<pre>'; print_r($social_detail); die;
			$social_icon_data = '';
			if($social_detail[8]->field_value == 1){
				$social_icon_data = $location_data;
			}else{
				$social_icon_data = $this->query_model->getbyTable("tblsite");
				$social_icon_data = $social_icon_data[0];
			}
			//echo '<pre>'; print_r($social_icon_data); die;
			
			return $social_icon_data;
}


public function getSliderImageWithVideo($id){
			if(!empty($id)){
				$sliderData = $this->query_model->getbySpecific('tblslider','id',$id);
				
				if(!empty($sliderData)){
						$slider_image = '';
					
						if($sliderData[0]->image_video == 'image'){
						
							$slider_image = $sliderData[0]->photo;
						
						}elseif($sliderData[0]->image_video == 'video'){
						
							
						
							if($sliderData[0]->video_img_type == 'upload_image'){
						
								$slider_image =$sliderData[0]->custom_video_thumbnail;
						
							}else if($sliderData[0]->video_img_type == 'automatically'){
							
								$slider_image = 'upload/slider_video/'.$sliderData[0]->videoimage;
							
							}
							
						}else{
							$slider_image = '';
						}
					
					return $slider_image;
							
				} else{
					return $slider_image;
				}
				
			}else{
				return $slider_image;
			}
}


public function getAllReguralLocations(){
				$this->db->where("published", 1);
				$this->db->where("location_type", 'regular_link');
				$this->db->order_by("pos","asc");
				$allLocations = $this->query_model->getbyTable("tblcontact");
				
				return $allLocations;
}



public function checkInternationalPhoneField(){
    
    $setting = $this->query_model->getbyTable("tblsite");
    
        $phone_validation_class = 'off';
        if($setting[0]->international_phone_fields == 1){
            $phone_validation_class = 'on';    
        }else{
            $phone_validation_class = 'off';
        }
    return $phone_validation_class;
}


public function getBaseUrl(){
	
	//$base_url = base_url();
	//$url = str_replace('https','https',$base_url);
	$url = base_url();
	
	return $url;
}


public function get_percent( $price, $sales_tax){
	$total = 0;
	if(!empty($price)){
		$total = ($price*$sales_tax)/100;
		$total = $price+$total;
	}
	
	return $total; 

}

public function getOrderEmailInfo($email, $name,$page_url = null,$order_id = null){
	/*
		$currentDate = date("Y-m-d h:i:s");
		$lastDate = date("Y-m-d h:i:s", strtotime("-5 minutes", strtotime($currentDate)));
		
		if(!empty($order_id)){
			$this->db->where( array( 'email'=> $email,'is_delete' => 0, 'offer_type' =>null, 'created >=' => $lastDate) );
		}else{
			$this->db->where( array( 'email'=> $email, 'name'=> $name, 'is_delete' => 0, 'offer_type' =>null, 'created >=' => $lastDate) );
		}
		
		$result = $this->db->get('tblorders')->result();
		
		if(!empty($result)){
			foreach($result as $res){
				
				$data = array('is_delete' => 1);
				
				if(!empty($order_id)){
					if($order_id != $res->id){
						if($page_url == $res->page_url){
							$this->db->where('id',$res->id);
							$this->db->update('tblorders', $data);
						}
						
					}
				}else{
					$this->db->where('id',$res->id);
					$this->db->update('tblorders', $data);
				}
				
			}
		}*/
	}
	
public function checkLocationUrl($location_slug){
	$response = 0;
	if(!empty($location_slug))
	{
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		$multiLocation = $multiLocation[0];
		
		
		if($multiLocation->field_value == 1)
		{
			$this->db->where("slug", $location_slug);
			$result = $this->query_model->getbyTable("tblcontact");
			
			$response = !empty($result) ? 1 : 0;
		}else{
			$result = $this->query_model->getMainLocation("tblcontact");
			$city_name = strtolower(str_replace('-',' ',$location_slug));
			$response = (strtolower($result[0]->city) == $city_name) ? 1 : 0;
			
		}
		
	}
	return $response;
}

	
	

public function getMetaDescReplace($data){
		$content = '';
			$metaVaribles = $this->getbyId('tblmetavariable',1);
			
			$this->db->where("published", 1);
			$allLocations = $this->getbyTable("tblcontact");
			$allLocations = count($allLocations);
			
			
			foreach($metaVaribles as $metaVarible){
				$school_name = $metaVarible->meta_school_name;
				
				$state = $metaVarible->meta_state;
				$city_state = $metaVarible->meta_city_state;
				$nearby_location1 = $metaVarible->meta_nearbylocation1;
				$nearby_location2 = $metaVarible->meta_nearbylocation2;
				$county = $metaVarible->meta_county;
				$main_martial_arts_style = $metaVarible->meta_main_martial_arts_style;
				$martial_arts_style = $metaVarible->meta_martial_arts_style;
				
				$trial_offer1 = $metaVarible->trial_offer1;
				$trial_offer2 = $metaVarible->trial_offer2;
				$main_instructor = $metaVarible->main_instructor;
				$est_year = $metaVarible->est_year;
				$city = $metaVarible->meta_city;
				$current_location = $metaVarible->current_location;
				$url = $metaVarible->url;
				$street = $metaVarible->street;
				$suite = $metaVarible->suite;
				$zip = $metaVarible->zip;
				$phone = $metaVarible->phone;
				
			}
			
			$site_currency_type = $this->query_model->getSiteCurrencyType();
			$site_base_url = base_url();
			
			$content = str_replace(array('{school_name}','{city}','{state}','{city_state}','{nearby_location1}','{nearby_location2}','{county}','{main_martial_arts_style}','{martial_arts_style}','{locations_number}','{trial_offer1}','{trial_offer2}','{main_instructor}','{est_year}','{current_location}','{url}','{street}','{suite}','{zip}','{phone}','{currency}','{base_url}'), array($school_name,$city,$state,$city_state,$nearby_location1,$nearby_location2,$county,$main_martial_arts_style,$martial_arts_style,$allLocations, $trial_offer1, $trial_offer2, $main_instructor, $est_year,$current_location,$url,$street,$suite,$zip,$phone,$site_currency_type,$site_base_url), $data);
			
			
			
			$content = htmlspecialchars_decode($content);
			
			return  $content;
	}
	
	
public function getMetaTitleForAboutUs($location_slug){
	$result = array();
	if(!empty($location_slug))
	{
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		$multiLocation = $multiLocation[0];
		
		
		if($multiLocation->field_value == 1)
		{
			$this->db->where("slug", $location_slug);
			$locationDetail = $this->query_model->getbyTable("tblcontact");
			
			if(!empty($locationDetail)){
				$this->db->where("location_id", $locationDetail[0]->id);
				$result = $this->query_model->getbyTable("tblaboutheader");
			}
		}
		
	}
	
	return $result;
}

	public function getOgImagePath($ogDefaultImgPath, $page_info)
	{
		
		$ogImgPath = '';
		if(isset($page_info['page']) && $page_info['page'] == 'blogs' && isset($this->uri->segments[2])){
			
			$blog_slug = isset($this->uri->segments[2]) && !empty($this->uri->segments[2]) ? urldecode($this->uri->segments[2]) : '';
			
			if(!empty($blog_slug)){
				$this->db->where('slug',$blog_slug);
				$blogDetail = $this->query_model->getbyTable('tblblogs');
				$ogImgPath = (!empty($blogDetail) && !empty($blogDetail[0]->image)) ? base_url().$blogDetail[0]->image : $ogDefaultImgPath;
			}else{
				$ogImgPath = $ogDefaultImgPath;
			}
		}else{
				$ogImgPath = $ogDefaultImgPath;
		}
		
		return $ogImgPath;
	}
	
	
	public function getOgTitle($ogDefaultTitle, $page_info)
	{
		
		$ogTitle = '';
		if(isset($page_info['page']) && $page_info['page'] == 'blogs' && isset($this->uri->segments[2])){
			
			$blog_slug = isset($this->uri->segments[2]) && !empty($this->uri->segments[2]) ? urldecode($this->uri->segments[2]) : '';
			
			if(!empty($blog_slug)){
				$this->db->where('slug',$blog_slug);
				$blogDetail = $this->query_model->getbyTable('tblblogs');
				$ogTitle = (!empty($blogDetail) && !empty($blogDetail[0]->title)) ? $blogDetail[0]->title : $ogDefaultTitle;
			}else{
				$ogTitle = $ogDefaultTitle;
			}
		}else{
				$ogTitle = $ogDefaultTitle;
		}
		
		return $ogTitle;
	}
	
	
	
	public function getOgDesc($ogDefaultDesc, $page_info)
	{
		
		$ogDesc = '';
		if(isset($page_info['page']) && $page_info['page'] == 'blogs' && isset($this->uri->segments[2])){
			
			$blog_slug = isset($this->uri->segments[2]) && !empty($this->uri->segments[2]) ? urldecode($this->uri->segments[2]) : '';
			
			if(!empty($blog_slug)){
				$this->db->where('slug',$blog_slug);
				$blogDetail = $this->query_model->getbyTable('tblblogs');
				$description = ($blogDetail) ? $this->query_model->getMetaDescReplace(  $blogDetail[0]->content) : ''; 
				$description = !empty($description) ? strip_tags($description) : $ogDefaultDesc;
				$ogDesc = $description;
			}else{
				$ogDesc = $ogDefaultDesc;
			}
		}else{
				$ogDesc = $ogDefaultDesc;
		}
		
		return $ogDesc;
	}
	
	public function getOgUrl($ogDefaultUrl, $page_info)
	{
		
		$ogUrl = '';
		if(isset($page_info['page']) && $page_info['page'] == 'blogs' && isset($this->uri->segments[2])){
			
			$blog_slug = isset($this->uri->segments[2]) && !empty($this->uri->segments[2]) ? urldecode($this->uri->segments[2]) : '';
			
			if(!empty($blog_slug)){
				$this->db->where('slug',$blog_slug);
				$blogDetail = $this->query_model->getbyTable('tblblogs');
				$ogUrl = (!empty($blogDetail) && !empty($blogDetail[0]->slug)) ? base_url().'blog/'.$blogDetail[0]->slug : $ogDefaultUrl;
			}else{
				$ogUrl = $ogDefaultUrl;
			}
		}else{
				$ogUrl = $ogDefaultUrl;
		}
		
		return $ogUrl;
	}
	
	public function changeVideoImgPathHttp($cover_image){
		$query = $this->db->get_where('tblsite', array( 'id' => 1));
		$site_settings = $query->row_array();
		$check_http = $site_settings['https'];
		
		$imagePath = $cover_image;
		if($check_http == 1){
			$imagePath = str_replace('http://','https://',$cover_image);
		}else{
			$imagePath = str_replace('https://','http://',$cover_image);
		}
		
		return $imagePath;

	}
	
	public function getContactMainLocationSlug(){
		$slug = '';
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		$mainLocation = $this->query_model->getMainLocation();
		
		$multiSchool = $this->query_model->getbyTable("tblconfigcalendar");
		$multiSchool = isset($multiSchool[11]) ? $multiSchool[11]->field_value : 0;
		
		$multiAbout = $this->query_model->getbyTable("tblconfigcalendar");
		$multiAbout = isset($multiAbout[1]) ? $multiAbout[1]->field_value : 0;
		
		if(!empty($mainLocation)){
			if($multiLocation[0]->field_value == 1 && $multiSchool == 0 && $multiAbout == 1){
				$slug = $mainLocation[0]->slug;
			}else{
				$slug = str_replace(' ','-',strtolower($mainLocation[0]->city));
			}
		}
		
		
		return $slug;
	}

	
	public function saveWebLeadsOnActiveCampaign($data, $active_campaign_tags = null, $formModelDetail)
	{
		
			$activeCampaignResult = $this->query_model->getbyTable("tbl_active_campaign");
			
			if(!empty($activeCampaignResult) && $activeCampaignResult[0]->type == 1)
			{
				
				// set form all values in a format way
				$formData = $this->setFormDataValueInFormat($data);
				//echo "<pre>formData"; print_r($formData); die;
				// saving contact on active campaign
				$saveContact = $this->saveActiveCampaignContact($formData, $activeCampaignResult, $active_campaign_tags, $formModelDetail);
			}	
		
	}
	
	public function setFormDataValueInFormat($data){
		
		$result = array();
		
			$result['name'] = isset($data['name']) ? $data['name'] : '';
			$result['last_name'] = isset($data['last_name']) ? $data['last_name'] : '';
			if(isset($data['form_email_2'])){
				$result['email'] = $data['form_email_2'];
			}else{
				$result['email'] = $data['email'];
			} 
			$result['phone'] = isset($data['phone']) ? $data['phone'] : '';
			
			$result['program'] = '';
				if(isset($data['program']) && !empty($data['program'])){
					$program_detail = $this->query_model->getbyId("tblprogram", $data['program']);
					if(!empty($program_detail)){
						$result['program'] = $program_detail[0]->program;
						$result['program_id'] = $program_detail[0]->id;
						//$RM_INTERESTS = str_replace('%27',"'",$RM_INTERESTS);
					}
					
				}elseif(isset($data['program_id']) && !empty($data['program_id'])){
					$program_detail = $this->query_model->getbyId("tblprogram", $data['program_id']);
					
					if(!empty($program_detail)){
						$result['program'] = $program_detail[0]->program;
						$result['program_id'] = $program_detail[0]->id;
						//$RM_INTERESTS = str_replace('%27',"'",$RM_INTERESTS);
					}
					
				}elseif(isset($data['category_name']) && !empty($data['category_name'])){
					$result['program'] = $data['category_name'];
				}elseif(isset($data['program_name']) && !empty($data['program_name'])){
					$result['program'] = $data['program_name'];
					$program_detail = $this->query_model->getBySpecific("tblprogram",'program', $data['program_name']);
					
					if(!empty($program_detail)){
						$result['program_id'] = $program_detail[0]->id;
						
					}
				}
				
				$result['location'] = '';
				$result['selected_location_id'] = '';
				if(isset($data['school_interest']) && !empty($data['school_interest'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','id',$data['school_interest']);
					$result['location'] = !empty($location_detail) ? $location_detail[0]->name : '';
					$result['selected_location_id'] = !empty($location_detail) ? $location_detail[0]->id : '';
				}
				
				if(isset($data['location_id']) && !empty($data['location_id'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','id',$data['location_id']);
					$result['location'] = !empty($location_detail) ? $location_detail[0]->name : '';
					$result['selected_location_id'] = !empty($location_detail) ? $location_detail[0]->id : '';
				}
				
				if(isset($data['school']) && !empty($data['school'])){
					$location_detail = $this->query_model->getbySpecific('tblcontact','name',$data['school']);
					$result['location'] = !empty($location_detail) ? $location_detail[0]->name : '';
					$result['selected_location_id'] = !empty($location_detail) ? $location_detail[0]->id : '';
				}
				
				if(empty($result['location'])){
					$main_location =$this->query_model->getMainLocation("tblcontact");
					$result['location'] = !empty($main_location) ? $main_location[0]->name : '';
					$result['selected_location_id'] = !empty($main_location) ? $main_location[0]->id : '';
				}
				
				$result['trial_offer_id'] = (isset($data['trial_offer_id']) && !empty($data['trial_offer_id'])) ? $data['trial_offer_id'] : '';
				$result['send_trial_cat_tag_ac'] = (isset($data['send_trial_cat_tag_ac']) && !empty($data['send_trial_cat_tag_ac'])) ? 1 : 0;
				
				$result['active_campaign_location'] = '';
				$result['active_campaign_trial_type'] = '';
				$result['active_campaign_program'] = '';
				
				
				$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
				//$mainLocation = $this->query_model->getMainLocation("tblcontact");
				$multiSchoolOrLocation = $this->query_model->checkMultiSchoolOrLocationIsOn();
				
				if($multiLocation[0]->field_value == 1){
					$data['send_location'] = ($multiSchoolOrLocation == 1) ? 1 : 0;
					if(isset($data['send_location']) && $data['send_location'] == 0){
						$result['active_campaign_location'] = '';
					}else{
						$result['active_campaign_location'] = $result['location'];
					}
				}
				
				
				if(isset($data['send_trial_ac']) && $data['send_trial_ac'] == 1){
					if(isset($data['trial_id']) && !empty($data['trial_id'])){
						$trialOfferDetail = $this->query_model->getbySpecific($this->query_model->getTrialSpecialOffersTableName(),'id',$data['trial_id']);
						if(!empty($trialOfferDetail)){
							$result['active_campaign_trial_type'] = ($trialOfferDetail[0]->trial == 1) ? $this->query_model->getStaticTextTranslation('paid') : $this->query_model->getStaticTextTranslation('free');
						}
					}
				}
				
				if(isset($data['send_program_ac']) && $data['send_program_ac'] == 1){
					$result['active_campaign_program'] = $result['program'];
				}
				
				
				$result['call_or_schedule'] = '';
				$result['reserve_or_schedule'] = '';
				$result['program_type'] = '';
				if(isset($data['program_type']) && !empty($data['program_type'])){
					
					$result['program_type'] = $data['program_type'];
					
					if($data['program_type'] == "summer_camp"){
						if(isset($data['reserve_or_schedule']) && !empty($data['reserve_or_schedule'])){
							$result['reserve_or_schedule'] = $data['reserve_or_schedule'];
						}
					}elseif( $data['program_type'] == "birthday_page"){
						if(isset($data['call_or_schedule']) && !empty($data['call_or_schedule'])){
							$result['call_or_schedule'] = $data['call_or_schedule'];
						}
					}
				}
				
				if(isset($data['child_name']) ){
					$result['child_name'] = $data['child_name'];
				}
				
				if(isset($data['child_age']) ){
					$result['child_age'] = $data['child_age'];
				}
				
				if(isset($data['child_address']) ){
					$result['child_address'] = $data['child_address'];
				}
				
				if(isset($data['child_dob']) ){
					$result['child_dob'] = $data['child_dob'];
				}
				
				if(isset($data['send_program_ac']) && $data['send_program_ac'] == 1){
					$result['active_campaign_program'] = $result['program'];
				}
				
				if(isset($data['amount']) ){
					$result['total_amount'] = $data['amount'];
				}
				
				if(isset($data['trial_id']) && !empty($data['trial_id']) ){
					$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
					$offer_detail = $this->query_model->getbySpecific("$tblspecialoffer", 'id' , $data['trial_id']);
					$result['trial_name'] = !empty($offer_detail) ? $offer_detail[0]->offer_title : '';
					$result['trial_type'] = (!empty($offer_detail) && $offer_detail[0]->trial == 1) ? 'Paid'  : 'Free';
				}
				
				
				$result['message'] = '';
				if(isset($data['message']) && !empty($data['message'])){
					$result['message'] = $data['message'];
				}elseif(isset($data['program']) && !empty($data['program'])){
					//$postURL .= "&comments=" . $RM_INTERESTS;
					$result['message'] = $result['program'];
				}elseif(isset($data['category_name']) && !empty($data['category_name'])){
					//$postURL .= "&comments=" . $data['category_name'];
					$result['message'] = $this->query_model->getStaticTextTranslation('category_interest').' - '.$data['category_name'];
				}elseif(isset($data['program_name']) && !empty($data['program_name'])){
					//$postURL .= "&comments=" . $data['program_name'];
					$result['message'] = $this->query_model->getStaticTextTranslation('program_interest').' - '.$data['program_name'];
				}
			
			$result['forms_programs_dropdown_ages'] = 0;
			$this->db->select(array('forms_programs_dropdown_ages'));
			$wesite_setting = $this->query_model->getbyTable('tblsite');
			$forms_programs_dropdown_ages = $wesite_setting[0]->forms_programs_dropdown_ages;
			if($forms_programs_dropdown_ages == 1 && isset($result['program_id']) && !empty($result['program_id'])){
				$result['forms_programs_dropdown_ages'] = 1;
				$result['program_name_with_age'] = $this->custom_functions_model->get_program_age($result['program_id']);
			}
				
			$result['twilio_checkbox'] = isset($data['twilio_checkbox']) ? 1 : 0;
		
		return $result;
	}
	
	
	public function saveActiveCampaignContact($formData, $activeCampaign, $active_campaign_tags = null, $formModelDetail)
	{
	
	
		
		
		//$url = 'http://account.api-us1.com';
		$url = 'https://'.$activeCampaign[0]->account_name.'.api-us1.com';
		
		$customFields = $this->getActiveCampaignCustomFields($activeCampaign);
		
		$exitContact = $this->checkActiveCampaignContactExists($activeCampaign, $formData['email']);
		
		
		$extraTags = array();
		if(isset($formData['send_trial_cat_tag_ac']) && $formData['send_trial_cat_tag_ac'] == 1){
			if(isset($formData['trial_offer_id']) && !empty($formData['trial_offer_id'])){
				$extraTags = $this->getProgramCategoryTagsByTrialCatId($formData['trial_offer_id']);
			}
		}
		/*echo '<pre>extraTags'; print_r($extraTags); 
		echo '<pre>formData'; print_r($formData);
		echo '<pre>activeCampaign'; print_r($activeCampaign);
		echo '<pre>active_campaign_tags'; print_r($active_campaign_tags);
		echo '<pre>formModelDetail'; print_r($formModelDetail); die;   */
		
		if($exitContact['contactExit'] == 1){
			
			if(!empty($exitContact['tags'])){
				// remove old tags of this contact
				//$removeContactOldTags = $this->removeActiveCampaignContactOldTags($activeCampaign, $exitContact['contactId'],$exitContact['tags']);
			}
			
					$params = array(

						'api_key'      =>  $activeCampaign[0]->api_key,
						'api_action'   => 'contact_edit',
						'api_output'   => 'serialize',
						//'overwrite'    =>  0,
					);
					
					$tags = $this->query_model->formModuleTagsInSerializeForApis($active_campaign_tags);
					
					if(!empty($extraTags)){
						if(!empty($tags)){
							$alltags = $tags.','.$extraTags;
							$alltags = explode(',',$alltags);
							if(!empty($alltags)){
								foreach($alltags as $alltag){
									$tagList[$alltag] = $alltag;
								}
								$tags = implode(',',$tagList);
							}
						}else{
							$tags = $extraTags;
						}
					}
					
					/*$twilioApi = $this->query_model->getTwilioApiType();
					if(isset($formData['twilio_checkbox']) && $formData['twilio_checkbox'] == 1){
						if(!empty($twilioApi) && $twilioApi->type == 1){
							
							$this->query_model->sendMsgToTwilioApi($formData,$twilioApi);
							
							
							if(!empty($tags)){
								$tags = $tags.','.$twilioApi->ac_tag_name;
							}else{
								$tags = $twilioApi->ac_tag_name;
							}
						}
						
					}*/
					//echo "<pre>formData"; print_r($twilioApi); 
					//echo $tags; die;
					
					$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
					$first_name = 'N/A';
					$last_name = 'N/A';
					if(!empty($full_name)){
						$user_full_name = explode(' ',$full_name);
						$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
						
						if(!empty($user_full_name)){
							unset($user_full_name[0]);
						}
						$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
					}
					
					// here we define the data we are posting in order to perform an update
					$post = array(
						
						'id'                       => $exitContact['contactId'], // example contact ID to modify
						'email'                    => $formData['email'],
						'first_name'               => $first_name,
						'last_name'                => $last_name,
						'phone'                    => $formData['phone'],
						'orgname'                  => $formData['active_campaign_location'],
						'tags'                     => $tags,
						//'ip4'                    => '127.0.0.1',

						// any custom fields
						//'field[345,0]'           => 'field value', // where 345 is the field ID
						//'field[%PERS_1%,0]'      => 'field value', // using the personalization tag instead (make sure to encode the key)
						//'field[%LOCATION%,0]'      => $formData['location'], // using the personalization tag instead (make sure to encode the key)

						// assign to lists:
						'p['.$activeCampaign[0]->list_id.']'     => $activeCampaign[0]->list_id, // example list ID (REPLACE '123' WITH ACTUAL LIST ID, IE: p[5] = 5)
						'status['.$activeCampaign[0]->list_id.']'              => 1, // 1: active, 2: unsubscribed (REPLACE '123' WITH ACTUAL LIST ID, IE: status[5] = 1)
						//'form'          => 1001, // Subscription Form ID, to inherit those redirection settings
						//'noresponders[123]'      => 1, // uncomment to set "do not send any future responders"
						//'sdate[123]'             => '2009-12-07 06:00:00', // Subscribe date for particular list - leave out to use current date/time
						// use the folowing only if status=1
						'instantresponders['.$activeCampaign[0]->list_id.']' => 1, // set to 0 to if you don't want to sent instant autoresponders
						//'lastmessage[123]'       => 1, // uncomment to set "send the last broadcast campaign"

						//'p[]'                    => 345, // some additional lists?
						//'status[345]'            => 1, // some additional lists?
					);
					
					if($customFields['location_field'] == 1){
						$post['field[%LOCATION%,0]'] = $formData['active_campaign_location'];
					}
					
					if($customFields['program_field'] == 1){
						$post['field[%PROGRAM%,0]'] = $formData['active_campaign_program'];
					}
					
					if($customFields['cost_of_trial_field'] == 1){
						$post['field[%COST_OF_TRIAL%,0]'] = $formData['active_campaign_trial_type'];
					}
					
					if(isset($formData['program_type']) && !empty($formData['program_type'])){
						if($formData['program_type'] == "birthday_page"){
							if($customFields['call_or_schedule'] == 1){
								$post['field[%BIRTHDAY_PAGE_OPTION%,0]'] = $formData['call_or_schedule'];
							}
						}elseif($formData['program_type'] == "summer_camp"){
							if($customFields['reserve_or_schedule'] == 1){
								$post['field[%SUMMER_CAMP_OPTION%,0]'] = $formData['reserve_or_schedule'];
							}
						}
					}
					
					
					
					//echo '<pre>post'.time(); print_r($post); die;
					
					// This section takes the input fields and converts them to the proper format
					$query = "";
					foreach( $params as $key => $value ) $query .= urlencode($key) . '=' . urlencode($value) . '&';
					$query = rtrim($query, '& ');

					// This section takes the input data and converts it to the proper format
					$data = "";
					foreach( $post as $key => $value ) $data .= urlencode($key) . '=' . urlencode($value) . '&';
					$data = rtrim($data, '& ');

					// clean up the url
					$url = rtrim($url, '/ ');

					// This sample code uses the CURL library for php to establish a connection,
					// submit your request, and show (print out) the response.
					if ( !function_exists('curl_init') ) die('CURL not supported. (introduced in PHP 4.0.2)');

					// If JSON is used, check if json_decode is present (PHP 5.2.0+)
					if ( $params['api_output'] == 'json' && !function_exists('json_decode') ) {
						die('JSON not supported. (introduced in PHP 5.2.0)');
					}

					
					// define a final API request - GET
					$api = $url . '/admin/api.php?' . $query;

					$request = curl_init($api); // initiate curl object
					curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
					curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
					curl_setopt($request, CURLOPT_POSTFIELDS, $data); // use HTTP POST to send form data
					//curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
					curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

					$response = (string)curl_exec($request); // execute curl post and store results in $response

					// additional options may be required depending upon your server configuration
					// you can find documentation on curl options at http://www.php.net/curl_setopt
					curl_close($request); // close curl object

					if ( !$response ) {
						//die('Nothing was returned. Do you have a connection to Email Marketing server?');
					}

					// This line takes the response and breaks it into an array using:
					// JSON decoder
					//$result = json_decode($response);
					// unserializer
					$result = unserialize($response);
					//echo '<pre>result'; print_r($result); die;
					// Result info that is always returned
					if(isset($result['result_code']) && $result['result_code'] == 1){
						//$this->saveActiveCampaignAutomationContact($formData['email'],$result,$activeCampaign, $formModelDetail);
					}

			
		}else{
			$params = array(

				// the API Key can be found on the "Your Settings" page under the "API" tab.
				// replace this with your API Key
				'api_key'      => $activeCampaign[0]->api_key,

				// this is the action that adds a contact
				'api_action'   => 'contact_add',

				// define the type of output you wish to get back
				// possible values:
				// - 'xml'  :      you have to write your own XML parser
				// - 'json' :      data is returned in JSON format and can be decoded with
				//                 json_decode() function (included in PHP since 5.2.0)
				// - 'serialize' : data is returned in a serialized format and can be decoded with
				//                 a native unserialize() function
				'api_output'   => 'serialize',
			);
			
			$tags = $this->query_model->formModuleTagsInSerializeForApis($active_campaign_tags);
			
			if(!empty($extraTags)){
				if(!empty($tags)){
					$alltags = $tags.','.$extraTags;
					$alltags = explode(',',$alltags);
					if(!empty($alltags)){
						foreach($alltags as $alltag){
							$tagList[$alltag] = $alltag;
						}
						$tags = implode(',',$tagList);
					}
				}else{
					$tags = $extraTags;
				}
			}
			
			
			/*$twilioApi = $this->query_model->getTwilioApiType();
			if(isset($formData['twilio_checkbox']) && $formData['twilio_checkbox'] == 1){
				if(!empty($twilioApi) && $twilioApi->type == 1){
					
					$this->query_model->sendMsgToTwilioApi($formData,$twilioApi);
					
					if(!empty($tags)){
						$tags = $tags.','.$twilioApi->ac_tag_name;
					}else{
						$tags = $twilioApi->ac_tag_name;
					}
				}
				
			}*/
			
			$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
			$first_name = 'N/A';
			$last_name = 'N/A';
			if(!empty($full_name)){
				$user_full_name = explode(' ',$full_name);
				$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
				
				if(!empty($user_full_name)){
					unset($user_full_name[0]);
				}
				$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
			}
					
			
			// here we define the data we are posting in order to perform an update
			$post = array(
				'email'                    => $formData['email'],
				'first_name'               => $first_name,
				'last_name'                => $last_name,
				'phone'                    => $formData['phone'],
				'orgname'                  => $formData['active_campaign_location'],
				'tags'                     => $tags,
				//'ip4'                    => '127.0.0.1',

				// any custom fields
				//'field[345,0]'           => 'field value', // where 345 is the field ID
				//'field[%PERS_1%,0]'      => 'field value', // using the personalization tag instead (make sure to encode the key)
				//'field[%LOCATION%,0]'      => $formData['location'], // using the personalization tag instead (make sure to encode the key)

				// assign to lists:
				'p['.$activeCampaign[0]->list_id.']'     => $activeCampaign[0]->list_id, // example list ID (REPLACE '123' WITH ACTUAL LIST ID, IE: p[5] = 5)
				'status['.$activeCampaign[0]->list_id.']'              => 1, // 1: active, 2: unsubscribed (REPLACE '123' WITH ACTUAL LIST ID, IE: status[5] = 1)
				//'form'          => 1001, // Subscription Form ID, to inherit those redirection settings
				//'noresponders[123]'      => 1, // uncomment to set "do not send any future responders"
				//'sdate[123]'             => '2009-12-07 06:00:00', // Subscribe date for particular list - leave out to use current date/time
				// use the folowing only if status=1
				'instantresponders['.$activeCampaign[0]->list_id.']' => 1, // set to 0 to if you don't want to sent instant autoresponders
				//'lastmessage[123]'       => 1, // uncomment to set "send the last broadcast campaign"

				//'p[]'                    => 345, // some additional lists?
				//'status[345]'            => 1, // some additional lists?
			);
			
			
			
			if($customFields['location_field'] == 1){
				$post['field[%LOCATION%,0]'] = $formData['active_campaign_location'];
			}
			
			if($customFields['program_field'] == 1){
				$post['field[%PROGRAM%,0]'] = $formData['active_campaign_program'];
			}
			
			if($customFields['cost_of_trial_field'] == 1){
				$post['field[%COST_OF_TRIAL%,0]'] = $formData['active_campaign_trial_type'];
			}
			
			if(isset($formData['program_type']) && !empty($formData['program_type'])){
				if($formData['program_type'] == "birthday_page"){
					if($customFields['call_or_schedule'] == 1){
						$post['field[%BIRTHDAY_PAGE_OPTION%,0]'] = $formData['call_or_schedule'];
					}
				}elseif($formData['program_type'] == "summer_camp"){
					if($customFields['reserve_or_schedule'] == 1){
						$post['field[%SUMMER_CAMP_OPTION%,0]'] = $formData['reserve_or_schedule'];
					}
				}
			}
			
			//echo '<pre>post'.time(); print_r($post); die;
			
			// This section takes the input fields and converts them to the proper format
			$query = "";
			foreach( $params as $key => $value ) $query .= urlencode($key) . '=' . urlencode($value) . '&';
			$query = rtrim($query, '& ');

			// This section takes the input data and converts it to the proper format
			$data = "";
			foreach( $post as $key => $value ) $data .= urlencode($key) . '=' . urlencode($value) . '&';
			$data = rtrim($data, '& ');

			// clean up the url
			$url = rtrim($url, '/ ');

			// This sample code uses the CURL library for php to establish a connection,
			// submit your request, and show (print out) the response.
			if ( !function_exists('curl_init') ) die('CURL not supported. (introduced in PHP 4.0.2)');

			// If JSON is used, check if json_decode is present (PHP 5.2.0+)
			if ( $params['api_output'] == 'json' && !function_exists('json_decode') ) {
				die('JSON not supported. (introduced in PHP 5.2.0)');
			}

			
			// define a final API request - GET
			$api = $url . '/admin/api.php?' . $query;

			$request = curl_init($api); // initiate curl object
			curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
			curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
			curl_setopt($request, CURLOPT_POSTFIELDS, $data); // use HTTP POST to send form data
			//curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
			curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

			$response = (string)curl_exec($request); // execute curl post and store results in $response

			// additional options may be required depending upon your server configuration
			// you can find documentation on curl options at http://www.php.net/curl_setopt
			curl_close($request); // close curl object

			if ( !$response ) {
				//die('Nothing was returned. Do you have a connection to Email Marketing server?');
			}

			// This line takes the response and breaks it into an array using:
			// JSON decoder
			//$result = json_decode($response);
			// unserializer
			$result = unserialize($response);
			//echo '<pre>result'; print_r($result); die;
			// Result info that is always returned
			if(isset($result['result_code']) && $result['result_code'] == 1){
				//$this->saveActiveCampaignAutomationContact($formData['email'],$result,$activeCampaign, $formModelDetail);
			}
		}
		return $result;
	}
	
	
	public function saveActiveCampaignAutomationContact($email,$result,$activeCampaign, $formModelDetail){
		
		if($activeCampaign[0]->automation_id != 0){
				error_reporting(0);
				// Set up an object instance using our PHP API wrapper.
				define("ACTIVECAMPAIGN_URL", "https://".$activeCampaign[0]->account_name.".api-us1.com");
				define("ACTIVECAMPAIGN_API_KEY", $activeCampaign[0]->api_key);
				
				$this->load->library('activecampaign/includes/ActiveCampaign');
				$ac = new ActiveCampaign(ACTIVECAMPAIGN_URL, ACTIVECAMPAIGN_API_KEY);

				$post_data = array(
					"contact_email" => $email, // include this or contact_id
					"automation" => $activeCampaign[0]->automation_id, // one or more
				);
				$response = $ac->api("automation/contact/add", $post_data);
				
				return $response;
		}
		
	}
	
	
	
		
// checking active campaign user already exit or not
public function checkActiveCampaignContactExists($activeCampaign, $email){
		// By default, this sample code is designed to get the result from your ActiveCampaign installation and print out the result
		
		$contactData['contactExit'] = 0;
		$contactData['contactId'] = 0;
		$contactData['tags'] = array();
		
		$url = 'https://'.$activeCampaign[0]->account_name.'.api-us1.com';


		$params = array(

			// the API Key can be found on the "Your Settings" page under the "API" tab.
			// replace this with your API Key
			'api_key'      => $activeCampaign[0]->api_key,

			// this is the action that fetches a contact info based on the ID you provide
			'api_action'   => 'contact_view_email',
			//'api_action' => 'contact_view', // this one also works

			// define the type of output you wish to get back
			// possible values:
			// - 'xml'  :      you have to write your own XML parser
			// - 'json' :      data is returned in JSON format and can be decoded with
			//                 json_decode() function (included in PHP since 5.2.0)
			// - 'serialize' : data is returned in a serialized format and can be decoded with
			//                 a native unserialize() function
			'api_output'   => 'serialize',

			'email'        => $email,
		);

		// This section takes the input fields and converts them to the proper format
		$query = "";
		foreach( $params as $key => $value ) $query .= urlencode($key) . '=' . urlencode($value) . '&';
		$query = rtrim($query, '& ');

		// clean up the url
		$url = rtrim($url, '/ ');

		// This sample code uses the CURL library for php to establish a connection,
		// submit your request, and show (print out) the response.
		if ( !function_exists('curl_init') ) die('CURL not supported. (introduced in PHP 4.0.2)');

		// If JSON is used, check if json_decode is present (PHP 5.2.0+)
		if ( $params['api_output'] == 'json' && !function_exists('json_decode') ) {
			die('JSON not supported. (introduced in PHP 5.2.0)');
		}

		// define a final API request - GET
		$api = $url . '/admin/api.php?' . $query;

		$request = curl_init($api); // initiate curl object
		curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
		curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
		//curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
		curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

		$response = (string)curl_exec($request); // execute curl fetch and store results in $response

		// additional options may be required depending upon your server configuration
		// you can find documentation on curl options at http://www.php.net/curl_setopt
		curl_close($request); // close curl object

		if ( !$response ) {
			//die('Nothing was returned. Do you have a connection to Email Marketing server?');
		}

		// This line takes the response and breaks it into an array using:
		// JSON decoder
		//$result = json_decode($response);
		// unserializer
		$result = unserialize($response);
		// XML parser...
		// ...
		
		if(isset($result['result_code']) && $result['result_code'] == 1){
			$contactData['contactExit'] = 1;
			$contactData['contactId'] = $result['id'];
			$contactData['tags'] = $result['tags'];
		}
		//echo "<pre>contactData"; print_r($contactData); die;
		return $contactData;
}	


	public function getProgramLists(){
		$programs = array();
		$programsArr = $this->query_model->getbySpecific('tblprogram', 'published', 1);
		if(!empty($programsArr)){
			foreach($programsArr as $pro){
				
				$programCategories =  $this->query_model->getbySpecific('tblcategory', 'cat_id', $pro->category);
				
				if(!empty($programCategories) && $programCategories[0]->published == 1){
					$programs[] = $pro;
				}
			}
		}
		
		return $programs;
	}
	
	
		
		public function checkHunneyPost($data){
			
			//echo '<pre>POST'; print_r($_POST); die;
			//$error_text = $this->query_model->getStaticTextTranslation('an_error_occurred');
			 $error_text = "";
			 $is_error = 0;
			 $is_country_error = 0;
			 $is_spamcheck_error = 0;
			 $is_captcha_error = 0;
			 $error_records = array();
			 $client_ip_address = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
			 $client_country_name = '';
			 if($_SERVER['HTTP_HOST'] == "localhost"){
				//$client_ip_address = '43.224.1.249'; 
			 }
			 
			 
			 
			 $is_ip_blacklisted = $this->query_model->checkIpAddressIsBlacklisted();
			 
			 if(isset($is_ip_blacklisted['is_blacklisted']) && $is_ip_blacklisted['is_blacklisted'] == 1){
				 $error_text = $error_text.' 73'; 
				 $is_error = 1;
				 $blacklist_types = (isset($is_ip_blacklisted['blacklisted_types']) && !empty($is_ip_blacklisted['blacklisted_types'])) ? implode(', ',$is_ip_blacklisted['blacklisted_types']) : '';
				 
				 $error_records[73] = $blacklist_types.' is blacklisted';
				
			 }
			
			$google_captcha_detail = $this->query_model->getByTable('tbl_google_captcha');
	
			if(!empty($google_captcha_detail) && $google_captcha_detail[0]->type == 1){
				$form_types =  !empty($google_captcha_detail[0]->form_types) ? unserialize($google_captcha_detail[0]->form_types) : ''; 
				
				$allFormTypes = array('opt_in_form','trial_form','contact_us_form','dojo_cart_form','dojo_appointment_schedular_form');
				
				if(!empty($form_types)){
					
					$submit_form_type = (isset($data['submit_form_type']) && !empty($data['submit_form_type'])) ? $data['submit_form_type'] : '';
					
					if(!empty($submit_form_type)){
						if(in_array($submit_form_type,$allFormTypes)){
							if(in_array($submit_form_type,$form_types)){
								   
								if (isset($data['g-recaptcha-response']) && !empty($data['g-recaptcha-response'])) {
									$captcha = $data['g-recaptcha-response'];
								} else {
									$captcha = false;
								}
								
								if (!$captcha) {
									//Do something with error
									$is_error = 1;
									$is_captcha_error = 1;
									$error_text = $error_text.' 41';
									$error_records[41] = 'captcha value is empty';
								} else {
									$secret   = $google_captcha_detail[0]->google_captcha_secret_key;//secret key
									/*$captcha_response = file_get_contents(
										"https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $captcha . "&remoteip=" . $_SERVER['REMOTE_ADDR']
									);*/
									
									$site_verify_url = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $captcha . "&remoteip=" . $_SERVER['REMOTE_ADDR'];
				
									$request = curl_init($site_verify_url); // initiate curl object
									curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
									curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
									
									curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
									curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
									curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

									$captcha_response = (string)curl_exec($request); // execute curl post and store results in $response
									$error_msg = curl_error($request);
									curl_close($request); // close curl object
									
									// use json_decode to extract json response
									$captcha_response = json_decode($captcha_response);
								//	echo '<prE>$captcha_response'; print_r($captcha_response); die;
									
									if ($captcha_response->success === false) {
										//Do something with error
										$is_error = 1;
										$is_captcha_error = 1;
										$error_text = $error_text.' 42';
										$error_records[42] = 'google captcha : response is false';
									}
									
									//... The Captcha is valid you can continue with the rest of your code
									//... Add code to filter access using $captcha_response . score
									if ($captcha_response->success==true && $captcha_response->score <= 0.1) {
										//Do something to denied access
										$is_error = 1;
										$is_captcha_error = 1;
										$error_text = $error_text.' 43';
										$error_records[43] = 'google captcha : score is less then 0.1';
									}
								}
								
							   
							}
						}else{
							$is_error = 1;
							$is_captcha_error = 1;
							$error_text = $error_text.' 44';
							$error_records[44] = 'google captcha : submit form type not in captcha';
						}
					}else{
						$is_error = 1;
						$is_captcha_error = 1;
						$error_text = $error_text.' 45';
						$error_records[45] = 'google captcha : submit form type is empty';
					}
				}
			}
		
			/*if($is_captcha_error == 1){
				
			   $ipAddress = $this->query_model->getCountryNameToIpAddress();
			   $formData = $this->setFormDataValueInFormat($_POST);
				
			   $insertDataArr['name'] = isset($formData['name']) ? $formData['name'] : '';
					$insertDataArr['email'] = isset($formData['email']) ? $formData['email'] : '';
					$insertDataArr['phone'] = isset($formData['phone']) ? $formData['phone'] : '';
					$insertDataArr['program'] = isset($formData['program']) ? $formData['program'] : '';
					$insertDataArr['school'] = isset($formData['location']) ? $formData['location'] : '';
					$error_msg_type = 'google_captcha';
					$insertDataArr['message'] = isset($formData['message']) ? $error_msg_type.' ~ '.$formData['message'] : $error_msg_type;
					$insertDataArr['trial_name'] = isset($formData['trial_name']) ? $formData['trial_name'] : '';
					$insertDataArr['page_url'] = isset($_POST['page_url']) ? $_POST['page_url'] : '';
					$insertDataArr['ip_address'] = isset($ipAddress['client_ip_address']) ? $ipAddress['client_ip_address'] : '';
					$insertDataArr['country_name'] = isset($ipAddress['client_country_name']) ? $ipAddress['client_country_name'] : '';
					$insertDataArr['created_at'] = date('Y-m-d H:i:s');
					
					$this->query_model->insertData("tbl_sp_leads", $insertDataArr);
		   }*/
		   
			
			$is_multi_item_dojocart = (isset($data['is_multi_item_dojocart']) && $data['is_multi_item_dojocart'] == 1) ? $data['is_multi_item_dojocart'] : 0;
			
	        
			
			if(isset($data['is_unique_dojocart']) && $data['is_unique_dojocart'] == 1){
				
			}else{
				
				if(isset($data['form_email_2'])){
					$data['email'] = $data['form_email_2'];
				}else{
					$data['email'] = $data['email'];
				} 
				
				/*if(isset($data['email']) && (empty($data['email']) || !preg_match("/^[_a-zA-Z0-9-]+(\.[_a-zA-Z0-9-]+)*@[a-zA-Z0-9-]+(\.[a-zA-Z0-9-]+)*(\.[a-zA-Z]{2,3})$/",$data['email']))) { 
					$error_text = $error_text.' 26'; 
					$is_error = 1;
					$error_records[26] = 'email is wrong';
				}*/
				
				if(isset($data['email']) && (empty($data['email']) || !preg_match("/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/",$data['email']))) { 
					
					$error_text = $error_text.' 26'; 
					$is_error = 1;
					$error_records[26] = 'email is wrong';
					
				}else{
					$email_domain = explode("@",$data['email']);
					if(isset($email_domain[1]) && !empty($email_domain[1])){
						
						$email_sub_domain = explode(".",$email_domain[1]);
						
						unset($email_sub_domain[0]);
						$email_sub_domain = strtolower(implode('.',$email_sub_domain));
						
						//echo $email_sub_domain; die;
						
						$this->db->select('allowed_email_formats');
						$allowed_email_formats = $this->query_model->getBySpecific('tbl_chargify','id',1); 
						if(!empty($allowed_email_formats)){
							$allowed_formats = explode(',',$allowed_email_formats[0]->allowed_email_formats);
							$matched = array();
							foreach($allowed_formats as $key => $email_format){
								//$email_format = trim(strtolower(str_replace('.','',$email_format)));
								$email_format = strtolower(trim(ltrim(str_replace(' ','',$email_format),'.')));
								
								if($email_format == $email_sub_domain){
									
									$matched[$email_format] = $email_format;
								}
							}
							
							if(empty($matched)){
								$error_text = $error_text.' 61'; 
								$is_error = 1;
								$error_records[61] = 'email format is not valid';
							}
						}
					}else{
						$error_text = $error_text.' 62'; 
						$is_error = 1;
						$error_records[62] = 'email format is wrong';
					}
					
				}
			
				
				if($is_multi_item_dojocart == 0){
					/*if(isset($data['last_name']) && !preg_match("/^[a-zA-Z ']+$/",$data['last_name'])) { die ($error_text." 2"); }
					if (isset($data['last_name']) && (empty($_POST['last_name']) || strpos($_POST['last_name'], 'www') !== false || strpos($_POST['last_name'], '.com') !== false)) {
						die($error_text." 5");
					}*/
					if(isset($data['last_name']) && !empty($data['last_name'])){
						$error_text = $error_text.' 1';
						$is_error = 1;
						$error_records[1] = 'last name is filled by spam';
					}	
				}elseif($is_multi_item_dojocart == 1){
					if(isset($data['contact_last_name']) && !empty($data['contact_last_name'])){
						foreach($data['contact_last_name'] as $lastname){
							/*if(isset($lastname) && !preg_match("/^[a-zA-Z ']+$/",$lastname)) { die ($error_text." 10"); }
							if (isset($lastname) && (empty($lastname) || strpos($lastname, 'www') !== false || strpos($lastname, '.com') !== false)) {
								die($error_text." 11");
							}*/
							if(isset($lastname) && !empty($lastname)){
								$is_error = 1;
								$error_text = $error_text.' 2';
								$error_records[2] = 'multi dojocart last name is filled by spam';
							}
						}
					}
				}
				
			
				$site_settings = $this->query_model->getbyTable("tblsite");
			
			//echo '<pre>site_settings'; print_r($site_settings);
			$check_phone_number = 0;
			if($site_settings[0]->international_phone_fields != 1){
				if($site_settings[0]->phone_required == 1){
					if(isset($data['phone']) && !empty($data['phone'])){
						
						preg_match_all('!\d+!', $data['phone'], $matches);
						
						if(isset($matches[0][0]) && !empty($matches[0][0])){
							if($matches[0][0] <= 200){
								$is_error = 1;
								$error_text = $error_text.' 3';
								$error_records[3] = 'phone country code is below to +200 phone code';
							}
						}
						
						$check_phone_number = 1;
						
						
						
					}else{
				    	//	$is_error = 1;
				    	//	die($error_text." 4");
					}
				}else{
					if(isset($data['phone']) && !empty($data['phone'])){
						
						preg_match_all('!\d+!', $data['phone'], $matches);
						
						if(isset($matches[0][0]) && !empty($matches[0][0])){
							if($matches[0][0] <= 200){
								$is_error = 1;
								$error_text = $error_text.' 4';
								$error_records[4] = 'phone country code is below to +200 phone code';
							}
						}
						
						$check_phone_number = 1;
					}
				}
				
				if($check_phone_number == 1){
					if(strlen($data['phone']) == 14){
						if($data['phone']{0} == "(" && $data['phone']{4} == ")" && $data['phone']{5} == " ")
						{
							
						}else{
							$is_error = 1;
							$error_text = $error_text.' 5';
							$error_records[5] = 'phone number formating is wrong';
						}
						 
					}else{
						$is_error = 1;
						$error_text = $error_text.' 6';
						$error_records[6] = 'phone number size not matched to phone number format size';
					}
				}
				
			}else{
				
				//international_phone_masking_format
				if(isset($data['phone'])){
					if($site_settings[0]->international_phone_masking == 1){
						if(!empty($site_settings[0]->international_phone_masking_format)){
							if(strlen($site_settings[0]->international_phone_masking_format) >= strlen($data['phone'])){
							//if(strlen($site_settings[0]->international_phone_masking_format) >= strlen($data['phone']) || strlen($site_settings[0]->international_phone_masking_format) == (strlen($data['phone'])+1)){
								$lastSpaceadmin = strrpos($site_settings[0]->international_phone_masking_format," ");
								$lastSpacefront = strrpos($data['phone']," ");
								
								$admin_phone_code = explode(' ',$site_settings[0]->international_phone_masking_format);
								$count_admin_phone_code = isset($admin_phone_code[0]) ? strlen($admin_phone_code[0]) : '';
								
								$form_phone_code = explode(' ',$site_settings[0]->international_phone_masking_format);
								$count_form_phone_code = isset($admin_phone_code[0]) ? strlen($admin_phone_code[0]) : '';
								
								
								$is_code_match = 0;
								if($count_admin_phone_code == $count_form_phone_code){
									$country_phone_code = $this->query_model->getCountryPhoneCode($site_settings[0]->country_code);
									if($country_phone_code == 44){
										$country_phone_code = '+'.$country_phone_code;
									}
									$count_code = strlen($country_phone_code);
									
									//$count_code = $count_admin_phone_code - 1;
									for($i = 0; $i < $count_code; $i++){
										
										if($data['phone']{$i} == $site_settings[0]->international_phone_masking_format{$i}){
											$is_code_match = 1;
										}else{
											$is_code_match = 0;
										}
									}	
								}
								
								
								if($is_code_match == 1 && $lastSpaceadmin == $lastSpacefront){
									//die('sucs');
								}else{
									$is_error = 1;
									$error_text = $error_text.' 7';
									$error_records[7] = 'international phone number masking issue';
								}
							}else{
								$is_error = 1;
								$error_text = $error_text.' 8';
								$error_records[8] = 'international phone number masking not matched to user phone';
							}
						}
					}
				}
				
			}
			}
	    //die('pass');  
		if($is_multi_item_dojocart == 0){
			/*if(isset($data['name']) && !preg_match("/^[a-zA-Z ']+$/",$data['name'])) {
			    $is_error = 81;
				$error_text = $error_text.' 81';
				$error_records[9] = 'first name is wrong';
			}
			if (isset($data['name']) && (empty($_POST['name']) || strpos($_POST['name'], 'www') !== false || strpos($_POST['name'], '.com') !== false)) {
				
				$is_error = 1;
				$error_text = $error_text.' 9';
				$error_records[9] = 'first name is wrong';
			}
			
			if(isset($data['name']) && !empty($data['name'])){
				$first_name = explode(' ',trim($data['name']));
				
				if(!isset($first_name[1])){
					$is_error = 1;
					$error_text = $error_text.' 66';
					$error_records[66] = 'first name format is wrong';
				}
			}*/
			
			if (isset($data['name']) && !empty($data['name'])) {

				$data['name'] = trim($data['name']);
				//$name = $data['name'];

				// 1️⃣ Empty check
				if ($data['name'] == '') {
					$is_error = 1;
					$error_text .= ' 9';
					$error_records[9] = 'first name is required';
				}

				// 2️⃣ Block www / .com using strpos (your requirement)
				elseif (
					(isset($data['name']) && strpos($data['name'], 'www') !== false) ||
					(isset($data['name']) && strpos($data['name'], '.com') !== false)
				) {
					$is_error = 1;
					$error_text .= ' 81';
					$error_records[81] = 'first name is wrong';
				}

				// 3️⃣ Block URLs, numbers, SQL, spam text (extra safety)
				elseif (preg_match('/(http|https|@|\d|--)/i', $data['name'])) {
					$is_error = 1;
					$error_text .= ' 81';
					$error_records[81] = 'first name is wrong';
				}

				// 4️⃣ Allow only letters, space, apostrophe, hyphen
				elseif (!preg_match("/^[a-zA-Z' ]+$/", $data['name'])) {
					$is_error = 1;
					$error_text .= ' 81';
					$error_records[81] = 'first name is wrong';
				}

				// 5️⃣ Must be full name (at least 2 words)
				else {
					$name_parts = preg_split('/\s+/', $data['name']);

					if (count($name_parts) < 2) {
						$is_error = 1;
						$error_text .= ' 66';
						$error_records[66] = 'first name format is wrong';
					}
				}
			}else{
				$is_error = 1;
				$error_text .= ' 9';
				$error_records[9] = 'first name is required';
			}


			
		}elseif($is_multi_item_dojocart == 1){
			
			if(isset($data['contact_name']) && !empty($data['contact_name'])){
				foreach($data['contact_name'] as $name){
					if(isset($name) && !preg_match("/^[a-zA-Z ']+$/",$name)) { die ($error_text." 12"); }
					if (isset($name) && (empty($name) || strpos($name, 'www') !== false || strpos($name, '.com') !== false)) {
						$is_error = 1;
						$error_text = $error_text.' 10';
						$error_records[10] = 'multi dojocart first name is wrong';
					} 
				}
			}
		}
	  // echo '<pre>error_records'; print_r($error_records); die;   
			
			/*if(isset($_POST['website']) && $_POST['website'] != ''){
				
				die($error_text." 6");

			}else{
				
				if(!isset($_POST['website'])){
					die($error_text." 16");
				}
			}*/
			
		
		
		/*if(isset($_POST) && !empty($_POST)){
			$n = 0;
			foreach($_POST as $key => $val){
				
				if(strstr($key,'x2o3d_')){
					$n = 1;
					$customKeyData = explode('_',$key);
					
					if(isset($customKeyData[1]) && !empty($customKeyData[1])){
						$this->db->where_in('flag',array(1,0));
						$exitUniqueRecord = $this->query_model->getBySpecific( 'tbl_form_unique_ids', 'unique_id',$customKeyData[1]);
						
						
						if(empty($exitUniqueRecord)){
							$is_error = 1;
							$error_text = $error_text.' 11';
							
						}else{
							//$this->db->where("unique_id", $uniqueId);
							//$this->db->delete("tbl_form_unique_ids");
							$value=array('flag'=>1, 'updated_at'=> date('Y-m-d H:i:s'));
							$this->db->where('unique_id',$customKeyData[1]);
							$this->db->update('tbl_form_unique_ids',$value);
							
							
						}
						
					}else{
						$is_error = 1;
						$error_text = $error_text.' 12';
					}
				}
			}
			
			if($n == 0){
				$is_error = 1;
				$error_text = $error_text.' 13';
			}
		}
		
			
			
			if($this->session->userdata('website_unique_id')){
				$uniqueId = $this->session->userdata('website_unique_id');
				$this->db->limit(1);
				$exitUniqueId = $this->query_model->getBySpecific( 'tbl_form_unique_ids', 'unique_id',$uniqueId);
				
				if(empty($exitUniqueId)){
					
					$is_error = 1;
					$error_text = $error_text.' 15';
				}else{
					//$this->db->where("unique_id", $uniqueId);
					//$this->db->delete("tbl_form_unique_ids");
				}
				
			}else{
				$error_text = $error_text.' 16';
			}*/
			
			if(!isset($_POST['website'])){
				$is_error = 1;
				$error_text = $error_text.' 17';
				$error_records[17] = 'website field is not set in post';
			}else{
				if(!empty($_POST['website'])){
					$is_error = 1;
					$error_text = $error_text.' 18';
					$error_records[18] = 'website field is set with value';
				}
			}
			
			
			/*if(!isset($_POST['firstname'])){
				die("Success! Thank you for your interest. A representative will contact you within 24 hours!..");
			}else{
				if(!empty($_POST['firstname'])){
					die("Success! Thank you for your interest. A representative will contact you within 24 hours!..");
				}
			}*/
			
			
			if(!isset($_POST['fax'])){
				$is_error = 1;
				$error_text = $error_text.' 19';
				$error_records[19] = 'fax field is not set in post';
			}else{
				if(!empty($_POST['fax'])){
					$is_error = 1;
					$error_text = $error_text.' 20';
					$error_records[20] = 'fax field is set with value';
				}
			}
			
			
			
			if(!isset($_POST['comment'])){
				$is_error = 1;
				$error_text = $error_text.' 21';
				$error_records[21] = 'comment field is not set in post';
			}else{
				if(!empty($_POST['comment'])){
					$is_error = 1;
					$error_text = $error_text.' 22';
					$error_records[22] = 'comment field is set with value';
				}
			}
			
			
			
			if(isset($_POST['contact_me_by_phone'])){
				$is_error = 1;
				$error_text = $error_text.' 23';
				$error_records[23] = 'contact by my phone field is not set in post';
			}
			
			
			 
			 $formData = $this->setFormDataValueInFormat($_POST);
			
			// hunney pot code for check country by ip address
			
			$is_paid_form = (isset($_POST['amount']) && $_POST['amount'] > 0) ? 1 : 0;
			
		
			$this->db->select('stripe_ideal_payment');
			$paymentDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
			if($paymentDetail[0]->stripe_ideal_payment == 1 && $is_paid_form == 1){	
			
			}else{
				if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], base_url()) !== 0) {
					$is_error = 1;
					$error_text = $error_text.' 14';
					$error_records[14] = 'request from other server';
				}
			}
			
			$is_paid_form = 0;
			if($is_paid_form == 0 && $is_error == 0){
				
				/*$this->db->select('allow_countries');
				$allow_countries = $this->query_model->getbyTable("tblsite");
				if($allow_countries[0]->allow_countries == 1){
					
					$ipAddress = $this->query_model->getCountryNameToIpAddress();
					$ipAddressCountry = isset($ipAddress['client_country_name']) ? $ipAddress['client_country_name'] : '';
					
					if(!empty($ipAddressCountry)){
						
						$this->db->where('status',1);
						$countries = $this->query_model->getbyTable("tbl_countries");
						$countryArr = array();
						if(!empty($countries)){
							foreach($countries as $country){
								$countryArr[$country->id] = $country->country_name;
							}
						}
						
						
						if(!empty($countryArr)){
							if(in_array($ipAddressCountry,$countryArr)){
								// write some code here
							}else{
								 $error_text = $error_text.' 27'; 
								 $is_error = 1;
								 $is_country_error = 1;
								 $error_records[27] = $ipAddressCountry.' country not allowed for this site';
							}
						}
					}
					
					
					
				}*/
			}
		
		$spam_check_api = $this->query_model->getbyTable("tbl_spam_api");
		
		if(!empty($spam_check_api) && $spam_check_api[0]->type == 1 && $is_error == 0){
			
			if($is_paid_form == 0){
				
				if($is_country_error == 0){
						//$ipAddress = $this->query_model->getCountryNameToIpAddress();
						//$client_ip_address = isset($ipAddress['client_ip_address']) ? $ipAddress['client_ip_address'] : '';
						
						$email = isset($formData['email']) ? $formData['email'] : '';
						//$client_ip_address = '107.77.204.113';
						$network_type = '';
						$country = '';
						
						$url = "https://api.cleantalk.org/?method_name=spam_check&auth_key=".$spam_check_api[0]->api_key."&email=".$email."&ip=".$client_ip_address;
						//echo $url; die;	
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
							
							$response_data = json_decode($response, true);
							//echo '<pre>response_data'; print_r($response_data); die; 
							if(isset($response_data['data'][$client_ip_address]) && !empty($response_data['data'][$client_ip_address])){
								if(isset($response_data['data'][$client_ip_address]['country']) && !empty($response_data['data'][$client_ip_address]['country'])){
									$country_detail = $this->getCountryPhoneCode($response_data['data'][$client_ip_address]['country'],'clean_talk');
									
									if(!empty($country_detail)){
										$client_country_name = strtolower($country_detail);
										
										$this->db->select('id');
										$ip_address_exits = $this->query_model->getBySpecific('tbl_ip_countires','ip_address',$client_ip_address);
										
										if(empty($ip_address_exits)){
											
											$insertIpAddressData = array();
											$insertIpAddressData['ip_address'] = $client_ip_address;
											$insertIpAddressData['country_name'] = ucwords($client_country_name);
											$insertIpAddressData['created_at'] = date('Y-m-d H:i:s');
											
											$this->query_model->insertData("tbl_ip_countires", $insertIpAddressData);
										}
										
										$this->db->select('allow_countries');
										$allow_countries = $this->query_model->getbyTable("tblsite");
										if($allow_countries[0]->allow_countries == 1){
											$this->db->where('status',1);
											$countries = $this->query_model->getbyTable("tbl_countries");
											$countryArr = array();
											if(!empty($countries)){
												foreach($countries as $country_data){
													$countryArr[$country_data->id] = strtolower($country_data->country_name);
												}
											}
											
											if(!empty($countryArr)){
												if(in_array($client_country_name,$countryArr)){
													// write some code here
												}else{
													 $error_text = $error_text.' 27'; 
													 $is_error = 1;
													// $is_country_error = 1;
													 $is_spamcheck_error = 1;
													 $error_records[27] = ucwords($client_country_name).' country not allowed for this site';
												}
											}
											
										}
											
									}
								}
							}
							
							if(isset($response_data['data'][$client_ip_address]) && !empty($response_data['data'][$client_ip_address])){
								if(isset($response_data['data'][$client_ip_address]['appears'])){
									if($response_data['data'][$client_ip_address]['appears'] == 1){
										$country = isset($response_data['data'][$client_ip_address]['country']) ? $response_data['data'][$client_ip_address]['country'] : '';
										$network_type = isset($response_data['data'][$client_ip_address]['network_type']) ? $response_data['data'][$client_ip_address]['network_type'] : '';
										$error_text = $error_text.' 30'; 
										 $is_error = 1;
										 $is_spamcheck_error = 1;
										 $error_records[30] = 'cleantalk api - ip address appears value is 1';
										 
									}
								}else{
									$error_text = $error_text.' 31'; 
									 $is_error = 1;
									 $is_spamcheck_error = 1;
									 $error_records[31] = 'cleantalk api - ip address  appear value not giving';
								}
							}else{
								$error_text = $error_text.' 32'; 
								 $is_error = 1;
								 $is_spamcheck_error = 1;
								 $error_records[32] = 'cleantalk api - ip address  not giving this ip address reponse';
							}
						}else{
							$error_text = $error_text.' 33'; 
							 $is_error = 1;
							 $is_spamcheck_error = 1;
							 $error_records[33] = 'cleantalk api - reponse is empty';
						}
					
					
					
					if($is_spamcheck_error == 0 && $spam_check_api[0]->is_email_check == 1){
						
						
						$network_type = '';
						$country = '';
						
						$url = "https://api.cleantalk.org/?method_name=email_check&auth_key=".$spam_check_api[0]->api_key."&email=".$email."&ip=".$client_ip_address;
						//echo $url; die;	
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
							
							$response_data = json_decode($response, true);
							
							if(isset($response_data['data'][$email]['result']) && !empty($response_data['data'][$email]['result'])){
								if($response_data['data'][$email]['result'] == "MX_ERROR" || $response_data['data'][$email]['result'] == "EXISTS"){
									
								}else{
									 $error_text = $error_text.' 70'; 
									 $is_error = 1;
									 $is_spamcheck_error = 1;
									 $error_records[70] = 'cleantalk api - email check response is '.$response_data['data'][$email]['result'];
								}
							}else{
								$error_text = $error_text.' 71'; 
								 $is_error = 1;
								 $is_spamcheck_error = 1;
								 $error_records[71] = 'cleantalk api - not giving this email address reponse';
							}
						}else{
							$error_text = $error_text.' 72'; 
							 $is_error = 1;
							 $is_spamcheck_error = 1;
							 $error_records[72] = 'cleantalk api - email check reponse is empty';
						}
						
						
						
					}
					
						if($is_spamcheck_error == 1){
						
							$error_msg_type = '';
							if(!empty($error_records)){
								$error_msg_type .= '<ul>';
								foreach($error_records as $error_key => $error_record){
									$error_msg_type .= '<li>Error '. $error_key.' - '.$error_record.'</li>';
								}
								$error_msg_type .= '</ul>';
							}
							
							
							$insertDataArr['name'] = isset($formData['name']) ? $formData['name'] : '';
							$insertDataArr['email'] = isset($formData['email']) ? $formData['email'] : '';
							$insertDataArr['phone'] = isset($formData['phone']) ? $formData['phone'] : '';
							$insertDataArr['program'] = isset($formData['program']) ? $formData['program'] : '';
							$insertDataArr['school'] = isset($formData['location']) ? $formData['location'] : '';
							$insertDataArr['message'] = isset($formData['message']) ? $error_msg_type.' Message : '.$formData['message'] : $error_msg_type;
							$insertDataArr['trial_name'] = isset($formData['trial_name']) ? $formData['trial_name'] : '';
							$insertDataArr['page_url'] = isset($_POST['page_url']) ? $_POST['page_url'] : '';
							$insertDataArr['ip_address'] = isset($client_ip_address) ? $client_ip_address : '';
							$insertDataArr['country_name'] = (isset($client_country_name) && !empty($client_country_name)) ? ucwords($client_country_name) : '';
							$insertDataArr['spam_api_country_name'] = $country;
							$insertDataArr['ip_network_type'] = $network_type;
							$insertDataArr['created_at'] = date('Y-m-d H:i:s');
							
							$this->query_model->insertData("tbl_sp_leads", $insertDataArr);
							
						}
						
				}

			}
		}
		
		
		/*echo '<pre>error_records'; print_r($error_records);
		echo 'is_error==>'.$is_error;
		echo 'is_spamcheck_error===>'.$is_spamcheck_error; die;*/
		if(!empty($error_records) && $is_error == 1 && $is_spamcheck_error == 0){
			$error_msg_type = '<ul>';
			foreach($error_records as $error_key => $error_record){
				$error_msg_type .= '<li>Error '. $error_key.' - '.$error_record.'</li>';
			}
			$error_msg_type .= '</ul>';
			
			$insertDataArr = array();
			//$ipAddress = $this->query_model->getCountryNameToIpAddress();
			$insertDataArr['name'] = isset($formData['name']) ? $formData['name'] : '';
			$insertDataArr['email'] = isset($formData['email']) ? $formData['email'] : '';
			$insertDataArr['phone'] = isset($formData['phone']) ? $formData['phone'] : '';
			$insertDataArr['program'] = isset($formData['program']) ? $formData['program'] : '';
			$insertDataArr['school'] = isset($formData['location']) ? $formData['location'] : '';
			
			$insertDataArr['message'] = isset($formData['message']) ? $error_msg_type.' Message : '.$formData['message'] : $error_msg_type;
			$insertDataArr['trial_name'] = isset($formData['trial_name']) ? $formData['trial_name'] : '';
			$insertDataArr['page_url'] = isset($_POST['page_url']) ? $_POST['page_url'] : '';
			$insertDataArr['ip_address'] = isset($client_ip_address) ? $client_ip_address : '';
			$insertDataArr['country_name'] = (isset($client_country_name) && !empty($client_country_name)) ? ucwords($client_country_name) : '';
			$insertDataArr['created_at'] = date('Y-m-d H:i:s');
			
			$this->query_model->insertData("tbl_sp_leads", $insertDataArr);
		}
			
		$calendar_api = (isset($_POST['calendar_api']) && !empty($_POST['calendar_api'])) ? $_POST['calendar_api']  : '';
		//$error_records[72] = 'cleantalk api - email check reponse is empty';
		//$is_error = 1;
		
		$hunney_pot_type = (isset($_POST['hunney_pot_type']) && !empty($_POST['hunney_pot_type'])) ? $_POST['hunney_pot_type'] : '';
		if($hunney_pot_type == "check_stripe_sca_payment"){
			if($is_error == 1){
				$hunneypot_error_msg = array('hunneypot_error_msg' => $error_text);
				$this->session->set_userdata($hunneypot_error_msg);
			}
			return $is_error;
		}
		
		if($is_error == 1){
			
			if(!empty($calendar_api) && $calendar_api == "dojo_calendar" && !empty($error_records)){
				return $error_records; 
			}else{
				$hunneypot_error_msg = array('hunneypot_error_msg' => $error_text);
			
				$this->session->set_userdata($hunneypot_error_msg);
				
				redirect(@base_url().'site/thank_you');
			}
			
		}else{
			if(!empty($calendar_api) && $calendar_api == "dojo_calendar" && !empty($error_records)){
				return $error_records; 
			}else{
				if(isset($_POST['trial_id']) && !empty($_POST['trial_id'])){
					if(isset($_POST['amount'])){
						$this->session->unset_userdata('sessionLeadsData');
					}
				}
			}
		}
		
	}
	
	
	public function checkHunneyPostForBirthdayForm($data){
			
			 //$error_text = $this->query_model->getStaticTextTranslation('an_error_occurred');
			$error_text = "";
			$is_error = 0;
			$is_country_error = 0;
			$is_spamcheck_error = 0;
			$is_captcha_error = 0;
			$error_records = array();
			$client_ip_address = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
			$client_country_name = '';
			
			 $is_ip_blacklisted = $this->query_model->checkIpAddressIsBlacklisted();
			 
			 if(isset($is_ip_blacklisted['is_blacklisted']) && $is_ip_blacklisted['is_blacklisted'] == 1){
				 $error_text = $error_text.' 73'; 
				 $is_error = 1;
				 $blacklist_types = (isset($is_ip_blacklisted['blacklisted_types']) && !empty($is_ip_blacklisted['blacklisted_types'])) ? implode(', ',$is_ip_blacklisted['blacklisted_types']) : '';
				 
				 $error_records[73] = $blacklist_types.' is blacklisted';
				
			 }
			
			
			$google_captcha_detail = $this->query_model->getByTable('tbl_google_captcha');
	
			if(!empty($google_captcha_detail) && $google_captcha_detail[0]->type == 1){
				$form_types =  !empty($google_captcha_detail[0]->form_types) ? unserialize($google_captcha_detail[0]->form_types) : ''; 
				
				$allFormTypes = array('opt_in_form','trial_form','contact_us_form','dojo_cart_form');
				
				if(!empty($form_types)){
					
					$submit_form_type = (isset($data['submit_form_type']) && !empty($data['submit_form_type'])) ? $data['submit_form_type'] : '';
					
					if(!empty($submit_form_type)){
						if(in_array($submit_form_type,$allFormTypes)){
							if(in_array($submit_form_type,$form_types)){
								   
								if (isset($data['g-recaptcha-response']) && !empty($data['g-recaptcha-response'])) {
									$captcha = $data['g-recaptcha-response'];
								} else {
									$captcha = false;
								}
								
								if (!$captcha) {
									//Do something with error
									$is_error = 1;
									$is_captcha_error = 1;
									$error_text = $error_text.' 41';
									$error_records[41] = 'captcha value is empty';
								} else {
									$secret   = $google_captcha_detail[0]->google_captcha_secret_key;//secret key
									/*$captcha_response = file_get_contents(
										"https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $captcha . "&remoteip=" . $_SERVER['REMOTE_ADDR']
									);*/
									
									$site_verify_url = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $captcha . "&remoteip=" . $_SERVER['REMOTE_ADDR'];
				
									$request = curl_init($site_verify_url); // initiate curl object
									curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
									curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
									
									curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
									curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
									curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

									$captcha_response = (string)curl_exec($request); // execute curl post and store results in $response
									$error_msg = curl_error($request);
									curl_close($request); // close curl object
									
									// use json_decode to extract json response
									$captcha_response = json_decode($captcha_response);
									
									if ($captcha_response->success === false) {
										//Do something with error
										$is_error = 1;
										$is_captcha_error = 1;
										$error_text = $error_text.' 42';
										$error_records[42] = 'google captcha : response is false';
									}
									
									//... The Captcha is valid you can continue with the rest of your code
									//... Add code to filter access using $captcha_response . score
									if ($captcha_response->success==true && $captcha_response->score <= 0.1) {
										//Do something to denied access
										$is_error = 1;
										$is_captcha_error = 1;
										$error_text = $error_text.' 43';
										$error_records[43] = 'google captcha : score is less then 0.1';
									}
								}
								
							   
							}
						}else{
							$is_error = 1;
							$is_captcha_error = 1;
							$error_text = $error_text.' 44';
							$error_records[44] = 'google captcha : submit form type not in captcha';
						}
					}else{
						$is_error = 1;
						$is_captcha_error = 1;
						$error_text = $error_text.' 45';
						$error_records[45] = 'google captcha : submit form type is empty';
					}
				}
			}
		
			/*if($is_captcha_error == 1){
				
			   $ipAddress = $this->query_model->getCountryNameToIpAddress();
			   $formData = $this->setFormDataValueInFormat($_POST);
				
			   $insertDataArr['name'] = isset($formData['name']) ? $formData['name'] : '';
					$insertDataArr['email'] = isset($formData['email']) ? $formData['email'] : '';
					$insertDataArr['phone'] = isset($formData['phone']) ? $formData['phone'] : '';
					$insertDataArr['program'] = isset($formData['program']) ? $formData['program'] : '';
					$insertDataArr['school'] = isset($formData['location']) ? $formData['location'] : '';
					$error_msg_type = 'google_captcha';
					$insertDataArr['message'] = isset($formData['message']) ? $error_msg_type.' ~ '.$formData['message'] : $error_msg_type;
					$insertDataArr['trial_name'] = isset($formData['trial_name']) ? $formData['trial_name'] : '';
					$insertDataArr['page_url'] = isset($_POST['page_url']) ? $_POST['page_url'] : '';
					$insertDataArr['ip_address'] = isset($ipAddress['client_ip_address']) ? $ipAddress['client_ip_address'] : '';
					$insertDataArr['country_name'] = isset($ipAddress['client_country_name']) ? $ipAddress['client_country_name'] : '';
					$insertDataArr['created_at'] = date('Y-m-d H:i:s');
					
					$this->query_model->insertData("tbl_sp_leads", $insertDataArr);
		   }*/
			
			
			 
			/*if(isset($data['bday_name']) && !preg_match("/^[a-zA-Z ']+$/",$data['bday_name'])) { 
				$error_text = $error_text.' 1';
				$is_error = 1;
				$error_records[1] = 'first name is wrong';
			}
			
			if(isset($data['bday_name']) && !empty($data['bday_name'])){
				$first_name = explode(' ',trim($data['bday_name']));
				
				if(!isset($first_name[1])){
					$is_error = 1;
					$error_text = $error_text.' 66';
					$error_records[66] = 'first name format is wrong';
				}
			}
			
			
			if (strpos($_POST['bday_name'], 'www') !== false || strpos($_POST['bday_name'], '.com') !== false) {
					$error_text = $error_text.' 3';
					$is_error = 1;
					$error_records[3] = 'first name is wrong';
			} */
			
			if (isset($data['bday_name']) && !empty($data['bday_name'])) {

				$data['bday_name'] = trim($data['bday_name']);

				// 1️⃣ Empty check
				if ($data['bday_name'] == '') {
					$is_error = 1;
					$error_text .= ' 1';
					$error_records[1] = 'first name is required';
				}

				// 2️⃣ Block www / .com
				elseif (
					strpos($data['bday_name'], 'www') !== false ||
					strpos($data['bday_name'], '.com') !== false
				) {
					$is_error = 1;
					$error_text .= ' 3';
					$error_records[3] = 'first name is wrong';
				}

				// 3️⃣ Block URLs, numbers, spam
				elseif (preg_match('/(http|https|@|\d|--)/i', $data['bday_name'])) {
					$is_error = 1;
					$error_text .= ' 3';
					$error_records[3] = 'first name is wrong';
				}

				// 4️⃣ Allow only letters, space, apostrophe (NO hyphen)
				elseif (!preg_match("/^[a-zA-Z' ]+$/", $data['bday_name'])) {
					$is_error = 1;
					$error_text .= ' 3';
					$error_records[3] = 'first name is wrong';
				}

				// 5️⃣ Must be full name (at least 2 words)
				else {
					$name_parts = preg_split('/\s+/', $data['bday_name']);

					if (count($name_parts) < 2) {
						$is_error = 1;
						$error_text .= ' 66';
						$error_records[66] = 'first name format is wrong';
					}
				}
			}else{
				$is_error = 1;
				$error_text .= ' 1';
				$error_records[1] = 'first name is required';
			}

			
			
		//	if(isset($data['last_name']) && !preg_match("/^[a-zA-Z ']+$/",$data['last_name'])) { die ($error_text); }
			if(isset($data['bday_email']) && (empty($data['bday_email']) || !preg_match("/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/",$data['bday_email']))) { 
					$error_text = $error_text.' 2';
						$is_error = 1; 
					$error_records[2] = 'email is wrong';
			}else{
					$email_domain = explode("@",$data['bday_email']);
					
					if(isset($email_domain[1]) && !empty($email_domain[1])){
						
						$email_sub_domain = explode(".",$email_domain[1]);
						
						unset($email_sub_domain[0]);
						$email_sub_domain = strtolower(implode('.',$email_sub_domain));
						
						$this->db->select('allowed_email_formats');
						$allowed_email_formats = $this->query_model->getBySpecific('tbl_chargify','id',1); 
						if(!empty($allowed_email_formats)){
							$allowed_formats = explode(',',$allowed_email_formats[0]->allowed_email_formats);
							$matched = array();
							foreach($allowed_formats as $key => $email_format){
								$email_format = strtolower(trim(ltrim(str_replace(' ','',$email_format),'.')));
								if($email_format == $email_sub_domain){
									$matched[$email_format] = $email_format;
								}
							}
							
							if(empty($matched)){
								$error_text = $error_text.' 61'; 
								$is_error = 1;
								$error_records[61] = 'email format is not valid';
							}
						}
					}else{
						$error_text = $error_text.' 62'; 
						$is_error = 1;
						$error_records[62] = 'email format is wrong';
					}
					
				}
			
			
			
			/*if (strpos($_POST['last_name'], 'www') !== false || strpos($_POST['last_name'], '.com') !== false) {
				die($error_text);
			} */
			
			
			/*if(isset($_POST['website']) && $_POST['website'] != ''){
				
				die($error_text." 6");

			}else{
				
				if(!isset($_POST['website'])){
					die($error_text." 16");
				}
			}*/
			
		/*if(isset($_POST) && !empty($_POST)){
			$n = 0;
			foreach($_POST as $key => $val){
				
				if(strstr($key,'x2o3d_')){
					$n = 1;
					$customKeyData = explode('_',$key);
					
					if(isset($customKeyData[1]) && !empty($customKeyData[1])){
						$this->db->where_in('flag',array(1,0));
						$exitUniqueRecord = $this->query_model->getBySpecific( 'tbl_form_unique_ids', 'unique_id',$customKeyData[1]);
						
						if(empty($exitUniqueRecord)){
							$error_text = $error_text.' 4';
							$is_error = 1;
						}else{
							//$this->db->where("unique_id", $uniqueId);
							//$this->db->delete("tbl_form_unique_ids");
							$value=array('flag'=>1);
							$this->db->where('unique_id',$customKeyData[1]);
							$this->db->update('tbl_form_unique_ids',$value);
							
							
						}
						
					}else{
						$error_text = $error_text.' 5';
						$is_error = 1;
					}
				}
			}
			
			if($n == 0){
				$error_text = $error_text.' 6';
						$is_error = 1;
			}
		}
		
			
			if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], base_url()) !== 0) {
				
				$error_text = $error_text.' 7';
				$is_error = 1;
				
			}
				
			
			if($this->session->userdata('website_unique_id')){
				$uniqueId = $this->session->userdata('website_unique_id');
				$this->db->limit(1);
				$exitUniqueId = $this->query_model->getBySpecific( 'tbl_form_unique_ids', 'unique_id',$uniqueId);
				
				if(empty($exitUniqueId)){
					$error_text = $error_text.' 8';
					$is_error = 1;
				}else{
					//$this->db->where("unique_id", $uniqueId);
					//$this->db->delete("tbl_form_unique_ids");
				}
				
			}else{
				$error_text = $error_text.' 9';
				$is_error = 1;
			}*/
			
			if(!isset($_POST['website'])){
				$error_text = $error_text.' 10';
				$is_error = 1;
				$error_records[10] = 'website field is not set in post';
			}else{
				if(!empty($_POST['website'])){
					$error_text = $error_text.' 11';
					$is_error = 1;
					$error_records[11] = 'website field is set with value';
				}
			}
			
			
			/*if(!isset($_POST['firstname'])){
				die("Success! Thank you for your interest. A representative will contact you within 24 hours!..");
			}else{
				if(!empty($_POST['firstname'])){
					die("Success! Thank you for your interest. A representative will contact you within 24 hours!..");
				}
			}*/
			
			
			if(!isset($_POST['fax'])){
				$error_text = $error_text.' 12';
				$is_error = 1;
				$error_records[12] = 'fax field is not set in post';
			}else{
				if(!empty($_POST['fax'])){
					$error_text = $error_text.' 13';
					$is_error = 1;
					$error_records[13] = 'fax field is set with value';
				}
			}
			
			
			
			if(!isset($_POST['comment'])){
				$error_text = $error_text.' 14';
				$is_error = 1;
				$error_records[14] = 'comment field is not set in post';
			}else{
				if(!empty($_POST['comment'])){
					$error_text = $error_text.' 15';
					$is_error = 1;
					$error_records[15] = 'comment field is set with value';
				}
			}
			
			
			
			if(isset($_POST['contact_me_by_phone'])){
				$error_text = $error_text.' 16';
				$is_error = 1;
				$error_records[16] = 'contact by my phone field is not set in post';
			}
			
		  
			
			
			
			
			if(isset($data['last_name']) && !empty($data['last_name'])){
				$error_text = $error_text.' 17';
				$is_error = 1;
				$error_records[17] = 'last name is filled by spam';
			}	
			
			$site_settings = $this->query_model->getbyTable("tblsite");
			//echo '<pre>site_settings'; print_r($site_settings);
			$check_phone_number = 0;
			if($site_settings[0]->international_phone_fields != 1){
				if($site_settings[0]->phone_required == 1){
					if(isset($data['bday_phone']) && !empty($data['bday_phone'])){
						
						preg_match_all('!\d+!', $data['bday_phone'], $matches);
						
						if(isset($matches[0][0]) && !empty($matches[0][0])){
							if($matches[0][0] <= 200){
								$error_text = $error_text.' 18';
								$is_error = 1;
								$error_records[18] = 'phone country code is below to +200 phone code';
							}
						}
						
						$check_phone_number = 1;
						
					}else{
						//$error_text = $error_text.' 19';
						//$is_error = 1;
					}
				}else{
					if(isset($data['bday_phone']) && !empty($data['bday_phone'])){
						preg_match_all('!\d+!', $data['bday_phone'], $matches);
						
						if(isset($matches[0][0]) && !empty($matches[0][0])){
							if($matches[0][0] <= 200){
								$error_text = $error_text.' 20';
								$is_error = 1;
								$error_records[20] = 'phone country code is below to +200 phone code';
							}
						}
						
						$check_phone_number = 1;
					}
				}
				
				
				if($check_phone_number == 1){
					if(strlen($data['bday_phone']) == 14){
						if($data['bday_phone']{0} == "(" && $data['bday_phone']{4} == ")" && $data['bday_phone']{5} == " ")
						{
							
						}else{
							$error_text = $error_text.' 21';
							$is_error = 1;
							$error_records[21] = 'phone number formating is wrong';
						}
						 
					}else{
						$error_text = $error_text.' 22';
						$is_error = 1;
						$error_records[22] = 'phone number size not matched to phone number format size';
					}
				}
				
			}else{
				
				if(isset($data['bday_phone'])){
					if($site_settings[0]->international_phone_masking == 1){
						if(!empty($site_settings[0]->international_phone_masking_format)){
							if(strlen($site_settings[0]->international_phone_masking_format) >= strlen($data['bday_phone'])){
							//if(strlen($site_settings[0]->international_phone_masking_format) >= strlen($data['phone']) || strlen($site_settings[0]->international_phone_masking_format) == (strlen($data['phone'])+1)){
								$lastSpaceadmin = strrpos($site_settings[0]->international_phone_masking_format," ");
								$lastSpacefront = strrpos($data['bday_phone']," ");
								
								$admin_phone_code = explode(' ',$site_settings[0]->international_phone_masking_format);
								$count_admin_phone_code = isset($admin_phone_code[0]) ? strlen($admin_phone_code[0]) : '';
								
								$form_phone_code = explode(' ',$site_settings[0]->international_phone_masking_format);
								$count_form_phone_code = isset($admin_phone_code[0]) ? strlen($admin_phone_code[0]) : '';
								
								
								/*$is_code_match = 0;
								if($count_admin_phone_code == $count_form_phone_code){
									$count_code = $count_admin_phone_code - 1;
									for($i = 0; $i <= $count_code; $i++){
										if($data['bday_phone']{$i} == $site_settings[0]->international_phone_masking_format{$i}){
											$is_code_match = 1;
										}else{
											$is_code_match = 0;
										}
									}	
								}*/
								
								$is_code_match = 0;
								if($count_admin_phone_code == $count_form_phone_code){
									$country_phone_code = $this->query_model->getCountryPhoneCode($site_settings[0]->country_code);
									if($country_phone_code == 44){
										$country_phone_code = '+'.$country_phone_code;
									}
									$count_code = strlen($country_phone_code);
									
									//$count_code = $count_admin_phone_code - 1;
									for($i = 0; $i < $count_code; $i++){
										
										if($data['bday_phone']{$i} == $site_settings[0]->international_phone_masking_format{$i}){
											$is_code_match = 1;
										}else{
											$is_code_match = 0;
										}
									}	
								}
								
								
								
								if($is_code_match == 1 && $lastSpaceadmin == $lastSpacefront){
									//die('sucs');
								}else{
									$error_text = $error_text.' 23';
									$is_error = 1;
									$error_records[23] = 'international phone number masking issue';
								}
							}else{
								$error_text = $error_text.' 24';
								$is_error = 1;
								$error_records[24] = 'international phone number masking not matched to user phone';
							}
						}
					}
				}
			}
			
			
			
			
			 $formData = $this->setFormDataValueInFormat($_POST);
			
			// hunney pot code for check country by ip address
			
			$is_paid_form = (isset($_POST['amount']) && $_POST['amount'] > 0) ? 1 : 0;
			$is_paid_form = 0;
			if($is_paid_form == 0 && $is_error == 0){
				
				/*$this->db->select('allow_countries');
				$allow_countries = $this->query_model->getbyTable("tblsite");
				if($allow_countries[0]->allow_countries == 1){
					
					$ipAddress = $this->query_model->getCountryNameToIpAddress();
					$ipAddressCountry = isset($ipAddress['client_country_name']) ? $ipAddress['client_country_name'] : '';
					
					if(!empty($ipAddressCountry)){
						
						$this->db->where('status',1);
						$countries = $this->query_model->getbyTable("tbl_countries");
						$countryArr = array();
						if(!empty($countries)){
							foreach($countries as $country){
								$countryArr[$country->id] = $country->country_name;
							}
						}
						
						
						if(!empty($countryArr)){
							if(in_array($ipAddressCountry,$countryArr)){
								// write some code here
							}else{
								 $error_text = $error_text.' 27'; 
								 $is_error = 1;
								 $is_country_error = 1;
								 $error_records[27] = $ipAddressCountry.' country not allowed for this site';
							}
						}
					}
					
					
				}*/
			}
			
		
		$spam_check_api = $this->query_model->getbyTable("tbl_spam_api");
		if(!empty($spam_check_api) && $spam_check_api[0]->type == 1 && $is_error == 0){
			
			if($is_paid_form == 0){
				
				if($is_country_error == 0){
						//$ipAddress = $this->query_model->getCountryNameToIpAddress();
						//$client_ip_address = isset($ipAddress['client_ip_address']) ? $ipAddress['client_ip_address'] : '';
						
						$email = isset($_POST['bday_email']) ? $_POST['bday_email'] : '';
						//$client_ip_address = '46.165.245.154';
						$network_type = '';
						$country = '';
						
						$url = "https://api.cleantalk.org/?method_name=spam_check&auth_key=".$spam_check_api[0]->api_key."&email=".$email."&ip=".$client_ip_address;
						//echo $url; die;	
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
							
							$response_data = json_decode($response, true);
							
							
							if(isset($response_data['data'][$client_ip_address]) && !empty($response_data['data'][$client_ip_address])){
								if(isset($response_data['data'][$client_ip_address]['country']) && !empty($response_data['data'][$client_ip_address]['country'])){
									$country_detail = $this->getCountryPhoneCode($response_data['data'][$client_ip_address]['country'],'clean_talk');
									
									if(!empty($country_detail)){
										$client_country_name = strtolower($country_detail);
										
										$this->db->select('id');
										$ip_address_exits = $this->query_model->getBySpecific('tbl_ip_countires','ip_address',$client_ip_address);
										
										if(empty($ip_address_exits)){
											
											$insertIpAddressData = array();
											$insertIpAddressData['ip_address'] = $client_ip_address;
											$insertIpAddressData['country_name'] = ucwords($client_country_name);
											$insertIpAddressData['created_at'] = date('Y-m-d H:i:s');
											
											$this->query_model->insertData("tbl_ip_countires", $insertIpAddressData);
										}
										
										
										$this->db->select('allow_countries');
										$allow_countries = $this->query_model->getbyTable("tblsite");
										if($allow_countries[0]->allow_countries == 1){
											$this->db->where('status',1);
											$countries = $this->query_model->getbyTable("tbl_countries");
											$countryArr = array();
											if(!empty($countries)){
												foreach($countries as $country_data){
													$countryArr[$country_data->id] = strtolower($country_data->country_name);
												}
											}
											
											if(!empty($countryArr)){
												if(in_array($client_country_name,$countryArr)){
													// write some code here
												}else{
													 $error_text = $error_text.' 27'; 
													 $is_error = 1;
													// $is_country_error = 1;
													 $is_spamcheck_error = 1;
													 $error_records[27] = ucwords($client_country_name).' country not allowed for this site';
												}
											}
											
										}
											
									}
								}
							}
							
							
							if(isset($response_data['data'][$client_ip_address]) && !empty($response_data['data'][$client_ip_address])){
								if(isset($response_data['data'][$client_ip_address]['appears'])){
									if($response_data['data'][$client_ip_address]['appears'] == 1){
										$country = isset($response_data['data'][$client_ip_address]['country']) ? $response_data['data'][$client_ip_address]['country'] : '';
										$network_type = isset($response_data['data'][$client_ip_address]['network_type']) ? $response_data['data'][$client_ip_address]['network_type'] : '';
										$error_text = $error_text.' 30'; 
										 $is_error = 1;
										 $is_spamcheck_error = 1;
										  $error_records[30] = 'cleantalk api - ip address  appears value is 1';
										 
									}
								}else{
									$error_text = $error_text.' 31'; 
									 $is_error = 1;
									 $is_spamcheck_error = 1;
									  $error_records[31] = 'cleantalk api - ip address  appear value not giving';
								}
							}else{
								$error_text = $error_text.' 32'; 
								 $is_error = 1;
								 $is_spamcheck_error = 1;
								  $error_records[32] = 'cleantalk api - ip address not giving this ip address reponse';
							}
						}else{
							$error_text = $error_text.' 33'; 
							 $is_error = 1;
							 $is_spamcheck_error = 1;
							 $error_records[33] = 'cleantalk api - ip address  reponse is empty';
						}
						
						if($is_spamcheck_error == 0 && $spam_check_api[0]->is_email_check == 1){
						
						
							$network_type = '';
							$country = '';
							
							$url = "https://api.cleantalk.org/?method_name=email_check&auth_key=".$spam_check_api[0]->api_key."&email=".$email."&ip=".$client_ip_address;
							//echo $url; die;	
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
								
								$response_data = json_decode($response, true);
								//echo '<pre>response_data'; print_r($response_data); 
								if(isset($response_data['data'][$email]['result']) && !empty($response_data['data'][$email]['result'])){
									if($response_data['data'][$email]['result'] == "MX_ERROR" || $response_data['data'][$email]['result'] == "EXISTS"){
										
									}else{
										 $error_text = $error_text.' 70'; 
										 $is_error = 1;
										 $is_spamcheck_error = 1;
										 $error_records[70] = 'cleantalk api - email check response is '.$response_data['data'][$email]['result'];
									}
								}else{
									$error_text = $error_text.' 71'; 
									 $is_error = 1;
									 $is_spamcheck_error = 1;
									 $error_records[71] = 'cleantalk api - not giving this email address reponse';
								}
							}else{
								$error_text = $error_text.' 72'; 
								 $is_error = 1;
								 $is_spamcheck_error = 1;
								 $error_records[72] = 'cleantalk api - email check reponse is empty';
							}
							
							
							
						}
						//echo '<pre>error_records'; print_r($error_records); die;
						if($is_spamcheck_error == 1){
							
							$error_msg_type = '';
							if(!empty($error_records)){
								$error_msg_type .= '<ul>';
								foreach($error_records as $error_key => $error_record){
									$error_msg_type .= '<li>Error '. $error_key.' - '.$error_record.'</li>';
								}
								$error_msg_type .= '</ul>';
							}
							
							
							$insertDataArr['name'] = isset($_POST['bday_name']) ? $_POST['bday_name'] : '';
							$insertDataArr['email'] = isset($_POST['bday_email']) ? $_POST['bday_email'] : '';
							$insertDataArr['phone'] = isset($_POST['bday_phone']) ? $_POST['bday_phone'] : '';
							$insertDataArr['program'] = isset($formData['program']) ? $formData['program'] : '';
							$insertDataArr['school'] = isset($formData['location']) ? $formData['location'] : '';
							$insertDataArr['message'] = isset($formData['message']) ? $error_msg_type.' Message : '.$formData['message'] : $error_msg_type;
							$insertDataArr['trial_name'] = isset($formData['trial_name']) ? $formData['trial_name'] : '';
							$insertDataArr['page_url'] = isset($_POST['page_url']) ? $_POST['page_url'] : '';
							//$insertDataArr['ip_address'] = isset($ipAddress['client_ip_address']) ? $ipAddress['client_ip_address'] : '';
							//$insertDataArr['country_name'] = isset($ipAddress['client_country_name']) ? $ipAddress['client_country_name'] : '';
							$insertDataArr['ip_address'] = isset($client_ip_address) ? $client_ip_address : '';
							$insertDataArr['country_name'] = (isset($client_country_name) && !empty($client_country_name)) ? ucwords($client_country_name) : '';
							$insertDataArr['spam_api_country_name'] = $country;
							$insertDataArr['ip_network_type'] = $network_type;
							$insertDataArr['created_at'] = date('Y-m-d H:i:s');
							//echo '<pre>insertDataArr'; print_r($insertDataArr); die;
							$this->query_model->insertData("tbl_sp_leads", $insertDataArr);
							
						}
						
				}

			}
		}
		
			
		
		if(!empty($error_records) && $is_error == 1 && $is_spamcheck_error == 0){
			$error_msg_type = '<ul>';
			foreach($error_records as $error_key => $error_record){
				$error_msg_type .= '<li>Error '. $error_key.' - '.$error_record.'</li>';
			}
			$error_msg_type .= '</ul>';
			
			//$ipAddress = $this->query_model->getCountryNameToIpAddress();
			
			$insertDataArr = array();
			$insertDataArr['name'] = isset($_POST['bday_name']) ? $_POST['bday_name'] : '';
			$insertDataArr['email'] = isset($_POST['bday_email']) ? $_POST['bday_email'] : '';
			$insertDataArr['phone'] = isset($_POST['bday_phone']) ? $_POST['bday_phone'] : '';
			$insertDataArr['program'] = isset($formData['program']) ? $formData['program'] : '';
			$insertDataArr['school'] = isset($formData['location']) ? $formData['location'] : '';
			$insertDataArr['message'] = isset($formData['message']) ? $error_msg_type.' Message : '.$formData['message'] : $error_msg_type;
			$insertDataArr['trial_name'] = isset($formData['trial_name']) ? $formData['trial_name'] : '';
			$insertDataArr['page_url'] = isset($_POST['page_url']) ? $_POST['page_url'] : '';
			//$insertDataArr['ip_address'] = isset($ipAddress['client_ip_address']) ? $ipAddress['client_ip_address'] : '';
			//$insertDataArr['country_name'] = isset($ipAddress['client_country_name']) ? $ipAddress['client_country_name'] : '';
			$insertDataArr['ip_address'] = isset($client_ip_address) ? $client_ip_address : '';
			$insertDataArr['country_name'] = (isset($client_country_name) && !empty($client_country_name)) ? ucwords($client_country_name) : '';
			
			$insertDataArr['created_at'] = date('Y-m-d H:i:s');
			
			$this->query_model->insertData("tbl_sp_leads", $insertDataArr);
		}	
		if($is_error == 1){
			
			$hunneypot_error_msg = array('hunneypot_error_msg' => $error_text);
			
			$this->session->set_userdata($hunneypot_error_msg);
			
			redirect(@base_url().'site/thank_you');
		}
			
	}
	
	
	
	
	
	public function phoneNumberMaxLength(){
		$this->db->select(array('international_phone_fields'));
		$setting = $this->query_model->getbyTable('tblsite');
		
		$max_length = 14;
		if($setting[0]->international_phone_fields == 1){
			$max_length = 20;
		}
		
		return $max_length;
	}

	public function getPhoneNumberClass(){
		$phone_number_class = '';
		$this->db->select(array('international_phone_fields','international_phone_masking'));
		$setting = $this->query_model->getbyTable('tblsite');
		
		if($setting[0]->international_phone_fields != 1){
			$phone_number_class = 'phone_number';
		}elseif($setting[0]->international_phone_fields == 1 && $setting[0]->international_phone_masking == 1){
			$phone_number_class = 'international_phone_number';
		}
		
		return $phone_number_class;
	}
	
	public function getViemoVideoImage($v_id){
			$img_src = base_url().'images/video_album_cover.jpg';
			$url="https://vimeo.com/api/oembed.json?url=https%3A//vimeo.com/".$v_id;
			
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
					
					$vimeoData = json_decode($response);
					$img_src = isset($vimeoData->thumbnail_url) ? $vimeoData->thumbnail_url : $img_src;
				}
				
			//echo $img_src; die;
			return $img_src;	
			
			/*$vimeoData=file_get_contents($url);
			$vimeoData = json_decode($vimeoData);
			
			$img_src = isset($vimeoData->thumbnail_url) ? $vimeoData->thumbnail_url : '0';
			
			return $img_src;*/
	}
	
	
	// form module frontend
	
	public function checkFormModuleApplyAPI($postData){
			
			$page_url = isset($postData['page_url']) ? $postData['page_url'] : '';
			
			$page_url = $this->query_model->reconstruct_url($page_url);
			
			$page_url = $this->query_model->getFormPageUrl($page_url,$postData);
			
			
			// getting form instance by page url 
			if(isset($postData['trial_offer_cat_id']) && !empty($postData['trial_offer_cat_id'])){
				$this->db->where("action_id",$postData['trial_offer_cat_id']);
			}
			$formInstance = $this->query_model->getbySpecific('tbl_form_instances', 'page_url', $page_url);
			
			
			//echo '<pre>postData'; print_r($postData); die;
			$formCustomData = $this->setFormDataValueInFormat($postData);
			
			$selected_program_id =  isset($formCustomData['program_id']) ? $formCustomData['program_id'] : '';
			$selected_location_id = isset($formCustomData['selected_location_id']) ? $formCustomData['selected_location_id'] : '';
			$appointmentData = array('name'=>$formCustomData['name'],'email'=>$formCustomData['email'],'phone'=>$formCustomData['phone'],'location_id'=>$selected_location_id,'program_id'=>$selected_program_id);
			$this->session->set_userdata('appointmentData',$appointmentData);
			
			$this->session->set_userdata('is_mat_api_apply',0);
			
			
			
			if(!empty($formInstance)){
				
				
				// geeting form model id if not empty form instance
				$form_model_id = isset($formInstance[0]) ? $formInstance[0]->form_module_id : '';
				
				// getting form model detail by form model id
				$formModelDetail = $this->query_model->getbySpecific('tbl_form_modules', 'id', $form_model_id);
				
				//echo '<pre>formModelDetail'; print_r($formModelDetail); die;
				if(!empty($formModelDetail)){
					
					$connectedTypesArr = !empty($formModelDetail[0]->connected_type) ? explode(', ',$formModelDetail[0]->connected_type) : '';
					
				  if(!empty($connectedTypesArr)){
					  
				   foreach($connectedTypesArr as $connectedType){
					
					// selected active campaign tags from form module
					$activeCampaignTagsArr = !empty($formModelDetail[0]->active_campaign_tags) ? unserialize($formModelDetail[0]->active_campaign_tags) : '';
					
					$active_campaign_tags = $this->query_model->getFormModuleTags($activeCampaignTagsArr);
					
					// selected rainmaker tags from form module
					$activeRainmakerTagsArr = !empty($formModelDetail[0]->active_rainmaker_tags) ? unserialize($formModelDetail[0]->active_rainmaker_tags) : '';
					
					$active_rainmaker_tags = $this->query_model->getFormModuleTags($activeRainmakerTagsArr);
					
					// getting webhook apis//
					$webhookApisArr = array();
					
					$this->db->where('published' ,1);
					$webhook_apis = $this->query_model->getByTable('tbl_webhook_apis');
					if(!empty($webhook_apis)){
						foreach($webhook_apis as $webhook_api){
							$webhookApisArr[$webhook_api->id] = $webhook_api->api_name;
						}
					}
					
				
				
				$this->db->select('gdpr_compliant');
				$gdpr_compliant = $this->query_model->getbyTable("tblsite");
				if($gdpr_compliant[0]->gdpr_compliant == 1){
					$gdpr_compliant_checkbox = (isset($_POST['gdpr_compliant_checkbox']) && $_POST['gdpr_compliant_checkbox'] == 1) ? 1 : 0;
				}else{
					$gdpr_compliant_checkbox = 1;
				}
				
				$gdpr_compliant_checkbox = 1;
				
				if($gdpr_compliant_checkbox == 1){
					
					//echo $connectedType; die;
					if($connectedType == 'Active Campaign'){
						
						$this->query_model->saveWebLeadsOnActiveCampaign($postData, $active_campaign_tags, $formModelDetail);	
						
					}elseif($connectedType == 'Kicksite'){
						
						$this->query_model->saveWebLeadsOnKickSite($postData);	
						
					}elseif($connectedType == 'Rainmaker'){
						
						$this->query_model->saveWebLeadsOnRainMark($postData, $active_rainmaker_tags);
						
					}elseif($connectedType == 'MailChimp'){
						
						$this->query_model->saveWebLeadsOnMailChimp($postData, $formModelDetail);
						
					}elseif($connectedType == 'Velocify'){
						
						$this->query_model->saveWebLeadsOnVelocify($postData, $formModelDetail);
						
					}elseif($connectedType == 'Perfectmind'){
						
						$this->query_model->saveWebLeadsOnPerfectmind($postData, $formModelDetail);
						
					}elseif($connectedType == 'MyStudio'){
						
						$this->query_model->saveWebLeadsOnMyStudio($postData);	
						
					}elseif($connectedType == 'MAT'){
						
						//$this->query_model->saveWebLeadsOnMAT($postData);
						$this->session->set_userdata('is_mat_api_apply',1);
						
					}elseif($connectedType == 'Mindbody'){
						
						$this->query_model->saveWebLeadsOnMindbody($postData);
						
					}else{
						/*if(!empty($webhookApisArr) && in_array($formModelDetail[0]->connected_type, $webhookApisArr)){
							$this->query_model->saveWebLeadsOnWebhookApis($postData, $formModelDetail);
						}else{
							return true;
						} */
						
						if(!empty($webhookApisArr)){
							foreach($webhookApisArr as $webhook_api){
								if($webhook_api  == $connectedType){
									//echo $webhook_api.'=======>'.$connectedType; die;
									$this->query_model->saveWebLeadsOnWebhookApis($postData, $formModelDetail,$webhook_api);
								}
								
							}
						}
					}
				}
					 }
					}
				}
			}
		
	}
	
	public function getFormModuleTags($tag_ids = null){
		$tag_lists = array();
		
		if(!empty($tag_ids)){
			
			// tag ids of specify form module;
			foreach($tag_ids as $id){
				
				// getting record by tag id
				$tagDetail = $this->query_model->getbySpecific('tbl_form_tags', 'id', $id);
				
				$tag_lists[] = !empty($tagDetail) ? $tagDetail[0]->tag : '';
			}
			
		}
		
		$tags = !empty($tag_lists) ? $tag_lists : '';
		
		return $tags;
		
	}
	
	
	public function formModuleTagsInSerializeForApis($tagsLists = null){
		$tags = '';
				if(!empty($tagsLists)){
					$total_tags = count($tagsLists);
					$n = 1;
					foreach($tagsLists as $val){
						if($n < $total_tags){
							$tags .= $val.',';
						}else{
							$tags .= $val;
						}
						
					$n++;
					}
				}
		$tags = !empty($tags) ? $tags : false;
		
		return $tags;
	}
	
	
	public function saveWebLeadsOnMailChimp($postData, $formModelDetail){
		
		$check_mailchimp = $this->query_model->getbySpecific('tblmailchimp', 'id', 1);
		
		// set form all values in a format way
		$formData = $this->setFormDataValueInFormat($postData);
		
		
		if(!empty($check_mailchimp) && $check_mailchimp[0]->type == 1){

			$mailchimp_type = $check_mailchimp[0]->type;

			$mailchimp_template_id = $formModelDetail[0]->mailchimp_template_id;

			$mailchimp_api_key =  $check_mailchimp[0]->api_key;

			//$mailchimp_template_id = '0096b81a9d'; // dcook3-ApollosMA
		
			include_once 'MailChimp.php';

			if (!empty($formData['name']) || !empty($formData['email'])) {
				
				$program_name = !empty($formData['program']) ? $formData['program'] : 'N/A';
				
				$trial_id = isset($postData['trial_id']) ? $postData['trial_id'] : '';
				$planDetail = $this->query_model->getTrialOfferDetailById($trial_id);
				
				$mc = new \Drewm\MailChimp($mailchimp_api_key);
				
				$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
				$first_name = 'N/A';
				$last_name = 'N/A';
				if(!empty($full_name)){
					$user_full_name = explode(' ',$full_name);
					$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
					
					if(!empty($user_full_name)){
						unset($user_full_name[0]);
					}
					$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
				}
				
				$mvars = array('optin_ip'=> $_SERVER['REMOTE_ADDR'], 'FNAME' => $first_name,'LNAME'=>$last_name,'TRIALOFFER' =>$planDetail['trial_type'],'AMOUNT' =>$planDetail['amount'],'PROGRAM' =>$program_name,'SCHOOL' =>$formData['location']);
				
				$result = $mc->call('lists/subscribe', array(

						'id'                => $mailchimp_template_id,

						'email'             => array('email'=>$formData['email']),

						'merge_vars'        => $mvars,

						'double_optin'      => false,

						'send_welcome'      => false

					)

				);
				
				//echo '<pre>result'; print_r($result); die;
			}
		}
	}
	
	
	
	public function saveWebLeadsOnVelocify($postData, $formModelDetail){
		
		$check_velocify = $this->query_model->getbySpecific('tbl_velocify', 'id', 1);
		
		if(!empty($check_velocify) && $check_velocify[0]->type == 1){
			if(!empty($check_velocify[0]->url)){
				
				$url = $check_velocify[0]->url;
				
				// set form all values in a format way
				$formData = $this->setFormDataValueInFormat($postData);
				
				$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
				$first_name = 'N/A';
				$last_name = 'N/A';
				if(!empty($full_name)){
					$user_full_name = explode(' ',$full_name);
					$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
					
					if(!empty($user_full_name)){
						unset($user_full_name[0]);
					}
					$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
				}
				// here we define the data we are posting in order to perform an update
				$post = array(
					'name'  => urlencode($first_name),
					'last_name' => urlencode($last_name),
					'email'  => urlencode($formData['email']),
					'phone' => urlencode($formData['phone']),
					'location' => urlencode($formData['location']),
					'program' => urlencode($formData['program']),
					'message' => urlencode($formData['message']),
					
				); 
				//echo '<prE>post'; print_r($post); die;
				
				
				  $ch = curl_init();
				  $postvars = '';
				  foreach($post as $key=>$value) {
					$postvars .=  "&".$key . "=" . $value;
				  }
				  
				  $url = $url.$postvars;
				 
				
				$request = curl_init($url); // initiate curl object
				curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
				curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
				curl_setopt($request, CURLOPT_POSTFIELDS, $post); // use HTTP POST to send form data
				curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
				curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);
				
				$response = (string)curl_exec($request); // execute curl post and store results in $response

					
				//echo '<pre>curl_getinfo==>';print_r(curl_getinfo($request));
				//echo '<pre>curl_error==>';print_r(curl_error($request));
				// additional options may be required depending upon your server configuration
				// you can find documentation on curl options at http://www.php.net/curl_setopt
				curl_close($request); // close curl object
			
				//echo '<pre>response'; print_r($response); die;
				/*if ( !$response ) {
					die('Nothing was returned. Do you have a connection to Email Marketing server?');
				} */
				
			}
		}
		

	}
	
	
	
	public function checkFormModuleAutoResponder($postData, $extraContentArr = null){
			
			$result = array();
			$formData = $this->query_model->setFormDataValueInFormat($postData);
			
			$page_url = isset($postData['page_url']) ? $postData['page_url'] : '';
		    
		    $page_url = $this->query_model->reconstruct_url($page_url);
		    
			$page_url = $this->query_model->getFormPageUrl($page_url,$postData);
			
			$mail_payment_status = (isset($extraContentArr['mail_payment_status']) && !empty($extraContentArr['mail_payment_status'])) ? $extraContentArr['mail_payment_status'] : '';
			$mail_type_payment = (isset($extraContentArr['mail_type_payment']) && !empty($extraContentArr['mail_type_payment'])) ? $extraContentArr['mail_type_payment'] : '';
			
			
			//$page_url = '/promo/regional-tournament-registration-2';
			//echo $page_url; die;
			
			// getting form instance by page url 
			if(isset($postData['trial_offer_cat_id']) && !empty($postData['trial_offer_cat_id'])){
				$this->db->where("action_id",$postData['trial_offer_cat_id']);
			}
			$formInstance = $this->query_model->getbySpecific('tbl_form_instances', 'page_url', $page_url);
			//echo '<prE>formInstance'; print_R($formInstance); die;
			if(!empty($formInstance)){
				// geeting form model id if not empty form instance
				$form_model_id = isset($formInstance[0]) ? $formInstance[0]->form_module_id : '';
				
				// getting form model detail by form model id
				$formModelDetail = $this->query_model->getbySpecific('tbl_form_modules', 'id', $form_model_id);
				//echo '<pre>formModelDetail'; print_r($formModelDetail); die;
				if(!empty($formModelDetail)){
					$connectedTypesArr = !empty($formModelDetail[0]->connected_type) ? explode(', ',$formModelDetail[0]->connected_type) : '';
					$connected_type = (isset($connectedTypesArr[0]) && isset($connectedTypesArr[0])) ? $connectedTypesArr[0] : '';
					
					if(!empty($connected_type)){
						// Email Response according form module connect type
						$result['admin_email'] = $this->query_model->getAutoResponderResponseToApis($connected_type, 'admin',$formModelDetail[0]->user_email_option);
						$result['customer_email'] = $this->query_model->getAutoResponderResponseToApis($connected_type, 'customer',$formModelDetail[0]->user_email_option);
						
						
						// ADMIN AUTO RESPONDER
						if($mail_payment_status == "failed" && !empty($mail_type_payment)){
							$this->db->where('type','admin');
							$adminAutoRespoder =  $this->query_model->getbySpecific('tbl_form_autoresponders', 'mail_type', $mail_type_payment);
						}else{
							$adminAutoRespoder =  $this->query_model->getbySpecific('tbl_form_autoresponders', 'id', $formModelDetail[0]->admin_auto_responder_id);
						}
						
						
						//echo '<pre>formModelDetail'; print_r($adminAutoRespoder); die;
						$result['admin_auto_responder'] = $this->query_model->getReplaceAutoRenponderContent($adminAutoRespoder, $formData, $extraContentArr);
						$result['admin_email_subject'] = $this->query_model->getReplaceAutoRenponderEmailSubject($adminAutoRespoder, $formData, $extraContentArr);
						
						//CUSTOMER AUTO RESPONDER
						if($mail_payment_status == "failed" && !empty($mail_type_payment)){
							/*$this->db->where('type','customer');
							$customerAutoRespoder =  $this->query_model->getbySpecific('tbl_form_autoresponders', 'mail_type', $mail_type_payment);*/
							
							$result['customer_email'] = 0;
							$result['customer_email_subject'] = "";
							$result['customer_auto_responder'] = "";
						}else{
							$customerAutoRespoder =  $this->query_model->getbySpecific('tbl_form_autoresponders', 'id', $formModelDetail[0]->customer_auto_responder_id);
							
							$result['customer_auto_responder'] = $this->query_model->getReplaceAutoRenponderContent($customerAutoRespoder, $formData, $extraContentArr);
							$result['customer_email_subject'] = $this->query_model->getReplaceAutoRenponderEmailSubject($customerAutoRespoder, $formData, $extraContentArr);
						}
						
						
						
						//EMAIL SIGNATURE 
						$emailSignature =  $this->query_model->getbySpecific('tbl_form_emailsignatures', 'location_id', $formModelDetail[0]->email_signature_location_id);
						
						$result['email_signature'] = $this->query_model->getReplaceAutoRenponderContent($emailSignature, $formData, $extraContentArr);
					
					}
					
				}
			}
		//echo '<pre>result'; print_r($result); die;		
		
		return $result;
	}
	
	
	public function getReplaceAutoRenponderContent($detail = null, $formData, $extraContentArr= null){
		$result = '';
		
		if(!empty($detail)){
			$description = isset($detail[0]->description) ? $detail[0]->description : $detail[0]->signature_text;
			
			$content = $this->query_model->getMetaDescReplace($description);
			
			$result = $this->query_model->replaceAutoResponderVaribles($content, $formData, $extraContentArr);
			
		}
		
		return $result;
			
	}
	
	public function getReplaceAutoRenponderEmailSubject($detail = null, $formData, $extraContentArr= null){
		$result = '';
		
		if(!empty($detail)){
			$description = $detail[0]->subject;
			
			$content = $this->query_model->getMetaDescReplace($description);
			
			$result = $this->query_model->replaceAutoResponderVaribles($content, $formData, $extraContentArr);
			
			
		}
		
		return $result;
			
	}
	
	
	public function replaceAutoResponderVaribles($content, $formData, $extraContentArr){
		
		
		
		$nylas_event_id = (isset($formData['nylas_event_id']) && !empty($formData['nylas_event_id'])) ? $formData['nylas_event_id'] : '';
		$nylas_event_title = '';
		$nylas_event_location = '';
		$nylas_event_start_time = '';
		$nylas_event_end_time = '';
		$nylas_event_timezone = '';
		$nylas_event_owner_name = '';
		$nylas_event_owner_email = '';
		$nylas_event_participant_name = '';
		$nylas_event_participant_email = '';
		$nylas_event_cancel_url = '';
		$nylas_event_reschedule_url = '';
		$nylas_event_site_logo = '';
		if(!empty($nylas_event_id)){
			$participant_email = (isset($formData['participant_email']) && !empty($formData['participant_email'])) ? $formData['participant_email'] : '';
		   
		    if(!empty($participant_email)){
		        $this->db->where('participant_email',$participant_email);
		    }
			$eventDetail = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$nylas_event_id);
			if(!empty($eventDetail)){
				$eventDetail = $eventDetail[0];
				
				$nylas_api_detail = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
				
				$this->db->select(array('email'));
				$site_setting = $this->getbyTable("tblsite");
				
				$this->db->select(array('meta_school_owner_name'));
				$metavariable = $this->getbyTable("tblmetavariable");
			
				
				$appointment_calendar_api = $this->query_model->appointment_calendar_api();
				
				$nylas_event_owner_email = $site_setting[0]->email;
				
				if($appointment_calendar_api['type'] == 1 && $appointment_calendar_api['calendar_api'] == "dojo_calendar"){
					
					$this->db->select(array('title','timezone'));
					$scheduler_detail = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','id',$eventDetail->schedular_id);
					
					//$nylas_event_title = !empty($scheduler_detail) ? $scheduler_detail[0]->title : '';
					$nylas_event_owner_name = !empty($metavariable) ? $metavariable[0]->meta_school_owner_name : '';
					$nylas_event_timezone = !empty($scheduler_detail) ? $scheduler_detail[0]->timezone : $this->query_model->getCurrentDateTimeZone();
				}else{
					//$nylas_event_title = $eventDetail->event_title;
					$nylas_event_owner_name = !empty($nylas_api_detail) ? $nylas_api_detail[0]->school_owner_name : '';
					$nylas_event_timezone = $this->query_model->getCurrentDateTimeZone();
				}
				
				$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($eventDetail->location_id);
				
				if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
					
					$this->db->select(array('id','nylas_calendar_school_owner_name','email'));
					$contact_detail = $this->query_model->getBySpecific('tblcontact','id',$multi_nylas_result['location_id']);
					
					$nylas_event_owner_name = !empty($contact_detail) ? $contact_detail[0]->nylas_calendar_school_owner_name : $nylas_event_owner_name;
					
					$nylas_event_owner_email = !empty($contact_detail) ? $contact_detail[0]->email : $nylas_event_owner_email;
					
				}
				
				
				$nylas_event_title = $eventDetail->event_title;
				$nylas_event_location = $eventDetail->event_location;
				$nylas_event_start_time = date('l M. jS, h:i a',strtotime($eventDetail->start_time));
				$nylas_event_end_time = date('l M. jS, h:i a',strtotime($eventDetail->end_time));
				
				$nylas_event_owner_name = $nylas_event_owner_name;
				$nylas_event_owner_email = $nylas_event_owner_email;
				$nylas_event_participant_name = $eventDetail->participant_name;
				$nylas_event_participant_email = $eventDetail->participant_email;
				
			}
		}
		
		
		$this->db->select(array('meta_school_owner_name','url'));
		$metaVaribles = $this->query_model->getbySpecific('tblmetavariable','id',1);
		$school_owner_name = $metaVaribles[0]->meta_school_owner_name;
		$school_website_url = $metaVaribles[0]->url;
		
		
		$multiLocation =  $this->query_model->getbyTable("tblconfigcalendar");
		if($multiLocation[0]->field_value == 1){
			$locationDetail = $this->query_model->getbySpecific("tblcontact", 'name', $formData['location']);
			if(empty($locationDetail)){
				$locationDetail = $this->query_model->getMainLocation("tblcontact");
			}
		}else{
			$locationDetail = $this->query_model->getMainLocation("tblcontact");
		}
		
		//echo '<pre>locationDetail'; print_r($locationDetail); die;
		$locationDetail = $locationDetail[0];
		
		$site_setting = $this->query_model->getbyTable("tblsite");
		
		//Some Extra content //
	
		$dojocart_title = '';
		$dojocart_quantity = '';
		$dojocart_amount = '';
		$dojocart_coupon_name = '';
		$dojocart_custom_fields = '';
		$dojocart_coupon_discount = '';
		$upsell_list = '';
		$dojocart_item_list = '';
		$birthday_title = '';
		$birthday_msg = '';
		$payment_result = '';
		$trial_offer_name = '';
		$trial_offer_amount = '';
		$trial_offer_type = '';
		$trial_upsell_name = '';
		$trial_upsell_amount = '';
		$trial_coupon_name = '';
		$trial_coupon_discount = '';
		$bdy_reserve_or_schedule = '';
		$otp_code = '';
		$pdfLink = '';
		$child_name = isset($formData['child_name']) ? $formData['child_name'] : '';
		$child_age = isset($formData['child_age']) ? $formData['child_age'] : '';
		$child_address = isset($formData['child_address']) ? $formData['child_address'] : '';
		$child_dob = isset($formData['child_dob']) ? date('M d, Y', strtotime($formData['child_dob'])) : '';
		
		
		$view_message_link = (isset($formData['twilio_msg_user_id']) && !empty($formData['twilio_msg_user_id'])) ? 'To reply click : '.base_url().'admin/sms/chat/'.strtr(base64_encode($formData['twilio_msg_user_id']), '+/', '-_') : '';
		
		
		if(!empty($extraContentArr) && isset($extraContentArr)){
			$otp_code = isset($extraContentArr['otp_code']) ? $this->query_model->getMetaDescReplace($extraContentArr['otp_code']) : '';
			$dojocart_title = isset($extraContentArr['dojocart_title']) ? $this->query_model->getMetaDescReplace($extraContentArr['dojocart_title']) : '';
			$dojocart_quantity = isset($extraContentArr['dojocart_quantity']) ? $extraContentArr['dojocart_quantity'] : '';
			$dojocart_amount = isset($extraContentArr['dojocart_amount']) ? $extraContentArr['dojocart_amount'] : '';
			$dojocart_coupon_name = isset($extraContentArr['dojocart_coupon_name']) ? $extraContentArr['dojocart_coupon_name'] : '';
			$dojocart_coupon_discount = (isset($extraContentArr['dojocart_coupon_discount']) && !empty($extraContentArr['dojocart_coupon_discount'])) ? '$'.$extraContentArr['dojocart_coupon_discount'] : '';
			$upsell_list = isset($extraContentArr['upsell_list']) ? $extraContentArr['upsell_list'] : '';
			$dojocart_item_list = isset($extraContentArr['dojocart_item_list']) ? $extraContentArr['dojocart_item_list'] : '';
			$payment_result = isset($extraContentArr['paymentResult']) ? $extraContentArr['paymentResult'] : '';
			
			
			//trial offer keywords
			$trial_offer_name = isset($extraContentArr['trial_offer_name']) ? $this->query_model->getMetaDescReplace($extraContentArr['trial_offer_name']) : '';
			$trial_offer_amount = isset($extraContentArr['trial_offer_amount']) ? $extraContentArr['trial_offer_amount'] : '';
			$trial_offer_type = isset($extraContentArr['trial_offer_type']) ? $extraContentArr['trial_offer_type'] : '';
			$trial_upsell_name = isset($extraContentArr['trial_upsell_name']) ? $this->query_model->getMetaDescReplace($extraContentArr['trial_upsell_name']) : '';
			$trial_upsell_amount = isset($extraContentArr['trial_upsell_amount']) ? $extraContentArr['trial_upsell_amount'] : '';
			$trial_coupon_name = isset($extraContentArr['trial_coupon_name']) ? $extraContentArr['trial_coupon_name'] : '';
			$trial_coupon_discount = (isset($extraContentArr['trial_coupon_discount']) && !empty($extraContentArr['trial_coupon_discount'])) ? '$'.$extraContentArr['trial_coupon_discount'] : '';
			$bdy_reserve_or_schedule = isset($extraContentArr['bdy_reserve_or_schedule']) ? $extraContentArr['bdy_reserve_or_schedule'] : '';
			
			if(isset($extraContentArr['bdy_call_or_schedule'])){
				$birthday_title = ($extraContentArr['bdy_call_or_schedule']=='call') ? 'Call Me With More Information' : 'Schedule a Birthday Party';
				
				$bdy_party_date = isset($extraContentArr['bdy_party_date']) ? $extraContentArr['bdy_party_date'] : '';
				$bdy_guest = isset($extraContentArr['bdy_guest']) ? $extraContentArr['bdy_guest'] : '';
				
				$birthday_msg = ($extraContentArr['bdy_call_or_schedule']=='schecdule') ? 'We are interested in scheduling a birthday on '.$bdy_party_date.'.</p><p>Expected number of guests is '.$bdy_guest : '';
			}
			
			
			if(isset($extraContentArr['dojocart_custom_fields']) && !empty($extraContentArr['dojocart_custom_fields'])){
					foreach($extraContentArr['dojocart_custom_fields'] as $key => $val){

							$this->db->select(array('id','label_text','type'));
							$custom_field_detail = $this->query_model->getBySpecific('tbl_dojocart_custom_fields', 'id', $key);
							
							if(!empty($custom_field_detail)){
								if($custom_field_detail[0]->type == "checkbox"){
									$dojocart_custom_fields .= $custom_field_detail[0]->label_text.': ';
									if(!empty($val)){
										$i = 1;
										foreach($val as $k => $v){
											$dojocart_custom_fields .= ($i < count($val)) ? $v.', ' : $v;
										$i++;
										}
										$dojocart_custom_fields .= '<br/>';
									}
									
								}else{
									$dojocart_custom_fields .= $custom_field_detail[0]->label_text.': '.$val.'<br/>';
								}
								
							}
							
						}
				}
			
			if(isset($extraContentArr['pdfLink']) && !empty($extraContentArr['pdfLink'])){
				$pdf_url = $extraContentArr['pdfLink'];
				$pdfLink = '<a href="'.$pdf_url.'">Click here to view this in a printable form</a>';
			}
		}
		$dojocart_custom_fields = !empty($dojocart_custom_fields) ? trim($dojocart_custom_fields) : '';
		//echo $dojocart_custom_fields; die;
		
		$school_facebook_url = $site_setting[0]->fb;
		
		$phone = $formData['phone'];
		if(isset($formData['multi_twilio_result']) && !empty($formData['multi_twilio_result'])){
			if(isset($formData['multi_twilio_result']['country_phone_code']) && !empty($formData['multi_twilio_result']['country_phone_code'])){
				
				if (substr($phone, 0, 1) === '0') {
					$phone = substr($phone, 1);
				}
				
				if (strpos($phone, $formData['multi_twilio_result']['country_phone_code']) !== false){
					// write some code here..
				}else{
					$phone = ($formData['multi_twilio_result']['country_phone_code'] != '+1') ? $formData['multi_twilio_result']['country_phone_code'].$phone : $phone;
				}
				
			}
		}else{
			if(isset($site_setting[0]->phone_required)){
				$phone_required = $site_setting[0]->phone_required;
				$international_phone_fields = $site_setting[0]->international_phone_fields;
				$international_phone_masking = $site_setting[0]->international_phone_masking;
				$site_country_code = $site_setting[0]->country_code;
				if($site_country_code == "GB"){
					if($phone_required == 1 && $international_phone_fields == 1 && $international_phone_masking == 0){
						if (substr($phone, 0, 1) === '0') {
							
						}else{
							$phone = '0'.$phone;
						}
					}
				}
			}
		}
		
		$program_name = $formData['program'];
		if(isset($formData['forms_programs_dropdown_ages']) && $formData['forms_programs_dropdown_ages'] == 1){
			$program_name = (isset($formData['program_name_with_age']) && !empty($formData['program_name_with_age'])) ? $formData['program_name_with_age'] : $program_name;
		}
		
		
		$result = str_replace(
							array('#FIRSTNAME', '#LASTNAME', '#EMAIL', '#PHONE', '#LOCATION', '#PROGRAM', '#MESSAGE', '#SITE_TITLE','#SCHOOL_OWNER_NAME','#CONTACT_NAME', '#CONTACT_ADDRESS', '#CONTACT_SUITE', '#CONTACT_CITY', '#CONTACT_STATE', '#CONTACT_ZIP', '#CONTACT_PHONE', '#DOJOCART_TITLE', '#DOJOCART_UPSELLS_LIST', '#DOJOCART_AMOUNT', '#DOJOCART_QUANTITY', '#BIRTHDAY_PARTY_TITLE', '#BIRTHDAY_CALL_OR_SCHEDULE','#PAYMENT_RESULT','#TRIAL_NAME','#TRIAL_TYPE','#TRIAL_AMOUNT','#TRIAL_UPSELL_NAME','#TRIAL_UPSELL_AMOUNT','#TRIAL_COUPON_NAME','#TRIAL_COUPON_DISCOUNT','#DOJOCART_COUPON_NAME','#DOJOCART_COUPON_DISCOUNT','#DOJOCART_CUSTOM_FIELDS','#SUMMER_CAMP_RESERVE_OR_SCHEDULE','#PRINT_PDF','#DOJOCART_MULTI_ITEMS_LIST','#CHILD_NAME','#CHILD_AGE','#CHILD_ADDRESS','#CHILD_DOB','#VIEW_MESSAGE_LINK','#SCHOOL_URL','#EVENT_TITLE','#EVENT_OWNER_NAME','#EVENT_LOCATION','#EVENT_PARTICIPANT_NAME','#EVENT_PARTICIPANT_EMAIL','#EVENT_START_TIME','#EVENT_END_TIME','#EVENT_TIMEZONE','#EVENT_OWNER_EMAIL','#SCHOOL_FACEBOOK_URL','#OTP_CODE'),
							array($formData['name'], $formData['last_name'], $formData['email'], $phone, $formData['location'], $program_name, $formData['message'], $site_setting[0]->title, $school_owner_name, $locationDetail->name, $locationDetail->address, $locationDetail->suite, $locationDetail->city, $locationDetail->state, $locationDetail->zip, $locationDetail->phone,$dojocart_title,$upsell_list,$dojocart_amount,$dojocart_quantity, $birthday_title, $birthday_msg,$payment_result,$trial_offer_name,$trial_offer_type,$trial_offer_amount,$trial_upsell_name,$trial_upsell_amount,$trial_coupon_name,$trial_coupon_discount,$dojocart_coupon_name,$dojocart_coupon_discount,$dojocart_custom_fields,$bdy_reserve_or_schedule,$pdfLink,$dojocart_item_list,$child_name,$child_age,$child_address,$child_dob,$view_message_link,$school_website_url,$nylas_event_title,$nylas_event_owner_name,$nylas_event_location,$nylas_event_participant_name,$nylas_event_participant_email,$nylas_event_start_time,$nylas_event_end_time,$nylas_event_timezone,$nylas_event_owner_email,$school_facebook_url,$otp_code), 
							$content
							);
		
		
		return $result;
	}
	
	public function getAutoResponderResponseToApis($connect_type, $user_type,$user_email_option){
		$result = 0;
		
		if(!empty($connect_type)){
			
			/*if($connect_type == "Kicksite" || $connect_type == "Rainmaker"){
				$result = 1;
			}elseif($connect_type == "MailChimp"){
				$result = ($user_type == 'admin') ? 1 : 0;
			}elseif($connect_type == "Active Campaign"){
				$result = 0;
			}	*/
				
			if($connect_type == "Active Campaign" || $connect_type == "MailChimp" || $connect_type == "Kicksite" || $connect_type == "Rainmaker" || $connect_type == "Velocify" || $connect_type == "MyStudio" || $connect_type == "MAT"){
				$result = 1;
				if($user_type == "customer"){
					$result = ($user_email_option == 1) ? 1: 0;
				}
			}elseif($connect_type == "local"){
				$result = 1;
			}elseif($connect_type == "No AutoResponders"){
				$result = ($user_type == 'admin') ? 1 : 0;
			}else{
				// getting webhook apis//
				$webhookApisArr = array();
				
				$this->db->where('published' ,1);
				$webhook_apis = $this->query_model->getByTable('tbl_webhook_apis');
				if(!empty($webhook_apis)){
					foreach($webhook_apis as $webhook_api){
						$webhookApisArr[$webhook_api->id] = $webhook_api->api_name;
					}
				}
				
				if(!empty($webhookApisArr) && in_array($connect_type, $webhookApisArr)){
					$result = 1;
				}
				
			}
		}
		
		return $result;
	}
	
	
	public function getConatctPageSlug($location_id = null){
		
		$contact_slug = $this->query_model->getbySpecific('tblmeta', 'id', 38);
		
		$multiLocation =  $this->query_model->getbyTable("tblconfigcalendar");
		if($multiLocation[0]->field_value == 1){
			if(!empty($location_id)){
				$locationDetail = $this->query_model->getbySpecific('tblcontact', 'id', $location_id);
			}else{
				$locationDetail = $this->query_model->getMainLocation();
			}
			$url = !empty($locationDetail) ? '/'.$contact_slug[0]->slug.'/'.$locationDetail[0]->slug : '/';
		}else{
			$locationDetail = $this->query_model->getMainLocation("tblcontact");
			$url = !empty($locationDetail) ? '/'.$contact_slug[0]->slug : '/';
		}
		
		return $url;
	}
	
	public function getExtraContent($content = null){
		
		return $content;
	}
	
	// getting trial offer detail by trial id
	public function getTrialOfferDetailById($trial_id = null){
		$result  = array();
		$result['trial_type'] = 'N/A';
		$result['amount'] = '';
		if(!empty($trial_id)){
			$detail  =$this->query_model->getBySpecific($this->query_model->getTrialSpecialOffersTableName(), 'id', $trial_id);
			if(!empty($detail)){
				$result['trial_type'] = ($detail[0]->trial == 1) ? 'PAID' : 'FREE';
				$result['amount'] = ($detail[0]->trial == 1) ? $detail[0]->amount : '';
			}
		}
		
		return $result;
	}
	
	
	
	
	// 18 april 2017 form module function//
	public function getFormIntancesForTags($tag_id, $tag_type){
		$form_instances = array();
		
		
		if($tag_type == 'active_campaign'){
			$this->db->where('active_campaign_tags != ', '');
			$form_modules = $this->query_model->getByTable('tbl_form_modules');
		}elseif($tag_type == 'rainmaker'){
			$this->db->where('active_rainmaker_tags != ', '');
			$form_modules = $this->query_model->getByTable('tbl_form_modules');
		}elseif($tag_type == "webhook_outgoing_apis"){
			$this->db->where('email_webhook_api_tags != ', '');
			$this->db->or_where('crm_webhook_api_tags != ', ''); 
			$form_modules = $this->query_model->getByTable('tbl_form_modules');
		}
		
		if(!empty($form_modules)){
			foreach($form_modules as $form_module){
				$connectedTypesArr = !empty($form_module->connected_type) ? explode(', ',$form_module->connected_type) : '';
				
				if(!empty($connectedTypesArr)){
					if($tag_type == 'active_campaign' && in_array('Active Campaign',$connectedTypesArr)){
						$active_campaign_tags = !empty($form_module->active_campaign_tags) ? unserialize($form_module->active_campaign_tags) :'';
						if(!empty($active_campaign_tags) && in_array($tag_id, $active_campaign_tags)){
							$form_instances[] = $form_module;
						}
					}elseif($tag_type == 'rainmaker' && in_array('Rainmaker',$connectedTypesArr)){
						$rainmakerTags = !empty($form_module->active_rainmaker_tags) ? unserialize($form_module->active_rainmaker_tags) :'';
						
						if(!empty($rainmakerTags) && in_array($tag_id, $rainmakerTags)){
							$form_instances[] = $form_module;
						}
					}elseif($tag_type == "webhook_outgoing_apis"){
						$tagDetail = $this->query_model->getBySpecific('tbl_form_tags','id',$tag_id);
						if(!empty($tagDetail)){
							$connectedWebhooks = !empty($tagDetail[0]->webhook_apis) ? unserialize($tagDetail[0]->webhook_apis) : '';
							if(!empty($connectedWebhooks)){
								foreach($connectedWebhooks as $webhook_id){
									$webhookDetail = $this->query_model->getBySpecific('tbl_webhook_apis','id',$webhook_id);
									
									if(!empty($webhookDetail)){
										if(in_array($webhookDetail[0]->api_name,$connectedTypesArr)){
											if($webhookDetail[0]->api_type == "Email Auto-Responders"){
												$email_webhook_api_tags = !empty($form_module->email_webhook_api_tags) ? unserialize($form_module->email_webhook_api_tags) :'';
											
												if(!empty($email_webhook_api_tags) && in_array($tag_id, $email_webhook_api_tags)){
													$form_instances[] = $form_module;
												}
											}elseif($webhookDetail[0]->api_type == "CRM"){
												$crm_webhook_api_tags = !empty($form_module->crm_webhook_api_tags) ? unserialize($form_module->crm_webhook_api_tags) :'';
											
												if(!empty($crm_webhook_api_tags) && in_array($tag_id, $crm_webhook_api_tags)){
													$form_instances[] = $form_module;
												}
											}
											
										}
									}
									
									//echo '<pre>webhookDetail'; print_r($webhookDetail); die;
								}
							}
						}
					}
				}
				
			}
		}
		//echo '<pre>form_instances'; print_r($form_instances); die;
		return $form_instances;
	}
	
	
	
	
	
	public function saveWebLeadsOnWebhookApis($postData, $formModelDetail,$connected_type){
		
		/*echo '<pre>postData'; print_r($postData); 
		echo '<pre>formModelDetail'; print_r($formModelDetail); 
		echo '<pre>connected_type'; print_r($connected_type); 
		die;*/
		
		// set form all values in a format way
		$formData = $this->setFormDataValueInFormat($postData);
		
		if(!empty($formModelDetail)){
			$formModelDetail =  $formModelDetail[0];
			
			$multiWebhook = $this->query_model->checkMultiWebhookIsOn();
			
			
			$webhookApiDetail = $this->query_model->getBySpecific('tbl_webhook_apis', 'api_name', $connected_type);
			
			if($multiWebhook == 1){
				$mainWebhookApiDetail = $this->query_model->getBySpecific('tbl_webhook_apis', 'api_name', $connected_type);
				
				if(!empty($mainWebhookApiDetail)){
					//echo $mainWebhookApiDetail[0]->id.'===>'.$postData['location_id']; die;
					if(isset($formData['selected_location_id']) && !empty($formData['selected_location_id'])){
						$this->db->where('location_id',$formData['selected_location_id']);
						$webhookApi = $this->query_model->getBySpecific('tbl_webhook_apis', 'parent_id', $mainWebhookApiDetail[0]->id);
						
						if(!empty($webhookApi)){
							$webhookApiDetail = $webhookApi;
						}
					}
					
				}
				
			}
			
			
			if(!empty($webhookApiDetail)){
				
				$winnerMaCramApi = 0;
				$EFC_AquilaApi = 0;
				$goHighLevelApi = 0;
				
				if(!empty($webhookApiDetail[0]->api_name)){
					if (strpos($webhookApiDetail[0]->api_name, 'WinnerMA CRM') !== false) {
						$winnerMaCramApi = 1;
					}elseif (strpos($webhookApiDetail[0]->api_name, 'EFC Aquila') !== false) {
						$EFC_AquilaApi = 1;
					}elseif (strpos($webhookApiDetail[0]->api_name, 'Go HighLevel') !== false) {
						$goHighLevelApi = 1;
					}
				}

				//echo '<prE>webhookApiDetail'; print_R($webhookApiDetail); die;
				
				$webhookApiKeyValues = $this->query_model->getBySpecific('tbl_webhook_api_key_value', 'webook_api_id', $webhookApiDetail[0]->id);
				
				
				// saving data from curl on webhook apis
				
				$url = $webhookApiDetail[0]->api_url;
				
				$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
				$first_name = 'N/A';
				$last_name = 'N/A';
				if(!empty($full_name)){
					$user_full_name = explode(' ',$full_name);
					$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
					
					if(!empty($user_full_name)){
						unset($user_full_name[0]);
					}
					$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
				}
				
				
				
				if(!empty($webhookApiDetail[0]->name_key)){
					if($webhookApiDetail[0]->name_key == "ma_fullname"  || $winnerMaCramApi == 1){
						$post[$webhookApiDetail[0]->name_key] = !empty($full_name) ? $full_name : 'N/A';
					}else{
						$post[$webhookApiDetail[0]->name_key] = $first_name;
					}
				}
				
				if(!empty($webhookApiDetail[0]->last_name_key)){
					$post[$webhookApiDetail[0]->last_name_key] = $last_name;
				}
				
				if(!empty($webhookApiDetail[0]->email_key)){
					$post[$webhookApiDetail[0]->email_key] = isset($formData['email']) ? $formData['email'] : '';
				}
				
				if(!empty($webhookApiDetail[0]->phone_key)){
					$post[$webhookApiDetail[0]->phone_key] = isset($formData['phone']) ? $formData['phone'] : '';
				}
				
				if(!empty($webhookApiDetail[0]->location_key)){
					$post[$webhookApiDetail[0]->location_key] = isset($formData['location']) ? $formData['location'] : '';
				}
				if(!empty($webhookApiDetail[0]->message_key)){
					$post[$webhookApiDetail[0]->message_key] = isset($formData['message']) ? $formData['message'] : '';
				}
				
				if(!empty($webhookApiDetail[0]->program_key)){
					$post[$webhookApiDetail[0]->program_key] = isset($formData['program']) ? $formData['program'] : '';
				}
				
				if(!empty($webhookApiDetail[0]->trial_name_key)){
					$post[$webhookApiDetail[0]->trial_name_key] = isset($formData['trial_name']) ? $formData['trial_name'] : '';
				}
				
				if(!empty($webhookApiDetail[0]->trial_type_key)){
					$post[$webhookApiDetail[0]->trial_type_key] = isset($formData['trial_type']) ? $formData['trial_type'] : '';
				}
				
				if(!empty($webhookApiDetail[0]->total_amount_key)){
					$post[$webhookApiDetail[0]->total_amount_key] = isset($formData['total_amount']) ? $formData['total_amount'] : '';
				}
				
				if(!empty($webhookApiDetail[0]->page_url_key)){
					$post[$webhookApiDetail[0]->page_url_key] = isset($postData['page_url']) ? base_url() : '';
				}
				
				
				
				
				if(!empty($webhookApiDetail[0]->tag_key)){
					//$post[$webhookApiDetail[0]->tag_key] = (isset($webhookApiDetail[0]->tag_values) && !empty($webhookApiDetail[0]->tag_values)) ? $webhookApiDetail[0]->tag_values : ''; 
					
					if($webhookApiDetail[0]->api_type == "Email Auto-Responders"){
						$email_webhook_api_tags = (isset($formModelDetail->email_webhook_api_tags) && !empty($formModelDetail->email_webhook_api_tags)) ? unserialize($formModelDetail->email_webhook_api_tags) : ''; 
						
						$emailWebhookTagsArr = array();
						if(!empty($email_webhook_api_tags)){
							foreach($email_webhook_api_tags as $email_webhook_api_tag){
								$this->db->select('tag');
								$this->db->where('tag_type','webhook_outgoing_apis');
								$tagDetail = $this->query_model->getBySpecific('tbl_form_tags','id',$email_webhook_api_tag);
								if(!empty($tagDetail)){
									$emailWebhookTagsArr[] = !empty($tagDetail[0]->tag) ? $tagDetail[0]->tag  : '';
								}
								
							}
							
							$post[$webhookApiDetail[0]->tag_key] = !empty($emailWebhookTagsArr) ? implode(',',$emailWebhookTagsArr) : '';
						}
						
					}elseif($webhookApiDetail[0]->api_type == "CRM"){
						
						$crm_webhook_api_tags = (isset($formModelDetail->crm_webhook_api_tags) && !empty($formModelDetail->crm_webhook_api_tags)) ? unserialize($formModelDetail->crm_webhook_api_tags) : ''; 
						
						$crmWebhookTagsArr = array();
						if(!empty($crm_webhook_api_tags)){
							foreach($crm_webhook_api_tags as $crm_webhook_api_tag){
								$this->db->select('tag');
								$this->db->where('tag_type','webhook_outgoing_apis');
								$tagDetail = $this->query_model->getBySpecific('tbl_form_tags','id',$crm_webhook_api_tag);
								
								if(!empty($tagDetail)){
									$crmWebhookTagsArr[] = !empty($tagDetail[0]->tag) ? $tagDetail[0]->tag  : '';
								}
								
							}
							
							$post[$webhookApiDetail[0]->tag_key] = !empty($crmWebhookTagsArr) ? implode(',',$crmWebhookTagsArr) : '';
							
					}
					
				}
				
				
				if(isset($formData['program']) && !empty($formData['program'])){
					if($connected_type == "Spark"){
						$post[$webhookApiDetail[0]->tag_key] = (isset($post[$webhookApiDetail[0]->tag_key]) && !empty($post[$webhookApiDetail[0]->tag_key])) ? $post[$webhookApiDetail[0]->tag_key].', '.$formData['program'] : $formData['program'];
					}
					
				}
				
				}
				
			
				/*$post = array(
						$webhookApiDetail[0]->name_key => $formData['name'],
						$webhookApiDetail[0]->last_name_key => $formData['last_name'],
						$webhookApiDetail[0]->email_key => $formData['email'],
						$webhookApiDetail[0]->phone_key => $formData['phone'],
						$webhookApiDetail[0]->location_key => $formData['location'],
						$webhookApiDetail[0]->message_key => $formData['message'],
						$webhookApiDetail[0]->program_key => $formData['program'],
						); */
				//echo '<pre>post'; print_r($post); die;
				$params = array();
				$apiKey = "";
				if(!empty($webhookApiKeyValues)){
					foreach($webhookApiKeyValues as $api_key_value){
						if($goHighLevelApi == 1 && $api_key_value->keys == "apiKey"){
							$apiKey = $api_key_value->values;
						}else{
							$params[$api_key_value->keys] = $api_key_value->values;
							$post[$api_key_value->keys] = $api_key_value->values;
						}
						
					}
				}
		
		$efc_api_key = '';
		if($EFC_AquilaApi == 1){ 
			$post['firstName'] = (isset($post['firstName']) && !empty($post['firstName'])) ? $post['firstName'] : 'Website';
			$post['lastName'] = (isset($post['lastName']) && !empty($post['lastName'])) ? $post['lastName'] : 'Dojo';
			$post['notes'] = (isset($post['notes']) && !empty($post['notes'])) ? $post['notes'] : 'Website Dojo';
			$post['title'] = 'Website Dojo';
			$post['contactTitle'] = 'Website Dojo';
			$post['contactFirstName'] = (isset($post['firstName']) && !empty($post['firstName'])) ? $post['firstName'] : 'Website';
			$post['contactLastName'] = (isset($post['lastName']) && !empty($post['lastName'])) ? $post['lastName'] : 'Dojo';
			$post['telephoneMobile'] = (isset($post['telephoneMobile']) && !empty($post['telephoneMobile'])) ? $post['telephoneMobile'] : '1234567890';
			$api_key = '';
			if(isset($post['api_key']) && !empty($post['api_key'])){
				$efc_api_key = $post['api_key'];
				unset($post['api_key']);
			}
			
		}
		
		$curlHeader = 0;
		if($winnerMaCramApi == 1){
			
					$formDataArr = array();
					$requestDataArr = array();
					if(!empty($post)){
						$i = 1;
						foreach($post as $key => $value){
							if($key != "secret_key"){
								$formDataArr[$i]['key'] = $key;
								
								if($key == "phone"){
									if(!empty($value)){
										$formDataArr[$i]['value'] = preg_replace('/[^0-9]/', '', $value);
									}else{
										$formDataArr[$i]['value'] = 1234567890;
									}
									
								}elseif($key == "full_name" && $value == "N/A"){
									
									$formDataArr[$i]['value'] = "Website Dojo";
									$full_name = $formDataArr[$i]['value'];
								}else{
									$formDataArr[$i]['value'] = $value;
								}
								
								$formDataArr[$i]['type'] = "text";
							$i++;
							}
							
						}
					}
					
					$email = isset($formData['email']) ? $formData['email'] : '';
					$secret_key = isset($params['secret_key']) ? $params['secret_key'] : '';
					$formDataArr[$i]['key'] = "signature";
					$formDataArr[$i]['value'] = hash_hmac( 'sha256', sprintf('%s%s', $full_name, $email), $secret_key );
					$formDataArr[$i]['type'] = "text";
					
					$post = $formDataArr;
					$apiUrl = $url;
					$data = "";
					
					foreach( $post as $key => $value ) $data .= urlencode($value['key']) . '=' . urlencode($value['value']) . '&';
					$data = rtrim($data, '& ');
					
					
					$dataString = json_decode($data);
					$curlHeader =  array(
									'Expect:',
									"Accept: */*",
									"Content-Length: ".$dataString,
									"Content-Type: multipart/form-data;",
									"Host: adm.winnersmartialarts.com"
									);
					
				}elseif($EFC_AquilaApi == 1){
					
					$apiUrl = $url;
					
					$data = json_encode($post);
					
				}elseif($goHighLevelApi == 1){
					
					$apiUrl = $url;
					
					$data = json_encode($post);
					
				}else{	
					if($webhookApiDetail[0]->api_method == "GET"){
						$query = "";
						if(!empty($params)){
							foreach( $params as $key => $value ) $query .= urlencode($key) . '=' . urlencode($value) . '&';
							$query = rtrim($query, '& ');
						}
						
						$data = "";
						foreach( $post as $key => $value ) $data .= urlencode($key) . '=' . urlencode($value) . '&';
						$query = rtrim($data, '& ');
						
						$apiUrl = $url .'?'. $query;
						
					}else{
						
				
						// This section takes the input data and converts it to the proper format
						$data = "";
						foreach( $post as $key => $value ) $data .= urlencode($key) . '=' . urlencode($value) . '&';
						$data = rtrim($data, '& ');
						
						$apiUrl = $url;
					}
				}
				
			//echo '<pre>data'; print_r($data); 	
			//echo $apiUrl; die;	
			
			
			if($EFC_AquilaApi == 1){
				
				$curlHeader =  array(
									'X-API-KEY: '.$efc_api_key,
									'Content-Type: application/json',
									);
									
					$curl = curl_init();

					curl_setopt_array($curl, array(
					  CURLOPT_URL => $apiUrl,
					  CURLOPT_RETURNTRANSFER => true,
					  CURLOPT_ENCODING => '',
					  CURLOPT_MAXREDIRS => 10,
					  CURLOPT_TIMEOUT => 0,
					  CURLOPT_FOLLOWLOCATION => true,
					  CURLOPT_SSL_VERIFYHOST => false,
					  CURLOPT_SSL_VERIFYPEER => false,
					  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					  CURLOPT_CUSTOMREQUEST => 'POST',
					  CURLOPT_POSTFIELDS =>$data,
					  CURLOPT_HTTPHEADER => $curlHeader,
					));

					$response = curl_exec($curl);

					curl_close($curl);
					if(!empty($response)){
						//echo $apiUrl;
						//echo '<pre>response'; print_r($response); die;
					}
					
			}elseif($goHighLevelApi == 1){
			
				$curl = curl_init();

				curl_setopt_array($curl, array(
				  CURLOPT_URL => $apiUrl,
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => '',
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 0,
				  CURLOPT_FOLLOWLOCATION => true,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => 'POST',
				  CURLOPT_POSTFIELDS =>$data,
				  CURLOPT_HTTPHEADER => array(
					'Version: 2021-07-28',
					'Content-Type: application/json',
					'Accept: application/json',
					"Authorization: Bearer $apiKey"
				  ),
				));

				$response = curl_exec($curl);

				curl_close($curl);
				
				echo '<pre>response'; print_r($response); die;
				//echo $response;
			}else{
				
				
				// define a final API request - GET
				//$apiUrl = $url . $query;
				//$apiUrl = $url;
				$request = curl_init($apiUrl); // initiate curl object
				curl_setopt($request, CURLOPT_HEADER, $curlHeader); // set to 0 to eliminate header info from response
				curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
				if($webhookApiDetail[0]->api_method == "POST"){
					curl_setopt($request, CURLOPT_POSTFIELDS, $data); // use HTTP POST to send form data
				}
				curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
				curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
				curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);
				$response = (string)curl_exec($request); // execute curl post and store results in $response
				curl_close($request); // close curl object
				if(!empty($response)){
					//echo $apiUrl;
					//echo '<pre>response'; print_r($response); die; 
				}
			}
				

			//die('pass');
				
			}
			
		}
		
	}
	
	
	

	public function getOtherPagePermissions($user_id, $page_link){
		$permission = 0;
		
		$this->db->where('user_id', $user_id);
		$user_permissions =  $this->query_model->getByTable('tbllinks');
			if($this->session->userdata("user_level") != 1){
			if(!empty($user_permissions) && !empty($user_permissions[0]->slug)){
				$userAllPermissions = explode('$',$user_permissions[0]->slug);
				
				if(!empty($userAllPermissions)){
					foreach($userAllPermissions as $userAllPermission){
						$u_permissions = explode(',',$userAllPermission);
						
						if(!empty($u_permissions)){
							foreach($u_permissions as $u_permission){
								$links = explode(':',$u_permission);
								if(isset($links[1]) && !empty($links[1])){
									if($page_link == $links[1]){
										$permission = 1;
									}
								}else{
									if($page_link == $links[0]){
										$permission = 1;
									}
								}
							}
						}
					}
					
				}
			}
		}else{
			$permission = 1;
		}
			return $permission;
		}
		
		
	public function getSecureHost(){
		$query = $this->db->get_where('tblsite', array( 'id' => 1));
		$site_settings = $query->row_array();
		$check_http = $site_settings['https'];
		$secureHost = ($check_http == 1) ? "https://" : 'http://';
		
		return $secureHost;
	}
	
	
	public function showCouponBoxForTrialOffers($trial_cat_id){
			$result = 0;
			if(!empty($trial_cat_id)){
				$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
				$this->db->where('display_trial',1);
				 $this->db->where('cat_id',$trial_cat_id);
				 $trialOffers = $this->query_model->getbySpecific("$tblspecialoffer", 'trial', 1);
				 
				 if(!empty($trialOffers)){
					 //$this->db->where('trial_offers !=','');
					 $promoCodes = $this->query_model->getbySpecific('tbl_onlinespecial_promo_codes', 'published', 1);
					 
					 if(!empty($promoCodes)){
						 foreach($promoCodes as $promo_code){
							if($promo_code->connect_to_trials == "all_trials"){
								$result = 1;
							}else{
								if(!empty($promo_code->trial_offers)){
									$offers = unserialize($promo_code->trial_offers);
									foreach($trialOffers as $trial_offer){
										if(in_array($trial_offer->id, $offers)){
											$result = 1;
										}
									}
								}
								
							}
							
						 }
					 }
					
				}
			}
		return $result;
	}
	
	
	public function getFormModuleThankYouPage($postData, $trial_type = null){
		
			$result = array();
			$result['postData'] = $postData;
			$page_url = isset($postData['page_url']) ? $postData['page_url'] : '';
			
			$page_url = $this->query_model->reconstruct_url($page_url);
			
			$page_url = $this->query_model->getFormPageUrl($page_url,$postData);
			
			//unset($result['postData']['page_url']);
			if(isset($result['postData']['page_url'])){
				unset($result['postData']['page_url']);
			}
			if(isset($result['postData']['refferal'])){
				unset($result['postData']['refferal']);
			}
			
			//echo $page_url; die;
			// getting form instance by page url 
			if(isset($postData['trial_offer_cat_id']) && !empty($postData['trial_offer_cat_id'])){
				$this->db->where("action_id",$postData['trial_offer_cat_id']);
			}
			$formInstance = $this->query_model->getbySpecific('tbl_form_instances', 'page_url', $page_url);
			//echo '<pre>POST'; print_r($postData); 
			//echo '<pre>formInstance'; print_r($formInstance); 
			if(!empty($formInstance)){
				// geeting form model id if not empty form instance
				$form_model_id = isset($formInstance[0]) ? $formInstance[0]->form_module_id : '';
				
				// getting form model detail by form model id
				$formModelDetail = $this->query_model->getbySpecific('tbl_form_modules', 'id', $form_model_id);
			//echo '<pre>formModelDetail'; print_r($formModelDetail); 	
				
				if($trial_type == 'free' || $trial_type == 'paid'){
					$result['trial_id'] = $postData['trial_id'];
					$result['order_id'] = $postData['order_id'];
					$result['trial_type'] = $trial_type;
					/*if($trial_type == 'paid'){
						$result['client_id'] = $postData['client_id'];
						$result['client_token'] = $postData['client_token'];
					}*/
				}
				
				if(!empty($formModelDetail)){
					if(!empty($formModelDetail[0]->thankyou_page_id)){
						
						$result['thankyou_page_id'] = $formModelDetail[0]->thankyou_page_id;
						
					}
				}
			}
		//echo '<pre>$postData=>'; print_r($postData); 
		//echo '<pre>$result=>'; print_r($result); die;
		$this->session->set_userdata('thankyouPageDetail',$result);
		//echo '<pre>result'; print_r($result); 
		//echo '<pre>session=>'; print_r($this->session->userdata('thankyouPageDetail')); die;
		//return $thankyouPageDetail;
	}
	
	
	public function authorizeNetApiRequests($post_data, $mode){
		
		if($mode == "liveMode"){
			$url = 'https://api2.authorize.net/xml/v1/request.api';
		}else{
			$url = 'https://apitest.authorize.net/xml/v1/request.api';
		}
		
		$resultArr = array();
		
			$curl = curl_init();
				curl_setopt_array($curl, array(
				  CURLOPT_URL => $url,
				  CURLOPT_RETURNTRANSFER => true,
				  //CURLOPT_ENCODING => "",
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 30,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => "POST",
				  CURLOPT_POSTFIELDS => $post_data,
				  CURLOPT_SSL_VERIFYPEER => false,
				  CURLOPT_HTTPHEADER => array(
					"cache-control: no-cache",
					"content-type: application/json; charset=UTF-8",
				  ),
				));

				$response = curl_exec($curl);
				$err = curl_error($curl);

				curl_close($curl);
				
				$encoding = mb_detect_encoding($response);

				if($encoding == 'UTF-8') {
				  $response = preg_replace('/[^(\x20-\x7F)]*/','', $response);    
				} 
				
				$response = array(json_decode($response));
				
				if(!empty($response)){
					$resultArr = $response;
					//echo '<pre>response'; print_r($response); die;
					/*if(isset($response[0]->messages->resultCode) && $response[0]->messages->resultCode == "Ok"){
							$resultArr = $response[0];
						} */
					
				}
				return $resultArr;
	}
	
	
	public function str_replace_trial_upsells($data, $upsell_id){
		$metaVaribles = $this->getbyId('tblmetavariable',1);
			
			$this->db->where("published", 1);
			$allLocations = $this->getbyTable("tblcontact");
			$allLocations = count($allLocations);
			$tbl_onlinespecial_upsales = $this->query_model->getTrialOffersUpsellsTableName();
			$upsellDetail = $this->query_model->getbySpecific("$tbl_onlinespecial_upsales",'id',$upsell_id); 
			$upsell_price = !empty($upsellDetail) ? '$'.$upsellDetail[0]->up_price : '';
			foreach($metaVaribles as $metaVarible){
				$school_name = $metaVarible->meta_school_name;
				
				$state = $metaVarible->meta_state;
				$city_state = $metaVarible->meta_city_state;
				$nearby_location1 = $metaVarible->meta_nearbylocation1;
				$nearby_location2 = $metaVarible->meta_nearbylocation2;
				$county = $metaVarible->meta_county;
				$main_martial_arts_style = $metaVarible->meta_main_martial_arts_style;
				$martial_arts_style = $metaVarible->meta_martial_arts_style;
				
				$trial_offer1 = $metaVarible->trial_offer1;
				$trial_offer2 = $metaVarible->trial_offer2;
				$main_instructor = $metaVarible->main_instructor;
				$est_year = $metaVarible->est_year;
				$city = $metaVarible->meta_city;
				$current_location = $metaVarible->current_location;
				$url = $metaVarible->url;
				$street = $metaVarible->street;
				$suite = $metaVarible->suite;
				$zip = $metaVarible->zip;
				$phone = $metaVarible->phone;
				
			}
			
			$content = str_replace(array('{school_name}','{city}','{state}','{city_state}','{nearby_location1}','{nearby_location2}','{county}','{main_martial_arts_style}','{martial_arts_style}','{locations_number}','{trial_offer1}','{trial_offer2}','{main_instructor}','{est_year}','{current_location}','{url}','{street}','{suite}','{zip}','{phone}','{upsell_price}'), array($school_name,$city,$state,$city_state,$nearby_location1,$nearby_location2,$county,$main_martial_arts_style,$martial_arts_style,$allLocations, $trial_offer1, $trial_offer2, $main_instructor, $est_year,$current_location,$url,$street,$suite,$zip,$phone,$upsell_price), $data);
			
			$content = htmlspecialchars_decode($content);
			
			return $content;
	}
	
	
	
	public function getThankYouPageMessage($postData){
		//echo '<pre>postData'; print_r($postData);
			$result = array();
			$result['postData'] = $postData;
			$page_url = isset($postData['page_url']) ? $postData['page_url'] : '';
		    
		    $page_url = $this->query_model->reconstruct_url($page_url);
		    
			$page_url = $this->query_model->getFormPageUrl($page_url,$postData);
			
			//echo $page_url; die;
			if(isset($result['postData']['page_url'])){
				unset($result['postData']['page_url']);
			}
			if(isset($result['postData']['refferal'])){
				unset($result['postData']['refferal']);
			}
			// getting form instance by page url 
			if(isset($postData['trial_offer_cat_id']) && !empty($postData['trial_offer_cat_id'])){
				$this->db->where("action_id",$postData['trial_offer_cat_id']);
			}
			$formInstance = $this->query_model->getbySpecific('tbl_form_instances', 'page_url', $page_url);
			//echo '<pre>formInstance'; print_r($formInstance); die;
			if(!empty($formInstance)){
				// geeting form model id if not empty form instance
				$form_model_id = isset($formInstance[0]) ? $formInstance[0]->form_module_id : '';
				
				// getting form model detail by form model id
				$formModelDetail = $this->query_model->getbySpecific('tbl_form_modules', 'id', $form_model_id);
				
				if(!empty($formModelDetail)){
					if(!empty($formModelDetail[0]->thankyou_page_id)){
						
						$result['thankyou_page_id'] = $formModelDetail[0]->thankyou_page_id;
						
						/*$this->db->where('status',1);
						$thankyouPageDetail = $this->query_model->getbySpecific('tbl_form_thankyou_pages', 'id', $formModelDetail[0]->thankyou_page_id);
						
						if(!empty($thankyouPageDetail)){
							
							$result['message'] = $thankyouPageDetail[0]->description;
							
							
						} */
						
					}
				}
			}
		//echo '<pre>result'; print_R($result); die;
		//die('asfdsa');
		$this->session->set_userdata('thankyouMessage',$result);
		
		//return $thankyouPageDetail;
	}
	
	
	
	
	public function getOtherThankYouPageMessage($postData){
		
			$thankyouPageDetail = array();
			
			$page_url = isset($postData['page_url']) ? $postData['page_url'] : '';
			
			$page_url = $this->query_model->reconstruct_url($page_url);
			
			$page_url = $this->query_model->getFormPageUrl($page_url,$postData);
			// getting form instance by page url 
			if(isset($postData['trial_offer_cat_id']) && !empty($postData['trial_offer_cat_id'])){
				$this->db->where("action_id",$postData['trial_offer_cat_id']);
			}
			$formInstance = $this->query_model->getbySpecific('tbl_form_instances', 'page_url', $page_url);
			//echo '<pre>formInstance'; print_r($formInstance); die;
			if(!empty($formInstance)){
				// geeting form model id if not empty form instance
				$form_model_id = isset($formInstance[0]) ? $formInstance[0]->form_module_id : '';
				
				// getting form model detail by form model id
				$formModelDetail = $this->query_model->getbySpecific('tbl_form_modules', 'id', $form_model_id);
				
				if(!empty($formModelDetail)){
					if(!empty($formModelDetail[0]->thankyou_page_id)){
						
						$this->db->where('status',1);
						$thankyouPageDetail = $this->query_model->getbySpecific('tbl_form_thankyou_pages', 'id', $formModelDetail[0]->thankyou_page_id);
						
					}
				}
			}
		
		return $thankyouPageDetail;
	}
	
	
	public function changeVideoPathHttp($videoUrl){
		$query = $this->db->get_where('tblsite', array( 'id' => 1));
		$site_settings = $query->row_array();
		$check_http = $site_settings['https'];
		
		$newVideoUrl = $videoUrl;
		if($check_http == 1){
			$newVideoUrl = str_replace('http://','https://',$videoUrl);
		}else{
			$newVideoUrl = str_replace('https://','http://',$videoUrl);
		}
		
		return $newVideoUrl;

	}
	
	
	public function getAboutUsBodyId($queryString, $body_id){
		
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		
		if(isset($queryString[2]) && !empty($queryString[2])){
			if($multiLocation[0]->field_value == 1){
					$locationDetail = $this->query_model->getBySpecific("tblcontact","slug", $queryString[2]);
			}else{
				$locationDetail = $this->query_model->getBySpecific("tblcontact","main_location", 1);
			}
		}
		
		if(!empty($locationDetail)){
			$aboutHeader = $this->query_model->getBySpecific("tblaboutheader","location_id", $locationDetail[0]->id);
			$body_id = (!empty($aboutHeader) && !empty($aboutHeader[0]->body_id)) ? $aboutHeader[0]->body_id : $body_id;
		}
		
		return $body_id;
		
	}
	
	
	public function getTiralOfferBodyId($queryString, $body_id){
		
		if(isset($queryString[2]) && !empty($queryString[2])){
			$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
			$trialOffer = $this->query_model->getBySpecific("$tbl_onlinespecial_categories","slug", $queryString[2]);
			
			$body_id = (!empty($trialOffer) && !empty($trialOffer[0]->body_id)) ? $trialOffer[0]->body_id : $body_id;
		}else{
			$trialOffer = $this->query_model->getBySpecific("tbl_onlinespecial_header","id", 1);
			$body_id = (!empty($trialOffer) && !empty($trialOffer[0]->body_id)) ? $trialOffer[0]->body_id : $body_id;
		}
		
		return $body_id;
	}
	
	
	
	public function getTiralOfferBodyClass($queryString){
		$body_class = '';
		if(isset($queryString[2]) && !empty($queryString[2])){
			$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
			$trialOffer = $this->query_model->getBySpecific("$tbl_onlinespecial_categories","slug", $queryString[2]);
			
			$body_class = (!empty($trialOffer) && !empty($trialOffer[0]->body_class)) ? $trialOffer[0]->body_class : '';
		}
		return $body_class;
	}
	
	
	public function getContactUsBodyId($queryString, $body_id){
		
		if(isset($queryString[2]) && !empty($queryString[2])){
			$locationDetail = $this->query_model->getBySpecific("tblcontact","slug", $queryString[2]);
		}else{
			$locationDetail = $this->query_model->getBySpecific("tblcontact","main_location", 1);
		}
		
		if(!empty($locationDetail)){
			
			$body_id = (!empty($locationDetail) && !empty($locationDetail[0]->body_id)) ? $locationDetail[0]->body_id : $body_id;
		}
		
		return $body_id;
	}
	
	
	public function getDojocartBodyId($queryString, $body_id){
		
		if(isset($queryString[2]) && !empty($queryString[2])){
			$dojocartDetail = $this->query_model->getBySpecific("tbl_dojocarts","slug", $queryString[2]);
			
			if(!empty($dojocartDetail)){
				$body_id = (!empty($dojocartDetail) && !empty($dojocartDetail[0]->body_id)) ? $dojocartDetail[0]->body_id : $body_id;
			}
		}
		
		return $body_id;
	}
	
	
	public function getDojocartBodyClass($queryString){
		$body_class = '';
		if(isset($queryString[2]) && !empty($queryString[2])){
			
			$dojocartDetail = $this->query_model->getBySpecific("tbl_dojocarts","slug", $queryString[2]);
			
			$body_class = (!empty($dojocartDetail) && !empty($dojocartDetail[0]->body_class)) ? $dojocartDetail[0]->body_class : '';
		}
		return $body_class;
	}
	
	
	
	public function tinyImageCampressAndResize($image_full_path){
			include_once("./vendor/Tinify/Exception.php");
			include_once("./vendor/Tinify/ResultMeta.php");
			include_once("./vendor/Tinify/Result.php");
			include_once("./vendor/Tinify/Source.php");
			include_once("./vendor/Tinify/Client.php");
			include_once("./vendor/Tinify.php");
			
			$tinyjpg = $this->query_model->getbySpecific('tbl_chargify', 'id', 1);
			if(!empty($tinyjpg) && !empty($tinyjpg[0]->tinyjpg_key)){
				
				\Tinify\setKey($tinyjpg[0]->tinyjpg_key);
				// form image url 
				/* $source = \Tinify\fromUrl("https://tinypng.com/images/panda-happy.png");
				$source->toFile("upload/vnyoptimized.jpg"); */
				
				
				// from image local path
				if(!empty($image_full_path)){
					if(file_exists($image_full_path)){
						$source = \Tinify\fromFile($image_full_path);
						$source->toFile($image_full_path);
					}
				}
			}
			
			
	}
	
	
	
		
	
	public function getActiveCampaignCustomFields($activeCampaign){
		$responseArr = array();
		$responseArr['location_field'] = 0;
		$responseArr['program_field'] = 0;
		$responseArr['cost_of_trial_field'] = 0;
		$responseArr['call_or_schedule'] = 0;
		$responseArr['reserve_or_schedule'] = 0;
		// By default, this sample code is designed to get the result from your ActiveCampaign installation and print out the result
				$url = 'https://'.$activeCampaign[0]->account_name.'.api-us1.com';
				
				
				$params = array(

					// the API Key can be found on the "Your Settings" page under the "API" tab.
					// replace this with your API Key
					'api_key'      => $activeCampaign[0]->api_key,

					// this is the action that fetches a list info based on the ID you provide
					'api_action'   => 'list_field_view',

					// define the type of output you wish to get back
					// possible values:
					// - 'xml'  :      you have to write your own XML parser
					// - 'json' :      data is returned in JSON format and can be decoded with
					//                 json_decode() function (included in PHP since 5.2.0)
					// - 'serialize' : data is returned in a serialized format and can be decoded with
					//                 a native unserialize() function
					'api_output'   => 'serialize',

					// ID(s) of the contact custom field(s) you wish to fetch - comma-separate for more than one
					// You can also pass the personalization tag here, IE: %PERS_7%
					'ids'           => 'all',
				);


					// This section takes the input fields and converts them to the proper format
					$query = "";
					foreach( $params as $key => $value ) $query .= urlencode($key) . '=' . urlencode($value) . '&';
					$query = rtrim($query, '& ');

					// clean up the url
					$url = rtrim($url, '/ ');

					// This sample code uses the CURL library for php to establish a connection,
					// submit your request, and show (print out) the response.
					if ( !function_exists('curl_init') ) die('CURL not supported. (introduced in PHP 4.0.2)');

					// If JSON is used, check if json_decode is present (PHP 5.2.0+)
					if ( $params['api_output'] == 'json' && !function_exists('json_decode') ) {
						die('JSON not supported. (introduced in PHP 5.2.0)');
					}

					// define a final API request - GET
					$api = $url . '/admin/api.php?' . $query;

					$request = curl_init($api); // initiate curl object
					curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
					curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
					//curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
					curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

					$response = (string)curl_exec($request); // execute curl fetch and store results in $response

					// additional options may be required depending upon your server configuration
					// you can find documentation on curl options at http://www.php.net/curl_setopt
					curl_close($request); // close curl object

					if ( !$response ) {
						//die('Nothing was returned. Do you have a connection to Email Marketing server?');
					}

					// This line takes the response and breaks it into an array using:
					// JSON decoder
					//$result = json_decode($response);
					// unserializer
					$result = unserialize($response);
					// XML parser...
					// ...
					
					if(!empty($result)){
						foreach($result as $field){
							if(isset($field['tag']) && !empty($field['tag'])){
								if($field['tag'] == "%LOCATION%"){
									$responseArr['location_field'] = 1;
								}elseif($field['tag'] == "%PROGRAM%"){
									$responseArr['program_field'] = 1;
								}elseif($field['tag'] == "%COST_OF_TRIAL%"){
									$responseArr['cost_of_trial_field'] = 1;
								}elseif($field['tag'] == "%BIRTHDAY_PAGE_OPTION%"){
									$responseArr['call_or_schedule'] = 1;
								}elseif($field['tag'] == "%SUMMER_CAMP_OPTION%"){
									$responseArr['reserve_or_schedule'] = 1;
								}
							}
						}
					}
		//echo '<pre>responseArr'; print_r($result); die;			
		return $responseArr;
	}
	
	
	
	public function getStrReplaceAdmin($text = null){
		if(!empty($text)){
			$text = htmlentities($text);
		}
		
		return $text;
	}
	
	public function getProgramCategoryTagsByTrialCatId($trial_cat_id = null){
		$programCatTags = array();
		$alltags = array();
		
		if(!empty($trial_cat_id)){
			$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
			$trialOfferCat = $this->query_model->getBySpecific("$tbl_onlinespecial_categories",'id',$trial_cat_id);
			
			if(!empty($trialOfferCat)){
			
			$trial_cat_name = substr($trialOfferCat[0]->name, 0, 4);
			
			//echo $trial_cat_name; die;
			
			$this->db->select(array('cat_id','trial_offer_id','cat_slug','cat_name'));
			$this->db->like('cat_name',$trial_cat_name);
			$programCats = $this->query_model->getBySpecific('tblcategory','trial_offer_id',$trial_cat_id);
			
			if(!empty($programCats)){
				
				foreach($programCats as $program_cat){
					$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
					$program_slug = $program_slug[0];
		
					$page_url = '/'.$program_slug->slug.'/'.$program_cat->cat_slug;
					$formInstances = $this->query_model->getBySpecific('tbl_form_instances','page_url',$page_url);
					
					if(!empty($formInstances)){
						
						$formModule = $this->query_model->getBySpecific('tbl_form_modules','id',$formInstances[0]->form_module_id);
						
						if(!empty($formModule)){
							if(!empty($formModule[0]->active_campaign_tags)){
								
								$activeCampaignTagsArr = unserialize($formModule[0]->active_campaign_tags);
								
								$active_campaign_tags = $this->query_model->getFormModuleTags($activeCampaignTagsArr);
								
								if(!empty($active_campaign_tags)){
									foreach($active_campaign_tags as $key => $active_campaign_tag){
										$programCatTags[] = $active_campaign_tag;
									}
									
								}
								//echo '<pre>active_campaign_tags'; print_r($active_campaign_tags); die;
							}
						}
					}
					
				}
				
				//echo '<prE>programCatTags'; print_r($programCatTags); die;
				if(!empty($programCatTags)){
					$alltags = $this->query_model->formModuleTagsInSerializeForApis($programCatTags);
				}
				
			}
		  }	
			
		}
		
		return $alltags;
	}
	
	
	function getIsMultiSocialFeeds(){
				$query = $this->db->get_where('tblconfigcalendar', array('field_name' => 'multi_social_feeds'));
				$result = $query->result_array();
				//$IsMultiMap = $result[0]->field_value;
				return $result;
	}
	
	
	
	function getCurrentLocationSlug(){
		$location_slug = '';
		if($this->uri->segment(2) != ''){
				$location_slug = str_replace('%27',"'",$this->uri->segment(2));
		}
		
		return $location_slug;
	}
	
	
	public function getUniqueStatesList(){
		
		if($this->query_model->checkMultiSchoolIsOn() == 1){
			
			if($this->uri->segment(1) != '' && $this->uri->segment(1) == "admin"){
				$this->db->where("school_location_type", 'default');  //not nested child locations
			}else{
				$this->db->where("turn_on_nested_location", 0);  //not nested child locations
			}
			
		}
		$this->db->where("published", 1);
		$this->db->where("main_location", 0);
		$this->db->order_by("pos","asc");
		$this->db->group_by('state');
		$this->db->select(array('id','name','slug','city','state'));
		
		$results = $this->query_model->getbyTable("tblcontact");
		
		return $results;
	}
	
	
	public function getUniqueCitiesListByState($state = null){
		$results = array();
		if(!empty($state)){
			$this->db->select(array('id','name','slug','city','state'));
			$this->db->where("main_location", 0);
			$this->db->where("state", $state);
			$this->db->group_by('city');
			$this->db->where("published", 1);
			$results = $this->query_model->getbyTable("tblcontact");
		}
		
		return $results;
	}
	
	public function getLocationsListByCity($city = null){
		$results = array();
		if(!empty($city)){
			if($this->query_model->checkMultiSchoolIsOn() == 1){
				$this->db->where("turn_on_nested_location", 0);  //not nested child locations
			}
			$this->db->where("city", $city);
			$this->db->where("published", 1);
			$this->db->where("main_location", 0);
			$results = $this->query_model->getbyTable("tblcontact");
		}
		
		return $results;
	}
	
	
	
	public function getLocationsListByState($state = null){
		$results = array();
		if(!empty($state)){
			if($this->query_model->checkMultiSchoolIsOn() == 1){
				$this->db->where("school_location_type", 'default');  //not nested child locations
			}
			$this->db->where("state", $state);
			$this->db->where("published", 1);
			$this->db->where("main_location", 0);
			$results = $this->query_model->getbyTable("tblcontact");
		}
		
		return $results;
	}
	
	
	public function getSchoolMenu(){
		
		$uniqueStatesList = $this->query_model->getUniqueStatesList();
		
		$locationArr = array();
		if(!empty($uniqueStatesList)){
			$i = 0;
			foreach($uniqueStatesList as $state){
				foreach($state as $key => $val){
					$locationArr[$i][$key] = $val;
				}
				$locationArr[$i]['parent'] = 'Column 1';
				$locationArr[$i]['value'] = $state->state;
				
				$uniqueCitiesList = $this->query_model->getLocationsListByState($state->state);
				//echo '<pre>uniqueCitiesList'; print_r($uniqueCitiesList); die;
				if(!empty($uniqueCitiesList)){
					$n = 0;
					foreach($uniqueCitiesList as $city){
						foreach($city as $key => $val){
							$locationArr[$i]['children'][$n][$key] = $val;
						}
						$locationArr[$i]['children'][$n]['parent'] = $state->state;
						$locationArr[$i]['children'][$n]['value'] = $city->name;
					
						/*$city_locations = $this->query_model->getLocationsListByCity($city->city);
						
						if(!empty($city_locations)){
							$p = 0;
							foreach($city_locations as $city_location){
								//echo '<pre>value'; print_r($city_location); die;
								foreach($city_location as $key => $value){
									
									$locationArr[$i]['children'][$n]['children'][$p][$key] = $value;
								}
								$locationArr[$i]['children'][$n]['children'][$p]['parent'] = $city->city;
								$locationArr[$i]['children'][$n]['children'][$p]['value'] = $city_location->name;
							$p++;
							}
						
						} */
					$n++;
					}
					
				}
				
			$i++;
			}
		}
		//echo '<pre>locationArr'; print_r($locationArr); die;
		
		return $locationArr;
	}
	
	
	public function setSchoolMenu(){
		$schoolMenuArr = array();
		$schoolMenu = $this->query_model->getSchoolMenu();
		
		$boxes = array('Column 1','Column 2','Column 3','Column 4');
		
		foreach($boxes as $key=> $box){
			$schoolMenuArr[$key]['name'] = $box;
			$schoolMenuArr[$key]['value'] = $box;
			$schoolMenuArr[$key]['parent'] = 0;
				
			if($key == 0){
				$schoolMenuArr[$key]['children'] = $schoolMenu;
			}
		}
		
		return $schoolMenuArr;
		
	}
	
	function getSchoolMenuPagesCms($id, $menu_id)
        {
			$result = $this->db->query("select * from tbl_school_menupages where parent_id = '".$id."' AND `menu_id` = '".$menu_id."' ORDER BY sort_order ASC")->result_array();
			return $result;
  
        }
	
	
	
	public function getBlogBodyId($queryString, $body_id = null){
		$blog_controller = $this->query_model->getbySpecific("tblmeta", "id", 48);
		//echo $queryString[1].'====>'.$blog_controller[0]->slug; die;
		if(isset($queryString[2]) && !empty($queryString[2])){
			$blogDetail = $this->query_model->getBySpecific("tblblogs","slug", $queryString[2]);
			
			$body_id = (!empty($blogDetail) && !empty($blogDetail[0]->body_id)) ? $blogDetail[0]->body_id : $body_id;
			
		}else{
			if(isset($queryString[1]) && ($queryString[1] == $blog_controller[0]->slug || $queryString[1] == $blog_controller[0]->page)){
				$body_id = "blog";
			}
		}
		
		return $body_id;
	}
	
	
	public function multi_school_minimum_locations(){
		//$result = $this->config->item('multi_school_minimum_locations');
		if(isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] == "localhost"){
			$result = 2;
		}else{
			$result = 1;
		}
		
		
		return $result;
	}
	
	public function multi_about_us(){
		$multiAboutUs = $this->query_model->getBySpecific('tblconfigcalendar','id',2);
		
		$multiAboutUs = !empty($multiAboutUs) ? $multiAboutUs[0]->field_value : 0;
		
		return $multiAboutUs;
	}
	
	
	
	
	public function getThankYouPageProgramPageMessage($postData,$thankyou_page_id){
		
			$result = array();
			$result['postData'] = $postData;
			$result['thankyou_page_id'] = $thankyou_page_id;
			
		$this->session->set_userdata('thankyouMessage',$result);
		
		//return $thankyouPageDetail;
	}
	
	
	
	
	public function getSchoolBodyId($queryString, $body_id){
		
		if(isset($queryString[2]) && !empty($queryString[2])){
			$this->db->select('id');
			$locationDetail = $this->query_model->getBySpecific("tblcontact","slug", $queryString[2]);
			
			if(!empty($locationDetail)){
				$schoolDetail = $this->query_model->getBySpecific("tblaboutschoolheader","location_id", $locationDetail[0]->id);
			
				if(!empty($schoolDetail)){
					$body_id = (!empty($schoolDetail) && !empty($schoolDetail[0]->body_id)) ? $schoolDetail[0]->body_id : $body_id;
				}
			}
			
		}
		
		return $body_id;
	}
	
	public function checkMultiSchoolOrLocationIsOn(){
		$result = 0;
		$configCalendar = $this->query_model->getbyTable("tblconfigcalendar");
		if($configCalendar[0]->field_value == 1 || $configCalendar[11]->field_value == 1){
			$result = 1;
		}
		
		return $result;
	}
	
	
	//// 09 april 2018 kz
	public function checkFormModuleConncted(){
		$result = array();
		$pages_list = array();
		$form_modules = array();
		
		$form_types = $this->query_model->getByTable('tbl_form_types');
		if(!empty($form_types)){
				foreach($form_types as $form_type){
					
					$pages_list[$form_type->type] = $this->query_model->getAllPagesListAccordingFormTypes($form_type->id);
					
					$this->db->order_by('id','ASC');
					$form_modules[$form_type->type] = $this->query_model->getbySpecific('tbl_form_modules', 'form_type_id',$form_type->id);
					
				
				
				if(!empty($pages_list[$form_type->type])){
				$i = 0;
				foreach($pages_list[$form_type->type] as $url => $page_name){
					//$url = '/starttrial/buyspecial~4:/trial-offer/children';
					$mainUrl = $url;
					$pageViewUrl = $url;
					$mainUrlData = explode(':',$url);
					//echo '<pre>mainUrlData'; print_r($mainUrlData); die;
					$mainUrl = (isset($mainUrlData[0]) && !empty($mainUrlData[0])) ? $mainUrlData[0] : $url;
					$pageViewUrl = (isset($mainUrlData[1]) && !empty($mainUrlData[1])) ? $mainUrlData[1] : $url;
					
					
					$pageData = explode('~',$url);
					if(isset($pageData[1]) && !empty($pageData[1])){
						$actionData = explode(':',$pageData[1]);
						if(isset($actionData[0]) && !empty($actionData[0])){
							$action_id = $actionData[0];
						}
						
					}else{
						$action_id = 0;
					}
					
					
					$url = $pageData[0];
					
					if($action_id > 0){
						$this->db->where("action_id",$action_id);
					}
					$this->db->where("page_url",$url);
					$exitResult = $this->query_model->getbySpecific('tbl_form_instances', 'form_type_id',$form_type->id);
					$selected_form_module = !empty($exitResult) ? $exitResult[0]->form_module_id : 0;
					
					if($selected_form_module == 0){
						$result['form_instances'][$form_type->id] = 1;
					}
					$i++; 
				}
			}

				foreach($form_modules[$form_type->type] as $form_module){
					$form_result = $this->query_model->checkAllFormsConnectedAutoResponder($form_module);
					if($form_result == 0){
						$result['form_module'][$form_type->id] = 1;
					}
				}
		
				}
				
		}
		//echo "<pre>result"; print_r($result); die;
		return $result;
	}
	
	
	
	public function getAllPagesListAccordingFormTypes($form_type_id){
				
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		
		$allLocations = $this->query_model->getbyTable("tblcontact");
		
		$mainLocation = $this->query_model->getMainLocation("tblcontact");
		
		$about_slug = $this->query_model->getbySpecific('tblmeta', 'id', 21);
		$about_slug = $about_slug[0];
		
		$contact_slug = $this->query_model->getbySpecific('tblmeta', 'id', 38);
		$contact_slug = $contact_slug[0];
		
		$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
		$program_slug = $program_slug[0];
		
		$start_trial_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$start_trial_slug = $start_trial_slug[0];
                
        $events_slug = $this->query_model->getbySpecific('tblmeta', 'id', 27);
		$events_slug = $events_slug[0];
                
        $student_section_slug = $this->query_model->getbySpecific('tblmeta', 'id', 47);
		$student_section_slug = $student_section_slug[0];
		
		$trial_offer_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$trial_offer_slug = $trial_offer_slug[0];
		
		$school_slug = $this->query_model->getbySpecific('tblmeta', 'id', 51);
		$school_slug = $school_slug[0];
		
		$multiSchool = $this->query_model->getbyTable("tblconfigcalendar");
		$multiSchool = isset($multiSchool[11]) ? $multiSchool[11]->field_value : 0;
		
		$this->db->where("main_location", 0);
		$allSchoolContacts = $this->query_model->getbyTable("tblcontact");
		
		$multi_about_us = $this->query_model->multi_about_us();
				
				
		//echo '<pre>'; print_r($trial_offer_slug); die;
		$pages = array();
		
		$add_url = '/';
		
		// trial form 
		if($form_type_id == 1){
				
				$pages[$add_url] = 'Home';
                
				if($multiLocation[0]->field_value == 1 && $multiSchool == 0 && $multi_about_us == 1){
					foreach($allLocations as $allLocation){
							$about_url = $about_slug->slug.'/'.$allLocation->slug;
							$pages[$add_url.$about_url] = $about_slug->page_label.'- '.$allLocation->name;
						}
				} else{
						$about_url = $about_slug->slug.'/'.strtolower(str_replace(' ','-',$mainLocation[0]->city));
						$pages[$add_url.$about_url] = $about_slug->page_label;
				}
				
				if($multiLocation[0]->field_value == 1){
					if($multiSchool == 1){
					
						foreach($allSchoolContacts as $allLocation){
							$school_url = $school_slug->slug.'/'.$allLocation->slug;
							$pages[$add_url.$school_url] = $school_slug->page_label.'- '.$allLocation->name;
						}
					}
				}
				
				$pages[$add_url.$start_trial_slug->slug] = $start_trial_slug->page_label;
				
				$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
				$isUniqueSpecialOffer = $this->query_model->isUniqueSpecialOffer();
				$this->db->order_by('pos', 'asc');
				$this->db->where("published", 1);
				if($isUniqueSpecialOffer == 1){
					$this->db->where("type", "trial_offer");
				}
				$trial_categories = $this->query_model->getbyTable("$tbl_onlinespecial_categories");
				if(!empty($trial_categories)){
					foreach($trial_categories as $trial_category){
						$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
						$this->db->order_by('pos', 'asc');
						$this->db->where("display_trial", 1);
						$trial_offers = $this->query_model->getBySpecific("$tblspecialoffer",'cat_id',$trial_category->id);
						
						//echo '<pre>trial_offers'; print_r($trial_offers); die;
						if(!empty($trial_offers)){
							foreach($trial_offers as $trial_offer){
								if($trial_offer->trial == 1){
									$payment = $this->query_model->getByTable('tbl_payments');
									if(!empty($payment)){
										if($payment[0]->authorize_net_payment == 1){
											$authorized_payment_page_url = 'payment/buyoffer~'.$trial_category->id.':/'.$start_trial_slug->slug.'/'.$trial_category->slug;
											
											$pages[$add_url.$authorized_payment_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') PAID';
											
										}elseif($payment[0]->braintree_payment == 1){
											$braintree_payment_page_url = 'payment/brainTreebuyoffer~'.$trial_category->id.':/'.$start_trial_slug->slug.'/'.$trial_category->slug;
											
											$pages[$add_url.$braintree_payment_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') PAID';
											
										}elseif($payment[0]->stripe_payment == 1){
											$stripe_payment_page_url = 'payment/stripePaymentbuyoffer~'.$trial_category->id.':/'.$start_trial_slug->slug.'/'.$trial_category->slug;
											
											$pages[$add_url.$stripe_payment_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') PAID';
										}elseif($payment[0]->stripe_ideal_payment == 1){
											$stripe_payment_page_url = 'payment/stripeIdealPaymentbuyoffer~'.$trial_category->id.':/'.$start_trial_slug->slug.'/'.$trial_category->slug;
											
											$pages[$add_url.$stripe_payment_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') PAID';
										}elseif($payment[0]->paypal_payment == 1){
											$paypal_payment_page_url = 'payment/paypalPaymentbuyoffer~'.$trial_category->id.':/'.$start_trial_slug->slug.'/'.$trial_category->slug;
											
											$pages[$add_url.$paypal_payment_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') PAID';
										}elseif($payment[0]->gocardless_payment == 1){
											$paypal_payment_page_url = 'payment/gocardlessPaymentbuyoffer~'.$trial_category->id.':/'.$start_trial_slug->slug.'/'.$trial_category->slug;
											
											$pages[$add_url.$paypal_payment_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') PAID';
										}
									}
								}else{
									
									$free_trial_page_url = 'starttrial/buyspecial~'.$trial_category->id.':/'.$start_trial_slug->slug.'/'.$trial_category->slug;
									$pages[$add_url.$free_trial_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') FREE';
								}
							}
						}
						
						
						/*$trial_category_url = $trial_offer_slug->slug.'/'.$trial_category->slug;
						
						$pages[$add_url.$trial_category_url] = $trial_offer_slug->page_label.'- '.$trial_category->name; */
						
						/*$free_trial_page_url = 'starttrial/buyspecial~'.$trial_category->id;
						$pages[$add_url.$free_trial_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' (Free Trial)'; 
						
						
						$authorized_payment_page_url = 'payment/buyoffer~'.$trial_category->id;
						$pages[$add_url.$authorized_payment_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' (Authorized payment checkout)';
						
						$braintree_payment_page_url = 'payment/brainTreebuyoffer~'.$trial_category->id;
						$pages[$add_url.$braintree_payment_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' (Braintree payment checkout)';
						
						$stripe_payment_page_url = 'payment/stripePaymentbuyoffer~'.$trial_category->id;
						$pages[$add_url.$stripe_payment_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' (Stripe payment checkout)';*/
						
					}
					
					
					foreach($trial_categories as $trial_category){
						$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
						$this->db->order_by('pos', 'asc');
						$this->db->where("display_trial", 1);
						$this->db->where("upsale", 1);
						$trialOffers = $this->query_model->getbySpecific("$tblspecialoffer", 'cat_id', $trial_category->id);
						
					if(!empty($trialOffers)){
						foreach($trialOffers as $trialOffer){
							
							$payment = $this->query_model->getByTable('tbl_payments');
							if(!empty($payment)){
								
								$tbl_onlinespecial_upsales = $this->query_model->getTrialOffersUpsellsTableName();
								$upsellDetail = $this->query_model->getbySpecific("$tbl_onlinespecial_upsales",'trial_offer_id',$trialOffer->id);
								
								if(!empty($upsellDetail)){
									if($payment[0]->authorize_net_payment == 1){
									$authorized_payment_page_url = 'trial_upsells_payment/authorized_payment_gateway/'.$trialOffer->id;
									$pages[$add_url.$authorized_payment_page_url] = $trial_category->name.' ~ '.$this->query_model->getMetaDescReplace($trialOffer->offer_title).'<br>Upsell: '.$this->query_model->getMetaDescReplace($upsellDetail[0]->up_title);
									
								}elseif($payment[0]->braintree_payment == 1){
									$braintree_payment_page_url = 'trial_upsells_payment/brainTreePaymentGateway/'.$trialOffer->id;
									$pages[$add_url.$braintree_payment_page_url] = $trial_category->name.' ~ '.$this->query_model->getMetaDescReplace($trialOffer->offer_title).'<br>Upsell:  '.$this->query_model->getMetaDescReplace($upsellDetail[0]->up_title);
									
								}elseif($payment[0]->stripe_payment == 1){
									$stripe_payment_page_url = 'trial_upsells_payment/stripe_payment_gateway/'.$trialOffer->id;
								$pages[$add_url.$stripe_payment_page_url] = $trial_category->name.' ~ '.$this->query_model->getMetaDescReplace($trialOffer->offer_title).'<br>Upsell:  '.$this->query_model->getMetaDescReplace($upsellDetail[0]->up_title);
								}elseif($payment[0]->stripe_ideal_payment == 1){
									$stripe_payment_page_url = 'trial_upsells_payment/stripe_ideal_payment_gateway/'.$trialOffer->id;
								$pages[$add_url.$stripe_payment_page_url] = $trial_category->name.' ~ '.$this->query_model->getMetaDescReplace($trialOffer->offer_title).'<br>Upsell:  '.$this->query_model->getMetaDescReplace($upsellDetail[0]->up_title);
								}elseif($payment[0]->paypal_payment == 1){
									$paypal_payment_page_url = 'trial_upsells_payment/paypal_payment_gateway/'.$trialOffer->id;
								$pages[$add_url.$paypal_payment_page_url] = $trial_category->name.' ~ '.$this->query_model->getMetaDescReplace($trialOffer->offer_title).'<br>Upsell:  '.$this->query_model->getMetaDescReplace($upsellDetail[0]->up_title);
								}elseif($payment[0]->gocardless_payment == 1){
									$paypal_payment_page_url = 'trial_upsells_payment/gocardless_payment_gateway/'.$trialOffer->id;
								$pages[$add_url.$paypal_payment_page_url] = $trial_category->name.' ~ '.$this->query_model->getMetaDescReplace($trialOffer->offer_title).'<br>Upsell:  '.$this->query_model->getMetaDescReplace($upsellDetail[0]->up_title);
								}
								}
								
							}
								/*$authorized_payment_page_url = 'trial_upsells_payment/authorized_payment_gateway/'.$trialOffer->id;
								$pages[$add_url.$authorized_payment_page_url] = 'Upsell: '.$trialOffer->title.' (Authorized payment checkout)';
								
								$braintree_payment_page_url = 'trial_upsells_payment/brainTreePaymentGateway/'.$trialOffer->id;
								$pages[$add_url.$braintree_payment_page_url] = 'Upsell:  '.$trialOffer->title.' (Braintree payment checkout)';
								
								$stripe_payment_page_url = 'trial_upsells_payment/stripe_payment_gateway/'.$trialOffer->id;
								$pages[$add_url.$stripe_payment_page_url] = 'Upsell:  '.$trialOffer->title.' (Stripe payment checkout)';*/
							}
						}
					}
					
				}
				
				//echo '<pre>pages'; print_r($pages); die;
		}
		// program form
		elseif($form_type_id == 2){
			
			$program_nav = $this->query_model->getCategory("programs");
			if(!empty($program_nav)){
				$col = 1;
					foreach($program_nav as $nav_item_prog){
					$this->db->where('published',1);
					$query_subcat=$this->db->query("select `id` from tblprogram where category=".$nav_item_prog->cat_id."");
									$query_subcat=$query_subcat->result();
									
									$cat_name=str_replace(" ",'-',trim($nav_item_prog->cat_name));
									
									
									$published = 1;
									$query_sub = $this->query_model->getbySpecificRecord("tblprogram", "category", $nav_item_prog->cat_id,$published);
									
									if(isset($query_sub) && !empty($query_sub)) {
									$category_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug;
									$pages[$add_url.$category_url] = '<b>'.$nav_item_prog->cat_name.' - <span class="form-module-span-text">Main Cateogry </span></b>';
									
									foreach($query_sub as $subnav_item_prog){						
											$subcat_name=str_replace(" ",'-',trim($subnav_item_prog->program)); 
											
											/*if($subnav_item_prog->landing_checkbox == 1){ 
													$program_url = '';
														if(!empty($subnav_item_prog->landing_program)){
															$program_url = $subnav_item_prog->landing_program;
														}else{
															$program_url = $subnav_item_prog->landing_page_url;
														}
														
															$program_page_url = $program_url;
															$pages[$add_url.$program_page_url] = $subnav_item_prog->buttonName;
														
													 } 
													elseif($subnav_item_prog->stand_alone_page == 1){ 
													 		$program_page_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug.'/'.$subnav_item_prog->program_slug;
															$pages[$add_url.$program_page_url] = $subnav_item_prog->buttonName;
													  }*/
													  
													$program_page_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug.'/'.$subnav_item_prog->program_slug;
													$pages[$add_url.$program_page_url] = $subnav_item_prog->buttonName;
											 }
											 
									}
							$col++; 
						}
		
					}
					
					//echo '<pre>pages'; print_r($pages); die;
		
		}
		
		
		// contact us
		elseif($form_type_id == 3){
			
			if($multiLocation[0]->field_value == 1 && $multiSchool == 0){
				foreach($allLocations as $allLocation){
						$contact_url = $contact_slug->slug.'/'.$allLocation->slug;
						$pages[$add_url.$contact_url] = $contact_slug->page_label.'- '.$allLocation->name;
					}
			} else{
					$contact_url = $contact_slug->slug;
					$pages[$add_url.$contact_url] = $contact_slug->page_label;
			}
			
			$student_section_contact_url = $student_section_slug->slug.'/contact';
			$pages[$add_url.$student_section_contact_url] = 'Studentsection Contact';
		}
		//dojocart forms
		elseif($form_type_id == 4){
			
				$paymentDetail = $this->query_model->getbySpecific('tbl_payments','id',1); 
        
				$this->db->where("published", 1);
				$all_dojocart = $this->query_model->getbyTable("tbl_dojocarts");
					foreach ($all_dojocart as $dojocart_list){

						if($paymentDetail[0]->authorize_net_payment == 1 || $paymentDetail[0]->braintree_payment == 1   || $paymentDetail[0]->stripe_payment == 1   || $paymentDetail[0]->stripe_ideal_payment == 1   || $paymentDetail[0]->paypal_payment == 1   || $paymentDetail[0]->gocardless_payment == 1  ){
				          if (!empty($dojocart_list->payment_type && $dojocart_list->payment_type == 'paid') ) {
				                if( !empty($paymentDetail[0]->authorize_net_payment) && $paymentDetail[0]->authorize_net_payment == 1 ){
				                  $action_value = 'dojocartpayment/authorized_payment_gateway/';
				                }

				                if( !empty($paymentDetail[0]->braintree_payment) && $paymentDetail[0]->braintree_payment == 1 ){
				                  $action_value = 'dojocartpayment/brainTreePaymentGateway/';
				                }
								
								if( !empty($paymentDetail[0]->stripe_payment) && $paymentDetail[0]->stripe_payment == 1 ){
				                  $action_value = 'dojocartpayment/stripe_payment_gateway/';
				                }
								
								if( !empty($paymentDetail[0]->stripe_ideal_payment) && $paymentDetail[0]->stripe_ideal_payment == 1 ){
				                  $action_value = 'dojocartpayment/stripe_ideal_payment_gateway/';
				                }
								
								if( !empty($paymentDetail[0]->paypal_payment) && $paymentDetail[0]->paypal_payment == 1 ){
				                  $action_value = 'dojocartpayment/paypal_payment_gateway/';
				                }
								
								if( !empty($paymentDetail[0]->gocardless_payment) && $paymentDetail[0]->gocardless_payment == 1 ){
				                  $action_value = 'dojocartpayment/gocardless_payment_gateway/';
				                }
								
				            }else{
				                $action_value = 'dojocartpayment/buyspecial/';
				              }
				      }
				        else{
				          $action_value = 'dojocartpayment/buyspecial/';
				        }


						$dojocart_pages_url = 'promo/'.$dojocart_list->slug;
						$pages[$add_url.$dojocart_pages_url] = 'Dojocart- '.$dojocart_list->product_title;
						
					}
						
		}
		return $pages;
		
	}
	
	
	public function checkMultiWebhookIsOn(){
		$result = 0;
		$configCalendar = $this->query_model->getbyTable("tblconfigcalendar");
		if($configCalendar[12]->field_value == 1){
			$result = 1;
		}
		
		return $result;
	}
	
	
	

public function saveWebLeadsOnPerfectmind($postData, $formModelDetail){
	

		$perfectmind_api_result = $this->query_model->getbyTable("tbl_perfectmind_api");
		
		if($perfectmind_api_result[0]->multi_perfectmind_check == 1){
				$perfectmindDetail = $this->query_model->getLocationIdForRainMarker($postData);
			
		}else{
				$perfectmindDetail = $perfectmind_api_result;
		}
		
		
		if(!empty($perfectmind_api_result)){
			
			if($perfectmind_api_result[0]->type == 1 && !empty($perfectmind_api_result[0]->subdomain)){
				
				if(!empty($perfectmindDetail)){
					
					if(!empty($perfectmindDetail[0]->perfectmind_access_key) && !empty($perfectmindDetail[0]->perfectmind_client_number)){
						
						$subdomain = $perfectmind_api_result[0]->subdomain;
						$url = "https://$subdomain.perfectmind.com/api/2.0/B2C/Records?tableName=Contact";
				
						// set form all values in a format way
						$formData = $this->setFormDataValueInFormat($postData);
						
						$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
						$first_name = 'N/A';
						$last_name = 'N/A';
						if(!empty($full_name)){
							$user_full_name = explode(' ',$full_name);
							$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
							
							if(!empty($user_full_name)){
								unset($user_full_name[0]);
							}
							$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
						} 
						// here we define the data we are posting in order to perform an update
						$post = array(
							'FirstName'  => $first_name,
							'LastName' => $last_name,
							'Email'  => $formData['email'],
							//'Birthdate'  => '',
							//'Gender'  => '',
							'PrimaryNumber' => $formData['phone'],
							'Type' => 'Lead',
							'IsPrimaryContactForAccount' => true,
							"Location" => $formData['location'],
							"Program" => $formData['program'],
							'QuickNote' => $formData['message'],
							
						); 
						
						
						//echo "<pre>postData"; print_r($formData); die;
						$data_string = json_encode($post);
						$data_string = '['.$data_string.']';
		//echo $data_string; 
						$ch = curl_init($url);                                                                     
						curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");                                                                     
						curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);                                                                  
						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      
						curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);                                                                      
						curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);                                                                      
						curl_setopt($ch, CURLOPT_HTTPHEADER, array(                                                                          
							'X-Access-Key:'.$perfectmindDetail[0]->perfectmind_access_key,                                                                                
							'X-Client-Number:'.$perfectmindDetail[0]->perfectmind_client_number,                                                                                
							'Content-Type: application/json',                                                                                
							'Content-Length: ' . strlen($data_string))                                                                       
						);                                                                                                                   
																																			 
						$result = curl_exec($ch);
						$err = curl_error($ch);

						curl_close($ch);
						//echo $err;
						//echo '<pre>'; print_r($result); die;
						
						
						 
						
					}
				}
			}
			
		}
		
}	
	

	public function showCartOrderLeadTab(){
		$result = 0;
		
		$query = $this->db->query('SELECT `id` FROM `tbl_dojocart_orders` where is_delete = 0');
		$totalLeads = $query->num_rows();
		
		if(!empty($totalLeads) && $totalLeads > 0){
			$result = 1;
		}else{
			$query = $this->db->query('SELECT `id` FROM `tbl_dojocarts` where published = 1');
			$totalDojocart = $query->num_rows();
			
			if(!empty($totalDojocart) && $totalDojocart > 0){
				$result = 1;
			}
		}
		
		return $result;
	}
	
	
	public function showWebhookOrderLeadTab(){
		$result = 1;
		
		$query = $this->db->query('SELECT `id` FROM `tbl_webhook_leads` where is_delete = 0');
		$totalLeads = $query->num_rows();
		
		if(!empty($totalLeads) && $totalLeads > 0){
			$result = 1;
		}else{
			/*$query = $this->db->query('SELECT `id` FROM `tbl_webhook_apis` where published = 1');
			$totalDojocart = $query->num_rows();
			
			if(!empty($totalDojocart) && $totalDojocart > 0){
				$result = 1;
			}*/
		}
		
		return $result;
	}
	
	
	
	public function checkAllFormsConnectedAutoResponder($formModuleDetail){
		//echo "<prE>formModuleDetail"; print_r($formModuleDetail); die;
		$result = array();
		if(!empty($formModuleDetail)){
			if(!empty($formModuleDetail->admin_auto_responder_id)){
				$exitsAdminAutoResponer = $this->query_model->getBySpecific('tbl_form_autoresponders','id',$formModuleDetail->admin_auto_responder_id);
				if(empty($exitsAdminAutoResponer)){
					$result['admin_auto_responder_id'] = 0;
				}
			}else{
				$result['admin_auto_responder_id'] = 0;
			}
			
			if($formModuleDetail->user_email_option == 1){
				if(!empty($formModuleDetail->customer_auto_responder_id)){
					$exitsClientAutoResponer = $this->query_model->getBySpecific('tbl_form_autoresponders','id',$formModuleDetail->customer_auto_responder_id);
					if(empty($exitsClientAutoResponer)){
						$result['customer_auto_responder_id'] = 0;
					}
				}else{
					$result['customer_auto_responder_id'] = 0;
				}
			}
		}
		
		return !empty($result) ? 0 : 1;
	}
	
	public function getTwilioApiType(){
		
		$result = array();
		
		$twilioApi =  $this->query_model->getbySpecific('tbl_twilio', 'id', 1);
		
		if(!empty($twilioApi)){
			
			if($twilioApi[0]->type == 1 && $twilioApi[0]->send_user_msg == 1 && !empty($twilioApi[0]->checkbox_text)){
				$result = $twilioApi[0];
			}
			
		}
		return $result;
	}
	
	
	
	
	public function connectFormToTwillioAPi($data, $form_type, $extraContentArr = null){
		
		$result = array();
		$result['client_msg_template'] = '';
		$result['admin_msg_template'] = '';
		
		$twilioApi = $this->query_model->getbySpecific('tbl_twilio', 'id', 1);
		
		// set form all values in a format way
		$formData = $this->setFormDataValueInFormat($data);
		//echo "<pre>formData"; print_r($formData); die;
		if(!empty($twilioApi)){
			
			$twilioApi = $twilioApi[0];
				
				$msgTemplate =  $this->query_model->getbySpecific('tbl_twillio_msg_templates', 'form_type', $form_type);
				
				
				if(!empty($msgTemplate) && $twilioApi->type == 1){
					
					// ADMIN MSG TEMPLATE
					
					if($twilioApi->send_user_msg == 1){
						if(isset($formData['twilio_checkbox']) && $formData['twilio_checkbox'] == 1){
							$result['client_msg_template'] = $this->query_model->replaceAutoResponderVaribles($msgTemplate[0]->client_msg, $formData, $extraContentArr);
						}
					}
					
					
					if($twilioApi->send_admin_msg == 1){
						$result['admin_msg_template'] = $this->query_model->replaceAutoResponderVaribles($msgTemplate[0]->admin_msg, $formData, $extraContentArr);
					}
					
					
					if(!empty($result)){
						
						$this->sendMsgToTwilioApi($formData, $twilioApi,$result);
					}
					
					
				}
			
		}
	}
	
	public function sendMsgToTwilioApi($formData,$twilioApi, $msgTemplate){
		
		
		include_once './vendor/Twilio/autoload.php';
		include_once("./vendor/Twilio/Rest/Client.php");
		
		// Your Account Sid and Auth Token from twilio.com/console
		$sid    = $twilioApi->sid; # test sid
		$token  = $twilioApi->token;# test token
		
		$twilio = new Twilio\Rest\Client($sid, $token);
		
		
			// reciver test number +13472270477
			try{
				
				if(!empty($msgTemplate['client_msg_template'])){
					//// Send Twillio msg to client
					$clientPhoneNumber = (isset($formData['phone']) && !empty($formData['phone'])) ? $formData['phone'] : '';
		
					if(!empty($clientPhoneNumber)){
						
						$clientPhoneNumber = trim(str_replace(array("(",")"," ","-"),'',$clientPhoneNumber));
						$clientPhoneNumber = '+1'.$clientPhoneNumber;
						
						$client_message = $twilio->messages
									  ->create($clientPhoneNumber,
											   array(
												   "body" => $msgTemplate['client_msg_template'],
												   "from" => $twilioApi->from_phone_number,
												   "mediaUrl" => "https://dojoservers.com/~demov5/upload/ATA-logo11.png"
											   )
									  );
					}
				}
				
			
			}catch (Exception $e) {
				//echo 'Caught exception: ',  $e->getMessage(), "\n"; die;
			}
			
			
			
			try{
				
				if(!empty($msgTemplate['admin_msg_template'])){
					
					$this->db->select('phone');
					$mainLocation = $this->query_model->getMainLocation("tblcontact");
					$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
					
					$adminPhoneNumber = $twilioApi->twilio_cell_number;
					
					if($twilioApi->multi_twilio_check == 1 ){
						if($multiLocation[0]->field_value == 1){
									if(isset($formData['location']) && !empty($formData['location'])){
										$this->db->select('twilio_cell_number');
										$selectedLocation = $this->query_model->getBySpecific('tblcontact','name',$formData['location']);
										if(!empty($selectedLocation) && !empty($selectedLocation[0]->twilio_cell_number)){
											$adminPhoneNumber = $selectedLocation[0]->twilio_cell_number;
										}
										
									}
									
								}
					}
					
					if(!empty($adminPhoneNumber)){
						
						$adminPhoneNumber = trim(str_replace(array("(",")"," ","-"),'',$adminPhoneNumber));
						$adminPhoneNumber = '+1'.$adminPhoneNumber;
						
						$admin_message = $twilio->messages
									  ->create($adminPhoneNumber,
											   array(
												   "body" => $msgTemplate['admin_msg_template'],
												   "from" => $twilioApi->from_phone_number,
												   "mediaUrl" => "https://dojoservers.com/~demov5/upload/ATA-logo11.png"
											   )
									  ); 
					}
					
				}
				
			}catch (Exception $e) {
				//echo 'Caught exception: ',  $e->getMessage(), "\n"; die;
			}
			
			
		/*echo "<pre>client_message"; print_R($client_message);
		echo "<pre>admin_message"; print_R($admin_message);
		die;*/
		//print($message->sid); die;			
		
		
	}
	
	
	public function getActiveApisNames(){
		$result = array();
		
		//mailchimp api
		$this->db->select('type');
		$tblmailchimp = $this->query_model->getbySpecific('tblmailchimp', 'id', 1);
		if(!empty($tblmailchimp) && $tblmailchimp[0]->type == 1){
			$result['mailchimp'] = "Mailchimp";
		}
		
		
		//activeCampaign api
		$this->db->select('type');
		$active_campaign = $this->query_model->getbySpecific('tbl_active_campaign', 'id', 1);
		if(!empty($active_campaign) && $active_campaign[0]->type == 1){
			$result['active_campaign'] = "Active Campaign";
		}
		
		//sparkpost  api
		$this->db->select('type');
		$sparkpost_mail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
		if(!empty($sparkpost_mail) && $sparkpost_mail[0]->type == 1){
			$result['sparkpost_mail'] = "Sparkpost Autoresponder";
		}
		
		//elastic email  api
		$this->db->select('type');
		$elastic_mail = $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
		if(!empty($elastic_mail) && $elastic_mail[0]->type == 1){
			$result['elastic_mail'] = "Elastic Email Autoresponder";
		}


		//rainmaker api
		$this->db->select('type');
		$tblrainmaker = $this->query_model->getbySpecific('tblrainmaker', 'id', 1);
		if(!empty($tblrainmaker) && $tblrainmaker[0]->type == 1){
			$result['rainmaker'] = "Rainmaker";
		}
		
		//kicksite api
		$this->db->select('type');
		$kicksite = $this->query_model->getbySpecific('tbl_kicksite', 'id', 1);
		if(!empty($kicksite) && $kicksite[0]->type == 1){
			$result['kicksite'] = "Kicksite";
		}
		
		//velocify api
		$this->db->select('type');
		$velocify =  $this->query_model->getbySpecific('tbl_velocify', 'id', 1);
		if(!empty($velocify) && $velocify[0]->type == 1){
			$result['velocify'] = "Velocify";
		}
		
		//perfectmind api
		$this->db->select('type');
		$perfectmind = $this->query_model->getbySpecific('tbl_perfectmind_api', 'id', 1);
		if(!empty($perfectmind) && $perfectmind[0]->type == 1){
			$result['perfectmind'] = "Perfectmind";
		}
		
		//mystudio api
		$this->db->select('type');
		$mystudio = $this->query_model->getbySpecific('tbl_mystudio', 'id', 1);
		if(!empty($mystudio) && $mystudio[0]->type == 1){
			$result['mystudio'] = "MyStudio";
		}
		
		$this->db->select('type');
		$mat_api = $this->query_model->getbySpecific('tbl_mat_api', 'id', 1);
		if(!empty($mat_api) && $mat_api[0]->type == 1){
			$result['mat_api'] = "MAT";
		}
		
		$this->db->select('type');
		$mindbody = $this->query_model->getbySpecific('tbl_mindbody', 'id', 1);
		if(!empty($mindbody) && $mindbody[0]->type == 1){
			$result['mindbody'] = "Mind body";
		}
		
		
		//chargify api
		/*$chargify = $this->query_model->getbySpecific('tbl_chargify', 'id', 1);
		if(!empty($chargify) && $chargify[0]->type == 1){
			$result['chargify'] = "Chargify";
		}
		
		//fb messenger api
		$fb_messenger =  $this->query_model->getbySpecific('tbl_fb_messenger', 'id', 1);
		if(!empty($fb_messenger) && $fb_messenger[0]->type == 1){
			$result['fb_messenger'] = "Facebook Messenger";
		}
		
		//chargify api
		$tinyjpg =  $this->query_model->getbySpecific('tbl_chargify', 'id', 1);
		if(!empty($tinyjpg) && $tinyjpg[0]->tinyjpg_key != ""){
			$result['tinyjpg'] = "Tinyjpg";
		}*/
		
		
		
		//twillio api
	/*	$this->db->select('type');
		$twilio =  $this->query_model->getbySpecific('tbl_twilio_chat_api', 'id', 1);
		if(!empty($twilio) && $twilio[0]->type == 1){
			$result['twilio'] = "Twilio";
		}*/
		
		
		$payments =  $this->query_model->getbySpecific('tbl_payments', 'id', 1);
		//authorize payment api
		if(!empty($payments) && $payments[0]->authorize_net_payment == 1){
			$result['authorize_net_payment'] = "Authorize. Net Payment";
		}
		
		//braintree payment api
		if(!empty($payments) && $payments[0]->braintree_payment == 1){
			$result['braintree_payment'] = "Braintree Payment";
		}
		
		////stripe payment api
		if(!empty($payments) && $payments[0]->stripe_payment == 1){
			$result['stripe_payment'] = "Stripe Payment";
		}
		
		if(!empty($payments) && $payments[0]->stripe_ideal_payment == 1){
			$result['stripe_ideal_payment'] = "Stripe With iDEAL Payment";
		}
		
		if(!empty($payments) && $payments[0]->paypal_payment == 1){
			$result['paypal_payment'] = "Paypal Payment";
		}
		if(!empty($payments) && $payments[0]->gocardless_payment == 1){
			$result['gocardless_payment'] = "Gocardless Payment";
		}
		
		//email marketing api
		/*$this->db->select('email_marketing');
		$setting =  $this->query_model->getbyTable("tblsite");
		if(!empty($setting) && $setting[0]->email_marketing == 1){
			$result['email_marketing'] = "Email Marketing";
		}*/
		
		return $result;
		
		
	}
	
	
	public function get_gdpr_compliant(){
		
		$this->db->select('gdpr_compliant');
		$site_setting = $this->query_model->getbyTable("tblsite");
		
		$gdpr_compliant = ($site_setting[0]->gdpr_compliant == 1) ? 1 : 0;
		
		return $gdpr_compliant;
	}
	
	
	public function showProgramsListOnFroms(){
		
		$this->db->select('forms_programs_dropdown');
		$site_setting = $this->query_model->getbyTable("tblsite");
		
		$forms_programs_dropdown = ($site_setting[0]->forms_programs_dropdown == 1) ? 1 : 0;
		
		return $forms_programs_dropdown;
	}
	
	public function programsListOnFromDropdowns($cat_id = null){
		
		$programsArr = array();
		$form_programs_list = array();
		
		$this->db->select(array('cat_id','cat_name'));
		$this->db->where('published',1);
		if(!empty($cat_id) && $cat_id > 0){
			$this->db->where('cat_id',$cat_id);
		}
		$programCats = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
		
			if(!empty($programCats)){
				foreach($programCats as $program_cat){
					$this->db->select(array('id','program','ages'));
					$this->db->where('published',1);
					$programs = $this->query_model->getBySpecific('tblprogram','category',$program_cat->cat_id);
					
					if(!empty($programs)){
						foreach($programs as $program){
							$programsArr[$program->id] = $program;
						}
					}
				}
			}
		
		
		$form_programs_list = $programsArr;
		
		$this->db->select('program_show_order_type');
		$site_setting = $this->query_model->getBySpecific('tblsite','id',1);
		if(!empty($programsArr) && isset($site_setting[0]->program_show_order_type) && !empty($site_setting[0]->program_show_order_type)){
			if($site_setting[0]->program_show_order_type == "show_alphabetically"){
				$form_programs_list = array();
				foreach($programsArr as $form_program){
					$form_programs_list[trim($form_program->program)] = $form_program;
				}
				
				ksort($form_programs_list);
			}elseif($site_setting[0]->program_show_order_type == "show_by_age"){
				
				$form_programs_list = $this->arrangeProgramsSortByAges($programsArr,'object');
			}
		}
		
		//echo '<pre>form_programs_list'; print_r($form_programs_list); die;
		return $form_programs_list;
	}
	
	public function arrangeProgramsSortByAges($programsArr, $request_type = 'object'){
		
		$result = array();
		$program_list_arr = array();
		if(!empty($programsArr)){
			foreach($programsArr as $program){
				if($request_type == "array"){
					$program_ages = $program['ages'];
				}else{
					$program_ages = $program->ages;
				}
				
				//$program_ages = 'test 2-8yeards';
				if(!empty($program_ages)){
					if (strpos($program_ages, '+') !== false) {
						$age_result = trim(str_replace('+','',$program_ages));
						
						preg_match_all('!\d+!', $age_result, $matches); 
						
						$age = (isset($matches[0][0]) && !empty($matches[0][0])) ? $matches[0][0] : $age_result;
						$result[$age][] = $program;
					} elseif (strpos($program_ages, '-') !== false) {
						
						$age_result = explode('-',$program_ages);
						
						$min_age = (isset($age_result[0]) && !empty($age_result[0])) ? trim($age_result[0]) : '';
						$max_age = (isset($age_result[1]) && !empty($age_result[1])) ? trim($age_result[1]) : '';
						
						preg_match_all('!\d+!', $min_age, $min_age_matches); 
						$minimum_age = (isset($min_age_matches[0][0]) && !empty($min_age_matches[0][0])) ? $min_age_matches[0][0] : '';
						
						preg_match_all('!\d+!', $max_age, $max_age_matches); 
						$maximum_age = (isset($max_age_matches[0][0]) && !empty($max_age_matches[0][0])) ? $max_age_matches[0][0] : '';
						
						$result[$minimum_age][$maximum_age] = $program;
						
					}elseif (strpos(strtolower($program_ages), 'all') !== false) {
						
						$age = 100;
						$result[$age][] = $program;
					}else {
						$age = $program_ages;
						$result[$age][] = $program;
					}
				}else{
					$age = 101;
					$result[$age][] = $program;
				}
				
			}
			
			ksort($result);
			
			$programLists = array();
			if(!empty($result)){
				foreach($result as $key => $programs){
					ksort($programs);
					$programLists[] = $programs;
				}
				
				
				foreach($programLists as $key => $programs){
					foreach($programs as $program){
						if($request_type == "array"){
							$program_list_arr[$program['id']] = $program;
						}else{
							$program_list_arr[$program->id] = $program;
						}
						
					}
					
				}
			}
			
			
		}
		
		return $program_list_arr;
	}
	
	public function checkCronJobsForCoupons(){
		$resultArr = array();
		
		$cronJobs =	$this->query_model->getByTable('tbl_coupons_cronjobs');
		
		if(!empty($cronJobs)){
			
			$currentDate = date('Y-m-d'); 
			
			foreach($cronJobs as $cron_job){
				
				if($cron_job->execute_date == $currentDate){
					$resultArr[$cron_job->type] = 0;
				}else{
					$resultArr[$cron_job->type] = 1;
				}
				
			}
		}
		return $resultArr;
	}
	
	
	public function getGdprCompliantText(){
		
		$result['gdpr_compliant_txt1'] = $this->query_model->getStaticTextTranslation('gdpr_compliant_txt1');
		
		$result['gdpr_compliant_txt2'] = $this->query_model->getStaticTextTranslation('gdpr_compliant_txt2');
		
		$result['gdpr_compliant_submit_btn_text'] = ($this->query_model->get_gdpr_compliant() == 1) ? $this->query_model->getStaticTextTranslation('submit') : $this->query_model->getStaticTextTranslation('go');
 		
		return $result;
	}
	
	
	public function isTrialOfferUnique(){
		
		$multiConfig = $this->query_model->getByTable('tblconfigcalendar');
		
		$result = ($multiConfig[13]->field_value == 1) ? 'unique_' : '';
		
		return $result;
	}
	
	
	
	public function programsCatAndProgramLists(){
		
		$programsArr = array();
		
		$this->db->select(array('cat_id','cat_name'));
		$this->db->where('published',1);
		if(!empty($cat_id) && $cat_id > 0){
			$this->db->where('cat_id',$cat_id);
		}
		$programCats = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
		
			if(!empty($programCats)){
				foreach($programCats as $program_cat){
					foreach($program_cat as $program_c){
						$programsArr['program_cat~'.$program_cat->cat_id]['cat_id'] = $program_cat->cat_id;
						$programsArr['program_cat~'.$program_cat->cat_id]['cat_name'] = $program_cat->cat_name.' - Main Category';
					}
					
					$this->db->select(array('id','program'));
					$this->db->where('published',1);
					$programs = $this->query_model->getBySpecific('tblprogram','category',$program_cat->cat_id);
					
					if(!empty($programs)){
						foreach($programs as $program){
							$programsArr['program~'.$program->id] = $program;
						}
					}
				}
			}
		
		return $programsArr;
	}
	
	
	public function getViewSpecialUrl($trialCat){
		$view_special_url = '';
		
		$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
		$program_slug = $program_slug[0];
		
		if(!empty($trialCat->program_type) && !empty($trialCat->program_id)){
			if($trialCat->program_type == "program_cat"){
				$this->db->select(array('cat_id','cat_name','cat_slug'));
				$this->db->where('published',1);
				$programCats = $this->query_model->getBySpecific('tblcategory','cat_id',$trialCat->program_id);
				
				
				if(!empty($programCats)){
					$view_special_url =	base_url().$program_slug->slug.'/'.$programCats[0]->cat_slug;
				}
			}else{
				$this->db->select(array('id','program','program_slug','category'));
				$this->db->where('published',1);
				$programDetail = $this->query_model->getBySpecific('tblprogram','id',$trialCat->program_id);
				
				
				
				if(!empty($programDetail)){
					
					$this->db->select(array('cat_id','cat_name','cat_slug'));
					$this->db->where('published',1);
					$programCats = $this->query_model->getBySpecific('tblcategory','cat_id',$programDetail[0]->category);
					
					if(!empty($programCats)){
						$view_special_url =	base_url().$program_slug->slug.'/'.$programCats[0]->cat_slug.'/'.$programDetail[0]->program_slug;
					}
					
				}
			}
		}
		return $view_special_url;
	}
	
	
	
function checkMultiStudentPassword($table,$password,$location_id = null){
		$where = '(password="'.$password.'" and id = "'.$location_id.'")';
		$this->db->where($where);
		return $this->db->get($table)->result();
}


function getCurrentLocationCityStateName(){
	$school_slug = $this->query_model->getbySpecific('tblmeta', 'id', 51);
	$school_slug = $school_slug[0]->slug;
	
	$resultArr = array();
	$resultArr['current_city_state'] = '';
	if($this->uri->segment(1) != "" && $this->uri->segment(1) == $school_slug){
		
		if($this->uri->segment(2) != ""){
			
			$this->db->select(array('id','name','slug','address','city','state','zip'));
			$contactDetail = $this->query_model->getBySpecific('tblcontact','slug',$this->uri->segment(2));
			
			$resultArr['current_city_state'] = !empty($contactDetail) ? $contactDetail[0]->name : '';
			
		
		}
		
	}
	return $resultArr;
	
}


public function getFormPageUrl($page_url = null,$postData = null){
	
	if(!empty($page_url)){
		$multiSchool =  $this->query_model->getbySpecific("tblconfigcalendar",'id',12);
		
			if($multiSchool[0]->field_value == 1){
				if(isset($postData['message'])){
					$contact_slug = $this->query_model->getbySpecific('tblmeta', 'id', 38);
					$contact_slug = $contact_slug[0]->slug;
		
					$explodePageUrl = explode('/',$page_url);
					
					if(isset($explodePageUrl[1]) && !empty($explodePageUrl[1])){
						if($contact_slug == $explodePageUrl[1]){
							$page_url = '/'.$contact_slug;
						}
					}
				}
			}
	}
			
	
		return $page_url;
}
	
	
	
	public function programsCats(){
		
		$programCats = array();
		
		$this->db->select(array('cat_id','cat_name'));
		$this->db->where('published',1);
		
		$programCats = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
		
		
		
		return $programCats;
	}
	
	
	public function programsListByCatId($cat_id = null){
		
		$programsArr = array();
		
		$this->db->select(array('cat_id','cat_name'));
		$this->db->where('published',1);
		if(!empty($cat_id) && $cat_id > 0){
			$this->db->where('cat_id',$cat_id);
		}
		$programCats = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
		
			if(!empty($programCats)){
				foreach($programCats as $program_cat){
					$this->db->select(array('id','program'));
					$this->db->where('published',1);
					$this->db->where('show_learn_more',1);
					$programs = $this->query_model->getBySpecific('tblprogram','category',$program_cat->cat_id);
					
					if(!empty($programs)){
						foreach($programs as $program){
							$programsArr[$program->id] = $program;
						}
					}
				}
			}
		return $programsArr;
	}
	
	
	
	/********** code for download and video thread ************/
	public function getCategoryTreeForParentId($cat_type = null, $parent_id = 0) {
		
		 $categories = array();
		 
		 $this->db->from('tblcategory');
		 if(!empty($cat_type)){
			  $this->db->where('cat_type', $cat_type); 
		  }
		  $this->db->where('parent_id', $parent_id);
		  $result = $this->db->get()->result();
		  
		  foreach ($result as $mainCategory) {
			$category = array();
			$category['cat_id'] = $mainCategory->cat_id;
			$category['cat_name'] = $mainCategory->cat_name;
			$category['cat_slug'] = $mainCategory->cat_slug;
			$category['parent_id'] = $mainCategory->parent_id;
			$category['permission'] = $mainCategory->permission;
			$category['sub_categories'] = $this->getCategoryTreeForParentId($cat_type,$category['cat_id']);
			$categories[$mainCategory->cat_id] = $category;
		  }
		 
		  return $categories;
	}
	
	public function getCategoryTreeHTML($cat_type = null, $parent_id = 0,$level, $selected_cat_id = 0){
		
		 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
		$is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', '');  
      $str = '';
      
	  $this->db->from('tblcategory');
		 if(!empty($cat_type)){
			  $this->db->where('cat_type', $cat_type); 
		  }
		  $this->db->where('parent_id', $parent_id);
		  $this->db->order_by('pos','ASC');
		  $result = $this->db->get()->result();
		 
		 $className = ($parent_id == 0) ? "mainCat" : 'subCat';
		  if(!empty($result)){
			 $level++;
			 foreach($result as $cat){
				 
				if($cat->cat_id == $this->uri->segment(4) || $cat->cat_id == $selected_cat_id){
					//$activeClass = 'active selected';
					$activeClass = 'active';
				}else{
					$activeClass = '';
				}
				
             $str .= '<li   id="menu_'.$cat->cat_id.'" class="az-contact-item little_row_'.$cat->cat_id.' '.$activeClass.'">';
			 
             $str .= '<div class="az-contact-body " id="catid_'.$cat->cat_id.'">';
			 
			 $dashes = '';
			 
			 for($i = 1; $i < $level; $i++){
				 $dashes .= '<img src="'.base_url().'img/icon_dash.jpg" class="dashesImg">';
			 }
			
			if($cat_type == 'downloads'){
				$linkType = 'downloads';
			}else{
				$linkType = 'albums';
			}
			
			if($cat->published == 1 && $cat_type != 'downloads'){
				$publishedClr = 'green';
			}else{
				$publishedClr = '';
			}
			
			
			
			
			 $str .= '<a href="admin/'.$linkType.'/view/'.$cat->cat_id.'" number="'.$cat->cat_id.'" id ="cat'.$cat->cat_id.'" class="show-entries download_thread_heading" style="color:'.$publishedClr.'"><h6 class="little_row_heading_'.$cat->cat_id.'">&nbsp; '.$dashes.' '.$cat->cat_name.'</h6></a><span></span>';
			 
			 $category['sub_categories'] = $this->getCategoryTreeForParentId($cat_type,$cat->cat_id);
				 if(!empty($category['sub_categories'])){
					$str .='<ul class="'.$className.'">';
					$str .= $this->getCategoryTreeHTML($cat_type,$cat->cat_id,$level);                  
					$str .="</ul>";
				 } 
			
			$display_nav = ($is_mobile_and_tablet == 1 || $is_tablet_device == 1) ? 'display:block' : '';
			  $str .= "</div><nav class='nav_box nav_".$cat->cat_id."'>";
			  
			  if(($cat->cat_id != 25) && ($cat->cat_id != 26)) {
				  if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){
					 $str .=  '<a class="badge-primary badge cat_view_btn" url="admin/'.$linkType.'/view/'.$cat->cat_id.'">View</a>';
				  }
				  
					$str .= '<a  href="javascript:void(0)" class="badge-primary badge   full_alternate_popup" data-toggle="modal" data-target="#fullAlternatePopup" action_type="edit" item_id="'.$cat->cat_id.'"  table_name="tblcategory" form_type="full_width_row">Edit</a>';
										
			 }
			 
			  if(($cat->cat_id != 25) && ($cat->cat_id != 26)) {
				  
				  $section_type = ($cat_type == 'downloads') ? 'full_width' : 'little_row';
				  $str .= '<a class="badge-primary badge  delete_item" data-toggle="modal" data-target="#popupDeleteItem" item_id="'.$cat->cat_id.'"   table_name="tblcategory" item_title="'.$cat->cat_name.'" section_type="'.$section_type.'">Delete<input type="hidden" name="post-perm" class="post-perm" value="'.$cat->permission.'"/></a>';
			  }
										
			$str .= "</nav>";
			
			 
				 
			$str .= "</li>";  
			
				}
			  }
			  
     return $str;   
   }
   
   
	
   
	public function getCategoryDropdownOptions($cat_type = null,  $parent_id = 0,$level, $selected_id,$selected_item_id = 0){
		
      $str = '';
      
	  $this->db->from('tblcategory');
		 if(!empty($cat_type)){
			  $this->db->where('cat_type', $cat_type); 
		  }
		  $this->db->where('parent_id', $parent_id);
		  $result = $this->db->get()->result();
		 
		  if(!empty($result)){
			 $level++;
			 foreach($result as $cat){
				 $dashes = '';
			 
				 for($i = 1; $i < $level; $i++){
					 $dashes .= '- ';
				 }
				
			
				$selected  = ($selected_id == $cat->cat_id) ? "selected = selected" : '';
			
			if($selected_item_id != $cat->cat_id){
				$str .= '<option value="'.$cat->cat_id.'" '.$selected.'>'.$dashes.$cat->cat_name.'</option>';
			}
			 
             
			
			 $category['sub_categories'] = $this->getCategoryTreeForParentId($cat_type,$cat->cat_id);
				 if(!empty($category['sub_categories'])){
					$str .= $this->getCategoryDropdownOptions($cat_type,$cat->cat_id,$level, $selected_id,$selected_item_id);                  
					
				 } 
			
				}
			  }
			  
     return $str;  
   }
   
   public function getDownloadBrandcrumb($id = 0, $cat_type = null) {
		  $str = '';
		 
		  $this->db->from('tblcategory');
		  if(!empty($cat_type) && $cat_type == "videos"){
			 $this->db->where('cat_type', 'videos'); 
			  $linkType = 'videos_albums_new';
		  }else{
			  $this->db->where('cat_type', 'downloads');
			   $linkType = 'downloads';
		  }
		  
		  $this->db->where('cat_id', $id);
		  $cat = $this->db->get()->result();
			
		$student_section_slug = $this->query_model->getbySpecific('tblmeta', 'id', 47);
		$student_section_slug = $student_section_slug[0];
			  
			if(!empty($cat)){
				
				$str .= '<li class="brandcrumb_li">';
				if($cat[0]->parent_id != 0){
					$str .= '<a href="'.base_url().$student_section_slug->slug.'/'.$linkType.'/'.$cat[0]->cat_id.'">';
				}else{
					$str .= '<a href="'.base_url().$student_section_slug->slug.'/'.$linkType.'">';
				}
				$str .= $cat[0]->cat_name;
				$str .= '</a>';
				$str .= '</li>';
				$str .= $this->query_model->getDownloadBrandcrumb($cat[0]->parent_id); 
				 
			}
		
		return $str;
	}
	
	
   
	
   public function getSiteCurrencyType(){
	   $site_setting = $this->query_model->getByTable('tblsite');
	   $currencies = $this->query_model->getAllCurrencies();
	   
	   
	   $result = (isset($site_setting[0]->site_currency_type) && !empty($site_setting[0]->site_currency_type)) ? $currencies[$site_setting[0]->site_currency_type]['currency_symbol'] : '$';
	   
	   
	   return $result;
	  
   }
   
   
   public function getSiteCurrencyTypeForPaymentGateway(){
	   $site_setting = $this->query_model->getByTable('tblsite');
	   $currencies = $this->query_model->getAllCurrencies();
	  
	    $result = (isset($site_setting[0]->site_currency_type) && !empty($site_setting[0]->site_currency_type)) ? $currencies[$site_setting[0]->site_currency_type]['currency_code'] : 'USD';
	   
	   
	   return $result;
	  
   }
   
   public function getSiteCurrencyTypeForAdmin(){
	   $site_setting = $this->query_model->getByTable('tblsite');
	   $currencies = $this->query_model->getAllCurrencies();
	   
	   $result = (isset($site_setting[0]->site_currency_type) && !empty($site_setting[0]->site_currency_type)) ? $currencies[$site_setting[0]->site_currency_type]['currency_symbol'] : '$';
	   
	   return $result;
	  
   }
   
   public function getAllCurrencies(){
	   $result = array(
					'USD' => array('currency' => 'USD','currency_symbol' => '$','currency_code' => 'USD'),
					'CAD' => array('currency' => 'CAD','currency_symbol' => 'C$','currency_code' => 'CAD'),
					'AUD' => array('currency' => 'Australian Dollar','currency_symbol' => 'A$','currency_code' => 'AUD'),
					'GBP' => array('currency' => 'Great Britain Pound','currency_symbol' => '£','currency_code' => 'GBP'),
					'EUR' => array('currency' => 'Euro','currency_symbol' => '€','currency_code' => 'EUR'),
					
					'NOK' => array('currency' => 'Norwegian Krone','currency_symbol' => 'kr','currency_code' => 'NOK'),
					'DKK' => array('currency' => 'Danish Krone','currency_symbol' => 'Kr.','currency_code' => 'DKK'),
					'NZD' => array('currency' => 'New Zealand dollar','currency_symbol' => '$','currency_code' => 'NZD'),
					'PLN' => array('currency' => 'Polish Zloty','currency_symbol' => 'zł ','currency_code' => 'PLN'),
					//'SGD' => array('currency' => 'Singapore Dollar','currency_symbol' => '$','currency_code' => 'SGD'),
					'SEK' => array('currency' => 'Swedish Krona','currency_symbol' => 'kr','currency_code' => 'SEK'),
					'CHF' => array('currency' => 'Swiss Franc','currency_symbol' => 'SFr.','currency_code' => 'CHF'),
				);
		
		$this->db->select(array('authorize_net_payment','braintree_payment'));
		$paymentDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
		
		if($paymentDetail[0]->authorize_net_payment == 1 || $paymentDetail[0]->braintree_payment == 1 ){
			$result['SGD'] = array('currency' => 'Singapore Dollar','currency_symbol' => 'S$','currency_code' => 'SGD');
		}
		
		return $result;
   }
   
   
   public function getStaticTextTranslation($original_key){
		
		$text = $original_key;
		
		$record = $this->query_model->getBySpecific('static_text_translations','original_key',$original_key);
		
		if(!empty($record)){
			$record = $record[0];
			if($record->type == "english"){
				$text = trim($record->english_text);
			}else{
				$text = !empty($record->translate) ? trim($record->translate) : trim($record->english_text);
			}
		}
	  return $this->query_model->getMetaDescReplace($text);
   }
   
   
   
   public function getCustomFieldNames($customFields){
	   $resultArr = array();
	   if(!empty($customFields)){
		   foreach($customFields as $key => $custom_field){
			   //echo '<pre>custom_field'; print_R($custom_field); die;
			   $this->db->select(array('id','label_text','type'));
				$custom_field_detail = $this->query_model->getBySpecific('tbl_dojocart_custom_fields', 'id', $key);
				
				if(!empty($custom_field_detail)){
					//$custom_field_detail = $custom_field_detail[0];
					$label_text = !empty($custom_field_detail[0]->label_text) ? strtolower(trim($custom_field_detail[0]->label_text)) : '';
					if($label_text == "name" || $label_text == "full name"){
						$resultArr['name'] = $custom_field;
					}elseif($label_text == "email"){
						$resultArr['email'] = $custom_field;
					}
				}
		   }
	   }
	  return $resultArr; 
   }
   
   
   public function getTrialSpecialOffersTableName(){
		
		$multiConfig = $this->query_model->getByTable('tblconfigcalendar');
		$result = ($multiConfig[13]->field_value == 1) ? 'tbl_unique_specialoffer' : 'tblspecialoffer';
		
		return $result;
	}
	
	 public function getTrialOffersUpsellsTableName(){
		
		$multiConfig = $this->query_model->getByTable('tblconfigcalendar');
		
		$result = ($multiConfig[13]->field_value == 1) ? 'tbl_unique_onlinespecial_upsales' : 'tbl_onlinespecial_upsales';
		
		return $result;
	}
	
	 public function getTrialOffersCategoryTableName(){
		
		$multiConfig = $this->query_model->getByTable('tblconfigcalendar');
		
		$result = ($multiConfig[13]->field_value == 1) ? 'tbl_unique_onlinespecial_categories' : 'tbl_onlinespecial_categories';
		
		return $result;
	}
	
	
	
public function saveWebLeadsOnMyStudio($data){

		
		// set form all values in a format way
		$formData = $this->setFormDataValueInFormat($data);
		
		$mystudio_result = $this->query_model->getbyTable("tbl_mystudio");

		if (!empty($mystudio_result)) {	
			if($mystudio_result[0]->multi_mystudio_check == 1){

					$location_detail = $this->query_model->getLocationIdForKickSite($data);
			}else{

					$location_detail = $mystudio_result;
			}
		}
		
		

		$PROGRAM_INTERESTS = isset($formData['program']) ? $formData['program'] : '';
		
		if(!empty($mystudio_result)){

			if($mystudio_result[0]->type == 1 && !empty($location_detail[0]->ms_url) ){

				$ms_url = trim($location_detail[0]->ms_url);
				
				
				//$data['Buyer_first_name'] = (isset($formData['name']) && !empty($formData['name'])) ? $formData['name'] : 'N/A';
				
				//$data['Buyer_last_name'] = (isset($formData['last_name']) && !empty($formData['last_name'])) ? $formData['last_name'] : 'N/A';
				
				// devide full name to first name and last name 
				$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
				$first_name = 'N/A';
				$last_name = 'N/A';
				if(!empty($full_name)){
					$user_full_name = explode(' ',$full_name);
					$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
					
					if(!empty($user_full_name)){
						unset($user_full_name[0]);
					}
					$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
				}
				
				$data['Buyer_first_name'] = $first_name;
				$data['Buyer_last_name'] = $last_name;
				/** end code for first name and last name **/
				
				
				
				$data['Email'] = $formData['email'];
				
				$data['Phone'] = isset($formData['phone']) ? $formData['phone'] : 'N/A';
				
				$data['Program_interest'] = isset($formData['program']) ? $formData['program'] : '';
				
				$data['Source'] = 'website';

			
				
				//$data_string = json_encode($data);
				
				//$data_string = urldecode(http_build_query($data));
				
				$ch = curl_init($ms_url);                                                                     
				curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");                                                                     
				curl_setopt($ch, CURLOPT_POSTFIELDS, $data);                                                                  
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      
				curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);                                                                      
				curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);                                                                      
				
				curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-type: multipart/form-data"));				
				                                                                                                                     
				$result = curl_exec($ch);
				$err = curl_error($ch);

				curl_close($ch);
				//echo '<pre>'; print_r($result); die;


				}
			}


}


public function isUniqueSpecialOffer(){
		
		$multiConfig = $this->query_model->getByTable('tblconfigcalendar');
		
		$result = ($multiConfig[13]->field_value == 1) ? 1 : 0;
		
		return $result;
	}
	
public function getDojocartThankyouUrl($slug = ''){
	$dojocart_slug = $this->query_model->getbySpecific('tblmeta', 'id', 49);
	$dojocart_slug = $dojocart_slug[0];
	$dojocart_thankyou_url = $dojocart_slug->slug.'/thank-you/'.$slug;
	return $dojocart_thankyou_url; 
}


public function getThankyouPageData($thankyouMessage){
	$data = array();
	
		if(!empty($thankyouMessage)){
			
			$data['thankyou_message'] = '';
			if(isset($thankyouMessage['thankyou_page_id'])){
				$this->db->where('status',1);
				$thankyouPageDetail = $this->query_model->getbySpecific('tbl_form_thankyou_pages', 'id', $thankyouMessage['thankyou_page_id']);
				
				if(!empty($thankyouPageDetail)){
					
					$data['thankyou_message'] = $thankyouPageDetail[0]->description;
					
					
				}
			}
			
			
			$data['postData'] = $thankyouMessage['postData'];
			$data['twilioApi'] = $this->query_model->getTwilioApiType();
			
			$data['contact_slug'] = $this->query_model->getbySpecific('tblmeta', 'id', 21);
			$data['contact_slug'] = $data['contact_slug'][0];
		
			$data['site_settings'] = $this->query_model->getbyTable("tblsite");
			
			$multiSchool = $this->query_model->getbyTable("tblconfigcalendar");
			$data['multiSchool'] = isset($multiSchool[11]) ? $multiSchool[11]->field_value : 0;
		
		
			$this->db->where("published", 1);
			if($data['multiSchool'] == 1){
				$this->db->where("main_location", 0);
			}
			$this->db->where("location_type", 'regular_link');
			$this->db->order_by("pos","asc");
			$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
			
			
			
			$data['form_allLocations'] = $this->query_model->getFormAllLocations();
			
			$data['mainLocation'] = $this->query_model->getMainLocation("tblcontact");
			
			$data['multiLocation'] = $this->query_model->getbyTable("tblconfigcalendar");
		
		}
		
		$this->session->unset_userdata('thankyouMessage');		
			return $data;
}
	
	
public function getProgramThankyouUrl($postData){
		$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
		$program_slug = $program_slug[0];
		
		if(isset($postData['page_url']) && !empty($postData['page_url'])){
		    
		    $postData['page_url'] = $this->query_model->reconstruct_url($postData['page_url']);
		    
			$pageUrl = explode('/',$postData['page_url']);
			
			if($_SERVER['SERVER_NAME'] == "localhost"){
				$is_program_cat_page = (count($pageUrl) == 4 && $pageUrl[2] == $program_slug->slug) ? 1 : 0;
			}else{
				$is_program_cat_page = (count($pageUrl) == 3 && $pageUrl[1] == $program_slug->slug) ? 1 : 0;
			}
		}
		
		if($is_program_cat_page == 1){
			if(isset($postData['program_cat_id']) && !empty($postData['program_cat_id'])){
				$programCatDetailSlug = $this->query_model->getBySpecific('tblcategory','cat_id',$postData['program_cat_id']);
				$program_cat_slug = !empty($programCatDetailSlug) ? $programCatDetailSlug[0]->cat_slug : '';
			
				$program_thankyou_url = $program_slug->slug.'/'.$program_cat_slug.'/thank-you';
			
			}
		}else{
			if(isset($postData['program_id']) && !empty($postData['program_id'])){
				$this->db->select('program_slug');
				$programDetailSlug = $this->query_model->getBySpecific('tblprogram','id',$postData['program_id']);
				$program_detail_slug = !empty($programDetailSlug) ? $programDetailSlug[0]->program_slug : '';
				
				$programCatDetailSlug = $this->query_model->getBySpecific('tblcategory','cat_id',$postData['program_cat_id']);
				$program_cat_slug = !empty($programCatDetailSlug) ? $programCatDetailSlug[0]->cat_slug : '';
				
				$program_thankyou_url = $program_slug->slug.'/'.$program_cat_slug.'/'.$program_detail_slug.'/thank-you';
			}
		}
		
		
		return $program_thankyou_url;
}


public function getTrialOfferThankyouUrl($postData){
	$trial_offer_thankyou_url = '';
	if(isset($_POST['trial_id']) && isset($_POST['trial_offer_cat_id'])){
		$start_trial_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$start_trial_slug = $start_trial_slug[0];
		
		$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
		
		$trial_category = $this->query_model->getBySpecific("$tbl_onlinespecial_categories",'id',$_POST['trial_offer_cat_id']);
		
		/*if($trial_offer->trial == 1){
		$payment = $this->query_model->getByTable('tbl_payments');
		if(!empty($payment)){*/
			
		//echo '<pre>trial_category'; print_R($trial_category); die;
		if(!empty($trial_category)){
			
			$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
			$trial_record = $this->query_model->getbySpecific("$tblspecialoffer",'id',$_POST['trial_id']);
			
			$trial_type = "Free";
			if(!empty($trial_record)){
				if($trial_record[0]->trial == 1){
					$payment = $this->query_model->getByTable('tbl_payments');
					if(!empty($payment)){
						if($payment[0]->authorize_net_payment == 1 || $payment[0]->braintree_payment == 1 || $payment[0]->stripe_payment == 1 || $payment[0]->stripe_ideal_payment == 1 || $payment[0]->paypal_payment == 1 || $payment[0]->gocardless_payment == 1){
							
							$trial_type = "Paid";
						}
					}
			
				}
			}
			$trial_offer_thankyou_url = $start_trial_slug->slug.'/'.$trial_category[0]->slug.'/'.$trial_type.'-'.$_POST['trial_id'].'/thank-you';
			
		}
		
	}
	
	return $trial_offer_thankyou_url;
}


public function getTrialUpsellThankyouUrl($postData){
	//echo '<pre>postData'; print_R($postData); die;
	
	$upsell_thankyou_url = '';
	
	$start_trial_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
	$start_trial_slug = $start_trial_slug[0];
	
	if(isset($_POST['trial_id']) && !empty($_POST['trial_id'])){
		$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
		$trial_record = $this->query_model->getbySpecific("$tblspecialoffer",'id',$_POST['trial_id']);
		
		if(!empty($trial_record)){
			
			
			$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
			
			$trial_category = $this->query_model->getBySpecific("$tbl_onlinespecial_categories",'id',$trial_record[0]->cat_id);
			
			if(!empty($trial_category)){
				$upsell_thankyou_url = $start_trial_slug->slug.'/'.$trial_category[0]->slug.'/'.'Trial-'.$_POST['trial_id'].'/Upsell/thank-you';
			}
			//echo '<pre>trial_category'; print_r($upsell_thankyou_url); die;
		}
	}
	
	return $upsell_thankyou_url;
	
}


public function getDojocartItemSaleTax($dojocartDetail, $item_sales_tax, $item_price){
	$saleTaxArr = array();
	$saleTaxArr['result'] = 0;
	$saleTaxArr['sale_tax'] = '';
	if(!empty($dojocartDetail) && !empty($item_sales_tax)){
		if($dojocartDetail[0]->multi_item_sales_taxable == 1){
			$saleTaxArr['result'] = 2;
			$saleTaxArr['sale_tax'] = $item_sales_tax;
			$saleTaxArr['sale_tax_amount'] = $this->query_model->get_dojocart_sale_tax_amount($item_price, $item_sales_tax);
			$saleTaxArr['amount_with_tax'] = $this->query_model->get_percent($item_price, $item_sales_tax);
		}elseif($dojocartDetail[0]->sales_taxable == 1){
			$saleTaxArr['result'] = 1;
			$saleTaxArr['sale_tax'] = $dojocartDetail[0]->sales_tax_main;
		}
	}
	
	return $saleTaxArr;
}



public function get_dojocart_sale_tax_amount( $price, $sales_tax){
	$sale_tax = ($price*$sales_tax)/100;
	$sale_tax = $sale_tax;
	return $sale_tax; 

}


public function save_dojocart_order_items($dojocartItem = null,$order_id=0,$product_id=0){
	// kz multi_item
		$dojocartItemsText = '';
		if(isset($dojocartItem) && !empty($dojocartItem)){
			foreach($dojocartItem as $item_id => $dojocart_item){
				
				if(!empty($dojocart_item)){
					foreach($dojocart_item as $contact_number => $item){
						
						$insertItemArr = array();
						$insertItemArr['order_id'] = $order_id;
						$insertItemArr['dojocart_id'] = $product_id;
						$insertItemArr['item_id'] = $item_id;
						
						$insertItemArr['first_name'] = isset($item['first_name'])? trim($item['first_name']) : '';
						$insertItemArr['last_name'] = isset($item['last_name'])? trim($item['last_name']) : '';
						$contact_name = $insertItemArr['first_name'].' '.$insertItemArr['last_name'];
						$insertItemArr['contact_name'] = trim($contact_name);
						
						$insertItemArr['item_title'] = isset($item['item_title'])? $item['item_title'] : '';
						$insertItemArr['qty'] = isset($item['qty'])? $item['qty'] : 0;
						
						$insertItemArr['sale_tax_amount'] = isset($item['sale_tax_amount'])? $item['sale_tax_amount'] : 0;
						$insertItemArr['amount'] = isset($item['amount'])? $item['amount'] : 0;
						$insertItemArr['total_amount'] = isset($item['total_amount'])? $item['total_amount'] : 0;
						$insertItemArr['created_at'] = date('Y-m-d H:i:s');
						
						$this->query_model->insertData('tbl_dojocart_order_items', $insertItemArr);
					}	
				}
			}
		}
	
	
}


public function getLocationIdsByProgramId($program_id){
	$form_allLocations = array();
	if(!empty($program_id)){
		
		$this->db->select(array('show_location_type','locations'));
		$programDetail = $this->query_model->getBySpecific('tblprogram','id',$program_id);
		
		if(!empty($programDetail)){
			if($programDetail[0]->show_location_type == "show_all"){
				if($this->query_model->checkMultiSchoolIsOn() == 1){
					$this->db->where("turn_on_nested_location", 0);  //not nested child locations
				}
				$this->db->where("location_type !=", 'coming_soon_location');
				//$this->db->where("main_location", 0);
				$this->db->where("published", 1);
				$this->db->order_by("state","asc");
				$this->db->select(array('id','name','slug'));
				$form_allLocations = $this->query_model->getbyTable("tblcontact");
				
			}elseif($programDetail[0]->show_location_type == "select_location"){
				$selectedLocationsArr = !empty($programDetail[0]->locations) ? unserialize($programDetail[0]->locations) : array();
				
				if(!empty($selectedLocationsArr)){
					$selectedLocations  =array();
					$finalLocations  = array();
					foreach($selectedLocationsArr as $selectedLoc){
						
						if($this->query_model->checkMultiSchoolIsOn() == 1){
							$this->db->where("turn_on_nested_location", 0);  //not nested child locations
						}
						$this->db->where("published", 1);
						$this->db->where("id", $selectedLoc);
						$this->db->select(array('id','name','slug'));
						$locationResult = $this->query_model->getbyTable("tblcontact");
						if(!empty($locationResult )){
							foreach($locationResult as $locationRes){
								
								$selectedLocations[$locationRes->id] = $locationRes;
							}
						}
					}
					$form_allLocations = $selectedLocations;
				}
				
			}
		}
	}
	return $form_allLocations;
}


public function getProgramIdsByLocationId($location_id){
	$form_programs = array();
	$form_programs_list = array();
	if(!empty($location_id)){
		
		$this->db->select(array('id','program','show_location_type','locations','ages'));
		$programs = $this->query_model->getBySpecific('tblprogram','published',1);
		
		if(!empty($programs)){
			foreach($programs as $program){
				if($program->show_location_type == "show_all"){
					$form_programs[$program->id]['id'] = $program->id;
					//$form_programs[$program->id]['program'] = $program->program;
					$form_programs[$program->id]['program'] =  $this->custom_functions_model->get_program_age($program->id);
					$form_programs[$program->id]['ages'] = $program->ages;
				}elseif($program->show_location_type == "select_location"){
					
					$selectedLocationsArr = !empty($program->locations) ? unserialize($program->locations) : array();
					
					if(!empty($selectedLocationsArr)){
						if(in_array($location_id,$selectedLocationsArr)){
							$form_programs[$program->id]['id'] = $program->id;
							//$form_programs[$program->id]['program'] = $program->program;
							$form_programs[$program->id]['program'] =  $this->custom_functions_model->get_program_age($program->id);
							$form_programs[$program->id]['ages'] = $program->ages;
						}
					}
					
				}
			}
		}
	}
	
	$form_programs_list = $form_programs;
	
	$this->db->select('program_show_order_type');
	$site_setting = $this->query_model->getBySpecific('tblsite','id',1);
	if(!empty($form_programs) && isset($site_setting[0]->program_show_order_type) && !empty($site_setting[0]->program_show_order_type)){
		if($site_setting[0]->program_show_order_type == "show_alphabetically"){
			$form_programs_list = array();
			foreach($form_programs as $form_program){
				$form_programs_list[trim($form_program['program'])] = $form_program;
			}
			
			ksort($form_programs_list);
		}elseif($site_setting[0]->program_show_order_type == "show_by_age"){
			
			$form_programs_list = $this->arrangeProgramsSortByAges($form_programs, 'array');
		}
	}
	
	
	$program_result = array();
	if(!empty($form_programs_list)){
		foreach($form_programs_list as $key => $form_program_data){
			$program_result[] = $form_program_data;
		}
	}
	return $program_result;
}




	
public function saveWebLeadsOnMAT($data){

		$result = 0;
		// set form all values in a format way
		$formData = $this->setFormDataValueInFormat($data);
		
		$mat_result = $this->query_model->getbyTable("tbl_mat_api");
		
		
		if(!empty($mat_result)){

			if($mat_result[0]->type == 1 ){
				
				
				$matDetail = $mat_result[0];
				
				$program_id =  (isset($formData['program_id']) && !empty($formData['program_id'])) ? $formData['program_id'] : '';
				
				$mat_category_id = (isset($matDetail->default_cat_id) && !empty(isset($matDetail->default_cat_id))) ? $matDetail->default_cat_id : 0;
				
				if(!empty($program_id)){
					
					$this->db->select(array('id','program','category'));
					$program_detail = $this->query_model->getBySpecific('tblprogram','id',$program_id);
					
					if(!empty($program_detail)){
						
						$selected_cats = (isset($matDetail->map_categories) && !empty($matDetail->map_categories)) ? unserialize($matDetail->map_categories) : '';
						
						$mat_category_id = (isset($selected_cats[$program_detail[0]->id]['mat_cat_id']) && !empty($selected_cats[$program_detail[0]->id]['mat_cat_id'])) ? $selected_cats[$program_detail[0]->id]['mat_cat_id'] : $mat_category_id;
						
					}
				}
				
				$first_name = (isset($formData['name']) && !empty($formData['name'])) ? urlencode($formData['name']) : '';
				$last_name = (isset($formData['last_name']) && !empty($formData['last_name'])) ? urlencode($formData['last_name']) : '';
				$email = (isset($formData['email']) && !empty($formData['email'])) ? $formData['email'] : '';
				$phone = (isset($formData['phone']) && !empty($formData['phone'])) ? str_replace(' ','',$formData['phone']) : '';
				
				$ms_url = base_url().'site/save_mat_api_lead_data/?mat_category_id='.$mat_category_id.'&first_name='.$first_name.'&last_name='.$last_name.'&email='.$email.'&phone='.$phone;
				
				
				$request = curl_init($ms_url); // initiate curl object
				curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
				curl_setopt($request, CURLOPT_RETURNTRANSFER, 0); // Returns response data instead of TRUE(1)
				
				curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
				curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
				curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

				$response = (string)curl_exec($request); // execute curl post and store results in $response
				$error_msg = curl_error($request);
				curl_close($request); // close curl object
				
				$result = 1;
				
				/*echo '<pre>error_msg'; print_r($error_msg);
				echo '<pre>response'; print_r($response); die;*/
				
				}
			}
		//return $result;

}




public function getContactLeadEmailInfo($email, $name,$school = null,$contact_lead_id){
		$currentDate = date("Y-m-d h:i:s");
		$lastDate = date("Y-m-d h:i:s", strtotime("-5 minutes", strtotime($currentDate)));
		
		if(!empty($school)){
			$this->db->where( array( 'email'=> $email, 'name'=> $name,  'school'=> $school, 'is_delete' => 0,'date_added >=' => $lastDate) );
		}else{
			$this->db->where( array( 'email'=> $email, 'name'=> $name, 'is_delete' => 0,'date_added >=' => $lastDate) );
		}
		
		$result = $this->db->get('tblcontactusleads')->result();
		
		if(!empty($result)){
			foreach($result as $res){
				if($contact_lead_id != $res->id){
					$data = array('is_delete' => 1);
					$this->db->where('id',$res->id);
					$this->db->update('tblcontactusleads', $data);
				}
			
			}
		}
	}
	


	
public function saveFormDataOnMATApi($data){
	
	$is_mat_api_apply = $this->session->userdata('is_mat_api_apply');
	
	if(!empty($data) && $is_mat_api_apply == 1){
			// set form all values in a format way
			
		$data = isset($data['postData']) ? $data['postData'] : $data;
		$formData = $this->setFormDataValueInFormat($data);
		
		
		$mat_result = $this->query_model->getbyTable("tbl_mat_api");
		
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		$multiLocation = $multiLocation[0];
		
		if(!empty($mat_result)){

			if($mat_result[0]->type == 1 ){
				
				$matDetail = array();
				if($mat_result[0]->multi_mat_check == 1 && $multiLocation->field_value == 1){
					
					if(isset($formData['selected_location_id']) && !empty($formData['selected_location_id'])){
						
						$this->db->select(array('id','name','default_cat_id','map_categories'));
						$locationDetail = $this->query_model->getBySpecific('tblcontact','id',$formData['selected_location_id']);
						
						if(!empty($locationDetail)){
							$matDetail['default_cat_id'] = $locationDetail[0]->default_cat_id;
							$matDetail['map_categories'] = $locationDetail[0]->map_categories;
							$selectedClubIds = !empty($mat_result[0]->location_club_id) ? unserialize($mat_result[0]->location_club_id) : '';
							$matDetail['club_id'] = isset($selectedClubIds[$locationDetail[0]->id]) ? $selectedClubIds[$locationDetail[0]->id] : '';
							
						}
						
					}
					
				}else{
					$matDetail['default_cat_id'] = $mat_result[0]->default_cat_id;
					$matDetail['map_categories'] = $mat_result[0]->map_categories;
					$matDetail['club_id'] = $mat_result[0]->club_id;
				}
				
			
			if(!empty($matDetail)){
				//$matDetail = $mat_result[0];
				
				$program_id =  (isset($formData['program_id']) && !empty($formData['program_id'])) ? $formData['program_id'] : '';
				
				$mat_category_id = (isset($matDetail['default_cat_id']) && !empty($matDetail['default_cat_id'])) ? $matDetail['default_cat_id'] : 0;
				
				if(!empty($program_id)){
					
					$this->db->select(array('id','program','category'));
					$program_detail = $this->query_model->getBySpecific('tblprogram','id',$program_id);
					
					if(!empty($program_detail)){
						
						$selected_cats = (isset($matDetail['map_categories']) && !empty($matDetail['map_categories'])) ? unserialize($matDetail['map_categories']) : '';
						//$mat_category_id = (isset($selected_cats[$program_detail[0]->category]) && !empty($selected_cats[$program_detail[0]->category])) ? $selected_cats[$program_detail[0]->category]['mat_cat_id'] : $mat_category_id;
						$mat_category_id = (isset($selected_cats[$program_detail[0]->id]['mat_cat_id']) && !empty($selected_cats[$program_detail[0]->id]['mat_cat_id'])) ? $selected_cats[$program_detail[0]->id]['mat_cat_id'] : $mat_category_id;
						
					}
				}
				
				$first_name = (isset($formData['name']) && !empty($formData['name'])) ? urlencode($formData['name']) : '';
				$last_name = (isset($formData['last_name']) && !empty($formData['last_name'])) ? urlencode($formData['last_name']) : '';
				$email = (isset($formData['email']) && !empty($formData['email'])) ? $formData['email'] : '';
				$phone = (isset($formData['phone']) && !empty($formData['phone'])) ? str_replace(' ','',$formData['phone']) : '';
				$club_id = isset($matDetail['club_id']) ? $matDetail['club_id'] : 0;
				
				$ms_url = base_url().'site/save_mat_api_lead_data/?mat_category_id='.$mat_category_id.'&club_id='.$club_id.'&first_name='.$first_name.'&last_name='.$last_name.'&email='.$email.'&phone='.$phone;
				
				
				$request = curl_init($ms_url); // initiate curl object
				curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
				curl_setopt($request, CURLOPT_RETURNTRANSFER, 0); // Returns response data instead of TRUE(1)
				
				curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
				curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
				curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

				$response = (string)curl_exec($request); // execute curl post and store results in $response
				$error_msg = curl_error($request);
				curl_close($request); // close curl object
				
				/*echo '<pre>error_msg'; print_r($error_msg);
				echo '<pre>response'; print_r($response); die;*/
				
					}
				}
			}
			
			$this->session->set_userdata('is_mat_api_apply',0);
		}
		


}



	public function matApiCheckFormModuleApplyAPI($postData){
			
			$page_url = isset($postData['page_url']) ? $postData['page_url'] : '';
			
			$page_url = $this->query_model->reconstruct_url($page_url);
			
			$page_url = $this->query_model->getFormPageUrl($page_url,$postData);
			
			//echo '<pre>page_url'; print_R($postData); die;
			// getting form instance by page url 
			if(isset($postData['trial_offer_cat_id']) && !empty($postData['trial_offer_cat_id'])){
				$this->db->where("action_id",$postData['trial_offer_cat_id']);
			}
			$formInstance = $this->query_model->getbySpecific('tbl_form_instances', 'page_url', $page_url);
			
			//echo '<pre>formInstance'; print_r($formInstance); die;
			
			$is_mat_api_apply = 0;
			
			if(!empty($formInstance)){
				
				
				// geeting form model id if not empty form instance
				$form_model_id = isset($formInstance[0]) ? $formInstance[0]->form_module_id : '';
				
				// getting form model detail by form model id
				$formModelDetail = $this->query_model->getbySpecific('tbl_form_modules', 'id', $form_model_id);
				
				
				if(!empty($formModelDetail)){
					
					$connectedTypesArr = !empty($formModelDetail[0]->connected_type) ? explode(', ',$formModelDetail[0]->connected_type) : '';
					
				  if(!empty($connectedTypesArr)){
					  
				   foreach($connectedTypesArr as $connectedType){
					
						if($connectedType == 'MAT'){
							
							$is_mat_api_apply = 1;
							
						}
					
					
					 }
					}
				}
			}
		return $is_mat_api_apply;
	}
	
	
	
	public function getAndUpdateMatApiIsAppiled($data){
		
		if(!empty($data)){
			$is_mat_api_apply = $this->query_model->matApiCheckFormModuleApplyAPI($data);
			
			if($is_mat_api_apply == 1){
				$this->session->set_userdata('is_mat_api_apply',1);
				$this->query_model->getThankYouPageMessage($data);
			}
		}
		
	}
	
	
	
	public function getAuthorizedPaymentCardError($error_msg = null){
		
		if(!empty($error_msg)){
			if (strpos($error_msg, 'AnetApiSchema.xsd:cardCode') !== false) {
				$error_msg = "The card verification value (cvv) is invalid";
			}elseif (strpos($error_msg, 'AnetApiSchema.xsd:cardNumber') !== false) {
				$error_msg = "The card number is invalid.";
			}
		}
		return $error_msg;
	}


	public function getAllNestedParentLocations($current_id = null){
		
		if(!empty($current_id)){
			$this->db->where("id !=", $current_id);
		}
		
		$this->db->where("location_type !=", 'coming_soon_location');
		$this->db->where("turn_on_nested_location", 1);
		$this->db->where("school_location_type", 'default');
		$this->db->order_by("state","asc");
		$this->db->select(array('id','name','parent_id','location_type'));
		$allLocations = $this->query_model->getbyTable("tblcontact");
		
		return $allLocations;
		
	}
	
	
	public function checkMultiSchoolIsOn(){
		$result = 0;
		$configCalendar = $this->query_model->getbyTable("tblconfigcalendar");
		if($configCalendar[11]->field_value == 1){
			$result = 1;
		}
		
		return $result;
	}
	
	
	public function getFormAllLocations($with_main_location = null){
		
		if($this->query_model->checkMultiSchoolIsOn() == 1){
			$this->db->where("turn_on_nested_location", 0);  //not nested child locations
			if(empty($with_main_location)){
				$this->db->where("main_location", 0);
			}
			
		}
		$this->db->where("published", 1);
		$this->db->order_by("pos","asc");
		$result = $this->query_model->getbyTable("tblcontact");
		
		return $result;
	}

	public function fullNameInputMaxLength(){
		return 50;
	}
	
	
	
	public function getNestedLocationsArr(){
		$nestedLocationsArr = array();
		$nestedLocationIds = array();
		
		$this->db->where("published", 1);
		$this->db->where("school_location_type", 'default');
		$this->db->where("turn_on_nested_location", 1);
		$this->db->order_by("pos","asc");
		$this->db->group_by('state');
		$this->db->select(array('id','name','slug','city','state'));
		$nested_results = $this->query_model->getbyTable("tblcontact");
		
		
		if(!empty($nested_results)){
			$i = 0;
			foreach($nested_results as $nested_result){
				
				$childNestedArr = array();
				
				$nestedLocationsArr['menu'][$i]['id'] = $nested_result->id;
				$nestedLocationsArr['menu'][$i]['name'] = $nested_result->name;
				$nestedLocationsArr['menu'][$i]['slug'] = $nested_result->slug;
				$nestedLocationsArr['menu'][$i]['city'] = $nested_result->city;
				$nestedLocationsArr['menu'][$i]['state'] = $nested_result->name;
				$nestedLocationsArr['menu'][$i]['parent'] = 'Column 1';
				$nestedLocationsArr['menu'][$i]['value'] = $nested_result->name;
				
				$nestedLocationIds[$nested_result->id] = $nested_result->id;
				
					
					$this->db->where("published", 1);
					$this->db->where("school_location_type", 'nested');
					$this->db->where("turn_on_nested_location", 0);
					$this->db->where("parent_id", $nested_result->id);
					$this->db->order_by("pos","asc");
					//$this->db->group_by('state');
					$this->db->select(array('id','name','slug','city','state'));
					$nested_child_results = $this->query_model->getbyTable("tblcontact");
					
					foreach($nested_child_results as $nested_child){
						$childNestedArr[$nested_child->id]['id'] = $nested_child->id;
						$childNestedArr[$nested_child->id]['name'] = $nested_child->name;
						$childNestedArr[$nested_child->id]['slug'] = $nested_child->slug;
						$childNestedArr[$nested_child->id]['city'] = $nested_child->city;
						$childNestedArr[$nested_child->id]['state'] = $nested_child->state;
						
						$childNestedArr[$nested_child->id]['parent'] = $nested_result->name;
						$childNestedArr[$nested_child->id]['value'] = $nested_child->name;
						
						$nestedLocationIds[$nested_child->id] = $nested_child->id;
					}
					
					
					$this->db->where("published", 1);
					$this->db->where("school_location_type", 'default');
					$this->db->where("turn_on_nested_location", 0);
					$this->db->where("state", $nested_result->state);
					$this->db->order_by("pos","asc");
					//$this->db->group_by('state');
					$this->db->select(array('id','name','slug','city','state'));
					$default_locations = $this->query_model->getbyTable("tblcontact");
					foreach($default_locations as $default_location){
						//$childNestedArr[$default_location->id] = $default_location;
						$childNestedArr[$default_location->id]['id'] = $default_location->id;
						$childNestedArr[$default_location->id]['name'] = $default_location->name;
						$childNestedArr[$default_location->id]['slug'] = $default_location->slug;
						$childNestedArr[$default_location->id]['city'] = $default_location->city;
						$childNestedArr[$default_location->id]['state'] = $default_location->state;
						
						$childNestedArr[$default_location->id]['parent'] = $nested_result->name;
						$childNestedArr[$default_location->id]['value'] = $default_location->name;
						
						$nestedLocationIds[$default_location->id] = $default_location->id;
					}
					
					$nestedLocationsArr['menu'][$i]['children'] = $childNestedArr;
				$i++;
			}
		}
		
		$nestedLocationsArr['location_ids'] = $nestedLocationIds;
		
		return $nestedLocationsArr;
	}
	
	public function getNormalLocationsArr($location_ids = ''){
		
		$normalLocationsArr = array();
		
		if(!empty($location_ids)){
			$this->db->where_not_in('id', $location_ids);
		}
		$this->db->where("school_location_type", "default");
		$this->db->where("turn_on_nested_location", 0);
		$this->db->where("published", 1);
		$this->db->where("main_location", 0);
		$this->db->order_by("pos","asc");
		$this->db->group_by('state');
		$this->db->select(array('id','name','slug','city','state'));
		
		$unique_states = $this->query_model->getbyTable("tblcontact");
		
		if(!empty($unique_states)){
			$i = 0;
			foreach($unique_states as $nested_result){
				
				$childNestedArr = array();
				
				$normalLocationsArr[$i]['id'] = $nested_result->id;
				$normalLocationsArr[$i]['name'] = $nested_result->name;
				$normalLocationsArr[$i]['slug'] = $nested_result->slug;
				$normalLocationsArr[$i]['city'] = $nested_result->city;
				$normalLocationsArr[$i]['state'] = $nested_result->state;
				
				$normalLocationsArr[$i]['parent'] = 'Column 1';
				$normalLocationsArr[$i]['value'] = $nested_result->state;
				
				
				if(!empty($location_ids)){
					$this->db->where_not_in('id', $location_ids);
				}
				$this->db->where("published", 1);
				$this->db->where("school_location_type", 'default');
				$this->db->where("turn_on_nested_location", 0);
				$this->db->where("state", $nested_result->state);
				$this->db->order_by("pos","asc");
				$this->db->select(array('id','name','slug','city','state'));
				$default_locations = $this->query_model->getbyTable("tblcontact");
				foreach($default_locations as $default_location){
					$childNestedArr[$default_location->id]['id'] = $default_location->id;
					$childNestedArr[$default_location->id]['name'] = $default_location->name;
					$childNestedArr[$default_location->id]['slug'] = $default_location->slug;
					$childNestedArr[$default_location->id]['city'] = $default_location->city;
					$childNestedArr[$default_location->id]['state'] = $default_location->state;
					
					$childNestedArr[$default_location->id]['parent'] = $nested_result->state;
					$childNestedArr[$default_location->id]['value'] = $default_location->name;
					
					
					
				}
				
				$normalLocationsArr[$i]['children'] = $childNestedArr;
				
			$i++;	
			}
		}
		
		return $normalLocationsArr;
	}
	
	
	public function getNestedSchoolMenu(){
		$locations = array();
		
		$nestedLocations = $this->query_model->getNestedLocationsArr();
		
		$normalLocations = $this->query_model->getNormalLocationsArr($nestedLocations['location_ids']);
		$nestedLocationList = (isset($nestedLocations['menu']) && !empty($nestedLocations['menu'])) ? $nestedLocations['menu'] : '';
		if(!empty($normalLocations) && !empty($nestedLocationList)){
			$locations = array_merge($nestedLocationList,$normalLocations);
		}else{
			if(!empty($nestedLocationList)){
				$locations = $nestedLocationList;
			}elseif(!empty($normalLocations)){
				$locations = $normalLocations;
			}
		}
		
		return $locations;
	}
	public function setNestedSchoolMenu(){
		$schoolMenuArr = array();
		$schoolMenu = $this->query_model->getNestedSchoolMenu();
		
		$boxes = array('Column 1','Column 2','Column 3','Column 4');
		
		foreach($boxes as $key=> $box){
			$schoolMenuArr[$key]['name'] = $box;
			$schoolMenuArr[$key]['value'] = $box;
			$schoolMenuArr[$key]['parent'] = 0;
				
			if($key == 0){
				$schoolMenuArr[$key]['children'] = $schoolMenu;
			}
		}
		
		return $schoolMenuArr;
	}
	
	
	public function getStripePaymentKeys($postData = null){
		
		$stripePayment = array();
		$this->db->select(array('stripe_payment','multi_stripe_check','stripe_sca_payment','stripe_secret_key','stripe_publishable_key'));
		$stripePaymentDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
		
		$stripe_payment = $stripePaymentDetail[0]->stripe_payment;
		$multi_stripe_check = $stripePaymentDetail[0]->multi_stripe_check;
		
		
		$multiLocationData = $this->query_model->getbySpecific("tblconfigcalendar",'id',1);
		$stripePayment['stripe_sca_payment'] = $stripePaymentDetail[0]->stripe_sca_payment;
		$stripePayment['stripe_payment'] = $stripe_payment;
		$stripePayment['multi_location'] = $multiLocationData[0]->field_value;
		$stripePayment['multi_stripe_check'] = $multi_stripe_check;
		
		if($multiLocationData[0]->field_value == 1 && $multi_stripe_check == 1){
			$location_id = (isset($postData['location_id']) && !empty($postData['location_id'])) ? $postData['location_id'] : 0;
			
			if(!empty($location_id) && $location_id > 0){
				$contact_detail = $this->query_model->getbySpecific('tblcontact','id',$location_id);
				if(!empty($contact_detail)){
					$stripePayment['stripe_secret_key'] = $contact_detail[0]->stripe_secret_key;
					$stripePayment['stripe_publishable_key'] = $contact_detail[0]->stripe_publishable_key;
				}
			}
		}else{
			$stripePayment['stripe_secret_key'] = $stripePaymentDetail[0]->stripe_secret_key;
			$stripePayment['stripe_publishable_key'] = $stripePaymentDetail[0]->stripe_publishable_key;
		}
		
		return $stripePayment;
	}
	
	
	public function retrive_payment_intent($postData, $stripe_secret_key, $description=''){
				
				$result = array();
				$result['status'] = '';
				
				$payment_intent_id = (isset($postData['payment_intent_id']) && !empty($postData['payment_intent_id'])) ? $postData['payment_intent_id'] : '';
				$name = (isset($postData['name']) && !empty($postData['name'])) ? $postData['name'] : '';
				$email = (isset($postData['form_email_2']) && !empty($postData['form_email_2'])) ? $postData['form_email_2'] : $postData['email'];
				$phone = (isset($postData['phone']) && !empty($postData['phone'])) ? $postData['phone'] : '';
				$stripeToken = (isset($postData['stripeToken']) && !empty($postData['stripeToken'])) ? $postData['stripeToken'] : '';
				
				
				$data  =array('stripe_action'=>'RetrivePaymentIntent','payment_intent_id'=>$payment_intent_id,'name'=>$name,'email'=>$email,'phone'=>$phone,'description'=>$description,'stripeToken'=>$stripeToken);
				
				
				$url = base_url().'vendor/stripe-latest/custom_stripe.php?stripe_secret_key='.$stripe_secret_key;
				
				$request = curl_init($url); // initiate curl object
				curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
				curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
				curl_setopt($request, CURLOPT_POSTFIELDS, $data); // use HTTP POST to send form data
				curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
				curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

				$response = (string)curl_exec($request); // execute curl post and store results in $response

				// additional options may be required depending upon your server configuration
				// you can find documentation on curl options at http://www.php.net/curl_setopt
				curl_close($request); // close curl object
				
				$response = json_decode($response);
				
				if(!empty($response) && isset($response->status) && $response->status == 1){
					if(isset($response->result->status) && !empty($response->result->status)){
						$result['status'] = $response->result->status;
						$result['balance_transaction'] = isset($response->result->charges->data[0]->balance_transaction) ? $response->result->charges->data[0]->balance_transaction : '';
						$result['response'] = $response;
					}
				}
				return $result;
	}
	
	
	
	
	
public function save_dojocart_order_upsells($dojocartUpsells = null,$order_id=0,$product_id=0){
	// kz multi_item
		$dojocartItemsText = '';
		if(isset($dojocartUpsells) && !empty($dojocartUpsells)){
			foreach($dojocartUpsells as $item_id => $dojocart_upsell){
					
						
						$insertItemArr = array();
						$insertItemArr['order_id'] = $order_id;
						$insertItemArr['dojocart_id'] = $product_id;
						$insertItemArr['upsell_id'] = (isset($dojocart_upsell['id']) && !empty($dojocart_upsell['id'])) ? $dojocart_upsell['id'] : 0;
						
						$insertItemArr['upsell_title'] = isset($dojocart_upsell['title'])? $dojocart_upsell['title'] : '';
						$insertItemArr['qty'] = isset($dojocart_upsell['qty'])? $dojocart_upsell['qty'] : 0;
						$beforetax_amount = isset($dojocart_upsell['beforetax_amount'])? $dojocart_upsell['beforetax_amount'] : 0;
						$insertItemArr['amount'] = isset($dojocart_upsell['amount'])? $dojocart_upsell['amount'] : 0;
						$insertItemArr['sale_tax_amount'] = $insertItemArr['amount'] - $beforetax_amount;
						
						$insertItemArr['total_amount'] = $insertItemArr['qty'] * $insertItemArr['amount'];
						$insertItemArr['created_at'] = date('Y-m-d H:i:s');
						
						$this->query_model->insertData('dojocart_order_upsells', $insertItemArr);
			}
		}
	
	
}


public function setUniqueNumberForForms(){
	$uniqueid = '';
	
	//$this->db->order_by('rand()');
	$this->db->limit(1);
	$record = $this->query_model->getByTable('tbl_form_unique_ids');
	
	if(!empty($record)){
		if(!empty($record[0]->unique_id)){
			$uniqueid = $record[0]->unique_id;
			
			$website_unique_id = array('website_unique_id' => $uniqueid);
			
			$this->session->set_userdata($website_unique_id);
			
		}
		
	}
	
	return $uniqueid;
}





public function setAndGetUniqueNumberForCustomField(){
	$uniqueid = '';
	
	$this->db->order_by('rand()');
	$this->db->limit(1);
	$record = $this->query_model->getByTable('tbl_form_unique_ids');
	//echo '<pre>record'; print_r($record); die;
	if(!empty($record)){
		if(!empty($record[0]->unique_id)){
			$uniqueid = $record[0]->unique_id;
		}
		
	}
	
	return $uniqueid;
}



public function generatingUniqueIds(){
	
	
	$this->db->select('*');
	$this->db->where('flag',0);
	$this->db->from('tbl_form_unique_ids');
	$count_all_results = $this->db->count_all_results();
	
	$total_results = 500;
	$all_records = 10000;
	if($count_all_results <= $total_results){
		
		$this->db->where('flag',1);
		$this->db->delete('tbl_form_unique_ids');
		
		$new_record_counts = $all_records - $count_all_results;
		
		for($i = 1; $i <= $new_record_counts; $i++){
			
			$uniqueId = md5(uniqid(rand(), true)).time().$i;
			
			$insertData = array();
			$insertData['unique_id'] = $uniqueId;
			$insertData['updated_at'] = date('Y-m-d H:i:s');
			$this->query_model->insertData('tbl_form_unique_ids', $insertData);
		}
		
		
	}
	
	$this->db->select('*');
	$usedUniqueIds = $this->query_model->getBySpecific('tbl_form_unique_ids','flag',1);
	if(!empty($usedUniqueIds)){
		foreach($usedUniqueIds as $value){
			//$current_time = date('Y-m-d H:i:s');
			
			$currentDate = date("Y-m-d H:i:s");
			$lastDate = date("Y-m-d H:i:s", strtotime("-10 minutes", strtotime($currentDate)));
			
			$updated_time = $value->updated_at;
			
			if($lastDate >= $updated_time){
				
				$updatedData=array('flag'=>2);
				$this->db->where('id',$value->id);
				$this->db->update('tbl_form_unique_ids',$updatedData);
			}
			
			
		}
	}
	
}

public function getCountryNameToIpAddress(){
	
	$client_ip_address = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
	//$client_ip_address = '107.77.204.113'; //US
	//$client_ip_address = '78.129.156.190'; //fake IP UK country
	
	
	$result['client_ip_address'] = $client_ip_address;
	$result['client_country_name'] = '';
	
	if(!empty($client_ip_address)){
		$this->db->select(array('ip_address','country_name'));
		$ip_address_record = $this->query_model->getBySpecific('tbl_ip_countires','ip_address',$client_ip_address);
		
		if(!empty($ip_address_record)){
			$result['client_country_name'] = $ip_address_record[0]->country_name;
		}
	}
	
	
	/*if(!empty($client_ip_address)){
			
			$url = "http://www.geoplugin.net/json.gp?ip=".$client_ip_address;
				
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
				
				$data = json_decode($response, true);
			
				if(isset($data['geoplugin_countryName']) && !empty($data['geoplugin_countryName'])){
					$result['client_country_name'] = $data['geoplugin_countryName'];
				}
			}
			
		}*/
	return $result;
}


public function adminTextMessageTemplate($data, $form_type, $extraContentArr = null){
		
		$result = array();
		$result['admin_text_message_template'] = '';
		
		$this->db->select('send_admin_text_msg');
		$siteSetting = $this->query_model->getbySpecific('tblsite', 'id', 1);
		
		// set form all values in a format way
		$formData = $this->setFormDataValueInFormat($data);
		//echo "<pre>formData"; print_r($formData); die;
		if(!empty($siteSetting)){
			
			$siteSetting = $siteSetting[0];
				
				$msgTemplate =  $this->query_model->getbySpecific('tbl_text_msgs_templates', 'form_type', $form_type);
				
				
				if(!empty($msgTemplate) && $siteSetting->send_admin_text_msg == 1){
					
					// ADMIN MSG TEMPLATE
					
					$admin_text_message = $this->query_model->replaceAutoResponderVaribles($msgTemplate[0]->admin_msg, $formData, $extraContentArr);
					
					if(isset($admin_text_message) && !empty($admin_text_message)){
						$result['admin_text_message_template'] = $admin_text_message;
					}
					
					
					
				}
			
		}
		return $result;
}

public function hunneyPotOnlinedojoSignup($data){
	
	$error_text = "";
	 $is_error = 0;
	 $is_country_error = 0;
	 $is_spamcheck_error = 0;
	  $error_records = array();
	 $client_ip_address = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
	$client_country_name = '';
	 
	 if(isset($data['form_email_2'])){
			$data['email'] = $data['form_email_2'];
		}else{
			$data['email'] = $data['email'];
		} 
		
		if(isset($data['email']) && (empty($data['email']) || !preg_match("/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/",$data['email']))) { 
			$error_text = $error_text.' 1'; 
			$is_error = 1;
			$error_records[1] = 'email is wrong';
		}
		
		
		/*if(isset($data['firstname']) && !preg_match("/^[a-zA-Z ']+$/",$data['firstname'])) { 
			$is_error = 1;
				$error_text = $error_text.' 2';
				$error_records[2] = 'first name is wrong';
		}
		if (isset($data['firstname']) && (empty($_POST['firstname']) || strpos($data['firstname'], 'www') !== false || strpos($data['firstname'], '.com') !== false)) {
			
			$is_error = 1;
			$error_text = $error_text.' 3';
			$error_records[3] = 'first name is wrong';
			
		} */
		
		if (isset($data['firstname']) && !empty($data['firstname'])) {

				$data['firstname'] = trim($data['firstname']);
				//$firstname = $data['firstname'];

				// 1️⃣ Empty check
				if ($data['firstname'] == '') {
					$is_error = 1;
					$error_text .= ' 2';
					$error_records[2] = 'first name is required';
				}

				// 2️⃣ Block www / .com using strpos (your requirement)
				elseif (
					(isset($data['firstname']) && strpos($data['firstname'], 'www') !== false) ||
					(isset($data['firstname']) && strpos($data['firstname'], '.com') !== false)
				) {
					$is_error = 1;
					$error_text .= ' 3';
					$error_records[3] = 'first name is wrong';
				}

				// 3️⃣ Block URLs, numbers, SQL, spam text (extra safety)
				elseif (preg_match('/(http|https|@|\d|--)/i', $data['firstname'])) {
					$is_error = 1;
					$error_text .= ' 3';
					$error_records[3] = 'first name is wrong';
				}

				// 4️⃣ Allow only letters, space, apostrophe, hyphen
				elseif (!preg_match("/^[a-zA-Z' ]+$/", $data['firstname'])) {
					$is_error = 1;
					$error_text .= ' 3';
					$error_records[3] = 'first name is wrong';
				}

				// 5️⃣ Must be full name (at least 2 words)
				else {
					$name_parts = preg_split('/\s+/', $data['firstname']);

					if (count($name_parts) < 2) {
						$is_error = 1;
						$error_text .= ' 3';
						$error_records[3] = 'first name is wrong';
					}
				}
			}else{
				$is_error = 1;
				$error_text .= ' 2';
				$error_records[2] = 'first name is required';
			}
		
		
		if(isset($data['lastname']) && !preg_match("/^[a-zA-Z ']+$/",$data['lastname'])) { 
			$is_error = 1;
				$error_text = $error_text.' 4';
				$error_records[4] = 'last name is wrong';
		}
		if (isset($data['lastname']) && (empty($data['lastname']) || strpos($data['lastname'], 'www') !== false || strpos($data['lastname'], '.com') !== false)) {
			
			$is_error = 1;
			$error_text = $error_text.' 5';
			$error_records[5] = 'last name is wrong';
		}
		
		if (!isset($data['password']) || (empty($data['password']))) {
			
			$is_error = 1;
			$error_text = $error_text.' 8';
			$error_records[6] = 'Password is empty';
		}
		
		

		 $formData = $this->setFormDataValueInFormat($_POST);
		
			// hunney pot code for check country by ip address
			
			$is_paid_form = 0;
			
			if($is_paid_form == 0 && $is_error == 0){
				
				$spam_check_api = $this->query_model->getbyTable("tbl_spam_api");
				
				if(!empty($spam_check_api) && $spam_check_api[0]->type == 1 && $is_error == 0){
					$email = isset($formData['email']) ? $formData['email'] : '';
					//$client_ip_address = '91.77.204.113';
					
					$url = "https://api.cleantalk.org/?method_name=spam_check&auth_key=".$spam_check_api[0]->api_key."&email=".$email."&ip=".$client_ip_address;
						//echo $url; die;	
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
							
							$response_data = json_decode($response, true);
							
							if(isset($response_data['data'][$client_ip_address]) && !empty($response_data['data'][$client_ip_address])){
								if(isset($response_data['data'][$client_ip_address]['country']) && !empty($response_data['data'][$client_ip_address]['country'])){
									$country_detail = $this->getCountryPhoneCode($response_data['data'][$client_ip_address]['country'],'clean_talk');
									
									if(!empty($country_detail)){
										$client_country_name = strtolower($country_detail);
										
										$this->db->select('id');
										$ip_address_exits = $this->query_model->getBySpecific('tbl_ip_countires','ip_address',$client_ip_address);
										
										if(empty($ip_address_exits)){
											
											$insertIpAddressData = array();
											$insertIpAddressData['ip_address'] = $client_ip_address;
											$insertIpAddressData['country_name'] = ucwords($client_country_name);
											$insertIpAddressData['created_at'] = date('Y-m-d H:i:s');
											
											$this->query_model->insertData("tbl_ip_countires", $insertIpAddressData);
										}
										
										$this->db->select('allow_countries');
										$allow_countries = $this->query_model->getbyTable("tblsite");
										if($allow_countries[0]->allow_countries == 1){
											$this->db->where('status',1);
											$countries = $this->query_model->getbyTable("tbl_countries");
											$countryArr = array();
											if(!empty($countries)){
												foreach($countries as $country_data){
													$countryArr[$country_data->id] = strtolower($country_data->country_name);
												}
											}
											
											if(!empty($countryArr)){
												if(in_array($client_country_name,$countryArr)){
													// write some code here
												}else{
													 $error_text = $error_text.' 27'; 
													 $is_error = 1;
													// $is_country_error = 1;
													 $is_spamcheck_error = 1;
													 $error_records[27] = ucwords($client_country_name).' country not allowed for this site';
												}
											}
											
										}
											
									}
								}
							}
						
							if(isset($response_data['data'][$client_ip_address]) && !empty($response_data['data'][$client_ip_address])){
								if(isset($response_data['data'][$client_ip_address]['appears'])){
									if($response_data['data'][$client_ip_address]['appears'] == 1){
										$country = isset($response_data['data'][$client_ip_address]['country']) ? $response_data['data'][$client_ip_address]['country'] : '';
										$network_type = isset($response_data['data'][$client_ip_address]['network_type']) ? $response_data['data'][$client_ip_address]['network_type'] : '';
										$error_text = $error_text.' 30'; 
										 $is_error = 1;
										 $is_spamcheck_error = 1;
										 $error_records[30] = 'cleantalk api - ip address appears value is 1';
										 
									}
								}else{
									$error_text = $error_text.' 31'; 
									 $is_error = 1;
									 $is_spamcheck_error = 1;
									 $error_records[31] = 'cleantalk api - ip address  appear value not giving';
								}
							}else{
								$error_text = $error_text.' 32'; 
								 $is_error = 1;
								 $is_spamcheck_error = 1;
								 $error_records[32] = 'cleantalk api - ip address  not giving this ip address reponse';
							}
							
						}else{
							$error_text = $error_text.' 33'; 
							 $is_error = 1;
							 $is_spamcheck_error = 1;
							 $error_records[33] = 'cleantalk api - reponse is empty';
						}
				}
				
				/*if($is_country_error == 1){
						
						$insertDataArr['name'] = isset($_POST['firstname']) ? $_POST['firstname'].' '.$_POST['lastname'] : '';
						$insertDataArr['email'] = isset($formData['email']) ? $formData['email'] : '';
						$insertDataArr['phone'] = isset($formData['phone']) ? $formData['phone'] : '';
						$insertDataArr['program'] = isset($formData['program']) ? $formData['program'] : '';
						$insertDataArr['school'] = isset($formData['location']) ? $formData['location'] : '';
						$insertDataArr['trial_name'] = isset($formData['trial_name']) ? $formData['trial_name'] : '';
						$insertDataArr['page_url'] = isset($_POST['page_url']) ? $_POST['page_url'] : '';
						$insertDataArr['ip_address'] = isset($ipAddress['client_ip_address']) ? $ipAddress['client_ip_address'] : '';
						$insertDataArr['country_name'] = isset($ipAddress['client_country_name']) ? $ipAddress['client_country_name'] : '';
						$insertDataArr['created_at'] = date('Y-m-d H:i:s');
						
						$this->query_model->insertData("tbl_sp_leads", $insertDataArr);
						
					}*/
			}
			
		
		if(!empty($error_records) && ($is_error == 1 || $is_spamcheck_error == 1)){
			$error_msg_type = '<ul>';
			foreach($error_records as $error_key => $error_record){
				$error_msg_type .= '<li>Error '. $error_key.' - '.$error_record.'</li>';
			}
			$error_msg_type .= '</ul>';
			
			$formData['message'] = "Student Signup";
			$insertDataArr = array();
			//$ipAddress = $this->query_model->getCountryNameToIpAddress();
			$insertDataArr['name'] = isset($_POST['firstname']) ? $_POST['firstname'].' '.$_POST['lastname'] : '';
			$insertDataArr['email'] = isset($formData['email']) ? $formData['email'] : '';
			$insertDataArr['phone'] = isset($formData['phone']) ? $formData['phone'] : '';
			$insertDataArr['program'] = isset($formData['program']) ? $formData['program'] : '';
			$insertDataArr['school'] = isset($formData['location']) ? $formData['location'] : '';
			
			$insertDataArr['message'] = isset($formData['message']) ? $error_msg_type.' Message : '.$formData['message'] : $error_msg_type;
			$insertDataArr['trial_name'] = isset($formData['trial_name']) ? $formData['trial_name'] : '';
			$insertDataArr['page_url'] = isset($_POST['page_url']) ? $_POST['page_url'] : '';
			$insertDataArr['ip_address'] = isset($client_ip_address) ? $client_ip_address : '';
			$insertDataArr['country_name'] = (isset($client_country_name) && !empty($client_country_name)) ? ucwords($client_country_name) : '';
			$insertDataArr['created_at'] = date('Y-m-d H:i:s');
			
			$this->query_model->insertData("tbl_sp_leads", $insertDataArr);
		}
		
		if($is_error == 1){
			
			$hunneypot_error_msg = array('hunneypot_error_msg' => $error_text);
			
			$this->session->set_userdata($hunneypot_error_msg);
			
			redirect(@base_url().'site/thank_you');
		}
		
		
}



public function getUniqueNumberForCustomField(){
	$uniqueid = '';
	
	$this->db->order_by('rand()');
	$this->db->limit(1);
	$this->db->where('signup_appiled',0);
	$record = $this->query_model->getByTable('tbl_form_unique_ids');
	
	if(!empty($record)){
		if(!empty($record[0]->unique_id)){
			$uniqueid = $record[0]->unique_id;
		}
		
	}
	
	return $uniqueid;
}

public function copyImageFromUrl($url = '', $img_path = ''){
	
	if(!empty($url) && !empty($img_path)){
		
		// Save image
		$ch = curl_init($url);
		$fp = fopen($img_path, 'wb');
		curl_setopt($ch, CURLOPT_FILE, $fp);
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_exec($ch);
		curl_close($ch);
		fclose($fp);
		
	}
	
}

public function reconstruct_url($url){
    
    $domain_name= 'http://'.$_SERVER['HTTP_HOST'];
    $newurl = $domain_name.$url;
    $url_parts = parse_url($newurl);
    
    if(isset($url_parts['query']) && !empty($url_parts['query'])){
       // $constructed_url = $url_parts['scheme'] . '://' . $url_parts['host'] . $url_parts['path'];
        $constructed_url = isset($url_parts['path']) ? $url_parts['path'] : '';
    }else{
        $constructed_url = $url;
    }
     
    return $constructed_url;
}

public function getProgramCategoryForNavigation($args){
            return $this->db->query("select * from tblcategory where cat_type = '".$args."'  AND `published` = 1 AND  `hide_from_navigation` = 0  ORDER BY pos ASC")->result();
	}
	
public function is_switch_to_crm_applied(){
	
	$result = 0;
	
	$this->db->select(array('switch_to_crm','dojo_crm_url'));
	$site_setting = $this->query_model->getByTable('tblsite');
	
	if($site_setting[0]->switch_to_crm == 1 && !empty($site_setting[0]->dojo_crm_url)){
		$result = 1;
	}
	
	return $result;
}


public function customCurlRequest($requestData){
	
	if(!empty($requestData)){
		
		$this->db->select('dojo_crm_url');
		$site_setting = $this->query_model->getByTable('tblsite');
		
		$action_url = isset($requestData['curl_url']) ? $requestData['curl_url'] : '';
		
		$url = $site_setting[0]->dojo_crm_url.'/'.$action_url;
	
		if(!empty($url)){
			if(isset($requestData['curl_url'])){
				unset($requestData['curl_url']);
			}
			
			$query = "";
			foreach( $requestData as $key => $value ) $query .= urlencode($key) . '=' . urlencode($value) . '&';
			$query = rtrim($query, '& ');
			
			$api_url = $url.'?' . $query;
			//echo '<pre>api_url'; print_r($api_url); die;
			$ch = curl_init();
			$request = curl_init($api_url); // initiate curl object
			curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
			curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
			//curl_setopt($request, CURLOPT_POSTFIELDS, $requestData); // use HTTP POST to send form data
			curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
			curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
			curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);
			
			$response = (string)curl_exec($request); // execute curl post and store results in $response
			$error_msg = curl_error($request);
			curl_close($request); // close curl object
			
			//echo '<prE>error_msg=>'; print_r($error_msg); 
			//echo '<pre>response'; print_r($response); die;
			if(!empty($response)){
				
			}
		}
	}
	
	
	
}
	
	
	public function getCurrentDateTimeZone(){
		
		$this->db->select('timezone');
		$site_setting = $this->query_model->getbySpecific('tblsite','id',1);
		
		$timezone = !empty($site_setting[0]->timezone) ? $site_setting[0]->timezone : 'America/New_York';
		
		return $timezone;
	}
	
	public function getTimeAgo($time, $day_format = ''){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		$result = 0;
			if(!empty($day_format)){
				
				$date = date('d/m/Y', strtotime($time));

				if($date == date('d/m/Y')) {
				  $date = 'Today';
				} 
				else if($date == date('d/m/Y',time() - (24 * 60 * 60))) {
				  $date = 'Yesterday';
				}else{
					$result = 1;
				}
				
				if($result == 0){
					return $date;
				}
			}else{
				$result = 1;
			}
			
			if($result == 1){
				
				$post_time = strtotime($time);
							$time = time() - $post_time; // to get the time since that moment
							$time = ($time<1)? 1 : $time;
							$tokens = array (
								31536000 => 'year',
								2592000 => 'month',
								604800 => 'week',
								86400 => 'day',
								3600 => 'hour',
								60 => 'minute',
								1 => 'second'
							);
						
				foreach ($tokens as $unit => $text) {
					if ($time < $unit) continue;
					$numberOfUnits = floor($time / $unit);
					return $numberOfUnits.' '.$text.(($numberOfUnits>1)?'s':'').' ago';
					break;
					 
				}
			}
				
	}
	
	
	public function sendMsgTwilioChatApi($msgData, $first_msg_type = ''){
		
		$twilio_message_id = "";
		
		$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
		
		if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
			
			if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
				
				if(!empty($msgData)){
					
					$twilio_user_name = (isset($msgData['twilio_user_name']) && !empty($msgData['twilio_user_name'])) ? $msgData['twilio_user_name'] : '';
					$phone = (isset($msgData['phone']) && !empty($msgData['phone'])) ? $msgData['phone'] : '';
					$author_name = (isset($msgData['author_name']) && !empty($msgData['author_name'])) ? $msgData['author_name'] : '';
					
					$reciever_by = (isset($msgData['reciever_by']) && !empty($msgData['reciever_by'])) ? $msgData['reciever_by'] : '';
					$msg_type = (isset($msgData['msg_type']) && !empty($msgData['msg_type'])) ? $msgData['msg_type'] : '';
					$message = (isset($msgData['message']) && !empty($msgData['message'])) ? $msgData['message'] : '';
					$twilio_user_id = (isset($msgData['twilio_user_id']) && !empty($msgData['twilio_user_id'])) ? $msgData['twilio_user_id'] : '';
					$twilio_sms_msg_id = (isset($msgData['twilio_sms_msg_id']) && !empty($msgData['twilio_sms_msg_id'])) ? $msgData['twilio_sms_msg_id'] : '';
					$twilio_returened_user_id = (isset($msgData['twilio_returened_user_id']) && !empty($msgData['twilio_returened_user_id'])) ? $msgData['twilio_returened_user_id'] : '';
					$multi_twilio_result = (isset($msgData['multi_twilio_result']) && !empty($msgData['multi_twilio_result'])) ? $msgData['multi_twilio_result'] : '';
					
					$twilio_from_phone_number = (isset($multi_twilio_result['twilio_from_phone_number']) && !empty($multi_twilio_result['twilio_from_phone_number'])) ? $multi_twilio_result['twilio_from_phone_number'] : '';
					
					
					if(!empty($phone) && !empty($message) && !empty($twilio_user_id)){
						
						
						include_once './vendor/Twilio/autoload.php';
						include_once("./vendor/Twilio/Rest/Client.php");
						
						$sid    = $twilioChatApi[0]->sid; # test sid
						$token  = $twilioChatApi[0]->token;# test token
						
						$twilio = new Twilio\Rest\Client($sid, $token,$twilioChatApi[0]->api_server_url);
						
						/*$msg_record_student_chatboard = $twilio->conversations->v1->conversations('CHbe6073113e71457aaf2745b310a028ce')
                                     ->messages("IM3aed9fe739154b6f860dce64df74a6bc")
                                     ->fetch();
						echo '<pre>msg_record_student_chatboard'; print_r($msg_record_student_chatboard); die;*/
						
						$clientPhoneNumber = trim(str_replace(array("(",")"," ","-"),'',$phone));
						
						if($reciever_by == "admin"){
							$clientPhoneNumber = $clientPhoneNumber;
							//echo 'admin==>'. $clientPhoneNumber; die;
						}else{
							$clientPhoneNumber = (substr($clientPhoneNumber, 0, 1) === '0') ? substr($clientPhoneNumber, 1) : $clientPhoneNumber;
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$clientPhoneNumber = str_replace($multi_twilio_result['country_phone_code'],'',$clientPhoneNumber);
								$clientPhoneNumber = $multi_twilio_result['country_phone_code'].$clientPhoneNumber;
							}else{ 
								$clientPhoneNumber = str_replace($twilioChatApi[0]->country_phone_code,'',$clientPhoneNumber);
								$clientPhoneNumber = $twilioChatApi[0]->country_phone_code.$clientPhoneNumber;
							}
							
						}
						//echo '==>clientPhoneNumber==>'.$clientPhoneNumber; die;
						try{
							
							$this->db->select(array('id','chat_conversation_sid'));
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$user_detail = $this->query_model->getBySpecific('twilio_sms_users','id',$twilio_user_id);
							
							$attributes = array('user_id'=> $twilio_returened_user_id);
							$attributes = json_encode($attributes);
												
							
						  if(!empty($user_detail) && !empty($user_detail[0]->chat_conversation_sid) ){
						    
							//$webhook_sid = $this->query_model->createTwilioMessagesWebhook($twilio,$user_detail[0]->chat_conversation_sid);
							
							$message = $twilio->conversations->v1->conversations($user_detail[0]->chat_conversation_sid)
													 ->messages
													 ->create([
																  "author" => $author_name,
																  "body" => $message,
																  "attributes" => $attributes,
															  ]
													 );
							
							/*$message_request_data = array("author" => $author_name,"body" => $message,"attributes" => $attributes);
							
							$message_id = $this->query_model->createTwilioMessageToCurl($twilioChatApi, $user_detail[0]->chat_conversation_sid,$message_request_data);*/
							
							/*if($reciever_by == "admin"){
								echo '<pre>clientPhoneNumber'; print_r($clientPhoneNumber);
								echo '<pre>user_detail'; print_r($user_detail);
								echo '<pre>message'; print_r($message); die;
							}	*/
							
							$updateData = array();
							$updateData['name']  =  $twilio_user_name;
							$updateData['chat_message_sid']  =  $message->sid;
							//$updateData['chat_message_sid']  =  $message_id;
							$updateData['last_updated_date']  =  date('Y-m-d H:i:s');
							$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateData);
							
							$smsUpdateData['chat_message_sid']  =   $message->sid;
							$this->query_model->update('twilio_sms_messenger', $twilio_sms_msg_id, $smsUpdateData);
							
							$twilio_message_id = 'msg_update=>'. $message->sid;
							//echo 'message old id=>'.$message->sid.'<br/>'; die;
						  }else{
							
							$friendlyName = $twilio_user_name;
							$participant_sid = "";
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){	
								if($reciever_by != "admin"){
									
									$friendlyName = $twilio_user_name.'-'.$multi_twilio_result['location_id'];
									
									$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
									$this->db->limit(1);
									$this->db->where('chat_conversation_sid !=',Null);
									$user_exit_record = $this->query_model->getBySpecific('twilio_sms_users','phone',$phone);
									
									$participant_sid = !empty($user_exit_record) ? $user_exit_record[0]->chat_participant_sid : '';
								}
							}
							
									
							 $service = $twilio->messaging->v1->services
															 ->create($twilio_user_name);

								if(isset($service->sid) && !empty($service->sid) ){
									
									//echo 'service id=>'.$service->sid.'<br/>'; 
									
									$conversation = $twilio->conversations->v1->conversations
												  ->create([
															   "messagingServiceSid" => $service->sid,
															   "friendlyName" => $friendlyName." - Conversation"
														   ]
												  );

 
									if(isset($conversation->sid) && !empty($conversation->sid)){
									
									//echo 'conversation id=>'.$conversation->sid.'<br/>';
										
										if(empty($participant_sid)){
											$participant = $twilio->conversations->v1->conversations($conversation->sid)
												 ->participants
												 ->create([
															  "messagingBindingAddress" => $clientPhoneNumber,
															  "messagingBindingProxyAddress" => $twilio_from_phone_number,
															  //"messagingBindingProxyAddress" => $twilioChatApi[0]->from_phone_number
														  ]
												 );
												 
											$participant_sid = $participant->sid;
										}
										
											
										
										
										if(isset($participant_sid) && !empty($participant_sid)){
											
											
											//echo 'participant id=>'.$participant->sid.'<br/>';
											
											if($first_msg_type != "first_conversation"){
												
												
												$message = $twilio->conversations->v1->conversations($conversation->sid)
													 ->messages
													 ->create([
																  "author" => $author_name,
																  "body" => $message,
																  "attributes" => $attributes,
																//  "X-Twilio-Webhook-Enabled" =>  true
															  ]
													 );
													 
												/*$message_request_data = array("author" => $author_name,"body" => $message,"attributes" => $attributes);
							
												$message_id = $this->query_model->createTwilioMessageToCurl($twilioChatApi, $conversation->sid,$message_request_data);*/
											}
											
											
											if(!empty($twilio_user_id)){
												
												$updateData = array();
												$updateData['chat_service_sid']  =  $service->sid;
												$updateData['chat_conversation_sid']  =  $conversation->sid;
												$updateData['chat_participant_sid']  =  $participant_sid;
												
												if($first_msg_type != "first_conversation"){
												$updateData['chat_message_sid']  =  $message->sid;
												}
												
												
												$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateData);
												
												//$webhook_sid = $this->query_model->createTwilioMessagesWebhook($twilio,$conversation->sid);
												
												if($first_msg_type != "first_conversation"){
													$smsUpdateData['chat_message_sid']  =  $message->sid;
													$this->query_model->update('twilio_sms_messenger', $twilio_sms_msg_id, $smsUpdateData);
													
													
													$twilio_message_id = 'new msg=>'.$message->sid;
													
													//echo $twilio_message_id;
												}
												
											}
												
										}
									}
									
								}
						  }
							
						
						}catch (Exception $e) {
							//echo 'Caught exception: ',  $e->getMessage(), "\n"; die;
						}
					//echo $twilio_message_id;  die;
					}
				}
				
			}
			
		}	
		
		return $twilio_message_id;
		
	}
	
	
	public function saveMsgFromTwilioChatApi($data, $leadData = array()){
		
		
		if(!empty($leadData)){
			$appointmentLeadData = array('lead_type'=>$leadData['lead_type'],'lead_id'=>$leadData['lead_id']);
			$this->session->set_userdata('appointmentLeadData',$appointmentLeadData);
		}
			
		$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
		
		$mail_payment_status = (isset($leadData['mail_payment_status']) && !empty($leadData['mail_payment_status'])) ? $leadData['mail_payment_status'] : '';
		$mail_type_payment = (isset($leadData['mail_type_payment']) && !empty($leadData['mail_type_payment'])) ? $leadData['mail_type_payment'] : '';
		
		
		
		if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1 && isset($leadData['lead_type']) && $leadData['lead_type'] != "contact_us"){
			
			if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
				
			//echo '<pre>data'; print_r($data);
			$formData = $this->setFormDataValueInFormat($data);
			
			if(!empty($formData)){
				
				date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
				
				$page_url = isset($_POST['page_url']) ? $_POST['page_url'] : '';
				$page_url = $this->query_model->reconstruct_url($page_url);
				$page_url = $this->query_model->getFormPageUrl($page_url,$_POST);
				
				$selected_location_id = (isset($formData['selected_location_id']) && !empty($formData['selected_location_id'])) ? $formData['selected_location_id'] : 0;
				
				$multi_twilio_result = $this->query_model->twilioSingleOrMultiLocation($selected_location_id);
				//echo '<pre>multi_twilio_result'; print_r($multi_twilio_result); die;
				
				$twilioUserArr = array();
				$twilioUserArr['name'] = (isset($formData['name']) && !empty($formData['name'])) ? $formData['name'] : '';
				$twilioUserArr['phone'] =  (isset($formData['phone']) && !empty($formData['phone'])) ? $formData['phone'] : '';
				$twilioUserArr['email'] =  (isset($formData['email']) && !empty($formData['email'])) ? $formData['email'] : '';
				$twilioUserArr['lead_type'] = (isset($leadData['lead_type']) && !empty($leadData['lead_type'])) ? $leadData['lead_type'] : '';
				$twilioUserArr['lead_id'] = (isset($leadData['lead_id']) && !empty($leadData['lead_id'])) ? $leadData['lead_id'] : '';
				$twilioUserArr['last_updated_date'] = date('Y-m-d H:i:s');
				
				if(!empty($twilioUserArr['name']) && !empty($twilioUserArr['phone'])){
					
					$twilio_sms_template = ($twilioUserArr['lead_type'] == "trial_forms") ? 'paid_trial_template' : 'opt_in_form_template';
					
					if($twilio_sms_template == "opt_in_form_template"){
						if(isset($_POST['trial_offer_cat_id']) && !empty($_POST['trial_offer_cat_id'])){
							if(isset($_POST['trial_id']) && !empty($_POST['trial_id'])){
								if(isset($formData['trial_type']) && $formData['trial_type'] == "Free"){
									$twilio_sms_template = 'free_trial_template';
								}
							}
						}
					}
					
					
					$this->db->select(array('id','name','phone','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
					if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
						$this->db->where('location_id',$multi_twilio_result['location_id']);
					}else{
						$this->db->where('location_id',0);
					}
					$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
					
					/*
					if(empty($twilio_user_detail) && $multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
						$this->db->select(array('id','name','phone'));
						$this->db->where('location_id',0);
						$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
					}*/
					
					$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
					$this->db->limit(1);
					$this->db->where('chat_conversation_sid !=',Null);
					if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){	//multi twilio
						$this->db->where('location_id',$multi_twilio_result['location_id']);
					}
					$main_twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
					
					$twilioChatSidArr = array();
					if(!empty($main_twilio_user_detail) && !empty($main_twilio_user_detail[0]->chat_conversation_sid)){
						$twilioChatSidArr['chat_service_sid'] = $main_twilio_user_detail[0]->chat_service_sid;
						$twilioChatSidArr['chat_conversation_sid'] = $main_twilio_user_detail[0]->chat_conversation_sid;
						$twilioChatSidArr['chat_participant_sid'] = $main_twilio_user_detail[0]->chat_participant_sid;
					}
					
					
					
					if(empty($twilio_user_detail)){
						if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
							$twilioUserArr['location_id'] = $multi_twilio_result['location_id'];
						}
						if($twilio_sms_template == "paid_trial_template" || $twilio_sms_template == "free_trial_template"){
							$twilioUserArr['sms_flows_status'] = 'all_sent';
						}
						
						if(!empty($twilioChatSidArr)){
							$twilioUserArr['chat_service_sid'] = $twilioChatSidArr['chat_service_sid'];
							$twilioUserArr['chat_conversation_sid'] = $twilioChatSidArr['chat_conversation_sid'];
							$twilioUserArr['chat_participant_sid'] = $twilioChatSidArr['chat_participant_sid'];
						}
						
						$this->query_model->insertData('twilio_sms_users',$twilioUserArr);
						$twilio_user_id = $this->db->insert_id();
						
						$user_type = "add";
						
						$this->db->select(array('id','name','phone'));
						if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
							$this->db->where('location_id',$multi_twilio_result['location_id']);
						}else{
							$this->db->where('location_id',0);
						}
						$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
					}else{
						
						$twilio_user_id = $twilio_user_detail[0]->id;
						$user_type = "edit"; 
						
						$updateTwilioUserData = array();
						$updateTwilioUserData['is_msg_sent_by_phone'] = 0;
						$updateTwilioUserData['sms_flows_status'] = 'pending';
						$updateTwilioUserData['lead_type'] = $twilioUserArr['lead_type'];
						$updateTwilioUserData['lead_id'] = $twilioUserArr['lead_id'];
						
						if($twilio_sms_template == "paid_trial_template" || $twilio_sms_template == "free_trial_template"){
							$updateTwilioUserData['sms_flows_status'] = 'all_sent';
						}
						
						if(!empty($twilioChatSidArr) && empty($twilio_user_detail[0]->chat_service_sid)  && empty($twilio_user_detail[0]->chat_conversation_sid)){
							$updateTwilioUserData['chat_service_sid'] = $twilioChatSidArr['chat_service_sid'];
							$updateTwilioUserData['chat_conversation_sid'] = $twilioChatSidArr['chat_conversation_sid'];
							$updateTwilioUserData['chat_participant_sid'] = $twilioChatSidArr['chat_participant_sid'];
						}
						
						$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateTwilioUserData);
					}
					
					
					
					if(!empty($twilio_user_id)){
						
						
						
						if($twilio_sms_template == "paid_trial_template" ||  $twilio_sms_template == "free_trial_template"){
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
							$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','all_forms');
							
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('template_type',$twilio_sms_template);
							$twilio_sms_flow_template = $this->query_model->getBySpecific('tbl_twilio_sms_templates','sms_flow_id',$twilio_sms_flows[0]->id);
							//echo '<pre>twilio_sms_flow_template'; print_r($twilio_sms_flow_template); die;
						}else{
							
							$twilio_sms_template = 'day_1';
							
							
							/*if(isset($_POST['trial_offer_cat_id']) && !empty($_POST['trial_offer_cat_id'])){
								if(isset($_POST['trial_id']) && !empty($_POST['trial_id'])){
									if(isset($formData['trial_type']) && $formData['trial_type'] == "Free"){
										$page_url = 'all_free_trial_forms';
									}
								}
							}*/
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
							$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url',$page_url);
							//echo '<pre>twilio_sms_flows'; print_r($twilio_sms_flows); die;
							if(empty($twilio_sms_flows)){
								
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$this->db->where('location_id',$multi_twilio_result['location_id']);
								}else{
									$this->db->where('location_id',0);
								}
								$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
								$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','all_forms');
							}
							
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('template_type',$twilio_sms_template);
							$twilio_sms_flow_template = $this->query_model->getBySpecific('tbl_twilio_sms_templates','sms_flow_id',$twilio_sms_flows[0]->id);
							
						}
						
						
						
						if(!empty($twilio_sms_flows) && !empty($twilio_sms_flow_template)){
							
							$updateTwilioUserData = array();
							$updateTwilioUserData['sms_flow_id'] = $twilio_sms_flows[0]->id;
							$updateTwilioUserData['msg_template_type'] = $twilio_sms_template;
							$updateTwilioUserData['lead_created'] = date('Y-m-d H:i:s');
							
							/*if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								
								$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
								$this->db->where('location_id',0);
								$main_twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
								
								$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
								$this->db->where('location_id',$multi_twilio_result['location_id']);
								$current_twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
								
								if(!empty($main_twilio_user_detail) && !empty($main_twilio_user_detail[0]->chat_conversation_sid) && !empty($current_twilio_user_detail) && empty($current_twilio_user_detail[0]->chat_conversation_sid)){
									$updateTwilioUserData['chat_service_sid'] = $main_twilio_user_detail[0]->chat_service_sid;
									$updateTwilioUserData['chat_conversation_sid'] = $main_twilio_user_detail[0]->chat_conversation_sid;
									$updateTwilioUserData['chat_participant_sid'] = $main_twilio_user_detail[0]->chat_participant_sid;
								}
								
							}*/
							
							$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateTwilioUserData);
							
							//die('passs1');
							
							
							
							
							/*$template_start_time = $twilio_sms_flow_template[0]->start_time;
							$template_end_time = $twilio_sms_flow_template[0]->end_time;
							$current_time = date("H:i");
							$template_msg_status = "hold";
							if($current_time >= $template_start_time && $current_time <= $template_end_time){
								$template_msg_status = "sent";
							}*/
						
							$template_msg_status = "sent";
							$formData['twilio_msg_user_id'] = $twilio_user_id;
							
							
							$form_user_full_name = $formData['name'];
							$form_username = explode(' ',$form_user_full_name);
							$form_username = $form_username[0];
							$formData['name'] = $form_username;
							$formData['multi_twilio_result'] = $multi_twilio_result;
							$msg_template = $this->query_model->replaceAutoResponderVaribles($twilio_sms_flow_template[0]->msg_template, $formData, '');
							
							
						if(!empty($mail_type_payment) && $mail_payment_status == "failed"){
							
						}else{
							
							$insertSMSData = array();
							$insertSMSData['sender_by'] = 'admin';
							$insertSMSData['admin_id'] = 0;
							$insertSMSData['sms_users_id'] = $twilio_user_id;
							$insertSMSData['message'] = $msg_template;
							$insertSMSData['template_msg_type'] = $twilio_sms_template;
							$insertSMSData['template_msg_status'] = $template_msg_status;
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$insertSMSData['location_id'] = $multi_twilio_result['location_id'];
							}
							$insertSMSData['created'] = date('Y-m-d H:i:s');
							
							$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
							$twilio_sms_msg_id = $this->db->insert_id();
							
							$phone = (!empty($twilio_user_detail) && !empty($twilio_user_detail[0]->phone)) ? $twilio_user_detail[0]->phone : '';
							$author_name = 'Dojo Admin';
							//$msg_template = 'hello us1';
							
							$msgData = array('twilio_user_id' => $twilio_user_id,'reciever_by'=>'student','phone'=>$phone,'msg_type'=>'admin_to_student','message'=>$msg_template,'twilio_sms_msg_id'=>$twilio_sms_msg_id,'author_name'=>$author_name,'twilio_user_name'=>$twilioUserArr['name'],'twilio_returened_user_id'=>$twilio_user_id,'multi_twilio_result'=>$multi_twilio_result);
						//	echo '<pre>$msgDatastudent=>'; print_r($msgData);
						
						
							
							if($template_msg_status == "sent"){
								
								$this->query_model->sendMsgTwilioChatApi($msgData);
								//die('111');
							}else{
								//die('222');
								$this->query_model->sendMsgTwilioChatApi($msgData, 'first_conversation');
							}
						}
						
						/******** SEND ADMIN SMS ****/
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$multi_twilio_result['twilio_admin_phone_number']));
							}else{
								$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$twilioChatApi[0]->twilio_admin_phone_number));
							}
							
							$this->db->where('phone',$admin_phone_number);
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$adminUserRecord = $this->query_model->getBySpecific('twilio_sms_users','conversation_type','admin');
							
							
							if(empty($adminUserRecord)){
								$twilioAdminUserArr = array();
								$twilioAdminUserArr['name'] = 'Admin';
								$twilioAdminUserArr['phone'] =  $admin_phone_number;
								$twilioAdminUserArr['conversation_type'] =  'admin';
								$twilioAdminUserArr['last_updated_date'] = date('Y-m-d H:i:s');
								
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$twilioAdminUserArr['location_id'] = $multi_twilio_result['location_id'];
								}
								
								$this->query_model->insertData('twilio_sms_users',$twilioAdminUserArr);
								$twilio_admin_user_id = $this->db->insert_id();
								$admin_user_type = "add";
								
								//$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$twilioChatApi[0]->twilio_admin_phone_number));
								$this->db->select(array('id','name','phone'));
								$this->db->where('conversation_type','admin');
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$this->db->where('location_id',$multi_twilio_result['location_id']);
								}else{
									$this->db->where('location_id',0);
								}
								$adminUserRecord = $this->query_model->getBySpecific('twilio_sms_users','phone',$admin_phone_number);
							}else{
									
								$twilio_admin_user_id = $adminUserRecord[0]->id;
								$admin_user_type = "edit"; 
								
							}
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								
								$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
								$this->db->where('location_id',0);
								$main_twilio_admin_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$admin_phone_number);
								
								$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
								$this->db->where('location_id',$multi_twilio_result['location_id']);
								$current_twilio_admin_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$admin_phone_number);
								
								if(!empty($main_twilio_admin_detail) && !empty($main_twilio_admin_detail[0]->chat_conversation_sid) && !empty($current_twilio_admin_detail) && empty($current_twilio_admin_detail[0]->chat_conversation_sid)){
									$twilioAdminUserArr = array();
									$twilioAdminUserArr['chat_service_sid'] = $main_twilio_admin_detail[0]->chat_service_sid;
									$twilioAdminUserArr['chat_conversation_sid'] = $main_twilio_admin_detail[0]->chat_conversation_sid;
									$twilioAdminUserArr['chat_participant_sid'] = $main_twilio_admin_detail[0]->chat_participant_sid;
									
									$this->query_model->update('twilio_sms_users', $twilio_admin_user_id, $twilioAdminUserArr);
								}
								
							}
							//echo '<pre>twilioAdminUserArr'; print_r($twilioAdminUserArr); die;
							
							
							if($twilio_sms_template == "paid_trial_template" || $twilio_sms_template == "free_trial_template"){
								$admin_twilio_sms_template = 'admin_trialoffer_sms_template';
							}else{
								$admin_twilio_sms_template = 'admin_sms_template';
							}
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
							$admin_twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','all_forms');
							
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('template_type',$admin_twilio_sms_template);
							$admin_twilio_sms_flow_template = $this->query_model->getBySpecific('tbl_twilio_sms_templates','sms_flow_id',$admin_twilio_sms_flows[0]->id);
							//echo '<pre>admin_twilio_sms_flow_template'; print_r($admin_twilio_sms_flow_template); die;
							if(!empty($admin_twilio_sms_flows) && !empty($admin_twilio_sms_flow_template)){
								
								
								$formData['twilio_msg_user_id'] = $twilio_user_id;
								$formData['name'] = $form_user_full_name;
								$formData['multi_twilio_result'] = $multi_twilio_result;
								$admin_msg_template = $this->query_model->replaceAutoResponderVaribles($admin_twilio_sms_flow_template[0]->msg_template, $formData, '');
								
								unset($formData['twilio_msg_user_id']);
								$admin_msg_template_cms = $this->query_model->replaceAutoResponderVaribles($admin_twilio_sms_flow_template[0]->msg_template, $formData, '');
								
								
								//echo '<pre>admin_msg_template_cms'; print_r($admin_msg_template_cms); die;
								
								$insertSMSData = array();
								$insertSMSData['sender_by'] = 'student';
								$insertSMSData['admin_id'] = $twilio_admin_user_id;
								$insertSMSData['sms_users_id'] = $twilio_user_id;
								$insertSMSData['message'] = $admin_msg_template_cms;
								$insertSMSData['template_msg_type'] = $admin_twilio_sms_template;
								$insertSMSData['template_msg_status'] = 'sent';
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$insertSMSData['location_id'] = $multi_twilio_result['location_id'];
								}
								$insertSMSData['created'] = date('Y-m-d H:i:s');
								
								$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
								$admin_twilio_sms_msg_id = $this->db->insert_id();
								
								//$admin_phone = (!empty($twilio_user_detail) && !empty($twilio_user_detail[0]->phone)) ? $twilio_user_detail[0]->phone : '';
								$admin_phone = trim(str_replace(array("(",")"," ","-"),'',$adminUserRecord[0]->phone));
								$admin_author_name = 'user_'.$twilio_user_id;
								//$admin_msg_template = 'hello ad1';
								$adminMsgData = array('twilio_user_id' => $twilio_admin_user_id,'reciever_by'=>'admin','phone'=>$admin_phone,'msg_type'=>'student_to_admin','message'=>$admin_msg_template,'twilio_sms_msg_id'=>$admin_twilio_sms_msg_id,'author_name'=>$admin_author_name,'twilio_user_name'=>$adminUserRecord[0]->name,'twilio_returened_user_id'=>$twilio_user_id,'multi_twilio_result'=>$multi_twilio_result);
								
								//echo '<pre>adminMsgData'; print_r($adminMsgData); die;
								
								$this->query_model->sendMsgTwilioChatApi($adminMsgData);
								
							}
							
							
							
						}
						
						
					}
				}
			
			  }
			}
		}
	}
	
	
	
public function getAllTwilioUserConversations(){
	
		$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	
		if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
			
			if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
				
						date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
						
						include_once './vendor/Twilio/autoload.php';
						include_once("./vendor/Twilio/Rest/Client.php");
						
						$sid    = $twilioChatApi[0]->sid; # test sid
						$token  = $twilioChatApi[0]->token;# test token
						
						$twilio = new Twilio\Rest\Client($sid, $token,$twilioChatApi[0]->api_server_url);
						
						$conversations = $twilio->conversations->v1->conversations
                                          ->read(20);
										  
										   
						//$is_conversaction_update = 0;
						$updated_conversactions_sids = array();
						if(!empty($conversations)){
							foreach($conversations as $conversation){
								$updated_conversactions_sids[$conversation->sid] = $conversation->sid;
							}
						}
						
										   
						$this->db->order_by('id','desc');
						$this->db->select(array('id','name','phone','chat_conversation_sid','conversation_type','sms_flow_id','msg_template_type','location_id'));
						$this->db->where('conversation_type !=','admin');
						if(!empty($updated_conversactions_sids)){
							$this->db->where_in('chat_conversation_sid',$updated_conversactions_sids);
						}
						if($twilioChatApi[0]->type == 1  && $twilioChatApi[0]->multi_twilio_check == 1){
							$this->db->where('location_id >',0);
						}else{
							$this->db->where('location_id',0);
						}
						$twilio_users = $this->query_model->getBySpecific('twilio_sms_users','is_deleted',0);
						
						
						
						if(!empty($twilio_users)){
							$userMessages = array();
							foreach($twilio_users as $twilio_user){
								
								$multi_twilio_result = $this->query_model->twilioSingleOrMultiLocation($twilio_user->location_id);
								
								///$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$twilioChatApi[0]->twilio_admin_phone_number));
								
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$multi_twilio_result['twilio_admin_phone_number']));
								}else{
									$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$twilioChatApi[0]->twilio_admin_phone_number));
								}
								$this->db->where('phone',$admin_phone_number);
								$adminUserRecord = $this->query_model->getBySpecific('twilio_sms_users','conversation_type','admin');
								
								
								//echo '<pre>adminUserRecord'; print_r($adminUserRecord); die;
								if(!empty($twilio_user->chat_conversation_sid)){
									
									$twilio_user_id = $twilio_user->id;
									
									try{
										$messages = $twilio->conversations->v1->conversations($twilio_user->chat_conversation_sid)
										  ->messages
										  ->read(2000);
										//echo '<prE>messages'; print_r($messages); die;
									}catch (Exception $e) {
										//echo 'messages Caught exception: ',  $e->getMessage(), "\n"; die;
									}
									//echo '<prE>twilio_users'; print_r($messages); die;
									if(!empty($messages)){
										
										foreach ($messages as $msg) {
											
											$this->db->select(array('id'));
											$msg_exit = $this->query_model->getBySpecific('twilio_sms_messenger','chat_message_sid',$msg->sid);
											
											//echo '<pre>msg_exit'; print_r($msg_exit); die;
											
											if(empty($msg_exit)){
												//echo '<pre>msg_exit'; print_r($msg); die;
												$date_object = $msg->dateCreated;
												$date_created = $date_object->format('Y-m-d H:i:s');
												
												$date_created = date('Y-m-d H:i:s');
												
												/*$userMessages[$twilio_user->chat_conversation_sid][$msg->sid]['msg'] = $msg->body;
												$userMessages[$twilio_user->chat_conversation_sid][$msg->sid]['created'] = $date_created;*/
												
												$twilio_user_id = $twilio_user->id;
												$twilio_user_name = $twilio_user->name;
												
												$insertSMSData = array();
												
												if($twilio_user->conversation_type == "admin"){
													if(!empty($msg->author)){
														$msg_user_id = explode('_',$msg->author);
														$msg_user_id = (isset($msg_user_id[1]) && !empty($msg_user_id[1])) ? $msg_user_id[1] : '';
														
														if(!empty($msg_user_id)){
															
															$this->db->select(array('id','name','phone','chat_conversation_sid','conversation_type'));
															$this->db->where('id',$msg_user_id);
															$user_detail = $this->query_model->getBySpecific('twilio_sms_users','is_deleted',0);
															
															if(!empty($user_detail)){
																$insertSMSData['sender_by'] = 'admin';
																$insertSMSData['admin_id'] = $twilio_user_id;
																$insertSMSData['sms_users_id'] = $user_detail[0]->id;
																$phone = $user_detail[0]->phone;
																$author_name = 'Dojo Admin';
																$reciever_by = 'student';
																$msg_type = 'admin_to_student';
																$twilio_user_name = $user_detail[0]->name;
																$twilio_user_id = $user_detail[0]->id;
															}
															
														}
													}
												}else{
													if($msg->author == "Dojo Admin"){
														$insertSMSData['sender_by'] = 'admin';
														$insertSMSData['admin_id'] = 0;
														
														$phone = (!empty($twilio_user) && !empty($twilio_user->phone)) ? $twilio_user->phone : '';
														$author_name = 'user_'.$twilio_user_id;
														$reciever_by = 'student';
														$msg_type = 'admin_to_student';
													}else{
														$insertSMSData['sender_by'] = 'student';
														$insertSMSData['admin_id'] = 0;
														
														$phone = $twilioChatApi[0]->twilio_admin_phone_number;
														$author_name = 'Dojo Admin';
														$reciever_by = 'admin';
														$msg_type = 'student_to_admin';
													}
													
													
													
													$insertSMSData['sms_users_id'] = $twilio_user_id;
												}
											
												$message = $msg->body;
												//$message = 1;
												$optionRepliesArr = array();
												$optionRepliesArr['res'] = 0;
												
												$admin_msg = !empty($message) ?  trim($message) : '';
												
												if($msg->author != "Dojo Admin"){  // $msg->author != "Dojo Admin"
													
													if(strlen($admin_msg) <= 3 && $twilioChatApi[0]->twilio_sms_flow_type == "sms_flow_automated"){
														$sms_template_options = $this->query_model->getBySpecific('twilio_sms_options_templates','sms_flow_id',$twilio_user->sms_flow_id);
														
														if(!empty($sms_template_options)){
															foreach($sms_template_options as $option){
																
																if (strpos($message, trim($option->option_key)) !== false) {
																	
																	$free_paid_template_types = array('free_trial_template','paid_trial_template');
																	
																	if(!empty($twilio_user->msg_template_type) && in_array($twilio_user->msg_template_type, $free_paid_template_types)){
																		
																		
																	}else{
																		$form_username = explode(' ',$twilio_user->name);
																		$form_username = $form_username[0];
								
																		$formData = array('name'=>$form_username,'phone'=> $twilio_user->phone,'location'=>'','last_name'=>'','email'=>'','program'=>'','message'=>'');
																		$admin_msg_template = $this->query_model->replaceAutoResponderVaribles($option->value, $formData, '');
																		
																		
																		$admin_msg = $admin_msg_template;
																		
																		$optionRepliesArr['res'] = 1;
																		$optionRepliesArr['option'] = $option;
																	}
																}
															}
														}
														
													}
													
													$message = $twilio_user->name.' sent you a message :- '. $admin_msg.'. To reply click :'.base_url().'admin/sms/chat/'.strtr(base64_encode($twilio_user->id), '+/', '-_');
												}
											
											
											//echo '<pre>optionRepliesArr'; print_r($optionRepliesArr); die;	
												//$insertSMSData['message'] = $msg->body;
												$insertSMSData['message'] = $admin_msg;
												$insertSMSData['created'] = $date_created;
												$insertSMSData['chat_message_sid'] = $msg->sid;
												
												if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
													$insertSMSData['location_id'] = $multi_twilio_result['location_id'];
												}
												/*if($msg->author != "Dojo Admin"){
													echo '<pre>msg_exit'; print_r($msg);
													echo '<prE>insertSMSData'; print_r($insertSMSData); die;
												}*/
												
												
												//echo '<pre>insertSMSData'; print_r($insertSMSData); die;
												$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
												$twilio_sms_msg_id = $this->db->insert_id();
												
												
												if($msg->author != "Dojo Admin"){
													$updateUserData = array();
													$updateUserData['is_msg_sent_by_phone'] = 1;
													$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateUserData);
												}
												
												/*if($msg->author != "Dojo Admin"){
													if( $twilioChatApi[0]->twilio_sms_flow_type == "sms_flow_automated"){
														//if(isset($optionRepliesArr['res']) && $optionRepliesArr['res'] == 1){
															$updateData['is_msg_sent_by_phone'] = 1;
														//}
													}else{
														$updateData['is_msg_sent_by_phone'] = 1;
													}
													
												}*/
												
												/*** convert twilio_user_id to admin user id ***/
												if($msg->author != "Dojo Admin"){
													$twilio_user_id = $adminUserRecord[0]->id;
												}
												$updateData = array();
												$updateData['chat_message_sid']  =  $msg->sid;
												$updateData['last_updated_date']  =  $date_created;
												
												$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateData);
												
												$msgData = array('twilio_user_id' => $twilio_user_id,'reciever_by'=>$reciever_by,'phone'=>$phone,'msg_type'=>$msg_type,'message'=>$message,'twilio_sms_msg_id'=>$twilio_sms_msg_id,'author_name'=>$author_name,'twilio_user_name'=>$twilio_user_name,'multi_twilio_result'=>$multi_twilio_result);
												
												//echo '<pre>msgData'; print_r($msgData); die;
												
												
												//// delete msg before send again ////
												$chat_conversation_sid = $twilio_user->chat_conversation_sid;
												$chat_message_sid = $msg->sid;
												$delete_msg = $twilio->conversations->v1->conversations($chat_conversation_sid)
																	  ->messages($chat_message_sid)
																		  ->delete();
												
												// send again new msg admin or student ///
												$this->query_model->sendMsgTwilioChatApi($msgData);
												
												
												
												if(isset($optionRepliesArr['res']) && $optionRepliesArr['res'] == 1 &&  $twilioChatApi[0]->twilio_sms_flow_type == "sms_flow_automated"){
												
													$updateTwilioUserData = array();
													$updateTwilioUserData['lead_created'] = date('Y-m-d H:i:s');
													
													$this->query_model->update('twilio_sms_users', $twilio_user->id, $updateTwilioUserData);
													
													$template_msg_status = "sent";
													$form_username = explode(' ',$twilio_user->name);
													$form_username = $form_username[0];
													
													$formData = array('name'=>$form_username,'phone'=> $twilio_user->phone,'location'=>'','last_name'=>'','email'=>'','program'=>'','message'=>'');
												//	echo '<pre>formData'; print_r($formData); 
													$msg_template = $this->query_model->replaceAutoResponderVaribles($optionRepliesArr['option']->template, $formData, '');
												//	echo $msg_template; die;
													$insertSMSData = array();
													$insertSMSData['sender_by'] = 'admin';
													$insertSMSData['admin_id'] = 0;
													$insertSMSData['sms_users_id'] = $twilio_user->id;
													$insertSMSData['message'] = $msg_template;
													$insertSMSData['template_msg_type'] = '';
													$insertSMSData['template_msg_status'] = $template_msg_status;
													$insertSMSData['created'] = date('Y-m-d H:i:s');
													if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
														$insertSMSData['location_id'] = $multi_twilio_result['location_id'];
													}
													
													$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
													$twilio_sms_msg_id = $this->db->insert_id();
													
													$phone = $twilio_user->phone;
													$author_name = 'Dojo Admin';
													//$msg_template = 'hello us1';
													
													$msgData = array('twilio_user_id' => $twilio_user->id,'reciever_by'=>'student','phone'=>$phone,'msg_type'=>'admin_to_student','message'=>$msg_template,'twilio_sms_msg_id'=>$twilio_sms_msg_id,'author_name'=>$author_name,'twilio_user_name'=>$twilio_user->name,'twilio_returened_user_id'=>$twilio_user->id,'multi_twilio_result'=>$multi_twilio_result);
													
													$this->query_model->sendMsgTwilioChatApi($msgData);
													
												}
												
												
											}
											
											
											
										}
									}
								}
							}
						}
				
				}
			}
}
	
public function getSiteStatisticsNavMenu($report_type,$sort = ''){
	$navMenuArr = array('overview'=>'Overview','social_media'=>'Social media','top_reffers'=>'Top referrers','top_keywords'=>'Top keywords','top_pages'=>'Top pages','your_visitors'=>'Your visitors');
	
	$result = '';
	
	$sort = !empty($sort) ? '&sort='.$sort : '';
	foreach($navMenuArr as $key => $nav_menu){
		$active_report_type_cls = ($report_type == $key) ? 'active' : '';
		$result .= '<a class="nav-link '.$active_report_type_cls.' show" href="'.base_url().'admin/site_statistics/report?type='.$key.$sort.'">'.$nav_menu.'</a>';
	}
	
	//$result .= '<a class="nav-link" data-toggle="tab" href="#">More</a>';
	return $result;
}	


public function getCaptchaInputFields($current_form_type = ''){
	$html = '';
	$google_captcha_detail = $this->query_model->getByTable('tbl_google_captcha');
	
	if(!empty($google_captcha_detail) && $google_captcha_detail[0]->type == 1){
		$form_types =  !empty($google_captcha_detail[0]->form_types) ? unserialize($google_captcha_detail[0]->form_types) : ''; 
		
		if(!empty($current_form_type) && !empty($form_types) && in_array($current_form_type, $form_types)){
			$html .= '<input type="hidden" class="g-recaptcha-response" name="g-recaptcha-response">
				<input type="hidden" name="action" value="validate_captcha">';
		}
		
		$html .= '<input type="hidden" name="submit_form_type" value="'.$current_form_type.'">';
				
	}
				
	return $html;

}

public function getGoogleCaptchaScript($appliedForms){
	
	$script = '';
	$google_captcha_detail = $this->query_model->getByTable('tbl_google_captcha');
	
	if(!empty($google_captcha_detail) && $google_captcha_detail[0]->type == 1){
		$google_captcha_site_key = $google_captcha_detail[0]->google_captcha_site_key; 
		$form_types =  !empty($google_captcha_detail[0]->form_types) ? unserialize($google_captcha_detail[0]->form_types) : ''; 
		
		if(!empty($form_types)){
			
			$is_applied_captcha = 0;
			
			foreach($form_types as $key => $form_type){
				if(in_array($key,$appliedForms)){
					$is_applied_captcha = 1;
				}
			}
			
		if($is_applied_captcha == 1){
			//validate_captcha
				$script .= '<script src="https://www.google.com/recaptcha/api.js?render='.$google_captcha_site_key.'"></script>';
				$script .= "<script>
								var intervalID = window.setInterval(myCallback, 5000, 'Parameter 1', 'Parameter 2');
								function myCallback(a, b){
									console.log(a);
									console.log(b);
							 grecaptcha.ready(function() {
								
									grecaptcha.execute('".$google_captcha_site_key."', {action:'request_call_back'})
											  .then(function(token) {
										$('.g-recaptcha-response').val(token);
									});
								});
							}   
						</script>";
			}	
		}
	}
	
	return $script;
}


public function updateOrderForKabanLeads($order_id, $table_name, $form_tag, $post_data = array()){
	
	if(!empty($order_id) && !empty($table_name)){
		
		$leadTypes = array('tbl_dojocart_orders'=>'dojocart_lead','tblbirthdayparty'=>'birthday_party_lead','tblorders'=>'trial_offer_lead','tblcontactusleads'=>'contactus_lead');
			
			$updateOrder = array();
			$updateOrder['kanban_status_id'] = 1;
			$this->db->where('id',$order_id);
			$this->db->update($table_name,$updateOrder);
			
			if(!empty($form_tag)){
				$insertData = array();
				$insertData['lead_type'] = isset($leadTypes[$table_name]) ? $leadTypes[$table_name] : '';
				$insertData['order_id'] = $order_id;
				$insertData['tag_type'] = 'form_tag';
				$insertData['tag'] = $form_tag;
				
				$this->db->insert('tbl_kanban_lead_tags',$insertData);
			}
			
			$program_name = $this->query_model->getProgramNameByFormPost($post_data);
			if(!empty($program_name)){
				
				$insertData = array();
				$insertData['lead_type'] = isset($leadTypes[$table_name]) ? $leadTypes[$table_name] : '';
				$insertData['order_id'] = $order_id;
				$insertData['tag_type'] = 'program_tag';
				$insertData['tag'] = $program_name;
				
				$this->db->insert('tbl_kanban_lead_tags',$insertData);
			}
			
			
			$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
		
			if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
				
				if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
					$lead_type = isset($leadTypes[$table_name]) ? $leadTypes[$table_name] : '';
					if($lead_type == "trial_offer_lead" || $lead_type == "birthday_party_lead"){
						$insertData = array();
						$insertData['lead_type'] = isset($leadTypes[$table_name]) ? $leadTypes[$table_name] : '';
						$insertData['order_id'] = $order_id;
						$insertData['tag_type'] = 'sms_tag';
						$insertData['tag'] = 'SMS';
						
						$this->db->insert('tbl_kanban_lead_tags',$insertData);
					}
					
				}
			}

		}
	}
	
public function getProgramNameByFormPost($data = array()){
		
		$program_name = '';
	
		if(isset($data['program']) && !empty($data['program'])){
			$program_detail = $this->query_model->getbyId("tblprogram", $data['program']);
			if(!empty($program_detail)){
				$program_name = $program_detail[0]->program;
				
			}
			
		}elseif(isset($data['program_id']) && !empty($data['program_id'])){
			$program_detail = $this->query_model->getbyId("tblprogram", $data['program_id']);
			
			if(!empty($program_detail)){
				$program_name = $program_detail[0]->program;
				
			}
			
		}elseif(isset($data['program_name']) && !empty($data['program_name'])){
			$program_name = $data['program_name'];
		}
		
		return $program_name;
}
	

public function getKanbanLeadTypeToOrderType($lead_type){
	$new_lead_type = '';
	if(!empty($lead_type)){
		
		if($lead_type == "email_opt_in" || $lead_type == "free_trial" || $lead_type == "paid_trial" || $lead_type == "upsell_trial"){
			$new_lead_type = 'trial_offer_lead';
			
		}elseif($lead_type == "birthday_parties" ){
			$new_lead_type = 'birthday_party_lead';
		}elseif($lead_type == "contact_us" ){
			$new_lead_type = 'contactus_lead';
		}elseif($lead_type == "dojocart" ){
			$new_lead_type = 'dojocart_lead';
		}
	}
	return $new_lead_type;
}

public function getOrderTagsByOrderId($lead_id,$lead_type,$tag_type = ''){
	
	$tagsArr = array();
	if(!empty($lead_id) && !empty($lead_type)){
		
		$this->db->select(array('id','tag'));
		if(!empty($tag_type)){
			$this->db->where('tag_type',$tag_type);
		}
		$this->db->where('order_id',$lead_id);
		$tags = $this->query_model->getBySpecific('tbl_kanban_lead_tags','lead_type',$lead_type);
		
		if(!empty($tags)){
			foreach($tags as $tag){
				$tagsArr[$tag->id] = $tag->tag;
			}
		}
	}
	
	return $tagsArr;
}

public function getKanbanLeadStatusById($kanban_status_id){
	
	if(!empty($kanban_status_id)){
		
		$kanban_status =  $this->query_model->getBySpecific('tbl_kanban_lead_status','id',$kanban_status_id);
		
		$kanban_status = !empty($kanban_status) ? $kanban_status[0] : array();
		return $kanban_status;
	}
}

public function getKanbanLeadComments($lead_id,$lead_type){
	
	if(!empty($lead_id) && !empty($lead_type)){
		
		$this->db->order_by('id','desc');
		$this->db->select(array('comment','id','created'));
		$this->db->where('lead_id',$lead_id);
		$comment_results =  $this->query_model->getBySpecific('tbl_kanban_lead_comments','lead_type',$lead_type);
		
		$comments = array();
		if(!empty($comment_results)){
			foreach($comment_results as $comment){
				$comments[$comment->id]['comment'] = $comment->comment;
				$comments[$comment->id]['created'] = $this->query_model->getTimeAgo($comment->created);
				$comments[$comment->id]['created_date'] = date('M d, Y  H:i:s', strtotime($comment->created));
			}
		}
		return $comments;
	}
}

public function getKanbanOrderSortNumber($kanban_status_id,$lead_type,$lead_id){
	
	$this->db->where('lead_type',$lead_type);
	$this->db->where('lead_id',$lead_id);
	$kanban_lead_sort_numbers = $this->query_model->getBySpecific('tbl_kanban_lead_sort_numbers','kanban_status_id',$kanban_status_id);
	
	$sort_number = !empty($kanban_lead_sort_numbers) ? $kanban_lead_sort_numbers[0]->sort_number : 0;
	
	return $sort_number;
}

public function createAndGetKanbanOrderSortNumber($kanban_status_id,$lead_type,$lead_id,$sort_type,$created = ''){
	
	if(!empty($kanban_status_id) && !empty($lead_type) && !empty($lead_id)){
		$is_new_record = 0;
		if(!empty($created) && $sort_type == "onload"){
			
			$created_month = date('m-Y',$created);
			$current_month = date('m-Y');
			
			$this->db->select(array('id','sort_type','created'));
			$this->db->order_by('created','desc');
			$this->db->limit(1);
			$last_sort_record = $this->query_model->getBySpecific('tbl_kanban_lead_sort_numbers','kanban_status_id',$kanban_status_id);
			if(!empty($last_sort_record)){
				if($last_sort_record[0]->created < $created){
					$is_new_record = 1;
					
					$this->db->select(array('sort_number'));
					$this->db->order_by('sort_number','asc');
					$this->db->limit(1);
					$last_sort_numbers = $this->query_model->getBySpecific('tbl_kanban_lead_sort_numbers','kanban_status_id',$kanban_status_id);
					
					$new_sort_number = !empty($last_sort_numbers) ? $last_sort_numbers[0]->sort_number - 1 : 10001;
				}
			}
		}
		
		//echo $is_new_record.'===>'.$new_sort_number; die;
	
		if($is_new_record == 0){
			
			$sort_order_type = ($sort_type == "drag") ? 'asc' : 'desc';
		
			$this->db->select(array('sort_number'));
			$this->db->order_by('sort_number',$sort_order_type);
			$this->db->limit(1);
			$last_sort_numbers = $this->query_model->getBySpecific('tbl_kanban_lead_sort_numbers','kanban_status_id',$kanban_status_id);
			
			if($sort_type == "drag"){
				$new_sort_number = !empty($last_sort_numbers) ? $last_sort_numbers[0]->sort_number - 1 : 10001;
			}else{
				$new_sort_number = !empty($last_sort_numbers) ? $last_sort_numbers[0]->sort_number + 1 : 10001;
			}
		}
		
		
		$insertData = array();
		$insertData['kanban_status_id'] = $kanban_status_id;
		$insertData['lead_type'] = $lead_type;
		$insertData['lead_id'] = $lead_id;
		$insertData['sort_number'] = $new_sort_number;
		$insertData['sort_type'] = $sort_type;
		if(!empty($created)){
			$insertData['created'] = $created;
			$insertData['lead_created'] = date('Y-m-d H:i',$created);
		}
		
		$this->db->insert('tbl_kanban_lead_sort_numbers',$insertData);
		
		return $new_sort_number;
	}
	
}

public function getKanbanStatusNameByID($kanban_status_id){
	
	$this->db->select('title');
	$kanban_status = $this->query_model->getBySpecific('tbl_kanban_lead_status','id',$kanban_status_id);
	
	return !empty($kanban_status) ? $kanban_status[0]->title : '';
}



public function sendEmailFromSparkpostApi($postData, $leadData = array()){
		
		$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
		$elasticEmailDetail =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
		
		$is_email_api_active = 0;
		if(!empty($sparkPostDetail) && $sparkPostDetail[0]->type == 1 ){
			$is_email_api_active = 1;
		}elseif(!empty($elasticEmailDetail) && $elasticEmailDetail[0]->type == 1 ){
			$is_email_api_active = 1;
		}
		
		$mail_payment_status = (isset($leadData['mail_payment_status']) && !empty($leadData['mail_payment_status'])) ? $leadData['mail_payment_status'] : '';
		$mail_type_payment = (isset($leadData['mail_type_payment']) && !empty($leadData['mail_type_payment'])) ? $leadData['mail_type_payment'] : '';
		
		if(!empty($mail_type_payment) && $mail_payment_status == "failed"){
			$is_email_api_active = 0;
		}
		
		
		if($is_email_api_active == 1 ){
			
			
			$formData = $this->query_model->setFormDataValueInFormat($postData);
			
			$page_url = isset($postData['page_url']) ? $postData['page_url'] : '';
		    
		    $page_url = $this->query_model->reconstruct_url($page_url);
		    
			$page_url = $this->query_model->getFormPageUrl($page_url,$postData);
			
			//$page_url = '/about-us/fort-collins';
			//echo $page_url; die;
			
			// getting form instance by page url 
			if(isset($postData['trial_offer_cat_id']) && !empty($postData['trial_offer_cat_id'])){
				$this->db->where("action_id",$postData['trial_offer_cat_id']);
			}
			
			$formInstance = $this->query_model->getbySpecific('tbl_form_instances', 'page_url', $page_url);
			
			if(!empty($formInstance)){
				// geeting form model id if not empty form instance
				$form_model_id = isset($formInstance[0]) ? $formInstance[0]->form_module_id : '';
				
				// getting form model detail by form model id
				$formModelDetail = $this->query_model->getbySpecific('tbl_form_modules', 'id', $form_model_id);
				//echo '<pre>formData'; print_r($formData);
				//echo '<pre>formModelDetail'; print_r($formModelDetail); die;
				if(!empty($formModelDetail)){
					$connectedTypesArr = !empty($formModelDetail[0]->connected_type) ? explode(', ',$formModelDetail[0]->connected_type) : '';
					//echo '<prE>formModelDetail'; print_r($formModelDetail); die;
					if(!empty($connectedTypesArr) && in_array('Email Autoresponder' , $connectedTypesArr)){
						
						$sparkpost_mail_flow_id = '';
						
						if($formModelDetail[0]->sparkpost_flow_type == "dynamic_flow_based_program_cat"){
							
							$program_id = (isset($formData['program_id']) && !empty($formData['program_id'])) ? $formData['program_id'] : '';
							if(!empty($program_id)){
								
								$this->db->select(array('id','program','category'));
								$program_detail = $this->query_model->getBySpecific('tblprogram','id',$program_id);
								
								if(!empty($program_detail)){
									
									$this->db->select(array('cat_id','cat_name','sparkpost_mail_flow_id'));
									$this->db->where('cat_type','programs');
									$program_cat = $this->query_model->getBySpecific('tblcategory','cat_id',$program_detail[0]->category);
									
									if(!empty($program_cat) && !empty($program_cat[0]->sparkpost_mail_flow_id)){
										$sparkpost_mail_flow_id = $program_cat[0]->sparkpost_mail_flow_id;
									}else{
										// program category has not selected sparkpost mail flow
									}
									
								}else{
									//prorgam not found by program id
								}
							}else{
								// program not found by program id
							}
							
						}else{
							$sparkpost_mail_flow_id = $formModelDetail[0]->sparkpost_mail_flow_id;
						}
						
						//echo 'sparkpost_mail_flow_id==>'.$sparkpost_mail_flow_id; die;
						$check_active_email_api = $this->query_model->checkActiveEmailApi();
						//echo '<pre>check_active_email_api'; print_r($check_active_email_api); die;
						$flow_table_name = (isset($check_active_email_api['flow_table_name']) && !empty($check_active_email_api['flow_table_name'])) ? $check_active_email_api['flow_table_name'] : '';
						
						$template_table_name = (isset($check_active_email_api['template_table_name']) && !empty($check_active_email_api['template_table_name'])) ? $check_active_email_api['template_table_name'] : '';
						
						if(!empty($sparkpost_mail_flow_id)){
							
							//$sparkpost_mail_flow = $this->query_model->getBySpecific('tbl_sparkpost_mail_flows','id',$formModelDetail[0]->sparkpost_mail_flow_id);
							
							$sparkpost_mail_flow = $this->query_model->getBySpecific($flow_table_name,'id',$sparkpost_mail_flow_id);
							
							if(!empty($sparkpost_mail_flow)){
								
				
								date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
								
								$selected_location_id = (isset($formData['selected_location_id']) && !empty($formData['selected_location_id'])) ? $formData['selected_location_id'] : 0;
								 
								$multi_elastic_result = $this->query_model->elasticEmailSingleOrMultiLocation($selected_location_id);
								
								
								$sparkPostUserArr = array();
								$sparkPostUserArr['name'] = (isset($formData['name']) && !empty($formData['name'])) ? $formData['name'] : '';
								$sparkPostUserArr['email'] =  (isset($formData['email']) && !empty($formData['email'])) ? $formData['email'] : '';
								$sparkPostUserArr['lead_type'] = (isset($leadData['lead_type']) && !empty($leadData['lead_type'])) ? $leadData['lead_type'] : '';
								$sparkPostUserArr['lead_id'] = (isset($leadData['lead_id']) && !empty($leadData['lead_id'])) ? $leadData['lead_id'] : '';
								$sparkPostUserArr['mail_flow_id'] = $sparkpost_mail_flow[0]->id;
								
								$mail_template_type = ($sparkPostUserArr['lead_type'] == "trial_forms") ? 'paid_trial_purchased' : 'day_1';
								
								if($mail_template_type == "day_1"){
									if(isset($_POST['trial_offer_cat_id']) && !empty($_POST['trial_offer_cat_id'])){
										if(isset($_POST['trial_id']) && !empty($_POST['trial_id'])){
											if(isset($formData['trial_type']) && $formData['trial_type'] == "Free"){
												$mail_template_type = 'free_trial_purchased';
											}
										}
									}
								}
								
								//echo $mail_template_type; die;
								$sparkPostUserArr['mail_template_type'] = $mail_template_type;
								$sparkPostUserArr['email_flows_status'] = 'pending';
								$sparkPostUserArr['created'] = date('Y-m-d H:i:s');
								$sparkPostUserArr['last_updated_date'] = date('Y-m-d H:i:s');
								
								$sparkPostUserArr['email_api'] = $check_active_email_api['active_api'];
								if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
									$sparkPostUserArr['location_id'] = $multi_elastic_result['location_id'];
								}else{
									$sparkPostUserArr['location_id'] = 0;
								}
								//echo '<pre>sparkPostUserArr'; print_r($sparkPostUserArr); die;
								
								if(!empty($sparkPostUserArr['email']) && !empty($sparkpost_mail_flow[0]->id)){
									
									
									$this->db->select(array('id','name','email','mail_template_type','email_flows_status','is_stop_mail'));
									$this->db->where('mail_flow_id',$sparkpost_mail_flow[0]->id);
									$this->db->where('email_api',$check_active_email_api['active_api']);
									$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$sparkPostUserArr['email']);
									
									if(!empty($sparkpost_user_detail) && $multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
										
										$updateUserData = array();
										$updateUserData['location_id'] = $multi_elastic_result['location_id'];
										$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_detail[0]->id, $updateUserData);
										
										$this->db->select(array('id','name','email','mail_template_type','email_flows_status','is_stop_mail'));
										$this->db->where('mail_flow_id',$sparkpost_mail_flow[0]->id);
										$this->db->where('email_api',$check_active_email_api['active_api']);
										$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$sparkPostUserArr['email']);
									}
									
									if(empty($sparkpost_user_detail)){
										
										$this->query_model->insertData('tbl_sparkpost_mail_users',$sparkPostUserArr);
										$sparkpost_user_id = $this->db->insert_id();
										
										$user_type = "add";
										
										$this->db->select(array('id','name','email'));
										$this->db->where('mail_flow_id',$sparkpost_mail_flow[0]->id);
										$this->db->where('email_api',$check_active_email_api['active_api']);
										$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$sparkPostUserArr['email']);
									}else{
										//echo '<pre>sparkpost_user_detail'; print_r($sparkpost_user_detail); die;
										if($mail_template_type != "paid_trial_purchased" && $mail_template_type != "free_trial_purchased" ){
											
											if($sparkpost_user_detail[0]->email_flows_status == "all_sent" && $sparkpost_user_detail[0]->is_stop_mail == 1){
												$updateSparkpostUserData = array();
												$updateSparkpostUserData['mail_template_type'] = $mail_template_type;
												$updateSparkpostUserData['email_flows_status'] = 'pending';
												$updateSparkpostUserData['is_stop_mail'] = 0;
												$updateSparkpostUserData['lead_type'] = $sparkPostUserArr['lead_type'];
												$updateSparkpostUserData['lead_id'] = $sparkPostUserArr['lead_id'];
												$updateSparkpostUserData['created'] = date('Y-m-d H:i:s');
												$updateSparkpostUserData['last_updated_date'] = date('Y-m-d H:i:s');
												$updateSparkpostUserData['email_api'] = $check_active_email_api['active_api'];
												if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
													$updateSparkpostUserData['location_id'] = $multi_elastic_result['location_id'];
												}else{
													$updateSparkpostUserData['location_id'] = 0;
												}
												//echo '<pre>updateSparkpostUserData'; print_r($updateSparkpostUserData); die;
												$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_detail[0]->id, $updateSparkpostUserData);
											}else{
												
												if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
													$updateSparkpostUserData['location_id'] = $multi_elastic_result['location_id'];
												}else{
													$updateSparkpostUserData['location_id'] = 0;
												}
												$updateSparkpostUserData['last_updated_date'] = date('Y-m-d H:i:s');
												$updateSparkpostUserData['email_api'] = $check_active_email_api['active_api'];
												$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_detail[0]->id, $updateSparkpostUserData);
											}
											
										}
										
										
										$sparkpost_user_id = $sparkpost_user_detail[0]->id;
										$user_type = "edit"; 
									}
									
									if(!empty($sparkpost_user_id)){
										
										$this->db->where('status',1);
										$this->db->where('template_type',$mail_template_type);
										$sparkpost_mail_template = $this->query_model->getBySpecific($template_table_name,'mail_flow_id',$sparkpost_mail_flow[0]->id);
										
										if(!empty($sparkpost_mail_template)){
											//echo '<prE>sparkpost_mail_template'; print_r($sparkpost_mail_template); die;
											//$mail_subject = $this->query_model->replaceAutoResponderVaribles($sparkpost_mail_template[0]->subject, $formData, '');
											
											//$mail_template = $this->query_model->replaceAutoResponderVaribles($sparkpost_mail_template[0]->description, $formData, '');
											
											$mail_subject = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->subject);
											
											$mail_template = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->description);
											
											$requestData = array(
																	'recipient_name' => $sparkPostUserArr['name'],
																	'recipient_email' => $sparkPostUserArr['email'],
																	'subject' => $mail_subject,
																	'mail_template' => $mail_template,
																	'mail_template_id' => $sparkpost_mail_template[0]->template_id,
																	'template_id' => $sparkpost_mail_template[0]->id,
																	'sparkpost_user_id' => $sparkpost_user_id,
																	);
												
											//echo '<pre>requestData'; print_r($requestData); die;	
												
											if($check_active_email_api['active_api'] == "elastic_mail"){
												
												$this->load->model("elastic_mail_model");
												
												$request_result = $this->elastic_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
											}else{
												$this->load->model("sparkpost_mail_model");
												
												$request_result = $this->sparkpost_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
											}
											
											
											
											if(isset($request_result['response']) && $request_result['response'] == 1){
												
												if(isset($request_result['email_id']) && !empty($request_result['email_id'])){
													$insertData = array();
													$insertData['user_id'] = $sparkpost_user_id;
													$insertData['sent_email_id'] = $request_result['email_id'];
													$insertData['transaction_id'] = isset($request_result['transaction_id']) ? $request_result['transaction_id'] : '';
													$insertData['is_rejected_email'] = isset($request_result['is_rejected_email']) ? $request_result['is_rejected_email'] : 0;
													$insertData['is_accepted_email'] = isset($request_result['is_accepted_email']) ? $request_result['is_accepted_email'] : 1;
													$insertData['mail_flow_id'] = $sparkpost_mail_flow[0]->id;
													$insertData['mail_template_type'] = $mail_template_type;
													$insertData['created'] = date('Y-m-d H:i:s');
													//echo '<pre>insertData'; print_r($insertData); die;
													$this->query_model->insertData('tbl_sparkpost_sent_mails', $insertData);
												}
											}
										//echo '<pre>request_result'; print_r($request_result); die;	
											//$mail_template_type = "paid_trial_purchased";
											if($mail_template_type == "paid_trial_purchased" || $mail_template_type == "free_trial_purchased"){
												$updateData = array();
												$updateData['mail_template_type']  = $mail_template_type;
												$updateData['email_flows_status']  = 'all_sent';
												$updateData['is_stop_mail']  = 1;
												$updateData['lead_type'] = $sparkPostUserArr['lead_type'];
												$updateData['lead_id'] = $sparkPostUserArr['lead_id'];
												$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_id, $updateData);
											}
											
											//echo '<pre>insertData'; print_r($insertData); die;
										}
										
										
									}
								}
							}
							
							
						}else{
							//die('program category not connected to sparkpost flow');
						}
					}
					
				}
			}
			
			
		}
	}
	
	


public function replaceSparkpostEmailVaribles($data, $nylas_event_id = '',$participant_email = ''){
	
	
	$nylas_event_title = '';
	$nylas_event_location = '';
	$nylas_event_start_time = '';
	$nylas_event_end_time = '';
	$nylas_event_timezone = '';
	$nylas_event_owner_name = '';
	$nylas_event_owner_email = '';
	$nylas_event_participant_name = '';
	$nylas_event_participant_email = '';
	$nylas_event_cancel_url = '';
	$nylas_event_reschedule_url = '';
	$nylas_event_site_logo = '';
	$nylas_add_calendar_button = '';
	$nylas_cancel_reason = '';
	
	$this->db->select('sitelogo');
	$site_logo = $this->query_model->getByTable('tblsite');
	
	$nylas_event_site_logo = '<img src="'.base_url().$site_logo[0]->sitelogo.'" style="width: 100px;">';
	
	if(!empty($nylas_event_id)){
		if(!empty($participant_email)){
			$this->db->where('participant_email',$participant_email);
		}
		$eventDetail = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$nylas_event_id);
		//echo '<pre>eventDetail'; print_r($eventDetail); die;
			if(!empty($eventDetail)){
				
				$eventDetail = $eventDetail[0];
				
				$this->db->select(array('email'));
				$site_setting = $this->getbyTable("tblsite");
				
				$this->db->select(array('meta_school_owner_name'));
				$metavariable = $this->getbyTable("tblmetavariable");
			
				$this->db->select(array('school_owner_name'));
				$nylas_api_detail = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
				
				$appointment_calendar_api = $this->query_model->appointment_calendar_api();
				if($appointment_calendar_api['type'] == 1 && $appointment_calendar_api['calendar_api'] == "dojo_calendar"){
					
					$this->db->select(array('title','timezone','location','location_id'));
					$scheduler_detail = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','id',$eventDetail->schedular_id);
					//$nylas_event_title = !empty($scheduler_detail) ? $scheduler_detail[0]->title : '';
					
					$nylas_event_owner_name = !empty($metavariable) ? $metavariable[0]->meta_school_owner_name : '';
					$nylas_event_timezone = !empty($scheduler_detail) ? $scheduler_detail[0]->timezone : $this->query_model->getCurrentDateTimeZone();
					
				}else{
					//$nylas_event_title = $eventDetail->event_title;
					$nylas_event_owner_name = !empty($nylas_api_detail) ? $nylas_api_detail[0]->school_owner_name : '';
					$nylas_event_timezone = $this->query_model->getCurrentDateTimeZone();
				}
			
				
				$nylas_event_location = $eventDetail->event_location;
				$nylas_event_start_time = date('l M. jS, h:i a',strtotime($eventDetail->start_time));
				$nylas_event_end_time = date('l M. jS, h:i a',strtotime($eventDetail->end_time));
				
				
				$nylas_event_owner_email = $site_setting[0]->email;
				
				$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($eventDetail->location_id);
				if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
					
					$this->db->select(array('id','nylas_calendar_school_owner_name','email'));
					$contact_detail = $this->query_model->getBySpecific('tblcontact','id',$multi_nylas_result['location_id']);
					
					$nylas_event_owner_name = !empty($contact_detail) ? $contact_detail[0]->nylas_calendar_school_owner_name : $nylas_event_owner_name;
					
					$nylas_event_owner_email = !empty($contact_detail) ? $contact_detail[0]->email : $nylas_api_detail[0]->email;
					
				}
				
				$nylas_event_title = $eventDetail->event_title;
				$nylas_cancel_reason =  $eventDetail->cancel_reason;
				//$nylas_event_owner_email = $eventDetail->event_owner_email;
				$nylas_event_participant_name = $eventDetail->participant_name;
				$nylas_event_participant_email = $eventDetail->participant_email;
				$newurl = base_url().'calendar/';
				$nylas_domain_url = 'https://schedule.nylas.com/';
				$nylas_event_cancel_url = !empty($eventDetail->event_cancel_url) ? '<a href="'.str_replace($nylas_domain_url,$newurl,$eventDetail->event_cancel_url).'">Cancel</a>' : '';
				$nylas_event_reschedule_url = !empty($eventDetail->event_reschedule_url) ? '<a href="'.str_replace($nylas_domain_url,$newurl,$eventDetail->event_reschedule_url).'">Reschedule</a>' : '';
				
				
				//$nylas_event_site_logo = '<img src="https://dojoonlinemarketing.com/upload/ATA-logo1.png" style="width: 100px;">';
				
				
				if($appointment_calendar_api['type'] == 1 && $appointment_calendar_api['calendar_api'] == "dojo_calendar"){
					
					$scheduler_title = !empty($scheduler_detail) ? $scheduler_detail[0]->title : '';
					$scheduler_location = !empty($scheduler_detail) ? $scheduler_detail[0]->location : '';
					$scheduler_timezone = !empty($scheduler_detail) ? $scheduler_detail[0]->timezone : '';
					$start_time = $eventDetail->start_time;
					$end_time = $eventDetail->end_time;
					$participant_name = $eventDetail->participant_name;
					$participant_email = $eventDetail->participant_email;
					$event_description = $scheduler_title.' <br/>Date and Time - '.date('M d, Y h:i A',strtotime($start_time)).' to '.date('h:i A',strtotime($end_time)).'<br/>Venue - '.$scheduler_location.'<br/>';
					
					$start_time_format_google = date('Ymd',strtotime($start_time)).'T'.date('His',strtotime($start_time));
					$end_time_format_google = date('Ymd',strtotime($end_time)).'T'.date('His',strtotime($end_time));
					
					$start_time_format_outlook = date('Y-m-d',strtotime($start_time)).'T'.date('H:i:s',strtotime($start_time));
					$end_time_format_outlook = date('Y-m-d',strtotime($end_time)).'T'.date('H:i:s',strtotime($end_time));
					
					$ics_file_path = base_url().'upload/nylas_event_ics_files/'.$eventDetail->event_id.'/invite.ics';
					
					$nylas_add_calendar_button .= '<a rel="noopener" target="_blank" href="https://calendar.google.com/calendar/render?action=TEMPLATE&ctz='.$scheduler_timezone.'&dates='.$start_time_format_google.'/'.$end_time_format_google.'&details='.$event_description.'&location='.$scheduler_location.'&text='.$scheduler_title.'" class="cta btn-yellow" style="background-color: #de1f26;font-size: 12px;font-family: Helvetica,Arial,sans-serif;font-weight: bold;text-decoration: none;padding: 0px 4px;color: #fff;border-radius: 3px;display: inline-block;margin-right: 10px;mso-padding-alt:0; box-shadow:0 3px 6px rgba(0,0,0,.2);"><span style="mso-text-raise:15pt;">Add to Google Calendar</span></a>';
					
					    
					
					$nylas_add_calendar_button .= '<a rel="noopener" target="_blank" href="https://outlook.office.com/calendar/0/deeplink/compose?body='.$event_description.'&enddt='.$end_time_format_outlook.'&location='.$scheduler_location.'&path=%2Fcalendar%2Faction%2Fcompose&rru=addevent&startdt='.$start_time_format_outlook.'&subject='.$scheduler_title.'" class="cta btn-yellow" style="background-color: #de1f26;font-size: 12px;font-family: Helvetica,Arial,sans-serif;font-weight: bold;text-decoration: none;padding: 0px 4px;color: #fff;border-radius: 3px;display: inline-block;margin-right: 10px; mso-padding-alt:0; box-shadow:0 3px 6px rgba(0,0,0,.2);"><span style="mso-text-raise:15pt;">Add to Outlook Calendar</span></a>';
					
					$nylas_add_calendar_button .= '<a rel="noopener" target="_blank" href="'.$ics_file_path.'" class="cta btn-yellow" style="background-color: #de1f26;font-size: 12px;font-family: Helvetica,Arial,sans-serif;font-weight: bold;text-decoration: none;padding: 0px 4px;color: #fff;border-radius: 3px;display: inline-block;margin-right: 10px; mso-padding-alt:0; box-shadow:0 3px 6px rgba(0,0,0,.2);"><span style="mso-text-raise:15pt;">Add to Apple/Download ics File</span></a>';
					
					
				}
				
				
			}
		
	}
	
	
	
			$metaVaribles = $this->getbyId('tblmetavariable',1);
			$meta_varibles = $metaVaribles[0];
			
			$this->db->select('id');
			$this->db->where("published", 1);
			$allLocations = $this->getbyTable("tblcontact");
			$allLocations = count($allLocations);
			
			$this->db->select(array('fb','email'));
			$site_setting = $this->getbyTable("tblsite");
			$school_facebook_url = $site_setting[0]->fb;
			$school_email_address = $site_setting[0]->email;
			
			$site_url = !empty($meta_varibles->url) ? rtrim($meta_varibles->url,'/') : '';
			
			$site_currency_type = $this->query_model->getSiteCurrencyType();
			
			$content = '';
			
			if(!empty($data)){
				$content = str_replace(
							array('#SCHOOL_NAME', '#SCHOOL_OWNER_NAME','#SCHOOL_EMAIL', '#SCHOOL_PHONE_NUMBER', '#SCHOOL_MASTER_INSTRUCTOR', '#SCHOOL_URL', '#SCHOOL_STREET', '#SCHOOL_SUITE', '#SCHOOL_ZIP','#SCHOOL_CITY','#SCHOOL_STATE', '#SCHOOL_COUNTY','#EVENT_TITLE','#EVENT_OWNER_NAME','#EVENT_LOCATION','#EVENT_PARTICIPANT_NAME','#EVENT_PARTICIPANT_EMAIL','#EVENT_START_TIME','#EVENT_END_TIME','#EVENT_CANCEL_URL','#EVENT_RESCHEDULE_URL','#EVENT_TIMEZONE','#SITE_LOGO','#EVENT_OWNER_EMAIL','#SCHOOL_FACEBOOK_URL','#URL_SCHOOL','#ADD_CALENDAR_BUTTON','#BOOKING_CANCEL_REASON'),

							array($meta_varibles->meta_school_name,$meta_varibles->meta_school_owner_name,$school_email_address,$meta_varibles->phone,$meta_varibles->main_instructor,$site_url,$meta_varibles->street,$meta_varibles->suite,$meta_varibles->zip,$meta_varibles->meta_city,$meta_varibles->meta_state,$meta_varibles->meta_county,$nylas_event_title,$nylas_event_owner_name,$nylas_event_location,$nylas_event_participant_name,$nylas_event_participant_email,$nylas_event_start_time,$nylas_event_end_time,$nylas_event_cancel_url,$nylas_event_reschedule_url,$nylas_event_timezone,$nylas_event_site_logo,$nylas_event_owner_email,$school_facebook_url,$site_url,$nylas_add_calendar_button,$nylas_cancel_reason), 
							$data
							);
			}
			
			$content = htmlspecialchars_decode($content);
			
			return $content;
	}

	
public function	isAdminUserLoggedIn(){
	$result = 1;
	if (!$this->session->userdata('is_logged_in')){
		$result = 0;
	}
	
	return $result;
}

public function setRedirectUrlAfterAdminLogin($admin_redirct_url = ''){
	if(!empty($admin_redirct_url)){
		
		$adminRedirctUrl = array('admin_after_login_redirct_url' => $admin_redirct_url);
		$this->session->set_userdata($adminRedirctUrl);
	}
}


public function getTotalWebsiteOptinLeads($start_date,$end_date,$result_type,$search_query = array()){
	
	
	$website_leads = array();
	$website_leads['leads']['email_opt_in_leads'] = array();
	$website_leads['leads']['free_trial_leads'] = array();
	$website_leads['leads']['paid_trial_leads'] = array();
	$website_leads['leads']['upsell_trial_leads'] = array();
	$website_leads['leads']['birthday_parties_leads'] = array();
	$website_leads['leads']['dojocart_leads'] = array();
	$website_leads['leads']['contact_us_leads'] = array();
	//echo $start_date.'===>'.$end_date; die;
	$where = '';
	$where = 'is_delete = 0 and ';
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') <= '".$end_date."'  ";
	$where .= 'and offer_type IS NULL ';
	//$where .= 'and kanban_status_id != 5 and kanban_status_id != 6 ';
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,last_order_id,offer_type,trans_status,is_unique_trial,trial_id,created,is_delete,kanban_status_id,page_url from tblorders order by id desc) as orders where ".$where);
	$website_leads['leads']['email_opt_in_leads'] = $query->result();
	
	$where = '';
	$where = 'is_delete = 0 and ';
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') <= '".$end_date."'  ";
	$where .= 'and offer_type = "Free"  and last_order_id = 0';
	//$where .= 'and kanban_status_id != 5 and kanban_status_id != 6 ';
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,last_order_id,offer_type,trans_status,is_unique_trial,trial_id,created,is_delete,kanban_status_id,page_url from tblorders order by id desc) as orders where ".$where);
	$website_leads['leads']['free_trial_leads'] = $query->result();
	
	
	$where = '';
	$where = 'is_delete = 0 and ';
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') <= '".$end_date."'  ";
	$where .= 'and offer_type = "Paid"  and last_order_id = 0';
	//$where .= 'and kanban_status_id != 5 and kanban_status_id != 6 ';
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,last_order_id,offer_type,trans_status,is_unique_trial,trial_id,created,is_delete,kanban_status_id,page_url from tblorders order by id desc) as orders where ".$where);
	$website_leads['leads']['paid_trial_leads'] = $query->result();
	
	$where = '';
	$where = 'is_delete = 0 and ';
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') <= '".$end_date."'  ";
	$where .= 'and last_order_id > 0';
	//$where .= 'and kanban_status_id != 5 and kanban_status_id != 6 ';
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,last_order_id,offer_type,trans_status,is_unique_trial,trial_id,created,is_delete,kanban_status_id,page_url from tblorders order by id desc) as orders where ".$where);
	$website_leads['leads']['upsell_trial_leads'] = $query->result();
	
	$where = '';
	$where .= 'is_delete = 0 and ';
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') <= '".$end_date."'  ";
	//$where .= 'and kanban_status_id != 5 and kanban_status_id != 6 ';
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,party_date,guests,date_added,is_delete,kanban_status_id,program_id from tblbirthdayparty order by id desc) as orders where ".$where);
	$website_leads['leads']['birthday_parties_leads'] = $query->result();
	
	$where = '';
	$where = 'is_delete = 0 and ';
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') <= '".$end_date."'  ";
	//$where .= 'and kanban_status_id != 5 and kanban_status_id != 6 ';
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location,product_id,offer_type,amount,trans_status,created,updated_at,is_delete,kanban_status_id from tbl_dojocart_orders order by id desc) as orders where ".$where);
	$website_leads['leads']['dojocart_leads'] = $query->result();
	
	
	$where = '';
	$where = 'is_delete = 0 and ';
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') <= '".$end_date."'  ";
	//$where .= 'and kanban_status_id != 5 and kanban_status_id != 6 ';
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,school,date_added,updated_at,is_delete,kanban_status_id from tblcontactusleads order by id desc) as orders where ".$where);
	$website_leads['leads']['contact_us_leads'] = $query->result();
	    
	    $result = array();
	    $result['leads'] = array();
		$result['filterd_leads'] = array();
		$result['custom_filterd_leads'] = array();
		if(isset($website_leads['leads']) && !empty($website_leads['leads'])){
			
			foreach($website_leads['leads'] as $key=> $lead_data){
				$a = 0;
				if(!empty($lead_data)){
					foreach($lead_data as  $lead){
						$lead_type = str_replace('_leads','',$key);
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$created = $lead->date_added;
						}else{
							$created = $lead->created;
						}
						
						$unique_id = $lead->id.'_'.$lead->kanban_status_id.'_'.$lead_type;
						
						$user_email = strtolower(strtoupper($lead->email));
						$lead->email = $user_email;
						
						$result['filterd_leads'][$lead->email][$unique_id] = $lead;
						$result['filterd_leads'][$lead->email][$unique_id]->lead_type = $lead_type;
						
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$result['filterd_leads'][$lead->email][$unique_id]->created = $lead->date_added;
							$result['filterd_leads'][$lead->email][$unique_id]->offer_type = "";
							$result['filterd_leads'][$lead->email][$unique_id]->trans_status = "";
							if($lead_type == "contact_us"){
								if(!empty($lead->school)){
									$this->db->select(array('id','name'));
									$locationDetail = $this->query_model->getBySpecific('tblcontact','name',$lead->school);
									if(!empty($locationDetail)){
										$result['filterd_leads'][$lead->email][$unique_id]->location_id = $locationDetail[0]->id;
									}
								}
								
							}
						}elseif($lead_type == "dojocart"){
							$result['filterd_leads'][$lead->email][$unique_id]->location_id = $lead->location;
						}
						
						$result['custom_filterd_leads'][$lead->email][$unique_id]['created'] = $created;
						$result['custom_filterd_leads'][$lead->email][$unique_id]['email'] = $lead->email;
						$result['custom_filterd_leads'][$lead->email][$unique_id]['unique_id'] = $unique_id;
					$a++;
					}
				}
				
			}
		}
		
		$orderLeadsSortEmail = array();
		$result['all_leads'] = array();
		$data['latest_leads'] = array();
		$data['total_unique_leads'] = 0;
		
		
		if(isset($result['custom_filterd_leads']) && !empty($result['custom_filterd_leads'])){
			foreach($result['custom_filterd_leads'] as $lead_data){
				
				$last_date = '';
				foreach($lead_data as $key => $lead){
					if(strtotime($lead['created']) > $last_date){
						$last_date = strtotime($lead['created']);
						$orderLeadsSortEmail[$lead['email']] = $lead;
					}
				}
				//echo '<prE>'; print_r($orderLeadsSortEmail); die;
			}
			
			//ksort($orderLeadsSortEmail);
			
			if(!empty($orderLeadsSortEmail)){
				foreach($orderLeadsSortEmail as $email => $newlead_data){
					$lead = array();
					$lead = isset($result['filterd_leads'][$newlead_data['email']][$newlead_data['unique_id']]) ? $result['filterd_leads'][$newlead_data['email']][$newlead_data['unique_id']] : '';
					
					if(!empty($lead)){
						$created_date = strtotime($lead->created);
						$result['all_leads'][$created_date] = $lead;
					}
					
				}
			}
			
			krsort($result['all_leads']);
			
			$data['total_unique_leads'] = count($result['all_leads']);
			
			if($result_type == "total_count_with_record"){
				$data['latest_leads'] = $result['all_leads'];
			}
			
		}
	
	
	
	/*$leads = array();
	$filterd_leads = array();
	$custom_filterd_leads = array();
		if(isset($website_leads) && !empty($website_leads)){
			
			foreach($website_leads as $key=> $lead_data){
				$a = 0;
				if(!empty($lead_data)){
					foreach($lead_data as  $lead){
						$lead_type = str_replace('_leads','',$key);
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$created = $lead->date_added;
						}else{
							$created = $lead->created;
						}
						
						$unique_id = $lead->id.'_'.$lead->kanban_status_id.'_'.$lead_type;
						
						$filterd_leads[$lead->email][$unique_id] = $lead;
						$filterd_leads[$lead->email][$unique_id]->lead_type = $lead_type;
						
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$filterd_leads[$lead->email][$unique_id]->created = $lead->date_added;
							$filterd_leads[$lead->email][$unique_id]->offer_type = "";
							$filterd_leads[$lead->email][$unique_id]->trans_status = "";
							if($lead_type == "contact_us"){
								if(!empty($lead->school)){
									$this->db->select(array('id','name'));
									$locationDetail = $this->query_model->getBySpecific('tblcontact','name',$lead->school);
									if(!empty($locationDetail)){
										$filterd_leads[$lead->email][$unique_id]->location_id = $locationDetail[0]->id;
									}
								}
								
							}
						}elseif($lead_type == "dojocart"){
							$filterd_leads[$lead->email][$unique_id]->location_id = $lead->location;
						}
						
						$custom_filterd_leads[$lead->email][$unique_id]['created'] = $created;
						$custom_filterd_leads[$lead->email][$unique_id]['email'] = $lead->email;
						$custom_filterd_leads[$lead->email][$unique_id]['unique_id'] = $unique_id;
					$a++;
					}
				}
				
			}
		}
		
		
		$orderLeadsSortEmail = array();
		$all_leads = array();
		$data['latest_leads'] = array();
		$data['total_unique_leads'] = 0;
		
		
		if(isset($custom_filterd_leads) && !empty($custom_filterd_leads)){
			foreach($custom_filterd_leads as $lead_data){
				
				$last_date = '';
				foreach($lead_data as $key => $lead){
					if(strtotime($lead['created']) > $last_date){
						$last_date = strtotime($lead['created']);
						$orderLeadsSortEmail[$lead['email']] = $lead;
					}
				}
				//echo '<prE>'; print_r($orderLeadsSortEmail); die;
			}
			
			//ksort($orderLeadsSortEmail);
			
			if(!empty($orderLeadsSortEmail)){
				foreach($orderLeadsSortEmail as $email => $newlead_data){
					$lead = array();
					$lead = isset($filterd_leads[$newlead_data['email']][$newlead_data['unique_id']]) ? $filterd_leads[$newlead_data['email']][$newlead_data['unique_id']] : '';
					
					if(!empty($lead)){
						$created_date = strtotime($lead->created);
						$all_leads[$created_date] = $lead;
					}
					
				}
			}
			
			krsort($all_leads);
			
			$data['total_unique_leads'] = count($all_leads);
			//$data['latest_leads'] = array_slice($all_leads, 0, 5);
			
			if($result_type == "total_count_with_record"){
				$data['latest_leads'] = $all_leads;
			}
			
		}*/
		
	
	return $data;
}

public function getVideoThumbnilImage($video_data){
	$cover_image = base_url().'assets_admin/img/no-image.png';
	//echo '<pre>video_data'; print_r($video_data); die;
	if(!empty($video_data)){
		
		if($video_data['video_img_type'] == "upload_image"){
			if(!empty($video_data['custom_video_thumbnail'])){
				$cover_image = base_url().'upload/class_schedule/'.$video_data['custom_video_thumbnail'];
			}
		}else{
			$v_id=trim($video_data['video_id']);
			if($video_data['video_type']=='youtube'){
				//$cover_image="http://img.youtube.com/vi/".$v_id."/0.jpg";
				if(isset($video_data['image_size'])){
					$cover_image="http://img.youtube.com/vi/".$v_id."/".$video_data['image_size'].".jpg";
				}else{
					$cover_image="http://img.youtube.com/vi/".$v_id."/0.jpg";
				}
					
			}elseif($video_data['video_type'] =='vimeo'){
				$cover_image = $this->query_model->getViemoVideoImage($v_id);
			}
		}
	}
	//echo $cover_image; die;
	return $cover_image;
}



	
	public function getAllPagesListForSmsFlows($form_type_id){
				
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		
		$allLocations = $this->query_model->getbyTable("tblcontact");
		
		$mainLocation = $this->query_model->getMainLocation("tblcontact");
		
		$about_slug = $this->query_model->getbySpecific('tblmeta', 'id', 21);
		$about_slug = $about_slug[0];
		
		$contact_slug = $this->query_model->getbySpecific('tblmeta', 'id', 38);
		$contact_slug = $contact_slug[0];
		
		$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
		$program_slug = $program_slug[0];
		
		$start_trial_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$start_trial_slug = $start_trial_slug[0];
                
        $events_slug = $this->query_model->getbySpecific('tblmeta', 'id', 27);
		$events_slug = $events_slug[0];
                
        $student_section_slug = $this->query_model->getbySpecific('tblmeta', 'id', 47);
		$student_section_slug = $student_section_slug[0];
		
		$trial_offer_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$trial_offer_slug = $trial_offer_slug[0];
		
		$school_slug = $this->query_model->getbySpecific('tblmeta', 'id', 51);
		$school_slug = $school_slug[0];
		
		$multiSchool = $this->query_model->getbyTable("tblconfigcalendar");
		$multiSchool = isset($multiSchool[11]) ? $multiSchool[11]->field_value : 0;
		
		$this->db->where("main_location", 0);
		$allSchoolContacts = $this->query_model->getbyTable("tblcontact");
		
		$multi_about_us = $this->query_model->multi_about_us();
				
				
		//echo '<pre>'; print_r($trial_offer_slug); die;
		$pages = array();
		
		$add_url = '/';
		
		// trial form 
		if($form_type_id == 1){
				
				$pages[$add_url] = 'Home';
                
				if($multiLocation[0]->field_value == 1 && $multiSchool == 0 && $multi_about_us == 1){
					foreach($allLocations as $allLocation){
							$about_url = $about_slug->slug.'/'.$allLocation->slug;
							$pages[$add_url.$about_url] = $about_slug->page_label.'- '.$allLocation->name;
						}
				} else{
						$about_url = $about_slug->slug.'/'.strtolower(str_replace(' ','-',$mainLocation[0]->city));
						$pages[$add_url.$about_url] = $about_slug->page_label;
				}
				
				if($multiLocation[0]->field_value == 1){
					if($multiSchool == 1){
					
						foreach($allSchoolContacts as $allLocation){
							$school_url = $school_slug->slug.'/'.$allLocation->slug;
							$pages[$add_url.$school_url] = $school_slug->page_label.'- '.$allLocation->name;
						}
					}
				}
				
				$pages[$add_url.$start_trial_slug->slug] = 'Opt-in form trial offer page';
				//$pages['all_free_trial_forms'] = 'All Free Trial Forms';
				
				/*$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
				$isUniqueSpecialOffer = $this->query_model->isUniqueSpecialOffer();
				$this->db->order_by('pos', 'asc');
				$this->db->where("published", 1);
				if($isUniqueSpecialOffer == 1){
					$this->db->where("type", "trial_offer");
				}
				$trial_categories = $this->query_model->getbyTable("$tbl_onlinespecial_categories");
				if(!empty($trial_categories)){
					foreach($trial_categories as $trial_category){
						$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
						$this->db->order_by('pos', 'asc');
						$this->db->where("display_trial", 1);
						$trial_offers = $this->query_model->getBySpecific("$tblspecialoffer",'cat_id',$trial_category->id);
						
						//echo '<pre>trial_offers'; print_r($trial_offers); die;
						if(!empty($trial_offers)){
							foreach($trial_offers as $trial_offer){
								if($trial_offer->trial == 0){
									$free_trial_page_url = 'starttrial/buyspecial~'.$trial_category->id.'~'.$trial_offer->id;
									$pages[$add_url.$free_trial_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') FREE';
								}
							}
						}
						
						
						
						
					}
					
					
				}*/
				
				//echo '<pre>pages'; print_r($pages); die;
		}
		// program form
		elseif($form_type_id == 2){
			
			$program_nav = $this->query_model->getCategory("programs");
			if(!empty($program_nav)){
				$col = 1;
					foreach($program_nav as $nav_item_prog){
					$this->db->where('published',1);
					$query_subcat=$this->db->query("select `id` from tblprogram where category=".$nav_item_prog->cat_id."");
									$query_subcat=$query_subcat->result();
									
									$cat_name=str_replace(" ",'-',trim($nav_item_prog->cat_name));
									
									
									$published = 1;
									$query_sub = $this->query_model->getbySpecificRecord("tblprogram", "category", $nav_item_prog->cat_id,$published);
									
									if(isset($query_sub) && !empty($query_sub)) {
									$category_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug;
									$pages[$add_url.$category_url] = '<b>'.$nav_item_prog->cat_name.' - <span class="form-module-span-text">Main Cateogry </span></b>';
									
									foreach($query_sub as $subnav_item_prog){						
											$subcat_name=str_replace(" ",'-',trim($subnav_item_prog->program)); 
											
											  
													$program_page_url = $program_slug->slug.'/'.$nav_item_prog->cat_slug.'/'.$subnav_item_prog->program_slug;
													$pages[$add_url.$program_page_url] = $subnav_item_prog->buttonName;
											 }
											 
									}
							$col++; 
						}
		
					}
					
					//echo '<pre>pages'; print_r($pages); die;
		
		}
		
		return $pages;
		
	}
	
public function checkTwilioApiIsActive(){
	$result = 0;
	$this->db->select(array('type'));
	$twilioChatApi = $this->query_model->getBySpecific('tbl_twilio_chat_api','id',1);
	
	if(!empty($twilioChatApi)){
		if($twilioChatApi[0]->type == 1){
			$result = 1;
		}
	}
	
	return $result;
}

	
public function checkSparkpostApiIsActive(){
	$result = 0;
	$this->db->select(array('type'));
	$sparkpostMailApi = $this->query_model->getBySpecific('tbl_sparkpost_mail','id',1);
	
	if(!empty($sparkpostMailApi)){
		if($sparkpostMailApi[0]->type == 1){
			$result = 1;
		}
	}
	
	return $result;
}


public function getNewNotification(){
	
	$notifications = array();
	//$message_nofitications = array();
	//$lead_nofitications = array();
	
	$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		
	if($twilio_chat_api_is_active == 1){
		
		$single_messages = $this->db->query("SELECT id,name,email,phone,message,msg_created,total_msgs,location_id FROM new_message_records where total_msgs = 1 order by `msg_created` desc")->result();
		if(!empty($single_messages)){
			foreach($single_messages as $message){
				$msg_created = strtotime($message->msg_created);
				$message->lead_type = "twilio_message";
				$notifications[$msg_created] = $message;
			}
		}
		
		$multi_messages = $this->db->query("SELECT id,name,email,phone,msg_created,total_msgs,location_id  FROM new_message_records where total_msgs > 1 order by `msg_created` desc")->result();
		
		if(!empty($multi_messages)){
			foreach($multi_messages as $message){
				$message->lead_type = "twilio_message";
				$msg_created = strtotime($message->msg_created);
				$notifications[$msg_created] = $message;
			}
		}
	}
	
	//echo '<pre>notifications'; print_r($notifications); die;
	
	/////////////// unique leads for notification /////
	$lead_status = '';
	$tags = '';
	$search_query = array('kanban_status_id' => $lead_status,'tags' => $tags);
	$notfiy_end_date =  date('Y-m-d');					
	$notfiy_start_date = date("Y-m-d", strtotime("-30 days",strtotime($notfiy_end_date)));
	
	
		$lead_type =   'all';
		$location = '';
		
		$notify_leads = array();
		$notify_filterd_leads = array();
		
		
		$notify_leads['email_opt_in_leads'] = $this->notifyOrderLeads($notfiy_start_date,$notfiy_end_date,'email_opt_in',$location,$search_query);
		
		$notify_leads['free_trial_leads'] = $this->notifyOrderLeads($notfiy_start_date,$notfiy_end_date,'free_trial',$location,$search_query);
		
		$notify_leads['paid_trial_leads'] = $this->notifyOrderLeads($notfiy_start_date,$notfiy_end_date,'paid_trial',$location,$search_query);
		
		$notify_leads['upsell_trial_leads'] = $this->notifyOrderLeads($notfiy_start_date,$notfiy_end_date,'upsell_trial',$location,$search_query);
	
		$notify_leads['birthday_parties_leads'] = $this->notifyBirthdayPartiesLeads($notfiy_start_date,$notfiy_end_date,$search_query);
		
		//$notify_leads['contact_us_leads'] = $this->notifyContactUsLeads($notfiy_start_date,$notfiy_end_date,$location,$search_query);
		
		$notify_leads['dojocart_leads'] = $this->notifyDojocartLeads($notfiy_start_date,$notfiy_end_date,$location,$search_query);
		
		$notify_custom_filterd_leads = array();
		if(isset($notify_leads) && !empty($notify_leads)){
			
			foreach($notify_leads as $key=> $lead_data){
				$a = 0;
				if(!empty($lead_data)){
					foreach($lead_data as  $lead){
						$lead_type = str_replace('_leads','',$key);
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$created = $lead->date_added;
						}else{
							$created = $lead->created;
						}
						
						$unique_id = $lead->id.'_'.$lead->kanban_status_id.'_'.$lead_type;
						
						$notify_filterd_leads[$lead->email][$unique_id] = $lead;
						$notify_filterd_leads[$lead->email][$unique_id]->lead_type = $lead_type;
						
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$notify_filterd_leads[$lead->email][$unique_id]->created = $lead->date_added;
							$notify_filterd_leads[$lead->email][$unique_id]->offer_type = "";
							$notify_filterd_leads[$lead->email][$unique_id]->trans_status = "";
							
						}
						$notify_custom_filterd_leads[$lead->email][$unique_id]['created'] = $created;
						$notify_custom_filterd_leads[$lead->email][$unique_id]['email'] = $lead->email;
						$notify_custom_filterd_leads[$lead->email][$unique_id]['unique_id'] = $unique_id;
					$a++;
					}
				}
				
			}
		}
		
		$orderLeadsSortEmail = array();
		
		if(isset($notify_custom_filterd_leads) && !empty($notify_custom_filterd_leads)){
			foreach($notify_custom_filterd_leads as $lead_data){
				
				$last_date = '';
				foreach($lead_data as $key => $lead){
					if(strtotime($lead['created']) > $last_date){
						$last_date = strtotime($lead['created']);
						$orderLeadsSortEmail[$lead['email']] = $lead;
					}
				}
				
			}
			
			if(!empty($orderLeadsSortEmail)){
				foreach($orderLeadsSortEmail as $email => $newlead_data){
					$lead = array();
					$lead = isset($notify_filterd_leads[$newlead_data['email']][$newlead_data['unique_id']]) ? $notify_filterd_leads[$newlead_data['email']][$newlead_data['unique_id']] : '';
					
					if(!empty($lead)){
						$created_date = strtotime($lead->created);
						$notifications[$created_date] = $lead;
					}
					
				}
			}
		}
		
	
	
	if(!empty($notifications)){
		krsort($notifications);
	}
	
	return $notifications;
	
}


public function notifyOrderLeads($start_date,$end_date,$lead_type,$location = '',$search_query){
	
	$where = 'is_delete = 0 and is_read_notification = 0 and ';
	
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') <= '".$end_date."' and ";
	
	if($lead_type == "email_opt_in"){ 
		$where .= 'offer_type IS NULL';
	}elseif($lead_type == "free_trial"){
		$where .= 'offer_type = "Free"  and `last_order_id` = 0';
	}elseif($lead_type == "paid_trial"){
		$where .= 'offer_type = "Paid"  and `last_order_id` = 0';
	}elseif($lead_type == "upsell_trial"){
		$where .= 'last_order_id > 0';
	}
	
	
	/*$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,last_order_id,offer_type,trans_status,is_unique_trial,trial_id,created,is_delete,kanban_status_id from tblorders order by id desc) as orders where ".$where);*/
	
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_order_id,offer_type,trans_status,is_unique_trial,trial_id,created,is_delete,kanban_status_id,is_read_notification from tblorders order by id desc) as orders where ".$where);
	
	$leads = $query->result();
	
	return $leads;
}
	
	
public function notifyBirthdayPartiesLeads($start_date,$end_date,$search_query){
	
	$where = 'is_delete = 0 and is_read_notification = 0 and ';
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') <= '".$end_date."'";
	
	
	/*$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,party_date,guests,date_added,is_delete,kanban_status_id from tblbirthdayparty order by id desc) as orders where ".$where);*/
	
	$query = $this->db->query("select * from (select DISTINCT email,id,name,date_added,is_delete,kanban_status_id,is_read_notification from tblbirthdayparty order by id desc) as orders where ".$where);
	
	$leads = $query->result();
	
	
	return $leads;
}
	
public function notifyContactUsLeads($start_date,$end_date,$location = '',$search_query){
	
	$where = 'is_delete = 0 and is_read_notification = 0 and ';
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') <= '".$end_date."'";
	
	/*$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,school,message,date_added,is_delete,kanban_status_id from tblcontactusleads order by id desc) as orders where ".$where);*/
	
	$query = $this->db->query("select * from (select DISTINCT email,id,name,date_added,is_delete,kanban_status_id,is_read_notification from tblcontactusleads order by id desc) as orders where ".$where);
	
	$leads = $query->result();
	
	return $leads;
}

public function notifyDojocartLeads($start_date,$end_date,$location = '',$search_query){
	
	$where = 'is_delete = 0 and is_read_notification = 0 and ';
	
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') <= '".$end_date."'"; 
	
	/*$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location,product_id,offer_type,amount,trans_status,created,is_delete,kanban_status_id from tbl_dojocart_orders order by id desc) as orders where ".$where);*/
	
	$query = $this->db->query("select * from (select DISTINCT email,id,name,product_id,offer_type,amount,trans_status,created,is_delete,kanban_status_id,is_read_notification from tbl_dojocart_orders order by id desc) as orders where ".$where);
	
	$leads = $query->result();
	
	
	return $leads;
}


public function getFrontendLayout(){
	
	$this->db->select('front_layout_type');
	$layout = $this->query_model->getByTable('tblsite');
	
	$layout = !empty($layout) ? $layout[0]->front_layout_type : '';
	
	return $layout;
}


public function detectUserAgentDevice($check_tablet = "", $request_type = ""){
	$tablet_browser = 0;
	$mobile_browser = 0;
	$is_mobile_and_tablet = 0;
	 
	if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', strtolower($_SERVER['HTTP_USER_AGENT']))) {
		$tablet_browser++;
	}
	 
	if (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile)/i', strtolower($_SERVER['HTTP_USER_AGENT']))) {
		$mobile_browser++;
	}
	 
	if ((strpos(strtolower($_SERVER['HTTP_ACCEPT']),'application/vnd.wap.xhtml+xml') > 0) or ((isset($_SERVER['HTTP_X_WAP_PROFILE']) or isset($_SERVER['HTTP_PROFILE'])))) {
		$mobile_browser++;
	}
	 
	$mobile_ua = strtolower(substr($_SERVER['HTTP_USER_AGENT'], 0, 4));
	$mobile_agents = array(
		'w3c ','acs-','alav','alca','amoi','audi','avan','benq','bird','blac',
		'blaz','brew','cell','cldc','cmd-','dang','doco','eric','hipt','inno',
		'ipaq','java','jigs','kddi','keji','leno','lg-c','lg-d','lg-g','lge-',
		'maui','maxo','midp','mits','mmef','mobi','mot-','moto','mwbp','nec-',
		'newt','noki','palm','pana','pant','phil','play','port','prox',
		'qwap','sage','sams','sany','sch-','sec-','send','seri','sgh-','shar',
		'sie-','siem','smal','smar','sony','sph-','symb','t-mo','teli','tim-',
		'tosh','tsm-','upg1','upsi','vk-v','voda','wap-','wapa','wapi','wapp',
		'wapr','webc','winw','winw','xda ','xda-');
	 
	if (in_array($mobile_ua,$mobile_agents)) {
		$mobile_browser++;
	}
	 
	if (strpos(strtolower($_SERVER['HTTP_USER_AGENT']),'opera mini') > 0) {
		$mobile_browser++;
		//Check for tablets on opera mini alternative headers
		$stock_ua = strtolower(isset($_SERVER['HTTP_X_OPERAMINI_PHONE_UA'])?$_SERVER['HTTP_X_OPERAMINI_PHONE_UA']:(isset($_SERVER['HTTP_DEVICE_STOCK_UA'])?$_SERVER['HTTP_DEVICE_STOCK_UA']:''));
		if (preg_match('/(tablet|ipad|playbook)|(android(?!.*mobile))/i', $stock_ua)) {
		  $tablet_browser++;
		}
	}
	//echo $tablet_browser.'==>'.$mobile_browser.'===>'.
	if ($tablet_browser > 0) {
	   // do something for tablet devices
	   //print 'is tablet';
	   if(!empty($request_type) && $request_type == "only_mobile"){
		    $is_mobile_and_tablet = 0;
	   }else{
		    $is_mobile_and_tablet = 1;
	   }
	  
	}
	else if ($mobile_browser > 0) {
	   // do something for mobile devices
	  // print 'is mobile';
	  $is_mobile_and_tablet = 1;
	}
	else {
	   // do something for everything else
	   //print 'is desktop';
		$is_mobile_and_tablet = 0;
	} 
	
	if($check_tablet == "tablet"){
		$is_mobile_and_tablet = 0;
		if ($tablet_browser > 0){
			$is_mobile_and_tablet = 1;
		}
	}
	
	//$is_mobile_and_tablet = 1;
	return $is_mobile_and_tablet;
}


public function getLeadTypeColorCode($lead_type){
	
	$this->db->select(array('color_code'));
	$result = $this->query_model->getBySpecific('lead_type_color_codes','lead_type',$lead_type);
	
	$color_code = !empty($result) ? $result[0]->color_code : 'red';
	return $color_code;
}

public function getTwilioSmsTemplateLimit(){
	
	$this->db->select('twilio_sms_flow_type');
	$twilio_chat_api = $this->query_model->getByTable('tbl_twilio_chat_api');
	
	$sms_template_limit = 14;
	if($twilio_chat_api[0]->twilio_sms_flow_type == "sms_flow_automated"){
		$sms_template_limit = 3;
	}
	
	return $sms_template_limit;
}


function get_youtube_id_from_url($url)
{
    if (stristr($url,'youtu.be/'))
        {preg_match('/(https:|http:|)(\/\/www\.|\/\/|)(.*?)\/(.{11})/i', $url, $final_ID); return $final_ID[4]; }
    else 
        {@preg_match('/(https:|http:|):(\/\/www\.|\/\/|)(.*?)\/(embed\/|watch.*?v=|)([a-z_A-Z0-9\-]{11})/i', $url, $IDD); return $IDD[5]; }
}

function get_vimeo_id_from_url($url){

	if(preg_match("/(https?:\/\/)?(www\.)?(player\.)?vimeo\.com\/([a-z]*\/)*([0-9]{6,11})[?]?.*/", $url, $output_array)) {
		return $output_array[5];
	}
}

public function files_loading_time(){
	
	$result = array('css_loading_time' => 5000, 'js_loading_time'=>10000, 'other_loading_time'=>10000, 'gif_loading_time'=>5000);
	
	return $result;
}

 
public function hex_color_to_rgb_convert($color, $opacity = false) {
	
	$default = 'rgb(0,0,0)';
 
	//Return default if no color provided
	if(empty($color))
          return $default; 
 
	//Sanitize $color if "#" is provided 
        if ($color[0] == '#' ) {
        	$color = substr( $color, 1 );
        }
 
        //Check if color has 6 or 3 characters and get values
        if (strlen($color) == 6) {
                $hex = array( $color[0] . $color[1], $color[2] . $color[3], $color[4] . $color[5] );
        } elseif ( strlen( $color ) == 3 ) {
                $hex = array( $color[0] . $color[0], $color[1] . $color[1], $color[2] . $color[2] );
        } else {
                return $default;
        }
 
        //Convert hexadec to rgb
        $rgb =  array_map('hexdec', $hex);
 
        //Check if opacity is set(rgba or rgb)
		if(!empty($opacity)){
			$output = 'rgba('.implode(",",$rgb).','.$opacity.')';
		}else{
			$output = 'rgb('.implode(",",$rgb).')';
		}
       
	
        //Return rgb(a) color string
        return $output;
}


public function getKanbanLeadLastConnacted($phone = '', $email = '',$record_type = ''){
	
	$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	
	$records = array();
	if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1 && !empty($phone)){
		
		if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
			$this->db->select(array('id','name','phone'));
			if($record_type == "single"){
				$this->db->limit(1);
				$this->db->order_by('id','desc');
			}
			if($twilioChatApi[0]->type == 1  && $twilioChatApi[0]->multi_twilio_check == 1){
				$this->db->where('location_id >',0);
			}else{
				$this->db->where('location_id',0);
			}
			$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$phone);
			
			if(!empty($twilio_user_detail)){
				
				foreach($twilio_user_detail as $twilio_user){
					
					if($record_type == "single"){
						$this->db->limit(1);
					}
					$this->db->order_by('created','desc');
					$this->db->select(array('id','created'));
					$this->db->where('sender_by','admin');
					$this->db->where('calendar_event_id',null);
					$twilio_sms_messenger = $this->query_model->getBySpecific('twilio_sms_messenger','sms_users_id',$twilio_user->id);
					
					if(!empty($twilio_sms_messenger)){
						foreach($twilio_sms_messenger as $twilio_sms){
							$records[strtotime($twilio_sms->created)]['type'] = 'SMS';
						}
					}
				}
			}
		}
	}
	
	$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
	$elasticEmailDetail =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
	
	$check_active_email_api = $this->query_model->checkActiveEmailApi();
	
	$flow_table_name = (isset($check_active_email_api['flow_table_name']) && !empty($check_active_email_api['flow_table_name'])) ? $check_active_email_api['flow_table_name'] : '';
	
	$is_email_api_active = 0;
	if(!empty($sparkPostDetail) && $sparkPostDetail[0]->type == 1 ){
		$is_email_api_active = 1;
	}elseif(!empty($elasticEmailDetail) && $elasticEmailDetail[0]->type == 1 ){
		$is_email_api_active = 1;
	}
	
	if($is_email_api_active == 1 && !empty($email)){
		
		$sparkpost_calendar_flow = $this->query_model->getBySpecific($flow_table_name,'is_calendar_flow',1);
		
		$this->db->select(array('id','name','email','mail_flow_id'));
		if(!empty($sparkpost_calendar_flow)){
			$this->db->where('mail_flow_id !=',$sparkpost_calendar_flow[0]->id);
		}
		$this->db->where('email_api',$check_active_email_api['active_api']);
		$sparkpost_users = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$email);
		
		
		if(!empty($sparkpost_users)){
			
			foreach($sparkpost_users as $sparkpost_user){
				if($record_type == "single"){
					$this->db->limit(1);
				}
				$this->db->order_by('created','desc');
				$this->db->select(array('id','created'));
				$this->db->where('calendar_event_id',null);
				$this->db->where('mail_flow_id',$sparkpost_user->mail_flow_id);
				$twilio_sms_messenger = $this->query_model->getBySpecific('tbl_sparkpost_sent_mails','user_id',$sparkpost_user->id);
				
				if(!empty($twilio_sms_messenger)){
					foreach($twilio_sms_messenger as $twilio_sms){
						$records[strtotime($twilio_sms->created)]['type'] = 'Email';
					}
				}
			}
			
		}
	}
	//echo '<pre>records'; print_r($records); die;
	
	return $records;
}

public function getKanbanIntroBookedStatusId(){
	$result = 5;
	return $result;
}

public function updateKanbanLeadStatusByOrderId($order_id, $table_name, $kanban_status_type,$trial_type){
	
	if(!empty($order_id) && !empty($table_name) && !empty($kanban_status_type) && !empty($trial_type)){
		
		if($kanban_status_type == "intro_booked"){
			$intro_booked_status_id = $this->query_model->getKanbanIntroBookedStatusId();
			$updateData = array('kanban_status_id'=>$intro_booked_status_id);
			$this->query_model->updateData($table_name, 'id', $order_id , $updateData);
			
			$this->db->select(array('id','name','email','phone'));
			$orderDetail = $this->query_model->getBySpecific($table_name,'id',$order_id);
			
			if(!empty($orderDetail)){
				
				$this->db->order_by('id','desc');
				$this->db->where('is_stop_mail',0);
				$this->db->select(array('id','email','email_flows_status','is_stop_mail','mail_flow_id'));
				$sparkpost_mail_user = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$orderDetail[0]->email);
				//echo '<prE>sparkpost_mail_user'; print_r($sparkpost_mail_user); die;
				if(!empty($sparkpost_mail_user)){
					foreach($sparkpost_mail_user as $sparkpost_user){
						$updateSparkpostData = array('email_flows_status'=>'all_sent','is_stop_mail'=>1);
						$this->query_model->updateData('tbl_sparkpost_mail_users', 'id', $sparkpost_user->id , $updateSparkpostData);
					}
				}
				
				
				$this->db->order_by('id','desc');
				$this->db->where('sms_flows_status','pending');
				$this->db->where('is_msg_sent_by_phone',0);
				$this->db->select(array('id','phone','is_msg_sent_by_phone','sms_flows_status','sms_flow_id'));
				$twilio_sms_user = $this->query_model->getBySpecific('twilio_sms_users','phone',$orderDetail[0]->phone);
				
				if(!empty($twilio_sms_user)){
					foreach($twilio_sms_user as $twilio_user){
						$updateTwilioUserData = array('sms_flows_status'=>'all_sent');
						$this->query_model->updateData('twilio_sms_users', 'id', $twilio_user->id , $updateTwilioUserData);
					}
				}
				
				
			}
			
			
		}
	}
	
	
}


public function getViemoVideoTitle($v_id){
			$title = '';
			
			$url="https://vimeo.com/api/oembed.json?url=https%3A//vimeo.com/".$v_id;
			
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
					
					$vimeoData = json_decode($response);
					
					$title = (isset($vimeoData->title) && !empty($vimeoData->title)) ? $vimeoData->title : '';
				}
				
		return $title;	
	}
	

public function getYoutubeVideoTitle($v_id){
			$title = '';
			
			$url="https://www.youtube.com/watch?v=".$v_id;
			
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
					
					//$youtubeData = json_decode($response);
					$title =  explode('</title>', explode('<title>', $response)[1])[0];
					$title = !empty($title) ? str_replace(' - YouTube','',$title) : '';
				}
				
		return $title;	
	}
	
public function isFullMarketingAlbumWatched($album_id = ''){
	
	
	$result = $this->marketing_tutorials_model->count_watched_videos($album_id);
	
	$watched_videos = 0;
	if(isset($result['media_records']) && !empty($result['media_records'])){
		
			foreach($result['media_records'] as $media_record){
				
				$this->db->where('album_id',$media_record['album_id']);
				$this->db->where('media_id',$media_record['media_id']);
				$is_watched_video = $this->query_model->getBySpecific('tbl_marketing_video_watched','user_id',$this->session->userdata('userid'));
				
				
				if(!empty($is_watched_video)){
					$watched_videos += count($is_watched_video);
				}
			}
			
		}
		
	$result['watched_videos'] = $watched_videos;
	
	return $result;
	
	//echo '<pre>result'; print_r($result); die;
		
	/*$result = array();
	$result['total_videos'] = 0;
	$result['watched_videos'] = 0;
	if(!empty($album_id)){
		
		$this->db->select(array('id','album','type','parent_id'));
		$this->db->where('published',1);
		$main_album = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "id", $album_id);
		
		if(!empty($main_album)){
			if($main_album[0]->type == "course"){
				
				$this->db->select(array('id','album','type','parent_id'));
				$this->db->where('published',1);
				$lesson_albums = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "parent_id", $album_id);
				if(!empty($lesson_albums)){
					$watched_videos = 0;
					foreach($lesson_albums as $lesson_album){
						
						$this->db->select(array('id'));
						$this->db->order_by('pos','asc');
						$this->db->where('published',1);
						$album_videos = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $lesson_album->id);
						
						
						if(!empty($album_videos)){
							$result['total_videos'] += count($album_videos);
							foreach($album_videos as $media){
								
								$this->db->where('album_id',$lesson_album->id);
								$this->db->where('media_id',$media->id);
								$is_watched_video = $this->query_model->getBySpecific('tbl_marketing_video_watched','user_id',$this->session->userdata('userid'));
								
								
								if(!empty($is_watched_video)){
									$watched_videos += count($is_watched_video);
								}
							}
							
						}
					}
					
					$result['watched_videos'] = $watched_videos;
				}
			}else{
				
				$this->db->select(array('id'));
				$this->db->order_by('pos','asc');
				$this->db->where('published',1);
				$album_videos = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $album_id);
				
				$watched_videos = 0;
				
				if(!empty($album_videos)){
					$result['total_videos'] = count($album_videos);
					foreach($album_videos as $media){
						
						$this->db->where('album_id',$album_id);
						$this->db->where('media_id',$media->id);
						$is_watched_video = $this->query_model->getBySpecific('tbl_marketing_video_watched','user_id',$this->session->userdata('userid'));
						
						
						if(!empty($is_watched_video)){
							$watched_videos += count($is_watched_video);
						}
					}
					$result['watched_videos'] = $watched_videos;
					
				}
			}
		}
		
		//echo '<pre>result'; print_r($result); die;
		
		return $result;
	}*/
}

public function get_nylas_calendar_schedule_slug(){
	
	$folder_name = $_SERVER['CONTEXT_PREFIX'];
	$_SERVER['REQUEST_URI'] = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);
	$events_slug = $this->query_model->getbySpecific('tblmeta', 'id', 27);
	$events_slug = $events_slug[0];
			
	$student_section_slug = $this->query_model->getbySpecific('tblmeta', 'id', 47);
	$student_section_slug = $student_section_slug[0];
	
	$pageurl = '';
	$action_url = '';
	
	if(isset($_SERVER['REQUEST_URI'])){
		$pageurl = explode('/',$_SERVER['REQUEST_URI']);
		$pageurl_2 = explode('/',$_SERVER['REQUEST_URI']);
		//echo '<pre>'; print_r($pageurl); die;
		if(isset($pageurl[1])){
			$pageurl = $pageurl[1];
		}
		if(isset($pageurl_2[2])){
			$action_url = $pageurl_2[2];
		}
	}
	
	$folder_name = ($_SERVER['SERVER_NAME'] == "localhost") ? '/dojo_demov5' : $_SERVER['CONTEXT_PREFIX'];
	$slug = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);

	$this->db->select('slug');
	$trial_offer_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
	$trial_offer_slug = $trial_offer_slug[0];


	$override_code_header = array();
	$nylas_sechudling_page = array();
	
	$appointmentData =  $this->session->userdata('appointmentData'); 
	
	$appointmentLeadData =  $this->session->userdata('appointmentLeadData');
	$appointment_location_id = isset($appointmentData['location_id']) ? $appointmentData['location_id'] : '';
	$appointment_program_id = isset($appointmentData['program_id']) ? $appointmentData['program_id'] : '';
	
	$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($appointment_location_id);
	$appointment_calendar_api = $this->query_model->appointment_calendar_api();
	
	$is_check_for_all = 1;
	
	if (strpos($slug, $trial_offer_slug->slug) !== false) {
		if(!empty($slug)){
			
			$this->db->select(array('id','title','scheduling_page_name','scheduling_page_slug','scheduling_page_id','schedular_data','multi_calendar_allowed','location_id','exclude_programs'));
			if($appointment_calendar_api['multi_calendar_allowed_check'] == 0){
				$this->db->where('scheduling_page_id >',0);
			}
			$this->db->where('published',1);
			if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
				if($appointment_calendar_api['multi_location_allowed_checkbox'] == 0){
					$this->db->where('location_id',$multi_nylas_result['location_id']);
				}
			}else{
				$this->db->where('location_id',0);
			}
			
			if($appointment_calendar_api['type'] == 1){
				$this->db->where('calendar_api', $appointment_calendar_api['calendar_api']);
			}
			//echo '<pre>appointment_calendar_api'; print_r($appointment_calendar_api); die;
			//echo $slug; 
			$addCodeForCurrentPage = $this->query_model->getbySpecific('tbl_nylas_embed_calendars','page_slug',$slug);
			//echo '<pre>addCodeForCurrentPage'; print_r($addCodeForCurrentPage); die;
			$nylas_sechudling_page = !empty($addCodeForCurrentPage) ? $addCodeForCurrentPage : '';
			
			/*if(!empty($nylas_sechudling_page) && !empty($appointment_program_id)){
				$exclude_programs = !empty($nylas_sechudling_page[0]->exclude_programs) ? json_decode($nylas_sechudling_page[0]->exclude_programs) : '';
				$selected_exclude_program_ids = array();
				if(!empty($exclude_programs)){
					foreach($exclude_programs as $k => $val){
						$selected_exclude_program_ids[$val] = $val;
					}
				}
				
				if(!empty($exclude_programs) && in_array($appointment_program_id, $selected_exclude_program_ids)){
					$nylas_sechudling_page = array();
					$is_check_for_all = 0;
				}
			}*/
			
		}
		
	//echo '<pre>nylas_sechudling_page'; print_r($nylas_sechudling_page);
	//die('passss');	
		if(empty($nylas_sechudling_page) && $is_check_for_all == 1){
			$page_slug_type = 'ALL';
			if($pageurl == $student_section_slug->slug || $pageurl == $events_slug->slug){
				$page_slug_type = 'ALL_Student_Section';
			}
			$this->db->select(array('id','title','scheduling_page_name','scheduling_page_slug','scheduling_page_id','schedular_data','multi_calendar_allowed','location_id','exclude_programs'));
			if($appointment_calendar_api['multi_calendar_allowed_check'] == 0){
				$this->db->where('scheduling_page_id >',0);
			}
			$this->db->where('published',1);
			if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
				if($appointment_calendar_api['multi_location_allowed_checkbox'] == 0){
					$this->db->where('location_id',$multi_nylas_result['location_id']);
				}
			}else{
				$this->db->where('location_id',0);
			}
			if($appointment_calendar_api['type'] == 1){
				$this->db->where('calendar_api', $appointment_calendar_api['calendar_api']);
			}
			$nylas_sechudling_page = $this->query_model->getbySpecific('tbl_nylas_embed_calendars','page_slug',$page_slug_type);
			
			/*if(!empty($nylas_sechudling_page) && !empty($appointment_program_id)){
				$exclude_programs = !empty($nylas_sechudling_page[0]->exclude_programs) ? json_decode($nylas_sechudling_page[0]->exclude_programs) : '';
				$selected_exclude_program_ids = array();
				if(!empty($exclude_programs)){
					foreach($exclude_programs as $k => $val){
						$selected_exclude_program_ids[$val] = $val;
					}
				}
				
				if(!empty($exclude_programs) && in_array($appointment_program_id, $selected_exclude_program_ids)){
					$nylas_sechudling_page = array();
				}
			}*/
			
			//echo '<pre>nylas_sechudling_page'; print_r($nylas_sechudling_page); die;
		}
	}
	
	
	
	$appointment_username = isset($appointmentData['name']) ? $appointmentData['name'] : '';
	$appointment_email = isset($appointmentData['email']) ? $appointmentData['email'] : '';
	$appointment_phone = isset($appointmentData['phone']) ? $appointmentData['phone'] : '';
	
	$appointment_lead_type = isset($appointmentLeadData['lead_type']) ? $appointmentLeadData['lead_type'] : '';
	$appointment_lead_id = isset($appointmentLeadData['lead_id']) ? $appointmentLeadData['lead_id'] : '';
	
	$this->db->select(array('id','name'));
	$this->db->limit(1);
	$location_detail = $this->query_model->getBySpecific('tblcontact','main_location',1);
	$appointment_location_name = !empty($location_detail) ? ucfirst($location_detail[0]->name) : '';
	$appointment_location_id = !empty($location_detail) ? $location_detail[0]->id : 0;
	
	if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
		$this->db->select(array('id','name'));
		$location_detail = $this->query_model->getBySpecific('tblcontact','id',$multi_nylas_result['location_id']);
		
		$appointment_location_name = !empty($location_detail) ? ucfirst($location_detail[0]->name) : '';
		$appointment_location_id = !empty($location_detail) ? $location_detail[0]->id : 0;
	}
	
	$appointment_custom_parms = '';
	//$appointment_custom_parms = (!empty($appointment_lead_type) && !empty($appointment_lead_id) && !empty($appointment_email)) ? bin2hex($appointment_lead_type.'~'.$appointment_lead_id) : '';
	
	//$appointment_custom_parms = !empty($appointment_custom_parms) ? '&serial_number='.$appointment_custom_parms : '';
	/*if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
		
	}else{
		
	}*/
	
	$iframe_query_parms = "";
	if($appointment_calendar_api['type'] == 1){
		
		if($appointment_calendar_api['calendar_api'] == "nylas_calendar"){
			
			$iframe_query_parms = "?prefilled=true&name=$appointment_username&email=$appointment_email&phone_number=$appointment_phone&comment=$appointment_location_name&comment_readonly=true".$appointment_custom_parms;
		}elseif($appointment_calendar_api['calendar_api'] == "dojo_calendar"){
			
			$iframe_query_parms = "?prefilled=true&name=$appointment_username&email=$appointment_email&phone=$appointment_phone&location_id=$appointment_location_id".$appointment_custom_parms;
		}
	}
	
	
	//echo $iframe_query_parms; die;
	$result = array();
	$result['add_code'] = $nylas_sechudling_page;
	$result['is_multi_calendar_allowed'] = $appointment_calendar_api['multi_calendar_allowed_check'];
	$result['is_multi_location_allowed'] = $appointment_calendar_api['multi_location_allowed_checkbox'];
	$result['appointment_program_id'] = $appointment_program_id;
	$result['iframe_query_parms'] = $iframe_query_parms;
	$result['appointment_email'] = $appointment_email;
	
	return $result;
}	

public function replaced_single_comma($value = ""){
	
	$value = !empty($value) ?  preg_replace("/'/", "\&#39;", $value) : $value;
	
	return $value;
}

public function isSingleVideoWatched($album_id, $media_id){
	
	$this->db->where('album_id',$album_id);
	$this->db->where('media_id',$media_id);
	$is_watched_video = $this->query_model->getBySpecific('tbl_marketing_video_watched','user_id',$this->session->userdata('userid'));
	
	return !empty($is_watched_video) ? 1 : 0;
}




public function redirectSpamOrder(){
	
		$hunneypot_error_msg = array('hunneypot_error_msg' => '51');
			
		$this->session->set_userdata($hunneypot_error_msg);
			
		redirect(@base_url().'site/thank_you');
}

public function gocardless_order_unique_id(){
	
	$order_unique_id = $this->session->userdata('gocardless_order_unique_id');
		
	if(empty($order_unique_id)){
		$order_unique_id = (isset($_COOKIE['gocardless_order_unique_id']) && !empty($_COOKIE['gocardless_order_unique_id'])) ? $_COOKIE['gocardless_order_unique_id'] : '';
	}
		
	return $order_unique_id;
}


public function getUserShortName($userName = ''){
	$user_short_name = "";
	if(!empty($userName)){
		$user_name = explode(' ',trim($userName));
		
		$first_name = (isset($user_name) && !empty($user_name)) ? reset($user_name) : '';
		$first_name = !empty($first_name) ? $first_name[0] : '';
		
		$last_name = (isset($user_name) && !empty($user_name)) ? end($user_name) : '';
		$last_name = !empty($last_name) ? $last_name[0] : '';
		
		$user_short_name = $first_name.$last_name;
		
	}
	
	return $user_short_name;
}

public function is_kanban_lead_page(){
	$result = 0;
	if($this->uri->segment(2) != "" && $this->uri->segment(2) == "visual-leads-manager"){
		
		$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice();
		
		
		$result = ($is_mobile_and_tablet != 1) ? 1 : 0;
	}
	
	return $result;
}

	public function checkSocialReviewTab($type = ''){
		
		$review_api =  $this->query_model->getbySpecific('tbl_review_api', 'id', 1);
		
		$result = 0;
			
		if($review_api[0]->multi_social_reviews_check == 1){
			
				if($type == "frontend"){
					
					$this->db->limit(1);
					$this->db->select(array('id','name','slug'));
					$this->db->where("published", 1);
					$this->db->where("location_type", 'regular_link');
					$this->db->where("front_embed_code is NOT NULL", NULL, FALSE);
					$this->db->order_by('pos', 'asc');
					$default_location = $this->query_model->getbyTable("tblcontact");
					
					$result = !empty($default_location) ? 1 : 0;
				
				}else{
					
					$this->db->limit(1);
					$this->db->select(array('id','name','slug'));
					$this->db->where("published", 1);
					$this->db->where("location_type", 'regular_link');
					$this->db->where("embed_code is NOT NULL", NULL, FALSE);
					$this->db->order_by('pos', 'asc');
					$default_location = $this->query_model->getbyTable("tblcontact");
					
					$result = !empty($default_location) ? 1 : 0;
				
				}
		}else{
			if($type == "frontend"){
				$result = !empty($review_api[0]->front_embed_code) ? 1 : 0;
			}else{
				$result = !empty($review_api[0]->embed_code) ? 1 : 0;
			}
		}
		
		return $result;
	}
	
public function redirctTwilioSmsFlowMultiLoc($location_id = ''){
	$result = 0;
	$this->db->select(array('twilio_sms_flow_type','multi_twilio_check','type'));
	$twilio_chat_api = $this->query_model->getByTable('tbl_twilio_chat_api');
	
	if($twilio_chat_api[0]->type == 1){
		if($twilio_chat_api[0]->multi_twilio_check == 1 && !empty($location_id)){
			$result = 1;
		}
	}
	
	return $result;
}

public function twilioSingleOrMultiLocation($location_id = ''){
	$result = array();
	$result['res'] = 0;
	$result['is_multi_twilio'] = 0;
	
	$this->db->select(array('twilio_sms_flow_type','multi_twilio_check','type','twilio_admin_phone_number','country_phone_code','from_phone_number'));
	$twilio_chat_api = $this->query_model->getByTable('tbl_twilio_chat_api');
	
	
	if($twilio_chat_api[0]->type == 1){
		$result['res'] = 1;
		$result['twilio_admin_phone_number'] = $twilio_chat_api[0]->twilio_admin_phone_number;
		$result['country_phone_code'] = $twilio_chat_api[0]->country_phone_code;
		$result['twilio_from_phone_number'] = $twilio_chat_api[0]->from_phone_number;
		
		if($twilio_chat_api[0]->multi_twilio_check == 1 && !empty($location_id)){
			$result['is_multi_twilio'] = 1;
			
			$this->db->select(array('id','twilio_admin_phone_number','twilio_country_phone_code','twilio_from_phone_number'));
			$location_detail = $this->query_model->getBySpecific('tblcontact','id',$location_id);
			
			$result['location_id'] = $location_id;
			
			if(!empty($location_detail) && !empty($location_detail[0]->twilio_admin_phone_number) && !empty($location_detail[0]->twilio_country_phone_code)){
				$result['twilio_admin_phone_number'] = $location_detail[0]->twilio_admin_phone_number;
				$result['country_phone_code'] = $location_detail[0]->twilio_country_phone_code;
				if(!empty($location_detail[0]->twilio_from_phone_number)){
					$result['twilio_from_phone_number'] = $location_detail[0]->twilio_from_phone_number;
				}
				
			}
			
			
		}
	}
	
	return $result;
}

public function getLocationNameById($location_id = ''){
	$location_name = '';
	if(!empty($location_id)){
		
		$this->db->select(array('id','name'));
		$location_detail = $this->query_model->getBySpecific('tblcontact','id',$location_id);
		
		$location_name = !empty($location_detail) ? $location_detail[0]->name : '';
	}
	
	return $location_name;
}


public function getLatestUserInTwilioByPhone($phone_number = ''){
	
	$location_id = 0;
	
	$this->db->select(array('type','multi_twilio_check'));
	$twilio_chat_api = $this->query_model->getByTable('tbl_twilio_chat_api');
	
	if(!empty($phone_number) && $twilio_chat_api[0]->type == 1 && $twilio_chat_api[0]->multi_twilio_check == 1 ){
		
		$this->db->select(array('id','name','phone','location_id'));
		$this->db->limit(1);
		$this->db->order_by('id','desc');
		$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$phone_number);
	
		$location_id = (!empty($twilio_user_detail) && !empty($twilio_user_detail[0]->location_id)) ? $twilio_user_detail[0]->location_id : 0;
	}
	
	return $location_id;
}

	
public function checkElasticemailApiIsActive(){
	$result = 0;
	$this->db->select(array('type'));
	$elasticEmailApi = $this->query_model->getBySpecific('tbl_elastic_mail','id',1);
	
	if(!empty($elasticEmailApi)){
		if($elasticEmailApi[0]->type == 1){
			$result = 1;
		}
	}
	
	return $result;
}


public function checkActiveEmailApi(){
	
	$result = array();
	$result['res'] = 0;
	$result['flow_table_name'] = 'tbl_sparkpost_mail_flows';
	$result['template_table_name'] = 'tbl_sparkpost_mail_templates';
	
	
	$this->db->select(array('type'));
	$elasticEmailApi = $this->query_model->getBySpecific('tbl_elastic_mail','id',1);
	
	if(!empty($elasticEmailApi)){
		if($elasticEmailApi[0]->type == 1){
			$result['res'] = 1;
			$result['active_api'] = 'elastic_mail';
			$result['flow_table_name'] = 'tbl_elastic_mail_flows';
			$result['template_table_name'] = 'tbl_elastic_mail_templates';
		}
	}
	
	$this->db->select(array('type'));
	$sparkpostMailApi = $this->query_model->getBySpecific('tbl_sparkpost_mail','id',1);
	
	if(!empty($sparkpostMailApi)){
		if($sparkpostMailApi[0]->type == 1){
			$result['res'] = 1;
			$result['active_api'] = 'sparkpost_mail';
			$result['flow_table_name'] = 'tbl_sparkpost_mail_flows';
			$result['template_table_name'] = 'tbl_sparkpost_mail_templates';
		}
	}
	
	
	$active_local_email = $this->query_model->is_active_local_email_autoresponder();
	
	if($active_local_email == 1){
		
		$result['res'] = 1;
		$result['active_api'] = 'local_email';
		$result['flow_table_name'] = 'tbl_elastic_mail_flows';
		$result['template_table_name'] = 'tbl_elastic_mail_templates';
	}
	
	return $result;
}

public function getNylasMultiLocations($location_id = ""){
	
	$appointment_calendar_api = $this->query_model->appointment_calendar_api();
	
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	$dojo_calendar_api = $this->query_model->getbySpecific('tbl_dojo_calendar_api', 'id', 1);
	
	if($appointment_calendar_api['type'] == 1){
		
		$nylasLocations = array();
		
		if($appointment_calendar_api['calendar_api'] == "nylas_calendar"){
			
			if($nylas_calendar_api[0]->type == 1){
				
			
				$this->db->order_by("pos", "ASC");
				$this->db->select(array('id','name','nylas_calendar_account_name','nylas_calendar_account_email','nylas_calendar_calendar_id','nylas_calendar_access_token','nylas_calendar_account_id'));
				$this->db->where('nylas_calendar_calendar_id !=','');
				if(!empty($location_id)){
					$this->db->where('id',$location_id);
				}
				$all_locations = $this->query_model->getbySpecific("tblcontact",'published',1);
				
				if(!empty($all_locations)){
					foreach($all_locations as $location){
						$nylasLocations[] = $location;
					}
				}
				
				
				if(!empty($nylas_calendar_api[0]->account_email) && !empty($nylas_calendar_api[0]->access_token) && !empty($nylas_calendar_api[0]->calendar_id)){
					$this->db->order_by("pos", "ASC");
					$this->db->select(array('id','name','nylas_calendar_account_name','nylas_calendar_account_email','nylas_calendar_calendar_id','nylas_calendar_access_token','nylas_calendar_account_id'));
					$this->db->where('nylas_calendar_calendar_id','');
					$this->db->or_where('nylas_calendar_calendar_id',NULL);
					if(!empty($location_id)){
						$this->db->where('id',$location_id);
					}
					$all_blank_locations = $this->query_model->getbySpecific("tblcontact",'published',1);
					
					if(!empty($all_blank_locations)){
						foreach($all_blank_locations as $location){
							
							$location->nylas_calendar_account_name = $nylas_calendar_api[0]->account_name;
							$location->nylas_calendar_account_email = $nylas_calendar_api[0]->account_email;
							$location->nylas_calendar_calendar_id = $nylas_calendar_api[0]->calendar_id;
							$location->nylas_calendar_access_token = $nylas_calendar_api[0]->access_token;
							$location->nylas_calendar_account_id = $nylas_calendar_api[0]->account_id;
							$nylasLocations[] = $location;
						}
					}
				}
				
			  }
				
		}elseif($appointment_calendar_api['calendar_api'] == "dojo_calendar"){
			
			if($dojo_calendar_api[0]->type == 1){
	
				$this->db->order_by("pos", "ASC");
				$this->db->select(array('id','name'));
				if(!empty($location_id)){
					$this->db->where('id',$location_id);
				}
				$all_locations = $this->query_model->getbySpecific("tblcontact",'published',1);
				
				if(!empty($all_locations)){
					foreach($all_locations as $location){
						$nylasLocations[] = $location;
					}
				}
					
			}
		}
	}
	
	return $nylasLocations;
	
}



public function nylasSingleOrMultiLocation($location_id = ''){
	$result = array();
	$result['res'] = 0;
	$result['is_multi_nylas'] = 0;
	$result['location_id'] = 0;
	
	$appointment_calendar_api = $this->query_model->appointment_calendar_api();
	
	/*$this->db->select(array('type','multi_calendar_check'));
	$nylas_calendar_api = $this->query_model->getByTable('tbl_nylas_calendar_api');
	
	$this->db->select(array('type','multi_calendar_check'));
	$dojo_calendar_api = $this->query_model->getByTable('tbl_dojo_calendar_api');*/
	
	
	if($appointment_calendar_api['type'] == 1){
		$result['res'] = 1;
		
		if($appointment_calendar_api['multi_calendar_check'] == 1 && !empty($location_id)){
			$result['is_multi_nylas'] = 1;
			
			$this->db->select(array('id'));
			$location_detail = $this->query_model->getBySpecific('tblcontact','id',$location_id);
			
			$result['location_id'] = $location_id;
			
			if(!empty($location_detail)){
				//$result['twilio_admin_phone_number'] = $location_detail[0]->twilio_admin_phone_number;
				//$result['country_phone_code'] = $location_detail[0]->twilio_country_phone_code;
				
			}
			
			
		}
	}
	//echo '<pre>result'; print_r($result); die;
	return $result;
}



public function elasticEmailSingleOrMultiLocation($location_id = ''){
	$result = array();
	$result['res'] = 0;
	$result['is_multi_elastic_email'] = 0;
	
	$this->db->select(array('type','multi_elastic_email_check','from_email'));
	$elastic_mail_api = $this->query_model->getByTable('tbl_elastic_mail');
	
	
	if($elastic_mail_api[0]->type == 1){
		$result['res'] = 1;
		$result['from_email'] = $elastic_mail_api[0]->from_email;
		
		if($elastic_mail_api[0]->multi_elastic_email_check == 1 && !empty($location_id)){
			$result['is_multi_elastic_email'] = 1;
			
			$this->db->select(array('id','elastic_from_email','elastic_reply_to_email'));
			$location_detail = $this->query_model->getBySpecific('tblcontact','id',$location_id);
			
			$result['location_id'] = $location_id;
			
			if(!empty($location_detail) && !empty($location_detail[0]->elastic_from_email)){
				$result['from_email'] = $location_detail[0]->elastic_from_email;
				$result['reply_to_email'] = $location_detail[0]->elastic_reply_to_email;
			}
			
			
		}
	}
	
	return $result;
}

public function is_active_local_email_autoresponder(){
	
	$this->db->select(array('type'));
	$elasticEmailApi = $this->query_model->getBySpecific('tbl_elastic_mail','id',1);
	
	$this->db->select(array('type'));
	$sparkpostMailApi = $this->query_model->getBySpecific('tbl_sparkpost_mail','id',1);
	
	$is_local_email_active = 0;
	
	if($elasticEmailApi[0]->type == 0 && $sparkpostMailApi[0]->type == 0){
		
		$this->db->like('connected_type', 'local');
		$this->db->select(array('id','connected_type'));
		$this->db->limit(1);
		$form_modules = $this->query_model->getByTable('tbl_form_modules');
		
		$is_local_email_active = !empty($form_modules) ? 1 : 0;
	}
	
	return $is_local_email_active;
}

public function getCountryPhoneCode($country_code = '', $request_type = ""){
		
		$countryArray = array(
			'AD'=>array('name'=>'ANDORRA','code'=>'376'),
			'AE'=>array('name'=>'UNITED ARAB EMIRATES','code'=>'971'),
			'AF'=>array('name'=>'AFGHANISTAN','code'=>'93'),
			'AG'=>array('name'=>'ANTIGUA AND BARBUDA','code'=>'1268'),
			'AI'=>array('name'=>'ANGUILLA','code'=>'1264'),
			'AL'=>array('name'=>'ALBANIA','code'=>'355'),
			'AM'=>array('name'=>'ARMENIA','code'=>'374'),
			'AN'=>array('name'=>'NETHERLANDS ANTILLES','code'=>'599'),
			'AO'=>array('name'=>'ANGOLA','code'=>'244'),
			'AQ'=>array('name'=>'ANTARCTICA','code'=>'672'),
			'AR'=>array('name'=>'ARGENTINA','code'=>'54'),
			'AS'=>array('name'=>'AMERICAN SAMOA','code'=>'1684'),
			'AT'=>array('name'=>'AUSTRIA','code'=>'43'),
			'AU'=>array('name'=>'AUSTRALIA','code'=>'61'),
			'AW'=>array('name'=>'ARUBA','code'=>'297'),
			'AZ'=>array('name'=>'AZERBAIJAN','code'=>'994'),
			'BA'=>array('name'=>'BOSNIA AND HERZEGOVINA','code'=>'387'),
			'BB'=>array('name'=>'BARBADOS','code'=>'1246'),
			'BD'=>array('name'=>'BANGLADESH','code'=>'880'),
			'BE'=>array('name'=>'BELGIUM','code'=>'32'),
			'BF'=>array('name'=>'BURKINA FASO','code'=>'226'),
			'BG'=>array('name'=>'BULGARIA','code'=>'359'),
			'BH'=>array('name'=>'BAHRAIN','code'=>'973'),
			'BI'=>array('name'=>'BURUNDI','code'=>'257'),
			'BJ'=>array('name'=>'BENIN','code'=>'229'),
			'BL'=>array('name'=>'SAINT BARTHELEMY','code'=>'590'),
			'BM'=>array('name'=>'BERMUDA','code'=>'1441'),
			'BN'=>array('name'=>'BRUNEI DARUSSALAM','code'=>'673'),
			'BO'=>array('name'=>'BOLIVIA','code'=>'591'),
			'BR'=>array('name'=>'BRAZIL','code'=>'55'),
			'BS'=>array('name'=>'BAHAMAS','code'=>'1242'),
			'BT'=>array('name'=>'BHUTAN','code'=>'975'),
			'BW'=>array('name'=>'BOTSWANA','code'=>'267'),
			'BY'=>array('name'=>'BELARUS','code'=>'375'),
			'BZ'=>array('name'=>'BELIZE','code'=>'501'),
			'CA'=>array('name'=>'CANADA','code'=>'1'),
			'CC'=>array('name'=>'COCOS (KEELING) ISLANDS','code'=>'61'),
			'CD'=>array('name'=>'CONGO, THE DEMOCRATIC REPUBLIC OF THE','code'=>'243'),
			'CF'=>array('name'=>'CENTRAL AFRICAN REPUBLIC','code'=>'236'),
			'CG'=>array('name'=>'CONGO','code'=>'242'),
			'CH'=>array('name'=>'SWITZERLAND','code'=>'41'),
			'CI'=>array('name'=>'COTE D IVOIRE','code'=>'225'),
			'CK'=>array('name'=>'COOK ISLANDS','code'=>'682'),
			'CL'=>array('name'=>'CHILE','code'=>'56'),
			'CM'=>array('name'=>'CAMEROON','code'=>'237'),
			'CN'=>array('name'=>'CHINA','code'=>'86'),
			'CO'=>array('name'=>'COLOMBIA','code'=>'57'),
			'CR'=>array('name'=>'COSTA RICA','code'=>'506'),
			'CU'=>array('name'=>'CUBA','code'=>'53'),
			'CV'=>array('name'=>'CAPE VERDE','code'=>'238'),
			'CX'=>array('name'=>'CHRISTMAS ISLAND','code'=>'61'),
			'CY'=>array('name'=>'CYPRUS','code'=>'357'),
			'CZ'=>array('name'=>'CZECH REPUBLIC','code'=>'420'),
			'DE'=>array('name'=>'GERMANY','code'=>'49'),
			'DJ'=>array('name'=>'DJIBOUTI','code'=>'253'),
			'DK'=>array('name'=>'DENMARK','code'=>'45'),
			'DM'=>array('name'=>'DOMINICA','code'=>'1767'),
			'DO'=>array('name'=>'DOMINICAN REPUBLIC','code'=>'1809'),
			'DZ'=>array('name'=>'ALGERIA','code'=>'213'),
			'EC'=>array('name'=>'ECUADOR','code'=>'593'),
			'EE'=>array('name'=>'ESTONIA','code'=>'372'),
			'EG'=>array('name'=>'EGYPT','code'=>'20'),
			'ER'=>array('name'=>'ERITREA','code'=>'291'),
			'ES'=>array('name'=>'SPAIN','code'=>'34'),
			'ET'=>array('name'=>'ETHIOPIA','code'=>'251'),
			'FI'=>array('name'=>'FINLAND','code'=>'358'),
			'FJ'=>array('name'=>'FIJI','code'=>'679'),
			'FK'=>array('name'=>'FALKLAND ISLANDS (MALVINAS)','code'=>'500'),
			'FM'=>array('name'=>'MICRONESIA, FEDERATED STATES OF','code'=>'691'),
			'FO'=>array('name'=>'FAROE ISLANDS','code'=>'298'),
			'FR'=>array('name'=>'FRANCE','code'=>'33'),
			'GA'=>array('name'=>'GABON','code'=>'241'),
			'GB'=>array('name'=>'UNITED KINGDOM','code'=>'44'),
			'GD'=>array('name'=>'GRENADA','code'=>'1473'),
			'GE'=>array('name'=>'GEORGIA','code'=>'995'),
			'GH'=>array('name'=>'GHANA','code'=>'233'),
			'GI'=>array('name'=>'GIBRALTAR','code'=>'350'),
			'GL'=>array('name'=>'GREENLAND','code'=>'299'),
			'GM'=>array('name'=>'GAMBIA','code'=>'220'),
			'GN'=>array('name'=>'GUINEA','code'=>'224'),
			'GQ'=>array('name'=>'EQUATORIAL GUINEA','code'=>'240'),
			'GR'=>array('name'=>'GREECE','code'=>'30'),
			'GT'=>array('name'=>'GUATEMALA','code'=>'502'),
			'GU'=>array('name'=>'GUAM','code'=>'1671'),
			'GW'=>array('name'=>'GUINEA-BISSAU','code'=>'245'),
			'GY'=>array('name'=>'GUYANA','code'=>'592'),
			'HK'=>array('name'=>'HONG KONG','code'=>'852'),
			'HN'=>array('name'=>'HONDURAS','code'=>'504'),
			'HR'=>array('name'=>'CROATIA','code'=>'385'),
			'HT'=>array('name'=>'HAITI','code'=>'509'),
			'HU'=>array('name'=>'HUNGARY','code'=>'36'),
			'ID'=>array('name'=>'INDONESIA','code'=>'62'),
			'IE'=>array('name'=>'IRELAND','code'=>'353'),
			'IL'=>array('name'=>'ISRAEL','code'=>'972'),
			'IM'=>array('name'=>'ISLE OF MAN','code'=>'44'),
			'IN'=>array('name'=>'INDIA','code'=>'91'),
			'IQ'=>array('name'=>'IRAQ','code'=>'964'),
			'IR'=>array('name'=>'IRAN, ISLAMIC REPUBLIC OF','code'=>'98'),
			'IS'=>array('name'=>'ICELAND','code'=>'354'),
			'IT'=>array('name'=>'ITALY','code'=>'39'),
			'JM'=>array('name'=>'JAMAICA','code'=>'1876'),
			'JO'=>array('name'=>'JORDAN','code'=>'962'),
			'JP'=>array('name'=>'JAPAN','code'=>'81'),
			'KE'=>array('name'=>'KENYA','code'=>'254'),
			'KG'=>array('name'=>'KYRGYZSTAN','code'=>'996'),
			'KH'=>array('name'=>'CAMBODIA','code'=>'855'),
			'KI'=>array('name'=>'KIRIBATI','code'=>'686'),
			'KM'=>array('name'=>'COMOROS','code'=>'269'),
			'KN'=>array('name'=>'SAINT KITTS AND NEVIS','code'=>'1869'),
			'KP'=>array('name'=>'KOREA DEMOCRATIC PEOPLES REPUBLIC OF','code'=>'850'),
			'KR'=>array('name'=>'KOREA REPUBLIC OF','code'=>'82'),
			'KW'=>array('name'=>'KUWAIT','code'=>'965'),
			'KY'=>array('name'=>'CAYMAN ISLANDS','code'=>'1345'),
			'KZ'=>array('name'=>'KAZAKSTAN','code'=>'7'),
			'LA'=>array('name'=>'LAO PEOPLES DEMOCRATIC REPUBLIC','code'=>'856'),
			'LB'=>array('name'=>'LEBANON','code'=>'961'),
			'LC'=>array('name'=>'SAINT LUCIA','code'=>'1758'),
			'LI'=>array('name'=>'LIECHTENSTEIN','code'=>'423'),
			'LK'=>array('name'=>'SRI LANKA','code'=>'94'),
			'LR'=>array('name'=>'LIBERIA','code'=>'231'),
			'LS'=>array('name'=>'LESOTHO','code'=>'266'),
			'LT'=>array('name'=>'LITHUANIA','code'=>'370'),
			'LU'=>array('name'=>'LUXEMBOURG','code'=>'352'),
			'LV'=>array('name'=>'LATVIA','code'=>'371'),
			'LY'=>array('name'=>'LIBYAN ARAB JAMAHIRIYA','code'=>'218'),
			'MA'=>array('name'=>'MOROCCO','code'=>'212'),
			'MC'=>array('name'=>'MONACO','code'=>'377'),
			'MD'=>array('name'=>'MOLDOVA, REPUBLIC OF','code'=>'373'),
			'ME'=>array('name'=>'MONTENEGRO','code'=>'382'),
			'MF'=>array('name'=>'SAINT MARTIN','code'=>'1599'),
			'MG'=>array('name'=>'MADAGASCAR','code'=>'261'),
			'MH'=>array('name'=>'MARSHALL ISLANDS','code'=>'692'),
			'MK'=>array('name'=>'MACEDONIA, THE FORMER YUGOSLAV REPUBLIC OF','code'=>'389'),
			'ML'=>array('name'=>'MALI','code'=>'223'),
			'MM'=>array('name'=>'MYANMAR','code'=>'95'),
			'MN'=>array('name'=>'MONGOLIA','code'=>'976'),
			'MO'=>array('name'=>'MACAU','code'=>'853'),
			'MP'=>array('name'=>'NORTHERN MARIANA ISLANDS','code'=>'1670'),
			'MR'=>array('name'=>'MAURITANIA','code'=>'222'),
			'MS'=>array('name'=>'MONTSERRAT','code'=>'1664'),
			'MT'=>array('name'=>'MALTA','code'=>'356'),
			'MU'=>array('name'=>'MAURITIUS','code'=>'230'),
			'MV'=>array('name'=>'MALDIVES','code'=>'960'),
			'MW'=>array('name'=>'MALAWI','code'=>'265'),
			'MX'=>array('name'=>'MEXICO','code'=>'52'),
			'MY'=>array('name'=>'MALAYSIA','code'=>'60'),
			'MZ'=>array('name'=>'MOZAMBIQUE','code'=>'258'),
			'NA'=>array('name'=>'NAMIBIA','code'=>'264'),
			'NC'=>array('name'=>'NEW CALEDONIA','code'=>'687'),
			'NE'=>array('name'=>'NIGER','code'=>'227'),
			'NG'=>array('name'=>'NIGERIA','code'=>'234'),
			'NI'=>array('name'=>'NICARAGUA','code'=>'505'),
			'NL'=>array('name'=>'NETHERLANDS','code'=>'31'),
			'NO'=>array('name'=>'NORWAY','code'=>'47'),
			'NP'=>array('name'=>'NEPAL','code'=>'977'),
			'NR'=>array('name'=>'NAURU','code'=>'674'),
			'NU'=>array('name'=>'NIUE','code'=>'683'),
			'NZ'=>array('name'=>'NEW ZEALAND','code'=>'64'),
			'OM'=>array('name'=>'OMAN','code'=>'968'),
			'PA'=>array('name'=>'PANAMA','code'=>'507'),
			'PE'=>array('name'=>'PERU','code'=>'51'),
			'PF'=>array('name'=>'FRENCH POLYNESIA','code'=>'689'),
			'PG'=>array('name'=>'PAPUA NEW GUINEA','code'=>'675'),
			'PH'=>array('name'=>'PHILIPPINES','code'=>'63'),
			'PK'=>array('name'=>'PAKISTAN','code'=>'92'),
			'PL'=>array('name'=>'POLAND','code'=>'48'),
			'PM'=>array('name'=>'SAINT PIERRE AND MIQUELON','code'=>'508'),
			'PN'=>array('name'=>'PITCAIRN','code'=>'870'),
			'PR'=>array('name'=>'PUERTO RICO','code'=>'1'),
			'PT'=>array('name'=>'PORTUGAL','code'=>'351'),
			'PW'=>array('name'=>'PALAU','code'=>'680'),
			'PY'=>array('name'=>'PARAGUAY','code'=>'595'),
			'QA'=>array('name'=>'QATAR','code'=>'974'),
			'RO'=>array('name'=>'ROMANIA','code'=>'40'),
			'RS'=>array('name'=>'SERBIA','code'=>'381'),
			'RU'=>array('name'=>'RUSSIAN FEDERATION','code'=>'7'),
			'RW'=>array('name'=>'RWANDA','code'=>'250'),
			'SA'=>array('name'=>'SAUDI ARABIA','code'=>'966'),
			'SB'=>array('name'=>'SOLOMON ISLANDS','code'=>'677'),
			'SC'=>array('name'=>'SEYCHELLES','code'=>'248'),
			'SD'=>array('name'=>'SUDAN','code'=>'249'),
			'SE'=>array('name'=>'SWEDEN','code'=>'46'),
			'SG'=>array('name'=>'SINGAPORE','code'=>'65'),
			'SH'=>array('name'=>'SAINT HELENA','code'=>'290'),
			'SI'=>array('name'=>'SLOVENIA','code'=>'386'),
			'SK'=>array('name'=>'SLOVAKIA','code'=>'421'),
			'SL'=>array('name'=>'SIERRA LEONE','code'=>'232'),
			'SM'=>array('name'=>'SAN MARINO','code'=>'378'),
			'SN'=>array('name'=>'SENEGAL','code'=>'221'),
			'SO'=>array('name'=>'SOMALIA','code'=>'252'),
			'SR'=>array('name'=>'SURINAME','code'=>'597'),
			'ST'=>array('name'=>'SAO TOME AND PRINCIPE','code'=>'239'),
			'SV'=>array('name'=>'EL SALVADOR','code'=>'503'),
			'SY'=>array('name'=>'SYRIAN ARAB REPUBLIC','code'=>'963'),
			'SZ'=>array('name'=>'SWAZILAND','code'=>'268'),
			'TC'=>array('name'=>'TURKS AND CAICOS ISLANDS','code'=>'1649'),
			'TD'=>array('name'=>'CHAD','code'=>'235'),
			'TG'=>array('name'=>'TOGO','code'=>'228'),
			'TH'=>array('name'=>'THAILAND','code'=>'66'),
			'TJ'=>array('name'=>'TAJIKISTAN','code'=>'992'),
			'TK'=>array('name'=>'TOKELAU','code'=>'690'),
			'TL'=>array('name'=>'TIMOR-LESTE','code'=>'670'),
			'TM'=>array('name'=>'TURKMENISTAN','code'=>'993'),
			'TN'=>array('name'=>'TUNISIA','code'=>'216'),
			'TO'=>array('name'=>'TONGA','code'=>'676'),
			'TR'=>array('name'=>'TURKEY','code'=>'90'),
			'TT'=>array('name'=>'TRINIDAD AND TOBAGO','code'=>'1868'),
			'TV'=>array('name'=>'TUVALU','code'=>'688'),
			'TW'=>array('name'=>'TAIWAN, PROVINCE OF CHINA','code'=>'886'),
			'TZ'=>array('name'=>'TANZANIA, UNITED REPUBLIC OF','code'=>'255'),
			'UA'=>array('name'=>'UKRAINE','code'=>'380'),
			'UG'=>array('name'=>'UGANDA','code'=>'256'),
			'US'=>array('name'=>'UNITED STATES','code'=>'1'),
			'UY'=>array('name'=>'URUGUAY','code'=>'598'),
			'UZ'=>array('name'=>'UZBEKISTAN','code'=>'998'),
			'VA'=>array('name'=>'HOLY SEE (VATICAN CITY STATE)','code'=>'39'),
			'VC'=>array('name'=>'SAINT VINCENT AND THE GRENADINES','code'=>'1784'),
			'VE'=>array('name'=>'VENEZUELA','code'=>'58'),
			'VG'=>array('name'=>'VIRGIN ISLANDS, BRITISH','code'=>'1284'),
			'VI'=>array('name'=>'VIRGIN ISLANDS, U.S.','code'=>'1340'),
			'VN'=>array('name'=>'VIET NAM','code'=>'84'),
			'VU'=>array('name'=>'VANUATU','code'=>'678'),
			'WF'=>array('name'=>'WALLIS AND FUTUNA','code'=>'681'),
			'WS'=>array('name'=>'SAMOA','code'=>'685'),
			'XK'=>array('name'=>'KOSOVO','code'=>'381'),
			'YE'=>array('name'=>'YEMEN','code'=>'967'),
			'YT'=>array('name'=>'MAYOTTE','code'=>'262'),
			'ZA'=>array('name'=>'SOUTH AFRICA','code'=>'27'),
			'ZM'=>array('name'=>'ZAMBIA','code'=>'260'),
			'ZW'=>array('name'=>'ZIMBABWE','code'=>'263')
		);
	
	if($request_type == "clean_talk"){
		$country_name = isset($countryArray[$country_code]) ? $countryArray[$country_code]['name'] : '';
		
		return $country_name;
	}else{
		$country_phone_code = isset($countryArray[$country_code]) ? $countryArray[$country_code]['code'] : '';
		
		return $country_phone_code;
	}
	
	
	
}


public function appointment_calendar_api(){
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	$dojo_calendar_api = $this->query_model->getbySpecific('tbl_dojo_calendar_api', 'id', 1);
	
	$result = array();
	$result['type'] = 0;
	$result['calendar_api'] = 'dojo_calendar';
	$result['multi_contact_email_checkbox'] = 0;
	$result['multi_calendar_check'] = 0;
	$result['multi_calendar_allowed_check'] = 0;
	$result['multi_location_allowed_checkbox'] = 0;
	
	if($nylas_calendar_api[0]->type == 1){
		$result['type'] = 1;
		$result['calendar_api'] = 'nylas_calendar';
		$result['multi_contact_email_checkbox'] = $nylas_calendar_api[0]->multi_contact_email_checkbox;
		$result['multi_calendar_check'] = $nylas_calendar_api[0]->multi_calendar_check;
	}elseif($dojo_calendar_api[0]->type == 1){
		$result['type'] = 1;
		$result['calendar_api'] = 'dojo_calendar';
		$result['multi_contact_email_checkbox'] = $dojo_calendar_api[0]->multi_contact_email_checkbox;
		$result['multi_calendar_check'] = $dojo_calendar_api[0]->multi_calendar_check;
		$result['multi_calendar_allowed_check'] = $dojo_calendar_api[0]->multi_calendar_allowed_checkbox;
		$result['multi_location_allowed_checkbox'] = $dojo_calendar_api[0]->multi_location_allowed_checkbox;
		$result['is_exclude_programs'] = $dojo_calendar_api[0]->is_exclude_programs;
	}
	
	return $result;
}


public function getMailChimpTemplateLists(){
		
		$data['detail'] =  $this->query_model->getbySpecific('tblmailchimp', 'id', 1);
		
		if(!empty($data['detail'])){
			$data['detail'] = $data['detail'][0];
		} else{
			$data['detail'] = array();
		}
		
		$this->load->library('mailchimp_library');	
		$mailchimp  = new Mailchimp_library($data['detail']->api_key);
		
		$datacenter = explode('-',$data['detail']->api_key);
		$datacenter = isset($datacenter[1]) ? $datacenter[1] : 'us9';
	
		$tamplete_lists_data = $this->getMailChampData('https://'.$datacenter.'.api.mailchimp.com/3.0/lists?offset=0&count=100',$data['detail']->api_key,$data['detail']->email,$data['detail']->first_name);
		
		$listsArray = array();
			$i = 1;
			if(isset($tamplete_lists_data->lists)){
				foreach($tamplete_lists_data->lists as $template_list){
					$listsArray[$i]['id'] = $template_list->id;
					$listsArray[$i]['name'] = $template_list->name;
					
					$i++;
				}
			}
			
		return  $listsArray;
}


	// other relative function to apis		
	
public function getMailChampData($url, $apikey, $email, $fname){

		
	//$apikey = '38416ee8dfba9d6ccf0f8359705cbb5c-us9';
	//$email = 'info@websitedojo.com';
	$auth = base64_encode( 'user:'.$apikey );
	$datacenter = explode('-',$apikey);
	$datacenter = isset($datacenter[1]) ? $datacenter[1] : 'us9';
	

	$data = array(
		'apikey'        => $apikey,
		'email_address' => $email,
		'status'        => 'subscribed',
		'merge_fields'  => array(
			'FNAME' => $fname
		)
	);
	$json_data = json_encode($data);
	//https://us9.api.mailchimp.com/3.0/campaigns?offset=0&count=10
	 $ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, 'https://'.$datacenter.'.api.mailchimp.com/3.0/lists?offset=0&count=1000');
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Authorization: Basic '.$auth));
	curl_setopt($ch, CURLOPT_USERAGENT, 'PHP-MCAPI/2.0');
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
	curl_setopt($ch, CURLOPT_TIMEOUT, 4000);
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);                                                                                                                  

	 $result = curl_exec($ch);
	$err = curl_error($ch);
	
	curl_close($ch);
	
	if($err){
		  echo "cURL Error #:" . $err;
	}else{
		//echo 'result=>'.$result; die;
		return json_decode($result);
	}
}

	
public function checkIpAddressIsBlacklisted(){
	
	 //$ipAddress = $this->query_model->getCountryNameToIpAddress();
	 //$client_ip_address = isset($ipAddress['client_ip_address']) ? $ipAddress['client_ip_address'] : '';
	 
	 $client_ip_address = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
	
	 $siteformData = $this->getFormDataForBlacklist($_POST);
	 $siteformData['ip_address'] = $client_ip_address;
	 
	$blacklist_response = $this->isDataBlacklisted($siteformData);
	// $is_blacklisted = !empty($client_ip_address) ? $this->getIpAddressRecord($client_ip_address) : 0;
	
	//return $is_blacklisted;
	return $blacklist_response;
}



public function getFormDataForBlacklist($data){
		
	$result = array();
	
		if(isset($data['form_email_2'])){
			$result['email'] = $data['form_email_2'];
		}else{
			$result['email'] = $data['email'];
		} 
		$result['phone'] = isset($data['phone']) ? $data['phone'] : '';
		
		if(isset($data['bday_email']) && !empty($data['bday_email'])){
			$result['email'] = $data['bday_email'];
		}
		
		if(isset($data['bday_phone']) && !empty($data['bday_phone'])){
			$result['phone'] = $data['bday_phone'];
		}
		
		
	return $result;
}

public function isDataBlacklisted($data = array()){
	
	$response = array();
	$response['is_blacklisted'] = 0;
	$blacklisted_types = array();
	
	$request_data = array('email' => 'Email','ip_address'=>'Ip Address','phone'=>'Phone Number');
	
	foreach($request_data as $key => $value){
		
		if(isset($data[$key]) && !empty($data[$key])){
			$this->db->limit(1);
			$this->db->where('blacklist_value',$data[$key]);
			$blacklist_record = $this->query_model->getBySpecific('tbl_blacklist_ips','type',$value);
			
			if(!empty($blacklist_record)){
				$response['blacklisted_types'][$key] = $value;
				$response['is_blacklisted'] = 1;
			}
		}
	}
	
	return $response;
	
}

public function getIpAddressRecord($client_ip_address = ""){
	
	$is_blacklisted = 0;
	
	if(!empty($client_ip_address)){
		$domain_url = 'http://localhost/dojo_vimeo_v1/';
			
		if($_SERVER['HTTP_HOST'] != "localhost"){
			
			$domain_url = 'https://marketing-tutorials.dojoonlinemarketing.com/';
		}
		
		$url = $domain_url.'site/get_ip_record?client_ip_address='.$client_ip_address;
		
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
			
			$is_blacklisted = (isset($result->is_blacklisted) && $result->is_blacklisted == 1) ? 1 : 0;
			
		}
	}
	
	return $is_blacklisted;
}
		

public function sendFbEventConversion($data, $leadData = array(),$extraContentArr = array()){
		
		$formData = $this->setFormDataValueInFormat($data);
		
		$fb_conversion_result = $this->query_model->getbyTable("tbl_fb_conversion");
		
		if (!empty($fb_conversion_result) && $fb_conversion_result[0]->type == 1) {
			
			$fbConversionArr = array();
			$fbConversionArr['api_version'] = $fb_conversion_result[0]->api_version;

			if($fb_conversion_result[0]->multi_fb_conversion_check == 1 ){
				if(isset($formData['selected_location_id']) && !empty($formData['selected_location_id'])){
					
					$this->db->select(array('id','fb_conversion_pixel_id','fb_conversion_access_token'));
					$contact_detail = $this->query_model->getbySpecific('tblcontact','id',$formData['selected_location_id']);
					if(!empty($contact_detail)){
						$fbConversionArr['pixel_id'] = $contact_detail[0]->fb_conversion_pixel_id;
						$fbConversionArr['access_token'] = $contact_detail[0]->fb_conversion_access_token;
						
					}
				}
				
			}else{

					$fbConversionArr['pixel_id'] = $fb_conversion_result[0]->pixel_id;
					$fbConversionArr['access_token'] = $fb_conversion_result[0]->access_token;
			}
			
			$pixel_id = (isset($fbConversionArr['pixel_id']) && !empty($fbConversionArr['pixel_id'])) ? $fbConversionArr['pixel_id'] : '';
			$access_token = (isset($fbConversionArr['access_token']) && !empty($fbConversionArr['access_token'])) ? $fbConversionArr['access_token'] : '';
			$api_version = (isset($fbConversionArr['api_version']) && !empty($fbConversionArr['api_version'])) ? $fbConversionArr['api_version'] : '';
			
			if(!empty($api_version) && !empty($pixel_id) && !empty($access_token)){
				
				date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
				
				$page_url = isset($data['page_url']) ? $data['page_url'] : '';
				$page_url = $this->query_model->reconstruct_url($page_url);
				$page_url = $this->query_model->getFormPageUrl($page_url,$data);
				$page_url = ($page_url != "/") ? $page_url : '';
				$site_currency_type = $this->query_model->getSiteCurrencyType();
				
				$lead_type = (isset($leadData['lead_type']) && !empty($leadData['lead_type'])) ? $leadData['lead_type'] : '';
				$lead_id = (isset($leadData['lead_id']) && !empty($leadData['lead_id'])) ? $leadData['lead_id'] : '';
				$email = (isset($formData['email']) && !empty($formData['email'])) ? hash('sha256', $formData['email']) : '';
				$phone = (isset($formData['phone']) && !empty($formData['phone'])) ? hash('sha256', $formData['phone']) : '';
				
				$full_name = (isset($formData['name']) && !empty($formData['name'])) ? trim($formData['name']) : '';
				
				$first_name = 'Website Dojo';
				$last_name = 'Leads';
				if(!empty($full_name)){
					$user_full_name = explode(' ',$full_name);
					$first_name = (isset($user_full_name[0]) && !empty($user_full_name[0])) ? $user_full_name[0] : $first_name;
					
					if(!empty($user_full_name)){
						unset($user_full_name[0]);
					}
					$last_name = !empty($user_full_name) ? implode(' ',$user_full_name) : $last_name;
				}
				
				$first_name = (isset($first_name) && !empty($first_name)) ? hash('sha256', $first_name) : '';
				$last_name = (isset($last_name) && !empty($last_name)) ? hash('sha256', $last_name) : '';
				
				$order_title = (isset($extraContentArr['name']) && !empty($extraContentArr['name'])) ? $extraContentArr['name'] : '';
				$order_grand_total = (isset($extraContentArr['grand_total']) && !empty($extraContentArr['grand_total'])) ? $extraContentArr['grand_total'] : 0;
				$order_amount = (isset($extraContentArr['amount']) && !empty($extraContentArr['amount'])) ? $extraContentArr['amount'] : 0;
				$order_type = (isset($extraContentArr['type']) && !empty($extraContentArr['type'])) ? $extraContentArr['type'] : '';
				$order_coupon_name = (isset($extraContentArr['coupon_name']) && !empty($extraContentArr['coupon_name'])) ? $extraContentArr['coupon_name'] : '';
				$order_coupon_discount = (isset($extraContentArr['coupon_discount']) && !empty($extraContentArr['coupon_discount'])) ? $extraContentArr['coupon_discount'] : 0;
				
				$lead_type = ($lead_type == "trial_forms") ? 'paid_trial' : $lead_type;
				$eventNames = array('opt_in_form'=>'Opt-In','free_trial'=>'Free Trial','paid_trial'=>'Paid Trial','trial_upsell'=>'Trial Upsell');
				$selected_event_name = (isset($eventNames[$lead_type])) ? $eventNames[$lead_type] : '';
				
				if($lead_type == "free_trial" || $lead_type == "paid_trial"){
					$trial_offer_cat_id = (isset($data['trial_offer_cat_id']) && !empty($data['trial_offer_cat_id'])) ? $data['trial_offer_cat_id'] : '';
					
					if(!empty($trial_offer_cat_id)){
						$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
						$isUniqueSpecialOffer = $this->query_model->isUniqueSpecialOffer();
						
						if($isUniqueSpecialOffer == 1){
							$this->db->where("type", "trial_offer");
						}
						$this->db->select(array('id','name','slug'));
						$trial_category = $this->query_model->getbySpecific("$tbl_onlinespecial_categories",'id',$trial_offer_cat_id);
						if(!empty($trial_category)){
							
							$page_url = '/trial-offer/'.$trial_category[0]->slug;
							
						}
					}
				} 
				
				if($lead_type == "trial_upsell"){
					$this->db->select(array('amount','upsells_title','is_unique_trial','trial_id'));
					$order_upsell_detail = $this->query_model->getBySpecific('tblorders','id',$lead_id);
					
					if(!empty($order_upsell_detail)){
						$order_grand_total = !empty($order_upsell_detail) ? $order_upsell_detail[0]->amount : 0;
						$order_upsells_title = !empty($order_upsell_detail) ? $order_upsell_detail[0]->upsells_title : '';
						
						$tblspecialoffer = ($order_upsell_detail[0]->is_unique_trial == 1) ? 'tbl_unique_specialoffer' : 'tblspecialoffer';
						$this->db->select(array('offer_title','amount','trial','cat_id'));
						$offerDetail = $this->query_model->getBySpecific("$tblspecialoffer", 'id', $order_upsell_detail[0]->trial_id);
						
						if(!empty($offerDetail)){
							$order_title = !empty($offerDetail) ? $offerDetail[0]->offer_title : '';
							$trial_offer_type = (!empty($offerDetail) && $offerDetail[0]->trial == 1) ? 'Paid' : 'Free';
							
							$order_amount = $order_grand_total;
							$order_type = 'Upsell - PAID';
							
							
							$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
							$isUniqueSpecialOffer = $this->query_model->isUniqueSpecialOffer();
							
							if($isUniqueSpecialOffer == 1){
								$this->db->where("type", "trial_offer");
							}
							$this->db->select(array('id','name','slug'));
							$trial_category = $this->query_model->getbySpecific("$tbl_onlinespecial_categories",'id',$offerDetail[0]->cat_id);
							
							if(!empty($trial_category)){
								$page_url = '/trial-offer/'.$trial_category[0]->slug.'/'.$trial_offer_type.'-'.$order_upsell_detail[0]->trial_id.'/thank-you';
							}
						}
					}
					
					
					
				}
				
				$deviceInfo = $this->getDevicePlatform();
				
				$request_data = array();
				$request_data['data'] = array(
											array(
												'event_name'=>$selected_event_name.' Lead',
												'event_time'=> time(),
												'event_id'=>'event.id.'.$lead_id,
												'event_source_url'=> base_url().$page_url,
												'action_source'=>'website',
												'user_data'=> array(
																'client_ip_address' => $_SERVER['REMOTE_ADDR'],
																'client_user_agent' => $_SERVER['HTTP_USER_AGENT'],
																'fn' => array($first_name),
																'ln' => array($last_name),
																'em' => array($email),
																'ph' => array($phone),
																),
												'custom_data'=> array(
																'currency' => $site_currency_type,
																'value' => $order_grand_total,
																//'content_ids' => array("product.id.".$lead_id),
																//'content_type' => $selected_event_name,
																'content_name' => $lead_type,
																'order_id' => $lead_id,
																'trial_title' => $order_title,
																//'trial_amount' => $site_currency_type.$order_amount,
																'trial_type' => $order_type,
																'device_type' => $deviceInfo['device_type'],
																'device_platform' => $deviceInfo['device_platform'],
																
																//'order_coupon_name' => $order_coupon_name,
																//'order_coupon_discount' => $site_currency_type.$order_coupon_discount,
																),
											)
										);
										
				if($lead_type == "free_trial" || $lead_type == "paid_trial"){
					$request_data['data'][0]['custom_data']['trial_amount'] = $site_currency_type.$order_amount;
				}elseif($lead_type == "trial_upsell"){
					$request_data['data'][0]['custom_data']['trial_upsell'] = 'Yes';
					$request_data['data'][0]['custom_data']['upsell_title'] = $order_upsells_title;
					$request_data['data'][0]['custom_data']['upsell_amount'] = $site_currency_type.$order_amount;
					
					
				}					
				
				if($lead_type == "paid_trial"){
					$request_data['data'][0]['custom_data']['order_coupon_name'] = $order_coupon_name;
					$request_data['data'][0]['custom_data']['order_coupon_discount'] = $site_currency_type.$order_coupon_discount;
				}
				
				//echo 'https://graph.facebook.com/'.$api_version.'/'.$pixel_id.'/events?access_token='.$access_token;
				
				
				//echo json_encode($request_data); die;
			
				$curl = curl_init();
				curl_setopt_array($curl, array(
				  CURLOPT_URL => 'https://graph.facebook.com/'.$api_version.'/'.$pixel_id.'/events?access_token='.$access_token,
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => '',
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 0,
				  CURLOPT_FOLLOWLOCATION => true,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_SSL_VERIFYHOST => FALSE,
				  CURLOPT_SSL_VERIFYPEER => FALSE,
				  CURLOPT_CUSTOMREQUEST => 'POST',
				  CURLOPT_POSTFIELDS =>json_encode($request_data),
				  CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json'
				  ),
				));

				$response = curl_exec($curl);

				curl_close($curl);
				//echo $response;
			}
		}
		
		//die('stop');
}


public function getDevicePlatform(){
	
	$device_type = "Desktop";
	$device_platform = "Windows";
	
	if(isset($_SERVER["HTTP_USER_AGENT"]) && !empty($_SERVER["HTTP_USER_AGENT"])){
		
		// Check if the "mobile" word exists in User-Agent 
		$isMob = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "mobile")); 
		  
		// Check if the "tablet" word exists in User-Agent 
		$isTab = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "tablet")); 
		 
		// Platform check  
		$isWin = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "windows")); 
		$isAndroid = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "android")); 
		$isIPhone = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "iphone")); 
		$isIPad = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "ipad")); 
		$isIOS = $isIPhone || $isIPad;
		
		if($isMob){ 
			if($isTab){ 
				$device_type = "Tablet";
			}else{ 
				$device_type = "Mobile";
			} 
		}
		
		if($isIOS){ 
			$device_platform = "iOS";
		}elseif($isAndroid){ 
			$device_platform = "Android";
		}elseif($isWin){ 
			$device_platform =  'Windows'; 
		}
	}
	
	$result['device_type'] = $device_type;
	$result['device_platform'] = $device_platform;
	
	return $result;
}

public function checkDojoAIApiIsActive(){
	$result = 0;
	$dojoAIApi = $this->query_model->getBySpecific('tbl_dojo_ai_api','id',1);
	
	if(!empty($dojoAIApi)){
		if($dojoAIApi[0]->type == 1 && !empty($dojoAIApi[0]->access_token)){
			$result = 1;
		}
	}
	
	return $result;
}





public function sendWebhookEmailFromSparkpostApi($postData, $leadData = array()){
		
		$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
		$elasticEmailDetail =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
		
		$is_email_api_active = 0;
		if(!empty($sparkPostDetail) && $sparkPostDetail[0]->type == 1 ){
			$is_email_api_active = 1;
		}elseif(!empty($elasticEmailDetail) && $elasticEmailDetail[0]->type == 1 ){
			$is_email_api_active = 1;
		}
		
		
		if($is_email_api_active == 1 ){
			
			
			$formData = $this->query_model->setFormDataValueInFormat($postData);
			
			$is_webhook_request = (isset($leadData['is_webhook_request']) && !empty($leadData['is_webhook_request'])) ? 1 : 0;
			$recived_webhook_tag = (isset($leadData['recived_webhook_tag']) && !empty($leadData['recived_webhook_tag'])) ? $leadData['recived_webhook_tag'] : '';
			
			
			if($is_webhook_request == 1 && !empty($recived_webhook_tag)){
				
				$check_active_email_api = $this->query_model->checkActiveEmailApi();
				//echo '<pre>check_active_email_api'; print_r($check_active_email_api); die;
				$flow_table_name = (isset($check_active_email_api['flow_table_name']) && !empty($check_active_email_api['flow_table_name'])) ? $check_active_email_api['flow_table_name'] : '';
				
				$template_table_name = (isset($check_active_email_api['template_table_name']) && !empty($check_active_email_api['template_table_name'])) ? $check_active_email_api['template_table_name'] : '';
				
				//$recived_webhook_tag = "Adult";
				$this->db->where('is_calendar_flow',0);
				$this->db->like('title',$recived_webhook_tag);
				$sparkpost_mail_flow = $this->query_model->getBySpecific($flow_table_name,'status',1);
				
				$sparkpost_mail_flow_id = !empty($sparkpost_mail_flow) ? $sparkpost_mail_flow[0]->id : 0;
				
				if(!empty($sparkpost_mail_flow_id)){
					
					//$sparkpost_mail_flow = $this->query_model->getBySpecific('tbl_sparkpost_mail_flows','id',$formModelDetail[0]->sparkpost_mail_flow_id);
					
					$sparkpost_mail_flow = $this->query_model->getBySpecific($flow_table_name,'id',$sparkpost_mail_flow_id);
					
					if(!empty($sparkpost_mail_flow)){
						
		
						date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
						
						$selected_location_id = (isset($formData['selected_location_id']) && !empty($formData['selected_location_id'])) ? $formData['selected_location_id'] : 0;
						
						$multi_elastic_result = $this->query_model->elasticEmailSingleOrMultiLocation($selected_location_id);
						
						
						$sparkPostUserArr = array();
						$sparkPostUserArr['name'] = (isset($formData['name']) && !empty($formData['name'])) ? $formData['name'] : '';
						$sparkPostUserArr['email'] =  (isset($formData['email']) && !empty($formData['email'])) ? $formData['email'] : '';
						$sparkPostUserArr['lead_type'] = (isset($leadData['lead_type']) && !empty($leadData['lead_type'])) ? $leadData['lead_type'] : '';
						$sparkPostUserArr['lead_id'] = (isset($leadData['lead_id']) && !empty($leadData['lead_id'])) ? $leadData['lead_id'] : '';
						$sparkPostUserArr['mail_flow_id'] = $sparkpost_mail_flow[0]->id;
						
						$mail_template_type = ($sparkPostUserArr['lead_type'] == "trial_forms") ? 'paid_trial_purchased' : 'day_1';
						
						/*if($mail_template_type == "day_1"){
							if(isset($_POST['trial_offer_cat_id']) && !empty($_POST['trial_offer_cat_id'])){
								if(isset($_POST['trial_id']) && !empty($_POST['trial_id'])){
									if(isset($formData['trial_type']) && $formData['trial_type'] == "Free"){
										$mail_template_type = 'free_trial_purchased';
									}
								}
							}
						}*/
						
						//echo $mail_template_type; die;
						$sparkPostUserArr['mail_template_type'] = $mail_template_type;
						$sparkPostUserArr['email_flows_status'] = 'pending';
						$sparkPostUserArr['created'] = date('Y-m-d H:i:s');
						$sparkPostUserArr['last_updated_date'] = date('Y-m-d H:i:s');
						
						$sparkPostUserArr['email_api'] = $check_active_email_api['active_api'];
						if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
							$sparkPostUserArr['location_id'] = $multi_elastic_result['location_id'];
						}else{
							$sparkPostUserArr['location_id'] = 0;
						}
						
						
						if(!empty($sparkPostUserArr['email']) && !empty($sparkpost_mail_flow[0]->id)){
							
							
							$this->db->select(array('id','name','email','mail_template_type','email_flows_status','is_stop_mail'));
							$this->db->where('mail_flow_id',$sparkpost_mail_flow[0]->id);
							$this->db->where('email_api',$check_active_email_api['active_api']);
							$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$sparkPostUserArr['email']);
							
							if(!empty($sparkpost_user_detail) && $multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
								
								$updateUserData = array();
								$updateUserData['location_id'] = $multi_elastic_result['location_id'];
								$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_detail[0]->id, $updateUserData);
								
								$this->db->select(array('id','name','email','mail_template_type','email_flows_status','is_stop_mail'));
								$this->db->where('mail_flow_id',$sparkpost_mail_flow[0]->id);
								$this->db->where('email_api',$check_active_email_api['active_api']);
								$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$sparkPostUserArr['email']);
							}
							
							if(empty($sparkpost_user_detail)){
								
								$this->query_model->insertData('tbl_sparkpost_mail_users',$sparkPostUserArr);
								$sparkpost_user_id = $this->db->insert_id();
								
								$user_type = "add";
								
								$this->db->select(array('id','name','email'));
								$this->db->where('mail_flow_id',$sparkpost_mail_flow[0]->id);
								$this->db->where('email_api',$check_active_email_api['active_api']);
								$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$sparkPostUserArr['email']);
							}else{
								
								/*if($mail_template_type != "paid_trial_purchased" && $mail_template_type != "free_trial_purchased" ){
									
									if($sparkpost_user_detail[0]->email_flows_status == "all_sent" && $sparkpost_user_detail[0]->is_stop_mail == 1){
										$updateSparkpostUserData = array();
										$updateSparkpostUserData['mail_template_type'] = $mail_template_type;
										$updateSparkpostUserData['email_flows_status'] = 'pending';
										$updateSparkpostUserData['is_stop_mail'] = 0;
										$updateSparkpostUserData['lead_type'] = $sparkPostUserArr['lead_type'];
										$updateSparkpostUserData['lead_id'] = $sparkPostUserArr['lead_id'];
										$updateSparkpostUserData['created'] = date('Y-m-d H:i:s');
										$updateSparkpostUserData['last_updated_date'] = date('Y-m-d H:i:s');
										$updateSparkpostUserData['email_api'] = $check_active_email_api['active_api'];
										if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
											$updateSparkpostUserData['location_id'] = $multi_elastic_result['location_id'];
										}else{
											$updateSparkpostUserData['location_id'] = 0;
										}
										
										$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_detail[0]->id, $updateSparkpostUserData);
									}else{
										
										if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
											$updateSparkpostUserData['location_id'] = $multi_elastic_result['location_id'];
										}else{
											$updateSparkpostUserData['location_id'] = 0;
										}
										$updateSparkpostUserData['last_updated_date'] = date('Y-m-d H:i:s');
										$updateSparkpostUserData['email_api'] = $check_active_email_api['active_api'];
										$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_detail[0]->id, $updateSparkpostUserData);
									}
									
								} */
								
								
								$sparkpost_user_id = $sparkpost_user_detail[0]->id;
								$user_type = "edit"; 
							}
							
							if(!empty($sparkpost_user_id)){
								
								$this->db->where('status',1);
								$this->db->where('template_type',$mail_template_type);
								$sparkpost_mail_template = $this->query_model->getBySpecific($template_table_name,'mail_flow_id',$sparkpost_mail_flow[0]->id);
								
								if(!empty($sparkpost_mail_template)){
									
									
									$mail_subject = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->subject);
									
									$mail_template = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->description);
									
									$requestData = array(
															'recipient_name' => $sparkPostUserArr['name'],
															'recipient_email' => $sparkPostUserArr['email'],
															'subject' => $mail_subject,
															'mail_template' => $mail_template,
															'mail_template_id' => $sparkpost_mail_template[0]->template_id,
															'template_id' => $sparkpost_mail_template[0]->id,
															'sparkpost_user_id' => $sparkpost_user_id,
															);
										
									//echo '<pre>requestData'; print_r($requestData); die;	
										
									if($check_active_email_api['active_api'] == "elastic_mail"){
										
										$this->load->model("elastic_mail_model");
										
										$request_result = $this->elastic_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
									}else{
										$this->load->model("sparkpost_mail_model");
										
										$request_result = $this->sparkpost_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
									}
									
									
									
									if(isset($request_result['response']) && $request_result['response'] == 1){
										
										if(isset($request_result['email_id']) && !empty($request_result['email_id'])){
											$insertData = array();
											$insertData['user_id'] = $sparkpost_user_id;
											$insertData['sent_email_id'] = $request_result['email_id'];
											$insertData['transaction_id'] = isset($request_result['transaction_id']) ? $request_result['transaction_id'] : '';
											$insertData['is_rejected_email'] = isset($request_result['is_rejected_email']) ? $request_result['is_rejected_email'] : 0;
											$insertData['is_accepted_email'] = isset($request_result['is_accepted_email']) ? $request_result['is_accepted_email'] : 1;
											$insertData['mail_flow_id'] = $sparkpost_mail_flow[0]->id;
											$insertData['mail_template_type'] = $mail_template_type;
											$insertData['created'] = date('Y-m-d H:i:s');
											//echo '<pre>insertData'; print_r($insertData); die;
											$this->query_model->insertData('tbl_sparkpost_sent_mails', $insertData);
										}
									}
								
								/*	if($mail_template_type == "paid_trial_purchased" || $mail_template_type == "free_trial_purchased"){
										$updateData = array();
										$updateData['mail_template_type']  = $mail_template_type;
										$updateData['email_flows_status']  = 'all_sent';
										$updateData['is_stop_mail']  = 1;
										$updateData['lead_type'] = $sparkPostUserArr['lead_type'];
										$updateData['lead_id'] = $sparkPostUserArr['lead_id'];
										$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_id, $updateData);
									}*/
									
									
								}
								
								
							}
						}
					}
					
					
				}else{
					//die('program category not connected to sparkpost flow');
				}
				
			}
			
			
		}
	}
	
	

public function getOrderLeadSource($lead_type,$lead_id){
	$lead_source = '';
	
	if(!empty($lead_type) && !empty($lead_id)){
		
		if($lead_type == "email_opt_in" || $lead_type == "free_trial" || $lead_type == "paid_trial" || $lead_type == "upsell_trial"){
			$this->db->select(array('id','lead_source'));
			$order_detail = $this->query_model->getBySpecific('tblorders','id',$lead_id);
			
			if(!empty($order_detail)){
				if($order_detail[0]->lead_source == "facebook"){
					$lead_source = 'FB Lead';
				}elseif($order_detail[0]->lead_source == "Hub" || $order_detail[0]->lead_source == "Fb Lead (Hub)"){
					$lead_source = $order_detail[0]->lead_source;
				}
				
			}
		}
	}
	return $lead_source;
}
	

public function is_active_bulk_email_api(){
	
	$this->db->select(array('type','send_bulk_mails'));
	$elasticEmailApi = $this->query_model->getBySpecific('tbl_elastic_mail','id',1);
	
	$result = (!empty($elasticEmailApi) && $elasticEmailApi[0]->type == 1 && $elasticEmailApi[0]->send_bulk_mails == 1) ? 1 : 0;
	
	return $result;
}



public function get_site_title($site_title){
	
	$new_site_url = $site_title;
	
	if(!empty($site_title)){
		$this->db->select('show_span_site_title');
		$meta_variable = $this->query_model->getBySpecific('tblmetavariable','id',1);
		
		if(isset($meta_variable[0]->show_span_site_title) && $meta_variable[0]->show_span_site_title == 1){
			$words = explode(' ', $site_title);
			
			$words[0] = '<span>' . $words[0] . '</span>';
			$new_site_url = implode(' ', $words);
			
		}
	}
	
	return $new_site_url;
}



public function is_country_blocked(){
	
	/*$is_blocked_country = 0;
	
	$this->db->select('allow_countries');
	$allow_countries = $this->query_model->getbyTable("tblsite");
	
	if($allow_countries[0]->allow_countries == 1){
		$ipAddress = $this->query_model->getCountryNameToIpAddress();
		$ipAddressCountry = isset($ipAddress['client_country_name']) ? $ipAddress['client_country_name'] : '';
		
		if(!empty($ipAddressCountry)){
			$this->db->where('status',1);
			$this->db->where('country_name',$ipAddressCountry);
			$country_record = $this->query_model->getByTable("tbl_countries");
			
			$is_blocked_country = empty($country_record) ? 1 : 0;
			
		}
	}
	
	if($is_blocked_country == 1){
		 $this->load->view('blocked_country_page'); die;
	}*/
}



/*public function createTwilioMessagesWebhook($twilio, $chat_conversation_sid = ""){
	
	$webhook_sid = "";
	
	if(!empty($chat_conversation_sid)){
		
		$this->db->select(array('id','chat_webhook_sid'));
		$twilio_users = $this->query_model->getBySpecific('twilio_sms_users','chat_conversation_sid',$chat_conversation_sid);
		
		if(!empty($twilio_users)){
			
			
			$user_chat_webhook_sid = "";
			foreach($twilio_users as $twilio_user){
				if(!empty($twilio_user->chat_webhook_sid)){
					$user_chat_webhook_sid = $twilio_user->chat_webhook_sid;
					$webhook_sid = $twilio_user->chat_webhook_sid;
				}
			}
			
			if(!empty($user_chat_webhook_sid)){
				
			}else{
				try{
					
					if($_SERVER['HTTP_HOST'] == "localhost"){
						$webhook_url = 'https://dojoonlinemarketing.com/twilio-webhook/'.md5('d0jwebH0k'.$_SERVER['HTTP_HOST']);
					}else{
						$webhook_url = base_url().'twilio-webhook/'.md5('d0jwebH0k'.$_SERVER['HTTP_HOST']);
						//$webhook_url = base_url().'twilio-webhook';
					}
					
					$webhook = $twilio->conversations->v1->conversations($chat_conversation_sid)
										 ->webhooks
										 ->create("webhook", // target
												  [
													  "configurationFilters" => ["onMessageAdded","onMessageUpdated"],
													  "configurationUrl" => $webhook_url
												  ]
										 );
										 
					if(isset($webhook->sid) && !empty($webhook->sid)){
						$webhook_sid = $webhook->sid;
					}
					
					
				}catch (Exception $e) {
					//echo 'Caught exception: ',  $e->getMessage(), "\n"; die;
				}
			}
			
			
			if(!empty($webhook_sid)){
				$updateData = array();
				$updateData['chat_webhook_sid'] = $webhook_sid;
				$this->query_model->updateData('twilio_sms_users', 'chat_conversation_sid', $chat_conversation_sid , $updateData);
			}
			
		} 
		
	}
	
	return $webhook_sid;
}*/


public function createTwilioMessagesWebhook($twilio, $chat_conversation_sid = ""){
	
	/*try{
					
		if($_SERVER['HTTP_HOST'] == "localhost"){
			$webhook_url = 'https://dojoonlinemarketing.com/twilio-webhook/'.md5('d0jwebH0k'.$_SERVER['HTTP_HOST']);
		}else{
			$webhook_url = base_url().'twilio-webhook/'.md5('d0jwebH0k'.$_SERVER['HTTP_HOST']);
			//$webhook_url = base_url().'twilio-webhook';
		}
		
		$webhook = $twilio->conversations->v1->configuration
                                     ->webhooks()
                                     ->update([
                                                  "filters" => ["onMessageAdd","onMessageUpdate","onMessageRemove"],
                                                  "target" => "webhook",
                                                  "preWebhookUrl" => $webhook_url,
                                                  "postWebhookUrl" => $webhook_url,
                                                  "method" => "POST"
                                              ]
                                     );
		
		
	}catch (Exception $e) {
		//echo 'Caught exception: ',  $e->getMessage(), "\n"; die;
	}*/
	
}


public function createTwilioMessageToCurl($twilioChatApi, $chat_conversation_sid = "",$message_request_data= array()){
	
	if(!empty($twilioChatApi) && !empty($chat_conversation_sid) && !empty($message_request_data)){
		
		$api_endpoint_url = !empty($twilioChatApi[0]->api_server_url) ? "https://conversations.".$twilioChatApi[0]->api_server_url.".us1.twilio.com" : 'https://conversations.twilio.com';
		
		$message_id = "";
		
		$author = (isset($message_request_data['author'])) ? $message_request_data['author'] : '';
		$body = (isset($message_request_data['body'])) ? $message_request_data['body'] : '';
		$attributes = (isset($message_request_data['attributes'])) ? $message_request_data['attributes'] : '';
		
		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => "$api_endpoint_url/v1/Conversations/$chat_conversation_sid/Messages",
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'POST',
		  CURLOPT_POSTFIELDS => 'Body='.$body.'&Author='.$author.'&Attributes='.$attributes,
		  CURLOPT_HTTPHEADER => array(
			'X-Twilio-Webhook-Enabled: true',
			'Content-Type: application/x-www-form-urlencoded',
			'Authorization: Basic '. base64_encode($twilioChatApi[0]->sid.':'.$twilioChatApi[0]->token),
		  ),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		if(!empty($response)){
				
			$response_data = json_decode($response, true);
			
			if(isset($response_data['sid']) && !empty($response_data['sid'])){
				$message_id = $response_data['sid'];
			}
		}
	}
	
	//echo $message_id; die;
	return $message_id;
}



public function getKanbanSortLeadExit($kanban_status_id,$lead_type,$lead_id){
	
	$result = array();
	$result['res'] = 0;
	
	$this->db->select('lead_timstamp');
	$this->db->where('lead_type',$lead_type);
	$this->db->where('lead_id',$lead_id);
	$kanban_lead_sort_exit = $this->query_model->getBySpecific('tbl_kanban_lead_sort_numbers','kanban_status_id',$kanban_status_id);
	
	if(!empty($kanban_lead_sort_exit) && isset($kanban_lead_sort_exit[0]->lead_timstamp) && !empty($kanban_lead_sort_exit[0]->lead_timstamp)){
		$result['res'] = 1;
		$result['lead_timstamp'] = $kanban_lead_sort_exit[0]->lead_timstamp;
	}
	
	return $result;
}

public function createAndGetKanbanOrderSortLead($kanban_status_id,$lead_type,$lead_id,$sort_type,$created = ''){
	
	if(!empty($kanban_status_id) && !empty($lead_type) && !empty($lead_id)){
		$is_new_record = 0;
		//if(!empty($created) && $sort_type == "onload"){
		if(!empty($created)){
			
			$kanban_lead_exit = $this->query_model->getKanbanSortLeadExit($kanban_status_id,$lead_type,$lead_id);
			
			if($kanban_lead_exit['res'] == 1){
				$lead_timestamp = ($kanban_lead_exit['res'] == 1 && isset($kanban_lead_exit['lead_timstamp']) && !empty($kanban_lead_exit['lead_timstamp'])) ? $kanban_lead_exit['lead_timstamp'] : '';
			}else{
				$insertData = array();
				$insertData['kanban_status_id'] = $kanban_status_id;
				$insertData['lead_type'] = $lead_type;
				$insertData['lead_id'] = $lead_id;
				$insertData['sort_number'] = '';
				$insertData['sort_type'] = $sort_type;
				if(!empty($created)){
					$insertData['created'] = $created;
					$insertData['lead_timstamp'] = $created;
					$insertData['lead_created'] = date('Y-m-d H:i',$created);
				}
				
				$this->db->insert('tbl_kanban_lead_sort_numbers',$insertData);
				
				$kanban_lead_exit = $this->query_model->getKanbanSortLeadExit($kanban_status_id,$lead_type,$lead_id);
				
				$lead_timestamp = ($kanban_lead_exit['res'] == 1 && isset($kanban_lead_exit['lead_timstamp']) && !empty($kanban_lead_exit['lead_timstamp'])) ? $kanban_lead_exit['lead_timstamp'] : '';
			}
			
			
		}
		
		
		
		return $lead_timestamp;
	}
	
}

public function getKanbanNextLeadTimestamp($opreater, $kanban_status_id, $lead_timstamp = ""){
	
	$result_timestamp = $lead_timstamp;
	
	if(!empty($opreater) && !empty($kanban_status_id) && !empty($lead_timstamp)){
		
		$next_lead_timstamp = ($opreater == "minus") ? $lead_timstamp - 1 : $lead_timstamp + 1;
		
		$this->db->where('lead_timstamp',$next_lead_timstamp);
		$kanban_next_timestamp_exit = $this->query_model->getBySpecific('tbl_kanban_lead_sort_numbers','kanban_status_id',$kanban_status_id);
		
		if(!empty($kanban_next_timestamp_exit)){
			$result_timestamp = $this->query_model->getKanbanNextLeadTimestamp($opreater, $kanban_status_id, $next_lead_timstamp);
		}else{
			$result_timestamp = $next_lead_timstamp;
		}
	}
	
	return $result_timestamp;
}

public function getProgramsListInSortOrders($program_records = array(), $request_type = "object"){
	
	$form_programs_list = array();
	
	if(!empty($program_records)){
		
		$this->db->select('program_show_order_type');
		$site_setting = $this->query_model->getBySpecific('tblsite','id',1);
		
		$form_programs_list = $program_records;
		if(!empty($program_records) && isset($site_setting[0]->program_show_order_type) && !empty($site_setting[0]->program_show_order_type)){
			if($site_setting[0]->program_show_order_type == "show_alphabetically"){
				$form_programs_list = array();
				foreach($program_records as $form_program){
					if($request_type == "array"){
						$form_programs_list[trim($form_program['program'])] = $form_program;
					}else{
						$form_programs_list[trim($form_program->program)] = $form_program;
					}
					
				}
				
				ksort($form_programs_list);
			}elseif($site_setting[0]->program_show_order_type == "show_by_age"){
				
				$form_programs_list = $this->query_model->arrangeProgramsSortByAges($program_records,$request_type);
			}
		}
	}
	
	
	return $form_programs_list;
}



public function is_active_bulk_sms_api(){
	
	$this->db->select(array('type','send_bulk_sms'));
	$twilioChatApi = $this->query_model->getBySpecific('tbl_twilio_chat_api','id',1);
	
	$result = (!empty($twilioChatApi) && $twilioChatApi[0]->type == 1 && $twilioChatApi[0]->send_bulk_sms == 1) ? 1 : 0;
	
	return $result;
}


public function getDojocartNameById($dojocart_id = ""){
	
	$dojocart_title = "";
	if(!empty($dojocart_id)){
		
		$this->db->select(array('product_title'));
		$dojocart_detail = $this->query_model->getBySpecific('tbl_dojocarts','id',$dojocart_id);
		
		$dojocart_title = !empty($dojocart_detail) ? $dojocart_detail[0]->product_title : '';
	}
	
	return $dojocart_title;
}


public function getTrialOfferCouponIdByName($coupon_code = ""){
	$coupon_id = 0;
	
	if(!empty($coupon_code)){
		
		$this->db->select('id');
		$this->db->where('published', 1);
		$coupon = $this->query_model->getbySpecific("tbl_onlinespecial_promo_codes",'title',$coupon_code);
		
		$coupon_id = !empty($coupon) ? $coupon[0]->id : 0;
	}
	
	return $coupon_id;
}



public function getDojocartCouponIdByName($coupon_code = "",$dojocart_id = ""){
	$coupon_id = 0;
	
	if(!empty($coupon_code) && !empty($dojocart_id)){
		
		$this->db->select('id');
		$this->db->where('dojocart_id', $dojocart_id);
		$coupon = $this->query_model->getbySpecific("tbl_dojocart_coupons",'coupon_code_name',$coupon_code);
		
		$coupon_id = !empty($coupon) ? $coupon[0]->id : 0;
	}
	
	return $coupon_id;
}


public function site_front_layout_type(){
	$this->db->select('front_layout_type');
	$site_setting = $this->query_model->getBySpecific('tblsite','id',1);
	
	$layout_type = (isset($site_setting[0]->front_layout_type) && !empty($site_setting[0]->front_layout_type)) ? $site_setting[0]->front_layout_type : 'default_layout';
	
	return $layout_type;
	
}


public function get_layout_field_name($front_layout_type){
	
	$layout_name = str_replace('new','',$front_layout_type);
	
	return $layout_name;
}

public function field_not_used_in_new_layout_html(){
	
	$layout_type = $this->site_front_layout_type();
	$front_layout_types = array('default_layout'=>'Default', 'new_layout_v1'=> 'New Layout');
	$html = "";
	if($layout_type == "new_layout_v1"){
		$html .= '<p class="field_not_used_text">';
		$html .= "This field is not used for ".$front_layout_types[$layout_type];
		$html .= "</p>";
	}
	
	return $html;
}



public function checkDojoChatbotApiIsActive(){
	$result = 0;
	$dojoAIApi = $this->query_model->getBySpecific('tbl_dojo_ai_api','id',1);
	
	if(!empty($dojoAIApi)){
		if($dojoAIApi[0]->dojo_chatbot_type == 1 && !empty($dojoAIApi[0]->access_token)){
			$result = 1;
		}
	}
	
	return $result;
}




public function sendChatbotOrderMsgFromTwilioChatApi($postData, $leadData = array()){
		
		
		/*if(!empty($leadData)){
			$appointmentLeadData = array('lead_type'=>$leadData['lead_type'],'lead_id'=>$leadData['lead_id']);
			$this->session->set_userdata('appointmentLeadData',$appointmentLeadData);
		}*/
			
		$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
		
		//$mail_payment_status = (isset($leadData['mail_payment_status']) && !empty($leadData['mail_payment_status'])) ? $leadData['mail_payment_status'] : '';
		//$mail_type_payment = (isset($leadData['mail_type_payment']) && !empty($leadData['mail_type_payment'])) ? $leadData['mail_type_payment'] : '';
		
		
		
		if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1 && isset($leadData['lead_type']) && $leadData['lead_type'] != "contact_us"){
			
			if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
				
			//echo '<pre>data'; print_r($data);
			$formData = $this->setFormDataValueInFormat($postData);
			
			
			if(!empty($formData)){
				
				date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
				
				/*$page_url = isset($postData['page_url']) ? $postData['page_url'] : '';
				$page_url = $this->query_model->reconstruct_url($page_url);
				$page_url = $this->query_model->getFormPageUrl($page_url,$postData);*/
				
				$page_url = "all_forms";
				
				$selected_location_id = (isset($formData['selected_location_id']) && !empty($formData['selected_location_id'])) ? $formData['selected_location_id'] : 0;
				
				$multi_twilio_result = $this->query_model->twilioSingleOrMultiLocation($selected_location_id);
				
				
				$twilioUserArr = array();
				$twilioUserArr['name'] = (isset($formData['name']) && !empty($formData['name'])) ? $formData['name'] : '';
				$twilioUserArr['phone'] =  (isset($formData['phone']) && !empty($formData['phone'])) ? $formData['phone'] : '';
				$twilioUserArr['email'] =  (isset($formData['email']) && !empty($formData['email'])) ? $formData['email'] : '';
				$twilioUserArr['lead_type'] = (isset($leadData['lead_type']) && !empty($leadData['lead_type'])) ? $leadData['lead_type'] : '';
				$twilioUserArr['lead_id'] = (isset($leadData['lead_id']) && !empty($leadData['lead_id'])) ? $leadData['lead_id'] : '';
				$twilioUserArr['last_updated_date'] = date('Y-m-d H:i:s');
				
				if(!empty($twilioUserArr['name']) && !empty($twilioUserArr['phone'])){
					
					$twilio_sms_template = ($twilioUserArr['lead_type'] == "trial_forms") ? 'paid_trial_template' : 'opt_in_form_template';
					
					if($twilio_sms_template == "opt_in_form_template"){
						if(isset($postData['trial_offer_cat_id']) && !empty($postData['trial_offer_cat_id'])){
							if(isset($postData['trial_id']) && !empty($postData['trial_id'])){
								if(isset($formData['trial_type']) && $formData['trial_type'] == "Free"){
									$twilio_sms_template = 'free_trial_template';
								}
							}
						}
					}
					
					
					$this->db->select(array('id','name','phone','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
					if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
						$this->db->where('location_id',$multi_twilio_result['location_id']);
					}else{
						$this->db->where('location_id',0);
					}
					$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
					
					/*
					if(empty($twilio_user_detail) && $multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
						$this->db->select(array('id','name','phone'));
						$this->db->where('location_id',0);
						$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
					}*/
					
					$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
					$this->db->limit(1);
					$this->db->where('chat_conversation_sid !=',Null);
					if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){	//multi twilio
						$this->db->where('location_id',$multi_twilio_result['location_id']);
					}
					$main_twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
					
					$twilioChatSidArr = array();
					if(!empty($main_twilio_user_detail) && !empty($main_twilio_user_detail[0]->chat_conversation_sid)){
						$twilioChatSidArr['chat_service_sid'] = $main_twilio_user_detail[0]->chat_service_sid;
						$twilioChatSidArr['chat_conversation_sid'] = $main_twilio_user_detail[0]->chat_conversation_sid;
						$twilioChatSidArr['chat_participant_sid'] = $main_twilio_user_detail[0]->chat_participant_sid;
					}
					
					
					
					if(empty($twilio_user_detail)){
						if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
							$twilioUserArr['location_id'] = $multi_twilio_result['location_id'];
						}
						if($twilio_sms_template == "paid_trial_template" || $twilio_sms_template == "free_trial_template"){
							$twilioUserArr['sms_flows_status'] = 'all_sent';
						}
						
						if(!empty($twilioChatSidArr)){
							$twilioUserArr['chat_service_sid'] = $twilioChatSidArr['chat_service_sid'];
							$twilioUserArr['chat_conversation_sid'] = $twilioChatSidArr['chat_conversation_sid'];
							$twilioUserArr['chat_participant_sid'] = $twilioChatSidArr['chat_participant_sid'];
						}
						
						$this->query_model->insertData('twilio_sms_users',$twilioUserArr);
						$twilio_user_id = $this->db->insert_id();
						
						$user_type = "add";
						
						$this->db->select(array('id','name','phone'));
						if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
							$this->db->where('location_id',$multi_twilio_result['location_id']);
						}else{
							$this->db->where('location_id',0);
						}
						$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
					}else{
						
						$twilio_user_id = $twilio_user_detail[0]->id;
						$user_type = "edit"; 
						
						$updateTwilioUserData = array();
						$updateTwilioUserData['is_msg_sent_by_phone'] = 0;
						$updateTwilioUserData['sms_flows_status'] = 'pending';
						$updateTwilioUserData['lead_type'] = $twilioUserArr['lead_type'];
						$updateTwilioUserData['lead_id'] = $twilioUserArr['lead_id'];
						
						if($twilio_sms_template == "paid_trial_template" || $twilio_sms_template == "free_trial_template"){
							$updateTwilioUserData['sms_flows_status'] = 'all_sent';
						}
						
						if(!empty($twilioChatSidArr) && empty($twilio_user_detail[0]->chat_service_sid)  && empty($twilio_user_detail[0]->chat_conversation_sid)){
							$updateTwilioUserData['chat_service_sid'] = $twilioChatSidArr['chat_service_sid'];
							$updateTwilioUserData['chat_conversation_sid'] = $twilioChatSidArr['chat_conversation_sid'];
							$updateTwilioUserData['chat_participant_sid'] = $twilioChatSidArr['chat_participant_sid'];
						}
						
						$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateTwilioUserData);
					}
					
					//echo '<pre>twilio_user_detail'; print_r($twilio_user_detail); die;
					
					if(!empty($twilio_user_id)){
						
						
						
						if($twilio_sms_template == "paid_trial_template" ||  $twilio_sms_template == "free_trial_template"){
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
							$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','all_forms');
							
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('template_type',$twilio_sms_template);
							$twilio_sms_flow_template = $this->query_model->getBySpecific('tbl_twilio_sms_templates','sms_flow_id',$twilio_sms_flows[0]->id);
							//echo '<pre>twilio_sms_flow_template'; print_r($twilio_sms_flow_template); die;
						}else{
							
							$twilio_sms_template = 'day_1';
							
							
							/*if(isset($_POST['trial_offer_cat_id']) && !empty($_POST['trial_offer_cat_id'])){
								if(isset($_POST['trial_id']) && !empty($_POST['trial_id'])){
									if(isset($formData['trial_type']) && $formData['trial_type'] == "Free"){
										$page_url = 'all_free_trial_forms';
									}
								}
							}*/
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
							$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url',$page_url);
							//echo '<pre>twilio_sms_flows'; print_r($twilio_sms_flows); die;
							if(empty($twilio_sms_flows)){
								
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$this->db->where('location_id',$multi_twilio_result['location_id']);
								}else{
									$this->db->where('location_id',0);
								}
								$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
								$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','all_forms');
							}
							
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('template_type',$twilio_sms_template);
							$twilio_sms_flow_template = $this->query_model->getBySpecific('tbl_twilio_sms_templates','sms_flow_id',$twilio_sms_flows[0]->id);
							
						}
						
						
						
						if(!empty($twilio_sms_flows) && !empty($twilio_sms_flow_template)){
							
							$updateTwilioUserData = array();
							$updateTwilioUserData['sms_flow_id'] = $twilio_sms_flows[0]->id;
							$updateTwilioUserData['msg_template_type'] = $twilio_sms_template;
							$updateTwilioUserData['lead_created'] = date('Y-m-d H:i:s');
							
							/*if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								
								$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
								$this->db->where('location_id',0);
								$main_twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
								
								$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
								$this->db->where('location_id',$multi_twilio_result['location_id']);
								$current_twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
								
								if(!empty($main_twilio_user_detail) && !empty($main_twilio_user_detail[0]->chat_conversation_sid) && !empty($current_twilio_user_detail) && empty($current_twilio_user_detail[0]->chat_conversation_sid)){
									$updateTwilioUserData['chat_service_sid'] = $main_twilio_user_detail[0]->chat_service_sid;
									$updateTwilioUserData['chat_conversation_sid'] = $main_twilio_user_detail[0]->chat_conversation_sid;
									$updateTwilioUserData['chat_participant_sid'] = $main_twilio_user_detail[0]->chat_participant_sid;
								}
								
							}*/
							
							$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateTwilioUserData);
							
							//die('passs1');
							
							
							
							
							/*$template_start_time = $twilio_sms_flow_template[0]->start_time;
							$template_end_time = $twilio_sms_flow_template[0]->end_time;
							$current_time = date("H:i");
							$template_msg_status = "hold";
							if($current_time >= $template_start_time && $current_time <= $template_end_time){
								$template_msg_status = "sent";
							}*/
						
							$template_msg_status = "sent";
							$formData['twilio_msg_user_id'] = $twilio_user_id;
							
							
							$form_user_full_name = $formData['name'];
							$form_username = explode(' ',$form_user_full_name);
							$form_username = $form_username[0];
							$formData['name'] = $form_username;
							$formData['multi_twilio_result'] = $multi_twilio_result;
							$msg_template = $this->query_model->replaceAutoResponderVaribles($twilio_sms_flow_template[0]->msg_template, $formData, '');
							
							
						if(!empty($mail_type_payment) && $mail_payment_status == "failed"){
							
						}else{
							
							$insertSMSData = array();
							$insertSMSData['sender_by'] = 'admin';
							$insertSMSData['admin_id'] = 0;
							$insertSMSData['sms_users_id'] = $twilio_user_id;
							$insertSMSData['message'] = $msg_template;
							$insertSMSData['template_msg_type'] = $twilio_sms_template;
							$insertSMSData['template_msg_status'] = $template_msg_status;
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$insertSMSData['location_id'] = $multi_twilio_result['location_id'];
							}
							$insertSMSData['created'] = date('Y-m-d H:i:s');
							
							$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
							$twilio_sms_msg_id = $this->db->insert_id();
							
							$phone = (!empty($twilio_user_detail) && !empty($twilio_user_detail[0]->phone)) ? $twilio_user_detail[0]->phone : '';
							$author_name = 'Dojo Admin';
							//$msg_template = 'hello us1';
							
							$msgData = array('twilio_user_id' => $twilio_user_id,'reciever_by'=>'student','phone'=>$phone,'msg_type'=>'admin_to_student','message'=>$msg_template,'twilio_sms_msg_id'=>$twilio_sms_msg_id,'author_name'=>$author_name,'twilio_user_name'=>$twilioUserArr['name'],'twilio_returened_user_id'=>$twilio_user_id,'multi_twilio_result'=>$multi_twilio_result);
						//	echo '<pre>$msgDatastudent=>'; print_r($msgData);
						
						
							
							if($template_msg_status == "sent"){
								
								$this->query_model->sendMsgTwilioChatApi($msgData);
								//die('111');
							}else{
								//die('222');
								$this->query_model->sendMsgTwilioChatApi($msgData, 'first_conversation');
							}
						}
						
						/******** SEND ADMIN SMS ****/
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$multi_twilio_result['twilio_admin_phone_number']));
							}else{
								$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$twilioChatApi[0]->twilio_admin_phone_number));
							}
							
							$this->db->where('phone',$admin_phone_number);
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$adminUserRecord = $this->query_model->getBySpecific('twilio_sms_users','conversation_type','admin');
							
							
							if(empty($adminUserRecord)){
								$twilioAdminUserArr = array();
								$twilioAdminUserArr['name'] = 'Admin';
								$twilioAdminUserArr['phone'] =  $admin_phone_number;
								$twilioAdminUserArr['conversation_type'] =  'admin';
								$twilioAdminUserArr['last_updated_date'] = date('Y-m-d H:i:s');
								
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$twilioAdminUserArr['location_id'] = $multi_twilio_result['location_id'];
								}
								
								$this->query_model->insertData('twilio_sms_users',$twilioAdminUserArr);
								$twilio_admin_user_id = $this->db->insert_id();
								$admin_user_type = "add";
								
								//$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$twilioChatApi[0]->twilio_admin_phone_number));
								$this->db->select(array('id','name','phone'));
								$this->db->where('conversation_type','admin');
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$this->db->where('location_id',$multi_twilio_result['location_id']);
								}else{
									$this->db->where('location_id',0);
								}
								$adminUserRecord = $this->query_model->getBySpecific('twilio_sms_users','phone',$admin_phone_number);
							}else{
									
								$twilio_admin_user_id = $adminUserRecord[0]->id;
								$admin_user_type = "edit"; 
								
							}
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								
								$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
								$this->db->where('location_id',0);
								$main_twilio_admin_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$admin_phone_number);
								
								$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
								$this->db->where('location_id',$multi_twilio_result['location_id']);
								$current_twilio_admin_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$admin_phone_number);
								
								if(!empty($main_twilio_admin_detail) && !empty($main_twilio_admin_detail[0]->chat_conversation_sid) && !empty($current_twilio_admin_detail) && empty($current_twilio_admin_detail[0]->chat_conversation_sid)){
									$twilioAdminUserArr = array();
									$twilioAdminUserArr['chat_service_sid'] = $main_twilio_admin_detail[0]->chat_service_sid;
									$twilioAdminUserArr['chat_conversation_sid'] = $main_twilio_admin_detail[0]->chat_conversation_sid;
									$twilioAdminUserArr['chat_participant_sid'] = $main_twilio_admin_detail[0]->chat_participant_sid;
									
									$this->query_model->update('twilio_sms_users', $twilio_admin_user_id, $twilioAdminUserArr);
								}
								
							}
							//echo '<pre>twilioAdminUserArr'; print_r($twilioAdminUserArr); die;
							
							
							if($twilio_sms_template == "paid_trial_template" || $twilio_sms_template == "free_trial_template"){
								$admin_twilio_sms_template = 'admin_trialoffer_sms_template';
							}else{
								$admin_twilio_sms_template = 'admin_sms_template';
							}
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
							$admin_twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','all_forms');
							
							
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$this->db->where('location_id',$multi_twilio_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$this->db->where('template_type',$admin_twilio_sms_template);
							$admin_twilio_sms_flow_template = $this->query_model->getBySpecific('tbl_twilio_sms_templates','sms_flow_id',$admin_twilio_sms_flows[0]->id);
							//echo '<pre>admin_twilio_sms_flow_template'; print_r($admin_twilio_sms_flow_template); die;
							if(!empty($admin_twilio_sms_flows) && !empty($admin_twilio_sms_flow_template)){
								
								
								$formData['twilio_msg_user_id'] = $twilio_user_id;
								$formData['name'] = $form_user_full_name;
								$formData['multi_twilio_result'] = $multi_twilio_result;
								$admin_msg_template = $this->query_model->replaceAutoResponderVaribles($admin_twilio_sms_flow_template[0]->msg_template, $formData, '');
								
								unset($formData['twilio_msg_user_id']);
								$admin_msg_template_cms = $this->query_model->replaceAutoResponderVaribles($admin_twilio_sms_flow_template[0]->msg_template, $formData, '');
								
								
								//echo '<pre>admin_msg_template_cms'; print_r($admin_msg_template_cms); die;
								
								$insertSMSData = array();
								$insertSMSData['sender_by'] = 'student';
								$insertSMSData['admin_id'] = $twilio_admin_user_id;
								$insertSMSData['sms_users_id'] = $twilio_user_id;
								$insertSMSData['message'] = $admin_msg_template_cms;
								$insertSMSData['template_msg_type'] = $admin_twilio_sms_template;
								$insertSMSData['template_msg_status'] = 'sent';
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$insertSMSData['location_id'] = $multi_twilio_result['location_id'];
								}
								$insertSMSData['created'] = date('Y-m-d H:i:s');
								
								$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
								$admin_twilio_sms_msg_id = $this->db->insert_id();
								
								//$admin_phone = (!empty($twilio_user_detail) && !empty($twilio_user_detail[0]->phone)) ? $twilio_user_detail[0]->phone : '';
								$admin_phone = trim(str_replace(array("(",")"," ","-"),'',$adminUserRecord[0]->phone));
								$admin_author_name = 'user_'.$twilio_user_id;
								//$admin_msg_template = 'hello ad1';
								$adminMsgData = array('twilio_user_id' => $twilio_admin_user_id,'reciever_by'=>'admin','phone'=>$admin_phone,'msg_type'=>'student_to_admin','message'=>$admin_msg_template,'twilio_sms_msg_id'=>$admin_twilio_sms_msg_id,'author_name'=>$admin_author_name,'twilio_user_name'=>$adminUserRecord[0]->name,'twilio_returened_user_id'=>$twilio_user_id,'multi_twilio_result'=>$multi_twilio_result);
								
								//echo '<pre>adminMsgData'; print_r($adminMsgData); die;
								
								$this->query_model->sendMsgTwilioChatApi($adminMsgData);
								
							}
							
							
							
						}
						
						
					}
				}
			
			  }
			}
		}
	}
	



public function sendChatbotOrderEmailFromSparkpostApi($postData, $leadData = array()){
		
		$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
		$elasticEmailDetail =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
		
		$is_email_api_active = 0;
		if(!empty($sparkPostDetail) && $sparkPostDetail[0]->type == 1 ){
			$is_email_api_active = 1;
		}elseif(!empty($elasticEmailDetail) && $elasticEmailDetail[0]->type == 1 ){
			$is_email_api_active = 1;
		}
		
		/*$mail_payment_status = (isset($leadData['mail_payment_status']) && !empty($leadData['mail_payment_status'])) ? $leadData['mail_payment_status'] : '';
		$mail_type_payment = (isset($leadData['mail_type_payment']) && !empty($leadData['mail_type_payment'])) ? $leadData['mail_type_payment'] : '';
		
		if(!empty($mail_type_payment) && $mail_payment_status == "failed"){
			$is_email_api_active = 0;
		}*/
		
		
		if($is_email_api_active == 1 ){
			
			$sparkpost_mail_flow_id = isset($postData['sparkpost_mail_flow_id']) ? $postData['sparkpost_mail_flow_id'] : '';
			
			$formData = $this->query_model->setFormDataValueInFormat($postData);
			
			$page_url = isset($postData['page_url']) ? $postData['page_url'] : '';
		    $page_url = $this->query_model->reconstruct_url($page_url);
			$page_url = $this->query_model->getFormPageUrl($page_url,$postData);
			
			//echo  '<pre>page_url'; print_r($page_url); die;
			//$page_url = '/about-us/fort-collins';
			//echo $page_url; die;
			
				if(!empty($sparkpost_mail_flow_id)){
					
					//$sparkpost_mail_flow = $this->query_model->getBySpecific('tbl_sparkpost_mail_flows','id',$formModelDetail[0]->sparkpost_mail_flow_id);
					
					$check_active_email_api = $this->query_model->checkActiveEmailApi();
					$flow_table_name = (isset($check_active_email_api['flow_table_name']) && !empty($check_active_email_api['flow_table_name'])) ? $check_active_email_api['flow_table_name'] : '';
					$template_table_name = (isset($check_active_email_api['template_table_name']) && !empty($check_active_email_api['template_table_name'])) ? $check_active_email_api['template_table_name'] : '';
				
					$sparkpost_mail_flow = $this->query_model->getBySpecific($flow_table_name,'id',$sparkpost_mail_flow_id);
					
					if(!empty($sparkpost_mail_flow)){
						
		
						date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
						
						$selected_location_id = (isset($formData['selected_location_id']) && !empty($formData['selected_location_id'])) ? $formData['selected_location_id'] : 0;
						
						$multi_elastic_result = $this->query_model->elasticEmailSingleOrMultiLocation($selected_location_id);
						
						
						$sparkPostUserArr = array();
						$sparkPostUserArr['name'] = (isset($formData['name']) && !empty($formData['name'])) ? $formData['name'] : '';
						$sparkPostUserArr['email'] =  (isset($formData['email']) && !empty($formData['email'])) ? $formData['email'] : '';
						$sparkPostUserArr['lead_type'] = (isset($leadData['lead_type']) && !empty($leadData['lead_type'])) ? $leadData['lead_type'] : '';
						$sparkPostUserArr['lead_id'] = (isset($leadData['lead_id']) && !empty($leadData['lead_id'])) ? $leadData['lead_id'] : '';
						$sparkPostUserArr['mail_flow_id'] = $sparkpost_mail_flow[0]->id;
						
						$mail_template_type = ($sparkPostUserArr['lead_type'] == "trial_forms") ? 'paid_trial_purchased' : 'day_1';
						
						
						 
						if($mail_template_type == "day_1"){
							if(isset($postData['trial_offer_cat_id']) && !empty($postData['trial_offer_cat_id'])){
								if(isset($postData['trial_id']) && !empty($postData['trial_id'])){
									if(isset($formData['trial_type']) && $formData['trial_type'] == "Free"){
										$mail_template_type = 'free_trial_purchased';
									}
								}
							}
						}
						
						
						//echo $mail_template_type; die;
						$sparkPostUserArr['mail_template_type'] = $mail_template_type;
						$sparkPostUserArr['email_flows_status'] = 'pending';
						$sparkPostUserArr['created'] = date('Y-m-d H:i:s');
						$sparkPostUserArr['last_updated_date'] = date('Y-m-d H:i:s');
						
						$sparkPostUserArr['email_api'] = $check_active_email_api['active_api'];
						if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
							$sparkPostUserArr['location_id'] = $multi_elastic_result['location_id'];
						}else{
							$sparkPostUserArr['location_id'] = 0;
						}
						//echo '<pre>sparkPostUserArr'; print_r($sparkPostUserArr); die;
						
						if(!empty($sparkPostUserArr['email']) && !empty($sparkpost_mail_flow[0]->id)){
							
							
							$this->db->select(array('id','name','email','mail_template_type','email_flows_status','is_stop_mail'));
							$this->db->where('mail_flow_id',$sparkpost_mail_flow[0]->id);
							$this->db->where('email_api',$check_active_email_api['active_api']);
							$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$sparkPostUserArr['email']);
							
							if(!empty($sparkpost_user_detail) && $multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
								
								$updateUserData = array();
								$updateUserData['location_id'] = $multi_elastic_result['location_id'];
								$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_detail[0]->id, $updateUserData);
								
								$this->db->select(array('id','name','email','mail_template_type','email_flows_status','is_stop_mail'));
								$this->db->where('mail_flow_id',$sparkpost_mail_flow[0]->id);
								$this->db->where('email_api',$check_active_email_api['active_api']);
								$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$sparkPostUserArr['email']);
							}
							
							if(empty($sparkpost_user_detail)){
								
								$this->query_model->insertData('tbl_sparkpost_mail_users',$sparkPostUserArr);
								$sparkpost_user_id = $this->db->insert_id();
								
								$user_type = "add";
								
								$this->db->select(array('id','name','email'));
								$this->db->where('mail_flow_id',$sparkpost_mail_flow[0]->id);
								$this->db->where('email_api',$check_active_email_api['active_api']);
								$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','email',$sparkPostUserArr['email']);
							}else{
								//echo '<pre>sparkpost_user_detail'; print_r($sparkpost_user_detail); die;
								if($mail_template_type != "paid_trial_purchased" && $mail_template_type != "free_trial_purchased" ){
									
									if($sparkpost_user_detail[0]->email_flows_status == "all_sent" && $sparkpost_user_detail[0]->is_stop_mail == 1){
										$updateSparkpostUserData = array();
										$updateSparkpostUserData['mail_template_type'] = $mail_template_type;
										$updateSparkpostUserData['email_flows_status'] = 'pending';
										$updateSparkpostUserData['is_stop_mail'] = 0;
										$updateSparkpostUserData['lead_type'] = $sparkPostUserArr['lead_type'];
										$updateSparkpostUserData['lead_id'] = $sparkPostUserArr['lead_id'];
										$updateSparkpostUserData['created'] = date('Y-m-d H:i:s');
										$updateSparkpostUserData['last_updated_date'] = date('Y-m-d H:i:s');
										$updateSparkpostUserData['email_api'] = $check_active_email_api['active_api'];
										if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
											$updateSparkpostUserData['location_id'] = $multi_elastic_result['location_id'];
										}else{
											$updateSparkpostUserData['location_id'] = 0;
										}
										//echo '<pre>updateSparkpostUserData'; print_r($updateSparkpostUserData); die;
										$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_detail[0]->id, $updateSparkpostUserData);
									}else{
										
										if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
											$updateSparkpostUserData['location_id'] = $multi_elastic_result['location_id'];
										}else{
											$updateSparkpostUserData['location_id'] = 0;
										}
										$updateSparkpostUserData['last_updated_date'] = date('Y-m-d H:i:s');
										$updateSparkpostUserData['email_api'] = $check_active_email_api['active_api'];
										$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_detail[0]->id, $updateSparkpostUserData);
									}
									
								}
								
								
								$sparkpost_user_id = $sparkpost_user_detail[0]->id;
								$user_type = "edit"; 
							}
							
							if(!empty($sparkpost_user_id)){
								
								$this->db->where('status',1);
								$this->db->where('template_type',$mail_template_type);
								$sparkpost_mail_template = $this->query_model->getBySpecific($template_table_name,'mail_flow_id',$sparkpost_mail_flow[0]->id);
								
								if(!empty($sparkpost_mail_template)){
									//echo '<prE>sparkpost_mail_template'; print_r($sparkpost_mail_template); die;
									//$mail_subject = $this->query_model->replaceAutoResponderVaribles($sparkpost_mail_template[0]->subject, $formData, '');
									
									//$mail_template = $this->query_model->replaceAutoResponderVaribles($sparkpost_mail_template[0]->description, $formData, '');
									
									$mail_subject = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->subject);
									
									$mail_template = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->description);
									
									$requestData = array(
															'recipient_name' => $sparkPostUserArr['name'],
															'recipient_email' => $sparkPostUserArr['email'],
															'subject' => $mail_subject,
															'mail_template' => $mail_template,
															'mail_template_id' => $sparkpost_mail_template[0]->template_id,
															'template_id' => $sparkpost_mail_template[0]->id,
															'sparkpost_user_id' => $sparkpost_user_id,
															);
										
									//echo '<pre>requestData'; print_r($requestData); die;	
										
									if($check_active_email_api['active_api'] == "elastic_mail"){
										
										$this->load->model("elastic_mail_model");
										
										$request_result = $this->elastic_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
									}else{
										$this->load->model("sparkpost_mail_model");
										
										$request_result = $this->sparkpost_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
									}
									
									
									
									if(isset($request_result['response']) && $request_result['response'] == 1){
										
										if(isset($request_result['email_id']) && !empty($request_result['email_id'])){
											$insertData = array();
											$insertData['user_id'] = $sparkpost_user_id;
											$insertData['sent_email_id'] = $request_result['email_id'];
											$insertData['transaction_id'] = isset($request_result['transaction_id']) ? $request_result['transaction_id'] : '';
											$insertData['is_rejected_email'] = isset($request_result['is_rejected_email']) ? $request_result['is_rejected_email'] : 0;
											$insertData['is_accepted_email'] = isset($request_result['is_accepted_email']) ? $request_result['is_accepted_email'] : 1;
											$insertData['mail_flow_id'] = $sparkpost_mail_flow[0]->id;
											$insertData['mail_template_type'] = $mail_template_type;
											$insertData['created'] = date('Y-m-d H:i:s');
											//echo '<pre>insertData'; print_r($insertData); die;
											$this->query_model->insertData('tbl_sparkpost_sent_mails', $insertData);
										}
									}
								//echo '<pre>request_result'; print_r($request_result);
									//$mail_template_type = "paid_trial_purchased";
									if($mail_template_type == "paid_trial_purchased" || $mail_template_type == "free_trial_purchased"){
										$updateData = array();
										$updateData['mail_template_type']  = $mail_template_type;
										$updateData['email_flows_status']  = 'all_sent';
										$updateData['is_stop_mail']  = 1;
										$updateData['lead_type'] = $sparkPostUserArr['lead_type'];
										$updateData['lead_id'] = $sparkPostUserArr['lead_id'];
										$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user_id, $updateData);
									}
									
									//echo '<pre>insertData'; print_r($insertData); die;
								}
								
								
							}
						}
					}
					
					
				}else{
					//die('program category not connected to sparkpost flow');
				}
		
			//die('passss');
		}
	}
	
	
public function sendAdminPhoneMessage($textMessageData = array()){
	
	
	$fromEmailId = (isset($textMessageData['fromEmailId']) && !empty($textMessageData['fromEmailId'])) ? $textMessageData['fromEmailId'] : '';
	$email = (isset($textMessageData['email']) && !empty($textMessageData['email'])) ? $textMessageData['email'] : '';
	$cc_email = (isset($textMessageData['cc_email']) && !empty($textMessageData['cc_email'])) ? $textMessageData['cc_email'] : '';
	$text_address = (isset($textMessageData['text_address']) && !empty($textMessageData['text_address'])) ? $textMessageData['text_address'] : '';
	$subject = (isset($textMessageData['subject']) && !empty($textMessageData['subject'])) ? $textMessageData['subject'] : '';
	$msg_body = (isset($textMessageData['msg_body']) && !empty($textMessageData['msg_body'])) ? $textMessageData['msg_body'] : '';
	
	/*echo '<br/>textMessageData==><pre>'; print_r($textMessageData);
	echo '<br/>fromEmailId==>'.$fromEmailId;
	echo '<br/>email==>'.$email;
	echo '<br/>cc_email==>'.$cc_email;
	echo '<br/>text_address==>'.$text_address;
	echo '<br/>subject==>'.$subject;
	echo '<br/>msg_body==>'.$msg_body; die;*/
	
	
	$config['mailtype'] = 'text';  // Ensure it's 'text' and not 'html'
	$config['charset'] = 'UTF-8';
	$config['wordwrap'] = TRUE;

	$this->email->initialize($config);

	$this->email->to($text_address);	


	$this->db->select(array('title'));
	$website_site_setting = $this->query_model->getbyTable('tblsite');
	$website_title = $website_site_setting[0]->title;
	$fromEmailId = 'noreply@'.$_SERVER['HTTP_HOST'];
	//echo $fromEmailId; die;
	$this->email->from($fromEmailId,$website_title);
	$subject = $website_title;


	/*if(!empty($fromEmailId)){
	$this->email->from($fromEmailId);
	}
	if(!empty($email)){
	$this->email->reply_to($email);
	}
	if(!empty($cc_email)){
	$this->email->bcc($cc_email);
	}*/
	$this->email->subject($subject);

	$this->email->message($msg_body);
	//echo '<pre>email'; print_r($this->email); die;
	$this->email->send();

}




} 
