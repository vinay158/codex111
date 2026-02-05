<?php $this->load->view('includes/header'); ?>
<?php 
	if($form_autofilled == 0 || $request_type == "reschedule"){
		$this->load->view('includes/header/masthead'); 
	}
?>
<?php
	$phoneNumberMaxLength = $this->query_model->phoneNumberMaxLength(); 
   $getPhoneNumberClass = $this->query_model->getPhoneNumberClass(); 
   $settings = $this->query_model->getbyTable("tblsite");
   $settings = $settings[0];
?>

<section class="section dojo_appointment_calendar_page <?php echo ($form_autofilled == 0  || $request_type == "reschedule") ? 'form_not_autofilled' : 'form_autofilled'; ?>" id="upgrade">
         <div class="container small-container">
            <div class="row">
				<div class="col-sm-12 text-center heading_section">
				  <h2><?php echo $scheduler->title; ?></h2>
				  
				  <?php if($request_type == 'reschedule'){ ?>
				  <div class="col-sm-10 col-sm-offset-1 text-center">
					<div class="reschedule-header">Choose another time below to reschedule your upcoming meeting.</div>
				  </div>
				  <?php } ?>
				</div> 
				
				
				<div class="col-sm-12 calendar_full_box text-center">
					<div id="wrapper">
						<div id="disabled" class="article">
							
							<!--<div class="guide" style="display:none">
								<div class="guide-dates"></div>
							</div> -->
							<div class="col-sm-12 inner_calendar_full_box appointment_calendar_step_1  text-center">
									<div class="col-sm-6  calendar_box">
										<div class="disabled-dates-calendar"></div>
									</div>
									<div class="col-sm-6  time_box">
										<div class="avaiable_times">
											<div class="col-sm-12 nopadding select_time_msg_box"><div class="select_time_msg"><p>Select a date to view available times.</p></div>
											</div>
										</div>
									</div>
								<!--<div class="box"></div>-->
							</div>
						
						<div class="col-sm-12 inner_calendar_full_box appointment_calendar_step_2 text-center" style="display:none">
							
							<div class="col-sm-6  event_info_box">
									<a href="javascript:void(0)" class="schedular_back_btn" redirect_url="<?php echo $schedular_url; ?>"><i class="fa fa-angle-left"></i> &nbsp; Back</a>
									<div class="BookingSummary">
										<h2 class="booking_day"></h2>
										<h2 class="booking_date"></h2>
										<h4 class="booking_time"></h4>
										<h4 class="booking_location"></h4>
										<p class="booking_timezone" style="opacity: 0.6;"></p>
										<?php if($request_type == "reschedule"){ ?>	
											<div class="replaces-booking-info">
											
											Replaces your upcoming booking at <?php echo date('h:i A', strtotime($appointment_detail->start_time)); ?> on <?php echo date('F d, Y', strtotime($appointment_detail->start_time)); ?> .</div>
										<?php } ?>
										
									</div>
							</div>
							<div class="col-sm-6  form_box">
								<div class="ApptBookingForm">
									<form class="d-bg-c contact-form " id="dojo_appt_booking_form" action="javascript:void(0)" method="post" >
									<?php echo $this->query_model->getCaptchaInputFields('dojo_appointment_schedular_form'); ?>
									<div class="form-group" style="position:relative;">
										<label  for="input-name">Name *</label>
										<input type="text" name="name" id="first_name1"  class="contact-form-line custom-form-control user_info_field" placeholder="<?php //echo $this->query_model->getStaticTextTranslation('first_name'); ?>" onFocus="this.placeholder = ''"   onBlur="textAlphabatic(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="name_error1" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?>" value="<?php echo ($form_autofilled == 1 && !empty($name)) ? $name : ''; ?>">
										 
									 </div>
									 <div  class="form-group" style="position:relative;">
										<label  for="input-email">Email *</label>
										<input type="email"  name="form_email_2" id="form_email1"  class="contact-form-line  custom-form-control user_info_field" placeholder="<?php //echo $this->query_model->getStaticTextTranslation('email'); ?>" onFocus="this.placeholder = ''" onBlur="this.placeholder = '<?php //echo $this->query_model->getStaticTextTranslation('email'); ?>'"  value="<?php echo ($form_autofilled == 1 && !empty($email)) ? $email : ''; ?>">
										
									 </div>
									
									 <div  class="form-group" style="position:relative;">
										<label  for="input-phone_number">Phone Number *</label>
										<input type="text" name="phone"id="telephone1" class="contact-form-line  custom-form-control user_info_field <?php echo $getPhoneNumberClass; ?>" placeholder="<?php //echo $this->query_model->getStaticTextTranslation('phone'); ?>" onFocus="this.placeholder = ''"  error_class="phone_error1" onBlur="phoneValidation(this)" maxlength="<?php echo $phoneNumberMaxLength; ?>" value="<?php echo ($form_autofilled == 1 && !empty($phone)) ? $phone : ''; ?>">
										
									 </div>
									
									<?php if(!empty($allContacts)){ ?> 
									<!--<div style="position:relative;">
										<label  for="input-comment">Location</label>
										<select class=" contact-form-line custom-form-control" id="school1" name="school" disabled>
										   <?php foreach($allContacts as $location): ?>
										   <option  value="<?=$location->id;?>" <?php echo ($scheduler->location_id == $location->id) ? 'selected=selected' : ''; ?>><?=ucfirst($location->name);?></option>
										   <?php endforeach;?>   
										</select>
									 </div> -->
									 
									 <input type="hidden" name="school" id="school1" value="<?php echo $scheduler->location_id; ?>">
									 <?php } ?>
									 
									 <?php if( $request_type == "reschedule"){ ?>
										 <input type="hidden" name="edit_hash" id="edit_hash" value="<?php echo $edit_hash; ?>">
									 <?php } ?>
									 
									 <div style="position:relative;" class="optinlastname">
										<input type="text" name="last_name" id="last_name1" class="contact-form-line  custom-form-control" placeholder="<?php echo $this->query_model->getStaticTextTranslation('last_name'); ?>" onFocus="this.placeholder = ''"  onBlur="textAlphabatic(this)" maxlength="25" error_class="last_name_error1" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?>" >
										 
									 </div>
									 
									<input	 type="text" id="fax" name="fax" class="optinfax"   placeholder="Fax Number" value="">
									<input type="text" id="comment" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">
									<input type="checkbox" class="optincheck" name="contact_me_by_phone" value="1">
									  
									<input type="hidden" value="" name='email' id='email' class="submit button" style="display:none" />			
									<input type="text" id="website" name="website" class="optinwebsite"  placeholder="Website" value="">
									<input type="text"  class="ywedobjeo" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
									 
									 <input type="hidden" class="conatct_page_url" name="page_url" value="" />
									 
									
									 <input type="hidden" class="custom-form-control user_info_field input_schedular_id" name="schedular_id" value="" />
									 <input type="hidden" class="custom-form-control user_info_field input_booking_date" name="booking_date" value="" />
									 <input type="hidden" class="custom-form-control user_info_field input_booking_start_time" name="booking_start_time" value="" />
									 <input type="hidden" class="custom-form-control user_info_field input_booking_end_time" name="booking_end_time" value="" />
									 <input type="hidden" class="custom-form-control user_info_field input_booking_timezone" name="booking_timezone" value="" />
									 <input type="hidden" class="custom-form-control input_booking_status" name="booking_status" value="confirmed" />
									 
									<div class="submit_box">
									 <input type="submit" value="Submit" class="btn btn-readmore  btn-block submit button contactFormSubmit1" style="font-size:15px !important">
									</div>
									 <div class="privacy-policy-box" >By using this service you agree to our <a href="<?php echo base_url().'/privacy-policy'; ?>" rel="noreferrer" target="_blank">Privacy Policy</a>.</div>
									 
								  </form>
								  <div class="booking_form_response" style="display:none"></div>
								  <input type="hidden" class="submit_response" value="0">
								</div>

							</div>
						</div>
					
						
						
					</div>
				</div>
			</div>
  </div>
 </section>
 
 
 
