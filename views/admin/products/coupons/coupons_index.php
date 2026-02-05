<?php $this->load->view("admin/include/header"); ?>
<style>
.ErrorMessage{color: red;}
</style>
<!------------- Product Shipping --------------------->	
<div class="az-content-body-left advanced_page custom_full_page onlinespecial_promo_codes" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?=$title?> Manager</h2>
			</div>
			
		  </div>
	  </div>
	  
	  <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
<div class="gen-holder">
	<div class="gen-panel-holder"  style="width: 100% !important;">
	<div class="gen-panel">
		
		<div class="panel-body" id="productShipping">
		<div class="panel-body-holder">
		<div class="form-holder">

<form id="blog_form" action="<?php echo base_url().'admin/product_coupons/update_product_shipping' ?>" method="post" enctype="multipart/form-data">
<div class="mb-3 main-content-label page_main_heading" style="font-size: 14px;">Shipping</div>
<div class="form-light-holder">
	<a id="published" class="checkbox1 <?php echo (!empty($product_shipping) && $product_shipping[0]->is_shipping_apply == 1) ? 'check-on' : 'check-off'; ?>"></a>

	<h1 class="inline">Shipping?</h1>

	<input type="hidden" value="<?php echo (!empty($product_shipping) && $product_shipping[0]->is_shipping_apply == 1) ? 1 : 0; ?>" name="is_shipping_apply" class="shipping_hidden_cb1" />

</div>

<div class="carrer_opportunities_box">
	
	
	<div class="form-light-holder   row row-xs align-items-center ">
	   <div class="col-md-2">
		  <label class="rdiobox">
		  <input type="radio" name="shipping_type" class="shipping_type" value="free" <?php echo (!empty($product_shipping) && $product_shipping[0]->shipping_type == "free") ? 'checked="checked"' : ''; ?>><span>Free 
		  </span></label>	
	   </div>
	   <div class="col-md-4">
		  <label class="rdiobox">
		  <input type="radio" name="shipping_type"  class="shipping_type" value="flat_rate" <?php echo (!empty($product_shipping) && $product_shipping[0]->shipping_type == "flat_rate") ? 'checked="checked"' : ''; ?>><span> Flat Rate
		  </span></label>	
	   </div>
	</div>

	<div class="form-light-holder shipping_amount_box" style="display:<?php echo (!empty($product_shipping) && $product_shipping[0]->shipping_type == "flat_rate") ? 'block' : 'none'; ?>">
		<h1> Shipping Amount (<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?>)</h1>
		<div class="price-validate">
		<input type="text" value="<?php echo (isset($product_shipping[0]->shipping_amount) && !empty($product_shipping[0]->shipping_amount)) ? $product_shipping[0]->shipping_amount : ''; ?>" name="shipping_amount" id="shipping_amount" class="field " placeholder="Enter Amount"  />
		<br/>
		<span>"Please enter the amount in decimal form.  Do not use any characters such as "<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?>". Example: "49.99"."</span>
		<div class="ErrorMessage ErrorMessage_shipping_amount"></div> 
		</div>
		
	</div>
	
</div>

	

<div class="form-white-holder" style="padding-bottom:20px;">
	<input type="submit" name="update_shipping" value="Save" class="btn-save" style="float:left;" />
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
	


<!------------- Product Taxes --------------------->	
	
<div class="az-content-body-left advanced_page custom_full_page onlinespecial_promo_codes" >
	
	  
	  <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
<div class="gen-holder">
	<div class="gen-panel-holder"  style="width: 100% !important;">
	<div class="gen-panel">
		
		<div class="panel-body" id="productTax">
		<div class="panel-body-holder">
		<div class="form-holder">

<form id="blog_form" action="<?php echo base_url().'admin/product_coupons/update_product_tax' ?>" method="post" enctype="multipart/form-data">
<div class="mb-3 main-content-label page_main_heading" style="font-size: 14px;">Tax</div>
<div class="form-light-holder">
	<a id="published" class="checkbox1 <?php echo (!empty($product_shipping) && $product_shipping[0]->is_tax_apply == 1) ? 'check-on' : 'check-off'; ?>"></a>

	<h1 class="inline">Tax?</h1>

	<input type="hidden" value="<?php echo (!empty($product_shipping) && $product_shipping[0]->is_tax_apply == 1) ? 1 : 0; ?>" name="is_tax_apply" class="tax_hidden_cb1" />

</div>

