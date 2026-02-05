


<div class="modal-body edit-form">
<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">

	<div class="gen-panel">

		
		<!--<div class="mb-3 main-content-label"><?php echo ucfirst($action_type); ?> Row</div> -->

		<div class="panel-body">

		<div class="panel-body-holder">

		<div class="form-holder">





<div class=" form_error_msg" style="display:none">Please fill required fields..</div>

<div class="form-light-holder">

	<h1>Title</h1>

<input type="text" value="<?php echo !empty($detail) ? $detail->title : ''; ?>" name="title" id="" class="field required_field full_width_input" placeholder="Enter title here"  style=""/>
	
</div>

 
<input type="hidden" name="update" value="Save" class="" />
<?php if($action_type == "edit" && !empty($item_id)){ ?>
	<input type="hidden" name="item_id" value="<?php echo $item_id; ?>" class="" />
<?php } ?>
<input type="hidden" name="table_name" value="<?php echo $table_name; ?>" class="" />
<input type="hidden" name="product_attribute_id" id="product_attribute_id" value="<?php echo $product_attribute_id; ?>" class="" />
<input type="hidden" name="form_type" id="alt_row_form_type" value="<?php echo $form_type; ?>" class="" />
 </div>
          <div class="modal-footer">
            
			<a href="javascript:void(0)" class="btn btn-indigo save_full_row_add_btn">Save</a>
          </div>



		</div>

		</div>

		</div>

	</div>

	</div>

<br style="clear:both" /><br />

<script type="text/javascript">

/*
	jQuery Document ready
*/
$(document).ready(function()
{



$("#full_colorpicker_opacity_afull").spectrum({
   color: '',
   
});

$('.btn-save').click(function(){
	//var bg_color = $('.sp-thumb-active').data("color");
	var bg_color_afull = $('#docs_afull').find('.sp-preview-inner').css("background-color");
	//alert(bg_color); return false;
	$('.colourTextValueAfull').val(bg_color_afull);
});
	
	
});
</script>


<!------------ recent items ----------------->
