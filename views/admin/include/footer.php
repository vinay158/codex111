<div class="clearfix"></div>

<?php 
	$custom_footer_cls = 'custom_footer';
	$customFooterArr = array('dashboard'); 
	
	if($this->uri->segment(2) != ""){
		if(in_array($this->uri->segment(2),$customFooterArr)){
			$custom_footer_cls = '';
		}
	}else{
		$custom_footer_cls = '';
	}
?>
<?php $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', '');  ?>
<?php //if($this->uri->segment(2) == "" || $this->uri->segment(2) == "dashboard"){ ?>
<?php if($is_tablet_device != 1){ ?>
<div class="az-footer  <?= $custom_footer_cls; ?> ht-40">
	<div class="container-fluid mg-t-20 mg-b-20 ht-100p">
	<a href="<?php echo base_url(); ?>" class="az-logo" target="_blank"><img src="<?=base_url();?>assets_admin/img/logo-footer.png" alt=""></a>
	<span class="pull-right">© Dojo Industries, LLC d.b.a. <?php echo  date('Y') ?> <a href="https://websitedojo.com/" target="_blank">Website Dojo</a>  | V. 5.0
		<br>
		<div class="footerlink"><a href="<?php echo base_url().'admin/terms-of-use'; ?>" target="_blank">Terms Of Use</a> | <a href="<?php echo base_url().'admin/privacy-policy'; ?>" target="_blank">Privacy Policy</a> | <a href="https://intercom.help/dojo-industries/en/" target="_blank">Contact Support</a></div>
	</span>
	</div><!-- container -->
  </div>
		<?php } ?>
<?php /* }else{ ?>
<?php if($is_tablet_device != 1){ ?>
<div class="az-footer <?= $custom_footer_cls; ?> ht-40">
        <div class="container-fluid pd-t-0-f ht-100p">
          <span>&copy; <?php echo  date('Y') ?></span>
        </div>
      </div>
<?php } } */ ?>

</div>

<?php 
	$customEmailUserPagesArr = array('setting','contact');  
	if($this->uri->segment(2) != "" && in_array($this->uri->segment(2),$customEmailUserPagesArr) && $this->session->userdata("user_level") != 1){
?>
<script>
	var notAllowedEmailFormats = [];
	<?php 
		$not_allowed_email_formats = array('gmail', 'yahoo', 'hotmail', 'aol', 'me', 'comcast', 'msn', 'outlook', 'att'); 
			
			foreach($not_allowed_email_formats as $key => $email_format){
	?>
		notAllowedEmailFormats.push('<?php echo trim($email_format); ?>');
	<?php  } ?>
	
	//console.log(notAllowedEmailFormats);
	
	$(document).ready(function(){
		$('.check_email_validation').keyup(function(){
			$('.email_validation_error').html('');
			$('.submit-custom-btn').removeClass('disabled');
			var result = checkEmailAddressIsValid($(this).val());
			
			if(result == 1){
				$('.email_validation_error').html('Error: Must be domain email address. <br/> <?php echo implode(', ',$not_allowed_email_formats) ?> Extensions not allowed.');
				$('.submit-custom-btn').prop('disabled', true);
				$('.submit-custom-btn').addClass('disabled');
			}else{
				$('.email_validation_error').html('');
				$('.submit-custom-btn').prop('disabled', false);
			}
		})
	})
	function checkEmailAddressIsValid(email){
		
		var result = 0;
		if(email.length > 0){
			var email_domain = email.substring(email.lastIndexOf("@") +1);
			var email_sub_domain = email_domain.substring(email_domain.indexOf(".") +1);
			var email_suffix = email_domain.replace('.'+email_sub_domain, "");
			//console.log(email_domain+'====>'+email_sub_domain+'===>'+email_suffix);
			var matched = [];
			$.each( notAllowedEmailFormats, function( key, value ) {
				//console.log(email_domain.toLowerCase()+'===>'+$.trim(value.toLowerCase()));
				if(email_suffix.toLowerCase() == $.trim(value.toLowerCase())){
					matched.push(value.toLowerCase());
				}
			});
			
		
			if(matched.length > 0){
				result = 1; // get error
			}
			
		}
		
		return result;
	}
</script>
<?php } ?>

