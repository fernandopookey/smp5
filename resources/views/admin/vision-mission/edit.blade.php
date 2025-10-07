<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('vision-mission.update', $vissionMissions->id) }}" class="" method="post"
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
                            <div class="col-md-6">
                                <label for="exampleFormControlInput1" class="form-label">Type</label>
                                <select name="type" class="form-control" required>
                                    <option value="{{ $vissionMissions->type }}" selected>
                                        {{ old('type', $vissionMissions->type) }}
                                    </option>
                                    <option value="Vision">Vision</option>
                                    <option value="Mission">Mission</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Deskripsi</label>
                                <div class="form-floating">
                                    <textarea class="form-control" name="description" id="floatingTextarea" rows="10">{!! $vissionMissions->description !!}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="ml-3 text-start">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <a href="{{ route('vision-mission.index') }}" class="btn btn-secondary">Back</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
