<?php
	$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
	$is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>

<form method="post" id="popup_layout_form" enctype="multipart/form-data">
	<div class="left_main_block">
	
	<div class="add_edit_form_section_block" style="display:<?php echo ($is_setting_page == 0) ? 'block' : 'none'; ?>">
		<div class="col-sm-12 ">
			<div class="row normal_boxes">
				<div class="col-sm-12 float-left">
					<h6 class="input_label">Title</h6>
				</div>
				<div class="col-sm-12 float-left">
					<input type="text" name="layout_title" value="<?php echo (isset($layout_detail->title) && !empty($layout_detail->title)) ? $layout_detail->title : 'New Pop Up'; ?>">
				</div>
			</div>
		</div>
		
		<div class="col-sm-12 layout_setting_section">
			<div class="col-sm-6 float-left" style="padding: 5px;">
				<a href="javascript:void(0)" id="layout_design_btn" class="layout_design_and_setting_btn active" btn_type="layout_design"><p><!--<i class="fa fa-cog" aria-hidden="true"></i> -->Pop Up Design</p></a>
			</div>
			<div class="col-sm-6  float-left"  style="padding: 5px;">
				<a href="javascript:void(0)" id="layout_setting_btn"  class="layout_design_and_setting_btn"  btn_type="layout_settings"><p><!--<i class="fa fa-cog" aria-hidden="true"></i>--> Pop Up Settings</p></a>
			</div>
		</div>
		
		
		<div class="setting_form_section_block " style="display:none; clear:both">
		
		<div class="col-sm-12 heading_blocks">
			<div class="row">
				<h6 class="heading">Customize</h6>
			</div>
		</div>
		
		<div class="col-sm-12 corner_radius_box button_size_type_box box_nospace">
			<div class="row normal_boxes">
				<div class="col-sm-7 float-left">
					<div class="label">Alignment</div>
				</div>
				<div class="col-sm-5 float-left nopadding">
					<div class="value">
						 <div class="font_size_box first_box">
							<a href="javascript:void(0)" class="font_size_btn layout_text_alignment  <?php echo (isset($layout_detail->layout_text_alignment) && $layout_detail->layout_text_alignment == "left")  ? 'active' : ''; ?>" layout_text_alignment="left"><span class="text"><i class="fa-solid fa-align-left"></i></span></a>
						</div>
						
						<div class="font_size_box ">
							<a href="javascript:void(0)" class="font_size_btn layout_text_alignment  <?php echo ((isset($layout_detail->layout_text_alignment) && $layout_detail->layout_text_alignment == "center") || !isset($layout_detail->layout_text_alignment))  ? 'active' : ''; ?>" layout_text_alignment="center"><span class="text"><i class="fa-solid fa-align-center"></i></span></a>
							
						</div>
						
						<div class="font_size_box last_box">
							<a href="javascript:void(0)" class="font_size_btn layout_text_alignment  <?php echo (isset($layout_detail->layout_text_alignment) && $layout_detail->layout_text_alignment == "right")  ? 'active' : ''; ?>" layout_text_alignment="right"><span class="text"><i class="fa-solid fa-align-right"></i></span></a>
							
						</div>
						
						
						<input type="hidden" class="layout_text_alignment_input" name="layout_text_alignment" value="<?php echo (isset($layout_detail->layout_text_alignment) && !empty($layout_detail->layout_text_alignment))  ? $layout_detail->layout_text_alignment : 'center'; ?>">
					</div>
				</div>
			</div>
		</div>	
				
		<div class="col-sm-12 rangeslider_box box_nospace" >
			<div class="row normal_boxes">
				<div class="col-sm-12 float-left heading_box">
					<?php $default_layout_width = 628; ?>	
					<div class="col-sm-9 float-left nopadding">
						<h6 class="input_label">Width </h6>
					</div>
					<div class="col-sm-3 float-left text-right nopadding">
						<h6 class="input_label input_layout_width"><?php echo (isset($layout_detail->layout_width))  ? $this->popup_builder_model->addPrefixWithRangeValue($layout_detail->layout_width) : $this->popup_builder_model->addPrefixWithRangeValue($default_layout_width); ?></h6>
					</div>
				</div>
				
				
				<div class="col-sm-12 float-left">
					<div class="row row-sm">
						<div class="col-lg-12">
							<input type="text" class="range_slider_layout_width" name="layout_width"  value="<?php echo (isset($layout_detail->layout_width))  ? $layout_detail->layout_width : $default_layout_width; ?>" data-extra-classes="irs-outline"  input_type="layout_width" css_attribute="width">
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="col-sm-12 rangeslider_box box_nospace" >
			<div class="row normal_boxes">
				<div class="col-sm-12 float-left heading_box">
					<?php $default_layout_padding = 40; ?>	
					<div class="col-sm-9 float-left nopadding">
						<h6 class="input_label">Padding</h6>
					</div>
					<div class="col-sm-3 float-left text-right nopadding">
						<h6 class="input_label input_layout_padding"><?php echo (isset($layout_detail->layout_padding) && !empty($layout_detail->layout_padding))  ? $this->popup_builder_model->addPrefixWithRangeValue($layout_detail->layout_padding) : $this->popup_builder_model->addPrefixWithRangeValue($default_layout_padding); ?></h6>
					</div>
				</div>
				
				
				<div class="col-sm-12 float-left">
					<div class="row row-sm">
						<div class="col-lg-12">
							<input type="text" class="range_slider_layout_padding" name="layout_padding"  value="<?php echo (isset($layout_detail->layout_padding))  ? $layout_detail->layout_padding : $default_layout_padding; ?>" data-extra-classes="irs-outline" input_type="layout_padding" css_attribute="padding">
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="col-sm-12 rangeslider_box box_nospace hide_on_mobile_input" >
			<div class="row normal_boxes">
				<div class="col-sm-12 float-left heading_box">
					<?php $default_layout_mobile_padding = 40; ?>	
					<div class="col-sm-9 float-left nopadding">
						<h6 class="input_label">Padding On Mobile</h6>
					</div>
					<div class="col-sm-3 float-left text-right nopadding">
						<h6 class="input_label input_layout_mobile_padding"><?php echo (isset($layout_detail->layout_mobile_padding))  ? $this->popup_builder_model->addPrefixWithRangeValue($layout_detail->layout_mobile_padding) : $this->popup_builder_model->addPrefixWithRangeValue($default_layout_mobile_padding); ?></h6>
					</div>
				</div>
				
				
				<div class="col-sm-12 float-left">
					<div class="row row-sm">
						<div class="col-lg-12">
							<input type="text" class="range_slider_layout_mobile_padding" name="layout_mobile_padding"  value="<?php echo (isset($layout_detail->layout_mobile_padding))  ? $layout_detail->layout_mobile_padding : $default_layout_mobile_padding; ?>" data-extra-classes="irs-outline" input_type="layout_mobile_padding" css_attribute="padding">
						</div>
					</div>
				</div>
			</div>
		</div>	
		
		
		<div class="col-sm-12 rangeslider_box box_nospace" >
			<div class="row normal_boxes">
				<div class="col-sm-12 float-left heading_box">
					<?php $default_layout_spacing = 10; ?>	
					<div class="col-sm-9 float-left nopadding">
						<h6 class="input_label">Spacing</h6>
					</div>
					<div class="col-sm-3 float-left text-right nopadding">
						<h6 class="input_label input_layout_spacing"><?php echo (isset($layout_detail->layout_spacing))  ? $this->popup_builder_model->addPrefixWithRangeValue($layout_detail->layout_spacing) : $this->popup_builder_model->addPrefixWithRangeValue($default_layout_spacing); ?></h6>
					</div>
				</div>
				
				
				<div class="col-sm-12 float-left">
					<div class="row row-sm">
						<div class="col-lg-12">
							<input type="text" class="range_slider_layout_spacing" name="layout_spacing"  value="<?php echo (isset($layout_detail->layout_spacing))  ? $layout_detail->layout_spacing : $default_layout_spacing; ?>" data-extra-classes="irs-outline"  input_type="layout_spacing" css_attribute="margin">
						</div>
					</div>
				</div>
			</div>
		</div>
		
		
		<div class="col-sm-12 rangeslider_box box_nospace" >
			<div class="row normal_boxes">
				<div class="col-sm-12 float-left heading_box">
					<?php $default_layout_window_spacing = 10; ?>	
					<div class="col-sm-9 float-left nopadding">
						<h6 class="input_label">Bottom to window</h6>
					</div>
					<div class="col-sm-3 float-left text-right nopadding">
						<h6 class="input_label input_layout_window_spacing"><?php echo (isset($layout_detail->layout_window_spacing))  ? $this->popup_builder_model->addPrefixWithRangeValue($layout_detail->layout_window_spacing,'%') : $this->popup_builder_model->addPrefixWithRangeValue($default_layout_window_spacing,'%'); ?></h6>
					</div>
				</div>
				
				
				<div class="col-sm-12 float-left">
					<div class="row row-sm">
						<div class="col-lg-12">
							<input type="text" class="range_slider_layout_window_spacing" name="layout_window_spacing"  value="<?php echo (isset($layout_detail->layout_window_spacing))  ? $layout_detail->layout_window_spacing : $default_layout_window_spacing; ?>" data-extra-classes="irs-outline"  input_type="layout_window_spacing" css_attribute="top">
						</div>
					</div>
				</div>
			</div>
		</div>
		
		
		<div class="col-sm-12 rangeslider_box box_nospace" >
			<div class="row normal_boxes">
				<div class="col-sm-12 float-left heading_box">
					<?php $default_layout_border_radius = 0; ?>	
					<div class="col-sm-9 float-left nopadding">
						<h6 class="input_label">Border Radius</h6>
					</div>
					<div class="col-sm-3 float-left text-right nopadding">
						<h6 class="input_label input_layout_border_radius"><?php echo (isset($layout_detail->layout_border_radius))  ? $this->popup_builder_model->addPrefixWithRangeValue($layout_detail->layout_border_radius) : $this->popup_builder_model->addPrefixWithRangeValue($default_layout_border_radius); ?></h6>
					</div>
				</div>
				
				
				<div class="col-sm-12 float-left">
					<div class="row row-sm">
						<div class="col-lg-12">
							<input type="text" class="range_slider_layout_border_radius" name="layout_border_radius"  value="<?php echo (isset($layout_detail->layout_border_radius))  ? $layout_detail->layout_border_radius : $default_layout_border_radius; ?>" data-extra-classes="irs-outline"  input_type="layout_border_radius" css_attribute="border-radius">
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="col-sm-12 rangeslider_box box_nospace hide_on_mobile_input" >
			<div class="row normal_boxes">
				<div class="col-sm-12 float-left heading_box">
					<?php $default_layout_mobile_spacing = 20; ?>	
					<div class="col-sm-9 float-left nopadding">
						<h6 class="input_label">Spacing On Mobile</h6>
					</div>
					<div class="col-sm-3 float-left text-right nopadding">
						<h6 class="input_label input_layout_mobile_spacing"><?php echo (isset($layout_detail->layout_mobile_spacing))  ? $this->popup_builder_model->addPrefixWithRangeValue($layout_detail->layout_mobile_spacing) : $this->popup_builder_model->addPrefixWithRangeValue($default_layout_mobile_spacing); ?></h6>
					</div>
				</div>
				
				
				<div class="col-sm-12 float-left">
					<div class="row row-sm">
						<div class="col-lg-12">
							<input type="text" class="range_slider_layout_mobile_spacing" name="layout_mobile_spacing"  value="<?php echo (isset($layout_detail->layout_mobile_spacing))  ? $layout_detail->layout_mobile_spacing : $default_layout_mobile_spacing; ?>" data-extra-classes="irs-outline"  input_type="layout_mobile_spacing" css_attribute="spacing">
						</div>
					</div>
				</div>
			</div>
		</div>	
			
			
		
		<div class="col-sm-12 heading_blocks">
			<div class="row">
				<h6 class="heading">Display settings</h6>
			</div>
		</div>
			<div class="col-sm-12 ">
			<div class="row normal_boxes">
				<div class="col-sm-4 float-left margin_auto">
					<h6 class="input_label">Frequency</h6>
				</div>
				<div class="col-sm-8 float-left">
					<!--<input type="text" name="layout_title" value="<?php echo (isset($layout_detail->title) && !empty($layout_detail->title)) ? $layout_detail->title : 'New Layout'; ?>">--->
					
					<?php $frequency_arr = array('show_every_time'=>'Show every time','show_once'=>'Show once'); ?>
					<select class="form-control" name="frequency">
						<?php foreach($frequency_arr as $key => $frequency){ ?>
							<option value="<?php echo $key; ?>" <?php echo (isset($layout_detail->frequency) && $layout_detail->frequency == $key)  ? 'selected=selected' : ""; ?>><?php echo $frequency; ?></option>
						<?php } ?>
					</select>
				</div>
			</div>
		</div>
		
		
		<div class="col-sm-12 heading_blocks">
			<div class="row">
				<h6 class="heading">Triggers</h6>
			</div>
		</div>
		
		<div class="col-sm-12 box_nospace ">
			<div class="row normal_boxes">
				<div class="col-sm-8 float-left margin_auto">
					<div class="label">On Page Load</div>
				</div>
				<div class="col-sm-4 float-left">
					<div class="value">
						<a href="javascript:void(0)" id="unpub_<?php echo $layout_id; ?>" block_unique_id="<?php echo $layout_id; ?>" class="ajax_toogle_btn" btn_type="trigger_on_page_load" is_new="0" unique_id="<?php echo $layout_id; ?>" input_type="trigger_on_page_load" block_type="" css_attribute="">
							<div class="az-toggle az-toggle-success  toogle_btn  <?php echo (isset($layout_detail->trigger_on_page_load) && $layout_detail->trigger_on_page_load == 1)  ? 'on' : ''; ?>" publish_type="<?php echo (isset($layout_detail->trigger_on_page_load) && !empty($layout_detail->trigger_on_page_load))  ? $layout_detail->trigger_on_page_load : 0; ?>"><span></span>
							
								<input type="hidden" name="trigger_on_page_load" value="<?php echo (isset($layout_detail->trigger_on_page_load) && !empty($layout_detail->trigger_on_page_load))  ? $layout_detail->trigger_on_page_load : 0; ?>" class="trigger_on_page_load_<?php echo $layout_id; ?>" />
							</div>
						</a>
					</div>
				</div>
			</div>
		</div>
		<p class="notes">Open popup once the page is loaded</p>
		
		<div class="col-sm-12 box_nospace ">
			<div class="row normal_boxes">
				<div class="col-sm-8 float-left margin_auto">
					<div class="label">Time on Page</div>
				</div>
				<div class="col-sm-4 float-left">
					<div class="value">
						<a href="javascript:void(0)" id="unpub_<?php echo $layout_id; ?>" block_unique_id="<?php echo $layout_id; ?>" class="ajax_toogle_btn" btn_type="trigger_time_on_page" is_new="0"  unique_id="<?php echo $layout_id; ?>" input_type="trigger_time_on_page" block_type="" css_attribute="">
							<div class="az-toggle az-toggle-success  toogle_btn  <?php echo (isset($layout_detail->trigger_time_on_page) && $layout_detail->trigger_time_on_page == 1)  ? 'on' : ''; ?>" publish_type="<?php echo (isset($layout_detail->trigger_time_on_page) && !empty($layout_detail->trigger_time_on_page))  ? $layout_detail->trigger_time_on_page : 0; ?>"><span></span>
							
								<input type="hidden" name="trigger_time_on_page" value="<?php echo (isset($layout_detail->trigger_time_on_page) && !empty($layout_detail->trigger_time_on_page))  ? $layout_detail->trigger_time_on_page : 0; ?>" class="trigger_time_on_page_<?php echo $layout_id; ?>" />
							</div>
						</a>
					</div>
				</div>
			</div>
		</div>
		
		
		<div class="col-sm-12 box_nospace time_on_page_duration_box" style="display:<?php echo (isset($layout_detail->trigger_time_on_page) && $layout_detail->trigger_time_on_page == 1)  ? 'block' : 'none'; ?>">
			<div class="row normal_boxes">
				<div class="col-sm-8 float-left margin_auto">
					<div class="label">Time On Page Duration</div>
				</div>
				<div class="col-sm-4 float-left">
					<div class="value">
						<input type="text" class="custom_input_field" name="time_on_page_duration" value="<?php echo (isset($layout_detail->time_on_page_duration) && !empty($layout_detail->time_on_page_duration))  ? $layout_detail->time_on_page_duration : "30sec"; ?>">
					</div>
				</div>
			</div>
		</div>
		<p class="notes">Open the popup after a user spends a specific amount of time (in seconds) on the page</p>
		
		<div class="col-sm-12 heading_blocks">
			<div class="row">
				<h6 class="heading">Display On Pages</h6>
			</div>
		</div>
		<div class="col-sm-12 ">
			<div class="row normal_boxes">
				<!--<div class="col-sm-4 float-left margin_auto">
					<h6 class="input_label">Pages</h6>
				</div>-->
				<div class="col-sm-8 float-left">
					
					<?php 
						//$pages = array('all_pages'=>'All Pages','home'=>'Home Page','specific_pages'=>'Specific Pages'); 
						$pages = array('home'=>'Home Page','specific_pages'=>'Specific Pages'); 
					?>
					<!--<select class="form-control" name="show_on_pages">
						<?php foreach($pages as $key => $page){ ?>
							<option value="<?php echo $key; ?>"  <?php echo (isset($layout_detail->frequency) && $layout_detail->frequency == $key)  ? 'selected=selected' : ""; ?>><?php echo $page; ?></option>
						<?php } ?>
					</select>-->
				
				<?php foreach($pages as $key => $page){ ?>
				
					<label class="rdiobox" >
						<input  name="show_on_pages" class="layout_show_on_pages" type="radio" value="<?php echo $key; ?>" <?php echo ((isset($layout_detail->show_on_pages) && $layout_detail->show_on_pages == $key))  ? 'checked=checked' : ""; ?> <?php echo ($already_used_on_homepage == 1 && $key == "home") ? 'disabled' : ''; ?>>
						<span><?php echo $page; ?></span>
					</label>
				<?php } ?>
				</div>
			</div>
		</div>
		<?php 
			$pagesList = $this->query_model->getMenuMainPages(0,3); 
			$pagesListing = array();
			foreach($pagesList as $pages){
				$pagesListing =  $this->query_model->getAllPagesForAddCode($pages['id'], $pages['slug']);
			}
			
			//$removePages = array('/','/trial-offer');
			if(!empty($pagesListing)){
				foreach($already_used_pages as $already_used_page){
					unset($pagesListing[$already_used_page]);
				}
			}
		?>
		<div class="col-sm-12 box_nospace specific_pages_list_box" style="display:<?php echo (isset($layout_detail->show_on_pages) && $layout_detail->show_on_pages == "specific_pages") ? 'block' : 'none'; ?>">
		
			<div class="row normal_boxes">
				<div class="col-sm-12 float-left ">
					<h6 class="input_label" style="padding-bottom: 5px;">Display popup only on these pages</h6>
				</div>
				<div class="col-sm-12 float-left margin_auto">
					<?php 
						$selected_spacific_pages = !empty($layout_detail->specific_pages_list) ? json_decode($layout_detail->specific_pages_list, true) : '';
						
					?>
					<select class="form-control pages_list_dropdown select2" multiple="multiple" name="specific_pages_list[]">
						<?php foreach($pagesListing as $key => $page){ ?>
							<option value="<?php echo $key; ?>" <?php echo (!empty($selected_spacific_pages) && in_array($key ,$selected_spacific_pages)) ? 'selected=selected' : ''; ?>><?php echo $page; ?></option>
						<?php } ?>
				  </select>
				</div>
			</div>
		</div>
		
		</div>
		
		<div class="design_form_section_block" style="clear:both">
		<div class="col-sm-12 ">
			<div class="row normal_boxes">
				<div class="col-sm-12 float-left text-center background_img_heading_box">
					<div class="label">Background</div>
				</div>
				
				<div class="col-sm-12 background_img_type_box" style="padding-top: 10px;">
					<div class="col-sm-5 float-left nopadding">
						<div class="label"><a href="javascript:void(0)" class="layout_img_or_color  <?php echo (isset($layout_detail->layout_bg_image_or_color) && $layout_detail->layout_bg_image_or_color == "bg_image") ? 'active' : ''; ?>" layout_img_or_color_type="bg_image">Image</a>  
							<!--<label class="upload_img_icon" style="display:none"> <img src="<?php echo base_url(); ?>assets_admin/img/popup_builder/image.png" style="background-color: #fff;border: none; width: 24px;">
								<input type="file" class="upload_layout_bg_image" size="60" >
							</label> --->
						</div>
					</div>
					<div class="col-sm-2 float-left text-center nopadding">
						<div class="label" style="font-size: 11px;">OR</div>
					</div>
					<div class="col-sm-5 float-left nopadding">
						<div class="value" >
							
							 <div class="">
								<a href="javascript:void(0)" class="layout_img_or_color <?php echo ((isset($layout_detail->layout_bg_image_or_color) && $layout_detail->layout_bg_image_or_color == "bg_color") || !isset($layout_detail->layout_bg_image_or_color)) ? 'active' : ''; ?>" layout_img_or_color_type="bg_color">Color</a>
								<!--<input type="text" class="coloris layout_bg_color" name="layout_bg_color" value="<?php echo (isset($layout_detail->layout_bg_color) && !empty($layout_detail->layout_bg_color)) ? $layout_detail->layout_bg_color : '#FFFFFF'; ?>">-->
							 </div>
						</div>
					</div>
				</div>
				
				<div class="col-sm-12 background_img_type_box box">
					<div class="col-sm-6 float-left nopadding upload_img_icon_box"  style="display:<?php echo (isset($layout_detail->layout_bg_image_or_color) && $layout_detail->layout_bg_image_or_color == "bg_image") ? 'block' : 'none'; ?>">
						<div class="label ">
							<label class="upload_img_icon" >Upload File: <img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/block_icons/image.png">
								<input type="file" class="upload_layout_bg_image" size="60"  accept="image/*">
							</label> 
						</div>
					</div>
					<div class="col-sm-6 float-right  nopadding colorpicker_box"   style="display:<?php echo ((isset($layout_detail->layout_bg_image_or_color) && $layout_detail->layout_bg_image_or_color == "bg_color") || !isset($layout_detail->layout_bg_image_or_color)) ? 'block' : 'none'; ?>">
						<div class="label ">
								Choose Color:
								<input type="text" class="coloris layout_bg_color" name="layout_bg_color" value="<?php echo (isset($layout_detail->layout_bg_color) && !empty($layout_detail->layout_bg_color)) ? $layout_detail->layout_bg_color : '#FFFFFF'; ?>">
							
						</div>
					</div>
					
				</div>
			</div>
			<input type="hidden" class="layout_bg_image_or_color" name="layout_bg_image_or_color" value="<?php echo ( isset($layout_detail->layout_bg_image_or_color) && !empty($layout_detail->layout_bg_image_or_color)) ? $layout_detail->layout_bg_image_or_color : 'bg_color' ?>">
		</div>
		
		
		<div class="col-sm-12 view_uploaded_img_box" style="display:<?php echo (isset($layout_detail->layout_bg_image_or_color) && $layout_detail->layout_bg_image_or_color == "bg_image") ? 'block' : 'none'; ?>">
			<div class="row normal_boxes">
				<div class="col-sm-12 nopadding">
					<div class="show_thumb_img" style="background-image:url('<?php echo base_url() ?>assets_admin/popup_builder/images/empty_background.png');">
						<?php 
							if(!empty($layout_detail->layout_bg_image)){
								$i = 1;
								$img_url = base_url().'upload/popup_builder/'.$layout_detail->layout_bg_image;
						?>
							<div class="c_show_img show_img_<?php echo $i; ?>">
								<a href="javascript:void(0);"><img src="<?php echo $img_url; ?>"></a>
								 <div class="delete_image" number="<?php echo $i; ?>"  file_name="<?php echo $layout_detail->layout_bg_image; ?>" field_name="layout_bg_image" layout_id="<?php echo (!empty($layout_detail) && !empty($layout_detail->id)) ? $layout_detail->id : 0; ?>"><i class="fa fa-trash" aria-hidden="true"></i></div> 
								
								<input type="hidden" id="img_name_<?php echo $i; ?>" value="<?php echo $layout_detail->layout_bg_image; ?>" name="layout_bg_image"  />
							</div>
							
						<?php } ?>
					
					</div>
				</div>
				
			</div>
			<div class="row normal_boxes">
				<div class="col-sm-12 nopadding view_uploaded_img_box overlay_colorpicker_box" style="display:<?php echo (isset($layout_detail->layout_bg_image_or_color) && $layout_detail->layout_bg_image_or_color == "bg_image") ? 'block' : 'none'; ?>">
					<div class="label ">
						Background Image Overlay Color:
						<input type="text" class="coloris layout_bg_overlay" name="layout_bg_overlay" value="<?php echo (isset($layout_detail->layout_bg_overlay) && !empty($layout_detail->layout_bg_overlay)) ? $layout_detail->layout_bg_overlay : '#ffffff00'; ?>">
					</div>
				</div>
			</div>
		</div>
		
		
		
		<div class="col-sm-12 heading_blocks">
			<div class="row">
				<h6 class="heading title_block">Blocks</h6>
			</div>
		</div>
		
		<div class="col-sm-12 block_listing">
			<div class="row serialize_form_block_data">
			<div class="col-sm-12">
		<?php 
		$muuri_board_cls = '';
		if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ 
			
			$muuri_board_cls = 'board-item muuri-item muuri-item-shown ';
		?>			
		<div class=" filter-cont muuri_sort_2" style="text-align: center; width:auto">
			<ul class="board board_2 muuri alternating_little_row"  style="width: auto;" table_name="tbl_program_little_rows" extra_field="program_id" extra_value="1<?php //echo $details->id;?>">
				<div class="" >
					<div class="board-column-content" >
		<?php }else { ?>								  
			<ul class="cat_sort_2 ui-sortable alternating_little_row" style="">
		<?php } ?>
	
	<?php
		$a=0; 
		
		if(!empty($layout_blocks)):
		
		foreach($layout_blocks as $block):
		
		
			if($block->block_side_type == "left"):
			 $a++;
			
			$block_unique_id = $block->block_unique_id;
			$block_type = $block->block_type;
			$block_form_data = $block->block_data;
			// echo '<pre>block'; print_r($block->block_data); die;
			
			$block_data = !empty($block->block_data) ? json_decode($block->block_data, true) : '';
			
			$block_type_detail = $this->popup_builder_model->getPopupBuilderBlockTypes($block_type);
			$block_name = !empty($block_type_detail) ? $block_type_detail['label'] : 'N/A';
			if($block->block_type == "image"){
				$block_name = ($block->is_bg_image == 1) ? 'Background Image & Color' : $block_name;
			}
			$block_show_value = "";
			if(!empty($block_data)){
				if($block->block_type == "heading"){
					$block_show_value = (isset($block_data['title'])) ? substr($block_data['title'], 0, 25).'...'  : '';
				}elseif($block->block_type == "text"){
					$block_show_value = (isset($block_data['text'])) ? substr(strip_tags($block_data['text']), 0, 25).'...' : '';
				}elseif($block->block_type == "spacing"){
					$block_show_value = (isset($block_data['size'])) ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['size']) : '';
				}elseif($block->block_type == "separator"){
					$block_show_value = (isset($block_data['spacing'])) ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['spacing']) : '';
				}elseif($block->block_type == "link"){
					$block_show_value = (isset($block_data['text'])) ? $block_data['text'] : '';
				}elseif($block->block_type == "image"){
					$block_show_value = (isset($block_data['image_name'])) ? substr($block_data['image_name'], 0, 25).'...' : '';
				}elseif($block->block_type == "video"){
					$block_show_value = (isset($block_data['video_url'])) ? substr($block_data['video_url'], 0, 25).'...' : '';
				}elseif($block->block_type == "button"){
					$block_show_value = (isset($block_data['text'])) ? $block_data['text'] : '';
				}
			}
			
			$layout_style = (!empty($layout_detail) && !empty($layout_detail->layout)) ? $layout_detail->layout : '';
		
		?>
		