<div class="carrer_tax_box">
	
	
	<div class="form-light-holder   row row-xs align-items-center ">
	   <div class="col-md-2">
		  <label class="rdiobox">
		  <input type="radio" name="tax_type" class="tax_type" value="tax_on_cart" <?php echo (!empty($product_shipping) && $product_shipping[0]->tax_type == "tax_on_cart") ? 'checked="checked"' : ''; ?>><span>Tax on Cart 
		  </span></label>	
	   </div>
	   <div class="col-md-4">
		  <label class="rdiobox">
		  <input type="radio" name="tax_type"  class="tax_type" value="tax_on_per_product" <?php echo (!empty($product_shipping) && $product_shipping[0]->tax_type == "tax_on_per_product") ? 'checked="checked"' : ''; ?>><span> Tax Per Product
		  </span></label>	
	   </div>
	</div>

	
	<div class="form-light-holder tax_amount_box" style="display:<?php echo (!empty($product_shipping) && $product_shipping[0]->tax_type == "tax_on_cart") ? 'block' : 'none'; ?>">
		<h1> Tax % </h1>
		<div class="price-validate">
		<input type="text" value="<?php echo (isset($product_shipping[0]->tax_percent) && !empty($product_shipping[0]->tax_percent)) ? $product_shipping[0]->tax_percent : ''; ?>" name="tax_percent" id="tax_percent_amount" class="field " placeholder="Enter Amount"  />
		<br/>
		<span>"Please enter the percent amount in decimal form.  Do not use any characters such as "%". Example: "49.99"."</span>
		<div class="ErrorMessage ErrorMessage_tax_amount"></div> 
		</div>
		
	</div>
</div>

	

<div class="form-white-holder" style="padding-bottom:20px;">
	<input type="submit" name="update_tax" value="Save" class="btn-save" style="float:left;" />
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
	

<!------------- Product Credit Card Fees --------------------->	
<div class="az-content-body-left advanced_page custom_full_page onlinespecial_promo_codes" >
	
	  <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
<div class="gen-holder">
	<div class="gen-panel-holder"  style="width: 100% !important;">
	<div class="gen-panel">
		
		<div class="panel-body" id="productCreditCardFees">
		<div class="panel-body-holder">
		<div class="form-holder">

<form id="blog_form" action="<?php echo base_url().'admin/product_coupons/update_credit_card_fees' ?>" method="post" enctype="multipart/form-data">
<div class="mb-3 main-content-label page_main_heading" style="font-size: 14px;">Credit Card Fees</div>
<div class="form-light-holder">
	<a id="published" class="checkbox1 <?php echo (!empty($product_shipping) && $product_shipping[0]->is_card_fees_apply == 1) ? 'check-on' : 'check-off'; ?>"></a>

	<h1 class="inline">Credit Card Fees?</h1>

	<input type="hidden" value="<?php echo (!empty($product_shipping) && $product_shipping[0]->is_card_fees_apply == 1) ? 1 : 0; ?>" name="is_card_fees_apply" class="card_fees_hidden_cb1" />

</div>

<div class="card_fees_section">
	
	
	<div class="form-light-holder   row row-xs align-items-center ">
		
	   <div class="col-md-2">
		  <label class="rdiobox">
		  <input type="radio" name="card_fees_type"  class="card_fees_type" value="flat_rate" <?php echo (!empty($product_shipping) && $product_shipping[0]->card_fees_type == "flat_rate") ? 'checked="checked"' : ''; ?>><span> Flat Rate
		  </span></label>	
	   </div>
	   <div class="col-md-4">
		  <label class="rdiobox">
		  <input type="radio" name="card_fees_type" class="card_fees_type" value="percent" <?php echo (!empty($product_shipping) && $product_shipping[0]->card_fees_type == "percent") ? 'checked="checked"' : ''; ?>><span>Percent 
		  </span></label>	
	   </div>
	</div>

	<div class="form-light-holder card_fees_box">
		<h1> Credit Card Fees Amount</h1>
		<div class="price-validate">
		<input type="text" value="<?php echo (isset($product_shipping[0]->card_fees) && !empty($product_shipping[0]->card_fees)) ? $product_shipping[0]->card_fees : ''; ?>" name="card_fees" id="card_fees" class="field " placeholder=""  />
		<br/>
		<span>"Please enter the flat rate or percent amount in decimal form.  Do not use any characters such as "<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?> or %". Example: "49.99"."</span>
		<div class="ErrorMessage ErrorMessage_card_fees_amount"></div> 
		</div>
		
	</div>
	
</div>

	

<div class="form-white-holder" style="padding-bottom:20px;">
	<input type="submit" name="update_credit_card" value="Save" class="btn-save" style="float:left;" />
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
	


