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
	
	
	if(!empty($block_data) && !empty($block_unique_id)){
		
		$block_style = ($is_mobile_and_tablet == 1) ? 'block' : 'inline-block';
		$display_cls  = ($is_block_hide == 0) ? $block_style : 'none';
		
		$separator_style = $this->popup_builder_model->get_block_separator_style($block_data['separator_style']); 
		$spacing_size = $this->popup_builder_model->get_block_size_with_prefix($block_data['spacing']); 
		$color = $this->popup_builder_model->get_block_color($block_data['color']); 
		$size = $this->popup_builder_model->get_block_size_with_prefix($block_data['size']); 
		
		//echo $separator_style.'===>'.$spacing_size.'===>'.$color.'===>'.$size; die;
?>
	
	<div class="col-sm-12 single_block_section  <?php echo $nopadding_cls; ?>  block_type_<?php echo $block_type; ?>  preview_block_<?php echo $block_unique_id; ?>" style="height: <?php echo $spacing_size; ?>;display: flex;flex-direction: column;justify-content: center; order:<?php echo $block_order_number; ?>;margin: <?php echo $layout_spacing; ?> 0px 0px; display:<?php echo $display_cls; ?>">
		<hr style="border-top: <?php echo $size; ?> <?php echo $separator_style; ?> <?php echo $color; ?>;" >
	</div>
<?php }else{ ?>
	
	<div class="col-sm-12 single_block_section  <?php echo $nopadding_cls; ?>  block_type_<?php echo $block_type; ?>  preview_block_<?php echo $block_unique_id; ?>" style="height: 40px;display: flex;flex-direction: column;justify-content: center;margin: 10px 0px 0px;">
		<hr style="border-top: 1px solid #c0c0c0aa" >
	</div>
<?php } ?>