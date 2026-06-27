@extends('layouts.dashboard')
@section('title', 'Pesan')

@section('content')

<!-- CHAT COMPONENT -->
<div class="flex-1 flex flex-col h-[calc(100vh-64px)] overflow-hidden w-full relative bg-slate-50" x-data="chatApp()">
    
    <!-- HEADER TABS -->
    <div class="bg-white px-4 sm:px-6 flex shrink-0 z-10 shadow-sm relative">
        @if(Auth::user() && Auth::user()->role === 'kurir')
            <button @click="activeTab = 'customer'; selectedChat = null" :class="activeTab === 'customer' ? 'border-teal-500 text-teal-600' : 'border-transparent text-slate-400 hover:text-slate-600'" class="flex-1 py-4 text-sm font-extrabold border-b-2 transition-colors flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                Pelanggan
            </button>
            <button @click="activeTab = 'mitra'; selectedChat = null" :class="activeTab === 'mitra' ? 'border-teal-500 text-teal-600' : 'border-transparent text-slate-400 hover:text-slate-600'" class="flex-1 py-4 text-sm font-extrabold border-b-2 transition-colors flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                Mitra Laundry
            </button>
        @elseif(Auth::user() && Auth::user()->role === 'mitra')
            <button @click="activeTab = 'customer'; selectedChat = null" :class="activeTab === 'customer' ? 'border-teal-500 text-teal-600' : 'border-transparent text-slate-400 hover:text-slate-600'" class="flex-1 py-4 text-sm font-extrabold border-b-2 transition-colors flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                Pelanggan
            </button>
            <button @click="activeTab = 'kurir'; selectedChat = null" :class="activeTab === 'kurir' ? 'border-teal-500 text-teal-600' : 'border-transparent text-slate-400 hover:text-slate-600'" class="flex-1 py-4 text-sm font-extrabold border-b-2 transition-colors flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                Kurir
            </button>
        @else
            <button @click="activeTab = 'kurir'; selectedChat = null" :class="activeTab === 'kurir' ? 'border-teal-500 text-teal-600' : 'border-transparent text-slate-400 hover:text-slate-600'" class="flex-1 py-4 text-sm font-extrabold border-b-2 transition-colors flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                Kurir
            </button>
            <button @click="activeTab = 'mitra'; selectedChat = null" :class="activeTab === 'mitra' ? 'border-teal-500 text-teal-600' : 'border-transparent text-slate-400 hover:text-slate-600'" class="flex-1 py-4 text-sm font-extrabold border-b-2 transition-colors flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                Mitra Laundry
            </button>
        @endif
    </div>

    <div class="flex-1 flex overflow-hidden max-w-5xl mx-auto w-full">
        
        <!-- CHAT LIST (Left Panel) -->
        <div class="w-full sm:w-[350px] flex flex-col overflow-hidden shrink-0 border-r border-slate-200/60 bg-white/50 backdrop-blur-xl" :class="selectedChat ? 'hidden sm:flex' : 'flex'">
            
            <!-- Search -->
            <div class="p-4 sm:p-5 shrink-0">
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-teal-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" placeholder="Cari percakapan..." class="w-full pl-11 pr-4 py-3 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 outline-none transition-all font-semibold text-sm shadow-sm placeholder:font-medium">
                </div>
            </div>

            <!-- Chat Items List -->
            <div class="flex-1 overflow-y-auto px-3 pb-4 space-y-1">
                <template x-for="chat in currentChats()" :key="chat.id">
                    <button @click="selectedChat = chat" class="w-full flex items-center gap-3.5 p-3 rounded-2xl transition-all border text-left group relative" :class="selectedChat && selectedChat.id === chat.id ? 'bg-teal-50 border-teal-100 shadow-sm' : 'border-transparent hover:bg-white hover:shadow-sm'">
                        
                        <!-- Avatar -->
                        <div class="relative">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0 font-black text-sm shadow-inner ring-2 ring-white" 
                                 :class="activeTab === 'kurir' ? 'bg-blue-500 text-white' : (activeTab === 'customer' ? 'bg-slate-800 text-white' : 'bg-emerald-500 text-white')" x-text="chat.avatar"></div>
                            <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-emerald-400 border-2 border-white rounded-full"></div>
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0 py-0.5">
                            <div class="flex items-center justify-between mb-1">
                                <p class="font-extrabold text-sm text-slate-800 truncate" x-text="chat.name"></p>
                                <span class="text-[10px] font-bold text-slate-400 shrink-0" :class="chat.unread > 0 ? 'text-teal-600' : ''" x-text="chat.time"></span>
                            </div>
                            <p class="text-xs truncate font-medium" :class="chat.unread > 0 ? 'text-slate-800 font-bold' : 'text-slate-500'" x-text="chat.lastMsg"></p>
                        </div>
                        
                        <!-- Unread Badge -->
                        <div x-show="chat.unread > 0" class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 bg-teal-500 text-white text-[10px] font-black rounded-full flex items-center justify-center shadow-md shadow-teal-500/30" x-text="chat.unread"></div>
                    </button>
                </template>
            </div>
        </div>

        <!-- CHAT WINDOW (Right Panel) -->
        <div class="flex-1 flex flex-col bg-slate-50 relative" :class="selectedChat ? 'flex' : 'hidden sm:flex'">
            
            <!-- Pattern Background -->
            <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M54.627 0l.83.83v58.34h-58.34v-58.34h57.51zm-51.51 6.83l.83-.83h48.34l-.83.83v48.34l-.83.83h-48.34l.83-.83v-48.34z\' fill=\'%230f172a\' fill-opacity=\'1\' fill-rule=\'evenodd\'/%3E%3C/svg%3E');"></div>

            <!-- No Chat Selected State -->
            <div x-show="!selectedChat" class="absolute inset-0 flex flex-col items-center justify-center text-center px-6 z-10">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mb-6 shadow-xl shadow-slate-200/50 relative">
                    <div class="absolute inset-0 bg-teal-50 rounded-full animate-ping opacity-20"></div>
                    <svg class="w-10 h-10 text-teal-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h3 class="font-black text-xl text-slate-800 mb-2">WashRiders Messenger</h3>
                <p class="text-sm text-slate-500 font-medium max-w-xs">Pilih percakapan di samping untuk mulai bertukar pesan dengan pelanggan atau kurir.</p>
            </div>

            <!-- Chat Header -->
            <div x-show="selectedChat" class="h-20 bg-white/80 backdrop-blur-xl border-b border-slate-200/60 flex items-center gap-4 px-4 sm:px-6 shrink-0 relative z-20 shadow-sm">
                <button @click="selectedChat = null" class="sm:hidden w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 hover:text-slate-900 transition-colors shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                
                <div class="w-12 h-12 rounded-full flex items-center justify-center font-black text-sm shrink-0 shadow-inner ring-2 ring-white" :class="activeTab === 'kurir' ? 'bg-blue-500 text-white' : (activeTab === 'customer' ? 'bg-slate-800 text-white' : 'bg-emerald-500 text-white')" x-text="selectedChat?.avatar || ''"></div>
                
                <div class="flex-1 min-w-0">
                    <p class="font-extrabold text-base text-slate-800 truncate leading-tight mb-1" x-text="selectedChat?.name || ''"></p>
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)]"></span>
                        <p class="text-[11px] text-emerald-600 font-bold uppercase tracking-wider">Online</p>
                    </div>
                </div>
                
                <div class="flex gap-2 shrink-0">
                    <button class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-teal-50 hover:text-teal-600 hover:border-teal-200 transition-colors shadow-sm"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></button>
                    <button class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-100 transition-colors shadow-sm"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg></button>
                </div>
            </div>

            <!-- Messages Area -->
            <div x-show="selectedChat" class="flex-1 overflow-y-auto px-4 sm:px-6 py-6 space-y-4 relative z-10" id="chatMessages">
                
                <!-- Date Context -->
                <div class="flex justify-center mb-6">
                    <span class="bg-white/80 backdrop-blur-sm border border-slate-200 px-4 py-1.5 rounded-full text-[10px] font-extrabold text-slate-500 uppercase tracking-widest shadow-sm">Hari Ini</span>
                </div>

                <!-- Order Context -->
                <div class="mx-auto max-w-sm bg-gradient-to-r from-teal-500 to-emerald-500 rounded-2xl p-4 text-white shadow-lg shadow-teal-500/20 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg></div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-teal-100">Konteks Pesanan</p>
                            <p class="font-extrabold text-sm">Pesanan #1137 (Cuci Komplit)</p>
                        </div>
                    </div>
                </div>

                <template x-for="msg in messages" :key="msg.id">
                    <div>
                        <!-- Incoming message -->
                        <div x-show="!msg.is_mine" class="flex items-end gap-3 max-w-[85%] sm:max-w-[75%] mb-4">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-[10px] font-black text-white shrink-0 shadow-sm" :class="activeTab === 'kurir' ? 'bg-blue-500' : (activeTab === 'mitra' ? 'bg-indigo-500' : 'bg-emerald-500')" x-text="selectedChat?.avatar || ''"></div>
                            <div>
                                <div class="bg-white rounded-2xl rounded-bl-md px-5 py-3.5 shadow-sm border border-slate-100 relative group" :class="msg.pesan.startsWith('🤖') ? 'border-amber-200 bg-amber-50' : ''">
                                    <p class="text-sm font-medium leading-relaxed" :class="msg.pesan.startsWith('🤖') ? 'text-amber-700 italic' : 'text-slate-700'" x-text="msg.pesan"></p>
                                </div>
                                <p class="text-[10px] font-bold text-slate-400 mt-1.5 ml-1" x-text="msg.time"></p>
                            </div>
                        </div>

                        <!-- Outgoing message -->
                        <div x-show="msg.is_mine" class="flex items-end gap-3 max-w-[85%] sm:max-w-[75%] ml-auto flex-row-reverse mb-4">
                            <div>
                                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl rounded-br-md px-5 py-3.5 shadow-md text-white relative">
                                    <p class="text-sm font-medium leading-relaxed" x-text="msg.pesan"></p>
                                </div>
                                <div class="flex items-center justify-end gap-1 mt-1.5 mr-1">
                                    <p class="text-[10px] font-bold text-slate-400" x-text="msg.time"></p>
                                    <svg class="w-3.5 h-3.5 text-teal-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

            </div>

            <!-- Chat Input Form -->
            <div x-show="selectedChat" class="bg-white border-t border-slate-200/60 p-4 shrink-0 relative z-20 shadow-[0_-10px_20px_rgba(0,0,0,0.02)]">
                <form @submit.prevent="sendMessage()" class="flex items-end gap-2 sm:gap-3 max-w-4xl mx-auto">
                    
                    <button type="button" class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 hover:text-slate-800 transition-colors shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    </button>
                    
                    <div class="flex-1 bg-slate-100 rounded-2xl border border-slate-200 overflow-hidden relative flex items-center focus-within:ring-2 focus-within:ring-teal-500 focus-within:border-teal-500 transition-all">
                        <input type="text" x-model="newMessage" placeholder="Ketik pesan..." class="w-full bg-transparent border-none focus:ring-0 px-4 py-3.5 text-sm font-medium text-slate-800 placeholder:text-slate-400">
                    </div>
                    
                    <button type="submit" class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shrink-0 transition-all shadow-md" :class="newMessage.trim() === '' ? 'bg-slate-300 shadow-none cursor-not-allowed' : 'bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-600 hover:to-emerald-600 shadow-teal-500/30 active:scale-95'">
                        <svg class="w-5 h-5 ml-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</div>

