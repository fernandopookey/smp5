<div class="container-fluid">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            {{-- <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6> --}}
            <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">Create New</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Title</th>
                            <th>Note</th>
                            <th>Image Total</th>
                            <th>Upload Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($galleries as $gallery)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $gallery->title }}</td>
                                <td>{!! $gallery->note !!}</td>
                                <td>{{ $gallery->images_count }}</td>
                                <td>
                                    <a href="{{ route('admin.gallery-image-upload', $gallery->id) }}"
                                        class="btn btn-info"><i class="fas fa-images"></i></a>
                                </td>
                                <td>
                                    <a href="{{ route('admin.gallery.edit', $gallery->id) }}"
                                        class="btn btn-outline-warning btn-sm w-70 mt-1">Edit</a>
                                    <form action="{{ route('admin.gallery.destroy', $gallery->id) }}"
                                        onclick="return confirm('Delete Data ? ')" method="POST">
                                        @method('delete')
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-outline-danger btn-sm w-70 mt-1">Delete</i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
