@include('layout.header')

<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');">
  <div class="container">
    <h1 class="text-white font-weight-bold">Company Profile</h1>
  </div>
</section>

<section class="site-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 mb-5">

        <h2 class="mb-4">Company Profile</h2>

        <form action="{{ route('profile.update') }}" method="POST" class="p-4 border rounded">
            @csrf

            <div class="row form-group">
                <div class="col-md-12 mb-3 mb-md-0">
                    <label class="text-black">Company Name</label>
                    <input type="text" name="company_name" class="form-control" value="{{ $user->full_name }}">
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

            <!-- <div class="row form-group">
                <div class="col-md-12 mb-3 mb-md-0">
                    <label class="text-black">Company Website</label>
                    <input type="text" name="company_website" class="form-control" value="{{ $user->company_website }}">
                </div>
            </div>

            <div class="row form-group">
                <div class="col-md-12 mb-3 mb-md-0">
                    <label class="text-black">Company Address</label>
                    <textarea name="company_address" class="form-control" rows="3">{{ $user->company_address }}</textarea>
                </div>
            </div> -->

            <div class="row form-group">
              <div class="col-md-12">
                <button type="submit" class="btn px-4 btn-primary text-white">Update Company Profile</button>
              </div>
            </div>

        </form>

      </div>
    </div>
  </div>
</section>

@include('layout.footer')
