
<div class="col-sm-2 col-xl-2 az-content-body-contacts bulk-sms-sidebar"  >
	<div class="card pd-sm-20">
		<div class="sidebar-navigation">
		<div class="timezone"><p class="text">Time zone:</p><p class="value"> <?php echo $this->query_model->getCurrentDateTimeZone(); ?></p></div>
  <ul>
    <!--<li><a href="#">Brand <i class="fa fa-angle-right"></i></a>
      <ul>
        <li><a href="#">Brand personality </a></li>
        <li><a href="#">Tone of voice </a></li>
        <li><a href="#">Brand guidelines <i class="fa fa-angle-right"></i></a>
            <ul>
              <li><a href="#">The GitLab logo</a></li>
              <li><a href="#">Colors</a></li>
              <li><a href="#">Typography</a></li>
              <li><a href="#">Buttons</a></li>
              <li><a href="#">Iconography</a></li>
              <li><a href="#">Content</a></li>
            </ul>
          </li>
        </li>
        <li><a href="#">Resources </a></li>
      </ul>
    </li>-->
		<li class="selected"><a href="javascript:void(0)" class="main_label">Contacts <i class="fa fa-angle-down"></i></a>
		  <ul style="display: block;">
			<li><a href="<?=base_url();?>admin/bulk-sms/contacts" class="sidebar_tab_contacts sidebar_contact_add_tab"><span class="bullet_icon"></span><i class="fa fa-address-book  left_icon" aria-hidden="true"></i> All Contacts</a></li>
			<li style="display:none"><a href="<?=base_url();?>admin/bulk-sms/archived-contacts"  class="sidebar_tab_archived-contacts"><span class="bullet_icon"></span> <i class="fa fa-archive left_icon" aria-hidden="true"></i> Archived Contacts </a></li>
			
			<li><a href="<?=base_url();?>admin/bulk-sms/sms-messenger"  class="sidebar_tab_sms-messanger"><span class="bullet_icon"></span> <i class="fa fa-archive left_icon" aria-hidden="true"></i> SMS Messanger </a></li>
		  </ul>
		</li>
		
		<li class="selected"><a href="#"  class="main_label">Groups <i class="fa fa-angle-down"></i></a>
		  <ul class="sidebar_groups" style="display: block;">
		 
		  </ul>
		</li>
		
		<li class="selected"><a href="javascript:void(0)" class="main_label">Campaigns <i class="fa fa-angle-down"></i></a>
		<ul class="" style="display: block;">
				<a href="<?php echo base_url().'admin/bulk-sms/campaign/activity'; ?>" class="sidebar_tab_contacts"><i class="fa fa-bullhorn  left_icon" aria-hidden="true"></i>Reporting</a>
		  </ul>
		  <ul class="sidebar_campaigns" style="display: block;">
				
		  </ul>
		  <ul class="sidebar_campaigns_folders" style="display: block;">
				
		  </ul>
		  
		  
		  
		  
		</li>
		
   </ul>
</div>
</div>
</div>



