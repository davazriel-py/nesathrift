@php
    $editing = isset($product);
    $existingImages = $editing ? $product->images : collect();
    $hasLegacyCover = $editing && $existingImages->isEmpty() && !empty($product->image_path);
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

{{-- Judul Barang --}}
<div>
    <label for="title" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
        Judul Barang
    </label>
    <input
        id="title"
        type="text"
        name="title"
        value="{{ old('title', $editing ? $product->title : '') }}"
        required
        maxlength="100"
        placeholder="Contoh: Jaket Harrington Uniqlo Hitam L"
        class="h-11 w-full border bg-white px-3.5 text-sm outline-none transition placeholder:text-neutral-400 dark:bg-black {{ $errors->has('title') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
    >
    @error('title')
        <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

{{-- Kategori, Harga, Kondisi, Lama Pemakaian --}}
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
    <div>
        <label for="category_id" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
            Kategori
        </label>
        <select
            id="category_id"
            name="category_id"
            required
            class="h-11 w-full border bg-white px-3 text-sm outline-none transition dark:bg-black {{ $errors->has('category_id') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
        >
            <option value="">Pilih kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $editing ? $product->category_id : '') == $c->id)>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="price" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
            Harga (Rp)
        </label>
        <div class="flex h-11 w-full items-center border bg-white px-3.5 font-mono text-sm transition dark:bg-black {{ $errors->has('price') ? 'border-red-600 focus-within:border-red-600' : 'border-neutral-300 focus-within:border-ink dark:border-neutral-800 dark:focus-within:border-tag' }}">
            <span class="mr-2 text-xs text-neutral-400">Rp</span>
            <input
                id="price"
                type="number"
                name="price"
                min="0"
                step="500"
                required
                placeholder="75000"
                value="{{ old('price', $editing ? $product->price : '') }}"
                class="w-full min-w-0 bg-transparent outline-none placeholder:text-neutral-400"
            >
        </div>
        @error('price')
            <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="condition" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
            Kondisi
        </label>
        <select
            id="condition"
            name="condition"
            required
            class="h-11 w-full border bg-white px-3 text-sm outline-none transition dark:bg-black {{ $errors->has('condition') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
        >
            @foreach (\App\Models\Product::CONDITIONS as $value => $label)
                <option value="{{ $value }}" @selected(old('condition', $editing ? $product->condition : '') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('condition')
            <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="usage_duration" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
            Lama Pemakaian
        </label>
        <select
            id="usage_duration"
            name="usage_duration"
            required
            class="h-11 w-full border bg-white px-3 text-sm outline-none transition dark:bg-black {{ $errors->has('usage_duration') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
        >
            @php($durations = [
                'Belum pernah dipakai (Baru)' => 'Belum pernah dipakai (Baru)',
                'Kurang dari 1 bulan' => 'Kurang dari 1 bulan',
                '1 - 3 bulan' => '1 - 3 bulan',
                '3 - 6 bulan' => '3 - 6 bulan',
                '6 - 12 bulan' => '6 - 12 bulan',
                'Lebih dari 1 tahun' => 'Lebih dari 1 tahun',
            ])
            <option value="">Pilih lama pemakaian</option>
            @foreach ($durations as $val => $text)
                <option value="{{ $val }}" @selected(old('usage_duration', $editing ? ($product->usage_duration ?? '') : '') === $val)>
                    {{ $text }}
                </option>
            @endforeach
        </select>
        @error('usage_duration')
            <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>
</div>

{{-- Deskripsi & Detail Minus --}}
<div>
    <label for="description" class="mb-2 block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
        Deskripsi & Detail Minus
    </label>
    <textarea
        id="description"
        name="description"
        rows="5"
        required
        maxlength="2000"
        placeholder="Jelaskan ukuran (P x L), bahan, kelengkapan, lokasi COD kampus, serta minus/noda jika ada..."
        class="w-full border bg-white p-3.5 text-sm leading-relaxed outline-none transition placeholder:text-neutral-400 dark:bg-black {{ $errors->has('description') ? 'border-red-600 focus:border-red-600' : 'border-neutral-300 focus:border-ink dark:border-neutral-800 dark:focus:border-tag' }}"
    >{{ old('description', $editing ? $product->description : '') }}</textarea>
    @error('description')
        <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

{{-- Foto Barang (Maksimal 5 Foto + Pangkas + Hapus) --}}
<div id="multiPhotoManager">
    <div class="mb-2 flex items-center justify-between gap-2">
        <label class="block font-mono text-[11px] font-semibold uppercase tracking-[.18em] text-neutral-500">
            Foto Barang <span class="font-normal normal-case text-neutral-400">(Maks. 5 foto · Pangkas otomatis 1:1)</span>
        </label>
        <span id="photoCounter" class="font-mono text-xs font-semibold text-ink dark:text-tag">
            0 / 5 Foto
        </span>
    </div>

    {{-- Hidden inputs untuk file hasil crop & ID foto lama yang dihapus --}}
    <input id="photoPicker" type="file" accept="image/jpeg,image/png,image/webp" multiple class="hidden">
    <input id="imagesInput" type="file" name="images[]" multiple class="hidden">
    <div id="deletedInputsContainer"></div>

    {{-- Grid Preview Foto (Foto Lama + Foto Baru) --}}
    <div id="photoGrid" class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5">
        {{-- Foto yang sudah tersimpan di database (Mode Edit) --}}
        @foreach ($existingImages as $img)
            <div class="photo-card existing-photo-card group relative aspect-square border border-ink bg-stone-200 dark:border-neutral-700 dark:bg-neutral-900" data-existing-id="{{ $img->id }}">
                <img src="{{ $img->image_url }}" alt="Foto barang" class="h-full w-full object-cover">

                <span class="cover-badge hidden absolute left-0 top-0 bg-ink px-2 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-white dark:bg-tag dark:text-black">
                    Sampul
                </span>

                <button
                    type="button"
                    onclick="removeExistingPhoto({{ $img->id }}, this)"
                    title="Hapus foto"
                    class="absolute right-1.5 top-1.5 inline-flex h-7 items-center gap-1 border border-red-600 bg-red-600 px-2 font-mono text-[10px] font-semibold uppercase tracking-wider text-white transition hover:bg-red-700"
                >
                    Hapus
                </button>
            </div>
        @endforeach

        {{-- Fallback untuk produk lama yang belum pindah ke tabel product_images --}}
        @if ($hasLegacyCover)
            <div class="photo-card legacy-photo-card group relative aspect-square border border-ink bg-stone-200 dark:border-neutral-700 dark:bg-neutral-900">
                <img src="{{ $product->image_url }}" alt="Foto sampul" class="h-full w-full object-cover">

                <span class="cover-badge hidden absolute left-0 top-0 bg-ink px-2 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-white dark:bg-tag dark:text-black">
                    Sampul
                </span>

                <button
                    type="button"
                    onclick="removeLegacyCover(this)"
                    title="Hapus foto"
                    class="absolute right-1.5 top-1.5 inline-flex h-7 items-center gap-1 border border-red-600 bg-red-600 px-2 font-mono text-[10px] font-semibold uppercase tracking-wider text-white transition hover:bg-red-700"
                >
                    Hapus
                </button>
            </div>
        @endif

        {{-- Container untuk preview foto baru hasil crop --}}
        <div id="newPhotosContainer" class="contents"></div>

        {{-- Tombol Tambah Foto --}}
        <button
            type="button"
            id="addPhotoBtn"
            onclick="document.getElementById('photoPicker').click()"
            class="flex aspect-square flex-col items-center justify-center gap-2 border border-dashed border-neutral-400 bg-bone/60 p-3 text-center transition hover:border-ink hover:bg-tag/15 dark:border-neutral-700 dark:bg-neutral-900/60 dark:hover:border-tag"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-neutral-600 dark:text-neutral-300">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            <span class="font-mono text-[11px] font-semibold uppercase tracking-wider">
                Tambah Foto
            </span>
            <span class="font-mono text-[10px] text-neutral-500">
                JPG/PNG/WEBP
            </span>
        </button>
    </div>

    <p id="photoClientError" class="mt-2 hidden font-mono text-[11px] text-red-600 dark:text-red-400"></p>

    @error('images')
        <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
    @error('images.*')
        <p class="mt-1.5 font-mono text-[11px] text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

{{-- Modal Pangkas Foto (Cropper) --}}
<div id="cropModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4">
    <div class="flex max-h-[92vh] w-full max-w-lg flex-col border border-ink bg-white dark:border-neutral-700 dark:bg-neutral-950">
        <div class="flex items-center justify-between border-b border-ink px-5 py-3.5 dark:border-neutral-700">
            <div>
                <p class="font-mono text-[10px] uppercase tracking-[.2em] text-neutral-500">
                    Sesuaikan Area Tampil
                </p>
                <h3 id="cropModalTitle" class="text-lg font-black uppercase leading-none tracking-tight [font-stretch:75%]">
                    Pangkas Foto
                </h3>
            </div>
            <button
                type="button"
                onclick="skipCurrentCrop()"
                aria-label="Tutup pangkas foto"
                class="text-neutral-500 transition hover:text-ink dark:hover:text-white"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="relative h-80 w-full bg-neutral-900 sm:h-96">
            <img id="cropImageTarget" src="" alt="Area pangkas" class="block max-h-full max-w-full">
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-dashed border-neutral-300 px-5 py-3 font-mono text-xs dark:border-neutral-800">
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    onclick="if(cropperInstance) cropperInstance.rotate(-90)"
                    class="inline-flex h-8 items-center border border-neutral-300 px-2.5 font-semibold uppercase tracking-wider hover:border-ink dark:border-neutral-700 dark:hover:border-white"
                >
                    Putar Kiri
                </button>
                <button
                    type="button"
                    onclick="if(cropperInstance) cropperInstance.rotate(90)"
                    class="inline-flex h-8 items-center border border-neutral-300 px-2.5 font-semibold uppercase tracking-wider hover:border-ink dark:border-neutral-700 dark:hover:border-white"
                >
                    Putar Kanan
                </button>
                <button
                    type="button"
                    onclick="if(cropperInstance) cropperInstance.reset()"
                    class="inline-flex h-8 items-center border border-neutral-300 px-2.5 font-semibold uppercase tracking-wider hover:border-ink dark:border-neutral-700 dark:hover:border-white"
                >
                    Reset
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 border-t border-ink px-5 py-3.5 font-mono text-xs dark:border-neutral-700">
            <button
                type="button"
                onclick="skipCurrentCrop()"
                class="inline-flex h-10 items-center justify-center border border-neutral-300 font-semibold uppercase tracking-wider text-neutral-700 transition hover:border-ink hover:text-ink dark:border-neutral-700 dark:text-neutral-300 dark:hover:border-white dark:hover:text-white"
            >
                Batal / Lewati
            </button>
            <button
                type="button"
                onclick="confirmCurrentCrop()"
                class="inline-flex h-10 items-center justify-center bg-ink font-semibold uppercase tracking-wider text-white transition hover:opacity-90 dark:bg-tag dark:text-black"
            >
                Pangkas & Gunakan
            </button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    const MAX_PHOTOS = 5;
    let newCroppedPhotos = []; // Array of { file: File, url: string }
    let cropQueue = [];
    let cropTotalBatch = 0;
    let cropProcessedBatch = 0;
    let cropperInstance = null;

    function getExistingCount() {
        return document.querySelectorAll('#photoGrid .existing-photo-card, #photoGrid .legacy-photo-card').length;
    }

    function getTotalPhotoCount() {
        return getExistingCount() + newCroppedPhotos.length;
    }

    function showPhotoError(msg) {
        const el = document.getElementById('photoClientError');
        if (!msg) {
            el.textContent = '';
            el.classList.add('hidden');
            return;
        }
        el.textContent = msg;
        el.classList.remove('hidden');
    }

    function updatePhotoUI() {
        const total = getTotalPhotoCount();
        document.getElementById('photoCounter').textContent = `${total} / ${MAX_PHOTOS} Foto`;

        const addBtn = document.getElementById('addPhotoBtn');
        if (total >= MAX_PHOTOS) {
            addBtn.classList.add('hidden');
        } else {
            addBtn.classList.remove('hidden');
        }

        // Tandai foto pertama di grid sebagai SAMPUL
        const allCards = document.querySelectorAll('#photoGrid .photo-card');
        allCards.forEach((card, index) => {
            const badge = card.querySelector('.cover-badge');
            if (badge) {
                if (index === 0) {
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            }
        });
    }

    function syncFileInput() {
        const dt = new DataTransfer();
        newCroppedPhotos.forEach(item => dt.items.add(item.file));
        document.getElementById('imagesInput').files = dt.files;
    }

    function renderNewPhotos() {
        const container = document.getElementById('newPhotosContainer');
        container.innerHTML = '';

        newCroppedPhotos.forEach((item, idx) => {
            const card = document.createElement('div');
            card.className = 'photo-card new-photo-card group relative aspect-square border border-ink bg-stone-200 dark:border-neutral-700 dark:bg-neutral-900';
            card.innerHTML = `
                <img src="${item.url}" alt="Pratinjau foto baru" class="h-full w-full object-cover">
                <span class="cover-badge hidden absolute left-0 top-0 bg-ink px-2 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-white dark:bg-tag dark:text-black">
                    Sampul
                </span>
                <span class="absolute bottom-1.5 left-1.5 bg-tag px-1.5 py-0.5 font-mono text-[9px] font-bold uppercase tracking-wider text-black">
                    Baru
                </span>
                <button
                    type="button"
                    onclick="removeNewPhoto(${idx})"
                    title="Hapus foto"
                    class="absolute right-1.5 top-1.5 inline-flex h-7 items-center gap-1 border border-red-600 bg-red-600 px-2 font-mono text-[10px] font-semibold uppercase tracking-wider text-white transition hover:bg-red-700"
                >
                    Hapus
                </button>
            `;
            container.appendChild(card);
        });

        syncFileInput();
        updatePhotoUI();
    }

    function removeNewPhoto(index) {
        URL.revokeObjectURL(newCroppedPhotos[index].url);
        newCroppedPhotos.splice(index, 1);
        showPhotoError('');
        renderNewPhotos();
    }

    function removeExistingPhoto(imageId, btnEl) {
        const card = btnEl.closest('.existing-photo-card');
        if (card) card.remove();

        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'deleted_images[]';
        hiddenInput.value = imageId;
        document.getElementById('deletedInputsContainer').appendChild(hiddenInput);

        showPhotoError('');
        updatePhotoUI();
    }

    function removeLegacyCover(btnEl) {
        const card = btnEl.closest('.legacy-photo-card');
        if (card) card.remove();

        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'delete_legacy_cover';
        hiddenInput.value = '1';
        document.getElementById('deletedInputsContainer').appendChild(hiddenInput);

        showPhotoError('');
        updatePhotoUI();
    }

    function openNextCrop() {
        if (cropperInstance) {
            cropperInstance.destroy();
            cropperInstance = null;
        }

        if (cropQueue.length === 0) {
            document.getElementById('cropModal').classList.add('hidden');
            document.getElementById('cropModal').classList.remove('flex');
            document.getElementById('photoPicker').value = '';
            return;
        }

        cropProcessedBatch++;
        const file = cropQueue.shift();
        const titleEl = document.getElementById('cropModalTitle');
        titleEl.textContent = cropTotalBatch > 1
            ? `Pangkas Foto (${cropProcessedBatch} / ${cropTotalBatch})`
            : 'Pangkas Foto';

        const imgEl = document.getElementById('cropImageTarget');
        const tempUrl = URL.createObjectURL(file);
        imgEl.src = tempUrl;

        const modal = document.getElementById('cropModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        imgEl.onload = function () {
            cropperInstance = new Cropper(imgEl, {
                aspectRatio: 1,
                viewMode: 1,
                autoCropArea: 0.92,
                responsive: true,
                background: false,
            });
        };
    }

    function skipCurrentCrop() {
        openNextCrop();
    }

    function confirmCurrentCrop() {
        if (!cropperInstance) return;

        const canvas = cropperInstance.getCroppedCanvas({
            width: 1080,
            height: 1080,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });

        canvas.toBlob(function (blob) {
            if (blob) {
                const fileName = `nesathrift-${Date.now()}-${Math.floor(Math.random() * 1000)}.jpg`;
                const croppedFile = new File([blob], fileName, { type: 'image/jpeg' });
                const previewUrl = URL.createObjectURL(croppedFile);

                newCroppedPhotos.push({ file: croppedFile, url: previewUrl });
                renderNewPhotos();
            }
            openNextCrop();
        }, 'image/jpeg', 0.9);
    }

    document.getElementById('photoPicker').addEventListener('change', function () {
        const files = Array.from(this.files || []);
        if (!files.length) return;

        const remaining = MAX_PHOTOS - getTotalPhotoCount();
        if (remaining <= 0) {
            showPhotoError('Maksimal 5 foto per barang. Hapus salah satu foto terlebih dahulu.');
            this.value = '';
            return;
        }

        if (files.length > remaining) {
            showPhotoError(`Hanya ${remaining} foto pertama yang diproses karena batas maksimal 5 foto.`);
        } else {
            showPhotoError('');
        }

        cropQueue = files.slice(0, remaining);
        cropTotalBatch = cropQueue.length;
        cropProcessedBatch = 0;
        openNextCrop();
    });

    // Validasi minimal 1 foto saat form disubmit
    document.getElementById('multiPhotoManager').closest('form')?.addEventListener('submit', function (e) {
        if (getTotalPhotoCount() < 1) {
            e.preventDefault();
            showPhotoError('Minimal unggah 1 foto barang sebelum menyimpan.');
            document.getElementById('multiPhotoManager').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    // Inisialisasi saat halaman dimuat
    updatePhotoUI();
</script>