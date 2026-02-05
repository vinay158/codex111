<?php $this->load->view("admin/include/header"); ?>

<style>
	table td{padding: 3px 10px !important; vertical-align: middle !important;}
	.section_1 .card-title{font-weight: 600;font-size: 16px;text-align:center}
	.section_1 .card-text{text-align:center}
	.email_addresses_box{ height:300px;overflow:auto;}
	.email_address{padding: 2px;padding-left: 2px;border-bottom: 1px solid #ededed;border-left: 1px solid #ededed;border-right: 1px solid #ededed;padding-left: 10px;color: rgba(0, 0, 0, 0.8);}
	.email_address.first_record{border-top: 1px solid #ededed}
	.email_address span{}
	.email_address .single_email_id{padding-left: 10px;}
	.sent_mail{background: green !important;color: #fff !important; border: 1px solid green !important;}
</style>

<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>
<!---------- end head contents ---------------->
<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />
<!----- Include Blog Panel Body ---------------->

<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page" >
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

		
		<div class="panel-body">

		<div class="panel-body-holder">

		<div class="form-holder">

<div class="mb-3 main-content-label page_main_heading">Campaign: <?php echo $campaign->title; ?></div>


<!--- end ---->

 <div class="row section_1">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Campaign Name</h5>
                        <p class="card-text"><?php echo $campaign->title; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Template Name</h5>
                        <p class="card-text"><?php echo isset($template[0]->title) ? $template[0]->title : ''; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Created</h5>
                        <p class="card-text"><?php echo date('M d, Y', strtotime($campaign->created)); ?></p>
                    </div>
                </div>
            </div>
        </div>


			</div>

		</div>
		
		
		<div class="panel-body-holder">

		<div class="form-holder">

			<div class="mb-3 main-content-label page_main_heading">Statistics</div>


			<!--- end ---->
			
			<div class="col-md-12 nopadding">
			 <div class="row section_1">
			 
					<div class="col-md-12 nopadding">
					<?php 
						if(!empty($statistics)){
							foreach($statistics as $key => $val){
					
					?>
						<div class="col-md-4 float-left" style="margin-bottom:20px">
							<div class="card">
								<div class="card-body">
									<h5 class="card-title"><?php echo $val; ?></h5>
									<p class="card-text"><?php echo (isset($channel_metrics[$key]) && !empty($channel_metrics[$key])) ? $channel_metrics[$key] : 0; ?></p>
								</div>
							</div>
						</div>
						<?php } } ?>
						
					</div>	
					
					<div class="col-md-12 float-left nopadding" style="display:none">
						<div class="col-md-12">
							<div class="card">
								<div class="card-body" style="padding:0px">
									<div id="piechart_2"></div>
								</div>
							</div>
						</div>
					</div>
			</div>
			</div>


		</div>

	</div>

		
	
	
<script language="javascript">
	
$(document).ready(function(){
	
	
	$('body').on('click','.mainCheckbox',function(){
		if($(this).is(":checked")){
			$.each($('.checkbox_list'), function(){
				$(this).prop( "checked", true);
			})
		}else{
			$.each($('.checkbox_list'), function(){
				$(this).prop( "checked", false);
			})
			
		}
	})
	
	
	
	/*$('body').on('click','.deleteAllLeads',function(){
		if(confirm('Deleting User will delete all their attendance records too. Do you confirm to delete ?')){
			$('#allDeleteForm').submit();
		}
	})
	
	
	$('body').on('click','.edit_onlinedojo_user',function(){
		   var user_id = $(this).attr('user_id');
		   var popup_title = $(this).attr('popup_title');
		   
		   $.ajax({
				url : '<?=base_url();?>admin/onlinedojo_users/ajax_onlinedojo_user_edit',
				type :'POST',
				dataType :'html',
				data : {user_id : user_id, action: 'edit_user'}
			}).done(function(result){
				
				$('#popupEditDojoUser').modal('show');
				$('#edit_dojo_user_form').html(result);
			});
			
		  
		   
		   
	   })*/
	   
	   
	   $('body').on('click','.full_alternate_popup', function(){
		
			var action_type = $(this).attr('action_type');
			var item_id = $(this).attr('item_id');
			//var table_name = $(this).attr('table_name');
			//var form_type = $(this).attr('form_type');
			
			var checkedValues = [];
			$.each($('.checkbox_list'), function(){
				if ($(this).prop('checked')) {
					checkedValues.push($(this).val());
				}
			})
			
			var selected_email_list = "";
			if (checkedValues.length === 0) {
				alert('Please select at least one email');
				return false;
			}else{
				selected_email_list = checkedValues.join(',');
			}

			//fullAlternatePopup
			
			$('#fullAlternatePopup').find('.modal-title').html('Resend Emails');
			
			$.ajax({

					url : 'admin/bulk_emails/ajax_resend_multi_emails_popup',
					type : 'POST',
					data :{action_type : action_type, item_id : item_id,selected_email_list:selected_email_list},
					success:function(data){
						
						$('#form_alternate_popup').html(data);
						
					}

			});
		
			<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>
				$('#fullAlternatePopup').modal('show');
				return false;
			<?php } ?>
				
		})
	

	$('body').on('click','.resend_mail_btn', function(){
		
		var formData = $('#fullAlternateAddForm').serialize();
		$('#fullAlternatePopup').modal('hide');
			var message = "Something went wrong";
			//if(data.res == 1){
				 message = "Successfully Sent!";
				 
				$('.mainCheckbox').prop( "checked", false);
		
				$.each($('.checkbox_list'), function(){
					if ($(this).prop('checked')) {
						var email_address_id = $(this).attr('email_address_id');
						$('.resend_mail_'+email_address_id).addClass('sent_mail');
						$('.resend_mail_'+email_address_id).html('Sent');
						$('.resend_mail_'+email_address_id).removeClass('resend_single_mail');
						
						$(this).prop( "checked", false);
					}
				})
			//}
			$('#responsePopup').find('.action_response_msg').html(message);
			$('#responsePopup').modal('show');
			setTimeout(function() {$('#responsePopup').modal('hide');}, 3000);
			
		$.ajax({ 					
			type: 'POST',						
			url : 'admin/bulk_emails/ajax_resend_bulk_mails',
			dataType : 'json',
			data: { formData : formData, action: "resend_multi_mail"}					
			}).done(function(data){ 
			
			
		});
			
	})
	
	
	$('body').on('click','.resend_single_mail', function(){
		
		var channel_id = $(this).attr('channel_id');
		var email_address_id = $(this).attr('email_address_id');
		var email_address = $(this).attr('email_address');
		
		$.ajax({ 					
			type: 'POST',						
			url : 'admin/bulk_emails/ajax_resend_bulk_mails',
			dataType : 'json',
			data: { channel_id : channel_id,email_address_id:email_address_id,email_address:email_address,request_type:'single_mail', action: "resend_multi_mail"}					
			}).done(function(data){ 
			
				if(data.res == 1){
					$('.resend_mail_'+email_address_id).addClass('sent_mail');
					$('.resend_mail_'+email_address_id).html('Sent');
					$('.resend_mail_'+email_address_id).removeClass('resend_single_mail');
					
					var message = "Successfully Sent!";
					$('#responsePopup').find('.action_response_msg').html(message);
					$('#responsePopup').modal('show');
					
					setTimeout(function() {$('#responsePopup').modal('hide');}, 3000);
				}
			
		});
			
	})
	
var mod_type1 = $("#mod_type").val().toLowerCase();

	var is_mobile_and_tablet = $("#is_mobile_and_tablet").val();
	var is_tablet_device = $("#is_tablet_device").val();
	if(is_mobile_and_tablet == 0 && is_tablet_device == 0){	
		$(".ui-sortable").sortable({
		update : function () {
		serial = $('.ui-sortable').sortable('serialize');
		$.ajax({
		url: "admin/"+mod_type1+"/sortthis",
		type: "post",
		data: serial,
		error: function(){
		alert("theres an error with AJAX");
		}
		});
		}
		});
	}




$('body').on('click','.unpublish',function(){
	var pub_id = $(this).attr("id").substr(6);
	var mod_type = $("#mod_type").val().toLowerCase();
	
	//var publish_type = $(this).parents(".table_action_col").children(".publish_type").val();
	var publish_type = $(this).attr('user_status');
	//alert(publish_type); return false;
	$.ajax({ 					
	type: 'POST',						
	url: 'admin/'+mod_type+'/publish',						
	data: { pub_id : pub_id, publish_type: publish_type }					
	}).done(function(msg){ 
	if(msg != null){
	//alert(msg);
	setTimeout("window.location.reload()",1000);
	}
	else{
	setTimeout('$("#alert-holder").html("<div><b class=red>Unable to Unpublish.</b></div>")',1000);
	//alert(msg);
	}
	});
	
});


})
</script>

<div class="clearfix"></div>
	
		<div style="clear:both"></div>
			
			
			
			  <div class="az-content-body-left online_dojo_users_list" style="padding:0px !important">
			  
			  <div class="az-content-header d-block " style="display:block !important; padding-top:0px !important">
				<div class="mb-3 main-content-label" >Email Address</div>
				
				<?php if(isset($resend_email_addresses) && !empty($resend_email_addresses)){ ?>
				<div class="col-lg-12" style="padding:0px">
					<div class="col-lg-2 float-left delete_box">
						
						<div class="delete_all_box">
							<span>&nbsp;</span><br/>
							<label class="ckbox">
							<input type="checkbox" class="mainCheckbox"><span>
							<!--<a href="javascript:void(0);"  class="btn btn-outline-light deleteAllLeads">Resend Mail</a>-->
							<a href="javascript:void(0)" class="btn btn-outline-light  full_alternate_popup" data-toggle="modal" data-target="#fullAlternatePopup" action_type="resend_mails" heading="Resend Mails" item_id="<?php echo (isset($channel->id)) ? $channel->id : ''; ?>" table_name="tbl_bulk_email_addresses" form_type="little_row">Resend Emails</a>
							</span>
							
							</label>
						</div>
					
					</div>
				</div>
				<?php } ?>
				<div class="clearfix"></div>
			
				

			  </div>	

       <div class="row" style="display:block">

          <div class="col-sm-12 col-xl-12 nopadding table_scroll_overflow">
			
			
			
			<table id="example1" class="table">
              <thead>
                  <tr>
					  <th  class="wd-5p">&nbsp; </th>
                      <th >S.No.</th>
					  <th >Name</th>
                      <th>E-mail</th>
                      <th >Status</th>
                      <th >Sent Date</th>
                      <th >Opened Date</th>
                      <th >Clicked Date</th>
                      <th >Error</th>
                      <th class="wd-10p">Action</th>
                  </tr>
              </thead>
              <tbody  id="userResults">
			  <?php 
			  
				if(!empty($email_addresses)){
					$i = 1;
					foreach($email_addresses as $email_address){
						//echo '<pre>email_address'; print_r($email_address); die;
				?>
                 <tr>
					<td>
					<?php if(in_array($email_address->status ,$resend_mail_status)){ ?>
						<label class="ckbox"><input type="checkbox" class="checkbox_list" name="user_ids[<?php echo $email_address->id ?>]" value="<?php echo $email_address->id ?>" email_address_id="<?php echo $email_address->id ?>"><span>&nbsp;</span></label>
					<?php }else{ ?>
						&nbsp; 
					<?php } ?>
					
					</td>
					<td><?php echo $i; ?></td>
					<td><?php echo $email_address->first_name.' '.$email_address->last_name; ?></td>
					<td><?php echo $email_address->email; ?></td>
					<td><?php echo $email_address->status_name; ?></td>
					<td><?php echo !empty($email_address->date_sent) ? date('M d, Y', strtotime($email_address->date_sent)) : '-'; ?></td>
					<td><?php echo !empty($email_address->date_opened) ? date('M d, Y', strtotime($email_address->date_opened)) : '-'; ?></td>
					<td><?php echo !empty($email_address->date_clicked) ? date('M d, Y', strtotime($email_address->date_clicked)) : '-'; ?></td>
					<td>
					    <?php 
					        $error_msg = "-";
					        if(!empty($email_address->error_message)){
					            $email_address->error_message;
					        }else{
					            if(empty($email_address->status_name) && $is_email_ids_sent == 1){
					                $error_msg = "Mailbox unavailable";
					            }
					        }
					    ?>
					        <?php echo $error_msg; ?>
					        
					        </td>
					<td class="table_action_col">
						<div class="manager-item-opts">
							<nav class="nav">
							 <?php if(in_array($email_address->status ,$resend_mail_status)){ ?>
							  <a href="javascript:void(0)" class="badge badge-primary  lb-preview resend_single_mail resend_mail_<?php echo $email_address->id ?>"  email_address_id="<?php echo $email_address->id ?>" email_address="<?php echo $email_address->email ?>" channel_id="<?php echo (isset($channel->id)) ? $channel->id : ''; ?>"> Resend</a>
							 <?php }else{ ?>
								-
							 <?php } ?>
							</nav>

						</div>
					</td>
				 </tr> 
				<?php $i++; } }else{ ?>
			  
			  <?php } ?>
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

<!--<div class="view_lead_info" id="userEditPopup" title="<?= $title ?>" style="display:none;">

</div> --->

<?php //$this->load->view("admin/include/conf_delete_user"); ?>


<script>
	/*$(window).load(function(){
		
		
		var user_name = $("#user_name").val();
		var user_email = $("#user_email").val();
		var location_sort = $("#location_sort").val();
		var sort_numbers = $("#sort_numbers").val();
		
		callAjaxForResult(user_name,user_email,location_sort,sort_numbers);
	})
	
	$(document).ready(function(){
		$('.onlineuser_search_input').keyup(function(){
			var user_name = $("#user_name").val();
			var user_email = $("#user_email").val();
			var location_sort = $("#location_sort").val();
			var sort_numbers = $("#sort_numbers").val();
			
			callAjaxForResult(user_name,user_email,location_sort,sort_numbers);
			
		})
		
		$('.onlineuser_search_dropdown').change(function(){
			var user_name = $("#user_name").val();
			var user_email = $("#user_email").val();
			var location_sort = $("#location_sort").val();
			var sort_numbers = $("#sort_numbers").val();
			
			
			callAjaxForResult(user_name,user_email,location_sort,sort_numbers);
			
		})
		
		
		$('.download-sample-csv').click(function(e) {
			e.preventDefault();  //stop the browser from following
			window.location.href = 'upload/download-sample-onlinedojo-users.csv';
		});

	})
	
	function callAjaxForResult(user_name,user_email,location_sort,sort_numbers){
			
			 $.ajax({
				url : '<?=base_url();?>admin/onlinedojo_users/ajax_online_user_list',
				type :'POST',
				dataType :'html',
				data : {user_name : user_name,user_email : user_email,location_sort : location_sort,sort_numbers : sort_numbers, action: 'get_user'}
			}).done(function(result){
				$('#userResults').html(result);
				
				var total_record = $('.online_user_data').length;
				$('.totalResults').html('Result Found: '+total_record);
				//alert(sort_numbers+'===>'+total_record);
				if(sort_numbers < total_record){
					$('#sort_numbers option').filter(function() {
						return $(this).data('sort') >= parseInt(total_record, 10);
					  }).first().prop('selected', true);
				}
				
			});
			
		}*/
		
		
</script>

<!--------- end of include --------------->

<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>

	
    <link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">

    <!-- <link href="<?=base_url();?>assets_admin/lib/datatables.net-dt/css/jquery.dataTables.min.css" rel="stylesheet">
		<link href="<?=base_url();?>assets_admin/lib/select2/css/select2.min.css" rel="stylesheet"> -->
	
    <script src="<?=base_url();?>assets_admin/lib/datatables.net/js/jquery.dataTables.min.js"></script>

    <script src="<?=base_url();?>assets_admin/lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>

    <script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>

    <script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>
	<script src="<?=base_url();?>assets_admin/lib/select2/js/select2.min.js"></script>
	<script src="<?=base_url();?>assets_admin/js/dashboard.sampledata.js"></script>

 <script>

      $(function(){

        'use strict'
		
        /* ----------------------------------- */

        /* Dashboard content */

        $('#example1').DataTable({
			paging: true,
			searching: true,
			info: false,
			ordering: true,
			"pageLength": 50,
			responsive: true,
				language: {
				searchPlaceholder: 'Search...',
				sSearch: '',
			},
			"columnDefs": [
            {
               "targets": [0,5],
                orderable: false
              },
          ],
		   order: [[1, 'asc']]
			
        });
       // $('.dataTables_length select').select2({ minimumResultsForSearch: Infinity });
			
			
		$('body').on('click','.az-toggle', function(){
	  $(this).toggleClass('on');
	})


      });

    </script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>	

<script type="text/javascript">

      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {

        var data = google.visualization.arrayToDataTable([
			['Status', 'Total'],
		<?php 
			if(!empty($statistics)){
				foreach($statistics as $key => $val){
		
		?>
          ['<?php echo $val; ?>', <?php echo (isset($channel_metrics[$key]) && !empty($channel_metrics[$key])) ? $channel_metrics[$key] : 0; ?>],
		<?php } } ?>
         
        ]);
		

        var options = {
          title: ''
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart_2'));

        chart.draw(data, options);
      }
 </script>
	
	<div id="fullAlternatePopup" class="modal calendar_cat_form_popup">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form id="fullAlternateAddForm" action="" method="post" enctype="multipart/form-data">
		  <div id="form_alternate_popup"></div>
		  
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
	<div id="popupEditDojoUser" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title">Edit OnlineDojo User</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
				<div id="edit_dojo_user_form"></div>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
	