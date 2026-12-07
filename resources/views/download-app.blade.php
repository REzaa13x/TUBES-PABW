<x-app title="Unduh Aplikasi DonGiv untuk Android">
    <section aria-labelledby="download-title" class="border-b border-blue-100 bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-6 py-14 sm:py-20 md:grid-cols-[minmax(0,1fr)_minmax(15rem,0.66fr)] lg:gap-24 lg:px-8 lg:py-24">
            <div class="min-w-0">
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-blue-700">DonGiv Mobile App</p>
                <h1 id="download-title" class="mt-4 text-4xl font-extrabold leading-[1.08] tracking-tight text-slate-900 sm:text-6xl lg:text-7xl">
                    Kebaikan dalam <span class="block text-blue-600">Genggaman</span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-600">
                    Wujudkan kebaikan, berdonasi, dan bergabung menjadi relawan kapan saja dan di mana saja melalui aplikasi DonGiv.
                </p>
                <a href="https://github.com/REzaa13x/Assement-flutter/releases/download/v1.0.0-android/DonGiv-1.0.0.apk" class="mt-7 inline-flex min-h-[48px] items-center gap-2 rounded-xl bg-blue-700 px-6 py-3 font-bold text-white transition-colors hover:bg-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-700">
                    <i class="fas fa-download" aria-hidden="true"></i> Unduh APK — V1.0.0
                </a>
                {{-- GitHub release v1.0.0-android: 56,136,040 bytes; published 2026-12-04T14:52:00Z; APK minSdk 24. --}}
                <ul aria-label="Informasi aplikasi" class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-sm font-semibold text-slate-600">
                    <li>Versi 1.0.0</li><li>56,1 MB</li><li>Android 7.0 ke atas</li>
                    <li><time datetime="2026-12-04">4 Desember 2026</time></li><li>Gratis</li>
                </ul>
            </div>
            <aside aria-labelledby="download-qr-title" class="mx-auto w-full max-w-sm rounded-2xl border border-blue-100 bg-blue-50 p-5 text-center sm:p-8">
                <h2 id="download-qr-title" class="text-sm font-extrabold uppercase tracking-[0.16em] text-blue-700">Scan untuk membuka</h2>
                <img src="{{ asset('images/download-app/qr.svg') }}" width="240" height="240" class="mx-auto my-5 h-auto w-full max-w-[240px]" alt="Kode QR untuk membuka halaman unduh DonGiv di ponsel">
                <p class="text-sm leading-relaxed text-slate-600">Arahkan kamera HP ke kode QR untuk membuka halaman ini di HP.</p>
            </aside>
        </div>
    </section>

    <section id="app-preview" aria-labelledby="app-preview-title" class="scroll-mt-24 overflow-hidden border-y border-blue-100 bg-blue-50 py-10 sm:scroll-mt-28 sm:py-14">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6">
            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-blue-700">Pratinjau aplikasi</p>
            <h2 id="app-preview-title" class="mt-2 scroll-mt-24 text-3xl font-extrabold tracking-tight text-slate-900 sm:scroll-mt-28 sm:text-4xl">Lihat DonGiv di HP</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">Temukan kampanye, pantau perkembangan donasi, dan jelajahi kegiatan relawan dalam satu aplikasi.</p>

            <div class="relative isolate mx-auto mt-6 max-w-[27rem] sm:mt-8">
                <div aria-hidden="true" class="absolute inset-x-[8%] bottom-9 top-[16%] -z-10 rounded-[50%] bg-blue-100/70"></div>
                <div class="grid grid-cols-[repeat(3,minmax(0,1fr))] items-end">
                    @foreach ([
                        'beranda' => ['label' => 'Beranda', 'frame' => 'z-10 translate-y-3', 'width' => 'w-[110%] translate-x-[9%]'],
                        'donasi' => ['label' => 'Kampanye Donasi', 'frame' => 'z-20', 'width' => 'w-[124%] -translate-x-[10%]'],
                        'relawan' => ['label' => 'Relawan', 'frame' => 'z-10 translate-y-3', 'width' => 'w-[110%] -translate-x-[18%]'],
                    ] as $screen => $preview)
                        <figure class="relative min-w-0 {{ $preview['frame'] }}">
                            <div class="{{ $preview['width'] }} rounded-[1rem] bg-slate-900 p-1 shadow-[0_12px_26px_-13px_rgba(30,64,175,0.45)] ring-1 ring-slate-700 sm:rounded-[1.6rem] sm:p-1.5">
                                <img src="{{ asset('images/download-app/'.$screen.'.webp') }}" width="780" height="1688" loading="lazy" decoding="async" alt="Tangkapan layar {{ $preview['label'] }} di aplikasi DonGiv" class="block h-auto w-full rounded-[0.8rem] bg-white sm:rounded-[1.25rem]">
                            </div>
                            <figcaption class="mt-3 px-1 text-xs font-bold text-slate-700 sm:text-sm">{{ $preview['label'] }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="app-install-title" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <h2 id="app-install-title" class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Cara memasang</h2>
            <ol class="mt-9 grid gap-x-14 gap-y-7 sm:grid-cols-2">
                @foreach ([
                    'Unduh aplikasi DonGiv menggunakan tombol Unduh APK di atas.',
                    'Buka file APK dari notifikasi unduhan atau folder Downloads.',
                    'Jika Android meminta izin, aktifkan izin pemasangan dari sumber tersebut, lalu instal aplikasi. Setelah selesai, kamu bisa menonaktifkan kembali izin tersebut.',
                    'Buka aplikasi DonGiv dan masuk menggunakan akun yang sudah terdaftar.',
                ] as $step)
                    <li class="flex items-start gap-4 border-t border-slate-200 pt-5">
                        <span aria-hidden="true" class="min-w-[2.5rem] text-3xl font-extrabold tabular-nums leading-none text-blue-600">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <p class="leading-relaxed text-slate-600">{{ $step }}</p>
                    </li>
                @endforeach
            </ol>
            <aside aria-label="Informasi keamanan" class="mt-10 flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 px-5 py-4 text-slate-700">
                <i class="fas fa-shield-alt mt-1 text-blue-700" aria-hidden="true"></i>
                <p class="leading-relaxed">Aplikasi ini didistribusikan oleh tim DonGiv. Unduh aplikasi hanya melalui tautan resmi yang disediakan pada website DonGiv.</p>
            </aside>
        </div>
    </section>
</x-app>
