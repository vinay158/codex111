<?php if(!empty($total_connected_records['total_records'])){ ?>
	<?php if(!empty($total_connected_records['total_contacts'])){ ?>
		<p class="text"><?php echo $total_connected_records['total_contacts']; ?> Contacts Added</p>
	<?php } ?>

	<?php if(!empty($total_connected_records['total_groups'])){ ?>
		<?php 
			$connected_groups = array();
			if(!empty($total_connected_records['connected_groups'])){
				foreach($total_connected_records['connected_groups'] as $group){
					$connected_groups[$group->id] = $group->name;
				}
			}
			
		?>
		<p class="text campaign_total_groups"><?php echo $total_connected_records['total_groups']; ?> Groups Added (<?php echo !empty($connected_groups) ? implode(', ',$connected_groups) : ''; ?>)</p>
	<?php } ?>

<?php }else{ ?>
	<p class="icon"><i class="fa fa-plus" aria-hidden="true"></i></p>
	<p class="text">Add Contacts</p>
<?php } ?>