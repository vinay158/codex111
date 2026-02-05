<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Chatbot extends CI_Controller {

	public function index()
	{
		
		
	}
	
	
	public function website_data_embedding(){
		
		$this->db->where('id',1);
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		$is_multi_location = $multiLocation[0]->field_value;
		
		//$this->get_location_data_embedding($is_multi_location);
		
		//$this->get_program_cat_data_embedding();
		
		//$this->get_trial_offer_data_embedding();
		
		//$this->get_homepage_data_embedding();
		
		//$this->get_website_info_data_embedding($is_multi_location);
		
		//$this->get_aboutpage_data_embedding($is_multi_location);
		
		$this->get_programs_data_embedding();
		
	}
	
	
	public function get_location_data_embedding($is_multi_location){
		
		$locationArr = array();
		if($is_multi_location == 1){
			$this->db->select(array('id','name','address','suite','city','state','zip','phone','email','fb','twitter','instagram','gplus','youtube','vimeo','yelp','linkedIn'));
			$this->db->where("published", 1);
			$this->db->where("location_type", 'regular_link');
			$locations = $this->query_model->getbyTable("tblcontact");
			
		}else{
			$this->db->select(array('id','name','address','suite','city','state','zip','phone','email','fb','twitter','instagram','gplus','youtube','vimeo','yelp','linkedIn'));
			
			$this->db->where("published", 1);
			$this->db->where("main_location", 1);
			$locations = $this->query_model->getbyTable("tblcontact");
		}
		
		if(!empty($locations)){
			
			$this->db->where('id',9);
			$social_detail =$this->query_model->getbyTable("tblconfigcalendar");
			$is_multi_social_icon = $social_detail[0]->field_value;
			
			$this->db->select(array('fb','twitter','gplus','youtube','instagram','yelp','linkedIn','vimeo'));
			$site_setting = $this->query_model->getByTable('tblsite');
			$site_setting = $site_setting[0];
			
			
			foreach($locations as $location){
				
				$this->db->select('id');
				$this->db->where('record_id',$location->id);
				$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','location');
				
				if(empty($record_exist)){
					
					$contact_html = "";
					$contactTimesArr = array();
					
					$contactTimes = $this->query_model->getbySpecific('tblcontact_time', 'location_id', $location->id);
					if(!empty($contactTimes)){
						foreach($contactTimes as $contact_time){
							//echo '<pre>contact_time'; print_r($contact_time); die;
							$time_html = '';
							$time_html .= $contact_time->week_day.' ';
							if($contact_time->closed != 1 && $contact_time->custom_text_checkbox != 1){ 
								$start_time = $contact_time->start_hour.':'.$contact_time->start_min.' '.$contact_time->start_am_pm;
								
								$end_time = $contact_time->end_hour.':'.$contact_time->end_min.' '.$contact_time->end_am_pm;
								
								$time_html .=  $start_time.' - '.$end_time;
							} else{
								if($contact_time->custom_text_checkbox == 1){
									if(!empty($contact_time->custom_text)){ $time_html .= $contact_time->custom_text; } else{ $time_html .= $this->query_model->getStaticTextTranslation('closed'); }
								}else{
									$time_html .= $this->query_model->getStaticTextTranslation('closed');
								}
								
							}
							
							$contactTimesArr[$contact_time->week_day] = $time_html;
						}
					}
					
					/*if($is_multi_social_icon == 1){
						$socialLinks = [
							'Facebook'  => $location->fb,
							'Twitter'   => $location->twitter,
							'Instagram' => $location->instagram,
							'Google'    => $location->gplus,
							'YouTube'   => $location->youtube,
							'Vimeo'     => $location->vimeo,
							'Yelp'      => $location->yelp,
							'LinkedIn'  => $location->linkedIn,
						];
					}else{
						$socialLinks = [
							'Facebook'  => $site_setting->fb,
							'Twitter'   => $site_setting->twitter,
							'Instagram' => $site_setting->instagram,
							'Google'    => $site_setting->gplus,
							'YouTube'   => $site_setting->youtube,
							'Vimeo'     => $site_setting->vimeo,
							'Yelp'      => $site_setting->yelp,
							'LinkedIn'  => $site_setting->linkedIn,
						];
					}
					

					$socialString = "Social Links: ";
					$first = true;

					foreach ($socialLinks as $platform => $url) {
						if (!empty($url) && $url !== '#') {
							if (!$first) $socialString .= ", ";
							$socialString .= "$platform: $url";
							$first = false;
						}
					}*/

					


					$contact_time_data = !empty($contactTimesArr) ?  implode('\n ',$contactTimesArr) : '';
					
					$contact_html .= "Location Name: {$location->name}\n ";
					$contact_html .= "Address: {$location->address}, {$location->suite}, {$location->city}, {$location->state}, {$location->zip}\n";
					$contact_html .= "Phone: {$location->phone}\n ";
					$contact_html .= "Email: {$location->email}\n ";
					
					/*if (!$first) {
						$contact_html .= $socialString . "\n";
					}*/
					$contact_html .= "Contact Hours:\n ";
					$contact_html .= $contact_time_data;
					
					
					$insertData  = array();
					$insertData['record_type'] = 'location';
					$insertData['record_id'] = $location->id;
					$insertData['content'] = $contact_html;
					$insertData['created'] = date('Y-m-d H:i:s');
					$insertData['updated'] = date('Y-m-d H:i:s');
					
					$this->query_model->insertData('chatbot_content', $insertData);
					
					/*$locationArr[$location->id]['information'] = $location;
					$locationArr[$location->id]['contact_time'] = implode('\n',$contactTimesArr);*/
				}
			
			}
		}
		
		
	}


public function get_program_cat_data_embedding(){
		
		
		$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
		$program_slug = $program_slug[0]->slug;
	
		$this->db->order_by('pos','ASC');
		$this->db->where('published',1);
		$this->db->select(array('cat_id','cat_name','ages','cat_slug'));
		$program_categories = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
		
		if(!empty($program_categories)){
			foreach($program_categories as $category){
				$prorgam_cat_html = "";
				
				$this->db->select('id');
				$this->db->where('record_id',$category->cat_id);
				$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','program_cat');
				
				if(empty($record_exist)){
					
					$category_url = base_url().$program_slug.'/'.$category->cat_slug;
					
					$prorgam_cat_html = "Program Category: {$category->cat_name}\n";
					//$prorgam_cat_html .= "Ages: {$category->ages}\n";
					$prorgam_cat_html .= "Url: {$category_url}\n";
					$prorgam_cat_html .= "Programs:\n";


					$this->db->select(array('program','ages','program_cat_summary','landing_checkbox','landing_program','landing_page_url','program_slug'));
					$this->db->where('published',1);
					$programs = $this->query_model->getBySpecific('tblprogram','category',$category->cat_id);
					
					if(!empty($programs)){
						foreach ($programs as $program) {
							
							$prorgam_cat_html .= "- Program: {$program->program}\n";
							if (!empty($program->ages)) {
								$prorgam_cat_html .= "  Ages: {$program->ages}\n";
							}
							if (!empty(trim($program->program_cat_summary))) {
								$prorgam_cat_html .= "  Summary: " . $this->get_plain_text($program->program_cat_summary) . "\n";
							}
							
							$program_url = '';
							if($program->landing_checkbox == 1){
								if(!empty($program->landing_program)){
									$program_url = $program->landing_program;
								}elseif(!empty($program->landing_page_url)){
									$program_url = $program->landing_page_url;
								}
							}else{
								$program_url = base_url().$program_slug.'/'.$category->cat_slug.'/'.$program->program_slug;
							}
							
							$prorgam_cat_html .= "  Url: {$program_url}\n\n";
						}
					}
					

					$insertData  = array();
					$insertData['record_type'] = 'program_cat';
					$insertData['record_id'] = $category->cat_id;
					$insertData['content'] = $prorgam_cat_html;
					$insertData['created'] = date('Y-m-d H:i:s');
					$insertData['updated'] = date('Y-m-d H:i:s');
					
					$this->query_model->insertData('chatbot_content', $insertData);
					
					 echo "Program Category {$category->cat_name} ✅\n";
				
				}	
			}
		}
}


public function get_trial_offer_data_embedding(){
	
	
	
	$isUniqueTrial = $this->query_model->isTrialOfferUnique();
	$site_currency_type = $this->query_model->getSiteCurrencyType();
	
	$trial_offer_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
	$trial_offer_slug = $trial_offer_slug[0]->slug;
	
	$this->db->order_by('pos', 'asc');
	$this->db->where("published", 1);
	//$this->db->where('id',3);
	$this->db->select(array('id','name','heading','slug'));
	if($isUniqueTrial == "unique_"){
		$this->db->where("type", 'unique_trial_box');
	}
	$trial_categories = $this->query_model->getbyTable('tbl_'.$isUniqueTrial.'onlinespecial_categories');
	
	if(!empty($trial_categories)){
		foreach($trial_categories as $trial_cat){
			
			$this->db->select('id');
			$this->db->where('record_id',$trial_cat->id);
			$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','trial_offer_cat');
			
			if(empty($record_exist)){
				
				$trial_offer_html = "";
				$trial_cat_url = base_url().$trial_offer_slug.'/'.$trial_cat->slug;
				
				$trial_offer_html .= "Trial Offer Category Name: {$trial_cat->name}\n";
				$trial_offer_html .= "Trial Offer Category Heading: {$trial_cat->heading}\n";
				
				
				if($isUniqueTrial == ""){
					
					$trial_offer_html .= "Trial Offer Category Url: {$trial_cat_url}\n";
					
					$special_offer_table = ($isUniqueTrial == "unique_") ? '_unique_specialoffer' : 'specialoffer';
					
					//$this->db->select(array('id','title','description','trial','offer_title','offer_description','features','large_offer_text','amount'));
					$this->db->where("display_trial", 1);
					$this->db->where("cat_id", $trial_cat->id);
					$offers = $this->query_model->getbyTable('tbl'.$special_offer_table);
					//echo '<pre>offers'; print_r($offers); die;
					if(!empty($offers)){
						$trial_offer_html .= "Trial Offers:\n";
						foreach($offers as $offer){
							$trial_offer_html .= "- Trial Offer Name: {$offer->offer_title}\n";
							$trial_offer_html .= " Description: {$offer->large_offer_text}\n";
							if($offer->trial == 1){
								$trial_offer_html .= " Plan Type: Paid\n";
								$trial_offer_html .= " Amount: $site_currency_type {$offer->amount}\n";
							}else{
								$trial_offer_html .= " Plan Type: Free \n";
							}
							
							$features = !empty($offer->features) ?  implode(', ',unserialize($offer->features)) : '';
							if(!empty($features)){
								$trial_offer_html .= " Features: $features \n";
							}
						}
					}
				}
				
				
				$insertData  = array();
				$insertData['record_type'] = 'trial_offer_cat';
				$insertData['record_id'] = $trial_cat->id;
				$insertData['content'] = $trial_offer_html;
				$insertData['created'] = date('Y-m-d H:i:s');
				$insertData['updated'] = date('Y-m-d H:i:s');
				
				$this->query_model->insertData('chatbot_content', $insertData);
				
				 echo "Program Category {$trial_cat->name} ✅\n";
			}
		}
	}
	
}


public function get_homepage_data_embedding(){
	
	$homepage_html = "";
	
	$this->db->select('id');
	$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','homepage');
	
	if(empty($record_exist)){
			
		/***** mission statement ****/
		$mission_statement_content = $this->query_model->getBySpecific('tbl_homepage_mission_statement','id',1);
		if(isset($mission_statement_content) && $mission_statement_content[0]->is_display == 1){
			
			$homepage_html .= "Mission Statment : ".$this->get_replaced_data($this->get_plain_text($mission_statement_content[0]->title)).'. '.$this->get_replaced_data($this->get_plain_text($mission_statement_content[0]->description))."\n";
			
		}
		
		/****** home page getting started ******/
		$this->db->select(array('headline','title_1','desc_1','title_2','desc_2','title_3','desc_3'));
		$homePageGettingStarted = $this->query_model->getbyTable("tbl_homepage_getting_started");
		$homePageGettingStarted = !empty($homePageGettingStarted) ? $homePageGettingStarted[0] : '';
		
		$homepage_html .= 'Mission '. $this->get_replaced_data($this->get_plain_text($homePageGettingStarted->headline)).":\n";
		$homepage_html .= "- ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->title_1))." : ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->desc_1))."\n";
		$homepage_html .= "- ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->title_2))." : ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->desc_2))."\n";
		$homepage_html .= "- ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->title_3))." : ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->desc_3))."\n";
		
		
		/*********** featured programs **********/
		$this->db->select('f.*, p.program, c.cat_name');
		$this->db->from('tblfeaturedprogram f');
		$this->db->join('tblprogram p', 'p.id = f.program_id', 'left');
		$this->db->join('tblcategory c', 'c.cat_id = p.category', 'left');
		$this->db->order_by("f.pos", "ASC");		
		$this->db->where('f.published', 1);
		$query = $this->db->get();
		$featuredprograms = $query->result();
		//echo '<pre>featuredprograms'; print_r($featuredprograms); die;
		
		$homepage_html .= "Featured Programs:\n";
		
		foreach($featuredprograms as $featuredprogram){
			
				$base_url = base_url();
				$featured_pro_url = '';
				if($featuredprogram->custom_url_checkbox == 1){
					$featured_pro_url = $featuredprogram->custom_url;
				}else{
					if($featuredprogram->p_type == 'program'){	
						if($featuredprogram->program_id == 0)
							{
								$featured_pro_url = str_replace('http://','https://',$featuredprogram->program_category_url);
							} else{
								$featured_pro_url = str_replace('http://','https://',$featuredprogram->program_url);
							}
					} else{
						$featured_pro_url = $featuredprogram->url;
					}
				}
			
			$program_title = $this->get_replaced_data($this->get_plain_text($featuredprogram->program_title));
			$program_description = $this->get_replaced_data($this->get_plain_text($featuredprogram->program_description));
			$summary=str_ireplace('<p>','',$featuredprogram->summary);
			$summary=str_ireplace('</p>','',$summary); 
			$program_summery = $this->get_replaced_data($this->get_plain_text($summary));

			$homepage_html .= "- Program Name: {$program_title}\n";
			$homepage_html .= " Age : {$program_description}\n";
			$homepage_html .= " Summery : {$program_summery}\n";
			$homepage_html .= " Url : {$featured_pro_url}\n";
			
			
		}
		
		/************ About Main Instructor ********/
		$this->db->where("id", 1);
		$about_main_instructor = $this->db->get("tbltab")->row_array();
		
		$homepage_html .= "About Main Instructor:\n";
		$homepage_html .= "- ".$this->get_replaced_data($this->get_plain_text($about_main_instructor['headline'])).'\n '.$this->get_replaced_data($this->get_plain_text($about_main_instructor['content'])).'\n ';
		
		
		$insertData  = array();
		$insertData['record_type'] = 'homepage';
		$insertData['record_id'] = 0;
		$insertData['content'] = $homepage_html;
		$insertData['created'] = date('Y-m-d H:i:s');
		$insertData['updated'] = date('Y-m-d H:i:s');

		$this->query_model->insertData('chatbot_content', $insertData);

		 echo "Homepage ✅\n";
	}
		 
}


