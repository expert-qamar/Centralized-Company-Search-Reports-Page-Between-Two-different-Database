@extends('layouts.app')

@section('title', 'Company Search')

@section('content')
<div class="px-4 sm:px-0">
    <!-- Header -->
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Company Search & Reports</h1>
        <p class="text-lg text-gray-600">Search companies across Singapore and Mexico databases</p>
    </div>
    
    <!-- Search Form -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <div class="max-w-2xl mx-auto">
            <div class="relative">
                <input type="text" 
                       id="search-input" 
                       placeholder="Search by company name, registration number, or brand name..." 
                       class="w-full px-4 py-3 pl-10 pr-12 text-gray-900 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 ease-in-out">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <div id="search-spinner" class="absolute inset-y-0 right-0 pr-3 flex items-center hidden">
                    <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-600"></div>
                </div>
                <div id="clear-search" class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer hidden">
                    <svg class="h-5 w-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex flex-col sm:flex-row gap-2">
                <button id="search-btn" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <span class="flex items-center justify-center">
                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Search Companies
                    </span>
                </button>
                <div class="flex items-center text-sm text-gray-500">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mr-2">SG</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">MX</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Search Results -->
    <div id="search-results" class="hidden">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Search Results</h2>
                <p id="results-count" class="text-sm text-gray-600"></p>
            </div>
            <div id="results-container" class="divide-y divide-gray-200">
                <!-- Results will be populated here -->
            </div>
        </div>
    </div>
    
    <!-- No Results -->
    <div id="no-results" class="hidden text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.29-1.009-5.824-2.562M15 17H9v-2.25"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No companies found</h3>
        <p class="mt-1 text-sm text-gray-500">Try adjusting your search terms.</p>
    </div>
    
    <!-- Instructions -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-medium text-blue-900 mb-2">How to use</h3>
        <ul class="text-sm text-blue-800 space-y-1">
            <li>• Search across both Singapore and Mexico company databases simultaneously</li>
            <li>• Use company names, registration numbers, or brand names as search terms</li>
            <li>• Click on any company to view details and available reports</li>
            <li>• Add reports to your cart and manage them from the cart page</li>
        </ul>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let searchTimeout;
    
    document.getElementById('search-input').addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        const query = e.target.value.trim();
        
        if (query.length >= 2) {
            searchTimeout = setTimeout(() => performSearch(query), 300);
        } else {
            hideResults();
        }
    });
    
    document.getElementById('search-btn').addEventListener('click', function() {
        const query = document.getElementById('search-input').value.trim();
        if (query.length >= 2) {
            performSearch(query);
        }
    });
    
    document.getElementById('search-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const query = e.target.value.trim();
            if (query.length >= 2) {
                performSearch(query);
            }
        }
    });
    
    function performSearch(query) {
        showSearchSpinner();
        
        fetch(`{{ route('companies.search') }}?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                hideSearchSpinner();
                displayResults(data);
                updateClearButton(query);
            })
            .catch(error => {
                hideSearchSpinner();
                console.error('Search error:', error);
                showNotification('An error occurred while searching. Please try again.', 'error');
            });
    }
    
    function showSearchSpinner() {
        document.getElementById('search-spinner').classList.remove('hidden');
    }
    
    function hideSearchSpinner() {
        document.getElementById('search-spinner').classList.add('hidden');
    }
    
    function updateClearButton(query) {
        const clearBtn = document.getElementById('clear-search');
        if (query.trim()) {
            clearBtn.classList.remove('hidden');
            clearBtn.onclick = function() {
                document.getElementById('search-input').value = '';
                clearBtn.classList.add('hidden');
                hideResults();
            };
        } else {
            clearBtn.classList.add('hidden');
        }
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
    
    function displayResults(data) {
        const resultsContainer = document.getElementById('results-container');
        const resultsCount = document.getElementById('results-count');
        const searchResults = document.getElementById('search-results');
        const noResults = document.getElementById('no-results');
        
        if (data.companies.length === 0) {
            searchResults.classList.add('hidden');
            noResults.classList.remove('hidden');
            return;
        }
        
        noResults.classList.add('hidden');
        searchResults.classList.remove('hidden');
        
        resultsCount.textContent = `Found ${data.total} companies for "${data.query}"`;
        
        resultsContainer.innerHTML = data.companies.map(company => `
            <div class="p-6 hover:bg-gray-50 transition duration-150 ease-in-out">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <h3 class="text-lg font-medium text-gray-900">
                                <a href="/companies/${company.country}/${company.id}" 
                                   class="hover:text-blue-600 transition duration-150 ease-in-out">
                                    ${company.name}
                                </a>
                            </h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${company.country === 'SG' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'}">
                                ${company.country_name}
                            </span>
                        </div>
                        ${company.brand_name ? `<p class="text-sm text-gray-600 mt-1">Brand: ${company.brand_name}</p>` : ''}
                        ${company.registration_number ? `<p class="text-sm text-gray-600 mt-1">Registration: ${company.registration_number}</p>` : ''}
                        ${company.state ? `<p class="text-sm text-gray-600 mt-1">State: ${company.state}</p>` : ''}
                        ${company.address ? `<p class="text-sm text-gray-500 mt-1">${company.address}</p>` : ''}
                    </div>
                    <div class="ml-4">
                        <a href="/companies/${company.country}/${company.id}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                            View Details
                            <svg class="ml-2 -mr-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        `).join('');
    }
    
    function hideResults() {
        document.getElementById('search-results').classList.add('hidden');
        document.getElementById('no-results').classList.add('hidden');
    }
</script>
@endpush
