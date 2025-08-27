@include('admin.partials.header')
@include('admin.partials.navbar')
@include('admin.partials.sidebar')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Data Tanah</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dasboard</a></li>
                        <li class="breadcrumb-item active">Data Tanah</li>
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
                            <h3 class="card-title">Tabel Data Tanah</h3>
                            <button type="button" class="btn btn-success float-right" data-toggle="modal"
                                data-target="#datatanah">
                                Tambah Data
                            </button>
                            @extends('admin.layouts.modals')
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Nama Lokasi</th>
                                        <th>Harga /m<sup>2</sup></th>
                                        <th>Tahun</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td class="text-center"><img src="/LandImage/{{ $item->image }}"
                                                    class="brand-image"
                                                    style="object-fit: cover; width: 40px; height: 40px;"
                                                    alt="{{ $item->image }}"></td>
                                            <td>{{ $item->location_name }}</td>
                                            <td>Rp {{ number_format($item->price_per_m2, 0, ',', '.') }}</td>
                                            <td>{{ $item->year }}</td>
                                            <td>
                                                <div class="btn-group btn-block">
                                                    <a type="button" href= "{{ route('ground', $item->id) }}"
                                                        class="btn btn-primary btn-sm"><i class="fas fa-bars"></i></a>
                                                    <button data-toggle="modal"
                                                        data-target="#EditData{{ $item->id }}" type="button"
                                                        class="btn btn-warning btn-sm"><i
                                                            class="fas fa-edit"></i></button>
                                                    <button type="button"
                                                        url= "{{ url('/data-tanah/delete', $item->id) }}"
                                                        class="btn btn-danger delete btn-sm"
                                                        data-id="{{ $item->id }}"><i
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

@foreach ($data as $item)
    {{-- data tanah --}}
    <div class="modal fade" id="EditData{{ $item->id }}">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Data Tanah</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('datatanah.update', $item->id) }}') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="image">Image Input</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" value="{{ $item->image }}" class="custom-file-input"
                                                accept="image/*" name="image" id="image" required>
                                            <label class="custom-file-label" for="image">Choose file</label>
                                        </div>
                                    </div>
                                    @error('image')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="location_name">Nama Lokasi</label>
                                    <input type="text" class="form-control" value="{{ $item->location_name }}"
                                        id="location_name" autofocus name="location_name" placeholder="Warungkondang"
                                        required>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="price_per_m2">Harga /m<sup>2</sup></label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="text" min="1" value="{{ $item->price_per_m2 }}"
                                            class="form-control" id="price_per_m2" name="price_per_m2"
                                            placeholder="100000" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="year">Tahun</label>
                                    <input type="text" min="1" max="9999" minlength="1"
                                        maxlength="4" value="{{ $item->year }}" class="form-control"
                                        id="year" name="year" placeholder="2025" required>
                                </div>
                            </div>
                            {{-- <div class="col-sm-6">
                                <div class="form-group">
                                    <label id="latitude">Latitude</label>
                                    <input type="text" class="form-control" value="{{ $item->latitude }}"
                                        id="latitude" name="latitude" placeholder="-6.2000000" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="longitude">Longitude</label>
                                    <input type="text" class="form-control" value="{{ $item->longitude }}"
                                        id="longitude" name="longitude" placeholder="106.8000000" required>
                                </div>
                            </div> --}}
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="description">Deskirpsi</label>
                                    <textarea type="text" value="{{ $item->description }}"
                                        placeholder="Lorem ipsum dolor sit amet consectetur adipiscing elit ..." class="form-control" id="description"
                                        name="description" required>{{ $item->description }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
@endforeach
<script>
    $(function() {
        bsCustomFileInput.init();
    });
</script>
@include('admin.partials.footer')
