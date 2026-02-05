<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script src="http://code.jquery.com/jquery-1.8.2.js"></script>
<script src="http://code.jquery.com/ui/1.9.0/jquery-ui.js"></script>
<script src="js/ckeditor_full/ckeditor.js"></script>
<script>
	$(document).ready(function(){
		 CKEDITOR.replace(  'ckeditor_mini_header_title', 
									{ customConfig : 'config.js' }
							);
							
		 CKEDITOR.replace(  'ckeditor_mini_admin_title', 
									{ customConfig : 'config.js' }
							);
		
	});
</script>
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




<div class="form-light-holder" style="overflow:auto;">
		<div class="adsUrl">
			<h1 style="padding-bottom: 5px;">Template Type</h1>
			<select class="field template_type"  required="true" disabled>
				<option value="">-Select Template Type-</option>
				<?php foreach($template_types as $key => $template_type){
				?>
				<option value="<?php echo $key; ?>" <?php echo (!empty($details) && $details->calendar_template_type == $key) ? 'selected=selected' : ''; ?>><?php echo $template_type; ?></option>
				<?php } ?>
			</select>
			<input type="hidden" name="template_type" value="<?php echo $details->calendar_template_type; ?>">
		</div>
		<div class="linkTarget send_sms_time_box"  style="display:none">
			
		</div>
</div>
<div class="form-light-holder">
	<h1>Client Email Subject</h1>
	<input type="text" value="<?php echo !empty($details) ? $this->query_model->getStrReplaceAdmin($details->subject) : ''; ?>" name="subject" required="true" id="subject" class="field full_width_input" placeholder="Enter your email subject" style="" />
</div>
<div class="form-light-holder" style="overflow:auto;">
			<h1 style="padding-bottom: 5px;">Client Email Template</h1>
			<textarea type="text" id="ckeditor_mini_header_title" name="description" class="field full_width_input" style=""><?php echo !empty($details) ? $details->description : ''; ?></textarea>
		
</div>

<div class="form-light-holder" style="margin-top:50px">
	<h1>Admin Email Subject</h1>
	<input type="text" value="<?php echo !empty($details) ? $this->query_model->getStrReplaceAdmin($details->admin_subject) : ''; ?>" name="admin_subject" required="true" id="subject" class="field full_width_input" placeholder="Enter your email subject" style="" />
</div>

<div class="form-light-holder" style="overflow:auto;">
			<h1 style="padding-bottom: 5px;">Admin Email Template</h1>
			<textarea type="text" id="ckeditor_mini_admin_title" name="admin_description" class="field full_width_input" style=""><?php echo !empty($details) ? $details->admin_description : ''; ?></textarea>
		
</div>

<div class="form-light-holder  row row-xs align-items-center  email_varibles" style="overflow:auto;">
			<div class="col-md-12"><h1 style="padding-bottom: 5px;">Variables:</h1></div>
			<div class="col-md-12"><em>Please use variables in email template</em></div>
			
<?php 
					
	$variablesArr = array(
						'Meta Info ' => array('{SITE_TITLE}','{SCHOOL_OWNER_NAME}','{SCHOOL_URL}','#SITE_LOGO','#URL_SCHOOL'),
						
						
						'School and location'=>array('{SCHOOL_LOCATION_NAME}','{SCHOOL_LOCATION_PHONE_NUMBER}','{SCHOOL_LOCATION_EMAIL}','{SCHOOL_LOCATION_MASTER_INSTRUCTOR}','{SCHOOL_LOCATION_ADDRESS}','{SCHOOL_LOCATION_SUITE}','{SCHOOL_LOCATION_CITY}','{SCHOOL_LOCATION_STATE}','{SCHOOL_LOCATION_ZIP_CODE}','{SCHOOL_LOCATION_FACEBOOK_URL}','{SCHOOL_LOCATION_INSTAGRAM_URL}','{SCHOOL_LOCATION_YOUTUBE_URL}','{SCHOOL_LOCATION_YELP_URL}'),
						
						
						'Event Info' => array('EVENT_TITLE','EVENT_OWNER_NAME','EVENT_OWNER_EMAIL','EVENT_LOCATION','EVENT_PARTICIPANT_NAME','EVENT_PARTICIPANT_EMAIL','EVENT_START_TIME','EVENT_END_TIME','EVENT_CANCEL_URL','EVENT_RESCHEDULE_URL','EVENT_TIMEZONE','BOOKING_CANCEL_REASON','ADD_CALENDAR_BUTTON')
						
					);
					
?>
			<div class="col-md-12 row row-xs">
			<?php 
			$i = 0;
			foreach($variablesArr as $key => $variables){
				
			?>
				<div class="col-md-4">
				<div class="col-md-12 <?php echo ($i == 0 || $i == 3) ? 'nopadding' : ''; ?>"> 
				<h1 class="heading"><?php echo $key ?> Variables</h1>
				</div>
				<?php  foreach($variables as $variable){ ?>
					<div class="col-md-12  <?php echo ($i == 0 || $i == 3) ? 'nopadding' : ''; ?>"><?php echo ($key != "Event Info") ? $variable : '#'.$variable ; ?> <?php echo ($variable == "#URL_SCHOOL") ? '<em>(Note: Only for Link / Anchor tag</em>)' : ''; ?></div>
				<?php } ?>
						
				</div>
			<?php $i++; } ?>
			</div>
			
</div>


<div class="form-white-holder" style="padding-bottom:20px;">
<input type="hidden" value="<?php echo !empty($details) ? $details->mail_flow_id : 0; ?>" name="mail_flow_id" id="mail_flow_id" class="field"/>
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


<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
