<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<!--<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.9.0/themes/base/jquery-ui.css" />
    <script src="http://code.jquery.com/jquery-1.8.2.js"></script>
    <script src="http://code.jquery.com/ui/1.9.0/jquery-ui.js"></script>    
	<link rel="stylesheet" href="/resources/demos/style.css" />
    <script>
    $(function() {
        $( "#start" ).datepicker({ dateFormat: "yy-mm-dd" });

    });
    $(function() {
        $( "#expire" ).datepicker({ dateFormat: "yy-mm-dd" });
        
    });
    </script> -->
<div class="az-content-body-left advanced_page custom_full_page edit_user_profile_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title">Add: User</h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
<div class="gen-holder">
	<div class="gen-panel-holder" style="width: 100%">
	<div class="gen-panel">
		
		<div class="panel-body">
		<div class="panel-body-holder">
		<div class="form-holder">
<div class="mb-3 main-content-label page_main_heading">Add: User</div>
<form id="blog_form" action="" method="post" enctype="multipart/form-data">
<script language="javascript">
// DOJO 04/11
$(window).load(function(){
	$.each( $( ".UserType" ), function() {
		
		if ($(this).is(":checked"))
		{
		 	var userTypeValue = $(this).val();
			var userTypeValue = $(this).val();
			$('.FaceBookUserBox,.GoogleUserBox,.NoramlUserBox').hide();
			if(userTypeValue == 'FaceBookUser'){
				$('.FaceBookUserBox').show();
			}else if(userTypeValue == 'GoogleUser'){
				$('.GoogleUserBox').show();
			}else if(userTypeValue == 'NoramlUser'){
				$('.NoramlUserBox').show();
			}
		}
		
		
	});
});


$(document).ready(function(){
	$("#main_title").keyup(function(){
		$("#sef_title").html($(this).val());
	})

	// DOJO 04/11
	
	$('.UserType').change(function(){
		var userTypeValue = $(this).val();
		$('.FaceBookUserBox,.GoogleUserBox,.NoramlUserBox').hide();
		if(userTypeValue == 'FaceBookUser'){
			$('.FaceBookUserBox').show();
		}else if(userTypeValue == 'GoogleUser'){
			$('.GoogleUserBox').show();
		}else if(userTypeValue == 'NoramlUser'){
			$('.NoramlUserBox').show();
		}
		
	});
	
	
})
</script>
<!---- DOJO 18/11 --->
<div class="form-light-holder">
<div class="row row-xs align-items-center">
	
	<div class="col-md-8  mg-t-5 mg-md-t-0">
	<div class="row mg-t-10">
		<div class="col-lg-3">
		  <label class="rdiobox">
			<input type="radio" class="UserType" name="user_type" value="FaceBookUser" />
			<span>Facebook Login</span>
		  </label>
		</div><!-- col-3 -->
		<div class="col-lg-3">
		  <label class="rdiobox">
			<input type="radio" class="UserType" name="user_type" value="GoogleUser" />
			<span>Google Login</span>
		  </label>
		</div>
		<div class="col-lg-3  mg-lg-t-0">
		  <label class="rdiobox">
			<input type="radio" class="UserType" name="user_type" value="NoramlUser"  checked="checked" />
			<span>Custom Login</span>
		  </label>
		</div><!-- col-3 -->
		</div>
	</div>
</div>

</div>

