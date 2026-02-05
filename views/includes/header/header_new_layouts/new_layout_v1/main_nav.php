<?php 
	$is_home_page = 0;
	$currentURL = str_replace('http:','https:',rtrim(current_url(), '/'));
	$site_url = str_replace('http:','https:',rtrim(base_url(), '/'));
	
	if($site_url == $currentURL){
		$is_home_page = 1;
	}
?>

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
$is_mobile_and_tablet_device =  $this->query_model->detectUserAgentDevice('', '');
$is_only_mobile_device =  $this->query_model->detectUserAgentDevice('', 'only_mobile');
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

if($is_home_page == 1){
	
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
		 '.$this->custom_functions_model->lower_case_text($slider->button1_text).'<i class="button-icon-right fa-angle-right fas"></i></a>';
		}
		
		$slider_btn_2 = "";
		if($slider->buttons == '2_button'){
			$slider_btn_2 = '<a href="'.$linkurl_2.'"  target="'.$slider->button2_link_target.'" class="button button--bordered-slider">
		 '.$this->custom_functions_model->lower_case_text($slider->button2_text).'<i class="button-icon-right fa-angle-right fas"></i></a>';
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
    <div class="homepage_slider background-wrapper mb-0 pb-0  <?php if($show_nav == 0){ echo ' hidden-md hidden-lg'; }?>" style="background-image:linear-gradient(0deg, <?php echo $slider_bg_overlay_color ?>, <?php echo $slider_bg_overlay_color ?>), url('<?php echo $slider_bg_image; ?>');background-size: cover;background-position: center center;background-repeat: no-repeat;"
    >
 <?php }elseif(!empty($homeslider) && $homeslider->slide_template == 'center_condensed' && $homeslider->image_video == 'video' && $homeslider->video_type == 'vimeo_video'){ 

?>

	<div class="homepage_slider background-wrapper mb-0 pb-0  <?php if($show_nav == 0){ echo ' hidden-md hidden-lg'; }?>" >
	<?php $video_box_id = ($is_only_mobile_device == 1) ? "mobile-vimeo-player" : "vimeo-player"; ?>
	<script src="https://player.vimeo.com/api/player.js"></script>
	
		<div class="video-background">
			<div id="<?php echo $video_box_id; ?>"></div>
		</div>
		<!--<div class="overlay" style="background-image:linear-gradient(0deg, <?php echo $slider_bg_overlay_color ?>, <?php echo $slider_bg_overlay_color ?>), url('images/bgtexture.png') !important;"></div>-->
		<div class="overlay" style="background-color:<?php echo $slider_bg_overlay_color ?>"></div>
		
		
		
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

    var player = new Vimeo.Player('<?php echo $video_box_id; ?>', options);

    // You can handle events or control the player further as needed
});
</script>
 <?php  }elseif(!empty($homeslider) && $homeslider->slide_template == 'center_condensed' && $homeslider->image_video == 'video' && $homeslider->video_type == 'youtube_video'){ 

?>

	<div class="homepage_slider background-wrapper mb-0 pb-0  <?php if($show_nav == 0){ echo ' hidden-md hidden-lg'; }?>" >
		
	 <script src="https://www.youtube.com/iframe_api"></script>
		<?php $video_box_id = ($is_only_mobile_device == 1) ? "mobile-vimeo-player" : "vimeo-player"; ?>
		<div class="video-background">
			<div id="<?php echo $video_box_id; ?>">
				<div id="youtube-video-player"></div>
			</div>
		</div>
		<div class="overlay" style="background-color:<?php echo $slider_bg_overlay_color ?>"></div>
		
		
		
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
                /*$video.css({
                    width: 'auto',
                    height: '100%'
                });*/
            }
        }).trigger('resize');
    </script>
 <?php } elseif(!empty($homeslider) && $homeslider->slide_template == 'center_condensed' && $homeslider->image_video == 'video' && $homeslider->video_type == 'local_video'){ 

?>

	<div class="homepage_slider background-wrapper mb-0 pb-0  <?php if($show_nav == 0){ echo ' hidden-md hidden-lg'; }?>" >
		<div class="video-wrapper" ></div>
		<div class="video-background" >
			<div id="vimeo-player-old">
				<video autoplay muted playsinline loop>
				  <source src="<?php echo base_url().'upload/local_videos/'.$slider->local_video_mp4; ?>" type="video/mp4">
				  <source src="<?php echo base_url().'upload/local_videos/'.$slider->local_video_webm; ?>" type="video/webm">
				</video>
			</div>
		</div>
		<div class="overlay" style="background-color:<?php echo $slider_bg_overlay_color ?>"></div>
		<!--<div class="overlay" style="background-image:linear-gradient(0deg, <?php echo $slider_bg_overlay_color ?>, <?php echo $slider_bg_overlay_color ?>), url('images/bgtexture.png') !important;"></div>-->
	
 <?php  } ?>
 
