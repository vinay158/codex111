<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Popup_builder extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$popup_builder_is_active = $this->custom_functions_model->popup_builder_is_active();
		
		if($popup_builder_is_active == 0){
			redirect('/admin');
		}else{
			$data['user_level']=$this->session->userdata['user_level'];
			if($data['user_level'] != 1){
				$userPermissions = $this->query_model->getUserPermission($this->session->userdata('userid'));
				if(!empty($userPermissions) && strstr($userPermissions[0]->slug, 'admin/popup-builder')){
					
				}else{
					redirect('admin/dashboard');
				}
				
			}
		}
		
		
		$this->load->model("popup_builder_model");
		
	}
	
	public function index(){
		
	$data['user_level']=$this->session->userdata['user_level'];
	$is_logged_in = $this->session->userdata('is_logged_in');

		if(!empty($is_logged_in) && $is_logged_in == true){
			$data['title'] = "Popup Builder";
			$data['link_type'] = "popup_builder";
			
			$this->db->select(array('id','title','layout_type','published'));
			$data['popup_layouts'] = $this->query_model->getBySpecific('tbl_popup_builder_layouts','layout_type','custom');
			
			$data['link_type'] = 'programs';
			
			
			
			$this->load->view("admin/popup_builder", $data);
		}else{
			redirect('admin/login');
		}
		
	}
	
	public function ajax_request(){
		
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		$records = array();
		$records['colors'] = $this->getColorPickerColorsList(); 
		if(!empty($is_logged_in) && $is_logged_in == true){
			$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
			
			if($action == "builder_layout_add_block_content"){
				$records['block_side_type'] = (isset($_POST['block_side_type']) && !empty($_POST['block_side_type'])) ? $_POST['block_side_type'] : 'left';
				$records['layout_template_type'] = (isset($_POST['layout_template_type']) && !empty($_POST['layout_template_type'])) ? $_POST['layout_template_type'] : '';
				$records['blocks'] = $this->popup_builder_model->getPopupBuilderBlockTypes();
				
				
				$this->load->view("admin/popup_builder/builder_layout_add_block_content", $records);
				
			}elseif($action == "show_layout_listing"){
				
				$this->db->order_by('id','desc');
				$this->db->select(array('id','title','layout_type','published'));
				$records['popup_layouts'] = $this->query_model->getBySpecific('tbl_popup_builder_layouts','layout_type','custom');
				
				
				$this->load->view("admin/popup_builder/builder_layout_listing", $records);
				
			}elseif($action == "layout_add_edit_form_page"){
				
				$request_type = (isset($_POST['request_type']) && !empty($_POST['request_type'])) ? $_POST['request_type'] : '';
				$layout_id = (isset($_POST['layout_id']) && !empty($_POST['layout_id'])) ? $_POST['layout_id'] : '';
				$is_setting_page = (isset($_POST['is_setting_page']) && !empty($_POST['is_setting_page'])) ? $_POST['is_setting_page'] : 0;
				$layout_detail = array();
				$layout_blocks = array();
				
				if($request_type == "edit" && !empty($layout_id)){
					
					$this->db->where('id',$layout_id);
					$layout_detail = $this->query_model->getBySpecific('tbl_popup_builder_layouts','layout_type','custom');
					$layout_detail = !empty($layout_detail) ? $layout_detail[0] : array();
					
					$this->db->order_by('sort_number','asc');
					$this->db->where('is_deleted',0);
					$layout_blocks = $this->query_model->getBySpecific('tbl_popup_builder_blocks','layout_id',$layout_id);
					
				}
				
				$records['request_type'] = $request_type;
				$records['layout_id'] = $layout_id;
				$records['layout_detail'] = $layout_detail;
				$records['layout_blocks'] = $layout_blocks;
				$records['is_setting_page'] = $is_setting_page;
				$records['link_type'] = 'popup_builder';
				
				$this->db->select('specific_pages_list');
				$this->db->where('show_on_pages','specific_pages');
				$this->db->where('id !=',$layout_id);
				$custom_layouts = $this->query_model->getBySpecific('tbl_popup_builder_layouts','layout_type','custom');
				
				$already_used_pages = array();
				$already_used_pages['/'] = '/';
				$already_used_pages['/trial-offer'] = '/trial-offer';
				if(!empty($custom_layouts)){
					foreach($custom_layouts as $custom_layout){
						$specific_pages = !empty($custom_layout->specific_pages_list) ?  json_decode($custom_layout->specific_pages_list) : '';
						if(!empty($specific_pages)){
							foreach($specific_pages as $specific_page){
								$already_used_pages[$specific_page] = $specific_page;
							}
						}
					}
				}
				
				$records['already_used_pages'] = $already_used_pages;
				
				$records['already_used_on_homepage'] = 0;
				$this->db->select('id');
				$this->db->where('show_on_pages','home');
				$this->db->where('id !=',$layout_id);
				$custom_home_layouts = $this->query_model->getBySpecific('tbl_popup_builder_layouts','layout_type','custom');
				if(!empty($custom_home_layouts)){
					$records['already_used_on_homepage'] = 1;
				}
				
				//echo '<pre>already_used_pages'; print_r($already_used_pages); die;
				$this->load->view("admin/popup_builder/builder_layout_add_edit_form_page", $records);
				
			}elseif($action == "view_layout_page"){
				
				$request_type = (isset($_POST['request_type']) && !empty($_POST['request_type'])) ? $_POST['request_type'] : '';
				$layout_id = (isset($_POST['layout_id']) && !empty($_POST['layout_id'])) ? $_POST['layout_id'] : '';
				$is_setting_page = (isset($_POST['is_setting_page']) && !empty($_POST['is_setting_page'])) ? $_POST['is_setting_page'] : 0;
				$request_action = (isset($_POST['request_action']) && !empty($_POST['request_action'])) ? $_POST['request_action'] : 0;
				$layout_detail = array();
				$layout_blocks = array();
				
				if($request_type == "edit" && !empty($layout_id)){
					
					$this->db->where('id',$layout_id);
					$layout_detail = $this->query_model->getBySpecific('tbl_popup_builder_layouts','layout_type','custom');
					$layout_detail = !empty($layout_detail) ? $layout_detail[0] : array();
					
					$this->db->order_by('sort_number','asc');
					if($request_action != "sorting"){
						$this->db->where('is_deleted',0);
					}
					$layout_blocks = $this->query_model->getBySpecific('tbl_popup_builder_blocks','layout_id',$layout_id);
					
				}
				
				$records['request_type'] = $request_type;
				$records['layout_id'] = $layout_id;
				$records['layout_detail'] = $layout_detail;
				$records['layout_blocks'] = $layout_blocks;
				$records['is_setting_page'] = $is_setting_page;
				$records['link_type'] = 'popup_builder';
				$records['request_action'] = $request_action;
				
				$this->load->view("admin/popup_builder/view_layout_page", $records);
				
			}elseif($action == "add_single_block_section"){
				
				$block_type = (isset($_POST['block_type']) && !empty($_POST['block_type'])) ? $_POST['block_type'] : '';
				$form_request_type = (isset($_POST['form_request_type']) && !empty($_POST['form_request_type'])) ? $_POST['form_request_type'] : 'add';
				$block_unique_id = (isset($_POST['block_unique_id']) && !empty($_POST['block_unique_id'])) ? $_POST['block_unique_id'] : '';
				//$layout_id = (isset($_POST['layout_id']) && !empty($_POST['layout_id'])) ? $_POST['layout_id'] : '';
				$block_detail = array();
				
				$records['block_type'] = $block_type;
				$records['unique_id'] = (!empty($block_unique_id) && $form_request_type == "edit") ? $block_unique_id : uniqid().time();
				$records['form_request_type'] = $form_request_type;
				$records['is_duplicate'] = (isset($_POST['is_duplicate']) && !empty($_POST['is_duplicate'])) ? $_POST['is_duplicate'] : 0;
				$records['is_hidden_block'] = (isset($_POST['is_hidden_block']) && !empty($_POST['is_hidden_block'])) ? $_POST['is_hidden_block'] : 0;
				$records['layout_template_type'] = (isset($_POST['layout_template_type']) && !empty($_POST['layout_template_type'])) ? $_POST['layout_template_type'] : '';
				$records['block_side_type'] = (isset($_POST['block_side_type']) && !empty($_POST['block_side_type'])) ? $_POST['block_side_type'] : '';
				
				if(!empty($block_unique_id) && $form_request_type == "edit"){
					//$this->db->order_by('sort_number','asc');
					$block_detail = $this->query_model->getBySpecific('tbl_popup_builder_blocks','block_unique_id',$block_unique_id);
					$block_detail = !empty($block_detail) ? $block_detail[0] : array();
					
					
					$records['block_side_type'] = (isset($block_detail->block_side_type) && !empty($block_detail->block_side_type)) ? $block_detail->block_side_type : 'left';
				}
				$records['block_detail'] = $block_detail;
				
				if($block_type == "heading"){
					$this->load->view("admin/popup_builder/block_tools/block_heading", $records);
				}elseif($block_type == "text"){
					$this->load->view("admin/popup_builder/block_tools/block_text", $records);
				}elseif($block_type == "spacing"){
					$this->load->view("admin/popup_builder/block_tools/block_spacing", $records);
				}elseif($block_type == "separator"){
					$this->load->view("admin/popup_builder/block_tools/block_separator", $records);
				}elseif($block_type == "link"){
					$this->load->view("admin/popup_builder/block_tools/block_link", $records);
				}elseif($block_type == "image"){
					$this->load->view("admin/popup_builder/block_tools/block_image", $records);
				}elseif($block_type == "video"){
					$this->load->view("admin/popup_builder/block_tools/block_video", $records);
				}elseif($block_type == "button"){
					$this->load->view("admin/popup_builder/block_tools/block_button", $records);
				}
				
				
			}elseif($action == "update_layout_status"){
				
				$layout_id = (isset($_POST['layout_id']) && !empty($_POST['layout_id'])) ? $_POST['layout_id'] : '';
				$layout_status = (isset($_POST['is_layout_published']) && !empty($_POST['is_layout_published'])) ? $_POST['is_layout_published'] : 0;
				
				if(!empty($layout_id)){
					
					/*$updateLayoutStatusData = array();
					$updateLayoutStatusData['published'] = 0;
					$this->query_model->updateData('tbl_popup_builder_layouts','published', 1, $updateLayoutStatusData);*/
					
					$updateLayoutData = array();
					$updateLayoutData['published'] = $layout_status;
					$updateLayoutData['updated'] = date('Y-m-d H:i:s');
					
					$this->query_model->update('tbl_popup_builder_layouts', $layout_id, $updateLayoutData);
				}
			}elseif($action == "get_video_iframe_url"){
				$video_result = array();
				$video_result['res'] = 0;
				
				$video_url = (isset($_POST['video_url']) && !empty($_POST['video_url'])) ? $_POST['video_url'] : '';
				$video_autoplay = (isset($_POST['video_autoplay']) && !empty($_POST['video_autoplay'])) ? $_POST['video_autoplay'] : '';
				if(!empty($video_url)){
					$video_url = $this->popup_builder_model->get_block_video_url($video_url,$video_autoplay); 
					$video_result['res'] = 1;
					$video_result['video_iframe_url'] = $video_url;
				}
				
				echo json_encode($video_result); die;
				
			}elseif($action == "preview_single_block_section"){
				
				
				//$form_request_type = (isset($_POST['form_request_type']) && !empty($_POST['form_request_type'])) ? $_POST['form_request_type'] : 'add';
				$block_type = (isset($_POST['block_type']) && !empty($_POST['block_type'])) ? $_POST['block_type'] : '';
				$block_unique_id = (isset($_POST['block_unique_id']) && !empty($_POST['block_unique_id'])) ? $_POST['block_unique_id'] : '';
				$layout_id = (isset($_POST['form_layout_id']) && !empty($_POST['form_layout_id'])) ? $_POST['form_layout_id'] : '';
				
				
				$records['block_type'] = $block_type;
				$records['block_unique_id'] = $block_unique_id;
				//$records['form_request_type'] = $form_request_type;
				$records['is_duplicate'] = (isset($_POST['is_duplicate']) && !empty($_POST['is_duplicate'])) ? $_POST['is_duplicate'] : 0;
				$records['layout_style'] = "";
				$records['layout_spacing'] = "20px";
				$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');
				$records['is_mobile_and_tablet'] = $is_mobile_and_tablet;
				if($records['is_duplicate'] == 1){
					$block = $this->query_model->getBySpecific('tbl_popup_builder_blocks','block_unique_id',$block_unique_id);
					
					if(!empty($block)){
						$block = $block[0];
						
						$this->db->select(array('id','title','layout_spacing','layout'));
						$layout_detail = $this->query_model->getBySpecific('tbl_popup_builder_layouts','id',$block->layout_id);
						
						$block_type = $block->block_type;
									
						$records['block_detail'] = $block;
						$records['block_unique_id'] = $block->block_unique_id;
						$records['is_block_hide'] = $block->is_block_hide;
						$records['block_type'] = $block_type;
						$records['block_order_number'] = 100;
						$records['layout_style'] = isset($layout_detail[0]->layout) ? $layout_detail[0]->layout : '';
						$records['layout_spacing'] = (isset($layout_detail[0]->layout_spacing) && !empty($layout_detail[0]->layout_spacing)) ? $this->popup_builder_model->get_block_size_with_prefix($layout_detail[0]->layout_spacing) : $records['layout_spacing'];
					}
					
				}else{
					$this->db->select(array('id','title','layout_spacing','layout'));
					$layout_detail = $this->query_model->getBySpecific('tbl_popup_builder_layouts','id',$layout_id);
					
					$records['layout_style'] = isset($layout_detail[0]->layout) ? $layout_detail[0]->layout : '';
					$records['layout_spacing'] = (isset($layout_detail[0]->layout_spacing) && !empty($layout_detail[0]->layout_spacing)) ? $this->popup_builder_model->get_block_size_with_prefix($layout_detail[0]->layout_spacing) : $records['layout_spacing'];
				}
				
				
				if($block_type == "heading"){
					$this->load->view("admin/popup_builder/block_views/block_view_heading", $records);
				}elseif($block_type == "text"){
					$this->load->view("admin/popup_builder/block_views/block_view_text", $records);
				}elseif($block_type == "spacing"){
					$this->load->view("admin/popup_builder/block_views/block_view_spacing", $records);
				}elseif($block_type == "separator"){
					$this->load->view("admin/popup_builder/block_views/block_view_separator", $records);
				}elseif($block_type == "link"){
					$this->load->view("admin/popup_builder/block_views/block_view_link", $records);
				}elseif($block_type == "image"){
					$this->load->view("admin/popup_builder/block_views/block_view_image", $records);
				}elseif($block_type == "video"){
					$this->load->view("admin/popup_builder/block_views/block_view_video", $records);
				}elseif($block_type == "button"){
					$this->load->view("admin/popup_builder/block_views/block_view_button", $records);
				}
				
				
			}elseif($action == "sort_layout_blocks"){
				
				$form_layout_id = (isset($_POST['form_layout_id']) && !empty($_POST['form_layout_id'])) ? $_POST['form_layout_id'] : '';
				$serial = (isset($_POST['serial']) && !empty($_POST['serial'])) ? explode('&',$_POST['serial']) : '';
				
				if(!empty($form_layout_id) && !empty($serial)){
					$block_ids = array();
					foreach($serial as $sort){
						$sort_number = str_replace(array('menu[]=','mod[]='),array('',''),$sort);
						if($sort_number != "type"){
							$block_ids[] = $sort_number;
						}
					}
					//echo '<pre>block_ids'; print_r($block_ids); die;
					if(!empty($block_ids)){
						foreach($block_ids as $key => $block_id){
							
							$updateBlockData = array();
							$updateBlockData['sort_number'] = $key;
							
							$this->query_model->updateData('tbl_popup_builder_blocks','block_unique_id', $block_id, $updateBlockData);
						}
						
					}
				}
				
			}elseif($action == "select_addnew_layout"){
				$records = array();
				
				$this->db->order_by('sort_number','asc');
				$this->db->select(array('id','title','layout_type','layout_img','layout'));
				$records['layouts'] = $this->query_model->getBySpecific('tbl_popup_builder_layouts','layout_type','default');
				
				$this->load->view("admin/popup_builder/select_layouts", $records);
			
			}elseif($action == "layout_duplicate_form"){
				
				$records = array();
				
				$records['layout_id'] = (isset($_POST['layout_id']) && !empty($_POST['layout_id'])) ? $_POST['layout_id'] : '';
				
				$this->load->view("admin/popup_builder/layout_duplicate_form", $records);
				
			}
			
		}
	}

