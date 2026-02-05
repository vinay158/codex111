<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->

<!----- Include Blog Panel Body ---------------->
<script src="js/ckeditor_full/ckeditor.js"></script>
<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>

<style>
.manager-items .manager-item{min-height: 49px !important;}
.attribute_value_popup .modal-dialog{max-width: 27.4%;}
.attribute_value_popup .gen-holder{display: block;}
.attribute_value_popup .save_full_row_add_btn{width: 100%;margin-bottom: -15%;}
.edit-form .main-content-label{font-size: 14px;}

</style>

<div class="az-content-body-left advanced_page custom_full_page academy_gallery_page sparkpost_mail_flow_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?=$title?> Manager</h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
	  

<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">

	<div class="gen-panel">

		
		<div class="panel-body">

		<div class="panel-body-holder">

		<div class="form-holder">

<div class="mb-3 main-content-label page_main_heading"><?=$title?> Manager</div>

	

<form action="<?=base_url()?>admin/product_attributes/add_attribute" method="post">
	<div class="row row-xs align-items-center duplicate_academy_gallery_box">
	<div class="col-md-4 ">
		
		<input type="text" class="field" name="title" value="" placeholder="Attribute Name">
	</div>
	<div class="col-md-2 ">
		<input type="submit" name="update" value="Save" class="btn-save" style="margin-top:0px !important;width:200px !important"   />
	</div>
	</div>
</form>
	
	</div>

	</div>

	</div>

</div>
</div>
</div>
</div>
	
<div class="az-content-body-left advanced_page custom_full_page academy_gallery_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?=$title?> Manager</h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
	  

<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">

	<div class="gen-panel">
