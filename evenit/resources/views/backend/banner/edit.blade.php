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
                        <li aria-current="page" class="breadcrumb-item active">Slider edit</li>
                    </ol>
                </nav>
            </div>

        </div>
        <!--end breadcrumb-->
        <div class="row">

            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <h3><strong>Add Hero</strong></h3>
                        <form action="{{ route('update.banner', $slider->id) }}"  method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="editor1">Banner Title</label>

                                 <input type="text" name="title" class="form-control" id="input1" value=" {{ $slider->title }}"  >
                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="editor1">Banner Icon</label>

                                 <input type="text" name="icon" class="form-control" id="input1" value=" {{  $slider->icon}}"  >
                                @error('icon')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>









                            <br />
                            <button class="btn btn-primary" type="submit">Update </button>
                        </form>
                    </div>

                </div>



            </div>
        </div>
    </div>



@endsection
