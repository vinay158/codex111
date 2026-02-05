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

<div class="modal-content block_section block_spearator_section">
		<div class="row ">
		
			<div class="col-sm-12 float-left popup_header ">
				
				<!--<div class="col-sm-4 float-left">
					<a class="popup_model_close">Cancel</a>
				</div>-->
				<div class="col-sm-8 float-left">
					<p>Separator</p>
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
								<h6 class="input_label">Style</h6>
							</div>
							<div class="col-sm-12 float-left separator_style_box">
								<!--<input type="text" name="block_data[<?php echo $unique_id; ?>][style]" value="<?php echo (isset($block_data['title']) && !empty($block_data['style']))  ? $block_data['style'] : ''; ?>">-->
								
								<div class="col-sm-3 float-left text-center nopadding separator_style_type <?php echo ((isset($block_data['separator_style']) && $block_data['separator_style'] == "solid") || !isset($block_data['separator_style']))  ? 'active' : ''; ?>" separator_style="solid"   unique_id="<?php echo $unique_id; ?>" input_type="border_style" block_type="<?php echo $block_type; ?>" css_attribute="border-top-style">Solid</div>
								<div class="col-sm-3 float-left text-center nopadding separator_style_type  <?php echo (isset($block_data['separator_style']) && $block_data['separator_style'] == "dashed")  ? 'active' : ''; ?>" separator_style="dashed"    unique_id="<?php echo $unique_id; ?>" input_type="border_style" block_type="<?php echo $block_type; ?>" css_attribute="border-top-style">Dashed</div>
								<div class="col-sm-3 float-left text-center nopadding separator_style_type <?php echo (isset($block_data['separator_style']) && $block_data['separator_style'] == "dotted")  ? 'active' : ''; ?>" separator_style="dotted"   unique_id="<?php echo $unique_id; ?>" input_type="border_style" block_type="<?php echo $block_type; ?>" css_attribute="border-top-style">Dotted</div>
								<div class="col-sm-3 float-left text-center nopadding separator_style_type <?php echo (isset($block_data['separator_style']) && $block_data['separator_style'] == "double")  ? 'active' : ''; ?>" separator_style="double"   unique_id="<?php echo $unique_id; ?>" input_type="border_style" block_type="<?php echo $block_type; ?>" css_attribute="border-top-style">Double</div>
								
								<input type="hidden" class="separator_style_input" name="block_data[<?php echo $unique_id; ?>][separator_style]" value="<?php echo (isset($block_data['separator_style']) && !empty($block_data['separator_style']))  ? $block_data['separator_style'] : 'solid'; ?>">
							</div>
						</div>
					</div>
					
					<div class="col-sm-12 rangeslider_box box_nospace">
						<div class="row normal_boxes">
							<div class="col-sm-12 float-left heading_box">
							<?php $default_spacing_value = 40; ?>	
								<div class="col-sm-6 float-left nopadding">
									<h6 class="input_label">Spacing</h6>
								</div>
								<div class="col-sm-6 float-left text-right nopadding">
									<h6 class="input_label input_spacing"><?php echo (isset($block_data['spacing']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['spacing']) : $this->popup_builder_model->addPrefixWithRangeValue($default_spacing_value); ?></h6>
								</div>
							</div>
							<div class="col-sm-12 float-left">
								<div class="row row-sm">
									<div class="col-lg-12">
										<input type="text" class="rangesliderSpacing" name="block_data[<?php echo $unique_id; ?>][spacing]"  value="<?php echo (isset($block_data['spacing']))  ? $block_data['spacing'] : $default_spacing_value; ?>" data-extra-classes="irs-outline" unique_id="<?php echo $unique_id; ?>" input_type="spacing" block_type="<?php echo $block_type; ?>" css_attribute="height">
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
							<div class="col-sm-6 float-left">
								<div class="label">Color</div>
							</div>
							<div class="col-sm-6 float-left">
								<div class="value">
									<div class="colorpicker_box">
										<input type="text" class="coloris text_color input_type_text" name="block_data[<?php echo $unique_id; ?>][color]" value="<?php echo (isset($block_data['color']) && !empty($block_data['color']))  ? $block_data['color'] : '#c0c0c0aa'; ?>"   unique_id="<?php echo $unique_id; ?>" input_type="border_color" block_type="<?php echo $block_type; ?>">
									 </div>
								</div>
							</div>
						</div>
					</div>
					
					<div class="col-sm-12 rangeslider_box box_nospace">
						<div class="row normal_boxes">
							<div class="col-sm-12 float-left heading_box">
								<?php $default_size_value = 1; ?>	
								<div class="col-sm-6 float-left nopadding">
									<h6 class="input_label">Size</h6>
								</div>
								<div class="col-sm-6 float-left text-right nopadding">
									<h6 class="input_label input_size"><?php echo (isset($block_data['size']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['size']) : $this->popup_builder_model->addPrefixWithRangeValue($default_size_value); ?></h6>
								</div>
							</div>
							<div class="col-sm-12 float-left">
								<div class="row row-sm">
									<div class="col-lg-12">
										<input type="text" class="rangesliderSize" name="block_data[<?php echo $unique_id; ?>][size]"  value="<?php echo (isset($block_data['size']))  ? $block_data['size'] : $default_size_value; ?>" data-extra-classes="irs-outline"  unique_id="<?php echo $unique_id; ?>" input_type="border_style" block_type="<?php echo $block_type; ?>" css_attribute="border-top-width">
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
	$(document).ready(function(){
		
		Coloris({
		  el: '.coloris',
		  swatches: [
			<?php echo (!empty($colors)) ?  "'" . implode("', '", $colors) . "'" : '#FFFFFF'; ?>
		  ]
		});

		/** Instances **/
		Coloris.setInstance('.text_color', { theme: 'polaroid' });
		
		$('.rangesliderSpacing').ionRangeSlider({
					min: 0,
					max: 200,
					postfix: ' px',
					
					/*force_edges: true,     // force UI in the box
					hide_min_max: true,    // show/hide MIN and MAX labels
					hide_from_to: true,    // show/hide FROM and TO labels
					*/
					onChange: function (data) {
						
						
						var rangesliderSpacing_class = $('.rangesliderSpacing');
				
						var input_value = data.from+'px';
						var input_type = rangesliderSpacing_class.attr('input_type');
						var block_unique_id = rangesliderSpacing_class.attr('unique_id');
						var block_type = rangesliderSpacing_class.attr('block_type');
						var css_attribute = rangesliderSpacing_class.attr('css_attribute');
						
						$('.input_spacing').html(input_value);
						
						applyRange(input_value,input_type,block_unique_id,block_type,css_attribute);
					}
		  });
		  
		  
		  $('.rangesliderSize').ionRangeSlider({
					min: 1,
					max: 4,
					postfix: ' px',
					onChange: function (data) {
						
						var rangeslider1_class = $('.rangesliderSize');
				
						var input_value = data.from+'px';
						var input_type = rangeslider1_class.attr('input_type');
						var block_unique_id = rangeslider1_class.attr('unique_id');
						var block_type = rangeslider1_class.attr('block_type');
						var css_attribute = rangeslider1_class.attr('css_attribute');
						
						$('.input_size').html(input_value);
						
						applyRange(input_value,input_type,block_unique_id,block_type,css_attribute);
					}
		  });
		  
		  function applyRange(input_value,input_type,block_unique_id,block_type,css_attribute){
			//console.log(input_value+'==>'+input_type+'==>'+block_unique_id+'==>'+block_type+'===>'+css_attribute);
			if(input_type == "spacing"){
				$('.preview_block_'+block_unique_id).css(css_attribute,input_value);
			}else if(input_type == "border_style"){
				$('.preview_block_'+block_unique_id).children('hr').css(css_attribute,input_value);
			}
			
		}
		  
		  $('body').on('click','.separator_style_type',function(){
			  var separator_style = $(this).attr('separator_style');
			  
			  $('.separator_style_type').removeClass('active');
			  $(this).addClass('active');
			  $('.separator_style_input').val(separator_style);
			  
			 var input_type = $(this).attr('input_type');
			 var block_unique_id = $(this).attr('unique_id');
			 var block_type = $(this).attr('block_type');
			 var css_attribute = $(this).attr('css_attribute');
			 
			 $('.preview_block_'+block_unique_id).children('hr').css(css_attribute,separator_style);
		  })
		  
		  
		  
	});
  

</script>