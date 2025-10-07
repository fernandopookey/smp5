<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.article.update', $article->id) }}" class="" method="post"
                enctype="multipart/form-data">
                @method('PATCH')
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
                                <label class="form-label">Title</label>
                                <input type="text" name="title" value="{{ old('title', $article->title) }}"
                                    class="form-control" required>
                            </div>
                            <div class="col-md-6 mt-2">
                                <label class="form-label">Gambar</label>
                                <input type="file" name="images" multiple class="form-control"
                                    onchange="loadFile(event)">
                                <img id="output" class="img-fluid mt-2 mb-4"
                                    src="{{ Storage::url($article->image ?? '') }}"
                                    style="width: 100px; height: 100px; object-fit: cover;" />
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Deskripsi</label>
                                <div class="form-floating">
                                    <textarea class="form-control" name="description" id="test" rows="20" cols="20">{!! $article->description !!}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="ml-3 text-around">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <a href="{{ route('admin.article.index') }}" class="btn btn-secondary">Back</a>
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