public function get_website_info_data_embedding($is_multi_location){
	
	$this->db->select(array('title','h1_tag','top_bar_text','email'));
	$site_setting = $this->query_model->getBySpecific('tblsite','id',1);
	$site_setting = $site_setting[0];
	
	$meta_variables = $this->query_model->getByTable('tblmetavariable');
	$meta_variables = $meta_variables[0];
	
	$website_info_html = "";
	
	$this->db->select('id');
	$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','website_info');
	
	if(empty($record_exist)){
		
		$website_info_html .= "Website Information : \n";
		$website_info_html .= "- School Name : {$site_setting->title}\n";
		$website_info_html .= "Total Locations : ".$this->get_replaced_data($this->get_plain_text($site_setting->top_bar_text))."\n";
		
		$website_info_html .= "Owner Name : {$meta_variables->meta_school_owner_name}\n";
		$website_info_html .= "Main Instructor : {$meta_variables->main_instructor}\n";
		$website_info_html .= "School Phone Number : {$meta_variables->phone}\n";
		
		if($is_multi_location == 0){
			
			$this->db->select(array('address','suite','city','state','zip','phone','email'));
			
			$this->db->where("published", 1);
			$this->db->where("main_location", 1);
			$locations = $this->query_model->getbyTable("tblcontact");
			$website_info_html .= "School Address : {$meta_variables->address}, {$meta_variables->suite}, {$meta_variables->city}, {$meta_variables->state}, {$meta_variables->zip}\n";
			
			$website_info_html .= "School Email : {$site_setting->email}\n";
		}
		
		$insertData  = array();
		$insertData['record_type'] = 'website_info';
		$insertData['record_id'] = 0;
		$insertData['content'] = $website_info_html;
		$insertData['created'] = date('Y-m-d H:i:s');
		$insertData['updated'] = date('Y-m-d H:i:s');

		$this->query_model->insertData('chatbot_content', $insertData);

		 echo "Website Information ✅\n";
	}
}