<li   id="menu_<?=$block_unique_id?>" class="<?php echo $muuri_board_cls; ?> little_row_<?=$block_unique_id;?> az-contact-info-header" record_id="<?=$block_unique_id; ?>">
															
			<div class="manager-item media">
			<a href="javascript:void(0)"  class="edit_block"  block_type="<?php echo $block_type; ?>" block_unique_id="<?php echo $block_unique_id; ?>" block_side_type="<?php echo $block->block_side_type; ?>" layout_template_type="<?php echo $layout_detail->layout; ?>">
				<div style="float:left" >
					
					<div class="icon"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/block_icons/<?php echo $block_type_detail['icon'] ?>" style="background-color:<?php echo $block_type_detail['bg_color_code'] ?>;border: 3px solid <?php echo $block_type_detail['color_code'] ?>;"></div>	
					<h4 class="label little_row_heading_<?=$block_unique_id?>"><?=$block_name;?>  <span class="hidden_block" style="display:<?php echo ($block->is_block_hide == 1) ? 'block' : 'none'; ?>"><i class="fa-regular fa-eye-slash"></i></span></h4>
					<p class="value little_row_value_<?=$block_unique_id?>"><?=$block_show_value;?></p>
					
				</div>
			</a>
			
				<div class="manager-item-opts block_nav">
					<span class="float-right">
						<div class="dropdown ">
						  <button data-mdb-button-init
							data-mdb-ripple-init data-mdb-dropdown-init class="btn btn-primary dropdown-toggle block-dropdown"
							type="button"
							id="dropdownMenuButton"
							data-mdb-toggle="dropdown"
							aria-expanded="false"
						  >
							<i class="action_btn fas fa-ellipsis-v"></i>
						  </button>
						  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
							<li>
								<a href="javascript:void(0)" class="dropdown-item edit_block"  block_type="<?php echo $block_type; ?>" block_unique_id="<?php echo $block_unique_id; ?>" block_side_type="<?php echo $block->block_side_type; ?>" layout_template_type="<?php echo $layout_detail->layout; ?>">
								<p>Edit <span><i class="fa-regular fa-pen-to-square"></i></span></p>
								</a>
							</li>
							<?php if($block->block_type == "image" && ($layout_style == "left_side_image" || $layout_style == "right_side_image"  || $block->is_bg_image == 1)){ ?>
							
							<?php }else{ ?>
							<li>
								<a href="javascript:void(0)" class="dropdown-item duplicate_block" block_unique_id="<?php echo $block_unique_id; ?>" block_side_type="<?php echo $block->block_side_type; ?>" layout_template_type="<?php echo $layout_detail->layout; ?>"><p>Duplicate <span><i class="fa-regular fa-copy"></i></span></p></a>
							</li>
							<li>
								<a href="javascript:void(0)"  class="dropdown-item hide_block" block_unique_id="<?php echo $block_unique_id; ?>" is_block_hidden="<?php echo ($block->is_block_hide == 1) ? 0 : 1; ?>">
									<p class="hide_block" style="display:<?php echo ($block->is_block_hide == 1) ? 'none' : 'block'; ?>">Hide <span><i class="fa-regular fa-eye-slash"></i></span></p>
									<p class="show_block" style="display:<?php echo ($block->is_block_hide == 0) ? 'none' : 'block'; ?>">Show <span><i class="fa-regular fa-eye"></i></span></p>
								</a>
							</li>
							<li>
								<a href="javascript:void(0)"  class="dropdown-item delete_block" block_unique_id="<?php echo $block_unique_id; ?>">
									<p>Delete <span><i class="fa-solid fa-trash-can"></i></span></p>
								</a>
							</li>
							<?php } ?>
						  </ul>
						</div>
						
					</span>  
				</div>
			</div>
			
			<textarea name="block_form_data[<?php echo $block_unique_id; ?>][data]" style="display:none"><?php echo $block_form_data; ?></textarea>
			<input type="hidden" name="block_form_data[<?php echo $block_unique_id; ?>][block_type]" value="<?php echo $block_type; ?>">
			<input type="hidden" class="is_block_hidden_<?php echo $block_unique_id; ?>" name="block_form_data[<?php echo $block_unique_id; ?>][is_block_hidden]" value="<?php echo $block->is_block_hide; ?>">
			
		</li>
		
			<?php 
				endif; 
				endforeach;
			?>								
			<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />
			<?php else: ?>

			<?php endif;?>
			<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>
					</div>
				  </div>
				  </ul>
				  </div>
			<?php }else{ ?>
			</ul>
			<?php } ?>
			


			</div>
			</div>
			<div class="col-sm-12 add_block_section" style="clear:both">
				<a href="javascript:void(0)" id="openPopupModel" class="openCustomPopupModel" block_side_type="left" layout_template_type="<?php echo isset($layout_detail->layout) ? $layout_detail->layout : ''; ?>"><p><i class="fa fa-plus" aria-hidden="true"></i> Add <?php echo (isset($layout_detail->layout) && $layout_detail->layout == "left_right_image_v2") ? ' Left ' : ''; ?> Block</p></a>
			</div>
			
			</div>
			
			
			<!-------- right side data ------------->
