<?php $this->load->view("admin/include/header"); ?>

<link rel="stylesheet" href="<?=base_url();?>css/blue/style.css" type="text/css" media="print, projection, screen" />
<link href="<?=base_url();?>assets_admin/lib/lightslider/css/lightslider.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">
<style>
	.mainCheckbox{margin-left: -5px;}
	.checkbox_th{}
	.checkbox_th a{float: right; !important}
	#ui-datepicker-div{z-index: 9999 !important;}
	.export_custom_daterange_box .form-control{width: 100% !important;}
	.loading-img{width:50px}
	.lead_source_facebook{border: 1px solid #ee2f36;background: #ee2f36;color: #fff;border-radius: 0px;margin-top: 5px;width: 80px;border-radius: 5px;}
</style>


   <script>
  
   $(document).ready(function(){
	  
	    $('body').on('click','.view_lead_detail',function(){
		   var lead_id = $(this).attr('lead_id');
		   var email = $(this).attr('email');
		   var popup_title = $(this).attr('popup_title');
		   var lead_type = $(this).attr('lead_type');
		   
		   $.ajax({
				url : '<?=base_url();?>admin/leads/ajax_trial_lead_info',
				type :'POST',
				dataType :'html',
				data : {lead_id : lead_id, email : email,lead_type:lead_type, action: 'get_record'}
			}).done(function(result){
				//$('#popupLeadInfo').modal('show');
				$('#popupLeadInfo').modal({
					backdrop: 'static',
					keyboard: false
				})
				$('.user_name_info').html(popup_title);
				$('#order_lead_info').html(result);
			});
	   })
	   
   })
  </script>



<script >
$(document).ready(function(){
	
	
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
				url : '<?=base_url();?>admin/leads/multi_leads_delete',
				type :'POST',
				dataType :'json',
				data : {formData : formData, action: 'delete_records'}
			}).done(function(result){
				
				if(result == 1){
					
					location.reload();
				}else if(result == 0){
					alert('Please select any record for delete');
				}
			});
		}
	})
	
	
})

</script>

<div class="az-content-body-left advanced_page custom_full_page onlinedojo_users_page user_attendance_page rank_traker_api_page order_listing_page all_lead_page" >
	
	   <div class="row row-sm program-cat-page" style="clear:both">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
<div class="gen-holder">
		<div class="gen-panel searchbox">
			
			<h1 > &nbsp;&nbsp; </h1>
			<div class="mb-3 main-content-label "><?=$title?> :</div>
			

<div style="clear:both"></div>
<?php $file_types = array('csv','xls','xlsx'); ?>		
	<div class="col-lg-12 import_export_box" style="padding:0px">
					
					<div class="col-lg-12 float-left nopadding import_csv_box">
					 <form action="<?=base_url();?>admin/leads/importAllLeads" method="post" enctype="multipart/form-data">
							<div class="col-8 col-sm-4  col-lg-4 float-left nopadding">
								<div class="custom-file half_width_custom_file">
								<input type="file" name="importCsv" class="custom-file-input" id="customFile1">
								<label class="custom-file-label" for="customFile">Choose file</label></div>
							</div>
							<div class="col-4 col-sm-4 col-lg-4 float-left buttons submit_csv_box">
								<input type="submit" name="submitCsv" class="submitCsv btn-save" value="Import">
								<a class="button_class btn btn-outline-light  float-left  download_sample_popup desktop" data-toggle="modal" data-target="#popupDownloadSample">Download Import Sample File</a>
								
							</div>
					</form>
					
					<div class="col-8 col-sm-8 col-lg-3 float-right buttons download_sample_btn" style="display:none">
						<a class="button_class btn btn-outline-light  float-right  download_sample_popup" data-toggle="modal" data-target="#popupDownloadSample">Download Import Sample File</a>
					</div>
					
					<div class="col-4 col-sm-8 col-lg-2 float-right buttons export_lead_popup_btn" >
						<a class="button_class btn btn-outline-light float-right  export_lead_popup" data-toggle="modal" data-target="#popupExportLead">Export Leads</a>
					</div>
						
					</div>
					
				</div>		
			<div class="clearfix"></div>
			
			  <div class="az-content-body-left online_dojo_users_list" >
			  
			<!--  <div class="az-content-header d-block d-md-flex">
				
				
				<div class="clearfix"></div>
			  </div> -->	


       <div class="row table_box">

          <div class="col-sm-12 col-xl-12 nopadding rank_traker_response">
			<h1>&nbsp;</h1>
							
							
							<form id="allDeleteForm" method="post" action="<?php echo($user_level == 1) ?  base_url().'admin/leads/deleteAllLeads' : ''; ?>">
							<!--<input type="hidden" name="table_name" value="tblorders">-->
							<input type="hidden" name="redirect_url" value="admin/leads">
							<input type="hidden" name="action" value="delete_multi_leads">
                            <table id="example3" class=" table ">
                                <thead>
                                
                                   <!-- <th align="left"> &nbsp; </th> -->
								   <?php if($user_level == 1){ ?>
                                    <th  class="wd-5p checkbox_th" style="width: 3% !important;"><input type="checkbox" class="mainCheckbox"><a href="javascript:void(0);"  class="deleteAllLeads"><i class="fa fa-trash"></i></a></th>
								   <?php } ?>
                                    <th class="wd-5p">S.No</th>
                                    <th class="wd-5p">Name</th>
                                    <th class="wd-5p">Phone</th>
                                    <th class="wd-5p">Email</th>
                                    <th class="wd-5p">School</th>
									<th class="wd-5p">Type</th>
									<th class="wd-5p">Payment Status</th>
									<th class="wd-5p">Status</th>
									<th class="wd-10p">Date</th>
                                    <th class="wd-5p">Action</th>
                                </thead>
                                <tbody>
                            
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

