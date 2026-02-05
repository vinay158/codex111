<?php $this->load->view('includes/header'); ?>
<?php  $this->load->view('includes/header/masthead'); ?>
<link href="<?php echo base_url().'assets_admin/products/style.css?v='.time(); ?>" rel="stylesheet">

<div class="main clearfix product_detail_page view_cart_page">
	<div class="trial-form about-trial-form about-alt-bg">
	  <div class="container">
		<div class="row  custom-row">
			
		  <div class="col-md-12 text-center">
			 <h2 class="page-main-heading">
				Cart
			</h2>
		  </div>
		</div>
	   
	  </div>
	</div>
	<!--------------------->
	<div class="container view_cart_section  small-container">
		<div class="row custom-row first_row ">
		<?php 
			$cart_items = $this->session->userdata('cart'); 
			
			if(!empty($cart_items)){
		?>
			<div class="col-lg-8 mb-md--50">
				<form class="cart-form" method="post" action="<?php echo base_url().'products/update_cart'; ?>">
					<div class="">
						<div class="col-12">
							<div class="table-content table-responsive cart_table">
							
								<table class="table">
									<thead>
										<tr>
											<th>&nbsp;</th>
											<th class="text-start" width="38%">Product</th>
											<th>Price</th>
											<th>Quantity</th>
											<th class="text-center">Total</th>
											<th>&nbsp;</th>
											
										</tr>
									</thead>
									<tbody>
									<?php
									$total_amount = 0;
									$subtotal = 0;
									
										foreach($cart_items as $product_key=> $item){ 
										
										$subtotal += $item['total_price'];
										$total_amount += $item['total_price'];
										$productInfo = $this->custom_functions_model->get_product_basic_fields($item['product_id']);
										
										$variantNameInfo = (isset($item['variant_name'])) ? $this->custom_functions_model->explodeVarintNames($item['variant_name']) : '';
									?>
										<tr>
											<td class="product-thumbnail text-start">
												<img src="<?php echo $productInfo['main_image']; ?>" alt="<?php echo $productInfo['title']; ?>">
											</td>
											<td class="product-name text-start wide-column">
												<h5>
													<a href="<?php echo $productInfo['url']; ?>"><?php echo $productInfo['title']; ?></a>
												</h5>
												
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
											</td>
											<td class="product-price">
												<span class="product-price-wrapper">
													<span class="money"><?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item['product_price']); ?></span>
												</span>
											</td>
											<td class="product-quantity">
												<!--<div class="quantity">
													<input type="number" class="quantity-input" name="qty" id="qty-1" value="<?php echo $item['qty'] ?>" min="1">
												<div class="dec qtybutton">-</div><div class="inc qtybutton">+</div></div>-->
												
												<div class="qty-input">
													<button class="qty-count qty-count--minus" data-action="minus" type="button">-</button>
													<input class="product-qty" type="number" name="cart[<?php echo $product_key; ?>][qty]" min="1" max="100" value="<?php echo $item['qty'] ?>" readonly="true">
													<button class="qty-count qty-count--add" data-action="add" type="button">+</button>
												</div>
												
											</td>
											<td class="product-total-price text-center">
												<span class="product-price-wrapper">
													<span class="money"><?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item['total_price']); ?></span>
												</span>
											</td>
											<td class="product-remove text-start"><a href="javascript:void(0)" class="remove_single_cart_item" cart_id="<?php echo $product_key; ?>"><i class="fa fa-times" aria-hidden="true"></i></a></td>
											
										</tr>
									<?php } ?>
									</tbody>
								</table>
							
							</div>  
						</div>
					</div>
					<div class="row custom-row button_box g-0 border-top pt--20 mt--20">
						<div class="col-sm-6">
							<!--<div class="coupon">
								<input type="text" id="coupon" name="coupon" class="cart-form__input" placeholder="Coupon Code">
								<button type="submit" class="cart-form__btn">Apply Coupon</button>
							</div>--->
							<a href="javascript:void(0)" class="cart-form__btn custom-default-btn clear_cart_btn">Clear Cart</a>
						</div>
						<div class="col-sm-6 text-sm-end">
							
							<button type="submit" name="update" value="update_cart" class="cart-form__btn  custom-default-btn update_cart_btn">Update Cart</button>
						</div>
					</div>
				</form>
			</div>
			<div class="col-lg-4">
				<div class="cart-collaterals">
					<div class="row  cart-totals">
						<h5 class="">Cart totals</h5>
						<div class="cart-calculator  ">
							<div class="col-sm-12  cart-calculator__item">
								<div class="col-sm-8 float-left cart-calculator__item--head">
									<span>Subtotal</span>
								</div>
								<div class="col-sm-4 float-right cart-calculator__item--value">
									<span><?php echo $this->query_model->getSiteCurrencyTypeForAdmin(); ?><?php echo $this->custom_functions_model->price_number_format($subtotal); ?></span>
								</div>
							</div>
							
							<?php if($shipping_detail[0]->is_tax_apply == 1 &&  $shipping_detail[0]->tax_type == "tax_on_cart" && !empty($shipping_detail[0]->tax_percent)){ ?>
								<div class="col-sm-12 cart-calculator__item">
									<div class="col-sm-8 cart-calculator__item--head">
										<span>Tax (<?php echo $shipping_detail[0]->tax_percent.'%'; ?>)</span>
									</div>
									<div class="col-sm-4  cart-calculator__item--value">
										<span>
											<?php 
												$tax_amount = ($subtotal * $shipping_detail[0]->tax_percent) / 100;
												
												$total_amount += $tax_amount;
												
												echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($tax_amount);
											?>
										</span>
										
									</div>
								</div>
							<?php } ?>
							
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
										<span class="money">$<?php echo $this->custom_functions_model->price_number_format($total_amount); ?></span>
									</span>
								</div>
							</div>
						</div>
					</div>
					<a href="<?php echo base_url().'checkout'; ?>" class="custom-default-btn checkout_btn">
						Proceed To Checkout
					</a>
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
		</div>
	</div>
	<!--------------------->
	