<?php if(isset($layout_detail->layout) && $layout_detail->layout == "left_right_image_v2"){ ?>		
			<div class="col-sm-12 block_listing">
			<div class="row serialize_form_block_data">
			<div class="col-sm-12">
		<?php 
		$muuri_board_cls = '';
		if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ 
			
			$muuri_board_cls = 'board-item muuri-item muuri-item-shown ';
		?>			
		<div class=" filter-cont muuri_sort_3" style="text-align: center; width:auto">
			<ul class="board board_2 muuri alternating_little_row_right"  style="width: auto;" table_name="tbl_program_little_rows" extra_field="program_id" extra_value="1<?php //echo $details->id;?>">
				<div class="" >
					<div class="board-column-content" >
		<?php }else { ?>								  
			<ul class="cat_sort_3 ui-sortable alternating_little_row_right" style="margin-left:-40px">
		<?php } ?>
	
	<?php
		$a=0; 
		
		if(!empty($layout_blocks)):
		
		foreach($layout_blocks as $block):
		
		if($block->block_side_type == "right"):
		 
		 $a++;
		
		$block_unique_id = $block->block_unique_id;
		$block_type = $block->block_type;
		$block_form_data = $block->block_data;
		// echo '<pre>block'; print_r($block->block_data); die;
		
		$block_data = !empty($block->block_data) ? json_decode($block->block_data, true) : '';
		
		$block_type_detail = $this->popup_builder_model->getPopupBuilderBlockTypes($block_type);
		$block_name = !empty($block_type_detail) ? $block_type_detail['label'] : 'N/A';
		
		if($block->block_type == "image"){
			$block_name = ($block->is_bg_image == 1) ? 'Background Image & Color' : $block_name;
		}
		
		$block_show_value = "";
		if(!empty($block_data)){
			if($block->block_type == "heading"){
				$block_show_value = (isset($block_data['title'])) ? substr($block_data['title'], 0, 25).'...'  : '';
			}elseif($block->block_type == "text"){
				$block_show_value = (isset($block_data['text'])) ? substr(strip_tags($block_data['text']), 0, 25).'...' : '';
			}elseif($block->block_type == "spacing"){
				$block_show_value = (isset($block_data['size'])) ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['size']) : '';
			}elseif($block->block_type == "separator"){
				$block_show_value = (isset($block_data['spacing'])) ? $this->popup_builder_model->addPrefixWithRangeValue($block_data['spacing']) : '';
			}elseif($block->block_type == "link"){
				$block_show_value = (isset($block_data['text'])) ? $block_data['text'] : '';
			}elseif($block->block_type == "image"){
				$block_show_value = (isset($block_data['image_name'])) ? substr($block_data['image_name'], 0, 25).'...' : '';
			}elseif($block->block_type == "video"){
				$block_show_value = (isset($block_data['video_url'])) ? substr($block_data['video_url'], 0, 25).'...' : '';
			}elseif($block->block_type == "button"){
				$block_show_value = (isset($block_data['text'])) ? $block_data['text'] : '';
			}
		}
		
		$layout_style = (!empty($layout_detail) && !empty($layout_detail->layout)) ? $layout_detail->layout : '';
		
		?>
		
