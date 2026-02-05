<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>
<!--<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>-->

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
	<input type="text" value="<?php echo !empty($detail) ? $this->query_model->getStrReplaceAdmin($detail[0]->title) : '' ; ?>" name="title" id="title" class="field full_width_input" placeholder="Enter Title Here" style=""/>	
	<div class="ErrorMessage ErrorMessage_title"></div>
</div>

<div class="row row-xs align-items-center">
	<div class="col-12 radio_btn_area col-md-12  mg-t-5 mg-md-t-0">
	<div class="row mg-t-10">
		<div class="col-5 col-lg-4">
		  <h1>Pages</h1>
			<select name="url" id="page_url" class="field input_manage " >
				<option value="">-Select-</option>
					<option value="/">Home</option>
				<?php foreach($pages as $key => $page_name){ ?>
					<option value="<?= str_replace(base_url(),'',$key) ?>"  <?php if( $detail[0]->url ==  str_replace(base_url(),'',$key)){ echo 'selected=selected'; } ?> ><?= $page_name ?></option>
				<?php } ?>
			</select>
		</div><!-- col-3 -->
		<div class="col-2 col-lg-1">
		  <h1 style="padding-top: 35px;font-weight: bold;">OR</h1>
		</div><!-- col-3 -->
		<div class="col-5 col-lg-7">
		 <h1>Custom URL</h1>
		 <input type="text" value="<?php echo !empty($detail) ? $this->query_model->getStrReplaceAdmin($detail[0]->custom_url) : '' ; ?>" name="custom_url" id="custom_url" class="field full_width_input" placeholder="Enter Custom Url Here" style=""/>	
		
		</div><!-- col-3 -->
		</div>
	</div>
</div>


<?php if(isset($detail[0]) && !empty($detail[0]->qr_code_img)){ ?>
<div class="form-light-holder">
	<h1>QR Code</h1>
	<?php 
		$qr_code_img_url = ($_SERVER['HTTP_HOST'] == "localhost") ? 'http://localhost/dojo_demov5/Qrcode/images/'.$detail[0]->qr_code_img :base_url().'Qrcode/images/'.$detail[0]->qr_code_img;
	?>
	
		<a href="<?php echo $qr_code_img_url; ?>" target="_blank">
			<img src="<?php echo !empty($qr_code_img_url) ? $qr_code_img_url : base_url().'assets_admin/img/no-image.png'?>" class="list_img" style="width:150px; height:150px">
		</a>
	
</div>
<?php } ?>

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

<script>
	$(document).ready(function() {
    // On page_url change
    $('#page_url').on('change', function() {
        if ($(this).val() !== '') {
            $('#custom_url').val(''); // clear custom_url
        }
    });

    // On custom_url keyup
    $('#custom_url').on('keyup', function() {
        if ($(this).val().trim() !== '') {
            $('#page_url').val(''); // reset page_url
        }
    });
});

</script>
<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
