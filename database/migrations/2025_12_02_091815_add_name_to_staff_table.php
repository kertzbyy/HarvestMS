<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            if (!Schema::hasColumn('staff', 'name')) {
                $table->string('name')->after('id');
            }
            if (!Schema::hasColumn('staff', 'address')) {
                $table->string('address')->after('name');
            }
            if (!Schema::hasColumn('staff', 'contact_number')) {
                $table->string('contact_number')->after('address');
            }
            if (!Schema::hasColumn('staff', 'role')) {
                $table->string('role')->after('contact_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn(['name','address','contact_number','role']);
        });
    }
};
