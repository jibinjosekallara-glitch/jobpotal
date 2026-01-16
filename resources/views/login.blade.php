
@include('layout.header')
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Sign Up/Login</h1>
            <div class="custom-breadcrumbs">
              <a href="#">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Log In</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="site-section">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-5">
            <h2 class="mb-4">Sign Up To JobBoard</h2>

            <form action="#" method="POST" class="p-4 border rounded" id="registerForm" enctype="multipart/form-data">
    @csrf
    <h4 class="mb-3">Job Seeker Registration</h4>

    <div class="row form-group mb-4">
        <div class="col-md-12 mb-3 mb-md-0">
            <label class="text-black" for="usertype">User Type</label>
            <select id="usertype" name="usertype" class="form-control" required>
                <option value="">Select Type</option>
                <option value="1">Seeker</option>
                <option value="2">Company</option>
            </select>
        </div>
    </div>

    <!-- Full Name -->
    <div class="row form-group">
        <div class="col-md-12 mb-3 mb-md-0">
            <label class="text-black" for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Enter your name" required>
        </div>
    </div>

    <!-- Email -->
    <div class="row form-group">
        <div class="col-md-12 mb-3 mb-md-0">
            <label class="text-black" for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="Email address" required>
        </div>
    </div>

    <!-- Phone -->
    <div class="row form-group">
        <div class="col-md-12 mb-3 mb-md-0">
            <label class="text-black" for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" class="form-control" placeholder="Mobile number" required>
        </div>
    </div>
     <!-- Username -->
    <div class="row form-group">
        <div class="col-md-12 mb-3 mb-md-0">
            <label class="text-black" for="password">Username</label>
            <input type="text" id="username" name="username" class="form-control" placeholder="Username" required>
        </div>
    </div>

    <!-- Password -->
    <div class="row form-group">
        <div class="col-md-12 mb-3 mb-md-0">
            <label class="text-black" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
        </div>
    </div>

    <!-- Re-Type Password -->
    <div class="row form-group mb-4">
        <div class="col-md-12 mb-3 mb-md-0">
            <label class="text-black" for="password_confirmation">Re-Type Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-type Password" required>
        </div>
    </div>

    <!-- Experience -->
    <div class="row form-group mb-4" id="experience_box">
        <div class="col-md-12 mb-3 mb-md-0">
            <label class="text-black" for="experience">Experience Level</label>
            <select id="experience" name="experience" class="form-control" required>
                <option value="">Select experience</option>
                <option value="Fresher">Fresher</option>
                <option value="1-2 years">1-2 years</option>
                <option value="3-5 years">3-5 years</option>
                <option value="5+ years">5+ years</option>
            </select>
        </div>
    </div>

    <!-- Skills -->
    <div class="row form-group mb-4" id="skills_box">
        <div class="col-md-12 mb-3 mb-md-0">
            <label class="text-black" for="skills">Skills</label>
            <input type="text" id="skills" name="skills" class="form-control" placeholder="Eg: PHP, Laravel, JavaScript">
        </div>
    </div>
    <div class="form-group" >
                <label>Upload Featured Image</label><br>
                <label class="btn btn-primary btn-md btn-file">
                  Browse File
                  <input type="file" name="photo" hidden>
                </label>
     </div>

    <!-- Submit Button -->
    <div class="row form-group">
        <div class="col-md-12">
           <input type="submit" id="registerBtn" value="Register" class="btn px-4 btn-primary text-white">

        </div>
    </div>

</form>

          </div>
          <div class="col-lg-6">
            <h2 class="mb-4">Log In To JobBoard</h2>
            <form id="loginForm"  class="p-4 border rounded" method="POST">
              @csrf
              <div class="row form-group">
                <div class="col-md-12 mb-3 mb-md-0">
                  <label class="text-black" for="fname">Username</label>
                  <input type="text" id="username" name="username" class="form-control" placeholder="Username">
                </div>
              </div>
              <div class="row form-group mb-4">
                <div class="col-md-12 mb-3 mb-md-0">
                  <label class="text-black" for="fname">Password</label>
                  <input type="password" id="password" name="password" class="form-control" placeholder="Password">
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <input type="submit" value="Log In" class="btn px-4 btn-primary text-white">
                </div>
              </div>

            </form>
          </div>
        </div>
      </div>
    </section>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>

$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        var formData = $(this).serialize(); // serialize form fields

        $.ajax({
            url: "{{ route('login') }}",
            type: "POST",
            data: formData,
            beforeSend: function() {
                $('.boxed-btn').prop('disabled', true).text('Logging in...');
            },
            success: function(response) {
                $('.boxed-btn').prop('disabled', false).text('Login');
                // Redirect to dashboard/home
                window.location.href = response.redirect || "{{ url('/index') }}";
            },
            error: function(xhr) {
                $('.boxed-btn').prop('disabled', false).text('Login');
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let messages = Object.values(errors).flat().join('\n');
                    alert(messages);
                } else if (xhr.responseJSON?.message) {
                    alert(xhr.responseJSON.message);
                } else {
                    alert('Login failed. Please check your credentials.');
                }
            }
        });
    });
});

$(document).ready(function() {

    $('#registerForm').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('register.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            beforeSend: function () {
                $('#registerBtn').prop('disabled', true).text('Registering...');
            },

            success: function (response) {
                $('#registerBtn').prop('disabled', false).text('Sign Up');

                alert('Registration successful!');
                window.location.href = "{{ url('/login') }}";
            },

            error: function (xhr) {
                $('#registerBtn').prop('disabled', false).text('Sign Up');

                let errors = xhr.responseJSON?.errors;

                if (errors) {
                    let messages = Object.values(errors).flat().join("\n");
                    alert(messages);
                } else {
                    alert("Something went wrong. Please try again.");
                }
            }
        });
    });

});

document.addEventListener("DOMContentLoaded", function () {
    const usertype = document.getElementById("usertype");
    const experienceBox = document.getElementById("experience_box");
    const skillsBox = document.getElementById("skills_box");
    const experienceField = document.getElementById("experience");
    const skillsField = document.getElementById("skills");

    // Hide by default
    experienceBox.style.display = "none";
    skillsBox.style.display = "none";
    experienceField.required = false;
    skillsField.required = false;

    usertype.addEventListener("change", function () {
        if (this.value == "1") { 
            // Seeker
            experienceBox.style.display = "block";
            skillsBox.style.display = "block";
            experienceField.required = true;
            skillsField.required = true;
        } else {
            // Company
            experienceBox.style.display = "none";
            skillsBox.style.display = "none";
            experienceField.required = false;
            skillsField.required = false;
        }
    });
});



</script>


    @include('layout.footer')