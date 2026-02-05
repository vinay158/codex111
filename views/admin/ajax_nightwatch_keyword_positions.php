	
<div class="d-md-flex">
	<div class="col-md-6 col-lg-5" style="position:relative;"><canvas id="chartPie"></canvas></div>
	<div class="col-md-6 col-lg-7 mg-lg-l-0 mg-t-20 mg-md-t-0">
	<?php 
	if(!empty($nightwatch_keyword_ranking) && $nightwatch_total_keywords > 0){
		$position_text_arr = array(
									array('bg_color'=>'#58a6e1','position_text'=>'1-3'),
									array('bg_color'=>'#b2daf8','position_text'=>'4-10'),
									array('bg_color'=>'#6777cd','position_text'=>'11+')
								);
		foreach($nightwatch_keyword_ranking as $key => $rakings){ 
		
			$ranking_avg = !empty($rakings) ? (count($rakings) * 100) / $nightwatch_total_keywords : 0;
	?>
	<div class="az-traffic-detail-item">
	  <div>
		<span>Positions <?php echo isset($position_text_arr[$key]) ? $position_text_arr[$key]['position_text'] : ''; ?></span>
		<span><?php echo !empty($rakings) ? count($rakings) : 0; ?> <span>(<?php echo round($ranking_avg); ?>%)</span></span>
	  </div>
	  <div class="progress">
		<div class="progress-bar " style="width:<?php echo round($ranking_avg); ?>%; background:<?php echo isset($position_text_arr[$key]) ? $position_text_arr[$key]['bg_color'] : ''; ?>;" role="progressbar" aria-valuenow="<?php echo $ranking_avg; ?>" aria-valuemin="0" aria-valuemax="100" ></div>
	  </div>
	</div>
	<?php } }else{ ?>
	
    <div><p>No record found...</p></div>	
	<?php } ?>

  </div>
</div>  
<script>


      $(function(){

        'use strict'

var nightwatchRankingPercents = [];
var nightwatchRankingLabels = [];
var nightwatchRankingColors = [];
<?php 

	if(!empty($nightwatch_keyword_ranking) && $nightwatch_total_keywords > 0){ 
	
		foreach($nightwatch_keyword_ranking as $key => $rakings){
			
			$ranking_avg = !empty($rakings) ? (count($rakings) * 100) / $nightwatch_total_keywords : 0;
?>
nightwatchRankingPercents.push('<?php echo round($ranking_avg); ?>');
nightwatchRankingLabels.push('<?php echo isset($position_text_arr[$key]) ? $position_text_arr[$key]['position_text'] : ''; ?>');
nightwatchRankingColors.push('<?php echo isset($position_text_arr[$key]) ? $position_text_arr[$key]['bg_color'] : ''; ?>');
<?php }	 ?>
var datapie = {
    labels: nightwatchRankingLabels,
    datasets: [{
      data: nightwatchRankingPercents,
      backgroundColor: nightwatchRankingColors
    }]
  };
  var optionpie = {
    maintainAspectRatio: false,
    responsive: true,
    legend: {
      display: false,
    },
    animation: {
      animateScale: true,
      animateRotate: true
    }
  };
  
 
 var ctx6 = document.getElementById('chartPie');
  var myPieChart6 = new Chart(ctx6, {
    type: 'doughnut',
    data: datapie,
    options: optionpie
  });

   <?php } ?>
});
    </script>
