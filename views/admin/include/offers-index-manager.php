<!--<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>
 <script src="http://code.jquery.com/jquery-1.8.2.js"></script>
    <script src="http://code.jquery.com/ui/1.9.0/jquery-ui.js"></script>     -->
	<!--<script type="text/javascript" src="themes/global/js/tiny_mce/tiny_mce.js"></script>
	-->
	
	<script src="js/ckeditor_full/ckeditor.js"></script>

<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>	
	
<div class="az-content-body-left advanced_page custom_full_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?=$title?> Manager</h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">	
	
<div class="gen-holder">
		<div class="gen-panel">
			

<div class="panel-body">
<div class="panel-body-holder">
<div class="form-holder">

<div class="mb-3 main-content-label page_main_heading"><?=$title?> Manager</div>

<form action="<?=base_url()?>admin/offers/editStudentPageTitle" method="post">

<div class="form-light-holder">
    	<span class="field_title">Referral Rewards Head Title</span><br />
       <input type="text" name="title" required="" value="<?= !empty($page_title)? $page_title[0]->title:''; ?>"  class="field full_width_input" />&nbsp;
       <input type="hidden" name="id" value="6"  />
       <input type="hidden" name="redirect" value="admin/offers/view" />
</div>

<div class="form-new-holder">
    	<input type="submit" name="update" value="Update" class="btn-save" />
</div>

</form>
</div>				
</div>

</div>
</div>
<script language="javascript">
$(document).ready(function(){
$(".form-light-holder .checkbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$(this).parents(".form-light-holder").children(".hidden_cb").val("0");
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$(this).parents(".form-light-holder").children(".hidden_cb").val("1");
	}
})
})
</script>


<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->
<h1 > &nbsp;&nbsp; </h1>


<div class="program_full_detail page-section new_lisiting_block default_template" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label" >Active Rewards</div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div>
					
				</div>
<?php 
	$rewards = array();
	if(!empty($staff)){
		foreach($staff as $index=> $staff){
			
			$cr_date=date('Y-m-d',time());
			if($staff->expire < $cr_date){
				$rewards['expired_rewards'][$staff->id] = $staff;
			}else{
				$rewards['active_rewards'][$staff->id] = $staff;
			}
		}
	}
	
  ?>
								  
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							<div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5">Active Rewards</h4>
								  <p>You have 
								  
								  <span class="total_alternating_full_width_row"><?php echo (isset($rewards['active_rewards']) && !empty($rewards['active_rewards'])) ? count($rewards['active_rewards']) : 0; ?></span>
								  entries</p>
								</div>
								<div>
								 <a href="admin/<?=$link_type?>/add" class="button_class btn btn-indigo ">Add Referral Reward</a>
								</div>
							  </div>
<?php 
	$muuri_board_cls = '';
	if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ 
		
		$muuri_board_cls = 'board-item muuri-item muuri-item-shown ';
?>			
			<div class=" filter-cont muuri_sort" style="text-align: center; width:auto">
<ul class="board muuri alternating_full_width_row"  style="width: auto;" table_name="tbloffers">
  <div class="" >
        <div class="board-column-content" >
<?php }else { ?>							  
			<ul class="ajax_record_sortable alternating_full_width_row"  table_name="tbloffers" >
<?php } ?>
<?php
	$sr_testimonials=0; 
					
	if(isset($rewards['active_rewards']) && !empty($rewards['active_rewards'])):
	 foreach($rewards['active_rewards'] as $row):
	 $sr_testimonials++;
	?>


					<li   id="menu_<?=$row->id?>" class="<?php echo $muuri_board_cls; ?> full_width_row_<?=$row->id?> az-contact-info-header" record_id="<?=$row->id?>">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$sr_testimonials?>. </div>
								
								<img src="<?php echo !empty($row->photo) ? $row->photo : base_url().'assets_admin/img/no-image.png'?>" class="list_img">	
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?=$row->name;?> </a></h4>
								
							</div>
							<div class="manager-item-opts">
						<nav class="nav">
							 
							  <a href="admin/<?=$link_type;?>/edit/<?=$row->id;?>" class="badge badge-primary">Edit</a>
							  
									<a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbloffers" item_title="<?=$row->name;?>" section_type="full_width">Delete</a>
									
								<!--	<a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="tbloffers"  is_new="0">
								<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->published == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->published == 1) ? 0 : 1;?>"><span></span>
								<input type="hidden" name="publish_type" value="<?php echo ($row->published == 1) ? 0 : 1;?>" class="publish_type" />
								</div></a> --->
						</nav>



							</div>
						</div>
					</li>