<?php 
$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
$is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>
<input type="hidden" id="is_mobile_and_tablet" value="<?php echo $is_mobile_and_tablet; ?>">
<input type="hidden" id="is_tablet_device" value="<?php echo $is_tablet_device; ?>">

	
<?php if($is_mobile_and_tablet == 1){?>
<script> 
	$(window).load(function(){
		var device_screen_size = $('.az-content-header').width();
		document.cookie = "device_screen_size = " + device_screen_size;
		
	});
 </script>
<?php } ?>

<?php 
	$is_home_page = 0;
	
	if($this->uri->segment(1) == "admin" && $this->uri->segment(2) == ""){
		$is_home_page = 1;
	}else{
		if($this->uri->segment(1) == "admin" && $this->uri->segment(2) == "dashboard"){
			$is_home_page = 1;
		}
	}
	
?>

	<?php /*if($is_home_page == 1){ ?>
		<script src="<?=base_url();?>assets_admin/lib/jquery/jquery.min.js"></script>
	<?php }*/ ?>
	
	<script src="<?=base_url();?>assets_admin/lib/perfect-scrollbar/perfect-scrollbar.min.js"></script>
	<script src="<?=base_url();?>assets_admin/js/azia.js"></script>
	<script src="<?=base_url();?>assets_admin/lib/ionicons/ionicons.js"></script>
	
	
     <script>
$(document).ready(function() {
		
		/*function touchHandler(event) {
			var touch = event.changedTouches[0];

			var simulatedEvent = document.createEvent("MouseEvent");
				simulatedEvent.initMouseEvent({
				touchstart: "mousedown",
				touchmove: "mousemove",
				touchend: "mouseup"
			}[event.type], true, true, window, 1,
				touch.screenX, touch.screenY,
				touch.clientX, touch.clientY, false,
				false, false, false, 0, null);

			touch.target.dispatchEvent(simulatedEvent);
			event.preventDefault();
		}

		function init() {
			document.addEventListener("touchstart", touchHandler, true);
			document.addEventListener("touchmove", touchHandler, true);
			document.addEventListener("touchend", touchHandler, true);
			document.addEventListener("touchcancel", touchHandler, true);
		}*/
		
		
		$('#azContactList a').bind('click', function(e) {
				e.preventDefault(); // prevent hard jump, the default behavior

				var target = $(this).attr("href"); // Set the target as variable

				// perform animated scrolling by getting top-position of target-element and set it as scroll target
				$('html, body').stop().animate({
						scrollTop: $(target).offset().top
				}, 600, function() {
						location.hash = target; //attach the hash (#jumptarget) to the pageurl
				});

				return false;
				
		});
		
	
});

