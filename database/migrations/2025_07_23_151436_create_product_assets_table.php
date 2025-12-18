<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Nama file/label misal: "Template PPT", "Bonus", dll
            $table->enum('type', ['file', 'external'])->default('file');
            $table->string('file_path')->nullable();      // path lokal jika upload
            $table->string('external_url')->nullable();   // jika dari GDrive/dll
            $table->boolean('is_main')->default(false);   // tandai file utama
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_assets');
    }
};
