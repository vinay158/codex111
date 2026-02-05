<?php $this->load->view("admin/include/header"); ?>

<link rel="stylesheet" href="<?=base_url();?>css/blue/style.css" type="text/css" media="print, projection, screen" />
<link href="<?=base_url();?>assets_admin/lib/lightslider/css/lightslider.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">

 <style>
 .table td{font-size:13px}
 /*.view_order_detail{background: #5cb85c;padding: 3px 10px;color: #fff;border-radius: 5px;text-transform: capitalize;}
 .ajax_record_delete{background: #ee2f36;padding: 3px 10px;color: #fff !important;border-radius: 5px;text-transform: capitalize;cursor: pointer;}
 .view_order_detail:hover{color: #fff;}*/
 .order_status{border: 1px solid;color: #fff;padding: 2px 10px;border-radius: 5px;text-align: center;margin-bottom: 0px;max-width:90px}
 .order_status.confirmed{border-color:#0275d8; background:#0275d8}
 .order_status.processing{border-color:#5bc0de; background:#5bc0de}
 .order_status.dispatched{border-color:#f0ad4e; background:#f0ad4e}
 .order_status.delivered{border-color:#5cb85c; background:#5cb85c}
 .order_status.cancelled{border-color:#ee2f36; background:#ee2f36}
 .order_status.returned{border-color:#292b2c; background:#292b2c;}
 .order_status.on-hold{border-color:#729ec4; background:#729ec4}
 .order_status.failed{border-color:#ee2f36; background:#ee2f36}
 </style>  


<script language="javascript">
$(document).ready(function(){
	
	$("#myTable").tablesorter({ }); 
	
})

</script>

<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page user_attendance_page rank_traker_api_page order_listing_page spam_leads_page" >
	<div class="az-content-header d-block d-md-flex">
		 <div class="col-md-12 col-lg-12 col-xl-12 mg-b-20 position-top">
				<div class="float-left az-dashboard-one-title">
				 <h2 class="az-dashboard-title"><?= $title ?>  </h2>
					
				</div>
				
			</div>
		  
		  
	  </div>
	   <div class="row row-sm program-cat-page" style="clear:both">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
<div class="gen-holder">
		<div class="gen-panel searchbox">
			
			<h1 > &nbsp;&nbsp; </h1>
			<div class="mb-3 main-content-label page_main_heading"><?=$title?></div>
			
			

<div style="clear:both"></div>
			
			
			
			  <div class="az-content-body-left online_dojo_users_list" >
			  
			

       <div class="row">
	   
	   

          <div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
						<h1>&nbsp;</h1>
						<form id="allDeleteForm" method="post" action="<?php echo($user_level == 1) ?  base_url().'admin/products/deleteAllOrders' : ''; ?>">
							<!--<input type="hidden" name="table_name" value="tblorders">-->
							<input type="hidden" name="redirect_url" value="admin/orders">
							<input type="hidden" name="action" value="delete_multi_orders">	
							
							 <table id="example3" class=" table ">
                                <thead>
                                
                                    <th><input type="checkbox" class="mainCheckbox"><a href="javascript:void(0);" class="deleteAllLeads"><i class="fa fa-trash"></i></a></th>
                                    <th>S.No</th>
                                    <th>Order ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Amount</th>
                                    <th>Payment </th>
                                    <th>Order Status</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </thead>
                                <tbody>
                            <?php if(!empty($orders)):?>    
                               <?php 
								$n = 1;
								foreach($orders as $order):
								//echo '<pre>order'; print_r($order); die;
							?>
                                
                                <tr class="little_row_<?php echo $order->id; ?>">
                                 
									<td><input type="checkbox" class="checkbox_list" name="order_ids[<?php echo $order->id; ?>]" value="<?php echo $order->order_unique_id; ?>"></td>
									<td><?php echo $n; ?></td>
									<td><?php echo $order->order_unique_id; ?></td>
									<td><?php echo ucfirst($order->name); ?></td>
									<td><?php echo $order->email; ?></td>
									<td><?php echo $order->phone; ?></td>
									<td><?php echo $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->total_amount); ?></td>
									<td>
										<?php if($order->trans_status != "failed") { ?>
											<span class="badge badge-pill badge-secondary lead_type_field lead_type_field_paid_trial" style="border:1px solid rgb(33, 194, 113);color:rgb(33, 194, 113);"><?php echo ucfirst($order->trans_status); ?></span>
										<?php }else{ ?>
											<?php if(!empty($order->trans_status)){ ?>
												<span class="badge badge-pill badge-secondary lead_type_field lead_type_field_email_opt_in" style="border:1px solid rgb(255, 0, 0);color:rgb(255, 0, 0);">Failed</span>
											<?php } ?>
										<?php } ?>
									</td>
									<td><p class="order_status <?php echo strtolower(str_replace(' ','-',$order->status)); ?>"><?php echo !empty($order->status) ? ucfirst($order->status) : '-'; ?></p></td>
									<td><?php echo date('Y-m-d H:i:s', strtotime($order->created)); ?></td>
									<td>
										<a href="<?php echo base_url().'admin/view-order/'.$order->order_unique_id; ?>" class="view_order_detail" ><i class="fa fa-eye"></i></a>
										&nbsp;
										<a id="delitem_<?php echo $order->id; ?>" class="delete_item ajax_record_delete" title="Delete Order: <?php echo $order->order_unique_id; ?>" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?php echo $order->id; ?>" table_name="tbl_product_orders" item_title="Order ID: <?php echo $order->order_unique_id; ?>" section_type="little_row"><i class="fa fa-trash"></i></a>
										
										<!--<a class="ajax_order_record_delete" data-toggle="modal" data-target="#popupDeleteLeadRecord" item_id="<?php echo $order->id; ?>"  item_title="<?php echo $order->order_unique_id; ?>" >Delete</a>-->
									</td>
                                    
                                </tr>
                                
                                <?php $n++; endforeach;?>	
								<?php endif; ?>
                            </tbody>
						</table>
					</form>		
          </div>
        </div>
		
     </div><!-- az-content-body -->
	 
	 
	 

	 
	</div>			

		
</div>
</div>
</div>
</div>
</div>

	</div>
	
	
	
	<input type="hidden" class="month_record" value="<?php echo isset($_GET['date']) ? $_GET['date'] : ''; ?>">

<?php //$this->load->view("admin/include/conf_delete_item"); ?>



<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>

<script src="<?=base_url();?>assets_admin/lib/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>


<script type="text/javascript">

$(document).ready(function() {
	
	
	$('.mainCheckbox').click(function(){
		if($(this).is(":checked")){

			$.each($('.checkbox_list'), function(){
				 $(this).prop('checked',true);
			})
		}else{
			$.each($('.checkbox_list'), function(){
				 $(this).prop('checked',false);
			})
			
		}
	})
	
	$('.deleteAllLeads').click(function(){
		
		if(confirm('Are you sure to delete these records?')){
			
			var formData = $( "#allDeleteForm" ).serialize();
			$.ajax({
				url : '<?=base_url();?>admin/products/multi_orders_delete',
				type :'POST',
				dataType :'json',
				data : {formData : formData, action: 'delete_records'}
			}).done(function(result){
				
				if(result == 1){
					window.location.href = "<?php echo base_url().'admin/orders'; ?>"
					//location.reload();
				}else if(result == 0){
					alert('Please select any record for delete');
				}
			});
		}
	})
	
   // For a doughnut chart
		$('.table').DataTable({
		 "ordering": true,
			responsive: true,
				language: {
				searchPlaceholder: 'Search...',
				sSearch: '',
			}
        });
		
		
		$('[data-toggle="popover"]').popover();

        $('[data-popover-color="head-primary"]').popover({
          template: '<div class="popover popover-head-primary" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
        });
		
		
		
});
</script>

<div id="popupSpamLeadInfo" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document" style="max-width:auto">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title user_name_info">User Attendance Info</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <div class="modal-body">
				<div id="order_lead_info"></div>
		  </div>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
