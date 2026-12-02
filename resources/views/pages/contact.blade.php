@extends('layouts.premium', ['pageTitle' => 'بيانات التواصل', 'backRoute' => route('home')])

@section('title', 'بيانات التواصل - رونق')

@section('content')
    <!-- Hero Section -->
    <section class="py-8 lg:py-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
            <div class="relative rounded-3xl lg:rounded-[2.5rem] bg-morris-primary overflow-hidden shadow-2xl border border-morris-gold/25 p-8 sm:p-10 lg:p-14 text-center">
                <div class="absolute inset-0 opacity-[0.04] pointer-events-none" style="background-image:url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23F8F5F0\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
                <div class="absolute inset-3 border border-morris-gold/20 rounded-2xl lg:rounded-[2rem] pointer-events-none hidden sm:block"></div>

                <div class="relative z-10 max-w-2xl mx-auto">
                    <div class="inline-flex items-center justify-center gap-3 mb-3">
                        <span class="h-[2px] w-8 bg-morris-gold rounded-full"></span>
                        <span class="font-magic text-morris-gold text-xl lg:text-2xl">تواصلي معنا</span>
                        <span class="h-[2px] w-8 bg-morris-gold rounded-full"></span>
                    </div>
                    <h1 class="font-brand text-3xl sm:text-4xl lg:text-5xl text-morris-cream font-bold mb-4 drop-shadow-sm">
                        حول التطبيق ومعلومات التواصل
                    </h1>
                    <p class="text-sm sm:text-base lg:text-lg text-morris-cream/85 leading-relaxed font-light">
                        تطبيق <strong class="text-morris-gold font-semibold">رونق</strong> للتصميم على الأقمشة الصديقة للبيئة ذات النقشة الزائدة والمستلهمة من الأعمال التشكيلية للفنان وليام موريس لتفعيل الاستدامة.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Execution Team & Contact Details -->
    <section class="pb-20 pt-2">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl space-y-12">

            <!-- تم بتنفيذ -->
            <div>
                <div class="flex items-center justify-center gap-3 mb-8">
                    <span class="h-px w-10 bg-morris-border"></span>
                    <h2 class="font-brand text-2xl sm:text-3xl text-morris-primary font-bold">تم بتنفيذ</h2>
                    <span class="h-px w-10 bg-morris-border"></span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                    <!-- د. مشاعل علي الفائز -->
                    <div class="morris-frame rounded-3xl p-6 sm:p-8 bg-white shadow-morris hover:shadow-morris-hover transition-all duration-300 border-t-4 border-t-morris-primary flex flex-col items-center text-center">
                        <div class="w-16 h-16 rounded-full bg-morris-primary/10 text-morris-primary flex items-center justify-center mb-5">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                            </svg>
                        </div>

                        <h3 class="font-brand text-2xl sm:text-3xl text-morris-primary font-bold mb-2">
                            د. مشاعل علي الفائز
                        </h3>
                        <p class="text-base text-morris-terracotta font-semibold mb-2">
                            أستاذ تصميم وتطريز الملابس والمنسوجات المشارك
                        </p>
                        <p class="text-sm text-morris-text/75 mb-6">
                            كلية الفنون والتصاميم - جامعة القصيم
                        </p>

                        <div class="mt-auto w-full pt-5 border-t border-morris-border/70 flex flex-col sm:flex-row items-center justify-center gap-2.5">
                            <a href="mailto:3462@qu.edu.sa"
                               dir="ltr"
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-morris-cream hover:bg-morris-primary hover:text-white text-morris-primary font-semibold text-sm transition-colors border border-morris-border">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span>3462@qu.edu.sa</span>
                            </a>
                            <button type="button"
                                    data-copy-email="3462@qu.edu.sa"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-full bg-white hover:bg-morris-gold/10 text-morris-gold border border-morris-gold/30 text-xs font-semibold transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                <span data-copy-label>نسخ البريد</span>
                            </button>
                        </div>
                    </div>

                    <!-- أ. ريم علي السعوي -->
                    <div class="morris-frame rounded-3xl p-6 sm:p-8 bg-white shadow-morris hover:shadow-morris-hover transition-all duration-300 border-t-4 border-t-morris-gold flex flex-col items-center text-center">
                        <div class="w-16 h-16 rounded-full bg-morris-gold/15 text-morris-gold flex items-center justify-center mb-5">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>

                        <h3 class="font-brand text-2xl sm:text-3xl text-morris-primary font-bold mb-2">
                            أ. ريم علي السعوي
                        </h3>
                        <p class="text-base text-morris-gold font-semibold mb-2">
                            باحثة ماجستير مسار تصميم وتطريز الملابس والمنسوجات
                        </p>
                        <p class="text-sm text-morris-text/75 mb-6">
                            كلية الفنون والتصاميم - جامعة القصيم
                        </p>

                        <div class="mt-auto w-full pt-5 border-t border-morris-border/70 flex flex-col sm:flex-row items-center justify-center gap-2.5">
                            <a href="mailto:441212048@qu.edu.sa"
                               dir="ltr"
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-morris-cream hover:bg-morris-primary hover:text-white text-morris-primary font-semibold text-sm transition-colors border border-morris-border">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span>441212048@qu.edu.sa</span>
                            </a>
                            <button type="button"
                                    data-copy-email="441212048@qu.edu.sa"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-full bg-white hover:bg-morris-gold/10 text-morris-gold border border-morris-gold/30 text-xs font-semibold transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                <span data-copy-label>نسخ البريد</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- حول التطبيق ومعلومات التواصل -->
            <div class="morris-frame rounded-3xl p-6 sm:p-10 bg-white/90 shadow-sm">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="text-center md:text-right">
                        <h3 class="font-brand text-2xl text-morris-primary font-bold mb-2">حول التطبيق ومعلومات التواصل</h3>
                        <p class="text-sm sm:text-base text-morris-text/80 leading-relaxed max-w-2xl">
                            للاستفسارات العلمية والأكاديمية المتعلقة بالتطبيق والبحث العلمي، يسعدنا تواصلكم المباشر عبر البريد الجامعي الرسمي بكلية الفنون والتصاميم في جامعة القصيم.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row md:flex-col gap-3 shrink-0 w-full md:w-auto">
                        <a href="mailto:3462@qu.edu.sa" dir="ltr" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-morris-primary text-morris-cream hover:bg-morris-terracotta transition-colors font-semibold text-sm shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>3462@qu.edu.sa</span>
                        </a>
                        <a href="mailto:441212048@qu.edu.sa" dir="ltr" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-morris-gold text-white hover:bg-morris-primary transition-colors font-semibold text-sm shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>441212048@qu.edu.sa</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-copy-email]').forEach(btn => {
            btn.addEventListener('click', () => {
                const email = btn.getAttribute('data-copy-email');
                const label = btn.querySelector('[data-copy-label]');
                if (!navigator.clipboard) return;
                navigator.clipboard.writeText(email).then(() => {
                    if (label) {
                        const orig = label.textContent;
                        label.textContent = 'تم النسخ!';
                        setTimeout(() => { label.textContent = orig; }, 2000);
                    }
                });
            });
        });
    });
</script>
@endpush
