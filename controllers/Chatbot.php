<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Chatbot extends CI_Controller {
	
	
function convert_phone_number_masking($phone_number){
	
	$website_settings = $this->query_model->getbySpecific('tblsite','id', 1);
	$masked_number = $phone_number;

	// Keep only digits from the number
	$digits = preg_replace('/\D/', '', $phone_number);
	
	if($website_settings[0]->international_phone_fields == 1){
		if($website_settings[0]->international_phone_masking == 1){
			$mask = $website_settings[0]->international_phone_masking_format;
			$country_phone_code = $this->query_model->getCountryPhoneCode($website_settings[0]->country_code);
			
			if (substr($digits, 0, 2) === '44') {
				// Remove country code (44 or +44)
				$digits = substr($digits, 2);
			} elseif (substr($digits, 0, 3) === '044') {
				// If the number has a leading 0 in the country code, like 044 (to cover international formats)
				$digits = substr($digits, 3);
			}
			
			// Apply mask dynamically
			$masked_number = $this->apply_dynamic_mask($digits, $mask);
			
		}
	} else {
		// For local format: get last 10 digits and format as (000) 000-0000
		$formatted = substr($digits, -10);

		if(strlen($formatted) == 10){
			$masked_number = '(' . substr($formatted, 0, 3) . ') ' . substr($formatted, 3, 3) . '-' . substr($formatted, 6);
		}
	}

	return $masked_number;
}

function apply_dynamic_mask($digits, $mask) {
	$masked = '';
	$digitIndex = 0;

	for ($i = 0; $i < strlen($mask); $i++) {
		if ($mask[$i] === '0') {
			if ($digitIndex < strlen($digits)) {
				$masked .= $digits[$digitIndex];
				$digitIndex++;
			} else {
				$masked .= '0'; // or break, or use placeholder
			}
		} else {
			$masked .= $mask[$i];
		}
	}

	return $masked;
}



function clean_user_input($input) {
    // Remove 10-digit phone numbers
    $input = preg_replace('/\b\d{9,13}\b/', '', $input);

    // Remove common name/intro phrases but keep the rest of the question
    //$input = preg_replace('/\b(my name is|i am|this is)\s+[a-zA-Z]+/i', '', $input);
    $input = preg_replace('/\b(my phone number is|phone number is|my number is)\b/i', '', $input);

    // Replace "ur" with "your"
    $input = str_ireplace("ur", "your", $input);

    // Remove leading "and" if present
    $input = preg_replace('/^\s*and\s+/i', '', $input);

    // Trim punctuation-only responses
    $input = trim(preg_replace('/[^\w\s\?]/', '', $input));

    // Clean extra spaces and trim
    $input = trim(preg_replace('/\s+/', ' ', $input));

    return $input;
}

function check_get_phone_number($userInput){
	//$userInput = "hey my number is +123267666666 or (123) 456-7890 or 0044 1234 567890";

	if (preg_match_all('/(\+?\d{1,3}[-.\s]?)?(\(?\d{2,4}\)?[-.\s]?)?\d{3,4}[-.\s]?\d{3,4}/', $userInput, $matches)) {
		// Filter to get actual phone-like numbers (min 9 digits)
		$validNumbers = array_filter($matches[0], function($number) {
			// Remove non-digit characters and count digits
			$digitsOnly = preg_replace('/\D/', '', $number);
			return strlen($digitsOnly) >= 9 && strlen($digitsOnly) <= 15;
		});

		if (!empty($validNumbers)) {
			return $validNumbers;
		} else {
			//echo "No valid phone numbers found.";
			return false;
		}
	} else {
		return false;
		//echo "No phone numbers matched.";
	}

}



public function ajax_request() {
	
	$user_timezone = $this->getUserTimeZone();
    date_default_timezone_set($user_timezone);
	
    header('Content-Type: application/json');

    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    if (!isset($data['contents']) || !is_array($data['contents'])) {
        http_response_code(400);
        echo json_encode(['error_message' => 'Invalid input format.']);
        exit;
    }
	
	$basic_info_arr = array('ask_phone');
    $lastMessage = end($data['contents']);
    $userInput = strtolower(trim($lastMessage['parts'][0]['text'] ?? ''));
	$bot_info_step = (isset($data['bot_info_step']) && !empty($data['bot_info_step'])) ? $data['bot_info_step'] : '';

    $chatEntryUser = [
        'text' => $userInput,
        'timestamp' => date('Y-m-d H:i:s'),
        'sender' => 'user'
    ];
	
    // Default response message
	if (isset($_COOKIE['chatbot_user_id'])) {
		$chatbot_user_unique_id = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
		$user_record = $this->query_model->getBySpecific('chatbot_users','unique_id',$chatbot_user_unique_id);
		$current_info_step = !empty($user_record[0]->current_info_step) ? $user_record[0]->current_info_step : '';
		
		/*if($current_info_step == "ask_phone"){
			$userPhoneNumberData = $this->check_get_phone_number($userInput);
			
			$extra_before_text = "Thank you for sharing your number. ";
			if(isset($userPhoneNumberData[0]) && !empty($userPhoneNumberData[0])){
				
				$updateData = [];
				$bot_info_step = '';
				$updateData['current_info_step'] = 'complete';
				$updateData['phone'] = $userPhoneNumberData[0];
				$this->query_model->updateData('chatbot_users', 'unique_id', $chatbot_user_unique_id, $updateData);
				
				$main_location = $this->query_model->getBySpecific('tblcontact','main_location',1);
				
				$insertOder = array();
				$insertOder['name'] = !empty($user_record[0]->name) ? $user_record[0]->name : '';
				$insertOder['phone'] = $this->convert_phone_number_masking($userPhoneNumberData[0]);
				$insertOder['lead_source'] = 'chatbot';
				$insertOder['location_id'] = $main_location[0]->id;
				$insertOder['kanban_status_id'] = 1;
				$insertOder['created'] = date('Y-m-d H:i');
				$insertOder['updated_at'] = date('Y-m-d H:i');
				$this->query_model->insertData('tblorders', $insertOder);
				
				//$responseText = $extra_before_text."Is there anything else you’d like to know or need help with?";
				$responseText = $this->generate_bot_response($userInput);
			}else{
				//$responseText = $this->generate_bot_response($cleanInput);
				
			}
		}else{
			//$responseText = $this->generate_bot_response($userInput);
		}*/
		
	}
	
	if (isset($_COOKIE['chatbot_user_id'])) {
		
		$gretting_response = $this->get_basic_responses($userInput);
		
		$user_record = $this->query_model->getBySpecific('chatbot_users','id',$_COOKIE['chatbot_user_id']);
		$current_info_step = !empty($user_record[0]->current_info_step) ? $user_record[0]->current_info_step : '';
		
		if(!empty($gretting_response)){
			
			$this->db->select('title');
			$setting_site = $this->query_model->getByTable('tblsite');
			$school_name = $setting_site[0]->title;
			$user_name = $user_record[0]->name;
			
			$responseText = str_replace(array('#username','#schoolname'),array($user_name,$school_name) , $gretting_response);
			//echo $responseText; die;
		}else{
			
			
			
			/*if($current_info_step == "ask_phone" ){
				$cleanInput = $this->clean_user_input($userInput);
				
				if(empty(trim($cleanInput))){
					$responseText = "Is there anything else you’d like to know or need help with?";
				}else{
					$responseText = $this->generate_bot_response($cleanInput);
				}
			}else{
				$responseText = $this->generate_bot_response($userInput);
		   }*/
			
			/*if(isset($data['contents']) && !empty($data['contents'])){
				$user_name = $user_record[0]->name;
				if(count($data['contents']) == 1){
					if (preg_match_all('/\b(kid|kids|adult|adults|child|childs|children)\b/i', $userInput, $matches)) {
						
						$chatbot_choosed_program = isset($matches[0][0]) ? $matches[0][0] : '';
						
						setcookie('chatbot_choosed_program', $chatbot_choosed_program, time() + (5 * 24 * 60 * 60), "/");
						$responseText = $this->generate_bot_response($userInput);
						
						$responseText = "<p><strong>$user_name</strong>, I'd love to get you set up with our FREE trial class - it's the best way to see if we're a good fit!</p><p>Most people are surprised by how welcoming and supportive our community is.</p><p><strong>What's the best number to send you the details?</strong></p>";
					}
					
				}elseif(count($data['contents']) == 2 || count($data['contents']) == 3){
					
					$userPhoneNumberData = $this->check_get_phone_number($userInput);
					
					$user_phone_number = isset($userPhoneNumberData[0]) ? $userPhoneNumberData[0] : '';
					$chatbot_choosed_program = (isset($_COOKIE['chatbot_choosed_program']) && !empty($_COOKIE['chatbot_choosed_program'])) ? $_COOKIE['chatbot_choosed_program'] : '';
					
					if(!empty($user_phone_number) && !empty($chatbot_choosed_program)){
						
						if(in_array($chatbot_choosed_program,array('kid','kids','child','childs','children'))){
							$trial_offer_url = base_url().'trial-offer/children';
							$trial_offer_url_text = '<a href="'.$trial_offer_url.'">Children Trial Offer</a>';
						}elseif(in_array($chatbot_choosed_program,array('adult','adults'))){
							$trial_offer_url = base_url().'trial-offer/adults';
							$trial_offer_url_text = '<a href="'.$trial_offer_url.'">Adult Trial Offer</a>';
						}
						
						
						$responseText = "<p></p><p><strong>Perfect! 🎯</strong>,</p> <p>I'm sending you the link to book your FREE trial class - no strings attached!</p><p>👉  $trial_offer_url_text</p><p><strong>Pro tip:</strong> Our most popular class times fill up quickly, so grab your spot while it's available.</p><p><strong>Any questions before you book, $user_name?</strong></p>";
						
						$this->db->select(array('id','current_info_step','name','phone'));
						$user_record = $this->query_model->getBySpecific('chatbot_users','id',$_COOKIE['chatbot_user_id']);
						
						$updateData = array();
						$updateData['phone'] = $user_phone_number;
						$updateData['current_info_step'] = 'complete';
						$this->query_model->updateData('chatbot_users', 'id', $_COOKIE['chatbot_user_id'], $updateData);
						
						$bot_info_step = "";
						
					}
				}
			}*/
		}
		
		
	}
    
	//echo '<pre>responseText'; print_r($responseText); die;
	
    // Check chatbot_user_id cookie
	
    if (!isset($_COOKIE['chatbot_user_id'])) {
		
		$responseText = $this->generate_bot_response($userInput);
		
		$chat_user_detail = $this->get_user_detail_from_content($userInput);
        
		
        //$chatbot_user_id = $this->getChatBotUser($chat_user_detail);
        $chatbot_user_id = $this->getChatBotUserFromIpAddress();

		setcookie('chatbot_user_id', $chatbot_user_id, time() + (5 * 24 * 60 * 60), "/");
		
		/*if(isset($data['contents']) && !empty($data['contents'])){
			
			if(count($data['contents']) == 1){
				$bot_info_step = 'ask_phone';
				$static_question = $this->chatStaticMessage($bot_info_step);
				
				$responseText = $responseText.'<br/><br/>'.$static_question;
				
				$updateData = array();
				$updateData['current_info_step'] = $bot_info_step;
				$this->query_model->updateData('chatbot_users','id',$chatbot_user_id, $updateData);
				
			}
		}*/

		$chatHistory = isset($_COOKIE['chat_history']) ? json_decode($_COOKIE['chat_history'], true) : [];
		$chatHistory[] = $chatEntryUser;
		$chatHistory[] = ['text' => $responseText, 'timestamp' => date('Y-m-d H:i:s'), 'sender' => 'bot','bot_info_step' => 'ask_phone'];
		$this->saveChatToDatabase($chatbot_user_id, $chatHistory);
		
		setcookie('chat_history', '', time() - 3600, "/");
		
		$chatEntryBot = [
            'text' => $responseText,
            'timestamp' => date('Y-m-d H:i:s'),
            'sender' => 'bot',
            'bot_info_step' => 'ask_phone'
        ];

        $chatHistory = isset($_COOKIE['chat_history']) ? json_decode($_COOKIE['chat_history'], true) : [];
        $chatHistory[] = $chatEntryUser;
        $chatHistory[] = $chatEntryBot;
        setcookie('chat_history', json_encode($chatHistory), time() + (5 * 24 * 60 * 60), "/");

    } else {
		
		if(empty($responseText)){
			$responseText = $this->generate_bot_response($userInput);
		}
		
		$this->db->select(array('id','current_info_step','name','phone'));
		$user_record = $this->query_model->getBySpecific('chatbot_users','id',$_COOKIE['chatbot_user_id']);
		$current_info_step = !empty($user_record[0]->current_info_step) ? $user_record[0]->current_info_step : '';
		
		if($current_info_step != "complete"){
			$chatbot_user_unique_id = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
			
			/*$this->db->select(array('id','is_asked_user_info'));
			$this->db->limit(1);
			$this->db->order_by('id','desc');
			$this->db->where('sender_by','bot');
			//$this->db->where('unique_id',$chatbot_user_unique_id);
			$last_bot_message = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$_COOKIE['chatbot_user_id']);
			
			$is_need_ask_info = (isset($last_bot_message[0]->is_asked_user_info) && $last_bot_message[0]->is_asked_user_info == 1) ? 0  : 1;*/
			
			$record_limit = 3;
			
			$this->db->limit($record_limit);
			$this->db->select(array('id','is_asked_user_info'));
			$this->db->order_by('created', 'DESC');
			$this->db->where('sender_by','bot');
			$this->db->where('unique_id',$chatbot_user_unique_id);
			$last_chats = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$_COOKIE['chatbot_user_id']);
			
			$is_need_ask_info = 0;
			$asked_info_before = array();
			if(!empty($last_chats)){
				foreach($last_chats as $last_chat){
					if($last_chat->is_asked_user_info == 0){
						$asked_info_before[$last_chat->id] = $last_chat->id;
					}
				}
				if(!empty($asked_info_before) && count($asked_info_before) == $record_limit){
					//$is_need_ask_info = 1;
				}
			}
			
			if($is_need_ask_info == 1 && count($data['contents']) > 1){
			
				$static_question = $this->chatStaticMessage($current_info_step);
				
				$responseText = $responseText.'<br/>'.$static_question;
				$bot_info_step = $current_info_step;
				//echo $responseText; die;
			}else{
				$responseText = $responseText;
				$bot_info_step = "";
			}
			
			
		}
		
		/*if(empty($bot_info_step)){
			
			if($current_info_step != "complete"){
				$this->db->select(array('id','is_asked_user_info'));
				$this->db->limit(1);
				$this->db->order_by('id','desc');
				$this->db->where('sender_by','bot');
				$last_bot_message = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$_COOKIE['chatbot_user_id']);
				
				$is_need_ask_info = (isset($last_bot_message[0]->is_asked_user_info) && $last_bot_message[0]->is_asked_user_info == 1) ? 0  : 1;
				//echo $current_info_step.'===>'.$is_need_ask_info; die;
				if($is_need_ask_info == 1 && count($data['contents']) > 1){
				
					$static_question = $this->chatStaticMessage($current_info_step);
					
					$responseText = $responseText.'<br/><br/>'.$static_question;
				}else{
					$responseText = $responseText;
				}
				
				$bot_info_step = $current_info_step;
			}
		}else{
			
			if ($bot_info_step == "ask_phone") {
				
					$chat_user_detail = $this->get_user_detail_from_content($userInput);
					
					$chatbot_username = !empty($chat_user_detail['name']) ? $chat_user_detail['name'] : '';
					$chatbot_userphone = !empty($chat_user_detail['phone']) ? $chat_user_detail['phone'] : '';
					
					$username = (isset($user_record[0]->name) && !empty($user_record[0]->name)) ? $user_record[0]->name : '';
					$userphone = (isset($user_record[0]->phone) && !empty($user_record[0]->phone)) ? $user_record[0]->phone : '';
					//echo $username.'===>'.$userphone; die;
					$updateData = [];
					$response_extra_text_before = "";
					$response_extra_text_after = "";
					$result_response = 0;
					
					// Check if both name and phone are provided
					if (!empty($username) && !empty($userphone)) {
						$bot_info_step = 'complete';
						$updateData['current_info_step'] = $bot_info_step;
					
					}
					// Only phone provided
					elseif (!empty($chatbot_userphone) && !empty($username) && empty($userphone) ) {
						
						$response_extra_text_before = "Thank you for sharing your number. "; 
						
						$updateData['phone'] = $chatbot_userphone;
						
						if(!empty($username)){
							$updateData['current_info_step'] = 'complete';
							$bot_info_step = "";
						}
						
						$result_response = 1;
					}
					
					if($result_response == 1){
						if(!empty($updateData)){
							$this->query_model->updateData('chatbot_users', 'id', $_COOKIE['chatbot_user_id'], $updateData);
							
							$responseText = $response_extra_text_before.' '. $responseText;
						}
					}else{
						//$response_extra_text_after = $this->chatStaticMessage($bot_info_step);
						//$responseText = $responseText.'<br/><br/>'.$response_extra_text_after;
						$bot_info_step = "";
					}
					
					
				}else{ 
					$bot_info_step = "";
				}
		
			
			//$responseText = 'thankyou==> '. $responseText;
			
		}*/
		
		
		
        $chatEntryBot = [
            'text' => $responseText,
            'timestamp' => date('Y-m-d H:i:s'),
            'sender' => 'bot',
			'bot_info_step' => $bot_info_step
        ];
		
		
		
        $this->saveChatToDatabase($_COOKIE['chatbot_user_id'], [$chatEntryUser, $chatEntryBot]);
    }

    echo json_encode(['content_answer' => $responseText,'bot_info_step'=>$bot_info_step]);
    exit;
}


