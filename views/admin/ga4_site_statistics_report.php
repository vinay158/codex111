<?php $this->load->view("admin/include/header"); ?>
<link href="<?=base_url();?>assets_admin/lib/lightslider/css/lightslider.min.css" rel="stylesheet">

<script>
(function(w,d,s,g,js,fs){
  g=w.gapi||(w.gapi={});g.analytics={q:[],ready:function(f){this.q.push(f);}};
  js=d.createElement(s);fs=d.getElementsByTagName(s)[0];
  js.src='https://apis.google.com/js/platform.js';
  fs.parentNode.insertBefore(js,fs);js.onload=function(){g.load('analytics');};
}(window,document,'script'));

</script>
<?php 
	$is_single_box = 0;
	$date_1 = !empty($dateRanges['start_date']) ? $dateRanges['start_date'] : '';
	$date_2 = date('Y-m-d', strtotime(' - 5 month'));
	
	if(strtotime($date_1) < strtotime($date_2)){
		$is_single_box = 1;
	}
?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
 <div class="az-content-body-left  advanced_page custom_full_page site_statistics_report_page" >
	  <div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
            <div>
              <h2 class="az-dashboard-title">Site Statistics <?php //echo $is_single_box; ?></h2>
            </div>      
          </div>
      </div><!-- az-content-header -->
	  
	  
       <div class="row row-sm">
          <div class="col-sm-12 col-xl-12"  >
			<div class="card pd-sm-20 ">
				<div class="az-dashboard-nav">
				<nav class="nav">   
					<?php echo $this->query_model->getSiteStatisticsNavMenu($report_type,$sort); ?>
					
				</nav>
				<a class="view_night_watch_trackr" href="<?php echo base_url().'admin/search_engine_rankings_report' ?>" >Click Here To View Search Engine Rankings Report</a>
          </div>
		  
		  <a class="view_night_watch_trackr mobile_view" href="<?php echo base_url().'admin/search_engine_rankings_report' ?>">Click Here To View Search Engine Rankings Report</a>
	
	
	  <div class=" d-block az-content-heading tx-24 mg-b-10 mg-t-10 mg-b-lg-8">
			<div class="float-left col-sm-8">
				<div class="row">
			  <h2 class="az-content-title tx-24 mg-b-5 mg-t-10 mg-b-lg-8">How many people visit the website?</h2>
          <p class="mg-b-0">The Ranking Monitor can check the position of your website in <span class="graph_total_countries">0</span> countries and <span class="graph_total_languages">0</span> languages.</p>
			</div></div>
			<div class="dropdown float-right date_filter_box">
			
				<button class="btn dropdown-toggle btn-outline-indigo" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				  <?php echo date('d M Y', strtotime($dateRanges['start_date'])).' to '.date('d M Y', strtotime($dateRanges['end_date'])) ?>
				</button>
				
				<div class="dropdown-menu filter_date_dropdown  tx-13" aria-labelledby="dropdownMenuButton">
				<?php foreach($dateRanges['sorting_list'] as $key => $val){ ?>
				  <a class="dropdown-item <?php echo ($sort == $key) ? 'active' : ''; ?>" href="<?php echo base_url().'admin/site_statistics/report?sort='.$key; ?><?php echo isset($_GET['type']) ? '&type='.$_GET['type'] : ''; ?>"><?php echo $val; ?></a>
				<?php } ?>
				</div>
			</div>
		</div>
	  
	  
	   <div class="row row-sm mg-b-15 mg-sm-b-20 mg-sm-t-20 numberrow">
          <div class="col-md-4 col-lg-4 col-xl-4 col-xl-4">

            <div class="card card-dashboard-twentytwo">
              <div class="media">
                <div class="media-body">
                  <h6 class="graph_total_website_visitor">--</h6>
                  <span>Website Visitors</span>
                </div>
              </div>
              

            </div><!-- card -->

          </div><!-- col -->

          <div class="col-md-4 col-lg-4 col-xl-4 mg-t-20 mg-md-t-0 ">

            <div class="card card-dashboard-twentytwo">

              <div class="media">


                <div class="media-body">

                  <h6 class="total_unique_leads"><?php echo (isset($website_leads['total_unique_leads']) && !empty($website_leads['total_unique_leads'])) ? $website_leads['total_unique_leads'] : '--'; ?></h6>

                  <span >Website Leads</span>
                </div>

              </div>

              
 
            </div><!-- card -->

          </div><!-- col-3 -->                                               

          <div class="col-md-4 col-lg-4 col-xl-4  mg-t-20 mg-md-t-0">

            <div class="card card-dashboard-twentytwo">

              <div class="media">


                <div class="media-body">

                  <h6 class="graph_conversion_rate">--</h6>
                  <span>Conversion Rate</span>
                </div>

              </div>

             

            </div><!-- card -->

          </div><!-- col -->
		<!--  <div class="col-md-3 col-lg-3 col-xl-3  mg-t-20 mg-md-t-0">

            <div class="card card-dashboard-twentytwo">

              <div class="media">


                <div class="media-body">

                  <h6 class="graph_conversion_rate">0</h6>
                  <span>Conversion Rate</span>
                </div>

              </div>

             

            </div>

          </div> -->
          
        </div><!-- row -->
		
		<div class="row row-sm mg-b-15 mg-sm-b-20 cricle_graph">
		 <div class="col-sm-6 col-xl-6 col-lg-6">
			<div class="cards redbtn"><!-- <i class="typcn typcn-phone"></i> -->Traffic sources </div>
            <div class="card card-dashboard-twentyfive keyword-bar card-body">
				<!--<div id="chart-1-container" class="ht-200 ht-sm-300"></div>-->
				<div id="analytics_chart_1" class="ht-200 ht-sm-300"></div>
			</div>
		</div>
		<div class="col-sm-6 col-xl-6 col-lg-6">
			<div class="cards redbtn"><!-- <i class="typcn typcn-phone"></i> -->Countries </div>
            <div class="card card-dashboard-twentyfive keyword-bar card-body">
				<!--<div id="chart-2-container" class="ht-200 ht-sm-300"></div>-->
				<div id="analytics_chart_2" class="ht-200 ht-sm-300"></div>
			</div>
		</div>
	  
	  
			</div>	
	<div class="row row-sm mg-b-15 mg-sm-b-20 ">
			<div  class="<?php echo ($is_single_box == 0) ? "col-sm-6 col-xl-6 col-lg-6" : 'col-sm-12 col-xl-12 col-lg-12'; ?>">
				<div class="cards redbtn"><!-- <i class="typcn typcn-phone"></i> --><span class="graph_total_users">0</span> users (<span class="graph_per_day_total_users">0</span>/day) </div>
				<div class="card card-dashboard-twentyfive keyword-bar card-body">
					<!--<div id="chart-8-container" class="ht-200 ht-sm-300"></div>-->
					<div id="analytics_chart_3" class="ht-200 ht-sm-300"></div>
				</div>
			</div>
			<div  class="<?php echo ($is_single_box == 0) ? "col-sm-6 col-xl-6 col-lg-6" : 'col-sm-12 col-xl-12 col-lg-12'; ?>">
				<div class="cards redbtn"><!-- <i class="typcn typcn-phone"></i> --> <span class="graph_new_users">0</span> new users (<span class="graph_per_day_users">0</span>/day) </div>
				<div class="card card-dashboard-twentyfive keyword-bar card-body">
					<!--<div id="chart-6-container" class="ht-200 ht-sm-300"></div>-->
					<div id="analytics_chart_4" class="ht-200 ht-sm-300"></div>
					
				</div>
			</div>
			
			
			</div>
	<div class="row row-sm mg-b-15 mg-sm-b-20 ">
			 <div class="<?php echo ($is_single_box == 0) ? "col-sm-6 col-xl-6 col-lg-6" : 'col-sm-12 col-xl-12 col-lg-12'; ?>">
				<div class="cards redbtn"><!-- <i class="typcn typcn-phone"></i> --> <span class="graph_site_session">0</span> sessions (<span class="graph_site_per_day_session">0</span>/day) </div>
				<div class="card card-dashboard-twentyfive keyword-bar card-body">
					<!--<div id="chart-3-container" class="ht-200 ht-sm-300"></div>-->
					<div id="analytics_chart_5" class="ht-200 ht-sm-300"></div>
				</div>
			</div>
			<div  class="<?php echo ($is_single_box == 0) ? "col-sm-6 col-xl-6 col-lg-6" : 'col-sm-12 col-xl-12 col-lg-12'; ?>">
				<div class="cards redbtn"><!-- <i class="typcn typcn-phone"></i> --> Pages per session (<span class="graph_pages_per_session">0</span>) </div>
				<div class="card card-dashboard-twentyfive keyword-bar card-body">
					<!--<div id="chart-4-container" class="ht-200 ht-sm-300"></div>-->
					<div id="analytics_chart_6" class="ht-200 ht-sm-300"></div>
				</div>
			</div>
		  
		  
				</div>	
	<div class="row row-sm mg-b-15 mg-sm-b-20 ">
			<!-- <div  class="<?php echo ($is_single_box == 0) ? "col-sm-6 col-xl-6 col-lg-6" : 'col-sm-12 col-xl-12 col-lg-12'; ?>">
				<div class="cards redbtn"> Average time on site (<span class="graph_avg_time_on_site">0</span>s) </div>
				<div class="card card-dashboard-twentyfive keyword-bar card-body">
					<div id="chart-5-container" class="ht-200 ht-sm-300"></div>
				</div>
			</div>-->
			
			<div  class="<?php echo ($is_single_box == 0) ? "col-sm-6 col-xl-6 col-lg-6" : 'col-sm-12 col-xl-12 col-lg-12'; ?>">
				<div class="cards redbtn"> Avg. Session Duration (<span class="graph_avg_session_duration">0</span>s) </div>
				<div class="card card-dashboard-twentyfive keyword-bar card-body">
					<!--<div id="chart-11-container" class="ht-200 ht-sm-300"></div>-->
					<div id="analytics_chart_7" class="ht-200 ht-sm-300"></div>
				</div>
			</div>
			<div  class="<?php echo ($is_single_box == 0) ? "col-sm-6 col-xl-6 col-lg-6" : 'col-sm-12 col-xl-12 col-lg-12'; ?>">
				<div class="cards redbtn"><!-- <i class="typcn typcn-phone"></i> --> Bounce rate (<span class="graph_bounce_rate">0</span>%)  </div>
				<div class="card card-dashboard-twentyfive keyword-bar card-body">
					<!--<div id="chart-7-container" class="ht-200 ht-sm-300"></div>-->
					<div id="analytics_chart_8" class="ht-200 ht-sm-300"></div>
				</div>
			</div>
			</div>	
	
			
		<div class="row row-sm mg-b-15 mg-sm-b-20 ">
			<div  class="<?php echo ($is_single_box == 0) ? "col-sm-6 col-xl-6 col-lg-6" : 'col-sm-12 col-xl-12 col-lg-12'; ?>">
				<div class="cards redbtn"><!-- <i class="typcn typcn-phone"></i> -->Total user engagement duration (<span class="graph_avg_time_on_page">0 sec</span>) </div>
				<div class="card card-dashboard-twentyfive keyword-bar card-body">
					<!--<div id="chart-9-container" class="ht-200 ht-sm-300"></div>-->
					<div id="analytics_chart_9" class="ht-200 ht-sm-300"></div>
				</div>
			</div>
			
			
			
			</div>
		  
	  
	 
					
			</div>
      	
			
     </div><!-- az-content-body -->
    
    </div><!-- az-content -->
