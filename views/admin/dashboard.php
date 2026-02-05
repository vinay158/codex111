<?php $this->load->view("admin/include/header"); ?>
<style>
.loading-img{width:50px}
</style>
 <script>
(function(w,d,s,g,js,fs){
  g=w.gapi||(w.gapi={});g.analytics={q:[],ready:function(f){this.q.push(f);}};
  js=d.createElement(s);fs=d.getElementsByTagName(s)[0];
  js.src='https://apis.google.com/js/platform.js';
  fs.parentNode.insertBefore(js,fs);js.onload=function(){g.load('analytics');};
}(window,document,'script'));

</script>

<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>-->

<!--<script src="https://maps.googleapis.com/maps/api/js?v=3.exp&libraries=places&key=AIzaSyDx7tovEzSELY1D8ZZyAPAMGfk1okpjIqw"></script>-->

<!--
<script src="<?php echo base_url() ?>assets_admin/js/google-places.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?v=3.exp&libraries=places&key=AIzaSyA_ClFBOg08eWAFemb7iM0uSNFplaqoIjM"></script>


<script>
    jQuery(document).ready(function() {
        $("#google-reviews").googlePlaces({
            placeId: 'ChIJ9ahCmLyCf4gRxPbeAbuzetg',
            render: ['reviews'],
            min_rating: 1,
            max_rows: 5
        });
    });
</script>
<div id="google-reviews">test</div>-->

<!-- <script src="<?=base_url();?>assets_admin/js/reviews.js" defer></script> --->
<!--<script src="https://apps.elfsight.com/p/platform.js" defer></script>
<div class="elfsight-app-a033088b-7d6b-444f-bdf0-3fba8be271ac"></div>-->


    
      <div class="az-content-header d-block d-md-flex mg-t-0">

        <div>
			
        </div>
	
      </div><!-- az-content-header -->

      <div class="az-content-body homepageupdates <?php //echo ($this->session->userdata['user_level'] != 1) ? 'not_admin_dashboard_page' : ''; ?>">
	  
	  

       <div class="row row-sm">
			
			<section class="greybg">
			
			<div class="col-md-12 col-lg-12 col-xl-12 mg-b-20" style="text-align: center;">
				<div class="dropdown">
					<button class="btn btn-secondary-outline dropdown-toggle month-button" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					   <?php echo isset($dateRanges['sorting_list'][$date_sort]) ? $dateRanges['sorting_list'][$date_sort] : ''; ?>
					</button>
					<div class="dropdown-menu tx-13">
					  <h6 class="dropdown-header tx-uppercase tx-11 tx-bold tx-inverse tx-spacing-1"><?php echo isset($dateRanges['sorting_list'][$date_sort]) ? $dateRanges['sorting_list'][$date_sort] : ''; ?></h6>
					  <?php 
						foreach($dateRanges['sorting_list'] as $key => $val){ 
							if($date_sort != $key){
					?>

						  <a class="dropdown-item <?php echo ($date_sort == $key) ? 'active' : ''; ?>" href="<?php echo base_url().'admin/dashboard?date_sort='.$key; ?><?php echo isset($_GET['type']) ? '&type='.$_GET['type'] : ''; ?>"><?php echo $val; ?></a>

						<?php } } ?>
					</div>
				</div>
			</div>
			<div class="row row-sm">
          <div class="col-md-3 col-lg-3 col-xl-3">
		<a href="<?php echo base_url().'admin/visual-leads-manager'; ?>" class="ViewStats">	
            <div class="card redbg">
              <div class="media">
                <div class="media-body">
				<span>Leads to Call Back</span>
				
                  <h6 class="total_unique_leads"><?php echo (isset($website_leads['total_unique_leads']) && !empty($website_leads['total_unique_leads'])) ? $website_leads['total_unique_leads'] : '--'; ?></h6>
                  <div class="notify">
					<div data-container="body"   data-popover-color="head-primary" data-placement="top" title="" data-content="Displays how many of your leads have yet to be contacted according to the Dojo Leads Manager.  On the navigation on the left, select Dojo Leads > Leads Manager to update lead status." data-original-title="Leads to Call Back " aria-describedby="popover86564"><i class="fa fa-question-circle"></i></div>
					
					</div>
					<div class="rightbticon"><i class="fa fa-phone fa-rotate-90" aria-hidden="true"></i></div>
                </div>
              </div>
            </div><!-- card --></a>
          </div><!-- col -->
          <div class="col-md-3 col-lg-3 col-xl-3 ">
            <a href="<?php echo base_url().'admin/leads' ?>" class="ViewStats"><div class="card lightblue">
              <div class="media">
                <div class="media-body">				
					<span >Website Leads</span>
                  <h6 class="total_unique_leads"><?php echo (isset($website_leads['total_unique_leads']) && !empty($website_leads['total_unique_leads'])) ? $website_leads['total_unique_leads'] : '--'; ?></h6>
				<div class="notify">
					<div data-container="body"   data-popover-color="head-primary" data-placement="top" title="" data-content="Displays how many people have opted in to your website based on the specified date range in the tab above (i.e. This Month, Last 30 Days, etc.)." data-original-title="Website Leads " aria-describedby="popover86564"><i class="fa fa-question-circle"></i></div></div>
					<div class="rightlinkname"><span class="ViewStats">View leads</span></div>	
                </div>
              </div>            
            </div><!-- card --></a>
          </div><!-- col-3 -->                                               
          <div class="col-md-3 col-lg-3 col-xl-3  ">
            <a href="<?php echo base_url().'admin/site_statistics/report' ?>" class="ViewStats"><div class="card lightblue">
              <div class="media">
                <div class="media-body">
				<span>Website Visitors</span>
                  <h6 class="graph_total_website_visitor">--</h6>
                  <div class="notify">
					<div data-container="body"   data-popover-color="head-primary" data-placement="top" title="" data-content="Displays how many people have visited your website based on the specified date range in the tab above (i.e. This Month, Last 30 Days, etc.). Data is from Google Analytics. 
