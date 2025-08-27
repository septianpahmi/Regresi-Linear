@include('admin.partials.header')
@include('admin.partials.navbar')
@include('admin.partials.sidebar')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Radius</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dasboard</a></li>
                        <li class="breadcrumb-item active">Data Radius</li>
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
                            <h3 class="card-title">Tabel Data Radius <strong> {{ $data->location_name }}</strong></h3>
                            <button type="button" class="btn btn-success float-right" data-toggle="modal"
                                data-target="#dataRadius">
                                Tambah Data
                            </button>
                            <button type="button" class="btn btn-default float-right  mr-4" data-toggle="modal"
                                data-target="#dataCSV">
                                Import CSV
                            </button>
                            @include('admin.layouts.radius')
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>X</th>
                                        <th>Y</th>
                                        <th>Latitude</th>
                                        <th>Longitude</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ground as $item)
                                        <tr>
                                            <td>{{ $item->x }}</td>
                                            <td>{{ $item->y }}</td>
                                            <td>{{ $item->latitude }}</td>
                                            <td>{{ $item->longitude }}</td>
                                            <td>
                                                <div class="btn-group btn-block">
                                                    <button type="button"
                                                        url= "{{ url('/data-tanah/detail/delete', $item->id) }}"
                                                        class="btn btn-danger delete btn-sm" data-id=""><i
                                                            class="fas fa-trash"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(function() {
        bsCustomFileInput.init();
    });
</script>
@include('admin.partials.footer')
