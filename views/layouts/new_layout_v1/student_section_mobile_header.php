<?php 
	$this->db->select(array('hide_window','url_call_to_action','window','call_to_action'));
	$student_site_settings = $this->query_model->getbyTable("tblsite");
	
	$this->db->where('id',1);
	$student_multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
	
	$this->db->select('id');
	$this->db->where("published", 1);
	$this->db->order_by("pos","asc");
	$student_allLocations = $this->query_model->getbyTable("tblcontact");
	
	$this->db->select(array('address','suite','city','state','zip'));
	$student_mainLocation = $this->query_model->getMainLocation("tblcontact");
	
	
?>

<div class="mobile-contact">
  <div class="container  small-container">
    <div class="row ">
      <div class="col-sm-12 text-center"> <span class="no"><?php echo $this->query_model->getStaticTextTranslation('student_section'); ?></span>
      </div>
      </div>
	  <div class="row custom-row">
	  <div class="col-sm-12" style="padding:0px">
          <?php if($student_site_settings[0]->hide_window != 'hide'): ?>
            
				
				<a class=" custom-default-btn-top"  href="<?php echo $this->query_model->getTrialOfferUrl($student_site_settings[0]->url_call_to_action); ?>" target="<?php if($student_site_settings[0]->window == 'new'): echo '_blank'; endif; ?>"> 
				<?php $this->query_model->getStrReplace($student_site_settings[0]->call_to_action); ?></a> 
				
			<?php endif; ?>
			
			<?php if($student_multiLocation[0]->field_value == 1 ){ ?>
				<a class="custom-default-btn-top" href="javascript:void(0);"  target="_blank"> <i class="fa fa-map-marker"></i> <?php echo ' '.count($student_allLocations).' '.$this->query_model->getStaticTextTranslation('locations'); ?></a>
			<?php } else{ ?>
			<a class="custom-default-btn-top" href="<?php echo  $this->query_model->getFindUs($student_mainLocation[0]->address,$student_mainLocation[0]->suite,$student_mainLocation[0]->city,$student_mainLocation[0]->state,$student_mainLocation[0]->zip); ?>"  target="_blank"> <i class="fa fa-map-marker"></i> <?php echo $this->query_model->getStaticTextTranslation('find_us'); ?> </a>
			<?php } ?>
			 
        </div>
    </div>
    </div>
</div>