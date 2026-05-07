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
        Schema::create('request_civil_registry', function (Blueprint $table) {
    $table->id();
    $table->foreignId('request_id')->unique()->constrained()->onDelete('cascade');

    $table->string('husband_name');
    $table->string('husband_id');
    $table->string('wife_name');
    $table->string('wife_id');

    $table->date('marriage_date');
    $table->integer('children_count')->default(0);

    $table->string('contract_file')->nullable();
    $table->text('notes')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_civil_registries');
    }
};
