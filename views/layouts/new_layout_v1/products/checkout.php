<?php $this->load->view('includes/header'); ?>
<?php  $this->load->view('includes/header/masthead'); ?>
<link href="<?php echo base_url().'assets_admin/products/style.css?v='.time(); ?>" rel="stylesheet">

<?php 
	$phoneNumberMaxLength = $this->query_model->phoneNumberMaxLength(); 
	$getPhoneNumberClass = $this->query_model->getPhoneNumberClass(); 
?>



<div class="main clearfix product_detail_page view_cart_page">
	<div class="trial-form about-trial-form about-alt-bg">
	  <div class="container">
		<div class="row  custom-row">
			
		  <div class="col-md-12 text-center">
			 <h2 class="page-main-heading">
				Checkout
			</h2>
		  </div>
		</div>
	   
	  </div>
	</div>
	<!--------------------->
	<div class="container small-container view_cart_section checkout_page">
		<div class="row ">
		<?php 
			$cart_items = $this->session->userdata('cart'); 
			
			if(!empty($cart_items)){
		?>
		<div class="request-form-container product_checkout_page">
				<div class="homepage-form-container">
		<form class="row custom-row " method="post" id="my-payment-form" action="<?php echo base_url().'save-order'; ?>">
			<div class="col-lg-8 mb-md--50 left-side-box">
				<div class="col-md-12 col-sm-12 left-side-heading"><h3 class="billing_detai_heading">Billing Details</h3></div>
				
				<div>
					<div class="request-form">
						<div class="form-group position_relative">
								<label><?php echo $this->query_model->getStaticTextTranslation('first_name'); ?></label>
							 <input type="text" class="form-control" name="name" value="" id="form_name" placeholder="<?php echo $this->query_model->getStaticTextTranslation('first_name'); ?>" onfocus="this.placeholder = ''"  onBlur="textAlphabatic(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="form_name_error" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?>">
							</div>
					</div>

					<div class="request-form">
						<div class="form-group position_relative">
							<label><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
						  <input type="email" class="form-control" name="email" value="" id="form_email"  placeholder="<?php echo $this->query_model->getStaticTextTranslation('email'); ?>"  onfocus="this.placeholder = ''"   onBlur="this.placeholder = '<?php echo $this->query_model->getStaticTextTranslation('email'); ?>'"  >
						</div>
						<div class="form-group position_relative">
							<label><?php echo $this->query_model->getStaticTextTranslation('phone'); ?></label>
						   <input type="text" id="form_phone" class="form-control  <?php echo $getPhoneNumberClass; ?>" name="phone" value=""   onfocus="this.placeholder = ''" error_class="form_phone_error"  onBlur="phoneValidation(this)" maxlength="<?php echo $phoneNumberMaxLength; ?>"  >
						</div>
					</div> 
					
					<div class="request-form">
						<div class="form-group position_relative">
							<label>Address</label>
						  <input type="text" class="form-control" name="address" value="" id="form_address" placeholder="Address" onfocus="this.placeholder = ''"   onKeyup="textRequired(this)"  onBlur="textRequired(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="form_address_error" error_msg="Enter a valid address">
						</div>
					</div>
					<div class="request-form">
						<div class="form-group position_relative">
							<label>Country</label>
							<select class="form-control"  name="country">
								<option value="<?php echo $site_setting_detail[0]->country_code; ?>"><?php echo ucwords(strtolower($this->query_model->getCountryPhoneCode($site_setting_detail[0]->country_code,'clean_talk'))); ?></option>
							</select>
						</div>
						<?php if(!empty($states_list)){ ?>	
						
							<div class="form-group position_relative">
								<label><?php echo ucfirst($this->query_model->getStaticTextTranslation('state')); ?></label>
								<select class="form-control state_dropdown"  name="state">
									<?php foreach($states_list as $state){ ?>
										<option value="<?php echo $state->id; ?>"><?php echo $state->name; ?></option>
									<?php } ?>
								</select>
							</div>
						<?php } ?>
					
					
					
						<div class="cities_list form-group position_relative"></div>
				
					
						<div class="form-group position_relative">
							<label><?php echo $this->query_model->getStaticTextTranslation('zip_code'); ?></label>
						  <input type="text" class="form-control" name="zip" value="" id="zip_code" placeholder="<?php echo $this->query_model->getStaticTextTranslation('zip_code'); ?>"  onKeyup="textRequired(this)"   onBlur="textRequired(this)" maxlength="6" error_class="form_zip_error" error_msg="Enter a valid zip code">
						</div>
					</div>
					<?php //echo '<pre>paymentDetail'; print_r($paymentDetail); die; ?>
					<?php if($paymentDetail[0]->authorize_net_payment == 1 || $paymentDetail[0]->braintree_payment == 1  || $paymentDetail[0]->stripe_payment == 1  || $paymentDetail[0]->stripe_ideal_payment == 1  || $paymentDetail[0]->paypal_payment == 1   || $paymentDetail[0]->gocardless_payment == 1 ) { ?>
					
				<div class="payment_info_section">
					<?php if($paymentDetail[0]->paypal_payment == 0 && $paymentDetail[0]->gocardless_payment == 0 && $paymentDetail[0]->stripe_ideal_payment == 0){ ?>
					<div class="row payment_information_box">
                        <div class="col-md-12 col-sm-12 card_payment_box">
                           <div class="form-group text-center">
                              <h3><?php echo $this->query_model->getStaticTextTranslation('payment_information'); ?></h3>
                           </div>
                        </div>
                        <div class="col-md-12 col-sm-12 card_image_box">
                           <div class="form-group text-right">
                           <img src="images/cards.png" alt="Card">
                           </div>
                        </div>
                   </div>
					<?php } ?>
					<div class="clearfix"></div>
					<div class="col-md-12 col-sm-12 payment_method_result_box">

						<div id="paymentMethodResult"></div>

					</div>
					
					<?php if($paymentDetail[0]->paypal_payment == 0 && $paymentDetail[0]->gocardless_payment == 0){ ?>
					<?php if($paymentDetail[0]->stripe_ideal_payment == 1){ ?>
					<div  class="row">
						<div  class="col-sm-12 col-xs-12">
							<div class="request-form">
								 <div class="form-group position_relative">
									<label for="account_holder_name"  class="wave-d-none">account holder name</label>
									  <input class="form-control " placeholder="<?php echo $this->query_model->getStaticTextTranslation('account_holder_name'); ?>"  name="account_holder_name" id="account_holder_name"type="text">
								   </div>
							   
								   <div class="form-group position_relative" id="">
									  <?php $bankNames = array('abn_amro'=>'ABN AMRO','asn_bank'=>'ASN Bank','bunq'=>'Bunq','handelsbanken'=>'Handelsbanken','ing'=>'ING','knab'=>'Knab','moneyou'=>'Moneyou','rabobank'=>'Rabobank','regiobank'=>'RegioBank','sns_bank'=>'SNS Bank (De Volksbank)','triodos_bank'=>'Triodos Bank','van_lanschot'=>'Van Lanschot'); ?>
									  <label for="bank_name"  class="wave-d-none">bank name</label>
										 <select class="form-control" name="bank_name" id="bank_name">
											<option value="">-<?php echo $this->query_model->getStaticTextTranslation('select_bank'); ?>-</option>
												<?php foreach($bankNames as $key => $value):?>
													<option value="<?=$key?>"><?=$value?></option>
												<?php endforeach;?>
											</select>
								   </div>
							   
								</div>
							</div>
						</div>
						<div class="clearfix"></div>
					<?php }else{ ?>
					<div  class="row">
						<div  class="col-sm-12 col-xs-12">
							<div class="request-form">
							   <div class="form-group position_relative" id="credit-card-name">
								<label for="card_name"><?php echo $this->query_model->getStaticTextTranslation('name_on_card'); ?></label>
								  <input class="form-control " placeholder="<?php echo $this->query_model->getStaticTextTranslation('name_on_card'); ?>"  name="card_name" id="card_name"type="text">
							   </div>
							</div>
					   </div>
					</div>
                    <?php if($stripePayment['stripe_payment'] == 1 && $stripePayment['stripe_sca_payment'] == 1 ){ ?>
					<div class="clearfix"></div>
					<div  class="col-sm-12 col-xs-12" id="card-element">
						  <!-- A Stripe Element will be inserted here. -->
					</div>
					<div class="clearfix"></div>
					<div class="col-sm-12 col-xs-12">
						
						 <div id="card-errors" role="alert"></div>
						 <div id="card-success" role="alert"></div>
						<input type="hidden" id="payment_intent_id" name="payment_intent_id" value="" >
						
					</div>
					<?php }else{ ?>
						
					<div id="credit-card-fields">
					<div class="request-form">
					  
                           <div class="form-group position_relative" id="credit-card-number">
							<label for="credit_card_number"  class=""><?php echo $this->query_model->getStaticTextTranslation('credit_card_number'); ?></label>
                              <input class="form-control " placeholder="<?php echo $this->query_model->getStaticTextTranslation('credit_card_number'); ?>"  name="credit_card_number" id="credit_card_number" data-stripe="number" type="text">
                           </div>
                        
                        
                           <div class="form-group position_relative" id="credit-card-cvv">
						   <label for="cvv"  class=""><?php echo $this->query_model->getStaticTextTranslation('cvv'); ?></label>
                              <input class="form-control disablecopypaste" placeholder="<?php echo $this->query_model->getStaticTextTranslation('cvv'); ?>"  name="cvv" id="cvv" type="password" autocomplete="off">
                           </div>
                       
                       
                           <div class="form-group position_relative" id="credit-card-expiration-month">
                              <?php $months = array('01'=>'January','02'=>'February','03'=>'March','04'=>'April','05'=>'May','06'=>'June','07'=>'July','08'=>'August','09'=>'September','10'=>'October','11'=>'November','12'=>'December'); ?>
							  <!--<input type="text" class="form-control" name="exp_month" required="required"> -->
							  <label for="exp_month"  class=""><?php echo $this->query_model->getStaticTextTranslation('exp_month'); ?></label>
							 <select class="form-control" name="exp_month" id="exp_month" data-stripe="exp_month">

							  <option value=""><?php echo $this->query_model->getStaticTextTranslation('exp_month'); ?></option>

								 <?php foreach($months as $row => $key):?>



									<option value="<?=$row?>"><?=$key?></option>

								

								<?php endforeach;?>

							</select>
										   </div>
										
										  <div class="form-group position_relative" id="credit-card-expiration-year">
										   <?php 
										$cur_year = date('Y');
										$years = array();
										for ($i=1; $i<=30; $i++) {
											$years[] = $cur_year++;
										}
										//echo '<pre>'; print_r($years); die;
							?>
							 <label for="exp_year"  class=""><?php echo $this->query_model->getStaticTextTranslation('exp_year'); ?></label>
										   <select class="form-control" name="exp_year" id="exp_year" data-stripe="exp_year">

										  <option value=""><?php echo $this->query_model->getStaticTextTranslation('exp_year'); ?></option> 
										
										<?php foreach($years as $key => $year){ ?>
											<option value="<?php echo $year; ?>"><?php echo $year; ?></option>
										<?php } ?>
											 
										</select>
										   </div>
									</div>
									</div>
								<?php } } } ?>
						</div>
					<?php } ?>
				</div>
			</div>
			<div class="col-lg-4  right-side-box">
				<div class="cart-collaterals">
					<div class="row cart-totals">
						<div class="col-lg-12 coupon_section">
							<div class="col-lg-12"><p> Do you have a coupon code? </p></div>
							<div class="row custom-row coupon_box_section">
								<div class="col-lg-8">
									<input type="text" class="form-control" id="coupon" placeholder="Coupon Code" is_updated_cart="0">
									
								</div>
								<div class="col-lg-1 remove_cart_coupon_box" style="display:none">
									<a href="javascript:void(0)" class="remove_cart_coupon"><span ><i class="fa fa-close"></i></span></a>
								</div>
								<div class="col-lg-3">
									<a href="javascript:void(0)" id="applyCouponBtn" class="apply_coupon">Apply</a>
									
									<input type="hidden" id="applied_coupon" value="0" >
									<input type="hidden" name="coupon_code" id="coupon_code" value="" >
									<input type="hidden" name="coupon_discount" id="coupon_discount" value="" >
									<input id="coupon_discont" value="" type="hidden">
								</div>
							</div>
							<div class="row custom-row">
								<div class="col-md-12 col-sm-12" id="couponResult" style="display:none"> </div>
							</div>
						</div>
						
						<div class="col-lg-12"><h5 class="order_text">Your Order</h5></div>
						<div class="cart-calculator">
							<?php
								$total_amount = 0;
								$subtotal = 0;
								
								foreach($cart_items as $product_key=> $item){ 
								
								$subtotal += $item['total_price'];
								$total_amount += $item['total_price'];
								$productInfo = $this->custom_functions_model->get_product_basic_fields($item['product_id']);
								
								$variantNameInfo = (isset($item['variant_name'])) ? $this->custom_functions_model->explodeVarintNames($item['variant_name']) : '';
							?>
								<div class="col-sm-12  cart-calculator__item product_info">
									<div class="col-sm-8 cart-calculator__item--head">
										<span><a href="<?php echo $productInfo['url']; ?>"><?php echo $productInfo['title']; ?></a> X <?php echo $item['qty'] ?></span>
										<ul class="attribute_information sku_info">
										<?php if(isset($item['sku']) && !empty($item['sku'])){ ?>
											<li><span class="name">SKU :</span><span class="value"><?php echo $item['sku']; ?></span></li>
										<?php } ?>
										</ul>
										<?php if(!empty($variantNameInfo)){ ?>
											<ul class="attribute_information">
											<?php foreach($variantNameInfo as $key => $variant_info){ ?>
												<li><span class="name"><?php echo $variant_info['attribute_name'].' : '; ?></span><span class="value"><?php echo $variant_info['attribute_value']; ?></span></li>
											<?php } ?>
											</ul>
										<?php } ?>
									</div>
									<div class="col-sm-4 cart-calculator__item--value">
										<span><?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item['total_price']); ?></span>
									</div>
								</div>
							<?php } ?>
							
							<?php 
							$tax_appiled = 0;
							$tax_percent = 0;
							
							if($shipping_detail[0]->is_tax_apply == 1 &&  $shipping_detail[0]->tax_type == "tax_on_cart" && !empty($shipping_detail[0]->tax_percent)){ 
								
								$tax_appiled = 1;
								$tax_percent = $shipping_detail[0]->tax_percent;
								
								$tax_amount = ($subtotal * $shipping_detail[0]->tax_percent) / 100;
												
								$total_amount += $tax_amount;
								$subtotal += $tax_amount;
								
							}
							?>
								
							
							<div class="col-sm-12 cart-calculator__item">
									<div class="col-sm-8 cart-calculator__item--head">
										<span>Sub Total</span>
										<?php if($tax_appiled == 1 && !empty($tax_percent)){ ?>
											<p style="margin: 0;font-size: 14px;font-weight: normal;">Including <span style="color: red;font-weight:bold"><?php echo $tax_percent.'%'; ?></span> Tax</p>
										<?php } ?>
									</div>
									<div class="col-sm-4  cart-calculator__item--value">
										<span id="total">
											<?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($subtotal); ?>
										</span>
										
									</div>
								</div>
							
								
							<?php /*if($shipping_detail[0]->is_tax_apply == 1 &&  $shipping_detail[0]->tax_type == "tax_on_cart" && !empty($shipping_detail[0]->tax_percent)){ ?>
								<div class="col-sm-12 cart-calculator__item">
									<div class="col-sm-8 cart-calculator__item--head">
										<span>Tax (<?php echo $shipping_detail[0]->tax_percent.'%'; ?>)</span>
									</div>
									<div class="col-sm-4  cart-calculator__item--value">
										<span>
											<?php 
												$tax_amount = ($subtotal * $shipping_detail[0]->tax_percent) / 100;
												
												$total_amount += $tax_amount;
												$subtotal += $tax_amount;
												
												echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($tax_amount);
											?>
										</span>
										
									</div>
								</div>
							<?php }*/ ?>
							
							<div class="col-sm-12 cart-calculator__item coupon_discont_price_box" style="display:none">
								<div class="col-sm-8 cart-calculator__item--head">
									<span>Coupon Discount</span>
								</div>
								<div class="col-sm-4  cart-calculator__item--value">
									<span id="coupon_discont_html"><?php echo $this->query_model->getSiteCurrencyTypeForAdmin(); ?>0</span>
									
								</div>
								
							</div>
								
							<?php if($shipping_detail[0]->is_shipping_apply == 1){ ?>
							<div class="col-sm-12 cart-calculator__item">
								<div class="col-sm-8 cart-calculator__item--head">
									<span>Shipping <?php echo ($shipping_detail[0]->shipping_type == "flat_rate") ? '( Flat rate )' : '';  ?></span>
								</div>
								<div class="col-sm-4  cart-calculator__item--value">
									<span><?php echo ($shipping_detail[0]->shipping_type == "flat_rate") ? $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($shipping_detail[0]->shipping_amount) : 'Free'; ?></span>
									
								</div>
								
							</div>
							<?php 
								$total_amount += ($shipping_detail[0]->shipping_type == "flat_rate" && !empty($shipping_detail[0]->shipping_amount)) ? $shipping_detail[0]->shipping_amount : 0;
							?>
							<?php } ?>
							
							
							
							<?php if($shipping_detail[0]->is_card_fees_apply == 1){ ?>
							<div class="col-sm-12 cart-calculator__item">
								<div class="col-sm-8 cart-calculator__item--head">
									<span>Credit Card Fees ( <?php echo ($shipping_detail[0]->card_fees_type == "percent") ? $shipping_detail[0]->card_fees.'%'  : $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($shipping_detail[0]->card_fees);  ?> ) </span>
								</div>
								<div class="col-sm-4  cart-calculator__item--value">
									<span>
									<?php 
										$credit_card_total_fees =  $this->custom_functions_model->get_credit_card_fees_amount($total_amount);
										echo $this->query_model->getSiteCurrencyTypeForAdmin().$credit_card_total_fees; 
									?>
									</span>
									
								</div>
								
							</div>
							<?php 
								$total_amount += $credit_card_total_fees;
							?>
							<?php } ?>
							
							<div class="col-sm-12 cart-calculator__item order-total">
								<div class="col-sm-8 cart-calculator__item--head">
									<span>Total</span>
								</div>
								<div class="col-sm-4 cart-calculator__item--value">
									<span class="product-price-wrapper">
										<span class="money" id="total_price"><?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($total_amount); ?></span>
									</span>
								</div>
							</div>
							<div class="col-sm-12 order_message">
								<p>Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our privacy policy.</p>
							</div>
						</div>
					</div>
					
					<button id="card-button" class="button-exclusive custom-default-btn submitOfferTrial checkout_btn client_secret" data-secret="">Place Order</button>
					
					<a href="javascript:void(0)" class="custom-default-btn submitBrintreePaid "  style="display:none">Place Order </a>
				
					<!--<button id="submitPaymentButton" class="button-exclusive btn btn-theme btn-lg btn-block checkout_btn client_secret" data-secret="">Place Order</button>
					<div class="purchase-now">
					   <a href="javascript:void(0)" class="button-exclusive btn btn-theme btn-lg btn-block checkout_btn submitBrintreePaid " style="display:none">Place Order</a>
					   </div>-->
					<!--<input class="btn btn-theme btn-lg btn-block checkout_btn submitOfferTrial" type="submit" name="submit"  value="Place Order" />-->
					
					<label for="website"  class="wave-d-none">website</label>
					<input type="text" id="website" name="website" class="optinwebsite"  placeholder="Website" value="">
					<input type="text" id="fax" name="fax" class="optinfax"   placeholder="Fax Number" value="">
					<label for="comment1"  class="wave-d-none">comment</label>
					<input type="text" id="comment1" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">
				
					<input  name="payment_method_nonce" type="hidden" id="payment_method_nonce" />
					<input  type="hidden" id="client_token" value="<?php echo !empty($clientToken) ? '1' : '0';  ?>" />
					<input  type="hidden" id="form_error" value="1" />
					
					<input id="subtotal_amount" name="subtotal" value="<?php  echo $this->custom_functions_model->price_number_format($subtotal); ?>" type="hidden">
					<input id="total_amount" name="amount" value="<?php  echo $this->custom_functions_model->price_number_format($total_amount); ?>" type="hidden">
					
				</div>
			</div>
			
		<?php }else{ ?>
			<div class="empty_cart col-lg-12 mb-md--50">
				<div class="content_block text-center">
					<p><img src="<?php echo base_url().'assets_admin/products/images/cart.png'; ?>"></p>
					<p class="message">Your cart is currently empty.</p>
					<p><a href="<?php echo base_url().'products'; ?>" class="custom-default-btn empty_cart_btn">Return To Shop</a></p>
					
				</div>
			</div>
		<?php } ?>
		</form>
		</div>
		</div>
		</div>
		</div>
	</div>
	<!--------------------->
	
