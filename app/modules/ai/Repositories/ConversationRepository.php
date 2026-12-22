<?php

namespace App\AI\Repositories;

use App\Core\Database;
use App\Core\Repository;

class ConversationRepository extends Repository
{
	protected string $table = 'ai_conversations';

	/* =================================================
	   LIST
	================================================= */

	public function getByUser(int $userId): array
	{
		return Database::get(
			'SELECT id, title, updated_at
             FROM ai_conversations
             WHERE user_id = :user_id
             ORDER BY updated_at DESC, id DESC
             LIMIT 50',
			[
				'user_id' => $userId,
			],
		);
	}

	/* =================================================
	   FIND
	================================================= */

	public function findByUser(int $id, int $userId): ?array
	{
		return Database::first(
			'SELECT id, title, updated_at
             FROM ai_conversations
             WHERE id = :id AND user_id = :user_id
             LIMIT 1',
			[
				'id' => $id,
				'user_id' => $userId,
			],
		);
	}

	/* =================================================
	   UPDATE
	================================================= */

	public function touch(int $id): void
	{
		Database::execute('UPDATE ai_conversations SET updated_at = CURRENT_TIMESTAMP WHERE id = :id', [
			'id' => $id,
		]);
	}

	/* =================================================
	   DELETE
	================================================= */

	public function deleteByUser(int $id, int $userId): int
	{
		return Database::execute('DELETE FROM ai_conversations WHERE id = :id AND user_id = :user_id', [
			'id' => $id,
			'user_id' => $userId,
		]);
	}
}
