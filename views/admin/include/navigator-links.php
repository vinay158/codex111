<?php
 if($this->session->userdata("user_level") == 1) {
	$is_master_admin = true;
} else {
	$is_master_admin = false;	
}


	$redirect_url = isset($_SERVER['REDIRECT_QUERY_STRING']) ? $_SERVER['REDIRECT_QUERY_STRING'] : '';  
	
	
	if(!empty($redirect_url)){
		
		$redirect_url = ltrim($redirect_url, '/');
		//echo $redirect_url.'=>';
		$replaceArr = array('/view/22','/view/27','/view/26','/view/60','/view/1');
		
		$notReplacedArr = array('admin/offers/view','admin/form_modules/view','admin/form_instances/view');
		if (in_array($redirect_url, $notReplacedArr)) {
			
		}elseif(strpos($redirect_url, 'admin/dojocart') !== false) {
			$redirect_url = str_replace('/view','/index',$redirect_url);
		}elseif(strpos($redirect_url, 'admin/page') !== false) {
			$redirect_url = str_replace('/view','/index',$redirect_url);
		}elseif(strpos($redirect_url, 'admin/form_emailsignatures') !== false) {
			$redirect_url = str_replace('/add','',$redirect_url);
		}elseif($redirect_url == "admin"){
			$redirect_url = "admin/dashboard";
		}else{
			if($redirect_url != "admin/school/view" && $redirect_url != "admin/albums/view"){
				$replaceArr[] = '/view';
			}
		}
		
		$redirect_url = str_replace($replaceArr,'',$redirect_url);
	}
	
	//echo $redirect_url; die;
	
?>
<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="<?=base_url();?>assets_admin/js/admin_development.js"></script>-->
	
    <?php $is_kanban_lead_page =  $this->query_model->is_kanban_lead_page(); ?>
    <div class="az-sidebar <?php echo ($is_kanban_lead_page == 1) ? 'kanban-sidebar' : ''; ?>" >

      <div class="az-sidebar-header">

        <a href="<?=base_url();?>admin" class="az-logo sidebar-hide"><img src="<?=base_url();?>assets_admin/img/logo.png" alt=""></a>
        <a href="<?=base_url();?>admin" class="az-logo az-logo-text sidebar-show"></a>

      </div><!-- az-sidebar-header -->

      <div class="custom_site_name site-name  sidebar-hide">
	  <?php 
			$this->db->select('meta_school_name');
			$meta_varlible_school = $this->query_model->getBySpecific('tblmetavariable','id',1); 
		?>
        <span> Website Control Center </span>
      </div>
	   <div class="greybgsidebar site-name  sidebar-hide">
	  <?php 
			$this->db->select('meta_school_name');
			$meta_varlible_school = $this->query_model->getBySpecific('tblmetavariable','id',1); 
		?>
        <span> <?php echo $meta_varlible_school[0]->meta_school_name ?> </span>
      </div>

       <div class="az-sidebar-body">

        <ul class="nav">

          <!--<li class="nav-label sidebar-hide">Main Menu </li> -->
			
			
		   <?php cms_menu(0, 7, $this->session->userdata('userid'), $this->session->userdata('user_level'),'nav-link '); ?>
		   
        

        </ul><!-- nav -->

      </div><!-- az-sidebar-body -->

    </div><!-- az-sidebar -->
	
	<input type="hidden" id="cms_redirect_url" value="<?php echo $redirect_url; ?>">
	
	<?php 
		 $is_mobile_and_tablet_nav =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
		 $is_tablet_device_nav =  $this->query_model->detectUserAgentDevice('tablet', ''); 
		 
		 if($is_mobile_and_tablet_nav == 1 || $is_tablet_device_nav == 1){
	?>
	<script>
		$(document).ready(function(){
			$('body').on('click','.cms_menu_url',function(){
				
						
						$.ajax({

								url : 'admin/dashboard/ajax_click_rightside_tab',
								type : 'POST',
								data :{session_type : "delete_session",action: 'create_session_left_side_tab'},
								success:function(data){
									
									//setTimeout("window.location.href='"+view_url+"'",1000);
									
								}

						});
						
					})
			})
	</script>
		 <?php }?>
