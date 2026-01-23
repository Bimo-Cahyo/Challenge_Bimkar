<x-layouts.admin title="Manajemen Tipe Tiket">
    <div class="container mx-auto p-10">

        @if (session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center mb-6">
            <h1 class="text-3xl font-semibold">Manajemen Tipe Tiket</h1>
            <a href="{{ route('admin.tipe-tikets.create') }}"
               class="btn btn-primary ml-auto">
                Tambah Tipe Tiket
            </a>
        </div>

        <div class="overflow-x-auto bg-white rounded-box p-5 shadow">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tipe Tiket</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tipeTikets as $index => $tipe)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $tipe->nama_tipe }}</td>
                            <td>
                                <a href="{{ route('admin.tipe-tikets.edit', $tipe->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.tipe-tikets.destroy', $tipe->id) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-error text-white"
                                        onclick="return confirm('Hapus tipe tiket ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">Belum ada tipe tiket</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
