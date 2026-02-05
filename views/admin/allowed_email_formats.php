
<!---------- end head contents ---------------->

<!---------------wysiwyg editor script ------------>

<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>

<!--<script type="text/javascript" src="themes/global/js/tiny_mce/tiny_mce.js"></script>

-->

<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>

		<div class="panel-body" id="tinyjpgApi">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/allowed_email_formats" method="post" enctype="multipart/form-data">




<div class="  form-new-holder">
	<h1>Allowed Email Formats</h1>
	<input type="text" value="<?php if(!empty($allowed_email_formats['detail'])){ echo $allowed_email_formats['detail']->allowed_email_formats; }?>" name="allowed_email_formats" class="field full_width_input"  placeholder=""  />
</div>
<em>Eg. .com,.net,.org</em>

</div>


<div class="form-white-holder  form-new-holder">

	<input type="submit" name="allowed_email_formats_update" value="Save" class="btn-save"  />

</div>

</form>

		</div>

		</div>
