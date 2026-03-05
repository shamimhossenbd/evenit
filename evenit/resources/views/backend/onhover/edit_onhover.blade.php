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

            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <h3><strong>Edit Onhover</strong></h3>
                        <form action="{{ route('update.onhover') }}" enctype="multipart/form-data" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $onhover->id }}">

                            <div class="form-group">
                                <label for="editor1">Onhover Title</label>
                                <input   name="title" class="form-control @error('title') is-invalid @enderror"  type="text"
                                    value="{{ old('title', $onhover->title) }}" />

					                  	</input>
                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="editor2">Onhover Description</label>
                                <input   name="description" class="form-control @error('description') is-invalid @enderror"  type="text"
                                    value="{{ old('description', $onhover->description) }}" />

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
                                    src="{{ url($onhover->image) }}" width="120">
                            </div>

                            <br />
                            <button class="btn btn-primary" type="submit">Update </button>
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
