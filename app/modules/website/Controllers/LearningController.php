<?php

namespace App\Website\Controllers;

use App\Core\Database;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Website\Services\LearningSession;

class LearningController
{
	private const BASE = '/hoc-truc-tuyen';

	private function checkCsrf(): void
	{
		$token = $_POST['csrf'] ?? null;
		if (!is_string($token) || !hash_equals(LearningSession::csrfToken(), $token)) {
			Response::abort(403, 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang.');
		}
	}

	private function roadmaps(): array
	{
		$rows = Database::get(
			'SELECT r.id AS roadmap_id, r.title AS roadmap_title,
				l.id AS lesson_id, l.title AS lesson_title, l.description, l.video_provider, l.video_id
			FROM learning_roadmaps r
			LEFT JOIN learning_lessons l ON l.roadmap_id = r.id
			ORDER BY r.sort_order, r.id, l.sort_order, l.id'
		);
		$roadmaps = [];
		foreach ($rows as $row) {
			$roadmapId = $row['roadmap_id'];
			if (!isset($roadmaps[$roadmapId])) {
				$roadmaps[$roadmapId] = ['title' => $row['roadmap_title'], 'lessons' => []];
			}
			if ($row['lesson_id'] === null) {
				continue;
			}
			$validVideo = $row['video_provider'] === 'youtube'
				? preg_match('/^[a-zA-Z0-9_-]{11}$/D', $row['video_id'])
				: ($row['video_provider'] === 'tiktok' && preg_match('/^[0-9]{1,32}$/D', $row['video_id']));
			if (!preg_match('/^[a-zA-Z0-9_-]{1,100}$/D', $row['lesson_id']) || !$validVideo) {
				throw new \RuntimeException('Dữ liệu bài học không hợp lệ: ' . $row['lesson_id']);
			}
			$roadmaps[$roadmapId]['lessons'][] = [
				'id' => $row['lesson_id'],
				'title' => $row['lesson_title'],
				'description' => $row['description'],
				'video_provider' => $row['video_provider'],
				'video_id' => $row['video_id'],
			];
		}
		return array_values($roadmaps);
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
			'INSERT INTO learning_attempts (bucket, attempts, started_at) VALUES (?, 1, NOW())
			ON DUPLICATE KEY UPDATE attempts = IF(started_at < NOW() - INTERVAL 15 MINUTE, 1, attempts + 1),
			started_at = IF(started_at < NOW() - INTERVAL 15 MINUTE, NOW(), started_at)',
			[$bucket]
		);
		$row = Database::first('SELECT attempts FROM learning_attempts WHERE bucket = ?', [$bucket]);
		if ((int) $row['attempts'] > 20) {
			Response::abort(429, 'Bạn đã thử quá nhiều lần. Vui lòng thử lại sau 15 phút.');
		}
	}

	private function form(string $type, string $error = '', string $name = '', string $phone = ''): void
	{
		$csrf = LearningSession::csrfToken();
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
				Database::execute('INSERT INTO learning_accounts (name, phone, password_hash) VALUES (?, ?, ?)',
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
		LearningSession::setAccount(['id' => $id, 'name' => $name]);
		Response::redirect(self::BASE);
	}

	public function login(): void
	{
		$this->checkCsrf();
		$this->throttle('login');
		$phone = $this->phone($_POST['phone'] ?? null);
		$password = $_POST['password'] ?? null;
		$user = $phone !== '' ? Database::first('SELECT id, name, password_hash FROM learning_accounts WHERE phone = ?', [$phone]) : null;
		$hash = $user['password_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';
		if (!is_string($password) || !password_verify($password, $hash) || !$user) {
			http_response_code(401);
			$this->form('login', 'Số điện thoại hoặc mật khẩu không đúng.', '', $phone);
			return;
		}
		Session::regenerateId();
		LearningSession::setAccount(['id' => (int) $user['id'], 'name' => $user['name']]);
		Response::redirect(self::BASE);
	}

	public function logout(): void
	{
		$this->checkCsrf();
		LearningSession::clearAccount();
		Session::regenerateId();
		Response::redirect(self::BASE);
	}

	public function index(): void
	{
		$roadmaps = $this->roadmaps();
		$account = LearningSession::account();
		$csrf = LearningSession::csrfToken();
		$completed = [];
		if ($account) {
			foreach (Database::get('SELECT lesson_id FROM learning_progress WHERE account_id = ?', [$account['id']]) as $row) {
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
		$account = LearningSession::account();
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
		// Serialize progress changes with admin lesson deletion.
		$saved = Database::transaction(function () use ($id, $complete, $account): bool {
			if (!Database::first('SELECT id FROM learning_lessons WHERE id = ? FOR UPDATE', [$id])) {
				return false;
			}
			if ($complete === '1') {
				Database::execute('INSERT INTO learning_progress (account_id, lesson_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE lesson_id = VALUES(lesson_id)', [$account['id'], $id]);
			} else {
				Database::execute('DELETE FROM learning_progress WHERE account_id = ? AND lesson_id = ?', [$account['id'], $id]);
			}
			return true;
		});
		if (!$saved) {
			Response::abort(400, 'Bài học hoặc trạng thái không hợp lệ.');
		}
		Response::redirect(self::BASE . '?bai=' . rawurlencode($id));
	}
}
