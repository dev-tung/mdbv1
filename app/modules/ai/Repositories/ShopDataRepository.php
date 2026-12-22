<?php

namespace App\AI\Repositories;

use App\Shop\Repositories\BrandRepository;
use App\Shop\Repositories\CategoryRepository;
use App\Shop\Repositories\CustomerRepository;
use App\Shop\Repositories\OrderRepository;
use App\Shop\Repositories\ProductRepository;
use App\Shop\Repositories\ReportRepository;

/**
 * Dữ liệu cửa hàng mà AI được đọc, lấy qua store procedure của module shop.
 * Các procedure này trả cả giá nhập và thông tin cá nhân của khách. Kết quả được gửi
 * tới Google, nên chỉ lấy ra đúng các trường cần dùng. Tiền tồn kho (import_amount)
 * chỉ dùng để cộng tổng, không gửi theo từng sản phẩm.
 */
class ShopDataRepository
{
	private readonly CustomerRepository $customerRepository;
	private readonly ProductRepository $productRepository;
	private readonly ReportRepository $reportRepository;
	private readonly OrderRepository $orderRepository;
	private readonly CategoryRepository $categoryRepository;
	private readonly BrandRepository $brandRepository;

	public function __construct()
	{
		$this->customerRepository = new CustomerRepository();
		$this->productRepository = new ProductRepository();
		$this->reportRepository = new ReportRepository();
		$this->orderRepository = new OrderRepository();
		$this->categoryRepository = new CategoryRepository();
		$this->brandRepository = new BrandRepository();
	}

	/* =================================================
	   CUSTOMER
	================================================= */

	public function countCustomers(?string $dateFrom = null, ?string $dateTo = null): int
	{
		// Chỉ cần tổng số, không lấy dòng khách nào
		$result = $this->customerRepository->getList([
			'date_from' => $dateFrom,
			'date_to' => $dateTo,
			'page' => 1,
			'per_page' => 0,
		]);

		return (int) ($result[1][0]['total'] ?? 0);
	}

	/* =================================================
	   PRODUCT
	================================================= */

	/**
	 * @return array [id => tên]
	 */
	public function getCategories(): array
	{
		return array_column($this->categoryRepository->getList()[0] ?? [], 'name', 'id');
	}

	/**
	 * @return array [id => tên]
	 */
	public function getBrands(): array
	{
		return array_column($this->brandRepository->getList()[0] ?? [], 'name', 'id');
	}

	/**
	 * @param array $filters keyword, category_id, brand_id
	 */
	public function getProducts(array $filters = []): array
	{
		$brands = $this->getBrands();
		$lots = $this->getLots();

		return array_map(
			function (array $row) use ($brands, $lots) {
				$price = (int) $row['price'];
				$salePrice = (int) $row['sale_price'];
				$productLots = $lots[$row['id']] ?? [];
				$counterPrices = array_filter(array_column($productLots, 'selling_price'));
				$lotsWithoutCost = array_filter($productLots, fn (array $lot) => $lot['import_amount'] <= 0);

				// Giá null nghĩa là chưa nhập giá
				return [
					'id' => (int) $row['id'],
					'name' => $row['name'],
					'category' => $row['category_name'],
					'brand' => $brands[$row['brand_id']] ?? null,
					'active' => $row['status'] === 'active',
					'stock' => array_sum(array_column($productLots, 'quantity')),
					'website_price' => ($salePrice > 0 && $salePrice < $price ? $salePrice : $price) ?: null,
					'original_price' => $price ?: null,
					'counter_price_min' => $counterPrices ? min($counterPrices) : null,
					'counter_price_max' => $counterPrices ? max($counterPrices) : null,
					'import_amount' => array_sum(array_column($productLots, 'import_amount')),
					'stock_without_cost' => array_sum(array_column($lotsWithoutCost, 'quantity')),
				];
			},
			$this->productRepository->getList($filters)[0] ?? [],
		);
	}

	/**
	 * Các lô còn hàng theo sản phẩm. Cột stock của sp_product_list chỉ tính một lô,
	 * nên tồn kho phải cộng từ báo cáo tồn.
	 */
	private function getLots(): array
	{
		$lots = [];

		foreach ($this->reportRepository->getInventory(['stock' => 1])[0] ?? [] as $row) {
			$lots[$row['product_id']][] = [
				'quantity' => (int) $row['quantity'],
				'selling_price' => (int) $row['selling_price'],
				'import_amount' => (float) $row['total_import_amount'],
			];
		}

		return $lots;
	}

	/* =================================================
	   ORDER
	================================================= */

	/**
	 * Các dòng hàng đã bán trong khoảng ngày. sp_report_revenue chỉ nhận ngày, tháng hoặc năm,
	 * nên lấy theo năm rồi lọc lại.
	 */
	public function getSales(string $dateFrom, string $dateTo): array
	{
		$sales = [];

		foreach (range((int) substr($dateFrom, 0, 4), (int) substr($dateTo, 0, 4)) as $year) {
			foreach ($this->reportRepository->getRevenue(['mode' => 'year', 'year' => $year])[0] ?? [] as $row) {
				$date = substr($row['created_at'], 0, 10);

				if ($date >= $dateFrom && $date <= $dateTo) {
					$sales[] = [
						'order_id' => (int) $row['revenue_id'],
						'date' => $date,
						'product' => trim($row['product_name']),
						'quantity' => (int) $row['quantity'],
						'revenue' => (float) $row['revenue'],
					];
				}
			}
		}

		return $sales;
	}

	/**
	 * @param array $filters date_from, date_to, payment, status
	 */
	public function getOrders(array $filters, int $limit): array
	{
		$result = $this->orderRepository->getList($filters + ['page' => 1, 'per_page' => $limit]);
		$summary = $result[1][0] ?? [];

		return [
			'total_found' => (int) ($summary['total'] ?? 0),
			'total_amount' => (int) round((float) ($summary['total_amount'] ?? 0)),
			'paid_amount' => (int) round((float) ($summary['paid_amount'] ?? 0)),
			'debt_amount' => (int) round((float) ($summary['debt_amount'] ?? 0)),
			'orders' => array_map($this->formatOrder(...), $result[0] ?? []),
		];
	}

	public function getOrder(int $id): ?array
	{
		$result = $this->orderRepository->show($id);

		if (empty($result[0][0])) {
			return null;
		}

		return $this->formatOrder($result[0][0]) + [
			'items' => array_map(
				fn (array $row) => [
					'product' => trim($row['product_name']),
					'quantity' => (int) $row['quantity'],
					'selling_price' => (int) $row['selling_price'],
					'is_gift' => (bool) $row['is_gift'],
					'total_amount' => (int) round((float) $row['total_amount']),
				],
				$result[1] ?? [],
			),
		];
	}

	/**
	 * Bỏ tên khách, mô tả và ghi chú vì có thể chứa thông tin cá nhân.
	 */
	private function formatOrder(array $row): array
	{
		return [
			'id' => (int) $row['id'],
			'date' => substr($row['created_at'], 0, 10),
			'status' => $row['status'],
			'payment' => $row['payment'],
			'total_amount' => (int) round((float) $row['total_amount']),
			'paid_amount' => (int) round((float) $row['paid_amount']),
			'debt_amount' => (int) round((float) $row['debt_amount']),
		];
	}
}
