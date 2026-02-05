<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There area two reserved routes:
|
|	$route['default_controller'] = 'site';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/


$route['default_controller'] = "site";
//$route['admin'] = "admin/dashboard";

/**** updating admin slug 20 dec 20201 ***/
//$route['admin/elastic-email'] = "admin/elastic_email";
$route['admin/social-reviews'] = "admin/reviews";
$route['admin/social-reviews/(:any)'] = "admin/reviews";
$route['admin/stop-lead-flows'] = "admin/stop_lead_flows";
$route['social-reviews'] = "reviews";
$route['social-reviews/(:any)'] = "reviews";
$route['admin/marketing-tutorials'] = "admin/marketing_tutorials";
$route['admin/video-tutorials'] = "admin/video_tutorials";
$route['admin/video-tutorials/(:any)'] = "admin/video_tutorials/album_detail";
$route['admin/marketing-resources'] = "admin/marketing_resources";
$route['admin/marketing-resources/(:any)'] = "admin/marketing_resources/album_detail";
$route['admin/appointment-calendar/index'] = "admin/appointment_calendar";
$route['admin/appointment-calendar/embed-appointment-scheduler'] = "admin/appointment_calendar/embed_appointment_scheduler"; 
$route['admin/appointment-calendar/flows'] = "admin/appointment_calendar/flows"; //new 04 feb 2022
$route['admin/appointment-calendar/ajax-request'] = "admin/appointment_calendar/ajax_request"; //new 04 feb 2022
$route['calendar/(:any)/cancel/(:any)'] = "calendar/cancel";
$route['calendar/(:any)/reschedule/(:any)'] = "calendar/reschedule";
$route['calendar/(:any)'] = "calendar/index";

$route['appointment/ajax-request'] = "appointment/ajax_request";
$route['appointment/(:any)/cancel/(:any)'] = "appointment/cancel";
$route['appointment/(:any)/reschedule/(:any)'] = "appointment/reschedule";
$route['appointment/(:any)'] = "appointment/index";
$route['payment-thankyou'] = "payment/gocardless_thankyou";
$route['upsell-payment-thankyou'] = "trial_upsells_payment/gocardless_thankyou";
$route['dojocart-payment-thankyou'] = "dojocartpayment/gocardless_thankyou";
$route['g0c5bv0l8if'] = "webhook/gocardless";

$route['admin/visual-leads-manager'] = "admin/kanban_leads";
$route['admin/dojo-sms-messenger'] = "admin/twilio_sms_messenger";
$route['admin/dojo-sms-messenger/print-message/(:any)'] = "admin/twilio_sms_messenger/print_pdf_twilio_user_msgs";
$route['admin/dojo-sms-messenger/(:any)'] = "admin/twilio_sms_messenger";

$route['admin/terms-of-use'] = "admin/page/view_static_pages";
$route['admin/privacy-policy'] = "admin/page/view_static_pages";
$route['admin/dojo-AI'] = "admin/dojo_AI/index";

$webhook_encrypt_value = md5('d0jwebH0k'.$_SERVER['HTTP_HOST']);
$route['webhook/'.$webhook_encrypt_value] = "webhook/saveWhook";

$twilio_webhook_encrypt_value = md5('t0wilioH0k'.$_SERVER['HTTP_HOST']);
$route['twilio-webhook/'.$twilio_webhook_encrypt_value] = "webhook/save_twilio_conversations";


$route['admin/bulk-emails'] = "admin/bulk_emails";
$route['admin/bulk-emails/add'] = "admin/bulk_emails/add_template";
$route['admin/bulk-emails/edit/(:any)'] = "admin/bulk_emails/edit_template";

$route['admin/campaigns'] = "admin/bulk_emails/campaigns_list";
$route['admin/campaigns/add'] = "admin/bulk_emails/add_campaign";
$route['admin/campaigns/edit/(:any)'] = "admin/bulk_emails/edit_campaign";
$route['admin/campaigns/view/(:any)'] = "admin/bulk_emails/view_campaign";
$route['admin/campaigns/index'] = "admin/bulk_emails/campaigns_list";
$route['admin/campaigns/index/(:any)'] = "admin/bulk_emails/campaigns_list";
$route['admin/blacklist-ips'] = "admin/blacklist_ips/index";
$route['admin/api-status'] = "admin/apis_manager/apis_status";
$route['admin/photo-gallery'] = "admin/photo_gallery/index";
$route['gallery'] = "site/user_photo_gallery";

