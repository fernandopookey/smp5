<section class="section">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10"> {{-- 🔹 Lebar card diperbesar --}}
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title mb-3">Update Header Image</h5>

                    <form action="{{ route('admin.page-header-image.update', $pageHeaderImage->id) }}" method="POST"
                        enctype="multipart/form-data" class="row g-3 mt-2">
                        @csrf
                        @method('PUT')

                        {{-- 🔸 Error Alert --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- 🔸 Upload Image --}}
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Image</label>
                            <input type="file" name="image" class="form-control" onchange="loadFile(event)">

                            <div class="text-center">
                                <img id="output" src="{{ Storage::url($pageHeaderImage->image ?? '') }}"
                                    class="img-fluid mt-3 mb-4 rounded shadow-sm border"
                                    style="width: 200px; height: 200px; object-fit: cover;" />
                            </div>
                        </div>

                        {{-- 🔸 Submit Button --}}
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
