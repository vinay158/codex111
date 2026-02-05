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


   <script>
  
   $(document).ready(function(){
	  
	    $('body').on('click','.view_lead_detail',function(){
		   var lead_id = $(this).attr('lead_id');
		   var email = $(this).attr('email');
		   var popup_title = $(this).attr('popup_title');
		   var lead_type = $(this).attr('lead_type');
		   
		   $.ajax({
				url : '<?=base_url();?>admin/leads/ajax_trial_lead_info',
				type :'POST',
				dataType :'html',
				data : {lead_id : lead_id, email : email,lead_type:lead_type, action: 'get_record'}
			}).done(function(result){
				//$('#popupLeadInfo').modal('show');
				$('#popupLeadInfo').modal({
					backdrop: 'static',
					keyboard: false
				})
				$('.user_name_info').html(popup_title);
				$('#order_lead_info').html(result);
			});
	   })
	   
   })
  </script>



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
	
	$('body').on('click','.archive_selected_contacts',function(){
		 var formData = $( "#allContactsForm" ).serialize();
		 $.ajax({
				url: 'admin/bulk-sms/ajax-request',	
				type :'POST',
				dataType :'json',
				data : {formData : formData, action: 'archive_contacts',published : 0}
			}).done(function(data){
				
				if(data.res == 1){
					ajaxGetGroupContacts();
					$('.total_contact_selected').html(0);
					
					$('.custom-alert.success').show();
					$('.custom-alert.success').html('Successfully moved contacts to archived');
					
					setTimeout(function() {
							$('.custom-alert.success').hide();
					}, 6000);
				}else if(data.res == 0){
					alert('Please select any record for delete');
				}
			});
	})
	
	
	/*$('.deleteAllLeads').click(function(){
		
		if(confirm('Are you sure to delete these records?')){
			
			var formData = $( "#allDeleteForm" ).serialize();
			$.ajax({
				url : '<?=base_url();?>admin/leads/multi_leads_delete',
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
	})*/
	
	
})

</script>

<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page user_attendance_page rank_traker_api_page order_listing_page all_lead_page bulk-sms-contacts-page" >
	
	   <div class="row row-sm program-cat-page" style="clear:both">
	  
		<?php $this->load->view("admin/bulk-sms/sidebar"); ?>
		
          <div class="col-sm-10 col-xl-10 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
