<div class="row">
	<h2 class="sub_heading">Folder Info:</h2>
	<div class="col-sm-12 col-xl-12 form_group_section">
		<div class="form-row">
			<div class="col-sm-12 col-xl-12">
			  <label>Folder  Name <span class="required_sign">*</span></label>
			  <input type="text" class="form-control required_field_folder" name="title" placeholder="Folder Name" value="<?php echo !empty($detail) ? $detail->title : '' ?>" >
			</div>
			
		</div>
		<div class="form-row">
			<label>Campaigns</label>
			<div class="col-sm-12 col-xl-12">
				<table id="campaigns_record_table" class=" table ">
						<thead>
							<th  class="wd-5p checkbox_th" style="width: 3% !important;">&nbsp;</th>
							<th class="wd-5p">Campaign Name</th>
							<th class="wd-5p">Connected Folder</th>
						</thead>
						<tbody>
						<?php 
					if(!empty($campaigns)){ 
						foreach($campaigns as $campaign){
							
							$folder_name = (!empty($campaignFolders) && isset($campaignFolders[$campaign->campaign_folder_id])) ? $campaignFolders[$campaign->campaign_folder_id] : '';
							
				?>
						<tr>
							<th  class="wd-5p checkbox_th" style="width: 3% !important;">
							<input type="checkbox" class="" name="campaign_ids[<?php echo $campaign->id; ?>]" value="<?php echo $campaign->id; ?>" <?php echo ($action_type == "edit" && !empty($record_id) && $campaign->campaign_folder_id == $record_id) ? 'checked=checked' : ''; ?>>
							</th>
							<th class="wd-5p"><?php echo $campaign->title; ?></th>
							<th class="wd-5p"><?php echo $folder_name; ?></th>
						</tr>
				<?php } } ?>  
						</tbody>
				</table>
				
				
				
			</div>
		</div>
	</div>
</div>

<input type="hidden" name="action_type" value="<?php echo isset($action_type) ? $action_type : ''; ?>">
<input type="hidden" name="record_id" value="<?php echo isset($record_id) ? $record_id : ''; ?>">

<script>
$(document).ready(function(){
	
		$('#campaigns_record_table').DataTable({
			 "ordering": true,
			 "pageLength": -1,
			 "order": [[ "1", "asc" ]],
			responsive: true,
			language: {
				searchPlaceholder: 'Search...',
				sSearch: '',
			},
			"columnDefs": [
			{
				"targets": [0, 2], // Disable ordering on the 1st (checkbox) and 3rd (Connected Folder) columns
				"orderable": false
			}
		]
			
		});
			
	})
</script>