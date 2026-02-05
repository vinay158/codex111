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
	
	$placeholder_image = base_url().'/assets_admin/popup_builder/images/placeholder-image.png';
	
	if(!empty($block_data) && !empty($block_unique_id)){
		
		$block_style = ($is_mobile_and_tablet == 1) ? 'block' : 'inline-block';
		$display_cls  = ($is_block_hide == 0) ? $block_style : 'none';
		$image_name =  isset($block_data['image_name']) ? $block_data['image_name'] : '';
		$image_url = $this->popup_builder_model->get_block_image_url($image_name); 
		$alt_text = $this->popup_builder_model->get_block_image_alt_text($block_data['alt_text']); 
		$image_link = $this->popup_builder_model->get_block_link_url($block_data['image_link']); 
		$image_width = $this->popup_builder_model->get_block_size_with_prefix($block_data['scale'],'%'); 
		$corner_radius = $this->popup_builder_model->get_block_corner_radius_value($block_data['corner_radius_type'],$block_data['corner_radius']);
		
		$overlay_color =  (isset($block_data['overlay_color']) && !empty($block_data['overlay_color'])) ? $block_data['overlay_color'] : '#ffffff00';
		
?>
	<?php if($layout_style == "left_side_image" || $layout_style == "right_side_image"){ ?>
		<div class="col-sm-12 single_block_section float-right nopadding block_type_<?php echo $block_type; ?> bg_image preview_block_<?php echo $block_unique_id; ?>" style="height:100%;width:<?php echo (!empty($image_width)) ? $image_width : '100%'; ?>;background-image: url('<?php echo $image_url; ?>');background-size: cover;background-position: center center;border-top-left-radius:<?php echo $corner_radius; ?>;border-bottom-left-radius:<?php echo $corner_radius; ?>; display:<?php echo $display_cls; ?>" layout_style="<?php echo $layout_style; ?>">
			<!--<a type="submit" class="popup_close_btn" >
			  <i class="fa fa-times" aria-hidden="true"></i>
			</a>-->
			<a class="image" href="<?php echo (!empty($image_link) && $image_link != "#") ? $image_link : 'javascript:void(0)'; ?>" style="cursor:<?php echo (!empty($image_link) && $image_link != "#") ? 'pointer' : 'auto'; ?>" title="<?php echo $alt_text; ?>">
				<div class="image_div_block" style="height:100%;"> </div>
			</a>
		</div>
	<?php }else{ ?>
		<div class="col-sm-12 single_block_section float-right nopadding block_type_<?php echo $block_type; ?> no_bg_image preview_block_<?php echo $block_unique_id; ?>" style=" display:<?php echo $display_cls; ?>" layout_style="<?php echo $layout_style; ?>">
			
			<a class="image" href="<?php echo (!empty($image_link) && $image_link != "#") ? $image_link : 'javascript:void(0)'; ?>" style="cursor:<?php echo (!empty($image_link) && $image_link != "#") ? 'pointer' : 'auto'; ?>" title="<?php echo $alt_text; ?>">
				<img src="<?php echo $image_url; ?>" style="width:<?php echo (!empty($image_width)) ? $image_width : '100%'; ?>;border-radius:<?php echo $corner_radius; ?>;" alt="<?php echo $alt_text; ?>">
				<div class="img_overlay overlay_<?php echo $block_unique_id; ?>" style="background:<?php echo $overlay_color; ?>"></div>
			</a>
		</div>
	<?php } ?>
	
<?php }else{ ?>
	<?php if($layout_style == "left_side_image" || $layout_style == "right_side_image"){ ?>
		<div class="col-sm-12 single_block_section float-right nopadding block_type_<?php echo $block_type; ?> preview_block_<?php echo $block_unique_id; ?>" style="height:100%;width:100%;background-image: url('<?php //echo base_url().'assets_admin/popup_builder/images/default_image.jpg';?>');background-size: cover;background-position: center center;border-top-left-radius:square;border-bottom-left-radius:square;"  layout_style="<?php echo $layout_style; ?>">
			
			<a class="image" href="javascript:void(0)" style="cursor:auto" title="">
				<div class="image_div_block" style="height:100%;"> </div>
			</a>
		</div>
	<?php }else{ ?>
		<div class="col-sm-12 single_block_section float-right nopadding block_type_<?php echo $block_type; ?> no_bg_image preview_block_<?php echo $block_unique_id; ?>" style=""  layout_style="<?php echo $layout_style; ?>">
			
			<a class="image" href="#" style="cursor:auto" title="">
				<img src="<?php echo $placeholder_image;?>" style="width:100%;border-radius:square;" alt="">
				<div class="img_overlay overlay_<?php echo $block_unique_id; ?>"></div>
			</a>
		</div>
	<?php } ?>
<?php } ?>