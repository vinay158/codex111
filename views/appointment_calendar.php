<?php $this->load->view('includes/header'); ?>
<?php $this->load->view('includes/header/masthead'); ?>

<?php if($action == "cancel_event"){ ?>

	<iframe src="<?php echo $iframe_url; ?>" class="nylas_scheduling_page_iframe" width="100%" height="800px"  frameBorder="0"></iframe>

<?php }elseif($action == "reschedule_event"){ ?>

	<iframe src="<?php echo $iframe_url; ?>" class="nylas_scheduling_page_iframe" width="100%" height="800px"  frameBorder="0"></iframe>

<?php }else{ ?>

	<iframe src="https://schedule.nylas.com/<?php echo $schedule_page_slug; ?>" class="nylas_scheduling_page_iframe" width="100%" height="800px"  frameBorder="0"></iframe>
<?php } ?>

<?php $this->load->view('includes/footer'); ?>