public function ajax_save_layout_single_block_data(){
	
	$data['user_level']=$this->session->userdata['user_level'];
	$is_logged_in = $this->session->userdata('is_logged_in');
	$records = array();
	$records['res'] = 0;
	if(!empty($is_logged_in) && $is_logged_in == true){
		
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		
		if($action == "save_single_block_data"){
			
			if(isset($_POST['form_data']) && !empty($_POST['form_data'])){
				
				parse_str($_POST['form_data'], $form_data);
				//echo '<pre>form_data'; print_R($form_data); die;
				$block_unique_id = (isset($form_data['block_unique_id']) && !empty($form_data['block_unique_id'])) ? $form_data['block_unique_id'] : '';
				$is_duplicate = (isset($form_data['is_duplicate']) && !empty($form_data['is_duplicate'])) ? $form_data['is_duplicate'] : 0;
				$is_hidden_block = (isset($form_data['is_hidden_block']) && !empty($form_data['is_hidden_block'])) ? $form_data['is_hidden_block'] : 0;
				$selected_block_type = (isset($form_data['block_type']) && !empty($form_data['block_type'])) ? $form_data['block_type'] : '';
				$form_request_type = (isset($form_data['form_request_type']) && !empty($form_data['form_request_type'])) ? $form_data['form_request_type'] : 'add';
				$form_layout_id = (isset($_POST['form_layout_id']) && !empty($_POST['form_layout_id'])) ? $_POST['form_layout_id'] : '';
				$block_side_type = (isset($form_data['block_side_type']) && !empty($form_data['block_side_type'])) ? $form_data['block_side_type'] : 'left';
				$layout_template_type = (isset($form_data['layout_template_type']) && !empty($form_data['layout_template_type'])) ? $form_data['layout_template_type'] : '';
				
				if(!empty($block_unique_id) && !empty($selected_block_type)){
					
					$block_type_record = $this->popup_builder_model->getPopupBuilderBlockTypes($selected_block_type);
					$block_name = !empty($block_type_record) ? $block_type_record['label'] : 'N/A';
					$block_value = "";
					if($selected_block_type == "heading"){
						
						$block_value = (isset($form_data['block_data'][$block_unique_id]['title'])) ? substr($form_data['block_data'][$block_unique_id]['title'], 0, 25).'...' : '';
					
					}elseif($selected_block_type == "text"){
						
						$form_data['block_data'][$block_unique_id]['text'] = (isset($_POST['editor_text']) && !empty($_POST['editor_text'])) ? $_POST['editor_text'] : $form_data['block_data'][$block_unique_id]['text'];
						$block_value = (isset($form_data['block_data'][$block_unique_id]['text'])) ? substr(strip_tags($form_data['block_data'][$block_unique_id]['text']), 0, 25).'...' : '';
					
					}elseif($selected_block_type == "spacing"){
						
						$block_value = (isset($form_data['block_data'][$block_unique_id]['size'])) ? $this->popup_builder_model->addPrefixWithRangeValue($form_data['block_data'][$block_unique_id]['size']) : '';
					
					}elseif($selected_block_type == "separator"){
						
						$block_value = (isset($form_data['block_data'][$block_unique_id]['spacing'])) ? $this->popup_builder_model->addPrefixWithRangeValue($form_data['block_data'][$block_unique_id]['spacing']) : '';
					
					}elseif($selected_block_type == "link"){
						
						$block_value = (isset($form_data['block_data'][$block_unique_id]['text'])) ? $form_data['block_data'][$block_unique_id]['text'] : '';
					}elseif($selected_block_type == "image"){
						
						$block_value = (isset($form_data['block_data'][$block_unique_id]['image_name'])) ? substr($form_data['block_data'][$block_unique_id]['image_name'], 0, 25).'...' : '';
					}elseif($selected_block_type == "video"){
						$block_value = (isset($form_data['block_data'][$block_unique_id]['video_url'])) ? substr($form_data['block_data'][$block_unique_id]['video_url'], 0, 25).'...' : '';
					}elseif($selected_block_type == "button"){
						$block_value = (isset($form_data['block_data'][$block_unique_id]['text'])) ? $form_data['block_data'][$block_unique_id]['text'] : '';
					}
					//echo $block_value; 
					$records['res'] = 1;
					$records['form_request_type'] = $form_request_type;
					$records['block_name'] = $block_name;
					$records['block_type'] = $selected_block_type;
					$records['block_show_value'] = $block_value;
					$records['block_type_detail'] = $block_type_record;
					$records['block_unique_id'] = $block_unique_id;
					$records['is_duplicate'] = $is_duplicate;
					$records['is_hidden_block'] = $is_hidden_block;
					$records['block_side_type'] = $block_side_type;
					$records['layout_template_type'] = $layout_template_type;
					$records['block_form_data'] = isset($form_data['block_data'][$block_unique_id]) ? json_encode($form_data['block_data'][$block_unique_id]) : '';
					//echo '<pre>records'; print_R($records); die;
					if($form_request_type == "edit" && !empty($block_unique_id)){
						$updateBlockData = array();
						//$updateBlockData['block_data'] = $records['block_form_data'];
						$updateBlockData['temp_block_data'] = $records['block_form_data'];
						$updateBlockData['block_side_type'] = $block_side_type;
						//$updateBlockData['is_deleted'] = 1;
						$this->query_model->updateData('tbl_popup_builder_blocks','block_unique_id', $block_unique_id, $updateBlockData);
					}elseif($form_request_type == "add" && !empty($block_unique_id) && !empty($form_layout_id)){
						
						$this->db->select(array('id','sort_number'));
						$this->db->order_by('sort_number','desc');
						$this->db->limit(1);
						$last_sort_number = $this->query_model->getBySpecific('tbl_popup_builder_blocks','layout_id',$form_layout_id);
						
						$new_sort_number = !empty($last_sort_number) ? $last_sort_number[0]->sort_number + 1 : 0;
						
						$insertBlockData = array();
						$insertBlockData['layout_id'] = $form_layout_id;
						$insertBlockData['block_unique_id'] = $block_unique_id;
						$insertBlockData['block_type'] = $selected_block_type;
						$insertBlockData['block_data'] = $records['block_form_data'];
						$insertBlockData['temp_block_data'] = $records['block_form_data'];
						$insertBlockData['sort_number'] = $new_sort_number;
						$insertBlockData['block_side_type'] = $block_side_type;
						$insertBlockData['is_block_hide'] = 0;
						$insertBlockData['is_deleted'] = 1;
						
						$this->query_model->insertData('tbl_popup_builder_blocks',$insertBlockData);
					}
					
				}
				
			}
			
			$this->load->view("admin/popup_builder/block_listing_single_block", $records);
			
		}
	}
}

