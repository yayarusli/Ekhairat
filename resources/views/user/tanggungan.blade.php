@extends('layouts.user')

@section('title','Tambah Tanggungan')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Pendaftaran Tanggungan</h1>
            <p class="text-gray-500 text-sm mt-1">Sila isi maklumat ahli keluarga yang ingin didaftarkan di bawah pelan khairat anda.</p>
        </div>

        <button type="button" id="addRow"
            class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 active:scale-95">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Tambah Baris
        </button>
    </div>

    <form method="POST" action="{{ route('tanggungan.store') }}" class="space-y-8">
        @csrf

        <div id="tanggungan-wrapper" class="space-y-6">

            <div class="tanggungan-item group bg-white rounded-3xl shadow-sm border border-gray-100 p-8 relative transition-all hover:shadow-md">
                
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-3">
                        <span class="row-number flex items-center justify-center w-8 h-8 rounded-full bg-blue-50 text-blue-600 font-bold text-sm">1</span>
                        <h3 class="font-bold text-gray-800 uppercase tracking-wider text-xs">Maklumat Tanggungan</h3>
                    </div>
                    
                    <button type="button"
                        class="removeRow hidden p-2 rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">Nama Penuh (Seperti dalam MyKad)</label>
                        <input type="text" name="nama[]" placeholder="CONTOH: AHMAD BIN ALI"
                               class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">No. Kad Pengenalan</label>
                        <input type="text" name="ic_number[]" placeholder="Contoh: 900101105566"
                               class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">Tarikh Lahir</label>
                        <input type="date" name="tarikh_lahir[]"
                               class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">Hubungan</label>
                        <select name="hubungan[]"
                                class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                            <option value="" disabled selected>Pilih Hubungan</option>
                            <optgroup label="Pasangan / Anak">
                                <option value="ISTERI">ISTERI</option>
                                <option value="SUAMI">SUAMI</option>
                                <option value="ANAK">ANAK</option>
                            </optgroup>
                            <optgroup label="Ibu / Bapa">
                                <option value="IBU">IBU</option>
                                <option value="AYAH">AYAH</option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-50 flex items-center">
                    <label class="flex items-center cursor-pointer group">
                        <div class="relative">
                            <input type="checkbox" name="oku[]" value="1" class="sr-only">
                            <div class="block bg-gray-200 w-10 h-6 rounded-full shadow-inner"></div>
                            <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition shadow-sm"></div>
                        </div>
                        <div class="ml-3 text-gray-700 font-bold text-sm">Status OKU</div>
                    </label>
                    <span class="ml-2 text-[10px] text-gray-400 font-medium tracking-tight italic">*Tanda jika berkenaan</span>
                </div>
            </div>
        </div>

        <div class="flex items-start gap-4 bg-amber-50 border border-amber-200 p-5 rounded-2xl shadow-sm">
            <div class="p-2 bg-amber-200 rounded-lg text-amber-700">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="text-sm text-amber-900 leading-relaxed">
                <p class="font-bold mb-1">Nota Penting:</p>
                <ul class="list-disc ml-4 space-y-1 opacity-90">
                    <li>Anak hanya layak jika berumur <b>24 tahun ke atas</b> (Kecuali jika OKU).</li>
                    <li>Maksimum pendaftaran adalah <b>8 orang tanggungan</b>.</li>
                    <li>Pastikan nama penuh mengikut ejaan di dalam MyKad untuk tujuan tuntutan masa hadapan.</li>
                </ul>
            </div>
        </div>

        <div class="flex flex-col md:flex-row items-center justify-end gap-4 mt-10">
            <a href="{{ url()->previous() }}" class="text-sm font-bold text-gray-400 hover:text-gray-600 transition-colors">Batal</a>
            <button type="submit"
                class="w-full md:w-auto px-10 py-4 rounded-2xl bg-emerald-600 text-white font-bold text-sm uppercase tracking-widest hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-100 active:scale-95">
                Simpan & Hantar Rekod
            </button>
        </div>
    </form>
</div>

<style>
    /* Custom Toggle Switch Style */
    input:checked ~ .dot {
        transform: translateX(100%);
        background-color: #10b981;
    }
    input:checked ~ .block {
        background-color: #d1fae5;
    }
</style>

<script>
    const wrapper = document.getElementById('tanggungan-wrapper');
    const addBtn = document.getElementById('addRow');
    const max = 8;

    function updateNumbers() {
        const rows = wrapper.querySelectorAll('.tanggungan-item');
        rows.forEach((row, index) => {
            row.querySelector('.row-number').innerText = index + 1;
        });
    }

    addBtn.addEventListener('click', () => {
        const count = wrapper.querySelectorAll('.tanggungan-item').length;
        if (count >= max) {
            alert('Maksimum 8 tanggungan sahaja dibenarkan');
            return;
        }

        const clone = wrapper.children[0].cloneNode(true);
        
        // Reset Inputs
        clone.querySelectorAll('input').forEach(i => {
            if (i.type === 'checkbox') {
                i.checked = false;
            } else {
                i.value = '';
            }
        });

        // Show Remove Button on Cloned
        clone.querySelector('.removeRow').classList.remove('hidden');
        
        // Append
        wrapper.appendChild(clone);
        updateNumbers();
    });

    wrapper.addEventListener('click', e => {
        const removeBtn = e.target.closest('.removeRow');
        if (removeBtn) {
            removeBtn.closest('.tanggungan-item').remove();
            updateNumbers();
        }
    });
</script>
@endsection