/*
public function ajax_request() {
    date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
    header('Content-Type: application/json');

    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    if (!isset($data['contents']) || !is_array($data['contents'])) {
        http_response_code(400);
        echo json_encode(['error_message' => 'Invalid input format.']);
        exit;
    }

    $lastMessage = end($data['contents']);
    $userInput = strtolower(trim($lastMessage['parts'][0]['text'] ?? ''));

    $chatEntryUser = [
        'text' => $userInput,
        'timestamp' => date('Y-m-d H:i:s'),
        'sender' => 'user'
    ];

    // Default response message
    $responseText = $this->generate_bot_response($userInput);

    // Check chatbot_user_id cookie
    if (!isset($_COOKIE['chatbot_user_id'])) {

        
        //$chat_user_detail = $this->get_user_detail_from_content($userInput);
        
        //$chatbot_user_id = $this->getChatBotUser($chat_user_detail);
        $chatbot_user_id = $this->getChatBotUserFromIpAddress();

		setcookie('chatbot_user_id', $chatbot_user_id, time() + (5 * 24 * 60 * 60), "/");
		
		//$responseText = "Thanks! How can I help you today?";

		$chatHistory = isset($_COOKIE['chat_history']) ? json_decode($_COOKIE['chat_history'], true) : [];
		$chatHistory[] = $chatEntryUser;
		$chatHistory[] = ['text' => $responseText, 'timestamp' => date('Y-m-d H:i:s'), 'sender' => 'bot'];
		//echo '<pre>chatHistory'; print_r($chatHistory); die;
		$this->saveChatToDatabase($chatbot_user_id, $chatHistory);
		setcookie('chat_history', '', time() - 3600, "/");

        $chatEntryBot = [
            'text' => $responseText,
            'timestamp' => date('Y-m-d H:i:s'),
            'sender' => 'bot'
        ];

        $chatHistory = isset($_COOKIE['chat_history']) ? json_decode($_COOKIE['chat_history'], true) : [];
		$chatHistory[] = $chatEntryBot;
        $chatHistory[] = $chatEntryUser;
        setcookie('chat_history', json_encode($chatHistory), time() + (5 * 24 * 60 * 60), "/");

    } else {
        // Known user - handle normally
        $responseText = $this->generate_bot_response($userInput);
        $chatEntryBot = [
            'text' => $responseText,
            'timestamp' => date('Y-m-d H:i:s'),
            'sender' => 'bot'
        ];
        $this->saveChatToDatabase($_COOKIE['chatbot_user_id'], [$chatEntryUser, $chatEntryBot]);
    }

    echo json_encode(['content_answer' => $responseText]);
    exit;
}
*/

public function chatStaticMessage($step_number = "", $username = ""){
	
	$questions  = array(
					'ask_name_phone' => 'If you don’t mind sharing, may I have your name and phone number? I’d love to personalize your experience and send you more details.',
					'ask_name' => 'If you don’t mind sharing, may I have your name? I’d love to personalize your experience and send you more details.',
					'ask_phone' => 'If you don’t mind sharing, may I have your phone number? I’d love to personalize your experience and send you more details.',
					//'step_2'=>"Thanks $username ! How can I assist you today? I’m here to help with anything you need!"
				);
	
	return isset($questions[$step_number]) ? $questions[$step_number] : '';
}

public function saveChatToDatabase($user_id, $chatHistory) {
	
	$user_timezone = $this->getUserTimeZone();
    date_default_timezone_set($user_timezone);
	
	$user_exists = $this->query_model->getBySpecific('chatbot_users','id',$user_id);
	//echo 'chatbot_user_unique_id===>'.$_COOKIE['chatbot_user_unique_id']; die;
	if(!empty($user_exists)){
		
		$chat_exists = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$user_id);
		
		if(empty($chat_exists)){
			
			$this->db->select('title');
			$setting_site = $this->query_model->getByTable('tblsite');
			
			$username = !empty($user_exists[0]->name) ? $user_exists[0]->name : 'there';
			
			$insertData = array();
			$insertData['user_id'] = $user_id;
			//$insertData['message'] = 'Awesome '.$username." ! I'm here to help you find the perfect martial arts program. What brings you to us today?";
			$insertData['message'] = "<p><strong>Awesome $username!</strong> 🥋</p>
				<p>I'm here to help you find the perfect martial arts program. What brings you to us today?</p>
				<p>🧒 <strong>Kids Classes</strong> - Build confidence & discipline</p>
				<p>👊 <strong>Adult Training</strong> - Get fit, learn self-defense, relieve stress</p>
				<p> ❓ <strong>Something else?</strong> Just ask - I'm here to help!</p>";
			$insertData['created'] = date('Y-m-d H:i:s',strtotime('-1 minute'));
			$insertData['sender_by'] = 'bot';
			//$insertData['is_asked_user_info'] = NULL;
			//$insertData['asked_user_info_step'] = 0;
			$insertData['unique_id'] = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
			//echo '<pre>insertData'; print_r($insertData); die;
			$this->query_model->insertData('chatbot_user_messages', $insertData);
		}
		
		if(!empty($chatHistory)){
			//echo '<pre>chatHistory'; print_r($chatHistory); die;
			foreach($chatHistory as $chat){
				
				$insertData = array();
				$insertData['user_id'] = $user_id;
				$insertData['message'] = $chat['text'];
				$insertData['created'] = $chat['timestamp'];
				$insertData['sender_by'] = $chat['sender'];
				$insertData['is_asked_user_info'] = (isset($chat['bot_info_step']) && !empty($chat['bot_info_step'])) ? 1 : 0;
				$insertData['asked_user_info_step'] = (isset($chat['bot_info_step']) && !empty($chat['bot_info_step'])) ? $chat['bot_info_step'] : '';
				$insertData['unique_id'] = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
				//echo '<pre>insertData'; print_r($insertData); die;
				$this->query_model->insertData('chatbot_user_messages', $insertData);
				
				if($chat['sender'] == "bot"){
					if(isset($chat['bot_info_step']) && !empty($chat['bot_info_step'])){
						$updateData = array();
						$updateData['current_info_step'] = $chat['bot_info_step'];
						$this->query_model->updateData('chatbot_users','id',$user_id, $updateData);
					}
				}
				
			}
		}
	}
}

