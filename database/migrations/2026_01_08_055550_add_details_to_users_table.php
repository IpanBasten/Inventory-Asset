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
        // Kita tambahkan kolom baru setelah kolom password
        $table->string('position')->nullable()->after('password');
        $table->string('role')->default('admin')->after('position');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        // Jika di-rollback, kolom ini saja yang dihapus
        $table->dropColumn(['position', 'role']);
    });
}
};
