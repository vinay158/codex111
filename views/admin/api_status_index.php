<?php $this->load->view("admin/include/header"); ?>
<?php  $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice();   ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>

<style>
.text-heading{text-transform: capitalize !important;font-weight: 500 !important;letter-spacing: .3px !important;margin-bottom: 10px;color: #1c273c !important;font-size: 22px;text-align: center;}
.api_type_block .api_result{float:right}
.api_type_block .api_result .api_status_btn {padding: 4px 20px;border-radius: 5px;color: #fff;font-size: 13px;text-transform: uppercase;cursor: auto;}
.api_type_block .api_result .api_status_btn.api_active{background:#61CA21;padding: 4px 23px;}
.api_type_block .api_result .api_status_btn.api_inactive{background:#ee2f36}
.api_type_block {padding-top: 30px;}
.features_tab_block .tab .api_title {text-transform: capitalize;}
.dojo_ai_page .features_tab_block .tabs .tab{cursor: auto;}
.dojo_ai_page .features_tab_block .tabs .tab .location_name{margin-bottom: 0px;margin-top: 10px;}
.dojo_ai_page .features_tab_block .tabs .tab .empty_field_text{margin-left: 15px;margin-top: 10px;color: #ee2f36;font-size: 16px;}
.dojo_ai_page .features_tab_block .tabs .tab .location_name div{display: inline-block;border: 1px solid #ee2f36;margin-left: 10px;padding: 3px 15px;margin-bottom: 6px;font-size: 13px;font-weight: normal;border-radius: 15px;background: #ee2f36;color: #fff;}
.dojo_ai_page .features_tab_block .tabs .tab .location_name a{color: #fff;}
</style>
<div class="az-content-body-left  advanced_page custom_full_page dojo_ai_page api_status_page" >
   <div class="az-content-header d-block d-md-flex">
      <div class="az-dashboard-one-title">
         <div>
            <h2 class="az-dashboard-title"><?php echo $title; ?></h2>
         </div>
      </div>
   </div>
   <div class="row row-sm program-cat-page">
      <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
         <div class="card pd-sm-20 edit-form bg_light_gray">
            <div class="gen-holder">
               <div class="gen-panel-holder"  style="width: 100% !important;">
                  <div class="gen-panel bg_light_gray">
                     <div class="panel-body">
                        <div class="panel-body-holder">
                           <div class="form-holder">
                              <div class="mb-3 main-content-label page_main_heading"><?php echo $title; ?></div>
							 
							  <div class="col-sm-12 col-xl-12 mg-t-20 col-lg-12 site-statics statics_box">
									
								   <div class="row">
										<?php 
											if(!empty($api_types) && !empty($api_section_groups)){ 
										
												foreach($api_section_groups as $api_section_group){ 
										?>
										
												<div class="col-sm-6 float-left ">
												
												<?php
													foreach($api_section_group as $api_type){
														
														if(isset($apis[$api_type]) && !empty($apis[$api_type])){
														
												?>
												
													<div class="api_type_block">
														<div class="col-12">
															<h2 class="text-heading"><?php echo $api_types[$api_type]; ?></h2>
														</div>
														<div class="col-sm-12 custom-keyword-box features_tab_block">					
															
															<div class="card card-dashboard-twentyfive keyword-bar card-body box_1">
																<div class="tabs">
																	<?php 
																	$i = 1;
																	foreach($apis[$api_type] as $api_record){  ?>
																		<div class="tab "><span class="api_title"><?php echo $i; ?>. <?php echo $api_record['title']; ?></span><span class="api_result"><a href="javascript:void(0)" class=" api_status_btn <?php echo ($api_record['result'] == 1) ? 'api_active' : 'api_inactive'; ?> "><?php echo ($api_record['result'] == 1) ? 'On' : 'Off'; ?></a></span></div>
																		
																		<?php if(isset($api_record['multi_location']) && !empty($api_record['multi_location'])){ ?>
																		<?php
																				
																			$empty_locations = array();
																			$multi_location_reponse = (isset($api_record['multi_location']['api_multilocation_response']) && !empty($api_record['multi_location']['api_multilocation_response'])) ? $api_record['multi_location']['api_multilocation_response'] : '';
																			
																			if(isset($multi_location_reponse['api_multilocation_empty_value']) && $multi_location_reponse['api_multilocation_empty_value'] == 1){ 
																				
																				if(isset($multi_location_reponse['empty_value_locations']) && !empty($multi_location_reponse['empty_value_locations'])){
																					
																					$empty_locations = $multi_location_reponse['empty_value_locations'];
																					
																				}
																			}
																		?>
																			<div class="tab "><i class="fa fa-minus"></i><i class="fa fa-minus"></i>  <span class="api_title"><?php echo $api_record['multi_location']['title']; ?></span><span class="api_result"><a href="javascript:void(0)" class=" api_status_btn <?php echo ($api_record['multi_location']['result'] == 1) ? 'api_active' : 'api_inactive'; ?> "><?php echo ($api_record['multi_location']['result'] == 1) ? 'On' : 'Off'; ?></a></span><?php  if(!empty($empty_locations)){ ?><div class="empty_field_text">Empty fields on location page</div><div class="location_name"><?php foreach($empty_locations as $key => $location){?><a href="<?php echo base_url().'admin/contact/edit/'.$key.'#MultiApis'; ?>"><div><?php echo ucfirst($location); ?></div></a><?php } ?></div><?php } ?></div>
																		<?php } ?>
																	<?php $i++; } ?>
																</div>
															</div>
															
														 </div>
													</div>
											<?php } }  ?>
											</div>
										<?php } }  ?>
										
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
