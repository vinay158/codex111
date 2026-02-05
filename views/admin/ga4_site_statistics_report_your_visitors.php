<?php $this->load->view("admin/include/header"); ?>
<link rel="stylesheet" href="<?=base_url();?>css/blue/style.css" type="text/css" media="print, projection, screen" />
<link href="<?=base_url();?>assets_admin/lib/lightslider/css/lightslider.min.css" rel="stylesheet">
<link href="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/css/responsive.dataTables.min.css" rel="stylesheet">
<script>
(function(w,d,s,g,js,fs){
  g=w.gapi||(w.gapi={});g.analytics={q:[],ready:function(f){this.q.push(f);}};
  js=d.createElement(s);fs=d.getElementsByTagName(s)[0];
  js.src='https://apis.google.com/js/platform.js';
  fs.parentNode.insertBefore(js,fs);js.onload=function(){g.load('analytics');};
}(window,document,'script'));

</script>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
 <div class="az-content-body-left  advanced_page custom_full_page site_statistics_report_page" >
	  <div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
            <div>
              <h2 class="az-dashboard-title">Site Statistics</h2>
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
	  <a class="view_night_watch_trackr mobile_view" href="<?php echo base_url().'admin/search_engine_rankings_report' ?>" >Click Here To View Search Engine Rankings Report</a>
	
	  <div class=" d-block az-content-heading tx-24 mg-b-10 mg-t-10 mg-b-lg-8">
			<div class="float-left col-sm-8">
				<div class="row">
			  <h2 class="az-content-title tx-24 mg-b-5 mg-t-10 mg-b-lg-8">Who are your visitors?</h2>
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
	  
	<div class="row row-sm mg-b-15 mg-sm-b-20">
		<div class="col-sm-12 col-xl-6 col-lg-6">
			<div class="cards redbtn">Where do your website users live?</div>
            <div class="card card-dashboard-twentyfive keyword-bar card-body">
				<!--<div id="chart-1-container" class="ht-200 ht-sm-300"></div>-->
				<div id="analytics_chart_1" class="ht-200 ht-sm-300"></div>
				<table id="table-1-container" class="table">
				   <thead>
					  <tr>
						 <th>Sr.No.</th>
						 <th class="wd-40p">Country</th>
						 <th class="wd-60p">Users</th>
					  </tr>
				   </thead>
				   <tbody>
				   </tbody>
				</table>
				
				<!--<div id="chart-2-container" class="ht-200 ht-sm-300"></div>-->
			</div>
		</div>
			
		<div class="col-sm-12 col-xl-6 col-lg-6">
		  <div class="cards redbtn" >Which languages do your visitors speak? </div>
            <div class="card card-dashboard-twentyfive keyword-bar card-body">
				<!--<div id="chart-3-container" class="ht-200 ht-sm-300"></div>-->
				<div id="analytics_chart_2" class="ht-200 ht-sm-300"></div>
				<table id="table-2-container" class="table">
				   <thead>
					  <tr>
						 <th>Sr.No.</th>
						 <th class="wd-40p">Language</th>
						 <th class="wd-40p">Users</th>
					  </tr>
				   </thead>
				   <tbody>
				   </tbody>
				</table>
			</div>
		</div>
		
			</div>		

