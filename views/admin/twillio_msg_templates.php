<?php $this->load->view("admin/include/header"); ?>

<!---------- end head contents ---------------->

<!---------------wysiwyg editor script ------------>

<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>

<!--<script type="text/javascript" src="themes/global/js/tiny_mce/tiny_mce.js"></script>

-->
<script src="js/new/jquery.maskMoney.js"></script>


<script language="javascript" type="text/javascript"></script>

<div class="az-content-body-left advanced_page custom_full_page twillio_msg_templates" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title">Twilio API Messages</h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			

<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">

	<div class="gen-panel">

		


<?php if(!empty($pagedetails) && $pagedetails[0]->type == 1){ ?>
		<div class="panel-body">

		<div class="panel-body-holder">

		<div class="form-holder">


<div class="mb-3 main-content-label page_main_heading">Twilio Message Settings</div>
<form id="blog_form" action="" method="post" enctype="multipart/form-data">




<script language="javascript">
$(window).load(function(){
	if($('.hidden_cb2').val() == 1){
		//$('.show_full_form_box').show();
	}else{
		//$('.show_full_form_box').hide();
	}
})
$(document).ready(function(){

$(".form1checkbox .checkbox1").click(function(){

	if($(this).hasClass("check-on")){

		$(this).removeClass("check-on");

		$(this).addClass("check-off");

		$(this).parents(".form1checkbox").children(".hidden_cb1").val("0");

		
	}

	else

	{

		$(this).removeClass("check-off");

		$(this).addClass("check-on");

		$(this).parents(".form1checkbox").children(".hidden_cb1").val("1");
	}

})

})

</script>


<script language="javascript">

$(document).ready(function(){

$(".form2checkbox .checkbox2").click(function(){

	if($(this).hasClass("check-on")){

		$(this).removeClass("check-on");

		$(this).addClass("check-off");

		$(this).parents(".form2checkbox").children(".hidden_cb2").val("0");

		//$('.show_full_form_box').hide();
	}

	else

	{

		$(this).removeClass("check-off");

		$(this).addClass("check-on");

		$(this).parents(".form2checkbox").children(".hidden_cb2").val("1");
		
		//$('.show_full_form_box').show();
	}

})

})

</script>

<div class="form-light-holder">

<div class="row row-xs align-items-center">
	<div class="col-md-12  mg-t-5 mg-md-t-0">
	<div class="row mg-t-10">
		<div class="col-lg-4">
			<div class="form2checkbox">
			<a id="published" class="checkbox2 <?php echo (!empty($pagedetails) && $pagedetails[0]->send_user_msg == 1) ? 'check-on' : 'check-off'; ?>"></a>

			<h1 class="inline">Send Message To Customer </h1>

			<input type="hidden" value="<?php echo (!empty($pagedetails) && $pagedetails[0]->send_user_msg == 1) ? 1 : 0; ?>" name="send_user_msg" class="hidden_cb2" />
			
			</div>
		</div><!-- col-3 -->
		<div class="col-lg-4 mg-t-20 mg-lg-t-0">
			<div class="form1checkbox">
	
			<a id="published" class="checkbox1 <?php echo (!empty($pagedetails) && $pagedetails[0]->send_admin_msg == 1) ? 'check-on' : 'check-off'; ?>"></a>

			<h1 class="inline">Send Message To Admin </h1>

			<input type="hidden" value="<?php echo (!empty($pagedetails) && $pagedetails[0]->send_admin_msg == 1) ? 1 : 0; ?>" name="send_admin_msg" class="hidden_cb1" />
		</div>
		</div><!-- col-3 -->
		<div class="col-lg-4 setting_btn_box">
			<input type="submit" name="update_twillio_api" value="Save" class="btn-save" style="float:left;" />
		</div>
		</div>
	</div>
</div>

</div>




</form>

		</div>

		</div>

		</div>
<?php } ?>
	
	
	
		<div class="panel-body">

		<div class="panel-body-holder">

		<div class="form-holder">

<div class="mb-3 main-content-label page_main_heading">Twilio Message Templates</div>

<form id="blog_form" action="" method="post" enctype="multipart/form-data">

