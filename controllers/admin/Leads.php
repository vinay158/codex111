<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Leads extends CI_Controller {

	
	function __construct(){
		parent::__construct();
		$this->load->model('pagination_model');
		$this->load->library('pagination');
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }		
	}
	
	public function index()
	{
		
		$data['user_level']=$this->session->userdata['user_level'];
		
		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m');
		
		if(!isset($_GET['date'])){
			//$this->checkAndDeleteSimmilerEmailLeads();
		}
		
		$data['title'] = "Leads";
		$data['link_type'] = "leads/orders"; 
		
		$data['lead_types'] = array('email_opt_in'=>'Email Opt-in','free_trial'=>'Free Trial','paid_trial'=>'Paid Trial','upsell_trial'=>'Upsell','birthday_parties'=>'Birthday Parties / Summer Camp','contact_us'=>'Contact Us','dojocart'=>'Dojocart');
		
		
		$data['date_sort'] = (isset($_GET['date_sort']) && !empty($_GET['date_sort'])) ? $_GET['date_sort'] : 'last_30_days';
		
		$data['dateRanges'] = $this->getStartAndEndDate($data['date_sort']);
		//echo '<pre>'; print_r($data['dateRanges']); die;
		$lead_status = (isset($_GET['lead_status']) && !empty($_GET['lead_status'])) ? $_GET['lead_status'] : '';
		$tags = (isset($_GET['tags']) && !empty($_GET['tags'])) ? $_GET['tags'] : '';
		
		
		$this->db->order_by('sort_number','asc');
		$this->db->select(array('id','title','color_code'));
		if(!empty($lead_status)){
			$this->db->where("id", $lead_status);
		}
		$data['kanban_lead_status'] = $this->query_model->getbyTable("tbl_kanban_lead_status");
		$search_query = array(
							'kanban_status_id' => $lead_status,
							'tags' => $tags,
							);
		
		
		if($data['date_sort'] == "custom_range"){
			
			$data['start_date'] = (isset($_GET['start_date']) && !empty($_GET['start_date'])) ? $_GET['start_date'] : '';
			$data['end_date'] = (isset($_GET['end_date']) && !empty($_GET['end_date'])) ? $_GET['end_date'] : '';
		}else{
			$data['start_date'] = $data['dateRanges']['start_date'];
			$data['end_date'] =  $data['dateRanges']['end_date'];
		}
		
		$lead_type =  (isset($_GET['lead_type']) && !empty($_GET['lead_type'])) ? $_GET['lead_type'] : 'all';
		$location = (isset($_GET['location']) && !empty($_GET['location'])) ? $_GET['location'] : '';
		
		/*$data['leads'] = array();
		$data['filterd_leads'] = array();
		
		
		if($lead_type == "all" || $lead_type == "email_opt_in"){
			$data['leads']['email_opt_in_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'email_opt_in',$location,$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "free_trial"){
			$data['leads']['free_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'free_trial',$location,$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "paid_trial"){
			$data['leads']['paid_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'paid_trial',$location,$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "upsell_trial"){
			$data['leads']['upsell_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'upsell_trial',$location,$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "birthday_parties"){
			$data['leads']['birthday_parties_leads'] = $this->getBirthdayPartiesLeads($data['start_date'],$data['end_date'],$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "contact_us"){
			$data['leads']['contact_us_leads'] = $this->getContactUsLeads($data['start_date'],$data['end_date'],$location,$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "dojocart"){
			$data['leads']['dojocart_leads'] = $this->getDojocartLeads($data['start_date'],$data['end_date'],$location,$search_query);
		}
		
		$data['custom_filterd_leads'] = array();
		if(isset($data['leads']) && !empty($data['leads'])){
			
			foreach($data['leads'] as $key=> $lead_data){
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
						
						$data['filterd_leads'][$lead->email][$unique_id] = $lead;
						$data['filterd_leads'][$lead->email][$unique_id]->lead_type = $lead_type;
						
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$data['filterd_leads'][$lead->email][$unique_id]->created = $lead->date_added;
							$data['filterd_leads'][$lead->email][$unique_id]->offer_type = "";
							$data['filterd_leads'][$lead->email][$unique_id]->trans_status = "";
							if($lead_type == "contact_us"){
								if(!empty($lead->school)){
									$this->db->select(array('id','name'));
									$locationDetail = $this->query_model->getBySpecific('tblcontact','name',$lead->school);
									if(!empty($locationDetail)){
										$data['filterd_leads'][$lead->email][$unique_id]->location_id = $locationDetail[0]->id;
									}
								}
								
							}
						}elseif($lead_type == "dojocart"){
							$data['filterd_leads'][$lead->email][$unique_id]->location_id = $lead->location;
						}
						
						$data['custom_filterd_leads'][$lead->email][$unique_id]['created'] = $created;
						$data['custom_filterd_leads'][$lead->email][$unique_id]['email'] = $lead->email;
						$data['custom_filterd_leads'][$lead->email][$unique_id]['unique_id'] = $unique_id;
					$a++;
					}
				}
				
			}
		}
		
		$orderLeadsSortEmail = array();
		$data['all_leads'] = array();
		
		if(isset($data['custom_filterd_leads']) && !empty($data['custom_filterd_leads'])){
			foreach($data['custom_filterd_leads'] as $lead_data){
				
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
					$lead = isset($data['filterd_leads'][$newlead_data['email']][$newlead_data['unique_id']]) ? $data['filterd_leads'][$newlead_data['email']][$newlead_data['unique_id']] : '';
					
					if(!empty($lead)){
						$created_date = strtotime($lead->created);
						$data['all_leads'][$created_date] = $lead;
					}
					
				}
			}
			
			krsort($data['all_leads']);
			
		}*/
		
		//echo '<pre>'; print_r($data['all_leads']); die;
		//echo '<pre>orderLeadsSortEmail'; print_r($data['all_leads']); die;
		/*echo '<pre>'; print_r($data['filterd_leads']); die;
		$data['all_leads'] = array();
		$orderLeadsFiltered = array();
		if(isset($data['filterd_leads']) && !empty($data['filterd_leads'])){
			foreach($data['filterd_leads'] as $lead_data){
				foreach($lead_data as $key => $lead){
					$data['all_leads'][strtotime($lead->created)] = $lead;
				}
			}
			
			krsort($data['all_leads']);
			
			//echo '<pre>orderLeadsSortEmail'; print_r($orderLeadsSortEmail); die;
			
		}*/
		
		/*$data['all_leads'] = array();
		if(!empty($data['filterd_leads'])){
			foreach($data['filterd_leads'] as $email => $lead_data){
				$last_date = '';
				foreach($lead_data as $key => $lead){
					if(strtotime($lead->created) > $last_date){
						$last_date = strtotime($lead->created);
						$data['all_leads'][$lead->email] = $lead;
					}
				}
			}
		}*/
	//echo '<pre>'; print_r($data['all_leads']); die;	
		
		$this->db->where('id',1);
		$data['multiLocation'] = $this->query_model->getbyTable("tblconfigcalendar");
				
		$this->db->where("published", 1);
		$this->db->where("location_type", 'regular_link');
		/*if($data['multiLocation'][11]->field_value == 1){
			$this->db->where("main_location", 0);
		}*/
		$this->db->select(array('id','name'));
		$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
		
		$this->db->order_by('sort_number','asc');
		$this->db->select(array('id','title','color_code'));
		$data['kanban_lead_all_status'] = $this->query_model->getbyTable("tbl_kanban_lead_status");
		
		$this->db->order_by('id','desc');
		$this->db->group_by('tag');
		$this->db->select('tag');
		$data['kanban_lead_tags'] = $this->query_model->getbyTable("tbl_kanban_lead_tags");
		
		$this->load->view('admin/all_leads',$data);
		
}

public function get_filtered_lead_data($leads){
	$result = array();
	if(!empty($leads)){
		foreach($leads as $lead){
			$result[$lead->email] = $lead;
		}
	}
	
	return $result;
}

public function getOrderLeads($start_date,$end_date,$lead_type,$location = '',$search_query,$request_type= ''){
	
	/**** records ****/
	$where = 'is_delete = 0 and ';
	if(isset($location) && !empty($location)){
		//$this->db->where('location_id',$location);
		$where .= 'location_id ='.$location.' and ';
	}
	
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
	
	$where .= $this->kanbanFilterSearchQuery($search_query,'trial_offer_lead');
	
	if($request_type == "export_csv"){
		$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,last_order_id,offer_type,trans_status,is_unique_trial,trial_id,created,is_delete,kanban_status_id,program_id,amount,child_name,child_age,coupon_code,coupon_discount,page_url,upsells_title,lead_source,sales_tax_amount from tblorders order by id desc) as orders where ".$where);
	}else{
		$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,last_order_id,offer_type,trans_status,is_unique_trial,trial_id,created,is_delete,kanban_status_id,lead_source,sales_tax_amount from tblorders order by id desc) as orders where ".$where);
	}
	
	$leads = $query->result();
	
	return $leads;
}
	
	
public function getBirthdayPartiesLeads($start_date,$end_date,$location = '',$search_query,$request_type= ''){
	
	$where = 'is_delete = 0 and ';
	
	if(isset($location) && !empty($location)){
		
		$this->db->select('bdy_form_location_dropdown');
		$site_setting_info = $this->query_model->getBySpecific('tblsite','id',1);
		if($site_setting_info[0]->bdy_form_location_dropdown == 1){
			$where .= 'location_id ='.$location.' and ';
		}
	}
	
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') <= '".$end_date."'";
	
	$where .= $this->kanbanFilterSearchQuery($search_query,'birthday_party_lead');
	
	if($request_type == "export_csv"){
		$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,party_date,guests,date_added,is_delete,kanban_status_id,reserve_or_schedule,program_id from tblbirthdayparty order by id desc) as orders where ".$where);
	}else{
		$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,party_date,guests,date_added,is_delete,kanban_status_id from tblbirthdayparty order by id desc) as orders where ".$where);
	}
	$leads = $query->result();
	
	
	
	/*$this->db->where("DATE_FORMAT(date_added,'%Y-%m-%d') >= ", $start_date);
	$this->db->where("DATE_FORMAT(date_added,'%Y-%m-%d') <= ", $end_date);
	$this->db->order_by("id", "desc");
	$this->db->group_by('email');
	$this->db->select(array('id','name','last_name','phone','email','location_id','party_date','guests','date_added'));
	$leads = $this->query_model->getByTable('tblbirthdayparty');*/
	
	return $leads;
}
	
public function getContactUsLeads($start_date,$end_date,$location = '',$search_query,$request_type= ''){
	
	$where = 'is_delete = 0 and ';
	if(isset($location) && !empty($location)){
		$this->db->select(array('id','name'));
		$locationDetail = $this->query_model->getBySpecific('tblcontact','id',$location);
		if(!empty($locationDetail)){
			$where .= 'school ="'.$locationDetail[0]->name.'" and '; 
		}
		
	}
	
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(date_added,'%Y-%m-%d') <= '".$end_date."'";
	
	
	$where .= $this->kanbanFilterSearchQuery($search_query,'contactus_lead');
	
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,school,message,date_added,is_delete,kanban_status_id from tblcontactusleads order by id desc) as orders where ".$where);
	$leads = $query->result();
	
	
	/*$this->db->where("DATE_FORMAT(date_added,'%Y-%m-%d') >= ", $start_date);
	$this->db->where("DATE_FORMAT(date_added,'%Y-%m-%d') <= ", $end_date);
	if(isset($location) && !empty($location)){
		$this->db->where('school',$location);
	}
	$this->db->order_by("id", "desc");
	$this->db->group_by('email');
	$this->db->select(array('id','name','last_name','phone','email','school','message','date_added'));
	$leads = $this->query_model->getByTable('tblcontactusleads');*/
	
	return $leads;
}

public function getDojocartLeads($start_date,$end_date,$location = '',$search_query,$request_type= ''){
	
	$where = 'is_delete = 0 and ';
	if(isset($location) && !empty($location)){
		$where .= 'location ='.$location.' and ';
	}
	
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') <= '".$end_date."'"; 
	
	$where .= $this->kanbanFilterSearchQuery($search_query,'dojocart_lead');
	
	//"select * from (select DISTINCT email,id,name,last_name,phone,location,product_id,offer_type,amount,trans_status,created,is_delete,kanban_status_id from tbl_dojocart_orders order by id desc) as orders where ".$where." GROUP by orders.email"
	
	if($request_type == "export_csv"){
		$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location,product_id,offer_type,amount,trans_status,created,is_delete,kanban_status_id,quantity,upsells_title,items_list,coupon_code,coupon_discount,tax,custom_fields from tbl_dojocart_orders order by id desc) as orders where ".$where);
	}else{
		$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location,product_id,offer_type,amount,trans_status,created,is_delete,kanban_status_id from tbl_dojocart_orders order by id desc) as orders where ".$where);
	}
	$leads = $query->result();
	
	/*$this->db->where("DATE_FORMAT(created,'%Y-%m-%d') >= ", $start_date);
	$this->db->where("DATE_FORMAT(created,'%Y-%m-%d') <= ", $end_date);
	if(isset($location) && !empty($location)){
		$this->db->where('location',$location);
	}
	$this->db->order_by("id", "desc");
	$this->db->group_by('email');
	$this->db->select(array('id','name','last_name','phone','email','location','product_id','offer_type','amount','trans_status','created'));
	$leads = $this->query_model->getByTable('tbl_dojocart_orders');*/
	
	return $leads;
}


public function kanbanFilterSearchQuery($search_query,$lead_type){
	$where = '';
							
	$kanban_status_id = (isset($search_query['kanban_status_id']) && !empty($search_query['kanban_status_id'])) ? $search_query['kanban_status_id'] : '';
	
	$tags = (isset($search_query['tags']) && !empty($search_query['tags'])) ? $search_query['tags'] : '';
	
	if(!empty($kanban_status_id)){
		$where .= ' and kanban_status_id = "'.$kanban_status_id.'"';
	}
	
	
	if(!empty($tags)){
		$orderIds = array();
		
		$this->db->select('order_id');
		$this->db->where('lead_type',$lead_type);
		$order_ids = $this->query_model->getBySpecific('tbl_kanban_lead_tags','tag',$tags);
		
		if(!empty($order_ids)){
			foreach($order_ids as $order_id){
				$orderIds[$order_id->order_id] = $order_id->order_id;
			}
			
			if(!empty($orderIds)){
				
				$orderids = implode(',',$orderIds);
				$where .= " and id IN ($orderids)";
			}
		}else{
			$where .= " and id = 0";
		}
		
	}
	return $where;
}






public function ajax_trial_lead_info(){
	/*$_POST['action'] = "get_record";
	$_POST['email'] = "dojodeveloper158@gmail.com";
	$_POST['lead_id'] = 94;
	$_POST['lead_type'] = 'mini_trial';*/
	
		$data = array();
		$data['orders'] = array();
		if(isset($_POST['action']) && $_POST['action'] == "get_record"){
			$lead_id = isset($_POST['lead_id']) ? $_POST['lead_id'] : '';
			$lead_type = isset($_POST['lead_type']) ? $_POST['lead_type'] : '';
			$email = isset($_POST['email']) ? $_POST['email'] : '';
			
			if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$field_filter = 'email';
			}else{
				$field_filter = 'phone';
			}
			
			if(!empty($lead_id) && !empty($email) && !empty($lead_type)){
				
				$data['main_lead'] =  $this->getMainLeadById($lead_id,$lead_type);
				
				$data['lead_types'] = array('email_opt_in'=>'Email Opt-in','free_trial'=>'Free Trial','paid_trial'=>'Paid Trial','upsell_trial'=>'Upsell','contact_us'=>'Contact Us','dojocart'=>'Dojocart','birthday_parties'=>'Birthday Parties / Summer Camp');
				
				foreach($data['lead_types'] as $lead_type => $lead_name){
					//if($lead_type != "upsell_trial"){
						$data['all_leads'][$lead_type.'_leads'] = $this->getAllLeadsByEmail($email,$lead_type,$field_filter);
					//}
				}
				
				//echo '<pre>'; print_r($data['all_leads']); die;
				
				if(isset($data['all_leads']) && !empty($data['all_leads'])){
			
					foreach($data['all_leads'] as $key=> $lead_data){
						
						$a = 0;
						if(!empty($lead_data)){
							foreach($lead_data as $lead){
								$type = '';
								$type = str_replace('_leads','',$key);
								if($type == "birthday_parties" || $type == "contact_us" ){
									$lead->created = $lead->date_added;
								}else{
									$lead->created = $lead->created;
								}
								
								$date_created = strtotime($lead->created);
								
								$data['orders'][$date_created][$a] = $lead;
								$data['orders'][$date_created][$a]->lead_type = $type;
								if($type == "birthday_parties" || $type == "contact_us" ){
									$data['orders'][$date_created][$a]->offer_type = "";
									$data['orders'][$date_created][$a]->trans_status = "";
									if($type == "contact_us"){
										if(!empty($lead->school)){
											$this->db->select(array('id','name'));
											$locationDetail = $this->query_model->getBySpecific('tblcontact','name',$lead->school);
											if(!empty($locationDetail)){
												$data['orders'][$date_created][$a]->location_id = $locationDetail[0]->id;
											}
										}
										
									}
								}elseif($type == "dojocart"){
									$data['orders'][$date_created][$a]->location_id = $lead->location;
								}
							$a++;
							}
						}
						
					}
				}
				
				krsort($data['orders']);
				//echo '<pre>'; print_r($data['orders']); die;
			
			}
			
		}
	
	
		$this->load->view('admin/ajax_trial_lead_info',$data);
		
}


public function getAllLeadsByEmail($email,$lead_type,$field_filter = "email"){
	
	$result = array();
	
	if($lead_type == "birthday_parties"){
		$this->db->select(array('email','id','name','last_name','phone','location_id','party_date','guests','date_added','ip_address','gdpr_compliant_checkbox','client_country_name','reserve_or_schedule','kanban_status_id'));
		$this->db->where('is_delete',0);
		$result = $this->query_model->getBySpecific('tblbirthdayparty', $field_filter,$email);
	
	}elseif($lead_type == "contact_us"){
		$this->db->select(array('email','id','name','last_name','phone','school','message','date_added','ip_address','gdpr_compliant_checkbox','client_country_name','kanban_status_id'));
		$this->db->where('is_delete',0);
		$result = $this->query_model->getBySpecific('tblcontactusleads', $field_filter,$email);
	
	}elseif($lead_type == "dojocart"){
		$this->db->select(array('email','id','name','last_name','phone','location','product_id','offer_type','amount','trans_status','created','is_multi_item_dojocart','quantity','coupon_code','coupon_discount','tax','amount','custom_fields','ip_address','client_country_name','kanban_status_id','product_title','location_name'));
		$this->db->where('is_delete',0);
		$result = $this->query_model->getBySpecific('tbl_dojocart_orders', $field_filter,$email);
	
	}else{
		
		if($lead_type == "email_opt_in"){ 
			$this->db->where('offer_type',NULL);
		}elseif($lead_type == "free_trial"){
			$this->db->where('offer_type','Free');
			$this->db->where('last_order_id',0);
		}elseif($lead_type == "paid_trial"){
			$this->db->where('offer_type','Paid');
			$this->db->where('last_order_id',0);
		}elseif($lead_type == "upsell_trial"){
			$this->db->where('last_order_id >',0);
		}
		$this->db->select(array('email','id','name','last_name','phone','location_id','last_order_id','offer_type','trans_status','is_unique_trial','trial_id','created','child_name','child_age','program_id','upsells_title','coupon_code','coupon_discount','amount','ip_address','gdpr_compliant_checkbox','client_country_name','page_url','kanban_status_id','lead_source','child_address','child_dob','program_name','program_age','sales_tax_amount'));
		$this->db->where('is_delete',0);
		$result = $this->query_model->getBySpecific('tblorders', $field_filter,$email);
	}
	
	return $result;
}