<div class="row row-sm mg-b-15 mg-sm-b-20 ">
		<div class="col-sm-12 col-xl-6 col-lg-6">
			<div class="cards redbtn" >Which web browsers do your visitors use?</div>
            <div class="card card-dashboard-twentyfive keyword-bar card-body">
				<!--<div id="chart-5-container" class="ht-200 ht-sm-300"></div>-->
				<div id="analytics_chart_3" class="ht-200 ht-sm-300"></div>
				<table id="table-3-container" class="table">
				   <thead>
					  <tr>
						 <th>Sr.No.</th>
						 <th class="wd-40p">Browser</th>
						 <th class="wd-40p">Users</th>
					  </tr>
				   </thead>
				   <tbody>
				   </tbody>
				</table>
				
			</div>
		</div>
		<div class="col-sm-12 col-xl-6 col-lg-6">
			<div class="cards redbtn" >Which operating systems do your visitors use? </div>
            <div class="card card-dashboard-twentyfive keyword-bar card-body">
				<!--<div id="chart-7-container" class="ht-200 ht-sm-300"></div>-->
				<div id="analytics_chart_4" class="ht-200 ht-sm-300"></div>
				<table id="table-4-container" class="table">
				   <thead>
					  <tr>
						 <th>Sr.No.</th>
						 <th class="wd-40p">Operating System</th>
						 <th class="wd-40p">Users</th>
					  </tr>
				   </thead>
				   <tbody>
				   </tbody>
				</table>
					
			</div>
		</div>
			</div>				
		
		<div class="row row-sm mg-b-15 mg-sm-b-20 ">
		
		<div class="col-sm-12 col-xl-12 col-lg-12">
			<div class="cards redbtn" >Which mobile devices do your visitors use?	 </div>
            <div class="card card-dashboard-twentyfive keyword-bar card-body" style="display: inline-block;">
				<!--<div id="chart-11-container" class="ht-200 ht-sm-300"></div>-->
				<div class="col-sm-4 col-xl-4 col-lg-4 float-left"><div id="analytics_chart_6_category" class="ht-200 ht-sm-300" ></div></div>
				<div class="col-sm-4 col-xl-4 col-lg-4 float-left"><div id="analytics_chart_6_brand" class="ht-200 ht-sm-300" ></div></div>
				<div class="col-sm-4 col-xl-4 col-lg-4 float-left"><div id="analytics_chart_6_device" class="ht-200 ht-sm-300" ></div></div>
				<div class="col-sm-12 col-xl-12 col-lg-12 float-left">
				<table id="table-6-container" class="table">
				   <thead>
					  <tr>
						 <th>Sr.No.</th>
						 <th class="wd-30p">Device Category</th>
						 <th class="wd-30p">Device Brand</th>
						 <th class="wd-30p">Device Model</th>
						 <th class="wd-40p">Users</th>
					  </tr>
				   </thead>
				   <tbody>
				   </tbody>
				</table>
				</div>
			</div>
		</div>
			</div>	
			
	  <div class="row row-sm mg-b-15 mg-sm-b-20 ">
		<div class="col-sm-12 col-xl-6 col-lg-6">
			<div class="cards redbtn" >How much can your visitors see?
</div>
            <div class="card card-dashboard-twentyfive keyword-bar card-body">
				<!--<div id="chart-9-container" class="ht-200 ht-sm-300"></div>-->
				<div id="analytics_chart_5" class="ht-200 ht-sm-300"></div>
				<table id="table-5-container" class="table">
				   <thead>
					  <tr>
						 <th>Sr.No.</th>
						 <th class="wd-40p">Screen Resolution</th>
						 <th class="wd-40p">Users</th>
					  </tr>
				   </thead>
				   <tbody>
				   </tbody>
				</table>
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

