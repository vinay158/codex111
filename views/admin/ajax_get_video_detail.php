	<?php //echo '<pre>current_album'; print_r($current_album); die; ?>
					<div class="col-sm-12 col-xl-12 col-lg-12 album_heading_box">
						<div class="col-sm-12 col-xl-12 col-lg-12 float-left album_heading">
						<div class="top_heading_area">
						<?php 
							if(!empty($cat_detail)){
						?>
							<a href="<?php echo base_url().'admin/'.str_replace('_','-',$cat_detail[0]->cat_slug); ?>" class="category_slug"><?php echo trim($cat_detail[0]->cat_name); ?><i class="fa fa-angle-right" aria-hidden="true"></i></a>
						<?php } ?>
						<?php echo !empty($current_album) ? trim($current_album[0]->album) : '' ?><i class="fa fa-angle-right" aria-hidden="true"></i><?php echo !empty($current_video) ? $current_video[0]->desc : '' ?>
						</div>
						<?php $is_watched_album = $this->query_model->isFullMarketingAlbumWatched($current_album[0]->id); ?>
						<div class="top_complete_btn_area complete_watched_btn"  album_id="<?php echo $current_album[0]->id; ?>" marketing_tutorial_cat_id="<?php echo $marketing_tutorial_cat_id; ?>"  media_id="<?php echo $current_video[0]->id; ?>" ><a href="javascript:void(0)"><?php echo ($is_watched_album['total_videos'] > 0 && $is_watched_album['total_videos'] ==  $is_watched_album['watched_videos']) ? 'Watched' : 'Complete'; ?></a></div>
						
						</div>
						
						
					</div>
					
					<?php if(!empty($current_video)){  ?>
					<div class="col-sm-12 col-xl-12 col-lg-12 album_video">
						<div class="video-container">
						<!-- width="100%" height="390"  --->
						<?php if($current_video[0]->video_type == "youtube"){ ?>
						
							<!--<iframe video_type="youtube"  src="https://www.youtube.com/embed/<?php echo $current_video[0]->video_id; ?>?rel=0&amp;controls=0&amp;showinfo=0&amp;autoplay=0" frameborder="0" allowfullscreen  ></iframe> -->
							
							<div id="player"  album_id="<?php echo $current_album[0]->id; ?>" media_id="<?php echo $current_video[0]->id; ?>"  video_type="youtube"></div>
							
							
						<?php }elseif($current_video[0]->video_type == "vimeo"){ ?>
							<!--<iframe  src="https://player.vimeo.com/video/<?php echo $current_video[0]->video_id; ?>?title=0&byline=0&portrait=0" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>-->
							<iframe class="iframe_video" album_id="<?php echo $current_album[0]->id; ?>" media_id="<?php echo $current_video[0]->id; ?>"  video_type="vimeo" src="https://player.vimeo.com/video/<?php echo $current_video[0]->video_id; ?>?title=0&byline=0&portrait=0&loop=0"  frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
						<?php } ?>
						</div>
					</div>
					<?php } ?>
					
					<div class="col-sm-12 col-xl-12 col-lg-12 next_prev_lesson_btn_area" >
						
						<div class="col-sm-4 col-xl-4 col-lg-4 float-left previous">
						<?php if(isset($prev_video) && !empty($prev_video)){ ?>
							<a href="javascript:void(0)" class="previous_lesson_btn" marketing_tutorial_cat_id="<?php echo $marketing_tutorial_cat_id; ?>"  album_id="<?php echo $prev_video[0]->album; ?>" media_id="<?php echo $prev_video[0]->id; ?>"   video_type="<?php echo $prev_video[0]->video_type; ?>" video_id="<?php echo $prev_video[0]->video_id; ?>" ><i class="fa fa-angle-left" aria-hidden="true"></i> Previous</a>
						<?php }else{ ?>
						<a href="javascript:void()">&nbsp;</a>
						<?php }  ?>
						</div>
						<div class="col-sm-4 col-xl-4 col-lg-4 float-left text-center back_to_course">
								<a href="javascript:void(0)" class="back_to_course_btn"  marketing_tutorial_cat_id="<?php echo $main_marketing_tutorial_cat_id; ?>"  album_id="<?php echo $main_album_id; ?>" media_id="<?php echo $main_media_id; ?>"  video_type="<?php echo $main_video_type; ?>" video_id="<?php echo $main_video_id; ?>" >Back to course</a>
						</div>
						<div class="col-sm-4 col-xl-4 col-lg-4 float-right text-right next">
						<?php if(isset($next_video) && !empty($next_video)){  ?>
							<a href="javascript:void(0)" class="next_lesson_btn" marketing_tutorial_cat_id="<?php echo $marketing_tutorial_cat_id; ?>"  album_id="<?php echo $next_video[0]->album; ?>" media_id="<?php echo $next_video[0]->id; ?>"  video_type="<?php echo $next_video[0]->video_type; ?>" video_id="<?php echo $next_video[0]->video_id; ?>" >Next <i class="fa fa-angle-right" aria-hidden="true"></i></a>
						<?php } ?>
						</div>
					</div>
					
  <?php if(!empty($current_video) && $current_video[0]->video_type == "youtube" && $_SERVER['HTTP_HOST'] == "localhost"){ ?>
<script src="https://www.youtube.com/iframe_api"></script>
  <?php } ?>
