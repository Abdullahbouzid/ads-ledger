<?php

namespace App\Http\Controllers;

use App\Services\ReportBuilder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request, ReportBuilder $builder): View
    {
        $filters = $this->filters($request);

        return view('reports.index', $builder->build($filters));
    }

    /**
     * @return array{year: int|null, brand: int|null, from: string|null, to: string|null}
     */
    private function filters(Request $request): array
    {
        return $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'brand' => ['nullable', 'integer', 'exists:brands,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
    }
}
