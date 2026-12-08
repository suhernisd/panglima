<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\LiteraryWork;
use App\Models\WorkType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentInteractionTest extends TestCase
{
    use RefreshDatabase;

    private function createApprovedWork(User $user): LiteraryWork
    {
        $workType = WorkType::factory()->create([
            'submission_type' => 'pdf',
        ]);

        return LiteraryWork::create([
            'user_id' => $user->id,
            'work_type_id' => $workType->id,
            'title' => 'Karya Uji Interaksi',
            'description' => 'Karya untuk pengujian interaksi.',
            'status' => 'approved',
        ]);
    }

    public function test_member_can_like_and_unlike_literary_work(): void
    {
        $user = User::factory()->create();
        $work = $this->createApprovedWork($user);

        $this->actingAs($user)
            ->post(route('panglima.interactions.like', [
                'type' => 'literary-work',
                'id' => $work->id,
            ]))
            ->assertRedirect();

        $this->assertDatabaseHas('likes', [
            'user_id' => $user->id,
            'likeable_type' => LiteraryWork::class,
            'likeable_id' => $work->id,
        ]);

        $this->actingAs($user)
            ->post(route('panglima.interactions.like', [
                'type' => 'literary-work',
                'id' => $work->id,
            ]))
            ->assertRedirect();

        $this->assertDatabaseMissing('likes', [
            'user_id' => $user->id,
            'likeable_type' => LiteraryWork::class,
            'likeable_id' => $work->id,
        ]);
    }

    public function test_member_can_add_and_remove_favorite(): void
    {
        $user = User::factory()->create();
        $work = $this->createApprovedWork($user);

        $this->actingAs($user)
            ->post(route('panglima.interactions.favorite', [
                'type' => 'literary-work',
                'id' => $work->id,
            ]))
            ->assertRedirect();

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'favoritable_type' => LiteraryWork::class,
            'favoritable_id' => $work->id,
        ]);

        $this->actingAs($user)
            ->post(route('panglima.interactions.favorite', [
                'type' => 'literary-work',
                'id' => $work->id,
            ]))
            ->assertRedirect();

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $user->id,
            'favoritable_type' => LiteraryWork::class,
            'favoritable_id' => $work->id,
        ]);
    }

    public function test_member_can_comment_on_literary_work(): void
    {
        $user = User::factory()->create();
        $work = $this->createApprovedWork($user);

        $this->actingAs($user)
            ->post(route('panglima.interactions.comment', [
                'type' => 'literary-work',
                'id' => $work->id,
            ]), [
                'body' => 'Komentar pengujian PANGLIMA.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'user_id' => $user->id,
            'commentable_type' => LiteraryWork::class,
            'commentable_id' => $work->id,
            'body' => 'Komentar pengujian PANGLIMA.',
            'parent_id' => null,
        ]);
    }

    public function test_member_can_reply_to_comment(): void
    {
        $user = User::factory()->create();
        $work = $this->createApprovedWork($user);

        $parent = $work->comments()->create([
            'user_id' => $user->id,
            'body' => 'Komentar induk.',
            'status' => 'visible',
        ]);

        $this->actingAs($user)
            ->post(route('panglima.interactions.comment', [
                'type' => 'literary-work',
                'id' => $work->id,
            ]), [
                'body' => 'Ini balasan komentar.',
                'parent_id' => $parent->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'user_id' => $user->id,
            'commentable_type' => LiteraryWork::class,
            'commentable_id' => $work->id,
            'body' => 'Ini balasan komentar.',
            'parent_id' => $parent->id,
        ]);
    }
}