<?php }else{ ?>
	<div
      class="background-wrapper mb-0 pb-0 <?php if($show_nav == 0){ echo ' hide_header_navigation '; }?>"
      style="background: #fff 0 0 / cover fixed"
    >
<?php } ?> 
	 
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
	 
	 $is_mobile_device =  $this->query_model->detectUserAgentDevice('', 'only_mobile');
	 
	 if($is_mobile_device == 1){
		if(!empty($settings->unique_logo_mob)){
			$nav_bar_logo = 'upload/unique_logo/'.$settings->unique_logo_mob;
			$nav_bar_logo_alt = $settings->unique_logo_mob_alt_text;
		}
	}
	?>
      <div class="container">
		 <div class="bottom-navbar-container">
		 
          <div class="bottom-navbar">
            <ul class="bottom-navbar-content-wrapper">
              <div class="nav-link nav-logo">
                <a href="<?php echo base_url(); ?>"><img src="<?=$nav_bar_logo?>" alt="<?php $this->query_model->getStrReplace($nav_bar_logo_alt); ?>" /></a>
              </div>

              <div class="nav-links">
                <!-- Our School Section -->
				<?php $this->load->helper('front_menu_layout_1'); ?>
				<?php front_menu_layout_1(0, 3, '', ''); ?>
				
                <!-- Mobile Login -->
               <!-- <li class="nav-item">
                  <a href="#" class="mobile-login">Login</a>
                </li>--->
              </div>
			  <?php if($settings->hide_window != 'hide'): ?>
              <div class="modern-btn"><a class="" href="<?php echo $this->query_model->getTrialOfferUrl($settings->url_call_to_action); ?>" target="<?php if($site_settings[0]->window == 'new'): echo '_blank'; endif; ?>"> <?php $this->query_model->getStrReplace($settings->call_to_action); ?> </a></div>
			  <?php endif; ?>
              
            </ul>
			<div class="bottom-navbar-content-wrapper hamburger_box">
			<button class="menu-btn" id="hamburger">
                <svg
                  id="hamburger-icon1"
                  class="hamburger-icon"
                  width="40"
                  height="40"
                  viewbox="0 0 30 30"
                >
                  <path
                    d="M4 18L20 18"
                    stroke="#000000"
                    stroke-width="2"
                    stroke-linecap="round"
                  ></path>
                  <path
                    d="M4 12L20 12"
                    stroke="#000000"
                    stroke-width="2"
                    stroke-linecap="round"
                  ></path>
                  <path
                    d="M4 6L20 6"
                    stroke="#000000"
                    stroke-width="2"
                    stroke-linecap="round"
                  ></path>
                </svg>
                <svg
                  id="close-icon1"
                  class="close-icon"
                  width="24"
                  height="24"
                  viewbox="0 0 24 24"
                >
                  <path
                    d="M18 18L12 12M12 12L6 6M12 12L18 6M12 12L6 18"
                    stroke="#000000"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  ></path>
                </svg>
              </button>
          </div>
          </div>
        </div>
       
		<div class="nav-overlay"></div>
		
        <!-- Hero Text -->
		<?php if($is_home_page == 1){ ?>
        <div class="center-content lg-container">
          <div class="content-wrapper">
            <div
              id="slider-text"
              class="center-content text-box text-secondary homepage_slider"
            >
              <?php 
					if(!empty($homeslider->slide_text)){ 
						$this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($homeslider->slide_text));
					}
				?>
             
              <div class="button-group text-black">
                <?php echo !empty($slider_btn_1) ? $slider_btn_1 : ''; ?>
				<?php echo !empty($slider_btn_2) ? $slider_btn_2 : ''; ; ?>
              </div>
            </div>
          </div>
        </div>
		<?php }else{ ?>
		
		
		</div>	
	</div>	
		<?php } ?>

	
