<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('name');
            $table->string('sku')->nullable()->after('slug');
            $table->string('category')->nullable()->after('sku');
            $table->string('origin')->nullable()->after('category');
            $table->string('unit')->default('kg')->after('quantity');
            $table->unsignedInteger('weight_grams')->nullable()->after('unit');
            $table->text('details')->nullable()->after('description');
            $table->boolean('is_featured')->default(false)->after('is_active');
            $table->integer('sort_order')->default(0)->after('is_featured');
        });

        // Backfill slug untuk produk lama agar tetap bisa diakses dari katalog publik.
        $used = [];
        foreach (DB::table('products')->orderBy('id')->get(['id', 'name']) as $product) {
            $base = Str::slug((string) $product->name) ?: 'produk-' . $product->id;
            $slug = $base;
            $suffix = 2;
            while (in_array($slug, $used, true)) {
                $slug = $base . '-' . $suffix++;
            }
            $used[] = $slug;

            DB::table('products')->where('id', $product->id)->update(['slug' => $slug]);
        }

        Schema::table('products', function (Blueprint $table) {
            $table->unique('slug');
            $table->unique('sku');
            $table->index(['is_active', 'is_featured']);
        });

        Schema::create('catalog_orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('access_token', 64)->index();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone', 40);
            $table->text('shipping_address');
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->unsignedBigInteger('total')->default(0);
            $table->string('status', 30)->default('pending')->index();
            $table->string('payment_status', 30)->default('pending')->index();
            $table->string('payment_method', 50)->nullable();
            $table->string('midtrans_order_id')->nullable();
            $table->string('midtrans_transaction_id')->nullable();
            $table->string('snap_token')->nullable();
            $table->text('snap_redirect_url')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('stock_released_at')->nullable();
            $table->json('notification_payload')->nullable();
            $table->timestamps();
        });

        Schema::create('catalog_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('catalog_order_id')->constrained('catalog_orders')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->string('product_sku')->nullable();
            $table->string('product_slug')->nullable();
            $table->string('unit', 30)->nullable();
            $table->unsignedBigInteger('unit_price')->default(0);
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->unsignedInteger('weight_grams')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_order_items');
        Schema::dropIfExists('catalog_orders');

        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropUnique(['sku']);
            $table->dropIndex(['is_active', 'is_featured']);
            $table->dropColumn([
                'slug',
                'sku',
                'category',
                'origin',
                'unit',
                'weight_grams',
                'details',
                'is_featured',
                'sort_order',
            ]);
        });
    }
};
