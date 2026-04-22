{{-- Accessibility Widget --}}

{{-- Floating Trigger Button --}}
<button id="a11y-trigger" class="a11y-btn" aria-label="Buka Pengaturan Aksesibilitas" title="Aksesibilitas">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4zm9 6H3v2h6v4l-2 8h2.5l1.5-6 1.5 6H15l-2-8V10h6V8z"/></svg>
</button>

{{-- Overlay --}}
<div id="a11y-overlay" class="a11y-overlay"></div>

{{-- Reading Guide --}}
<div class="a11y-reading-guide"></div>

{{-- Panel --}}
<div id="a11y-panel" class="a11y-panel" role="dialog" aria-label="Pengaturan Aksesibilitas">

    {{-- Header --}}
    <div class="a11y-panel__header">
        <h2>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4zm9 6H3v2h6v4l-2 8h2.5l1.5-6 1.5 6H15l-2-8V10h6V8z"/></svg>
            Aksesibilitas
        </h2>
        <button id="a11y-close" class="a11y-panel__close" aria-label="Tutup">&times;</button>
    </div>

    {{-- Body --}}
    <div class="a11y-panel__body">

        {{-- Section: Language --}}
        <div class="a11y-section">
            <div class="a11y-section__title">Pengaturan Bahasa</div>
            <div class="a11y-segment">
                <div class="a11y-segment__info">
                    <p class="a11y-segment__name">Bahasa Website</p>
                    <p class="a11y-segment__desc">Ubah bahasa antarmuka</p>
                </div>
                <div class="a11y-segment__btns">
                    @php $webLocale = session('web_locale', config('app.locale')); @endphp
                    <a href="{{ route('lang.web', 'id') }}" class="a11y-segment__btn {{ $webLocale == 'id' ? 'active' : '' }}" style="text-decoration: none;">Indonesia</a>
                    <a href="{{ route('lang.web', 'en') }}" class="a11y-segment__btn {{ $webLocale == 'en' ? 'active' : '' }}" style="text-decoration: none;">English</a>
                </div>
            </div>
        </div>

        {{-- Section: Accessibility Modes --}}
        <div class="a11y-section">
            <div class="a11y-section__title">Mode Aksesibilitas</div>

            {{-- Epilepsy Safe --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Epilepsy Safe Mode</p>
                    <p class="a11y-toggle__desc">Meredakan warna & menghapus animasi berkedip</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-epilepsy">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>

            {{-- Visually Impaired --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Visually Impaired Mode</p>
                    <p class="a11y-toggle__desc">Memperbesar font & meningkatkan keterbacaan</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-visual">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>

            {{-- Cognitive Disability --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Cognitive Disability Mode</p>
                    <p class="a11y-toggle__desc">Memudahkan fokus pada konten tertentu</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-cognitive">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>

            {{-- ADHD Friendly --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">ADHD Friendly Mode</p>
                    <p class="a11y-toggle__desc">Mengurangi distraksi & meningkatkan fokus</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-adhd">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>

            {{-- Blindness Mode --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Blindness Mode</p>
                    <p class="a11y-toggle__desc">Meningkatkan dukungan untuk screen reader</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-blindness">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>
        </div>

        {{-- Section: Readable Experience --}}
        <div class="a11y-section">
            <div class="a11y-section__title">Readable Experience</div>

            {{-- Content Scaling --}}
            <div class="a11y-stepper">
                <div class="a11y-stepper__info">
                    <p class="a11y-stepper__name">Content Scaling</p>
                    <p class="a11y-stepper__desc">Perbesar atau perkecil seluruh halaman</p>
                </div>
                <div class="a11y-stepper__controls">
                    <button id="a11y-scale-minus" class="a11y-stepper__btn" aria-label="Perkecil">−</button>
                    <span id="a11y-val-scale" class="a11y-stepper__value">Default</span>
                    <button id="a11y-scale-plus" class="a11y-stepper__btn" aria-label="Perbesar">+</button>
                </div>
            </div>

            {{-- Text Magnifier --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Text Magnifier</p>
                    <p class="a11y-toggle__desc">Perbesar teks saat dihover</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-magnifier">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>

            {{-- Readable Font --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Readable Font</p>
                    <p class="a11y-toggle__desc">Gunakan font yang mudah dibaca</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-readable-font">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>

            {{-- Dyslexia Friendly --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Dyslexia Friendly</p>
                    <p class="a11y-toggle__desc">Font khusus untuk penderita disleksia</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-dyslexia">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>

            {{-- Highlight Titles --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Highlight Titles</p>
                    <p class="a11y-toggle__desc">Sorot semua judul dan heading</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-highlight-titles">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>

            {{-- Text Alignment --}}
            <div class="a11y-segment">
                <div class="a11y-segment__info">
                    <p class="a11y-segment__name">Text Alignment</p>
                    <p class="a11y-segment__desc">Atur perataan teks halaman</p>
                </div>
                <div class="a11y-segment__btns">
                    <button class="a11y-segment__btn active" data-align="default">Default</button>
                    <button class="a11y-segment__btn" data-align="left">Left</button>
                    <button class="a11y-segment__btn" data-align="center">Center</button>
                    <button class="a11y-segment__btn" data-align="right">Right</button>
                </div>
            </div>
        </div>

        {{-- Section: Content Adjustments --}}
        <div class="a11y-section">
            <div class="a11y-section__title">Pengaturan Konten</div>

            {{-- Text Size --}}
            <div class="a11y-stepper">
                <div class="a11y-stepper__info">
                    <p class="a11y-stepper__name">Ukuran Teks</p>
                    <p class="a11y-stepper__desc">Perbesar atau perkecil teks</p>
                </div>
                <div class="a11y-stepper__controls">
                    <button id="a11y-textsize-minus" class="a11y-stepper__btn" aria-label="Kecilkan teks">A-</button>
                    <span id="a11y-val-textsize" class="a11y-stepper__value">0</span>
                    <button id="a11y-textsize-plus" class="a11y-stepper__btn" aria-label="Besarkan teks">A+</button>
                </div>
            </div>

            {{-- Text Spacing --}}
            <div class="a11y-stepper">
                <div class="a11y-stepper__info">
                    <p class="a11y-stepper__name">Spasi Teks</p>
                    <p class="a11y-stepper__desc">Atur jarak antar huruf</p>
                </div>
                <div class="a11y-stepper__controls">
                    <button id="a11y-spacing-minus" class="a11y-stepper__btn" aria-label="Kurangi spasi">−</button>
                    <span id="a11y-val-spacing" class="a11y-stepper__value">0</span>
                    <button id="a11y-spacing-plus" class="a11y-stepper__btn" aria-label="Tambah spasi">+</button>
                </div>
            </div>

            {{-- Line Height --}}
            <div class="a11y-stepper">
                <div class="a11y-stepper__info">
                    <p class="a11y-stepper__name">Tinggi Baris</p>
                    <p class="a11y-stepper__desc">Atur jarak antar baris teks</p>
                </div>
                <div class="a11y-stepper__controls">
                    <button id="a11y-lineheight-minus" class="a11y-stepper__btn" aria-label="Kurangi tinggi baris">−</button>
                    <span id="a11y-val-lineheight" class="a11y-stepper__value">0</span>
                    <button id="a11y-lineheight-plus" class="a11y-stepper__btn" aria-label="Tambah tinggi baris">+</button>
                </div>
            </div>
        </div>

        {{-- Section: Display Adjustments --}}
        <div class="a11y-section">
            <div class="a11y-section__title">Pengaturan Tampilan</div>

            {{-- High Contrast --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Kontras Tinggi</p>
                    <p class="a11y-toggle__desc">Meningkatkan kontras warna</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-contrast">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>

            {{-- Saturation --}}
            <div class="a11y-segment">
                <div class="a11y-segment__info">
                    <p class="a11y-segment__name">Saturasi</p>
                    <p class="a11y-segment__desc">Atur saturasi warna halaman</p>
                </div>
                <div class="a11y-segment__btns">
                    <button class="a11y-segment__btn active" data-saturation="default">Default</button>
                    <button class="a11y-segment__btn" data-saturation="high">Tinggi</button>
                    <button class="a11y-segment__btn" data-saturation="low">Rendah</button>
                    <button class="a11y-segment__btn" data-saturation="mono">Mono</button>
                </div>
            </div>

            {{-- Highlight Links --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Sorot Link</p>
                    <p class="a11y-toggle__desc">Garis bawah pada semua tautan</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-links">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>

            {{-- Big Cursor --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Perbesar Kursor</p>
                    <p class="a11y-toggle__desc">Memperbesar kursor mouse</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-cursor">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>

            {{-- Reading Guide --}}
            <div class="a11y-toggle">
                <div class="a11y-toggle__info">
                    <p class="a11y-toggle__name">Reading Guide</p>
                    <p class="a11y-toggle__desc">Garis horizontal mengikuti kursor</p>
                </div>
                <label class="a11y-switch">
                    <input type="checkbox" id="a11y-sw-guide">
                    <span class="a11y-switch__slider"></span>
                </label>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="a11y-panel__footer">
        <button id="a11y-reset" class="a11y-footer__reset">Reset Settings</button>
        <button id="a11y-hide" class="a11y-footer__hide">Hide Forever</button>
    </div>
</div>