$route['admin/popup-builder'] = "admin/popup_builder/index";

/*** product routing ***/
$route['admin/product-categories'] = "admin/product_categories/index";
$route['admin/product-categories/add'] = "admin/product_categories/add";
$route['admin/product-categories/edit/(:any)'] = "admin/product_categories/edit";

$route['admin/product-coupons'] = "admin/product_coupons/index";
$route['admin/product-coupons/add'] = "admin/product_coupons/add_coupon";
$route['admin/product-coupons/edit/(:any)'] = "admin/product_coupons/edit_coupon";

/*$route['admin/products'] = "admin/products/index";
$route['admin/products/add'] = "admin/products/add";
$route['admin/products/edit/(:any)'] = "admin/products/edit";*/

$route['admin/product-attributes'] = "admin/product_attributes/index";
$route['admin/orders'] = "admin/products/orders_list";
$route['admin/view-order/(:any)'] = "admin/products/view_order_detail";

$route['admin/product-order-templates'] = "admin/product_order_templates/index";
$route['admin/product-order-templates/add-email-template'] = "admin/product_order_templates/add_email_template";
$route['admin/product-order-templates/edit-email-template/(:any)'] = "admin/product_order_templates/edit_email_template";
$route['admin/product-order-templates/add-sms-template'] = "admin/product_order_templates/add_sms_template";
$route['admin/product-order-templates/edit-sms-template/(:any)'] = "admin/product_order_templates/edit_sms_template";

/**** product frontend ***/
$route['product/(:any)'] = "products/detail";
$route['cart'] = "products/view_cart";
//$route['checkout'] = "products/checkout";
$route['save-order'] = "checkout/save_product_orders";
$route['cardless-order-thankyou'] = "checkout/gocardless_thankyou";
$route['payment-response'] = "checkout/save_payment_response";
$route['order-thankyou'] = "checkout/order_thankyou";
$route['facebook/user-data-deletion'] = "site/user_data_deletion_fb";
$route['google-login-response'] = "admin/googlelogin/response";

/*$route['admin/bulk-sms-templates'] = "admin/bulk_sms";
$route['admin/bulk-sms-templates/add'] = "admin/bulk_sms/add_template";
$route['admin/bulk-sms-templates/edit/(:any)'] = "admin/bulk_sms/edit_template";
$route['admin/bulk-sms-campaigns'] = "admin/bulk_sms/campaigns_list";
$route['admin/bulk-sms-campaigns/add'] = "admin/bulk_sms/add_campaign";
$route['admin/bulk-sms-campaigns/edit/(:any)'] = "admin/bulk_sms/edit_campaign";
$route['admin/bulk-sms-campaigns/view/(:any)'] = "admin/bulk_sms/view_campaign";
$route['admin/bulk-sms-campaigns/index'] = "admin/bulk_sms/campaigns_list";
$route['admin/bulk-sms-campaigns/index/(:any)'] = "admin/bulk_sms/campaigns_list";*/

$route['admin/sms-campaigns'] = "admin/sms_campaigns";
$route['admin/bulk-sms/contacts'] = "admin/bulk_sms/contacts";
$route['admin/bulk-sms/archived-contacts'] = "admin/bulk_sms/archived_contacts";
$route['admin/bulk-sms/groups'] = "admin/bulk_sms/groups";
$route['admin/bulk-sms/group/(:any)'] = "admin/bulk_sms/group_detail";
$route['admin/bulk-sms/campaign/new'] = "admin/bulk_sms/campaign_add";
$route['admin/bulk-sms/campaign/save'] = "admin/bulk_sms/campaign_save";
$route['admin/bulk-sms/campaign/activity'] = "admin/bulk_sms/campaign_activities";
$route['admin/bulk-sms/sms-messenger'] = "admin/bulk_sms/sms_messenger";
$route['admin/bulk-sms/campaign/report/(:any)'] = "admin/bulk_sms/campaign_report";
$route['admin/bulk-sms/campaign/edit/(:any)'] = "admin/bulk_sms/campaign_edit";
$route['admin/bulk-sms/ajax-request'] = "admin/bulk_sms/ajax_request";
$twilio_sms_webhook_encrypt_value = md5('t0wilioSMS'.$_SERVER['HTTP_HOST']);
$route['twilio-sms-webhook/'.$twilio_sms_webhook_encrypt_value] = "webhook/twilio_programable_sms";

