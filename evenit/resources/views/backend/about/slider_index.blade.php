@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">About</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li aria-current="page" class="breadcrumb-item active">About Slider list</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <div class="btn-group">
                    <a class=" btn btn-primary" href="{{ route('slider.create') }}">Add Slider</a>
                </div>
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
                                        <th>Slider Image </th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Subtitle One</th>
                                        <th>Subtitle Two</th>
                                        <th>Subtitle Three</th>
                                        <th>Subtitle Four</th>




                                        <th>Status </th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($aboutSlider as $item)
                                        <tr>
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td><img alt="{{ $item->title }}" height="100"
                                                    src="{{ asset($item->slider_img) }}" style="border-radius: 50%"
                                                    width="100"></td>


                                            <td>{{ $item->slider_title }}</td>

                                            <td>{!! $item->description !!}</td>
                                            <td>{{ $item->subtitle1 }}</td>





                                            <td>
                                                {{ $item->subtitle2 }}

                                            </td>
                                            <td>
                                                {{ $item->subtitle3 }}

                                            </td>
                                            <td>
                                                {{ $item->subtitle4 }}

                                            </td>


                                            <td>
                                                @if ($item->status == 1)
                                                    <span class="bg-success"> Active </span>
                                                @else
                                                    <span class="bg-danger"> InActive </span>
                                                @endif

                                            </td>
                                            <td>

                                                <a class="btn btn-primary" href="{{ route('slider.edit', $item->id) }}"><i
                                                        class="bx bx-edit"></i></a>
                                                <a class="btn btn-danger" href="{{ route('delete.about.slider', $item->id) }}"
                                                    id="delete"><i class="bx bx-trash"></i></a>
                                                @if ($item->status == 1)
                                                    <a class="btn btn-success"
                                                        href="{{ route('about.status.inactive', $item->id) }}"
                                                        title="Inactive Now"><i class="fadeIn animated bx bx-upvote"></i>
                                                    </a>
                                                @else
                                                    <a class="btn btn-danger"
                                                        href="{{ route('about.status.active', $item->id) }}"
                                                        title="Active Now"><i class="fadeIn animated bx bx-downvote"></i>
                                                    </a>
                                                @endif

                                            </td>


                                        </tr>
                                    @endforeach

                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
