<div
    id="deleteModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4 transition-opacity"
>
    <div
        id="deleteModalBox"
        class="w-full max-w-sm scale-95 border border-ink bg-white p-6 opacity-0 transition-all duration-200 dark:border-neutral-700 dark:bg-neutral-950"
    >
        <div class="flex items-center justify-between border-b border-ink pb-3 dark:border-neutral-700">
            <span class="bg-red-600 px-2 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-widest text-white">
                Peringatan
            </span>
            <button
                type="button"
                onclick="closeDeleteModal()"
                aria-label="Tutup modal"
                class="text-neutral-500 transition hover:text-ink dark:hover:text-white"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="mt-4">
            <h3 class="text-2xl font-black uppercase leading-none tracking-tight [font-stretch:75%]">
                Hapus Barang?
            </h3>
            <p class="mt-2.5 text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">
                Yakin ingin menghapus <span id="deleteProductName" class="font-mono font-semibold text-ink dark:text-tag">barang ini</span>? Tindakan ini tidak bisa dibatalkan.
            </p>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-3 border-t border-dashed border-neutral-300 pt-4 font-mono text-xs dark:border-neutral-800">
            <button
                type="button"
                onclick="closeDeleteModal()"
                class="inline-flex h-10 items-center justify-center border border-neutral-300 font-semibold uppercase tracking-wider text-neutral-700 transition hover:border-ink hover:text-ink dark:border-neutral-700 dark:text-neutral-300 dark:hover:border-white dark:hover:text-white"
            >
                Batal
            </button>

            <form id="deleteModalForm" method="POST">
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="inline-flex h-10 w-full items-center justify-center bg-red-600 font-semibold uppercase tracking-wider text-white transition hover:bg-red-700"
                >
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