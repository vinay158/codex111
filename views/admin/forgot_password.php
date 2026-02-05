<?php 

		$this->db->select(array('https','title','favicon_icon_img'));
$query = $this->db->get_where('tblsite', array( 'id' => 1));
		$site_settings = $query->row_array();
		$check_http = $site_settings['https'];
$redirect_page = '';

$folder = $_SERVER['CONTEXT_PREFIX'];





$_SERVER['REQUEST_URI'] = str_replace($folder,'',$_SERVER['REQUEST_URI']);
$siteUrl = $this->query_model->getSiteUrl();

$scriptUrl = (isset($_SERVER['SCRIPT_URI']) && !empty($_SERVER['SCRIPT_URI'])) ? parse_url($_SERVER['SCRIPT_URI']) : '';
//$scriptUrl = isset($scriptUrl['host']) ? $scriptUrl['host'] : '';
$scriptUrl = isset($scriptUrl['host']) ? $scriptUrl['host'] : $_SERVER['HTTP_HOST'];

if(isset($_SERVER['REQUEST_URI'])){

	$prefix = $_SERVER['REQUEST_URI'];
	$sitePrefix = explode('/', $prefix);
	
	if(!empty($sitePrefix) && isset($sitePrefix[1])){
		
		$redirect_page = $sitePrefix[1];
		
		if ( $_SERVER['REQUEST_SCHEME'] == 'http' && $check_http == 1) {
			$redirectUrl = 'https://'.$siteUrl.$_SERVER['REQUEST_URI'];
			
			redirect($redirectUrl,'location',301);
		}
		
		
		if($_SERVER['REQUEST_SCHEME'] == 'https' && $check_http == 0){
				
			redirect("http://".$siteUrl.$_SERVER['REQUEST_URI'],'location',301);
		}
	
		$mainSiteUrl = str_replace($folder,'',$siteUrl);
		$mainSiteUrl = strtolower($mainSiteUrl);
		$scriptUrl = strtolower($scriptUrl);
		if($scriptUrl != $mainSiteUrl){
			
			if( $_SERVER['REQUEST_SCHEME'] == 'https' && $check_http == 1){
				$redirectUrl = 'https://'.$siteUrl.$_SERVER['REQUEST_URI'];
				
				redirect($redirectUrl,'location',301);
			}
		}
		
	}
} 

?>

<?php 
	// DOJO 03/11
	$ref_url = 'admin/dashboard';
	if(isset($_GET['ref_url'])){
		$ref_url = $_GET['ref_url'];
	}
	
	if(isset($_GET['ref_url']) && $_GET['ref_url'] == 'admin'){
		$ref_url = 'admin/dashboard';
	}
	
	
$reffer_url = base_url().$ref_url;
	
	$admin_after_login_redirct_url = $this->session->userdata('admin_after_login_redirct_url');
	if($admin_after_login_redirct_url != ""){
		$reffer_url = $admin_after_login_redirct_url;
	}elseif(isset($_SERVER['HTTP_REFERER'])){
		$reffer_url = $_SERVER['HTTP_REFERER'];
	}
	
	//echo $reffer_url; 
	
	