public function getMainLeadById($lead_id,$lead_type){
	
	if($lead_type == "birthday_parties"){
		$this->db->select(array('email','id','name','last_name','phone','location_id','party_date','guests','date_added'));
		$this->db->where('is_delete',0);
		$result = $this->query_model->getBySpecific('tblbirthdayparty', 'id',$lead_id);
	}elseif($lead_type == "contact_us"){
		$this->db->select(array('email','id','name','last_name','phone','school','message','date_added'));
		$this->db->where('is_delete',0);
		$result = $this->query_model->getBySpecific('tblcontactusleads', 'id',$lead_id);
	}elseif($lead_type == "dojocart"){
		$this->db->select(array('email','id','name','last_name','phone','location','product_id','offer_type','amount','trans_status','created'));
		$this->db->where('is_delete',0);
		$result = $this->query_model->getBySpecific('tbl_dojocart_orders', 'id',$lead_id);
	}else{
		$this->db->select(array('email','id','name','last_name','phone','location_id','last_order_id','offer_type','trans_status','is_unique_trial','trial_id','created'));
		$this->db->where('is_delete',0);
		$result = $this->query_model->getBySpecific('tblorders', 'id',$lead_id);
	}
	
	$result = !empty($result) ? $result[0] : array();
	
	return $result;
}

public function ajax_delete_single_lead(){
	
	if(isset($_POST['action']) && $_POST['action'] == "delete_single_lead"){
		$item_id = (isset($_POST['item_id']) && !empty($_POST['item_id'])) ? $_POST['item_id'] : '';
		$lead_type = (isset($_POST['lead_type']) && !empty($_POST['lead_type'])) ? $_POST['lead_type'] : '';
		$email = (isset($_POST['email']) && !empty($_POST['email'])) ? $_POST['email'] : '';
		
		if(!empty($item_id) && !empty($lead_type) && !empty($email)){
			$table_name = '';
			if($lead_type == "birthday_parties"){
				$table_name = 'tblbirthdayparty';
			}elseif($lead_type == "contact_us"){
				$table_name = 'tblcontactusleads';
			}elseif($lead_type == "dojocart"){
				$table_name = 'tbl_dojocart_orders';
			}else{
				$table_name = 'tblorders';
			}
				
			$data['is_delete'] = 2;
			$this->db->where("email", $email);
			$this->db->where("id", $item_id);
			$this->db->update($table_name, $data); 
			
			echo 1; die;
		}
	}
}
	
public function ajax_delete_record(){
	
	parse_str($_POST['formData'], $searcharray);
		
		$id = isset($searcharray['delete-item-id']) ? $searcharray['delete-item-id'] : 0;
		$email = isset($searcharray['delete-lead-email']) ? $searcharray['delete-lead-email'] : '';
		$lead_type = isset($searcharray['lead_type']) ? $searcharray['lead_type'] : '';
		$delete_lead_source = isset($searcharray['delete_lead_source']) ? $searcharray['delete_lead_source'] : '';
		
		if(!empty($id) && !empty($lead_type) && !empty($email)){
			$tables = array('tblorders','tblbirthdayparty','tblcontactusleads','tbl_dojocart_orders');
			
			foreach($tables as $table){ 
				$data['is_delete'] = 2;
				$this->db->where("is_delete", 0);
				if($delete_lead_source == "chatbot"){
					
					$this->db->where("phone", $email);
				}else{
					$this->db->where("email", $email);
				}
				
				$this->db->update($table, $data);
			}
			
			echo 1; die;
		}
		exit();	
}
	
	
	
	
	public function trial(){
		
		$this->db->select('tblpayments.*, tblprogram.program');
		$this->db->from('tblpayments');
		$this->db->join('tblprogram', 'tblprogram.id = tblpayments.program_of_interest', 'left');
		$this->db->order_by("date_added", "desc");
		$this->db->order_by("tblpayments.id", "desc");
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$data['trials'] = $query->result();	
		
		$data['title'] = "Trial Leads";
		$data['link_type'] = "leads/trial";
			
		$this->load->view('admin/trialleads', $data);
	}
	
	function editTrial($id){
		
		$this->db->select('*');
		$this->db->from('tblorders');
		$this->db->where("tblorders.id", $id);
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$data['trial'] = $query->row_object();	
		//echo '<pre>'; print_r($data['trial']); echo '</pre>';	

		$this->db->select('*');
		$this->db->from('tblprogram');
		$query = $this->db->get();		
		$data['programs'] = $query->result();	
		
		$data['locations'] = $this->query_model->getAllPublishedLocation();
		
		//echo '<pre>'; print_r($data['programs']); echo '</pre>';		
		//echo '<pre>'; print_r($data['locations']); echo '</pre>';				
		
		$data['title'] = "Trial Leads";
		$data['link_type'] = "leads/trial";
			
		$this->load->view('admin/trialleads_edit', $data);
		
	}
	
	
	
	
	function deleteTrial($id){
		
		$this->load->helper(array('url'));
		$base_url = base_url();
		
		if(isset($id)){
			$this->db->where("id", $id);
			$this->db->delete("tblpayments");
			redirect($base_url.'admin/leads/trial');
		}
	}
	
	function exportTrials(){
		
		$this->db->select('tblpayments.*, tblprogram.program');
		$this->db->from('tblpayments');
		$this->db->join('tblprogram', 'tblprogram.id = tblpayments.program_of_interest', 'left');
		$this->db->order_by("date_added", "desc");
		$this->db->order_by("tblpayments.id", "desc");
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$trials = $query->result();	
		
		header("Content-type: text/csv");
		header("Content-Disposition: attachment; filename=trial-leads.csv");
		header("Pragma: no-cache");
		header("Expires: 0");
		
		$file = fopen('php://output', 'w');                              
      	fputcsv($file, array('Name', 'Phone', 'Email', 'Age', 'Program of interest', 'School of interest', 'Message', 'Payment Status', 'Date added'));
		
		foreach($trials as $trial){
			$record = array($trial->name, $trial->phone, $trial->email, $trial->age, $trial->program_of_interest, $trial->school_of_interest,
							str_replace(',', ' ', $trial->message), $trial->payment_status, $trial->date_added);
			fputcsv($file, $record);				
		}
		fclose($file);
		exit();	
		
	}
	
	function updateTrialLeads(){
		//echo '<pre>'; print_r($_POST); echo '</pre>'; die;
		
		$id	= $this->input->post('id');
		$data['name']	= $this->input->post('name');
		$data['last_name']	= $this->input->post('last_name');
		$data['phone']	= $this->input->post('phone');
		$data['email'] = $this->input->post('email');
		//$data['age'] = $this->input->post('age');
		$data['location_id'] = $this->input->post('school_interest');
		$data['program_id'] = $this->input->post('program');
		//$data['message'] = $this->input->post('message');
		
		$this->db->where('id', $id);
		$this->db->update('tblorders', $data); 
		redirect('admin/leads/orders');		
	}
	
	function birthdayparties($page = 1){
		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m');

		$this->db->where("DATE_FORMAT(date_added,'%Y-%m')", $date);
		$totalOrders = $this->query_model->getBySpecific('tblbirthdayparty', 'is_delete',0);
		
		$totalOrders = count($totalOrders);
		
		$data['title'] = "Birthday Parties / Summer Camp Leads";
		$data['link_type'] = "leads/birthdayparties";
		
		$config = array();
	
		$config['per_page']= 20;
		$config['page']= $page;
		$config['uri_segment'] = 4;
		$config['use_page_numbers'] = TRUE;

		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$config['base_url']= base_url().'admin/leads/birthdayparties'; 
		
		$config['total_rows'] = $totalOrders;
		$offset = ($page  == 1) ? 0 : ($page * $config['per_page']) - $config['per_page'];
		$this->db->where('is_delete',0);
		$this->db->order_by("id", "desc");
		$this->db->where("DATE_FORMAT(date_added,'%Y-%m')", $date);
		$data['parties'] = $this->pagination_model->fetch_data('tblbirthdayparty',$config["per_page"], $offset, $config['total_rows']);
		$this->pagination->initialize($config);
		//echo '<pre>'; print_r($data['staff']); die;
		$data['paginglinks'] = $this->pagination->create_links();
		$data['config'] = $config;
		//echo '<pre>';print_r($config['total_rows']);
		
		$number = ($page * $config['per_page']) - $config['per_page'];
		$data['number'] = $number + 1;
		
		$this->load->view('admin/birthdayleads',$data);
		
	}
	
	function editBdayLead($id){
		
		$this->db->select('*');
		$this->db->from('tblbirthdayparty');
		$this->db->where("tblbirthdayparty.id", $id);
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$data['record'] = $query->row_object();	
		//echo '<pre>'; print_r($data['record']); echo '</pre>';					
		
		$data['title'] = "Birthday Leads";
		$data['link_type'] = "leads/birthdayparties";
			
		$this->load->view('admin/bdayleads_edit', $data);
		
	}
	
	function updateBdayLeads(){
		//echo '<pre>'; print_r($_POST); echo '</pre>';
		
		$id	= $this->input->post('id');
		$data['name']	= $this->input->post('name');
		$data['phone']	= $this->input->post('phone');
		$data['email'] = $this->input->post('email');
		$data['party_date'] = $this->input->post('party_date');
		$data['guests'] = $this->input->post('guests');
		
		$this->db->where('id', $id);
		$this->db->update('tblbirthdayparty', $data); 
		redirect('admin/leads/birthdayparties');		
	}
	
	
	function exportBday(){
		
		$this->db->select('*');
		$this->db->from('tblbirthdayparty');
		$this->db->order_by("date_added", "desc");
		$this->db->order_by("id", "desc");
		$this->db->where('is_delete',0);
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$records = $query->result();	
		
		header("Content-type: text/csv");
		header("Content-Disposition: attachment; filename=bday-leads.csv");
		header("Pragma: no-cache");
		header("Expires: 0");
		
		$file = fopen('php://output', 'w');                              
      	fputcsv($file, array('Name','Last Name', 'Phone', 'Email', 'Party Date', 'Number of Guests', 'Date added'));
		
		foreach($records as $r){
			$name = ucfirst($r->name);
			$last_name = ucfirst($r->last_name);
			$record = array($name,$last_name, $r->phone, $r->email, $r->party_date, $r->guests, $r->date_added);
			fputcsv($file, $record);				
		}
		fclose($file);
		exit();	
		
	}
	
	function contactus($page = 1){
		
		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m');
		
		$this->db->where("DATE_FORMAT(date_added,'%Y-%m')", $date);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('school',$_GET['location']);
		}
		$totalOrders = $this->query_model->getBySpecific('tblcontactusleads', 'is_delete',0);
		
		$totalOrders = count($totalOrders);
		
		$data['title'] = "Contact Us Leads";
		$data['link_type'] = "leads/contactus"; 
		$config = array();
	
		$config['per_page']= 20;
		$config['page']= $page;
		$config['uri_segment'] = 4;
		$config['use_page_numbers'] = TRUE;

		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$config['base_url']= base_url().'admin/leads/contactus'; 
		
		$config['total_rows'] = $totalOrders;
		$offset = ($page  == 1) ? 0 : ($page * $config['per_page']) - $config['per_page'];
		$this->db->where('is_delete',0);
		$this->db->order_by("id", "desc");
		$this->db->where("DATE_FORMAT(date_added,'%Y-%m')", $date);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('school',$_GET['location']);
		}
		$data['contacts'] = $this->pagination_model->fetch_data('tblcontactusleads',$config["per_page"], $offset, $config['total_rows']);
		$this->pagination->initialize($config);
		//echo '<pre>'; print_r($data['staff']); die;
		$data['paginglinks'] = $this->pagination->create_links();
		$data['config'] = $config;
		//echo '<pre>';print_r($config['total_rows']);
		
		$number = ($page * $config['per_page']) - $config['per_page'];
		$data['number'] = $number + 1;
		
		$data['multiLocation'] = $this->query_model->getbyTable("tblconfigcalendar");
				
		$this->db->where("published", 1);
		$this->db->where("location_type", 'regular_link');
		/*if($data['multiLocation'][11]->field_value == 1){
			$this->db->where("main_location", 0);
		}*/
		$this->db->select(array('id','name'));
		$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
		
		
		
		$this->load->view('admin/contactusleads',$data);
		
	}
	
	function editContactLead($id){
		
		$this->db->select('*');
		$this->db->from('tblcontactusleads');
		$this->db->where("tblcontactusleads.id", $id);
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$data['contact'] = $query->row_object();	
		//echo '<pre>'; print_r($data['contact']); echo '</pre>';
		
		$contact_data=$this->db->query("select * from `tblcontact`  where  published='1' order by pos ASC") or die(mysqli_error($this->db->conn_id));
		$data['schools']=$contact_data->result();
		
		$data['title'] = "Contact Leads";
		$data['link_type'] = "leads/contactus";
			
		$this->load->view('admin/contactusleads_edit', $data);
	}
	
	function updateContactLeads(){
		//echo '<pre>'; print_r($_POST); echo '</pre>';
		
		$id	= $this->input->post('id');
		$data['name']	= $this->input->post('name');
		$data['phone']	= $this->input->post('phone');
		$data['email'] = $this->input->post('email');
		$data['school'] = $this->input->post('school');
		$data['message'] = $this->input->post('message');
		
		$this->db->where('id', $id);
		$this->db->update('tblcontactusleads', $data); 
		redirect('admin/leads/contactus');		
	}
	
	/*function deleteContactLead($id){
		
		$this->load->helper(array('url'));
		$base_url = base_url();
		
		if(isset($id)){
			
			$this->db->where("id", $id);
			$this->db->delete("tblcontactusleads");
			redirect($base_url.'admin/leads/contactus');
		}
	}
	
	
	function deleteOnlineTrialLead($id){
		
		$this->load->helper(array('url'));
		$base_url = base_url();
		
		if(isset($id)){
			//echo $id; die;
			$this->db->where("id", $id);
			$this->db->delete("tblorders");
			redirect($base_url.'admin/leads/orders');
		}
	}

	function deletecartLead($id){
		
		$this->load->helper(array('url'));
		$base_url = base_url();
		
		if(isset($id)){
			//echo $id; die;
			$this->db->where("id", $id);
			$this->db->delete("tbl_dojocart_orders");
			redirect($base_url.'admin/leads/cartorders');
		}
	}

	
	function deleteBday($id){
		
		$this->load->helper(array('url'));
		$base_url = base_url();
		
		if(isset($id)){
			$this->db->where("id", $id);
			$this->db->delete("tblbirthdayparty");
			redirect($base_url.'admin/leads/birthdayparties');
		}
	}
	*/
	
	function delete_order_leads(){
		
		$result =  0;
		if(isset($_POST['action']) && $_POST['action'] == 'delete_record'){
			
			$id = isset($_POST['number']) ? $_POST['number'] : 0;
			
			if($this->db->query("update tblorders set is_delete='1' where id=".$id.""))
			{	
				$result =  1;
			}
		}
		echo $result;
	}
	
	
	function delete_contactus_leads(){
		
		$result =  0;
		if(isset($_POST['action']) && $_POST['action'] == 'delete_record'){
			
			$id = isset($_POST['number']) ? $_POST['number'] : 0;
			
			if($this->db->query("update tblcontactusleads set is_delete='1' where id=".$id.""))
			{	
				$result =  1;
			}
		}
		echo $result;
	}
	
	function delete_cart_leads(){
		
		$result =  0;
		if(isset($_POST['action']) && $_POST['action'] == 'delete_record'){
			
			$id = isset($_POST['number']) ? $_POST['number'] : 0;
			
			if($this->db->query("update tbl_dojocart_orders set is_delete='1' where id=".$id.""))
			{	
				$result =  1;
			}
		}
		echo $result;
	}
	
	
	function delete_birthday_leads(){
		
		$result =  0;
		if(isset($_POST['action']) && $_POST['action'] == 'delete_record'){
			
			$id = isset($_POST['number']) ? $_POST['number'] : 0;
			
			if($this->db->query("update tblbirthdayparty set is_delete='1' where id=".$id.""))
			{	
				$result =  1;
			}
		}
		echo $result;
	}
	
	
	function exportContactLeads(){
		
		$this->db->select('*');
		$this->db->from('tblcontactusleads');
		$this->db->order_by("date_added", "desc");
		$this->db->where('is_delete',0);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('school',$_GET['location']);
		}
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$records = $query->result();	
		
		header("Content-type: text/csv");
		header("Content-Disposition: attachment; filename=contactleads-leads.csv");
		header("Pragma: no-cache");
		header("Expires: 0");
		
		$file = fopen('php://output', 'w');                              
      	fputcsv($file, array('Name','Last Name', 'Phone', 'Email', 'School', 'Message', 'Date added'));
		
		foreach($records as $r){
			$name = ucfirst($r->name);
			$last_name = ucfirst($r->last_name);
			$record = array($name,$last_name, $r->phone, $r->email, $r->school, str_replace(',', ' ', $r->message), $r->date_added);
			fputcsv($file, $record);				
		}
		fclose($file);
		exit();	
		
	}
	
	function gettipsleads(){
		
		
		redirect('/admin/dashboard');
		
		
		$this->db->select('*');
		$this->db->from('tblgettipsleads');
		$this->db->order_by("date_added", "desc");
		$this->db->order_by("id", "desc");
		
		$query = $this->db->get();
		$data['tips'] = $query->result();			
		
		$data['title'] = "Get Tips Leads";
		$data['link_type'] = "leads/gettips";
			
		$this->load->view('admin/gettipsleads', $data);		
	}
	
	function editGettipsLead($id){
		
		$this->db->select('*');
		$this->db->from('tblgettipsleads');
		$this->db->where("id", $id);
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$data['tip'] = $query->row_object();	
		//echo '<pre>'; print_r($data['tip']); echo '</pre>';		
		
		$data['title'] = "Get Tip Leads";
		$data['link_type'] = "leads/gettipsleads";
			
		$this->load->view('admin/gettipsleads_edit', $data);
	}
	
	function updateGetTipsLeads(){
		//echo '<pre>'; print_r($_POST); echo '</pre>';
		
		$id	= $this->input->post('id');
		$data['name']	= $this->input->post('name');
		$data['phone']	= $this->input->post('phone');
		$data['email'] = $this->input->post('email');
		
		$this->db->where('id', $id);
		$this->db->update('tblgettipsleads', $data); 
		redirect('admin/leads/gettipsleads');		
	}
	
	function deleteGetTipslead($id){
		
		$this->load->helper(array('url'));
		$base_url = base_url();
		
		if(isset($id)){
			$this->db->where("id", $id);
			$this->db->delete("tblgettipsleads");
			redirect($base_url.'admin/leads/gettipsleads');
		}
	}
	
	function exportGetTipsleads(){
		
		$this->db->select('*');
		$this->db->from('tblgettipsleads');
		$this->db->order_by("date_added", "desc");
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$records = $query->result();	
		
		header("Content-type: text/csv");
		header("Content-Disposition: attachment; filename=gettips-leads.csv");
		header("Pragma: no-cache");
		header("Expires: 0");
		
		$file = fopen('php://output', 'w');                              
      	fputcsv($file, array('Name', 'Phone', 'Email', 'Date added'));
		
		foreach($records as $r){
			$record = array($r->name, $r->phone, $r->email, $r->date_added);
			fputcsv($file, $record);				
		}
		fclose($file);
		exit();	
		
	}
	
	

