<x-layouts.admin title="Manajemen Tipe Pembayaran">

<div class="container mx-auto p-10">
    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    <div class="flex mb-4">
        <h1 class="text-2xl font-bold">Tipe Pembayaran</h1>
        <button class="btn btn-primary ml-auto" onclick="add_modal.showModal()">Tambah</button>
    </div>

    <table class="table bg-white">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($tipePembayarans as $index => $tipe)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $tipe->nama }}</td>
                <td>
                    <button class="btn btn-sm btn-primary"
                        onclick="editModal({{ $tipe->id }}, '{{ $tipe->nama }}')">Edit</button>

                    <form action="{{ route('admin.tipe-pembayaran.destroy', $tipe->id) }}"
                          method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-error"
                            onclick="return confirm('Hapus data?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<dialog id="add_modal" class="modal">
    <form method="POST" action="{{ route('admin.tipe-pembayaran.store') }}" class="modal-box">
        @csrf
        <h3 class="font-bold text-lg mb-4">Tambah Tipe Pembayaran</h3>
        <input name="nama" class="input input-bordered w-full" placeholder="Contoh: Transfer Bank" required>
        <div class="modal-action">
            <button class="btn btn-primary">Simpan</button>
            <button type="button" class="btn" onclick="add_modal.close()">Batal</button>
        </div>
    </form>
</dialog>

<!-- Edit Modal -->
<dialog id="edit_modal" class="modal">
    <form method="POST" id="editForm" class="modal-box">
        @csrf @method('PUT')
        <h3 class="font-bold text-lg mb-4">Edit Tipe Pembayaran</h3>
        <input name="nama" id="editNama" class="input input-bordered w-full" required>
        <div class="modal-action">
            <button class="btn btn-primary">Update</button>
            <button type="button" class="btn" onclick="edit_modal.close()">Batal</button>
        </div>
    </form>
</dialog>

<script>
function editModal(id, nama) {
    document.getElementById('editNama').value = nama;
    document.getElementById('editForm').action = `/admin/tipe-pembayaran/${id}`;
    edit_modal.showModal();
}
</script>

</x-layouts.admin>
