<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\BookFile;
use App\Models\BookLoan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookReaderTest extends TestCase
{
    use RefreshDatabase;

    private function createLoan(
        User $user,
        array $loanAttributes = [],
        array $fileAttributes = []
    ): BookLoan {
        $category = BookCategory::create([
            'name' => 'Umum',
            'slug' => 'umum',
            'is_active' => true,
        ]);

        $book = Book::create([
            'book_category_id' => $category->id,
            'title' => 'Buku Literasi',
            'slug' => 'buku-literasi',
            'language' => 'Indonesia',
            'status' => 'published',
        ]);

        $file = BookFile::create(array_merge([
            'book_id' => $book->id,
            'file_path' => 'digital-books/buku-literasi.pdf',
            'file_type' => 'pdf',
            'access_type' => 'registered',
            'is_active' => true,
        ], $fileAttributes));

        return BookLoan::create(array_merge([
            'book_id' => $book->id,
            'book_file_id' => $file->id,
            'user_id' => $user->id,
            'accessed_at' => now(),
            'expires_at' => now()->addDays(7),
            'status' => 'active',
        ], $loanAttributes));
    }

    public function test_member_can_open_their_active_book(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();

        $loan = $this->createLoan($user);

        Storage::disk('local')->put(
            'digital-books/buku-literasi.pdf',
            '%PDF-1.4 test content'
        );

        $response = $this->actingAs($user)
            ->get(route('panglima.books.read', $loan));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_member_cannot_open_another_members_book(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $loan = $this->createLoan($owner);

        $response = $this->actingAs($otherUser)
            ->get(route('panglima.books.read', $loan));

        $response->assertForbidden();

        $response->assertSeeText(
            'Maaf, Anda belum memiliki akses untuk membaca buku ini.'
        );
    }

    public function test_expired_access_is_rejected_with_friendly_message(): void
    {
        $user = User::factory()->create();

        $loan = $this->createLoan($user, [
            'expires_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($user)
            ->get(route('panglima.books.read', $loan));

        $response->assertForbidden();

        $response->assertSeeText(
            'Masa akses buku sudah berakhir. Silakan pinjam kembali untuk melanjutkan membaca.'
        );
    }

    public function test_disabled_book_file_cannot_be_opened(): void
    {
        $user = User::factory()->create();

        $loan = $this->createLoan($user, [], [
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)
            ->get(route('panglima.books.read', $loan));

        $response->assertNotFound();

        $response->assertSeeText(
            'Maaf, buku ini belum tersedia untuk dibaca.'
        );
    }


    public function test_book_cannot_be_opened_before_license_starts(): void
    {
        $user = User::factory()->create();

        $loan = $this->createLoan($user, [], [
            'access_start_date' => now()->addDay()->toDateString(),
        ]);

        $response = $this->actingAs($user)
            ->get(route('panglima.books.read', $loan));

        $response->assertForbidden();
        $response->assertSeeText('Masa akses buku belum dimulai.');
    }

    public function test_book_cannot_be_opened_after_license_expires(): void
    {
        $user = User::factory()->create();

        $loan = $this->createLoan($user, [], [
            'access_end_date' => now()->subDay()->toDateString(),
        ]);

        $response = $this->actingAs($user)
            ->get(route('panglima.books.read', $loan));

        $response->assertForbidden();
        $response->assertSeeText('Masa lisensi buku sudah berakhir.');
    }

    public function test_missing_pdf_file_cannot_be_opened(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();

        $loan = $this->createLoan($user);

        // File sengaja tidak dibuat di penyimpanan.
        $response = $this->actingAs($user)
            ->get(route('panglima.books.read', $loan));

        $response->assertNotFound();
    }


    public function test_unpublished_book_cannot_be_opened(): void
    {
        $user = User::factory()->create();

        $loan = $this->createLoan($user);

        $loan->book->update([
            'status' => 'draft',
        ]);

        $response = $this->actingAs($user)
            ->get(route('panglima.books.read', $loan));

        $response->assertNotFound();
    }

    public function test_archived_book_cannot_be_opened(): void
    {
        $user = User::factory()->create();

        $loan = $this->createLoan($user);

        $loan->book->update([
            'status' => 'archived',
        ]);

        $response = $this->actingAs($user)
            ->get(route('panglima.books.read', $loan));

        $response->assertNotFound();
    }

    public function test_book_with_invalid_access_type_cannot_be_opened(): void
    {
        $user = User::factory()->create();

        $loan = $this->createLoan($user, [], [
            'access_type' => 'open_access',
        ]);


        $this->assertDatabaseHas('book_files', [
            'id' => $loan->book_file_id,
            'access_type' => 'open_access',
        ]);

        $this->assertEquals('open_access', $loan->bookFile->access_type);


        Storage::fake('local');

        Storage::disk('local')->put(
            'digital-books/buku-literasi.pdf',
            '%PDF-1.4 test content'
        );

        $response = $this->actingAs($user)
            ->get(route('panglima.books.read', $loan));

        $response->assertForbidden();
    }

}
