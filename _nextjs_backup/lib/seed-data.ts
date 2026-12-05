import type {
  AuditLog,
  Booking,
  DesignReference,
  Payment,
  SalonSettings,
  ScheduleSlot,
  Testimonial,
  Treatment,
  User,
} from './types';

export function getTodayWibIso(): string {
  const now = new Date();
  const wibMs = now.getTime() + 7 * 60 * 60 * 1000;
  const wibDate = new Date(wibMs);
  return wibDate.toISOString().slice(0, 10);
}

export function addDaysIso(baseIso: string, deltaDays: number): string {
  const [y, m, d] = baseIso.split('-').map(Number);
  const dt = new Date(Date.UTC(y, m - 1, d + deltaDays));
  return dt.toISOString().slice(0, 10);
}

export interface MoudiSeedState {
  users: User[];
  treatments: Treatment[];
  designs: DesignReference[];
  schedules: ScheduleSlot[];
  bookings: Booking[];
  payments: Payment[];
  testimonials: Testimonial[];
  settings: SalonSettings;
  auditLogs: AuditLog[];
}

export function createInitialSeedState(): MoudiSeedState {
  const today = getTodayWibIso();
  const dMinus12 = addDaysIso(today, -12);
  const dMinus9 = addDaysIso(today, -9);
  const dMinus6 = addDaysIso(today, -6);
  const dMinus4 = addDaysIso(today, -4);
  const dMinus2 = addDaysIso(today, -2);
  const dMinus1 = addDaysIso(today, -1);
  const dPlus1 = addDaysIso(today, 1);
  const dPlus2 = addDaysIso(today, 2);
  const dPlus4 = addDaysIso(today, 4);
  const dPlus6 = addDaysIso(today, 6);

  const users: User[] = [
    {
      id: 'usr-admin-1',
      name: 'Ayunda Putri',
      email: 'admin@moudibeauty.id',
      phone: '0812-8890-2410',
      role: 'admin',
      notes: 'Founder & Lead Nail Artist Moudi Beauty',
      createdAt: '2022-05-12T03:00:00Z',
    },
    {
      id: 'usr-cust-1',
      name: 'Nadia Larasati',
      email: 'nadia.sari@email.com',
      phone: '0813-8421-9034',
      role: 'customer',
      notes: 'Pelanggan setia — suka warna berry sheer & french minimalis',
      createdAt: '2024-02-14T08:15:00Z',
    },
    {
      id: 'usr-cust-2',
      name: 'Rania Dewi',
      email: 'rania.dewi@email.com',
      phone: '0857-1190-4421',
      role: 'customer',
      notes: 'Preferensi eyelash wispy natural lentik C-curl',
      createdAt: '2024-06-20T05:10:00Z',
    },
    {
      id: 'usr-cust-3',
      name: 'Salsabila Putri',
      email: 'salsa.putri@email.com',
      phone: '0821-9088-3312',
      role: 'customer',
      notes: 'Booking paket Home Treatment Wedding (Hotel Gran Mahakam)',
      createdAt: '2024-09-03T11:30:00Z',
    },
    {
      id: 'usr-cust-4',
      name: 'Clara Wijaya',
      email: 'clara.wijaya@email.com',
      phone: '0812-7761-0029',
      role: 'customer',
      notes: 'Alergi lem berat, selalu gunakan lem sensitive organic',
      createdAt: '2025-01-10T04:45:00Z',
    },
    {
      id: 'usr-cust-5',
      name: 'Dinda Pratiwi',
      email: 'dinda.pratiwi@email.com',
      phone: '0878-5512-6740',
      role: 'customer',
      notes: 'Rutin pedicure spa setiap bulan',
      createdAt: '2025-02-28T06:20:00Z',
    },
  ];

  const treatments: Treatment[] = [
    {
      id: 'trt-1',
      slug: 'signature-russian-manicure-gel',
      name: 'Signature Russian Manicure & Gel Polish',
      category: 'nails',
      badgeLabel: 'Terlaris',
      price: 165000,
      durationMinutes: 75,
      shortDescription:
        'Pembersihan kutikula presisi tinggi dengan gel polish Jepang premium berkilau tahan hingga 4 minggu.',
      description:
        'Perawatan kuku khas Moudi Beauty menggunakan teknik dry Russian manicure agar area kutikula tampak sangat rapi dan bersih. Dilanjutkan dengan base penguat kuku serta pilihan lebih dari 180 warna gel polish bebas toksin.',
      ritualSteps: [
        {
          step: '01 · Konsultasi & Sanitasi',
          detail: 'Analisis kondisi lempeng kuku serta sterilisasi tangan menggunakan mist antiseptik botanical.',
        },
        {
          step: '02 · Presisi Russian Cuticle Care',
          detail: 'Pembentukan ujung kuku dan pembersihan kutikula kering secara lembut dengan alat autoclave steril.',
        },
        {
          step: '03 · Base Strengthening & Gel Polish',
          detail: 'Aplikasi builder base tipis agar kuku tidak mudah patah, diikuti 2 lapis warna pilihan dan curing LED.',
        },
        {
          step: '04 · Cuticle Oil & Hand Massage',
          detail: 'Finishing top coat kaca mengilap, serum kutikula almond-rose, dan pijat relaksasi tangan.',
        },
      ],
      inclusions: [
        'Garansi perbaikan 5 hari',
        'Pilihan 180+ warna gel Jepang & Korea',
        'Alat steril autoclave individu',
        'Complimentary rose tea hangat',
      ],
      imageUrl: '/images/treatment-nail-art.jpg',
      isFeatured: true,
      isActive: true,
    },
    {
      id: 'trt-2',
      slug: 'couture-custom-nail-art',
      name: 'Couture Custom Nail Art (10 Jari)',
      category: 'nails',
      badgeLabel: 'Signature Art',
      price: 245000,
      durationMinutes: 90,
      shortDescription:
        'Desain nail art eksklusif mulai dari Minimalist, French, Chrome, Cat-Eye, Marble hingga 3D Flower.',
      description:
        'Ekspresikan gaya personal Anda dengan layanan nail art penuh pada 10 jari. Anda dapat memilih referensi dari Katalog Moudi Beauty atau membawa foto inspirasi sendiri untuk disesuaikan dengan bentuk jari Anda.',
      ritualSteps: [
        {
          step: '01 · Kurasi Referensi & Warna',
          detail: 'Pemilihan palet warna, aksen chrome/glitter, dan penyesuaian desain pada bentuk kuku.',
        },
        {
          step: '02 · Prep & Russian Manicure',
          detail: 'Pembersihan kutikula menyeluruh dan pembentukan kuku almond, coffin, square, atau oval.',
        },
        {
          step: '03 · Hand-Painted Art & Layering',
          detail: 'Pengerjaan detail lukis tangan, gradasi ombre, marble, atau ornamen mutiara mikro.',
        },
        {
          step: '04 · Gloss Sealing & Nutrisi',
          detail: 'Penguncian desain dengan ultra-shine top coat anti gores dan minyak kutikula.',
        },
      ],
      inclusions: [
        'Termasuk Manicure & Gel Base',
        'Bebas pilih motif dari katalog atau custom',
        'Aksen mutiara / foil / cat-eye pilihan',
        'Garansi perbaikan 7 hari',
      ],
      imageUrl: '/images/gallery-berry.jpg',
      isFeatured: true,
      isActive: true,
    },
    {
      id: 'trt-3',
      slug: 'soft-gel-nail-extension',
      name: 'Soft Gel Nail Extension + Color',
      category: 'nails',
      badgeLabel: 'Natural Length',
      price: 295000,
      durationMinutes: 105,
      shortDescription:
        'Sambung kuku soft gel ultra-ringan yang lentur, tampak natural, dan nyaman untuk aktivitas harian.',
      description:
        'Menggunakan tip soft gel premium yang tidak membuat kuku terasa tebal atau berat. Ideal untuk memperindah kuku pendek sebelum acara spesial, wisuda, atau liburan.',
      ritualSteps: [
        {
          step: '01 · Fitting Ukuran Tip',
          detail: 'Pengukuran presisi pada tiap jari dan penentuan panjang serta bentuk kuku ideal.',
        },
        {
          step: '02 · Nail Prep & Cuticle Care',
          detail: 'Pembersihan kutikula lembut dan aplikasi primer non-acid agar kuku asli tetap sehat.',
        },
        {
          step: '03 · Pemasangan Soft Gel Extension',
          detail: 'Rekat penuh menggunakan gel khusus tanpa celah udara sehingga tahan lama dan anti jamur.',
        },
        {
          step: '04 · Color Coating & Finishing',
          detail: 'Poles warna gel pilihan dengan top coat gloss atau velvety matte.',
        },
      ],
      inclusions: [
        'Soft gel tip ringan & bebas bau tajam',
        'Termasuk 1 warna gel polish solid',
        'Bisa ditambah upgrade nail art',
        'Steril & aman untuk kuku sensitif',
      ],
      imageUrl: '/images/treatment-nail-art.jpg',
      isFeatured: false,
      isActive: true,
    },
    {
      id: 'trt-4',
      slug: 'royal-botanical-pedicure-spa',
      name: 'Royal Botanical Pedicure Spa & Gel',
      category: 'nails',
      badgeLabel: 'Relaksasi',
      price: 215000,
      durationMinutes: 85,
      shortDescription:
        'Rendam kaki kelopak mawar, eksfoliasi tumit lembut, pijat aromaterapi, dan gel polish berkilau.',
      description:
        'Manjakan kaki lelah Anda dengan ritual pedicure spa lengkap. Menghilangkan kulit mati di area tumit, merapikan kuku kaki secara higienis, serta memberi warna gel yang awet berminggu-minggu.',
      ritualSteps: [
        {
          step: '01 · Warm Rose Petal Foot Soak',
          detail: 'Perendaman kaki dengan garam mineral hangat dan minyak esensial mawar menenangkan.',
        },
        {
          step: '02 · Callus Smoothing & Cuticle Care',
          detail: 'Eksfoliasi tumit dan scrub gula organik diikuti pembersihan kuku kaki.',
        },
        {
          step: '03 · Gel Polish Application',
          detail: 'Aplikasi warna gel pilihan dengan lampu LED cepat kering tanpa takut tergores sandal.',
        },
        {
          step: '04 · Masker Kaki & Pijat Refleksi',
          detail: 'Aplikasi krim pelembap hangat dan pijat ringan pada betis serta telapak kaki.',
        },
      ],
      inclusions: [
        'Scrub & masker kaki botanical organik',
        'Termasuk gel polish warna solid',
        'Handuk hangat & sandal spa higienis',
        'Teh hangat / infused water',
      ],
      imageUrl: '/images/treatment-spa.jpg',
      isFeatured: false,
      isActive: true,
    },
    {
      id: 'trt-5',
      slug: 'wispy-natural-eyelash-extension',
      name: 'Wispy Natural Eyelash Extension',
      category: 'lashes',
      badgeLabel: 'Best Seller',
      price: 235000,
      durationMinutes: 90,
      shortDescription:
        'Bulu mata sambung serat sutra ultra-halus dengan efek wispy lentik natural tanpa rasa mengganjal.',
      description:
        'Dirancang khusus mengikuti lengkung kelopak mata Asia agar tatapan mata terlihat lebih terbuka, manis, dan tetap natural untuk ke kantor maupun acara kasual.',
      ritualSteps: [
        {
          step: '01 · Eye Mapping & Konsultasi',
          detail: 'Pemetaan bentuk mata untuk menentukan curl (J/C/CC/D), panjang, dan gaya wispy ideal.',
        },
        {
          step: '02 · Lash Bath & Protein Removal',
          detail: 'Pembersihan bulu mata asli dengan foam lembut bebas minyak agar daya rekat maksimal.',
        },
        {
          step: '03 · Isolasi & Pemasangan 1-on-1',
          detail: 'Setiap helai dipasang presisi dengan lem hypoallergenic rendah uap tanpa menyentuh kulit kelopak.',
        },
        {
          step: '04 · Nano Mist & Lash Brushing',
          detail: 'Pengeringan lembut dengan nano mist agar tidak perih serta penyisiran akhir.',
        },
      ],
      inclusions: [
        'Serat cashmere silk ultra-ringan',
        'Lem medical-grade ramah mata sensitif',
        'Gratis spoolie brush + panduan aftercare',
        'Garansi retouch ringan 3 hari',
      ],
      imageUrl: '/images/treatment-eyelash.jpg',
      isFeatured: true,
      isActive: true,
    },
    {
      id: 'trt-6',
      slug: 'russian-volume-eyelash-extension',
      name: 'Russian Soft Volume Eyelash',
      category: 'lashes',
      badgeLabel: 'Glam Look',
      price: 315000,
      durationMinutes: 110,
      shortDescription:
        'Tampilan bulu mata penuh, lembut, dan dramatis dengan teknik handmade fan 3D–5D super ringan.',
      description:
        'Pilihan sempurna untuk Anda yang menginginkan efek eyeliner alami dan volume penuh tanpa perlu maskara. Setiap fan dirangkai manual oleh lash artist bersertifikat.',
      ritualSteps: [
        {
          step: '01 · Custom Volume Mapping',
          detail: 'Analisis kekuatan bulu mata asli untuk menentukan bobot fan yang aman dan tahan lama.',
        },
        {
          step: '02 · Deep Lash Cleansing',
          detail: 'Pembersihan menyeluruh menggunakan sampo bulu mata pH seimbang dan primer.',
        },
        {
          step: '03 · Handmade Fan Application',
          detail: 'Pemasangan fan 3D–5D secara merata dengan jarak aman dari akar kelopak.',
        },
        {
          step: '04 · Sealing & Styling Check',
          detail: 'Aplikasi bonder tahan lembap sehingga bulu mata awet 4–5 minggu.',
        },
      ],
      inclusions: [
        'Handmade cashmere fan 0.05 mm',
        'Super bonder anti-lembap',
        'Gratis spoolie & eye patch kolagen',
        'Nyaman dipakai tidur & berwudhu',
      ],
      imageUrl: '/images/treatment-eyelash.jpg',
      isFeatured: false,
      isActive: true,
    },
    {
      id: 'trt-7',
      slug: 'keratin-lash-lift-tint',
      name: 'Keratin Lash Lift & Tint',
      category: 'lashes',
      badgeLabel: 'No Extension',
      price: 185000,
      durationMinutes: 60,
      shortDescription:
        'Melentikkan dan menghitamkan bulu mata asli Anda dengan serum keratin menutrisi, tahan 6–8 minggu.',
      description:
        'Solusi praktis bagi Anda yang menyukai tampilan effortless tanpa ekstensi. Bulu mata asli diangkat dari akar, diwarnai hitam lembut, lalu diperkaya vitamin keratin.',
      ritualSteps: [
        {
          step: '01 · Pembersihan & Pemilihan Shield',
          detail: 'Pemilihan silikon shield sesuai panjang bulu mata asli untuk lengkungan natural.',
        },
        {
          step: '02 · Lifting & Setting Lotion',
          detail: 'Proses pelentikan lembut bebas amonia yang menjaga elastisitas helaian.',
        },
        {
          step: '03 · Botanical Black Tint',
          detail: 'Pewarnaan hitam pekat aman untuk mata agar bulu mata tampak lebih tebal.',
        },
        {
          step: '04 · Keratin Infusion',
          detail: 'Pelapisan serum keratin dan peptida untuk kilau sehat serta mencegah kerontokan.',
        },
      ],
      inclusions: [
        'Serum keratin & peptida Eropa',
        'Bebas rasa berat, mudah dibersihkan',
        'Hasil tahan 6–8 minggu',
        'Termasuk eye patch hidrasi',
      ],
      imageUrl: '/images/treatment-eyelash.jpg',
      isFeatured: false,
      isActive: true,
    },
    {
      id: 'trt-8',
      slug: 'eyelash-retouch-2-3-minggu',
      name: 'Eyelash Extension Retouch (2–3 Minggu)',
      category: 'lashes',
      badgeLabel: 'Maintenance',
      price: 145000,
      durationMinutes: 60,
      shortDescription:
        'Isi ulang celah bulu mata sambung yang mulai tumbuh agar kembali rapi dan penuh seperti baru.',
      description:
        'Khusus untuk sisa pemasangan minimal 50% dalam rentang 14–21 hari. Bulu mata yang sudah tumbuh terlalu jauh dilepas lembut dan diganti dengan helai baru.',
      ritualSteps: [
        {
          step: '01 · Evaluasi & Lash Bath',
          detail: 'Pembersihan sisa minyak harian dan pengecekan bulu mata yang sudah tumbuh jauh.',
        },
        {
          step: '02 · Outgrown Removal',
          detail: 'Pelepasan mekanis halus pada helai yang miring tanpa menarik bulu mata asli.',
        },
        {
          step: '03 · Refill Presisi',
          detail: 'Pengisian kembali bagian kosong mengikuti gaya dan panjang pemasangan awal.',
        },
        {
          step: '04 · Final Brushing & Bonder',
          detail: 'Penguncian lem dan penyisiran agar simetris kanan-kiri.',
        },
      ],
      inclusions: [
        'Termasuk lash bath gratis',
        'Menjaga keawetan bulu mata asli',
        'Durasi cepat 60 menit',
      ],
      imageUrl: '/images/treatment-eyelash.jpg',
      isFeatured: false,
      isActive: true,
    },
    {
      id: 'trt-9',
      slug: 'gentle-removal-nails-lashes',
      name: 'Gentle Removal (Gel Nails / Eyelash)',
      category: 'additional',
      badgeLabel: 'Additional',
      price: 65000,
      durationMinutes: 30,
      shortDescription:
        'Pelepasan gel polish, nail extension, atau eyelash extension secara lembut tanpa merusak kuku maupun bulu mata asli.',
      description:
        'Dilakukan dengan cairan remover khusus berpelembap atau cream remover anti-perih, diikuti perawatan nutrisi agar kuku atau bulu mata kembali sehat.',
      ritualSteps: [
        {
          step: '01 · Proteksi Kulit & Kelopak',
          detail: 'Perlindungan area kulit sekitar sebelum aplikasi remover.',
        },
        {
          step: '02 · Soft Dissolving',
          detail: 'Pelunakan gel/lem secara perlahan tanpa mengikis atau menarik paksa.',
        },
        {
          step: '03 · Pembersihan Total',
          detail: 'Pembersihan residu hingga benar-benar bersih dan halus.',
        },
        {
          step: '04 · Vitamin & Conditioning',
          detail: 'Aplikasi serum vitamin E pada kuku atau kondisioner bulu mata.',
        },
      ],
      inclusions: [
        'Bebas pengikisan kasar',
        'Termasuk vitamin kuku / lash bath',
        'Bisa digabung dengan layanan utama',
      ],
      imageUrl: '/images/treatment-spa.jpg',
      isFeatured: false,
      isActive: true,
    },
    {
      id: 'trt-10',
      slug: 'precision-brows-threading',
      name: 'Precision Brows Threading & Soothing Gel',
      category: 'additional',
      badgeLabel: 'Additional',
      price: 75000,
      durationMinutes: 25,
      shortDescription:
        'Pembentukan alis simetris dengan benang katun organik steril serta gel lidah buaya penenang kulit.',
      description:
        'Merapikan rambut alis halus secara presisi mengikuti tulang alis alami Anda, memberikan bingkai wajah lebih tegas dan bersih.',
      ritualSteps: [
        {
          step: '01 · Brow Mapping Simetris',
          detail: 'Penentuan titik pangkal, lengkung, dan ujung alis sesuai proporsi wajah.',
        },
        {
          step: '02 · Organic Cotton Threading',
          detail: 'Pencabutan presisi dengan benang katun lembut ramah kulit sensitif.',
        },
        {
          step: '03 · Trimming & Finishing',
          detail: 'Perapian panjang rambut alis agar tampak rapi natural.',
        },
        {
          step: '04 · Aloe Cooling Massage',
          detail: 'Kompres gel dingin untuk meredakan kemerahan seketika.',
        },
      ],
      inclusions: [
        'Benang katun steril sekali pakai',
        'Gel penenang lidah buaya & chamomile',
        'Bebas bahan kimia wax',
      ],
      imageUrl: '/images/treatment-eyelash.jpg',
      isFeatured: false,
      isActive: true,
    },
    {
      id: 'trt-11',
      slug: 'home-treatment-wedding-bride-bridesmaids',
      name: 'Home Treatment Wedding (CPW & Bridesmaids)',
      category: 'wedding',
      badgeLabel: 'Home Service',
      price: 580000,
      durationMinutes: 150,
      shortDescription:
        'Layanan eksklusif ke hotel atau rumah Jabodetabek untuk Calon Pengantin Wanita & rombongan bridesmaids.',
      description:
        'Tim Master Artist Moudi Beauty datang langsung ke lokasi persiapan pernikahan Anda membawa perlengkapan studio lengkap, pencahayaan portabel, serta pilihan desain bridal pearl, French lace, hingga wispy bridal lashes.',
      ritualSteps: [
        {
          step: '01 · Pra-Konsultasi Tema Gaun',
          detail: 'Diskusi palet warna kebaya/gaun pengantin serta jumlah peserta (CPW + bridesmaids/ibu).',
        },
        {
          step: '02 · Setup Mini Boutique di Lokasi',
          detail: 'Tim tiba 20 menit lebih awal menata peralatan steril dan lampu kerja di kamar hotel/rumah.',
        },
        {
          step: '03 · Bridal Nails & Lashes Execution',
          detail: 'Pengerjaan Custom Bridal Nail Art + Soft Gel Extension atau Bridal Eyelash Extension.',
        },
        {
          step: '04 · Bridal Touch-Up Kit',
          detail: 'Finishing anti-gores siap foto close-up cincin + kit darurat lem kuku & cuticle oil.',
        },
      ],
      inclusions: [
        'Harga per orang (bisa booking rombongan 1–10 orang)',
        'Termasuk Custom Bridal Nail Art & Russian Manicure',
        'Gratis transport area Jakarta Timur & sekitarnya',
        'Prioritas jadwal & fleksibilitas waktu hotel',
      ],
      imageUrl: '/images/treatment-wedding.jpg',
      isFeatured: true,
      isActive: true,
    },
    {
      id: 'trt-12',
      slug: 'program-nail-tour-pop-up',
      name: 'Program Nail Tour — Pop-Up Event Edition',
      category: 'nail_tour',
      badgeLabel: 'Edisi Terbatas',
      price: 175000,
      durationMinutes: 60,
      shortDescription:
        'Pengalaman perawatan nail art ekspres di lokasi pop-up mall & event komunitas pilihan Jabodetabek.',
      description:
        'Moudi Beauty hadir lebih dekat lewat rangkaian Program Nail Tour di pusat perbelanjaan dan event lifestyle pilihan. Dapatkan menu gel polish & signature nail art edisi khusus dengan harga spesial event.',
      ritualSteps: [
        {
          step: '01 · Check-In Slot Event',
          detail: 'Verifikasi kode booking #MB di booth Moudi Beauty tanpa antre panjang.',
        },
        {
          step: '02 · Express Cuticle Prep',
          detail: 'Perapian bentuk kuku dan pembersihan kutikula higienis.',
        },
        {
          step: '03 · Event Signature Design',
          detail: 'Pilihan 12 desain kurasi Nail Tour (Minimalist, Glitter, Berry Chrome, atau French).',
        },
        {
          step: '04 · Photo Corner & Souvenir',
          detail: 'Foto hasil kuku di ring-light booth plus voucher diskon kunjungan studio Ciracas.',
        },
      ],
      inclusions: [
        'Slot terjadwal tanpa antre di booth event',
        'Voucher diskon Rp 35.000 untuk kunjungan studio',
        'Alat steril individu standar klinik',
      ],
      imageUrl: '/images/gallery-berry.jpg',
      isFeatured: false,
      isActive: true,
    },
  ];

  const designs: DesignReference[] = [
    {
      id: 'dsn-1',
      title: 'Berry Velvet Chrome Glaze',
      category: 'nails',
      style: 'glitter',
      imageUrl: '/images/gallery-berry.jpg',
      description: 'Perpaduan warna berry rose lembut dengan kilau chrome mutiara yang mewah untuk acara malam maupun harian.',
      viewsCount: 418,
      isActive: true,
      uploadedAt: dMinus12,
    },
    {
      id: 'dsn-2',
      title: 'Blush Rose Minimalist Line',
      category: 'nails',
      style: 'minimalist',
      imageUrl: '/images/treatment-nail-art.jpg',
      description: 'Base sheer blush pink yang bersih dihiasi garis tipis keemasan — favorit wanita karier modern.',
      viewsCount: 382,
      isActive: true,
      uploadedAt: dMinus9,
    },
    {
      id: 'dsn-3',
      title: 'Bridal Pearl French Tip',
      category: 'wedding',
      style: 'french',
      imageUrl: '/images/treatment-wedding.jpg',
      description: 'Classic milky white French tip berpadu aksen mutiara mikro untuk momen akad dan resepsi pengantin.',
      viewsCount: 529,
      isActive: true,
      uploadedAt: dMinus9,
    },
    {
      id: 'dsn-4',
      title: 'Rose Quartz Marble Aura',
      category: 'nails',
      style: 'marble',
      imageUrl: '/images/treatment-nail-art.jpg',
      description: 'Efek batu kuarsa merah muda dengan serat marmer putih halus dan kilap kaca.',
      viewsCount: 294,
      isActive: true,
      uploadedAt: dMinus6,
    },
    {
      id: 'dsn-5',
      title: 'Botanical Sakura Petal 3D',
      category: 'nails',
      style: 'flower',
      imageUrl: '/images/gallery-berry.jpg',
      description: 'Lukisan kelopak bunga sakura lembut di atas sheer ivory dengan sentuhan serbuk emas mikro.',
      viewsCount: 341,
      isActive: true,
      uploadedAt: dMinus4,
    },
    {
      id: 'dsn-6',
      title: 'Burgundy Cat-Eye Couture',
      category: 'nail_tour',
      style: 'custom',
      imageUrl: '/images/gallery-berry.jpg',
      description: 'Efek magnetik cat-eye maroon velvet khas Moudi Beauty yang memantulkan cahaya dari setiap sudut.',
      viewsCount: 465,
      isActive: true,
      uploadedAt: dMinus2,
    },
    {
      id: 'dsn-7',
      title: 'Wispy Doll-Eye Silk Lashes',
      category: 'lashes',
      style: 'minimalist',
      imageUrl: '/images/treatment-eyelash.jpg',
      description: 'Desain spike lembut bergaya Korean wispy yang membingkai mata tampak lebih besar dan manis.',
      viewsCount: 390,
      isActive: true,
      uploadedAt: dMinus4,
    },
    {
      id: 'dsn-8',
      title: 'Champagne Shimmer Bridal',
      category: 'wedding',
      style: 'glitter',
      imageUrl: '/images/treatment-wedding.jpg',
      description: 'Gradasi glitter champagne halus di ujung kuku yang memukau saat foto close-up cincin nikah.',
      viewsCount: 312,
      isActive: true,
      uploadedAt: dMinus1,
    },
    {
      id: 'dsn-9',
      title: 'Ivory Micro-French Pedicure',
      category: 'nails',
      style: 'french',
      imageUrl: '/images/treatment-spa.jpg',
      description: 'Tampilan kuku kaki ekstra bersih dengan micro-French tip putih susu di atas warna sheer nude.',
      viewsCount: 228,
      isActive: true,
      uploadedAt: dMinus1,
    },
  ];

  const schedules: ScheduleSlot[] = [
    {
      id: `sch-${today}-19`,
      date: today,
      slotTime: '19:00',
      serviceType: 'studio',
      status: 'blocked',
      blockReason: 'Sterilisasi alat autoclave & restock bahan harian',
    },
    {
      id: `sch-${dPlus2}-11`,
      date: dPlus2,
      slotTime: '11:00',
      serviceType: 'wedding',
      status: 'available',
      eventTitle: 'Slot Prioritas Home Treatment Wedding',
      eventLocation: 'Area Jakarta Timur & Selatan',
    },
    {
      id: `sch-${dPlus4}-13`,
      date: dPlus4,
      slotTime: '13:00',
      serviceType: 'nail_tour',
      status: 'available',
      eventTitle: 'Moudi Nail Tour — Pop-Up Kota Kasablanka',
      eventLocation: 'Atrium GF Kota Kasablanka, Jakarta',
    },
    {
      id: `sch-${dPlus4}-15`,
      date: dPlus4,
      slotTime: '15:00',
      serviceType: 'nail_tour',
      status: 'available',
      eventTitle: 'Moudi Nail Tour — Pop-Up Kota Kasablanka',
      eventLocation: 'Atrium GF Kota Kasablanka, Jakarta',
    },
  ];

  const bookings: Booking[] = [
    {
      id: 'bk-1',
      bookingCode: 'MB-2601',
      userId: 'usr-cust-1',
      customerName: 'Nadia Larasati',
      customerPhone: '0813-8421-9034',
      serviceType: 'studio',
      bookingDate: today,
      slotTime: '11:00',
      guestCount: 1,
      designReferenceId: 'dsn-1',
      notes: 'Minta bentuk almond medium, tidak terlalu panjang.',
      details: [
        {
          treatmentId: 'trt-2',
          treatmentName: 'Couture Custom Nail Art (10 Jari)',
          unitPrice: 245000,
          quantity: 1,
          subtotal: 245000,
        },
        {
          treatmentId: 'trt-9',
          treatmentName: 'Gentle Removal (Gel Nails / Eyelash)',
          unitPrice: 65000,
          quantity: 1,
          subtotal: 65000,
        },
      ],
      totalPrice: 310000,
      dpAmount: 50000,
      status: 'dikonfirmasi',
      rescheduleStatus: 'none',
      reminderChannel: 'whatsapp',
      reminderSentAt: `${dMinus1} 11:00 WIB`,
      createdAt: `${dMinus4}T04:20:00Z`,
    },
    {
      id: 'bk-2',
      bookingCode: 'MB-2602',
      userId: 'usr-cust-2',
      customerName: 'Rania Dewi',
      customerPhone: '0857-1190-4421',
      serviceType: 'studio',
      bookingDate: today,
      slotTime: '13:00',
      guestCount: 1,
      designReferenceId: 'dsn-7',
      notes: 'Curl C ukuran 9-11-12 natural wispy.',
      details: [
        {
          treatmentId: 'trt-5',
          treatmentName: 'Wispy Natural Eyelash Extension',
          unitPrice: 235000,
          quantity: 1,
          subtotal: 235000,
        },
      ],
      totalPrice: 235000,
      dpAmount: 50000,
      status: 'verifikasi_admin',
      rescheduleStatus: 'none',
      reminderChannel: 'whatsapp',
      createdAt: `${dMinus1}T08:12:00Z`,
    },
    {
      id: 'bk-3',
      bookingCode: 'MB-2603',
      userId: 'usr-cust-3',
      customerName: 'Salsabila Putri',
      customerPhone: '0821-9088-3312',
      serviceType: 'wedding',
      bookingDate: dPlus1,
      slotTime: '15:00',
      guestCount: 3,
      designReferenceId: 'dsn-3',
      eventLocation: 'Hotel Gran Mahakam Kamar 812, Jakarta Selatan',
      notes: '1 CPW + 2 Bridesmaids, tema kebaya ivory champagne.',
      details: [
        {
          treatmentId: 'trt-11',
          treatmentName: 'Home Treatment Wedding (CPW & Bridesmaids)',
          unitPrice: 580000,
          quantity: 3,
          subtotal: 1740000,
        },
      ],
      totalPrice: 1740000,
      dpAmount: 50000,
      status: 'dikonfirmasi',
      rescheduleRequestedDate: dPlus2,
      rescheduleRequestedSlot: '13:00',
      rescheduleReason: 'Jadwal gladi resik akad mundur 1 hari oleh WO.',
      rescheduleStatus: 'pending',
      reminderChannel: 'whatsapp',
      createdAt: `${dMinus6}T06:40:00Z`,
    },
    {
      id: 'bk-4',
      bookingCode: 'MB-2604',
      userId: 'usr-cust-4',
      customerName: 'Clara Wijaya',
      customerPhone: '0812-7761-0029',
      serviceType: 'studio',
      bookingDate: dPlus1,
      slotTime: '11:00',
      guestCount: 1,
      designReferenceId: 'dsn-2',
      notes: 'Mohon pakai lem sensitive jika tambah eyelash.',
      details: [
        {
          treatmentId: 'trt-1',
          treatmentName: 'Signature Russian Manicure & Gel Polish',
          unitPrice: 165000,
          quantity: 1,
          subtotal: 165000,
        },
      ],
      totalPrice: 165000,
      dpAmount: 50000,
      status: 'menunggu_dp',
      rescheduleStatus: 'none',
      reminderChannel: 'email',
      createdAt: `${today}T02:10:00Z`,
    },
    {
      id: 'bk-5',
      bookingCode: 'MB-2605',
      userId: 'usr-cust-5',
      customerName: 'Dinda Pratiwi',
      customerPhone: '0878-5512-6740',
      serviceType: 'nail_tour',
      bookingDate: dPlus4,
      slotTime: '13:00',
      guestCount: 2,
      designReferenceId: 'dsn-6',
      eventLocation: 'Atrium GF Kota Kasablanka, Jakarta',
      notes: 'Datang berdua bersama adik.',
      details: [
        {
          treatmentId: 'trt-12',
          treatmentName: 'Program Nail Tour — Pop-Up Event Edition',
          unitPrice: 175000,
          quantity: 2,
          subtotal: 350000,
        },
      ],
      totalPrice: 350000,
      dpAmount: 50000,
      status: 'verifikasi_admin',
      rescheduleStatus: 'none',
      reminderChannel: 'whatsapp',
      createdAt: `${dMinus1}T10:30:00Z`,
    },
    {
      id: 'bk-6',
      bookingCode: 'MB-2598',
      userId: 'usr-cust-1',
      customerName: 'Nadia Larasati',
      customerPhone: '0813-8421-9034',
      serviceType: 'studio',
      bookingDate: dMinus12,
      slotTime: '15:00',
      guestCount: 1,
      designReferenceId: 'dsn-2',
      notes: 'Pelanggan sangat puas dengan hasil blush sheer.',
      details: [
        {
          treatmentId: 'trt-1',
          treatmentName: 'Signature Russian Manicure & Gel Polish',
          unitPrice: 165000,
          quantity: 1,
          subtotal: 165000,
        },
        {
          treatmentId: 'trt-7',
          treatmentName: 'Keratin Lash Lift & Tint',
          unitPrice: 185000,
          quantity: 1,
          subtotal: 185000,
        },
      ],
      totalPrice: 350000,
      dpAmount: 50000,
      status: 'selesai',
      rescheduleStatus: 'none',
      reminderChannel: 'whatsapp',
      reminderSentAt: `${addDaysIso(today, -13)} 15:00 WIB`,
      createdAt: `${addDaysIso(today, -15)}T07:00:00Z`,
    },
    {
      id: 'bk-7',
      bookingCode: 'MB-2599',
      userId: 'usr-cust-2',
      customerName: 'Rania Dewi',
      customerPhone: '0857-1190-4421',
      serviceType: 'studio',
      bookingDate: dMinus9,
      slotTime: '17:00',
      guestCount: 1,
      designReferenceId: 'dsn-5',
      details: [
        {
          treatmentId: 'trt-6',
          treatmentName: 'Russian Soft Volume Eyelash',
          unitPrice: 315000,
          quantity: 1,
          subtotal: 315000,
        },
      ],
      totalPrice: 315000,
      dpAmount: 50000,
      status: 'selesai',
      rescheduleStatus: 'none',
      reminderChannel: 'whatsapp',
      createdAt: `${addDaysIso(today, -11)}T09:15:00Z`,
    },
    {
      id: 'bk-8',
      bookingCode: 'MB-2600',
      userId: 'usr-cust-5',
      customerName: 'Dinda Pratiwi',
      customerPhone: '0878-5512-6740',
      serviceType: 'studio',
      bookingDate: dMinus6,
      slotTime: '13:00',
      guestCount: 1,
      designReferenceId: 'dsn-9',
      details: [
        {
          treatmentId: 'trt-4',
          treatmentName: 'Royal Botanical Pedicure Spa & Gel',
          unitPrice: 215000,
          quantity: 1,
          subtotal: 215000,
        },
        {
          treatmentId: 'trt-10',
          treatmentName: 'Precision Brows Threading & Soothing Gel',
          unitPrice: 75000,
          quantity: 1,
          subtotal: 75000,
        },
      ],
      totalPrice: 290000,
      dpAmount: 50000,
      status: 'selesai',
      rescheduleStatus: 'none',
      reminderChannel: 'whatsapp',
      createdAt: `${addDaysIso(today, -8)}T05:50:00Z`,
    },
    {
      id: 'bk-9',
      bookingCode: 'MB-2606',
      userId: 'usr-cust-4',
      customerName: 'Clara Wijaya',
      customerPhone: '0812-7761-0029',
      serviceType: 'studio',
      bookingDate: dMinus2,
      slotTime: '15:00',
      guestCount: 1,
      designReferenceId: 'dsn-4',
      details: [
        {
          treatmentId: 'trt-3',
          treatmentName: 'Soft Gel Nail Extension + Color',
          unitPrice: 295000,
          quantity: 1,
          subtotal: 295000,
        },
      ],
      totalPrice: 295000,
      dpAmount: 50000,
      status: 'selesai',
      rescheduleStatus: 'none',
      reminderChannel: 'whatsapp',
      createdAt: `${dMinus4}T11:00:00Z`,
    },
    {
      id: 'bk-10',
      bookingCode: 'MB-2607',
      userId: 'usr-cust-3',
      customerName: 'Salsabila Putri',
      customerPhone: '0821-9088-3312',
      serviceType: 'studio',
      bookingDate: dPlus6,
      slotTime: '11:00',
      guestCount: 1,
      details: [
        {
          treatmentId: 'trt-8',
          treatmentName: 'Eyelash Extension Retouch (2–3 Minggu)',
          unitPrice: 145000,
          quantity: 1,
          subtotal: 145000,
        },
      ],
      totalPrice: 145000,
      dpAmount: 50000,
      status: 'dibatalkan',
      rescheduleStatus: 'none',
      reminderChannel: 'whatsapp',
      createdAt: `${dMinus2}T09:00:00Z`,
    },
  ];

  const payments: Payment[] = [
    {
      id: 'pay-1',
      bookingId: 'bk-1',
      paymentType: 'dp',
      amount: 50000,
      method: 'transfer_bank',
      proofUrl: '/images/hero-studio.jpg',
      proofFileName: 'bukti-bca-nadia-mb2601.jpg',
      status: 'verified',
      verifiedBy: 'Ayunda Putri',
      verifiedAt: `${dMinus4} 13:10 WIB`,
      createdAt: `${dMinus4}T05:00:00Z`,
    },
    {
      id: 'pay-2',
      bookingId: 'bk-2',
      paymentType: 'dp',
      amount: 50000,
      method: 'qris',
      proofUrl: '/images/treatment-eyelash.jpg',
      proofFileName: 'struk-qris-rania-mb2602.jpg',
      status: 'pending',
      createdAt: `${dMinus1}T08:40:00Z`,
    },
    {
      id: 'pay-3',
      bookingId: 'bk-3',
      paymentType: 'dp',
      amount: 50000,
      method: 'transfer_bank',
      proofUrl: '/images/treatment-wedding.jpg',
      proofFileName: 'transfer-dp-wedding-salsabila.jpg',
      status: 'verified',
      verifiedBy: 'Ayunda Putri',
      verifiedAt: `${dMinus6} 14:20 WIB`,
      createdAt: `${dMinus6}T07:05:00Z`,
    },
    {
      id: 'pay-5',
      bookingId: 'bk-5',
      paymentType: 'dp',
      amount: 50000,
      method: 'qris',
      proofUrl: '/images/gallery-berry.jpg',
      proofFileName: 'qris-nailtour-dinda.jpg',
      status: 'pending',
      createdAt: `${dMinus1}T10:55:00Z`,
    },
    {
      id: 'pay-6a',
      bookingId: 'bk-6',
      paymentType: 'dp',
      amount: 50000,
      method: 'transfer_bank',
      status: 'verified',
      verifiedBy: 'Ayunda Putri',
      verifiedAt: `${addDaysIso(today, -14)} 10:00 WIB`,
      createdAt: `${addDaysIso(today, -15)}T07:30:00Z`,
    },
    {
      id: 'pay-6b',
      bookingId: 'bk-6',
      paymentType: 'pelunasan',
      amount: 300000,
      method: 'qris',
      status: 'verified',
      verifiedBy: 'Ayunda Putri',
      verifiedAt: `${dMinus12} 17:15 WIB`,
      createdAt: `${dMinus12}T10:15:00Z`,
    },
    {
      id: 'pay-7a',
      bookingId: 'bk-7',
      paymentType: 'dp',
      amount: 50000,
      method: 'qris',
      status: 'verified',
      verifiedBy: 'Ayunda Putri',
      createdAt: `${addDaysIso(today, -11)}T09:40:00Z`,
    },
    {
      id: 'pay-7b',
      bookingId: 'bk-7',
      paymentType: 'pelunasan',
      amount: 265000,
      method: 'transfer_bank',
      status: 'verified',
      verifiedBy: 'Ayunda Putri',
      createdAt: `${dMinus9}T12:10:00Z`,
    },
    {
      id: 'pay-8a',
      bookingId: 'bk-8',
      paymentType: 'dp',
      amount: 50000,
      method: 'transfer_bank',
      status: 'verified',
      verifiedBy: 'Ayunda Putri',
      createdAt: `${addDaysIso(today, -8)}T06:15:00Z`,
    },
    {
      id: 'pay-8b',
      bookingId: 'bk-8',
      paymentType: 'pelunasan',
      amount: 240000,
      method: 'tunai',
      status: 'verified',
      verifiedBy: 'Ayunda Putri',
      createdAt: `${dMinus6}T08:30:00Z`,
    },
    {
      id: 'pay-9a',
      bookingId: 'bk-9',
      paymentType: 'dp',
      amount: 50000,
      method: 'qris',
      status: 'verified',
      verifiedBy: 'Ayunda Putri',
      createdAt: `${dMinus4}T11:20:00Z`,
    },
    {
      id: 'pay-9b',
      bookingId: 'bk-9',
      paymentType: 'pelunasan',
      amount: 245000,
      method: 'qris',
      status: 'verified',
      verifiedBy: 'Ayunda Putri',
      createdAt: `${dMinus2}T10:40:00Z`,
    },
  ];

  const testimonials: Testimonial[] = [
    {
      id: 'tst-1',
      customerName: 'Nadia Larasati',
      treatmentLabel: 'Couture Custom Nail Art',
      rating: 5,
      content:
        'Russian manicure-nya rapi banget sampai kutikula bersih sempurna! Sudah 3 minggu lebih gel polish berry chrome-nya masih mengilap dan tidak ada yang terkelupas sedikit pun.',
      photoUrl: '/images/gallery-berry.jpg',
      isPublished: true,
      createdAt: dMinus12,
    },
    {
      id: 'tst-2',
      customerName: 'Salsabila Putri',
      treatmentLabel: 'Home Treatment Wedding',
      rating: 5,
      content:
        'Terima kasih tim Moudi Beauty sudah datang tepat waktu ke hotel untuk persiapan akad! Kuku bridal pearl aku dan 2 bridesmaids cantik banget pas difoto close-up cincin.',
      photoUrl: '/images/treatment-wedding.jpg',
      isPublished: true,
      createdAt: dMinus9,
    },
    {
      id: 'tst-3',
      customerName: 'Rania Dewi',
      treatmentLabel: 'Wispy Natural Eyelash Extension',
      rating: 5,
      content:
        'Mata aku sensitif tapi di sini sama sekali tidak perih. Hasil wispy-nya super ringan kayak bulu mata asli dan studio di Ciracas wangi, bersih, nyaman banget.',
      photoUrl: '/images/treatment-eyelash.jpg',
      isPublished: true,
      createdAt: dMinus6,
    },
    {
      id: 'tst-4',
      customerName: 'Dinda Pratiwi',
      treatmentLabel: 'Royal Botanical Pedicure Spa',
      rating: 5,
      content:
        'Rendaman kaki mawar dan pijatannya bikin rileks banget sepulang kerja. Booking slot online juga praktis karena langsung kelihatan jam yang kosong.',
      photoUrl: '/images/treatment-spa.jpg',
      isPublished: true,
      createdAt: dMinus4,
    },
    {
      id: 'tst-5',
      customerName: 'Clara Wijaya',
      treatmentLabel: 'Soft Gel Nail Extension',
      rating: 5,
      content:
        'Baru pertama kali coba extension kuku dan ternyata ringan banget dipakai ngetik seharian! Kak Ayunda sabar banget bantuin pilih warna yang cocok di kulit.',
      photoUrl: '/images/treatment-nail-art.jpg',
      isPublished: true,
      createdAt: dMinus2,
    },
    {
      id: 'tst-6',
      customerName: 'Karina Melati',
      treatmentLabel: 'Keratin Lash Lift & Tint',
      rating: 5,
      content:
        'Sudah hampir 6 minggu bulu mata asli masih lentik naik cantik. Sangat direkomendasikan buat yang mau tampil rapi tanpa maskara tiap pagi.',
      isPublished: true,
      createdAt: dMinus1,
    },
    {
      id: 'tst-7',
      customerName: 'Aulia Ramadhani',
      treatmentLabel: 'Program Nail Tour Pop-Up',
      rating: 5,
      content:
        'Ketemu booth Moudi Beauty saat Nail Tour, antreannya tertib karena pakai sistem slot. Langsung ketagihan mau booking lagi ke studio Ciracas!',
      isPublished: false,
      createdAt: today,
    },
  ];

  const settings: SalonSettings = {
    salonName: 'Moudi Beauty',
    slogan: 'Nail It, Lash It, Love It!',
    subSlogan: 'Tampil Percaya Diri, Mata Memikat, Jari Terpikat',
    aboutStory:
      'Berdiri sejak tahun 2022 di Ciracas, Jakarta Timur, Moudi Beauty lahir dari kecintaan kami terhadap seni kecantikan detail yang higienis, menenangkan, dan ramah bagi setiap wanita. Berawal dari ruang studio intim dengan satu meja manicure, kini Moudi Beauty melayani perawatan studio harian, Home Treatment Wedding bagi calon pengantin & bridesmaids di seluruh Jabodetabek, hingga rangkaian Program Nail Tour di berbagai pusat gaya hidup.',
    vision:
      'Menjadi butik kecantikan kuku dan bulu mata terpercaya di Jakarta Timur yang menghadirkan standar sterilitas tinggi, desain estetis modern, dan pengalaman reservasi digital yang praktis.',
    missions: [
      'Menjaga sterilitas alat berstandar autoclave dan menggunakan produk gel serta lem hypoallergenic berkualitas premium.',
      'Menyediakan sistem reservasi slot real-time yang transparan, bebas bentrok jadwal, dengan pengingat otomatis yang ramah.',
      'Menghadirkan karya nail art & eyelash personal yang meningkatkan rasa percaya diri pelanggan di momen harian maupun hari pernikahan.',
    ],
    address: 'Jl. Raya Ciracas No. 48, Kel. Ciracas, Kec. Ciracas, Jakarta Timur 13740',
    mapsUrl:
      'https://www.google.com/maps?q=Ciracas,+Jakarta+Timur&output=embed',
    whatsappNumber: '0812-8890-2410',
    email: 'halo@moudibeauty.id',
    weekdayHours: 'Senin – Sabtu · 09:00 – 20:00 WIB',
    sundayHours: 'Minggu · 10:00 – 18:00 WIB',
    instagramHandle: '@moudibeauty.id',
    tiktokHandle: '@moudibeauty.studio',
    bankName: 'Bank BCA',
    bankAccount: '5475-8821-90',
    bankHolder: 'Ayunda Putri (Moudi Beauty)',
    defaultDpAmount: 50000,
    lateToleranceMinutes: 15,
    autoReminderEnabled: true,
    reminderHoursBefore: 24,
    reminderTemplate:
      'Halo Kak {nama}, ini pengingat ramah dari Moudi Beauty untuk jadwal {layanan} pada {tanggal} pukul {jam} WIB. Mohon hadir maksimal 15 menit sebelum toleransi keterlambatan ya Kak!',
  };

  const auditLogs: AuditLog[] = [
    {
      id: 'log-1',
      actorName: 'Ayunda Putri',
      action: 'Verifikasi DP',
      target: 'Booking #MB-2601',
      summary: 'Bukti transfer BCA Rp 50.000 diverifikasi, slot 11:00 WIB terkunci.',
      createdAt: `${dMinus4} 13:10 WIB`,
    },
    {
      id: 'log-2',
      actorName: 'Ayunda Putri',
      action: 'Pemblokiran Slot',
      target: `${today} · 19:00 WIB`,
      summary: 'Slot ditutup untuk jadwal sterilisasi autoclave & restock harian.',
      createdAt: `${dMinus1} 18:20 WIB`,
    },
    {
      id: 'log-3',
      actorName: 'Ayunda Putri',
      action: 'Update Pengaturan',
      target: 'Auto-Reminder',
      summary: 'Pengingat otomatis WhatsApp aktif H-24 jam sebelum sesi treatment.',
      createdAt: `${dMinus2} 10:05 WIB`,
    },
  ];

  return {
    users,
    treatments,
    designs,
    schedules,
    bookings,
    payments,
    testimonials,
    settings,
    auditLogs,
  };
}