public function getChatBotUser($details) {
	
	$user_timezone = $this->getUserTimeZone();
    date_default_timezone_set($user_timezone);
	
    $name = $details['name'] ?? '';
    $email = $details['email'] ?? '';
	
	$user_exists = $this->query_model->getBySpecific('chatbot_users','email',$email);
	if(!empty($user_exists)){
		
		$chatbot_user_id = $user_exists[0]->id;
		
		$updateData = array();
		$updateData['updated'] = date('Y-m-d H:i:s');
		$this->query_model->updateData('chatbot_content','id',$chatbot_user_id, $updateData);
					
		return $chatbot_user_id;
	}else{
		
		$insertData = array();
		$insertData['name'] = $name;
		$insertData['email'] = $email;
		$insertData['ip_address'] = $_SERVER['REMOTE_ADDR'];
		$insertData['created'] = date('Y-m-d H:i:s');
		$insertData['updated'] = date('Y-m-d H:i:s');
		
		$this->query_model->insertData('chatbot_users', $insertData);
		return $this->db->insert_id();
	}
	
}

public function getChatBotUserFromIpAddress($name = "", $location_id = ""){
	
	$user_timezone = $this->getUserTimeZone();
    date_default_timezone_set($user_timezone);
	
   // $ip_address = $_SERVER['REMOTE_ADDR'];
	
    $email = '';
	//$user_exists = $this->query_model->getBySpecific('chatbot_users','ip_address',$ip_address);
	
	$chatbot_user_unique_id = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
	
	$user_exists = $this->query_model->getBySpecific('chatbot_users','unique_id',$chatbot_user_unique_id);
	
	if(!empty($user_exists)){
		
		$chatbot_user_id = $user_exists[0]->id;
		
		$updateData = array();
		if(!empty($name)){
		$updateData['name'] = $name;
		}
		$updateData['updated'] = date('Y-m-d H:i:s');
		$this->query_model->updateData('chatbot_users','id',$chatbot_user_id, $updateData);
					
		return $chatbot_user_id;
	}else{
		
		$insertData = array();
		$insertData['name'] = $name;
		$insertData['email'] = $email;
		$insertData['location_id'] = $location_id;
		$insertData['ip_address'] = $_SERVER['REMOTE_ADDR'];
		$insertData['unique_id'] = $chatbot_user_unique_id;
		$insertData['current_info_step'] = 'ask_phone';
		$insertData['created'] = date('Y-m-d H:i:s');
		$insertData['updated'] = date('Y-m-d H:i:s');
		
		$this->query_model->insertData('chatbot_users', $insertData);
		return $this->db->insert_id();
	}
}

	
public function get_user_detail_from_content($input){
	
	$result = array();
	$result['res'] = 0;
	$result['email'] = "";
	$result['name'] = "";
	$result['phone'] = "";

	// Extract email
	preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $input, $email_matches);
	$email = $email_matches[0] ?? '';

	// Extract first name only
	$name = '';
	$phone = '';
	
	if (preg_match('/\b(i am|i\'m|i am called|my name is)\s+([a-zA-Z]+)/i', $input, $name_matches)) {
		$name_raw = $name_matches[2];
		$name = ucfirst(strtolower($name_raw)); // Capitalize first letter
	}
	
	/*if (preg_match('/\b(i am|i\'m|my name is)?\s*([a-zA-Z]+)/i', $input, $name_matches)) {
		$name_raw = $name_matches[2];
		$name = ucfirst(strtolower($name_raw)); // Capitalize first letter
	}*/
	
	if (preg_match('/\+?\d[\d\-\(\) ]{7,}\d/', $input, $phone_matches)) {
        $phone_raw = preg_replace('/[^0-9]/', '', $phone_matches[0]); // Strip all non-numeric
        if (strlen($phone_raw) >= 9 && strlen($phone_raw) <= 13) {
            $phone = $phone_raw;
        }
    }
	
	 if (!empty($phone)) {
        $result['res'] = 1;
        $result['phone'] = $phone;
    }

	// Output results
	if(!empty($email)){
		$result['res'] = 1;
		$result['email'] = $email;
	}
	
	if(!empty($name)){
		$result['res'] = 1;
		$result['name'] = $name;
	}
	
	return $result;
}



public function generate_bot_response($input){
	
    /*$responses = $this->get_basic_responses();

    $bestMatch = null;
    $highestScore = 0.0;

    foreach ($responses as $key => $reply) {
        $score = $this->get_similarity($input, $key);
        if ($score > $highestScore) {
            $highestScore = $score;
            $bestMatch = $key;
        }
    }

		
	if ($highestScore >= 0.6 && isset($responses[$bestMatch])) {
        return $responses[$bestMatch];
    } else {
        // Fallback: call another method to generate alternative response
        return $this->get_chatbot_embedding_response($input);
    }*/
	
	return $this->get_chatbot_embedding_response($input);
}	


public function cosine_similarity($vec1, $vec2) {
    if (!is_array($vec1) || !is_array($vec2) || count($vec1) !== count($vec2)) {
        return 0.0;
    }

    $dot = 0.0; $normA = 0.0; $normB = 0.0;
    for ($i = 0; $i < count($vec1); $i++) {
        if (!is_numeric($vec1[$i]) || !is_numeric($vec2[$i])) {
            continue;
        }
        $dot += $vec1[$i] * $vec2[$i];
        $normA += pow($vec1[$i], 2);
        $normB += pow($vec2[$i], 2);
    }

    $denominator = sqrt($normA) * sqrt($normB);
    if ($denominator == 0) {
        return 0.0;
    }

    return $dot / $denominator;
}



