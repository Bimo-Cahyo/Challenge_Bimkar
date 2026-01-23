<x-layouts.admin title="Tambah Tipe Tiket">
    <div class="container mx-auto p-10 max-w-xl">

        <h1 class="text-3xl font-semibold mb-6">Tambah Tipe Tiket</h1>

        <form action="{{ route('admin.tipe-tikets.store') }}" method="POST">
            @csrf

            <div class="form-control mb-4">
                <label class="label">
                    <span class="label-text font-semibold">Nama Tipe Tiket</span>
                </label>
                <input type="text" name="nama_tipe"
                       class="input input-bordered w-full"
                       placeholder="Contoh: Reguler / Premium"
                       required>
            </div>

            <div class="flex gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.tipe-tikets.index') }}" class="btn">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</x-layouts.admin>