<script src="<?php echo base_url(); ?>/js/v5/jquery-2.1.3.min.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets_admin/appointment-calendar/'; ?>demo/css/style.css?v=<?php echo time(); ?>"/>
<link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets_admin/appointment-calendar/'; ?>dist/css/pignose.calendar.css?v=<?php echo time(); ?>"/>
<script type="text/javascript" src="<?php echo base_url().'/assets_admin/appointment-calendar/'; ?>dist/js/pignose.calendar.full.min.js"></script>
<script type="text/javascript">
	var schedular_id = '<?php echo $scheduler->id; ?>';
    //<![CDATA[
    $(function () { 
        $('#wrapper .version strong').text('v' + $.fn.pignoseCalendar.version);

        function onSelectHandler(date, context) { 
            /**
             * @date is an array which be included dates(clicked date at first index)
             * @context is an object which stored calendar interal data.
             * @context.calendar is a root element reference.
             * @context.calendar is a calendar element reference.
             * @context.storage.activeDates is all toggled data, If you use toggle type calendar.
             * @context.storage.events is all events associated to this date
             */

            var $element = context.element;
            var $calendar = context.calendar;
            var $box = $element.siblings('.box').show();
            var text = 'You selected date ';

            if (date[0] !== null) {
				//alert(date[0]);
                text += date[0].format('YYYY-MM-DD');
				
				show_schedular_times(schedular_id,date[0].format('YYYY-MM-DD'));
            }

            if (date[0] !== null && date[1] !== null) {  //alert('not enabled 2');
                text += ' ~ ';
            }
            else if (date[0] === null && date[1] == null) { //alert('not enabled');
				show_schedular_times(schedular_id,'');
                text += 'nothing';
            }

            if (date[1] !== null) {   //alert('not enabled 3');
                text += date[1].format('YYYY-MM-DD');
            }

            $box.text(text);
        }
		
		
		function show_schedular_times(schedular_id,schedular_date){
			
			if(schedular_id > 0 && schedular_date != ""){
				
				$.ajax({
					url : '<?=base_url();?>appointment/ajax-request',
					type :'POST',
					dataType :'html',
					data : {schedular_id : schedular_id,schedular_date:schedular_date,action: 'available_schedular_times'}
				}).done(function(result){
					$('.avaiable_times').html(result);
					
					$('#dojo_appt_booking_form').show();
					$('.booking_form_response').hide();
					$('.booking_form_response').html('');
					$('.submit_response').val(0);
				});
			}else{
				$('.avaiable_times').html('<div class="col-sm-12 nopadding select_time_msg_box"><div class="select_time_msg"><p>Select a date to view available times.</p></div></div>');
				
			}
		}

        // Disabled date settings.
        (function () {
            // IIFE Closure
            
            var enabledDates = [];
			/*var times = 30;
            for (var i = 0; i < times;) {
                var year = moment().year();
                var month = 0;
                var day = parseInt(Math.random() * 364 + 1);
                var date = moment().year(year).month(month).date(day).format('YYYY-MM-DD');
				//alert(date);
                if ($.inArray(date, disabledDates) === -1) {
                    disabledDates.push(date);
                    i++;
                }
            }*/
			<?php 
				if(!empty($scheduler_dates)){
					foreach($scheduler_dates as $scheduler_date){
			?>
				 enabledDates.push('<?php echo $scheduler_date; ?>');
			<?php 
					}
				}
			?>

            enabledDates.sort();

            var $dates = $('.disabled-dates-calendar').siblings('.guide').find('.guide-dates');
            for (var idx in enabledDates) {
                $dates.append('<span>' + enabledDates[idx] + '</span>');
            }

            $('.disabled-dates-calendar').pignoseCalendar({
                select: onSelectHandler,
                enabledDates: enabledDates,
				initialize: false
				//date: moment('2023-01-11');
            });
        }());

       
    });
    //]]>
	
	$(document).ready(function(){
		$('body').on('click','.schedular-avaiable-time-btn',function(){
			
			var timestamp  = $(this).attr('timestamp');
			$.each($('.schedular-avaiable-time-btn'),function(){
				var each_timestamp  = $(this).attr('timestamp');
				if(each_timestamp != timestamp){ 
					$('.confirm_btn_'+each_timestamp).hide();
					$(this).find('.avaiable-time').removeClass("half");
				}
			})
			
			
			$('.confirm_btn_'+timestamp).slideToggle();
			$(this).find('.avaiable-time').toggleClass("half");
		})
		
		
		$('body').on('click','.confirm-avaiable-time-btn',function(){
			
			$('.appointment_calendar_step_1').hide();
			$('.appointment_calendar_step_2').show();
			
			var schedular_id = $(this).attr('schedular_id');
			var schedular_date = $(this).attr('schedular_date');
			var schedular_time = $(this).attr('schedular_time');
			
			if(schedular_id != "" && schedular_date != "" && schedular_time != ""){
				$.ajax({
					url : '<?=base_url();?>appointment/ajax-request',
					type :'POST',
					dataType :'json',
					data : {schedular_id : schedular_id,schedular_date:schedular_date,schedular_time:schedular_time,action: 'appt_event_info'}
				}).done(function(result){
					if(result.res == 1){
						<?php if($form_autofilled == 0){ ?>
							$.each($('.user_info_field'), function(){
								$(this).val('');
							})
						<?php } ?>
						
						$('#dojo_appt_booking_form').show();
						$('.booking_form_response').hide();
						$('.booking_form_response').html('');
						$('.submit_response').val(0);
							
						$('.booking_day').html(result.schedular.day_text);
						$('.booking_date').html(result.schedular.date_text);
						$('.booking_time').html(result.schedular.start_time+' - '+result.schedular.end_time);
						$('.booking_location').html(result.schedular.location);
						$('.booking_timezone').html(result.schedular.timezone);
						
						$('.input_booking_date').val(result.schedular.date_text);
						$('.input_booking_start_time').val(result.schedular.start_time);
						$('.input_booking_end_time').val(result.schedular.end_time);
						$('.input_booking_timezone').val(result.schedular.timezone);
						$('.input_schedular_id').val(result.schedular.id);
						console.log(result.schedular);
					}
				});
			}
			
		})
		
		$('body').on('click','.schedular_back_btn',function(){
			var submit_response = $('.submit_response').val();
			$('.appointment_calendar_step_1').show();
			$('.appointment_calendar_step_2').hide();
			
			<?php if($form_autofilled == 0){ ?>
				$.each($('.user_info_field'), function(){
					$(this).val('');
				})
			<?php } ?>
			
			if(submit_response == 1){
				location.reload();
			}
		})
		
	})
