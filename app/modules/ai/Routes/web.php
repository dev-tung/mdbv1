<?php

use App\AI\Controllers\ChatController;
use App\Core\Router;

// =========================
// CHAT
// =========================

Router::get(
	'/admin/ai/chat',
	[ChatController::class, 'index'],
	[
		'auth' => 'admin',
	],
);
