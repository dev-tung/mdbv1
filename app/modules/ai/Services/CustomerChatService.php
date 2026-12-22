<?php

namespace App\AI\Services;

use App\AI\Config\AIConfig;
use App\AI\Providers\Gemini\GeminiProvider;
use App\AI\Repositories\AttemptRepository;
use App\Core\Session;

/**
 * Chat tư vấn cho khách trên website. Lịch sử chỉ nằm trong session, không lưu database.
 */
class CustomerChatService
{
	private const SESSION_KEY = 'ai_customer_chat';

	public function messages(): array
	{
		return Session::get(self::SESSION_KEY, []);
	}

	/**
	 * Tính một lượt gửi, trả về false nếu đã hết lượt.
	 */
	public function allow(string $ip): bool
	{
		$attempts = new AttemptRepository();

		// Lượt bị chặn theo IP không tính vào giới hạn chung của website
		return $attempts->hit("ip:{$ip}", AIConfig::CUSTOMER_LIMIT_MINUTES) <= AIConfig::CUSTOMER_LIMIT
			&& $attempts->hit('site', 24 * 60) <= AIConfig::CUSTOMER_DAILY_LIMIT;
	}

	public function send(string $message): string
	{
		$tools = new CustomerToolService();
		$history = $this->messages();

		// Nhả khóa session để khách vẫn mở được trang khác trong lúc chờ AI
		session_write_close();

		$reply = (new GeminiProvider())->generate(
			AIConfig::customerPrompt(),
			[
				...$history,
				['role' => 'user', 'content' => $message],
			],
			$tools->declarations(),
			$tools->run(...),
		);

		// Mở và đọc lại session vì tab khác có thể vừa lưu tin nhắn mới
		Session::set(self::SESSION_KEY, array_slice([
			...$this->messages(),
			['role' => 'user', 'content' => $message],
			['role' => 'assistant', 'content' => $reply],
		], -AIConfig::HISTORY_LIMIT));

		return $reply;
	}
}
