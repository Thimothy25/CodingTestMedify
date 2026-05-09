<!DOCTYPE html>
<html>
<head>
    <title>Print Kategori {{ $kategori->kode }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 12px; font-style: italic; }
    </style>
</head>
<body>

    <h2>Detail Kategori</h2>
    <p><strong>Kode Kategori:</strong> {{ $kategori->kode }}</p>
    <p><strong>Nama Kategori:</strong> {{ $kategori->nama }}</p>

    <h3>Daftar Item</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Item</th>
                <th>Nama Item</th>
                <th>Supplier</th>
                <th>Harga Beli</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->supplier }}</td>
                <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-center">Belum ada item dalam kategori ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ \Carbon\Carbon::now()->timezone('Asia/Makassar')->format('d-m-Y H:i:s') }} WITA
    </div>

</body>
</html>