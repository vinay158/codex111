<div class="col-sm-12">
	<div class="back_btn">
		<i class="fa fa-caret-left" aria-hidden="true"></i>
	</div>
	<div class="refresh_btn" style="display:none">
		<i class="fa fa-refresh" aria-hidden="true"></i>
	</div>
</div>
<div class="col-sm-12">
	<?php if(!empty($search_form_fields)){ ?>
		<form method="post" id="ai_search_form">
		<?php foreach($search_form_fields as $key => $field){ ?>
			<div class="form-new-holder">
				<p><?php echo $field; ?></p>
				<input type="text" value="" name="input[<?php echo $key; ?>]" class="field search_field <?php echo $key; ?>" is_required="1" placeholder="Type here..." >
				
				<?php if($key == "word_count"){ ?>
					<p class="word_count"><em><b>Note: Maximum 500 words.</b></em></p>
				<?php } ?>
			</div>
			<?php } ?>
			
			<div class="form-new-holder">
				<input type="hidden" name="ai_tab_key" value="<?php echo $ai_tab_key; ?>">
				<input type="hidden" name="tool_key" value="<?php echo $tool_key; ?>">
				<input type="hidden" name="search_form_number" value="<?php echo $search_form_number; ?>">
				<a href="javascript:void(0)" class="btn-save search_submit_btn">Generate</a>
			</div>
			
			<div class="form-new-holder pending_limits" style="display:none"></div>
		</form>
	<?php }else{?>
		<p> something went wrong..</p>
	<?php } ?>
</div>