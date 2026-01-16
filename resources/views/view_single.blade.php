@include('layout.header')

<!-- HERO -->
<section class="section-hero overlay inner-page bg-image" 
         style="background-image: url('{{ asset('images/hero_1.jpg') }}');"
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

    <!-- JOB HEADER -->
    <div class="row align-items-center mb-5">
      <div class="col-lg-8 mb-4 mb-lg-0">
        <div class="d-flex align-items-center">

          <!-- COMPANY LOGO -->
          <div class="border p-2 d-inline-block mr-3 rounded">
            @if($job->company_photo)
              <img src="{{ asset('storage/'.$job->company_photo) }}" 
                   style="width:80px; height:80px; object-fit:cover;">
            @else
              <img src="{{ asset('images/job_logo_default.jpg') }}" 
                   style="width:80px; height:80px; object-fit:cover;">
            @endif
          </div>

          <!-- JOB TITLE & COMPANY -->
          <div>
            <h2>{{ $job->job_title }}</h2>

            <div>
              <span class="ml-0 mr-2 mb-2">
                <span class="icon-briefcase mr-2"></span>{{ $job->company_name }}
              </span>

              <span class="m-2">
                <span class="icon-room mr-2"></span>{{ $job->location }}
              </span>

              <span class="m-2">
                <span class="icon-clock-o mr-2"></span>
                <span class="text-primary">{{ $job->job_type }}</span>
              </span>
            </div>

          </div>
        </div>
      </div>

      <!-- APPLY + SAVE BUTTONS -->
      <div class="col-lg-4">
        <div class="row">
          <div class="col-6">
            <a href="#" class="btn btn-block btn-light btn-md">
              <span class="icon-heart-o mr-2 text-danger"></span>Save Job
            </a>
          </div>
          <div class="col-6">
            <a href="{{ route('job.apply', $job->id) }}" class="btn btn-block btn-primary btn-md">
              Apply Now
            </a>
          </div>
        </div>
      </div>

    </div>


    <!-- JOB DETAILS -->
    <div class="row">
      <div class="col-lg-8">

        <!-- JOB DESCRIPTION -->
        <div class="mb-5">
    <h3 class="h5 d-flex align-items-center mb-4 text-primary">
        <span class="icon-align-left mr-3"></span>Job Description
    </h3>

    {!! $job->description !!}
</div>



        <div class="row mb-5">
          <div class="col-6">
            <a href="#" class="btn btn-block btn-light btn-md">
              <span class="icon-heart-o mr-2 text-danger"></span>Save Job
            </a>
          </div>
          <div class="col-6">
            <a href="{{ route('job.apply', $job->id) }}" class="btn btn-block btn-primary btn-md">
              Apply Now
            </a>
          </div>
        </div>

      </div>

      <!-- RIGHT SIDEBAR -->
      <div class="col-lg-4">

        <div class="bg-light p-3 border rounded mb-4">
          <h3 class="text-primary mt-3 h5 pl-3 mb-3">Job Summary</h3>

          <ul class="list-unstyled pl-3 mb-0">
            <li class="mb-2"><strong>Published on:</strong> {{ date('M d, Y', $job->createtime) }}</li>
            <li class="mb-2"><strong>Vacancy:</strong> {{ $job->vacancy ?? 'N/A' }}</li>
            <li class="mb-2"><strong>Employment:</strong> {{ $job->job_type }}</li>
            <li class="mb-2"><strong>Experience:</strong> {{ $job->experience ?? 'N/A' }}</li>
            <li class="mb-2"><strong>Job Location:</strong> {{ $job->location }}</li>
            <li class="mb-2"><strong>Salary:</strong> {{ $job->salary ?? 'Not disclosed' }}</li>
            <li class="mb-2"><strong>Gender:</strong> {{ $job->gender ?? 'Any' }}</li>
            
          </ul>
        </div>

      </div>
    </div>

  </div>
</section>

@include('layout.footer')