</div>


<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>

<script src="<?=base_url();?>assets_admin/lib/morris.js/morris.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/raphael/raphael.min.js"></script>

<script src="<?=base_url();?>assets_admin/lib/jquery.flot/jquery.flot.js"></script>
<script src="<?=base_url();?>assets_admin/lib/jquery.flot/jquery.flot.pie.js"></script><!-- 
<script src="<?=base_url();?>assets_admin/lib/bootstrap/js/bootstrap.bundle.min.js"></script> -->


<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">
<script src="<?=base_url();?>assets_admin/lib/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
<!--<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>-->

<!--<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.9/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/1.0.7/css/responsive.dataTables.min.css">
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.9/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/responsive/1.0.7/js/dataTables.responsive.min.js"></script>--->

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedcolumns/4.0.0/css/fixedColumns.dataTables.min.css">
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/fixedcolumns/4.0.0/js/dataTables.fixedColumns.min.js"></script>


<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
  google.charts.load('current', {'packages':['corechart']});
</script>
<?php 
	$property_id = $graph_view_id;
	$source_field = ($_SERVER['HTTP_HOST'] == "localhost") ? 'sessionSource' : 'source';
	$source_field = 'sessionSource';
?>

<script>


$(document).ready(function() {
	
	<?php 
		$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice();
		if($is_mobile_and_tablet == 1){
	?>
	$('.table').DataTable({
		 "ordering": true,
			responsive: true,
			scrollX:true,
			/*columnDefs: [
            { width: '100px', targets: 0 },
            { width: '200px', targets: 1 },
            { width: '100px', targets: 2 },
        ],*/
			
        fixedColumns: true,
				language: {
				searchPlaceholder: 'Search...',
				sSearch: '',
			}
        });
		<?php } ?>
		
});