@push('scripts')
<script>
    function chatApp() {
        return {
            activeTab: '{{ Auth::user() && Auth::user()->role === "kurir" ? "customer" : (Auth::user()->role === "customer" ? "mitra" : "customer") }}',
            selectedChat: null,
            newMessage: '',
            messages: [],
            pollInterval: null,
            
            chats: @json($chats ?? ['kurir' => [], 'mitra' => [], 'customer' => []]),
            
            currentChats() {
                return this.chats[this.activeTab] || [];
            },
            
            init() {
                this.$watch('selectedChat', (val) => {
                    this.messages = [];
                    if (this.pollInterval) clearInterval(this.pollInterval);
                    if (val) {
                        this.fetchMessages();
                        this.pollInterval = setInterval(() => {
                            this.fetchMessages(false); // background poll
                        }, 5000);
                    }
                });
            },

            async fetchMessages(scrollToBottom = true) {
                if (!this.selectedChat) return;
                
                try {
                    const res = await fetch(`/chat/messages?partner_id=${this.selectedChat.id}`);
                    const data = await res.json();
                    
                    if (this.messages.length !== data.length) {
                        this.messages = data;
                        if (scrollToBottom) {
                            setTimeout(() => {
                                const container = document.getElementById('chatMessages');
                                if (container) container.scrollTop = container.scrollHeight;
                            }, 50);
                        }
                    }
                } catch(e) {
                    console.error('Failed to fetch messages', e);
                }
            },
            
            async sendMessage() {
                if(this.newMessage.trim() === '') return;
                
                const msgText = this.newMessage;
                this.newMessage = '';
                
                // Optimistic UI update
                this.messages.push({
                    id: Date.now(),
                    pesan: msgText,
                    is_mine: true,
                    time: 'Baru Saja'
                });
                
                setTimeout(() => {
                    const container = document.getElementById('chatMessages');
                    if(container) container.scrollTop = container.scrollHeight;
                }, 50);

                try {
                    await fetch('{{ route('chat.send') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            receiver_id: this.selectedChat.id,
                            pesan: msgText
                        })
                    });
                    
                    // fetch again to confirm
                    this.fetchMessages(true);
                } catch(e) {
                    console.error('Failed to send message', e);
                }
            },
            
            escapeHtml(unsafe) {
                return unsafe
                     .replace(/&/g, "&amp;")
                     .replace(/</g, "&lt;")
                     .replace(/>/g, "&gt;")
                     .replace(/"/g, "&quot;")
                     .replace(/'/g, "&#039;");
            }
        }
    }
</script>
@endpush
@endsection
