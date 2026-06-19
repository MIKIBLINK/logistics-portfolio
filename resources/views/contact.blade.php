@extends('layouts.app')

@block('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-extrabold text-slate-900">HQ Coordinates & Infrastructure Locations</h2>
    </div>

    <!-- Directory Layout Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">
        <!-- Sor Yim Base -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-xl font-bold text-brandBlue mb-4">Sor Yim Transportation HQ</h3>
            <p class="text-sm text-slate-600 mb-2"><strong>Address:</strong> #19-21-23, St 1, Broka, Preysor, Dangkor, Phnom Penh, Cambodia.</p>
            <p class="text-sm text-slate-600 mb-2"><strong>Inbox:</strong> yongkong9@gmail.com</p>
            <p class="text-sm text-slate-600 mb-2"><strong>Operations Liaison:</strong> Mr. Soun Do (Fleet Allocation)</p>
            <p class="text-sm text-slate-600 font-mono"><strong>Terminal:</strong> (855) 927 318 31</p>
        </div>

        <!-- Harmony Corporate Office -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-xl font-bold text-brandCrimson mb-4">Harmony Logistics Corporate Office</h3>
            <p class="text-sm text-slate-600 mb-2"><strong>Address:</strong> #13, Street 964, Trapeang Pou Village, Sangkat Choam Chao 3, Pou Senchey, Phnom Penh (Postal: 120911).</p>
            <p class="text-sm text-slate-600 mb-2"><strong>Management Inbox:</strong> sophunoun.harmony@outlook.com</p>
            <p class="text-sm text-slate-600 font-mono"><strong>Hotline / Telegram:</strong> +855 70 333 007</p>
        </div>
    </div>

    <!-- Dynamic Mapping Vectors -->
    <div class="bg-slate-900 p-6 rounded-xl shadow-inner">
        <h3 class="text-sm font-bold text-white mb-4 tracking-wider uppercase">Facility Node Direct Tooltips</h3>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 bg-slate-800 rounded border border-slate-700 text-xs">
                <span class="block text-brandBlue font-bold uppercase mb-1">Node 1: Phnom Penh</span>
                <span class="text-slate-400">Central Garage Base (Prey Sor Base).</span>
            </div>
            <div class="p-4 bg-slate-800 rounded border border-slate-700 text-xs">
                <span class="block text-brandBlue font-bold uppercase mb-1">Node 2: Kampong Speu</span>
                <span class="text-slate-400">Corporate Petrol & Staging Hub (Route St. 51).</span>
            </div>
            <div class="p-4 bg-slate-800 rounded border border-slate-700 text-xs">
                <span class="block text-brandBlue font-bold uppercase mb-1">Node 3: Poipet Gateway A</span>
                <span class="text-slate-400">Transit Parking & Commercial Warehouse.</span>
            </div>
            <div class="p-4 bg-slate-800 rounded border border-slate-700 text-xs">
                <span class="block text-brandBlue font-bold uppercase mb-1">Node 4: Poipet Gateway B</span>
                <span class="text-slate-400">Border Fleet Depot with Dry Port Planning.</span>
            </div>
        </div>
    </div>
</section>
@endblock
