<?php $this->load->view("admin/include/header"); ?>
<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script src="http://code.jquery.com/jquery-1.8.2.js"></script>
<script src="http://code.jquery.com/ui/1.9.0/jquery-ui.js"></script>

<div class="az-content-body-left advanced_page custom_full_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?php echo isset($title) ? $title : ''; ?></h2>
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
<div class="mb-3 main-content-label page_main_heading"><?php echo isset($title) ? $title : ''; ?></div>
<form id="blog_form" action="" method="post" enctype="multipart/form-data">

<div class="form-light-holder">
	<h1>Title</h1>
	<input type="text" value="<?php echo !empty($details) ? $this->query_model->getStrReplaceAdmin($details->title) : ''; ?>" name="title" required="true" id="name" class="field full_width_input" placeholder="Enter your title"  style=""/>
</div>

<!--<div class="form-light-holder">
	<h1>Subject</h1>
	<input type="text" value="<?php echo !empty($details) ? $this->query_model->getStrReplaceAdmin($details->subject) : ''; ?>" name="subject" required="true" id="subject" class="field full_width_input" placeholder="Enter your email subject" style="" />
</div>-->


<div class="form-light-holder" style="overflow:auto;">
		<div class="adsUrl">
			<h1 style="padding-bottom: 5px;">Template Type</h1>
			<select class="field template_type"  required="true" disabled>
				<option value="">-Select Template Type-</option>
				<?php foreach($template_types as $key => $template_type){ ?>
					<option value="<?php echo $key; ?>" <?php echo (!empty($details) && $details->template_type == $key) ? 'selected=selected' : ''; ?>><?php echo $template_type; ?></option>
				<?php } ?>
			</select>
			
			<input type="hidden" name="template_type" value="<?php echo $details->template_type; ?>">
			
			</div>
		<div class="linkTarget send_sms_time_box"  style="display:none">
			<h1 style="padding-bottom: 5px;">Time</h1>
			<select class="field send_sms_time" name="send_sms_time">
				<option value="">-Select Time-</option>
				 <?php foreach($times as $key => $time){ ?>
					<option value="<?php echo $key; ?>" <?php echo ($details->send_sms_time == $key) ? 'selected=selected' : ''; ?>><?php echo $time; ?> </option>
				  <?php } ?>
			</select>
		</div>
</div>



<div class="form-light-holder" style="overflow:auto;">
			<h1 style="padding-bottom: 5px;">Template</h1>
			<textarea type="text"  name="msg_template" class="text field full_width_input"  rows="10"><?php echo !empty($details) ? $details->msg_template : ''; ?></textarea>
		
</div>

<div class="sms_options_template">
<?php $options = array(1,2, 3); ?>

<?php 
	if($twilio_chat_api[0]->twilio_sms_flow_type == "sms_flow_automated" && $details->template_type == "day_1"){
		foreach($options as $option){ 
?>
<div class="mb-3 main-content-label page_main_heading">Option #<?php echo $option; ?></div>
	<div class="form-light-holder ">
			<h1>Option #<?php echo $option; ?> Key</h1>
			<input type="text" value="<?php echo $option; //(isset($optionsTemplatesArr['option_'.$option]['option_key']) && !empty($optionsTemplatesArr['option_'.$option]['option_key'])) ? $this->query_model->getStrReplaceAdmin($optionsTemplatesArr['option_'.$option]['option_key']) : ''; ?>" name="template_options[option_<?php echo $option; ?>][option_key]" id="name" class="field" placeholder="Enter Option #<?php echo $option; ?> Key"  style="" readonly />
		
	</div>
	
	<div class="form-light-holder">
		<h1>Option #<?php echo $option; ?> Admin Template</h1>
		<input type="text" value="<?php echo (isset($optionsTemplatesArr['option_'.$option]['value']) && !empty($optionsTemplatesArr['option_'.$option]['value'])) ? $this->query_model->getStrReplaceAdmin($optionsTemplatesArr['option_'.$option]['value']) : ''; ?>" name="template_options[option_<?php echo $option; ?>][value]"id="name" class="field full_width_input" placeholder="Enter Option #<?php echo $option; ?> Value"  style=""/>
	</div>
	
	
	<div class="form-light-holder" style="overflow:auto;">
			<h1 style="padding-bottom: 5px;">Option #<?php echo $option; ?> Client Template</h1>
			<textarea type="text"  name="template_options[option_<?php echo $option; ?>][template]" class="text field full_width_input"  rows="10"><?php echo (isset($optionsTemplatesArr['option_'.$option]['template']) && !empty($optionsTemplatesArr['option_'.$option]['template'])) ? $optionsTemplatesArr['option_'.$option]['template'] : ''; ?></textarea>
	</div>
<?php } } ?>

