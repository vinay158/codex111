<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>
<link rel="stylesheet" href="http://code.jquery.com/ui/1.9.0/themes/base/jquery-ui.css" />
<link rel="stylesheet" href="/resources/demos/style.css" />
<!--<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>-->
<!--<script type="text/javascript" src="themes/global/js/tiny_mce/tiny_mce.js"></script>
--><script src="http://code.jquery.com/jquery-1.8.2.js"></script>
<script src="http://code.jquery.com/ui/1.9.0/jquery-ui.js"></script>
<script src="js/ckeditor_full/ckeditor.js"></script>
<script>
	$(document).ready(function(){
		 CKEDITOR.replace(  'description', 
									{ customConfig : 'config.js' }
							);
		
	});
</script>
<style>
.photo_gallery_page .delete_image{border: 1px solid #ededed;background: #ededed;text-align: center;padding: 2px;margin: 0px 2px;cursor:pointer;margin-bottom: 15px;margin-top: 2px;border-radius: 5px;background: #e62e04;color: #fff;border: #e62e04;box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;}
.photo_gallery_page .show_thumb_img .c_show_img,.photo_gallery_page .images_box .c_show_img{float: left;margin-right: 10px;margin-top: 10px;}
.photo_gallery_page .show_thumb_img{padding: 5px;padding-left: 0px;}
.photo_gallery_page .show_thumb_img img{border: 2px solid #efefef;height:100px; width:100px}
.photo_gallery_page .uploaded_img_box{display: block ruby;}
.product_page .variant_sku .form-control,.product_page .variant_discount_percent_amount .form-control,.product_page .variant_discount_title .form-control{margin-top: -1px;}
.ErrorMessage {color:red}
</style>
<script language="javascript">
$(document).ready(function(){
$(".form-light-holder .checkbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$(this).parents(".form-light-holder").children(".hidden_cb").val("0");
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$(this).parents(".form-light-holder").children(".hidden_cb").val("1");
	}
})

$(".form-light-holder .varible_product_checkbox").click(function(){
	$('#combinationTable').css("width", "");
	$('#combinationTable').find('th').css("width", "");
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$(this).parents(".form-light-holder").children(".varible_product_hidden_cb").val("0");
		$('.simple_product_box').show();
		$('.varible_product_box').hide();
		
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$(this).parents(".form-light-holder").children(".varible_product_hidden_cb").val("1");
		$('.simple_product_box').hide();
		$('.varible_product_box').show();
	}
})

})
</script>
<script language="javascript">
$(document).ready(function(){
	$("#main_title").keyup(function(){
		$("#sef_title").html($(this).val());
	})


})
</script>

<div class="az-content-body-left  advanced_page custom_full_page photo_gallery_page product_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title">Edit: <?php echo $title; ?></h2>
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
<div class="mb-3 main-content-label page_main_heading">Edit: <?php echo $title; ?></div>
<form id="blog_form" action="" method="post" enctype="multipart/form-data">
<?php 
	if(isset($details)):
		
	$detail = $details[0];
?>



<div class="form-light-holder">
	<h1>Title</h1>
	<input type="text" name="title" value="<?php echo $this->query_model->getStrReplaceAdmin($detail->title); ?>" class="field full_width_input" required>
</div>


<div class="form-light-holder">
	<h1>Slug (URL Rewriting)</h1>
	<input type="text" value="<?php echo $detail->slug; ?>" name="slug" id="slug" class="field full_width_input" placeholder="Enter your slug here"/>
	</br></em>Note: Slug will automatically generate from product name if left blank</em>	
</div>

<?php if(!empty($product_categories)){ ?>
<div class="form-light-holder">
	<h1>Category</h1>
	<select name="category_id" id="window" class="field">
		<option value="0">-Select-</option>
		<?php foreach($product_categories as $category){ ?>
			<option value="<?php echo $category->id; ?>" <?php echo ($detail->category_id == $category->id) ? 'selected=selected' : ''; ?>><?php echo $category->title; ?></option>
		<?php } ?>
	</select>
</div>
<?php } ?>

<style>


</style>


