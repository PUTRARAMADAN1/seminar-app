<div class="text-center mb-4">
    <div class="brand mb-1">
        <i class="bi bi-calendar-event"></i> Sistem Seminar
    </div>
    <small class="text-white-50">User Panel</small>
</div>

<hr class="text-white">

<ul class="nav nav-pills flex-column mb-3">
    <li class="nav-item active">
        <a href="/user/dashboard" class="nav-link {{ request()->is('user/dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a href="/events" class="nav-link {{ request()->is('events*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check me-2"></i> Daftar Event
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('user.event.saya') }}"
            class="nav-link {{ request()->is('user/event-saya') ? 'active' : '' }}">
            <i class="bi bi-journal-text me-2"></i> Event Saya
        </a>
    </li>
</ul>

<hr class="text-white">

<div class="text-white small mb-2">
    👤 {{ auth()->user()->name }}
</div>

<form action="/logout" method="POST">
    @csrf
    <button class="btn btn-outline-light w-100 btn-sm">
        <i class="bi bi-box-arrow-right"></i> Logout
    </button>
</form>