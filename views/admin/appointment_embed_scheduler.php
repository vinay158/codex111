<?php $this->load->view("admin/include/header"); ?>
<link rel="stylesheet" href="<?=base_url();?>css/blue/style.css" type="text/css" media="print, projection, screen" />
<link href="<?=base_url();?>assets_admin/lib/lightslider/css/lightslider.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">
<div class="az-content-body-left advanced_page custom_full_page appointment_calendar_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?=$title?></h2>
			</div>
			
		  </div>
	  </div>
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

<?php if($show_multi_nylas == 1){ ?>

<input type="hidden"  class="selected_location_id" value="<?php echo $selected_location_id; ?>">

<div class="program_full_detail page-section new_lisiting_block default_template" id="AlternatingFullWidth">

			
 
<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />	


<div class="program_full_detail page-section new_lisiting_block embed_calendar_listing" id="webhook-api">
				<div class="mb-3 main-content-label" >Embed Appointment Scheduler</div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<!--<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div> -->
					
				</div>
				
				<div class="row row-xs align-items-center mg-b-20 alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							<div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5">Embed Appointment Scheduler</h4>
								  <p>You have <span class="total_alternating_little_row"><?php echo !empty($nylas_embed_calendars) ? count($nylas_embed_calendars) : 0; ?></span> entries</p>
								</div>
								
								<div>
								<?php if(!empty($schedulingPages)){ ?>
								 <a href="javascript:void(0)" class="button_class btn btn-indigo  full_alternate_popup" data-toggle="modal" data-target="#fullAlternatePopup" action_type="add" item_id="" table_name="tbl_nylas_embed_calendars" form_type="little_row" page_slug="">Add New</a>
								 <?php } ?>
								</div>
								
							  </div>
							  
						<ul class="cat_sort_2 ui-sortable alternating_little_row" style="">

					<?php
					$sr_news=0;  
					if(!empty($nylas_embed_calendars)):?>
					<?php foreach($nylas_embed_calendars as $embed_calendar):
					 $sr_news++;
					
					?>
					<li   id="menu_<?=$embed_calendar->id?>" class="little_row_<?=$embed_calendar->id;?> az-contact-info-header">
						<div class="manager-item media">
							<div style="float:left" >
								
								<div class="badge-no"><?=$sr_news?>.</div>	
								<h4  class="little_row_heading_<?=$embed_calendar->id?>"><a href="javascript:void(0)" ><?=$embed_calendar->title;?></a>
								
								<em>
								<?php 
									if($embed_calendar->multi_calendar_allowed == 1){ 
										$selected_schedules = !empty($embed_calendar->schedular_data) ? json_decode($embed_calendar->schedular_data) : '';
										
										$schedularDataArr = array();
										if(!empty($selected_schedules)){
											foreach($selected_schedules as $key => $schedular){
												$schedularDataArr[] = $schedular->scheduling_page_name;
											}
										}
										
								?>
									<p>Scheduler Name - <?php echo (!empty($schedularDataArr)) ? implode(', ',$schedularDataArr) : ''; ?></p>
								<?php }else{ ?>
									<p>Scheduler Name - <?=$embed_calendar->scheduling_page_name?></p>
								<?php } ?>
								
								</em>
								</h4>
							</div>
							<div class="manager-item-opts">
							
							
							
							<nav class="nav">
							  
							  <a href="javascript:void(0)" class="badge badge-primary  full_alternate_popup" data-toggle="modal" data-target="#fullAlternatePopup" action_type="edit" item_id="<?=$embed_calendar->id;?>"  table_name="tbl_nylas_embed_calendars" form_type="little_row" page_slug="<?=$embed_calendar->page_slug;?>">Edit</a>
							  
									<a class="badge badge-primary delete_item" data-toggle="modal" data-target="#popupDeleteItem" item_id="<?=$embed_calendar->id;?>"   table_name="tbl_nylas_embed_calendars" item_title="<?=$embed_calendar->title;?>"  section_type="little_row">Delete</a>
									<!--<div class="az-toggle az-toggle-success alternate_full_width_toogle on"><span></span></div> -->
									
									<a href="javascript:void(0)" id="unpub_<?=$embed_calendar->id; ?>" class="sections_unpublish"  table_name="tbl_nylas_embed_calendars"  is_new="0">
								<div class="az-toggle az-toggle-success alternate_little_toogle toogle_btn <?php echo ($embed_calendar->published == 1) ? 'on' : '';?>" publish_type="<?php echo ($embed_calendar->published == 1) ? 0 : 1;?>"><span></span>
								<input type="hidden" name="publish_type" value="<?php echo ($embed_calendar->published == 1) ? 0 : 1;?>" class="publish_type" />
								</div></a>
						</nav>
							
							</div>
						</div>
					</li>
<?php endforeach;?>								

<?php else: ?>

<?php endif;?>
				</ul>
	  


				</div>
			</div>
		</div>
</div>

</div>	
<?php } ?>
	</div>			

		
