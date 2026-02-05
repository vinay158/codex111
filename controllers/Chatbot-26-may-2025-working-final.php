<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Chatbot extends CI_Controller {
	
/*public function ajax_request() {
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

        $chat_state = $_COOKIE['chat_state'] ?? 'welcome';
        $chat_user_detail = $this->get_user_detail_from_content($userInput);

        switch ($chat_state) {
           case 'welcome':
				$responseText = "What's your name?";
				setcookie('chat_state', 'ask_name', time() + 3600, "/");
				break;
            case 'ask_name':
                if (!empty($chat_user_detail['name'])) {
                    setcookie('user_name', $chat_user_detail['name'], time() + 3600, "/");
                    setcookie('chat_state', 'ask_email', time() + 3600, "/");
                    $responseText = "Nice to meet you, " . ucfirst($chat_user_detail['name']) . "! What's your email?";
				} else {
					$responseText = "Before we continue, could you please tell me your name?";
				}
                break;

            case 'ask_email':
                if (!empty($chat_user_detail['email'])) {
                    if (!filter_var($chat_user_detail['email'], FILTER_VALIDATE_EMAIL)) {
                        $responseText = "Oops. This doesn't seem like an email id. Please enter your correct email.";
                    } else {
                        $chat_user_detail['name'] = $_COOKIE['user_name'] ?? '';
                        $chatbot_user_id = $this->getChatBotUser($chat_user_detail);

                        setcookie('chatbot_user_id', $chatbot_user_id, time() + (5 * 24 * 60 * 60), "/");
                        setcookie('chat_state', '', time() - 3600, "/");
                        setcookie('user_name', '', time() - 3600, "/");

                        $responseText = "Thanks! How can I help you today?";

                        $chatHistory = isset($_COOKIE['chat_history']) ? json_decode($_COOKIE['chat_history'], true) : [];
                        $chatHistory[] = $chatEntryUser;
                        $chatHistory[] = ['text' => $responseText, 'timestamp' => date('Y-m-d H:i:s'), 'sender' => 'bot'];
                        $this->saveChatToDatabase($chatbot_user_id, $chatHistory);
                        setcookie('chat_history', '', time() - 3600, "/");
                    }
                } else {
                    $responseText = "Could you please provide your email?";
                }
                break;

            default:
                $responseText = $this->generate_bot_response($userInput);
        }

        $chatEntryBot = [
            'text' => $responseText,
            'timestamp' => date('Y-m-d H:i:s'),
            'sender' => 'bot'
        ];

        $chatHistory = isset($_COOKIE['chat_history']) ? json_decode($_COOKIE['chat_history'], true) : [];
        $chatHistory[] = $chatEntryUser;
        $chatHistory[] = $chatEntryBot;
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
}*/

function clean_user_input($input) {
    // Remove 10-digit phone numbers
    $input = preg_replace('/\b\d{10}\b/', '', $input);

    // Remove common name/intro phrases but keep the rest of the question
    $input = preg_replace('/\b(my name is|i am|this is)\s+[a-zA-Z]+/i', '', $input);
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




public function ajax_request() {
	/*$userInput = "jones and whast school name?";
	$userInput = $this->clean_user_input($userInput);
	echo $userInput; die;
    $responseText = $this->generate_bot_response($userInput);
	echo '<pre>responseText'; print_r($responseText); die;*/
	
    date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
    header('Content-Type: application/json');

    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    if (!isset($data['contents']) || !is_array($data['contents'])) {
        http_response_code(400);
        echo json_encode(['error_message' => 'Invalid input format.']);
        exit;
    }
	
	$basic_info_arr = array('ask_name_phone','ask_name','ask_phone');
    $lastMessage = end($data['contents']);
    $userInput = strtolower(trim($lastMessage['parts'][0]['text'] ?? ''));
	$bot_info_step = (isset($data['bot_info_step']) && !empty($data['bot_info_step'])) ? $data['bot_info_step'] : '';

    $chatEntryUser = [
        'text' => $userInput,
        'timestamp' => date('Y-m-d H:i:s'),
        'sender' => 'user'
    ];
	
    // Default response message
	
	$cleanInput = $this->clean_user_input($userInput);
    $responseText = $this->generate_bot_response($cleanInput);
	//echo '<pre>responseText'; print_r($responseText); die;
	
    // Check chatbot_user_id cookie
    if (!isset($_COOKIE['chatbot_user_id'])) {
		
		$chat_user_detail = $this->get_user_detail_from_content($userInput);
        
		
        //$chatbot_user_id = $this->getChatBotUser($chat_user_detail);
        $chatbot_user_id = $this->getChatBotUserFromIpAddress();

		setcookie('chatbot_user_id', $chatbot_user_id, time() + (5 * 24 * 60 * 60), "/");
		
		if(isset($data['contents']) && !empty($data['contents'])){
			if(count($data['contents']) == 1){
				$bot_info_step = 'ask_name_phone';
				$static_question = $this->chatStaticMessage($bot_info_step);
				
				$responseText = $responseText.'<br/><br/>'.$static_question;
				
				$updateData = array();
				$updateData['current_info_step'] = $bot_info_step;
				$this->query_model->updateData('chatbot_users','id',$chatbot_user_id, $updateData);
				
			}
		}

		$chatHistory = isset($_COOKIE['chat_history']) ? json_decode($_COOKIE['chat_history'], true) : [];
		$chatHistory[] = $chatEntryUser;
		$chatHistory[] = ['text' => $responseText, 'timestamp' => date('Y-m-d H:i:s'), 'sender' => 'bot','bot_info_step' => 'ask_name_phone'];
		$this->saveChatToDatabase($chatbot_user_id, $chatHistory);
		
		setcookie('chat_history', '', time() - 3600, "/");
		
		$chatEntryBot = [
            'text' => $responseText,
            'timestamp' => date('Y-m-d H:i:s'),
            'sender' => 'bot',
            'bot_info_step' => 'ask_name_phone'
        ];

        $chatHistory = isset($_COOKIE['chat_history']) ? json_decode($_COOKIE['chat_history'], true) : [];
        $chatHistory[] = $chatEntryUser;
        $chatHistory[] = $chatEntryBot;
        setcookie('chat_history', json_encode($chatHistory), time() + (5 * 24 * 60 * 60), "/");

    } else {
		
		//$responseText = $this->generate_bot_response($userInput);
		
		$this->db->select(array('id','current_info_step','name','phone'));
		$user_record = $this->query_model->getBySpecific('chatbot_users','id',$_COOKIE['chatbot_user_id']);
		$current_info_step = !empty($user_record[0]->current_info_step) ? $user_record[0]->current_info_step : '';
		
		if(empty($bot_info_step)){
			if($current_info_step != "complete"){
				$this->db->select(array('id','is_asked_user_info'));
				$this->db->limit(1);
				$this->db->order_by('id','desc');
				$this->db->where('sender_by','bot');
				$last_bot_message = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$_COOKIE['chatbot_user_id']);
				
				$is_need_ask_info = (isset($last_bot_message[0]->is_asked_user_info) && $last_bot_message[0]->is_asked_user_info == 1) ? 0  : 1;
				
				if($is_need_ask_info == 1){
				
					$static_question = $this->chatStaticMessage($current_info_step);
					
					$responseText = $responseText.'<br/><br/>'.$static_question;
				}else{
					$responseText = $responseText;
				}
				
				$bot_info_step = $current_info_step;
			}
		}else{
			
			if ($bot_info_step == "ask_name_phone" || $bot_info_step == "ask_phone" || $bot_info_step == "ask_name") {
				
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
					
					}elseif (!empty($chatbot_username) && !empty($chatbot_userphone)) {
						$response_extra_text_before = "Thanks, {$chatbot_username}! ";
						$updateData['name'] = $chatbot_username;
						$updateData['phone'] = $chatbot_userphone;
						$updateData['current_info_step'] = 'complete';
						$bot_info_step = 'complete';
						$result_response = 1;
					}
					// Only name provided
					elseif (!empty($chatbot_username) && empty($username)) {
						$response_extra_text_before = "Thanks, {$chatbot_username}! ";
						$response_extra_text_after = "Now could you please share your phone number? 😊";
						
						if(!empty($userphone)){
							$updateData['current_info_step'] = 'complete';
							$bot_info_step = "";
						}else{
							$updateData['name'] = $chatbot_username;
							$updateData['current_info_step'] = 'ask_phone';
							$bot_info_step = 'ask_phone';
						}
						
						$result_response = 1;
					}
					// Only phone provided
					elseif (!empty($chatbot_userphone) && empty($userphone) ) {
						
						$response_extra_text_before = "Thanks for your number! ";
						$updateData['phone'] = $chatbot_userphone;
						
						if(!empty($username)){
							$updateData['current_info_step'] = 'complete';
							$bot_info_step = "";
						}else{
							$response_extra_text_after = "May I know your name as well? 😊";
							$updateData['current_info_step'] = 'ask_name';
							$bot_info_step = 'ask_name';
						}
						
						$result_response = 1;
					}
					
					if($result_response == 1){
						if(!empty($updateData)){
							$this->query_model->updateData('chatbot_users', 'id', $_COOKIE['chatbot_user_id'], $updateData);
							
							$responseText = $response_extra_text_before.' '. $responseText.'<br/><br/>'.$response_extra_text_after;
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
			
		}
		
		
		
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

public function chatStaticMessage($step_number = "", $username = ""){
	
	$questions  = array(
					'ask_name_phone' => 'If you don’t mind sharing, may I have your name and phone number? I’d love to personalize your experience and send you more details 😊',
					'ask_name' => 'If you don’t mind sharing, may I have your name? I’d love to personalize your experience and send you more details 😊',
					'ask_phone' => 'If you don’t mind sharing, may I have your phone number? I’d love to personalize your experience and send you more details 😊',
					//'step_2'=>"Thanks $username ! How can I assist you today? I’m here to help with anything you need!"
				);
	
	return $questions[$step_number];
}

public function saveChatToDatabase($user_id, $chatHistory) {
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$user_exists = $this->query_model->getBySpecific('chatbot_users','id',$user_id);
	
	if(!empty($user_exists)){
		
		$chat_exists = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$user_id);
		
		if(empty($chat_exists)){
			
			$this->db->select('title');
			$setting_site = $this->query_model->getByTable('tblsite');
			
			$insertData = array();
			$insertData['user_id'] = $user_id;
			$insertData['message'] = 'Hey there — welcome to '.$setting_site[0]->title.'. How can I help you today? Are you looking for kids’ classes, adult programs, or just browsing for now?';
			$insertData['created'] = date('Y-m-d H:i:s',strtotime('-1 minute'));
			$insertData['sender_by'] = 'bot';
			//$insertData['is_asked_user_info'] = NULL;
			//$insertData['asked_user_info_step'] = 0;
			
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
				//echo '<pre>insertData'; print_r($insertData)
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
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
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

public function getChatBotUserFromIpAddress(){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
    $ip_address = $_SERVER['REMOTE_ADDR'];
	$name = '';
    $email = '';
	$user_exists = $this->query_model->getBySpecific('chatbot_users','ip_address',$ip_address);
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
        if (strlen($phone_raw) >= 10 && strlen($phone_raw) <= 15) {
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


public function get_chatbot_embedding_response($question){
	
	$result = array();
	
	$dojoAIApi = $this->query_model->getBySpecific('tbl_dojo_ai_api','id',1);
	
	if(!empty($dojoAIApi) && $dojoAIApi[0]->dojo_chatbot_type == 1 && !empty($dojoAIApi[0]->access_token) && !empty($question)){
		
		$user_embedding = $this->custom_functions_model->curl_chatbot_embedding($question);
		$user_embedding = !empty($user_embedding) ? json_decode($user_embedding,true) : '';
		
		$this->db->select(array('content','embedding'));
		$this->db->where('embedding != ',null);
		$chatbot_embeddings = $this->query_model->getBySpecific('chatbot_content','published',1);
		
		 $matches = [];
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
		for ($i = 0; $i < min(2, count($matches)); $i++) {
			if ($matches[$i]['score'] > 0.4) {
				$context .= $matches[$i]['content'] . "\n\n";
				//$newData[] = $matches[$i]['content'] . "\n\n";
			}
		}
		
		//$this->custom_functions_model->ask_chatgpt($question, $top_context);
		
		if($_SERVER['HTTP_HOST'] == "localhost"){
			$api_key = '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';
		}else{
			$api_key =  $dojoAIApi[0]->access_token;
		}
		
			
	 $messages = [
					[
						"role" => "system", 
						"content" => "You are a helpful assistant answering questions based on website content. Do not use outside knowledge. If the answer is not in the context, reply with: Sorry, I can only answer questions about our school. no Markdown formatting like **bold**. ONLY respond with a short and relevant answers with small description. show URL if available in all answers, use HTML format like <a href='URL'>Click here</a> to link. DO NOT show full description, ONLY summarized answers with the most important information. ENSURE the response is COMPLETE and not cut off and WITHIN the TOKEN LIMIT.If the content does NOT include the answer, clearly respond with No we do not offer, add rest accordingly. if there is no information reply we dont add rest accordingly. \n\n" . $context
					],
					[
						"role" => "user", 
						"content" => $question
					]
				];

				$data = json_encode([
					"model" => "gpt-3.5-turbo",
					//"model" => "gpt-4o",
					"messages" => $messages,
					"temperature" => 0.7,
					"max_tokens" => 140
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

				// Safely return the chatbot's reply
				return $result["choices"][0]["message"]["content"] ?? "I'm not sure how to respond to that yet.";

					
	}
}
	
public  function get_basic_responses(){
	
    $shortForms = [
		// Greetings
		"hello" => "Hello! How can I assist you today?",
		"hi" => "Hi there! How may I help you?",
		"hey" => "Hey! How can I support you today?",
		"good morning" => "Good morning! How can I help you?",
		"good afternoon" => "Good afternoon! What can I do for you?",
		"good evening" => "Good evening! Need any assistance?",
		"how are you" => "I'm just a bot, but I'm here to help!",
		"how are you doing" => "I'm functioning well. How can I assist you?",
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
		"what can you do" => "I can help answer questions and assist with your needs.",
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
		"bye" => "Goodbye! Have a great day.",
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
		"language" => "Could you please specify the language you're referring to?"
	];

   /* $text = preg_replace('/(.)\1{2,}/', '$1', $text);
    $text = preg_replace("/[^a-z0-9\s.,!?']/i", '', $text);
    $text = strtolower(trim($text));

    foreach ($shortForms as $short => $full) {
        $text = preg_replace("/\b" . preg_quote($short, '/') . "\b/", $full, $text);
    }

    return preg_replace('/\s+/', ' ', $text);*/
	
	return $shortForms;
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
		
		if(!empty($chatbot_user_id)){
		
			$this->db->select('created');
			$this->db->group_by('DATE(created)');  // This groups by date only
			$this->db->order_by('created', 'ASC');  // This sorts by 'created' in descending order
			$user_chat_dates = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$chatbot_user_id);
			
			$convertedHistory = [];
			
			if(!empty($user_chat_dates)){
				
				foreach($user_chat_dates as $user_chat_date){
					$chat_date = date('Y-m-d',strtotime($user_chat_date->created));
					
					$this->db->order_by('created', 'ASC');
					$this->db->where('DATE(created)', $chat_date);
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



}