</div>

<div class="form-light-holder  row row-xs align-items-center  email_varibles" style="overflow:auto;">
			<div class="col-md-12"><h1 style="padding-bottom: 5px;">Variables:</h1></div>
			<div class="col-md-12"><em>Please use variables in template</em></div>
			
<?php 
	$variablesArr = array(	
						'Common' => array('FIRSTNAME','EMAIL','PHONE','LOCATION','PROGRAM','MESSAGE'),
						'School and Contact'=> array('SITE_TITLE','SCHOOL_OWNER_NAME','SCHOOL_URL','CONTACT_NAME','CONTACT_ADDRESS','CONTACT_SUITE','CONTACT_CITY','CONTACT_STATE','CONTACT_ZIP','CONTACT_PHONE','VIEW_MESSAGE_LINK','SCHOOL_FACEBOOK_URL')
					);
?>
			<div class="col-md-12 row row-xs">
			<?php 
			$i = 0;
			foreach($variablesArr as $key => $variables){
				
			?>
				<div class=" <?php echo ($is_tablet_device == 1) ? 'col-md-6 float-left' : 'col-md-4'; ?>"">
				<div class="col-md-12 <?php echo ($i == 0 || $i == 3 || $is_mobile_and_tablet == 1 || $is_tablet_device == 1 ) ? 'nopadding' : ''; ?>"> <h1 class="heading"><?php echo $key ?> Variables</h1></div>
				<?php  foreach($variables as $variable){ ?>
						<div class="col-md-12  <?php echo ($i == 0 || $i == 3 || $is_mobile_and_tablet == 1 || $is_tablet_device == 1 ) ? 'nopadding' : ''; ?>">#<?php echo $variable; ?></div>
				<?php } ?>
				</div>
			<?php $i++; } ?>
			</div>
			
</div>


<div class="form-white-holder" style="padding-bottom:20px;">
<input type="hidden" value="<?php echo !empty($details) ? $details->sms_flow_id : 0; ?>" name="sms_flow_id" id="sms_flow_id" class="field"/>
	<input type="submit" name="update" value="Save" class="btn-save" style="float:left;" />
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

<script>
$(window).load(function(){
	var template_type = $('.template_type').val();
	$('.send_sms_time_box').hide();
	$('.send_sms_time').removeAttr('required');
	if(template_type != "day_1" && template_type != "paid_trial_template" && template_type != "free_trial_template" && template_type != "admin_sms_template" && template_type != "admin_trialoffer_sms_template"){
		$('.send_sms_time_box').show();
		$('.send_sms_time').prop('required',true);
	}
})
	$(document).ready(function(){
		$('.template_type').change(function(){
			var template_type = $(this).val();
			
			$('.send_sms_time_box').hide();
			$('.send_sms_time').removeAttr('required');
			if(template_type != "day_1" && template_type != "paid_trial_template"  && template_type != "free_trial_template" && template_type != "admin_sms_template" && template_type != "admin_trialoffer_sms_template"){
				$('.send_sms_time_box').show();
				$('.send_sms_time').prop('required',true);
			}
			
			$('.sms_options_template').hide();
			if(template_type == "day_1"){
				$('.sms_options_template').show();
			}
			
		})
		
		
	})
</script>

<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
