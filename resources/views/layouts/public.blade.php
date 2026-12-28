<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AP Law Firm — Advokat & Konsultan Hukum')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/public.css') }}">
    @stack('styles')
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="AP Law Firm">
                <svg class="brand-logo" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect x="2" y="2" width="60" height="60" rx="8" stroke="#C9A24B" stroke-width="2"/>
                    <path d="M16 47L26.5 17H29.5L40 47H35.5L32.8 39H23.2L20.5 47H16ZM24.4 35H31.6L28 23.6L24.4 35Z" fill="#C9A24B"/>
                    <path d="M38 17H45.2C50 17 52.8 19.6 52.8 24.1C52.8 28.6 49.9 31.3 45 31.3H42V47H38V17ZM42 27.6H44.7C47.4 27.6 48.7 26.4 48.7 24.1C48.7 21.8 47.4 20.6 44.7 20.6H42V27.6Z" fill="#DFC07A"/>
                </svg>
                <div>
                    <div class="brand-name">AP Law Firm</div>
                    <div class="brand-sub">Advocates &amp; Legal Consultants</div>
                </div>
            </a>

            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="{{ route('home') }}#beranda" class="nav-link">Beranda</a>
                <a href="{{ route('home') }}#tentang" class="nav-link">Tentang Kami</a>
                <a href="{{ route('home') }}#area-praktik" class="nav-link">Area Praktik</a>
                <a href="{{ route('home') }}#tim" class="nav-link">Tim</a>
                <a href="{{ route('home') }}#wawasan" class="nav-link">Wawasan</a>
                <a href="{{ route('home') }}#kontak" class="btn btn-gold btn-sm">Konsultasi</a>
            </nav>

            <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false">☰</button>
        </div>

        <nav class="mobile-menu" id="mobileMenu" aria-label="Navigasi mobile">
            <a href="{{ route('home') }}#beranda" class="nav-link">Beranda</a>
            <a href="{{ route('home') }}#tentang" class="nav-link">Tentang Kami</a>
            <a href="{{ route('home') }}#area-praktik" class="nav-link">Area Praktik</a>
            <a href="{{ route('home') }}#tim" class="nav-link">Tim</a>
            <a href="{{ route('home') }}#wawasan" class="nav-link">Wawasan</a>
            <a href="{{ route('home') }}#kontak" class="btn btn-gold btn-sm">Konsultasi</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="brand" style="margin-bottom: 14px;">
                        <svg class="brand-logo" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="2" y="2" width="60" height="60" rx="8" stroke="#C9A24B" stroke-width="2"/>
                            <path d="M16 47L26.5 17H29.5L40 47H35.5L32.8 39H23.2L20.5 47H16ZM24.4 35H31.6L28 23.6L24.4 35Z" fill="#C9A24B"/>
                            <path d="M38 17H45.2C50 17 52.8 19.6 52.8 24.1C52.8 28.6 49.9 31.3 45 31.3H42V47H38V17ZM42 27.6H44.7C47.4 27.6 48.7 26.4 48.7 24.1C48.7 21.8 47.4 20.6 44.7 20.6H42V27.6Z" fill="#DFC07A"/>
                        </svg>
                        <div>
                            <div class="brand-name">AP Law Firm</div>
                            <div class="brand-sub">Advocates &amp; Legal Consultants</div>
                        </div>
                    </div>
                    <p style="font-size: 13.5px; max-width: 340px;">
                        Pendampingan hukum yang terstruktur, objektif, dan berpegang pada kode etik profesi advokat di Indonesia.
                    </p>
                </div>

                <div>
                    <div class="footer-title">Navigasi</div>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}#tentang">Tentang Kami</a></li>
                        <li><a href="{{ route('home') }}#area-praktik">Area Praktik</a></li>
                        <li><a href="{{ route('home') }}#tim">Tim Advokat</a></li>
                        <li><a href="{{ route('home') }}#wawasan">Wawasan Hukum</a></li>
                    </ul>
                </div>

                <div>
                    <div class="footer-title">Kontak</div>
                    <ul class="footer-links">
                        <li>Jakarta Selatan, Indonesia</li>
                        <li>kontak@aplawfirm.id</li>
                        <li>+62 812-0000-0000</li>
                        <li>Senin – Jumat, 09.00 – 17.00 WIB</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} AP Law Firm. Hak cipta dilindungi.</span>
            </div>
            <p class="footer-disclaimer">
                Informasi pada situs ini disajikan semata-mata sebagai profil firma dan edukasi umum, bukan nasihat hukum tertulis serta tidak membentuk hubungan advokat-klien sebelum adanya perjanjian resmi.
            </p>
        </div>
    </footer>

    <script>
        const navToggle = document.getElementById('navToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        if (navToggle && mobileMenu) {
            navToggle.addEventListener('click', () => {
                const isOpen = mobileMenu.classList.toggle('open');
                navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.remove('open');
                    navToggle.setAttribute('aria-expanded', 'false');
                });
            });
        }
    </script>
    @stack('scripts')
</body>
</html>