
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
	if($('#reviewsApi .hidden_cb').val() == 0){
		$('#reviewsApi .DetailBox').hide();
		$('#reviewsApi .google_place_id_box').hide();
	}
	
	if($('#reviewsApi .multi_social_reviews_hidden_cb').val() == 1){
		$('#reviewsApi .DetailBox').hide();
	}
	
$("#reviewsApi .form-light-holder1 .checkbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$(this).parents("#reviewsApi .form-light-holder1").children("#reviewsApi .hidden_cb").val("0");
		$('#reviewsApi .DetailBox').hide();
		$('#reviewsApi .google_place_id_box').hide();
		$('#reviewsApi .multi_social_reviews_hidden_cb').val(0);
		$('#reviewsApi .multi_rainmaker_checkbox').removeClass("check-on");
		$('#reviewsApi .multi_rainmaker_checkbox').addClass("check-off");
		$('#reviewsApi .rainmakerFeild').attr('required',false);
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$(this).parents("#reviewsApi .form-light-holder1").children("#reviewsApi .hidden_cb").val("1");
		$('#reviewsApi .DetailBox').show();
		$('#reviewsApi .google_place_id_box').show();
		$('#reviewsApi .rainmakerFeild').attr('required',true);
	}
	
	
})


$("#reviewsApi .multi_rainmaker .multi_rainmaker_checkbox").click(function(){
	var rainmaker = $('#reviewsApi .hidden_cb').val();
	if(rainmaker == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#reviewsApi .multi_rainmaker").children("#reviewsApi .multi_social_reviews_hidden_cb").val("0");
				$('#reviewsApi .DetailBox').show();
				$('#reviewsApi .rainmakerFeild').attr('required',true);
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#reviewsApi .multi_rainmaker").children("#reviewsApi .multi_social_reviews_hidden_cb").val("1");
				$('#reviewsApi .DetailBox').hide();
				$('#reviewsApi .rainmakerFeild').attr('required',false);
			}
		}
})

})
</script>



		<div class="panel-body" id="reviewsApi">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_reviews" method="post" enctype="multipart/form-data">



<?php
	$checkbox_check = 'check-off';
	
	$multi_social_reviews_check = 'check-off';
	
	if(!empty($apis_reviews['detail'])){
		if($apis_reviews['detail']->type == 1){
			$checkbox_check = 'check-on';
		}else{
			$checkbox_check = 'check-off';
		}
		
			if($apis_reviews['detail']->multi_social_reviews_check == 1){
				$multi_social_reviews_check = 'check-on';
			}else{
				$multi_social_reviews_check = 'check-off';
			}
		
		
	}
	
	
?>


<div class="form-light-holder1   form-new-holder">
	<a id="published" class="checkbox <?php echo $checkbox_check; ?> " ></a>
	<h1 class="inline">Reviews</h1>
	<input type="hidden" value="<?php if(!empty($apis_reviews['detail'])){ echo $apis_reviews['detail']->type; } else{ echo 0; }?>" name="type" class="hidden_cb" />
</div>

<?php  if($multi_location[0]->field_value == 1){ ?>
<div class="form-light-holder2 multi_rainmaker   form-new-holder  mobile_on_off_btn long">
	<a id="published" class="multi_rainmaker_checkbox <?php echo $multi_social_reviews_check; ?> " ></a>
	<h1 class="inline">Reviews for each location?</h1>
	<input type="hidden" value="<?php if(!empty($apis_reviews['detail'])){ echo $apis_reviews['detail']->multi_social_reviews_check; } else{ echo 0; }?>" name="multi_social_reviews_check" class="multi_social_reviews_hidden_cb" />
</div>
<?php } ?>

<div class="form-new-holder google_place_id_box">
		<h1>Google Place ID</h1>
		<input type="text" name="google_place_id" id="google_place_id" value="<?php if(!empty($apis_reviews['detail'])){ echo $apis_reviews['detail']->google_place_id; }?>" >
</div>


<div class="form-new-holder ">
		<h1>Reviews Page Header Text On Frontend</h1>
		<input type="text" name="header_text" class="field full_width_input" id="header_text" value="<?php if(!empty($apis_reviews['detail'])){ echo $apis_reviews['detail']->header_text; }?>" >
</div>
<div  class="DetailBox">
<div class="  form-new-holder">
	<h1>CMS Embed Code</h1>
		<textarea name="embed_code" id="embed_code" rows="10"  class=""><?php if(!empty($apis_reviews['detail'])){ echo $apis_reviews['detail']->embed_code; }?></textarea>
</div>
<div class="  form-new-holder">
	<h1>Frontend Embed Code</h1>
		<textarea name="front_embed_code" id="embed_code" rows="10"  class=""><?php if(!empty($apis_reviews['detail'])){ echo $apis_reviews['detail']->front_embed_code; }?></textarea>
</div>
</div>


<div class="form-white-holder   form-new-holder">

	<input type="submit" name="reviews_update" value="Save" class="btn-save"  />

</div>

</form>

		</div>

		</div>

		</div>
 

<!------------ recent items ----------------->


