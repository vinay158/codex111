<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 

?>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link href="<?php echo base_url().'assets_admin/popup_builder/popup_builder.css?v='.time(); ?>" rel="stylesheet">
<script src="js/ckeditor_full/ckeditor.js"></script>
<!--<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>-->
<div class="az-content-body-left  advanced_page custom_full_page popup_builder_page" >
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
                            <!--  <div class="mb-3 main-content-label page_main_heading"><?php echo $title; ?></div>-->
							 
							  <div class="col-sm-12 col-xl-12  col-lg-12">
									
								   <div class="row">
										<div class="col-sm-3 float-left card card-dashboard-twentyfive keyword-bar card-body left_section">
										
											<div id="popupModalContainer" class="modal"></div>
											<div id="popupResponseModal" class="modal">
												<div class="modal-content response_content">
												
												</div>
											</div>
											
											<div class="block">
												<div class="row header_section">
													<div class="col-sm-6 float-left box box_list ">
														<a href="javascript:void(0)" class="header_action_tabs show_popup_list " request_type="show_layout_lists">
															<p><i class="fa fa-list" aria-hidden="true"></i></p>
															<p>Pop Up Listing</p>
														</a>
													</div>
													<div class="col-sm-6 float-left box  box_add_edit">
														<a href="javascript:void(0)" class="header_action_tabs add_new_popup"  request_type="add_new_layout">
															<p><i class="fa fa-plus" aria-hidden="true"></i></p>
															<p>Add</p>
														</a>
														<a href="javascript:void(0)" class="header_action_tabs edit_popup_layout" request_type="edit_layout" layout_id=""  style="display:none" >
															<p><i class="fa fa-pencil" aria-hidden="true"></i></p>
															<p>Edit</p>
														</a>
													</div>
												<!--	<div class="col-sm-4 float-left box  box_setting">
														<a href="javascript:void(0)" class="header_action_tabs popup_setting" request_type="edit_layout_setting">
															<p><i class="fa fa-cog" aria-hidden="true"></i></p>
															<p>Setting</p>
														</a>
													</div>--->
												</div>
												
												<div class="middle_section">
													<div class="row popup_layout_listing" style="display:none">
														
													</div>
													
													<div class="row add_edit_form_section" style="display:none">
														
													</div>
												</div>
												
												
											</div>
										</div>
										
										<div class="col-sm-9 float-left right_section">
											
											
											<!----- popup view --------->
												<div id="previewLayoutModal" class="modal">
													 		
												</div>
											<!--- popup view end ---->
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
		
		<?php 
			$this->db->limit(1);
			$this->db->select('id');
			$this->db->order_by('id','desc');
			$exit_popup_layouts = $this->query_model->getBySpecific('tbl_popup_builder_layouts','layout_type','custom');
			
			if(!empty($exit_popup_layouts)){
		?>
			$('.show_popup_list ').trigger('click');
		<?php }else{ ?>
			$('.add_new_popup ').trigger('click');
		<?php } ?>
	})
	
		
	$(document).ready(function(){
		
		/***** Block Scripts *****/
		$('body').on('click','.header_action_tabs',function(){
			var request_type = $(this).attr('request_type');
			$('.header_section').find('.box').removeClass('active');
			$(this).parent('.box').addClass('active');
			
			$('.header_section').find('a').removeClass('active');
			$(this).addClass('active');
			
			$('.show_popup_list').removeClass('disabled');
			
			//alert(request_type);
			$('.popup_layout_listing').hide();
			$('.add_edit_form_section').hide();
			$('.edit_popup_layout').hide();
			$('.setting_form_section').hide();
			
				
			if(request_type == "show_layout_lists"){
				
				$('.popup_layout_listing').show();
				$('.box_setting').hide();
				
				$.ajax({
					url: "admin/popup_builder/ajax_request",
					type: "post",
					dataType: "html",
					data: {'action':'show_layout_listing'},
					success:function(data){
						$('.popup_layout_listing').html(data);
					}
				});
				
			}else if(request_type == "add_new_layout"){
				
				/*var layout_id = "";
				var is_setting_page = "";
				$('.add_edit_form_section').show();
				$('.show_popup_list').addClass('disabled');
				$('.box_setting').show();
				$('.edit_popup_layout').hide();
				
				getAddEditLayoutForm('add',layout_id);*/
				
				getAddLayoutSelection();
				
			}else if(request_type == "edit_layout"){
				var layout_id = $(this).attr('layout_id');
				var is_setting_page = "";
				$('.add_edit_form_section').show();
				$('.show_popup_list').addClass('disabled');
				$('.box_setting').show();
				$('.add_new_popup').hide();
				$('.edit_popup_layout').show();
				
				getAddEditLayoutForm('edit',layout_id);
				
			}else if(request_type == "edit_layout_setting"){
				
				$('.add_edit_form_section').show();
				$('.setting_form_section').show();
				$('.show_popup_list').addClass('disabled');
				$('.box_setting').show();
				$('.add_new_popup').hide();
				$('.edit_popup_layout').hide();
				var is_setting_page = 1;
				var form_layout_request_type = $('#form_layout_request_type').val();
				var form_layout_id = $('#form_layout_id').val();
				
				
				if(form_layout_request_type == "edit"){
					$('.edit_popup_layout').show();
					
					getAddEditLayoutForm('edit',form_layout_id,is_setting_page);
				}else{
					$('.add_new_popup').show();
					
					getAddEditLayoutForm('add',form_layout_id,is_setting_page);
				}
				
				
			}
		})
		
		function getAddLayoutSelection(){
			$.ajax({
					url: "admin/popup_builder/ajax_request",
					type: "post",
					dataType: "html",
					data: {'action':'select_addnew_layout'},
					success:function(data){
						$('#popupModalContainer').html(data);
						$("#popupModalContainer").css("display", "block");
						//$('.add_edit_form_section').html(data);
					}
				});
		}
		
		function getAddEditLayoutForm(request_type, layout_id = "",is_setting_page = ""){
			$.ajax({
					url: "admin/popup_builder/ajax_request",
					type: "post",
					dataType: "html",
					data: {request_type:request_type,layout_id:layout_id,is_setting_page:is_setting_page,'action':'layout_add_edit_form_page'},
					success:function(data){
						$('.add_edit_form_section').html(data);
					}
				});
				
			$.ajax({
					url: "admin/popup_builder/ajax_request",
					type: "post",
					dataType: "html",
					data: {request_type:request_type,layout_id:layout_id,is_setting_page:is_setting_page,'action':'view_layout_page'},
					success:function(data){
						$('#previewLayoutModal').html(data);
						$("#previewLayoutModal").css("display", "block");
					}
				});	
		}
		
		
			
		$('body').on('click','.single_block',function(){
			var block_type = $(this).attr('block_type');
			var block_side_type = $(this).attr('block_side_type');
			var layout_template_type = $(this).attr('layout_template_type');
			var form_request_type = "add";
			var block_unique_id = "";
			var is_duplicate = 0;
			var is_hidden_block = 0;
			getAddEditBlockForm(block_type,form_request_type,block_unique_id,is_duplicate,is_hidden_block,block_side_type,layout_template_type);
		})
		
		$('body').on('click','.edit_block',function(){
			var block_type = $(this).attr('block_type');
			var block_side_type = $(this).attr('block_side_type');
			var layout_template_type = $(this).attr('layout_template_type');
			var form_request_type = "edit";
			var block_unique_id = $(this).attr('block_unique_id');
			var is_duplicate = 0;
			var is_hidden_block = $('.is_block_hidden_'+block_unique_id).val();
			
			//console.log(block_type+'====>'+form_request_type+'====>'+block_unique_id);
			getAddEditBlockForm(block_type,form_request_type,block_unique_id,is_duplicate,is_hidden_block,block_side_type,layout_template_type);
			
			setTimeout(function() {
					$('.az-menu-sub').hide();
				}, 500);
		})
		
		function getAddEditBlockForm(block_type,form_request_type,block_unique_id,is_duplicate,is_hidden_block,block_side_type,layout_template_type){
			
			$.ajax({
				url: "admin/popup_builder/ajax_request",
				type: "post",
				dataType: "html",
				data: {block_type:block_type,form_request_type:form_request_type,block_unique_id:block_unique_id,is_duplicate:is_duplicate,is_hidden_block:is_hidden_block,block_side_type:block_side_type,layout_template_type:layout_template_type,'action':'add_single_block_section'},
				success:function(data){
					$('#popupModalContainer').html(data);
					$("#popupModalContainer").css("display", "block");
					
					if(form_request_type == "add" || is_duplicate == 1){
						var layout_block_unique_id = $('#popupModalContainer').find('.layout_block_unique_id').val();
						var form_layout_id = $('#form_layout_id').val();
						
						$.ajax({
							url: "admin/popup_builder/ajax_request",
							type: "post",
							dataType: "html",
							data: {block_type:block_type,form_request_type:form_request_type,block_unique_id:layout_block_unique_id,form_layout_id:form_layout_id,is_duplicate:is_duplicate,block_side_type:block_side_type,layout_template_type:layout_template_type,'action':'preview_single_block_section'},
							success:function(data){
								if(layout_template_type == "left_right_image_v2"){
									$('#previewLayoutModal').find('.'+block_side_type+'_side_block').append(data);
								}else{
									$('#previewLayoutModal').find('.layout_content_section').append(data);
								}
								
							}
						});
					}
					
				}
			});
			
			
		}
		
		
		$('body').on('click','.popup_model_close',function(){
			 $("#popupModalContainer").css("display", "none");
		})
		
		$('body').on('click','.popup_layout_model_close',function(){
			 $("#popupModalContainer").css("display", "none");
			 $('.show_popup_list').trigger('click');
		})
		
		
		$('body').on('click','.save_block_data',function(){
			var editor_text = "";
			if ($('#ckeditor_mini').length) {
				editor_text = CKEDITOR.instances['ckeditor_mini'].getData();
			}
			
			var form_data = $( "form.block_form_data" ).serialize();
			var form_action = $(this).attr('form_action');
			var block_side_type = $(this).attr('block_side_type');
			var block_unique_id = $(this).attr('block_unique_id');
			var is_duplicate = $(this).attr('is_duplicate');
			var form_layout_id = $('#form_layout_id').val();
			$.ajax({
				url: "admin/popup_builder/ajax_save_layout_single_block_data",
				type: "post",
				dataType: "html",
				data: {form_data:form_data,editor_text:editor_text,form_layout_id:form_layout_id,'action':'save_single_block_data'},
				success:function(data_html){
					if(form_action == "edit" && is_duplicate == 0){
						$('#menu_'+block_unique_id).html(data_html);
					}else{
						if(block_side_type == "right"){
							$('.alternating_little_row_right').append(data_html);
						}else{
							$('.alternating_little_row').append(data_html);
						}
						
					}
					
					
				}
			});
			
			 $("#popupModalContainer").css("display", "none");
		})
		
		$('body').on('click','.openCustomPopupModel',function(){
			var block_side_type = $(this).attr('block_side_type');
			var layout_template_type = $(this).attr('layout_template_type');
			$.ajax({
				url: "admin/popup_builder/ajax_request",
				type: "post",
				dataType: "html",
				data: {block_side_type:block_side_type,layout_template_type:layout_template_type,'action':'builder_layout_add_block_content'},
				success:function(data){
					$('#popupModalContainer').html(data);
					$("#popupModalContainer").css("display", "block");
				}
			});
			
			
		})
		
		$('body').on('click','.action_btn',function(){
			var is_already_display = $(this).parent('span').find('.az-menu-sub').css('display');
			$('.manager-item-opts').find('.az-menu-sub').hide();
			if(is_already_display == "block"){
				$(this).parent('span').find('.az-menu-sub').hide('slow');
			}else{
				$(this).parent('span').find('.az-menu-sub').show('slow');
			}
			
		})
		
		$('body').on('click','.layout_show_on_pages',function(){
			var show_on_pages = $(this).val();
			$('.specific_pages_list_box').hide();
			if(show_on_pages == "specific_pages"){
				$('.specific_pages_list_box').show();
			}
		});
		
		/*** save layout data ****/
		$('body').on('click','.layout_save_btn',function(){
			var btn_type = $(this).attr('btn_type');
			var form_data = $( "#popup_layout_form" ).serialize();
			
			$.ajax({
				url: "admin/popup_builder/ajax_save_layout",
				type: "post",
				dataType: "json",
				data: {form_data:form_data,'action':'save_layout'},
				success:function(data){
					
					if(data.res == 1){
						show_reponse_popup_msg('show','Layout changes saved successfully.');
						setTimeout(function() {
							$('.show_popup_list ').trigger('click');
							
							if(btn_type == "save_and_go_back"){
								window.location.href = "<?php echo base_url().'admin/popup-builder'; ?>"
							}else{
								var is_find_layout = 0;
								$.each($('.edit_layout'),function(){
									if($(this).attr('layout_id') == data.layout_id){
										$(this).trigger('click');
										is_find_layout = 1;
									}
								})
								
								if(is_find_layout == 0){
									//window.location.href = "<?php echo base_url().'admin/popup-builder'; ?>"
								}
							}
							
						}, 500);
					}
				}
			});
		})
		
		
			/***** block actions ****/
			
			$('body').on('click','.delete_block',function(){
				var block_unique_id = $(this).attr('block_unique_id');
				if(block_unique_id != ""){
					$('#menu_'+block_unique_id).remove();
					$('.preview_block_'+block_unique_id).remove();
					show_reponse_popup_msg('show','Successfully removed the block.');
					
					$.ajax({
						url: "admin/popup_builder/ajax_delete_request",
						type: "post",
						dataType: "json",
						data: {block_unique_id:block_unique_id,'action':'delete_block'},
						success:function(data){
							if(data.res == 1){
								//$('#layout_'+layout_id).remove();
								
							}
							
						}
					});
				}
				
				setTimeout(function() {
					$('.az-menu-sub').hide();
				}, 500);
			})
			
			$('body').on('click','.hide_block',function(){
				var block_unique_id = $(this).attr('block_unique_id');
				var is_block_hidden = $(this).attr('is_block_hidden');
				
				$(this).find('.hide_block').hide();
				$(this).find('.show_block').hide();
				
				if(is_block_hidden == 1){
					$('#menu_'+block_unique_id).find('.hidden_block').show('slow');
					$(this).attr('is_block_hidden',0);
					$(this).find('.show_block').show();
					$('.preview_block_'+block_unique_id).hide();
				}else{
					$('#menu_'+block_unique_id).find('.hidden_block').hide('slow');
					$(this).attr('is_block_hidden',1);
					$(this).find('.hide_block').show();
					$('.preview_block_'+block_unique_id).show();
				}
				
				$('.is_block_hidden_'+block_unique_id).val(is_block_hidden);
				
				
				setTimeout(function() {
					$('.az-menu-sub').hide();
				}, 500);
			})
			
			
			
			/***** layout actions ****/
			$('body').on('click','.delete_layout',function(){
				var layout_id = $(this).attr('layout_id');
				if(layout_id != ""){
					
					$.ajax({
						url: "admin/popup_builder/ajax_delete_request",
						type: "post",
						dataType: "json",
						data: {layout_id:layout_id,'action':'delete_layout'},
						success:function(data){
							if(data.res == 1){
								$('#layout_'+layout_id).remove();
							}
							
						}
					});
				}
				
			})
			
			$('body').on('click','.update_layout_status',function(){
				var layout_id = $(this).attr('layout_id');
				var is_layout_published = $(this).attr('is_layout_published');
				
				$(this).find('.publish_layout').hide();
				$(this).find('.unpublish_layout').hide();
				
				if(is_layout_published == 1){
					//$('.publish_layout_icon').hide();
					$('.update_layout_status').attr('is_layout_published',1);
					//$('.publish_layout').show();
					//$('.unpublish_layout').hide();
					
					$('#layout_'+layout_id).show();
					$(this).find('.publish_layout').hide();
					
					$('#layout_'+layout_id).find('.publish_layout_icon').show('slow');
					$(this).attr('is_layout_published',0);
					$(this).find('.unpublish_layout').show();
				}else{
					$('#layout_'+layout_id).find('.publish_layout_icon').hide('slow');
					$(this).attr('is_layout_published',1);
					$(this).find('.publish_layout').show();
				}
				
				$.ajax({
						url: "admin/popup_builder/ajax_request",
						type: "post",
						dataType: "json",
						data: {layout_id:layout_id,is_layout_published:is_layout_published,'action':'update_layout_status'},
						success:function(data){
							if(data.res == 1){
								//$('#layout_'+layout_id).remove();
							}
							
						}
					});
				//$('.is_block_hidden_'+layout_id).val(is_block_hidden);
			})
			
			$('body').on('click','.edit_layout',function(){
				var request_type = $(this).attr('request_type');
				var layout_id = $(this).attr('layout_id');
				
				if(layout_id != ""){
					$('.edit_popup_layout').attr('layout_id',layout_id);
					$('.edit_popup_layout').trigger('click');
				}
			});
		


		/********* Duplicate Layout and Blocks **********/
		$('body').on('click','.duplicate_block',function(){
			
			var block_unique_id = $(this).attr('block_unique_id');
			var block_side_type = $(this).attr('block_side_type');
			var layout_template_type = $(this).attr('layout_template_type');
			var is_hidden_block = $('.is_block_hidden_'+block_unique_id).val();
			
			if(block_unique_id != ""){
				$.ajax({
					url: "admin/popup_builder/ajax_duplicate_record",
					type: "post",
					dataType: "json",
					data: {block_unique_id:block_unique_id,'action':'block_duplicate'},
					success:function(data){
						
						if(data.res == 1){
							show_reponse_popup_msg('show','The block has been duplicated successfully.');
							var block_type = data.block_type;
							var form_request_type = "edit";
							var block_unique_id = data.block_unique_id;
							var is_duplicate = 1;
							
							getAddEditBlockForm(block_type,form_request_type,block_unique_id,is_duplicate,is_hidden_block,block_side_type,layout_template_type);
						}
					}
				});
				
				setTimeout(function() {
					$('.az-menu-sub').hide();
				}, 500);
			}
		});
		
		/*$('body').on('click','.duplicate_layout',function(){
			
			var layout_id = $(this).attr('layout_id');
			if(layout_id != ""){
				$.ajax({
					url: "admin/popup_builder/ajax_duplicate_record",
					type: "post",
					dataType: "json",
					data: {layout_id:layout_id,'action':'layout_duplicate'},
					success:function(data){
						if(data.res == 1){
							//show_reponse_popup_msg('show','The Layout has been duplicated successfully.');
							$('.show_popup_list ').trigger('click');
							
						}
					}
				});
			}
		});*/
		
		$('body').on('click','.duplicate_layout',function(){
			var layout_id = $(this).attr('layout_id');
			if(layout_id != ""){
				
				$.ajax({
					url: "admin/popup_builder/ajax_request",
					type: "post",
					dataType: "html",
					data: {layout_id:layout_id,'action':'layout_duplicate_form'},
					success:function(data){
						$('#popupModalContainer').html(data);
						$("#popupModalContainer").css("display", "block");
					}
				});
				
						
			}
		});
		
		$('body').on('click','.duplicate_layout_btn',function(){
			
			var layout_id = $(this).attr('layout_id');
			if(layout_id != ""){
				var layout_title = $('.input_layout_title').val();
				if(layout_title != ""){
					
					$('.input_layout_title').removeClass('required_title_error');
					$('.layout_title_error_msg').hide();
							
					$.ajax({
						url: "admin/popup_builder/ajax_duplicate_record",
						type: "post",
						dataType: "json",
						data: {layout_id:layout_id,layout_title:layout_title,'action':'layout_duplicate'},
						success:function(data){
							if(data.res == 1){
								//show_reponse_popup_msg('show','The Layout has been duplicated successfully.');
								//$('.show_popup_list ').trigger('click');
								if(data.res == 1){
									$("#popupModalContainer").css("display", "none");
									show_reponse_popup_msg('show','The Layout has been duplicated successfully.');
									$('.show_popup_list').trigger('click');
									setTimeout(function() {
										
										$('.custom_edit_layout_'+data.duplicate_layout_id).trigger('click');
										
									}, 1000);
								}
							}
						}
					});
				}else{
					$('.layout_title_error_msg').show();
					$('.input_layout_title').addClass('required_title_error');
					 return false;
				}
			}
		});
		
		
		$("body").on('click','.ajax_toogle_btn',function(){
			
			var is_new = $(this).attr('is_new');
			var block_unique_id = $(this).attr('block_unique_id');
			var btn_type = $(this).attr('btn_type');
			var publish_type = $(this).children(".toogle_btn").attr('publish_type');
			
			var input_type = $(this).attr('input_type');
			var block_unique_id = $(this).attr('unique_id');
			var block_type = $(this).attr('block_type');
			var css_attribute = $(this).attr('css_attribute');
			
				if(publish_type == 1){
					$(this).find('.az-toggle').removeClass('on');
					$('.'+btn_type+'_'+block_unique_id).val(0);
					$(this).children(".toogle_btn").attr('publish_type',0);
					
					var input_value = '_self';
					if(input_type == "link_width"){
						input_value = 'auto';
					}
					if(btn_type == "trigger_time_on_page"){
						$('.time_on_page_duration_box').hide();
					}
					
					if(input_type == "is_coupon_code_btn"){
						input_value = 0;
					}
					
					if(input_type == "background-size"){
						$('.block_background_color_box').show();
						input_value = 'contain';
					}
				}else{
					$(this).find('.az-toggle').addClass('on');
					$('.'+btn_type+'_'+block_unique_id).val(1);
					$(this).children(".toogle_btn").attr('publish_type',1);
					
					var input_value = '_blank';
					if(input_type == "link_width"){
						input_value = '100%';
					}
					if(btn_type == "trigger_time_on_page"){
						$('.time_on_page_duration_box').show();
					}
					
					if(input_type == "is_coupon_code_btn"){
						input_value = 1;
					}
					
					if(input_type == "background-size"){
						input_value = 'cover';
						$('.block_background_color_box').hide();
					}
					
				}
			console.log(input_value+'==>'+input_type+'==>'+block_unique_id+'==>'+block_type+'==>'+css_attribute);
			if(input_type == "trigger_on_page_load" || input_type == "trigger_time_on_page"){
				
			}else if(input_type == "published"){
				var is_layout_published = 0;
				if(publish_type == 0){
					is_layout_published = 1;
				}
				
				$.ajax({
						url: "admin/popup_builder/ajax_request",
						type: "post",
						dataType: "json",
						data: {layout_id:block_unique_id,is_layout_published:is_layout_published,'action':'update_layout_status'},
						success:function(data){
							if(data.res == 1){
								//$('#layout_'+layout_id).remove();
							}
							
						}
					});
				
			}else{
				input_type_btn(input_value,input_type,block_unique_id,block_type,css_attribute);
			}
			
			
		});
		
		function show_reponse_popup_msg(is_popup_show,msg_text){
			
			if(is_popup_show == "show" && msg_text != ""){
				$('#popupResponseModal .response_content').html('<div class="response_msg"><p><i class="fa fa-check" aria-hidden="true"></i></p><p class="msg">'+msg_text+'</p></div>');
				$("#popupResponseModal").css("display", "block");
				
				setTimeout(function() {
					$("#popupResponseModal").css("display", "none");
				}, 3000);
			}else{
				
			}
			
		}
		
		
		/******** block heading *************/
		$('body').on('click','.heading_font_size_bold',function(){
			var is_font_bold = $(this).attr('is_font_bold');
			
			if(is_font_bold == 0){
				$(this).parent().find('.heading_is_font_bold').val(1);
				//$('.heading_is_font_bold').val(1);
				$(this).attr('is_font_bold',1);
				$(this).addClass('active');
				
				var input_value = 'bold';
				
			}else{
				$(this).parent().find('.heading_is_font_bold').val(0);
				//$('.heading_is_font_bold').val(0);
				$(this).attr('is_font_bold',0);
				$(this).removeClass('active');
				var input_value = 'normal';
			}
			
			var input_type = $(this).attr('input_type');
			var block_unique_id = $(this).attr('unique_id');
			var block_type = $(this).attr('block_type');
			var css_attribute = 'font-weight';
			input_type_btn(input_value,input_type,block_unique_id,block_type,css_attribute);
			
		})
		
		
		
		$('body').on('click','.heading_font_size_italic',function(){
			var is_font_italic = $(this).attr('is_font_italic');
			//console.log('is_font_italic===>'+is_font_italic);
			//alert(is_font_italic);
			if(is_font_italic == 0){
				$(this).parent().find('.heading_is_font_italic').val(1);
				//$('.heading_is_font_italic').val(1);
				$(this).attr('is_font_italic',1);
				$(this).addClass('active');
				var input_value = 'italic';
			}else{
				//$('.heading_is_font_italic').val(0);
				$(this).parent().find('.heading_is_font_italic').val(0);
				$(this).attr('is_font_italic',0);
				$(this).removeClass('active');
				var input_value = 'normal';
			}
			
			var input_type = $(this).attr('input_type');
			var block_unique_id = $(this).attr('unique_id');
			var block_type = $(this).attr('block_type');
			var css_attribute = 'font-style';
			input_type_btn(input_value,input_type,block_unique_id,block_type,css_attribute);
			
		})
		
		function input_type_btn(input_value,input_type,block_unique_id,block_type,css_attribute){
			//console.log(block_type+'===>'+input_type+'===>'+input_value);
			if((block_type == "link" || block_type == "button") && input_type == "link_target"){
				$('.preview_block_'+block_unique_id).children('a').attr(css_attribute,input_value);
			}else if(block_type == "button" && input_type == "link_width"){
				$('.preview_block_'+block_unique_id).children('a').css(css_attribute,input_value);
			}else if((block_type == "link" || block_type == "button") && (input_type == "text_bold" || input_type == "text_italic")){
				
				$('.preview_block_'+block_unique_id).children('a').css(css_attribute,input_value);
			}else if(block_type == "video" && input_type == "video_autoplay"){
				var video_url = $('.block_video_url').val();
				var video_autoplay = 0;
				if(input_value == "_blank"){
					video_autoplay = 1;
				}
				getVideoIframeUrl(video_url,video_autoplay,block_unique_id);
			}else if(block_type == "button" && input_type == "is_coupon_code_btn"){
				
				if(input_value == 1){
					$('.click_action_box_'+block_unique_id).hide();
					$('.preview_block_'+block_unique_id).children('a').attr('href','javascript:void(0)');
					//$('.preview_block_'+block_unique_id).find('.copy_button_code').show();
					$('.preview_block_'+block_unique_id).children('a').addClass('click_to_copy_btn');
					$('.preview_block_'+block_unique_id).find('.custom_tooltip').show();
				}else{
					$('.click_action_box_'+block_unique_id).show();
					$('.preview_block_'+block_unique_id).children('a').attr('href','');
					//$('.preview_block_'+block_unique_id).find('.copy_button_code').hide();
					$('.preview_block_'+block_unique_id).children('a').removeClass('click_to_copy_btn');
					$('.preview_block_'+block_unique_id).find('.custom_tooltip').hide();
				}
				
			}else{
				$('.preview_block_'+block_unique_id).css(css_attribute,input_value);
			}
			
		}
		
		
		$('body').on('input','.input_type_text',function(){
			
			
			var input_value = $(this).val();
			var input_type = $(this).attr('input_type');
			var block_unique_id = $(this).attr('unique_id');
			var block_type = $(this).attr('block_type');
			//console.log(input_type+'====>'+input_value);
			if(input_type == "title"){
				$('.preview_block_'+block_unique_id).html(input_value);
			}else if(input_type == "text_color"){
				$('#custom_background_color').css('background',input_value);
				var input_value = $('#custom_background_color').css('background');
				$('.preview_block_'+block_unique_id).css('color',input_value);
				//$('.preview_block_'+block_unique_id).css('background',input_value);
			}else if(input_type == "block_background_color"){
				// Example usage
				/*let hexColorWithAlpha = input_value; // Hex color with alpha
				let hexColor = hexColorWithAlpha.slice(0, 6); // Color part (800000)
				let alphaHex = hexColorWithAlpha.slice(6); // Alpha part (aa)
				let alpha = parseInt(alphaHex, 16) / 255; // Convert hex alpha to decimal
				let rgbaColor = backgroundHexToRgba(hexColor, alpha);*/
				$('.preview_block_'+block_unique_id).css('background-color',input_value);
				//$('.preview_block_'+block_unique_id).css('background',input_value);
			}else if(input_type == "block_background_position"){
				$('.preview_block_'+block_unique_id).css('background-position',input_value+ ' center');
			}else if(input_type == "block_border_color"){
				$('.preview_block_'+block_unique_id).css('border-color',input_value);
			}else if(input_type == "border_color"){
				$('#custom_background_color').css('background',input_value);
				var input_value = $('#custom_background_color').css('background');
				$('.preview_block_'+block_unique_id).children('hr').css('border-top-color',input_value);
			}else if(input_type == "link_text"){
				if(block_type == "button"){
					$('.preview_block_'+block_unique_id).children('a').html('<p class="copy_button_code" >CLICK TO COPY </p>'+input_value);
				}else{
					$('.preview_block_'+block_unique_id).children('a').html(input_value);
				}
				
			}else if(input_type == "link_url"){
				var css_attribute = $(this).attr('css_attribute');
				$('.preview_block_'+block_unique_id).children('a').attr(css_attribute,input_value);
			}else if(input_type == "text_link_color"){
				$('#custom_background_color').css('background',input_value);
				var input_value = $('#custom_background_color').css('background');
				var css_attribute = $(this).attr('css_attribute');
				$('.preview_block_'+block_unique_id).children('a').css(css_attribute,input_value);
			}else if(input_type == "button_color"){
				var css_attribute = $(this).attr('css_attribute');
				var button_style_input = $('.button_style_input').val();
				var button_text_color  = $('.button_text_color').val();
				
				$('#custom_background_color').css('background',input_value);
				var input_value = $('#custom_background_color').css('background');
				
				if(button_style_input == "filled"){
					$('.preview_block_'+block_unique_id).children('a').css(css_attribute,button_text_color);
					$('.preview_block_'+block_unique_id).children('a').css('border','1px solid '+input_value);
					$('.preview_block_'+block_unique_id).children('a').css('background',input_value);
					
				}else if(button_style_input == "outline"){
					$('.preview_block_'+block_unique_id).children('a').css(css_attribute,input_value);
					$('.preview_block_'+block_unique_id).children('a').css('border','1px solid '+input_value);
					$('.preview_block_'+block_unique_id).children('a').css('background','none');
				}
				
			}else if(input_type == "button_text_color"){
				var css_attribute = $(this).attr('css_attribute');
				var button_style_input = $('.button_style_input').val();
				var button_bg_color  = $('.button_bg_color').val();
				
				$('#custom_background_color').css('background',input_value);
				var input_value = $('#custom_background_color').css('background');
				
				if(button_style_input == "filled"){
					$('.preview_block_'+block_unique_id).children('a').css(css_attribute,input_value);
					$('.preview_block_'+block_unique_id).children('a').css('border','1px solid '+button_bg_color);
					$('.preview_block_'+block_unique_id).children('a').css('background',button_bg_color);
					
				}else if(button_style_input == "outline"){
					$('.preview_block_'+block_unique_id).children('a').css(css_attribute,input_value);
					$('.preview_block_'+block_unique_id).children('a').css('border','1px solid '+button_bg_color);
					$('.preview_block_'+block_unique_id).children('a').css('background','none');
				}
				
			}else if(input_type == "image_alt_text"){
				
				var css_attribute = $(this).attr('css_attribute');
				var layout_style= $('.preview_block_'+block_unique_id).attr('layout_style');
				
				if(layout_style == "left_side_image" || layout_style == "right_side_image" ){
					$('.preview_block_'+block_unique_id).children('.image').attr(css_attribute,input_value);
				}else if(layout_style == "left_right_image_v2"){
					//$('.preview_block_'+block_unique_id).children('.image').attr(css_attribute,input_value);
				}else{
					$('.preview_block_'+block_unique_id).children('.image').attr(css_attribute,input_value);
					$('.preview_block_'+block_unique_id).find('img').attr(css_attribute,input_value);
				}
			}else if(input_type == "image_link"){
				var css_attribute = $(this).attr('css_attribute');
				var cursor_val = 'auto';
				if(input_value != ""){
					cursor_val = 'pointer';
				}
				$('.preview_block_'+block_unique_id).children('.image').css('cursor',cursor_val);
				$('.preview_block_'+block_unique_id).children('.image').attr(css_attribute,input_value);
			
			}else if(input_type == "video_url"){
				var video_url = input_value;
				var video_autoplay = $('.video_autoplay_'+block_unique_id).val();
				
				 if (video_url.includes('youtube') || video_url.includes('youtu.be')) {
					getVideoIframeUrl(video_url,video_autoplay,block_unique_id);
					//console.log(video_iframe_url);
				} else if (video_url.includes('vimeo')) {
					getVideoIframeUrl(video_url,video_autoplay,block_unique_id);
					//console.log(video_iframe_url);
				} else {
					//console.log( 'Unknown');
				}
				
				/*if (typeof video_iframe_url !== "undefined") {
					console.log('===<<>'+video_iframe_url);
					$('.preview_block_'+block_unique_id).find('iframe').attr('src',video_iframe_url);
				}*/
			}
			
			
		})
		
		function backgroundHexToRgba(hex, alpha) {
			// Ensure the hex code starts with #
			if (hex.startsWith('#')) {
				hex = hex.slice(1);
			}

			// Parse the hex color
			let r = parseInt(hex.slice(0, 2), 16);
			let g = parseInt(hex.slice(2, 4), 16);
			let b = parseInt(hex.slice(4, 6), 16);
			
			return `rgba(${r}, ${g}, ${b}, ${alpha})`;
		}

		function getVideoIframeUrl(video_url,video_autoplay,block_unique_id){
			
			//var video_iframe_url = "";
			$.ajax({
					url: "admin/popup_builder/ajax_request",
					type: "post",
					dataType: "json",
					data: {video_url:video_url,video_autoplay:video_autoplay,'action':'get_video_iframe_url'},
					success:function(data){
						if(data.res == 1){
							$('.preview_block_'+block_unique_id).find('iframe').attr('src',data.video_iframe_url);
							//return  data.video_iframe_url;
						}
					}
				});
			
			//return video_iframe_url;
		}
		
		
		$('body').on('click','.popup_close_btn',function(){
			$('.view_layout_content_box').hide();
			setTimeout(function() {
				$('.view_layout_content_box').show();
			}, 2500);
		})
		
		
		/*$('body').on('click','.select_single_layout',function(){
			//alert('ewrerewr'); return false;
			var layout_id = $(this).attr('layout_id');
			if(layout_id != ""){
				$.ajax({
					url: "admin/popup_builder/ajax_duplicate_record",
					type: "post",
					dataType: "json",
					data: {layout_id:layout_id, 'action':'layout_duplicate'},
					success:function(data){
						if(data.res == 1){
							$("#popupModalContainer").css("display", "none");
							$('.show_popup_list').trigger('click');
							setTimeout(function() {
								
								$('.custom_edit_layout_'+data.duplicate_layout_id).trigger('click');
								
							}, 300);
						}
					}
				});
			}
		})
		
		$('body').on('click','.select_custom_layout',function(){
			var layout_id = "";
			var is_setting_page = "";
			$('.add_edit_form_section').show();
			$('.show_popup_list').addClass('disabled');
			$('.box_setting').show();
			$('.edit_popup_layout').hide();
			
			$("#popupModalContainer").css("display", "none");
			
			getAddEditLayoutForm('add',layout_id);
		});*/
		
		$('body').on('click','.select_single_layout',function(){
			var layout_id = $(this).attr('layout_id');
			var layout = $(this).attr('layout');
			$('.input_layout_title_box').hide();
			if(layout != "custom_template"){
				$('.input_layout_title_box').show();
			}
		});
		
		$('body').on('keyup','.input_layout_title',function(){
			if($(this).val().length > 0){
				$('.input_layout_title').removeClass('required_title_error');
				$('.layout_title_error_msg').hide();
			} else{
				$('.input_layout_title').addClass('required_title_error');
				$('.layout_title_error_msg').show();
			}
		});
		
		
		
		$('body').on('click','.continue_with_layout_btn',function(){
			
			$.each($('.popup_layout_checkbox'),function(){
				if($(this).is(':checked') == true){
					var layout_title = $('.input_layout_title').val();
					var layout_id = $(this).val();
					var is_custom_layout = 0;
					var layout = $(this).attr('layout');
					if(layout == "custom_template"){
						layout_title = "New Pop Up";
					}
					/*if(layout_id == ""){
						is_custom_layout = 1;
					}*/
					//console.log(layout+'===>'+layout_title); return false;
					if(is_custom_layout == 0){
						if(layout_title != ""){
							$('.input_layout_title').removeClass('required_title_error');
							$('.layout_title_error_msg').hide();
							
							$.ajax({
								url: "admin/popup_builder/ajax_duplicate_record",
								type: "post",
								dataType: "json",
								data: {layout_id:layout_id,layout_title:layout_title, 'action':'layout_duplicate'},
								success:function(data){
									if(data.res == 1){
										$("#popupModalContainer").css("display", "none");
										$('.show_popup_list').trigger('click');
										setTimeout(function() {
											
											$('.custom_edit_layout_'+data.duplicate_layout_id).trigger('click');
											
										}, 1000);
									}
								}
							});
						}else{
							$('.layout_title_error_msg').show();
							$('.input_layout_title').addClass('required_title_error');
							 return false;
						}
					}else{
						var layout_id = "";
						var is_setting_page = "";
						$('.add_edit_form_section').show();
						$('.show_popup_list').addClass('disabled');
						$('.box_setting').show();
						$('.edit_popup_layout').hide();
						
						$("#popupModalContainer").css("display", "none");
						
						getAddEditLayoutForm('add',layout_id);
					}
				}
			});
			
			
		});
		
		$('body').on('mouseover','.click_to_copy_btn',function(){
				$(this).children('.copy_button_code').show('slowly');
			})
			$('body').on('mouseout','.click_to_copy_btn',function(){
				$(this).children('.copy_button_code').hide();
			})
			
			$('body').on('click','.click_to_copy_btn',function(){
				var block_unique_id = $(this).attr('unique_id');
				var originalContent = $(this).text();
				originalContent = originalContent.replace("CLICK TO COPY", "");
				originalContent = originalContent.trim();
				
					navigator.clipboard.writeText(originalContent)
						.then(function() {
							$('.preview_block_'+block_unique_id).find('.copy_button_code').hide();
							var tooltip = document.getElementById("toltip_copied_"+block_unique_id);
								tooltip.innerHTML = "COPIED";
							$('#toltip_copied_'+block_unique_id).css('visibility','inherit');
							 setTimeout(function () {
								 $('#toltip_copied_'+block_unique_id).css('visibility','hidden');
							 }, 3000);
							//alert('Content copied to clipboard!');
						})
						.catch(function() {
							//alert('Failed to copy content to clipboard.');
						});
			})
			
		$('body').on('change','.upload_block_image',function(){ 
			var new_number = $(this).attr('unique_id');
			var is_background_image = $(this).attr('is_background_image');
			
			for (var i = 0; i < $(this).get(0).files.length; ++i) {
				
				var file = $(this)[0].files[i];
				var field_name = 1; //$(this).attr('field_name');
				var upload = new Upload(file);
				
				//new_number = parseInt(new_number) + parseInt(i) + 1;
				
				
				var loading_img = "<?php echo base_url().'assets_admin/img/pre_loader.gif'; ?>";
				$('.show_block_thumb_img').html('<div class="c_show_img show_block_img_'+new_number+'"></div>');
				$('.show_block_img_'+new_number).html(' <span style="color:red">Uploading file.<br/><img class="loading_img_gif" src="'+loading_img+'">');
				
				upload.doUpload(field_name,new_number,is_background_image);
			}
		})
		
			
			
		var Upload = function (file) {
			this.file = file;
		};

		Upload.prototype.getType = function() {
			return this.file.type;
		};
		Upload.prototype.getSize = function() {
			return this.file.size;
		};
		Upload.prototype.getName = function() {
			var uniqueNumber = new Date().getTime(); 
			var imageName = uniqueNumber+this.file.name;
			
			return imageName;
		};
		Upload.prototype.doUpload = function (field_name,number,is_background_image) {
			
			var that = this;
			var formData = new FormData();

			// add assoc key values, this will be posts values
			//formData.append("_token", "{{ csrf_token() }}");
			formData.append("action", 'upload_image');
			formData.append("file", this.file, this.getName());
			formData.append("upload_file", true);
			
			//$("#"+field_name).val(this.getName());
			
			$.ajax({
				type: "POST",
				dataType : 'json',
				url: "<?php echo base_url().'admin/popup_builder/ajax_save_image_request' ?>",
				xhr: function () {
					var myXhr = $.ajaxSettings.xhr();
					if (myXhr.upload) {
						myXhr.upload.addEventListener('progress', that.progressHandling, false);
					}
					return myXhr;
				},
				success: function (data) {
					//alert(field_name); return false;
					if(data.res == 1){
						$('.view_uploaded_block_img').show();
						$('.options_after_uploaded').show();
						
						var photo_gallery_id = 1;
						//$('.show_block_img_'+field_name).html('');
						var image_path = "<?php echo base_url().'upload/popup_builder/' ?>";
						$('.show_block_img_'+number).html('<a href="javascript:void(0);"><img src="'+image_path+data.result+'"></a><input type="hidden" id="img_name_'+number+'" value="'+data.result+'" name="block_data['+number+'][image_name]"  /><div class="delete_block_image" number="'+number+'" file_name="'+data.result+'" photo_gallery_id="'+photo_gallery_id+'"><i class="fa fa-trash" aria-hidden="true"></i></div>');
						
						//$('.layout_image_section').show();
						var layout_style= $('.preview_block_'+number).attr('layout_style');
						
						if(layout_style == "left_side_image" || layout_style == "right_side_image" ){
							$('.preview_block_'+number).css('background-image',"url('"+image_path+data.result+"')");
						}else if(layout_style == "left_right_image_v2"){
							if(is_background_image == 1){
								var overlay_color = $('.block_form_data').find('.image_overlay_color').val();
								$('.preview_block_'+number).css('background-image','linear-gradient(0deg, '+overlay_color+', '+overlay_color+'), url('+image_path+data.result+')');
							}else{
								$('.preview_block_'+number).find('img').attr('src',image_path+data.result);
							}
						}else{
							$('.preview_block_'+number).find('img').attr('src',image_path+data.result);
						}
						
						
						//$("#img_name_"+number).val(data.result);
					}else if(data.res == 2){
						//alert(data.result);
					}
					//$("#"+field_name).val(data);
					$(this).find('.loading_img').html('');
				},
				error: function (error) {
					
				},
				async: true,
				data: formData,
				cache: false,
				contentType: false,
				processData: false,
				timeout: 60000
			});
		};

		Upload.prototype.progressHandling = function (event) {
			
			
		};
		
	})
	
	
	
	
		
		
		
