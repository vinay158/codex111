<?php 
	$settings = $this->query_model->getbyTable("tblsite");

	if(!empty($settings)):

		foreach($settings as $settings):

			$twitter = $settings->twitter;
			$fb = $settings->fb;
			$logo = $settings->sitelogo;		
			$gplus = $settings->gplus;
			$youtube = $settings->youtube;
			$instagram = $settings->instagram;
			$yelp = $settings->yelp;
			$linkedIn = $settings->linkedIn;
			$vimeo = $settings->vimeo;
			$phone = $settings->phone;
			$address = $settings->address.", ".$settings->city.", ".$settings->state.", ".$settings->zip;
			
			

		endforeach; 

	endif;
	
	
$social_icon_details = $this->query_model->getSocialIcons();
if(!empty($social_icon_details)){
		
			$social_twitter = $social_icon_details[0]->twitter;
			$social_fb = $social_icon_details[0]->fb;
		//	$social_logo = $social_icon_details[0]->sitelogo;		
			$social_gplus = $social_icon_details[0]->gplus;
			$social_youtube = $social_icon_details[0]->youtube;
			$social_instagram = $social_icon_details[0]->instagram;
			$social_yelp = $social_icon_details[0]->yelp;
			$social_linkedIn = $social_icon_details[0]->linkedIn;
			$social_vimeo = $social_icon_details[0]->vimeo;
}


?>

<!-- Footer Section -->
    <footer class="double-footer">
      <div class="footer-container">

        <!-- Top Footer -->
        <div class="top-footer">
          <div class="footer-links">
		  
		  <?php front_menu(0, 4, '', ''); ?>
		  
          </div>
          <div class="footer-logo">
            
			 <?php 
					if($settings->override_logo == 1){
						if($settings->override_footer_logo != 1){
						
						$footer_logo = $this->query_model->getbySpecific('tbloverride_logos','s_no', $settings->override_footer_logo);
						
							if(!empty($footer_logo)){
				?>
				<img src="<?php echo base_url().'upload/override_logos/'.$footer_logo[0]->logos; ?>" class="img-responsive hidden-xs footerLogoImg" alt="<?php $this->query_model->getStrReplace($footer_logo[0]->logo_alt); ?>"> 
				<?php 
						} else{ ?>
					<img src="<?php echo $logo; ?>" class="img-responsive hidden-xs footerLogoImg" alt="<?php $this->query_model->getStrReplace($settings->logo_alt); ?>"> 	
						
				<?php		}
				
						
					} else{
						
				?>
				 <img src="<?php echo $logo; ?>" class="img-responsive hidden-xs footerLogoImg" alt="<?php $this->query_model->getStrReplace($settings->logo_alt); ?>"> 
				<?php } } else{ ?>
					 <img src="<?php echo $logo; ?>" class="img-responsive hidden-xs footerLogoImg" alt="<?php $this->query_model->getStrReplace($settings->logo_alt); ?>"> 
				<?php } ?>
				
          </div>
        </div>
      </div>

      <!-- Bottom Footer -->
      <div class="bottom-footer">
        <div class="footer-social-icons">
		  <?php if(!empty($social_fb)){ ?>
			<a href="<?=$social_fb?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-facebook-f fab" aria-hidden="true" role="none"></i></a>
		  <?php } ?>
		  
		  <?php if(!empty($social_twitter)){ ?>
			<a href="<?=$social_twitter?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-twitter fab" aria-hidden="true" role="none"></i></a>
		  <?php } ?>
		  
		  <?php if(!empty($social_gplus)){ ?>
			<a href="<?=$social_gplus?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-google-plus fab" aria-hidden="true" role="none"></i></a>
		  <?php } ?>
		  
		  <?php if(!empty($social_youtube)){ ?>
			<a href="<?=$social_youtube?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-youtube fab" aria-hidden="true" role="none"></i></a>
		  <?php } ?>
		  
		  <?php if(!empty($social_instagram)){ ?>
			<a href="<?=$social_instagram?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-instagram fab" aria-hidden="true" role="none"></i></a>
		  <?php } ?>
		  
		  <?php if(!empty($social_yelp)){ ?>
			<a href="<?=$social_yelp?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-yelp fab" aria-hidden="true" role="none"></i></a>
		  <?php } ?>
		  
		  <?php if(!empty($social_linkedIn)){ ?>
			<a href="<?=$social_linkedIn?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-linkedin-in fab" aria-hidden="true" role="none"></i></a>
		  <?php } ?>
		  
		  <?php if(!empty($social_vimeo)){ ?>
			<a href="<?=$social_vimeo?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-vimeo fab" aria-hidden="true" role="none"></i></a>
		  <?php } ?>
		  
          
        </div>
        <div class="footer-links">
		<?php 
		 $this->db->where_in('id',array(1,2));
		 $static_pages = $this->query_model->getbyTable('tbl_static_pages'); ?>
		
		<?php 
			if(!empty($static_pages)){
				foreach($static_pages as $static_page){ 
			?>
				<a href="<?php base_url(); ?><?php echo  $static_page->slug; ?>"><?php $this->query_model->getDescReplace($static_page->title); ?></a>
		<?php } } ?>
		
		
        </div>
        <div class="copyright">
          <p>
            © <?php  echo date('Y'); ?> <?php echo $_SERVER['SERVER_NAME']; ?> <?php echo $this->query_model->getStaticTextTranslation('all_rights_reserved'); ?>  
            <a href="http://websitedojo.com/" style="color:#FFF;" target="_blank" aria-label="Opens a new window">WebsiteDojo.com</a>
          </p>
        </div>
      </div>
	  
	  			