$route['admin/appointment-calendar/google-oauth-login'] = "admin/appointment_calendar/google_oauth_login";
$route['google-calendar-login'] = "admin/appointment_calendar/google_calendar_login_response";

$route['admin/bulk-sms/campaign/view/(:any)'] = "admin/bulk_sms/campaign_view";
$route['admin/bulk-sms/campaign-scheduler/report/(:any)/(:any)'] = "admin/bulk_sms/scheduler_report";


//echo '<pre>route'; print_r($route); die;


//$route['campaigns/update-email-status'] = "cron/cron_get_sent_email_status";
//$route['everyday-cron'] = "cron/cron_for_everyday";

/***** end updated slugs ***/

# $route['404_override'] = 'errors/page_missing';

# added on 07/11/2014 - 404 redirect
$route['404_override'] = 'site/missing_page_redirection';

require_once( BASEPATH .'database/DB'. EXT );

$db =& DB();


$query = $db->get( 'tblmeta' );

$result = $query->result();

$db->select('ata_database');
$site_query = $db->get( 'tblsite' );
$site_result = $site_query->result();
if(!empty($site_result)){
	if($site_result[0]->ata_database == 1){
		$db =& DB('db2');
	}elseif($site_result[0]->ata_database == 2){
		$db =& DB('db3');
	}elseif($site_result[0]->ata_database == 3){
		$db =& DB('db4');
	}
}





$staticPageDetail = '';
$requested_url = '';
/*if(isset($_SERVER['QUERY_STRING']) && !empty($_SERVER['QUERY_STRING'])){
	$requested_url = $_SERVER['QUERY_STRING'];
}else*/
	
if(isset($_SERVER['REQUEST_URI']) && !empty($_SERVER['REQUEST_URI'])){
	$requested_url = $_SERVER['REQUEST_URI'];
}


if(!empty($requested_url)){
	//$query_string =   explode("/",$_SERVER['QUERY_STRING']);
	$query_string =   explode("/",$requested_url);
	
	if(!empty($query_string)){
		$query_string  = isset($query_string[1]) ? $query_string[1] : '';
		if(!empty($query_string)){
			
			$query_slug = strstr($query_string, "?", true);

			// Check if the "?" exists in the string
			if ($query_slug !== false) {
				//echo $query_slug;
			} else {
				// If "?" doesn't exist, keep the original string
				$query_slug =  $query_string;
			}
			
			$db->where("slug",$query_slug);
			$static_pages = $db->get( 'tbl_static_pages' );
			$staticPageDetail = $static_pages->result();
		}
		
		
	}
}