<div class="form-light-holder  " style="overflow:auto;">
	<h1 style="padding-bottom: 5px;">Choose a Photo</h1>
		<div class="custom-file half_width_custom_file">
			<input type="file" field_name="1"  name="userfile" class="custom-file-input upload_img" id="customFile1"  accept="image/*" multiple />
			<label class="custom-file-label" for="customFile">Choose file</label>
		</div>
</div>
<div class="uploaded_img_box">
	<div class="show_thumb_img">
		<?php 
			if(!empty($selected_images)){
				$i = 1;
				foreach($selected_images as $selected_image){
					
					$img_url = base_url().'upload/products/'.$selected_image->image;
		?>
			<div class="c_show_img show_img_<?php echo $i; ?>">
				
				<a href="<?php echo $img_url; ?>"> <input type="radio" name="product_main_image" id="cb<?php echo $i; ?>" value="<?php echo $i; ?>" <?php echo ($selected_image->main_image == 1) ? 'checked=checked' : ''; ?> /><label for="cb<?php echo $i; ?>"><img src="<?php echo $img_url; ?>" width="100px"></label></a>
				
				<div class="delete_image" number="<?php echo $i; ?>"  file_name="<?php echo $selected_image->image; ?>" photo_gallery_id="<?php echo (!empty($detail) && !empty($detail->id)) ? $detail->id : 0; ?>">Delete</div>
				<input type="hidden" id="img_name_<?php echo $i; ?>" value="<?php echo $selected_image->image; ?>" name="photo_gallery[<?php echo $i; ?>]"  />
			</div>
			
		<?php
				$i++;
				}
			}
		?>
	
	</div>
</div>
<input type="hidden" class="total_single_image_upload" value="<?php echo !empty($selected_images) ? count($selected_images) : 0; ?>">

<div class="form-light-holder varible_product">
	<a id="is_varible_product" class="varible_product_checkbox <?php if($detail->is_varible_product==1) echo "check-on"; else echo "check-off";?>"></a>
	<h1 class="inline">Attributes Product</h1>
	<input type="hidden" value="<?=$detail->is_varible_product?>" name="is_varible_product" class="varible_product_hidden_cb" />
</div>


<div class="simple_product_box" style="display:<?php echo ($detail->is_varible_product == 0) ? 'block' : 'none'; ?>">
	<div class="form-light-holder d-md-flex ">
		<div class="adsUrl form-group">
			<h1> Base Price (<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?>)</h1>
			<div class="price-validate">
				<input type="text" value="<?=$detail->price;?>" name="price" id="product_base_amount" class="field " placeholder="Enter Amount" error_class="error_product_base_amount"  />
				<br/>
				<span>"Please enter the amount in decimal form.  <br/>Do not use any characters such as "<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?>". Example: "49.99"."</span>
				<div class="ErrorMessage error_product_base_amount"></div> 
			</div>
		</div>
		<div class="linkTarget form-group">
			<h1> Qty</h1>
			<div class="price-validate">
				<input type="text" value="<?=$detail->qty;?>" name="qty" id="product_qty" class="field " placeholder="Enter Amount" error_class="error_product_qty"  />
				<br/>
				<span>"Please enter the Qty in decimal form.</span>
				<div class="ErrorMessage error_product_qty"></div> 
			</div>
			<?php 
				if($sales_report['is_varible_product'] == 0 && !empty($sales_report['total_sale'])){ 
				$num_of_sale = $sales_report['total_sale'];
			?>
			<p>Qty Num of Sale : <?php echo $num_of_sale; ?></p>
			<p>Qty (sold + pending) : <?php echo $num_of_sale + str_replace('-','',$detail->qty); ?></p>
			<?php } ?>
		</div>
	</div>
	<?php if(isset($product_tax[0]->is_product_discount_apply) && $product_tax[0]->is_product_discount_apply == 1 && $product_tax[0]->product_discount_type =="discount_on_per_product"){?>
	<div class="form-light-holder d-md-flex ">
		<div class="adsUrl form-group">
			<h1> Discount Percentage ( % ) </h1>
			<div class="price-validate">
				<input type="text" value="<?=$detail->discount_percent;?>" name="discount_percent" id="product_discount_amount" class="field " placeholder="Enter Amount" error_class="error_product_discount_amount"  />
				<br/>
				<span>"Please enter the amount in decimal form.  <br/>Do not use any characters such as "<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?>". Example: "49.99"."</span>
				<div class="ErrorMessage error_product_discount_amount"></div> 
			</div>
			
		</div>
		<div class="linkTarget form-group">
			
			<h1> Discount Title</h1>
			<div class="price-validate">
				<input type="text" value="<?=$detail->discount_title;?>" name="discount_title" id="product_discount_title" class="field " placeholder="Enter Discount Title" />
				
			</div>
		</div>
	</div>
	<?php } ?>
	
	<div class="form-light-holder d-md-flex ">
		<div class=" form-group">
			<h1> SKU</h1>
			<div class="price-validate">
				<input type="text" value="<?=$detail->sku;?>" name="sku" id="" class="field " placeholder="Product SKU"   />
			</div>
		</div>
	</div>
	
