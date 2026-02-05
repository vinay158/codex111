<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<?php $this->load->view('includes/header'); ?>
<?php  $this->load->view('includes/header/masthead'); ?>
<style>
.gallery_layout_masonry .gallery_box_section{padding-top:100px;padding-bottom:100px}
 
.gallery_layout_masonry  .grid-container {columns: 4 250px;column-gap: 1.5rem;width: 90%;margin: 0 auto;}

.gallery_layout_masonry .grid-container div {margin: 0 1.5rem 1.5rem 0;display: inline-block;width: 100%;/*border: solid 1px rgba(0, 0, 0, 0.06);padding: 5px;*/ box-shadow: 3px 3px 3px rgba(0,0,0,0.16);border-radius: 5px;transition: all .25s ease-in-out;
    &:hover img {
      filter: grayscale(0);
    }
    &:hover {
      border-color: coral;
    }
    img {
      width: 100%;
      border-radius: 5px;
      transition: all .25s ease-in-out;
    }
    
  }
}
.gallery_layout_masonry .grid-container div:hover {/*transform: scale(1.05);*/}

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
	
<div class="trial-form about-trial-form about-alt-bg">
  <div class="container">
    <div class="row">
		
      <div class="col-md-12 text-center">
         <h2><?php echo $photo_gallery[0]->title; ?>
		</h2>
      </div>
    </div>
   
  </div>
</div>


<div class="main clearfix gallery_layout_masonry" >
	
	 <!--<div class="container">
		<div class="row">
		  <div class="col-md-12	 col-xs-12 col-sm-6 gallery_box_section">
		  
			
			
		  </div>
		  
		</div>
	  </div>  -->
	<div class="grid-container gallery_box_section">
		<?php 
			if(!empty($images)){ 
				foreach($images as $image){
					
					$img_url = base_url().'upload/photo_galleries/thumb/'.$image->image;
					$full_img_url = base_url().'upload/photo_galleries/'.$image->image;
					
		?>
		  <div>
			<figure style="margin-bottom:0px !important"><a data-fancybox-group="group" href="<?php echo $full_img_url; ?>" class="fancybox"><img src="<?php echo $full_img_url; ?>" alt=""></a></figure>
		  </div>
		<?php 
				}
			}
		?>
	</div>
	<!-- END .main_content -->
</div>

<div style="clear:both"></div>
<!-- .main .container -->

<?php $this->load->view('includes/footer'); ?>
