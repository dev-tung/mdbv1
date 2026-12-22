<?php

namespace App\AI\Services;

use App\AI\Config\AIConfig;
use App\AI\Repositories\ShopDataRepository;
use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Các công cụ chỉ đọc để AI của quản trị tra dữ liệu nội bộ. Không dùng cho chat của khách.
 */
class ShopToolService extends ToolService
{
	private const SORTS = ['newest', 'price_asc', 'price_desc', 'stock_asc', 'stock_desc'];

	private const ORDER_STATUSES = ['pending', 'completed'];

	private const PAYMENTS = ['unpaid', 'partial', 'paid'];

	private const MAX_REPORT_YEARS = 5;

	private const MAX_REPORT_DAYS = 31;

	// Không gửi cho AI theo từng sản phẩm
	private const INTERNAL_FIELDS = ['id', 'import_amount', 'stock_without_cost'];

	// Lọc từ ngày này là lấy mọi khách có ngày tạo
	private const MIN_DATE = '1970-01-01';

	private readonly ShopDataRepository $repository;

	public function __construct()
	{
		$this->repository = new ShopDataRepository();
	}

	// =========================
	// DECLARATION
	// =========================

	public function declarations(): array
	{
		return [
			[
				'name' => 'count_customers',
				'description' => 'Đếm tổng số khách hàng. Truyền date_from và date_to để đếm thêm khách mới trong khoảng ngày đó.',
				'parameters' => [
					'type' => 'object',
					'properties' => [
						'date_from' => ['type' => 'string', 'description' => 'Từ ngày, dạng YYYY-MM-DD'],
						'date_to' => ['type' => 'string', 'description' => 'Đến hết ngày, dạng YYYY-MM-DD'],
					],
				],
			],
			[
				'name' => 'get_inventory_summary',
				'description' => 'Số sản phẩm, tổng tồn kho và tiền tồn kho (giá trị hàng tồn theo giá nhập) của cả cửa hàng, chia theo danh mục.',
			],
			[
				'name' => 'search_products',
				'description' => 'Tìm sản phẩm để xem giá bán và tồn kho. Trả về tổng số kết quả, tổng tồn và tối đa '
					. AIConfig::TOOL_MAX_ROWS . ' sản phẩm đầu tiên.',
				'parameters' => [
					'type' => 'object',
					'properties' => [
						'keyword' => ['type' => 'string', 'description' => 'Các từ có trong tên sản phẩm, đúng thứ tự, vd. "astrox 99". Không đưa tên danh mục và thương hiệu vào đây.'],
						'category' => $this->nameSchema($this->repository->getCategories()),
						'brand' => $this->nameSchema($this->repository->getBrands()),
						'in_stock' => ['type' => 'boolean', 'description' => 'true: còn hàng, false: hết hàng, bỏ trống: tất cả'],
						'min_price' => ['type' => 'number', 'description' => 'Giá website thấp nhất, đơn vị đồng'],
						'max_price' => ['type' => 'number', 'description' => 'Giá website cao nhất, đơn vị đồng'],
						'sort' => ['type' => 'string', 'enum' => self::SORTS],
					],
				],
			],
			[
				'name' => 'get_sales_report',
				'description' => 'Doanh thu, số đơn và số lượng bán trong khoảng ngày. Dùng group_by để chia theo ngày, tháng hoặc xem sản phẩm bán nhiều nhất.',
				'parameters' => [
					'type' => 'object',
					'properties' => [
						'date_from' => ['type' => 'string', 'description' => 'Từ ngày, dạng YYYY-MM-DD'],
						'date_to' => ['type' => 'string', 'description' => 'Đến hết ngày, dạng YYYY-MM-DD'],
						'group_by' => [
							'type' => 'string',
							'enum' => ['day', 'month', 'product_by_revenue', 'product_by_quantity'],
							'description' => 'day chỉ dùng cho tối đa ' . self::MAX_REPORT_DAYS . ' ngày. product_by_* trả tối đa '
								. AIConfig::TOOL_MAX_ROWS . ' sản phẩm đứng đầu.',
						],
					],
					'required' => ['date_from', 'date_to'],
				],
			],
			[
				'name' => 'search_orders',
				'description' => 'Tìm đơn hàng, đơn mới nhất trước. Trả về tổng số đơn, tổng tiền, đã trả, còn nợ và tối đa '
					. AIConfig::TOOL_MAX_ROWS . ' đơn đầu tiên. Bỏ trống ngày để tìm mọi thời gian.',
				'parameters' => [
					'type' => 'object',
					'properties' => [
						'date_from' => ['type' => 'string', 'description' => 'Từ ngày, dạng YYYY-MM-DD'],
						'date_to' => ['type' => 'string', 'description' => 'Đến hết ngày, dạng YYYY-MM-DD'],
						'status' => ['type' => 'string', 'enum' => self::ORDER_STATUSES, 'description' => 'pending: chưa hoàn thành, completed: hoàn thành'],
						'payment' => ['type' => 'string', 'enum' => self::PAYMENTS, 'description' => 'unpaid: chưa trả, partial: trả một phần, paid: đã trả đủ'],
					],
				],
			],
			[
				'name' => 'get_debt_summary',
				'description' => 'Tổng tiền khách còn nợ cửa hàng trên mọi đơn hàng, chia theo tình trạng thanh toán.',
			],
			[
				'name' => 'get_order',
				'description' => 'Chi tiết một đơn hàng theo mã đơn, gồm các sản phẩm trong đơn.',
				'parameters' => [
					'type' => 'object',
					'properties' => [
						'order_id' => ['type' => 'integer', 'description' => 'Mã đơn hàng'],
					],
					'required' => ['order_id'],
				],
			],
		];
	}

