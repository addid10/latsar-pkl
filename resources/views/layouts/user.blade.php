<li class="nav-item navbar-dropdown dropdown-user dropdown">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
        <div class="avatar avatar-online">
            <img src="{{ auth()->user()->image_profile }}" alt
                class="w-px-40 h-px-40 object-fit-cover rounded-circle" />
        </div>
    </a>
    <ul class="dropdown-menu dropdown-menu-end">
        <li>
            <a class="dropdown-item" href="#">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                        <div class="avatar avatar-online">
                            <img src="{{ auth()->user()->image_profile }}" alt
                                class="w-px-40 h-px-40 object-fit-cover rounded-circle" />
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <span class="fw-semibold d-block text-capitalize">{{ auth()->user()->full_name }}</span>
                        <small class="text-muted text-wrap">
                            @foreach (auth()->user()->roles as $role)
                            {{ $role->name }}{{ $loop->last ? '.' : ',' }}
                            @endforeach
                        </small>
                    </div>
                </div>
            </a>
        </li>
        <li>
            <div class="dropdown-divider"></div>
        </li>
        <li>
            <form id="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="dropdown-item" type="submit">
                    <i class="bx bx-power-off me-2"></i>
                    <span class="align-middle">Log Out</span>
                </button>
            </form>
        </li>
    </ul>
</li>
