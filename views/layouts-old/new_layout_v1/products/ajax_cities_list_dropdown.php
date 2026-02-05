<?php if($res == 1 && !empty($cities_list)){ ?>
		<label><?php echo $this->query_model->getStaticTextTranslation('city'); ?></label>
			<select class="form-control " id="cities" name="city" >
				<option value="">- <?php echo $this->query_model->getStaticTextTranslation('select'); ?> <?php echo $this->query_model->getStaticTextTranslation('city'); ?>-</option>
				<?php foreach($cities_list as $city){ ?>
					<option value="<?php echo $city->name; ?>"><?php echo $city->name; ?></option>
				<?php } ?>
			</select>
<?php } ?>