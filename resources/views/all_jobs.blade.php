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
            <form method="GET" action="{{ route('job.list') }}" class="search-jobs-form">

              <div class="row mb-5">

                <!-- Keyword -->
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <input type="text"
                         name="keyword"
                         class="form-control form-control-lg"
                         placeholder="Job title, Company..."
                         value="{{ request('keyword') }}">
                </div>

                <!-- Location -->
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <select name="location"
                          class="selectpicker"
                          data-style="btn-white btn-lg"
                          data-width="100%"
                          data-live-search="true"
                          title="Select Region">
                    <option value="">Anywhere</option>
                    @foreach($locations as $location)
                      <option value="{{ $location }}" {{ request('location') == $location ? 'selected' : '' }}>
                        {{ $location }}
                      </option>
                    @endforeach
                  </select>
                </div>

                <!-- Job Type -->
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <select name="job_type"
                          class="selectpicker"
                          data-style="btn-white btn-lg"
                          data-width="100%"
                          title="Select Job Type">
                    <option value="">Any</option>
                    <option value="Full Time" {{ request('job_type') == 'Full Time' ? 'selected' : '' }}>Full Time</option>
                    <option value="Part Time" {{ request('job_type') == 'Part Time' ? 'selected' : '' }}>Part Time</option>
                  </select>
                </div>

                <!-- Submit -->
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <button type="submit"
                          class="btn btn-primary btn-lg btn-block text-white btn-search">
                    <span class="icon-search icon mr-2"></span>Search Job
                  </button>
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
                              @if($job->company_photo)
                              
                                  <img src="{{ asset('storage/' . $job->company_photo) }}" class="img-fluid" alt="Job Image" style="width:30%" >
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

                          <td class="text-center">
                            <a href="{{ route('job.view', $job->id) }}" 
                               class="btn btn-sm btn-info mb-1">
                                View
                            </a>

                            @if($job->job_link)
                                <a href="{{ route('job.apply', $job->id) }}" 
                                   class="btn btn-sm btn-success mb-1">
                                    Apply
                                </a>
                            @else
                                <a href="{{ route('job.apply', $job->id) }}" 
                                   class="btn btn-sm btn-success mb-1">
                                    Apply
                                </a>
                            @endif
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
                  <div class="col-md-6 text-center text-md-left mb-4 mb-md-0">
                      <span>
                          Showing {{ $jobs->firstItem() }}-{{ $jobs->lastItem() }}
                          Of {{ $jobs->total() }} Jobs
                      </span>
                  </div>

                  <div class="col-md-6 text-center text-md-right">
                      <div class="custom-pagination ml-auto">

                          {{-- PREVIOUS --}}
                          @if ($jobs->onFirstPage())
                              <span class="prev disabled">Prev</span>
                          @else
                              <a href="{{ $jobs->previousPageUrl() }}" class="prev">Prev</a>
                          @endif

                          {{-- PAGE NUMBERS --}}
                          <div class="d-inline-block">
                              @foreach ($jobs->getUrlRange(1, $jobs->lastPage()) as $page => $url)
                                  @if ($page == $jobs->currentPage())
                                      <a href="#" class="active">{{ $page }}</a>
                                  @else
                                      <a href="{{ $url }}">{{ $page }}</a>
                                  @endif
                              @endforeach
                          </div>

                          {{-- NEXT --}}
                          @if ($jobs->hasMorePages())
                              <a href="{{ $jobs->nextPageUrl() }}" class="next">Next</a>
                          @else
                              <span class="next disabled">Next</span>
                          @endif

                      </div>
                  </div>
              </div>
          </div>
      </section>


@include('layout.footer')