<div class="gen-holder">
		<div class="gen-panel searchbox">
			
			<div class="mb-3 main-content-label "><?=$title?> - <span class="group_name_heading"><?php echo $group_detail->name; ?></span></div>
			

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
			<span class="total_contact_selected">0</span> Contact Selected
		  </a>

		  <div class="dropdown-menu" aria-labelledby="dropdownMenuLink5">
			<a class="dropdown-item unselect_all_contact_checkbox" href="javascript:void(0)">Unselect All Contacts</a>
			<!--<a class="dropdown-item archive_selected_contacts" href="javascript:void(0)">Archive Selected Contacts</a>-->
			<a class="dropdown-item contacts_remove_from_group" href="javascript:void(0)">Remove From Group</a>
		  </div>
		</div>
		
		
		<!--<div class="dropdown">
		  <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			Add Contacts
		  </a>

		  <div class="dropdown-menu" aria-labelledby="dropdownMenuLink2">
			<h6 class="dropdown-header">Add New Contact</h6>
			<a class="dropdown-item contact_btn" action_type="add" record_id=""  role="button"   data-toggle="modal" data-target="#addContactPopup">New Contact</a>
			<a class="dropdown-item upload_contacts" href="javascript:void(0)"  role="button"   data-toggle="modal" data-target="#uploadContactPopup">Upload Contact</a>
		  </div>
		</div>-->
		
		<?php /*<div class="dropdown">
		  <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			Groups
		  </a>

		  <div class="dropdown-menu" aria-labelledby="dropdownMenuLink3">
			<a class="dropdown-item  group_btn" action_type="add" record_id=""  role="button"   data-toggle="modal" data-target="#addGroupPopup">Create New Group</a>
			<!--<a class="dropdown-item" href="javascript:void(0)">Connect Groups To Selected Contacts</a>-->
			<!--<h6 class="dropdown-header">Connect Groups To Selected Contacts</h6>
			<div class="dropdown-divider"></div>
			<div class="top_group_lists">
			
			</div> --->
			
		  </div>
		</div> */ ?>
		<div class="btn-group" role="group" aria-label="Add New Group">
		  <a class="btn btn-secondary  group_btn" action_type="add" record_id=""  role="button"   data-toggle="modal" data-target="#addGroupPopup"><i class="fa fa-plus" aria-hidden="true"></i> Add New Group</a>
		</div>
		<!--<div class="btn-group" role="group" aria-label="Add to Campaign">
		  <button type="button" class="btn btn-secondary">Add to Campaign</button>
		</div>-->
		<div class="btn-group" role="group" aria-label="Send Message">
		  <a class="btn btn-secondary dropdown-item  send_message_popup_btn" action_type="contacts" group_id=""  role="button"   data-toggle="modal" data-target="#sendMessagePopup"><i class="fa fa-paper-plane" aria-hidden="true"></i> Send Message</a>
		</div>
	</div>
	<div class="col-12 col-sm-4 col-lg-4 float-left nopadding right_side_buttons">
		<!--<div class="btn-group" role="group" aria-label="Basic example">
		  <button type="button" class="btn btn-secondary download_sample_popup" data-toggle="modal" data-target="#popupDownloadSample"><i class='fas fa-file-export'></i> Download Import Sample File</button>
		</div>-->
		<div class="btn-group" role="group" aria-label="Basic example">
		  <button type="button" class="btn btn-secondary export_lead_popup" data-toggle="modal" data-target="#popupExportLead"><i class="fas fa-file-export"></i> Export</button>
		</div>
	</div>
	
	
</div>


