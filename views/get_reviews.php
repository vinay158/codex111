
<?php $this->load->view('includes/header'); ?>
<?php  $this->load->view('includes/header/masthead');?>

<!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA_ClFBOg08eWAFemb7iM0uSNFplaqoIjM&libraries=places&callback=initMap"></script>

<div id="map_10000"></div>

<script type="text/javascript">

 // function initialize() {
    
  var map = new google.maps.Map(document.getElementById("map_10000"), {
    center: { lat: -33.866, lng: 151.196 },
    zoom: 15,
  });
  
   var request = {
    placeId: '<?php echo $reviews[0]->google_place_id; ?>' // example: ChIJN1t_tDeuEmsRUsoyG83frY4
  };

  var service = new google.maps.places.PlacesService(map); // map is your map object

  service.getDetails(request, function(place, status) {
	
    if (status == google.maps.places.PlacesServiceStatus.OK) {
      var reviews = place.reviews;
         $.each(reviews, function(i, review) {
             var author_name = review.author_name;
             var author_url = review.author_url;
             var language = review.language;
             var profile_photo_url = review.profile_photo_url;
             var rating = review.rating;
             var relative_time_description = review.relative_time_description;
             var text = review.text;
             var time = review.time;
            
            $.ajax({
					url: "reviews/ajax_save_google_reviews",
					type: "post",
					dataType: "json",
					data: {author_name:author_name,profile_photo_url:profile_photo_url,rating:rating,text:text,time:time,relative_time_description:relative_time_description,'action':'save_google_reviews'},
					success:function(data){
						
					}
				});
         });
    }
  });
  
 
 
//}

</script> -->

<?php $this->load->view('includes/footer'); ?>
