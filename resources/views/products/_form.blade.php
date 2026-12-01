@php($editing = isset($product))

<div>
    <label class="block text-sm font-medium mb-1">Judul Barang</label>
    <input type="text" name="title" value="{{ old('title', $editing ? $product->title : '') }}" required maxlength="100"
           placeholder="Contoh: Baju Lorem"
           class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Kategori</label>
        <select name="category_id" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $editing ? $product->category_id : '') == $c->id)>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Harga (Rp)</label>
        <input type="number" name="price" min="0" step="500" required
               placeholder="Contoh: 75000"
               value="{{ old('price', $editing ? $product->price : '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        @error('price') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Kondisi</label>
        <select name="condition" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            @foreach (\App\Models\Product::CONDITIONS as $value => $label)
                <option value="{{ $value }}" @selected(old('condition', $editing ? $product->condition : '') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('condition') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Lama Pemakaian</label>
        <select name="usage_duration" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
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
        @error('usage_duration') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div>
    <label class="block text-sm font-medium mb-1">Deskripsi & Detail Minus</label>
    <textarea name="description" rows="5" required maxlength="2000"
              placeholder="Jelaskan ukuran (P x L), bahan, kelengkapan, serta minus/noda jika ada..."
              class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $editing ? $product->description : '') }}</textarea>
    @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium mb-1">
        Foto Barang <span class="text-slate-400 font-normal">(JPG/PNG/WEBP, maks 2 MB)</span>
    </label>

    <img id="preview" src="{{ $editing ? $product->image_url : '' }}" alt="Pratinjau"
         class="{{ $editing ? '' : 'hidden' }} w-40 h-40 rounded-lg object-cover mb-2 bg-slate-200">

    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" {{ $editing ? '' : 'required' }}
           onchange="const f=this.files[0]; if(f){const p=document.getElementById('preview'); p.src=URL.createObjectURL(f); p.classList.remove('hidden');}"
           class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-blue-700">
    @if ($editing) <p class="text-xs text-slate-500 mt-1">Kosongkan jika tidak ingin mengganti foto.</p> @endif
    @error('image') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>