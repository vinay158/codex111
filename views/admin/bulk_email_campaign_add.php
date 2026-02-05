<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script src="http://code.jquery.com/jquery-1.8.2.js"></script>
<script src="http://code.jquery.com/ui/1.9.0/jquery-ui.js"></script>
<script src="js/ckeditor_full/ckeditor.js"></script>
<style>
.example_csv{margin-top:20px}
.example_csv img{width:200px;border: 2px solid rgba(0, 0, 0, 0.3);}
</style>
<!----------------------------------------- Upload Csv ------------------------------------------>

<div class="az-content-body-left advanced_page custom_full_page" >
	
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
<div class="gen-holder">
	<div class="gen-panel-holder"  style="width: 100% !important;">
	<div class="gen-panel">
		
		<div class="panel-body">
		<div class="panel-body-holder">
		<div class="form-holder">
<div class="mb-3 main-content-label page_main_heading"><?php echo $title; ?></div>
<form id="blog_form" action="" method="post" enctype="multipart/form-data">

<div class="form-light-holder">
	<h1>Campaign Title</h1>
	<input type="text" value="" name="title" required="true" id="name" class="field full_width_input" placeholder="Enter campaign title"  style=""/>
</div>

<div class="form-light-holder" >
	<h1>Template</h1>
	<select class="field form-control" name="email_template_id" required="true">
		<option value="">-Select-</option>
		<?php 
			if(!empty($email_templates)){ 
				foreach($email_templates as $email_template){
		?>
			<option value="<?php echo $email_template->id; ?>"><?php echo $email_template->title; ?></option>
			<?php } } ?>
		</select>
</div>

<?php if($elastic_email_data['multi_elastic_mail'] == 1){ ?>
<div class="form-light-holder" >
	<h1>From & Reply To Email Address</h1>
	<select class="field form-control" name="from_email_address" required="true">
		<option value="">-Select-</option>
		<?php 
			if(isset($elastic_email_data['from_email_addresses']) && !empty($elastic_email_data['from_email_addresses'])){ 
				foreach($elastic_email_data['from_email_addresses'] as $from_email){
		?>
			<option value="<?php echo $from_email; ?>"><?php echo $from_email; ?></option>
			<?php } } ?>
		</select>
</div>
<?php } ?>

<div class="form-light-holder">
	<h1>Upload Csv</h1>
	<div class="custom-file half_width_custom_file">
		<input type="file" name="importCsv"  class="custom-file-input" id="customFile1" accept=".csv" required="true"  />
	<label class="custom-file-label" for="customFile">Choose file</label>
	</div>
	
	<div class="example_csv">
		<h1>Screenshot of Example CSV</h1>
		<a href="javascript:void(0)"  data-toggle="modal" data-target="#exampleCsvScreenshoot"><img src="<?php echo base_url(); ?>assets_admin/img/bulk-email-list-example.png" ></a>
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
</div>




<!-- Modal -->
<div class="modal fade" id="exampleCsvScreenshoot" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width:1200px">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Screenshot of Example CSV</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <img src="<?php echo base_url(); ?>assets_admin/img/bulk-email-list-example.png" style="width:100%">
      </div>
    </div>
  </div>
</div>

<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
