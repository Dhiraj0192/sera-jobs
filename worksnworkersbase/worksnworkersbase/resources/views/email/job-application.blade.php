<!doctype html>
<html>
<body style="margin: 0 auto; font-family: Verdana, Geneva, Tahoma, sans-serif;">
    <p>Dear {{ $employer->name }},</p>
	<p>Someone has applied to your job posting.</p>
	<p><strong><u>Job Details:</u></strong></p>
    <p><strong>Title: </strong> {{ $job->title }}</p>
    <p><a href="{{ route('job.show', $job->slug) }}"><strong>View Job</strong></a></p>

	<p><strong><u>Candidate Details:</u></strong></p>
    <p><strong>Name: </strong> {{ $candidate->name }}</p>
    <p><strong>Email: </strong> {{ $candidate->email }}</p>
    <p><strong>Phone: </strong> {{ $candidate->phone }}</p>
    <p><strong>Address: </strong> {{ $candidate->address }}</p>
    @if ($candidate->cv_path)
        <p><strong>Cv: </strong> {{ $candidate->cv_path }}</p>
    @endif
    <p><strong>Image: </strong> <img style="max-width: 50px;" src="{{ $candidate->image_path }}" alt=""></p>
    <p><strong>Cover Letter: </strong> {{ $jobApplication->cover_letter }}</p>
    @if (!empty($jobApplication->cover_letter_file) && Storage::disk('uploads')->exists($jobApplication->cover_letter_file))
        <p><strong>Cover Letter File: </strong> <a href="{{ $jobApplication->cover_letter_path }}" target="_blank">Open</a></p>
    @endif
    <p><a href="{{ route('employer.jobs.job-application', $jobApplication->id) }}"><strong>View Job Application</strong></a></p>
</body>

</html>