<?php $this->load->view("admin/include/header"); ?>
<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>

<!---------- end head contents ---------------->
<!--<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>--->
<!---------------wysiwyg editor script ------------>

 <div class="az-content-body-left  advanced_page custom_full_page twilio_sms_chat_page video_tutorial_detail_page" >

       <div class="row row-sm">
		
		<?php if($is_mobile_and_tablet == 1  || $is_tablet_device == 1){ ?>
			<div class="go_back_sidebar_box"> <a href="javascript:void(0)" class="go_back_to_tab_btn">Back To Tabs</a></div>
		<?php  }?>
		
          <div class="col-sm-12 col-xl-12"  >
			<div class="card pd-sm-20 chat-page">
				<div class="container">
	  
	  
        
    <div class="az-content az-content-app pd-b-0">
      <div class="container">
	  
	  
        <div class="az-content-body az-content-body-chat right_sidebar_box">
		 
			 <div id="azChatBody1" class="az-chat-body">
				<div class="content-inner ">
					<?php if(isset($main_album->album) && !empty($main_album->album) && $main_album->album->type == "course"){ ?>
					<div class="marketing_course_heading"><h1><?php echo $main_album->album->album; ?></h1></div>
					<?php } ?>
					<div class="ajax_leasson_area">
						<div class="upload_img_pre_loader" style="display:none"><img src="<?=base_url();?>assets_admin/img/pre_loader.gif"></div>
					</div>
				
				<?php if(!empty($resources)){ ?>
				<div class="col-sm-12 col-xl-12 col-lg-12 resources_box">
					<h4>Resources</h4>
					<ul>
						<?php foreach($resources as $resource){ ?>
							<li><a href="<?php echo base_url().'admin/'.$link_type.'/'.$resource->id; ?>" class="other_album_resource"><?php echo $resource->album; ?></a></li>
						<?php } ?>
					</ul>
				</div>
				<?php } ?>
				
				<div class="col-sm-12 col-xl-12 col-lg-12 hide_sidebar_box">
						<span class="text">Hide Sidebar</span>
								<label class="switch">
									  <input type="checkbox" class="hide_sidebar_checkbox">
									  <span class="slider round"></span>
									</label>
					
					</div>
					
					
					
				 </div>
			 </div>
			 
		
        </div><!-- az-content-body -->
		
		
        <div class="az-content-left az-content-left-chat left_sidebar_box">
		
			<div id="azChatList" class="az-chat-list">
				
				<?php 
				/*$main_album_id = 0;
				$main_media_id = 0;
				
					if(isset($main_album['videos']) && !empty($main_album['videos'])){
						$n = 1;
						$main_album_id = $main_album['album']->id;
						foreach($main_album['videos'] as $video){
							
							$this->db->where('album_id',$main_album['album']->id);
							$this->db->where('media_id',$video->id);
							$is_watched_video = $this->query_model->getBySpecific('tbl_marketing_video_watched','user_id',$this->session->userdata('userid'));
							$is_checked = "";
							$is_selected = "";
							if($n == 1){
								$is_checked = "checked=checked";
								$is_selected = "selected";
								$main_media_id = $video->id;
							}elseif(!empty($is_watched_video)){
								$is_checked = "checked=checked";
							}
							
				?>
					<div class="media album_media_<?php echo $video->id; ?> <?php echo $is_selected; ?>">
					 <div class="media-body video_info">
						<div class=" checkbox_area">
							<input  album_id="<?php echo $main_album['album']->id; ?>" marketing_tutorial_cat_id="<?php echo $marketing_tutorial_cat_id; ?>"  media_id="<?php echo $video->id; ?>" name="radio-<?php echo $video->id; ?>"  id="radio-<?php echo $video->id; ?>" class="video-radio-custom main_album_checkbox media_video_checkbox" name="radio-group" type="radio" <?php echo $is_checked; ?>>
							<label for="radio-<?php echo $video->id; ?>" class="video-radio-custom-label"></label>
						</div>
						<div class=" video_name_area" ><?php echo $video->desc; ?></div>
						
					  </div><!-- media-body -->
					</div>
				<?php $n++; } }*/ ?>
				
				<?php 
				
				$main_album_id = 0;
				$main_media_id = 0;
				$main_video_type = "";
				$main_video_id = "";
					if(isset($other_album) && !empty($other_album)){ 
						foreach($other_album as $album){
							
							if(isset($album->videos) && !empty($album->videos)){
								$i = 1;
								foreach($album->videos as $video){ 
									
									$this->db->where('album_id',$album->album->id);
									$this->db->where('media_id',$video->id);
									$is_watched_video = $this->query_model->getBySpecific('tbl_marketing_video_watched','user_id',$this->session->userdata('userid'));
									$is_checked = "";
									if($i == 1 && $album->is_main_album == 1){
										//$is_checked = "checked=checked";
										$is_selected = "selected";
										$main_media_id = $video->id;
										$main_album_id = $album->album->id;
										$main_video_type = $video->video_type;
										$main_video_id = $video->video_id;
									}
									
									if(!empty($is_watched_video)){
										$is_checked = "checked=checked";
									}
				?>
				<?php if($i == 1){ ?>
					<div class="media " id="">
					 <div class="media-body video_info">
						<?php echo ($i == 1) ? '<p class="album_name">'.$album->album->album.'</p>' : ''; ?>
						
					  </div><!-- media-body -->
					</div>
				<?php } ?>
					<div class="media <?php echo ($album->is_main_album == 1) ? 'first_loading_video' : ''; ?> album_media_<?php echo $video->id; ?>" id="<?php echo ($i == 1) ? 'album_box_'.$album->album->id : ''; ?>"  album_id="<?php echo $album->album->id; ?>" media_id="<?php echo $video->id; ?>" marketing_tutorial_cat_id="<?php echo $marketing_tutorial_cat_id; ?>" >
					 <div class="media-body video_info">
						<?php //echo ($i == 1) ? '<p class="album_name">'.$album['album']->album.'</p>' : ''; ?>
						
						<div class=" checkbox_area">
							<input  album_id="<?php echo $album->album->id; ?>" media_id="<?php echo $video->id; ?>" marketing_tutorial_cat_id="<?php echo $marketing_tutorial_cat_id; ?>" video_type="<?php echo $video->video_type; ?>" video_id="<?php echo $video->video_id; ?>"  name="radio-<?php echo $video->id; ?>"   id="radio-<?php echo $video->id; ?>" class="video-radio-custom <?php echo ($album->is_main_album == 1) ? 'main_album_checkbox' : ''; ?> media_video_checkbox" name="radio-group" type="radio"  <?php echo $is_checked; ?>>
							<label for="radio-<?php echo $video->id; ?>" class="video-radio-custom-label"></label>
						</div>
						<div class=" video_name_area"  album_id="<?php echo $album->album->id; ?>" media_id="<?php echo $video->id; ?>" marketing_tutorial_cat_id="<?php echo $marketing_tutorial_cat_id; ?>"  video_type="<?php echo $video->video_type; ?>" video_id="<?php echo $video->video_id; ?>" ><?php echo $video->desc; ?></div>
						
					  </div><!-- media-body -->
					</div>
					<?php $i++; } } } }  ?>
					
					
					<input type="hidden" id="main_album_id" value="<?php echo $main_album_id; ?>">
					<input type="hidden" id="main_media_id" value="<?php echo $main_media_id; ?>">
					<input type="hidden" id="main_video_type" value="<?php echo $main_video_type; ?>">
					<input type="hidden" id="main_video_id" value="<?php echo $main_video_id; ?>">
					<input type="hidden" id="main_marketing_tutorial_cat_id" value="<?php echo $marketing_tutorial_cat_id; ?>">
		  
			</div>

        </div><!-- az-content-left -->
		
      </div>
    </div><!-- az-content -->
