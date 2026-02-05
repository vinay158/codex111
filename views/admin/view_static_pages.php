<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>

<div class="az-content-body-left  advanced_page custom_full_page view_static_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			
			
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

		<div class="mb-3 main-content-label page_main_heading">
			<?php $this->query_model->getDescReplace($page_title); ?>
		</div>

		<div class="description">
		<?php $this->query_model->getDescReplace($detail[0]->description);?>
		</div>
		</div>
		</div>
		</div>
	</div>
	</div>

</div>
</div>
</div>
</div>

<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