foreach( $result as $row )
{
	if(!empty($row->slug) && !empty($row->page)) {
		//echo $row->page.'<br>';
		
		
		if($row->page=='contactus'){
			
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)/(:any)'] = $row->page."/thankyoupage/$1/$2"; //kz 04-04-2019
				
				$route[$row->slug.'/(:any)'] = $row->page."/index/$1";
			
			
		}else if($row->page=='events'){
			
   if($row->display_status == 'H'){
     $route[$row->slug] = "site?redirect=".$row->slug;
     $route[$row->slug.'/(:any)'] = "site?redirect=".$row->slug;
     $route[$row->slug.'/(:any)/(:num)'] = "site?redirect=".$row->slug;
    }else{
		$route[$row->slug.'/requested/(:num)/(:num)/(:num)'] = $row->page."/requested/$1/$2/$3";
		$route[$row->slug.'/requested/(:num)/(:num)'] = $row->page."/requested/$1/$2";
		$route[$row->slug] = $row->page;
		$route[$row->slug.'/(:any)'] = $row->page."/index/$1";
		$route[$row->slug.'/(:any)/(:num)'] = $row->page."/index/$1/$2";
   
   }
			
		 /*if($row->slug == 'martial-arts-events'){
		 		
   				 $route[$row->slug.'/(:any)/(:num)/(:num)'] = $row->page."/$1/$2/$3";
				// $route[$row->slug.'/index/(:any)/(:num)/(:num)'] = $row->page."/martial-arts-events/$1/$2/$3";
		}else{
			 if($row->display_status == 'H'){
					 $route[$row->slug] = "site?redirect=".$row->slug;
					 $route[$row->slug.'/(:any)'] = "site?redirect=".$row->slug;
					 $route[$row->slug.'/(:any)/(:num)'] = "site?redirect=".$row->slug;
			}else{
					$route[$row->slug] = $row->page;
					$route[$row->slug.'/(:any)'] = $row->page."/index/$1";
					$route[$row->slug.'/(:any)/(:num)'] = $row->page."/index/$1/$2";
					$route[$row->slug.'/requested/(:num)/(:num)'] = $row->page."/requested/$1/$2";
					
			}
		}*/

			
			
		}else if($row->page=='ourfacility'){		
			
			if($row->display_status == 'H'){
				$route[$row->slug] = "site?redirect=".$row->slug;
				$route[$row->slug.'/(:any)'] = "site?redirect=".$row->slug;
			}else{
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)'] = $row->page."/index/$1";		
			}
				
		}else if($row->page=='ourstaff'){
			if($row->display_status == 'H'){
				$route[$row->slug] = "site?redirect=".$row->slug;
				$route[$row->slug.'/(:any)'] = "site?redirect=".$row->slug;
			}else{
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)'] = $row->page."/index/$1";		
			}
			
		}else if($row->page=='news'){
			
			if($row->display_status == 'H'){
				$route[$row->slug] = "site?redirect=".$row->slug;
				$route[$row->slug.'/(:any)'] = "site?redirect=".$row->slug;
			}else{
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)'] = $row->page."/index/$1";	
			}
		}else if($row->page=='blogs'){
			
			if($row->display_status == 'H'){
				$route[$row->slug] = "site?redirect=".$row->slug;
				$route[$row->slug.'/(:any)'] = "site?redirect=".$row->slug;
			}else{
				//echo $row->page; die;
				$route[$row->slug] = $row->page;
				
				$route[$row->slug.'/(:any)'] = $row->page."/viewblog/$1"; // it's working fine
				$route[$row->slug.'/index/(:num)'] = $row->page."/index/$1";
				
					
			}
		}else if($row->page=='pages'){
			
			if($row->display_status == 'H'){
				$route[$row->slug] = "site?redirect=".$row->slug;
				$route[$row->slug.'/(:any)'] = "site?redirect=".$row->slug;
			}else{
				
				$route[$row->slug] = $row->page;
				
				$route[$row->slug.'/(:any)'] = $row->page."/viewblog/$1"; // it's working fine
				$route[$row->slug.'/index/(:num)'] = $row->page."/index/$1";
					
			}
		}
		else if($row->page=='starttrial'){
				
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)/(:any)/(:any)/(:any)'] = $row->page."/thankyou_upsell/$1/$2/$3/$3";//kz 04-04-2019
				$route[$row->slug.'/(:any)/(:any)/(:any)'] = $row->page."/thankyou/$1/$2/$3";//kz 04-04-2019
				$route[$row->slug.'/(:any)/(:any)'] = $row->page."/unique_trial_offer_category/$1/$2";
				$route[$row->slug.'/(:any)'] = $row->page."/trial_offer_category/$1";				
		
		}else if($row->page=='about'){
				
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)'] = $row->page."/index/$1";		
		
		}else if($row->page=='schools'){
				
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)'] = $row->page."/index/$1";
				$route[$row->slug.'/(:any)/(:any)'] = $row->page."/index/$1/$2";				
		
		}else if($row->page=='promo'){
				
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)/(:any)'] = $row->page."/thankyoupage/$1/$2"; //kz 04-04-2019
				
				$route[$row->slug.'/(:any)'] = $row->page."/index/$1";		
		
		}/*else if($row->page=='carrer'){
				if(isset($query_string) && !empty($query_string)){
					$route[$query_string] = $row->page;
					$route[$query_string.'/(:any)'] = $row->page."/index/$1";	
				}
		}*/else if($row->page=='carrer'){
				
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)'] = $row->page."/index/$1";		
		
		}else if($row->page=='virtualtraining'){
				
				$route[$row->slug.'/(:any)'] = $row->page."/detailpage/$1";	
				$route[$row->slug] = $row->page;	
		
		}else if($row->page=='signup'){
				$route[$row->slug.'/save-new-user/(:any)'] = $row->page."/save_new_user/$1/$2";	
				$route[$row->slug.'/generate-password/(:any)'] = $row->page."/generate_password/$1/$2";	
				$route[$row->slug] = $row->page;	
		
		}else if($row->page=='ourprograms'){
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)/(:any)/(:any)'] = $row->page."/thankyoupage/$1/$2/$3"; //kz 04-04-2019
				$route[$row->slug.'/(:any)/thank-you'] = $row->page."/thankyoupage/$1/$2"; //kz 04-04-2019
				$route[$row->slug.'/(:any)/(:any)'] = $row->page."/program/$1/$2";	
				$route[$row->slug.'/(:any)'] = $row->page."/view/$1";		
				
				//$route[$row->slug.'/view/(:any)/(:any)'] = $row->page."/view/$1/$2";
				//$route[$row->slug.'/view/(:any)/(:any)/(:any)'] = $row->page."/view/$1/$2/$3";
		}/**else if($row->page=='staticpages'){
				//echo '<pre>'; print_r($row); die;
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)'] = $row->page."/index/$1";		
		
		}**/else{
			
			if(!empty($staticPageDetail)){
				$title = '{school_name} | '.ucwords(str_replace('-',' ',$staticPageDetail[0]->slug));
				$desc = '{school_name} | '.ucwords(str_replace('-',' ',$staticPageDetail[0]->slug));
				$data=array('slug'=>$staticPageDetail[0]->slug,'url'=>$staticPageDetail[0]->slug,'title' => $title,'desc' => $desc);
				
				/*$db->where('id',50);
				$db->update('tblmeta',$data);*/
				
				$db->where("id",50);
				$meta_detail = $db->get( 'tblmeta' );
				$staticPageController = $meta_detail->result();
				
				//echo '<pre>staticPageController'; print_r($staticPageController); die;
				
				if(!empty($staticPageController)){
					
					if($staticPageController[0]->page == "staticpages"){
						$route[$staticPageDetail[0]->slug] = $staticPageController[0]->page;
					}else{
						$route[$staticPageController[0]->slug] = $staticPageController[0]->page;
						$route[$staticPageController[0]->slug.'/(:any)'] = $staticPageController[0]->page."/index/$1";
					}
					
					
				}
				//echo '<pre>route'; print_r($route); die;
			}elseif($row->display_status == 'H'){
				$route[$row->slug] = "site?redirect=".$row->slug;
				$route[$row->slug.'/(:any)'] = "site?redirect=".$row->slug;

			}else{
			
				$route[$row->slug] = $row->page;
				$route[$row->slug.'/(:any)'] = $row->page."/$1";
			}
			
		}
		
	}
}

/*$route['default_controller'] = 'site/coming_soon';
$route['(:any)'] = 'site/coming_soon';
$route['(:any)/(:any)'] = 'site/coming_soon';
$route['(:any)/(:any)/(:any)'] = 'site/coming_soon';
$route['(:any)/(:any)/(:any)/(:any)/(:any)'] = 'site/coming_soon';*/

	/*echo '<pre>';
	print_r($route);
	echo '</pre>';*/
// 	exit;
 	



/* End of file routes.php */
/* Location: ./application/config/routes.php */
