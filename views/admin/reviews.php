<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>
<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>
<style>
.social_review_location{width: 200px;margin-top: -7px !important;min-height: 30px;}
</style>


<div class="az-content-body-left advanced_page custom_full_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title"><?php echo $title; ?></h2>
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
		<div class="mb-3 main-content-label page_main_heading"><?php echo $title; ?> 
				<?php if($multi_location[0]->field_value == 1){ ?>
					<?php if(!empty($allLocations)){ ?>
						<span style="float:right" class="dropdown_box">
							<select class="field social_review_location" >
								<option value="">-Select Location-</option>
								<?php foreach($allLocations as $location){ ?>
									<option value="<?php echo $location->slug; ?>" <?php echo ($selected_location_slug == $location->slug) ? 'selected=selected' : ''; ?>><?php echo ucfirst($location->name); ?></option>
								<?php } ?>
							</select>
						</span>
					<?php } ?>
				<?php } ?>
		</div>
		<div class="form-holder">
		
		<?php 
			if(!empty(trim($embed_code))){
				echo $embed_code;
			}else{
				//echo "Review Api is not active.";
			}
		?>
		
		</div>

		</div>

		</div>

	</div>

	</div>

</div>
</div>
</div>
</div>


<script>
	$(document).ready(function(){
		$('body').on('change','.social_review_location',function(){
			var redirect_path = $(this).val();
			
			window.location.href = '<?php echo base_url(); ?>admin/social-reviews/'+redirect_path;
		})
	})
</script>
<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