/****** analytics_chart_1 *********/

var chart_1_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "totalUsers"
      }
    ],
	"dimensions": [
      {
        "name": "<?php echo $source_field; ?>"
      }
    ],
	"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)",""],
					"caseSensitive":true
					}
				}
			}
		},
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};

$.ajax(chart_1_settings).done(function (response) {
	
  var result = response.rows;
  
  var graphData = [];
  graphData.push(['source','users']);
  $.each(result, function(key, records) {
	  
	  var source = records.dimensionValues[0].value;
	  var users = records.metricValues[0].value;
	  
	  graphData.push([source,parseInt(users)]);
	  
 });
  
  
	var data = google.visualization.arrayToDataTable(graphData);

	var options = {title: ''};

	var chart = new google.visualization.PieChart(document.getElementById('analytics_chart_1'));

	chart.draw(data, options);
  
});



/****** analytics_chart_2 *********/

var chart_2_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "totalUsers"
      }
    ],
	"dimensions": [
      {
        "name": "country"
      },
	  {
        "name": "<?php echo $source_field; ?>"
      }
    ],
	"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)",""],
					"caseSensitive":true
					}
				}
			}
		},
	"metricAggregations":["TOTAL"],
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};
$.ajax(chart_2_settings).done(function (response) {

  var result = response.rows;
  
  var graphData = {};
  var graphfilterData = [];
  var recordData = [];
  graphfilterData.push(['country','users']);
  $.each(result, function(key, records) {
	  
	  var country = records.dimensionValues[0].value;
	  var source = records.dimensionValues[1].value;
	  var users = records.metricValues[0].value;
	  
	  if(country != '(not set)'){
		  if (graphData[country]) {
			graphData[country] += parseInt(users);
		  } else {
			graphData[country] =  parseInt(users);
		  }
		  //graphData.push([country,parseInt(users)]);
	  }
	  
 });
 

	 $.each(graphData, function(index, value) {
		graphfilterData.push([index,parseInt(value)]);
	 });


  
	var data = google.visualization.arrayToDataTable(graphfilterData);

	var options = {title: ''};

	var chart = new google.visualization.PieChart(document.getElementById('analytics_chart_2'));

	chart.draw(data, options);
  
});





