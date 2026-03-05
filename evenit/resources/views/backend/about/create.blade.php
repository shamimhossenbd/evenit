@extends('admin.admin_master')
@section('admin')
    <!--wrapper-->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>



    <div class="page-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3"> Add Slider</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li aria-current="page" class="breadcrumb-item active">Add Slider </li>
                        </ol>
                    </nav>
                </div>

            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col-xl-12 mx-auto">
                    <div class="card">
                        <div class="card-header px-4 py-3">
                            <h5 class="mb-0">Add Slider</h5>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('about.slider.store') }}" enctype="multipart/form-data" method="post">
                                @csrf


                          <div class="row mb-3">
                            <label class="col-sm-3 col-form-label" for="input35"> Slider Title</label>
                            <div class="col-sm-9">
                                <input aria-invalid="true" class="form-control" id="input35" name="slider_title"
                                    placeholder="Name" value="{{ old('slider_title') }}"  type="text">
                                     @error('slider_title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                         <div class="row mb-3">
                            <label class="col-sm-3 col-form-label" for="input38">Slider Image</label>
                            <div class="col-sm-9">
                                <input class="form-control " onChange="mainTham(this)" id="input38" name="slider_img" placeholder="Choose Image"
                                    type="file">
                                     @error('slider_img')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                 <img id="mainThmbtop" src="">
                            </div>

                        </div>

                         <div class="row">
                                    <div class="col-md-6 mb-3">
                                     <label class="form-label" for="bsValidation5">subtitle one </label>
                                        <input class="form-control" id="bsValidation5" name="subtitle1"
                                            placeholder="subtitle1" type="text" value="{{ old('subtitle1') }}">
                                        @error('subtitle1')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation6">subtitle two</label>
                                        <input class="form-control" id="bsValidation6" name="subtitle2"
                                            placeholder="subtitle2" type="text"
                                            value="{{ old('subtitle2') }}">
                                        @error('subtitle2')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>
                         <div class="row">
                                    <div class="col-md-6 mb-3">
                                       <label class="form-label" for="bsValidation5">subtitle three </label>
                                        <input class="form-control" id="bsValidation5" name="subtitle3"
                                            placeholder="subtitle3" type="text" value="{{ old('subtitle3') }}">
                                        @error('subtitle3')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation6">subtitle four</label>
                                        <input class="form-control" id="bsValidation6" name="subtitle4"
                                            placeholder="subtitle4" type="text"
                                            value="{{ old('subtitle4') }}">
                                        @error('subtitle4')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label" for="bsValidation5">Description </label>
                                        <textarea cols="80" id="editor2" name="description" rows="10">

												 {{ old('description') }}
					                  	</textarea>
                                        @error('description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>



                                <div class="col-md-12">
                                    <div class="d-md-flex d-grid align-items-center gap-3">
                                        <button class="btn btn-primary px-4" type="submit">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->




        </div>
    </div>
    <!--end page wrapper -->
    <!--start overlay-->
    <div class="overlay toggle-icon"></div>
    <!--end overlay-->
    <!--Start Back To Top Button--> <a class="back-to-top" href="javaScript:;"><i class='bx bxs-up-arrow-alt'></i></a>
    <!--End Back To Top Button-->

    </div>
    <!--end wrapper-->



    <script type="text/javascript">
        function mainThamUrl(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#mainThmb').attr('src', e.target.result).width(120).height(120);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    <script type="text/javascript">
        function mainTham(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#mainThmbtop').attr('src', e.target.result).width(80).height(80);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    <script type="text/javascript">
        function mainThamm(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#mainThmbman').attr('src', e.target.result).width(80).height(80);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#multiImg').on('change', function() { //on file input change
                if (window.File && window.FileReader && window.FileList && window
                    .Blob) //check File API supported browser
                {
                    var data = $(this)[0].files; //this file data

                    $.each(data, function(index, file) { //loop though each file
                        if (/(\.|\/)(gif|jpe?g|png)$/i.test(file
                                .type)) { //check supported file type
                            var fRead = new FileReader(); //new filereader
                            fRead.onload = (function(file) { //trigger function on successful read
                                return function(e) {
                                    var img = $('<img/>').addClass('thumb').attr('src',
                                            e.target.result).width(80)
                                        .height(80); //create image element
                                    $('#preview_img').append(
                                        img); //append image to output element
                                };
                            })(file);
                            fRead.readAsDataURL(file); //URL representing the file's data.
                        }
                    });

                } else {
                    alert("Your browser doesn't support File API!"); //if File API is absent
                }
            });
        });
    </script>




    <!-- Bootstrap JS -->
@endsection
