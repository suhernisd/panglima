<?php

namespace App\Http\Controllers;

use App\Models\Forum;
use App\Models\ForumTopic;
use App\Models\ForumReply;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ForumController extends Controller
{
    /**
     * Halaman utama seluruh forum.
     */
    public function index(): View
    {
        // Daftar kategori forum
        $forums = Forum::query()
            ->where('is_active', true)
            ->withCount([
                'topics as topics_count' => function ($query) {
                    $query->whereIn('status', ['open', 'closed']);
                },
            ])
            ->with([
                'topics' => function ($query) {
                    $query->whereIn('status', ['open', 'closed'])
                        ->with('user')
                        ->withCount(['replies', 'likes'])
                        ->orderByDesc('created_at')
                        ->limit(1);
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Maksimal 10 diskusi terbaru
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
                    ->whereColumn('forum_replies.forum_topic_id', 'forum_topics.id')
                    ->where('status', 'visible'),
                'replies_count'
            )
            ->selectSub(
                ForumReply::query()
                    ->selectRaw('MAX(created_at)')
                    ->whereColumn('forum_replies.forum_topic_id', 'forum_topics.id')
                    ->where('status', 'visible'),
                'last_reply_at'
            )
            ->orderByRaw('COALESCE(last_reply_at, forum_topics.created_at) DESC')
            ->orderByDesc('forum_topics.id')
            ->limit(10)
            ->get();

        return view('panglima.forums.index', compact(
            'forums',
            'latestTopics'
        ));
    }


    public function all(): View
    {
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
                    ->whereColumn('forum_replies.forum_topic_id', 'forum_topics.id')
                    ->where('status', 'visible'),
                'replies_count'
            )
            ->selectSub(
                ForumReply::query()
                    ->selectRaw('MAX(created_at)')
                    ->whereColumn('forum_replies.forum_topic_id', 'forum_topics.id')
                    ->where('status', 'visible'),
                'last_reply_at'
            )
            ->orderByRaw('COALESCE(last_reply_at, forum_topics.created_at) DESC')
            ->orderByDesc('forum_topics.id')
            ->paginate(50);

        return view('panglima.forums.all', compact('latestTopics'));
    }

    /**
     * Form pembuatan diskusi tanpa memilih kategori sebelumnya.
     */
    public function createGeneral(): View
    {
        $forums = Forum::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('panglima.forums.create', [
            'forums' => $forums,
            'forum' => null,
            'general' => true,
        ]);
    }
    /**
     * Menyimpan diskusi dengan kategori pilihan anggota.
     */
    public function storeGeneral(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'forum_id' => [
                'required',
                'integer',
                Rule::exists('forums', 'id')->where(
                    fn ($query) => $query->where('is_active', true)
                ),
            ],
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'min:10'],
        ], [
            'forum_id.required' => 'Silakan pilih kategori diskusi.',
            'forum_id.exists' => 'Kategori diskusi tidak tersedia.',
            'title.required' => 'Judul diskusi wajib diisi.',
            'title.max' => 'Judul diskusi maksimal 200 karakter.',
            'body.required' => 'Isi diskusi wajib diisi.',
            'body.min' => 'Isi diskusi minimal 10 karakter.',
        ]);

        $forum = Forum::findOrFail($validated['forum_id']);

        $topic = ForumTopic::create([
            'forum_id' => $forum->id,
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'status' => 'open',
            'is_pinned' => false,
        ]);

        return redirect()
            ->route('panglima.forums.discussion', [
                'forum' => $forum->slug,
                'topic' => $topic->id,
            ])
            ->with('success', 'Diskusi berhasil diterbitkan.');
    }

    /**
     * Daftar diskusi dalam satu forum.
     */
    public function show(Forum $forum): View
    {
        abort_unless($forum->is_active, 404);

        $topics = ForumTopic::query()
            ->where('forum_id', $forum->id)
            ->whereIn('status', ['open', 'closed'])
            ->with('user')
            ->withCount(['replies', 'likes'])
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('panglima.forums.show', compact('forum', 'topics'));
    }

    /**
     * Form pembuatan diskusi dari kategori tertentu.
     */
    public function create(Forum $forum): View
    {
        abort_unless($forum->is_active, 404);

        return view('panglima.forums.create', compact('forum'));
    }

    /**
     * Menyimpan diskusi dari kategori tertentu.
     */
    public function store(Request $request, Forum $forum): RedirectResponse
    {
        abort_unless($forum->is_active, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'min:10'],
        ], [
            'title.required' => 'Judul diskusi wajib diisi.',
            'title.max' => 'Judul diskusi maksimal 200 karakter.',
            'body.required' => 'Isi diskusi wajib diisi.',
            'body.min' => 'Isi diskusi minimal 10 karakter.',
        ]);

        $topic = ForumTopic::create([
            'forum_id' => $forum->id,
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'status' => 'open',
            'is_pinned' => false,
        ]);

        return redirect()
            ->route('panglima.forums.discussion', [
                'forum' => $forum->slug,
                'topic' => $topic->id,
            ])
            ->with('success', 'Diskusi berhasil diterbitkan.');
    }

    /**
     * Detail diskusi beserta balasan.
     */
    public function discussion(Forum $forum, ForumTopic $topic, ForumReply $replies): View
    {
        abort_unless($forum->is_active, 404);

        abort_unless(
            $topic->forum_id === $forum->id &&
            in_array($topic->status, ['open', 'closed'], true),
            404
        );

        $replies = ForumReply::query()
            ->where('forum_topic_id', $topic->id)
            ->where('status', 'visible')
            ->with(['user', 'parent.user'])
            ->withCount('likes')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $topic->load([
            'user',
            'replies.user',
            'replies.replies.user',
        ]);

        $topic->loadCount('likes');

        return view('panglima.forums.discussion', compact('forum','replies','topic'));
    }

    /**
     * Menyimpan balasan diskusi.
     */
    public function storeReply(
        Request $request,
        Forum $forum,
        ForumTopic $topic
    ): RedirectResponse {
        abort_unless($forum->is_active, 404);

        abort_unless(
            $topic->forum_id === $forum->id &&
            $topic->status === 'open',
            404
        );

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('forum_replies', 'id')->where(
                    fn ($query) => $query
                        ->where('forum_topic_id', $topic->id)
                        ->where('status', 'visible')
                ),
            ],
        ], [
            'body.required' => 'Isi balasan wajib diisi.',
            'body.min' => 'Balasan minimal 2 karakter.',
            'parent_id.exists' => 'Balasan yang dituju tidak ditemukan.',
        ]);

        ForumReply::create([
            'forum_topic_id' => $topic->id,
            'user_id' => $request->user()->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'body' => $validated['body'],
            'status' => 'visible',
        ]);

        return redirect()
            ->route('panglima.forums.discussion', [
                'forum' => $forum->slug,
                'topic' => $topic->id,
            ])
            ->with('success', 'Balasan berhasil dikirim.');
    }



    private function getLatestTopics()
    {
        return ForumTopic::query()
            ->whereIn('status', ['open', 'closed'])
            ->whereHas('forum', function ($query) {
                $query->where('is_active', true);
            })
            ->with(['user', 'forum'])
            ->withCount('likes')
            ->selectSub(
                ForumReply::query()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('forum_replies.forum_topic_id', 'forum_topics.id')
                    ->where('status', 'visible'),
                'replies_count'
            )
            ->selectSub(
                ForumReply::query()
                    ->selectRaw('MAX(created_at)')
                    ->whereColumn('forum_replies.forum_topic_id', 'forum_topics.id')
                    ->where('status', 'visible'),
                'last_reply_at'
            )
            ->orderByRaw('COALESCE(last_reply_at, forum_topics.created_at) DESC')
            ->orderByDesc('forum_topics.id');
    }
}