<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
?>
<script type="text/javascript">
<?php $default_sort_field = ($user_level == 1) ? 1 : 0; ?>
$(document).ready(function() {
   // For a doughnut chart
		$('.table').DataTable({
		 "ordering": true,
		 
		 "order": [[ "<?php echo $default_sort_field; ?>", "asc" ]],
			responsive: true,
			language: {
				searchPlaceholder: 'Search...',
				sSearch: '',
			},
			
		<?php if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){ ?>	
			columnDefs: [
				{ responsivePriority: 1, targets: 1 }, // name
				{ responsivePriority: 2, targets: 2 }, // buy price
				{ responsivePriority: 3, targets: 4 }, // sell price
				{ responsivePriority: 4, targets: 0 },
				{ responsivePriority: 5, targets: 5 },
				{ responsivePriority: 6, targets: 6 }
			]
		<?php }else{ 
				if($user_level == 1){
		?>
			columnDefs: [
            {
               targets: [0],
                orderable: false
              },
          ]
		<?php } }  ?>
        });
		
		
		$('[data-toggle="popover"]').popover();

        $('[data-popover-color="head-primary"]').popover({
          template: '<div class="popover popover-head-primary" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
        });
		
		
		$('body').on('click','.ajax_lead_info_record_delete', function(){
			var item_id = $(this).attr('item_id');
			var lead_type = $(this).attr('lead_type');
			var item_title = $(this).attr('item_title');
			var email = $(this).attr('email');
			var form_action = "admin/leads/ajax_delete_single_lead";
			if (!confirm('Are you sure?')) return false;
			$.ajax({ 					
			type: 'POST',						
			url: form_action,						
			data: { item_id : item_id,lead_type:lead_type,item_title:item_title,email:email, action:'delete_single_lead'}					
			}).done(function(msg){ 
			if(msg == 1){
				
				$('.'+lead_type+'_'+item_id).remove();
				
			}
			else{
				alert("Oops! Something went wrong!");
				return false;
						
			}
		})
	})
	
	
	$('body').on('click','.download_sample',function(e){
		var download_sample_type =  $('.download_sample_type').val();
		
		if(download_sample_type != "" && download_sample_type != null){
			e.preventDefault();  //stop the browser from following
			
			var file_path = 'upload/lead-import-samples/import-sample.csv';
			
			if(download_sample_type == "xls"){
				file_path = 'upload/lead-import-samples/import-sample.xls';
			}else if(download_sample_type == "xlsx"){
				file_path = 'upload/lead-import-samples/import-sample.xlsx';
			}
			
			window.location.href = file_path;
		}
	})
		
});
</script>

