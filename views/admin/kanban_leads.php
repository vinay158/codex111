<?php $this->load->view("admin/include/header"); 

$is_kanban_lead_page =  $this->query_model->is_kanban_lead_page();

?>
<style>
.custom_footer{display:none}
.az-content-body-left{padding:0px !important}
</style>

    <div class="az-content-body-left advanced_page custom_full_page kanban_leads_page">


      <div class="az-content-body kanban-page mg-t-60">
	  
       <div style="width:100%">
	   <section class="greybg  <?php echo ($is_kanban_lead_page == 1) ? 'kanban-greybg' : ''; ?>" style="<?php echo ($_SERVER['HTTP_HOST'] == "localhost") ? 'margin-top: 46px;top:60px' : 'margin-top: 46px;top:60px'; ?>">
			<div class="<?php echo ($multiLocation[0]->field_value == 1) ? 'col-md-12 col-lg-12 col-xl-12' : 'col-md-8 col-lg-8 col-xl-8'; ?> mg-b-20 kanban_lead_header_area" style="text-align: center;">
				<div class="<?php echo ($multiLocation[0]->field_value == 1) ? "col-md-4 col-lg-4 col-xl-4 mg-b-20 float-left " : ''; ?> month-dropdown" style="text-align: <?php echo ($multiLocation[0]->field_value == 1) ? "right" : 'center'; ?>;<?php echo ($multiLocation[0]->field_value == 0) ? "width:100%" : ''; ?>;">
					<div class="dropdown">
						<button class="btn btn-secondary-outline dropdown-toggle month-button" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						 <?php echo isset($dateRanges['sorting_list'][$date_sort]) ? $dateRanges['sorting_list'][$date_sort] : ''; ?>
						</button>
						<div class="dropdown-menu tx-13">
						  <h6 class="dropdown-header tx-uppercase tx-11 tx-bold tx-inverse tx-spacing-1"><?php echo isset($dateRanges['sorting_list'][$date_sort]) ? $dateRanges['sorting_list'][$date_sort] : ''; ?></h6>
						  
						  <?php 
							foreach($dateRanges['sorting_list'] as $key => $val){ 
								if($date_sort != $key){
						?>

							  <a class="dropdown-item <?php echo ($date_sort == $key) ? 'active' : ''; ?>" href="<?php echo base_url().'admin/'.$link_type.'?date_sort='.$key; ?><?php echo isset($_GET['type']) ? '&type='.$_GET['type'] : ''; ?><?php echo isset($_GET['location']) ? '&location='.$_GET['location'] : ''; ?>"><?php echo $val; ?></a>

							<?php } } ?>
							
						</div>
					</div>
				</div>
				<?php  if($multiLocation[0]->field_value == 1){ ?>
				<div class="col-md-6 col-lg-6 col-xl-6 mg-b-20 float-left  location-dropdown"  style="text-align: left;" >
					<div class="dropdown">
						<?php
							$location_id = (isset($_GET['location']) && !empty($_GET['location'])) ? $_GET['location'] : '';
							$location_name = 'All Locations';
							if(!empty($location_id)){
								$this->db->select('name');
								$location_detail = $this->query_model->getBySpecific('tblcontact','id',$location_id);
								$location_name = !empty($location_detail) ? $location_detail[0]->name : '';
							}
							
						?>
						<button class="btn btn-secondary-outline dropdown-toggle month-button" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						 <?php echo $location_name; ?>
						</button>
						<div class="dropdown-menu tx-13">
						  <h6 class="dropdown-header tx-uppercase tx-11 tx-bold tx-inverse tx-spacing-1"><?php echo $location_name; ?></h6>
						<?php if(!empty($location_id)){ ?>  
						  <a class="dropdown-item <?php //echo ($date_sort == $key) ? 'active' : ''; ?>" href="<?php echo base_url().'admin/'.$link_type.'?location='; ?><?php echo isset($_GET['type']) ? '&type='.$_GET['type'] : ''; ?><?php echo isset($date_sort) ? '&date_sort='.$date_sort : ''; ?>">All Locations</a>
						<?php } ?>
						
						  <?php foreach($allLocations as $location){ ?>

							  <a class="dropdown-item <?php //echo ($date_sort == $key) ? 'active' : ''; ?>" href="<?php echo base_url().'admin/'.$link_type.'?location='.$location->id; ?><?php echo isset($_GET['type']) ? '&type='.$_GET['type'] : ''; ?><?php echo isset($date_sort) ? '&date_sort='.$date_sort : ''; ?>"><?php echo $location->name; ?></a>

							<?php } ?>
							
						</div>
					</div>
				</div>
				<?php }  ?>
			</div>
			<div class="col-md-12 col-lg-12 col-xl-12 mg-b-20 position-top kanban_header_search_box">
				<div class="float-left">
					<a href="<?php echo base_url().'admin/leads'; ?>"><button class="btn btn-with-icon btn-block"><i class="typcn typcn-folder"></i>Switch to the leads module View</button></a>
				</div>
				<div class="float-right filter_btns_area">
						
						
						<a href="<?php echo base_url().'admin/leads/create?redirect=kanban'; ?>" ><button class="btn btn-with-icon btn-block"><i class="typcn typcn-plus" aria-hidden="true"></i> Add New Lead</button></a>
						
						
						<a href="javascript:void(0)" class="full_alternate_popup" data-toggle="modal" data-target="#fullAlternatePopup" action_type="add" item_id="" table_name="tbl_kanban_lead_status" form_type="little_row"><button class="btn btn-with-icon btn-block"><i class="typcn typcn-plus"></i> Add Column</button></a>
						<?php if($this->session->userdata('is_search_applied') == "show"){?>
							
							<button class="btn btn-with-icon btn-block filter_result" is_display_search="hide"><i class="typcn typcn-minus"></i> Hide search bar</button>
						<?php }else{?>
							<button class="btn btn-with-icon btn-block filter_result" is_display_search="show"><i class="typcn typcn-plus"></i> Filter Result</button>
						<?php } ?>
						
					</div>
			</div>
			
			<div class="col-md-12 col-lg-12 col-xl-12 mg-b-20 search_box" style="display:<?php echo ($this->session->userdata('is_search_applied') == 'show') ? 'block' : 'none'; ?>">
		
		<div class="gen-panel searchbox">
				<form  method="get" action="">
				
			<div class="form-new-holder">
			<div class="row row-xs align-items-center">
				
				<div class="col-md-12  mg-t-5 mg-md-t-0">
				<div class="row mg-t-10">
				<div class="col-md-2">
						<h1>Status</h1>
						<select name="lead_status" id="kanban_status_dropdown" class="field search_field">
							<option value="">-All Status-</option>
							<?php foreach($kanban_lead_all_status as $key => $status){ ?>
								<option value="<?php echo $status->id; ?>" <?php echo (isset($_GET['lead_status']) && $_GET['lead_status'] == $status->id) ? "selected=selected" : ''; ?>><?php echo $status->title; ?></option>
							<?php } ?>
						</select>
					</div>
				
				<div class="col-md-2">
						<h1>Tag</h1>
						<select name="tags" id="" class="field search_field">
							<option value="">-All Tag-</option>
							<?php foreach($kanban_lead_tags as $key => $val){ ?>
								<option value="<?php echo $val->tag; ?>" <?php echo (isset($_GET['tags']) && $_GET['tags'] == $val->tag) ? "selected=selected" : ''; ?>><?php echo $val->tag; ?></option>
							<?php } ?>
						</select>
					</div>
					
				<?php if($multiLocation[0]->field_value == 1){ ?>
					<div class="col-md-2">
						<h1>Location</h1>
							<select  id='location_sort' name="location" class="field search_field">
								<option value="">-All Locations-</option>
								<?php foreach($allLocations as $location){ ?>
								<option value="<?php echo $location->id ?>" <?php echo (isset($_GET['location']) && $_GET['location'] == $location->id) ? "selected=selected" : ''; ?>><?php echo $location->name; ?></option>
								<?php } ?>
							</select>
					</div><!-- col-3 -->
					<?php } ?>
				
				
					<div class="col-md-2">
						<h1>Date Range</h1>
						<select name="date_sort" id="" class="field sort_dates search_field">
							<?php foreach($dateRanges['sorting_list'] as $key => $val){ ?>
								<option value="<?php echo $key; ?>" <?php echo ($key == $date_sort) ? 'selected=selected' : '' ?>><?php echo $val; ?></option>
							<?php } ?>
						</select>
					</div>
					
					<div class="col-md-2">
					<h1>Search Keyword</h1>
					<input type="text" name="search_keyword" class="field search_field" value="<?php echo isset($_GET['search_keyword']) ? $_GET['search_keyword'] : ''; ?>">
				</div>
					
					
						
							<div class="col-md-1 nopadding">
								<h1>&nbsp;</h1>
								<input type="submit" value="Search" class="searchbtn btn-save" />
							</div>
							
							
							<div class="col-md-1 nopadding">
								<h1>&nbsp;</h1>
								<a href="<?php echo base_url().'admin/'.$link_type; ?>" class="button_class btn btn-outline-light">Clear</a>
							</div>
							
							
					
					</div>
				</div>
			</div>
			</div>

