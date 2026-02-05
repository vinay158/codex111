<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>

<div class="az-content-body-left  advanced_page custom_full_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?php echo $title; ?> Page</h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">
		
		
          <div class="col-sm-12 col-xl-12 az-content-body-contacts chatbot-page"  >
			<div class="card pd-sm-20 edit-form">
<div class="gen-holder">
	<div class="gen-panel-holder"  style="width: 100% !important;">
	<div class="gen-panel">
		<div class="panel-body">
<div class="panel-body-holder">
<div class="form-holder">

<div class="mb-3 main-content-label page_main_heading">Dojo Chatbot  <span style="float:right"><a href="<?php echo base_url().'admin/chatbot/chats'; ?>" class=" auto_generate_embedding"> View Chats</a></span></div>

<form action="<?=base_url()?>admin/chatbot/update_chatbot_typing_name" method="post">

<div class="form-light-holder">
    	<span class="field_title">Chatbot Name</span><br />
       <input type="text" name="chatbot_name" required=""  class="field full_width_input" value="<?php  echo !empty($chatbot_api)? $chatbot_api[0]->chatbot_name:''; ?>" style="" />&nbsp;
       
</div>

<div class="form-new-holder">
    	<input type="submit" name="update" value="Update" class="btn-save" />
</div>

</form>
</div>				
</div>

<?php //$this->load->view("admin/include/conf_delete_item"); ?>
</div>





		<div class="panel-body">
		<div class="panel-body-holder">
		<div class="form-holder">
			<div class="mb-3 main-content-label page_main_heading">Dojo Chatbot FAQs</div>
			<?php 
				if(!empty($item_types)){ 
					foreach($item_types as $item_type => $item_label){
						foreach($record_types as $page_type => $section_heading){
							
			?>
			<div class=" az-content-body-contacts item_type float-left admin-custom-sections" style="">
				<div class="card ">
					<div class="col-sm-12 col-xl-12 nopadding heading "><?php echo $section_heading; ?></div>
					<div class="item_records">
					<?php 
						$items = (isset($records[$page_type]) && !empty($records[$page_type])) ? $records[$page_type] : ''; 
						if(!empty($items)){
							foreach($items as $item_id => $item){
					?>
					<div class="single_item  record-<?php echo $item_type.'-'.$item_id; ?>"><a href="javascript:void(0)" class="single_item_tab" record_type="<?php echo $item_type; ?>"  record_id="<?php echo $item_id; ?>"  request_type="edit" page_type="<?php echo $page_type; ?>" role="button" item_title="<?php echo isset($item['name']) ? $item['name'] : ''; ?>"  data-toggle="modal" data-target="#chatbotContentPopup"><p><?php echo isset($item['name']) ? $item['name'] : ''; ?></p></a></div>
					
					<?php } } ?>
					
					<?php if($item_type == "custom_contents"){ ?>
						
						<div class="single_item custom_content_add_box latest_added_custom_content_<?php echo $page_type; ?>"><a href="javascript:void(0)" class="single_item_tab custom_content_add" record_type="custom_contents" request_type="add" record_id=""  item_title=""  page_type="<?php echo $page_type; ?>"   role="button"   data-toggle="modal" data-target="#chatbotContentPopup"><p><i class="fa fa-plus" aria-hidden="true"></i> Add New</p></a></div>
					<?php } ?>
				</div>
				</div>
			</div>
			<?php } } }  ?>
		</div>
		</div>
		</div>
	</div>
	</div>

</div>
</div>
</div>
</div>

<div class="modal fade slide_custom_model_popup" id="chatbotContentPopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
  <div class="modal-dialog modal-dialog-slideout" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title main-heading">Content</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="fa fa-times" aria-hidden="true"></i>
        </button>
      </div>
	 
      <div class="modal-body">
        <div class="col-sm-12 col-xl-12">
			<div class="">
				 <form method="post" id="chatbotContentForm">
					
					<div id="chatbot_form_content"></div>
				 </form>
			</div>
		</div>
      </div>
      <div class="modal-footer">
		<div class=" alert alert-danger form_field_error_msg" style="display:none"></div>
		
		
       <!-- <button type="button" class="btn btn-secondary close-btn" data-dismiss="modal">Close</button>-->
        <button type="button" class="btn btn-secondary content-delete-btn" data-dismiss="modal">Delete</button>
		<button type="button" class="btn btn-primary save-btn float-right save_content_btn">Save</button>
      </div>
	 
    </div>
  </div>
</div>
<script>
$(window).load(function(){
	//$('#azSidebarToggle').trigger('click');
})

