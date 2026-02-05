<?php 
	$layout_bg_image_or_color = (!empty($layout_detail) && !empty($layout_detail->layout_bg_image_or_color)) ? $layout_detail->layout_bg_image_or_color : '';
	$layout_bg_color = (!empty($layout_detail) && !empty($layout_detail->layout_bg_color)) ? $layout_detail->layout_bg_color : '';
	$layout_bg_image = (!empty($layout_detail) && !empty($layout_detail->layout_bg_image)) ? $layout_detail->layout_bg_image : '';
	$layout_bg_overlay_color = (!empty($layout_detail) && !empty($layout_detail->layout_bg_overlay)) ? $layout_detail->layout_bg_overlay : '';
	
	$layout_text_alignment = (!empty($layout_detail) && !empty($layout_detail->layout_text_alignment)) ? $layout_detail->layout_text_alignment : 'center';
	$layout_width = (!empty($layout_detail)) ? $this->popup_builder_model->get_block_size_with_prefix($layout_detail->layout_width) : '628px';
	$layout_padding = (!empty($layout_detail)) ? $this->popup_builder_model->get_block_size_with_prefix($layout_detail->layout_padding) : '40px';
	$layout_mobile_padding = (!empty($layout_detail)) ? $this->popup_builder_model->get_block_size_with_prefix($layout_detail->layout_mobile_padding) : '';
	$layout_spacing = (!empty($layout_detail)) ? $this->popup_builder_model->get_block_size_with_prefix($layout_detail->layout_spacing) : '10px';
	$layout_window_spacing = (!empty($layout_detail)) ? $this->popup_builder_model->get_block_size_with_prefix($layout_detail->layout_window_spacing,'%') : '10%';
	$layout_border_radius = (!empty($layout_detail)) ? $this->popup_builder_model->get_block_size_with_prefix($layout_detail->layout_border_radius) : '0px';
	$layout_style = (!empty($layout_detail) && !empty($layout_detail->layout)) ? $layout_detail->layout : '';
	$request_action = (isset($request_action) && !empty($request_action)) ? $request_action : '';
	
	$background_style = "background:#fff";
	$layout_bg_image_url = "";
	if($layout_bg_image_or_color == "bg_color"){
		$background_style = !empty($layout_bg_color) ? "background:".$layout_bg_color : '#FFF';
	}elseif($layout_bg_image_or_color == "bg_image"){
		$background_style = !empty($layout_bg_image) ? "background-image:linear-gradient(0deg, ".$layout_bg_overlay_color.", ".$layout_bg_overlay_color."),url('".base_url().'upload/popup_builder/'.$layout_bg_image."')" : 'background:#FFF';
		
		$layout_bg_image_url = base_url().'upload/popup_builder/'.$layout_bg_image;
	}
	
	$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');
	
	$is_block_image_applied = 0;
	$layout_block_image_data = array();
	
	$customBlocksData = array();
	$customBlockBg = array();
	
	if(!empty($layout_blocks)){
			foreach($layout_blocks as $block){
				$block_type = $block->block_type;
				
				if($block_type == "image" && $block->is_block_hide == 0 && ($layout_style == "left_side_image" || $layout_style == "right_side_image")){
					$is_block_image_applied = 1;
					$layout_block_image_data = $block;
				}
				
				if($layout_detail->layout == "left_right_image_v2"){
					$customBlocksData[$block->block_side_type][$block->block_unique_id] = $block;
					if($block->is_bg_image == 1){
						$customBlockBg[$block->block_side_type] = $block;
					}
				}
			}
	}
	
	if(!empty($customBlocksData)){
		ksort($customBlocksData);
	}
	
	
	$front_layout_type = (isset($front_layout_type) && !empty($front_layout_type)) ? $front_layout_type : '';
	$is_frontend = (isset($is_frontend) && !empty($is_frontend)) ? $is_frontend : '';
	//echo '<pre>customBlocksData'; print_r($customBlockBg); die;
?>

