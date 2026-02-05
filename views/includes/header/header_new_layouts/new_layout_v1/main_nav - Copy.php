
<?php if($this->session->userdata('error_message') == 1){	 ?>
<script type="text/javascript">
    $(window).load(function(){
		$('.ErrorMsgNotLogin').show();
        $('#loginmodal').modal('show');
    });
</script>
<?php } ?>
<script type="text/javascript">
$(document).ready(function(){
		$('.student_section_login_btn').click(function(){
			$('.ErrorMsgNotLogin').hide();
			$('#login-password').val('');
		});
	});
</script>

<?php 
$site_settings = $this->query_model->getbyTable("tblsite");
$password_setting = $this->query_model->getbyTable("tbl_password_pro");
$mainLocation = $this->query_model->getMainLocation("tblcontact");

$multi_student_section = $this->query_model->getbySpecific("tblconfigcalendar", 'id',8);


?>
 <?php 
 	$pageurl = '';
 	if(isset($_SERVER['REQUEST_URI'])){
		$pageurl = explode('/',$_SERVER['REQUEST_URI']);
		if(isset($pageurl[1])){
			//$pageurl = $pageurl[1];
		}
	}
 ?>
 
  <?php 
	if($settings->override_logo == 1){
			if($settings->override_nav_bar_logo != 1)
			{
			
			$footer_logo = $this->query_model->getbySpecific('tbloverride_logos','s_no', $settings->override_nav_bar_logo);
			
				if(!empty($footer_logo)){
				
					$nav_bar_logo = base_url().'upload/override_logos/'.$footer_logo[0]->logos;
					$nav_bar_logo_alt = $footer_logo[0]->logo_alt;
		
				} else{ 
					$nav_bar_logo = $logo;
					$nav_bar_logo_alt = $settings->logo_alt;
			
			}
		} else{
			$nav_bar_logo = $logo;
			$nav_bar_logo_alt = $settings->logo_alt;
		
 			 } 
 		} else{ 
			$nav_bar_logo = $logo;
			$nav_bar_logo_alt = $settings->logo_alt;
	 }
?>
<?php $current_url = base_url(); ?>
<?php 
	$show_nav = 1;
	//echo '<pre>pageurl'; print_r($pageurl); die;
	if(isset($pageurl[1]) && $pageurl[1] == 'programs'){
		if(isset($pageurl[2]) && !empty($pageurl[2]) && !isset($pageurl[3])){
			$this->db->select('page_template');
			$program_cat_detail = $this->query_model->getBySpecific('tblcategory','cat_slug',$pageurl[2]);
			//echo '<pre>program_cat_detail'; print_r($program_cat_detail); die;
			if(!empty($program_cat_detail)){
				$show_nav = ($program_cat_detail[0]->page_template == "condensed") ? 1 : 0;
			}
		}elseif(isset($pageurl[3])){
			$show_nav = 0;
		}
		
		if($show_nav == 0){
			if(!empty($pageurl) && in_array('thank-you',$pageurl)){
				$show_nav = 1;
			}
			
		}
	}
 ?>
 <?php
		$mobile_location_flag_url = '';
		$mobile_location = 0;
		$multiSchoolHeader = $this->query_model->getbyTable("tblconfigcalendar");
		$multiSchoolHeader = isset($multiSchoolHeader[11]) ? $multiSchoolHeader[11]->field_value : 0;
		
		$multiLocationHeader = $this->query_model->getbyTable("tblconfigcalendar");
		
		if($multiSchoolHeader == 1){
			$mobile_location = 1;
			$mobile_location_flag_url = base_url().'#find-location';
		}else{
			if($multiLocationHeader[0]->field_value == 1){
				$mobile_location = 1;
				$mobile_location_flag_url = base_url().'#our-locations';
			}
		}
	  ?>


<?php 

