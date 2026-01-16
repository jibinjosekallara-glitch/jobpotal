@include('layout.header')
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Post A Job</h1>
            <div class="custom-breadcrumbs">
              <a href="#">Home</a> <span class="mx-2 slash">/</span>
              <a href="#">Job</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Post a Job</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    
    <section class="site-section">
      <div class="container">

        <div class="row align-items-center mb-5">
          <div class="col-lg-8 mb-4 mb-lg-0">
            <div class="d-flex align-items-center">
              <div>
                <h2>Post A Job</h2>
              </div>
            </div>
          </div>
          <!-- <div class="col-lg-4">
            <div class="row">
              <div class="col-6">
                <a href="#" class="btn btn-block btn-light btn-md"><span class="icon-open_in_new mr-2"></span>Preview</a>
              </div>
              <div class="col-6">
                <a href="#" class="btn btn-block btn-primary btn-md">Save Job</a>
              </div>
            </div>
          </div> -->
        </div>
        <div class="row mb-5">
          <div class="col-lg-12">
            <form id="postJobForm" method="POST" >
            @csrf
              <h3 class="text-black mb-5 border-bottom pb-2">Job Details</h3>

              <!-- Featured Image -->
              

              <!-- Email -->
              <div class="form-group">
                <label for="email">Email</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="you@yourdomain.com">
              </div>

              <!-- Job Title -->
              <div class="form-group">
                <label for="job-title">Job Title</label>
                <input type="text" class="form-control" id="job-title" name="job_title" placeholder="Job Title">
              </div>
              <div class="form-group">
                <label for="salary">Salary</label>
                <input type="text" class="form-control" id="salary" name="salary" placeholder="Salary">
              </div>
              <div class="form-group">
                <label for="job_link">Job Link</label>
                <input type="text" class="form-control" id="job_link" name="job_link" placeholder="Job Link">
              </div>
              <div class="form-group">
                <label for="requirements">Requirment</label>
                <input type="text" class="form-control" id="requirements" name="requirements" placeholder="requirements">
              </div>
              <div class="form-group">
                <label for="keywords">Keywords</label>
                <input type="text" class="form-control" id="keywords" name="keywords" placeholder="keywords">
              </div>

              <!-- Location -->
              <div class="form-group">
                <label for="job-location">Location</label>
                <input type="text" class="form-control" id="job-location" name="location" placeholder="e.g. New York">
              </div>

              <!-- Region -->
              <!-- <div class="form-group">
                <label for="job-region">Job Region</label>
                <select class="selectpicker border rounded" id="job-region" name="region" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Region">
                  <option>Anywhere</option>
                  <option>San Francisco</option>
                  <option>Palo Alto</option>
                  <option>New York</option>
                  <option>Manhattan</option>
                  <option>Ontario</option>
                  <option>Toronto</option>
                  <option>Kansas</option>
                  <option>Mountain View</option>
                </select>
              </div> -->

              <!-- Job Type -->
              <div class="form-group">
                <label for="job-type">Job Type</label>
                <select class="selectpicker border rounded" id="job-type" name="job_type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Job Type">
                  <option>Part Time</option>
                  <option>Full Time</option>
                </select>
              </div>

              <!-- Job Description -->
              
              <div class="form-group">
                <label for="job-description">Job Description</label>
                <div class="editor" id="editor-1" >
                  <p>Write Job Description!</p>
                </div>
              </div>
              <input type="hidden" name="description" id="description_hidden">

              <div class="row align-items-center mb-5">
                <div class="col-lg-4 ml-auto">
                  <div class="row">
                    <div class="col-6">
                      <a href="#" class="btn btn-block btn-light btn-md">
                        <span class="icon-open_in_new mr-2"></span>Preview
                      </a>
                    </div>
                    <div class="col-6">
                      <button type="submit" class="btn btn-block btn-primary btn-md">Save Job</button>
                    </div>
                  </div>
                </div>
              </div>

            </form>

    </section>


@include('layout.footer')

<script>
document.getElementById("postJobForm").addEventListener("submit", function(e) {
    e.preventDefault();

    // Only get the HTML inside .ql-editor
    let editorData = document.querySelector("#editor-1 .ql-editor").innerHTML;
    document.getElementById("description_hidden").value = editorData;

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('job.postJobProcess') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            alert(res.message);
            $("#postJobForm")[0].reset();
            document.querySelector("#editor-1 .ql-editor").innerHTML = "<p>Write Job Description!</p>";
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