" data-original-title="Website Visitors " aria-describedby="popover86564"><i class="fa fa-question-circle"></i></div></div>
					<div class="rightlinkname"><span class="ViewStats">View Stats</span></div>		
                </div>
              </div>        
            </div><!-- card --></a>
          </div><!-- col -->
		   <div class="col-md-3 col-lg-3 col-xl-3 ">
            <a href="<?php echo base_url().'admin/site_statistics/report' ?>" class="ViewStats"><div class="card lightblue">
              <div class="media">
                <div class="media-body">
				<span>Conversion Rate</span>
                  <h6 class="graph_conversion_rate">--</h6>
                  <div class="notify">
					<div data-container="body"   data-popover-color="head-primary" data-placement="top" title="" data-content="Displays the percentage of users who filled out a form based on the amount of visits in the date range in the tab above  (i.e. This Month, Last 30 Days, etc.)." data-original-title="Conversion Rate " aria-describedby="popover86564"><i class="fa fa-question-circle"></i></div></div>
					<div class="rightlinkname"><span class="ViewStats">View Stats</span></div>		
                </div>

              </div>

             

            </div><!-- card --></a>

          </div><!-- col -->
		
          
		 
		</div>
		</section>

		<div class="col-md-12 col-xl-12 mg-t-20 col-lg-12 ">
            <div class="card card-dashboard-twentyfive keyword-bar card-body newProspects get_latest_leads">
			
			</div>
		</div>
		<div class="col-md-12 col-xl-12 mg-t-20 col-lg-12 featire_list">
             <a href="<?php echo base_url().'admin/visual-leads-manager'; ?>" class="card card-dashboard-twentyfive keyword-bar card-body mg-b-20 featire_box dark"><div class="quickbox"><img src="<?=base_url();?>assets_admin/img/icon1_n.png" /><span>Visual Leads Manager</span></div></a>
			 
			 
			  <a href="<?php echo base_url().'admin/dojo-sms-messenger'; ?>" class="card card-dashboard-twentyfive keyword-bar card-body mg-b-20 featire_box"><div class="quickbox"><img src="<?=base_url();?>assets_admin/img/icon2_n.png" /><span>SMS Messenger</span></div></a>
	
		<?php
			$this->db->select(array('id','type'));
			$nylas_calendar_api = $this->query_model->getBySpecific('tbl_nylas_calendar_api','id',1); 
		?>		 
			 <a href="<?php echo ($nylas_calendar_api[0]->type == 1) ? base_url().'admin/appointment-calendar/index?type=calendar' : 'javascript:void(0)'; ?>" class="card card-dashboard-twentyfive keyword-bar card-body featire_box"><div class="quickbox"><img src="<?=base_url();?>assets_admin/img/icon3_n.png" /><span>Appointment Scheduler</span></div></a>
    </div>
	
	<div class="col-sm-6 col-xl-6 mg-t-20 <?php echo ($rank_tracker_api[0]->type == 0) ? 'mg-b-20 ' : ''; ?> col-lg-6 site-statics">
            <div class="card card-dashboard-twentyfive keyword-bar card-body "><div class="row ">
              <div class="col-12 " >
                <div class="chart-wrapper">
                  <div class="d-md-flex">
					<canvas id="chartBar5" style="height:270px !important"></canvas>
			          </div>
                </div><!-- chart-wrapper -->
              </div><!-- col -->
              
            </div><!-- row --></div>
		 </div>
		 <?php if($rank_tracker_api[0]->type == 1){ ?>
          <div class="col-sm-6 col-xl-6 mg-t-20 col-lg-6 site-statics">
		  
            <div class="card card-dashboard-twentyfive keyword-bar card-body">
			<div class="row ">
              <div class="col-12 " >
                <label class="card-label mg-l-20">Your SEO/Keyword Rankings on Google</label>
                <div class="chart-wrapper">
					<div class="nightwatch_keyword_positions"></div>
					
                <!-- <div class="d-md-flex">
					<div class="col-md-6 col-lg-5" style="position:relative;"><canvas id="chartPie"></canvas></div>
					<div class="col-md-6 col-lg-7 mg-lg-l-0 mg-t-20 mg-md-t-0">
					<?php 
						/*$position_text_arr = array(
													array('bg_color'=>'#58a6e1','position_text'=>'1-3'),
													array('bg_color'=>'#b2daf8','position_text'=>'4-10'),
													array('bg_color'=>'#6777cd','position_text'=>'11+')
												);
						foreach($nightwatch_keyword_ranking as $key => $rakings){ 
						
							$ranking_avg = !empty($rakings) ? (count($rakings) * 100) / $nightwatch_total_keywords : 0;
					?>
                    <div class="az-traffic-detail-item">
                      <div>
                        <span>Positions <?php echo isset($position_text_arr[$key]) ? $position_text_arr[$key]['position_text'] : ''; ?></span>
                        <span><?php echo !empty($rakings) ? count($rakings) : 0; ?> <span>(<?php echo round($ranking_avg); ?>%)</span></span>
                      </div>
                      <div class="progress">
                        <div class="progress-bar " style="width:<?php echo round($ranking_avg); ?>%; background:<?php echo isset($position_text_arr[$key]) ? $position_text_arr[$key]['bg_color'] : ''; ?>;" role="progressbar" aria-valuenow="<?php echo $ranking_avg; ?>" aria-valuemin="0" aria-valuemax="100" ></div>
                      </div>
                    </div>
					<?php }*/ ?>
				
                  </div>
				</div>--->
				
                </div>
              </div><!-- col -->              
            </div><!-- row --></div>
		 </div>
		 <?php } ?>
		  </div>
		  
		  
     </div><!-- az-content-body -->
	<?php 
		if(!empty($tutorialVideos)){
			foreach($tutorialVideos as $tutorial_video){ //echo '<pre>tutorial_video'; print_r($tutorial_video); die;
	?>
	
	<?php if(isset($tutorial_video->videos) && !empty($tutorial_video->videos)){ ?>
	<div class="card col-sm-12 col-xl-12 mg-t-20 col-lg-12 card-body video_tutorial">
		  <label class="az-content-label tx-base mg-b-25"><?php echo isset($tutorial_video->category->cat_name) ? $tutorial_video->category->cat_name : ''; ?> <a href="<?php echo base_url().'admin/'; ?><?php echo isset($tutorial_video->category->cat_slug) ? str_replace('_','-',$tutorial_video->category->cat_slug) : ''; ?>" class="btn btn-outline-indigo btn-with-icon btn-inline button-header"> View All Videos</a></label>

<div class="container">
            <div class="row blog">
                <div class="col-md-12 dashboard_marketing_videos_box">
                  <div id="owl-demo" class="owl-carousel dashboard_video_tutorials">
			<?php 
				foreach($tutorial_video->videos  as $video){ 
					
					$videoData = array('video_type'=>$video->video_type,'video_id'=>trim($video->video_id), 'video_img_type' => $video->video_img_type,'custom_video_thumbnail'=>$video->custom_video_thumbnail);
				
					$cover_image = $this->query_model->getVideoThumbnilImage($videoData);
				
					if($video->video_type == "youtube"){
						$video_iframe_url = 'https://www.youtube.com/watch?v='.$video->video_id;
					}elseif($video->video_type == "vimeo"){
						$video_iframe_url = 'https://player.vimeo.com/video/'.$video->video_id;
					}
					
				$is_watched_album = $this->query_model->isSingleVideoWatched($video->album,$video->id);
				
					
			?>
            <div class="item">
             <!-- <a href="<?php echo $video_iframe_url; ?>" data-toggle="lightbox" data-gallery="mixedgallery" class="watch_tutorial_video" album_id="<?php echo $video->album; ?>" media_id="<?php echo $video->id; ?>">-->
			
              <a href="javascript:void(0);" class="watch_tutorial_video" video_type="<?php echo $video->video_type; ?>" video_id="<?php echo trim($video->video_id); ?>" album_id="<?php echo $video->album; ?>" media_id="<?php echo $video->id; ?>">
			  <div class="img_<?php echo $video->album; ?>_<?php echo $video->id; ?>  <?php echo $is_watched_album == 1 ? 'watched_video_album' : ''; ?>">
			  <div class="image-wrapper">
			  <?php if($video->type == 1): ?>
					<img src="<?php echo !empty($video->link_thumbnail) ? $video->link_thumbnail : base_url().'assets_admin/img/no-image.png'?>" alt="<?php echo $video->desc; ?>" >
				<?php else: ?>
					<img src="<?php echo !empty($cover_image) ? $cover_image : base_url().'assets_admin/img/no-image.png'; ?>" alt="<?php echo $video->desc; ?>" >
				<?php endif;?>
			</div>
				 <div class="text_<?php echo $video->album; ?>_<?php echo $video->id; ?> middle" style="display:<?php echo ($is_watched_album == 1) ? 'block' : 'none'; ?>">
					<div class="text">Completed</div>
				  </div>
				</div> 
			  </a>
			  
			  <label class="az-content-label tx-base mg-b-25">
				<?php 
					$desc = $video->desc;
					$length = 22;
					if(!empty($desc) && strlen($desc) > $length){
						$desc = substr($desc, 0, $length).'..';
					}
					echo $desc;
				?>
			</label>
            </div>
			<?php } ?> 
           
          </div>

                </div>
            </div>
</div>	  

</div>
<?php } ?>	
		<?php } } ?>
  
   </div><!-- az-content -->
	<div class="az-content-body-right  <?php //echo ($this->session->userdata['user_level'] != 1) ? 'not_admin_dashboard_page' : ''; ?>">
	
	<?php 
		$this->db->select(array('id','type'));
		$admin_social_reviews = $this->query_model->getBySpecific('tbl_review_api','id',1); 
		
	     if(!empty($google_reviews) && $admin_social_reviews[0]->type == 1){ 
	   ?>
			  <label class="az-content-label tx-base mg-b-25"><?php echo count($google_reviews); ?> Recent Reviews</label>
			  <div class="az-media-list-reviews">
				<?php foreach($google_reviews as $google_review){ ?>
				<div class="media">
				  <div class="az-img-user"><img src="<?php echo !empty($google_review->profile_photo_url) ? $google_review->profile_photo_url :  base_url().'assets_admin/img/lead_blank_profile_img.png'; ?>" alt=""></div>
				  <div class="media-body">
					<div class="d-flex justify-content-between mg-b-10">
					  <div>
						<h6 class="mg-b-0"><?php echo $google_review->author_name; ?></span></h6>
						<?php if(!empty($google_review->rating) && $google_review->rating > 0){ ?>
							<div class="az-star-group">
							<?php for($i = 1; $i <= $google_review->rating; $i++){ ?>
							  <div class="az-star-item"><i class="icon ion-md-star"></i></div>
							<?php } ?>
							  
							  <span><?php echo $google_review->rating; ?></span>
							</div><!-- star-group -->
						<?php } ?>
					  </div>
					  <small><?php echo $google_review->relative_time_description; ?></small>
					</div>
					
						<?php 
							$desc_length = 110;
							$read_more_btn = '';
							$review_desc = $google_review->text; 
							if(!empty($review_desc) && strlen($review_desc) > $desc_length){
								$review_desc = substr($review_desc,0,$desc_length).' ';
								
								$read_more_btn = "<a href='javascript:void(0)' class='view_more_review_desc ' type='short' google_review_id='".$google_review->id."'>Read more</a>";
							}
						
						?>
						
						<?php if(!empty($review_desc)){ ?>
							<p class="mg-b-0 google_review_<?php echo $google_review->id; ?>">
								<span class="short"><?php echo $review_desc; ?></span>
								<span class="full" style="display:none"><?php echo $google_review->text; ?></span>
								
								<?php echo $read_more_btn; ?></p>
						<?php } ?>
				  </div><!-- media-body -->
				</div><!-- media -->
				<?php } ?>
		<?php 
			$this->db->select(array('id','type','embed_code'));
			$admin_social_reviews = $this->query_model->getBySpecific('tbl_review_api','id',1); 
			$show_review_tab = $this->query_model->checkSocialReviewTab('backend');
			 
			if($admin_social_reviews[0]->type == 1  && $show_review_tab == 1){
		?>
				<a href="<?php echo base_url(); ?>admin/social-reviews" class="btn btn-outline-light btn-block view_all_social_reviews_btn">View All</a>
		<?php } ?>
			  </div><!-- media-list -->
		   <?php } ?>
        <!--  <hr class="mg-y-25">
          <label class="az-content-label tx-base mg-b-25">Open Tasks</label>
		  <div class="az-open-task">
			<div class="media mg-b-40">
				<div class="desc ">Call Mr. Turtle to renew membership. his credit card was compromised. </div>
				<div class="quicklink">
					<a><i class="fas iconbox fa-angle-right"></i> <div class="name">Raphael  <i class="fas fa-arrow-right"></i> <span class="red">Donatello</span></div><div class="date">Due: Today</div></a>
				</div>
			</div>
			<div class="media mg-b-40">
				<div class="desc mg-b-0">Call Mr. Turtle to renew membership. his credit card was compromised. </div>
				<div class="quicklink">
					<a><i class="fas iconbox fa-angle-right"></i> <div class="name">Raphael  <i class="fas fa-arrow-right"></i> <span class="red">Donatello</span></div><div class="date">Due: Today</div></a>
				</div>
			</div>
          </div>--><!-- media-list -->
		  <hr class="mg-y-25">
          <label class="az-content-label tx-base mg-b-25">Activity Stream</label> 
          <div class="az-media-list-activity mg-b-20">
		  <?php
			if(!empty($latest_leads)){
				$i = 1;
				foreach($latest_leads as $lead){
					if($i <= 9){
					
					$created = strtotime($lead->created);
					$lead_type = $lead->lead_type;
					$new_lead_type = $this->query_model->getKanbanLeadTypeToOrderType($lead_type);
					$page_name = '';
					
					
					if($new_lead_type == "trial_offer_lead"){
						if(isset($lead->page_url) && !empty($lead->page_url)){
							$PagesList = $this->query_model->getMenuMainPages(0,3);
							$pagesListing = array();
							foreach($PagesList as $pages){
								$pagesListing =  $this->query_model->getAllPagesForAddCode($pages['id'], $pages['slug']);
							}
							
							$page_name = isset($pagesListing[$lead->page_url]) ? $pagesListing[$lead->page_url] : '';
						}
						
					}elseif($new_lead_type == "birthday_party_lead"){
						if(isset($lead->program_id) && !empty($lead->program_id)){
							
							$this->db->select('program');
							$program_detail = $this->query_model->getBySpecific('tblprogram','id',$lead->program_id);
							
							$page_name = !empty($program_detail) ? $program_detail[0]->program : '';
							
						}
						
					}elseif($new_lead_type == "dojocart_lead"){
						if(isset($lead->product_id) && !empty($lead->product_id)){
							
							$this->db->select('product_title');
							$dojocart_detail = $this->query_model->getBySpecific('tbl_dojocarts','id',$lead->product_id);
							
							$page_name = !empty($dojocart_detail) ? $dojocart_detail[0]->product_title : '';
						}
					}
					
					
		  ?>
            <div class="media">
              <div class="media-icon bg-success"><i class="typcn typcn-tick-outline"></i></div>
              <div class="media-body">
                <h6><?php echo isset($lead_types[$lead_type]) ? $lead_types[$lead_type] : ''; ?></h6>
                <span><?php echo $page_name; ?></span>
              </div>
              <div class="media-right"><?php echo $this->query_model->getTimeAgo(date('Y-m-d H:i:s',$created)); ?></div>
            </div><!-- media -->
			<?php $i++; } } } ?>   
          </div><!-- az-media-list-activity -->
          <a href="<?php echo base_url().'admin/visual-leads-manager' ?>" class="btn btn-outline-light btn-block">View All Activities</a>
        </div>
	</div>
	
	
	<script>
		$(window).load(function(){
			<?php if(isset($_GET['switch_error_code']) && !empty($_GET['switch_error_code'])){ ?>
			
				$('#switchResponsePopup').modal({backdrop: 'static', keyboard: false}) 
				
				setTimeout(function(){ 
					window.location.href= 'admin/dashboard';
				}, 25000);

			<?php } ?>
			
			
			$('.show_more_recent_leads,.show_less_recent_leads,.view_all_lead_recent_lead').hide();
			$('.total_showing_recent_leads').val('<?php echo $leads_showing_number; ?>');
			var total_showing = $('.total_showing_recent_leads').val();
			var total_recent_leads = $('.total_recent_leads').val();
			
			var start_latest_leads_number = '<?php echo $leads_showing_number; ?>';
			var middle_latest_leads_number = parseInt(start_latest_leads_number) *  parseInt(2);
			var end_latest_leads_number =  parseInt(start_latest_leads_number) *  parseInt(3);
			
			if(parseInt(total_recent_leads) <= parseInt(total_showing)){
				$('.view_all_lead_recent_lead').show();
				$('.show_more_recent_leads,.show_less_recent_leads').hide();
			}else{
				if(parseInt(total_showing) <= parseInt(start_latest_leads_number)){
					$('.show_more_recent_leads').show();
					$('.show_less_recent_leads,.view_all_lead_recent_lead').hide();
				}else if(parseInt(total_showing) > parseInt(start_latest_leads_number) && parseInt(total_showing) <= parseInt(middle_latest_leads_number)){
					$('.view_all_lead_recent_lead').hide();
					$('.show_more_recent_leads,.show_less_recent_leads').show();
				}else if(parseInt(total_showing) > parseInt(middle_latest_leads_number) && parseInt(total_showing) <= parseInt(end_latest_leads_number)){
					$('.show_less_recent_leads,.view_all_lead_recent_lead').show();
					$('.show_more_recent_leads').hide();
				}else{
					$('.show_more_recent_leads').show();
					$('.show_less_recent_leads,.view_all_lead_recent_lead').hide();
				}
			}
			
		})
		
		$(document).ready(function(){
			
			$('body').on('click','#switchResponsePopup .close', function(){
				window.location.href= 'admin/dashboard';
			})
			
			$('body').on('click','.show_more_recent_leads',function(){
				
				
				var total_current_showing = $('.total_showing_recent_leads').val();
				var start_latest_leads_number = '<?php echo $leads_showing_number; ?>';
				var next_leads_number = parseInt(total_current_showing) + parseInt(start_latest_leads_number);
				
				showing_recent_leads(start_latest_leads_number,next_leads_number);
				
				
			})
			
			$('body').on('click','.show_less_recent_leads',function(){
				
				var total_current_showing = $('.total_showing_recent_leads').val();
				var start_latest_leads_number = '<?php echo $leads_showing_number; ?>';
				var next_leads_number = parseInt(total_current_showing) - parseInt(start_latest_leads_number);
				
				showing_recent_leads(start_latest_leads_number,next_leads_number);
				
				
			})
			
			function showing_recent_leads(start_latest_leads_number, next_leads_number){
				
					$.each($('.most_recent_leads'),function(){
						$(this).removeClass('show');
						$(this).removeClass('hide');
						var lead_number = $(this).attr('lead_number');
						
						if(lead_number <= next_leads_number){
							$(this).addClass('show');
							$(this).attr('showing_type','show');
						}else{
							$(this).addClass('hide');
							$(this).attr('showing_type','hide');
						}
						
						
					});
					
					$('.total_showing_recent_leads').val(next_leads_number);
					
					var total_showing = $('.total_showing_recent_leads').val();
					var middle_latest_leads_number = parseInt(start_latest_leads_number) * parseInt(2);
					var end_latest_leads_number =  parseInt(start_latest_leads_number) * parseInt(3);
					
					if(parseInt(total_showing) <= parseInt(start_latest_leads_number)){
						$('.show_more_recent_leads').show();
						$('.show_less_recent_leads,.view_all_lead_recent_lead').hide();
					}else if(parseInt(total_showing) > parseInt(start_latest_leads_number) && parseInt(total_showing) <= parseInt(middle_latest_leads_number)){
						$('.view_all_lead_recent_lead').hide();
						$('.show_more_recent_leads,.show_less_recent_leads').show();
					}else if(parseInt(total_showing) > parseInt(middle_latest_leads_number) && parseInt(total_showing) <= parseInt(end_latest_leads_number)){
						$('.show_less_recent_leads,.view_all_lead_recent_lead').show();
						$('.show_more_recent_leads').hide();
					}
				
					
					
			}
		})
		
		
	</script>
	
	<div id="switchResponsePopup" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title action_response_heading">Switch User Response</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		 <div class="modal-body edit-form">
            <div class="row row-xs align-items-center text-center">
					<div class="col-md-12 mg-t-5 mg-md-t-0">
					<?php
						$this->db->select('dojo_crm_url');
						$site_setting = $this->query_model->getByTable('tblsite');
					?>
						
						<p>The user you want switch to <b>CRM Panel</b> does not match the records we have for your account. To troubleshoot, please contact to info@websitedojo.com</p>
						To Login CRM<a href="<?php echo $site_setting[0]->dojo_crm_url; ?>" target="_blank"> Click here </a>
					</div>
				</div>
          </div>
        </div>
      </div><!-- modal-dialog -->
    </div>
	
