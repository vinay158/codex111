<?php 

	if($res == 1){
		
		 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
		$is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
	
		$muuri_board_cls = ($is_mobile_and_tablet == 1 || $is_tablet_device == 1) ? 'board-item muuri-item muuri-item-shown ' : '';
		
?>

<?php if($form_request_type == "add" || $is_duplicate == 1){ ?>
<li   id="menu_<?=$block_unique_id?>" class="<?php echo $muuri_board_cls; ?> little_row_<?=$block_unique_id;?> az-contact-info-header" record_id="<?=$block_unique_id; ?>">
<?php } ?>
															
			<div class="manager-item media">
			<a href="javascript:void(0)"  class="edit_block"  block_type="<?php echo $block_type; ?>" block_unique_id="<?php echo $block_unique_id; ?>">
				<div style="float:left" >
					
					<div class="icon"><img src="<?php echo base_url(); ?>assets_admin/popup_builder/images/block_icons/<?php echo $block_type_detail['icon'] ?>" style="background-color:<?php echo $block_type_detail['bg_color_code'] ?>;border: 3px solid <?php echo $block_type_detail['color_code'] ?>;"></div>	
					<h4 class="label little_row_heading_<?=$block_unique_id?>"><?=$block_name;?>  <span class="hidden_block" style="display:<?php echo (isset($is_hidden_block) && $is_hidden_block == 1) ? 'block' : 'none';  ?>"><i class="fa-regular fa-eye-slash"></i></span></h4>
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
								<a href="javascript:void(0)" class="dropdown-item edit_block"  block_type="<?php echo $block_type; ?>"  block_unique_id="<?php echo $block_unique_id; ?>" block_side_type="<?php echo $block_side_type; ?>" layout_template_type="<?php echo $layout_template_type; ?>">
								<p>Edit <span><i class="fa-regular fa-pen-to-square"></i></span></p>
							</a>
							</li>
							
							<li>
								<a href="javascript:void(0)" class="dropdown-item duplicate_block" block_unique_id="<?php echo $block_unique_id; ?>" block_side_type="<?php echo $block_side_type; ?>" layout_template_type="<?php echo $layout_template_type; ?>">
								<p>Duplicate <span><i class="fa-regular fa-copy"></i></span></p>
							</a>
							</li>
							<li>
								<a href="javascript:void(0)"  class="dropdown-item hide_block" block_unique_id="<?php echo $block_unique_id; ?>" is_block_hidden="<?php echo (isset($is_hidden_block) && $is_hidden_block == 1) ? 0 : 1;  ?>">
									<p class="hide_block">Hide <span><i class="fa-regular fa-eye-slash"></i></span></p>
									<p class="show_block" style="display:none">Show <span><i class="fa-regular fa-eye"></i></span></p>
								</a>
							</li>
							<li>
								<a href="javascript:void(0)"  class="dropdown-item delete_block" block_unique_id="<?php echo $block_unique_id; ?>">
									<p>Delete <span><i class="fa-solid fa-trash-can"></i></span></p>
								</a>
							</li>
						  </ul>
						</div>
						
						<!--<i class="action_btn fas fa-ellipsis-v"></i>
						<nav class="az-menu-sub">
						<?php //if($form_request_type == "edit"){ ?>
							<a href="javascript:void(0)" class="edit_block"  block_type="<?php echo $block_type; ?>"  block_unique_id="<?php echo $block_unique_id; ?>">
								<p>Edit <span><i class="fa-regular fa-pen-to-square"></i></span></p>
							</a>
							<a href="javascript:void(0)" class="duplicate_block" block_unique_id="<?php echo $block_unique_id; ?>">
								<p>Duplicate <span><i class="fa-regular fa-copy"></i></span></p>
							</a>
						<?php //} ?>
						
							<a href="javascript:void(0)"  class="hide_block" block_unique_id="<?php echo $block_unique_id; ?>" is_block_hidden="<?php echo (isset($is_hidden_block) && $is_hidden_block == 1) ? 0 : 1;  ?>">
								<p class="hide_block">Hide <span><i class="fa-regular fa-eye-slash"></i></span></p>
								<p class="show_block" style="display:none">Show <span><i class="fa-regular fa-eye"></i></span></p>
							</a>
							<a href="javascript:void(0)"  class="delete_block" block_unique_id="<?php echo $block_unique_id; ?>">
								<p>Delete <span><i class="fa-solid fa-trash-can"></i></span></p>
							</a>
						</nav> -->
					</span>  
				</div>
			</div>
			
			<textarea name="block_form_data[<?php echo $block_unique_id; ?>][data]" style="display:none"><?php echo $block_form_data; ?></textarea>
			<input type="hidden" name="block_form_data[<?php echo $block_unique_id; ?>][block_type]" value="<?php echo $block_type; ?>">
			<input type="hidden" class="is_block_hidden_<?php echo $block_unique_id; ?>" name="block_form_data[<?php echo $block_unique_id; ?>][is_block_hidden]" value="<?php echo isset($is_hidden_block) ? $is_hidden_block : 0; ?>">
	
	<?php if($form_request_type == "add" || $is_duplicate == 1){ ?>
		</li>
	<?php } ?>
		
<?php } ?>