<!------------- Product Taxes --------------------->	
	
<div class="az-content-body-left advanced_page custom_full_page onlinespecial_promo_codes" >
	
	  
	  <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
<div class="gen-holder">
	<div class="gen-panel-holder"  style="width: 100% !important;">
	<div class="gen-panel">
		
		<div class="panel-body" id="productDiscount">
		<div class="panel-body-holder">
		<div class="form-holder">

<form id="blog_form" action="<?php echo base_url().'admin/product_coupons/update_product_discount' ?>" method="post" enctype="multipart/form-data">
<div class="mb-3 main-content-label page_main_heading" style="font-size: 14px;">Product Discount</div>
<div class="form-light-holder">
	<a id="published" class="checkbox1 <?php echo (!empty($product_shipping) && $product_shipping[0]->is_product_discount_apply == 1) ? 'check-on' : 'check-off'; ?>"></a>

	<h1 class="inline">Product Discount?</h1>

	<input type="hidden" value="<?php echo (!empty($product_shipping) && $product_shipping[0]->is_product_discount_apply == 1) ? 1 : 0; ?>" name="is_product_discount_apply" class="discount_hidden_cb1" />

</div>

<div class="carrer_discount_box">
	
	
	<div class="form-light-holder   row row-xs align-items-center ">
	   <div class="col-md-3">
		  <label class="rdiobox">
		  <input type="radio" name="product_discount_type" class="product_discount_type" value="discount_on_all_products" <?php echo (!empty($product_shipping) && $product_shipping[0]->product_discount_type == "discount_on_all_products") ? 'checked="checked"' : ''; ?>><span>Discount on All Products 
		  </span></label>	
	   </div>
	   <div class="col-md-4">
		  <label class="rdiobox">
		  <input type="radio" name="product_discount_type"  class="product_discount_type" value="discount_on_per_product" <?php echo (!empty($product_shipping) && $product_shipping[0]->product_discount_type == "discount_on_per_product") ? 'checked="checked"' : ''; ?>><span> Discount Per Product
		  </span></label>	
	   </div>
	</div>

	<div class="form-light-holder  d-md-flex discount_amount_box"  style="display:<?php echo (!empty($product_shipping) && $product_shipping[0]->tax_type == "discount_on_all_products") ? 'block' : 'none'; ?>">
		<div class="adsUrl form-group">
			<h1>Discount Title</h1>
			<input type="text" value="<?php echo (isset($product_shipping[0]->discount_title) && !empty($product_shipping[0]->discount_title)) ? $product_shipping[0]->discount_title : ''; ?>" name="discount_title" id="discount-title" class="field" placeholder="Discount Title">
		</div>
		<div class="linkTarget">
			<h1> Discount Percentage ( % ) </h1>
			<div class="price-validate">
				<input type="text" value="<?php echo (isset($product_shipping[0]->discount_percent) && !empty($product_shipping[0]->discount_percent)) ? $product_shipping[0]->discount_percent : ''; ?>" name="discount_percent" id="discount_percent_amount" class="field " placeholder="Enter Amount"  />
				<br/>
				<span>"Please enter the percent amount in decimal form. <br/>Do not use any characters such as "%". Example: "49.99"."</span>
				<div class="ErrorMessage ErrorMessage_tax_amount"></div> 
			</div>
		</div>	
		
	</div>

</div>

	

<div class="form-white-holder" style="padding-bottom:20px;">
	<input type="submit" name="update_discount" value="Save" class="btn-save" style="float:left;" />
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
	
	<!------------- Product Coupons --------------------->
	
	<div class="az-content-body-left advanced_page custom_full_page onlinespecial_promo_codes" >
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">
	<!--<div class="mb-3 main-content-label page_main_heading">Virtual Training</div>

<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->
<h1 > &nbsp;&nbsp; </h1>


