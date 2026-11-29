<?php

namespace App\Website\Services;

use App\Core\Session;

class LearningSession
{
	private const ACCOUNT = 'learning_account';

	public static function account(): ?array
	{
		$account = Session::get(self::ACCOUNT);
		return is_array($account) ? $account : null;
	}

	public static function setAccount(array $account): void
	{
		Session::set(self::ACCOUNT, $account);
	}

	public static function clearAccount(): void
	{
		Session::remove(self::ACCOUNT);
	}

	public static function csrfToken(): string
	{
		$token = Session::get('learning_csrf');
		if (!is_string($token)) {
			$token = bin2hex(random_bytes(32));
			Session::set('learning_csrf', $token);
		}
		return $token;
	}
}
