<?php 
	$slug1 = $this->uri->segment(3);
	$slug2 = $this->uri->segment(4);
	
	$route_slug = trim($slug1).trim($slug2);
	if(!empty($groups)){ 
		foreach($groups as $group){
			$total_contacts = $this->db->from('bulk_sms_group_contacts bgc')
								->join('bulk_sms_contacts bc', 'bc.id = bgc.contact_id', 'left')
								->where('bgc.group_id', $group->id)
								->where('bc.published', 1)
								->count_all_results();

?>
	
	<li class="sidebar_group  group_list_<?php echo $group->id; ?>"><a href="<?php echo base_url().'admin/bulk-sms/group/'.$group->unique_id; ?>"  class="sidebar_tab_group<?php echo $group->unique_id; ?>"><i class="fa fa-circle left_icon " aria-hidden="true"></i> <?php echo $group->name; ?> <span class="group_total_contacts"><?php echo $total_contacts; ?></span></a></li>
<?php } }  ?>