</script>

<script>
         $(document).ready(function(){
         		
         $('.contactFormSubmit1').click(function(){
         
         			var err = 0
         			var name=$('#first_name1').val();
         			
         			if(name.length == 0){
         				var err = 1;
         				$('#first_name1').after('<div class="reds name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
         			}else{
						if(! /\s/g.test(name)){
							var err = 1;
							$('#first_name1').after('<div class="reds name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
						}
					}
         			
         			
         			var telephoneId = 'telephone1';
         			var phoneError = 'phone_error1';
         			var telephone=$('#'+telephoneId).val();
         			<?php 
						if($settings->international_phone_fields != 1){
							if($settings->phone_required == 1){ ?>
									if(telephone.length <= <?php echo $phoneNumberMaxLength - 1; ?> || telephone.length == 0){
										var err = 1;
										$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
										
									} 
									<?php //}
						}else{ ?>
									
										if(telephone.length <= <?php echo $phoneNumberMaxLength - 1; ?> && telephone.length > 0){
												$('#'+telephoneId).after('<div class="reds '+phoneError+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
												var err = 1;
											}else{
												//var err = 0;
												$('.'+phoneError).hide();
											}
								<?php 	} 
						}else{
							if($settings->phone_required == 1){
						?>
         			
         			
         				var filter = /^[- +()]*[0-9][- +()0-9]*$/;
         				if (filter.test(telephone)) {
         					$('.'+phoneError).hide();
         				}
         				else {
         					$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
         					var err = 1;
         				}	
         			<?php }else{ ?>
         					if(telephone.length == 0){
         						$('.'+phoneError).hide();
         					}else{
         						var filter = /^[- +()]*[0-9][- +()0-9]*$/;
         						if (filter.test(telephone)) {
         							$('.'+phoneError).hide();
         						}
         						else {
         							$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
         							var err = 1;
         						}	
         					}	
         			<?php		}	?> 
         			
         			<?php }?>
         				
         				
         			
         			//var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
					var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
         			var email=$('#form_email1').val();
         			if(email.length == 0 || emailfilter.test($("#form_email1").val()) == false){
         				var err = 1;
         				$('#form_email1').after('<div class="reds email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
         			}else{
	
						var email_resp = checkEmailAddressIsValid(email); 
						if(email_resp == 1){
							var err = 1;
							$('#form_email1').after('<div class="reds email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						}
					}
         			
         			if(err == 0){
						var form = $("#dojo_appt_booking_form");
						form = form.serialize();
						
						<?php //if($_SERVER['HTTP_HOST'] != "localhost"){ ?>
							$('#dojo_appt_booking_form').hide();
							$('.booking_form_response').show();
							$('.booking_form_response').html('<img class="loading-img" src="<?php echo base_url().'assets_admin/img/pre_loader.gif' ?>"><p class="loading-text">Please wait for few seconds...</p>');
						<?php //} ?>
					$.ajax({
							url : '<?=base_url();?>appointment/ajax-request',
							type :'POST',
							dataType :'json',
							data : {formData : form,action: 'save_dojo_appt_booking_form'}
						}).done(function(result){
							
							<?php //if($_SERVER['HTTP_HOST'] != "localhost"){ ?>
								$('.booking_form_response').html('');
								
								if(result.res == 1){
									$('.booking_form_response').html('<h4><i class="fa fa-check"></i> '+result.thank_you_text+'</h4><div>'+result.thank_you_text_secondary+'</div>');
									$('.submit_response').val(1);
								}else if(result.res == 0){
									if(result.error_type == "duplicate_participant"){
										$('.booking_form_response').html('<h4><i class="fa fa-close"></i> '+result.error_msg_text_1+'</h4><div>'+result.error_msg_text_2+'</div>');
									}else if(result.error_type == "spam_error"){
										var error_text = '<h4><i class="fa fa-close"></i> Something went wrong!</h4><div>';
										var error_codes = '';
										$.each( result.errors, function( index, value ){	
										  error_codes += index + ', ';
										});
										
										error_text += error_codes.replace(/,(\s+)?$/, '');
										
										error_text += "</div>";
										$('.booking_form_response').html(error_text);
									}
									
								}
							<?php //} ?>
						});
         				return true;
         			} else{
         				return false;
         			}
         	
         	});
         	
         	
         	$('#first_name1').keyup(function(){
         			if($(this).val().length > 0){
         				$('.name_error1').hide();
         			} else{
         				$('#first_name1').after('<div class="reds name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
         				
         			}
         	});
         	
         	$('#last_name1').keyup(function(){
         			if($(this).val().length > 0){
         				$('.last_name_error1').hide();
         			} else{
         				$('#last_name1').after('<div class="reds last_name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?></div>');
         				
         			}
         	});
         	
         	
         
         	$('#telephone1').keyup(function(){
         			
         			
         			$('.phone_error1').hide();
         	});
         	
         	
         	$('#form_email1').keyup(function(){
         			
					var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
					var email=$('#form_email1').val();
					if($(this).val().length == 0 || emailfilter.test($("#form_email1").val()) == false){
						$('#form_email1').after('<div class="reds email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
					} else{
						var email_resp = checkEmailAddressIsValid(email); 
						//alert(email_resp); 
						if(email_resp == 1){
							$('#form_email1').after('<div class="reds email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						}else{
							$('.email_error1').hide();
						}
						
					}
         	});
         	
         	
         	
         	
         });
         
      </script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.13.0/prism.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.13.0/components/prism-javascript.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.13.0/components/prism-typescript.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.13.0/components/prism-json.min.js"></script>
<script type="text/javascript" src="https://twemoji.maxcdn.com/2/twemoji.min.js?2.5"></script>

<?php 
	if($form_autofilled == 0 || $request_type == "reschedule"){
		$this->load->view('includes/footer');
	}else{
		$this->load->view('includes/appointment-footer');
	}
?>

<?php 
$forms = array('dojo_appointment_schedular_form');
echo $this->query_model->getGoogleCaptchaScript($forms);
?>