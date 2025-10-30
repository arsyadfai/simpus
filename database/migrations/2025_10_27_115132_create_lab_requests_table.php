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
    Schema::create('lab_requests', function (Blueprint $table) {
    $table->id();
    $table->foreignId('visit_id')->constrained()->onDelete('cascade');
    $table->foreignId('requested_by')->nullable()->constrained('users');
    $table->string('test_type')->nullable();
    $table->text('result')->nullable();
    $table->enum('status', ['requested','completed','cancelled'])->default('requested');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_requests');
    }
};
