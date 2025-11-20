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
        Schema::table('users', function (Blueprint $table) {
            $table->string('code')->nullable()->after('name');
            $table->string('designation')->nullable()->after('code');
            $table->string('department')->nullable()->after('designation');
            $table->string('contact_no')->nullable()->after('email');
            $table->string('cnic')->nullable()->after('contact_no');
            $table->string('station')->nullable()->after('cnic');
            $table->date('joining_date')->nullable()->after('station');
            $table->string('picture')->nullable()->after('joining_date');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'designation',
                'department',
                'contact_no',
                'cnic',
                'station',
                'joining_date',
                'picture'
            ]);
        });
    }
};
