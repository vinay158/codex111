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
		
		$spaceing_size = $this->popup_builder_model->addPrefixWithRangeValue($block_data['size']); 
		
?>
	
	<div class="col-sm-12 single_block_section <?php echo $nopadding_cls; ?> block_type_<?php echo $block_type; ?>  preview_block_<?php echo $block_unique_id; ?>" style="padding:<?php echo $spaceing_size; ?>; order:<?php echo $block_order_number; ?>;margin: <?php echo $layout_spacing; ?> 0px 0px; display:<?php echo $display_cls; ?>">
	</div>
<?php }else{ ?>
	<div class="col-sm-12 single_block_section <?php echo $nopadding_cls; ?> block_type_<?php echo $block_type; ?>  preview_block_<?php echo $block_unique_id; ?>" style="padding:40px;margin: 10px 0px 0px;">
	</div>
<?php }?>