</div>
				
			</div>
			
      	
			
     </div><!-- az-content-body -->
    
    </div><!-- az-content -->
</div>


<!------------ recent items ----------------->
<?php $right_side_redirect_url = $this->session->userdata('right_side_redirect_url'); ?>

<?php $this->load->view("admin/include/footer");?>
<script src="<?=base_url();?>assets_admin/lib/lightslider/js/lightslider.min.js"></script>

<script>
$(window).load(function(){
	//$.each($('.main_album_checkbox'),function(){
	$.each($('.first_loading_video'),function(i){
		$('.upload_img_pre_loader').show();
		//if($(this).is(":checked")){
			if(i == 0){
				var album_id = $(this).attr('album_id');
				var media_id = $(this).attr('media_id');
				var marketing_tutorial_cat_id = $(this).attr('marketing_tutorial_cat_id');
				
				var main_album_id = $('#main_album_id').val();
				var main_media_id = $('#main_media_id').val();
				var main_video_type = $('#main_video_type').val();
				var main_video_id = $('#main_video_id').val();
				var main_marketing_tutorial_cat_id = $('#main_marketing_tutorial_cat_id').val();
				$('.media').removeClass('selected');
				
				$.ajax({
						url: "admin/dashboard/ajax_get_video_detail",
						type: "post",
						dataType: "html",
						data: {album_id:album_id,media_id:media_id,marketing_tutorial_cat_id:marketing_tutorial_cat_id,main_album_id:main_album_id,main_media_id:main_media_id,main_marketing_tutorial_cat_id: main_marketing_tutorial_cat_id, main_video_type:main_video_type,main_video_id:main_video_id,'action':'get_detail'},
						success:function(data){
							$('.upload_img_pre_loader').hide();
							$('.ajax_leasson_area').html(data);
							$('.album_media_'+media_id).addClass('selected');
							
						}
					});
				return false;
			}
		//}
	})
	
	

	/*var main_album_id = $('#main_album_id').val();
	var main_url = $(location).attr('href');
	var current_album = "#album_box_"+main_album_id;
	if(main_url.indexOf(current_album) != -1){
		
	}else{
		window.location.href = "<?php echo base_url(); ?>admin/video-tutorials/"+main_album_id+"#album_box_"+main_album_id;
	}*/
	

})
	$(document).ready(function(){
		$('body').on('click','.video_name_area',function(){
			//$(this).parent().parent('.media').find('.video-radio-custom').trigger('click');
		})
		
		$('body').on('click','.album_name',function(){
			//$(this).parent().parent('.media').find('.video-radio-custom').trigger('click');
		});
		
		//.media_video_checkbox
		$('body').on('click','.video_name_area,.media_video_checkbox,.previous_lesson_btn,.next_lesson_btn,.back_to_course_btn', function(){
			
			var video_type = $(this).attr('video_type');
			var video_id = $(this).attr('video_id');
			
			var album_id = $(this).attr('album_id');
			var request_type = $(this).attr('type');
			var action_type = "";
			if(typeof request_type !== "undefined"){
				action_type = "checkbox";
			}
			
			var media_id = $(this).attr('media_id');
			var marketing_tutorial_cat_id = $(this).attr('marketing_tutorial_cat_id');
			var main_album_id = $('#main_album_id').val();
			var main_media_id = $('#main_media_id').val();
			var main_video_type = $('#main_video_type').val();
			var main_video_id = $('#main_video_id').val();
			var main_marketing_tutorial_cat_id = $('#main_marketing_tutorial_cat_id').val();
			$('.upload_img_pre_loader').show();
			$('.media').removeClass('selected');
			$.ajax({
					url: "admin/dashboard/ajax_get_video_detail",
					type: "post",
					dataType: "html",
					async: true,
					data: {album_id:album_id,media_id:media_id,marketing_tutorial_cat_id:marketing_tutorial_cat_id,main_album_id:main_album_id,main_media_id:main_media_id,main_marketing_tutorial_cat_id: main_marketing_tutorial_cat_id,main_video_type:main_video_type,main_video_id:main_video_id,action_type:action_type,'action':'get_detail'},
					success:function(data){
						$('.upload_img_pre_loader').hide();
						//$('#radio-'+media_id).prop('checked',true);
						$('.album_media_'+media_id).addClass('selected');
						$('.ajax_leasson_area').html(data);
						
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
							  },2000);
						}
						
					}
				});
			//alert('sadfdsaf');
		})
		
		$('body').on('click','.complete_watched_btn', function(){
			var album_id = $(this).attr('album_id');
			var media_id = $(this).attr('media_id');
			var marketing_tutorial_cat_id = $(this).attr('marketing_tutorial_cat_id');
			$(this).find('a').html('Watched');
			$.ajax({
					url: "admin/dashboard/ajax_watched_album_videos",
					type: "post",
					dataType: "json",
					async: true,
					data: {album_id:album_id,media_id:media_id,marketing_tutorial_cat_id:marketing_tutorial_cat_id,'action':'update_viewed_video'},
					success:function(data){
						if(data.res == 1){
							$.each(data.media_ids, function(i, media_id) {
								$('#radio-'+media_id).prop('checked',true);
							});
						}
					}
				});
			//alert('sadfdsaf');
		})
		
		$('body').on('click','.hide_sidebar_checkbox',function(){
			if($(this).is(":checked")){
				$('.left_sidebar_box').hide();
			}else{
				$('.left_sidebar_box').show();
			}
		})
		
	})
