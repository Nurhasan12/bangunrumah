{{-- TESTIMONI KLIEN SECTION --}}
<section id="testimoni" class="py-16 bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 reveal-init reveal-up">
            <span
                class="text-xs font-extrabold uppercase tracking-widest text-brand-600 bg-brand-50 border border-brand-200 px-3 py-1 rounded-full">Testimoni
                Klien</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3">Kepuasan Pemilik Rumah</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">Ulasan jujur dari klien yang mempercayakan pembangunan & renovasi rumahnya kepada kami.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach ($testimonials as $index => $t)
                <div
                    class="bg-slate-50 p-7 rounded-3xl border border-slate-200/80 card-hover-effect flex flex-col justify-between reveal-init reveal-up stagger-{{ $index + 1 }}">
                    <div>
                        {{-- Star Rating --}}
                        <div class="flex items-center gap-1 text-amber-400 mb-4">
                            @for ($i = 0; $i < $t->rating; $i++)
                                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            @endfor
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic mb-6">
                            "{{ $t->content }}"
                        </p>
                    </div>
                    <div class="flex items-center gap-3.5 border-t border-slate-200/80 pt-5">
                        @if (!empty($t->avatar_url))
                            <img src="{{ $t->avatar_url }}" alt="{{ $t->client_name }}"
                                class="w-11 h-11 rounded-full object-cover border border-slate-200 shadow-2xs" />
                        @else
                            <div class="w-11 h-11 rounded-full bg-brand-100 text-brand-700 font-extrabold flex items-center justify-center text-sm">
                                {{ substr($t->client_name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">{{ $t->client_name }}</h3>
                            <p class="text-[11px] text-slate-500 font-medium">{{ $t->client_role }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
