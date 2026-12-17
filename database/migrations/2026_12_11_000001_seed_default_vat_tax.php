<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('taxes') && !DB::table('taxes')->where('tax_status', 1)->exists()) {
            DB::table('taxes')->insert([
                'name' => 'VAT',
                'tax_status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        // Keep the seeded VAT row to avoid deleting tax data that may now be in use.
    }
};
