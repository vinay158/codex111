	
					
					
					<?php if(!empty($current_video)){  ?>
					<div class="col-sm-12 col-xl-12 col-lg-12 album_video">
						<div class="video-container">
						<!-- width="100%" height="390"  --->
						<?php if($current_video[0]->video_type == "youtube"){ ?>
						
							<!--<iframe video_type="youtube"  src="https://www.youtube.com/embed/<?php echo $current_video[0]->video_id; ?>?rel=0&amp;controls=0&amp;showinfo=0&amp;autoplay=0" frameborder="0" allowfullscreen  ></iframe> -->
							
							<div id="player"  album_id="<?php echo $current_video[0]->album; ?>" media_id="<?php echo $current_video[0]->id; ?>"  video_type="youtube"></div>
							
							
						<?php }elseif($current_video[0]->video_type == "vimeo"){ ?>
							<!--<iframe  src="https://player.vimeo.com/video/<?php echo $current_video[0]->video_id; ?>?title=0&byline=0&portrait=0" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>-->
							<iframe class="iframe_video" album_id="<?php echo $current_video[0]->album; ?>" media_id="<?php echo $current_video[0]->id; ?>"  video_type="vimeo" src="https://player.vimeo.com/video/<?php echo $current_video[0]->video_id; ?>?title=0&byline=0&portrait=0&loop=0"  frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
						<?php } ?>
						</div>
					</div>
					<?php } ?>
					
					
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
			
		//	alert('You have played the video');
			
		});
		
		
		player.on('ended', function(){
			
			ajax_save_watched_videos(album_id,media_id);
			
			//alert('Video play completed');
		});

		/*player.getDuration().then(function(duration) {
			alert(duration);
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
		 // alert('complete');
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
					$('.img_'+album_id+'_'+media_id).addClass('watched_video_album');
					$('.text_'+album_id+'_'+media_id).show();
				}
			});
	}

	
    </script>
	

				
					