<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->
<!--<h1 > &nbsp;&nbsp; </h1>-->	
<?php 
	if(!empty($product_attributes)){
		$i = 1;
		foreach($product_attributes as $product_attribute){
			
			$this->db->order_by("pos", "ASC");
			$product_attribute_values = $this->query_model->getbySpecific("tbl_product_attribute_values", "attribute_id", $product_attribute->id);
			
?>
<div class="panel-body" style="padding-bottom: 0px;">
				<div class="panel-body-holder manager">
					<div class="form-holder">

					<form action="<?=base_url()?>admin/product_attributes/edit_attribute" method="post">
					
						<div class="mb-3 main-content-label page_main_heading">Attribute Name - 
						<span class="flow_title_<?php echo $product_attribute->id; ?> flow_text_title"><?php echo $product_attribute->title; ?></span>
						<input type="text" value="<?php echo $product_attribute->title; ?>" class="flow_title_edit_input flow_title_input_<?php echo $product_attribute->id; ?>"  flow_id="<?php echo $product_attribute->id; ?>" style="display:none">
						<a href="javascript:void(0)" class="flow_title_edit" flow_id="<?php echo $product_attribute->id; ?>"><i class="fas fa-edit "></i></a>
						
						 <span style="float:right"><a href="<?php echo base_url().'admin/product_attributes/delete_attribute/'.$product_attribute->id ?>" class="delete_row_btn"  onclick="return confirm('Are you sure you want to delete this Attribute?')"> Delete Attribute</a></span></div>
					
				<!--	<div class="form-light-holder  row row-xs align-items-center ">
						<div class="col-md-3">
							<h1>Attribute Title</h1>
					        <input type="text" name="title" required="" value="<?= !empty($product_attribute)? $product_attribute->title:''; ?>" class="field full_width_input" style="" />&nbsp;
						</div>
						<div class="col-md-1"></div>
						<div class="col-md-2">
							<h1>Published ?</h1>
							<div class="form-light-holder academy_section_<?php echo $product_attribute->id ?>  mobile_on_off_btn">
								
								<a id="" class="academy_section_checkbox_<?php echo $product_attribute->id ?> <?php if(!empty($product_attribute) && $product_attribute->published ==1){ echo "check-on"; }else { echo "check-off";} ?>"></a>
							<input type="hidden" value="<?php if(!empty($product_attribute) && $product_attribute->published ==1){ echo 1; }else { echo 0;} ?>" name="published" class="academy_section_hidden_cb_<?php echo $product_attribute->id ?>" />

						</div>
						</div>
						<div class="col-md-2">
							<input type="hidden" value="<?php echo $product_attribute->id ?>" name="product_attribute_id" >
							<input type="submit" name="update" value="Update" class="btn-save" />
						</div>
						</div> --->

				</div>


					</form>
					
					<script>
							/*$(document).ready(function(){
								
								$(".academy_section_<?php echo $product_attribute->id ?> .academy_section_checkbox_<?php echo $product_attribute->id ?>").click(function(){

								if($(this).hasClass("check-on")){

									$(this).removeClass("check-on");

									$(this).addClass("check-off");

									$(this).parents(".form-light-holder").children(".academy_section_hidden_cb_<?php echo $product_attribute->id ?>").val("0");
								}

								else{

									$(this).removeClass("check-off");

									$(this).addClass("check-on");

									$(this).parents(".form-light-holder").children(".academy_section_hidden_cb_<?php echo $product_attribute->id ?>").val("1");
									

								}

								});
							})*/
						</script>
		</div>
		</div>


					<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->
<!--<h1 > &nbsp;&nbsp; </h1>-->


<div class="program_full_detail page-section new_lisiting_block default_template" id="AlternatingFullWidth">

				<!--<div class="mb-3 main-content-label" >Virtual Training Class Types</div>-->
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<!---<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div>--->
					
				</div>
				
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							<div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5">Attribute Values<?php //echo $product_attribute->title; ?></h4>
								  <p>You have <span class="total_alternating_full_width_row_<?php echo $product_attribute->id ?>"><?php echo !empty($product_attribute_values) ? count($product_attribute_values) : 0; ?></span> entries</p>
								</div>
								<div>
								<!-- <a href="admin/<?=$link_type?>/add/<?=$this->uri->segment(4);?>/<?=$product_attribute->id;?>" class="button_class btn btn-indigo ">Add New</a>-->
								<a href="javascript:void(0)" class="button_class btn btn-indigo  full_alternate_popup" data-toggle="modal" data-target="#fullAlternatePopup" action_type="add" product_attribute_id="<?php echo $product_attribute->id ?>" attribute_title="<?php echo $product_attribute->title; ?>" item_id="" table_name="tbl_product_attribute_values" form_type="full_width_row">Add Attribute Value</a>
								</div>
							  </div>
<?php 
	$muuri_board_cls = '';
	if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ 
		
		$muuri_board_cls = 'board-item muuri-item muuri-item-shown ';
?>			
			<div class=" filter-cont muuri_sort<?php echo ($i != 1) ? '_'.$i : ''; ?>" style="text-align: center; width:auto">
<ul class="board <?php echo ($i != 1) ? 'board_'.$i : ''; ?> muuri alternating_full_width_row_<?php echo $product_attribute->id ?>"  style="width: auto;" table_name="tbl_product_attribute_values">
  <div class="" >
        <div class="board-column-content" >
<?php }else { ?>							  
		<ul class="ajax_record_sortable alternating_full_width_row_<?php echo $product_attribute->id ?>"  table_name="tbl_product_attribute_values" >
<?php } ?>
				<?php
				$sr_testimonials=0; 
								
				if(!empty($product_attribute_values)):
				 foreach($product_attribute_values as $row):
				 $sr_testimonials++;
					
					
				?>


						<li   id="menu_<?=$row->id?>" class="<?php echo $muuri_board_cls; ?> full_width_row_<?=$row->id?> az-contact-info-header" record_id="<?=$row->id?>">
							<div class="manager-item media">
								<div style="float:left;">
									<div class="badge-no"><?=$sr_testimonials?>. </div>
									
									
									<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?php echo $row->title;?> </a></h4>
								</div>
								<div class="manager-item-opts">
								
								
							<nav class="nav">
								 
								<!--  <a href="admin/<?=$link_type?>/edit/<?=$row->id."/".$this->uri->segment(4); ?>" class="badge badge-primary">Edit</a>--->
								
								  <a href="javascript:void(0)" class="badge badge-primary  full_alternate_popup" data-toggle="modal" data-target="#fullAlternatePopup" action_type="edit" product_attribute_id="<?php echo $product_attribute->id ?>"  attribute_title="<?php echo $product_attribute->title; ?>"  item_id="<?=$row->id;?>"  table_name="tbl_product_attribute_values" form_type="full_width_row">Edit</a>
								  
										<a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbl_product_attribute_values" item_title="<?=$row->title;?>" section_type="full_width_row_<?php echo $product_attribute->id; ?>">Delete</a>
										
										<a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="tbl_product_attribute_values"  is_new="0">
									<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->published == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->published == 1) ? 0 : 1;?>"><span></span>
									<input type="hidden" name="publish_type" value="<?php echo ($row->published == 1) ? 0 : 1;?>" class="publish_type" />
									</div></a>
							</nav>



								</div>
							</div>
						</li>
						
						
						
	<?php endforeach;?>								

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

		<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />		
				
							
							
					</div>
				</div>
			</div>
	</div>

	</div>	
	<?php $i++; } } ?>
		</div>
	</div>