<script>
$(function(){
  var $ul   =   $('.sidebar-navigation > ul');
  
  $ul.find('li a').click(function(e){
    var $li = $(this).parent();
    
    if($li.find('ul').length > 0){
      e.preventDefault();
      
      if($li.hasClass('selected')){
        $li.removeClass('selected').find('li').removeClass('selected');
        $li.find('ul').slideUp(400);
        $li.find('a i').removeClass('fa-angle-down');
        $li.find('a i').addClass('fa-angle-right');
      }else{
        
        if($li.parents('li.selected').length == 0){
          $ul.find('li').removeClass('selected');
          $ul.find('ul').slideUp(400);
          $ul.find('li a i').removeClass('fa-angle-down');
          $ul.find('li a i').addClass('fa-angle-right');
        }else{
          $li.parent().find('li').removeClass('selected');
          $li.parent().find('> li ul').slideUp(400);
          $li.parent().find('> li a i').removeClass('fa-angle-down');
          $li.parent().find('> li a i').addClass('fa-angle-right');
        }
        
        $li.addClass('selected');
        $li.find('>ul').slideDown(400);
        $li.find('>a>i').addClass('fa-angle-down');
        $li.find('>a>i').removeClass('fa-angle-right');
      }
    }
  });
  
  
  $('.sidebar-navigation > ul ul').each(function(i){
    if($(this).find('>li>ul').length > 0){
      var paddingLeft = $(this).parent().parent().find('>li>a').css('padding-left');
      var pIntPLeft   = parseInt(paddingLeft);
      var result      = pIntPLeft + 20;
      
      $(this).find('>li>a').css('padding-left',result);
    }else{
      var paddingLeft = $(this).parent().parent().find('>li>a').css('padding-left');
      var pIntPLeft   = parseInt(paddingLeft);
      var result      = pIntPLeft + 20;
      
      $(this).find('>li>a').css('padding-left',result).parent().addClass('selected--last');
    }
  });
  
  var t = ' li > ul ';
  for(var i=1;i<=10;i++){
    $('.sidebar-navigation > ul > ' + t.repeat(i)).addClass('subMenuColor' + i);
  }
  
  var activeLi = $('li.selected');
  if(activeLi.length){
    opener(activeLi);
  }
  
  function opener(li){
    var ul = li.closest('ul');
    if(ul.length){
      
        li.addClass('selected');
        ul.addClass('open');
        li.find('>a>em').addClass('mdi-flip-v');
      
      if(ul.closest('li').length){
        opener(ul.closest('li'));
      }else{
        return false;
      }
      
    }
  }
  
});

<?php 
	$slug1 = $this->uri->segment(3);
	$slug2 = $this->uri->segment(4);
	
	$route_slug = trim($slug1).trim($slug2);