</div>

<div style="clear:both"></div>
<!-- .main .container -->
 <button id="tokenize" class="display-none" style="display:none">Get Token</button> 

<?php $this->load->view('includes/footer'); ?>


<script>

$(window).load(function(){
	$("#applied_coupon").val(0);
	$("#coupon_code").val('');
	$("#coupon_discount").val(0);
	$("#coupon_discont").val(0);
	$('#coupon').val('');
	$('#coupon').attr('is_updated_cart',0);
	$('#total_amount').val('<?php echo $this->custom_functions_model->price_number_format($total_amount); ?>');
	
	var state_dropdown = $('.state_dropdown').val();
	var country_id = '<?php echo $selected_country_id; ?>';
	
	get_cities_list_html(country_id,state_dropdown);
})

$(document).ready(function(){
	
	$('body').on('change','.state_dropdown',function(){
		var state_dropdown = $(this).val();
		var country_id = '<?php echo $selected_country_id; ?>';
		
		get_cities_list_html(country_id,state_dropdown);
	});

	
	$('body').on('click','#applyCouponBtn',function(){
		
		var site_currency_type = $('#site_currency_type').val();
		$(".coupon_discont_price_box").hide();
		var coupon_code = $('#coupon').val();
		//var dojocart_id = $('#dojocart_id').val();
		var applied_coupon = $("#applied_coupon").val();
		var coupon_discont = $("#coupon_discont").val();
		var total_amount = $("#total_amount").val();
		var subtotal_amount = $("#subtotal_amount").val();
		var is_updated_cart = $("#coupon").attr('is_updated_cart');
		
		$.ajax({
			type : 'POST',
			url : '<?php echo base_url().'products/ajax_apply_coupon_code' ?>',
			dataType : 'json',
			data : {coupon_code : coupon_code,subtotal_amount:subtotal_amount,total_amount:total_amount,is_updated_cart:is_updated_cart},
			
		}).done(function(result){
			//alert('asdfasdf');
			$('#couponResult').show();
			if(result.status == 1){
				
				var discount_type = result.discount_type;
				var discount_percent = result.discount_percent;
				var couponDiscount = result.discount;
				
				var discountOff = site_currency_type+result.discount;
				if(discount_type == "percent"){
					/*var old_sub_total_price = $("#subtotal_amount").val();
					
					if(applied_coupon == 0){
						couponDiscount = (parseFloat(old_sub_total_price) * parseFloat(discount_percent)) / 100;
						
					}else if(applied_coupon == 1){
						couponDiscount = parseFloat(old_sub_total_price) + parseFloat(coupon_discont);
						couponDiscount = (parseFloat(couponDiscount) * parseFloat(discount_percent)) / 100;
					}*/
					
					couponDiscount = parseFloat(couponDiscount);
					couponDiscount = couponDiscount.toFixed(2);
					discountOff = result.discount_percent+'%';
				}else{
					couponDiscount = parseFloat(couponDiscount);
					couponDiscount = couponDiscount.toFixed(2);
				}
				
				$("#couponResult").html('<div class="alert alert-success"><?php echo $this->query_model->getStaticTextTranslation('you_have_appiled_promo_code'); ?> “'+coupon_code+'” <?php echo $this->query_model->getStaticTextTranslation('to_receive'); ?> “'+discountOff+'” <?php echo $this->query_model->getStaticTextTranslation('off'); ?>.</div>' );
				$(".coupon_discont_price_box").show();
				$("#coupon_discont_html").html('-'+site_currency_type+couponDiscount);
				$("#coupon_discont").val(couponDiscount);
				
				
				//alert('oldTotalPrice=>'+oldTotalPrice+'<=couponDiscount=>'+couponDiscount+'<=coupon_discont=>'+coupon_discont);
				
				if(applied_coupon == 0){
					//alert('pass');
					var oldTotalPrice = $("#total_amount").val();
					var newPrice = parseFloat(oldTotalPrice) - parseFloat(couponDiscount);
					//newPrice = newPrice.toFixed(2);
				}else if(applied_coupon == 1){
					//alert('fail');
					var oldTotalPrice = $("#total_amount").val();
					//alert('oldTotalPrice=>'+oldTotalPrice+'<=couponDiscount=>'+couponDiscount+'<=coupon_discont=>'+coupon_discont); 
					var newPrice = (parseFloat(oldTotalPrice) - parseFloat(couponDiscount)) + parseFloat(coupon_discont);
					//newPrice = newPrice.toFixed(2);
				}
				
				
				$("#total_price").html(site_currency_type+currencyFormat(newPrice));
				$("#total_amount").val(newPrice.toFixed(2));
				//$("#total_amount").attr('newval',newPrice.toFixed(2));
				
				$("#applied_coupon").val(1);
				$("#coupon_code").val(coupon_code);
				$("#coupon_discount").val(couponDiscount);
				
				checkAmountAndAction(newPrice); // kz 11/06/2019
				
				$('.remove_cart_coupon_box').show();
				$('#coupon').attr('readonly','readonly');
				$('#applyCouponBtn').addClass('cart_coupon_applied');
				
				return false;
				
			}else{
				
				if(applied_coupon == 1){
					var oldTotalPrice = $("#total_amount").val();
					if(oldTotalPrice <= 0){
						console.log('Err1coupon_discont=>'+coupon_discont+'===>'+oldTotalPrice);
						var newPrice = parseFloat(coupon_discont) - parseFloat(oldTotalPrice.replace('-', ''));
						//alert('newPrice1=>'+newPrice);
					}else{
						console.log('Err2coupon_discont=>'+coupon_discont+'===>'+oldTotalPrice);
						var old_price = $("#total_price").html();
						old_price = old_price.replace(site_currency_type, '');
						old_price = currencyNumberFormat(old_price);
						
						var newPrice =  parseFloat(old_price) + parseFloat(coupon_discont);
						
						/*var alreadySaleTaxAmount = $("#total_tax").html();
						alreadySaleTaxAmount = alreadySaleTaxAmount.replace(site_currency_type, '');
						alreadySaleTaxAmount = currencyNumberFormat(alreadySaleTaxAmount);
						//var newPrice =  parseFloat($('#amount').val()) + parseFloat(alreadySaleTaxAmount);
						var newPrice =  parseFloat(old_price) + parseFloat(alreadySaleTaxAmount);*/
						
						//alert(parseFloat($('#amount').val())+'===>'+parseFloat(alreadySaleTaxAmount)+'==>'+newPrice);
					}
					//newPrice = newPrice.toFixed(2);
					$("#total_price").html(site_currency_type+currencyFormat(newPrice));
					$("#total_amount").val(newPrice.toFixed(2));
					
				}
				$("#applied_coupon").val(0);
				$("#coupon_code").val('');
				$("#coupon_discount").val(0);
				
				var couponErr = 'Invalid coupon code. Please re-enter a valid code.';
				var showerror = 1;
				if(result.status == 2){
					couponErr = 'The coupon code you entered has expired.';
				}else if(result.status == 3){
					if(applied_coupon == 1){
						couponErr = 'Please apply coupon code again.';
						 showerror = 1;
					}else{
						 showerror = 0;
					}
				}else if(result.status == 4){
					var currency_symbol = '<?php echo $this->query_model->getSiteCurrencyTypeForAdmin(); ?>'
					couponErr = 'Minimum cart value for this coupon is '+currency_symbol+result.minimum_cart_amount+'. Add more items to apply the discount.';
				}else if(result.status == 5){
					couponErr = 'The coupon code you entered is not applicable.';
				}
				
				if(showerror == 1){
					$("#couponResult").html('<div class="alert alert-danger">'+couponErr+'</div>' );
				}
				
				
				checkAmountAndAction(newPrice); // kz 11/06/2019
				
				$('.remove_cart_coupon_box').hide();
				$('#coupon').removeAttr('readonly');
				$('#applyCouponBtn').removeClass('cart_coupon_applied');
				$(function() {
					setTimeout(function(){
						$("#couponResult").fadeOut('hide');
					},100000)
				});
			}
		});
	})
	
$('body').on('click','.remove_cart_coupon_box',function(){
	removeCoupon();
})

	
	
function checkAmountAndAction(amount){
	
	  if(amount <= 0){
	 
	  }else{
		
		<?php if($stripePayment['stripe_payment'] == 1 && $stripePayment['stripe_sca_payment'] == 1 ){ 
					$mainLoc =  $this->query_model->getMainLocation();
					$location_id = $mainLoc[0]->id;
			?>
			var location_id = '<?php echo $location_id; ?>';
			var payment_intent_id = $('#payment_intent_id').val();
			
			 if (amount > 0 && payment_intent_id != "") {
				 amount = amount.toFixed(2);
				 amount = amount.toString().replace('.','');
				//alert(amount);return false;
				 $.ajax({

					url : '<?php echo base_url("starttrial/ajaxStripePaymentIntent"); ?>',
						type : 'POST',
						dataType :'json',
						data :{location_id:location_id,payment_intent_id : payment_intent_id, amount:amount, stripe_action: 'UpdatePaymentIntent'},
						success:function(data){
							
							
							
						}

				});
			 }
			<?php } ?>
			
	  }
}
	
	
function currencyFormat(num) {
  return num.toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,')
}

function currencyNumberFormat(num) {
  return num.replace(',', '');
}


})

