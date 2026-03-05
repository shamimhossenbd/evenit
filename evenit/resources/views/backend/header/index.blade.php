@extends('admin.admin_master')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Header Setting</li>
                </ol>
            </nav>
        </div>

    </div>
    <!--end breadcrumb-->

    <div class="card">
        <div class="card-body p-4">
            <h5 class="mb-4">Header Setting</h5>

            <form id="myForm" action="{{ route('header.update') }}" method="post" class="row g-3" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="id" value="{{ $data->id }}">

                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	phone</label>
                    <input type="text" name="phone" class="form-control" id="input1" value="{{ $data->phone }}"  >

                </div>

                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	email</label>
                    <input type="email" name="email" class="form-control" id="input1" value="{{ $data->email }}"  >
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	address</label>
                    <input type="text" name="address" class="form-control" id="input1" value="{{ $data->address }}"  >
                </div>





                <div class="form-group col-md-6">
                    <label for="input2" class="form-label">Header Logo </label>
                    <input class="form-control" name="header_logo" type="file" id="image">
                </div>

                <div class="col-md-6">
                    <img id="showImage" src="{{ asset($data->header_logo) }}" alt="Admin" class="rounded-circle p-1 bg-primary" width="80">

                </div>
                <div class="form-group col-md-6">
                    <label for="input2" class="form-label">Dark Logo </label>
                    <input class="form-control" name="logo" type="file" id="image1">
                </div>

                <div class="col-md-6">
                    <img id="showImage1" src="{{ asset($data->logo) }}" alt="Admin" class="rounded-circle p-1 bg-primary" width="80">

                </div>



                <div class="col-md-12">
                    <div class="d-md-flex d-grid align-items-center gap-3">
          <button type="submit" class="btn btn-primary px-4">Save Changes</button>

                    </div>
                </div>
            </form>
        </div>
    </div>




</div>

<script type="text/javascript">

    $(document).ready(function(){
        $('#image').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImage').attr('src',e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        });
    });
    $(document).ready(function(){
        $('#image1').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImage1').attr('src',e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        });
    });

</script>

@endsection
