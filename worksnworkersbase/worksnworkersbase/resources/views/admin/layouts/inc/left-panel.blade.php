<!-- ########## START: LEFT PANEL ########## -->
<div class="br-logo">
    <a href="{{ route('admin.dashboard') }}">
        @if(!empty($setting->site_logo) && Storage::disk('uploads')->exists($setting->site_logo))
            <span>[</span><img class="admin-site-logo" src="{{ $setting->site_logo_path }}" alt="{{ $setting->site_name }}"/><span>]</span>
        @else
            <span>[</span>{{ config('app.name') }}<span>]</span>
        @endif
    </a>
</div>
<div class="br-sideleft overflow-y-auto">
    <label class="sidebar-label pd-x-15 mg-t-20">Navigation</label>
    <div class="br-sideleft-menu">
        <a href="{{ route('admin.dashboard') }}" class="br-menu-link {{ (request()->is('admin/dashboard')) ? 'active' : '' }}">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-speedometer-outline tx-22"></i>
                <span class="menu-item-label">Dashboard</span>
            </div><!-- menu-item -->
        </a><!-- br-menu-link -->

        <a href="#" class="br-menu-link {{ (request()->is('admin/pages*')) ? 'active show-sub' : '' }}">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-document tx-22"></i>
                <span class="menu-item-label">Pages</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a><!-- br-menu-link -->
        <ul class="br-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{ route('admin.pages.index') }}" class="nav-link {{ (request()->is('admin/pages')) ? 'active' : '' }}">All Pages</a></li>
            <li class="nav-item"><a href="{{ route('admin.pages.create') }}" class="nav-link {{ (request()->is('admin/pages/create')) ? 'active' : '' }}">Add New</a></li>
        </ul>

        <a href="#" class="br-menu-link {{ (request()->is('admin/categories*')) ? 'active show-sub' : '' }}">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-keypad-outline tx-22"></i>
                <span class="menu-item-label">Categories</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a><!-- br-menu-link -->
        <ul class="br-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{ route('admin.categories.index') }}" class="nav-link {{ (request()->is('admin/categories')) ? 'active' : '' }}">All Categories</a></li>
            <li class="nav-item"><a href="{{ route('admin.categories.create') }}" class="nav-link {{ (request()->is('admin/categories/create')) ? 'active' : '' }}">Add New</a></li>
        </ul>

        <a href="{{ route('admin.jobs.index') }}" class="br-menu-link {{ (request()->is('admin/jobs')) ? 'active' : '' }}">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-briefcase-outline tx-22"></i>
                <span class="menu-item-label">Jobs</span>
            </div><!-- menu-item -->
        </a><!-- br-menu-link -->
        
        

        <a href="#" class="br-menu-link {{ (request()->is('admin/blogs*')) ? 'active show-sub' : '' }}">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-document tx-22"></i>
                <span class="menu-item-label">Blogs</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a><!-- br-menu-link -->
        <ul class="br-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{ route('admin.blogs.index') }}" class="nav-link {{ (request()->is('admin/blogs')) ? 'active' : '' }}">All Blogs</a></li>
            <li class="nav-item"><a href="{{ route('admin.blogs.create') }}" class="nav-link {{ (request()->is('admin/blogs/create')) ? 'active' : '' }}">Add New</a></li>
        </ul>

        <a href="#" class="br-menu-link {{ (request()->is('admin/sliders*')) ? 'active show-sub' : '' }}">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-images tx-22"></i>
                <span class="menu-item-label">Slider</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a><!-- br-menu-link -->
        <ul class="br-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{ route('admin.sliders.index') }}" class="nav-link {{ (request()->is('admin/sliders')) ? 'active' : '' }}">All Sliders</a></li>
            <li class="nav-item"><a href="{{ route('admin.sliders.create') }}" class="nav-link {{ (request()->is('admin/sliders/create')) ? 'active' : '' }}">Add New</a></li>
        </ul>

        <a href="#" class="br-menu-link {{ (request()->is('admin/users*') && request()->path() != 'admin/users/' . auth()->user()->id . '/edit') ? 'active show-sub' : '' }}">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-people-outline tx-22"></i>
                <span class="menu-item-label">Users</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a><!-- br-menu-link -->
        <ul class="br-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{ route('admin.users.type', ['type' => 'employers']) }}" class="nav-link {{ (request()->is('admin/users/employers')) ? 'active' : '' }}">Employers</a></li>
            <li class="nav-item"><a href="{{ route('admin.users.type', ['type' => 'candidates']) }}" class="nav-link {{ (request()->is('admin/users/candidates')) ? 'active' : '' }}">Candidates</a></li>
        </ul>
    
        <a href="{{ route('admin.guest-cvs.index') }}" class="br-menu-link {{ (request()->is('admin/uploaded-cvs')) ? 'active' : '' }}">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-cloud-upload-outline tx-22"></i>
                <span class="menu-item-label">Uploaded CVs</span>
            </div><!-- menu-item -->
        </a><!-- br-menu-link -->

        <a href="{{ route('admin.settings.index') }}" class="br-menu-link {{ (request()->is('admin/settins')) ? 'active' : '' }}">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-gear-outline tx-22"></i>
                <span class="menu-item-label">Setting</span>
            </div><!-- menu-item -->
        </a><!-- br-menu-link -->
    
        <a href="javascript:void(0)" class="br-menu-link" data-toggle="modal" data-target="#logoutModal">
            <div class="br-menu-item">
              <i class="menu-item-icon icon ion-log-out tx-20"></i>
              <span class="menu-item-label">Sign Out</span>
            </div><!-- menu-item -->
        </a>
    </div><!-- br-sideleft-menu -->
</div><!-- br-sideleft -->
<!-- ########## END: LEFT PANEL ########## -->