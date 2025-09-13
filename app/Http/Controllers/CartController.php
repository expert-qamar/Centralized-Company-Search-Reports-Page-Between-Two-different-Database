<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\CompanySearchService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private CompanySearchService $searchService
    ) {}
    
    public function index(): View
    {
        $cartSummary = $this->cartService->getCartSummary();
        
        return view('cart.index', [
            'cartSummary' => $cartSummary,
        ]);
    }
    
    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'report_id' => 'required|integer',
            'company_id' => 'required|integer',
            'country' => 'required|in:SG,MX',
        ]);
        
        // Get company and report details
        $companyData = $this->searchService->getCompanyDetails(
            $validated['country'],
            $validated['company_id']
        );
        
        if (!$companyData) {
            return response()->json(['error' => 'Company not found'], 404);
        }
        
        $report = collect($companyData['reports'])
            ->firstWhere('id', $validated['report_id']);
            
        if (!$report) {
            return response()->json(['error' => 'Report not found'], 404);
        }
        
        // Check if already in cart
        if ($this->cartService->isReportInCart(
            $validated['report_id'],
            $validated['company_id'],
            $validated['country']
        )) {
            return response()->json(['error' => 'Report already in cart'], 400);
        }
        
        $this->cartService->addReport([
            'report_id' => $validated['report_id'],
            'company_id' => $validated['company_id'],
            'company_name' => $companyData['company']['name'],
            'report_name' => $report['name'],
            'amount' => $report['amount'],
            'country' => $validated['country'],
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Report added to cart',
            'cartSummary' => $this->cartService->getCartSummary(),
        ]);
    }
    
    public function remove(Request $request): JsonResponse
    {
        $cartKey = $request->get('cart_key');
        
        if (!$cartKey) {
            return response()->json(['error' => 'Cart key required'], 400);
        }
        
        $this->cartService->removeReport($cartKey);
        
        return response()->json([
            'success' => true,
            'message' => 'Report removed from cart',
            'cartSummary' => $this->cartService->getCartSummary(),
        ]);
    }
    
    public function clear(): RedirectResponse
    {
        $this->cartService->clearCart();
        
        return redirect()->route('cart.index')
            ->with('success', 'Cart cleared successfully');
    }
    
    public function summary(): JsonResponse
    {
        return response()->json([
            'cartSummary' => $this->cartService->getCartSummary(),
        ]);
    }
}
