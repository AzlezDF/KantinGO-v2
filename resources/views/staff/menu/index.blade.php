@extends('layouts.staff')

@section('title', 'Kelola Menu — Staff')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-black">Kelola Menu</h1>
        <p class="mt-1 text-sm text-[#85877D]">Tambah, ubah, atau hapus produk kantin.</p>
    </div>
    <button onclick="document.getElementById('modal-add').classList.remove('hidden')"
        class="rounded-xl bg-[#E34B1B] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#C93D14]">
        + Tambah produk
    </button>
</div>

<div class="overflow-hidden rounded-2xl border border-[#EAE7DF] bg-white">
    <table class="w-full text-sm">
        <thead class="border-b border-[#EAE7DF] bg-[#FAF9F5]">
            <tr>
                <th class="px-5 py-3 text-left text-[10px] font-extrabold tracking-widest text-[#85877D]">PRODUK</th>
                <th class="px-5 py-3 text-left text-[10px] font-extrabold tracking-widest text-[#85877D]">KATEGORI</th>
                <th class="px-5 py-3 text-left text-[10px] font-extrabold tracking-widest text-[#85877D]">HARGA</th>
                <th class="px-5 py-3 text-left text-[10px] font-extrabold tracking-widest text-[#85877D]">STOK</th>
                <th class="px-5 py-3 text-left text-[10px] font-extrabold tracking-widest text-[#85877D]">STATUS</th>
                <th class="px-5 py-3 text-right text-[10px] font-extrabold tracking-widest text-[#85877D]">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#F0EEE8]">
            @forelse($products as $product)
            <tr class="hover:bg-[#FAF9F5]">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <div class="size-10 shrink-0 overflow-hidden rounded-lg bg-[#F6EEDC]">
                            @if($product->imageUrl())
                                <img src="{{ $product->imageUrl() }}" class="size-full object-cover" />
                            @else
                                <div class="grid size-full place-items-center text-xl">🥗</div>
                            @endif
                        </div>
                        <div>
                            <p class="font-bold">{{ $product->name }}</p>
                            <p class="text-xs text-[#85877D]">{{ Str::limit($product->description, 40) }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3 text-[#85877D]">{{ $product->category->name }}</td>
                <td class="px-5 py-3 font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td class="px-5 py-3">
                    <span class="{{ $product->stock > 5 ? 'text-[#397A4B]' : ($product->stock > 0 ? 'text-orange-500' : 'text-[#D83D32]') }} font-semibold">
                        {{ $product->stock }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $product->is_available ? 'bg-[#EEF1E7] text-[#397A4B]' : 'bg-[#FCECE6] text-[#D83D32]' }}">
                        {{ $product->is_available ? 'Tersedia' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-5 py-3 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <button onclick="openEdit({{ json_encode($product) }})"
                            class="rounded-lg border border-[#EAE7DF] px-3 py-1.5 text-xs font-semibold text-[#72756b] transition hover:border-[#E34B1B]/40 hover:text-[#E34B1B]">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('staff.menu.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg border border-[#D83D32]/20 px-3 py-1.5 text-xs font-semibold text-[#D83D32] transition hover:bg-[#FCECE6]">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-[#85877D]">Belum ada produk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Add Modal --}}
<div id="modal-add" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-[#EAE7DF] px-6 py-4">
            <h2 class="font-black">Tambah Produk</h2>
            <button onclick="document.getElementById('modal-add').classList.add('hidden')" class="text-[#85877D] hover:text-[#252920]">✕</button>
        </div>
        <form method="POST" action="{{ route('staff.menu.store') }}" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div class="grid gap-2">
                <label class="text-sm font-semibold">Nama produk</label>
                <input name="name" required class="h-11 rounded-xl border border-[#EAE7DF] px-4 text-sm outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10" />
            </div>
            <div class="grid gap-2">
                <label class="text-sm font-semibold">Kategori</label>
                <select name="category_id" required class="h-11 rounded-xl border border-[#EAE7DF] px-4 text-sm outline-none focus:border-[#E34B1B]/50">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid gap-2">
                <label class="text-sm font-semibold">Deskripsi</label>
                <textarea name="description" rows="2" class="rounded-xl border border-[#EAE7DF] px-4 py-2.5 text-sm outline-none focus:border-[#E34B1B]/50 resize-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="grid gap-2">
                    <label class="text-sm font-semibold">Harga (Rp)</label>
                    <input name="price" type="number" min="500" required class="h-11 rounded-xl border border-[#EAE7DF] px-4 text-sm outline-none focus:border-[#E34B1B]/50" />
                </div>
                <div class="grid gap-2">
                    <label class="text-sm font-semibold">Stok</label>
                    <input name="stock" type="number" min="0" value="0" required class="h-11 rounded-xl border border-[#EAE7DF] px-4 text-sm outline-none focus:border-[#E34B1B]/50" />
                </div>
            </div>
            <div class="grid gap-2">
                <label class="text-sm font-semibold">Foto (opsional)</label>
                <input name="image" type="file" accept="image/*" class="rounded-xl border border-[#EAE7DF] px-4 py-2.5 text-sm" />
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 h-11 rounded-xl bg-[#E34B1B] font-bold text-white hover:bg-[#C93D14]">Simpan</button>
                <button type="button" onclick="document.getElementById('modal-add').classList.add('hidden')" class="flex-1 h-11 rounded-xl border border-[#EAE7DF] font-semibold text-[#72756b]">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div id="modal-edit" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-[#EAE7DF] px-6 py-4">
            <h2 class="font-black">Edit Produk</h2>
            <button onclick="document.getElementById('modal-edit').classList.add('hidden')" class="text-[#85877D] hover:text-[#252920]">✕</button>
        </div>
        <form id="edit-form" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf @method('PATCH')
            <div class="grid gap-2">
                <label class="text-sm font-semibold">Nama produk</label>
                <input name="name" id="edit-name" required class="h-11 rounded-xl border border-[#EAE7DF] px-4 text-sm outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10" />
            </div>
            <div class="grid gap-2">
                <label class="text-sm font-semibold">Kategori</label>
                <select name="category_id" id="edit-category" required class="h-11 rounded-xl border border-[#EAE7DF] px-4 text-sm outline-none focus:border-[#E34B1B]/50">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid gap-2">
                <label class="text-sm font-semibold">Deskripsi</label>
                <textarea name="description" id="edit-desc" rows="2" class="rounded-xl border border-[#EAE7DF] px-4 py-2.5 text-sm outline-none focus:border-[#E34B1B]/50 resize-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="grid gap-2">
                    <label class="text-sm font-semibold">Harga (Rp)</label>
                    <input name="price" id="edit-price" type="number" min="500" required class="h-11 rounded-xl border border-[#EAE7DF] px-4 text-sm outline-none focus:border-[#E34B1B]/50" />
                </div>
                <div class="grid gap-2">
                    <label class="text-sm font-semibold">Stok</label>
                    <input name="stock" id="edit-stock" type="number" min="0" required class="h-11 rounded-xl border border-[#EAE7DF] px-4 text-sm outline-none focus:border-[#E34B1B]/50" />
                </div>
            </div>
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_available" id="edit-available" value="1" class="rounded accent-[#E34B1B]" />
                <label for="edit-available" class="text-sm font-semibold">Tersedia untuk dipesan</label>
            </div>
            <div class="grid gap-2">
                <label class="text-sm font-semibold">Foto baru (opsional)</label>
                <input name="image" type="file" accept="image/*" class="rounded-xl border border-[#EAE7DF] px-4 py-2.5 text-sm" />
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 h-11 rounded-xl bg-[#E34B1B] font-bold text-white hover:bg-[#C93D14]">Simpan perubahan</button>
                <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')" class="flex-1 h-11 rounded-xl border border-[#EAE7DF] font-semibold text-[#72756b]">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEdit(product) {
    document.getElementById('edit-form').action = `/staff/menu/${product.id}`;
    document.getElementById('edit-name').value = product.name;
    document.getElementById('edit-category').value = product.category_id;
    document.getElementById('edit-desc').value = product.description || '';
    document.getElementById('edit-price').value = product.price;
    document.getElementById('edit-stock').value = product.stock;
    document.getElementById('edit-available').checked = product.is_available;
    document.getElementById('modal-edit').classList.remove('hidden');
}
</script>
@endsection
