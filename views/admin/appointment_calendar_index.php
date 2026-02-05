<?php $this->load->view("admin/include/header"); ?>
<link rel="stylesheet" href="<?=base_url();?>css/blue/style.css" type="text/css" media="print, projection, screen" />
<link href="<?=base_url();?>assets_admin/lib/lightslider/css/lightslider.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/appointment-calendar/admin-appointment_schedular.css?v=<?php echo time(); ?>" rel="stylesheet">
<div class="az-content-body-left advanced_page custom_full_page appointment_calendar_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?=$title?></h2>
			</div>
			
		  </div>
	  </div>
<?php if($googleCalendarApi['res'] == 1){  ?>
	<?php if($googleAuth['res'] == 1){ ?>	  
	<div class="row row-sm program-cat-page" style="margin-bottom: 20px;margin-top: 25px; text-align:center !important">

		<div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">

				<div class="gen-holder">

					<div class="gen-panel-holder"  style="width: 100% !important;">
					
						<?php if(isset($googleAuth['authorize_url']) && !empty($googleAuth['authorize_url'])){ ?>
							<h2 style='color:#031b4e !important;text-align: center;'>Sync Your Calendar</h2>
							<p style='font-size:16px; color:#555;margin-bottom: 0px;'>
								To manage your appointments and events automatically, please connect your Google Calendar.
							</p>
							
							<div>
							<input type="text" class="google_email_address"  placeholder="Enter Your Google Email Address">
								<a class="connect_google_btn" href="javascript:void(0)"  href_url='<?php echo $googleAuth['authorize_url']; ?>' 
							   style='display:inline-block; margin-top:10px; background:#4285F4; color:#fff; padding:12px 24px; 
									  text-decoration:none; border-radius:6px; font-weight:bold; font-size:14px;'>
								Connect your Google Calendar
							</a>
							</div>
							
						<?php }elseif(isset($googleAuth['response']) && $googleAuth['response'] == "logged_in"){ ?>
							<div style="padding: 20px;">
								<h2 style='color:#031b4e !important;text-align: center;'>Your calendar is synced!</h2>
								<p style='font-size:16px; color:#555;margin-bottom: 0px;'>
									We’ve successfully connected your Google Calendar (<?php echo $googleCalendarApi['calendar_email_id']; ?>)
								</p>
							</div>
						<?php } ?>
							
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php } ?>
<?php } ?>
	
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">
	<?php if(!empty($allContacts)){ ?>
		<span style="text-align:center" class="dropdown_box">
			<select class="field nylas_calendar_location" >
				<option value="">-Select Location-</option>
				<?php foreach($allContacts as $location){ ?>
					<option value="<?php echo $location->id; ?>" <?php echo ($selected_location_id == $location->id) ? 'selected=selected' : ''; ?>><?php echo ucfirst($location->name); ?></option>
				<?php } ?>
			</select>
		</span>
	<?php } ?>
	<!--<div class="mb-3 main-content-label page_main_heading">Virtual Training</div>

<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->
<h1 > &nbsp;&nbsp; </h1>