$(document).ready(function(){
	
	$('body').on('keyup','.required_field_content', function(){
			$('#chatbotContentPopup').find('.form_field_error_msg').hide();
			$('#chatbotContentPopup').find('.form_field_error_msg').html('');
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				$('#chatbotContentPopup').find('.form_field_error_msg').show();
				$('#chatbotContentPopup').find('.form_field_error_msg').html('Please fill required fields..');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
		
	$('body').on('click','.single_item_tab',function(){
		
		var record_type = $(this).attr('record_type');
		var record_id = $(this).attr('record_id');
		var item_title = $(this).attr('item_title');
		var request_type = $(this).attr('request_type');
		var page_type = $(this).attr('page_type');
		//var item_desc = 'my name is test\n\nmynameis tet\n';
		
		$('#chatbotContentPopup').find('.content-delete-btn').hide();
		 
		if(record_type == "custom_contents" && request_type == "edit"){
			$('#chatbotContentPopup').find('.content-delete-btn').show();
		}
		
		$('#chatbot_form_content').html('<div class="content-preloader"> <img src="<?=base_url();?>assets_admin/img/pre_loader.gif"></div>');
		
		$.ajax({

				url : 'admin/chatbot/ajax_request',
				type : 'POST',
				dataType: "html",
				data :{record_type : record_type, record_id : record_id,page_type:page_type,action:'chatbot_content_form'},
				success:function(data){
					
					$('#chatbot_form_content').html(data);
					
					if($('#chatbot_form_content').find('.content_title_field').val() == ""){
						$('#chatbot_form_content').find('.content_title_field').val(item_title);
					}
					
					/*if($('#chatbot_form_content').find('.content_extra_prompt_field').val() == ""){
						$('#chatbot_form_content').find('.content_extra_prompt_field').val(item_desc);
					}*/
					
				}

		});
	});
	
	
	

	$('body').on('click','.save_content_btn', function(){
		
			
			$('#chatbotContentPopup').find('.form_field_error_msg').hide();
		
			var error = 0;
			$.each($('.required_field_content'),function(){
				var check = $(this).val();
				if(check == '') {
					$(this).css('border','1px solid red');
					error = 1;
				}
			})
			
			if(error == 0){
				
				var formData = $('#chatbotContentForm').serialize();
				
				$.ajax({ 					
					type: 'POST',						
					url : 'admin/chatbot/ajax_request',
					dataType : 'json',
					data: { formData : formData,action:'save_content'}					
					}).done(function(data){ 
					
					if(data.res == 1){
						
						if(data.form_action == "add"){
							
							$('.custom-alert.success').show();
							$('.custom-alert.success').html('Successfully added content');
							
						}else{
							$('.custom-alert.success').show();
							$('.custom-alert.success').html('Successfully updated content');
						}
						
						if(data.record_type == "custom_contents"){
							
							var append_new_record_html = '<div class="single_item  record-'+data.record_type+'-'+data.record_id+'"><a href="javascript:void(0)" class="single_item_tab record-'+data.record_type+'-'+data.record_id+'" record_type="custom_contents" record_id="'+data.record_id+'" request_type="edit" page_type="'+data.page_type+'" role="button" item_title="'+data.title+'" data-toggle="modal" data-target="#chatbotContentPopup"><p>'+data.title+'</p></a></div>';
							
							if(data.form_action  == "add"){
								$('.latest_added_custom_content_'+data.page_type).before(append_new_record_html);
							}else{
								$('.record-'+data.record_type+'-'+data.record_id).find('p').html(data.title);
							}
						}
						
						setTimeout(function() {
								$('#chatbotContentPopup').modal('hide');
						}, 500);
						
						setTimeout(function() {
								$('.custom-alert.success').hide();
						}, 3000);
						
					}
				});
				
			}else{
				$('#chatbotContentPopup').find('.form_field_error_msg').show();
				$('#chatbotContentPopup').find('.form_field_error_msg').html('Please fill required fields..');
			}
			
		
		
			
	})
	
	
	$('body').on('click','.content-delete-btn',function(){
		var record_type = $('#content_field_record_type').val();
		var record_id = $('#content_field_record_id').val();
		
		if(record_type == "custom_contents" && record_id != ""){
			
			$.ajax({

				url : 'admin/chatbot/ajax_request',
				type : 'POST',
				dataType: "json",
				data :{record_type : record_type, record_id : record_id,action:'delete_content'},
				success:function(data){
					if(data.res == 1){
						$('.custom-alert.success').show();
						$('.custom-alert.success').html('Successfully deleted content');
						
						$('.record-'+record_type+'-'+record_id).remove();
						
						setTimeout(function() {
								$('#chatbotContentPopup').modal('hide');
						}, 500);
						
						setTimeout(function() {
								$('.custom-alert.success').hide();
						}, 3000);
						
					}
				}

		});
		}
	})
	
})
</script>
<div class="custom-alert success" style="display:none"></div>
<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
