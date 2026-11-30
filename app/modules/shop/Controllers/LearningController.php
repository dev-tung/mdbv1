<?php

namespace App\Shop\Controllers;

use App\Core\Database;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;

class LearningController
{
	private const BASE = '/admin/learning';

	private function csrfToken(): string
	{
		$token = Session::get('admin_learning_csrf');
		if (!is_string($token)) {
			$token = bin2hex(random_bytes(32));
			Session::set('admin_learning_csrf', $token);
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

	private function input(string $key): string
	{
		return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
	}

	private function order(string $value): ?int
	{
		if (!preg_match('/^-?[0-9]{1,10}$/D', $value)) {
			return null;
		}
		$order = (int) $value;
		return $order >= -2147483648 && $order <= 2147483647 ? $order : null;
	}

	private function youtubeId(string $value): ?string
	{
		if (preg_match('/^[a-zA-Z0-9_-]{11}$/D', $value)) {
			return $value;
		}
		$url = parse_url($value);
		if (!is_array($url) || !in_array(strtolower($url['scheme'] ?? ''), ['http', 'https'], true)) {
			return null;
		}
		$host = strtolower($url['host'] ?? '');
		$path = $url['path'] ?? '';
		$id = null;
		if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
			$id = ltrim($path, '/');
		} elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
			if ($path === '/watch') {
				parse_str($url['query'] ?? '', $query);
				$id = $query['v'] ?? null;
			} elseif (preg_match('#^/(?:shorts|embed)/([a-zA-Z0-9_-]{11})/?$#D', $path, $matches)) {
				$id = $matches[1];
			}
		}
		return is_string($id) && preg_match('/^[a-zA-Z0-9_-]{11}$/D', $id) ? $id : null;
	}

	private function tiktokId(string $value): ?string
	{
		$url = parse_url($value);
		if (!is_array($url) || !in_array(strtolower($url['scheme'] ?? ''), ['http', 'https'], true) ||
			!in_array(strtolower($url['host'] ?? ''), ['tiktok.com', 'www.tiktok.com', 'm.tiktok.com'], true)) {
			return null;
		}
		$path = $url['path'] ?? '';
		if (preg_match('#^/@[^/]+/video/([0-9]{1,32})/?$#D', $path, $matches) ||
			preg_match('#^/(?:player/v1|embed/v2)/([0-9]{1,32})/?$#D', $path, $matches)) {
			return $matches[1];
		}
		return null;
	}

	private function video(string $value): ?array
	{
		$youtubeId = $this->youtubeId($value);
		if ($youtubeId !== null) {
			return ['provider' => 'youtube', 'id' => $youtubeId];
		}
		$tiktokId = $this->tiktokId($value);
		return $tiktokId === null ? null : ['provider' => 'tiktok', 'id' => $tiktokId];
	}

	private function message(string $type, string $text): void
	{
		Session::flash('admin_learning_message', ['type' => $type, 'text' => $text]);
		Response::redirect(self::BASE);
	}

	public function index(): void
	{
		$roadmaps = Database::get('SELECT id, title, sort_order FROM learning_roadmaps ORDER BY sort_order, id');
		$lessons = Database::get(
			'SELECT l.id, l.roadmap_id, l.title, l.video_provider, l.video_id, l.sort_order,
				(SELECT COUNT(*) FROM learning_progress p WHERE p.lesson_id = l.id) AS completed_count
			FROM learning_lessons l
			ORDER BY l.sort_order, l.id'
		);
		$csrf = $this->csrfToken();
		$message = Session::flash('admin_learning_message');
		$tab = $_GET['tab'] ?? 'lessons';
		if ($tab === 'students') {
			$students = Database::get(
				'SELECT a.id, a.name, a.phone, a.created_at,
					COUNT(p.lesson_id) AS completed_lessons,
					(SELECT COUNT(*) FROM learning_lessons) AS total_lessons
				FROM learning_accounts a
				LEFT JOIN learning_progress p ON p.account_id = a.id
				GROUP BY a.id
				ORDER BY a.created_at DESC'
			);
			$studentProgress = [];
			if ($students) {
				$progressByStudent = Database::get(
					'SELECT a.id, a.name, l.id AS lesson_id, l.title, l.roadmap_id, r.title AS roadmap_title,
						p.completed_at
					FROM learning_accounts a
					LEFT JOIN learning_progress p ON p.account_id = a.id
					LEFT JOIN learning_lessons l ON l.id = p.lesson_id
					LEFT JOIN learning_roadmaps r ON r.id = l.roadmap_id
					ORDER BY a.created_at DESC, r.sort_order, l.sort_order'
				);
				foreach ($progressByStudent as $row) {
					if ($row['lesson_id'] !== null) {
						$studentProgress[$row['id']][] = $row;
					}
				}
			}
			View::render('learning/students', compact('students', 'studentProgress', 'csrf', 'message'));
		} else {
			View::render('learning/index', compact('roadmaps', 'lessons', 'csrf', 'message'));
		}
	}

