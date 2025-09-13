<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Services\CompanySearchService;
use App\Services\CartService;

class CompanySearchTest extends TestCase
{
    public function test_company_search_page_loads(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/companies');
        
        $response = $this->get('/companies');
        $response->assertStatus(200);
        $response->assertSee('Company Search & Reports');
    }

    public function test_search_api_returns_json(): void
    {
        $response = $this->get('/companies/search?q=test');
        $response->assertStatus(200);
        $response->assertJson([
            'companies' => [],
            'total' => 0,
            'query' => 'test'
        ]);
    }

    public function test_cart_page_loads(): void
    {
        $response = $this->get('/cart');
        $response->assertStatus(200);
        $response->assertSee('Shopping Cart');
    }

    public function test_cart_summary_api(): void
    {
        $response = $this->get('/cart/summary');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'cartSummary' => [
                'items',
                'total',
                'count',
                'countries'
            ]
        ]);
    }

    public function test_company_search_service(): void
    {
        $service = new CompanySearchService();
        $results = $service->search('test', 10);
        
        $this->assertIsObject($results);
        $this->assertTrue(method_exists($results, 'count'));
    }

    public function test_cart_service(): void
    {
        $service = new CartService();
        
        // Test empty cart
        $this->assertEquals(0, $service->getCartCount());
        $this->assertEquals(0, $service->getCartTotal());
        
        // Test cart summary
        $summary = $service->getCartSummary();
        $this->assertIsArray($summary);
        $this->assertArrayHasKey('items', $summary);
        $this->assertArrayHasKey('total', $summary);
        $this->assertArrayHasKey('count', $summary);
        $this->assertArrayHasKey('countries', $summary);
    }
}