</div>


<div class="varible_product_box"  style="display:<?php echo ($detail->is_varible_product == 1) ? 'block' : 'none'; ?>">

	<?php 
		if(!empty($product_attributes)){ 
			$selected_attributes = (!empty($detail->attributes)) ? json_decode($detail->attributes, true) : '';
			
	?>
		<div class="form-light-holder product_attributes_list" style="">
			<div class="row row-xs align-items-center">
			<?php foreach($product_attributes as $attribute){ ?>
				<div class="col-md-2">
					<label class="ckbox">
						<input type="checkbox" class="product_attributes" name="attributes[<?php echo $attribute->id; ?>]" value="<?php echo $attribute->id; ?>" <?php echo (!empty($selected_attributes) && in_array($attribute->id,$selected_attributes)) ? 'checked=checked' : ''; ?>><span><?php echo $attribute->title; ?></span></label>&nbsp;&nbsp; 
				</div>
			<?php } ?>
			</div>
		</div>
		
		<div class="col-sm-12 col-xl-12 nopadding table_scroll_overflow combination_table_box">
			
			<table id="combinationTable" class="table">
              <thead>
                  <tr>
					  <?php foreach($product_attributes as $attribute){ ?>
					  <th  class="product_attribute_<?php echo $attribute->id; ?>" style="width:150px"><?php echo $attribute->title; ?></th>
					  <?php } ?>
                      <th style="width:100px">Qty</th>
                      <th style="width:100px">Num of Sale</th>
                      <th style="width:100px">Qty (sold + pending)</th>
                      <th style="width:100px">Price <?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?></th>
					  <?php if(isset($product_tax[0]->is_product_discount_apply) && $product_tax[0]->is_product_discount_apply == 1 && $product_tax[0]->product_discount_type =="discount_on_per_product"){?>
					  
                      <th style="width:100px">Discount %</th>
                      <th style="width:100px">Discount Title</th>
					  <?php } ?>
                      <th style="width:100px">SKU</th>
                      <th>Action</th>
                  </tr>
              </thead>
              <tbody  id="userResults">
				<?php 
					if(!empty($product_variants)){
						$i = 100;
						foreach($product_variants as $product_variant){
							
							$attribute_value_ids = !empty($product_variant->attribute_value_ids) ? json_decode($product_variant->attribute_value_ids, true) : '';
							
				?>
					<tr class="" >
						<?php foreach($product_attributes as $attribute){ ?>
						  <th class="product_attribute_<?php echo $attribute->id; ?>">
							<?php 
								$attribute_values = $this->custom_functions_model->get_product_attribute_values($attribute->id);
								if(!empty($attribute_values)){
									//echo $attribute_value_ids[$attribute->id]; die;
							?>
									<select class="form-control" name="product_combination[<?php echo $i; ?>][attribute][<?php echo $attribute->id; ?>]">
										<option value="">-Select <?php echo $attribute->title; ?>-</option>
										<?php foreach($attribute_values as $key => $attribute_value){ ?>
											<option value="<?php echo $key; ?>" <?php echo (isset($attribute_value_ids[$attribute->id]) && $attribute_value_ids[$attribute->id] == $key) ? 'selected=selected' : ''; ?>><?php echo $attribute_value; ?></option>
										<?php } ?>
									</select>
							<?php } ?>
						  </th>
						  <?php } ?>
						<td class="variant_qty"><input type="text" class="form-control input_variant_qty"  name="product_combination[<?php echo $i; ?>][qty]" placeholder="Qty" value="<?php echo $product_variant->qty; ?>" style="width:100px"></td>
						<?php 
							$num_of_sale = 0;
							if($sales_report['is_varible_product'] == 1 && !empty($sales_report['variant_solds'][$product_variant->id])){
								$num_of_sale = $sales_report['variant_solds'][$product_variant->id];
							} 
						?>
						<td class="variant_num_of_sale"><p><?php echo $num_of_sale; ?></p></td>
						<td class="variant_total_qty"><p><?php echo $num_of_sale + $product_variant->qty; ?></p></td>
						<td class="variant_price"><input type="text" class="form-control input_variant_price"  name="product_combination[<?php echo $i; ?>][price]" placeholder="Price"  value="<?php echo $product_variant->price; ?>" style="width:100px">
							<input type="hidden" name="product_combination[<?php echo $i; ?>][id]" value="<?php echo $product_variant->id; ?>">
						</td>
						
						<?php if(isset($product_tax[0]->is_product_discount_apply) && $product_tax[0]->is_product_discount_apply == 1 && $product_tax[0]->product_discount_type =="discount_on_per_product"){?>
						
						<td class="variant_discount_percent_amount"><input type="text" class="form-control input_variant_discount_percent_amount"  name="product_combination[<?php echo $i; ?>][discount_percent]" placeholder="Discount Percent"  value="<?php echo $product_variant->discount_percent; ?>" style="width:100px">
						</td>
						<td class="variant_discount_title"><input type="text" class="form-control input_variant_discount_title"  name="product_combination[<?php echo $i; ?>][discount_title]" placeholder="Discount Title"  value="<?php echo $product_variant->discount_title; ?>" style="width:100px">
						</td>
						
						
						<?php } ?>
						
						<td class="variant_sku"><input type="text" class="form-control input_variant_sku"  name="product_combination[<?php echo $i; ?>][sku]" placeholder="SKU" value="<?php echo $product_variant->sku; ?>" style="width:150px"></td>
						
						<td class="variant_delete">
							<?php if($i > 100){ ?>
								<a href="javascript:void(0)" class="delete_combination" variant_id="<?php echo $product_variant->id; ?>"><i class="fa fa-close"></i>
							<?php } ?>
						</td>
					 </tr> 
				<?php $i++; } }else{ ?>
                 <tr class="" >
					<?php foreach($product_attributes as $attribute){ ?>
					  <th class="product_attribute_<?php echo $attribute->id; ?>">
						<?php 
							$attribute_values = $this->custom_functions_model->get_product_attribute_values($attribute->id);
							if(!empty($attribute_values)){
						?>
								<select class="form-control" name="product_combination[1][attribute][<?php echo $attribute->id; ?>]">
									<option value="">-Select <?php echo $attribute->title; ?>-</option>
									<?php foreach($attribute_values as $key => $attribute_value){ ?>
										<option value="<?php echo $key; ?>"><?php echo $attribute_value; ?></option>
									<?php } ?>
								</select>
						<?php } ?>
					  </th>
					  <?php } ?>
					<td class="variant_qty"><input type="text" class="form-control input_variant_qty"  name="product_combination[1][qty]" placeholder="Qty"  style="width:100px"></td>
					<td class="variant_num_of_sale"><p>-</p></td>
						<td class="variant_total_qty"><p>-</p></td>
					<td class="variant_price"><input type="text" class="form-control input_variant_price"  name="product_combination[1][price]" placeholder="Price" style="width:100px">
						<input type="hidden" name="product_combination[1][id]" value="">
					</td>
					<?php if(isset($product_tax[0]->is_product_discount_apply) && $product_tax[0]->is_product_discount_apply == 1 && $product_tax[0]->product_discount_type =="discount_on_per_product"){?>
						
						<td class="variant_discount_percent_amount"><input type="text" class="form-control input_variant_discount_percent_amount"  name="product_combination[1][discount_percent]" placeholder="Discount Percent"  value="" style="width:100px">
						</td>
						<td class="variant_discount_title"><input type="text" class="form-control input_variant_discount_title"  name="product_combination[1][discount_title]" placeholder="Discount Title"  value="" style="width:100px">
						</td>
						
						
						<?php } ?>
					<td class="variant_sku"><input type="text" class="form-control input_variant_sku"  name="product_combination[1][sku]" placeholder="SKU" value="" style="width:150px"></td>
					
					<td>&nbsp;</td>
				 </tr> 
				<?php } ?>

				<tr class="colne_combination" style="display:none">
					<?php foreach($product_attributes as $attribute){ ?>
					  <th class="product_attribute_<?php echo $attribute->id; ?>">
						<?php 
							$attribute_values = $this->custom_functions_model->get_product_attribute_values($attribute->id);
							if(!empty($attribute_values)){
						?>
								<select class="form-control" name="product_combination[custom_key][attribute][<?php echo $attribute->id; ?>]">
									<option value="">-Select <?php echo $attribute->title; ?>-</option>
									<?php foreach($attribute_values as $key => $attribute_value){ ?>
										<option value="<?php echo $key; ?>"><?php echo $attribute_value; ?></option>
									<?php } ?>
								</select>
						<?php } ?>
					  </th>
					  <?php } ?>
					<td  class="variant_qty"><input type="text" class="form-control input_variant_qty"  name="product_combination[custom_key][qty]" placeholder="Qty" style="width:100px"></td>
					<td class="variant_num_of_sale"><p>-</p></td>
					<td class="variant_total_qty"><p>-</p></td>
					<td class="variant_price"><input type="text" class="form-control input_variant_price"  name="product_combination[custom_key][price]" placeholder="Price" style="width:100px">
					<input type="hidden" name="product_combination[custom_key][id]" value="">
					</td>
					<?php if(isset($product_tax[0]->is_product_discount_apply) && $product_tax[0]->is_product_discount_apply == 1 && $product_tax[0]->product_discount_type =="discount_on_per_product"){?>
						
						<td class="variant_discount_percent_amount"><input type="text" class="form-control input_variant_discount_percent_amount"  name="product_combination[custom_key][discount_percent]" placeholder="Discount Percent"  value="" style="width:100px">
						</td>
						<td class="variant_discount_title"><input type="text" class="form-control input_variant_discount_title"  name="product_combination[custom_key][discount_title]" placeholder="Discount Title"  value="" style="width:100px">
						</td>
						
						
						<?php } ?>
					<td class="variant_sku"><input type="text" class="form-control input_variant_sku"  name="product_combination[custom_key][sku]" placeholder="SKU" value="" style="width:150px"></td>
					<td class="variant_delete"><a href="javascript:void(0)" class="delete_combination"><i class="fa fa-close"></i></td>
				 </tr> 
              </tbody>
            </table>
			
			<a href="javascript:void(0)" class="btn btn-outline-light AddMoreButton add_new_combination">Add New Variant</a>
		</div>
	<?php } ?>