<script src="<?=base_url();?>assets_admin/lib/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>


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
	$('.table').DataTable({
	 "ordering": true,
		responsive: true,
			language: {
			searchPlaceholder: 'Search...',
			sSearch: '',
			//lengthMenu: '_MENU_ items/page',
		}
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
 
  var graphData = {};
  var graphfilterData = [];
  var total_users = 0;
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
		  
		  total_users += parseInt(users);
		  //graphData.push([country,parseInt(users)]);
	  }
	  
 });
	
	var table; //outside your function scopes
	table = $('#table-1-container').DataTable();
	
	var i = 0;
	 $.each(graphData, function(index, value) {
		 
		var users = value;
		var user_persent = (parseInt(users) * 100 ) / parseInt(total_users);
		user_persent =  Number.parseFloat(user_persent).toFixed(1);
		users = '<span class="data_value">'+users + '</span><strong class="data_percent">'+user_persent+'%</strong>';
		table.row.add([(parseInt(i)+1), index,users]).draw( false );
		
		i++;
		
		graphfilterData.push([index,parseInt(value)]);
		
	 });

  
	var data = google.visualization.arrayToDataTable(graphfilterData);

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
  var total_users = 0;
  graphfilterData.push(['language','users']);
  $.each(result, function(key, records) {
	  
	  var language = records.dimensionValues[0].value;
	  var source = records.dimensionValues[1].value;
	  var users = records.metricValues[0].value;
	  
	  if(language != '(not set)' && language != 'c'){
		  if (graphData[language]) {
			graphData[language] += parseInt(users);
		  } else {
			graphData[language] =  parseInt(users);
		  }
		  
		  total_users += parseInt(users);
		  //graphData.push([language,parseInt(users)]);
	  }
	  
 });
	
	var table; //outside your function scopes
	table = $('#table-2-container').DataTable();
	
	var i = 0;
	 $.each(graphData, function(index, value) {
		 
		var users = value;
		var user_persent = (parseInt(users) * 100 ) / parseInt(total_users);
		user_persent =  Number.parseFloat(user_persent).toFixed(1);
		users = '<span class="data_value">'+users + '</span><strong class="data_percent">'+user_persent+'%</strong>';
		table.row.add([(parseInt(i)+1), index,users]).draw( false );
		
		i++;
		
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
        "name": "browser"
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
  var total_users = 0;
  graphfilterData.push(['browser','users']);
  $.each(result, function(key, records) {
	  
	  var browser = records.dimensionValues[0].value;
	  var source = records.dimensionValues[1].value;
	  var users = records.metricValues[0].value;
	  
	  if(browser != '(not set)'){
		  if (graphData[browser]) {
			graphData[browser] += parseInt(users);
		  } else {
			graphData[browser] =  parseInt(users);
		  }
		  
		  total_users += parseInt(users);
		  
	  }
	  
 });
	
	var table; //outside your function scopes
	table = $('#table-3-container').DataTable();
	
	var i = 0;
	 $.each(graphData, function(index, value) {
		 
		var users = value;
		var user_persent = (parseInt(users) * 100 ) / parseInt(total_users);
		user_persent =  Number.parseFloat(user_persent).toFixed(1);
		users = '<span class="data_value">'+users + '</span><strong class="data_percent">'+user_persent+'%</strong>';
		table.row.add([(parseInt(i)+1), index,users]).draw( false );
		
		i++;
		
		graphfilterData.push([index,parseInt(value)]);
		
	 });

  
	var data = google.visualization.arrayToDataTable(graphfilterData);

	var options = {title: ''};

	var chart = new google.visualization.PieChart(document.getElementById('analytics_chart_3'));

	chart.draw(data, options);
  
  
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
        "name": "totalUsers"
      }
    ],
	"dimensions": [
	  {
        "name": "operatingSystem"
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
  var total_users = 0;
  graphfilterData.push(['operatingSystem','users']);
  $.each(result, function(key, records) {
	  
	  var operatingSystem = records.dimensionValues[0].value;
	  var source = records.dimensionValues[1].value;
	  var users = records.metricValues[0].value;
	  
	  if(operatingSystem != '(not set)'){
		  if (graphData[operatingSystem]) {
			graphData[operatingSystem] += parseInt(users);
		  } else {
			graphData[operatingSystem] =  parseInt(users);
		  }
		  
		  total_users += parseInt(users);
		  
	  }
	  
 });
	
	var table; //outside your function scopes
	table = $('#table-4-container').DataTable();
	
	var i = 0;
	 $.each(graphData, function(index, value) {
		 
		var users = value;
		var user_persent = (parseInt(users) * 100 ) / parseInt(total_users);
		user_persent =  Number.parseFloat(user_persent).toFixed(1);
		users = '<span class="data_value">'+users + '</span><strong class="data_percent">'+user_persent+'%</strong>';
		table.row.add([(parseInt(i)+1), index,users]).draw( false );
		
		i++;
		
		graphfilterData.push([index,parseInt(value)]);
		
	 });

  
	var data = google.visualization.arrayToDataTable(graphfilterData);

	var options = {title: ''};

	var chart = new google.visualization.PieChart(document.getElementById('analytics_chart_4'));

	chart.draw(data, options);
  
  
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
        "name": "totalUsers"
      }
    ],
	"dimensions": [
	  {
        "name": "screenResolution"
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
  var total_users = 0;
  graphfilterData.push(['screenResolution','users']);
  $.each(result, function(key, records) {
	  
	  var screenResolution = records.dimensionValues[0].value;
	  var source = records.dimensionValues[1].value;
	  var users = records.metricValues[0].value;
	  
	  if(screenResolution != '(not set)'){
		  if (graphData[screenResolution]) {
			graphData[screenResolution] += parseInt(users);
		  } else {
			graphData[screenResolution] =  parseInt(users);
		  }
		  
		  total_users += parseInt(users);
		  
	  }
	  
 });
	
	var table; //outside your function scopes
	table = $('#table-5-container').DataTable();
	
	var i = 0;
	 $.each(graphData, function(index, value) {
		 
		var users = value;
		var user_persent = (parseInt(users) * 100 ) / parseInt(total_users);
		user_persent =  Number.parseFloat(user_persent).toFixed(1);
		users = '<span class="data_value">'+users + '</span><strong class="data_percent">'+user_persent+'%</strong>';
		table.row.add([(parseInt(i)+1), index,users]).draw( false );
		
		i++;
		
		graphfilterData.push([index,parseInt(value)]);
		
	 });

  
	var data = google.visualization.arrayToDataTable(graphfilterData);

	var options = {title: ''};

	var chart = new google.visualization.PieChart(document.getElementById('analytics_chart_5'));

	chart.draw(data, options);
  
  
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
        "name": "totalUsers"
      }
    ],
	"dimensions": [
	  {
        "name": "deviceCategory"
      },
	  {
        "name": "mobileDeviceBranding"
      },
	  {
        "name": "mobileDeviceModel"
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
  
  var mobileDeviceGraphData = {};
  var mobileDevicegraphfilterData = [];
	  mobileDevicegraphfilterData.push(['mobileDevice','users']);
   
  var deviceCategoryGraphData = {};
  var deviceCategorygraphfilterData = [];
	  deviceCategorygraphfilterData.push(['deviceCategory','users']);
   
  var mobileDeviceBrandingGraphData = {};
  var mobileDeviceBrandinggraphfilterData = [];
	  mobileDeviceBrandinggraphfilterData.push(['mobileDeviceBranding','users']);
 
  var total_users = 0;
  
  $.each(result, function(key, records) {
	  
	  var source = records.dimensionValues[3].value;
	  var users = records.metricValues[0].value;
	  
	  var mobileDeviceModel = records.dimensionValues[2].value;
	  var deviceCategory = records.dimensionValues[0].value;
	  var mobileDeviceBranding = records.dimensionValues[1].value;
	  if(mobileDeviceModel != '(not set)'){
		  if (mobileDeviceGraphData[mobileDeviceModel]) {
			mobileDeviceGraphData[mobileDeviceModel] += parseInt(users);
		  } else {
			mobileDeviceGraphData[mobileDeviceModel] =  parseInt(users);
		  }
		  
		  if (deviceCategoryGraphData[deviceCategory]) {
			deviceCategoryGraphData[deviceCategory] += parseInt(users);
		  } else {
			deviceCategoryGraphData[deviceCategory] =  parseInt(users);
		  }
		  
		  if (mobileDeviceBrandingGraphData[mobileDeviceBranding]) {
			mobileDeviceBrandingGraphData[mobileDeviceBranding] += parseInt(users);
		  } else {
			mobileDeviceBrandingGraphData[mobileDeviceBranding] =  parseInt(users);
		  }
		  
		  total_users += parseInt(users);
		  
	  }
	 
 });
 
 var table; //outside your function scopes
 table = $('#table-6-container').DataTable();
 
 var i = 0;
 $.each(result, function(key, records) {
	 var device_category = records.dimensionValues[0].value;
	 var device_brand = records.dimensionValues[1].value;
	 var device_model = records.dimensionValues[2].value;
	 var device_source = records.dimensionValues[3].value;
	 var device_users = records.metricValues[0].value;
	 
	 var user_persent = (parseInt(device_users) * 100 ) / parseInt(total_users);
		user_persent =  Number.parseFloat(user_persent).toFixed(1);
		device_users = '<span class="data_value">'+device_users + '</span><strong class="data_percent">'+user_persent+'%</strong>';
		table.row.add([(parseInt(i)+1), device_category, device_brand, device_model,device_users]).draw( false );
	i++;
 }); 
 
	/********** mobileDevice ************/
	 $.each(mobileDeviceGraphData, function(index, value) {
		 
		mobileDevicegraphfilterData.push([index,parseInt(value)]);
		
	 });
	 
	 var data = google.visualization.arrayToDataTable(mobileDevicegraphfilterData);

	var options = {title: 'Device Model'};

	var chart = new google.visualization.PieChart(document.getElementById('analytics_chart_6_device'));

	chart.draw(data, options);
	 
	/********** deviceCategory ************/ 
	  $.each(deviceCategoryGraphData, function(index, value) {
		 
		deviceCategorygraphfilterData.push([index,parseInt(value)]);
		
	 });
	 
	 var data = google.visualization.arrayToDataTable(deviceCategorygraphfilterData);

	var options = {title: 'Device Category'};

	var chart = new google.visualization.PieChart(document.getElementById('analytics_chart_6_category'));

	chart.draw(data, options);
	
	
	/********** mobileDeviceBranding ************/  
	  $.each(mobileDeviceBrandingGraphData, function(index, value) {
		 
		mobileDeviceBrandinggraphfilterData.push([index,parseInt(value)]);
		
	 });
	 
	 var data = google.visualization.arrayToDataTable(mobileDeviceBrandinggraphfilterData);

	var options = {title: 'Device Model'};

	var chart = new google.visualization.PieChart(document.getElementById('analytics_chart_6_brand'));

	chart.draw(data, options);
	 
	 
 
});


});
</script>