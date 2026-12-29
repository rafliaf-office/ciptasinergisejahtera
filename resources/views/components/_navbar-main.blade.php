<style>
.navbar-toggler-custom[aria-expanded="true"] .icon-open { display: none; }
.navbar-toggler-custom:not([aria-expanded="true"]) .icon-close { display: none; }
.navbar-right-actions {
    position: absolute;
    top: 0;
    bottom: 0;
    right: 0.5rem;
}
@media (min-width: 576px) {
    .navbar-right-actions {
        position: static;
        right: auto;
    }
}
</style>

<nav class="position-relative" style="height: 4.375rem;">
    <div class="position-fixed top-0 start-0 end-0 w-100 navbar-scrolled" style="z-index: 1030;">
        <div class="container-xxl px-2 px-sm-4 px-lg-5">
            <div class="position-relative d-flex align-items-center justify-content-between" style="height: 4rem;">
                <div class="position-absolute top-0 bottom-0 start-0 d-flex align-items-center d-sm-none">
                    <!-- Mobile menu button-->
                    <button type="button" data-bs-toggle="collapse" data-bs-target="#mobile-menu" aria-controls="mobile-menu" aria-expanded="false" class="navbar-toggler-custom btn btn-sm position-relative d-inline-flex align-items-center justify-content-center rounded-2 p-2 text-body border-0 cursor-pointer">
                        <span class="visually-hidden">Open main menu</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" width="24" height="24" class="icon-open">
                            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" width="24" height="24" class="icon-close">
                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <div class="d-flex flex-grow-1 align-items-center justify-content-center justify-content-sm-start">
                    <div class="d-flex flex-shrink-0 align-items-center">
                        <a href="/" class="d-flex align-items-center text-decoration-none">
                            <img src="{{ asset('images/your-company-logo.png') }}" alt="Cipta Sinergi Sejahtera" class="logo-light w-auto" style="height: 2rem;" />
                            <img src="{{ asset('images/your-company-logo-white.png') }}" alt="Cipta Sinergi Sejahtera" class="logo-dark w-auto" style="height: 2rem;" />
                        </a>
                    </div>
                    <div class="d-none d-sm-block ms-sm-4">
                        <div class="d-flex gap-3">
                            <a href="/about-us" class="mx-2 py-2 fs-sm text-uppercase text-decoration-none {{ request()->is('about-us*') ? 'fw-bold text-primary border-bottom border-2 border-primary' : 'fw-medium text-body' }}">Tentang Kami</a>
                            <a href="/block" class="mx-2 py-2 fs-sm text-uppercase text-decoration-none {{ request()->is('block*') ? 'fw-bold text-primary border-bottom border-2 border-primary' : 'fw-medium text-body' }}">Blok</a>
                            <a href="/support" class="mx-2 py-2 fs-sm text-uppercase text-decoration-none {{ request()->is('support*') ? 'fw-bold text-primary border-bottom border-2 border-primary' : 'fw-medium text-body' }}">Bantuan</a>
                            <a href="/career" class="mx-2 py-2 fs-sm text-uppercase text-decoration-none {{ request()->is('career*') ? 'fw-bold text-primary border-bottom border-2 border-primary' : 'fw-medium text-body' }}">Karir</a>
                            <a href="/news" class="mx-2 py-2 fs-sm text-uppercase text-decoration-none {{ request()->is('news*') ? 'fw-bold text-primary border-bottom border-2 border-primary' : 'fw-medium text-body' }}">Berita</a>
                            <a href="/login" class="mx-2 py-2 fs-sm text-uppercase text-decoration-none {{ request()->is('login*') ? 'fw-bold text-primary border-bottom border-2 border-primary' : 'fw-medium text-body' }}">Login</a>
                        </div>
                    </div>
                </div>
                <div class="navbar-right-actions d-flex align-items-center gap-2 ms-sm-4">
                    @include('components._theme-toggle', ['variant' => 'navbar'])
                @if (auth()->user())
                    <button type="button" class="btn btn-sm position-relative rounded-circle p-1 text-body-secondary border-0">
                        <span class="visually-hidden">View notifications</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" width="24" height="24">
                            <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <!-- Profile dropdown -->
                    <div class="dropdown ms-2">
                        <button type="button" class="btn p-0 border-0 rounded-circle d-flex" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="visually-hidden">Open user menu</span>
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="rounded-circle bg-dark border" width="32" height="32" />
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border rounded-3 py-1">
                            <li><a href="#" class="dropdown-item fs-sm">Your profile</a></li>
                            <li><a href="#" class="dropdown-item fs-sm">Settings</a></li>
                            <li><a href="/" class="dropdown-item fs-sm">Sign out</a></li>
                        </ul>
                    </div>
                @endif
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="collapse d-sm-none bg-body backdrop-blur-md border-top mobile-menu">
            <div class="d-flex flex-column gap-1 px-2 pt-2 pb-3">
                <a href="#" class="d-block rounded-2 px-3 py-2 fs-6 fw-medium text-body text-decoration-none">Dashboard</a>
                <a href="#" class="d-block rounded-2 px-3 py-2 fs-6 fw-medium text-body-secondary text-decoration-none">Team</a>
                <a href="#" class="d-block rounded-2 px-3 py-2 fs-6 fw-medium text-body-secondary text-decoration-none">Projects</a>
                <a href="#" class="d-block rounded-2 px-3 py-2 fs-6 fw-medium text-body-secondary text-decoration-none">Calendar</a>
            </div>
        </div>
    </div>
</nav>

<script>
// Select the element you want to change
const header = document.querySelector('.navbar-scrolled');

window.addEventListener('scroll', () => {
  // Check if the page has been scrolled down more than 10 pixels
  if (window.scrollY > 1) {
    header.classList.add('bg-body', 'bg-opacity-90', 'backdrop-blur-md', 'shadow-sm');
  } else {
    header.classList.remove('bg-body', 'bg-opacity-90', 'backdrop-blur-md', 'shadow-sm');
  }
});
</script>