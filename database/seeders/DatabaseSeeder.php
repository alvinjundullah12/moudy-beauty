<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\DesignReference;
use App\Models\Payment;
use App\Models\SalonSetting;
use App\Models\ScheduleSlot;
use App\Models\Testimonial;
use App\Models\Treatment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $dMinus12 = Carbon::now('Asia/Jakarta')->subDays(12)->toDateString();
        $dMinus9 = Carbon::now('Asia/Jakarta')->subDays(9)->toDateString();
        $dMinus6 = Carbon::now('Asia/Jakarta')->subDays(6)->toDateString();
        $dMinus4 = Carbon::now('Asia/Jakarta')->subDays(4)->toDateString();
        $dMinus2 = Carbon::now('Asia/Jakarta')->subDays(2)->toDateString();
        $dMinus1 = Carbon::now('Asia/Jakarta')->subDay()->toDateString();
        $dPlus1 = Carbon::now('Asia/Jakarta')->addDay()->toDateString();
        $dPlus2 = Carbon::now('Asia/Jakarta')->addDays(2)->toDateString();
        $dPlus4 = Carbon::now('Asia/Jakarta')->addDays(4)->toDateString();

        // 1. Users
        $usersData = [
            [
                'name' => 'Ayunda Putri',
                'email' => 'admin@moudibeauty.id',
                'phone' => '0812-8890-2410',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'notes' => 'Founder & Lead Nail Artist Moudi Beauty',
            ],
            [
                'name' => 'Nadia Larasati',
                'email' => 'nadia.sari@email.com',
                'phone' => '0813-8421-9034',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'notes' => 'Pelanggan setia — suka warna berry sheer & french minimalis',
            ],
            [
                'name' => 'Rania Dewi',
                'email' => 'rania.dewi@email.com',
                'phone' => '0857-1190-4421',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'notes' => 'Preferensi eyelash wispy natural lentik C-curl',
            ],
            [
                'name' => 'Salsabila Putri',
                'email' => 'salsa.putri@email.com',
                'phone' => '0821-9088-3312',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'notes' => 'Booking paket Home Treatment Wedding (Hotel Gran Mahakam)',
            ],
            [
                'name' => 'Clara Wijaya',
                'email' => 'clara.wijaya@email.com',
                'phone' => '0812-7761-0029',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'notes' => 'Alergi lem berat, selalu gunakan lem sensitive organic',
            ],
            [
                'name' => 'Dinda Pratiwi',
                'email' => 'dinda.pratiwi@email.com',
                'phone' => '0878-5512-6740',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'notes' => 'Rutin pedicure spa setiap bulan',
            ],
        ];

        $users = [];
        foreach ($usersData as $u) {
            $users[$u['email']] = User::create($u);
        }

        // 2. Treatments
        $treatmentsData = [
            [
                'slug' => 'signature-russian-manicure-gel',
                'name' => 'Signature Russian Manicure & Gel Polish',
                'category' => 'nails',
                'badge_label' => 'Terlaris',
                'price' => 165000,
                'duration_minutes' => 75,
                'short_description' => 'Pembersihan kutikula presisi tinggi dengan gel polish Jepang premium berkilau tahan hingga 4 minggu.',
                'description' => 'Perawatan kuku khas Moudi Beauty menggunakan teknik dry Russian manicure agar area kutikula tampak sangat rapi dan bersih. Dilanjutkan dengan base penguat kuku serta pilihan lebih dari 180 warna gel polish bebas toksin.',
                'ritual_steps' => [
                    ['step' => '01 · Konsultasi & Sanitasi', 'detail' => 'Analisis kondisi lempeng kuku serta sterilisasi tangan menggunakan mist antiseptik botanical.'],
                    ['step' => '02 · Presisi Russian Cuticle Care', 'detail' => 'Pembentukan ujung kuku dan pembersihan kutikula kering secara lembut dengan alat autoclave steril.'],
                    ['step' => '03 · Base Strengthening & Gel Polish', 'detail' => 'Aplikasi builder base tipis agar kuku tidak mudah patah, diikuti 2 lapis warna pilihan dan curing LED.'],
                    ['step' => '04 · Cuticle Oil & Hand Massage', 'detail' => 'Finishing top coat kaca mengilap, serum kutikula almond-rose, dan pijat relaksasi tangan.'],
                ],
                'inclusions' => ['Garansi perbaikan 5 hari', 'Pilihan 180+ warna gel Jepang & Korea', 'Alat steril autoclave individu', 'Complimentary rose tea hangat'],
                'image_url' => '/images/treatment-nail-art.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'couture-custom-nail-art',
                'name' => 'Couture Custom Nail Art (10 Jari)',
                'category' => 'nails',
                'badge_label' => 'Signature Art',
                'price' => 245000,
                'duration_minutes' => 90,
                'short_description' => 'Desain nail art eksklusif mulai dari Minimalist, French, Chrome, Cat-Eye, Marble hingga 3D Flower.',
                'description' => 'Ekspresikan gaya personal Anda dengan layanan nail art penuh pada 10 jari. Anda dapat memilih referensi dari Katalog Moudi Beauty atau membawa foto inspirasi sendiri untuk disesuaikan dengan bentuk jari Anda.',
                'ritual_steps' => [
                    ['step' => '01 · Kurasi Referensi & Warna', 'detail' => 'Pemilihan palet warna, aksen chrome/glitter, dan penyesuaian desain pada bentuk kuku.'],
                    ['step' => '02 · Prep & Russian Manicure', 'detail' => 'Pembersihan kutikula menyeluruh dan pembentukan kuku almond, coffin, square, atau oval.'],
                    ['step' => '03 · Hand-Painted Art & Layering', 'detail' => 'Pengerjaan detail lukis tangan, gradasi ombre, marble, atau ornamen mutiara mikro.'],
                    ['step' => '04 · Gloss Sealing & Nutrisi', 'detail' => 'Penguncian desain dengan ultra-shine top coat anti gores dan minyak kutikula.'],
                ],
                'inclusions' => ['Termasuk Manicure & Gel Base', 'Bebas pilih motif dari katalog atau custom', 'Aksen mutiara / foil / cat-eye pilihan', 'Garansi perbaikan 7 hari'],
                'image_url' => '/images/gallery-berry.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'soft-gel-nail-extension',
                'name' => 'Soft Gel Nail Extension + Color',
                'category' => 'nails',
                'badge_label' => 'Natural Length',
                'price' => 295000,
                'duration_minutes' => 105,
                'short_description' => 'Sambung kuku soft gel ultra-ringan yang lentur, tampak natural, dan nyaman untuk aktivitas harian.',
                'description' => 'Menggunakan tip soft gel premium yang tidak membuat kuku terasa tebal atau berat. Ideal untuk memperindah kuku pendek sebelum acara spesial, wisuda, atau liburan.',
                'ritual_steps' => [
                    ['step' => '01 · Fitting Ukuran Tip', 'detail' => 'Pengukuran presisi pada tiap jari dan penentuan panjang serta bentuk kuku ideal.'],
                    ['step' => '02 · Nail Prep & Cuticle Care', 'detail' => 'Pembersihan kutikula lembut dan aplikasi primer non-acid agar kuku asli tetap sehat.'],
                    ['step' => '03 · Pemasangan Soft Gel Extension', 'detail' => 'Rekat penuh menggunakan gel khusus tanpa celah udara sehingga tahan lama dan anti jamur.'],
                    ['step' => '04 · Color Coating & Finishing', 'detail' => 'Poles warna gel pilihan dengan top coat gloss atau velvety matte.'],
                ],
                'inclusions' => ['Soft gel tip ringan & bebas bau tajam', 'Termasuk 1 warna gel polish solid', 'Bisa ditambah upgrade nail art', 'Steril & aman untuk kuku sensitif'],
                'image_url' => '/images/treatment-nail-art.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'royal-botanical-pedicure-spa',
                'name' => 'Royal Botanical Pedicure Spa & Gel',
                'category' => 'nails',
                'badge_label' => 'Relaksasi',
                'price' => 215000,
                'duration_minutes' => 85,
                'short_description' => 'Rendam kaki kelopak mawar, eksfoliasi tumit lembut, pijat aromaterapi, dan gel polish berkilau.',
                'description' => 'Manjakan kaki lelah Anda dengan ritual pedicure spa lengkap. Menghilangkan kulit mati di area tumit, merapikan kuku kaki secara higienis, serta memberi warna gel yang awet berminggu-minggu.',
                'ritual_steps' => [
                    ['step' => '01 · Warm Rose Petal Foot Soak', 'detail' => 'Perendaman kaki dengan garam mineral hangat dan minyak esensial mawar menenangkan.'],
                    ['step' => '02 · Callus Smoothing & Cuticle Care', 'detail' => 'Eksfoliasi tumit dan scrub gula organik diikuti pembersihan kuku kaki.'],
                    ['step' => '03 · Gel Polish Application', 'detail' => 'Aplikasi warna gel pilihan dengan lampu LED cepat kering tanpa takut tergores sandal.'],
                    ['step' => '04 · Masker Kaki & Pijat Refleksi', 'detail' => 'Aplikasi krim pelembap hangat dan pijat ringan pada betis serta telapak kaki.'],
                ],
                'inclusions' => ['Scrub & masker kaki botanical organik', 'Termasuk gel polish warna solid', 'Handuk hangat & sandal spa higienis', 'Teh hangat / infused water'],
                'image_url' => '/images/treatment-spa.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'wispy-natural-eyelash-extension',
                'name' => 'Wispy Natural Eyelash Extension',
                'category' => 'lashes',
                'badge_label' => 'Best Seller',
                'price' => 235000,
                'duration_minutes' => 90,
                'short_description' => 'Bulu mata sambung serat sutra ultra-halus dengan efek wispy lentik natural tanpa rasa mengganjal.',
                'description' => 'Dirancang khusus mengikuti lengkung kelopak mata Asia agar tatapan mata terlihat lebih terbuka, manis, dan tetap natural untuk ke kantor maupun acara kasual.',
                'ritual_steps' => [
                    ['step' => '01 · Eye Mapping & Konsultasi', 'detail' => 'Pemetaan bentuk mata untuk menentukan curl (J/C/CC/D), panjang, dan gaya wispy ideal.'],
                    ['step' => '02 · Lash Bath & Protein Removal', 'detail' => 'Pembersihan bulu mata asli dengan foam lembut bebas minyak agar daya rekat maksimal.'],
                    ['step' => '03 · Isolasi & Pemasangan 1-on-1', 'detail' => 'Setiap helai dipasang presisi dengan lem hypoallergenic rendah uap tanpa menyentuh kulit kelopak.'],
                    ['step' => '04 · Nano Mist & Lash Brushing', 'detail' => 'Pengeringan lembut dengan nano mist agar tidak perih serta penyisiran akhir.'],
                ],
                'inclusions' => ['Serat cashmere silk ultra-ringan', 'Lem medical-grade ramah mata sensitif', 'Gratis spoolie brush + panduan aftercare', 'Garansi retouch ringan 3 hari'],
                'image_url' => '/images/treatment-eyelash.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'russian-volume-eyelash-extension',
                'name' => 'Russian Soft Volume Eyelash',
                'category' => 'lashes',
                'badge_label' => 'Glam Look',
                'price' => 315000,
                'duration_minutes' => 110,
                'short_description' => 'Tampilan bulu mata penuh, lembut, dan dramatis dengan teknik handmade fan 3D–5D super ringan.',
                'description' => 'Pilihan sempurna untuk Anda yang menginginkan efek eyeliner alami dan volume penuh tanpa perlu maskara. Setiap fan dirangkai manual oleh lash artist bersertifikat.',
                'ritual_steps' => [
                    ['step' => '01 · Custom Volume Mapping', 'detail' => 'Analisis kekuatan bulu mata asli untuk menentukan bobot fan yang aman dan tahan lama.'],
                    ['step' => '02 · Deep Lash Cleansing', 'detail' => 'Pembersihan menyeluruh menggunakan sampo bulu mata pH seimbang dan primer.'],
                    ['step' => '03 · Handmade Fan Application', 'detail' => 'Pemasangan fan 3D–5D secara merata dengan jarak aman dari akar kelopak.'],
                    ['step' => '04 · Sealing & Styling Check', 'detail' => 'Aplikasi bonder tahan lembap sehingga bulu mata awet 4–5 minggu.'],
                ],
                'inclusions' => ['Handmade cashmere fan 0.05 mm', 'Super bonder anti-lembap', 'Gratis spoolie & eye patch kolagen', 'Nyaman dipakai tidur & berwudhu'],
                'image_url' => '/images/treatment-eyelash.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'keratin-lash-lift-tint',
                'name' => 'Keratin Lash Lift & Tint',
                'category' => 'lashes',
                'badge_label' => 'No Extension',
                'price' => 185000,
                'duration_minutes' => 60,
                'short_description' => 'Melentikkan dan menghitamkan bulu mata asli Anda dengan serum keratin menutrisi, tahan 6–8 minggu.',
                'description' => 'Solusi praktis bagi Anda yang menyukai tampilan effortless tanpa ekstensi. Bulu mata asli diangkat dari akar, diwarnai hitam lembut, lalu diperkaya vitamin keratin.',
                'ritual_steps' => [
                    ['step' => '01 · Pembersihan & Pemilihan Shield', 'detail' => 'Pemilihan silikon shield sesuai panjang bulu mata asli untuk lengkungan natural.'],
                    ['step' => '02 · Lifting & Setting Lotion', 'detail' => 'Proses pelentikan lembut bebas amonia yang menjaga elastisitas helaian.'],
                    ['step' => '03 · Botanical Black Tint', 'detail' => 'Pewarnaan hitam pekat aman untuk mata agar bulu mata tampak lebih tebal.'],
                    ['step' => '04 · Keratin Infusion', 'detail' => 'Pelapisan serum keratin dan peptida untuk kilau sehat serta mencegah kerontokan.'],
                ],
                'inclusions' => ['Serum keratin & peptida Eropa', 'Bebas rasa berat, mudah dibersihkan', 'Hasil tahan 6–8 minggu', 'Termasuk eye patch hidrasi'],
                'image_url' => '/images/treatment-eyelash.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'eyelash-retouch-2-3-minggu',
                'name' => 'Eyelash Extension Retouch (2–3 Minggu)',
                'category' => 'lashes',
                'badge_label' => 'Maintenance',
                'price' => 145000,
                'duration_minutes' => 60,
                'short_description' => 'Isi ulang celah bulu mata sambung yang mulai tumbuh agar kembali rapi dan penuh seperti baru.',
                'description' => 'Khusus untuk sisa pemasangan minimal 50% dalam rentang 14–21 hari. Bulu mata yang sudah tumbuh terlalu jauh dilepas lembut dan diganti dengan helai baru.',
                'ritual_steps' => [
                    ['step' => '01 · Evaluasi & Lash Bath', 'detail' => 'Pembersihan sisa minyak harian dan pengecekan bulu mata yang sudah tumbuh jauh.'],
                    ['step' => '02 · Outgrown Removal', 'detail' => 'Pelepasan mekanis halus pada helai yang miring tanpa menarik bulu mata asli.'],
                    ['step' => '03 · Refill Presisi', 'detail' => 'Pengisian kembali bagian kosong mengikuti gaya dan panjang pemasangan awal.'],
                    ['step' => '04 · Final Brushing & Bonder', 'detail' => 'Penguncian lem dan penyisiran agar simetris kanan-kiri.'],
                ],
                'inclusions' => ['Termasuk lash bath gratis', 'Menjaga keawetan bulu mata asli', 'Durasi cepat 60 menit'],
                'image_url' => '/images/treatment-eyelash.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'gentle-removal-nails-lashes',
                'name' => 'Gentle Removal (Gel Nails / Eyelash)',
                'category' => 'additional',
                'badge_label' => 'Additional',
                'price' => 65000,
                'duration_minutes' => 30,
                'short_description' => 'Pelepasan gel polish, nail extension, atau eyelash extension secara lembut tanpa merusak kuku maupun bulu mata asli.',
                'description' => 'Dilakukan dengan cairan remover khusus berpelembap atau cream remover anti-perih, diikuti perawatan nutrisi agar kuku atau bulu mata kembali sehat.',
                'ritual_steps' => [
                    ['step' => '01 · Proteksi Kulit & Kelopak', 'detail' => 'Perlindungan area kulit sekitar sebelum aplikasi remover.'],
                    ['step' => '02 · Soft Dissolving', 'detail' => 'Pelunakan gel/lem secara perlahan tanpa mengikis atau menarik paksa.'],
                    ['step' => '03 · Pembersihan Total', 'detail' => 'Pembersihan residu hingga benar-benar bersih dan halus.'],
                    ['step' => '04 · Vitamin & Conditioning', 'detail' => 'Aplikasi serum vitamin E pada kuku atau kondisioner bulu mata.'],
                ],
                'inclusions' => ['Bebas pengikisan kasar', 'Termasuk vitamin kuku / lash bath', 'Bisa digabung dengan layanan utama'],
                'image_url' => '/images/treatment-spa.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'precision-brows-threading',
                'name' => 'Precision Brows Threading & Soothing Gel',
                'category' => 'additional',
                'badge_label' => 'Additional',
                'price' => 75000,
                'duration_minutes' => 25,
                'short_description' => 'Pembentukan alis simetris dengan benang katun organik steril serta gel lidah buaya penenang kulit.',
                'description' => 'Merapikan rambut alis halus secara presisi mengikuti tulang alis alami Anda, memberikan bingkai wajah lebih tegas dan bersih.',
                'ritual_steps' => [
                    ['step' => '01 · Brow Mapping Simetris', 'detail' => 'Penentuan titik pangkal, lengkung, dan ujung alis sesuai proporsi wajah.'],
                    ['step' => '02 · Organic Cotton Threading', 'detail' => 'Pencabutan presisi dengan benang katun lembut ramah kulit sensitif.'],
                    ['step' => '03 · Trimming & Finishing', 'detail' => 'Perapian panjang rambut alis agar tampak rapi natural.'],
                    ['step' => '04 · Aloe Cooling Massage', 'detail' => 'Kompres gel dingin untuk meredakan kemerahan seketika.'],
                ],
                'inclusions' => ['Benang katun steril sekali pakai', 'Gel penenang lidah buaya & chamomile', 'Bebas bahan kimia wax'],
                'image_url' => '/images/treatment-eyelash.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'home-treatment-wedding-bride-bridesmaids',
                'name' => 'Home Treatment Wedding (CPW & Bridesmaids)',
                'category' => 'wedding',
                'badge_label' => 'Home Service',
                'price' => 580000,
                'duration_minutes' => 150,
                'short_description' => 'Layanan eksklusif ke hotel atau rumah Jabodetabek untuk Calon Pengantin Wanita & rombongan bridesmaids.',
                'description' => 'Tim Master Artist Moudi Beauty datang langsung ke lokasi persiapan pernikahan Anda membawa perlengkapan studio lengkap, pencahayaan portabel, serta pilihan desain bridal pearl, French lace, hingga wispy bridal lashes.',
                'ritual_steps' => [
                    ['step' => '01 · Pra-Konsultasi Tema Gaun', 'detail' => 'Diskusi palet warna kebaya/gaun pengantin serta jumlah peserta (CPW + bridesmaids/ibu).'],
                    ['step' => '02 · Setup Mini Boutique di Lokasi', 'detail' => 'Tim tiba 20 menit lebih awal menata peralatan steril dan lampu kerja di kamar hotel/rumah.'],
                    ['step' => '03 · Bridal Nails & Lashes Execution', 'detail' => 'Pengerjaan Custom Bridal Nail Art + Soft Gel Extension atau Bridal Eyelash Extension.'],
                    ['step' => '04 · Bridal Touch-Up Kit', 'detail' => 'Finishing anti-gores siap foto close-up cincin + kit darurat lem kuku & cuticle oil.'],
                ],
                'inclusions' => ['Harga per orang (bisa booking rombongan 1–10 orang)', 'Termasuk Custom Bridal Nail Art & Russian Manicure', 'Gratis transport area Jakarta Timur & sekitarnya', 'Prioritas jadwal & fleksibilitas waktu hotel'],
                'image_url' => '/images/treatment-wedding.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'program-nail-tour-pop-up',
                'name' => 'Program Nail Tour — Pop-Up Event Edition',
                'category' => 'nail_tour',
                'badge_label' => 'Edisi Terbatas',
                'price' => 175000,
                'duration_minutes' => 60,
                'short_description' => 'Pengalaman perawatan nail art ekspres di lokasi pop-up mall & event komunitas pilihan Jabodetabek.',
                'description' => 'Moudi Beauty hadir lebih dekat lewat rangkaian Program Nail Tour di pusat perbelanjaan dan event lifestyle pilihan. Dapatkan menu gel polish & signature nail art edisi khusus dengan harga spesial event.',
                'ritual_steps' => [
                    ['step' => '01 · Check-In Slot Event', 'detail' => 'Verifikasi kode booking #MB di booth Moudi Beauty tanpa antre panjang.'],
                    ['step' => '02 · Express Cuticle Prep', 'detail' => 'Perapian bentuk kuku dan pembersihan kutikula higienis.'],
                    ['step' => '03 · Event Signature Design', 'detail' => 'Pilihan 12 desain kurasi Nail Tour (Minimalist, Glitter, Berry Chrome, atau French).'],
                    ['step' => '04 · Photo Corner & Souvenir', 'detail' => 'Foto hasil kuku di ring-light booth plus voucher diskon kunjungan studio Ciracas.'],
                ],
                'inclusions' => ['Slot terjadwal tanpa antre di booth event', 'Voucher diskon Rp 35.000 untuk kunjungan studio', 'Alat steril individu standar klinik'],
                'image_url' => '/images/gallery-berry.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        $treatments = [];
        foreach ($treatmentsData as $t) {
            $treatments[$t['slug']] = Treatment::create($t);
        }

        // 3. Design References
        $designsData = [
            ['title' => 'Berry Velvet Chrome Glaze', 'category' => 'nails', 'style' => 'glitter', 'image_url' => '/images/gallery-berry.jpg', 'description' => 'Perpaduan warna berry rose lembut dengan kilau chrome mutiara yang mewah untuk acara malam maupun harian.', 'views_count' => 418, 'is_active' => true, 'uploaded_at' => $dMinus12],
            ['title' => 'Blush Rose Minimalist Line', 'category' => 'nails', 'style' => 'minimalist', 'image_url' => '/images/treatment-nail-art.jpg', 'description' => 'Base sheer blush pink yang bersih dihiasi garis tipis keemasan — favorit wanita karier modern.', 'views_count' => 382, 'is_active' => true, 'uploaded_at' => $dMinus9],
            ['title' => 'Bridal Pearl French Tip', 'category' => 'wedding', 'style' => 'french', 'image_url' => '/images/treatment-wedding.jpg', 'description' => 'Classic milky white French tip berpadu aksen mutiara mikro untuk momen akad dan resepsi pengantin.', 'views_count' => 529, 'is_active' => true, 'uploaded_at' => $dMinus9],
            ['title' => 'Rose Quartz Marble Aura', 'category' => 'nails', 'style' => 'marble', 'image_url' => '/images/treatment-nail-art.jpg', 'description' => 'Efek batu kuarsa merah muda dengan serat marmer putih halus dan kilap kaca.', 'views_count' => 294, 'is_active' => true, 'uploaded_at' => $dMinus6],
            ['title' => 'Botanical Sakura Petal 3D', 'category' => 'nails', 'style' => 'flower', 'image_url' => '/images/gallery-berry.jpg', 'description' => 'Lukisan kelopak bunga sakura lembut di atas sheer ivory dengan sentuhan serbuk emas mikro.', 'views_count' => 341, 'is_active' => true, 'uploaded_at' => $dMinus4],
            ['title' => 'Burgundy Cat-Eye Couture', 'category' => 'nail_tour', 'style' => 'custom', 'image_url' => '/images/gallery-berry.jpg', 'description' => 'Efek magnetik cat-eye maroon velvet khas Moudi Beauty yang memantulkan cahaya dari setiap sudut.', 'views_count' => 465, 'is_active' => true, 'uploaded_at' => $dMinus2],
            ['title' => 'Wispy Doll-Eye Silk Lashes', 'category' => 'lashes', 'style' => 'minimalist', 'image_url' => '/images/treatment-eyelash.jpg', 'description' => 'Desain spike lembut bergaya Korean wispy yang membingkai mata tampak lebih besar dan manis.', 'views_count' => 390, 'is_active' => true, 'uploaded_at' => $dMinus4],
            ['title' => 'Champagne Shimmer Bridal', 'category' => 'wedding', 'style' => 'glitter', 'image_url' => '/images/treatment-wedding.jpg', 'description' => 'Gradasi glitter champagne halus di ujung kuku yang memukau saat foto close-up cincin nikah.', 'views_count' => 312, 'is_active' => true, 'uploaded_at' => $dMinus1],
            ['title' => 'Ivory Micro-French Pedicure', 'category' => 'nails', 'style' => 'french', 'image_url' => '/images/treatment-spa.jpg', 'description' => 'Tampilan kuku kaki ekstra bersih dengan micro-French tip putih susu di atas warna sheer nude.', 'views_count' => 228, 'is_active' => true, 'uploaded_at' => $dMinus1],
        ];

        $designs = [];
        foreach ($designsData as $idx => $d) {
            $designs[$idx + 1] = DesignReference::create($d);
        }

        // 4. Schedule Slots
        ScheduleSlot::create([
            'date' => $today,
            'slot_time' => '19:00',
            'service_type' => 'studio',
            'status' => 'blocked',
            'block_reason' => 'Sterilisasi alat autoclave & restock bahan harian',
        ]);
        ScheduleSlot::create([
            'date' => $dPlus2,
            'slot_time' => '11:00',
            'service_type' => 'wedding',
            'status' => 'available',
            'event_title' => 'Slot Prioritas Home Treatment Wedding',
            'event_location' => 'Area Jakarta Timur & Selatan',
        ]);
        ScheduleSlot::create([
            'date' => $dPlus4,
            'slot_time' => '13:00',
            'service_type' => 'nail_tour',
            'status' => 'available',
            'event_title' => 'Moudi Nail Tour — Pop-Up Kota Kasablanka',
            'event_location' => 'Atrium GF Kota Kasablanka, Jakarta',
        ]);
        ScheduleSlot::create([
            'date' => $dPlus4,
            'slot_time' => '15:00',
            'service_type' => 'nail_tour',
            'status' => 'available',
            'event_title' => 'Moudi Nail Tour — Pop-Up Kota Kasablanka',
            'event_location' => 'Atrium GF Kota Kasablanka, Jakarta',
        ]);

        // 5. Bookings + Details + Payments
        $bk1 = Booking::create([
            'booking_code' => 'MB-2601',
            'user_id' => $users['nadia.sari@email.com']->id,
            'customer_name' => 'Nadia Larasati',
            'customer_phone' => '0813-8421-9034',
            'service_type' => 'studio',
            'booking_date' => $today,
            'slot_time' => '11:00',
            'guest_count' => 1,
            'design_reference_id' => $designs[1]->id,
            'notes' => 'Minta bentuk almond medium, tidak terlalu panjang.',
            'total_price' => 310000,
            'dp_amount' => 50000,
            'status' => 'dikonfirmasi',
            'reschedule_status' => 'none',
            'reminder_channel' => 'whatsapp',
            'reminder_sent_at' => "{$dMinus1} 11:00 WIB",
        ]);
        BookingDetail::create(['booking_id' => $bk1->id, 'treatment_id' => $treatments['couture-custom-nail-art']->id, 'treatment_name' => 'Couture Custom Nail Art (10 Jari)', 'unit_price' => 245000, 'quantity' => 1, 'subtotal' => 245000]);
        BookingDetail::create(['booking_id' => $bk1->id, 'treatment_id' => $treatments['gentle-removal-nails-lashes']->id, 'treatment_name' => 'Gentle Removal (Gel Nails / Eyelash)', 'unit_price' => 65000, 'quantity' => 1, 'subtotal' => 65000]);
        Payment::create(['booking_id' => $bk1->id, 'payment_type' => 'dp', 'amount' => 50000, 'method' => 'transfer_bank', 'proof_url' => '/images/gallery-berry.jpg', 'proof_file_name' => 'transfer-dp-nadia-mb2601.jpg', 'status' => 'verified', 'verified_by' => 'Ayunda Putri', 'verified_at' => "{$dMinus4} 13:10 WIB"]);

        $bk2 = Booking::create([
            'booking_code' => 'MB-2602',
            'user_id' => $users['rania.dewi@email.com']->id,
            'customer_name' => 'Rania Dewi',
            'customer_phone' => '0857-1190-4421',
            'service_type' => 'studio',
            'booking_date' => $today,
            'slot_time' => '13:00',
            'guest_count' => 1,
            'design_reference_id' => $designs[7]->id,
            'notes' => 'Curl C ukuran 9-11-12 natural wispy.',
            'total_price' => 235000,
            'dp_amount' => 50000,
            'status' => 'verifikasi_admin',
            'reschedule_status' => 'none',
            'reminder_channel' => 'whatsapp',
        ]);
        BookingDetail::create(['booking_id' => $bk2->id, 'treatment_id' => $treatments['wispy-natural-eyelash-extension']->id, 'treatment_name' => 'Wispy Natural Eyelash Extension', 'unit_price' => 235000, 'quantity' => 1, 'subtotal' => 235000]);
        Payment::create(['booking_id' => $bk2->id, 'payment_type' => 'dp', 'amount' => 50000, 'method' => 'qris', 'proof_url' => '/images/treatment-eyelash.jpg', 'proof_file_name' => 'struk-qris-rania-mb2602.jpg', 'status' => 'pending']);

        $bk3 = Booking::create([
            'booking_code' => 'MB-2603',
            'user_id' => $users['salsa.putri@email.com']->id,
            'customer_name' => 'Salsabila Putri',
            'customer_phone' => '0821-9088-3312',
            'service_type' => 'wedding',
            'booking_date' => $dPlus1,
            'slot_time' => '15:00',
            'guest_count' => 3,
            'design_reference_id' => $designs[3]->id,
            'event_location' => 'Hotel Gran Mahakam Kamar 812, Jakarta Selatan',
            'notes' => '1 CPW + 2 Bridesmaids, tema kebaya ivory champagne.',
            'total_price' => 1740000,
            'dp_amount' => 50000,
            'status' => 'dikonfirmasi',
            'reschedule_requested_date' => $dPlus2,
            'reschedule_requested_slot' => '13:00',
            'reschedule_reason' => 'Jadwal gladi resik akad mundur 1 hari oleh WO.',
            'reschedule_status' => 'pending',
            'reminder_channel' => 'whatsapp',
        ]);
        BookingDetail::create(['booking_id' => $bk3->id, 'treatment_id' => $treatments['home-treatment-wedding-bride-bridesmaids']->id, 'treatment_name' => 'Home Treatment Wedding (CPW & Bridesmaids)', 'unit_price' => 580000, 'quantity' => 3, 'subtotal' => 1740000]);
        Payment::create(['booking_id' => $bk3->id, 'payment_type' => 'dp', 'amount' => 50000, 'method' => 'transfer_bank', 'proof_url' => '/images/treatment-wedding.jpg', 'proof_file_name' => 'transfer-dp-wedding-salsabila.jpg', 'status' => 'verified', 'verified_by' => 'Ayunda Putri', 'verified_at' => "{$dMinus6} 14:20 WIB"]);

        $bk4 = Booking::create([
            'booking_code' => 'MB-2604',
            'user_id' => $users['clara.wijaya@email.com']->id,
            'customer_name' => 'Clara Wijaya',
            'customer_phone' => '0812-7761-0029',
            'service_type' => 'studio',
            'booking_date' => $dPlus1,
            'slot_time' => '11:00',
            'guest_count' => 1,
            'design_reference_id' => $designs[2]->id,
            'notes' => 'Mohon pakai lem sensitive jika tambah eyelash.',
            'total_price' => 165000,
            'dp_amount' => 50000,
            'status' => 'menunggu_dp',
            'reschedule_status' => 'none',
            'reminder_channel' => 'email',
        ]);
        BookingDetail::create(['booking_id' => $bk4->id, 'treatment_id' => $treatments['signature-russian-manicure-gel']->id, 'treatment_name' => 'Signature Russian Manicure & Gel Polish', 'unit_price' => 165000, 'quantity' => 1, 'subtotal' => 165000]);

        $bk5 = Booking::create([
            'booking_code' => 'MB-2605',
            'user_id' => $users['dinda.pratiwi@email.com']->id,
            'customer_name' => 'Dinda Pratiwi',
            'customer_phone' => '0878-5512-6740',
            'service_type' => 'nail_tour',
            'booking_date' => $dPlus4,
            'slot_time' => '13:00',
            'guest_count' => 2,
            'design_reference_id' => $designs[6]->id,
            'event_location' => 'Atrium GF Kota Kasablanka, Jakarta',
            'notes' => 'Datang berdua bersama adik.',
            'total_price' => 350000,
            'dp_amount' => 50000,
            'status' => 'verifikasi_admin',
            'reschedule_status' => 'none',
            'reminder_channel' => 'whatsapp',
        ]);
        BookingDetail::create(['booking_id' => $bk5->id, 'treatment_id' => $treatments['program-nail-tour-pop-up']->id, 'treatment_name' => 'Program Nail Tour — Pop-Up Event Edition', 'unit_price' => 175000, 'quantity' => 2, 'subtotal' => 350000]);
        Payment::create(['booking_id' => $bk5->id, 'payment_type' => 'dp', 'amount' => 50000, 'method' => 'qris', 'proof_url' => '/images/gallery-berry.jpg', 'proof_file_name' => 'qris-nailtour-dinda.jpg', 'status' => 'pending']);

        $bk6 = Booking::create([
            'booking_code' => 'MB-2598',
            'user_id' => $users['nadia.sari@email.com']->id,
            'customer_name' => 'Nadia Larasati',
            'customer_phone' => '0813-8421-9034',
            'service_type' => 'studio',
            'booking_date' => $dMinus12,
            'slot_time' => '15:00',
            'guest_count' => 1,
            'design_reference_id' => $designs[2]->id,
            'notes' => 'Pelanggan sangat puas dengan hasil blush sheer.',
            'total_price' => 350000,
            'dp_amount' => 50000,
            'status' => 'selesai',
            'reschedule_status' => 'none',
            'reminder_channel' => 'whatsapp',
        ]);
        BookingDetail::create(['booking_id' => $bk6->id, 'treatment_id' => $treatments['signature-russian-manicure-gel']->id, 'treatment_name' => 'Signature Russian Manicure & Gel Polish', 'unit_price' => 165000, 'quantity' => 1, 'subtotal' => 165000]);
        BookingDetail::create(['booking_id' => $bk6->id, 'treatment_id' => $treatments['keratin-lash-lift-tint']->id, 'treatment_name' => 'Keratin Lash Lift & Tint', 'unit_price' => 185000, 'quantity' => 1, 'subtotal' => 185000]);
        Payment::create(['booking_id' => $bk6->id, 'payment_type' => 'dp', 'amount' => 50000, 'method' => 'transfer_bank', 'status' => 'verified', 'verified_by' => 'Ayunda Putri']);
        Payment::create(['booking_id' => $bk6->id, 'payment_type' => 'pelunasan', 'amount' => 300000, 'method' => 'qris', 'status' => 'verified', 'verified_by' => 'Ayunda Putri']);

        // 6. Testimonials
        $testimonials = [
            ['customer_name' => 'Nadia Larasati', 'treatment_label' => 'Couture Custom Nail Art', 'rating' => 5, 'content' => 'Russian manicure-nya rapi banget sampai kutikula bersih sempurna! Sudah 3 minggu lebih gel polish berry chrome-nya masih mengilap dan tidak ada yang terkelupas sedikit pun.', 'photo_url' => '/images/gallery-berry.jpg', 'is_published' => true],
            ['customer_name' => 'Salsabila Putri', 'treatment_label' => 'Home Treatment Wedding', 'rating' => 5, 'content' => 'Terima kasih tim Moudi Beauty sudah datang tepat waktu ke hotel untuk persiapan akad! Kuku bridal pearl aku dan 2 bridesmaids cantik banget pas difoto close-up cincin.', 'photo_url' => '/images/treatment-wedding.jpg', 'is_published' => true],
            ['customer_name' => 'Rania Dewi', 'treatment_label' => 'Wispy Natural Eyelash Extension', 'rating' => 5, 'content' => 'Mata aku sensitif tapi di sini sama sekali tidak perih. Hasil wispy-nya super ringan kayak bulu mata asli dan studio di Ciracas wangi, bersih, nyaman banget.', 'photo_url' => '/images/treatment-eyelash.jpg', 'is_published' => true],
            ['customer_name' => 'Dinda Pratiwi', 'treatment_label' => 'Royal Botanical Pedicure Spa', 'rating' => 5, 'content' => 'Rendaman kaki mawar dan pijatannya bikin rileks banget sepulang kerja. Booking slot online juga praktis karena langsung kelihatan jam yang kosong.', 'photo_url' => '/images/treatment-spa.jpg', 'is_published' => true],
            ['customer_name' => 'Clara Wijaya', 'treatment_label' => 'Soft Gel Nail Extension', 'rating' => 5, 'content' => 'Baru pertama kali coba extension kuku dan ternyata ringan banget dipakai ngetik seharian! Kak Ayunda sabar banget bantuin pilih warna yang cocok di kulit.', 'photo_url' => '/images/treatment-nail-art.jpg', 'is_published' => true],
            ['customer_name' => 'Karina Melati', 'treatment_label' => 'Keratin Lash Lift & Tint', 'rating' => 5, 'content' => 'Sudah hampir 6 minggu bulu mata asli masih lentik naik cantik. Sangat direkomendasikan buat yang mau tampil rapi tanpa maskara tiap pagi.', 'photo_url' => '/images/treatment-eyelash.jpg', 'is_published' => true],
            ['customer_name' => 'Aulia Ramadhani', 'treatment_label' => 'Program Nail Tour Pop-Up', 'rating' => 5, 'content' => 'Ketemu booth Moudi Beauty saat Nail Tour, antreannya tertib karena pakai sistem slot. Langsung ketagihan mau booking lagi ke studio Ciracas!', 'is_published' => false],
        ];
        foreach ($testimonials as $tst) {
            Testimonial::create($tst);
        }

        // 7. Salon Settings
        SalonSetting::create([
            'salon_name' => 'Moudi Beauty',
            'slogan' => 'Nail It, Lash It, Love It!',
            'sub_slogan' => 'Tampil Percaya Diri, Mata Memikat, Jari Terpikat',
            'about_story' => 'Berdiri sejak tahun 2022 di Ciracas, Jakarta Timur, Moudi Beauty lahir dari kecintaan kami terhadap seni kecantikan detail yang higienis, menenangkan, dan ramah bagi setiap wanita. Berawal dari ruang studio intim dengan satu meja manicure, kini Moudi Beauty melayani perawatan studio harian, Home Treatment Wedding bagi calon pengantin & bridesmaids di seluruh Jabodetabek, hingga rangkaian Program Nail Tour di berbagai pusat gaya hidup.',
            'vision' => 'Menjadi butik kecantikan kuku dan bulu mata terpercaya di Jakarta Timur yang menghadirkan standar sterilitas tinggi, desain estetis modern, dan pengalaman reservasi digital yang praktis.',
            'missions' => [
                'Menjaga sterilitas alat berstandar autoclave dan menggunakan produk gel serta lem hypoallergenic berkualitas premium.',
                'Menyediakan sistem reservasi slot real-time yang transparan, bebas bentrok jadwal, dengan pengingat otomatis yang ramah.',
                'Menghadirkan karya nail art & eyelash personal yang meningkatkan rasa percaya diri pelanggan di momen harian maupun hari pernikahan.',
            ],
            'address' => 'Jl. Masjid Nurul Hidayah No.70J, RT.11/RW.12, Klp. Dua Wetan, Kec. Ciracas, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13730, Indonesia',
            'maps_url' => 'https://maps.app.goo.gl/QaJyRyDQgAszUXnM9',
            'whatsapp_number' => '+62 877-7654-0999',
            'email' => 'its.moudibeauty@gmail.com',
            'weekday_hours' => 'Selasa - Minggu | 11:00 - 21:00 WIB',
            'sunday_hours' => 'Senin | Tutup',
            'instagram_handle' => '@moudi.beauty',
            'tiktok_handle' => '@moudi.beauty',
            'bank_name' => 'Bank BCA',
            'bank_account' => '5475-8821-90',
            'bank_holder' => 'Ayunda Putri (Moudi Beauty)',
            'default_dp_amount' => 25000,
            'late_tolerance_minutes' => 15,
            'auto_reminder_enabled' => true,
            'reminder_hours_before' => 24,
            'reminder_template' => 'Halo Kak {nama}, ini pengingat ramah dari Moudi Beauty untuk jadwal {layanan} pada {tanggal} pukul {jam} WIB. Mohon hadir maksimal 15 menit sebelum toleransi keterlambatan ya Kak!',
        ]);

        // 8. Audit Logs
        AuditLog::create(['actor_name' => 'Ayunda Putri', 'action' => 'Verifikasi DP', 'target' => 'Booking #MB-2601', 'summary' => 'Bukti transfer BCA Rp 50.000 diverifikasi, slot 11:00 WIB terkunci.']);
        AuditLog::create(['actor_name' => 'Ayunda Putri', 'action' => 'Pemblokiran Slot', 'target' => "{$today} · 19:00 WIB", 'summary' => 'Slot ditutup untuk jadwal sterilisasi autoclave & restock harian.']);
        AuditLog::create(['actor_name' => 'Ayunda Putri', 'action' => 'Update Pengaturan', 'target' => 'Auto-Reminder', 'summary' => 'Pengingat otomatis WhatsApp aktif H-24 jam sebelum sesi treatment.']);
    }
}
