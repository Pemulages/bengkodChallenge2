<x-layouts.admin title="Manajemen Tipe Pembayaran">
    <div class="max-w-3xl mx-auto py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Daftar Tipe Pembayaran</h1>
            <a href="{{ route('admin.payment-types.create') }}" class="btn btn-primary">+ Tambah Tipe Pembayaran</a>
        </div>
        @if(session('success'))
            <div class="alert alert-success shadow-lg mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">Nama Tipe Pembayaran</th>
                        <th class="px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paymentTypes as $type)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $type->id }}</td>
                        <td class="px-4 py-2">{{ $type->name }}</td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('admin.payment-types.edit', $type->id) }}" class="btn btn-warning btn-xs">Edit</a>
                            <form action="{{ route('admin.payment-types.destroy', $type->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-error btn-xs" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-gray-400">Belum ada data tipe pembayaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