public function get_chatbot_embedding_response($question = ""){
	
	//$question = "kids classes";
	
	$result = array();
	
	$dojoAIApi = $this->query_model->getBySpecific('tbl_dojo_ai_api','id',1);
	
	if(!empty($dojoAIApi) && $dojoAIApi[0]->dojo_chatbot_type == 1 && !empty($dojoAIApi[0]->access_token) && !empty($question)){
		
		if($_SERVER['HTTP_HOST'] == "localhost"){
			$api_key = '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';
		}else{
			$api_key =  $dojoAIApi[0]->access_token;
		}
		
		$chatbot_user_unique_id = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
		$chatbot_user_id = (isset($_COOKIE['chatbot_user_id']) && !empty($_COOKIE['chatbot_user_id'])) ? $_COOKIE['chatbot_user_id'] : '';
		
		
		//if(!empty($chatbot_user_id) && !empty($chatbot_user_unique_id)){
			
			 // 🔹 Step 1: current mode nikalo
			 $currentMode = $this->getChatbotMode();
			// echo '<br/>currentMode 1==>'.$currentMode;
			if(empty($currentMode)){
				$this->setChatbotMode('registration_active');
				$currentMode = 'registration_active';
				// echo '<br/>currentMode 2==>'.$currentMode;
			}
			
			// 🔹 Step 2: Detect intent only if conversation mode active
			if ($currentMode === 'conversation') {
				$detectedIntent = $this->detectIntent($question);
				// echo '<br/>detectedIntent 1==>'.$detectedIntent;
				if (!empty($detectedIntent) && $detectedIntent !== $currentMode) {
					$this->setChatbotMode($detectedIntent);
					$currentMode = $detectedIntent;
					 //echo '<br/>currentMode 3==>'.$currentMode;
				}
			}


			// 🔹 Step 2: user intent detect karo
			/*$detectedIntent = $this->detectIntent($question);

			// 🔹 Step 3: agar intent different hai → mode change
			if ($detectedIntent !== $currentMode) {
				$this->setChatbotMode($detectedIntent);
				$currentMode = $detectedIntent;
			}*/
			
			// 🟢 Intent detection ONLY if not first registration step
			/*if ($currentMode !== 'registration') {

				$detectedIntent = $this->detectIntent($question);
				//echo '<br/>detectedIntent=>'.$detectedIntent;	
				if (!empty($detectedIntent) && $detectedIntent !== $currentMode) {
					$this->setChatbotMode($detectedIntent);
					$currentMode = $detectedIntent;
				}
			}*/
			
			//echo 'currentMode 4==>'.$currentMode; die;
			$assistant_id = file_get_contents('assistant_id.txt');
			
			if(!empty($assistant_id)){
				
				if (!isset($_COOKIE['dojo_thread_id'])) {
					// Step 1: Create a Thread
					$ch = curl_init("https://api.openai.com/v1/threads");
					curl_setopt_array($ch, [
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_POST => true,
						CURLOPT_HTTPHEADER => [
							"Content-Type: application/json",
							"Authorization: Bearer $api_key",
							"OpenAI-Beta: assistants=v2"
						]
					]);
					$threadResponse = json_decode(curl_exec($ch), true);
					curl_close($ch);
					
					$thread_id = $threadResponse['id'] ?? null;
					setcookie('dojo_thread_id', $thread_id, time() + 3600*24*30, '/'); // 30 days
					
				} else {
					$thread_id = $_COOKIE['dojo_thread_id'];
				}
				
							
							
				if ($thread_id) {
					
					if ($currentMode == 'registration_active') {
						$chatbot_prompt = $dojoAIApi[0]->chatbot_prompt;
					} else {
						$chatbot_prompt = "You are in CONVERSATION MODE.
										   Answer general queries politely.
										   Do NOT force registration.
										   If user talks about trial, joining or enrollment, switch to registration mode.";
					}

					// Step 2: Add a user message
					/*if ($currentMode == 'registration') {
						$chatbot_prompt = $dojoAIApi[0]->chatbot_prompt;
					}else{
						$chatbot_prompt = "You are in CONVERSATION MODE.
											Answer general queries politely.
											Do NOT force registration.
											If user talks about trial, joining or enrollment, switch to registration mode.";
					}*/
					
					//echo 'currentMode===>'.$currentMode;
					//echo 'chatbot_prompt==>'.$chatbot_prompt; die;
					/*$chatbot_prompt .= $chatbot_prompt. "\n\n"
                  . "RULES:\n"
                  . "1. Registration is always first.\n"
                  . "2. Ask registration step by step.\n"
                  . "3. If user asks unrelated question, answer briefly and return to registration.\n"
                  . "4. Mark registration_complete only when all data collected.\n"
                  . "5. Respond in JSON: {\"state\":\"registration_active|conversation_temp|registration_complete\", \"reply\":\"message\", \"registration_complete\": true|false}";*/
				  
				 // echo $chatbot_prompt;
					$messagePayload = [
						"role" => "user",
						"content" =>  $question,
						
					];

					$ch = curl_init("https://api.openai.com/v1/threads/$thread_id/messages");
					curl_setopt_array($ch, [
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_POST => true,
						CURLOPT_HTTPHEADER => [
							"Content-Type: application/json",
							"Authorization: Bearer $api_key",
							"OpenAI-Beta: assistants=v2"
						],
						CURLOPT_POSTFIELDS => json_encode($messagePayload)
					]);
					$messageResponse = json_decode(curl_exec($ch), true);
					curl_close($ch);
					
					// Step 3: Run the assistant
					
					$runPayload = [
	"assistant_id" => $assistant_id,
	"response_format" => [
		"type" => "json_schema",
		"json_schema" => [
			"name" => "chatbot_response",
			"schema" => [
				"type" => "object",
				"properties" => [
					"reply" => ["type" => "string"],
					"data" => [
						"type" => "object",
						"properties" => [
							"participants" => [
								"type" => "array",
								"items" => [
									"type" => "object",
									"properties" => [
										"name" => ["type" => "string"],
										"age" => [
											"oneOf" => [
												["type" => "string"],
												["type" => "number"]
											]
										],
										"program_of_interest" => ["type" => "string"],
										"trial_status" => ["type" => "string"]
									],
									"required" => ["name", "age", "program_of_interest", "trial_status"]
								]
							],
							"contact" => [
								"type" => "object",
								"properties" => [
									"mobile_number" => ["type" => "string"],
									"email" => ["type" => "string"]
								],
								"required" => ["mobile_number", "email"]
							]
						],
						"required" => ["participants", "contact"]
					]
				],
				"required" => ["reply", "data"]
			]
		]
	],
	//"instructions" => "Respond strictly using the defined JSON schema. Do not include markdown, explanation, or any text outside the JSON object."
	"instructions" => $chatbot_prompt."Respond strictly using the defined JSON schema. Do not include markdown, explanation, or any text outside the JSON object."
];
					
					$ch = curl_init("https://api.openai.com/v1/threads/$thread_id/runs");
					curl_setopt_array($ch, [
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_POST => true,
						CURLOPT_HTTPHEADER => [
							"Content-Type: application/json",
							"Authorization: Bearer $api_key",
							"OpenAI-Beta: assistants=v2"
						],
						CURLOPT_POSTFIELDS => json_encode($runPayload)
					]);
					$runResponse = json_decode(curl_exec($ch), true);
					curl_close($ch);
					//echo '<pre>runResponse'; print_r($runResponse); die;
					$run_id = $runResponse['id'] ?? null;

					// Step 4: Poll for the run to complete
					try {
						if (empty($run_id)) {
							throw new Exception("❌ No run ID found. The assistant run could not be started.");
						}

						$maxWait = 30; // max seconds to wait for completion
						$elapsed = 0;

						/*do {
							sleep(2);
							$elapsed += 2;

							// 🟢 Poll run status
							$ch = curl_init("https://api.openai.com/v1/threads/$thread_id/runs/$run_id");
							curl_setopt_array($ch, [
								CURLOPT_RETURNTRANSFER => true,
								CURLOPT_HTTPHEADER => [
									"Authorization: Bearer $api_key",
									"OpenAI-Beta: assistants=v2"
								],
								CURLOPT_TIMEOUT => 300
							]);
							$statusResponseRaw = curl_exec($ch);
							//echo '<pre>statusResponseRaw'; print_r($statusResponseRaw); die;
							$curl_error = curl_error($ch);
							$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
							curl_close($ch);

							if ($curl_error) {
								throw new Exception("⚠️ cURL error while checking run: $curl_error");
							}

							$statusResponse = json_decode($statusResponseRaw, true);
							if (json_last_error() !== JSON_ERROR_NONE) {
								throw new Exception("⚠️ JSON decode error: " . json_last_error_msg());
							}

							if ($http_code >= 400) {
								throw new Exception("❌ OpenAI API returned error (HTTP $http_code): " . json_encode($statusResponse));
							}

							if ($elapsed >= $maxWait) {
								throw new Exception("⚠️ Timeout — run didn’t complete within {$maxWait}s.");
							}

						} while (!in_array($statusResponse['status'], ['completed', 'failed']));

						if ($statusResponse['status'] === 'failed') {
							throw new Exception("❌ Run failed: " . json_encode($statusResponse));
						}*/
						
						$maxWait   = 180; // seconds
						$interval  = 5;   // seconds
						$elapsed   = 0;

						do {
							sleep($interval);
							$elapsed += $interval;

							$ch = curl_init("https://api.openai.com/v1/threads/$thread_id/runs/$run_id");
							curl_setopt_array($ch, [
								CURLOPT_RETURNTRANSFER => true,
								CURLOPT_HTTPHEADER => [
									"Authorization: Bearer $api_key",
									"OpenAI-Beta: assistants=v2"
								],
							]);
							$response = curl_exec($ch);
							$curl_error = curl_error($ch);
							$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
							curl_close($ch);

							if ($curl_error) {
								die("❌ cURL error: $curl_error");
							}

							$data = json_decode($response, true);
							if (json_last_error() !== JSON_ERROR_NONE) {
								die("❌ JSON decode error: " . json_last_error_msg());
							}

							if ($http_code >= 400) {
								die("❌ OpenAI API error: " . $response);
							}

							//echo "⏳ Current status: " . $data['status'] . PHP_EOL;

						} while (
							in_array($data['status'], ['queued', 'in_progress', 'requires_action'])
							&& $elapsed < $maxWait
						);

						if ($data['status'] === 'completed') {
							//echo "✅ Run completed!" . PHP_EOL;
						} elseif ($data['status'] === 'failed') {
							//echo "❌ Run failed!" . PHP_EOL;
						} else {
							echo "⚠️ Timeout — run didn’t complete within {$maxWait}s. Final status: {$data['status']}" . PHP_EOL;
						}

						// 🟢 Step 5: Fetch thread messages
						$ch = curl_init("https://api.openai.com/v1/threads/$thread_id/messages");
						curl_setopt_array($ch, [
							CURLOPT_RETURNTRANSFER => true,
							CURLOPT_HTTPHEADER => [
								"Authorization: Bearer $api_key",
								"OpenAI-Beta: assistants=v2"
							],
							CURLOPT_TIMEOUT => 20
						]);
						$messagesRaw = curl_exec($ch);
						$curl_error = curl_error($ch);
						$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
						curl_close($ch);

						if ($curl_error) {
							throw new Exception("⚠️ cURL error while fetching messages: $curl_error");
						}

						$messages = json_decode($messagesRaw, true);
						if (json_last_error() !== JSON_ERROR_NONE) {
							throw new Exception("⚠️ JSON decode error: " . json_last_error_msg());
						}

						if ($http_code >= 400) {
							throw new Exception("❌ OpenAI API returned error (HTTP $http_code): " . json_encode($messages));
						}
						

						
						// 🟢 Extract final assistant message
						$chatbot_result = array();
						
						header('Content-Type: application/json');
						//echo '<pre>msg==>'; print_r($messages); die;
						if (!empty($messages['data'])) {
							foreach ($messages['data'] as $msg) {
								if ($msg['role'] === 'assistant') {
									foreach ($msg['content'] as $content) {
										if ($content['type'] === 'text') {
											//echo '<pre>content==>'; print_r($content); die;
											$chatbot_result = trim($content['text']['value']);
											break 2;
										}
									}
								}
							}
						}
						
					//	echo '<pre>chatbot_result'; print_r($chatbot_result); die;
						if (!empty($chatbot_result)) {
							
							$chatbot_response = isset($chatbot_result) ? json_decode($chatbot_result, true) : '';
				
				
				/*** need comment ***/
				/*$chatbot_response = '{"reply": "Thank you for providing the information. The trial class registration for John Thomas and Jarry Thomas in the Little Ninjas and Teen Martial Arts programs is now confirmed. We will be in touch with further details. Thank you!", "data": {"participants": [{"name": "John Thomas", "age": "3", "program_of_interest": "Little Ninjas"}, {"name": "Jarry Thomas", "age": "12", "program_of_interest": "Teen Martial Arts"}], "contact": {"full_name": "Farrah Stone", "mobile_number": "885558856584", "email": ""}}}';
				$chatbot_response = json_decode($chatbot_response, true);*/
				/*****/
				
				//echo '<pre>chatbot_response'; print_r($chatbot_response);die;
				$chatbot_trial_data = (isset($chatbot_response['data']) && !empty($chatbot_response['data'])) ? json_encode($chatbot_response['data']) : "";
				$response_text = (isset($chatbot_response['reply']) && !empty($chatbot_response['reply'])) ? $chatbot_response['reply'] : "I'm not sure how to respond to that yet.";
				
				//echo '<pre>result'; print_r($result); die;
				//$response_text = $result["choices"][0]["message"]["content"] ?? "I'm not sure how to respond to that yet.";
				setcookie("custom_response_text", $response_text, time() + 3600, "/"); // expires in 1 hour
				$response_text = str_replace(array('their website'),array('our website'),$response_text);
				$response_text = preg_replace('/【\d+:\d+†source】/', '', $response_text);
				$response_text = $this->convertMarkdownLinksToHtml($response_text);
				setcookie("custom_response_text_convertlink_final", $response_text, time() + 3600, "/");
				$response_text = $this->get_related_keywords_urls($response_text);
				
				
				$response_text = str_replace(array("\n",' visit our website'), array("</p><p>",' visit'), $response_text);
				//$response_text = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $response_text);
				$response_text = $this->linkifyAndBoldKeywords($response_text);
				
				setcookie("custom_response_text_final", $response_text, time() + 3600, "/"); // expires in 1 hour
				//$response_text = $this->convert_reponse_in_formating($response_text);
				//$response_text = $this->autoWrapParagraphs($response_text);
				$response_text = $this->breakParagraphsAvoidingUrls($response_text);
				
				$response_text = "<p>".$response_text."</p>";
				
				
				//echo '<pre>chatbot_trial_data'; print_r($chatbot_trial_data); die;
				setcookie('chatbot_user_trial_data', $chatbot_trial_data, time() + (5 * 24 * 60 * 60), "/");
				
				if(isset($chatbot_trial_data) && !empty($chatbot_trial_data)){
					$chatbot_trial_data = json_decode($chatbot_trial_data, true);
					$registrationCompleted = false;
					if(isset($chatbot_trial_data['participants']) && !empty($chatbot_trial_data['participants'])){
						foreach($chatbot_trial_data['participants'] as $participant){
							
							
							
							$program_of_interest = (isset($participant['program_of_interest']) && !empty($participant['program_of_interest'])) ? $participant['program_of_interest'] : '';
							$trial_status = (isset($participant['trial_status']) && !empty($participant['trial_status'])) ? $participant['trial_status'] : '';
							
							$mobile_number = (isset($chatbot_trial_data['contact']['mobile_number']) && !empty($chatbot_trial_data['contact']['mobile_number']) && $chatbot_trial_data['contact']['mobile_number'] != "not provided") ? $chatbot_trial_data['contact']['mobile_number'] : '';
							
							$email = (isset($chatbot_trial_data['contact']['email']) && !empty($chatbot_trial_data['contact']['email']) && $chatbot_trial_data['contact']['email'] != "not provided") ? $chatbot_trial_data['contact']['email'] : '';
							
							$full_name = (isset($chatbot_trial_data['contact']['full_name']) && !empty($chatbot_trial_data['contact']['full_name'])) ? $chatbot_trial_data['contact']['full_name'] : '';
							
							//echo 'mobile_number==>'.$mobile_number.'==>email==>'.$email.'==>trial_username==>'.$trial_username.'==>program_of_interest==>'.$program_of_interest;
							$chatbot_username = "";
							if($trial_status == "no"){
								 $this->setChatbotMode('conversation');
								$currentMode = 'conversation';
								
							}
							
							$this->db->select(array('name','location_id'));
							$user_detail = $this->query_model->getBySpecific('chatbot_users','id',$chatbot_user_id);
							
							$chatbot_username = !empty($user_detail) ? $user_detail[0]->name : '';
							$chatbot_location_id = !empty($user_detail) ? $user_detail[0]->location_id : '';
							$trial_username = (isset($participant['name']) && !empty($participant['name'])) ? $participant['name'] : $chatbot_username;
							
							
							if((!empty($mobile_number) || !empty($email)) && !empty($trial_username) && !empty($program_of_interest)){
								
									$userData = array(
													'name'=>$trial_username,
													'program_of_interest'=>$program_of_interest,
													'phone'=>$mobile_number,
													'email'=>$email,
													'is_booking_trial_offer'=>$trial_status,
													'chatbot_user_id'=>$chatbot_user_id,
													'chatbot_location_id'=>$chatbot_location_id,
												);
									//echo '<pre>userData'; print_r($userData); 			 die;
									
									 $this->setChatbotMode('conversation');
									$currentMode = 'conversation';
									unset($_COOKIE['dojo_thread_id']);
									$registrationCompleted = true;
									
									$this->updateChatbotUser($userData['phone'],$userData['email']);
									$order_id = $this->insertOptinEmailOrders($userData);
									
									
									//echo $order_id; die;
									//echo $trial_username.'====>'.$program_of_interest.'====>'.$mobile_number; die;
								}
							//echo '<pre>chatbot_response'; print_r($chatbot_response);
							//echo '<pre>chatbot_trial_data'; print_r($chatbot_trial_data); die;
						}
						
					}
					
					if ($registrationCompleted === true) {

						// ✅ 1. Reset chatbot mode
						//$this->setChatbotMode('conversation');

						// ✅ 2. CLEAR trial data completely
						/*$emptyData = [
							'participants' => [],
							'contact' => [
								'email' => '',
								'mobile_number' => ''
							]
						];

						setcookie(
							'chatbot_user_trial_data',
							json_encode($emptyData),
							time() + (5 * 24 * 60 * 60),
							'/'
						);*/

						// ✅ 3. KILL OLD THREAD (VERY IMPORTANT)
					//	setcookie('dojo_thread_id', '', time() - 3600, '/');
					//	unset($_COOKIE['dojo_thread_id']);

						// ✅ 4. OPTIONAL: mark completion timestamp
						/*setcookie(
							'chatbot_last_registration_completed',
							time(),
							time() + (30 * 24 * 60 * 60),
							'/'
						);*/
					}


				}
				
				/*if($chatbot_response['registration_complete'] ?? false){
					$this->setChatbotMode('conversation'); // permanently switch
				} else {
					$this->setChatbotMode('registration_active'); // always return to registration
				}*/
				
				//echo 'response_text===>'.$response_text; die;
				//return $response_text.'mobile_number==>'.$mobile_number.'==>email==>'.$email.'==>trial_username==>'.$trial_username.'==>program_of_interest==>'.$program_of_interest.'currentMode=>'.$currentMode;
				
				return $response_text;
							//echo 'reply====>'.$reply;
						} else {
							//echo "⚠️ No assistant message found.";
						}

					} catch (Exception $e) {
						//echo $e->getMessage();
					}

				}


			}
		//}
		//echo 'assistant_id===>'.$assistant_id; die;
		

					
	}
}

