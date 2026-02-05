<?php $this->load->view("admin/include/header"); ?>
<?php  $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice();   ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>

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
										<h2 class="az-dashboard-title"><?php echo $title; ?></h2>
										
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
