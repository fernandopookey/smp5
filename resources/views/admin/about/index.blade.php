<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.about-us.update', $about->id) }}" class="row g-3 mt-4" method="POST"
                        enctype="multipart/form-data">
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
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Deskripsi</label>
                                <div class="form-floating">
                                    <textarea class="form-control" name="description" id="floatingTextarea" style="height: 100px;">{{ $about->description }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Alamat</label>
                                <div class="form-floating">
                                    <textarea class="form-control" name="address" id="floatingTextarea" style="height: 100px;">{{ $about->address }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6 mt-2 mb-4">
                                <label class="form-label">Email</label>
                                <input type="text" name="email" value="{{ $about->email }}" class="form-control">
                            </div>
                            <div class="col-md-6 mt-2 mb-4">
                                <label class="form-label">No Hp Sekolah</label>
                                <input type="text" name="phone_number" value="{{ $about->phone_number }}"
                                    class="form-control">
                            </div>
                            <div class="col-md-6 mt-2">
                                <label class="form-label">Logo</label>
                                <input type="file" name="logo" multiple class="form-control"
                                    onchange="loadFile(event)">
                                <img id="output" src="{{ Storage::url($about->logo ?? '') }}"
                                    class="img-fluid mt-2 mb-4"
                                    style="width: 100px; height: 100px; object-fit: cover;" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="ml-2">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
