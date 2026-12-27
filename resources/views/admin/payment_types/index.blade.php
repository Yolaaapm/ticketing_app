<x-layouts.admin title="Manajemen Tipe Pembayaran">
    @if (session('success'))
        <div class="toast toast-bottom toast-center z-50" id="success-toast">
            <div class="alert alert-success shadow-lg">
                <span>{{ session('success') }}</span>
            </div>
        </div>

        <script>
            setTimeout(() => {
                const toast = document.getElementById('success-toast');
                if (toast) {
                    toast.style.transition = 'opacity 0.5s ease';
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 500);
                }
            }, 3000);
        </script>
    @endif

    <div class="container mx-auto p-10">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-semibold">Manajemen Tipe Pembayaran</h1>
            <a href="{{ route('admin.payment-types.create') }}" class="btn btn-primary">
                Tambah Tipe Pembayaran
            </a>
        </div>

        <div class="card bg-base-100 shadow-md">
            <div class="card-body overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Tipe Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($paymentTypes as $index => $paymentType)
                            <tr>
                                <th>{{ $index + 1 }}</th>
                                <td>{{ $paymentType->name }}</td>
                                <td class="flex gap-2">
                                    <a href="{{ route('admin.payment-types.edit', $paymentType) }}"
                                       class="btn btn-sm btn-primary">
                                        Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-error text-white"
                                            onclick="openDeleteModal('{{ route('admin.payment-types.destroy', $paymentType) }}')">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-gray-500 py-6">
                                    Belum ada data tipe pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <dialog id="delete_modal" class="modal">
        <form method="POST" id="deleteForm" class="modal-box">
            @csrf
            @method('DELETE')

            <h3 class="text-lg font-bold mb-4">Hapus Tipe Pembayaran</h3>
            <p class="py-2">Apakah Anda yakin ingin menghapus tipe pembayaran ini?</p>

            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Hapus</button>
                <button class="btn" type="button" onclick="delete_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        function openDeleteModal(url) {
            const form = document.getElementById('deleteForm');
            form.action = url;
            delete_modal.showModal();
        }
    </script>
</x-layouts.admin>