/****** analytics_chart_3 *********/

var chart_3_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "totalUsers"
      }
    ],
	"dimensions": [
      {
        "name": "date"
      },
	  {
        "name": "<?php echo $source_field; ?>"
      }
    ],
	"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)",""],
					"caseSensitive":true
					}
				}
			}
		},
	"metricAggregations":["TOTAL"],
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};

$.ajax(chart_3_settings).done(function (response) {
	
  var result = response.rows;
  
  var graphData = {};
  var graphfilterData = [];
  $.each(result, function(key, records) {
	 
	  var date = records.dimensionValues[0].value;
	  date = date.match(new RegExp('.{1,4}', 'g')).join("-");
	  date = date.match(new RegExp('.{1,7}', 'g')).join("-");
	  var source = records.dimensionValues[1].value;
	  
	  var users = records.metricValues[0].value;
	  
	   //graphData.push({period: date, new_user: parseInt(users)});
	  if (graphData[date]) {
		graphData[date] += parseInt(users);
	  } else {
		graphData[date] =  parseInt(users);
	  }
	  
 });
 
 $.each(graphData, function(index, value) {
	graphfilterData.push({period: index, new_user: parseInt(value)});
 });
 

 var total_users = response.totals[0].metricValues[0].value;
 $('.graph_total_users').html(total_users);
 var bitween_days = '<?php echo $bitween_days ?>';
// console.log(total_users+'===>'+bitween_days);
 var per_day_data = parseFloat(total_users) / bitween_days;
per_day_data = Number.parseFloat(per_day_data).toFixed(2);
$('.graph_per_day_total_users').html(per_day_data);


 Morris.Line({
	  element: 'analytics_chart_3',
	  data: graphfilterData,
	  lineColors: ['#007bff'],
	  xkey: 'period',
	  ykeys: ['new_user'],
	  labels: ['Users'],
	  xLabels: "<?php echo ($is_single_box == 0) ? 'day' : 'month'; ?>",
	  xLabelAngle: 45,
	  resize: true
	});
  
});





