<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->

<!----- Include Blog Panel Body ---------------->
<div class="az-content-body-left advanced_page custom_full_page" >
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
	<!--<div class="mb-3 main-content-label page_main_heading">Virtual Training</div>

<div class="">

<!--<div class="btn-addentry add_entry_button"></div>-->
<h1 > &nbsp;&nbsp; </h1>


<div class="program_full_detail page-section new_lisiting_block default_template sparkpost_mail_flow_page" id="AlternatingFullWidth">

				<div class="mb-3 main-content-label " style="margin-top:0px !important" ><?=$title?></div>
				<div class="row row-xs align-items-center  mg-t-25 mg-b-5">
					<!--<div class="col-md-12">
						<p>You may rearrange the order of the items below by dragging them above or below other item rows. Changes will automatically be saved.</p>
					</div>-->
					
				</div>
				
				<div class="row row-xs align-items-center mg-b-20  alternating-row-section ">
					
					<div class="col-md-12 mg-t-5 mg-md-t-0 ">
						<div class="az-content-body ">
			
							<div class="az-mail-header">
								<div>
								  <h4 class="az-content-title mg-b-5"><?=$title?></h4>
								  <p>You have <span class="total_alternating_full_width_row"><?php echo !empty($total_records) ? $total_records : 0; ?></span> entries</p>
								</div>
								<div>
								 <a href="admin/<?=$link_type?>/add" class="button_class btn btn-indigo ">Add Campaign</a>
								</div>
							  </div>
							  
			<ul class=" alternating_full_width_row"  table_name="tblblogs" >

			<?php
			//$sr_testimonials=0; 
			$sr_testimonials= (isset($config['page']) && $config['page'] != 1) ? ($config['page'] - 1) * $config['per_page'] : 0; 				
			if(!empty($email_campaigns)):
			 foreach($email_campaigns as $row):
			 
				$query = $this->db->query("SELECT sum(`recipients`) as total_recipients, sum(`email_total`) as total_email_total, sum(`delivered`) as total_delivered, sum(`bounced`) as total_bounced, sum(`in_progress`) as total_in_progress, sum(`opened`) as total_opened, sum(`clicked`) as total_clicked, sum(`unsubscribed`) as total_unsubscribed, sum(`complaints`) as total_complaints, sum(`inbound`) as total_inbound, sum(`manual_cancel`) as total_manual_cancel, sum(`not_delivered`) as total_not_delivered from tbl_bulk_email_channels WHERE `campaign_id` = ".$row->id);
				$channel_metrics = $query->result_array();
				
				$channel_metrics = (isset($channel_metrics) && !empty($channel_metrics)) ? $channel_metrics[0] : array();
				
				
				
				/**** getting custom data for email record **/
				$this->db->select('id');
				$channel_detail = $this->query_model->getBySpecific('tbl_bulk_email_channels','campaign_id',$row->id);
				
				$channel_id = !empty($channel_detail) ? $channel_detail[0]->id : 0;
				
				$email_records_query = $this->db->query("SELECT count(*) as total,`event_type`,`status` FROM `tbl_bulk_email_addresses`  WHERE `channel_id` = ".$channel_id." group by `status`");
			    $email_records_metrics = $email_records_query->result_array();
			    
			    $emailRecordData = array();
			    $total_records = 0;
			    if(!empty($email_records_metrics)){
			        foreach($email_records_metrics as $email_record){
			            $email_status = (isset($email_record['status'])) ? $email_record['status'] : 'not_sent';
			            $email_count_record =  (isset($email_record['total'])) ? $email_record['total'] : '0';
			            $total_records += $email_count_record;
			            $emailRecordData[$email_status] = $email_count_record;
			        }
			    }
			    
			    
			    $this->db->group_by('event_type');
				$this->db->limit(1);
				$this->db->where('event_type !=','');
				$mail_status = $this->query_model->getBySpecific('tbl_bulk_email_addresses','channel_id',$channel_id);
				
				$is_email_ids_sent = !empty($mail_status) ? 1: 0;
				//echo '<pre>$emailRecordData'; print_r($emailRecordData); die;
				
				$channel_id = $row->id;
				$query = $this->db->query("SELECT count(*) as total, `event_type` FROM `tbl_bulk_email_addresses` WHERE `channel_id` = $channel_id group by `event_type` ");
				$email_matrics_record = $query->result_array();
				
				$matricsRecord = array();
				//$emailMatricsData = array();
				$total_records = 0;
				if(!empty($email_matrics_record)){
					foreach($email_matrics_record as $key => $value){
						$event_type = !empty($value['event_type']) ? $value['event_type'] : 'empty';
						$matricsRecord[$event_type] = $value['total'];
						$total_records += $value['total'];
					}
				}
				
				$channel_metrics['total_record'] = $total_records;
				$total_opened = isset($matricsRecord['Open']) ? $matricsRecord['Open'] : 0;
				$total_submission = isset($matricsRecord['Submission']) ? $matricsRecord['Submission'] : 0;
				$total_unsubscribe = isset($matricsRecord['Unsubscribe']) ? $matricsRecord['Unsubscribe'] : 0;
				$total_bounce = isset($matricsRecord['Bounce']) ? $matricsRecord['Bounce'] : 0;
				$total_empty = isset($matricsRecord['empty']) ? $matricsRecord['empty'] : 0;
				
				$total_failedAttempt = isset($matricsRecord['FailedAttempt']) ? $matricsRecord['FailedAttempt'] : 0;
				$channel_metrics['total_email_total'] = $total_opened + $total_submission + $total_unsubscribe + $total_bounce + $total_failedAttempt;
				$channel_metrics['total_delivered'] = $total_opened + $total_submission + $total_unsubscribe;
				$channel_metrics['total_opened'] = $total_opened;
				$channel_metrics['total_bounce'] = $total_bounce;
				$channel_metrics['total_unsubscribed'] = $total_unsubscribe;
				$channel_metrics['total_not_delivered'] = $total_empty + $total_failedAttempt;
				
				//echo '<pre>matricsRecord'; print_r($channel_metrics); die;
				
			 $sr_testimonials++;
			?>


					<li   id="menu_<?=$row->id?>" class="full_width_row_<?=$row->id?> az-contact-info-header">
						<div class="manager-item media">
							<div style="float:left;">
								<div class="badge-no"><?=$sr_testimonials?>. </div>						
								<h4 class="full_width_row_heading_<?=$row->id?>"><a href="javascript:void(0)" ><?=$row->title;?> </a></h4>
							</div>
							
								<p class="listing_form_instances_box" style="text-align: center;">
									<span class="new_line_span">
										<span class="heading">Total <span class="form_instances">
											<?php echo $total_records; ?>
											</span> 
										</span>
									</span>
									
								<!--	<span class="new_line_span">
										<span class="heading">Recipients <span class="form_instances">
											<?php echo (isset($channel_metrics['total_recipients']) && !empty($channel_metrics['total_recipients'])) ? $channel_metrics['total_recipients'] : 0; ?>
											</span> 
										</span>
									</span> -->
									
									
									<span class="new_line_span">
										<span class="heading">Sent <span class="form_instances">
											<?php echo (isset($channel_metrics['total_email_total']) && !empty($channel_metrics['total_email_total'])) ? $channel_metrics['total_email_total'] : 0; ?>
										</span> </span>
									</span>
									
									
									<span>
										<span class="heading">Delivered <span class="form_instances">
											<?php echo (isset($channel_metrics['total_delivered']) && !empty($channel_metrics['total_delivered'])) ? $channel_metrics['total_delivered'] : 0; ?>
										</span> </span>
									</span>
									
									<span>
										<span class="heading">Opened <span class="form_instances">
											<?php echo (isset($channel_metrics['total_opened']) && !empty($channel_metrics['total_opened'])) ? $channel_metrics['total_opened'] : 0; ?>
										</span> </span>
									</span>
									
									<span>
										<span class="heading">Clicked <span class="form_instances">
											<?php echo (isset($channel_metrics['total_clicked']) && !empty($channel_metrics['total_clicked'])) ? $channel_metrics['total_clicked'] : 0; ?>
										</span> </span>
									</span>
									<span>
										<span class="heading">Unsubscribed <span class="form_instances">
											<?php echo (isset($channel_metrics['total_unsubscribed']) && !empty($channel_metrics['total_unsubscribed'])) ? $channel_metrics['total_unsubscribed'] : 0; ?>
										</span> </span>
									</span>
									
									<span>
										<span class="heading">Not Delivered <span class="form_instances">
											<?php echo (isset($channel_metrics['total_not_delivered']) && !empty($channel_metrics['total_not_delivered'])) ? $channel_metrics['total_not_delivered'] : 0; ?>
										</span> </span>
									</span>
									<span>
										<span class="heading">Bounced <span class="form_instances">
											<?php echo (isset($channel_metrics['total_bounce']) && !empty($channel_metrics['total_bounce'])) ? $channel_metrics['total_bounce'] : 0; ?>
										</span> </span>
									</span>
									
									
								    <!--	<span>
										<span class="heading">Mailbox unavailable <span class="form_instances">
											<?php 
											echo (isset($emailRecordData['not_sent'])  && $is_email_ids_sent == 1) ? $emailRecordData['not_sent'] : 0;
											//echo (isset($channel_metrics['total_unsubscribed']) && !empty($channel_metrics['total_unsubscribed'])) ? $channel_metrics['total_unsubscribed'] : 0; ?>
										</span> </span>
									</span> -->
								</p>
							<div class="manager-item-opts">
							
								<nav class="nav">
								 
								  <!--<a href="admin/<?=$link_type;?>/edit/<?=$row->id;?>" class="badge badge-primary">Edit</a>-->
								  <a href="admin/<?=$link_type;?>/view/<?=$row->id;?>" class="badge badge-primary">View</a>
								  
										<a class="badge badge-primary ajax_record_delete" data-toggle="modal" data-target="#popupDeleteRecord" item_id="<?=$row->id;?>"   table_name="tbl_bulk_email_campaigns" item_title="<?=$row->title;?>" section_type="full_width">Delete</a>
										
									<!--	<a href="javascript:void(0)" id="unpub_<?=$row->id; ?>" class="ajax_record_publish"  table_name="tbl_bulk_email_campaigns"  is_new="0">
									<div class="az-toggle az-toggle-success alternate_full_width_toogle toogle_btn <?php echo ($row->published == 1) ? 'on' : '';?>" publish_type="<?php echo ($row->published == 1) ? 0 : 1;?>"><span></span>
									<input type="hidden" name="publish_type" value="<?php echo ($row->published == 1) ? 0 : 1;?>" class="publish_type" />
									</div></a> -->
							</nav>
							</div>
						</div>
					</li>
