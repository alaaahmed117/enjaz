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
        Schema::create('requests', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('service_id')->constrained()->onDelete('cascade');
    $table->foreignId('agent_id')->nullable()->constrained()->onDelete('set null');

    $table->string('status'); // pending, paid, processing, completed
    $table->decimal('total_amount', 10, 2)->nullable();

    $table->string('delivery_method'); // home, office
    $table->string('delivery_address')->nullable();

    $table->string('otp_code')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
