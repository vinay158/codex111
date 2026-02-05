<?php 
	$block_data = array();
	if(!empty($block_detail)){
		/*if(!empty($block_detail->block_data)){
			$block_data = json_decode($block_detail->block_data,true);
		}*/
		
		if(!empty($request_action) && $request_action == "sorting" && !empty($block_detail->temp_block_data)){
			$block_data = json_decode($block_detail->temp_block_data,true);
		}elseif(!empty($block_detail->block_data)){
			$block_data = json_decode($block_detail->block_data,true);
		}
	}
	
	$nopadding_cls = ($layout_style == "left_side_image" || $layout_style == "right_side_image" || $layout_style == "left_right_image_v2") ? '' : 'nopadding';
	
	$video_placeholder_image = base_url().'/assets_admin/popup_builder/images/placeholder-video.png';
	
	if(!empty($block_data) && !empty($block_unique_id)){
		
		$block_style = ($is_mobile_and_tablet == 1) ? 'block' : 'inline-block';
		$display_cls  = ($is_block_hide == 0) ? $block_style : 'none';
		$video_autoplay = (isset($block_data['video_autoplay']) && !empty($block_data['video_autoplay'])) ? $block_data['video_autoplay'] : 0;
		
		$video_url = $this->popup_builder_model->get_block_video_url($block_data['video_url'],$video_autoplay); 
		$video_autoplay = $this->popup_builder_model->get_block_video_autoplay($block_data['video_autoplay']); 
		$video_width = $this->popup_builder_model->get_block_size_with_prefix($block_data['scale'],'%'); 
		$corner_radius = $this->popup_builder_model->get_block_corner_radius_value($block_data['corner_radius_type'],$block_data['corner_radius']);
		
		
		$video_url = !empty($video_url) ? $video_url : $video_placeholder_image;
		
		
?>
	<div class="col-sm-12  single_block_section  <?php echo $nopadding_cls; ?>  block_type_<?php echo $block_type; ?>  preview_block_<?php echo $block_unique_id; ?>" style="border-radius:<?php echo $corner_radius; ?>;width:<?php echo (!empty($video_width)) ? $video_width : '100%'; ?>; order:<?php echo $block_order_number; ?>;/*margin: <?php echo $layout_spacing; ?> 0px 0px;*/ display:<?php echo $display_cls; ?>">
		
		 <iframe  src="<?php echo $video_url; ?>" style="" frameborder="0" allowfullscreen></iframe> 

	</div>
<?php  }else{ ?>
	<div class="col-sm-12 single_block_section  <?php echo $nopadding_cls; ?>  block_type_<?php echo $block_type; ?>  preview_block_<?php echo $block_unique_id; ?>" style="border-radius:square;width:100%;/*margin: 10px 0px 0px;*/">
		
		 <iframe  src="<?php echo $video_placeholder_image; ?>" style="" frameborder="0" allowfullscreen></iframe> 

	</div>
<?php } ?>