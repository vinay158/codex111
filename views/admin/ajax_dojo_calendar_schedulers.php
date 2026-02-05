<?php 
	if(!empty($dojo_calendar_schedulers)){ 
		foreach($dojo_calendar_schedulers as $scheduler){  
?>
   <div class="page_item_sch">
	  <span class="name"><?php echo $scheduler->title; ?></span><span class="location"><?php echo $scheduler->duration.' '.$scheduler->duration_type; ?> — <?php echo ucfirst($scheduler->location) ?></span><span class="slug">/<?php echo $scheduler->slug; ?></span>
	  <div style="flex: 1 1 0%;"></div>
	  <div class="linkContainer">
		
		<input type="hidden" value="<?php echo base_url().'appointment/'.$scheduler->slug; ?>" id="scheduler_link_<?php echo $scheduler->id; ?>">
		<input type="hidden" value='<iframe src="<?php echo base_url().'appointment/'.$scheduler->slug; ?>?type=iframe" style="width: 100%;height: 700px;"></iframe>' id="scheduler_iframe_link_<?php echo $scheduler->id; ?>">
		
		 <a href="javascript:void(0)" class="link scheduler_link_<?php echo $scheduler->id; ?>" onclick="copyToClipboard('scheduler_link_<?php echo $scheduler->id; ?>')">
			<i class="fa fa-external-link"></i>

			<span class="link-text">&nbsp; Copy link</span>
		 </a>
		 
		 <a href="javascript:void(0)" class="link scheduler_iframe_link_<?php echo $scheduler->id; ?>" onclick="copyToClipboard('scheduler_iframe_link_<?php echo $scheduler->id; ?>')">
			<i class="fa fa-external-link"></i>

			<span class="link-text">&nbsp; Copy Iframe</span>
		 </a>
		 
		 <a class="link" href="<?php echo base_url().'appointment/'.$scheduler->slug; ?>" target="_blank" rel="noreferrer">
			<i class="fa fa-eye" ></i>&nbsp; 

			View
		 </a>
		 <div style="flex: 1 1 0%;"></div>
		 <a class="link update_scheduler" href="javascript:void(0)" action_type="edit" scheduler_id="<?php echo $scheduler->id; ?>" scheduler_title="<?php echo $scheduler->title; ?>" timezone="" country_code="">
			<i class="fa fa-pencil"></i>&nbsp; 
			Edit
		 </a>
	  </div>
   </div>
<?php } } ?>
   
   <a class="page_item_sch CreatePageItem update_scheduler" href="javascript:void(0)" action_type="add" scheduler_id="0" scheduler_title="Event Info" timezone="" country_code="">
	  <div style="margin-bottom: 10px; color: rgb(168, 168, 168);">
		 <i class="fa fa-plus"></i>
	  </div>
	  <div>Add Scheduling Page</div>
   </a>