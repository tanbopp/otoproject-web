{{--
|--------------------------------------------------------------------------
| Otoproject — UI Button System
|--------------------------------------------------------------------------
| Edit button styles here untuk update tampilan secara massal di seluruh website.
|
| CLASS USAGE GUIDE:
|   <a class="btn btn-primary btn-lg">CTA Utama</a>
|   <a class="btn btn-white   btn-md">CTA di atas image gelap</a>
|   <a class="btn btn-ghost   btn-md">Outline putih (di atas hero/gambar)</a>
|   <a class="btn btn-outline btn-lg">Outline dark → merah (di section gelap)</a>
|   <a class="btn btn-dark    btn-sm">Filled hitam</a>
|
| SIZES:   btn-sm (px-6 py-2.5) | btn-md (px-7 py-2.5) | btn-lg (px-8 py-3.5)
|--------------------------------------------------------------------------
--}}
<style type="text/tailwindcss">

    /* ============================================================
       BASE — Shared across ALL button variants
    ============================================================ */
    .btn {
        @apply inline-flex items-center justify-center py-2.5;
        @apply text-sm font-semibold rounded;
        @apply transition-all duration-300;
        position: relative;
        overflow: hidden;
    }

    /* ============================================================
       COLOR VARIANTS
    ============================================================ */

    /* Primary — Merah solid (CTA utama) */
    .btn-primary {
        @apply bg-oto-red text-white;
        @apply hover:bg-oto-red-dark;
    }

    /* White — Putih solid (di atas image/background gelap) */
    .btn-white {
        @apply bg-white/90 text-oto-black;
        @apply hover:bg-white hover:text-oto-red;
    }

    /* Blur — Tesla-style Translucent (Dark) */
    .btn-blur {
        @apply bg-black/50 text-white backdrop-blur-md border border-white/10;
        @apply hover:bg-black/70;
    }

    /* Blur-Light — Tesla-style Translucent (Light) */
    .btn-blur-light {
        @apply bg-white/50 text-oto-black backdrop-blur-md border border-black/5;
        @apply hover:bg-white/80;
    }

    /* Ghost — Transparan, border putih (di hero/carousel) */
    .btn-ghost {
        @apply border border-white text-white;
        @apply hover:bg-white hover:text-oto-black;
    }

    /* Outline — Transparan, border abu/dark → merah saat hover (di section CTA gelap) */
    .btn-outline {
        @apply border border-gray-700 text-white;
        @apply hover:border-oto-red hover:text-oto-red;
    }

    /* Dark — Hitam solid */
    .btn-dark {
        @apply bg-oto-black text-white;
        @apply hover:bg-oto-dark;
    }

    /* ============================================================
       SIZE VARIANTS
    ============================================================ */

    /* Small — Navbar & area kompak */
    .btn-sm { @apply px-8 py-2.5; }

    /* Medium — Carousel & CTA sekunder */
    .btn-md { @apply px-10 py-3; }

    /* Large — CTA utama di halaman */
    .btn-lg { @apply px-12 py-4; }

</style>
