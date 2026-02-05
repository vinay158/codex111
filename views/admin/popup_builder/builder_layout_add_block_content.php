<div class="modal-content block_types">
		<div class="row ">
		
			<div class="col-sm-12 float-left popup_header">
				
				<div class="col-sm-4 float-left">
					<a class="popup_model_close">Cancel</a>
				</div>
				<div class="col-sm-8 float-left">
					<p>Add Block</p>
				</div>
			</div>
			
			<div class="col-sm-12 float-left popup_content_block_lists">
		
				<?php 
					if(!empty($blocks)){ 
						foreach($blocks as $key => $block){
				?>
				<div class="col-sm-4 float-left single_block" block_type="<?php echo $key; ?>" block_side_type="<?php echo $block_side_type; ?>" layout_template_type="<?php echo $layout_template_type; ?>">
					<p class="icon"><img src="<?php echo base_url().'assets_admin/popup_builder/images/block_icons/'.$block['icon'] ?>"  style="background-color: <?php echo !empty($block['bg_color_code']) ? $block['bg_color_code'] : '#000'; ?>;border: 5px solid <?php echo !empty($block['color_code']) ? $block['color_code'] : '#000'; ?>;"></p>
					<p class="label"><?php echo $block['label']; ?></p>
				</div>
				<?php } } ?>
			</div>
			
		</div>
	</div>