<script>
  <?php if(!empty($current_video) && $current_video[0]->video_type == "vimeo"){ ?>
    var iframe = document.querySelector('iframe');
	var video_type = iframe.getAttribute("video_type");
	var album_id = iframe.getAttribute("album_id");
	var media_id = iframe.getAttribute("media_id");
	
	if(video_type == "vimeo"){
		
		var player = new Vimeo.Player(iframe);

		player.on('play', function() {
			
			//alert('You have played the video');
			
		});
		
		
		player.on('ended', function(){
			//alert('Video play completed');
			ajax_save_watched_videos(album_id,media_id);
			
			
		});

		/*player.getDuration().then(function(duration) {
			//alert(duration);
			// duration = the duration of the video in seconds
		}).catch(function(error) {
			// an error occurred
		});
		
		player.getCurrentTime().then(function(seconds) {
			// seconds = the current playback position
			alert(seconds);
		}).catch(function(error) {
			// an error occurred
		});*/
		
		player.getVideoTitle().then(function(title) {
			console.log('title:', title);
		});
		
	}
  <?php } ?>
	
	
	
 <?php if(!empty($current_video) && $current_video[0]->video_type == "youtube" && $_SERVER['HTTP_HOST'] != "localhost"){ ?>
      // 2. This code loads the IFrame Player API code asynchronously.
     var tag = document.createElement('script');

      tag.src = "https://www.youtube.com/iframe_api";
      var firstScriptTag = document.getElementsByTagName('script')[0];
	 // console.log('firstScriptTag====>'+firstScriptTag);
      firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
 <?php } ?>
      // 3. This function creates an <iframe> (and YouTube player)
      //    after the API code downloads.
	 <?php if(!empty($current_video) && $current_video[0]->video_type == "youtube"){ ?>
	 
	
      var player;
	//  onYouTubeIframeAPIReady();
      function onYouTubeIframeAPIReady() {
        player = new YT.Player('player', {
          //height: '390',
          //width: '640',
		  
          videoId: '<?php echo $current_video[0]->video_id; ?>',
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
      }
	  
	 

      // 4. The API will call this function when the video player is ready.
      function onPlayerReady(event) {
        //event.target.playVideo();
      }

      // 5. The API calls this function when the player's state changes.
      //    The function indicates that when playing a video (state=1),
      //    the player should play for six seconds and then stop.
      var done = false;
      function onPlayerStateChange(event) {
		  
		if (event.data == YT.PlayerState.ENDED) {
          //setTimeout(stopVideo, 6000);
          done = true;
		  //alert('complete');
			var iframe = document.querySelector('iframe');
			var video_type = iframe.getAttribute("video_type");
			var album_id = iframe.getAttribute("album_id");
			var media_id = iframe.getAttribute("media_id");
			//$('#radio-'+media_id).prop('checked',true);
			ajax_save_watched_videos(album_id,media_id);
        }
      }
	  
	 
  
	 <?php } ?>
	 

	 
	 
	 function ajax_save_watched_videos(album_id,media_id){
		
		$.ajax({
				url: "admin/dashboard/ajax_save_watched_videos",
				type: "post",
				dataType: "json",
				data: {album_id:album_id,media_id:media_id,'action':'save_watched_videos'},
				success:function(data){
					$('#radio-'+media_id).prop('checked',true);
				}
			});
	}

	
    </script>
				
					