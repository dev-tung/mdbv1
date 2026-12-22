<?php

namespace App\AI\Repositories;

use App\Core\Database;

class AttemptRepository
{
	/**
	 * Ghi thêm một lượt và trả về số lượt trong khoảng thời gian hiện tại.
	 */
	public function hit(string $bucket, int $minutes): int
	{
		$bucket = hash('sha256', $bucket);

		Database::execute('DELETE FROM ai_chat_attempts WHERE started_at < NOW() - INTERVAL 1 DAY');

		Database::execute(
			"INSERT INTO ai_chat_attempts (bucket, attempts, started_at) VALUES (?, 1, NOW())
			ON DUPLICATE KEY UPDATE attempts = IF(started_at < NOW() - INTERVAL {$minutes} MINUTE, 1, attempts + 1),
			started_at = IF(started_at < NOW() - INTERVAL {$minutes} MINUTE, NOW(), started_at)",
			[$bucket],
		);

		return (int) Database::first('SELECT attempts FROM ai_chat_attempts WHERE bucket = ?', [$bucket])['attempts'];
	}
}
