<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $addedDatasheetVerified = false;

        Schema::table('products', function (Blueprint $table) use (&$addedDatasheetVerified) {
            if (!Schema::hasColumn('products', 'cost_price')) {
                $table->decimal('cost_price', 10, 2)->nullable()->after('price');
            }
            if (!Schema::hasColumn('products', 'weight_kg')) {
                $table->decimal('weight_kg', 8, 3)->nullable()->after('cost_price');
            }
            if (!Schema::hasColumn('products', 'ficha_url')) {
                $table->string('ficha_url', 500)->nullable()->after('image_path');
            }
            if (!Schema::hasColumn('products', 'datasheet_verified')) {
                $table->boolean('datasheet_verified')->default(false)->after('ficha_url');
                $addedDatasheetVerified = true;
            }
        });

        // Los productos existentes (repuestos) no deben quedar bloqueados por la regla de ficha técnica
        if ($addedDatasheetVerified) {
            DB::table('products')->update(['datasheet_verified' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = ['cost_price', 'weight_kg', 'ficha_url', 'datasheet_verified'];
            $existing = array_filter($columns, fn($col) => Schema::hasColumn('products', $col));
            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });
    }
};
