<?php $this->load->view("admin/include/header"); ?>
<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/css/sms-campaigns.css?v=<?php echo time(); ?>" rel="stylesheet">

<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page user_attendance_page rank_traker_api_page order_listing_page all_lead_page bulk-sms-archived-contacts-page" >
	
	   <div class="row row-sm program-cat-page" style="clear:both">
		<?php $this->load->view("admin/bulk-sms/sidebar"); ?>
          <div class="col-sm-10 col-xl-10 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
<div class="gen-holder">
		<div class="gen-panel searchbox">
			
			<div class="mb-3 main-content-label ">Report for campaign : <?php echo $campaign[0]->title; ?></div>
			
 <div class="az-content-body-left online_dojo_users_list" >
			 <div class="row table_box">

          <div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
				<table id="campaign_schedular_table" class=" table ">
					<thead>
					
						<th class="wd-5p">S.No</th>
						<th class="wd-15p message_heading">Message</th>
						<!--<th class="wd-5p">Type</th>-->
						<th class="wd-5p">Pending</th>
						<th class="wd-5p">Sent</th>
						<th class="wd-5p">Action</th>
						<!--<th class="wd-5p">Replies</th>
						<th class="wd-5p">Clicks</th>-->
					</thead>
					<tbody>
					<?php 
					date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
						if(!empty($scheduler_report)){ 
						$i = 1;
							foreach($scheduler_report as $scheduler){
								//echo '<pre>scheduler'; print_r($scheduler); die;
								
								$total_contacts = $scheduler['total_contacts'];
								$successed_messages = $scheduler['successed_messages'];
								$pending_messages = $total_contacts - $successed_messages;
								
								$currentTime = date("Y-m-d H:i:s");
								$sendOrPending = "Sent";
								$is_sent_msg = 1;
								if($scheduler['scheduler']->type != "immediate"  && strtotime($scheduler['scheduler']->scheduler_datetime) > strtotime($currentTime) && $scheduler['scheduler']->is_scheduler_runned == 0){
									$sendOrPending = "Schedule Date";
									$is_sent_msg = 0;
								}
					?>
						<tr>
							<td class="wd-5p"><?php echo $i; ?></td>
							<td class="wd-15p message_heading">
							<p class="message_text"><?php echo (!empty($scheduler['scheduler']->message) && strlen($scheduler['scheduler']->message) > 100) ? substr($scheduler['scheduler']->message, 0, 200) . '...' : $scheduler['scheduler']->message; ?></p>
								<div class="scheduler_title">
									<p class="type"><b style="color:<?php echo ($is_sent_msg == 1) ? 'green' :'red'; ?>"><?php echo $sendOrPending; ?>:</b> <?php echo ($scheduler['scheduler']->type != "immediate") ? date('d M, Y h:i A',strtotime($scheduler['scheduler']->scheduler_datetime)) : date('d M, Y h:i A',strtotime($scheduler['scheduler']->scheduler_runned_time)).'<b> ('.ucfirst($scheduler['scheduler']->type).')</b>'; ?></p>
									<!--<p class="response"><?php echo ($is_sent_msg == 1) ? '' : 'Pending'; ?></p>-->
									<p class="title"><b>Message Reference:</b> <?php echo $scheduler['scheduler']->title; ?></p>
								</div>
							</td>
							<!--<td class="wd-5p">SMS</td>-->
							<td class="wd-5p ">
								<div class="message_record"><span><?php echo $pending_messages; ?></span>
								<p class="line"></p>
								<p class="percent_record"><?php echo ($pending_messages > 0) ? number_format(($pending_messages/$total_contacts) * 100 , 2) : 0; ?>%</p>
								</div>
							</td>
							<td class="wd-5p">
								<div class="message_record"><span><?php echo $successed_messages; ?></span>
									<p class="line"></p>
									<p class="percent_record"><?php echo ($successed_messages > 0) ? number_format(($successed_messages/$total_contacts) * 100 , 2) : 0; ?>%</p>
								</div>
							</td>
							<td class="wd-5p">
							<?php if($is_sent_msg == 1){ ?>
							<a href="<?php echo base_url().'admin/bulk-sms/campaign-scheduler/report/'.$campaign_unique_id.'/'.$scheduler['scheduler']->id; ?>" class="view_scheduler_report"><!--<i class="fas fa-eye"></i> -->View</a>
							<?php }else{ ?>
							-
							<?php } ?>
							</td>
							<!--<td class="wd-5p">Clicks</td>-->
						</tr>
					<?php $i++;  } } ?>	
					</tbody>
			</table>
							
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

<script src="<?=base_url();?>assets_admin/lib/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>

<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>

<script>

	$(document).ready(function(){
		$('#campaign_schedular_table').DataTable({
			
			"pageLength": 10, 
			"ordering": true,          // Enable sorting
			"searching": true,         // Enable searching
			"paging": true,            // Enable pagination
			 "columnDefs": [
				{ "orderable": false, "targets": 4 } // Disable sorting for Action column
			]
			
		});
	})
    // Allow closing dropdown on button click
   
$(window).load(function(){
	$('#azSidebarToggle').trigger('click');
	//get_group_sidebar_list();
})

</script>