function get_cities_list_html(country_id = "",state_dropdown){
	$.ajax({
			type : 'POST',
			url : '<?php echo base_url().'products/ajax_request' ?>',
			dataType : 'html',
			data : {state_dropdown : state_dropdown,country_id:country_id,action: "get_cities_by_state_id"},
			
		}).done(function(result){
			$('.cities_list').html(result);
		});
}
function removeCoupon(){
	
	$('#coupon').val('');
	$('#coupon').attr('is_updated_cart',1);
	$('#coupon').removeAttr('readonly');
	$('#applyCouponBtn').trigger('click');
}

</script>


<script>

 $(window).load(function(){
	$("#submitPaymentButton").removeAttr('disabled'); //braintree
	
	var cToken = $('#client_token').val();
		
		if(cToken == 1){

			$('.submitOfferTrial').hide();

			$('.submitBrintreePaid').show();

		}else{

			$('.submitOfferTrial').show();

			$('.submitBrintreePaid').hide();

		}
})

	$(document).ready(function(){
		
		$('.submitOfferTrial').click(function(){
			var err = 0
			var name=$('#form_name').val();
			
			if(name.length == 0){
				var err = 1;
				$('#form_name').after('<div class="reds form_name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
			}else{
				if(! /\s/g.test(name)){
					var err = 1;
					$('#form_name').after('<div class="reds form_name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
				}
			}
			
			
			var telephoneId = 'form_phone';
			var phoneError = 'form_phone_error';
			var telephone=$('#'+telephoneId).val();
			<?php 
				if($site_settings[0]->international_phone_fields != 1){
					if($site_settings[0]->phone_required == 1){ ?>
				if(telephone.length <= <?php echo $phoneNumberMaxLength - 1; ?> || telephone.length == 0){
					var err = 1;
					$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
					
				} 
				<?php //}
				}else{ ?>
				
					if(telephone.length <= <?php echo $phoneNumberMaxLength - 1; ?> && telephone.length > 0){
							$('#'+telephoneId).after('<div class="reds '+phoneError+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
							var err = 1;
						}else{
							//var err = 0;
							$('.'+phoneError).hide();
						}
			<?php 	} 
				}else{
					if($site_settings[0]->phone_required == 1){
			?>
			
			
				var filter = /^[- +()]*[0-9][- +()0-9]*$/;
				if (filter.test(telephone)) {
					$('.'+phoneError).hide();
				}
				else {
					$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
					var err = 1;
				}	
			<?php }else{ ?>
					if(telephone.length == 0){
						$('.'+phoneError).hide();
					}else{
						var filter = /^[- +()]*[0-9][- +()0-9]*$/;
						if (filter.test(telephone)) {
							$('.'+phoneError).hide();
						}
						else {
							$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
							var err = 1;
						}	
					}	
			<?php		}	?> 
			
			<?php }?>
				
				
			
			//var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
			var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
			var email=$('#form_email').val();
			if(email.length == 0 || emailfilter.test($("#form_email").val()) == false){
				var err = 1;
				$('#form_email').after('<div class="reds form_email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
			}else{

				var email_resp = checkEmailAddressIsValid(email); 
				if(email_resp == 1){
					var err = 1;
					$('#form_email').after('<div class="reds form_email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
				}
			}
			
			
			var address=$('#form_address').val();
			
			if(address.length == 0){
				var err = 1;
				$('#form_address').after('<div class="reds form_address_error ">Enter a valid address</div>');
			}
			
			
			
			var zip_code=$('#zip_code').val();
			
			if(zip_code.length == 0){
				var err = 1;
				$('#zip_code').after('<div class="reds form_zip_error">Enter a valid zip code</div>');
			}
			
			$('.city_error').remove();
			var city=$('#cities').val();
			if(city == '' || city == null){
				var err = 1;
				$('#cities').after('<div class="reds city_error">Select a city</div>');
			}
		
			<?php if($paymentDetail[0]->paypal_payment == 0 && $paymentDetail[0]->gocardless_payment == 0){ ?>
			<?php if($paymentDetail[0]->stripe_ideal_payment == 1){ ?>
				
				
				var account_holder_name=$('#account_holder_name').val();
				//alert(card_name); return false;
				if(account_holder_name.length == 0){
					var err = 1;
					$('#account_holder_name').after('<div class="reds account_holder_name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_account_name'); ?></div>');
				}
				
				var bank_name=$('#bank_name').val();
				if(bank_name == '' || bank_name == null){
					var err = 1;
					$('#bank_name').after('<div class="reds bank_name_error"><?php echo $this->query_model->getStaticTextTranslation('select_bank_name'); ?></div>');
				}
				
			<?php }else{?>
			var card_name=$('#card_name').val();
				//alert(card_name); return false;
				if(card_name.length == 0){
					var err = 1;
					$('#card_name').after('<div class="reds card_name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_card_name'); ?></div>');
				}
					
			<?php if($stripePayment['stripe_payment'] == 1 && $stripePayment['stripe_sca_payment'] == 1 ){ ?> 
			
			<?php } else{ ?>
			
			var credit_card_number=$('#credit_card_number').val();
					//alert(credit_card_number); return false;
					if(credit_card_number.length == 0){
						var err = 1;
						$('#credit_card_number').after('<div class="reds credit_card_number_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_card_number'); ?></div>');
					}
					
			var cvv=$('#cvv').val();
					//alert(cvv); return false;
					if(cvv.length == 0){
						var err = 1;
						$('#cvv').after('<div class="reds cvv_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_cvv'); ?></div>');
					}
					
			$('.exp_month_error').remove();
			var exp_month=$('#exp_month').val();
					if(exp_month == '' || exp_month == null){
						var err = 1;
						$('#exp_month').after('<div class="reds exp_month_error"><?php echo $this->query_model->getStaticTextTranslation('select_exp_month'); ?></div>');
					}
			
			$('.exp_year_error').remove();
			var exp_year=$('#exp_year').val();
					if(exp_year == '' || exp_year == null){
						var err = 1;
						$('#exp_year').after('<div class="reds exp_year_error"><?php echo $this->query_model->getStaticTextTranslation('select_exp_year'); ?></div>');
					}
			<?php } ?>
			<?php } ?>
			<?php } ?>
			
			$('#form_error').val(err);
			
			if(err == 0){
				
				<?php if(!empty($paymentDetail) && $paymentDetail[0]->braintree_payment == 1){?>
					var payment_method_nonce = $('#payment_method_nonce').val();
					if(payment_method_nonce != ""){
						$(this).hide();
						$(".submitBrintreePaid").hide();
					}else{
						$(this).hide();
						$("#paymentMethodResult").html('<div class="alert alert-danger"> <?php echo $this->query_model->getStaticTextTranslation('invalid_credit_card_detail'); ?></div>' ); 
						return false;
					}
						
						
					<?php }else{ ?>
					
						$(this).hide();
					<?php } ?>
				
				$(this).after('<a href="javascript:void(0)" class="custom-default-btn processinBtn" style="max-width: 340px;" ><?php echo $this->query_model->getStaticTextTranslation('processing_please_wait'); ?></a>');
				
				return true;
			} else{
				return false;
			}
			
		});	
			
			
			$('#form_name').keyup(function(){
				
					if($(this).val().length > 0){
						$('.form_name_error').hide();
					} else{
						$('#form_name').after('<div class="reds form_name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
						
					}
			});
			
			
			
			$('#form_phone').keyup(function(){
					
					
					$('.form_phone_error').hide();
			});
			
			
			$('#form_email').keyup(function(){
					var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
					var email=$('#form_email').val();
					if($(this).val().length == 0 || emailfilter.test($("#form_email").val()) == false){
						$('#form_email').after('<div class="reds form_email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
					} else{
						
						var email_resp = checkEmailAddressIsValid(email); 
		
						if(email_resp == 1){
							$('#form_email').after('<div class="reds form_email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						}else{
							$('.form_email_error').hide();
						}
					}
			});
			
			$('body').on('change','#cities',function(){
				if($(this).val() != ''){
					$('.city_error').remove();
				} else{
					$('.city_error').show();
					$('#cities').after('<div class="reds city_error">Select a city</div>');
				}
			})
			
			
			<?php if($paymentDetail[0]->paypal_payment == 0 && $paymentDetail[0]->gocardless_payment == 0){ ?>
			<?php if($paymentDetail[0]->stripe_ideal_payment == 1){ ?>
					$('#account_holder_name').keyup(function(){
							if($(this).val().length > 0){
								$('.account_holder_name_error').hide();
							} else{
								$('#account_holder_name').after('<div class="reds account_holder_name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_account_name'); ?></div>');
								
							}
					});
						
					$('#bank_name').change(function(){
						
						if($(this).val() != ''){
							$('.bank_name_error').hide();
						} else{
							$('.bank_name_error').show();
							$('#bank_name').after('<div class="reds bank_name_error"><?php echo $this->query_model->getStaticTextTranslation('select_bank_name'); ?></div>');
						}
				});
			<?php }else{ ?>
			
			$('#card_name').keyup(function(){
					if($(this).val().length > 0){
						$('.card_name_error').hide();
					} else{
						$('#card_name').after('<div class="reds card_name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_card_name'); ?></div>');
						
					}
			});

			$("#credit_card_number,#zip_code").keydown(function(e) {
				// Allow: backspace, delete, tab, escape, enter and .
				if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190]) !== -1 ||
				  // Allow: Ctrl+A,Ctrl+C,Ctrl+V, Command+A
				  ((e.keyCode == 65 || e.keyCode == 86 || e.keyCode == 67) && (e.ctrlKey === true || e.metaKey === true)) ||
				  // Allow: home, end, left, right, down, up
				  (e.keyCode >= 35 && e.keyCode <= 40)) {
					 
				  // let it happen, don't do anything
				  return;
				}
				// Ensure that it is a number and stop the keypress
				if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
				  e.preventDefault();
				}
				
			  });
  
			 /* $('#credit_card_number').keypress(function(event){

		       if(event.which != 8 && isNaN(String.fromCharCode(event.which))){
		           event.preventDefault(); //stop character from entering input
		       }
			   
			   //event.target.value = event.target.value.replace(/[^0-9]/g,'')

			 }); */


			$('.cc_number').keyup(function(){
		        var ccnum = $(this).val();
		        var two_digit = ccnum.substr(0, 2);
		        

		        var reg_amcExp =  new RegExp('^3[47][0-9]{13}$');
		        if( two_digit == 34 || two_digit == 37 || reg_amcExp.test(ccnum)){
		          $('.cc_number').after('<div class="reds cc_number_error"><?php echo $this->query_model->getStaticTextTranslation('card_not_accecpted'); ?></div>');
		          $('.credit_card_number_error').hide();
		        } else{
		          $('.cc_number_error').hide();
		          $('.credit_card_number_error').hide();

		        } 


      });
			
			$('#credit_card_number').keyup(function(){
				
				
					if($(this).val().length > 0){
						var value = $(this).val();
						if (!$.isNumeric(value )) {
							$(this).val('');
							$('#credit_card_number').after('<div class="reds credit_card_number_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_credit_card_number'); ?></div>');
						}else{
							
							$('.credit_card_number_error').hide();
						}
					} else{
						$('#credit_card_number').after('<div class="reds credit_card_number_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_card_number'); ?></div>');
						
					}
			});
			
			$('#cvv').keyup(function(){
					if($(this).val().length > 0){
						$('.cvv_error').hide();
					} else{
						$('#cvv').after('<div class="reds cvv_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_cvv'); ?></div>');
						
					}
			});
			
			$('#exp_month').change(function(){
					if($(this).val() != ''){
						$('.exp_month_error').remove();
					} else{
						$('.exp_month_error').show();
						//$('#exp_month').after('<div class="reds exp_month_error">Select your Exp month</div>');
						
					}
			});
			
			$('#exp_year').change(function(){
					if($(this).val() != ''){
						$('.exp_year_error').remove();
					} else{
						$('.exp_year_error').show();
						//$('#exp_year').after('<div class="reds exp_year_error">Select your Exp year</div>');
						
					}
			});
			
			<?php } } ?>
		
	});
	
	
	function textRequired(elem){
			var error_class = $(elem).attr("error_class");
			var error_msg = $(elem).attr("error_msg");
			var field_name = $(elem).attr("name");
			
			var value = $(elem).val();
			
			if(value.length > 0){
				$(elem).val(value);
				$('.'+error_class).hide();
			}else{
				$(elem).after('<div class="reds '+error_class+' ">'+error_msg+'</div>');
				$(elem).val(value);
			}
			/*if(/^\s*$/.test(value)){
				value = '';
			}*/
			
		  }
</script>





<?php if(!empty($clientToken)){ ?>


<script src="https://js.braintreegateway.com/web/3.23.0/js/client.min.js"></script>
<!-- TODO change to select box -->
<div class="display-none"> <select id="autofill">
  <option value="" disabled selected>Autofill</option>
  <option value="4111111111111111,123,12/2019,12345">Valid Card</option>
  <option value="4111111111111113,123,12/2019,12345">Bad Number</option>
  <option value="4111111111111111,123a,12/2019,12345">Bad CVV</option>
  <option value="4111111111111111,123,12/2019,12345&">Bad Postal Code</option>
  <option value="4111111111111113,123a,12/2019,12345%">Bad Everything</option>
</select>
<button id="clear-errors">Clear Errors</button> 

<div id="top-level-error-message" class="error-message"></div>
</div>


<script>
// Put your client token here
var AUTHORIZATION = '<?php echo $clientToken; ?>';

var client;

//var autofill = document.querySelector('#autofill');
var autofill = document.querySelector('#autofill');
var clearErrors = document.querySelector('#clear-errors');
var tokenize = document.querySelector('#tokenize');

var ccFields = document.querySelector('#credit-card-fields');
//var billingAddressFields = document.querySelector('#billing-address-fields');

var number = document.querySelector('#credit_card_number');
var cvv = document.querySelector('#cvv');
var expirationMonth = document.querySelector('#exp_month');
var expirationYear = document.querySelector('#exp_year');var cardname = document.querySelector('#card_name');
//var expirationDate = document.querySelector('#expiration-date');
//var postalCode = document.querySelector('#postal-code');

var fields = {
  number: ccFields.querySelector('#credit-card-number'),
  cvv: ccFields.querySelector('#credit-card-cvv'),
  expirationMonth: ccFields.querySelector('#credit-card-expiration-month'),
  expirationDate: ccFields.querySelector('#credit-card-expiration-year'),    cardname: ccFields.querySelector('#credit-card-name'),
  //expirationDate: ccFields.querySelector('#credit-card-expiration-date'),
  //postalCode: billingAddressFields.querySelector('#billing-address-postal-code')
};

function resetErrors() {
  var i;
  var errors = document.querySelectorAll('.error-message');

  for (i = 0; i < errors.length; i++) {
    errors[i].textContent = '';
  }
}

function renderFieldErrors(err) {
  err.forEach(function (field) {
    if (field.fieldErrors) {
      renderFieldErrors(field.fieldErrors);
    } else if (field.field in fields) {
      fields[field.field].querySelector('.error-message').textContent = field.message;
    }
  });
}

clearErrors.addEventListener('click', resetErrors);

autofill.addEventListener('change', function () {
  var values = autofill.value.split(',');

  number.value = values[0];
  cvv.value = values[1];
  expirationMonth.value = values[2];
  expirationYear.value = values[3];     // cardholderName.value = values[4];
  //expirationDate.value = values[2];
  //postalCode.value = values[3];
});

tokenize.addEventListener('click', function () {
  var values = {
    number: number.value,
    expirationMonth: expirationMonth.value,
    expirationYear: expirationYear.value,
    //expirationDate: expirationDate.value,
    cvv: cvv.value,	   // cardholderName: cardholderName.value,
   /* billingAddress: {
      postalCode: postalCode.value
    } */
  };

  resetErrors();

  client.request({
    endpoint: 'payment_methods/credit_cards',
    method: 'post',
    data: {
      creditCard: values
    }
  }, function (err, result) {
    var rawRequestError;

    if (err) {
      rawRequestError = err.details.originalError;

      if (rawRequestError.fieldErrors && rawRequestError.fieldErrors.length > 0) {
        renderFieldErrors(rawRequestError.fieldErrors[0].fieldErrors);
      } else {
        console.log('Something unexpected went wrong.');
        console.log(err);
      }
      return;
    }
	
	$('#payment_method_nonce').val(result.creditCards[0].nonce);

	//alert('Success: ' + result.creditCards[0].nonce); 
	
	
  });
});


braintree.client.create({
  authorization: AUTHORIZATION
}, function (clientErr, clientInstance) {
  if (clientErr) {
    console.log(clientErr);
    return;
  }
  client = clientInstance;
});


$(document).ready(function(){
	$('.submitBrintreePaid').click(function(){
		//$('#payment_method_nonce').val('');
		$('#tokenize').trigger('click');
		
		
		setTimeout(function () {
				var payment_method_nonce = $('#payment_method_nonce').val();
				if(payment_method_nonce != ''){
					//$('.submitBrintreePaid').hide();
					$('.submitOfferTrial').trigger('click');
					
				}else{
					$('.submitOfferTrial').trigger('click');
					//alert('Your card detail is wrong!'); return false;
				}
				
			}, 2000);
			
		
	})
	
})

</script>

<?php } ?>


<?php if($stripePayment['stripe_payment'] == 1 && $stripePayment['stripe_sca_payment'] == 1 ){ ?> 

<script>
	$(window).load(function(){
		<?php 
			$mainLoc =  $this->query_model->getMainLocation();
			$location_id = $mainLoc[0]->id;
		?>
			var location_id = '<?php echo $location_id; ?>';
			var amount = $('#total_amount').val();
			
			if(amount > 0 && location_id > 0){
				amount = amount.replace('.','');
				
				$.ajax({

					url : '<?php echo base_url("starttrial/ajaxStripePaymentIntent"); ?>',
						type : 'POST',
						dataType :'json',
						data :{location_id:location_id, amount:amount, stripe_action: 'CreatePaymentIntent'},
						success:function(data){
							
							if(data.res == 1){
								//alert(data.payment_intent_id+ '==>'+data.client_secret);
								$('#payment_intent_id').val(data.payment_intent_id);
								$('.client_secret').attr('data-secret',data.client_secret);
							}
							
						}

				});
			}
})
</script>

<script src="https://js.stripe.com/v3/"></script>
<script>
$(document).ready(function(){
	
	// Create a Stripe client.
	var stripe = Stripe("<?php echo $stripePayment['stripe_publishable_key']; ?>");

	// Create an instance of Elements.
	var elements = stripe.elements();
	console.log(stripe);
	
	// Custom styling can be passed to options when creating an Element.
// (Note that this demo uses a wider set of styles than the guide below.)
var style = {
  base: {
    color: '#32325d',
    fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
    fontSmoothing: 'antialiased',
    fontSize: '16px',
    '::placeholder': {
      color: '#aab7c4'
    }
  },
  invalid: {
    color: '#fa755a',
    iconColor: '#fa755a'
  }
};

// Create an instance of the card Element.
var card = elements.create('card', {
			hidePostalCode: true,
			style : style
			}
		);

// Add an instance of the card Element into the `card-element` <div>.
card.mount('#card-element');

// Handle real-time validation errors from the card Element.
card.addEventListener('change', function(event) {
  var displayError = document.getElementById('card-errors');
  if (event.error) {
    displayError.textContent = event.error.message;
	
  } else {
    displayError.textContent = '';
  }
});


var cardholderName = document.getElementById('card_name');
var cardButton = document.getElementById('card-button');
var clientSecret = cardButton.dataset.secret;

cardButton.addEventListener('click', function(ev) {
	
	cardholderName = document.getElementById('card_name');
	cardButton = document.getElementById('card-button');
	clientSecret = cardButton.dataset.secret;
	
	if($('#form_error').val() == 1){
		//alert('some fields are required');
		console.log('some fields are required');
		return false;
	}
		
	/**** check hunneypot before stripe sca payment ****/
	
	//if(offer_type != '' && offer_type == "paid"){
		
		var is_error = 0;
		var form_data = $( "#my-payment-form" ).serialize();
		$.ajax({
			url: "<?php echo base_url(); ?>site/check_stripe_sca_payment_hunneypot",
			type: "post",
			dataType: "json",
			data: {form_data:form_data,'action':'stripe_sca_hunneypot'},
			success:function(data){
				if(data.is_error == 1){
					is_error = 1;
					window.location.href = "<?php echo base_url().'site/thank_you'; ?>";
					return false;
				}else{
					
					
					  
					  stripe.confirmCardPayment(clientSecret, {
							payment_method: {
							  card: card,
							  billing_details: {
								name: cardholderName.value,
							  },
							},
						  })
						  .then(function(result) {
						 
						if (result.error) {
							
							var displayError = document.getElementById('card-errors');
							  if (result.error.message) {
								displayError.textContent = result.error.message;
								
							  } else {
								displayError.textContent = '';
							  }
							
							$('.submitOfferTrial').show();
							$('.processinBtn').hide();			
							console.log('error==>'+result.error.message);
							return false;
						  // Display error.message in your UI.
						} else {
						  // The payment has succeeded. Display a success message.
						 //$('#card-success').html('The payment has succeeded.');
						 
						 // alert('pass The payment has succeeded. Display a success message.=>'+result);
						  console.log('pass The payment has succeeded. Display a success message.=>'+result);
						  
						  $('.client_secret').removeClass('submitOfferTrial');
						  var form = document.getElementById('my-payment-form');
						  form.submit();
						  return false;
						}
					  });
					  
						//}
					
					
				}
				
			}
		});
	//}
	//alert(is_error); return false;
	
	
});

// Handle form submission.
var form = document.getElementById('my-payment-form');
form.addEventListener('submit', function(event) {
	event.preventDefault();

	  stripe.createToken(card).then(function(result) {
		if (result.error) {
		  // Inform the user if there was an error.
		  var errorElement = document.getElementById('card-errors');
		  errorElement.textContent = result.error.message;
		} else {
		  // Send the token to your server.
		  stripeTokenHandler(result.token);
		}
	  });
});

$('#submit-form').click(function(){
	var form = document.getElementById('my-payment-form');
	// Submit the form
	form.submit();
});

// Submit the form with the token ID.
function stripeTokenHandler(token) {
  // Insert the token ID into the form so it gets submitted to the server
  var form = document.getElementById('my-payment-form');
  var hiddenInput = document.createElement('input');
  hiddenInput.setAttribute('type', 'hidden');
  hiddenInput.setAttribute('name', 'stripeToken');
  hiddenInput.setAttribute('value', token.id);
  form.appendChild(hiddenInput);

  // Submit the form
  //form.submit();
}
});


</script>
<?php } ?>