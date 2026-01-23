<x-layouts.admin title="Detail Event">
    <div class="container mx-auto p-10">

        {{-- Alert Success --}}
        @if (session('success'))
            <div class="toast toast-bottom toast-center z-50">
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                </div>
            </div>

            <script>
                setTimeout(() => {
                    document.querySelector('.toast')?.remove()
                }, 3000)
            </script>
        @endif

        {{-- ================= DETAIL EVENT ================= --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-2xl mb-6">Detail Event</h2>

                <form class="space-y-4">
                    <!-- Judul -->
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Judul Event</span></label>
                        <input type="text" class="input input-bordered w-full" value="{{ $event->judul }}" disabled>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Deskripsi</span></label>
                        <textarea class="textarea textarea-bordered h-24 w-full" disabled>{{ $event->deskripsi }}</textarea>
                    </div>

                    <!-- Tanggal -->
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Tanggal & Waktu</span></label>
                        <input type="datetime-local" class="input input-bordered w-full"
                            value="{{ $event->tanggal_waktu->format('Y-m-d\TH:i') }}" disabled>
                    </div>

                    <!-- Lokasi -->
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Lokasi</span></label>
                        <input type="text" class="input input-bordered w-full" value="{{ $event->lokasi }}" disabled>
                    </div>

                    <!-- Kategori -->
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Kategori</span></label>
                        <select class="select select-bordered w-full" disabled>
                            @foreach ($categories as $category)
                                <option {{ $category->id == $event->kategori_id ? 'selected' : '' }}>
                                    {{ $category->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Gambar -->
                    @if ($event->gambar)
                        <div class="form-control">
                            <label class="label"><span class="label-text font-semibold">Gambar Event</span></label>
                            <img src="{{ asset('images/events/' . $event->gambar) }}"
                                class="max-w-sm rounded-lg shadow">
                        </div>
                    @endif
                </form>
            </div>
        </div>

        {{-- ================= LIST TICKET ================= --}}
        <div class="mt-10">
            <div class="flex items-center mb-4">
                <h1 class="text-3xl font-semibold">List Ticket</h1>
                <button onclick="add_ticket_modal.showModal()" class="btn btn-primary ml-auto">
                    Tambah Ticket
                </button>
            </div>

            <div class="overflow-x-auto bg-white rounded-box p-5 shadow">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tipe Ticket</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tickets as $index => $ticket)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $ticket->tipeTiket->nama_tipe }}</td>
                                <td>Rp {{ number_format($ticket->harga, 0, ',', '.') }}</td>
                                <td>{{ $ticket->stok }}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning"
                                        onclick="openEditModal(this)"
                                        data-id="{{ $ticket->id }}"
                                        data-tipe-id="{{ $ticket->tipe_tiket_id }}"
                                        data-harga="{{ $ticket->harga }}"
                                        data-stok="{{ $ticket->stok }}">
                                        Edit
                                    </button>

                                    <button class="btn btn-sm btn-error text-white"
                                        onclick="openDeleteModal(this)"
                                        data-id="{{ $ticket->id }}">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada ticket</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ================= MODAL TAMBAH ================= --}}
    <dialog id="add_ticket_modal" class="modal">
        <form method="POST" action="{{ route('admin.tickets.store') }}" class="modal-box">
            @csrf
            <h3 class="text-lg font-bold mb-4">Tambah Ticket</h3>

            <input type="hidden" name="event_id" value="{{ $event->id }}">

            <div class="form-control mb-4">
                <label class="label">Tipe Ticket</label>
                <select name="tipe_tiket_id" class="select select-bordered" required>
                    <option value="" disabled selected>Pilih Tipe</option>
                    @foreach ($tipeTikets as $tipe)
                        <option value="{{ $tipe->id }}">{{ $tipe->nama_tipe }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-control mb-4">
                <label class="label">Harga</label>
                <input type="number" name="harga" class="input input-bordered" required>
            </div>

            <div class="form-control mb-4">
                <label class="label">Stok</label>
                <input type="number" name="stok" class="input input-bordered" required>
            </div>

            <div class="modal-action">
                <button class="btn btn-primary">Tambah</button>
                <button class="btn" type="reset" onclick="add_ticket_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    {{-- ================= MODAL EDIT ================= --}}
    <dialog id="edit_ticket_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('PUT')

            <h3 class="text-lg font-bold mb-4">Edit Ticket</h3>

            <div class="form-control mb-4">
                <label class="label">Tipe Ticket</label>
                <select name="tipe_tiket_id" id="edit_tipe_tiket_id"
                    class="select select-bordered" required>
                    @foreach ($tipeTikets as $tipe)
                        <option value="{{ $tipe->id }}">{{ $tipe->nama_tipe }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-control mb-4">
                <label class="label">Harga</label>
                <input type="number" name="harga" id="edit_harga"
                    class="input input-bordered" required>
            </div>

            <div class="form-control mb-4">
                <label class="label">Stok</label>
                <input type="number" name="stok" id="edit_stok"
                    class="input input-bordered" required>
            </div>

            <div class="modal-action">
                <button class="btn btn-primary">Simpan</button>
                <button class="btn" type="reset" onclick="edit_ticket_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    {{-- ================= MODAL DELETE ================= --}}
    <dialog id="delete_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')

            <h3 class="text-lg font-bold mb-4">Hapus Ticket</h3>
            <p>Apakah yakin ingin menghapus ticket ini?</p>

            <div class="modal-action">
                <button class="btn btn-error text-white">Hapus</button>
                <button class="btn" type="reset" onclick="delete_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    {{-- ================= SCRIPT ================= --}}
    <script>
        function openEditModal(button) {
            const id = button.dataset.id;
            const tipeId = button.dataset.tipeId;
            const harga = button.dataset.harga;
            const stok = button.dataset.stok;

            const form = document.querySelector('#edit_ticket_modal form');
            form.action = `/admin/tickets/${id}`;

            document.getElementById('edit_tipe_tiket_id').value = tipeId;
            document.getElementById('edit_harga').value = harga;
            document.getElementById('edit_stok').value = stok;

            edit_ticket_modal.showModal();
        }

        function openDeleteModal(button) {
            const id = button.dataset.id;
            const form = document.querySelector('#delete_modal form');
            form.action = `/admin/tickets/${id}`;
            delete_modal.showModal();
        }
    </script>
</x-layouts.admin>
