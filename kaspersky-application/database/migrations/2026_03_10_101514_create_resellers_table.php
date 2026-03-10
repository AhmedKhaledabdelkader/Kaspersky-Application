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
        Schema::create('resellers', function (Blueprint $table) {
            $table->id();
            
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 50); 
            $table->string('contact_person')->nullable();
            $table->string('email');
            $table->string('phone', 50)->nullable();
            $table->string('tax_id', 100)->nullable();
            $table->text('address')->nullable();
            $table->string('country',3)->default('EGY');
            $table->string('status', 20)->default('active'); // active, inactive, suspended
            $table->string('korm_environment', 10)->default('test'); // test, live
            $table->string('acumatica_customer_id', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('went_live_at')->nullable();
            $table->softDeletes();
            $table->index('type');
            $table->index('status');
            $table->index('korm_environment');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resellers');
    }
};
