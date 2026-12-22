<?php

namespace App\AI\Endpoints;

use App\AI\Services\CustomerChatService;
use App\AI\Validators\ChatValidator;
use App\Core\Response;
use Throwable;

class CustomerChatEndpoint
{
	private const CONTACT = 'Anh/chị vui lòng thử lại sau hoặc gọi, nhắn Zalo 0973 359 165.';

	private readonly CustomerChatService $service;

	public function __construct()
	{
		$this->service = new CustomerChatService();
	}

	// =========================
	// SHOW
	// =========================

	public function apiShow(): void
	{
		Response::success($this->service->messages());
	}

	// =========================
	// SEND
	// =========================

	public function apiSend(): void
	{
		$input = request_all();
		$error = ChatValidator::customer($input);

		if ($error) {
			Response::error($error, 422);
		}

		try {
			$allowed = $this->service->allow($_SERVER['REMOTE_ADDR'] ?? 'unknown');
			$reply = $allowed ? $this->service->send(trim($input['message'])) : null;
		} catch (Throwable $error) {
			// Khách không được thấy chi tiết lỗi hoặc cấu hình
			error_log("Customer chat: {$error->getMessage()} ({$error->getFile()}:{$error->getLine()})");

			Response::error('Trợ lý đang bận. ' . self::CONTACT, 503);
		}

		if (!$allowed) {
			Response::error('Ô chat đang nhận quá nhiều tin nhắn. ' . self::CONTACT, 429);
		}

		Response::success(['reply' => $reply]);
	}
}
