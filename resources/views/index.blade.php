@include('layout.header')
    <section class="section-hero home-section overlay inner-page bg-image" 
         style="background-image: url('{{ asset('jobboard-master/images/hero_1.jpg') }}');" 
         id="home-section">


      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-md-12">
            <div class="mb-5 text-center">
              <h1 class="text-white font-weight-bold">The Easiest Way To Get Your Dream Job</h1>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate est, consequuntur perferendis.</p>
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
    
   <section class="py-5 bg-image overlay-primary fixed overlay" id="next"
    style="background-image: url('{{ asset('jobboard-master/images/hero_1.jpg') }}');">

      <div class="container">
        <div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="section-title mb-2 text-white">JobBoard Site Stats</h2>
            <p class="lead text-white">Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita unde officiis recusandae sequi excepturi corrupti.</p>
          </div>
        </div>
        <div class="row pb-0 block__19738 section-counter">

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="1930">0</strong>
            </div>
            <span class="caption">Candidates</span>
          </div>

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="54">0</strong>
            </div>
            <span class="caption">Jobs Posted</span>
          </div>

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="120">0</strong>
            </div>
            <span class="caption">Jobs Filled</span>
          </div>

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="550">0</strong>
            </div>
            <span class="caption">Companies</span>
          </div>

            
        </div>
      </div>
    </section>

    

    <section class="site-section">
      <div class="container">

        <div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="section-title mb-2">
    {{ number_format($jobs->total()) }} Job{{ $jobs->total() > 1 ? 's' : '' }} Listed
</h2>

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


        
       
      </div>
    </section>

    <section class="py-5 bg-image overlay-primary fixed overlay" style="background-image: url('{{ asset('jobboard-master/images/hero_1.jpg') }}');">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-8">
            <h2 class="text-white">Looking For A Job?</h2>
            <p class="mb-0 text-white lead">Lorem ipsum dolor sit amet consectetur adipisicing elit tempora adipisci impedit.</p>
          </div>
          <div class="col-md-3 ml-auto">
            <a href="#" class="btn btn-warning btn-block btn-lg">Sign Up</a>
          </div>
        </div>
      </div>
    </section>

    
    <section class="site-section py-4">
      <div class="container">
  
        <div class="row align-items-center">
          <div class="col-12 text-center mt-4 mb-5">
            <div class="row justify-content-center">
              <div class="col-md-7">
                <h2 class="section-title mb-2">Company We've Helped</h2>
                <p class="lead">Porro error reiciendis commodi beatae omnis similique voluptate rerum ipsam fugit mollitia ipsum facilis expedita tempora suscipit iste</p>
              </div>
            </div>
            
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="{{ asset('jobboard-master/images/logo_mailchimp.svg')}}" alt="Image" class="img-fluid logo-1">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="{{ asset('jobboard-master/images/logo_paypal.svg')}}" alt="Image" class="img-fluid logo-2">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="{{ asset('jobboard-master/images/logo_stripe.svg')}}" alt="Image" class="img-fluid logo-3">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="{{ asset('jobboard-master/images/logo_visa.svg')}}" alt="Image" class="img-fluid logo-4">
          </div>

          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="{{ asset('jobboard-master/images/logo_apple.svg')}}" alt="Image" class="img-fluid logo-5">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="{{ asset('jobboard-master/images/logo_tinder.svg')}}" alt="Image" class="img-fluid logo-6">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="{{ asset('jobboard-master/images/logo_sony.svg')}}" alt="Image" class="img-fluid logo-7">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="{{ asset('jobboard-master/images/logo_airbnb.svg')}}" alt="Image" class="img-fluid logo-8">
          </div>
        </div>
      </div>
    </section>


    <section class="bg-light pt-5 testimony-full">
        
        <div class="owl-carousel single-carousel">

        
          <div class="container">
            <div class="row">
              <div class="col-lg-6 align-self-center text-center text-lg-left">
                <blockquote>
                  <p>&ldquo;Soluta quasi cum delectus eum facilis recusandae nesciunt molestias accusantium libero dolores repellat id in dolorem laborum ad modi qui at quas dolorum voluptatem voluptatum repudiandae.&rdquo;</p>
                  <p><cite> &mdash; Corey Woods, @Dribbble</cite></p>
                </blockquote>
              </div>
              <div class="col-lg-6 align-self-end text-center text-lg-right">
                <img src="{{ asset('jobboard-master/images/person_transparent_2.png')}}" alt="Image" class="img-fluid mb-0">
              </div>
            </div>
          </div>

          <div class="container">
            <div class="row">
              <div class="col-lg-6 align-self-center text-center text-lg-left">
                <blockquote>
                  <p>&ldquo;Soluta quasi cum delectus eum facilis recusandae nesciunt molestias accusantium libero dolores repellat id in dolorem laborum ad modi qui at quas dolorum voluptatem voluptatum repudiandae.&rdquo;</p>
                  <p><cite> &mdash; Chris Peters, @Google</cite></p>
                </blockquote>
              </div>
              <div class="col-lg-6 align-self-end text-center text-lg-right">
                <img src="{{ asset('jobboard-master/images/person_transparent.png')}}" alt="Image" class="img-fluid mb-0">
              </div>
            </div>
          </div>

      </div>

    </section>

    <section class="pt-5 bg-image overlay-primary fixed overlay"
         style="background-image: url('{{ asset('jobboard-master/images/hero_1.jpg') }}');">

      <div class="container">
        <div class="row">
          <div class="col-md-6 align-self-center text-center text-md-left mb-5 mb-md-0">
            <h2 class="text-white">Get The Mobile Apps</h2>
            <p class="mb-5 lead text-white">Lorem ipsum dolor sit amet consectetur adipisicing elit tempora adipisci impedit.</p>
            <p class="mb-0">
              <a href="#" class="btn btn-dark btn-md px-4 border-width-2"><span class="icon-apple mr-3"></span>App Store</a>
              <a href="#" class="btn btn-dark btn-md px-4 border-width-2"><span class="icon-android mr-3"></span>Play Store</a>
            </p>
          </div>
          <div class="col-md-6 ml-auto align-self-end">
            <img src="{{ asset('jobboard-master/images/apps.png')}}" alt="Free Website Template by Free-Template.co" class="img-fluid">
          </div>
        </div>
      </div>
    </section>
 @include('layout.footer')   
    