<?php endforeach;?>								

<?php else: ?>

<?php endif;?>

<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>
        </div>
      </div>
	  </ul>
	  </div>
<?php }else{ ?>
</ul>
<?php } ?>
						
				</div>
			</div>
		</div>
		
</div>


<div class="program_full_detail page-section new_lisiting_block default_template" id="AlternatingLittleRows">

				<div class="mb-3 main-content-label" >Expired Rewards</div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<!--<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div> -->
					
				</div>
								  
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							<div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5">Expired Rewards &nbsp; &nbsp; &nbsp; </h4>
								  <p>  You have 
								  
								  <span class="total_alternating_little_row"><?php echo (isset($rewards['expired_rewards']) && !empty($rewards['expired_rewards'])) ? count($rewards['expired_rewards']) : 0; ?></span>
								  entries</p>
								</div>
								
							  </div>
<?php 
	$muuri_board_cls = '';
	if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ 
		
		$muuri_board_cls = 'board-item muuri-item muuri-item-shown ';
?>			
			<div class=" filter-cont muuri_sort_2" style="text-align: center; width:auto">
<ul class="board board_2 muuri alternating_little_row"  style="width: auto;" table_name="tbloffers">
  <div class="" >
        <div class="board-column-content" >
<?php }else { ?>							  
			<ul class="ajax_record_sortable_little alternating_little_row"  table_name="tbloffers" >
<?php } ?>
<?php
	$sr_testimonials=0; 
					
	if(isset($rewards['expired_rewards']) && !empty($rewards['expired_rewards'])):
	 foreach($rewards['expired_rewards'] as $row):
	 $sr_testimonials++;
	?>


					<li   id="menu_<?=$row->id?>" class="<?php echo $muuri_board_cls; ?> little_row_<?=$row->id?> az-contact-info-header" record_id="<?=$row->id?>">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$sr_testimonials?>. </div>
								
								<img src="<?php echo !empty($row->photo) ? $row->photo : base_url().'assets_admin/img/no-image.png'?>" class="list_img">		
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?=$row->name;?> </a></h4>
								
							</div>
							<div class="manager-item-opts">
						<nav class="nav">
							 
							  <a href="admin/<?=$link_type;?>/edit/<?=$row->id;?>" class="badge badge-primary">Edit</a>
							  
									<a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbloffers" item_title="<?=$row->name;?>" section_type="little_row">Delete</a>
									
								<!--	<a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="tbloffers"  is_new="0">
								<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->published == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->published == 1) ? 0 : 1;?>"><span></span>
								<input type="hidden" name="publish_type" value="<?php echo ($row->published == 1) ? 0 : 1;?>" class="publish_type" />
								</div></a> --->
						</nav>



							</div>
						</div>
					</li>
<?php endforeach;?>								

<?php else: ?>

<?php endif;?>

<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>
        </div>
      </div>
	  </ul>
	  </div>
<?php }else{ ?>
</ul>
<?php } ?>

		
						
						
				</div>
			</div>
		</div>
		
</div>





</div>	


	</div>			

		
</div>
</div>
</div>
</div>
<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />	

<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>
<script src="<?=base_url();?>assets_admin/js/muuri.min.js"></script>
<script src="<?=base_url();?>assets_admin/js/muuri_list_multiple_sortable.js"></script>
<script src="<?=base_url();?>assets_admin/js/muuri_list_multiple_sortable_2.js"></script>
<?php } ?>

