<?php 
	$block_data = array();
	if(!empty($block_detail)){
		if(!empty($block_detail->block_data)){
			$block_data = json_decode($block_detail->block_data,true);
		}
	}
	
	if(!empty($block_data) && !empty($block_unique_id) && $is_block_hide == 0){
		
		$image_url = $this->popup_builder_model->get_block_image_url($block_data['image_name']); 
		$alt_text = $this->popup_builder_model->get_block_image_alt_text($block_data['alt_text']); 
		$image_link = $this->popup_builder_model->get_block_link_url($block_data['image_link']); 
		$image_width = $this->popup_builder_model->get_block_size_with_prefix($block_data['scale'],'%'); 
		$corner_radius = $this->popup_builder_model->get_block_corner_radius_value($block_data['corner_radius_type'],$block_data['corner_radius']);
		
?>
	<div class="col-sm-12 block_type_<?php echo $block_type; ?>  nopadding block_<?php echo $block_unique_id; ?>" style="">
		<a type="submit" class="popup_close_btn" >
          <i class="fa fa-times" aria-hidden="true"></i>
        </a>
		
		<a href="<?php echo (!empty($image_link) && $image_link != "#") ? $image_link : 'javascript:void(0)'; ?>" style="cursor:<?php echo (!empty($image_link) && $image_link != "#") ? 'pointer' : 'auto'; ?>"><img src="<?php echo $image_url; ?>" alt="<?php echo $alt_text; ?>" style="width:<?php echo (!empty($image_width)) ? $image_width : '100%'; ?>;border-radius:<?php echo $corner_radius; ?>;"></a>
	</div>
<?php } ?>