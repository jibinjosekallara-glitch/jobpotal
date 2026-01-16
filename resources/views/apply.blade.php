@include('layout.header')
<section class="section-hero overlay inner-page bg-image" 
         style="background-image: url('{{ asset('jobboard-master/images/hero_1.jpg') }}');"
         id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">

        <h1 class="text-white font-weight-bold">{{ $job->job_title }}</h1>

        <div class="custom-breadcrumbs">
          <a href="{{ url('/') }}">Home</a> 
          <span class="mx-2 slash">/</span>
          <a href="{{ route('job.list') }}">Jobs</a> 
          <span class="mx-2 slash">/</span>
          <span class="text-white"><strong>{{ $job->job_title }}</strong></span>
        </div>

      </div>
    </div>
  </div>
</section>

<section class="site-section">
  <div class="container">

    <h2 class="mb-4">Apply for: {{ $job->job_title }}</h2>

    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form id="jobApplicationForm" method="post" action="{{ route('job.apply.submit') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="job_id" value="{{ $job->id }}">

      <div class="form-group">
        <label>Your Name</label>
        <input type="text" name="name" class="form-control" required value="{{ $user->full_name ?? '' }}">
      </div>

      <div class="form-group">
        <label>Your Email</label>
        <input type="email" name="email" class="form-control" required value="{{ $user->email ?? '' }}">
      </div>

      <div class="form-group">
        <label>Upload Resume (PDF/DOC/DOCX)</label>
        <input type="file" name="resume" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary">Submit Application</button>
    </form>

  </div>
</section>

@include('layout.footer')
<script>
document.getElementById("jobApplicationForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: $(this).attr('action'),
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
         // console.log(res)
         // alert(res.status)
            if(res.status === 'success'){
               // alert(res.message);
                showToast('success', res.message);
                $("#jobApplicationForm")[0].reset(); // reset form
                // Optional redirect
                window.location.href = "{{ route('job.list') }}";
            } else {

                showToast('error', res.message);
            }
        },
        error: function(err) {
            if(err.responseJSON && err.responseJSON.errors){
                let messages = [];
                for(const key in err.responseJSON.errors){
                    messages.push(err.responseJSON.errors[key].join(", "));
                }
                showToast('error', "Validation failed:\n" + messages.join("\n"));
            } else {
                showToast('error', 'An unexpected error occurred.');
            }
        }
    });
});
</script>

