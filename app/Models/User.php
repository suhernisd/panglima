<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\MemberProfile;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'public_id',
        'name',
        'email',
        'password',
        'phone',
        'role',
        'is_active',
        'profile_photo_path',
    ];
    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (!$this->profile_photo_path) {
            return null;
        }

        return \Illuminate\Support\Facades\Storage::disk('public')
            ->url($this->profile_photo_path);
    }

    public function memberProfile(): HasOne
    {
        return $this->hasOne(MemberProfile::class);
    }


    /**
     * Riwayat percakapan AI PANDU milik anggota.
     */
    public function aiPanduConversations(): HasMany
    {
        return $this->hasMany(AIPanduConversation::class);
    }


    public function activityAttempts(): HasMany
    {
        return $this->hasMany(ActivityAttempt::class);
    }

    public function activityBests(): HasMany
    {
        return $this->hasMany(MemberActivityBest::class);
    }

    public function xpTransactions(): HasMany
    {
        return $this->hasMany(XpTransaction::class);
    }

    public function contributionSubmissions(): HasMany
    {
        return $this->hasMany(ContributionSubmission::class);
    }

    public function reviewedContributions(): HasMany
    {
        return $this->hasMany(
            ContributionSubmission::class,
            'reviewed_by'
        );
    }


    public function hasCompleteMemberProfile(): bool
    {
        $profile = $this->memberProfile;

        if (!$profile) {
            return false;
        }

        $requiredFields = [
            'nik',
            'jenis_kelamin',
            'tahun_lahir',
            'kecamatan_id',
            'desa_id',
            'pendidikan_terakhir',
            'pekerjaan',
        ];

        foreach ($requiredFields as $field) {
            if (!filled($profile->{$field})) {
                return false;
            }
        }

        return true;
    }


    public function getXpProgress(): array
    {
        return app(\App\Services\XpProgressService::class)
            ->getProgress($this);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function givenLikes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function forumTopics(): HasMany
    {
        return $this->hasMany(ForumTopic::class);
    }

    public function forumReplies(): HasMany
    {
        return $this->hasMany(ForumReply::class);
    }

    public function contentReports(): HasMany
    {
        return $this->hasMany(ContentReport::class);
    }

    public function reviewedContentReports(): HasMany
    {
        return $this->hasMany(ContentReport::class, 'reviewed_by');
    }

    public function moderationLogs(): HasMany
    {
        return $this->hasMany(
            ContentModerationLog::class,
            'moderator_id'
        );
    }

    public function bookLoans(): HasMany
    {
        return $this->hasMany(BookLoan::class);
    }

    public function booksCreated(): HasMany
    {
        return $this->hasMany(Book::class, 'created_by');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)
            ->withTimestamps();
    }

    public function hasRole(string $role): bool
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->contains('name', $role);
        }

        return $this->roles()->where('name', $role)->exists();
    }

    public function hasPermissionTo(string $permission): bool
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        return $this->roles()
            ->where('roles.is_active', true)
            ->whereHas('permissions', function ($query) use ($permission) {
                $query->where('permissions.name', $permission);
            })
            ->exists();
    }


    public function literaryWorks()
    {
        return $this->hasMany(LiteraryWork::class);
    }

    public function reviewedLiteraryWorks()
    {
        return $this->hasMany(LiteraryWork::class, 'reviewed_by');
    }

    public function reviewedWorkRevisions()
    {
        return $this->hasMany(WorkRevision::class, 'reviewed_by');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }



}
