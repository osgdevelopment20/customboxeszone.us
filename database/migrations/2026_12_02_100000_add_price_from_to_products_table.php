<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A product's own "From" price. Empty means the store's default price
     * (Dashboard > Settings > Default product price) is used instead; see
     * App\Support\ProductPricing.
     */
    public function up(): void
    {
        if (Schema::hasColumn('products', 'price_from')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price_from', 8, 2)->nullable()->after('product_name');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'price_from')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('price_from');
            });
        }
    }
};