</script>
<script>

      $(function(){

        'use strict'


$('#chatActiveContacts').lightSlider({
          autoWidth: true,
          controls: false,
          pager: false,
          slideMargin: 12
        });

        if(window.matchMedia('(min-width: 768px)').matches) {
          new PerfectScrollbar('#azChatList', {
            suppressScrollX: true
          });

         /* const azChatBody = new PerfectScrollbar('#azChatBody', {
            suppressScrollX: true
          });

          $('#azChatBody').scrollTop($('#azChatBody').prop('scrollHeight'));*/
        }


        $('.az-chat-list .media').on('click touch', function() {
			
		  
          $(this).addClass('selected').removeClass('new');
          $(this).siblings().removeClass('selected');

          if(window.matchMedia('(max-width: 991px)').matches) {
			  
			$('.go_back_sidebar_box').show();
			$('.left_sidebar_box').hide();
			$('.right_sidebar_box').show();
            $('body').addClass('az-content-body-show');
			
            $('html body').scrollTop($('html body').prop('scrollHeight'));
          }
		  
        });

       // $('[data-toggle="tooltip"]').tooltip();

        $('#azChatBodyHide').on('click touch', function(e){
          e.preventDefault();
          $('body').removeClass('az-content-body-show');
		  
        })

        
		
	$(window).load(function(){
		$('.go_back_sidebar_box').hide();
		
		<?php if(($is_mobile_and_tablet == 1 || $is_tablet_device == 1) && !empty($right_side_redirect_url)){ ?>
			$('.left_sidebar_box').hide();
			$('.right_sidebar_box').show();
			$('.go_back_sidebar_box').show();
		<?php } ?>
	})
	$(document).ready(function(){
		$('body').on('click','.go_back_to_tab_btn',function(){
			
			$('.left_sidebar_box').show();
			$('.right_sidebar_box').hide();
			$('.go_back_sidebar_box').hide();
			
			$.ajax({

						url : 'admin/dashboard/ajax_click_rightside_tab',
						type : 'POST',
						data :{session_type : "delete_session",action: 'create_session_left_side_tab'},
						success:function(data){
							
							//setTimeout("window.location.href='"+view_url+"'",1000);
							
						}

				});
		})
		
		
	})

      });
	  
	  
 

    </script>
	
<!--<iframe src="https://player.vimeo.com/video/47709885" width="640" height="360" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>-->

<script src="https://player.vimeo.com/api/player.js"></script>



