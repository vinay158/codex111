<?php $this->load->view('includes/header'); ?>
<?php  $this->load->view('includes/header/masthead'); ?>
<link href="<?php echo base_url().'assets_admin/products/style.css?v='.time(); ?>" rel="stylesheet">

<div class="main clearfix product_detail_page">
	<div class="trial-form about-trial-form about-alt-bg">
	  <div class="container">
		<div class="row">
			
		  <div class="col-md-12 text-center">
			 <h2 class="page-main-heading">
				Product - <?php echo $product->title; ?>
			</h2>
		  </div>
		</div>
	   
	  </div>
	</div>
	<!-- END .sidebar .vertical -->
	 <div class="container">
		<div class="row">
		  <div class="col-md-12	 col-xs-12 col-sm-6 product_detail_box">
				<div class="col-md-6 text-left left_box">
					<div class="tm-prodetails-images">
					<?php if(!empty($productImages)){ ?>
						<div class="tm-prodetails-largeimages">
						<?php 
						$i = 1;
							foreach($productImages as $image){ 
								$full_image_url = base_url().'upload/products/'.$image;
								$image_url = base_url().'upload/products/thumb/'.$image;
						?>	
							<div class="tm-prodetails-largeimage">
								<a data-fancybox="tm-prodetails-imagegallery"
									href="<?php echo $full_image_url; ?>"
									data-caption="<?php echo ucfirst($product->title).' - Image #'.$i; ?>">
									<img src="<?php echo $image_url; ?>"
										alt="<?php echo $product->title; ?>">
								</a>
							</div>
						<?php $i++; } ?>	
						</div>
						<?php if(!empty($productImages) && count($productImages) > 1){ ?>
						<div class="tm-prodetails-thumbnails">
						<?php 
							foreach($productImages as $image){ 
								$image_url = base_url().'upload/products/thumb/'.$image;
						?>	
							<div class="tm-prodetails-thumbnail">
								<img src="<?php echo $image_url; ?>"
									alt="<?php echo $product->title; ?>">
							</div>
							<?php } ?>	
						</div>
						<?php } ?>
					<?php } ?>
					</div>
				</div>

				<div class="col-md-6 text-left right_box">
					<div class="product_title"><h2><?php echo $product->title; ?></h2></div>
					
					<form method="post" id="productCartForm">
					<?php 
						$productPrice = $this->custom_functions_model->getProductDefaultPrice($product->id); 
						//echo '<pre>productPrice'; print_r($productPrice); die;
					?>
					<?php /*if(isset($productPrice['max_price'])){ ?>
						<div class="varinat_price_box"><span class="price"><?php echo $this->custom_functions_model->getProductPriceHtml($product->id); ?></span></div>
					<?php }*/ ?>
					<div class="product_sku_box" style="display:none">
						<span class="heading_label">SKU: </span><span class="product_sku"></span>
					</div>
					<div class="orignal_price_box" style="display:none">
						<span class="product_sale_price"></span>
						<span class="product_original_price"></span>
						<span class="discount_title"></span>
						<!--<span class="discount_percent"></span>-->
					</div>
					<div class="price_box">
						<span class="heading_label">Total Price: </span><span class="price_sybmol"><?php echo $this->query_model->getSiteCurrencyTypeForAdmin(); ?></span><span class="product_price"><?php echo (isset($productPrice['min_price'])) ? $productPrice['min_price'] : ''; ?></span>
						
						<span class="product_original_price"></span>

						
						<?php if($shipping_detail[0]->is_tax_apply == 1 &&  $shipping_detail[0]->tax_type == "tax_on_per_product" && !empty($product->tax)){ ?>
							<p>Inclusive of <?php echo $product->tax; ?>% Tax</p>
						<?php } ?>
					</div>
					
					
					<?php if($product->is_varible_product == 1 && !empty($product_variants)){ ?>
					<div class="col-md-6 nopadding">
						<?php $attribute_names = $this->custom_functions_model->getProductAttributeNames($product->attributes); ?>
						<div><span  class="heading_label">Select - <?php echo !empty($attribute_names) ? implode(' & ',$attribute_names) : '' ?></span></div>
						<div class="product_variant_box">
							<select class="form-control product_variant_option" name="product_variant_id">
								<!--<option value="">-Select Attribute-</option>-->
							<?php 
								foreach($product_variants as $product_variant){
									if($product_variant->price > 0){
										$product_attributes = !empty($product_variant->attribute_value_ids) ? json_decode($product_variant->attribute_value_ids, true) : '';
										
										$variant_name = $this->custom_functions_model->get_varinat_name_to_ids($product_attributes);
										
										if(!empty($variant_name)){
							?>					
								<option value="<?php echo $product_variant->id; ?>" <?php echo (isset($productPrice['varinat_id']) && $productPrice['varinat_id'] == $product_variant->id) ? 'selected=selected' : ''; ?>><?php echo $variant_name; ?></option>
							<?php
										}
									}
								} 
							?>
							</select>
						</div>
					</div>
					<?php } ?>
					
					
					<div class="col-md-12 col-xs-12 nopadding qty_block_section">
						<div class="col-md-2 nopadding">
							<span class="heading_label">Quantity:</span>
						</div>
						<div class="col-md-10 qty_block">
							<div class="qty-input">
								<button class="qty-count qty-count--minus" data-action="minus" type="button">-</button>
								<input class="product-qty" type="number" name="qty" min="1" max="100" value="1" readonly="true">
								<button class="qty-count qty-count--add" data-action="add" type="button">+</button>
							</div>
						</div>
					</div> 
						<input type="hidden" id="is_varible_product" name="is_varible_product" value="<?php echo $product->is_varible_product; ?>">
						<input type="hidden" id="product_id" name="product_id" value="<?php echo $product->id; ?>">
						<input type="hidden" class="product_total_price" value="<?php echo (isset($productPrice['min_price'])) ? $productPrice['min_price'] : ''; ?>">
					</form>
					
					<?php 
						$is_out_of_stock = 0;
						if($product->is_varible_product == 0 && $product->qty == 0){
							$is_out_of_stock = 1;
						}
						
					?>
					<div class="col-md-12 col-xs-12 nopadding add_to_cart_box" style="display:<?php echo ($is_out_of_stock == 1) ? 'none' : 'block'; ?>">
						<a href="javascript:void(0)" class="btn btn-theme btn-lg btn-block add_to_cart_btn"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Add To Cart</a>
						<a href="<?php echo base_url().'cart'; ?>" class="btn btn-theme btn-lg btn-block go_to_cart_btn" style="display:none">Go To Cart <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
					</div>
					
					<div class="col-md-12 col-xs-12 nopadding out_of_stock_box" style="display:<?php echo ($is_out_of_stock == 1) ? 'block' : 'none'; ?>">
						<a href="javascript:void(0)" class="btn btn-theme btn-lg btn-block out_of_stock_btn" >Out of Stock</a>
					</div>
					
					
					
					<div class="clearfix"></div>
					<div class="description"><p><?php echo $product->description; ?></p></div>
					<?php if(!empty($product_category)){ ?>
					<div class="category"><p><b>Category: </b><?php echo $product_category[0]->title; ?></p></div>
					<?php } ?>
					
					
				</div>
		  </div>
		  
		
		  
		</div>
  </div>
	<!-- END .main_content -->
