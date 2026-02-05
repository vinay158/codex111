<?php $this->load->view("admin/include/header"); ?>

<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>
<script src="js/ckeditor_full/ckeditor.js"></script>
<script>
	$(document).ready(function(){
		 CKEDITOR.replace(  'description', 
									{ customConfig : 'mini_half_configy.js' }
							);
	
	});
</script>

<div class="az-content-body-left advanced_page custom_full_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title">Course: <?=$course_detail[0]->album?></h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
	  

<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">


<div class="program_full_detail page-section new_lisiting_block default_template onlinedojo_videos_list" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label" >Course: <?=$course_detail[0]->album?></div>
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
								  <p>You have <span class="total_alternating_full_width_row_onlinedojo_album"><?php echo (isset($albums) && !empty($albums)) ? count($albums) : 0; ?></span> entries</p>
								</div>
								<div>
								<a href="<?php echo base_url().'admin/marketing-tutorials' ?>"  class="button_class btn btn-indigo ">Back to Marketing Tutorials</a> &nbsp;  &nbsp; 
								 <a href="javascript:void(0)" class="button_class btn btn-indigo"   data-toggle="modal" data-target="#popupEditAlbumInfo" >Edit Course Info</a> &nbsp;  &nbsp;
								 
								<a href="admin/<?=$album_link_type;?>/add?course_id=<?php echo $course_detail[0]->id ?>" class="button_class btn btn-indigo ">Add Video Album</a>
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
							
			if(isset($albums) && !empty($albums)):
			 foreach($albums as $row): 
			 $sr_testimonials++;
			
			?>


					<li   id="menu_<?=$row->id?>" class="<?php echo $muuri_board_cls; ?> full_width_row_<?=$row->id?> az-contact-info-header" record_id="<?=$row->id?>">
					
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$sr_testimonials?>. </div>
								
									
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" >
								<?=character_limiter($row->album, 15);?>							
								</a>
								
								</h4>
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							 
							
							  <a href="admin/<?=$album_link_type."/edit/".$row->id."/26"; ?>?course_id=<?php echo $course_detail[0]->id ?>" class="badge badge-primary">Add <?=$this->uri->segment(4) == 25 ? "Photos": "Videos";?></a>
							  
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

<input type="hidden" name="mod_type" value="<?=$album_link_type;?>" id="mod_type_album" />



<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>
<script src="<?=base_url();?>assets_admin/js/muuri.min.js"></script>
<script src="<?=base_url();?>assets_admin/js/muuri_list_multiple_sortable.js"></script>
<?php } ?>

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
	
	
	$('body').on('click','.update_album_info_submit', function(){
		
		var published = $('.required_mapping_fields_checkbox').attr('checkbox_value');
		
		var full_desc = CKEDITOR.instances['description'].getData();
		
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
			var formData = $('#editAlbumPopupForm').serialize();
			
			$.ajax({ 					
				type: 'POST',						
				url : 'admin/marketing_tutorial_albums/ajax_update_album_info',
				dataType : 'json',
				data: { formData : formData,full_desc:full_desc,published: published}					
				}).done(function(data){ 
				
				if(data.res == 1){
					
					$('#popupEditAlbumInfo').modal('hide');
						
					$('#responsePopup').find('.action_response_msg').html('Successfully updated!');
					
					$('#responsePopup').modal('show');
					setTimeout(function() {$('#responsePopup').modal('hide');}, 3000);
					
				}
			});
			
		}else{
			$('.form_error_msg').show();
		}
		
	})
	
	
	
// upload image by ajax
$('body').on('change','.programImage',function(){
	
	var file = $(this)[0].files[0];
	var field_name = $(this).attr('field_name');
	var upload = new Upload(file);
	
	upload.doUpload(field_name);
		
})



	var Upload = function (file) {
    this.file = file;
};

Upload.prototype.getType = function() {
    return this.file.type;
};
Upload.prototype.getSize = function() {
    return this.file.size;
};
Upload.prototype.getName = function() {
	var uniqueNumber = new Date().getTime(); 
	var imageName = uniqueNumber+this.file.name;
	//alert(imageName+'==>'+uniqueNumber);
    return imageName;
};
Upload.prototype.doUpload = function (field_name) {
	$('.save_full_row_add_btn').css("pointer-events", "none");
	$('.upload_img_pre_loader').show();
	
    var that = this;
    var formData = new FormData();

    // add assoc key values, this will be posts values
    formData.append("file", this.file, this.getName());
    formData.append("upload_file", true);
	
	//$("#"+field_name).val(this.getName());
	
    $.ajax({
        type: "POST",
        url: "admin/marketing_tutorial_albums/ajaxSaveAlbumCoverImage",
        xhr: function () {
            var myXhr = $.ajaxSettings.xhr();
            if (myXhr.upload) {
				myXhr.upload.addEventListener('progress', that.progressHandling, false);
            }
            return myXhr;
        },
        success: function (data) {
			$("#"+field_name).val(data);
			$('#img_album_cover').show();
			$('#delete_cover_img').hide();
			$('#img_album_cover').find('img').css('margin-bottom','70px');
			$('#img_album_cover').find('img').attr('src',"<?php echo base_url().'upload/class_schedule/' ?>"+data);
			//$('.upload_img_pre_loader').hide();
			//$('.save_full_row_add_btn').css("pointer-events", "all");
			
        },
        error: function (error) {
			//$('.upload_img_pre_loader').show();
			//$('.save_full_row_add_btn').css("pointer-events", "none");
			//$('.saveProgramButton').removeAttr("disabled");
            // handle error
        },
        async: true,
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        timeout: 60000
    });
};