$this->db->order_by('pos asc, id desc');
$this->db->where("published", 1);
$sliders = $this->query_model->getbyTable("tblslider");

	 $s = 1;
	 $homeslider = array();
	 foreach($sliders as $slider){
		 
		 if($s == 1){
			$homeslider = $slider;
			 
			if($slider->link_button1 == 'link_to_page'){
				$linkurl_1 = $this->query_model->getChangeUrl($slider->button1_page_link);
			} else{
				$linkurl_1 = $slider->button1_link;
			}
			
			if($slider->link_button2 == 'link_to_page'){
				$linkurl_2 = $this->query_model->getChangeUrl($slider->button2_page_link);
			} else{
				$linkurl_2 = $slider->button2_link;
			}
			
		$slider_btn_1 = "";
		if($slider->buttons == '1_button' || $slider->buttons == '2_button'){
			$slider_btn_1 = '<a href="'.$linkurl_1.'"  target="'.$slider->button1_link_target.'" class="button button--primary">
		 '.$slider->button1_text.'<i class="button-icon-right fa-angle-right fas"></i></a>';
		}
		
		$slider_btn_2 = "";
		if($slider->buttons == '2_button'){
			$slider_btn_2 = '<a href="'.$linkurl_2.'"  target="'.$slider->button2_link_target.'" class="button button--bordered-slider">
		 '.$slider->button2_text.'<i class="button-icon-right fa-angle-right fas"></i></a>';
		}
		
	//	echo '<pre>homeslider'; print_r($homeslider); die;
		
		if($homeslider->slide_template == 'center_condensed' && $homeslider->image_video == 'image'){
			
			$slider_bg_overlay_color =  !empty($slider->photo_background_color) ? $slider->photo_background_color : 'rgba(48, 73, 118, 0.5)';
			$slider_bg_image =  !empty($slider->photo) ? $slider->photo : '';
		
		}elseif($homeslider->slide_template == 'center_condensed' && $homeslider->image_video == 'video' && ($homeslider->video_type == 'vimeo_video' || $homeslider->video_type == 'youtube_video' || $homeslider->video_type == 'local_video')){
			
			$slider_bg_overlay_color =  !empty($slider->video_overlay_color) ? $slider->video_overlay_color : 'rgba(48, 73, 118, 0.5)';
			$slider_bg_image =  $this->query_model->getSliderImageWithVideo($slider->id);
		}
		
	} 
  }  
  
 
 ?>
 
 <!-- BKG Wrapper -->
 <?php if(!empty($homeslider) && $homeslider->slide_template == 'center_condensed' && $homeslider->image_video == 'image'){ ?>
    <div class="homepage_slider background-wrapper mb-0 pb-0  <?php if($show_nav == 0){ echo ' hidden-md hidden-lg'; }?>" style="background-image:linear-gradient(0deg, <?php echo $slider_bg_overlay_color ?>, <?php echo $slider_bg_overlay_color ?>), url('<?php echo $slider_bg_image; ?>');"
    >
 <?php }elseif(!empty($homeslider) && $homeslider->slide_template == 'center_condensed' && $homeslider->image_video == 'video' && $homeslider->video_type == 'vimeo_video'){ 

?>

	<div class="homepage_slider background-wrapper mb-0 pb-0  <?php if($show_nav == 0){ echo ' hidden-md hidden-lg'; }?>" >
		
	<script src="https://player.vimeo.com/api/player.js"></script>
	
		<div class="video-background">
			<div id="vimeo-player"></div>
		</div>
		<div class="overlay" style="background-image:linear-gradient(0deg, <?php echo $slider_bg_overlay_color ?>, <?php echo $slider_bg_overlay_color ?>), url('images/bgtexture.png') !important;"></div>
		
		
		
	<script>
$(document).ready(function() {
    // Replace with your own Vimeo video ID
    var vimeoVideoID = '<?php echo $slider->video_id; ?>';

    // Create a new Vimeo player object
    var options = {
        url: 'https://vimeo.com/' + vimeoVideoID,
        loop: true, // Optional: Loop the video
        autoplay: true, // Optional: Autoplay the video
        background: true, // Optional: Show video as background
        muted: true // Optional: Mute the video
    };

    var player = new Vimeo.Player('vimeo-player', options);

    // You can handle events or control the player further as needed
});
</script>
 <?php  }elseif(!empty($homeslider) && $homeslider->slide_template == 'center_condensed' && $homeslider->image_video == 'video' && $homeslider->video_type == 'youtube_video'){ 

?>

	<div class="homepage_slider background-wrapper mb-0 pb-0  <?php if($show_nav == 0){ echo ' hidden-md hidden-lg'; }?>" >
		
	 <script src="https://www.youtube.com/iframe_api"></script>
	
		<div class="video-background">
			<div id="vimeo-player">
				<div id="youtube-video-player"></div>
			</div>
		</div>
		<div class="overlay" style="background-image:linear-gradient(0deg, <?php echo $slider_bg_overlay_color ?>, <?php echo $slider_bg_overlay_color ?>), url('images/bgtexture.png') !important;"></div>
		
		
		
	 <script>
        var player;

        function onYouTubeIframeAPIReady() {
            player = new YT.Player('youtube-video-player', {
                videoId: '<?php echo $slider->video_id; ?>', // Replace with your YouTube video ID
                playerVars: {
                    autoplay: 1,
                    controls: 0,
                    showinfo: 0,
                    modestbranding: 1,
                    loop: 1,
                    fs: 0,
                    cc_load_policy: 0,
                    iv_load_policy: 3,
                    autohide: 1,
                    playlist: '<?php echo $slider->video_id; ?>' // For looping the video
                },
                events: {
                    'onReady': onPlayerReady
                }
            });
        }

        function onPlayerReady(event) {
            event.target.mute(); // Mute the video
            event.target.playVideo(); // Play the video
        }

        $(window).on('resize', function() {
            var $video = $('#youtube-video-player');
            var width = $(window).width();
            var height = $(window).height();

            if (width / height > 16 / 9) {
                $video.css({
                    width: '100%',
                    height: 'auto'
                });
            } else {
                $video.css({
                    width: 'auto',
                    height: '100%'
                });
            }
        }).trigger('resize');
    </script>
 <?php } elseif(!empty($homeslider) && $homeslider->slide_template == 'center_condensed' && $homeslider->image_video == 'video' && $homeslider->video_type == 'local_video'){ 

?>

	<div class="homepage_slider background-wrapper mb-0 pb-0  <?php if($show_nav == 0){ echo ' hidden-md hidden-lg'; }?>" >
		
	
		<div class="video-background">
			<div id="vimeo-player-old">
				<video width="500" height="281" autoplay loop>
				  <source src="<?php echo base_url().'upload/local_videos/'.$slider->local_video_mp4; ?>" type="video/mp4">
					
					<!-- WebM for Firefox 4 and Opera -->					
					 <source src="<?php echo base_url().'upload/local_videos/'.$slider->local_video_webm; ?>" type="video/webm">
					
					<!-- OGG for Firefox 3 -->
					<!--<source type="video/ogg" src="images/video/video.ogv" /> -->
					
                  </video>
			</div>
		</div>
		<div class="overlay" style="background-image:linear-gradient(0deg, <?php echo $slider_bg_overlay_color ?>, <?php echo $slider_bg_overlay_color ?>), url('images/bgtexture.png') !important;"></div>
	
 <?php  }else{ ?>
 
 
 <?php } ?>
     
      <div class="container">

          <!-- Bottom Navbar -->
        <div class="bottom-navbar-container">
          <nav class="bottom-navbar text-primary">
            <div class="bottom-navbar-content-wrapper">
              <div class="nav-logo">
			  <?php 
					$mobileLogoImg = $nav_bar_logo;
					$navBarLogoAlt = $nav_bar_logo_alt;
					if(!empty($settings->unique_logo_mob)){
						$mobileLogoImg = 'upload/unique_logo/'.$settings->unique_logo_mob;
						$navBarLogoAlt = $settings->unique_logo_mob_alt_text;
					} 
				?>
				
                <a href="<?php echo base_url(); ?>"><img src="<?=$mobileLogoImg?>" alt="<?php $this->query_model->getStrReplace($navBarLogoAlt); ?>" /></a>
              </div>
              <div class="nav-links ">
                <a href="#"> About Us </a> <a href="#"> Trial Offer </a>
                <a href="#"> Our Programs </a> <a href="#"> Get In Touch </a>
              </div>
              <div class="modern-btn"><a href="<?php echo $this->query_model->getTrialOfferUrl($settings->url_call_to_action); ?>" target="<?php if($site_settings[0]->window == 'new'): echo '_blank'; endif; ?>"><?php $this->query_model->getStrReplace($settings->call_to_action); ?></a></div>
              <button class="menu-btn" id="hamburger">
                <svg
                  id="hamburger-icon1"
                  class="hamburger"
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    d="M4 18L20 18"
                    stroke="#000000"
                    stroke-width="2"
                    stroke-linecap="round"
                  />
                  <path
                    d="M4 12L20 12"
                    stroke="#000000"
                    stroke-width="2"
                    stroke-linecap="round"
                  />
                  <path
                    d="M4 6L20 6"
                    stroke="#000000"
                    stroke-width="2"
                    stroke-linecap="round"
                  />
                </svg>
                <svg
                  id="close-icon1"
                  class="hidden"
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    d="M18 18L12 12M12 12L6 6M12 12L18 6M12 12L6 18"
                    stroke="#000000"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  />
                </svg>
              </button>
            </div>
          </nav>
        </div>
	
        <!-- Hero Text -->
        <div class="center-content lg-container">
          <div class="content-wrapper">
            <div
              id="slider-text"
              class="center-content text-box text-secondary"
            >
              <?php 
					if(!empty($homeslider->slide_text)){ 
						$this->query_model->getDescReplace($homeslider->slide_text);
					}
				?>
             
              <div class="button-group text-black">
                <?php echo !empty($slider_btn_1) ? $slider_btn_1 : ''; ?>
				<?php echo !empty($slider_btn_2) ? $slider_btn_2 : ''; ; ?>
              </div>
            </div>
          </div>
        </div>

	
	