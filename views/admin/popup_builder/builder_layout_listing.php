<?php if(!empty($popup_layouts)){ ?>
<div class="col-sm-12">
	<ul class="layout_list" style="">
		<?php 
			$i = 1;
			foreach($popup_layouts as $layout){ 
			
		?>
		
		<li   id="layout_<?=$layout->id?>" class=" az-contact-info-header" record_id="<?=$layout->id; ?>">
																	
					<div class="manager-item media">
					<a href="javascript:void(0)"  class="edit_layout" request_type="edit_layout" layout_id="<?php echo $layout->id; ?>">
						<div style="float:left" >
							<h4 class="label "><span class="number"><?php echo $i; ?>. </span><?php echo ucfirst($layout->title);?>  <!--<span class="publish_layout_icon" style="display:<?php echo ($layout->published == 1) ? 'block' : 'none'; ?>"><i class="fa-regular fa-eye"></i></span>--></h4>
							
						</div>
					</a>
					
					<div class="navigation_tabs">
						<div class="col-lg-2 nopadding float-left layout_edit_tab">
							<a href="javascript:void(0)" class="edit_layout custom_edit_layout_<?php echo $layout->id; ?>" request_type="edit_layout" layout_id="<?php echo $layout->id; ?>">
							Edit
								<!--<p>Edit <span><i class="fa-regular fa-pen-to-square"></i></span></p>-->
							</a>
						</div>
						<div class="col-lg-4 nopadding float-left layout_duplicate_tab">
							<a href="javascript:void(0)" class="duplicate_layout" layout_id="<?php echo $layout->id; ?>">
								Duplicate
							</a>
						</div>
						<div class="col-lg-3 nopadding float-left layout_delete_tab">
							<a href="javascript:void(0)"  class="delete_layout" layout_id="<?php echo $layout->id; ?>">
								Delete
							</a>
						</div>
						<div class="col-lg-3 nopadding float-left layout_publish_tab">
						
							<a href="javascript:void(0)" id="unpub_<?php echo $layout->id; ?>" block_unique_id="<?php echo $layout->id; ?>" class="ajax_toogle_btn" btn_type="published" is_new="0" unique_id="<?php echo $layout->id; ?>" input_type="published" block_type="" css_attribute="">
								<div class="az-toggle az-toggle-success  toogle_btn  <?php echo (isset($layout->published) && $layout->published == 1)  ? 'on' : ''; ?>" publish_type="<?php echo (isset($layout->published) && !empty($layout->published))  ? $layout->published : 0; ?>"><span></span>
								
									<input type="hidden" name="published" value="<?php echo (isset($layout->published) && !empty($layout->published))  ? $layout->published : 0; ?>" class="trigger_on_page_load_<?php echo $layout->id; ?>" />
								</div>
							</a>
						</div>
					</div>
					
					<!--	<div class="manager-item-opts">
							<span class="float-right">
								<i class="action_btn fas fa-ellipsis-v"></i>
								<nav class="az-menu-sub">
									<a href="javascript:void(0)" class="edit_layout custom_edit_layout_<?php echo $layout->id; ?>" request_type="edit_layout" layout_id="<?php echo $layout->id; ?>">
										<p>Edit <span><i class="fa-regular fa-pen-to-square"></i></span></p>
									</a>
									<a href="javascript:void(0)" class="duplicate_layout" layout_id="<?php echo $layout->id; ?>">
										<p>Duplicate <span><i class="fa-regular fa-copy"></i></span></p>
									</a>
									<a href="javascript:void(0)"  class="update_layout_status" layout_id="<?php echo $layout->id; ?>" is_layout_published="<?php echo ($layout->published == 1) ? 0 : 1; ?>">
										<p class="publish_layout" style="display:<?php echo ($layout->published == 1) ? 'none' :'block'; ?>">Publish <span><i class="fa-regular fa-eye"></i></span></p>
										<p class="unpublish_layout" style="display:<?php echo ($layout->published == 0) ? 'none' :'block'; ?>">Unpublish <span><i class="fa-regular fa-eye-slash"></i></span></p>
									</a>
									<a href="javascript:void(0)"  class="delete_layout" layout_id="<?php echo $layout->id; ?>">
										<p>Delete <span><i class="fa-solid fa-trash-can"></i></span></p>
									</a>
								</nav>
							</span>  
						</div>--->
					</div>
					
				</li>
		<?php $i++; } ?>	
	</ul>
</div>
<?php } ?>