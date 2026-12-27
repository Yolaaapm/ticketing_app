<x-layouts.admin title="Tambah Tipe Pembayaran">
    <div class="container mx-auto p-10 max-w-2xl">
        <div class="mb-6">
            <h1 class="text-3xl font-semibold">Tambah Tipe Pembayaran</h1>
            <p class="text-gray-500 text-sm mt-1">Contoh: Transfer Bank, E-Wallet, Cash</p>
        </div>

        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <form action="{{ route('admin.payment-types.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Nama Tipe Pembayaran</span>
                        </label>
                        <select
                            name="name"
                            class="select select-bordered w-full @error('name') select-error @enderror"
                            required
                        >
                            <option value="" disabled {{ old('name') ? '' : 'selected' }}>-- Pilih Tipe Pembayaran --</option>
                            <option value="Transfer Bank" {{ old('name') == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="E-Wallet" {{ old('name') == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                            <option value="Cash" {{ old('name') == 'Cash' ? 'selected' : '' }}>Cash</option>
                            <option value="QRIS" {{ old('name') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                            <option value="Kartu Kredit / Debit" {{ old('name') == 'Kartu Kredit / Debit' ? 'selected' : '' }}>Kartu Kredit / Debit</option>
                        </select>
                        @error('name')
                            <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <a href="{{ route('admin.payment-types.index') }}" class="btn btn-ghost">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>
