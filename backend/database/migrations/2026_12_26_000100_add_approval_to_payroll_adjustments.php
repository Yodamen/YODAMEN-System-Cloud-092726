<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * New payroll adjustments now wait as PENDING_APPROVAL until a user with
 * payroll APPROVE permission (other than the requester) approves them.
 * Approved adjustments become OPEN and are picked up by Payroll Drafts as before;
 * rejected ones become REJECTED and are never picked up.
 * Existing OPEN adjustments are left as they are.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll_adjustments', function (Blueprint $table) {
            if (! Schema::hasColumn('payroll_adjustments', 'reviewed_by')) {
                $table->foreignId('reviewed_by')->nullable()->after('created_by')->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            }
            if (! Schema::hasColumn('payroll_adjustments', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
            if (! Schema::hasColumn('payroll_adjustments', 'review_notes')) {
                $table->text('review_notes')->nullable()->after('reviewed_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payroll_adjustments', function (Blueprint $table) {
            if (Schema::hasColumn('payroll_adjustments', 'reviewed_by')) {
                $table->dropConstrainedForeignId('reviewed_by');
            }
            foreach (['reviewed_at', 'review_notes'] as $column) {
                if (Schema::hasColumn('payroll_adjustments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
