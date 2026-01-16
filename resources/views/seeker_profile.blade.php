@include('layout.header')

<section class="section-hero home-section overlay inner-page bg-image" 
         style="background-image: url('{{ asset('jobboard-master/images/hero_1.jpg') }}');" 
         id="home-section">
  <div class="container">
    <h1 class="text-white font-weight-bold">My Profile</h1>
  </div>
</section>

<section class="site-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 mb-5">

        <h2 class="mb-4">User Profile</h2>

        <form action="{{ route('profile.update') }}" method="POST" class="p-4 border rounded">
    @csrf



          <div class="row form-group">
            <div class="col-md-12 mb-3 mb-md-0">
              <label class="text-black">Full Name</label>
              <input type="text" name="name" class="form-control" value="{{ $user->full_name }}">
            </div>
          </div>

          <div class="row form-group">
            <div class="col-md-12 mb-3 mb-md-0">
              <label class="text-black">Email</label>
              <input type="email" class="form-control" value="{{ $user->email }}" disabled>
            </div>
          </div>

          <div class="row form-group">
            <div class="col-md-12 mb-3 mb-md-0">
              <label class="text-black">Phone</label>
              <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
            </div>
          </div>

          @if($user->usertype == 1)
          <div class="row form-group">
            <div class="col-md-12 mb-3 mb-md-0">
              <label class="text-black">Experience</label>
              <input type="text" name="experience" class="form-control" value="{{ $user->experience }}">
            </div>
          </div>

          <div class="row form-group">
            <div class="col-md-12 mb-3 mb-md-0">
              <label class="text-black">Skills</label>
              <input type="text" name="skills" class="form-control" value="{{ $user->skills }}">
            </div>
          </div>
          @endif

          <div class="row form-group">
            <div class="col-md-12">
              <button type="submit" class="btn px-4 btn-primary text-white">Update Profile</button>
            </div>
          </div>

        </form>

      </div>
    </div>
  </div>
</section>

@include('layout.footer')
