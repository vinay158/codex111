<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<?php $this->load->view('includes/header'); ?>

<?php  $this->load->view('includes/student_header/masthead_new_layout_v1'); ?>
<script>
	$(document).ready(function(){
		$('.blogToggle').click(function(){
			
			$('.fa').removeClass('fa-caret-down newdownarrow');
			$('.fa').addClass('fa-caret-right');
			
			if($(this).attr('aria-expanded') == 'false'){
				$(this).children('.fa').removeClass('fa-caret-right');
				$(this).children('.fa').addClass('fa-caret-down newdownarrow');
			}else{
				$(this).children('.fa').removeClass('fa-caret-down newdownarrow');
				$(this).children('.fa').addClass('fa-caret-right');
			}
		});
	});
</script>

<?php $this->load->view('layouts/new_layout_v1/student_section_mobile_header'); ?>

<!-- blog list -->
<section id="postwrap" class="bloglist student_page_block">
  <div class="container small-container">
    <div class="row custom-row">
      <div class="col-md-8 col-xs-12">
	  	<?php if(!empty($news_detail)): ?>
     	   <div class="post-list-container">
          <div class="post">
		  	
            <h2><?php  $this->query_model->getDescReplace(  $news_detail[0]->title); ?></h2>
            <p class="date-posted"> <?php echo $this->query_model->getStaticTextTranslation('posted'); ?>: <?php echo date('M d, Y', strtotime($news_detail[0]->timestamp)); ?></p>
			<?php if(!empty($news_detail[0]->image)): ?>
				<div class="post-image">
				  <img src="<?php echo base_url().$news_detail[0]->image ?>" class="img-responsive">
				</div>
			<?php endif; ?>
            <p><?php  $this->query_model->getDescReplace(  $news_detail[0]->content); ?></p>
          </div>
         
          <hr>
        </div>
		<?php endif; ?>
        <div class="clearfix"></div>
        <div class="button-post clearfix">
         <?php if(!empty($previos_news[0]->id)): ?> <a href="<?php echo $student_section_slug->slug.'/news_detail/'.$previos_news[0]->slug ?>" class="prev-post"><i class="fa fa-angle-double-left"></i> <?php echo $this->query_model->getStaticTextTranslation('older_news'); ?> </a><?php endif; ?>
          <?php if(!empty($next_news[0]->id)): ?><a href="<?php echo $student_section_slug->slug.'/news_detail/'.$next_news[0]->slug ?>" class="next-post"><?php echo $this->query_model->getStaticTextTranslation('newer_news'); ?> <i class="fa fa-angle-double-right"></i></a><?php endif; ?>
        </div>
      </div>
      <div class="col-md-4  col-xs-12">
	  <?php if(!empty($recents_news)): ?>
     	 <div class="recent-post">
			<h3><?php echo $this->query_model->getStaticTextTranslation('recent_posts'); ?></h3>
			<ul class="post-list">
			 <?php foreach($recents_news as $news): ?>
			  <li><a href="<?php echo $student_section_slug->slug.'/news_detail/'.$news->slug; ?>"><?php $this->query_model->getDescReplace($news->title); ?></a></li>
			 <?php endforeach; ?>
			</ul>
     	 </div>
	  <?php endif; ?>
      <div class="archive">
        <h3><?php echo $this->query_model->getStaticTextTranslation('archive'); ?></h3>
        <div id="accordion" role="tablist" aria-multiselectable="true">
		<?php 
			$j = 0;
			for ($i = 0; $i <= 12; $i++) {
					$months = date("M Y", strtotime( date( 'Y-m-01' )." -$i months"));
					
					$months_list = date("Y-m", strtotime( date( 'Y-m-01' )." -$i months"));
					$getNews = $this->query_model->getThisMonthNews($months_list);
					if(!empty($getNews)){
						$j++;
					
					
		?>
			<div class="panel panel-default">
					<div class="panel-heading" role="tab" id="headingTwo<?= $j ?>">
					  <p class="panel-title">
						<a class="collapsed blogToggle" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo<?= $j ?>" aria-expanded="false" aria-controls="collapseTwo<?= $i ?>">
						  <i class="fa fa-caret-right"></i><?php echo $months; ?>
						</a>
					  </p>
					</div>
					<div id="collapseTwo<?= $j ?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo<?= $j ?>">
					  <ul class="archive-list">
					 <?php foreach($getNews as $getArchiveNews): ?>
               		<li class="archive_news_list"><a href="<?php echo $student_section_slug->slug.'/news_detail/'.$getArchiveNews->slug ?>"><?php  $this->query_model->getDescReplace( $getArchiveNews->title); ?> </a></li>
			   <?php endforeach; ?>
					 </ul>
					</div>
				  </div>
			<?php } } ?>  
		
        </div>
      </div>
      </div>
 
 
    </div>
  </div>
</section>

<?php $this->load->view('includes/footer'); ?> 

