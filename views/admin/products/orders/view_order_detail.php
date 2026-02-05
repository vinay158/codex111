<?php $this->load->view("admin/include/header"); ?>
<style>
.order_detail_page .invoice-header .invoice-title{padding-bottom: 20px;text-align:left}
.current_order_status{text-transform: capitalize;}
</style>

<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page user_attendance_page rank_traker_api_page order_listing_page spam_leads_page" >
	<div class="az-content-header d-block d-md-flex">
		 <div class="col-md-12 col-lg-12 col-xl-12 mg-b-20 position-top">
				<div class="float-left az-dashboard-one-title">
				 <h2 class="az-dashboard-title"><?= $title ?>  
				 
				 </h2>
					
				</div>
				
			</div>
		  
		  
	  </div>
	   <div class="row row-sm program-cat-page" style="clear:both">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
<div class="gen-holder">
		<div class="gen-panel searchbox">
			
			<h1 > &nbsp;&nbsp; </h1>
			<div class="mb-3 main-content-label page_main_heading"><?=$title?> : <?php echo $order->order_unique_id; ?>
				<span style="float:right"><a href="<?php echo base_url().'admin/orders'; ?>" class="delete_row_btn"> Go Back</a></span>
			</div>
			
			

<div style="clear:both"></div>
			
			
		<div class="az-content-body az-content-body-invoice order_detail_page" id="order_detail_page">
          <div class="card card-invoice">
            <div class="card-body">
             <div class="invoice-header">
				 <div class="row mg-t-20">
					<div class="col-sm-9" style="float:left"><h1 class="invoice-title">Invoice - <?php echo $order->order_unique_id; ?></h1></div>
					<div class="col-sm-3 text-left" style=" float:right">
						<label>Order Status</label>
						<select class="form-control" id="order_status">
							<option value="confirmed" <?php echo ($order->status == "confirmed") ? 'selected=selected' : ''; ?>>Confirmed</option>
							<option value="processing" <?php echo ($order->status == "processing") ? 'selected=selected' : ''; ?>>Processing</option>
							<option value="dispatched" <?php echo ($order->status == "dispatched") ? 'selected=selected' : ''; ?>>Dispatched</option>
							<option value="delivered" <?php echo ($order->status == "delivered") ? 'selected=selected' : ''; ?>>Delivered</option>
							<option value="cancelled" <?php echo ($order->status == "cancelled") ? 'selected=selected' : ''; ?>>Cancelled</option>
							<option value="returned" <?php echo ($order->status == "returned") ? 'selected=selected' : ''; ?>>Returned</option>
							<option value="On Hold" <?php echo ($order->status == "On Hold") ? 'selected=selected' : ''; ?>>On Hold</option>
							<option value="failed" <?php echo ($order->status == "failed") ? 'selected=selected' : ''; ?>>Failed</option>
						</select>
						
						<input type="hidden" id="old_order_status" value="<?php echo $order->status; ?>">
					</div>
				</div>
                
              </div><!-- invoice-header -->

              <div class="row mg-t-20">
                <div class="col-md">
                  <label class="tx-gray-600">Billed To</label>
                  <div class="billed-to">
                    <h6><?php echo ucfirst($order->name); ?></h6>
                    <p><?php echo ucfirst($order->address).',<br/> '.ucfirst($order->city).', '.ucfirst($order->state).', '.ucfirst($order->zip); ?><br>
					<?php echo $this->custom_functions_model->getCountryCodeToCountryName($order->country); ?><br>
                    Tel No: <?php echo $order->phone; ?><br>
                    Email: <?php echo $order->email; ?></p>
                  </div>
                </div><!-- col -->
                <div class="col-md-4">
                  <label class="tx-gray-600">Order Information</label>
                  <p class="invoice-info-row">
                    <span>Order No.</span>
                    <span class="font-bold"><?php echo $order->order_unique_id; ?></span>
                  </p>
                  
                  <p class="invoice-info-row">
                    <span>Order Date:</span>
                    <span><?php echo date('Y-m-d H:i A', strtotime($order->created)); ?></span>
                  </p>
                  <p class="invoice-info-row">
                    <span>Payment Status:</span>
                    <span class="font-bold"><?php echo ucfirst($order->trans_status); ?></span>
                  </p>
				  <?php 
					if(strtolower($order->trans_status) == "failed"){ 
						if(!empty($order->payment_fail_reason)){
				?>
					<p class="invoice-info-row">
                    <span>Failed Reason:</span>
                    <span class="payment_fail_reason"><?php echo !empty($order->payment_fail_reason) ? ucfirst($order->payment_fail_reason) : '-'; ?></span>
                  </p>
				<?php } }else{ ?>
				   <p class="invoice-info-row">
                    <span>Order Status:</span>
                    <span class="current_order_status"><?php echo !empty($order->status) ? ucfirst($order->status) : '-'; ?></span>
                  </p>
				  <?php } ?>
                </div><!-- col -->
              </div><!-- row -->

              <div class="table-responsive mg-t-40">
			  <?php if(!empty($order_items)){ ?>
                <table class="table table-invoice">
                  <thead>
                    <tr>
                      <th class=""></th>
                      <th class="wd-20p">Product</th>
                      <th class="wd-20p">Attributes</th>
                      <th class="tx-center">QTY</th>
                      <th class="tx-right">Unit Price</th>
                      <th class="tx-right">Amount</th>
                    </tr>
                  </thead>
                  <tbody>
				  <?php
						
						foreach($order_items as $product_key => $item){ 
							//echo '<pre>item'; print_r($item->product_price); die;
							$productInfo = $this->custom_functions_model->get_product_basic_fields($item->product_id);
							
							$variantNameInfo = (isset($item->variant_name)) ? $this->custom_functions_model->explodeVarintNames($item->variant_name) : '';
						?>
                    <tr>
                      <td>
						<a href="<?php echo $productInfo['url']; ?>" target="_blank"><img src="<?php echo $productInfo['main_image']; ?>" class="product_image" alt="<?php echo $productInfo['title']; ?>"></a>
						</td>
                      <td>
						<a href="<?php echo $productInfo['url']; ?>" target="_blank"><?php echo $item->product_name; ?></a>
						<?php if(!empty($item->sku)){ ?>
						<p style="color: #6a6767;font-size: 13px;margin-top: 5px;">SKU: <?php echo $item->sku; ?></p>
						<?php } ?>
						</td>
					
                      <td class="wd-20p">
						<?php if(!empty($variantNameInfo)){ ?>
							<ul class="attribute_information">
							<?php foreach($variantNameInfo as $key => $variant_info){ ?>
								<li><span class="name"><?php echo $variant_info['attribute_name'].' : '; ?></span><span class="value"><?php echo $variant_info['attribute_value']; ?></span></li>
							<?php } ?>
							</ul>
						<?php } ?>
						</td>
                      <td class="tx-center"><?php echo $item->qty; ?></td>
                      <td class="tx-right"><?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item->product_price); ?></td>
                      <td class="tx-right"><?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item->product_total_amount); ?></td>
                    </tr>
				<?php } ?>
                    <tr>
					<?php //echo '<pre>item'; print_r($order); ?>
                      <td colspan="4" rowspan="7" class="valign-middle">
                        <!--<div class="invoice-notes">
                          <label class="az-content-label tx-13">Notes</label>
                          <p>Sed ut perspiciatis unde omnis</p>
                        </div>---><!-- invoice-notes -->
                      </td>
                    </tr>
					<tr>
                      <td class="tx-left">Sub Total</td>
                      <td colspan=""  class="tx-right"><?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->product_amount); ?></td>
                    </tr>
					<?php if(!empty($order->tax_amount) && $order->tax_amount > 0){ ?>
                    <tr>
                      <td class="tx-left">Tax (<?php echo $this->custom_functions_model->get_order_tax_percent_value($order->tax_percent); ?>%)</td>
                      <td colspan=""  class="tx-right"><?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->tax_amount); ?></td>
                    </tr>
					<?php } ?>
					 
					 <?php if(!empty($order->coupon_amount) && $order->coupon_amount > 0){ ?>
                    <tr>
                      <td class="tx-left">Coupon Discount</td>
                      <td colspan="" class="tx-right" style="color:#50C878 ">-<?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->coupon_amount); ?></td>
                    </tr>
					 <?php } ?>
					<tr>
                      <td class="tx-left">Shipping</td>
                      <td colspan="" class="tx-right"><?php echo ($order->shipping_amount > 0) ?  $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->shipping_amount) : 'Free'; ?></td>
                    </tr>
					
					<?php  if(!empty($order->credit_card_fees_amount)){ ?>
						<tr>
						  <td class="tx-left">Credit Card Fees</td>
						  <td colspan="" class="tx-right"><?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->credit_card_fees_amount); ?></td>
						</tr>
					<?php } ?>
                    <tr>
                      <td colspan="<?php //echo (!empty($order->tax_amount) && $order->tax_amount > 0) ? 4 : 1; ?>" class="tx-left tx-uppercase tx-bold tx-inverse">Total</td>
                      <td  colspan="" class="tx-right"><h4 class="tx-primary tx-bold"><?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->total_amount); ?></h4></td>
                    </tr>
                  </tbody>
                </table>
              </div><!-- table-responsive -->
			<?php } ?>
			
			
              <hr class="mg-b-40">
			  
			  <?php 
				if(!empty($order->invoice_pdf_name)){
					//$order_pdf_link = $this->custom_functions_model->getOrderInvoicePdfUrl($order->invoice_pdf_name);
				?>
			    <div class="col-md-4 float-right nopadding">
				  <a id="print_order"  href="<?php echo base_url().'upload/invoices/'.$order->invoice_pdf_name.'.pdf'; ?>" class="btn btn-primary btn-block" target="_blank">Download Invoice</a>
				</div>
				<?php } ?>
            </div><!-- card-body -->
          </div><!-- card -->
        </div><!-- az-content-body -->
     
	 
	 
	 

	 
	</div>			

		
</div>
</div>
</div>
</div>
</div>

	</div>


<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>


<script>
	/*$(document).ready(function(){
		$('#print_order').click(function(){
			var divToPrint=document.getElementById('order_detail_page');

			  var newWin=window.open('','Print-Window');

			  newWin.document.open();

			  newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

			  newWin.document.close();

			  setTimeout(function(){
				  newWin.close();
				  },1000);
		});
	})*/
	
	
	$(document).ready(function(){
		$('body').on('change','#order_status',function(){
			var old_status = $('#old_order_status').val();
			var new_status = $(this).val();
			var order_id = "<?php echo $order->id ?>";
			
			if (confirm("Do you want to change the order status to " + new_status + "?")) {
				
				$.ajax({
					type:"POST",
					dataType : 'json',
					url: "<?php echo base_url().'admin/products/ajax_request' ?>",
					data: {action: "update_order_status",order_id:order_id,new_order_status:new_status,old_order_status:old_status},
					success: function(data){
						
						if(data.res == 1){
							$('.current_order_status').html(new_status);
						}
					}
				});
				// alert("Changing order status to " + new_status);
			}else{
				 $(this).val(old_status);
			}
		})
	})
</script>