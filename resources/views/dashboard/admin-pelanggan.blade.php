@extends('layouts.dashboard')
@section('title', 'Manajemen Pelanggan')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto" x-data="adminPelanggan()">
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800">Manajemen Pelanggan</h1>
                <p class="text-sm font-medium text-slate-500 mt-1">Pantau basis pengguna aktif, riwayat transaksi, dan ban akun penipu (fraud).</p>
            </div>
            
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-2.5 rounded-xl shadow-md shadow-indigo-500/20 transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Broadcast Email Promo
            </button>
        </div>

        <!-- SEARCH & FILTER -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col sm:flex-row gap-4 items-center justify-between">
            <div class="relative w-full sm:w-96">
                <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" x-model="searchQuery" placeholder="Cari nama, email, atau no HP..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-teal-500 outline-none transition-all">
            </div>
            
            <div class="flex gap-2 w-full sm:w-auto">
                <select x-model="filterStatus" class="bg-slate-50 border border-slate-200 text-slate-700 text-sm font-bold rounded-xl px-4 py-2.5 outline-none w-full sm:w-auto">
                    <option value="all">Semua Akun</option>
                    <option value="aktif">🟢 Normal (Aktif)</option>
                    <option value="banned">🔴 Dibanned (Fraud)</option>
                </select>
            </div>
        </div>

        <!-- TABEL DATA PELANGGAN -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 text-[10px] uppercase text-slate-500 font-extrabold tracking-wider border-b border-slate-100">
                            <th class="px-6 py-4">Profil Pelanggan</th>
                            <th class="px-6 py-4">Kontak</th>
                            <th class="px-6 py-4">Total Order</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <template x-for="customer in filteredCustomer" :key="customer.id">
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-indigo-700 bg-indigo-100 shrink-0" x-text="customer.name.substring(0, 2).toUpperCase()"></div>
                                        <div>
                                            <p class="font-bold text-slate-800 text-sm" x-text="customer.name"></p>
                                            <p class="text-[10px] font-bold text-slate-400 mt-0.5">Member sejak <span x-text="customer.joinDate"></span></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-700 text-sm" x-text="customer.email"></p>
                                    <p class="text-xs text-slate-500 mt-0.5 font-medium" x-text="customer.phone"></p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg text-xs font-bold" x-text="customer.orders + 'x Order'"></span>
                                        <span x-show="customer.orders > 10" class="text-xs" title="Pelanggan Setia">🌟</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-md text-[10px] font-black uppercase tracking-wider" 
                                          :class="customer.status === 'aktif' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600'" 
                                          x-text="customer.status === 'aktif' ? 'Normal' : 'Banned'"></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <!-- Tombol Toggle Banned -->
                                        <button @click="toggleBan(customer.id)" class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors"
                                                :class="customer.status === 'aktif' ? 'bg-red-50 text-red-600 hover:bg-red-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100'"
                                                :title="customer.status === 'aktif' ? 'Ban Pelanggan (Fraud)' : 'Cabut Ban'">
                                            <svg x-show="customer.status === 'aktif'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                            <svg x-show="customer.status !== 'aktif'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredCustomer.length === 0" x-cloak>
                            <td colspan="5" class="py-12 text-center text-slate-400 font-medium text-sm">Tidak ada data pelanggan yang sesuai pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
    function adminPelanggan() {
        return {
            searchQuery: '',
            filterStatus: 'all',
            
            // Data Customer
            customerList: {!! $isDummy ? json_encode([
                ['id' => 1, 'name' => 'Ahmad Syafiq', 'email' => 'ahmad@gmail.com', 'phone' => '081234567890', 'orders' => 12, 'joinDate' => 'Jan 2023', 'status' => 'aktif'],
                ['id' => 2, 'name' => 'Siti Aminah', 'email' => 'sitiaminah@yahoo.com', 'phone' => '085678901234', 'orders' => 5, 'joinDate' => 'Mar 2023', 'status' => 'aktif'],
                ['id' => 3, 'name' => 'Budi (Fake Account)', 'email' => 'budi_fake99@tempmail.com', 'phone' => '081111111111', 'orders' => 0, 'joinDate' => 'Okt 2023', 'status' => 'banned'],
                ['id' => 4, 'name' => 'Diana Putri', 'email' => 'dianap@company.co.id', 'phone' => '082233445566', 'orders' => 24, 'joinDate' => 'Des 2022', 'status' => 'aktif'],
                ['id' => 5, 'name' => 'Penipu Online', 'email' => 'scammer@fraud.net', 'phone' => '089999999999', 'orders' => 2, 'joinDate' => 'Nov 2023', 'status' => 'banned'],
            ]) : json_encode($realPelanggans) !!},

            get filteredCustomer() {
                return this.customerList.filter(customer => {
                    const matchSearch = customer.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                                        customer.email.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                                        customer.phone.includes(this.searchQuery);
                    const matchStatus = this.filterStatus === 'all' || customer.status === this.filterStatus;
                    return matchSearch && matchStatus;
                });
            },

            toggleBan(id) {
                const idx = this.customerList.findIndex(c => c.id === id);
                if(idx > -1) {
                    if(this.customerList[idx].status === 'aktif') {
                        if(confirm('Ban pengguna ini? Mereka tidak akan bisa membuat pesanan baru lagi.')) {
                            this.customerList[idx].status = 'banned';
                        }
                    } else {
                        this.customerList[idx].status = 'aktif';
                    }
                }
            }
        }
    }
</script>
@endsection