<?php $file_types = array('csv','xls','xlsx'); ?>		
	<!--<div class="col-lg-12 import_export_box" style="padding:0px">
					
					<div class="col-lg-12 float-left nopadding import_csv_box">
					 <form action="<?=base_url();?>admin/leads/importAllLeads" method="post" enctype="multipart/form-data">
							<div class="col-8 col-sm-4  col-lg-4 float-left nopadding">
								<div class="custom-file half_width_custom_file">
								<input type="file" name="importCsv" class="custom-file-input" id="customFile1">
								<label class="custom-file-label" for="customFile">Choose file</label></div>
							</div>
							<div class="col-4 col-sm-4 col-lg-4 float-left buttons submit_csv_box">
								<input type="submit" name="submitCsv" class="submitCsv btn-save" value="Import">
								<a class="button_class btn btn-outline-light  float-left  download_sample_popup desktop" data-toggle="modal" data-target="#popupDownloadSample">Download Import Sample File</a>
								
							</div>
					</form>
					
					<div class="col-8 col-sm-8 col-lg-3 float-right buttons download_sample_btn" style="display:none">
						<a class="button_class btn btn-outline-light  float-right  download_sample_popup" data-toggle="modal" data-target="#popupDownloadSample">Download Import Sample File</a>
					</div>
					
					<div class="col-4 col-sm-8 col-lg-2 float-right buttons export_lead_popup_btn" >
						<a class="button_class btn btn-outline-light float-right  export_lead_popup" data-toggle="modal" data-target="#popupExportLead">Export Leads</a>
					</div>
						
					</div>
					
				</div>--->
				
			
		<div class="row group_top_section sms_top_buttons_section">
			<div class="col-sm-12 col-xl-12 nopadding">
				<div class="title_box"><p class="group_name_heading"><?php echo $group_detail->name; ?></p></div>
			</div>
			<div class="col-12 col-sm-12  col-lg-12 float-left nopadding left_side_buttons">
					<div class="dropdown" style="display:none">
					  <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						Empty
					  </a>
					</div>
					
					<div class="btn-group" role="group" aria-label="View & Edit Group">
					  <a href="javascript:void(0);" class="btn btn-secondary  group_btn" action_type="edit" record_id="<?php echo $group_detail->id; ?>"  role="button"  data-toggle="modal" data-target="#addGroupPopup"  ><i class="fas fa-edit"></i> Rename Group</a>
					</div>
					<div class="btn-group" role="group" aria-label="Add Contacts to group">
					  <a type="button" class="btn btn-secondary add_contacts_to_group_btn"  role="button"  data-toggle="modal" data-target="#addContactsToGroupPopup"  ><i class="fa fa-plus" aria-hidden="true"></i> Add Contacts to group</a>
					</div>
					<div class="btn-group" role="group" aria-label="Message Group">
					  <a class="btn btn-secondary dropdown-item  send_message_popup_btn" action_type="group" group_id="<?php echo $group_detail->id; ?>"  role="button"   data-toggle="modal" data-target="#sendMessagePopup"><i class="fa fa-users" aria-hidden="true"></i> Message Group</a>
					</div>
					<!--<div class="btn-group" role="group" aria-label="Add Group to Campaign">
					  <button type="button" class="btn btn-secondary"><i class="fa fa-volume-up"></i> Add Group to Campaign</button>
					</div>-->
					<div class="btn-group" role="group" aria-label="Export Group">
					  <button type="button" class="btn btn-secondary export_group_contacts_popup" data-toggle="modal" data-target="#popupExportGroupContacts"><i class="fas fa-file-export"></i> Export Group</button>
					</div>
					<div class="btn-group delete_group_box" role="group" aria-label="Delete group">
					  <a type="button" class="btn btn-secondary delete_group_btn"  record_id="<?php echo $group_detail->id; ?>" ><i class="fa fa-trash" aria-hidden="true"></i> Delete group</a>
					</div>
				</div>
		</div>


			<div class="clearfix"></div>
			
			  <div class="az-content-body-left online_dojo_users_list" >
			  
			<!--  <div class="az-content-header d-block d-md-flex">
				
				
				<div class="clearfix"></div>
			  </div> -->	
		
       <div class="row table_box">

          <div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
			<h1>&nbsp;</h1>
							
							
					<form id="allContactsForm" method="post" action="">
							
                            <table id="group_contacts_table" class=" table ">
                                <thead>
                                
								   <?php if($user_level == 1){ ?>
                                    <th  class="wd-5p checkbox_th" style="width: 3% !important;"><input type="checkbox" class="mainCheckbox"></th>
								   <?php } ?>
                                    <th class="wd-5p serial_number">S.No</th>
                                    <th class="wd-5p">Name</th>
                                    <th class="wd-5p">Phone</th>
                                    <th class="wd-5p">Email</th>
                                    <th class="wd-10p">Date</th>
                                    <th class="wd-5p">Action</th>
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
			
		<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>	
			columnDefs: [
				{ responsivePriority: 1, targets: 1 }, // name
				{ responsivePriority: 2, targets: 2 }, // buy price
				{ responsivePriority: 3, targets: 4 }, // sell price
				{ responsivePriority: 4, targets: 0 },
			]
		<?php }else{ 
				if($user_level == 1){
		?>
			columnDefs: [
            {
               targets: [0],
                orderable: false
              },
          ]
		<?php } }  ?>
        });
		
		
		$('[data-toggle="popover"]').popover();

        $('[data-popover-color="head-primary"]').popover({
          template: '<div class="popover popover-head-primary" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
        });
		
		
		$('body').on('click','.ajax_lead_info_record_delete', function(){
			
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
	})
	
	
	$('body').on('click','.download_sample',function(e){
		var download_sample_type =  $('.download_sample_type').val();
		
		if(download_sample_type != "" && download_sample_type != null){
			e.preventDefault();  //stop the browser from following
			
			var file_path = 'upload/sms-contacts-import-samples/import-sample.csv';
			
			if(download_sample_type == "xls"){
				file_path = 'upload/sms-contacts-import-samples/import-sample.xls';
			}else if(download_sample_type == "xlsx"){
				file_path = 'upload/sms-contacts-import-samples/import-sample.xlsx';
			}
			
			window.location.href = file_path;
		}
	})
		
});
</script>

