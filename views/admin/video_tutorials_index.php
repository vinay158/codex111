<?php $this->load->view("admin/include/header"); ?>

<div class="az-content-body-left custom_full_page add_code_page advanced_page video_tutorial_listing_page" >
<?php if(!empty($featured_album)){ ?>
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title">Featured Workshop</h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card  edit-form">
	  
	  
<div class="gen-holder">
	<div class="gen-panel-holder"  style="width: 100% !important;">
		<div class="gen-panel">
			
			<div class="panel-body">
				<div class="panel-body-holder">
				
					<div class="row row-sm featured_album_box">
					<?php $is_watched_album = $this->query_model->isFullMarketingAlbumWatched($featured_album[0]->id); ?>
						<div class="col-sm-6 col-xl-6 col-lg-6 album_img <?php echo ($is_watched_album['total_videos'] > 0  && $is_watched_album['watched_videos'] > 0 ) ? 'watched_video_album' : ''; ?>">
							<div class="image-wrapper">
								<img src="<?php echo !empty($featured_album[0]->cover_img) ?  $dojo_vimeo_domain_url.'upload/class_schedule/thumb/'.$featured_album[0]->cover_img : $dojo_vimeo_domain_url.'images/video_album_cover.jpg'; ?>">
							</div>
							<?php if($is_watched_album['total_videos'] > 0  && $is_watched_album['watched_videos'] > 0 ){ ?>
							  <div class="middle">
								<div class="text">Completed <?php echo $is_watched_album['watched_videos'].'/'.$is_watched_album['total_videos']; ?></div>
							  </div>
							 <?php } ?>
							</div>
						<div class="col-sm-6 col-xl-6 col-lg-6 album_info">
							<h2><?php echo $featured_album[0]->album; ?></h2>
							<p class="album_desc"><?php echo strip_tags($featured_album[0]->desc); ?></p>
							<a href="<?php echo base_url().'admin/'.$link_type.'/'.$featured_album[0]->id; ?>" class="album_read_more_button">
							<?php 
								if($is_watched_album['total_videos'] > 0  && $is_watched_album['watched_videos'] > 0 ){ 
									echo ($is_watched_album['total_videos'] ==  $is_watched_album['watched_videos']) ? 'Completed' : 'Continue';
								}else{
									echo 'Get Started';
								}
							?>
							<span>&#187;</span>
 </a>
							</div>
					</div>
				</div>
		
	</div>


</div>
</div>
</div>
</div>
</div>
</div>
<?php } ?>

<?php if(!empty($albums)){ ?>
<div class="az-content-header d-block d-md-flex ">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title">All Workshops</h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page all_albums">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card  edit-form" style="background: none !important;box-shadow: none !important;">
	  
	  
<div class="gen-holder">
	<div class="gen-panel-holder"  style="width: 100% !important;">
		<div class="gen-panel" style="background: none !important;">
			
			<div class="panel-body">
				<div class="panel-body-holder">
				
					<div class="row row-sm ">
						<?php 
							foreach($albums as $album){ 
								$is_watched_album = $this->query_model->isFullMarketingAlbumWatched($album->id);
								//echo '<pre>is_watched_album'; print_r($is_watched_album); die;
						?>
							<div class="col-sm-4 col-xl-4 col-lg-4 single_album">
								
								<div class=" album_info">
									<div class="<?php echo ($is_watched_album['total_videos'] > 0  && $is_watched_album['watched_videos'] > 0 ) ? 'watched_video_album' : ''; ?>">
									<div class="image-wrapper">
										<img src="<?php echo !empty($album->cover_img) ?  $dojo_vimeo_domain_url.'upload/class_schedule/thumb/'.$album->cover_img : $dojo_vimeo_domain_url.'images/video_album_cover.jpg'; ?>">
									</div>
									<?php if($is_watched_album['total_videos'] > 0  && $is_watched_album['watched_videos'] > 0 ){ ?>
									  <div class="middle">
										<div class="text">Completed <?php echo $is_watched_album['watched_videos'].'/'.$is_watched_album['total_videos']; ?></div>
									  </div>
									 <?php } ?>
									</div>
									<h2><?php echo $album->album; ?></h2>
									<a href="<?php echo base_url().'admin/'.$link_type.'/'.$album->id; ?>" class="album_view_detail_btn">
									<div class="album_read_more_button">
									<?php 
										if($is_watched_album['total_videos'] > 0  && $is_watched_album['watched_videos'] > 0 ){ 
											echo ($is_watched_album['total_videos'] ==  $is_watched_album['watched_videos']) ? 'Completed' : 'Continue';
										}else{
											echo 'Get Started';
										}
									?>
									<?php //echo ($is_watched_album) ? 'Watched' : 'Get Started'; ?>
									</div>
									</a>
								</div>
							</div>
						<?php } ?>
					</div>
					
				</div>
		
	</div>
	

</div>
</div>
</div>
</div>
</div>
</div>
<?php } ?>


<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