<div class="program_full_detail page-section new_lisiting_block default_template" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label " style="margin-top:0px !important" ><?=$title?></div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<!--<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div>-->
					
				</div>
				
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							<div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5"><?=$title?></h4>
								  <p>You have <span class="total_alternating_full_width_row"><?php echo !empty($promo_codes) ? count($promo_codes) : 0; ?></span> entries</p>
								</div>
								<div>
								 <a href="admin/<?=$link_type?>/add" class="button_class btn btn-indigo ">Add New</a>
								</div>
							  </div>
							  
			<ul class="alternating_full_width_row"  table_name="tbl_onlinespecial_promo_codes" >

			<?php
			$sr_testimonials=0; 
							
			if(!empty($promo_codes)):
			 foreach($promo_codes as $row):
			 $sr_testimonials++;
			?>


					<li   id="menu_<?=$row->id?>" class="full_width_row_<?=$row->id?> az-contact-info-header">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$sr_testimonials?>. </div>
								
									
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?=$row->title;?> </a>
								<?php if($row->end_date < date('Y-m-d')){ 
										echo '<em>( Expired )</em>';
									}
							?> 
								</h4>
							</div>
							<div class="manager-item-opts">
							
							
						<nav class="nav">
							
							  <a href="admin/<?=$link_type?>/edit/<?=$row->id;?>" class="badge badge-primary">Edit</a>
							  
									<a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbl_product_coupons" item_title="<?=$row->title;?>" section_type="full_width">Delete</a>
							<?php if($row->end_date < date('Y-m-d')){ 
										// write some code here... 
									}else{ 
							?>		
									<a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="tbl_product_coupons"  is_new="0">
								<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->published == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->published == 1) ? 0 : 1;?>"><span></span>
								<input type="hidden" name="publish_type" value="<?php echo ($row->published == 1) ? 0 : 1;?>" class="publish_type" />
								</div></a>
							<?php } ?> 
						</nav>



							</div>
						</div>
					</li>
<?php endforeach;?>								

<?php else: ?>

<?php endif;?>
								</ul>

	<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />		
			
						
						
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
</div>

