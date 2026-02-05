
<?php $this->load->view('includes/header'); ?>
<?php  $this->load->view('includes/header/masthead'); ?>
<section class="review-banner">
	<div class="container">
		<div class="banner-box">
			<div class="banner-txt">
				<h2><?php echo isset($reviews[0]->header_text) ? $reviews[0]->header_text : ''; ?></h2>
				<div class="read_review">
					<a href="#" class="yellow">read REVIEWs</a>
					<a href="#" class="red">LEAVE A REVIEW</a>
				</div>
			</div>
			<div class="review-box">
			<?php if(!empty($google_reviews)){ ?>	
				<a href="https://search.google.com/local/writereview?placeid=<?= $google_reviews; ?>" target="_blank"><img src="images/gl-review.png"></a>
			<?php } ?>
			
			<?php if(!empty($facebook_reviews)){ ?>
				<a href="<?= $facebook_reviews; ?>/reviews/" target="_blank"><img src="images/fb-review.png"></a>
			<?php } ?>
			</div>
		</div> 
		<div class="img"><img src="images/review-bn3i.png"></div>
	</div>
	  <img src="images/divider-triangle.webp" class="divider">
</section>

<section class="review-list">
			<div class="container">
				<?php if($multi_location[0]->field_value == 1){ ?>
					<?php if(!empty($allSocialLocations)){ ?>
						<div class="row">
							<div class="col-md-12 text-center">
								<div class="col-md-offset-4 col-md-4  col-xs-12 social_review_location_box">
								<select class=" form-control social_review_location"  >
									<?php foreach($allSocialLocations as $location){ ?>
										<option value="<?php echo $location->slug; ?>" <?php echo ($selected_location_slug == $location->slug) ? 'selected=selected' : ''; ?>><?php echo $location->name; ?></option>
									<?php } ?>
								</select>
								</div>
							</div>
						</div>
					<?php } ?>
				<?php } ?>
			<?php 
			if(!empty($front_embed_code)){
				echo $front_embed_code;
			}
		?>
		
		
			</div>
		</section>

