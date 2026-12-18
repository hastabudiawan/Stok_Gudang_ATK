<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">{{ $item->code }} — {{ $item->name }}</h2>
            <x-stock-badge :item="$item" />
        </div>
    </x-slot>

    <div class="mx-auto max-w-6xl py-8 sm:px-6 lg:px-8">
        <x-flash />
        @error('correction') <div class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-700">{{ $message }}</div> @enderror

        <div class="mb-4 flex items-center justify-between">
            <p class="text-lg">Saldo saat ini: <strong>{{ $item->current_stock }} {{ $item->unit }}</strong>
               <span class="text-sm text-gray-500">(minimum {{ $item->min_stock }})</span></p>
            <div class="flex gap-2 text-sm">
                <a href="{{ route('in.create', ['barang' => $item->id]) }}" class="rounded-md bg-green-600 px-3 py-2 text-white">+ Masuk</a>
                <a href="{{ route('out.create', ['barang' => $item->id]) }}" class="rounded-md bg-red-600 px-3 py-2 text-white">− Keluar</a>
            </div>
        </div>

        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-500">
                    <tr><th class="p-3">Tanggal</th><th>Jenis</th><th class="text-right">Jumlah</th><th>Supplier / Tujuan</th><th>Keterangan</th><th>Dicatat oleh</th><th>Waktu catat</th><th class="p-3"></th></tr>
                </thead>
                <tbody>
                @foreach ($transactions as $t)
                    <tr class="border-t align-top">
                        <td class="p-3">{{ $t->transaction_date->format('d/m/Y') }}</td>
                        <td>
                            <span class="{{ $t->type->value === 'in' ? 'text-green-700' : 'text-red-700' }}">{{ $t->type->label() }}</span>
                            @if ($t->kind->value !== 'regular') <span class="ml-1 rounded bg-gray-100 px-1 text-xs">{{ $t->kind->label() }}</span> @endif
                        </td>
                        <td class="text-right font-medium">{{ $t->type->value === 'in' ? '+' : '−' }}{{ $t->quantity }}</td>
                        <td>{{ $t->party }}</td>
                        <td class="max-w-xs">{{ $t->note }}</td>
                        <td>{{ $t->user->name }}</td>
                        <td>{{ $t->created_at->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</td>
                        <td class="p-3">
                            @if ($t->correction)
                                <span class="text-xs text-gray-500">Sudah dikoreksi (#{{ $t->correction->id }})</span>
                            @elseif ($t->corrects_id)
                                <span class="text-xs text-gray-500">Mengoreksi #{{ $t->corrects_id }}</span>
                            @elseif ($t->kind->value === 'regular')
                                <details>
                                    <summary class="cursor-pointer text-xs text-indigo-600">Salah input?</summary>
                                    <form method="POST" action="{{ route('corrections.store', $t) }}" class="mt-2 space-y-2"
                                          x-data="{ sending: false }" @submit="if (sending) { $event.preventDefault() } else { sending = true }">
                                        @csrf
                                        <input type="hidden" name="idempotency_key" value="{{ Str::uuid() }}">
                                        <input type="text" name="reason" required maxlength="200" placeholder="Alasan koreksi" class="w-48 rounded-md border-gray-300 text-xs">
                                        <button :disabled="sending" class="rounded bg-gray-800 px-2 py-1 text-xs text-white disabled:opacity-50">Batalkan transaksi ini</button>
                                    </form>
                                </details>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $transactions->links() }}</div>
    </div>
</x-app-layout>