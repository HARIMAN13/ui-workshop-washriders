@extends('layouts.dashboard')
@section('title', 'Manajemen Kurir & Armada')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto" x-data="adminKurir()">
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800">Manajemen Armada Kurir</h1>
                <p class="text-sm font-medium text-slate-500 mt-1">Review pendaftaran kurir baru, atur penempatan cabang, dan pantau rating armada.</p>
            </div>
        </div>

        <!-- STATS -->
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 border-t-4 border-t-emerald-500 text-center">
                <p class="text-3xl font-black text-emerald-600 mb-1" x-text="kurirList.filter(k => k.status === 'aktif').length"></p>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kurir Aktif</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 border-t-4 border-t-amber-500 text-center">
                <p class="text-3xl font-black text-amber-600 mb-1" x-text="kurirList.filter(k => k.status === 'menunggu_acc').length"></p>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Menunggu ACC</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 border-t-4 border-t-red-500 text-center">
                <p class="text-3xl font-black text-red-600 mb-1" x-text="kurirList.filter(k => k.status === 'suspend').length"></p>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Disuspend</p>
            </div>
        </div>

        <!-- SEARCH & FILTER -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col sm:flex-row gap-4 items-center justify-between">
            <div class="relative w-full sm:w-96">
                <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" x-model="searchQuery" placeholder="Cari nama kurir, NIK, atau cabang..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-teal-500 outline-none transition-all">
            </div>
            
            <div class="flex gap-2 w-full sm:w-auto">
                <select x-model="filterStatus" class="bg-slate-50 border border-slate-200 text-slate-700 text-sm font-bold rounded-xl px-4 py-2.5 outline-none w-full sm:w-auto">
                    <option value="all">Semua Status</option>
                    <option value="aktif">🟢 Aktif</option>
                    <option value="menunggu_acc">⏳ Menunggu ACC</option>
                    <option value="suspend">🔴 Disuspend</option>
                </select>
            </div>
        </div>

        <!-- TABEL DATA KURIR -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 text-[10px] uppercase text-slate-500 font-extrabold tracking-wider border-b border-slate-100">
                            <th class="px-6 py-4">Profil Kurir</th>
                            <th class="px-6 py-4">Penempatan (Cabang)</th>
                            <th class="px-6 py-4">Kinerja</th>
                            <th class="px-6 py-4">Status ACC</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <template x-for="kurir in filteredKurir" :key="kurir.id">
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img :src="`https://ui-avatars.com/api/?name=${kurir.name}&background=random&color=fff`" class="w-10 h-10 rounded-full shadow-sm">
                                        <div>
                                            <p class="font-bold text-slate-800 text-sm" x-text="kurir.name"></p>
                                            <p class="text-[10px] font-bold text-slate-400 mt-0.5 uppercase tracking-wider">NIK: <span x-text="kurir.nik"></span></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <select x-model="kurir.mitra_id" @change="updateCabang(kurir.id, kurir.mitra_id)" 
                                            class="bg-slate-100 border border-slate-200 text-slate-700 text-xs font-bold rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full p-2 transition-colors">
                                        <option value="" :selected="!kurir.mitra_id">Belum Dialokasikan</option>
                                        <template x-for="mitra in allMitras" :key="mitra.id">
                                            <option :value="mitra.id" x-text="mitra.name + ' (' + mitra.city + ')'" :selected="kurir.mitra_id == mitra.id"></option>
                                        </template>
                                    </select>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-black text-slate-700 text-sm" x-show="kurir.status === 'aktif'"><span x-text="kurir.trips"></span> Trips</p>
                                    <p class="text-[10px] text-amber-500 font-bold mt-0.5" x-show="kurir.status === 'aktif'">⭐ <span x-text="kurir.rating"></span></p>
                                    <p class="text-xs text-slate-400 font-medium italic" x-show="kurir.status !== 'aktif'">Belum ada data</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-md text-[10px] font-black uppercase tracking-wider" 
                                          :class="{
                                            'bg-emerald-50 text-emerald-600': kurir.status === 'aktif',
                                            'bg-amber-50 text-amber-600': kurir.status === 'menunggu_acc',
                                            'bg-red-50 text-red-600': kurir.status === 'suspend'
                                          }" 
                                          x-text="kurir.status.replace('_', ' ')"></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <!-- Tombol ACC -->
                                        <button x-show="kurir.status === 'menunggu_acc'" @click="accKurir(kurir.id)" class="px-3 py-1.5 rounded-lg bg-emerald-500 text-white hover:bg-emerald-600 flex items-center justify-center text-xs font-bold transition-colors">
                                            Approve
                                        </button>
                                        
                                        <!-- Tombol Toggle Suspend -->
                                        <button x-show="kurir.status !== 'menunggu_acc'" @click="toggleSuspend(kurir.id)" class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors"
                                                :class="kurir.status === 'aktif' ? 'bg-orange-50 text-orange-600 hover:bg-orange-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100'"
                                                :title="kurir.status === 'aktif' ? 'Suspend Kurir' : 'Aktifkan Kembali'">
                                            <svg x-show="kurir.status === 'aktif'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                            <svg x-show="kurir.status !== 'aktif'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                                        </button>
                                        
                                        <!-- Tombol Dokumen -->
                                        <button @click="showDokumen(kurir)" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors" title="Lihat Dokumen">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </button>
                                        
                                        <!-- Tombol Hapus -->
                                        <button @click="confirmDelete(kurir.id)" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors" title="Pecat Permanen">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredKurir.length === 0" x-cloak>
                            <td colspan="5" class="py-12 text-center text-slate-400 font-medium text-sm">Tidak ada data kurir yang sesuai.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
