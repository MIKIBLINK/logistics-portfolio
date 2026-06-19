@extends('layouts.app')

@section('content')
<!-- Header Canvas -->
<section class="bg-gradient-to-r from-brandBlue to-slate-900 text-white py-16 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-4">Commercial Contract Networks</h1>
        <p class="text-slate-300 max-w-2xl mx-auto text-sm md:text-base">
            Powering enterprise supply lines for long-term commercial contract partners and international global shipping brokerages.
        </p>
    </div>
</section>

<!-- Section A: Automated Marquee Scrolling Strip -->
<section class="bg-white py-10 border-b border-slate-200 overflow-hidden relative">
    <div class="max-w-7xl mx-auto px-4 mb-4">
        <span class="text-xs font-bold tracking-widest text-brandCrimson uppercase">Enterprise Network Trackers</span>
    </div>

    <!-- Seamless Marquee Track -->
    <div class="flex space-x-12 animate-marquee whitespace-nowrap min-w-full items-center">
        <span class="text-xl font-black tracking-tight text-slate-300 uppercase">MAERSK LOGISTICS</span>
        <span class="text-xl font-black tracking-tight text-slate-300 uppercase">CHIP MONG INDUSTRIES</span>
        <span class="text-xl font-black tracking-tight text-slate-300 uppercase">CAMBREW LTD</span>
        <span class="text-xl font-black tracking-tight text-slate-300 uppercase">CARLSBERG</span>
        <span class="text-xl font-black tracking-tight text-slate-300 uppercase">PANDORA LOGISTICS</span>
        <span class="text-xl font-black tracking-tight text-slate-300 uppercase">SCG INTERNATIONAL</span>
        <span class="text-xl font-black tracking-tight text-slate-300 uppercase">SITC</span>
        <span class="text-xl font-black tracking-tight text-slate-300 uppercase">VATTANAC BREWERY</span>
    </div>
</section>

<!-- Section B: Structured Supply Chain Industry Matrix -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Pillar 1: Beverage & FMCG Sector -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 bg-blue-50 text-brandBlue flex items-center justify-center rounded-lg font-bold mb-4 text-lg">01</div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Beverage & FMCG Logistics</h3>
                <p class="text-xs text-slate-500 mb-4 leading-relaxed">High-volume fast-moving consumer goods supply chain handling.</p>

                <ul class="space-y-2 border-t border-slate-100 pt-4">
                    <li class="text-sm text-slate-700 font-medium">Cambrew Ltd.</li>
                    <li class="text-sm text-slate-700 font-medium">Carlsberg</li>
                    <li class="text-sm text-slate-700 font-medium">Vattanac Brewery</li>
                    <li class="text-sm text-slate-700 font-medium">Inter-Mattrid Beverage (Cambodia)</li>
                    <li class="text-sm text-slate-700 font-medium">Hanuman Beverages</li>
                    <li class="text-sm text-slate-700 font-medium">Khmer Food Group</li>
                </ul>
            </div>
        </div>

        <!-- Pillar 2: Heavy Industry & Cement -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 bg-red-50 text-brandCrimson flex items-center justify-center rounded-lg font-bold mb-4 text-lg">02</div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Heavy Industry & Commodities</h3>
                <p class="text-xs text-slate-500 mb-4 leading-relaxed">Heavy structural construction elements and bulk materials distribution.</p>

                <ul class="space-y-2 border-t border-slate-100 pt-4">
                    <li class="text-sm text-slate-700 font-medium">Chip Mong Industries</li>
                    <li class="text-sm text-slate-700 font-medium">Chip Mong Insee</li>
                    <li class="text-sm text-slate-700 font-medium">SCG International</li>
                    <li class="text-sm text-slate-700 font-medium">SCG Logistics</li>
                    <li class="text-sm text-slate-700 font-medium">SCG-Boothavorn</li>
                    <li class="text-sm text-slate-700 font-medium">K Cement</li>
                </ul>
            </div>
        </div>

        <!-- Pillar 3: Global Shipping Networks -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 bg-slate-100 text-slate-900 flex items-center justify-center rounded-lg font-bold mb-4 text-lg">03</div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Shipping & Freight Brokers</h3>
                <p class="text-xs text-slate-500 mb-4 leading-relaxed">Integrated multi-modal ocean, air, and forward planning logistics broker networks.</p>

                <div class="h-48 overflow-y-auto pr-2 space-y-2 border-t border-slate-100 pt-4 custom-scrollbar">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Registered Carrier Networks</p>
                    <div class="text-sm text-slate-700 font-medium">MAERSK Logistics</div>
                    <div class="text-sm text-slate-700 font-medium">Pandora Logistics</div>
                    <div class="text-sm text-slate-700 font-medium">Dolphin Logistics</div>
                    <div class="text-sm text-slate-700 font-medium">Trandex Transportation</div>
                    <div class="text-sm text-slate-700 font-medium">SITC</div>
                    <div class="text-sm text-slate-700 font-medium">Regional Container Lines (RCL)</div>
                    <div class="text-sm text-slate-700 font-medium">AEC Gas (Thailand) Co., Ltd.</div>
                    <div class="text-sm text-slate-700 font-medium">SICGIL CO2</div>
                    <div class="text-sm text-slate-700 font-medium">Hi-Tech | Polaris</div>
                    <div class="text-sm text-slate-700 font-medium">Shinta Mani Angkor</div>
                    <div class="text-sm text-slate-700 font-medium">Ly Utny Import & Export Co., Ltd.</div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
