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
$route['admin'] = "admin/dashboard";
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
	}
}



$staticPageDetail = '';
if(isset($_SERVER['QUERY_STRING']) && !empty($_SERVER['QUERY_STRING'])){
	$query_string =   explode("/",$_SERVER['QUERY_STRING']);
	if(!empty($query_string)){
		$query_string  = isset($query_string[1]) ? $query_string[1] : '';
		$db->where("slug",$query_string);
		$static_pages = $db->get( 'tbl_static_pages' );
		$staticPageDetail = $static_pages->result();
		
	}
}

//echo '<pre>staticPageDetail new'; print_R($staticPageDetail); die;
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

	/*echo '<pre>';
	print_r($route);
	echo '</pre>';*/
// 	exit;
 	



/* End of file routes.php */
/* Location: ./application/config/routes.php */