public function orders($page = 1){
		
		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m');
		
		if(!isset($_GET['date'])){
			//$this->checkAndDeleteSimmilerEmailLeads();
		}
		
		
		
		//$this->db->where('name !=','');
		//$this->db->where('last_name !=','');
		//$this->db->where('offer_type !=','');
		$this->db->where("DATE_FORMAT(created,'%Y-%m')", $date);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('location_id',$_GET['location']);
		}
		$totalOrders = $this->query_model->getBySpecific('tblorders', 'is_delete',0);
		//echo '<pre>totalOrders'; print_r($totalOrders); die;
		$totalOrders = count($totalOrders);
		
		$data['title'] = "Paid & Free Trials";
		$data['link_type'] = "leads/orders"; 
		$config = array();
	
		$config['per_page']=20;
		$config['page']= $page;
		$config['uri_segment'] = 4;
		$config['use_page_numbers'] = TRUE;

		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$config['base_url']= base_url().'admin/leads/orders'; 
		
		$config['total_rows'] = $totalOrders;
		$offset = ($page  == 1) ? 0 : ($page * $config['per_page']) - $config['per_page'];
		
		//$this->db->where('name !=','');
		//$this->db->where('last_name !=','');
		//$this->db->where('offer_type !=','');
		$this->db->where('is_delete',0);
		$this->db->where("DATE_FORMAT(created,'%Y-%m')", $date);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('location_id',$_GET['location']);
		}
		$this->db->order_by("id", "desc");
		$data['orders'] = $this->pagination_model->fetch_data('tblorders',$config["per_page"], $offset, $config['total_rows']);
		$this->pagination->initialize($config);
		//echo '<pre>'; print_r($data['staff']); die;
		$data['paginglinks'] = $this->pagination->create_links();
		$data['config'] = $config;
		//echo '<pre>';print_r($config['total_rows']);
		
		$number = ($page * $config['per_page']) - $config['per_page'];
		$data['number'] = $number + 1;
		
		$data['multiLocation'] = $this->query_model->getbyTable("tblconfigcalendar");
				
		$this->db->where("published", 1);
		$this->db->where("location_type", 'regular_link');
		/*if($data['multiLocation'][11]->field_value == 1){
			$this->db->where("main_location", 0);
		}*/
		$this->db->select(array('id','name'));
		$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
		
		
		
		$this->load->view('admin/orderleads',$data);
}


function exportorderleads(){ 
		$this->db->select('*');
		$this->db->from('tblorders');
		//$this->db->where('name !=','');
		//$this->db->where('last_name !=','');
		$this->db->where('is_delete',0);
		//$this->db->where('offer_type !=','');
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('location_id',$_GET['location']);
		}
		$this->db->order_by("id", "desc");
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$records = $query->result();	
		
		header("Content-type: text/csv");
		header("Content-Disposition: attachment; filename=orderleads-leads.csv");
		header("Pragma: no-cache");
		header("Expires: 0");
		
		$file = fopen('php://output', 'w');                              
      	fputcsv($file, array('Name', 'Last Name', 'Phone', 'Email', 'Program', 'School','Trial Name','Trial Type','Upsell','Upsell Name','Coupon Code','Coupon Discount', 'Amount', 'Payment Status','Page Url', 'Date',"Child's Name","Child's Age",'Status','Tags'));
		
		$site_currency_type = $this->query_model->getSiteCurrencyType();
		
		foreach($records as $r){
			 $name = ucfirst($r->name);
			 $last_name = ucfirst($r->last_name);
			 $phone = $r->phone;
			 $email = $r->email;
			
			$program = '';
			 $prgram_detail = $this->query_model->getbySpecific('tblprogram','id',$r->program_id); 
			 if(isset($prgram_detail[0]) && !empty($prgram_detail[0])){
			       $program = $prgram_detail[0]->program;
			 }
			 
			 $school = '';
			 $school_detail = $this->query_model->getbySpecific('tblcontact','id',$r->location_id); 
			 if(isset($school_detail[0]) && !empty($school_detail[0])){
			 	$school =  $school_detail[0]->name;
			 }
			 if(!empty($r->amount)){
				$amount = $site_currency_type.$r->amount;
			 } else{
			 	$amount ='Free';
			 }
			 
			 $tblspecialoffer = ($r->is_unique_trial == 1) ? 'tbl_unique_specialoffer' : 'tblspecialoffer';
			  $offerDetail = $this->query_model->getBySpecific("$tblspecialoffer", 'id', $r->trial_id);
			 $offer_title = !empty($offerDetail) ? $offerDetail[0]->offer_title : '';
			 $upsell =  !empty($r->last_order_id) ? 'Yes' : 'No';
			 $offer_type = !empty($r->offer_type) ? $r->offer_type : ''; 
			 $child_name = !empty($r->child_name) ? $r->child_name : ''; 
			 $child_age = !empty($r->child_age) ? $r->child_age : ''; 
			
			
			
			 $payment_status = $r->trans_status;
			 $kanban_status = !empty($r->kanban_status_id) ?  $this->query_model->getKanbanStatusNameByID($r->kanban_status_id) : '';
			 
			// $lead_type = $this->query_model->getKanbanLeadTypeToOrderType('trial_offer_lead'); 
			 $tags = $this->query_model->getOrderTagsByOrderId($r->id,'trial_offer_lead');
			 $tags = !empty($tags) ? implode(',',$tags) : '';
						
			 $date = date('M d, Y ', strtotime($r->created));
			 $upsale_title = !empty($r->upsells_title ) ? str_replace( 'Upsell :-','',$r->upsells_title)  : '';
			 $coupon_code = $r->coupon_code;
			 $coupon_discount = !empty($r->coupon_discount) ? $site_currency_type.$r->coupon_discount : '';
			 $page_url = ($r->page_url != '/') ? $r->page_url : 'Home Page';
			
			//fputcsv($file, array('Name', 'Phone', 'Email', 'Program', 'School','Trial Name','Trial Type','Upsell','Upsell Name','Coupon Code','Coupon Discount', 'Amount', 'Status','Page Url', 'Date'));
			 
			 $record = array($name,$last_name, $phone, $email, $program, $school,$offer_title,$offer_type,$upsell,$upsale_title,$coupon_code,$coupon_discount, $amount,$payment_status,$page_url, $date,$child_name,$child_age,$kanban_status,$tags);
			fputcsv($file, $record);				
		}
		fclose($file);
		exit();	
		
	}


	// Dojocarts Orders Leads Start

	public function cartorders($page = 1){
		
		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m');
		
		$data['title'] = "Dojocart Orders Leads";
		$data['link_type'] = "leads/cartorders";
		
		$this->db->where("DATE_FORMAT(created,'%Y-%m')", $date);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('location',$_GET['location']);
		}
		$totalOrders = $this->query_model->getBySpecific('tbl_dojocart_orders', 'is_delete',0);
		
		$totalOrders = count($totalOrders);
		
		$config = array();
	
		$config['per_page']= 20;
		$config['page']= $page;
		$config['uri_segment'] = 4;
		$config['use_page_numbers'] = TRUE;

		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$config['base_url']= base_url().'admin/leads/cartorders'; 
		
		$config['total_rows'] = $totalOrders;
		$offset = ($page  == 1) ? 0 : ($page * $config['per_page']) - $config['per_page'];
		$this->db->where('is_delete',0);
		$this->db->order_by("id", "desc");
		$this->db->where("DATE_FORMAT(created,'%Y-%m')", $date);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('location',$_GET['location']);
		}
		$data['cartorders'] = $this->pagination_model->fetch_data('tbl_dojocart_orders',$config["per_page"], $offset, $config['total_rows']);
		$this->pagination->initialize($config);
		//echo '<pre>'; print_r($data['staff']); die;
		$data['paginglinks'] = $this->pagination->create_links();
		$data['config'] = $config;
		//echo '<pre>';print_r($config['total_rows']);
		
		$number = ($page * $config['per_page']) - $config['per_page'];
		$data['number'] = $number + 1;
		
		$data['multiLocation'] = $this->query_model->getbyTable("tblconfigcalendar");
				
		$this->db->where("published", 1);
		$this->db->where("location_type", 'regular_link');
		$this->db->select(array('id','name'));
		$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
		
		
		
		$this->load->view('admin/cartorderleads',$data);
		
	}

		function editcartLead($id){
		
		$this->db->select('*');
		$this->db->from('tbl_dojocart_orders');
		$this->db->where("tbl_dojocart_orders.id", $id);
		
		$query = $this->db->get();
		
		$data['trial'] = $query->row_object();	
		//echo '<pre>'; print_r($data['trial']); echo '</pre>';					
		
		$data['title'] = "Trial Leads";
		$data['link_type'] = "leads/trial";
			
		$this->load->view('admin/cartorderleads_edit', $data);
		
	}


		function updatecartLead(){
		//echo '<pre>'; print_r($_POST); echo '</pre>'; die;
		
		$id	= $this->input->post('id');
		$data['name']	= $this->input->post('name');
		$data['last_name']	= $this->input->post('last_name');
		$data['phone']	= $this->input->post('phone');
		$data['email'] = $this->input->post('email');
		//$data['age'] = $this->input->post('age');
		//$data['message'] = $this->input->post('message');
		
		$this->db->where('id', $id);
		$this->db->update('tbl_dojocart_orders', $data); 
		redirect('admin/leads/cartorders');		
	}

		
	function exportcartorderleads(){
		$this->db->select('*');
		$this->db->where('is_delete',0);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('location',$_GET['location']);
		}
		$this->db->from('tbl_dojocart_orders');
		$this->db->order_by("id", "desc");
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$records = $query->result();
		
		$this->db->select(array('id','label_text','type'));
		$this->db->group_by('label_text');
		$this->db->order_by('created','desc');
		$dojocart_custom_field_lists = $this->query_model->getByTable('tbl_dojocart_custom_fields');
		
		
		$excelFields = array('Name', 'Last Name', 'Phone', 'Email','Location','Dojo Cart','Trial', 'Quantity', 'Upsells','Dojocart Items','Coupon Code','Coupon Discount', 'Tax', 'Amount', 'Status', 'Date');
		if(!empty($dojocart_custom_field_lists)){
			$dojocartCustomFieldsArr = array();
			foreach($dojocart_custom_field_lists as $key => $val){
				$dojocartCustomFieldsArr[] = 'Custom Field: '.$val->label_text;
			}
			$excelFields = array_merge($excelFields,$dojocartCustomFieldsArr);
		}
		
		header("Content-type: text/csv");
		header("Content-Disposition: attachment; filename=cartorderleads-leads.csv");
		header("Pragma: no-cache");
		header("Expires: 0");
		
		$file = fopen('php://output', 'w');                              
      	fputcsv($file, $excelFields); 
		
		$site_currency_type = $this->query_model->getSiteCurrencyType();
		foreach($records as $r){
			
			$dojo_cart = $this->query_model->getBySpecific('tbl_dojocarts', 'id', $r->product_id);
										
			$locationDetail = $this->query_model->getBySpecific('tblcontact', 'id', $r->location);
										
										
			 $name = $r->name;
			 $last_name = $r->last_name;
			 $phone = $r->phone;
			 $email = $r->email;
			 $location = !empty($locationDetail) ? $locationDetail[0]->name : '';
			 $dojocart = !empty($dojo_cart) ? $dojo_cart[0]->product_title : '';
			 $quantity = $r->quantity;
			 $upsells = !empty($r->upsells_title) ?  rtrim($r->upsells_title,', ') : '';
			 $dojocart_items = !empty($r->items_list) ?  rtrim($r->items_list,', ') : '';
			 $tax 	  = $r->tax;
			 
			 //$delimiter = ",";
			 $newline = "\n";
			
			 if(!empty($r->amount)){
				$amount = $site_currency_type.$r->amount;
			 } else{
			 	$amount ='Free';
			 }
			 $status = $r->trans_status;
			 $date = date('M d, Y ', strtotime($r->created));
			 $coupon_code = $r->coupon_code;
			 $coupon_discount = !empty($r->coupon_discount) ? $site_currency_type.$r->coupon_discount : '';
			$offer_type = !empty($r->offer_type) ? $r->offer_type : ''; 
			
			
			
			 $record = array($name, $last_name, $phone, $email, $location, $dojocart,$offer_type, $quantity, $upsells,$dojocart_items,$coupon_code,$coupon_discount, $tax, $amount,$status, $date);
			 
			 $excelValues = $record;
			if(!empty($dojocart_custom_field_lists)){
				$selectedCustomFieldsArr = array();
				foreach($dojocart_custom_field_lists as $key => $dojocart_custom_field){
					//echo '<pre>dojocart_custom_field'; print_r($dojocart_custom_field); die;
					if(!empty($r->custom_fields)){
						
						$custom_fields = unserialize($r->custom_fields);
						if(!empty($custom_fields)){
							$customFieldsLabelArr = array();
							foreach($custom_fields as $key => $custom_field){
								$custom_field_detail = $this->query_model->getBySpecific('tbl_dojocart_custom_fields', 'id', $key);
								//echo '<pre>custom_field_detail'; print_r($custom_field); die;
								if(!empty($custom_field_detail)){
									foreach($custom_field_detail as $key => $val){
										if($val->type == "checkbox"){
											$customFieldsLabelArr[$val->label_text] = implode(', ',$custom_field);
										}else{
											$customFieldsLabelArr[$val->label_text] = $custom_field;
										}
										
									}
								}
								
							}
						}
						//echo '<pre>customFieldsLabelArr'; print_R($customFieldsLabelArr); die;
						
						//$selectedCustomFieldsArr[] = isset($custom_fields[$dojocart_custom_field->id]) ? $custom_fields[$dojocart_custom_field->id] : '';
						$selectedCustomFieldsArr[] = isset($customFieldsLabelArr[$dojocart_custom_field->label_text]) ? $customFieldsLabelArr[$dojocart_custom_field->label_text] : '';
						
					}
				}
				
				
				if(!empty($selectedCustomFieldsArr)){
					$excelValues = array_merge($record,$selectedCustomFieldsArr);
				}
				
				$excelValues[] = $newline;
				
			}
			
			 
			
			 
			fputcsv($file, $excelValues);				
		}
		fclose($file);
		exit();	
		
	}

	// Dojocarts Orders Leads End
	public function deleteAllLeads(){
		
		if(isset($_POST['lead_ids']) && !empty($_POST['lead_ids'])){
			if(isset($_POST['table_name']) && !empty($_POST['table_name'])){
				foreach($_POST['lead_ids'] as $lead_id){
					$this->db->query("update ".$_POST['table_name']." set is_delete='1' where id=".$lead_id."");
				}
			}
		}
		$redirect_url = isset($_POST['redirect_url']) ? $_POST['redirect_url']  : 'admin/dashboard';
		redirect($redirect_url);
		
	}
	
	
	public function multi_leads_delete(){
		parse_str($_POST['formData'], $searcharray);
		
		$lead_email_ids = (isset($searcharray['lead_email_ids']) && !empty($searcharray['lead_email_ids'])) ? $searcharray['lead_email_ids'] : '';
		$action = (isset($searcharray['action']) && !empty($searcharray['action'])) ? $searcharray['action'] : '';
		
		$tables = array('tblorders','tblbirthdayparty','tblcontactusleads','tbl_dojocart_orders');
			
		if($action == "delete_multi_leads" && !empty($lead_email_ids)){
			foreach($lead_email_ids as $email){
				//echo $lead_email_id; die;
				
				foreach($tables as $table){ 
					$data['is_delete'] = 2;
					$this->db->where("is_delete", 0);
					$this->db->where("email", $email);
					$this->db->update($table, $data);
				}
				
				
			}
			
			echo 1; die;
		}else{
			echo 0; die;
		}
		
		
	}


	

public function orders_email_only_leads($page = 1){
		
		if(!isset($_GET['date'])){
			//$this->checkAndDeleteSimmilerEmailLeads();
		}
		
		
		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m');

		//$this->db->where('name',NULL);
		//$this->db->where('last_name',NULL);
		$this->db->where('offer_type',NULL);
		//$this->db->or_where('offer_type','');
		$this->db->where("DATE_FORMAT(created,'%Y-%m')", $date);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('location_id',$_GET['location']);
		}
		$totalOrders = $this->query_model->getBySpecific('tblorders', 'is_delete',0);
		//echo '<pre>totalOrders'; print_R($totalOrders); die;
		$totalOrders = count($totalOrders);
		
		$data['title'] = "Leads";
		$data['link_type'] = "leads/orders_email_only_leads"; 
		$config = array();
	
		$config['per_page']= 20;
		$config['page']= $page;
		$config['uri_segment'] = 4;
		$config['use_page_numbers'] = TRUE;

		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$config['base_url']= base_url().'admin/leads/orders_email_only_leads'; 
		
		$config['total_rows'] = $totalOrders;
		$offset = ($page  == 1) ? 0 : ($page * $config['per_page']) - $config['per_page'];
		
		//$this->db->where('name',NULL);
		//$this->db->where('last_name',NULL);
		$this->db->where('offer_type',NULL);
		//$this->db->or_where('offer_type','');
		$this->db->where('is_delete',0);
		$this->db->order_by("created", "desc");
		$this->db->where("DATE_FORMAT(created,'%Y-%m')", $date);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('location_id',$_GET['location']);
		}
		$data['orders'] = $this->pagination_model->fetch_data('tblorders',$config["per_page"], $offset, $config['total_rows']);
		$this->pagination->initialize($config);
		//echo '<pre>'; print_r($data['staff']); die;
		$data['paginglinks'] = $this->pagination->create_links();
		$data['config'] = $config;
		//echo '<pre>';print_r($config['total_rows']);
		
		$number = ($page * $config['per_page']) - $config['per_page'];
		$data['number'] = $number + 1;
		
		
		$data['multiLocation'] = $this->query_model->getbyTable("tblconfigcalendar");
				
		$this->db->where("published", 1);
		$this->db->where("location_type", 'regular_link');
		/*if($data['multiLocation'][11]->field_value == 1){
			$this->db->where("main_location", 0);
		}*/
		$this->db->select(array('id','name'));
		$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
		
		
		$this->load->view('admin/orderemailonlyleads',$data);
}


public function checkAndDeleteSimmilerEmailLeads(){
	
	$this->db->select(array("id","email","created","page_url"));
	$this->db->where('name !=','');
	$this->db->where('last_name !=','');
	$orderLeads = $this->query_model->getBySpecific('tblorders', 'is_delete',0);
	
	if(!empty($orderLeads)){
		$orderLeadsArr = array();
		
		foreach($orderLeads as $order_lead){
			
			if(!empty($order_lead->email)){
				$lead_date = date("Ymd",strtotime($order_lead->created));
				$orderLeadsArr[$lead_date] = $order_lead;
			}
			
			 $updateData = array("is_delete" => 1);
			
			 $this->db->where('name',null);
			 $this->db->where('last_name',null);
			 $this->db->where('created <',$order_lead->created);
			 $this->db->where('email', $order_lead->email);
			 $this->db->update('tblorders', $updateData); 
			
		}
	}
	
	//echo '<pre>order_lead'; print_r($orderLeadsArr); die;
	// delete multiple order leads 
	if(!empty($orderLeadsArr)){
			foreach($orderLeadsArr as $order_lead){
				
				
					
					$updateData = array("is_delete" => 1);
					
					 $this->db->where('name !=','');
					 $this->db->where('last_name !=','');
					 $this->db->where('last_name !=','');
					 $this->db->where('offer_type',NULL);
					 $this->db->where('email', $order_lead->email);
					 $this->db->where('id !=', $order_lead->id);
					 $this->db->like('created',$order_lead->created);
					 $this->db->update('tblorders', $updateData);
				
				
			}
		}
		
	
	// delete multiple email opt in leads
	$this->db->select(array("id","email","created","page_url"));
	$this->db->where('name',NULL);
	$this->db->where('last_name',NULL);
	$this->db->order_by('id',"asc");
	//$this->db->group_by("DATE(created)");
	//$this->db->where("DATE_FORMAT(created,'%Y-%m')", $date);
	$emailOnlyLeads = $this->query_model->getBySpecific('tblorders', 'is_delete',0);
	
	if(!empty($emailOnlyLeads)){
		$emailLeadsArr = array();
		
		foreach($emailOnlyLeads as $email_lead){
			if(!empty($email_lead->email)){
				$lead_date = date("Ymd",strtotime($email_lead->created));
				$emailLeadsArr[$lead_date] = $email_lead;
			}
		}
		
		if(!empty($emailLeadsArr)){
			foreach($emailLeadsArr as $email_order_lead){
				
				$updateData = array("is_delete" => 1);
				
				 $this->db->where('name',null);
				 $this->db->where('last_name',null);
				 //$this->db->where("DATE_FORMAT(created,'%Y-%m-%d')", $email_order_lead->created);
				 
				 $this->db->where('email', $email_order_lead->email);
				 $this->db->where('id !=', $email_order_lead->id);
				 $this->db->like('created',$email_order_lead->created);
				 $this->db->update('tblorders', $updateData);
			}
		}
	}
	
	
}
	