public function get_aboutpage_data_embedding($is_multi_location = 0){
	$this->db->where('id',2);
	$multiAbout = $this->query_model->getbyTable("tblconfigcalendar");
	$is_multi_about = $multiAbout[0]->field_value;
	
	$this->db->where("id", 3);
	$multiStaff = $this->query_model->getbyTable("tblconfigcalendar");
	$is_multi_staff = $multiStaff[0]->field_value;
	
	$this->db->select(array('id','name'));
	$this->db->where('main_location', 1);
	$mainLocation = $this->query_model->getbyTable("tblcontact");
	
	$main_location_id = isset($mainLocation[0]) ? $mainLocation[0]->id : ''; 
	
	$locationIds = array();
	$locationIds[$main_location_id] = $main_location_id;
	if($is_multi_location == 1 && $is_multi_about == 1){
		
		$this->db->select(array('id','name'));
		$this->db->where("published", 1);
		$this->db->where("location_type", 'regular_link');
		$locations = $this->query_model->getbyTable("tblcontact");
		
		if(!empty($locations)){
			foreach($locations as $location){
				$locationIds[$location->id] = $location->name;
			}
		}
	}
	
	
	$aboutus_html = "";
	
	if(!empty($locationIds)){
		foreach($locationIds as $location_id => $location_name){
			
			$this->db->select('id');
			$this->db->where('record_id',$location_id);
			$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','about_us');
			
			if(empty($record_exist)){
					
				$this->db->select(array('title','sub_title','description'));
				$this->db->where("location_id", $location_id);
				$about_main_instructor = $this->query_model->getbyTable("tbl_about_us");
				
				$this->db->select(array('title','sub_title','content'));
				$this->db->where("location_id", $location_id);
				$aboutContent = $this->query_model->getbyTable("tblaboutourschool");
				
				if($is_multi_staff == 0){
					$this->db->where("location_id", $main_location_id);
				} else {
					$this->db->where("location_id", $location_id);
				}
				$this->db->select(array('name','belt','position','experience','content'));
				$this->db->where("published", 1);
				$this->db->order_by('pos asc, id desc');
				$our_staffs = $this->query_model->getbyTable("tblstaff");
				
				$this->db->select(array('title','box_1_text','box_2_text','box_3_text','full_box_title','full_box_1_text','full_box_2_text','full_box_3_text'));
				$this->db->where("location_id", $location_id);
				$aboutTheAta = $this->query_model->getbyTable("tbl_about_the_ata");
				
				
				
				if($is_multi_location == 1 && $is_multi_about == 1){
					$aboutus_html .= "$location_name - About Us: \n";
				}else{
					$aboutus_html .= "About Us: \n";
				}
				
				if(isset($about_main_instructor) && !empty($about_main_instructor)){
					$aboutus_html .= "- Main Instructor ". $this->get_replaced_data($this->get_plain_text($about_main_instructor[0]->title))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($about_main_instructor[0]->sub_title))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($about_main_instructor[0]->description))." \n ";
				}
				
				if(isset($aboutContent) && !empty($aboutContent)){
					$aboutus_html .= "- ". $this->get_replaced_data($this->get_plain_text($aboutContent[0]->title))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutContent[0]->sub_title))." \n ";
				}
				
				if(isset($aboutTheAta) && !empty($aboutTheAta)){
					$aboutus_html .= "- ". $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->title))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->box_1_text))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->box_2_text))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->box_3_text))." \n ";
					
					$aboutus_html .= "- ". $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->full_box_title))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->full_box_1_text)).", \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->full_box_2_text)).", \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->full_box_3_text)).", \n ";
				}
				
				if(isset($our_staffs) && !empty($our_staffs)){
					$aboutus_html .= " - Instructors: \n";
					
					foreach($our_staffs as $staff){
						$aboutus_html .= " - Instructor Name: {$staff->name} \n";
						$aboutus_html .= " Rank: {$staff->belt} \n";
						$aboutus_html .= " Position: {$staff->position} \n";
						if(!empty($staff->experience) && $staff->experience != 0){
						$aboutus_html .= " Experience: {$staff->experience} \n";
						}
						if(!empty($staff->content)){
						$aboutus_html .= " information: ".$this->get_replaced_data($this->get_plain_text($staff->content))." \n";
						}
					}
				}
				
				
				$insertData  = array();
				$insertData['record_type'] = 'about_us';
				$insertData['record_id'] = $location_id;
				$insertData['content'] = $aboutus_html;
				$insertData['created'] = date('Y-m-d H:i:s');
				$insertData['updated'] = date('Y-m-d H:i:s');
				
				$this->query_model->insertData('chatbot_content', $insertData);
				
				 echo "About Us {$location_name} ✅\n";
			}	 
		}
		
		//echo $aboutus_html;die;
	}
}


