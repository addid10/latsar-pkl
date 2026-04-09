<li class="nav-item navbar-dropdown dropdown-user dropdown">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
        <div class="position-relative w-px-40 h-px-40">
            @if (auth()->user()->notificationCount() > 0)
            <span class="position-absolute badge badge-center rounded-pill bg-warning badge-notification">
                {{ auth()->user()->notificationCount() }}
            </span>
            @endif
            <i class='bx bx-bell bx-md {{ auth()->user()->notificationCount() > 0 ? 'bx-tada' : ''}}'></i>
        </div>
    </a>
    <ul class="dropdown-menu dropdown-menu-end p-0">
        @if(auth()->user()->notificationLists()->isEmpty())
        <li>
            <span href="#" class="dropdown-item text-center">
                <i class='bx bx-info-circle'></i>
                <small class="align-middle fw-muted mb-0">Tidak Ada Notifikasi</small>
            </span>
        </li>
        <li>
            <div class="dropdown-divider"></div>
        </li>
        @endif
        @foreach(auth()->user()->notificationLists() as $notificationList)
        <li style="{{ $notificationList->is_read === 0 ? 'background:aliceblue' : '' }}">
            <a id="{{ $notificationList->id }}" href="{{ $notificationList->notification->url }}" class="dropdown-item read-notification">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                            <img src="{{ $notificationList->user->image_profile }}" alt
                                class="w-px-30 h-px-30 object-fit-cover rounded-circle" />
                    </div>
                    @if ($notificationList->is_read === 0)
                    <div class="position-absolute">
                        <div class="spinner-grow spinner-grow-sm text-warning" role="status">
                        </div>
                    </div>
                    @endif
                    <div class="flex-grow-1">
                        <span class="fw-semibold d-block">{{ $notificationList->notification->title }}</span>
                        <span class="d-block text-muted text-wrap small">
                            {{ $notificationList->notification->content }}
                        </span>
                        <span class="d-block text-muted text-xxs mt-2">{{ $notificationList->notification->created_at }}</span>
                    </div>
                </div>
            </a>
        </li>
        <li>
            <div class="dropdown-divider m-0"></div>
        </li>
        @endforeach
        <li>
            <a href="notifikasi" class="dropdown-item text-center">
                <small class="align-middle fw-semibold mb-0">Lihat Semua Notifikasi</small>
            </a>
        </li>
    </ul>
</li>
