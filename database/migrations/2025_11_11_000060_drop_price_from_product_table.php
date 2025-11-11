<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product', function (Blueprint $table) {
            if (Schema::hasColumn('product', 'price_unit')) {
                $table->dropColumn('price_unit');
            }
            if (Schema::hasColumn('product', 'price')) {
                $table->dropColumn('price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product', function (Blueprint $table) {
            if (!Schema::hasColumn('product', 'price')) {
                $table->decimal('price', 15, 2)->default(0);
            }
            if (!Schema::hasColumn('product', 'price_unit')) {
                $table->string('price_unit', 32)->nullable();
            }
        });
    }
};