function export_email_only_leads(){
	
	
		$this->db->select('*');
		$this->db->from('tblorders');
		//$this->db->where('name',NULL);
		//$this->db->where('last_name',NULL);
		$this->db->where('offer_type',NULL);
		//$this->db->or_where('offer_type','');
		$this->db->where('is_delete',0);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('location_id',$_GET['location']);
		}
		$this->db->order_by("id", "desc");
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$records = $query->result();	
		//echo '<pre>records'; print_r($records); die;
		header("Content-type: text/csv");
		header("Content-Disposition: attachment; filename=order-email-leads-leads.csv");
		header("Pragma: no-cache");
		header("Expires: 0");
		
		$file = fopen('php://output', 'w');                              
      	fputcsv($file, array('Name','Phone','Email', 'Program', 'School','Trial','Status','Page Url', 'Date'));
		
		foreach($records as $r){
			 $name = $r->name.' '.$r->last_name;
			 $phone = $r->phone;
			 $email = $r->email;
			
			$program = '';
			 $prgram_detail = $this->query_model->getbySpecific('tblprogram','id',$r->program_id); 
			 if(isset($prgram_detail[0]) && !empty($prgram_detail[0])){
			       $program = $prgram_detail[0]->program;
			 }
			 
			 $school = '';
			 $school_detail = $this->query_model->getbySpecific('tblcontact','id',$r->location_id); 
			 if(isset($school_detail[0]) && !empty($school_detail[0])){
			 	$school =  $school_detail[0]->name;
			 }
			 if(!empty($r->amount)){
				$amount = '$'.$r->amount;
			 } else{
			 	$amount ='Free';
			 }
			 
			  $tblspecialoffer = ($r->is_unique_trial == 1) ? 'tbl_unique_specialoffer' : 'tblspecialoffer';
			  $offerDetail = $this->query_model->getBySpecific("$tblspecialoffer", 'id', $r->trial_id);
			 $offer_title = !empty($offerDetail) ? $offerDetail[0]->offer_title : '';
			 $upsell =  !empty($r->last_order_id) ? 'Yes' : 'No';
			 $offer_type = !empty($r->offer_type) ? $r->offer_type : ''; 
			
			
			
			 $status = $r->trans_status;
			 $date = date('M d, Y', strtotime($r->created));
			 $page_url = ($r->page_url != '/') ? $r->page_url : 'Home Page';
			 
			 $record = array($name,$phone,$email, $program, $school,$offer_title,$status,$page_url, $date);
			fputcsv($file, $record);				
		}
		fclose($file);
		exit();	
		
	}
	
	
	
	
	function webhook_leads($page = 1){
		
		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m');
		
		$this->db->where("DATE_FORMAT(created,'%Y-%m')", $date);
		$totalOrders = $this->query_model->getBySpecific('tbl_webhook_leads', 'is_delete',0);
		
		$totalOrders = count($totalOrders);
		
		$data['title'] = "Webhook Leads";
		$data['link_type'] = "leads/webhook_leads"; 
		$config = array();
	
		$config['per_page']= 20;
		$config['page']= $page;
		$config['uri_segment'] = 4;
		$config['use_page_numbers'] = TRUE;

		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$config['base_url']= base_url().'admin/leads/webhook_leads'; 
		
		$config['total_rows'] = $totalOrders;
		$offset = ($page  == 1) ? 0 : ($page * $config['per_page']) - $config['per_page'];
		$this->db->where('is_delete',0);
		$this->db->order_by("created", "desc");
		$this->db->where("DATE_FORMAT(created,'%Y-%m')", $date);
		$data['contacts'] = $this->pagination_model->fetch_data('tbl_webhook_leads',$config["per_page"], $offset, $config['total_rows']);
		$this->pagination->initialize($config);
		//echo '<pre>'; print_r($data['staff']); die;
		$data['paginglinks'] = $this->pagination->create_links();
		$data['config'] = $config;
		//echo '<pre>';print_r($config['total_rows']);
		
		$number = ($page * $config['per_page']) - $config['per_page'];
		$data['number'] = $number + 1;
		
		$this->load->view('admin/webhook_leads',$data);
		
	}
	
	
	
	function exportWebhookLeads(){
		
		$this->db->select('*');
		$this->db->from('tbl_webhook_leads');
		$this->db->order_by("created", "desc");
		$this->db->where('is_delete',0);
		
		$query = $this->db->get();
		//echo $query = $this->db->last_query();
		
		$records = $query->result();	
		
		header("Content-type: text/csv");
		header("Content-Disposition: attachment; filename=contactleads-leads.csv");
		header("Pragma: no-cache");
		header("Expires: 0");
		
		$file = fopen('php://output', 'w');                              
      	fputcsv($file, array('Name','Last Name', 'Phone Number', 'Email', 'Website Url', 'Additional Comments','Ip Address','Page Name','Page Id','Page Url','Variant','Webhook Api','School Name' ,'Program','Last Updated','Inquiry Date','Date added'));
		
		foreach($records as $r){
			
			$webhookApi = $this->query_model->getBySpecific('tbl_webhook_apis_incoming', 'id',$r->webhook_incoming_api_id);
			$webhook_api_name = !empty($webhookApi) ? $webhookApi[0]->api_name : '';
			
			$name = ucfirst($r->name);
			$last_name = ucfirst($r->last_name);
			$record = array($name,$last_name, $r->phone_number, $r->email, $r->current_website_url, 
			$r->additional_comments,$r->ip_address,$r->page_name,$r->page_id,$r->page_url,$r->variant,$webhook_api_name,$r->school_name,$r->program,$r->last_updated,$r->inquiry_date, $r->created);
			fputcsv($file, $record);				
		}
		fclose($file);
		exit();	
		
	}
	
	
	function delete_webhook_leads(){
		
		$result =  0;
		if(isset($_POST['action']) && $_POST['action'] == 'delete_record'){
			
			$id = isset($_POST['number']) ? $_POST['number'] : 0;
			
			if($this->db->query("update tbl_webhook_leads set is_delete='1' where id=".$id.""))
			{	
				$result =  1;
			}
		}
		echo $result;
	}
	
	/***************************** Import CSV files and save leads version3 to version 5 ****/
	public function importOrderLeads(){
		
		if(isset($_FILES['importCsv']['name']) && !empty($_FILES['importCsv']['name'])){
				$_FILES['importCsv']['name'] = time().$_FILES['importCsv']['name'];
				
				$ext = pathinfo($_FILES['importCsv']['name'], PATHINFO_EXTENSION);
				
				$allowedExt = array('csv');
				if(in_array($ext, $allowedExt)){
					
					if(is_uploaded_file($_FILES['importCsv']['tmp_name'])) {
						$sourcePath = $_FILES['importCsv']['tmp_name'];
						
						$targetPath = "upload/importCsv/".$_FILES['importCsv']['name'];
						
						if(move_uploaded_file($sourcePath,$targetPath)) {
							$csv_file = "upload/importCsv/".$_FILES['importCsv']['name'];
							$n = 1;
							if (($handle = fopen($csv_file, "r")) !== FALSE) {
								while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
									
									if(isset($row[2]) && !empty($row[2]) && $row[2] != "Email"){
										$importDataArr = array();
										$importDataArr['name'] = (isset($row[0]) && !empty($row[0])) ? $row[0] : '';
										$importDataArr['phone'] = (isset($row[1]) && !empty($row[1])) ? $row[1] : '';
										$importDataArr['email'] = (isset($row[2]) && !empty($row[2])) ? $row[2] : '';
										
										$program = (isset($row[3]) && !empty($row[3])) ? trim($row[3]) : '';
										
										$importDataArr['program_id'] = 0;
										if(!empty($program)){
											$prgram_detail = $this->query_model->getbySpecific('tblprogram','program',$program); 
											 if(isset($prgram_detail[0]) && !empty($prgram_detail[0])){
												  $importDataArr['program_id'] = $prgram_detail[0]->id;
											 }
										}
										
										$school = (isset($row[4]) && !empty($row[4])) ? trim($row[4]) : '';
										$importDataArr['location_id'] = 0;
										if(!empty($school)){
											$location_detail = $this->query_model->getbySpecific('tblcontact','name',$school); 
											 if(isset($location_detail[0]) && !empty($location_detail[0])){
												   $importDataArr['location_id'] = $location_detail[0]->id;
											 }
										}
										
										 
										$importDataArr['amount'] = (isset($row[6]) && !empty($row[6])) ? $row[6] : '';
										
										$importDataArr['offer_type'] = (isset($row[5]) && !empty($row[5])) ? $row[5] : NULL;
										$importDataArr['trans_status'] = (isset($row[7]) && !empty($row[7])) ? $row[7] : '';
										$importDataArr['created'] = (isset($row[8]) && !empty($row[8])) ? date("Y-m-d H:i:s", strtotime($row[8])) : '';
										
										$importDataArr['is_imported'] = 1;
										
										
										$this->db->where("created",$importDataArr['created']);
										$this->db->where('is_imported',0);
										$existRecord = $this->query_model->getbySpecific('tblorders','email',$importDataArr['email']);
										
										//echo '<pre>existRecord'; print_r($row); 
										//echo '<pre>existRecord'; print_r($importDataArr); die;
										if(empty($existRecord)){
											$this->query_model->insertData('tblorders', $importDataArr);
										}
										
										
									}
								}
							}
						}
					}
				}
				
			}
		redirect($base_url.'admin/leads');
	}
	
	
	
	public function importContactLeads(){
		
		if(isset($_FILES['importCsv']['name']) && !empty($_FILES['importCsv']['name'])){
				$_FILES['importCsv']['name'] = time().$_FILES['importCsv']['name'];
				
				$ext = pathinfo($_FILES['importCsv']['name'], PATHINFO_EXTENSION);
				
				$allowedExt = array('csv');
				if(in_array($ext, $allowedExt)){
					
					if(is_uploaded_file($_FILES['importCsv']['tmp_name'])) {
						$sourcePath = $_FILES['importCsv']['tmp_name'];
						
						$targetPath = "upload/importCsv/".$_FILES['importCsv']['name'];
						
						if(move_uploaded_file($sourcePath,$targetPath)) {
							$csv_file = "upload/importCsv/".$_FILES['importCsv']['name'];
							$n = 1;
							if (($handle = fopen($csv_file, "r")) !== FALSE) {
								while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
									
									if(isset($row[2])  && !empty($row[2]) && $row[2] != "Email"){
										//echo "<pre>row"; print_r($row); die;
										$importDataArr = array();
										$importDataArr['name'] = (isset($row[0]) && !empty($row[0])) ? $row[0] : '';
										$importDataArr['phone'] = (isset($row[1]) && !empty($row[1])) ? $row[1] : '';
										$importDataArr['email'] = (isset($row[2]) && !empty($row[2])) ? $row[2] : '';
										
										
										$school = (isset($row[3]) && !empty($row[3])) ? trim($row[3]) : '';
										$importDataArr['school'] = 0;
										if(!empty($school)){
											$location_detail = $this->query_model->getbySpecific('tblcontact','name',$school); 
											 if(isset($location_detail[0]) && !empty($location_detail[0])){
												   $importDataArr['school'] = $location_detail[0]->id;
											 }
										}
										
										$importDataArr['message'] = (isset($row[4]) && !empty($row[4])) ? $row[4] : ''; 
										
										$importDataArr['date_added'] = (isset($row[5]) && !empty($row[5])) ? date("Y-m-d H:i:s", strtotime($row[5])) : '';
										
										$importDataArr['is_imported'] = 1;
										
										//echo "<pre>importDataArr"; print_r($importDataArr); die;
										$this->db->where("date_added",$importDataArr['date_added']);
										$this->db->where('is_imported',0);
										$existRecord = $this->query_model->getbySpecific('tblcontactusleads','email',$importDataArr['email']);
										if(empty($existRecord)){
											$this->query_model->insertData('tblcontactusleads', $importDataArr);
										}
										
										
									}
								}
							}
						}
					}
				}
				
			}
		redirect($base_url.'admin/leads/contactus');
	}
	
	
	
	
	
	public function importBdayPartiesLeads(){
		
		if(isset($_FILES['importCsv']['name']) && !empty($_FILES['importCsv']['name'])){
				$_FILES['importCsv']['name'] = time().$_FILES['importCsv']['name'];
				
				$ext = pathinfo($_FILES['importCsv']['name'], PATHINFO_EXTENSION);
				
				$allowedExt = array('csv');
				if(in_array($ext, $allowedExt)){
					
					if(is_uploaded_file($_FILES['importCsv']['tmp_name'])) {
						$sourcePath = $_FILES['importCsv']['tmp_name'];
						
						$targetPath = "upload/importCsv/".$_FILES['importCsv']['name'];
						
						if(move_uploaded_file($sourcePath,$targetPath)) {
							$csv_file = "upload/importCsv/".$_FILES['importCsv']['name'];
							$n = 1;
							if (($handle = fopen($csv_file, "r")) !== FALSE) {
								while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
									
									if(isset($row[2])  && !empty($row[2]) && $row[2] != "Email"){
										
										$importDataArr = array();
										$importDataArr['name'] = (isset($row[0]) && !empty($row[0])) ? $row[0] : '';
										$importDataArr['phone'] = (isset($row[1]) && !empty($row[1])) ? $row[1] : '';
										$importDataArr['email'] = (isset($row[2]) && !empty($row[2])) ? $row[2] : '';
										$importDataArr['party_date'] = (isset($row[3]) && !empty($row[3])) ? $row[3] : '';
										
										
										
										
										$importDataArr['guests'] = (isset($row[4]) && !empty($row[4])) ? $row[4] : ''; 
										
										$importDataArr['date_added'] = (isset($row[5]) && !empty($row[5])) ? date("Y-m-d H:i:s", strtotime($row[5])) : '';
										
										$importDataArr['is_imported'] = 1;
										
										$this->db->where("date_added",$importDataArr['date_added']);
										$this->db->where('is_imported',0);
										$existRecord = $this->query_model->getbySpecific('tblbirthdayparty','email',$importDataArr['email']);
										//echo "<pre>importDataArr"; print_r($importDataArr); die;
										if(empty($existRecord)){
											$this->query_model->insertData('tblbirthdayparty', $importDataArr);
										}
										
										
									}
								}
							}
						}
					}
				}
				
			}
		redirect($base_url.'admin/leads/birthdayparties');
	}
	
	
	
	
	
	public function importCartOrderLeads(){
		
		if(isset($_FILES['importCsv']['name']) && !empty($_FILES['importCsv']['name'])){
				$_FILES['importCsv']['name'] = time().$_FILES['importCsv']['name'];
				
				$ext = pathinfo($_FILES['importCsv']['name'], PATHINFO_EXTENSION);
				
				$allowedExt = array('csv');
				if(in_array($ext, $allowedExt)){
					
					if(is_uploaded_file($_FILES['importCsv']['tmp_name'])) {
						$sourcePath = $_FILES['importCsv']['tmp_name'];
						
						$targetPath = "upload/importCsv/".$_FILES['importCsv']['name'];
						
						if(move_uploaded_file($sourcePath,$targetPath)) {
							$csv_file = "upload/importCsv/".$_FILES['importCsv']['name'];
							$n = 1;
							if (($handle = fopen($csv_file, "r")) !== FALSE) {
								while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
									
									if(isset($row[3]) && !empty($row[2])  && $row[3] != "Email"){
										$importDataArr = array();
										$importDataArr['name'] = (isset($row[0]) && !empty($row[0])) ? $row[0] : '';
										$importDataArr['last_name'] = (isset($row[1]) && !empty($row[1])) ? $row[1] : '';
										$importDataArr['phone'] = (isset($row[2]) && !empty($row[2])) ? $row[2] : '';
										$importDataArr['email'] = (isset($row[3]) && !empty($row[3])) ? $row[3] : '';
										
										
										$school = (isset($row[4]) && !empty($row[4])) ? trim($row[4]) : '';
										$importDataArr['location'] = 0;
										if(!empty($school)){
											$location_detail = $this->query_model->getbySpecific('tblcontact','name',$school); 
											 if(isset($location_detail[0]) && !empty($location_detail[0])){
												   $importDataArr['location'] = $location_detail[0]->id;
											 }
										}
										
										 
										$importDataArr['quantity'] = (isset($row[5]) && !empty($row[5])) ? $row[5] : 0;
										$importDataArr['upsells_title'] = (isset($row[6]) && !empty($row[6])) ? $row[6] : '';
										$importDataArr['tax'] = (isset($row[7]) && !empty($row[7])) ? $row[7] : '';
										$importDataArr['amount'] = (isset($row[8]) && !empty($row[8])) ? str_replace("$","",$row[8]) : '';
										$importDataArr['trans_status'] = (isset($row[9]) && !empty($row[9])) ? $row[9] : "failed";
										$importDataArr['created'] = (isset($row[10]) && !empty($row[10])) ? date("Y-m-d H:i:s", strtotime($row[10])) : '';
										
										$importDataArr['is_imported'] = 1;
									//	echo "<pre>importDataArr"; print_r($importDataArr); die;
										$this->db->where("created",$importDataArr['created']);
										$this->db->where('is_imported',0);
										$existRecord = $this->query_model->getbySpecific('tbl_dojocart_orders','email',$importDataArr['email']);
										if(empty($existRecord)){
											$this->query_model->insertData('tbl_dojocart_orders', $importDataArr);
										}
										
										
									}
								}
							}
						}
					}
				}
				
			}
		redirect($base_url.'admin/leads/cartorders');
	}
	
	
	
	
	
	function s_leads($page = 1){
		
		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m');
		
		
		
		$data['title'] = "Leads";
		$data['link_type'] = "leads/s_leads"; 
		
		$this->db->order_by("id", "desc");
		$this->db->select(array('id','name','phone','email','school','program','created_at'));
		$this->db->where("DATE_FORMAT(created_at,'%Y-%m')", $date);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('school',$_GET['location']);
		}
		$data['contacts'] = $this->query_model->getByTable('tbl_sp_leads');
		
		/*
		$this->db->where("DATE_FORMAT(created_at,'%Y-%m')", $date);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('school',$_GET['location']);
		}
		$totalOrders = $this->query_model->getByTable('tbl_sp_leads');
		
		$totalOrders = count($totalOrders);
		
		$config = array();
	
		$config['per_page']= 20000;
		$config['page']= $page;
		$config['uri_segment'] = 4;
		$config['use_page_numbers'] = TRUE;

		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$config['base_url']= base_url().'admin/leads/s_leads'; 
		
		$config['total_rows'] = $totalOrders;
		$offset = ($page  == 1) ? 0 : ($page * $config['per_page']) - $config['per_page'];
		$this->db->order_by("id", "desc");
		$this->db->where("DATE_FORMAT(created_at,'%Y-%m')", $date);
		if(isset($_GET['location']) && !empty($_GET['location'])){
			$this->db->where('school',$_GET['location']);
		}
		$data['contacts'] = $this->pagination_model->fetch_data('tbl_sp_leads',$config["per_page"], $offset, $config['total_rows']);
		$this->pagination->initialize($config);
		$data['paginglinks'] = $this->pagination->create_links();
		$data['config'] = $config;
		
		$number = ($page * $config['per_page']) - $config['per_page'];
		$data['number'] = $number + 1;*/
		
		$data['multiLocation'] = $this->query_model->getbyTable("tblconfigcalendar");
				
		$this->db->where("published", 1);
		$this->db->where("location_type", 'regular_link');
		/*if($data['multiLocation'][11]->field_value == 1){
			$this->db->where("main_location", 0);
		}*/
		$this->db->select(array('id','name'));
		$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
		
		
		
		$this->load->view('admin/spam_leads',$data);
		
	}
	
	
	
	function delete_s_leads(){
		
		$result =  0;
		if(isset($_POST['action']) && $_POST['action'] == 'delete_record'){
			
			$id = isset($_POST['number']) ? $_POST['number'] : 0;
			
			$this->db->where('id',$id);
			$this->db->delete("tbl_sp_leads");
			
			$result =  1;
		}
		echo $result;
	}
	
	
	
		
