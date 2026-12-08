
<aside class="admin-sidebar">
    <details class="admin-nav-details" open>
        <summary class="admin-nav-toggle">
            <i class="bi bi-list"></i>
            Menu Portal Admin
            <i class="bi bi-chevron-down"></i>
        </summary>

        <div class="admin-nav-content">

            <div class="admin-nav-heading">
                <span class="admin-nav-label">PORTAL ADMIN</span>
                <strong>Pengelolaan PANGLIMA</strong>
            </div>

            <nav class="admin-nav-links">

                {{-- 1. DASHBOARD --}}
                <a href="{{ route('admin.dashboard') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>


                {{-- 2. MANAJEMEN ANGGOTA --}}
                <details class="admin-nav-group" name="admin-navigation">
                    <summary>
                        <i class="bi bi-people"></i>
                        <span>Manajemen Anggota</span>
                        <i class="bi bi-chevron-down admin-nav-chevron"></i>
                    </summary>

                    <div class="admin-nav-submenu">
                        <div class="admin-nav-link">
                            <i class="bi bi-people"></i>
                            <span>Data Anggota</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-person-vcard"></i>
                            <span>Profil Anggota</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Aktivitas Anggota</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-award"></i>
                            <span>Riwayat XP dan Pangkat</span>
                            <small>Segera</small>
                        </div>
                    </div>
                </details>


                {{-- 3. PERPUSTAKAAN DIGITAL --}}
                <details class="admin-nav-group"
                         name="admin-navigation"
                         {{ request()->routeIs('admin.books.*') ? 'open' : '' }}>
                    <summary>
                        <i class="bi bi-book"></i>
                        <span>Perpustakaan Digital</span>
                        <i class="bi bi-chevron-down admin-nav-chevron"></i>
                    </summary>

                    <div class="admin-nav-submenu">
                        <a href="{{ route('admin.books.index') }}"
                           class="admin-nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                            <i class="bi bi-book"></i>
                            <span>Manajemen Buku</span>
                        </a>
                        <div class="admin-nav-link">
                            <i class="bi bi-file-earmark-pdf"></i>
                            <span>File dan Koleksi Digital</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-journal-arrow-up"></i>
                            <span>Data Peminjaman</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-chat-left-text"></i>
                            <span>Ulasan dan Komentar Buku</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-sliders"></i>
                            <span>Konfigurasi Perpustakaan</span>
                            <small>Segera</small>
                        </div>
                    </div>
                </details>


                {{-- 4. AKTIVITAS LITERASI --}}
                <details class="admin-nav-group"
                         name="admin-navigation"
                         {{ request()->routeIs('admin.activities.quizzes.*') ? 'open' : '' }}>
                    <summary>
                        <i class="bi bi-controller"></i>
                        <span>Aktivitas Literasi</span>
                        <i class="bi bi-chevron-down admin-nav-chevron"></i>
                    </summary>

                    <div class="admin-nav-submenu">
                        <div class="admin-nav-link">
                            <i class="bi bi-controller"></i>
                            <span>Permainan Literasi</span>
                            <small>Segera</small>
                        </div>
                        <a href="{{ route('admin.activities.quizzes.index') }}"
                           class="admin-nav-link {{ request()->routeIs('admin.activities.quizzes.*') ? 'active' : '' }}">
                            <i class="bi bi-patch-question"></i>
                            <span>Kuis dan Ujian</span>
                        </a>
                        <div class="admin-nav-link">
                            <i class="bi bi-collection"></i>
                            <span>Bank Soal</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-bullseye"></i>
                            <span>Tantangan Literasi</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-calendar-check"></i>
                            <span>Kegiatan Literasi</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-list-check"></i>
                            <span>Pengelolaan Misi dan Penilaian</span>
                            <small>Segera</small>
                        </div>
                    </div>
                </details>


                {{-- 5. KONTRIBUSI DAN KARYA --}}
                {{-- 5. KONTRIBUSI DAN KARYA --}}
                <details class="admin-nav-group"
                        name="admin-navigation"
                        {{ request()->routeIs('admin.literary-works.*', 'admin.contribution-types.*', 'admin.contributions.*') ? 'open' : '' }}>
                    <summary>
                        <i class="bi bi-journal-richtext"></i>
                        <span>Kontribusi dan Karya</span>
                        <i class="bi bi-chevron-down admin-nav-chevron"></i>
                    </summary>

                    <div class="admin-nav-submenu">
                        <div class="admin-nav-link">
                            <i class="bi bi-patch-check"></i>
                            <span>Verifikasi Kontribusi</span>
                            <small>Segera</small>
                        </div>

                        <a href="{{ route('admin.contribution-types.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.contribution-types.*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span>Jenis Kontribusi</span>
                        </a>

                        <div class="admin-nav-link">
                            <i class="bi bi-sliders"></i>
                            <span>Pengaturan Kontribusi</span>
                            <small>Segera</small>
                        </div>

                        <div class="admin-nav-link">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Kontribusi</span>
                            <small>Segera</small>
                        </div>

                        <a href="{{ route('admin.literary-works.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.literary-works.*') ? 'active' : '' }}">
                            <i class="bi bi-journal-richtext"></i>
                            <span>Verifikasi Karya</span>
                        </a>

                        <div class="admin-nav-link">
                            <i class="bi bi-journal-check"></i>
                            <span>Riwayat Verifikasi Karya</span>
                            <small>Segera</small>
                        </div>
                    </div>
                </details>


                {{-- 6. KOMUNITAS DAN MODERASI --}}
                <details class="admin-nav-group" name="admin-navigation">
                    <summary>
                        <i class="bi bi-chat-square-text"></i>
                        <span>Komunitas dan Moderasi</span>
                        <i class="bi bi-chevron-down admin-nav-chevron"></i>
                    </summary>

                    <div class="admin-nav-submenu">
                        <div class="admin-nav-link">
                            <i class="bi bi-chat-square-text"></i>
                            <span>Forum Diskusi</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-chat-left-dots"></i>
                            <span>Topik Diskusi</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-shield-check"></i>
                            <span>Moderasi Postingan dan Komentar</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-flag"></i>
                            <span>Laporan dan Pengaduan</span>
                            <small>Segera</small>
                        </div>
                    </div>
                </details>



                {{-- 7. LAYANAN AI --}}
                <details class="admin-nav-group"
                        name="admin-navigation"
                        {{ request()->routeIs('admin.ai-knowledge.*') ? 'open' : '' }}>
                    <summary>
                        <i class="bi bi-robot"></i>
                        <span>Layanan AI</span>
                        <i class="bi bi-chevron-down admin-nav-chevron"></i>
                    </summary>

                    <div class="admin-nav-submenu">

                        <div class="admin-nav-link">
                            <i class="bi bi-robot"></i>
                            <span>AI PANDU</span>
                            <small>Segera</small>
                        </div>

                        <a href="{{ route('admin.ai-knowledge.categories.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.ai-knowledge.categories.*') ? 'active' : '' }}">
                            <i class="bi bi-diagram-3"></i>
                            <span>Kategori Pengetahuan</span>
                        </a>

                        <a href="{{ route('admin.ai-knowledge.documents.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.ai-knowledge.documents.*') ? 'active' : '' }}">
                            <i class="bi bi-journal-text"></i>
                            <span>Materi Pengetahuan AI</span>
                        </a>

                        <div class="admin-nav-link">
                            <i class="bi bi-book-half"></i>
                            <span>AI Teman Baca</span>
                            <small>Segera</small>
                        </div>

                        <div class="admin-nav-link">
                            <i class="bi bi-person-workspace"></i>
                            <span>AI Pustakawan</span>
                            <small>Segera</small>
                        </div>

                        <div class="admin-nav-link">
                            <i class="bi bi-sliders"></i>
                            <span>Pengaturan Layanan AI</span>
                            <small>Segera</small>
                        </div>

                    </div>
                </details>



                {{-- 8. DATA MASTER --}}
                <details class="admin-nav-group"
                         name="admin-navigation"
                         {{ request()->routeIs('admin.literacy-domains.*', 'admin.question-topics.*', 'admin.question-groups.*') ? 'open' : '' }}>
                    <summary>
                        <i class="bi bi-database"></i>
                        <span>Data Master</span>
                        <i class="bi bi-chevron-down admin-nav-chevron"></i>
                    </summary>

                    <div class="admin-nav-submenu">
                        <a href="{{ route('admin.literacy-domains.index') }}"
                           class="admin-nav-link {{ request()->routeIs('admin.literacy-domains.*') ? 'active' : '' }}">
                            <i class="bi bi-grid"></i>
                            <span>Domain Literasi</span>
                        </a>
                        <div class="admin-nav-link">
                            <i class="bi bi-tags"></i>
                            <span>Kategori Buku</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Data Pengarang</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-patch-check"></i>
                            <span>Jenis Kontribusi</span>
                            <small>Segera</small>
                        </div>
                        <a href="{{ route('admin.question-topics.index') }}"
                           class="admin-nav-link {{ request()->routeIs('admin.question-topics.*') ? 'active' : '' }}">
                            <i class="bi bi-bookmark"></i>
                            <span>Topik Soal</span>
                        </a>
                        <a href="{{ route('admin.question-groups.index') }}"
                           class="admin-nav-link {{ request()->routeIs('admin.question-groups.*') ? 'active' : '' }}">
                            <i class="bi bi-collection"></i>
                            <span>Kelompok Soal</span>
                        </a>
                        <div class="admin-nav-link">
                            <i class="bi bi-geo-alt"></i>
                            <span>Data Kecamatan dan Desa</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-database"></i>
                            <span>Data Pendukung Lainnya</span>
                            <small>Segera</small>
                        </div>
                    </div>
                </details>


                {{-- 9. XP DAN PANGKAT LITERASI --}}
                <details class="admin-nav-group" name="admin-navigation">
                    <summary>
                        <i class="bi bi-lightning-charge"></i>
                        <span>XP dan Pangkat Literasi</span>
                        <i class="bi bi-chevron-down admin-nav-chevron"></i>
                    </summary>

                    <div class="admin-nav-submenu">
                        <div class="admin-nav-link">
                            <i class="bi bi-lightning-charge"></i>
                            <span>Konfigurasi Jalur XP</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-calculator"></i>
                            <span>Aturan Perolehan XP</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-bar-chart-steps"></i>
                            <span>Pengaturan Ambang XP</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-trophy"></i>
                            <span>Pengaturan Pangkat Literasi</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-receipt"></i>
                            <span>Riwayat Transaksi XP</span>
                            <small>Segera</small>
                        </div>
                    </div>
                </details>


                {{-- 10. ANALITIK DAN LAPORAN --}}
                <details class="admin-nav-group" name="admin-navigation">
                    <summary>
                        <i class="bi bi-graph-up"></i>
                        <span>Analitik dan Laporan</span>
                        <i class="bi bi-chevron-down admin-nav-chevron"></i>
                    </summary>

                    <div class="admin-nav-submenu">
                        <div class="admin-nav-link">
                            <i class="bi bi-people"></i>
                            <span>Statistik Anggota</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-book"></i>
                            <span>Statistik Perpustakaan</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-controller"></i>
                            <span>Statistik Aktivitas Literasi</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-journal-check"></i>
                            <span>Statistik Kontribusi dan Karya</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-chat-square-text"></i>
                            <span>Statistik Komunitas</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-pie-chart"></i>
                            <span>Analisis Domain Literasi</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-geo"></i>
                            <span>Analisis Wilayah Anggota</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>Ekspor Laporan</span>
                            <small>Segera</small>
                        </div>
                    </div>
                </details>


                {{-- 11. PENGGUNA DAN HAK AKSES --}}
                {{-- 11. PENGGUNA DAN HAK AKSES --}}
                <details class="admin-nav-group"
                        name="admin-navigation"
                        {{ request()->routeIs('admin.roles.*', 'admin.permissions.*') ? 'open' : '' }}>
                    <summary>
                        <i class="bi bi-shield-lock"></i>
                        <span>Pengguna dan Hak Akses</span>
                        <i class="bi bi-chevron-down admin-nav-chevron"></i>
                    </summary>

                    <div class="admin-nav-submenu">

                        <div class="admin-nav-link">
                            <i class="bi bi-person-gear"></i>
                            <span>Pengguna Admin</span>
                            <small>Segera</small>
                        </div>

                        <a href="{{ route('admin.roles.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                            <i class="bi bi-person-badge"></i>
                            <span>Manajemen Role</span>
                        </a>

                        <a href="{{ route('admin.permissions.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                            <i class="bi bi-shield-check"></i>
                            <span>Manajemen Permission</span>
                        </a>

                        <a href="{{ route('admin.modules.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.modules.*') ? 'active' : '' }}">
                            <i class="bi bi-grid-3x3-gap"></i>
                            <span>Manajemen Modul</span>
                        </a>

                        <div class="admin-nav-link">
                            <i class="bi bi-clipboard-data"></i>
                            <span>Riwayat Aktivitas Admin</span>
                            <small>Segera</small>
                        </div>

                    </div>
                </details>


                {{-- 12. PENGATURAN SISTEM --}}
                <details class="admin-nav-group" name="admin-navigation">
                    <summary>
                        <i class="bi bi-gear"></i>
                        <span>Pengaturan Sistem</span>
                        <i class="bi bi-chevron-down admin-nav-chevron"></i>
                    </summary>

                    <div class="admin-nav-submenu">
                        <div class="admin-nav-link">
                            <i class="bi bi-building"></i>
                            <span>Identitas PANGLIMA</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-sliders"></i>
                            <span>Pengaturan Umum</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-palette"></i>
                            <span>Pengaturan Tampilan</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-bell"></i>
                            <span>Pengaturan Notifikasi</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-plug"></i>
                            <span>Integrasi API</span>
                            <small>Segera</small>
                        </div>
                        <div class="admin-nav-link">
                            <i class="bi bi-shield-lock"></i>
                            <span>Pengaturan Keamanan</span>
                            <small>Segera</small>
                        </div>
                    </div>
                </details>

            </nav>
        </div>
    </details>
</aside>