	private function showRoadmapForm(?string $id, array $values, string $error = ''): void
	{
		$csrf = $this->csrfToken();
		View::render('learning/roadmap-form', compact('id', 'values', 'error', 'csrf'));
	}

	public function createRoadmap(): void
	{
		$this->showRoadmapForm(null, ['title' => '', 'sort_order' => '0']);
	}

	public function editRoadmap(string $id): void
	{
		$roadmap = Database::first('SELECT id, title, sort_order FROM learning_roadmaps WHERE id = ?', [$id]);
		if (!$roadmap) {
			Response::abort(404, 'Không tìm thấy lộ trình.');
		}
		$this->showRoadmapForm($id, $roadmap);
	}

	public function saveRoadmap(?string $id = null): void
	{
		$this->checkCsrf();
		$values = ['title' => $this->input('title'), 'sort_order' => $this->input('sort_order')];
		$order = $this->order($values['sort_order']);
		if (!preg_match('/^.{1,255}$/us', $values['title']) || $order === null) {
			http_response_code(422);
			$this->showRoadmapForm($id, $values, 'Vui lòng nhập tên lộ trình (tối đa 255 ký tự) và thứ tự là số nguyên hợp lệ.');
			return;
		}
		if ($id === null) {
			Database::execute('INSERT INTO learning_roadmaps (title, sort_order) VALUES (?, ?)', [$values['title'], $order]);
		} else {
			$updated = Database::transaction(function () use ($id, $values, $order): bool {
				if (!Database::first('SELECT id FROM learning_roadmaps WHERE id = ? FOR UPDATE', [$id])) {
					return false;
				}
				Database::execute('UPDATE learning_roadmaps SET title = ?, sort_order = ? WHERE id = ?', [$values['title'], $order, $id]);
				return true;
			});
			if (!$updated) {
				Response::abort(404, 'Không tìm thấy lộ trình.');
			}
		}
		$this->message('success', 'Đã lưu lộ trình.');
	}

	public function deleteRoadmap(string $id): void
	{
		$this->checkCsrf();
		$result = Database::transaction(function () use ($id): string {
			if (!Database::first('SELECT id FROM learning_roadmaps WHERE id = ? FOR UPDATE', [$id])) {
				return 'missing';
			}
			if (Database::first('SELECT id FROM learning_lessons WHERE roadmap_id = ? LIMIT 1 FOR UPDATE', [$id])) {
				return 'not_empty';
			}
			Database::execute('DELETE FROM learning_roadmaps WHERE id = ?', [$id]);
			return 'deleted';
		});
		if ($result === 'missing') {
			Response::abort(404, 'Không tìm thấy lộ trình.');
		}
		if ($result === 'not_empty') {
			$this->message('danger', 'Không thể xóa lộ trình còn bài học. Hãy chuyển hoặc xóa các bài học trước.');
		}
		$this->message('success', 'Đã xóa lộ trình.');
	}

	private function showLessonForm(?string $id, array $values, string $error = ''): void
	{
		$roadmaps = Database::get('SELECT id, title FROM learning_roadmaps ORDER BY sort_order, id');
		$csrf = $this->csrfToken();
		View::render('learning/lesson-form', compact('id', 'values', 'roadmaps', 'error', 'csrf'));
	}

