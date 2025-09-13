<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add indexes to Singapore companies table (with error handling for existing indexes)
        try {
            DB::connection('companies_house_sg')->statement('CREATE INDEX idx_companies_name ON companies (name)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        try {
            DB::connection('companies_house_sg')->statement('CREATE INDEX idx_companies_registration_number ON companies (registration_number)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        try {
            DB::connection('companies_house_sg')->statement('CREATE INDEX idx_companies_slug ON companies (slug)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        // Add full-text search index for Singapore companies
        try {
            DB::connection('companies_house_sg')->statement('CREATE FULLTEXT INDEX idx_companies_fulltext ON companies (name, former_names)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        // Add indexes to Mexico companies table
        try {
            DB::connection('companies_house_mx')->statement('CREATE INDEX idx_companies_name ON companies (name)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        try {
            DB::connection('companies_house_mx')->statement('CREATE INDEX idx_companies_brand_name ON companies (brand_name)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        try {
            DB::connection('companies_house_mx')->statement('CREATE INDEX idx_companies_slug ON companies (slug)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        try {
            DB::connection('companies_house_mx')->statement('CREATE INDEX idx_companies_state_id ON companies (state_id)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        // Add full-text search index for Mexico companies
        try {
            DB::connection('companies_house_mx')->statement('CREATE FULLTEXT INDEX idx_companies_fulltext ON companies (name, brand_name)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        // Add indexes to Mexico report_state table for better join performance
        try {
            DB::connection('companies_house_mx')->statement('CREATE INDEX idx_report_state_state_id ON report_state (state_id)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        try {
            DB::connection('companies_house_mx')->statement('CREATE INDEX idx_report_state_report_id ON report_state (report_id)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        // Add indexes to Singapore reports table
        try {
            DB::connection('companies_house_sg')->statement('CREATE INDEX idx_reports_is_active ON reports (is_active)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        try {
            DB::connection('companies_house_sg')->statement('CREATE INDEX idx_reports_order ON reports (`order`)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        // Add indexes to Mexico reports table
        try {
            DB::connection('companies_house_mx')->statement('CREATE INDEX idx_reports_status ON reports (status)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
        
        try {
            DB::connection('companies_house_mx')->statement('CREATE INDEX idx_reports_order ON reports (`order`)');
        } catch (\Exception $e) {
            // Index already exists, continue
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop Singapore indexes
        DB::connection('companies_house_sg')->statement('DROP INDEX IF EXISTS idx_companies_name ON companies');
        DB::connection('companies_house_sg')->statement('DROP INDEX IF EXISTS idx_companies_registration_number ON companies');
        DB::connection('companies_house_sg')->statement('DROP INDEX IF EXISTS idx_companies_slug ON companies');
        DB::connection('companies_house_sg')->statement('DROP INDEX IF EXISTS idx_companies_fulltext ON companies');
        DB::connection('companies_house_sg')->statement('DROP INDEX IF EXISTS idx_reports_is_active ON reports');
        DB::connection('companies_house_sg')->statement('DROP INDEX IF EXISTS idx_reports_order ON reports');
        
        // Drop Mexico indexes
        DB::connection('companies_house_mx')->statement('DROP INDEX IF EXISTS idx_companies_name ON companies');
        DB::connection('companies_house_mx')->statement('DROP INDEX IF EXISTS idx_companies_brand_name ON companies');
        DB::connection('companies_house_mx')->statement('DROP INDEX IF EXISTS idx_companies_slug ON companies');
        DB::connection('companies_house_mx')->statement('DROP INDEX IF EXISTS idx_companies_state_id ON companies');
        DB::connection('companies_house_mx')->statement('DROP INDEX IF EXISTS idx_companies_fulltext ON companies');
        DB::connection('companies_house_mx')->statement('DROP INDEX IF EXISTS idx_report_state_state_id ON report_state');
        DB::connection('companies_house_mx')->statement('DROP INDEX IF EXISTS idx_report_state_report_id ON report_state');
        DB::connection('companies_house_mx')->statement('DROP INDEX IF EXISTS idx_reports_status ON reports');
        DB::connection('companies_house_mx')->statement('DROP INDEX IF EXISTS idx_reports_order ON reports');
    }
};