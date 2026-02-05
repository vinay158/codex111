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
</style>



<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page user_attendance_page rank_traker_api_page order_listing_page all_lead_page bulk-sms-campaign-page" >
	
	   <div class="row row-sm program-cat-page" style="clear:both">
	  
		<?php $this->load->view("admin/bulk-sms/sidebar"); ?>
		
         <div class="col-sm-10 col-xl-10 az-content-body-contacts">
				<div class="card pd-sm-20 edit-form">

					<div class="gen-holder">
						<div class="gen-panel searchbox">

							<div class="mb-3 main-content-label ">
								<?=$title?> <span class="group_name_heading"><?php //echo $group_detail->name; ?></span></div>




							<div class="clearfix"></div>

		<div class="az-content-body-left online_dojo_users_list">


			<div class="row table_box">

				<div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
				<form method="post" action="<?php echo base_url().'admin/bulk-sms/campaign/save' ?>">
					<div id="campaign_form_content" class="campaign_form_content">
						<div class="row custom-section">
							<div class="col-sm-12 col-xl-12 heading-box">
								<h2 class="sub_heading">Contact Info:</h2>
							</div>
							<div class="col-sm-12 col-xl-12 form_group_section">
								<div class="form-row">
									<div class="col-sm-12 col-xl-12">
									  <label>Campaign Name <span class="required_sign">*</span></label>
									  <input type="text" class="form-control required_field_campaign" name="name"  value="" required>
									</div>
								</div>
								<div class="form-row">
									<div class="col-sm-12 col-xl-12">
									  <label>Campaign Description <span class="required_sign">*</span></label>
									  <input type="text" class="form-control required_field_campaign" name="description"  value="" required>
									</div>
								</div>
								
								<div class="form-check">
								  <input class="form-check-input" type="checkbox" name="stop_campaign_after_msg" value="1" id="flexCheckDefault">
								  <label class="form-check-label" for="flexCheckDefault">
									Remove contact from campaign if they send you a message.
								  </label>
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
								<p class="icon-box"><a href="javascript:void(0)" class="add_more_schedular_btn" append_type="before"><i class="fa fa-plus" aria-hidden="true"></i></a></p>
								<p class="line-box"><span class="vertical-line-icon" ></span></p>
							</div>
						</div>
						<!--<div id="new_before_scheduler_box"></div>-->
						<?php $n = 1; ?>
						<div class="row custom-section schedular_box campaign_schedular_<?php echo $n; ?>">
							<div class="col-sm-12 col-xl-12 heading-box">
								<h2 class="sub_heading"><span class="message_heading schedular_title_<?php echo $n; ?>">Text Message <?php echo $n; ?></span> 
								<span class="icons_box">
									<a href="javascript:void(0)" class="icon trash remove_scheduler"  number="<?php echo $n; ?>" ><i class="fa fa-trash"></i></a>
									<a href="javascript:void(0)" class="icon angle hide_show_schedular_box" number="<?php echo $n; ?>" display_type="show"><i class="fa fa-angle-down"></i></a>
								</span>
								</h2>
							</div>
							<div class="col-sm-12 col-xl-12 form_group_section schedular_form_box">
								
								<div class="form-row">
									<div class="col-sm-6 col-xl-6 multi_button ">
									  <a href="javascript:void(0)" class="schedular_action_btn active" action_type="immediate"  number="<?php echo $n; ?>">Immediate</a>
									</div>
									<div class="col-sm-6 col-xl-6 multi_button">
									  <a href="javascript:void(0)" class="schedular_action_btn " action_type="schedule"  number="<?php echo $n; ?>">Schedule</a>
									</div>
									
									
								</div>
								<div class="form-row schedular_extra_field_box_<?php echo $n; ?>" style="display:none">
									<div class="col-sm-6 col-xl-6">
									  <label>Scheduler Date <span class="required_sign">*</span></label>
									  <input type="text" value="<?php echo date('m/d/Y') ?>" name="scheduler_data[<?php echo $n; ?>][scheduler_date]" class="field schedular_date" id="schedular_date_<?php echo $n; ?>"  placeholder="mm/dd/yyyy" maxlength="10"/>
									</div>
									<!--<div class="col-sm-6 col-xl-6">
									  <label>Scheduler Time <span class="required_sign">*</span></label>
									  <input type="text" value="" name="scheduler_data[<?php echo $n; ?>][scheduler_time]" class="field schedular_time" id="schedular_time_<?php echo $n; ?>" placeholder="h:i A" />
									</div>-->
									
									<div class="col-sm-3 col-xl-3">
									  <label>Hour<span class="required_sign">*</span></label>
									  <select class="field" name="scheduler_data[<?php echo $n; ?>][scheduler_time_hour]" >
									  <?php 
											$hours = $this->custom_functions_model->get_hours_time_list(); 
											foreach($hours as $hour){
										?>
										<option value="<?php echo $hour; ?>"><?php echo $hour; ?></option>
										<?php } ?>
									  </select>
									</div>
									<div class="col-sm-3 col-xl-3">
									  <label>Minute<span class="required_sign">*</span></label>
									  <select class="field" name="scheduler_data[<?php echo $n; ?>][scheduler_time_minute]" >
									  <?php 
										$minutes = $this->custom_functions_model->get_minutes_time_list(); 
										foreach($minutes as $minute){
									?>
										<option value="<?php echo $minute; ?>"><?php echo $minute; ?></option>
										<?php } ?>
									  </select>
									</div>
								</div>
							
								
								<div class="form-row ">
									<div class="col-sm-12 col-xl-12">
									  <label>Message Name for Reference <span class="required_sign">*</span></label>
									  <input type="text" class="form-control required_field_campaign campaign_message_title" number="1" name="scheduler_data[<?php echo $n; ?>][title]"  value="" required>
									</div>
								</div>
								<div class="form-row">
									<div class="col-sm-12 col-xl-12">
									  <label>Message Body <span class="required_sign">*</span></label>
									  
									  <textarea class="form-control" rows="5" name="scheduler_data[<?php echo $n; ?>][message]"required></textarea>
									</div>
								</div>
								
								<div class="msg_keyword_box">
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
								
							</div>
					
								
								<input type="hidden" class="scheduler_type_hidden scheduler_type_<?php echo $n; ?>" name="scheduler_data[<?php echo $n; ?>][type]" value="immediate">
								<input type="hidden" class="" name="scheduler_data[<?php echo $n; ?>][is_new_scheduler]" value="1">
								<input type="hidden" class="" name="scheduler_data[<?php echo $n; ?>][scheduler_id]" value="">
								
							</div>
						</div>
						<!--<div id="new_after_scheduler_box"></div>-->
						<div class="row schedular_plus_box">
							<div class="col-sm-12 col-xl-12 start_campaign_box">
								<p class="line-box"><span class="vertical-line-icon" ></span></p>
								<p class="icon-box"><a href="javascript:void(0)" class="add_more_schedular_btn" append_type="after"><i class="fa fa-plus" aria-hidden="true"></i></a></p>
								<p class="line-box"><span class="vertical-line-icon" ></span></p>
							</div>
						</div>
						<div class="row ">
							<div class="col-sm-12 col-xl-12 start_campaign_box">
								<p><span class="text">End of Campaign</span></p>
							</div>
						</div>
						
					</div>
					
						<div class="row submit_btn_box">
							<div class="col-sm-12 col-xl-12 ">
								<div class="col-sm-12 col-xl-12 float-left left_btn" style="text-align:center">
									<input type="submit" class="btn btn-az-primary save_campaign_btn" name="submit" value="Save">
								</div>
								<!--<div class="col-sm-6 col-xl-6 float-left right_btn">
									<input type="submit" class="btn btn-az-primary"  name="submit" value="save & start campaign">
								</div>-->
							</div>
						</div>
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
	
	
	