	// =========================
	// RUN
	// =========================

	protected function call(string $name, array $args): array
	{
		return match ($name) {
			'count_customers' => $this->countCustomers($args),
			'get_inventory_summary' => $this->getInventorySummary(),
			'search_products' => $this->searchProducts($args),
			'get_sales_report' => $this->getSalesReport($args),
			'search_orders' => $this->searchOrders($args),
			'get_debt_summary' => $this->getDebtSummary(),
			'get_order' => $this->getOrder($args),
			default => throw new InvalidArgumentException("Không có công cụ {$name}."),
		};
	}

	private function countCustomers(array $args): array
	{
		$result = ['total' => $this->repository->countCustomers()];

		if ($this->text($args, 'date_from') === '' && $this->text($args, 'date_to') === '') {
			return $result;
		}

		[$dateFrom, $dateTo] = $this->dateRange($args);

		return $result + [
			'date_from' => $dateFrom,
			'date_to' => $dateTo,
			'new_customers' => $this->repository->countCustomers($dateFrom, $dateTo),
			'without_created_date' => $result['total'] - $this->repository->countCustomers(self::MIN_DATE),
		];
	}

	private function getInventorySummary(): array
	{
		$groups = [];

		foreach ($this->repository->getProducts() as $product) {
			$groups[$product['category'] ?? 'Chưa phân loại'][] = $product;
		}

		$categories = [];

		foreach ($groups as $category => $products) {
			$categories[] = ['category' => $category] + $this->summarize($products);
		}

		usort($categories, fn (array $a, array $b) => $b['stock'] <=> $a['stock']);

		return [
			'total' => $this->summarize(array_merge(...array_values($groups))),
			'categories' => $categories,
		];
	}

	private function summarize(array $products): array
	{
		return [
			'products' => count($products),
			'active_products' => count(array_filter($products, fn (array $product) => $product['active'])),
			'products_in_stock' => count(array_filter($products, fn (array $product) => $product['stock'] > 0)),
			'stock' => array_sum(array_column($products, 'stock')),
			'stock_value' => (int) round(array_sum(array_column($products, 'import_amount'))),
			'stock_without_cost' => array_sum(array_column($products, 'stock_without_cost')),
		];
	}

	private function searchProducts(array $args): array
	{
		$inStock = isset($args['in_stock']) ? filter_var($args['in_stock'], FILTER_VALIDATE_BOOLEAN) : null;
		$minPrice = $this->number($args, 'min_price');
		$maxPrice = $this->number($args, 'max_price');

		$products = $this->repository->getProducts([
			// Procedure tìm bằng LIKE, thay khoảng trắng để các từ không cần liền nhau
			'keyword' => preg_replace('/\s+/u', '%', $this->text($args, 'keyword')),
			'category_id' => $this->idByName($args, 'category', $this->repository->getCategories()),
			'brand_id' => $this->idByName($args, 'brand', $this->repository->getBrands()),
		]);

		// Lọc giá ở đây vì procedure lọc theo giá gốc, không phải giá đang bán
		$products = array_filter(
			$products,
			fn (array $product) => ($inStock === null || ($product['stock'] > 0) === $inStock)
				&& ($minPrice === null || $product['website_price'] >= $minPrice)
				&& ($maxPrice === null || ($product['website_price'] !== null && $product['website_price'] <= $maxPrice)),
		);

		usort($products, $this->comparator($this->text($args, 'sort')));

		return [
			'total_found' => count($products),
			'total_stock' => array_sum(array_column($products, 'stock')),
			'products' => array_map(
				fn (array $product) => array_diff_key($product, array_flip(self::INTERNAL_FIELDS)),
				array_slice($products, 0, AIConfig::TOOL_MAX_ROWS),
			),
		];
	}

	private function comparator(string $sort): callable
	{
		return match ($sort) {
			// Sản phẩm chưa có giá luôn xếp cuối
			'price_asc' => fn (array $a, array $b) => ($a['website_price'] ?? PHP_INT_MAX) <=> ($b['website_price'] ?? PHP_INT_MAX),
			'price_desc' => fn (array $a, array $b) => $b['website_price'] <=> $a['website_price'],
			'stock_asc' => fn (array $a, array $b) => $a['stock'] <=> $b['stock'],
			'stock_desc' => fn (array $a, array $b) => $b['stock'] <=> $a['stock'],
			default => fn (array $a, array $b) => $b['id'] <=> $a['id'],
		};
	}

