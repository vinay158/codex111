<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<?php $this->load->view('includes/header'); ?>

<?php  $this->load->view('includes/student_header/masthead_new_layout_v1'); ?>


<?php $this->load->view('layouts/new_layout_v1/student_section_mobile_header'); ?>

<!-- blog list -->
<section id="referrals" class="section student_page_block">
  <div class="container small-container">
    <div class="row">
        <div class="col-md-12 col-xs-12">
            <div class="title-main">
              <h2><span><?= $page_title ?></span></h2>
            </div>
        </div> 
        <div class="col-md-10 block col-md-push-1">
          <div class="referral-list">
            <!--<p class="btn-print"><a onclick="window.print();">Print Coupon</a></p>-->
          <?php 
		  		if(!empty($referral_rewards)):
		  			foreach($referral_rewards as $referral_reward):
						if($referral_reward->expire >= date('Y-m-d')):
					
		  ?> 
            <div class="referral-detail clearfix">
              <?php if(!empty($referral_reward->photo)){ ?>
				<div class="img_box">
			 	 <img src="<?php echo base_url().$referral_reward->photo; ?>">
				</div>
			  <?php } ?>
			  <div class="content">
				  <h2><?php  $this->query_model->getDescReplace( $referral_reward->name); ?></h2>
				  <p><?php  $this->query_model->getDescReplace( $referral_reward->desc); ?></p>
				  <div class="expire-date">
					<p><b><?php echo $this->query_model->getStaticTextTranslation('expires'); ?>:</b> <?php echo date('m/d/y', strtotime($referral_reward->expire)); ?></p>
				  </div>
              </div>
            </div>  
         <?php endif; endforeach; endif; ?>
		 
		  <?php /*?>
		  <?php 
		  		if(!empty($referral_rewards)):
		  			foreach($referral_rewards as $referral_reward):
						if($referral_reward->expire < date('Y-m-d')):
					
		  ?> 
            <div class="referral-detail clearfix">
              <?php if(!empty($referral_reward->photo)){ ?>
			 	 <img src="<?php echo base_url().$referral_reward->photo; ?>">
			  <?php } ?>
              <h2><?php  $this->query_model->getDescReplace( $referral_reward->name); ?></h2>
              <p><?php  $this->query_model->getDescReplace( $referral_reward->desc); ?></p>
              <div class="expire-date">
                <p><b><?php echo $this->query_model->getStaticTextTranslation('expires'); ?>:</b> <?php echo date('m/d/y', strtotime($referral_reward->expire)); ?></p>
              </div>
            </div>  
         <?php endif; endforeach; endif; ?>    <?php */?>
           
          </div>
        </div>
    </div><!-- row --> 
    </div>
  </div>
</section>
<!-- blog list ends here -->

<?php $this->load->view('includes/footer'); ?> 

