<ul class="menu-inner py-1">
    <!-- Dashboards -->
    <li class="menu-item {{config('global.active_tab') == 'dashboard' ? 'active' : ''}}">
        <a href="{{url('admin/dashboard')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-dashboard"></i>
            <div data-i18n="Dashboard">Dashboard</div>
        </a>
    </li>
    <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Master</span>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'category' ? 'active' : ''}}">
        <a href="{{url('admin/categories')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-category"></i>
            <div data-i18n="Category">Category</div>
        </a>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'tag_list' ? 'active' : ''}}">
        <a href="{{url('admin/tag')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-layout-sidebar"></i>
            <div data-i18n="Tags">Tags</div>
        </a>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'author_list' ? 'active' : ''}}">
        <a href="{{url('admin/author')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-layout-sidebar"></i>
            <div data-i18n="Author">Author</div>
        </a>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'script_list' ? 'active' : ''}}">
        <a href="{{url('admin/script')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-layout-sidebar"></i>
            <div data-i18n="Script">Script</div>
        </a>
    </li>
    <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Post</span>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'post_list' ? 'active' : ''}}">
        <a href="{{url('admin/posts')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-list"></i>
            <div data-i18n="Posts">Posts</div>
        </a>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'post_review' ? 'active' : ''}}">
        <a href="{{url('admin/posts/post-review')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-list"></i>
            <div data-i18n="Posts Review">Posts Review</div>
        </a>
    </li>
    <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Magazine</span>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'magazine_list' ? 'active' : ''}}">
        <a href="{{url('admin/magazine')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-book"></i>
            <div data-i18n="Magazines">Magazines</div>
        </a>
    </li>
    <li class="menu-header small text-uppercase">
        <span class="menu-header-text">CMS</span>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'contact_enquiry' ? 'active' : ''}}">
        <a href="{{url('admin/cms/contact-enquiries')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-list"></i>
            <div data-i18n="Contact Enquiries">Contact Enquiries</div>
        </a>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'join_us_registration' ? 'active' : ''}}">
        <a href="{{url('admin/cms/join-us-registrations')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-user-plus"></i>
            <div data-i18n="Join Us Registrations">Join Us Registrations</div>
        </a>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'social_media' ? 'active' : ''}}">
        <a href="{{url('admin/cms/social-media')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-list"></i>
            <div data-i18n="Social Media">Social Media</div>
        </a>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'contact_details' ? 'active' : ''}}">
        <a href="{{url('admin/cms/contact-details')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-list"></i>
            <div data-i18n="Contact Details">Contact Details</div>
        </a>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'about_us' ? 'active' : ''}}">
        <a href="{{url('admin/cms/about-us')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-list"></i>
            <div data-i18n="About Us">About Us</div>
        </a>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'pages' ? 'active' : ''}}">
        <a href="{{url('admin/cms/pages')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-list"></i>
            <div data-i18n="Pages">Pages</div>
        </a>
    </li>
    <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Settings</span>
    </li>
    <li class="menu-item {{config('global.active_tab') == 'profile' ? 'active' : ''}}">
        <a href="{{url('admin/profile')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-user-check"></i>
            <div data-i18n="My Profile">My Profile</div>
        </a>
    </li>
    <li class="menu-item ">
        <a href="{{url('admin/logout')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-logout"></i>
            <div data-i18n="Logout">Logout</div>
        </a>
    </li>
</ul>