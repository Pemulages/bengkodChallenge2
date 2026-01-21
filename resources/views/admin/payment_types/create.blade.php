<x-layouts.admin title="Tambah Tipe Pembayaran">
    <div class="max-w-lg mx-auto py-8">
        <div class="bg-white rounded-lg shadow p-8">
            <h1 class="text-xl font-bold mb-6">Tambah Tipe Pembayaran</h1>
            <form action="{{ route('admin.payment-types.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="block font-medium mb-1">Nama Tipe Pembayaran</label>
                    <input type="text" name="name" id="name" class="input input-bordered w-full" required value="{{ old('name') }}">
                    @error('name')
                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.payment-types.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
