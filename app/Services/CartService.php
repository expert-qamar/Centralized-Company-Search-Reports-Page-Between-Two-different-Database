<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class CartService
{
    private const CART_SESSION_KEY = 'company_reports_cart';
    
    public function getCart(): array
    {
        return Session::get(self::CART_SESSION_KEY, []);
    }
    
    public function addReport(array $reportData): void
    {
        $cart = $this->getCart();
        $cartKey = $this->generateCartKey($reportData);
        
        $cart[$cartKey] = [
            'report_id' => $reportData['report_id'],
            'company_id' => $reportData['company_id'],
            'company_name' => $reportData['company_name'],
            'report_name' => $reportData['report_name'],
            'amount' => $reportData['amount'],
            'country' => $reportData['country'],
            'added_at' => now()->toISOString(),
        ];
        
        Session::put(self::CART_SESSION_KEY, $cart);
    }
    
    public function removeReport(string $cartKey): void
    {
        $cart = $this->getCart();
        unset($cart[$cartKey]);
        Session::put(self::CART_SESSION_KEY, $cart);
    }
    
    public function clearCart(): void
    {
        Session::forget(self::CART_SESSION_KEY);
    }
    
    public function getCartTotal(): float
    {
        $cart = $this->getCart();
        return array_sum(array_column($cart, 'amount'));
    }
    
    public function getCartCount(): int
    {
        return count($this->getCart());
    }
    
    public function isReportInCart(int $reportId, int $companyId, string $country): bool
    {
        $cart = $this->getCart();
        $cartKey = $this->generateCartKey([
            'report_id' => $reportId,
            'company_id' => $companyId,
            'country' => $country,
        ]);
        
        return isset($cart[$cartKey]);
    }
    
    private function generateCartKey(array $reportData): string
    {
        return sprintf(
            '%s_%d_%d',
            $reportData['country'],
            $reportData['company_id'],
            $reportData['report_id']
        );
    }
    
    public function getCartSummary(): array
    {
        $cart = $this->getCart();
        
        $summary = [
            'items' => [],
            'total' => 0,
            'count' => 0,
            'countries' => [],
        ];
        
        foreach ($cart as $key => $item) {
            $summary['items'][] = $item;
            $summary['total'] += $item['amount'];
            $summary['count']++;
            
            if (!in_array($item['country'], $summary['countries'])) {
                $summary['countries'][] = $item['country'];
            }
        }
        
        return $summary;
    }
}
