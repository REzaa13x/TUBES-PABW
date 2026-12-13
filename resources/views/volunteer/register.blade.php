<x-app title="Daftar Relawan - {{ $campaign->judul }}">
    {{-- CDN SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @php
        $kuotaTotal  = (int) ($campaign->kuota_total ?? 0);
        $kuotaTerisi = (int) ($campaign->kuota_terisi ?? 0);
        $kuotaPersen = $kuotaTotal > 0 ? min(100, round($kuotaTerisi / $kuotaTotal * 100)) : 0;
    @endphp

    <style>
        .reg-input {
            width: 100%;
            border-radius: 14px;
            border: 1px solid #E2E8F0;
            background: rgba(255,255,255,.85);
            font-size: 14px;
            font-weight: 500;
            color: #1E293B;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }
        .reg-input:hover { border-color: #CBD5E1; }
        .reg-input:focus { border-color: #6366F1; background: #fff; box-shadow: 0 0 0 4px rgba(99,102,241,.12); }
        .reg-input.is-error { border-color: #EF4444; background: rgba(254,242,242,.6); }
        .reg-section-num {
            width: 30px; height: 30px; border-radius: 10px;
            display: grid; place-items: center;
            font-size: 13px; font-weight: 800; color: #fff;
            background: linear-gradient(135deg, #2563EB, #4F46E5);
            box-shadow: 0 3px 0 #1E3A8A;
            flex-shrink: 0;
        }
        .reg-check { transition: color .25s ease; }
        .reg-check i { transition: color .25s ease, transform .25s ease; }
        .reg-check.is-done { color: #0F172A; }
        .reg-check.is-done i { color: #10B981; transform: scale(1.1); }
        .reg-step-line { position: absolute; left: 15px; top: 34px; bottom: -14px; width: 2px; background: linear-gradient(#C7D2FE, transparent); }
    </style>

    <div class="min-h-screen bg-transparent py-8 md:py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">

            {{-- Tombol Kembali --}}
            <div class="mb-5 flex items-center justify-between gap-3">
                <a href="{{ route('volunteer.campaigns.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/70 backdrop-blur-md border border-white/80 text-slate-600 hover:text-indigo-600 hover:bg-white shadow-sm transition-all font-medium text-sm">
                    <i class="fas fa-arrow-left text-xs"></i>
                    <span>Batalkan & Kembali</span>
                </a>
                <span class="hidden sm:inline-flex items-center gap-2 text-xs font-semibold text-slate-400">
                    <i class="fas fa-lock text-[10px]"></i> Formulir aman & terenkripsi
                </span>
            </div>

            {{-- ===== HEADER ===== --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 text-white px-6 py-7 sm:px-10 sm:py-9 mb-6 shadow-xl shadow-indigo-500/20 d3-ledge">
                <div class="absolute -top-16 -right-10 w-56 h-56 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-20 left-1/3 w-64 h-64 bg-cyan-300/10 rounded-full blur-3xl pointer-events-none"></div>
                <i class="fas fa-hands-helping absolute right-6 bottom-2 text-[7rem] sm:text-[9rem] text-white/10 pointer-events-none"></i>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                    <div class="max-w-xl">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-white text-[11px] font-bold uppercase tracking-wider mb-3 border border-white/25">
                            <i class="fas fa-id-card"></i> Pendaftaran Relawan
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mb-2">Formulir Pendaftaran Relawan</h1>
                        <p class="text-indigo-100 text-sm leading-relaxed">
                            Terima kasih atas niat baikmu. Lengkapi informasi di bawah ini untuk diverifikasi oleh tim koordinator DonGiv.
                        </p>
                    </div>

                    {{-- Alur pendaftaran --}}
                    <ol class="flex items-center gap-2 sm:gap-3 text-xs font-semibold">
                        <li class="flex items-center gap-2 px-3 py-2 rounded-xl bg-white text-indigo-700 shadow-md">
                            <span class="w-5 h-5 rounded-full bg-indigo-600 text-white grid place-items-center text-[10px]">1</span> Isi Formulir
                        </li>
                        <li class="text-white/50"><i class="fas fa-chevron-right text-[10px]"></i></li>
                        <li class="flex items-center gap-2 px-3 py-2 rounded-xl bg-white/15 border border-white/20">
                            <span class="w-5 h-5 rounded-full bg-white/25 grid place-items-center text-[10px]">2</span> Verifikasi
                        </li>
                        <li class="text-white/50 hidden sm:block"><i class="fas fa-chevron-right text-[10px]"></i></li>
                        <li class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-xl bg-white/15 border border-white/20">
                            <span class="w-5 h-5 rounded-full bg-white/25 grid place-items-center text-[10px]">3</span> Bertugas
                        </li>
                    </ol>
                </div>
            </div>

            {{-- Tampilkan Error Global jika ada --}}
            @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50/90 backdrop-blur-md border border-red-200 text-red-700 rounded-2xl shadow-sm">
                <p class="font-bold flex items-center gap-2"><i class="fas fa-exclamation-circle text-red-500"></i> Ada beberapa data yang perlu diperbaiki:</p>
                <ul class="list-disc ml-5 text-sm mt-2 space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                {{-- ===== SIDEBAR: PROGRAM + KELENGKAPAN ===== --}}
                <aside class="lg:col-span-5 xl:col-span-4 lg:order-last space-y-5 lg:sticky lg:top-24">

                    {{-- Program yang dilamar --}}
                    <div class="bg-white/90 backdrop-blur-xl rounded-3xl border border-white/80 shadow-lg overflow-hidden">
                        <div class="relative h-40 overflow-hidden d3-photo">
                            <img src="{{ $campaign->image ?: 'https://placehold.co/600x300?text=DonGiv' }}"
                                 alt="{{ $campaign->judul }}"
                                 class="w-full h-full object-cover"
                                 onerror="this.onerror=null; this.src='https://placehold.co/600x300?text=No+Image';">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent pointer-events-none"></div>
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-bold bg-white/95 text-indigo-700 shadow-sm">
                                {{ $campaign->kategori ?? 'Sosial' }}
                            </span>
                            <span class="absolute bottom-3 left-3 text-[11px] font-bold uppercase tracking-wider text-white/90 flex items-center gap-1.5">
                                <i class="fas fa-bullhorn"></i> Program yang Dilamar
                            </span>
                        </div>

                        <div class="p-5">
                            <h2 class="text-lg font-extrabold text-slate-900 leading-snug line-clamp-2 mb-4">
                                {{ $campaign->judul }}
                            </h2>

                            <div class="grid grid-cols-2 gap-2.5 mb-4">
                                @if($campaign->lokasi)
                                <div class="rounded-xl bg-rose-50/70 border border-rose-100 px-3 py-2.5">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-rose-400 mb-0.5"><i class="fas fa-map-marker-alt mr-1"></i>Lokasi</p>
                                    <p class="text-xs font-bold text-slate-700 truncate">{{ $campaign->lokasi }}</p>
                                </div>
                                @endif
                                @if($campaign->tanggal_mulai)
                                <div class="rounded-xl bg-blue-50/70 border border-blue-100 px-3 py-2.5">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-blue-400 mb-0.5"><i class="far fa-calendar-alt mr-1"></i>Mulai</p>
                                    <p class="text-xs font-bold text-slate-700 truncate">{{ \Carbon\Carbon::parse($campaign->tanggal_mulai)->format('d M Y') }}</p>
                                </div>
                                @endif
                            </div>

                            @if($kuotaTotal)
                            <div>
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="font-semibold text-slate-500 flex items-center gap-1.5"><i class="fas fa-users text-emerald-500"></i> Kuota relawan</span>
                                    <span class="font-bold text-slate-800">{{ $kuotaTerisi }}/{{ $kuotaTotal }}</span>
                                </div>
                                <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-emerald-600" style="width: {{ $kuotaPersen }}%"></div>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-1.5">Sisa {{ max(0, $kuotaTotal - $kuotaTerisi) }} slot tersedia</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Kelengkapan formulir --}}
                    <div class="hidden lg:block bg-white/90 backdrop-blur-xl rounded-3xl border border-white/80 shadow-lg p-5">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-sm font-extrabold text-slate-800">Kelengkapan Formulir</p>
                            <span id="regProgressText" class="text-xs font-bold text-indigo-600">0/4</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden mb-4">
                            <div id="regProgressBar" class="h-full w-0 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 transition-all duration-500"></div>
                        </div>
                        <ul class="space-y-2.5 text-sm text-slate-400 font-medium">
                            <li class="reg-check flex items-center gap-2.5" data-check="posisi"><i class="fas fa-check-circle text-slate-200"></i> Posisi tugas dipilih</li>
                            <li class="reg-check flex items-center gap-2.5" data-check="alamat"><i class="fas fa-check-circle text-slate-200"></i> Alamat domisili diisi</li>
                            <li class="reg-check flex items-center gap-2.5" data-check="alasan"><i class="fas fa-check-circle text-slate-200"></i> Motivasi minimal 20 karakter</li>
                            <li class="reg-check flex items-center gap-2.5" data-check="cv"><i class="fas fa-check-circle text-slate-200"></i> CV (PDF) diunggah</li>
                        </ul>
                    </div>

                    {{-- Info --}}
                    <div class="hidden lg:flex gap-3 rounded-2xl bg-amber-50/80 border border-amber-100 p-4">
                        <i class="fas fa-lightbulb text-amber-500 mt-0.5"></i>
                        <p class="text-xs text-amber-800 leading-relaxed">
                            Ceritakan pengalaman dan keterampilanmu dengan jelas agar tim koordinator bisa menempatkanmu di posisi yang paling tepat.
                        </p>
                    </div>
                </aside>

                {{-- ===== FORM ===== --}}
                <div class="lg:col-span-7 xl:col-span-8">
                    <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-xl border border-white/80 p-5 sm:p-8">
                        <form id="registrationForm" action="{{ route('volunteer.register.store', $campaign->slug) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-8">
                            @csrf

                            {{-- Data Akun Pemohon --}}
                            <div class="bg-gradient-to-r from-blue-50/80 to-indigo-50/60 p-4 rounded-2xl border border-blue-100 flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white text-lg font-bold shadow-md shadow-blue-500/20 flex-shrink-0">
                                    @if(Auth::check() && Auth::user()->name)
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    @else
                                        <i class="fas fa-user"></i>
                                    @endif
                                </div>
                                <div class="flex-grow min-w-0">
                                    <p class="text-[11px] text-blue-600 font-bold uppercase tracking-wider">Pemohon Terdaftar</p>
                                    @if(Auth::check())
                                        <p class="text-base text-slate-900 font-extrabold truncate">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                                    @else
                                        <p class="text-base text-slate-900 font-bold">Tamu / Belum Login</p>
                                        <p class="text-xs text-slate-500">Silakan login untuk melanjutkan</p>
                                    @endif
                                </div>
                                @if(Auth::check())
                                <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[11px] font-bold border border-emerald-100">
                                    <i class="fas fa-circle-check"></i> Akun Aktif
                                </span>
                                @endif
                            </div>

                            {{-- ===== 1. PENUGASAN ===== --}}
                            <section class="relative">
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="reg-section-num">1</span>
                                    <div>
                                        <h3 class="text-base font-extrabold text-slate-900 leading-tight">Penugasan</h3>
                                        <p class="text-xs text-slate-400">Pilih peran dan lokasi domisilimu</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-5 sm:pl-[42px]">
                                    {{-- Posisi yang Dilamar --}}
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">
                                            Posisi yang Dilamar <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-indigo-400">
                                                <i class="fas fa-briefcase text-sm"></i>
                                            </div>
                                            <select name="posisi_dilamar"
                                                class="reg-input appearance-none pl-11 pr-10 py-3 cursor-pointer {{ $errors->has('posisi_dilamar') ? 'is-error' : '' }}"
                                                required>
                                                <option value="" disabled {{ old('posisi_dilamar') ? '' : 'selected' }}>Pilih posisi tugas relawan...</option>
                                                <option value="Lapangan" {{ old('posisi_dilamar') == 'Lapangan' ? 'selected' : '' }}>Tim Lapangan (Aksi Fisik & Penyaluran)</option>
                                                <option value="Medis" {{ old('posisi_dilamar') == 'Medis' ? 'selected' : '' }}>Tim Medis & P3K</option>
                                                <option value="Logistik" {{ old('posisi_dilamar') == 'Logistik' ? 'selected' : '' }}>Logistik & Dapur Umum</option>
                                                <option value="Dokumentasi" {{ old('posisi_dilamar') == 'Dokumentasi' ? 'selected' : '' }}>Dokumentasi, Foto & Media Sosial</option>
                                                <option value="Pendidikan" {{ old('posisi_dilamar') == 'Pendidikan' ? 'selected' : '' }}>Pengajar & Edukator Anak</option>
                                                <option value="Fasilitator" {{ old('posisi_dilamar') == 'Fasilitator' ? 'selected' : '' }}>Fasilitator & Koordinator Lapangan</option>
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                                                <i class="fas fa-chevron-down text-xs"></i>
                                            </div>
                                        </div>
                                        @error('posisi_dilamar')
                                        <p class="text-xs text-red-500 mt-1.5 font-bold flex items-center gap-1"><i class="fas fa-times-circle"></i> {{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Alamat Domisili --}}
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">
                                            Alamat Domisili Saat Ini <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-indigo-400">
                                                <i class="fas fa-map-marked-alt text-sm"></i>
                                            </div>
                                            <input type="text" name="alamat"
                                                value="{{ old('alamat') }}"
                                                class="reg-input pl-11 pr-4 py-3 {{ $errors->has('alamat') ? 'is-error' : '' }}"
                                                placeholder="Contoh: Jl. Sudirman No. 12, Tebet, Jakarta Selatan" required>
                                        </div>
                                        <p class="text-[11px] text-slate-400 mt-1.5 flex items-center gap-1.5"><i class="fas fa-info-circle"></i> Digunakan untuk koordinasi titik kumpul dan logistik penugasan (min. 10 karakter).</p>
                                        @error('alamat')
                                        <p class="text-xs text-red-500 mt-1 font-bold flex items-center gap-1"><i class="fas fa-times-circle"></i> {{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </section>

                            <div class="h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>

                            {{-- ===== 2. MOTIVASI ===== --}}
                            <section>
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="reg-section-num">2</span>
                                    <div>
                                        <h3 class="text-base font-extrabold text-slate-900 leading-tight">Motivasi</h3>
                                        <p class="text-xs text-slate-400">Ceritakan alasanmu bergabung</p>
                                    </div>
                                </div>

                                <div class="sm:pl-[42px]">
                                    <div class="flex justify-between items-center mb-2">
                                        <label class="block text-sm font-bold text-slate-700">
                                            Mengapa Anda ingin bergabung? <span class="text-red-500">*</span>
                                        </label>
                                        <span id="charCount" class="text-xs text-slate-400 font-medium px-2 py-0.5 rounded-full bg-slate-50 border border-slate-100">0 / 20 min</span>
                                    </div>
                                    <textarea name="alasan_bergabung" id="alasanInput" rows="5"
                                        class="reg-input p-4 leading-relaxed resize-y {{ $errors->has('alasan_bergabung') ? 'is-error' : '' }}"
                                        placeholder="Ceritakan motivasi, pengalaman kerelawanan sebelumnya, atau keterampilan yang ingin kamu kontribusikan..."
                                        required>{{ old('alasan_bergabung') }}</textarea>
                                    @error('alasan_bergabung')
                                    <p class="text-xs text-red-500 mt-1 font-bold flex items-center gap-1"><i class="fas fa-times-circle"></i> {{ $message }}</p>
                                    @enderror
                                </div>
                            </section>

                            <div class="h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>

                            {{-- ===== 3. DOKUMEN ===== --}}
                            <section>
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="reg-section-num">3</span>
                                    <div>
                                        <h3 class="text-base font-extrabold text-slate-900 leading-tight">Dokumen Pendukung</h3>
                                        <p class="text-xs text-slate-400">Unggah CV atau portofolio singkat</p>
                                    </div>
                                </div>

                                <div class="sm:pl-[42px]">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">
                                        Upload CV / Portofolio Singkat <span class="text-red-500">*</span>
                                    </label>

                                    <div id="uploadBox" class="relative border-2 border-dashed {{ $errors->has('cv') ? 'border-red-500 bg-red-50' : 'border-slate-300 bg-slate-50/60' }} rounded-2xl px-5 py-6 hover:bg-indigo-50/50 hover:border-indigo-400 transition-all duration-300 cursor-pointer group">

                                        <input type="file" id="cvInput" name="cv" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept=".pdf" required onchange="handleFileUpload(this)">

                                        {{-- Default State --}}
                                        <div id="uploadDefault" class="pointer-events-none flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
                                            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center shadow-md shadow-slate-200 border border-slate-100 group-hover:scale-105 group-hover:shadow-indigo-200 transition-all flex-shrink-0">
                                                <i class="fas fa-file-pdf text-2xl text-indigo-600"></i>
                                            </div>
                                            <div class="flex-grow">
                                                <p class="text-sm text-slate-800 font-bold mb-0.5">Pilih atau Seret File CV (PDF)</p>
                                                <p class="text-xs text-slate-400">Format file .PDF • Maksimal 2MB</p>
                                            </div>
                                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-indigo-100 text-indigo-600 text-xs font-bold shadow-sm">
                                                <i class="fas fa-upload"></i> Pilih File
                                            </span>
                                        </div>

                                        {{-- Success State --}}
                                        <div id="uploadSuccess" class="hidden pointer-events-none flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
                                            <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center shadow-sm border border-emerald-200 flex-shrink-0">
                                                <i class="fas fa-check-circle text-2xl text-emerald-600"></i>
                                            </div>
                                            <div class="flex-grow min-w-0">
                                                <p class="text-[11px] text-emerald-700 font-bold uppercase tracking-wider mb-0.5">File Berhasil Dipilih</p>
                                                <p id="fileName" class="text-sm text-slate-900 font-bold truncate">nama_file.pdf</p>
                                                <p class="text-xs text-indigo-600 mt-1 font-semibold">Klik area ini jika ingin mengganti file</p>
                                            </div>
                                        </div>

                                    </div>
                                    @error('cv')
                                    <p class="text-xs text-red-500 mt-1.5 font-bold flex items-center gap-1"><i class="fas fa-times-circle"></i> {{ $message }}</p>
                                    @enderror
                                </div>
                            </section>

                            {{-- Tombol Submit --}}
                            <div class="pt-6 border-t border-slate-100">
                                <button type="submit" id="submitBtn" class="w-full py-3 bg-gradient-to-r from-blue-600 via-indigo-600 to-indigo-700 hover:from-blue-700 hover:via-indigo-700 hover:to-indigo-800 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2.5 text-sm sm:text-base">
                                    <span>Kirim Pendaftaran Relawan</span>
                                    <i class="fas fa-paper-plane text-sm"></i>
                                </button>
                                <p class="text-center text-xs text-slate-400 mt-3 flex items-center justify-center gap-1.5">
                                    <i class="fas fa-shield-alt text-slate-400"></i>
                                    Data Anda aman dan hanya digunakan untuk keperluan verifikasi kerelawanan DonGiv.
                                </p>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- JAVASCRIPT --}}
    <script>
        // 1. Logic Upload File
        function handleFileUpload(input) {
            const box = document.getElementById('uploadBox');
            const defaultView = document.getElementById('uploadDefault');
            const successView = document.getElementById('uploadSuccess');
            const fileName = document.getElementById('fileName');

            if (input.files && input.files[0]) {
                const file = input.files[0];
                fileName.textContent = file.name + ' (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB)';
                box.classList.remove('border-slate-300', 'bg-slate-50/60');
                box.classList.add('border-emerald-400', 'bg-emerald-50/40');
                defaultView.classList.add('hidden');
                defaultView.classList.remove('flex');
                successView.classList.remove('hidden');
                successView.classList.add('flex');
            } else {
                box.classList.add('border-slate-300', 'bg-slate-50/60');
                box.classList.remove('border-emerald-400', 'bg-emerald-50/40');
                defaultView.classList.remove('hidden');
                defaultView.classList.add('flex');
                successView.classList.add('hidden');
                successView.classList.remove('flex');
            }
            if (typeof updateRegProgress === 'function') updateRegProgress();
        }

        // 2. Character counter for alasan bergabung
        const alasanInput = document.getElementById('alasanInput');
        const charCount = document.getElementById('charCount');
        if (alasanInput && charCount) {
            function updateCharCount() {
                const len = alasanInput.value.trim().length;
                charCount.textContent = len + ' / 20 min';
                if (len >= 20) {
                    charCount.classList.remove('text-slate-400', 'text-amber-500');
                    charCount.classList.add('text-emerald-600', 'font-bold');
                } else {
                    charCount.classList.remove('text-emerald-600', 'font-bold');
                    charCount.classList.add('text-slate-400');
                }
            }
            alasanInput.addEventListener('input', updateCharCount);
            updateCharCount();
        }

        // 3. Indikator kelengkapan formulir (tampilan saja)
        const regForm = document.getElementById('registrationForm');
        function updateRegProgress() {
            if (!regForm) return;
            const posisi = regForm.querySelector('[name="posisi_dilamar"]');
            const alamat = regForm.querySelector('[name="alamat"]');
            const cv = document.getElementById('cvInput');
            const state = {
                posisi: !!(posisi && posisi.value),
                alamat: !!(alamat && alamat.value.trim().length >= 10),
                alasan: !!(alasanInput && alasanInput.value.trim().length >= 20),
                cv: !!(cv && cv.files && cv.files.length)
            };
            let done = 0;
            Object.keys(state).forEach(function (key) {
                const item = document.querySelector('.reg-check[data-check="' + key + '"]');
                if (item) item.classList.toggle('is-done', state[key]);
                if (state[key]) done++;
            });
            const bar = document.getElementById('regProgressBar');
            const text = document.getElementById('regProgressText');
            if (bar) bar.style.width = (done / 4 * 100) + '%';
            if (text) text.textContent = done + '/4';
        }
        if (regForm) {
            regForm.addEventListener('input', updateRegProgress);
            regForm.addEventListener('change', updateRegProgress);
            updateRegProgress();
        }

        // 4. Loading State on Submit
        const form = document.getElementById('registrationForm');
        const btn = document.getElementById('submitBtn');

        if (form && btn) {
            form.addEventListener('submit', function() {
                btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Sedang Mengirim Pendaftaran...';
                btn.classList.add('opacity-75', 'cursor-not-allowed');
                btn.disabled = true;
            });
        }
    </script>
</x-app>
