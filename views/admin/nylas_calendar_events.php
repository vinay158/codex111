<?php $this->load->view("admin/include/header"); ?>

<link rel="stylesheet" href="<?=base_url();?>css/blue/style.css" type="text/css" media="print, projection, screen" />
<link href="<?=base_url();?>assets_admin/lib/lightslider/css/lightslider.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">

<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page user_attendance_page rank_traker_api_page order_listing_page all_lead_page" >
	<div class="az-content-header d-block d-md-flex">
		 <div class="col-md-12 col-lg-12 col-xl-12 mg-b-20 position-top">
				<div class="float-left az-dashboard-one-title">
				 <h2 class="az-dashboard-title"><?= $title ?>  </h2>
					
				</div>
			</div>
		  
		  
	  </div>
	   <div class="row row-sm program-cat-page" style="clear:both">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
<form  method="get" action="">				
<div class="gen-holder">
		
			
			  <div class="az-content-body-left online_dojo_users_list" >
			  
			
       <div class="row table_box">

          <div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
			<h1>&nbsp;</h1>
							
						
                            <table id="example3" class=" table ">
                                <thead>
                                
                                   <!-- <th align="left"> &nbsp; </th> -->
                                    <th class="wd-5p">S.No</th>
                                    <th class="wd-5p">Name</th>
                                    <th class="wd-5p">Email</th>
                                    <th class="wd-5p">Event Name</th>
									<th class="wd-5p">Start Time</th>
									<th class="wd-5p">End Time</th>
									<th class="wd-5p">Status</th>
									<th class="wd-10p">Date</th>
                                    <th class="wd-5p">Action</th>
                                </thead>
                                <tbody>
								<?php 
									if(!empty($nylas_events)){ 
									$i = 1;
										foreach($nylas_events as $event){
								?>
								<tr class="nylas_event_<?php echo $event->id; ?>">
									<th class="wd-5p"><?php echo $i; ?></th>
                                    <th class="wd-5p"><?php echo $event->participant_name; ?></th>
                                    <th class="wd-5p"><?php echo $event->participant_email; ?></th>
                                    <th class="wd-5p"><?php echo $event->event_title; ?></th>
									<th class="wd-5p"><?php echo date('d-m-Y h:i a',strtotime($event->start_time)); ?></th>
									<th class="wd-5p"><?php echo date('d-m-Y h:i a',strtotime($event->end_time)); ?></th>
									<th class="wd-5p"><span class="badge badge-pill badge-secondary lead_type_field <?php echo $event->event_status; ?>" ><?php echo ucfirst($event->event_status); ?></span></th>
									<th class="wd-10p"><?php echo date('d-m-Y h:i a',strtotime($event->created)); ?></th>
                                    <th class="wd-5p">
									<a href="javascript:void(0)" class="view_lead_detail" event_id="<?php echo $event->event_id; ?>"><i class="fa fa-eye"></i></a>&nbsp;&nbsp;
									<a class="ajax_event_record_delete" data-toggle="modal" data-target="#popupDeleteEvent" item_id="<?php echo $event->id; ?>" table_name="tbl_nylas_calendar_events" item_title="<?=$event->participant_name?>" style="cursor:pointer"><i class="fa fa-trash"></i></a>
									</th>
								</tr>
								<?php $i++; } } ?>
                            </tbody>
						</table>
							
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

$(document).ready(function() {
   // For a doughnut chart
		$('.table').DataTable({
		 "ordering": true,
		// "order": [[ 0, "desc" ]],
			responsive: true,
			language: {
				searchPlaceholder: 'Search...',
				sSearch: '',
			}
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
		   
		   $.ajax({
				url : '<?=base_url();?>admin/leads/ajax_nylas_event_info',
				type :'POST',
				dataType :'html',
				data : {event_id : event_id,action: 'get_record'}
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



