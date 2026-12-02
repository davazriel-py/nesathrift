<div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 transition-opacity" style="backdrop-filter: blur(4px);">
    <div id="deleteModalBox" style="max-width: 340px; width: 100%;" class="scale-95 opacity-0 rounded-2xl bg-white p-5 shadow-2xl transition-all duration-200">
        <!-- Ikon Peringatan -->
        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-red-100 text-red-600">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
            </svg>
        </div>

        <!-- Teks Konfirmasi -->
        <div class="mt-3 text-center">
            <h3 class="text-base font-semibold text-slate-900">Hapus Barang?</h3>
            <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                Yakin ingin menghapus <span id="deleteProductName" class="font-semibold text-slate-900">barang ini</span>? Tindakan ini tidak bisa dibatalkan.
            </p>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-5 flex items-center justify-center gap-2.5">
            <button type="button" onclick="closeDeleteModal()"
                    class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                Batal
            </button>
            <form id="deleteModalForm" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full rounded-lg bg-red-600 px-3 py-2 text-xs font-medium text-white hover:bg-red-700 shadow-sm transition">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(actionUrl, productName = 'barang ini') {
        const modal = document.getElementById('deleteModal');
        const box = document.getElementById('deleteModalBox');
        const form = document.getElementById('deleteModalForm');
        const nameEl = document.getElementById('deleteProductName');

        form.action = actionUrl;
        nameEl.textContent = `"${productName}"`;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            box.classList.remove('scale-95', 'opacity-0');
            box.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        const box = document.getElementById('deleteModalBox');

        box.classList.remove('scale-100', 'opacity-100');
        box.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 150);
    }

    document.getElementById('deleteModal')?.addEventListener('click', function (e) {
        if (e.target === this) closeDeleteModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeDeleteModal();
    });
</script>