</form>	
			</div>
			</div>
			
		</section>

			<?php /*foreach($kanban_lead_status as $status){ ?>		
	<style type="text/css">
	
	.kanban_status_1{
   display: grid !important;
    flex-direction: column !important;
	width:100%;
}

<?php if(isset($all_leads[$status->id]) && !empty($all_leads[$status->id])){  
	if($status->id == 1){
		foreach($all_leads[$status->id] as $lead){
			$lead_type = $this->query_model->getKanbanLeadTypeToOrderType($lead->lead_type);
			$lead_id = $lead->id;
			$kanban_status_id = $status->id;
			
			$sort_number = $this->query_model->getKanbanSortNumber($kanban_status_id,$lead_type,$lead_id);
?>
.kanban_status_1 > .lead_<?php echo $lead_type ?>_<?php echo $lead_id; ?> {order: <?php echo $sort_number ?> !important; display:grid !important} 
<?php 		}
		}
	}
 ?>

	</style>
<?php }*/ ?>
	
	<?php
	
	$custom_status = array();
	foreach($kanban_lead_status as $sta){ 
		$custom_status[$sta->id]['title'] = $sta->title;
		$custom_status[$sta->id]['color_code'] = !empty($sta->color_code) ? $sta->color_code : 'red';;
	}
	
		$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');
		$is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', '');  

		$box_width = 250;
		if($is_mobile_and_tablet == 1){
			
			$box_width = (isset($_COOKIE['device_screen_size']) && !empty($_COOKIE['device_screen_size'])) ? $_COOKIE['device_screen_size'] :  350;
			
			$width = $box_width;
		}else{
			$width = $box_width * count($kanban_lead_status);
		}
		
		
		$width = $width.'px';
		if(isset($_GET['lead_status']) && !empty($_GET['lead_status'])){
			$width = '84%';
		}
		
	?>
	<style>
	<?php 
		
		if($is_mobile_and_tablet == 1){  
		
			$a = 1;
			foreach($kanban_lead_status as $status){ 
				//$custom_mobile_width = ($a <= 1) ? 0 : $box_width*($a - 1);
				//$custom_mobile_width = $box_width;
	?>
	
		.custom_mobile_board_<?php echo $a; ?>{left: 0px; top: 0px; transform: translateX(<?php //echo $custom_mobile_width; ?>0px) translateY(0px) !important;}
		.filter-cont .board-column{width: calc(100% / 1 <?php //echo count($kanban_lead_status) ?>);}
		.tile_<?php echo $status->id; ?>.active .kanban_single_tile{border: 2px solid <?php echo !empty($status->color_code) ? $status->color_code : 'red'; ?>;}
		.tile_<?php echo $status->id; ?>.active .tile_selected i{color: <?php echo !empty($status->color_code) ? $status->color_code : 'red'; ?>; font-size:20px}
		<?php $a++;	} ?>
	<?php } ?>

	<?php if($is_tablet_device == 1){ ?>	
	.filter-cont .board-column{width: calc(100% /  <?php echo count($kanban_lead_status) ?>);min-width: <?php echo $box_width; ?>px !important;max-width:  <?php echo $box_width; ?>px !important;}
	.light-grey-bg {clear: both;padding-top: 30px;}
	.kanban_leads_page .kanban_lead_header_area .month-dropdown,.kanban_leads_page .kanban_lead_header_area .location-dropdown{margin-top: -40px;}
.az-content-dashboard-ten .az-content-body .kanban-page .position-top{top: -10px;}
	
	<?php } ?>
	</style>
	
	<?php if($is_mobile_and_tablet == 1){ ?>
		<div class="col-md-12 col-lg-12 col-xl-12 kanban_tiles_block" style="display:<?php echo (isset($_GET['lead_status']) && !empty($_GET['lead_status'])) ? 'none' : 'block'; ?>">
			<?php 
				$b = 1;
				foreach($kanban_lead_status as $status){ 
				$custom_mobile_width = ($b <= 1) ? 0 : $box_width*($b - 1);
				?>
				
				<a href="javascript:void(0)"  class="mobile_kanban_tile tile_<?php echo $status->id; ?>" kanban_status_id="<?php echo $status->id; ?>" kanban_board_number="<?php echo $b; ?>" custom_mobile_width="<?php echo $custom_mobile_width; ?>" title="<?php echo $status->title; ?>"><div class="kanban_single_tile"> <div class="kanban_tiles" style="background:<?php echo !empty($status->color_code) ? $status->color_code : 'red'; ?>">&nbsp;<?php //echo !empty($status->title) ? $status->title : 'red'; ?></div> <div class="tile_selected"><i class="typcn typcn-tick"></i></div> </div></a>
			<?php $b++; } ?>
		</div>
	<?php } ?>
	<section class="light-grey-bg <?php echo ($is_kanban_lead_page == 1) ? "kanban-light-grey" : ''; ?>" style="display:none; width: <?php echo  ($is_kanban_lead_page == 1) ? $width : ''; ?>" >
			
			<div class="col-md-12 col-lg-12 col-xl-12 mg-t-0 filter-cont" style="text-align: center; <?php echo  ($is_kanban_lead_page == 1) ? 'width:100%' : ''; ?>">
			<!------old Start----->
				
				<!------old End----->
				<div class="drag-container "></div>
				<div id="slider" class="slider">
			<?php if(!empty($kanban_lead_status)){ ?>		
					<ul class="board muuri" style="width: <?php echo ($is_mobile_and_tablet == 1)  ? $box_width :  $box_width * count($kanban_lead_status); ?>px;">
					
					<!--<div id="new_added_status"></div>-->
					
					<?php
					$a = 1;
					foreach($kanban_lead_status as $status){
						
					?>
					
	
	
  <li class="board-column board-column-custom_<?php echo $status->id; ?> todo muuri-item red-theme custom_mobile_board_<?php echo $a; ?> muuri-item-shown kanban_lead_status_<?php echo $status->id; ?>" color_code="<?php echo !empty($status->color_code) ? $status->color_code : 'red'; ?>" kanban_status_id="<?php echo $status->id; ?>">
    <div class="board-column-container"  >
        <div class="board-column-header"   style="background:<?php echo !empty($status->color_code) ? $status->color_code : 'red'; ?>">
			<div class="heading">
				<h3 class="little_row_heading_<?php echo $status->id; ?>"><?php echo $status->title; ?></h3>
				<span class="float-right"><i class="fas fa-ellipsis-v"></i>
				<nav class="az-menu-sub">
			
<a href="javascript:void(0)" class="nav-link full_alternate_popup" data-toggle="modal" data-target="#fullAlternatePopup" action_type="edit" item_id="<?php echo $status->id; ?>"  table_name="tbl_kanban_lead_status" form_type="little_row">Edit</a>
<?php $fixedKanbanIds = array(1, 5, 6); ?>
<?php 
	if(!isset($all_leads[$status->id]) || empty($all_leads[$status->id])){ 
		if(!in_array($status->id, $fixedKanbanIds)){
?>
<a href="javascript:void(0)" class="nav-link delete_item" data-toggle="modal" data-target="#popupDeleteItem" item_title="<?php echo $status->title; ?>" item_id="<?php echo $status->id; ?>"  table_name="tbl_kanban_lead_status" form_type="little_row">Delete</a>
<?php } } ?>
		</nav></span>
				
			</div>
		</div>
		
      <div class="board-column-content-wrapper board-column-content-wrapper_<?php echo $status->id; ?>">
        <div class="board-column-content muuri kanban_status_<?php echo $status->id; ?>" >
		
		<?php 
			if(isset($all_leads[$status->id]) && !empty($all_leads[$status->id])){  
				foreach($all_leads[$status->id] as $lead){
					
					$lead_type = $this->query_model->getKanbanLeadTypeToOrderType($lead->lead_type);
					
					$intro_booked_lead_cls = ($status->id == 5) ? 'intro_booked_lead_info_box' : '';
					
					/*$sort_positions = $this->query_model->getKanbanSortPositions($status->id,$lead_type,$lead->id);
					$position_x = isset($sort_positions->position_x) ? $sort_positions->position_x : 0;
					$position_y = isset($sort_positions->position_y) ? $sort_positions->position_y : 0;*/
		?>
          <aside class="board-item muuri-item order_items_<?php echo $status->id; ?> muuri-item-shown lead_<?php echo $lead_type; ?>_<?php echo $lead->id; ?> <?php echo !empty($intro_booked_lead_cls) ? $intro_booked_lead_cls.'_main' : ''; ?>" lead_type="<?php echo $lead_type; ?>" lead_id="<?php echo $lead->id; ?>" kanban_status_id="<?php echo $status->id; ?>" lead_created="<?php echo strtotime($lead->created); ?>" >
		  
		  <div class="board-item-content modal-effect " data-toggle="modal" data-effect="effect-scale"  lead_type="<?php echo $lead->lead_type; ?>" lead_id="<?php echo $lead->id; ?>" email="<?php echo $lead->email; ?>" popup_title="<?=$lead->email?>"  style="border-left:10px solid <?php echo !empty($status->color_code) ? $status->color_code : 'red'; ?>;<?php echo !empty($intro_booked_lead_cls) ? 'background:'.$status->rgb_color_code : ''; ?>">
		  
		  <?php 
			$this->db->select(array('image'));
			$profile_img = $this->query_model->getBySpecific('tbl_lead_profile_img','email',$lead->email);
			
			$emailSuffix = !empty($lead->email) ? explode('@', $lead->email) : '';
			if (filter_var($lead->email, FILTER_VALIDATE_EMAIL)) {
				
			}else{
				$emailSuffix[0] = preg_replace('/\D/', '', $lead->email);
			}
		  ?>
		  <style>
		  <?php if(!empty($intro_booked_lead_cls)){ ?>
		  .intro_booked_lead_info_box_img::after{background: <?php echo !empty($status->color_code) ? $status->color_code : ''; ?> !important;box-shadow: none !important;width: 22px !important;height: 22px !important;top: 7px !important;}
		  <?php } ?>
		  
		  .filter-cont .board-item .az-img-user.view_short_name.usern_<?php echo $lead_type; ?>_<?php echo $lead->id; ?>::after{content: '<?php  echo  $this->query_model->getUserShortName($lead->name);  ?>';}
		  </style>
		  <?php 
			$is_view_short_name = 0;
			if(!empty($intro_booked_lead_cls)){
				
			}else{
				if(!empty($profile_img)){
				
				}else{
					$is_view_short_name = 1;
				}
			}
		  ?>
		  
		  <a href="" class="az-img-user <?php echo ($is_mobile_and_tablet == 1) ? 'mobile_device' : ''; ?> <?php echo (!empty($profile_img) && empty($intro_booked_lead_cls)) ? 'profile_img_exist' : ''; ?> profile_img_<?php echo $lead_type; ?>_<?php echo $lead->id; ?>  <?php echo !empty($intro_booked_lead_cls) ? $intro_booked_lead_cls.'_img' : ''; ?> <?php echo ($is_view_short_name == 1) ? 'view_short_name usern_'.$lead_type.'_'.$lead->id : ''; ?>"  lead_type="<?php echo $lead->lead_type; ?>" lead_id="<?php echo $lead->id; ?>" email="<?php echo $lead->email; ?>" popup_title="<?=$lead->email?>">
		  <?php if(!empty($intro_booked_lead_cls)){ ?>
				<i class="typcn typcn-tick"></i>
		  <?php } else{ ?>
			 <?php if(!empty($profile_img)){ ?>
				<img src="<?php echo base_url().'upload/kanban_user_profiles/thumb/'.$profile_img[0]->image; ?>">
			<?php }else{ ?>
				<!--<i class="typcn typcn-user"></i>-->
				<div class="twilio_user_name ddd"><?php  echo  $this->query_model->getUserShortName($lead->name);  ?></div>
			<?php }?>
		  <?php } ?>
		  
		  </a>
		  
								<a href="" class="username  user_email_<?php echo isset($emailSuffix[0]) ? $emailSuffix[0] : '' ?>"  lead_type="<?php echo $lead->lead_type; ?>" lead_id="<?php echo $lead->id; ?>" email="<?php echo $lead->email; ?>" popup_title="<?=$lead->email?>"><h4> 
								<?php echo !empty($lead->name) ? ucwords($lead->name) : '<span class="e_mail">'.$lead->email.'</span>' ; ?></h4></a>
								
								<div class="user_info_bx"  lead_type="<?php echo $lead->lead_type; ?>" lead_id="<?php echo $lead->id; ?>" email="<?php echo $lead->email; ?>" popup_title="<?=$lead->email?>">
								<span class="detail <?php echo $intro_booked_lead_cls; ?>"><strong>Date Added:</strong> <?php echo date('M d, Y ', strtotime($lead->created)); ?></span>
								
								<?php 
									$last_connacted_date = '';
									$last_connacted = $this->query_model->getKanbanLeadLastConnacted($lead->phone,$lead->email,'single'); 
									if(!empty($last_connacted)){
										krsort($last_connacted);
										
										$i = 1;
										foreach($last_connacted as $connect_date => $connect){
											if($i == 1){
												$last_connacted_date = date('M d, Y ', $connect_date);
											}
										$i++;
										}
									}
									
								?>
								<?php if(!empty($last_connacted_date)){ ?>
									<span class="detail <?php echo $intro_booked_lead_cls; ?>"><strong>Last Contacted:</strong> <?php echo $last_connacted_date; ?></span>
								<?php } ?>
								
								
								 <?php
									
									$tags = $this->query_model->getOrderTagsByOrderId($lead->id,$lead_type,'program_tag');
										if(!empty($tags)){ 
											foreach($tags as $tag){
								?>
								<span class="badge badge-primary <?php echo $intro_booked_lead_cls; ?>"><?php echo $tag; ?></span>
								<?php } } ?>
								</div>
								<!--Email: <?=$lead->email?><br/>
								Lead Type: <?php echo $lead_type; ?><br/>
								Lead ID: <?php echo $lead->id; ?><br/>-->
								<div class="icon  <?php echo $intro_booked_lead_cls; ?>">
									<?php if(!empty($lead->phone)){ ?>
									<a href="tel:<?php echo $lead->phone; ?>"><i class="fas fa-phone"></i></a>
									<?php 
										$this->db->select('id');
										$is_twilio_user_record = $this->query_model->getBySpecific('twilio_sms_users','phone',$lead->phone);
									?>
									<?php if($is_mobile_number_linked_twilio == 1){ ?>
										<?php if(!empty($is_twilio_user_record)){ ?>
										
											<?php 
												$latest_twilio_user_location_id = $this->query_model->getLatestUserInTwilioByPhone($lead->phone);
												$location_query = !empty($latest_twilio_user_location_id) ? '&location_id='.$latest_twilio_user_location_id : '';
											?>
											<a href="<?php echo base_url().'admin/dojo-sms-messenger?kanban_user_phone_number='.$lead->phone.$location_query; ?>"><i class="fas fa-mobile-alt"></i></a>
											
										<?php }else{ ?>
											
											<a href="javascript:void(0)" class="send_twilio_new_sms_popup sms_popup_<?php echo $lead->lead_type; ?>_<?php echo $lead->id; ?>"  data-toggle="tooltip-primary" data-placement="top" title="" data-original-title="Mobile: <?php echo $lead->phone; ?>" data-target="#sendTwilioMsgPopup" action_type="add" form_type="full_width_row"  lead_type="<?php echo $lead->lead_type; ?>" lead_id="<?php echo $lead->id; ?>" email="<?php echo $lead->email; ?>" phone="<?php echo $lead->phone; ?>" user_name="<?php echo $lead->name; ?>" popup_title="<?=$lead->email?>" location_id="<?php echo !empty($latest_twilio_user_location_id)  ? $latest_twilio_user_location_id : 0; ?>"><i class="fas fa-mobile-alt"></i></a>
											
										<?php } ?>
										
										
										
										<!--<span data-container="body" data-popover-color="head-primary" data-placement="top" title="Search engine" data-content="The name of the search engine that sends users to your website."><i class="fa fa-question-circle"></i></span> -->
										
									<?php }else{ ?>
										<span class=""  data-toggle="tooltip-primary" data-placement="top" title="" data-original-title="Mobile: <?php echo $lead->phone; ?>"><i class="fas fa-mobile-alt"></i></span> &nbsp;
									<?php } ?>
									<?php } ?>
									
									
									
									<a href="mailto:<?php echo $lead->email; ?>"><i class="fas fa-envelope"></i></a>
									
									<?php if($is_mobile_and_tablet == 1){ ?>
									 
									  <div class="move_kanban_lead_box">
										<select class=" form-control move_kanban_lead_dropdown"  current_kanban_status_id="<?php echo $status->id; ?>" lead_type="<?php echo $lead_type; ?>" lead_id="<?php echo $lead->id; ?>"  lead_created="<?php echo strtotime($lead->created); ?>" >
										  <option value="">-- Move Lead --</option>
										  <?php 
											foreach($custom_status as $key => $val){ 
												//if($key != $status->id){
										?>
										
											<option value="<?php echo $key; ?>"><?php echo $val['title']; ?></option>
										<?php } //} ?>
										</select>
									  </div>
									  <?php } ?>
								</div>
								
								</div></aside>
					
					<?php } }?>
          
		  </div>
      </div>
    </div>
  </li>
  <?php $a++;  } ?>  
</ul>
			<?php } ?>  
 
 
			</div>
			
		</section>
		  </div>
     </div><!-- az-content-body -->
	
   </div><!-- az-content -->
	
	</div>


	<div id="popup" class="modal kanban kanban_lead_info_popup" data-backdrop="static">
      <div class="modal-dialog modal-dialog-centered" role="document">
		<div id="order_lead_info"></div>
       </div><!-- modal-dialog -->
    </div><!-- modal -->
  
 <?php $this->load->view("admin/include/footer");?>
 
<!--<script src="<?=base_url();?>assets_admin/lib/jquery/jquery.min.js"></script>-->
    
 
    
<script src="<?=base_url();?>assets_admin/lib/perfect-scrollbar/perfect-scrollbar.min.js"></script>
	<script src="<?=base_url();?>assets_admin/js/owl.carousel.min.js"></script>
	<script src="<?=base_url();?>assets_admin/js/jquery.swipeSlider.js"></script>
	 <script src="<?=base_url();?>assets_admin/lib/bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="<?=base_url();?>assets_admin/js/web-animations.min.js"></script>
<script src="<?=base_url();?>assets_admin/js/muuri.min.js"></script>
<!--<script src="<?=base_url();?>assets_admin/js/azia.js"></script>-->



<!--<style>
.light-grey-bg {
  top: 150px;
  position: absolute;
  /*bottom: 0;
  right: 0;
  left: 0;*/
  bottom: 52px;
}


.board {
  display:flex;
}


.board-column {
  display: inline-block;
  vertical-align: top;
  width: 320px;
 
  float: left;
  background-color: #e3e3e3;
  cursor: pointer;
  -webkit-transition: background 0.3s linear;
  -moz-transition: background 0.3s linear;
  -o-transition: background 0.3s linear;
  -ms-transition: background 0.3s linear;
  transition: background 0.3s linear;
}



</style>-->
<input type="hidden" id="is_mobile_lead_moved" value="0">
<?php 
	if($is_mobile_and_tablet == 1){ 
		foreach($kanban_lead_status as $status){ 
?>
<input type="hidden" class="is_kanban_moved_ids" id="kanban_mobile_moved_<?php echo $status->id; ?>" value="0">
	<?php } } ?>
<script src="color_overlay_opacity_pickier/js/spectrum.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="color_overlay_opacity_pickier/css/spectrum.css">
<?php 
	$default_show_number = 5; 
	$default_activity_show_number = 5;
?>	
	
    <script>
	<?php if($is_kanban_lead_page == 1){ ?>
	
	/*var lastScrollTop = 0;
$(window).scroll(function(event){
   var st = $(this).scrollTop();
   if (st > lastScrollTop){
       // downscroll code
	   console.log('downscroll code');
	  $('.kanban-greybg').css('z-index','auto');
   } else {
      // upscroll code
	  console.log('upscroll code');
	   $('.kanban-greybg').css('z-index','999');
   }
   lastScrollTop = st;
});

const $el = $(window);
// initialize last scroll position
let lastX = $el.scrollLeft();  
$el.on('scroll', function() {
    // get current scroll position
    const currX = $el.scrollLeft();
    // determine current scroll direction
    const x = (currX > lastX) ? 'right' : ((currX === lastX) ? 'none' : 'left');
	// do something here...
    console.log(x);
	
	if(x == "right"){
		$('.kanban-sidebar').css('position','fixed');
		$('.kanban-light-grey').css('margin-left','240px');
	}else{
		$('.kanban-sidebar').css('position','relative');
		$('.kanban-light-grey').css('margin-left','0px');
		
	}
	// update last scroll position to current position
    lastX = currX;
});*/


	$('.kanban-greybg').css('width',$( window ).width()+ 'px');
	<?php } ?>
	//alert($( window ).width());
	var dragEvent = false;
	var $width = $('.greybg').width();
		console.log($width + 'px');
		
		$(".light-grey-bg").css("display", 'block');
		<?php if($is_kanban_lead_page != 1){ ?>
			$(".filter-cont").css("width", $width + 'px');
			new PerfectScrollbar('#slider');
		<?php } ?>
		
/*	if(window.matchMedia('(min-width: 992px)').matches) {
	var $width = $('.greybg').width();
		console.log($width + 'px');
		$(".filter-cont").css("width", $width + 'px');
		$(".light-grey-bg").css("display", 'block');
		new PerfectScrollbar('#slider');
	} else {
		
	}*/
	

		 
      $(function(){
	
        'use strict'
		// showing modal with effect
       
		
		
	   

        // hide modal with effect
        $('#popup').on('hidden.bs.modal', function (e) {
		
          $(this).removeClass (function (index, className) {
              return (className.match (/(^|\s)effect-\S+/g) || []).join(' ');
          });
        });
		
       




        new PerfectScrollbar('.az-sidebar-body', {

          suppressScrollX: true,
		  	

        });


		$('[data-toggle="popover"]').popover();

        $('[data-popover-color="head-primary"]').popover({
			trigger: 'hover',
          template: '<div class="popover popover-head-primary" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
        });
		
		
		$('[data-toggle="tooltip-primary"]').tooltip({
				trigger: 'hover',
				html: true,
				template: '<div class="tooltip tooltip-primary" role="tooltip"><div class="arrow"></div><div class="tooltip-inner"></div></div>'
			});
			
		

        /* ----------------------------------- */

        /* Dashboard content */


		var dragContainer = document.querySelector('.drag-container');
		var itemContainers = [].slice.call(document.querySelectorAll('.board-column-content'));
		var columnGrids = [];
		var boardGrid;

// Init the column grids so we can drag those items around.
itemContainers.forEach(function (container) {
  var grid = new Muuri(container, {
    items: '.filter-cont .board-item',
	
	hideDuration: 300,
	hideEasing: 'ease',	
	visibleStyles: {
    opacity: '1',
    transform: 'scale(1)'
  },
  hiddenStyles: {
    opacity: '0',
    transform: 'scale(0.5)'
  },
    // Layout
  layout: {
    fillGaps: false,
    horizontal: false,
    alignRight: false,
    alignBottom: false,
    rounding: false
  },
  layoutOnResize: 150,
  layoutOnInit: true,
  layoutDuration: 300,
  layoutEasing: 'ease',
  
  
  itemClass: 'muuri-item',
  itemVisibleClass: 'muuri-item-shown',
  itemHiddenClass: 'muuri-item-hidden',
  itemPositioningClass: 'muuri-item-positioning',
  itemDraggingClass: 'muuri-item-dragging',
  itemReleasingClass: 'muuri-item-releasing',
  itemPlaceholderClass: 'muuri-item-placeholder',
    dragEnabled: true,
	dragStartPredicate: {
    distance: 20,
    delay: 30 
  },
  dragSortPredicate: {
    threshold: 70,
    action: 'move',
    migrateAction: 'move'
  },
   dragRelease: {
              duration: 400,
              easing: 'cubic-bezier(0.625, 0.225, 0.100, 0.890)',
              useDragContainer: true,
            },
            dragPlaceholder: {
              enabled: true,
              createElement: (item) => item.getElement().cloneNode(true),
            },
    dragSort: function () {
		
      return columnGrids;
	 
    },
	
    dragContainer: dragContainer,
    dragAutoScroll: {
		
      targets: item => {
        return [
        { element: window, priority: 0 },
        { element: item.getGrid().getElement().parentNode, priority: 1 }];

      } } }).


  on('dragInit', function (item) {
	  console.log('dragInit');
	// console.log('dragInit');
	//alert('dragInit');
    item.getElement().style.width = item.getWidth() + 'px';
    item.getElement().style.height = item.getHeight() + 'px';
	
	dragEvent = true;
	
	
  }).
  
  on('dragReleaseEnd', function (item) {
	console.log('dragReleaseEnd');
	
	//alert('drag pass');
	//console.log('dragReleaseEnd');
	console.log(item);
	
	 dragEvent = false;
    item.getElement().style.width = '';
    item.getElement().style.height = '';
    item.getGrid().refreshItems([item]);
	
	var newdata = item._element;
	
	 var old_kanban_status_id = newdata.getAttribute('kanban_status_id');
	 var lead_type = newdata.getAttribute('lead_type');
	 var lead_id = newdata.getAttribute('lead_id');
	 var lead_created = newdata.getAttribute('lead_created');
	 var new_kanban_status_id = $('.lead_'+lead_type+'_'+lead_id).parents('.board-column').attr('kanban_status_id');
	
	//console.log('old_kanban_status_id=>'+old_kanban_status_id+'=>'+'lead_type=>'+lead_type+'=>'+'lead_id=>'+lead_id+'=>'+'new_kanban_status_id=>'+new_kanban_status_id);
			
			
		$.ajax({
				url: "admin/kanban_leads/update_move_lead_status_id",
				type: "post",
				dataType: "json",
				data: {lead_type:lead_type,lead_id:lead_id,lead_created:lead_created,new_kanban_status_id:new_kanban_status_id,old_kanban_status_id:old_kanban_status_id,'action':'update_lead_status'},
				success:function(data){
					$('#popup').modal('hide');
					if(data.response == 1){
						
						
						$('.lead_'+lead_type+'_'+lead_id).attr('kanban_status_id',data.status_type_id);
						$('.lead_'+lead_type+'_'+lead_id).removeClass('order_items_'+old_kanban_status_id);
						$('.lead_'+lead_type+'_'+lead_id).addClass('order_items_'+new_kanban_status_id);
						var color_code = $('.kanban_lead_status_'+data.status_type_id).attr('color_code');
						$('.kanban_status_'+data.status_type_id).find('.board-item-content').css('border-left','10px solid '+color_code);
						
						var intro_booked_status_id = '<?php echo $this->query_model->getKanbanIntroBookedStatusId(); ?>';
						
						if(new_kanban_status_id == intro_booked_status_id){
							location.reload();
						}	
							
					}else{
						alert('something went wrong'); return false;
					}
					
				}
						
		});
		
		// updateSortOrders(new_kanban_status_id,'drag');
		
  }).
  on('layoutStart', function () {
	// console.log('layoutStart');
    boardGrid.refreshItems().layout();
  });

  columnGrids.push(grid);
	
  //grid.refreshItems();
  
  grid.on('dragEnd', function (item, event) {
	 
	 dragEvent = true;
	 console.log('dragEnd');
	//  $('#popup').modal('hide');
	//  $('.board-item-content .az-img-user,.board-item-content  .username,.board-item-content .user_info_bx').unbind();
	 // console.log($(this).attr('lead_type'));
	 //console.log(data.item._element);
	 var newdata = item._element;
	 var current_kanban_status_id = newdata.getAttribute('kanban_status_id');
	 
	 updateSortOrders(current_kanban_status_id,'move');
	 
	 
	
	});
	
	

});
 $('.muuri-item .heading .float-right').click(function(){
			  $(this).toggleClass('is-active');
			});
if ($(window).width() < 300) { // before this value was 700 screen size
			var options = {
					// animationDuration: 300,
					// autoReverse: true,
					// autoTransitionDuration: false, // in ms
					// bounce: true,
					// drag: true,
					// infinite: true,
					// onSlideStartCallback: function() {},
					// onSlideCompleteCallback: function() {},
					// onMoveCallback: function() {},
					// onStartCallback: function() {},
					// startIndex: 0
				}

				var slider = $('#slider').swipeSlider(options);
				
// Init board grid so we can drag those columns around.
boardGrid = new Muuri('.board', {
  dragEnabled: false,
  dragHandle: '.board-column-header' });
		} else {
			
		<?php 
		if(!empty($kanban_lead_status)){
			foreach($kanban_lead_status as $status){ ?>	
		new PerfectScrollbar('.board-column-content-wrapper_<?php echo $status->id; ?>', {
            suppressScrollX: true
          });
		  
		  $('.board-column-content-wrapper_<?php echo $status->id; ?>').scrollTop($('.board-column-content-wrapper_<?php echo $status->id; ?>').prop('scrollHeight'));
		<?php } } ?>
		  /*new PerfectScrollbar('.yellow-theme .board-column-content-wrapper', {
            suppressScrollX: true
          }); 
		  new PerfectScrollbar('.orange-theme .board-column-content-wrapper', {
            suppressScrollX: true
          });
		  new PerfectScrollbar('.red-theme .board-column-content-wrapper', {
            suppressScrollX: true
          });
		  new PerfectScrollbar('.blue-theme .board-column-content-wrapper', {
            suppressScrollX: true
          });
		  
		  new PerfectScrollbar('.green-theme .board-column-content-wrapper', {
            suppressScrollX: true
          });*/
		  //   alert($('.board-column-content-wrapper').prop('scrollHeight')); 
          
		  
		 

// Init board grid so we can drag those columns around.
boardGrid = new Muuri('.board', {
  dragEnabled: true,
  dragAxis: 'x',

  dragHandle: '.board-column-header' })
  .on('dragEnd', function (item, event) {
	 console.log('pass');
	 
	 var responseData = [];
	 $.each($('.board-column'),function(i, item){
		 var kanban_status_id = $(this).attr('kanban_status_id');
		 responseData.push({kanban_status_id: kanban_status_id,position:$(this).css('transform').split(',')[4]});
		
	 })
	//console.log(responseData); 
	if(responseData.length === 0){
		
	}else{
		$.ajax({
				url: "admin/kanban_leads/ajax_sort_kanban_status",
				type: "post",
				dataType: "json",
				data: {responseData:responseData,'action':'sort_kanban_status'},
				success:function(data){
					
				}
						
		});
	}
	
  
  });

    //# sourceURL=pen.js
		}

        
      });


function updateSortOrders(current_kanban_status_id,event_type){
	//alert(current_kanban_status_id);
	var kanban_status_id = '';
	 <?php 
		/*if(!empty($kanban_lead_status)){
			foreach($kanban_lead_status as $status){ */
	?>	
	 //kanban_status_id = '<?php echo $status->id ?>';
	 kanban_status_id = current_kanban_status_id;
	 var responseData = [];
	 var total_result = $('.order_items_'+kanban_status_id).length;
	 console.log('current_kanban_status_id=>'+current_kanban_status_id+'==>'+event_type);
	 $.each($('.order_items_'+kanban_status_id),function(i, item){
		 var final_total_result = parseInt(total_result) - 1;
		 var lead_type = $(this).attr('lead_type');
		 var lead_id = $(this).attr('lead_id');
		 var lead_created = $(this).attr('lead_created');
		 var positionX = $(this).css('transform').split(',')[4];
		 var positionY = $(this).css('transform').split(',')[5];
		 if(event_type == "move"){
			if(current_kanban_status_id == kanban_status_id){
				if(i != 0){
					responseData.push({lead_type: lead_type, lead_id: lead_id, lead_created: lead_created,position:$(this).css('transform').split(',')[5],positionX:positionX,positionY:positionY});
				 }
			 }else{
				  responseData.push({lead_type: lead_type, lead_id: lead_id, lead_created: lead_created,position:$(this).css('transform').split(',')[5],positionX:positionX,positionY:positionY});
			 }
		 }else{
			 //responseData.push({lead_type: lead_type, lead_id: lead_id,position:$(this).css('transform').split(',')[5],positionX:positionX,positionY:positionY}); 
		 }
		 
		 
		
	 })
	
	//console.log(responseData); 
	 console.log('type==>'+event_type);
	 console.log(responseData);
	if(responseData.length === 0){
		
	}else{
		
		$.ajax({
				url: "admin/kanban_leads/ajax_sort_kanban_leads",
				type: "post",
				dataType: "json",
				data: {responseData:responseData,kanban_status_id:kanban_status_id,'action':'sort_kanban_leads'},
				success:function(data){
					$('#popup').modal('hide');
					if(data.response == 1){
						var intro_booked_status_id = '<?php echo $this->query_model->getKanbanIntroBookedStatusId(); ?>';
						//alert(current_kanban_status_id+'===>'+intro_booked_status_id); return false;
						if(current_kanban_status_id == intro_booked_status_id){
							 setTimeout(function () {
								location.reload();
							 }, 600);
							
						}
					}else{
						alert('something went wrong'); return false;
					}
					
				}
						
		});
	}
		<?php //} } ?>	
}	  
	  
$(document).ready(function(){
	//var dragEvent = false;
	
	//alert(dragEvent);
	$('body').on('click','#OpenImgUpload',function(){ 
		$('#imgupload').trigger('click'); 
	});
	



	$('body').on('click','.status_update_popup_close', function(){
		var reponse_code = $('.update_kanban_status_reponse_code').val();
		if(reponse_code == 1){
			location.reload();
		}
	})

	$('body').on('click','.filter_result', function(){
		$('.search_box').toggle('show');
		var is_display_search = $(this).attr('is_display_search');
		if(is_display_search == 'show'){
			$(this).html('<i class="typcn typcn-minus"></i> Hide Search Bar');
			$(this).attr('is_display_search','hide');
			<?php if($is_kanban_lead_page == 1){ ?>
			$('.kanban-light-grey').css('margin-top','12%');
			$('.kanban-greybg').css('padding-bottom','9px');
			<?php } ?>
		}else{
			$(this).html('<i class="typcn typcn-plus"></i> Filter Result');
			$(this).attr('is_display_search','show');
			<?php if($is_kanban_lead_page == 1){ ?>
			$('.kanban-light-grey').css('margin-top','5%');
			$('.kanban-greybg').css('padding-bottom','1px');
			<?php } ?>
		}
		
		
		$.ajax({
				url: "admin/kanban_leads/update_search_bar",
				type: "post",
				dataType: "json",
				data: {is_display_search:is_display_search,'action':'update_search_bar'},
				success:function(data){
					
				}
						
		});
		
	});
	
	$('body').on('click','.remove_kanban_order_tag', function(){
		
		var tag_id = $(this).attr('tag_id');
		$.ajax({

				url : 'admin/kanban_leads/ajax_remove_kanban_order_tag',
				type : 'POST',
				dataType: "json",
				data :{tag_id : tag_id,action:'remove_kanban_tag'},
				success:function(data){
					if(data.response == 1){
						$('.kanban_tag_'+tag_id).remove();
					}
				}

		});
		
		
			
	})
	
	$('body').on('click','.add_kanban_tag_btn', function(){
		
		var lead_type = $(this).attr('lead_type');
		var lead_id = $(this).attr('lead_id');
		var tag_type = $(this).attr('tag_type');
		var tag = $('.add_kanban_tag_input').val();
		
		$.ajax({

				url : 'admin/kanban_leads/ajax_add_kanban_order_tag',
				type : 'POST',
				dataType: "json",
				data :{lead_type : lead_type,lead_id:lead_id,tag_type:tag_type,tag:tag,action:'add_kanban_tag'},
				success:function(data){
					if(data.response == 1){
						$('.kanban_tag_list_'+lead_type+'_'+lead_id).append('<span class="badge badge-pill badge-primary kanban_tag_'+data.tag_id+'">'+tag+'<span class="remove_kanban_order_tag" tag_id="'+data.tag_id+'">x</span></span>');
						$('.add_kanban_tag_input').val('');
					}
				}

		});
		
		
			
	})
	
	
	$('body').on('click','.full_alternate_popup', function(){
		
		var action_type = $(this).attr('action_type');
		var item_id = $(this).attr('item_id');
		var table_name = $(this).attr('table_name');
		var form_type = $(this).attr('form_type');
		
		$('#fullAlternatePopup').find('.modal-title').html(action_type + ' Status');
		
		$.ajax({

				url : 'admin/kanban_leads/ajax_add_kanban_lead_status',
				type : 'POST',
				data :{action_type : action_type, item_id : item_id,table_name:table_name,form_type:form_type},
				success:function(data){
					$('#fullAlternatePopup').modal('show');
					$('#form_alternate_popup').html(data);
					
				}

		});
		
		
			
	})
	
	$('body').on('keyup','.required_field', function(){
		var check = $(this).val();
		if(check == '') {
			$(this).css('border','1px solid red');
		}else{
			$(this).css('border','1px solid rgb(223,223,223)');
		}
	});
	
	
	$('body').on('click','.save_full_row_add_btn', function(){
		
		var form_color_code = $(".form_color_code").val();
		var form_status_title = $(".form_status_title").val();
		//alert(form_color_code); 
		$('.form_error_msg').hide();
		var error = 0;
		$.each($('.required_field'),function(){
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				error = 1;
			}
		})
		
		if(error == 0){
			
			var formData = $('#fullAlternateAddForm').serialize();
			
			$.ajax({ 					
				type: 'POST',						
				url : 'admin/kanban_leads/ajax_save_full_alternate_row',
				dataType : 'json',
				data: { formData : formData}					
				}).done(function(data){ 
				
				if(data.res == 1){
					
					if(data.form_action == "add"){
						
						
						$('#fullAlternatePopup').modal('hide');
						
						$('#responsePopup').find('.action_response_msg').html('Successfully added!');
						
					}else{
						var item_id = data.id;
						var form_type = data.form_type;
						//alert('.'+form_type+'_heading_'+item_id); 
						$('.'+form_type+'_heading_'+item_id).html(data.title);
						$('.kanban_lead_status_'+item_id).find('.board-column-header').css('background',form_color_code);
						$('.kanban_lead_status_'+item_id).find('.board-item-content').css('border-left','10px solid '+form_color_code);
						
						
						$('#fullAlternatePopup').modal('hide');
						
						//alert('dsafdsaf');//kanban_status_dropdown
						$('#kanban_status_dropdown').empty();
									
						$("#kanban_status_dropdown").append('<option value="">-All Status-</option>');
						
						 <?php
							$selected_kanban_status = (isset($_GET['lead_status']) && !empty($_GET['lead_status'])) ? $_GET['lead_status'] : ''; 
						?>
						$.each(data.kanban_lead_status, function(index, element) {
							var selected_kanban_status = '<?php echo $selected_kanban_status; ?>';
							if(element.id == selected_kanban_status){
								$("#kanban_status_dropdown").append('<option value="'+element.id+'" selected="selected">'+element.title+'</option>');
							}else{
								$("#kanban_status_dropdown").append('<option value="'+element.id+'">'+element.title+'</option>');
							}
							
						});
						
						
						$('#responsePopup').find('.action_response_msg').html('Successfully updated!');
					
					}
					
					$('#responsePopup').modal('show');
					setTimeout(function() {
						$('#responsePopup').modal('hide');
							if(data.form_action == "add"){
								location.reload();
							}
						}, 3000);
					
					
					
				}
			});
			
		}else{
			$('.form_error_msg').show();
		}
		
			
	})
	
	
	
	$('body').on('click','.send_twilio_new_sms_popup', function(){
		
		var action_type = $(this).attr('action_type');
		var lead_type = $(this).attr('lead_type');
		var lead_id = $(this).attr('lead_id');
		var email = $(this).attr('email');
		var phone = $(this).attr('phone');
		var form_type = $(this).attr('form_type');
		var name = $(this).attr('user_name');
		var phone = $(this).attr('phone');
		var location_id = $(this).attr('location_id');
		
		$('#sendTwilioMsgPopup').find('.modal-title').html('Send SMS Message');
		
		$.ajax({

				url : 'admin/twilio_sms_messenger/ajax_send_twilio_new_sms_popup_form',
				type : 'POST',
				data :{action_type : action_type, lead_type : lead_type, lead_id : lead_id, email : email,location_id:location_id,form_type:form_type,name:name,phone:phone},
				success:function(data){
					$('#sendTwilioMsgPopup').modal('show');
					$('#form_twilio_sms_popup').html(data);
					
				}

		});
		
	})
	
	
	$('body').on('click','.send_twilio_user_msg', function(){
		
		
		$('.form_error_msg').hide();
		var error = 0;
		$.each($('.required_field'),function(){
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				error = 1;
			}
		})
		
		if(error == 0){
			
			var formData = $('#twilioSmsAddForm').serialize();
			
			$.ajax({ 					
				type: 'POST',						
				url : 'admin/twilio_sms_messenger/ajax_send_twilio_new_sms',
				dataType : 'json',
				data: { formData : formData}					
				}).done(function(data){ 
				
				$('#sendTwilioMsgPopup').modal('hide');
						
				if(data.res == 1){
					$('.sms_popup_'+data.lead_type+'_'+data.lead_id).attr('href','<?php echo base_url(); ?>admin/twilio_sms_messenger?kanban_user_phone_number='+data.phone);
					$('.sms_popup_'+data.lead_type+'_'+data.lead_id).attr('data-original-title','');
					
					$('#responsePopup').find('.action_response_msg').html('Successfully sent message.');
				
				}else if(data.res == 2){
					$('#responsePopup').find('.action_response_msg').html('Message already sent.');
				
				}else{
					$('#responsePopup').find('.action_response_msg').html('Something went wrong.');
				}
				
				$('#responsePopup').modal('show');
					setTimeout(function() {
						$('#responsePopup').modal('hide');
							
						}, 3000);
			});
			
		}else{
			$('.form_error_msg').show();
		}
		
			
	})
	
	
	
	$('body').on('click','.add_lead_comment',function(){
		var comment = $('.lead_comment').val();
		var lead_type = $(this).attr('lead_type');
		var lead_id = $(this).attr('lead_id');
		$('.send_comment_response').hide();
		if(comment != "" && comment != null){
			$.ajax({
					url: "admin/kanban_leads/save_lead_comment",
					type: "post",
					dataType: "json",
					data: {lead_type:lead_type,lead_id:lead_id,comment:comment,'action':'send_comment'},
					success:function(data){
						
						if(data.response == 1){
							$('.lead_comment').val('');
							$("#new_comment_added").prepend('<div class="recent_added_comment lead_comment_'+data.comment_id+'"><div class="comment_date">A FEW SECONDS AGO <span class="comment_delete" comment_id="'+data.comment_id+'"><i class="far fa-trash-alt"></i></span></div><div class="comment">'+data.comment+'</div></div>');
							$('.lead_comment').attr('placeholder','Add Comment');
							
							$('.send_comment_response').show();	
							$('.send_comment_response').addClass('success');
							$('.send_comment_response').removeClass('error');
							$('.send_comment_response').html('Comment Successfully Added.');
							
							setTimeout(function() {
									$('.send_comment_response').hide();	
								}, 3000);
								
						}else{
							$('.send_comment_response').show();	
							$('.send_comment_response').removeClass('success');
							$('.send_comment_response').addClass('error');
							$('.send_comment_response').html('Please write something in comment area!');
							
							setTimeout(function() {
									$('.send_comment_response').hide();	
								}, 3000);
							
							return false;
							
						}
						
					}
				});
		}else{
			$('.send_comment_response').show();	
			$('.send_comment_response').removeClass('success');
			$('.send_comment_response').addClass('error');
			$('.send_comment_response').html('Please write something in comment area!');
			
			setTimeout(function() {
					$('.send_comment_response').hide();	
				}, 3000);
			
			return false;
		}
	})
	
	$('body').on('click','.update_lead_status_id',function(){
		var status_type = $(this).attr('status_type');
		var lead_type = $(this).attr('lead_type');
		var lead_id = $(this).attr('lead_id');
		var kanban_status_id = $(this).attr('kanban_status_id');
		
		$.ajax({
				url: "admin/kanban_leads/update_lead_status_id",
				type: "post",
				dataType: "json",
				data: {lead_type:lead_type,lead_id:lead_id,status_type:status_type,kanban_status_id:kanban_status_id,'action':'update_lead_status'},
				success:function(data){
					
					if(data.response == 1){
						
						var old_lead_html = $('.lead_'+lead_type+'_'+lead_id).html();
						$('.lead_'+lead_type+'_'+lead_id).remove();
						
						$('.kanban_status_'+data.status_type_id).append('<aside class="board-item muuri-item muuri-item-shown order_items_'+data.status_type_id+' lead_'+lead_type+'_'+lead_id+'" lead_type="'+lead_type+'" lead_id="'+lead_id+'" kanban_status_id="'+data.status_type_id+'" >'+old_lead_html+'</aside>');
						
						var color_code = $('.kanban_lead_status_'+data.status_type_id).attr('color_code');
						
						$('.kanban_status_'+data.status_type_id).find('.board-item-content').css('border-left','10px solid '+color_code);
						
						//$('#responsePopup').find('.action_response_msg').html('Successfully Transferred Lead  '+data.old_kanban_status_name +' to '+data.kanban_status_name);
						/*$('#popup').modal('hide');
						
						$('#responsePopup').find('.action_response_msg').html('Successfully Transferred Lead to '+data.kanban_status_name);
						
						$('#responsePopup').modal('show');
							setTimeout(function() {
								$('#responsePopup').modal('hide');
								location.reload();	
								}, 3000);
								
						*/
						$('.update_kanban_status_reponse').html('');
						$('.update_kanban_status_reponse').removeClass('won');
						$('.update_kanban_status_reponse').removeClass('lost');
						$('.update_kanban_status_reponse_code').val(1);
						if(status_type == "won"){
							$('.update_kanban_status_reponse').html('Great Job! Your lead has booked an intro!');
							$('.update_kanban_status_reponse').addClass('won');
						}else if(status_type == "lost"){
							$('.update_kanban_status_reponse').html('Lead moved into archive');
							$('.update_kanban_status_reponse').addClass('lost');
						}
						
					}else{
						alert('something went wrong'); return false;
					}
					
				}
						
		});
			
	})
	
	
  
	 $('body').on('click','.board-item-content .az-img-user,.board-item-content  .username,.board-item-content .user_info_bx', function(e){ 
	 console.log('click');
          e.preventDefault();
		 
		  if(dragEvent) {
			 return false;
		  } 
			  
		/* var is_dragged = 0;
		  let drag = false;
			document.addEventListener(
				'mousedown', () => drag = false);
		  
			document.addEventListener(
				'mousemove', () => drag = true);
		  
			document.addEventListener(
				'mouseup', () => console.log(
					drag ? 'drag' : 'click'));*/
			
		
		   var lead_id = $(this).attr('lead_id');
		   var email = $(this).attr('email');
		   var popup_title = $(this).attr('popup_title');
		   var lead_type = $(this).attr('lead_type');
		   
		   $.ajax({
				url : '<?=base_url();?>admin/kanban_leads/ajax_kanban_lead_info',
				type :'POST',
				dataType :'html',
				data : {lead_id : lead_id, email : email,lead_type:lead_type, action: 'get_record'}
			}).done(function(result){
				
				$('#popup').addClass('effect-slide-in-bottom').modal('show');
				/*$('#popup').modal({
					backdrop: 'static',
					keyboard: false
				})*/
				
				$('.user_name_info').html(popup_title);
				$('#order_lead_info').html(result);
			});
		   
		   
		   
		  
        });
		
		
		
$('body').on('click','.delete_item', function(){
		var item_id = $(this).attr('item_id');
		var table_name = $(this).attr('table_name');
		var form_type = $(this).attr('form_type');
		var item_title = $(this).attr('item_title');
		
		$('#popupDeleteItem').modal('show');
		$('#popupDeleteItem').find('.modal-title').html('Status: '+item_title);
		$('#popupDeleteItem').find('#delete_item_id').val(item_id);
		$('#popupDeleteItem').find('#delete_item_table_name').val(table_name);
		$('#popupDeleteItem').find('#delete_item_section_type').val(form_type);
	})
	
	
 	$('body').on('click','.popup_delete_btn', function(){
		
		
		var formData = $('#popupDeleteItem').find('form').serialize();
		var form_action = $('#popupDeleteItem').find('form').attr('action');
		var item_id = $('#popupDeleteItem').find('#delete_item_id').val();
		
		
		$.ajax({ 					
			type: 'POST',						
			url: form_action,						
			data: { formData : formData}					
			}).done(function(msg){ 
			if(msg == 1){
				
				
				$('.kanban_lead_status_'+item_id).remove();
				$('#popupDeleteItem').modal('hide');
				
				$('#responsePopup').modal('show');
				$('#responsePopup').find('.action_response_msg').html('Successfully deleted!');
				setTimeout(function() {
						$('#responsePopup').modal('hide');
						location.reload();
						}, 3000);
				
			}
			else{
				alert("Oops! Something went wrong!");
				return false;
						
			}
		});
			
	})
	
	
	$('body').on('click','.show_more_last_connacted',function(){
		var total_last_connacted = $('.total_last_connacted').val();
		var default_show_number = '<?php echo $default_show_number; ?>';
		var next_last_connacted = parseInt(total_last_connacted) + parseInt(default_show_number);
		
		$.each($('.last_connacted'),function(){
			
			$(this).removeClass('hide');
			$(this).removeClass('show');
			
			if($(this).attr('number') <= next_last_connacted){
				$(this).addClass('show');
			}else{
				$(this).addClass('hide');
			}
			
		})
		
		if(parseInt(next_last_connacted) >= $('.last_connacted').length){
			$('.show_more_last_connacted').hide();
		}else{
			$('.show_more_last_connacted').show();
		}
		
		$('.total_last_connacted').val(next_last_connacted);
		
		//$('.show_more_last_connacted').show();
		$('.show_less_last_connacted').show();
	})
	
	$('body').on('click','.show_less_last_connacted',function(){
		
		var total_last_connacted = $('.total_last_connacted').val();
		var default_show_number = '<?php echo $default_show_number; ?>';
		var next_last_connacted = parseInt(total_last_connacted) - parseInt(default_show_number);
		
		$.each($('.last_connacted'),function(){
			$(this).removeClass('hide');
			$(this).removeClass('show');
			
			if($(this).attr('number') <= next_last_connacted){
				$(this).addClass('show');
			}else{
				$(this).addClass('hide');
			}
		})
		
		
		if(parseInt(next_last_connacted) <= parseInt(default_show_number)){
			$('.show_less_last_connacted').hide();
		}else{
			$('.show_less_last_connacted').show();
		}
		
		$('.total_last_connacted').val(next_last_connacted);
		$('.show_more_last_connacted').show();
		//$('.show_less_last_connacted').show();
	})
	
	
	$('body').on('click','.comment_delete', function(){
		
		var comment_id = $(this).attr('comment_id');
		
		$.ajax({ 					
			type: 'POST',						
			url: '<?=base_url();?>admin/kanban_leads/ajax_delete_lead_comment',						
			data: { comment_id : comment_id, action : 'delete_comment'}					
			}).done(function(result){ 
				
				$('.lead_comment_'+comment_id).remove();
			});
			
	})
	
	
	
	$('body').on('click','.show_more_lead_activities',function(){
		var total_last_connacted = $('.total_lead_activities').val();
		var default_show_number = '<?php echo $default_activity_show_number; ?>';
		var next_last_connacted = parseInt(total_last_connacted) + parseInt(default_show_number);
		
		$.each($('.lead_activities'),function(){
			
			$(this).removeClass('hide');
			$(this).removeClass('show');
			
			if($(this).attr('number') <= next_last_connacted){
				$(this).addClass('show');
			}else{
				$(this).addClass('hide');
			}
			
		})
		
		if(parseInt(next_last_connacted) >= $('.lead_activities').length){
			$('.show_more_lead_activities').hide();
		}else{
			$('.show_more_lead_activities').show();
		}
		
		$('.total_lead_activities').val(next_last_connacted);
		
		//$('.show_more_last_connacted').show();
		$('.show_less_lead_activities').show();
	})
	
	$('body').on('click','.show_less_lead_activities',function(){
		
		var total_last_connacted = $('.total_lead_activities').val();
		var default_show_number = '<?php echo $default_activity_show_number; ?>';
		var next_last_connacted = parseInt(total_last_connacted) - parseInt(default_show_number);
		
		$.each($('.lead_activities'),function(){
			$(this).removeClass('hide');
			$(this).removeClass('show');
			
			if($(this).attr('number') <= next_last_connacted){
				$(this).addClass('show');
			}else{
				$(this).addClass('hide');
			}
		})
		
		
		if(parseInt(next_last_connacted) <= parseInt(default_show_number)){
			$('.show_less_lead_activities').hide();
		}else{
			$('.show_less_lead_activities').show();
		}
		
		$('.total_lead_activities').val(next_last_connacted);
		$('.show_more_lead_activities').show();
		//$('.show_less_last_connacted').show();
	})
	
	
	<?php if($is_mobile_and_tablet == 1){ ?>
	
	$('body').on('click','.mobile_kanban_tile',function(){
		$('.mobile_kanban_tile').removeClass('active');
		$(this).addClass('active');
		var kanban_status_id = $(this).attr('kanban_status_id');
		
		$('.board-column').hide();
		$('.kanban_lead_status_'+kanban_status_id).show();
		
		
		
		<?php 
			$query_parms = "";
			$query_parms_arr = array();
			if(isset($_SERVER['QUERY_STRING']) && !empty($_SERVER['QUERY_STRING'])){
				$queries = array();
				parse_str($_SERVER['QUERY_STRING'], $queries);
				
				if(isset($queries) && !empty($queries)){
					foreach($queries as $key => $val){
						
						if($key == "mob_kanban_id"){
							
						}else{
							$query_parms_arr[] = $key.'='.$val;
						}
					}
					
					$query_parms = implode('&',$query_parms_arr);
				}
			}
			
			$query_parms = !empty($query_parms) ? $query_parms.'&' : '';
			$search_page_url = base_url().'admin/visual-leads-manager?'.$query_parms;
		?>
		var search_page_url = "<?php echo $search_page_url; ?>mob_kanban_id="+kanban_status_id;
		
		window.history.pushState({path:search_page_url},'',search_page_url);
		
		var is_mobile_lead_moved = $('#is_mobile_lead_moved').val();
		
		if(is_mobile_lead_moved == 1){
			$('#is_mobile_lead_moved').val(0);
			//location.reload();
		}
		
		
		
		var new_kanban_lead_heights = [];
		new_kanban_lead_heights.push(0);
		var new_height = 0;
		$.each($('.order_items_'+kanban_status_id),function(i){
			new_height = parseFloat(new_height) + $(this).height();
			new_kanban_lead_heights.push(new_height);
			
			$(this).find('.move_kanban_lead_dropdown').attr('current_kanban_status_id',kanban_status_id);
			
		})
		
		
		
		
		$.each($('.order_items_'+kanban_status_id),function(index, item){
			$(this).css('transform','translateX(0px) translateY('+new_kanban_lead_heights[index]+'px)');
		})
		
		
		var is_moved_lead = $('#kanban_mobile_moved_'+kanban_status_id).val();
		
		if(is_moved_lead == 1){
			
			$('#kanban_mobile_moved_'+kanban_status_id).val(0);
			
			
			var kanban_leads = [];
			$.each($('.order_items_'+kanban_status_id),function(i){
				 var lead_type = $(this).attr('lead_type');
				 var lead_id = $(this).attr('lead_id');
				 var lead_created = $(this).attr('lead_created');
				 
				kanban_leads.push({lead_type: lead_type, lead_id: lead_id, lead_created: lead_created});
				
			})
			
			if(kanban_leads.length === 0){
			
			}else{
				
				$.ajax({
						url: "admin/kanban_leads/ajax_sort_kanban_leads_on_mobile",
						type: "post",
						dataType: "json",
						data: {responseData:new_kanban_lead_heights,responseLeads:kanban_leads,kanban_status_id:kanban_status_id,'action':'sort_kanban_leads'},
						success:function(data){
							
							
						}
								
				});
			}
		}
		
		//var custom_mobile_width = $(this).attr('custom_mobile_width');
		//$('#slider').scrollLeft(custom_mobile_width);
		//$('#slider').PerfectScrollbar('update');
						
	})
	
	
	$('body').on('change','.move_kanban_lead_dropdown',function(){
		var current_kanban_status_id = $(this).attr('current_kanban_status_id');
		var selected_kanban_status_id = $(this).val();
		var lead_type = $(this).attr('lead_type');
		var lead_id = $(this).attr('lead_id');
		var lead_created = $(this).attr('lead_created');
		//alert(current_kanban_status_id + '===>'+selected_kanban_status_id);
		if(selected_kanban_status_id != "" && selected_kanban_status_id > 0){
		
			$.ajax({
					url: "admin/kanban_leads/move_kanban_lead_mobile",
					type: "post",
					dataType: "json",
					data: {lead_type:lead_type,lead_id:lead_id,current_kanban_status_id:current_kanban_status_id,selected_kanban_status_id:selected_kanban_status_id,'action':'move_lead_mobile'},
					success:function(data){
						
						if(data.response == 1){
							
							var old_lead_html = $('.lead_'+lead_type+'_'+lead_id).html();
							//$('.lead_'+lead_type+'_'+lead_id).remove();
							
							$('#is_mobile_lead_moved').val(1);
							$('#kanban_mobile_moved_'+selected_kanban_status_id).val(1);
							
							$('.lead_'+lead_type+'_'+lead_id).fadeOut(600, function() {
								
								$('.lead_'+lead_type+'_'+lead_id).remove();
								
								$('.kanban_status_'+data.status_type_id).prepend('<aside class="board-item muuri-item muuri-item-shown order_items_'+data.status_type_id+' lead_'+lead_type+'_'+lead_id+'" lead_created="'+lead_created+'" lead_type="'+lead_type+'" lead_id="'+lead_id+'" kanban_status_id="'+data.status_type_id+'" style="left: 0px; top: 0px; transform: translateX(0px) translateY(0px);">'+old_lead_html+'</aside>');
							
								var color_code = $('.kanban_lead_status_'+data.status_type_id).attr('color_code');
								
								$('.kanban_status_'+data.status_type_id).find('.board-item-content').css('border-left','10px solid '+color_code);
								
								
							});
						
							setTimeout(function () {
								var current_kanban_lead_heights = [];
								current_kanban_lead_heights.push(0);
								var old_height = 0;
								$.each($('.order_items_'+current_kanban_status_id),function(i){
									old_height = parseFloat(old_height) + $(this).height();
									current_kanban_lead_heights.push(old_height);
									
								})
							
							//console.log(current_kanban_lead_heights);
								$.each($('.order_items_'+current_kanban_status_id),function(index, item){
									$(this).css('transform','translateX(0px) translateY('+current_kanban_lead_heights[index]+'px)');
								})
								
								if(selected_kanban_status_id == 5 || selected_kanban_status_id == 6){
									location.reload();
								}	
								
							
							 }, 700);
							
							
							
						}else{
							alert('something went wrong'); return false;
						}
						
					}
							
			});
		}
	})
	<?php } ?>
	
})


$(window).load(function(){
	<?php if($is_mobile_and_tablet == 1){ ?>
		<?php if(isset($_GET['mob_kanban_id']) && !empty($_GET['mob_kanban_id'])){ ?>
		
				$('.tile_<?php echo $_GET['mob_kanban_id']; ?>').trigger('click');
				
		<?php }else{ ?>
		
			$.each($('.mobile_kanban_tile'),function(){
				if($(this).attr('kanban_board_number') == 1){
					$(this).trigger('click');
				}
			})
		<?php } ?>
		
		
	<?php } ?>
	
	<?php if($is_kanban_lead_page == 1){ ?>
		var is_display_search = $('.filter_result').attr('is_display_search');
		if(is_display_search == "hide"){
			$('.kanban-light-grey').css('margin-top','12%');
			$('.kanban-greybg').css('padding-bottom','9px');
		}else{
			$('.kanban-light-grey').css('margin-top','5%');
			$('.kanban-greybg').css('padding-bottom','1px');
		}
	<?php } ?>
	<?php 
		$selected_username = (isset($_GET['username']) && !empty($_GET['username'])) ? $_GET['username'] : ''; 
		$selected_date_sort = (isset($_GET['date_sort']) && !empty($_GET['date_sort'])) ? $_GET['date_sort'] : ''; 
			if(!empty($selected_username)){
	?>
		$('.user_email_<?php echo $selected_username; ?>').trigger('click');
		window.history.pushState({}, document.title, "<?php echo base_url(); ?>admin/<?php echo $link_type; ?>?date_sort=<?php echo $selected_date_sort; ?>");
	<?php } ?>
	
	<?php 
		$selected_userphone = (isset($_GET['userphone']) && !empty($_GET['userphone'])) ? $_GET['userphone'] : ''; 
		if(!empty($selected_userphone)){
	?>
		$('.user_email_<?php echo $selected_userphone; ?>').trigger('click');
		window.history.pushState({}, document.title, "<?php echo base_url(); ?>admin/<?php echo $link_type; ?>?date_sort=<?php echo $selected_date_sort; ?>");
	<?php } ?>
	
	
	<?php 
		if(isset($_GET['notify_email']) && !empty($_GET['notify_email'])){ 
			$emailSuffix = !empty($_GET['notify_email']) ? explode('@', $_GET['notify_email']) : '';
			$emailSuffix = isset($emailSuffix[0]) ? $emailSuffix[0] : '';
	?>
			var lead_email = "<?php echo $_GET['notify_email']; ?>";
			var emailSuffix = "<?php echo $emailSuffix; ?>";
			$('.user_email_'+emailSuffix).trigger('click');
			
			
			$.ajax({ 					
			type: 'POST',						
			dataType: 'json',						
			url: "admin/dashboard/ajax_update_lead_notification",					
			data: { lead_email : lead_email, action:'update_lead_nofitcation'}					
			}).done(function(msg){ 
		
				if(msg == 1){
					
				}
				
			})
	<?php } ?>
})

    </script>
<?php if($is_mobile_and_tablet == 0){   ?>
<script>
  $(document).ready(function() {
    $(window).on('scroll', function() {
      var lightGreyScrollTop = $(this).scrollTop();
	  
      $('.kanban-greybg').css('transform', 'translateY(-' + lightGreyScrollTop + 'px)');
    });
  });
</script>
<?php } ?>

<?php /*if($is_mobile_and_tablet == 1){ ?>	
<script>
$(window).load(function(){
	
	//var container_width = $('.az-content-header').width();
	
	var slider_box_height = $("#slider").height();
	var slider_top_height = $('#slider').offset().top;
	//alert(slider_top_height+'==>'+slider_box_height);
	var scroller_position = parseFloat(slider_box_height)  + parseFloat(15) ;
	var scroll_html = '<style>.kanban_leads_page .filter-cont .ps > .ps__rail-x{ bottom: '+scroller_position+'px !important }</style>';
	$('.scroll_html').html(scroll_html);
	
});
</script>

<?php }*/  ?>
<div class="scroll_html"></div>


<div id="fullAlternatePopup" class="modal add_kanban_lead_status">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form id="fullAlternateAddForm" action="" method="post" enctype="multipart/form-data">
		  <div id="form_alternate_popup"></div>
		  
		 <!-- <input type="hidden" name="program_id" value="<?php echo $this->uri->segment(4) ?>" class="" />
		  <input type="hidden" name="cat_id" value="<?php echo $this->uri->segment(6) ?>" class="" />-->
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
	
<div id="sendTwilioMsgPopup" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form id="twilioSmsAddForm" action="" method="post" enctype="multipart/form-data">
		  <div id="form_twilio_sms_popup"></div>
		  
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
	
	<div id="popupDeleteItem" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="admin/kanban_leads/delete_kanban_status" method="post" id="deleteForm">
          <div class="modal-body edit-form">
             <div class="row row-xs align-items-center delete_popup_text_block">
					<div class="col-md-12 mg-t-5 mg-md-t-0 text-center">
						<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
						<h2 class="heading">Are you sure?</h2>
						<h5 class="subheading">You will not be able to recover the deleted record.</h5>
					</div>
				</div>
				<input type="hidden" name="delete-item-id" id="delete_item_id" value="">
				<input type="hidden" name="table_name" id="delete_item_table_name" value="">
				<input type="hidden"  id="delete_item_section_type" value="">
          </div>
          <div class="modal-footer">
			  <div class="col-md-6 text-left">
				<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn" data-dismiss="modal">No, cancel please!</a>
			  </div>
			   <div class="col-md-6 text-right">
				<a href="javascript:void(0)" class="btn btn-indigo popup_delete_btn">Yes, Delete It!</a>
			   </div>
          </div>
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
	