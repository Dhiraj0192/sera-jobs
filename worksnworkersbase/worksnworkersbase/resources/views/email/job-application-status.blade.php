<!doctype html>
<html>
<body style="margin: 0 auto; font-family: Verdana, Geneva, Tahoma, sans-serif;">
    <p>Dear {{ $candidate->name }},</p>
    @if ($statusText == 'Accepted')
        @php $emoText = "Congratulations, "; @endphp
    @elseif ($statusText == 'Declined')
        @php $emoText = "We are sad to inform you that "; @endphp
    @endif
    
    <p>{{ $emoText }} your application for the job &quot;{{ $job->title }}&quot; has been {{ $statusText }}.</p>

	<p><strong><u>Job Details:</u></strong></p>
    <p><strong>Title: </strong> {{ $job->title }}</p>
    <p><a href="{{ route('job.show', $job->slug) }}"><strong>View Job</strong></a></p>
</body>

</html>