<div id="popupExportLead" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title user_name_info">Export Leads</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <form action="<?=base_url();?>admin/leads/exportAllLeads" method="post" class="exportDataForm">
		  
		  
		  <div class="modal-body">
					
					<div class="row form-group">
						
					  <div class="col-md-6  float-left">
						<h6>Choose file type for export?</h6>
							<select class="form-control export_file_type" name="export_file_type">
								<?php foreach($file_types as $file_type){ ?>
									<option value="<?php echo $file_type; ?>"><?php echo $file_type; ?></option>
								<?php } ?>
							</select>
					  </div>
					</div>
				
					
			
		  </div>
		  
		  <div class="modal-footer">
			  <div class="col-md-6 text-left">
				<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn"  data-dismiss="modal">No, cancel please!</a>
			  </div>
			   <div class="col-md-6 text-right">
				<button type="submit" class="btn btn-primary">Yes, Export It!</button>
			   </div>
			
		  </div>
		  </form>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	

<div id="popupDownloadSample" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
        <div class="modal-content modal-content-demo">
          <div class="modal-header">
            <h6 class="modal-title user_name_info">Download Import Sample File</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
		  <div class="modal-body">
				
				
					 <div class="form-group">
						<h6>Choose file type for import sample?</h6>
							<select class="form-control download_sample_type" name="download_sample_type">
								<?php foreach($file_types as $file_type){ ?>
									<option value="<?php echo $file_type; ?>"><?php echo $file_type; ?></option>
								<?php } ?>
							</select>
					  </div>
					 
					
			
		  </div>
		  
		  <div class="modal-footer">
			  <div class="col-md-6 text-left">
				<a href="javascript:void(0)" class="btn btn-indigo popup_cancel_btn"  data-dismiss="modal">No, cancel please!</a>
			  </div>
			   <div class="col-md-6 text-right">
				<button type="submit" class="btn btn-primary download_sample">Yes, Export It!</button>
			   </div>
			
		  </div>
        </div>
      </div><!-- modal-dialog -->
    </div><!-- modal -->
	
<div id="popupLeadInfo" class="modal">
      <div class="modal-dialog modal-dialog-centered sortable-box" role="document">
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

	
<script src="color_overlay_opacity_pickier/js/spectrum.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="color_overlay_opacity_pickier/css/spectrum.css">

<script type="text/javascript">
/*
	jQuery Document ready
*/

$(window).load(function(){
	//$('.lead_type_box').removeClass('selected');
	
	var lead_type = $(this).attr('lead_type');
	$('.lead_type_box').removeClass('selected');
	$(this).addClass('selected');
	$('.search_lead_type').val(lead_type);
	
	var search_lead_type = $('.search_lead_type').val();
	
	//$('.export_lead_popup_btn').show();
	if(search_lead_type == "all" || search_lead_type == ""){
		//$('.export_lead_popup_btn').hide();
		//$('.email_opt_in').trigger('click');
	}
	//alert(search_lead_type);
	
	$('.mainCheckbox').prop('checked',false);
	
	setTimeout(function(){ 
		ajaxForGetLeads();
	}, 300);
	
})

