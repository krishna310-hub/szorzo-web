<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('employees', 'overtime_hourly_rate')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->decimal('overtime_hourly_rate', 12, 2)->nullable()->after('overtime_amount');
            });
        }

        if (! Schema::hasColumn('attendances', 'ot_hours')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->decimal('ot_hours', 6, 2)->default(0)->after('total_work_seconds');
            });
        }

        if (! Schema::hasTable('employee_monthly_overtimes')) {
            Schema::create('employee_monthly_overtimes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
                $table->unsignedSmallInteger('year');
                $table->unsignedTinyInteger('month');
                $table->decimal('ot_hours', 8, 2)->default(0);
                $table->decimal('ot_hourly_rate', 12, 2)->nullable();
                $table->decimal('ot_amount', 12, 2)->default(0);
                $table->string('source', 20)->default('payslip');
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->unique(['employee_id', 'year', 'month'], 'emp_monthly_ot_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_monthly_overtimes');

        if (Schema::hasColumn('attendances', 'ot_hours')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropColumn('ot_hours');
            });
        }

        if (Schema::hasColumn('employees', 'overtime_hourly_rate')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('overtime_hourly_rate');
            });
        }
    }
};
