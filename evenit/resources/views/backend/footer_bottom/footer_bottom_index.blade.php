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
                    <li class="breadcrumb-item active" aria-current="page">Footer Bottom Setting</li>
                </ol>
            </nav>
        </div>

    </div>
    <!--end breadcrumb-->

    <div class="card">
        <div class="card-body p-4">
            <h5 class="mb-4">Footer Bottom Setting</h5>

            <form id="myForm" action="{{ route('footer.bottom.update') }}" method="post" class="row g-3" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="id" value="{{ $footer_bottom->id }}">

                <div class="form-group col-md-6">
                    <label for="input1" class="form-label">	facebook</label>
                    <input type="text" name="facebook_link" class="form-control" id="input1" value="{{ $footer_bottom->facebook_link }}"  >
                </div>
                <div class="form-group col-md-6">
                    <label for="input1" class="form-label">	twitter</label>
                    <input type="text" name="twitter_link" class="form-control" id="input1" value="{{ $footer_bottom->twitter_link }}"  >
                </div>
                <div class="form-group col-md-6">
                    <label for="input1" class="form-label">	instagram</label>
                    <input type="text" name="instagram_link" class="form-control" id="input1" value="{{ $footer_bottom->instagram_link }}"  >
                </div>
                <div class="form-group col-md-6">
                    <label for="input1" class="form-label">	youtube</label>
                    <input type="text" name="youtube_link" class="form-control" id="input1" value="{{ $footer_bottom->youtube_link }}"  >
                </div>


                <div class="form-group col-md-6">
                    <label for="input2" class="form-label">Footer Logo </label>
                    <input class="form-control" name="footer_logo" type="file" id="image">
                    @error('footer_logo')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6">
                    <img id="showImage" src="{{ asset($footer_bottom->footer_logo ) }}" alt="Admin" class="rounded-circle p-1 bg-primary" width="80">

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

</script>

@endsection