</div>	
</div>			
</div>
</div>
</div>
</div>
</div>


	<!--------- end modal for category -------------->
	
	<!------- include modal for category ----------->
	<?php $this->load->view("admin/include/confirmation-modal"); ?>
	<!--------- end modal for category -------------->
	
<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>
	<script src="<?=base_url();?>assets_admin/js/muuri.min.js"></script>
	<?php 
		if(!empty($product_attributes)){
			for($i = 1; $i <= count($product_attributes); $i++){
	?>
	<script src="<?=base_url();?>assets_admin/js/muuri_list_multiple_sortable<?php echo ($i > 1) ? '_'.$i : ''; ?>.js"></script>
		<?php } } ?>
<?php } ?>
<!--------- end of include --------------->


<script>

	$(document).ready(function(){
		
	
		$('body').on('click','.full_alternate_popup', function(){
			
			var action_type = $(this).attr('action_type');
			var item_id = $(this).attr('item_id');
			var product_attribute_id = $(this).attr('product_attribute_id');
			var table_name = $(this).attr('table_name');
			var form_type = $(this).attr('form_type');
			var attribute_title = $(this).attr('attribute_title');
			
			$('#fullAlternatePopup').find('.modal-title').html(action_type + ' Attribute Value ( '+attribute_title+' )');
			
			
			$.ajax({

					url : 'admin/product_attributes/ajax_product_attribute_value',
					type : 'POST',
					data :{action_type : action_type,product_attribute_id:product_attribute_id, item_id : item_id,table_name:table_name,form_type:form_type},
					success:function(data){
						$('#form_alternate_popup').html(data);
						
					}

			});
			
			
				
		})
		
		$('body').on('keyup','.required_field', function(){
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
		
		$('body').on('change','.required_field', function(){
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
		
		$('body').on('click','.save_full_row_add_btn', function(){
			
			$('.form_error_msg').hide();
			var error = 0;
			$.each($('.required_field'),function(){
				var check = $(this).val();
				if(check == '') {
					$(this).css('border','1px solid red');
					error = 1;
				}
			})
			
			if(error == 0){
				
				var formData = $('#fullAlternateAddForm').serialize();
				
				$.ajax({ 					
					type: 'POST',						
					url : 'admin/product_attributes/ajax_save_product_attribute_value',
					dataType : 'json',
					data: { formData : formData}					
					}).done(function(data){ 
					
					if(data.res == 1){
						
						if(data.form_action == "add"){
							
							var form_type = data.form_type;
							var attribute_id = data.attribute_id;
							var total_numbers = $('.alternating_'+form_type+'_'+attribute_id+' li').length;
							var new_number = 1;
							if(new_number > 0){
								new_number = parseInt(total_numbers) + 1;
							}
							
							var total_record = $('.total_alternating_'+form_type).html();
							total_record = parseInt(total_record) + 1; 
							$('.total_alternating_'+form_type).html(total_record);
							
							$('.alternating_'+form_type+'_'+attribute_id).append('<li id="menu_'+data.id+'" class="'+form_type+'_'+data.id+'   az-contact-info-header ui-sortable-handle "><div class="manager-item media"><div style="float:left;"><div class="badge-no">'+new_number+'.</div><h4 class="'+form_type+'_heading_'+data.id+'"><a href="javascript:void(0)">'+data.title+'</a></h4></div><div class="manager-item-opts"><nav class="nav"><a href="javascript:void(0)" class="badge badge-primary  full_alternate_popup" data-toggle="modal" data-target="#fullAlternatePopup" action_type="edit" product_attribute_id="'+data.attribute_id+'" attribute_title="'+data.product_attribute_title+'"  item_id="'+data.id+'" table_name="'+data.table_name+'" form_type="'+form_type+'">Edit</a><a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="'+data.id+'" table_name="'+data.table_name+'" item_title="'+data.title+'" section_type="'+form_type+'">Delete</a><a href="javascript:void(0)" id="unpub_'+data.id+'" class="ajax_record_publish" table_name="'+data.table_name+'" is_new="1"><div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn on" publish_type="0"><span></span><input type="hidden" name="publish_type" value="0" class="publish_type"></div></a></nav></div></div></li>');
							
							
							$('#fullAlternatePopup').modal('hide');
							
							$('#responsePopup').find('.action_response_msg').html('Successfully added!');
						}else{
							//return false;
							var item_id = data.id;
							var form_type = data.form_type;
							
							$('.'+form_type+'_heading_'+item_id).find('a').html(data.title);
							
							$('#fullAlternatePopup').modal('hide');
							
							$('#responsePopup').find('.action_response_msg').html('Successfully updated!');
						
						}
						
						$('#responsePopup').modal('show');
						setTimeout(function() {$('#responsePopup').modal('hide');}, 3000);
						
					}
				});
				
			}else{
				$('.form_error_msg').show();
			}
			
				
		})
		
		
		$('body').on('click','.flow_title_edit',function(){
			var flow_id = $(this).attr('flow_id');
			
			$('.flow_title_input_'+flow_id).toggle('show');
			$('.flow_title_'+flow_id).toggle('hide');
			$(this).parent().toggleClass( "show_input_box" );
			
		})
		
		$('body').on('keyup','.flow_title_edit_input',function(){
			var attribute_id = $(this).attr('flow_id');
			var new_title = $(this).val();
			
			$.ajax({ 					
			type: 'POST',						
			url: "admin/product_attributes/update_attribute_title",						
			data: { attribute_id : attribute_id,title:new_title,'action':'update_title'}					
			}).done(function(msg){ 
			if(msg == 1){
				$('.flow_title_'+attribute_id).html(new_title);
			}
			else{
				alert("Oops! Something went wrong!");
				return false;
						
			}
		});
		})
		
	})
</script>
<div id="fullAlternatePopup" class="modal attribute_value_popup">
  <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
	<div class="modal-content modal-content-demo">
	  <div class="modal-header">
		<h6 class="modal-title"></h6>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		  <span aria-hidden="true">&times;</span>
		</button>
	  </div>
	  <form id="fullAlternateAddForm" action="" method="post" enctype="multipart/form-data">
	  <div id="form_alternate_popup"></div>
	  
	  </form>
	</div>
  </div><!-- modal-dialog -->
</div><!-- modal -->

<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