public function isExplicitInquiry($text)
{
    $keywords = [
        'safety', 'features',
        'fees', 'fee', 'price',
        'timing', 'time', 'schedule',
        'address', 'location',
        'details', 'information'
    ];

    $text = strtolower($text);

    foreach ($keywords as $word) {
        if (strpos($text, $word) !== false) {
            return true;
        }
    }
    return false;
}

/**
 * Set the chatbot mode for the current user
 * Modes: 'registration_active', 'conversation', 'conversation_temp'
 */
public function setChatbotMode($mode){
    if(empty($mode)) return false;

    // Save in cookie (30 days)
    setcookie('chatbot_mode', $mode, time() + 3600*24*30, '/');

    // Optionally, save in DB for persistent user tracking
    // $chatbot_user_id = $_COOKIE['chatbot_user_id'] ?? '';
    // if($chatbot_user_id){
    //     $this->query_model->update('chatbot_users', ['mode'=>$mode], ['id'=>$chatbot_user_id]);
    // }

    return true;
}


/**
 * Get the current chatbot mode for the user
 */
public function getChatbotMode(){
    // First check cookie
    $mode = $_COOKIE['chatbot_mode'] ?? null;

    // Optionally, check DB if cookie not found
    // $chatbot_user_id = $_COOKIE['chatbot_user_id'] ?? '';
    // if(!$mode && $chatbot_user_id){
    //     $user = $this->query_model->getBySpecific('chatbot_users','id',$chatbot_user_id);
    //     $mode = $user[0]->mode ?? null;
    // }

    return $mode;
}

// 🔹 Current chatbot mode
/*public function getChatbotMode() {
    return isset($_COOKIE['chatbot_mode']) ? $_COOKIE['chatbot_mode'] : 'registration';
}

// 🔹 Set chatbot mode
public function setChatbotMode($mode) {
    setcookie('chatbot_mode', $mode, time() + (30 * 24 * 60 * 60), '/');
}*/

// 🔹 User intent detect karega
public function detectIntent($question) {

    $question = strtolower($question);

    $registration_keywords = [
        'trial', 'register', 'registration',
        'join', 'admission', 'book class',
        'enroll', 'signup', 'sign up'
    ];

    foreach ($registration_keywords as $word) {
        if (strpos($question, $word) !== false) {
            return 'registration';
        }
    }

    return 'conversation';
}



public function get_chatbot_embedding_response_old($question){
	
	
	$result = array();
	
	$dojoAIApi = $this->query_model->getBySpecific('tbl_dojo_ai_api','id',1);
	
	if(!empty($dojoAIApi) && $dojoAIApi[0]->dojo_chatbot_type == 1 && !empty($dojoAIApi[0]->access_token) && !empty($question)){
		
		/*$user_embedding = $this->custom_functions_model->curl_chatbot_embedding($question);
		$user_embedding = !empty($user_embedding) ? json_decode($user_embedding,true) : '';
		*/
		
		$this->db->select(array('content','embedding'));
		//$this->db->where('embedding != ',null);
		$chatbot_embeddings = $this->query_model->getBySpecific('chatbot_content','published',1);
		
		$context = "";
		if(!empty($chatbot_embeddings)){
			foreach($chatbot_embeddings as $chatbot_embedding){
				$context .= $chatbot_embedding->content . "\n\n";
			}
		}
		
		/*$matches = [];
		if(!empty($chatbot_embeddings)){
			foreach($chatbot_embeddings as $chatbot_embedding){
				 $db_embedding = json_decode($chatbot_embedding->embedding);
				 $similarity = $this->cosine_similarity($user_embedding, $db_embedding);
				 $matches[] = ['content' => $chatbot_embedding->content, 'score' => $similarity];
			}
		}
		
		usort($matches, function($a, $b) {
			return $b['score'] <=> $a['score'];
		});
		
		
		$context = "";
		//$newData = array();
		for ($i = 0; $i < min(5, count($matches)); $i++) {
			if ($matches[$i]['score'] > 0.4) {
				$context .= $matches[$i]['content'] . "\n\n";
				//$newData[] = $matches[$i]['content'] . "\n\n";
			}
		}*/
		
		//$this->custom_functions_model->ask_chatgpt($question, $top_context);
		
		if($_SERVER['HTTP_HOST'] == "localhost"){
			$api_key = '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';
		}else{
			$api_key =  $dojoAIApi[0]->access_token;
		}
		
		$previous_conversations = [];
		$chatbot_user_unique_id = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
		$chatbot_user_id = (isset($_COOKIE['chatbot_user_id']) && !empty($_COOKIE['chatbot_user_id'])) ? $_COOKIE['chatbot_user_id'] : '';
		if(!empty($chatbot_user_id) && !empty($chatbot_user_unique_id)){
			
			
			//$user_exists = $this->query_model->getBySpecific('chatbot_users','unique_id',$chatbot_user_unique_id);
			
			
			//$this->db->limit(30);
			$this->db->order_by('created', 'DESC');
			$this->db->where('unique_id',$chatbot_user_unique_id);
			$last_chats = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$chatbot_user_id);
			
			
			if(!empty($last_chats)){
				
				krsort($last_chats);

				// Loop through the last chats and add each message to the conversations array
				foreach ($last_chats as $chat) {
					// Remove any HTML tags and get the plain text content
					$message_plain_text = strip_tags($chat->message);

					// Add the message to the previous conversations array
					$previous_conversations[] = [
						'role' => ($chat->sender_by == 'user') ? 'user' : 'system',
						'content' => $message_plain_text
					];
				}

				// For this example, you only need the last 3 user and 3 bot messages
				$previous_conversations = array_slice($previous_conversations, -20);
				
			}
		}
		
	 
				
			$messages = [
					[
						"role" => "system",
						"content" => $dojoAIApi[0]->chatbot_prompt . "\n\n" . $context
					]
				];

				// 2. If previous conversations exist, add them
				if (!empty($previous_conversations)) {
					$messages = array_merge($messages, $previous_conversations);
				}
				
				
				// 3. Add current user question
				$messages[] = [
					"role" => "user",
					"content" => $question
				];
				
				//echo '<pre>messages'; print_r($messages); die;

				$data = json_encode([
					//"model" => "gpt-3.5-turbo",
					"model" => "gpt-4o-mini",
					"messages" => $messages,
					"temperature" => 0.4,
					"max_tokens" => 250,
					'response_format' => [ 'type' => 'json_object' ]
	
				]);

				$ch = curl_init();

				curl_setopt($ch, CURLOPT_URL, "https://api.openai.com/v1/chat/completions");
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_POST, true);

				curl_setopt($ch, CURLOPT_HTTPHEADER, [
					"Content-Type: application/json",
					"Authorization: Bearer $api_key",
					"User-Agent: MyChatbot/1.0"
				]);

				curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

				$response = curl_exec($ch);
				$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

				if(curl_errno($ch)) {
					$error_msg = curl_error($ch);
					curl_close($ch);
					throw new Exception("cURL error: $error_msg");
				}

				curl_close($ch);

				if ($httpCode !== 200) {
					throw new Exception("OpenAI API request failed with status $httpCode: $response");
				}

				$result = json_decode($response, true);
				
				$chatbot_response = isset($result["choices"][0]["message"]["content"]) ? json_decode($result["choices"][0]["message"]["content"], true) : '';
				
				
				/*** need comment ***/
				/*$chatbot_response = '{"reply": "Thank you for providing the information. The trial class registration for John Thomas and Jarry Thomas in the Little Ninjas and Teen Martial Arts programs is now confirmed. We will be in touch with further details. Thank you!", "data": {"participants": [{"name": "John Thomas", "age": "3", "program_of_interest": "Little Ninjas"}, {"name": "Jarry Thomas", "age": "12", "program_of_interest": "Teen Martial Arts"}], "contact": {"full_name": "Farrah Stone", "mobile_number": "885558856584", "email": ""}}}';
				$chatbot_response = json_decode($chatbot_response, true);*/
				/*****/
				
				
				$chatbot_trial_data = (isset($chatbot_response['data']) && !empty($chatbot_response['data'])) ? json_encode($chatbot_response['data']) : "";
				
				
				$response_text = (isset($chatbot_response['reply']) && !empty($chatbot_response['reply'])) ? $chatbot_response['reply'] : "I'm not sure how to respond to that yet.";
				
				
				
				//echo '<pre>result'; print_r($result); die;
				//$response_text = $result["choices"][0]["message"]["content"] ?? "I'm not sure how to respond to that yet.";
				setcookie("custom_response_text", $response_text, time() + 3600, "/"); // expires in 1 hour
				$response_text = str_replace(array('their website'),array('our website'),$response_text);
				$response_text = $this->convertMarkdownLinksToHtml($response_text);
				setcookie("custom_response_text_convertlink_final", $response_text, time() + 3600, "/");
				$response_text = $this->get_related_keywords_urls($response_text);
				
				
				$response_text = str_replace(array("\n",' visit our website'), array("</p><p>",' visit'), $response_text);
				//$response_text = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $response_text);
				$response_text = $this->linkifyAndBoldKeywords($response_text);
				
				setcookie("custom_response_text_final", $response_text, time() + 3600, "/"); // expires in 1 hour
				//$response_text = $this->convert_reponse_in_formating($response_text);
				//$response_text = $this->autoWrapParagraphs($response_text);
				$response_text = $this->breakParagraphsAvoidingUrls($response_text);
				
				$response_text = "<p>".$response_text."</p>";
				
				
				
				setcookie('chatbot_user_trial_data', $chatbot_trial_data, time() + (5 * 24 * 60 * 60), "/");
				//echo '<pre>chatbot_trial_data'; print_r($chatbot_trial_data);die; 
				
				if(isset($chatbot_trial_data) && !empty($chatbot_trial_data)){
					$chatbot_trial_data = json_decode($chatbot_trial_data, true);
					
					if(isset($chatbot_trial_data['participants']) && !empty($chatbot_trial_data['participants'])){
						foreach($chatbot_trial_data['participants'] as $participant){
							
							
							$trial_username = (isset($participant['name']) && !empty($participant['name'])) ? $participant['name'] : '';
							$program_of_interest = (isset($participant['program_of_interest']) && !empty($participant['program_of_interest'])) ? $participant['program_of_interest'] : '';
							$trial_status = (isset($participant['trial_status']) && !empty($participant['trial_status'])) ? $participant['trial_status'] : '';
							
							$mobile_number = (isset($chatbot_trial_data['contact']['mobile_number']) && !empty($chatbot_trial_data['contact']['mobile_number'])) ? $chatbot_trial_data['contact']['mobile_number'] : '';
							$email = (isset($chatbot_trial_data['contact']['email']) && !empty($chatbot_trial_data['contact']['email'])) ? $chatbot_trial_data['contact']['email'] : '';
							$full_name = (isset($chatbot_trial_data['contact']['full_name']) && !empty($chatbot_trial_data['contact']['full_name'])) ? $chatbot_trial_data['contact']['full_name'] : '';
							
							
							if((!empty($mobile_number) || !empty($email)) && !empty($trial_username) && !empty($program_of_interest)){
							//echo '<pre>chatbot_trial_data'; print_r($chatbot_trial_data); die;
									$userData = array(
													'name'=>$trial_username,
													'program_of_interest'=>$program_of_interest,
													'phone'=>$mobile_number,
													'email'=>$email,
													'is_booking_trial_offer'=>$trial_status,
												);
									//echo '<pre>userData'; print_r($userData); 			 die;
									$this->updateChatbotUser($userData['phone']);
									$order_id = $this->insertOptinEmailOrders($userData);
									
									//echo $order_id; die;
									//echo $trial_username.'====>'.$program_of_interest.'====>'.$mobile_number; die;
								}
							
						}
						
					}
					
				}
				
				return $response_text;

					
	}
}