</div>

    <!-- Modal Dokumen -->
    <div x-show="dokumenModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="dokumenModal = false"></div>
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl relative z-10 overflow-hidden flex flex-col max-h-[90vh]" x-show="dokumenModal" x-transition>
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h3 class="font-black text-slate-800 uppercase tracking-wider">Dokumen Kurir</h3>
                <button @click="dokumenModal = false" class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6 overflow-y-auto" v-if="selectedKurir">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-xs font-bold text-slate-500 uppercase mb-2">Foto KTP</h4>
                        <template x-if="selectedKurir && selectedKurir.ktp_photo">
                            <img :src="'/storage/' + selectedKurir.ktp_photo" class="w-full rounded-xl border border-slate-200 shadow-sm" alt="KTP">
                        </template>
                        <template x-if="!selectedKurir || !selectedKurir.ktp_photo">
                            <div class="w-full h-40 bg-slate-100 rounded-xl flex items-center justify-center text-sm font-bold text-slate-400">Tidak ada KTP</div>
                        </template>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-500 uppercase mb-2">Foto SIM C</h4>
                        <template x-if="selectedKurir && selectedKurir.sim_photo">
                            <img :src="'/storage/' + selectedKurir.sim_photo" class="w-full rounded-xl border border-slate-200 shadow-sm" alt="SIM">
                        </template>
                        <template x-if="!selectedKurir || !selectedKurir.sim_photo">
                            <div class="w-full h-40 bg-slate-100 rounded-xl flex items-center justify-center text-sm font-bold text-slate-400">Tidak ada SIM</div>
                        </template>
                    </div>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase">No. SIM</p>
                        <p class="font-bold text-slate-800" x-text="selectedKurir ? selectedKurir.sim_number : '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase">No. STNK</p>
                        <p class="font-bold text-slate-800" x-text="selectedKurir ? selectedKurir.stnk_number : '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase">Tipe Kendaraan</p>
                        <p class="font-bold text-slate-800" x-text="selectedKurir ? selectedKurir.kendaraan_type : '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase">Plat Kendaraan</p>
                        <p class="font-bold text-slate-800 uppercase" x-text="selectedKurir ? selectedKurir.kendaraan_plate : '-'"></p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 flex justify-end">
                <button @click="dokumenModal = false" class="bg-slate-800 text-white font-bold py-2 px-6 rounded-lg hover:bg-slate-700 transition-colors">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function adminKurir() {
        return {
            searchQuery: '',
            filterStatus: 'all',
            dokumenModal: false,
            selectedKurir: null,
            
            allMitras: {!! json_encode($allMitras ?? []) !!},
            
            // Data Kurir
            kurirList: {!! $isDummy ? json_encode([
                ['id' => 1, 'name' => 'Budi Santoso', 'nik' => '3515012345678901', 'cabang' => 'WashClean Pusat', 'trips' => 142, 'rating' => 4.9, 'status' => 'aktif'],
                ['id' => 2, 'name' => 'Agus Pratama', 'nik' => '3515012345678902', 'cabang' => 'KlinKlin Sidoarjo', 'trips' => 138, 'rating' => 4.8, 'status' => 'aktif'],
                ['id' => 3, 'name' => 'Joko Widodo', 'nik' => '3515012345678903', 'cabang' => 'WashRiders Barat', 'trips' => 0, 'rating' => 0, 'status' => 'menunggu_acc'],
                ['id' => 4, 'name' => 'Tono Hermawan', 'nik' => '3515012345678904', 'cabang' => 'WashClean Pusat', 'trips' => 42, 'rating' => 3.5, 'status' => 'suspend'],
                ['id' => 5, 'name' => 'Rina Melati', 'nik' => '3515012345678905', 'cabang' => 'WashClean Utara', 'trips' => 125, 'rating' => 4.9, 'status' => 'aktif'],
                ['id' => 6, 'name' => 'Iwan Fals', 'nik' => '3515012345678906', 'cabang' => 'Belum Dialokasikan', 'trips' => 0, 'rating' => 0, 'status' => 'menunggu_acc'],
            ]) : json_encode($realKurirs) !!},

            get filteredKurir() {
                return this.kurirList.filter(kurir => {
                    const matchSearch = kurir.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                                        kurir.cabang.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                                        kurir.nik.includes(this.searchQuery);
                    const matchStatus = this.filterStatus === 'all' || kurir.status === this.filterStatus;
                    return matchSearch && matchStatus;
                });
            },

            async accKurir(id) {
                try {
                    const res = await fetch(`/admin/users/${id}/approve`, {
                        method: 'POST',
                        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
                    });
                    if(res.ok) {
                        const idx = this.kurirList.findIndex(k => k.id === id);
                        if(idx > -1) this.kurirList[idx].status = 'aktif';
                    }
                } catch(e) { console.error(e); }
            },

            async updateCabang(id, mitra_id) {
                try {
                    const res = await fetch(`/admin/kurir/${id}/cabang`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ mitra_id: mitra_id || null })
                    });
                    if(!res.ok) {
                        alert('Gagal memperbarui cabang kurir.');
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
                        const idx = this.kurirList.findIndex(k => k.id === id);
                        if(idx > -1) this.kurirList[idx].status = data.is_active ? 'aktif' : 'suspend';
                    }
                } catch(e) { console.error(e); }
            },

            async confirmDelete(id) {
                if(confirm('Apakah Anda yakin ingin menghapus akun kurir ini?')) {
                    try {
                        const res = await fetch(`/admin/users/${id}`, {
                            method: 'DELETE',
                            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
                        });
                        if(res.ok) {
                            this.kurirList = this.kurirList.filter(k => k.id !== id);
                        }
                    } catch(e) { console.error(e); }
                }
            },
            
            showDokumen(kurir) {
                this.selectedKurir = kurir;
                this.dokumenModal = true;
            }
        }
    }
</script>
@endsection
