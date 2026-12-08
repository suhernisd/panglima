<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\BookFile;
use App\Models\User;
use App\Services\BookLoanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BookLoanServiceTest extends TestCase
{
    use RefreshDatabase;

    private function createBookWithFile(
        ?int $maxAccess = 10
    ): array {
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

        $file = BookFile::create([
            'book_id' => $book->id,
            'file_path' => 'digital-books/buku-literasi.pdf',
            'file_type' => 'pdf',
            'access_type' => 'registered',
            'max_concurrent_access' => $maxAccess,
            'is_active' => true,
        ]);

        return [$book, $file];
    }

    public function test_member_can_borrow_a_digital_book_for_seven_days(): void
    {
        [$book] = $this->createBookWithFile();

        $user = User::factory()->create();

        $loan = app(BookLoanService::class)->borrow($user, $book);

        $this->assertDatabaseHas('book_loans', [
            'id' => $loan->id,
            'book_id' => $book->id,
            'user_id' => $user->id,
            'status' => 'active',
        ]);

        $this->assertEquals(
            7,
            $loan->accessed_at->diffInDays($loan->expires_at)
        );
    }

    public function test_member_reuses_existing_active_access(): void
    {
        [$book] = $this->createBookWithFile();

        $user = User::factory()->create();

        $service = app(BookLoanService::class);

        $firstLoan = $service->borrow($user, $book);
        $secondLoan = $service->borrow($user, $book);

        $this->assertEquals($firstLoan->id, $secondLoan->id);

        $this->assertDatabaseCount('book_loans', 1);
    }

    public function test_member_cannot_borrow_when_concurrent_quota_is_full(): void
    {
        [$book] = $this->createBookWithFile(1);

        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        app(BookLoanService::class)->borrow($firstUser, $book);

        try {
            app(BookLoanService::class)->borrow($secondUser, $book);

            $this->fail('Peminjaman seharusnya ditolak karena kuota penuh.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('book', $exception->errors());
        }

        $this->assertDatabaseCount('book_loans', 1);
    }

    public function test_member_can_borrow_again_after_previous_access_expires(): void
    {
        [$book] = $this->createBookWithFile();

        $user = User::factory()->create();

        $service = app(BookLoanService::class);

        // Peminjaman pertama.
        $firstLoan = $service->borrow($user, $book);

        // Simulasikan masa akses pertama sudah berakhir.
        $firstLoan->update([
            'expires_at' => now()->subSecond(),
        ]);

        // Anggota meminjam kembali.
        $secondLoan = $service->borrow($user, $book);

        $this->assertNotEquals($firstLoan->id, $secondLoan->id);

        $this->assertDatabaseCount('book_loans', 2);

        $this->assertEquals('active', $secondLoan->status);
    }

    public function test_expired_access_does_not_count_toward_concurrent_quota(): void
    {
        [$book] = $this->createBookWithFile(1);

        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        $service = app(BookLoanService::class);

        // Anggota pertama menggunakan satu-satunya slot.
        $firstLoan = $service->borrow($firstUser, $book);

        // Masa akses anggota pertama berakhir.
        $firstLoan->update([
            'expires_at' => now()->subSecond(),
        ]);

        // Anggota kedua seharusnya bisa menggunakan slot tersebut.
        $secondLoan = $service->borrow($secondUser, $book);

        $this->assertDatabaseCount('book_loans', 2);

        $this->assertEquals('active', $secondLoan->status);
        $this->assertEquals($secondUser->id, $secondLoan->user_id);
    }

    public function test_member_cannot_borrow_book_with_other_access_type(): void
    {
        [$book, $file] = $this->createBookWithFile();

        $file->update([
            'access_type' => 'open_access',
        ]);

        $user = User::factory()->create();

        $this->expectException(ValidationException::class);

        app(BookLoanService::class)->borrow($user, $book);
    }

}
