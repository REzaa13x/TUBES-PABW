<section id="ulasan" class="review-board py-16 md:py-20 px-6" aria-labelledby="review-heading">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-10">
            <span class="inline-block px-4 py-1.5 rounded-full bg-blue-50 text-blue-600 text-xs font-bold uppercase tracking-wider border border-blue-100">Cerita #OrangBaik</span>
            <h2 id="review-heading" class="text-3xl md:text-4xl font-extrabold text-slate-800 mt-4">Ulasan & Rating</h2>
            <p class="text-slate-500 mt-3">Pengalaman nyata dari donatur dan relawan DonGiv.</p>
        </div>

        {{-- Ringkasan rating (kartu kaca 3D) --}}
        <div class="review-summary rounded-3xl p-6 md:p-8 mb-8 grid gap-6 md:grid-cols-[auto_1fr_auto] items-center">
            <div class="flex items-center gap-5">
                <div class="review-score">
                    <strong data-average class="text-3xl font-extrabold">0.0</strong>
                    <span class="text-[11px] font-bold opacity-80">dari 5</span>
                </div>
                <div>
                    <p class="review-stars text-2xl tracking-wider" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                    <p data-total class="text-sm font-semibold text-slate-600 mt-1">Memuat ulasan...</p>
                </div>
            </div>
            <p class="text-sm text-slate-500 leading-relaxed md:border-l md:border-slate-200/70 md:pl-6">
                <i class="fas fa-circle-check text-emerald-500 mr-1"></i>
                Ulasan hanya berasal dari donasi terverifikasi atau kegiatan relawan yang telah selesai.
            </p>
            @if(!($fullPage ?? false))
                <a href="{{ route('reviews.index') }}" class="review-link inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl text-sm font-bold text-blue-700 whitespace-nowrap">
                    Lihat semua ulasan <i class="fas fa-arrow-right text-xs"></i>
                </a>
            @endif
        </div>

        <div class="flex flex-wrap justify-center gap-3 mb-8" role="group" aria-label="Kategori ulasan">
            @foreach(['all' => 'Semua Ulasan', 'donation' => 'Donasi', 'volunteer' => 'Relawan'] as $key => $label)
                <button type="button" data-filter="{{ $key }}" aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}" class="review-filter px-5 py-2.5 rounded-full border text-sm font-semibold">{{ $label }}</button>
            @endforeach
        </div>
        <p data-status role="status" class="review-status text-slate-500">Memuat ulasan...</p>
        <div data-reviews class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
        <div class="text-center">
            <button data-more type="button" hidden class="review-btn mt-8 text-blue-700 font-bold px-6 py-3 rounded-2xl">Muat lebih banyak</button>
            <button data-retry type="button" hidden class="review-btn mt-4 text-blue-700 font-bold px-6 py-3 rounded-2xl"><i class="fas fa-rotate-right mr-1"></i> Coba lagi</button>
        </div>
        @if($fullPage ?? false)
            <div class="mt-10 p-6 md:p-8 bg-white border border-slate-100 rounded-3xl">
                <h3 class="text-xl font-extrabold text-slate-800">Bagikan pengalaman Anda</h3>
                @auth
                    <p class="text-sm text-slate-500 mt-2">Pilih donasi terverifikasi atau kegiatan relawan Anda yang telah selesai. Satu ulasan untuk setiap kegiatan.</p>
                    <form data-form class="mt-5 grid gap-4 max-w-2xl">
                        <label class="text-sm font-semibold">Aktivitas<select name="activity" required class="block w-full mt-2 p-3 border rounded-xl"><option value="">Memuat aktivitas...</option></select></label>
                        <label class="text-sm font-semibold">Rating<select name="rating" class="block w-full mt-2 p-3 border rounded-xl">@foreach([5,4,3,2,1] as $rating)<option value="{{ $rating }}">{{ $rating }} bintang</option>@endforeach</select></label>
                        <label class="text-sm font-semibold">Ulasan<textarea name="comment" required minlength="5" maxlength="2000" rows="4" placeholder="Ceritakan pengalaman Anda..." class="block w-full mt-2 p-3 border rounded-xl font-normal"></textarea></label>
                        <label class="text-sm text-slate-600 flex items-center gap-2"><input type="checkbox" name="is_anonymous"> Tampilkan sebagai anonim</label>
                        <div class="flex gap-4 items-center"><button type="submit" class="bg-blue-600 text-white rounded-xl px-6 py-3 font-bold">Kirim ulasan</button><button data-cancel type="button" hidden class="text-slate-500">Batal mengubah</button></div>
                        <p data-feedback role="status" class="text-sm text-slate-600"></p>
                    </form>
                @else
                    <p class="text-slate-500 mt-3">Masuk untuk memberikan ulasan atas aktivitas Anda.</p>
                    <a href="{{ route('login') }}" class="inline-block mt-4 bg-blue-600 text-white rounded-xl px-6 py-3 font-bold">Masuk untuk menulis ulasan</a>
                @endauth
            </div>
        @endif
    </div>
