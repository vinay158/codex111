<!DOCTYPE html>
	
<html lang="en">


  <head>


<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
 <meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Meta -->

    <meta name="description" content="Website Dojo - SMS messenger">

    <meta name="author" content="ThemePixels">



   <title>Sms Messenger - <?php echo $sms_user_detail[0]->name; ?></title>
  

	<!-- azia CSS -->
 </head>
  
<?php 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
 $is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
 
 //$is_mobile_and_tablet = 1;
 //$is_tablet_device = 0;
?>

  <body class="az-body az-body-sidebar " id="twilio_sms_chat_page" style="<?php echo ($is_mobile_and_tablet == 1  || $is_tablet_device == 1) ? '' : 'color:#fff'; ?>">
 <div class="az-content-body-left  advanced_page custom_full_page twilio_sms_chat_page" >

       <div class="row row-sm">
		
          <div class="col-sm-12 col-xl-12"  >
			<div class="card pd-sm-20 chat-page">
				<div class="container">
	  
	  
        
    <div class="az-content az-content-app pd-b-0">
      <div class="container">
	  
	  
        <div class="az-content-body az-content-body-chat right_sidebar_box">
		 
			
			 <div id="" class="az-chat-body">
				
				<div class="content-inner "> 	
					<h3 class="username_heading"><?php echo $sms_user_detail[0]->name; ?></h3>
					<?php if(!empty($sms_user_detail)){ ?>
        
		<?php 
			if(!empty($messages)){
				
				
				$last_msg_date = '';
				foreach($messages as $msg){
					
				$msg_date = date('Y-m-d', strtotime($msg->created));
					
				if($last_msg_date != $msg_date){ 
				
					$last_msg_date = $msg_date;
					
					$date_time_ago  = $this->query_model->getTimeAgo($msg_date, 'day_format');
			?>
            <label class="az-chat-time"><span><?php echo $date_time_ago; ?> <?php echo ($date_time_ago != "Today" && $date_time_ago != "Yesterday") ? '( '.date('l, M d, Y ',strtotime($msg_date)).' )' : ''; ?></span></label>
			<?php } ?>
            
			
			
			 <div class="media no-page-break twilio_single_msg msg_<?php echo $msg->chat_message_sid; ?> <?php echo ($msg->sender_by == "admin") ? ' flex-row-reverse' : ''; ?>">
                <div class="az-img-user online  <?php echo (isset($user_image) && !empty($user_image)) ? "user_img_exist" : ''; ?>">
				
				</div>
                <div class="media-body">
					<?php 
						$user_name = !empty($sms_user_detail[0]->name) ? explode(' ',$sms_user_detail[0]->name) : '';
						$user_first_name = (isset($user_name[0]) && !empty($user_name[0])) ? $user_name[0] : '';
					?>
					<div class="chat_user_name"><p><?php echo ($msg->sender_by == "admin") ? 'From: Admin' : 'From User: '.ucfirst($user_first_name); ?></p></div>
                  <div class="az-msg-wrapper">
				  
                    <?php //$this->query_model->getDescReplace($msg->message); ?>
					<?php $formData = array('name'=>$sms_user_detail[0]->name,'phone'=> $sms_user_detail[0]->phone,'location'=>'','last_name'=>'','email'=>'','program'=>'','message'=>'');
						$formData['twilio_msg_user_id'] = $sms_user_detail[0]->id;
					$message = nl2br($msg->message);
					//$message = preg_replace('/\b(https?|ftp|file):\/\/[-A-Z0-9+&@#\/%?=~_|$!:,.;]*[A-Z0-9+&@#\/%=~_|$]/i', '', $message);  

						echo  $this->query_model->replaceAutoResponderVaribles($message, $formData, ''); ?>
                  </div><!-- az-msg-wrapper -->
                  <div><span><?php echo date('h:i a', strtotime($msg->created)); ?></span>  
				  <?php /*if($msg->template_msg_status == "hold"){ ?><span class="msg_on_hold">Message On Hold</span> <?php } */ ?>
				  </div>
                </div><!-- media-body -->
              </div><!-- media -->
			
		<?php } } ?>
			<div id="newchat_added"></div>
           <!-- </div>
          </div> --->
        <?php } ?> 
		
		
	

				 </div>
			 </div>
			 
			
        </div><!-- az-content-body -->
      </div>
    </div><!-- az-content -->
</div>
				
			</div>
			
      	
			
     </div><!-- az-content-body -->
    
    </div><!-- az-content -->
</div>
	</body>
	
</html>	 

<style type="text/css">

	@media print {

	/* Hide the title and URL in the header */
	@page {
		margin: 0;
		/* Remove default margins */
	}

	/* Hide the title and URL */
	head {
		display: none;
	}

	
}

	
	
	
body {
	font-family: "Roboto", sans-serif;
	color:#000 !important;
	margin: 0;
    padding: 0;
}

.no-page-break {
  page-break-inside: avoid;
}
.az-chat-body {
	position: relative;
	padding-bottom: 50px;
}

