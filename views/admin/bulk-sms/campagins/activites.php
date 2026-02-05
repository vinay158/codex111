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
			
			<div class="mb-3 main-content-label ">Campaign Reports </div>
			
 <div class="az-content-body-left online_dojo_users_list" >
			 <div class="row table_box">

          <div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
				<table id="campaign_activites_table" class=" table ">
					<thead>
					
						<th class="wd-5p">S.No</th>
						<th class="wd-15p">Campaign Name</th>
						<th class="wd-5p">Date Sent</th>
						<th class="wd-5p">Sent to Groups</th>
						<th class="wd-5p">Status</th>
						<th class="wd-5p">Delivered</th>
						<th class="wd-5p">Bounced</th>
						<th class="wd-5p">Action</th>
					</thead>
					<tbody>
					<?php 
						$i = 1;
						if(!empty($campaign_activites)){ 
							foreach($campaign_activites as $campaign_activity){
								//echo '<pre>campaign_activity'; print_r($campaign_activity); die;
					?>
						<tr>
							<td class="wd-5p"><?php echo $i; ?></td>
							<td class="wd-15p"><?php echo $campaign_activity['campaign']->title;  ?></td>
							<td class="wd-5p">
							<?php if(!empty($campaign_activity['first_sent_msg'])){ ?>
								<p>First Message: <?php echo $campaign_activity['first_sent_msg']; ?></p>
							<?php } ?>
							
							<?php if(!empty($campaign_activity['last_sent_msg']) && $campaign_activity['first_sent_msg'] != $campaign_activity['last_sent_msg']) ?>
								<p>Last Message: <?php echo $campaign_activity['last_sent_msg']; ?></p>
							</td>
							<td class="wd-5p">
								<?php if(isset($campaign_activity['connected_records']['total_contacts'])){ ?>
								<p><?php echo $campaign_activity['connected_records']['total_contacts']; ?>  Contacts Added</p>
								<?php } ?>
								<?php if(isset($campaign_activity['connected_records']['total_groups'])){ ?>
								<p><?php echo $campaign_activity['connected_records']['total_groups']; ?>  Groups Added</p>
								<?php } ?>
							</td>
							<td class="wd-5p"><?php echo ($campaign_activity['campaign']->campaign_status == "all_sent") ? 'completed' : $campaign_activity['campaign']->campaign_status;  ?></td>
							<td class="wd-5p"><?php echo $campaign_activity['total_successed_msgs']; ?></td>
							<td class="wd-5p"><?php echo $campaign_activity['total_failed_msgs']; ?></td>
							<td class="wd-5p">
							<p class="action_btns"><a href="<?php echo base_url().'admin/bulk-sms/campaign/report/'.$campaign_activity['campaign']->unique_id; ?>">View Report</a></p>
							</td>
						</tr>
						<?php $i++; } }  ?>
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
		$('#campaign_activites_table').DataTable({
			
			"pageLength": 10, 
			"ordering": true,          // Enable sorting
			"searching": true,         // Enable searching
			"paging": true,            // Enable pagination
			
		});
	})
    // Allow closing dropdown on button click
   
$(window).load(function(){
	$('#azSidebarToggle').trigger('click');
	//get_group_sidebar_list();
})

</script>



