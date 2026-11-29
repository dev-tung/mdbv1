<?php

namespace App\Website\Controllers;

use App\Core\Database;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;

class LearningController
{
	private const ACCOUNT = 'learning_account';
	private const BASE = '/hoc-truc-tuyen';

	private function csrfToken(): string
	{
		$token = Session::get('learning_csrf');
		if (!is_string($token)) {
			$token = bin2hex(random_bytes(32));
			Session::set('learning_csrf', $token);
		}
		return $token;
	}

	private function checkCsrf(): void
	{
		$token = $_POST['csrf'] ?? null;
		if (!is_string($token) || !hash_equals($this->csrfToken(), $token)) {
			Response::abort(403, 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang.');
		}
	}

	private function account(): ?array
	{
		$account = Session::get(self::ACCOUNT);
		return is_array($account) ? $account : null;
	}

	private function roadmaps(): array
	{
		$roadmaps = require PATH_ROOT . '/app/modules/website/learning.php';
		$ids = [];
		foreach ($roadmaps as $roadmap) {
			foreach ($roadmap['lessons'] as $lesson) {
				if (!preg_match('/^[a-zA-Z0-9_-]{1,100}$/D', $lesson['id']) ||
					!preg_match('/^[a-zA-Z0-9_-]{11}$/D', $lesson['youtube_id']) ||
					isset($ids[$lesson['id']])) {
					throw new \RuntimeException('Cấu hình bài học không hợp lệ hoặc trùng ID.');
				}
				$ids[$lesson['id']] = true;
			}
		}
		return $roadmaps;
	}

	private function phone(mixed $value): string
	{
		if (!is_string($value) || !preg_match('/^\+?[0-9() .-]{8,24}$/D', $value)) {
			return '';
		}
		$digits = preg_replace('/\D/', '', $value);
		if (str_starts_with($digits, '84') && strlen($digits) === 11) {
			$digits = '0' . substr($digits, 2);
		}
		return preg_match('/^0[0-9]{9}$/D', $digits) ? $digits : '';
	}

	private function throttle(string $action): void
	{
		$bucket = hash('sha256', $action . ':' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
		Database::execute(
			'INSERT INTO website_learning_attempts (bucket, attempts, started_at) VALUES (?, 1, NOW())
			ON DUPLICATE KEY UPDATE attempts = IF(started_at < NOW() - INTERVAL 15 MINUTE, 1, attempts + 1),
			started_at = IF(started_at < NOW() - INTERVAL 15 MINUTE, NOW(), started_at)',
			[$bucket]
		);
		$row = Database::first('SELECT attempts FROM website_learning_attempts WHERE bucket = ?', [$bucket]);
		if ((int) $row['attempts'] > 20) {
			Response::abort(429, 'Bạn đã thử quá nhiều lần. Vui lòng thử lại sau 15 phút.');
		}
	}

	private function form(string $type, string $error = '', string $name = '', string $phone = ''): void
	{
		$csrf = $this->csrfToken();
		View::render('learning/auth', compact('type', 'error', 'name', 'phone', 'csrf'));
	}

	public function loginPage(): void
	{
		$this->form('login');
	}

	public function registerPage(): void
	{
		$this->form('register');
	}

	public function register(): void
	{
		$this->checkCsrf();
		$this->throttle('register');
		$name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
		$phone = $this->phone($_POST['phone'] ?? null);
		$password = $_POST['password'] ?? null;
		if (!preg_match('/^.{1,255}$/us', $name) || $phone === '' ||
			!is_string($password) || !preg_match('/^.{8,}$/us', $password) || strlen($password) > 72) {
			http_response_code(422);
			$this->form('register', 'Vui lòng nhập họ tên, số điện thoại Việt Nam hợp lệ và mật khẩu tối thiểu 8 ký tự, tối đa 72 byte.', $name, $phone);
			return;
		}
		if ($password !== ($_POST['password_confirmation'] ?? null)) {
			http_response_code(422);
			$this->form('register', 'Mật khẩu xác nhận không khớp.', $name, $phone);
			return;
		}

		try {
			$id = Database::transaction(function () use ($name, $phone, $password): int {
				Database::execute('INSERT INTO website_learning_accounts (name, phone, password_hash) VALUES (?, ?, ?)',
					[$name, $phone, password_hash($password, PASSWORD_DEFAULT)]);
				$id = Database::lastInsertId();
				$existing = Database::first(
					"SELECT id FROM customers WHERE REGEXP_REPLACE(phone, '[^0-9]', '') IN (?, ?) LIMIT 1",
					[$phone, '84' . substr($phone, 1)]
				);
				if (!$existing) {
					Database::execute('INSERT INTO customers (name, phone) VALUES (?, ?)', [$name, $phone]);
				}
				return $id;
			});
		} catch (\Exception $e) {
			if ($e->getCode() !== 1062) {
				throw $e;
			}
			http_response_code(409);
			$this->form('register', 'Số điện thoại đã có tài khoản học. Vui lòng đăng nhập.', $name, $phone);
			return;
		}

		Session::regenerateId();
		Session::set(self::ACCOUNT, ['id' => $id, 'name' => $name]);
		Response::redirect(self::BASE);
	}

	public function login(): void
	{
		$this->checkCsrf();
		$this->throttle('login');
		$phone = $this->phone($_POST['phone'] ?? null);
		$password = $_POST['password'] ?? null;
		$user = $phone !== '' ? Database::first('SELECT id, name, password_hash FROM website_learning_accounts WHERE phone = ?', [$phone]) : null;
		$hash = $user['password_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';
		if (!is_string($password) || !password_verify($password, $hash) || !$user) {
			http_response_code(401);
			$this->form('login', 'Số điện thoại hoặc mật khẩu không đúng.', '', $phone);
			return;
		}
		Session::regenerateId();
		Session::set(self::ACCOUNT, ['id' => (int) $user['id'], 'name' => $user['name']]);
		Response::redirect(self::BASE);
	}

	public function logout(): void
	{
		$this->checkCsrf();
		Session::remove(self::ACCOUNT);
		Session::regenerateId();
		Response::redirect(self::BASE);
	}

	public function index(): void
	{
		$roadmaps = $this->roadmaps();
		$account = $this->account();
		$csrf = $this->csrfToken();
		$completed = [];
		if ($account) {
			foreach (Database::get('SELECT lesson_id FROM website_learning_progress WHERE account_id = ?', [$account['id']]) as $row) {
				$completed[$row['lesson_id']] = true;
			}
		}
		$selected = null;
		$requested = is_string($_GET['bai'] ?? null) ? $_GET['bai'] : '';
		foreach ($roadmaps as $roadmap) {
			foreach ($roadmap['lessons'] as $lesson) {
				if ($requested === $lesson['id'] || ($requested === '' && $selected === null)) {
					$selected = $lesson;
				}
			}
		}
		if ($requested !== '' && $selected === null) {
			Response::abort(404, 'Không tìm thấy bài học.');
		}
		View::render('learning/index', compact('roadmaps', 'account', 'csrf', 'completed', 'selected'));
	}

	public function progress(): void
	{
		$this->checkCsrf();
		$account = $this->account();
		if (!$account) {
			Response::redirect(self::BASE . '/dang-nhap');
		}
		$id = $_POST['lesson_id'] ?? null;
		$complete = $_POST['complete'] ?? null;
		$found = false;
		foreach ($this->roadmaps() as $roadmap) {
			foreach ($roadmap['lessons'] as $lesson) {
				$found = $found || $lesson['id'] === $id;
			}
		}
		if (!$found || !in_array($complete, ['0', '1'], true)) {
			Response::abort(400, 'Bài học hoặc trạng thái không hợp lệ.');
		}
		if ($complete === '1') {
			Database::execute('INSERT INTO website_learning_progress (account_id, lesson_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE lesson_id = VALUES(lesson_id)', [$account['id'], $id]);
		} else {
			Database::execute('DELETE FROM website_learning_progress WHERE account_id = ? AND lesson_id = ?', [$account['id'], $id]);
		}
		Response::redirect(self::BASE . '?bai=' . rawurlencode($id));
	}
}
