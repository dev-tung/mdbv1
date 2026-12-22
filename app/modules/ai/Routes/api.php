<?php

use App\AI\Endpoints\ChatEndpoint;
use App\AI\Endpoints\CustomerChatEndpoint;
use App\Core\Router;

// =========================
// CHAT
// =========================

Router::post(
	'/api/ai/chat',
	[ChatEndpoint::class, 'apiSend'],
	[
		'auth' => 'admin_api',
	],
);

// =========================
// CONVERSATION
// =========================

Router::get(
	'/api/ai/conversations',
	[ChatEndpoint::class, 'apiList'],
	[
		'auth' => 'admin_api',
	],
);

Router::get(
	'/api/ai/conversations/show/{id}',
	[ChatEndpoint::class, 'apiShow'],
	[
		'auth' => 'admin_api',
	],
);

Router::post(
	'/api/ai/conversations/delete/{id}',
	[ChatEndpoint::class, 'apiDelete'],
	[
		'auth' => 'admin_api',
	],
);

// =========================
// CUSTOMER CHAT (công khai)
// =========================

Router::get('/api/ai/customer-chat', [CustomerChatEndpoint::class, 'apiShow']);

Router::post('/api/ai/customer-chat', [CustomerChatEndpoint::class, 'apiSend']);
