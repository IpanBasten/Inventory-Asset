<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Tambahkan ini

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('so_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('idle'); // Tambahkan kolom status
            $table->timestamp('started_at')->nullable();
            $table->foreignId('started_by')->nullable()->constrained('users');
            $table->timestamps();
        });
        
        // Insert data awal supaya tabel tidak kosong
        DB::table('so_statuses')->insert([
            'status' => 'idle',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('so_statuses');
    }
};