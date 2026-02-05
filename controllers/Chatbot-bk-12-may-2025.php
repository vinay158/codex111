<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Chatbot extends CI_Controller {

public function ajax_request(){
	
    date_default_timezone_set($this->query_model->getCurrentDateTimeZone());

    header('Content-Type: application/json');

    // Get the raw POST data
    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    // Validate input
    if (!isset($data['contents']) || !is_array($data['contents'])) {
        http_response_code(400);
        echo json_encode(['error_message' => 'Invalid input format.']);
        exit;
    }

    // Get the latest user message
    $lastMessage = end($data['contents']);
    $userInput = strtolower(trim($lastMessage['parts'][0]['text'] ?? ''));

    $chatEntryUser = [
        'text' => $userInput,
        'timestamp' => date('Y-m-d H:i:s'),
        'sender' => 'user'
    ];

    // Default response message
    $responseText = $this->generate_bot_response($userInput);

    // If no user ID and email is not detected, ask for name/email
    if (!isset($_COOKIE['chatbot_user_id'])) {
		
        $chat_user_detail = $this->get_user_detail_from_content($userInput);
		
        // Check if email is available in user input
		
        if (empty($chat_user_detail['email'])) {
			// If email is missing, check if only name is provided
			if (empty($chat_user_detail['name'])) {
				// If both name and email are missing, ask for both
				$responseText = 'Just in case we get disconnected, could you share your name and email?';
			} else {
				// If name is provided but email is missing, ask for email
				$responseText = 'Thanks for sharing your name! Could you please also provide your email so we can continue?';
			}
		} else {
			// If email is provided, check if name is provided as well
			/*if (empty($chat_user_detail['name'])) {
				// If email is provided but name is missing, ask for name
				$responseText = 'Got it! Could you please also share your name so we can continue?';
			} else {
				// If both email and name are provided, generate bot response normally
				$responseText = $this->generate_bot_response($userInput);
			}*/
			$userMessages = array_filter($data['contents'] ?? [], function($message) {
				return isset($message['role']) && $message['role'] === 'user';
			});

			// Re-index the array
			$userMessages = array_values($userMessages);

			// Get second-last user message
			
			if (count($userMessages) >= 2) {
				$secondLastUserMessage = $userMessages[count($userMessages) - 2];
				$userInput = strtolower(trim($secondLastUserMessage['parts'][0]['text'] ?? ''));
			}
			
			$responseText = $this->generate_bot_response($userInput);
		}

    }

    // If user ID cookie is already set → store directly in DB
    if (isset($_COOKIE['chatbot_user_id'])) {

        $chatEntryBot = [
            'text' => $responseText,
            'timestamp' => date('Y-m-d H:i:s'),
            'sender' => 'bot'
        ];

        $chatbot_user_id = $_COOKIE['chatbot_user_id'];
        $this->saveChatToDatabase($chatbot_user_id, [$chatEntryUser, $chatEntryBot]); // save both user and bot messages
    } else {

        $chatEntryBot = [
            'text' => $responseText,
            'timestamp' => date('Y-m-d H:i:s'),
            'sender' => 'bot'
        ];

        // No user yet → store in temp cookie
        $chatHistory = isset($_COOKIE['chat_history']) ? json_decode($_COOKIE['chat_history'], true) : [];
        $chatHistory[] = $chatEntryUser;
        $chatHistory[] = $chatEntryBot;
        setcookie('chat_history', json_encode($chatHistory), time() + (5 * 24 * 60 * 60), "/");

        // Try to extract name/email
        if (!empty($chat_user_detail['email'])) {
            // Create/get user and assign ID
            $chatbot_user_id = $this->getChatBotUser($chat_user_detail);

            setcookie('chatbot_user_id', $chatbot_user_id, time() + (5 * 24 * 60 * 60), "/");

            // Save existing chat history
            $this->saveChatToDatabase($chatbot_user_id, $chatHistory);

            // Clear chat history cookie
            setcookie('chat_history', '', time() - 3600, "/");
        }
    }

    // Send response
    echo json_encode([
        'content_answer' => $responseText
    ]);
    exit;
}

	
public function saveChatToDatabase($user_id, $chatHistory) {
	
	$user_exists = $this->query_model->getBySpecific('chatbot_users','id',$user_id);
	
	if(!empty($user_exists)){
		
		if(!empty($chatHistory)){
			
			foreach($chatHistory as $chat){
				
				$insertData = array();
				$insertData['user_id'] = $user_id;
				$insertData['message'] = $chat['text'];
				$insertData['created'] = $chat['timestamp'];
				$insertData['sender_by'] = $chat['sender'];
				//echo '<pre>insertData'; print_r($insertData)
				$this->query_model->insertData('chatbot_user_messages', $insertData);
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

	
public function get_user_detail_from_content($input){
	
	$result = array();
	$result['res'] = 0;
	$result['email'] = "";
	$result['name'] = "";

	// Extract email
	preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $input, $email_matches);
	$email = $email_matches[0] ?? '';

	// Extract first name only
	$name = '';
	if (preg_match('/\b(i am|i\'m|i am called|my name is)\s+([a-zA-Z]+)/i', $input, $name_matches)) {
		$name_raw = $name_matches[2];
		$name = ucfirst(strtolower($name_raw)); // Capitalize first letter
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
	
    $responses = $this->get_basic_responses();

    $bestMatch = null;
    $highestScore = 0.0;

    foreach ($responses as $key => $reply) {
        $score = $this->get_similarity($input, $key);
        if ($score > $highestScore) {
            $highestScore = $score;
            $bestMatch = $key;
        }
    }

   /* return ($highestScore >= 0.6 && isset($responses[$bestMatch]))
        ? $responses[$bestMatch]
        : "I'm not sure how to respond to that yet.";*/
		
	if ($highestScore >= 0.6 && isset($responses[$bestMatch])) {
        return $responses[$bestMatch];
    } else {
        // Fallback: call another method to generate alternative response
        return $this->get_chatbot_embedding_response($input);
    }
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
	
	if(!empty($dojoAIApi) && $dojoAIApi[0]->type == 1 && !empty($dojoAIApi[0]->access_token) && !empty($question)){
		
		$user_embedding = $this->custom_functions_model->curl_chatbot_embedding($question);
		
		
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
		for ($i = 0; $i < min(3, count($matches)); $i++) {
			$context .= $matches[$i]['content'] . "\n\n";
			//$newData[] = $matches[$i]['content'] . "\n\n";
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
						"content" => "You are a helpful assistant answering questions based on website content. Only respond with a short list of relevant answers. If a URL is available, use HTML format like <a href='URL'>Click here</a> to link. Show the full answer if it's short, otherwise summarize with the most important information. ensuring the response is complete (not cut off) within the token limit.\n\n" . $context
					],
					[
						"role" => "user", 
						"content" => $question
					]
				];

				$data = json_encode([
					"model" => "gpt-4-turbo",
					"messages" => $messages,
					"temperature" => 0.7,
					"max_tokens" => 100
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


public function history(){
	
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
}



}