<div id="popupExportLead" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title user_name_info">Export Contacts</h6>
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
				
				<input type="hidden" name="action" value="export_contacts">
			
		  </div>
		  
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
	

<div id="popupDownloadSample" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title user_name_info">Download Import Sample File</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <div class="modal-body">
				
				
					 <div class="form-group">
						<h6>Choose file type for import sample?</h6>
							<select class="form-control download_sample_type" name="download_sample_type">
								<?php foreach($file_types as $file_type){ ?>
									<option value="<?php echo $file_type; ?>"><?php echo $file_type; ?></option>
								<?php } ?>
							</select>
					  </div>
					 
					
			
		  </div>
		  
		  <div class="modal-footer">
			  <div class="col-md-6 text-left">
				<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn"  data-dismiss="modal">No, cancel please!</a>
			  </div>
			   <div class="col-md-6 text-right">
				<button type="submit" class="btn btn-primary download_sample">Yes, Export It!</button>
			   </div>
			
		  </div>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	


<!---------- contact add and edit popup ---------->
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


<!--
<div class="modal fade slide_model_popup upload_contacts_popup" id="uploadContactPopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
  <div class="modal-dialog modal-dialog-slideout" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Upload Contact</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="fa fa-times" aria-hidden="true"></i>
        </button>
      </div>
      <div class="modal-body form_main_box">
        <div class="col-sm-12 col-xl-12">
			<div class="upload_contacts_form_content">
				
			</div>
		</div>
      </div>
    </div>
  </div>
</div>--->


<!----------- group -------------->

<div class="modal fade slide_model_popup" id="addGroupPopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
  <div class="modal-dialog modal-dialog-slideout" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title main-heading">New Group</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="fa fa-times" aria-hidden="true"></i>
        </button>
      </div>
      <div class="modal-body form_main_box">
        <div class="col-sm-12 col-xl-12">
			<div class="">
				<form id="groupAddForm"  action="" method="post" enctype="multipart/form-data">
					<div id="group_form_content"></div>
				</form>
			</div>
		</div>
      </div>
      <div class="modal-footer">
		<div class=" alert alert-danger form_field_error_msg" style="display:none"></div>
		
		
        <button type="button" class="btn btn-secondary close-btn" data-dismiss="modal">Close</button>
		<button type="button" class="btn btn-primary save-btn float-right save_group_btn">Save</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade slide_model_popup" id="addContactsToGroupPopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
  <div class="modal-dialog modal-dialog-slideout" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title main-heading">Add contacts to "<?php echo $group_detail->name; ?>" group</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="fa fa-times" aria-hidden="true"></i>
        </button>
      </div>
      <div class="modal-body form_main_box">
        <div class="col-sm-12 col-xl-12">
			<div class="">
				<form id="allGroupContactsForm" method="post" action="">
							
					<table id="records_table" class=" table ">
						<thead>
						
						   <?php if($user_level == 1){ ?>
							<th  class="wd-5p checkbox_th" style="width: 3% !important;"><input type="checkbox" class="mainGroupCheckbox "></th>
						   <?php } ?>
							<th class="wd-5p serial_number">S.No</th>
							<th class="wd-5p">Name</th>
							<th class="wd-5p">Phone</th>
							<th class="wd-5p">Email</th>
							<th class="wd-10p">Date</th>
							<th class="wd-10p">Action</th>
						</thead>
						<tbody>
					
					</tbody>
				</table>
				<input type="hidden" id="current_group_id" name="group_id" value="<?php echo $group_detail->id; ?>" >
				</form>
			</div>
		</div>
      </div>
    </div>
  </div>
</div>