<?php if($show_multi_nylas == 1){ 
	
	$location_path = !empty($selected_location_id) ? '?location='.$selected_location_id : '';
?>
<div class="program_full_detail page-section new_lisiting_block default_template" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label " style="margin-top:0px !important" ><?=$title?>
				<span style="float:right">
				<?php if(!empty($nylas_calendar_api) && $nylas_calendar_api->type == 1){ ?>
					
					<a id="schedule-editor-1" href="javascript:void(0)" class="badge badge-primary delete_row_custom_btn create_appointment_scheduler">Create Appointment Scheduler</a>
					<a id="schedule-editor-2" href="javascript:void(0)" class="badge badge-primary delete_row_custom_btn">View Scheduling Pages</a>
				
				<?php }elseif(!empty($dojo_calendar_api) && $dojo_calendar_api->type == 1){ ?>
					
					<a href="javascript:void(0)" class="badge badge-primary delete_row_custom_btn create_appointment_scheduler" data-toggle="modal" data-target="#dojo-schedule-editor-1">Create Appointment Scheduler</a>
					<a href="javascript:void(0)" class="badge badge-primary delete_row_custom_btn create_appointment_scheduler" data-toggle="modal" data-target="#dojo-schedule-editor-1">View Scheduling Pages</a>
					
				<?php } ?>
				<a href="<?php echo base_url().'admin/appointment-calendar/embed-appointment-scheduler'.$location_path; ?>" class="badge badge-primary delete_row_custom_btn">Embed Scheduler</a>
				
				</div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<!--<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div>-->
					
				</div>
				
				
			  <div class="az-content-body-left order_listing_page online_dojo_users_list" >
			  
		<form id="allDeleteForm" method="post" action="<?php echo($user_level == 1) ?  base_url().'admin/leads/deleteAllLeads' : '';?>">
			<input type="hidden" name="action" value="delete_multi_events">	
       <div class="row table_box rank_traker_api_page appointment_particpants_list">

          <div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
			<h1>&nbsp;</h1>
							
						
                            <table id="example3" class=" table ">
                                <thead>
									<tr>
									   <!-- <th align="left"> &nbsp; </th> -->
									   <?php //if($user_level == 1){ ?>
									   <th  class="wd-5p checkbox_th" style="width: 3% !important;"><input type="checkbox" class="mainCheckbox"><a href="javascript:void(0);"  class="deleteAllLeads"><i class="fa fa-trash"></i></a></th>
									   <?php //} ?>
										<th class="wd-5p">S.No</th>
										<th class="wd-5p">Name</th>
										<th class="wd-5p">Email</th>
										<th class="wd-5p">Phone</th>
										<th class="wd-5p">Event <br/>Name</th>
										<th class="wd-5p">Appointment <br/>Date</th>
										<th class="wd-10p">Appointment <br/>Time</th>
										<th class="wd-5p">Status</th>
										<th class="wd-15p">Action</th>
									</tr>
                                </thead>
                                <tbody>
								<?php 
									if(!empty($nylas_events)){
									
									date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
									
									$appointment_calendar_api = $this->query_model->appointment_calendar_api();
									
									$i = 1;
										foreach($nylas_events as $event){
											
										$is_delete_applied = 0;
										$user_can_cancel_event = 0;
										
										if(strtotime($event->start_time) < strtotime(date('Y-m-d H:i:s')) || $event->event_status == "cancelled"){
											$is_delete_applied = 1;
										}else{
											$is_delete_applied = 2;
											$user_can_cancel_event = ($event->event_status == "confirmed") ? 1 : 0;
										}
								?>
								<tr class="nylas_event_<?php echo $event->id; ?> dojo_event_<?=$event->edit_hash; ?>">
									
									<th class="wd-5p">
										<?php if($is_delete_applied == 1){ ?>
											<input type="checkbox" class="checkbox_list" name="nylas_event_ids[<?php echo $event->id; ?>]" value="<?php echo $event->id; ?>">
										<?php } ?>
									</th>
									
									<th class="wd-5p"><?php echo $i; ?></th>
                                    <th class="wd-5p"><?php echo $event->participant_name; ?></th>
                                    <th class="wd-5p"><?php echo $event->participant_email; ?></th>
                                    <th class="wd-5p"><?php echo trim(str_replace('<br>','',$event->participant_phone)); ?></th>
                                    <th class="wd-5p"><?php echo $event->event_title; ?></th>
									<th class="wd-5p"><?php echo date('M jS, Y',strtotime($event->start_time)); ?></th>
									<th class="wd-10p"><?php echo date('h:iA',strtotime($event->start_time)); ?> - <?php echo date('h:iA',strtotime($event->end_time)); ?></th>
									<th class="wd-5p event_status_<?=$event->edit_hash; ?>"><span class="badge badge-pill badge-secondary lead_type_field <?php echo $event->event_status; ?>" ><?php echo ucfirst($event->event_status); ?></span></th>
									
                                    <th class="wd-15p">
									<a href="javascript:void(0)" class="view_lead_detail" event_id="<?php echo $event->event_id; ?>" participant_email="<?php echo $event->participant_email; ?>" ><i class="fa fa-eye"></i></a>&nbsp;&nbsp;
									<?php if($is_delete_applied == 1){ ?>
									<a class="ajax_event_record_delete" data-toggle="modal" data-target="#popupDeleteEvent" item_id="<?php echo $event->id; ?>" table_name="tbl_nylas_calendar_events" item_title="<?=$event->participant_name?>" style="cursor:pointer"><i class="fa fa-trash"></i></a>
									<?php }elseif($is_delete_applied == 2){ ?>
										<!--<a class="ajax_delete_booking cancel_event_<?=$event->edit_hash; ?>" data-toggle="modal" data-target="#popupDeleteBooking" booking_id="<?php echo $event->id; ?>" edit_hash="<?=$event->edit_hash; ?>" table_name="tbl_nylas_calendar_events" item_title="<?=$event->participant_name?>" style="cursor:pointer;"><i class="fa fa-trash"></i></a> -->
									<?php } ?>
									
									<?php if($user_can_cancel_event == 1 && $appointment_calendar_api['calendar_api'] == "dojo_calendar"){ ?>
										<br/>
										<a class="ajax_cancel_booking cancel_event_<?=$event->edit_hash; ?>" data-toggle="modal" data-target="#popupCancelBooking" booking_id="<?php echo $event->id; ?>" edit_hash="<?=$event->edit_hash; ?>" table_name="tbl_nylas_calendar_events" item_title="<?=$event->participant_name?>" style="cursor:pointer;">Cancel Booking</a>
									<?php } ?>
									
									
									</th>
								</tr>
								<?php $i++; } } ?>
                            </tbody>
						</table>
							
          </div>
        </div>
		</form>
     </div><!-- az-content-body -->
	 
	 
				
 
<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />	


</div>	

	</div>			
<?php } ?>
		
</div>
</div>
</div>
</div>
</div>

<input type="hidden" name="mod_type" value="apis_manager" id="custom_mod_type" />
	

<script >
$(document).ready(function(){
	
	
	$('.mainCheckbox').click(function(){
		if($(this).is(":checked")){

			$.each($('.checkbox_list'), function(){
				 $(this).prop('checked',true);
			})
		}else{
			$.each($('.checkbox_list'), function(){
				 $(this).prop('checked',false);
			})
			
		}
	})
	
	$('.deleteAllLeads').click(function(){
		
		if(confirm('Are you sure to delete these records?')){
			
			var formData = $( "#allDeleteForm" ).serialize();
			$.ajax({
				url : '<?=base_url();?>admin/leads/multi_events_delete',
				type :'POST',
				dataType :'json',
				data : {formData : formData, action: 'delete_records'}
			}).done(function(result){
				if(result == 1){
					
					location.reload();
					
				}else if(result == 0){
					alert('Please select any record for delete');
				}
			});
		}
	})
	
	
	
})



