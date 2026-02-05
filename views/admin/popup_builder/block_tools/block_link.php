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

<div class="modal-content block_section block_link_section">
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
								<h6 class="input_label">Text</h6>
							</div>
							<div class="col-sm-12 float-left">
								<input type="text" name="block_data[<?php echo $unique_id; ?>][text]" value="<?php echo (isset($block_data['text']) && !empty($block_data['text']))  ? $block_data['text'] : 'Link'; ?>" class="input_type_text" unique_id="<?php echo $unique_id; ?>" input_type="link_text" block_type="<?php echo $block_type; ?>">
							</div>
						</div>
					</div>
					
					<div class="col-sm-12 heading_blocks">
						<div class="row">
							<h6 class="heading">Click Action</h6>
						</div>
					</div>
					
					<div class="col-sm-12 box_nospace">
						<div class="row normal_boxes">
							<div class="col-sm-12 float-left">
								<h6 class="input_label">Url</h6>
							</div>
							<div class="col-sm-12 float-left">
								<input type="text" class="input_type_text" name="block_data[<?php echo $unique_id; ?>][link]" value="<?php echo (isset($block_data['link']) && !empty($block_data['link']))  ? $block_data['link'] : ''; ?>" placeholder="Link..." unique_id="<?php echo $unique_id; ?>" input_type="link_url" block_type="<?php echo $block_type; ?>" css_attribute="href">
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
									<a href="javascript:void(0)" id="unpub_<?php echo $unique_id; ?>" block_unique_id="<?php echo $unique_id; ?>" class="ajax_toogle_btn" btn_type="open_in_new_tab" is_new="0" unique_id="<?php echo $unique_id; ?>" input_type="link_target" block_type="<?php echo $block_type; ?>" css_attribute="target">
										<div class="az-toggle az-toggle-success  toogle_btn <?php echo (isset($block_data['open_in_new_tab']) && $block_data['open_in_new_tab'] == 1)  ? 'on' : ''; ?>" publish_type="<?php echo (isset($block_data['open_in_new_tab']) && !empty($block_data['open_in_new_tab']))  ? $block_data['open_in_new_tab'] : 0; ?>"><span></span>
										
											<input type="hidden" name="block_data[<?php echo $unique_id; ?>][open_in_new_tab]" value="<?php echo (isset($block_data['open_in_new_tab']) && !empty($block_data['open_in_new_tab']))  ? $block_data['open_in_new_tab'] : 0; ?>" class="open_in_new_tab_<?php echo $unique_id; ?>" />
										</div>
									</a>
								</div>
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
										<input type="text" class="coloris text_color input_type_text" name="block_data[<?php echo $unique_id; ?>][color]" value="<?php echo (isset($block_data['color']) && !empty($block_data['color']))  ? $block_data['color'] : '#ee2f36'; ?>" unique_id="<?php echo $unique_id; ?>" input_type="text_link_color" block_type="<?php echo $block_type; ?>" css_attribute="color">
									 </div>
								</div>
							</div>
						</div>
					</div>
					
						
				<div class="col-sm-12  box_nospace">
					<div class="row normal_boxes">
						<div class="col-sm-5 float-left">
							<div class="label">Size</div>
						</div>
						<div class="col-sm-7 float-left ">
							<div class="value">
								 <div class="font_size_box">
									<a href="javascript:void(0)" class="font_size_btn heading_font_size_bold input_type_btn <?php echo (isset($block_data['is_font_bold']) && !empty($block_data['is_font_bold']))  ? 'active' : ''; ?>" is_font_bold="<?php echo (isset($block_data['is_font_bold']) && !empty($block_data['is_font_bold']))  ? $block_data['is_font_bold'] : 0; ?>"   unique_id="<?php echo $unique_id; ?>" input_type="text_bold" block_type="<?php echo $block_type; ?>"><i class="fa fa-bold" aria-hidden="true"></i></a>
									<input type="hidden" class="heading_is_font_bold" name="block_data[<?php echo $unique_id; ?>][is_font_bold]" value="<?php echo (isset($block_data['is_font_bold']) && !empty($block_data['is_font_bold']))  ? $block_data['is_font_bold'] : 0; ?>">
								</div>
								 <div class="font_size_box">
									<a href="javascript:void(0)" class="font_size_btn heading_font_size_italic input_type_btn <?php echo (isset($block_data['is_font_italic']) && !empty($block_data['is_font_italic']))  ? 'active' : ''; ?>" is_font_italic="<?php echo (isset($block_data['is_font_italic']) && !empty($block_data['is_font_italic']))  ? $block_data['is_font_italic'] : 0; ?>"  unique_id="<?php echo $unique_id; ?>" input_type="text_italic" block_type="<?php echo $block_type; ?>"><i class="fa fa-italic" aria-hidden="true"></i></a>
									<input type="hidden" class="heading_is_font_italic" name="block_data[<?php echo $unique_id; ?>][is_font_italic]" value="<?php echo (isset($block_data['is_font_italic']) && !empty($block_data['is_font_italic']))  ? $block_data['is_font_italic'] : 0; ?>">
								</div>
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
					<div class="col-sm-12 box_nospace font_family_box">
						<div class="row normal_boxes">
							<div class="col-sm-4 float-left margin_auto">
								<div class="label">Font</div>
							</div>
							<div class="col-sm-8 float-left nopadding">
								<div class="value font_picker_box">
									<input id="google_font_picker" name="block_data[<?php echo $unique_id; ?>][font_family]"  type="text" value="<?php echo (isset($block_data['font_family']) && !empty($block_data['font_family']))  ? $block_data['font_family'] : ''; ?>"   unique_id="<?php echo $unique_id; ?>" input_type="text_color" block_type="<?php echo $block_type; ?>">
								
								</div>
							</div>
						</div>
					</div>
				<p class="notes">Note: Default website font for text is <b>'Helvetica Neue'</b></p>	
				<div class="col-sm-12 hide_on_mobile_input">
					<div class="row normal_boxes">
						<div class="col-sm-6 float-left">
							<div class="label">Mobile Font Size</div>
						</div>
						<div class="col-sm-6 float-left nopadding">
							<div class="value">
								
								<div class="size_box">
								<input class="mobile-chosen-value" type="text" name="block_data[<?php echo $unique_id; ?>][mobile_font_size]"  value="<?php echo (isset($block_data['mobile_font_size']) && !empty($block_data['mobile_font_size']))  ? $block_data['mobile_font_size'] : '16px'; ?>" placeholder="">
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
		
		
		
	/*	$('body').on('click','.heading_font_size_bold',function(){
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