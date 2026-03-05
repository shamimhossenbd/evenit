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
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-striped table-bordered dataTable" id="example" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Slider Title</th>
                                        <th>Icon</th>
                                        <th>Status</th>
                                        <th>action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sliders as $key => $slider)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                               {{ $slider->title }}
                                            </td>


                                            <td>
                                                <i class="{{ $slider->icon }}"></i>
                                            </td>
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
                                                        href="{{ route('banner.status.inactive', $slider->id) }}"
                                                        title="Inactive Now"><i class="fadeIn animated bx bx-upvote"></i>
                                                    </a>
                                                @else
                                                    <a class="btn btn-danger"
                                                        href="{{ route('banner.status.active', $slider->id) }}"
                                                        title="Active Now"><i class="fadeIn animated bx bx-downvote"></i>
                                                    </a>
                                                @endif
                                                <a class="btn btn-primary" href="{{ route('edit.banner', $slider->id) }}"><i
                                                        class="bx bx-edit"></i></a>
                                                <a class="btn btn-danger" href="{{ route('delete.banner', $slider->id) }}"
                                                    id="delete"><i class="bx bx-trash"></i></a>

                                            </td>
                                        </tr>
                                    @endforeach

                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h3><strong>Add Hero</strong></h3>
                        <form action="{{ route('store.banner') }}"  method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="editor1">Banner Title</label>

                                 <input type="text" name="title" class="form-control" id="input1" value=" {{ old('title') }}"  >
                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="editor1">Banner Icon</label>

                                 <input type="text" name="icon" class="form-control" id="input1" value=" {{ old('icon') }}"  >
                                @error('icon')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>









                            <br />
                            <button class="btn btn-primary" type="submit">Add Hero</button>
                        </form>
                    </div>

                </div>



            </div>
        </div>
    </div>



@endsection
