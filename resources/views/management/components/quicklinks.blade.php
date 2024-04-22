<li class="nav-item dropdown-shortcuts navbar-dropdown dropdown me-2 me-xl-0">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class="bx bx-grid-alt bx-sm"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-end py-0">
        <div class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Shortcuts</h5>
                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#shortcutsNavModal"
                   class="dropdown-shortcuts-add text-body" data-bs-toggle="tooltip" data-bs-placement="top"
                   title="Add shortcuts"><i class="bx bx-sm bx-plus-circle"></i></a>
            </div>
        </div>
        <div class="dropdown-shortcuts-list scrollable-container">
            @php
                $shorts = App\Models\Shortcut::where([['type', '1'], ['user_id', Auth::user()->id]])->get();
            @endphp
            <div class="row ">
                <div class="row row-bordered overflow-visible g-0">
                    @forelse($shorts as $short)
                        <div class="dropdown-shortcuts-item col">
                            <div class="container">
                                <div class="row ms-5 " style="z-index: 99999;">
                                    <i class="bx bx-x fs-4 text-muted cursor-pointer"></i>
                                </div>
                            </div>
                            <div>
                                <span class="dropdown-shortcuts-icon bg-label-secondary rounded-circle mb-2">
                                <i class="bx bx-link-alt fs-4"></i></span>
                                <a href="{{ $short->link }}" target="_blank" class="stretched-link">
                                    {{ $short->title }}</a>
                            </div>
                            {{-- <small>Go to {{ $short->title }}</small> --}}
                        </div>
                    @empty
                        <div class="row-bordered overflow-visible col-6 g-0">

                            <div class="dropdown-shortcuts-item" data-bs-toggle="modal"
                                 data-bs-target="#shortcutsNavModal">
                                <span class="dropdown-shortcuts-icon bg-label-secondary rounded-circle mb-2">
                                    <i class="bx bx-plus fs-4"></i>
                                </span>
                                <a href="javascript:" class="stretched-link">Add shortcuts</a>
                                {{-- <small class="text-muted mb-0">Appointments</small> --}}
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

</li>
