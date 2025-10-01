<html>
<head>
    <title>Nota Kaikana Coffee & Kitchen</title>
    <style>
        @page {
            margin: 5mm;
            size: 80mm auto;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10pt;
            padding: 10px;
            max-width: 80mm;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .restaurant-name {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .address {
            font-size: 9pt;
            margin-bottom: 10px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .transaction-info {
            width: 100%;
            margin-bottom: 10px;
        }
        .transaction-info td {
            padding: 2px 0;
        }
        .transaction-info td:first-child {
            font-weight: bold;
            width: 40%;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        .items-table th {
            border-bottom: 1px solid #000;
            padding: 5px 0;
            text-align: left;
        }
        .items-table td {
            padding: 3px 0;
        }
        .items-table .align-right {
            text-align: right;
        }
        .footer {
            margin-top: 15px;
            text-align: center;
            font-size: 9pt;
        }
        .thank-you {
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="restaurant-name">KAIKANA COFFEE & KITCHEN</div>
        <div class="address">
            Jl. Raya Ciapus No.189, Kota Batu,<br>
            Kec. Ciomas, Kabupaten Bogor,<br>
            Jawa Barat 16610
        </div>
    </div>
    
    <div class="divider"></div>
    
    <table class="transaction-info">
        <tr>
            <td>No. Pembelian</td>
            <td>: {{ $datapembelian->notransaksi }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>: {{ tanggal(date('Y-m-d', strtotime($datapembelian->tanggalbeli))) }}</td>
        </tr>
        @if(!empty($datapembelian->idmeja))
            @php
                $meja = DB::table('meja')->where('idmeja', $datapembelian->idmeja)->first();
            @endphp
            @if($meja)
                <tr>
                    <td>No. Meja</td>
                    <td>: {{ $meja->nomeja }}</td>
                </tr>
            @endif
        @endif
        <tr>
            <td>Nama</td>
            <td>: {{ $datapembelian->nama }}</td>
        </tr>
        <tr>
            <td>No. HP</td>
            <td>: {{ $datapembelian->nohp }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>: {{ $datapembelian->statusbeli }}</td>
        </tr>
        <tr>
            <td>Pembayaran</td>
            <td>: {{ $datapembelian->statusbayar }}</td>
        </tr>
    </table>
    
    <div class="divider"></div>
    
    @if(!empty($dataproduk))
    <table class="items-table">
        <thead>
            <tr>
                <th>Item</th>
                <th class="align-right">Harga</th>
                <th class="align-right">Qty</th>
                <th class="align-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $nomor = 1; ?>
            @foreach($dataproduk as $dp)
            <tr>
                <td>{{ $dp->nama }}</td>
                <td class="align-right">{{ number_format($dp->harga) }}</td>
                <td class="align-right">{{ $dp->jumlah }}</td>
                <td class="align-right">{{ number_format($dp->subharga) }}</td>
            </tr>
            <?php $nomor++; ?>
            @endforeach
        </tbody>
    </table>
    
    <div class="divider"></div>
    
    <table class="transaction-info">
        <tr>
            <td><strong>Total Pembelian</strong></td>
            <td class="align-right"><strong>{{ rupiah($datapembelian->totalbeli) }}</strong></td>
        </tr>
    </table>
    @endif
    
    <div class="footer">
        <div class="thank-you">Terima kasih atas kunjungan Anda</div>
        <div>Silahkan datang kembali</div>
    </div>
</body>
</html>

<script>
    window.print();
</script>