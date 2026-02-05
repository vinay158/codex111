<div class="modal-content block_types popup_listing_section">
		<div class="row ">
		
			<div class="col-sm-12 float-left popup_header">
				
			<div class="col-sm-4 float-left">
					<a class="popup_layout_model_close">Cancel</a>
				</div> 
				<div class="col-sm-8 float-left">
					<p>Select Template</p>
				</div>
			</div>
			
			<div class="col-sm-12 float-left popup_content_block_lists">
				<br/>
				<?php 
					if(!empty($layouts)){
						$i = 1;
						foreach($layouts as $key => $layout){
				?>
				<div class="col-sm-6  float-left single_layout">
					<!--<a href="javascript:void(0)" class="select_single_layout"  layout_id="<?php echo $layout->id; ?>">
						<p class="icon"><img src="<?php echo base_url().'assets_admin/popup_builder/images/layouts/'.$layout->layout_img; ?>"></p>
						<p class="label"><?php echo $layout->title; ?></p>
					</a>--->
					
					<a href="javascript:void(0)" class="select_single_layout"  layout_id="<?php echo $layout->id; ?>" layout="<?php echo $layout->layout; ?>"> 
					<input class="popup_layout_checkbox" type="radio" name="product_main_image"  layout="<?php echo $layout->layout; ?>" id="cb<?php echo $layout->id; ?>" value="<?php echo $layout->id; ?>"  <?php echo ($i == 1) ? 'checked=checked' : ''; ?> />
						<label for="cb<?php echo $layout->id; ?>">
							<p class="icon"><img src="<?php echo base_url().'assets_admin/popup_builder/images/layouts/'.$layout->layout_img; ?>" ></p>
							<p class="label"><?php echo $layout->title; ?></p>
						</label>
					</a>
					
				</div>
				<?php $i++; } } ?>
				
				<!--<div class="col-sm-6  float-left single_layout">
					<a href="javascript:void(0)" class="select_single_layout"  layout_id=""> 
					<input type="radio" class="popup_layout_checkbox" name="product_main_image" id="cb0" value=""  />
						<label for="cb0">
							<p class="icon"><img src="<?php echo base_url().'assets_admin/popup_builder/images/layouts/custom_template.png'; ?>" ></p>
							<p class="label">Custom Template</p>
						</label>
					</a>
					
					
				</div> -->
			</div>
			
			<div class="col-sm-12 float-left popup_footer">
				<div class="col-sm-12 ">
					<div class="row normal_boxes">
					
						<!--<div class="col-sm-12 float-left">
							<h6 class="input_label">Layout Title</h6>
						</div>--->
						<div class="col-sm-12 float-left input_layout_title_box">
							<input type="text" class="input_layout_title" name="layout_title" value="" placeholder="Enter Pop Up Name" style="width:100%">
							<p class="layout_title_error_msg" style="display:none">Please enter pop up name</p>
						</div>
					</div>
				</div>
				
				<div class="continue_btn_box">
					<a href="javascript:void(0)" class="continue_with_layout_btn">Continue with this Template</a>
				</div>
			</div>
			
		</div>
	</div>