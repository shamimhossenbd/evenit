@extends('admin.admin_master')
@section('admin')
    <!--wrapper-->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <style type="text/css">
        .bootstrap-tagsinput .tag {
            margin-right: 2px;
            color: #b70000;
            font-weight: 700px;
            background: #0d6efd;
            border-radius: .25rem;
            padding: .25rem .5rem;
        }

        .bootstrap-tagsinput {
            width: 100%;
            min-height: calc(2.25rem + 2px);
        }
    </style>
    <!-- jQuery + Bootstrap (required) -->

    <div class="page-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Service Edit</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li aria-current="page" class="breadcrumb-item active">Edit Service </li>
                        </ol>
                    </nav>
                </div>

            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col-xl-12 mx-auto">
                    <div class="card">
                        <div class="card-header px-4 py-3">
                            <h5 class="mb-0">edit Service</h5>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('update.service') }}" enctype="multipart/form-data" method="post">
                                @csrf

                                <input name="id" type="hidden" value="{{ $service->id }}">


                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation4">Service title </label>
                                        <input class="form-control" id="bsValidation4" name="title"
                                            placeholder="Service title " type="text" value="{{ $service->title }}">
                                        <div class="invalid-feedback">
                                            Please provide a valid Product Name En.
                                        </div>
                                        @error('title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation5">Subtitle</label>
                                        <input class="form-control" id="bsValidation5" name="subtitle"
                                            placeholder="Subtitle" type="text" value="{{ $service->subtitle }}">

                                        @error('subtitle')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation4">Icon </label>
                                        <input class="form-control" id="bsValidation4" name="icon" placeholder="Icon"
                                            type="text" value="{{ $service->icon }}">

                                        @error('icon')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation6">Meta keyword</label>
                                        <input class="form-control" data-role="tagsinput" id="bsValidation6"
                                            name="meta_keywords" placeholder="meta_keywords" type="text"
                                            value="{{ $service->meta_keywords }}">
                                        @error('meta_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>


                                </div>






                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation5">meta_title </label>
                                        <input class="form-control" id="bsValidation5" name="meta_title"
                                            placeholder="meta_title" type="text" value="{{ $service->meta_title }}">
                                        @error('meta_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation6">meta_description</label>
                                        <input class="form-control" id="bsValidation6" name="meta_description"
                                            placeholder="meta_description" type="text"
                                            value="{{ $service->meta_description }}">
                                        @error('meta_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>
                                  <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation5">brochures_link </label>
                                        <input class="form-control" id="bsValidation5" name="brochures_link"
                                            placeholder="brochures_link" type="text"
                                             value="{{ $service->brochures_link }}">
                                        @error('brochures_link')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation6">company_details_link</label>
                                        <input class="form-control" id="bsValidation6" name="company_details_link"
                                            placeholder="company_details_link" type="text"
                                            value="{{ $service->company_details_link }}">
                                        @error('company_details_link')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation5">name </label>
                                        <input class="form-control" id="bsValidation5" name="name" placeholder="name"
                                            type="text"  value="{{ $service->name }}">
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation6">phone</label>
                                        <input class="form-control" id="bsValidation6" name="phone"
                                            placeholder="phone" type="text" value="{{ $service->phone }}">
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation5">email </label>
                                        <input class="form-control" id="bsValidation5" name="email"
                                            placeholder="email" type="email"  value="{{ $service->email }}">
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation6">designation</label>
                                        <input class="form-control" id="bsValidation6" name="designation"
                                            placeholder="designation" type="text" value="{{ $service->designation }}">
                                        @error('designation')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation5">faq_title </label>
                                        <input class="form-control" id="bsValidation5" name="faq_title"
                                            placeholder="faq_title" type="text" value="{{ $service->faq_title }}">
                                        @error('faq_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation6">faq_description</label>


                                        <textarea class="form-control" name="faq_description" rows="5">{{ old('faq_description', $service->faq_description ?? '') }}</textarea>


                                        @error('faq_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>
                                 <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation5">team_title</label>
                                        <input class="form-control" id="bsValidation5" name="team_title"
                                            placeholder="team_title" type="text" value="{{ old('team_title', $service->team_title ?? '') }}">

                                        @error('team_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="bsValidation6">team_description</label>
                                        <textarea class="form-control" cols="5" name="team_description" placeholder="team_description" rows="5"
                                            type="text"> {{ old('team_description', $service->team_description ?? '') }}
                                            </textarea>
                                        @error('team_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>
                        </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label" for="bsValidation5">Description </label>
                                        <textarea cols="80" id="editor1" name="description" rows="10">
												{!! $service->description !!}
					                  	</textarea>
                                        @error('description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                 <div class="row">
                                    <div class="col-md-6 m-5">
                                        <label class="form-label" for="bsValidation5">Main Thumbnail</label>
                                        <input class="form-control" id="bsValidation5" name="image"
                                            onChange="mainThamUrl(this)" placeholder="Main Thumbnail" type="file">
                                        @error('image')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <img id="mainThmb" width="150" src="{{ asset($service->image)}}">
                                    </div>
                                    <div class="col-md-6 m-5">
                                        <label class="form-label" for="bsValidation6">service_image </label>
                                        <input class="form-control" id="bsValidation5" name="service_image"
                                            onChange="mainTham(this)" placeholder="Image top" type="file">
                                        @error('service_image')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <img id="mainThmbtop" width="150" src="{{ asset($service->service_image)}}">

                                    </div>
                                </div>
                                 <div class="row">
                                    <div class="col-md-6 m-5">
                                        <label class="form-label" for="bsValidation5">Image manager</label>
                                        <input class="form-control" id="bsValidation5" name="service_manager_img"
                                            onChange="mainThamm(this)" placeholder="Image top" type="file">
                                        @error('service_manager_img')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <img id="mainThmbman" width="150" src="{{ asset($service->service_manager_img)}}">
                                    </div>

                                </div>



                                <div class="col-md-12">
                                    <div class="d-md-flex d-grid align-items-center gap-3">
                                        <button class="btn btn-primary m-5 px-4" type="submit">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            <!--end row-->

            <div class="row">

                <div class="col-md-12 mx-auto">
                    <div class="card">
                        <div class="card-header px-4 py-3">
                            <h4 class="mb-0">Product Multiple Image <strong>Update</strong></h4>
                        </div>


                        <form action="{{ route('multi.image.update') }}" enctype="multipart/form-data" method="POST">
                            @csrf
                            <div class="row">
                            @foreach ($multiImgs as $img)


                                    <div class="col-md-3">

                                        <div class="card">
                                            <img class="img-fluid" src="{{ asset($img->photo_name) }}"
                                                >

                                            <div class="card-body">
                                                <h5 class="card-title">
                                                    @if (count($multiImgs) > 1)
                                                        <a class="btn btn-sm btn-danger"
                                                            href="{{ route('service.multiimg.delete', $img->id) }}"
                                                            id="delete" title="Delete Data">
                                                            <i class="bx bx-trash"></i>
                                                        </a>
                                                    @endif
                                                </h5>
                                                <p class="card-text">
                                                <div class="form-group">
                                                    <label class="form-control-label">Change Image <span
                                                            class="tx-danger">*</span></label>
                                                    <input class="form-control" multiple=""
                                                        name="multi_img[{{ $img->id }}]" type="file">
                                                </div>
                                                </p>

                                            </div>
                                        </div>

                                    <!--  end col md 3		 -->





                                <div class="text-xs-right">
                                    <input class="btn btn-rounded btn-primary mb-5" type="submit" value="Update Image">
                                </div>
                                <br><br>
                                </div>
                            @endforeach
                                </div>

                        </form>





                    </div>
                </div>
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
                    $('#mainThmb').attr('src', e.target.result).width(80).height(80);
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
