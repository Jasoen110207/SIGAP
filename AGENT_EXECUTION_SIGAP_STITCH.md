# AGENT TASK — Integrasi Redesign Landing Page SIGAP ke Laravel

## Tujuan
Eksekusi integrasi redesign landing page SIGAP dari hasil export Stitch ke proyek Laravel yang sudah berjalan. Kerjakan langsung pada source code proyek, bukan hanya memberi contoh atau instruksi. Pertahankan sistem dan fitur yang sudah ada.

## Konteks dan batasan utama
- SIGAP adalah aplikasi pelaporan/pengaduan layanan masyarakat.
- Landing page diarahkan ke desain civic-tech yang modern, jelas, human-friendly, aksesibel, dan tidak terlihat seperti template AI generik.
- **SIGAP tidak memiliki fitur pelacakan laporan publik. Jangan implementasikan, pertahankan, atau munculkan fitur pelacakan laporan.**
- File export Stitch tersedia sebagai `SIGAP_Stitch_NoTracking.html` (atau file export Stitch terkait yang ada di workspace). Gunakan file tersebut sebagai referensi visual/layout, bukan sebagai pengganti aplikasi Laravel.
- Jika file Stitch atau file source penting tidak tersedia, periksa workspace dan jelaskan file yang dibutuhkan; jangan mengarang isi atau route.

## Aturan keselamatan perubahan
1. Sebelum mengubah file, periksa struktur proyek, status Git (jika tersedia), route, controller, view, layout, asset, dan konfigurasi yang relevan.
2. Jangan menghapus, mengganti, atau merombak fitur lain yang tidak terkait dengan landing page.
3. Jangan mengubah schema database, migration, model, middleware, auth, atau logic pengaduan kecuali perubahan tersebut benar-benar diperlukan untuk integrasi dan telah dibuktikan. Utamakan tidak mengubahnya.
4. Jangan menimpa file secara membabi buta. Buat backup atau gunakan Git diff agar perubahan dapat ditinjau dan dipulihkan.
5. Jangan menghapus fitur atau komponen hanya karena tidak terlihat di landing page. Pertahankan fungsi backend yang sudah ada.
6. Jangan mengarang data statistik, jumlah laporan, kategori, capaian, alamat, nomor kontak, atau tautan. Gunakan sumber data yang sudah ada. Jika tidak tersedia, hilangkan elemen atau tampilkan placeholder yang jelas hanya jika sesuai.
7. Jangan menambahkan API key, secret, kredensial, atau isi `.env` ke file publik.
8. Jangan membuat HTML statis sebagai landing page final bila aplikasi menggunakan Blade. Implementasikan pada view Blade dan gunakan layout/komponen Laravel yang sesuai.
9. Hindari menambahkan dependency baru kecuali benar-benar diperlukan. Jika menambahkan, jelaskan alasan dan cara pemasangannya.
10. Jangan berhenti setelah memberikan rencana: lakukan perubahan, uji, dan laporkan hasil. Jika ada hambatan, selesaikan sebanyak mungkin dan sebutkan dengan spesifik.

## Tahap 1 — Audit proyek
Periksa:
- `routes/web.php` dan route yang berhubungan dengan landing page.
- Controller landing page serta sumber data yang dipakai view.
- View landing page dan layout Blade utama.
- Asset CSS, JavaScript, gambar, font, icon, dan pola komponen yang sudah digunakan.
- Fitur login, pengajuan laporan, kategori, informasi capaian/statistik, serta halaman lain yang terhubung dari landing page.
- Versi Laravel dan tooling frontend yang terpasang. Jangan berasumsi proyek memakai Vite, Tailwind, Bootstrap, atau versi tertentu tanpa memeriksa.

Catat route dan fitur yang harus tetap berfungsi sebelum perubahan.

## Tahap 2 — Pelajari desain Stitch
Gunakan export Stitch sebagai referensi. Pertahankan arah desain, hierarchy, spacing, visual, dan responsive behavior, namun adaptasikan ke pola Blade dan asset proyek.

Arah visual yang diinginkan:
- Civic-tech, bersih, profesional, ramah warga, dan dapat dipercaya.
- Primary teal: `#0F766E`.
- Navy: `#102A43`.
- Mint accent: `#CCFBF1`.
- Background putih dan slate sangat terang seperti `#F8FAFC`.
- Teks utama: `#0F172A`; teks sekunder: `#475569`; border: `#E2E8F0`.
- Gunakan typography yang mudah dibaca dan konsisten. Jika font referensi tidak tersedia atau memerlukan dependency, gunakan fallback yang sesuai.
- Icon konsisten (gunakan library yang telah ada; jangan membuat emoji sebagai pengganti ikon UI utama).
- Hindari excessive gradients, card berlebihan, dekorasi berlebihan, animasi yang mengganggu, dan jargon pemasaran generik.
- Utamakan mobile-first/responsive, kontras, focus state, dan reduced motion bila animasi digunakan.

