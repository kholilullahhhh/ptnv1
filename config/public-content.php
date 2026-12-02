<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Public navigation
    |--------------------------------------------------------------------------
    | Satu sumber kebenaran untuk navbar dan footer. Semua tautan memakai
    | named route, bukan anchor section.
    */
    'navigation' => [
        ['label' => 'Beranda', 'route' => 'public.landing', 'active' => 'public.landing'],
        ['label' => 'Tentang', 'route' => 'public.about', 'active' => 'public.about'],
        ['label' => 'Harga Acuan', 'route' => 'public.pricing', 'active' => 'public.pricing'],
        ['label' => 'Ekosistem', 'route' => 'public.ecosystem', 'active' => 'public.ecosystem'],
        ['label' => 'Alur', 'route' => 'public.workflow', 'active' => 'public.workflow'],
        ['label' => 'Traceability', 'route' => 'public.traceability', 'active' => 'public.traceability'],
        ['label' => 'FAQ', 'route' => 'public.faq', 'active' => 'public.faq'],
    ],

    'about' => [
        'problems' => [
            [
                'icon' => 'ri-price-tag-3-line',
                'title' => 'Harga yang sulit dibandingkan',
                'text' => 'Pelaku di tingkat origin sering menghadapi informasi harga yang tersebar dan tidak memiliki konteks pasar global yang jelas.',
            ],
            [
                'icon' => 'ri-map-pin-2-line',
                'title' => 'Asal yang sulit diverifikasi',
                'text' => 'Data lahan, batas kebun, dan riwayat panen tidak selalu terdokumentasi, sehingga klaim asal sulit dipertanggungjawabkan.',
            ],
            [
                'icon' => 'ri-file-chart-line',
                'title' => 'Kualitas yang tidak terdokumentasi',
                'text' => 'Hasil pemeriksaan kualitas, grade, dan perpindahan lot sering tidak terhubung dengan transaksi yang terjadi.',
            ],
        ],
        'values' => [
            ['icon' => 'ri-eye-line', 'title' => 'Transparansi', 'text' => 'Informasi harga acuan, status verifikasi, dan jejak lot disajikan dengan label yang jelas.'],
            ['icon' => 'ri-shield-check-line', 'title' => 'Verifikasi', 'text' => 'Data lahan diperiksa melalui penugasan collector dan alur verifikasi yang tercatat.'],
            ['icon' => 'ri-route-line', 'title' => 'Keterlacakan', 'text' => 'Lahan, panen, lot, kualitas, stok, dan transaksi saling terhubung dalam satu sistem.'],
            ['icon' => 'ri-team-line', 'title' => 'Kolaborasi', 'text' => 'Setiap peran memiliki hak dan tanggung jawab yang jelas dalam rantai pasok.'],
        ],
    ],

    'pricing' => [
        'concepts' => [
            [
                'key' => 'global',
                'label' => 'Harga Acuan Global',
                'badge' => 'Indikatif',
                'icon' => 'ri-global-line',
                'text' => 'Referensi harga dari sumber data global. Digunakan untuk membaca arah pasar, bukan untuk menetapkan harga jual final.',
            ],
            [
                'key' => 'indicative',
                'label' => 'Harga Indikatif Lokal',
                'badge' => 'Perhitungan',
                'icon' => 'ri-calculator-line',
                'text' => 'Hasil konversi kurs dan komponen biaya yang dikonfigurasi. Angkanya bersifat estimasi dan dapat berubah.',
            ],
            [
                'key' => 'actual',
                'label' => 'Harga Transaksi Aktual',
                'badge' => 'Kesepakatan',
                'icon' => 'ri-handshake-line',
                'text' => 'Harga yang disepakati para pihak melalui penawaran dan kontrak. Dipengaruhi kualitas, volume, waktu, dan ketentuan dagang.',
            ],
        ],
        'factors' => [
            ['icon' => 'ri-award-line', 'title' => 'Kualitas & grade', 'text' => 'Skor inspeksi, kadar air, defect, dan cup notes memengaruhi nilai lot.'],
            ['icon' => 'ri-plant-line', 'title' => 'Varietas & origin', 'text' => 'Profil varietas dan daerah asal menjadi bagian dari identitas komoditas.'],
            ['icon' => 'ri-fire-line', 'title' => 'Metode proses', 'text' => 'Proses pascapanen yang berbeda menghasilkan karakter dan segmen pasar berbeda.'],
            ['icon' => 'ri-scales-3-line', 'title' => 'Volume & kontinuitas', 'text' => 'Kapasitas pasokan dan konsistensi pengiriman memengaruhi struktur perdagangan.'],
            ['icon' => 'ri-exchange-dollar-line', 'title' => 'Kurs & biaya', 'text' => 'Nilai tukar, biaya proses, distribusi, dan margin masuk ke perhitungan indikatif.'],
            ['icon' => 'ri-truck-line', 'title' => 'Permintaan & logistik', 'text' => 'Kondisi permintaan, waktu pengiriman, dan rantai distribusi memengaruhi negosiasi.'],
        ],
    ],

    'ecosystem' => [
        'roles' => [
            [
                'key' => 'farmer',
                'name' => 'Farmer / Petani',
                'icon' => 'ri-plant-line',
                'summary' => 'Pemasok awal komoditas dan pemilik data lahan.',
                'role' => 'Mendaftarkan lahan, mencatat panen, membentuk lot, dan mengajukan data untuk diverifikasi.',
                'responsibilities' => [
                    'Menjaga akurasi data lahan dan batas polygon.',
                    'Mencatat panen sesuai kondisi dan musim.',
                    'Menindaklanjuti status verifikasi atau revisi.',
                ],
                'rights' => [
                    'Melihat harga acuan dan data lahannya.',
                    'Mengelola lahan serta panen sesuai hak akses.',
                    'Melihat riwayat verifikasi dan transaksi yang melibatkan lahannya.',
                ],
                'benefits' => [
                    'Data asal dan batas lahan terdokumentasi.',
                    'Akses pasar melalui pengepul dan koperasi.',
                    'Riwayat panen serta penjualan lebih rapi.',
                ],
            ],
            [
                'key' => 'collector',
                'name' => 'Collector',
                'icon' => 'ri-user-search-line',
                'summary' => 'Petugas verifikasi lapangan, bukan pelaku transaksi.',
                'role' => 'Memeriksa data lahan, polygon, kondisi kebun, dan dokumentasi, lalu memberi rekomendasi verifikasi.',
                'responsibilities' => [
                    'Melakukan survei sesuai penugasan.',
                    'Mengunggah foto dan catatan pemeriksaan.',
                    'Menjaga independensi proses verifikasi.',
                ],
                'rights' => [
                    'Melihat lahan yang ditugaskan.',
                    'Mengirim hasil verifikasi lapangan.',
                    'Melihat riwayat tugas dan pemeriksaan.',
                ],
                'benefits' => [
                    'Tugas verifikasi lebih terstruktur.',
                    'Dokumentasi survei tersimpan rapi.',
                    'Batas peran jelas: verifikasi, bukan transaksi.',
                ],
                'note' => 'Collector tidak menetapkan harga dan tidak melakukan transaksi perdagangan.',
            ],
            [
                'key' => 'pengepul',
                'name' => 'Pengepul',
                'icon' => 'ri-truck-line',
                'summary' => 'Pengumpul dan pedagang kopi dari petani.',
                'role' => 'Membeli atau mengumpulkan kopi, mengelola stok, dan memasok koperasi melalui alur penawaran.',
                'responsibilities' => [
                    'Membuat penawaran dengan harga dan volume yang jelas.',
                    'Mencatat transaksi serta perpindahan stok.',
                    'Menjaga mutu dan asal lot yang diperdagangkan.',
                ],
                'rights' => [
                    'Melihat lot yang tersedia.',
                    'Mengelola penawaran dan pembelian sesuai akses.',
                    'Melihat stok serta transaksi yang melibatkannya.',
                ],
                'benefits' => [
                    'Pasokan lebih terstruktur.',
                    'Stok dan penjualan tercatat.',
                    'Hubungan dagang dengan koperasi lebih jelas.',
                ],
            ],
            [
                'key' => 'cooperative',
                'name' => 'Cooperative / Koperasi',
                'icon' => 'ri-community-line',
                'summary' => 'Konsolidator pasokan, kualitas, dan stok.',
                'role' => 'Mengonsolidasikan pasokan, menjaga standar kualitas, mengelola stok, dan melayani kebutuhan eksportir.',
                'responsibilities' => [
                    'Menjaga konsistensi kualitas pasokan.',
                    'Mengelola stok dan pemenuhan kontrak.',
                    'Menyiapkan penawaran untuk pembeli B2B.',
                ],
                'rights' => [
                    'Melihat pasokan dan stok.',
                    'Mengelola penawaran serta kontrak.',
                    'Mengakses laporan operasional sesuai peran.',
                ],
                'benefits' => [
                    'Pasokan terkonsolidasi.',
                    'Kualitas lebih terukur.',
                    'Akses ke pembeli B2B lebih terarah.',
                ],
            ],
            [
                'key' => 'exporter',
                'name' => 'Exporter / Eksportir',
                'icon' => 'ri-ship-2-line',
                'summary' => 'Pembeli B2B dan mitra ekspor.',
                'role' => 'Menyampaikan kebutuhan pasokan, menegosiasikan penawaran, menyepakati kontrak, dan memantau pemenuhan.',
                'responsibilities' => [
                    'Menjelaskan kebutuhan kualitas dan volume.',
                    'Mematuhi ketentuan kontrak dan pembayaran.',
                    'Melakukan konfirmasi penerimaan sesuai proses.',
                ],
                'rights' => [
                    'Melihat pasokan dan lot sesuai hak akses.',
                    'Mengelola penawaran serta kontrak.',
                    'Melihat informasi traceability yang tersedia.',
                ],
                'benefits' => [
                    'Asal pasokan lebih jelas.',
                    'Kualitas terdokumentasi.',
                    'Proses kontrak dan pembayaran terpantau.',
                ],
            ],
            [
                'key' => 'admin',
                'name' => 'Admin',
                'icon' => 'ri-shield-user-line',
                'summary' => 'Tata kelola sistem, pengguna, dan monitoring.',
                'role' => 'Mengelola konfigurasi, peran, master data, monitoring operasional, dan audit aktivitas.',
                'responsibilities' => [
                    'Menjaga konfigurasi dan hak akses.',
                    'Memantau operasional dan data master.',
                    'Menindaklanjuti catatan audit dan aktivitas.',
                ],
                'rights' => [
                    'Mengelola pengguna dan peran.',
                    'Mengelola data master.',
                    'Melihat monitoring serta laporan.',
                ],
                'benefits' => [
                    'Tata kelola terpusat.',
                    'Jejak aktivitas lebih terlihat.',
                    'Kontrol akses lebih terkendali.',
                ],
            ],
        ],
    ],

    'workflow' => [
        'phases' => [
            ['key' => 'origin', 'label' => 'Origin & Verifikasi', 'range' => '01–03'],
            ['key' => 'production', 'label' => 'Produksi & Kualitas', 'range' => '04–06'],
            ['key' => 'trade', 'label' => 'Perdagangan & Stok', 'range' => '07–09'],
            ['key' => 'contract', 'label' => 'Kontrak & Pemenuhan', 'range' => '10–14'],
        ],
        'steps' => [
            [
                'number' => '01',
                'phase' => 'origin',
                'icon' => 'ri-user-add-line',
                'title' => 'Registrasi petani',
                'description' => 'Petani membuat akun dan melengkapi profil sebagai dasar keterhubungan dengan lahan, panen, dan lot.',
                'detail' => 'Kelengkapan profil petani dapat diperiksa melalui status profil. Data pribadi tidak ditampilkan pada halaman publik.',
                'module' => 'Profil Petani',
            ],
            [
                'number' => '02',
                'phase' => 'origin',
                'icon' => 'ri-map-pin-add-line',
                'title' => 'Pendaftaran lahan',
                'description' => 'Lahan dicatat dan batas kebun digambar pada peta sebagai polygon.',
                'detail' => 'Luas, centroid, dan jumlah titik dihitung oleh server dari geometri. Data lahan memiliki status draft, submitted, verified, rejected, atau revision.',
                'module' => 'Lahan',
            ],
            [
                'number' => '03',
                'phase' => 'origin',
                'icon' => 'ri-shield-check-line',
                'title' => 'Verifikasi lahan oleh collector',
                'description' => 'Collector yang ditugaskan memeriksa data lahan, polygon, kondisi, dan dokumentasi lapangan.',
                'detail' => 'Hasil verifikasi disertai catatan dan foto. Keputusan dapat berupa approve, reject, atau request revision sesuai proses yang tersedia.',
                'module' => 'Verifikasi',
            ],
            [
                'number' => '04',
                'phase' => 'production',
                'icon' => 'ri-plant-line',
                'title' => 'Pencatatan hasil panen',
                'description' => 'Hasil panen dicatat per lahan, termasuk tanggal, musim, varietas, dan kuantitas.',
                'detail' => 'Catatan panen menjadi penghubung antara asal lahan dan lot yang akan diperdagangkan.',
                'module' => 'Panen',
            ],
            [
                'number' => '05',
                'phase' => 'production',
                'icon' => 'ri-archive-2-line',
                'title' => 'Pembentukan coffee lot',
                'description' => 'Panen dibentuk menjadi lot dengan kode, kuantitas, metode proses, dan status yang dapat dilacak.',
                'detail' => 'Lot menyimpan kaitan ke panen, lahan asal, varietas, grade, dan pemilik sehingga perpindahannya dapat dicatat.',
                'module' => 'Lot',
            ],
            [
                'number' => '06',
                'phase' => 'production',
                'icon' => 'ri-flask-line',
                'title' => 'Pemeriksaan kualitas & grading',
                'description' => 'Inspeksi mencatat skor, kadar air, jumlah defect, cup notes, dan grade.',
                'detail' => 'Hasil inspeksi menjadi referensi kualitas lot. Data ini dapat dilihat kembali pada halaman traceability sesuai hak akses.',
                'module' => 'Inspeksi',
            ],
            [
                'number' => '07',
                'phase' => 'trade',
                'icon' => 'ri-hand-coin-line',
                'title' => 'Penawaran pembelian oleh pengepul',
                'description' => 'Pengepul membuat penawaran atas lot yang tersedia dengan harga, kuantitas, dan masa berlaku.',
                'detail' => 'Penawaran memiliki arah purchase atau sale. Stok belum berubah sampai penawaran diterima.',
                'module' => 'Penawaran',
            ],
            [
                'number' => '08',
                'phase' => 'trade',
                'icon' => 'ri-exchange-dollar-line',
                'title' => 'Transaksi pengepul dengan koperasi',
                'description' => 'Penawaran yang diterima menghasilkan transaksi dan memperbarui perpindahan stok.',
                'detail' => 'Transaksi mencatat pihak penjual, pembeli, nilai, status, dan keterkaitan dengan penawaran atau kontrak.',
                'module' => 'Transaksi',
            ],
            [
                'number' => '09',
                'phase' => 'trade',
                'icon' => 'ri-store-3-line',
                'title' => 'Pengelolaan & pengolahan stok koperasi',
                'description' => 'Koperasi mengelola stok, konsolidasi pasokan, dan menyiapkan lot untuk kebutuhan pembeli.',
                'detail' => 'Inventory dan stock movement mencatat jumlah sebelum dan sesudah perpindahan, termasuk lot dan pemilik.',
                'module' => 'Stok',
            ],
            [
                'number' => '10',
                'phase' => 'contract',
                'icon' => 'ri-file-search-line',
                'title' => 'Permintaan pembelian dari eksportir',
                'description' => 'Eksportir menyampaikan kebutuhan pasokan yang kemudian ditindaklanjuti melalui penawaran.',
                'detail' => 'Saat ini kebutuhan pembelian direpresentasikan melalui modul penawaran dengan arah purchase. Modul RFQ terpisah belum tersedia.',
                'module' => 'Penawaran',
            ],
            [
                'number' => '11',
                'phase' => 'contract',
                'icon' => 'ri-discuss-line',
                'title' => 'Penawaran & negosiasi',
                'description' => 'Harga, volume, kualitas, dan masa berlaku dinegosiasikan sebelum kesepakatan.',
                'detail' => 'Status penawaran dapat berupa draft, pending, accepted, rejected, expired, atau cancelled.',
                'module' => 'Penawaran',
            ],
            [
                'number' => '12',
                'phase' => 'contract',
                'icon' => 'ri-file-paper-2-line',
                'title' => 'Kontrak perdagangan',
                'description' => 'Kesepakatan dituangkan dalam kontrak dengan kuantitas, harga, jangka waktu, dan ketentuan pembayaran.',
                'detail' => 'Status kontrak mencakup draft, active, partially fulfilled, fulfilled, cancelled, dan expired.',
                'module' => 'Kontrak',
            ],
            [
                'number' => '13',
                'phase' => 'contract',
                'icon' => 'ri-truck-line',
                'title' => 'Pengiriman kopi',
                'description' => 'Pemenuhan kontrak diikuti perpindahan lot dan pembaruan status pengiriman.',
                'detail' => 'Status lot dan stock movement mencatat perpindahan. Modul shipment terpisah belum tersedia, sehingga pengiriman mengikuti status lot dan kontrak.',
                'module' => 'Lot & Stok',
            ],
            [
                'number' => '14',
                'phase' => 'contract',
                'icon' => 'ri-check-double-line',
                'title' => 'Konfirmasi penerimaan & pembayaran',
                'description' => 'Penerimaan dan pembayaran dicatat, dikonfirmasi, lalu menjadi bagian dari riwayat transaksi.',
                'detail' => 'Pembayaran memiliki status dan waktu konfirmasi. Transaksi yang selesai dapat ditelusuri kembali ke lot dan asal lahan.',
                'module' => 'Pembayaran',
            ],
        ],
        'note' => 'Alur ini mengikuti modul yang tersedia di sistem. Tahapan RFQ dan shipment belum menjadi modul terpisah; keduanya direpresentasikan melalui penawaran, status lot, kontrak, dan pembayaran.',
    ],

    'traceability' => [
        'pillars' => [
            ['icon' => 'ri-map-pin-line', 'title' => 'Asal terverifikasi', 'text' => 'Lahan memiliki kode, batas polygon, luas terhitung, dan status verifikasi.'],
            ['icon' => 'ri-flask-line', 'title' => 'Kualitas terdokumentasi', 'text' => 'Inspeksi mencatat skor, grade, kadar air, defect, dan cup notes.'],
            ['icon' => 'ri-exchange-box-line', 'title' => 'Perpindahan tercatat', 'text' => 'Stock movement menghubungkan lot dengan perubahan jumlah dan pemilik.'],
            ['icon' => 'ri-file-shield-line', 'title' => 'Transaksi dapat ditelusuri', 'text' => 'Penawaran, kontrak, transaksi, dan pembayaran saling terhubung.'],
        ],
        'stages' => [
            ['key' => 'origin', 'label' => 'Asal lahan', 'icon' => 'ri-map-pin-2-line', 'description' => 'Data lahan dan status verifikasi.'],
            ['key' => 'harvest', 'label' => 'Panen', 'icon' => 'ri-plant-line', 'description' => 'Tanggal, musim, dan kuantitas panen.'],
            ['key' => 'lot', 'label' => 'Coffee lot', 'icon' => 'ri-archive-2-line', 'description' => 'Identitas, proses, dan status lot.'],
            ['key' => 'quality', 'label' => 'Kualitas', 'icon' => 'ri-flask-line', 'description' => 'Hasil inspeksi dan grade.'],
            ['key' => 'stock', 'label' => 'Perpindahan stok', 'icon' => 'ri-exchange-box-line', 'description' => 'Pergerakan jumlah dan pemilik.'],
            ['key' => 'trade', 'label' => 'Perdagangan', 'icon' => 'ri-hand-coin-line', 'description' => 'Penawaran, kontrak, dan transaksi.'],
            ['key' => 'payment', 'label' => 'Pembayaran', 'icon' => 'ri-secure-payment-line', 'description' => 'Status dan konfirmasi pembayaran.'],
        ],
    ],

    'faq' => [
        'categories' => [
            ['key' => 'umum', 'label' => 'Umum'],
            ['key' => 'petani', 'label' => 'Petani'],
            ['key' => 'pengepul', 'label' => 'Pengepul'],
            ['key' => 'collector', 'label' => 'Collector'],
            ['key' => 'koperasi', 'label' => 'Koperasi'],
            ['key' => 'eksportir', 'label' => 'Eksportir'],
            ['key' => 'harga', 'label' => 'Harga Acuan'],
            ['key' => 'transaksi', 'label' => 'Transaksi & Pembayaran'],
            ['key' => 'traceability', 'label' => 'Traceability'],
            ['key' => 'keamanan', 'label' => 'Keamanan Data'],
        ],
        'items' => [
            ['category' => 'umum', 'question' => 'Apa itu COFTRACE?', 'answer' => 'COFTRACE adalah platform B2B perdagangan dan manajemen rantai pasok kopi. Platform menghubungkan petani, collector, pengepul, koperasi, eksportir, dan admin melalui data lahan, verifikasi, harga acuan, kualitas, stok, transaksi, dan traceability.'],
            ['category' => 'umum', 'question' => 'Apakah COFTRACE merupakan toko kopi retail?', 'answer' => 'Bukan. COFTRACE berfokus pada perdagangan B2B dan pengelolaan rantai pasok, bukan penjualan eceran kepada konsumen akhir.'],
            ['category' => 'umum', 'question' => 'Siapa saja yang dapat menggunakan platform?', 'answer' => 'Enam peran utama: petani, collector, pengepul, koperasi, eksportir, dan admin. Setiap peran memiliki hak akses yang diatur melalui konfigurasi peran dan menu.'],
            ['category' => 'umum', 'question' => 'Apakah data demo ditampilkan sebagai data nyata?', 'answer' => 'Tidak. Data yang berasal dari lingkungan demo atau simulasi diberi label DEMO atau SIMULASI. Halaman publik juga tidak menampilkan data pribadi dan hanya menampilkan informasi yang relevan untuk pemahaman alur.'],

            ['category' => 'petani', 'question' => 'Bagaimana cara mendaftar sebagai petani?', 'answer' => 'Gunakan halaman registrasi apabila pendaftaran publik diaktifkan. Setelah akun dibuat, lengkapi profil petani sebelum mencatat lahan dan panen.'],
            ['category' => 'petani', 'question' => 'Bagaimana cara mencatat lahan?', 'answer' => 'Buka modul Lahan, lalu gambar batas kebun pada peta. Sistem menyimpan polygon, menghitung luas dan centroid, serta menyimpan status verifikasi lahan.'],
            ['category' => 'petani', 'question' => 'Apakah luas lahan boleh diisi manual?', 'answer' => 'Luas utama dihitung dari polygon oleh server. Nilai manual hanya digunakan sebagai fallback ketika boundary belum tersedia dan tetap melewati validasi. Nilai yang dikirim dari browser tidak dipercaya sebagai luas final.'],
            ['category' => 'petani', 'question' => 'Apa arti status lahan?', 'answer' => 'Status draft dan submitted berwarna kuning, verified hijau, rejected merah, dan revision oranye. Status menunjukkan posisi lahan dalam proses verifikasi.'],
            ['category' => 'petani', 'question' => 'Apakah data lahan dapat diperbarui?', 'answer' => 'Ya, selama pengguna memiliki hak akses dan kepemilikan yang sesuai. Perubahan boundary akan menghitung ulang luas dan mencatat riwayat perubahan.'],

            ['category' => 'pengepul', 'question' => 'Apa peran pengepul?', 'answer' => 'Pengepul mengumpulkan atau membeli kopi dari petani, mengelola stok, dan memasok koperasi melalui alur penawaran dan transaksi.'],
            ['category' => 'pengepul', 'question' => 'Bagaimana membuat penawaran?', 'answer' => 'Gunakan modul Penawaran, pilih lot yang tersedia, tentukan arah purchase atau sale, kuantitas, harga, dan masa berlaku.'],
            ['category' => 'pengepul', 'question' => 'Apakah penawaran langsung mengubah stok?', 'answer' => 'Tidak. Stok berubah ketika penawaran diterima dan transaksi terbentuk sesuai proses yang tersedia.'],
            ['category' => 'pengepul', 'question' => 'Bagaimana stok dipantau?', 'answer' => 'Stok dan perpindahannya dicatat melalui inventory dan stock movement. Setiap pergerakan menyimpan jumlah sebelum dan sesudah perubahan.'],

            ['category' => 'collector', 'question' => 'Apa tugas collector?', 'answer' => 'Collector melakukan verifikasi lapangan atas data lahan yang ditugaskan. Collector bukan pelaku transaksi dan tidak menetapkan harga.'],
            ['category' => 'collector', 'question' => 'Bagaimana collector mendapatkan tugas?', 'answer' => 'Admin membuat penugasan collector untuk lahan tertentu. Collector hanya dapat mengakses lahan yang ditugaskan sesuai hak akses.'],
            ['category' => 'collector', 'question' => 'Apa yang diperiksa saat verifikasi?', 'answer' => 'Data lahan, batas polygon, kondisi kebun, dokumentasi foto, dan catatan lapangan. Hasilnya dapat berupa persetujuan, penolakan, atau permintaan revisi.'],
            ['category' => 'collector', 'question' => 'Apakah collector dapat mengubah harga?', 'answer' => 'Tidak. Peran collector dibatasi pada verifikasi data dan kondisi lahan.'],

            ['category' => 'koperasi', 'question' => 'Apa peran koperasi?', 'answer' => 'Koperasi mengonsolidasikan pasokan, menjaga standar kualitas, mengelola stok, dan melayani kebutuhan pembeli seperti eksportir.'],
            ['category' => 'koperasi', 'question' => 'Apakah koperasi dapat membeli dari pengepul?', 'answer' => 'Ya, melalui alur penawaran dan transaksi yang tersedia. Setiap transaksi mencatat pihak, nilai, status, dan perpindahan stok.'],
            ['category' => 'koperasi', 'question' => 'Bagaimana koperasi mengelola stok?', 'answer' => 'Stok dikelola melalui inventory dan stock movement. Perubahan jumlah, lot, dan pemilik dapat ditelusuri.'],
            ['category' => 'koperasi', 'question' => 'Bagaimana koperasi menangani kontrak?', 'answer' => 'Kontrak mencatat kuantitas, harga, jangka waktu, dan ketentuan pembayaran. Status kontrak menunjukkan progres pemenuhan.'],

            ['category' => 'eksportir', 'question' => 'Apa peran eksportir?', 'answer' => 'Eksportir adalah pembeli B2B yang menyampaikan kebutuhan pasokan, menegosiasikan penawaran, menyepakati kontrak, dan memantau pemenuhan.'],
            ['category' => 'eksportir', 'question' => 'Bagaimana eksportir mengajukan permintaan?', 'answer' => 'Saat ini kebutuhan pembelian direpresentasikan melalui modul penawaran dengan arah purchase. Modul RFQ terpisah belum tersedia sebagai modul mandiri.'],
            ['category' => 'eksportir', 'question' => 'Bagaimana eksportir melihat traceability?', 'answer' => 'Informasi lot, asal lahan, panen, inspeksi, stok, kontrak, dan pembayaran dapat dilihat sesuai hak akses. Halaman publik hanya menampilkan contoh terbatas tanpa data pribadi.'],
            ['category' => 'eksportir', 'question' => 'Apakah eksportir dapat melihat data pribadi petani?', 'answer' => 'Tidak. Akses data dibatasi oleh peran dan kebutuhan operasional. Data pribadi seperti NIK, rekening, dan kontak tidak ditampilkan pada halaman publik.'],

            ['category' => 'harga', 'question' => 'Apa itu harga acuan global?', 'answer' => 'Harga acuan global adalah referensi indikatif dari sumber data yang tersedia. Harga ini digunakan untuk membaca arah pasar dan bukan harga transaksi final.'],
            ['category' => 'harga', 'question' => 'Apa bedanya harga acuan, harga indikatif lokal, dan harga transaksi?', 'answer' => 'Harga acuan global adalah referensi pasar. Harga indikatif lokal adalah hasil konversi kurs dan komponen biaya. Harga transaksi aktual adalah kesepakatan para pihak melalui penawaran dan kontrak.'],
            ['category' => 'harga', 'question' => 'Bagaimana kurs digunakan?', 'answer' => 'Kurs terbaru yang tercatat digunakan untuk mengonversi harga acuan ke mata uang target. Kurs dapat berubah dan nilai konversi bukan jaminan harga final.'],
            ['category' => 'harga', 'question' => 'Apakah harga ditampilkan secara real-time?', 'answer' => 'Hanya jika integrasi sumber data tersedia. Jika data berasal dari input manual atau simulasi, halaman akan menampilkan label sumber dan waktu pembaruan yang sesuai.'],
            ['category' => 'harga', 'question' => 'Faktor apa yang memengaruhi harga kopi?', 'answer' => 'Kualitas dan grade, varietas, origin, metode proses, volume, kurs, biaya logistik, permintaan pasar, dan ketentuan perdagangan.'],

            ['category' => 'transaksi', 'question' => 'Bagaimana transaksi terbentuk?', 'answer' => 'Transaksi terbentuk ketika penawaran diterima sesuai proses. Sistem mencatat pihak, nilai, status, dan perpindahan stok yang terkait.'],
            ['category' => 'transaksi', 'question' => 'Apa saja status kontrak?', 'answer' => 'Status kontrak mencakup draft, active, partially fulfilled, fulfilled, cancelled, dan expired.'],
            ['category' => 'transaksi', 'question' => 'Bagaimana pembayaran dikonfirmasi?', 'answer' => 'Pembayaran dicatat melalui modul pembayaran, lalu dikonfirmasi oleh pihak yang berwenang. Waktu konfirmasi dan status pembayaran tersimpan.'],
            ['category' => 'transaksi', 'question' => 'Apakah pembayaran dilakukan otomatis?', 'answer' => 'Tidak. Sistem mencatat dan mengonfirmasi pembayaran sesuai proses yang tersedia, bukan memproses transfer dana secara otomatis.'],
            ['category' => 'transaksi', 'question' => 'Apakah semua transaksi dapat dilihat publik?', 'answer' => 'Tidak. Halaman publik hanya menampilkan informasi terbatas untuk ilustrasi traceability. Detail transaksi dan data pihak terkait dibatasi oleh hak akses.'],

            ['category' => 'traceability', 'question' => 'Apa itu traceability di COFTRACE?', 'answer' => 'Traceability adalah kemampuan melacak asal, proses, kualitas, perpindahan stok, dan transaksi yang terkait dengan sebuah lot kopi.'],
            ['category' => 'traceability', 'question' => 'Apa saja yang dapat dilacak?', 'answer' => 'Lahan dan status verifikasi, panen, identitas lot, hasil inspeksi kualitas, perpindahan stok, penawaran, kontrak, transaksi, dan pembayaran sesuai data yang tersedia.'],
            ['category' => 'traceability', 'question' => 'Apakah COFTRACE menggunakan blockchain?', 'answer' => 'Tidak. COFTRACE mencatat data dan audit trail pada database aplikasi. Platform tidak mengklaim penggunaan blockchain tanpa implementasi yang sesuai.'],
            ['category' => 'traceability', 'question' => 'Apakah halaman traceability publik menampilkan data pribadi?', 'answer' => 'Tidak. Halaman publik hanya menampilkan contoh data yang relevan dan tidak menampilkan identitas pribadi seperti NIK, rekening, atau kontak.'],
            ['category' => 'traceability', 'question' => 'Bagaimana data demo ditandai?', 'answer' => 'Data dari lingkungan demo diberi label DEMO atau SIMULASI agar tidak disalahartikan sebagai data produksi nyata.'],

            ['category' => 'keamanan', 'question' => 'Siapa yang dapat mengakses data?', 'answer' => 'Akses diatur melalui peran, menu, kepemilikan data, dan penugasan collector. Pengguna hanya dapat membuka data yang diizinkan.'],
            ['category' => 'keamanan', 'question' => 'Apakah ada audit trail?', 'answer' => 'Ya. Perubahan data tertentu dicatat melalui mekanisme activity log sehingga dapat ditelusuri kembali.'],
            ['category' => 'keamanan', 'question' => 'Bagaimana data pribadi dilindungi?', 'answer' => 'Data pribadi dibatasi pada pengguna berwenang dan tidak ditampilkan pada halaman publik. Halaman traceability menggunakan data yang sudah disamarkan.'],
            ['category' => 'keamanan', 'question' => 'Bagaimana melaporkan masalah atau kebutuhan bantuan?', 'answer' => 'Gunakan kanal kontak yang tersedia atau hubungi admin melalui halaman masuk. Jangan membagikan kata sandi atau kredensial kepada pihak lain.'],
        ],
    ],
];
