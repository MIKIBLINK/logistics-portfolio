@extends('layouts.app')

@section('content')
<!-- Header Canvas -->
<section class="bg-slate-900 text-white py-16 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-4">Multi-Modal Logistical Operations</h1>
        <p class="text-slate-400 max-w-2xl mx-auto text-sm md:text-base">
            Seamlessly integrating domestic heavy haulage infrastructure with licensed customs brokerage authority across Cambodian transit corridors.
        </p>
    </div>
</section>

<!-- Section A: Sor Yim Domestic Fleet & Land Freight -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="mb-8">
        <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 border-l-4 border-brandBlue pl-3">
            Domestic Fleet & Land Freight Management
        </h2>
        <p class="text-sm text-slate-500 mt-1">Sor Yim Transportation Asset Classifications</p>
    </div>

    <!-- UI Tabs Navigation -->
    <div class="flex border-b border-slate-200 mb-8 overflow-x-auto whitespace-nowrap">
        <button data-tab-target="curtains" class="tab-btn py-3 px-6 font-semibold border-b-2 border-brandBlue text-brandBlue transition">
            Windows Curtains Trailers
        </button>
        <button data-tab-target="flatbed" class="tab-btn py-3 px-6 font-semibold border-b-2 border-transparent text-slate-500 hover:text-brandBlue transition">
            Flatbed Trailers
        </button>
        <button data-tab-target="openwing" class="tab-btn py-3 px-6 font-semibold border-b-2 border-transparent text-slate-500 hover:text-brandBlue transition">
            Open-Wing Lorries
        </button>
    </div>

    <!-- UI Tab Panels Container -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <!-- Curtains Panel -->
        <div id="curtains" data-tab-panel class="space-y-4">
            <h3 class="text-xl font-bold text-slate-900">Windows Curtains Trailers</h3>
            <p class="text-slate-600 text-sm leading-relaxed">
                Enclosed weather-shield transport configurations designed for highly efficient side-loading cargo allocation. This structure guarantees complete insulation protection across long-distance regional pathways.
            </p>
        </div>

        <!-- Flatbed Panel -->
        <div id="flatbed" data-tab-panel class="space-y-4 hidden">
            <h3 class="text-xl font-bold text-slate-900">Flatbed Trailers</h3>
            <p class="text-slate-600 text-sm leading-relaxed">
                Heavy structural chassis configurations optimized for standard international multi-ton container transport and raw industrial logistics. Specially designed for high-tonnage reliability.
            </p>
        </div>

        <!-- Open-Wing Panel -->
        <div id="openwing" data-tab-panel class="space-y-4 hidden">
            <h3 class="text-xl font-bold text-slate-900">Open-Wing Lorries</h3>
            <p class="text-slate-600 text-sm leading-relaxed">
                Advanced automated lift-wing transport mechanisms allowing fast overhead access for high-volume urban cargo storage and quick distribution.
            </p>
        </div>
    </div>
</section>

<!-- Section B: Harmony Licensed Customs Brokerage -->
<section class="bg-slate-50 border-t border-b border-slate-200 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 border-l-4 border-brandCrimson pl-3">
                Licensed Customs Brokerage & Tariff Management
            </h2>
            <p class="text-sm text-slate-500 mt-1">Harmony Logistics Strategic Compliance Capabilities</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100 flex gap-4">
                <div class="text-brandCrimson text-xl font-black">✓</div>
                <p class="text-sm text-slate-600">Execution of professional customs clearance operations across all major maritime ports, inland container depots, and regional land borders with complete institutional compliance.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100 flex gap-4">
                <div class="text-brandCrimson text-xl font-black">✓</div>
                <p class="text-sm text-slate-600">Expert verification of complex Harmonized System Tariff Codes (HS Codes), dynamic tax calculation, and evaluation of customs duties.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100 flex gap-4">
                <div class="text-brandCrimson text-xl font-black">✓</div>
                <p class="text-sm text-slate-600">Processing of tax-exemption applications via verified Certificates of Origin (CO) and full structuring of ministry permits.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100 flex gap-4">
                <div class="text-brandCrimson text-xl font-black">✓</div>
                <p class="text-sm text-slate-600">Direct mediation of physical border cargo inspections and structured customs agency meetings.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section C: Cross-Border Logistics Gateways -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="mb-12 text-center">
        <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900">Freight Corridors & Entry Vectors</h2>
        <p class="text-sm text-slate-500 mt-1">Active distribution networks spanning international checkpoints</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Maritime -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="text-xs uppercase tracking-wider text-brandBlue font-bold mb-2">Sea Clearance</div>
            <h4 class="text-lg font-bold text-slate-900 mb-3">Sihanoukville Port to Phnom Penh Hub</h4>
            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                Full Container Load (FCL) and Less-than-Container Load (LCL) processing. Specialized handlers for CDC shipments, Best Trader programs, and global feeder vessel shipping channels.
            </p>
        </div>

        <!-- Air -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="text-xs uppercase tracking-wider text-brandBlue font-bold mb-2">Air Cargo</div>
            <h4 class="text-lg font-bold text-slate-900 mb-3">Phnom Penh Cargo Terminals</h4>
            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                Express and time-sensitive solutions, CDC exemption handling, Best Trader clearances, and specialized Ex-Works, FOB, and CIP processing.
            </p>
        </div>

        <!-- Land Gates -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="text-xs uppercase tracking-wider text-brandCrimson font-bold mb-2">Cross-Border Land</div>
            <h4 class="text-lg font-bold text-slate-900 mb-3">Door-to-Door Gateways</h4>
            <ul class="text-xs text-slate-600 space-y-2">
                <li><strong>Vietnam:</strong> Bavet-Moc Bai | Prey Vor-Binh Hiep.</li>
                <li><strong>Thailand:</strong> Poipet-Aranyaprathet | Cham Yeam-Hat Lek.</li>
                <li><strong>Laos:</strong> Trapeang Kreal-Nongnok Kheane.</li>
            </ul>
        </div>
    </div>
</section>
@endsection
