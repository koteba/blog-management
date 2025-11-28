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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            // الاصناف
            $table->boolean('categories_index')->default(0);
            $table->boolean('categories_create')->default(0);
            $table->boolean('categories_edit')->default(0);
            $table->boolean('categories_show')->default(0);
            //    المواد
            $table->boolean('materials_index')->default(0);
            $table->boolean('materials_create')->default(0);
            $table->boolean('materials_edit')->default(0);
            $table->boolean('materials_show')->default(0);
            //    المستخدمين
            $table->boolean('users_index')->default(0);
            $table->boolean('users_create')->default(0);
            $table->boolean('users_edit')->default(0);
            $table->boolean('users_show')->default(0);
            // الفواتير
            $table->boolean('invoices_index')->default(0);
            $table->boolean('invoices_create')->default(0);
            $table->boolean('invoices_edit')->default(0);
            $table->boolean('invoices_show')->default(0);

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
