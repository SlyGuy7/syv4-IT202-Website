<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Forms\ProductForm;
use App\Http\Request;
use App\Http\Response;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Session;
use App\View;

final class ProductController extends Controller
{
    public function __construct(
        View $view,
        private readonly ProductRepository $products,
        private readonly CategoryRepository $categories,
    ) {
        parent::__construct($view);
    }

    /** @param array<string, string> $params */
    public function index(Request $request, array $params): Response
    {
        $filters = $this->filters($request);
        $result = $this->products->search($filters['q'], $filters['category'], $filters['sort'], $filters['dir'], $filters['page']);
        $pages = max(1, (int) ceil($result['total'] / ProductRepository::PER_PAGE));

        return $this->render('products/index', [
            'title' => 'Products',
            'active' => 'products',
            'products' => $result['items'],
            'total' => $result['total'],
            'filters' => $filters,
            'pages' => $pages,
            'categories' => $this->categories->options(),
        ]);
    }

    /** @param array<string, string> $params */
    public function show(Request $request, array $params): Response
    {
        $product = $this->products->find((int) $params['id']);
        if ($product === null) {
            return $this->notFound('That product doesn’t exist or may have been deleted.');
        }
        return $this->render('products/show', ['title' => $product['ProductName'], 'active' => 'products', 'product' => $product]);
    }

    /** @param array<string, string> $params */
    public function create(Request $request, array $params): Response
    {
        $values = array_fill_keys(ProductForm::FIELDS, '');
        $values['ProductID'] = (string) $this->products->nextId();
        $values['CategoryID'] = $request->query('category');
        return $this->form($values, [], true);
    }

    /** @param array<string, string> $params */
    public function store(Request $request, array $params): Response
    {
        $form = ProductForm::validate($request->only(ProductForm::FIELDS), true);
        $errors = $form['errors'] + $this->conflicts($form['data'], null);
        if ($errors !== []) {
            return $this->form($form['values'], $errors, true, 422);
        }

        try {
            $this->products->create($form['data']);
        } catch (\PDOException $e) {
            if (!self::isDuplicateKey($e)) {
                throw $e;
            }
            return $this->form($form['values'], ['ProductID' => 'That product ID or code was just taken. Try another.'], true, 422);
        }

        Session::flash('success', "Added “{$form['data']['ProductName']}”.");
        return Response::redirect('/products/' . $form['data']['ProductID']);
    }

    /** @param array<string, string> $params */
    public function edit(Request $request, array $params): Response
    {
        $product = $this->products->find((int) $params['id']);
        if ($product === null) {
            return $this->notFound('That product doesn’t exist or may have been deleted.');
        }
        $values = [];
        foreach (ProductForm::FIELDS as $field) {
            $values[$field] = (string) $product[$field];
        }
        return $this->form($values, [], false);
    }

    /** @param array<string, string> $params */
    public function update(Request $request, array $params): Response
    {
        $id = (int) $params['id'];
        if (!$this->products->exists($id)) {
            return $this->notFound('That product doesn’t exist or may have been deleted.');
        }

        $form = ProductForm::validate(['ProductID' => (string) $id] + $request->only(ProductForm::FIELDS), false);
        $errors = $form['errors'] + $this->conflicts($form['data'], $id);
        if ($errors !== []) {
            return $this->form($form['values'], $errors, false, 422);
        }

        try {
            $this->products->update($id, $form['data']);
        } catch (\PDOException $e) {
            if (!self::isDuplicateKey($e)) {
                throw $e;
            }
            return $this->form($form['values'], ['ProductCode' => 'Another product already uses this code.'], false, 422);
        }

        Session::flash('success', 'Changes saved.');
        return Response::redirect('/products/' . $id);
    }

    /** @param array<string, string> $params */
    public function destroy(Request $request, array $params): Response
    {
        $product = $this->products->find((int) $params['id']);
        if ($product === null) {
            Session::flash('error', 'That product was already deleted.');
            return Response::redirect('/products');
        }
        $this->products->delete($product['ProductID']);
        Session::flash('success', "Deleted “{$product['ProductName']}”.");
        return Response::redirect('/products');
    }

    /**
     * Downloads the current (filtered) product list as a spreadsheet-friendly CSV file.
     *
     * @param array<string, string> $params
     */
    public function export(Request $request, array $params): Response
    {
        $filters = $this->filters($request);
        $out = fopen('php://temp', 'r+');
        if ($out === false) {
            throw new \RuntimeException('Could not open a temporary stream.');
        }
        fputcsv($out, ['Product ID', 'Code', 'Name', 'Category', 'Blade material', 'Wholesale price', 'List price', 'Margin', 'Description', 'Date added'], escape: '');
        foreach ($this->products->export($filters['q'], $filters['category']) as $p) {
            fputcsv($out, [
                $p['ProductID'], $p['ProductCode'], self::csvSafe($p['ProductName']), self::csvSafe((string) $p['CategoryName']),
                self::csvSafe($p['BladeMaterial']), $p['WholesalePrice'], $p['ListPrice'],
                number_format((float) $p['ListPrice'] - (float) $p['WholesalePrice'], 2, '.', ''),
                self::csvSafe($p['Description']), $p['DateCreated'],
            ], escape: '');
        }
        rewind($out);
        $csv = (string) stream_get_contents($out);
        fclose($out);

        return new Response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="products-' . date('Y-m-d') . '.csv"',
            'Cache-Control' => 'no-store',
        ]);
    }

    /** @return array{q: string, category: int|null, sort: string, dir: string, page: int} */
    private function filters(Request $request): array
    {
        $sort = $request->query('sort', 'name');
        $category = $request->query('category');
        return [
            'q' => mb_substr($request->query('q'), 0, 100),
            'category' => ctype_digit($category) ? (int) $category : null,
            'sort' => array_key_exists($sort, ProductRepository::SORTS) ? $sort : 'name',
            'dir' => $request->query('dir') === 'desc' ? 'desc' : 'asc',
            'page' => max(1, (int) $request->query('page', '1')),
        ];
    }

    /**
     * Checks that need the database: duplicate id/code and a real category.
     *
     * @param array{ProductID: int, ProductCode: string, CategoryID: int} $data
     * @return array<string, string>
     */
    private function conflicts(array $data, ?int $existingId): array
    {
        $errors = [];
        if ($existingId === null && $data['ProductID'] > 0 && $this->products->exists($data['ProductID'])) {
            $errors['ProductID'] = 'A product with this ID already exists.';
        }
        if ($data['ProductCode'] !== '' && $this->products->codeTaken($data['ProductCode'], $existingId)) {
            $errors['ProductCode'] = 'Another product already uses this code.';
        }
        if ($data['CategoryID'] > 0 && !$this->categories->exists($data['CategoryID'])) {
            $errors['CategoryID'] = 'Choose a category from the list.';
        }
        return $errors;
    }

    /**
     * @param array<string, string> $values
     * @param array<string, string> $errors
     */
    private function form(array $values, array $errors, bool $isNew, int $status = 200): Response
    {
        return $this->render('products/form', [
            'title' => $isNew ? 'New product' : 'Edit ' . $values['ProductName'],
            'active' => 'products',
            'values' => $values,
            'errors' => $errors,
            'isNew' => $isNew,
            'categories' => $this->categories->options(),
        ], $status);
    }

    /** Stops spreadsheet apps from treating a cell as a formula. */
    private static function csvSafe(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'" . $value : $value;
    }
}
