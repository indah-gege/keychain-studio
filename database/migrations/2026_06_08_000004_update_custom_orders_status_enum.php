<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE `custom_orders` MODIFY `status` ENUM('pending','reviewed','accepted','approved','completed','rejected') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `custom_orders` MODIFY `status` ENUM('pending','reviewed','accepted','rejected') NOT NULL DEFAULT 'pending'");
    }
};
