<?php 
	$block_data = array();
	if(!empty($block_detail)){
		if(!empty($block_detail->temp_block_data)){
			$block_data = json_decode($block_detail->temp_block_data,true);
		}elseif(!empty($block_detail->block_data)){
			$block_data = json_decode($block_detail->block_data,true);
		}
	}
	
	$video_url = (isset($block_data['video_url']) && !empty($block_data['video_url'])) ? $block_data['video_url'] : '';
?>

<div class="modal-content block_section block_video_section">
		<div class="row ">
		
			<div class="col-sm-12 float-left popup_header ">
				
				<!--<div class="col-sm-4 float-left">
					<a class="popup_model_close">Cancel</a>
				</div>-->
				<div class="col-sm-8 float-left">
					<p>Video</p>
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
						<h6 class="input_label">Url</h6>
					</div>
					<div class="col-sm-12 float-left">
						<input type="text" name="block_data[<?php echo $unique_id; ?>][video_url]" class="block_video_url input_type_text" value="<?php echo (isset($block_data['video_url']) && !empty($block_data['video_url']))  ? $block_data['video_url'] : ''; ?>" placeholder="Enter Url...."  unique_id="<?php echo $unique_id; ?>" input_type="video_url" block_type="<?php echo $block_type; ?>">
					</div>
				</div>
			</div>
				
		<div class="options_after_uploaded " style="display:<?php echo !empty($video_url) ? 'block' : 'none'; ?>">
			<div class="col-sm-12 box_nospace">
				<div class="row normal_boxes">
					<div class="col-sm-8 float-left">
						<div class="label">Autoplay</div>
					</div>
					<div class="col-sm-4 float-left">
						<div class="value">
							<a href="javascript:void(0)" id="unpub_<?php echo $unique_id; ?>" block_unique_id="<?php echo $unique_id; ?>" class="ajax_toogle_btn" btn_type="video_autoplay" is_new="0" unique_id="<?php echo $unique_id; ?>" input_type="video_autoplay" block_type="<?php echo $block_type; ?>" css_attribute="autoplay">
								<div class="az-toggle az-toggle-success  toogle_btn <?php echo ((isset($block_data['video_autoplay']) && $block_data['video_autoplay'] == 1) || !isset($block_data['video_autoplay']))  ? 'on' : ''; ?>" publish_type="<?php echo (isset($block_data['video_autoplay']))  ? $block_data['video_autoplay'] : 1; ?>"><span></span>
								
									<input type="hidden" name="block_data[<?php echo $unique_id; ?>][video_autoplay]" value="<?php echo (isset($block_data['video_autoplay']))  ? $block_data['video_autoplay'] : 1; ?>" class="video_autoplay_<?php echo $unique_id; ?>" />
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
			
			<div class="col-sm-12 rangeslider_box">
				<div class="row normal_boxes">
					<div class="col-sm-12 float-left heading_box">
						<?php $default_scale_value = 100; ?>	
						<div class="col-sm-6 float-left nopadding">
							<h6 class="input_label">Scale</h6>
						</div>
						<div class="col-sm-6 float-left text-right nopadding">
							<h6 class="input_label input_size"><?php echo (isset($block_data['scale']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['scale'],'%') : $this->popup_builder_model->addPrefixWithRangeValue($default_scale_value,'%'); ?></h6>
						</div>
					</div>
					<div class="col-sm-12 float-left">
						<div class="row row-sm">
							<div class="col-lg-12">
								<input type="text" class="rangeslider1" name="block_data[<?php echo $unique_id; ?>][scale]"  value="<?php echo (isset($block_data['scale']))  ? $block_data['scale'] : $default_scale_value; ?>" data-extra-classes="irs-outline"  unique_id="<?php echo $unique_id; ?>" input_type="video_width" block_type="<?php echo $block_type; ?>" css_attribute="width">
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
									<a href="javascript:void(0)" class="font_size_btn corner_radius_type  <?php echo ((isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "square") || !isset($block_data['corner_radius_type']))  ? 'active' : ''; ?>" corner_radius_type="square"  unique_id="<?php echo $unique_id; ?>" input_type="button_border_radius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/square.png"></a>
								</div>
								
								<div class="font_size_box ">
									<a href="javascript:void(0)" class="font_size_btn corner_radius_type  <?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "rounded")  ? 'active' : ''; ?>" corner_radius_type="rounded"  unique_id="<?php echo $unique_id; ?>" input_type="button_border_radius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/rounded.png"></a>
									
								</div>
								
								<div class="font_size_box">
									<a href="javascript:void(0)" class="font_size_btn corner_radius_type  <?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "cricular")  ? 'active' : ''; ?>" corner_radius_type="cricular"  unique_id="<?php echo $unique_id; ?>" input_type="button_border_radius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/cricular.png"></a>
									
								</div>
								
								<div class="font_size_box last_box">
									<a href="javascript:void(0)" class="font_size_btn corner_radius_type  <?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "more")  ? 'active' : ''; ?>" corner_radius_type="more"  unique_id="<?php echo $unique_id; ?>" input_type="button_border_radius" block_type="<?php echo $block_type; ?>" css_attribute="border-radius"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/corners/triple_dots.png"></a>
									
									
									<input type="hidden" class="corner_radius_type_input" name="block_data[<?php echo $unique_id; ?>][corner_radius_type]" value="<?php echo (isset($block_data['corner_radius_type']) && !empty($block_data['corner_radius_type']))  ? $block_data['corner_radius_type'] : 'square'; ?>">
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-sm-12 rangeslider_box corner_scale_range_slider_box box_nospace" style="display:<?php echo (isset($block_data['corner_radius_type']) && $block_data['corner_radius_type'] == "more")  ? 'block' : 'none'; ?>">
				<div class="row normal_boxes">
					<div class="col-sm-12 float-left heading_box">
						<?php $default_radius_value = 20; ?>	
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

 $('.rangeslider1').ionRangeSlider({
            min: 0,
            max: 100,
			postfix: ' %',
			
			/*force_edges: true,     // force UI in the box
			hide_min_max: true,    // show/hide MIN and MAX labels
			hide_from_to: true,    // show/hide FROM and TO labels
			*/
			onChange: function (data) {
				
				//$('.input_size').html(data.from+'%');
				//console.log("Slider value: " + data.from); // Output the current value to the console
				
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
				
				//$('.corner_scale_input_size').html(data.from+'px');
				//console.log("Slider value: " + data.from); // Output the current value to the console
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
 
 
   function applyRange(input_value,input_type,block_unique_id,block_type,css_attribute){
		
		//console.log(input_value+'==>'+input_type+'==>'+block_unique_id+'==>'+block_type+'===>'+css_attribute);
		if(input_type == "video_width"){
			$('.preview_block_'+block_unique_id).css(css_attribute,input_value);
		}else if(input_type == "border_raius"){
			$('.preview_block_'+block_unique_id).css(css_attribute,input_value);
		}
		
	}
 
 $(document).ready(function(){
		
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
				input_value = $('.rangeslider2').val();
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
			$('.preview_block_'+block_unique_id).css('border-radius',input_value);
		}
		 
	 }
		
	$('body').on('input','.block_video_url',function(){
		var video_url = $(this).val();
		var is_valid_url = 0;
		 // Check if the video_url is from YouTube
		if (isYouTubeURL(video_url)) {
			is_valid_url = 1;
			//console.log('YouTube video detected');
		}
		// Check if the video_url is from Vimeo
		else if (isVimeoURL(video_url)) {
			is_valid_url = 1;
			//console.log('Vimeo video detected');
		}
		
		$('.options_after_uploaded').hide();
		if(is_valid_url == 1){
			$('.options_after_uploaded').show();
		}
	})
	
	// Function to check if the URL is from YouTube
	function isYouTubeURL(url) {
		return /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/.test(url);
	}

	// Function to check if the URL is from Vimeo
	function isVimeoURL(url) {
		return /(?:https?:\/\/)?(?:www\.)?(?:vimeo\.com\/)([0-9]+)/.test(url);
	}
		
 })

</script>