<?php endforeach;?>								

<?php else: ?>

<?php endif;?>
								</ul>

	<input type="hidden" name="mod_type" value="<?=$link_type;?>" id="mod_type" />		
			
						
						
				</div>
			</div>
		</div>
		<div class="col-md-12 pagination_block nopadding admin_custom_pagination">
				<span class="displaying_text">
							<?php 							
								if($config['page'] != 1){
									$startRecord = ($config['page'] - 1) * $config['per_page'];
									$endRecord = $config['page']  * $config['per_page'];
									
									if($config['total_rows'] < $endRecord){
										if(($startRecord+1) != $config['total_rows']){
											echo 'Displaying '.($startRecord+1).' - '.$config['total_rows'].' of '.$config['total_rows'];
										} else {
											echo 'Displaying '.($startRecord+1).' of '.$config['total_rows'];
										}
									}else{
										echo 'Displaying '.($startRecord+1).' - '.$endRecord.' of '.$config['total_rows'];
									}
								} else{
									$endRecord = $config['per_page'];
									if($config['per_page'] < $config['total_rows']){
										echo 'Displaying 1'.' - '.$endRecord.' of '.$config['total_rows'];
									}
									
								}
							?>
				</span>
				<span class="startPagination">
								
							<?php  echo $paginglinks;?>
								
						</span>
			  
			  </div>
</div>

</div>	

	</div>			

		
</div>
</div>
</div>
</div>
</div>
<!--------- end of include --------------->

<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
