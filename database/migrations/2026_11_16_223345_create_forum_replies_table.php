
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forum_replies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('forum_topic_id')
                ->constrained('forum_topics')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Balasan terhadap balasan lain, jika diperlukan.
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('forum_replies')
                ->cascadeOnDelete();

            $table->longText('body');

            // visible atau hidden
            $table->string('status', 20)->default('visible');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['forum_topic_id', 'created_at']);
            $table->index(['parent_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_replies');
    }
};