Upload.prototype.progressHandling = function (event) {
	
    
};
	
	
				
})

</script>

<?php $this->load->view("admin/include/footer");?>





<div id="popupEditAlbumInfo" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title">Edit Course</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="" method="post" id="editAlbumPopupForm"  enctype="multipart/form-data" >
		  <?php if(!empty($details)): ?>
			<?php foreach($details as $details):?>
          <div class="modal-body edit-form">
            <div class="row row-xs align-items-center">
				<div class="col-md-12 mg-t-5 mg-md-t-0"><div class=" form_error_msg" style="display:none">Please fill required fields..</div></div>
					<div class="col-md-12 mg-t-5 mg-md-t-0">
						<h1>Album Title</h1>
						<input type="text" name="title" id="dupcat_program_title" class="field full_width_input required_field" value="<?=$details->album?>">
						<input type="hidden" value="<?=$details->id?>" name="id_of_album" id="album_id" />
						<input type="hidden" value="<?=$details->cover?>" name="cover_of_album" id="album_cover" />
					</div>
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<h1>Category</h1>
						<select name="category" id="category" class="field display_none">
						<?php foreach($cat as $cat):  	
						if($cat->cat_id != 25){ ?>
						<option <?php if($details->category == $cat->cat_id) echo "selected='selected'" ;?> value="<?=$cat->cat_id?>"><?=$cat->cat_name?></option>
						<?php } endforeach;?>
						</select>
						
						<?php 
							$this->db->select(array('cat_id','cat_name','cat_type'));
							$marketing_tutorial_cat = $this->query_model->getBySpecific('tblcategory','cat_type','marketing_tutorials');
						?>
						<select name="marketing_tutorial_cat" id="category" class="field" required="required">
						<?php 
							foreach($marketing_tutorial_cat as $cat):
						?>
						<option value="<?=$cat->cat_id?>"  <?php if($details->marketing_tutorial_cat == $cat->cat_id) echo "selected='selected'" ;?>><?=$cat->cat_name?></option>
								<?php  endforeach;?>
						</select>
						
					</div>
					<div class="col-md-12 mg-t-5 mg-md-t-0 welcome_video_image">
						<h1 >Album Cover Image</h1>
						<div class="custom-file half_width_custom_file">
							<!--<input type="file" name="custom_video_thumbnail" class="custom-file-input" id="customFile1" accept="image/*" />
						<label class="custom-file-label" for="customFile">Choose file</label></div> -->
						
						<input type="file" name="userfile" field_name="cover_img" class="programImage custom-file-input" id="customFileAltImg" accept="image/*"  />
								
						<label class="custom-file-label" for="customFile">Choose file</label>
					
					
						
					
						<div id="img_album_cover" style="display:<?php echo !empty($details->cover_img) ? 'block' : 'none'; ?>">
							<img style="width: 100px; clear:both;" src="<?php echo base_url().'upload/class_schedule/'.$details->cover_img; ?>" class="">
							<br/>
							<input name="custom_cover_img" id="cover_img" class="old_custom_cover_img" value="<?php echo $details->cover_img; ?>" type="hidden" />
						
							<a href='javascript:void(0);' class='delete_image_btn_new' id='delete_cover_img' number="<?php echo $details->id; ?>">Delete image</a>
						</div>
					</div>
					</div>
					
					<div class="col-md-12 mg-t-5 mg-md-t-0">
						<h1>Description</h1>
						<textarea name="text" class="ckeditor" id="description" ><?=$details->desc;?></textarea>
					</div>
					
					<h1>&nbsp;</h1>
					<div class="col-md-12 mg-t-5 mg-md-t-0  mobile_on_off_btn">
						<a id="published" class="checkbox required_mapping_fields_checkbox publish_checkbox <?php if($details->published == 1) echo "check-on"; else echo "check-off";?>" checkbox_value="<?=$details->published;?>"></a>
						<h1 class="inline">Publish This</h1>
						<input type="hidden" value="<?=$details->published;?>" name="published" class="hidden_cb" />
					</div>
					
					
				</div>
				<input type="hidden" name="action" value="update_album_info">
				<input type="hidden" name="item_id" id="edit_album_id" value="">
				<input type="hidden" name="table_name" id="edit_album_table_name" value="">
				<input type="hidden" name="type" id="" value="course">
          </div>
		  
		  <?php endforeach;?>
		<?php endif;?>
          <div class="modal-footer">
			<div class=" form_error_msg" style="display:none">Please fill required fields and save again..</div>
            <a href="javascript:void(0)" class="btn btn-indigo update_album_info_submit">Save</a>
          </div>
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
