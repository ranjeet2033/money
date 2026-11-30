@php
    $siteName = \App\Models\Setting::get('site_name', 'Foundida');
    $contactPhone = \App\Models\Setting::get('contact_phone', '+91 72176 45059');
    $cleanPhone = preg_replace('/[^0-9+]/', '', $contactPhone);
    $whatsappPhone = preg_replace('/[^0-9]/', '', $contactPhone); // For wa.me link
    $contactEmail = \App\Models\Setting::get('contact_email', 'hello@foundida.com');
    $officeAddress = \App\Models\Setting::get('office_address', '123 Tech Park, Sector 62, Noida, Uttar Pradesh 201309, India');
    $workingHours = \App\Models\Setting::get('working_hours', 'Mon - Sat: 9:00 AM - 6:30 PM');
    $facebookUrl = \App\Models\Setting::get('facebook_url', 'https://www.facebook.com/foundida');
    $instagramUrl = \App\Models\Setting::get('instagram_url', 'https://www.instagram.com/foundida');
    $linkedinUrl = \App\Models\Setting::get('linkedin_url', 'https://www.linkedin.com/company/foundida');
    $twitterUrl = \App\Models\Setting::get('twitter_url', 'https://x.com/foundida');
    $youtubeUrl = \App\Models\Setting::get('youtube_url', 'https://www.youtube.com/@foundida');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-K235FW2WVH"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-K235FW2WVH');
    </script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Foundida — Your Complete Business Setup in India')</title>
    <meta name="description" content="@yield('meta_description', 'India\'s trusted Legal & Tech platform for Startups. Company registration, GST, Trademarks, and Custom Tech Solutions. Zero to launch in one place.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Company Registration, GST Registration, Trademark Registration, Startup Services, Legal Services India, Business Setup, Foundida')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="manifest" href="/site.webmanifest">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Foundida — Your Complete Business Setup in India')">
    <meta property="og:description" content="@yield('meta_description', 'India\'s trusted Legal & Tech platform for Startups. Company registration, GST, Trademarks, and Custom Tech Solutions. Zero to launch in one place.')">
    <meta property="og:image" content="@yield('og_image', asset('logo.png'))">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('title', 'Foundida — Your Complete Business Setup in India')">
    <meta name="twitter:description" content="@yield('meta_description', 'India\'s trusted Legal & Tech platform for Startups. Company registration, GST, Trademarks, and Custom Tech Solutions. Zero to launch in one place.')">
    <meta name="twitter:image" content="@yield('og_image', asset('logo.png'))">

    <!-- JSON-LD Schema (Global + Page Specific) -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "Organization",
      "name": "{{ $siteName }}",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('logo.png') }}",
      "contactPoint": {
        "@@type": "ContactPoint",
        "telephone": "{{ $cleanPhone }}",
        "contactType": "customer service",
        "areaServed": "IN",
        "availableLanguage": ["English"]
      },
      "sameAs": [
        "{{ $facebookUrl }}",
        "{{ $linkedinUrl }}"
      ]
    }
    </script>
    @stack('schema')
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="144x144" href="{{ asset('favicon-144x144.png') }}">
    <link rel="shortcut icon" type="image/png" sizes="144x144" href="{{ asset('favicon-144x144.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    </noscript>

    <!-- FontAwesome -->
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </noscript>

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- PWA / App Feel Meta -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="theme-color" content="#0B1F3A">

    <style>
        :root {
            --navy: #0B1F3A;
            --gold: #D4A843;
            --cream: #F8F7F3;
            --white: #FFFFFF;
            --text: #1A1A2E;
            --muted: #5C6370;
            --border: #E2E0D8;
            --success: #2D7A4F;
        }
        body { 
            font-family: 'Inter', sans-serif; 
            color: var(--text); 
            background-color: var(--white); 
        }
        .container-custom { 
            max-width: 1160px; 
            margin: 0 auto; 
            padding: 0 16px; 
        }
        @media (min-width: 768px) {
            .container-custom {
                padding: 0 32px;
            }
        }
        .section-padding { 
            padding: 72px 0; 
        }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .card-shadow {
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        }
        .hero-card-shadow {
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
        }
        /* ===== MOBILE APP FEEL ===== */
        * { -webkit-tap-highlight-color: transparent; }
        html { -webkit-overflow-scrolling: touch; }
        body { overscroll-behavior: none; }
        /* 2-column mobile card grid */
        @media (max-width: 767px) {
            .mobile-2col { grid-template-columns: repeat(2, 1fr) !important; gap: 12px !important; }
            .mobile-2col > * { padding: 14px !important; }
            .mobile-2col .card-icon { width: 36px !important; height: 36px !important; margin-bottom: 10px !important; }
            .mobile-2col .card-icon svg { width: 18px !important; height: 18px !important; }
            .mobile-2col .card-title { font-size: 13px !important; margin-bottom: 2px !important; }
            .mobile-2col .card-sub { font-size: 9px !important; margin-bottom: 8px !important; }
            .mobile-2col .card-desc { font-size: 11px !important; margin-bottom: 12px !important; }
            .mobile-2col .card-price { font-size: 15px !important; }
            .mobile-2col .card-price-label { font-size: 9px !important; }
            .mobile-2col .card-arrow { width: 28px !important; height: 28px !important; }
            .mobile-2col .card-arrow svg { width: 13px !important; height: 13px !important; }
        }
        /* Mobile bottom nav safe area */
        @media (max-width: 1023px) {
            .mobile-main-pad { padding-bottom: 72px; }
        }
        /* Bottom nav active state */
        .bottom-nav-link.active { color: #D4A843; }
        .bottom-nav-link.active .bottom-nav-icon { background: rgba(212,168,67,0.15); }
        /* Package cards mobile */
        @media (max-width: 767px) {
            .pkg-card { padding: 20px !important; }
            .pkg-card h3 { font-size: 18px !important; }
        }
        /* Blog cards mobile */
        @media (max-width: 767px) {
            .blog-card-inner { padding: 18px !important; }
        }
        
        /* Hide Google Translate Legacy Top Banner Banner & overrides */
        .goog-te-banner-frame,
        .goog-te-banner-frame.skiptranslate,
        iframe.goog-te-banner-frame,
        iframe.goog-te-banner-frame.skiptranslate,
        iframe[id*="translate"],
        iframe[src*="translate"],
        .goog-te-banner,
        #goog-gt-tt,
        .goog-te-balloon-frame,
        .skiptranslate,
        .goog-te-gadget,
        .goog-te-gadget-icon,
        .goog-logo-link,
        #google_translate_element,
        .goog-te-gadget-simple {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            height: 0px !important;
            width: 0px !important;
        }
        body {
            top: 0px !important;
            position: static !important;
        }
        html {
            margin-top: 0px !important;
            top: 0px !important;
        }
        .goog-text-highlight {
            background-color: transparent !important;
            box-shadow: none !important;
            border: none !important;
        }
        /* Top Contact Bar text high contrast */
        .top-contact-link,
        .top-contact-link span {
            color: #FFFFFF !important;
            text-decoration: none !important;
        }
        .top-contact-link:hover,
        .top-contact-link:hover span {
            color: #D4A843 !important;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col" x-data="{ 
    mobileMenuOpen: false, 
    mobileLegalOpen: false,
    mobileTechOpen: false,
    annoucementOpen: true
}">

    <!-- TOP CONTACT BAR (Desktop) -->
    <div class="hidden md:flex w-full bg-[#0B1F3A] text-white text-xs py-1.5 px-4 md:px-8 border-b border-slate-700/50 notranslate">
        <div class="flex items-center justify-between w-full max-w-[1500px] mx-auto">
            <div class="flex items-center gap-6">
                <!-- Phone -->
                <a href="tel:{{ $cleanPhone }}" class="top-contact-link flex items-center gap-2 font-medium transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-[#D4A843] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    <span>{{ $contactPhone }}</span>
                </a>
                <!-- Email -->
                <a href="mailto:{{ $contactEmail }}" class="top-contact-link flex items-center gap-2 font-medium transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-[#D4A843] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    <span>{{ $contactEmail }}</span>
                </a>
            </div>
            
            <div class="flex items-center gap-3">
                <!-- WhatsApp -->
                <a href="https://wa.me/{{ $whatsappPhone }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 !text-white text-white font-semibold text-[11px] px-3 py-0.5 rounded-full transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>
    
    <!-- TOP CONTACT BAR (Mobile) -->
    <div class="md:hidden w-full bg-[#0B1F3A] text-white py-1.5 px-3 border-b border-slate-700/50 notranslate">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 overflow-hidden">
                <!-- Phone -->
                <a href="tel:{{ $cleanPhone }}" class="top-contact-link flex items-center gap-1 text-[11px] font-semibold active:opacity-80 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-[#D4A843] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    <span>{{ $contactPhone }}</span>
                </a>
                
                <span class="text-slate-600 text-[10px]">|</span>

                <!-- Email -->
                <a href="mailto:{{ $contactEmail }}" class="top-contact-link flex items-center gap-1 text-[11px] font-medium active:opacity-80 truncate">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-[#D4A843] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    <span class="truncate">{{ $contactEmail }}</span>
                </a>
            </div>

            <!-- WhatsApp -->
            <a href="https://wa.me/{{ $whatsappPhone }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-1 bg-emerald-600 hover:bg-emerald-500 !text-white text-white px-2.5 py-0.5 rounded-full text-[10px] font-semibold shrink-0 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                <span>WhatsApp</span>
            </a>
        </div>
    </div>

    <!-- NAVBAR -->
    <header class="sticky top-0 z-[100] bg-white border-b border-[#E2E0D8] h-[76px] notranslate">
        <div class="w-full max-w-[1500px] mx-auto px-[16px] md:px-[32px] h-full flex justify-between items-center gap-[16px]">
            
            <div class="flex flex-col justify-center flex-shrink-0">
                <a href="/" class="flex items-center">
                    <img src="/logo.png" alt="Foundida" width="160" height="64" loading="lazy" class="h-[64px] md:h-[63px] object-contain" onerror="this.onerror=null; this.outerHTML='<span class=\'text-[26px] md:text-[30px] font-bold text-[#0B1F3A] tracking-tight leading-none whitespace-nowrap\'>Foundida<span class=\'text-[#D4A843]\'>.</span></span>'">
                </a>
            </div>

            <!-- Center: Nav Links -->
            <nav class="hidden lg:flex lg:space-x-3 xl:space-x-4 2xl:space-x-6">
                <a href="/" class="text-[12px] xl:text-[13px] text-[#1A1A2E] font-medium hover:text-[#f57c00] transition-colors flex items-center h-[68px]">Home</a>
                
                <!-- Legal Services Dropdown -->
                <div class="relative group cursor-pointer flex items-center h-[68px]">
                    <span class="text-[12px] xl:text-[13px] text-[#1A1A2E] font-medium group-hover:text-[#f57c00] transition-colors flex items-center whitespace-nowrap">
                        Legal Services <span class="ml-1 text-[10px]">▼</span>
                    </span>
                    <div class="absolute top-[68px] bg-white border border-[#E2E0D8] shadow-xl rounded-b-[8px] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-[200] grid grid-cols-3" style="width: 820px; left: 0; padding: 28px; gap: 12px 32px;">
                        @php 
                            $legalSlugs = ['business-registration', 'gst-services', 'trademark-ip', 'licenses-registrations', 'tax-compliance', 'legal-documents-diy', 'vakil-lawyer-services', 'hr-payroll'];
                            $navLegalCats = \Illuminate\Support\Facades\Cache::remember('nav_legal_cats_v2', 3600, function() use ($legalSlugs) {
                                return \App\Models\ServiceCategory::with('services')->whereIn('slug', $legalSlugs)->get();
                            });
                            $navTechCats = \Illuminate\Support\Facades\Cache::remember('nav_tech_cats_v2', 3600, function() use ($legalSlugs) {
                                return \App\Models\ServiceCategory::with('services')->whereNotIn('slug', $legalSlugs)->get();
                            });
                        @endphp
                        @if($navLegalCats->take(7)->count() > 0)
                            @foreach($navLegalCats->take(7) as $cat)
                                <div>
                                    <div class="text-[#D4A843] text-[11px] font-bold uppercase tracking-[0.1em] mb-[4px] border-b border-[#E2E0D8] pb-[2px]">{{ $cat->name }}</div>
                                    <div class="flex flex-col space-y-[4px]">
                                        @foreach($cat->services->take(4) as $svc)
                                            <a href="{{ route('service.generic', ['category_slug' => $cat->slug, 'service_slug' => $svc->slug]) }}" class="block py-0.5 hover:text-[#f57c00] transition-all group/link">
                                                <div class="text-[12px] text-[#1A1A2E] group-hover/link:text-[#f57c00] font-medium leading-tight">{{ $svc->name_en }}</div>
                                                @if($svc->name_hi)
                                                    <div class="text-[10px] text-[#5C6370] leading-normal font-sans">{{ $svc->name_hi }}</div>
                                                @endif
                                            </a>
                                        @endforeach
                                        <a href="/services/{{ $cat->slug }}" class="text-[11px] text-[#5C6370] hover:text-[#1a237e] mt-1 font-semibold">View all &rarr;</a>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Tech Services Dropdown -->
                <div class="relative group cursor-pointer flex items-center h-[68px]">
                    <span class="text-[12px] xl:text-[13px] text-[#1A1A2E] font-medium group-hover:text-[#f57c00] transition-colors flex items-center whitespace-nowrap">
                        Tech Services <span class="ml-1 text-[10px]">▼</span>
                    </span>
                    <div class="absolute top-[68px] bg-white border border-[#E2E0D8] shadow-xl rounded-b-[8px] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-[200] grid grid-cols-3" style="width: 820px; left: -100px; padding: 28px; gap: 12px 32px;">
                        @if($navTechCats->count() > 0)
                            @foreach($navTechCats->take(6) as $cat)
                                <div>
                                    <div class="text-[#D4A843] text-[11px] font-bold uppercase tracking-[0.1em] mb-[4px] border-b border-[#E2E0D8] pb-[2px]">{{ $cat->name }}</div>
                                    <div class="flex flex-col space-y-[4px]">
                                        @foreach($cat->services->take(4) as $svc)
                                            <a href="{{ route('service.generic', ['category_slug' => $cat->slug, 'service_slug' => $svc->slug]) }}" class="block py-0.5 hover:text-[#f57c00] transition-all group/link">
                                                <div class="text-[12px] text-[#1A1A2E] group-hover/link:text-[#f57c00] font-medium leading-tight">{{ $svc->name_en }}</div>
                                                <div class="text-[10px] text-[#D4A843] font-bold">Enquire Now &rarr;</div>
                                            </a>
                                        @endforeach
                                        <a href="/services/{{ $cat->slug }}" class="text-[11px] text-[#5C6370] hover:text-[#1a237e] mt-1 font-semibold">View all &rarr;</a>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <a href="/packages" class="text-[12px] xl:text-[13px] text-[#1A1A2E] font-medium hover:text-[#f57c00] transition-colors flex items-center h-[68px]">Packages</a>
                <a href="/partner" class="text-[12px] xl:text-[13px] text-emerald-700 font-extrabold hover:text-emerald-500 transition-colors flex items-center h-[68px] whitespace-nowrap">
                    <i class="fas fa-handshake mr-1.5 text-emerald-600"></i> Partner <span class="bg-emerald-600 text-white text-[8px] font-extrabold px-1.5 py-0.5 ml-1 rounded-full shadow-sm animate-pulse">20-30%</span>
                </a>
                <a href="/funding-opportunities" class="text-[12px] xl:text-[13px] text-[#1A1A2E] font-bold hover:text-[#f57c00] transition-colors flex items-center h-[68px]">
                    Funding <span class="bg-red-500 text-white text-[8px] font-bold px-1 ml-1 rounded animate-pulse">NEW</span>
                </a>
                <a href="/blog" class="text-[12px] xl:text-[13px] text-[#1A1A2E] font-medium hover:text-[#f57c00] transition-colors flex items-center h-[68px]">Blog</a>
                <a href="/about" class="text-[12px] xl:text-[13px] text-[#1A1A2E] font-medium hover:text-[#f57c00] transition-colors flex items-center h-[68px]">About Us</a>
                <a href="/contact" class="text-[12px] xl:text-[13px] text-[#1A1A2E] font-medium hover:text-[#f57c00] transition-colors flex items-center h-[68px]">Contact</a>
            </nav>

            <!-- Right: Actions (Visible on Mobile & Desktop) -->
            <div class="flex items-center space-x-[8px] xl:space-x-[12px] 2xl:space-x-[16px] flex-shrink-0">


                <!-- Desktop-only actions -->
                <div class="hidden lg:flex items-center space-x-[8px] xl:space-x-[12px] 2xl:space-x-[16px]">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-[#0B1F3A] text-[13px] font-bold hover:text-[#f57c00] transition-colors whitespace-nowrap">
                                <i class="fas fa-tachometer-alt mr-1 text-[#f57c00]"></i> Admin Panel
                            </a>
                        @else
                            <a href="{{ route('dashboard.user') }}" class="text-[#0B1F3A] text-[13px] font-bold hover:text-[#f57c00] transition-colors whitespace-nowrap">
                                <i class="fas fa-user-circle mr-1 text-[#f57c00]"></i> My Account
                            </a>
                        @endif
                        <div class="h-[20px] w-[1px] bg-[#E2E0D8]"></div>
                    @else
                        <a href="/login" class="text-[#0B1F3A] text-[13px] font-bold hover:text-[#f57c00] transition-colors whitespace-nowrap flex items-center">
                            <i class="fas fa-sign-in-alt mr-1 text-[#f57c00]"></i> Login
                        </a>
                        <div class="h-[20px] w-[1px] bg-[#E2E0D8]"></div>
                    @endauth

                    <a href="tel:{{ $cleanPhone }}" class="hidden xl:flex text-[#0B1F3A] text-[13px] 2xl:text-[14px] font-bold items-center whitespace-nowrap hover:text-[#f57c00] transition-colors">
                        <i class="fas fa-phone-alt mr-2 text-[#f57c00]"></i>
                        {{ $contactPhone }}
                    </a>
                    
                    <div class="hidden xl:block h-[20px] w-[1px] bg-[#E2E0D8]"></div>

                    <a href="/live-session" class="bg-[#0B1F3A] text-[#D4A843] text-[13px] font-bold px-[16px] py-[10px] rounded-[4px] hover:bg-[#1a2b5e] transition-colors whitespace-nowrap flex items-center shadow-sm border border-[#D4A843]/30">
                        <i class="fas fa-video mr-1"></i> ₹99 Live Guide
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center lg:hidden">
                    <button @click="mobileMenuOpen = true" type="button" class="text-[#1A1A2E] hover:text-[#0B1F3A] p-1">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Drawer (Alpine.js) -->
        <div x-show="mobileMenuOpen" class="relative z-[150] lg:hidden" style="display: none;">
            <div x-show="mobileMenuOpen" class="fixed inset-0 bg-black/50" @click="mobileMenuOpen = false"></div>
            <div x-show="mobileMenuOpen" class="fixed inset-y-0 left-0 w-[80%] max-w-sm bg-white p-6 shadow-xl overflow-y-auto">
                <div class="flex justify-between items-center mb-6">
                    <a href="/" class="flex items-center">
                        <img src="/logo.png" alt="Foundida" width="120" height="48" loading="lazy" class="h-[48px] object-contain" onerror="this.onerror=null; this.outerHTML='<span class=\'text-[26px]\' font-bold text-[#0B1F3A] tracking-tight leading-none whitespace-nowrap\'>Foundida<span class=\'text-[#D4A843]\'>.</span></span>'">
                    </a>
                    <button @click="mobileMenuOpen = false" aria-label="Close mobile menu" class="text-[#1A1A2E]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <nav class="mobile-nav-links flex flex-col space-y-3">
                    <a href="/" class="text-[14px] text-[#1A1A2E] font-medium hover:text-[#f57c00]">Home</a>
                    
                    <!-- Collapsible Legal Services -->
                    <div x-data="{ openSub: null }">
                        <button @click="mobileLegalOpen = !mobileLegalOpen" class="w-full flex items-center justify-between text-[14px] text-[#1A1A2E] font-medium hover:text-[#f57c00] focus:outline-none">
                            <span>Legal Services</span>
                            <svg class="w-3 h-3 transition-transform duration-200" :class="mobileLegalOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="mobileLegalOpen" class="mobile-submenu pl-3 mt-1.5 space-y-1 border-l border-[#E2E0D8]" style="display: none;">
                            @if($navLegalCats->take(8)->count() > 0)
                                @foreach($navLegalCats->take(8) as $cat)
                                    <div class="py-0.5">
                                        <!-- Category Sub-header (Click to Expand services) -->
                                        <button @click="openSub = (openSub === '{{ $cat->slug }}' ? null : '{{ $cat->slug }}')" class="w-full flex items-center justify-between text-[12px] font-semibold uppercase tracking-wider text-gray-700 hover:text-gold py-0.5 focus:outline-none">
                                            <span>{{ $cat->name }}</span>
                                            <svg class="w-2.5 h-2.5 transition-transform duration-200" :class="openSub === '{{ $cat->slug }}' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                                        </button>
                                        
                                        <div x-show="openSub === '{{ $cat->slug }}'" class="flex flex-col space-y-2 pl-3 mt-1 pb-1.5 border-l border-gray-100/80">
                                            @foreach($cat->services->take(4) as $svc)
                                                <a href="{{ route('service.generic', ['category_slug' => $cat->slug, 'service_slug' => $svc->slug]) }}" @click="mobileMenuOpen = false" class="block py-0.5 hover:text-[#f57c00] transition-colors">
                                                    <div class="font-medium text-[#1A1A2E] text-[13px]">{{ $svc->name_en }}</div>
                                                    @if($svc->name_hi)
                                                        <div class="text-[11px] text-[#5C6370] leading-normal font-sans">{{ $svc->name_hi }}</div>
                                                    @endif
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <!-- Collapsible Tech Services -->
                    <div>
                        <button @click="mobileTechOpen = !mobileTechOpen" class="w-full flex items-center justify-between text-[14px] text-[#1A1A2E] font-medium hover:text-[#f57c00] focus:outline-none">
                            <span>Tech Services</span>
                            <svg class="w-3 h-3 transition-transform duration-200" :class="mobileTechOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="mobileTechOpen" class="mobile-submenu pl-3 mt-1.5 space-y-2 border-l border-[#E2E0D8]" style="display: none;">
                            @if(isset($navTechCats) && $navTechCats->count() > 0)
                                @foreach($navTechCats->take(8) as $cat)
                                    <div class="py-0.5">
                                        <a href="/services/{{ $cat->slug }}" @click="mobileMenuOpen = false" class="block font-semibold text-[#1A1A2E] text-[13px] hover:text-[#f57c00]">
                                            {{ $cat->name }} &rarr;
                                        </a>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <a href="/packages" class="text-[14px] text-[#1A1A2E] font-medium hover:text-[#f57c00]">Packages</a>
                    <a href="/partner" class="text-[14px] text-emerald-700 font-bold hover:text-emerald-500 flex items-center justify-between">
                        <span class="flex items-center gap-1.5"><i class="fas fa-handshake text-emerald-600"></i> Partner Program</span>
                        <span class="bg-emerald-600 text-white text-[9px] font-extrabold px-2 py-0.5 rounded-full">20-30% Commission</span>
                    </a>
                    <a href="{{ route('funding.index') }}" class="text-[14px] text-[#1A1A2E] font-medium hover:text-[#f57c00] flex items-center gap-1.5">
                        Funding <span class="bg-red-500 text-white text-[8px] font-bold px-1.5 py-0.5 rounded-full animate-pulse">NEW</span>
                    </a>
                    <a href="/blog" class="text-[14px] text-[#1A1A2E] font-medium hover:text-[#f57c00]">Blog</a>
                    <a href="/about" class="text-[14px] text-[#1A1A2E] font-medium hover:text-[#f57c00]">About Us</a>
                    <a href="/contact" class="text-[14px] text-[#1A1A2E] font-medium hover:text-[#f57c00]">Contact</a>
                    
                    <hr class="border-[#E2E0D8] my-2">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" @click="mobileMenuOpen = false" class="text-[14px] text-[#1A1A2E] font-medium hover:text-[#f57c00] flex items-center">
                                <i class="fas fa-tachometer-alt mr-2 text-gold"></i> Admin Panel
                            </a>
                        @else
                            <a href="{{ route('dashboard.user') }}" @click="mobileMenuOpen = false" class="text-[14px] text-[#1A1A2E] font-medium hover:text-[#f57c00] flex items-center">
                                <i class="fas fa-user-circle mr-2 text-gold"></i> My Account
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" @submit="mobileMenuOpen = false" class="block w-full">
                            @csrf
                            <button type="submit" class="text-[14px] text-red-500 font-medium hover:text-red-700 flex items-center w-full text-left focus:outline-none">
                                <i class="fas fa-sign-out-alt mr-2 text-red-500"></i> Logout
                            </button>
                        </form>
                    @else
                        <a href="/login" @click="mobileMenuOpen = false" class="text-[14px] text-[#1A1A2E] font-medium hover:text-[#f57c00] flex items-center">
                            <i class="fas fa-sign-in-alt mr-2 text-gold"></i> Login / Register
                        </a>
                    @endauth

                    <hr class="border-[#E2E0D8] my-2">
                    <div class="space-y-2 mb-3">
                        <a href="tel:{{ $cleanPhone }}" class="text-[#0B1F3A] text-[14px] font-semibold flex items-center hover:text-[#f57c00] transition-colors">
                            <i class="fas fa-phone-alt mr-2.5 text-[#f57c00]"></i>
                            {{ $contactPhone }}
                        </a>
                        <a href="mailto:{{ $contactEmail }}" class="text-[#0B1F3A] text-[13px] font-medium flex items-center hover:text-[#f57c00] transition-colors">
                            <i class="fas fa-envelope mr-2.5 text-[#D4A843]"></i>
                            {{ $contactEmail }}
                        </a>
                    </div>

                    <a href="tel:{{ $cleanPhone }}" @click="mobileMenuOpen = false" class="bg-[#f57c00] text-white text-[14px] font-semibold px-[20px] py-[12px] rounded-[4px] text-center block">Free Consultation</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-grow mobile-main-pad">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-[#0B1F3A] pt-[44px] pb-[28px] mt-auto text-white">
        <div class="w-full max-w-[1500px] mx-auto px-[16px] md:px-[32px]">
            <!-- Top: 4-column grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <!-- Col 1 (Brand) -->
                <div class="md:col-span-1">
                    <div class="flex items-center">
                        <img src="/logo.png" alt="Foundida" width="140" height="56" loading="lazy" class="h-[56px] object-contain filter brightness-0 invert" onerror="this.onerror=null; this.outerHTML='<div class=\'text-[32px] font-bold text-white tracking-tight leading-none\'>Foundida.</div>'">
                    </div>
                    <div class="text-[#E2E0D8] text-[13px] mt-[12px] leading-relaxed">India's trusted Legal & Tech platform for Startups. From idea to launch, we've got you covered.</div>
                    
                    <!-- Social Icons -->
                    <div class="flex space-x-3 mt-[24px]">
                        <!-- Facebook -->
                        @if(!empty($facebookUrl))
                        <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" class="social-link w-[36px] h-[36px] rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-[#f57c00] transition-all" aria-label="Facebook">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3-3v6.95c4.56-.93 8-4.96 8-9.75z"/></svg>
                        </a>
                        @endif
                        <!-- Instagram -->
                        @if(!empty($instagramUrl))
                        <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="social-link w-[36px] h-[36px] rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-[#f57c00] transition-all" aria-label="Instagram">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                        @endif
                        <!-- LinkedIn -->
                        @if(!empty($linkedinUrl))
                        <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" class="social-link w-[36px] h-[36px] rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-[#f57c00] transition-all" aria-label="LinkedIn">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                        @endif
                        <!-- X / Twitter -->
                        @if(!empty($twitterUrl))
                        <a href="{{ $twitterUrl }}" target="_blank" rel="noopener noreferrer" class="social-link w-[36px] h-[36px] rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-[#f57c00] transition-all" aria-label="Twitter">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        @endif
                        <!-- YouTube -->
                        @if(!empty($youtubeUrl))
                        <a href="{{ $youtubeUrl }}" target="_blank" rel="noopener noreferrer" class="social-link w-[36px] h-[36px] rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-[#f57c00] transition-all" aria-label="YouTube">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.163a3.003 3.003 0 00-2.11-2.11C19.528 3.545 12 3.545 12 3.545s-7.528 0-9.388.508a3.003 3.003 0 00-2.11 2.11C0 8.022 0 12 0 12s0 3.978.502 5.837a3.003 3.003 0 002.11 2.11c1.86.508 9.388.508 9.388.508s7.528 0 9.388-.508a3.003 3.003 0 002.11-2.11C24 15.978 24 12 24 12s0-3.978-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                        @endif
                        <!-- WhatsApp -->
                        @if(!empty($whatsappPhone))
                        <a href="https://wa.me/{{ $whatsappPhone }}" target="_blank" rel="noopener noreferrer" class="social-link w-[36px] h-[36px] rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-[#f57c00] transition-all" aria-label="WhatsApp">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.666.988 3.31 1.489 5.355 1.49 5.511 0 9.993-4.474 9.997-9.986.002-2.67-1.035-5.18-2.919-7.066C17.135 1.706 14.634.666 12.01.666 6.5.666 2.017 5.148 2.013 10.66c-.001 2.045.507 3.7 1.499 5.373L2.52 20.8l4.127-1.646zm11.233-7.514c-.33-.165-1.951-.963-2.251-1.073-.3-.11-.519-.165-.738.165-.219.33-.848 1.073-1.039 1.293-.19.22-.382.247-.711.082-.33-.165-1.393-.513-2.653-1.638-.98-.874-1.641-1.953-1.833-2.282-.19-.33-.02-.508.145-.671.149-.148.33-.385.495-.578.165-.192.219-.33.329-.55.11-.22.055-.412-.028-.577-.082-.165-.738-1.786-1.011-2.446-.266-.64-.537-.552-.738-.562-.19-.01-.41-.01-.628-.01-.219 0-.575.082-.876.412-.3.33-1.148 1.127-1.148 2.747 0 1.62 1.177 3.184 1.341 3.404.165.22 2.316 3.537 5.61 4.96.783.338 1.395.54 1.872.69.787.25 1.5.215 2.065.13.63-.095 1.951-.798 2.224-1.54.273-.742.273-1.375.191-1.513-.082-.137-.3-.22-.63-.385z"/></svg>
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Col 2 (Legal Services) -->
                <div>
                    <div class="text-[#f57c00] text-[12px] font-bold uppercase tracking-[0.15em] mb-[16px]">LEGAL SERVICES</div>
                    <div class="flex flex-col space-y-[12px]">
                        <a href="/services/business-registration" class="text-[#E2E0D8] text-[13px] hover:text-[#f57c00] transition-colors">Company Registration</a>
                        <a href="/services/trademark-ip" class="text-[#E2E0D8] text-[13px] hover:text-[#f57c00] transition-colors">Trademark & IP</a>
                        <a href="/services/gst-services" class="text-[#E2E0D8] text-[13px] hover:text-[#f57c00] transition-colors">GST & Taxes</a>
                        <a href="/services/licenses-registrations" class="text-[#E2E0D8] text-[13px] hover:text-[#f57c00] transition-colors">Licenses & Registrations</a>
                        <a href="/services/tax-compliance" class="text-[#E2E0D8] text-[13px] hover:text-[#f57c00] transition-colors">Annual Compliance</a>
                    </div>
                </div>

                <!-- Col 3 (Tech Services) -->
                <div>
                    <div class="text-[#f57c00] text-[12px] font-bold uppercase tracking-[0.15em] mb-[16px]">TECH SERVICES</div>
                    <div class="flex flex-col space-y-[12px]">
                        <a href="/services/tech-services/website-development" class="text-[#E2E0D8] text-[13px] hover:text-[#f57c00] transition-colors">Website Development</a>
                        <a href="/services/tech-services/mobile-app-development" class="text-[#E2E0D8] text-[13px] hover:text-[#f57c00] transition-colors">Mobile App Development</a>
                        <a href="/services/tech-services/domain-hosting-setup" class="text-[#E2E0D8] text-[13px] hover:text-[#f57c00] transition-colors">Domain & Hosting</a>
                        <a href="/services/tech-services/logo-brand-identity" class="text-[#E2E0D8] text-[13px] hover:text-[#f57c00] transition-colors">Logo & Branding</a>
                        <a href="/services/tech-services/e-commerce-store" class="text-[#E2E0D8] text-[13px] hover:text-[#f57c00] transition-colors">E-commerce Store</a>
                        <a href="/partner" class="text-emerald-400 font-bold text-[13px] hover:text-emerald-300 transition-colors flex items-center gap-1.5 mt-1">
                            <i class="fas fa-handshake"></i> Partner Program (Earn 20-30%)
                        </a>
                        <a href="/funding-opportunities" class="text-[#f5a623] font-bold text-[13px] hover:text-amber-300 transition-colors flex items-center gap-1.5">
                            <i class="fas fa-seedling"></i> Funding Opportunities
                        </a>
                    </div>
                </div>

                <!-- Col 4 (Contact & Badges) -->
                <div>
                    <div class="text-[#f57c00] text-[12px] font-bold uppercase tracking-[0.15em] mb-[16px]">CONTACT US</div>
                    <a href="tel:{{ $cleanPhone }}" class="block text-white text-[18px] font-bold hover:text-[#f5a623] transition-colors">{{ $contactPhone }}</a>
                    <a href="mailto:{{ $contactEmail }}" class="block text-[#E2E0D8] text-[13px] mt-[4px] hover:text-[#f5a623] transition-colors">{{ $contactEmail }}</a>
                    
                    <div class="mt-4">
                        <a href="tel:{{ $cleanPhone }}" class="inline-flex items-center bg-[#f57c00] text-white text-[13px] font-semibold px-[20px] py-[10px] rounded-[4px] hover:bg-[#ef6c00] transition-colors whitespace-nowrap shadow-sm">
                            <i class="fas fa-headset mr-2"></i> Free Consultation
                        </a>
                    </div>
                    
                    <div class="mt-[32px] space-y-[12px]">
                        <!-- Local SEO: NAP (Name, Address, Phone) -->
                        <div class="mb-4">
                            <h4 class="text-[12px] font-bold text-[#D4A843] mb-1">{{ $siteName }} Headquarters</h4>
                            <address class="text-[12px] text-white/80 not-italic leading-relaxed">
                                {!! nl2br(e($officeAddress)) !!}<br>
                                Phone: {{ $contactPhone }}
                            </address>
                        </div>
                        <div class="flex items-center text-white/80 bg-white/10 px-3 py-2 rounded">
                            <svg class="w-5 h-5 mr-3 text-[#f57c00]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            <div class="text-[12px] font-medium leading-tight">Startup India<br><span class="text-[10px] text-white/60">Recognized Platform</span></div>
                        </div>
                        <div class="flex items-center text-white/80 bg-white/10 px-3 py-2 rounded">
                            <svg class="w-5 h-5 mr-3 text-[#f57c00]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                            <div class="text-[12px] font-medium leading-tight">Bar Council of India<br><span class="text-[10px] text-white/60">Verified Lawyers</span></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Bottom Bar -->
            <div class="border-t border-white/10 pt-[24px] mt-[48px] flex flex-col md:flex-row justify-between items-center text-[12px] text-[#E2E0D8]/60">
                <div>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</div>
                <div class="mt-4 md:mt-0 space-x-[16px]">
                    <a href="/about" class="text-[#E2E0D8] hover:text-white transition-colors">About Us</a>
                    <a href="/privacy-policy" class="text-[#E2E0D8] hover:text-white transition-colors">Privacy Policy</a>
                    <a href="/terms" class="text-[#E2E0D8] hover:text-white transition-colors">Terms</a>
                    <a href="/refund-policy" class="text-[#E2E0D8] hover:text-white transition-colors">Refund Policy</a>
                    <a href="/disclaimer" class="text-[#E2E0D8] hover:text-white transition-colors">Disclaimer</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- WHATSAPP FLOATING BUTTON -->
    <a href="https://wa.me/{{ $whatsappPhone }}" target="_blank" rel="noopener noreferrer" class="fixed bottom-[84px] lg:bottom-[24px] right-[16px] lg:right-[24px] z-[90] bg-[#25D366] text-white w-[48px] h-[48px] rounded-full flex items-center justify-center shadow-xl hover:bg-[#20bd5a] transition-all hover:scale-110 focus:outline-none" aria-label="Chat on WhatsApp">
        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
    </a>



    <!-- ===== MOBILE BOTTOM NAVIGATION BAR ===== -->
    <nav class="fixed bottom-0 left-0 right-0 z-[200] lg:hidden bg-white border-t border-gray-200 shadow-2xl notranslate" style="padding-bottom: env(safe-area-inset-bottom)">
        <div class="grid grid-cols-5 h-[64px]">

            <!-- Home -->
            <a href="/" id="bnav-home" class="bottom-nav-link flex flex-col items-center justify-center gap-[3px] text-gray-400 hover:text-[#D4A843] transition-colors">
                <div class="bottom-nav-icon w-[34px] h-[34px] rounded-xl flex items-center justify-center transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <span class="text-[9px] font-bold leading-none">Home</span>
            </a>

            <!-- Legal -->
            <a href="/services/gst-services" id="bnav-legal" class="bottom-nav-link flex flex-col items-center justify-center gap-[3px] text-gray-400 hover:text-[#D4A843] transition-colors">
                <div class="bottom-nav-icon w-[34px] h-[34px] rounded-xl flex items-center justify-center transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                    </svg>
                </div>
                <span class="text-[9px] font-bold leading-none">Legal</span>
            </a>

            <!-- Center CTA -->
            <a href="/contact" id="bnav-consult" class="bottom-nav-link flex flex-col items-center justify-center gap-[2px] -mt-[10px]">
                <div class="w-[50px] h-[50px] bg-[#D4A843] rounded-2xl flex items-center justify-center shadow-lg hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-[#0B1F3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <span class="text-[9px] font-extrabold leading-none text-[#D4A843]">Call</span>
            </a>

            <!-- Packages -->
            <a href="/packages" id="bnav-pkg" class="bottom-nav-link flex flex-col items-center justify-center gap-[3px] text-gray-400 hover:text-[#D4A843] transition-colors">
                <div class="bottom-nav-icon w-[34px] h-[34px] rounded-xl flex items-center justify-center transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <span class="text-[9px] font-bold leading-none">Packages</span>
            </a>

            <!-- Blog -->
            <a href="/blog" id="bnav-blog" class="bottom-nav-link flex flex-col items-center justify-center gap-[3px] text-gray-400 hover:text-[#D4A843] transition-colors">
                <div class="bottom-nav-icon w-[34px] h-[34px] rounded-xl flex items-center justify-center transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                <span class="text-[9px] font-bold leading-none">Blog</span>
            </a>

        </div>
    </nav>

    <script>
    // Highlight active bottom nav link
    (function() {
        const path = window.location.pathname;
        const map = {
            'bnav-home': ['/'],
            'bnav-legal': ['/services', '/vakeel', '/diy'],
            'bnav-consult': ['/contact'],
            'bnav-pkg': ['/packages', '/pricing'],
            'bnav-blog': ['/blog'],
        };
        Object.entries(map).forEach(([id, paths]) => {
            const el = document.getElementById(id);
            if (!el) return;
            const match = paths.some(p => p === '/' ? path === '/' : path.startsWith(p));
            if (match) {
                el.classList.add('active');
                el.style.color = '#D4A843';
            }
        });
    })();

    // Smooth scroll to #consultation on homepage
    document.addEventListener('click', function(e) {
        const anchor = e.target.closest('a');
        if (!anchor) return;
        
        const href = anchor.getAttribute('href');
        if (href && (href === '#consultation' || href === '/#consultation' || href.endsWith('/#consultation'))) {
            const path = window.location.pathname;
            if (path === '/' || path === '' || path === '/index.php') {
                const target = document.getElementById('consultation');
                if (target) {
                    e.preventDefault();
                    
                    const header = document.querySelector('header');
                    let offset = 80;
                    if (header) {
                        offset = header.offsetHeight;
                    }
                    
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - offset - 20;
                    
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        }
    });
    </script>

    @stack('scripts')
</body>
</html>

