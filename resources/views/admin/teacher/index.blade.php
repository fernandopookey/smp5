<div class="container-fluid">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            {{-- <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6> --}}
            <a href="{{ route('admin.teacher.create') }}" class="btn btn-primary">Create New</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Full Name</th>
                            <th>Status</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($teachers as $teacher)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $teacher->name }}</td>
                                <td>{{ $teacher->status }}</td>
                                <td>{!! $teacher->description !!}</td>
                                <td>
                                    <img src="{{ Storage::url($teacher->image ?? '') }}" class="lazyload" width="100"
                                        alt="image">
                                </td>
                                <td>
                                    <a href="{{ route('admin.teacher.edit', $teacher->id) }}"
                                        class="btn btn-outline-warning btn-sm w-70 mt-1">Edit</a>
                                    <form action="{{ route('admin.teacher.destroy', $teacher->id) }}"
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
