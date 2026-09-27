<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Forms\CategoryForm;
use App\Http\Request;
use App\Http\Response;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Session;
use App\View;

final class CategoryController extends Controller
{
    public function __construct(
        View $view,
        private readonly CategoryRepository $categories,
        private readonly ProductRepository $products,
    ) {
        parent::__construct($view);
    }

    /** @param array<string, string> $params */
    public function index(Request $request, array $params): Response
    {
        return $this->render('categories/index', [
            'title' => 'Categories',
            'active' => 'categories',
            'categories' => $this->categories->allWithTotals(),
        ]);
    }

    /** @param array<string, string> $params */
    public function show(Request $request, array $params): Response
    {
        $category = $this->categories->find((int) $params['id']);
        if ($category === null) {
            return $this->notFound('That category doesn’t exist or may have been deleted.');
        }
        return $this->render('categories/show', [
            'title' => $category['CategoryName'],
            'active' => 'categories',
            'category' => $category,
            'products' => $this->products->inCategory($category['CategoryID']),
        ]);
    }

    /** @param array<string, string> $params */
    public function create(Request $request, array $params): Response
    {
        $values = array_fill_keys(CategoryForm::FIELDS, '');
        $values['CategoryID'] = (string) $this->categories->nextId();
        return $this->form($values, [], true);
    }

    /** @param array<string, string> $params */
    public function store(Request $request, array $params): Response
    {
        $form = CategoryForm::validate($request->only(CategoryForm::FIELDS), true);
        $errors = $form['errors'];
        if (!isset($errors['CategoryID']) && $this->categories->exists($form['data']['CategoryID'])) {
            $errors['CategoryID'] = 'A category with this ID already exists.';
        }
        if (!isset($errors['CategoryCode']) && $this->categories->codeTaken($form['data']['CategoryCode'])) {
            $errors['CategoryCode'] = 'Another category already uses this code.';
        }
        if ($errors !== []) {
            return $this->form($form['values'], $errors, true, 422);
        }

        try {
            $this->categories->create($form['data']);
        } catch (\PDOException $e) {
            if (!self::isDuplicateKey($e)) {
                throw $e;
            }
            return $this->form($form['values'], ['CategoryID' => 'That ID or code was just taken. Try another.'], true, 422);
        }

        Session::flash('success', "Added the “{$form['data']['CategoryName']}” category.");
        return Response::redirect('/categories/' . $form['data']['CategoryID']);
    }

    /** @param array<string, string> $params */
    public function edit(Request $request, array $params): Response
    {
        $category = $this->categories->find((int) $params['id']);
        if ($category === null) {
            return $this->notFound('That category doesn’t exist or may have been deleted.');
        }
        $values = [];
        foreach (CategoryForm::FIELDS as $field) {
            $values[$field] = (string) $category[$field];
        }
        return $this->form($values, [], false);
    }

    /** @param array<string, string> $params */
    public function update(Request $request, array $params): Response
    {
        $id = (int) $params['id'];
        if (!$this->categories->exists($id)) {
            return $this->notFound('That category doesn’t exist or may have been deleted.');
        }

        $form = CategoryForm::validate(['CategoryID' => (string) $id] + $request->only(CategoryForm::FIELDS), false);
        $errors = $form['errors'];
        if (!isset($errors['CategoryCode']) && $this->categories->codeTaken($form['data']['CategoryCode'], $id)) {
            $errors['CategoryCode'] = 'Another category already uses this code.';
        }
        if ($errors !== []) {
            return $this->form($form['values'], $errors, false, 422);
        }

        $this->categories->update($id, $form['data']);
        Session::flash('success', 'Changes saved.');
        return Response::redirect('/categories/' . $id);
    }

    /** @param array<string, string> $params */
    public function destroy(Request $request, array $params): Response
    {
        $category = $this->categories->find((int) $params['id']);
        if ($category === null) {
            Session::flash('error', 'That category was already deleted.');
            return Response::redirect('/categories');
        }

        $inUse = $this->categories->productCount($category['CategoryID']);
        if ($inUse > 0) {
            Session::flash('error', "“{$category['CategoryName']}” still has $inUse " . ($inUse === 1 ? 'product' : 'products')
                . '. Move or delete them before deleting the category.');
            return Response::redirect('/categories/' . $category['CategoryID']);
        }

        $this->categories->delete($category['CategoryID']);
        Session::flash('success', "Deleted the “{$category['CategoryName']}” category.");
        return Response::redirect('/categories');
    }

    /**
     * @param array<string, string> $values
     * @param array<string, string> $errors
     */
    private function form(array $values, array $errors, bool $isNew, int $status = 200): Response
    {
        return $this->render('categories/form', [
            'title' => $isNew ? 'New category' : 'Edit ' . $values['CategoryName'],
            'active' => 'categories',
            'values' => $values,
            'errors' => $errors,
            'isNew' => $isNew,
        ], $status);
    }
}