$pwa_setting = $this->query_model->getbySpecific('tbl_pwa_settings', 'id', 1);

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Global site tag (gtag.js) - Google Analytics -->
   
    
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	
	<?php  if(!empty($pwa_setting) && $pwa_setting[0]->type == 1){ ?>
	<!-- ////working code for PWA App -->
	<meta name="mobile-web-app-capable" content="yes">
	<meta name="application-name" content="<?php echo $pwa_setting[0]->name ?>">
	<!--<link rel="icon" sizes="512x512" href="/upload/pwa_icons/<?php echo $pwa_setting[0]->icon_image ?>">-->

	<!-- Add to homescreen for Safari on iOS -->
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="<?php echo $pwa_setting[0]->theme_color ?>">
	<meta name="apple-mobile-web-app-title" content="<?php echo $pwa_setting[0]->name ?>">
	<!--<link rel="apple-touch-icon" href="/upload/pwa_icons/<?php echo $pwa_setting[0]->icon_image ?>"> -->

	<link rel="manifest" href="manifest.json">
	<meta name="theme-color" content="<?php echo $pwa_setting[0]->theme_color ?>"/>
	<!--<link href="/images/icons/splash-640x1136.png" media="(device-width: 320px) and (device-height: 568px) and (-webkit-device-pixel-ratio: 2)" rel="apple-touch-startup-image" />
	<link href="/images/icons/splash-750x1334.png" media="(device-width: 375px) and (device-height: 667px) and (-webkit-device-pixel-ratio: 2)" rel="apple-touch-startup-image" />
	<link href="/images/icons/splash-1242x2208.png" media="(device-width: 621px) and (device-height: 1104px) and (-webkit-device-pixel-ratio: 3)" rel="apple-touch-startup-image" />
	<link href="/images/icons/splash-1125x2436.png" media="(device-width: 375px) and (device-height: 812px) and (-webkit-device-pixel-ratio: 3)" rel="apple-touch-startup-image" />
	<link href="/images/icons/splash-828x1792.png" media="(device-width: 414px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 2)" rel="apple-touch-startup-image" />
	<link href="/images/icons/splash-1242x2688.png" media="(device-width: 414px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 3)" rel="apple-touch-startup-image" />
	<link href="/images/icons/splash-1536x2048.png" media="(device-width: 768px) and (device-height: 1024px) and (-webkit-device-pixel-ratio: 2)" rel="apple-touch-startup-image" />
	<link href="/images/icons/splash-1668x2224.png" media="(device-width: 834px) and (device-height: 1112px) and (-webkit-device-pixel-ratio: 2)" rel="apple-touch-startup-image" />
	<link href="/images/icons/splash-1668x2388.png" media="(device-width: 834px) and (device-height: 1194px) and (-webkit-device-pixel-ratio: 2)" rel="apple-touch-startup-image" />
	<link href="/images/icons/splash-2048x2732.png" media="(device-width: 1024px) and (device-height: 1366px) and (-webkit-device-pixel-ratio: 2)" rel="apple-touch-startup-image" />-->

	<!-- Tile for Win8 -->
	<meta name="msapplication-TileColor" content="<?php echo $pwa_setting[0]->theme_color ?>">
	<meta name="msapplication-TileImage" content="/upload/pwa_icons/<?php echo $pwa_setting[0]->icon_image ?>">
	<?php } ?>
	<!--<meta name="google-site-verification" content="FkS1r3e9yxZiwNSmUkb94EwdXUWn-Lhe7t0Ro0iOEPI" />
	<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">-->
    <base href="<?=base_url()?>" /> 


    <title><?php echo $site_settings['title']; ?> - Admin Login </title>
	<?php 
		$favicon_icon_img = !empty($site_settings['favicon_icon_img']) ? base_url().'upload/unique_logo/'.$site_settings['favicon_icon_img'] : base_url().'images/blank_favicon.ico';
	?>
    <link rel="shortcut icon" type="images/blank_favicon.ico" href="<?= $favicon_icon_img; ?>" />
    <!-- vendor css -->
   <!-- <link href="<?=base_url();?>assets_admin/lib/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="<?=base_url();?>assets_admin/lib/ionicons/css/ionicons.min.css" rel="stylesheet">
    <link href="<?=base_url();?>assets_admin/lib/typicons.font/typicons.css" rel="stylesheet">-->

    <!--  CSS -->
    <link rel="stylesheet" href="<?=base_url();?>assets_admin/css/style.css">
    <link rel="stylesheet" href="<?=base_url();?>assets_admin/css/admin_development.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
	<script src="<?=base_url();?>assets_admin/js/admin_development.js"></script>

  </head>
  <body class="az-body admin_login_page forgot-password-page">
    <div class="login_page az-signin-wrapper">
      <div class="az-card-signin">
       <a href="<?=base_url();?>" class="az-logo"><img src="<?php echo base_url().'assets_admin/img/logo-login.png'; ?>" alt=""></a>
        <div class="az-signin-header">
		
		<?php if($step == "check-username"){ ?>
		
		
			  <h4 >Forgot your password</h4>
			  <h2 class="forgot-password-subheading">Please enter the username you'd like your password reset information sent to your registered email address.</h2>
			  
		  
			 <div class="form-group text-center">
				 
			  <form action="<?=base_url();?>admin/forgotpassword/check_username" method="post">
			  
			   <?php
					if(isset($forgot_password_response['res']) && $forgot_password_response['res'] == 0){ 
						 $this->session->unset_userdata('forgot_password_response'); 
				  ?>
				  <div class="admin_login_error alert alert-danger" role="alert"><span><?php echo $forgot_password_response['error']; ?></span></div>
				<?php } ?>
			
			
			<div class="form-group">
				  <label>Username</label>
				  <div class="input-group">
				  <input type="text" class="form-control" name="user_name" for="name" id="user" tabindex="1"  value=""  placeholder="Enter your username" required>
				  </div>
				</div><!-- form-group -->
				
				
				<input type="hidden" name="reffer_url" value="<?= $reffer_url ?>">
				<input type="hidden" name="action" value="check_username">
				<button class="btn btn-az-primary btn-block" type="submit"  value="Continue"  >Continue</button>
			  </form>
			</div><!-- az-signin-header -->
			
			
		<?php }elseif($step == "check-otp"){ ?>
		
			  <h4 >Forgot your password</h4>
			  <h2 class="forgot-password-subheading">Please enter the 6-digit OTP code that has been sent to your email address <strong><?php echo $masked_user_email; ?></strong> to complete the verification process.</h2>
			  
		  
			 <div class="form-group text-center">
				 
			  <form action="<?=base_url();?>admin/forgotpassword/check_otp" method="post">
			  
			  <?php
				if(isset($forgot_password_response['res']) && $forgot_password_response['res'] == 0){ 
					 $this->session->unset_userdata('forgot_password_response'); 
			  ?>
			  <div class="admin_login_error alert alert-danger" role="alert"><span><?php echo $forgot_password_response['error']; ?></span></div>
			<?php } ?>
			
			
			<div class="form-group">
				  <label>Otp</label>
				  <div class="input-group">
				  <input type="text" class="form-control" name="otp_code" for="name" id="otp_code" tabindex="1"   value="" placeholder="Enter your Otp" maxlength="6" required>
				  </div>
				</div><!-- form-group -->
				
				
				<input type="hidden" name="reffer_url" value="<?= $reffer_url ?>">
				<input type="hidden" name="action" value="check_otp">
				<button class="btn btn-az-primary btn-block" type="submit"  value="Continue"  >Continue</button>
			  </form>
			</div><!-- az-signin-header -->
			
			
		<?php }elseif($step == "update-password"){ ?>
			<div class="edit_user_profile_page forgot_update_password_section">
			  <h4 >Forgot your password</h4>
			  <h2 class="forgot-password-subheading">Please enter your new password and confirm it to complete the password reset process.</h2>
			  
		  
			 <div class="form-group ">
				 
			  <form action="<?=base_url();?>admin/forgotpassword/update_password" id="passwordForm" method="post">
			  
			  <?php
				if(isset($forgot_password_response['res']) && $forgot_password_response['res'] == 0){ 
					 $this->session->unset_userdata('forgot_password_response'); 
			  ?>
			  <div class="admin_login_error alert alert-danger" role="alert"><span><?php echo $forgot_password_response['error']; ?></span></div>
			<?php } ?>
			
			
			<div class="form-group">
				 <label>New Password</label>
				 <div class="box">
				<input type="password" name="new_password" id="admin_login_password" class="form-control" placeholder="Enter password here" input_type="hide"  autocomplete="new-password"  required />
				
				<div class="input-group-append view_password">
						
						<span class="input-group-text" id="basic-addon2"><i class="far fa-eye"></i></span>
					  </div>
					  
				
				</div>
				</div><!-- form-group -->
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
				
				
			<div class="form-group">
				 <label>Confirm Password</label>
				 <div class="box">
				<input type="password" name="confirm_password" id="admin_login_confirm_password" class="form-control" placeholder="Enter confirm password here" input_type="hide"  autocomplete="new-password"  required />
				
					<div class="input-group-append view_confirm_password">
						
						<span class="input-group-text" id="basic-addon2"><i class="far fa-eye"></i></span>
					  </div>
				
				</div>
				</div><!-- form-group -->
				
				<div id="passwordMatchMessage"></div>
				<input type="hidden" name="reffer_url" value="<?= $reffer_url ?>">
				<input type="hidden" name="action" value="update_password">
				<a class="btn btn-az-primary btn-block updater_forgot_password_btn">Continue</a>
			  </form>
			</div><!-- az-signin-header -->
			</div><!-- az-signin-header -->
			
			
			
<script>
	$(document).ready(function() {
        
		 
		
		$('body').on('click','.updater_forgot_password_btn',function(){
			
			  var password = $('#admin_login_password').val();
			  var confirmPassword = $('#admin_login_confirm_password').val();
				$('#passwordMatchMessage').html('');
				if (password.length < 7) {
					$('#passwordMatchMessage').html('Password must be at least 6 characters long').css('color', 'red');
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
				$('#passwordMatchMessage').html('Passwords do not match!').css('color', 'red');
				event.preventDefault();
				return false;
			  }
		});
		
		$('.view_confirm_password').click(function(){
			
			$(this).find('i').toggleClass("fa-eye fa-eye-slash");
			
			var input_type = $("#admin_login_confirm_password").attr('input_type');
			
			if(input_type == "hide"){
				$('#admin_login_confirm_password').attr('type','text');
				$("#admin_login_confirm_password").attr('input_type','show');
			}else{
				$('#admin_login_confirm_password').attr('type','password');
				$("#admin_login_confirm_password").attr('input_type','hide');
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
		<?php } elseif($step == "update-password-response"){ ?>
			
			<?php
				if(isset($forgot_password_session_data['res']) && $forgot_password_session_data['res'] == 1){ 
					 $this->session->unset_userdata('forgot_password_session'); 
					 $this->session->unset_userdata('forgot_password_response'); 
					 $this->session->unset_userdata('forgot_password_otp_tried'); 
			  ?>
			 
			<?php } ?>
			  <h4 >Password Successfully Updated</h4>
			  <h2 class="forgot-password-subheading">You've successfully changed your password. Please log in to continue.</h2>
		
			
		<?php } ?>
		
        <div class="az-signin-footer text-center back-to-login">
          <a href="<?php echo base_url().'admin/login' ?>">Back To Login</a>
        </div><!-- az-signin-footer -->
      </div><!-- az-card-signin -->
    </div><!-- az-signin-wrapper -->
	


   <!-- <script src="<?=base_url();?>assets_admin/lib/jquery/jquery.min.js"></script>
		<script src="<?=base_url();?>assets_admin/lib/ionicons/ionicons.js"></script>
		<script src="<?=base_url();?>assets_admin/js/azia.js"></script>
   -->
    <script src="<?=base_url();?>assets_admin/lib/bootstrap/js/bootstrap.bundle.min.js"></script>
    


<script>
	$(document).ready(function(){
		$('body').on('keyup','#admin_login_password',function(){
			var value = $(this).val();
			// Remove spaces
			value = value.replace(/\s+/g, '');
			// Set the updated value back to the input
			$(this).val(value);
		})
		
		$('#otp_code').on('input', function() {
			// Remove any non-numeric characters and set the value back
			this.value = this.value.replace(/\D/g, '').slice(0, 6);
		});
	})
</script>
	
  </body>
</html>