</div>

<div style="clear:both"></div>
<!-- .main .container -->


<?php $this->load->view('includes/footer'); ?>


<script>
	$(document).ready(function(){
		$('body').on('click','.remove_single_cart_item',function(){
			var cart_id = $(this).attr('cart_id');
			
			
			$.ajax({
					type:"POST",
					dataType : 'json',
					url: "<?php echo base_url().'products/ajax_request' ?>",
					data: {cart_id:cart_id,action: "remove_single_cart_item"},
					success: function(data){
						if(data.res == 1){
							window.location.href = "<?php echo base_url().'cart'; ?>"
						}
					}
			});	
			
		})
		
		$('body').on('click','.clear_cart_btn',function(){
			
			$.ajax({
					type:"POST",
					dataType : 'json',
					url: "<?php echo base_url().'products/ajax_request' ?>",
					data: {action: "clear_cart_items"},
					success: function(data){
						if(data.res == 1){
							window.location.href = "<?php echo base_url().'cart'; ?>"
						}
					}
			});	
			
		})
		
		
		
		var QtyInput = (function () {
		var $qtyInputs = $(".qty-input");

		if (!$qtyInputs.length) {
			return;
		}

		var $inputs = $qtyInputs.find(".product-qty");
		var $countBtn = $qtyInputs.find(".qty-count");
		var qtyMin = parseInt($inputs.attr("min"));
		var qtyMax = parseInt($inputs.attr("max"));

		$inputs.change(function () {
			var $this = $(this);
			var $minusBtn = $this.siblings(".qty-count--minus");
			var $addBtn = $this.siblings(".qty-count--add");
			var qty = parseInt($this.val());

			if (isNaN(qty) || qty <= qtyMin) {
				$this.val(qtyMin);
				$minusBtn.attr("disabled", true);
			} else {
				$minusBtn.attr("disabled", false);
				
				if(qty >= qtyMax){
					$this.val(qtyMax);
					$addBtn.attr('disabled', true);
				} else {
					$this.val(qty);
					$addBtn.attr('disabled', false);
				}
			}
		});

		$countBtn.click(function () {
			var operator = this.dataset.action;
			var $this = $(this);
			var $input = $this.siblings(".product-qty");
			var qty = parseInt($input.val());

			if (operator == "add") {
				qty += 1;
				if (qty >= qtyMin + 1) {
					$this.siblings(".qty-count--minus").attr("disabled", false);
				}

				if (qty >= qtyMax) {
					$this.attr("disabled", true);
				}
			} else {
				qty = qty <= qtyMin ? qtyMin : (qty -= 1);
				
				if (qty == qtyMin) {
					$this.attr("disabled", true);
				}

				if (qty < qtyMax) {
					$this.siblings(".qty-count--add").attr("disabled", false);
				}
			}

			$input.val(qty);
			
			get_product_price();
		});
	})();
	})
</script>

<style>
.sku_info .name{font-size: 13px;font-weight: 600 !important;}
</style>