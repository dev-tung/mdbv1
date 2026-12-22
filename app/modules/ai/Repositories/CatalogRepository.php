<?php

namespace App\AI\Repositories;

use App\Shop\Repositories\BrandRepository;
use App\Shop\Repositories\CategoryRepository;
use App\Shop\Repositories\ProductRepository;

/**
 * Dữ liệu công khai cho chat của khách: đúng những gì khách đã xem được trên website.
 * Các procedure trả cả số tồn và lô nhập, không được chuyển các trường đó ra ngoài lớp này.
 * Về tồn kho chỉ cho biết còn hay hết hàng, giống nhãn trên trang sản phẩm.
 */
class CatalogRepository
{
	private const PAGE_PATH = PATH_ROOT . '/app/modules/website/Views/pages/';

	private readonly ProductRepository $productRepository;
	private readonly CategoryRepository $categoryRepository;
	private readonly BrandRepository $brandRepository;

	public function __construct()
	{
		$this->productRepository = new ProductRepository();
		$this->categoryRepository = new CategoryRepository();
		$this->brandRepository = new BrandRepository();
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

		$rows = $this->productRepository->getList([
			'status' => 'active',
			'website' => 1,
		] + $filters)[0] ?? [];

		return array_map(
			fn (array $row) => $this->formatProduct($row, $brands[$row['brand_id']] ?? null),
			$rows,
		);
	}

	public function getProduct(int $id): ?array
	{
		$result = $this->productRepository->getShow((string) $id, true);
		$row = $result[0][0] ?? null;

		if (!$row || $row['status'] !== 'active') {
			return null;
		}

		return $this->formatProduct($row, $row['brand_name']) + [
			'attributes' => array_map(
				fn (array $attribute) => [
					'name' => $this->clean($attribute['attribute_name']),
					'value' => $this->clean($attribute['attribute_value']),
				],
				$result[2] ?? [],
			),
		];
	}

	private function formatProduct(array $row, ?string $brand): array
	{
		$price = (int) $row['price'];
		$salePrice = (int) $row['sale_price'];

		// Giá null nghĩa là chưa nhập giá
		return [
			'id' => (int) $row['id'],
			'name' => $row['name'],
			'category' => $row['category_name'],
			'brand' => $brand,
			'price' => ($salePrice > 0 && $salePrice < $price ? $salePrice : $price) ?: null,
			'original_price' => $price ?: null,
			'in_stock' => (int) $row['stock'] > 0,
			'link' => '/product/' . (int) $row['id'],
		];
	}

	/* =================================================
	   PAGE
	================================================= */

	/**
	 * Nội dung chữ của một trang tĩnh, đọc thẳng từ view để AI luôn nói giống website.
	 */
	public function getPageText(string $view): string
	{
		$html = file_get_contents(self::PAGE_PATH . $view . '.php');
		$html = preg_replace('~<(script|style|svg)\b.*?</\1>~is', '', $html);

		return $this->clean(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
	}

	private function clean(?string $text): string
	{
		return trim(preg_replace('/\s+/u', ' ', (string) $text));
	}
}
