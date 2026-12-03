<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Stok per ukuran (varian produk):
     * 1. Buat tabel product_sizes
     * 2. Pindahkan size + stok dari products (satu varian per produk)
     * 3. order_items mencatat varian yang dibeli (product_size_id)
     * 4. Hapus kolom lama products.size & products.product_quantity
     */
    public function up(): void
    {
        // 1. tabel varian
        Schema::create('product_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('size');
            $table->integer('quantity')->default(0);
            $table->timestamps();
            $table->unique(['product_id', 'size']);
        });

        // 2. backfill: satu varian per produk dari kolom lama
        DB::statement("
            INSERT INTO product_sizes (product_id, size, quantity, created_at, updated_at)
            SELECT id, COALESCE(NULLIF(size, ''), 'All Size'), COALESCE(product_quantity, 0), NOW(), NOW()
            FROM products
        ");

        // 3. order_items catat varian yang dibeli
        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('product_size_id')->nullable()->after('product_id');
        });

        DB::statement("
            UPDATE order_items oi
            JOIN products p ON p.id = oi.product_id
            JOIN product_sizes ps ON ps.product_id = p.id
            SET oi.product_size_id = ps.id
        ");

        // 4. hapus kolom lama
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['size', 'product_quantity']);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('size')->nullable();
            $table->integer('product_quantity')->default(0);
        });

        DB::statement("
            UPDATE products p
            JOIN (SELECT product_id, MIN(id) AS first_id FROM product_sizes GROUP BY product_id) f
              ON f.product_id = p.id
            JOIN product_sizes ps ON ps.id = f.first_id
            SET p.size = ps.size,
                p.product_quantity = (SELECT SUM(quantity) FROM product_sizes WHERE product_id = p.id)
        ");

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('product_size_id');
        });

        Schema::dropIfExists('product_sizes');
    }
};
