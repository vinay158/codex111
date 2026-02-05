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
			  <h2 class="az-content-title tx-24 mg-b-5 mg-t-10 mg-b-lg-8">How do visitors find your website?</h2>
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
	  
		  
		<div class="row row-sm mg-b-15 mg-sm-b-20 ">
		<div class="col-sm-12 col-xl-12 col-lg-12">
			<div class="cards redbtn">These sources send visitors to the website</div>
            <div class="card card-dashboard-twentyfive keyword-bar card-body">
			<table id="chart-1-container" class="table">
              <thead>
                  <tr>
                      <th class="wd-10p" >S No.</th>
                      <th class="wd-30p" >Source</th>
                      <th class="wd-15p">Referred users</th>
                      <th class="wd-15p">Page views</th>
                      <th class="wd-15p">Total user engagement duration in sec.</th>
                      <!--<th class="wd-10p">Goals</th>-->
                      <th class="wd-30p">Conversion rate</th>
                  </tr>
              </thead>
              <tbody>
				
			   </tbody>
            </table>
			
			<!--	<div class="chartjs-wrapper-demo" style="
    height: 550px;
"><canvas id="chartStacked2" ></canvas></div> -->
			</div>
		</div>
			</div>

	
		<div class="row row-sm mg-b-15 mg-sm-b-20 ">
			<div class="col-sm-12 col-xl-12 col-lg-12">
				<div class="cards redbtn" >Search engines that send users to your site</div>
				<div class="card card-dashboard-twentyfive keyword-bar backlinks-link card-body">
				<!--<div id="morrisLine1" class="morris-wrapper-demo"></div>-->
				
				<table id="chart-2-container" class="table ">
				<thead>
				<tr>
				<th class="wd-5p">S No.</th>
				<th class="wd-10p">Search engine <span data-container="body" data-popover-color="head-primary" data-placement="top" title="Search engine" data-content="The name of the search engine that sends users to your website."><i class="fa fa-question-circle"></i></span></th>
				<th class="wd-10p">Users <span data-container="body" data-popover-color="head-primary" data-placement="top" title="Users " data-content="The number of users that the search engine sends to your website.The number of users is different from the number of sessions. Users can create multiple sessions.The number of users shows the unique users."><i class="fa fa-question-circle"></i></span></th>
				<th class="wd-10p">Pages per session <span data-container="body" data-popover-color="head-primary" data-placement="top" title="Number of pages" data-content="The number of pages that users from that search engine visit on your website."><i class="fa fa-question-circle"></i></span></th>
				<!--<th  class="wd-10p">Goals <span data-container="body" data-popover-color="head-primary" data-placement="top" title="Goals" data-content="The number of goals that users from that search engine complete on your website."><i class="fa fa-question-circle"></i></span></th>-->
				<th class="wd-10p">Conversion rate <span data-container="body" data-popover-color="head-primary" data-placement="top" title="Conversion rate" data-content="The percentage of users who complete a goal on your website."><i class="fa fa-question-circle"></i></span></th>
				</tr>
				</thead>

				<tbody>
				
				</tbody></table></div>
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
<!--<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=base_url();?>assets_admin/lib/datatables.net-responsive-dt/js/responsive.dataTables.min.js"></script>--->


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
				language: {
				searchPlaceholder: 'Search...',
				sSearch: '',
			}
        });
		<?php } ?>
		
	$('[data-toggle="popover"]').popover();

        $('[data-popover-color="head-primary"]').popover({
			trigger: 'hover',
          template: '<div class="popover popover-head-primary" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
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
      },
	  {
        "name": "screenPageViews"
      },
	  {
        "name": "userEngagementDuration" //avg time on page
      },
	  {
        "name": "userConversionRate"
      }
    ],
	"dimensions": [
	  {
        "name": "sessionMedium"
      },
      {
        "name": "sessionDefaultChannelGroup"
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
	"orderBys": [
    {
      "metric": {
        "metricName": "totalUsers"
      },
	  "desc": true
	  
    }
  ],
  "metricAggregations":["TOTAL"],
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
 
	var total_users = response.totals[0].metricValues[0].value;
	
	var table; //outside your function scopes
	table = $('#chart-1-container').DataTable();
	
	var i = 0;
	 $.each(result, function(index, records) {
		if(records.dimensionValues[0].value != '(not set)'){
		    if(records.dimensionValues[1].value != "Unassigned"){
		         var source = records.dimensionValues[2].value+'<br/>'+records.dimensionValues[0].value+' -- '+records.dimensionValues[1].value;
		    }else{
		        var source = records.dimensionValues[2].value+'<br/>'+records.dimensionValues[0].value;
		    }
			
			var users = records.metricValues[0].value;
			var page_views = records.metricValues[1].value;
			var userEngagementDuration = Number.parseFloat(records.metricValues[2].value).toFixed(2);
			var userConversionRate = Number.parseFloat(records.metricValues[3].value).toFixed(2)+'%';
			
			
			var user_persent = (parseFloat(users) * 100 ) / parseFloat(total_users);
			user_persent =  Number.parseFloat(user_persent).toFixed(1);
			var bg_code = '#DD4B39';
			if(user_persent > 0 && user_persent <= 20 ){
				bg_code = '#DD4B39';
			}else if(user_persent > 20 && user_persent <= 40 ){
				bg_code = '#00C0EF';
			}else if(user_persent > 40 && user_persent <= 60 ){
				bg_code = '#00A65A';
			}else if(user_persent > 60 && user_persent <= 80 ){
				bg_code = '#F39C12';
			}else if(user_persent > 80 && user_persent <= 100 ){
				bg_code = '#0073B7';
			}
			
			users = '<div class="number">'+users +'</div><div class="progress"><div class="progress-bar progress-bar-striped " role="progressbar" style="background-color:'+bg_code+'; width:'+user_persent+'%" aria-valuenow="'+user_persent+'" aria-valuemin="0" aria-valuemax="999"></div></div>';
			
			table.row.add([(parseInt(i)+1),source,users,page_views,userEngagementDuration,userConversionRate ]).draw( false );
			
			i++;
		}
	 });

  
  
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
      },
	  {
        "name": "screenPageViewsPerSession"
      },
	  {
        "name": "userConversionRate"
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
	"orderBys": [
    {
      "metric": {
        "metricName": "totalUsers"
      },
	  "desc": true
	  
    }
  ],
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
 
	//var total_users = response.totals[0].metricValues[0].value;
	
	var total_users = 0;
	
	$.each(result, function(index, records) {
		var source = records.dimensionValues[0].value;
		
			if(source =="google" || source =="bing"  || source =="yahoo"  || source =="yandex"  || source =="duckduckgo"  || source =="baidu" || source =="ask.com"  || source =="search.aol.com"  || source =="aol.com" ){
				var users = records.metricValues[0].value;
				
				
				total_users += parseInt(users);
			} 
	  });
	
	var table; //outside your function scopes
	table = $('#chart-2-container').DataTable();
	
	var i = 0;
	 $.each(result, function(index, records) {
		if(records.dimensionValues[0].value != '(not set)'){
			var source = records.dimensionValues[0].value;
			if(source =="google" || source =="bing"  || source =="yahoo"  || source =="yandex"  || source =="duckduckgo"  || source =="baidu" || source =="ask.com"  || source =="search.aol.com"  || source =="aol.com" ){
    			var users = records.metricValues[0].value;
    			var screenPageViewsPerSession = Number.parseFloat(records.metricValues[1].value).toFixed(2);
    			var userConversionRate = Number.parseFloat(records.metricValues[2].value).toFixed(2)+'%';
    			
    			var user_persent = (parseFloat(users) * 100 ) / parseFloat(total_users);
    			user_persent =  Number.parseFloat(user_persent).toFixed(1);
    			var bg_code = '#DD4B39';
    			if(user_persent > 0 && user_persent <= 20 ){
    				bg_code = '#DD4B39';
    			}else if(user_persent > 20 && user_persent <= 40 ){
    				bg_code = '#00C0EF';
    			}else if(user_persent > 40 && user_persent <= 60 ){
    				bg_code = '#00A65A';
    			}else if(user_persent > 60 && user_persent <= 80 ){
    				bg_code = '#F39C12';
    			}else if(user_persent > 80 && user_persent <= 100 ){
    				bg_code = '#0073B7';
    			}
    			
    			users = '<div class="number">'+users +'</div><div class="progress"><div class="progress-bar progress-bar-striped " role="progressbar" style="background-color:'+bg_code+'; width:'+user_persent+'%" aria-valuenow="'+user_persent+'" aria-valuemin="0" aria-valuemax="999"></div></div>';
    			
    			table.row.add([(parseInt(i)+1),source,users,screenPageViewsPerSession,userConversionRate]).draw( false );
    			i++;
			}
		}
	 });

  
  
});


		
});	


</script>
