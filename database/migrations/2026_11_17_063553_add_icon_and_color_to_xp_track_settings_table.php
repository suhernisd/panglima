
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('xp_track_settings', function (Blueprint $table) {
            $table->string('icon', 50)->nullable();
            $table->string('color', 30)->nullable();
        });

        $settings = [
            'penjelajah' => [
                'icon' => 'bi-compass-fill',
                'color' => 'blue',
            ],
            'cendekia' => [
                'icon' => 'bi-lightbulb-fill',
                'color' => 'green',
            ],
            'ksatria' => [
                'icon' => 'bi-shield-check',
                'color' => 'gold',
            ],
            'panglima' => [
                'icon' => 'bi-crown-fill',
                'color' => 'purple',
            ],
        ];

        foreach ($settings as $track => $data) {
            DB::table('xp_track_settings')
                ->where('track', $track)
                ->update($data);
        }
    }

    public function down(): void
    {
        Schema::table('xp_track_settings', function (Blueprint $table) {
            $table->dropColumn(['icon', 'color']);
        });
    }
};
