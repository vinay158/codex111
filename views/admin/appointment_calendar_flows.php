<?php $this->load->view("admin/include/header"); ?>
<?php 
	$this->db->select(array('type'));
	$sparkpost_api = $this->query_model->getBySpecific('tbl_sparkpost_mail','id',1);
	
	$this->db->select(array('type'));
	$elastic_email_api = $this->query_model->getBySpecific('tbl_elastic_mail','id',1);
	
	$this->db->select(array('type'));
	$twilio_chat_api = $this->query_model->getBySpecific('tbl_twilio_chat_api','id',1);
	
	$active_local_email = $this->query_model->is_active_local_email_autoresponder();
	
	$heading = "Appointment Flows";
	if(($sparkpost_api[0]->type == 1 || $elastic_email_api[0]->type == 1) && $twilio_chat_api[0]->type == 1){
		$heading = "Appointment SMS/Email Flows";
	}elseif(($sparkpost_api[0]->type == 1 || $elastic_email_api[0]->type == 1) && $twilio_chat_api[0]->type == 0){ 
		$heading = "Appointment Email Flows";
	}elseif(($sparkpost_api[0]->type == 0 && $elastic_email_api[0]->type == 0) && $twilio_chat_api[0]->type == 1){ 
		$heading = "Appointment SMS Flows";
	}elseif(($sparkpost_api[0]->type == 0 && $elastic_email_api[0]->type == 0) && $twilio_chat_api[0]->type == 1){ 
		$heading = "Appointment SMS Flows";
	}
	
	if($active_local_email == 1 && $twilio_chat_api[0]->type == 1){
		$heading = "Appointment SMS/Email Flows";
	}elseif($active_local_email == 1 && $twilio_chat_api[0]->type == 0){
		$heading = "Appointment Email Flows";
	}
?>
<div class="az-content-body-left advanced_page custom_full_page form_module_listing_page sparkpost_mail_flow_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?=$heading?></h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">
	<!--<div class="mb-3 main-content-label page_main_heading">Virtual Training</div>

<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->

