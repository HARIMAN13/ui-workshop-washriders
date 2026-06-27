@extends('layouts.dashboard')
@section('title', 'Manajemen Mitra Cabang')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto" x-data="adminMitra()">
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800">Manajemen Mitra Cabang</h1>
                <p class="text-sm font-medium text-slate-500 mt-1">Kelola perizinan cabang, blokir mitra nakal, dan pantau performa.</p>
            </div>
            
            <button @click="showModal = true" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-6 py-2.5 rounded-xl shadow-md transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Buka Cabang Baru
            </button>
        </div>

        <!-- SEARCH & FILTER -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col sm:flex-row gap-4 items-center justify-between">
            <div class="relative w-full sm:w-96">
                <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" x-model="searchQuery" placeholder="Cari nama mitra atau kota..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-teal-500 outline-none transition-all">
            </div>
            
            <div class="flex gap-2 w-full sm:w-auto">
                <select x-model="filterStatus" class="bg-slate-50 border border-slate-200 text-slate-700 text-sm font-bold rounded-xl px-4 py-2.5 outline-none w-full sm:w-auto">
                    <option value="all">Semua Status</option>
                    <option value="aktif">🟢 Aktif</option>
                    <option value="suspend">🔴 Disuspend</option>
                </select>
            </div>
        </div>

        <!-- TABEL DATA MITRA -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 text-[10px] uppercase text-slate-500 font-extrabold tracking-wider border-b border-slate-100">
                            <th class="px-6 py-4">Nama Mitra & Lokasi</th>
                            <th class="px-6 py-4">Total Kurir</th>
                            <th class="px-6 py-4">Omzet / Performa</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <template x-for="mitra in filteredMitra" :key="mitra.id">
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-white shrink-0 shadow-sm" :class="mitra.status === 'aktif' ? 'bg-teal-500' : 'bg-slate-400'" x-text="mitra.name.substring(0, 2).toUpperCase()"></div>
                                        <div>
                                            <p class="font-bold text-slate-800 text-sm" x-text="mitra.name"></p>
                                            <p class="text-[10px] font-bold text-slate-400 mt-0.5 uppercase tracking-wider" x-text="mitra.city"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg text-xs font-bold" x-text="mitra.kurirCount + ' Orang'"></span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-black text-emerald-600 text-sm" x-text="formatRupiah(mitra.omzet)"></p>
                                    <p class="text-[10px] text-amber-500 font-bold mt-0.5">⭐ <span x-text="mitra.rating"></span></p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-md text-[10px] font-black uppercase tracking-wider" 
                                          :class="{
                                              'bg-emerald-50 text-emerald-600': mitra.status === 'aktif',
                                              'bg-red-50 text-red-600': mitra.status === 'suspend',
                                              'bg-amber-50 text-amber-600': mitra.status === 'menunggu_acc'
                                          }" 
                                          x-text="mitra.status === 'aktif' ? 'Aktif' : (mitra.status === 'suspend' ? 'Disuspend' : 'Menunggu ACC')"></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <!-- Tombol ACC -->
                                        <button x-show="mitra.status === 'menunggu_acc'" @click="accMitra(mitra.id)" class="px-3 py-1.5 rounded-lg bg-emerald-500 text-white hover:bg-emerald-600 flex items-center justify-center text-xs font-bold transition-colors">
                                            Approve
                                        </button>
                                        
                                        <!-- Tombol Toggle Suspend -->
                                        <button x-show="mitra.status !== 'menunggu_acc'" @click="toggleSuspend(mitra.id)" class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors"
                                                :class="mitra.status === 'aktif' ? 'bg-orange-50 text-orange-600 hover:bg-orange-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100'"
                                                :title="mitra.status === 'aktif' ? 'Suspend Cabang' : 'Aktifkan Kembali'">
                                            <svg x-show="mitra.status === 'aktif'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                            <svg x-show="mitra.status !== 'aktif'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                                        </button>
                                        <!-- Tombol Dokumen -->
                                        <button @click="showDokumen(mitra)" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors" title="Lihat Dokumen">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </button>
                                        
                                        <!-- Tombol Hapus -->
                                        <button @click="confirmDelete(mitra.id)" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors" title="Hapus Permanen">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredMitra.length === 0" x-cloak>
                            <td colspan="5" class="py-12 text-center text-slate-400 font-medium text-sm">Tidak ada data mitra yang sesuai.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Dokumen Mitra -->
    <div x-show="dokumenModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="dokumenModal = false"></div>
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl relative z-10 overflow-hidden flex flex-col max-h-[90vh]" x-show="dokumenModal" x-transition>
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h3 class="font-black text-slate-800 uppercase tracking-wider">Dokumen Mitra Toko</h3>
                <button @click="dokumenModal = false" class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6 overflow-y-auto" v-if="selectedMitra">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-xs font-bold text-slate-500 uppercase mb-2">Foto KTP</h4>
                        <template x-if="selectedMitra && selectedMitra.ktp_photo">
                            <img :src="'/storage/' + selectedMitra.ktp_photo" class="w-full rounded-xl border border-slate-200 shadow-sm" alt="KTP">
                        </template>
                        <template x-if="!selectedMitra || !selectedMitra.ktp_photo">
                            <div class="w-full h-40 bg-slate-100 rounded-xl flex items-center justify-center text-sm font-bold text-slate-400">Tidak ada KTP</div>
                        </template>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-500 uppercase mb-2">Foto Stand / Toko</h4>
                        <template x-if="selectedMitra && selectedMitra.stand_photo">
                            <img :src="'/storage/' + selectedMitra.stand_photo" class="w-full rounded-xl border border-slate-200 shadow-sm" alt="Stand">
                        </template>
                        <template x-if="!selectedMitra || !selectedMitra.stand_photo">
                            <div class="w-full h-40 bg-slate-100 rounded-xl flex items-center justify-center text-sm font-bold text-slate-400">Tidak ada Foto Stand</div>
                        </template>
                    </div>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase">Nama Toko</p>
                        <p class="font-bold text-slate-800" x-text="selectedMitra ? selectedMitra.name : '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase">Kota</p>
                        <p class="font-bold text-slate-800" x-text="selectedMitra ? selectedMitra.city : '-'"></p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-xs font-bold text-slate-500 uppercase">Alamat Lengkap</p>
                        <p class="font-bold text-slate-800" x-text="selectedMitra ? selectedMitra.address : '-'"></p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 flex justify-end">
                <button @click="dokumenModal = false" class="bg-slate-800 text-white font-bold py-2 px-6 rounded-lg hover:bg-slate-700 transition-colors">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL BUKA CABANG -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center px-4" x-cloak>
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg relative z-10 overflow-hidden transform transition-all" @click.stop>
            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                <h2 class="font-extrabold text-slate-800 text-lg">Buka Cabang Mitra Baru</h2>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Cabang</label>
                    <input type="text" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-teal-500 outline-none" placeholder="Cth: WashClean Surabaya Timur">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Email Login</label>
                    <input type="email" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-teal-500 outline-none" placeholder="mitra@washriders.com">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kota Operasional</label>
                    <input type="text" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-teal-500 outline-none" placeholder="Cth: Surabaya">
                </div>
                <button @click="simpanCabang()" class="w-full mt-4 bg-slate-900 hover:bg-slate-800 text-white font-bold py-3.5 rounded-xl transition-all shadow-md active:scale-[0.98]">Buat Akun Cabang</button>
            </div>
        </div>
    </div>