<?php $this->load->view("admin/include/footer");?>

<script src="<?=base_url();?>assets_admin/lib/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/jquery.flot/jquery.flot.js"></script>

<script src="<?=base_url();?>assets_admin/lib/jquery.flot/jquery.flot.resize.js"></script>

<script src="<?=base_url();?>assets_admin/lib/jqvmap/jquery.vmap.min.js"></script>

<script src="<?=base_url();?>assets_admin/lib/jqvmap/maps/jquery.vmap.world.js"></script>


<script src="<?=base_url();?>assets_admin/lib/chart.js/Chart.bundle.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/jquery.flot/jquery.flot.js"></script>
<script src="<?=base_url();?>assets_admin/lib/jquery.flot/jquery.flot.pie.js"></script>
<script src="<?=base_url();?>assets_admin/lib/jquery.flot/jquery.flot.resize.js"></script>

<script src="<?=base_url();?>assets_admin/lib/jquery-sparkline/jquery.sparkline.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/raphael/raphael.min.js"></script>
<script src="<?=base_url();?>assets_admin/js/owl.carousel.min.js"></script>
<script src="<?=base_url();?>assets_admin/js/dashboard.sampledata.js"></script>

	
    
<script>
$(document).ready(function(){
<?php if($rank_tracker_api[0]->type == 1){ ?>

	setTimeout(function(){
		$('.nightwatch_keyword_positions').html('<div class="text-center"><img class="loading-img" src="<?php echo base_url().'assets_admin/img/pre_loader.gif' ?>"><p class="loading-text">Loading...</p></div>');
		
		var date_sort = "<?php echo $date_sort; ?>";
		$.ajax({
			url: "admin/dashboard/ajax_nightwatch_keyword_positions",
			type: "post",
			dataType: "html",
			data: {date_sort:date_sort,'action':'keyword_positions'},
			success:function(data){
				$('.nightwatch_keyword_positions').html(data);
				
			}
		});
	}, 300);

<?php } ?>
	
	setTimeout(function(){
		$('.get_latest_leads').html('<label class="az-content-label tx-base mg-b-25">Most Recent Leads</label><div class="text-center"><img class="loading-img" src="<?php echo base_url().'assets_admin/img/pre_loader.gif' ?>"><p class="loading-text">Loading...</p></div>');
		
		var date_sort = "<?php echo (isset($_GET['date_sort']) && !empty($_GET['date_sort'])) ? $_GET['date_sort'] : 'last_3_months'; ?>";
		$.ajax({
			url: "admin/dashboard/ajax_get_latest_leads",
			type: "post",
			dataType: "html",
			data: {date_sort:date_sort,'action':'latest_leads'},
			success:function(data){
				$('.get_latest_leads').html(data);
				
			}
		});
	}, 200);

})

	/**/

      $(function(){

        'use strict'

var nightwatchRankingPercents = [];
var nightwatchRankingLabels = [];
var nightwatchRankingColors = [];
<?php 

	/*if(!empty($nightwatch_keyword_ranking) && $nightwatch_total_keywords > 0){ 
	
		foreach($nightwatch_keyword_ranking as $key => $rakings){
			
			$ranking_avg = !empty($rakings) ? (count($rakings) * 100) / $nightwatch_total_keywords : 0;
?>
nightwatchRankingPercents.push('<?php echo round($ranking_avg); ?>');
nightwatchRankingLabels.push('<?php echo isset($position_text_arr[$key]) ? $position_text_arr[$key]['position_text'] : ''; ?>');
nightwatchRankingColors.push('<?php echo isset($position_text_arr[$key]) ? $position_text_arr[$key]['bg_color'] : ''; ?>');
<?php }	 ?>
var datapie = {
    labels: nightwatchRankingLabels,
    datasets: [{
      data: nightwatchRankingPercents,
      backgroundColor: nightwatchRankingColors
    }]
  };
  var optionpie = {
    maintainAspectRatio: false,
    responsive: true,
    legend: {
      display: false,
    },
    animation: {
      animateScale: true,
      animateRotate: true
    }
  };
  
 
 var ctx6 = document.getElementById('chartPie');
  var myPieChart6 = new Chart(ctx6, {
    type: 'doughnut',
    data: datapie,
    options: optionpie
  });
   <?php }*/ ?>
 /**************** PIE CHART *******************/
       
		  function labelFormatter(label, series) {
            return '<div style="font-size:8pt; text-align:center; padding:2px; color:white;">' + label + '<br/>' + Math.round(series.percent) + '%</div>';
          }
 
 
  
    var graphTrialLables = [];
	var graphTotalFreeTrial = [];
	var graphTotalPaidTrial = [];
	
	  <?php 
			if(isset($free_paid_trial_leads) && !empty($free_paid_trial_leads)){
				foreach($free_paid_trial_leads as $date => $lead){
					$total_free_trial_leads = isset($lead['free_trials'][0]->total_free_trial) ? $lead['free_trials'][0]->total_free_trial : 0;
					$total_paid_trial_leads = isset($lead['paid_trials'][0]->total_paid_trial) ? $lead['paid_trials'][0]->total_paid_trial : 0;
		?>
		graphTrialLables.push('<?php echo $date ?>');
		graphTotalFreeTrial.push('<?php echo $total_free_trial_leads ?>');
		graphTotalPaidTrial.push('<?php echo $total_paid_trial_leads ?>');
		<?php } } ?>
	

  var ctx5 = document.getElementById('chartBar5').getContext('2d');
  new Chart(ctx5, {
    type: 'bar',
    data: {
      labels: graphTrialLables,
      datasets: [
		  {
			label: 'Paid Trials',
			data: graphTotalPaidTrial,
			backgroundColor: '#b8dcf7'
		  }, {
			label: 'Free Trials',
			data: graphTotalFreeTrial,
			backgroundColor: '#58a6e1'
		  }
	  ]
    },
    options: {
      maintainAspectRatio: true,
      legend: {
        display: true,
          labels: {
            display: true
          }
      },
	  
      scales: {
        yAxes: [{
          ticks: {
            beginAtZero:true,
            fontSize: 11,
          }
        }
		],
        xAxes: [{
          ticks: {
            beginAtZero:true,
            fontSize: 11,
            max: 100
          }
        }]
      }
    }
  });

/*var owl = $('.owl-carousel');
      owl.owlCarousel({
        margin: 10,
        loop: true,
        responsive: {
          0: {
            items: 1
          },
          600: {
            items: 2
          },
          1000: {
            items: 3
          }
        }
      })*/

       


        new PerfectScrollbar('.az-sidebar-body', {

          suppressScrollX: true

        });


		$('[data-toggle="popover"]').popover();

        $('[data-popover-color="head-primary"]').popover({
		  trigger: 'hover',
          template: '<div class="popover popover-head-primary" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
        });
		

        /* ----------------------------------- */

        /* Dashboard content */


	  
	  if(window.matchMedia('(min-width: 300px)').matches) {
	var $width = $('.video_tutorial .container').width();
		console.log($width + 'px');
		$(".video_tutorial .container .col-md-12").css("width", $width + 'px');
	} else {
		
	}
		 
		 
$('.owl-carousel').owlCarousel({
                 navigation : true,
				 margin: 10,
				 responsiveClass: true,
				 items: 4,
                responsive: {
                  0: {
                    items: 1,
                    nav: true
                  },
                  600: {
                    items: 3,
                    nav: false
                  },
                  1000: {
                    items: 5,
                    nav: true,
                    loop: false,
                    margin: 20
                  }
                }
              })


      });

