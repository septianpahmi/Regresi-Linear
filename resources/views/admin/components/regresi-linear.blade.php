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
                <div class="col-md-12">
                    <div class="card card-default">
                        <div class="card-header">
                            <h3 class="card-title">Prediki harga tanah menggunakan Regresi Linear</h3>
                        </div>
                        <form action="{{ route('calculate') }} " method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <label for="location_name" class="form-label">Nama Lokasi</label>
                                        <select id="locationInput" type="text" class="form-control"
                                            name="location_name" required>
                                            <option selected>Pilih Nama Lokasi</option>
                                            @foreach ($data as $item)
                                                <option value="{{ $item->location_name }}">{{ $item->location_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label for="yearCalculate" class="form-label">Tahun</label>
                                        <input id="yearCalculate" min="1" minlength="1" maxlength="4"
                                            type="text" class="form-control" placeholder="2025" name="year"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div style="display: flex; justify-content: center;">
                                    <button type="submit" class="btn btn-primary" style="width: 20%;">Submit</button>
                                </div>
                            </div>
                        </form>
                        <!-- /.card-body -->
                    </div>
                    <div id="resultTable" class="mt-4"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById("yearCalculate").addEventListener("input", function(e) {
        this.value = this.value.replace(/[^0-9]/g, "");
    });
</script>
@include('admin.partials.footer')
