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
										<h2 class="text-heading"><?php echo $title; ?></h2>
									</div>
								   <div class="card card-dashboard-twentyfive keyword-bar card-body box_1 " style="padding:0px">
									  <div class="row keyword_box_data1">
									  
										 <div class="col-12 custom-keyword-box">					
											<iframe src="https://aigpt3422.whitelabelgpt3.com/?company=1688729144495x169644579571251780" width="100%" height="<?php echo ($is_mobile_and_tablet == 1) ? 'auto' : 600 ?>" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>   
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