<script language="javascript">
$(window).load(function(){
	$('#shipping_amount').removeAttr('required');
	if($('.shipping_hidden_cb1').val() == 1){
		$('.carrer_opportunities_box').show();
		
		$.each($('.shipping_type'),function(){
			if ($(this).prop("checked")) {
				var shipping_type = $(this).val();
				$('.shipping_amount_box').hide();
				if(shipping_type == "flat_rate"){
					$('.shipping_amount_box').show();
					$('#shipping_amount').attr('required', 'required');
				}
			}
		})
	}else{
		$('.carrer_opportunities_box,.shipping_amount_box').hide();
		
	}
	
	$('#tax_percent_amount').removeAttr('required');
	if($('.tax_hidden_cb1').val() == 1){
		$('.carrer_tax_box').show();
		
		$.each($('.tax_type'),function(){
			if ($(this).prop("checked")) {
				var tax_type = $(this).val();
				$('.tax_amount_box').hide();
				if(tax_type == "tax_on_cart"){
					$('.tax_amount_box').show();
					$('#tax_percent_amount').attr('required', 'required');
				}
			}
		})
	}else{
		$('.carrer_tax_box,.tax_amount_box').hide();
	}
	
	
	
	$('#discount_percent_amount').removeAttr('required');
	if($('.discount_hidden_cb1').val() == 1){
		$('.carrer_discount_box').show();
		
		$.each($('.product_discount_type'),function(){
			if ($(this).prop("checked")) {
				var product_discount_type = $(this).val();
				$('.discount_amount_box').hide();
				if(product_discount_type == "discount_on_all_products"){
					$('.discount_amount_box').show();
					$('#discount_percent_amount').attr('required', 'required');
				}
			}
		})
	}else{
		$('.carrer_discount_box,.discount_amount_box').hide();
	}
	
	
	if($('.card_fees_hidden_cb1').val() == 1){
		$('.card_fees_section').show();
	}else{
		$('.card_fees_section').hide();
		
	}
})
$(document).ready(function(){

$("#productShipping .form-light-holder .checkbox1").click(function(){

	if($(this).hasClass("check-on")){

		$(this).removeClass("check-on");

		$(this).addClass("check-off");

		$(this).parents("#productShipping .form-light-holder").children(".shipping_hidden_cb1").val("0");
		
		$('.carrer_opportunities_box').hide();
		$('.shipping_amount_box').hide();
		$('#shipping_amount').removeAttr('required');
		
	}

	else

	{

		$(this).removeClass("check-off");

		$(this).addClass("check-on");

		$(this).parents("#productShipping .form-light-holder").children(".shipping_hidden_cb1").val("1");
		
		$('.carrer_opportunities_box').show();
		$('#shipping_amount').removeAttr('required');
		$.each($('.shipping_type'),function(){
			if ($(this).prop("checked")) {
				var shipping_type = $(this).val();
				$('.shipping_amount_box').hide();
				
				if(shipping_type == "flat_rate"){
					$('.shipping_amount_box').show();
					$('#shipping_amount').attr('required', 'required');
				}
			}
		})
	}

})


	$('body').on('click','.shipping_type', function(){
		var shipping_type = $(this).val();
		$('#shipping_amount').removeAttr('required');
		$('.shipping_amount_box').hide();
		if(shipping_type == "flat_rate"){
			$('.shipping_amount_box').show();
			$('#shipping_amount').attr('required', 'required');
		}
	})
	
	$("#shipping_amount").keyup(function(){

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





$("#productCreditCardFees .form-light-holder .checkbox1").click(function(){

	if($(this).hasClass("check-on")){

		$(this).removeClass("check-on");

		$(this).addClass("check-off");

		$(this).parents("#productCreditCardFees .form-light-holder").children(".card_fees_hidden_cb1").val("0");
		
		$('.card_fees_section').hide();
		$('#card_fees').removeAttr('required');
		
	}

	else

	{

		$(this).removeClass("check-off");

		$(this).addClass("check-on");

		$(this).parents("#productCreditCardFees .form-light-holder").children(".card_fees_hidden_cb1").val("1");
		
		$('.card_fees_section').show();
		$('#card_fees').attr('required',true);
		
	}

})

	


$("#productTax .form-light-holder .checkbox1").click(function(){

	if($(this).hasClass("check-on")){

		$(this).removeClass("check-on");

		$(this).addClass("check-off");

		$(this).parents("#productTax .form-light-holder").children(".tax_hidden_cb1").val("0");
		
		$('.carrer_tax_box').hide();
		$('.tax_amount_box').hide();
		$('#tax_percent_amount').removeAttr('required');
	}

	else

	{

		$(this).removeClass("check-off");

		$(this).addClass("check-on");

		$(this).parents("#productTax .form-light-holder").children(".tax_hidden_cb1").val("1");
		
		$('.carrer_tax_box').show();
		$('#tax_percent_amount').removeAttr('required');
		$.each($('.tax_type'),function(){
			if ($(this).prop("checked")) {
				var tax_type = $(this).val();
				$('.tax_amount_box').hide();
				if(tax_type == "tax_on_cart"){
					$('.tax_amount_box').show();
					$('#tax_percent_amount').attr('required', 'required');
				}
			}
		})
	}

})



$("#productDiscount .form-light-holder .checkbox1").click(function(){

	if($(this).hasClass("check-on")){

		$(this).removeClass("check-on");

		$(this).addClass("check-off");

		$(this).parents("#productDiscount .form-light-holder").children(".discount_hidden_cb1").val("0");
		
		$('.carrer_discount_box').hide();
		$('.discount_amount_box').hide();
		$('#discount_percent_amount').removeAttr('required');
	}

	else

	{

		$(this).removeClass("check-off");

		$(this).addClass("check-on");

		$(this).parents("#productDiscount .form-light-holder").children(".discount_hidden_cb1").val("1");
		
		$('.carrer_discount_box').show();
		$('#discount_percent_amount').removeAttr('required');
		$.each($('.product_discount_type'),function(){
			if ($(this).prop("checked")) {
				var product_discount_type = $(this).val();
				$('.discount_amount_box').hide();
				if(product_discount_type == "discount_on_all_products"){
					$('.discount_amount_box').show();
					$('#discount_percent_amount').attr('required', 'required');
				}
			}
		})
	}

})

	
	$('body').on('click','.tax_type', function(){
		var tax_type = $(this).val();
		$('.tax_amount_box').hide();
		$('#tax_percent_amount').removeAttr('required');
		if(tax_type == "tax_on_cart"){
			$('.tax_amount_box').show();
			$('#tax_percent_amount').attr('required', 'required');
		}
	})
	
	
	$('body').on('click','.product_discount_type', function(){
		var product_discount_type = $(this).val();
		$('.discount_amount_box').hide();
		$('#discount_percent_amount').removeAttr('required');
		if(product_discount_type == "discount_on_all_products"){
			$('.discount_amount_box').show();
			$('#discount_percent_amount').attr('required', 'required');
		}
	})
	
	$('body').on('click','.product_discount_type', function(){
		var product_discount_type = $(this).val();
		$('.discount_amount_box').hide();
		$('#discount_percent_amount').removeAttr('required');
		if(product_discount_type == "discount_on_all_products"){
			$('.discount_amount_box').show();
			$('#discount_percent_amount').attr('required', 'required');
		}
	})
	
	
	$("#tax_percent_amount,#card_fees,#discount_percent_amount").keyup(function(){

		var result = validateDecimal($(this).val());
		//alert(result); return false;
		if(result == false){
			$(this).val('');
		$('.ErrorMessage_tax_amount').html(' *Please add numeric only');
			error = false;
		}else{
			$('.ErrorMessage_tax_amount').html('');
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

<?php $this->load->view("admin/include/footer");?>
