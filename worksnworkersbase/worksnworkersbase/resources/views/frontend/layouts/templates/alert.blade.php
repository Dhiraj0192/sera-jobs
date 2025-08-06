<section>
    {{-- <div class="mt-1"> --}}
        <div class="container mt-1 px-0">
            <div class="row">
                <div class="col-lg-12 column">
                    
                    @if ($message = Session::get('status'))
                    <div class="alert alert-success alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <i class="la la-check"></i> {{ $message }}
                    </div>
                    @endif

                    @if ($message = Session::get('flash_success'))
                    <div class="alert alert-success alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <i class="la la-check"></i> {{ $message }}
                    </div>
                    @endif
                    
                    @if ($message = Session::get('flash_error'))
                    <div class="alert alert-danger alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <i class="la la-exclamation-triangle"></i> {{ $message }}
                    </div>
                    @endif
                    
                    @if ($message = Session::get('flash_warning'))
                    <div class="alert alert-warning alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <i class="la la-exclamation-triangle"></i> {{ $message }}
                    </div>
                    @endif
                    
                    @if ($message = Session::get('flash_info'))
                    <div class="alert alert-info alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <i class="la la-info"></i> {{ $message }}
                    </div>
                    @endif
                    
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong><i class="la la-exclamation-triangle"></i> Please check the form below for errors</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li class="mb-0"><i class="la la-arrow-right"></i> {!! $error !!}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                </div>
            </div>
        </div>
    {{-- </div> --}}
</section>