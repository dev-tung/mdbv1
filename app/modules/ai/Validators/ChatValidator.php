<?php

namespace App\AI\Validators;

use App\AI\Config\AIConfig;

class ChatValidator
{
	// =========================
	// SEND VALIDATION
	// =========================

	public static function send(array $input): ?string
	{
		$error = self::message($input['message'] ?? null, AIConfig::MAX_MESSAGE_LENGTH);

		if ($error) {
			return $error;
		}

		// CONVERSATION
		if (
			isset($input['conversation_id']) &&
			filter_var($input['conversation_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false
		) {
			return 'Cuộc trò chuyện không hợp lệ';
		}

		return null;
	}

	// =========================
	// CUSTOMER VALIDATION
	// =========================

	public static function customer(array $input): ?string
	{
		return self::message($input['message'] ?? null, AIConfig::CUSTOMER_MAX_MESSAGE_LENGTH);
	}

	// =========================
	// MESSAGE
	// =========================

	private static function message(mixed $message, int $maxLength): ?string
	{
		if (!is_string($message) || trim($message) === '') {
			return 'Vui lòng nhập tin nhắn';
		}

		if (!mb_check_encoding($message, 'UTF-8')) {
			return 'Tin nhắn không hợp lệ';
		}

		if (mb_strlen(trim($message), 'UTF-8') > $maxLength) {
			return 'Tin nhắn không được vượt quá ' . $maxLength . ' ký tự';
		}

		return null;
	}
}
