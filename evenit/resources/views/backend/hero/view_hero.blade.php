@extends('admin.admin_master')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Slider </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li aria-current="page" class="breadcrumb-item active">Slider List</li>
                    </ol>
                </nav>
            </div>

        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-striped table-bordered dataTable" id="example" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Slider Title</th>
                                        <th>Slider Image</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sliders as $key => $slider)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                @if (blank($slider->title))
                                                    <span class="badge rounded-pill bg-danger">No Title</span>
                                                @else
                                                    {!! nl2br(e($slider->title)) !!}
                                                @endif
                                            </td>

                                            <td><img alt="{{ $slider->title }}" height="60"
                                                    src="{{ asset($slider->image) }}" style="border-radius: 50%"
                                                    width="60"></td>
                                            <td>{!! nl2br(e($slider->description)) !!}</td>
                                            <td>
                                                @if ($slider->status == 1)
                                                    <span class="bg-success mx- mt-2 text-white text-center"> Active </span>
                                                @else
                                                    <span class="bg-danger mx-auto  text-white text-center"> InActive
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($slider->status == 1)
                                                    <a class="btn btn-success"
                                                        href="{{ route('hero.status.inactive', $slider->id) }}"
                                                        title="Inactive Now"><i class="fadeIn animated bx bx-upvote"></i>
                                                    </a>
                                                @else
                                                    <a class="btn btn-danger"
                                                        href="{{ route('hero.status.active', $slider->id) }}"
                                                        title="Active Now"><i class="fadeIn animated bx bx-downvote"></i>
                                                    </a>
                                                @endif
                                                <a class="btn btn-primary" href="{{ route('edit.hero', $slider->id) }}"><i
                                                        class="bx bx-edit"></i></a>
                                                <a class="btn btn-danger" href="{{ route('delete.hero', $slider->id) }}"
                                                    id="delete"><i class="bx bx-trash"></i></a>

                                            </td>
                                        </tr>
                                    @endforeach

                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h3><strong>Add Hero</strong></h3>
                        <form action="{{ route('store.hero') }}" enctype="multipart/form-data" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="editor1">Hero Title</label>
                                <textarea cols="80" id="editor1" name="title" rows="10">
												This is my textarea to be replaced with CKEditor. {{ old('title') }}
					                  	</textarea>
                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="editor2">Hero Description</label>
                                <textarea cols="80" id="editor2" name="description" rows="10">
												This is my textarea to be replaced with CKEditor. {{ old('description') }}
					                  	</textarea>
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
