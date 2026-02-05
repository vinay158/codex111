<?php $this->load->view('includes/header'); ?>
<?php $this->load->view('includes/header/masthead'); ?>
<?php
	$phoneNumberMaxLength = $this->query_model->phoneNumberMaxLength(); 
   $getPhoneNumberClass = $this->query_model->getPhoneNumberClass(); 
   $settings = $this->query_model->getbyTable("tblsite");
   $settings = $settings[0];
   
   $cancel_error_text = 'Enter reason for canceling';
?>

<section class="section dojo_appointment_calendar_page form_not_autofilled" id="upgrade">
         <div class="container">
            <div class="row">
				<div class="col-sm-12 text-center">
				  <h2><?php echo $scheduler->title; ?></h2>
				</div> 
				
				
				<div class="col-sm-12 calendar_full_box text-center">
					<div id="wrapper">
						<div id="disabled" class="article">
							
							
						<div class="col-sm-12 inner_calendar_full_box appointment_calendar_step_2 text-center">
							<div class="col-sm-1"></div>
							<div class="col-sm-5  event_info_box">
									
									<div class="BookingSummary">
										<h2 class="booking_day"><?php echo date('l',strtotime($appointment_detail->start_time)); ?></h2>
										<h2 class="booking_date"><?php echo date('F d, Y',strtotime($appointment_detail->start_time)); ?></h2>
										<h4 class="booking_time"><?php echo date('h:i A',strtotime($appointment_detail->start_time)).' - '.date('h:i A',strtotime($appointment_detail->end_time)); ?></h4>
										<h4 class="booking_location"><?php echo $scheduler->location; ?></h4>
										<p class="booking_timezone" style="opacity: 0.6;"><?php echo $scheduler->timezone; ?></p>
									</div>
							</div>
							<div class="col-sm-5  form_box">
							
								<div class="ApptBookingForm">
								<?php if($user_can_cancel_event == 1){ ?>
									<form class="d-bg-c contact-form " id="dojo_appt_booking_cancel_form" action="javascript:void(0)" method="post" >
									<h5 class="cancelling_text">Are you sure?</h5>
									<div style="position:relative;">
										<label  for="input-name">Reason for canceling *</label>
										<input type="text" name="cancel_reason" id="first_name1"  class="contact-form-line custom-form-control user_info_field"  >
										 
									 </div>
									
									 <input type="hidden" name="edit_hash" value="<?php echo $appointment_detail->edit_hash ?>">
									<div class="submit_box">
									 <input type="submit" value="Cancel Event" class="btn btn-readmore  btn-block submit button contactFormSubmit1" style="font-size:15px !important">
									</div>
									 
									 
								  </form>
								  <div class="booking_form_response" style="display:none"></div>
								<?php }else{ ?>
									<div class="booking_form_response"><h4><i class="fa fa-close"></i> Can't cancel appointment</h4><div>you could cancel appointment before start event <?php echo $scheduler->min_cancel_notice.' '.$scheduler->min_cancel_notice_type; ?></div></div>
								<?php } ?>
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



<script>
         $(document).ready(function(){
         		
         $('.contactFormSubmit1').click(function(){
         
         			var err = 0
         			var name=$('#first_name1').val();
         			
         			if(name.length == 0){
         				var err = 1;
         				$('#first_name1').after('<div class="reds name_error1"><?php echo $cancel_error_text; ?></div>');
         			}/*else{
						if(! /\s/g.test(name)){
							var err = 1;
							$('#first_name1').after('<div class="reds name_error1"><?php echo $cancel_error_text; ?></div>');
						}
					}*/
         			
         			
         			
         			if(err == 0){
						var form = $("#dojo_appt_booking_cancel_form");
						form = form.serialize();
					
					
					$.ajax({
							url : '<?=base_url();?>appointment/ajax-request',
							type :'POST',
							dataType :'json',
							data : {formData : form,action: 'cancel_appointment'}
						}).done(function(result){
							$('#dojo_appt_booking_cancel_form').hide();
							$('.booking_form_response').show();
							$('.booking_form_response').html('');
							
							if(result.res == 1){
								$('.booking_form_response').html('<h4><i class="fa fa-check"></i> '+result.thank_you_text+'</h4><div>'+result.thank_you_text_secondary+'</div>');
							}else if(result.res == 0){
								if(result.error_type == "already_cancelled"){
									$('.booking_form_response').html('<h4><i class="fa fa-close"></i> '+result.error_msg_text_1+'</h4><div>'+result.error_msg_text_2+'</div>');
								}
								
							}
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
         				$('#first_name1').after('<div class="reds name_error1"><?php echo $cancel_error_text; ?></div>');
         				
         			}
         	});
         	
         	
         	
         });
         
      </script>


<?php $this->load->view('includes/footer'); ?>