</script>

<?php if(!empty($nylas_calendar_api) && $nylas_calendar_api->type == 1){ ?>
   <script src="https://schedule.nylas.com/schedule-editor/v1.0/schedule-editor.js" type="text/javascript"></script>
	<!-- Create a button and give it an ID to reference later --> 
	<!--<button type="button" id="schedule-editor" style="display:none">Open Schedule Editor</button>-->

	<script>
	
	<?php 
	
		$accessToken = '';
		if($nylas_calendar_api->multi_calendar_check == 1){
			$location_detail = $this->query_model->getNylasMultiLocations($selected_location_id);
			$accessToken = !empty($location_detail) ? $location_detail[0]->nylas_calendar_access_token : $nylas_calendar_api->access_token;
		}else{
			$accessToken = $nylas_calendar_api->access_token;
		}
		
		
		$this->db->select('title');
		$school_name = $this->query_model->getBySpecific('tblsite','id',1);
		$school_name = $school_name[0]->title;
		
		$this->db->select(array('thank_you_text','thank_you_text_secondary'));
		$nylas_calendar_api_detail = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
		
	?>
	<?php for($i = 1; $i <= 2; $i++){ ?>
		var btn_<?php echo $i; ?> = document.getElementById('schedule-editor-<?php echo $i; ?>');
	  btn_<?php echo $i; ?>.addEventListener('click', function() {
		// Prompt the Schedule Editor when a user clicks on the button
		nylas.scheduler.show({
		pageDomain: '<?php echo base_url(); ?>calendar',
		  auth: {
			// Account <ACCESS_TOKEN> with active calendar scope
			accessToken: "<?php echo $accessToken; ?>", 
		  },
		  style: {
			// Style the Schedule Editor
			tintColor: '#32325d',
			backgroundColor: 'white',
		  },
		  behavior: {
			//displayOnly: ['event-info', 'opening-hours', 'calendars','custom-fields'],
			displayOnly: ['event-info', 'opening-hours', 'calendars'],
			disableSlugChanges: true,
			//disableEditing: ['slug', 'available_days_in_future']
			//disableEditing: ['slug']

		  },
		  defaults: {
			
			event: {
			  //title: '<?php echo $school_name; ?>',
			  location: '<?php echo $school_name; ?>',
			  capacity: 150,
			 // duration: 30,
			},
			"reminders": [
				{
				  "time_before_event": 5252600,
				  "delivery_method": "webhook",
				  "delivery_recipient": "both",
				  "webhook_url": "<?php echo base_url(); ?>webhook/reminders"
				}
			  ],
			"appearance": {
			  //"color": "#0068D3",
			  "company_name": "<?php echo $school_name; ?>",
			  //"show_nylas_branding": false,
			  //"show_autoschedule": true,
			  //"logo": "https://f376-test-bucket.s3.amazonaws.com/nylas-scheduling/43/generic-logo.jpg",
			  // "submit_text": "",
			  "show_timezone_options": false,
			  "show_week_view": false,
			  "thank_you_text": '<?php echo $nylas_calendar_api_detail[0]->thank_you_text; ?>',
			  "thank_you_text_secondary": '<?php echo $nylas_calendar_api_detail[0]->thank_you_text_secondary; ?>',
			  //"privacy_policy_redirect": "<?php echo base_url().'Calendar/thankyou'; ?>",
			  //"thank_you_redirect": "<?php echo base_url().'Calendar/thankyou'; ?>",
			},
			booking: {
			  //min_buffer: 30,
			  additional_fields: [
				{
				"type": "phone",
				"label": "Phone Number",
				"name": "phone",
				"order": 1,
				"required": true
				},
				{
				"type": "text",
				"label": "Location",
				"name": "location",
				"order": 2,
				"required": true
				},
			  ],
			 // min_booking_notice: 120,
			 // confirmation_method: "automatic",
			 // interval_minutes: 15,
			  confirmation_emails_to_host: false,
			  confirmation_emails_to_guests: false, //up
			  additional_guests_hidden: true, //up
			  //calendar_invite_to_guests: true,
			  opening_hours: [
				{
				 // account_id: "80rsb0w9x2jmwpy6zujgahb2z",
				  start: "00:00",
				  end: "23:30",
				  days: [
					"M",
					"T",
					"W",
					"R",
					"F",
					"S",
					"U",
				  ]
				}
				
				
			  ],
			  //available_days_in_future: 14,
			  //min_cancellation_notice: 180
			},
		  },
		});
	  });
	  
	<?php } ?>
	  
	 
	  
	</script>
<?php } ?>
<input type="hidden" class="nylas_scheduling_popup"  value="0">
<script type="text/javascript">
$(window).load(function(){
	<?php if(isset($_GET['type']) && $_GET['type'] == "calendar"){?>
		var btn_1 = document.getElementById('schedule-editor-1');
		btn_1.click();
		var pageUrl = '<?php echo base_url().'admin/appointment-calendar/index'; ?>';
		window.history.pushState('', '', pageUrl);
	<?php } ?>
})
	jQuery(document).ready(function($){
	
	$('body').on('click','#schedule-editor-1,#schedule-editor-2', function(){
		setTimeout(function(){
			if ( $(".nylas-backdrop").length) {
				$('.nylas_scheduling_popup').val(1);
				//alert('exit');
			}else{
				$('.nylas_scheduling_popup').val(0);
				//alert('not exit');
			}
		},2000)
		
		
	});
	
	$('body').click(function() {
		var nylas_scheduling_popup = $('.nylas_scheduling_popup').val();
		//alert(nylas_scheduling_popup);
		if(nylas_scheduling_popup == 1){
			
			$('.nylas_scheduling_popup').val(0);
			
			$.ajax({ 					
				type: 'POST',
				//dataType: 'json',
				url: "<?php echo base_url().'cron/cron_for_update_nylas_scheduler_pages'; ?>",						
				data: { upaction : ''}					
				}).done(function(msg){ 
					//alert('success');
				});
			
			
		}
		
	});
		
	
	
		
		
		$('body').on('change','.nylas_scheduling_page',function(){
			//var number = $(this).attr('number');
			var element = $(this).find('option:selected'); 
			var scheduling_page_slug = element.attr("scheduling_page_slug");
			var scheduling_page_name = element.attr("scheduling_page_name");
			
			$('.scheduling_page_name').val(scheduling_page_name);
			$('.scheduling_page_slug').val(scheduling_page_slug);
		})
		
		
		$('body').on('change','.page_slug',function(){
			var element = $(this).find('option:selected');
			var page_title = element.text();
			
			$('.page_title').val(page_title);
		})
		
		
	});
