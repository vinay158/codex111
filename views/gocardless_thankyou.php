<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<?php $this->load->view('includes/header'); ?>


<?php  $this->load->view('includes/header/masthead'); ?>


<section class="success">
    <div class="container">
      <div class="row">
        <div class="col-sm-12">
          <h2>Payment Processing</h2>
        </div>
      </div>
    </div>
  </section>
<section class="section" id="upgrade">
         <div class="container">
            <div class="row">
			<div class="col-md-10 col-md-push-1">
                  <div class="upgrade-block">
				  <div>
					<img src="<?=base_url();?>assets_admin/img/pre_loader.gif" style="height:100px">
				  </div>
				   <div>
					  <p>Please do not refresh the page and wait while we are </p><p>processing your payment. This can take a few minutes.</p>
				 </div>
      </div>
      
    </div>
	
		
  </div>
  </div>
 </section>
 
 <script>
	$(document).ready(function(){
		
		setInterval(check_gocardless_payment_status, 10000);
		
		function check_gocardless_payment_status(){
			
			$.ajax({
					url: "payment/check_gocardless_payment_status",
					type: "post",
					dataType: "json",
					async: true,
					data: {'action':'check_payment_status'},
					success:function(data){
						if(data.res == 1){
							window.location.href = "<?php echo base_url().$controller_name.'/gocardless_success' ?>";
						}else if(data.res == 2){
							window.location.href = "<?php echo base_url().$controller_name.'/gocardless_cancel' ?>";
						}
						<?php if($_SERVER['HTTP_HOST'] == "localhost"){ ?>
						window.location.href = "<?php echo base_url().$controller_name.'/gocardless_success' ?>";
						<?php } ?>
					}
				});
		}
	})
 </script>
  

<?php $this->load->view('includes/footer'); ?>

