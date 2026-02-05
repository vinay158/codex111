
<?php $this->load->view('includes/header'); ?>
<?php $this->load->view('includes/header/masthead'); ?>

<section class="section dojo_appointment_calendar_page form_not_autofilled error_page" id="upgrade">
         <div class="container">
            <div class="row">
				
				<div class="col-sm-12 calendar_full_box text-center">
					<div id="wrapper">
						<div id="disabled" class="article">
							
							
						<div class="col-sm-12 inner_calendar_full_box appointment_calendar_step_2 text-center">
							<div class="col-sm-1"></div>
							<div class="col-sm-10  form_box">
							
								<div class="ApptBookingForm">
									<div class="booking_form_response"><h4><i class="fa fa-close"></i> <?php echo isset($error_msg_heading) ? $error_msg_heading : ''; ?></h4><div><?php echo isset($error_msg_text) ? $error_msg_text : ''; ?></div></div>
									
									<div class="submit_box">
									 <a href="javascript:void(0);" class="btn  submit button">Try Again</a>
									 
									</div>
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



<?php $this->load->view('includes/footer'); ?>