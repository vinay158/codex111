
<!---------- end head contents ---------------->

<!---------------wysiwyg editor script ------------>

<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>

<!--<script type="text/javascript" src="themes/global/js/tiny_mce/tiny_mce.js"></script>

-->

<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>

<script language="javascript">
$(window).load(function(){
	
});
$(document).ready(function(){
	
	if($('#fb_conversion .hidden_cb').val() == 0){
		$('#fb_conversion .DetailBox').hide();
	}
	
	if($('#fb_conversion .multi_rainmaker_hidden_cb').val() == 1){
		$('#fb_conversion .DetailBox').hide();
	}
	
$("#fb_conversion .form-light-holder1 .checkbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$(this).parents("#fb_conversion .form-light-holder1").children("#fb_conversion .hidden_cb").val("0");
		$('#fb_conversion .DetailBox').hide();
		$('#fb_conversion .multi_rainmaker_hidden_cb').val(0);
		$('#fb_conversion .multi_rainmaker_checkbox').removeClass("check-on");
		$('#fb_conversion .multi_rainmaker_checkbox').addClass("check-off");
		$('#fb_conversion .rainmakerFeild').attr('required',false);
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$(this).parents("#fb_conversion .form-light-holder1").children("#fb_conversion .hidden_cb").val("1");
		$('.DetailBox').show();
		$('#fb_conversion .rainmakerFeild').attr('required',true);
	}
	
	
})


$("#fb_conversion .multi_rainmaker .multi_rainmaker_checkbox").click(function(){
	var rainmaker = $('#fb_conversion .hidden_cb').val();
	if(rainmaker == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#fb_conversion .multi_rainmaker").children("#fb_conversion .multi_rainmaker_hidden_cb").val("0");
				$('#fb_conversion .DetailBox').show();
				$('#fb_conversion .rainmakerFeild').attr('required',true);
			} 
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#fb_conversion .multi_rainmaker").children("#fb_conversion .multi_rainmaker_hidden_cb").val("1");
				$('#fb_conversion .DetailBox').hide();
				$('#fb_conversion .rainmakerFeild').attr('required',false);
			}
		}
})

})
</script>



		<div class="panel-body" id="fb_conversion">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_fb_conversion" method="post" enctype="multipart/form-data">



<?php
	$checkbox_check = 'check-off';
	
	$multi_fb_conversion_check = 'check-off';
	
	if(!empty($apis_fb_conversion['detail'])){
		if($apis_fb_conversion['detail']->type == 1){
			$checkbox_check = 'check-on';
		}else{
			$checkbox_check = 'check-off';
		}
		
			if($apis_fb_conversion['detail']->multi_fb_conversion_check == 1){
				$multi_fb_conversion_check = 'check-on';
			}else{
				$multi_fb_conversion_check = 'check-off';
			}
		
		
	}
	
	
?>


<div class="form-light-holder1   form-new-holder">
	<a id="published" class="checkbox <?php echo $checkbox_check; ?> " ></a>
	<h1 class="inline">Facebook Conversion</h1>
	<input type="hidden" value="<?php if(!empty($apis_fb_conversion['detail'])){ echo $apis_fb_conversion['detail']->type; } else{ echo 0; }?>" name="type" class="hidden_cb" />
</div>

<?php if($multi_location[0]->field_value == 1){ ?>
<div class="form-light-holder2 multi_rainmaker   form-new-holder  mobile_on_off_btn long" style="display:none">
	<a id="published" class="multi_rainmaker_checkbox <?php echo $multi_fb_conversion_check; ?> " ></a>
	<h1 class="inline">Facebook Conversion for each location?</h1>
	<input type="hidden" value="<?php if(!empty($apis_fb_conversion['detail'])){ echo $apis_fb_conversion['detail']->multi_fb_conversion_check; } else{ echo 0; }?>" name="multi_fb_conversion_check" class="multi_rainmaker_hidden_cb" />
</div>
<?php } ?>

<div class="  form-new-holder">
	<h1>Facebook Version</h1>
	
	<select class="field form-control" name="api_version">
		<?php foreach($api_versions as $api_version){ ?>
			<option value="<?php echo $api_version; ?>" <?php if(!empty($apis_fb_conversion['detail']) && $apis_fb_conversion['detail']->api_version == $api_version){ echo "selected=selected"; }?>><?php echo $api_version; ?></option>
		<?php } ?>
	</select>
</div>

<div  class="DetailBox">


<div class="  form-new-holder">
	<h1>Pixel ID</h1>
	<input type="text" value="<?php if(!empty($apis_fb_conversion['detail'])){ echo $apis_fb_conversion['detail']->pixel_id; }?>" name="pixel_id" class="field rainmakerFeild" placeholder="Enter Your Pixel Id"  />
</div>
<div class="  form-new-holder">
	<h1>Access Token</h1>
	<input type="text" value="<?php if(!empty($apis_fb_conversion['detail'])){ echo $apis_fb_conversion['detail']->access_token; }?>" name="access_token" class="field rainmakerFeild full_width_input"  placeholder="Enter Your Access Token"  />
</div>
</div>


<div class="form-white-holder   form-new-holder">

	<input type="submit" name="fb_conversion_update" value="Save" class="btn-save"  />

</div>

</form>

		</div>

		</div>

		</div>
 

<!------------ recent items ----------------->