@media (min-width: 992px) {
	.az-chat-body {
		padding-bottom: 0;
		height: calc(100% - 105px);
		overflow: hidden;
	}
}

.az-chat-body .content-inner {
	padding: 20px;
}

.az-chat-body .media+.media {
	margin-top: 20px;
}

.az-chat-body .media.flex-row-reverse .media-body {
	margin-left: 0;
	margin-right: 20px;
	align-items: flex-end;
}

@media (min-width: 576px) {
	.az-chat-body .media.flex-row-reverse .media-body {
		margin-left: 55px;
	}
}

.az-chat-body .media.flex-row-reverse .az-msg-wrapper {
	/*background-color: #ee2f36;
	color: #fff;*/
	border: 1px solid #000;
	background:none;
	color:#000;
}

.az-chat-body .media-body {
	margin-left: 20px;
	display: flex;
	flex-direction: column;
	align-items: flex-start;
}

@media (min-width: 576px) {
	.az-chat-body .media-body {
		margin-right: 55px;
	}
}

.az-chat-body .media-body>div:last-child {
	font-size: 11px;
	color: #000;
	font-weight: bold;
	display: flex;
	align-items: center;
}

.az-chat-time {
	display: block;
	position: relative;
	text-align: center;
	margin: 20px 0;
}

.az-chat-time:first-of-type {
	margin-top: 0;
}

.az-chat-time span {
	font-size: 10px;
	font-weight: bold;
	text-transform: uppercase;
	letter-spacing: 1px;
}

.az-msg-wrapper {
	padding: 10px 15px;
	/*background-color: #cdd4e0;*/
	font-size: 14px;
	margin-bottom: 5px;
	border-radius: 2px;
	display: inline-block;
	border: 1px solid #000;
	background:none;
}

.az-chat-footer {
	flex-shrink: 0;
	display: flex;
	align-items: center;
	height: 50px;
	padding: 0 20px;
	border-top: 1px solid #cdd4e0;
	background-color: #fff;
	position: fixed;
	bottom: 0;
	left: 0;
	right: 0;
}

.chat_user_name p {
	/*text-decoration: underline;*/
	margin-bottom: 3px;
	font-weight: bold;
}

.username_heading{text-align: center;text-decoration: underline;text-transform: capitalize;}


<?php if($is_mobile_and_tablet == 1  || $is_tablet_device == 1){ ?>
body{font-size:10px !important}
.az-msg-wrapper {font-size: 10px !important;}
<?php } ?>

</style>

<script src="https://code.jquery.com/jquery-2.2.4.min.js" type="text/javascript"></script>

<?php 

if($is_mobile_and_tablet == 1  || $is_tablet_device == 1){ ?>
<button id="download-pdf">Save as PDF</button>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.1/html2pdf.bundle.min.js"></script>
 <script>
	$(document).ready(function() {
		
		var div = document.getElementById('twilio_sms_chat_page');
            if (div) {
                div.parentNode.removeChild(div);
            }
  				/*
               * Make CSV downloadable
               */
              var downloadLink = document.createElement("a");
              var fileData = ['\ufeff'+document.body];

              var blobObject = new Blob(fileData,{
                 type: "text/pdf;charset=utf-8;"
               });

              var url = URL.createObjectURL(blobObject);
              downloadLink.href = url;
              downloadLink.download = "Materials-Delivery.pdf";
			  
		$("#download-pdf").on("click", function() {
		
		// Select the HTML element you want to convert to PDF
		//const element = document.getElementById('twilio_sms_chat_page'); // You can change this to any specific element
		/*const element = document.body; // You can change this to any specific element

		// Define the options for PDF generation
		const options = {
		  margin: 0,
		  filename: 'your_document.pdf',
		  image: { type: 'jpeg', quality: 0.90 },
		  html2canvas: { scale: 2 },
		  jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
		  pagebreak: { mode: 'avoid-all', avoid: '.no-page-break' } // Add this option
		};

		// Generate the PDF and trigger the download
		html2pdf().from(element).set(options).save();
		
		setTimeout(function(){
		//	window.close();
		}, 5000); // Delay for 2 seconds before attempting to close
		*/
		
		
			  
	  });
	});
	</script>
<?php }else{ ?>

	<script>
	$(document).ready(function(){ 
		window.print();
		setTimeout(function(){
			//window.close();
		}, 5000); // Delay for 2 seconds before attempting to close
	});
	</script>
<?php } ?>
<script>

/*$(document).ready(function(){ 
	<?php if($is_mobile_and_tablet == 1  || $is_tablet_device == 1){ ?>
		setTimeout(function(){
			window.print();
		}, 1000); // Delay for 1 second before attempting to print

		setTimeout(function(){
			window.close();
		}, 2000); // Delay for 2 seconds before attempting to close
	<?php }else{ ?>
		window.print();
		window.close();
	<?php } ?>
});*/
</script>
		
		
	
