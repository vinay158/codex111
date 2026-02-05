<?php 
	$block_data = array();
	if(!empty($block_detail)){
		if(!empty($block_detail->temp_block_data)){
			$block_data = json_decode($block_detail->temp_block_data,true);
		}elseif(!empty($block_detail->block_data)){
			$block_data = json_decode($block_detail->block_data,true);
		}
	}
	
?>

<div class="modal-content block_section block_button_section">
		<div class="row ">
		
			<div class="col-sm-12 float-left popup_header ">
				
				<!--<div class="col-sm-4 float-left">
					<a class="popup_model_close">Cancel</a>
				</div>-->
				<div class="col-sm-8 float-left">
					<p>Link</p>
				</div>
				<div class="col-sm-4 float-right">
					<a class="save_block_data" form_action="<?php echo $form_request_type; ?>" block_unique_id="<?php echo $unique_id; ?>" is_duplicate="<?php echo $is_duplicate ?>" block_side_type="<?php echo isset($block_side_type) ? $block_side_type : 'left'; ?>">Done</a>
				</div>
			</div>
		<form action="javascript:void(0)" class="block_form_data" method="POST">	
			<div class="col-sm-12 float-left block_type_form_box">
					<div class="col-sm-12 ">
						<div class="row normal_boxes">
							<div class="col-sm-12 float-left">
								<h6 class="input_label">Button Text</h6>
							</div>
							<div class="col-sm-12 float-left">
								<input type="text" name="block_data[<?php echo $unique_id; ?>][text]" value="<?php echo (isset($block_data['text']) && !empty($block_data['text']))  ? $block_data['text'] : 'Button'; ?>"  class="input_type_text" unique_id="<?php echo $unique_id; ?>" input_type="link_text" block_type="<?php echo $block_type; ?>">
							</div>
						</div>
					</div>
					
					<div class="col-sm-12 box_nospace">
						<div class="row normal_boxes">
							<div class="col-sm-8 float-left">
								<div class="label">Coupon Code Button?</div>
							</div>
							<div class="col-sm-4 float-left">
								<div class="value">
									<a href="javascript:void(0)" id="unpub_<?php echo $unique_id; ?>" block_unique_id="<?php echo $unique_id; ?>" class="ajax_toogle_btn" btn_type="is_coupon_code_btn" is_new="0"   unique_id="<?php echo $unique_id; ?>" input_type="is_coupon_code_btn" block_type="<?php echo $block_type; ?>" css_attribute="is_coupon_code_btn">
										<div class="az-toggle az-toggle-success  toogle_btn <?php echo (isset($block_data['is_coupon_code_btn']) && $block_data['is_coupon_code_btn'] == 1)  ? 'on' : ''; ?>" publish_type="<?php echo (isset($block_data['is_coupon_code_btn']) && !empty($block_data['is_coupon_code_btn']))  ? $block_data['is_coupon_code_btn'] : 0; ?>"><span></span>
										
											<input type="hidden" name="block_data[<?php echo $unique_id; ?>][is_coupon_code_btn]" value="<?php echo (isset($block_data['is_coupon_code_btn']) && !empty($block_data['is_coupon_code_btn']))  ? $block_data['is_coupon_code_btn'] : 0; ?>" class="is_coupon_code_btn_<?php echo $unique_id; ?>" />
										</div>
									</a>
								</div>
							</div>
						</div>
					</div>
				
				<div class="click_action_box_<?php echo $unique_id; ?>" style="display:<?php echo (isset($block_data['is_coupon_code_btn']) && $block_data['is_coupon_code_btn'] == 1)  ? 'none' : 'block'; ?>">
					<div class="col-sm-12 heading_blocks">
						<div class="row">
							<h6 class="heading">Click Action</h6>
						</div>
					</div>
					
					<div class="col-sm-12 ">
						<div class="row normal_boxes">
							<div class="col-sm-12 float-left">
								<h6 class="input_label">Url</h6>
							</div>
							<div class="col-sm-12 float-left">
								<input type="text" class="input_type_text" name="block_data[<?php echo $unique_id; ?>][link]" value="<?php echo (isset($block_data['link']) && !empty($block_data['link']))  ? $block_data['link'] : ''; ?>" placeholder="Button Link..." unique_id="<?php echo $unique_id; ?>" input_type="link_url" block_type="<?php echo $block_type; ?>" css_attribute="href">
							</div>
						</div>
					</div>
					<p class="notes">use "http://" or "https://" in URL</p>
					
					<div class="col-sm-12 box_nospace">
						<div class="row normal_boxes">
							<div class="col-sm-8 float-left">
								<div class="label">Open Link in a New Tab</div>
							</div>
							<div class="col-sm-4 float-left">
								<div class="value">
									<a href="javascript:void(0)" id="unpub_<?php echo $unique_id; ?>" block_unique_id="<?php echo $unique_id; ?>" class="ajax_toogle_btn" btn_type="open_in_new_tab" is_new="0"   unique_id="<?php echo $unique_id; ?>" input_type="link_target" block_type="<?php echo $block_type; ?>" css_attribute="target">
										<div class="az-toggle az-toggle-success  toogle_btn <?php echo (isset($block_data['open_in_new_tab']) && $block_data['open_in_new_tab'] == 1)  ? 'on' : ''; ?>" publish_type="<?php echo (isset($block_data['open_in_new_tab']) && !empty($block_data['open_in_new_tab']))  ? $block_data['open_in_new_tab'] : 0; ?>"><span></span>
										
											<input type="hidden" name="block_data[<?php echo $unique_id; ?>][open_in_new_tab]" value="<?php echo (isset($block_data['open_in_new_tab']) && !empty($block_data['open_in_new_tab']))  ? $block_data['open_in_new_tab'] : 0; ?>" class="open_in_new_tab_<?php echo $unique_id; ?>" />
										</div>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>	
					<div class="col-sm-12 heading_blocks">
						<div class="row">
							<h6 class="heading">Appearance</h6>
						</div>
					</div>
					
					<div class="col-sm-12 ">
						<div class="row normal_boxes">
							
							<div class="col-sm-12 float-left separator_style_box">
								
								<div class="col-sm-6 float-left text-center nopadding button_style_type first_box <?php echo ((isset($block_data['button_style']) && $block_data['button_style'] == "filled") || !isset($block_data['button_style']))  ? 'active' : ''; ?>" button_style="filled"   unique_id="<?php echo $unique_id; ?>" input_type="button_style_type" block_type="<?php echo $block_type; ?>" css_attribute="class">Filled</div>
								<div class="col-sm-6 float-left text-center nopadding button_style_type last_box <?php echo (isset($block_data['button_style']) && $block_data['button_style'] == "outline")  ? 'active' : ''; ?>" button_style="outline"   unique_id="<?php echo $unique_id; ?>" input_type="button_style_type" block_type="<?php echo $block_type; ?>" css_attribute="class">Outline</div>
								
								<input type="hidden" class="button_style_input" name="block_data[<?php echo $unique_id; ?>][button_style]" value="<?php echo (isset($block_data['button_style']) && !empty($block_data['button_style']))  ? $block_data['button_style'] : 'filled'; ?>">
							</div>
						</div>
					</div>
					
					
					<div class="col-sm-12 box_nospace">
						<div class="row normal_boxes">
							<div class="col-sm-6 float-left">
								<div class="label">Button Color</div>
							</div>
							<div class="col-sm-6 float-left">
								<div class="value">
									<div class="colorpicker_box">
										<input type="text" class="button_bg_color coloris text_color input_type_text" name="block_data[<?php echo $unique_id; ?>][button_color]" value="<?php echo (isset($block_data['button_color']) && !empty($block_data['button_color']))  ? $block_data['button_color'] : '#ee2f36'; ?>"  unique_id="<?php echo $unique_id; ?>" input_type="button_color" block_type="<?php echo $block_type; ?>" css_attribute="color">
									 </div>
								</div>
							</div>
						</div>
					</div>
					
					<div class="col-sm-12 button_text_color_box box_nospace" style="display:<?php echo ((isset($block_data['button_style']) && $block_data['button_style'] == "filled") || !isset($block_data['button_style']))  ? 'block' : 'none'; ?>">
						<div class="row normal_boxes">
							<div class="col-sm-8 float-left">
								<div class="label">Button Text Color</div>
							</div>
							<div class="col-sm-4 float-left">
								<div class="value">
									<div class="colorpicker_box">
										<input type="text" class="button_text_color text_color input_type_text" name="block_data[<?php echo $unique_id; ?>][button_text_color]" value="<?php echo (isset($block_data['button_text_color']) && !empty($block_data['button_text_color']))  ? $block_data['button_text_color'] : '#FFFFFF'; ?>"  unique_id="<?php echo $unique_id; ?>" input_type="button_text_color" block_type="<?php echo $block_type; ?>" css_attribute="color">
									 </div>
								</div>
							</div>
						</div>
					</div>
				
				
			<div class="col-sm-12 corner_radius_box box_nospace">
					<div class="row normal_boxes">
						<div class="col-sm-6 float-left">
							<div class="label">Corner Radius</div>
						</div>
						<div class="col-sm-6 float-left nopadding">
							<div class="value">
								 <div class="font_size_box first_box">
									<a href="javascript:void(0)" class="font_size_btn corner_radius_type  <?php echo ((isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "square") || !isset($block_data['corner_radius_type']))  ? 'active' : ''; ?>" corner_radius_type="square"   unique_id="<?php echo $unique_id; ?>" input_type="button_border_radius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/square.png"></a>
								</div>
								
								<div class="font_size_box ">
									<a href="javascript:void(0)" class="font_size_btn corner_radius_type  <?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "rounded")  ? 'active' : ''; ?>" corner_radius_type="rounded" unique_id="<?php echo $unique_id; ?>" input_type="button_border_radius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/rounded.png"></a>
									
								</div>
								
								<div class="font_size_box">
									<a href="javascript:void(0)" class="font_size_btn corner_radius_type  <?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "cricular")  ? 'active' : ''; ?>" corner_radius_type="cricular" unique_id="<?php echo $unique_id; ?>" input_type="button_border_radius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/cricular.png"></a>
									
								</div>
								
								<div class="font_size_box last_box">
									<a href="javascript:void(0)" class="font_size_btn corner_radius_type  <?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "more")  ? 'active' : ''; ?>" corner_radius_type="more" unique_id="<?php echo $unique_id; ?>" input_type="button_border_radius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/triple_dots.png"></a>
									
									
									<input type="hidden" class="corner_radius_type_input" name="block_data[<?php echo $unique_id; ?>][corner_radius_type]" value="<?php echo (isset($block_data['corner_radius_type']) && !empty($block_data['corner_radius_type']))  ? $block_data['corner_radius_type'] : 'square'; ?>">
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-sm-12 rangeslider_box corner_scale_range_slider_box box_nospace" style="display:<?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "more")  ? 'block' : 'none'; ?>">
				<div class="row normal_boxes">
					<div class="col-sm-12 float-left heading_box">
						<?php $default_radius_value = 4; ?>	
						<div class="col-sm-6 float-left nopadding">
							<h6 class="input_label">Radius</h6>
						</div>
						<div class="col-sm-6 float-left text-right nopadding">
							<h6 class="input_label corner_scale_input_size"><?php echo (isset($block_data['corner_radius']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['corner_radius']) : $this->popup_builder_model->addPrefixWithRangeValue($default_radius_value); ?></h6>
						</div>
					</div>
					<div class="col-sm-12 float-left">
						<div class="row row-sm">
							<div class="col-lg-12">
								<input type="text" class="rangeslider1" name="block_data[<?php echo $unique_id; ?>][corner_radius]"  value="<?php echo (isset($block_data['corner_radius']))  ? $block_data['corner_radius'] : $default_radius_value; ?>" data-extra-classes="irs-outline"   unique_id="<?php echo $unique_id; ?>" input_type="border_raius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12 box_nospace">
				<div class="row normal_boxes">
					<div class="col-sm-8 float-left">
						<div class="label">Full Width</div>
					</div>
					<div class="col-sm-4 float-left">
						<div class="value">
							<a href="javascript:void(0)" id="unpub_<?php echo $unique_id; ?>" block_unique_id="<?php echo $unique_id; ?>" class="ajax_toogle_btn" btn_type="is_full_width_btn" is_new="0"   unique_id="<?php echo $unique_id; ?>" input_type="link_width" block_type="<?php echo $block_type; ?>" css_attribute="width">
								<div class="az-toggle az-toggle-success  toogle_btn <?php echo (isset($block_data['is_full_width_btn']) && $block_data['is_full_width_btn'] == 1)  ? 'on' : ''; ?>" publish_type="<?php echo (isset($block_data['is_full_width_btn']) && !empty($block_data['is_full_width_btn']))  ? $block_data['is_full_width_btn'] : 0; ?>"><span></span>
								
									<input type="hidden" name="block_data[<?php echo $unique_id; ?>][is_full_width_btn]" value="<?php echo (isset($block_data['is_full_width_btn']) && !empty($block_data['is_full_width_btn']))  ? $block_data['is_full_width_btn'] : 0; ?>" class="is_full_width_btn_<?php echo $unique_id; ?>" />
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12 corner_radius_box button_size_type_box box_nospace">
					<div class="row normal_boxes">
						<div class="col-sm-8 float-left">
							<div class="label">Button Size</div>
						</div>
						<div class="col-sm-4 float-left nopadding">
							<div class="value">
								 <div class="font_size_box first_box">
									<a href="javascript:void(0)" class="font_size_btn button_size_type  <?php echo (isset($block_data['button_size_type']) && $block_data['button_size_type'] == "small")  ? 'active' : ''; ?>" button_size_type="small"    unique_id="<?php echo $unique_id; ?>" input_type="button_size_type" block_type="<?php echo $block_type; ?>" css_attribute="class"><span class="text">S</span></a>
								</div>
								
								<div class="font_size_box ">
									<a href="javascript:void(0)" class="font_size_btn button_size_type  <?php echo ((isset($block_data['button_size_type']) && $block_data['button_size_type'] == "medium") || !isset($block_data['button_size_type']))  ? 'active' : ''; ?>" button_size_type="medium"    unique_id="<?php echo $unique_id; ?>" input_type="button_size_type" block_type="<?php echo $block_type; ?>" css_attribute="class"><span class="text">M</span></a>
									
								</div>
								
								<div class="font_size_box last_box">
									<a href="javascript:void(0)" class="font_size_btn button_size_type  <?php echo (isset($block_data['button_size_type']) && $block_data['button_size_type'] == "large")  ? 'active' : ''; ?>" button_size_type="large"    unique_id="<?php echo $unique_id; ?>" input_type="button_size_type" block_type="<?php echo $block_type; ?>" css_attribute="class"><span class="text">L</span></a>
									
								</div>
								
								<div class="font_size_box " style="display:none">
									<a href="javascript:void(0)" class="font_size_btn button_size_type  <?php echo (isset($block_data['button_size_type']) && $block_data['button_size_type'] == "more")  ? 'active' : ''; ?>" button_size_type="more"  unique_id="<?php echo $unique_id; ?>" input_type="button_size_type" block_type="<?php echo $block_type; ?>" css_attribute="class"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/triple_dots.png"></a>
									
									
									<input type="hidden" class="button_size_type_input" name="block_data[<?php echo $unique_id; ?>][button_size_type]" value="<?php echo (isset($block_data['button_size_type']) && !empty($block_data['button_size_type']))  ? $block_data['button_size_type'] : 'medium'; ?>">
								</div>
							</div>
						</div>
					</div>
				</div>	
			
			<div class="button_size_range_slider_box box_nospace" style="display:block<?php //echo (isset($block_data['button_size_type']) && $block_data['button_size_type'] == "more")  ? 'block' : 'none'; ?>">
				<div class="col-sm-12 ">
					<div class="row normal_boxes">
						<div class="col-sm-7 float-left">
							<div class="label">Button Font Size</div>
						</div>
						<div class="col-sm-5 float-left nopadding">
							<div class="value">
								 <div class="font_size_box">
									<a href="javascript:void(0)" class="font_size_btn heading_font_size_bold input_type_btn <?php echo (isset($block_data['is_font_bold']) && !empty($block_data['is_font_bold']))  ? 'active' : ''; ?>" is_font_bold="<?php echo (isset($block_data['is_font_bold']) && !empty($block_data['is_font_bold']))  ? $block_data['is_font_bold'] : 0; ?>"   unique_id="<?php echo $unique_id; ?>" input_type="text_bold" block_type="<?php echo $block_type; ?>" style="border-top-right-radius: 6px;border-bottom-right-radius: 6px;" ><i class="fa fa-bold" aria-hidden="true"></i></a>
									<input type="hidden" class="heading_is_font_bold" name="block_data[<?php echo $unique_id; ?>][is_font_bold]" value="<?php echo (isset($block_data['is_font_bold']) && !empty($block_data['is_font_bold']))  ? $block_data['is_font_bold'] : 0; ?>">
								</div>
								<!-- <div class="font_size_box">
									<a href="javascript:void(0)" class="font_size_btn heading_font_size_italic <?php echo (isset($block_data['is_font_italic']) && !empty($block_data['is_font_italic']))  ? 'active' : ''; ?>" is_font_italic="<?php echo (isset($block_data['is_font_italic']) && !empty($block_data['is_font_italic']))  ? $block_data['is_font_italic'] : 0; ?>"><i class="fa fa-italic" aria-hidden="true"></i></a>
									<input type="hidden" class="heading_is_font_italic" name="block_data[<?php echo $unique_id; ?>][is_font_italic]" value="<?php echo (isset($block_data['is_font_italic']) && !empty($block_data['is_font_italic']))  ? $block_data['is_font_italic'] : 0; ?>">
								</div>-->
								<div class="size_box">
								<input class="chosen-value" type="text" name="block_data[<?php echo $unique_id; ?>][font_size]"  value="<?php echo (isset($block_data['font_size']) && !empty($block_data['font_size']))  ? $block_data['font_size'] : '16px'; ?>" placeholder="" unique_id="<?php echo $unique_id; ?>" input_type="desktop_font_size" block_type="<?php echo $block_type; ?>" css_attribute="font-size">
								<?php $font_sizes = $this->popup_builder_model->getFontSizelists(); ?>
								  <ul class="value-list">
									<?php foreach($font_sizes as $size){ ?>
									<li><?php echo $size; ?></li>
									<?php } ?>
								  </ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			<div class="col-sm-12 rangeslider_box box_nospace" >
				<div class="row normal_boxes">
					<div class="col-sm-12 float-left heading_box">
						<?php $default_horizontal_padding = 20; ?>	
						<div class="col-sm-9 float-left nopadding">
							<h6 class="input_label">Horizontal Padding</h6>
						</div>
						<div class="col-sm-3 float-left text-right nopadding">
							<h6 class="input_label button_size_horizontal_padding"><?php echo (isset($block_data['button_size_horizontal_padding']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['button_size_horizontal_padding']) : $this->popup_builder_model->addPrefixWithRangeValue($default_horizontal_padding); ?></h6>
						</div>
					</div>
					
					
					<div class="col-sm-12 float-left">
						<div class="row row-sm">
							<div class="col-lg-12">
								<input type="text" class="rangeslider2" name="block_data[<?php echo $unique_id; ?>][button_size_horizontal_padding]"  value="<?php echo (isset($block_data['button_size_horizontal_padding']))  ? $block_data['button_size_horizontal_padding'] : $default_horizontal_padding; ?>" data-extra-classes="irs-outline"   unique_id="<?php echo $unique_id; ?>" input_type="horizontal_padding" block_type="<?php echo $block_type; ?>" css_attribute="padding-left">
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<div class="col-sm-12 rangeslider_box box_nospace" >
				<div class="row normal_boxes">
					<div class="col-sm-12 float-left heading_box">
						<?php $default_vertical_padding = 9; ?>	
						<div class="col-sm-9 float-left nopadding">
							<h6 class="input_label">Vertical Padding</h6>
						</div>
						<div class="col-sm-3 float-left text-right nopadding">
							<h6 class="input_label button_size_vertical_padding"><?php echo (isset($block_data['button_size_vertical_padding']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['button_size_vertical_padding']) : $this->popup_builder_model->addPrefixWithRangeValue($default_vertical_padding); ?></h6>
						</div>
					</div>
					
					
					<div class="col-sm-12 float-left">
						<div class="row row-sm">
							<div class="col-lg-12">
								<input type="text" class="rangeslider3" name="block_data[<?php echo $unique_id; ?>][button_size_vertical_padding]"  value="<?php echo (isset($block_data['button_size_vertical_padding']))  ? $block_data['button_size_vertical_padding'] : $default_vertical_padding; ?>" data-extra-classes="irs-outline"   unique_id="<?php echo $unique_id; ?>" input_type="vertical_padding" block_type="<?php echo $block_type; ?>" css_attribute="padding-top">
							</div>
						</div>
					</div>
				</div>
			</div>
			
			</div>
					<div class="col-sm-12 box_nospace font_family_box">
						<div class="row normal_boxes">
							<div class="col-sm-4 float-left margin_auto">
								<div class="label">Text Font</div>
							</div>
							<div class="col-sm-8 float-left nopadding">
								<div class="value font_picker_box">
									<input id="google_font_picker" name="block_data[<?php echo $unique_id; ?>][font_family]"  type="text" value="<?php echo (isset($block_data['font_family']) && !empty($block_data['font_family']))  ? $block_data['font_family'] : ''; ?>"   unique_id="<?php echo $unique_id; ?>" input_type="text_color" block_type="<?php echo $block_type; ?>">
								
								</div>
							</div>
						</div>
					</div>
			<p class="notes">Note: Default website font for text is <b>'Helvetica Neue'</b></p>		
			<!---	<div class="col-sm-12 ">
					<div class="row normal_boxes">
						<div class="col-sm-6 float-left">
							<div class="label">Mobile Font Size</div>
						</div>
						<div class="col-sm-6 float-left nopadding">
							<div class="value">
								
								<div class="size_box">
								<input class="mobile-chosen-value" type="text" name="block_data[<?php echo $unique_id; ?>][mobile_font_size]"  value="<?php echo (isset($block_data['mobile_font_size']) && !empty($block_data['mobile_font_size']))  ? $block_data['mobile_font_size'] : '32px'; ?>" placeholder="">
								<?php $font_sizes = $this->popup_builder_model->getFontSizelists(); ?>
								  <ul class="mobile-value-list">
									<?php foreach($font_sizes as $size){ ?>
									<li><?php echo $size; ?></li>
									<?php } ?>
								  </ul>
								</div>
							</div>
						</div>
					</div>
				</div>--->
				
			</div>
			
			<input type="hidden"  class="layout_block_unique_id" name="block_unique_id" value="<?php echo $unique_id; ?>">
			<input type="hidden" name="block_type" value="<?php echo $block_type ?>">
			<input type="hidden" name="form_request_type" value="<?php echo $form_request_type ?>">
			<input type="hidden" name="is_duplicate" value="<?php echo $is_duplicate ?>">
			<input type="hidden" name="is_hidden_block" value="<?php echo isset($is_hidden_block) ? $is_hidden_block : 0 ?>">
			<input type="hidden" name="layout_template_type" value="<?php echo isset($layout_template_type) ? $layout_template_type : '' ?>">
			<input type="hidden" name="block_side_type" value="<?php echo isset($block_side_type) ? $block_side_type : 'left'; ?>">
		</form>	
		</div>
	</div>
	


<link href="<?php echo base_url(); ?>assets_admin/lib/ion-rangeslider/css/ion.rangeSlider.css" rel="stylesheet">
<link href="<?php echo base_url(); ?>assets_admin/lib/ion-rangeslider/css/ion.rangeSlider.skinFlat.css" rel="stylesheet">	
<script src="<?php echo base_url(); ?>assets_admin/lib/ion-rangeslider/js/ion.rangeSlider.min.js"></script>
<script>

 $('.rangeslider1').ionRangeSlider({
            min: 0,
            max: 32,
			postfix: ' px',
			onChange: function (data) {
				
				//$('.corner_scale_input_size').html(data.from+'px');
				
				var rangeslider1_class = $('.rangeslider1');
				
				var input_value = data.from+'px';
				var input_type = rangeslider1_class.attr('input_type');
				var block_unique_id = rangeslider1_class.attr('unique_id');
				var block_type = rangeslider1_class.attr('block_type');
				var css_attribute = rangeslider1_class.attr('css_attribute');
				
				$('.corner_scale_input_size').html(input_value);
				
				applyRange(input_value,input_type,block_unique_id,block_type,css_attribute);
			}
  });
  
  
  
  
 $('.rangeslider2').ionRangeSlider({
            min: 0,
            max: 500,
			postfix: ' px',
			
			onChange: function (data) {
				
				//$('.button_size_horizontal_padding').html(data.from+'px');
				var rangeslider2_class = $('.rangeslider2');
				
				var input_value = data.from+'px';
				var input_type = rangeslider2_class.attr('input_type');
				var block_unique_id = rangeslider2_class.attr('unique_id');
				var block_type = rangeslider2_class.attr('block_type');
				var css_attribute = rangeslider2_class.attr('css_attribute');
				
				$('.corner_scale_input_size').html(input_value);
				
				applyRange(input_value,input_type,block_unique_id,block_type,css_attribute);
			}
  });
 

  
 $('.rangeslider3').ionRangeSlider({
            min: 0,
            max: 100,
			postfix: ' px',
			
			onChange: function (data) {
				
				//$('.button_size_vertical_padding').html(data.from+'px');
				
				var rangeslider3_class = $('.rangeslider3');
				
				var input_value = data.from+'px';
				var input_type = rangeslider3_class.attr('input_type');
				var block_unique_id = rangeslider3_class.attr('unique_id');
				var block_type = rangeslider3_class.attr('block_type');
				var css_attribute = rangeslider3_class.attr('css_attribute');
				
				$('.button_size_vertical_padding').html(input_value);
				
				applyRange(input_value,input_type,block_unique_id,block_type,css_attribute);
				
			}
  }); 


  function applyRange(input_value,input_type,block_unique_id,block_type,css_attribute){
		
		//console.log(input_value+'==>'+input_type+'==>'+block_unique_id+'==>'+block_type+'===>'+css_attribute);
		if(input_type == "border_raius"){
			$('.preview_block_'+block_unique_id).children('a').css(css_attribute,input_value);
		}else if(input_type == "horizontal_padding"){
			$('.preview_block_'+block_unique_id).children('a').css(css_attribute,input_value);
			$('.preview_block_'+block_unique_id).children('a').css('padding-right',input_value);
		}else if(input_type == "vertical_padding"){
			$('.preview_block_'+block_unique_id).children('a').css(css_attribute,input_value);
			$('.preview_block_'+block_unique_id).children('a').css('padding-bottom',input_value);
		}
		
	}
	
    /** Default configuration **/

    Coloris({
      el: '.coloris',
      swatches: [
        <?php echo (!empty($colors)) ?  "'" . implode("', '", $colors) . "'" : '#FFFFFF'; ?>
      ]
    });

    /** Instances **/
    Coloris.setInstance('.text_color', { theme: 'polaroid' });
	
	Coloris({
      el: '.button_text_color',
      swatches: [
        <?php echo (!empty($colors)) ?  "'" . implode("', '", $colors) . "'" : '#FFFFFF'; ?>
      ]
    });

    /** Instances **/
    Coloris.setInstance('.button_text_color', { theme: 'polaroid' });
	
	
	$(document).ready(function(){
		
		
			
		
		$('body').on('click','.button_style_type',function(){
			
			  var button_style = $(this).attr('button_style');
			  
			  $('.button_style_type').removeClass('active');
			  $(this).addClass('active');
			  $('.button_style_input').val(button_style);
			  
			  $('.button_text_color_box').hide();
			  if(button_style == "filled"){
				 $('.button_text_color_box').show();
			  }
			 
			var input_value = button_style;
			var input_type = $(this).attr('input_type');
			var block_unique_id = $(this).attr('unique_id');
			var block_type = $(this).attr('block_type');
			var css_attribute =  $(this).attr('css_attribute');
			
			input_type_button_request(input_value,input_type,block_unique_id,block_type,css_attribute);
			  
		  })
		  
		  
		$('body').on('click','.corner_radius_type',function(){
			var corner_radius_type = $(this).attr('corner_radius_type');
			
			$('.corner_radius_type').removeClass('active');
			$(this).addClass('active');
			
			$('.corner_radius_type_input').val(corner_radius_type);
			
			$('.corner_scale_range_slider_box').hide();
			if(corner_radius_type == "more"){
				$('.corner_scale_range_slider_box').show();
			}
			
			var prefix = "px";
			var input_value = 0;
			if(corner_radius_type == "square"){
				input_value = 0;
			}else if(corner_radius_type == "rounded"){
				input_value = 3;
			}else if(corner_radius_type == "cricular"){
				input_value = 50;
			}else if(corner_radius_type == "more"){
				input_value = $('.rangeslider1').val();
			}
			input_value = input_value+'px';
			var input_type = $(this).attr('input_type');
			var block_unique_id = $(this).attr('unique_id');
			var block_type = $(this).attr('block_type');
			var css_attribute =  $(this).attr('css_attribute');
			
			input_type_button_request(input_value,input_type,block_unique_id,block_type,css_attribute);
		})
		
		$('body').on('click','.button_size_type',function(){
			var button_size_type = $(this).attr('button_size_type');
			
			$('.button_size_type').removeClass('active');
			$(this).addClass('active');
			
			$('.button_size_type_input').val(button_size_type);
			
			//$('.button_size_range_slider_box').hide();
			if(button_size_type == "more"){
				//$('.button_size_range_slider_box').show();
			}
			
			
			
			/*var input_value = "";
			if(button_size_type == "small"){
				input_value = "btn-sm";
			}else if(button_size_type == "medium"){
				input_value = "";
			}else if(button_size_type == "large"){
				input_value = "btn-lg";
			}else if(button_size_type == "more"){
				input_value = "";
			}*/
			var input_value = button_size_type;
			var input_type = $(this).attr('input_type');
			var block_unique_id = $(this).attr('unique_id');
			var block_type = $(this).attr('block_type');
			var css_attribute =  $(this).attr('css_attribute');
			
			input_type_button_request(input_value,input_type,block_unique_id,block_type,css_attribute);
			
		})
		 
		 
		 function input_type_button_request(input_value,input_type,block_unique_id,block_type,css_attribute){
			
			if(input_type == "button_style_type"){
				
				var button_bg_color  = $('.button_bg_color').val();
				var button_text_color  = $('.button_text_color').val();
				var input_value_class = "btn btn-outline-primary";
				  if(input_value == "filled"){
					input_value_class = "btn btn-primary";
				  }
				if(input_value == "filled"){
					$('.preview_block_'+block_unique_id).children('a').css('color',button_text_color);
					$('.preview_block_'+block_unique_id).children('a').css('border','1px solid '+button_bg_color);
					$('.preview_block_'+block_unique_id).children('a').css('background',button_bg_color);
				}else if(input_value == "outline"){
					$('.preview_block_'+block_unique_id).children('a').css('color',button_bg_color);
					$('.preview_block_'+block_unique_id).children('a').css('border','1px solid '+button_bg_color);
					$('.preview_block_'+block_unique_id).children('a').css('background','none');
				}
				$('.preview_block_'+block_unique_id).children('a').attr(css_attribute,'');
				$('.preview_block_'+block_unique_id).children('a').attr(css_attribute,input_value_class);
				
			}else if(input_type == "button_border_radius"){
				$('.preview_block_'+block_unique_id).children('a').css(css_attribute,input_value);
			}else if(input_type == "button_size_type"){
				
				var input_value_class = "";
				
				if(input_value == "small"){
					input_value_class = "btn-sm";
				}else if(input_value == "medium"){
					input_value_class = "";
				}else if(input_value == "large"){
					input_value_class = "btn-lg";
				}else if(input_value == "more"){
					input_value_class = "";
				}
				
				if(input_value ==  "small" || input_value ==  "medium" || input_value ==  "large"){
					console.log(input_type+'==>'+block_unique_id+'==>'+input_value+'==>'+input_value+'==>'+input_value);
					$('.preview_block_'+block_unique_id).children('a').removeClass('btn-sm');
					$('.preview_block_'+block_unique_id).children('a').removeClass('btn-lg');
					$('.preview_block_'+block_unique_id).children('a').css('font-weight','normal');
					$('.preview_block_'+block_unique_id).children('a').css('font-size',input_value);
					$('.preview_block_'+block_unique_id).children('a').css('padding','9px 20px');
					$('.preview_block_'+block_unique_id).children('a').addClass(input_value_class);
				}else{
					$('.preview_block_'+block_unique_id).children('a').removeClass('btn-sm');
					$('.preview_block_'+block_unique_id).children('a').removeClass('btn-lg');
				}
			}
			 
		 }
		 
		 
		/*$('body').on('click','.heading_font_size_bold',function(){
			var is_font_bold = $(this).attr('is_font_bold');
			
			if(is_font_bold == 0){
				$('.heading_is_font_bold').val(1);
				$(this).attr('is_font_bold',1);
				$(this).addClass('active');
			}else{
				$('.heading_is_font_bold').val(0);
				$(this).attr('is_font_bold',0);
				$(this).removeClass('active');
			}
		})
		
		$('body').on('click','.heading_font_size_italic',function(){
			var is_font_italic = $(this).attr('is_font_italic');
			
			if(is_font_italic == 0){
				$('.heading_is_font_italic').val(1);
				$(this).attr('is_font_italic',1);
				$(this).addClass('active');
			}else{
				$('.heading_is_font_italic').val(0);
				$(this).attr('is_font_italic',0);
				$(this).removeClass('active');
			}
		})*/
		
		
		const inputField = document.querySelector('.chosen-value');
		const dropdown = document.querySelector('.value-list');
		const dropdownArray = [... document.querySelectorAll('.value-list li')];
		console.log(typeof dropdownArray)
		//dropdown.classList.add('open');
		//inputField.focus(); // Demo purposes only
		let valueArray = [];
		dropdownArray.forEach(item => {
		  valueArray.push(item.textContent);
		});

		const closeDropdown = () => {
		  dropdown.classList.remove('open');
		}

		inputField.addEventListener('input', () => {
			//alert('asdfadsf');
		  dropdown.classList.add('open');
		  let inputValue = inputField.value.toLowerCase();
		  let valueSubstring;
		  if (inputValue.length > 0) {
			for (let j = 0; j < valueArray.length; j++) {
			  if (!(inputValue.substring(0, inputValue.length) === valueArray[j].substring(0, inputValue.length).toLowerCase())) {
				dropdownArray[j].classList.add('closed');
			  } else {
				dropdownArray[j].classList.remove('closed');
			  }
			}
		  } else {
			for (let i = 0; i < dropdownArray.length; i++) {
			  dropdownArray[i].classList.remove('closed');
			}
		  }
		});

		dropdownArray.forEach(item => {
		  item.addEventListener('click', (evt) => {
			inputField.value = item.textContent;
			
			var input_type = $('.chosen-value').attr('input_type');
			var block_unique_id = $('.chosen-value').attr('unique_id');
			var block_type = $('.chosen-value').attr('block_type');
			var css_attribute = $('.chosen-value').attr('css_attribute');
			$('.preview_block_'+block_unique_id).children('a').css(css_attribute,item.textContent);
			
			
			dropdownArray.forEach(dropdown => {
			  dropdown.classList.add('closed');
			});
		  });
		})

		inputField.addEventListener('focus', () => {
		   inputField.placeholder = 'Size';
		   dropdown.classList.add('open');
		   dropdownArray.forEach(dropdown => {
			 dropdown.classList.remove('closed');
		   });
		});

		inputField.addEventListener('blur', () => {
		   inputField.placeholder = 'Select size';
		  dropdown.classList.remove('open');
		});

		document.addEventListener('click', (evt) => {
		  const isDropdown = dropdown.contains(evt.target);
		  const isInput = inputField.contains(evt.target);
		  if (!isDropdown && !isInput) {
			dropdown.classList.remove('open');
		  }
		});
		
		
		
	/*****************Font size on mobile******************/
		
	/*	const mobile_inputField = document.querySelector('.mobile-chosen-value');
		const mobile_dropdown = document.querySelector('.mobile-value-list');
		const mobile_dropdownArray = [... document.querySelectorAll('.mobile-value-list li')];
		console.log(typeof mobile_dropdownArray)
		//dropdown.classList.add('open');
		//inputField.focus(); // Demo purposes only
		let mobile_valueArray = [];
		mobile_dropdownArray.forEach(item => {
		  mobile_valueArray.push(item.textContent);
		});

		const mobile_closeDropdown = () => {
		  mobile_dropdown.classList.remove('open');
		}

		mobile_inputField.addEventListener('input', () => {
			//alert('asdfadsf');
		  mobile_dropdown.classList.add('open');
		  let mobile_inputValue = mobile_inputField.value.toLowerCase();
		  let mobile_valueSubstring;
		  if (mobile_inputValue.length > 0) {
			for (let j = 0; j < mobile_valueArray.length; j++) {
			  if (!(mobile_inputValue.substring(0, mobile_inputValue.length) === mobile_valueArray[j].substring(0, mobile_inputValue.length).toLowerCase())) {
				mobile_dropdownArray[j].classList.add('closed');
			  } else {
				mobile_dropdownArray[j].classList.remove('closed');
			  }
			}
		  } else {
			for (let i = 0; i < mobile_dropdownArray.length; i++) {
			  mobile_dropdownArray[i].classList.remove('closed');
			}
		  }
		});

		mobile_dropdownArray.forEach(item => {
		  item.addEventListener('click', (evt) => {
			mobile_inputField.value = item.textContent;
			mobile_dropdownArray.forEach(mobile_dropdown => {
			  mobile_dropdown.classList.add('closed');
			});
		  });
		})

		mobile_inputField.addEventListener('focus', () => {
		   mobile_inputField.placeholder = 'Size';
		   mobile_dropdown.classList.add('open');
		   mobile_dropdownArray.forEach(mobile_dropdown => {
			 mobile_dropdown.classList.remove('closed');
		   });
		});

		mobile_inputField.addEventListener('blur', () => {
		   mobile_inputField.placeholder = 'Select size';
		  mobile_dropdown.classList.remove('open');
		});

		document.addEventListener('click', (evt) => {
		  const isDropdown = mobile_dropdown.contains(evt.target);
		  const isInput = mobile_inputField.contains(evt.target);
		  if (!isDropdown && !isInput) {
			mobile_dropdown.classList.remove('open');
		  }
		});
		
	*/	
		

	})
	
    </script>

<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets_admin/popup_builder/google-font-picker/jquery.fontselect.css?v=<?php echo time(); ?>">
<script src="<?php echo base_url(); ?>assets_admin/popup_builder/google-font-picker/jquery.fontselect.js?v=<?php echo time(); ?>"></script>	
<script>
	$('#google_font_picker')
	.fontselect()
	.on('change', function() {
		var input_type = $(this).attr('input_type');
		var block_unique_id = $(this).attr('unique_id');
		var block_type = $(this).attr('block_type');
		
		applyFont(this.value,input_type,block_unique_id,block_type);
	});
	
	var selected_font = '<?php echo (isset($block_data['font_family']) && !empty($block_data['font_family']))  ? $block_data['font_family'] : 'Helvetica+Neue|Helvetica+Neue+LT+W01_41488878'; ?>';
	$('#google_font_picker').val(selected_font).change();
	
	function applyFont(font,input_type,block_unique_id,block_type) {
		
		//console.log(font+'==>'+input_type+'==>'+block_unique_id+'==>'+block_type);
		
		console.log('You selected font: ' + font);

		// Replace + signs with spaces for css
		font = font.replace(/\+/g, ' ');
		// Split font into family and weight
		font = font.split(':');
		var fontFamily = font[0];
		
		$('.preview_block_'+block_unique_id).children('a').css('font-family',fontFamily);
	}

</script>