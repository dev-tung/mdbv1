<?php

namespace App\AI\Controllers;

use App\AI\Config\AIConfig;
use App\Core\View;

class ChatController
{
	public function index(): void
	{
		View::render('chat/index', ['maxLength' => AIConfig::MAX_MESSAGE_LENGTH]);
	}
}
