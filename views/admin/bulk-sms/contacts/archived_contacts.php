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


   

<script >
$(document).ready(function(){
	
	
	$('.mainCheckbox').click(function(){
		var total_checked_contacts = 0;
		if($(this).is(":checked")){

			$.each($('.checkbox_list'), function(){
				 $(this).prop('checked',true);
			})
			
			var total_checked_contacts = $('.checkbox_list:checked').length;
		}else{
			$.each($('.checkbox_list'), function(){
				 $(this).prop('checked',false);
			})
			
		}
		
		$('.total_contact_selected').html(total_checked_contacts);
		
	})
	
	$('body').on('click','.unselect_all_contact_checkbox',function(){
		 $('.checkbox_list,.mainCheckbox').prop('checked',false);
		 $('.total_contact_selected').html(0);
	})
	
	$('body').on('click','.checkbox_list',function(){
		 var total_checked_contacts = $('.checkbox_list:checked').length;
		 $('.total_contact_selected').html(total_checked_contacts);
	})
	
	$('body').on('click','.restore_selected_contacts',function(){
		 var formData = $( "#allContactsForm" ).serialize();
		 $.ajax({
				url: 'admin/bulk-sms/ajax-request',	
				type :'POST',
				dataType :'json',
				data : {formData : formData, action: 'archive_contacts',published : 1}
			}).done(function(data){
				
				if(data.res == 1){
					ajaxGetContacts();
					
					$('.total_contact_selected').html(0);
					
					$('.custom-alert.success').show();
					$('.custom-alert.success').html('Successfully restored selceted contacts');
					
				}else if(data.res == 0){
					alert('Please select any record for delete');
				}
			});
	})
	
	
	
})

</script>

<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page user_attendance_page rank_traker_api_page order_listing_page all_lead_page bulk-sms-archived-contacts-page" >
	
	   <div class="row row-sm program-cat-page" style="clear:both">
		<?php $this->load->view("admin/bulk-sms/sidebar"); ?>
          <div class="col-sm-10 col-xl-10 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
<div class="gen-holder">
		<div class="gen-panel searchbox">
			
			<div class="mb-3 main-content-label "><?=$title?></div>
			

<div style="clear:both"></div>
<div class="row sms_top_buttons_section" style="padding:0px">
	<div class="col-12 col-sm-8  col-lg-8 float-left nopadding left_side_buttons">
		<div class="dropdown" style="display:none">
		  <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			Empty
		  </a>
		</div>
		
		<div class="dropdown">
		  <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink5" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<span class="total_contact_selected">0</span> Contacts Selected
		  </a>

		  <div class="dropdown-menu" aria-labelledby="dropdownMenuLink5">
			<a class="dropdown-item restore_selected_contacts" href="javascript:void(0)">Restore Selected Contacts</a>
			<a class="dropdown-item unselect_all_contact_checkbox" href="javascript:void(0)">Deselect All</a>
			
		  </div>
		</div>
		
		</div>
	<div class="col-12 col-sm-4 col-lg-4 float-left nopadding right_side_buttons">
		
		<div class="btn-group" role="group" aria-label="Basic example">
		  <button type="button" class="btn btn-secondary export_lead_popup" data-toggle="modal" data-target="#popupExportLead"><i class="fas fa-file-export"></i> Export</button>
		</div>
	</div>
	
	
</div>


<?php $file_types = array('csv','xls','xlsx'); ?>		
	
			<div class="clearfix"></div>
			
			  <div class="az-content-body-left online_dojo_users_list" >
			  
			<!--  <div class="az-content-header d-block d-md-flex">
				
				
				<div class="clearfix"></div>
			  </div> -->	


       <div class="row table_box">

          <div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
			<h1>&nbsp;</h1>
							
							
							<form id="allContactsForm" method="post" action="">
							
                            <table id="records_table" class=" table ">
                                <thead>
                                
                                   <!-- <th align="left"> &nbsp; </th> -->
								   <?php if($user_level == 1){ ?>
                                    <th  class="wd-5p checkbox_th" style="width: 3% !important;"><input type="checkbox" class="mainCheckbox"></th>
								   <?php } ?>
                                    <th class="wd-5p serial_number">S.No</th>
                                    <th class="wd-5p">Name</th>
                                    <th class="wd-5p">Phone</th>
                                    <th class="wd-5p">Last In</th>
                                    <th class="wd-5p">Last Out</th>
                                    <th class="wd-5p">Grps</th>
                                    <th class="wd-5p">Cmps</th>
                                    <th class="wd-5p" style="width:7% !important">Action</th>
                                </thead>
                                <tbody>
                            
                            </tbody>
						</table>
						</form>
							
          </div>
        </div>
		
     </div><!-- az-content-body -->
	 
	 
	 

	 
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