/****** analytics_chart_4 *********/

var chart_4_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "newUsers"
      }
    ],
	"dimensions": [
      {
        "name": "date"
      },
	  {
        "name": "<?php echo $source_field; ?>"
      }
    ],
	"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)",""],
					"caseSensitive":true
					}
				}
			}
		},
	"metricAggregations":["TOTAL"],
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};

$.ajax(chart_4_settings).done(function (response) {
	
  var result = response.rows;
  
  var graphData = {};
  var graphfilterData = [];
  $.each(result, function(key, records) {
	  
	  var date = records.dimensionValues[0].value;
	  date = date.match(new RegExp('.{1,4}', 'g')).join("-");
	  date = date.match(new RegExp('.{1,7}', 'g')).join("-");
	  var source = records.dimensionValues[1].value;
	  
	  var users = records.metricValues[0].value;
	  
	   //graphData.push({period: date, new_user: parseInt(users)});
	   
	   if (graphData[date]) {
		graphData[date] += parseInt(users);
	  } else {
		graphData[date] =  parseInt(users);
	  }
	  
 });
 
 $.each(graphData, function(index, value) {
	graphfilterData.push({period: index, new_user: parseInt(value)});
 });
 
 var total_new_users = response.totals[0].metricValues[0].value;
$('.graph_new_users').html(total_new_users);
var bitween_days = '<?php echo $bitween_days ?>';
var per_day_data = parseFloat(total_new_users) / bitween_days;
per_day_data = Number.parseFloat(per_day_data).toFixed(2);
$('.graph_per_day_users').html(per_day_data);


 Morris.Line({
	  element: 'analytics_chart_4',
	  data: graphfilterData,
	  lineColors: ['#007bff'],
	  xkey: 'period',
	  ykeys: ['new_user'],
	  labels: ['Users'],
	  xLabels: "<?php echo ($is_single_box == 0) ? 'day' : 'month'; ?>",
	  xLabelAngle: 45,
	  resize: true
	});
  
});





/****** analytics_chart_5 *********/

var chart_5_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "sessions"
      }
    ],
	"dimensions": [
      {
        "name": "date"
      },
	  {
        "name": "<?php echo $source_field; ?>"
      }
    ],
	"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)",""],
					"caseSensitive":true
					}
				}
			}
		},
	"metricAggregations":["TOTAL"],
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};

$.ajax(chart_5_settings).done(function (response) {
	
  var result = response.rows;
  
  var graphData = {};
  var graphfilterData = [];
  $.each(result, function(key, records) {
	  
	  var date = records.dimensionValues[0].value;
	  date = date.match(new RegExp('.{1,4}', 'g')).join("-");
	  date = date.match(new RegExp('.{1,7}', 'g')).join("-");
	  var source = records.dimensionValues[1].value;
	  
	  var sessions = records.metricValues[0].value;
	  
	   //graphData.push({period: date, sessions: parseInt(sessions)});
	   if (graphData[date]) {
		graphData[date] += parseInt(sessions);
	  } else {
		graphData[date] =  parseInt(sessions);
	  }
	  
 });
  
  $.each(graphData, function(index, value) {
	graphfilterData.push({period: index, sessions: parseInt(value)});
 });
 

 
 var total_sessions = response.totals[0].metricValues[0].value;
$('.graph_site_session').html(total_sessions);
var bitween_days = '<?php echo $bitween_days ?>';
var per_day_data = parseFloat(total_sessions) / bitween_days;
per_day_data = Number.parseFloat(per_day_data).toFixed(2);
$('.graph_site_per_day_session').html(per_day_data);


 Morris.Line({
	  element: 'analytics_chart_5',
	  data: graphfilterData,
	  lineColors: ['#007bff'],
	  xkey: 'period',
	  ykeys: ['sessions'],
	  labels: ['Users'],
	  xLabels: "<?php echo ($is_single_box == 0) ? 'day' : 'month'; ?>",
	  xLabelAngle: 45,
	  resize: true
	});
  
});




