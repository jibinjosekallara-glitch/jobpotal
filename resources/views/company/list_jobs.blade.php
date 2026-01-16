@include('layout.header')

<!-- HERO SECTION -->
<section class="section-hero home-section overlay inner-page bg-image" 
         style="background-image: url('{{ asset('jobboard-master/images/hero_1.jpg') }}');" 
         id="home-section">

      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-md-12">
            <div class="mb-5 text-center">
              <h1 class="text-white font-weight-bold">The Easiest Way To Get Your Dream Job</h1>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate, quas fugit ex!</p>
            </div>
            <form method="post" class="search-jobs-form">
              <div class="row mb-5">
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <input type="text" class="form-control form-control-lg" placeholder="Job title, Company...">
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <select class="selectpicker" data-style="btn-white btn-lg" data-width="100%" data-live-search="true" title="Select Region">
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
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <select class="selectpicker" data-style="btn-white btn-lg" data-width="100%" data-live-search="true" title="Select Job Type">
                    <option>Part Time</option>
                    <option>Full Time</option>
                  </select>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <button type="submit" class="btn btn-primary btn-lg btn-block text-white btn-search"><span class="icon-search icon mr-2"></span>Search Job</button>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12 popular-keywords">
                  <h3>Trending Keywords:</h3>
                  <ul class="keywords list-unstyled m-0 p-0">
                    <li><a href="#" class="">UI Designer</a></li>
                    <li><a href="#" class="">Python</a></li>
                    <li><a href="#" class="">Developer</a></li>
                  </ul>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <a href="#next" class="scroll-button smoothscroll">
        <span class=" icon-keyboard_arrow_down"></span>
      </a>
      </section>

      <!-- JOB LISTINGS -->
      <section class="site-section" id="next">
          <div class="container">
              <div class="row mb-5 justify-content-center">
                  <div class="col-md-7 text-center">
                      <h2 class="section-title mb-2">{{ $jobs->total() }} Jobs Listed</h2>
                  </div>
              </div>
              <div class="table-responsive">
              <table class="table table-bordered table-hover">
                  <thead class="thead-dark">
                      <tr>
                          <th>Logo</th>
                          <th>Job Title</th>
                          <th>Company</th>
                          <th>Location</th>
                          <th>Type</th>
                          <th width="120">Actions</th>
                      </tr>
                  </thead>

                  <tbody>
                      @forelse($jobs as $job)
                      <tr>
                          <td>
                              @if($job->user_photo)
                              
                                  <img src="{{ asset('storage/' . $job->user_photo) }}" class="img-fluid" alt="Job Image" style="width:30%" >
                              @else
                                  <img src="{{ asset('images/job_logo_default.jpg') }}" 
                                       style="width:60px; height:60px; object-fit:cover;">
                              @endif
                          </td>

                          <td>{{ $job->job_title }}</td>
                          <td>{{ $job->company_name }}</td>
                          <td>{{ $job->location }}</td>

                          <td>
                              <span class="badge {{ $job->job_type == 'Part Time' ? 'badge-danger' : 'badge-success' }}">
                                  {{ $job->job_type }}
                              </span>
                          </td>

                          <td>
                              <a href="{{ route('job.edit', $job->id) }}"
                                 class="btn btn-sm btn-primary mb-1">Edit</a>

                              <button onclick="deleteJob({{ $job->id }})"
                                      class="btn btn-sm btn-danger mb-1">
                                  Delete
                              </button>
                          </td>
                      </tr>
                      @empty
                      <tr>
                          <td colspan="6" class="text-center">No jobs found.</td>
                      </tr>
                      @endforelse
                  </tbody>
              </table>

            </div>
              <div class="row pagination-wrap">
                  <div class="col-md-12 text-center">
                      {{ $jobs->links() }}
                  </div>
              </div>
          </div>
      </section>


@include('layout.footer')
