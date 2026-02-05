<?php $this->load->view("admin/include/header"); ?>

<!---------- end head contents ---------------->

<!---------------wysiwyg editor script ------------>

<!--<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>-->

<!--<script type="text/javascript" src="themes/global/js/tiny_mce/tiny_mce.js"></script>

-->

<!--<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>-->
<style>
.ErrorMessage{color: red;}
</style>

<div class="az-content-body-left advanced_page custom_full_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title">Edit: Promo Code</h2>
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

<div class="mb-3 main-content-label page_main_heading">Edit: Promo Code</div>

<form id="blog_form" action="" method="post" enctype="multipart/form-data">

<script language="javascript">

$(window).load(function(){
	
	
	var discount_type = $('#discount_type').val();
	
	if(discount_type == "percent"){
		$('.amount_box').hide();
		$('.percent_box').show();
		$('#discount_amount').attr('required',false);
		$('#discount_percent').attr('required',true);
	}else{
		$('.amount_box').show();
		$('.percent_box').hide();
		$('#discount_amount').attr('required',true);
		$('#discount_percent').attr('required',false);
	}
})

$(document).ready(function(){
	
	$('#discount_type').change(function(){
		var discount_type = $(this).val();
		if(discount_type == "percent"){
			$('.amount_box').hide();
			$('.percent_box').show();
			$('#discount_amount').attr('required',false);
			$('#discount_percent').attr('required',true);
		}else{
			$('.amount_box').show();
			$('.percent_box').hide();
			$('#discount_amount').attr('required',true);
			$('#discount_percent').attr('required',false);
		}
	})
	

function validateDecimal(value) {
        var RE = /^\d*\.?\d*$/;
        if(RE.test(value)){
           return true;
        }else{
        	return false;
        }
    }

	
		$("#discount_amount").keyup(function(){
	
			var result = validateDecimal($(this).val());
			//alert(result); return false;
			if(result == false){
				$(this).val('');
			$('.ErrorMessage_price').html(' *Please add numeric only');
				error = false;
			}else{
				$('.ErrorMessage_price').html('');
			}
		});
		
		
		$("#discount_percent").keyup(function(){
	
			var result = validateDecimal($(this).val());
			//alert(result); return false;
			if(result == false){
				$(this).val('');
			$('.ErrorMessage_percent').html(' *Please add numeric only');
				error = false;
			}else{
				$('.ErrorMessage_percent').html('');
			}
		});
		
		


	
})
</script>


<div class="form-light-holder ">
		<h1>Promo Code</h1>

	<input type="text" value="<?php echo !empty($pagedetails) ? $pagedetails[0]->title : ''; ?>" name="title" id="" class="field" placeholder="Enter Promo Code here"  required/>
	
</div>

<div class="form-light-holder   d-md-flex ">
		<div class="adsUrl form-group">

			<h1>Discount Type</h1>
				<select name="discount_type" class="field" id="discount_type">
					<option value="amount" <?php echo (!empty($pagedetails) && $pagedetails[0]->discount_type == "amount") ? "selected=selected" : ''; ?>>Amount</option>
					<option value="percent" <?php echo (!empty($pagedetails) && $pagedetails[0]->discount_type == "percent") ? "selected=selected" : ''; ?>>Percent</option>
				</select>
			</div>
			
			<div class="linkTarget form-group">
			<div class="amount_box">
				<h1>Value in Amount (<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?>)</h1>

				<input type="text" value="<?php echo !empty($pagedetails) ? $pagedetails[0]->discount_amount : ''; ?>" name="discount_amount" id="discount_amount" class="field" placeholder="Value in Amount (<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?>)"/>
				<div class="ErrorMessage ErrorMessage_price" style="color:#ff0000"></div>
			</div>
			
			<div class="percent_box">
			
				<h1>Value in Percent (%)</h1>

				<input type="text" value="<?php echo !empty($pagedetails) ? $pagedetails[0]->discount_percent : ''; ?>" name="discount_percent" id="discount_percent" class="field" placeholder="Value in Percent (%)"  />
				<div class="ErrorMessage ErrorMessage_percent" style="color:#ff0000"></div>

			</div>
			
			</div>

</div>

<div class="form-light-holder  d-md-flex ">
		<div class="adsUrl form-group">
			
		<div class="publishDateBox">
			<h1>Start Date</h1>
			<input type="text" value="<?php echo $pagedetails[0]->start_date; ?>" name="start_date" id="start_date" class="field" placeholder="mm/dd/yyyy" maxlength="10" required />	
		</div>
	
		</div>
	
	<div class="linkTarget form-group">
		
		<div class="publishDateBox">
			<h1>End Date</h1>
			<input type="text" value="<?php echo $pagedetails[0]->end_date; ?>" name="end_date" id="date" class="field" placeholder="mm/dd/yyyy" maxlength="10" required />	
		</div>
	
	</div>
	
</div>


<div class="form-light-holder shipping_amount_box">
	
		<h1> Minimum cart value without shipping (<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?>)</h1>
		<div class="price-validate">
		<input type="text" value="<?php echo (isset($pagedetails[0]->minimum_cart_amount) && !empty($pagedetails[0]->minimum_cart_amount)) ? $pagedetails[0]->minimum_cart_amount : ''; ?>" name="minimum_cart_amount" id="minimum_cart_amount" class="field " placeholder="Enter Amount" required />
		<br/>
		<span>"Please enter the amount in decimal form.  Do not use any characters such as "<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?>". Example: "49.99"."</span>
		<div class="ErrorMessage ErrorMessage_shipping_amount"></div> 
		</div>
		
</div>

<div>
	<p style="margin-top: 20px;font-size: 14px;color: red;margin-bottom: 0px;">Number of times coupon is used: <?php echo $total_coupon_uses; ?></p>
</div>

<link rel="stylesheet" href="http://code.jquery.com/ui/1.9.0/themes/base/jquery-ui.css" />
    <script src="http://code.jquery.com/jquery-1.8.2.js"></script>
    <script src="http://code.jquery.com/ui/1.9.0/jquery-ui.js"></script>
    <link rel="stylesheet" href="/resources/demos/style.css" />
    <script>
    $(function() {
        $( "#start_date" ).datepicker({ dateFormat: "yy-mm-dd" });
        $( "#date" ).datepicker({ dateFormat: "yy-mm-dd" });
    });
    </script>



<div style="clear:both;"/>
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

<script language="javascript">
	$(document).ready(function(){
		$("#minimum_cart_amount").keyup(function(){

			var result = validateDecimal($(this).val());
			//alert(result); return false;
			if(result == false){
				$(this).val('');
			$('.ErrorMessage_shipping_amount').html(' *Please add numeric only');
				error = false;
			}else{
				$('.ErrorMessage_shipping_amount').html('');
			}
		});
		
		
		function validateDecimal(value) {
			var RE = /^\d*\.?\d*$/;
			if(RE.test(value)){
			   return true;
			}else{
				return false;
			}
		}
	})
</script>
<!------------ recent items ----------------->

<?php $this->load->view("admin/include/footer");?>

