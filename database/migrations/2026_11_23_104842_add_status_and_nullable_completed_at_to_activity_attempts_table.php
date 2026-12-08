
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_attempts', function (Blueprint $table) {
            $table->string('status', 20)
                ->default('in_progress')
                ->after('xp_delta');

            $table->timestamp('completed_at')
                ->nullable()
                ->change();

            $table->index(
                ['user_id', 'activity_id', 'status'],
                'activity_attempts_user_activity_status_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('activity_attempts', function (Blueprint $table) {
            $table->dropIndex(
                'activity_attempts_user_activity_status_index'
            );

            $table->dropColumn('status');

            $table->timestamp('completed_at')
                ->nullable(false)
                ->change();
        });
    }
};
