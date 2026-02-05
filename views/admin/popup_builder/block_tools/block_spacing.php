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

<div class="modal-content block_section block_sapcing_section">
		<div class="row ">
		
			<div class="col-sm-12 float-left popup_header ">
				
				<!--<div class="col-sm-4 float-left">
					<a class="popup_model_close">Cancel</a>
				</div>-->
				<div class="col-sm-8 float-left">
					<p>Spacing</p>
				</div>
				<div class="col-sm-4 float-right">
					<a class="save_block_data" form_action="<?php echo $form_request_type; ?>" block_unique_id="<?php echo $unique_id; ?>" is_duplicate="<?php echo $is_duplicate ?>" block_side_type="<?php echo isset($block_side_type) ? $block_side_type : 'left'; ?>">Done</a>
				</div>
			</div>
		<form action="javascript:void(0)" class="block_form_data" method="POST">	
			<div class="col-sm-12 float-left block_type_form_box">
					<div class="col-sm-12 rangeslider_box">
						<div class="row normal_boxes">
							<div class="col-sm-12 float-left heading_box">
								<?php $default_size_value = 40; ?>	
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
										<input type="text" class="rangeslider1" name="block_data[<?php echo $unique_id; ?>][size]"  value="<?php echo (isset($block_data['size']))  ? $block_data['size'] : $default_size_value; ?>" data-extra-classes="irs-outline"    unique_id="<?php echo $unique_id; ?>" input_type="size" block_type="<?php echo $block_type; ?>" css_attribute="padding">
									</div>
								</div>
							</div>
						</div>
					</div>
					
				<div class="col-sm-12 rangeslider_box hide_on_mobile_input">
						<div class="row normal_boxes">
							<div class="col-sm-12 float-left heading_box">
								<?php $default_size_value = 40; ?>	
								<div class="col-sm-6 float-left nopadding">
									<h6 class="input_label">Size on Mobile</h6>
								</div>
								<div class="col-sm-6 float-left text-right nopadding">
									<h6 class="input_label input_size_on_mobile"><?php echo (isset($block_data['size_on_mobile']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['size_on_mobile']) : $this->popup_builder_model->addPrefixWithRangeValue($default_size_value); ?></h6>
								</div>
							</div>
							<div class="col-sm-12 float-left">
								<div class="row row-sm">
									<div class="col-lg-12">
										<input type="text" class="rangeslider2" name="block_data[<?php echo $unique_id; ?>][size_on_mobile]"  value="<?php echo (isset($block_data['size_on_mobile']))  ? $block_data['size_on_mobile'] : $default_size_value; ?>" data-extra-classes="irs-outline">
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
            max: 200,
			postfix: ' px',
			
			onChange: function (data) {
				var rangeslider1_class = $('.rangeslider1');
				
				var input_value = data.from+'px';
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
            max: 200,
			postfix: ' px',
			
			onChange: function (data) {
				
				$('.input_size_on_mobile').html(data.from+'px');
			}
  });
  
	function applyRange(input_value,input_type,block_unique_id,block_type,css_attribute){
		//console.log(input_value+'==>'+input_type+'==>'+block_unique_id+'==>'+block_type+'===>'+css_attribute);
		
		$('.preview_block_'+block_unique_id).css(css_attribute,input_value);
	}
</script>