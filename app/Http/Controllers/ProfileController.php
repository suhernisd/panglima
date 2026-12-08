<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kecamatan;
use App\Models\Desa;
use App\Models\MemberProfile;
use App\Models\Post;
use App\Models\ForumTopic;
use Illuminate\Support\Facades\Auth;
use App\Services\XpProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{

    // Menampilkan dashboard profil pribadi
    public function show(\App\Services\XpProgressService $xpProgressService)
    {
        $user = User::with('memberProfile')
            ->findOrFail(Auth::id());

        $xpProgress = $xpProgressService->getProgress($user);

        $totalXp = collect($xpProgress['xp'])->sum();
        $initial = strtoupper(substr($user->name ?? 'P', 0, 1));

        $xpTracks = $xpProgress['xp'];

        $statuses = [
            [
                'name' => 'Penjelajah',
                'key' => 'penjelajah',
                'icon' => 'bi-compass-fill',
                'color' => 'blue',
            ],
            [
                'name' => 'Cendekia',
                'key' => 'cendekia',
                'icon' => 'bi-lightbulb-fill',
                'color' => 'green',
            ],
            [
                'name' => 'Ksatria',
                'key' => 'ksatria',
                'icon' => 'bi-shield-fill',
                'color' => 'gold',
            ],
            [
                'name' => 'Panglima',
                'key' => 'panglima',
                'icon' => 'bi-trophy-fill',
                'color' => 'purple',
            ],
        ];

        // Buku yang sudah selesai dibaca.
        // Fitur pencatatan penyelesaian bacaan belum tersedia.
        $booksRead = collect();

        // Buku favorit anggota.
        $favoriteBooks = \App\Models\Favorite::query()
            ->where('user_id', $user->id)
            ->where('favoritable_type', \App\Models\Book::class)
            ->with('favoritable.category', 'favoritable.authors')
            ->latest()
            ->get()
            ->pluck('favoritable')
            ->filter()
            ->unique('id')
            ->values();

        // Belum ada fitur daftar ingin dibaca yang terpisah.
        $savedBooks = collect();

        $myWorks = \App\Models\LiteraryWork::query()
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->with('workType')
            ->latest()
            ->get();

        // Postingan milik anggota yang sudah diterbitkan
        $myPosts = Post::query()
            ->where('user_id', $user->id)
            ->where('status', 'published')
            ->with([
                'media',
                'comments.user',
                'comments.replies.user',
            ])
            ->withCount([
                'likes',
                'allVisibleComments as comments_count',
            ])
            ->withExists([
                'likes as is_liked' => function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                },
            ])
            ->latest()
            ->get();


        // Diskusi yang dibuat oleh anggota.
        $myForumDiscussions = ForumTopic::query()
            ->where('user_id', $user->id)
            ->whereIn('status', ['open', 'closed'])
            ->with('forum')
            ->withCount('visibleReplies')
            ->latest()
            ->get();

        // Diskusi yang pernah dikomentari atau dibalas oleh anggota.
        // Setiap diskusi hanya dihitung satu kali, meskipun anggota
        // memberikan beberapa balasan pada diskusi yang sama.
        $myCommentedDiscussions = ForumTopic::query()
            ->whereIn('status', ['open', 'closed'])
            ->whereHas('visibleReplies', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with(['forum', 'user'])
            ->withCount('visibleReplies')
            ->latest()
            ->get();

        $aktivitasSelesai = $user->activityBests()->count();

        $jumlahKontribusi = $user->contributionSubmissions()
            ->where('status', 'approved')
            ->count();

        return view('panglima.profile-dashboard', compact(
            'user',
            'initial',
            'xpProgress',
            'totalXp',
            'xpTracks',
            'statuses',
            'booksRead',
            'favoriteBooks',
            'savedBooks',
            'myWorks',
            'myPosts',
            'myForumDiscussions',
            'myCommentedDiscussions',
            'aktivitasSelesai',
            'jumlahKontribusi',
        ));
    }

    // Menampilkan formulir edit profil
    public function edit()
    {
        $user = User::with('memberProfile')
            ->findOrFail(Auth::id());

        $kecamatans = Kecamatan::where('is_active', true)
            ->orderBy('nama')
            ->get();

        $desas = collect();

        // Menghitung kelengkapan profil anggota
        $dataProfil = $user->memberProfile;

        $kolomWajib = [
            'nik',
            'jenis_kelamin',
            'tahun_lahir',
            'kecamatan_id',
            'desa_id',
            'pendidikan_terakhir',
            'pekerjaan',
        ];

        $totalKolom = count($kolomWajib);

        $jumlahTerisi = 0;

        foreach ($kolomWajib as $kolom) {
            if (filled($dataProfil?->{$kolom})) {
                $jumlahTerisi++;
            }
        }

        $persentaseProfil = (int) round(
            ($jumlahTerisi / $totalKolom) * 100
        );

        $profilLengkap = $persentaseProfil === 100;


        if ($user->memberProfile?->kecamatan_id) {
            $desas = Desa::where(
                'kecamatan_id',
                $user->memberProfile->kecamatan_id
            )
                ->where('is_active', true)
                ->orderBy('nama')
                ->get();
        }

        return view('panglima.profile', compact(
            'user',
            'kecamatans',
            'desas',
            'persentaseProfil',
            'jumlahTerisi',
            'totalKolom',
            'profilLengkap'
        ));
    }

    // Menyimpan perubahan profil
    public function update(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $profile = $user->memberProfile()->firstOrNew();

        $validated = $request->validate([
            'nik' => [
                'required',
                'digits:16',
            ],

            'jenis_kelamin' => [
                'nullable',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],

            'tahun_lahir' => [
                'nullable',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ],

            'kecamatan_id' => [
                'nullable',
                'exists:kecamatans,id',
            ],

            'desa_id' => [
                'nullable',
                Rule::exists('desas', 'id')
                    ->where('kecamatan_id', $request->kecamatan_id),
            ],

            'pendidikan_terakhir' => [
                'nullable',
                'string',
                'max:50',
            ],

            'pekerjaan' => [
                'nullable',
                Rule::in([
                    'Pelajar',
                    'Mahasiswa',
                    'ASN',
                    'TNI',
                    'Polri',
                    'Guru',
                    'Dosen',
                    'Karyawan Swasta',
                    'Wirausaha',
                    'Petani',
                    'Nelayan',
                    'Ibu Rumah Tangga',
                    'Pensiunan',
                    'Belum Bekerja',
                    'Lainnya',
                ]),
            ],

        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 angka.',
            'tahun_lahir.max' => 'Tahun lahir tidak boleh melebihi tahun sekarang.',
            'desa_id.exists' => 'Desa/kelurahan tidak sesuai dengan kecamatan.',
            'pekerjaan.in' => 'Pilihan pekerjaan tidak valid.',
        ]);

        // Membuat hash NIK untuk pemeriksaan duplikasi.
        // Harus menggunakan kunci yang sama dengan model MemberProfile.
        $nikHash = hash_hmac(
            'sha256',
            $validated['nik'],
            config('app.key')
        );

        // Memeriksa apakah NIK sudah digunakan akun lain.
        $nikTerdaftar = MemberProfile::where('nik_hash', $nikHash)
            ->where('user_id', '!=', $user->id)
            ->exists();

        if ($nikTerdaftar) {
            throw ValidationException::withMessages([
                'nik' => 'NIK ini sudah terdaftar pada akun PANGLIMA lain.',
            ]);
        }

        // Menyimpan profil anggota.
        $profile->fill($validated);
        $profile->user_id = $user->id;
        $profile->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil anggota berhasil disimpan.');
    }


    // Menyimpan perubahan password akun
    public function updateAccount(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                Password::min(8)->letters()->numbers(),
            ],
            ], [
                'current_password.required' => 'Password lama wajib diisi.',
                'current_password.current_password' => 'Password lama yang Anda masukkan tidak sesuai.',

                'password.required' => 'Password baru wajib diisi.',
                'password.confirmed' => 'Konfirmasi password baru tidak sama.',
                'password.different' => 'Password baru harus berbeda dari password lama.',
                'password.min' => 'Password baru minimal 8 karakter.',
                'password.letters' => 'Password baru harus mengandung minimal satu huruf.',
                'password.numbers' => 'Password baru harus mengandung minimal satu angka.',
            ]);

        $user = User::findOrFail(Auth::id());

        $user->password = Hash::make($validated['password']);
        $user->must_change_password = false;
        $user->save();

        return redirect()
            ->route('profile.edit', ['tab' => 'akun'])
            ->with('success', 'Password akun berhasil diperbarui.');
    }


    // Mengambil desa/kelurahan berdasarkan kecamatan
    public function getDesas(Kecamatan $kecamatan)
    {
        $desas = Desa::where('kecamatan_id', $kecamatan->id)
            ->where('is_active', true)
            ->orderBy('nama')
            ->get([
                'id',
                'nama',
                'jenis',
            ]);

        return response()->json($desas);
    }

    // Menampilkan profil publik anggota lain
    public function publicShow(
        User $user,
        XpProgressService $xpProgressService
    ) {
        $xpProgress = $xpProgressService->getProgress($user);

        $totalXp = collect($xpProgress['xp'] ?? [])->sum();
        $xpTracks = $xpProgress['xp'] ?? [];

        $statuses = collect($xpProgress['tracks'] ?? []);

        $statusOrder = $statuses->pluck('track')->all();

        $unlockedStatus = $xpProgress['unlocked_status'] ?? null;

        // Pastikan variabel selalu tersedia sebelum compact()
        $unlockedIndex = false;

        if (!empty($unlockedStatus)) {
            $index = array_search(
                $unlockedStatus,
                $statusOrder,
                true
            );

            if ($index !== false) {
                $unlockedIndex = $index;
            }
        }

        $currentStatus = $unlockedIndex !== false
            ? $statuses->get($unlockedIndex)
            : null;

        $initial = strtoupper(substr($user->name ?? 'P', 0, 1));

        return view('panglima.members.show', compact(
            'user',
            'xpProgress',
            'totalXp',
            'xpTracks',
            'statuses',
            'unlockedIndex',
            'currentStatus',
            'initial'
        ));
    }
}
