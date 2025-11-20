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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->foreignId('category_id')->constrained();
            $table->foreignId('type_id')->constrained('types');
            $table->integer('quantity')->default(0);
            $table->string('condition')->nullable();
            $table->string('brand')->nullable();
            $table->string('vendor')->nullable();
            $table->foreignId('unit_id')->nullable()->constrained('units');
            $table->string('supplier')->nullable();
            $table->foreignId('condition_id')->nullable()->constrained('conditions');
            $table->string('storage_location')->nullable();
            $table->date('expiry_date')->nullable();
            $table->date('date_added')->nullable();
            $table->foreignId('alert_id')->nullable()->constrained('alerts');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