$(document).ready(function()
{
	
<?php 
	foreach($lead_types as $key => $lead_type){ 
		$color_code = $this->query_model->getLeadTypeColorCode($key);
?>

	$("#full_colorpicker_opacity_<?php echo $key; ?>").spectrum({
	   color: '<?php echo $color_code; ?>',
	   change: function(color) {
		   
		  $('.lead_type_background_color_<?php echo $key; ?>').css('background','linear-gradient(150deg, #fff 59%, '+color+' 60%)');
		  $('.lead_type_field_<?php echo $key; ?>').css('border','1px solid '+color);
		  $('.lead_type_field_<?php echo $key; ?>').css('color',''+color+'');
		  $('.input_background_color_<?php echo $key; ?>').val(color);
		  $('.submit_lead_type_color').attr('color_code',color);
		  $('.submit_lead_type_color').attr('lead_type','<?php echo $key; ?>');
		  $('.submit_lead_type_color').trigger('click');
		  
	   }
	});
	

	$(".submit_lead_type_color").unbind().click(function() {
		var color_code = $(this).attr('color_code');
		var lead_type = $(this).attr('lead_type');
		
		$.ajax({ 					
			type: 'POST',						
			url: 'admin/leads/ajax_save_lead_type_colors',						
			data: { color_code : color_code,lead_type:lead_type, action:'background_color'}				
			}).done(function(msg){ 
				
			});
			
		return false;
	})

<?php } ?>

$('body').on('click','.searchbtn',function(){
	
	$('.lead_type_box').removeClass('selected');
	$(".search_lead_status").val('');
	$(".search_tags").val('');
	$(".search_date_range").val('current_month');
	$(".search_location").val('');
	$(".search_start_date").val('');
	$(".search_end_date").val('');
	$(".search_lead_type").val('all');
	
	//$('.email_opt_in').addClass('selected');
	//$(".search_lead_type").val('email_opt_in');
	//$('.export_lead_popup_btn').hide();
	$('.custom_daterange_box').hide();
	
	ajaxForGetLeads();
	
})


$(function() {
	$( "#start_date" ).datepicker({
		onSelect: function(date) {
			ajaxForGetLeads();
		 },
		dateFormat: "yy-mm-dd",
		maxDate: new Date()
	});
	
	$( "#end_date" ).datepicker({ 
			onSelect: function(date) {
				ajaxForGetLeads();
			 },
			dateFormat: "yy-mm-dd",
			maxDate: new Date() 
	});
	
	$( "#export_start_date" ).datepicker({
		dateFormat: "yy-mm-dd",
		maxDate: new Date()
	});
	
	$( "#export_end_date" ).datepicker({ 
		dateFormat: "yy-mm-dd",
		maxDate: new Date() 
	});
});
					
$('body').on('click','.lead_type_box',function(){
	var lead_type = $(this).attr('lead_type');
	$('.lead_type_box').removeClass('selected');
	$(this).addClass('selected');
	$('.search_lead_type').val(lead_type);
	//$('.export_lead_popup_btn').show();
	
	ajaxForGetLeads();
})

$('body').on('change','.search_lead_status,.search_tags,.search_date_range,.search_start_date,.search_end_date,.search_location',function(){
	
	ajaxForGetLeads();
})

/*$('body').on('keyup','#example3_filter',function(){
	
	var search_keyword = $(this).find('input').val();
	$('.lead_type_box').removeClass('selected');
	$('.search_lead_type').val('all');
	
	var lead_date_type = '';
	if(search_keyword.length > 0){
		lead_date_type = 'all_days';
	}
	ajaxForGetLeads(lead_date_type);
	
})*/
	
});


