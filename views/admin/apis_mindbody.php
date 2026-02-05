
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
	
	if($('#mindbody .hidden_cb').val() == 0){
		$('#mindbody .DetailBox').hide();
	}
	
	if($('#mindbody .multi_rainmaker_hidden_cb').val() == 1){
		$('#mindbody .DetailBox').hide();
	}
	
$("#mindbody .form-light-holder1 .checkbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$(this).parents("#mindbody .form-light-holder1").children("#mindbody .hidden_cb").val("0");
		$('#mindbody .DetailBox').hide();
		$('#mindbody .multi_rainmaker_hidden_cb').val(0);
		$('#mindbody .multi_rainmaker_checkbox').removeClass("check-on");
		$('#mindbody .multi_rainmaker_checkbox').addClass("check-off");
		$('#mindbody .rainmakerFeild').attr('required',false);
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$(this).parents("#mindbody .form-light-holder1").children("#mindbody .hidden_cb").val("1");
		$('.DetailBox').show();
		$('#mindbody .rainmakerFeild').attr('required',true);
	}
	
	
})


$("#mindbody .multi_rainmaker .multi_rainmaker_checkbox").click(function(){
	var rainmaker = $('#mindbody .hidden_cb').val();
	if(rainmaker == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#mindbody .multi_rainmaker").children("#mindbody .multi_rainmaker_hidden_cb").val("0");
				$('#mindbody .DetailBox').show();
				$('#mindbody .rainmakerFeild').attr('required',true);
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#mindbody .multi_rainmaker").children("#mindbody .multi_rainmaker_hidden_cb").val("1");
				$('#mindbody .DetailBox').hide();
				$('#mindbody .rainmakerFeild').attr('required',false);
			}
		}
})

})
</script>



		<div class="panel-body" id="mindbody">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_mindbody" method="post" enctype="multipart/form-data">



<?php
	$checkbox_check = 'check-off';
	
	$multi_mindbody_check = 'check-off';
	
	if(!empty($apis_mindbody['detail'])){
		if($apis_mindbody['detail']->type == 1){
			$checkbox_check = 'check-on';
		}else{
			$checkbox_check = 'check-off';
		}
		
			if($apis_mindbody['detail']->multi_mindbody_check == 1){
				$multi_mindbody_check = 'check-on';
			}else{
				$multi_mindbody_check = 'check-off';
			}
		
		
	}
	
	
?>


<div class="form-light-holder1   form-new-holder">
	<a id="published" class="checkbox <?php echo $checkbox_check; ?> " ></a>
	<h1 class="inline">Mindbody</h1>
	<input type="hidden" value="<?php if(!empty($apis_mindbody['detail'])){ echo $apis_mindbody['detail']->type; } else{ echo 0; }?>" name="type" class="hidden_cb" />
</div>

<?php if($multi_location[0]->field_value == 1){ ?>
<div class="form-light-holder2 multi_rainmaker   form-new-holder  mobile_on_off_btn long">
	<a id="published" class="multi_rainmaker_checkbox <?php echo $multi_mindbody_check; ?> " ></a>
	<h1 class="inline">Mindbody accounts for each location?</h1>
	<input type="hidden" value="<?php if(!empty($apis_mindbody['detail'])){ echo $apis_mindbody['detail']->multi_mindbody_check; } else{ echo 0; }?>" name="multi_mindbody_check" class="multi_rainmaker_hidden_cb" />
</div>
<?php } ?>

<div  class="DetailBox">
<div class="  form-new-holder">
	<h1>API Key</h1>
	<input type="text" value="<?php if(!empty($apis_mindbody['detail'])){ echo $apis_mindbody['detail']->api_key; }?>" name="api_key" class="field rainmakerFeild"  placeholder="Enter Your Mindbody API Key"  />
</div>
<div class="  form-new-holder">
	<h1>Site ID</h1>
	<input type="text" value="<?php if(!empty($apis_mindbody['detail'])){ echo $apis_mindbody['detail']->site_id; }?>" name="site_id" class="field rainmakerFeild" placeholder="Enter Your Site Id"  />
</div>

</div>


<div class="form-white-holder   form-new-holder">

	<input type="submit" name="mindbody_update" value="Save" class="btn-save"  />

</div>

</form>

		</div>

		</div>

		</div>
 

<!------------ recent items ----------------->


