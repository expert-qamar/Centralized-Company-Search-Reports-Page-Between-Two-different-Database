@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="px-4 sm:px-0">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Shopping Cart</h1>
                <p class="text-lg text-gray-600 mt-1">Review your selected company reports</p>
            </div>
            <a href="{{ route('companies.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="mr-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Continue Shopping
            </a>
        </div>
    </div>

    @if($cartSummary['count'] > 0)
    <!-- Cart Items -->
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Cart Items ({{ $cartSummary['count'] }})</h2>
        </div>
        
        <div class="divide-y divide-gray-200">
            @foreach($cartSummary['items'] as $item)
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h3 class="text-lg font-medium text-gray-900">{{ $item['report_name'] }}</h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $item['country'] === 'SG' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $item['country'] === 'SG' ? 'Singapore' : 'Mexico' }}
                            </span>
                        </div>
                        
                        <div class="text-sm text-gray-600 mb-2">
                            <p><span class="font-medium">Company:</span> {{ $item['company_name'] }}</p>
                            <p><span class="font-medium">Added:</span> {{ \Carbon\Carbon::parse($item['added_at'])->format('M j, Y g:i A') }}</p>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            <span class="text-xl font-bold text-gray-900">${{ number_format($item['amount'], 2) }}</span>
                        </div>
                    </div>
                    
                    <div class="ml-6">
                        <button onclick="removeFromCart('{{ $item['country'] }}_{{ $item['company_id'] }}_{{ $item['report_id'] }}')"
                                class="inline-flex items-center px-3 py-2 border border-red-300 rounded-md bg-white text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150 ease-in-out">
                            <svg class="mr-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Remove
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Cart Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Summary -->
        <div class="lg:col-span-2">
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Order Summary</h3>
                
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total Items:</span>
                        <span class="font-medium">{{ $cartSummary['count'] }}</span>
                    </div>
                    
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Countries:</span>
                        <span class="font-medium">
                            @foreach($cartSummary['countries'] as $country)
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs {{ $country === 'SG' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }} mr-1">
                                    {{ $country === 'SG' ? 'Singapore' : 'Mexico' }}
                                </span>
                            @endforeach
                        </span>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="flex justify-between text-lg font-medium">
                        <span>Total Amount:</span>
                        <span class="text-gray-900">${{ number_format($cartSummary['total'], 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="space-y-4">
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Actions</h3>
                
                <div class="space-y-3">
                    <button onclick="proceedToCheckout()" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Proceed to Checkout
                    </button>
                    
                    <button onclick="clearCart()" 
                            class="w-full bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Clear Cart
                    </button>
                </div>
            </div>
            
            <!-- Cart Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-medium text-blue-900 mb-2">About Your Cart</h4>
                <ul class="text-xs text-blue-800 space-y-1">
                    <li>• Reports are priced according to each country's regulations</li>
                    <li>• Singapore reports have fixed pricing</li>
                    <li>• Mexico reports vary by state</li>
                    <li>• All prices are in USD</li>
                </ul>
            </div>
        </div>
    </div>

    @else
    <!-- Empty Cart -->
    <div class="text-center py-12">
        <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5 6m9.5-6v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">Your cart is empty</h3>
        <p class="mt-2 text-sm text-gray-500">Start by searching for companies and adding reports to your cart.</p>
        <div class="mt-6">
            <a href="{{ route('companies.index') }}" 
               class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="mr-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Search Companies
            </a>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function removeFromCart(cartKey) {
        if (!confirm('Are you sure you want to remove this report from your cart?')) {
            return;
        }
        
        showLoading();
        
        fetch('{{ route("cart.remove") }}', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                cart_key: cartKey
            })
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                showNotification('Report removed from cart successfully!', 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                showNotification(data.error || 'Failed to remove report from cart', 'error');
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            showNotification('An error occurred while removing the report', 'error');
        });
    }
    
    function clearCart() {
        if (!confirm('Are you sure you want to clear your entire cart? This action cannot be undone.')) {
            return;
        }
        
        showLoading();
        
        fetch('{{ route("cart.clear") }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(() => {
            hideLoading();
            showNotification('Cart cleared successfully!', 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            showNotification('An error occurred while clearing the cart', 'error');
        });
    }
    
    function proceedToCheckout() {
        // This would typically integrate with a payment processor
        alert('Checkout functionality would be implemented here with a payment processor like Stripe, PayPal, etc.');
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
