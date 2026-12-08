
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_topics', function (Blueprint $table) {
            $table->id();

            $table->foreignId('literacy_domain_id')
                ->constrained('literacy_domains')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->string('slug', 180);
            $table->text('description')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['literacy_domain_id', 'slug'],
                'question_topics_domain_slug_unique'
            );

            $table->index(['literacy_domain_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_topics');
    }
};