</div>

<div style="clear:both"></div>
<!-- .main .container -->


<?php $this->load->view('includes/footer'); ?>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets_admin/products/product_slider/css/ionicons.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets_admin/products/product_slider/css/slick.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets_admin/products/product_slider/css/jquery.fancybox.min.css">
<script src="<?php echo base_url(); ?>assets_admin/products/product_slider/js/slick.min.js"></script>
<script src="<?php echo base_url(); ?>assets_admin/products/product_slider/js/jquery.fancybox.min.js"></script>
<script src="<?php echo base_url(); ?>assets_admin/products/product_slider/js/main.js?v=<?php echo time(); ?>"></script>


<script>
	$('.product-qty').val(1);
	get_product_price();
	
	
	$(document).ready(function(){
		
		$('body').on('change','.product_variant_option',function(){
			//var varinat_id = $(this).val();
			//var product_id = '<?php echo $product->id; ?>';
			get_product_price();
			
		})
		
		$('body').on('click','.add_to_cart_btn',function(){
			get_product_price('add_to_cart');
		})
		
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
	
	
	function get_product_price(request_type = ""){
		
		var formData = $('#productCartForm').serialize();
		
		if(request_type == "add_to_cart"){
			
			$.ajax({
					type:"POST",
					dataType : 'json',
					url: "<?php echo base_url().'products/ajax_request' ?>",
					data: {formData:formData,action: "add_to_cart"},
					success: function(data){
						if(data.res == 1){
							$('.add_to_cart_btn').hide();
							$('.go_to_cart_btn').show();
							
							if(data.count_cart_items > 0){
								$('.cart_count_icon').css('display','inline-flex');
								$('.cart_count_icon').html(data.count_cart_items);
								$('.cart_count_icon').addClass('blink_me');
							}
							
						}
					}
			});	
			
		}else{
			$.ajax({
					type:"POST",
					dataType : 'json',
					url: "<?php echo base_url().'products/ajax_request' ?>",
					data: {formData:formData,action: "get_product_price"},
					success: function(data){
						if(data.res == 1){
							
							$('.product_price').html(data.total_price);
							$('.product_total_price').val(data.total_price);
							
							$('.orignal_price_box').hide();
							if(data.is_discount_appiled == 1){
								$('.orignal_price_box').show();
								if(data.discount_title != ""){
									$('.orignal_price_box').find('.discount_title').html(data.discount_title+' — <span class="discount_percent">'+ data.discount_percent+'% Off</span>');
								}else{
									$('.orignal_price_box').find('.discount_title').html('<span class="discount_percent">'+ data.discount_percent+'% Off</span>');
								}
								//$('.orignal_price_box').find('.discount_percent').html(data.discount_percent);
								$('.orignal_price_box').find('.product_original_price').html('<?php echo $this->query_model->getSiteCurrencyTypeForAdmin(); ?>'+data.original_price);
								$('.orignal_price_box').find('.product_sale_price').html('<?php echo $this->query_model->getSiteCurrencyTypeForAdmin(); ?>'+data.product_price);
							}
							
							if(data.is_varible_product == 1){
								if(data.variant_qty <= 0){
									$('.add_to_cart_box').hide();
									$('.out_of_stock_box').show();
								}else{
									$('.add_to_cart_box').show();
									$('.out_of_stock_box').hide();
								}
								
							}
							
							
							$('.product_sku_box').hide();
							$('.product_sku').html('');
							if(data.sku != "" && data.sku !== null){
								$('.product_sku_box').show();
								$('.product_sku').html(data.sku);
							}
							
							
						}
					}
			});	
		}
		
	}
</script>


