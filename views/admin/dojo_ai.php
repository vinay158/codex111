<?php $this->load->view("admin/include/header"); ?>
<?php  $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice();   ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>
<script src="js/ckeditor_full/ckeditor.js"></script>
<script>
	$(document).ready(function(){
		 CKEDITOR.replace(  'ckeditor_mini', 
									{ customConfig : 'mini_config.js' }
							);
	
	});
</script>

<style>
.text-heading{text-transform: capitalize !important;font-weight: 500 !important;letter-spacing: .3px !important;margin-bottom: 10px;color: #1c273c !important;font-size: 22px;}

.ai-loader{height:100%;width:100%; min-height:200px}
.ai-loader .l_main{position:absolute;top:50%;left:50%;width:172px;height:128px;margin:0;-webkit-transform:translate(-50%,-50%);transform:translate(-50%,-50%)}
@media (max-width:550px){.ai-loader{-webkit-transform:scale(0.75);transform:scale(0.75)}}
@media (max-width:440px){.ai-loader{-webkit-transform:scale(0.5);transform:scale(0.5)}}
.l_square{position:relative}
.l_square:nth-child(1){margin-left:0px}
.l_square:nth-child(2){margin-left:44px}
.l_square:nth-child(3){margin-left:88px}
.l_square:nth-child(4){margin-left:132px}
.l_square span{position:absolute;top:0px;left:20px;height:36px;width:36px;border-radius:2px;background-color:#ee2f36}
.l_square span:nth-child(1){top:0px}
.l_square span:nth-child(2){top:44px}
.l_square span:nth-child(3){top:88px}
.l_square:nth-child(1) span{-webkit-animation:animsquare1 2s infinite ease-in;animation:animsquare1 2s infinite ease-in}
.l_square:nth-child(2) span{-webkit-animation:animsquare2 2s infinite ease-in;animation:animsquare2 2s infinite ease-in}
.l_square:nth-child(3) span{-webkit-animation:animsquare3 2s infinite ease-in;animation:animsquare3 2s infinite ease-in}
.l_square:nth-child(4) span{-webkit-animation:animsquare4 2s infinite ease-in;animation:animsquare4 2s infinite ease-in}
.l_square span:nth-child(1){-webkit-animation-delay:0.00s;animation-delay:0.00s}
.l_square span:nth-child(2){-webkit-animation-delay:0.15s;animation-delay:0.15s}
.l_square span:nth-child(3){-webkit-animation-delay:0.30s;animation-delay:0.30s}
@-webkit-keyframes animsquare1{0%,5%,95%,100%{-webkit-transform:translate(0px,0px) rotate(0deg);transform:translate(0px,0px) rotate(0deg)}30%,70%{-webkit-transform:translate(-40px,0px) rotate(-90deg);transform:translate(-40px,0px) rotate(-90deg)}}
@keyframes animsquare1{0%,5%,95%,100%{-webkit-transform:translate(0px,0px) rotate(0deg);transform:translate(0px,0px) rotate(0deg)}30%,70%{-webkit-transform:translate(-40px,0px) rotate(-90deg);transform:translate(-40px,0px) rotate(-90deg)}}
@-webkit-keyframes animsquare2{0%,10%,90%,100%{-webkit-transform:translate(0px,0px) rotate(0deg);transform:translate(0px,0px) rotate(0deg)}35%,65%{-webkit-transform:translate(-40px,0px) rotate(-90deg);transform:translate(-40px,0px) rotate(-90deg)}}
@keyframes animsquare2{0%,10%,90%,100%{-webkit-transform:translate(0px,0px) rotate(0deg);transform:translate(0px,0px) rotate(0deg)}35%,65%{-webkit-transform:translate(-40px,0px) rotate(-90deg);transform:translate(-40px,0px) rotate(-90deg)}}
@-webkit-keyframes animsquare3{0%,15%,85%,100%{-webkit-transform:translate(0px,0px) rotate(0deg);transform:translate(0px,0px) rotate(0deg)}40%,60%{-webkit-transform:translate(-40px,0px) rotate(-90deg);transform:translate(-40px,0px) rotate(-90deg)}}
@keyframes animsquare3{0%,15%,85%,100%{-webkit-transform:translate(0px,0px) rotate(0deg);transform:translate(0px,0px) rotate(0deg)}40%,60%{-webkit-transform:translate(-40px,0px) rotate(-90deg);transform:translate(-40px,0px) rotate(-90deg)}}
@-webkit-keyframes animsquare4{0%,20%,80%,100%{-webkit-transform:translate(0px,0px) rotate(0deg);transform:translate(0px,0px) rotate(0deg)}45%,55%{-webkit-transform:translate(-40px,0px) rotate(-90deg);transform:translate(-40px,0px) rotate(-90deg)}}
@keyframes animsquare4{0%,20%,80%,100%{-webkit-transform:translate(0px,0px) rotate(0deg);transform:translate(0px,0px) rotate(0deg)}45%,55%{-webkit-transform:translate(-40px,0px) rotate(-90deg);transform:translate(-40px,0px) rotate(-90deg)}}

</style>
<div class="az-content-body-left  advanced_page custom_full_page dojo_ai_page" >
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
									<div class="col-12">
										<h2 class="text-heading"><?php echo $title; ?></h2>
									</div>
								   <div class="row">
										
										
										<div class="col-sm-12 custom-keyword-box features_tab_block">					
											<div class="col-sm-4 float-left card card-dashboard-twentyfive keyword-bar card-body box_1 tabs_block">
												<div class="tabs">
													<div class="tab all_ai_tools active" tab_key="all"><i class="fa fa-th-large"></i>  All AI Tools</div>
													<?php 
														if(!empty($ai_tabs)){
															foreach($ai_tabs as $key => $tab){
													?>
														<div class="tab <?php echo (isset($ai_features[$key]['icon']) && strpos($ai_features[$key]['icon'], 'typcn') !== false) ? 'typcn_icon' : ''; ?>" tab_key="<?php echo $key; ?>"><i class="<?php echo isset($ai_features[$key]['icon']) ? $ai_features[$key]['icon'] : ''; ?>"></i>  <?php echo $tab; ?></div>
													<?php } } ?>
												</div>
											</div>
											<div class="col-sm-8 float-left tabs_tools_block">
												<div class=" card card-dashboard-twentyfive keyword-bar card-body box_1 ">
													<div class="features_listing_block">
													<div class="heading_area">
														<div class="col-sm-8 float-left">
															<h2 class="text-heading tab_feature_heading"><i class="fa fa-th-large"></i>  All AI Tools</h2>
														</div>
														<div class="col-sm-4 float-left">
															<div class="form-light-holder search_bar_box">
																<div class="input-group">
																  
																  <button type="button" class="btn btn-primary">
																	<i class="fas fa-search"></i>
																  </button>
																  <div class="form-outline">
																	<input id="search-tools" type="search" id="form1" class="form-control" placeholder="Search" />
																   </div>
																</div>
															</div>
														</div>
													</div>
													
														
														<div class="features_listing">
														<?php 
															if(!empty($ai_features)){ 
																foreach($ai_features as $key => $ai_feature){
																	if(isset($ai_feature['features']) && !empty($ai_feature['features'])){
																		foreach($ai_feature['features'] as $tool_key=> $feature){
														?>
															<div class="col-sm-6 float-left tab_features <?php echo $key; ?> <?php echo ($feature['is_duplicate'] == 1) ? 'duplicate_feature' : ''; ?>" style="display:<?php echo ($feature['is_duplicate'] == 1) ? 'none' : 'block';?>">
																<div class="single_feature">
																
																<a href="javascript:void(0)" class="ai_single_tool_btn" tool_title="<?php echo $feature['title']; ?>" ai_tab_key="<?php echo $key; ?>" tool_key="<?php echo $tool_key; ?>" tool_icon="<?php echo isset($feature['icon']) ? $feature['icon'] : ''; ?>" tool_form_number="<?php echo $feature['form_number']; ?>">
																
																	<div class="icon_box <?php echo (isset($feature['icon']) && strpos($feature['icon'], 'typcn') !== false) ? 'typcn_icon' : ''; ?>">
																		<i class="<?php echo isset($feature['icon']) ? $feature['icon'] : ''; ?>"></i>
																	</div>
																	<div class="content_box">
																		<p class="heading"><?php echo $feature['title']; ?></p>
																		<p class="desc"><?php echo $feature['desc']; ?></p>
																	</div>
																</a>	
																</div>
															</div>
															<?php } } } }  ?>	
														</div>
													</div>
												</div>
											</div>
										 </div>
									 
										
										<!------- search block ------------->	
										
										<div class="col-sm-12 custom-keyword-box ai_search_block" style="display:none">					
											<div class="col-sm-4 float-left card card-dashboard-twentyfive keyword-bar card-body box_1 search_form">
												<!--<div class="col-sm-12"><img src="<?php echo base_url().'/assets_admin/img/pre_loader.gif'; ?>" style="width:50%"></div>-->
											</div>
											
											
											<div class="col-sm-8 float-left search_result_block">
												<div class=" card card-dashboard-twentyfive keyword-bar card-body box_1 ">
													<div class="heading_area">
														<div class="col-sm-12">
															<h2 class="text-heading tool_heading"></h2>
														</div>
													</div>
													<div class="col-sm-12 search_result">
														<div class="defult_result" >
															
															<img src="<?php echo base_url().'/assets_admin/img/ai-robot.gif'; ?>">
															<p>"Some people want it to happen, some wish it would <br/>
															happen, others make it happen." – Michael Jordan</p>
														</div>
														
														<div class="loading_result" style="display:none">
														
															<div class="ai-loader">
																<div class="l_main">
																  <div class="l_square"><span></span><span></span><span></span></div>
																  <div class="l_square"><span></span><span></span><span></span></div>
																  <div class="l_square"><span></span><span></span><span></span></div>
																  <div class="l_square"><span></span><span></span><span></span></div>
																</div>
															</div>
															
															<!--<img src="<?php echo base_url().'/assets_admin/img/ai-response-loading.gif'; ?>">-->
															
															<p>Blast off! Response incoming...</p>
														</div>
														<p class="result_error"  style="display:none"></p>
														<div class="result_textarea" style="display:none">
															<textarea name="text" class="ckeditor" id="ckeditor_mini"></textarea>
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
      </div>
   </div>
</div>

<script>
$(window).load(function(){
	$.each($('.tab'),function(){
		if($(this).hasClass('active')){
			var tab_key = $(this).attr('tab_key');
			if(tab_key == "all"){
				$('.tab_features').show();
				$('.duplicate_feature').hide();
			}else{
				$('.tab_features').hide();
				$('.'+tab_key).show();
			}
			$('.tab_feature_heading').html($(this).html());
		}
		
	})
	
	
})
	$(document).ready(function(){
		
		$('body').on('keyup','.word_count',function(){
			  // Get the input value
				var inputValue = $(this).val();
				
				// Check if the input value is a valid number
				if ($.isNumeric(inputValue)) {
				  // Convert the input value to a number
				  var numberValue = parseFloat(inputValue);
				  
				  // Check if the number value is greater than 500
				  if (numberValue > 500) {
					// If it's greater than 500, set the input value to 500
					$(this).val("500");
				  }
				} else {
				  // If the input value is not a valid number, clear the input
				  $(this).val("");
				}
		});

		$('body').on('click','.tab',function(){
			var tab_key = $(this).attr('tab_key');
			$('.tab').removeClass('active');
			$(this).addClass('active');
			
			if(tab_key == "all"){
				$('.tab_features').show();
				$('.duplicate_feature').hide();
			}else{
				$('.tab_features').hide();
				$('.'+tab_key).show();
			}
			
			$('.tab_feature_heading').html($(this).html());
		})
		
		$("#search-tools").on("keyup", function() {
				var tab_key = "";
				$.each($('.tab'),function(){
					if($(this).hasClass('active')){
						 tab_key = $(this).attr('tab_key');
					}
				});
				
				var value = $(this).val().toLowerCase();
				
				if(tab_key == "all"){
					$(".tab_features").filter(function() {
						if($(this).hasClass('duplicate_feature')){
							$(this).hide();
						}else{
							$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
						}
					  
					});
				}else{
					$(".tab_features").filter(function() {
						if($(this).hasClass(tab_key)){
							$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
						}else{
							$(this).hide();
						}
					  
					});
				}
				
		    });
			
			
		$('body').on('click','.ai_single_tool_btn',function(){
			var tool_title = $(this).attr('tool_title');
			var tool_icon = $(this).attr('tool_icon');
			var tool_form_number = $(this).attr('tool_form_number');
			var ai_tab_key = $(this).attr('ai_tab_key');
			var tool_key = $(this).attr('tool_key');
			
			$('.features_tab_block').hide();
			$('.ai_search_block').show();
			$('.tool_heading').html('');
			$('.tool_heading').html('<i class="'+tool_icon+'"></i> '+tool_title);
			
			$('.defult_result').show();
			$('.loading_result').hide();
			$('.result_textarea').hide();
			//$('.search_form').html('<div class="col-sm-12"><img src="<?php echo base_url().'/assets_admin/img/pre_loader.gif'; ?>" style="width:50%"></div>');
			$('.search_form').html('<div class="col-sm-12 empty_section"></div>');
			$.ajax({
					url: "admin/dojo_AI/ajax_ai_search_form",
					type: "post",
					dataType: "html",
					data: {tool_form_number:tool_form_number,ai_tab_key:ai_tab_key,tool_key:tool_key,'action':'ai_search_form_build'},
					success:function(data){
						$('.search_form').html(data);
					}
				});
				
		})
		
		$('body').on('click','.back_btn',function(){
			$('.features_tab_block').show();
			$('.ai_search_block').hide();
		});
		
		$('body').on('click','.refresh_btn',function(){
			//$('.search_field').val('');
			$('.refresh_btn').hide();
			$('.search_submit_btn').show();
			$('.defult_result').show();
			$('.loading_result').hide();
			$('.result_textarea').hide();
		});
		
		$('body').on('click','.search_submit_btn',function(){
			
			var error = 0;
			$.each($('.search_field'),function(){
				var input_value = $(this).val();
				//$(this).removeClass('error');
				if(input_value.length <= 0){
					$(this).addClass('error');
					error = 1;
					
				}
			});
			
			if(error == 1){
				return false;
			}else{
				$('.defult_result').hide();
				$('.loading_result').show();
				$('.result_textarea').hide();
				$('.result_error').hide();
				$('.pending_limits').hide();
				
				var formData = $('#ai_search_form').serialize(); 
				$.ajax({
					url: "admin/dojo_AI/ajax_get_ai_result",
					type: "post",
					dataType: "json",
					data: {formData : formData,'action':'ai_search_form'},
					success:function(data){
						
						$('.defult_result').hide();
						$('.loading_result').hide();
						//$('.result_textarea').show();
						$('.refresh_btn').show();
						$('.search_submit_btn').hide();
						$('.result_error').hide();	
						$('.result_error').html('');	
						//$('.result_textarea').hide();	
						if(data.res == 1){
							if(data.pending_limits != ""){
								$('.pending_limits').show();
								$('.pending_limits').html(data.pending_limits+" Attempt remaining");
							}
							
							
							$('.result_textarea').show();
							var ai_result = data.search_heading+data.result;
							//var search_string = "<h4><b>"+data.search_string+"</b></h4>";
							//CKEDITOR.instances['ckeditor_mini'].setData(search_string.replace(/\n/g, "<br />")+ai_result.replace(/\n/g, "<br />"));
							//CKEDITOR.instances['ckeditor_mini'].setData(ai_result.replace(/\n/g, "<br />"));
							CKEDITOR.instances['ckeditor_mini'].setData(ai_result.replace(/\n/g, "<br />"));
						}else{
							
							$('.result_error').show();
							<?php if($this->session->userdata['user_level'] == 1){ ?>
							$('.result_error').html(data.error);
							<?php }else{ ?>
							$('.result_error').html(data.result);
							<?php } ?>
							
							$('.result_textarea').hide();	
							CKEDITOR.instances['ckeditor_mini'].setData('');
						}
						//$('.result_textarea').html(data);
					}
				});
				
			}
			
		});
		
		$('body').on('input','.search_field',function(){
			var input_value = $(this).val();
			$(this).removeClass('error');
			if(input_value.length <= 0){
				$(this).addClass('error');
			}
		});
	})
</script>
<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
