<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" class="" method="post" enctype="multipart/form-data">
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
                <div class="row">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" value="{{ old('full_name') }}"
                                    class="form-control" required autocomplete="off">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="exampleFormControlInput1" class="form-label">Role</label>
                                <select name="role" class="form-control" required>
                                    <option selected disabled>Pilih</option>
                                    <option value="staff">Staff</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Email</label>
                                <input type="text" name="email" value="{{ old('email') }}" class="form-control"
                                    required autocomplete="off">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Password</label>
                                <input type="text" name="password" value="{{ old('password') }}" class="form-control"
                                    required autocomplete="off">
                            </div>
                            {{-- <div class="col-md-6 mt-2">
                                <label class="form-label">Gambar</label>
                                <input type="file" name="images" multiple class="form-control"
                                    onchange="loadFile(event)">
                                <img id="output" class="img-fluid mt-2 mb-4"
                                    style="width: 100px; height: 100px; object-fit: cover;" />
                            </div> --}}
                            {{-- <img src="{{ Storage::url($about->logo ?? '') }}" class="lazyload"
                                style="width: 155px; height: 180px; object-fit: cover; margin-top: 50px;"
                                alt="image"> --}}
                        </div>
                        <div class="row">
                            <div class="ml-3 text-around">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <a href="{{ route('admin.slider.index') }}" class="btn btn-secondary">Back</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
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
