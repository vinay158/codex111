<?php $this->load->view("admin/include/header"); ?>

<link rel="stylesheet" href="<?=base_url();?>css/blue/style.css" type="text/css" media="print, projection, screen" />
<link href="<?=base_url();?>assets_admin/lib/lightslider/css/lightslider.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">

   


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
			
			<div class="panel-body-holder">

				<div class="form-holder">

					<div class="mb-3 main-content-label page_main_heading"> Add Blacklist Ip / Email / Phone</div>


					<form action="<?=base_url()?>admin/blacklist_ips/save_blacklist_ip_address" method="post">

					
					<div class="form-light-holder  d-md-flex">
						<div class="adsUrl form-group">
							<h1>Type</h1>
							<select name="type" class="field" required />
									<option value="">-Select Type-</option>
									<option value="Ip Address">Ip Address</option>
									<option value="Email">Email</option>
									<option value="Phone Number">Phone</option>
								</select>
						</div>
						<div class="linkTarget">
							<h1>Ip Address <b>or</b> Email <b>or</b> Phone</h1>
							<input type="text" name="blacklist_value" value="" placeholder="BlackList" required />
							
							<input type="submit" name="update" value="Save" class="btn-save" style="float: right;margin-left: 20px;margin-top: 5px !important;" />
						</div>	
						
					</div>

						

					</form>

						</div>

					</div>

			
<div class="gen-holder">
		<div class="gen-panel searchbox">
			
			<h1 > &nbsp;&nbsp; </h1>
			<div class="mb-3 main-content-label page_main_heading"><?=$title?></div>
			
			

<div style="clear:both"></div>
			
			
			
			  <div class="az-content-body-left online_dojo_users_list" >
			  
			

       <div class="row">
	   
	   

          <div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
						<h1>&nbsp;</h1>
							
							
							 <table id="example3" class=" table ">
                                <thead>
                                
                                   <th>S.No</th>
                                    <th>Blacklist</th>
                                    <th>Type</th>
                                </thead>
                                <tbody>
                            <?php if(!empty($records)):?>    
                               <?php 
								$n = 1;
								foreach($records as $record):
							?>
                                
                                <tr>
                                 
                                   <td><?php echo $n; ?></td>
                                   <td><?php echo $record->blacklist_value; ?></td>
                                   <td><?php echo $record->type; ?></td>
                                    
                                </tr>
                                
                                <?php $n++; endforeach;?>	
								<?php endif; ?>
                            </tbody>
						</table>
							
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
		
		
		 $('body').on('click','.view_lead_detail',function(){
			   var lead_id = $(this).attr('lead_id');
			   var email = $(this).attr('email');
			   var popup_title = $(this).attr('popup_title');
			   
			   $.ajax({
					url : '<?=base_url();?>admin/leads/ajax_spam_lead_info',
					type :'POST',
					dataType :'html',
					data : {lead_id : lead_id, email : email, action: 'get_record'}
				}).done(function(result){
					//$('#popupLeadInfo').modal('show');
					$('#popupSpamLeadInfo').modal({
						backdrop: 'static',
						keyboard: false
					})
					$('.user_name_info').html(popup_title);
					$('#order_lead_info').html(result);
				});
		   })
		   
		
		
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