public function ajax_save_layout(){
	
	$data['user_level']=$this->session->userdata['user_level'];
	$is_logged_in = $this->session->userdata('is_logged_in');
	$records = array();
	$records['res'] = 0;
	if(!empty($is_logged_in) && $is_logged_in == true){
		
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		
		if($action == "save_layout"){
			
			if(isset($_POST['form_data']) && !empty($_POST['form_data'])){
				parse_str($_POST['form_data'], $form_data);
				//echo '<pre>specific_pages_list'; print_r($form_data); die;
				
				$popup_title = (isset($form_data['layout_title']) && !empty($form_data['layout_title'])) ? $form_data['layout_title'] : '';
				$popup_block_data = (isset($form_data['block_form_data']) && !empty($form_data['block_form_data'])) ? $form_data['block_form_data'] : '';
				$layout_form_request_type = (isset($form_data['layout_form_request_type']) && !empty($form_data['layout_form_request_type'])) ? $form_data['layout_form_request_type'] : 'add';
				$layout_id = (isset($form_data['layout_id']) && !empty($form_data['layout_id'])) ? $form_data['layout_id'] : '';
				$layout_bg_color = (isset($form_data['layout_bg_color']) && !empty($form_data['layout_bg_color'])) ? $form_data['layout_bg_color'] : '#ffffff';
				$layout_bg_image = (isset($form_data['layout_bg_image']) && !empty($form_data['layout_bg_image'])) ? $form_data['layout_bg_image'] : '';
				$layout_bg_image_or_color = (isset($form_data['layout_bg_image_or_color']) && !empty($form_data['layout_bg_image_or_color'])) ? $form_data['layout_bg_image_or_color'] : 'bg_color';
				$layout_bg_overlay = (isset($form_data['layout_bg_overlay']) && !empty($form_data['layout_bg_overlay'])) ? $form_data['layout_bg_overlay'] : '#ffffff00';
				
				$frequency = (isset($form_data['frequency']) && !empty($form_data['frequency'])) ? $form_data['frequency'] : 'show_every_time';
				$trigger_on_page_load = (isset($form_data['trigger_on_page_load']) && !empty($form_data['trigger_on_page_load'])) ? $form_data['trigger_on_page_load'] : 0;
				$trigger_time_on_page = (isset($form_data['trigger_time_on_page']) && !empty($form_data['trigger_time_on_page'])) ? $form_data['trigger_time_on_page'] : 0;
				$time_on_page_duration = (isset($form_data['time_on_page_duration']) && !empty($form_data['time_on_page_duration'])) ? $form_data['time_on_page_duration'] : 0;
				$show_on_pages = (isset($form_data['show_on_pages']) && !empty($form_data['show_on_pages'])) ? $form_data['show_on_pages'] : 'all_pages';
				$specific_pages_list = (isset($form_data['specific_pages_list']) && !empty($form_data['specific_pages_list']) && $show_on_pages == "specific_pages") ? json_encode($form_data['specific_pages_list']) : '';
				
				$layout_text_alignment = (isset($form_data['layout_text_alignment']) && !empty($form_data['layout_text_alignment'])) ? $form_data['layout_text_alignment'] : 'center';
				$layout_width = (isset($form_data['layout_width']) && !empty($form_data['layout_width'])) ? $form_data['layout_width'] : 0;
				$layout_padding = (isset($form_data['layout_padding']) && !empty($form_data['layout_padding'])) ? $form_data['layout_padding'] : 0;
				$layout_mobile_padding = (isset($form_data['layout_mobile_padding']) && !empty($form_data['layout_mobile_padding'])) ? $form_data['layout_mobile_padding'] : 0;
				$layout_spacing = (isset($form_data['layout_spacing']) && !empty($form_data['layout_spacing'])) ? $form_data['layout_spacing'] : 0;
				$layout_window_spacing = (isset($form_data['layout_window_spacing']) && !empty($form_data['layout_window_spacing'])) ? $form_data['layout_window_spacing'] : 10;
				$layout_border_radius = (isset($form_data['layout_border_radius']) && !empty($form_data['layout_border_radius'])) ? $form_data['layout_border_radius'] : 0;
				$layout_mobile_spacing = (isset($form_data['layout_mobile_spacing']) && !empty($form_data['layout_mobile_spacing'])) ? $form_data['layout_mobile_spacing'] : 0;
				//echo $layout_width.'==>'.$layout_padding.'==>'.$layout_spacing; die;
				if(!empty($popup_title) && !empty($popup_block_data)){
					
					if($layout_form_request_type == "add"){
						
						$insertLayoutData = array();
						$insertLayoutData['title'] = $popup_title;
						$insertLayoutData['layout_bg_color'] = $layout_bg_color;
						$insertLayoutData['layout_bg_image'] = $layout_bg_image;
						$insertLayoutData['layout_bg_overlay'] = $layout_bg_overlay;
						$insertLayoutData['layout_bg_image_or_color'] = $layout_bg_image_or_color;
						$insertLayoutData['frequency'] = $frequency;
						$insertLayoutData['trigger_on_page_load'] = $trigger_on_page_load;
						$insertLayoutData['trigger_time_on_page'] = $trigger_time_on_page;
						$insertLayoutData['time_on_page_duration'] = $time_on_page_duration;
						$insertLayoutData['show_on_pages'] = $show_on_pages;
						$insertLayoutData['specific_pages_list'] = $specific_pages_list;
						$insertLayoutData['layout_text_alignment'] = $layout_text_alignment;
						$insertLayoutData['layout_width'] = $layout_width;
						$insertLayoutData['layout_padding'] = $layout_padding;
						$insertLayoutData['layout_mobile_padding'] = $layout_mobile_padding;
						$insertLayoutData['layout_spacing'] = $layout_spacing;
						$insertLayoutData['layout_window_spacing'] = $layout_window_spacing;
						$insertLayoutData['layout_border_radius'] = $layout_border_radius;
						$insertLayoutData['layout_mobile_spacing'] = $layout_mobile_spacing;
						$insertLayoutData['published'] = 0;
						$insertLayoutData['layout_type'] = 'custom';
						$insertLayoutData['created'] = date('Y-m-d H:i:s');
						$insertLayoutData['updated'] = date('Y-m-d H:i:s');
						
						$this->query_model->insertData('tbl_popup_builder_layouts', $insertLayoutData);
						
						$layout_id = $this->db->insert_id();
						
					}elseif($layout_form_request_type == "edit" && !empty($layout_id)){
						
						$updateLayoutData = array();
						$updateLayoutData['title'] = $popup_title;
						$updateLayoutData['layout_bg_color'] = $layout_bg_color;
						$updateLayoutData['layout_bg_image'] = $layout_bg_image;
						$updateLayoutData['layout_bg_overlay'] = $layout_bg_overlay;
						$updateLayoutData['layout_bg_image_or_color'] = $layout_bg_image_or_color;
						$updateLayoutData['frequency'] = $frequency;
						$updateLayoutData['trigger_on_page_load'] = $trigger_on_page_load;
						$updateLayoutData['trigger_time_on_page'] = $trigger_time_on_page;
						$updateLayoutData['time_on_page_duration'] = $time_on_page_duration;
						$updateLayoutData['show_on_pages'] = $show_on_pages;
						$updateLayoutData['specific_pages_list'] = $specific_pages_list;
						$updateLayoutData['layout_text_alignment'] = $layout_text_alignment;
						$updateLayoutData['layout_width'] = $layout_width;
						$updateLayoutData['layout_padding'] = $layout_padding;
						$updateLayoutData['layout_mobile_padding'] = $layout_mobile_padding;
						$updateLayoutData['layout_spacing'] = $layout_spacing;
						$updateLayoutData['layout_window_spacing'] = $layout_window_spacing;
						$updateLayoutData['layout_border_radius'] = $layout_border_radius;
						$updateLayoutData['layout_mobile_spacing'] = $layout_mobile_spacing;
						$updateLayoutData['updated'] = date('Y-m-d H:i:s');
						//echo '<prE>updateLayoutData'; print_r($updateLayoutData); die;
						$this->query_model->update('tbl_popup_builder_layouts', $layout_id, $updateLayoutData);
					}
					
					$block_ids = array();
					foreach($popup_block_data as $block_unique_id => $block_data){
						$block_ids[$block_unique_id] = "'" .$block_unique_id. "'";;
					}
					$block_ids = !empty($block_ids) ? implode(',',$block_ids) : '';
					if(!empty($block_ids)){
						$this->db->query("DELETE FROM `tbl_popup_builder_blocks` WHERE `layout_id` = $layout_id and `block_unique_id` NOT IN ($block_ids)");
					}else{
						$this->db->query("DELETE FROM `tbl_popup_builder_blocks` WHERE `layout_id` = $layout_id");
					}
					
					
					$i = 0;
					foreach($popup_block_data as $block_unique_id => $block_data){
						
						$this->db->select('id');
						$block_exits = $this->query_model->getBySpecific('tbl_popup_builder_blocks','block_unique_id',$block_unique_id);
						
						
						$blockData = array();
						$blockData['block_data'] = $block_data['data'];
						$blockData['sort_number'] = $i;
						$blockData['is_block_hide'] = (isset($block_data['is_block_hidden']) && !empty($block_data['is_block_hidden'])) ? $block_data['is_block_hidden'] : 0;
						$blockData['is_deleted'] = 0;
						
						if(empty($block_exits)){
							$blockData['layout_id'] = $layout_id;
							$blockData['block_unique_id'] = $block_unique_id;
							$blockData['block_type'] = $block_data['block_type'];
						}
						
						if(!empty($block_exits)){
							$this->query_model->update('tbl_popup_builder_blocks', $block_exits[0]->id, $blockData);
						}else{
							$this->query_model->insertData('tbl_popup_builder_blocks', $blockData);
						}
						
						
						$i++;
					}
					
					$records['res'] = 1;
					$records['layout_id'] = $layout_id;
					
					echo json_encode($records); exit();
				}
				
				
			}
		}
	}
}


