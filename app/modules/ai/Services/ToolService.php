<?php

namespace App\AI\Services;

use InvalidArgumentException;

/**
 * Khung chung cho các bộ công cụ AI được gọi.
 */
abstract class ToolService
{
	abstract public function declarations(): array;

	/**
	 * @throws InvalidArgumentException khi tham số sai
	 */
	abstract protected function call(string $name, array $args): array;

	/**
	 * Tham số do AI sinh ra. Tham số sai được trả lại để AI tự sửa.
	 */
	public function run(string $name, array $args): array
	{
		try {
			return $this->call($name, $args);
		} catch (InvalidArgumentException $e) {
			return ['error' => $e->getMessage()];
		}
	}

	protected function nameSchema(array $names): array
	{
		// Gemini không nhận enum rỗng
		return ['type' => 'string'] + ($names ? ['enum' => array_values($names)] : []);
	}

	// =========================
	// ARGUMENT
	// =========================

	protected function text(array $args, string $key): string
	{
		$value = $args[$key] ?? '';

		return is_scalar($value) ? mb_substr(trim((string) $value), 0, 100) : '';
	}

	protected function option(array $args, string $key, array $options): ?string
	{
		$value = $this->text($args, $key);

		if ($value === '') {
			return null;
		}

		if (!in_array($value, $options, true)) {
			throw new InvalidArgumentException("{$key} phải là một trong: " . implode(', ', $options) . '.');
		}

		return $value;
	}

	protected function idByName(array $args, string $key, array $names): ?int
	{
		$value = $this->text($args, $key);

		if ($value === '') {
			return null;
		}

		$id = array_search($value, $names, true);

		if ($id === false) {
			throw new InvalidArgumentException("{$key} phải là một trong: " . implode(', ', $names) . '.');
		}

		return $id;
	}

	protected function number(array $args, string $key): ?float
	{
		if (!isset($args[$key])) {
			return null;
		}

		if (!is_numeric($args[$key])) {
			throw new InvalidArgumentException("{$key} phải là số.");
		}

		return (float) $args[$key];
	}
}