$(window).scroll(function() {
		var scrollDistance = $(window).scrollTop();
		
		
		$('.page-section').each(function(i) {
				if ($(this).position().top <= scrollDistance) {
						$('#azContactList a.selected').removeClass('selected');
						$('#azContactList a').eq(i).addClass('selected');
				}
		});

		
}).scroll();
</script>
	

    <script>

      $(function(){

        'use strict'


        $('.az-sidebar .with-sub').on('click', function(e){

          e.preventDefault();

          $(this).parent().toggleClass('show');

          $(this).parent().siblings().removeClass('show');
		  
		   $('.default_show_tabs').addClass('show');

        })



        $(document).on('click touchstart', function(e){

          e.stopPropagation();



        // closing of sidebar menu when clicking outside of it

          if(!$(e.target).closest('.az-header-menu-icon').length) {

            var sidebarTarg = $(e.target).closest('.az-sidebar').length;

            if(!sidebarTarg) {

              $('body').removeClass('az-sidebar-show');

            }

          }

        });

        

        $('#azSidebarToggle').on('click', function(e){

          e.preventDefault();



          if(window.matchMedia('(min-width: 992px)').matches) {
			
			$('body').toggleClass('mini-sidebar');
			$('.sidebar-hide').toggle();
			$('.sidebar-show').toggle();
			$('.az-sidebar').find('.nav-link').toggleClass('sidebar_main_menu');
			
			$('.mini-menu-heading').remove();
			$('.az-sidebar').find('.subChildPage').children('.single_level_menu').removeAttr('style');
			//$('.az-sidebar').find('.subChildPage').children('.single_level_menu').hide();
            //$('body').toggleClass('az-sidebar-hide');
			
			if ( $(".mini-sidebar").length ) {
				$('.az-sidebar').find('.subChildPage').children('.single_level_menu').hide();
				
				<?php if($is_home_page == 1){ ?>
					
					var video_carousel_width = $('.dashboard_marketing_videos_box').css('width');
					if(video_carousel_width != "" && typeof video_carousel_width !== "undefined"){
						video_carousel_width = video_carousel_width.replace('px','');
						video_carousel_width = parseFloat(video_carousel_width) + 180;
						$('.dashboard_marketing_videos_box').css('width',video_carousel_width);
					}
					
				<?php } ?>
			}else{
				<?php if($is_home_page == 1){ ?>
					var video_carousel_width = $('.dashboard_marketing_videos_box').css('width');
					if(video_carousel_width != "" && typeof video_carousel_width !== "undefined"){
						video_carousel_width = video_carousel_width.replace('px','');
						video_carousel_width = parseFloat(video_carousel_width) - 180;
						$('.dashboard_marketing_videos_box').css('width',video_carousel_width);
						
					}
				<?php } ?>
			}

          } else {

            $('body').toggleClass('az-sidebar-show');

          }

        });

		$('body').on('click','.cancel_email_notification_btn',function(){
			var lead_email = $(this).attr('lead_email');
			var email_suffix = $(this).attr('email_suffix');
			$('.notification_'+email_suffix).remove(); 
			var total_unread_notification = $('.total_unread_notification').html();
			$('.total_unread_notification').html(parseInt(total_unread_notification) - 1);
			
			if(lead_email != "" && lead_email != null){
				$.ajax({ 					
				type: 'POST',						
				dataType: 'json',						
				url: "admin/dashboard/ajax_update_lead_notification",					
				data: { lead_email : lead_email, action:'update_lead_nofitcation'}					
				}).done(function(msg){ 
			
					if(msg == 1){
						
					}
					
				})
				
			
			}
			
			return false;
		})
		
		$('body').on('click','.cancel_sms_notification_btn',function(){
			var lead_phone = $(this).attr('lead_phone');
			var email_suffix = $(this).attr('email_suffix');
			var location_id = $(this).attr('location_id');
			$('.notification_'+email_suffix).remove(); 
			var total_unread_notification = $('.total_unread_notification').html();
			$('.total_unread_notification').html(parseInt(total_unread_notification) - 1);
			
			if(lead_phone != "" && lead_phone != null){
				$.ajax({ 					
					type: 'POST',						
					dataType: 'json',						
					url: "admin/dashboard/ajax_update_sms_notification",					
					data: { lead_phone : lead_phone,location_id:location_id, action:'update_lead_nofitcation'}					
					}).done(function(msg){ 
				
						if(msg == 1){
							
						}
						
					})
			}
			return false;
			
		})
		
		
		$('body').on('mouseover','.sidebar_main_menu', function(){
			
			$('.show_sub_menu').find('.single_level_menu').hide();
			$('.mini-menu-heading').remove();
			$('.sidebar_main_menu').parent().removeClass('show_sub_menu');
			
			//alert('mouseover event');
			$('.sidebar_main_menu').parent().removeClass('show_sub_menu');
			$(this).parent().addClass('show_sub_menu');
			var heading = $(this).children('span').html();
			//$('.show_sub_menu').children('.single_level_menu').prepend('<li class="mini-menu-heading">'+heading+'</li>');
			$(this).append('<span class="mini-menu-heading">'+heading+'</span>');
			
			$('.show_sub_menu').find('.single_level_menu').show();
			$('.tree_menu_view').removeAttr('style');
			$('.about_fourth_level').css('display','none');
			//$('.single_level_menu').hide();
			
			//$('.show_sub_menu').find('.level_2').hide();
		})
		
		
		/*$(function(){
		  $(window).scroll(function(){
			$('.show_sub_menu').find('.single_level_menu').hide();
			$('.mini-menu-heading').remove();
			$('.sidebar_main_menu').parent().removeClass('show_sub_menu');
		  });
		});*/

		$('body').on('click','.rightside_dashboard_area', function(){
			//alert('mouseout event'); 
			$('.show_sub_menu').find('.nav-sub').hide();
			$('.mini-menu-heading').remove();
			$('.sidebar_main_menu').parent().removeClass('show_sub_menu');
			
			//$(this).parent().addClass('show_sub_menu');
		})
		
		$('body').on('click','.about_third_level',function(){
			$(this).parent('li').find('.nav-sub').toggle();
		})

     new PerfectScrollbar('.az-sidebar-body', {

	  suppressScrollX: true

	}); 
	
	
	
	/*$('[data-toggle="tooltip-primary"]').tooltip({
			  template: '<div class="tooltip tooltip-primary" role="tooltip"><div class="arrow"></div><div class="tooltip-inner"></div></div>'
    });*/

	$('.az-toggle').on('click', function(){
          $(this).toggleClass('on');
        })


      });
	  
	$(window).load(function(){
		$.each($('.about_third_level_li_tag'), function(){
			if($(this).hasClass('active')){
				
				$(this).find('.nav-sub').show();
			}
		})
	})

    </script>
	
	
	
	<script>
		$(window).load(function(){
			<?php 
				//$user_level = $this->session->userdata('user_level');
				//if($user_level != 1){
			?>
			$.each($('.subChildPage'),function(){
				if($(this).find("a").length){
					
				}else{
					$(this).hide();
				}
			})
			<?php //} ?>
			
			<?php //if($this->uri->segment(2) == "" || $this->uri->segment(2) == "dashboard"){ ?>
				$('.default_show_tabs').addClass('show');
			<?php //} ?>
			
		})
	</script>
	
	





	
	<div id="responsePopup" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title action_response_heading">Success</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		 <div class="modal-body edit-form">
            <div class="row row-xs align-items-center text-center">
					<div class="col-md-12 mg-t-5 mg-md-t-0">
						<p class="action_response_msg"></p>
					</div>
				</div>
          </div>
        </div>
      </div><!-- modal-dialog -->
    </div>
	
	<div id="popupDeleteRecord" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title delete_modal_title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="admin/dashboard/ajax_delete_record" method="post" id="deleteRecordForm">
          <div class="modal-body edit-form">
            <div class="row row-xs align-items-center delete_popup_text_block">
					<div class="col-md-12 mg-t-5 mg-md-t-0 text-center">
						<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
						<h2 class="heading">Are you sure?</h2>
						<h5 class="subheading">You will not be able to recover the deleted record.</h5>
					</div>
				</div>
				<input type="hidden" name="delete-item-id" id="delete_record_id" value="">
				<input type="hidden" name="table_name" id="delete_record_table_name" value="">
				<input type="hidden"  id="delete_record_section_type" value="">
          </div>
          <div class="modal-footer">
			  <div class="col-md-6 text-left">
				<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn"  data-dismiss="modal">No, cancel please!</a>
			  </div>
			   <div class="col-md-6 text-right">
				<a href="javascript:void(0)" class="btn btn-indigo ajax_popup_delete_btn">Yes, Delete It!</a>
			   </div>
          </div>
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
	
	
	<div id="popupDuplicateItem" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="" method="post" id="duplicatePopupForm">
          <div class="modal-body edit-form">
            <div class="row row-xs align-items-center">
					<div class="col-md-12 mg-t-5 mg-md-t-0">
						<h1>Title</h1>
						<input type="text" name="title" id="dupcat_program_title" class="field full_width_input" value="">
						<em> Note: If you want then change title </em>
					</div>
				</div>
				<input type="hidden" name="action" value="duplicate_record">
				<input type="hidden" name="item_id" id="dupcat_item_id" value="">
				<input type="hidden" name="table_name" id="dupcat_item_table_name" value="">
				<input type="hidden"  id="dupcat_item_redirect_path" value="">
				<input type="hidden"  id="dupcat_item_section_type" value="">
          </div>
          <div class="modal-footer">
            <a href="javascript:void(0)" class="btn btn-indigo dupcat_popup_btn">Save</a>
          </div>
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
	
	<div id="popupDeleteLeadRecord" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title delete_modal_lead_title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="admin/leads/ajax_delete_record" method="post" id="deleteRecordForm">
          <div class="modal-body edit-form">
            <div class="row row-xs align-items-center delete_popup_text_block">
					<div class="col-md-12 mg-t-5 mg-md-t-0 text-center">
						<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
						<h2 class="heading">Are you sure?</h2>
						<h5 class="subheading">You will not be able to recover the deleted record.</h5>
					</div>
				</div>
				<input type="hidden" name="delete-item-id" id="delete_lead_id" value="">
				<input type="hidden" name="lead_type" id="delete_lead_lead_type" value="">
				<input type="hidden" name="delete-lead-email" id="delete_lead_email" value="">
				<input type="hidden" name="delete_lead_source" id="delete_lead_source" value="">
          </div>
          <div class="modal-footer">
			  <div class="col-md-6 text-left">
				<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn"  data-dismiss="modal">No, cancel please!</a>
			  </div>
			   <div class="col-md-6 text-right">
				<a href="javascript:void(0)" class="btn btn-indigo ajax_popup_lead_delete_btn">Yes, Delete It!</a>
			   </div>
          </div>
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
	
	<div id="popupDeleteTwilioRecord" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title delete_modal_lead_title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="admin/twilio_sms_messenger/ajax_delete_twilio_conversaction" method="post" id="">
          <div class="modal-body edit-form">
            <div class="row row-xs align-items-center delete_popup_text_block">
					<div class="col-md-12 mg-t-5 mg-md-t-0 text-center">
						<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
						<h2 class="heading">Are you sure?</h2>
						<h5 class="subheading">You will not be able to recover the deleted record.</h5>
					</div>
				</div>
				<input type="hidden" name="delete-item-id" id="delete_lead_id" value="">
          </div>
          <div class="modal-footer">
			  <div class="col-md-6 text-left">
				<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn"  data-dismiss="modal">No, cancel please!</a>
			  </div>
			   <div class="col-md-6 text-right">
				<a href="javascript:void(0)" class="btn btn-indigo ajax_popup_twilio_conversaction_delete">Yes, Delete It!</a>
			   </div>
          </div>
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
	
	
	


<input type="hidden" id="site_base_url" value="<?php echo base_url() ?>">

<!--<?php 
	$this->db->select('field_value');
	$multi_social_feeds = $this->query_model->getBySpecific('tblconfigcalendar','id',10); 
	$multi_social_feeds = $multi_social_feeds[0]->field_value;
?>
<input type="hidden" id="multi_social_feeds" value="<?php echo $multi_social_feeds ?>"> -->

  </body>

</html>