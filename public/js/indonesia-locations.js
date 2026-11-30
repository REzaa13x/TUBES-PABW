/**
 * Data lengkap 38 Provinsi di Indonesia beserta Kota/Kabupaten utamanya.
 * Digunakan di form admin kampanye donasi (create & edit).
 */
const indonesiaProvinces = [
    'Aceh',
    'Sumatera Utara',
    'Sumatera Barat',
    'Riau',
    'Jambi',
    'Sumatera Selatan',
    'Bengkulu',
    'Lampung',
    'Kepulauan Bangka Belitung',
    'Kepulauan Riau',
    'DKI Jakarta',
    'Jawa Barat',
    'Jawa Tengah',
    'DI Yogyakarta',
    'Jawa Timur',
    'Banten',
    'Bali',
    'Nusa Tenggara Barat',
    'Nusa Tenggara Timur',
    'Kalimantan Barat',
    'Kalimantan Tengah',
    'Kalimantan Selatan',
    'Kalimantan Timur',
    'Kalimantan Utara',
    'Sulawesi Utara',
    'Sulawesi Tengah',
    'Sulawesi Selatan',
    'Sulawesi Tenggara',
    'Gorontalo',
    'Sulawesi Barat',
    'Maluku',
    'Maluku Utara',
    'Papua',
    'Papua Barat',
    'Papua Selatan',
    'Papua Tengah',
    'Papua Pegunungan',
    'Papua Barat Daya'
];