</section>
<style>
    /* Kartu ringkasan kaca 3D */
    .review-board .review-summary {
        background: linear-gradient(160deg, rgba(255,255,255,.82), rgba(255,255,255,.58));
        backdrop-filter: blur(20px) saturate(170%); -webkit-backdrop-filter: blur(20px) saturate(170%);
        border: 1px solid rgba(255,255,255,.85);
        box-shadow: 0 8px 0 rgba(199,210,254,.6), 0 30px 60px -30px rgba(30,58,138,.4), inset 0 1px 0 rgba(255,255,255,.95);
    }
    .review-board .review-score {
        width: 84px; height: 84px; border-radius: 24px; flex-shrink: 0;
        display: grid; place-content: center; text-align: center; line-height: 1.1; color: #fff;
        background: linear-gradient(135deg, #FBBF24, #F59E0B);
        box-shadow: 0 7px 0 #B45309, 0 20px 30px -14px rgba(245,158,11,.7);
        transform: perspective(500px) rotateX(10deg);
    }
    .review-board .review-stars { color: #F59E0B; text-shadow: 0 2px 0 #FDE68A; }
    .review-board .review-link, .review-board .review-btn {
        background: rgba(255,255,255,.85); border: 1px solid #C7D2FE; box-shadow: 0 4px 0 #A5B4FC;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .review-board .review-link:hover, .review-board .review-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 0 #A5B4FC; }
    .review-board .review-link:active, .review-board .review-btn:active { transform: translateY(3px); box-shadow: 0 1px 0 #A5B4FC; }
    /* Filter: tombol timbul */
    .review-board .review-filter { border-color:#e2e8f0; background:rgba(255,255,255,.8); color:#475569; box-shadow:0 4px 0 #E2E8F0; transition: transform .15s ease, box-shadow .15s ease, background .2s, color .2s; }
    .review-board .review-filter:hover { transform: translateY(-2px); box-shadow:0 6px 0 #C7D2FE; }
    .review-board .review-filter[aria-pressed="true"] { background:linear-gradient(135deg,#2563eb,#4f46e5); border-color:transparent; color:white; box-shadow:0 4px 0 #1E3A8A, 0 12px 20px -10px rgba(37,99,235,.6); }
    /* Status (memuat / kosong / gagal) jadi kotak kaca yang rapi */
    .review-board .review-status {
        text-align: center; padding: 36px 20px; border-radius: 24px; font-weight: 600;
        background: rgba(255,255,255,.55); border: 2px dashed #C7D2FE;
        backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
    }
    .review-board .review-status::before {
        content: "\f4ad"; font-family: "Font Awesome 6 Free"; font-weight: 900;
        display: grid; place-items: center; width: 56px; height: 56px; margin: 0 auto 14px; border-radius: 18px;
        color: #fff; font-size: 22px; background: linear-gradient(135deg,#3B82F6,#4F46E5); box-shadow: 0 5px 0 #312E81;
    }
    /* Kartu ulasan */
    .review-board [data-reviews] > article { transition: transform .3s cubic-bezier(.2,.8,.2,1), box-shadow .3s ease; box-shadow: 0 6px 0 rgba(199,210,254,.55), 0 20px 40px -24px rgba(30,58,138,.35); }
    .review-board [data-reviews] > article:hover { transform: perspective(900px) translateY(-6px) rotateX(3deg); box-shadow: 0 10px 0 rgba(165,180,252,.6), 0 30px 50px -24px rgba(37,99,235,.4); }
    .review-board button:disabled { opacity:.5; cursor:wait; }
    .review-board [hidden] { display:none !important; }
    .review-board button:focus-visible,.review-board a:focus-visible { outline:3px solid #93c5fd; outline-offset:3px; }
</style>
<script>
(() => {
    const board = document.getElementById('ulasan');
    const list = board.querySelector('[data-reviews]');
    const status = board.querySelector('[data-status]');
    const more = board.querySelector('[data-more]');
    const retry = board.querySelector('[data-retry]');
    const form = board.querySelector('[data-form]');
    const fullPage = @json($fullPage ?? false);
    const viewerId = @json(auth()->id());
    const base = @json(url('/ulasan'));
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    let filter = 'all', page = 1, requestVersion = 0, editing = null, activities = [], busy = false;
    function node(tag, classes, text) {
        const result = document.createElement(tag);
        result.className = classes;
        if (text !== undefined) result.textContent = text;
        return result;
    }
    async function request(path, options = {}) {
        const response = await fetch(base + path, {
            ...options, credentials:'same-origin',
            headers:{Accept:'application/json','Content-Type':'application/json','X-CSRF-TOKEN':csrf},
            signal: AbortSignal.timeout(30000),
        });
        const body = await response.json();
        if (!response.ok) throw new Error(body.errors ? Object.values(body.errors).flat().join(' ') : body.message || 'Gagal memproses permintaan.');
        return body;
    }
    function card(review) {
        const el = node('article', 'bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex flex-col');
        const top = node('div', 'flex items-center justify-between gap-3');
        top.append(node('span', 'text-xs font-bold text-blue-600 bg-blue-50 rounded-full px-3 py-1', review.activity_type === 'volunteer' ? 'Relawan' : 'Donasi'));
        top.append(node('span', 'text-xs text-slate-400', review.time_ago));
        el.append(top);
        const stars = node('p', 'text-amber-500 mt-4 tracking-wider', '\u2605'.repeat(review.rating) + '\u2606'.repeat(5-review.rating));
        stars.setAttribute('aria-label', review.rating + ' dari 5 bintang');
        el.append(stars, node('p', 'text-slate-700 mt-3 leading-relaxed whitespace-pre-wrap break-words', review.comment));
        el.append(node('p', 'text-xs text-slate-500 mt-4', review.campaign_title));
        el.append(node('p', 'text-sm font-bold text-slate-800 mt-5', review.user_name));
        el.append(node('p', 'text-xs text-emerald-600 mt-1', 'Aktivitas terverifikasi'));
        if (form && review.user_id === viewerId) {
            const actions = node('div','flex gap-4 mt-4 text-sm');
            const edit = node('button','text-blue-600 font-bold','Ubah'); edit.type='button';
            edit.onclick = () => {
                if (busy) return;
                editing = review.id;
                const option = new Option(review.campaign_title, 'editing');
                form.elements.activity.replaceChildren(option); form.elements.activity.disabled=true;
                form.elements.rating.value=review.rating; form.elements.comment.value=review.comment;
                form.elements.is_anonymous.checked=review.is_anonymous;
                form.querySelector('[type="submit"]').textContent='Simpan perubahan';
                board.querySelector('[data-cancel]').hidden=false;
                form.scrollIntoView({behavior:'smooth', block:'center'});
            };
            const remove = node('button','text-red-600 font-bold','Hapus'); remove.type='button';
            remove.onclick = async () => {
                if (busy || !confirm('Hapus ulasan ini?')) return;
                busy=true; remove.disabled=true;
                try { await request('/'+review.id,{method:'DELETE'}); resetForm(); await load(); await loadActivities(); }
                catch (error) { status.hidden=false; status.textContent=error.message; }
                finally { busy=false; remove.disabled=false; }
            };
            actions.append(edit,remove);el.append(actions);
        }
        return el;
    }
    async function load(append=false) {
        const version=++requestVersion;
        const targetPage=append ? page+1 : 1;
        status.hidden=false; status.textContent='Memuat ulasan...'; more.disabled=true; retry.hidden=true;
        try {
            const body=await request('/data?'+new URLSearchParams({activity_type:filter,page:targetPage,per_page:fullPage?12:3}));
            if (version!==requestVersion) return;
            if (!append) list.replaceChildren();
            body.data.forEach(review=>list.append(card(review)));
            page=targetPage;
            board.querySelector('[data-average]').textContent=Number(body.summary.average_rating).toFixed(1);
            board.querySelector('[data-total]').textContent=body.summary.total_reviews+' ulasan';
            status.textContent='Belum ada ulasan untuk kategori ini.';status.hidden=list.children.length>0;
            more.hidden=!fullPage || page>=body.meta.last_page;
        } catch(error) {
            if (version!==requestVersion) return;
            status.hidden=false;status.textContent='Gagal memuat ulasan. Silakan coba lagi.';retry.hidden=false;more.hidden=true;board.querySelector('[data-total]').textContent='Ulasan belum dapat dimuat';
        } finally { if(version===requestVersion) more.disabled=false; }
    }
    function fillActivities() {
        const select=form.elements.activity; select.disabled=false;
        select.replaceChildren(new Option('Pilih aktivitas',''));
        activities.filter(a=>!a.has_reviewed).forEach((a,i)=>select.add(new Option((a.activity_type==='volunteer'?'Relawan':'Donasi')+' - '+a.title,String(activities.indexOf(a)))));
        if (select.options.length===1) select.options[0].textContent='Belum ada aktivitas yang dapat diulas';
    }
    function resetForm() {
        if (!form) return;
        editing=null;form.reset();fillActivities();board.querySelector('[data-cancel]').hidden=true;
        form.querySelector('[type="submit"]').textContent='Kirim ulasan';
    }
    async function loadActivities() {
        if (!form) return;
        try { const body=await request('/eligibility');activities=body.data;if (!editing) fillActivities(); }
        catch(error) { form.querySelector('[data-feedback]').textContent='Gagal memuat aktivitas. Muat ulang halaman untuk mencoba lagi.'; }
    }
    board.querySelectorAll('[data-filter]').forEach(button=>button.onclick=()=>{
        filter=button.dataset.filter;
        board.querySelectorAll('[data-filter]').forEach(b=>b.setAttribute('aria-pressed',String(b===button)));
        load();
    });
    more.onclick=()=>load(true);retry.onclick=()=>load();
    if (form) {
        board.querySelector('[data-cancel]').onclick=()=>{if(!busy) resetForm();};
        form.onsubmit=async event=>{
            event.preventDefault(); if(busy || !form.reportValidity()) return;
            const comment=form.elements.comment.value.trim();
            if(comment.length<5){form.querySelector('[data-feedback]').textContent='Ulasan minimal 5 karakter.';return;}
            const payload={rating:Number(form.elements.rating.value),comment,is_anonymous:form.elements.is_anonymous.checked};
            if(!editing){
                const activity=activities[Number(form.elements.activity.value)];
                if(!activity || activity.has_reviewed)return;
                Object.assign(payload,{activity_type:activity.activity_type,activity_id:activity.activity_id,reference_id:activity.reference_id});
            }
            busy=true;const submit=form.querySelector('[type="submit"]');submit.disabled=true;
            try {
                const body=await request(editing?'/'+editing:'',{method:editing?'PUT':'POST',body:JSON.stringify(payload)});
                resetForm();form.querySelector('[data-feedback]').textContent=body.message;
                await load();await loadActivities();
            }catch(error){form.querySelector('[data-feedback]').textContent=error.message;}
            finally{busy=false;submit.disabled=false;}
        };
    }
    load();loadActivities();
})();
</script>

