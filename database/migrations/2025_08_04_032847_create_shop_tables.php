<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Produk
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');                    // Nama barang
            $table->string('kategori');                // Sectional Sofa, Sofa Bed, dll
            $table->text('description')->nullable();   // Deskripsi
            $table->decimal('price', 15, 2);           // Harga
            $table->integer('stock')->default(0);      // Stok
            $table->string('main_image')->nullable();  // Foto utama
            $table->timestamps();
        });

        // Foto tambahan produk
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('image');
            $table->timestamps();
        });

        // Keranjang
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        // Item di keranjang
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });

        // Transaksi / Checkout
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('shipping_address');
            $table->enum('shipping_method', ['Reguler', 'Fast', 'Normal']);
            $table->enum('payment_method', ['Bank', 'eWallet']);
            $table->decimal('total_price', 15, 2);
            $table->enum('status', ['pending', 'paid', 'shipped', 'completed', 'canceled'])->default('pending');
            $table->timestamps();
        });

        // Detail barang di transaksi
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('price', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
    }
};
