@if (isset($breadcrumbs) && !empty($breadcrumbs))
    <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
            @foreach ($breadcrumbs as $breadcrumb)
                @if (isset($breadcrumb['active']) && $breadcrumb['active'] == true)
                    <span class="breadcrumb-item active">{{ $breadcrumb['title'] }}</span>
                @else
                    <a class="breadcrumb-item" href="{{ (isset($breadcrumb['link']) && !empty($breadcrumb['link'])) ? $breadcrumb['link'] : 'javascript:void(0)' }}">{{ $breadcrumb['title'] }}</a>
                @endif
            @endforeach
        </nav>
    </div><!-- br-pageheader -->
@endif