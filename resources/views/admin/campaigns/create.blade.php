@extends('admin.layouts.master')

@section('content')
<div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700">
        Buat Kampanye Donasi Baru
    </h2>

    <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md">

        {{-- Error Message --}}
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        {{-- Form Start --}}
        <form action="{{ route('admin.campaigns.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- 1. Title --}}
            <label class="block text-sm">
                <span class="text-gray-700">Judul Kampanye Donasi</span>
                <input name="title" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" placeholder="Contoh: Bantu Korban Bencana Alam..." required />
            </label>

            {{-- 2. Description --}}
            <label class="block mt-4 text-sm">
                <span class="text-gray-700">Deskripsi Lengkap</span>
                <textarea name="description" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-textarea" rows="5" placeholder="Jelaskan tujuan dan kebutuhan kampanye donasi ini..." required></textarea>
            </label>

            {{-- 3. Grid (Target Amount & Current Amount) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <label class="block text-sm">
                    <span class="text-gray-700">Target Donasi (Rp)</span>
                    <input type="number" name="target_amount" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" placeholder="10000000" required />
                </label>

                <label class="block text-sm">
                    <span class="text-gray-700">Donasi Terkumpul (Rp)</span>
                    <input type="number" name="current_amount" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" placeholder="0" />
                </label>
            </div>

            {{-- 4. Grid (Status & End Date) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <label class="block text-sm">
                    <span class="text-gray-700">Status</span>
                    <select name="status" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-select">
                        <option value="pending" selected>Pending (Menunggu ACC Validator)</option>
                        <option value="verified">Verified (Langsung Terbit)</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </label>

                <label class="block text-sm">
                    <span class="text-gray-700">Tanggal Berakhir</span>
                    <input type="date" name="end_date" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" required min="{{ date('Y-m-d') }}" />
                </label>
            </div>

            {{-- 5. Yayasan --}}
            <label class="block mt-4 text-sm">
                <span class="text-gray-700">Nama Yayasan</span>
                <input name="yayasan" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" placeholder="Contoh: Yayasan Peduli Lingkungan Indonesia" />
            </label>

            {{-- 6. Kategori --}}
            <label class="block mt-4 text-sm">
                <span class="text-gray-700">Kategori Kampanye</span>
                <select name="kategori" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-select" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Lingkungan">Lingkungan</option>
                    <option value="Kesehatan">Kesehatan</option>
                    <option value="Pendidikan">Pendidikan</option>
                    <option value="Sosial Kemanusiaan">Sosial Kemanusiaan</option>
                    <option value="Bencana Alam">Bencana Alam</option>
                </select>
            </label>

            {{-- 7. Lokasi Kampanye --}}
            <div class="mt-6 p-4 rounded-xl border border-gray-100 bg-gray-50/50 space-y-4">
                <span class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-600">
                    <i class="fas fa-map-marked-alt text-purple-600 text-sm"></i> Detail Lokasi Donasi
                </span>

                <!-- Consolidated lokasi field (sent to database) -->
                <input type="hidden" name="lokasi" id="admin_lokasi_consolidated" required>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="text-gray-700 text-xs font-bold">Provinsi</span>
                        <select id="admin_provinsi" name="provinsi" onchange="onAdminProvinsiChanged()" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-select" required>
                            <option value="">Pilih Provinsi</option>
                        </select>
                    </div>
                    <div class="relative">
                        <span class="text-gray-700 text-xs font-bold">Kota / Kabupaten</span>
                        <input type="text" id="admin_kabupaten" name="kabupaten" oninput="onAdminKabupatenInput()" onchange="updateAdminConsolidatedLocation()" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" placeholder="Ketik nama kota / kabupaten..." autocomplete="off" required />
                        <ul id="admin_kabupaten_suggestions" class="absolute z-50 w-full bg-white border border-gray-300 rounded-md shadow-lg mt-1 max-h-48 overflow-y-auto hidden"></ul>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="text-gray-700 text-xs font-bold">Kecamatan (Opsional)</span>
                        <input type="text" id="admin_kecamatan" name="kecamatan" oninput="updateAdminConsolidatedLocation()" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" placeholder="Bojongsoang" />
                    </div>
                    <div>
                        <span class="text-gray-700 text-xs font-bold">Kode Pos (Opsional)</span>
                        <input type="text" id="admin_kode_pos" name="kode_pos" oninput="updateAdminConsolidatedLocation()" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" placeholder="40257" />
                    </div>
                </div>

                <div>
                    <span class="text-gray-700 text-xs font-bold">Alamat Lengkap</span>
                    <textarea id="admin_alamat_lengkap" name="alamat_lengkap" rows="2" oninput="updateAdminConsolidatedLocation()" class="block w-full mt-1 text-sm border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-textarea" placeholder="Nama jalan, nomor rumah, RT/RW, dsb." required></textarea>
                </div>
            </div>

            {{-- 5. Upload Gambar --}}
            <label class="block mt-4 text-sm">
                <span class="text-gray-700">Foto Sampul (Cover)</span>
                <input type="file" name="image" class="block w-full mt-1 text-sm form-input border border-gray-300 rounded-md p-2" />
                <span class="text-xs text-gray-500">Format: JPG, PNG. Max: 2MB.</span>
            </label>

            {{-- Tombol Submit --}}
            <div class="mt-6">
                <button type="submit" class="px-5 py-3 font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    Simpan Kampanye Donasi
                </button>
                <a href="{{ route('admin.campaigns.index') }}" class="px-5 py-3 ml-2 font-medium leading-5 text-gray-700 transition-colors duration-150 bg-gray-100 border border-transparent rounded-lg active:bg-gray-200 hover:bg-gray-200 focus:outline-none focus:shadow-outline-gray">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/indonesia-locations.js') }}"></script>
<script>
    // Populate provinsi dropdown dari data lengkap
    (function() {
        const provSelect = document.getElementById('admin_provinsi');
        indonesiaProvinces.forEach(prov => {
            const opt = document.createElement('option');
            opt.value = prov;
            opt.textContent = prov;
            provSelect.appendChild(opt);
        });
    })();

    let currentCities = [];

    function onAdminProvinsiChanged() {
        const provSelect = document.getElementById('admin_provinsi');
        const kabInput = document.getElementById('admin_kabupaten');
        const selectedProv = provSelect.value;

        // Reset kota
        kabInput.value = '';
        currentCities = [];
        hideSuggestions();

        if (selectedProv && indonesiaLocations[selectedProv]) {
            currentCities = indonesiaLocations[selectedProv];
        }

        updateAdminConsolidatedLocation();
    }

    function onAdminKabupatenInput() {
        const kabInput = document.getElementById('admin_kabupaten');
        const suggestionsEl = document.getElementById('admin_kabupaten_suggestions');
        const query = kabInput.value.toLowerCase().trim();

        if (!query || currentCities.length === 0) {
            hideSuggestions();
            updateAdminConsolidatedLocation();
            return;
        }

        const filtered = currentCities.filter(city => city.toLowerCase().includes(query));
        suggestionsEl.innerHTML = '';

        if (filtered.length === 0) {
            hideSuggestions();
            updateAdminConsolidatedLocation();
            return;
        }

        filtered.forEach(city => {
            const li = document.createElement('li');
            li.textContent = city;
            li.className = 'px-3 py-2 text-sm cursor-pointer hover:bg-purple-50 hover:text-purple-700';
            li.addEventListener('mousedown', function(e) {
                e.preventDefault();
                kabInput.value = city;
                hideSuggestions();
                updateAdminConsolidatedLocation();
            });
            suggestionsEl.appendChild(li);
        });

        suggestionsEl.classList.remove('hidden');
        updateAdminConsolidatedLocation();
    }

    function hideSuggestions() {
        document.getElementById('admin_kabupaten_suggestions').classList.add('hidden');
    }

    // Hide suggestions on blur
    document.getElementById('admin_kabupaten').addEventListener('blur', function() {
        setTimeout(hideSuggestions, 200);
    });

    // Show all cities when focusing on empty input
    document.getElementById('admin_kabupaten').addEventListener('focus', function() {
        if (this.value === '' && currentCities.length > 0) {
            const suggestionsEl = document.getElementById('admin_kabupaten_suggestions');
            suggestionsEl.innerHTML = '';
            currentCities.forEach(city => {
                const li = document.createElement('li');
                li.textContent = city;
                li.className = 'px-3 py-2 text-sm cursor-pointer hover:bg-purple-50 hover:text-purple-700';
                li.addEventListener('mousedown', function(e) {
                    e.preventDefault();
                    document.getElementById('admin_kabupaten').value = city;
                    hideSuggestions();
                    updateAdminConsolidatedLocation();
                });
                suggestionsEl.appendChild(li);
            });
            suggestionsEl.classList.remove('hidden');
        }
    });

    function updateAdminConsolidatedLocation() {
        const prov = document.getElementById('admin_provinsi').value;
        const kab = document.getElementById('admin_kabupaten').value;
        const kec = document.getElementById('admin_kecamatan').value;
        const alamat = document.getElementById('admin_alamat_lengkap').value;
        const zip = document.getElementById('admin_kode_pos').value;

        const parts = [];
        if (alamat) parts.push(alamat);
        if (kec) parts.push(kec);
        if (kab) parts.push(kab);
        if (prov) parts.push(prov);
        if (zip) parts.push(zip);

        const consolidated = parts.join(', ');
        document.getElementById('admin_lokasi_consolidated').value = consolidated;
    }
</script>
@endpush