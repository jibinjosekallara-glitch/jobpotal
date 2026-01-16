<!DOCTYPE html>
<html>
<head>
    <title>Job Application</title>
</head>
<body>
    <h2>Hello {{ $name }},</h2>

<p>Your application has been submitted successfully.</p>

<p><strong>Job Title:</strong> {{ $job->job_title }}</p>
<p><strong>Company:</strong> {{ $job->company_name }}</p>

<p>We wish you good luck 🍀</p>

<br>
<p>Thanks,<br>Job Portal Team</p>

</body>
</html>
