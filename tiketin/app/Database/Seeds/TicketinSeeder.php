<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TicketinSeeder extends Seeder
{
    public function run()
    {
        $db = $this->db;
        foreach ([
            ['name'=>'admin','description'=>'Akses penuh platform'],
            ['name'=>'organizer','description'=>'Pengelola acara'],
            ['name'=>'officer','description'=>'Petugas check-in'],
            ['name'=>'customer','description'=>'Pelanggan'],
        ] as $role) {
            $exists = $db->table('roles')->where('name',$role['name'])->countAllResults();
            if (!$exists) $db->table('roles')->insert($role);
        }

        $roleId = fn(string $name) => $db->table('roles')->where('name',$name)->get()->getRowArray()['id'];
        $password = password_hash('demo123', PASSWORD_DEFAULT);
        foreach ([
            ['role_id'=>$roleId('admin'),'name'=>'Alya Administrator','email'=>'admin@tiketin.demo','password_hash'=>$password,'status'=>1],
            ['role_id'=>$roleId('organizer'),'name'=>'Rina Organizer','email'=>'organizer@tiketin.demo','password_hash'=>$password,'status'=>1],
            ['role_id'=>$roleId('officer'),'name'=>'Bima Petugas','email'=>'officer@tiketin.demo','password_hash'=>$password,'status'=>1],
            ['role_id'=>$roleId('customer'),'name'=>'Dina Pelanggan','email'=>'customer@tiketin.demo','password_hash'=>$password,'status'=>1],
        ] as $user) {
            $exists = $db->table('users')->where('email',$user['email'])->countAllResults();
            if (!$exists) $db->table('users')->insert($user);
        }
        $organizerCount = $db->table('users u')->join('roles r','r.id=u.role_id')->where('r.name','organizer')->where('u.status',1)->countAllResults();
        foreach ([
            ['name'=>'Nadia Organizer','email'=>'organizer2@tiketin.demo'],
            ['name'=>'Dimas Organizer','email'=>'organizer3@tiketin.demo'],
        ] as $organizer) {
            if ($organizerCount >= 3) break;
            $exists = $db->table('users')->where('email',$organizer['email'])->countAllResults();
            if (!$exists) {
                $db->table('users')->insert([
                    'role_id'=>$roleId('organizer'),'name'=>$organizer['name'],'email'=>$organizer['email'],
                    'password_hash'=>$password,'status'=>1,
                ]);
                $organizerCount++;
            }
        }
        foreach([
            ['name'=>'Konser','description'=>'Konser dan pertunjukan musik','status'=>1],
            ['name'=>'Festival','description'=>'Festival seni dan budaya','status'=>1],
            ['name'=>'Seminar','description'=>'Seminar dan konferensi','status'=>1],
            ['name'=>'Workshop','description'=>'Kelas dan pelatihan praktis','status'=>1],
            ['name'=>'Pameran','description'=>'Pameran seni dan produk','status'=>1],
            ['name'=>'Komunitas','description'=>'Kegiatan komunitas dan sosial','status'=>1],
            ['name'=>'Olahraga','description'=>'Turnamen dan kegiatan olahraga','status'=>1],
            ['name'=>'Pendidikan','description'=>'Kegiatan pendidikan dan akademik','status'=>1],
            ['name'=>'Kuliner','description'=>'Festival dan pengalaman kuliner','status'=>1],
            ['name'=>'Teater','description'=>'Pertunjukan teater dan drama','status'=>1],
            ['name'=>'Kelas Kreatif','description'=>'Kelas seni dan desain','status'=>1],
            ['name'=>'Bisnis','description'=>'Forum bisnis dan kewirausahaan','status'=>1],
        ] as $category) {
            $exists=$db->table('event_categories')->where('name',$category['name'])->countAllResults();
            if(!$exists) $db->table('event_categories')->insert($category);
        }
        $organizerIds = array_column($db->table('users u')->select('u.id')->join('roles r','r.id=u.role_id')->where('r.name','organizer')->where('u.status',1)->orderBy('u.id','ASC')->get()->getResultArray(),'id');
        $officerId = $db->table('users')->where('email','officer@tiketin.demo')->get()->getRowArray()['id'];
        $cat = fn(string $name) => $db->table('event_categories')->where('name',$name)->get()->getRowArray()['id'];
        $events = [
            ['Festival','Pink Pop Festival 2026','pink-pop-festival-2026','Festival musik, kuliner, seni visual, dan area komunitas dalam satu malam penuh warna.','https://images.unsplash.com/photo-1501386761578-eac5c94b800a','2026-12-18 18:00:00','2026-12-18 23:00:00','Jakarta Convention Hall','Jl. Gatot Subroto, Jakarta Selatan','Published'],
            ['Konser','Dreamy Night Concert','dreamy-night-concert','Konser intim bertema romantis dengan produksi cahaya dan visual spektakuler.','https://images.unsplash.com/photo-1524368535928-5b5e00ddc76b','2026-12-27 19:30:00','2026-12-27 22:30:00','ICE BSD Hall 2','BSD City, Tangerang','Published'],
            ['Seminar','Creative Business Conference','creative-business-conference','Konferensi kreator, founder, desainer, dan pemasar untuk membangun bisnis relevan.','https://images.unsplash.com/photo-1505373877841-8d25f7d46678','2027-01-21 09:00:00','2027-01-21 16:00:00','The Kasablanka Hall','Jl. Casablanca, Jakarta','Published'],
            ['Workshop','Digital Illustration Masterclass','digital-illustration-masterclass','Kelas ilustrasi digital intensif bersama praktisi profesional dari industri kreatif.','https://images.unsplash.com/photo-1516321318423-f06f85e504b3','2027-01-25 09:30:00','2027-01-25 16:30:00','Creativa Studio','Jl. Cikini Raya, Jakarta Pusat','Published'],
            ['Pameran','Seni Kota: Urban Art Expo','seni-kota-urban-art-expo','Pameran seni urban, instalasi interaktif, market karya lokal, dan talkshow seniman.','https://images.unsplash.com/photo-1549490349-8643362247b5','2027-02-02 10:00:00','2027-02-02 20:00:00','Grand Gallery Surabaya','Jl. Tunjungan No.12, Surabaya','Published'],
            ['Komunitas','Good Circle Community Fest','good-circle-community-fest','Gerak sehat, barter, diskusi lingkungan, dan pertunjukan komunitas akhir pekan.','https://images.unsplash.com/photo-1517457373958-b7bdd4587205','2027-02-08 07:00:00','2027-02-08 13:00:00','Taman Suropati','Menteng, Jakarta Pusat','Published'],
            ['Olahraga','Jakarta Sunrise Run 10K','jakarta-sunrise-run-10k','Lomba lari 10K bertema pagi kota dengan medal finisher dan entertainment.','https://images.unsplash.com/photo-1552674605-db6ffd4facb5','2027-02-15 05:30:00','2027-02-15 10:30:00','GBK Plaza Selatan','Senayan, Jakarta','Published'],
            ['Pendidikan','Education & Future Career Day','education-future-career-day','Eksplorasi jalur pendidikan, portofolio, beasiswa, dan peluang karier masa depan.','https://images.unsplash.com/photo-1523240795612-9a054b0db644','2027-02-20 08:00:00','2027-02-20 17:00:00','Sasana Digital Bandung','Jl. Asia Afrika, Bandung','Published'],
            ['Kuliner','Jakarta Street Food Carnival','jakarta-street-food-carnival','Koleksi kuliner nusantara, demo chef, market produk UMKM, dan live music.','https://images.unsplash.com/photo-1504674900247-0877df9cc836','2027-03-05 12:00:00','2027-03-05 22:00:00','Lapangan Banteng','Sawah Besar, Jakarta','Published'],
            ['Teater','Lara: Kisah di Balik Senyum','lara-teater-kisah-senyum','Pertunjukan teater musikal modern tentang keluarga, mimpi, dan pilihan hidup.','https://images.unsplash.com/photo-1503095396549-807759245b35','2027-03-12 19:00:00','2027-03-12 21:30:00','Teater Jakarta','Taman Ismail Marzuki','Published'],
            ['Kelas Kreatif','Handmade Ceramics Weekend','handmade-ceramics-weekend','Workshop keramik praktis untuk pemula, termasuk material dan karya yang dibawa pulang.','https://images.unsplash.com/photo-1610701596007-11502861dcfa','2027-03-20 09:00:00','2027-03-20 15:00:00','Ruang Tanah Studio','Kemang, Jakarta Selatan','Published'],
            ['Bisnis','Women Founder Summit 2027','women-founder-summit-2027','Summit pengusaha perempuan dengan sesi mentor, funding, networking, dan pitching.','https://images.unsplash.com/photo-1591115765373-5207764f72e7','2027-04-03 08:30:00','2027-04-03 17:00:00','JW Summit Ballroom','Jl. Lingkar Mega Kuningan','Published'],
            ['Festival','Nusantara Color & Culture Fest','nusantara-color-culture-fest','Perayaan budaya nusantara dengan pertunjukan, instalasi seni, dan bazar kreatif keluarga.','https://images.unsplash.com/photo-1492684223066-81342ee5ff30','2027-10-09 10:00:00','2027-10-09 21:00:00','Lapangan Banteng','Jakarta Pusat','Published'],
            ['Konser','Pink Horizon Live','pink-horizon-live','Panggung musik pop dan indie dengan tata cahaya imersif dan area komunitas kreatif.','https://images.unsplash.com/photo-1506157786151-b8491531f063','2027-10-16 18:00:00','2027-10-16 23:00:00','Beach City International Stadium','Ancol, Jakarta','Published'],
            ['Seminar','Ideas to Impact Summit','ideas-to-impact-summit','Forum strategi inovasi, kepemimpinan, dan transformasi digital bersama praktisi lintas industri.','https://images.unsplash.com/photo-1475721027785-f74eccf877e2','2027-10-23 09:00:00','2027-10-23 16:00:00','Mulia Convention Center','Jakarta Selatan','Published'],
            ['Workshop','Build Your Creative Brand','build-your-creative-brand','Lokakarya praktik membangun identitas brand, strategi konten, dan portofolio yang konsisten.','https://images.unsplash.com/photo-1552664730-d307ca884978','2027-10-30 09:00:00','2027-10-30 16:00:00','Ruang Kolaborasi','Bandung','Published'],
            ['Pameran','Ruang Rupa Indonesia Expo','ruang-rupa-indonesia-expo','Pameran karya seni kontemporer, desain produk, dan instalasi dari kreator Indonesia.','https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5','2027-11-06 10:00:00','2027-11-06 20:00:00','Art:1 New Museum','Jakarta Utara','Published'],
            ['Komunitas','Temu Komunitas Kota','temu-komunitas-kota','Hari kolaborasi komunitas dengan kelas terbuka, aksi sosial, dan pertunjukan lokal.','https://images.unsplash.com/photo-1511632765486-a01980e01a18','2027-11-13 08:00:00','2027-11-13 15:00:00','Taman Ismail Marzuki','Jakarta Pusat','Published'],
            ['Olahraga','Jakarta Active Weekend','jakarta-active-weekend','Akhir pekan olahraga dengan fun run, kelas kebugaran, dan tantangan untuk semua level.','https://images.unsplash.com/photo-1517649763962-0c623066013b','2027-11-20 06:00:00','2027-11-20 12:00:00','Gelora Bung Karno','Senayan, Jakarta','Published'],
            ['Pendidikan','Future Learners Education Fair','future-learners-education-fair','Pameran pendidikan dan karier berisi konsultasi kampus, beasiswa, dan kelas inspirasi.','/assets/posters/education-future-career-day.jpg','2027-11-27 09:00:00','2027-11-27 17:00:00','Balai Kartini','Jakarta Selatan','Published'],
            ['Kuliner','Rasa Nusantara Food Market','rasa-nusantara-food-market','Jelajah makanan daerah, demo memasak, dan produk UMKM pilihan dalam satu market.','https://images.unsplash.com/photo-1555939594-58d7cb561ad1','2027-12-04 11:00:00','2027-12-04 21:00:00','Taman Literasi Martha Tiahahu','Jakarta Selatan','Published'],
            ['Teater','Panggung Cerita: Langkah Pulang','panggung-cerita-langkah-pulang','Drama panggung intim tentang persahabatan, keluarga, dan perjalanan menemukan rumah.','https://images.unsplash.com/photo-1503095396549-807759245b35','2027-12-11 19:00:00','2027-12-11 21:30:00','Teater Besar TIM','Jakarta Pusat','Published'],
            ['Kelas Kreatif','Pink Palette Art Class','pink-palette-art-class','Kelas seni santai untuk mengeksplorasi warna, ilustrasi, dan membuat karya personal.','https://images.unsplash.com/photo-1513364776144-60967b0f800f','2027-12-18 09:00:00','2027-12-18 15:00:00','Kala Studio','Jakarta Selatan','Published'],
            ['Bisnis','UMKM Naik Kelas Business Forum','umkm-naik-kelas-business-forum','Forum praktis pemasaran, pengelolaan keuangan, dan akses kemitraan bagi pelaku UMKM.','https://images.unsplash.com/photo-1556761175-b413da4baf72','2027-12-25 09:00:00','2027-12-25 16:00:00','Smesco Convention Hall','Jakarta Selatan','Published'],
            ['Konser','Symphony of the City','symphony-of-the-city','Orkestra modern dan musisi lintas genre dalam pertunjukan malam terbuka.','https://images.unsplash.com/photo-1465847899084-d164df4dedc6','2027-04-17 18:30:00','2027-04-17 22:00:00','Gelora Bung Karno','Senayan, Jakarta','Published'],
            ['Pendidikan','Tech Career Bootcamp Showcase','tech-career-bootcamp-showcase','Demo project peserta bootcamp, sesi hiring, dan pembahasan karier teknologi.','https://images.unsplash.com/photo-1531482615713-2afd69097998','2027-04-24 09:00:00','2027-04-24 16:00:00','Digital Valley','Surabaya','Draft'],
            ['Festival','Jakarta Arts & Culture Parade','jakarta-arts-culture-parade','Pawai budaya, pertunjukan lintas daerah, dan pasar kreatif sepanjang hari.','https://images.unsplash.com/photo-1492684223066-81342ee5ff30','2027-05-01 15:00:00','2027-05-01 22:00:00','Monas Courtyard','Medan Merdeka, Jakarta','Published'],
            ['Festival','Summer Music Garden','summer-music-garden','Festival musik indie di taman terbuka dengan area makanan dan instalasi seni.','https://images.unsplash.com/photo-1506157786151-b8491531f063','2027-05-08 16:00:00','2027-05-08 23:30:00','Sasana Maju Garden','Bandung','Published'],
            ['Konser','Midnight Echo Live','midnight-echo-live','Konser pop alternative dengan penampilan visual dan set akustik eksklusif.','https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f','2027-05-15 19:00:00','2027-05-15 22:30:00','Ciputra Artpreneur','Jakarta','Published'],
            ['Seminar','Future of Digital Marketing','future-digital-marketing','Strategi marketing digital, data, content commerce, dan AI untuk brand modern.','https://images.unsplash.com/photo-1556761175-b413da4baf72','2027-05-22 09:00:00','2027-05-22 16:00:00','Agora Convention','Jakarta Selatan','Published'],
            ['Seminar','Startup Finance & Funding','startup-finance-funding','Sesi finance, valuation, pitching, dan relasi investor untuk startup tahap awal.','https://images.unsplash.com/photo-1556761175-5973dc0f32e7','2027-05-29 09:30:00','2027-05-29 16:30:00','CoHive Plaza','Jakarta Pusat','Published'],
            ['Workshop','Social Media Content Lab','social-media-content-lab','Praktik membuat konten visual, copywriting, dan campaign yang siap dipublikasikan.','https://images.unsplash.com/photo-1542744173-8e7e53415bb0','2027-06-05 08:30:00','2027-06-05 15:30:00','Crea Hub','Surabaya','Published'],
            ['Workshop','UI/UX Portfolio Intensive','uiux-portfolio-intensive','Workshop portofolio UI/UX dengan studi kasus, review mentor, dan presentasi proyek.','https://images.unsplash.com/photo-1552664730-d307ca884978','2027-06-12 09:00:00','2027-06-12 17:00:00','Digital Valley','Bandung','Published'],
            ['Pameran','New Creative Generation','new-creative-generation','Pameran karya desainer muda, fashion, seni digital, dan produk berkelanjutan.','https://images.unsplash.com/photo-1561214115-f2f134cc4912','2027-06-19 10:00:00','2027-06-19 21:00:00','Gedung Kesenian Jakarta','Jakarta Pusat','Published'],
            ['Pameran','Nature & Photography Fair','nature-photography-fair','Pameran fotografi alam, workshop outdoor, dan komunitas pencinta lingkungan.','https://images.unsplash.com/photo-1452780212940-6f5c0d14d848','2027-06-26 09:00:00','2027-06-26 19:00:00','Taman Mini Gallery','Jakarta Timur','Published'],
            ['Komunitas','Sunday Kindness Gathering','sunday-kindness-gathering','Kegiatan berbagi, donor buku, permainan keluarga, dan pertunjukan lokal.','https://images.unsplash.com/photo-1529156069898-49953e39b3ac','2027-07-03 07:30:00','2027-07-03 12:30:00','Senayan Park','Jakarta','Published'],
            ['Komunitas','Green City Volunteer Day','green-city-volunteer-day','Aksi lingkungan, penanaman pohon, edukasi sampah, dan komunitas urban.','https://images.unsplash.com/photo-1559027615-cd4628902d4a','2027-07-10 06:30:00','2027-07-10 13:00:00','Taman Langsat','Jakarta Selatan','Published'],
            ['Olahraga','City Cycling Challenge','city-cycling-challenge','Kegiatan gowes santai dan kompetisi lintas kota dengan kategori pemula hingga elite.','https://images.unsplash.com/photo-1541625602330-2277a4c46182','2027-07-17 05:30:00','2027-07-17 11:00:00','Jalur Car Free Day','Jakarta','Published'],
            ['Olahraga','Beach Volleyball Open','beach-volleyball-open','Turnamen voli pantai terbuka untuk komunitas dan tim amatir.','https://images.unsplash.com/photo-1612872087720-bb876e2e67d1','2027-07-24 07:00:00','2027-07-24 17:00:00','Pantai Lagoon','Ancol, Jakarta','Published'],
            ['Pendidikan','Student Innovation Expo','student-innovation-expo','Pameran karya inovasi pelajar dan mahasiswa dengan sesi demo serta penghargaan.','https://images.unsplash.com/photo-1523240795612-9a054b0db644','2027-07-31 08:00:00','2027-07-31 16:00:00','Balai Pemuda','Surabaya','Published'],
            ['Pendidikan','Scholarship & Study Abroad Fair','scholarship-study-abroad-fair','Informasi beasiswa, kampus luar negeri, tes bahasa, dan konsultasi aplikasi.','https://images.unsplash.com/photo-1523580846011-d3a5bc25702b','2027-08-07 09:00:00','2027-08-07 17:00:00','Balai Kartini','Jakarta Selatan','Published'],
            ['Kuliner','Nusantara Dessert Week','nusantara-dessert-week','Festival jajanan dan dessert nusantara dengan kelas mencicipi dan demo chef.','https://images.unsplash.com/photo-1551024506-0bccd828d307','2027-08-14 11:00:00','2027-08-14 21:00:00','Agora Mall','Jakarta Barat','Published'],
            ['Kuliner','Coffee, Craft & Culture','coffee-craft-culture','Eksibitor kopi lokal, roasting demo, cupping session, dan kreativitas seni.','https://images.unsplash.com/photo-1445116572660-236099ec97a0','2027-08-21 09:00:00','2027-08-21 20:00:00','SCBD Park','Jakarta Selatan','Published'],
            ['Teater','Rumah di Ujung Senja','rumah-di-ujung-senja','Drama panggung tentang persahabatan lintas generasi dalam setting keluarga modern.','https://images.unsplash.com/photo-1507676184212-d03ab07a01bf','2027-08-28 19:30:00','2027-08-28 21:45:00','Gedung Teater Kecil','Jakarta Timur','Published'],
            ['Teater','Musikal Kota Tua','musikal-kota-tua','Pertunjukan musikal bertema sejarah kota dengan koreografi dan musik orkestra.','https://images.unsplash.com/photo-1507924538820-ede94a04019d','2027-09-04 19:00:00','2027-09-04 22:00:00','Taman Ismail Marzuki','Jakarta Pusat','Published'],
            ['Kelas Kreatif','Botanical Watercolor Class','botanical-watercolor-class','Belajar melukis botani menggunakan teknik cat air dari dasar hingga karya jadi.','https://images.unsplash.com/photo-1577083552431-6e5fd01aa342','2027-09-11 09:00:00','2027-09-11 15:00:00','Seni Rupa Studio','Bandung','Published'],
            ['Kelas Kreatif','Leather Craft Workshop','leather-craft-workshop','Pembuatan produk kulit kecil secara manual dengan pendampingan artisan.','https://images.unsplash.com/photo-1531058020387-3be344556be6','2027-09-18 09:00:00','2027-09-18 16:00:00','Craft Hub Kemang','Jakarta Selatan','Published'],
            ['Bisnis','Indonesia Growth Forum','indonesia-growth-forum','Diskusi pertumbuhan bisnis, ekspansi pasar, teknologi, dan kolaborasi lintas sektor.','https://images.unsplash.com/photo-1551836022-d5d88e9218df','2027-09-25 08:30:00','2027-09-25 17:00:00','Pullman Central Park','Jakarta Barat','Published'],
            ['Bisnis','Founder to Founder Meetup','founder-to-founder-meetup','Networking founder, sesi bisnis mentor, dan sharing problem solving operasional.','https://images.unsplash.com/photo-1517245386807-bb43f82c33c4','2027-10-02 13:00:00','2027-10-02 18:30:00','GoWork Satrio','Jakarta Selatan','Published'],
        ];
        foreach ($events as $index => $e) {
            $exists = $db->table('events')->where('slug',$e[2])->countAllResults();
            if ($exists) continue;
            $db->table('events')->insert([
                'organizer_id'=>$organizerIds[$index % count($organizerIds)],'category_id'=>$cat($e[0]),'title'=>$e[1],'slug'=>$e[2],'description'=>$e[3],
                'poster'=>str_starts_with($e[4], 'https://images.unsplash.com/') ? $e[4].'?auto=format&fit=crop&w=1200&q=85' : $e[4],'starts_at'=>$e[5],'ends_at'=>$e[6],
                'venue'=>$e[7],'address'=>$e[8],'timezone'=>'Asia/Jakarta','status'=>$e[9],
            ]);
        }
        $allEvents = $db->table('events')->orderBy('id','ASC')->get()->getResultArray();
        $ticketRows=[];
        foreach($allEvents as $index=>$event){
            if ($db->table('ticket_categories')->where('event_id',$event['id'])->countAllResults()) {
                $db->table('ticket_categories')->where('event_id',$event['id'])->update(['sale_end'=>$event['starts_at']]);
                continue;
            }
            $base = [175000,250000,350000,75000,180000,45000,150000,85000,120000,200000,225000,300000,400000,100000][$index] ?? 150000;
            $ticketRows[]=['event_id'=>$event['id'],'name'=>'Regular','description'=>'Tiket masuk standar','price'=>$base,'quota'=>300,'reserved_qty'=>0,'sold_qty'=>($index*17)%120,'max_per_order'=>5,'sale_start'=>'2026-10-01 00:00:00','sale_end'=>$event['starts_at'],'status'=>1];
            $ticketRows[]=['event_id'=>$event['id'],'name'=>'VIP','description'=>'Akses area khusus dan fasilitas tambahan','price'=>$base*2,'quota'=>80,'reserved_qty'=>0,'sold_qty'=>($index*7)%35,'max_per_order'=>4,'sale_start'=>'2026-10-01 00:00:00','sale_end'=>$event['starts_at'],'status'=>1];
        }
        if ($ticketRows) $db->table('ticket_categories')->insertBatch($ticketRows);
        $eventId = $db->table('events')->where('slug','pink-pop-festival-2026')->get()->getRowArray()['id'];
        foreach ($allEvents as $event) {
            $assigned = $db->table('event_officers')->where('event_id',$event['id'])->where('officer_id',$officerId)->countAllResults();
            if (!$assigned && $event['status']==='Published') {
                $db->table('event_officers')->insert(['event_id'=>$event['id'],'officer_id'=>$officerId,'assigned_at'=>date('Y-m-d H:i:s'),'status'=>1]);
            }
        }
    }
}