public function getStartAndEndDate($sort){
	
	$result  =array();
	
	
	
	$currentlyArr = array(
						//'currently'=>'---Currently---',
						//'current_week'=>'This Week',
						'current_month'=>'This Month',
						'current_year'=>'This Year',
						//'fixed'=>'---Fixed---',
						//'last_week'=>'Last week',
						//'last_2_weeks'=>'Last 2 weeks',
						'last_month'=>'Last month');
						
	$fixedDateArr = array(
						'last_2_months'=>'Last 2 months',
						'last_3_months'=>'Last 3 months',
						'last_6_months'=>'Last 6 months',
						'last_year'=>'Last year',
						
						);
						
	$slidingDateArr = array(
						//'sliding'=>'---Sliding---',
						'today' => 'Today',
						'yesterday' => 'Last day',
						'last_2_days' => 'Last 2 days',
						'last_7_days' => 'Last 7 Days',
						'last_14_days' => 'Last 14 Days',
						'last_30_days' => 'Last 30 Days',
						//'last_60_days' => 'Last 60 Days',
						//'last_90_days' => 'Last 90 Days',
						//'last_180_days' => 'Last 180 Days',
						//'last_365_days' => 'Last 365 Days'
						);
						
	$allTimeArr = array('all_time' =>'All Time','custom_range' =>'Custom Range');
						
						
	$listArr = array_merge($slidingDateArr,$currentlyArr,$fixedDateArr,$allTimeArr);
	
	$start_date = '';
	$end_date = '';
	foreach($currentlyArr as $key => $val){
		
		if($key == "current_week" && $key == $sort){
			
			$monday = strtotime("last monday");
			$monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
			$sunday = strtotime(date("d-m-Y",$monday)." +6 days");
			$start_date = date("Y-m-d",$monday);
			$end_date = date("Y-m-d",$sunday);
			//echo "current_week from $start_date to $end_date <br/><br/>"; 
		
		}elseif($key == "current_month" && $key == $sort){
			//$monday = strtotime("last monday");
			//$monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
			$start_date = date("Y-m-01");
			$end_date = date('Y-m-d');
			
		}elseif($key == "current_year" && $key == $sort){
			$monday = strtotime("last monday");
			$monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
			$start_date = date("Y-01-01",$monday);
			$end_date = date('Y-m-d');
			//echo "current_year from $start_date to $end_date <br/><br/>"; 
			
		}elseif($key == "last_week" && $key == $sort){
			$monday = strtotime("last monday");
			$monday = date('W', $monday)==date('W') ? $monday-7*86400 : $monday;
			 
			$sunday = strtotime(date("Y-m-d",$monday)." +6 days");
			$start_date = date("Y-m-d",$monday);
			$end_date = date("Y-m-d",$sunday);
			//echo "last_week from $start_date to $end_date <br/><br/>"; 
			
		}elseif($key == "last_2_weeks" && $key == $sort){
			$monday = strtotime("last monday");
			$start_date = date("Y-m-d", strtotime("-2 weeks",$monday));
			$monday = date('W', $monday)==date('W') ? $monday-7*86400 : $monday;
			$sunday = strtotime(date("Y-m-d",$monday)." +6 days");
			$end_date = date("Y-m-d",$sunday);
			//echo "last_2_weeks from $start_date to $end_date <br/><br/>"; 
			 
		}elseif($key == "last_month" && $key == $sort){
			
			$start_date = date('Y-m-d', strtotime('first day of last month'));
			$end_date = date('Y-m-d', strtotime('last day of last month'));
			//echo "last_month from $start_date to $end_date <br/><br/>"; 
			
		}
		
	}
	
	
	foreach($fixedDateArr as $key => $val){
		if($key == $sort){
			
			if($key == "last_year" && $key == $sort){
				$start_date = date("Y",strtotime("-1 year")).'-01-01';
				$end_date = date("Y",strtotime("-1 year")).'-12-31';
				//echo "last_year from $start_date to $end_date <br/><br/>";
			}else{
				$number = explode('_',$key);
				$number = isset($number[1]) ? $number[1] : '';
				$current_month = date('Y-m-01');
				$current_month = strtotime($current_month);
				$start_date = date("Y-m-d", strtotime("-".$number." months",$current_month));
				//$end_date = date('Y-m-d', strtotime('last day of last month'));
				$end_date = date('Y-m-d');
				
			}
			
			//echo "Last ".$number." months from $start_date to $end_date <br/><br/>";
		}
		 
	}
	
	foreach($slidingDateArr as $key => $val){
		if($key == $sort){
			$number = explode('_',$key);
			
			$number = isset($number[1]) ? $number[1] -1 : '';
			
			$yesterday_date = date('Y-m-d');
			$yesterday = strtotime($yesterday_date);
			
			if($sort == "today"){
				$start_date = date('Y-m-d');
				$end_date = date('Y-m-d');
			}elseif($sort == "yesterday"){
				$start_date = date("Y-m-d", strtotime("-1 day"));
				$end_date = date('Y-m-d',strtotime("-1 day"));
			}else{
				$start_date = date("Y-m-d", strtotime("-".$number." days",$yesterday));
				$end_date = date('Y-m-d');
			}
			
			//echo "Last ".$number." days from $start_date to $end_date <br/><br/>";
		}
	}
	
	if($sort != "custom_range"){
		
		if($sort == "all_time"){
			$createdDates = array();
			
			$this->db->select(array('id','created'));
			$this->db->order_by('created','asc');
			$this->db->where("DATE_FORMAT(created,'%Y') >=", 2000);
			$this->db->limit(1);
			$orders = $this->query_model->getBySpecific('tblorders','is_delete',0);
			if(!empty($orders)){
				$created = date('Y-m-d',strtotime($orders[0]->created));
				$createdDates[strtotime($created)] = $created;
			}
			
			$this->db->select(array('id','created'));
			$this->db->order_by('created','asc');
			$this->db->where("DATE_FORMAT(created,'%Y') >=", 2000);
			$this->db->limit(1);
			$dojocart_orders = $this->query_model->getBySpecific('tbl_dojocart_orders','is_delete',0);
			if(!empty($dojocart_orders)){
				
				$created = date('Y-m-d',strtotime($dojocart_orders[0]->created));
				$createdDates[strtotime($created)] = $created;
			}
			
			$this->db->select(array('id','date_added'));
			$this->db->order_by('date_added','asc');
			$this->db->where("DATE_FORMAT(date_added,'%Y') >=", 2000);
			$this->db->limit(1);
			$birthday_parties = $this->query_model->getBySpecific('tblbirthdayparty','is_delete',0);
			if(!empty($birthday_parties)){
				$created = date('Y-m-d',strtotime($birthday_parties[0]->date_added));
				$createdDates[strtotime($created)] = $created;
			}
			
			$this->db->select(array('id','date_added'));
			$this->db->order_by('date_added','asc');
			$this->db->where("DATE_FORMAT(date_added,'%Y') >=", 2000);
			$this->db->limit(1);
			$contact_leads = $this->query_model->getBySpecific('tblcontactusleads','is_delete',0);
			if(!empty($contact_leads)){
				$created = date('Y-m-d',strtotime($contact_leads[0]->date_added));
				$createdDates[strtotime($created)] = $created;
			}
			
			$start_date = date('Y-m-d');
			if(!empty($createdDates)){
				ksort($createdDates);
				$start_date = reset($createdDates);
			}
			
			$end_date = date('Y-m-d');
			$result['start_date'] = date('Y-m-d', strtotime($start_date));
			$result['end_date'] = date('Y-m-d', strtotime($end_date));
			//echo '<pre>result'; print_r($result); die;
		}else{
			$result['start_date'] = date('Y-m-d', strtotime($start_date));
			$result['end_date'] = date('Y-m-d', strtotime($end_date));
		}
		
	}
	
	$result['sorting_list'] = $listArr;
	//echo '<pre>result'; print_r($result); die;
	return $result;
}
	
	
public function ajax_spam_lead_info(){
	
		$data = array();
		if(isset($_POST['action']) && $_POST['action'] == "get_record"){
			$lead_id = isset($_POST['lead_id']) ? $_POST['lead_id'] : '';
			$email = isset($_POST['email']) ? $_POST['email'] : '';
			
			if(!empty($lead_id) && !empty($email)){
				$this->db->where('email',$email);
				$data['spam_lead'] = $this->query_model->getBySpecific('tbl_sp_leads','id',$lead_id);
			}
		}
		
		$this->load->view('admin/ajax_spam_lead_info',$data);
}

public function ajax_save_lead_type_colors(){
	
	$color_code = (isset($_POST['color_code']) && !empty($_POST['color_code'])) ? $_POST['color_code'] : '';
	$lead_type = (isset($_POST['lead_type']) && !empty($_POST['lead_type'])) ? $_POST['lead_type'] : '';
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	
	if(!empty($color_code) && !empty($lead_type) && $action == "background_color"){
		$updateData = array('color_code'=>$color_code);
		$this->query_model->updateData('lead_type_color_codes','lead_type',$lead_type, $updateData);
	}
}


