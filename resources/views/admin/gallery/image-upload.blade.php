<div class="container-fluid mb-2">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-md-10 mb-4">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" value="{{ $galleries->title }}" class="form-control"
                                required disabled>
                        </div>
                        {{-- <div class="col-md-6 mt-2">
                                <label class="form-label">Gambar</label>
                                <input type="file" name="images" multiple class="form-control"
                                    onchange="loadFile(event)">
                                <img id="output" class="img-fluid mt-2 mb-4"
                                    style="width: 100px; height: 100px; object-fit: cover;" />
                            </div> --}}
                        {{-- <div class="col-md-10 mb-4">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" value="{!! $galleries->note !!}"
                                    class="form-control" required disabled>
                            </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt-4">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-md-10 mb-4">
                            <form action="{{ route('admin.gallery-image-upload-process', $galleries->id) }}"
                                method="POST" enctype="multipart/form-data">
                                @method('PUT')
                                @csrf

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="row g-3 mt-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Upload Image or Video</label>
                                        <input type="file" name="image[]" multiple class="form-control"
                                            onchange="loadFile(event)">
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-12 text-start">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                        <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">Back</a>
                                    </div>
                                </div>
                                <img id="output" class="img-fluid mt-2 mb-4"
                                    style="width: 100px; height: 100px; object-fit: cover;" />
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt-4">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-md-10 mb-4">
                            @foreach ($galleryImages as $causeImage)
                                <div class="image-container" style="position: relative; display: inline-block;">
                                    <img src="{{ Storage::url($causeImage->image ?? '') }}"
                                        style="width: 150px; height: 150px; object-fit: cover" class="my-2 mx-2"
                                        class="my-2 mx-2" alt="">
                                    <a href="{{ route('admin.gallery-image-delete', $causeImage) }}"
                                        style="position: absolute; top: 1px; right: 1px; color: #32CD32;"><i
                                            class="fa fa-trash" aria-hidden="true"></i></a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>
    function MyUploadAdapter(loader) {
        this.loader = loader;
    }

    MyUploadAdapter.prototype.upload = function() {
        return this.loader.file
            .then(file => new Promise((resolve, reject) => {
                const data = new FormData();
                data.append('upload', file);

                fetch("{{ route('admin.ckeditor.upload') }}", {
                        method: 'POST',
                        body: data,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(result => {
                        resolve({
                            default: result.url
                        });
                    })
                    .catch(err => {
                        reject(err);
                    });
            }));
    };

    MyUploadAdapter.prototype.abort = function() {};

    function MyCustomUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new MyUploadAdapter(loader);
        };
    }

    ClassicEditor
        .create(document.querySelector('textarea'), {
            extraPlugins: [MyCustomUploadAdapterPlugin]
        })
        .catch(error => {
            console.error(error);
        });
</script>