/****** analytics_chart_6 *********/

var chart_6_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "sessions"
      },
	  {
        "name": "screenPageViews"
      }
    ],
	"dimensions": [
      {
        "name": "date"
      },
	  {
        "name": "<?php echo $source_field; ?>"
      }
    ],
	"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)",""],
					"caseSensitive":true
					}
				}
			}
		},
	"metricAggregations":["TOTAL"],
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};



$.ajax(chart_6_settings).done(function (response) {
	
  var result = response.rows;
  
  var graphData = {};
  var graphfilterData = [];
  $.each(result, function(key, records) {
	  
	  var date = records.dimensionValues[0].value;
	  date = date.match(new RegExp('.{1,4}', 'g')).join("-");
	  date = date.match(new RegExp('.{1,7}', 'g')).join("-");
	  var source = records.dimensionValues[1].value;
	  
	var sessions = records.metricValues[0].value;
	var pageviews = records.metricValues[1].value;
	
		var pageviews_per_session = 0;
		if(pageviews != 0 && sessions != 0){
			pageviews_per_session = parseFloat(pageviews) / parseFloat(sessions) ;
			pageviews_per_session = Number(pageviews_per_session).toFixed(2)
		}
	  
	   //graphData.push({period: date, sessions: parseInt(sessions)});
	   if (graphData[date]) {
		graphData[date] += parseInt(sessions);
	  } else {
		graphData[date] =  parseInt(sessions);
	  }
	  
 });
  
  $.each(graphData, function(index, value) {
	graphfilterData.push({period: index, sessions: parseInt(value)});
 });
 


var total_sessions = response.totals[0].metricValues[0].value;
var total_pageviews = response.totals[0].metricValues[1].value;
var total_pageviews_per_session = parseFloat(total_pageviews) / parseFloat(total_sessions) ;
total_pageviews_per_session = Number(total_pageviews_per_session).toFixed(2);

$('.graph_pages_per_session').html(total_pageviews_per_session);

 Morris.Line({
	  element: 'analytics_chart_6',
	  data: graphfilterData,
	  lineColors: ['#007bff'],
	  xkey: 'period',
	  ykeys: ['sessions'],
	  labels: ['Pages per session'],
	  xLabels: "<?php echo ($is_single_box == 0) ? 'day' : 'month'; ?>",
	  xLabelAngle: 45,
	  resize: true
	});
  
});






/****** analytics_chart_7 *********/

var chart_7_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "averageSessionDuration"
      }
    ],
	"dimensions": [
      {
        "name": "date"
      }
      /*,
	  {
        "name": "<?php echo $source_field; ?>"
      }*/
    ],
	/*"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)"],
					"caseSensitive":true
					}
				}
			}
		},*/
	"metricAggregations":["TOTAL"],
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};



$.ajax(chart_7_settings).done(function (response) {
	
  var result = response.rows;
  
  var graphData = {};
  var graphfilterData = [];
  $.each(result, function(key, records) {
	  
	  var date = records.dimensionValues[0].value;
	  date = date.match(new RegExp('.{1,4}', 'g')).join("-");
	  date = date.match(new RegExp('.{1,7}', 'g')).join("-");
	  //var source = records.dimensionValues[1].value;
	  
	var averageSessionDuration =  Number(records.metricValues[0].value).toFixed(2);
	
	   if (graphData[date]) {
		graphData[date] += parseFloat(averageSessionDuration);
	  } else {
		graphData[date] =  parseFloat(averageSessionDuration);
	  }
	  
 });
  
  $.each(graphData, function(index, value) {
	graphfilterData.push({period: index, sessions: parseFloat(value)});
 });
 


var total_users = response.totals[0].metricValues[0].value;
total_users = Number(total_users).toFixed(2);
$('.graph_avg_session_duration').html(total_users);


 Morris.Line({
	  element: 'analytics_chart_7',
	  data: graphfilterData,
	  lineColors: ['#007bff'],
	  xkey: 'period',
	  ykeys: ['sessions'],
	  labels: ['Avg. Session Duration'],
	  xLabels: "<?php echo ($is_single_box == 0) ? 'day' : 'month'; ?>",
	  xLabelAngle: 45,
	  resize: true
	});
  
});