public function ajaxGetFilterdAllLeads($request_type=''){
	/*$lead_status = (isset($_POST['lead_status']) && !empty($_POST['lead_status'])) ? $_POST['lead_status'] : '';
	$tags = (isset($_POST['tags']) && !empty($_POST['tags'])) ? $_POST['tags'] : '';
	$date_sort = (isset($_POST['date_sort']) && !empty($_POST['date_sort'])) ? $_POST['date_sort'] : '';
	$start_date = (isset($_POST['start_date']) && !empty($_POST['start_date'])) ? $_POST['start_date'] : '';
	$end_date = (isset($_POST['end_date']) && !empty($_POST['end_date'])) ? $_POST['end_date'] : '';
	$location = (isset($_POST['location']) && !empty($_POST['location'])) ? $_POST['location'] : '';
	$lead_type = (isset($_POST['lead_type']) && !empty($_POST['lead_type'])) ? $_POST['lead_type'] : '';*/
	
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	
	if($action == "get_leads"){
		
		
		$data['date_sort'] = (isset($_POST['date_sort']) && !empty($_POST['date_sort'])) ? $_POST['date_sort'] : 'last_6_months';
		$data['dateRanges'] = $this->getStartAndEndDate($data['date_sort']);
		
		$lead_date_type = (isset($_POST['lead_date_type']) && !empty($_POST['lead_date_type'])) ? $_POST['lead_date_type'] : '';
		if($lead_date_type == "all_days"){
			$data['dateRanges']['start_date'] = "2015-01-01";
			$data['dateRanges']['end_date'] = date('Y-m-d');
		}
		
		//echo '<pre>'; print_r($data['dateRanges']); die;
		$lead_status = (isset($_POST['lead_status']) && !empty($_POST['lead_status'])) ? $_POST['lead_status'] : '';
		$tags = (isset($_POST['tags']) && !empty($_POST['tags'])) ? $_POST['tags'] : '';
		
		
		$this->db->order_by('sort_number','asc');
		$this->db->select(array('id','title','color_code'));
		if(!empty($lead_status)){
			$this->db->where("id", $lead_status);
		}
		$data['kanban_lead_status'] = $this->query_model->getbyTable("tbl_kanban_lead_status");
		$search_query = array(
							'kanban_status_id' => $lead_status,
							'tags' => $tags,
							);
		
		
		if($data['date_sort'] == "custom_range"){
			
			$data['start_date'] = (isset($_POST['start_date']) && !empty($_POST['start_date'])) ? $_POST['start_date'] : '';
			$data['end_date'] = (isset($_POST['end_date']) && !empty($_POST['end_date'])) ? $_POST['end_date'] : '';
		}else{
			$data['start_date'] = $data['dateRanges']['start_date'];
			$data['end_date'] =  $data['dateRanges']['end_date'];
		}
		
		$lead_type =  (isset($_POST['lead_type']) && !empty($_POST['lead_type'])) ? $_POST['lead_type'] : 'all';
		$search_lead_type = $lead_type;
		$location = (isset($_POST['location']) && !empty($_POST['location'])) ? $_POST['location'] : '';
		
		$data['leads'] = array();
		$data['filterd_leads'] = array();
		
		
		if($lead_type == "all" || $lead_type == "email_opt_in"){
			$data['leads']['email_opt_in_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'email_opt_in',$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "free_trial"){
			$data['leads']['free_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'free_trial',$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "paid_trial"){
			$data['leads']['paid_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'paid_trial',$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "upsell_trial"){
			$data['leads']['upsell_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'upsell_trial',$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "birthday_parties"){
			$data['leads']['birthday_parties_leads'] = $this->getBirthdayPartiesLeads($data['start_date'],$data['end_date'],$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "contact_us"){
			$data['leads']['contact_us_leads'] = $this->getContactUsLeads($data['start_date'],$data['end_date'],$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "dojocart"){
			$data['leads']['dojocart_leads'] = $this->getDojocartLeads($data['start_date'],$data['end_date'],$location,$search_query,$request_type);
		}
		
		//echo '<pre>data'; print_r($data); die;
		$data['custom_filterd_leads'] = array();
		if(isset($data['leads']) && !empty($data['leads'])){
			
			foreach($data['leads'] as $key=> $lead_data){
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
						//$lead->email = $user_email;
						if(!empty($user_email)){
							$lead->email = $user_email;
						}else{
							$lead->email = $lead->phone;
						}
						
						$data['filterd_leads'][$lead->email][$unique_id] = $lead;
						$data['filterd_leads'][$lead->email][$unique_id]->lead_type = $lead_type;
						
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$data['filterd_leads'][$lead->email][$unique_id]->created = $lead->date_added;
							$data['filterd_leads'][$lead->email][$unique_id]->offer_type = "";
							$data['filterd_leads'][$lead->email][$unique_id]->trans_status = "";
							if($lead_type == "contact_us"){
								$data['filterd_leads'][$lead->email][$unique_id]->location_id  = 0;
								if(!empty($lead->school)){
									$this->db->select(array('id','name'));
									$locationDetail = $this->query_model->getBySpecific('tblcontact','name',$lead->school);
									if(!empty($locationDetail)){
										$data['filterd_leads'][$lead->email][$unique_id]->location_id = $locationDetail[0]->id;
									}
								}
								
							}
						}elseif($lead_type == "dojocart"){
							$data['filterd_leads'][$lead->email][$unique_id]->location_id = $lead->location;
						}
						
						$data['custom_filterd_leads'][$lead->email][$unique_id]['created'] = $created;
						$data['custom_filterd_leads'][$lead->email][$unique_id]['email'] = $lead->email;
						$data['custom_filterd_leads'][$lead->email][$unique_id]['unique_id'] = $unique_id;
						$data['custom_filterd_leads'][$lead->email][$unique_id]['lead_source'] = isset($lead->lead_source) ? $lead->lead_source : '';
					$a++;
					}
				}
				
			}
		}
		
		$orderLeadsSortEmail = array();
		$all_leads = array();
		
		if(isset($data['custom_filterd_leads']) && !empty($data['custom_filterd_leads'])){
			foreach($data['custom_filterd_leads'] as $lead_data){
				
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
					$lead = isset($data['filterd_leads'][$newlead_data['email']][$newlead_data['unique_id']]) ? $data['filterd_leads'][$newlead_data['email']][$newlead_data['unique_id']] : '';
					
					if(!empty($lead)){
						
						$this->db->select(array('id','name'));
						$school_detail = $this->query_model->getbySpecific('tblcontact','id',$lead->location_id); 
						$lead->location_name = !empty($school_detail) ? $school_detail[0]->name : '';			
						$lead->color_code = $this->query_model->getLeadTypeColorCode($lead->lead_type);
						$lead->kanban_lead_title = !empty($lead->kanban_status_id) ?  $this->query_model->getKanbanStatusNameByID($lead->kanban_status_id) : '';
						
						if(!empty($lead->trans_status)){
							$trans_status = explode('-',$lead->trans_status);
							$lead->trans_status = $trans_status[0];
						}
						
						$created_date = strtotime($lead->created);
						$lead->created = date('M d, Y ', strtotime($lead->created));
						
						$all_leads[$created_date] = $lead;
					}
					
				}
			}
			
			krsort($all_leads);
			//$all_leads = json_encode($all_leads);
			
			
		}
	}
	
	$leads_data = array();
	$count_leads = array();
	if(!empty($all_leads)){
		$i = 0;
		foreach($all_leads as $key => $lead){
			$leads_data[$i] = $lead;
			$count_leads[$lead->lead_type][] = $lead->id;
			$i++;
		}
	}
	
	//echo '<pre>count_leads'; print_r($count_leads); die;
	$search_lead_type = (isset($search_lead_type) && !empty($search_lead_type)) ? $search_lead_type : 'all';
	if($search_lead_type == "all"){
		$count_lead_email_opt_in = isset($count_leads['email_opt_in']) ? count($count_leads['email_opt_in']) : 0;
		$count_lead_free_trial = isset($count_leads['free_trial']) ? count($count_leads['free_trial']) : 0;
		$count_lead_paid_trial = isset($count_leads['paid_trial']) ? count($count_leads['paid_trial']) : 0;
		$count_lead_upsell_trial = isset($count_leads['upsell_trial']) ? count($count_leads['upsell_trial']) : 0;
		$count_lead_birthday_parties = isset($count_leads['birthday_parties']) ? count($count_leads['birthday_parties']) : 0;
		$count_lead_contact_us = isset($count_leads['contact_us']) ? count($count_leads['contact_us']) : 0;
		$count_lead_dojocart = isset($count_leads['dojocart']) ? count($count_leads['dojocart']) : 0;
		
		$count_leads = array('email_opt_in'=>$count_lead_email_opt_in,'free_trial'=>$count_lead_free_trial,'paid_trial'=>$count_lead_paid_trial,'upsell_trial'=>$count_lead_upsell_trial,'birthday_parties'=>$count_lead_birthday_parties,'contact_us'=>$count_lead_contact_us,'dojocart'=>$count_lead_dojocart);
	}else{
		$count_leads = isset($count_leads[$search_lead_type]) ? count($count_leads[$search_lead_type]) : 0;
	}
	
	
	if($request_type == "export_csv"){
		return json_encode(array('count_leads'=>$count_leads, 'leads' => $leads_data));
	}else{
		echo json_encode(array('count_leads'=>$count_leads, 'leads' => $leads_data)); die;
	}
}

/*public function nylas_calendar_events(){
	
	$is_logged_in = $this->session->userdata('is_logged_in');
	if(!empty($is_logged_in) && $is_logged_in == true)
	{ 
		$data['title'] = "Appointments";
		$data['link_type'] = "leads";
		
		$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
		if($nylas_calendar_api[0]->type == 1){
			
			$this->db->select(array('id','event_id','participant_name','participant_email','event_title','start_time','end_time','event_status','created'));
			$this->db->order_by('created','desc');
			$nylas_events = $this->query_model->getbySpecific('tbl_nylas_calendar_events','is_delete',0);
			
			$data['nylas_events'] = $nylas_events;
			
			$this->load->view('admin/nylas_calendar_events',$data);
		}
	}
}*/

public function ajax_nylas_event_info(){
	//$_POST['action'] = "get_record";
	//$_POST['event_id'] = "bkta98dw7fcl3i0kh2ozzcjgg";
	
	$data = array();
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	
	$appointment_calendar_api = $this->query_model->appointment_calendar_api();
	
		if($appointment_calendar_api['type'] == 1){
			if(isset($_POST['action']) && $_POST['action'] == "get_record"){
				
				$event_id = (isset($_POST['event_id']) && !empty($_POST['event_id'])) ? $_POST['event_id'] : '';
				$participant_email = (isset($_POST['participant_email']) && !empty($_POST['participant_email'])) ? $_POST['participant_email'] : '';
				
				if(!empty($event_id) && !empty($participant_email)){
					
					$this->db->where('participant_email',$participant_email);
					$nylas_event = $this->query_model->getbySpecific('tbl_nylas_calendar_events','event_id',$event_id);
					
					if(!empty($nylas_event)){
						
						$data['nylas_event'] = !empty($nylas_event) ? $nylas_event[0] : array();
						//echo '<pre>data'; print_r($data); die;
						$last_connected = array();
						
						$this->db->select(array('id','mail_template_type','user_type','created'));
						$this->db->order_by('created','desc');
						$this->db->where('user_type','user');
						$this->db->where('booking_id',$nylas_event[0]->id);
						//$this->db->limit(2);
						$event_mails =  $this->query_model->getbySpecific('tbl_sparkpost_sent_mails','calendar_event_id',$event_id);
						
						$created_dates = array();
						if(!empty($event_mails)){
							foreach($event_mails as $event_mail){
								$event_mail->type = "Email";
								$created = date('Y-m-d H:i',strtotime($event_mail->created));
								$created = strtotime($created);
								$created_dates[$created] = $created;
								$last_connected[$created] = $event_mail;
							}
						}
						
						$this->db->select(array('id','template_msg_type','sender_by','created'));
						$this->db->order_by('created','desc');
						$this->db->where('sender_by','admin');
						$this->db->where('booking_id',$nylas_event[0]->id);
						//$this->db->limit(2);
						$event_twilio_sms =  $this->query_model->getbySpecific('twilio_sms_messenger','calendar_event_id',$event_id);
						
						if(!empty($event_twilio_sms)){
							foreach($event_twilio_sms as $twilio_sms){
								
								$created = date('Y-m-d H:i',strtotime($twilio_sms->created));
								$created = strtotime($created);
								
								if(in_array($created, $created_dates)){
									$twilio_sms->type = "Email & Sms";
								}else{
									$twilio_sms->type = "Sms";
								}
								$last_connected[$created] = $twilio_sms;
							}
						}
						
						$data['last_connected'] = $last_connected;
					}
				}
				
			}
		}
		
	$this->load->view('admin/ajax_nylas_event_info',$data);
}

public function ajax_delete_nylas_event(){
		parse_str($_POST['formData'], $searcharray);
		
		$id = isset($searcharray['delete-item-id']) ? $searcharray['delete-item-id'] : 0;
		$table_name = isset($searcharray['table_name']) ? $searcharray['table_name'] : '';
		
		if(!empty($id) && !empty($table_name)){
			
			$updateData = array('is_delete'=>1);
			$this->query_model->update($table_name, $id, $updateData);
			
			echo 1;
		}
		
		exit();
}


public function multi_events_delete(){
		parse_str($_POST['formData'], $searcharray);
		
		$nylas_event_ids = (isset($searcharray['nylas_event_ids']) && !empty($searcharray['nylas_event_ids'])) ? $searcharray['nylas_event_ids'] : '';
		$action = (isset($searcharray['action']) && !empty($searcharray['action'])) ? $searcharray['action'] : '';
		
			
		if($action == "delete_multi_events" && !empty($nylas_event_ids)){
			foreach($nylas_event_ids as $id){
				$updateData = array('is_delete'=>1);
				$this->query_model->update('tbl_nylas_calendar_events', $id, $updateData);
				
			}
			
			echo 1; die;
		}else{
			echo 0; die;
		}
}


public function check_is_exist_free_paid_trial($email_address = ""){
	$result = 0;
	if(!empty($email_address)){
		
		$this->db->limit(1);
		$this->db->select('id');
		$this->db->where('offer_type !=',NULL);
		$record = $this->query_model->getBySpecific('tblorders','email',$email_address);
		
		if(!empty($record)){
			$result = 1;
		}
	}
	return $result;
}


public function exportAllLeads(){
	
	
		$_POST['action'] = "get_leads";
		/*if(isset($_GET) && !empty($_GET)){
			foreach($_GET as $k => $v){
				$_POST[$k] = $v;
			}
		}*/
	   //echo '<pre>_POST'; print_r($_POST); die;
		
		$_POST['lead_type'] = (isset($_POST['export_lead_type'])) ? $_POST['export_lead_type'] : '';
		$_POST['lead_status'] = (isset($_POST['export_lead_status'])) ? $_POST['export_lead_status'] : '';
		$_POST['tags'] = (isset($_POST['export_tags'])) ? $_POST['export_tags'] : '';
		$_POST['date_sort'] = (isset($_POST['export_date_sort'])) ? $_POST['export_date_sort'] : '';
		$_POST['start_date'] = (isset($_POST['export_start_date'])) ? $_POST['export_start_date'] : '';
		$_POST['end_date'] = (isset($_POST['export_end_date'])) ? $_POST['export_end_date'] : '';
		$_POST['location'] = (isset($_POST['export_location'])) ? $_POST['export_location'] : '';
		
	   
		$lead_type = (isset($_POST['lead_type']) && !empty($_POST['lead_type'])) ? $_POST['lead_type'] : '';
		$site_currency_type = $this->query_model->getSiteCurrencyType();
		
		$file_name = !empty($lead_type) ? ucwords(str_replace(array('birthday_parties','upsell_trial','_'), array('birthday_parties / Summer camp','upsell',' '), $lead_type)).' - '.date('Y-m-d') : '';
		
		$export_file_type = (isset($_POST['export_file_type']) && !empty($_POST['export_file_type'])) ? $_POST['export_file_type'] : '';
		
		
		$records = $this->exportFilterdAllLeads('export_csv');
		$records = json_decode($records,true);
		//echo '<pre>records'; print_r($records); die;
		
		$csvDataArr = array();
		
		if($lead_type != "all"){
			if(isset($records['leads']) && !empty($records['leads'])){
				$i = 1;
				foreach($records['leads'] as $lead){
					
					if($lead_type == "email_opt_in" || $lead_type == "free_trial" || $lead_type == "paid_trial" || $lead_type == "upsell_trial"){
						
						$lead_type_text = !empty($lead['lead_type']) ? ucwords(str_replace(array('upsell_trial','_'), array('upsell',' '), $lead['lead_type'])) : '';
								
						$this->db->select('program');
						$prgram_detail = $this->query_model->getbySpecific('tblprogram','id',$lead['program_id']);
						$program = (isset($prgram_detail[0]->program) && !empty($prgram_detail[0]->program)) ? $prgram_detail[0]->program : '';
						
						$tblspecialoffer = ($lead['is_unique_trial'] == 1) ? 'tbl_unique_specialoffer' : 'tblspecialoffer';
						$this->db->select('offer_title');
						 $offerDetail = $this->query_model->getBySpecific("$tblspecialoffer", 'id', $lead['trial_id']);
						 $offer_title = !empty($offerDetail) ? $offerDetail[0]->offer_title : '';
						 
						$coupon_discount = !empty($lead['coupon_discount']) ? $site_currency_type.$lead['coupon_discount'] : '';
						$amount = !empty($lead['amount']) ? $site_currency_type.$lead['amount'] : '';
						
						$page_url = ($lead['page_url'] != '/') ? $lead['page_url'] : 'Home Page';
						
						$tags = $this->query_model->getOrderTagsByOrderId($lead['id'],'trial_offer_lead');
						$tags = !empty($tags) ? implode(',',$tags) : '';
						
						$is_upsell = (isset($lead['last_order_id']) && $lead['last_order_id'] > 0) ? 'Yes' : '';
						$upsells_title = ($is_upsell == "Yes") ? $lead['upsells_title'] : '';
						
						$is_show_lead = 1;
						if($lead_type == "email_opt_in"){
							$lead_email_address = $lead['email'];
							$is_exist_free_paid_trial = $this->check_is_exist_free_paid_trial($lead_email_address);
							if($is_exist_free_paid_trial == 1){
								$is_show_lead = 0;
							}
						}
						
						if($is_show_lead == 1){
							$csvDataArr[$i] = array(
											ucfirst($lead['name']),$lead['phone'],$lead['email'],$lead['location_name'],$program,$lead_type_text,		$offer_title,$is_upsell,$upsells_title,$lead['coupon_code'],$coupon_discount,$amount,ucfirst($lead['trans_status']),$page_url,$lead['child_name'],$lead['child_age'],$lead['kanban_lead_title'],$tags,$lead['created']
										);
						}
						
					}elseif($lead_type == "dojocart"){
						
						$newline = "\n";
						
						$this->db->select(array('id','label_text','type'));
						$this->db->group_by('label_text');
						$this->db->order_by('created','desc');
						$dojocart_custom_field_lists = $this->query_model->getByTable('tbl_dojocart_custom_fields');
						
						if(!empty($dojocart_custom_field_lists)){
							$dojocartCustomFieldsArr = array();
							foreach($dojocart_custom_field_lists as $key => $val){
								$dojocartCustomFieldsArr[] = 'Custom Field: '.$val->label_text;
							}
							
						}
						//echo '<pre>lead'; print_r($lead); die;
						$excelValues = array();
						$this->db->select(array('product_title'));
						$dojo_cart = $this->query_model->getBySpecific('tbl_dojocarts', 'id', $lead['product_id']);
						
						$dojo_cart_title = !empty($dojo_cart) ? $dojo_cart[0]->product_title : '';
						
						$upsells = !empty($lead['upsells_title']) ?  rtrim($lead['upsells_title'],', ') : '';
						$dojocart_items = !empty($lead['items_list']) ?  str_replace('<br>',', ',preg_replace('%(?:\A<br\s*/?\s*>)+|(?:<br\s*/?\s*>)+$%i', '', rtrim($lead['items_list'],', '))) : '';
						
						$coupon_discount = !empty($lead['coupon_discount']) ? $site_currency_type.$lead['coupon_discount'] : '';
						$amount = !empty($lead['amount']) ? $site_currency_type.$lead['amount'] : '';
						
						
						$csvData = array(ucfirst($lead['name']),$lead['phone'],$lead['email'],$lead['location_name'],$lead_type,$dojo_cart_title,$lead['quantity'],$upsells,$dojocart_items,$lead['coupon_code'],$coupon_discount,$lead['offer_type'],$lead['tax'],$amount,ucfirst($lead['trans_status']),$lead['kanban_lead_title'],$lead['created']);
						
						$excelValues = $csvData;
						
						 if(!empty($dojocart_custom_field_lists)){
							$selectedCustomFieldsArr = array();
							foreach($dojocart_custom_field_lists as $key => $dojocart_custom_field){
								
								if(!empty($lead['custom_fields'])){
									
									$custom_fields = unserialize($lead['custom_fields']);
									if(!empty($custom_fields)){
										$customFieldsLabelArr = array();
										foreach($custom_fields as $key => $custom_field){
											$this->db->select(array('type','label_text'));
											$custom_field_detail = $this->query_model->getBySpecific('tbl_dojocart_custom_fields', 'id', $key);
											//echo '<pre>custom_field_detail'; print_r($custom_field); die;
											if(!empty($custom_field_detail)){
												foreach($custom_field_detail as $key => $val){
													if($val->type == "checkbox"){
														$customFieldsLabelArr[$val->label_text] = implode(', ',$custom_field);
													}else{
														$customFieldsLabelArr[$val->label_text] = $custom_field;
													}
													
												}
											}
											
										}
									}
									
									$selectedCustomFieldsArr[] = isset($customFieldsLabelArr[$dojocart_custom_field->label_text]) ? $customFieldsLabelArr[$dojocart_custom_field->label_text] : '';
									
								}
							}
							
							
							if(!empty($selectedCustomFieldsArr)){
								
								$excelValues = array_merge($csvData,$selectedCustomFieldsArr);
							}
							
							$excelValues[] = $newline;
							
						}
						$csvDataArr[$i] = $excelValues;
						
					}elseif($lead_type == "birthday_parties"){
						
						$lead_type_text = !empty($lead['lead_type']) ? ucwords(str_replace(array('birthday_parties','_'), array('birthday_parties / Summer camp',' '), $lead['lead_type'])) : '';
								
						$this->db->select('program');
						$prgram_detail = $this->query_model->getbySpecific('tblprogram','id',$lead['program_id']);
						$program = (isset($prgram_detail[0]->program) && !empty($prgram_detail[0]->program)) ? $prgram_detail[0]->program : '';
						
						
						$csvDataArr[$i] = array(ucfirst($lead['name']),$lead['phone'],$lead['email'],$lead['location_name'],$program,$lead_type_text,$lead['reserve_or_schedule'],$lead['party_date'],$lead['guests'],$lead['kanban_lead_title'],$lead['created']);
						
					}elseif($lead_type == "contact_us"){
						
						$lead_type_text = !empty($lead['lead_type']) ? ucwords(str_replace(array('_'), array(' '), $lead['lead_type'])) : '';
								
						$csvDataArr[$i] = array(ucfirst($lead['name']),$lead['phone'],$lead['email'],$lead['location_name'],$lead['message'],$lead_type_text,$lead['created']);
					}
				
					$i++;
					
				}
			}
			
		
			
			if($export_file_type == "csv"){
				
				header("Content-type: text/csv");
				header("Content-Disposition: attachment; filename=$file_name.csv");
				header("Pragma: no-cache");
				header("Expires: 0");
				
				$file = fopen('php://output', 'w');
				
				if(!empty($lead_type)){
					
					if($lead_type == "email_opt_in" || $lead_type == "free_trial" || $lead_type == "paid_trial" || $lead_type == "upsell_trial"){
						
						fputcsv($file, array('Name','Phone', 'Email','School', 'Program','Type','Trial Name','Upsell','Upsell Name','Coupon Code','Coupon Discount', 'Amount', 'Payment Status','Page Url',"Child's Name","Child's Age",'Status','Tags', 'Date'));
				
						if(!empty($csvDataArr)){
							foreach($csvDataArr as $lead){
								
								fputcsv($file, $lead);	
							}
							
						}
					}elseif($lead_type == "dojocart"){
						
						//$excelFields = array('Name','Phone', 'Email','School', 'Type','Dojo Cart','Trial', 'Quantity', 'Upsells','Dojocart Items','Coupon Code','Coupon Discount', 'Tax', 'Amount','Status','Date');
						$excelFields = array('Name','Phone', 'Email','School', 'Type','Dojo Cart','Quantity', 'Upsells','Dojocart Items','Coupon Code','Coupon Discount','Trial',  'Tax', 'Amount','Payment Status','Status','Date');
						
						$this->db->select(array('id','label_text','type'));
						$this->db->group_by('label_text');
						$this->db->order_by('created','desc');
						$dojocart_custom_field_lists = $this->query_model->getByTable('tbl_dojocart_custom_fields');
						
						if(!empty($dojocart_custom_field_lists)){
							$dojocartCustomFieldsArr = array();
							foreach($dojocart_custom_field_lists as $key => $val){
								$dojocartCustomFieldsArr[] = 'Custom Field: '.$val->label_text;
							}
							$excelFields = array_merge($excelFields,$dojocartCustomFieldsArr);
						}
						
						fputcsv($file, $excelFields); 
						
						if(!empty($csvDataArr)){
							foreach($csvDataArr as $lead){
								
								fputcsv($file, $lead);	
							}
							
						}
						
					}elseif($lead_type == "birthday_parties"){
						
						
						fputcsv($file, array('Name','Phone', 'Email','School', 'Program','Type','Reserve Or Schedule','Party Date','Number of Guests','Status','Date'));
						
						if(!empty($csvDataArr)){
							foreach($csvDataArr as $lead){
								
								fputcsv($file, $lead);	
							}
							
						}
						
					}elseif($lead_type == "contact_us"){
						
						fputcsv($file, array('Name','Phone', 'Email','School', 'Message','Type','Date'));
						
						if(!empty($csvDataArr)){
							foreach($csvDataArr as $lead){
								
								fputcsv($file, $lead);	
							}
							
						}
					}
				}
				
				
				fclose($file);
				exit();	
				
				
			}elseif($export_file_type == "xls" || $export_file_type == "xlsx") {
				
				include('./vendor/PHPExcel.php');
				$objPHPExcel	=   new PHPExcel();
				
				if(!empty($lead_type)){
					
					if($lead_type == "email_opt_in" || $lead_type == "free_trial" || $lead_type == "paid_trial" || $lead_type == "upsell_trial"){
						
						$heading_fields = array('Name','Phone', 'Email','School', 'Program','Type','Trial Name','Upsell','Upsell Name','Coupon Code','Coupon Discount', 'Amount', 'Payment Status','Page Url',"Child's Name","Child's Age",'Status','Tags', 'Date');
							
					}elseif($lead_type == "dojocart"){
						
						$heading_fields = array('Name','Phone', 'Email','School', 'Type','Dojo Cart','Quantity', 'Upsells','Dojocart Items','Coupon Code','Coupon Discount','Trial',  'Tax', 'Amount','Payment Status','Status','Date');
						
						$this->db->select(array('id','label_text','type'));
						$this->db->group_by('label_text');
						$this->db->order_by('created','desc');
						$dojocart_custom_field_lists = $this->query_model->getByTable('tbl_dojocart_custom_fields');
						
						if(!empty($dojocart_custom_field_lists)){
							$dojocartCustomFieldsArr = array();
							foreach($dojocart_custom_field_lists as $key => $val){
								$dojocartCustomFieldsArr[] = 'Custom Field: '.$val->label_text;
							}
							$heading_fields = array_merge($heading_fields,$dojocartCustomFieldsArr);
						}
						
						$last_field = 'A';
						$total_fields = count($heading_fields) + 3;
						for($last_field = ""; $total_fields >= 0; $total_fields = intval($total_fields / 26) - 1){
							$last_field = chr($total_fields%26 + 0x41) . $last_field;
						}
						
						$field_keys = array();
						$letter = 'A';
						while ($letter !== $last_field) {
							$field_keys[] = $letter++;
						}
						
						
					}elseif($lead_type == "birthday_parties"){
						
						$heading_fields = array('Name','Phone', 'Email','School', 'Program','Type','Reserve Or Schedule','Party Date','Number of Guests','Status','Date');
						
					}elseif($lead_type == "contact_us"){
						
						$heading_fields = array('Name','Phone', 'Email','School', 'Message','Type','Date');
						
					}
					
					
					if($lead_type == "email_opt_in" || $lead_type == "free_trial" || $lead_type == "paid_trial" || $lead_type == "upsell_trial" || $lead_type == "birthday_parties" || $lead_type == "contact_us" || $lead_type == "dojocart"){
						
						if($lead_type != "dojocart"){
							$field_keys = range('A', 'Z');
						}
						
						$objPHPExcel->setActiveSheetIndex(0); 
						
						$payment_status_excel_key = '';
						
						foreach($heading_fields as $key => $field){
							
							$excel_key = (isset($field_keys[$key]) && !empty($field_keys[$key])) ? $field_keys[$key] : '';
							
							if($field == "Payment Status"){
								$payment_status_excel_key = $key;
							}
							
							
							$objPHPExcel->getActiveSheet()->SetCellValue($excel_key.'1', $field);
							
							$objPHPExcel->getActiveSheet()->getStyle($excel_key.'1')->getFont()->setBold(true); // give bold style to cell
							//$objPHPExcel->getActiveSheet()->getColumnDimensionByColumn($excel_key.'1')->setAutoSize(true);
							//$objPHPExcel->getActiveSheet()->getColumnDimensionByColumn($excel_key.'1')->setWidth('100');
						}
						
					
						
						if(!empty($csvDataArr)){
							$rowCount   =   2;
							foreach($csvDataArr as $key => $lead){
								
								foreach($lead as $k => $val){
									
									$excel_key = (isset($field_keys[$k]) && !empty($field_keys[$k])) ? $field_keys[$k] : '';
									
									$objPHPExcel->getActiveSheet()->SetCellValue($excel_key.$rowCount, $val);
									
									
									if(!empty($payment_status_excel_key) && ($payment_status_excel_key == $k)){
										if(!empty($val) && strtolower(strtoupper(trim($val))) == "failed"){
											$styleArray = array(
															'font'  => array(
																'bold'  => true,
																'color' => array('rgb' => 'FF0000'),
																//'size'  => 15,
																//'name'  => 'Verdana'
															));
															
											$objPHPExcel->getActiveSheet()->getStyle($excel_key.$rowCount)->applyFromArray($styleArray);
										}
									}
								}
								
								
								$rowCount++;
							}
							
						}
					}
				}
				
				
				header('Content-Type: application/vnd.ms-excel'); //mime type
				header('Content-Disposition: attachment;filename="'.$file_name.'.'.$export_file_type.'"'); //tell browser what's the file name
				header('Cache-Control: max-age=0'); //no cache

				//for write make a library object
				$objWriter  =   new PHPExcel_Writer_Excel2007($objPHPExcel);
				ob_end_clean();
				//Or you can also use this library object for write
				$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007'); 
				$objWriter->save('php://output');
			}
		}else{
			
			if(isset($records['leads']) && !empty($records['leads'])){
				$i = 1;
				foreach($records['leads'] as $lead){
					
					if($lead['lead_type'] == "email_opt_in" || $lead['lead_type'] == "free_trial" || $lead['lead_type'] == "paid_trial" || $lead['lead_type'] == "upsell_trial"){
						
						$lead_type_text = !empty($lead['lead_type']) ? ucwords(str_replace(array('upsell_trial','_'), array('upsell',' '), $lead['lead_type'])) : '';
								
						$this->db->select('program');
						$prgram_detail = $this->query_model->getbySpecific('tblprogram','id',$lead['program_id']);
						$program = (isset($prgram_detail[0]->program) && !empty($prgram_detail[0]->program)) ? $prgram_detail[0]->program : '';
						
						$tblspecialoffer = ($lead['is_unique_trial'] == 1) ? 'tbl_unique_specialoffer' : 'tblspecialoffer';
						$this->db->select('offer_title');
						 $offerDetail = $this->query_model->getBySpecific("$tblspecialoffer", 'id', $lead['trial_id']);
						 $offer_title = !empty($offerDetail) ? $offerDetail[0]->offer_title : '';
						 
						$coupon_discount = !empty($lead['coupon_discount']) ? $site_currency_type.$lead['coupon_discount'] : '';
						$amount = !empty($lead['amount']) ? $site_currency_type.$lead['amount'] : '';
						
						$page_url = ($lead['page_url'] != '/') ? $lead['page_url'] : 'Home Page';
						
						$tags = $this->query_model->getOrderTagsByOrderId($lead['id'],'trial_offer_lead');
						$tags = !empty($tags) ? implode(',',$tags) : '';
						
						$is_upsell = (isset($lead['last_order_id']) && $lead['last_order_id'] > 0) ? 'Yes' : '';
						$upsells_title = ($is_upsell == "Yes") ? $lead['upsells_title'] : '';
						
						$csvDataArr[$i] = array(
											'name'=> ucfirst($lead['name']),
											'phone'=> $lead['phone'],
											'email'=> $lead['email'],
											'school'=> $lead['location_name'],
											'program' => $program,
											'type' =>$lead_type_text,
											'trial_name'=>$offer_title,
											'upsell'=>$is_upsell,
											'upsell_name'=>$upsells_title,
											'coupon_code' => $lead['coupon_code'],
											'coupon_discount' => $coupon_discount,
											'amount' => $amount,
											'payment_status' => ucfirst($lead['trans_status']),
											'page_url'=>$page_url,
											'child_name' => $lead['child_name'],
											'child_age' => $lead['child_age'],
											'status' => $lead['kanban_lead_title'],
											'tags' => $tags,
											'created' => $lead['created']
										);
						
					}elseif($lead['lead_type'] == "birthday_parties"){
						
						$lead_type_text = !empty($lead['lead_type']) ? ucwords(str_replace(array('birthday_parties','_'), array('birthday_parties / Summer camp',' '), $lead['lead_type'])) : '';
								
						$this->db->select('program');
						$prgram_detail = $this->query_model->getbySpecific('tblprogram','id',$lead['program_id']);
						$program = (isset($prgram_detail[0]->program) && !empty($prgram_detail[0]->program)) ? $prgram_detail[0]->program : '';
						
						
						$csvDataArr[$i] = array(
											'name'=> ucfirst($lead['name']),
											'phone'=> $lead['phone'],
											'email'=> $lead['email'],
											'school'=> $lead['location_name'],
											'program' => $program,
											'type' =>$lead_type_text,
											'reserve_or_schedule' => $lead['reserve_or_schedule'],
											'party_date' => $lead['party_date'],
											'guests' => $lead['guests'],
											'status' => $lead['kanban_lead_title'],
											'created' => $lead['created']
										);
						
					}elseif($lead['lead_type'] == "contact_us"){
						
						$lead_type_text = !empty($lead['lead_type']) ? ucwords(str_replace(array('_'), array(' '), $lead['lead_type'])) : '';
								
						$csvDataArr[$i] = array(
											'name'=> ucfirst($lead['name']),
											'phone'=> $lead['phone'],
											'email'=> $lead['email'],
											'school'=> $lead['location_name'],
											'message' => $lead['message'],
											'type' =>$lead_type_text,
											'created' => $lead['created']
											);
					}
				
					$i++;
					
				}
			}
			
			//echo '<pre>csvDataArr'; print_r($csvDataArr); die;
			if($export_file_type == "csv"){
				
				header("Content-type: text/csv");
				header("Content-Disposition: attachment; filename=$file_name.csv");
				header("Pragma: no-cache");
				header("Expires: 0");
				
				$file = fopen('php://output', 'w');
				
				if(!empty($lead_type)){
					
					fputcsv($file, array('Name','Phone', 'Email','School', 'Program','Type','Trial Name','Upsell','Upsell Name','Coupon Code','Coupon Discount', 'Amount', 'Payment Status','Page Url',"Child's Name","Child's Age",'Status','Tags', 'Date','Reserve Or Schedule','Party Date','Number of Guests','Message'));
					
					//fputcsv($file, array('Name','Phone', 'Email','School', 'Program','Type','Reserve Or Schedule','Party Date','Number of Guests','Status','Date'));
					
					//fputcsv($file, array('Name','Phone', 'Email','School', 'Message','Type','Date'));
					
					if(!empty($csvDataArr)){
						foreach($csvDataArr as $lead){
							$export_data = array();
							$export_data['name'] = isset($lead['name']) ? $lead['name'] : '';
							$export_data['phone'] = isset($lead['phone']) ? $lead['phone'] : '';
							$export_data['email'] = isset($lead['email']) ? $lead['email'] : '';
							$export_data['school'] = isset($lead['school']) ? $lead['school'] : '';
							$export_data['program'] = isset($lead['program']) ? $lead['program'] : '';
							$export_data['type'] = isset($lead['type']) ? $lead['type'] : '';
							$export_data['trial_name'] = isset($lead['trial_name']) ? $lead['trial_name'] : '';
							$export_data['upsell'] = isset($lead['upsell']) ? $lead['upsell'] : '';
							$export_data['upsell_name'] = isset($lead['upsell_name']) ? $lead['upsell_name'] : '';
							$export_data['coupon_code'] = isset($lead['coupon_code']) ? $lead['coupon_code'] : '';
							$export_data['coupon_discount'] = isset($lead['coupon_discount']) ? $lead['coupon_discount'] : '';
							$export_data['amount'] = isset($lead['amount']) ? $lead['amount'] : '';
							$export_data['payment_status'] = isset($lead['payment_status']) ? $lead['payment_status'] : '';
							$export_data['page_url'] = isset($lead['page_url']) ? $lead['page_url'] : '';
							$export_data['child_name'] = isset($lead['child_name']) ? $lead['child_name'] : '';
							$export_data['child_age'] = isset($lead['child_age']) ? $lead['child_age'] : '';
							$export_data['status'] = isset($lead['status']) ? $lead['status'] : '';
							$export_data['tags'] = isset($lead['tags']) ? $lead['tags'] : '';
							$export_data['created'] = isset($lead['created']) ? $lead['created'] : '';
							$export_data['reserve_or_schedule'] = isset($lead['reserve_or_schedule']) ? $lead['reserve_or_schedule'] : '';
							$export_data['party_date'] = isset($lead['party_date']) ? $lead['party_date'] : '';
							$export_data['guests'] = isset($lead['guests']) ? $lead['guests'] : '';
							$export_data['message'] = isset($lead['message']) ? $lead['message'] : '';
							
							fputcsv($file, $export_data);	
						}
						
					}
						
					
				}
				
				
				fclose($file);
				exit();
				
				
			}elseif($export_file_type == "xls" || $export_file_type == "xlsx") {
				
				include('./vendor/PHPExcel.php');
				$objPHPExcel	=   new PHPExcel();
				
				if(!empty($lead_type)){
					
					$heading_fields = array('Name','Phone', 'Email','School', 'Program','Type','Trial Name','Upsell','Upsell Name','Coupon Code','Coupon Discount', 'Amount', 'Payment Status','Page Url',"Child's Name","Child's Age",'Status','Tags', 'Date','Reserve Or Schedule','Party Date','Number of Guests','Message');
					//echo '<pre>heading_fields'; print_r($heading_fields); die;
					if($lead_type != "dojocart"){
						$field_keys = range('A', 'Z');
					}
					
						
						
						$objPHPExcel->setActiveSheetIndex(0); 
						
						$payment_status_excel_key = '';
						
						foreach($heading_fields as $key => $field){
							
							$excel_key = (isset($field_keys[$key]) && !empty($field_keys[$key])) ? $field_keys[$key] : '';
							
							if($field == "Payment Status"){
								$payment_status_excel_key = $key;
							}
							
							
							$objPHPExcel->getActiveSheet()->SetCellValue($excel_key.'1', $field);
							
							$objPHPExcel->getActiveSheet()->getStyle($excel_key.'1')->getFont()->setBold(true); 
						}
						
						
						
						if(!empty($csvDataArr)){
							$rowCount   =   2;
							foreach($csvDataArr as $key => $lead){
								
								$export_data = array();
								$export_data['name'] = isset($lead['name']) ? $lead['name'] : '';
								$export_data['phone'] = isset($lead['phone']) ? $lead['phone'] : '';
								$export_data['email'] = isset($lead['email']) ? $lead['email'] : '';
								$export_data['school'] = isset($lead['school']) ? $lead['school'] : '';
								$export_data['program'] = isset($lead['program']) ? $lead['program'] : '';
								$export_data['type'] = isset($lead['type']) ? $lead['type'] : '';
								$export_data['trial_name'] = isset($lead['trial_name']) ? $lead['trial_name'] : '';
								$export_data['upsell'] = isset($lead['upsell']) ? $lead['upsell'] : '';
								$export_data['upsell_name'] = isset($lead['upsell_name']) ? $lead['upsell_name'] : '';
								$export_data['coupon_code'] = isset($lead['coupon_code']) ? $lead['coupon_code'] : '';
								$export_data['coupon_discount'] = isset($lead['coupon_discount']) ? $lead['coupon_discount'] : '';
								$export_data['amount'] = isset($lead['amount']) ? $lead['amount'] : '';
								$export_data['payment_status'] = isset($lead['payment_status']) ? $lead['payment_status'] : '';
								$export_data['page_url'] = isset($lead['page_url']) ? $lead['page_url'] : '';
								$export_data['child_name'] = isset($lead['child_name']) ? $lead['child_name'] : '';
								$export_data['child_age'] = isset($lead['child_age']) ? $lead['child_age'] : '';
								$export_data['status'] = isset($lead['status']) ? $lead['status'] : '';
								$export_data['tags'] = isset($lead['tags']) ? $lead['tags'] : '';
								$export_data['created'] = isset($lead['created']) ? $lead['created'] : '';
								$export_data['reserve_or_schedule'] = isset($lead['reserve_or_schedule']) ? $lead['reserve_or_schedule'] : '';
								$export_data['party_date'] = isset($lead['party_date']) ? $lead['party_date'] : '';
								$export_data['guests'] = isset($lead['guests']) ? $lead['guests'] : '';
								$export_data['message'] = isset($lead['message']) ? $lead['message'] : '';
								
								$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowCount, $export_data['name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowCount, $export_data['phone']);
								$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowCount, $export_data['email']);
								$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowCount, $export_data['school']);
								$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowCount, $export_data['program']);
								$objPHPExcel->getActiveSheet()->SetCellValue('F'.$rowCount, $export_data['type']);
								$objPHPExcel->getActiveSheet()->SetCellValue('G'.$rowCount, $export_data['trial_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('H'.$rowCount, $export_data['upsell']);
								$objPHPExcel->getActiveSheet()->SetCellValue('I'.$rowCount, $export_data['upsell_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('J'.$rowCount, $export_data['coupon_code']);
								$objPHPExcel->getActiveSheet()->SetCellValue('K'.$rowCount, $export_data['coupon_discount']);
								$objPHPExcel->getActiveSheet()->SetCellValue('L'.$rowCount, $export_data['amount']);
								$objPHPExcel->getActiveSheet()->SetCellValue('M'.$rowCount, $export_data['payment_status']);
								$objPHPExcel->getActiveSheet()->SetCellValue('N'.$rowCount, $export_data['page_url']);
								$objPHPExcel->getActiveSheet()->SetCellValue('O'.$rowCount, $export_data['child_name']);
								$objPHPExcel->getActiveSheet()->SetCellValue('P'.$rowCount, $export_data['child_age']);
								$objPHPExcel->getActiveSheet()->SetCellValue('Q'.$rowCount, $export_data['status']);
								$objPHPExcel->getActiveSheet()->SetCellValue('R'.$rowCount, $export_data['tags']);
								$objPHPExcel->getActiveSheet()->SetCellValue('S'.$rowCount, $export_data['created']);
								$objPHPExcel->getActiveSheet()->SetCellValue('T'.$rowCount, $export_data['reserve_or_schedule']);
								$objPHPExcel->getActiveSheet()->SetCellValue('U'.$rowCount, $export_data['party_date']);
								$objPHPExcel->getActiveSheet()->SetCellValue('V'.$rowCount, $export_data['guests']);
								$objPHPExcel->getActiveSheet()->SetCellValue('W'.$rowCount, $export_data['message']);
								
								
								if(!empty($export_data['payment_status']) && strtolower(strtoupper(trim($export_data['payment_status']))) == "failed"){
								$styleArray = array(
												'font'  => array(
													'bold'  => true,
													'color' => array('rgb' => 'FF0000'),
													//'size'  => 15,
													//'name'  => 'Verdana'
												));
												
								$objPHPExcel->getActiveSheet()->getStyle('M'.$rowCount)->applyFromArray($styleArray);
							}
							
							
								$rowCount++;
							}
							
						}
					
				}
				
				
				header('Content-Type: application/vnd.ms-excel'); //mime type
				header('Content-Disposition: attachment;filename="'.$file_name.'.'.$export_file_type.'"'); //tell browser what's the file name
				header('Cache-Control: max-age=0'); //no cache

				//for write make a library object
				$objWriter  =   new PHPExcel_Writer_Excel2007($objPHPExcel);
				ob_end_clean();
				//Or you can also use this library object for write
				$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007'); 
				$objWriter->save('php://output');
			}
		}
		
		
	}
	

public function exportFilterdAllLeads($request_type=''){
	/*$lead_status = (isset($_POST['lead_status']) && !empty($_POST['lead_status'])) ? $_POST['lead_status'] : '';
	$tags = (isset($_POST['tags']) && !empty($_POST['tags'])) ? $_POST['tags'] : '';
	$date_sort = (isset($_POST['date_sort']) && !empty($_POST['date_sort'])) ? $_POST['date_sort'] : '';
	$start_date = (isset($_POST['start_date']) && !empty($_POST['start_date'])) ? $_POST['start_date'] : '';
	$end_date = (isset($_POST['end_date']) && !empty($_POST['end_date'])) ? $_POST['end_date'] : '';
	$location = (isset($_POST['location']) && !empty($_POST['location'])) ? $_POST['location'] : '';
	$lead_type = (isset($_POST['lead_type']) && !empty($_POST['lead_type'])) ? $_POST['lead_type'] : '';*/
	
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	
	if($action == "get_leads"){
		
		//echo '<pre>_POST'; print_r($_POST); die;
		$data['date_sort'] = (isset($_POST['date_sort']) && !empty($_POST['date_sort'])) ? $_POST['date_sort'] : 'last_6_months';
		$data['dateRanges'] = $this->getStartAndEndDate($data['date_sort']);
		
		$lead_date_type = (isset($_POST['lead_date_type']) && !empty($_POST['lead_date_type'])) ? $_POST['lead_date_type'] : '';
		if($lead_date_type == "all_days"){
			$data['dateRanges']['start_date'] = "2015-01-01";
			$data['dateRanges']['end_date'] = date('Y-m-d');
		}
		
		//echo '<pre>'; print_r($data['dateRanges']); die;
		$lead_status = (isset($_POST['lead_status']) && !empty($_POST['lead_status'])) ? $_POST['lead_status'] : '';
		$tags = (isset($_POST['tags']) && !empty($_POST['tags'])) ? $_POST['tags'] : '';
		
		
		$this->db->order_by('sort_number','asc');
		$this->db->select(array('id','title','color_code'));
		if(!empty($lead_status)){
			$this->db->where("id", $lead_status);
		}
		$data['kanban_lead_status'] = $this->query_model->getbyTable("tbl_kanban_lead_status");
		$search_query = array(
							'kanban_status_id' => $lead_status,
							'tags' => $tags,
							);
		
		
		if($data['date_sort'] == "custom_range"){
			
			$data['start_date'] = (isset($_POST['start_date']) && !empty($_POST['start_date'])) ? $_POST['start_date'] : '';
			$data['end_date'] = (isset($_POST['end_date']) && !empty($_POST['end_date'])) ? $_POST['end_date'] : '';
		}else{
			$data['start_date'] = $data['dateRanges']['start_date'];
			$data['end_date'] =  $data['dateRanges']['end_date'];
		}
		
		$lead_type =  (isset($_POST['lead_type']) && !empty($_POST['lead_type'])) ? $_POST['lead_type'] : 'all';
		$search_lead_type = $lead_type;
		$location = (isset($_POST['location']) && !empty($_POST['location'])) ? $_POST['location'] : '';
		
		$data['leads'] = array();
		$data['filterd_leads'] = array();
		
		
		if($lead_type == "all" || $lead_type == "email_opt_in"){
			$data['leads']['email_opt_in_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'email_opt_in',$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "free_trial"){
			$data['leads']['free_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'free_trial',$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "paid_trial"){
			$data['leads']['paid_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'paid_trial',$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "upsell_trial"){
			$data['leads']['upsell_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'upsell_trial',$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "birthday_parties"){
			$data['leads']['birthday_parties_leads'] = $this->getBirthdayPartiesLeads($data['start_date'],$data['end_date'],$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "contact_us"){
			$data['leads']['contact_us_leads'] = $this->getContactUsLeads($data['start_date'],$data['end_date'],$location,$search_query,$request_type);
		}
		
		if($lead_type == "all" || $lead_type == "dojocart"){
			$data['leads']['dojocart_leads'] = $this->getDojocartLeads($data['start_date'],$data['end_date'],$location,$search_query,$request_type);
		}
		
		//echo '<pre>data'; print_r($data); die;
		$data['custom_filterd_leads'] = array();
		if(isset($data['leads']) && !empty($data['leads'])){
			
			foreach($data['leads'] as $key=> $lead_data){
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
						
						$data['filterd_leads'][$unique_id] = $lead;
						$data['filterd_leads'][$unique_id]->lead_type = $lead_type;
						
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$data['filterd_leads'][$unique_id]->created = $lead->date_added;
							$data['filterd_leads'][$unique_id]->offer_type = "";
							$data['filterd_leads'][$unique_id]->trans_status = "";
							if($lead_type == "contact_us"){
								$data['filterd_leads'][$unique_id]->location_id  = 0;
								if(!empty($lead->school)){
									$this->db->select(array('id','name'));
									$locationDetail = $this->query_model->getBySpecific('tblcontact','name',$lead->school);
									if(!empty($locationDetail)){
										$data['filterd_leads'][$unique_id]->location_id = $locationDetail[0]->id;
									}
								}
								
							}
						}elseif($lead_type == "dojocart"){
							$data['filterd_leads'][$unique_id]->location_id = $lead->location;
						}
						
						$data['custom_filterd_leads'][$unique_id]['created'] = $created;
						$data['custom_filterd_leads'][$unique_id]['email'] = $lead->email;
						$data['custom_filterd_leads'][$unique_id]['unique_id'] = $unique_id;
					$a++;
					}
				}
				
			}
		}
		//echo '<pre>'; print_r($data['custom_filterd_leads']); die;
		$orderLeadsSortEmail = array();
		$all_leads = array();
		
		if(isset($data['custom_filterd_leads']) && !empty($data['custom_filterd_leads'])){
			/*foreach($data['custom_filterd_leads'] as $lead_data){
				
				$last_date = '';
				foreach($lead_data as $key => $lead){
					if(strtotime($lead['created']) > $last_date){
						$last_date = strtotime($lead['created']);
						$orderLeadsSortEmail[$lead['email']] = $lead;
					}
				}
				
			}*/
			
			//ksort($orderLeadsSortEmail);
			
			if(!empty($data['custom_filterd_leads'])){
				foreach($data['custom_filterd_leads'] as  $newlead_data){
					//echo '<pre>newlead_data'; print_r($newlead_data); die;
					$lead = array();
					$lead = isset($data['filterd_leads'][$newlead_data['unique_id']]) ? $data['filterd_leads'][$newlead_data['unique_id']] : '';
					
					if(!empty($lead)){
						
						$this->db->select(array('id','name'));
						$school_detail = $this->query_model->getbySpecific('tblcontact','id',$lead->location_id); 
						$lead->location_name = !empty($school_detail) ? $school_detail[0]->name : '';			
						$lead->color_code = $this->query_model->getLeadTypeColorCode($lead->lead_type);
						$lead->kanban_lead_title = !empty($lead->kanban_status_id) ?  $this->query_model->getKanbanStatusNameByID($lead->kanban_status_id) : '';
						
						if(!empty($lead->trans_status)){
							$trans_status = explode('-',$lead->trans_status);
							$lead->trans_status = $trans_status[0];
						}
						
						$created_date = strtotime($lead->created);
						$lead->created = date('M d, Y ', strtotime($lead->created));
						
						$all_leads[$created_date] = $lead;
					}
					
				}
			}
			
			krsort($all_leads);
			//$all_leads = json_encode($all_leads);
			
			//echo '<prE>all_leads'; print_r($all_leads); die;
		}
	}
	
	$leads_data = array();
	$count_leads = array();
	if(!empty($all_leads)){
		$i = 0;
		foreach($all_leads as $key => $lead){
			$leads_data[$i] = $lead;
			$count_leads[$lead->lead_type][] = $lead->id;
			$i++;
		}
	}
	
	//echo '<pre>count_leads'; print_r($count_leads); die;
	
	if($search_lead_type == "all"){
		$count_lead_email_opt_in = isset($count_leads['email_opt_in']) ? count($count_leads['email_opt_in']) : 0;
		$count_lead_free_trial = isset($count_leads['free_trial']) ? count($count_leads['free_trial']) : 0;
		$count_lead_paid_trial = isset($count_leads['paid_trial']) ? count($count_leads['paid_trial']) : 0;
		$count_lead_upsell_trial = isset($count_leads['upsell_trial']) ? count($count_leads['upsell_trial']) : 0;
		$count_lead_birthday_parties = isset($count_leads['birthday_parties']) ? count($count_leads['birthday_parties']) : 0;
		$count_lead_contact_us = isset($count_leads['contact_us']) ? count($count_leads['contact_us']) : 0;
		$count_lead_dojocart = isset($count_leads['dojocart']) ? count($count_leads['dojocart']) : 0;
		
		$count_leads = array('email_opt_in'=>$count_lead_email_opt_in,'free_trial'=>$count_lead_free_trial,'paid_trial'=>$count_lead_paid_trial,'upsell_trial'=>$count_lead_upsell_trial,'birthday_parties'=>$count_lead_birthday_parties,'contact_us'=>$count_lead_contact_us,'dojocart'=>$count_lead_dojocart);
	}else{
		$count_leads = isset($count_leads[$search_lead_type]) ? count($count_leads[$search_lead_type]) : 0;
	}
	
	
	if($request_type == "export_csv"){
		return json_encode(array('count_leads'=>$count_leads, 'leads' => $leads_data));
	}else{
		echo json_encode(array('count_leads'=>$count_leads, 'leads' => $leads_data)); die;
	}
}


public function importAllLeads(){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	if(isset($_FILES['importCsv']['name']) && !empty($_FILES['importCsv']['name'])){
		$_FILES['importCsv']['name'] = time().$_FILES['importCsv']['name'];
		
		$ext = pathinfo($_FILES['importCsv']['name'], PATHINFO_EXTENSION);
		
		$allowedExt = array('csv','xls','xlsx');
		if(in_array($ext, $allowedExt)){
			
			if(is_uploaded_file($_FILES['importCsv']['tmp_name'])) {
				$sourcePath = $_FILES['importCsv']['tmp_name'];
				
				$targetPath = "upload/importCsv/".$_FILES['importCsv']['name'];
				
				if(move_uploaded_file($sourcePath,$targetPath)) {
					$csv_file = "upload/importCsv/".$_FILES['importCsv']['name'];
					
					$fileDataArr = array();
					if($ext == "csv"){
						$n = 0;
						if (($handle = fopen($csv_file, "r")) !== FALSE) {
							while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
								
								if(isset($row[2]) && !empty($row[2]) && $row[2] != "Email"){
									
									$fileDataArr[$n]['name'] = (isset($row[0]) && !empty($row[0])) ? $row[0] : '';
									$fileDataArr[$n]['phone'] = (isset($row[1]) && !empty($row[1])) ? $row[1] : '';
									$fileDataArr[$n]['email'] = (isset($row[2]) && !empty($row[2])) ? $row[2] : '';
									$fileDataArr[$n]['location_name'] = (isset($row[3]) && !empty($row[3])) ? $row[3] : '';
									$fileDataArr[$n]['program_name'] = (isset($row[4]) && !empty($row[4])) ? $row[4] : '';
									
									
								}
							
							$n++;
							}
						}
					}elseif($ext == "xls" || $ext == "xlsx"){
						include('./vendor/PHPExcel.php');

						$objPHPExcel	=   new PHPExcel();
						
						$inputFileName = $csv_file;

						//  Read your Excel workbook
						try {
							$inputFileType = PHPExcel_IOFactory::identify($inputFileName);
							$objReader = PHPExcel_IOFactory::createReader($inputFileType);
							$objPHPExcel = $objReader->load($inputFileName);
						} catch(Exception $e) {
							die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
						}

						//  Get worksheet dimensions
						$sheet = $objPHPExcel->getSheet(0); 
						$highestRow = $sheet->getHighestRow(); 
						$highestColumn = 'E'; //$sheet->getHighestColumn();
						
						$fileDataArr = array();
						//  Loop through each row of the worksheet in turn
						for ($row = 1; $row <= $highestRow; $row++){ 
						
							//  Read a row of data into an array
							$rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,
															NULL,
															TRUE,
															FALSE);
															
							$rowData = (isset($rowData[0]) && !empty($rowData[0])) ? $rowData[0] : array();
							
							//  Insert row data array into your database of choice here
							if(!empty($rowData) && isset($rowData[2]) && $rowData[2] != "Email"){
								
								$fileDataArr[$row]['name'] = (isset($rowData[0]) && !empty($rowData[0])) ? $rowData[0] : '';
								$fileDataArr[$row]['phone'] = (isset($rowData[1]) && !empty($rowData[1])) ? $rowData[1] : '';
								$fileDataArr[$row]['email'] = (isset($rowData[2]) && !empty($rowData[2])) ? $rowData[2] : '';
								$fileDataArr[$row]['location_name'] = (isset($rowData[3]) && !empty($rowData[3])) ? $rowData[3] : '';
								$fileDataArr[$row]['program_name'] = (isset($rowData[4]) && !empty($rowData[4])) ? $rowData[4] : '';
							}
							
							
						}

					
					}
			
			$this->db->where("published", 1);
			$this->db->select('id');
			$main_location = $this->query_model->getBySpecific('tblcontact','main_location',1);
			
			
			
					if(!empty($fileDataArr)){
						$a = 1;
						foreach($fileDataArr as $file_data){
							
							$importDataArr = array();
							$importDataArr['name'] = (isset($file_data['name']) && !empty($file_data['name'])) ? $file_data['name'] : '';
							$importDataArr['phone'] = (isset($file_data['phone']) && !empty($file_data['phone'])) ? $file_data['phone'] : '';
							$importDataArr['email'] = (isset($file_data['email']) && !empty($file_data['email'])) ? $file_data['email'] : '';
							$importDataArr['is_imported'] = 1;
							$importDataArr['offer_type'] = NULL;
							$importDataArr['created'] = date('Y-m-d H:i:s',time() + $a);
							$importDataArr['updated_at'] = date('Y-m-d H:i:s',time() + $a);
							$importDataArr['lead_source'] = ucfirst($ext).' Import';
							$importDataArr['kanban_status_id'] = 1;
							
							$program = (isset($file_data['program_name']) && !empty($file_data['program_name'])) ? trim($file_data['program_name']) : '';
												
							$importDataArr['program_id'] = 0;
							if(!empty($program)){
								$this->db->select('id');
								$prgram_detail = $this->query_model->getbySpecific('tblprogram','program',$program); 
								 if(isset($prgram_detail[0]) && !empty($prgram_detail[0])){
									  $importDataArr['program_id'] = $prgram_detail[0]->id;
								 }
							}
							
							$school =  (isset($file_data['location_name']) && !empty($file_data['location_name'])) ? trim($file_data['location_name']) : '';
							
							$importDataArr['location_id'] = $main_location[0]->id;
							if(!empty($school)){
								$this->db->select(array('id','name'));
								$location_detail = $this->query_model->getbySpecific('tblcontact','name',$school); 
								
								 if(isset($location_detail[0]) && !empty($location_detail[0])){
									   $importDataArr['location_id'] = $location_detail[0]->id;
								 }
							}
						
						//echo '<pre>importDataArr'; print_r($importDataArr); die;
							
							$this->db->where('is_imported',1);
							$this->db->select('id');
							$existRecord = $this->query_model->getbySpecific('tblorders','email',$importDataArr['email']);
							
							if(empty($existRecord)){
								$this->query_model->insertData('tblorders', $importDataArr);
							}
							
							$a++;
						}
					}
				
				}
			}
		}
		
			
	}
	
	redirect($base_url.'admin/leads');	
}




public function export_xlsx(){
	
		//include('PHPExcel.php'); 
		include('./vendor/PHPExcel.php');
		$objPHPExcel	=   new PHPExcel();
		//echo '<pre>objPHPExcel'; print_R($objPHPExcel); die;
		$result = array('first upsell ','second up ','third upsell data ', 'fourth : ');
		$configs = "Email Opt-in, Free Trial, Paid Trial, Dojocart, Contact Us, Birthday Party / Summer Camp";

		// set table header values
		$objPHPExcel->setActiveSheetIndex(0); 
		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Country Code');
		//$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Country Name');
		$objPHPExcel->setActiveSheetIndex(0);
			$objPHPExcel->getActiveSheet()
				->setCellValue('B1', "Contact Us")
				;
			$objValidation = $objPHPExcel->getActiveSheet()->getCell('B1')->getDataValidation();
			$objValidation->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
			$objValidation->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_INFORMATION );
			$objValidation->setAllowBlank(false);
			$objValidation->setShowInputMessage(true);
			$objValidation->setShowErrorMessage(true);
			$objValidation->setShowDropDown(true);
			$objValidation->setErrorTitle('Input error');
			$objValidation->setError('Value is not in list.');
			$objValidation->setPromptTitle('Pick from list');
			$objValidation->setPrompt('Please pick a value from the drop-down list.');
			$objValidation->setFormula1('"'.$configs.'"');
			
			
		$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Capital');
		$objPHPExcel->getActiveSheet()->getStyle("A1:C1")->getFont()->setBold(true); // give bold style to cell
		$rowCount   =   2;
		foreach($result as $k => $v){
			$objPHPExcel->getActiveSheet()->getStyle('A')->getAlignment()->setWrapText(true);
			//data print from the table
			$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowCount,$v.' '.PHP_EOL.$v);
			
			

		    $objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowCount, '');
			$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowCount, $v);
			$rowCount++;

		}
		
		$time = time();
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$time.'.xlsx"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache

		//for write make a library object
		$objWriter  =   new PHPExcel_Writer_Excel2007($objPHPExcel);
		ob_end_clean();
		//Or you can also use this library object for write
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007'); 
		$objWriter->save('php://output');
}