public function ajax_duplicate_record(){
	$data['user_level']=$this->session->userdata['user_level'];
	$is_logged_in = $this->session->userdata('is_logged_in');
	$records = array();
	$records['res'] = 0;
	if(!empty($is_logged_in) && $is_logged_in == true){
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		
		if($action == "block_duplicate"){
			
			$block_unique_id = (isset($_POST['block_unique_id']) && !empty($_POST['block_unique_id'])) ? $_POST['block_unique_id'] : '';
			
			//$this->db->select('id');
			$block_record = $this->query_model->getBySpecific('tbl_popup_builder_blocks','block_unique_id',$block_unique_id);
			
			if(!empty($block_record)){
				
				$blockDataArr = array();
				unset($block_record[0]->id);
				
				$block_unique_id = uniqid().time();
				
				foreach($block_record[0] as $key => $value){
					if($key == "id"){
						unset($key);
					}elseif($key == "block_unique_id"){
						$blockDataArr[$key] = $block_unique_id;
					}elseif($key == "is_deleted"){
						$blockDataArr[$key] = 1;
					}else{
						$blockDataArr[$key] = $value;
					}
				}
				//echo '<pre>block_record'; print_r($block_record); die;
				$this->query_model->insertData('tbl_popup_builder_blocks', $blockDataArr);
				
				$records['res'] = 1;
				$records['block_unique_id'] = $block_unique_id;
				$records['block_type'] = $block_record[0]->block_type;
			}
			
		}elseif($action == "layout_duplicate"){
			
			$layout_id = (isset($_POST['layout_id']) && !empty($_POST['layout_id'])) ? $_POST['layout_id'] : '';
			$layout_title = (isset($_POST['layout_title']) && !empty($_POST['layout_title'])) ? $_POST['layout_title'] : '';
			//$is_new_layout = (isset($_POST['is_new_layout']) && !empty($_POST['is_new_layout'])) ? $_POST['is_new_layout'] : 0;
			
			//$this->db->select('id');
			$layout_record = $this->query_model->getBySpecific('tbl_popup_builder_layouts','id',$layout_id);
			
			if(!empty($layout_record)){
				$layoutArr = array();
				unset($layout_record[0]->id);
				
				foreach($layout_record[0] as $key => $value){
					if($key == "title"){
						$layoutArr[$key] = !empty($layout_title) ? $layout_title : $value.' - Duplicate';
					}elseif($key == "published"){
						$layoutArr[$key] = 0;
					}elseif($key == "layout_type"){
						$layoutArr[$key] = 'custom';
					}elseif($key == "created"){
						$layoutArr[$key] = date('Y-m-d H:i:s');
					}elseif($key == "updated"){
						$layoutArr[$key] = date('Y-m-d H:i:s');
					}else{
						$layoutArr[$key] = $value;
					}
				}
				
				
				$this->query_model->insertData('tbl_popup_builder_layouts', $layoutArr);
				$duplicate_layout_id = $this->db->insert_id();
				$records['duplicate_layout_id'] = $duplicate_layout_id;
				
				$tables = array('tbl_popup_builder_blocks');
				foreach($tables as $table_name){
					$block_records = $this->query_model->getbySpecific($table_name,'layout_id', $layout_id);
					
					if(!empty($block_records)){
							foreach($block_records as $block_record){
								$dataArr = array();
								$a = 1;	
								foreach($block_record as $key => $val){
									if($key == "id"){
										unset($key);
									}elseif($key == "layout_id"){
										$dataArr[$key] = $duplicate_layout_id;
									}elseif($key == "block_unique_id"){
										$dataArr[$key] = uniqid().(time() + $a);
									}else{
										$dataArr[$key] = $val;
									}
								$a++;
								}
								
								$this->query_model->insertData($table_name, $dataArr);
							}
							
						}
						
				}
				
				$records['res'] = 1;
			}
		}
	}
	
	echo json_encode($records); exit();
}