const indonesiaLocations = {
    'Aceh': [
        'Kota Banda Aceh', 'Kota Sabang', 'Kota Langsa', 'Kota Lhokseumawe', 'Kota Subulussalam',
        'Kab. Aceh Besar', 'Kab. Pidie', 'Kab. Pidie Jaya', 'Kab. Bireuen', 'Kab. Aceh Utara',
        'Kab. Aceh Timur', 'Kab. Aceh Tamiang', 'Kab. Aceh Tengah', 'Kab. Bener Meriah',
        'Kab. Aceh Barat', 'Kab. Aceh Jaya', 'Kab. Nagan Raya', 'Kab. Aceh Barat Daya',
        'Kab. Aceh Selatan', 'Kab. Aceh Singkil', 'Kab. Simeulue', 'Kab. Aceh Tenggara', 'Kab. Gayo Lues'
    ],
    'Sumatera Utara': [
        'Kota Medan', 'Kota Binjai', 'Kota Tebing Tinggi', 'Kota Pematangsiantar', 'Kota Tanjungbalai',
        'Kota Sibolga', 'Kota Padang Sidempuan', 'Kota Gunungsitoli',
        'Kab. Deli Serdang', 'Kab. Serdang Bedagai', 'Kab. Langkat', 'Kab. Karo', 'Kab. Dairi',
        'Kab. Simalungun', 'Kab. Asahan', 'Kab. Batu Bara', 'Kab. Labuhanbatu',
        'Kab. Labuhanbatu Selatan', 'Kab. Labuhanbatu Utara', 'Kab. Tapanuli Utara',
        'Kab. Tapanuli Tengah', 'Kab. Tapanuli Selatan', 'Kab. Humbang Hasundutan',
        'Kab. Toba', 'Kab. Samosir', 'Kab. Pakpak Bharat', 'Kab. Nias', 'Kab. Nias Selatan',
        'Kab. Nias Utara', 'Kab. Nias Barat', 'Kab. Mandailing Natal', 'Kab. Padang Lawas',
        'Kab. Padang Lawas Utara'
    ],
    'Sumatera Barat': [
        'Kota Padang', 'Kota Bukittinggi', 'Kota Payakumbuh', 'Kota Solok', 'Kota Sawahlunto',
        'Kota Padang Panjang', 'Kota Pariaman',
        'Kab. Pesisir Selatan', 'Kab. Solok', 'Kab. Solok Selatan', 'Kab. Sijunjung',
        'Kab. Tanah Datar', 'Kab. Agam', 'Kab. Lima Puluh Kota', 'Kab. Padang Pariaman',
        'Kab. Pasaman', 'Kab. Pasaman Barat', 'Kab. Dharmasraya', 'Kab. Kepulauan Mentawai'
    ],
    'Riau': [
        'Kota Pekanbaru', 'Kota Dumai',
        'Kab. Kampar', 'Kab. Rokan Hulu', 'Kab. Rokan Hilir', 'Kab. Bengkalis',
        'Kab. Siak', 'Kab. Indragiri Hulu', 'Kab. Indragiri Hilir', 'Kab. Pelalawan',
        'Kab. Kuantan Singingi', 'Kab. Kepulauan Meranti'
    ],
    'Jambi': [
        'Kota Jambi', 'Kota Sungai Penuh',
        'Kab. Muaro Jambi', 'Kab. Batanghari', 'Kab. Tanjung Jabung Barat',
        'Kab. Tanjung Jabung Timur', 'Kab. Bungo', 'Kab. Tebo', 'Kab. Merangin',
        'Kab. Sarolangun', 'Kab. Kerinci'
    ],
    'Sumatera Selatan': [
        'Kota Palembang', 'Kota Prabumulih', 'Kota Lubuklinggau', 'Kota Pagar Alam',
        'Kab. Ogan Komering Ulu', 'Kab. Ogan Komering Ulu Timur', 'Kab. Ogan Komering Ulu Selatan',
        'Kab. Ogan Komering Ilir', 'Kab. Ogan Ilir', 'Kab. Muara Enim', 'Kab. Lahat',
        'Kab. Musi Rawas', 'Kab. Musi Rawas Utara', 'Kab. Musi Banyuasin',
        'Kab. Banyuasin', 'Kab. Empat Lawang', 'Kab. Penukal Abab Lematang Ilir'
    ],
    'Bengkulu': [
        'Kota Bengkulu',
        'Kab. Bengkulu Selatan', 'Kab. Bengkulu Utara', 'Kab. Bengkulu Tengah',
        'Kab. Rejang Lebong', 'Kab. Lebong', 'Kab. Kepahiang', 'Kab. Seluma',
        'Kab. Kaur', 'Kab. Mukomuko'
    ],
    'Lampung': [
        'Kota Bandar Lampung', 'Kota Metro',
        'Kab. Lampung Selatan', 'Kab. Lampung Tengah', 'Kab. Lampung Utara',
        'Kab. Lampung Barat', 'Kab. Lampung Timur', 'Kab. Tanggamus', 'Kab. Pesawaran',
        'Kab. Pringsewu', 'Kab. Way Kanan', 'Kab. Tulang Bawang', 'Kab. Tulang Bawang Barat',
        'Kab. Mesuji', 'Kab. Pesisir Barat'
    ],
    'Kepulauan Bangka Belitung': [
        'Kota Pangkal Pinang',
        'Kab. Bangka', 'Kab. Bangka Barat', 'Kab. Bangka Tengah', 'Kab. Bangka Selatan',
        'Kab. Belitung', 'Kab. Belitung Timur'
    ],
    'Kepulauan Riau': [
        'Kota Batam', 'Kota Tanjungpinang',
        'Kab. Bintan', 'Kab. Karimun', 'Kab. Natuna', 'Kab. Lingga', 'Kab. Kepulauan Anambas'
    ],
    'DKI Jakarta': [
        'Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Barat', 'Jakarta Utara', 'Jakarta Timur',
        'Kepulauan Seribu'
    ],
    'Jawa Barat': [
        'Kota Bandung', 'Kota Bogor', 'Kota Depok', 'Kota Bekasi', 'Kota Cirebon',
        'Kota Sukabumi', 'Kota Cimahi', 'Kota Tasikmalaya', 'Kota Banjar',
        'Kab. Bandung', 'Kab. Bandung Barat', 'Kab. Bogor', 'Kab. Bekasi', 'Kab. Cianjur',
        'Kab. Cirebon', 'Kab. Garut', 'Kab. Indramayu', 'Kab. Karawang', 'Kab. Kuningan',
        'Kab. Majalengka', 'Kab. Pangandaran', 'Kab. Purwakarta', 'Kab. Subang',
        'Kab. Sukabumi', 'Kab. Sumedang', 'Kab. Tasikmalaya'
    ],
    'Jawa Tengah': [
        'Kota Semarang', 'Kota Surakarta', 'Kota Magelang', 'Kota Salatiga',
        'Kota Pekalongan', 'Kota Tegal',
        'Kab. Semarang', 'Kab. Kendal', 'Kab. Demak', 'Kab. Grobogan', 'Kab. Pekalongan',
        'Kab. Batang', 'Kab. Pemalang', 'Kab. Tegal', 'Kab. Brebes', 'Kab. Purbalingga',
        'Kab. Banjarnegara', 'Kab. Banyumas', 'Kab. Cilacap', 'Kab. Kebumen', 'Kab. Purworejo',
        'Kab. Magelang', 'Kab. Wonosobo', 'Kab. Temanggung', 'Kab. Boyolali', 'Kab. Klaten',
        'Kab. Sukoharjo', 'Kab. Karanganyar', 'Kab. Wonogiri', 'Kab. Sragen', 'Kab. Blora',
        'Kab. Rembang', 'Kab. Pati', 'Kab. Kudus', 'Kab. Jepara'
    ],
    'DI Yogyakarta': [
        'Kota Yogyakarta',
        'Kab. Sleman', 'Kab. Bantul', 'Kab. Kulon Progo', 'Kab. Gunungkidul'
    ],
    'Jawa Timur': [
        'Kota Surabaya', 'Kota Malang', 'Kota Batu', 'Kota Kediri', 'Kota Blitar',
        'Kota Madiun', 'Kota Mojokerto', 'Kota Pasuruan', 'Kota Probolinggo',
        'Kab. Sidoarjo', 'Kab. Gresik', 'Kab. Lamongan', 'Kab. Tuban', 'Kab. Bojonegoro',
        'Kab. Mojokerto', 'Kab. Jombang', 'Kab. Nganjuk', 'Kab. Madiun', 'Kab. Magetan',
        'Kab. Ngawi', 'Kab. Ponorogo', 'Kab. Pacitan', 'Kab. Trenggalek', 'Kab. Tulungagung',
        'Kab. Kediri', 'Kab. Blitar', 'Kab. Malang', 'Kab. Pasuruan', 'Kab. Probolinggo',
        'Kab. Lumajang', 'Kab. Jember', 'Kab. Bondowoso', 'Kab. Situbondo', 'Kab. Banyuwangi',
        'Kab. Bangkalan', 'Kab. Sampang', 'Kab. Pamekasan', 'Kab. Sumenep'
    ],
    'Banten': [
        'Kota Serang', 'Kota Cilegon', 'Kota Tangerang', 'Kota Tangerang Selatan',
        'Kab. Serang', 'Kab. Pandeglang', 'Kab. Lebak', 'Kab. Tangerang'
    ],
    'Bali': [
        'Kota Denpasar',
        'Kab. Badung', 'Kab. Gianyar', 'Kab. Tabanan', 'Kab. Bangli',
        'Kab. Klungkung', 'Kab. Karangasem', 'Kab. Buleleng', 'Kab. Jembrana'
    ],
    'Nusa Tenggara Barat': [
        'Kota Mataram', 'Kota Bima',
        'Kab. Lombok Barat', 'Kab. Lombok Tengah', 'Kab. Lombok Timur', 'Kab. Lombok Utara',
        'Kab. Sumbawa', 'Kab. Sumbawa Barat', 'Kab. Dompu', 'Kab. Bima'
    ],
    'Nusa Tenggara Timur': [
        'Kota Kupang',
        'Kab. Kupang', 'Kab. Timor Tengah Selatan', 'Kab. Timor Tengah Utara', 'Kab. Belu',
        'Kab. Malaka', 'Kab. Alor', 'Kab. Flores Timur', 'Kab. Sikka', 'Kab. Ende',
        'Kab. Nagekeo', 'Kab. Ngada', 'Kab. Manggarai', 'Kab. Manggarai Barat',
        'Kab. Manggarai Timur', 'Kab. Sumba Timur', 'Kab. Sumba Tengah',
        'Kab. Sumba Barat', 'Kab. Sumba Barat Daya', 'Kab. Lembata', 'Kab. Rote Ndao', 'Kab. Sabu Raijua'
    ],
    'Kalimantan Barat': [
        'Kota Pontianak', 'Kota Singkawang',
        'Kab. Kubu Raya', 'Kab. Mempawah', 'Kab. Sambas', 'Kab. Bengkayang', 'Kab. Landak',
        'Kab. Sanggau', 'Kab. Sekadau', 'Kab. Sintang', 'Kab. Melawi', 'Kab. Kapuas Hulu',
        'Kab. Kayong Utara', 'Kab. Ketapang'
    ],
    'Kalimantan Tengah': [
        'Kota Palangka Raya',
        'Kab. Kotawaringin Barat', 'Kab. Kotawaringin Timur', 'Kab. Kapuas', 'Kab. Barito Selatan',
        'Kab. Barito Utara', 'Kab. Barito Timur', 'Kab. Murung Raya', 'Kab. Pulang Pisau',
        'Kab. Gunung Mas', 'Kab. Katingan', 'Kab. Seruyan', 'Kab. Sukamara', 'Kab. Lamandau'
    ],
    'Kalimantan Selatan': [
        'Kota Banjarmasin', 'Kota Banjarbaru',
        'Kab. Banjar', 'Kab. Tanah Laut', 'Kab. Tanah Bumbu', 'Kab. Kotabaru',
        'Kab. Tapin', 'Kab. Hulu Sungai Selatan', 'Kab. Hulu Sungai Tengah',
        'Kab. Hulu Sungai Utara', 'Kab. Barito Kuala', 'Kab. Tabalong', 'Kab. Balangan'
    ],
    'Kalimantan Timur': [
        'Kota Samarinda', 'Kota Balikpapan', 'Kota Bontang',
        'Kab. Kutai Kartanegara', 'Kab. Kutai Barat', 'Kab. Kutai Timur', 'Kab. Berau',
        'Kab. Paser', 'Kab. Penajam Paser Utara', 'Kab. Mahakam Ulu'
    ],
    'Kalimantan Utara': [
        'Kota Tarakan',
        'Kab. Bulungan', 'Kab. Malinau', 'Kab. Nunukan', 'Kab. Tana Tidung'
    ],
    'Sulawesi Utara': [
        'Kota Manado', 'Kota Bitung', 'Kota Tomohon', 'Kota Kotamobagu',
        'Kab. Minahasa', 'Kab. Minahasa Selatan', 'Kab. Minahasa Utara', 'Kab. Minahasa Tenggara',
        'Kab. Bolaang Mongondow', 'Kab. Bolaang Mongondow Utara', 'Kab. Bolaang Mongondow Selatan',
        'Kab. Bolaang Mongondow Timur', 'Kab. Kepulauan Sangihe', 'Kab. Kepulauan Talaud',
        'Kab. Kepulauan Siau Tagulandang Biaro'
    ],
    'Sulawesi Tengah': [
        'Kota Palu',
        'Kab. Donggala', 'Kab. Sigi', 'Kab. Parigi Moutong', 'Kab. Poso', 'Kab. Tojo Una-Una',
        'Kab. Toli-Toli', 'Kab. Buol', 'Kab. Banggai', 'Kab. Banggai Kepulauan',
        'Kab. Banggai Laut', 'Kab. Morowali', 'Kab. Morowali Utara'
    ],
    'Sulawesi Selatan': [
        'Kota Makassar', 'Kota Parepare', 'Kota Palopo',
        'Kab. Gowa', 'Kab. Maros', 'Kab. Takalar', 'Kab. Jeneponto', 'Kab. Bantaeng',
        'Kab. Bulukumba', 'Kab. Selayar', 'Kab. Sinjai', 'Kab. Bone', 'Kab. Soppeng',
        'Kab. Wajo', 'Kab. Barru', 'Kab. Pangkajene dan Kepulauan', 'Kab. Pinrang',
        'Kab. Sidenreng Rappang', 'Kab. Enrekang', 'Kab. Luwu', 'Kab. Luwu Utara',
        'Kab. Luwu Timur', 'Kab. Tana Toraja', 'Kab. Toraja Utara'
    ],
    'Sulawesi Tenggara': [
        'Kota Kendari', 'Kota Bau-Bau',
        'Kab. Konawe', 'Kab. Konawe Selatan', 'Kab. Konawe Utara', 'Kab. Konawe Kepulauan',
        'Kab. Kolaka', 'Kab. Kolaka Utara', 'Kab. Kolaka Timur', 'Kab. Muna',
        'Kab. Muna Barat', 'Kab. Buton', 'Kab. Buton Selatan', 'Kab. Buton Utara',
        'Kab. Buton Tengah', 'Kab. Wakatobi', 'Kab. Bombana'
    ],
    'Gorontalo': [
        'Kota Gorontalo',
        'Kab. Gorontalo', 'Kab. Gorontalo Utara', 'Kab. Bone Bolango', 'Kab. Boalemo', 'Kab. Pohuwato'
    ],
    'Sulawesi Barat': [
        'Kab. Mamuju', 'Kab. Mamuju Tengah', 'Kab. Pasangkayu', 'Kab. Polewali Mandar',
        'Kab. Majene', 'Kab. Mamasa'
    ],
    'Maluku': [
        'Kota Ambon', 'Kota Tual',
        'Kab. Maluku Tengah', 'Kab. Maluku Tenggara', 'Kab. Maluku Tenggara Barat',
        'Kab. Maluku Barat Daya', 'Kab. Buru', 'Kab. Buru Selatan',
        'Kab. Seram Bagian Barat', 'Kab. Seram Bagian Timur', 'Kab. Kepulauan Aru'
    ],
    'Maluku Utara': [
        'Kota Ternate', 'Kota Tidore Kepulauan',
        'Kab. Halmahera Barat', 'Kab. Halmahera Tengah', 'Kab. Halmahera Utara',
        'Kab. Halmahera Selatan', 'Kab. Halmahera Timur', 'Kab. Kepulauan Sula',
        'Kab. Pulau Morotai', 'Kab. Pulau Taliabu'
    ],
    'Papua': [
        'Kota Jayapura',
        'Kab. Jayapura', 'Kab. Sarmi', 'Kab. Keerom', 'Kab. Mamberamo Raya',
        'Kab. Kepulauan Yapen', 'Kab. Waropen', 'Kab. Supiori', 'Kab. Biak Numfor'
    ],
    'Papua Barat': [
        'Kota Manokwari',
        'Kab. Manokwari Selatan', 'Kab. Pegunungan Arfak', 'Kab. Teluk Bintuni',
        'Kab. Teluk Wondama', 'Kab. Kaimana'
    ],
    'Papua Selatan': [
        'Kab. Merauke', 'Kab. Boven Digoel', 'Kab. Mappi', 'Kab. Asmat'
    ],
    'Papua Tengah': [
        'Kab. Nabire', 'Kab. Paniai', 'Kab. Deiyai', 'Kab. Dogiyai',
        'Kab. Intan Jaya', 'Kab. Mimika', 'Kab. Puncak', 'Kab. Puncak Jaya'
    ],
    'Papua Pegunungan': [
        'Kab. Jayawijaya', 'Kab. Lanny Jaya', 'Kab. Mamberamo Tengah',
        'Kab. Yalimo', 'Kab. Yahukimo', 'Kab. Tolikara', 'Kab. Nduga',
        'Kab. Pegunungan Bintang'
    ],
    'Papua Barat Daya': [
        'Kota Sorong',
        'Kab. Sorong', 'Kab. Sorong Selatan', 'Kab. Raja Ampat',
        'Kab. Tambrauw', 'Kab. Maybrat'
    ]
};
