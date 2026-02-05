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



<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page user_attendance_page rank_traker_api_page order_listing_page all_lead_page bulk-sms-contacts-page" >
	
	   <div class="row row-sm program-cat-page" style="clear:both">
	  
		<?php $this->load->view("admin/bulk-sms/sidebar"); ?>
		
          <div class="col-sm-10 col-xl-10 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
<div class="gen-holder">
		<div class="gen-panel searchbox">
			
			<div class="mb-3 main-content-label "><?=$title?> - <span class="group_name_heading"><?php //echo $group_detail->name; ?></span></div>
			



			<div class="clearfix"></div>
			
			  <div class="az-content-body-left online_dojo_users_list" >
			  
		
				   <div class="row table_box">

					  <div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
						vinay verma
							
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
		
		
		
		$('[data-toggle="popover"]').popover();

        $('[data-popover-color="head-primary"]').popover({
          template: '<div class="popover popover-head-primary" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
        });
		
	
		
});
</script>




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

<input type="hidden" class="current_group_id" value="<?php //echo $group_detail->id; ?>" >	
<script src="color_overlay_opacity_pickier/js/spectrum.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="color_overlay_opacity_pickier/css/spectrum.css">

<script>


$(window).load(function(){
	
	get_top_group_lists();
	get_group_sidebar_list();
	
})


	$(document).ready(function(){
		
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