function ajaxForGetLeads(lead_date_type = ''){
	var table_old1 = $('#example3').DataTable();
	table_old1.clear();
	var table; //outside your function source/users/pageviews/goal rate/avg time / goal
	table = $('#example3').DataTable();
	table.row.add(['','','<img class="loading-img" src="<?php echo base_url().'assets_admin/img/pre_loader.gif' ?>"><p class="loading-text">Loading...</p>','','','','','','','','']).draw( false );
	
	
	var lead_status = $('.search_lead_status').val();
	var tags = $('.search_tags').val();
	var date_sort = $('.search_date_range').val();
	var start_date = $('.search_start_date').val();
	var end_date = $('.search_end_date').val();
	var location = $('.search_location').val();
	var lead_type = $('.search_lead_type').val();
	
	var pageurl = '<?php echo base_url(); ?>admin/leads?lead_status='+lead_status+'&tags='+tags+'&date_sort='+date_sort+'&start_date='+start_date+'&end_date='+end_date+'&location='+location+'&lead_type='+lead_type;
	window.history.pushState({path:pageurl},'',pageurl);
	
	var custom_export_csv_url = pageurl.replace("leads?", "leads/exportAllLeads?");
	//alert(custom_export_csv_url);
	//$('.exportDataForm').attr('action',custom_export_csv_url);
	
		$.ajax({ 					
			type: 'POST',						
			url: 'admin/leads/ajax_get_sorted_date',						
			data: { date_sort:date_sort,start_date:start_date,end_date:end_date, action:'get_sorted_date'},
			dataType : 'json'
			}).done(function(result){
				if(result.res == 1){
					if(result.date_text != ""){
						$('.page_main_heading').html(result.date_text);
					}
				}
				
			});
			
	$.ajax({ 					
			type: 'POST',						
			url: 'admin/leads/ajaxGetFilterdAllLeads',						
			data: { lead_status : lead_status,tags:tags,date_sort:date_sort,start_date:start_date,end_date:end_date,location:location,lead_type:lead_type,lead_date_type:lead_date_type, action:'get_leads'},
			dataType : 'json'
			}).done(function(result){ 
			//console.log(leads);
				 var table_old = $('#example3').DataTable();
					 table_old.clear();
			
				var table; //outside your function source/users/pageviews/goal rate/avg time / goal
				table = $('#example3').DataTable();
				//table.row.addClass("label-warning");
				if ( result.leads.length  ==  0 ) {
					/*if(lead_date_type == ""){
						<?php foreach($lead_types as $key => $lead_type){ ?>
							$('.lead_type_background_color_<?php echo $key; ?>').children('.total_leads').html('0');
						<?php } ?>
					}*/
					
					table.row.add(['','','No data available in table','','','','','','','','']).draw( false );
					
				}else{
					
					/*if(lead_date_type == ""){
						<?php foreach($lead_types as $key => $lead_type){ ?>
							$('.lead_type_background_color_<?php echo $key; ?>').children('.total_leads').html('0');
						<?php } ?>
					}

					
					
					if(lead_type == "all"){
						if(lead_date_type == ""){
							$.each(result.count_leads, function(i, count) {
								$('.lead_type_background_color_'+i).children('.total_leads').html(count);
							});
						}
						
					}else{
						$('.lead_type_background_color_'+lead_type).children('.total_leads').html(result.count_leads);
					}*/
					
					var s_no = 1;
					$.each(result.leads, function(i, lead) {
						//alert(lead.created); return false;
						var lead_type_name = lead.lead_type;
							lead_type_name = lead_type_name.replace("birthday_parties","birthday_parties / <br/>Summer camp");
							lead_type_name = lead_type_name.replace("upsell_trial","upsell");
							lead_type_name = lead_type_name.replace("_"," ");
							lead_type_name = lead_type_name.replace("_"," ");
							//lead_type_name = lead_type_name.toUpperCase();
						var lead_source_text = "";
						var lead_source = "";
						if(lead.lead_source == "facebook" || lead.lead_source == "Hub" || lead.lead_source == "Fb Lead (Hub)"){
							if(lead.lead_source == "facebook"){
								lead_source = "FB Lead";
							}else{
								lead_source = lead.lead_source;
							}
							lead_source_text = '<span class="badge badge-pill badge-secondary lead_source_facebook">'+lead_source+'</span>';
						}	
						var lead_type_span = '<span class="badge badge-pill badge-secondary lead_type_field lead_type_field_'+lead.lead_type+'" style="border:1px solid '+lead.color_code+';color:'+lead.color_code+';">'+lead_type_name+'</span>'+lead_source_text;
						
						
						var action_buttons = '<a href="javascript:void(0)" class="view_lead_detail" lead_type="'+lead.lead_type+'" lead_id="'+lead.id+'" email="'+lead.email+'" popup_title="'+lead.email+'" ><i class="fa fa-eye"></i></a>&nbsp;&nbsp;<a class="ajax_lead_record_delete" data-toggle="modal" data-target="#popupDeleteLeadRecord" item_id="'+lead.id+'" email="'+lead.email+'"  lead_type="'+lead.lead_type+'" item_title="'+lead.email+'"><i class="fa fa-trash"></i></a>';
						
						//trDOM = table.row.add([s_no,lead.name,lead.phone,lead.email,lead.location_name,lead_type_span,lead.trans_status,lead.kanban_lead_title,lead.created,action_buttons]).draw( false ).node();
						var lead_trans_status = lead.trans_status;
						if(lead_trans_status !="" && lead_trans_status != null){
							lead_trans_status = lead_trans_status.charAt(0).toUpperCase()+lead_trans_status.slice(1);
						}
						<?php if($user_level == 1){ ?>
							var delete_checkbox = '<input type="checkbox" class="checkbox_list" name="lead_email_ids['+lead.email+']" value="'+lead.email+'">';
							trDOM = table.row.add([delete_checkbox,s_no,lead.name,lead.phone,lead.email,lead.location_name,lead_type_span,lead_trans_status,lead.kanban_lead_title,lead.created,action_buttons]).draw( false ).node();
						<?php }else{ ?>
							trDOM = table.row.add([s_no,lead.name,lead.phone,lead.email,lead.location_name,lead_type_span,lead_trans_status,lead.kanban_lead_title,lead.created,action_buttons]).draw( false ).node();
						<?php } ?>
						
						$( trDOM ).addClass('order_lead_'+lead.id);
						$( trDOM ).addClass(lead.lead_type+'_'+lead.id);
						
						s_no++;
					});
				}
			});
	
}
</script>
<style>

@media only screen   and (min-device-width : 360px)   and (max-device-width : 767px)  {
	#popupDeleteLeadRecord .modal-content{width: 93%;}
}

@media only screen   and (min-device-width : 600px)   and (max-device-width : 767px)  {
	#popupDeleteLeadRecord .modal-content{width: 80%;}
}
	
</style>