</script>

<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>



 <div id="popupDeleteItem" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="admin/apis_manager/ajax_delete_webhook_apis" method="post" id="deleteForm">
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
	
<div id="fullAlternatePopup" class="modal">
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
		  
		  <input type="hidden" name="program_id" value="<?php echo $this->uri->segment(4) ?>" class="" />
		  <input type="hidden" name="cat_id" value="<?php echo $this->uri->segment(6) ?>" class="" />
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	

<script src="<?=base_url();?>assets_admin/lib/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>

<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>
<script type="text/javascript">




<?php $default_sort_field = ($user_level == 1) ? 1 : 0; ?>
$(document).ready(function() {
   // For a doughnut chart
		$('.table').DataTable({
		 "ordering": true,
		 "order": [[ "<?php echo $default_sort_field; ?>", "asc" ]],
			responsive: true,
			language: {
				searchPlaceholder: 'Search...',
				sSearch: '',
			},
			"columnDefs": [
            {
				<?php if($user_level == 1){ ?>
               "targets": [0,9],
				<?php }else{ ?>
				"targets": [8],
				<?php } ?>
                orderable: false
              },
          ]
        });
		
		
		$('[data-toggle="popover"]').popover();

        $('[data-popover-color="head-primary"]').popover({
          template: '<div class="popover popover-head-primary" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
        });
		
		
	/*	$('body').on('click','.ajax_lead_info_record_delete', function(){
			var item_id = $(this).attr('item_id');
			var lead_type = $(this).attr('lead_type');
			var item_title = $(this).attr('item_title');
			var email = $(this).attr('email');
			var form_action = "admin/leads/ajax_delete_single_lead";
			if (!confirm('Are you sure?')) return false;
			$.ajax({ 					
			type: 'POST',						
			url: form_action,						
			data: { item_id : item_id,lead_type:lead_type,item_title:item_title,email:email, action:'delete_single_lead'}					
			}).done(function(msg){ 
			if(msg == 1){
				
				$('.'+lead_type+'_'+item_id).remove();
				
			}
			else{
				alert("Oops! Something went wrong!");
				return false;
						
			}
		})
	})*/
	
	 $('body').on('click','.view_lead_detail',function(){
		   var event_id = $(this).attr('event_id');
		   var participant_email = $(this).attr('participant_email');
		   
		   $.ajax({
				url : '<?=base_url();?>admin/leads/ajax_nylas_event_info',
				type :'POST',
				dataType :'html',
				data : {event_id : event_id,participant_email:participant_email,action: 'get_record'}
			}).done(function(result){
				
				$('#popupEventInfo').modal({
					backdrop: 'static',
					keyboard: false
				})
				//$('.user_name_info').html(popup_title);
				$('#order_lead_info').html(result);
			});
	   })
	   
	   
	   $('body').on('click','.ajax_event_record_delete', function(){
			
			var item_id = $(this).attr('item_id');
			var table_name = $(this).attr('table_name');
			var item_title = $(this).attr('item_title');
			
			$('#popupDeleteEvent').find('.delete_modal_title').html(item_title);
			$('#popupDeleteEvent').find('#delete_record_id').val(item_id);
			$('#popupDeleteEvent').find('#delete_record_table_name').val(table_name);
		})
		
		
		
		
		$('body').on('click','.ajax_popup_delete_event_btn', function(){
		
				var formData = $('#popupDeleteEvent').find('form').serialize();
				var form_action = $('#popupDeleteEvent').find('form').attr('action');
				var item_id = $('#popupDeleteEvent').find('#delete_record_id').val();
				var section_type = $('#popupDeleteEvent').find('#delete_record_section_type').val();
				var table_name = $('#popupDeleteEvent').find('#delete_record_table_name').val();
				//alert(table_name); return false;
				var is_mobile_and_tablet = $("#is_mobile_and_tablet").val();
				var is_tablet_device = $("#is_tablet_device").val();
				
				$.ajax({ 					
					type: 'POST',						
					url: form_action,						
					data: { formData : formData}					
					}).done(function(msg){ 
					
					if(msg == 1){
						
						if(table_name == "tbl_nylas_calendar_events"){
							if(is_mobile_and_tablet == 1 || is_tablet_device == 1){
								$('.nylas_event_'+item_id).closest('tr').next().remove();
							}
						}
						
						
						$('.nylas_event_'+item_id).remove();
						$('#popupDeleteEvent').modal('hide');
						
						$('#responsePopup').modal('show');
						$('#responsePopup').find('.action_response_msg').html('Successfully deleted!');
						
						//reArrageListSortPositions();
						
						setTimeout(function() {
								$('#responsePopup').modal('hide');
								
						}, 3000);
						
						
						
					}
					else{
						alert("Oops! Something went wrong!");
						return false;
								
					}
				});
					
			})
			
		
		
		
	   $('body').on('click','.ajax_cancel_booking', function(){
			$('#cancelBookingForm').show();
			$('.booking_cancel_response').hide();
			$('#event_cancel_reason').val('');
			
			var booking_id = $(this).attr('booking_id');
			var edit_hash = $(this).attr('edit_hash');
			
			$('#popupCancelBooking').find('#cancel_booking_id').val(booking_id);
			$('#popupCancelBooking').find('#cancel_booking_edit_hash').val(edit_hash);
			$('#popupCancelBooking').find('.modal-footer').show();
		})
		
		
		
		$('body').on('click','.ajax_popup_cancel_event_btn', function(){
			
			var err = 0
			var event_cancel_reason=$('#event_cancel_reason').val();
			var edit_hash = $('#popupCancelBooking').find('#cancel_booking_edit_hash').val();
			
			
			if(event_cancel_reason.length == 0){
				 err = 1;
			}
			
			
			if(err == 1){
				alert('Enter Reason for canceling');
			}else{
				
				$('#popupCancelBooking').find('.modal-footer').hide();
				$('#cancelBookingForm').hide();
				
				$('.booking_cancel_response').show();
				$('.booking_cancel_response').html('<img class="loading-img" src="<?php echo base_url().'assets_admin/img/pre_loader.gif' ?>"><p class="loading-text">Please wait for few seconds...</p>');
				
				
				var formData = $('#popupCancelBooking').find('form').serialize();
				
				$.ajax({
					url : '<?=base_url();?>appointment/ajax-request',
					type :'POST',
					dataType :'json',
					data : {formData : formData,request_type:'cancel',action: 'cancel_appointment'}
				}).done(function(result){
					
					$('.booking_cancel_response').html('');
					$('.cancel_event_'+edit_hash).hide();
					
					if(result.res == 1){
						$('.booking_cancel_response').html('<h2><i class="fa fa-check"></i> '+result.thank_you_text+'</h2><div>'+result.thank_you_text_secondary+'</div>');
						
						$('#event_cancel_reason').val('');
						//event_status_
						$('.event_status_'+edit_hash).html('<span class="badge badge-pill badge-secondary lead_type_field cancelled">Cancelled</span>');
					}else if(result.res == 0){
						if(result.error_type == "already_cancelled"){
							$('.booking_cancel_response').html('<h2><i class="fa fa-close"></i> '+result.error_msg_text_1+'</h2><div>'+result.error_msg_text_2+'</div>');
							
							$('#event_cancel_reason').val('');
							$('.event_status_'+edit_hash).html('<span class="badge badge-pill badge-secondary lead_type_field cancelled">Cancelled</span>');
						}
						
					}
				});
				return true;
				
			}
					
			})
		
		
		
		
		
		
		
	   $('body').on('click','.ajax_delete_booking', function(){
			$('#deleteBookingForm').show();
			$('.booking_delete_response').hide();
			$('#event_delete_reason').val('');
			
			var booking_id = $(this).attr('booking_id');
			var edit_hash = $(this).attr('edit_hash');
			
			$('#popupDeleteBooking').find('#delete_booking_id').val(booking_id);
			$('#popupDeleteBooking').find('#delete_booking_edit_hash').val(edit_hash);
			$('#popupDeleteBooking').find('.modal-footer').show();
		})
		
		
		
		$('body').on('click','.ajax_popup_delete_booking_btn', function(){
			
			var err = 0
			var event_delete_reason=$('#event_delete_reason').val();
			var edit_hash = $('#popupDeleteBooking').find('#delete_booking_edit_hash').val();
			var is_mobile_and_tablet = $("#is_mobile_and_tablet").val();
			var is_tablet_device = $("#is_tablet_device").val();
			
			$('#popupDeleteBooking').find('.modal-footer').hide();
			/*if(event_delete_reason.length == 0){
				 err = 1;
			}*/
			
			
			if(err == 1){
				alert('Enter Reason for canceling');
			}else{
				
				$('#deleteBookingForm').hide();
				
				$('.booking_delete_response').show();
				$('.booking_delete_response').html('<img class="loading-img" src="<?php echo base_url().'assets_admin/img/pre_loader.gif' ?>"><p class="loading-text">Please wait for few seconds...</p>');
				
				
				var formData = $('#popupDeleteBooking').find('form').serialize();
				
				$.ajax({
					url : '<?=base_url();?>appointment/ajax-request',
					type :'POST',
					dataType :'json',
					data : {formData : formData,request_type:'delete',action: 'cancel_appointment'}
				}).done(function(result){
					
					$('.booking_delete_response').html('');
					$('.cancel_event_'+edit_hash).hide();
					
					if(is_mobile_and_tablet == 1 || is_tablet_device == 1){
						$('.dojo_event_'+edit_hash).closest('tr').next().remove();
					}
					
					$('.dojo_event_'+edit_hash).remove();
					
					if(result.res == 1){
						$('.booking_delete_response').html('<h2><i class="fa fa-check"></i> '+result.thank_you_text+'</h2><div>'+result.thank_you_text_secondary+'</div>');
						
						$('#event_delete_reason').val('');
						//event_status_
						$('.event_status_'+edit_hash).html('<span class="badge badge-pill badge-secondary lead_type_field cancelled">Cancelled</span>');
					}else if(result.res == 0){
						if(result.error_type == "already_cancelled"){
							$('.booking_delete_response').html('<h2><i class="fa fa-close"></i> '+result.error_msg_text_1+'</h2><div>'+result.error_msg_text_2+'</div>');
							
							$('#event_delete_reason').val('');
							$('.event_status_'+edit_hash).html('<span class="badge badge-pill badge-secondary lead_type_field cancelled">Cancelled</span>');
						}
						
					}
				});
				return true;
				
			}
					
			})
		
		
		
		$('body').on('change','.nylas_calendar_location',function(){
			var redirect_path = $(this).val();
			window.location.href = '<?php echo base_url(); ?>admin/appointment-calendar/index?location='+redirect_path;
		})
		
		
	
		
});
</script>