</div>

<?php if(isset($product_tax[0]->is_tax_apply) && $product_tax[0]->is_tax_apply == 1 && $product_tax[0]->tax_type =="tax_on_per_product"){?>
	<div class="form-light-holder" style="">
	<h1>Tax %</h1>
	<div class="price-validate">
		<input type="text" value="<?=$detail->tax;?>" name="tax" id="product_tax" class="field " placeholder="Enter Tax Percent" error_class="error_product_tax"  />
		<br/>
		<span>"Please enter the Tax in decimal form.</span>
		<div class="ErrorMessage error_product_tax"></div> 
	</div>
	</div>
<?php } ?>
<div class="form-light-holder" style="">
	<h1>Description</h1>
	<textarea name="description" class="ckeditor" id="description"><?=$detail->description?></textarea>
	
</div>
<div class="form-light-holder" style="">
<h1>Meta Title</h1>
	<textarea name="meta_title" id="frm-text"><?=$detail->meta_title?></textarea>
	
</div>

<div class="form-light-holder" style="">
<h1>Meta Description</h1>
	<textarea name="meta_desc" id="frm-text" rows="3"><?=$detail->meta_desc?></textarea>
	<br />Enter a brief description of this entry for Search Engines.
    
</div>
<div class="form-light-holder mobile_on_off_btn">
	<a id="published" class="checkbox <?php if($detail->published==1) echo "check-on"; else echo "check-off";?>"></a>
	<h1 class="inline">Publish This</h1>
	<input type="hidden" value="<?=$detail->published?>" name="publish" class="hidden_cb" />