$('body').on('click','.watch_tutorial_video',function(){
	var album_id = $(this).attr('album_id');
	var media_id = $(this).attr('media_id');
	var video_type = $(this).attr('video_type');
	var video_id = $(this).attr('video_id');
			
			
	$.ajax({
			url: "admin/dashboard/ajax_dashboard_video_popup",
			type: "post",
			dataType: "html",
			data: {album_id:album_id,media_id:media_id,'action':'dashboard_video_popup'},
			success:function(data){
				$('#dashboardVideoPopup').modal('show');
				$('.tutorial_video').html(data);
				/*if(data.res == 1){
					$('.img_'+album_id+'_'+media_id).addClass('watched_video_album');
					$('.text_'+album_id+'_'+media_id).show();
				}*/
				
				if(video_type == "youtube"){
							
							setTimeout(function onYouTubeIframeAPIReady() {
								var player = new YT.Player('player', {
								  //height: '390',
								  //width: '640',
								  
								  videoId: video_id,
								  playerVars: {
								   // 'playsinline': 1,
									'rel' : 0,
									'autoplay' : 0,
									'showinfo' : 0,
									//'controls' : 0
								  },
								  events: {
									'onReady': onPlayerReady,
									'onStateChange': onPlayerStateChange
								  }
								});
								
								//alert('passss');
							  },1000);
						}
			}
		});
		
})

