<?php $this->load->view("admin/include/header"); ?>
<?php  $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice();   ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>
<style>
.text-heading{text-transform: capitalize !important;font-weight: 500 !important;letter-spacing: .3px !important;margin-bottom: 10px;color: #1c273c !important;font-size: 22px;}
</style>
<div class="az-content-body-left  advanced_page custom_full_page" >
   <div class="az-content-header d-block d-md-flex">
      <div class="az-dashboard-one-title">
         <div>
            <h2 class="az-dashboard-title"><?php echo $title; ?></h2>
         </div>
      </div>
   </div>
   <div class="row row-sm program-cat-page">
      <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
         <div class="card pd-sm-20 edit-form">
            <div class="gen-holder">
               <div class="gen-panel-holder"  style="width: 100% !important;">
                  <div class="gen-panel">
                     <div class="panel-body">
                        <div class="panel-body-holder">
                           <div class="form-holder">
                              <div class="mb-3 main-content-label page_main_heading"><?php echo $title; ?></div>
							  
							  <div class="col-sm-12 col-xl-12 mg-t-20 col-lg-12 site-statics statics_box">
									<div class="col-12">
										<h2 class="text-heading">Deactivated Feature: <?php echo $title; ?></h2>
										<p>
											You are currently not using our Dojo Appointment Scheduler feature, which allows your leads to book themselves for a class as soon as they sign up for a trial offer. 
											You may be currently using a 3rd party software to achieve the same result, for additional costs. However, this feature is included in your Website Dojo subscription at no extra costs. If you would like to have the Dojo Appointment Scheduler activated or have any questions regarding how it functions, please contact the Website Dojo Support Team by email  <a href="mailto:info@websitedojo.com">info@websitedojo.com</a>
										</p>
									</div>
								   <div class="card card-dashboard-twentyfive keyword-bar card-body box_1 ">
									  <div class="row keyword_box_data1">
									  
										 <div class="col-12 custom-keyword-box">					
											<iframe src="https://player.vimeo.com/video/822932391?title=0&byline=0&portrait=0" width="100%" height="<?php echo ($is_mobile_and_tablet == 1) ? 'auto' : 600 ?>" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>   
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
         </div>
      </div>
   </div>
</div>


<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
