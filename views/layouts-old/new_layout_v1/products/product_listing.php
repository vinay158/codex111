<?php $this->load->view('includes/header'); ?>
<?php  $this->load->view('includes/header/masthead'); ?>
<link href="<?php echo base_url().'assets_admin/products/style.css?v='.time(); ?>" rel="stylesheet">

<div class="main clearfix product_listing_page">

	<div class="trial-form about-trial-form about-alt-bg">
  <div class="container">
    <div class="row">
		
      <div class="col-md-12 text-center">
         <h2 class="page-main-heading">
			Our Products
		</h2>
      </div>
    </div>
   
  </div>
</div>

	<!-- END .sidebar .vertical -->
	 <div class="container small-container">
		<div class="row">
		  <div class="col-md-12	 col-xs-12 col-sm-12 top_area">
				<div class="col-md-3 text-left search">
					<?php if(!empty($product_categories)){ ?>
						<h2>Select Category</h2>
						<div class="select">
							<select class="form-control  product_category">
								<option value="all">All Products</option>
								<?php 
									foreach($product_categories as $category){ 
										$total_active_products =  $this->custom_functions_model->get_total_products_by_cat_id($category->id);
										if($total_active_products > 0){
								?>
									<option value="<?php echo $category->id; ?>"><?php echo ucfirst($category->title); ?></option>
								<?php } }  ?>
							</select>
						</div>
					<?php } ?>
				</div>
				<div class="col-md-9 text-right counting"></div>
		  </div>
		  
			<div class="col-md-12	 col-xs-12 col-sm-12 ">
			<div class="row custom-row clearfix products">
			
			
			 </div>
			</div>
		  
		</div>
  </div>
	<!-- END .main_content -->
</div>

<div style="clear:both"></div>
<!-- .main .container -->


<script>
	var load_product_limit = 12;
	var cat_id = $('.product_category').val();
	var loaded_products = 0;
	show_products(cat_id,load_product_limit,loaded_products);
	
	$(document).ready(function(){
		$('body').on('change','.product_category',function(){
			
			var cat_id = $(this).val();
			var loaded_products = $('.total_loaded_products').val();
			show_products(cat_id,load_product_limit,loaded_products);
			
			/*$('.single_product').hide();
			if(cat_id == "all"){
				$('.single_product').hide();
				$.each($('.single_product'),function(index){
					if(index < load_more_limit){
						$(this).show();
					}
				})
			}else{
				$('.product_cat_'+cat_id).show();
			}*/
			
		})
		
		$('body').on('click','.load_more_products',function(){
			
			var cat_id = $('.product_category').val();
			var loaded_products = $('.total_loaded_products').val();
			show_products(cat_id,load_product_limit,loaded_products);
			
		})
		
		
	})
	
	function show_products(cat_id,load_product_limit,loaded_products){
		$.ajax({
					type:"POST",
					dataType : 'html',
					url: "<?php echo base_url().'products/ajax_request' ?>",
					data: {cat_id:cat_id, load_product_limit: load_product_limit,loaded_products:loaded_products,action: "show_products"},
					success: function(data){
						$('.products').html(data);
						var total_products = $('.single_product').length;
						$('.total_loaded_products').val(total_products);
					}
			});	
	}
</script>

<?php $this->load->view('includes/footer'); ?>