$('.view_more_review_desc').click(function(){
	var google_review_id = $(this).attr('google_review_id');
	var type = $(this).attr('type');
	
	if(type == "full"){
		$('.google_review_'+google_review_id).find('.view_more_review_desc').attr('type','short');
		$('.google_review_'+google_review_id).find('.view_more_review_desc').html('Read more');
		$('.google_review_'+google_review_id).find('.short').show();
		$('.google_review_'+google_review_id).find('.full').hide();
	}else{
		$('.google_review_'+google_review_id).find('.view_more_review_desc').attr('type','full');
		$('.google_review_'+google_review_id).find('.view_more_review_desc').html('Hide');
		$('.google_review_'+google_review_id).find('.short').hide();
		$('.google_review_'+google_review_id).find('.full').show();
	}
})
    </script>

<div class="modal fade" id="dashboardVideoPopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      
      <div class="modal-body">
			<div class="tutorial_video"></div>
      </div>
     
    </div>
  </div>
</div>
<?php
	$googleanaytics_api = $this->db->get("tblgoogleanaytics")->result();
	
	if($googleanaytics_api[0]->analytics_report_type == 1 && !empty($googleanaytics_api[0]->client_id) && !empty($googleanaytics_api[0]->client_secret)){
		
		if($anaytics_report_type == "GA4"){ 
?>	

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
  google.charts.load('current', {'packages':['corechart']});
</script>
<?php 
	$property_id = $graph_view_id;
	$source_field = ($_SERVER['HTTP_HOST'] == "localhost") ? 'sessionSource' : 'source';
	$source_field = 'sessionSource';
?>
<script>


$(document).ready(function() {
		
	var chart_11_settings = {
	  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
	  "method": "POST",
	  "timeout": 0,
	  "headers": {
		"Authorization": "Bearer <?php echo $access_token; ?>",
		"Content-Type": "application/json"
	  },
	  "data": JSON.stringify({
		"metrics": [
		  {
			"name": "totalUsers"
		  }
		],
		"dimensions": [
		  {
			"name": "date"
		  },
		  {
			"name": "<?php echo $source_field; ?>"
		  }
		],
		"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)",""],
					"caseSensitive":true
					}
				}
			}
		},
		"metricAggregations":["TOTAL"],
		"dateRanges": [
		  {
			"startDate": "<?php echo $dateRanges['start_date'] ?>",
			"endDate": "<?php echo $dateRanges['end_date'] ?>"
		  }
		]
	  }),
	};

	$.ajax(chart_11_settings).done(function (response) {

		 var total_users = response.totals[0].metricValues[0].value;
		 $('.graph_total_website_visitor').html(total_users);
		 
		 var total_unique_leads = $('.total_unique_leads').html();
		if(total_unique_leads == "--"){
			$('.graph_conversion_rate').html(total_unique_leads);
		}else{
			var graph_conversion_rate = (parseInt(total_unique_leads) * 100) / parseFloat(total_users);
			graph_conversion_rate = Number.parseFloat(graph_conversion_rate).toFixed(1);
			$('.graph_conversion_rate').html(graph_conversion_rate+'%');
		}


	  
	});
});
</script>


