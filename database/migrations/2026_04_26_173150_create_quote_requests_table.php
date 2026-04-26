<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->unsignedInteger('stitch_estimate')->nullable();
            $table->string('size')->nullable();
            $table->string('complexity');
            $table->decimal('estimated_price', 10, 2)->nullable();
            $table->decimal('quoted_price', 10, 2)->nullable();
            $table->string('status')->default('pending');
            $table->text('admin_note')->nullable();
            $table->json('design_paths')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};
