<?php $this->load->view("admin/include/header"); ?>

<div class="az-content-body-left advanced_page custom_full_page form_module_listing_page sparkpost_mail_flow_page" >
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
	<!--<div class="mb-3 main-content-label page_main_heading">Virtual Training</div>

<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->

<?php 

	if(!empty($elastic_mail_flows)){ 
		foreach($elastic_mail_flows as $sparkpost_flow){
			
?>
<h1 > &nbsp;&nbsp; </h1>


<div class="program_full_detail new_lisiting_block default_template sparkpost_email_flow_head" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label sparkpost_heading_area" style="margin-top:0px !important" >
				<span class="flow_title_<?php echo $sparkpost_flow->id; ?> flow_text_title"><?php echo $sparkpost_flow->title; ?></span>
				<input type="text" value="<?php echo $sparkpost_flow->title; ?>" class="flow_title_edit_input flow_title_input_<?php echo $sparkpost_flow->id; ?>"  flow_id="<?php echo $sparkpost_flow->id; ?>" style="display:none">
				<a href="javascript:void(0)" class="flow_title_edit" flow_id="<?php echo $sparkpost_flow->id; ?>"><i class="fas fa-edit "></i></a>
				
				<?php if($sparkpost_flow->is_calendar_flow != 1){ ?>

					<span style="float:right" class="duplicate_flow_box"><a  class="duplicate_mail_flow_btn ajax_record_duplicate" data-toggle="modal" data-target="#popupDuplicateItem" item_id="<?=$sparkpost_flow->id;?>"   table_name="tbl_elastic_mail_flows" item_title="<?=$sparkpost_flow->title;?>" section_type="full_width" form_action="admin/<?=$link_type?>/duplicate_form" redirect_path="admin/<?=$link_type?>">Duplicate Email Autoresponder Flow</a>
					
					<?php if($sparkpost_flow->id != 1 && $sparkpost_flow->is_default_program_cat_flow != 1){ ?>
						<a id="delitem_<?=$sparkpost_flow->id?>" class="duplicate_mail_flow_btn ajax_record_delete" title='Delete <?=$sparkpost_flow->title;?>' data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$sparkpost_flow->id;?>"   table_name="tbl_elastic_mail_flows" item_title="<?=$sparkpost_flow->title;?>" section_type="little_row"><i class="fa fa-trash" ></i> Delete</a>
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
								 
								 <p style="padding-left: <?php echo ($sparkpost_flow->is_calendar_flow != 1 && isset($elastic_email_templates['days_template'][$sparkpost_flow->id]) && count($elastic_email_templates['days_template'][$sparkpost_flow->id]) < 6) ? '0px' : '20px' ?>">
								 You have
								 <span class="total_alternating_full_width_row_<?php echo $sparkpost_flow->id; ?>"><?php echo !empty($elastic_email_templates['days_template'][$sparkpost_flow->id]) ? count($elastic_email_templates['days_template'][$sparkpost_flow->id]) : 0; ?></span> entries</p>
								</div>
							<?php if($sparkpost_flow->is_calendar_flow != 1){  ?>	
								<?php if(isset($elastic_email_templates['days_template'][$sparkpost_flow->id]) && count($elastic_email_templates['days_template'][$sparkpost_flow->id]) < 6){ ?>
								<div>
								 <a href="admin/<?=$link_type;?>/add_template/<?php echo $sparkpost_flow->id; ?>" class="button_class btn btn-indigo ">Add New Email</a>
								</div>
								<?php } ?>
							<?php } ?>
							  </div>
							  
			<!-- ajax_record_sortable  class for sort templates--->				  
			<ul class=" alternating_full_width_row"  table_name="tbl_elastic_mail_templates" id="email_flow_<?php echo $sparkpost_flow->id; ?>">

			
			<?php
				$deleteBtnLimit = 1;
				$i = 1;
				foreach($elastic_email_templates['days_template'][$sparkpost_flow->id] as $row):
				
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
								
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							
							<?php if($i != 1){ ?>
								<a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="tbl_elastic_mail_templates"  is_new="0">
									<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->status == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->status == 1) ? 0 : 1;?>"><span></span>
									<input type="hidden" name="publish_type" value="<?php echo ($row->status == 1) ? 0 : 1;?>" class="publish_type" />
									</div>
								</a> &nbsp;
							<?php } ?>
							
							 <?php $edit_page_url = ($sparkpost_flow->is_calendar_flow != 1) ? 'edit_template' : 'edit_calendar_email_template'; ?>
							  <a href="admin/<?=$link_type;?>/<?php echo $edit_page_url; ?>/<?php echo $row->id; ?>" class="badge badge-primary">Edit</a>
							<?php if($sparkpost_flow->is_calendar_flow != 1){ ?>  
							<?php if(count($elastic_email_templates['days_template'][$sparkpost_flow->id]) < 6){ ?>
							  <a  class="badge badge-primary ajax_record_duplicate_email" data-toggle="modal" data-target="#popupDuplicateEmail" item_id="<?=$row->id;?>"   table_name="tbl_elastic_mail_templates" item_title="<?=$row->title;?>" section_type="full_width" form_action="admin/<?=$link_type?>/duplicate_form" redirect_path="admin/<?=$link_type?>">Duplicate</a>
							<?php } ?>
							
							<?php if($user_level == 1) {?> 							
							  <?php //if($i > $deleteBtnLimit){ ?>
							 <a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbl_elastic_mail_templates" item_title="<?=$row->title;?>" section_type="full_width_row_<?php echo $sparkpost_flow->id; ?>">Delete</a>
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
			
			<?php if(isset($elastic_email_templates['paid_template'][$sparkpost_flow->id]) && !empty($elastic_email_templates['paid_template'][$sparkpost_flow->id])){?>	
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
			<ul class=" alternating_full_width_row"  table_name="tbl_elastic_mail_templates" id="email_flow_paid_trial<?php echo $sparkpost_flow->id; ?>">

			
			<?php
				$deleteBtnLimit = 1;
				$i = 1;
				foreach($elastic_email_templates['paid_template'][$sparkpost_flow->id] as $row):
				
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
								
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							
							<?php $edit_page_url = ($sparkpost_flow->is_calendar_flow != 1) ? 'edit_template' : 'edit_calendar_email_template'; ?>
							 
							
							  <a href="admin/<?=$link_type;?>/<?php echo $edit_page_url; ?>/<?php echo $row->id; ?>" class="badge badge-primary">Edit</a>
							
							<?php if($user_level == 1) {?> 
							<!--  <a  class="badge badge-primary ajax_record_duplicate" data-toggle="modal" data-target="#popupDuplicateEmail" item_id="<?=$row->id;?>"   table_name="tbl_elastic_mail_templates" item_title="<?=$row->title;?>" section_type="full_width" form_action="admin/<?=$link_type?>/duplicate_form" redirect_path="admin/<?=$link_type?>">Duplicate</a>-->
							<?php if($sparkpost_flow->is_calendar_flow != 1){ ?>    
							  <?php //if($i > $deleteBtnLimit){ ?>
							 <a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbl_elastic_mail_templates" item_title="<?=$row->title;?>" section_type="full_width_row_<?php echo $sparkpost_flow->id; ?>">Delete</a>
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
			var new_title = $(this).val();
			
			$.ajax({ 					
			type: 'POST',						
			url: "admin/elasticemail/ajax_update_flow_title",						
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
		
		
		$('body').on('click','.ajax_record_duplicate_email', function(){
	
			var item_id = $(this).attr('item_id');
			var table_name = $(this).attr('table_name');
			var item_title = $(this).attr('item_title');
			var section_type = $(this).attr('section_type');
			//var category_id = $(this).attr('category_id');
			var form_action = $(this).attr('form_action');
			var redirect_path = $(this).attr('redirect_path');
			
			$('#popupDuplicateEmail').find('#duplicatePopupEmailForm').attr('action',form_action);
			$('#popupDuplicateEmail').find('.modal-title').html('Duplicate : '+item_title);
			$('#popupDuplicateEmail').find('#dupcat_program_title').val(item_title);
			$('#popupDuplicateEmail').find('#dupcat_item_id').val(item_id);
			$('#popupDuplicateEmail').find('#dupcat_item_table_name').val(table_name);
			//$('#popupDuplicateEmail').find('#dupcat_item_category_id').val(category_id);
			$('#popupDuplicateEmail').find('#dupcat_item_section_type').val(section_type);
			$('#popupDuplicateEmail').find('#dupcat_item_redirect_path').val(redirect_path);
		})
		
		
		$('body').on('click','.dupcat_email_popup_btn', function(){
		
		var formData = $('#popupDuplicateEmail').find('form').serialize();
		var form_action = $('#popupDuplicateEmail').find('form').attr('action');
		var item_id = $('#popupDuplicateEmail').find('#dupcat_item_id').val();
		//var category_id = $('#popupDuplicateEmail').find('#dupcat_item_category_id').val();
		var section_type = $('#popupDuplicateEmail').find('#dupcat_item_section_type').val();
		var redirect_path = $('#popupDuplicateEmail').find('#dupcat_item_redirect_path').val();
		
		
		
		$.ajax({ 					
			type: 'POST',						
			url: form_action,						
			//dataType: 'json',						
			data: { formData : formData}					
			}).done(function(record_id){ 
			
			$('#popupDuplicateEmail').modal('hide');
			$('#responsePopup').modal('show');
			$('#responsePopup').find('.action_response_msg').html('Successfully duplicated!');
			
				setTimeout(function() {
					
					$('#responsePopup').modal('hide');
					
					window.location.href = "<?php echo base_url().'admin/elasticemail/edit_template/' ?>"+record_id;
					
					}, 2000);
			
		});
			
	})
	
		
	})
</script>


<div id="popupDuplicateEmail" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="" method="post" id="duplicatePopupEmailForm">
          <div class="modal-body edit-form">
            <div class="row row-xs align-items-center">
					<div class="col-md-12 mg-t-5 mg-md-t-0">
						<h1>Title</h1>
						<input type="text" name="title" id="dupcat_program_title" class="field full_width_input" value="">
						<em> Note: If you want then change title </em>
					</div>
				</div>
				<input type="hidden" name="action" value="duplicate_record">
				<input type="hidden" name="item_id" id="dupcat_item_id" value="">
				<input type="hidden" name="table_name" id="dupcat_item_table_name" value="">
				<input type="hidden"  id="dupcat_item_redirect_path" value="">
				<input type="hidden"  id="dupcat_item_section_type" value="">
          </div>
          <div class="modal-footer">
            <a href="javascript:void(0)" class="btn btn-indigo dupcat_email_popup_btn">Save</a>
          </div>
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
<?php $this->load->view("admin/include/footer");?>
