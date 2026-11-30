@extends('layouts.app')

@section('title', 'Foundida Digital Partner Program | अपनी दुकान से Legal & IT Services Provide Karein')
@section('meta_description', 'Cyber Cafe, CSC VLE, Jan Seva Kendra aur Computer Dukan ke liye Foundida Digital Partner Program. Zero Investment me Website, GST, Billing Software aur Company Registration provide karein aur 20-30% direct commission paayein.')

@section('content')
@php
    $waPhone = '917217645059';
    $callPhone = '+917217645059';
    $callPhoneDisplay = '+91 72176 45059';
    $defaultWaMsg = rawurlencode('Namaste Vivek Sir! Mujhe Foundida Digital Business Partner Program me judna hai. Kripya partner details aur shop marketing kit share karein.');
    $defaultWaUrl = "https://wa.me/{$waPhone}?text={$defaultWaMsg}";
    $categories = $categories ?? \App\Models\ServiceCategory::with('services')->get();
@endphp

<!-- PARTNER PAGE CONTAINER -->
<div class="bg-slate-50 text-slate-800 font-sans selection:bg-[#D4A843] selection:text-white pb-24 md:pb-16" x-data="{
    calcWebsites: 2,
    calcGst: 4,
    calcSoftwares: 1,
    calcCompanies: 1,
    leadModalOpen: false,
    partnerName: '',
    shopName: '',
    partnerPhone: '',
    partnerCity: '',
    serviceInterest: 'All Legal & IT Services',
    specificService: '',
    activeCatFilter: 'all',
    searchServiceQuery: '',
    matchesService(nameEn, nameHi, catSlug) {
        let matchesCat = (this.activeCatFilter === 'all' || this.activeCatFilter === catSlug);
        if (!matchesCat) return false;
        if (!this.searchServiceQuery) return true;
        let q = this.searchServiceQuery.toLowerCase();
        return nameEn.toLowerCase().includes(q) || (nameHi && nameHi.toLowerCase().includes(q));
    },
    get totalEarnings() {
        return (this.calcWebsites * 2500) + (this.calcGst * 600) + (this.calcSoftwares * 4000) + (this.calcCompanies * 1800);
    },
    sendLeadWhatsApp() {
        if (!this.partnerName || !this.partnerPhone) {
            alert('Kripya apna naam aur WhatsApp number bharein.');
            return;
        }
        let spec = this.specificService ? ` (${this.specificService})` : '';
        let msg = `*Foundida Partner Program Application*\n` +
                  `👤 Name: ${this.partnerName}\n` +
                  `🏪 Shop/Center: ${this.shopName || 'N/A'}\n` +
                  `📱 Phone: ${this.partnerPhone}\n` +
                  `📍 City: ${this.partnerCity || 'N/A'}\n` +
                  `💼 Interested Service: ${this.serviceInterest}${spec}\n\n` +
                  `Namaste Vivek Sir, mai Foundida Digital Partner ke roop me register hona chahta hu. Kripya onboarding confirm karein!`;
        window.open(`https://wa.me/{{ $waPhone }}?text=${encodeURIComponent(msg)}`, '_blank');
        this.leadModalOpen = false;
    }
}">

    <!-- ==========================================================================
         HERO SECTION: 100% Zero Investment & High Converting
    ========================================================================== -->
    <section class="relative pt-8 pb-12 sm:pt-12 sm:pb-16 bg-gradient-to-b from-[#0B1F3A] via-[#0d2342] to-[#0B1F3A] text-white border-b border-white/10 overflow-hidden">
        <!-- Tech Ambient Glow -->
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-[650px] h-[300px] bg-[#D4A843]/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Top Announcement Pill -->
            <div class="flex justify-center lg:justify-start mb-5">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-xs font-semibold backdrop-blur-md shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Official Foundida Partner Network &bull; 100% Free &bull; Zero Investment</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- Left: Headline & Core Value (7 Cols) -->
                <div class="lg:col-span-7 space-y-5 text-center lg:text-left">
                    
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-[1.18] font-serif">
                        अपनी दुकान को बनाएं <br class="hidden sm:inline">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#D4A843] via-amber-200 to-[#F5A623]">Full Legal &amp; IT Solutions Hub</span>
                        <span class="text-white block text-xl sm:text-2xl font-bold mt-2 font-sans">बिना ₹1 खर्च किए!</span>
                    </h1>

                    <!-- Message Card in Hindi -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 text-gray-200 text-xs sm:text-sm leading-relaxed text-left shadow-lg">
                        <p>
                            <span class="text-[#D4A843] font-bold text-base">💡</span>
                            <strong>Cyber Cafe, CSC Centre, Jan Seva Kendra aur Computer Dukan</strong> ke liye sabse bada mauka. Apni dukan se <strong>Website, GST Billing Software, Company Registration, Trademark aur Tax Services</strong> provide karein. Pura technical &amp; legal kaam <strong>Foundida Experts</strong> karenge — aur <span class="text-emerald-400 font-bold">project cost ka 20% se 30% direct commission</span> seedha aapke Bank ya UPI me aayega!
                        </p>
                    </div>

                    <!-- 4 Trust Badges Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3.5 pt-1">
                        <div class="p-3 rounded-2xl bg-white/5 border border-white/10 border-t-2 border-t-emerald-400 text-center backdrop-blur-sm">
                            <div class="text-[10px] sm:text-xs text-gray-400 font-medium">Upfront Kharch</div>
                            <div class="text-base sm:text-lg font-extrabold text-emerald-400 mt-0.5">₹0 (Free)</div>
                            <div class="text-[10px] text-gray-400">Zero Investment</div>
                        </div>

                        <div class="p-3 rounded-2xl bg-white/5 border border-white/10 border-t-2 border-t-[#D4A843] text-center backdrop-blur-sm">
                            <div class="text-[10px] sm:text-xs text-gray-400 font-medium">Aapka Munafa</div>
                            <div class="text-base sm:text-lg font-extrabold text-[#D4A843] mt-0.5">20% – 30%</div>
                            <div class="text-[10px] text-gray-400">On Every Deal</div>
                        </div>

                        <div class="p-3 rounded-2xl bg-white/5 border border-white/10 border-t-2 border-t-blue-400 text-center backdrop-blur-sm">
                            <div class="text-[10px] sm:text-xs text-gray-400 font-medium">Services Menu</div>
                            <div class="text-base sm:text-lg font-extrabold text-blue-400 mt-0.5">150+ Services</div>
                            <div class="text-[10px] text-gray-400">Legal + IT Tech</div>
                        </div>

                        <div class="p-3 rounded-2xl bg-white/5 border border-white/10 border-t-2 border-t-purple-400 text-center backdrop-blur-sm">
                            <div class="text-[10px] sm:text-xs text-gray-400 font-medium">Technical Work</div>
                            <div class="text-base sm:text-lg font-extrabold text-purple-300 mt-0.5">100% Ours</div>
                            <div class="text-[10px] text-gray-400">No Coding / Law</div>
                        </div>
                    </div>

                    <!-- Direct Instant Action Buttons (WhatsApp & Call) -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-3.5 pt-2">
                        
                        <!-- WhatsApp Chat Button (Primary) -->
                        <a 
                            href="{{ $defaultWaUrl }}" 
                            target="_blank" 
                            rel="noopener noreferrer" 
                            class="px-6 py-3.5 rounded-xl font-extrabold text-xs sm:text-sm text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-xl shadow-emerald-900/40 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2.5 text-center group"
                        >
                            <i class="fab fa-whatsapp text-lg text-white group-hover:scale-110 transition-transform"></i>
                            <span>WhatsApp Par Partner Banein</span>
                        </a>

                        <!-- Direct Call Button -->
                        <a 
                            href="tel:{{ $callPhone }}" 
                            class="px-6 py-3.5 rounded-xl font-bold text-xs sm:text-sm text-white bg-white/10 hover:bg-white/20 border border-white/25 shadow-sm hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2 text-center"
                        >
                            <i class="fas fa-phone-alt text-[#D4A843]"></i>
                            <span>Call: {{ $callPhoneDisplay }}</span>
                        </a>

                        <!-- Quick Lead Submission Modal Button -->
                        <button 
                            type="button"
                            @click="leadModalOpen = true"
                            class="px-5 py-3.5 rounded-xl font-bold text-xs sm:text-sm text-[#0B1F3A] bg-[#D4A843] hover:bg-[#e4b652] shadow-md hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2 text-center"
                        >
                            <i class="fas fa-paper-plane"></i>
                            <span>Send Client Lead</span>
                        </button>

                    </div>

                    <!-- Trust Checklist Subtext -->
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 text-xs text-gray-300 font-medium pt-1">
                        <span class="flex items-center gap-1.5"><i class="fas fa-check-circle text-emerald-400"></i> Free Shop Marketing Banner PDF</span>
                        <span class="flex items-center gap-1.5"><i class="fas fa-check-circle text-emerald-400"></i> Same-Day UPI / Bank Payout</span>
                        <span class="flex items-center gap-1.5"><i class="fas fa-check-circle text-emerald-400"></i> Direct Senior Support</span>
                    </div>

                </div>

                <!-- Right: High-Impact Visual Card (5 Cols) -->
                <div class="lg:col-span-5">
                    <div class="relative bg-gradient-to-br from-white/10 to-white/5 p-4 sm:p-6 rounded-3xl border border-white/20 shadow-2xl backdrop-blur-xl">
                        
                        <div class="flex items-center justify-between pb-3 border-b border-white/15">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-emerald-400 animate-ping"></span>
                                <span class="font-bold text-xs uppercase tracking-wider text-emerald-300">Live Partner Network</span>
                            </div>
                            <span class="text-[11px] text-gray-300 font-mono">100+ Active Centres</span>
                        </div>

                        <!-- Highlights List -->
                        <div class="mt-4 space-y-3.5 text-xs text-gray-200">
                            <div class="p-3 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 font-bold text-sm">
                                    ₹
                                </div>
                                <div>
                                    <strong class="text-white block text-sm">Monthly Extra Income: ₹15,000 – ₹50,000+</strong>
                                    <span class="text-gray-300 text-[11px]">Bina dukan ka rent badhaye, bina naya staff rakhe extra munafa.</span>
                                </div>
                            </div>

                            <div class="p-3 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center shrink-0 font-bold text-sm">
                                    💻
                                </div>
                                <div>
                                    <strong class="text-white block text-sm">Tech &amp; IT Suite Ready</strong>
                                    <span class="text-gray-300 text-[11px]">Website, E-commerce, Billing Software, Android/iOS Apps.</span>
                                </div>
                            </div>

                            <div class="p-3 rounded-xl bg-white/5 border border-white/10 flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-[#D4A843]/20 text-[#D4A843] flex items-center justify-center shrink-0 font-bold text-sm">
                                    ⚖️
                                </div>
                                <div>
                                    <strong class="text-white block text-sm">Legal &amp; Business Registrations</strong>
                                    <span class="text-gray-300 text-[11px]">Pvt Ltd, GST, Trademark, FSSAI, MSME &amp; Funding Schemes.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Direct WhatsApp Action in Card -->
                        <div class="mt-5 pt-4 border-t border-white/15 text-center">
                            <a 
                                href="{{ $defaultWaUrl }}" 
                                target="_blank"
                                class="w-full py-3 px-4 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white font-extrabold text-xs flex items-center justify-center gap-2 shadow-lg transition-all"
                            >
                                <i class="fab fa-whatsapp text-lg"></i>
                                <span>Join Directly via WhatsApp (+91 72176 45059)</span>
                            </a>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ==========================================================================
         SECTION 2: 3 SIMPLE STEPS TO EARN (HINDI EXPLANATION)
    ========================================================================== -->
    <section class="py-10 sm:py-14 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12 space-y-2">
                <span class="px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-wider bg-blue-50 text-blue-800 border border-blue-200">
                    3 Simple Steps
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight font-serif">
                    यह पार्टनरशिप कैसे काम करती है?
                </h2>
                <p class="text-xs sm:text-sm text-slate-600">
                    आपको कोई कोडिंग या लीगल फाइलिंग नहीं करनी है — बस 3 आसान स्टेप्स में काम होगा:
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Step 1 Card -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 hover:shadow-lg transition-all space-y-3 text-left group">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-600 text-white font-bold text-base flex items-center justify-center shrink-0 shadow-md">
                            1
                        </div>
                        <h3 class="text-base font-bold text-slate-900">ग्राहक की जरूरत समझें</h3>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        दुकान पर आने वाले व्यापारी या कस्टमर से पूछें — <strong>दुकान का बिलिंग सॉफ्टवेयर, बिज़नेस वेबसाइट, GST नंबर, कंपनी रजिस्ट्रेशन या ट्रेडमार्क</strong> बनवाना है?
                    </p>
                    <div class="text-xs font-semibold text-blue-700 flex items-center gap-1.5 pt-1">
                        <i class="fas fa-check text-blue-600"></i>
                        <span>हमारी फ्री शॉप पोस्टर देखकर ग्राहक खुद पूछेंगे</span>
                    </div>
                </div>

                <!-- Step 2 Card -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-amber-400 hover:shadow-lg transition-all space-y-3 text-left group">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#F5A623] text-slate-900 font-bold text-base flex items-center justify-center shrink-0 shadow-md">
                            2
                        </div>
                        <h3 class="text-base font-bold text-slate-900">Foundida को WhatsApp करें</h3>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        ग्राहक का नाम, मोबाइल नंबर और जरूरत हमारे <strong>WhatsApp (+91 72176 45059)</strong> पर भेज दें या कॉल पर बात करवा दें।
                    </p>
                    <div class="text-xs font-semibold text-[#b87810] flex items-center gap-1.5 pt-1">
                        <i class="fas fa-check text-[#F5A623]"></i>
                        <span>कस्टमर से पूरी डीलिंग और कोटेशन Foundida टीम करेगी</span>
                    </div>
                </div>

                <!-- Step 3 Card -->
                <div class="p-6 rounded-2xl bg-emerald-50/70 border border-emerald-200 hover:border-emerald-300 hover:shadow-lg transition-all space-y-3 text-left group">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-bold text-base flex items-center justify-center shrink-0 shadow-md">
                            3
                        </div>
                        <h3 class="text-base font-bold text-slate-900">काम पूरा &bull; सीधा कमीशन</h3>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Foundida टीम प्रोजेक्ट डिलीवर करेगी और आपका <strong>प्रोजेक्ट कॉस्ट का 20% से 30% कमीशन</strong> तुरंत आपके <strong>Bank या Google Pay/PhonePe</strong> में आ जाएगा!
                    </p>
                    <div class="text-xs font-semibold text-emerald-700 flex items-center gap-1.5 pt-1">
                        <i class="fas fa-check text-emerald-600"></i>
                        <span>100% पारदर्शी और तुरंत भुगतान की गारंटी</span>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ==========================================================================
         SECTION 3: INTERACTIVE COMMISSION CALCULATOR (ALPINE.JS)
    ========================================================================== -->
    <section class="py-10 sm:py-14 bg-gradient-to-br from-[#0B1F3A] to-[#122849] text-white border-b border-white/10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-8 space-y-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#D4A843]/20 text-[#D4A843] border border-[#D4A843]/30">
                    Live Earnings Calculator
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight font-serif text-white">
                    महीने में आपकी कितनी कमाई होगी?
                </h2>
                <p class="text-xs sm:text-sm text-gray-300">
                    नीचे दिए गए स्लाइडर्स को आगे-पीछे करके अपनी संभावित मासिक कमाई देखें:
                </p>
            </div>

            <div class="bg-white/10 backdrop-blur-xl p-6 sm:p-8 rounded-3xl border border-white/20 shadow-2xl">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                    
                    <!-- Sliders Column -->
                    <div class="space-y-5">
                        
                        <!-- 1. Websites -->
                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-semibold mb-1.5">
                                <span class="text-gray-200">🌐 Websites (Dukan, School, Hospital)</span>
                                <span class="text-[#D4A843] font-bold" x-text="calcWebsites + ' Clients (₹' + (calcWebsites * 2500) + ')'"></span>
                            </div>
                            <input type="range" min="0" max="10" x-model.number="calcWebsites" class="w-full h-2 bg-white/20 rounded-lg appearance-none cursor-pointer accent-[#D4A843]">
                            <div class="flex justify-between text-[10px] text-gray-400 mt-1"><span>0</span><span>Avg. ₹2,500/client</span><span>10</span></div>
                        </div>

                        <!-- 2. GST Registrations & Filings -->
                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-semibold mb-1.5">
                                <span class="text-gray-200">📑 GST Services &amp; Filings</span>
                                <span class="text-[#D4A843] font-bold" x-text="calcGst + ' Clients (₹' + (calcGst * 600) + ')'"></span>
                            </div>
                            <input type="range" min="0" max="20" x-model.number="calcGst" class="w-full h-2 bg-white/20 rounded-lg appearance-none cursor-pointer accent-[#D4A843]">
                            <div class="flex justify-between text-[10px] text-gray-400 mt-1"><span>0</span><span>Avg. ₹600/client</span><span>20</span></div>
                        </div>

                        <!-- 3. Billing & POS Softwares -->
                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-semibold mb-1.5">
                                <span class="text-gray-200">💻 Billing &amp; Inventory Software</span>
                                <span class="text-[#D4A843] font-bold" x-text="calcSoftwares + ' Clients (₹' + (calcSoftwares * 4000) + ')'"></span>
                            </div>
                            <input type="range" min="0" max="10" x-model.number="calcSoftwares" class="w-full h-2 bg-white/20 rounded-lg appearance-none cursor-pointer accent-[#D4A843]">
                            <div class="flex justify-between text-[10px] text-gray-400 mt-1"><span>0</span><span>Avg. ₹4,000/client</span><span>10</span></div>
                        </div>

                        <!-- 4. Company & Trademark -->
                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-semibold mb-1.5">
                                <span class="text-gray-200">🏢 Pvt Ltd &amp; Trademark Filing</span>
                                <span class="text-[#D4A843] font-bold" x-text="calcCompanies + ' Clients (₹' + (calcCompanies * 1800) + ')'"></span>
                            </div>
                            <input type="range" min="0" max="10" x-model.number="calcCompanies" class="w-full h-2 bg-white/20 rounded-lg appearance-none cursor-pointer accent-[#D4A843]">
                            <div class="flex justify-between text-[10px] text-gray-400 mt-1"><span>0</span><span>Avg. ₹1,800/client</span><span>10</span></div>
                        </div>

                    </div>

                    <!-- Earnings Summary Card -->
                    <div class="flex flex-col justify-center items-center p-6 rounded-2xl bg-white/10 border border-white/15 text-center">
                        <span class="text-xs uppercase font-extrabold tracking-wider text-gray-300">Aapki Sambhavit Masik Kamai</span>
                        <div class="text-4xl sm:text-5xl font-extrabold text-emerald-400 font-mono my-3" x-text="'₹' + Number(totalEarnings).toLocaleString('en-IN')">
                            ₹13,800
                        </div>
                        <p class="text-xs text-gray-300 leading-relaxed mb-5 max-w-xs">
                            Yeh aamdani aapki dukan ki regular income se alag hogi — 100% Extra Profit!
                        </p>

                        <a 
                            :href="'https://wa.me/{{ $waPhone }}?text=' + encodeURIComponent('Namaste Vivek Sir, maine Foundida Calculator dekha. Mai lagbhag mahine me ₹' + Number(totalEarnings).toLocaleString('en-IN') + ' ki leads de sakta hu. Kripya mujhe partner program me shamil karein!')"
                            target="_blank"
                            class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg transition-all"
                        >
                            <i class="fab fa-whatsapp text-lg"></i>
                            <span>Start Earning on WhatsApp</span>
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- ==========================================================================
         SECTION 4: WHO CAN JOIN? (CSC, CYBER CAFE, JAN SEVA KENDRA, ACCOUNTANTS)
    ========================================================================== -->
    <section class="py-10 sm:py-14 bg-slate-100 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-8 space-y-1">
                <span class="px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-wider bg-orange-100 text-amber-900 border border-amber-300">
                    Target Partners
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight font-serif">
                    कौन-कौन Foundida पार्टनर बन सकता है?
                </h2>
                <p class="text-xs sm:text-sm text-slate-600">
                    अगर आपके पास इनमें से कोई भी सेंटर है, तो आप आज ही शुरू कर सकते हैं:
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
                
                <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col items-center text-center space-y-2 hover:-translate-y-1 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-xl">
                        🖥️
                    </div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Cyber Cafe &amp; Kendra</h3>
                    <p class="text-[10px] text-slate-500">Website, Resume, Govt Forms</p>
                </div>

                <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col items-center text-center space-y-2 hover:-translate-y-1 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl">
                        🏢
                    </div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">CSC &amp; Jan Seva Kendra</h3>
                    <p class="text-[10px] text-slate-500">GST, Company Reg, Licenses</p>
                </div>

                <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col items-center text-center space-y-2 hover:-translate-y-1 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl">
                        🖨️
                    </div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Printing &amp; Flex Shop</h3>
                    <p class="text-[10px] text-slate-500">Logo Design, Branding, Web</p>
                </div>

                <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col items-center text-center space-y-2 hover:-translate-y-1 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl">
                        📊
                    </div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Accountants &amp; Tax CAs</h3>
                    <p class="text-[10px] text-slate-500">GST Billing, Trademark, ROC</p>
                </div>

                <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col items-center text-center space-y-2 hover:-translate-y-1 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-xl">
                        💻
                    </div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">College Freelancers</h3>
                    <p class="text-[10px] text-slate-500">Local Client Web Outsource</p>
                </div>

                <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col items-center text-center space-y-2 hover:-translate-y-1 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-xl">
                        📱
                    </div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Computer Dealers</h3>
                    <p class="text-[10px] text-slate-500">Billing Software Hardware Bundle</p>
                </div>

            </div>

        </div>
    </section>

    <!-- ==========================================================================
         SECTION 5: COMPLETE DIGITAL & LEGAL SERVICES DIRECTORY (265+ SERVICES)
    ========================================================================== -->
    <section class="py-12 sm:py-16 bg-white border-b border-slate-200" id="services-catalogue">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-12 space-y-2">
                <span class="px-3.5 py-1.5 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-300 shadow-xs">
                    ✦ 20 Categories &bull; 265+ Services Ready To Sell
                </span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight font-serif">
                    सम्पूर्ण सर्विस डायरेक्टरी — <span class="text-[#D4A843]">अपनी दुकान से सब कुछ बेचें!</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-2xl mx-auto">
                    साइबर कैफे, CSC केंद्र, कंप्यूटर दुकानों और एकाउंटेंट्स के लिए 265+ लीगल, टैक्स और फुल-स्टैक आईटी सर्विसेज। किसी भी सर्विस पर क्लिक करके सीधे WhatsApp पर क्लाइंट लीड भेजें और <strong>20% – 30% कमीशन</strong> पाएं:
                </p>
            </div>

            <!-- SEARCH AND FILTER CONTROLS -->
            <div class="mb-8 space-y-4">
                <!-- Search Input Bar -->
                <div class="relative max-w-2xl mx-auto">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-search"></i>
                    </div>
                    <input 
                        type="text" 
                        x-model="searchServiceQuery"
                        placeholder="सर्विस खोजें... (उदा. GST Billing, Website, Mobile App, School ERP, Pvt Ltd, Resume...)" 
                        class="w-full pl-10 pr-24 py-3 rounded-2xl bg-slate-50 border border-slate-300 text-slate-900 placeholder-slate-400 text-xs sm:text-sm focus:border-[#0B1F3A] focus:bg-white focus:outline-none shadow-xs transition-all"
                    >
                    <button 
                        type="button"
                        x-show="searchServiceQuery" 
                        @click="searchServiceQuery = ''"
                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-xs font-semibold text-slate-400 hover:text-slate-600"
                    >
                        Clear ✕
                    </button>
                </div>

                <!-- Horizontal Category Filter Pills -->
                <div class="flex items-center justify-start sm:justify-center gap-2 overflow-x-auto pb-2 scrollbar-none text-xs">
                    <button 
                        type="button"
                        @click="activeCatFilter = 'all'"
                        :class="activeCatFilter === 'all' ? 'bg-[#0B1F3A] text-white shadow-md' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'"
                        class="px-4 py-2 rounded-xl font-bold whitespace-nowrap transition-all text-xs"
                    >
                        All Services (265+)
                    </button>
                    @foreach($categories as $cat)
                    <button 
                        type="button"
                        @click="activeCatFilter = '{{ $cat->slug }}'"
                        :class="activeCatFilter === '{{ $cat->slug }}' ? 'bg-[#0B1F3A] text-white shadow-md' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'"
                        class="px-3.5 py-2 rounded-xl font-bold whitespace-nowrap transition-all text-xs flex items-center gap-1.5"
                    >
                        <span>{{ $cat->name }}</span>
                        <span class="text-[10px] opacity-75 font-mono">({{ $cat->services->count() }})</span>
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Dynamic Services Grid (Loops through All Categories and Services) -->
            <div class="space-y-10">
                @foreach($categories as $cat)
                <div 
                    x-show="activeCatFilter === 'all' || activeCatFilter === '{{ $cat->slug }}'"
                    class="space-y-4"
                >
                    <!-- Category Header -->
                    <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-3 h-3 rounded-full bg-[#D4A843]"></span>
                            <h3 class="text-lg sm:text-xl font-bold text-[#0B1F3A] font-serif">{{ $cat->name }}</h3>
                            <span class="text-xs font-bold text-slate-400">({{ $cat->services->count() }} Services)</span>
                        </div>
                        <a href="/services/{{ $cat->slug }}" class="text-xs font-bold text-[#D4A843] hover:text-[#b8892e] flex items-center gap-1">
                            <span>View Details</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                    <!-- Services Cards in Category -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @foreach($cat->services as $service)
                        <div 
                            x-show="matchesService('{{ str_replace("'", "\'", $service->name_en) }}', '{{ str_replace("'", "\'", $service->name_hi ?? '') }}', '{{ $cat->slug }}')"
                            class="rounded-2xl bg-slate-50 border border-slate-200/90 p-4 sm:p-5 flex flex-col justify-between hover:bg-white hover:border-[#D4A843]/60 hover:shadow-lg transition-all group"
                        >
                            <div class="space-y-2">
                                <div class="flex items-center justify-between pb-1.5 border-b border-slate-200/60">
                                    <span class="text-[9.5px] font-bold uppercase tracking-wider text-slate-500 font-mono">
                                        {{ Str::limit($cat->name, 22) }}
                                    </span>
                                    <span class="text-[9px] font-extrabold text-emerald-800 bg-emerald-100/80 px-2 py-0.5 rounded-full">
                                        20-30% Share
                                    </span>
                                </div>
                                <h4 class="text-sm font-bold text-slate-900 group-hover:text-[#0B1F3A] transition-colors leading-snug">
                                    {{ $service->name_en }}
                                </h4>
                                @if($service->name_hi)
                                    <p class="text-[11px] font-medium text-slate-500">{{ $service->name_hi }}</p>
                                @endif
                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                                    {{ $service->best_for_en ?: 'Complete professional setup and dedicated execution by Foundida experts.' }}
                                </p>
                            </div>

                            <div class="pt-3 mt-3 border-t border-slate-200/60 space-y-2">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-slate-500 font-semibold">Pricing:</span>
                                    <span class="text-[#D4A843] font-bold">Quote on Enquiry</span>
                                </div>
                                <a 
                                    href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode('Namaste Vivek Sir! Mere paas ek [' . $service->name_en . ' (' . $cat->name . ')] ka client hai. Kripya quotation aur client closing guide share karein.') }}" 
                                    target="_blank" 
                                    class="w-full py-2 px-3 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-xs flex items-center justify-center gap-1.5 shadow-xs transition-all"
                                >
                                    <i class="fab fa-whatsapp text-sm"></i>
                                    <span>Send Client on WhatsApp</span>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- ==========================================================================
         SECTION 6: FREE MARKETING BANNER & POSTER DOWNLOAD
    ========================================================================== -->
    <section class="py-12 sm:py-16 bg-gradient-to-r from-emerald-900 via-[#0B1F3A] to-[#0B1F3A] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <div class="lg:col-span-8 space-y-4 text-center lg:text-left">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                        Free Shop Marketing Material
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight font-serif">
                        अपनी दुकान के लिए <span class="text-[#D4A843]">Official Foundida Partner Poster</span> बिल्कुल फ्री पाएं!
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-300 leading-relaxed max-w-2xl">
                        हम आपके <strong>दुकान के नाम और मोबाइल नंबर</strong> के साथ कस्टमाइज्ड HD Flex/Poster (PDF) भेजेंगे। इसे प्रिंट करवाकर दुकान के बाहर लगाएं — कस्टमर खुद देखकर वेबसाइट और लीगल सर्विसेज के बारे में पूछेंगे!
                    </p>
                    <div class="pt-2 flex flex-wrap gap-4 justify-center lg:justify-start">
                        <a 
                            href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode('Namaste Vivek Sir! Mujhe meri dukan ke liye Free Foundida Partner Poster chahiye. Meri dukan ki details share kar raha hu.') }}" 
                            target="_blank"
                            class="px-6 py-3.5 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white font-extrabold text-xs sm:text-sm flex items-center gap-2 shadow-xl hover:-translate-y-0.5 transition-all"
                        >
                            <i class="fab fa-whatsapp text-lg"></i>
                            <span>Get Free Poster on WhatsApp</span>
                        </a>
                        <button 
                            type="button"
                            @click="leadModalOpen = true"
                            class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs sm:text-sm"
                        >
                            Quick Onboarding Form
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-4 flex justify-center">
                    <div class="w-64 p-4 rounded-2xl bg-white/10 border border-white/20 shadow-2xl backdrop-blur-md text-center">
                        <div class="w-full aspect-[3/4] bg-white rounded-xl shadow-inner p-3 flex flex-col justify-between text-slate-800 border border-gray-200">
                            <div class="border-b-2 border-emerald-600 pb-2">
                                <span class="text-[10px] font-extrabold text-emerald-700 uppercase tracking-widest block">Authorized Partner Centre</span>
                                <strong class="text-xs font-serif text-[#0B1F3A] block mt-0.5">[Aapki Dukan Ka Naam]</strong>
                            </div>
                            <div class="space-y-1 text-[9px] text-left text-slate-700 py-2">
                                <div>🌐 Website &amp; App Development</div>
                                <div>💻 Retail Billing &amp; POS Software</div>
                                <div>📑 GST Registration &amp; Return</div>
                                <div>🏢 Private Limited Company</div>
                                <div>®️ Trademark &amp; Brand Protection</div>
                                <div>📜 FSSAI &amp; Govt Licenses</div>
                            </div>
                            <div class="bg-[#0B1F3A] text-white p-1.5 rounded text-[8px] font-bold">
                                Call / WhatsApp: [Aapka Number]
                            </div>
                        </div>
                        <span class="text-[11px] text-gray-300 block mt-2 font-medium">Sample A4 / Flex Poster Design</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 7: FREQUENTLY ASKED QUESTIONS (FAQ)
    ========================================================================== -->
    <section class="py-10 sm:py-16 bg-slate-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-10 space-y-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-50 text-blue-800 border border-blue-200">
                    FAQs
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight font-serif">
                    अक्सर पूछे जाने वाले सवाल
                </h2>
            </div>

            <div class="space-y-3.5">
                
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <h3 class="font-bold text-sm text-slate-900 mb-1.5">क्या पार्टनर बनने के लिए कोई फीस या सिक्योरिटी डिपॉजिट देना होगा?</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        <strong>बिल्कुल नहीं!</strong> Foundida Partner Program 100% फ्री है। Zero Investment me aap shuru kar sakte hain. Hum na to koi joining fee lete hain aur na hi koi recurring charge.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <h3 class="font-bold text-sm text-slate-900 mb-1.5">मुझे कोडिंग या कानून की जानकारी नहीं है, मैं कैसे बेचूंगा?</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        आपको किसी भी टेक्निकल या लीगल नॉलेज की जरूरत नहीं है। ग्राहक से सिर्फ आवश्यकता पूछनी है और उनका नंबर हमें WhatsApp पर भेजना है। ग्राहक को समझाना, कोटेशन देना और काम पूरा डिलीवर करना Foundida की इन-हाउस एक्सपर्ट टीम का काम है।
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <h3 class="font-bold text-sm text-slate-900 mb-1.5">कमीशन का पैसा कब और कैसे मिलेगा?</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        जैसे ही ग्राहक प्रोजेक्ट का भुगतान करता है, आपका 20% से 30% कमीशन तुरंत उसी दिन आपके Google Pay, PhonePe, Paytm या सीधे बैंक अकाउंट (NEFT/IMPS) में ट्रांसफर कर दिया जाता है।
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <h3 class="font-bold text-sm text-slate-900 mb-1.5">अगर ग्राहक को बाद में सपोर्ट चाहिए हो तो कौन देगा?</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        क्लाइंट को वेबसाइट मेंटेनेंस, सॉफ्टवेयर ट्रेनिंग और लीगल सपोर्ट सीधे Foundida टीम प्रदान करती है। आपको किसी सपोर्ट की चिंता नहीं करनी है।
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- ==========================================================================
         LEAD SUBMISSION MODAL (INSTANT WHATSAPP ONBOARDING)
    ========================================================================== -->
    <div 
        x-show="leadModalOpen" 
        class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
        x-cloak
    >
        <div 
            class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-gray-200 relative text-left"
            @click.away="leadModalOpen = false"
        >
            <button 
                type="button" 
                @click="leadModalOpen = false" 
                class="absolute top-5 right-5 text-gray-400 hover:text-gray-600 text-xl font-bold"
            >
                &times;
            </button>

            <div class="mb-5">
                <span class="text-[10px] uppercase font-extrabold tracking-wider text-emerald-600 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">Instant Partner Registration</span>
                <h3 class="text-xl font-extrabold text-[#0B1F3A] font-serif mt-1">Foundida Partner Onboarding</h3>
                <p class="text-xs text-gray-500">Apni details bharein, submit karte hi WhatsApp par confirmation khul jayega:</p>
            </div>

            <form @submit.prevent="sendLeadWhatsApp()" class="space-y-3.5">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Aapka Naam (Full Name) *</label>
                    <input type="text" x-model="partnerName" required placeholder="e.g. Rahul Sharma" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-300 focus:border-[#0B1F3A] focus:ring-1 focus:ring-[#0B1F3A] outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Dukan / Centre Ka Naam</label>
                        <input type="text" x-model="shopName" placeholder="e.g. Sharma Cyber Cafe / CSC" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-300 focus:border-[#0B1F3A] focus:ring-1 focus:ring-[#0B1F3A] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">City / Shahar</label>
                        <input type="text" x-model="partnerCity" placeholder="e.g. Varanasi, UP" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-300 focus:border-[#0B1F3A] focus:ring-1 focus:ring-[#0B1F3A] outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Aapka WhatsApp Number *</label>
                    <input type="tel" x-model="partnerPhone" required placeholder="10-digit mobile number" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-300 focus:border-[#0B1F3A] focus:ring-1 focus:ring-[#0B1F3A] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kya Service Provide Karna Chahte Hain?</label>
                    <select x-model="serviceInterest" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-300 focus:border-[#0B1F3A] focus:ring-1 focus:ring-[#0B1F3A] outline-none bg-white">
                        <option value="All Legal &amp; IT Services">All 265+ Legal &amp; IT Services (Full Digital Hub)</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }} ({{ $cat->services->count() }} Services)</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Specific Client Requirement (Optional)</label>
                    <input type="text" x-model="specificService" placeholder="e.g. Kirana GST Billing, School Website, Pvt Ltd, Trademark..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-300 focus:border-[#0B1F3A] focus:ring-1 focus:ring-[#0B1F3A] outline-none">
                </div>

                <div class="pt-2">
                    <button 
                        type="submit" 
                        class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg transition-all"
                    >
                        <i class="fab fa-whatsapp text-lg"></i>
                        <span>Confirm Onboarding via WhatsApp</span>
                    </button>
                    <span class="text-[10px] text-gray-400 block text-center mt-2">Vivek Sir direct aapse WhatsApp par connect karenge.</span>
                </div>
            </form>
        </div>
    </div>

    <!-- ==========================================================================
         MOBILE BOTTOM STICKY FLOATING CTA BAR (WHATSAPP + CALL)
    ========================================================================== -->
    <div class="fixed bottom-0 left-0 right-0 z-[190] lg:hidden bg-white/95 backdrop-blur-md border-t border-slate-200 px-3 py-2.5 shadow-2xl flex items-center gap-2.5">
        <a 
            href="tel:{{ $callPhone }}" 
            class="flex-1 py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs flex items-center justify-center gap-1.5 border border-slate-300"
        >
            <i class="fas fa-phone-alt text-[#D4A843]"></i>
            <span>Call Vivek</span>
        </a>
        <a 
            href="{{ $defaultWaUrl }}" 
            target="_blank" 
            class="flex-[2] py-2.5 px-3 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white font-extrabold text-xs flex items-center justify-center gap-1.5 shadow-md"
        >
            <i class="fab fa-whatsapp text-base"></i>
            <span>Join Partner on WhatsApp</span>
        </a>
    </div>

</div>
@endsection