</div>

<div class="form-white-holder" style="padding-bottom:20px;">
	<input type="submit" name="update" value="Save" class="btn-save" style="float:left;" />
</div>
<?php endif; ?>
</form>

		
		</div>
		</div>
		</div>
	</div>
	</div>
	
	</div>
</div>
</div>
</div>


<script>
$(window).load(function(){
	$.each($('.product_attributes'),function(){
		var attribute_id = $(this).val();
		if ($(this).prop('checked')==true){ 
			$('.product_attribute_'+attribute_id).show();
			
		}else{
			$('.product_attribute_'+attribute_id).find('select').val('');
			$('.product_attribute_'+attribute_id).hide();
			
		}
	})
})
$(document).ready(function(){
	$('body').on('click','.product_attributes',function(){
		var is_attribute_applied = 0;
		var is_multiple_checked = 0;
		$.each($('.product_attributes'),function(){
			var attribute_id = $(this).val();
			if ($(this).prop('checked')==true){ 
				is_multiple_checked = 1;
			}else{
				
			}
		})
		
		if(is_multiple_checked == 1){
			$.each($('.product_attributes'),function(){
				var attribute_id = $(this).val();
				if ($(this).prop('checked')==true){ 
					
					$('.product_attribute_'+attribute_id).show();
					is_attribute_applied = 1;
				}else{
					$('.product_attribute_'+attribute_id).find('select').val('');
					$('.product_attribute_'+attribute_id).hide();
				}
			})
		}else{
			$(this).prop('checked', true);
		}
		
		/*if(is_attribute_applied == 0){
			$(this).prop('checked', true);
			$.each($('.product_attributes'),function(){
				var attribute_id = $(this).val();
				if ($(this).prop('checked')==true){ 
					$('.product_attribute_'+attribute_id).show();
					
				}else{
					$('.product_attribute_'+attribute_id).hide();
					
				}
			})
		}*/
		/*$('.combination_table_box').hide();
		if(is_attribute_applied == 1){
			$('.combination_table_box').show();
		}*/
	})
	
	$('body').on('click','.delete_combination',function(){
		var variant_id = $(this).attr('variant_id');
		
		$(this).parent().parent('tr').css('background','#e62e04');
		$(this).fadeOut("slow", function(){ $(this).parent().parent('tr').remove();});
		
		if (typeof variant_id !== "undefined") {
			$.ajax({
					type:"POST",
					dataType : 'json',
					url: "<?php echo base_url().'admin/products/ajax_request' ?>",
					data: {action: "delete_variant",variant_id:variant_id},
					success: function(data){
						
					//location.reload();
				}
			});
		}
		//$(this).parent().parent('tr').remove();
	})
	$('body').on('click','.add_new_combination',function(){
		var tr_length = $('.colne_combination').length;
		//alert(tr_length);
		var $tableBody = $('#combinationTable').find("tbody"),
		$trLast = $tableBody.find("tr.colne_combination:last"),
		$trNew = $trLast.clone();
		$('.colne_combination').show();
		
		//var newRowCounter =  parseInt(tr_length);
		$('.colne_combination').each(function(key, value){
			var newRowCounter = parseInt(key) + 1;
			if(tr_length==newRowCounter){
				//alert(tr_length+'===>'+newRowCounter);
				//alert(tr_length + " = " + newRowCounter);
				var this_row_html = $(this).html();
				var new_row_html = this_row_html.replace(/custom_key/g, parseInt(newRowCounter) + 1);
				$(this).html(new_row_html);

			}
			//newRowCounter = newRowCounter + 1;
		});
		
		$trLast.after($trNew);
	})
	
	$("#product_base_amount,#product_qty,#product_tax,#product_discount_amount").keyup(function(){

		var result = validateDecimal($(this).val());
		var error_class = $(this).attr('error_class');
		//alert(result); return false;
		if(result == false){
			$(this).val('');
			$('.'+error_class).html(' *Please add numeric only');
			error = false;
		}else{
			$('.'+error_class).html('');
		}
	});
	
	
	$("body").on('keyup','.input_variant_qty,.input_variant_price,.input_variant_discount_percent_amount',function(){

		var result = validateDecimal($(this).val());
		//var error_class = $(this).attr('error_class');
		//alert(result); return false;
		if(result == false){
			$(this).val('');
			//$('.'+error_class).html(' *Please add numeric only');
			error = false;
		}else{
			//$('.'+error_class).html('');
		}
	});
	
	function validateDecimal(value) {
		var RE = /^\d*\.?\d*$/;
		if(RE.test(value)){
		   return true;
		}else{
			return false;
		}
	}
	
	$('body').on('click',".delete_image", function(){
		var number = $(this).attr('number');
		var file_name = $(this).attr('file_name');
		var product_id = $(this).attr('photo_gallery_id');
		$('.show_img_'+number).remove();
		
		 $.ajax({
					type:"POST",
					dataType : 'json',
					url: "<?php echo base_url().'admin/products/ajax_request' ?>",
					data: {action: "delete_image",file_name:file_name,product_id:product_id},
					success: function(data){
						
					//location.reload();
				}
			});
	});

})


