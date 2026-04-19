<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\VendorProfile;

class ImportSapVendors extends Command
{
    protected $signature = 'sap:import-vendors
                            {--url= : JSON endpoint URL }
                            {--chunk=500 : number of records per insert chunk }';

    protected $description = 'Fetch SAP vendor JSON and import into vendor_profile';

    public function handle()
    {
        $url   = $this->option('url') ?? 'http://172.23.8.10/jobs/masterdata/vendor_master.php';
        $chunk = (int) $this->option('chunk');

        $this->info("Fetching JSON from {$url} …");
        $response = Http::timeout(30)->get($url);

        if (! $response->ok()) {
            return $this->error("HTTP error {$response->status()}");
        }

        $vendors = $response->json();
        if (! is_array($vendors)) {
            return $this->error("Expected JSON array, got " . gettype($vendors));
        }

        // clean empty strings → null
        $vendors = array_map(function($v) {
            return array_map(fn($val) => $val === '' ? null : $val, $v);
        }, $vendors);

        $this->info('Starting import of ' . count($vendors) . ' records …');

        // Option A: upsert (insert new | update existing)
        VendorProfile::upsert(
            $vendors,
            ['LIFNR'],    // unique by LIFNR
            array_keys($vendors[0])  // update all columns on duplicate
        );

        // Option B: pure insert (no updates), chunked
        // DB::table('vendor_profile')
        //   ->insert(array_chunk($vendors, $chunk));

        $this->info('Import complete.');
    }
}