<script src="<?=base_url();?>assets_admin/lib/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>

<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>


<div id="popupExportLead" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title user_name_info">Export Archived Contacts</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="<?=base_url();?>admin/bulk_sms/exportAllContacts" method="post" class="exportDataForm">
		  
		  
		  <div class="modal-body">
					
					<div class="row form-group">
						
					  <div class="col-md-12 float-left">
						<h6>Choose file type for export?</h6>
							<select class="form-control export_file_type" name="export_file_type">
								<?php foreach($file_types as $file_type){ ?>
									<option value="<?php echo $file_type; ?>"><?php echo $file_type; ?></option>
								<?php } ?>
							</select>
					  </div>
					</div>
				
					
			
		  </div>
		  <input type="hidden" name="export_type" value="archive_contacts">
		  <input type="hidden" name="action" value="export_contacts">
		  <div class="modal-footer">
			  <div class="col-md-6 text-left">
				<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn"  data-dismiss="modal">No, cancel please!</a>
			  </div>
			   <div class="col-md-6 text-right">
				<button type="submit" class="btn btn-primary">Yes, Export It!</button>
			   </div>
			
		  </div>
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	

<div class="modal fade slide_model_popup" id="addContactPopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
  <div class="modal-dialog modal-dialog-slideout" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title main-heading">New Contact</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="fa fa-times" aria-hidden="true"></i>
        </button>
      </div>
      <div class="modal-body form_main_box">
        <div class="col-sm-12 col-xl-12">
			<div class="">
				
					<div id="contact_form_content"></div>
			</div>
		</div>
      </div>
      <div class="modal-footer">
		<div class=" alert alert-danger form_field_error_msg" style="display:none"></div>
		
		
        <button type="button" class="btn btn-secondary close-btn" data-dismiss="modal">Close</button>
		<button type="button" class="btn btn-primary save-btn float-right save_contact_btn">Save</button>
      </div>
    </div>
  </div>
</div>


	
<script src="color_overlay_opacity_pickier/js/spectrum.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="color_overlay_opacity_pickier/css/spectrum.css">



<script>

 /* document.querySelectorAll('.sms_top_buttons_section .dropdown-item').forEach(item => {
        item.addEventListener('click', event => {
            event.stopPropagation(); // Prevent dropdown from closing
        });
    });*/

    // Allow closing dropdown on button click
    document.querySelector('.sms_top_buttons_section .dropdown-toggle').addEventListener('click', function () {
        const dropdown = this.nextElementSibling;
        dropdown.classList.toggle('show');
    });
	
	
$(window).load(function(){
	
	$('.mainCheckbox').prop('checked',false);
	
	setTimeout(function(){ 
		ajaxGetContacts();
	}, 300);
	
})