?>
$(document).ready(function(){
	 setTimeout(function () {
		$('.bulk-sms-sidebar').find('.sidebar_tab_'+'<?php echo $route_slug; ?>').addClass('active');
	 }, 3000);
	 
	get_sidebar_campaigns_lists();
	get_sidebar_campaigns_folders();
	get_group_sidebar_list();
	
	$('body').on('click','.campaign_folder_btn', function(){
			
			var action_type = $(this).attr('action_type');
			var record_id = $(this).attr('record_id');
			$('#addCampaignFolderPopup').find('.form_error_msg').hide();
			var heading = "Add Folder";
			if(action_type == "edit"){
				heading = "Edit Folder";
			}
			
			$('#addCampaignFolderPopup').find('.main-heading').html(heading);
			
			$.ajax({

					url : 'admin/bulk-sms/ajax-request',
					type : 'POST',
					data :{request_type : action_type, record_id : record_id,action:'compaign_folder_add_form'},
					success:function(data){
						$('#campaign_folder_form_content').html(data);
					}

			});
		})
	
	
		$('body').on('keyup','.required_field_folder', function(){
			$('#addCampaignFolderPopup').find('.form_field_error_msg').hide();
			$('#addCampaignFolderPopup').find('.form_field_error_msg').html('');
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				$('#addCampaignFolderPopup').find('.form_field_error_msg').show();
				$('#addCampaignFolderPopup').find('.form_field_error_msg').html('Please fill required fields..');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
		
		$('body').on('change','.required_field_folder', function(){
			$('#addCampaignFolderPopup').find('.form_field_error_msg').hide();
			$('#addCampaignFolderPopup').find('.form_field_error_msg').html('');
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				$('#addCampaignFolderPopup').find('.form_field_error_msg').show();
				$('#addCampaignFolderPopup').find('.form_field_error_msg').html('Please fill required fields..');
			}else{
				$(this).css('border','1px solid rgb(223,223,223)');
			}
		});
	
	

	$('body').on('click','.save_campaign_folder_btn', function(){
		
		$('#addCampaignFolderPopup').find('.form_field_error_msg').hide();
		var error = 0;
		$.each($('.required_field_folder'),function(){
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				error = 1;
			}
		})
		
		if(error == 0){
			
			var formData = $('#campaignFolderAddForm').serialize();
			
			$.ajax({ 					
				type: 'POST',						
				url : 'admin/bulk-sms/ajax-request',
				dataType : 'json',
				data: { formData : formData,action:'save_campaign_folder'}					
				}).done(function(data){ 
				
				if(data.res == 1){
					
					if(data.form_action == "add"){
						
						$('.custom-alert.success').show();
						$('.custom-alert.success').html('Successfully created folder');
						
					}else{
						$('.group_name_heading').html(data.group_title);
						$('.custom-alert.success').show();
						$('.custom-alert.success').html('Successfully updated folder');
					}
					
					get_sidebar_campaigns_lists();
					get_sidebar_campaigns_folders();
					
					$('#addCampaignFolderPopup').modal('hide');
					
					setTimeout(function() {
							$('.custom-alert.success').hide();
					}, 6000);
					
				}else if(data.res == 2){
					$('#addCampaignFolderPopup').find('.form_field_error_msg').show();
					$('#addCampaignFolderPopup').find('.form_field_error_msg').html(data.error_msg);
				}
			});
			
		}else{
			$('#addCampaignFolderPopup').find('.form_field_error_msg').show();
			$('#addCampaignFolderPopup').find('.form_field_error_msg').html('Please fill required fields..');
		}
		
			
	})
	
	$('body').on('click','.campaign_folder_toggle_btn',function(){
		var record_id = $(this).attr('record_id');
		var show_type = $(this).attr('show_type');
		if(show_type == "hide"){
			$('.sidebar_campaign_folder_list_'+record_id).show();
			$(this).attr('show_type','show');
			$(this).find('i').removeClass('fa-angle-right');
			$(this).find('i').addClass('fa-angle-down');
			$(this).parent('.sidebar_campaign_folder').find('.campaign_folder_btn i').removeClass('fa-folder');
			$(this).parent('.sidebar_campaign_folder').find('.campaign_folder_btn i').addClass('fa-folder-open');
		}else{
			$('.sidebar_campaign_folder_list_'+record_id).hide();
			$(this).attr('show_type','hide');
			$(this).find('i').removeClass('fa-angle-down');
			$(this).find('i').addClass('fa-angle-right');
			$(this).parent('.sidebar_campaign_folder').find('.campaign_folder_btn i').removeClass('fa-folder-open');
			$(this).parent('.sidebar_campaign_folder').find('.campaign_folder_btn i').addClass('fa-folder');
		}
	})
	
	function get_sidebar_campaigns_lists(){
		$.ajax({

				url : 'admin/bulk-sms/ajax-request',
				type : 'POST',
				//dataType : 'json',
				data :{action:'get_sidebar_campaigns_lists'},
				success:function(data){
					$('.sidebar_campaigns').html(data);
				}

		});
	} 
	
	function get_sidebar_campaigns_folders(){
		$.ajax({

				url : 'admin/bulk-sms/ajax-request',
				type : 'POST',
				//dataType : 'json',
				data :{action:'get_sidebar_campaigns_folders'},
				success:function(data){
					$('.sidebar_campaigns_folders').html(data);
				}

		});
	}	
	
	function get_group_sidebar_list(){
		
		$.ajax({

				url : 'admin/bulk-sms/ajax-request',
				type : 'POST',
				//dataType : 'json',
				data :{action:'get_sidebar_groups_lists'},
				success:function(data){
					$('.sidebar_groups').html(data);
				}

		});
	}
	
})
</script>


<div class="modal fade slide_model_popup" id="addCampaignFolderPopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
  <div class="modal-dialog modal-dialog-slideout" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title main-heading">New Group</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="fa fa-times" aria-hidden="true"></i>
        </button>
      </div>
      <div class="modal-body form_main_box">
        <div class="col-sm-12 col-xl-12">
			<div class="">
				<form id="campaignFolderAddForm"  action="" method="post" enctype="multipart/form-data">
					<div id="campaign_folder_form_content"></div>
				</form>
			</div>
		</div>
      </div>
      <div class="modal-footer">
		<div class=" alert alert-danger form_field_error_msg" style="display:none"></div>
		
		
        <button type="button" class="btn btn-secondary close-btn" data-dismiss="modal">Close</button>
		<button type="button" class="btn btn-primary save-btn float-right save_campaign_folder_btn">Save</button>
      </div>
    </div>
  </div>
</div>
