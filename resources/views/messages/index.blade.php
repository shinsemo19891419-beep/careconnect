@php
    $layout = auth()->user()->isPatient() ? 'patient-layout' : 'nurse-layout';
@endphp

<x-dynamic-component :component="$layout">
    <div class="min-h-screen bg-fixed bg-cover py-8 px-4 relative"
        style="background-image: url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1600&h=900&fit=crop');">

        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>

        <div class="max-w-6xl mx-auto relative z-10">
            <!-- Header -->
            <div class="mb-8 flex items-end justify-between">
                <div>
                    <h1
                        class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-purple-400 mb-2 drop-shadow-sm">
                        Messages
                    </h1>
                    <p class="text-slate-300 font-medium text-lg">Your conversations</p>
                </div>
                <div class="hidden sm:block">
                    <span
                        class="px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/10 text-slate-300 text-sm">
                        {{ $conversations->count() }} Conversation{{ $conversations->count() !== 1 ? 's' : '' }}
                    </span>
                </div>
            </div>

            <!-- Conversations List -->
            <div
                class="bg-white/5 backdrop-blur-xl rounded-3xl border border-white/10 shadow-2xl overflow-hidden transition-all duration-300 hover:shadow-primary-500/10 hover:border-white/20">
                @if($conversations->count() > 0)
                    <div class="divide-y divide-white/10">
                        @foreach($conversations as $conversation)
                            @php
                                $otherUser = $conversation->otherUser;
                                $latestMessage = $conversation->latestMessage;
                                $unreadCount = $conversation->unreadCount;
                                $isActive = $unreadCount > 0;
                            @endphp

                            <a href="{{ route('messages.show', $otherUser->id) }}"
                                class="block hover:bg-white/5 transition-all duration-300 p-6 group relative overflow-hidden">

                                <!-- Hover Gradient Effect -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-primary-600/0 via-primary-600/5 to-primary-600/0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000">
                                </div>

                                <div class="flex items-center gap-5 relative z-10">
                                    <!-- Avatar -->
                                    <div class="relative flex-shrink-0">
                                        <div
                                            class="w-16 h-16 rounded-full bg-gradient-to-br from-slate-700 to-slate-800 p-0.5 shadow-lg group-hover:scale-105 transition-transform duration-300 ring-2 ring-white/10 group-hover:ring-primary-500/50">
                                            <div
                                                class="w-full h-full rounded-full bg-slate-800 flex items-center justify-center overflow-hidden">
                                                @if(empty($otherUser->profile_photo_url) || str_contains($otherUser->profile_photo_url, 'ui-avatars'))
                                                    <div
                                                        class="w-full h-full bg-gradient-to-br from-primary-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl">
                                                        {{ strtoupper(substr($otherUser->name, 0, 2)) }}
                                                    </div>
                                                @else
                                                    <img src="{{ $otherUser->profile_photo_url }}"
                                                        class="w-full h-full object-cover">
                                                @endif
                                            </div>
                                        </div>
                                        @if($unreadCount > 0)
                                            <div
                                                class="absolute -top-1 -right-1 w-6 h-6 bg-red-500 rounded-full flex items-center justify-center text-white text-xs font-bold border-2 border-slate-900 shadow-md animate-bounce">
                                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Message Info -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-1">
                                            <h3
                                                class="text-white font-bold text-lg truncate group-hover:text-primary-400 transition-colors">
                                                {{ $otherUser->name }}
                                            </h3>
                                            @if($latestMessage)
                                                <span
                                                    class="text-slate-400 text-xs font-medium flex-shrink-0 ml-2 bg-slate-800/50 px-2 py-1 rounded-full border border-white/5">
                                                    {{ $latestMessage->created_at->diffForHumans(null, true, true) }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="flex items-center gap-2 mb-2">
                                            <span
                                                class="text-[10px] uppercase tracking-wider font-bold px-2 py-0.5 rounded-full border {{ $otherUser->role === 'nurse' ? 'bg-blue-500/10 text-blue-300 border-blue-500/20' : 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20' }}">
                                                {{ $otherUser->role }}
                                            </span>
                                            <x-active-status :user="$otherUser" :showText="false" size="small" />
                                        </div>

                                        @if($latestMessage)
                                            <p
                                                class="text-sm truncate pr-4 {{ $isActive ? 'text-slate-100 font-semibold' : 'text-slate-400 font-normal group-hover:text-slate-300' }} transition-colors">
                                                @if($latestMessage->sender_id === auth()->id())
                                                    <span class="text-primary-400 font-medium">You:</span>
                                                @endif
                                                {{ Str::limit($latestMessage->message, 80) }}
                                            </p>
                                        @else
                                            <p class="text-slate-500 text-sm italic">No messages yet</p>
                                        @endif
                                    </div>

                                    <!-- Arrow Icon -->
                                    <div
                                        class="flex-shrink-0 text-slate-600 group-hover:text-primary-400 transition-all duration-300 transform group-hover:translate-x-1">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-24 px-6 relative overflow-hidden">
                        <div
                            class="absolute inset-0 bg-gradient-to-b from-transparent via-white/5 to-transparent opacity-30">
                        </div>
                        <div
                            class="w-24 h-24 mx-auto mb-6 rounded-full bg-white/5 border border-white/10 flex items-center justify-center relative z-10 shadow-2xl">
                            <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2 relative z-10">No conversations yet</h3>
                        <p class="text-slate-400 mb-8 max-w-md mx-auto relative z-10">Connect with others to start chatting.
                            Visit profiles to initiate a conversation.</p>
                        <a href="{{ auth()->user()->isPatient() ? route('patient.dashboard') : route('nurse.dashboard') }}"
                            class="relative z-10 inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-500 hover:to-primary-400 text-white rounded-xl transition-all duration-300 shadow-lg shadow-primary-500/30 transform hover:-translate-y-0.5 hover:shadow-primary-500/50">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Back to Dashboard
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-dynamic-component>