/****** analytics_chart_8 *********/

var chart_8_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "bounceRate"
      }
    ],
	"dimensions": [
      {
        "name": "date"
      }/*,
	  {
        "name": "<?php echo $source_field; ?>"
      }*/
    ],
	/*"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)"],
					"caseSensitive":true
					}
				}
			}
		},*/
	"metricAggregations":["TOTAL"],
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};



$.ajax(chart_8_settings).done(function (response) {
	
  var result = response.rows;
  
  var graphData = {};
  var graphfilterData = [];
  $.each(result, function(key, records) {
	  
	  var date = records.dimensionValues[0].value;
	  date = date.match(new RegExp('.{1,4}', 'g')).join("-");
	  date = date.match(new RegExp('.{1,7}', 'g')).join("-");
	 // var source = records.dimensionValues[1].value;
	  
	var bounceRate =  Number(records.metricValues[0].value).toFixed(2);
	
	   if (graphData[date]) {
		graphData[date] += parseFloat(bounceRate);
	  } else {
		graphData[date] =  parseFloat(bounceRate);
	  }
	  
 });
  
  
  $.each(graphData, function(index, value) {
	graphfilterData.push({period: index, sessions: Number(parseFloat(value)  * 100).toFixed(2)});
 });
 


var total_bounceRate = response.totals[0].metricValues[0].value;
total_bounceRate = Number.parseFloat(total_bounceRate).toFixed(2);
$('.graph_bounce_rate').html( Number(parseFloat(total_bounceRate * 100).toFixed(2)));


 Morris.Line({
	  element: 'analytics_chart_8',
	  data: graphfilterData,
	  lineColors: ['#007bff'],
	  xkey: 'period',
	  ykeys: ['sessions'],
	  labels: ['Bounce Rate'],
	  xLabels: "<?php echo ($is_single_box == 0) ? 'day' : 'month'; ?>",
	  xLabelAngle: 45,
	  resize: true
	});
  
});




/****** analytics_chart_9 *********/

var chart_9_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "userEngagementDuration"
      }
    ],
	"dimensions": [
      {
        "name": "date"
      },
	  {
        "name": "<?php echo $source_field; ?>"
      }
    ],
	"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)",""],
					"caseSensitive":true
					}
				}
			}
		},
	"metricAggregations":["TOTAL"],
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};



$.ajax(chart_9_settings).done(function (response) {
	
  var result = response.rows;
  
  var graphData = {};
  var graphfilterData = [];
  $.each(result, function(key, records) {
	  
	  var date = records.dimensionValues[0].value;
	  date = date.match(new RegExp('.{1,4}', 'g')).join("-");
	  date = date.match(new RegExp('.{1,7}', 'g')).join("-");
	  var source = records.dimensionValues[1].value;
	  var userEngagementDuration = records.metricValues[0].value;
	  
	  if (graphData[date]) {
		graphData[date] += parseFloat(userEngagementDuration);
	  } else {
		graphData[date] =  parseFloat(userEngagementDuration);
	  }
	  
 });
  
  $.each(graphData, function(index, value) {
	graphfilterData.push({period: index, avg_time_on_page: parseFloat(value)});
 });
 

var total_engagedSessions = Number(response.totals[0].metricValues[0].value).toFixed(2);
var user_engged_time = toHoursAndMinutes(total_engagedSessions);
var user_engged_time_text = user_engged_time.h + 'h ' + user_engged_time.m + 'm ' + user_engged_time.s + 's';

$('.graph_avg_time_on_page').html(user_engged_time_text);


 Morris.Line({
	  element: 'analytics_chart_9',
	  data: graphfilterData,
	  lineColors: ['#007bff'],
	  xkey: 'period',
	  ykeys: ['avg_time_on_page'],
	  labels: ['User engagement duration in sec.'],
	  xLabels: "<?php echo ($is_single_box == 0) ? 'day' : 'month'; ?>",
	  xLabelAngle: 45,
	  resize: true
	});
  
});

/****** analytics_chart_11 *********/

var chart_11_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "totalUsers"
      }
    ],
	"dimensions": [
      {
        "name": "date"
      },
	  {
        "name": "<?php echo $source_field; ?>"
      }
    ],
	"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)",""],
					"caseSensitive":true
					}
				}
			}
		},
	"metricAggregations":["TOTAL"],
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};