<?php if(!empty($dojo_calendar_api) && $dojo_calendar_api->type == 1){ ?>
	

	<script type="text/javascript">

		$(document).ready(function() {
			
			
			
			$('body').on('click','.CreatePageItem', function(){
				$('.dojoSchedularUpdateBox,.schedular_title').show();
				$('.schedular_listing_view').hide();
				$('.show_scheduling_pages').addClass('backlink');
			})
			
			$('body').on('click','.create_appointment_scheduler', function(){
				$('.show_scheduling_pages').trigger('click');
			});
			
			$('body').on('click','.show_scheduling_pages', function(){
				$('.dojoSchedularUpdateBox,.schedular_title').hide();
				$('.schedular_listing_view').show();
				$('.show_scheduling_pages').removeClass('backlink');
				
				var location_id = $('.dojo_calendar_location_id').val();
				$.ajax({
					url : '<?=base_url();?>admin/appointment-calendar/ajax-request',
					type :'POST',
					dataType :'html',
					data : {location_id : location_id,action: 'view_schedulers'}
				}).done(function(result){
					$('.dojo_calendar_schedulers').html(result);
					
				});
			})
			
			
			$('body').on('click','.update_event_tabs', function(){
				var action_type = $(this).attr('action_type');
				$('.update_event_tabs').removeClass('active');
				$(this).addClass('active');
				
				$('.EventInfoDetailBox').show();
				$('.OpeningHoursDetailBox').hide();
				
				if(action_type == "opening_hours"){
					$('.EventInfoDetailBox').hide();
					$('.OpeningHoursDetailBox').show();
				}
			})
			
			$('body').on('change','.schedular_types',function(){
				var selected_value = $(this).val();
				var field_type = $(this).attr('field_type');
				
				$('.'+field_type).hide();
				$('.'+field_type+'_'+selected_value).show();
			})
			
			
			
			$('body').on('click','.update_scheduler', function(){
				$('.dojoSchedularUpdateBox,.schedular_title').show();
				$('.schedular_listing_view').hide();
				$('.show_scheduling_pages').addClass('backlink');
				
				var scheduler_id = $(this).attr('scheduler_id');
				var action_type = $(this).attr('action_type'); 
				var scheduler_title = $(this).attr('scheduler_title');
				//var timezone = $(this).attr('timezone');
				//var country_code = $(this).attr('country_code');
				var location_id = $('.dojo_calendar_location_id').val();
				
				
				$.each($('.update_event_tabs'),function(){
					$(this).removeClass('active');
					if($(this).attr('action_type') == "event_info"){
						$(this).addClass('active');
					}
				})
				
				 $.ajax({
						url : '<?=base_url();?>admin/appointment-calendar/ajax-request',
						type :'POST',
						dataType :'html',
						data : {action_type : action_type,scheduler_id:scheduler_id,location_id:location_id,action: 'view_scheduler_form'}
					}).done(function(result){
						$('.dojo_scheduler_update_form').html(result);
						
						if(action_type == "edit"){
							$('.schedular_title').html('<i class="fa fa-angle-right"></i> '+scheduler_title);
							$('.view-page-link,.delete-page-link').show();
							//var new_country_code = country_code;
							
							//get_timezone_by_country_code(country_code,'on_load',timezone);
						}else{
							$('.schedular_title').html('<i class="fa fa-angle-right"></i> Event Info');
							$('.view-page-link,.delete-page-link').hide();
							
							var country_code = '<?php echo $site_setting[0]->country_code ?>';
							var timezone = '<?php echo $site_setting[0]->timezone ?>';
							get_timezone_by_country_code(country_code,'on_load',timezone);
						}
						
						$.each($('.schedular_types'),function(){
							var selected_value = $(this).val();
							var field_type = $(this).attr('field_type');
							
							$('.'+field_type).hide();
							$('.'+field_type+'_'+selected_value).show();
						})
					});
			})
			
			
			
			$('body').on('click','.save_schedular', function(){
				
				$(this).html('Saving....');
				var form = $("#schedular_form");
					form = form.serialize();
				//console.log(form); return false;
				
				$.ajax({
						url : '<?=base_url();?>admin/appointment-calendar/ajax-request',
						type :'POST',
						dataType :'json',
						data : {formData : form,action: 'save_schedular'}
					}).done(function(result){
						
						if(result.res == 1){
							$('.save_schedular').html('Save & Exit');
							$('.show_scheduling_pages').trigger('click');
						}
					});
					
			})
			
			
			//delete-page-link
			$('body').on('click','.delete-page-link', function(){
				var scheduler_id = $(this).attr('scheduler_id');
				if (!confirm("Are you sure? you want to delete the scheduler?")){
					  return false;
				}
				if(scheduler_id != ""){
					
					$.ajax({
						url : '<?=base_url();?>admin/appointment-calendar/ajax-request',
						type :'POST',
						dataType :'json',
						data : {scheduler_id : scheduler_id,action: 'delete_schedular'}
					}).done(function(result){
						
						if(result.res == 1){
							
							$('.show_scheduling_pages').trigger('click');
						}
					});
				}
				
					
			})
			
			$('body').on('change','.country_code_dropdown', function(){
				var country_code = $(this).val();
				get_timezone_by_country_code(country_code,'change');
			})
			
			$('body').on('click','.opening_day_checkbox', function(){
				var number = $(this).attr('number');
				
				if($(this).prop('checked') == true){
					//alert('checked');
				}else{
					var is_any_checked = 0
					$.each($('.week_day_'+number),function(){
						if($(this).prop('checked') == true){
							is_any_checked = 1;
						}
					})
					
					if(is_any_checked == 0){
						$(this).prop('checked', true);
					}
				}
				
				checkOverlappingSchedularTimes();
				
			})
			
			
			$('body').on('click','.delete_opening_hours', function(){
				var number = $(this).attr('number');
				$('.opening_hours_'+number).remove();
				checkOverlappingSchedularTimes();
			})
			
			$('body').on('change','.start_time_hours,.start_time_minutes,.start_time_type,.end_time_hours,.end_time_minutes,.end_time_type',function(){
				checkOverlappingSchedularTimes();
			})
			
			$('body').on('click','.close_overlapping_msg_btn',function(){
				$('.overlapping_sch_time').hide();
			})
			
		});
		
		function checkOverlappingSchedularTimes(){
			
			var form = $("#schedular_form");
				form = form.serialize();
			
				$.ajax({
					url : '<?=base_url();?>admin/appointment-calendar/ajax-request',
					type :'POST',
					dataType :'json',
					data : {formData : form,action: 'check_overlapping_schedular_time'}
				}).done(function(result){
					
					if(result.res == 1){
						if(result.is_time_overlapping == 1){
							$('.overlapping_sch_time').show();
						}else{
							$('.overlapping_sch_time').hide();
						}
					}else{
						$('.overlapping_sch_time').hide();
					}
				});
		}
		
		function get_timezone_by_country_code(country_code, action_type,timezone = ''){
			//alert(country_code+'==>'+action_type+'==>'+timezone);
			if(country_code == "" || country_code == null){
				
					alert('please select country');
				}else{
					 $.ajax({
						url : '<?=base_url();?>admin/setting/ajax_get_timezone_by_country_code',
						type :'POST',
						dataType :'json',
						data : {country_code : country_code, action: 'get_timezone_by_country_code'}
					}).done(function(result){
						
							
							$('.timezone_dropdown').empty();
							
							$.each(result, function(index, element) {
								
								var selected_timezone = '<?php echo $site_setting[0]->timezone ?>';
								//alert(selected_timezone);
								var selected = '';
								if(action_type == "on_load"){
									if(selected_timezone == element){
										selected = "selected = selected";
									}
								}
								$('.timezone_dropdown').append('<option value="'+element+'" '+selected+'>'+element+'</option>');
							});
							
					});
					
				}
		}
		
		function copyToClipboard(element) {
		  // Get the text field
		  
		  var copyText = document.getElementById(element);
		
		  navigator.clipboard.writeText(copyText.value);
		
			$('.'+element).find('span').html('&nbsp; Copied!');
		}
	</script>
	<!-- Modal -->
	<div class="dojoClendarSchedularPopup modal fade" id="dojo-schedule-editor-1" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
	  <div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
		  <div class="modal-header">
			<h5 class="modal-title" id="exampleModalLongTitle"><a href="javascript:void(0)" class="show_scheduling_pages">Scheduling Pages</a> <span class="schedular_title" style="display:none"><i class="fa fa-angle-right"></i> Event Info</span></h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			  <span aria-hidden="true">&times;</span>
			</button>
		  </div>
		  <div class="modal-body ">
				<div class="pages_grid_dojo_view schedular_listing_view">
					<div class="content dojo_calendar_schedulers">
					<!--- showing schedular listing here ---->
					</div>

				</div>
				
				<div class=" dojoSchedularUpdateBox" style="display:none">
					<div class="embed_page_dojo_container page_detail_dojo_view dojo_scheduler_update_form">
					  	  <!--- showing schedular form section here ---->
					</div>


				</div>
		  </div>
		  
		</div>
	  </div>
	</div>
<?php } ?>

