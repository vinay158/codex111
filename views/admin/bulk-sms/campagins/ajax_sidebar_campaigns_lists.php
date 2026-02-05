<?php 
	$slug1 = $this->uri->segment(3);
	$slug2 = $this->uri->segment(4);
	
	$route_slug = trim($slug1).trim($slug2);
?>

<li><a href="<?=base_url();?>admin/bulk-sms/campaign/new" class="sidebar_tab_contacts custom-background"><i class="fa fa-bullhorn  left_icon" aria-hidden="true"></i>
 Create Campaign</a></li>
<?php
	if(!empty($campaigns)){ 
		foreach($campaigns as $campaign){
			
			$action_slug = ($campaign->is_start_campaign == 1) ? 'view' : 'edit'; 
			
?>
	
	<li class="sidebar_campaign"><a href="<?=base_url();?>admin/bulk-sms/campaign/<?php echo $action_slug; ?>/<?php echo $campaign->unique_id; ?>" class="sidebar_tab_campaigns"><i class="fa fa-circle left_icon " aria-hidden="true"></i> <?php echo $campaign->title; ?></a></li>
	<?php } } ?>