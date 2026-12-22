<?php

namespace App\AI\Providers\Gemini;

use App\AI\Config\AIConfig;
use DomainException;

class GeminiProvider
{
	private const BASE_URL = 'https://generativelanguage.googleapis.com/v1beta/models/';

	/**
	 * @param array $messages Danh sách ['role' => 'user'|'assistant', 'content' => string]
	 * @param array $tools Khai báo các hàm AI được gọi
	 * @param callable $runTool fn (string $name, array $args): array
	 */
	public function generate(string $systemPrompt, array $messages, array $tools, callable $runTool): string
	{
		$contents = array_map(
			fn (array $message) => [
				'role' => $message['role'] === 'assistant' ? 'model' : 'user',
				'parts' => [['text' => $message['content']]],
			],
			$messages,
		);

		for ($round = 0; ; $round++) {
			$canUseTools = $round < AIConfig::MAX_TOOL_ROUNDS;

			$response = $this->request([
				'systemInstruction' => [
					'parts' => [['text' => $systemPrompt]],
				],
				'contents' => $contents,
				'tools' => [['functionDeclarations' => $tools]],
				'toolConfig' => [
					// Hết lượt tra thì buộc AI trả lời bằng dữ liệu đã có
					'functionCallingConfig' => ['mode' => $canUseTools ? 'AUTO' : 'NONE'],
				],
				'generationConfig' => [
					'maxOutputTokens' => AIConfig::MAX_OUTPUT_TOKENS,
				],
			]);

			$content = $response['candidates'][0]['content'] ?? [];
			$calls = array_column($content['parts'] ?? [], 'functionCall');

			if (!$calls || !$canUseTools) {
				return $this->extractText($response);
			}

			$contents[] = $this->restoreContent($content);
			$contents[] = [
				'role' => 'user',
				'parts' => array_map(fn (array $call) => $this->runCall($call, $runTool), $calls),
			];
		}
	}

	// =========================
	// TOOL
	// =========================

	private function runCall(array $call, callable $runTool): array
	{
		return [
			'functionResponse' => array_filter([
				'id' => $call['id'] ?? null,
				'name' => $call['name'],
				'response' => $runTool($call['name'], $call['args'] ?? []),
			]),
		];
	}

	/**
	 * Gemini cần nhận lại nguyên lượt gọi hàm, gồm cả thoughtSignature.
	 * json_decode biến args rỗng {} thành [], phải đổi lại thành object.
	 */
	private function restoreContent(array $content): array
	{
		foreach ($content['parts'] as &$part) {
			if (isset($part['functionCall']['args'])) {
				$part['functionCall']['args'] = (object) $part['functionCall']['args'];
			}
		}

		return $content;
	}

	// =========================
	// REQUEST
	// =========================

	private function request(array $payload): array
	{
		$apiKey = AIConfig::apiKey();

		if ($apiKey === '') {
			throw new DomainException('Chưa cấu hình GEMINI_API_KEY.');
		}

		$ch = curl_init(self::BASE_URL . rawurlencode(AIConfig::model()) . ':generateContent');

		curl_setopt_array($ch, [
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json',
				'x-goog-api-key: ' . $apiKey,
			],
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_TIMEOUT => AIConfig::TIMEOUT,
		]);

		$body = curl_exec($ch);
		$error = curl_error($ch);
		$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

		curl_close($ch);

		if ($body === false) {
			error_log("Gemini cURL error: {$error}");

			throw new DomainException('Không kết nối được tới Gemini. Vui lòng thử lại.');
		}

		$data = json_decode($body, true);

		if ($status !== 200 || !is_array($data)) {
			error_log("Gemini HTTP {$status}: " . mb_substr($body, 0, 1000));

			throw new DomainException($this->errorMessage($status));
		}

		return $data;
	}

	private function errorMessage(int $status): string
	{
		return match ($status) {
			400, 401, 403, 404 => 'Gemini từ chối yêu cầu. Hãy kiểm tra GEMINI_API_KEY và GEMINI_MODEL.',
			429 => 'Đã vượt hạn mức Gemini. Vui lòng thử lại sau.',
			default => 'Gemini đang gặp sự cố. Vui lòng thử lại sau.',
		};
	}

	// =========================
	// RESPONSE
	// =========================

	private function extractText(array $response): string
	{
		$candidate = $response['candidates'][0] ?? [];
		$text = '';

		foreach ($candidate['content']['parts'] ?? [] as $part) {
			// Bỏ qua phần suy luận nội bộ của model
			if (empty($part['thought'])) {
				$text .= $part['text'] ?? '';
			}
		}

		$text = trim($text);
		$reason = $response['promptFeedback']['blockReason'] ?? ($candidate['finishReason'] ?? 'UNKNOWN');

		if ($text === '') {
			error_log("Gemini empty response: {$reason}");

			throw new DomainException('Gemini không trả lời được nội dung này. Hãy thử diễn đạt lại.');
		}

		if ($reason === 'MAX_TOKENS') {
			$text .= "\n\n(Câu trả lời bị cắt vì quá dài.)";
		}

		return $text;
	}
}