	public function createLesson(): void
	{
		$roadmapId = is_string($_GET['roadmap'] ?? null) ? $_GET['roadmap'] : '';
		$this->showLessonForm(null, ['roadmap_id' => $roadmapId, 'title' => '', 'description' => '', 'video' => '', 'sort_order' => '0']);
	}

	public function editLesson(string $id): void
	{
		$lesson = Database::first('SELECT roadmap_id, title, description, video_provider, video_id, sort_order FROM learning_lessons WHERE id = ?', [$id]);
		if (!$lesson) {
			Response::abort(404, 'Không tìm thấy bài học.');
		}
		$lesson['video'] = $lesson['video_provider'] === 'youtube'
			? $lesson['video_id']
			: 'https://www.tiktok.com/player/v1/' . $lesson['video_id'];
		$this->showLessonForm($id, $lesson);
	}

	public function saveLesson(?string $id = null): void
	{
		$this->checkCsrf();
		$values = [
			'roadmap_id' => $this->input('roadmap_id'),
			'title' => $this->input('title'),
			'description' => $this->input('description'),
			'video' => $this->input('video'),
			'sort_order' => $this->input('sort_order'),
		];
		$order = $this->order($values['sort_order']);
		$video = $this->video($values['video']);
		if (!preg_match('/^[1-9][0-9]{0,9}$/D', $values['roadmap_id']) ||
			!preg_match('/^.{1,255}$/us', $values['title']) ||
			strlen($values['description']) > 65535 || $video === null || $order === null) {
			http_response_code(422);
			$this->showLessonForm($id, $values, 'Vui lòng chọn lộ trình, nhập tên bài học (tối đa 255 ký tự), link YouTube hoặc TikTok hợp lệ và thứ tự là số nguyên. Mô tả tối đa 65535 byte.');
			return;
		}
		$result = Database::transaction(function () use ($id, $values, $video, $order): string {
			if (!Database::first('SELECT id FROM learning_roadmaps WHERE id = ? FOR UPDATE', [$values['roadmap_id']])) {
				return 'roadmap_missing';
			}
			if ($id === null) {
				$lessonId = 'lesson-' . bin2hex(random_bytes(12));
				Database::execute(
					'INSERT INTO learning_lessons (id, roadmap_id, title, description, video_provider, video_id, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)',
					[$lessonId, $values['roadmap_id'], $values['title'], $values['description'], $video['provider'], $video['id'], $order]
				);
			} else {
				if (!Database::first('SELECT id FROM learning_lessons WHERE id = ? FOR UPDATE', [$id])) {
					return 'lesson_missing';
				}
				Database::execute(
					'UPDATE learning_lessons SET roadmap_id = ?, title = ?, description = ?, video_provider = ?, video_id = ?, sort_order = ? WHERE id = ?',
					[$values['roadmap_id'], $values['title'], $values['description'], $video['provider'], $video['id'], $order, $id]
				);
			}
			return 'saved';
		});
		if ($result === 'lesson_missing') {
			Response::abort(404, 'Không tìm thấy bài học.');
		}
		if ($result === 'roadmap_missing') {
			http_response_code(422);
			$this->showLessonForm($id, $values, 'Lộ trình không còn tồn tại. Vui lòng chọn lộ trình khác.');
			return;
		}
		$this->message('success', 'Đã lưu bài học.');
	}

	public function deleteLesson(string $id): void
	{
		$this->checkCsrf();
		$result = Database::transaction(function () use ($id): string {
			if (!Database::first('SELECT id FROM learning_lessons WHERE id = ? FOR UPDATE', [$id])) {
				return 'missing';
			}
			if (Database::first('SELECT account_id FROM learning_progress WHERE lesson_id = ? LIMIT 1 FOR UPDATE', [$id])) {
				return 'has_progress';
			}
			Database::execute('DELETE FROM learning_lessons WHERE id = ?', [$id]);
			return 'deleted';
		});
		if ($result === 'missing') {
			Response::abort(404, 'Không tìm thấy bài học.');
		}
		if ($result === 'has_progress') {
			$this->message('danger', 'Không thể xóa bài học đã có học viên hoàn thành.');
		}
		$this->message('success', 'Đã xóa bài học.');
	}
}
