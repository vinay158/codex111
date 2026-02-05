
<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>-->
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>lightbox/video_lightbox/css/lightbox.min.css">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>lightbox/video_lightbox/js/lightbox.js"></script>
<!-- unpkg : use the latest version of Video.js -->
<link href="https://unpkg.com/video.js/dist/video-js.min.css" rel="stylesheet">
<script src="https://unpkg.com/video.js/dist/video.min.js"></script>

	
<?php $this->load->view('includes/header'); ?>
<?php $this->load->view('includes/header/masthead');  ?>
<style type="text/css">

.onlinedojo_video_login .login_box{margin-top:50px;background:#fafafa;padding:50px}
.onlinedojo_video_login {margin-bottom:100px;}
.onlinedojo_video_login .title-main {
    border: none;
    margin-top: 40px;
    margin-bottom: 0px!important;
}
.onlinedojo_video_login .title-main h2 {
    line-height: inherit!important;
}
</style>

<script type="text/javascript">
$(window).load(function(){
	
})
	$(document).ready(function(){
		
		
		$('.submitSignUpForm').click(function(){
			 var err = 0;
			
			
			
			var name=$('#first_name2').val();
			if(name.length == 0){
				var err = 1;
				$('#first_name2').after('<div class="reds name_error2">Enter Your First Name</div>');
			}
			
			  
			var last_name=$('#last_name2').val();
			if(last_name.length == 0){
				var err = 1;
				$('#last_name2').after('<div class="reds last_name_error2"><?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?></div>');
			}
			
			
			var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
			var email=$('#form_email2').val();
			if(email.length == 0 || emailfilter.test($("#form_email2").val()) == false){
				var err = 1;
				$('#form_email2').after('<div class="reds email_error2"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
			}
			
			<?php if($multiLocation[0]->field_value == 1 ){ ?>
				var school=$('#school2').val();
				if(school == '' || school == null){
					var err = 1;
					$('#school2').after('<div class="reds school_name_error2"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
				}
				<?php } ?>
				
				
			var password=$('#password').val();
			if(password.length == 0){
				var err = 1;
				$('#password').after('<div class="reds password_error2">Enter Your Password</div>');
			}
			
			
		
			if(err == 0){
				return true;
			} else{
				return false;
			}
		  
		})
		
		
		$('#first_name2').keyup(function(){
					if($(this).val().length > 0){
						$('.name_error2').hide();
					} else{
						$('#first_name2').after('<div class="reds name_error2">Enter Your First Name</div>');
						
					}
			});
			
			$('#last_name2').keyup(function(){
					if($(this).val().length > 0){
						$('.last_name_error2').hide();
					} else{
						$('#last_name2').after('<div class="reds last_name_error2"><?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?></div>');
						
					}
			});
			
			
			$('#form_email2').keyup(function(){
					if($(this).val().length > 0){
						$('.email_error2').hide();
					} else{
						$('#form_email2').after('<div class="reds email_error2"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						
					}
			});
			
			
			<?php if($multiLocation[0]->field_value == 1 ){ ?>
			$('#school2').change(function(){
					if($(this).val() != ''){
						$('.school_name_error2').hide();
					} else{
						$('.school_name_error2').show();
						$('#school2').after('<div class="reds school_name_error2"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
						
					}
			});
			<?php } ?>
			
			$('#password').keyup(function(){
					if($(this).val().length > 0){
						$('.password_error2').hide();
					} else{
						$('#password').after('<div class="reds password_error2">Enter Your Password</div>');
						
					}
			});
	});		
</script>


<div class="mobile-contact">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 text-center"> <span class="no"><?php echo $this->query_model->getStaticTextTranslation('student_section'); ?></span>
        <div class="row">
          <?php if($site_settings[0]->hide_window != 'hide'): ?>
            <div class="col-xs-6 row-btn"> 
			<a class="btn btn-theme"  href="<?php echo $this->query_model->getTrialOfferUrl($site_settings[0]->url_call_to_action); ?>" target="<?php if($site_settings[0]->window == 'new'): echo '_blank'; endif; ?>"> 
			<?php $this->query_model->getStrReplace($site_settings[0]->call_to_action); ?></a> 
			</div>
			<?php endif; ?> <div class="col-xs-6 row-btn"> 
			<?php if($multiLocation[0]->field_value == 1 ){ ?>
				<a class="btn btn-theme" href="javascript:void(0);"  target="_blank"> <i class="fa fa-map-marker"> </i><?php echo ' '.count($allLocations).' '.$this->query_model->getStaticTextTranslation('locations'); ?></a>
			<?php } else{ ?>
			<a class="btn btn-theme" href="<?php echo  $this->query_model->getFindUs($mainLocation[0]->address,$mainLocation[0]->suite,$mainLocation[0]->city,$mainLocation[0]->state,$mainLocation[0]->zip); ?>"  target="_blank"> <i class="fa fa-map-marker"></i> <?php echo $this->query_model->getStaticTextTranslation('find_us'); ?> </a>
			<?php } ?>
			 </div>
        </div>
      </div>
      <div class="clearfix"></div>
    </div>
  </div>
</div>
<!-- blog list -->


<section id="video-album" class="section onlinedojo_video_login onlineuser_forgot_password">
  <div class="container">
    <div class="row">
        <div class="col-md-12 col-xs-12">
            <div class="title-main">
              <h2><span><?php echo $page_title; ?> </span></h2>
            </div>
		  <div class="col-sm-8 col-sm-offset-2 text-center login_box">
			 <div class="login-form">
			 <?php $get_unique_id = $this->query_model->getUniqueNumberForCustomField(); ?>
				<form class="row" method="post" id="" action="<?php echo base_url().$signup_slug->slug.'/save-new-user/'.$get_unique_id ?>">
		
		
		<!--<div class="col-md-12 col-sm-12"><h3>Personal Info</h3></div> -->
		
			<div class="col-md-6 col-sm-6">
				<div class="form-group">
				  <input type="text" class="form-control" name="firstname" value="" id="first_name2" placeholder="First Name">
				</div>
			</div>  
			
			<div class="col-md-6 col-sm-6">
				<div class="form-group">
				  <input type="text" class="form-control" name="lastname" value="" id="last_name2" placeholder="<?php echo $this->query_model->getStaticTextTranslation('last_name'); ?>">
				</div>
			</div> 

			<div class="col-md-6 col-sm-6">
				<div class="form-group">
				  <input type="text" class="form-control" name="email" value="" id="form_email2" placeholder="<?php echo $this->query_model->getStaticTextTranslation('email'); ?>">
				</div>
			</div>
			
			<div class="col-md-6 col-sm-6">
				<div class="form-group">
				  <input type="text" class="form-control" name="phone" value="" id="phone" placeholder="<?php echo $this->query_model->getStaticTextTranslation('phone'); ?>">
				</div>
			</div>
			
			<div class="col-md-6 col-sm-6">
				<div class="form-group">
				  <input type="password" class="form-control" name="password" value="" id="admin_login_password" placeholder="<?php echo $this->query_model->getStaticTextTranslation('password'); ?>">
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
			
			<div class="col-md-6 col-sm-6">
				<div class="form-group">
					 <input type="password" name="confirm_password" id="admin_login_confirm_password" class="form-control" placeholder="Confirm password" input_type="hide"  autocomplete="new-password"  required />
					<div id="passwordMatchMessage"></div>
				</div>
			</div>
			
			
			
			<div class="col-md-6 col-sm-6"   style="display:none">
				<div class="form-group">
				  <input type="text" class="form-control" name="dojo_password" value="" id="phone" placeholder="Dojo <?php echo $this->query_model->getStaticTextTranslation('password'); ?>">
				</div>
			</div>
			
			
			<?php if($multiLocation[0]->field_value == 1){ ?>
			<div class="col-md-12 col-sm-12">
				<div class="form-group">
				  <select name="location" class="form-control" id="school2">
					  <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
					  <?php foreach($allLocations as $location): ?>
						<option  value="<?=$location->id;?>"><?=$location->name;?> </option>
					<?php endforeach;?>
					<option value="virtual_student_only">Virtual student only</option>
					
				  </select>
				</div>
			</div>
			<?php } ?>

		<input type="hidden" class="page_url" name="page_url" value="<?php echo !empty($signup_slug) ? '/'.$signup_slug->slug : ''; ?>" />
		
		<div class="col-md-12 col-sm-12">
			<div class="form-group">
				
				<input type="submit" name="submit" value="Sign Up" id="submit_user" class="btn btn-readmore submitSignUpForm btn-block submit button" id="">
			</div>
		</div>
		
		
		
		
		
		
		
	</form>
				
			 </div>
		  </div>
	   </div>
	  
	</div>
 </section>      
      


			
<script>
	$(document).ready(function() {
        
			
		$('body').on('click','#submit_user',function(){
			
			  var password = $('#admin_login_password').val();
			  var confirmPassword = $('#admin_login_confirm_password').val();
				$('#passwordMatchMessage').html('');
				if (password.length < 7) {
					$('#passwordMatchMessage').html('Password must be at least 7 characters long').css('color', 'red');
					event.preventDefault();  // Prevent form submission
					return false;
				}else if(checkStrength(password) != "Strong"){
					$('#passwordMatchMessage').html('Password is not strong').css('color', 'red');
					event.preventDefault();  // Prevent form submission
					return false;
				}
			  // Compare values
			  if (password === confirmPassword) {
				//$('#passwordMatchMessage').html('Passwords match!').css('color', 'green');
				$('#passwordForm').submit();
			  } else {
				$('#passwordMatchMessage').html('Password and Confirm Password must be the same.').css('color', 'red');
				event.preventDefault();
				return false;
			  }
		});
		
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


<?php $this->load->view('includes/footer'); ?> 