<li   id="menu_<?=$block_unique_id?>" class="<?php echo $muuri_board_cls; ?> little_row_<?=$block_unique_id;?> az-contact-info-header" record_id="<?=$block_unique_id; ?>">
															
			<div class="manager-item media">
			<a href="javascript:void(0)"  class="edit_block"  block_type="<?php echo $block_type; ?>" block_unique_id="<?php echo $block_unique_id; ?>" block_side_type="<?php echo $block->block_side_type; ?>" layout_template_type="<?php echo $layout_detail->layout; ?>">
				<div style="float:left" >
					
					<div class="icon"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/block_icons/<?php echo $block_type_detail['icon'] ?>" style="background-color:<?php echo $block_type_detail['bg_color_code'] ?>;border: 3px solid <?php echo $block_type_detail['color_code'] ?>;"></div>	
					<h4 class="label little_row_heading_<?=$block_unique_id?>"><?=$block_name;?>  <span class="hidden_block" style="display:<?php echo ($block->is_block_hide == 1) ? 'block' : 'none'; ?>"><i class="fa-regular fa-eye-slash"></i></span></h4>
					<p class="value little_row_value_<?=$block_unique_id?>"><?=$block_show_value;?></p>
					
				</div>
			</a>
			
				<div class="manager-item-opts block_nav">
					<span class="float-right">
						<div class="dropdown ">
						  <button data-mdb-button-init
							data-mdb-ripple-init data-mdb-dropdown-init class="btn btn-primary dropdown-toggle block-dropdown"
							type="button"
							id="dropdownMenuButton"
							data-mdb-toggle="dropdown"
							aria-expanded="false"
						  >
							<i class="action_btn fas fa-ellipsis-v"></i>
						  </button>
						  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
							<li>
								<a href="javascript:void(0)" class="dropdown-item edit_block"  block_type="<?php echo $block_type; ?>" block_unique_id="<?php echo $block_unique_id; ?>" block_side_type="<?php echo $block->block_side_type; ?>" layout_template_type="<?php echo $layout_detail->layout; ?>">
								<p>Edit <span><i class="fa-regular fa-pen-to-square"></i></span></p>
								</a>
							</li>
							<?php if($block->block_type == "image" && ($layout_style == "left_side_image" || $layout_style == "right_side_image" || $block->is_bg_image == 1)){ ?>
							
							<?php }else{ ?>
							<li>
								<a href="javascript:void(0)" class="dropdown-item duplicate_block" block_unique_id="<?php echo $block_unique_id; ?>" block_side_type="<?php echo $block->block_side_type; ?>" layout_template_type="<?php echo $layout_detail->layout; ?>"><p>Duplicate <span><i class="fa-regular fa-copy"></i></span></p></a>
							</li>
							<li>
								<a href="javascript:void(0)"  class="dropdown-item hide_block" block_unique_id="<?php echo $block_unique_id; ?>" is_block_hidden="<?php echo ($block->is_block_hide == 1) ? 0 : 1; ?>">
									<p class="hide_block" style="display:<?php echo ($block->is_block_hide == 1) ? 'none' : 'block'; ?>">Hide <span><i class="fa-regular fa-eye-slash"></i></span></p>
									<p class="show_block" style="display:<?php echo ($block->is_block_hide == 0) ? 'none' : 'block'; ?>">Show <span><i class="fa-regular fa-eye"></i></span></p>
								</a>
							</li>
							<li>
								<a href="javascript:void(0)"  class="dropdown-item delete_block" block_unique_id="<?php echo $block_unique_id; ?>">
									<p>Delete <span><i class="fa-solid fa-trash-can"></i></span></p>
								</a>
							</li>
							<?php } ?>
						  </ul>
						</div>
						
					</span>  
				</div>
			</div>
			
			<textarea name="block_form_data[<?php echo $block_unique_id; ?>][data]" style="display:none"><?php echo $block_form_data; ?></textarea>
			<input type="hidden" name="block_form_data[<?php echo $block_unique_id; ?>][block_type]" value="<?php echo $block_type; ?>">
			<input type="hidden" class="is_block_hidden_<?php echo $block_unique_id; ?>" name="block_form_data[<?php echo $block_unique_id; ?>][is_block_hidden]" value="<?php echo $block->is_block_hide; ?>">
			
		</li>
		
			<?php 
				endif;
				endforeach;
			?>								
			<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />
			<?php else: ?>

			<?php endif;?>
			<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>
					</div>
				  </div>
				  </ul>
				  </div>
			<?php }else{ ?>
			</ul>
			<?php } ?>
			


			</div>
			</div>
			<div class="col-sm-12 add_block_section" style="clear:both">
				<a href="javascript:void(0)" id="openPopupModel" class="openCustomPopupModel" block_side_type="right" layout_template_type="<?php echo $layout_detail->layout; ?>"><p><i class="fa fa-plus" aria-hidden="true"></i> Add Right Block</p></a>
			</div>
			
			</div>
