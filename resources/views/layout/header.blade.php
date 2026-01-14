@push('css')
    <style>

    </style>
@endpush
<div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="" style="display:flex;
            align-items: end;
            width: 100%; margin-right:5px">
            <a class="navbar-brand" style="margin-left:25px" href="#">Short Link</a>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    {{-- menu --}}
                </ul>

                <div class="d-flex">
                    {{-- buttons --}}
                </div>

                @auth
                    <div class="dropdown">
                        <a class="btn btn-outline-light dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            {{ auth()->user()->name_code ?? auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="width: 20em !important;">
                            <li class="px-3">
                                <strong>{{ auth()->user()->name_code ?? auth()->user()->name }}</strong><br>
                                {{ auth()->user()->email }}
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">
                                        Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>

            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>
</div>
