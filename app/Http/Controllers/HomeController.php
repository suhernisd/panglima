<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Activity;
use App\Models\Forum;
use App\Models\ForumTopic;
use App\Models\ForumReply;
use App\Models\LiteraryWork;
use App\Services\XpProgressService;
use Illuminate\View\View;
use App\Models\Post;
use App\Models\Comment;

class HomeController extends Controller
{
    public function index(
        XpProgressService $xpProgressService
    ): View {
        $user = auth()->user();

        // ==========================================
        // XP DAN STATISTIK ANGGOTA
        // ==========================================

        $xpProgress = $xpProgressService->getProgress($user);

        $totalXp = array_sum($xpProgress['xp'] ?? []);

        $aktivitasSelesai = $user->activityBests()->count();

        $jumlahKontribusi = $user->contributionSubmissions()
            ->where('status', 'approved')
            ->count();

        $jumlahKarya = $user->literaryWorks()
            ->where('status', 'approved')
            ->count();


        // ==========================================
        // KUIS TERBARU
        // ==========================================

        $latestQuizzes = Activity::query()
            ->where('type', 'quiz')
            ->where('status', 'published')
            ->with('literacyDomain')
            ->latest()
            ->take(4)
            ->get();


        // ==========================================
        // GALERI KARYA LITERASI
        // ==========================================

        $latestWorks = LiteraryWork::query()
            ->where('status', 'approved')
            ->with(['user', 'workType'])
            ->withCount([
                'likes',
                'comments' => function ($query) {
                    $query->whereNull('parent_id')
                        ->where('status', 'visible');
                },
            ])
            ->latest()
            ->take(4)
            ->get();


        // ==========================================
        // PERPUSTAKAAN DIGITAL
        // ==========================================

        $latestBooks = Book::query()
            ->where('status', 'published')
            ->with([
                'category',
                'authors',
                'activePdfFile',
            ])
            ->latest('published_at')
            ->take(4)
            ->get();


        // ==========================================
        // FORUM AKTIF
        // ==========================================

        $forums = Forum::query()
            ->where('is_active', true)
            ->withCount([
                'topics as topics_count' => function ($query) {
                    $query->whereIn('status', ['open', 'closed']);
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();


        // ==========================================
        // DISKUSI TERBARU
        // ==========================================

        $latestTopics = ForumTopic::query()
            ->whereIn('status', ['open', 'closed'])
            ->whereHas('forum', function ($query) {
                $query->where('is_active', true);
            })
            ->with(['user', 'forum'])
            ->withCount('likes')
            ->selectSub(
                ForumReply::query()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'forum_replies.forum_topic_id',
                        'forum_topics.id'
                    )
                    ->where('status', 'visible'),
                'replies_count'
            )
            ->selectSub(
                ForumReply::query()
                    ->selectRaw('MAX(created_at)')
                    ->whereColumn(
                        'forum_replies.forum_topic_id',
                        'forum_topics.id'
                    )
                    ->where('status', 'visible'),
                'last_reply_at'
            )
            ->orderByRaw(
                'COALESCE(last_reply_at, forum_topics.created_at) DESC'
            )
            ->orderByDesc('forum_topics.id')
            ->take(5)
            ->get();


            $topLeaderboard = User::query()
                ->joinSub(
                    \App\Models\XpTransaction::query()
                        ->select('user_id')
                        ->selectRaw('SUM(amount) as total_xp')
                        ->groupBy('user_id'),
                    'xp_totals',
                    function ($join) {
                        $join->on('users.id', '=', 'xp_totals.user_id');
                    }
                )
                ->where('users.is_active', true)
                ->where('xp_totals.total_xp', '>', 0)
                ->select('users.*')
                ->addSelect('xp_totals.total_xp')
                ->take(3)
                ->orderByDesc('xp_totals.total_xp')
                ->orderBy('users.name')
                ->get();

            $topLeaderboard->each(function ($member, $index) use ($xpProgressService) {
                $progress = $xpProgressService->getProgress($member);

                $pangkat = [
                    'penjelajah' => 'Penjelajah',
                    'cendekia' => 'Cendekia',
                    'ksatria' => 'Ksatria',
                    'panglima' => 'Panglima',
                ];

                $member->rank_number = $index + 1;
                $member->total_xp = (int) $member->total_xp;
                $member->pangkat_literasi = $pangkat[$progress['unlocked_status'] ?? ''] ?? 'Belum berpangkat';
            });

            $featuredWorks = LiteraryWork::query()
            ->where('status', 'approved')
            ->with(['user', 'workType'])
            ->latest('reviewed_at')
            ->take(3)
            ->get();

            $featuredBooks = Book::query()
            ->where('status', 'published')
            ->with(['category', 'authors'])
            ->latest('published_at')
            ->take(4)
            ->get();

        // ==========================================
        // LINIMASA PANGLIMA
        // Postingan terbaru berdasarkan aktivitas
        // ==========================================

        $userId = $user->id;


        $latestPosts = Post::query()
            ->where('posts.status', 'published')

            // Pilih kolom utama terlebih dahulu
            ->select('posts.*')

            // Relasi yang diperlukan untuk timeline
            ->with([
                'user',
                'media',
                'comments.user',
                'comments.replies.user',
            ])

            // Hitung seluruh komentar dan balasan
            ->withCount([
                'likes',
                'allVisibleComments as comments_count',
            ])

            // Status like pengguna yang sedang login
            ->withExists([
                'likes as is_liked' => function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                },
            ])

            // Waktu aktivitas komentar terakhir
            ->selectSub(
                Comment::query()
                    ->selectRaw('MAX(comments.created_at)')
                    ->whereColumn('comments.commentable_id', 'posts.id')
                    ->where('comments.commentable_type', Post::class)
                    ->where('comments.status', 'visible'),
                'last_comment_at'
            )

            // Urutkan berdasarkan aktivitas terakhir
            ->orderByRaw('COALESCE(last_comment_at, posts.created_at) DESC')
            ->orderByDesc('posts.id')
            ->paginate(10, ['*'], 'posts_page');



        return view('panglima.home', compact(
            'user',
            'xpProgress',
            'totalXp',
            'aktivitasSelesai',
            'jumlahKontribusi',
            'jumlahKarya',
            'latestQuizzes',
            'latestWorks',
            'latestBooks',
            'forums',
            'latestTopics',
            'topLeaderboard',
            'featuredWorks',
            'latestPosts'
        ));
    }
}