<?php 
$folder_name = $_SERVER['CONTEXT_PREFIX'];
  		$_SERVER['REQUEST_URI'] = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);
$events_slug = $this->query_model->getbySpecific('tblmeta', 'id', 27);
		$events_slug = $events_slug[0];
                
        $student_section_slug = $this->query_model->getbySpecific('tblmeta', 'id', 47);
		$student_section_slug = $student_section_slug[0];
		
		
	$pageurl = '';
$action_url = '';
 	if(isset($_SERVER['REQUEST_URI'])){
		$pageurl = explode('/',$_SERVER['REQUEST_URI']);
		$pageurl_2 = explode('/',$_SERVER['REQUEST_URI']);
		//echo '<pre>'; print_r($pageurl); die;
		if(isset($pageurl[1])){
			$pageurl = $pageurl[1];
		}
		if(isset($pageurl_2[2])){
			$action_url = $pageurl_2[2];
		}
	}


$folder_name = $_SERVER['CONTEXT_PREFIX'];
$slug = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);



	
	//$folder_name = $_SERVER['CONTEXT_PREFIX'];
	//$slug = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);
	if(!empty($slug)){
		
		if($pageurl == $student_section_slug->slug && $action_url == 'videos'){
			$video_slug = '/'.$student_section_slug->slug.'/videos';
			$addCodeForCurrentPage = $this->query_model->getbySpecific('tbladdcode','page_slug',$video_slug);
		}else{
			$addCodeForCurrentPage = $this->query_model->getbySpecific('tbladdcode','page_slug',$slug);
		}
	
		$override_code_above_body = array();
		if(!empty($addCodeForCurrentPage)){
			foreach($addCodeForCurrentPage as $addCodeForCurrent){
				if($addCodeForCurrent->code_checked == 1){
					$override_code_footer[] = $addCodeForCurrent->id;
				}
				$this->query_model->getStrReplace($addCodeForCurrent->footer_code);
				//echo '<br>';
			 }
		}
	}

if(empty($override_code_footer)){	
	$page_slug_type = 'ALL';
	if($pageurl == $student_section_slug->slug || $pageurl == $events_slug->slug){
		$page_slug_type = 'ALL_Student_Section';
	}

		$addCodeAllPages = $this->query_model->getbySpecific('tbladdcode','page_slug',$page_slug_type);
		 foreach($addCodeAllPages as $addCodeAllPage){
			$this->query_model->getStrReplace($addCodeAllPage->footer_code);
			//echo '<br>';
		 }
}
?>

    </footer>
    <!-- Main JS -->
    <script src="layout_assests/<?php echo $front_layout_type; ?>/js/dojocss.js?v=<?php echo time(); ?>"></script>
    <script src="layout_assests/<?php echo $front_layout_type; ?>/js/navbar.js?v=<?php echo time(); ?>"></script>