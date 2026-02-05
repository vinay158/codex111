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

<div class="modal-content block_section block_heading_section">
		<div class="row ">
		
			<div class="col-sm-12 float-left popup_header ">
				
				<!--<div class="col-sm-4 float-left">
					<a class="popup_model_close">Cancel</a>
				</div>-->
				<div class="col-sm-8 float-left">
					<p>Heading</p>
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
								<h6 class="input_label">Text</h6>
							</div>
							<div class="col-sm-12 float-left">
								<input type="text" name="block_data[<?php echo $unique_id; ?>][title]" value="<?php echo (isset($block_data['title']) && !empty($block_data['title']))  ? $block_data['title'] : 'Sample Title'; ?>" class="input_type_text" unique_id="<?php echo $unique_id; ?>" input_type="title" block_type="<?php echo $block_type; ?>">
							</div>
						</div>
					</div>
					
					<div class="col-sm-12 heading_blocks">
						<div class="row">
							<h6 class="heading">Appearance</h6>
						</div>
					</div>
					
					<div class="col-sm-12 box_nospace">
						<div class="row normal_boxes">
							<div class="col-sm-6 float-left">
								<div class="label">Color</div>
							</div>
							<div class="col-sm-6 float-left">
								<div class="value">
									<div class="colorpicker_box">
										<input type="text" class="coloris text_color input_type_text" name="block_data[<?php echo $unique_id; ?>][color]" value="<?php echo (isset($block_data['color']) && !empty($block_data['color']))  ? $block_data['color'] : '#000'; ?>"  unique_id="<?php echo $unique_id; ?>" input_type="text_color" block_type="<?php echo $block_type; ?>">
									 </div>
								</div>
							</div>
						</div>
					</div>
					
						
				<div class="col-sm-12 box_nospace">
					<div class="row normal_boxes">
						<div class="col-sm-5 float-left">
							<div class="label">Size</div>
						</div>
						<div class="col-sm-7 float-left">
							<div class="value">
								 <div class="font_size_box">
									<a href="javascript:void(0)" class="font_size_btn heading_font_size_bold input_type_btn <?php echo ((isset($block_data['is_font_bold']) && !empty($block_data['is_font_bold'])) || !isset($block_data['is_font_bold']))  ? 'active' : ''; ?>" is_font_bold="<?php echo ((isset($block_data['is_font_bold']) && !empty($block_data['is_font_bold'])) || !isset($block_data['is_font_bold']))  ? 1 : 0; ?>"  unique_id="<?php echo $unique_id; ?>" input_type="text_bold" block_type="<?php echo $block_type; ?>"><i class="fa fa-bold" aria-hidden="true"></i></a>
									<input type="hidden" class="heading_is_font_bold" name="block_data[<?php echo $unique_id; ?>][is_font_bold]" value="<?php echo ((isset($block_data['is_font_bold']) && !empty($block_data['is_font_bold'])) || !isset($block_data['is_font_bold']))  ? 1 : 0; ?>">
								</div>
								 <div class="font_size_box">
									<a href="javascript:void(0)" class="font_size_btn heading_font_size_italic input_type_btn <?php echo (isset($block_data['is_font_italic']) && !empty($block_data['is_font_italic']))  ? 'active' : ''; ?>" is_font_italic="<?php echo (isset($block_data['is_font_italic']) && !empty($block_data['is_font_italic']))  ? $block_data['is_font_italic'] : 0; ?>"  unique_id="<?php echo $unique_id; ?>" input_type="text_italic" block_type="<?php echo $block_type; ?>"><i class="fa fa-italic" aria-hidden="true"></i></a>
									<input type="hidden" class="heading_is_font_italic" name="block_data[<?php echo $unique_id; ?>][is_font_italic]" value="<?php echo (isset($block_data['is_font_italic']) && !empty($block_data['is_font_italic']))  ? $block_data['is_font_italic'] : 0; ?>">
								</div>
								<div class="size_box">
								<input class="chosen-value" type="text" name="block_data[<?php echo $unique_id; ?>][font_size]"  value="<?php echo (isset($block_data['font_size']) && !empty($block_data['font_size']))  ? $block_data['font_size'] : '32px'; ?>" placeholder=""  unique_id="<?php echo $unique_id; ?>" input_type="desktop_font_size" block_type="<?php echo $block_type; ?>" css_attribute="font-size">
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
					<div class="col-sm-12 box_nospace font_family_box">
						<div class="row normal_boxes">
							<div class="col-sm-4 float-left margin_auto">
								<div class="label">Font</div>
							</div>
							<div class="col-sm-8 float-left nopadding">
								<div class="value font_picker_box">
									<input id="google_font_picker" name="block_data[<?php echo $unique_id; ?>][font_family]"  type="text" value="<?php echo (isset($block_data['font_family']) && !empty($block_data['font_family']))  ? $block_data['font_family'] : ''; ?>"  unique_id="<?php echo $unique_id; ?>" input_type="text_color" block_type="<?php echo $block_type; ?>">
								
								</div>
							</div>
						</div>
					</div>
					<p class="notes">Note: Default website font for heading is <b>'Trade Gothic'</b></p>
					
				<div class="col-sm-12 rangeslider_box box_nospace">
					<div class="row normal_boxes">
						<div class="col-sm-12 float-left heading_box">
							<?php $default_letter_spacing_value = 0; ?>	
							<div class="col-sm-6 float-left nopadding">
								<h6 class="input_label">Letter Spacing</h6>
							</div>
							<div class="col-sm-6 float-left text-right nopadding">
								<h6 class="input_label input_letter-spacing"><?php echo (isset($block_data['letter_spacing']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['letter_spacing']) : $this->popup_builder_model->addPrefixWithRangeValue($default_letter_spacing_value); ?></h6>
							</div>
						</div>
						<div class="col-sm-12 float-left">
							<div class="row row-sm">
								<div class="col-lg-12">
									<input type="text" class="rangesliderLetterSpacing" name="block_data[<?php echo $unique_id; ?>][letter_spacing]"  value="<?php echo (isset($block_data['letter_spacing']))  ? $block_data['letter_spacing'] : $default_letter_spacing_value; ?>" data-extra-classes="irs-outline"  unique_id="<?php echo $unique_id; ?>" input_type="letter-spacing" block_type="<?php echo $block_type; ?>" css_attribute="letter-spacing">
								</div>
							</div>
						</div>
					</div>
				</div>
				
					
				<div class="col-sm-12 rangeslider_box box_nospace">
					<div class="row normal_boxes">
						<div class="col-sm-12 float-left heading_box">
							<?php $default_word_spacing_value = 0; ?>	
							<div class="col-sm-6 float-left nopadding">
								<h6 class="input_label">Word Spacing</h6>
							</div>
							<div class="col-sm-6 float-left text-right nopadding">
								<h6 class="input_label input_word-spacing"><?php echo (isset($block_data['word_spacing']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['word_spacing']) : $this->popup_builder_model->addPrefixWithRangeValue($default_word_spacing_value); ?></h6>
							</div>
						</div>
						<div class="col-sm-12 float-left">
							<div class="row row-sm">
								<div class="col-lg-12">
									<input type="text" class="rangesliderWordSpacing" name="block_data[<?php echo $unique_id; ?>][word_spacing]"  value="<?php echo (isset($block_data['word_spacing']))  ? $block_data['word_spacing'] : $default_word_spacing_value; ?>" data-extra-classes="irs-outline"  unique_id="<?php echo $unique_id; ?>" input_type="word-spacing" block_type="<?php echo $block_type; ?>" css_attribute="word-spacing">
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-sm-12 rangeslider_box box_nospace">
					<div class="row normal_boxes">
						<div class="col-sm-12 float-left heading_box">
							<?php $default_line_height_value = 1; ?>	
							<div class="col-sm-6 float-left nopadding">
								<h6 class="input_label">Line Height</h6>
							</div>
							<div class="col-sm-6 float-left text-right nopadding">
								<h6 class="input_label input_line-height"><?php echo (isset($block_data['line_height']))  ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['line_height']) : $this->popup_builder_model->addPrefixWithRangeValue($default_line_height_value); ?></h6>
							</div>
						</div>
						<div class="col-sm-12 float-left">
							<div class="row row-sm">
								<div class="col-lg-12">
									<input type="text" class="rangesliderLineHeight" name="block_data[<?php echo $unique_id; ?>][line_height]"  value="<?php echo (isset($block_data['line_height']))  ? $block_data['line_height'] : $default_line_height_value; ?>" data-extra-classes="irs-outline"  unique_id="<?php echo $unique_id; ?>" input_type="line-height" block_type="<?php echo $block_type; ?>" css_attribute="line-height">
								</div>
							</div>
						</div>
					</div>
				</div>
				
				
				<div class="extra_padding_box hide_on_mobile_input"></div>	
				<div class="col-sm-12 hide_on_mobile_input">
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
				</div>
				
			</div>
			
			<input type="hidden" class="layout_block_unique_id" name="block_unique_id" value="<?php echo $unique_id; ?>">
			<input type="hidden" name="block_type" value="<?php echo $block_type ?>">
			<input type="hidden" name="form_request_type" value="<?php echo $form_request_type ?>">
			<input type="hidden" name="is_duplicate" value="<?php echo $is_duplicate ?>">
			<input type="hidden" name="is_hidden_block" value="<?php echo isset($is_hidden_block) ? $is_hidden_block : 0 ?>">
			<input type="hidden" name="layout_template_type" value="<?php echo isset($layout_template_type) ? $layout_template_type : '' ?>">
			<input type="hidden" name="block_side_type" value="<?php echo isset($block_side_type) ? $block_side_type : 'left'; ?>">
		</form>	
		</div>
	</div>
	


<script type="text/javascript">

    /** Default configuration **/

    Coloris({
      el: '.coloris',
      swatches: [
        <?php echo (!empty($colors)) ?  "'" . implode("', '", $colors) . "'" : '#FFFFFF'; ?>
      ]
    });

    /** Instances **/
    Coloris.setInstance('.text_color', { theme: 'polaroid' });
	
	
	$(document).ready(function(){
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
			console.log('is_font_italic===>'+is_font_italic);
			
			if(is_font_italic == 0){
				$(this).parent().find('.heading_is_font_italic').val(1);
				//$('.heading_is_font_italic').val(1);
				$(this).attr('is_font_italic',1);
				$(this).addClass('active');
			}else{
				//$('.heading_is_font_italic').val(0);
				$(this).parent().find('.heading_is_font_italic').val(0);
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
			$('.preview_block_'+block_unique_id).css(css_attribute,item.textContent);
			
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
		
		const mobile_inputField = document.querySelector('.mobile-chosen-value');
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
		
		
		

	})
	
    </script>

<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets_admin/popup_builder/google-font-picker/jquery.fontselect.css?v=<?php echo time(); ?>">
<script src="<?php echo base_url(); ?>assets_admin/popup_builder/google-font-picker/jquery.fontselect.js?v=<?php echo time(); ?>"></script>	
<script>
	$('#google_font_picker')
	.fontselect()
	.on('change', function() {
		
		//var input_value = $(this).val();
		var input_type = $(this).attr('input_type');
		var block_unique_id = $(this).attr('unique_id');
		var block_type = $(this).attr('block_type');
		
		applyFont(this.value,input_type,block_unique_id,block_type);
	});
	
	//$('#google_font_picker').val('Trade+Gothic').change();
	var selected_font = '<?php echo (isset($block_data['font_family']) && !empty($block_data['font_family']))  ? $block_data['font_family'] : 'Trade+Gothic'; ?>';
	$('#google_font_picker').val(selected_font).change();
	
	function applyFont(font,input_type,block_unique_id,block_type) {
		
		//console.log(font+'==>'+input_type+'==>'+block_unique_id+'==>'+block_type);
		
		console.log('You selected font: ' + font);

		// Replace + signs with spaces for css
		font = font.replace(/\+/g, ' ');
		// Split font into family and weight
		font = font.split(':');
		var fontFamily = font[0];
		
		$('.preview_block_'+block_unique_id).css('font-family',fontFamily);
	}

</script>


<link href="<?php echo base_url(); ?>assets_admin/lib/ion-rangeslider/css/ion.rangeSlider.css" rel="stylesheet">
<link href="<?php echo base_url(); ?>assets_admin/lib/ion-rangeslider/css/ion.rangeSlider.skinFlat.css" rel="stylesheet">	
<script src="<?php echo base_url(); ?>assets_admin/lib/ion-rangeslider/js/ion.rangeSlider.min.js"></script>

<script>
	$(document).ready(function(){
		
		$('.rangesliderLetterSpacing').ionRangeSlider({
					min: 0,
					max: 20,
					postfix: ' px',
					
					/*force_edges: true,     // force UI in the box
					hide_min_max: true,    // show/hide MIN and MAX labels
					hide_from_to: true,    // show/hide FROM and TO labels
					*/
					onChange: function (data) {
						
						
						var rangesliderSpacing_class = $('.rangesliderLetterSpacing');
				
						var input_value = data.from+'px';
						var input_type = rangesliderSpacing_class.attr('input_type');
						var block_unique_id = rangesliderSpacing_class.attr('unique_id');
						var block_type = rangesliderSpacing_class.attr('block_type');
						var css_attribute = rangesliderSpacing_class.attr('css_attribute');
						
						$('.input_'+css_attribute).html(input_value);
						
						applyRange(input_value,input_type,block_unique_id,block_type,css_attribute);
					}
		  });
		  
		  
		$('.rangesliderWordSpacing').ionRangeSlider({
					min: 0,
					max: 20,
					postfix: ' px',
					
					/*force_edges: true,     // force UI in the box
					hide_min_max: true,    // show/hide MIN and MAX labels
					hide_from_to: true,    // show/hide FROM and TO labels
					*/
					onChange: function (data) {
						
						
						var rangesliderSpacing_class = $('.rangesliderWordSpacing');
				
						var input_value = data.from+'px';
						var input_type = rangesliderSpacing_class.attr('input_type');
						var block_unique_id = rangesliderSpacing_class.attr('unique_id');
						var block_type = rangesliderSpacing_class.attr('block_type');
						var css_attribute = rangesliderSpacing_class.attr('css_attribute');
						
						$('.input_'+css_attribute).html(input_value);
						
						applyRange(input_value,input_type,block_unique_id,block_type,css_attribute);
					}
		  });
		  
		    
		$('.rangesliderLineHeight').ionRangeSlider({
					min: 1,
					max: 3,
					step: 0.1,
					postfix: '',
					
					/*force_edges: true,     // force UI in the box
					hide_min_max: true,    // show/hide MIN and MAX labels
					hide_from_to: true,    // show/hide FROM and TO labels
					*/
					onChange: function (data) {
						
						
						var rangesliderSpacing_class = $('.rangesliderLineHeight');
				
						var input_value = data.from;
						var input_type = rangesliderSpacing_class.attr('input_type');
						var block_unique_id = rangesliderSpacing_class.attr('unique_id');
						var block_type = rangesliderSpacing_class.attr('block_type');
						var css_attribute = rangesliderSpacing_class.attr('css_attribute');
						
						$('.input_'+css_attribute).html(input_value);
						
						applyRange(input_value,input_type,block_unique_id,block_type,css_attribute);
					}
		  });
		  
		  
		   function applyRange(input_value,input_type,block_unique_id,block_type,css_attribute){
			   //console.log(input_value+'===>'+input_type+'===>'+block_unique_id+'===>'+block_type+'===>'+css_attribute);
				if(input_type == "letter-spacing" || input_type == "word-spacing"){
					$('.preview_block_'+block_unique_id).css(css_attribute,input_value);
				}else if(input_type == "line-height"){
					$('.preview_block_'+block_unique_id).css(css_attribute,input_value);
				}
				
			}
	})
</script>