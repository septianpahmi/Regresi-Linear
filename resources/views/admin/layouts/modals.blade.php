{{-- data tanah --}}
<div class="modal fade" id="datatanah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Data Tanah</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('datatanah.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="image">Image Input</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" accept="image/*" name="image"
                                            id="image" required>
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
                                <input type="text" class="form-control" id="location_name" autofocus
                                    name="location_name" placeholder="Warungkondang" required>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="price">Harga /m<sup>2</sup></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="text" min="1" class="form-control" id="price"
                                        name="price_per_m2" placeholder="100000" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="yearInput">Tahun</label>
                                <input type="text" min="1" max="9999" maxlength="4" minlength="1"
                                    class="form-control" id="yearInput" name="year" placeholder="2025" required>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="description">Deskirpsi</label>
                                <textarea type="text" placeholder="Lorem ipsum dolor sit amet consectetur adipiscing elit ..." class="form-control"
                                    id="description" name="description" required></textarea>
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
{{-- radius --}}

<script>
    $(function() {
        bsCustomFileInput.init();
    });
</script>
<script>
    document.getElementById("price").addEventListener("input", function(e) {
        this.value = this.value.replace(/[^0-9]/g, "");
    });
    document.getElementById("yearInput").addEventListener("input", function(e) {
        this.value = this.value.replace(/[^0-9]/g, "");
    });
</script>
@if ($errors->any())
    <script>
        window.onload = () => {
            const modal = new bootstrap.Modal(document.getElementById('addLandModal'));
            modal.show();
        }
    </script>
@endif