<?php }else{ ?>
	<script>

gapi.analytics.ready(function() {

  /**
   * Authorize the user with an access token obtained server side.
   */
  gapi.analytics.auth.authorize({
    'serverAuth': {
      'access_token': '<?php echo $access_token; ?>'
    }
  });

var start_date = "<?php echo $dateRanges['start_date'] ?>";
var end_date = "<?php echo $dateRanges['end_date'] ?>";


gapi.client.analytics.data.ga.get({
    'ids': '<?php echo $graph_view_id; ?>', // <-- Replace with the ids value for your view.
	  metrics: 'ga:users',
      'start-date': start_date,
      'end-date': end_date,
      filters: 'ga:source!=(direct)'
  })
  .then(function(response) { 
   // var formattedJson = JSON.stringify(response.result, null, 2);
   // document.getElementById('chart-4-container').value = formattedJson;
	var res_data = response.result.rows[0];
	//alert(res_data); 
	$('.graph_total_website_visitor').html(res_data);
	
	var total_unique_leads = $('.total_unique_leads').html();
	
	if(total_unique_leads == "--"){
		$('.graph_conversion_rate').html(total_unique_leads);
	}else{
		var graph_conversion_rate = (parseInt(total_unique_leads) * 100) / parseFloat(res_data);
		
		graph_conversion_rate = Number.parseFloat(graph_conversion_rate).toFixed(1);
		$('.graph_conversion_rate').html(graph_conversion_rate+'%');
	}
	
	
  })
  .then(null, function(err) {
      // Log any errors.
      console.log(err);
  });
  


});
</script>
<?php } } ?>

	<link href="https://www.cssscript.com/demo/sticky.css" rel="stylesheet" type="text/css">