public function ajax_save_image_request(){
	
		
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		
		$response = array();
		$response['res'] = 0;
		if(!empty($action)){
			
				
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
					
					$folder_path = 'upload/popup_builder/';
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
		
		echo json_encode($response); die;
}


public function ajax_delete_request(){
	
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		$records = array();
		$records['res'] = 0;
		if(!empty($is_logged_in) && $is_logged_in == true){
			$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
			
			if($action == "delete_layout"){
				$layout_id = (isset($_POST['layout_id']) && !empty($_POST['layout_id'])) ? $_POST['layout_id'] : '';
				
				$this->db->where('id', $layout_id);
				if($this->db->delete('tbl_popup_builder_layouts'))
				{
					$this->db->where('layout_id', $layout_id);
					$this->db->delete('tbl_popup_builder_blocks');
				}
				
				$records['res'] = 1;
			}elseif($action == "delete_block"){
				$block_unique_id = (isset($_POST['block_unique_id']) && !empty($_POST['block_unique_id'])) ? $_POST['block_unique_id'] : '';
				if(!empty($block_unique_id)){
					
					/*$this->db->select(array('block_type','block_data'));
					$block_detail = $this->query_model->getBySpecific('tbl_popup_builder_blocks','block_unique_id',$block_unique_id);
					
					if(!empty($block_detail)){
						if($block_detail[0]->block_type == "image"){
							$block_data = !empty($block_detail[0]->block_data) ? json_decode($block_detail[0]->block_data,true) : '';
							$image_name = (isset($block_data['image_name']) && !empty($block_data['image_name'])) ? $block_data['image_name'] : '';
							if(!empty($image_name)){
								$this->unlink_block_image($image_name);
							}
						}
					}*/
					
					/*$this->db->where('block_unique_id', $block_unique_id);
					$this->db->delete('tbl_popup_builder_blocks');*/
					
					$updateBlockData = array();
					$updateBlockData['is_deleted'] = 1;
					$updateBlockData['is_block_deleted'] = 1;
					$this->query_model->updateData('tbl_popup_builder_blocks','block_unique_id', $block_unique_id, $updateBlockData);
					
				}
			}
			
			echo json_encode($records); die();
		}
}



public function ajax_delete_image_request(){
	
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		$records = array();
		$records['res'] = 0;
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$file_name = (isset($_POST['file_name']) && !empty($_POST['file_name'])) ? $_POST['file_name'] : '';
			$field_name = (isset($_POST['field_name']) && !empty($_POST['field_name'])) ? $_POST['field_name'] : '';
				
				$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
			
				if($action == "delete_layout_bg_image"){
					
					$layout_id = (isset($_POST['layout_id']) && !empty($_POST['layout_id'])) ? $_POST['layout_id'] : '';
					
					if($layout_id > 0 && !empty($file_name)){
						
						$this->db->select('id');
						$record_exit = $this->query_model->getbySpecific('tbl_popup_builder_layouts', 'id', $layout_id);
						
						
						if(!empty($record_exit)){
							$layoutData = array();
							$layoutData[$field_name] = "";
							
							$this->query_model->update('tbl_popup_builder_layouts', $record_exit[0]->id, $layoutData);
							
							/*$dir=pathinfo(BASEPATH);
							$main_img=$dir['dirname'].'/upload/popup_builder/'.$file_name;
							if(file_exists($main_img)){
								unlink($main_img);
							}
							
							
							$thumb_img=$dir['dirname'].'/upload/popup_builder/thumb/'.$file_name;	
							if(file_exists($thumb_img)){
								unlink($thumb_img);
							}*/
							
							
						}
						$records['res'] = 1;
					}
					
				}elseif($action == "delete_block_image"){
					$block_unique_id = (isset($_POST['block_unique_id']) && !empty($_POST['block_unique_id'])) ? $_POST['block_unique_id'] : '';
					
					if($block_unique_id > 0 && !empty($file_name)){
						
						$this->db->select(array('id','block_data'));
						$this->db->where('block_type','image');
						$record_exit = $this->query_model->getbySpecific('tbl_popup_builder_blocks', 'block_unique_id', $block_unique_id);
						
						if(!empty($record_exit)){
							
							if(!empty($record_exit[0]->block_data)){
								$block_data = json_decode($record_exit[0]->block_data,true);
								
								$block_data['image_name'] = "";
								
								$updateBlockData = array();
								$updateBlockData['block_data'] = json_encode($block_data);
								
								$this->query_model->update('tbl_popup_builder_blocks', $record_exit[0]->id, $updateBlockData);
								
								$records['res'] = 1;
							}
						}
					}
					
				}
			
			echo json_encode($records); die();
		}
}


public function getColorPickerColorsList(){
	$colors = array(
				'#FFFFFF',
				'#C0C0C0',
				'#808080',
				'#000000',
				'#FF0000',
				'#800000',
				'#FFFF00',
				'#800000',
				'#00FF00',
				'#008000',
				'#00FFFF',
				'#008080',
				'#0000FF',
				'#000080',
				'#FF00FF',
				'#800080',
				
				'#264653',
				'#2a9d8f',
				'#e9c46a',
				'#f4a261',
				'#e76f51',
				'#d62828',
				'#023e8a',
				'#0077b6',
				'#b71141',
				//'#fbb401',
				'#ffc700',
				'#ff4a26',
			);
			
	return $colors;
}

public function unlink_block_image($image_name = ""){
	
	if(!empty($image_name)){
		
		$dir=pathinfo(BASEPATH);
		$main_img=$dir['dirname'].'/upload/popup_builder/'.$image_name;
		if(file_exists($main_img)){
			unlink($main_img);
		}
		
		
		$thumb_img=$dir['dirname'].'/upload/popup_builder/thumb/'.$image_name;	
		if(file_exists($thumb_img)){
			unlink($thumb_img);
		}
	}
	
}
	
}