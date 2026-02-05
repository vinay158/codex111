	
					<div class="col-sm-12 col-xl-12 col-lg-12 album_heading_box">
						<div class="col-sm-10 col-xl-10 col-lg-10 float-left album_heading"><?php echo !empty($current_album) ? $current_album[0]->album : '' ?> <i class="fa fa-angle-right" aria-hidden="true"></i> <?php echo !empty($current_video) ? $current_video[0]->desc : '' ?></div>
						<div class="col-sm-2 col-xl-2 col-lg-2 float-left complete_watched_btn"  album_id="<?php echo $current_album[0]->id; ?>" marketing_tutorial_cat_id="<?php echo $marketing_tutorial_cat_id; ?>"  media_id="<?php echo $current_video[0]->id; ?>" ><a href="javascript:void(0)">Complete</a></div>
					</div>
					
					<?php if(!empty($current_video)){  ?>
					<div class="col-sm-12 col-xl-12 col-lg-12 album_video">
						<?php if($current_video[0]->video_type == "youtube"){ ?>
							<iframe src="https://www.youtube.com/embed/<?php echo $current_video[0]->video_id; ?>?rel=0&amp;controls=0&amp;showinfo=0&amp;autoplay=0" frameborder="0" allowfullscreen  width="100%" height="390" ></iframe>
						<?php }elseif($current_video[0]->video_type == "vimeo"){ ?>
							<iframe  src="https://player.vimeo.com/video/<?php echo $current_video[0]->video_id; ?>?title=0&byline=0&portrait=0" width="100%" height="390" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>
						<?php } ?>
					</div>
					<?php } ?>
					
					<div class="col-sm-12 col-xl-12 col-lg-12 next_prev_lesson_btn_area">
						
						<div class="col-sm-4 col-xl-4 col-lg-4 float-left previous">
						<?php if(isset($prev_video) && !empty($prev_video)){ ?>
							<a href="javascript:void(0)" class="previous_lesson_btn" marketing_tutorial_cat_id="<?php echo $marketing_tutorial_cat_id; ?>"  album_id="<?php echo $prev_video[0]->album; ?>" media_id="<?php echo $prev_video[0]->id; ?>" ><i class="fa fa-angle-left" aria-hidden="true"></i> Previous Lesson</a>
						<?php }else{ ?>
						<a href="javascript:void()">&nbsp;</a>
						<?php }  ?>
						</div>
						<div class="col-sm-4 col-xl-4 col-lg-4 float-left text-center back_to_course">
								<a href="javascript:void(0)" class="back_to_course_btn"  marketing_tutorial_cat_id="<?php echo $main_marketing_tutorial_cat_id; ?>"  album_id="<?php echo $main_album_id; ?>" media_id="<?php echo $main_media_id; ?>" >Back to course</a>
						</div>
						<div class="col-sm-4 col-xl-4 col-lg-4 float-right text-right next">
						<?php if(isset($next_video) && !empty($next_video)){ ?>
							<a href="javascript:void(0)" class="next_lesson_btn" marketing_tutorial_cat_id="<?php echo $marketing_tutorial_cat_id; ?>"  album_id="<?php echo $next_video[0]->album; ?>" media_id="<?php echo $next_video[0]->id; ?>">Next Lesson <i class="fa fa-angle-right" aria-hidden="true"></i></a>
						<?php } ?>
						</div>
					</div>
					
					