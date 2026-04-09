<!-- Navbar Start -->
<div class="container-fluid p-0">
    <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0 px-lg-5 shadow-sm">
        <!-- Brand -->
        <a href="/home" class="navbar-brand ml-lg-3">
            <h1 class="m-0 text-uppercase text-primary">
                <i class="fa fa-book-reader mr-3"></i>Edukate
            </h1>
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar links -->
        <div class="collapse navbar-collapse justify-content-between px-lg-3" id="navbarCollapse">
            <div class="navbar-nav mx-auto py-0">
                <a href="/home" class="nav-item nav-link {{ Request::is('home') ? 'active' : '' }}">Home</a>
                <a href="/about" class="nav-item nav-link {{ Request::is('about') ? 'active' : '' }}">About</a>
                <a href="/course" class="nav-item nav-link {{ Request::is('course') ? 'active' : '' }}">Courses</a>

                <!-- Pages Dropdown -->
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle 
                        {{ Request::is('detail') || Request::is('feature') || Request::is('team') || Request::is('testimonial') || Request::is('categories') ? 'active' : '' }}" 
                        data-toggle="dropdown">
                        Pages
                    </a>
                    <div class="dropdown-menu m-0">
                        <a href="/detail" class="dropdown-item {{ Request::is('detail') ? 'active' : '' }}">Course Detail</a>
                        <a href="/feature" class="dropdown-item {{ Request::is('feature') ? 'active' : '' }}">Our Features</a>
                        <a href="/team" class="dropdown-item {{ Request::is('team') ? 'active' : '' }}">Instructors</a>
                        <a href="/testimonial" class="dropdown-item {{ Request::is('testimonial') ? 'active' : '' }}">Testimonial</a>
                        <a href="/categories" class="dropdown-item {{ Request::is('categories') ? 'active' : '' }}">Category</a>
                    </div>
                </div>

                <a href="/contact" class="nav-item nav-link {{ Request::is('contact') ? 'active' : '' }}">Contact</a>
            </div>

            <!-- Join Us Button -->
            <a href="/contact" class="btn btn-primary py-2 px-4 d-none d-lg-block" style="border-radius:10px">Join Us</a>
        </div>
    </nav>
</div>
<!-- Navbar End -->

<!-- Optional CSS for Active Links -->
<style>
.navbar-nav .nav-link.active {
    color: #4f46e5;
    font-weight: bold;
    position: relative;
}

.navbar-nav .nav-link.active::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 2px;
    bottom: 0;
    left: 0;
}

.dropdown-item.active {
    background-color: #4f46e5;
    color: #fff;
}
</style>