$.ajax(chart_11_settings).done(function (response) {

	 var total_users = response.totals[0].metricValues[0].value;
	 $('.graph_total_website_visitor').html(total_users);
	 
	 var total_unique_leads = $('.total_unique_leads').html();
	if(total_unique_leads == "--"){
		$('.graph_conversion_rate').html(total_unique_leads);
	}else{
		var graph_conversion_rate = (parseInt(total_unique_leads) * 100) / parseFloat(total_users);
		graph_conversion_rate = Number.parseFloat(graph_conversion_rate).toFixed(1);
		$('.graph_conversion_rate').html(graph_conversion_rate+'%');
	}


  
});



/****** analytics_chart_12 *********/

var chart_11_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "totalUsers"
      }
    ],
	"dimensions": [
      {
        "name": "country"
      },
	  {
        "name": "<?php echo $source_field; ?>"
      }
    ],
	"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)",""],
					"caseSensitive":true
					}
				}
			}
		},
	"metricAggregations":["TOTAL"],
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};

$.ajax(chart_11_settings).done(function (response) {

	 var result = response.rows;
	
	  var graphData = {};
	  var graphfilterData = [];
	  $.each(result, function(key, records) {
		  
		  var country = records.dimensionValues[0].value;
		  var source = records.dimensionValues[1].value;
		  var users = records.metricValues[0].value;
		  
		  if(country != '(not set)'){
			  if (graphData[country]) {
				graphData[country] += parseInt(users);
			  } else {
				graphData[country] =  parseInt(users);
			  }
			 
		  }
		  
	 });
	 
	// console.log(graphData);
	$('.graph_total_countries').html(Object.keys(graphData).length);
	
  
});


/****** analytics_chart_13 *********/

var chart_11_settings = {
  "url": "https://content-analyticsdata.googleapis.com/v1beta/properties/<?php echo $property_id; ?>:runReport?alt=json",
  "method": "POST",
  "timeout": 0,
  "headers": {
    "Authorization": "Bearer <?php echo $access_token; ?>",
    "Content-Type": "application/json"
  },
  "data": JSON.stringify({
    "metrics": [
      {
        "name": "totalUsers"
      }
    ],
	"dimensions": [
      {
        "name": "language"
      },
	  {
        "name": "<?php echo $source_field; ?>"
      }
    ],
	"dimensionFilter":{
		"notExpression": {
			"filter":{
				"fieldName":"<?php echo $source_field; ?>",
				"inListFilter":
					{
					"values":["(direct)","(not set)",""],
					"caseSensitive":true
					}
				}
			}
		},
	"metricAggregations":["TOTAL"],
    "dateRanges": [
      {
        "startDate": "<?php echo $dateRanges['start_date'] ?>",
        "endDate": "<?php echo $dateRanges['end_date'] ?>"
      }
    ]
  }),
};

$.ajax(chart_11_settings).done(function (response) {

	 var result = response.rows;
	
	  var graphData = {};
	  var graphfilterData = [];
	  $.each(result, function(key, records) {
		  
		  var language = records.dimensionValues[0].value;
		  var source = records.dimensionValues[1].value;
		  var users = records.metricValues[0].value;
		  
		  if(language != '(not set)'){
			  if (graphData[language]) {
				graphData[language] += parseInt(users);
			  } else {
				graphData[language] =  parseInt(users);
			  }
			 
		  }
		  
	 });
	 
	$('.graph_total_languages').html(Object.keys(graphData).length);
  
});


function toHoursAndMinutes(totalSeconds) {
  const totalMinutes = Math.floor(totalSeconds / 60);

  const seconds = totalSeconds % 60;
  const hours = Math.floor(totalMinutes / 60);
  const minutes = totalMinutes % 60;

  return { h: hours, m: minutes, s: seconds };
}

function graph_filer_data_records(graphData){
	let result_data = {};

	$.each(graphData, function(index, value) {
	  let country = value[0];
	  let count = value[1];
	  if (result_data[country]) {
		result_data[country] += count;
	  } else {
		result_data[country] = count;
	  }
	});

	let output = [];
	$.each(result_data, function(key, value) {
	  output.push([key, value]);
	});

	 output.sort(function(a, b) {
	  return b[1] - a[1];
	});
}
</script>

