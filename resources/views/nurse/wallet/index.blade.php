<x-nurse-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8">
                <div
                    class="inline-flex items-center justify-center p-3 mb-3 rounded-xl bg-emerald-500/20 text-emerald-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-white">My Earnings Wallet</h1>
                <p class="text-slate-400 text-sm">Your earnings from CareConnect AI care assignments</p>
            </div>

            <!-- Balance Card -->
            <div
                class="relative mb-8 rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-700 to-pink-700 p-8 shadow-2xl">
                <div class="absolute inset-0 opacity-30"
                    style="background-image: radial-gradient(circle at 20% 50%, white 0%, transparent 60%), radial-gradient(circle at 80% 20%, white 0%, transparent 50%);">
                </div>
                <div class="relative z-10">
                    <div class="text-indigo-200 text-xs font-bold uppercase tracking-widest mb-2">Available Balance
                    </div>
                    <div class="text-5xl font-extrabold text-white mb-1">{{ $wallet->formatted_balance }}</div>
                    <div class="text-indigo-200 text-sm">90% of total patient payments (10% platform fee)</div>
                    <div class="mt-6 flex items-center gap-2">
                        <div
                            class="px-3 py-1 bg-white/20 rounded-full text-white text-xs font-semibold backdrop-blur-sm">
                            {{ $transactions->total() }} transaction(s)
                        </div>
                        <div
                            class="px-3 py-1 bg-white/20 rounded-full text-white text-xs font-semibold backdrop-blur-sm">
                            🔒 Sandbox Mode
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction History -->
            <div class="bg-slate-800/60 backdrop-blur-md border border-slate-700/50 rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-700/50 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <h2 class="text-white font-bold">Transaction History</h2>
                    </div>
                    <span class="text-slate-500 text-xs">{{ $transactions->total() }} total</span>
                </div>

                @if($transactions->isEmpty())
                    <div class="py-16 text-center">
                        <svg class="w-12 h-12 text-slate-700 mx-auto mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-slate-500">No transactions yet</p>
                        <p class="text-slate-600 text-sm mt-1">Earnings will appear here when patients complete payment</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-700/50">
                        @foreach($transactions as $tx)
                            <div class="px-6 py-4 flex items-center justify-between hover:bg-slate-700/20 transition group">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 rounded-xl flex items-center justify-center
                                                {{ $tx->type === 'credit' ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                                        @if($tx->type === 'credit')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v16m0-16l-4 4m4-4l4 4" />
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 20V4m0 16l-4-4m4 4l4-4" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-white font-semibold text-sm">{{ $tx->description }}</div>
                                        <div class="text-slate-500 text-xs">
                                            {{ $tx->created_at->format('M d, Y h:i A') }}
                                            @if($tx->payment)
                                                · {{ $tx->payment->invoice_number }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div
                                        class="font-extrabold text-lg {{ $tx->type === 'credit' ? 'text-green-400' : 'text-red-400' }}">
                                        {{ $tx->type === 'credit' ? '+' : '-' }}{{ $tx->formatted_amount }}
                                    </div>
                                    <div
                                        class="text-xs capitalize px-2 py-0.5 rounded-full border {{ $tx->type === 'credit' ? 'bg-green-500/10 text-green-400 border-green-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20' }}">
                                        {{ $tx->type }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($transactions->hasPages())
                        <div class="px-6 py-4 border-t border-slate-700/50">
                            {{ $transactions->links() }}
                        </div>
                    @endif
                @endif
            </div>

            <!-- Info Box -->
            <div
                class="mt-6 bg-indigo-500/5 border border-indigo-500/10 rounded-xl p-4 flex gap-3 text-sm text-slate-400">
                <svg class="w-5 h-5 text-indigo-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                        clip-rule="evenodd" />
                </svg>
                <span>Earnings are credited at <strong class="text-white">90%</strong> of the patient payment. The
                    remaining 10% is CareConnect AI's platform fee. Withdrawals to your bank account will be available
                    in the production version.</span>
            </div>

        </div>
    </div>
</x-nurse-layout>