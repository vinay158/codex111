<?php if($res == 1){ ?>
	<h4><?php echo date('l, F jS',strtotime($schedular_date)); ?></h4>
	<?php 
		if(!empty($avaiable_times)){
			foreach($avaiable_times as $time){
				
				$timestamp = date('H_i',strtotime($time));
				
				//$schedular_date = date('F d, Y',strtotime($schedular_date));
				//$schedular_day = date('l',strtotime($schedular_date));
	?>
		<div class="col-sm-12 clearfix">
			<a href="javascript:void();" class="schedular-avaiable-time-btn" timestamp="<?php echo $timestamp; ?>">
				<div class="avaiable-time" ><?php echo $time; ?></div>
			</a>
			<a href="javascript:void();" class="confirm-avaiable-time-btn confirm_btn_<?php echo $timestamp; ?>" schedular_id="<?php echo $scheduler->id; ?>" schedular_date="<?php echo $schedular_date; ?>" schedular_time="<?php echo $time; ?>" style="display:none">
				<div class="confirm-time">Confirm</div>
			</a>
		</div>
	<?php 
			}
		}else{
	?>
		<div class="col-sm-12 clearfix all_slots_booked">All slots booked for <?php echo date('l, F jS',strtotime($schedular_date)); ?></div>
	<?php 
		}
	?>
<?php } ?>