<div id="popupEventInfo" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title user_name_info">Appointment Info</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <div class="modal-body">
				<div id="order_lead_info"></div>
		  </div>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
<div id="popupDeleteEvent" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title delete_modal_title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="admin/leads/ajax_delete_nylas_event" method="post" id="deleteRecordForm">
          <div class="modal-body edit-form">
            <div class="row row-xs align-items-center delete_popup_text_block">
					<div class="col-md-12 mg-t-5 mg-md-t-0 text-center">
						<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
						<h2 class="heading">Are you sure?</h2>
						<h5 class="subheading">You will not be able to recover the deleted record.</h5>
					</div>
				</div>
				<input type="hidden" name="delete-item-id" id="delete_record_id" value="">
				<input type="hidden" name="table_name" id="delete_record_table_name" value="">
          </div>
          <div class="modal-footer">
			  <div class="col-md-6 text-left">
				<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn"  data-dismiss="modal">No, cancel please!</a>
			  </div>
			   <div class="col-md-6 text-right">
				<a href="javascript:void(0)" class="btn btn-indigo ajax_popup_delete_event_btn">Yes, Delete It!</a>
			   </div>
          </div>
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
	
<div id="popupCancelBooking" class="modal">
  <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
	<div class="modal-content modal-content-demo">
	  <div class="modal-header">
		<h6 class="modal-title ">Cancel Booking</h6>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		  <span aria-hidden="true">&times;</span>
		</button>
	  </div>
	 
	  <div class="modal-body edit-form">
		<form action="javascript:void(0)" method="post" id="cancelBookingForm">
			<div class="row row-xs align-items-center delete_popup_text_block">
				<div class="col-md-12 mg-t-5 mg-md-t-0 text-center">
					<h2 class="heading">Are you sure?</h2>
					<h5 class="subheading">Reason for canceling *</h5>
					
					<div class="  form-new-holder">
						<textarea class="field full_width_input" name="cancel_reason" id="event_cancel_reason" placeholder="Enter Reason for canceling"></textarea>
					</div>

				</div>
			</div>
			<input type="hidden" name="booking_id" id="cancel_booking_id" value="">
			<input type="hidden" name="edit_hash" id="cancel_booking_edit_hash" value="">
			<input type="hidden" name="table_name" id="cancel_booking_table_name" value="">
		</form>
		
		<div class="booking_cancel_response" style="display:none"></div>
		
	  </div>
	  <div class="modal-footer">
		<!--  <div class="col-md-6 text-left">
			<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn"  data-dismiss="modal">No, cancel please!</a>
		  </div> -->
		   <div class="col-md-12 text-right">
			<a href="javascript:void(0)" class="btn btn-indigo ajax_popup_cancel_event_btn">Yes, Cancel It!</a>
		   </div>
	  </div>
	 
	</div>
  </div><!-- modal-dialog -->
