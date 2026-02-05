<?php $this->load->view("admin/include/header"); ?>

<link rel="stylesheet" href="<?=base_url();?>css/blue/style.css" type="text/css" media="print, projection, screen" />
<link href="<?=base_url();?>assets_admin/lib/lightslider/css/lightslider.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/css/sms-campaigns.css?v=<?php echo time(); ?>" rel="stylesheet">
<style>
	.mainCheckbox{margin-left: -5px;}
	.checkbox_th{}
	.checkbox_th a{float: right; !important}
	#ui-datepicker-div{z-index: 9999 !important;}
	.export_custom_daterange_box .form-control{width: 100% !important;}
	.loading-img{width:50px}
	.lead_source_facebook{border: 1px solid #ee2f36;background: #ee2f36;color: #fff;border-radius: 0px;margin-top: 5px;width: 80px;border-radius: 5px;}
	.campaign_created_box p{color: #333;font-size: 13px;text-align: center;}
	.campaign_created_box .label_heading{color: #333333de !important;font-weight: bold;}
</style>
<?php 
	$readonly = "readOnly=true";
?>


<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page user_attendance_page rank_traker_api_page order_listing_page all_lead_page bulk-sms-campaign-page" >
	
	   <div class="row row-sm program-cat-page" style="clear:both">
	  
		<?php $this->load->view("admin/bulk-sms/sidebar"); ?>
		
         <div class="col-sm-10 col-xl-10 az-content-body-contacts">
				<div class="card pd-sm-20 edit-form">

					<div class="gen-holder">
						<div class="gen-panel searchbox">

							<div class="mb-3 main-content-label ">
								<?=$title?> : <span class="group_name_heading"><?php  echo $campaign->title ; ?></span>
								<span style="float:right">
								
									<a href="<?php echo base_url(); ?>admin/bulk-sms/campaign/report/<?php  echo $campaign->unique_id ; ?>" class="view-report-campaign"> Report</a>
									
									<a href="javascript:void(0);" class="duplicate_campaign" data-toggle="modal" data-target="#popupDuplicateRecord" item_id="<?php  echo $campaign->id ; ?>"   table_name="bulk_sms_campaigns" item_title="<?php  echo $campaign->title ; ?>" category_id="" section_type="full_width" form_action="admin/bulk_sms/duplicate_campaign"> Duplicate Campaign</a>
									
									<a href="javascript:void(0);" class="delete_campaign " data-toggle="modal" data-target="#popupDeleteItem" item_id="<?php  echo $campaign->id ; ?>"   table_name="bulk_sms_campaigns" item_title="<?php  echo $campaign->title ; ?>"  section_type="little_row"> Delete</a>
								
								</span>
								</div>




							<div class="clearfix"></div>

		<div class="az-content-body-left online_dojo_users_list">


			<div class="row table_box">

				<div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
				<form id="campaignSaveForm" method="post" action="<?php echo base_url().'admin/bulk-sms/campaign/save' ?>">
					<?php if($campaign->is_start_campaign == 1){ ?>
						<?php 
						
							$last_schedular_record = $this->query_model->getBySpecific('bulk_sms_campaign_schedulers','id',$campaign->last_scheduler_id);
							$is_campaign_complated = (isset($last_schedular_record[0]->is_scheduler_runned) && $last_schedular_record[0]->is_scheduler_runned == 1) ? 1 : 0;
						?>
						<div class="row submit_btn_box campaign_completed_box" style="margin-top: -10px;margin-right: 0px;">
							<div class="col-sm-12 col-xl-12 ">
								<div class="col-sm-4 col-xl-4 float-left campaign_created_box">
									<p class="label_heading">Campaign Created </p><p><?php echo date('d M, Y h:i A',strtotime($campaign->created)); ?></p>
									
								</div>
								<div class="col-sm-4 col-xl-4 float-left ">
									<p><?php echo ($is_campaign_complated == 1) ? 'This Campaign is now complete.' : 'This Campaign is in progress.'; ?></p>
								</div>
								<div class="col-sm-4 col-xl-4 float-left campaign_created_box">
								<?php if(isset($schedular_runned['first_schedular_date']) && !empty($schedular_runned['first_schedular_date'])){ ?>
									<div class="<?php echo (isset($schedular_runned['last_schedular_date']) && !empty($schedular_runned['last_schedular_date'])) ? 'col-sm-6 col-xl-6' : 'col-sm-12 col-xl-12';  ?> float-left campaign_created_box">
										
											<p class="label_heading">Campaign Started  </p><p> <?php echo date('d M, Y h:i A',strtotime($schedular_runned['first_schedular_date'])); ?></p>
										
									</div>
									<?php } ?>
									
									<?php if(isset($schedular_runned['last_schedular_date']) && !empty($schedular_runned['last_schedular_date'])){ ?>
									<div class="col-sm-6 col-xl-6 float-left campaign_created_box">
										
											<p class="label_heading">Campaign Completed  </p><p> <?php echo date('d M, Y h:i A',strtotime($schedular_runned['last_schedular_date'])); ?></p>
										
									</div>
									<?php } ?>
								</div>
							</div>
						</div>
					<?php } ?>
					
					<div id="campaign_form_content" class="campaign_form_content" style="opacity: .7;">
						<div class="row custom-section">
							<div class="col-sm-12 col-xl-12 heading-box">
								<h2 class="sub_heading">Contact Info:</h2>
							</div>
							<div class="col-sm-12 col-xl-12 form_group_section">
								<div class="form-row">
									<div class="col-sm-12 col-xl-12">
									  <label>Campaign Name <span class="required_sign">*</span></label>
									  <input type="text" class="form-control required_field_campaign" name="name"  value="<?php echo $campaign->title ?>" <?php echo $readonly; ?> required>
									</div>
								</div>
								<div class="form-row">
									<div class="col-sm-12 col-xl-12">
									  <label>Campaign Description <span class="required_sign">*</span></label>
									  <input type="text" class="form-control required_field_campaign" name="description"  value="<?php echo $campaign->description ?>"  <?php echo $readonly; ?>  required>
									</div>
								</div>
								
							<!--	<div class="form-check">
								  <input class="form-check-input" type="checkbox" name="stop_campaign_after_msg" value="1" id="flexCheckDefault" <?php echo ($campaign->stop_campaign_after_msg == 1) ? 'checked=checked' : ''; ?>>
								  <label class="form-check-label" for="flexCheckDefault">
									Remove contact from campaign if they send you a message.
								  </label>
								</div> -->
								
								
								<div class="campaign_contacts_section">
									<div class="col-sm-12 col-xl-12 top_area">
									  <div class="box">
										  <a href="javascript:void(0)" class="add_contacts_to_group_btn" >
											<div class="campaign_total_records_box"></div>
										  
										  </a>
									  </div>
									</div>
									<!--<div class="col-sm-12 col-xl-12 bottom_area">
									  <div class="box"><p> <a href="javascript:void(0)" class="add_contacts_to_group_btn"  role="button"  data-toggle="modal" data-target="#addContactsToCampaignPopup"  ><i class="fas fa-edit" aria-hidden="true"></i> Edit</a></p></div>
									</div> -->
								</div>
								
							</div>
						</div>
						<div class="row " style="margin-top:50px">
							<h2></h2>
						</div>
						<div class="row ">
							<div class="col-sm-12 col-xl-12 start_campaign_box">
								<p><span class="text">Start of Campaign</span></p>
							</div>
						</div>
						<div class="row schedular_plus_box">
							<div class="col-sm-12 col-xl-12 start_campaign_box">
								<p class="line-box"><span class="vertical-line-icon" ></span></p>
								<p class="icon-box"><a href="javascript:void(0)" class="add_more_schedular_btn<?php echo ($campaign->is_start_campaign == 1) ? '-inactive' : ''; ?>" append_type="before"><i class="fa fa-plus" aria-hidden="true"></i></a></p>
								<p class="line-box"><span class="vertical-line-icon" ></span></p>
							</div>
						</div>
						<!--<div id="new_before_scheduler_box"></div>-->
						<?php 
							
							if(!empty($campaign_schedulers)){ 
								$n = 1;
								foreach($campaign_schedulers as $scheduler){
									
									$scheduler_date = date('m/d/Y', strtotime($scheduler->scheduler_datetime));
									$scheduler_time =  date('h:i A', strtotime($scheduler->scheduler_datetime));
									$scheduler_hour =  date('H', strtotime($scheduler->scheduler_datetime));
									$scheduler_minute =  date('i', strtotime($scheduler->scheduler_datetime));
									
						?>
						<div class="row custom-section schedular_box campaign_schedular_<?php echo $n; ?>">
							<div class="col-sm-12 col-xl-12 heading-box">
								<h2 class="sub_heading"><span class="message_heading schedular_title_<?php echo $n; ?>"><?php echo !empty($scheduler->title) ? $scheduler->title : 'Text Message '.$n; ?></span> 
								<span class="icons_box">
									<!--<a href="javascript:void(0)" class="icon trash remove_scheduler"  number="<?php echo $n; ?>" scheduler_id="<?php echo $scheduler->id; ?>" campaign_id="<?php echo $campaign->id; ?>"><i class="fa fa-trash"></i></a> -->
									<a href="javascript:void(0)" class="icon angle hide_show_schedular_box" number="<?php echo $n; ?>" display_type="show"><i class="fa fa-angle-down"></i></a>
								</span>
								</h2>
							</div>
							<div class="col-sm-12 col-xl-12 form_group_section schedular_form_box">
								
								<div class="form-row">
									<div class="col-sm-6 col-xl-6 multi_button ">
									  <a href="javascript:void(0)" class=" <?php echo ($scheduler->type == 'immediate') ? 'active' : ''; ?>">Immediate</a>
									</div>
									<div class="col-sm-6 col-xl-6 multi_button">
									  <a href="javascript:void(0)" class="  <?php echo ($scheduler->type == 'schedule') ? 'active' : ''; ?>">Schedule</a>
									</div>
									
									
								</div>
								<div class="form-row schedular_extra_field_box_<?php echo $n; ?>" style="display:<?php echo ($scheduler->type == 'schedule') ? 'inline-flex' : 'none'; ?>">
								
									<div class="col-sm-6 col-xl-6">
									  <label>Scheduler Date <span class="required_sign">*</span></label>
									  <input type="text"  name="scheduler_data[<?php echo $n; ?>][scheduler_date]" class="field schedular_date" id="schedular_date_<?php echo $n; ?>"  placeholder="mm/dd/yyyy" maxlength="10"  <?php echo $readonly; ?>  value="<?php echo $scheduler_date; ?>"/>
									</div>
									<!-- 
									<div class="col-sm-3 col-xl-3">
									  <label>Hours<span class="required_sign">*</span></label>
									  <input type="text" name="scheduler_data[<?php echo $n; ?>][scheduler_time]" class="schedular_time" id="schedular_time_<?php echo $n; ?>" class="field" placeholder="h:i A"  value="<?php echo $scheduler_time; ?>"/>
									</div>
									--->
									
									<div class="col-sm-3 col-xl-3">
									  <label>Hour<span class="required_sign">*</span></label>
									  <select class="field" name="scheduler_data[<?php echo $n; ?>][scheduler_time_hour]"  <?php echo $readonly; ?> >
									  <?php 
											$hours = $this->custom_functions_model->get_hours_time_list(); 
											foreach($hours as $hour){
										?>
										<option value="<?php echo $hour; ?>" <?php echo ($scheduler_hour == $hour) ? 'selected=selected' : ''; ?>><?php echo $hour; ?></option>
										<?php } ?>
									  </select>
									</div>
									<div class="col-sm-3 col-xl-3">
									  <label>Minute<span class="required_sign">*</span></label>
									  <select class="field" name="scheduler_data[<?php echo $n; ?>][scheduler_time_minute]"  <?php echo $readonly; ?> >
									  <?php 
										$minutes = $this->custom_functions_model->get_minutes_time_list(); 
										foreach($minutes as $minute){
									?>
										<option value="<?php echo $minute; ?>" <?php echo ($scheduler_minute == $minute) ? 'selected=selected' : ''; ?>><?php echo $minute; ?></option>
										<?php } ?>
									  </select>
									</div>
								</div>
							
								
								<div class="form-row ">
									<div class="col-sm-12 col-xl-12">
									  <label>Message Name for Reference <span class="required_sign">*</span></label>
									  <input type="text" class="form-control required_field_campaign campaign_message_title" number="<?php echo $n; ?>" name="scheduler_data[<?php echo $n; ?>][title]"  value="<?php echo $scheduler->title ?>" <?php echo $readonly; ?>  required>
									</div>
								</div>
								<div class="form-row">
									<div class="col-sm-12 col-xl-12">
									  <label>Message Body <span class="required_sign">*</span></label>
									  
									  <textarea class="form-control" rows="5" name="scheduler_data[<?php echo $n; ?>][message]"  <?php echo $readonly; ?>  required><?php echo $scheduler->message ?></textarea>
									</div>
								</div>
								
								<!--<div class="msg_keyword_box">
									<a href="javascript:void(0)" class="campaign_msg_keyword_btn show_campaign_msg_varibles">Click here to view >> Dynamic variables</a>
									<a href="javascript:void(0)" class="campaign_msg_keyword_btn hide_campaign_msg_varibles"  style="display:none">Click here to view >> Dynamic variables</a>
									</div>
											<div class="campaign_msg_keywords_list" style="display:none">
												<div class="row">
												<?php 
													$variablesArr = array(	
																		'Common' => array('FIRSTNAME','LASTNAME','EMAIL','PHONE'),
																		'School and Contact'=> array('SITE_TITLE','SCHOOL_OWNER_NAME','SCHOOL_URL','CONTACT_NAME','CONTACT_ADDRESS','CONTACT_SUITE','CONTACT_CITY','CONTACT_STATE','CONTACT_ZIP','CONTACT_PHONE','SCHOOL_FACEBOOK_URL')
																	);
												?>
												<?php 
												$i = 0;
												foreach($variablesArr as $key => $variables){
													 foreach($variables as $variable){
												?>
													<div class="col-sm-4 col-xl-4 float-left single_keyword">
														<p>#<?php echo $variable; ?></p>
													</div>
												<?php } $i++;  }  ?>
											</div>
											
										</div>--->
								
								<input type="hidden" class="scheduler_type_hidden scheduler_type_<?php echo $n; ?>" name="scheduler_data[<?php echo $n; ?>][type]" value="<?php echo $scheduler->type; ?>">
								<input type="hidden" class="" name="scheduler_data[<?php echo $n; ?>][is_new_scheduler]" value="0">
								<input type="hidden" class="" name="scheduler_data[<?php echo $n; ?>][scheduler_id]" value="<?php echo $scheduler->id ?>">
								
							</div>
						</div>
						
						<?php $append_type = (count($campaign_schedulers) == $n) ? 'after' : 'before'; ?>
						<div class="row schedular_plus_box">
							<div class="col-sm-12 col-xl-12 start_campaign_box">
								<p class="line-box"><span class="vertical-line-icon" ></span></p>
								<p class="icon-box"><a href="javascript:void(0)" class="add_more_schedular_btn<?php echo ($campaign->is_start_campaign == 1) ? '-inactive' : ''; ?>" append_type="<?php echo $append_type; ?>"><i class="fa fa-plus" aria-hidden="true"></i></a></p>
								<p class="line-box"><span class="vertical-line-icon" ></span></p>
							</div>
						</div>
						<?php $n++; }  }  ?>
						<div class="row ">
							<div class="col-sm-12 col-xl-12 start_campaign_box">
								<p><span class="text">End of Campaign</span></p>
							</div>
						</div>
						
					</div>
					<?php if($campaign->is_start_campaign == 0){ ?>
						<div class="row submit_btn_box">
							<div class="col-sm-12 col-xl-12 ">
								<div class="col-sm-6 col-xl-6 float-left left_btn" style="text-align:right">
									<input type="hidden" class="" name="campaign_id" value="<?php echo $campaign->id ?>">
									<input type="submit" class="btn btn-az-primary" name="submit_btn" value="Save">
								</div>
								<div class="col-sm-6 col-xl-6 float-left right_btn">
									<input type="submit" class="btn btn-az-primary save_and_start_camp_btn"  name="submit_btn" value="Save & Start Campaign">
								</div>
							</div>
						</div>
					<?php }else{?>
						<?php 
						
							$last_schedular_record = $this->query_model->getBySpecific('bulk_sms_campaign_schedulers','id',$campaign->last_scheduler_id);
							$is_campaign_complated = (isset($last_schedular_record[0]->is_scheduler_runned) && $last_schedular_record[0]->is_scheduler_runned == 1) ? 1 : 0;
						?>
						<div class="row submit_btn_box campaign_completed_box">
							<div class="col-sm-12 col-xl-12 ">
								<p><?php echo ($is_campaign_complated == 1) ? 'This Campaign is now complete.' : 'This Campaign is in progress.'; ?></p>
							</div>
						</div>
					<?php } ?>
					</form>
				</div>
			</div>

		</div>
						</div>


					</div>
				</div>
			</div>
</div>
</div>

	</div>
	

<div class="modal fade slide_model_popup" id="addContactsToCampaignPopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
  <div class="modal-dialog modal-dialog-slideout" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title main-heading">Add <span class="request_type_heading">contacts</span> to "<?php echo $campaign->title; ?>" campaign</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="fa fa-times" aria-hidden="true"></i>
        </button>
      </div>
      <div class="modal-body form_main_box">
        <div class="col-sm-12 col-xl-12">
			<div class="col-sm-12 col-xl-12 top_buttons"><a href="javascript:void(0)" class="record_button_type active" request_type="contacts">Contacts</a><a href="javascript:void(0)" class="record_button_type" request_type="groups">Groups</a></div>
			
			
			<div class="campaign_contacts_records">
				<form id="allGroupContactsForm" method="post" action="">
							
					<table id="records_table" class=" table ">
						<thead>
						
						   <?php //if($user_level == 1){ ?>
							<th  class="wd-5p checkbox_th" style="width: 3% !important;"><input type="checkbox" class="mainContactCheckbox "></th>
						   <?php //} ?>
							<th class="wd-5p serial_number">S.No</th>
							<th class="wd-5p">Name</th>
							<th class="wd-5p">Phone</th>
							<th class="wd-10p">Action</th>
						</thead>
						<tbody>
					
					</tbody>
				</table>
				<input type="hidden" id="current_campaign_id" name="campaign_id" value="<?php echo $campaign->id; ?>" >
				</form>
			</div>
			
			<div class="campaign_group_records" style="display:none">
				<form id="allGroupsForm" method="post" action="">
							
					<table id="groups_record_table" class=" table ">
						<thead>
						
						   <?php //if($user_level == 1){ ?>
							<th  class="wd-5p checkbox_th" style="width: 3% !important;"><input type="checkbox" class="mainGroupCheckbox "></th>
						   <?php //} ?>
							<th class="wd-5p serial_number">S.No</th>
							<th class="wd-5p">Group Name</th>
							<th class="wd-5p">Contact Counts</th>
							<th class="wd-10p">Action</th>
						</thead>
						<tbody>
					
					</tbody>
				</table>
				<input type="hidden" id="current_campaign_id" name="campaign_id" value="<?php echo $campaign->id; ?>" >
				</form>
			</div>
		</div>
      </div>
    </div>
  </div>
</div>
	
	
<input type="hidden" class="month_record" value="<?php echo isset($_GET['date']) ? $_GET['date'] : ''; ?>">

<?php //$this->load->view("admin/include/conf_delete_item"); ?>

<div class="custom-alert success" style="display:none"></div>


<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
<input type="hidden" class="totalSchedulars" value="<?php echo !empty($campaign_schedulers) ? count($campaign_schedulers) : 1 ?>"  />

<script src="<?=base_url();?>assets_admin/lib/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>

<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>

<input type="hidden" class="current_group_id" value="<?php //echo $group_detail->id; ?>" >	
<script src="color_overlay_opacity_pickier/js/spectrum.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="color_overlay_opacity_pickier/css/spectrum.css">

<script>


$(window).load(function(){
	
	get_top_group_lists();
	//get_group_sidebar_list();
	get_campaign_total_records();
	
})


	$(document).ready(function(){
		
			
		
		$('body').on('click','.add_contacts_to_group_btn', function(){
				$('.mainGroupCheckbox').prop('checked',false);
				$('.mainContactCheckbox').prop('checked',false);
				
				ajaxGetAllContacts('start_page');
				ajaxGetAllGroups('start_page');
		})
		
		
		 initializeDateTimePickers();
		$('body').on('click','.hide_show_schedular_box',function(){
			var number = $(this).attr('number');
			var display_type = $(this).attr('display_type');
			
			if(display_type == "show"){
				$(this).attr('display_type','hide');
				$('.campaign_schedular_'+number).find('.schedular_form_box').hide();
				$(this).html('<i class="fa fa-angle-right"></i>');
			}else{
				$(this).attr('display_type','show');
				$('.campaign_schedular_'+number).find('.schedular_form_box').show();
				$(this).html('<i class="fa fa-angle-down"></i>');
			}
		})
		
		$('body').on('keyup','.campaign_message_title',function(){
			var number = $(this).attr('number');
			var title = $(this).val();
			if(title != ""){
				$('.schedular_title_'+number).html(title);
			}else{
				$('.schedular_title_'+number).html('Text Message '+ number);
			}
		})
		
		$('body').on('click','.add_more_schedular_btn',function(){
			var append_type = $(this).attr('append_type');
			//totalSchedulars
			var totalSchedulars = $('.totalSchedulars').val();
			var number = parseInt(totalSchedulars) + Number(1);
			$('.totalSchedulars').val(number);
			
			var before_button_html = '<div class="row schedular_plus_box"><div class="col-sm-12 col-xl-12 start_campaign_box"><p class="line-box"><span class="vertical-line-icon" ></span></p><p class="icon-box"><a href="javascript:void(0)" class="add_more_schedular_btn" append_type="before"><i class="fa fa-plus" aria-hidden="true"></i></a></p><p class="line-box"><span class="vertical-line-icon" ></span></p></div></div>';
			
			var after_button_html = '<div class="row schedular_plus_box"><div class="col-sm-12 col-xl-12 start_campaign_box"><p class="line-box"><span class="vertical-line-icon" ></span></p><p class="icon-box"><a href="javascript:void(0)" class="add_more_schedular_btn" append_type="before"><i class="fa fa-plus" aria-hidden="true"></i></a></p><p class="line-box"><span class="vertical-line-icon" ></span></p></div></div>';
			
			var scheduler_html = '<div class="row custom-section schedular_box campaign_schedular_'+number+'"><div class="col-sm-12 col-xl-12 heading-box"><h2 class="sub_heading"><span class="message_heading schedular_title_'+number+'">Text Message  '+number+'</span><span class="icons_box"><a href="javascript:void(0)" class="icon trash remove_scheduler" number="'+number+'" scheduler_id=""  campaign_id=""><i class="fa fa-trash"></i></a><a href="javascript:void(0)" class="icon angle hide_show_schedular_box" number="'+number+'" display_type="show"><i class="fa fa-angle-down"></i></a></span></h2></div><div class="col-sm-12 col-xl-12 form_group_section schedular_form_box"><div class="form-row"><div class="col-sm-6 col-xl-6 multi_button "><a href="javascript:void(0)" class="schedular_action_btn " action_type="immediate"  number="'+number+'">Immediate</a></div><div class="col-sm-6 col-xl-6 multi_button"><a href="javascript:void(0)" class="schedular_action_btn active" action_type="schedule"  number="'+number+'">Schedule</a></div></div><div class="form-row schedular_extra_field_box_'+number+'"><div class="col-sm-6 col-xl-6"><label>Scheduler Date <span class="required_sign">*</span></label><input type="text" value="" name="scheduler_data['+number+'][scheduler_date]" class="field schedular_date" id="schedular_date_'+number+'"placeholder="mm/dd/yyyy" maxlength="10"/></div><div class="col-sm-3 col-xl-3"><label>Hours<span class="required_sign">*</span></label><select class="field" name="scheduler_data['+number+'][scheduler_time_hour]" ><?php $hours = $this->custom_functions_model->get_hours_time_list(); foreach($hours as $hour){?><option value="<?php echo $hour; ?>"><?php echo $hour; ?></option><?php } ?> </select></div><div class="col-sm-3 col-xl-3"> <label>Minuted<span class="required_sign">*</span></label><select class="field" name="scheduler_data['+number+'][scheduler_time_minute]" ><?php $minutes = $this->custom_functions_model->get_minutes_time_list(); foreach($minutes as $minute){?><option value="<?php echo $minute; ?>"><?php echo $minute; ?></option><?php } ?></select></div></div><div class="form-row "><div class="col-sm-12 col-xl-12"><label>Message Name for Reference <span class="required_sign">*</span></label> <input type="text" class="form-control required_field_campaign campaign_message_title" number="'+number+'" name="scheduler_data['+number+'][title]"  value="" required></div></div><div class="form-row"><div class="col-sm-12 col-xl-12"> <label>Message Body <span class="required_sign">*</span></label> <textarea class="form-control" rows="5" name="scheduler_data['+number+'][message]" required></textarea></div></div><div class="msg_keyword_box"><a href="javascript:void(0)" class="campaign_msg_keyword_btn show_campaign_msg_varibles">Click here to view >> Dynamic variables</a><a href="javascript:void(0)" class="campaign_msg_keyword_btn hide_campaign_msg_varibles"  style="display:none">Click here to view >> Dynamic variables</a></div><div class="campaign_msg_keywords_list" style="display:none"><div class="row"><?php $variablesArr = array('Common' => array('FIRSTNAME','LASTNAME','EMAIL','PHONE'),'School and Contact'=> array('SITE_TITLE','SCHOOL_OWNER_NAME','SCHOOL_URL','CONTACT_NAME','CONTACT_ADDRESS','CONTACT_SUITE','CONTACT_CITY','CONTACT_STATE','CONTACT_ZIP','CONTACT_PHONE','SCHOOL_FACEBOOK_URL'));?><?php $i = 0;foreach($variablesArr as $key => $variables){foreach($variables as $variable){?><div class="col-sm-4 col-xl-4 float-left single_keyword"><p>#<?php echo $variable; ?></p></div><?php } $i++;  }  ?></div></div><input type="hidden" class="scheduler_type_hidden scheduler_type_'+number+'" name="scheduler_data['+number+'][type]" value="schedule"><input type="hidden" class="" name="scheduler_data['+number+'][is_new_scheduler]" value="1"><input type="hidden" class="" name="scheduler_data['+number+'][scheduler_id]" value=""></div></div>';
			
			
			
			if(append_type == "before"){
				$(this).closest('.row').next('.schedular_box').first().before(scheduler_html+before_button_html);
			}else{
				$(this).closest('.row').prev('.schedular_box').first().after(after_button_html+scheduler_html);
			}
			
			$.each($('.schedular_box'),function(index, element){
				var schedular_number = parseInt(index) + 1;
				
				var campaign_message_title = $(this).find('.campaign_message_title').val();
				
				if(campaign_message_title == ""){
					$(this).find('.message_heading').html('Text Message '+schedular_number);
				}
			})
			
			initializeDateTimePickers();
		})
		
		$('body').on('click','.schedular_action_btn',function(){
			var number = $(this).attr('number');
			var action_type = $(this).attr('action_type');
			
			var already_set_immediate = 0;
			if(action_type == "immediate"){
				$.each($('.scheduler_type_hidden'),function(){
					var selected_scheduler_type = $(this).val();
					if(selected_scheduler_type == "immediate"){
						already_set_immediate = 1;
						
					}
				})
			}
			
			if(already_set_immediate == 1){
				alert('One scheduler is already set on immediate'); 
				return false;
			}
			
			$('.schedular_extra_field_box_'+number).hide();
			if(action_type == "schedule"){
				$('.schedular_extra_field_box_'+number).show();
			}
			$('.scheduler_type_'+number).val(action_type);
			$(this).closest('.schedular_form_box').find('.schedular_action_btn').removeClass('active');
			$(this).addClass('active');
			//schedular_extra_field_box
		})
		
		
		$('body').on('click','.remove_scheduler',function(){
			var number = $(this).attr('number');
			
			var confirmed = confirm("Are you sure you want to delete this scheduler?");
			if (confirmed) {
				var total_schedular_box  = $('.schedular_box').length;
				if(total_schedular_box > 1){
					var scheduler_id= $(this).attr('scheduler_id');
					var campaign_id= $(this).attr('campaign_id');
					if(scheduler_id != ""){
						$.ajax({
								url : 'admin/bulk-sms/ajax-request',
								type : 'POST',
								dataType : 'json',
								data :{scheduler_id:scheduler_id,campaign_id:campaign_id,action:'delete_single_scheduler'},
								success:function(data){
									
								}

						});
					}
					
					$('.campaign_schedular_'+number).next('.row').first().remove();
					$('.campaign_schedular_'+number).remove();
					$('.schedular_plus_box').last().find('.add_more_schedular_btn').attr('append_type', 'after');
				}else{
					alert("You must keep at least one scheduler.")
				}
			}
		})
		
		function initializeDateTimePickers() {
			// Initialize .schedular_date datetime picker
			var today = new Date();
			// Calculate the date one year ahead
			var nextYear = new Date(today.setFullYear(today.getFullYear() + 15));
			
			$('.schedular_date').datetimepicker({
			   format: 'm/d/Y',
			   date: true,
			   timepicker: false,
			   minDate: new Date().setHours(0, 0, 0, 0),  // Disable past dates
			   maxDate: nextYear.setHours(0, 0, 0, 0),  // Allow dates up to one year from today
		   });

        // Initialize .schedular_time datetime picker
        /*$('.schedular_time').datetimepicker({
            format: 'h:i A',
            datepicker: false,
            timepicker: true,
            maxDate: new Date()
        });*/
    }
	
	/**** add contacts to campaign *****/
	
	
		$('body').on('click','.record_button_type',function(){
			var request_type = $(this).attr('request_type');
			
			if(request_type == "groups"){
				$('.campaign_group_records').show();
				$('.campaign_contacts_records').hide();
			}else{
				$('.campaign_group_records').hide();
				$('.campaign_contacts_records').show();
			}
			$('.record_button_type').removeClass('active');
			$(this).addClass('active');
			$('.mainGroupCheckbox,.mainContactCheckbox,.contact_add_to_campaign_checkbox,.group_add_to_campaign_checkbox').prop('checked',false);
			$('#addContactsToCampaignPopup').find('.request_type_heading').html(request_type);
		})
		
		
	$('body').on('click','.mainContactCheckbox',function(){
		
		var total_checked_contacts = 0;
		if($(this).is(":checked")){

			$.each($('.contact_add_to_campaign_checkbox'), function(){
				 $(this).prop('checked',true);
			})
			
			var total_checked_contacts = $('.contact_add_to_campaign_checkbox:checked').length;
		}else{
			$.each($('.contact_add_to_campaign_checkbox'), function(){
				 $(this).prop('checked',false);
			})
		}
		//alert(total_checked_contacts); return false;
		ajaxAddContactsToCampaign(total_checked_contacts);
	})
	
	$('body').on('click','.contact_add_to_campaign_checkbox',function(){
		ajaxAddContactsToCampaign(1);
	})
	
	function ajaxAddContactsToCampaign(total_checked_contacts = 0){
		
		//var current_campaign_id = $('#current_campaign_id').val();
		 var formData = $( "#allGroupContactsForm" ).serialize();
		 
		 $.ajax({
				url: 'admin/bulk-sms/ajax-request',	
				type :'POST',
				dataType :'json',
				data : {formData : formData, action: 'contact_added_to_campaign'}
			}).done(function(data){
				
				if(data.res == 1){
					ajaxGetAllContacts();
					get_campaign_total_records();
					
					if(total_checked_contacts != 0){
						$('.custom-alert.success').show();
						$('.custom-alert.success').html('Successfully Contacts added from campaign');
						
						setTimeout(function() {
								$('.custom-alert.success').hide();
						}, 6000);
					}
				}else if(data.res == 0){
					alert('Please select any record for delete');
				}
			});
		
	}
	
	
	
	$('body').on('click','.single_contact_remove_from_campaign',function(){
		
		var contact_id = $(this).attr('record_id');
		var campaign_id = $(this).attr('campaign_id');
		
		 $.ajax({
				url: 'admin/bulk-sms/ajax-request',	
				type :'POST',
				dataType :'json',
				data : {contact_id : contact_id,campaign_id:campaign_id, action: 'single_contact_remove_from_campaign'}
			}).done(function(data){
				
				if(data.res == 1){
					ajaxGetAllContacts();
					get_campaign_total_records();
					
					$('.custom-alert.success').show();
					$('.custom-alert.success').html('Successfully removed contacts to campaign');
					
					setTimeout(function() {
							$('.custom-alert.success').hide();
					}, 6000);
				}else if(data.res == 0){
					alert('Please select any record for delete');
				}
			});
	})
	
	/**** add groups to campaign *****/
	
	$('body').on('click','.mainGroupCheckbox',function(){
		
		var total_checked_contacts = 0;
		if($(this).is(":checked")){

			$.each($('.group_add_to_campaign_checkbox'), function(){
				 $(this).prop('checked',true);
			})
			
			var total_checked_contacts = $('.group_add_to_campaign_checkbox:checked').length;
		}else{
			$.each($('.group_add_to_campaign_checkbox'), function(){
				 $(this).prop('checked',false);
			})
		}
		
		ajaxAddGroupsToCampaign(total_checked_contacts);
	})
	
	$('body').on('click','.group_add_to_campaign_checkbox',function(){
		ajaxAddGroupsToCampaign(1);
	})
	
	function ajaxAddGroupsToCampaign(total_checked_contacts = 0){
		
		//var current_campaign_id = $('#current_campaign_id').val();
		 var formData = $( "#allGroupsForm" ).serialize();
		 
		 $.ajax({
				url: 'admin/bulk-sms/ajax-request',	
				type :'POST',
				dataType :'json',
				data : {formData : formData, action: 'group_added_to_campaign'}
			}).done(function(data){
				
				if(data.res == 1){
					ajaxGetAllGroups();
					get_campaign_total_records();
					
					if(total_checked_contacts != 0){
						$('.custom-alert.success').show();
						$('.custom-alert.success').html('Successfully Contacts added from campaign');
						
						setTimeout(function() {
								$('.custom-alert.success').hide();
						}, 6000);
					}
				}else if(data.res == 0){
					alert('Please select any record for delete');
				}
			});
		
	}
	
	
	
	
	$('body').on('click','.single_group_remove_from_campaign',function(){
		
		var group_id = $(this).attr('record_id');
		var campaign_id = $(this).attr('campaign_id');
		
		 $.ajax({
				url: 'admin/bulk-sms/ajax-request',	
				type :'POST',
				dataType :'json',
				data : {group_id : group_id,campaign_id:campaign_id, action: 'single_group_remove_from_campaign'}
			}).done(function(data){
				
				if(data.res == 1){
					
					ajaxGetAllGroups();
					get_campaign_total_records();
					
					$('.custom-alert.success').show();
					$('.custom-alert.success').html('Successfully removed group to campaign');
					
					setTimeout(function() {
							$('.custom-alert.success').hide();
					}, 6000);
				}else if(data.res == 0){
					alert('Please select any record for delete');
				}
			});
	})
	
	
	
	/************* duplicate and delete campaign *************/
		
$('body').on('click','.duplicate_campaign', function(){
	
		var item_id = $(this).attr('item_id');
		var table_name = $(this).attr('table_name');
		var item_title = $(this).attr('item_title');
		var section_type = $(this).attr('section_type');
		var category_id = $(this).attr('category_id');
		var form_action = $(this).attr('form_action');
		
		$('#popupDuplicateRecord').find('#duplicateForm').attr('action',form_action);
		$('#popupDuplicateRecord').find('.modal-title').html('Duplicate : '+item_title);
		$('#popupDuplicateRecord').find('#duplicate_program_title').val(item_title);
		$('#popupDuplicateRecord').find('#duplicate_item_id').val(item_id);
		$('#popupDuplicateRecord').find('#duplicate_item_table_name').val(table_name);
		$('#popupDuplicateRecord').find('#duplicate_item_category_id').val(category_id);
		$('#popupDuplicateRecord').find('#duplicate_item_section_type').val(section_type);
	})
	
	
 	$('body').on('click','.popup_duplicate_btn', function(){
		
		var formData = $('#popupDuplicateRecord').find('form').serialize();
		var form_action = $('#popupDuplicateRecord').find('form').attr('action');
		var item_id = $('#popupDuplicateRecord').find('#duplicate_item_id').val();
		var category_id = $('#popupDuplicateRecord').find('#duplicate_item_category_id').val();
		var section_type = $('#popupDuplicateRecord').find('#duplicate_item_section_type').val();
		//alert('.'+section_type+'_'+item_id); return false;
		
		
		$.ajax({ 					
			type: 'POST',						
			url: form_action,
			dataType: 'json',
			data: { formData : formData}					
			}).done(function(data){ 
			if(data.res == 1){
				
				
				$('#popupDuplicateRecord').modal('hide');
				
				$('#responsePopup').modal('show');
				$('#responsePopup').find('.action_response_msg').html('Successfully duplicated!');
				setTimeout(function() {
					$('#responsePopup').modal('hide');
					
					window.location.href='admin/bulk-sms/campaign/edit/'+data.unique_id;
					
					}, 3000);
				
				
				
			}
			else{
				alert("Oops! Something went wrong!");
				return false;
						
			}
		});
		
	
			
	})
	
	
	$('body').on('click','.delete_campaign', function(){
	
		var item_id = $(this).attr('item_id');
		var table_name = $(this).attr('table_name');
		var item_title = $(this).attr('item_title');
		var section_type = $(this).attr('section_type');
		var category_id = $(this).attr('category_id');
		
		$('#popupDeleteItem').find('.modal-title').html(item_title);
		$('#popupDeleteItem').find('#delete_item_id').val(item_id);
		$('#popupDeleteItem').find('#delete_item_table_name').val(table_name);
		$('#popupDeleteItem').find('#delete_item_category_id').val(category_id);
		$('#popupDeleteItem').find('#delete_item_section_type').val(section_type);
	})
	
	
 	$('body').on('click','.popup_delete_btn', function(){
		
		
		var formData = $('#popupDeleteItem').find('form').serialize();
		var form_action = $('#popupDeleteItem').find('form').attr('action');
		var item_id = $('#popupDeleteItem').find('#delete_item_id').val();
		var section_type = $('#popupDeleteItem').find('#delete_item_section_type').val();
		//alert('.'+section_type+'_'+item_id); return false;
		
		
		$.ajax({ 					
			type: 'POST',						
			url: form_action,						
			data: { formData : formData}					
			}).done(function(msg){ 
			if(msg == 1){
				
				$('#popupDeleteItem').modal('hide');
				
				$('#responsePopup').modal('show');
				$('#responsePopup').find('.action_response_msg').html('Successfully deleted!');
				
				
				setTimeout(function() {
						$('#responsePopup').modal('hide');
					window.location.href='admin/bulk-sms/contacts';
				}, 3000);
				
			}
			else{
				alert("Oops! Something went wrong!");
				return false;
						
			}
		});
			
	})
	

	
	/********** contact and group listing *************/
	
		
	function ajaxGetAllContacts(page_type = "default"){
		
		/*if ($.fn.dataTable.isDataTable('#records_table')) {
			$('#records_table').DataTable().destroy(); // Destroy the existing DataTable instance
		}*/
		
		var table = $('#records_table').DataTable(); // Get the existing DataTable instance
    
		// Store the current page index before destroying the DataTable
		var currentPage = 0; 
		if (page_type !== 'start_page') {
			currentPage = table.page.info().page; // Get current page if it's not 'start_page'
		}
		
		//var currentPage = table.page.info().page;
		if ($.fn.dataTable.isDataTable('#records_table')) {
			table.destroy(); // Destroy the existing DataTable instance
		}
		
		
		$('#records_table').DataTable({
			"processing": false,   
			"serverSide": true,  
			"pageLength": 10, 
			"ajax": {
				"url": 'admin/bulk-sms/ajax-request',
				"type": "POST", 
				"data": function (d) {
					d.action = 'get_all_contacts'; // Custom action to get contacts
					d.published = 1;  // Filter for published status
					d.campaign_id = '<?php echo $campaign->id; ?>';  // Filter for published status
					d.record_type = 'contact_add_to_campaign_checkbox';
				},
				"dataSrc": function (json) {
					$('.mainContactCheckbox').prop('checked',false);
					return json.data; // Return the data array from the server response
				}
			},
			"ordering": true,          // Enable sorting
			"searching": true,         // Enable searching
			"paging": true,            // Enable pagination
			"columns": [
				{ "data": "checkbox", "orderable": false },
				{ "data": "id",'name':'id'},
				{ "data": "name",'name':'first_name' },
				{ "data": "phone",'name':'phone'  },
				{ "data": "action", "orderable": false }
			],
			 "stateSave": true,
		});
		
		setTimeout(function() {
			if (page_type == 'start_page') {
				$('#records_table').DataTable().page(currentPage).draw('page');
			}
    }, 100);
	
	}
	
		
	function ajaxGetAllGroups(page_type = "default"){
		
		/*if ($.fn.dataTable.isDataTable('#groups_record_table')) {
			$('#groups_record_table').DataTable().destroy(); // Destroy the existing DataTable instance
		}*/
		
		var table = $('#groups_record_table').DataTable(); // Get the existing DataTable instance
    
		// Store the current page index before destroying the DataTable
		var currentPage = 0; 
		if (page_type !== 'start_page') {
			currentPage = table.page.info().page; // Get current page if it's not 'start_page'
		}
		
		//var currentPage = table.page.info().page;
		if ($.fn.dataTable.isDataTable('#groups_record_table')) {
			table.destroy(); // Destroy the existing DataTable instance
		}
		
		
		$('#groups_record_table').DataTable({
			"processing": false,   
			"serverSide": true,  
			"pageLength": 10, 
			"ajax": {
				"url": 'admin/bulk-sms/ajax-request',
				"type": "POST", 
				"data": function (d) {
					d.action = 'get_all_groups'; // Custom action to get contacts
					d.published = 1;  // Filter for published status
					d.campaign_id = '<?php echo $campaign->id; ?>';
					d.record_type = 'group_add_to_campaign_checkbox';
				},
				"dataSrc": function (json) {
					$('.mainGroupCheckbox').prop('checked',false);
					return json.data; // Return the data array from the server response
				}
			},
			"ordering": true,          // Enable sorting
			"searching": true,         // Enable searching
			"paging": true,            // Enable pagination
			"columns": [
				{ "data": "checkbox", "orderable": false },
				{ "data": "id",'name':'id'},
				{ "data": "name",'name':'name' },
				{ "data": "contact_counts"},
				{ "data": "action", "orderable": false }
			],
			 "stateSave": true,
		});
		
		setTimeout(function() {
			if (page_type == 'start_page') {
				$('#groups_record_table').DataTable().page(currentPage).draw('page');
			}
    }, 100);
	
	}
	
	
	$('body').on('click','.save_and_start_camp_btn',function(e){
		e.preventDefault();
		var campaign_id = '<?php echo $campaign->id; ?>';
		//var is_form_submit_applied = 0;
		$.ajax({

				url : 'admin/bulk-sms/ajax-request',
				type : 'POST',
				dataType : 'json',
				data :{campaign_id:campaign_id,action:'get_campaign_total_contacts'},
				success:function(data){
					if (data.res == 1 && data.total_connected_records.total_records >= 1) {
						
						$('#campaignSaveForm').submit();
						
						//console.log('reqeust passs');
					} else {
						//console.log('reqeust fail');
						alert('No contacts found for this campaign!'); return false;
					}
				}
			
		});
		
	//	alert(is_form_submit_applied);
		
	})
	
	})
	
	
	
	function get_top_group_lists(){
		
		$.ajax({

				url : 'admin/bulk-sms/ajax-request',
				type : 'POST',
				data :{action:'get_groups_lists'},
				success:function(data){
					$('.top_group_lists').html(data);
				}

		});
	}
	
	
	

	
	
	function get_campaign_total_records(){
		var campaign_id = '<?php echo $campaign->id; ?>';
		$.ajax({

				url : 'admin/bulk-sms/ajax-request',
				type : 'POST',
				data :{campaign_id:campaign_id,action:'get_campaign_total_records'},
				success:function(data){
					$('.campaign_total_records_box').html(data);
				}

		});
	}
	
	
	
$(window).load(function(){
	$('#azSidebarToggle').trigger('click');
})

</script>

<script>
  $(document).ready(function() {
	  
		$('body').on('click','.show_campaign_msg_varibles',function(){
			$(this).parents('.schedular_box').find('.campaign_msg_keywords_list').show('slow');
			$(this).hide();
			$(this).parents('.schedular_box').find('.hide_campaign_msg_varibles').show();
		})
		
		$('body').on('click','.hide_campaign_msg_varibles',function(){
			$(this).parents('.schedular_box').find('.campaign_msg_keywords_list').hide('slow');
			$(this).hide();
			$(this).parents('.schedular_box').find('.show_campaign_msg_varibles').show();
		})
		
  });

</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js">
</script>
<script type="text/javascript">
 $(function () {
	 
	var today = new Date();
    // Calculate the date one year ahead
    var nextYear = new Date(today.setFullYear(today.getFullYear() + 15));
	
	$('.schedular_date').datetimepicker({
	   format: 'm/d/Y',
	   date: true,
	   timepicker: false,
	   minDate: new Date().setHours(0, 0, 0, 0),  // Disable past dates
       maxDate: nextYear.setHours(0, 0, 0, 0),  // Allow dates up to one year from today
   });
   
   /*$('.schedular_time').datetimepicker({
	   format: 'h:i A',
      datepicker: false, 
      timepicker: true,   
     // maxDate: new Date()
   });*/
 });
</script>



<div id="popupDuplicateRecord" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="" method="post" id="duplicateForm">
          <div class="modal-body edit-form">
            <div class="row row-xs align-items-center">
					<div class="col-md-12 mg-t-5 mg-md-t-0">
						<h1>Title</h1>
						<input type="text" name="campaign_title" id="duplicate_program_title" class="field full_width_input" value="">
						<em> Note: If you want then change title </em>
					</div>
				</div>
				<input type="hidden" name="action" value="duplicate_record">
				<input type="hidden" name="item_id" id="duplicate_item_id" value="">
				<input type="hidden" name="table_name" id="duplicate_item_table_name" value="">
				<input type="hidden" name="category_id" id="duplicate_item_category_id" value="">
				<input type="hidden"  id="duplicate_item_section_type" value="">
          </div>
          <div class="modal-footer">
            <a href="javascript:void(0)" class="btn btn-indigo popup_duplicate_btn">Save</a>
          </div>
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
		  <form action="admin/bulk_sms/delete_campaign" method="post" id="deleteForm">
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
				<input type="hidden" name="category_id" id="delete_item_category_id" value="">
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