<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('menus') && !Schema::hasColumn('menus', 'gambar')) {
            Schema::table('menus', function (Blueprint $table) {
                $table->string('gambar', 500)->nullable()->after('kategori');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('menus') && Schema::hasColumn('menus', 'gambar')) {
            Schema::table('menus', function (Blueprint $table) {
                $table->dropColumn('gambar');
            });
        }
    }
};