<?php
	
	if(!empty($sparkpost_mail_flows) && ($sparkpost_api[0]->type == 1 || $elastic_email_api[0]->type == 1  || $active_local_email == 1)){ 
		foreach($sparkpost_mail_flows as $sparkpost_flow){
			
?>
<h1 > &nbsp;&nbsp; </h1>


<div class="program_full_detail new_lisiting_block default_template sparkpost_email_flow_head" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label sparkpost_heading_area" style="margin-top:0px !important" >
				<span class="flow_title_<?php echo $sparkpost_flow->id; ?> flow_text_title"><?php echo $sparkpost_flow->title; ?></span>
				<input type="text" value="<?php echo $sparkpost_flow->title; ?>" class="flow_title_edit_input flow_title_input_<?php echo $sparkpost_flow->id; ?>"  flow_id="<?php echo $sparkpost_flow->id; ?>" flow_type="email" style="display:none">
				<a href="javascript:void(0)" class="flow_title_edit" flow_id="<?php echo $sparkpost_flow->id; ?>"><i class="fas fa-edit "></i></a>
				
				<?php if($sparkpost_flow->is_calendar_flow != 1){ ?>
					<span style="float:right" class="duplicate_flow_box"><a  class="duplicate_mail_flow_btn ajax_record_duplicate" data-toggle="modal" data-target="#popupDuplicateItem" item_id="<?=$sparkpost_flow->id;?>"   table_name="<?php echo $flow_table_name; ?>" item_title="<?=$sparkpost_flow->title;?>" section_type="full_width" form_action="admin/<?=$email_link_type?>/duplicate_form" redirect_path="admin/<?=$email_link_type?>">Duplicate Email Flow</a>
					
					<?php if($sparkpost_flow->id != 1){ ?>
						<a id="delitem_<?=$sparkpost_flow->id?>" class="duplicate_mail_flow_btn ajax_record_delete" title='Delete <?=$sparkpost_flow->title;?>' data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$sparkpost_flow->id;?>"   table_name="<?php echo $flow_table_name; ?>" item_title="<?=$sparkpost_flow->title;?>" section_type="little_row"><i class="fa fa-trash" ></i> Delete</a>
					<?php } ?>
					</span>
				<?php } ?>
				
				
				</div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<!--<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div> -->
					
				</div>
				
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							  <div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5 flow_title_<?php echo $sparkpost_flow->id; ?>">
								 <?php echo $sparkpost_flow->title; ?></h4>
								  <p class="total_results_text">You have <span class="total_alternating_full_width_row_<?php echo $sparkpost_flow->id; ?>"><?php echo !empty($sparkpost_templates['days_template'][$sparkpost_flow->id]) ? count($sparkpost_templates['days_template'][$sparkpost_flow->id]) : 0; ?></span> entries</p>
								</div>
							<?php if($sparkpost_flow->is_calendar_flow != 1){ ?>	
								<?php if(isset($sparkpost_templates['days_template'][$sparkpost_flow->id]) && count($sparkpost_templates['days_template'][$sparkpost_flow->id]) <= 6){ ?>
								<div>
								 <a href="admin/<?=$email_link_type;?>/add_template/<?php echo $sparkpost_flow->id; ?>" class="button_class btn btn-indigo ">Add New Template</a>
								</div>
								<?php } ?>
							<?php } ?>
							  </div>
							  
			<!-- ajax_record_sortable  class for sort templates--->				  
			<ul class=" alternating_full_width_row"  table_name="<?php echo $template_table_name; ?>" id="email_flow_<?php echo $sparkpost_flow->id; ?>">

			
			<?php
				$deleteBtnLimit = 1;
				$i = 1;
				foreach($sparkpost_templates['days_template'][$sparkpost_flow->id] as $row):
				
				?>
				

					<li   id="menu_<?=$row->id?>" class="full_width_row_<?php echo $row->id; ?> az-contact-info-header">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$i?>. </div>
								
									
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?=$row->title;?> </a>
								<?php if($sparkpost_flow->is_calendar_flow == 1){ ?>
								
								<em><?php echo isset($calendar_template_types[$row->calendar_template_type]) ? ' - '.$calendar_template_types[$row->calendar_template_type] : '';?></em>
								<?php }else{ ?>
								<em><?php echo isset($template_types[$row->template_type]) ? ' - '.$template_types[$row->template_type] : '';?></em>
								<em>
									<?php 
										if($row->template_type == "day_1"){
											echo '(Sent immediately)';
										}else{
											echo !empty($row->send_email_time) ? '('.date('h:i A', strtotime($row->send_email_time)).')' : '';
										}
									?>
								</em>
								<?php } ?>
								</h4>
							
							<?php if($active_api == "sparkpost_mail"){ ?>
								<p class="listing_form_instances_box" style="text-align: center;">
									<span class="single_line">
										<span class="heading">Template ID: <span class="form_instances"><?php echo $row->template_id; ?></span> </span>
									</span>
								
									<span class="sparkpost_unique_confirmed_opens single_line">
										<span class="heading">Unique Confirmed Opens: <span class="form_instances"><?php echo isset($metrics_records[$row->template_id]['count_unique_confirmed_opened']) ? $metrics_records[$row->template_id]['count_unique_confirmed_opened'] : 0; ?></span> </span>
									</span>
									
									
									<span class="new_line_span">
										<span class="heading">Sent <span class="form_instances"><?php echo isset($metrics_records[$row->template_id]['count_sent']) ? $metrics_records[$row->template_id]['count_sent'] : 0; ?></span> </span>
									</span>
									
									
									<span>
										<span class="heading">Accepted <span class="form_instances"><?php echo isset($metrics_records[$row->template_id]['count_accepted']) ? $metrics_records[$row->template_id]['count_accepted'] : 0; ?></span> </span>
									</span>
									
									
									<span>
										<span class="heading">Bounces <span class="form_instances"><?php echo isset($metrics_records[$row->template_id]['count_bounce']) ? $metrics_records[$row->template_id]['count_bounce'] : 0; ?></span> </span>
									</span>
									
								</p>
							<?php }elseif($active_api == "elastic_mail" && $active_local_email == 0){ ?>	
									<p class="listing_form_instances_box" style="text-align: center;">
								
									
									<span class="new_line_span">
										<span class="heading">Sent <span class="form_instances"><?php echo isset($trackingArr[$row->email_channel_name]['email_total']) ? $trackingArr[$row->email_channel_name]['email_total'] : 0; ?></span> </span>
									</span>
									
									
									<span>
										<span class="heading">Delivered <span class="form_instances"><?php echo isset($trackingArr[$row->email_channel_name]['delivered']) ? $trackingArr[$row->email_channel_name]['delivered'] : 0; ?></span> </span>
									</span>
									<span class="sparkpost_unique_confirmed_opens single_line">
										<span class="heading">Opened <span class="form_instances"><?php echo isset($trackingArr[$row->email_channel_name]['opened']) ? $trackingArr[$row->email_channel_name]['opened'] : 0; ?></span> </span>
									</span>
									
									
									<span>
										<span class="heading">Clicked <span class="form_instances"><?php echo isset($trackingArr[$row->email_channel_name]['clicked']) ? $trackingArr[$row->email_channel_name]['clicked'] : 0; ?> </span>
									</span>
									
									<span>
										<span class="heading">Bounces <span class="form_instances"><?php echo isset($trackingArr[$row->email_channel_name]['bounced']) ? $trackingArr[$row->email_channel_name]['bounced'] : 0; ?> </span>
									</span>
								</p>
							<?php } ?>
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							
							<?php if($i != 1){ ?>
								<a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="<?php echo $template_table_name; ?>"  is_new="0">
									<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->status == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->status == 1) ? 0 : 1;?>"><span></span>
									<input type="hidden" name="publish_type" value="<?php echo ($row->status == 1) ? 0 : 1;?>" class="publish_type" />
									</div>
								</a> &nbsp;
							<?php } ?>
							
							 <?php $edit_page_url = ($sparkpost_flow->is_calendar_flow != 1) ? 'edit_template' : 'edit_calendar_email_template'; ?>
							  <a href="admin/<?=$email_link_type;?>/<?php echo $edit_page_url; ?>/<?php echo $row->id; ?>" class="badge badge-primary">Edit</a>
							<?php if($sparkpost_flow->is_calendar_flow != 1){ ?>  
							  <a  class="badge badge-primary ajax_record_duplicate" data-toggle="modal" data-target="#popupDuplicateItem" item_id="<?=$row->id;?>"   table_name="<?php echo $template_table_name; ?>" item_title="<?=$row->title;?>" section_type="full_width" form_action="admin/<?=$email_link_type?>/duplicate_form" redirect_path="admin/<?=$email_link_type?>">Duplicate</a>
							<?php if($user_level == 1) {?>   
							  <?php //if($i > $deleteBtnLimit){ ?>
							 <a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="<?php echo $template_table_name; ?>" item_title="<?=$row->title;?>" section_type="full_width_row_<?php echo $sparkpost_flow->id; ?>">Delete</a>
							  <?php //} ?>
							<?php } ?>
							<?php } ?>
							
						</nav>



							</div>
						</div>
					</li>
<?php $i++; endforeach;?>	
								</ul>
				</div>
			
			<?php if(isset($sparkpost_templates['paid_template'][$sparkpost_flow->id]) && !empty($sparkpost_templates['paid_template'][$sparkpost_flow->id])){?>	
				<div class="az-content-body ">
					<div class="az-mail-header">
								<div style="margin-top:50px">
								  <h4 class="az-content-title mg-b-5">
								  <?php if($sparkpost_flow->is_calendar_flow == 1){ ?>
									 Cancel and Reschedule Template
								  <?php } else{ ?>
								  <?php echo str_replace('opt-ins','',strtolower($sparkpost_flow->title)) .' PAID TRIAL PURCHASED'; ?>
								  <?php } ?>
								  </h4>
								</div>
								
							  </div>
							  
			<!-- ajax_record_sortable  class for sort templates--->				  
			<ul class=" alternating_full_width_row"  table_name="<?php echo $template_table_name; ?>" id="email_flow_paid_trial<?php echo $sparkpost_flow->id; ?>">

			
			<?php
				$deleteBtnLimit = 1;
				$i = 1;
				foreach($sparkpost_templates['paid_template'][$sparkpost_flow->id] as $row):
				
				?>
				

					<li   id="menu_<?=$row->id?>" class="full_width_row_<?php echo $row->id; ?> az-contact-info-header">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$i?>. </div>
								
									
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?=$row->title;?> </a>
								<?php if($sparkpost_flow->is_calendar_flow == 1){ ?>  
									<em><?php echo isset($calendar_template_types[$row->template_type]) ? ' - '.$calendar_template_types[$row->template_type] : '';?></em>
								<?php }else{ ?>
									<em><?php echo isset($template_types[$row->template_type]) ? ' - '.$template_types[$row->template_type] : '';?></em>
								<?php } ?>
								</h4>
								
							<?php if($active_api == "sparkpost_mail"){ ?>
								<p class="listing_form_instances_box" style="text-align: center;">
									<span class="single_line">
										<span class="heading">Template ID: <span class="form_instances"><?php echo $row->template_id; ?></span> </span>
									</span>
								
									<span class="sparkpost_unique_confirmed_opens single_line">
										<span class="heading">Unique Confirmed Opens: <span class="form_instances"><?php echo isset($metrics_records[$row->template_id]['count_unique_confirmed_opened']) ? $metrics_records[$row->template_id]['count_unique_confirmed_opened'] : 0; ?></span> </span>
									</span>
									
									
									<span class="new_line_span">
										<span class="heading">Sent <span class="form_instances"><?php echo isset($metrics_records[$row->template_id]['count_sent']) ? $metrics_records[$row->template_id]['count_sent'] : 0; ?></span> </span>
									</span>
									
									
									<span>
										<span class="heading">Accepted <span class="form_instances"><?php echo isset($metrics_records[$row->template_id]['count_accepted']) ? $metrics_records[$row->template_id]['count_accepted'] : 0; ?></span> </span>
									</span>
									
									
									<span>
										<span class="heading">Bounces <span class="form_instances"><?php echo isset($metrics_records[$row->template_id]['count_bounce']) ? $metrics_records[$row->template_id]['count_bounce'] : 0; ?></span> </span>
									</span>
									
								</p>
							<?php }elseif($active_api == "elastic_mail" && $active_local_email == 0){ ?>
							
									<p class="listing_form_instances_box" style="text-align: center;">
								
									<span class="sparkpost_unique_confirmed_opens single_line">
										<span class="heading">Unique Confirmed Opens <span class="form_instances"><?php echo isset($trackingArr[$row->email_channel_name]['opened']) ? $trackingArr[$row->email_channel_name]['opened'] : 0; ?></span> </span>
									</span>
									
									
									<span class="new_line_span">
										<span class="heading">Sent <span class="form_instances"><?php echo isset($trackingArr[$row->email_channel_name]['email_total']) ? $trackingArr[$row->email_channel_name]['email_total'] : 0; ?></span> </span>
									</span>
									
									
									<span>
										<span class="heading">Delivered <span class="form_instances"><?php echo isset($trackingArr[$row->email_channel_name]['delivered']) ? $trackingArr[$row->email_channel_name]['delivered'] : 0; ?></span> </span>
									</span>
									
									<span>
										<span class="heading">Clicked <span class="form_instances"><?php echo isset($trackingArr[$row->email_channel_name]['clicked']) ? $trackingArr[$row->email_channel_name]['clicked'] : 0; ?> </span>
									</span>
									
									<span>
										<span class="heading">Bounces <span class="form_instances"><?php echo isset($trackingArr[$row->email_channel_name]['bounced']) ? $trackingArr[$row->email_channel_name]['bounced'] : 0; ?> </span>
									</span>
								</p>
							<?php } ?>	
								
								
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							
							<?php $edit_page_url = ($sparkpost_flow->is_calendar_flow != 1) ? 'edit_template' : 'edit_calendar_email_template'; ?>
							 
							
							  <a href="admin/<?=$email_link_type;?>/<?php echo $edit_page_url; ?>/<?php echo $row->id; ?>" class="badge badge-primary">Edit</a>
							  
							<!--  <a  class="badge badge-primary ajax_record_duplicate" data-toggle="modal" data-target="#popupDuplicateItem" item_id="<?=$row->id;?>"   table_name="<?php echo $template_table_name; ?>" item_title="<?=$row->title;?>" section_type="full_width" form_action="admin/<?=$email_link_type?>/duplicate_form" redirect_path="admin/<?=$email_link_type?>">Duplicate</a>-->
							
							<?php if($user_level == 1) {?> 
							<?php if($sparkpost_flow->is_calendar_flow != 1){ ?>    
							  <?php //if($i > $deleteBtnLimit){ ?>
							 <a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="<?php echo $template_table_name; ?>" item_title="<?=$row->title;?>" section_type="full_width_row_<?php echo $sparkpost_flow->id; ?>">Delete</a>
							  <?php //} ?> 
							<?php } ?>
							<?php } ?>
							
						</nav>



							</div>
						</div>
					</li>
<?php $i++; endforeach;?>	
								</ul>
				</div>
			<?php } ?>	
				
				
			</div>
		</div>
</div>
<?php } } ?>


