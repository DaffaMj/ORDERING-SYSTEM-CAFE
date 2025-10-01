@extends('admin.templates.index')

@section('page-content')
<div class="row mb-3">
    <div class="col-md-4">
        <div class="card bg-white border-left-success shadow-sm rounded-lg h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Jumlah Produk</div>
                        <div class="h5 mb-0 font-weight-bold text-dark">{{ $jumlahproduk }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-white border-left-primary shadow-sm rounded-lg h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Jumlah Order Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-dark">{{ $jumlahorder }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-white border-left-warning shadow-sm rounded-lg h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Jumlah Meja</div>
                        <div class="h5 mb-0 font-weight-bold text-dark">{{ $jumlahmeja }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-pen fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<br>
<div class="row">
    <div class="col-md-6">
        <div class="card bg-white shadow-sm rounded-lg">
            <div class="card-body">
                <div id="chartProduk" style="height: 370px; width: 100%;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-white shadow-sm rounded-lg">
            <div class="card-body">
                <div id="chartMeja" style="height: 370px; width: 100%;"></div>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card bg-white shadow-sm rounded-lg">
            <div class="card-body">
                <div id="chartPembelian" style="height: 370px; width: 100%;"></div>
            </div>
        </div>
    </div>
</div>

<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script>
    window.onload = function() {
        const customColors = ["#3B82F6", "#22C55E", "#F97316", "#6366F1", "#EC4899", "#10B981"];

        var chartProduk = new CanvasJS.Chart("chartProduk", {
            animationEnabled: true,
            theme: "light2",
            title: {
                text: "Makanan yang Paling Sering Dipesan",
                fontWeight: "bold",
                fontSize: 20
            },
            axisY: {
                title: "Jumlah Pesanan",
                gridThickness: 1,
                gridColor: "#E5E7EB",
                labelFontSize: 13
            },
            data: [{
                type: "column",
                yValueFormatString: "#,##0 Pesanan",
                dataPoints: [
                    @foreach ($produk as $index => $product)
                        {
                            label: "{{ $product->namaproduk }}",
                            y: {{ $product->total }},
                            color: customColors[{{ $index }} % customColors.length]
                        },
                    @endforeach
                ]
            }]
        });

        var chartMeja = new CanvasJS.Chart("chartMeja", {
            animationEnabled: true,
            theme: "light2",
            title: {
                text: "Meja Favorit Pengunjung",
                fontWeight: "bold",
                fontSize: 20
            },
            axisY: {
                title: "Jumlah Pesanan",
                gridThickness: 1,
                gridColor: "#E5E7EB",
                labelFontSize: 13
            },
            data: [{
                type: "column",
                yValueFormatString: "#,##0 Pesanan",
                dataPoints: [
                    @foreach ($meja as $index => $table)
                        {
                            label: "Meja {{ $table->nomeja }}",
                            y: {{ $table->total }},
                            color: customColors[{{ $index }} % customColors.length]
                        },
                    @endforeach
                ]
            }]
        });

        var transactions = @json($pembelian);
        var dataPoints = [];

        transactions.forEach(function(transaction) {
            var monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus",
                "September", "Oktober", "November", "Desember"
            ];
            dataPoints.push({
                label: monthNames[transaction.month - 1],
                y: transaction.total_beli
            });
        });

        var chartPembelian = new CanvasJS.Chart("chartPembelian", {
            animationEnabled: true,
            theme: "light2",
            title: {
                text: "Grafik Transaksi Perbulan - {{ now()->year }}",
                fontWeight: "bold",
                fontSize: 20
            },
            axisY: {
                title: "Total Pembelian (Rp)",
                labelFormatter: function(e) {
                    return "Rp " + CanvasJS.formatNumber(e.value, "#,##0");
                },
                gridThickness: 1,
                gridColor: "#E5E7EB",
                labelFontSize: 13
            },
            toolTip: {
                shared: true,
                content: "{label}<br/><span style='color:{color}'>●</span> {y} Rupiah"
            },
            data: [{
                type: "column",
                yValueFormatString: "Rp #,##0",
                color: "#F97316",
                dataPoints: dataPoints
            }]
        });

        chartPembelian.render();
        chartProduk.render();
        chartMeja.render();
    }
</script>
@endsection