</div><!-- modal -->


	
<div id="popupDeleteBooking" class="modal">
  <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
	<div class="modal-content modal-content-demo">
	  <div class="modal-header">
		<h6 class="modal-title ">Delete Booking</h6>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		  <span aria-hidden="true">&times;</span>
		</button>
	  </div>
	 
	  <div class="modal-body edit-form">
		<form action="javascript:void(0)" method="post" id="deleteBookingForm">
			<div class="row row-xs align-items-center delete_popup_text_block">
				<div class="col-md-12 mg-t-5 mg-md-t-0 text-center">
					<h2 class="heading">Are you sure?</h2>
					<h5 class="subheading">You will not be able to recover the deleted record.</h5>
					
					
					<div class="  form-new-holder">
						<textarea class="field full_width_input" name="cancel_reason" id="event_delete_reason" placeholder="Enter Reason for deleting"></textarea>
					</div>

				</div>
			</div>
			<input type="hidden" name="booking_id" id="delete_booking_id" value="">
			<input type="hidden" name="edit_hash" id="delete_booking_edit_hash" value="">
			<input type="hidden" name="table_name" id="delete_booking_table_name" value="">
		</form>
		
		<div class="booking_delete_response" style="display:none"></div>
		
	  </div>
	  <div class="modal-footer">
		  <div class="col-md-6 text-left">
			<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn"  data-dismiss="modal">No, cancel please!</a>
		  </div> 
		   <div class="col-md-6 text-right">
			<a href="javascript:void(0)" class="btn btn-indigo ajax_popup_delete_booking_btn">Yes, Delete It!</a>
		   </div>
	  </div>
	 
	</div>
  </div><!-- modal-dialog -->
