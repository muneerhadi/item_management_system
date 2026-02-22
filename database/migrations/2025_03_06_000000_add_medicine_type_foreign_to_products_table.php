<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('products') || !Schema::hasTable('medicine_types') || !Schema::hasColumn('products', 'medicine_type_id')) {
            return;
        }

        // Avoid failing on environments where the FK already exists.
        $dbName = DB::connection()->getDatabaseName();
        $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('TABLE_SCHEMA', $dbName)
            ->where('TABLE_NAME', 'products')
            ->where('CONSTRAINT_NAME', 'products_medicine_type_id_foreign')
            ->exists();

        if ($exists) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            $table
                ->foreign('medicine_type_id', 'products_medicine_type_id_foreign')
                ->references('id')
                ->on('medicine_types')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        $dbName = DB::connection()->getDatabaseName();
        $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('TABLE_SCHEMA', $dbName)
            ->where('TABLE_NAME', 'products')
            ->where('CONSTRAINT_NAME', 'products_medicine_type_id_foreign')
            ->exists();

        if (!$exists) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign('products_medicine_type_id_foreign');
        });
    }
};

