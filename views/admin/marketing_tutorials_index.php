<?php $this->load->view("admin/include/header"); ?>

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

	<div class="gen-panel-holder"  style="width: 100% !important;">


<div class="program_full_detail page-section new_lisiting_block default_template onlinedojo_videos_list" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label" ><?=$title?></div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div>
					
				</div>
				
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							<div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5"><?=$title_cat1?></h4>
								  <p>You have <span class="total_alternating_full_width_row_onlinedojo_album"><?php echo (isset($albums['video_tutorials']) && !empty($albums['video_tutorials'])) ? count($albums['video_tutorials']) : 0; ?></span> entries</p>
								</div>
								<div>
								 <a href="admin/<?=$album_link_type;?>/add_course" class="button_class btn btn-indigo ">Add Course</a>
								 &nbsp;&nbsp;&nbsp;
								 <a href="admin/<?=$album_link_type;?>/add" class="button_class btn btn-indigo ">Add Video Album</a>
								</div>
							  </div>
<?php 
	$muuri_board_cls = '';
	if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ 
		
		$muuri_board_cls = 'board-item muuri-item muuri-item-shown ';
?>			
			<div class=" filter-cont muuri_sort" style="text-align: center; width:auto">
<ul class="board muuri alternating_full_width_row"  style="width: auto;" table_name="tbl_marketing_tutorial_galleryname">
  <div class="" >
        <div class="board-column-content" >
<?php }else { ?>							  
			<ul class="ajax_record_sortable alternating_full_width_row"  table_name="tbl_marketing_tutorial_galleryname" >
<?php } ?>
			<?php
			$sr_testimonials=0; 
							
			if(isset($albums['video_tutorials']) && !empty($albums['video_tutorials'])):
			 foreach($albums['video_tutorials'] as $row): 
			 $sr_testimonials++;
			
			 
			/* $marketing_tutorial_cat_name =  '';
			if(!empty($row->marketing_tutorial_cat)){
				$this->db->select(array('cat_id','cat_name'));
				$marketing_tutorial_cat = $this->query_model->getBySpecific('tblcategory','cat_id',$row->marketing_tutorial_cat);
				$marketing_tutorial_cat_name = !empty($marketing_tutorial_cat) ? $marketing_tutorial_cat[0]->cat_name : '';
			}*/
			
			?>


					<li   id="menu_<?=$row->id?>" class="<?php echo $muuri_board_cls; ?> full_width_row_<?=$row->id?> az-contact-info-header" record_id="<?=$row->id?>">
					
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$sr_testimonials?>. </div>
								
									
								<img src="<?php echo base_url().'upload/class_schedule/'.$row->cover_img; ?>" class="list_img">	
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" >
								<?=character_limiter($row->album, 15);?>							
								</a>
								
								</h4>
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							 <!--<span class="created_date"> <?php echo $marketing_tutorial_cat_name; ?> </span>-->
							 
							 <label class="rdiobox">
							 <input type="radio" name="is_featured[<?=$row->marketing_tutorial_cat;?>]" class="is_featured checkboxFeatured<?=$row->id?>"  <?php echo($row->is_featured == 1) ? 'checked=checked' : '';  ?> number="<?=$row->id;?>" marketing_tutorial_cat="<?=$row->marketing_tutorial_cat;?>" value="1"/><span>&nbsp; Featured &nbsp; </span></label>
								
							<?php $edit_btn = ($row->type == "course") ? 'edit_course' : 'edit'; ?>
							  <a href="admin/<?=$album_link_type."/".$edit_btn."/".$row->id."/26"; ?>" class="badge badge-primary">Add <?=$this->uri->segment(4) == 25 ? "Photos": "Videos";?></a>
							  
							  <a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbl_marketing_tutorial_galleryname" item_title="<?=$row->album;?>" section_type="full_width_row_onlinedojo_album">Delete</a>
									
							  <a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="tbl_marketing_tutorial_galleryname"  is_new="0">
								<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->published == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->published == 1) ? 0 : 1;?>"><span></span>
								<input type="hidden" name="publish_type" value="<?php echo ($row->published == 1) ? 0 : 1;?>" class="publish_type" />
								</div></a>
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


