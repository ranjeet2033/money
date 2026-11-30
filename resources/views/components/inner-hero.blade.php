<section class="relative overflow-hidden py-6 sm:py-9 md:py-14 lg:py-16 z-10" style="background-color: #0d1b3e; background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1.2px, transparent 1.2px); background-size: 22px 22px;">
    <!-- Top ambient glow (Gold) -->
    <div class="absolute -top-24 -right-24 w-72 h-72 sm:w-96 sm:h-96 rounded-full bg-[#f5a623]/15 blur-3xl pointer-events-none z-0"></div>
    <!-- Bottom ambient glow (Emerald) -->
    <div class="absolute -bottom-24 -left-24 w-72 h-72 sm:w-96 sm:h-96 rounded-full bg-[#2D7A4F]/20 blur-3xl pointer-events-none z-0"></div>

    <!-- Faint circuit board / tech texture -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden z-0 opacity-25">
        <svg class="absolute right-0 top-0 w-[420px] sm:w-[600px] h-[420px] sm:h-[600px] text-white/10" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="0.35">
            <path d="M10,20 L30,20 L40,30 L70,30 L80,40 L90,40" />
            <path d="M20,50 L40,50 L50,60 L80,60" />
            <path d="M60,10 L70,20 L90,20" />
            <circle cx="30" cy="20" r="1" fill="currentColor" />
            <circle cx="70" cy="30" r="1" fill="currentColor" />
            <circle cx="40" cy="50" r="1" fill="currentColor" />
            <circle cx="80" cy="60" r="1" fill="currentColor" />
            <rect x="15" y="65" width="20" height="26" rx="1" stroke-dasharray="2 1" />
            <line x1="19" y1="71" x2="31" y2="71" stroke-width="0.5" />
            <line x1="19" y1="76" x2="31" y2="76" stroke-width="0.5" />
            <line x1="19" y1="81" x2="27" y2="81" stroke-width="0.5" />
        </svg>
    </div>

    <div class="w-full max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 relative z-10">
        {{ $slot }}
    </div>
</section>
