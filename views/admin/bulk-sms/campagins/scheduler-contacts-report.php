<?php $this->load->view("admin/include/header"); ?>
<link rel="stylesheet" href="<?=base_url();?>css/blue/style.css" type="text/css" media="print, projection, screen" />
<link href="<?=base_url();?>assets_admin/lib/lightslider/css/lightslider.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/css/sms-campaigns.css?v=<?php echo time(); ?>" rel="stylesheet">
<style>
	table td{padding: 3px 10px !important; vertical-align: middle !important;}
	.section_1 .card-title{font-weight: 600;font-size: 16px;text-align:center}
	.section_1 .card-text{text-align:center}
	.email_addresses_box{ height:300px;overflow:auto;}
	.email_address{padding: 2px;padding-left: 2px;border-bottom: 1px solid #ededed;border-left: 1px solid #ededed;border-right: 1px solid #ededed;padding-left: 10px;color: rgba(0, 0, 0, 0.8);}
	.email_address.first_record{border-top: 1px solid #ededed}
	.email_address span{}
	.email_address .single_email_id{padding-left: 10px;}
	.sent_mail{background: green !important;color: #fff !important; border: 1px solid green !important;}
</style>
<style>
	.mainCheckbox{margin-left: -5px;}
	.checkbox_th{}
	.checkbox_th a{float: right; !important}
	#ui-datepicker-div{z-index: 9999 !important;}
	.export_custom_daterange_box .form-control{width: 100% !important;}
	.loading-img{width:50px}
	.lead_source_facebook{border: 1px solid #ee2f36;background: #ee2f36;color: #fff;border-radius: 0px;margin-top: 5px;width: 80px;border-radius: 5px;}

#records_table thead th{line-height: 3;}
#records_table .contact_name{line-height: 3;}
</style>

<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
 
 $currentTime = date("Y-m-d H:i:s");
$sendOrPending = "Sent";
$is_sent_msg = 1;
if($scheduler->type != "immediate"  && strtotime($scheduler->scheduler_datetime) > strtotime($currentTime) && $scheduler->is_scheduler_runned == 0){
	$sendOrPending = "Schedule Date";
	$is_sent_msg = 0;
}
?>
<!---------- end head contents ---------------->
<!----- Include Blog Panel Body ---------------->

<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title">Report for Scheduler : <?php echo $scheduler->title; ?></h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page" style="clear:both">
<?php $this->load->view("admin/bulk-sms/sidebar"); ?>
		
          <div class="col-sm-10 col-xl-10 az-content-body-contacts"  >
          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">

<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">

	<div class="gen-panel">

		
		<div class="panel-body">

		<div class="panel-body-holder">

		<div class="form-holder">

<div class="mb-3 main-content-label page_main_heading">Report for Scheduler : <?php echo $scheduler->title; ?></div>


<!--- end ---->

 <div class="row section_1">
            <div class="col-md-4" style="margin-bottom:20px">
                <div class="card">
                    <div class="card-body" >
                        <h5 class="card-title">Campaign Name</h5>
                        <p class="card-text"><?php echo ucfirst($campaign->title); ?></p>
                    </div>
                </div>
            </div>
			 <div class="col-md-4" style="margin-bottom:20px">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Scheduler Title</h5>
                        <p class="card-text"><?php echo $scheduler->title; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" style="margin-bottom:20px">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Message Sent</h5>
                        <p class="card-text"><?php echo ($scheduler->type != "immediate") ? date('d M, Y h:i A',strtotime($scheduler->scheduler_datetime)) : date('d M, Y h:i A',strtotime($scheduler->scheduler_runned_time)); ?><b> (<?php echo ucfirst($scheduler->type) ?>)</b></p>
                    </div>
                </div>
            </div>
			
			<div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Total</h5>
                        <p class="card-text"><?php echo $total_messages; ?></p>
                    </div>
                </div>
            </div>
			<div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Delivered</h5>
                        <p class="card-text"><?php echo $total_succes_messages; ?></p>
                    </div>
                </div>
            </div>
			<div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Failed</h5>
                        <p class="card-text"><?php echo $total_failed_messages; ?></p>
                    </div>
                </div>
            </div>
			
			
        </div>


			</div>

		</div>
		
<div class="clearfix"></div>
	
		<div style="clear:both"></div>
			
			
			
			  <div class="az-content-body-left online_dojo_users_list" style="padding:0px !important">
			  
			  
			  <div class="az-content-header d-block " style="display:block !important; padding-top:0px !important">
				<div class="mb-3 main-content-label" >Scheduler Message Report</div>
				
				<div class="clearfix"></div>
			
				

			  </div>	
			  	

       <div class="row" style="display:block">

          <div class="col-sm-12 col-xl-12 nopadding table_scroll_overflow" style="padding:20px">
			
			
			
			<table id="records_table" class=" table ">
                                <thead>
                                
                                    <th class="wd-5p serial_number">S.No</th>
                                    <th class="wd-5p">Name</th>
                                    <th class="wd-5p">Phone</th>
                                    <th class="wd-5p">Status</th>
                                    <th class="wd-5p">Result</th>
                                    <th class="wd-10p">Sent Date</th>
									
                                </thead>
                                <tbody>
                            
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


<!--------- end of include --------------->

<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>

	
	
<script src="<?=base_url();?>assets_admin/lib/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>
<script>

$(window).load(function(){
	
	setTimeout(function(){ 
		ajaxGetContacts('start_page');
	}, 300);
	
})


function ajaxGetContacts(page_type = "default"){
	/*if ($.fn.dataTable.isDataTable('#records_table')) {
		$('#records_table').DataTable().destroy(); // Destroy the existing DataTable instance
	}*/
	
	var table = $('#records_table').DataTable(); // Get the existing DataTable instance
    
    // Store the current page index before destroying the DataTable
    //var currentPage = table.page.info().page; 
	var currentPage = 0; 
	if (page_type !== 'start_page') {
		currentPage = table.page.info().page; // Get current page if it's not 'start_page'
	}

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
				d.action = 'get_schedular_messages_report'; // Custom action to get contacts
				d.scheduler_id = '<?php echo $scheduler_id; ?>';  // Filter for published status
				d.campaign_id = '<?php echo $campaign_id; ?>';  // Filter for published status
			},
			"dataSrc": function (json) {
				return json.data; // Return the data array from the server response
			}
		},
		"ordering": true,          // Enable sorting
		"searching": true,         // Enable searching
		"paging": true,            // Enable pagination
		"columns": [
			{ "data": "id",'name':'id'},
			{ "data": "name",'name':'first_name' },
			{ "data": "phone",'name':'phone'  },
			{ "data": "msg_status",'name':'msg_status'  },
			{ "data": "response_text",'name':'response_text'  },
			{ "data": "created",'name':'created'  },
			//{ "data": "last_in", "orderable": false  },
			//{ "data": "last_out", "orderable": false },
			//{ "data": "total_connected_groups", "orderable": false },
			//{ "data": "total_connected_campaigns", "orderable": false },
			//{ "data": "action", "orderable": false } 
		],
		 "stateSave": true,
	});
	
	
		setTimeout(function() {
			if (page_type == 'start_page') {
				$('#records_table').DataTable().page(currentPage).draw('page');
			}
    }, 100);
}


$(window).load(function(){
	$('#azSidebarToggle').trigger('click');
	//get_group_sidebar_list();
})

</script>
	