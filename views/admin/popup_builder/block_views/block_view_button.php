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
		
		$link_url = $this->popup_builder_model->get_block_link_url($block_data['link']); 
		$link_target = $this->popup_builder_model->get_block_link_open_in_new_tab($block_data['open_in_new_tab']); 
		
		//echo '<pre>block_data'; print_r($block_data);
		$button_style = $this->popup_builder_model->get_block_button_style($block_data['button_style']); 
		$button_color = $this->popup_builder_model->get_block_color($block_data['button_color']); 
		$button_text_color = $this->popup_builder_model->get_block_color($block_data['button_text_color']); 
		//$corner_radius_type = $this->popup_builder_model->get_block_corner_radius_type($block_data['corner_radius_type']); 
		//$corner_radius = $this->popup_builder_model->get_block_size_with_prefix($block_data['corner_radius']); 
		$corner_radius = $this->popup_builder_model->get_block_corner_radius_value($block_data['corner_radius_type'],$block_data['corner_radius']); 
		$is_full_width_btn = $this->popup_builder_model->get_block_button_is_full_width($block_data['is_full_width_btn']); 
		$button_size_type = $this->popup_builder_model->get_block_corner_radius_type($block_data['button_size_type']); 
		$font_weight = $this->popup_builder_model->get_block_font_weight($block_data['is_font_bold']); 
		$font_family = $this->popup_builder_model->get_block_font_family($block_data['font_family']);
		$font_family_name = $this->popup_builder_model->get_block_font_family_name($block_data['font_family']); 
		
		
		
		$btn_size_class = $this->popup_builder_model->get_block_btn_size_class($button_size_type); 
		$button_style_class = $this->popup_builder_model->get_block_btn_style_class($button_style); 
		
		$btn_border = "1px solid ".$button_color;
		$btn_background_color = ($button_style == "outline") ? 'none' : $button_color;
		$btn_text_color = ($button_style == "outline") ? $button_color : $button_text_color;
		$btn_width = ($is_full_width_btn == 1) ? '100%' : 'auto';
		
		
		/*if($button_size_type == "more"){
			
			$font_size = $this->popup_builder_model->get_block_font_size($block_data['font_size']); 
			$button_size_horizontal_padding = $this->popup_builder_model->get_block_size_with_prefix($block_data['button_size_horizontal_padding']); 
			$button_size_vertical_padding = $this->popup_builder_model->get_block_size_with_prefix($block_data['button_size_vertical_padding']); 
		}else{
			$font_size = $button_size_type;
			$button_size_horizontal_padding = 'none';
			$button_size_vertical_padding = 'none';
		}*/
		
		$font_size = $this->popup_builder_model->get_block_font_size($block_data['font_size']); 
		$button_size_horizontal_padding = $this->popup_builder_model->get_block_size_with_prefix($block_data['button_size_horizontal_padding']); 
		$button_size_vertical_padding = $this->popup_builder_model->get_block_size_with_prefix($block_data['button_size_vertical_padding']); 
		
		$is_coupon_code_btn = (isset($block_data['is_coupon_code_btn']) && !empty($block_data['is_coupon_code_btn'])) ? $block_data['is_coupon_code_btn'] : 0;
		
		if($is_coupon_code_btn == 1){
			$link_url = "javascript:void(0)";
		}
		
		
?>
	<link href="<?php echo base_url(); ?>assets_admin/popup_builder/google-font-picker/google_fonts/<?php echo $font_family; ?>/<?php echo $font_family; ?>.css" rel="stylesheet" type="text/css">

	<div class="col-sm-12 single_block_section <?php echo $nopadding_cls; ?>  block_type_<?php echo $block_type; ?>  preview_block_<?php echo $block_unique_id; ?>" style=" order:<?php echo $block_order_number; ?>;margin: <?php echo $layout_spacing; ?> 0px 0px; display:<?php echo $display_cls; ?>">
		
		<div class="custom_tooltip" style="display:<?php echo ($is_coupon_code_btn == 1) ? 'block' : 'none'; ?>">
			<span class="tooltiptext" id="toltip_copied_<?php echo $block_unique_id; ?>">Copy to clipboard</span>
		</div>
		
		
		<a href="<?php echo $link_url; ?>" target="<?php echo $link_target; ?>" class="btn <?php echo $button_style_class; ?> <?php echo $btn_size_class; ?> <?php echo ($is_coupon_code_btn == 1) ? 'click_to_copy_btn' : ''; ?>" style="border:<?php echo $btn_border; ?>;background:<?php echo $btn_background_color; ?>;color:<?php echo $btn_text_color; ?>; width:<?php echo $btn_width; ?>;font-family:<?php echo $font_family_name; ?>;border-radius:<?php echo $corner_radius; ?>; font-weight:<?php echo $font_weight; ?>;font-size: <?php echo $font_size; ?>;padding-left:<?php echo $button_size_horizontal_padding; ?>;padding-right:<?php echo $button_size_horizontal_padding; ?>;padding-top:<?php echo $button_size_vertical_padding; ?>;padding-bottom:<?php echo $button_size_vertical_padding; ?>" unique_id="<?php echo $block_unique_id; ?>">
			<p class="copy_button_code" >CLICK TO COPY </p>
		<?php echo $block_data['text']; ?>
		
		</a>
		
	</div>
<?php }else{ ?>
	<div class="col-sm-12 single_block_section  <?php echo $nopadding_cls; ?>   block_type_<?php echo $block_type; ?>  preview_block_<?php echo $block_unique_id; ?>" style="margin: 10px 0px 0px;">
		
		<div class="custom_tooltip" style="display:none">
			<span class="tooltiptext" id="toltip_copied_<?php echo $block_unique_id; ?>">Copy to clipboard</span>
		</div>
		
		<a href="#" target="_self" class="btn btn-primary" style="border:1px solid #ee2f36;background:#ee2f36;color:#fff; width:auto;border-radius:0px; font-weight:normal;">
		Button</a>
		
	</div>
<?php } ?>