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
                    <li class="breadcrumb-item active" aria-current="page">About Setting</li>
                </ol>
            </nav>
        </div>

    </div>
    <!--end breadcrumb-->
    <div class="row">
        <div class="col-lg-8 mx-auto">



    <div class="card">
        <div class="card-body p-4">
            <h5 class="mb-4">About Setting</h5>

            <form id="myForm" action="{{ route('about.update') }}" method="post" class="row g-3" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="id" value="{{ $about->id }}">

                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Title</label>
                    <input type="text" name="title" class="form-control" id="input1" value="{{ $about->title }}"  >
                    @error('title')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                </div>

                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Subtitle 1</label>
                    <input type="text" name="subtitle1" class="form-control" id="input1" value="{{ $about->subtitle1 }}"  >
                    @error('subtitle1')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Subtitle 2</label>
                    <input type="text" name="subtitle2" class="form-control" id="input1" value="{{ $about->subtitle2 }}"  >
                    @error('subtitle2')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Subtitle 3</label>
                    <input type="text" name="subtitle3" class="form-control" id="input1" value="{{ $about->subtitle3 }}"  >
                    @error('subtitle3')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Description</label>
                    <input type="text" name="description" class="form-control" id="input1" value="{{ $about->description }}"  >
                    @error('description')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Description 1</label>
                    <input type="text" name="description1" class="form-control" id="input1" value="{{ $about->description1 }}"  >
                    @error('description1')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Description 2</label>
                    <input type="text" name="description2" class="form-control" id="input1" value="{{ $about->description2 }}"  >
                    @error('description2')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Description 3</label>
                    <input type="text" name="description3" class="form-control" id="input1" value="{{ $about->description3 }}"  >
                    @error('description3')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Quality</label>
                    <input type="text" name="quality" class="form-control" id="input1" value="{{ $about->quality }}"  >
                    @error('quality')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Professional</label>
                    <input type="text" name="professional" class="form-control" id="input1" value="{{ $about->professional }}"  >
                    @error('professional')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Button Link</label>
                    <input type="text" name="button_link" class="form-control" id="input1" value="{{ $about->button_link }}"  >
                    @error('button_link')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	About Title</label>
                    <input type="text" name="about_title" class="form-control" id="input1" value="{{ $about->about_title }}"  >
                    @error('about_title')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Project Completed</label>
                    <input type="text" name="project_completed" class="form-control" id="input1" value="{{ $about->project_completed }}"  >
                    @error('project_completed')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">	Project Completed Number</label>
                    <input type="text" name="project_completed_number" class="form-control" id="input1" value="{{ $about->project_completed_number	}}"  >
                    @error('project_completed_number')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">Team Member</label>
                    <input type="text" name="team_member" class="form-control" id="input1" value="{{ $about->team_member}}"  >
                    @error('team_member')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">Team Member Number</label>
                    <input type="text" name="team_member_number" class="form-control" id="input1" value="{{ $about->team_member_number	}}"  >
                    @error('team_member_number')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">Clients Worldwide</label>
                    <input type="text" name="clients_worldwide" class="form-control" id="input1" value="{{ $about->clients_worldwide}}"  >
                    @error('clients_worldwide')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">Clients Worldwide Number</label>
                    <input type="text" name="clients_worldwide_number" class="form-control" id="input1" value="{{ $about->clients_worldwide_number	}}"  >
                    @error('clients_worldwide_number')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">Winning Universal</label>
                    <input type="text" name="winning_universal" class="form-control" id="input1" value="{{ $about->winning_universal}}"  >
                    @error('winning_universal')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-md-12">
                    <label for="input1" class="form-label">Winning Universal Number</label>
                    <input type="text" name="winning_universal_number" class="form-control" id="input1" value="{{ $about->winning_universal_number	}}"  >
                    @error('winning_universal_number')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>





                <div class="form-group col-md-6">
                    <label for="input2" class="form-label">Image</label>
                    <input class="form-control" name="image" type="file" id="image">
                    @error('image')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6">
                    <img id="showImage" src="{{ asset($about->image) }}" alt="Admin" class="rounded-circle p-1 bg-primary" width="120">

                </div>
                <div class="form-group col-md-6">
                    <label for="input2" class="form-label">Breadcrumb Image</label>
                    <input class="form-control" name="breadcrumb_image" type="file" id="image1">
                    @error('breadcrumb_image')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6">
                    <img id="showImage1" src="{{ asset($about->breadcrumb_image) }}" alt="Admin" class="rounded-circle p-1 bg-primary" width="150" height="150">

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
