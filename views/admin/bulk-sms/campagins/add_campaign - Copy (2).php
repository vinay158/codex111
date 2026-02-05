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
					<div id="campaign_form_content" class="campaign_form_content">
						<div class="row custom-section">
							<div class="col-sm-12 col-xl-12 heading-box">
								<h2 class="sub_heading">Contact Info:</h2>
							</div>
							<div class="col-sm-12 col-xl-12 form_group_section">
								<div class="form-row">
									<div class="col-sm-12 col-xl-12">
									  <label>Campaign Name <span class="required_sign">*</span></label>
									  <input type="text" class="form-control required_field_campaign" name="name"  value="">
									</div>
								</div>
								<div class="form-row">
									<div class="col-sm-12 col-xl-12">
									  <label>Campaign Description <span class="required_sign">*</span></label>
									  <input type="text" class="form-control required_field_campaign" name="description"  value="">
									</div>
								</div>
								
								<div class="form-check">
								  <input class="form-check-input" type="checkbox" name="stop_campaign_after_msg" value="" id="flexCheckDefault">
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
								<p class="line-box"><span class="vertical-line-icon" ></span></p>
								<p class="icon-box"><a href="javascript:void(0)" class="add_more_schedular_btn" append_type="before"><i class="fa fa-plus" aria-hidden="true"></i></a></p>
								<p class="line-box"><span class="vertical-line-icon" ></span></p>
							</div>
						</div>
						<div id="new_before_scheduler_box"></div>
						<div class="row custom-section schedular_box campaign_schedular_1">
							<div class="col-sm-12 col-xl-12 heading-box">
								<h2 class="sub_heading"><span class="message_heading schedular_title_1">Text Message 1</span> 
								<span class="icons_box">
									<a href="javascript:void(0)" class="icon trash"><i class="fa fa-trash"></i></a>
									<a href="javascript:void(0)" class="icon angle hide_show_schedular_box" number="1" display_type="show"><i class="fa fa-angle-down"></i></a>
								</span>
								</h2>
							</div>
							<div class="col-sm-12 col-xl-12 form_group_section schedular_form_box">
								<div class="form-row">
									<div class="col-sm-6 col-xl-6 multi_button ">
									  <a href="javascript:void(0)" class="schedular_action_btn active" action_type="immediate"  number="1">Immediate</a>
									</div>
									<div class="col-sm-6 col-xl-6 multi_button">
									  <a href="javascript:void(0)" class="schedular_action_btn " action_type="schedule"  number="1">Schedule</a>
									</div>
								</div>
								<div class="form-row schedular_extra_field_box_1" style="display:none">
									<div class="col-sm-6 col-xl-6">
									  <label>Scheduler Date <span class="required_sign">*</span></label>
									  <input type="text" value="" name="schedular_date" class="schedular_date" id="schedular_date_1" class="field" placeholder="mm/dd/yyyy" maxlength="10"/>
									</div>
									<div class="col-sm-6 col-xl-6">
									  <label>Scheduler Time <span class="required_sign">*</span></label>
									  <input type="text" value="" name="schedular_time" class="schedular_time" id="schedular_time_1" class="field" placeholder="h:i A" />
									</div>
								</div>
							
								
								<div class="form-row ">
									<div class="col-sm-12 col-xl-12">
									  <label>Message Name for Reference <span class="required_sign">*</span></label>
									  <input type="text" class="form-control required_field_campaign campaign_message_title" number="1" name="message_title"  value="">
									</div>
								</div>
								<div class="form-row">
									<div class="col-sm-12 col-xl-12">
									  <label>Message Body <span class="required_sign">*</span></label>
									  
									  <textarea class="form-control" rows="5" name="message_content"></textarea>
									</div>
								</div>
								
							</div>
						</div>
						<div id="new_after_scheduler_box"></div>
						<div class="row ">
							<div class="col-sm-12 col-xl-12 start_campaign_box">
								<p class="line-box"><span class="vertical-line-icon" ></span></p>
								<p class="icon-box"><a href="javascript:void(0)" class="add_more_schedular_btn" append_type="after"><i class="fa fa-plus" aria-hidden="true"></i></a></p>
								<p class="line-box"><span class="vertical-line-icon" ></span></p>
								<p><span class="text">End of Campaign</span></p>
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
			
			if(append_type == "before"){
				$('#new_before_scheduler_box').prepend('<div class="row custom-section schedular_box campaign_schedular_1"><div class="col-sm-12 col-xl-12 heading-box"><h2 class="sub_heading"><span class="message_heading schedular_title_1">Text Message Before '+number+'</span><span class="icons_box"><a href="javascript:void(0)" class="icon trash"><i class="fa fa-trash"></i></a><a href="javascript:void(0)" class="icon angle hide_show_schedular_box" number="1" display_type="show"><i class="fa fa-angle-down"></i></a></span></h2></div><div class="col-sm-12 col-xl-12 form_group_section schedular_form_box"><div class="form-row"><div class="col-sm-6 col-xl-6 multi_button active"><a href="javascript:void(0)" class="schedular_action_btn " action_type="immediate"  number="1">Immediate</a></div><div class="col-sm-6 col-xl-6 multi_button"><a href="javascript:void(0)" class="schedular_action_btn " action_type="schedule"  number="1">Schedule</a></div></div><div class="form-row schedular_extra_field_box_1" style="display:none"><div class="col-sm-6 col-xl-6"><label>Scheduler Date <span class="required_sign">*</span></label><input type="text" value="" name="schedular_date" class="schedular_date" id="schedular_date_1" class="field" placeholder="mm/dd/yyyy" maxlength="10"/></div><div class="col-sm-6 col-xl-6"><label>Scheduler Time <span class="required_sign">*</span></label><input type="text" value="" name="schedular_time" class="schedular_time" id="schedular_time_1" class="field" placeholder="h:i A" /></div></div><div class="form-row "><div class="col-sm-12 col-xl-12"><label>Message Name for Reference <span class="required_sign">*</span></label> <input type="text" class="form-control required_field_campaign campaign_message_title" number="1" name="message_title"  value=""></div></div><div class="form-row"><div class="col-sm-12 col-xl-12"> <label>Message Body <span class="required_sign">*</span></label> <textarea class="form-control" rows="5" name="message_content"></textarea></div></div></div></div><div class="row "><div class="col-sm-12 col-xl-12 start_campaign_box"><p class="line-box"><span class="vertical-line-icon" ></span></p><p class="icon-box"><a href="javascript:void(0)" class="add_more_schedular_btn" append_type="before"><i class="fa fa-plus" aria-hidden="true"></i></a></p><p class="line-box"><span class="vertical-line-icon" ></span></p></div></div>');
			}else{
				$('#new_after_scheduler_box').append('<div class="row "><div class="col-sm-12 col-xl-12 start_campaign_box"><p class="line-box"><span class="vertical-line-icon" ></span></p><p class="icon-box"><a href="javascript:void(0)" class="add_more_schedular_btn" append_type="before"><i class="fa fa-plus" aria-hidden="true"></i></a></p><p class="line-box"><span class="vertical-line-icon" ></span></p></div></div><div class="row custom-section schedular_box campaign_schedular_1"><div class="col-sm-12 col-xl-12 heading-box"><h2 class="sub_heading"><span class="message_heading schedular_title_1">Text Message After '+number+'</span><span class="icons_box"><a href="javascript:void(0)" class="icon trash"><i class="fa fa-trash"></i></a><a href="javascript:void(0)" class="icon angle hide_show_schedular_box" number="1" display_type="show"><i class="fa fa-angle-down"></i></a></span></h2></div><div class="col-sm-12 col-xl-12 form_group_section schedular_form_box"><div class="form-row"><div class="col-sm-6 col-xl-6 multi_button active"><a href="javascript:void(0)" class="schedular_action_btn " action_type="immediate"  number="1">Immediate</a></div><div class="col-sm-6 col-xl-6 multi_button"><a href="javascript:void(0)" class="schedular_action_btn " action_type="schedule"  number="1">Schedule</a></div></div><div class="form-row schedular_extra_field_box_1" style="display:none"><div class="col-sm-6 col-xl-6"><label>Scheduler Date <span class="required_sign">*</span></label><input type="text" value="" name="schedular_date" class="schedular_date" id="schedular_date_1" class="field" placeholder="mm/dd/yyyy" maxlength="10"/></div><div class="col-sm-6 col-xl-6"><label>Scheduler Time <span class="required_sign">*</span></label><input type="text" value="" name="schedular_time" class="schedular_time" id="schedular_time_1" class="field" placeholder="h:i A" /></div></div><div class="form-row "><div class="col-sm-12 col-xl-12"><label>Message Name for Reference <span class="required_sign">*</span></label> <input type="text" class="form-control required_field_campaign campaign_message_title" number="1" name="message_title"  value=""></div></div><div class="form-row"><div class="col-sm-12 col-xl-12"> <label>Message Body <span class="required_sign">*</span></label> <textarea class="form-control" rows="5" name="message_content"></textarea></div></div></div></div>');
			}
			
		})
		
		$('body').on('click','.schedular_action_btn',function(){
			var number = $(this).attr('number');
			var action_type = $(this).attr('action_type');
			
			$('.schedular_extra_field_box_'+number).hide();
			if(action_type == "schedule"){
				$('.schedular_extra_field_box_'+number).show();
			}
			
			$(this).closest('.schedular_form_box').find('.schedular_action_btn').removeClass('active');
			$(this).addClass('active');
			//schedular_extra_field_box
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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js">
</script>
<script type="text/javascript">
 $(function () {
	$('.schedular_date').datetimepicker({
	   format: 'm/d/Y',
	   date: true,
	   timepicker: false,
	   maxDate: new Date()
   });
   
   $('.schedular_time').datetimepicker({
	   format: 'h:i A',
      datepicker: false, 
      timepicker: true,   
      maxDate: new Date()
   });
 });
</script>