<?php 
	//echo '<prE>twilio_sms_flows'; print_r($twilio_sms_flows); die;
	if(!empty($twilio_sms_flows) && $twilio_chat_api[0]->type == 1){ 
		$s_no = 1;
		foreach($twilio_sms_flows as $twilio_sms_flow){
			
?>
<h1 > &nbsp;&nbsp; </h1>


<div class="program_full_detail new_lisiting_block default_template sparkpost_email_flow_head" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label twilio_sms_flow_heading_box sparkpost_heading_area <?php echo ($twilio_sms_flow->id != 1) ? 'other_records' : ''; ?>" style="margin-top:0px !important" >
				<span class="flow_title_<?php echo $twilio_sms_flow->id; ?> flow_heading_span"><?php echo $twilio_sms_flow->title; ?></span>
				<input type="text" value="<?php echo $twilio_sms_flow->title; ?>" class="flow_title_edit_input flow_title_input_<?php echo $twilio_sms_flow->id; ?>"  flow_id="<?php echo $twilio_sms_flow->id; ?>"  flow_type="sms"  style="display:none">
				<a href="javascript:void(0)" class="flow_title_edit" flow_id="<?php echo $twilio_sms_flow->id; ?>"><i class="fas fa-edit "></i></a>
				
				<?php if($twilio_sms_flow->page_url != "appointment_calendar_sms"){ ?>
				<span style="float:right" class="dropdown_box duplicate_flow_box">
				
				<?php if(!empty($pages_list)){ ?>
					<select class="field page_list_dropdown flow_page_url"  flow_id="<?php echo $twilio_sms_flow->id; ?>">
						
						<?php if($s_no == 1){ ?>
							<option value="all_forms"  <?php echo ($twilio_sms_flow->page_url == "all_forms") ? 'selected=selected' : ''; ?>>All Forms</option>
						<?php }else{ ?>
							<option value="">--Select Page--</option>
							<?php foreach($pages_list as $key => $pages){ ?>
								<option value=""><?php echo isset($form_types_list[$key]) ? $form_types_list[$key] : ''; ?></option>
								<?php foreach($pages as $url => $page_name){ 
										$page_url = !empty($twilio_sms_flow->action_id) ? $twilio_sms_flow->page_url.'~'.$twilio_sms_flow->action_id : $twilio_sms_flow->page_url;
										
								?>
									<option value="<?php echo $url; ?>" <?php echo ($page_url == $url) ? 'selected=selected' : ''; ?>><?php echo $page_name; ?></option>
								<?php } ?>
							<?php } ?>
						<?php } ?>
					</select>
				<?php } ?>
				<a  class="duplicate_mail_flow_btn ajax_record_duplicate" data-toggle="modal" data-target="#popupDuplicateItem" item_id="<?=$twilio_sms_flow->id;?>"   table_name="twilio_sms_flows" item_title="<?=$twilio_sms_flow->title;?>" section_type="full_width" form_action="admin/<?=$link_type?>/duplicate_form" redirect_path="admin/<?=$link_type?>">Duplicate SMS Flow</a>
				
				<?php if($s_no != 1){ ?>
					<a id="delitem_<?=$twilio_sms_flow->id?>" class="duplicate_mail_flow_btn ajax_record_delete" title='Delete <?=$twilio_sms_flow->title;?>' data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$twilio_sms_flow->id;?>"   table_name="twilio_sms_flows" item_title="<?=$twilio_sms_flow->title;?>" section_type="little_row"><i class="fa fa-trash" ></i> Delete</a>
				<?php } ?>
				</span>
				<?php } ?>
				
				</div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5" style="clear:both">
					<!--<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div> -->
					
				</div>
				
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							  <div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5 flow_title_<?php echo $twilio_sms_flow->id; ?>">
								 <?php echo $twilio_sms_flow->title; ?></h4>
								  <p class="total_results_text">You have <span class="total_alternating_full_width_row_<?php echo $twilio_sms_flow->id; ?>"><?php echo !empty($twilio_sms_templates['days_template'][$twilio_sms_flow->id]) ? count($twilio_sms_templates['days_template'][$twilio_sms_flow->id]) : 0; ?></span> entries</p>
								</div>
								<?php 
								
								$sms_template_limit = $this->query_model->getTwilioSmsTemplateLimit();
								
								if(isset($twilio_sms_templates['days_template'][$twilio_sms_flow->id]) && count($twilio_sms_templates['days_template'][$twilio_sms_flow->id]) < $sms_template_limit){ ?>
								<div>
								 <a href="admin/<?=$link_type;?>/add_template/<?php echo $twilio_sms_flow->id; ?>" class="button_class btn btn-indigo ">Add New Template</a>
								</div>
								<?php } ?>
							  </div>
							  
			<!-- ajax_record_sortable  class for sort templates--->				  
			<ul class=" alternating_full_width_row"  table_name="tbl_twilio_sms_templates" id="sms_flow_<?php echo $twilio_sms_flow->id; ?>">

			
			<?php
				$deleteBtnLimit = 1;
				$i = 1;
				foreach($twilio_sms_templates['days_template'][$twilio_sms_flow->id] as $row):
				
				/*$cls_automated_sms = 'not_sms_flow_automated';
				$automated_templates = array('day_1','day_2','day_3');
				
				if(in_array($row->template_type, $automated_templates)){
					$cls_automated_sms = 'sms_flow_automated';
				}*/
				
				?>
				

					<li   id="menu_<?=$row->id?>" class="full_width_row_<?php echo $row->id; ?> az-contact-info-header <?php // echo $cls_automated_sms; ?>">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$i?>. </div>
								
									
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?=$row->title;?> </a>
								<?php if($twilio_sms_flow->page_url == "appointment_calendar_sms"){ ?> 
									<em><?php echo isset($calendar_template_types[$row->calendar_template_type]) ? ' - '.$calendar_template_types[$row->calendar_template_type] : '';?></em>
								 <?php }else{ ?>
									<em><?php echo isset($template_types[$row->template_type]) ? ' - '.$template_types[$row->template_type] : '';?></em>
								
									<em>
										<?php 
											if($row->template_type == "day_1"){
												echo '(Sent immediately)';
											}else{
												echo !empty($row->send_sms_time) ? '('.date('h:i A', strtotime($row->send_sms_time)).')' : '';
											}
										?>
									</em>
								 <?php } ?>
								</h4>
								
								
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							
							<?php if($i != 1){ ?>
								<a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="tbl_twilio_sms_templates"  is_new="0">
									<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->status == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->status == 1) ? 0 : 1;?>"><span></span>
									<input type="hidden" name="publish_type" value="<?php echo ($row->status == 1) ? 0 : 1;?>" class="publish_type" />
									</div>
								</a> &nbsp;
							<?php } ?>
							
							 <?php $edit_page_url = ($twilio_sms_flow->page_url != "appointment_calendar_sms") ? 'edit_template' : 'edit_calendar_sms_template'; ?>
							  <a href="admin/<?=$link_type;?>/<?php echo $edit_page_url; ?>/<?php echo $row->id; ?>" class="badge badge-primary">Edit</a>
							 <?php if($twilio_sms_flow->page_url != "appointment_calendar_sms"){ ?> 
							  <a  class="badge badge-primary ajax_record_duplicate" data-toggle="modal" data-target="#popupDuplicateItem" item_id="<?=$row->id;?>"   table_name="tbl_twilio_sms_templates" item_title="<?=$row->title;?>" section_type="full_width" form_action="admin/<?=$link_type?>/duplicate_form" redirect_path="admin/<?=$link_type?>" total_records="<?php echo !empty($twilio_sms_templates['days_template'][$twilio_sms_flow->id]) ? count($twilio_sms_templates['days_template'][$twilio_sms_flow->id]) : 0; ?>">Duplicate</a>
							
							<?php if($user_level == 1) {?>
							  <?php if($row->template_type != "day_1"){ ?>
							 <a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbl_twilio_sms_templates" item_title="<?=$row->title;?>" section_type="full_width_row_<?php echo $twilio_sms_flow->id; ?>">Delete</a>
							  <?php } ?>
							 <?php } ?>
							<?php } ?>
							
						</nav>



							</div>
						</div>
					</li>
<?php $i++; endforeach;?>	
								</ul>
				</div>
			
			<?php if(isset($twilio_sms_templates['other_templates'][$twilio_sms_flow->id]) && !empty($twilio_sms_templates['other_templates'][$twilio_sms_flow->id])){?>	
				<div class="az-content-body ">
					<div class="az-mail-header">
								<div style="margin-top:50px">
								  <h4 class="az-content-title mg-b-5">
								  <?php echo ($twilio_sms_flow->page_url != "appointment_calendar_sms") ? 'Paid / Free Trial and Admin' : 'Cancel and Reschedule ' ?> Template</h4>
								</div>
								
							  </div>
							  
			<!-- ajax_record_sortable  class for sort templates--->				  
			<ul class=" alternating_full_width_row"  table_name="tbl_twilio_sms_templates" id="email_flow_paid_trial<?php echo $twilio_sms_flow->id; ?>">

			
			<?php
				$deleteBtnLimit = 1;
				$i = 1;
				foreach($twilio_sms_templates['other_templates'][$twilio_sms_flow->id] as $row):
				
				?>
				

					<li   id="menu_<?=$row->id?>" class="full_width_row_<?php echo $row->id; ?> az-contact-info-header">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$i?>. </div>
								
									
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?=$row->title;?> </a>
								<?php if($twilio_sms_flow->page_url == "appointment_calendar_sms"){ ?> 
									<em><?php echo isset($calendar_template_types[$row->calendar_template_type]) ? ' - '.$calendar_template_types[$row->calendar_template_type] : '';?></em>
								 <?php }else{ ?>
								<em><?php echo isset($template_types[$row->template_type]) ? ' - '.$template_types[$row->template_type] : '';?></em>
								 <?php } ?>
								</h4>
								
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							
							<?php //if($user_level == 1) {?> 
								 <?php $edit_page_url = ($twilio_sms_flow->page_url != "appointment_calendar_sms") ? 'edit_template' : 'edit_calendar_sms_template'; ?>
							  <a href="admin/<?=$link_type;?>/<?php echo $edit_page_url; ?>/<?php echo $row->id; ?>" class="badge badge-primary">Edit</a>
							  
							<!--  <a  class="badge badge-primary ajax_record_duplicate" data-toggle="modal" data-target="#popupDuplicateItem" item_id="<?=$row->id;?>"   table_name="tbl_twilio_sms_templates" item_title="<?=$row->title;?>" section_type="full_width" form_action="admin/<?=$link_type?>/duplicate_form" redirect_path="admin/<?=$link_type?>">Duplicate</a>
							  
							  <?php //if($i > $deleteBtnLimit){ ?>
							 <a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbl_twilio_sms_templates" item_title="<?=$row->title;?>" section_type="full_width_row_<?php echo $twilio_sms_flow->id; ?>">Delete</a>
							  <?php //} ?>-->
							<?php //} ?>
							
						</nav>



							</div>
						</div>
					</li>
<?php $i++; endforeach;?>	
								</ul>
				</div>
			<?php } ?>	
				
				
			</div>
		</div>
</div>
<?php $s_no++; } } ?>
</div>	
	<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />	
	</div>			

		
