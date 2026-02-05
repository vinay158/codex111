<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>
<!--<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>-->
<script src="js/ckeditor_full/ckeditor.js"></script>
<script>
	$(document).ready(function(){
		
	var uploadUrl = '<?php echo base_url(); ?>js/ckfinder/core/connector/php/connector.php?command=QuickUpload';

			var config = {
				 
				customConfig : '',
				// Add the required plugin
			   
				language: 'eg',
				uiColor: '#FAFAFA',
				height : 300,
				autoGrow_onStartup : true,
				extraPlugins : 'simpleuploads,oembed,lineheight',
				line_height : "8px;9px;10px;11px;12px;14px;16px;18px;20px;22px;24px;26px;28px;36px;48px;72px;",
				allowedContent : true,
				
				// Required config to tell CKEditor what's the script that will process uploads
				filebrowserUploadUrl : uploadUrl + '&type=Files',
				filebrowserImageUploadUrl : uploadUrl + '&type=Images',
				toolbar :	// Sample toolbar
				[
					{ name: 'document',    items : [ 'Source' ] },
					{ name: 'clipboard',   items : [  'Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
					{ name: 'editing', items : [ 'Scayt' ] },
					{ name: 'links', items : [ 'Link', 'Unlink', 'Anchor' ] },
					'/',
					{ name: 'basicstyles', items : [ 'Bold', 'Italic', 'Underline',  '-', 'RemoveFormat'] },
					{ name: 'paragraph', items : ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'] },
					'/',
					{ name: 'styles', items : ['Styles', 'Format', 'Font', 'FontSize','lineheight'] },
					{ name: 'colors', items : [ 'TextColor', 'BGColor'] },
					{ name: 'insert',      items : ['Image', 'Link','oembed',  'addFile', 'addImage' ] },
					{ name: 'tools',       items : [ 'Maximize', 'ShowBlocks'  ] }
				],

				// Define the file extensions (whitelist) that are allowed to upload.
				// This is a client side check. You must do the same validation on your server.
				// By default CKEditor doesn't implement this kind of check, so users can waste time and bandwith uploading files only to get an error message later
				// So setting this correctly can help your users greatly
				simpleuploads_acceptedExtensions : '7z|avi|csv|doc|docx|flv|gif|gz|gzip|jpeg|jpg|mov|mp3|mp4|mpc|mpeg|mpg|ods|odt|pdf|png|ppt|pxd|rar|rtf|tar|tgz|txt|vsd|wav|wma|wmv|xls|xml|zip'
			};

			CKEDITOR.replace( 'ckeditor_full', config );
	
	
		/*CKEDITOR.replace(  'ckeditor_full',
									{  customConfig : 'config.js' }
						);*/
				
	});
</script>
<div class="az-content-body-left  advanced_page custom_full_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title">Edit: <?php echo $title; ?></h2>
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
<div class="mb-3 main-content-label page_main_heading">Edit: <?php echo $title; ?></div>
<div class="form-light-holder">
	<h1>Title</h1>
	<input type="text" value="<?php echo !empty($detail) ? $this->query_model->getStrReplaceAdmin($detail[0]->title) : '' ; ?>" name="title" id="title" class="field full_width_input" placeholder="Enter Your Page Title Here" style=""/>	
	<div class="ErrorMessage ErrorMessage_title"></div>
</div>

<div class="form-light-holder">
	<h1>Slug</h1>
	<input type="text" value="<?php echo !empty($detail) ? $detail[0]->slug : '' ; ?>" name="slug" id="slug" class="field full_width_input"/>&nbsp;
	(Leave blank to use Title, or create your own (no spaces or characters))
    
</div>

<div class="form-light-holder">
<h1>Page Layout</h1>
	<select name="page_layout" class="field">
		<option value="default" <?php echo ($detail[0]->page_layout == "default") ? "selected=selected" : ''; ?>>Default - No Sidebar</option>
	</select>
</div>

<div class="form-light-holder" style="">
	<h1>Description</h1>
	<textarea name="description"  id="ckeditor_full" class="ckeditor" ><?php echo !empty($detail) ? $detail[0]->description : '' ; ?></textarea>
</div>
<div class="form-light-holder" style="">
<h1>Meta Title</h1>
	<textarea name="meta_title" id="frm-text"><?php echo !empty($detail) ? $detail[0]->meta_title : '' ; ?></textarea>
	
</div>
<div class="form-light-holder" style="">
	<h1>Meta Description</h1>
	<textarea name="meta_desc" class="" id="frm-text"><?php echo !empty($detail) ? $detail[0]->meta_desc  : '' ; ?></textarea>
	
</div>

<div class="form-light-holder">
	<h1>Body Class</h1>
	<input type="text" name="body_class" class="field full_width_input" value="<?php echo !empty($detail) ? $detail[0]->body_class  : '' ; ?>">
</div>

<div class="form-white-holder" style="padding-bottom:20px;">
	<input type="submit" name="update" value="Save" class="btn-save" style="float:left;" />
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
<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
