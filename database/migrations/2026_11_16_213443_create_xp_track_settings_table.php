
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('xp_track_settings', function (Blueprint $table) {
            $table->id();

            $table->string('track', 30)->unique();

            $table->unsignedInteger('minimum_xp')->default(100);

            $table->timestamps();
        });

        DB::table('xp_track_settings')->insert([
            [
                'track' => 'penjelajah',
                'minimum_xp' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'track' => 'cendekia',
                'minimum_xp' => 200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'track' => 'ksatria',
                'minimum_xp' => 300,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'track' => 'panglima',
                'minimum_xp' => 400,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('xp_track_settings');
    }
};
