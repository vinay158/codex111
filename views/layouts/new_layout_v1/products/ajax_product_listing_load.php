<?php 
	if(!empty($products)){ 
		foreach($products as $product){
			
			$main_image_url = $this->custom_functions_model->get_product_main_image($product->id);
			//echo '<pre>product'; print_r($product); die;
?>
	<div class="col-lg-3 col-md-3 col-xs-6 col-sm-4  single_product product_<?php echo $product->id; ?> product_cat_<?php echo $product->category_id; ?>">
				<div class="shop-block-one">
					<div class="inner-box">
						<figure class="image-box">
							<img src="<?php echo $main_image_url; ?>" alt="<?php echo ucfirst($product->title); ?>">
							<ul class="info-list clearfix">
								 <li><a class="add_to_cart_btn" href="<?php echo base_url().'product/'.$product->slug; ?>">View</a></li>
							</ul>
						</figure>
						<div class="lower-content">
							<div><a href="<?php echo base_url().'product/'.$product->slug; ?>"><h6 class="product_title"><?php echo ucfirst($product->title); ?></h6></a></div>
							<hr/>
							<div><p><span class="price"><?php echo $this->custom_functions_model->getProductPriceHtml($product->id); ?></span></p></div>
						</div>
					</div>
				</div>
			</div>
<?php } ?>

<?php if($total_limit <= $total_products){ ?>
<div class="col-lg-12 col-md-12 col-sm-12 text-center load_more_box">
		<!--<input type="hidden" name="total_products" class="total_products" value="<?php echo $total_products; ?>">
		<input type="hidden" name="total_limit" class="total_limit" value="<?php echo $total_limit; ?>">-->
		<input type="hidden" name="total_loaded_products" class="total_loaded_products">
		<a class="load_more_products"> Load More</a>
</div>
<?php } ?>
<?php }else{ ?>
    <div class="col-lg-12 col-md-12 col-sm-12 text-center no_product_found_box"><p>No products found matching your search.</p></div>
<?php } ?>