<script>
$(document).ready(function(){
		
    <?php if($is_mobile_and_tablet_device == 0){ ?>
		/*var navLinksRect = $('.bottom-navbar .nav-logo')[0].getBoundingClientRect();
		var navLinksOffsetLeft = navLinksRect.left;
		var navLinksOffsetRight = navLinksRect.right;
		var totalLeftSideLength = parseInt(navLinksOffsetRight)+3;
		
		var navFirstLinksRect = $('.nav-links')[0].getBoundingClientRect();
		var navFirstLinksOffsetLeft = navFirstLinksRect.left;
		var navFirstLinkOffsetRight = navFirstLinksRect.right;
		var windowWidth = $(window).width();
		
		console.log(windowWidth+'===>'+navFirstLinksRect+'===>'+navFirstLinksOffsetLeft+'===>'+navFirstLinkOffsetRight+'===>'+navLinksOffsetLeft+'===>'+navLinksOffsetRight+'===>'+totalLeftSideLength);
		$('.custom_program_dropdown').find('.first_empty_program_tab').css('margin-left',totalLeftSideLength+'px');*/
		setTimeout(function() {
			var firstNavLeftOffset = $('.nav-links li:first').offset().left;
			$('.custom_program_dropdown').find('.first_empty_program_tab').css('margin-left',firstNavLeftOffset+'px');
			$('.school_nav_tab').find('.first_empty_school_tab').css('margin-left',firstNavLeftOffset+'px');
		 }, 100);
	<?php } ?>
	
});


	$(document).ready(function(){
		<?php if($is_mobile_and_tablet_device == 1){ ?>
			$('.program_nav_tab').find('.program_nested_li').addClass('dropdown-toggle');
		<?php } ?>
		
		$('body').on('mouseover','.nav-item', function() {
			
			if ($(this).hasClass('custom_program_dropdown')) {
			
			}else{
				var $this = $(this);
				var containerOffset = $('.container').offset().left; // Left offset of the container
				var itemOffset = $this.offset().left; // Left offset of the nav-item

				var difference = itemOffset - (containerOffset + 6); // Calculate the difference
				$(this).find('.custom-dropdown').css('padding-left',difference+'px');
				//console.log('Difference in pixels:', difference);
			}
		});
		
		
		
		<?php if($is_mobile_and_tablet_device == 1){ ?>	
		
			$('body').on('click','.custom-nested',function(){
				$(this).parents('ul.custom-dropdown').addClass('active');
			})
			
			$('body').on('click','.nested-custom-back-button',function(){
				$(this).parents('ul.custom-dropdown').find('.custom-nested-dropdown').removeClass('active open');
			})
			
			$('body').on('click','#hamburger',function(){
				if ($(this).hasClass('open')) {
					$('.bottom-navbar-container').find('.dropdown').removeClass('active open');
					$('.bottom-navbar-container').find('.custom-nested-dropdown').removeClass('active open');
				}
			})
			
			$('body').on('mouseover','.single_featured_program',function(){
				//$(this).find('.card-front .title-box').hide();
			})
			
			$('body').on('click', '.program_nested_li', function(event) {
				var $target = $(event.target);
				
				if ($target.closest('.arrow').length > 0) {
					// Click happened on .arrow or its content
					if ($target.is('.arrow span') || $target.closest('.arrow').is('.arrow')) {
						
						//alert('Clicked on the title span inside .arrow or on the .arrow itself');
					}
				} else {
					var program_cat_url = $(this).attr('href');
					$(this).parent('li').find('.programs-nested-dropdown').removeClass('active');
					window.location.href = "<?php echo base_url(); ?>"+program_cat_url;
				}
			});

		<?php } ?>
		
	})
	
	
	$(document).ready(function(){
		setTimeout(function() {
			if ($('#jQueryCookieDisclaimer').length) {
				 $('.background-wrapper').find('.nav-overlay').addClass('cookie-disc-exist');
			}else{
				 $('.background-wrapper').find('.nav-overlay').removeClass('cookie-disc-exist');
			}
		 }, 100);
		
		$('body').on('click','#cookieAcceptBtn',function(){
			$('.background-wrapper').find('.nav-overlay').removeClass('cookie-disc-exist');
		})
	})
</script>
