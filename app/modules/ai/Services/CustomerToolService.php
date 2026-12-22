<?php

namespace App\AI\Services;

use App\AI\Config\AIConfig;
use App\AI\Repositories\CatalogRepository;
use InvalidArgumentException;

/**
 * Các công cụ cho chat của khách trên website. Chỉ thêm công cụ đọc dữ liệu đã công khai.
 */
class CustomerToolService extends ToolService
{
	private const SORTS = ['newest', 'price_asc', 'price_desc'];

	// [view, link]
	private const PAGES = [
		'contact' => ['contact', '/contact'],
		'stringing_prices' => ['string', '/string'],
		'warranty' => ['warranty-policy', '/warranty-policy'],
		'shipping' => ['shipping-policy', '/shipping-policy'],
		'return' => ['return-policy', '/return-policy'],
	];

	private readonly CatalogRepository $repository;

	public function __construct()
	{
		$this->repository = new CatalogRepository();
	}

	// =========================
	// DECLARATION
	// =========================

	public function declarations(): array
	{
		return [
			[
				'name' => 'search_products',
				'description' => 'Tìm sản phẩm trên website để xem tên, giá, còn hàng hay không và link. Trả về tối đa '
					. AIConfig::CUSTOMER_TOOL_MAX_ROWS . ' sản phẩm, sản phẩm có giá xếp trước.',
				'parameters' => [
					'type' => 'object',
					'properties' => [
						'keyword' => ['type' => 'string', 'description' => 'Các từ có trong tên sản phẩm, đúng thứ tự, vd. "astrox 99". Không đưa tên danh mục và thương hiệu vào đây.'],
						'category' => $this->nameSchema($this->repository->getCategories()),
						'brand' => $this->nameSchema($this->repository->getBrands()),
						'in_stock' => ['type' => 'boolean', 'description' => 'true: chỉ lấy sản phẩm còn hàng, bỏ trống: tất cả'],
						'min_price' => ['type' => 'number', 'description' => 'Giá thấp nhất, đơn vị đồng'],
						'max_price' => ['type' => 'number', 'description' => 'Giá cao nhất, đơn vị đồng'],
						'sort' => ['type' => 'string', 'enum' => self::SORTS],
					],
				],
			],
			[
				'name' => 'get_product',
				'description' => 'Thông số của một sản phẩm, vd. độ cứng, trọng lượng, mức căng, màu sắc.',
				'parameters' => [
					'type' => 'object',
					'properties' => [
						'product_id' => ['type' => 'integer', 'description' => 'id lấy từ search_products'],
					],
					'required' => ['product_id'],
				],
			],
			[
				'name' => 'get_store_page',
				'description' => 'Nội dung một trang thông tin của cửa hàng: địa chỉ và liên hệ, bảng giá căng cước, chính sách bảo hành, vận chuyển, đổi trả.',
				'parameters' => [
					'type' => 'object',
					'properties' => [
						'page' => ['type' => 'string', 'enum' => array_keys(self::PAGES)],
					],
					'required' => ['page'],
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
			'search_products' => $this->searchProducts($args),
			'get_product' => $this->getProduct($args),
			'get_store_page' => $this->getStorePage($args),
			default => throw new InvalidArgumentException("Không có công cụ {$name}."),
		};
	}

	private function searchProducts(array $args): array
	{
		$inStock = isset($args['in_stock']) ? filter_var($args['in_stock'], FILTER_VALIDATE_BOOLEAN) : null;
		$minPrice = $this->number($args, 'min_price');
		$maxPrice = $this->number($args, 'max_price');
		$sort = $this->option($args, 'sort', self::SORTS);

		$products = $this->repository->getProducts([
			// Procedure tìm bằng LIKE, thay khoảng trắng để các từ không cần liền nhau
			'keyword' => preg_replace('/\s+/u', '%', $this->text($args, 'keyword')),
			'category_id' => $this->idByName($args, 'category', $this->repository->getCategories()),
			'brand_id' => $this->idByName($args, 'brand', $this->repository->getBrands()),
		]);

		// Lọc giá ở đây vì procedure lọc theo giá gốc, không phải giá đang bán
		$products = array_filter(
			$products,
			fn (array $product) => ($inStock === null || $product['in_stock'] === $inStock)
				&& ($minPrice === null || $product['price'] >= $minPrice)
				&& ($maxPrice === null || ($product['price'] !== null && $product['price'] <= $maxPrice)),
		);

		// Sản phẩm có giá luôn xếp trước
		usort(
			$products,
			fn (array $a, array $b) => ($a['price'] === null) <=> ($b['price'] === null)
				?: match ($sort) {
					'price_asc' => $a['price'] <=> $b['price'],
					'price_desc' => $b['price'] <=> $a['price'],
					default => $b['in_stock'] <=> $a['in_stock'],
				}
				?: $b['id'] <=> $a['id'],
		);

		return [
			'total_found' => count($products),
			'products' => array_slice($products, 0, AIConfig::CUSTOMER_TOOL_MAX_ROWS),
		];
	}

	private function getProduct(array $args): array
	{
		$id = (int) $this->number($args, 'product_id');

		return $this->repository->getProduct($id)
			?? throw new InvalidArgumentException("Không có sản phẩm {$id}.");
	}

	private function getStorePage(array $args): array
	{
		$page = $this->option($args, 'page', array_keys(self::PAGES))
			?? throw new InvalidArgumentException('Cần truyền page.');

		[$view, $link] = self::PAGES[$page];

		return [
			'link' => $link,
			'content' => $this->repository->getPageText($view),
		];
	}
}
