<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>
<!--<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>-->
<style>
.photo_gallery_page .delete_image{border: 1px solid #ededed;background: #ededed;text-align: center;padding: 2px;margin: 0px 2px;cursor:pointer;margin-bottom: 15px;margin-top: 2px;border-radius: 5px;background: #e62e04;color: #fff;border: #e62e04;box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;}
.photo_gallery_page .show_thumb_img .c_show_img,.photo_gallery_page .images_box .c_show_img{float: left;margin-right: 10px;margin-top: 10px;}
.photo_gallery_page .show_thumb_img{padding: 5px;padding-left: 0px;}
.photo_gallery_page .show_thumb_img img{border: 2px solid #efefef;height:100px; width:100px}
</style>

<script language="javascript">
$(window).load(function(){
	if($('.hidden_cb1').val() == 1){
		$('.carrer_opportunities_box').show();
		$('.carrer_opportunities_box .authorize').attr('required', 'required');
	}else{
		$('.carrer_opportunities_box').hide();
		$('.carrer_opportunities_box .authorize').removeAttr('required');
	}
})
$(document).ready(function(){

$(".form-light-holder .checkbox1").click(function(){

	if($(this).hasClass("check-on")){

		$(this).removeClass("check-on");

		$(this).addClass("check-off");

		$(this).parents(".form-light-holder").children(".hidden_cb1").val("0");
		
		$('.carrer_opportunities_box').hide();
		$('.carrer_opportunities_box .authorize').removeAttr('required');
	}

	else

	{

		$(this).removeClass("check-off");

		$(this).addClass("check-on");

		$(this).parents(".form-light-holder").children(".hidden_cb1").val("1");
		
		$('.carrer_opportunities_box').show();
		$('.carrer_opportunities_box .authorize').attr('required', 'required');
	}

})

})

</script>
<div class="az-content-body-left  advanced_page custom_full_page photo_gallery_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?php echo $title; ?> Page</h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
<div class="gen-holder">
	<div class="gen-panel-holder"  style="width: 100% !important;">
	<div class="gen-panel">
		
		<div class="panel-body">
		<div class="panel-body-holder">
		<div class="form-holder">

<form id="blog_form" action="" method="post" enctype="multipart/form-data">
<div class="mb-3 main-content-label page_main_heading"><?php echo $title; ?></div>

<div class="form-light-holder">
	<a id="published" class="checkbox1 <?php echo (!empty($detail) && $detail->is_display_gallery == 1) ? 'check-on' : 'check-off'; ?>"></a>

	<h1 class="inline">Gallery?</h1>

	<input type="hidden" value="<?php echo (!empty($detail) && $detail->is_display_gallery == 1) ? 1 : 0; ?>" name="is_display_gallery" class="hidden_cb1" />

</div>

<div class="carrer_opportunities_box">
	<div class="form-light-holder">
		<h1>Frontend Url</h1>
		<p style="color:#000000c4; font-size:15px;"><a href="<?php echo base_url().'gallery'; ?>" target="_blank" style="color:#000000c4"><?php echo base_url().'gallery'; ?></a></p>
	</div>
	
	<div class="form-light-holder">
		<h1>Title</h1>
		<input type="text" value="<?php echo !empty($detail) ? $this->query_model->getStrReplaceAdmin($detail->title) : '' ; ?>" name="title" id="title" class="field full_width_input authorize" placeholder="Enter Your Title Here" style=""/>	
	</div>
	
	<div class="form-light-holder ">
	<?php $gallery_layout_types = array('thumbnails'=>'Thumbnails','masonry' => 'Masonry'); ?>
		<h1>Layout for Gallery</h1>
		<select name="gallery_layout_type" class="field authorize">
		<option value="">-Select-</option>
		<?php  foreach($gallery_layout_types as $key => $gallery_layout_type){ ?>
			
				<option value="<?php echo $key; ?>" <?php echo (isset($detail->gallery_layout_type) && $detail->gallery_layout_type == $key) ? 'selected=selected' : '' ; ?>><?php echo $gallery_layout_type; ?></option>
			
		<?php } ?>
		</select>
	</div>
	
	<div class="form-light-holder  " style="overflow:auto;">
		<h1 style="padding-bottom: 5px;">Choose a Photo</h1>
			<div class="custom-file half_width_custom_file">
				<input type="file" field_name="1"  name="userfile" class="custom-file-input upload_img" id="customFile1"  accept="image/*" multiple />
				<label class="custom-file-label" for="customFile">Choose file</label>
			</div>
	</div>
	<div>
		<div class="show_thumb_img">
			<?php 
				if(!empty($selected_images)){
					$i = 1;
					foreach($selected_images as $selected_image){
						
						$img_url = base_url().'upload/photo_galleries/'.$selected_image->image;
			?>
				<div class="c_show_img show_img_<?php echo $i; ?>">
					<a href="<?php echo $img_url; ?>"><img src="<?php echo $img_url; ?>" width="100px"></a>
					<div class="delete_image" number="<?php echo $i; ?>"  file_name="<?php echo $selected_image->image; ?>" photo_gallery_id="<?php echo (!empty($detail) && !empty($detail->id)) ? $detail->id : 0; ?>">Delete</div>
					
					<input type="hidden" id="img_name_<?php echo $i; ?>" value="<?php echo $selected_image->image; ?>" name="photo_gallery[<?php echo $i; ?>]"  />
				</div>
				
			<?php
					$i++;
					}
				}
			?>
		
		</div>
	</div>
	<input type="hidden" class="total_single_image_upload" value="<?php echo !empty($selected_images) ? count($selected_images) : 0; ?>">
</div>
<div style="clear:both"></div>
<div class="form-white-holder" style="padding-bottom:20px;">
	<input type="submit" name="update" value="Save" class="btn-save" style="float:left;" />
</div>

</form>
		</div>
		</div>
		</div>
	</div>
	</div>

</div>
</div>
</div>
</div>


<script>

$('body').on('click',".delete_image", function(){
	var number = $(this).attr('number');
	var file_name = $(this).attr('file_name');
	var photo_gallery_id = $(this).attr('photo_gallery_id');
	$('.show_img_'+number).remove();
	
	 $.ajax({
				type:"POST",
				dataType : 'json',
				url: "<?php echo base_url().'admin/photo_gallery/ajax_request' ?>",
				data: {action: "delete_image",file_name:file_name,photo_gallery_id:photo_gallery_id},
				success: function(data){
					
				//location.reload();
			}
		});
});

// upload image by ajax
$('body').on('change','.upload_img',function(){ 
	//$('.show_thumb_img').html('');
	var new_number = $('.total_single_image_upload').val();
	
	for (var i = 0; i < $(this).get(0).files.length; ++i) {
		//form.append('userfiles[]', $(this).get(0).files[i]);
		var file = $(this)[0].files[i];
		var field_name = $(this).attr('field_name');
		var upload = new Upload(file);
		
		new_number = parseInt(new_number) + parseInt(i) + 1;
		//alert(new_number);
		$('.total_single_image_upload').val(new_number);
		
		var loading_img = "<?php echo base_url().'assets_admin/img/pre_loader.gif'; ?>";
		$('.show_thumb_img').prepend('<div class="c_show_img show_img_'+new_number+'"></div>');
		$('.show_img_'+new_number).html(' <span style="color:red">Uploading file. <br/>Please wait for the process to complete.</span><br/><img class="loading_img_gif" src="'+loading_img+'">');
		//return false;
		upload.doUpload(field_name,new_number);
	}
	
		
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
	
    return imageName;
};
Upload.prototype.doUpload = function (field_name,number) {
	
	var that = this;
    var formData = new FormData();

    // add assoc key values, this will be posts values
	//formData.append("_token", "{{ csrf_token() }}");
    formData.append("action", 'upload_image');
    formData.append("file", this.file, this.getName());
    formData.append("upload_file", true);
	
	//$("#"+field_name).val(this.getName());
	
    $.ajax({
        type: "POST",
		dataType : 'json',
        url: "<?php echo base_url().'admin/photo_gallery/ajax_request' ?>",
        xhr: function () {
            var myXhr = $.ajaxSettings.xhr();
            if (myXhr.upload) {
				myXhr.upload.addEventListener('progress', that.progressHandling, false);
            }
            return myXhr;
        },
        success: function (data) {
			//alert(field_name); return false;
			if(data.res == 1){
				var photo_gallery_id = 1;
				//$('.show_img_'+field_name).html('');
				var image_path = "<?php echo base_url().'upload/photo_galleries/' ?>";
				$('.show_img_'+number).html('<a href="'+image_path+data.result+'"><img src="'+image_path+data.result+'" width="100px"></a><input type="hidden" id="img_name_'+number+'" value="'+data.result+'" name="photo_gallery['+number+']"  /><div class="delete_image" number="'+number+'" file_name="'+data.result+'" photo_gallery_id="'+photo_gallery_id+'">Delete</div>');
				//$("#img_name_"+number).val(data.result);
			}else if(data.res == 2){
				alert(data.result);
			}
			//$("#"+field_name).val(data);
			$(this).find('.loading_img').html('');
        },
        error: function (error) {
			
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

</script>	
<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