</div>
</div>
</div>
</div>
</div>

<input type="hidden" name="mod_type" value="apis_manager" id="custom_mod_type" />
	
<?php $appointment_calendar_api = $this->query_model->appointment_calendar_api(); ?>
<script type="text/javascript">
	jQuery(document).ready(function($){
	
	$('body').on('click','.delete_item', function(){
		var item_id = $(this).attr('item_id');
		var table_name = $(this).attr('table_name');
		var item_title = $(this).attr('item_title');
		var section_type = $(this).attr('section_type');
		
		$('#popupDeleteItem').find('.modal-title').html(item_title);
		$('#popupDeleteItem').find('#delete_item_id').val(item_id);
		$('#popupDeleteItem').find('#delete_item_table_name').val(table_name);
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
				
				var form_type = 'full_width_row';
				if(section_type == "little_row"){
					var form_type = "little_row";
				}
				
				var total_record = $('.total_alternating_'+form_type).html();
				//alert(section_type+'==>'+form_type+'==>'+'.total_alternating_'+form_type+'==>'+total_record); return false;
				total_record = parseInt(total_record) - 1; 
				$('.total_alternating_'+form_type).html(total_record);
				
				
				
				$('.'+form_type+'_'+item_id).remove();
				
				reArrageCustomListSortPositions();
				
				$('#popupDeleteItem').find('.close').trigger('click');
				
			}
			else{
				alert("Oops! Something went wrong!");
				return false;
						
			}
		});
			
	})
	
	function reArrageCustomListSortPositions(){
		
		if ( $(".alternating_little_row").length ) {
			$.each($('.alternating_little_row'),function(k, v){
				var sort_list_li = $(this).find('li');
				$.each(sort_list_li,function(key, value){
					$(this).find('.badge-no').html(parseInt(key)+1+'.');
				});
			});
		}
		
	}
	
	
	
	$('body').on('click','.full_alternate_popup', function(){
		
		var action_type = $(this).attr('action_type');
		var item_id = $(this).attr('item_id');
		var table_name = $(this).attr('table_name');
		var form_type = $(this).attr('form_type');
		var selected_location_id = $('.selected_location_id').val();
		//alert(selected_location_id);return false;
		var mod_type = $("#mod_type").val().toLowerCase();
		var page_slug = $(this).attr('page_slug');
		//fullAlternatePopup
		
		$('#fullAlternatePopup').find('.modal-title').html(action_type + ' Embed Appointment Scheduler');
		
		
		$.ajax({

				url : 'admin/'+mod_type+'/ajax_full_alternate_popup',
				type : 'POST',
				data :{action_type : action_type, item_id : item_id,table_name:table_name,form_type:form_type,selected_location_id:selected_location_id},
				success:function(data){
					
					$('#form_alternate_popup').html(data);
					
					get_program_list(page_slug);
					
					
				}

		});
		
		
			
	})
	
	$('body').on('change','.schedular_page_slug',function(){
			
		var schedular_page_slug = $(this).val();
		
		get_program_list(schedular_page_slug);
		
	})
		
		
		function get_program_list(schedular_page_slug){
			<?php if($appointment_calendar_api['is_exclude_programs'] == 1){ ?>
			var is_multi_calendar_allowed = $('.is_multi_calendar_allowed').val();
			var request_item_id = $('.request_item_id').val();
			var request_action = $('.request_action').val();
			var request_location_id = $('.request_location_id').val();
			
			if(is_multi_calendar_allowed == 1){
				$.each($('.multi_schedular_checkbox'),function(){
					var is_checked = 0;
					if($(this).prop('checked')){
						 is_checked = 1;
					}
						var scheduler_id = $(this).attr('scheduler_id');
							$.ajax({

								url : '<?php echo base_url().'admin/appointment-calendar/ajax-request'; ?>',
									type : 'POST',
									dataType :'html',
									data :{schedular_page_slug:schedular_page_slug, is_multi_calendar_allowed:is_multi_calendar_allowed,request_item_id:request_item_id,request_action:request_action,request_location_id:request_location_id,scheduler_id:scheduler_id, action: 'get_programs_list'},
									success:function(data){
										
										$('.exclude_program_list_multiple_'+scheduler_id).html(data);
										if(is_checked == 1){
											$('.exclude_program_list_multiple_'+scheduler_id).show();
										}else{
											$('.exclude_program_list_multiple_'+scheduler_id).hide();
										}
										
									}

							});
					
					
				})
			}else{
				$.ajax({

						url : '<?php echo base_url().'admin/appointment-calendar/ajax-request'; ?>',
							type : 'POST',
							dataType :'html',
							data :{schedular_page_slug:schedular_page_slug, is_multi_calendar_allowed:is_multi_calendar_allowed,request_item_id:request_item_id,request_action:request_action,request_location_id:request_location_id, action: 'get_programs_list'},
							success:function(data){
								
								$('.exclude_program_list_single').html(data);
								
								/*if(is_multi_calendar_allowed == 1){
									$('.exclude_program_list_multiple').html(data);
								}else{
									$('.exclude_program_list_single').html(data);
								}*/
							}

					});
			}
			<?php } ?>	
			
		}
		
	$('body').on('click','.multi_schedular_checkbox',function(){
		var scheduler_id = $(this).attr('scheduler_id');
		
		if($(this).prop('checked')){
			$('.exclude_program_list_multiple_'+scheduler_id).show();
		}else{
			$('.exclude_program_list_multiple_'+scheduler_id).hide();
		}
	})
		
	$('body').on('keyup','.required_field', function(){
		var check = $(this).val();
		if(check == '') {
			$(this).css('border','1px solid red');
		}else{
			$(this).css('border','1px solid rgb(223,223,223)');
		}
	});
	
	$('body').on('change','.required_field', function(){
		var check = $(this).val();
		if(check == '') {
			$(this).css('border','1px solid red');
		}else{
			$(this).css('border','1px solid rgb(223,223,223)');
		}
	});
	
	$('body').on('click','.save_full_row_add_btn', function(){
		
		var alt_row_form_type = $("#alt_row_form_type").val();
		
		
		$('.form_error_msg').hide();
		var error = 0;
		$.each($('.required_field'),function(){
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				error = 1;
			}
		})
		
		var mod_type = $("#mod_type").val().toLowerCase();
		
		if(error == 0){
			
			var formData = $('#fullAlternateAddForm').serialize();
			
			$.ajax({ 					
				type: 'POST',						
				url : 'admin/'+mod_type+'/ajax_save_full_alternate_row',
				dataType : 'json',
				data: { formData : formData}					
				}).done(function(data){ 
				
				if(data.res == 1){
					
					if(data.form_action == "add"){
						
						var form_type = data.form_type;
						var total_numbers = $('.alternating_'+form_type+' li').length;
						var new_number = 1;
						if(new_number > 0){
							new_number = parseInt(total_numbers) + 1;
						}
						
						var total_record = $('.total_alternating_'+form_type).html();
						total_record = parseInt(total_record) + 1; 
						$('.total_alternating_'+form_type).html(total_record);
						
						$('.alternating_'+form_type).append('<li id="menu_'+data.id+'" class="'+form_type+'_'+data.id+'   az-contact-info-header ui-sortable-handle "><div class="manager-item media"><div style="float:left;"><div class="badge-no">'+new_number+'.</div><h4 class="'+form_type+'_heading_'+data.id+'"><a href="javascript:void(0)">'+data.title+'</a><em><p>Scheduler Name - '+data.scheduling_page_name+'</p></em></h4></div><div class="manager-item-opts"><nav class="nav"><a href="javascript:void(0)" class="badge badge-primary  full_alternate_popup" data-toggle="modal" data-target="#fullAlternatePopup" action_type="edit" item_id="'+data.id+'" table_name="'+data.table_name+'" form_type="'+form_type+'" page_slug="'+data.page_slug+'">Edit</a><a class="badge badge-primary delete_item" data-toggle="modal" data-target="#popupDeleteItem" item_id="'+data.id+'" table_name="'+data.table_name+'" item_title="'+data.title+'" section_type="'+form_type+'">Delete</a><a href="javascript:void(0)" id="unpub_'+data.id+'" class="sections_unpublish" table_name="'+data.table_name+'" is_new="1"><div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn on" publish_type="0"><span></span><input type="hidden" name="publish_type" value="0" class="publish_type"></div></a></nav></div></div></li>');
						
						
						$('#fullAlternatePopup').find('.close').trigger('click');
						//$('#fullAlternatePopup').modal('hide');
						
						//$('#responsePopup').find('.action_response_msg').html('Successfully added!');
					}else{
						
						var item_id = data.id;
						var form_type = data.form_type;
						//alert('.'+form_type+'_heading_'+item_id); return false;
						$('.'+form_type+'_heading_'+item_id).find('a').html(data.title );
						$('.'+form_type+'_heading_'+item_id).find('em').html('<p>'+data.scheduling_page_name+'</p>');
						
						
						$('#fullAlternatePopup').find('.close').trigger('click');
						//$('#fullAlternatePopup').modal('hide');
						
						//$('#responsePopup').find('.action_response_msg').html('Successfully updated!');
					
					}
					
					//$('#responsePopup').modal('show');
					//setTimeout(function() {$('#responsePopup').modal('hide');}, 3000);
					
				}
			});
			
		}else{
			$('.form_error_msg').show();
		}
		
			
	})
	
		
	$("body").on('click','.sections_unpublish',function(){
		//alert('adsfdasf');
			var pub_id = $(this).attr("id").substr(6);
			var mod_type = $("#custom_mod_type").val().toLowerCase();
			var table_name = $(this).attr('table_name');
			var is_new = $(this).attr('is_new');
			var publish_type = $(this).children(".toogle_btn").attr('publish_type');
			//alert(pub_id+'=>'+mod_type+'=>'+table_name+'=>'+is_new+'=>'+publish_type); return false;
			var updated_type = 1;
			if(publish_type == 1){
				updated_type = 0;
			}
			
			
			if(is_new == 1){
				if(updated_type == 1){
					$(this).find('.az-toggle').removeClass('on');
				}else{
					$(this).find('.az-toggle').addClass('on');
				}
			}
			
			$(this).children(".toogle_btn").attr('publish_type',updated_type); 
			
			$.ajax({ 					
			type: 'POST',						
			url: 'admin/'+mod_type+'/ajaxPublishWebhookApi',						
			data: { pub_id : pub_id, publish_type: publish_type,table_name: table_name }					
			}).done(function(msg){ 
			if(msg == 1){
				
			}
			else{
			//setTimeout('$("#alert-holder").html("<div><b class=red>Unable to Unpublish.</b></div>")',1000);
			//alert(msg);
			}
			});
			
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
		
		$('body').on('change','.nylas_calendar_location',function(){
			var redirect_path = $(this).val();
			window.location.href = '<?php echo base_url(); ?>admin/appointment-calendar/embed-appointment-scheduler?location='+redirect_path;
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
		  
		  <input type="hidden" name="selected_location_id" value="<?php echo $selected_location_id; ?>" class="" />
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

$(document).ready(function() {
   // For a doughnut chart
		
		
		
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
	
});
</script>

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
	

<style>

@media only screen   and (min-device-width : 360px)   and (max-device-width : 767px)  {
	#popupDeleteLeadRecord .modal-content{width: 93%;}
}

@media only screen   and (min-device-width : 600px)   and (max-device-width : 767px)  {
	#popupDeleteLeadRecord .modal-content{width: 80%;}
}
	
</style>

<script>
	$(document).ready(function(){
		
	})
</script>



	
