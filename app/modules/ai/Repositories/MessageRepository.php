<?php

namespace App\AI\Repositories;

use App\Core\Database;
use App\Core\Repository;

class MessageRepository extends Repository
{
	protected string $table = 'ai_messages';

	/* =================================================
	   LIST
	================================================= */

	public function getByConversation(int $conversationId): array
	{
		return Database::get(
			'SELECT id, role, content, created_at
             FROM ai_messages
             WHERE conversation_id = :conversation_id
             ORDER BY id',
			[
				'conversation_id' => $conversationId,
			],
		);
	}

	/**
	 * Các tin nhắn gần nhất, xếp từ cũ đến mới.
	 */
	public function getRecent(int $conversationId, int $limit): array
	{
		$messages = Database::get(
			"SELECT role, content
             FROM ai_messages
             WHERE conversation_id = :conversation_id
             ORDER BY id DESC
             LIMIT {$limit}",
			[
				'conversation_id' => $conversationId,
			],
		);

		return array_reverse($messages);
	}
}