public function create(){
	
	$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
			
			$data['title'] = "Lead";
			$data['link_type'] = "leads";
			
			$data['lead_sources'] = array('manual' => 'Manual','Phone'=>'Phone','Walk In'=>'Walk In','Bring A Friend'=>'Bring A Friend','School Event'=>'School Event','Referral'=>'Referral','Birthday Party'=>'Birthday Party','Workshop/Event'=>'Workshop/Event');
			$data['lead_types'] = array('email_opt_in'=>'Email Opt-in','free_trial'=>'Free Trial','paid_trial'=>'Paid Trial');
			
			$this->db->where('id',1);
			$data['multiLocation'] = $this->query_model->getbyTable("tblconfigcalendar");
		
		if($data['multiLocation'][0]->field_value == 1){
			$this->db->where("published", 1);
			$this->db->where("location_type", 'regular_link');
			/*if($data['multiLocation'][11]->field_value == 1){
				$this->db->where("main_location", 0);
			}*/
			$this->db->select(array('id','name'));
			$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
		}
		
			$this->db->order_by('sort_number','asc');
			$this->db->select(array('id','title','color_code'));
			$data['kanban_lead_all_status'] = $this->query_model->getbyTable("tbl_kanban_lead_status");
			
			$this->db->select(array('id','program'));
			$data['programs'] = $this->query_model->getBySpecific('tblprogram','published',1);
			
			
			$this->db->where("published", 1);
			$this->db->where("main_location", 1);
			$this->db->select(array('id','name'));
			$main_location = $this->query_model->getbyTable("tblcontact");
			
			
			if(isset($_POST['update'])):
				
				$postData = array();
				$lead_type = (isset($_POST['lead_type']) && !empty($_POST['lead_type'])) ? $_POST['lead_type']  : '';
				if($lead_type == "free_trial" || $lead_type == "paid_trial"){
					$postData['trial_id'] = (isset($_POST['trial_id']) && !empty($_POST['trial_id'])) ? $_POST['trial_id']  : NULL;
					$postData['offer_type'] = ($lead_type == "paid_trial") ? 'Paid' : 'Free';
					$postData['trans_status'] = 'Success';
					$postData['kanban_status_id'] = $this->query_model->getKanbanIntroBookedStatusId();
					
					if($lead_type == "paid_trial"){
						$postData['amount'] = (isset($_POST['amount']) && !empty($_POST['amount'])) ? number_format(str_replace(',','',$_POST['amount']),2,'.','')  : NULL;
					}
				}else{
					$postData['kanban_status_id'] = 1;
				}
				
				$postData['program_id'] = (isset($_POST['program_id']) && !empty($_POST['program_id'])) ? $_POST['program_id']  : NULL;
				$postData['location_id'] = (isset($_POST['location_id']) && !empty($_POST['location_id'])) ? $_POST['location_id']  : $main_location[0]->id;
				$postData['phone'] = (isset($_POST['phone']) && !empty($_POST['phone'])) ? $_POST['phone']  : NULL;
				$postData['email'] = (isset($_POST['email']) && !empty($_POST['email'])) ? $_POST['email']  : NULL;
				$postData['name'] = (isset($_POST['name']) && !empty($_POST['name'])) ? $_POST['name']  : NULL;
				$postData['lead_source'] = (isset($_POST['lead_source']) && !empty($_POST['lead_source'])) ? $_POST['lead_source']  : NULL;
				$postData['created'] = date('Y-m-d H:i:s');
				
				$this->query_model->insertData('tblorders',$postData);
				
				$redirect_type = (isset($_POST['redirect']) && !empty($_POST['redirect'])) ? $_POST['redirect'] : '';
				if($redirect_type == "kanban"){
					redirect("admin/visual-leads-manager");
				}else{
					redirect("admin/leads");
				}
				
				
			endif;
			
			$this->load->view("admin/lead_add", $data);
		}
		else{
			redirect("admin/login");
		}
}

