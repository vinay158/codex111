<div class="row ajax_trial_lead_info">
<?php if(isset($nylas_event) && !empty($nylas_event)){ //echo '<pre>nylas_event'; print_r($nylas_event);  ?>
<div class=" col-sm-12 col-xl-12 nopadding  lead_info_box">

	<div class="col-sm-6 float-left nopadding  detail">
		<div><b>Participant Name:</b> <?php echo ucfirst($nylas_event->participant_name); ?></div>
	</div>
	<div class="col-sm-6 float-left nopadding  detail">
		<div><b>Participant Email:</b> <?php echo $nylas_event->participant_email; ?></div>
	</div>
	
	<div class="col-sm-6 float-left nopadding  detail">
		<div><b>Event Name:</b> <?php echo $nylas_event->event_title; ?></div>
	</div>
	
	<div class="col-sm-6 float-left nopadding  detail">
		<div><b>Event Location :</b> <?php echo $nylas_event->event_location; ?></div>
	</div>
	
	<div class="col-sm-6 float-left nopadding  detail">
		<div><b>Date:</b> <?php echo date('l M jS, Y',strtotime($nylas_event->start_time)); ?></div>
	</div>
	
	<div class="col-sm-6 float-left nopadding  detail">
		<div><b>Time:</b> <?php echo date('h:iA',strtotime($nylas_event->start_time)); ?> - <?php echo date('h:iA',strtotime($nylas_event->end_time)); ?></div>
	</div>
	
	<?php if(!empty($nylas_event->participant_phone)){ ?>
		<div class="col-sm-6 float-left nopadding  detail">
		<div><b>Participant Phone:</b> <?php echo $nylas_event->participant_phone; ?></div>
	</div>	
	<?php } ?>
	
	
	<div class="col-sm-6 float-left nopadding  detail">
		<div><b>Status:</b> <?php echo ucfirst($nylas_event->event_status); ?> <?php echo !empty($nylas_event->canceled_event_id) ? ' - Reschedule' : ''; ?></div>
	</div>
	
	<div class="col-sm-12 float-left nopadding  detail">
		<div><b>Created:</b> <?php echo date('M jS, Y, h:iA',strtotime($nylas_event->created)); ?></div>
	</div>
	
	<div class="col-sm-12 float-left nopadding  detail">
		<div><b>Last Contacted :</b> 
			<?php 
				if(!empty($last_connected)){ 
					foreach($last_connected as $connected){
						echo '<p>'.date('l M. jS Y, h:i a',strtotime($connected->created)) .' ('.$connected->type.') </p>';
					}
				}
			?>
		</div>
	</div>
	
	
	
	
</div>
<?php } ?>
</div>