<style>
/* Review page*/
 .review-banner {
     background: #427dc3;
     width: 100%;
     position: relative;
     padding-top: 40px;
     overflow: hidden;
     padding-bottom: 72px;
}
 .review-banner .banner-box {
width: 44%;
    float: left;
    text-align: center;
    margin-top: 63px;
}
 .review-banner .banner-box .banner-txt {
     margin-bottom: 44px;
}
 .review-banner .banner-box .banner-txt h2 {
     color: #fff;
     font-size: 48px;
     font-weight: bolder;
     line-height: 50px;
     margin-bottom: 17px;
}
 .review-banner .banner-box .read_review {display: none;}
 .review-banner .banner-box .read_review a {
     color: #fff;
     text-transform: uppercase;
     text-decoration: none;
     padding: 1px 8px 30px;
     font-size: 19px;
     font-style: italic;
     width: 139px;
     margin: 0 8px;
     display: inline-block;
}
 .review-banner .banner-box .read_review a.yellow {
     background: url(../images/yellow-bubble.png) no-repeat;
}
 .review-banner .banner-box .read_review a.red {
     background: url(../images/red-bubble.png) no-repeat ;
}
 .review-banner .review-box {
}
 .review-banner .review-box a:nth-child(1) {
    margin-right: 22px;
}
 .review-banner .img img{
}
.review-banner .divider{
     width: 100%;
     position: absolute;
     left: 0;
     bottom: 0;
}
.review-banner .img {
    float: right;
    width: 50%;
}
 .review-list .container {
     max-width: 980px;
}
 .review-list {
     display: flex;
     /*padding: 120px 0 80px 0;*/
	 padding: 60px;
     float: left;
     width: 100%;
	 
}
 .review-list ul {
     list-style: none;
     margin: 0;
     width: 48%;
     padding: 0;
     margin-right: 4%;
     float: left;
}
 .review-list ul li {
    position:relative;
    font-size: 16px;
    margin-bottom: 72px;
}
 .review-list ul:nth-child(2) {
     margin-right: 0%;
}
 .review-list ul li .avtar {
     width: 59px;
     height: 59px;
     position: absolute;
     background: #a8c5e8;
     right: 20px;
     top: -39px;
     border-radius: 50%;
     padding: 7px 15px;
     font-weight: 600;
     color: #fff;
     text-align: center;
     font-size: 24px;
}
 .review-list ul li .contentbox {
     background: #fafafa;
     border: 1px solid #e7e7e7;
     border-radius: 7px;
     padding: 20px;
     margin-left: 18px;
}
 .review-list ul li .contentbox:before {
     content:'';
     background: url(../images/blue-arrow.png) no-repeat center bottom;
     width: 19px;
     height: 107px;
     position: absolute;
     left: 0;
     top: -37px;
}
 .review-list ul li .contentbox .title {
     position: absolute;
     top: -37px;
     background: #2e5596;
     color: #fff;
     height: 55px;
     left: 17px;
     padding: 8px 35px 9px 20px;
     min-width: 185px;
     border-radius: 0px 20px 20px 0px;
     line-height: 17px;
}
 .review-list ul li .contentbox .title strong {
     display: block;
     font-size: 16px;
}
 .review-list ul li .contentbox .title span {
     font-size: 14px;
}
 .review-list ul li .contentbox .box2 {
     display: flex;
     margin-top: 13px;
     margin-bottom: 15px;
}
 .review-list ul li .contentbox .social {
}
 .review-list ul li .contentbox .social {
     width: 25px;
     margin-top: 3px;
     margin-right: 5px;
     height: 20px;
}
 .review-list ul li .contentbox .time {
}
 .review-list ul li .contentbox .star {
}
 .review-list ul li .contentbox .star i {
     color: #db1b27;
     font-size: 15px;
     margin-right: 4px;
}
 .review-list ul li .contentbox p {
     margin-bottom: 0;
}
 .review-list ul.gl-box li .contentbox:before {
     background: url(../images/red-arrow.png) no-repeat center bottom;
}
 .review-list ul.fb-box li .contentbox .social {
     background: url(../images/fb-con.png) no-repeat center center;
     background-size: contain !important;
}
 .review-list ul.gl-box li .contentbox .social {
     background: url(../images/gl-con.png) no-repeat center center;
     background-size: contain;
}
 .review-list ul.fb-box li .contentbox .star i {
     color: #5d95f9;
}
 .review-list ul.gl-box li .contentbox .title {
     background: #ea4335;
}
 .review-list ul.gl-bo0x li .contentbox .star i {
     color: #d95140;
}
@media screen and (min-width: 1500px) {
	.review-banner .container {
		max-width: 1100px;
	}
}

@media screen and (max-width: 1500px) {
	.review-banner .container {
		max-width: 980px;
	}
	.review-banner .banner-box .banner-txt h2 {
		font-size: 37px;
		line-height: 35px;
	}
	.review-banner .img {
		width: 50%;
		margin-top: 48px;
	}
	.review-banner .img img {
		max-width: 100%;
	}
}

@media screen and (max-width: 1100px) {
	.review-banner .container {
		/*max-width: 90%;*/
		float: left;
		/*margin-left: 5%;*/
	}
	.review-banner .banner-box .banner-txt {
		padding: 20px 20px;
	}
	.review-banner .banner-box .banner-txt h2 {
		font-size: 37px;
		line-height: 35px;
	}
	.review-box img {
		width: 34%;
	}
	.review-banner .img { 
		    width: 50%;
    margin-top: 48px;
	}
	.review-banner .img img {
		max-width: 100%;
	}
	.review-list .container {
		max-width: 90%;
	}
}
@media screen and (max-width: 990px) {
	.review-banner .banner-box {
		width: 100%;
		float: left;
		text-align: center;
	}
	.review-box img {
		width: auto;
		min-width: 23%; 
	}
	.review-banner .img {
		display:none;
	}
	.review-list ul {
		width: 100%;
		margin-right: 0%;
	}
	.review-banner .banner-box .banner-txt h2 {
		font-size: 30px;
		line-height: 30px;
	}
} 
@media screen and (max-width: 400px) {
	.review-banner .review-box a {
		margin-right: 0 !important;
		margin-top: 17px;
		float: left;
		width: 100%;
	}
}

</style>

<script>
	$(document).ready(function(){
		$('body').on('change','.social_review_location',function(){
			var redirect_path = $(this).val();
			
			window.location.href = '<?php echo base_url(); ?>social-reviews/'+redirect_path;
		})
	})
</script>
<?php $this->load->view('includes/footer'); ?>