</div>

<script>
    function adminMitra() {
        return {
            showModal: false,
            dokumenModal: false,
            selectedMitra: null,
            searchQuery: '',
            filterStatus: 'all',
            
            // Data Mitra
            mitraList: {!! $isDummy ? json_encode([
                ['id' => 1, 'name' => 'WashClean Pusat', 'city' => 'Surabaya Timur', 'kurirCount' => 15, 'omzet' => 32500000, 'rating' => 4.8, 'status' => 'aktif'],
                ['id' => 2, 'name' => 'KlinKlin Sidoarjo', 'city' => 'Sidoarjo', 'kurirCount' => 8, 'omzet' => 28400000, 'rating' => 4.7, 'status' => 'aktif'],
                ['id' => 3, 'name' => 'WashRiders Barat', 'city' => 'Surabaya Barat', 'kurirCount' => 12, 'omzet' => 23600000, 'rating' => 4.9, 'status' => 'aktif'],
                ['id' => 4, 'name' => 'Berkah Laundry', 'city' => 'Gresik', 'kurirCount' => 4, 'omzet' => 5000000, 'rating' => 3.2, 'status' => 'suspend'],
                ['id' => 5, 'name' => 'WashClean Utara', 'city' => 'Surabaya Utara', 'kurirCount' => 9, 'omzet' => 18500000, 'rating' => 4.5, 'status' => 'aktif'],
            ]) : json_encode($realMitras) !!},

            get filteredMitra() {
                return this.mitraList.filter(mitra => {
                    const matchSearch = mitra.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                                        mitra.city.toLowerCase().includes(this.searchQuery.toLowerCase());
                    const matchStatus = this.filterStatus === 'all' || mitra.status === this.filterStatus;
                    return matchSearch && matchStatus;
                });
            },

            async accMitra(id) {
                try {
                    const res = await fetch(`/admin/users/${id}/approve`, {
                        method: 'POST',
                        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
                    });
                    if(res.ok) {
                        const idx = this.mitraList.findIndex(m => m.id === id);
                        if(idx > -1) this.mitraList[idx].status = 'aktif';
                    }
                } catch(e) { console.error(e); }
            },

            async toggleSuspend(id) {
                try {
                    const res = await fetch(`/admin/users/${id}/toggle-suspend`, {
                        method: 'POST',
                        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
                    });
                    if(res.ok) {
                        const data = await res.json();
                        const idx = this.mitraList.findIndex(m => m.id === id);
                        if(idx > -1) this.mitraList[idx].status = data.is_active ? 'aktif' : 'suspend';
                    }
                } catch(e) { console.error(e); }
            },

            async confirmDelete(id) {
                if(confirm('Apakah Anda yakin ingin menghapus permanen cabang ini? Semua datanya akan hilang.')) {
                    try {
                        const res = await fetch(`/admin/users/${id}`, {
                            method: 'DELETE',
                            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
                        });
                        if(res.ok) {
                            this.mitraList = this.mitraList.filter(m => m.id !== id);
                        }
                    } catch(e) { console.error(e); }
                }
            },

            simpanCabang() {
                alert('Fitur simpan cabang sedang dikembangkan');
                this.showModal = false;
            },
            
            showDokumen(mitra) {
                this.selectedMitra = mitra;
                this.dokumenModal = true;
            },

            formatRupiah(angka) {
                return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
        }
    }
</script>
@endsection