<?php } ?>
			
		</div>	
		</div>	
		
	</div>	
	
		<div class="col-sm-12 block_listing">
			<div class="col-sm-12 save_layout_box" style="clear:both">
				<div class="row">
					
					<div class="col-sm-12 ">
						<input type="hidden" name="layout_form_request_type" id="form_layout_request_type" value="<?php echo $request_type; ?>">
						<input type="hidden" name="layout_id" id="form_layout_id" value="<?php echo $layout_id; ?>">
						<input type="hidden" id="custom_background_color" value="">
						
						<a href="javascript:void(0)" class="layout_save_btn" btn_type="save_and_continue"><p><i class="fa fa-plus" aria-hidden="true"></i> Save & Continue with this Template</p></a>
					</div>
					<div class="col-sm-12 ">
						<a href="javascript:void(0)" class="layout_save_btn" btn_type="save_and_go_back"><p  style="background:#58a6e1 !important"><i class="fa fa-plus" aria-hidden="true"></i> Save & Go Back To Listing </p></a>
					</div>
					<div class="col-sm-12 ">
						<a href="<?php echo base_url().'admin/popup-builder'; ?>" class="layout_discard_btn"><p><i class="fa fa-arrow-left" aria-hidden="true"></i> Discard & Go Back To Listing</p></a>
					</div>
				</div>
			</div>
		</div>
		</div>
	
