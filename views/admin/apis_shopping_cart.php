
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
	
	if($('#shoppingCartApi .hidden_cb').val() == 0){
		//$('#shoppingCartApi .DetailBox').hide();
	}
	
	if($('#shoppingCartApi .multi_rainmaker_hidden_cb').val() == 1){
		//$('#shoppingCartApi .DetailBox').hide();
	}
	
$("#shoppingCartApi .form-light-holder1 .checkbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$(this).parents("#shoppingCartApi .form-light-holder1").children("#shoppingCartApi .hidden_cb").val("0");
		//$('#shoppingCartApi .DetailBox').hide();
		$('#shoppingCartApi .multi_rainmaker_hidden_cb').val(0);
		$('#shoppingCartApi .multi_rainmaker_checkbox').removeClass("check-on");
		$('#shoppingCartApi .multi_rainmaker_checkbox').addClass("check-off");
		$('#shoppingCartApi .rainmakerFeild').attr('required',false);
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$(this).parents("#shoppingCartApi .form-light-holder1").children("#shoppingCartApi .hidden_cb").val("1");
		//$('.DetailBox').show();
		$('#shoppingCartApi .rainmakerFeild').attr('required',true);
	}
	
	
})


$("#shoppingCartApi .multi_rainmaker .multi_rainmaker_checkbox").click(function(){
	var rainmaker = $('#shoppingCartApi .hidden_cb').val();
	if(rainmaker == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#shoppingCartApi .multi_rainmaker").children("#shoppingCartApi .multi_rainmaker_hidden_cb").val("0");
				//$('#shoppingCartApi .DetailBox').show();
				$('#shoppingCartApi .rainmakerFeild').attr('required',true);
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#shoppingCartApi .multi_rainmaker").children("#shoppingCartApi .multi_rainmaker_hidden_cb").val("1");
				//$('#shoppingCartApi .DetailBox').hide();
				$('#shoppingCartApi .rainmakerFeild').attr('required',false);
			}
		}
})

})
</script>



		<div class="panel-body" id="shoppingCartApi">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_shopping_cart" method="post" enctype="multipart/form-data">



<?php
	$checkbox_check = 'check-off';
	
	$messenger_checkbox_check = 'check-off';
	
	if(!empty($apis_shopping_cart['detail'])){
		if($apis_shopping_cart['detail']->is_shopping_cart == 1){
			$checkbox_check = 'check-on';
		}else{
			$checkbox_check = 'check-off';
		}
		
		if($apis_shopping_cart['detail']->cart_on_student_section == 1){
			$messenger_checkbox_check = 'check-on';
		}else{
			$messenger_checkbox_check = 'check-off';
		}

		
	}
	
	
?>


<div class="form-light-holder1   form-new-holder">
	<a id="published" class="checkbox <?php echo $checkbox_check; ?> " ></a>
	<h1 class="inline">Shopping Cart?</h1>
	<input type="hidden" value="<?php if(!empty($apis_shopping_cart['detail'])){ echo $apis_shopping_cart['detail']->is_shopping_cart; } else{ echo 0; }?>" name="is_shopping_cart" class="hidden_cb" />
</div>

<div class="form-light-holder2 multi_rainmaker   form-new-holder  mobile_on_off_btn long">
	<a id="published" class="multi_rainmaker_checkbox <?php echo $messenger_checkbox_check; ?> " ></a>
	<h1 class="inline">Show in Student Section Navigation?</h1>
	<input type="hidden" value="<?php if(!empty($apis_shopping_cart['detail'])){ echo $apis_shopping_cart['detail']->cart_on_student_section; } else{ echo 0; }?>" name="cart_on_student_section" class="multi_rainmaker_hidden_cb" />
</div>



<div class="form-white-holder   form-new-holder">

	<input type="submit" name="shopping_cart_update" value="Save" class="btn-save"  />

</div>

</form>

		</div>

		</div>

		</div>
 

<!------------ recent items ----------------->


