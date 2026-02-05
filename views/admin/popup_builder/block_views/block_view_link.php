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
		
		$color = $this->popup_builder_model->get_block_color($block_data['color']); 
		$font_weight = $this->popup_builder_model->get_block_font_weight($block_data['is_font_bold']); 
		$font_style = $this->popup_builder_model->get_block_font_style($block_data['is_font_italic']); 
		$font_size = $this->popup_builder_model->get_block_font_size($block_data['font_size']); 
		$font_family = $this->popup_builder_model->get_block_font_family($block_data['font_family']); 
		$font_family_name = $this->popup_builder_model->get_block_font_family_name($block_data['font_family']); 
		$link_url = $this->popup_builder_model->get_block_link_url($block_data['link']); 
		$link_target = $this->popup_builder_model->get_block_link_open_in_new_tab($block_data['open_in_new_tab']); 
		
?>
	<link href="<?php echo base_url(); ?>assets_admin/popup_builder/google-font-picker/google_fonts/<?php echo $font_family; ?>/<?php echo $font_family; ?>.css" rel="stylesheet" type="text/css">

	<div class="col-sm-12 single_block_section <?php echo $nopadding_cls; ?>   block_type_<?php echo $block_type; ?>  preview_block_<?php echo $block_unique_id; ?>" style=" order:<?php echo $block_order_number; ?>;margin: <?php echo $layout_spacing; ?> 0px 0px; display:<?php echo $display_cls; ?>">
		<a href="<?php echo $link_url; ?>" target="<?php echo $link_target; ?>" style="color:<?php echo $color; ?>;font-weight: <?php echo $font_weight; ?>;font-style:<?php echo $font_style; ?>;font-size:<?php echo $font_size; ?>;font-family:<?php echo $font_family_name; ?>;"><?php echo $block_data['text']; ?></a>
	</div>
<?php }else{ ?>
	<div class="col-sm-12 single_block_section  <?php echo $nopadding_cls; ?>  block_type_<?php echo $block_type; ?>  preview_block_<?php echo $block_unique_id; ?>" style="margin: 10px 0px 0px;">
		<a href="#" target="_self" style="color:ee2f36;font-weight:normal;font-style:normal;font-size:16px;">Link</a>
	</div>
<?php } ?>