	private function getSalesReport(array $args): array
	{
		[$dateFrom, $dateTo] = $this->dateRange($args);
		$groupBy = $this->option($args, 'group_by', ['day', 'month', 'product_by_revenue', 'product_by_quantity']);

		if ((int) $dateTo - (int) $dateFrom >= self::MAX_REPORT_YEARS) {
			throw new InvalidArgumentException('Khoảng ngày tối đa ' . self::MAX_REPORT_YEARS . ' năm.');
		}

		if ($groupBy === 'day' && (new DateTimeImmutable($dateFrom))->diff(new DateTimeImmutable($dateTo))->days >= self::MAX_REPORT_DAYS) {
			throw new InvalidArgumentException('Chia theo ngày tối đa ' . self::MAX_REPORT_DAYS . ' ngày, hãy dùng month.');
		}

		$sales = $this->repository->getSales($dateFrom, $dateTo);
		$pending = $this->repository->getOrders([
			'date_from' => $dateFrom,
			'date_to' => $dateTo,
			'status' => 'pending',
		], 0);

		$report = [
			'date_from' => $dateFrom,
			'date_to' => $dateTo,
		] + $this->summarizeSales($sales) + [
			'pending_orders' => $pending['total_found'],
			'pending_amount' => $pending['total_amount'],
		];

		return $groupBy === null ? $report : $report + ['groups' => $this->groupSales($sales, $groupBy)];
	}

	private function groupSales(array $sales, string $groupBy): array
	{
		$groups = [];

		foreach ($sales as $sale) {
			$key = match ($groupBy) {
				'day' => $sale['date'],
				'month' => substr($sale['date'], 0, 7),
				default => $sale['product'],
			};

			$groups[$key][] = $sale;
		}

		$rows = [];

		foreach ($groups as $key => $items) {
			$rows[] = ['group' => (string) $key] + $this->summarizeSales($items);
		}

		if ($groupBy === 'day' || $groupBy === 'month') {
			usort($rows, fn (array $a, array $b) => $a['group'] <=> $b['group']);

			return $rows;
		}

		$field = $groupBy === 'product_by_quantity' ? 'quantity' : 'revenue';

		usort($rows, fn (array $a, array $b) => $b[$field] <=> $a[$field]);

		return array_slice($rows, 0, AIConfig::TOOL_MAX_ROWS);
	}

	private function summarizeSales(array $sales): array
	{
		return [
			'orders' => count(array_unique(array_column($sales, 'order_id'))),
			'quantity' => array_sum(array_column($sales, 'quantity')),
			'revenue' => (int) round(array_sum(array_column($sales, 'revenue'))),
		];
	}

	private function searchOrders(array $args): array
	{
		return $this->repository->getOrders([
			'date_from' => $this->date($args, 'date_from'),
			'date_to' => $this->date($args, 'date_to'),
			'status' => $this->option($args, 'status', self::ORDER_STATUSES),
			'payment' => $this->option($args, 'payment', self::PAYMENTS),
		], AIConfig::TOOL_MAX_ROWS);
	}

	private function getDebtSummary(): array
	{
		// Đơn ghi paid vẫn có thể còn nợ, nên tổng phải lấy từ mọi đơn
		$result = ['total_debt' => $this->repository->getOrders([], 0)['debt_amount']];

		foreach (self::PAYMENTS as $payment) {
			$orders = $this->repository->getOrders(['payment' => $payment], 0);

			$result['by_payment'][] = [
				'payment' => $payment,
				'debt' => $orders['debt_amount'],
			];
		}

		return $result;
	}

	private function getOrder(array $args): array
	{
		$id = (int) $this->number($args, 'order_id');

		return $this->repository->getOrder($id)
			?? throw new InvalidArgumentException("Không có đơn hàng {$id}.");
	}

	// =========================
	// ARGUMENT
	// =========================

	/**
	 * @return array [date_from, date_to]
	 */
	private function dateRange(array $args): array
	{
		$dateFrom = $this->date($args, 'date_from');
		$dateTo = $this->date($args, 'date_to');

		if ($dateFrom === null || $dateTo === null || $dateFrom > $dateTo) {
			throw new InvalidArgumentException('Cần đủ date_from và date_to, date_from không được sau date_to.');
		}

		return [$dateFrom, $dateTo];
	}

	private function date(array $args, string $key): ?string
	{
		$value = $this->text($args, $key);

		if ($value === '') {
			return null;
		}

		$date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

		if (!$date || $date->format('Y-m-d') !== $value) {
			throw new InvalidArgumentException("{$key} phải là ngày hợp lệ dạng YYYY-MM-DD.");
		}

		return $value;
	}
}
