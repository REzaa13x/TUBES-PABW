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

    <section id="app-preview" aria-labelledby="app-preview-title" class="scroll-mt-24 border-y border-blue-100 bg-blue-50/80 py-10 sm:scroll-mt-28 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-start gap-10 lg:grid-cols-[minmax(0,1.22fr)_minmax(0,1fr)] lg:gap-10 xl:gap-14">
                <div class="min-w-0">
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-blue-700">Pratinjau aplikasi</p>
                    <h2 id="app-preview-title" class="mt-2 scroll-mt-24 text-3xl font-extrabold tracking-tight text-slate-900 sm:scroll-mt-28 sm:text-4xl">Lihat DonGiv di HP</h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">Jelajahi kampanye donasi, pantau perkembangannya, dan temukan kegiatan relawan langsung dari HP.</p>

                    <div class="relative isolate mx-auto mt-6 grid max-w-[39rem] grid-cols-[minmax(0,1fr)_minmax(0,1.14fr)_minmax(0,1fr)] items-end sm:mt-8 lg:mx-0" aria-label="Tiga layar aplikasi DonGiv">
                        @foreach ([
                            ['file' => 'android-donasi-070ad3994b.webp', 'label' => 'Program Donasi', 'frame' => 'z-10', 'phone' => 'translate-x-[4%]'],
                            ['file' => 'android-beranda-1fa0e5f22c.webp', 'label' => 'Beranda', 'frame' => 'z-20', 'phone' => ''],
                            ['file' => 'android-relawan-058d34adf5.webp', 'label' => 'Peluang Relawan', 'frame' => 'z-10', 'phone' => '-translate-x-[4%]'],
                        ] as $preview)
                            <figure class="relative min-w-0 text-center {{ $preview['frame'] }}">
                                <div class="{{ $preview['phone'] }} rounded-[0.85rem] bg-slate-900 p-0.5 shadow-[0_12px_24px_-10px_rgba(15,23,42,0.35)] ring-1 ring-slate-800 sm:rounded-[1.45rem] sm:p-1.5">
                                    <img src="{{ asset('images/download-app/'.$preview['file']) }}" width="720" height="1456" alt="Tangkapan layar {{ $preview['label'] }} di aplikasi DonGiv" class="block h-auto w-full rounded-[0.7rem] bg-white sm:rounded-[1.1rem]">
                                </div>
                                <figcaption class="mt-3 px-1 text-[11px] font-bold leading-snug text-slate-700 sm:text-sm">{{ $preview['label'] }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>

                <div class="min-w-0 rounded-2xl border border-blue-100 bg-white px-4 py-5 shadow-sm sm:px-6 sm:py-6">
                    <h2 id="app-install-title" class="scroll-mt-24 text-2xl font-extrabold tracking-tight text-slate-900 sm:scroll-mt-28 sm:text-3xl">Cara Instalasi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Ikuti empat langkah ini untuk memasang DonGiv di HP Android.</p>
                    <ol class="mt-4 divide-y divide-slate-100">
                        @foreach ([
                            ['icon' => 'fa-download', 'title' => 'Unduh Aplikasi', 'text' => 'Klik tombol Unduh APK DonGiv.'],
                            ['icon' => 'fa-file', 'title' => 'Buka File APK', 'text' => 'Buka file yang telah diunduh melalui notifikasi atau folder Downloads.'],
                            ['icon' => 'fa-mobile-alt', 'title' => 'Instal Aplikasi', 'text' => 'Jika diminta oleh Android, izinkan instalasi dari sumber tersebut, lalu instal aplikasi. Kamu bisa menonaktifkan kembali izin setelah selesai.'],
                            ['icon' => 'fa-hand-holding-heart', 'title' => 'Mulai Berbagi Kebaikan', 'text' => 'Buka DonGiv dan masuk menggunakan akun yang sudah terdaftar.'],
                        ] as $step)
                            <li class="flex items-start gap-3 py-3">
                                <span aria-hidden="true" class="inline-flex w-8 shrink-0 justify-center pt-1 text-base font-extrabold tabular-nums text-blue-700">{{ sprintf('%02d', $loop->iteration) }}</span>
                                <span aria-hidden="true" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-sm text-blue-700"><i class="fas {{ $step['icon'] }}"></i></span>
                                <div class="min-w-0">
                                    <h3 class="font-bold text-slate-900">{{ $step['title'] }}</h3>
                                    <p class="mt-0.5 text-sm leading-relaxed text-slate-600">{{ $step['text'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <a href="https://github.com/REzaa13x/Assement-flutter/releases/download/v1.0.0-android/DonGiv-1.0.0.apk" class="mt-3 inline-flex min-h-[48px] max-w-full items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2.5 text-center font-bold text-white transition-colors hover:bg-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-700">
                        <i class="fas fa-download" aria-hidden="true"></i> Unduh APK DonGiv
                    </a>
                    <p class="mt-2 text-xs font-medium text-slate-600 sm:text-sm">Versi 1.0.0 · Android 7.0 ke atas</p>
                </div>
            </div>

            <aside aria-label="Informasi keamanan" class="mt-10 flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 px-5 py-4 text-slate-700">
                <i class="fas fa-shield-alt mt-1 text-blue-700" aria-hidden="true"></i>
                <p class="leading-relaxed">Aplikasi ini didistribusikan oleh tim DonGiv. Unduh aplikasi hanya melalui tautan resmi yang disediakan pada website DonGiv.</p>
            </aside>
        </div>
    </section>
</x-app>