</div><!-- modal -->

<?php
	if(!empty($dojo_calendar_api) && $dojo_calendar_api->type == 1){
		$location_id = isset($multi_nylas_result['location_id']) ? $multi_nylas_result['location_id'] : 0;
?>
	<input type="hidden" class="dojo_calendar_location_id" value="<?php echo $location_id; ?>">
	
	
	
<?php } ?>	

<style>

@media only screen   and (min-device-width : 360px)   and (max-device-width : 767px)  {
	#popupDeleteLeadRecord .modal-content{width: 93%;}
}

@media only screen   and (min-device-width : 600px)   and (max-device-width : 767px)  {
	#popupDeleteLeadRecord .modal-content{width: 80%;}
}

.google_email_address{height: 45px;border-radius: 5px;margin-right: -5px;
  border-right: 0px;
  border-top-right-radius: 0px;
  border-bottom-right-radius: 0px;}
</style>

<script>
$(document).on('click', '.connect_google_btn', function (e) {
    e.preventDefault();

    let email = $('.google_email_address').val().trim();

    if (email === "") {
        alert("Please enter your Google email address.");
        return;
    }
	
	$.ajax({
			url : '<?=base_url();?>admin/appointment-calendar/ajax-request',
			type :'POST',
			dataType :'json',
			data : {email : email,action: 'connect_with_google'}
		}).done(function(result){
			
			if(result.res == 1){
				let redirectUrl = $('.connect_google_btn').attr('href_url');
				if (redirectUrl && redirectUrl !== "") {
					window.location.href = redirectUrl;
				} else {
					alert("Redirect URL missing!");
				}
			}else{
				$('.overlapping_sch_time').hide();
			}
		});

    
});

</script>



	
