<div class="profile-sidebar">
    <span class="close-profile"><i class="la la-close"></i></span>
    <div class="can-detail-s">
        <div class="cst"><img src="{{ $loggedInUser->image_thumb_path }}" alt="" /></div>
        <h3>{{ $loggedInUser->name }}</h3>
        {{-- <span><i>UX / UI Designer</i> at Atract Solutions</span> --}}
        {{-- <p><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="5330213632273a25363f322a362120636b6b13343e323a3f7d303c3e">[email&#160;protected]</a></p> --}}
        <p><a href="mailto:{{ $loggedInUser->email }}">{{ $loggedInUser->email }}</a></p>
        <p>Member Since, {{ date('Y', strtotime($loggedInUser->created_at)) }}</p>
        @if (!empty($loggedInUser->address))
            <p><i class="la la-map-marker"></i>{{ $loggedInUser->address }}</p>
        @endif
    </div>
    <div class="tree_widget-sec">
        @include('candidate.layouts.templates.sidebar-navigation')
    </div>
</div><!-- Profile Sidebar -->