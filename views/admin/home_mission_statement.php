<?php $this->load->view("admin/include/header"); ?>

<!---------- end head contents ---------------->

<!---------------wysiwyg editor script ------------>

<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>

<!--<script type="text/javascript" src="themes/global/js/tiny_mce/tiny_mce.js"></script>

-->
<script src="js/new/jquery.maskMoney.js"></script>
<script src="js/ckeditor_full/ckeditor.js"></script>
<script>
	$(document).ready(function(){
		CKEDITOR.replace(  'ckeditor_full',
									{  customConfig : 'config.js' }
						);
						
		
	});
</script>

<script language="javascript">
$(window).load(function(){
	if($('.hidden_cb1').val() == 1){
		$('.carrer_opportunities_box').show();
	}else{
		$('.carrer_opportunities_box').hide();
	}
})
$(document).ready(function(){

$(".form-light-holder .checkbox1").click(function(){

	if($(this).hasClass("check-on")){

		$(this).removeClass("check-on");

		$(this).addClass("check-off");

		$(this).parents(".form-light-holder").children(".hidden_cb1").val("0");
		
		$('.carrer_opportunities_box').hide();
		
	}

	else

	{

		$(this).removeClass("check-off");

		$(this).addClass("check-on");

		$(this).parents(".form-light-holder").children(".hidden_cb1").val("1");
		
		$('.carrer_opportunities_box').show();
	}

})

})

</script>

<!--<input type="text" autocomplete="off" class="number" name="dollar_amt" placeholder="Enter number">-->
<div class="az-content-body-left  advanced_page custom_full_page homepage_tab_edit" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title">Welcome Text</h2>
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

<div class="mb-3 main-content-label">Edit: Mission Statement</div>
<div class="form-light-holder">
	<a id="published" class="checkbox1 <?php echo (!empty($pagedetails) && $pagedetails[0]->is_display == 1) ? 'check-on' : 'check-off'; ?>"></a>

	<h1 class="inline">Mission Statement?</h1>

	<input type="hidden" value="<?php echo (!empty($pagedetails) && $pagedetails[0]->is_display == 1) ? 1 : 0; ?>" name="is_display" class="hidden_cb1" />

</div>
<div class="carrer_opportunities_box">
	<div class="form-light-holder">

		<h1>Title</h1>

		<input type="text" value="<?php echo (!empty($pagedetails)) ? $pagedetails[0]->title : ''?>" name="title" id="title" class="field full_width_input" placeholder="Enter tab title here" required />

	</div> 

	<div class="form-light-holder">
		<h1  style="padding-bottom: 5px;">Description</h1>

		<textarea name="description" id="ckeditor_full"  class="ckeditor" rows="10" cols="70" ><?php echo (!empty($pagedetails)) ? $pagedetails[0]->description : ''?></textarea>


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
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
	
	
	<script src="color_overlay_opacity_pickier/js/spectrum.js" type="text/javascript"></script>
	<script src="color_overlay_opacity_pickier/js/toc.js" type="text/javascript"></script>
	<script src="color_overlay_opacity_pickier/js/docs.js" type="text/javascript"></script>
	<script src="color_overlay_opacity_pickier/js/prettify.js" type="text/javascript"></script>
	<link rel="stylesheet" type="text/css" href="color_overlay_opacity_pickier/css/spectrum.css">
	
	<script type="text/javascript">

/*
	jQuery Document ready
*/
$(document).ready(function()
{


$("#full_colorpicker_opacity").spectrum({
   color: '<?php if(!empty($row)){ echo $row->background_color; }?>',
   
});

$('.btn-save').click(function(){
	var bg_color = $('.sp-thumb-active').data("color");
	//alert(bg_color); return false;
	$('.colourTextValue').val(bg_color);
});
	
	
});
</script>




<?php $this->load->view("admin/include/footer");?>