</script>

<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets_admin/popup_builder/colorpicker/coloris.css">
<script type="text/javascript" src="<?php echo base_url(); ?>assets_admin/popup_builder/colorpicker/coloris.js"></script>


<script type="text/javascript">
	
	$(document).ready(function(){
		
		$('body').on('click','#clr-swatches button',function(){
			var color = $(this).css('color');
			
			if (typeof color !== "undefined") {
				//$('#clr-picker #clr-color-area,#clr-picker .clr-hue,#clr-picker .clr-alpha').show();
			}
		})
	})
    
</script>




<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>
<script src="<?=base_url();?>assets_admin/js/muuri.min.js"></script>
<script src="<?=base_url();?>assets_admin/js/muuri_list_multiple_sortable.js"></script>
<script src="<?=base_url();?>assets_admin/js/muuri_list_multiple_sortable_2.js"></script>
<?php } ?>

<input type="hidden" id="website_base_url" value="<?php echo base_url(); ?>">


<script>
	$(document).ready(function(){
		
		
		
		$('body').on('input','.layout_bg_color',function(){
			var color = $(this).val();
			var layout_bg_image_or_color = $('.layout_bg_image_or_color').val();
			
			if(layout_bg_image_or_color == "bg_color"){
				//console.log('color===>'+color);
				$('.view_layout_content_box').find('.layout_content_section').css('background',color);
			}
			
		});
		
		
		
		
		$('body').on('input','.layout_bg_overlay',function(){
			var color = $(this).val();
			var layout_bg_image_or_color = $('.layout_bg_image_or_color').val();
			
			if(layout_bg_image_or_color == "bg_image"){
				var bg_image_url = $('.view_layout_content_box').find('.layout_content_section').attr('bg_image_url');
				//console.log(color);
				$('.view_layout_content_box').find('.layout_content_section').css('background-image','linear-gradient(0deg, '+color+', '+color+'), url('+bg_image_url+')');
			}
			
		});
		
		function hexToRGBA(hex) {
			var bigint = parseInt(hex.substring(1), 16);
			var r = (bigint >> 24) & 255;
			var g = (bigint >> 16) & 255;
			var b = (bigint >> 8) & 255;
			var a = (bigint & 255) / 255;
			return 'rgba(' + r + ', ' + g + ', ' + b + ', ' + a.toFixed(2) + ')';
		}
		
		
	})
</script>
<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