</form>

<script>
	$(document).ready(function(){
		
		try{
			$(".cat_sort_2").sortable({
				update : function () {
				serial = $('.cat_sort_2').sortable('serialize');
				sort_list_li = $(this).find('li');
				var form_layout_id = $('#form_layout_id').val();
				
					$.ajax({
					url: "admin/popup_builder/ajax_request",
					type: "post",
					data: {serial:serial,form_layout_id:form_layout_id,'action':'sort_layout_blocks'},
					success: function(){
						
						$.ajax({
							url: "admin/popup_builder/ajax_request",
							type: "post",
							dataType: "html",
							data: {request_type:'edit',layout_id:form_layout_id,request_action:'sorting',is_setting_page:"",'action':'view_layout_page'},
							success:function(data){
								
								$('#previewLayoutModal').html(data);
								$("#previewLayoutModal").css("display", "block");
								
								var layout_bg_image_or_color = $('.layout_bg_image_or_color').val();
								apply_layout_background(layout_bg_image_or_color);
							}
						});
						
						
						}
					});
					
				
				}
			});
		}catch(e) {  
			console.log('error') 
		}
		
		
		
		try{
			$(".cat_sort_3").sortable({
				update : function () {
				serial = $('.cat_sort_3').sortable('serialize');
				sort_list_li = $(this).find('li');
				var form_layout_id = $('#form_layout_id').val();
				
					$.ajax({
					url: "admin/popup_builder/ajax_request",
					type: "post",
					data: {serial:serial,form_layout_id:form_layout_id,'action':'sort_layout_blocks'},
					success: function(){
						
						$.ajax({
							url: "admin/popup_builder/ajax_request",
							type: "post",
							dataType: "html",
							data: {request_type:'edit',layout_id:form_layout_id,request_action:'sorting',is_setting_page:"",'action':'view_layout_page'},
							success:function(data){
								
								$('#previewLayoutModal').html(data);
								$("#previewLayoutModal").css("display", "block");
								
								var layout_bg_image_or_color = $('.layout_bg_image_or_color').val();
								apply_layout_background(layout_bg_image_or_color);
							}
						});
						
						
						}
					});
					
				
				}
			});
		}catch(e) {  
			console.log('error') 
		}
		
		
		/*$('body').on('click','#layout_setting_btn',function(){ 
			$('.setting_form_section_block').toggle();
			
			if ($('.setting_form_section_block').is(':visible')) {
				// Change text to "Hide"
				$(this).html('<p><i class="fa fa-cog" aria-hidden="true"></i> Hide Layout Settings</p>');
				//alert($('#layout_setting_btn').scrollTop());
				//$('.setting_form_section_block').scrollTop($('.setting_form_section_block').scrollTop() + 300);
			} else {
				// Change text to "Show"
				$(this).html('<p><i class="fa fa-cog" aria-hidden="true"></i> Show Layout Settings</p>');
			}
			
		});*/
		
		//layout_design_and_setting_btn
		$('body').on('click','.layout_design_and_setting_btn',function(){
			var btn_type = $(this).attr('btn_type');
			$('.layout_design_and_setting_btn').removeClass('active');
			$(this).addClass('active');
			if(btn_type == "layout_design"){
				
				$('.design_form_section_block').show();
				$('.setting_form_section_block').hide();
			}else if(btn_type == "layout_settings"){
				$('.design_form_section_block').hide();
				$('.setting_form_section_block').show();
			}
		});
		
		//layout_show_on_pages
		$('body').on('click','.layout_img_or_color',function(){ 
			var layout_img_or_color_type = $(this).attr('layout_img_or_color_type');
			$('.layout_img_or_color').removeClass('active');
			$(this).addClass('active');
			$('.layout_bg_image_or_color').val(layout_img_or_color_type);
			
			$('.upload_img_icon_box').hide();
			$('.colorpicker_box').hide();
			$('.view_uploaded_img_box').hide();
			if(layout_img_or_color_type == "bg_image"){
				$('.upload_img_icon_box').show();
				$('.view_uploaded_img_box').show();
				
			}else{
				$('.colorpicker_box').show();
			}
			
			apply_layout_background(layout_img_or_color_type);
		});
		
		function apply_layout_background(layout_img_or_color_type){
			//alert(layout_img_or_color_type);
			if(layout_img_or_color_type == "bg_image"){
				var image_name = $('#img_name_1').val();
				var image_path = "<?php echo base_url().'upload/popup_builder/' ?>";
				var overlay_color = $('.layout_bg_overlay').val();
				$('.view_layout_content_box').find('.layout_content_section').css('background-color',"");		
				$('.view_layout_content_box').find('.layout_content_section').attr('bg_image_url',image_path+image_name);		
				//$('.view_layout_content_box').find('.layout_content_section').css('background-image',"url('"+image_path+image_name+"')");
				$('.view_layout_content_box').find('.layout_content_section').css('background-image',"linear-gradient(0deg, "+overlay_color+", "+overlay_color+"), url('"+image_path+image_name+"')");
			}else{
				var layout_color = $('.layout_bg_color').val();
				//alert(layout_color);
				$('.view_layout_content_box').find('.layout_content_section').css('background-image',"");
				$('.view_layout_content_box').find('.layout_content_section').attr('bg_image_url',"");
				$('.view_layout_content_box').find('.layout_content_section').css('background',layout_color);
			}
		}
		
		$('body').on('click','.layout_text_alignment',function(){
			var layout_text_alignment = $(this).attr('layout_text_alignment');
			
			$('.layout_text_alignment').removeClass('active');
			$(this).addClass('active');
			
			$('.layout_text_alignment_input').val(layout_text_alignment);
			
			$('#previewLayoutModal').find('.layout_content_section').css('text-align',layout_text_alignment);
			
		})
		
		
		$('body').on('click',".delete_image", function(){
			var number = $(this).attr('number');
			var file_name = $(this).attr('file_name');
			var layout_id = $(this).attr('layout_id');
			var field_name = $(this).attr('field_name');
			
			
			 $.ajax({
						type:"POST",
						dataType : 'json',
						url: "<?php echo base_url().'admin/popup_builder/ajax_delete_image_request' ?>",
						data: {action: "delete_layout_bg_image",file_name:file_name,layout_id:layout_id,field_name:field_name},
						success: function(data){
							if(data.res == 1){
								$('.show_img_'+number).remove();
								$('.view_layout_content_box').find('.layout_content_section').css('background-image',"");
							}
						
					}
				});
		});
		
		$('body').on('click',".delete_layout_bg_image", function(){
			var number = $(this).attr('number');
			
			$('.show_img_'+number).remove();
			$('.view_layout_content_box').find('.layout_content_section').css('background-image',"");
		});
		//delete_layout_bg_image

		
		$('body').on('change','.upload_layout_bg_image',function(){ 
			var new_number = 0;
	
			for (var i = 0; i < $(this).get(0).files.length; ++i) {
				
				var file = $(this)[0].files[i];
				var field_name = 1; //$(this).attr('field_name');
				var upload = new Upload(file);
				
				new_number = parseInt(new_number) + parseInt(i) + 1;
				
				
				var loading_img = "<?php echo base_url().'assets_admin/img/pre_loader.gif'; ?>";
				$('.show_thumb_img').html('<div class="c_show_img show_img_'+new_number+'"></div>');
				$('.show_img_'+new_number).html(' <span style="color:red">Uploading file.<br/><img class="loading_img_gif" src="'+loading_img+'">');
				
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
					//$('.view_uploaded_img_box').show();
					
					var photo_gallery_id = 1;
					//$('.show_img_'+field_name).html('');
					var image_path = "<?php echo base_url().'upload/popup_builder/' ?>";
					$('.show_img_'+number).html('<a href="javascript:void(0);"><img src="'+image_path+data.result+'"></a><input type="hidden" id="img_name_'+number+'" value="'+data.result+'" name="layout_bg_image"  /><div class="delete_layout_bg_image" number="'+number+'" file_name="'+data.result+'" photo_gallery_id="'+photo_gallery_id+'"><i class="fa fa-trash" aria-hidden="true"></i></div>');
					
					var overlay_color = $('.layout_bg_overlay').val();
					
					$('.view_layout_content_box').find('.layout_content_section').attr('bg_image_url',image_path+data.result);
					$('.view_layout_content_box').find('.layout_content_section').css('background-image',"linear-gradient(0deg, "+overlay_color+", "+overlay_color+"), url('"+image_path+data.result+"')");
					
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
		
		
	};

	})
</script>

<script type="text/javascript">

    /** Default configuration **/

    Coloris({
      el: '.coloris',
      swatches: [
		<?php echo (!empty($colors)) ?  "'" . implode("', '", $colors) . "'" : '#FFFFFF'; ?>
      ]
    });

    /** Instances **/
    Coloris.setInstance('.layout_bg_color', { theme: 'polaroid' });
    Coloris.setInstance('.layout_bg_overlay', { theme: 'polaroid' });
	
</script>

<link href="<?php echo base_url(); ?>assets_admin/lib/select2/css/select2.min.css" rel="stylesheet">
<script src="<?php echo base_url(); ?>assets_admin/lib/select2/js/select2.min.js"></script>
 <script>
      // Additional code for adding placeholder in search box of select2
     /* (function($) {
        var Defaults = $.fn.select2.amd.require('select2/defaults');

        $.extend(Defaults.defaults, {
          searchInputPlaceholder: ''
        });

        var SearchDropdown = $.fn.select2.amd.require('select2/dropdown/search');

        var _renderSearchDropdown = SearchDropdown.prototype.render;

        SearchDropdown.prototype.render = function(decorated) {

          // invoke parent method
          var $rendered = _renderSearchDropdown.apply(this, Array.prototype.slice.apply(arguments));

          this.$search.attr('placeholder', this.options.get('searchInputPlaceholder'));

          return $rendered;
        };

      })(window.jQuery);*/
	  
	  
	  
        $(document).ready(function(){
          $('.select2').select2({
            placeholder: '- Select Pages -',
            searchInputPlaceholder: 'Search'
          });
        });

    </script>
	
	
<link href="<?php echo base_url(); ?>assets_admin/lib/ion-rangeslider/css/ion.rangeSlider.css" rel="stylesheet">
<link href="<?php echo base_url(); ?>assets_admin/lib/ion-rangeslider/css/ion.rangeSlider.skinFlat.css" rel="stylesheet">	
<script src="<?php echo base_url(); ?>assets_admin/lib/ion-rangeslider/js/ion.rangeSlider.min.js"></script>
<script>

 $('.range_slider_layout_width').ionRangeSlider({
            min: 0,
            max: 1200,
			postfix: ' px',
			onChange: function (data) {
				
				
				var input_value = data.from+'px';
				var rangeslider1_class = $('.range_slider_layout_width');
				var input_type = rangeslider1_class.attr('input_type');
				var css_attribute = rangeslider1_class.attr('css_attribute');
				
				$('.input_layout_width').html(input_value);
				
				applyLayoutRange(input_value,input_type,css_attribute);
				
			}
  });
  
 $('.range_slider_layout_padding').ionRangeSlider({
            min: 0,
            max: 50,
			postfix: ' px',
			onChange: function (data) {
				
				//$('.input_layout_padding').html(data.from+'px');
				var input_value = data.from+'px';
				var rangeslider2_class = $('.range_slider_layout_padding');
				var input_type = rangeslider2_class.attr('input_type');
				var css_attribute = rangeslider2_class.attr('css_attribute');
				
				$('.input_layout_padding').html(input_value);
				
				applyLayoutRange(input_value,input_type,css_attribute);
			}
  });
  
  
    
 $('.range_slider_layout_mobile_padding').ionRangeSlider({
            min: 0,
            max: 50,
			postfix: ' px',
			onChange: function (data) {
				
				//$('.input_layout_mobile_padding').html(data.from+'px');
				var input_value = data.from+'px';
				var rangeslider3_class = $('.range_slider_layout_mobile_padding');
				var input_type = rangeslider3_class.attr('input_type');
				var css_attribute = rangeslider3_class.attr('css_attribute');
				
				$('.input_layout_mobile_padding').html(input_value);
				
				applyLayoutRange(input_value,input_type,css_attribute);
			}
  });
    
 $('.range_slider_layout_spacing').ionRangeSlider({
            min: 0,
            max: 50,
			postfix: ' px',
			onChange: function (data) {
				
				//$('.input_layout_spacing').html(data.from+'px');
				var input_value = data.from+'px';
				var rangeslider4_class = $('.range_slider_layout_spacing');
				var input_type = rangeslider4_class.attr('input_type');
				var css_attribute = rangeslider4_class.attr('css_attribute');
				
				$('.input_layout_spacing').html(input_value);
				
				applyLayoutRange(input_value,input_type,css_attribute);
			}
  });
  
  
    
 $('.range_slider_layout_mobile_spacing').ionRangeSlider({
            min: 0,
            max: 50,
			postfix: ' px',
			onChange: function (data) {
				
				//$('.input_layout_mobile_spacing').html(data.from+'px');
				var input_value = data.from+'px';
				var rangeslider5_class = $('.range_slider_layout_mobile_spacing');
				var input_type = rangeslider5_class.attr('input_type');
				var css_attribute = rangeslider5_class.attr('css_attribute');
				
				$('.input_layout_mobile_spacing').html(input_value);
				
				applyLayoutRange(input_value,input_type,css_attribute);
			}
  });
  


    
 $('.range_slider_layout_window_spacing').ionRangeSlider({
            min: 0,
            max: 50,
			postfix: ' %',
			onChange: function (data) {
				
				//$('.input_layout_mobile_spacing').html(data.from+'px');
				var input_value = data.from+'%';
				var rangeslider5_class = $('.range_slider_layout_window_spacing');
				var input_type = rangeslider5_class.attr('input_type');
				var css_attribute = rangeslider5_class.attr('css_attribute');
				
				$('.input_layout_window_spacing').html(input_value);
				
				applyLayoutRange(input_value,input_type,css_attribute);
			}
  });
  

    
 $('.range_slider_layout_border_radius').ionRangeSlider({
            min: 0,
            max: 50,
			postfix: ' px',
			onChange: function (data) {
				
				//$('.input_layout_mobile_spacing').html(data.from+'px');
				var input_value = data.from+'px';
				var rangeslider5_class = $('.range_slider_layout_border_radius');
				var input_type = rangeslider5_class.attr('input_type');
				var css_attribute = rangeslider5_class.attr('css_attribute');
				
				$('.input_layout_border_radius').html(input_value);
				
				applyLayoutRange(input_value,input_type,css_attribute);
			}
  });
  
 
 
function applyLayoutRange(input_value,input_type,css_attribute){
		console.log(input_value+'---->'+input_type+'---->'+css_attribute);
		if(input_type == "layout_width"){
			
			$('#previewLayoutModal').find('.view_layout_content_box').css(css_attribute,input_value);
		}else if(input_type == "layout_padding"){
			$('#previewLayoutModal').find('.layout_content_section').css(css_attribute,input_value);
		}else if(input_type == "layout_border_radius"){
			$('#previewLayoutModal').find('.view_layout_content_box').css(css_attribute,input_value);
		}else if(input_type == "layout_window_spacing"){
			$('#previewLayoutModal').find('.view_layout_content_box').css(css_attribute,input_value);
		}else if(input_type == "layout_spacing"){
			$.each($('#previewLayoutModal').find('.layout_content_section').find('.single_block_section'), function(){
				if ($(this).hasClass("block_type_video")){
					//console.log($('#previewLayoutModal').find('.layout_content_section').find('.single_block_section').attr('class'));
					//$('#previewLayoutModal').find('.layout_content_section').find('.single_block_section').css('margin-left','auto');
					//$('#previewLayoutModal').find('.layout_content_section').find('.single_block_section').css('margin-right','auto');
				}else{
					$('#previewLayoutModal').find('.layout_content_section').find('.single_block_section').css(css_attribute,input_value + ' 0px 0px');
				}
			})
			
		}
		
} 
  
  //$('#previewLayoutModal').find('.layout_content_section').css('text-align',layout_text_alignment);
</script>


