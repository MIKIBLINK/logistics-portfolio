@extends('layouts.app')

@section('content')
<section class="bg-slate-900 text-white py-16 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-4">Active Telematics & Security</h1>
        <p class="text-slate-400 max-w-2xl mx-auto text-sm md:text-base">
            Real-time tracking, speed governance, and complete fleet telemetry controls across all transit corridors.
        </p>
    </div>
</section>

<section class="bg-gradient-to-br from-slate-900 via-slate-800 to-brandBlue py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">

        <div class="relative overflow-hidden rounded-2xl border border-white/20 bg-white/10 p-6 shadow-xl backdrop-blur-md">

            <div class="absolute -right-10 -top-10 -z-10 h-32 w-32 rounded-full bg-brandBlue/30 blur-2xl"></div>

            <div class="mb-6 flex items-center justify-between border-b border-white/10 pb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-safetyYellow">Active Telematics</span>
                    <h4 class="text-lg font-black tracking-tight text-white">Sor Yim Command Center</h4>
                </div>
                <div class="flex h-3 w-3 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between rounded-xl bg-black/20 p-3 backdrop-blur-sm">
                    <span class="text-xs font-medium text-slate-200">Velocity Threshold</span>
                    <span class="rounded bg-brandCrimson/20 px-2.5 py-1 text-xs font-mono font-bold text-brandCrimson border border-brandCrimson/30">
                        Max 60 km/hr
                    </span>
                </div>

                <div class="flex items-center justify-between rounded-xl bg-black/20 p-3 backdrop-blur-sm">
                    <span class="text-xs font-medium text-slate-200">Engine Idling Rule</span>
                    <span class="rounded bg-white/10 px-2.5 py-1 text-xs font-mono font-bold text-white">
                        5-Min Alert Trigger
                    </span>
                </div>

                <div class="flex items-center justify-between rounded-xl bg-black/20 p-3 backdrop-blur-sm">
                    <span class="text-xs font-medium text-slate-200">Active Corridors</span>
                    <span class="text-xs font-semibold text-safetyYellow">
                        Enforced Geofencing
                    </span>
                </div>
            </div>
        </div>
        </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="bg-slate-100 p-8 rounded-xl border border-slate-200 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <h4 class="text-lg font-bold text-slate-900 mb-3">Central Repair Hub (Prey Sor Base)</h4>
            <p class="text-sm text-slate-600 leading-relaxed">Operating directly out of Prey Sor, Phnom Penh, coordinating rigorous monthly preventive maintenance protocols on all active vehicles.</p>
        </div>
        <div>
            <h4 class="text-lg font-bold text-slate-900 mb-3">Provincial Standby Network</h4>
            <p class="text-sm text-slate-600 leading-relaxed">Active mobile service vehicles and professional technicians stationed to handle emergency route maintenance across all 25 provinces instantly.</p>
        </div>
    </div>
</section>
@endsection