public function updateChatbotUser($mobile_number = "", $email = ""){
	
	$chatbot_user_unique_id = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
	
	if(!empty($chatbot_user_unique_id) && (!empty($mobile_number) || !empty($email))){
		
		$updateData = [];
		$updateData['current_info_step'] = 'complete';
		$updateData['phone'] = $mobile_number;
		$updateData['email'] = $email;
		$this->query_model->updateData('chatbot_users', 'unique_id', $chatbot_user_unique_id, $updateData);
		
	}
	
	return $chatbot_user_unique_id;
}

public function insertOptinEmailOrders($userData = array()){
	
	
	//$userData = array('name'=>'Shirley Gregory2','program_of_interest'=>'Junior Kids Judo','phone'=>'(669) 696-9196','email'=>'developertest085@gmail.com','is_booking_trial_offer'=> 'yes');
	
	//echo '<pre>userData'; print_r($userData);
	$order_id = "";
	if(!empty($userData)){ 
		$this->db->select(array('id'));
		$main_location = $this->query_model->getBySpecific('tblcontact','main_location',1);
		
		$is_booking_trial_offer = (isset($userData['is_booking_trial_offer']) && !empty($userData['is_booking_trial_offer'])) ? strtolower($userData['is_booking_trial_offer']) : '';
		
		$program_name = (isset($userData['program_of_interest']) && !empty($userData['program_of_interest'])) ? trim($userData['program_of_interest']) : '';
		
		$program_id = 0;
		$trial_offer_cat_id = 0;
		$trial_offer_id = 0;
		if(!empty($program_name)){
			$this->db->select(array('id','program','connect_trial_offer_id'));
			$prorgam_detail = $this->query_model->getBySpecific('tblprogram','program',$program_name);
			
			$program_id = !empty($prorgam_detail) ? $prorgam_detail[0]->id : 0;
			$trial_offer_cat_id = !empty($prorgam_detail) ? $prorgam_detail[0]->connect_trial_offer_id : 0;
		}
		
		if(!empty($trial_offer_cat_id) && $is_booking_trial_offer == 'yes'){
			$this->db->select(array('id','name'));
			$trial_offer_category = $this->query_model->getBySpecific('tbl_onlinespecial_categories','id',$trial_offer_cat_id);
			
			if(!empty($trial_offer_category)){
				
				$this->db->select(array('id','title'));
				$this->db->limit(1);
				$this->db->where('published',1);
				$this->db->where('trial',0);
				$trial_offer_detail =  $this->query_model->getBySpecific('tblspecialoffer','cat_id',$trial_offer_category[0]->id);
				
				$trial_offer_id = !empty($trial_offer_detail) ? $trial_offer_detail[0]->id : 0;
			}
		}
		
		$chatbot_user_id = !empty($userData['chatbot_user_id']) ? $userData['chatbot_user_id'] : '';
		$chatbot_location_id = !empty($userData['chatbot_location_id']) ? $userData['chatbot_location_id'] : $main_location[0]->id;
		$name = !empty($userData['name']) ? $userData['name'] : '';
		$email = !empty($userData['email']) ? $userData['email'] : '';
		$phone = $this->convert_phone_number_masking($userData['phone']);
		
		
		//$this->db->select('id');
		$this->db->where('name', $name);
		$this->db->where('chatbot_user_id', $chatbot_user_id);
		$this->db->where('lead_source', 'chatbot');
		/*$this->db->group_start() // Start a group for the OR condition
				 ->where('phone', $phone) // Check phone
				 ->or_where('email', $email) // OR check email
				 ->group_end(); // End the group*/
		$order_exist = $this->query_model->getBySpecific('tblorders', 'lead_source', 'chatbot');

		if(empty($order_exist)){
			
			$insertOder = array();
			$insertOder['name'] = $name;
			$insertOder['phone'] = $phone;
			$insertOder['email'] = $email;
			$insertOder['lead_source'] = 'chatbot';
			$insertOder['location_id'] = $chatbot_location_id;
			$insertOder['program_id'] = $program_id;
			$insertOder['chatbot_user_id'] = $chatbot_user_id;
			
			if(!empty($trial_offer_id)){
				$insertOder['trial_id'] = $trial_offer_id;
				$insertOder['trial_cat_id'] = $trial_offer_cat_id;
				$insertOder['trans_status'] = 'Success';
				$insertOder['offer_type'] = 'Free';
			}
			
			$insertOder['kanban_status_id'] = 1;
			$insertOder['created'] = date('Y-m-d H:i');
			$insertOder['updated_at'] = date('Y-m-d H:i');
			
			
			$this->query_model->insertData('tblorders', $insertOder);
			
			$order_id = $this->db->insert_id();
			
			if(!empty($trial_offer_id)  && $is_booking_trial_offer == 'yes'){
				$intro_booked_status_id = $this->query_model->getKanbanIntroBookedStatusId();
				$updateData = array('kanban_status_id'=>$intro_booked_status_id);
				$this->query_model->updateData('tblorders', 'id', $order_id , $updateData);
				
			}else{
				
				$updateData = array('kanban_status_id'=> 1 );
				$this->query_model->updateData('tblorders', 'id', $order_id , $updateData);
			}
			
			if(!empty($phone)){
				//$this->send_twilio_msg_on_chatbot_order($order_id,$is_booking_trial_offer);
			}
			
			if(!empty($email)){
				//$this->send_mail_on_chatbot_order($order_id,$is_booking_trial_offer);
			}
			//echo 'new==>';
		}else{
			$updateOder = array();
			$updateOder['phone'] = $phone;
			$updateOder['email'] = $email;
			$updateOder['updated_at'] = date('Y-m-d H:i');
			$this->query_model->updateData('tblorders','id',$order_exist[0]->id, $updateOder);
			$order_id = $order_exist[0]->id;
		}
		
	}
	//echo $order_id; die;
	return $order_id;
}

 function breakParagraphsAvoidingUrls($html){
	if (stripos($html, '<p>') !== false) {
		return $html;
	}
	
	 // Step 1: Extract URLs and replace with placeholders
   /* preg_match_all('/href="([^"]+)"/i', $html, $matches);
    $urls = $matches[1];
    
    $placeholders = [];
    foreach ($urls as $i => $url) {
        $placeholder = "%%URL_PLACEHOLDER_$i%%";
        $placeholders[$placeholder] = $url;
        // Replace URL in href attribute temporarily
        $html = str_replace('href="'.$url.'"', 'href="'.$placeholder.'"', $html);
    }
    
    // Step 2: Replace periods with closing and opening p tags, but keep the period at end
    // Add a period before </p> so sentences keep the dot
    // We only replace periods that are followed by a space or end of string (to avoid decimals, etc.)
    $html = preg_replace('/\.(\s|$)/', '.</p><p>', $html);

    // Step 3: Restore URLs from placeholders
    foreach ($placeholders as $placeholder => $url) {
        $html = str_replace($placeholder, $url, $html);
    }

    // Step 4: Wrap the whole string inside <p> ... </p> and fix double tags if any
    // Remove any trailing <p> or leading </p> that might be broken
    $html = '<p>' . trim($html) . '</p>';
    
    // Clean up any possible <p></p> double tags
    $html = preg_replace('/<\/p><p>\s*<\/p><p>/', '</p><p>', $html);*/
    
	$html = str_replace('- ', '</p><p> -',$html);
    return $html;
}



public function test_fun(){
	$html = "For <a href='test.com'>adult programs</a>, we offer: - **Adult Martial Arts**: Designed for adults aged 18 and above, focusing on fitness and self-defense. You can learn more about this program here. - **Krav Maga**: A self-defense program for adults 18 and above, teaching real-world protection skills. Discover more about this program here.Feel free to explore these programs to find the best fit for you!";
	
	//echo $this->linkifyAndBoldKeywords($html);
}

function linkifyBoldPrograms($text) {
	
	$keywords = $this->get_related_keywords();
	//echo '<pre>keywords'; print_r($keywords); die;
	
    return preg_replace_callback('/\*\*(.*?)\*\*/', function($matches) use ($keywords) {
        $title = trim($matches[1]);

       if (array_key_exists(trim($title), $keywords)) {
            $url = $keywords[$title];
            return '<a href="' . htmlspecialchars($url) . '"><strong>' . htmlspecialchars($title) . '</strong></a>';
        } else {
            return '<strong>' . htmlspecialchars($title) . '</strong>';
        }
    }, $text);
}

function linkifyKeywords($text) {
    $keywords = $this->get_related_keywords();

    foreach ($keywords as $keyword => $url) {
        // Escape keyword for regex
        $escapedKeyword = preg_quote($keyword, '/');

        // Replace only if it's not inside an anchor tag already
        $text = preg_replace_callback(
            '/(?!<[^>]*?)(\b' . $escapedKeyword . '\b)(?![^<]*?>)/i',
            function ($matches) use ($keyword, $url) {
                return '<a href="' . htmlspecialchars($url) . '">' . htmlspecialchars($matches[1]) . '</a>';
            },
            $text
        );
    }

    return $text;
}

function linkifyAndBoldKeywords($text) {
    $keywords = $this->get_related_keywords();

    // Step 1: Replace markdown-style bold (**text**) with <strong>text</strong>
    $text = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);

    // Step 2: Loop through each keyword and replace only if NOT already inside <a> tag
    foreach ($keywords as $keyword => $url) {
        $escapedKeyword = preg_quote($keyword, '/');

        // Match keyword not inside an anchor tag
        $text = preg_replace_callback(
            '/(<a[^>]*>.*?<\/a>)|(\b' . $escapedKeyword . '\b)/i',
            function ($matches) use ($keyword, $url) {
                // If it's inside <a>, return as-is
                if (!empty($matches[1])) {
                    return $matches[1]; // already a link, don't touch
                }

                // Otherwise, wrap keyword with <a>
                return '<a href="' . htmlspecialchars($url) . '">' . htmlspecialchars($matches[2]) . '</a>';
            },
            $text
        );
    }

    return $text;
}



public function autoWrapParagraphs($html) {
	
	if (stripos($html, '<p>') !== false) {
		
      $output = '';

		// Step 2: Extract intro text
		if (preg_match('/^(.*?)(?=-\s*[A-Za-z])/', $html, $matches)) {
			$intro = trim($matches[1]);
			$html = trim(substr($html, strlen($matches[0])));
			$output .= "<p>$intro</p>\n";
		}

		// Step 3: Split by dash followed by a space and capital letter (start of program)
		$blocks = preg_split('/-\s+(?=[A-Z])/', $html);

		foreach ($blocks as $block) {
			$block = trim($block);
			if (empty($block)) continue;

			// Step 4: Extract program name (before colon) and bold it
			if (preg_match('/^([^:]+):(.+)/', $block, $m)) {
				$title = '<strong>' . trim($m[1]) . '</strong>';
				$content = trim($m[2]);
				$output .= "<p>$title: $content</p>\n";
			} else {
				// fallback (no colon found)
				$output .= "<p>$block</p>\n";
			}
		}
		return $output;
    }else{
		return $html;
	}
	
}


public function convert_reponse_in_formating($response_text){
		// Step 1: Split into sentences or sections based on "- " pattern (for items)
		$parts = preg_split('/(?=- )/', $response_text);

		// Step 2: Loop through each part and format
		$formattedParts = [];

		foreach ($parts as $index => $part) {
			$part = trim($part);

			// First line (non-list) — just wrap in <p>
			if ($index === 0 && strpos($part, '- ') !== 0) {
				$formattedParts[] = "<p>{$part}</p>";
				continue;
			}

			// List item (e.g., "- Krav Maga: ...")
			if (preg_match('/^- ([^:]+):(.*)$/', $part, $matches)) {
				/*$programName = trim($matches[1]);
				$description = trim($matches[2]);
				$formattedParts[] = "<p><strong>{$programName}:</strong> {$description}</p>";*/
				$formattedParts[] = "<p>{$part}</p>";
			} else {
				// Fallback: just wrap in <p>
				$formattedParts[] = "<p>{$part}</p>";
			}
		}

		// Step 3: Join all parts into final HTML string
		$response_text = implode("\n", $formattedParts);

		return $response_text;
}

