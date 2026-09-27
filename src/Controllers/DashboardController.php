<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\View;

final class DashboardController extends Controller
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
        return $this->render('dashboard', [
            'title' => 'Dashboard',
            'active' => 'dashboard',
            'stats' => $this->products->stats(),
            'categories' => $this->categories->allWithTotals(),
            'recent' => $this->products->recent(6),
            'belowCost' => $this->products->belowCost(),
        ]);
    }

    /**
     * Live inventory totals, polled by the dashboard (the Phase 5 "real-time" panel, now JSON).
     *
     * @param array<string, string> $params
     */
    public function stats(Request $request, array $params): Response
    {
        return Response::json($this->products->stats() + ['updatedAt' => date(DATE_ATOM)]);
    }
}