## Tahap 3 — Scope landing page
Sesuaikan section yang relevan dari desain Stitch dengan data dan route aktual:
1. Navbar sederhana dan responsif. Link hanya ke section/route yang benar-benar ada. Login/masuk boleh ditampilkan jika route autentikasi memang tersedia.
2. Hero: headline dan deskripsi ringkas, CTA utama menuju formulir/halaman pengajuan laporan yang benar, serta ilustrasi atau visual relevan dari asset yang tersedia.
3. Informasi kategori layanan/pengaduan jika data kategori tersedia.
4. Penjelasan proses pengajuan laporan (langkah yang benar-benar sesuai dengan sistem).
5. Statistik atau capaian hanya jika data backend aktual tersedia. Jangan tampilkan angka palsu.
6. Informasi SIGAP/tentang atau FAQ jika memang sesuai dan informasinya dapat diverifikasi dari source.
7. Footer berisi informasi/tautan yang valid.

### Dilarang
- Fitur lacak/tracking laporan publik.
- CTA, link navbar, section, form, modal, FAQ, JS, atau footer yang mengarah ke fitur tracking.
- Link dummy, route yang tidak ada, data statistik palsu, dan tombol inert.
- Mengubah landing page menjadi dashboard admin.

## Tahap 4 — Implementasi Laravel
- Integrasikan desain ke view Blade yang benar, mengikuti layout dan struktur proyek.
- Gunakan route name aktual dari `routes/web.php`. Jangan menebak nama route.
- Pertahankan CSRF protection, validasi, auth/middleware, serta form action yang sudah ada.
- Gunakan Blade directives dan escaping yang benar untuk data dinamis (`{{ }}`); hindari output mentah kecuali memang aman dan diperlukan.
- Jika desain memakai asset, pindahkan/atur asset pada lokasi yang sesuai dengan struktur proyek, dan perbarui referensi asset.
- Jika proyek menggunakan Vite, sesuaikan entrypoint dan build tanpa mengganti tooling. Jika memakai CDN yang sudah ada, evaluasi apakah perlu dipertahankan dan hindari duplikasi CSS/JS.
- Jangan menyisipkan seluruh export Stitch ke Blade secara mentah jika itu menyebabkan konflik layout, script, style, atau asset.
- Pastikan section anchor, navigation mobile, tombol CTA, dan interaksi yang dipertahankan berfungsi.
- Hilangkan seluruh komponen tracking dari landing page dan script terkait, tetapi jangan menghapus fungsi backend lain yang tidak terkait.

## Tahap 5 — Pemeriksaan kualitas
Setelah perubahan:
1. Jalankan pemeriksaan route (misalnya `php artisan route:list`) dan pastikan route CTA/login yang dipakai benar.
2. Jalankan pemeriksaan syntax/compile yang tersedia. Gunakan perintah yang sesuai dengan proyek.
3. Jika tersedia, jalankan test suite yang relevan.
4. Periksa error log dan console/browser jika environment mendukung.
5. Verifikasi landing page pada desktop dan mobile/responsive widths.
6. Uji navbar, mobile menu, CTA pengajuan, login (jika tersedia), section anchor, dan footer links.
7. Pastikan tidak ada pelacakan laporan publik atau referensi tracking pada landing page.
8. Pastikan halaman dan fitur pengajuan laporan yang sudah ada tetap dapat diakses.
9. Periksa Git diff untuk memastikan tidak ada file sensitif, perubahan tidak relevan, atau penghapusan tak disengaja.

Jika browser preview/testing tidak tersedia, lakukan pemeriksaan statis dan nyatakan secara eksplisit bahwa verifikasi visual/browser belum dilakukan.

## Acceptance criteria
Integrasi dianggap selesai bila:
- Landing page Laravel mengikuti desain Stitch secara substansial.
- Tidak ada fitur tracking laporan publik atau referensi tracking pada UI landing page.
- CTA mengarah ke route pengajuan laporan yang valid.
- Data dinamis berasal dari sumber backend yang tersedia, bukan data fiktif.
- Navbar, footer, dan interaksi yang ada berfungsi serta tidak menggunakan link dummy.
- Responsive pada desktop dan mobile.
- Fitur backend dan halaman lain yang tidak terkait tetap terjaga.
- Tidak ada error syntax yang diketahui dari pemeriksaan yang dijalankan.

## Deliverables dan laporan akhir agent
Selesaikan perubahan pada workspace dan berikan laporan:
1. Ringkasan perubahan.
2. File yang dibuat, diubah, atau dihapus (dengan alasan untuk setiap file yang dihapus).
3. Route dan CTA yang digunakan.
4. Fitur yang dipertahankan dan yang tidak dimasukkan (tracking harus ditiadakan).
5. Test/check yang dijalankan serta hasilnya.
6. Isu yang belum terselesaikan dan alasannya.
7. Instruksi menjalankan/build aplikasi jika diperlukan.
8. Ringkasan diff atau perubahan penting agar pengguna dapat meninjau.

**Mulai dengan audit source code, lalu implementasikan, uji, dan laporkan. Jangan meminta pengguna mengulang informasi yang sudah tersedia di workspace.**