function convertMarkdownLinksToHtml($text) {
    return preg_replace_callback(
        '/\[(.*?)\]\((https?:\/\/[^\s]+)\)/',
        function ($matches) {
            $label = htmlspecialchars($matches[1]);
            $url = htmlspecialchars($matches[2]);
            return "<a href='$url'>$label</a>";
        },
        $text
    );
}
	
public  function get_basic_responses($userInput){
	
    $shortForms = [
		// Greetings
		"hello" => "Hello #username! How can I assist you today?",
		"hi" => "Hi #username! How can I assist you today?",
		"hey" => "Hey #username! How can I assist you today?",
		"good morning" => "Good morning #username! How can I help you?",
		"good afternoon" => "Good afternoon #username! What can I do for you?",
		"good evening" => "Good evening #username! Need any assistance?",
		"how are you" => "I'm just a bot, but I'm here to help!",
		"is anyone there" => "Yes, I'm here and ready to assist.",
		"are you available" => "Yes, I’m available to help.",
		"are you online" => "Absolutely! I'm online and ready.",

		// Identity
		"who are you" => "I'm your virtual assistant, here to help you.",
		"what is your name" => "You can call me your assistant chatbot.",
		"who made you" => "I was developed by a team of skilled developers.",
		"are you human" => "No, I’m an AI assistant designed to help you.",
		"can you talk" => "I respond through text, but I can understand you!",
		"do you have a name" => "You can simply call me Assistant.",

		// Assistance
		"help" => "Sure! Let me know how I can help you today.",
		"what can you do" => "I can help answer questions regarding #schoolname and assist with your needs.",
		"how do you work" => "I analyze your message and respond accordingly.",
		"how to use this" => "Just type your message and I'll take care of the rest.",

		// Gratitude
		"thank you" => "You're welcome! Glad to be of service.",
		"thanks" => "Anytime! 😊",
		"thanks a lot" => "You're very welcome!",
		"thank you so much" => "Happy to help!",
		"thank you very much" => "It’s my pleasure!",
		"much appreciated" => "Glad I could help!",
		"i appreciate you" => "Appreciation received! 😊",
		"appreciate it" => "No problem at all!",
		"you helped me a lot" => "That's what I'm here for!",

		// Farewell
		"bye" => "Goodbye #username! Have a great day.",
		"goodbye" => "Take care! See you next time.",
		"see you" => "Looking forward to our next chat.",
		"talk to you later" => "Sure, talk soon!",
		"gotta go" => "Alright! Feel free to return anytime.",
		"farewell" => "Farewell! Wishing you the best.",
		"take care" => "You too! Take care.",
		"good night" => "Good night! Sleep well.",
		"exit" => "Closing chat. Come back anytime.",
		"logging off" => "Logging off. Talk to you later!",

		// Misc
		"okay" => "Okay! Let me know if you need anything else.",
		"language" => "Could you please specify the language you're referring to?",
		
		"ty" => "Thank you, #username!",
		"gm" => "Good morning, #username!",
		"ttyl" => "Talk to you later, #username!",
		"gn" => "Good night, #username!",
		"gdnite" => "Good night, #username!",
		"tc" => "take care",
		"hru" => "I'm just a bot, but I'm here to help!",
		
	];

  
	$userInput = strtolower(trim(str_replace(['?', '.', ','], '', $userInput)));
	$replacements = [
        " r " => " are ",
        " u " => " you ",
        " r u" => " are you",  // Also handle combinations
        "how r u" => "how are you",
        "hw r u" => "how are you"
    ];
	
	foreach ($replacements as $key => $value) {
        $userInput = str_replace($key, $value, ' '.$userInput.' ');
		$userInput = trim($userInput);
    }
	
    // After normalization
    if (array_key_exists($userInput, $shortForms)) {
        return $shortForms[$userInput];
    }
	
	return null;
}





public function get_similarity($a, $b){
	
    $longer = strlen($a) > strlen($b) ? $a : $b;
    $shorter = $longer === $a ? $b : $a;
    $longerLength = strlen($longer);
    if ($longerLength === 0) return 1.0;

    $sameCount = 0;
    for ($i = 0; $i < strlen($shorter); $i++) {
        if (isset($longer[$i]) && $shorter[$i] === $longer[$i]) {
            $sameCount++;
        }
    }

    return $sameCount / $longerLength;
}


/*public function history(){
	
	header('Content-Type: application/json');

    // Get the raw POST data
    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);
	
	if(isset($data['action']) && $data['action'] == "get_history"){
		
		$chatbot_user_id = (isset($data['chatbot_user_id']) && !empty($data['chatbot_user_id'])) ? $data['chatbot_user_id'] : '';
		
		if(!empty($chatbot_user_id)){
			$user_chat_records = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$chatbot_user_id);
			
			if(!empty($user_chat_records)){
				$convertedHistory = [];

				foreach ($user_chat_records as $record) {
					$convertedHistory[] = [
						'role' => $record->sender_by === 'user' ? 'user' : 'model',
						'parts' => [['text' => $record->message]],
					];
				}

				echo json_encode(['history' => $convertedHistory]);
			}
			
		}else{
			
		}
		
	}
}*/



public function history(){
	
			
	header('Content-Type: application/json');

    // Get the raw POST data
    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);
	
	if(isset($data['action']) && $data['action'] == "get_history"){
		
		$chatbot_user_id = (isset($data['chatbot_user_id']) && !empty($data['chatbot_user_id'])) ? $data['chatbot_user_id'] : '';
		$unique_id = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
		if(!empty($chatbot_user_id) && !empty($unique_id)){
			
			$user_timezone = $this->getUserTimeZone();
			date_default_timezone_set($user_timezone);
			
			/**** insert welcome back message *****/
			
			$this->getAndInsertWelcomeBackMsg($chatbot_user_id,$unique_id);
			
			/******* code end here **********/
	
			$this->db->select('created');
			$this->db->group_by('DATE(created)');  // This groups by date only
			$this->db->order_by('created', 'ASC');  // This sorts by 'created' in descending order
			$this->db->where('unique_id',$unique_id);
			$user_chat_dates = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$chatbot_user_id);
			
			$convertedHistory = [];
			
			if(!empty($user_chat_dates)){
				
				foreach($user_chat_dates as $user_chat_date){
					$chat_date = date('Y-m-d',strtotime($user_chat_date->created));
					
					$this->db->order_by('created', 'ASC');
					$this->db->where('DATE(created)', $chat_date);
					$this->db->where('unique_id',$unique_id);
					$user_chat_records = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$chatbot_user_id);
					
					if(!empty($user_chat_records)){
						
						foreach ($user_chat_records as $record) {
							
							$msg_time = date('h:i A', strtotime($record->created));

							// Add record to the groupedByDate array
							$convertedHistory[$chat_date]['msg_date'] =  date('l, M d, Y', strtotime($chat_date));
							$convertedHistory[$chat_date]['messages'][] = [
								'role' => $record->sender_by === 'user' ? 'user' : 'model',
								'parts' => [['text' => $record->message, 'msg_time' => $msg_time, 'created' => $record->created, 'id' => $record->id]],
							];
						}
						
					}
				}
				
			}
		
			echo json_encode(['history' => $convertedHistory]);
		}
		
	}
	

}


public function update_chatbot_user_info(){
	$user_timezone = $this->getUserTimeZone();
    date_default_timezone_set($user_timezone);
	
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	$name = (isset($_POST['chatbot_username']) && !empty($_POST['chatbot_username'])) ? $_POST['chatbot_username'] : '';
	$location_id = (isset($_POST['chatbot_location']) && !empty($_POST['chatbot_location'])) ? $_POST['chatbot_location'] : '';
	
	$result = array();
	$result['res'] = 0;
	if (!isset($_COOKIE['chatbot_user_id'])) {
		if($action == "user_info" && !empty($name)){
			
			
			
			$this->db->where("id", 1);
			$multi_location = $this->query_model->getbyTable("tblconfigcalendar");
			
			$this->db->select(array('id','name'));
			$this->db->where("published", 1);
			$this->db->where("main_location", 1);
			$mainLocation = $this->query_model->getbyTable("tblcontact");
			
			$selected_location_id = $mainLocation[0]->id;
			//echo '<br/>selected_location_id===>'.$selected_location_id;
			if($multi_location[0]->field_value == 1){
				if(!empty($location_id)){
					$this->db->select(array('id','name'));
					$this->db->where("published", 1);
					$this->db->where("id", $location_id);
					$this->db->where("location_type", 'regular_link');
					$location_detail = $this->query_model->getbyTable("tblcontact");
					
					if(!empty($location_detail)){
						$selected_location_id = $location_detail[0]->id;
					}
				}
			}
			//echo '<br/>selected_location_id 222===>'.$selected_location_id; die;
			$ip_address_result = $this->getCleantalkIpInfo();
			
			if($ip_address_result['res'] == 0){
				$result['res'] = 2;
				echo json_encode($result); exit;
			}
			
			$chatbot_user_id = $this->getChatBotUserFromIpAddress($name,$selected_location_id);

			setcookie('chatbot_user_id', $chatbot_user_id, time() + (5 * 24 * 60 * 60), "/");
			
			
			$user_exists = $this->query_model->getBySpecific('chatbot_users','id',$chatbot_user_id);
			if(!empty($user_exists)){
				$this->db->select('title');
				$setting_site = $this->query_model->getByTable('tblsite');
				
				$username = !empty($user_exists[0]->name) ? $user_exists[0]->name : 'there';
				
				$insertData = array();
				$insertData['user_id'] = $chatbot_user_id;
				//$insertData['message'] = 'Awesome '.$username." ! I'm here to help you find the perfect martial arts program. What brings you to us today?";
				$insertData['message'] = "<p><strong>Awesome $username!</strong> 🥋</p>
					<p>I'm here to help you find the perfect martial arts program. What brings you to us today?</p>
					<p>🧒 <strong>Kids Classes</strong> - Build confidence & discipline</p>
					<p>👊 <strong>Adult Training</strong> - Get fit, learn self-defense, relieve stress</p>
					<p> ❓ <strong>Something else?</strong> Just ask - I'm here to help!</p>";
				$insertData['created'] = date('Y-m-d H:i:s',strtotime('-1 minute'));
				$insertData['sender_by'] = 'bot';
				$insertData['unique_id'] = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
				
				
				$this->query_model->insertData('chatbot_user_messages', $insertData);

			}
			
			$result['res'] = 1;
		}
	}
	
	echo json_encode($result); exit;
}


public function getCleantalkIpInfo(){
	
	$result = array();
	$result['res'] = 1;
	
	$client_ip_address = ($_SERVER['HTTP_HOST'] == "localhost") ? '66.249.66.72' : $_SERVER['REMOTE_ADDR'];
		
	$this->db->select('allow_countries');
	$allow_countries = $this->query_model->getbyTable("tblsite");
	
	if($allow_countries[0]->allow_countries == 1){
		
		$spam_check_api = $this->query_model->getbyTable("tbl_spam_api");
		
		if(!empty($spam_check_api) && $spam_check_api[0]->type == 1 ){
			
			$url = "https://api.cleantalk.org/?method_name=spam_check&auth_key=".$spam_check_api[0]->api_key."&ip=".$client_ip_address;
				//echo $url; die;	
				$request = curl_init($url); // initiate curl object
				curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
				curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
				
				curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
				curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
				curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

				$response = (string)curl_exec($request); // execute curl post and store results in $response
				$error_msg = curl_error($request);
				curl_close($request); // close curl object
				
				
				if(!empty($response)){
					
					$response_data = json_decode($response, true);
					
					if(isset($response_data['data'][$client_ip_address]) && !empty($response_data['data'][$client_ip_address])){
						if(isset($response_data['data'][$client_ip_address]['country']) && !empty($response_data['data'][$client_ip_address]['country'])){
							$country_detail = $this->query_model->getCountryPhoneCode($response_data['data'][$client_ip_address]['country'],'clean_talk');
							
							if(!empty($country_detail)){
								$client_country_name = strtolower($country_detail);
								//echo '<pre>client_country_name'; print_r($client_country_name);
								
									$this->db->where('status',1);
									$countries = $this->query_model->getbyTable("tbl_countries");
									$countryArr = array();
									if(!empty($countries)){
										foreach($countries as $country_data){
											$countryArr[$country_data->id] = strtolower($country_data->country_name);
										}
									}
								
									if(!empty($countryArr)){
										if(in_array($client_country_name,$countryArr)){
											// write some code here
											
										}else{
											$result['res'] = 0;
										}
									}
									
							
							}
						}
					}
				}
			}
		}
		
	return $result;
}




