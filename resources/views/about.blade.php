@extends('layouts.app')

@block('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-16">
        <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Corporate Structural Frameworks</h2>
        <p class="mt-4 max-w-2xl mx-auto text-slate-500">Verifiable corporate profiles and legal governance blueprints.</p>
    </div>

    <!-- Company Profiles Overview Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-20">
        <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-2xl font-bold text-slate-900 mb-4 border-l-4 border-brandBlue pl-3">Sor Yim Transportation</h3>
            <p class="text-slate-600 text-sm leading-relaxed">
                Established in May 2014 by Chief Executive Officer Mr. Sophearith SOR. The company has scaled into a leading domestic heavy haulage enterprise in Cambodia, reinforcing local supply lines with robust fleet resources and comprehensive breakdown networks.
            </p>
        </div>
        <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-2xl font-bold text-slate-900 mb-4 border-l-4 border-brandCrimson pl-3">Harmony Logistics</h3>
            <p class="text-slate-600 text-sm leading-relaxed">
                Functions as a legally integrated private limited company specializing in end-to-end maritime, land, and aviation logistics management. Acting as an expert corporate guide and licensed specialist, the firm reduces supply chain bottlenecks while driving maximum financial savings and transparent tariff executions.
            </p>
        </div>
    </div>

    <!-- Legal Credentials and Matrix Module -->
    <div class="bg-slate-900 text-white p-8 rounded-xl shadow-lg">
        <h3 class="text-xl font-bold text-white mb-6 tracking-wide uppercase text-center">Verifiable Government Credentials Matrix</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="text-xs uppercase bg-slate-800 text-slate-400">
                    <tr>
                        <th class="p-4 rounded-l">Pillar Authority</th>
                        <th class="p-4">Official Verification Identifiers</th>
                        <th class="p-4 rounded-r">Context / Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <tr>
                        <td class="p-4 font-semibold text-white">Ministry of Commerce Registration</td>
                        <td class="p-4">License: <span class="text-safetyYellow font-mono">MOC-00027123</span> (ID: 1000278761)</td>
                        <td class="p-4">Incorporated 01 June 2023 as Private Limited</td>
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-white">General Department of Taxation Record</td>
                        <td class="p-4">Tax Identification Number: <span class="text-safetyYellow font-mono">GDT ID: K010-902302667</span></td>
                        <td class="p-4">Formally Designated Medium Taxpayer</td>
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-white">Customs Brokerage Authority</td>
                        <td class="p-4">Accredited CB Card ID: <span class="text-safetyYellow font-mono">#962</span></td>
                        <td class="p-4">Issued to managing specialist Mr. Oun Sophun</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
@endblock
