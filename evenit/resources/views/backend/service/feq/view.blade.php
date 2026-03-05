@extends('admin.admin_master')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
 <div class="page-wrapper">
    <div class="page-content">

        <div class="row">
            <div class="col-12">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <img alt="..." class="rounded-circle p-1 border" height="90"
                                src="{{ asset($service->image) }}" width="90">
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mt-0">{{ $service->title }}</h5>
                                <p class="mb-0">{{ $service->subtitle }}</p>
                            </div>
                            <button class="btn btn-primary" data-bs-target="#exampleModal" data-bs-toggle="modal"
                                type="button">Add Service Faq</button>
                        </div>
                    </div>
                </div>

                {{-- /// Add Section and Lecture  --}}
              @foreach ($service_faq as $key => $item)
<div class="card mb-3 shadow-sm">
    <div class="card-body">

        <div class="row align-items-center">

            <!-- Question -->
            <div class="col-md-3">
                <h6 class="fw-bold">{{ $item->question }}</h6>
            </div>

            <!-- Answer -->
            <div class="col-md-5">
                <div>
                    {!! $item->answer !!}
                </div>
            </div>

            <!-- Image -->
            <div class="col-md-2">
                @if($item->image_path)
                    <img src="{{ asset($item->image_path) }}"
                         alt="{{ $item->question }}"
                         width="100" height="100"
                         style="border-radius: 50%; object-fit: cover;">
                @else
                    <span class="text-muted">No Image</span>
                @endif
            </div>

            <!-- Delete Button -->
            <div class="col-md-2 text-end">
                 <!-- Edit Button -->
    <button class="btn btn-primary btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#editFaqModal{{ $item->id }}">
        Edit
    </button>

    <!-- Delete -->
    <form action="{{ route('delete.faq.service', $item->id) }}"
      method="POST"
      class="d-inline"
      onsubmit="return confirm('Are you sure you want to delete this FAQ?')">
    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-danger deleteBtn btn-sm">
        Delete
    </button>
</form>

            </div>

        </div>

    </div>
</div>
@endforeach

                {{-- /// End Add Section and Lecture  --}}





            </div>
        </div>




    <!-- Modal -->
    <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"> <!-- larger modal -->
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Service FAQ</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="{{ route('add.service.faq') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="service_id" value="{{ $service->id }}">

        <div class="modal-body">

          <!-- Question -->
          <div class="mb-3">
            <label for="question" class="form-label">FAQ Question</label>
            <input type="text" class="form-control" id="question" name="question" value="{{ old('question') }}">
            @error('question')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>

          <!-- Answer -->
          <div class="mb-3">
            <label for="answer" class="form-label">FAQ Answer</label>
            <textarea  name="answer" id="editor1" rows="10">{{ old('answer') }}</textarea>
            @error('answer')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>

          <!-- Optional Image -->
          <div class="mb-3">
            <label for="faq_image" class="form-label">FAQ Image (Optional)</label>
            <input type="file" class="form-control" name="image" id="faq_image">
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save FAQ</button>
        </div>

      </form>
    </div>
  </div>
</div>

<!-- CKEditor Init -->

<!-- Edit FAQ Modal -->
<div class="modal fade" id="editFaqModal{{ $item->id }}" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit FAQ</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('update.faq.service', $item->id) }}"
            method="POST"
            enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="modal-body">

          <!-- Question -->
          <div class="mb-3">
            <label class="form-label">Question</label>
            <input type="text"
                   class="form-control"
                   name="question"
                   value="{{ $item->question }}">
          </div>

          <!-- Answer -->
          <div class="mb-3">
            <label class="form-label">Answer</label>
            <textarea name="answer" rows="6" class="form-control">
                {!! $item->answer !!}
            </textarea>
          </div>

          <!-- Image -->
          <div class="mb-3">
            <label class="form-label">Change Image</label>
            <input type="file" class="form-control" name="image">
          </div>

          @if($item->image_path)
          <div class="mb-3">
              <img src="{{ asset($item->image_path) }}" width="80">
          </div>
          @endif

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">
            Update FAQ
          </button>
        </div>

      </form>

    </div>
  </div>
</div>
<script>
  ClassicEditor
      .create(document.querySelector('#editor1'))
      .catch(error => { console.error(error); });
</script>
</div>
 </div>
    <script>
        function addLectureDiv(courseId, sectionId, containerId) {
            const lectureContainer = document.getElementById(containerId);

            const newLectureDiv = document.createElement('div');
            newLectureDiv.classList.add('lectureDiv', 'mb-3');

            newLectureDiv.innerHTML = `
        <div class="container">
    <h6>Lecture Title </h6>
    <input type="text" class="form-control" placeholder="Enter Lecture Title">
    <textarea class="form-control mt-2" placeholder="Enter Lecture Content"  ></textarea>

    <h6 class="mt-3">Add Video Url</h6>
    <input type="text" name="url" class="form-control" placeholder="Add URL">

    <button class="btn btn-primary mt-3" onclick="saveLecture('${courseId}',${sectionId},'${containerId}')" >Save Lecture</button>
    <button class="btn btn-secondary mt-3" onclick="hideLectureContainer('${containerId}')">Cancel</button>
</div>
     `;

            lectureContainer.appendChild(newLectureDiv);

        }

        function hideLectureContainer(containerId) {
            const lectureContainer = document.getElementById(containerId);
            lectureContainer.style.display = 'none';
            location.reload();
        }
    </script>


    <script>
        function saveLecture(courseId, sectionId, containerId) {
            const lectureContainer = document.getElementById(containerId);
            const lectureTitle = lectureContainer.querySelector('input[type="text"]').value;
            const lectureContent = lectureContainer.querySelector('textarea').value;
            const lectureUrl = lectureContainer.querySelector('input[name="url"]').value;

            fetch('/save-lecture', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        course_id: courseId,
                        section_id: sectionId,
                        lecture_title: lectureTitle,
                        lecture_url: lectureUrl,
                        content: lectureContent,
                    }),
                })
                .then(response => response.json())
                .then(data => {
                    console.log(data);


                    lectureContainer.style.display = 'none';
                    location.reload();

                    // Start Message

                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 6000
                    })
                    if ($.isEmptyObject(data.error)) {

                        Toast.fire({
                            type: 'success',
                            title: data.success,
                        })

                    } else {

                        Toast.fire({
                            type: 'error',
                            title: data.error,
                        })
                    }

                    // End Message

                })
                .catch(error => {
                    console.error(error);
                });
        }
    </script>
<script>
document.querySelectorAll('.deleteBtn').forEach(button => {
    button.addEventListener('click', function(e){
        e.preventDefault();
        let form = this.closest('form');

        Swal.fire({
            title: "Are you sure?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endsection
