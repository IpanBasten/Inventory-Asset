<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('so_reports', function (Blueprint $table) {
            $table->id();

            $table->date('so_date');
            $table->unsignedBigInteger('user_id');

            $table->integer('total_asset')->default(0);
            $table->integer('total_scanned')->default(0);
            $table->integer('total_good')->default(0);
            $table->integer('total_repair')->default(0);
            $table->integer('total_broken')->default(0);

            // 🔥 VALIDASI
            $table->boolean('is_validated')->default(false);
            $table->timestamp('validated_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('so_reports');
    }
};
