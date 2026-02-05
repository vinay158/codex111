<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Popup_builder_model extends CI_Model{
	
	public function getPopupBuilderBlockTypes($block_type = ""){
	
		$blocks = array(
				'heading'=> array('label'=>'Heading','icon'=>'title.png','color_code'=>'#247e4fd1','bg_color_code'=>'#d5f3e3'),
				'text'=> array('label'=>'Text','icon'=>'text.png','color_code'=>'#247e4fd1','bg_color_code'=>'#d5f3e3'),
				'button'=> array('label'=>'Button','icon'=>'press.png','color_code'=>'#247e4fd1','bg_color_code'=>'#d5f3e3'),
				'link'=> array('label'=>'Link','icon'=>'link.png','color_code'=>'#247e4fd1','bg_color_code'=>'#d5f3e3'),
				'image'=> array('label'=>'Image','icon'=>'image.png','color_code'=>'#e48686','bg_color_code'=>'#fddfdf'),
				'video'=> array('label'=>'Video','icon'=>'video.png','color_code'=>'#e48686','bg_color_code'=>'#fddfdf'),
				'spacing'=> array('label'=>'Spacing','icon'=>'line-spacing.png','color_code'=>'#6878869e','bg_color_code'=>'#dadde09e'),
				'separator'=> array('label'=>'Separator','icon'=>'leading.png','color_code'=>'#6878869e','bg_color_code'=>'#dadde09e'),
			);
		
		if(!empty($block_type) && isset($blocks[$block_type])){
			$blocks = $blocks[$block_type];
		}
		return $blocks;
	}
	
	
	public function getFontSizelists(){
		$font_sizes = array('10px','11px','12px','13px','14px','15px','16px','17px','18px','20px','22px','24px','26px','28px','30px','32px','36px','40px','44px','48px','56px','64px','72px');
		
		return $font_sizes;
	}
	
	
	public function addPrefixWithRangeValue($value = "",$prefix = "px"){
		$result = "";
		$result = $value.$prefix;
		return $result;
	}
	
	
	public function get_block_color($color = ""){
		
		$color = (isset($color) && !empty($color)) ? $color : "#000";
		
		return $color;
	}
	
	public function get_block_font_weight($is_font_bold = 0){
		
		$font_weight = (isset($is_font_bold) && $is_font_bold == 1) ? 'bold' : "normal";
		
		return $font_weight;
	}
	
	public function get_block_font_style($is_font_italic = 0){
		
		$font_style = (isset($is_font_italic) && $is_font_italic == 1) ? 'italic' : "normal";
		
		return $font_style;
	}
	
	public function get_block_font_size($font_size = ""){
		
		$font_size = (isset($font_size) && !empty($font_size)) ? $font_size : "14px";
		
		return $font_size;
	}
	
	
	public function get_block_font_family($font_family = ""){
		
		//$font_family = (isset($font_family) && !empty($font_family)) ? str_replace('+',' ',$font_family) : "";
		$font_family = (isset($font_family) && !empty($font_family)) ? $font_family : "";
		
		return $font_family;
	}
	
	public function get_block_font_family_name($font_family = ""){
		
		$font_family = (isset($font_family) && !empty($font_family)) ? str_replace('+',' ',$font_family) : "";
		
		return $font_family;
	}
	
	
	public function get_block_separator_style($separator_style = ""){
		
		$separator_style = (isset($separator_style) && !empty($separator_style)) ? $separator_style : "solid";
		
		return $separator_style;
	}
	
	
	public function get_block_size_with_prefix($value = "",$prefix = "px"){
		
		$value = (isset($value) && !empty($value)) ? $value.$prefix : '0'.$prefix;
		
		return $value;
	}
	
	
	public function get_block_link_url($link = ""){
		
		$link = (isset($link) && !empty($link)) ? $link : "#";
		
		return $link;
	}
	
	public function get_block_link_open_in_new_tab($open_in_new_tab = 0){
		
		$target = (isset($open_in_new_tab) && $open_in_new_tab == 1) ? '_blank' : "_self";
		
		return $target;
	}
	
	
	
	public function get_block_button_style($button_style = ""){
		
		$button_style = (isset($button_style) && !empty($button_style)) ? $button_style : "filled";
		
		return $button_style;
	}
	
	
	
	
	public function get_block_corner_radius_type($corner_radius_type = ""){
		
		$corner_radius_type = (isset($corner_radius_type) && !empty($corner_radius_type)) ? $corner_radius_type : "";
		
		return $corner_radius_type;
	}
	
	
	
	public function get_block_button_is_full_width($is_full_width_btn = 0){
		
		$full_width_btn = (isset($is_full_width_btn) && $is_full_width_btn == 1) ? $is_full_width_btn : 0;
		
		return $full_width_btn;
	}
	
	
	
	
	public function get_block_btn_size_class($button_size_type = ""){
		
		$btn_class_name = "";
		if($button_size_type == "small"){
			$btn_class_name = "btn-sm";
		}elseif($button_size_type == "medium"){
			$btn_class_name = "";
		}elseif($button_size_type == "large"){
			$btn_class_name = "btn-lg";
		}
		
		return $btn_class_name;
	}
	
	
	public function get_block_btn_style_class($button_style = ""){
		
		$button_style_class = "btn-primary";
		if($button_style == "outline"){
			$button_style_class = "btn-outline-primary";
		}
		
		return $button_style_class;
	}
	
	
	public function get_block_corner_radius_value($corner_radius_type = "", $corner_radius = ""){
		$corner_radius_value = 0;
		if($corner_radius_type == "more"){
			$corner_radius_value = $corner_radius;
		}elseif($corner_radius_type == "square"){
			$corner_radius_value = 0;
		}elseif($corner_radius_type == "rounded"){
			$corner_radius_value = 3;
		}elseif($corner_radius_type == "cricular"){
			$corner_radius_value = 50;
		}
		
		$corner_radius_value = $this->get_block_size_with_prefix($corner_radius_value);
		
		return $corner_radius_value;
	}
	
	
	
	public function get_block_image_url($image_name = ""){
		
		$image_url = (isset($image_name) && !empty($image_name)) ? base_url().'upload/popup_builder/'.$image_name : base_url().'/assets_admin/popup_builder/images/placeholder-image.png';
		
		return $image_url;
	}
	
	public function get_block_image_alt_text($image_alt_text = ""){
		
		$image_alt_text = (isset($image_alt_text) && !empty($image_alt_text) && $image_alt_text != "Sample Text") ? $image_alt_text : "";
		
		return $image_alt_text;
	}
	
	
	public function get_block_video_autoplay($video_autoplay = ""){
		
		$video_autoplay = (isset($video_autoplay) && !empty($video_autoplay)) ? $video_autoplay : "";
		
		return $video_autoplay;
	}
	
	
	public function get_block_video_url($video_url = "",$video_autoplay = 0){
		
		$video_url = (isset($video_url) && !empty($video_url)) ? $video_url : "";
		
		$iframe_video_url  = $this->getVideoProvider($video_url,$video_autoplay);
		
		return $iframe_video_url;
	}
	
	
	
	public function getVideoProvider($video_url,$video_autoplay) {
		
		$iframe_video_url = $video_url;
		$video_autoplay = (isset($video_autoplay) && !empty($video_autoplay)) ? $video_autoplay : 0;
		if(!empty($video_url)){
			// YouTube URL pattern
			$youtube_pattern = '/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/';

			// Vimeo URL pattern
			$vimeo_pattern = '/(?:https?:\/\/)?(?:www\.)?(?:vimeo\.com\/)([0-9]+)/';

			// Check if URL matches YouTube pattern
			if (preg_match($youtube_pattern, $video_url,$matches)) {
				if(isset($matches[1])) {
					$iframe_video_url = 'https://www.youtube.com/embed/'.$matches[1].'?autoplay='.$video_autoplay.'&loop=1&color=white&mute=1&rel=0';
				}
			}
			
			// Check if URL matches Vimeo pattern
			if (preg_match($vimeo_pattern, $video_url,$matches)) {
				if(isset($matches[1])) {
					$iframe_video_url = 'https://player.vimeo.com/video/'.$matches[1].'?autoplay='.$video_autoplay;
				}
			}
		}
		// If no match found, return false
		return $iframe_video_url;
	}
	
	
	public function getActivePopupLayout(){
		
		$this->db->where('published',1);
		$layout = $this->query_model->getBySpecific('tbl_popup_builder_layouts','layout_type','custom');
		
		return $layout;
	}
	
}