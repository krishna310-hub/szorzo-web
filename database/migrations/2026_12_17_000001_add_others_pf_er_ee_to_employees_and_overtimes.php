<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('employees', 'others_pf_er_ee')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->decimal('others_pf_er_ee', 12, 2)->nullable()->after('other_deductions');
            });
        }

        if (Schema::hasTable('employee_monthly_overtimes') && ! Schema::hasColumn('employee_monthly_overtimes', 'others_pf_er_ee')) {
            Schema::table('employee_monthly_overtimes', function (Blueprint $table) {
                $table->decimal('others_pf_er_ee', 12, 2)->nullable()->after('ot_amount');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('employee_monthly_overtimes') && Schema::hasColumn('employee_monthly_overtimes', 'others_pf_er_ee')) {
            Schema::table('employee_monthly_overtimes', function (Blueprint $table) {
                $table->dropColumn('others_pf_er_ee');
            });
        }

        if (Schema::hasColumn('employees', 'others_pf_er_ee')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('others_pf_er_ee');
            });
        }
    }
};