<div id="popupExportGroupContacts" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title user_name_info">Export Group Contacts</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="<?=base_url();?>admin/bulk_sms/exportAllGroupContacts" method="post" class="exportDataForm">
		  
		  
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
				
				<input type="hidden" name="action" value="export_contacts">
				<input type="hidden" name="group_id" value="<?php echo $group_detail->id; ?>">
			
		  </div>
		  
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



<div class="modal fade slide_model_popup" id="sendMessagePopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
  <div class="modal-dialog modal-dialog-slideout" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title main-heading">New Message</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="fa fa-times" aria-hidden="true"></i>
        </button>
      </div>
      <div class="modal-body form_main_box">
        <div class="col-sm-12 col-xl-12">
			<div class="">
				<form id="messageAddForm"  action="" method="post" enctype="multipart/form-data">
					<div id="send_message_form_content"></div>
				</form>
			</div>
		</div>
      </div>
      <div class="modal-footer">
		<div class=" alert alert-danger form_field_error_msg" style="display:none"></div>
		
		
        <button type="button" class="btn btn-secondary close-btn" data-dismiss="modal">Close</button>
		<button type="button" class="btn btn-primary save-btn float-right send_message_btn">Send</button>
      </div>
    </div>
  </div>
</div>

<input type="hidden" class="current_group_id" value="<?php echo $group_detail->id; ?>" >	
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
	
	get_top_group_lists();
	get_group_sidebar_list();
	
	$('.mainCheckbox').prop('checked',false);
	
	setTimeout(function(){ 
		ajaxGetGroupContacts('start_page');
	}, 300);
	
})


