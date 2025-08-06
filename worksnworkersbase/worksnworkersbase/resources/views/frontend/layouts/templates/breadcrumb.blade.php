<section>
    <div class="block no-padding  gray">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner2">
                        <div class="inner-title2">
                            <h3>{{ isset($page_title) ? $page_title : '' }}</h3>
                        </div>
                        <div class="page-breacrumbs">
                            @if (isset($breadcrumbs) && !empty($breadcrumbs))
                                <ul class="breadcrumbs">
                                    @foreach ($breadcrumbs as $breadcrumb)
                                        <li>
                                            @if (isset($breadcrumb['active']) && $breadcrumb['active'] == true)
                                                <a href="javascript:void(0)">{{ $breadcrumb['title'] }}</a>
                                            @else
                                                <a href="{{ (isset($breadcrumb['link']) && !empty($breadcrumb['link'])) ? $breadcrumb['link'] : 'javascript:void(0)' }}">{{ $breadcrumb['title'] }}</a>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
