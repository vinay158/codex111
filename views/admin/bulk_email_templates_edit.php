<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script src="http://code.jquery.com/jquery-1.8.2.js"></script>
<script src="http://code.jquery.com/ui/1.9.0/jquery-ui.js"></script>
<script src="js/ckeditor_full/ckeditor.js"></script>
<!--<script>
	$(document).ready(function(){
		 CKEDITOR.replace(  'ckeditor_mini_header_title', 
									{ customConfig : 'config.js' }
							);
		
	});
</script>-->
<script>
	$(document).ready(function(){
		
		// Create a classic editor using inline configuration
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
					{ name: 'insert',      items : [ 'Link','oembed',  'addFile', 'addImage' ] },
					{ name: 'tools',       items : [ 'Maximize', 'ShowBlocks'  ] }
				],

				// Define the file extensions (whitelist) that are allowed to upload.
				// This is a client side check. You must do the same validation on your server.
				// By default CKEditor doesn't implement this kind of check, so users can waste time and bandwith uploading files only to get an error message later
				// So setting this correctly can help your users greatly
				simpleuploads_acceptedExtensions : '7z|avi|csv|doc|docx|flv|gif|gz|gzip|jpeg|jpg|mov|mp3|mp4|mpc|mpeg|mpg|ods|odt|pdf|png|ppt|pxd|rar|rtf|tar|tgz|txt|vsd|wav|wma|wmv|xls|xml|zip'
			};

			CKEDITOR.replace( 'ckeditor_mini_header_title', config );
	
		
	});
</script>
<div class="az-content-body-left advanced_page custom_full_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?php echo isset($title) ? $title : ''; ?></h2>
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
<div class="mb-3 main-content-label page_main_heading">Edit: <?php echo isset($title) ? $title : ''; ?></div>
<form id="blog_form" action="" method="post" enctype="multipart/form-data">

<div class="form-light-holder">
	<h1>Title</h1>
	<input type="text" value="<?php echo !empty($details) ? $this->query_model->getStrReplaceAdmin($details->title) : ''; ?>" name="title" required="true" id="name" class="field full_width_input" placeholder="Enter your title"  style=""/>
</div>

<div class="form-light-holder">
	<h1>Subject</h1>
	<input type="text" value="<?php echo !empty($details) ? $this->query_model->getStrReplaceAdmin($details->subject) : ''; ?>" name="subject" required="true" id="subject" class="field full_width_input" placeholder="Enter your email subject" style="" />
</div>


<div class="form-light-holder" style="overflow:auto;">
			<h1 style="padding-bottom: 5px;">Template</h1>
			<textarea type="text" id="ckeditor_mini_header_title" name="description" class="field full_width_input" style=""><?php echo !empty($details) ? $details->description : ''; ?></textarea>
		<div>
		</div>
</div>

<div class="form-light-holder  row row-xs align-items-center  email_varibles" style="overflow:auto;">
			<div class="col-md-12"><h1 style="padding-bottom: 5px;">Variables:</h1></div>
			<div class="col-md-12"><em>Please use variables in template</em></div>
			
<?php 
	
	$variablesArr = array(	
						
						'Meta Info ' => array('{SITE_TITLE}','{SCHOOL_OWNER_NAME}','{SCHOOL_URL}','#SITE_LOGO','#URL_SCHOOL'),
						
						
						'School and location'=>array('{SCHOOL_LOCATION_NAME}','{SCHOOL_LOCATION_PHONE_NUMBER}','{SCHOOL_LOCATION_EMAIL}','{SCHOOL_LOCATION_MASTER_INSTRUCTOR}','{SCHOOL_LOCATION_ADDRESS}','{SCHOOL_LOCATION_SUITE}','{SCHOOL_LOCATION_CITY}','{SCHOOL_LOCATION_STATE}','{SCHOOL_LOCATION_ZIP_CODE}','{SCHOOL_LOCATION_FACEBOOK_URL}','{SCHOOL_LOCATION_INSTAGRAM_URL}','{SCHOOL_LOCATION_YOUTUBE_URL}','{SCHOOL_LOCATION_YELP_URL}'),
						
						'Common' => array('{FIRSTNAME}','{EMAIL}')
						
					);
					
?>
			<div class="col-md-12 row row-xs">
			<?php 
			$i = 0;
			foreach($variablesArr as $key => $variables){
				
			?>
				<div class="col-md-4">
				<div class="col-md-12 <?php echo ($i == 0 || $i == 3) ? 'nopadding' : ''; ?>"> 
				<h1 class="heading"><?php echo $key ?> Variables</h1>
				</div>
				<?php  foreach($variables as $variable){ ?>
						<div class="col-md-12  <?php echo ($i == 0 || $i == 3) ? 'nopadding' : ''; ?>"><?php echo $variable ; ?> <?php echo ($variable == "#URL_SCHOOL") ? '<em>(Note: Only for Link / Anchor tag</em>)' : ''; ?></div>
				<?php } ?>
				</div>
			<?php $i++; } ?>
			</div>
			
</div>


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


<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
