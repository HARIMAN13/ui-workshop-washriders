@extends('layouts.dashboard')
@section('title', 'Kategori & Harga Layanan')

@section('content')
<div class="flex-1 p-4 sm:p-6 md:p-8 bg-slate-50 overflow-y-auto" x-data="adminLayanan()">
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800">Master Data Layanan</h1>
                <p class="text-sm font-medium text-slate-500 mt-1">Kelola jenis cucian dan tetapkan harga dasar yang berlaku untuk seluruh cabang mitra.</p>
            </div>
            
            <button @click="openModal()" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-6 py-2.5 rounded-xl shadow-md transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Layanan
            </button>
        </div>

        <!-- PERINGATAN -->
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-start gap-4">
            <div class="bg-blue-500 text-white p-2 rounded-xl shrink-0 mt-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="font-bold text-blue-900">Perhatian: Master Harga Global</h3>
                <p class="text-sm text-blue-700 mt-1">Perubahan harga pada tabel ini akan langsung berdampak (*real-time*) pada aplikasi seluruh Customer dan sistem Kasir (POS) seluruh Mitra Cabang.</p>
            </div>
        </div>

        <!-- TABEL KATEGORI LAYANAN -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="layanan in layananList" :key="layanan.id">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full blur-xl opacity-20 pointer-events-none transition-transform group-hover:scale-150 bg-teal-500"></div>
                    
                    <div class="flex justify-between items-start mb-4 relative z-10">
                        <div class="w-16 h-16 rounded-full bg-teal-50 flex items-center justify-center mb-5 overflow-hidden border-2 border-teal-100 shadow-sm">
                            <img :src="'{{ asset('images/layanan') }}/' + layanan.image" :alt="layanan.nama" class="w-10 h-10 object-contain">
                        </div>
                        <div class="flex items-center gap-2 mt-2">
                            <button @click="editLayanan(layanan)" class="text-slate-400 hover:text-blue-500 transition-colors p-1" title="Edit Layanan">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                            <button @click="deleteLayanan(layanan.id)" class="text-slate-400 hover:text-red-500 transition-colors p-1" title="Hapus Layanan">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="relative z-10">
                        <h3 class="text-xl font-extrabold text-slate-800" x-text="layanan.nama"></h3>
                        <p class="text-sm font-medium text-slate-500 mt-1 mb-4" x-text="layanan.deskripsi"></p>
                        
                        <div class="bg-slate-50 rounded-xl p-3 flex justify-between items-center border border-slate-100">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Harga Dasar</span>
                            <div x-show="layanan.has_ukuran">
                                <p class="font-black text-emerald-600 text-sm">
                                    <span x-text="formatRupiah(layanan.harga_kecil)"></span> - <span x-text="formatRupiah(layanan.harga_besar)"></span>
                                </p>
                            </div>
                            <div x-show="!layanan.has_ukuran">
                                <p class="font-black text-emerald-600 text-lg"><span x-text="formatRupiah(layanan.harga)"></span><span class="text-xs font-bold text-slate-400 ml-1">/ <span x-text="layanan.satuan"></span></span></p>
                            </div>
                        </div>
                        <div class="mt-3 inline-flex items-center gap-1.5 bg-orange-50 text-orange-600 px-3 py-1.5 rounded-lg border border-orange-100 text-xs font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Mendapatkan +<span x-text="layanan.poin_didapat"></span> Poin
                        </div>
                    </div>
                </div>
            </template>
        </div>

    </div>

    <!-- MODAL FORM LAYANAN -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center px-4" x-cloak>
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg relative z-10 overflow-hidden transform transition-all flex flex-col max-h-[90vh]" @click.stop>
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50 shrink-0">
                <h2 class="font-extrabold text-slate-800 text-lg" x-text="isEdit ? 'Ubah Harga Layanan' : 'Buat Layanan Baru'"></h2>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form :action="formAction" method="POST" class="p-6 space-y-4 overflow-y-auto flex-1">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Kategori</label>
                    <input type="text" name="nama" x-model="formData.nama" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Cth: Cuci Express 3 Jam">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div x-show="!formData.has_ukuran">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Harga (Rp)</label>
                        <input type="number" name="harga" x-model="formData.harga" :required="!formData.has_ukuran" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="Cth: 15000">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Poin yang Didapat</label>
                        <input type="number" name="poin_didapat" x-model="formData.poin_didapat" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 outline-none" placeholder="Cth: 50">
                    </div>
                </div>
                
                <!-- Opsi Ukuran -->
                <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl">
                    <label class="flex items-center gap-3 cursor-pointer mb-3">
                        <input type="checkbox" name="has_ukuran" x-model="formData.has_ukuran" value="1" class="w-5 h-5 text-blue-600 bg-white border-slate-300 rounded focus:ring-blue-500">
                        <span class="font-bold text-blue-900 text-sm">Gunakan Varian Ukuran (Kecil, Sedang, Besar)</span>
                    </label>
                    <div x-show="formData.has_ukuran" class="grid grid-cols-3 gap-3 mt-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">Harga Kecil</label>
                            <input type="number" name="harga_kecil" x-model="formData.harga_kecil" :required="formData.has_ukuran" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500" placeholder="10000">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">Harga Sedang</label>
                            <input type="number" name="harga_sedang" x-model="formData.harga_sedang" :required="formData.has_ukuran" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500" placeholder="15000">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">Harga Besar</label>
                            <input type="number" name="harga_besar" x-model="formData.harga_besar" :required="formData.has_ukuran" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500" placeholder="20000">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Satuan</label>
                        <select name="satuan" x-model="formData.satuan" class="w-full border border-slate-200 bg-white rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="kg">Per Kilogram (Kg)</option>
                            <option value="pcs">Per Potong (Pcs)</option>
                            <option value="sepasang">Per Pasang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Gambar Layanan</label>
                        <select name="image" x-model="formData.image" class="w-full border border-slate-200 bg-white rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="pakaian.png">pakaian.png</option>
                            <option value="setrika.png">setrika.png</option>
                            <option value="bedcover.png">bedcover.png</option>
                            <option value="dryclean.png">dryclean.png</option>
                            <option value="sepatu.png">sepatu.png</option>
                            <option value="helm.png">helm.png</option>
                            <option value="tas.png">tas.png</option>
                            <option value="karpet.png">karpet.png</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Deskripsi Singkat</label>
                    <textarea name="deskripsi" x-model="formData.deskripsi" rows="2" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none" placeholder="Keterangan layanan untuk pelanggan..."></textarea>
                </div>
                <button type="submit" class="w-full mt-4 bg-slate-900 hover:bg-slate-800 text-white font-bold py-3.5 rounded-xl transition-all shadow-md active:scale-[0.98]">
                    Simpan Layanan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function adminLayanan() {
        return {
            showModal: false,
            isEdit: false,
            formData: { id: null, nama: '', harga: '', satuan: 'kg', image: 'pakaian.png', deskripsi: '', poin_didapat: 0, has_ukuran: false, harga_kecil: '', harga_sedang: '', harga_besar: '' },
            formAction: '{{ route('admin.layanan.store') }}',
            formMethod: 'POST',
            
            layananList: @json($services),

            openModal() {
                this.isEdit = false;
                this.formAction = '{{ route('admin.layanan.store') }}';
                this.formMethod = 'POST';
                this.formData = { id: null, nama: '', harga: '', satuan: 'kg', image: 'pakaian.png', deskripsi: '', poin_didapat: 0, has_ukuran: false, harga_kecil: '', harga_sedang: '', harga_besar: '' };
                this.showModal = true;
            },

            editLayanan(layanan) {
                this.isEdit = true;
                this.formAction = '{{ url('admin/layanan') }}/' + layanan.id;
                this.formMethod = 'PUT';
                this.formData = { ...layanan, has_ukuran: !!layanan.has_ukuran };
                this.showModal = true;
            },

            deleteLayanan(id) {
                if(confirm('Yakin ingin menghapus layanan ini? Ini akan memengaruhi menu order di aplikasi customer.')) {
                    // Create a dynamic form and submit it
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ url('admin/layanan') }}/' + id;
                    
                    let csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = '{{ csrf_token() }}';
                    form.appendChild(csrf);

                    let method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'DELETE';
                    form.appendChild(method);

                    document.body.appendChild(form);
                    form.submit();
                }
            },

            formatRupiah(angka) {
                return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
        }
    }
</script>
@endsection