<style>


.lightbox-carousel .carousel-control{display:none}
.owl-carousel .owl-item .item img{/*width: 185px;height:103px*/}

/*
.modal {
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1055;
  display: none;
  width: 100%;
  height: 100%;
  overflow-x: hidden;
  overflow-y: auto;
  outline: 0;
}

.modal-dialog {
  position: relative;
  width: auto;
  margin: 0.5rem;
  pointer-events: none;
}

.modal.fade .modal-dialog {
  transition: -webkit-transform 0.3s ease-out;
  transition: transform 0.3s ease-out;
  transition: transform 0.3s ease-out, -webkit-transform 0.3s ease-out;
  -webkit-transform: translate(0, -50px);
  transform: translate(0, -50px);
}

@media (prefers-reduced-motion: reduce) {
  .modal.fade .modal-dialog {
    transition: none;
  }
}

.modal.show .modal-dialog {
  -webkit-transform: none;
  transform: none;
}

.modal.modal-static .modal-dialog {
  -webkit-transform: scale(1.02);
  transform: scale(1.02);
}

.modal-dialog-scrollable {
  height: calc(100% - 1rem);
}

.modal-dialog-scrollable .modal-content {
  max-height: 100%;
  overflow: hidden;
}

.modal-dialog-scrollable .modal-body {
  overflow-y: auto;
}

.modal-dialog-centered {
  display: -ms-flexbox;
  display: flex;
  -ms-flex-align: center;
  align-items: center;
  min-height: calc(100% - 1rem);
}

.modal-content {
  position: relative;
  display: -ms-flexbox;
  display: flex;
  -ms-flex-direction: column;
  flex-direction: column;
  width: 100%;
  pointer-events: auto;
  background-color: #fff;
  background-clip: padding-box;
  border: 1px solid rgba(0, 0, 0, 0.2);
  border-radius: 0.3rem;
  outline: 0;
}

.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1050;
  width: 100vw;
  height: 100vh;
  background-color: #000;
}

.modal-backdrop.fade {
  opacity: 0;
}

.modal-backdrop.show {
  opacity: 0.5;
}
.ratio-16x9 {
    --bs-aspect-ratio: calc(9 / 16 * 100%);
	color: rgba(0, 0, 0, 0);
	background:#000;
}
.ratio-16x9 iframe {
       width: 100%;
        height: 82vh;
}
.ratio {
    position: relative;
    width: 100%;
}
.modal .btn-close, .toast .btn-close {
    background-image: url(data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'><path d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/></svg>);
}

.btn-close:hover {
    color: #fff;
    text-decoration: none;
    opacity: 1;
}
.carousel-item.active .top-50 {
    width: 100%;
    text-align: center;
    margin-top: 25%;
}
.btn-close {
       box-sizing: content-box;
    width: 1em;
    height: 1em;
    padding: 0.25em 0.25em;
    color: #fff;
	display:none;
    background: transparent url(data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e) center/1em auto no-repeat;
    border: 0;
    border-radius: 0.25rem;
    opacity: .4;
    position: absolute;
    right: 10px;
    top: 12px;
}
.carousel-item {
   
    height: 85vh;
}
.modal-header {
  display: -ms-flexbox;
  display: flex;
  -ms-flex-negative: 0;
  flex-shrink: 0;
  -ms-flex-align: center;
  align-items: center;
  -ms-flex-pack: justify;
  justify-content: space-between;
  padding: 1rem 1rem;
  border-bottom: 1px solid #dee2e6;
  border-top-left-radius: calc(0.3rem - 1px);
  border-top-right-radius: calc(0.3rem - 1px);
}

.modal-header .btn-close {
  padding: 0.5rem 0.5rem;
  margin: -0.5rem -0.5rem -0.5rem auto;
}

.modal-title {
  margin-bottom: 0;
  line-height: 1.5;
}

.modal-body {
  position: relative;
  -ms-flex: 1 1 auto;
  flex: 1 1 auto;
  padding: 1rem;
}

.modal-footer {
  display: -ms-flexbox;
  display: flex;
  -ms-flex-wrap: wrap;
  flex-wrap: wrap;
  -ms-flex-negative: 0;
  flex-shrink: 0;
  -ms-flex-align: center;
  align-items: center;
  -ms-flex-pack: end;
  justify-content: flex-end;
  padding: 0.75rem;
  border-top: 1px solid #dee2e6;
  border-bottom-right-radius: calc(0.3rem - 1px);
  border-bottom-left-radius: calc(0.3rem - 1px);
}

.modal-footer > * {
  margin: 0.25rem;
}

@media (min-width: 576px) {
  .modal-dialog {
    max-width: 500px;
    margin: 1.75rem auto;
  }
  .modal-dialog-scrollable {
    height: calc(100% - 3.5rem);
  }
  .modal-dialog-centered {
    min-height: calc(100% - 3.5rem);
  }
  .modal-sm {
    max-width: 300px;
  }
}

@media (min-width: 992px) {
  .modal-lg,
  .modal-xl {
    max-width: 800px;
  }
}

@media (min-width: 1200px) {

  .modal-xl {
    max-width: 1140px;
  }
}

.modal-fullscreen {
  width: 100vw;
  max-width: none;
  height: 100%;
  margin: 0;
}

.modal-fullscreen .modal-content {
  height: 100%;
  border: 0;
  border-radius: 0;
}

.modal-fullscreen .modal-header {
  border-radius: 0;
}

.modal-fullscreen .modal-body {
  overflow-y: auto;
}

.modal-fullscreen .modal-footer {
  border-radius: 0;
}

@media (max-width: 575.98px) {
  .modal-fullscreen-sm-down {
    width: 100vw;
    max-width: none;
    height: 100%;
    margin: 0;
  }
  .modal-fullscreen-sm-down .modal-content {
    height: 100%;
    border: 0;
    border-radius: 0;
  }
  .modal-fullscreen-sm-down .modal-header {
    border-radius: 0;
  }
  .modal-fullscreen-sm-down .modal-body {
    overflow-y: auto;
  }
  .modal-fullscreen-sm-down .modal-footer {
    border-radius: 0;
  }
}

@media (max-width: 767.98px) {
  .modal-fullscreen-md-down {
    width: 100vw;
    max-width: none;
    height: 100%;
    margin: 0;
  }
  .modal-fullscreen-md-down .modal-content {
    height: 100%;
    border: 0;
    border-radius: 0;
  }
  .modal-fullscreen-md-down .modal-header {
    border-radius: 0;
  }
  .modal-fullscreen-md-down .modal-body {
    overflow-y: auto;
  }
  .modal-fullscreen-md-down .modal-footer {
    border-radius: 0;
  }
}

@media (max-width: 991.98px) {
  .modal-fullscreen-lg-down {
    width: 100vw;
    max-width: none;
    height: 100%;
    margin: 0;
  }
  .modal-fullscreen-lg-down .modal-content {
    height: 100%;
    border: 0;
    border-radius: 0;
  }
  .modal-fullscreen-lg-down .modal-header {
    border-radius: 0;
  }
  .modal-fullscreen-lg-down .modal-body {
    overflow-y: auto;
  }
  .modal-fullscreen-lg-down .modal-footer {
    border-radius: 0;
  }
}

@media (max-width: 1199.98px) {
  .modal-fullscreen-xl-down {
    width: 100vw;
    max-width: none;
    height: 100%;
    margin: 0;
  }
  .modal-fullscreen-xl-down .modal-content {
    height: 100%;
    border: 0;
    border-radius: 0;
  }
  .modal-fullscreen-xl-down .modal-header {
    border-radius: 0;
  }
  .modal-fullscreen-xl-down .modal-body {
    overflow-y: auto;
  }
  .modal-fullscreen-xl-down .modal-footer {
    border-radius: 0;
  }
}

@media (max-width: 1399.98px) {
  
  .modal-fullscreen-xxl-down {
    width: 100vw;
    max-width: none;
    height: 100%;
    margin: 0;
  }
  .modal-fullscreen-xxl-down .modal-content {
    height: 100%;
    border: 0;
    border-radius: 0;
  }
  .modal-fullscreen-xxl-down .modal-header {
    border-radius: 0;
  }
  .modal-fullscreen-xxl-down .modal-body {
    overflow-y: auto;
  }
  .modal-fullscreen-xxl-down .modal-footer {
    border-radius: 0;
  }
}*/
</style>
<!--<script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.2.8/bs5-lightbox.min.js"></script>-->

<script src="https://player.vimeo.com/api/player.js"></script>
<!-- Button trigger modal -->

<!-- Modal -->

	
	