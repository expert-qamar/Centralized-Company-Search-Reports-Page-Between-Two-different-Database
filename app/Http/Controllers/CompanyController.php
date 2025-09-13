<?php

namespace App\Http\Controllers;

use App\Services\CompanySearchService;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class CompanyController extends Controller
{
    public function __construct(
        private CompanySearchService $searchService,
        private CartService $cartService
    ) {}
    
    public function index(): View
    {
        return view('companies.index');
    }
    
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        $limit = $request->get('limit', 50);
        
        if (empty($query)) {
            return response()->json([
                'companies' => [],
                'total' => 0,
                'query' => $query,
            ]);
        }
        
        $companies = $this->searchService->search($query, $limit);
        
        return response()->json([
            'companies' => $companies,
            'total' => $companies->count(),
            'query' => $query,
        ]);
    }
    
    public function show(string $country, int $id): View
    {
        $companyData = $this->searchService->getCompanyDetails($country, $id);
        
        if (!$companyData) {
            abort(404, 'Company not found');
        }
        
        // Check which reports are already in cart
        foreach ($companyData['reports'] as &$report) {
            $report['in_cart'] = $this->cartService->isReportInCart(
                $report['id'],
                $companyData['company']['id'],
                $country
            );
        }
        
        return view('companies.show', [
            'company' => $companyData['company'],
            'reports' => $companyData['reports'],
            'cartSummary' => $this->cartService->getCartSummary(),
        ]);
    }
}