public function getUserTimeZone(){
	
	$user_timezone = (isset($_COOKIE['user_timezone']) && !empty($_COOKIE['user_timezone'])) ? $_COOKIE['user_timezone'] : $this->query_model->getCurrentDateTimeZone();
	
	return $user_timezone;
}


public function getAndInsertWelcomeBackMsg($chatbot_user_id, $chatbot_user_unique_id){
	
	$user_timezone = $this->getUserTimeZone();
    date_default_timezone_set($user_timezone);
	
	$two_hours_ago = date('Y-m-d H:i:s', strtotime('-2 hours'));
				
	$this->db->limit(1);
	$this->db->order_by('created', 'DESC');
	$this->db->where('unique_id',$chatbot_user_unique_id);
	$this->db->where('created >=', $two_hours_ago);
	$chatbot_last_message = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$chatbot_user_id);
	
	if(empty($chatbot_last_message)){
		$user_exists = $this->query_model->getBySpecific('chatbot_users','id',$chatbot_user_id);
		if(!empty($user_exists)){
			$this->db->limit(2);
			$this->db->order_by('created', 'DESC');
			$this->db->where('unique_id',$chatbot_user_unique_id);
			$last_chats = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$chatbot_user_id);
		
			if(!empty($last_chats) && count($last_chats) >= 2){
					
					$this->db->select('title');
					$setting_site = $this->query_model->getByTable('tblsite');
					
					$username = !empty($user_exists[0]->name) ? $user_exists[0]->name : 'there';
					
					$insertData = array();
					$insertData['user_id'] = $chatbot_user_id;
					//$insertData['message'] = 'Welcome back '.$username."! How can I assist you today?";
					$insertData['message'] = "<p>Welcome back <strong>$username</strong>! How can I assist you today?</p>";
					$insertData['created'] = date('Y-m-d H:i:s');
					$insertData['sender_by'] = 'bot';
					$insertData['unique_id'] = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
					
					
					$this->query_model->insertData('chatbot_user_messages', $insertData);
					
				}
		}
	}
}


public function get_related_keywords(){
	
	$this->db->where('record_type != ','custom_contents');
	$this->db->select(array('record_type','record_id','cat_id'));
	$chatbot_contents = $this->query_model->getBySpecific('chatbot_content','request_type','automatically');
	
	$keywords = array();
	if(!empty($chatbot_contents)){
		
		$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
		$program_slug = $program_slug[0]->slug;
		
		$isUniqueTrial = $this->query_model->isTrialOfferUnique();
		$site_currency_type = $this->query_model->getSiteCurrencyType();
		
		$trial_offer_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$trial_offer_slug = $trial_offer_slug[0]->slug;
		
		
		foreach($chatbot_contents as $k => $chatbot_content){
			
			if($chatbot_content->record_type == "program_cat"){
				
				$this->db->select(array('cat_name','cat_slug'));
				$this->db->where("cat_id", $chatbot_content->record_id);
				$program_cat = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
				
				if(!empty($program_cat)){
					$keywords[$program_cat[0]->cat_name] = base_url().$program_slug.'/'.$program_cat[0]->cat_slug;
				}
				
			}elseif($chatbot_content->record_type == "program"){
				$this->db->select(array('id','program','program_slug','category'));
				$program = $this->query_model->getBySpecific('tblprogram','id',$chatbot_content->record_id);
				
				if(!empty($program)){
					if(!empty($program[0]->category)){
						$this->db->select(array('cat_name','cat_slug'));
						$this->db->where("cat_id", $program[0]->category);
						$program_cat = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
						$cat_slug = !empty($program_cat) ? $program_cat[0]->cat_slug : '';
						
						$keywords[$program[0]->program] = base_url().$program_slug.'/'.$cat_slug.'/'.$program[0]->program_slug;
					}
				}
			}elseif($chatbot_content->record_type == "trial_offer_cat"){
				
				$this->db->select(array('id','name','slug'));
				if($isUniqueTrial == "unique_"){
					$this->db->where("type", 'unique_trial_box');
				}
				$this->db->where("id", $chatbot_content->record_id);
				$trial_category = $this->query_model->getbyTable('tbl_'.$isUniqueTrial.'onlinespecial_categories');
				
				if(!empty($trial_category)){
					$keywords[$trial_category[0]->name.' Trial Offer'] = base_url().$trial_offer_slug.'/'.$trial_category[0]->slug;
				}
				
			}elseif($chatbot_content->record_type == "location"){
				
			}
		}
		
		return $keywords;
	}
}
public function get_related_keywords_urls($answer = "") {
   // $answer = 'Apex Martial Arts offers a Summer Camp program for kids aged 3 to 12. Its a fun-filled experience with activities that help develop life skills. To learn more and book your childs most exciting summer ever, clicking here Click here</a>. Im sending you the link to book your FREE trial class - page here no strings attached! Just </a>.';

    if (!empty($answer)) {
        if (stripos($answer, '<a') !== false) {
            // Anchor tag already exists, skip processing
            return $answer;
        }
		
		$answer = str_replace(array('clicking here: Click here','clicking here Click here'),array('Click here','Click here'),$answer);
       
	   $keywordMap = $this->get_related_keywords();
		if(empty($keywordMap)){
			return $answer;
		}
		
		
        $foundKeywords = [];

        foreach ($keywordMap as $keyword => $url) {
            $offset = 0;
            $lowerAnswer = strtolower($answer);
            $lowerKeyword = strtolower($keyword);

            while (($pos = strpos($lowerAnswer, $lowerKeyword, $offset)) !== false) {
                $foundKeywords[] = [
                    'keyword' => $keyword,
                    'url'     => $url,
                    'position'=> $pos
                ];
                $offset = $pos + strlen($keyword);
            }
        }

        // Sort by position (so replacements don't mess up indexes)
        usort($foundKeywords, function($a, $b) {
            return $a['position'] - $b['position'];
        });

        // Match multiple phrases (case-insensitive)
        $phrases = ['click here', 'clicking here', 'page here'];
        $matches = [];

        foreach ($phrases as $phrase) {
            if (preg_match_all('/' . preg_quote($phrase, '/') . '/i', $answer, $found, PREG_OFFSET_CAPTURE)) {
                $matches = array_merge($matches, $found[0]);
            }
        }

        // Sort by position to process safely
        usort($matches, function($a, $b) {
            return $a[1] - $b[1];
        });

        // Replace matches with links to nearest keywords
        $offsetAdjustment = 0;
        foreach ($matches as $match) {
            $clickText = $match[0];
            $clickPos = $match[1] + $offsetAdjustment;

            $nearestKeyword = null;
            $nearestDistance = PHP_INT_MAX;

            foreach ($foundKeywords as $kw) {
                $distance = abs($kw['position'] - $clickPos);
                if ($distance < $nearestDistance) {
                    $nearestDistance = $distance;
                    $nearestKeyword = $kw;
                }
            }

            if ($nearestKeyword) {
                $link = '<a href="' . htmlspecialchars($nearestKeyword['url'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($clickText, ENT_QUOTES, 'UTF-8') . '</a>';
                $answer = substr_replace($answer, $link, $clickPos, strlen($clickText));
                $offsetAdjustment += strlen($link) - strlen($clickText);
            }
        }
    }
	
	//echo $answer; die;
    return $answer;
}


public function send_twilio_msg_on_chatbot_order($order_id = "",$is_booking_trial_offer = ""){
	
	//$order_id = 2636;
	
	if(!empty($order_id)){
		
		$orderDetail = $this->query_model->getBySpecific('tblorders','id',$order_id);
		
	
		if(!empty($orderDetail)){
			
			$orderDetail = $orderDetail[0];
			//echo '<pre>orderDetail'; print_r($orderDetail); die;
			
			if(!empty($orderDetail->trial_id) && $orderDetail->offer_type == "Free"){
				$page_url = '/starttrial/buyspecial';
				$is_free_trial = 1;
			}else{
				$page_url = '/starttrial/buyspecial';
				$is_free_trial = 0;
			}
				$postData = array(
							'name' => $orderDetail->name,
							'last_name' => '',
							'form_email_2' => $orderDetail->email,
							'phone' => $orderDetail->phone,
							'location_id' => $orderDetail->location_id,
							'program_id' => $orderDetail->program_id,
							'trial_offer_cat_id' => $orderDetail->trial_cat_id,
							'trial_id' => $orderDetail->trial_id,
							'page_url' => $page_url,
							'is_free_trial' => $is_free_trial,
							);
				//echo '<pre>postData'; print_r($postData); die;
				
				$leadTypeArr = array('lead_type'=>'opt_in_form','lead_id'=>$order_id);
				$this->query_model->sendChatbotOrderMsgFromTwilioChatApi($postData, $leadTypeArr);
			
			
		}
	}	
	
}


public function send_mail_on_chatbot_order($order_id = "",$is_booking_trial_offer = ""){
	
	//$order_id = 2638;
	
	if(!empty($order_id)){
		
		$orderDetail = $this->query_model->getBySpecific('tblorders','id',$order_id);
		
	
		if(!empty($orderDetail)){
			
			$orderDetail = $orderDetail[0];
			
			if(!empty($orderDetail->trial_id) && $orderDetail->offer_type == "Free"){
				$page_url = '/starttrial/buyspecial';
				$is_free_trial = 1;
			}else{
				$page_url = '/starttrial/buyspecial';
				$is_free_trial = 0;
			}
			
			$this->db->select(array('id','program','category'));
			$prorgam_detail = $this->query_model->getBySpecific('tblprogram','id',$orderDetail->program_id);
			
			if(!empty($prorgam_detail)){
				$this->db->select(array('cat_name'));
				$cat_detail =  $this->query_model->getBySpecific('tblcategory','cat_id',$prorgam_detail[0]->category);
				
				$program_cat_name = !empty($cat_detail) ? $cat_detail[0]->cat_name : '';
			//	$program_cat_name = "adult";
				$mail_flow_type = "children";
				if(!empty($program_cat_name)){
					if (stripos($program_cat_name, 'children') !== false || stripos($program_cat_name, 'child') !== false || stripos($program_cat_name, 'kid') !== false) {
						$mail_flow_type = "children";
					} elseif (stripos($program_cat_name, 'adult') !== false) {
						$mail_flow_type = "adult";
					}
					
				$check_active_email_api = $this->query_model->checkActiveEmailApi();
				$flow_table_name = (isset($check_active_email_api['flow_table_name']) && !empty($check_active_email_api['flow_table_name'])) ? $check_active_email_api['flow_table_name'] : '';
				
				
				$this->db->limit(1);
				$this->db->order_by('id','asc');
				$this->db->like('title', $mail_flow_type);
				$mail_flow_detail = $this->query_model->getBySpecific($flow_table_name,'status',1);
				
					if(!empty($mail_flow_detail)){
						
						$postData = array(
								'name' => $orderDetail->name,
								'last_name' => '',
								'form_email_2' => $orderDetail->email,
								'phone' => $orderDetail->phone,
								'location_id' => $orderDetail->location_id,
								'program_id' => $orderDetail->program_id,
								'trial_offer_cat_id' => 0,
								'trial_id' =>0,
								'page_url' => $page_url,
								'mail_flow_type' => $mail_flow_type,
								'is_free_trial' => $is_free_trial,
								'sparkpost_mail_flow_id' => $mail_flow_detail[0]->id,
								);
					
						
						$leadTypeArr = array('lead_type'=>'opt_in_form','lead_id'=>$order_id);
						$this->query_model->sendChatbotOrderEmailFromSparkpostApi($postData, $leadTypeArr);
					}
					
					
				}
				
			}
			
			/*if(!empty($orderDetail->trial_id) && $orderDetail->offer_type == "Free"){
				$page_url = '/starttrial/buyspecial';
				$is_free_trial = 1;
			}else{
				$page_url = '/starttrial/buyspecial';
				$is_free_trial = 0;
			}*/
			
				
			
			
		}
	}	
	
}


}
