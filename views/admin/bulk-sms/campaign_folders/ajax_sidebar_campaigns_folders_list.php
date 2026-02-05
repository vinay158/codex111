<?php 
	$slug1 = $this->uri->segment(3);
	$slug2 = $this->uri->segment(4);
	
	$route_slug = trim($slug1).trim($slug2);
?>

<li><a class="campaign_folder_btn custom-background" action_type="add" record_id=""  role="button"   data-toggle="modal" data-target="#addCampaignFolderPopup"><i class='fas fa-folder-plus  left_icon'></i> Create Folder</a></li>
<?php
	if(!empty($campaign_folders)){ 
		foreach($campaign_folders as $campaign_folder){
			
			$this->db->select(array('id','title','unique_id'));
			$campaigns = $this->query_model->getBySpecific('bulk_sms_campaigns','campaign_folder_id',$campaign_folder->id);
?>
	
	<li class="sidebar_campaign_folder">
		<a class="campaign_folder_btn" action_type="edit" record_id="<?php echo $campaign_folder->id; ?>"  role="button"   data-toggle="modal" data-target="#addCampaignFolderPopup" style="width:<?php echo !empty($campaigns) ? '80%' : '100%'; ?>"><i class="fa fa-folder  left_icon" aria-hidden="true" style="float:left !important;"></i> <?php echo $campaign_folder->title; ?></a>
		<a href="javascript:void(0);" class="folder_toggle_btn campaign_folder_toggle_btn" record_id="<?php echo $campaign_folder->id; ?>" show_type="hide"  style="display:<?php echo !empty($campaigns) ? 'block' : 'none'; ?>"><i class="fa fa-angle-right"></i></a>
	</li>
		<?php 
			if(!empty($campaigns)){
				foreach($campaigns as $campaign){
		?>
			<li class="sidebar_campaign_folder campaign sidebar_campaign_folder_list_<?php echo $campaign_folder->id; ?>" style="display:none"><a href="<?=base_url();?>admin/bulk-sms/campaign/edit/<?php echo $campaign->unique_id; ?>" class="sidebar_tab_campaigns"><i class="fa fa-circle left_icon " aria-hidden="true"></i> <?php echo $campaign->title; ?></a></li>
		<?php
				}
			}
		?>
	<?php } } ?>