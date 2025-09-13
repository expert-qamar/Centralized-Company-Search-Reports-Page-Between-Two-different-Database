<?php

namespace App\Services;

use App\Models\Singapore\Company as SingaporeCompany;
use App\Models\Mexico\Company as MexicoCompany;
use Illuminate\Support\Collection;

class CompanySearchService
{
    public function search(string $query, int $limit = 50): Collection
    {
        $sgResults = $this->searchSingapore($query, $limit);
        $mxResults = $this->searchMexico($query, $limit);
        
        // Combine and sort results
        $allResults = collect([...$sgResults, ...$mxResults]);
        
        return $allResults->take($limit);
    }
    
    private function searchSingapore(string $query, int $limit): Collection
    {
        try {
            // Try full-text search first for better performance
            $companies = SingaporeCompany::query()
                ->whereRaw("MATCH(name, former_names) AGAINST(? IN BOOLEAN MODE)", ["+{$query}*"])
                ->orWhere('registration_number', 'LIKE', "%{$query}%")
                ->orWhere('slug', 'LIKE', "%{$query}%")
                ->limit($limit)
                ->get();
                
            // If no results with full-text search, fallback to LIKE search
            if ($companies->isEmpty()) {
                $companies = SingaporeCompany::query()
                    ->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('former_names', 'LIKE', "%{$query}%")
                    ->orWhere('registration_number', 'LIKE', "%{$query}%")
                    ->orWhere('slug', 'LIKE', "%{$query}%")
                    ->limit($limit)
                    ->get();
            }
        } catch (\Exception $e) {
            // Fallback to LIKE search if full-text search fails (indexes not created yet)
            $companies = SingaporeCompany::query()
                ->where('name', 'LIKE', "%{$query}%")
                ->orWhere('former_names', 'LIKE', "%{$query}%")
                ->orWhere('registration_number', 'LIKE', "%{$query}%")
                ->orWhere('slug', 'LIKE', "%{$query}%")
                ->limit($limit)
                ->get();
        }
            
        return $companies->map(function ($company) {
            return [
                'id' => $company->id,
                'name' => $company->name,
                'slug' => $company->slug,
                'registration_number' => $company->registration_number,
                'address' => $company->address,
                'country' => 'SG',
                'country_name' => 'Singapore',
                'brand_name' => null,
                'state' => null,
                'created_at' => $company->created_at,
                'updated_at' => $company->updated_at,
            ];
        });
    }
    
    private function searchMexico(string $query, int $limit): Collection
    {
        try {
            // Try full-text search first for better performance
            $companies = MexicoCompany::query()
                ->with('state')
                ->whereRaw("MATCH(name, brand_name) AGAINST(? IN BOOLEAN MODE)", ["+{$query}*"])
                ->orWhere('slug', 'LIKE', "%{$query}%")
                ->limit($limit)
                ->get();
                
            // If no results with full-text search, fallback to LIKE search
            if ($companies->isEmpty()) {
                $companies = MexicoCompany::query()
                    ->with('state')
                    ->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('brand_name', 'LIKE', "%{$query}%")
                    ->orWhere('slug', 'LIKE', "%{$query}%")
                    ->limit($limit)
                    ->get();
            }
        } catch (\Exception $e) {
            // Fallback to LIKE search if full-text search fails (indexes not created yet)
            $companies = MexicoCompany::query()
                ->with('state')
                ->where('name', 'LIKE', "%{$query}%")
                ->orWhere('brand_name', 'LIKE', "%{$query}%")
                ->orWhere('slug', 'LIKE', "%{$query}%")
                ->limit($limit)
                ->get();
        }
            
        return $companies->map(function ($company) {
            return [
                'id' => $company->id,
                'name' => $company->name,
                'slug' => $company->slug,
                'registration_number' => null,
                'address' => $company->address,
                'country' => 'MX',
                'country_name' => 'Mexico',
                'brand_name' => $company->brand_name,
                'state' => $company->state ? $company->state->name : null,
                'state_id' => $company->state_id,
                'created_at' => $company->created_at,
                'updated_at' => $company->updated_at,
            ];
        });
    }
    
    public function getCompanyDetails(string $country, int $id): ?array
    {
        if ($country === 'SG') {
            return $this->getSingaporeCompanyDetails($id);
        } elseif ($country === 'MX') {
            return $this->getMexicoCompanyDetails($id);
        }
        
        return null;
    }
    
    private function getSingaporeCompanyDetails(int $id): ?array
    {
        $company = SingaporeCompany::find($id);
        if (!$company) {
            return null;
        }
        
        $reports = \App\Models\Singapore\Report::active()->orderBy('order')->get();
        
        return [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
                'slug' => $company->slug,
                'registration_number' => $company->registration_number,
                'address' => $company->address,
                'former_names' => $company->former_names,
                'country' => 'SG',
                'country_name' => 'Singapore',
            ],
            'reports' => $reports->map(function ($report) {
                return [
                    'id' => $report->id,
                    'name' => $report->name,
                    'info' => $report->info,
                    'amount' => $report->amount,
                    'country' => 'SG',
                    'is_default' => $report->default,
                ];
            })->toArray(),
        ];
    }
    
    private function getMexicoCompanyDetails(int $id): ?array
    {
        $company = MexicoCompany::with('state')->find($id);
        if (!$company) {
            return null;
        }
        
        $availableReports = $company->getAvailableReports();
        
        return [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
                'slug' => $company->slug,
                'brand_name' => $company->brand_name,
                'address' => $company->address,
                'state' => $company->state ? $company->state->name : null,
                'state_id' => $company->state_id,
                'country' => 'MX',
                'country_name' => 'Mexico',
            ],
            'reports' => $availableReports->map(function ($report) {
                return [
                    'id' => $report->id,
                    'name' => $report->name,
                    'info' => $report->info,
                    'amount' => $report->amount,
                    'country' => 'MX',
                    'is_default' => $report->default,
                ];
            })->toArray(),
        ];
    }
}