<?php $formTypes = array('mini_and_full_form' => 'Mini/Full Form','birthday_program_form' => 'Birthday Program Form','summer_camp_program_form' => 'Summer Camp Program Form','free_trial' => 'Free trial', 'paid_trial'=>'Paid Trial','upsell_trial' => 'Trial Upsells','dojocart'=>'Dojocart','contact_us' => 'Contact Us'); ?>

<?php foreach($formTypes as $key => $val){ ?>

<div class="form-light-holder d-md-flex  dual_input">

	<div class="adsUrl form-group" >
		<h1 class="label-text"><?php echo $val; ?></h1>
		<h1>Client Message Template</h1>
		<textarea name="twillio_msg_template[<?php echo $key; ?>][client_msg]" rows="5"><?php echo isset($twillioMsgTemplates[$key]) ? $twillioMsgTemplates[$key]->client_msg : ''; ?></textarea>
	</div>
	
	<?php if(!empty($pagedetails) && $pagedetails[0]->send_admin_msg == 1) { ?>
	<div class="linkTarget form-group second_textarea_box">
		<h1 class="label-text"> &nbsp; </h1>
		<h1>Admin Message Template</h1>
	<textarea name="twillio_msg_template[<?php echo $key; ?>][admin_msg]"  rows="5"><?php echo isset($twillioMsgTemplates[$key]) ? $twillioMsgTemplates[$key]->admin_msg : ''; ?></textarea>
	</div>	
	<?php } ?>
	
</div>
<?php } ?>


<div class="clearfix"></div>
<div class="form-light-holder  row row-xs align-items-center  email_varibles" style="overflow:auto;">
			<div class="col-md-12"><h1 style="padding-bottom: 5px;">Variables:</h1></div>
			<div class="col-md-12"><em>Please use variables in message template</em></div>
			
<?php 
	$variablesArr = array(	
						'Common' => array('FIRSTNAME','EMAIL','PHONE','LOCATION','PROGRAM','MESSAGE','BIRTHDAY_PARTY_TITLE','BIRTHDAY_CALL_OR_SCHEDULE','SUMMER_CAMP_RESERVE_OR_SCHEDULE'),
						'School and Contact'=> array('SITE_TITLE','CONTACT_NAME','CONTACT_ADDRESS','CONTACT_SUITE','CONTACT_CITY','CONTACT_STATE','CONTACT_ZIP','CONTACT_PHONE'),
						'Dojocart'=> array('DOJOCART_TITLE','DOJOCART_UPSELLS_LIST','DOJOCART_MULTI_ITEMS_LIST','DOJOCART_AMOUNT','DOJOCART_QUANTITY','DOJOCART_COUPON_NAME','DOJOCART_COUPON_DISCOUNT','DOJOCART_CUSTOM_FIELDS','PRINT_PDF'),
						'Trial Offer and Upsell'=> array('TRIAL_NAME','TRIAL_TYPE','TRIAL_AMOUNT','TRIAL_UPSELL_NAME','TRIAL_UPSELL_AMOUNT','TRIAL_COUPON_NAME','TRIAL_COUPON_DISCOUNT','CHILD_NAME','CHILD_AGE','PAYMENT_RESULT')
					);
?>
			<div class="col-md-12 row row-xs">
			<?php 
			$i = 0;
			foreach($variablesArr as $key => $variables){
				
			?>
				<div class="col-md-3">
				<div class="col-md-12 <?php echo ($i == 0 || $i == 3) ? 'nopadding' : ''; ?>"> <h1 class="heading"><?php echo $key ?> Variables</h1></div>
				<?php  foreach($variables as $variable){ ?>
						<div class="col-md-12  <?php echo ($i == 0 || $i == 3) ? 'nopadding' : ''; ?>">#<?php echo $variable; ?></div>
				<?php } ?>
				</div>
			<?php $i++; } ?>
			</div>
			
</div>


<div class="form-white-holder" style="padding-bottom:20px;">
	<input type="submit" name="update_twillio_msg_templates" value="Save" class="btn-save" style="float:left;" />

</div>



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


<!------------ recent items ----------------->

<?php $this->load->view("admin/include/footer");?>