<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->
<h1 > &nbsp;&nbsp; </h1>


<div class="program_full_detail page-section new_lisiting_block default_template" id="AlternatingFullWidth">

				
				
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							<div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5"><?=$title_cat2?></h4>
								  <p>You have <span class="total_alternating_full_width_row_onlinedojo_album"><?php echo (isset($albums['marketing_resources']) && !empty($albums['marketing_resources'])) ? count($albums['marketing_resources']) : 0; ?></span> entries</p>
								</div>
								<div>
								 <a href="admin/<?=$album_link_type;?>/add" class="">&nbsp;</a>
								</div>
							  </div>

<?php 
	$muuri_board_cls = '';
	if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ 
		
		$muuri_board_cls = 'board-item muuri-item muuri-item-shown ';
?>			
			<div class=" filter-cont muuri_sort_2" style="text-align: center; width:auto">
<ul class="board board_2 muuri alternating_full_width_row"  style="width: auto;" table_name="tbl_marketing_tutorial_galleryname">
  <div class="" >
        <div class="board-column-content" >
<?php }else { ?>							  
			<ul class="ajax_record_sortable alternating_full_width_row"  table_name="tbl_marketing_tutorial_galleryname" >
<?php } ?>
			<?php
			$sr_testimonials=0; 
							
			if(isset($albums['marketing_resources']) && !empty($albums['marketing_resources'])):
			 foreach($albums['marketing_resources'] as $row): 
			 $sr_testimonials++;
			
			 
			/* $marketing_tutorial_cat_name =  '';
			if(!empty($row->marketing_tutorial_cat)){
				$this->db->select(array('cat_id','cat_name'));
				$marketing_tutorial_cat = $this->query_model->getBySpecific('tblcategory','cat_id',$row->marketing_tutorial_cat);
				$marketing_tutorial_cat_name = !empty($marketing_tutorial_cat) ? $marketing_tutorial_cat[0]->cat_name : '';
			}*/
			
			?>


					<li   id="menu_<?=$row->id?>" class="<?php echo $muuri_board_cls; ?> full_width_row_<?=$row->id?> az-contact-info-header" record_id="<?=$row->id?>">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$sr_testimonials?>. </div>
								
								<img src="<?php echo base_url().'upload/class_schedule/'.$row->cover_img; ?>" class="list_img">	
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" >
								<?=character_limiter($row->album, 15);?>							
								</a>
								
								</h4>
								
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							 <!--<span class="created_date"> <?php echo $marketing_tutorial_cat_name; ?> </span> -->
							 
							 <label class="rdiobox">
							 <input type="radio" name="is_featured[<?=$row->marketing_tutorial_cat;?>]" class="is_featured checkboxFeatured<?=$row->id?>"  <?php echo($row->is_featured == 1) ? 'checked=checked' : '';  ?> number="<?=$row->id;?>" marketing_tutorial_cat="<?=$row->marketing_tutorial_cat;?>" value="1"/><span>&nbsp; Featured &nbsp; </span></label>
								
							<?php $edit_btn = ($row->type == "course") ? 'edit_course' : 'edit'; ?>
							  <a href="admin/<?=$album_link_type."/".$edit_btn."/".$row->id."/26"; ?>" class="badge badge-primary">Add <?=$this->uri->segment(4) == 25 ? "Photos": "Videos";?></a>
							  
							  <a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbl_marketing_tutorial_galleryname" item_title="<?=$row->album;?>" section_type="full_width_row_onlinedojo_album">Delete</a>
									
							  <a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="tbl_marketing_tutorial_galleryname"  is_new="0">
								<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->published == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->published == 1) ? 0 : 1;?>"><span></span>
								<input type="hidden" name="publish_type" value="<?php echo ($row->published == 1) ? 0 : 1;?>" class="publish_type" />
								</div></a>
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
<input type="hidden" name="mod_type" value="<?=$album_link_type;?>" id="mod_type_album" />



