@include('layout.header')

<section class="section-hero overlay inner-page bg-image" 
    style="background-image: url('{{ asset('images/hero_1.jpg') }}');" id="home-section">
    <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Edit Job</h1>
            <div class="custom-breadcrumbs">
              <a href="#">Home</a> <span class="mx-2 slash">/</span>
              <a href="#">Job</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Edit Job</strong></span>
            </div>
          </div>
        </div>
    </div>
</section>


<section class="site-section">
  <div class="container">

    <div class="row align-items-center mb-5">
      <div class="col-lg-8 mb-4 mb-lg-0">
        <h2>Edit Job</h2>
      </div>
    </div>

    <div class="row mb-5">
      <div class="col-lg-12">

        <form id="editJobForm" method="POST">

          @csrf
          <input type="hidden" name="job_id" value="{{ $job->id }}">

          <h3 class="text-black mb-5 border-bottom pb-2">Job Details</h3>

          <!-- Email -->
          <div class="form-group">
            <label for="email">Email</label>
            <input type="text" 
                   class="form-control" 
                   id="email" 
                   name="email" 
                   value="{{ $job->email }}">
          </div>

          <!-- Job Title -->
          <div class="form-group">
            <label for="job-title">Job Title</label>
            <input type="text" 
                   class="form-control" 
                   id="job-title" 
                   name="job_title" 
                   value="{{ $job->job_title }}">
          </div>

          <!-- Salary -->
          <div class="form-group">
            <label for="salary">Salary</label>
            <input type="text" 
                   class="form-control" 
                   id="salary" 
                   name="salary" 
                   value="{{ $job->salary }}">
          </div>

          <!-- Job Link -->
          <div class="form-group">
            <label for="job_link">Job Link</label>
            <input type="text" 
                   class="form-control" 
                   id="job_link" 
                   name="job_link" 
                   value="{{ $job->job_link }}">
          </div>

          <!-- Requirements -->
          <div class="form-group">
            <label for="requirements">Requirement</label>
            <input type="text" 
                   class="form-control" 
                   id="requirements" 
                   name="requirements" 
                   value="{{ $job->requirements }}">
          </div>

          <!-- Keywords -->
          <div class="form-group">
            <label for="keywords">Keywords</label>
            <input type="text" 
                   class="form-control" 
                   id="keywords" 
                   name="keywords" 
                   value="{{ $job->keywords }}">
          </div>

          <!-- Location -->
          <div class="form-group">
            <label for="job-location">Location</label>
            <input type="text" 
                   class="form-control" 
                   id="job-location" 
                   name="location" 
                   value="{{ $job->location }}">
          </div>


          <!-- Job Type -->
          <div class="form-group">
            <label for="job-type">Job Type</label>
            <select class="selectpicker border rounded" 
                    id="job-type"
                    name="job_type"
                    data-style="btn-black" data-width="100%" data-live-search="true">

              <option {{ $job->job_type == 'Part Time' ? 'selected' : '' }}>Part Time</option>
              <option {{ $job->job_type == 'Full Time' ? 'selected' : '' }}>Full Time</option>

            </select>
          </div>

          <!-- Job Description -->
          <div class="form-group">
            <label for="job-description">Job Description</label>
            <div class="editor" id="editor-1">
                {!! $job->description !!}
            </div>
          </div>
          <input type="hidden" name="description" id="description_hidden">

          <div class="row align-items-center mb-5">
            <div class="col-lg-4 ml-auto">
              <button type="submit" class="btn btn-block btn-primary btn-md">
                Update Job
              </button>
            </div>
          </div>

        </form>

      </div>
    </div>

  </div>
</section>

@include('layout.footer')


<script>
document.getElementById("editJobForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let editorData = document.querySelector("#editor-1 .ql-editor").innerHTML;
    document.getElementById("description_hidden").value = editorData;

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('job.update') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            alert(res.message);
        },
        error: function(err) {
            if(err.responseJSON && err.responseJSON.errors){
                let messages = [];
                for(const key in err.responseJSON.errors){
                    messages.push(err.responseJSON.errors[key].join(", "));
                }
                alert("Validation failed:\n" + messages.join("\n"));
            }
        }
    });
});
</script>
