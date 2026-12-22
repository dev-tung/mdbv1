<?php

namespace App\AI\Endpoints;

use App\AI\Repositories\ConversationRepository;
use App\AI\Repositories\MessageRepository;
use App\AI\Services\ChatService;
use App\AI\Validators\ChatValidator;
use App\Core\Auth;
use App\Core\Response;
use DomainException;

class ChatEndpoint
{
	private readonly ConversationRepository $conversationRepository;

	public function __construct()
	{
		$this->conversationRepository = new ConversationRepository();
	}

	// =========================
	// LIST
	// =========================

	public function apiList(): void
	{
		Response::success($this->conversationRepository->getByUser(Auth::id()));
	}

	// =========================
	// SHOW
	// =========================

	public function apiShow(): void
	{
		$conversation = $this->conversationRepository->findByUser(request_id(), Auth::id());

		if (!$conversation) {
			Response::error('Không tìm thấy cuộc trò chuyện', 404);
		}

		Response::success([
			'conversation' => $conversation,
			'messages' => (new MessageRepository())->getByConversation($conversation['id']),
		]);
	}

	// =========================
	// SEND
	// =========================

	public function apiSend(): void
	{
		$input = request_all();
		$error = ChatValidator::send($input);

		if ($error) {
			Response::error($error, 422);
		}

		$userId = Auth::id();
		$conversationId = isset($input['conversation_id']) ? (int) $input['conversation_id'] : null;

		if ($conversationId && !$this->conversationRepository->findByUser($conversationId, $userId)) {
			Response::error('Không tìm thấy cuộc trò chuyện', 404);
		}

		// Nhả khóa session để các trang khác không bị treo trong lúc chờ AI
		session_write_close();

		try {
			$data = (new ChatService())->send($userId, trim($input['message']), $conversationId);
		} catch (DomainException $error) {
			Response::error($error->getMessage(), 503);
		}

		Response::success($data);
	}

	// =========================
	// DELETE
	// =========================

	public function apiDelete(): void
	{
		if (!$this->conversationRepository->deleteByUser(request_id(), Auth::id())) {
			Response::error('Không tìm thấy cuộc trò chuyện', 404);
		}

		Response::success([], 'Đã xóa cuộc trò chuyện');
	}
}