<div class="modal-content view_layout_content_box  popup_layout_<?php echo $layout_style; ?>" style="width:<?php echo $layout_width; ?>;border-radius:<?php echo $layout_border_radius; ?>;top:<?php echo $layout_window_spacing; ?>">
	<div class="row " style="margin: auto;display: contents;">
		<div class="col-sm-12 float-left ">
			<div class="row layout_row" >
					<a type="submit" class="popup_close_btn" >
					  <!--<i class="fa fa-times" aria-hidden="true"></i>-->
					 <i class="fa " aria-hidden="true">&#10006;</i>
					  
					</a>
				<?php if($layout_style == "left_right_image_v2"){ ?>
					<div class="col-sm-12 float-left layout_content_section <?php echo $layout_style; ?>" style="<?php echo $background_style; ?>;text-align:<?php echo $layout_text_alignment; ?>; padding:<?php echo $layout_padding; ?>;background-size: cover;background-repeat: no-repeat;background-position: center center;" bg_image_url="<?php echo $layout_bg_image_url; ?>">
					
						<?php 
							if(!empty($customBlocksData)){
								foreach($customBlocksData as $key => $custom_layout_blocks){
									
									$background_block = (isset($customBlockBg[$key]) && !empty($customBlockBg[$key])) ? $customBlockBg[$key] : '';
									
									if(!empty($background_block)){
										
										if(!empty($background_block->temp_block_data)){
											$background_block_data = json_decode($background_block->temp_block_data,true);
										}else{
											$background_block_data = json_decode($background_block->block_data,true);
										}
										
										
										$bg_image_name =  isset($background_block_data['image_name']) ? $background_block_data['image_name'] : '';
										$bg_block_unique_id =  $background_block->block_unique_id;
										$bg_image_url = $this->popup_builder_model->get_block_image_url($bg_image_name);
										if(base_url().'/assets_admin/popup_builder/images/placeholder-image.png' == $bg_image_url){
											$bg_image_url = '';
										}
										$bg_alt_text = $this->popup_builder_model->get_block_image_alt_text($background_block_data['alt_text']); 
										$bg_image_link = $this->popup_builder_model->get_block_link_url($background_block_data['image_link']); 
										$bg_image_width = $this->popup_builder_model->get_block_size_with_prefix($background_block_data['scale'],'%'); 
										$bg_corner_radius = $this->popup_builder_model->get_block_corner_radius_value($background_block_data['corner_radius_type'],$background_block_data['corner_radius']);
										
										$bg_overlay_color =  (isset($background_block_data['overlay_color']) && !empty($background_block_data['overlay_color'])) ? $background_block_data['overlay_color'] : '#ffffff00';
										
										$bg_size =  (isset($background_block_data['is_background_cover']) && $background_block_data['is_background_cover'] == 1) ? 'cover' : 'contain';
										
										$background_position = "center";
										if($bg_size == "contain"){
											$background_position =  (isset($background_block_data['background_position']) && !empty($background_block_data['background_position'])) ? $background_block_data['background_position'] : 'top';
										}
										
										$block_border_width =  (isset($background_block_data['block_border_width']) && !empty($background_block_data['block_border_width'])) ? $background_block_data['block_border_width'].'px' : '0px';
										
										$block_border_color =  (isset($background_block_data['block_border_color']) && !empty($background_block_data['block_border_color'])) ? $background_block_data['block_border_color'] : '#ffffff00';
									}
									
							$border_style = "border-width:".$block_border_width.";border-style:solid;border-color:".$block_border_color;	
							$border_style_2 = "";	
							if($front_layout_type == "new_layout_v1" && $is_frontend == 1){
								$border_style = '';
								$border_style_2 = "border-width:".$block_border_width.";border-style:solid;border-color:".$block_border_color;
							}
						?>
						
							<div class="col-sm-6 float-left nopadding <?php echo $key; ?>_side_block preview_block_<?php echo $bg_block_unique_id; ?>" style="height:auto;background-image: linear-gradient(0deg, <?php echo $bg_overlay_color ?>, <?php echo $bg_overlay_color ?>), url('<?php echo $bg_image_url; ?>');background-size: <?php echo $bg_size; ?>;background-position: <?php echo $background_position; ?> center;background-repeat: no-repeat;border-radius:<?php echo $bg_corner_radius; ?>;min-height:300px;<?php echo $border_style; ?>" layout_style="<?php echo $layout_style; ?>" bg_img="<?php echo $bg_image_url; ?>">
							
							<?php if($front_layout_type == "new_layout_v1" && $is_frontend == 1){?>
								<div class="<?php echo $front_layout_type; ?>_double_box" style="<?php echo $border_style_2; ?>">
							<?php } ?>
								<?php 
									$i = 1;
									foreach($custom_layout_blocks as $block){
										
										$block_type = $block->block_type;
										
										$data['block_detail'] = $block;
										$data['block_unique_id'] = $block->block_unique_id;
										$data['is_block_hide'] = $block->is_block_hide;
										$data['block_type'] = $block_type;
										$data['layout_spacing'] = $layout_spacing;
										$data['block_order_number'] = $i;
										$data['layout_style'] = $layout_style;
										$data['request_action'] = $request_action;
										$data['is_mobile_and_tablet'] = $is_mobile_and_tablet;
										
										if($block_type == "heading"){
											$this->load->view("admin/popup_builder/block_views/block_view_heading",$data);
										}elseif($block_type == "text"){
											$this->load->view("admin/popup_builder/block_views/block_view_text",$data);
										}elseif($block_type == "spacing"){
											$this->load->view("admin/popup_builder/block_views/block_view_spacing",$data);
										}elseif($block_type == "separator"){
											$this->load->view("admin/popup_builder/block_views/block_view_separator",$data);
										}elseif($block_type == "link"){
											$this->load->view("admin/popup_builder/block_views/block_view_link",$data);
										}elseif($block_type == "image"){
											if($block->is_bg_image == 0){
												$this->load->view("admin/popup_builder/block_views/block_view_image",$data);
											}
										}elseif($block_type == "video"){
											$this->load->view("admin/popup_builder/block_views/block_view_video",$data);
										}elseif($block_type == "button"){
											$this->load->view("admin/popup_builder/block_views/block_view_button",$data);
										}
										
										$i++;
									}
								?>
								<?php if($front_layout_type == "new_layout_v1" && $is_frontend == 1){?>
								</div>
							<?php } ?>
							
							</div>
						<?php 
								}
							}
						?>
					</div>
					</div>
				<?php }else{ ?>
					<?php if($front_layout_type == "new_layout_v1" && $is_frontend == 1){?>
						<div class="<?php echo $front_layout_type; ?>_row_box">
					<?php } ?>
					<?php if($is_block_image_applied == 1 && $layout_style == "left_side_image"){ ?>
					<div class="col-sm-6 float-left nopadding right_side_block layout_image_section">	
						<?php 
							$data['block_detail'] = $layout_block_image_data;
							$data['block_unique_id'] = $layout_block_image_data->block_unique_id;
							$data['is_block_hide'] = $layout_block_image_data->is_block_hide;
							$data['block_type'] = $layout_block_image_data->block_type;
							$data['layout_spacing'] = $layout_spacing;
							$data['layout_style'] = $layout_style;
							$data['request_action'] = $request_action;
							$data['is_mobile_and_tablet'] = $is_mobile_and_tablet;
							
							$this->load->view("admin/popup_builder/block_views/block_view_image",$data);
						?>
					</div>
				<?php } ?>
					<div class="<?php echo ($is_block_image_applied == 1) ? 'col-sm-6' : 'col-sm-12' ?> float-left left_side_block layout_content_section" style="<?php echo $background_style; ?>;text-align:<?php echo $layout_text_alignment; ?>; padding:<?php echo $layout_padding; ?>;background-size: cover;background-repeat: no-repeat;background-position: center center;" bg_image_url="<?php echo $layout_bg_image_url; ?>">
					
					<?php if($front_layout_type == "new_layout_v1" && $is_frontend == 1 && $is_block_image_applied == 1){?>
						<div class="<?php echo $front_layout_type; ?>_box">
					<?php } ?>
						<?php 
							if(!empty($layout_blocks)){
								$i = 1;
								foreach($layout_blocks as $block){
									
									$block_type = $block->block_type;
									
									$data['block_detail'] = $block;
									$data['block_unique_id'] = $block->block_unique_id;
									$data['is_block_hide'] = $block->is_block_hide;
									$data['block_type'] = $block_type;
									$data['layout_spacing'] = $layout_spacing;
									$data['block_order_number'] = $i;
									$data['layout_style'] = $layout_style;
									$data['request_action'] = $request_action;
									$data['is_mobile_and_tablet'] = $is_mobile_and_tablet;
									$data['front_layout_type'] = $front_layout_type;
									$data['is_frontend'] = $is_frontend;
									
									if($block_type == "heading"){
										$this->load->view("admin/popup_builder/block_views/block_view_heading",$data);
									}elseif($block_type == "text"){
										$this->load->view("admin/popup_builder/block_views/block_view_text",$data);
									}elseif($block_type == "spacing"){
										$this->load->view("admin/popup_builder/block_views/block_view_spacing",$data);
									}elseif($block_type == "separator"){
										$this->load->view("admin/popup_builder/block_views/block_view_separator",$data);
									}elseif($block_type == "link"){
										$this->load->view("admin/popup_builder/block_views/block_view_link",$data);
									}elseif($block_type == "image"){
										if(empty($layout_style) || $layout_style == "custom_template"){
											$this->load->view("admin/popup_builder/block_views/block_view_image",$data);
										}
									}elseif($block_type == "video"){
										$this->load->view("admin/popup_builder/block_views/block_view_video",$data);
									}elseif($block_type == "button"){
										$this->load->view("admin/popup_builder/block_views/block_view_button",$data);
									}
									
									$i++;
								}
							}
						?>
						<?php if($front_layout_type == "new_layout_v1" && $is_frontend == 1 && $is_block_image_applied == 1){?>
							</div>
						<?php } ?>
					</div>
				
				<?php if($is_block_image_applied == 1 && $layout_style == "right_side_image"){ ?>
					<div class="col-sm-6 float-left nopadding right_side_block layout_image_section">	
						<?php 
							$data['block_detail'] = $layout_block_image_data;
							$data['block_unique_id'] = $layout_block_image_data->block_unique_id;
							$data['is_block_hide'] = $layout_block_image_data->is_block_hide;
							$data['block_type'] = $layout_block_image_data->block_type;
							$data['layout_spacing'] = $layout_spacing;
							$data['layout_style'] = $layout_style;
							$data['is_mobile_and_tablet'] = $is_mobile_and_tablet;
							
							$this->load->view("admin/popup_builder/block_views/block_view_image",$data);
						?>
					</div>
				<?php } ?>
				<?php if($front_layout_type == "new_layout_v1" && $is_frontend == 1){?>
					</div>
				<?php } ?>
			<?php } ?>
			<!--<div class="col-sm-6 float-left nopadding" style="background-image: url('http://localhost/dojo_demov5/upload/popup_builder/1711103466892cute-little-karate-boy-free-vector.jpg');background-size: cover;background-position: center center;width: 100%;"></div>--->
			
			</div>
		</div>
	</div>
</div>