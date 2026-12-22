<?php

namespace App\AI\Services;

use App\AI\Config\AIConfig;
use App\AI\Providers\Gemini\GeminiProvider;
use App\AI\Repositories\ConversationRepository;
use App\AI\Repositories\MessageRepository;
use App\Core\Database;

class ChatService
{
	private readonly ConversationRepository $conversationRepository;
	private readonly MessageRepository $messageRepository;
	private readonly GeminiProvider $provider;
	private readonly ShopToolService $shopToolService;

	public function __construct()
	{
		$this->conversationRepository = new ConversationRepository();
		$this->messageRepository = new MessageRepository();
		$this->provider = new GeminiProvider();
		$this->shopToolService = new ShopToolService();
	}

	/**
	 * Gửi tin nhắn cho AI. Chỉ lưu khi có câu trả lời, nên lỗi AI không để lại tin nhắn dở dang.
	 */
	public function send(int $userId, string $message, ?int $conversationId = null): array
	{
		$history = $conversationId
			? $this->messageRepository->getRecent($conversationId, AIConfig::HISTORY_LIMIT)
			: [];

		$reply = $this->provider->generate(
			AIConfig::systemPrompt(),
			[
				...$history,
				['role' => 'user', 'content' => $message],
			],
			$this->shopToolService->declarations(),
			$this->shopToolService->run(...),
		);

		return Database::transaction(function () use ($userId, $message, $conversationId, $reply) {
			$conversationId ??= $this->conversationRepository->create([
				'user_id' => $userId,
				'title' => $this->makeTitle($message),
			]);

			$this->messageRepository->createBatch([
				['conversation_id' => $conversationId, 'role' => 'user', 'content' => $message],
				['conversation_id' => $conversationId, 'role' => 'assistant', 'content' => $reply],
			]);

			$this->conversationRepository->touch($conversationId);

			return [
				'conversation_id' => $conversationId,
				'reply' => $reply,
			];
		});
	}

	private function makeTitle(string $message): string
	{
		return mb_strimwidth(preg_replace('/\s+/u', ' ', $message), 0, 80, '…', 'UTF-8');
	}
}
