@extends('admin.admin_master')
@section('admin')

<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Service</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">service list</li>
							</ol>
						</nav>
					</div>
                      <div class="ms-auto">
            <div class="btn-group">
              <a class=" btn btn-primary" href="{{ route('service.create') }}">Add Service</a>

            </div>
        </div>

				</div>
				<!--end breadcrumb-->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
					<div class="card-body">
						<div class="table-responsive">

                    <table id="example" class="table table-striped table-bordered dataTable" style="width: 100%;"  >
								<thead>
								 <tr>
                                <th>SL</th>
                                <th>Image </th>
                                <th>Icon</th>
								<th>Title</th>
								<th>Subtitle</th>

                                <th>meta_title </th>
                                <th>meta_description </th>


								<th>Status </th>
								<th>Action</th>

                                    </tr>
								</thead>
								<tbody>
                              @foreach($services as $item)
								<tr>
									  <td >{{ $loop->index + 1 }}</td>
                                       <td><img src="{{ asset($item->image) }}" alt="{{ $item->title }}" width="60" height="60" style="border-radius: 50%"></td>

                                        <td>
                                              <i class="{{ $item->icon }}"></i>
                                        </td>
										<td>{{ $item->title }}</td>
										<td>{{ $item->subtitle }}</td>





                             <td>
                                {{ $item->meta_title }}

	                	 </td>
                             <td>
                                {{ $item->meta_description }}

	                	 </td>


                                <td>
                                    @if($item->status == 1)
                                    <span class="bg-success"> Active </span>
                                    @else
                                <span class="bg-danger"> InActive </span>
                                    @endif

                                </td>
                                        <td>

             <a href="{{ route('edit.service',$item->id) }}" class="btn btn-primary"><i class="bx bx-edit"></i></a>
                                            <a href="{{ route('delete.service',$item->id) }}" class="btn btn-danger" id="delete"><i class="bx bx-trash"></i></a>
                                             @if($item->status == 1)
                    <a href="{{ route('service.status.inactive',$item->id) }}" class="btn btn-success" title="Inactive Now"><i class="fadeIn animated bx bx-upvote"></i> </a>
                        @else
                    <a href="{{ route('service.status.active',$item->id) }}" class="btn btn-danger" title="Active Now"><i class="fadeIn animated bx bx-downvote"></i> </a>
                        @endif
                                           <a href="{{ route('service.faq.view',$item->id)}}" class="btn btn-warning" title="feq"><i class="lni lni-list"></i> </a>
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