</div>
</div>
</div>
</div>
</div>

<script>
	$(document).ready(function(){
		$('body').on('click','.flow_title_edit',function(){
			var flow_id = $(this).attr('flow_id');
			
			$('.flow_title_input_'+flow_id).toggle('show');
			$('.flow_title_'+flow_id).toggle('hide');
			$(this).parent().toggleClass( "show_input_box" );
			
		})
		
		$('body').on('keyup','.flow_title_edit_input',function(){
			var flow_id = $(this).attr('flow_id');
			var flow_type = $(this).attr('flow_type');
			var new_title = $(this).val();
			var action_url = "admin/sparkpost_mail/ajax_update_flow_title";
			if(flow_type == "sms"){
				action_url = "admin/twilio_smsflow/ajax_update_flow_title";
			}
			$.ajax({ 					
			type: 'POST',						
			url: action_url,						
			data: { flow_id : flow_id,title:new_title,'action':'update_title'}					
			}).done(function(msg){ 
			if(msg == 1){
				$('.flow_title_'+flow_id).html(new_title);
			}
			else{
				alert("Oops! Something went wrong!");
				return false;
						
			}
		});
		})
		
		
		/*$( ".flow_title_edit_input" ).mouseout(function() {
			$.each($('.flow_title_edit'),function(){
				var flow_id = $(this).attr('flow_id');
			
				$('.flow_title_input_'+flow_id).hide();
				$('.flow_title_'+flow_id).show();
			})
		});*/
		
		
	})
</script>
<?php $this->load->view("admin/include/footer");?>
