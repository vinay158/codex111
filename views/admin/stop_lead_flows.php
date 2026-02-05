<?php $this->load->view("admin/include/header"); ?>


<!---------- end head contents ---------------->
<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />
<!----- Include Blog Panel Body ---------------->

<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page stop_lead_flow_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?=$title?></h2>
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



<div class="clearfix"></div>
<div class="searchbox">

<!--<div class="btn-addentry add_entry_button"></div>-->
<h1 > &nbsp;&nbsp; </h1>
<div class="mb-3 main-content-label page_main_heading"><?=$title?></div>
		<div class="row row-xs align-items-center">
	
	<div class="col-md-12  mg-t-5 mg-md-t-0">
	<div class="row mg-t-10">
			<div class="col-lg-4 twilio_sms_chat_page">
				<div class=" search_bar_box">
					<div class="search_input_box">
					<input type="text" value="" id="user_email"  name="title"  class="field onlineuser_search_input full_width_input" placeholder="Search email address here..." autocomplete="">
					</div>
					<div class="back_btn_box" style="display:none">
						<span><a href="javascript:void(0)" class="clear_search_user"><i class="typcn typcn-delete"></i></a></span>
					</div>
				</div>
		
			  <!--<span>Email Address</span><br/>
				<input type="text" id="user_email"  class="field onlineuser_search_input" placeholder="Search for Email Address" type="user_email"  value=""> -->
			</div>
			<!--<div class="col-6 col-sm-8 col-lg-8 float-left buttons">
			<input type="submit" name="submitCsv" class="submitCsv btn-save search_btn" value="Stop Flow" style="margin-top: 5px;">
			</div> -->
			
		
		</div>
	</div>
</div>
</div>
	
		<div style="clear:both"></div>
			
			
			
			  <div class="az-content-body-left online_dojo_users_list" >
			  
			  <!--<div class="az-content-header d-block d-md-flex">
				
				<div class="col-lg-12" style="padding:0px">
					
					<div class="col-lg-4 float-left">
					 <h2 class="az-content-title tx-20 mg-b-5 mg-b-lg-8">Records  <span class="totalResults"></span></h2>
					</div>
						</div>
				<div class="clearfix"></div>
			
				

			  </div>	-->

       <div class="row">

          <div class="col-sm-12 col-xl-12 nopadding table_scroll_overflow">
			
			<table id="example1" class="table">
              <thead>
                  <tr>
					  <th class="wd-5p">#</th>
					  <th class="wd-15p">Email</th>
                      <th class="wd-15p">Flows</th>
                      <th class="wd-15p">Last Contacted</th>
                      <th class="wd-15p">Stop Flow Date</th>
                  </tr>
              </thead>
              <tbody  id="userResults">
                 <tr>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td style="text-align:center"><b>No record found</b></td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				 </tr>  
              </tbody> 
			
            </table>
			
          </div>
        </div>
     </div><!-- az-content-body -->
			
			
		
		
<div class="">

</div>	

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
	
	$(window).load(function(){
		var user_email = $('#user_email').val();
		if(user_email != ""){
			getStopFlowLeads(user_email);
			$('.back_btn_box').show();
		}
	})
	
	$(document).ready(function(){
		$('body').on('click','.search_btn', function(){
			
			var email_last_connected = $(this).attr('email_last_connected');
			var sms_last_connected = $(this).attr('sms_last_connected');
			
			$('#popupStopFlow').modal('show');
			$('.stop_flow_btn').attr('email_last_connected',email_last_connected);
			$('.stop_flow_btn').attr('sms_last_connected',sms_last_connected);
			
		})
		$('body').on('click','.stop_flow_btn', function(){
			var user_email = $("#user_email").val();
			var email_last_connected = $(this).attr('email_last_connected');
			var sms_last_connected = $(this).attr('sms_last_connected');
			
			
			callAjaxForResult(user_email,email_last_connected,sms_last_connected);
			
		})
		
		$('.clear_search_user').click(function(){
			
			$("#user_email").val('');
			var user_email = $("#user_email").val();
			
			getStopFlowLeads(user_email);
			
			$('.back_btn_box').hide();
		})
		

	})
	
	function getStopFlowLeads(user_email){
		
			$.ajax({
				url : '<?=base_url();?>admin/stop_lead_flows/ajax_get_stop_lead_flows_records',
				type :'POST',
				dataType :'html',
				data : {user_email : user_email, action: 'stop_lead_flows_records'}
			}).done(function(result){
				$('#userResults').html(result);
				
			});
	}
	
	function callAjaxForResult(user_email,email_last_connected,sms_last_connected){
			
			 $.ajax({
				url : '<?=base_url();?>admin/stop_lead_flows/ajax_stop_lead_flows',
				type :'POST',
				dataType :'json',
				data : {user_email : user_email,email_last_connected:email_last_connected,sms_last_connected:sms_last_connected, action: 'get_user'}
			}).done(function(result){
				//$('#userResults').html(result);
				
				getStopFlowLeads(user_email);
				$('#popupStopFlow').modal('hide');
				if(result == 0){
					$('#popupResponseStopFlow').find('.heading').html('No Existing Flow');
					$('#popupResponseStopFlow').modal('show');
					setTimeout(function() {$('#popupResponseStopFlow').modal('hide');}, 3000);
				}else if(result == 1){
					$('#popupResponseStopFlow').find('.heading').html('Successfully stopped flow!');
					$('#popupResponseStopFlow').modal('show');
					setTimeout(function() {$('#popupResponseStopFlow').modal('hide');}, 3000);
				}
			});
			
		}
		
		
</script>

<!--------- end of include --------------->

<!------------ recent items ----------------->

<div id="popupResponseStopFlow" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title "></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		   <div class="modal-body edit-form">
            <div class="row row-xs align-items-center delete_popup_text_block">
					<div class="col-md-12 mg-t-5 mg-md-t-0 text-center">
						<!-- <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> -->
						<h2 class="heading">No Existing Flow</h2>
					</div>
				</div>
				<input type="hidden" name="delete-item-id" id="delete_lead_id" value="">
          </div>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
<div id="popupStopFlow" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title delete_modal_title"></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <div class="modal-body edit-form">
            <div class="row row-xs align-items-center delete_popup_text_block">
					<div class="col-md-12 mg-t-5 mg-md-t-0 text-center">
						<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
						<h2 class="heading">Are you sure?</h2>
						<!--<h5 class="subheading">This flow will stop.</h5> -->
					</div>
				</div>
				
          </div>
          <div class="modal-footer">
			  <div class="col-md-6 text-left">
				<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn"  data-dismiss="modal">No, cancel please!</a>
			  </div>
			   <div class="col-md-6 text-right">
				<a href="javascript:void(0)" class="btn btn-indigo stop_flow_btn" email_last_connected="" sms_last_connected="">Yes, Stop Flow!</a>
			   </div>
          </div>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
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
			responsive: true,
			paging: false,
			searching: false,
			info: false,
			ordering: false,
			
        });
        $('.dataTables_length select').select2({ minimumResultsForSearch: Infinity });
			
			
		$('body').on('click','.az-toggle', function(){
		  $(this).toggleClass('on');
		})


      });

    </script>
	
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
  <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
  <script>
  $( function() {
    
	
	var availableTags = ["<?php echo implode('","',$user_emails) ?>"];
    $( "#user_email" ).autocomplete({
      source: availableTags,
	  select: function(event, ui) {
		  
		  //callAjaxForResult(ui.item.value);
		  var user_email = ui.item.value;
			getStopFlowLeads(user_email);
			
			$('.back_btn_box').show();
        }
    });
  } );
  </script>
	
	