public function get_programs_data_embedding(){
	
	$this->db->order_by('pos','ASC');
	$this->db->where('published',1);
	$this->db->select(array('cat_id','cat_name'));
	$program_categories = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
	
	if(!empty($program_categories)){
		foreach($program_categories as $program_category){
			
			
			$this->db->order_by('pos','ASC');
			$this->db->where('published',1);
			$this->db->select(array('id','program','body_title','body_desc','benefits_title','benefits_headline_1','benefits_headline_2','benefits_headline_3','headling_title','headling_desc','headling_headline_1','headling_headline_2','headling_headline_3','benefits_2_title','benefits_2_headline_1','benefits_2_headline_2','benefits_2_headline_3','white_stripe2_desc','faq_ids'));
			$programs = $this->query_model->getBySpecific('tblprogram','category',$program_category->cat_id);
			
			//$programs = $this->query_model->getBySpecific('tblprogram','id',14);
			
			//Benefits   'benefits_title','benefits_headline_1','benefits_headline_2','benefits_headline_3'
			//mission statement  $allProgramRows
			if(!empty($programs)){
				foreach($programs as $program){
					$this->db->select('id');
					$this->db->where('record_id',$program->id);
					$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','program');
					
					if(empty($record_exist)){
						
						$program_html = "";
						$program_html .= "Program : ".$this->get_replaced_data($this->get_plain_text($program->program))." \n";
						$program_html .= "Title : ".$this->get_replaced_data($this->get_plain_text($program->body_title))." \n";
						$program_html .= "Category : ".$this->get_replaced_data($this->get_plain_text($program_category->cat_name))." \n";
						
						$program_html .= "- Description : ".$this->get_replaced_data($this->get_plain_text($program->body_desc))." \n";
						
						$program_html .= "- Benefits Heading :  ".$this->get_replaced_data($this->get_plain_text($program->benefits_title))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_headline_1))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_headline_2))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_headline_3))." \n";
						
						$program_html .= "- ".$this->get_replaced_data($this->get_plain_text($program->headling_title))." : \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->headling_headline_1))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->headling_headline_2))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->headling_headline_3))." \n";
						
						$program_html .= "- ".$this->get_replaced_data($this->get_plain_text($program->benefits_2_title))." : \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_2_headline_1))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_2_headline_2))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_2_headline_3))." \n";
						
						$this->db->where("published", 1);
						$this->db->where("program_id", $program->id);
						$this->db->order_by("pos","asc");
						$this->db->select(array('title','description'));
						$allProgramRows = $this->query_model->getbyTable("tbl_program_rows");
						if(!empty($allProgramRows)){
							$program_html .= "- Mission statement : \n";
							foreach($allProgramRows as $program_row){
								$program_html .= $this->get_replaced_data($this->get_plain_text($program_row->title)).". ";
								$program_html .= $this->get_replaced_data($this->get_plain_text($program_row->description))." \n";
							}
						}
						
						$this->db->where("published", 1);
						$this->db->where("program_id", $program->id);
						$this->db->order_by("pos","asc");
						$this->db->select(array('title','description'));
						$allLittleProgramRows = $this->query_model->getbyTable("tbl_program_little_rows");
						
						if(!empty($allLittleProgramRows)){
							$program_html .= "- ".$this->get_replaced_data($this->get_plain_text($program->white_stripe2_desc))." : \n";
							foreach($allLittleProgramRows as $program_row){
								$program_html .=  $this->get_replaced_data($this->get_plain_text($program_row->title)).". ";
								$program_html .= $this->get_replaced_data($this->get_plain_text($program_row->description))." \n";
							}
						}
						
						
						$allProgramFaqs = array();
						$selectedFaqs = !empty($program->faq_ids) ?  unserialize($program->faq_ids) : '';
						if(!empty($selectedFaqs)){
							$this->db->order_by("pos","asc");
							$this->db->where_in('id', $selectedFaqs);
							$this->db->where('published',1);
							$allProgramFaqs = $this->query_model->getbyTable("tbl_program_faqs");
							
							if(!empty($allProgramFaqs)){
								$program_html .= "- Frequently Asked Questions : \n";
								foreach($allProgramFaqs as $faq){
									$program_html .= $this->get_replaced_data($this->get_plain_text($faq->title)).' '.$this->get_replaced_data($this->get_plain_text($faq->description))." \n";
									$program_html .= $this->get_replaced_data($this->get_plain_text($faq->title_2)).' '.$this->get_replaced_data($this->get_plain_text($faq->description_2))." \n";
								}
							}
						}
						
						$insertData  = array();
						$insertData['record_type'] = 'program';
						$insertData['record_id'] = $program->id;
						$insertData['content'] = $program_html;
						$insertData['created'] = date('Y-m-d H:i:s');
						$insertData['updated'] = date('Y-m-d H:i:s');
						
						$this->query_model->insertData('chatbot_content', $insertData);
						
						 echo "Program  {$program->program} ✅\n";
					}
				}
			}
			
		}
	}
	
}

public function get_plain_text($text){
	
	if(!empty($text)){
		$text = html_entity_decode(strip_tags(trim($text)));
	}
	
	return $text;
}

public function get_replaced_data($content){
	
	$content = $this->query_model->getDescReplace($content,'','','return-request');
	
	return $content;
}

}