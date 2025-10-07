<div class="container-fluid">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            {{-- <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6> --}}
            <a href="{{ route('admin.article.create') }}" class="btn btn-primary">Create New</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($articles as $article)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $article->title }}</td>
                                <td>{!! Str::limit($article->description, 100, '....') !!}</td>
                                <td>
                                    <img src="{{ Storage::url($article->image ?? '') }}" class="lazyload" width="100"
                                        alt="image">
                                </td>
                                <td>
                                    <a href="{{ route('admin.article.edit', $article->id) }}"
                                        class="btn btn-outline-warning btn-sm w-70 mt-1">Edit</a>
                                    <form action="{{ route('admin.article.destroy', $article->id) }}"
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
