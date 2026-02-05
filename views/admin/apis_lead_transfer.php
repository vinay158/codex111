
<!---------- end head contents ---------------->

<!---------------wysiwyg editor script ------------>

<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>

<!--<script type="text/javascript" src="themes/global/js/tiny_mce/tiny_mce.js"></script>

-->

<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>
<style>
#typeLeadTransferApi .location_box{margin-top: 15px;}
#typeLeadTransferApi .location_box h1{margin-left: 0px;}
#typeLeadTransferApi .invalid_site_url{border: 2px solid red;}
</style>
<script language="javascript">
$(window).load(function(){
	
	
});
$(document).ready(function(){
	
	if($('#typeLeadTransferApi .authorize_hidden_cb').val() == 0){
		$('#typeLeadTransferApi .AuthorizeDetailBox').hide();
		$('#typeLeadTransferApi .authorize').removeAttr('required');
	}else{
		$('#typeLeadTransferApi .AuthorizeDetailBox').show();
		$('#typeLeadTransferApi .authorize').attr('required', 'required');
	}
	
	
$("#typeLeadTransferApi .form-light-holder1 .authorizecheckbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$('.authorize').removeAttr('required');
		$(this).parents("#typeLeadTransferApi .form-light-holder1").children("#typeLeadTransferApi .authorize_hidden_cb").val("0");
		$('#typeLeadTransferApi .AuthorizeDetailBox').hide();
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$('#typeLeadTransferApi .authorize').attr('required', 'required');
		
		$(this).parents(".form-light-holder1").children("#typeLeadTransferApi .authorize_hidden_cb").val("1");
		$('#typeLeadTransferApi .AuthorizeDetailBox').show();
		
		
	}
})

})
</script>



		<div class="panel-body" id="typeLeadTransferApi">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_lead_transfer" method="post" enctype="multipart/form-data">



<?php
	
	$this->db->where("published", 1);
	$this->db->where("location_type", 'regular_link');
	$this->db->order_by('pos', 'asc');
	$this->db->select(array('id','name'));
	$locations_list = $this->query_model->getbyTable("tblcontact");
	
	$lead_transfer_url_records = $this->query_model->getByTable('tbl_lead_transfer_urls');
	$lead_transfer_urls = array();
	if(!empty($lead_transfer_url_records)){
		foreach($lead_transfer_url_records as $lead_transfer_url_record){
			$lead_transfer_urls[$lead_transfer_url_record->location_id] = $lead_transfer_url_record->location_site_url;
		}
	}
	
	
	$messenger_checkbox_check = 'check-off';
	if(!empty($apis_lead_transfer['detail'])){
		if($apis_lead_transfer['detail']->type_lead_transfer == 1){
			$messenger_checkbox_check = 'check-on';
		}else{
			$messenger_checkbox_check = 'check-off';
		}
	}
	
	
?>
<div class="form-light-holder1  form-new-holder">
	<a id="published" class="authorizecheckbox <?php echo $messenger_checkbox_check; ?> " ></a>
	<h1 class="inline">Leads Transfer</h1>
	<input type="hidden" value="<?php if(!empty($apis_lead_transfer['detail'])){ echo $apis_lead_transfer['detail']->type_lead_transfer; } else{ echo 0; }?>" name="type_lead_transfer" class="authorize_hidden_cb" />
</div>


<div  class="AuthorizeDetailBox">
<em>Eg: https://domainname.com</em>
<?php if(!empty($locations_list)){ ?>
	<div class="  form-new-holder">
		
		<div class="row row-xs align-items-center">
		<?php foreach($locations_list as $location){ ?>
			<div class="col-md-4 location_box">
				<h1 class="inline"><?php echo $location->name; ?></h1><br/>
				<input type="text" class="location_urls" name="location_urls[<?php echo $location->id; ?>]" value="<?php echo (isset($lead_transfer_urls[$location->id]) && !empty($lead_transfer_urls[$location->id])) ? $lead_transfer_urls[$location->id] : ''; ?>" placeholder="https://domainname.com" />
			</div>
		<?php } ?>
		</div>
	</div>
<?php } ?>


</div>



<div class="form-white-holder  form-new-holder">

	<input type="submit" name="lead_transfer_update" value="Save" class="btn-save" />

</div>

</form>
</div>
		</div>

		</div>


<script>
$(document).ready(function() {
	
	$('body').on('keyup','.location_urls',function(){
		var input_url = $(this).val();
		
		var urlPattern = /^(https?|ftp):\/\/[^\s/$.?#].[^\s]*$/i;
		
		if (urlPattern.test(input_url)) {
            // The input is a valid URL
           $(this).removeClass('invalid_site_url');
        } else {
            // The input is not a valid URL
			$(this).addClass('invalid_site_url');
        }
	})
	
	/*
    // Input field
    var urlInput = $("#urlInput");

    // Validation message element
    var urlValidationMessage = $("#urlValidationMessage");

    urlInput.on('keyup', function() {
        // Get the input value
        var inputValue = urlInput.val();

        // Regular expression for a valid URL
        var urlPattern = /^(https?|ftp):\/\/[^\s/$.?#].[^\s]*$/i;

        if (urlPattern.test(inputValue)) {
            // The input is a valid URL
            urlValidationMessage.text("Valid URL").css('color', 'green');
        } else {
            // The input is not a valid URL
            urlValidationMessage.text("Invalid URL").css('color', 'red');
        }
    });*/
});
</script>