<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>
<script src="<?=base_url();?>assets_admin/js/muuri.min.js"></script>
<script src="<?=base_url();?>assets_admin/js/muuri_list_multiple_sortable.js"></script>
<script src="<?=base_url();?>assets_admin/js/muuri_list_multiple_sortable_2.js"></script>
<?php } ?>

<?php $this->load->view("admin/include/footer");?>

<script>

$(document).ready(function(){
	
	$('body').on('keyup','.required_field', function(){
		var check = $(this).val();
		if(check == '') {
			$(this).css('border','1px solid red');
		}else{
			$(this).css('border','1px solid rgb(223,223,223)');
		}
	});
	
	$('body').on('change','.required_field', function(){
		var check = $(this).val();
		if(check == '') {
			$(this).css('border','1px solid red');
		}else{
			$(this).css('border','1px solid rgb(223,223,223)');
		}
	});
	
	
	
	$('body').on('click','.move_video_item', function(){
		
		$("#popupMoveVideoItem").modal('show');
		
		var move_video_type = $(this).attr('move_video_type');
		var video_id = $(this).attr('video_id');
		
		$('#move_video_type').val(move_video_type);
		$('#video_id').val(video_id);
	})
	
	
	$('body').on('click','.update_move_item', function(){
		
		$('.form_error_msg').hide();
		var error = 0;
		$.each($('.required_field'),function(){
			var check = $(this).val();
			if(check == '') {
				$(this).css('border','1px solid red');
				error = 1;
			}
		})
		
		if(error == 0){
			 $( "#moveVideoItemForm" ).submit();
		}else{
			$('.form_error_msg').show();
		}
	})	
	
	$(".is_featured").click(function(){
				
		var album_id = $(this).attr("number");
		var marketing_tutorial_cat = $(this).attr("marketing_tutorial_cat");
				
			var mod_type = $("#mod_type").val().toLowerCase();
			
			$.ajax({ 					
			type: 'POST',						
			url: 'admin/'+mod_type+'/selectFeaturedAlbum',						
			data: { album_id :album_id,marketing_tutorial_cat:marketing_tutorial_cat}					
			}).done(function(msg){ 
			
				/*$('#responsePopup').modal('show');
				$('#responsePopup').find('.action_response_msg').html('Successfully changed main theme.');
				setTimeout(function() {
					$('#responsePopup').modal('hide');
					window.location.href= "admin/themes/view";
					}, 3000);*/
					
					
			});		
		
		});
				
})

</script>

<div id="popupMoveVideoItem" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title">Move Video</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		 <form action="admin/onlinedojo_video_albums/moveOnlineDojoVideos" method="post" id="moveVideoItemForm">
          <div class="modal-body edit-form">
            <div class="row row-xs align-items-center">
					<div class="col-md-12 mg-t-5 mg-md-t-0">
						<h1>Video Albums</h1>
						<?php 
							$this->db->where("category", 26);
							$this->db->select(array('id','album'));
							$albums = $this->query_model->getbyTable("tbl_marketing_tutorial_galleryname");
						?>
						<?php if(!empty($albums)){ ?>
						<select class="field required_field" name="album_id">
							<option value="">-- Select video album -- </option>
							<?php foreach($albums as $album){  ?>	
								<option value="<?php echo $album->id ?>"><?php echo $album->album ?></option>
							<?php } ?>
						</select>
						<?php } ?>
						
						 <input type="hidden" name="move_video_type" id="move_video_type"  value="video_to_album">
						 <input type="hidden" name="video_id" id="video_id"  value="0">
					</div>
					
					
				</div>
				
				
		
          </div>
          <div class="modal-footer">
			<div class=" form_error_msg" style="display:none">Please select any video ablum..</div>
			<a href="javascript:void(0)" class="btn btn-indigo update_move_item">Save</a>
          </div>
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->