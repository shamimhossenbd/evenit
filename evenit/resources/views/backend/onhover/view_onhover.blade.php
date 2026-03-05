@extends('admin.admin_master')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Onhover </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li aria-current="page" class="breadcrumb-item active">Onhover List</li>
                    </ol>
                </nav>
            </div>

        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-striped table-bordered dataTable" id="example" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Onhover Title</th>
                                        <th>Onhover Image</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($onhovers as $key => $onhover)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                               {{ $onhover->title }}
                                            </td>

                                            <td><img alt="{{ $onhover->title }}" height="60"
                                                    src="{{ asset($onhover->image) }}" style="border-radius: 50%"
                                                    width="60"></td>
                                            <td>{!! nl2br(e($onhover->description)) !!}</td>
                                            <td>
                                                @if ($onhover->status == 1)
                                                    <span class="bg-success mx- mt-2 text-white text-center"> Active </span>
                                                @else
                                                    <span class="bg-danger mx-auto  text-white text-center"> InActive
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($onhover->status == 1)
                                                    <a class="btn btn-success"
                                                        href="{{ route('onhover.status.inactive', $onhover->id) }}"
                                                        title="Inactive Now"><i class="fadeIn animated bx bx-upvote"></i>
                                                    </a>
                                                @else
                                                    <a class="btn btn-danger"
                                                        href="{{ route('onhover.status.active', $onhover->id) }}"
                                                        title="Active Now"><i class="fadeIn animated bx bx-downvote"></i>
                                                    </a>
                                                @endif
                                                <a class="btn btn-primary" href="{{ route('edit.onhover', $onhover->id) }}"><i
                                                        class="bx bx-edit"></i></a>
                                                <a class="btn btn-danger" href="{{ route('delete.onhover', $onhover->id) }}"
                                                    id="delete"><i class="bx bx-trash"></i></a>

                                            </td>
                                        </tr>
                                    @endforeach

                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h3><strong>Add Onhover</strong></h3>
                        <form action="{{ route('store.onhover') }}" enctype="multipart/form-data" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="editor1">Onhover Title</label>
                                <input   name="title" class="form-control @error('title') is-invalid @enderror"  type="text"
                                    value="{{ old('title') }}" />

					                  	</input>
                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="editor2">Onhover Description</label>
                                <input   name="description" class="form-control @error('description') is-invalid @enderror"  type="text"
                                    value="{{ old('description') }}" />

					                  	</input>
                                @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>




                            <div class="form-group">
                                <label for="image">Hero Image</label>
                                <input class="form-control @error('image') is-invalid @enderror" id="image"
                                    name="image" type="file" />

                                @error('image')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mt-2">
                                <img alt="Admin" class="rounded p-1 bg-primary" id="showImage"
                                    src="{{ url('upload/no_image.jpg') }}" width="120">
                            </div>

                            <br />
                            <button class="btn btn-primary" type="submit">Add Hero</button>
                        </form>
                    </div>

                </div>



            </div>
        </div>
    </div>


    <script type="text/javascript">
        $(document).ready(function() {
            $('#image').change(function(e) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    $('#showImage').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files[0]);
            });
        });
    </script>
@endsection