<span class="NoramlUserBox">
<div class="form-light-holder   d-md-flex  dual_input">
	<div class="adsUrl form-group">
	<h1>User Name</h1>
	<input type="text" value="" name="username" id="username" class="field" placeholder="Enter user name here"   autocomplete="new-username"/>
	</div>
	
	<div class="linkTarget form-group">
		<h1>Password</h1>
		<input type="password" name="password" id="admin_login_password" class="field" placeholder="Enter password here" input_type="hide"   autocomplete="new-password"/>
		
		<div class="input-group-append view_password">
				
				<span class="input-group-text" id="basic-addon2"><i class="far fa-eye"></i></span>
			  </div>
			  
		<div id="popover-password" style="display:none">
			<p>Password Strength: <span id="result"> </span></p>
			<div class="progress">
				<div id="password-strength" class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width:0%">
				</div>
			</div>
			<ul class="list-unstyled">
				
				<li class=""><span class="low-upper-case-2"><i class="fa fa-file-text" aria-hidden="true"></i> &nbsp;  1 Uppercase</span></li>
				<li class=""><span class="low-upper-case"><i class="fa fa-file-text" aria-hidden="true"></i> &nbsp; 1 Lowercase </span></li>
				<li class=""><span class="one-number"><i class="fa fa-file-text" aria-hidden="true"></i> &nbsp;1 Number (0-9)</span></li>
				<li class=""><span class="one-special-char"><i class="fa fa-file-text" aria-hidden="true"></i> &nbsp;1 Special Character (!@#$%^&*).</span></li>
				<li class=""><span class="eight-character"><i class="fa fa-file-text" aria-hidden="true"></i>&nbsp; Atleast 7 Character</span></li>
			</ul>
		</div>
	</div>
</div>

</span>

<!--- </code > --->
<div class="form-light-holder  d-md-flex  dual_input" style="">
	<div class="adsUrl form-group">
		<h1>First Name</h1>
		<input type="text" name="firstname" id="firstname" class="field"  placeholder="Enter first name here" required />
	</div>
	
	<div class="linkTarget form-group">
		<h1>Last Name</h1>
		<input type="text" name="lastname" id="lastname" class="field" placeholder="Enter last name here" required />
	</div>
</div>


<div class="form-light-holder FaceBookUserBox" style="display:none">
	<h1>FaceBook Email Address</h1>
	<input type="text" value="" name="facebook_email" id="facebook_email" class="field" placeholder="Enter Facebook email address here"/>
</div>

<div class="form-light-holder GoogleUserBox" style="display:none">
	<h1>Google Email Address</h1>
	<input type="text" value="" name="google_email" id="google_email" class="field" placeholder="Enter Google email address here"/>
</div>

<div class="form-light-holder">
	<h1>Email Address</h1>
	<input type="text" name="email" id="email" class="field" placeholder="Enter email address here"/>
</div>


<?php $pages_arr = config_item('pages'); ?>
<div class="mb-3 main-content-label page_main_heading">Set Permissions</div>
<div class="form-light-holder">
	
	<div class="row row-xs align-items-center align-items-baseline mg-b-20 add_user_permissions">
		
		<div class="col-md-4">
		<?php if(!empty($leads_tab)){ ?>
			<h1>Dojo Leads</h1>
			<?php foreach ($leads_tab as $key => $value): 
					/*if($value['slug'] == 'admin/leads/orders' || $value['slug'] == 'admin/leads/birthdayparties' || $value['slug'] == 'admin/leads/contactus'){
						$checked_2 = 'checked=checked';
					}else{
						$checked_2 = '';
					}*/
					
					$checked_2 = 'checked=checked';
			?>
					<label class="ckbox"><input type="checkbox" name="leads[]" value="<?=$value['slug']?>" <?= $checked_2; ?> ><span><?=$value['title']?></span></label>
			<?php endforeach; ?>
			<?php } ?>
			
			<?php if(!empty($school_info_tab)){ ?>
		
			<h1>School Info</h1>
			<?php 
			
				foreach ($school_info_tab as $key => $value):
					
					/*if($value['slug'] == 'admin/setting'){
						$checked1 = 'checked=checked';
					}else{
						$checked1 = '';
					}*/
					
					$checked1 = 'checked=checked';
			?>
					<label class="ckbox"><input type="checkbox" name="school_info[]" value="<?=$value['slug']?>" <?php echo $checked1 ?>><span><?=$value['title']?></span></label>
			<?php endforeach; ?>
		<?php } ?>
		
			<?php if(!empty($twilio_sms_messenger)){ ?>
			<h1>Dojo SMS</h1>
			<?php 
				foreach ($twilio_sms_messenger as $key => $value):
					$checked1 = 'checked=checked';
			?>
					<label class="ckbox"><input type="checkbox" name="twilio_sms_messenger[]" value="<?=$value['slug']?>" <?php echo $checked1 ?>><span><?=$value['title']?></span></label>
			<?php endforeach; ?>
			<?php } ?>
			
			<?php if(!empty($appointment_scheduler)){ ?>
			<h1>Dojo SMS</h1>
			<?php 
				foreach ($appointment_scheduler as $key => $value):
					$checked1 = 'checked=checked';
			?>
					<label class="ckbox"><input type="checkbox" name="appointment_scheduler[]" value="<?=$value['slug']?>" <?php echo $checked1 ?>><span><?=$value['title']?></span></label>
			<?php endforeach; ?>
			<?php } ?>
		</div>
		
		
		
		<?php if(!empty($student_section_tab)){ ?>
		<div class="col-md-4">
			<h1>Student Section</h1>
			<?php foreach ($student_section_tab as $key => $value):
			
				$show = 1;
					$this->db->select('video_thread');
					$is_video_thread = $this->query_model->getByTable('tblsite');
					$is_video_thread = 	$is_video_thread[0]->video_thread;
					
						if($value['slug'] == "admin/gallery"){
							if($is_video_thread == 1){
								$show = 0;
							}
						}elseif($value['slug'] == "admin/albums/view"){
							if($is_video_thread == 0){
								$show = 0;
							}
						}
						
				
						
						/*if($value['slug'] == 'admin/offers/studentsection_homepage' || $value['slug'] == 'admin/news' || $value['slug'] == 'admin/classschedule' || $value['slug'] == 'admin/calendar' || $value['slug'] == 'admin/gallery' || $value['slug'] == 'admin/downloads' || $value['slug'] == 'admin/offers/view' || $value['slug'] == 'admin/passwordprotection'){
							$checked_4 = 'checked=checked';
						}else{
							$checked_4 = '';
						}*/
						
						$checked_4 = 'checked=checked';
					
					if($show == 1){
			
			 ?>
					<label class="ckbox"><input type="checkbox" name="contact[]" value="<?=$value['slug']?>" <?= $checked_4; ?>><span><?=$value['title']?></span></label>
			<?php } endforeach; ?>
		</div>
		<?php } ?>
		
		
		<?php if(!empty($website_editor_tab)){ ?>
			<div class="col-md-4">
				<h1>Website Editor</h1>
				<?php foreach ($website_editor_tab as $key => $value): //$multi_trial_offer[0]->field_value?> 
						
						<?php 
							$is_display_tab = 1;
							/*if($value['slug'] == "admin/onlinespecial"){
								if($multi_trial_offer[0]->field_value == 1){
									$is_display_tab = 0; 
								}
							}elseif($value['slug'] == "admin/unique_onlinespecial"){
								if($multi_trial_offer[0]->field_value == 0){
									$is_display_tab = 0;
								}
							} */
							
							if($value['slug'] == "admin/onlinespecial" || $value['slug'] == "admin/unique_onlinespecial" || $value['slug'] == "admin/home" || $value['slug'] == "admin/aboutus"  || $value['slug'] == "admin/school/view" ){
								$is_display_tab = 0;
							}
							
							if($is_display_tab == 1){
								
								if($value['slug'] == 'admin/programs' || $value['slug'] == 'admin/page' || $value['slug'] == 'admin/page/privacy_policy' || $value['slug'] == 'admin/page/terms_conditions'){
									$checked_9 = '';
								}else{
									$checked_9 = 'checked=checked';
								}
						?>
						<label class="ckbox"><input type="checkbox" name="website_editor[]" value="<?=$value['slug']?>"  <?= $checked_9; ?>><span><?=$value['title']?></span></label>
							<?php } ?>
				<?php endforeach; ?>
				</div>
		<?php } ?>
		
		
	</div>
	<div class="row row-xs align-items-center align-items-baseline  mg-b-20  add_user_permissions">	
	<?php 
			$is_multi_school = $this->query_model->getBySpecific('tblconfigcalendar','field_name','multi_schools');
			
			$active_multi_school = 0;
			if($is_multi_school[0]->field_value == 1){
				$active_multi_school = 1;
			}
														
		?>
		<?php if(!empty($home_tab)){ ?>
		<div class="col-md-<?php echo ($active_multi_school == 1) ? '3' : '4'; ?>">
			<h1>Homepage</h1>
			<?php 
			
				foreach ($home_tab as $key => $value):
					
					if($value['slug'] == 'admin/featuredprograms' || $value['slug'] == 'admin/home/aboutus' || $value['slug'] == 'admin/ads' || $value['slug'] == 'admin/testimonials'){
						$checked1 = 'checked=checked';
					}else{
						$checked1 = '';
					}
			?>
					<label class="ckbox"><input type="checkbox" name="home[]" value="<?=$value['slug']?>" <?php echo $checked1 ?>><span><?=$value['title']?></span></label>
			<?php endforeach; ?>
		</div>
		<?php } ?>
		
		<?php if(!empty($aboutus_tab)){ ?>
		<div class="col-md-<?php echo ($active_multi_school == 1) ? '3' : '4'; ?>">
			<h1>About</h1>
			<?php foreach ($aboutus_tab as $key => $value):
						if($value['slug'] == 'admin/about/about_header' || $value['slug'] == 'admin/about/ourschool' || $value['slug'] == 'admin/staff'){
							$checked_3 = 'checked=checked';
						}else{
							$checked_3 = '';
						}
			
			 ?>
					<label class="ckbox"><input type="checkbox" name="about[]" value="<?=$value['slug']?>" <?= $checked_3; ?>><span><?=$value['title']?></span></label>
			<?php endforeach; ?>
		</div>
		<?php } ?>
		<!--<div style="float:left;padding-right: 40px;">
			Contact Us<br>
			<?php foreach ($contactus_tab as $key => $value): ?>
					<input type="checkbox" name="contact[]" value="<?=$value['slug']?>" checked="checked"><?=$value['title']?><br>
			<?php endforeach; ?>
		</div>-->
		
		<?php if(!empty($school_tab) && $active_multi_school == 1){ ?>
		<div class="col-md-<?php echo ($active_multi_school == 1) ? '3' : '4'; ?>">
			<h1>School</h1>
			<?php 
			
				foreach ($school_tab as $key => $value):
					
			?>
					<label class="ckbox"><input type="checkbox" name="school[]" value="<?=$key?>" ><span><?=$value?></span></label>
			<?php endforeach; ?>
		</div>
		<?php } ?>
		
		
		<div class="col-md-<?php echo ($active_multi_school == 1) ? '3' : '4'; ?>">
			<h1>Trial Offer</h1>
			<?php if($multi_trial_offer[0]->field_value == 0){ ?>
			<?php if(!empty($trial_offer_tab)){ ?>
				<?php foreach ($trial_offer_tab as $key => $value): 
						if($value['slug'] == 'admin/onlinespecial'){
							$checked_5 = 'checked=checked';
						}else{
							$checked_5 = '';
						}
				?>	
						<label class="ckbox"><input type="checkbox" name="trial_offer[]" value="<?=$value['slug']?>" <?= $checked_5; ?>><span><?=$value['title']?></span></label>
						
				<?php endforeach; ?>
			<?php } ?>
			<?php }else{ ?>
			
			<?php if(!empty($unique_trial_offer_tab)){ ?>
				<?php foreach ($unique_trial_offer_tab as $key => $value): 
						if($value['slug'] == 'admin/unique_onlinespecial'){
							$checked_5 = 'checked=checked';
						}else{
							$checked_5 = '';
						}
				?>	
						<label class="ckbox"><input type="checkbox" name="unique_trial_offer[]" value="<?=$value['slug']?>" <?= $checked_5; ?>><span><?=$value['title']?></span></label>
						
				<?php endforeach; ?>
			<?php } ?>
			<?php } ?>
			
		</div>
		
		
		
		
		</div>
	<div class="row row-xs align-items-center align-items-baseline mg-b-20 add_user_permissions">
		
		
		
		
		<div class="col-md-4">
		
		<?php if(!empty($website_performance_tab)){ ?>
			<h1>Website Performance</h1>
			<?php foreach ($website_performance_tab as $key => $value):	?>
					<label class="ckbox"><input type="checkbox" class="website_performance" name="website_performance[]" value="<?=$value['slug']?>"><span><?=$value['title']?></span></label>
			<?php endforeach; ?>
		<?php } ?>
		<?php if(!empty($others)){ ?>
			<h1>Other</h1>
			<?php foreach ($others as $key => $value): 
			
					if($value['slug'] == 'admin/dashboard' || $value['slug'] == 'admin/onlinespecial' || $value['slug'] == 'admin/blogs' || $value['slug'] == 'admin/programs' || $value['slug'] == 'admin/contact'){
							$checked_6 = 'checked=checked';
						}else{
							$checked_6 = '';
						}
			?>
					<label class="ckbox"><input type="checkbox" class="otherLinks" name="other[]"  menu_slug="<?php echo str_replace('admin/','',$value['slug'])?>"  value="<?=$value['slug']?>" <?= $checked_6; ?>><span><?=$value['title']?></span></label>
			<?php endforeach; ?>
			<?php } ?>
		</div>
		
		
		<?php if(!empty($settings_tab)){ ?>
		<div class="col-md-4">
			<h1>Settings</h1>
			<?php foreach ($settings_tab as $key => $value): 
					
					if($value['slug'] == 'admin/blacklist-ips'){
						$checked_5 = 'checked=checked';
					}else{
						$checked_5 = '';
					}
					
					//$checked_5 = '';
			?>	
					<label class="ckbox"><input type="checkbox" name="setting[]" value="<?=$value['slug']?>" <?= $checked_5; ?> class="<?php echo ($value['slug'] == "admin/social-reviews") ? 'social-reviews-checkbox' : ''; ?>"  <?php echo ($value['slug'] == "admin/social-reviews") ? 'disabled' : ''; ?> ><span><?=$value['title']?></span></label>
					
			<?php endforeach; ?>
		</div>
	<?php } ?>
	
	
		<?php if(!empty($forms_tab)){ ?>
		<div class="col-md-4">
			<h1>Forms</h1>
			<?php 
			
				foreach ($forms_tab as $key => $value):
					
					/*if($value['slug'] == 'admin/form_modules'){
						$checked1 = 'checked=checked';
					}else{
						$checked1 = '';
					}*/
					
				$checked1 = '';
			?>
					<label class="ckbox"><input type="checkbox" name="forms[]" value="<?=$value['slug']?>" <?php echo $checked1 ?>  class="<?php echo ($value['slug'] == "admin/elasticemail") ? 'elasticemail-checkbox' : ''; ?>"  <?php echo ($value['slug'] == "admin/elasticemail") ? 'disabled' : ''; ?>  ><span><?=$value['title']?></span></label>
			<?php endforeach; ?>
		</div>
		<?php } ?>
		
		
		
		
		
	</div>	
</div>


<div class="form-white-holder" style="padding-bottom:20px;">
	<input type="submit" name="update" value="Save" id="submit_user"  class="btn-save" style="float:left;" />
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
	$(document).ready(function() {
        
		$('body').on('click','.otherLinks',function(){
			var menu_slug = $(this).attr('menu_slug');
			if(menu_slug == "elasticemail" || menu_slug == "social-reviews"){
				if($(this).prop('checked')){
					$('.'+menu_slug+'-checkbox').prop('checked', true);
				}else{
					$('.'+menu_slug+'-checkbox').removeAttr('checked');
				}
			}
		})
        
		
        $('#admin_login_password').keyup(function() {
            var password = $('#admin_login_password').val();
			
			/*if(password.length > 6){
				alert(checkStrength(password));
			}*/
			if(password.length > 0){
				console.log('===>'+checkStrength(password));
				$('#popover-password').show();
				if (typeof checkStrength(password)  === "undefined") {
					console.log('pass==>'+checkStrength(password));
					$('#submit_user').attr('disabled','disabled');
				}else{
					console.log('pass new==>'+checkStrength(password));
					if(checkStrength(password) == "Strong"){
						$('#submit_user').removeAttr('disabled');
					}else{
						$('#submit_user').attr('disabled','disabled');
					}
					
				}
			}else{
				$('#popover-password').hide();
				$('#password-strength').css('width','0px');
				$('#submit_user').removeAttr('disabled');
			}
        });
        

        function checkStrength(password) {
            var strength = 0;


            //If password contains both lower case characters, increase strength value.
			
           // if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) {
			   
            if (password.match(/([a-z])/)) {
				//console.log('pass1');
                strength += 1;
                $('.low-upper-case').addClass('text-success');
                $('.low-upper-case i').removeClass('fa-file-text').addClass('fa-check');
                $('#popover-password-top').addClass('hide');


            } else {
				//console.log('pass2');
                $('.low-upper-case').removeClass('text-success');
                $('.low-upper-case i').addClass('fa-file-text').removeClass('fa-check');
                $('#popover-password-top').removeClass('hide');
            }
			
			//If password contains both lower and uppercase characters, increase strength value.
            if (password.match(/([A-Z])/)) {
				//console.log('pass3');
                strength += 1;
                $('.low-upper-case-2').addClass('text-success');
                $('.low-upper-case-2 i').removeClass('fa-file-text').addClass('fa-check');
                $('#popover-password-top').addClass('hide');


            } else {
				//console.log('pass4');
                $('.low-upper-case-2').removeClass('text-success');
                $('.low-upper-case-2 i').addClass('fa-file-text').removeClass('fa-check');
                $('#popover-password-top').removeClass('hide');
            }

            //If it has numbers and characters, increase strength value.
            if (password.match(/([a-zA-Z])/) && password.match(/([0-9])/)) {
				//console.log('pass5');
                strength += 1;
                $('.one-number').addClass('text-success');
                $('.one-number i').removeClass('fa-file-text').addClass('fa-check');
                $('#popover-password-top').addClass('hide');

            } else {
				//console.log('pass6');
                $('.one-number').removeClass('text-success');
                $('.one-number i').addClass('fa-file-text').removeClass('fa-check');
                $('#popover-password-top').removeClass('hide');
            }

            //If it has one special character, increase strength value.
            if (password.match(/([!,%,&,@,#,$,^,*,?,_,~])/)) {
				//console.log('pass7');
                strength += 1;
                $('.one-special-char').addClass('text-success');
                $('.one-special-char i').removeClass('fa-file-text').addClass('fa-check');
                $('#popover-password-top').addClass('hide');

            } else {
				//console.log('pass8');
                $('.one-special-char').removeClass('text-success');
                $('.one-special-char i').addClass('fa-file-text').removeClass('fa-check');
                $('#popover-password-top').removeClass('hide');
            }

            if (password.length > 6) {
				//console.log('pass9');
                strength += 1;
                $('.eight-character').addClass('text-success');
                $('.eight-character i').removeClass('fa-file-text').addClass('fa-check');
                $('#popover-password-top').addClass('hide');

            } else {
				//console.log('pass10');
                $('.eight-character').removeClass('text-success');
                $('.eight-character i').addClass('fa-file-text').removeClass('fa-check');
                $('#popover-password-top').removeClass('hide');
            }

			//console.log('strength==>'+strength);


            // If value is less than 2

            if (strength < 2) {
                $('#result').removeClass()
                $('#password-strength').addClass('progress-bar-danger');
				$('#password-strength').css('background-color','#d9534f');
                $('#result').addClass('text-danger').text('Very Weak');
                $('#password-strength').css('width', '10%');
            } else if (strength == 2) {
                $('#result').addClass('good');
                $('#password-strength').removeClass('progress-bar-danger');
                $('#password-strength').addClass('progress-bar-warning');
				$('#password-strength').css('background-color','#f0ad4e');
                $('#result').addClass('text-warning').text('Weak')
                $('#password-strength').css('width', '60%');
                return 'Weak'
            } else if (strength >= 5) {
                $('#result').removeClass()
                $('#result').addClass('strong');
                $('#password-strength').removeClass('progress-bar-warning');
                $('#password-strength').addClass('progress-bar-success');
                $('#password-strength').css('background-color','#5cb85c');
                $('#result').addClass('text-success').text('Strong');
                $('#password-strength').css('width', '100%');

                return 'Strong'
            }

        }

    });
	</script>
<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
