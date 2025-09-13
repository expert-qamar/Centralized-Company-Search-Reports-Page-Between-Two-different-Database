@extends('layouts.app')

@section('title', $company['name'] . ' - Company Details')

@section('content')
<div class="px-4 sm:px-0">
    <!-- Back Navigation -->
    <div class="mb-6">
        <a href="{{ route('companies.index') }}" 
           class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-700">
            <svg class="mr-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Search
        </a>
    </div>

    <!-- Company Header -->
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-8">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-4">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $company['name'] }}</h1>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $company['country'] === 'SG' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $company['country_name'] }}
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        @if(isset($company['registration_number']) && $company['registration_number'])
                        <div>
                            <span class="font-medium text-gray-700">Registration Number:</span>
                            <span class="text-gray-900">{{ $company['registration_number'] }}</span>
                        </div>
                        @endif
                        
                        @if(isset($company['brand_name']) && $company['brand_name'])
                        <div>
                            <span class="font-medium text-gray-700">Brand Name:</span>
                            <span class="text-gray-900">{{ $company['brand_name'] }}</span>
                        </div>
                        @endif
                        
                        @if(isset($company['state']) && $company['state'])
                        <div>
                            <span class="font-medium text-gray-700">State:</span>
                            <span class="text-gray-900">{{ $company['state'] }}</span>
                        </div>
                        @endif
                        
                        @if(isset($company['slug']) && $company['slug'])
                        <div>
                            <span class="font-medium text-gray-700">Slug:</span>
                            <span class="text-gray-900">{{ $company['slug'] }}</span>
                        </div>
                        @endif
                    </div>
                    
                    @if(isset($company['address']) && $company['address'])
                    <div class="mt-4">
                        <span class="font-medium text-gray-700">Address:</span>
                        <p class="text-gray-900 mt-1">{{ $company['address'] }}</p>
                    </div>
                    @endif
                    
                    @if(isset($company['former_names']) && $company['former_names'])
                    <div class="mt-4">
                        <span class="font-medium text-gray-700">Former Names:</span>
                        <p class="text-gray-900 mt-1">{{ $company['former_names'] }}</p>
                    </div>
                    @endif
                </div>
                
                <!-- Cart Summary (if items exist) -->
                @if($cartSummary['count'] > 0)
                <div class="ml-6 bg-gray-50 rounded-lg p-4 min-w-[200px]">
                    <h3 class="text-sm font-medium text-gray-900 mb-2">Cart Summary</h3>
                    <div class="text-sm text-gray-600">
                        <p>{{ $cartSummary['count'] }} item{{ $cartSummary['count'] !== 1 ? 's' : '' }}</p>
                        <p class="font-medium text-gray-900">${{ number_format($cartSummary['total'], 2) }}</p>
                    </div>
                    <a href="{{ route('cart.index') }}" 
                       class="mt-2 inline-flex items-center text-xs text-blue-600 hover:text-blue-500">
                        View Cart
                        <svg class="ml-1 w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Available Reports -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">Available Reports</h2>
            <p class="text-sm text-gray-600 mt-1">
                @if($company['country'] === 'SG')
                    All reports are available for Singapore companies
                @else
                    Reports available for companies in {{ $company['state'] ?? 'this state' }}
                @endif
            </p>
        </div>
        
        <div class="divide-y divide-gray-200">
            @forelse($reports as $report)
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h3 class="text-lg font-medium text-gray-900">{{ $report['name'] }}</h3>
                            @if($report['is_default'])
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                Default
                            </span>
                            @endif
                        </div>
                        <p class="text-gray-600 mb-4">{{ $report['info'] }}</p>
                        <div class="flex items-center space-x-4">
                            <span class="text-2xl font-bold text-gray-900">${{ number_format($report['amount'], 2) }}</span>
                            <span class="text-sm text-gray-500">{{ $company['country_name'] }}</span>
                        </div>
                    </div>
                    
                    <div class="ml-6">
                        @if($report['in_cart'])
                        <button disabled
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md bg-gray-100 text-sm font-medium text-gray-500 cursor-not-allowed">
                            <svg class="mr-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            In Cart
                        </button>
                        @else
                        <button onclick="addToCart({{ $report['id'] }}, {{ $company['id'] }}, '{{ $company['country'] }}')"
                                class="inline-flex items-center px-4 py-2 border border-transparent rounded-md bg-blue-600 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                            <svg class="mr-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add to Cart
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="p-6 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.29-1.009-5.824-2.562M15 17H9v-2.25"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No reports available</h3>
                <p class="mt-1 text-sm text-gray-500">No reports are currently available for this company.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function addToCart(reportId, companyId, country) {
        showLoading();
        
        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                report_id: reportId,
                company_id: companyId,
                country: country
            })
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                // Update cart count
                updateCartCount();
                
                // Show success message
                showNotification('Report added to cart successfully!', 'success');
                
                // Refresh the page to update the UI
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                showNotification(data.error || 'Failed to add report to cart', 'error');
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            showNotification('An error occurred while adding the report to cart', 'error');
        });
    }
    
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 p-4 rounded-md shadow-lg z-50 ${
            type === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700'
        }`;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }
</script>
@endpush
