<x-layouts.admin title="Edit Tipe Pembayaran">
    <div class="container mx-auto p-10 max-w-2xl">
        <div class="mb-6">
            <h1 class="text-3xl font-semibold">Edit Tipe Pembayaran</h1>
        </div>

        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <form action="{{ route('admin.payment-types.update', $paymentType) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Nama Tipe Pembayaran</span>
                        </label>
                        <select
                            name="name"
                            class="select select-bordered w-full @error('name') select-error @enderror"
                            required
                        >
                            <option value="" disabled>-- Pilih Tipe Pembayaran --</option>
                            @foreach (['Transfer Bank', 'E-Wallet', 'Cash', 'QRIS', 'Kartu Kredit / Debit'] as $option)
                                <option value="{{ $option }}" {{ old('name', $paymentType->name) == $option ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                            @endforeach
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
                            Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>
