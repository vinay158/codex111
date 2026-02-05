
<?php $this->load->view('includes/header'); ?>
<?php  $this->load->view('includes/header/masthead'); ?>
<style>
.gallery_layout_thumbnial .gallery_box_section{padding-top:100px;padding-bottom:100px}
.gallery_layout_thumbnial .gallery_box_section .box{padding-top:7px;padding-bottom:7px;padding-left: 7px;padding-right: 7px;overflow: hidden;}
.gallery_layout_thumbnial .gallery_box_section .box .single_image{}
.gallery_layout_thumbnial .gallery_box_section .box .single_image{display: inline-block;width: 100%;/*border: solid 1px rgba(0, 0, 0, 0.06);padding: 5px;*/box-shadow: 3px 3px 3px rgba(0, 0, 0, 0.16);border-radius: 5px;transition: all .25s ease-in-out;}
.gallery_layout_thumbnial .gallery_box_section .box:hover {/*transform: scale(1.05);*/}


</style>
<link rel="stylesheet" type="text/css" href="lightbox/jquery.fancybox.css?v=2.1.5" media="screen" />
<script type="text/javascript" src="lightbox/jquery.fancybox.js?v=2.1.5"></script>
<script type="text/javascript">
		$(document).ready(function() {
			

			$('.fancybox').fancybox();

			$('.fancybox').fancybox({
			  padding: 0,
			  helpers: {
				overlay: {
				  locked: false
				}
			  }
			});
		});
	</script>
	
<div class="trial-form about-trial-form about-alt-bg gallery_layout_thumbnial"> 
  <div class="container">
    <div class="row">
		
      <div class="col-md-12 text-center">
         <h2 class="white-text-heading "><?php echo $photo_gallery[0]->title; ?>
		</h2>
      </div>
    </div>
   
  </div>
</div>


<div class="main clearfix gallery_layout_thumbnial" >
	
	 <div class="container">
		<div class="row custom-row">
		  <div class="col-md-12	 col-xs-12 col-sm-12 gallery_box_section">
				<?php 
					if(!empty($images)){ 
						foreach($images as $image){
							
							$img_url = base_url().'upload/photo_galleries/thumb/'.$image->image;
							$full_img_url = base_url().'upload/photo_galleries/'.$image->image;
							
				?>
					<div class="col-md-3 col-xs-12 col-sm-3 box nopadding">
						<div class="single_image">
							   <a href="<?php echo $full_img_url; ?>" class="fancybox" data-fancybox-group="group" >
									<img src="<?php echo $img_url; ?>"  class="img-responsive">
								</a>
						</div>
					</div>
				<?php 
						}
					}
				?>
		  </div>
		  
		</div>
	  </div> 
	
	<!-- END .main_content -->
</div>

<div style="clear:both"></div>
<!-- .main .container -->

<?php $this->load->view('includes/footer'); ?>