<input type="hidden" class="month_record" value="<?php echo isset($_GET['date']) ? $_GET['date'] : ''; ?>">

<?php //$this->load->view("admin/include/conf_delete_item"); ?>

<div class="custom-alert success" style="display:none"></div>


<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
<input type="hidden" class="totalSchedulars" value="1"  />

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
	get_group_sidebar_list();
	
})


	$(document).ready(function(){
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
			
			var scheduler_html = '<div class="row custom-section schedular_box campaign_schedular_'+number+'"><div class="col-sm-12 col-xl-12 heading-box"><h2 class="sub_heading"><span class="message_heading schedular_title_'+number+'">Text Message  '+number+'</span><span class="icons_box"><a href="javascript:void(0)" class="icon trash remove_scheduler" number="'+number+'" scheduler_id=""  campaign_id=""><i class="fa fa-trash"></i></a><a href="javascript:void(0)" class="icon angle hide_show_schedular_box" number="'+number+'" display_type="show"><i class="fa fa-angle-down"></i></a></span></h2></div><div class="col-sm-12 col-xl-12 form_group_section schedular_form_box"><div class="form-row"><div class="col-sm-6 col-xl-6 multi_button "><a href="javascript:void(0)" class="schedular_action_btn " action_type="immediate"  number="'+number+'">Immediate</a></div><div class="col-sm-6 col-xl-6 multi_button"><a href="javascript:void(0)" class="schedular_action_btn active" action_type="schedule"  number="'+number+'">Schedule</a></div></div><div class="form-row schedular_extra_field_box_'+number+'"><div class="col-sm-6 col-xl-6"><label>Scheduler Date <span class="required_sign">*</span></label><input type="text" value="<?php echo date('m/d/Y') ?>" name="scheduler_data['+number+'][scheduler_date]" class="field schedular_date" id="schedular_date_'+number+'" placeholder="mm/dd/yyyy" maxlength="10"/></div><div class="col-sm-3 col-xl-3"><label>Hours<span class="required_sign">*</span></label><select class="field" name="scheduler_data['+number+'][scheduler_time_hour]" ><?php $hours = $this->custom_functions_model->get_hours_time_list(); foreach($hours as $hour){?><option value="<?php echo $hour; ?>"><?php echo $hour; ?></option><?php } ?> </select></div><div class="col-sm-3 col-xl-3"> <label>Minuted<span class="required_sign">*</span></label><select class="field" name="scheduler_data['+number+'][scheduler_time_minute]" ><?php $minutes = $this->custom_functions_model->get_minutes_time_list(); foreach($minutes as $minute){?><option value="<?php echo $minute; ?>"><?php echo $minute; ?></option><?php } ?></select></div></div><div class="form-row "><div class="col-sm-12 col-xl-12"><label>Message Name for Reference <span class="required_sign">*</span></label> <input type="text" class="form-control required_field_campaign campaign_message_title" number="'+number+'" name="scheduler_data['+number+'][title]"  value="" required></div></div><div class="form-row"><div class="col-sm-12 col-xl-12"> <label>Message Body <span class="required_sign">*</span></label> <textarea class="form-control" rows="5" name="scheduler_data['+number+'][message]" required></textarea></div></div><div class="msg_keyword_box"><a href="javascript:void(0)" class="campaign_msg_keyword_btn show_campaign_msg_varibles">Click here to view >> Dynamic variables</a><a href="javascript:void(0)" class="campaign_msg_keyword_btn hide_campaign_msg_varibles"  style="display:none">Click here to view >> Dynamic variables</a></div><div class="campaign_msg_keywords_list" style="display:none"><div class="row"><?php $variablesArr = array('Common' => array('FIRSTNAME','LASTNAME','EMAIL','PHONE'),'School and Contact'=> array('SITE_TITLE','SCHOOL_OWNER_NAME','SCHOOL_URL','CONTACT_NAME','CONTACT_ADDRESS','CONTACT_SUITE','CONTACT_CITY','CONTACT_STATE','CONTACT_ZIP','CONTACT_PHONE','SCHOOL_FACEBOOK_URL'));?><?php $i = 0;foreach($variablesArr as $key => $variables){foreach($variables as $variable){?><div class="col-sm-4 col-xl-4 float-left single_keyword"><p>#<?php echo $variable; ?></p></div><?php } $i++;  }  ?></div></div><input type="hidden" class="scheduler_type_hidden scheduler_type_'+number+'" name="scheduler_data['+number+'][type]" value="schedule"><input type="hidden" class="" name="scheduler_data['+number+'][is_new_scheduler]" value="1"><input type="hidden" class="" name="scheduler_data['+number+'][scheduler_id]" value=""></div></div>';
			
			
			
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
	
	
	function get_group_sidebar_list(){
		
		$.ajax({

				url : 'admin/bulk-sms/ajax-request',
				type : 'POST',
				//dataType : 'json',
				data :{action:'get_sidebar_groups_lists'},
				success:function(data){
					$('.sidebar_groups').html(data);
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

   
   /*$('.schedular_time').datetimepicker({
	   format: 'h:i A',
      datepicker: false, 
      timepicker: true,   
      maxDate: new Date()
   });*/
 });
</script>