// upload image by ajax
$('body').on('change','.upload_img',function(){ 
	//$('.show_thumb_img').html('');
	var new_number = $('.total_single_image_upload').val();
	
	for (var i = 0; i < $(this).get(0).files.length; ++i) {
		//form.append('userfiles[]', $(this).get(0).files[i]);
		var file = $(this)[0].files[i];
		var field_name = $(this).attr('field_name');
		var upload = new Upload(file);
		
		new_number = parseInt(new_number) + parseInt(i) + 1;
		//alert(new_number);
		$('.total_single_image_upload').val(new_number);
		
		var loading_img = "<?php echo base_url().'assets_admin/img/pre_loader.gif'; ?>";
		$('.show_thumb_img').prepend('<div class="c_show_img show_img_'+new_number+'"></div>');
		$('.show_img_'+new_number).html(' <span style="color:red">Uploading file. <br/>Please wait for the process to complete.</span><br/><img class="loading_img_gif" src="'+loading_img+'">');
		//return false;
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
        url: "<?php echo base_url().'admin/products/ajax_request' ?>",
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
				var photo_gallery_id = '<?php echo (!empty($detail) && !empty($detail->id)) ? $detail->id : 0; ?>';
				//$('.show_img_'+field_name).html('');
				var image_path = "<?php echo base_url().'upload/products/' ?>";
				$('.show_img_'+number).html('<a href="'+image_path+data.result+'"><input type="radio" name="product_main_image" id="cb'+number+'" value="'+number+'" /><label for="cb'+number+'"><img src="'+image_path+data.result+'" width="100px"></label></a><input type="hidden" id="img_name_'+number+'" value="'+data.result+'" name="photo_gallery['+number+']"  /><div class="delete_image" number="'+number+'" file_name="'+data.result+'" photo_gallery_id="'+photo_gallery_id+'">Delete</div>');
				
				$('.uploaded_img_box').css('border-bottom','1px solid #ededed');
				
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

</script>


<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">
<script src="<?=base_url();?>assets_admin/lib/datatables.net/js/jquery.dataTables.min.js"></script>

<script src="<?=base_url();?>assets_admin/lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>

<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>

<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/select2/js/select2.min.js"></script>
<script src="<?=base_url();?>assets_admin/js/dashboard.sampledata.js"></script>

 <script>

      $(function(){

        'use strict'
		
        /* ----------------------------------- */

        /* Dashboard content */

        $('#combinationTable').DataTable({
			responsive: true,
			paging: false,
			searching: false,
			info: false,
			ordering: false,
			
        });
        $('.dataTables_length select').select2({ minimumResultsForSearch: Infinity });
			
			
		$('body').on('click','.az-toggle', function(){
	  $(this).toggleClass('on');
	})


      });

    </script>
<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