function ajaxGetGroupContacts(page_type = "default"){
	/*if ($.fn.dataTable.isDataTable('#group_contacts_table')) {
		$('#group_contacts_table').DataTable().destroy(); // Destroy the existing DataTable instance
	}*/
	
	var table = $('#group_contacts_table').DataTable(); // Get the existing DataTable instance
    
    var currentPage = 0; 
	if (page_type !== 'start_page') {
		currentPage = table.page.info().page; // Get current page if it's not 'start_page'
	}

    if ($.fn.dataTable.isDataTable('#group_contacts_table')) {
        table.destroy(); // Destroy the existing DataTable instance
    }
	$('#group_contacts_table').DataTable({
		"processing": false,   
		"serverSide": true,  
		"pageLength": 10, 
		"ajax": {
			"url": 'admin/bulk-sms/ajax-request',
			"type": "POST", 
			"data": function (d) {
				d.action = 'get_all_group_contacts'; // Custom action to get contacts
				d.published = 1;  // Filter for published status
				d.group_id = '<?php echo $group_detail->id; ?>';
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
			{ "data": "email" ,'name':'email' },
			{ "data": "created",'name':'created' },
			{ "data": "action", "orderable": false } 
		],
		 "stateSave": true,
	});
	
	setTimeout(function() {
			if (page_type == 'start_page') {
				$('#group_contacts_table').DataTable().page(currentPage).draw('page');
			}
	}, 100);

}

	$(document).ready(function(){
		
		$('body').on('click','.upload_contacts', function(){
			$.ajax({

					url : 'admin/bulk-sms/ajax-request',
					type : 'POST',
					dateType : 'html',
					data :{action:'upload_contacts_show_form'},
					success:function(data){
						$('.upload_contacts_form_content').html(data);
					}

			});
		});
		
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
		
		/****************  contact add and edit popup *************/
		
		$('body').on('click','.contact_btn', function(){
		
			var action_type = $(this).attr('action_type');
			var record_id = $(this).attr('record_id');
			$('#addContactPopup').find('.form_error_msg').hide();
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
			
			setTimeout(function() {
				getSingleContactMessages(action_type,record_id);
			}, 300); 
		})
	
	
		$('body').on('keyup','.required_field_contact', function(){
			$('#addContactPopup').find('.form_field_error_msg').hide();
			$('#addContactPopup').find('.form_field_error_msg').html('');
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				$('#addContactPopup').find('.form_field_error_msg').show();
				$('#addContactPopup').find('.form_field_error_msg').html('Please fill required fields..');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
		
		$('body').on('change','.required_field_contact', function(){
			$('#addContactPopup').find('.form_field_error_msg').hide();
			$('#addContactPopup').find('.form_field_error_msg').html('');
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				$('#addContactPopup').find('.form_field_error_msg').show();
				$('#addContactPopup').find('.form_field_error_msg').html('Please fill required fields..');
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
							
							var current_contact_id = $('#current_contact_id').val();
							if(current_contact_id > 0){
								setTimeout(function() {
									getSingleContactMessages('edit',current_contact_id);
								}, 300); 
							}
							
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
					
					ajaxGetGroupContacts();
					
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
	
	
	
	
	
	
	/*$('body').on('click','.upload-button', function(){
		
			var formData = $('#contactUploadForm').serialize();
			
			$.ajax({ 					
				type: 'POST',						
				url : 'admin/bulk-sms/ajax-request',
				dataType : 'json',
				data: { formData : formData,action:'upload_contacts'}					
				}).done(function(data){ 
				
				if(data.res == 1){
					
					if(data.form_action == "add"){
						
						$('.custom-alert.success').show();
						$('.custom-alert.success').html('Successfully added new contact');
						
					}else{
						$('.custom-alert.success').show();
						$('.custom-alert.success').html('Successfully updated contact');
					}
					
					ajaxGetGroupContacts();
					
					$('#addContactPopup').modal('hide');
					
					setTimeout(function() {
							$('.custom-alert.success').hide();
					}, 6000);
					
				}
			});
			
	});*/
	
	
		
		/****************  Group add and edit popup *************/
		
		$('body').on('click','.group_btn', function(){
			
			var action_type = $(this).attr('action_type');
			var record_id = $(this).attr('record_id');
			$('#addGroupPopup').find('.form_error_msg').hide();
			var heading = "Add Group";
			if(action_type == "edit"){
				heading = "Edit Group";
			}
			//alert(action_type+'===>'+heading);
			$('#addGroupPopup').find('.main-heading').html(heading);
			
			$.ajax({

					url : 'admin/bulk-sms/ajax-request',
					type : 'POST',
					data :{request_type : action_type, record_id : record_id,action:'group_add_form'},
					success:function(data){
						$('#group_form_content').html(data);
					}

			});
		})
	
	
		$('body').on('keyup','.required_field_group', function(){
			$('#addGroupPopup').find('.form_field_error_msg').hide();
			$('#addGroupPopup').find('.form_field_error_msg').html('');
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				$('#addGroupPopup').find('.form_field_error_msg').show();
				$('#addGroupPopup').find('.form_field_error_msg').html('Please fill required fields..');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
		
		$('body').on('change','.required_field_group', function(){
			$('#addGroupPopup').find('.form_field_error_msg').hide();
			$('#addGroupPopup').find('.form_field_error_msg').html('');
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				$('#addGroupPopup').find('.form_field_error_msg').show();
				$('#addGroupPopup').find('.form_field_error_msg').html('Please fill required fields..');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
	
	

	$('body').on('click','.save_group_btn', function(){
		
		$('#addGroupPopup').find('.form_field_error_msg').hide();
		var error = 0;
		$.each($('.required_field_group'),function(){
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				error = 1;
			}
		})
		
		if(error == 0){
			
			var formData = $('#groupAddForm').serialize();
			
			$.ajax({ 					
				type: 'POST',						
				url : 'admin/bulk-sms/ajax-request',
				dataType : 'json',
				data: { formData : formData,action:'save_group'}					
				}).done(function(data){ 
				
				if(data.res == 1){
					
					if(data.form_action == "add"){
						
						$('.custom-alert.success').show();
						$('.custom-alert.success').html(data.group_title+' added.');
						
					}else{
						$('.group_name_heading').html(data.group_title);
						$('.custom-alert.success').show();
						$('.custom-alert.success').html(data.group_title+' updated.');
					}
					
					get_top_group_lists();
					get_group_sidebar_list();
					ajaxGetGroupContacts();
					
					$('#addGroupPopup').modal('hide');
					
					setTimeout(function() {
							$('.custom-alert.success').hide();
					}, 6000);
					
				}else if(data.res == 2){
					$('#addGroupPopup').find('.form_field_error_msg').show();
					$('#addGroupPopup').find('.form_field_error_msg').html(data.error_msg);
				}
			});
			
		}else{
			$('#addGroupPopup').find('.form_field_error_msg').show();
			$('#addGroupPopup').find('.form_field_error_msg').html('Please fill required fields..');
		}
		
			
	})
	
	/****** delete group ********/
	
	$('body').on('click','.delete_group_btn', function(event){
		var group_id = $(this).attr('record_id');
		event.preventDefault();
		
		var confirmDelete = confirm("Are you sure you want to delete this item?");
		
		if (confirmDelete) {
			$.ajax({ 					
				type: 'POST',						
				url : 'admin/bulk-sms/ajax-request',
				dataType : 'json',
				data: { group_id : group_id,action:'delete_group'}					
				}).done(function(data){ 
				
				if(data.res == 1){
					
					$('.custom-alert.success').show();
					$('.custom-alert.success').html('Successfully created group');
					
					setTimeout(function() {
							$('.custom-alert.success').hide();
							window.location.href= '<?php echo base_url().'admin/bulk-sms/contacts'; ?>';
					}, 3000);
					
				}
			});
		}
	})
	
	/**** add contacts to groups *****/
	
	$('body').on('click','.add_contacts_to_group_btn', function(){
			$('.mainGroupCheckbox').prop('checked',false);
			
			ajaxGetAllContacts('start_page');
		})
		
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
					d.record_type = 'add_to_group';  // Filter for published status
					d.group_id = '<?php echo $group_detail->id; ?>';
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
				{ "data": "name",'name':'first_name' },
				{ "data": "phone",'name':'phone'  },
				{ "data": "email" ,'name':'email' },
				{ "data": "created",'name':'created' },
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
	
	
	
	$('.mainGroupCheckbox').click(function(){
		
		var total_checked_contacts = 0;
		if($(this).is(":checked")){

			$.each($('.contact_add_to_group_checkbox'), function(){
				 $(this).prop('checked',true);
			})
			
			var total_checked_contacts = $('.contact_add_to_group_checkbox:checked').length;
		}else{
			$.each($('.contact_add_to_group_checkbox'), function(){
				 $(this).prop('checked',false);
			})
		}
		
		
		//$('.total_contact_selected').html(total_checked_contacts);
		
		ajaxAddContactsToGroup(total_checked_contacts);
	})
	
	$('body').on('click','.contact_add_to_group_checkbox',function(){
		ajaxAddContactsToGroup(1);
	})
	//contact_add_to_group_checkbox
	
	
	function ajaxAddContactsToGroup(total_checked_contacts = 0){
		
		var current_group_id = $('#current_group_id').val();
		 var formData = $( "#allGroupContactsForm" ).serialize();
		 
		 $.ajax({
				url: 'admin/bulk-sms/ajax-request',	
				type :'POST',
				dataType :'json',
				data : {formData : formData, action: 'contact_added_from_single_group'}
			}).done(function(data){
				
				if(data.res == 1){
					get_group_sidebar_list();
					ajaxGetAllContacts();
					ajaxGetGroupContacts();
					
					//$('.total_contact_selected').html(0);
					if(total_checked_contacts != 0){
						$('.custom-alert.success').show();
						$('.custom-alert.success').html('Successfully Contacts added from group');
						
						setTimeout(function() {
								$('.custom-alert.success').hide();
						}, 6000);
					}
				}else if(data.res == 0){
					alert('Please select any record for delete');
				}
			});
		
	}
	
	$('body').on('click','.contacts_remove_from_group',function(){
		var group_id = $('.current_group_id').val();
		 var formData = $( "#allContactsForm" ).serialize();
		 $.ajax({
				url: 'admin/bulk-sms/ajax-request',	
				type :'POST',
				dataType :'json',
				data : {formData : formData,group_id:group_id, action: 'multi_contacts_remove_from_group',published : 0}
			}).done(function(data){
				
				if(data.res == 1){
					get_group_sidebar_list();
					ajaxGetGroupContacts();
					$('.total_contact_selected').html(0);
					
					$('.custom-alert.success').show();
					$('.custom-alert.success').html('Successfully removed contacts to group');
					
					setTimeout(function() {
							$('.custom-alert.success').hide();
					}, 6000);
				}else if(data.res == 0){
					alert('Please select any record for delete');
				}
			});
	})
	
	$('body').on('click','.single_contact_remove_from_group',function(){
		var contact_id = $(this).attr('record_id');
		var group_id = $(this).attr('group_id');
		
		 $.ajax({
				url: 'admin/bulk-sms/ajax-request',	
				type :'POST',
				dataType :'json',
				data : {contact_id : contact_id,group_id:group_id, action: 'single_contact_remove_from_group'}
			}).done(function(data){
				
				if(data.res == 1){
					get_group_sidebar_list();
					ajaxGetAllContacts();
					ajaxGetGroupContacts();
					//$('.total_contact_selected').html(0);
					
					$('.custom-alert.success').show();
					$('.custom-alert.success').html('Successfully removed contacts to group');
					
					setTimeout(function() {
							$('.custom-alert.success').hide();
					}, 6000);
				}else if(data.res == 0){
					alert('Please select any record for delete');
				}
			});
	})
	
	
	
	/******** send message button *****/
	
		$('body').on('click','.send_message_popup_btn', function(){
		
			$('#sendMessagePopup').find('.form_error_msg').hide();
			var action_type = $(this).attr('action_type');
			var group_id = $(this).attr('group_id');
			var formData = $( "#allContactsForm" ).serialize();
			
			$.ajax({

					url : 'admin/bulk-sms/ajax-request',
					type : 'POST',
					data :{request_type : action_type,group_id:group_id,formData:formData,action:'send_message_contacts'},
					success:function(data){
						$('#send_message_form_content').html(data);
					}

			});
		})
		
		
		
		$('body').on('keyup','.required_field_message', function(){
			$('#sendMessagePopup').find('.form_field_error_msg').hide();
			$('#sendMessagePopup').find('.form_field_error_msg').html('');
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				$('#sendMessagePopup').find('.form_field_error_msg').show();
				$('#sendMessagePopup').find('.form_field_error_msg').html('Please fill required fields..');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
		
		$('body').on('change','.required_field_message', function(){
			$('#sendMessagePopup').find('.form_field_error_msg').hide();
			$('#sendMessagePopup').find('.form_field_error_msg').html('');
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				$('#sendMessagePopup').find('.form_field_error_msg').show();
				$('#sendMessagePopup').find('.form_field_error_msg').html('Please fill required fields..');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
	
	

	$('body').on('click','.send_message_btn', function(){
		
		$('#sendMessagePopup').find('.form_field_error_msg').hide();
		var error = 0;
		$.each($('.required_field_message'),function(){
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
					
					/*get_top_group_lists();
					get_group_sidebar_list();
					ajaxGetContacts();*/
					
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
	
	
	
	function getSingleContactMessages(action_type,record_id){
			if(action_type == "edit"){
				$.ajax({

					url : 'admin/bulk-sms/ajax-request',
					type : 'POST',
					data :{request_type : action_type, record_id : record_id,action:'get_single_contact_messages'},
					success:function(message_data){
						
						$('.contact_messages_list').html(message_data);
						$('.required_field_contact_message').val('');
						
						setTimeout(function() {
							var messagesList = $('.contact_messages_list');
							console.log(messagesList[0].scrollHeight);
							messagesList.scrollTop(messagesList[0].scrollHeight);
						}, 3000); 
						/*** end code ***/
						
					}

				});
			
			}
			
			
		}


$(window).load(function(){
	$('#azSidebarToggle').trigger('click');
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





