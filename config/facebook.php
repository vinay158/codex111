<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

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



$res = mysqli_query($db->conn_id,'select * from tblapikey where `id` = 1');
$result = mysqli_fetch_array($res);

$config['appId']   = $result['facebook_api_id'];
$config['secret']  = $result['facebook_secret_id'];


/*$config['appId']   = '1652310411719618';
$config['secret']  = 'fcad006bd48441fc919a8b8db3d09d8f';*/

?>
