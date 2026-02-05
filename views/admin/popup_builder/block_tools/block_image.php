<?php 
	$block_data = array();
	if(!empty($block_detail)){
		if(!empty($block_detail->temp_block_data)){
			$block_data = json_decode($block_detail->temp_block_data,true);
		}elseif(!empty($block_detail->block_data)){
			$block_data = json_decode($block_detail->block_data,true);
		}
	}
	
	$image_name = (isset($block_data['image_name']) && !empty($block_data['image_name'])) ? $block_data['image_name'] : '';
?>

<div class="modal-content block_section block_image_section">
		<div class="row ">
		
			<div class="col-sm-12 float-left popup_header ">
				
				<!--<div class="col-sm-4 float-left">
					<a class="popup_model_close">Cancel</a>
				</div>-->
				<div class="col-sm-8 float-left">
					<p>Image</p>
				</div>
				<div class="col-sm-4 float-right">
					<a class="save_block_data" form_action="<?php echo $form_request_type; ?>" block_unique_id="<?php echo $unique_id; ?>" is_duplicate="<?php echo $is_duplicate ?>" block_side_type="<?php echo isset($block_side_type) ? $block_side_type : 'left'; ?>">Done</a>
				</div>
			</div>
		<form action="javascript:void(0)" class="block_form_data" method="POST">	
			<div class="col-sm-12 float-left block_type_form_box">
					<div class="col-sm-12 background_img_type_box">
						<div class="row normal_boxes box">
							<div class="col-sm-6 float-left">
								<div class="label">Image</div>
							</div>
							<div class="col-sm-6 float-left">
								<div class="value">
									<label class="upload_img_icon" >
										<span>Add</span> <img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/block_icons/image.png">
										<input type="file" class="upload_block_image" size="60"  accept="image/*"  unique_id="<?php echo $unique_id; ?>"  input_type="background_image" block_type="<?php echo $block_type; ?>" css_attribute="background-image" is_background_image="<?php echo (isset($block_detail->is_bg_image)) ? $block_detail->is_bg_image : 0; ?>">
									</label> 
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-12 view_uploaded_block_img box_nospace" style="display:<?php echo !empty($image_name) ? 'block' : 'none'; ?>">
				<div class="row normal_boxes ">
					<div class="col-sm-12 nopadding">
						<div class="show_block_thumb_img" style="background-image:url('<?php echo base_url() ?>assets_admin/popup_builder/images/empty_background.png');">
							<?php 
								if(!empty($image_name)){
									$i = 1;
									$img_url = base_url().'upload/popup_builder/'.$image_name;
							?>
								<div class="c_show_img show_img_<?php echo $unique_id; ?>">
									<a href="javascript:void(0);"><img src="<?php echo $img_url; ?>"></a>
									 <div class="delete_block_bg_image" number="<?php echo $unique_id; ?>"  file_name="<?php echo $image_name; ?>" field_name="block_image" block_unique_id="<?php echo $unique_id; ?>"><i class="fa fa-trash" aria-hidden="true"></i></div> 
									
									<input type="hidden" id="img_name_<?php echo $unique_id; ?>" value="<?php echo $image_name; ?>" name="block_data[<?php echo $unique_id; ?>][image_name]"  />
								</div>
								
							<?php } ?>
						
						</div>
					</div>
				</div>
			</div>
		
		
		<div class="options_after_uploaded" style="display:<?php echo !empty($image_name) ? 'block' : 'none'; ?>">
		
		<div  style="display:<?php echo (isset($block_detail->is_bg_image) && $block_detail->is_bg_image == 1) ? 'block' : 'none'; ?>">
			<div class="col-sm-12 box_nospace" >
				<div class="row normal_boxes">
					<div class="col-sm-8 float-left">
						<div class="label">Background Size Cover?</div>
					</div>
					<div class="col-sm-4 float-left">
						<div class="value">
							<a href="javascript:void(0)" id="unpub_<?php echo $unique_id; ?>" block_unique_id="<?php echo $unique_id; ?>" class="ajax_toogle_btn" btn_type="is_background_cover" is_new="0"   unique_id="<?php echo $unique_id; ?>" input_type="background-size" block_type="<?php echo $block_type; ?>" css_attribute="background-size">
								<div class="az-toggle az-toggle-success  toogle_btn <?php echo (isset($block_data['is_background_cover']) && $block_data['is_background_cover'] == 1)  ? 'on' : ''; ?>" publish_type="<?php echo (isset($block_data['is_background_cover']) && !empty($block_data['is_background_cover']))  ? $block_data['is_background_cover'] : 0; ?>"><span></span>
								
									<input type="hidden" name="block_data[<?php echo $unique_id; ?>][is_background_cover]" value="<?php echo (isset($block_data['is_background_cover']) && !empty($block_data['is_background_cover']))  ? $block_data['is_background_cover'] : 0; ?>" class="is_background_cover_<?php echo $unique_id; ?>" />
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
				
			
			
		</div>
		
		
		
		<div style="display:<?php echo (isset($block_detail->is_bg_image) && $block_detail->is_bg_image == 1) ? 'none' : 'block'; ?>">
			<div class="col-sm-12">
				<div class="row normal_boxes">
					<div class="col-sm-6 float-left">
						<div class="label">Overlay Color</div>
					</div>
					<div class="col-sm-6 float-left">
						<div class="value">
							<div class="colorpicker_box">
								<input type="text" class="coloris image_overlay_color input_type_text" name="block_data[<?php echo $unique_id; ?>][overlay_color]" value="<?php echo (isset($block_data['overlay_color']) && !empty($block_data['overlay_color']))  ? $block_data['overlay_color'] : '#ffffff00'; ?>"   unique_id="<?php echo $unique_id; ?>" input_type="overlay_color" block_type="<?php echo $block_type; ?>"  is_background_image="<?php echo (isset($block_detail->is_bg_image)) ? $block_detail->is_bg_image : 0; ?>">
							 </div>
						</div>
					</div>
				</div>
			</div>
			
			
			<div class="col-sm-12 box_nospace">
				<div class="row normal_boxes">
					<div class="col-sm-12 float-left">
						<h6 class="input_label">Image Alt Text</h6>
					</div>
					<div class="col-sm-12 float-left">
						<input type="text" class="input_type_text"  name="block_data[<?php echo $unique_id; ?>][alt_text]" value="<?php echo (isset($block_data['alt_text']) && !empty($block_data['alt_text']))  ? $block_data['alt_text'] : 'Sample Text'; ?>" unique_id="<?php echo $unique_id; ?>"  input_type="image_alt_text" block_type="<?php echo $block_type; ?>" css_attribute="title">
					</div>
				</div>
			</div>
			<div class="col-sm-12 box_nospace">
				<div class="row normal_boxes">
					<div class="col-sm-12 float-left">
						<h6 class="input_label">Image Link</h6>
					</div>
					<div class="col-sm-12 float-left">
						<input type="text" class="input_type_text" name="block_data[<?php echo $unique_id; ?>][image_link]" value="<?php echo (isset($block_data['image_link']) && !empty($block_data['image_link']))  ? $block_data['image_link'] : '#'; ?>" unique_id="<?php echo $unique_id; ?>" input_type="image_link" block_type="<?php echo $block_type; ?>" css_attribute="href">
					</div>
				</div>
			</div>
			<p class="notes">use "http://" or "https://" in URL</p>
			
			<div class="col-sm-12 rangeslider_box">
				<div class="row normal_boxes">
					<div class="col-sm-12 float-left heading_box">
						<?php $default_scale_value = 100; ?>	
						<div class="col-sm-6 float-left nopadding">
							<h6 class="input_label">Scale</h6>
						</div>
						<div class="col-sm-6 float-left text-right nopadding">
							<h6 class="input_label input_size"><?php echo (isset($block_data['scale']) && !empty($block_data['scale']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['scale'],'%') : $this->popup_builder_model->addPrefixWithRangeValue($default_scale_value,'%'); ?></h6>
						</div>
					</div>
					<div class="col-sm-12 float-left">
						<div class="row row-sm">
							<div class="col-lg-12">
								<input type="text" class="rangeslider1" name="block_data[<?php echo $unique_id; ?>][scale]"  value="<?php echo (isset($block_data['scale']) && !empty($block_data['scale']))  ? $block_data['scale'] : $default_scale_value; ?>" data-extra-classes="irs-outline"  unique_id="<?php echo $unique_id; ?>" input_type="image_width" block_type="<?php echo $block_type; ?>" css_attribute="width">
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
									<a href="javascript:void(0)" class="font_size_btn corner_radius_type  <?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "rounded")  ? 'active' : ''; ?>" corner_radius_type="rounded"   unique_id="<?php echo $unique_id; ?>" input_type="button_border_radius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/rounded.png"></a>
									
								</div>
								
								<div class="font_size_box">
									<a href="javascript:void(0)" class="font_size_btn corner_radius_type  <?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "cricular")  ? 'active' : ''; ?>" corner_radius_type="cricular"   unique_id="<?php echo $unique_id; ?>" input_type="button_border_radius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/cricular.png"></a>
									
								</div>
								
								<div class="font_size_box last_box">
									<a href="javascript:void(0)" class="font_size_btn corner_radius_type  <?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "more")  ? 'active' : ''; ?>" corner_radius_type="more"   unique_id="<?php echo $unique_id; ?>" input_type="button_border_radius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/triple_dots.png"></a>
									
									
									<input type="hidden" class="corner_radius_type_input" name="block_data[<?php echo $unique_id; ?>][corner_radius_type]" value="<?php echo (isset($block_data['corner_radius_type']) && !empty($block_data['corner_radius_type']))  ? $block_data['corner_radius_type'] : 'square'; ?>">
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-sm-12 rangeslider_box corner_scale_range_slider_box box_nospace" style="display:<?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "more")  ? 'block' : 'none'; ?>">
				<div class="row normal_boxes">
					<div class="col-sm-12 float-left heading_box">
						<?php $default_radius_value = 8; ?>	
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
								<input type="text" class="rangeslider2" name="block_data[<?php echo $unique_id; ?>][corner_radius]"  value="<?php echo (isset($block_data['corner_radius']))  ? $block_data['corner_radius'] : $default_radius_value; ?>" data-extra-classes="irs-outline"  unique_id="<?php echo $unique_id; ?>" input_type="border_raius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius">
							</div>
						</div>
					</div>
				</div>
			</div>
			</div>
			
		</div>			
		
		
			
		
		<?php if(isset($block_detail->is_bg_image) && $block_detail->is_bg_image == 1){ ?>	
		<div class="col-sm-12 block_background_color_box" style="display:<?php echo (isset($block_data['is_background_cover']) && $block_data['is_background_cover'] == 1) ? 'none' : 'block'?>">
			<div class="row normal_boxes">
				<div class="col-sm-8 float-left">
					<div class="label">Background Color</div>
				</div>
				<div class="col-sm-4 float-left">
					<div class="value">
						<div class="colorpicker_box">
							<input type="text" class="coloris image_background_color input_type_text" name="block_data[<?php echo $unique_id; ?>][background_color]" value="<?php echo (isset($block_data['background_color']) && !empty($block_data['background_color']))  ? $block_data['background_color'] : '#ffffff00'; ?>"   unique_id="<?php echo $unique_id; ?>" input_type="block_background_color" block_type="<?php echo $block_type; ?>"  is_background_image="<?php echo (isset($block_detail->is_bg_image)) ? $block_detail->is_bg_image : 0; ?>">
						 </div>
					</div>
				</div>
			</div>
			
			<div class="row normal_boxes">
				<div class="col-sm-6 float-left">
					<div class="label">Background Position</div>
				</div>
				<div class="col-sm-6 float-left">
					<div class="value">
						<select class="form-control image_background_position input_type_text" name="block_data[<?php echo $unique_id; ?>][background_position]"   unique_id="<?php echo $unique_id; ?>" input_type="block_background_position" block_type="<?php echo $block_type; ?>"  is_background_image="<?php echo (isset($block_detail->is_bg_image)) ? $block_detail->is_bg_image : 0; ?>">
								<option value="top" <?php echo (isset($block_data['background_position']) && $block_data['background_position'] == "top")  ? "selected=selected" : ''; ?>>Top</option>
								<option value="center" <?php echo (isset($block_data['background_position']) && $block_data['background_position'] == "center")  ? "selected=selected" : ''; ?>>Center</option>
								<option value="bottom" <?php echo (isset($block_data['background_position']) && $block_data['background_position'] == "bottom")  ? "selected=selected" : ''; ?>>Bottom</option>
						</select>
					</div>
				</div>
			</div>
		</div>
		
		
			<div class="col-sm-12 rangeslider_box box_nospace">
					<div class="row normal_boxes">
						<div class="col-sm-12 float-left heading_box">
							<?php $default_border_width_value = 0; ?>	
							<div class="col-sm-6 float-left nopadding">
								<h6 class="input_label">Border Width</h6>
							</div>
							<div class="col-sm-6 float-left text-right nopadding">
								<h6 class="input_label input_border-width"><?php echo (isset($block_data['block_border_width']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['block_border_width']) : $this->popup_builder_model->addPrefixWithRangeValue($default_border_width_value); ?></h6>
							</div>
						</div>
						<div class="col-sm-12 float-left">
							<div class="row row-sm">
								<div class="col-lg-12">
									<input type="text" class="rangesliderBorderWidth" name="block_data[<?php echo $unique_id; ?>][block_border_width]"  value="<?php echo (isset($block_data['block_border_width']))  ? $block_data['block_border_width'] : $default_border_width_value; ?>" data-extra-classes="irs-outline"  unique_id="<?php echo $unique_id; ?>" input_type="border-width" block_type="<?php echo $block_type; ?>" css_attribute="border-width">
								</div>
							</div>
						</div>
					</div>
				</div>
				
			<div class="col-sm-12  box_nospace">		
				<div class="row normal_boxes">
					<div class="col-sm-8 float-left">
						<div class="label">Border Color</div>
					</div>
					<div class="col-sm-4 float-left">
						<div class="value">
							<div class="colorpicker_box">
								<input type="text" class="coloris block_border_color input_type_text" name="block_data[<?php echo $unique_id; ?>][block_border_color]" value="<?php echo (isset($block_data['block_border_color']) && !empty($block_data['block_border_color']))  ? $block_data['block_border_color'] : '#ffffff00'; ?>"   unique_id="<?php echo $unique_id; ?>" input_type="block_border_color" block_type="<?php echo $block_type; ?>"  is_background_image="<?php echo (isset($block_detail->is_bg_image)) ? $block_detail->is_bg_image : 0; ?>">
							 </div>
						</div>
					</div>
				</div>
			</div>
		<?php } ?>
		
			</div>
			
			<input type="hidden" class="layout_block_unique_id"  name="block_unique_id" value="<?php echo $unique_id; ?>">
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
Coloris({
		  el: '.coloris',
		  swatches: [
			<?php echo (!empty($colors)) ?  "'" . implode("', '", $colors) . "'" : '#FFFFFF'; ?>
		  ]
		});

		/** Instances **/
		Coloris.setInstance('.image_overlay_color', { theme: 'polaroid' });
		
		
		Coloris({
      el: '.image_background_color',
      swatches: [
        <?php echo (!empty($colors)) ?  "'" . implode("', '", $colors) . "'" : '#FFFFFF'; ?>
      ]
    });

    /** Instances **/
    Coloris.setInstance('.image_background_color', { theme: 'polaroid' });
		
 $('.rangeslider1').ionRangeSlider({
            min: 0,
            max: 100,
			postfix: ' %',
			
			/*force_edges: true,     // force UI in the box
			hide_min_max: true,    // show/hide MIN and MAX labels
			hide_from_to: true,    // show/hide FROM and TO labels
			*/
			onChange: function (data) {
				
				var rangeslider1_class = $('.rangeslider1');
				
				var input_value = data.from+'%';
				var input_type = rangeslider1_class.attr('input_type');
				var block_unique_id = rangeslider1_class.attr('unique_id');
				var block_type = rangeslider1_class.attr('block_type');
				var css_attribute = rangeslider1_class.attr('css_attribute');
				
				$('.input_size').html(input_value);
				
				applyRange(input_value,input_type,block_unique_id,block_type,css_attribute);
				
			}
  });
  
  
 $('.rangeslider2').ionRangeSlider({
            min: 0,
            max: 48,
			postfix: ' px',
			
			/*force_edges: true,     // force UI in the box
			hide_min_max: true,    // show/hide MIN and MAX labels
			hide_from_to: true,    // show/hide FROM and TO labels
			*/
			onChange: function (data) {
				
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
  
  
  $('.rangesliderBorderWidth').ionRangeSlider({
			min: 0,
			max: 100,
			postfix: ' px',
			
			/*force_edges: true,     // force UI in the box
			hide_min_max: true,    // show/hide MIN and MAX labels
			hide_from_to: true,    // show/hide FROM and TO labels
			*/
			onChange: function (data) {
				
				
				var rangesliderSpacing_class = $('.rangesliderBorderWidth');
		
				var input_value = data.from+'px';
				var input_type = rangesliderSpacing_class.attr('input_type');
				var block_unique_id = rangesliderSpacing_class.attr('unique_id');
				var block_type = rangesliderSpacing_class.attr('block_type');
				var css_attribute = rangesliderSpacing_class.attr('css_attribute');
				
				$('.input_'+css_attribute).html(input_value);
				
				applyRange(input_value,input_type,block_unique_id,block_type,css_attribute);
			}
  });
  
  
 
 
  function applyRange(input_value,input_type,block_unique_id,block_type,css_attribute){
	  console.log(input_value+'==>'+input_type+'==>'+block_unique_id+'==>'+block_type+'===>'+css_attribute);
		var layout_style= $('.preview_block_'+block_unique_id).attr('layout_style');
		if(layout_style == "left_side_image" || layout_style == "right_side_image" ){
			if(input_type == "image_width"){
				$('.preview_block_'+block_unique_id).css(css_attribute,input_value);
			}else if(input_type == "border_raius"){
				$('.preview_block_'+block_unique_id).css('border-top-left-radius',input_value);
				$('.preview_block_'+block_unique_id).css('border-bottom-left-radius',input_value);
			}
		}else if(layout_style == "left_right_image_v2"){
			if(input_type == "image_width"){
				$('.preview_block_'+block_unique_id).css(css_attribute,input_value);
			}else if(input_type == "border-width"){
				console.log(css_attribute+'====>'+input_value);
				$('.preview_block_'+block_unique_id).css(css_attribute,input_value);
			}else if(input_type == "border_raius"){
				$('.preview_block_'+block_unique_id).css('border-top-left-radius',input_value);
				$('.preview_block_'+block_unique_id).css('border-bottom-left-radius',input_value);
			}
		}else{
			if(input_type == "image_width"){
				$('.preview_block_'+block_unique_id).find('img').css(css_attribute,input_value);
			}else if(input_type == "border_raius"){
				$('.preview_block_'+block_unique_id).find('img').css('border-radius',input_value);
			}
		}		
		//console.log(input_value+'==>'+input_type+'==>'+block_unique_id+'==>'+block_type+'===>'+css_attribute);
		/*if(input_type == "image_width"){
			var layout_style= $('.preview_block_'+block_unique_id).attr('layout_style');
			if(layout_style == "left_side_image" || layout_style == "right_side_image" ){
				$('.preview_block_'+block_unique_id).css(css_attribute,input_value);
			}else{
				$('.preview_block_'+block_unique_id).find('img').css(css_attribute,input_value);
			}
		}else if(input_type == "border_raius"){
			$('.preview_block_'+block_unique_id).css('border-top-left-radius',input_value);
			$('.preview_block_'+block_unique_id).css('border-bottom-left-radius',input_value);
			
		}*/
		
	}
	
 $(document).ready(function(){
		
		$('body').on('input','.image_overlay_color',function(){
			var color = $(this).val();
			var block_unique_id = $(this).attr('unique_id');
			var is_background_image = $(this).attr('is_background_image');
			
			//var bg_image_url = $('.preview_block_'+block_unique_id).find('img').attr('src');
			console.log(color+'===>'+block_unique_id);
			if(is_background_image == 1){
				var background_img = $('.preview_block_'+block_unique_id).attr('bg_img');
				$('.preview_block_'+block_unique_id).css('background-image','linear-gradient(0deg, '+color+', '+color+'), url('+background_img+')');
			}else{
				$('.overlay_'+block_unique_id).css('background',color);
			}
			
			
		});
		
		
		/*$('body').on('input','.image_background_color',function(){
			var color = $(this).val();
			var block_unique_id = $(this).attr('unique_id');
			var is_background_image = $(this).attr('is_background_image');
			console.log(color+'===>'+block_unique_id+'===>'+is_background_image);
			if(is_background_image == 1){
				$('.preview_block_'+block_unique_id).css('background-color',color);
			}
			
		});*/
		
		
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
		
		 function input_type_button_request(input_value,input_type,block_unique_id,block_type,css_attribute){
			
			if(input_type == "button_border_radius"){
				var layout_style= $('.preview_block_'+block_unique_id).attr('layout_style');
				if(layout_style == "left_side_image" || layout_style == "right_side_image" ){
					$('.preview_block_'+block_unique_id).css('border-top-left-radius',input_value);
					$('.preview_block_'+block_unique_id).css('border-bottom-left-radius',input_value);
				}else if(layout_style == "left_right_image_v2"){
					$('.preview_block_'+block_unique_id).css('border-radius',input_value);
				}else{
					$('.preview_block_'+block_unique_id).find('img').css('border-radius',input_value);
				}
				
			}
			 
		 }
		 
		$('body').on('click',".delete_block_bg_image", function(){
			var number = $(this).attr('number');
			var file_name = $(this).attr('file_name');
			var block_unique_id = $(this).attr('block_unique_id');
			var field_name = $(this).attr('field_name');
			
			 $.ajax({
						type:"POST",
						dataType : 'json',
						url: "<?php echo base_url().'admin/popup_builder/ajax_delete_image_request' ?>",
						data: {action: "delete_block_image",file_name:file_name,block_unique_id:block_unique_id,field_name:field_name},
						success: function(data){
							if(data.res == 1){
								$('.show_img_'+number).remove();
								$('.view_uploaded_block_img,.options_after_uploaded').hide();
								//$('.preview_block_'+number).css('background-image',"");
								$('.preview_block_'+number).find('img').attr('src','');
								$('.preview_block_'+number).css('background-image',"");
							}
						
					}
				});
		});
		
		$('body').on('click',".delete_block_image", function(){
			var number = $(this).attr('number');
			
			$('.view_uploaded_block_img,.options_after_uploaded').hide();
			$('.show_block_img_'+number).remove();
			$('.preview_block_'+number).css('background-image',"");
		});
		
		/*$('body').on('change','.upload_block_image',function(){ 
			//var new_number = '<?php echo $unique_id; ?>';
			var new_number = $(this).attr('unique_id');
			
			for (var i = 0; i < $(this).get(0).files.length; ++i) {
				
				var file = $(this)[0].files[i];
				var field_name = 1; //$(this).attr('field_name');
				var upload = new Upload(file);
				
				//new_number = parseInt(new_number) + parseInt(i) + 1;
				
				
				var loading_img = "<?php echo base_url().'assets_admin/img/pre_loader.gif'; ?>";
				$('.show_block_thumb_img').html('<div class="c_show_img show_block_img_'+new_number+'"></div>');
				$('.show_block_img_'+new_number).html(' <span style="color:red">Uploading file.<br/><img class="loading_img_gif" src="'+loading_img+'">');
				
				upload.doUpload(field_name,new_number);
			}
		})
		
			
			
		var Upload = function (file) {
			this.file = file;
		};

		Upload.prototype.getType = function() {
			return this.file.type;
		};
		Upload.prototype.getSize = function() {
			return this.file.size;
		};
		Upload.prototype.getName = function() {
			var uniqueNumber = new Date().getTime(); 
			var imageName = uniqueNumber+this.file.name;
			
			return imageName;
		};
		Upload.prototype.doUpload = function (field_name,number) {
			
			var that = this;
			var formData = new FormData();

			// add assoc key values, this will be posts values
			//formData.append("_token", "{{ csrf_token() }}");
			formData.append("action", 'upload_image');
			formData.append("file", this.file, this.getName());
			formData.append("upload_file", true);
			
			//$("#"+field_name).val(this.getName());
			
			$.ajax({
				type: "POST",
				dataType : 'json',
				url: "<?php echo base_url().'admin/popup_builder/ajax_save_image_request' ?>",
				xhr: function () {
					var myXhr = $.ajaxSettings.xhr();
					if (myXhr.upload) {
						myXhr.upload.addEventListener('progress', that.progressHandling, false);
					}
					return myXhr;
				},
				success: function (data) {
					//alert(field_name); return false;
					if(data.res == 1){
						$('.view_uploaded_block_img').show();
						$('.options_after_uploaded').show();
						
						var photo_gallery_id = 1;
						//$('.show_block_img_'+field_name).html('');
						var image_path = "<?php echo base_url().'upload/popup_builder/' ?>";
						$('.show_block_img_'+number).html('<a href="javascript:void(0);"><img src="'+image_path+data.result+'"></a><input type="hidden" id="img_name_'+number+'" value="'+data.result+'" name="block_data[<?php echo $unique_id; ?>][image_name]"  /><div class="delete_block_image" number="'+number+'" file_name="'+data.result+'" photo_gallery_id="'+photo_gallery_id+'"><i class="fa fa-trash" aria-hidden="true"></i></div>');
						
						//$('.layout_image_section').show();
						var layout_style= $('.preview_block_'+number).attr('layout_style');
						if(layout_style == "left_side_image" || layout_style == "right_side_image" ){
							$('.preview_block_'+number).css('background-image',"url('"+image_path+data.result+"')");
						}else{
							$('.preview_block_'+number).find('img').attr('src',image_path+data.result);
						}
						
						
						//$("#img_name_"+number).val(data.result);
					}else if(data.res == 2){
						//alert(data.result);
					}
					//$("#"+field_name).val(data);
					$(this).find('.loading_img').html('');
				},
				error: function (error) {
					
				},
				async: true,
				data: formData,
				cache: false,
				contentType: false,
				processData: false,
				timeout: 60000
			});
		};

		Upload.prototype.progressHandling = function (event) {
			
			
		};*/
 })

</script>