<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->

<!----- Include Blog Panel Body ---------------->
<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>

<!--<script src="http://code.jquery.com/ui/1.9.0/jquery-ui.js"></script>-->


<div class="az-content-body-left advanced_page custom_full_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <!--<h2 class="az-dashboard-title"><?=$title?> Manager</h2>-->
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
			
<div class="gen-holder">
		
<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->
<h1 > &nbsp;&nbsp; </h1>


<div class="program_full_detail page-section new_lisiting_block default_template" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label" >User : <?=$title?></div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<!--<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div>-->
					
				</div>
				
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							<div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5"><?=$title?></h4>
								 <!-- <p>You have <span class="total_alternating_full_width_row"><?php echo !empty($order_email_templates) ? count($order_email_templates) : 0; ?></span> entries</p>-->
								</div>
								<div>
								<!-- <a href="admin/<?php echo $link_type; ?>/add-email-template" class="button_class btn btn-indigo ">Add Email Template</a> -->
								</div>
							  </div>


		<ul class=" alternating_full_width_row"  table_name="" >
			<?php
			$sr_testimonials=0; 
							
			if(!empty($order_email_templates)):
			 foreach($order_email_templates as $row):
			 $sr_testimonials++;
			?>


					<li   id="menu_<?=$row->id?>" class="<?php //echo $muuri_board_cls; ?> full_width_row_<?=$row->id?> az-contact-info-header" record_id="<?=$row->id?>">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$sr_testimonials?>. </div>
								
									
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?=$row->title;?> </a></h4>
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							 
							  <a href="admin/<?=$link_type?>/edit-email-template/<?=$row->id;?>" class="badge badge-primary">Edit</a>
							  
								<!--<a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbl_product_categories" item_title="<?=$row->title;?>" section_type="full_width">Delete</a>-->
									
								<!--	<a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="tbl_product_categories"  is_new="0">
								<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->published == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->published == 1) ? 0 : 1;?>"><span></span>
								<input type="hidden" name="publish_type" value="<?php echo ($row->published == 1) ? 0 : 1;?>" class="publish_type" />
								</div></a> --->
						</nav>



							</div>
						</div>
					</li>
<?php endforeach;?>								

<?php else: ?>

<?php endif;?>

</ul>

	<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />		
			
						
						
				</div>
			</div>
		</div>
</div>

</div>	

	</div>			

				
<div class="gen-holder">
		
<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->
<h1 > &nbsp;&nbsp; </h1>


<div class="program_full_detail page-section new_lisiting_block default_template" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label" >User : <?=$sms_title?></div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<!--<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div>-->
					
				</div>
				
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							<div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5"><?=$sms_title?></h4>
								  <!--<p>You have <span class="total_alternating_full_width_row"><?php echo !empty($order_sms_templates) ? count($order_sms_templates) : 0; ?></span> entries</p>-->
								</div>
								<div>
								<!-- <a href="admin/<?php echo $link_type; ?>/add-sms-template" class="button_class btn btn-indigo ">Add SMS Template</a>-->
								</div>
							  </div>


		<ul class=" alternating_full_width_row"  table_name="" >
			<?php
			$sr_testimonials=0; 
							
			if(!empty($order_sms_templates)):
			 foreach($order_sms_templates as $row):
			 $sr_testimonials++;
			?>


					<li   id="menu_<?=$row->id?>" class="<?php //echo $muuri_board_cls; ?> full_width_row_<?=$row->id?> az-contact-info-header" record_id="<?=$row->id?>">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$sr_testimonials?>. </div>
								
									
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?=$row->title;?> </a></h4>
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							 
							  <a href="admin/<?=$link_type?>/edit-sms-template/<?=$row->id;?>" class="badge badge-primary">Edit</a>
							  
								<!--	<a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbl_product_categories" item_title="<?=$row->title;?>" section_type="full_width">Delete</a>
									
									<a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="tbl_product_categories"  is_new="0">
								<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->published == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->published == 1) ? 0 : 1;?>"><span></span>
								<input type="hidden" name="publish_type" value="<?php echo ($row->published == 1) ? 0 : 1;?>" class="publish_type" />
								</div></a> --->
						</nav>



							</div>
						</div>
					</li>
<?php endforeach;?>								

<?php else: ?>

<?php endif;?>

</ul>

	<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />		
			
						
						
				</div>
			</div>
		</div>
</div>

</div>	

	</div>			


				
<div class="gen-holder">
		
<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->
<h1 > &nbsp;&nbsp; </h1>


<div class="program_full_detail page-section new_lisiting_block default_template" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label" >Admin : Order Email / SMS Templates</div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<!--<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div>-->
					
				</div>
				
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							<div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5">Order Email / SMS Templates</h4>
								  <p>You have <span class="total_alternating_full_width_row"><?php echo !empty($admin_order_templates) ? count($admin_order_templates) : 0; ?></span> entries</p>
								</div>
								<div>
								<!-- <a href="admin/<?php echo $link_type; ?>/add-sms-template" class="button_class btn btn-indigo ">Add SMS Template</a>-->
								</div>
							  </div>


		<ul class=" alternating_full_width_row"  table_name="" >
			<?php
			$sr_testimonials=0; 
							
			if(!empty($admin_order_templates)):
			 foreach($admin_order_templates as $row):
			 $sr_testimonials++;
			?>


					<li   id="menu_<?=$row->id?>" class="<?php //echo $muuri_board_cls; ?> full_width_row_<?=$row->id?> az-contact-info-header" record_id="<?=$row->id?>">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$sr_testimonials?>. </div>
								
									
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?=$row->title;?>  - <?=$row->type;?></a></h4>
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							 <?php $link_url = ($row->type == "email") ? 'edit-email-template' : 'edit-sms-template'; ?>
							  <a href="admin/<?=$link_type?>/<?php echo $link_url; ?>/<?=$row->id;?>" class="badge badge-primary">Edit</a>
							  
						</nav>



							</div>
						</div>
					</li>
<?php endforeach;?>								

<?php else: ?>

<?php endif;?>

</ul>

	<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />		
			
						
						
				</div>
			</div>
		</div>
</div>

</div>	

	</div>			
	
</div>
</div>

		
</div>
</div>

<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>
<script src="<?=base_url();?>assets_admin/js/muuri.min.js"></script>
<script src="<?=base_url();?>assets_admin/js/muuri_list_sortable.js"></script>
<?php } ?>

<?php //$this->load->view("admin/include/conf_delete_item"); ?>

<!--------- end of include --------------->

<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
