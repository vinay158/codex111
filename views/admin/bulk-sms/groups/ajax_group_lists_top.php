<?php 
	if(!empty($groups)){ 
		foreach($groups as $group){
?>
	
	<div class="dropdown-item"  href="javascript:void(0)">
		<div class="form-check">
		   <input class="form-check-input single_group_checkbox group_<?php echo $group->id; ?>" type="checkbox" id="group_<?php echo $group->id; ?>" value="<?php echo $group->id; ?>">
			<label class="form-check-label" for="exampleCheckbox1"> <?php echo $group->name; ?></label>
		</div>
	</div>
	
<?php } }  ?>