<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<?php $this->load->view('includes/header'); ?>

<?php  $this->load->view('includes/student_header/masthead_new_layout_v1'); ?>

<?php $this->load->view('layouts/new_layout_v1/student_section_mobile_header'); ?>

<!-- blog list -->
<section id="download" class="section student_page_block">
  <div class="container small-container">
    <div class="row">
        <div class="col-md-12 col-xs-12">
            <div class="title-main">
              <h2><span> <?= $page_title; ?></span></h2>
            </div>
        </div> 
		<?php 
			if(!empty($download_category)):
				 foreach($download_category as $category):
				 	$this->db->order_by('pos asc, id desc');
					$this->db->where("published", 1);
				 	$downloads_posts = $this->query_model->getbySpecific('tbldownloads', 'category', $category->cat_id);
					
						if(!empty($downloads_posts)):
		?>
		
        	<div class="col-md-12">
          <h2 class="cat_heading"><?= $category->cat_name?></h2>
          <div class=" text-center row">
		  	<?php foreach($downloads_posts as $downloads_post): ?>
				<div class="col-md-3 col-xs-12 col-sm-6 custom-box">
				  <div class="download-box">
				  <?php if(!empty($downloads_post->photo)){ ?>
				  	<img src="<?php echo base_url().'upload/downloads/'.$downloads_post->photo; ?>">
				  <?php } ?>
				  <h2><?= $downloads_post->name ?></h2>
				  <p><?= $downloads_post->desc ?></p>
				  <p>
				  	<?php if(!empty($downloads_post->files)): ?>
				  		<a target="_blank" href="<?php echo base_url().'upload/downloads/'.$downloads_post->files; ?>"><?php echo $this->query_model->getStaticTextTranslation('download'); ?></a>
						<?php /*?><?php echo base_url().$student_section_slug->slug; ?>/download_file/<?php echo str_replace(' ','_',trim($downloads_post->files)); ?><?php */?>
					<?php endif; ?>
				  </p>
				  </div>
				</div>
			 <?php endforeach; ?>
          </div>
        </div>
			
		<?php 
						endif; 
				endforeach; 
			endif;
		?>
        
    </div><!-- row --> 
    </div>
  </div>
</section>

<?php $this->load->view('includes/footer'); ?> 

