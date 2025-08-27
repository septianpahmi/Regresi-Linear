@include('admin.partials.header')
@include('admin.partials.navbar')
@include('admin.partials.sidebar')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Prediksi Harga Tanah</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Prediksi Harga Tanah</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Menghitung Rata Rata Mean</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Tahun (X)</th>
                                        <th>Harga/m<sup>2</sup> (Y)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mean as $item)
                                        <tr>
                                            <td>{{ $item->year }}</td>
                                            <td>{{ number_format($item->price_per_m2, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>{{ $sumX }}</th>
                                        <th>{{ $sumY }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Menghitung nilai (b)</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Numerator</th>
                                        <th>Denominator</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $numerator }}</td>
                                        <td>{{ $denominator }}</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Nilai (b)</th>
                                        <th>{{ $b }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Menghitung nilai (a)</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Nilai a</th>
                                        <th>{{ $a }}</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Persamaan Regresi</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Tahun (X)</th>
                                        <th>Prediksi Harga/m<sup>2</sup> (Y)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($regresi as $item)
                                        <tr>
                                            <td>{{ $item['year'] }}</td>
                                            <td>{{ 'Rp ' . number_format($item['price_per_m2'], 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Prediksi Harga</th>
                                        <th>Rp {{ number_format($prediksi, 0, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="col-md-12">

                    <div class="callout callout-info">
                        <h5><i class="fas fa-info"></i> Note:</h5>
                        Berdasarkan data yang telah dihitung maka prediksi harga tanah dilokasi
                        <strong>{{ $location }}</strong> pada tahun <strong>{{ $tahun }}</strong>
                        adalah :
                        <h5 class="text-success text-bold">Rp {{ number_format($prediksi, 0, ',', '.') }}</h5>
                    </div>
                </div>
                {{-- <div class="col-md-6">
                    <!-- Line chart -->
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="far fa-chart-bar"></i>
                                Chart
                            </h3>

                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="regressionChart" width="400" height="200"></canvas>
                        </div>
                        <!-- /.card-body-->
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('regressionChart').getContext('2d');
        const regressionChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Prediksi Harga / m²',
                    data: {!! json_encode($data) !!},
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: false,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    </script>
    @include('admin.partials.footer')