function ajaxGetContacts(){
	if ($.fn.dataTable.isDataTable('#records_table')) {
		$('#records_table').DataTable().destroy(); // Destroy the existing DataTable instance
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
				d.published = 0;  // Filter for published status
			},
			"dataSrc": function (json) {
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
			{ "data": "last_in" , "orderable": false },
			{ "data": "last_out" , "orderable": false },
			{ "data": "total_connected_groups" , "orderable": false },
			{ "data": "total_connected_campaigns" , "orderable": false },
			{ "data": "action", "orderable": false } 
		]
	});

}

	$(document).ready(function(){
		
		$('body').on('keyup','.custom_phone_number',function(){
			 let value = $(this).val().replace(/\D/g, '');
			$(this).val(value);
			var phone_number = $(this).val();
			$('.form_field_error_msg').hide();
			$('.form_field_error_msg').html('');
			$.ajax({

					url : 'admin/bulk-sms/ajax-request',
					type : 'POST',
					dataType : 'json',
					data :{phone_number : phone_number, action:'check_contact_phone_number'},
					success:function(data){
						
						if(data.res == 1){
							$('.custom_phone_number').css('border','1px solid red');
							$('.form_field_error_msg').show();
							$('.form_field_error_msg').html('Phone number already exists.');
						}else{
							$('.custom_phone_number').css('border','1px solid rgb(223,223,223)');
						}
					}

			});
		})
		
		$('body').on('click','.contact_btn', function(){
		
			var action_type = $(this).attr('action_type');
			var record_id = $(this).attr('record_id');
			$('.slide_model_popup').find('.form_error_msg').hide();
			
			var heading = "Add Contact";
			if(action_type == "edit"){
				heading = "Edit Contact";
			}
			$('#addContactPopup').find('.main-heading').html(heading);
			
			$.ajax({

					url : 'admin/bulk-sms/ajax-request',
					type : 'POST',
					data :{request_type : action_type, record_id : record_id,action:'contact_add'},
					success:function(data){
						$('#contact_form_content').html(data);
					}

			});
		})
	
	
		$('body').on('keyup','.required_field', function(){
			$('.form_field_error_msg').hide();
			$('.form_field_error_msg').html('');
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				$('.form_field_error_msg').show();
				$('.form_field_error_msg').html('Please fill required fields..');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
		
		$('body').on('change','.required_field', function(){
			$('.form_field_error_msg').hide();
			$('.form_field_error_msg').html('');
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				$('.form_field_error_msg').show();
				$('.form_field_error_msg').html('Please fill required fields..');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
		
		
	$('body').on('click','.save_contact_btn', function(){
		
		var contact_edit_form_request_type = $('.contact_edit_form_request_type').val();
		
		if(contact_edit_form_request_type == "contact_messages"){
			
			$('#addContactPopup').find('.form_field_error_msg').hide();
		
				var error = 0;
				$.each($('.required_field_contact_message'),function(){
					var check = $(this).val();
					if(check == '') {
						$(this).css('border','1px solid red');
						error = 1;
					}
				})
				
				if(error == 0){
			
					var formData = $('#messageAddForm').serialize();
					
					$.ajax({ 					
						type: 'POST',						
						url : 'admin/bulk-sms/ajax-request',
						dataType : 'json',
						data: { formData : formData,action:'send_message'}					
						}).done(function(data){ 
						
						if(data.res == 1){
							
							if(data.form_action == "add"){
								
								$('.custom-alert.success').show();
								$('.custom-alert.success').html('Message Sent');
								
							}else{
								$('.custom-alert.success').show();
								$('.custom-alert.success').html('Message Sent');
							}
							
							
							$('#sendMessagePopup').modal('hide');
							
							setTimeout(function() {
									$('.custom-alert.success').hide();
							}, 6000);
							
						}else if(data.res == 2){
							$('#sendMessagePopup').find('.form_field_error_msg').show();
							$('#sendMessagePopup').find('.form_field_error_msg').html(data.error_msg);
						}
					});
					
				}else{
					$('#sendMessagePopup').find('.form_field_error_msg').show();
					$('#sendMessagePopup').find('.form_field_error_msg').html('Please fill required fields..');
				}
				
		}else{
			
			$('#addContactPopup').find('.form_field_error_msg').hide();
		
			var error = 0;
			$.each($('.required_field_contact'),function(){
				var check = $(this).val();
				if(check == '') {
					$(this).css('border','1px solid red');
					error = 1;
				}
			})
			
			if(error == 0){
				
				var formData = $('#contactAddForm').serialize();
				
				$.ajax({ 					
					type: 'POST',						
					url : 'admin/bulk-sms/ajax-request',
					dataType : 'json',
					data: { formData : formData,action:'save_contact'}					
					}).done(function(data){ 
					
					if(data.res == 1){
						
						if(data.form_action == "add"){
							
							$('.custom-alert.success').show();
							$('.custom-alert.success').html('Successfully added new contact');
							
						}else{
							$('.custom-alert.success').show();
							$('.custom-alert.success').html('Successfully updated contact');
						}
						
						ajaxGetContacts();
						
						$('#addContactPopup').modal('hide');
						
						setTimeout(function() {
								$('.custom-alert.success').hide();
						}, 6000);
						
					}
				});
				
			}else{
				$('#addContactPopup').find('.form_field_error_msg').show();
				$('#addContactPopup').find('.form_field_error_msg').html('Please fill required fields..');
			}
			
		}
		
			
	})
	
	
	})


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
	get_group_sidebar_list();
})

</script>
<style>

@media only screen   and (min-device-width : 360px)   and (max-device-width : 767px)  {
	#popupDeleteLeadRecord .modal-content{width: 93%;}
}

@media only screen   and (min-device-width : 600px)   and (max-device-width : 767px)  {
	#popupDeleteLeadRecord .modal-content{width: 80%;}
}
	
</style>