public function ajax_get_trial_offers(){
	$lead_type = (isset($_POST['lead_type']) && !empty($_POST['lead_type'])) ? $_POST['lead_type'] : '';
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	
	$result['res'] = 0;
	$trial_offers_records = array();
	if($action == "trial_offer_by_type" && !empty($lead_type)){
			
		
		$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
		$isUniqueSpecialOffer = $this->query_model->isUniqueSpecialOffer();
		
		$this->db->order_by('pos', 'asc');
		$this->db->where("published", 1);
		if($isUniqueSpecialOffer == 1){
			$this->db->where("type", "trial_offer");
		}
		
		$this->db->select(array('id','name'));
		$trial_categories = $this->query_model->getbyTable("$tbl_onlinespecial_categories");
		
		if(!empty($trial_categories)){
			foreach($trial_categories as $trial_category){
				
				$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
				$this->db->order_by('pos', 'asc');
				$this->db->select(array('id','title','trial'));
				$this->db->where("display_trial", 1);
				if($lead_type == "paid_trial"){
					$this->db->where("trial", 1);
				}else{
					$this->db->where("trial", 0);
				}
				$trial_offers = $this->query_model->getBySpecific("$tblspecialoffer",'cat_id',$trial_category->id);
				
				if(!empty($trial_offers)){
					foreach($trial_offers as $trial_offer){
						$trial_offers_records[$trial_offer->id]['id'] = $trial_offer->id;
						$trial_offers_records[$trial_offer->id]['title'] = $trial_category->name.' - '.$trial_offer->title;
					}
				}
			}
			
			if(!empty($trial_offers_records)){
				$result['res'] = 1;
			}
			
		}
			
		
	}
	
	$result['trial_offers'] = $trial_offers_records;
	
	echo json_encode($result); die;
}

public function ajax_get_sorted_date(){
	$date_sort = (isset($_POST['date_sort']) && !empty($_POST['date_sort'])) ? $_POST['date_sort'] : 'last_30_days';
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	
	$data_result = array();
	$res = 0;
	if(!empty($date_sort) && $action == "get_sorted_date"){
		$res = 1;
		
		if($date_sort == "custom_range"){
			$start_date =  (isset($_POST['start_date']) && !empty($_POST['start_date'])) ? $_POST['start_date'] : '';
			$end_date =  (isset($_POST['end_date']) && !empty($_POST['end_date'])) ? $_POST['end_date'] : '';
		}else{
			$dateRanges = $this->getStartAndEndDate($date_sort);
			$start_date =  (isset($dateRanges['start_date']) && !empty($dateRanges['start_date'])) ? $dateRanges['start_date'] : '';
			$end_date =  (isset($dateRanges['end_date']) && !empty($dateRanges['end_date'])) ? $dateRanges['end_date'] : '';
		}
		
		
		$date_text = "Lead : ";
		$date_text .= (strtotime($start_date) != strtotime($end_date)) ?  date('d M Y', strtotime($start_date)).' to '.date('d M Y', strtotime($end_date)) : date('d M Y', strtotime($start_date));
		
		$data_result = compact('res','start_date','end_date','date_text');
	}else{
		$data_result = compact('res');
	}
	
	echo json_encode($data_result); exit();
}

/*public function blacklist_ips(){
	$data['user_level']=$this->session->userdata['user_level'];
	$is_logged_in = $this->session->userdata('is_logged_in');
	
	if(!empty($is_logged_in) && $is_logged_in == true){
		$data['title'] = "Blacklisted ips";
		
		$this->db->order_by('id','desc');
		$this->db->select('ip_address');
		$data['records'] = $this->query_model->getByTable('tbl_blacklist_ips');
		
		$this->load->view("admin/blacklist_ips", $data);
		
	}
}

public function save_blacklist_ip_address(){
	$data['user_level']=$this->session->userdata['user_level'];
	$is_logged_in = $this->session->userdata('is_logged_in');
	
	if(!empty($is_logged_in) && $is_logged_in == true){
		
		if(isset($_POST['update']) && !empty($_POST['update'])){
			$ip_address = (isset($_POST['ip_address']) && !empty($_POST['ip_address'])) ? $_POST['ip_address'] : '';
			
			if(!empty($ip_address)){
				$exits_record = $this->query_model->getBySpecific('tbl_blacklist_ips','ip_address',$ip_address);
				
				if(empty($exits_record)){
					$insertData = array();
					$insertData['ip_address'] = $ip_address;
					$insertData['created'] = date('Y-m-d H:i:s');
					$this->query_model->insertData('tbl_blacklist_ips',$insertData);
				}
			}
			
			redirect('admin/leads/blacklist_ips');
		}
	}else{
		redirect('admin/login');
	}
}*/

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */