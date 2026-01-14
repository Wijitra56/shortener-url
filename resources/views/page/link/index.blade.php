@extends('layout.app')
@push('css')
    <style>
        .mx-15rem {
            margin-left: 15rem;
            margin-right: 15rem;
        }
    </style>
@endpush('css')
@section('content')
    <div class="container-fluid">
        <div class="">
            <h1 class="orb-typography h1">
                @role('user')
                    Links @elserole('admin') Users
                @endrole
            </h1>
            @role('user')
                <div class="text-end">
                    <a href="{{ route('links.create') }}" class="btn btn-primary mb-3">
                        <i class="bi bi-plus-circle"></i> Create Link
                    </a>
                </div>
            @endrole
            <form method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Search..."
                        value="{{ request('q') }}">

                    <button class="btn btn-outline-primary">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            @role('user')
                @forelse($links as $link)
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5>{{ $link->title }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-8">
                                    <a class="text-decoration-none" href="{{ url($link->back_half_link) }}" target="_blank">
                                        {{ $link->back_half_link }}
                                        <i class="bi bi-copy ms-3" style="cursor:pointer"
                                            onclick="copyIcon(this, '{{ url($link->back_half_link) }}')"></i>
                                    </a>


                                </div>
                                <div class="col-4 text-end">
                                    <i class="bi bi-share-fill me-3 text-primary" style="cursor:pointer" data-bs-toggle="modal"
                                        data-bs-target="#shareModal"
                                        onclick="openShareModal('{{ url($link->back_half_link) }}','{{ $link->original_url }}')">
                                    </i>
                                    <a href="{{ route('links.edit', $link->id) }}" class="text-decoration-none">
                                        <i class="bi bi-pencil me-3"></i>
                                    </a>
                                    <form action="{{ route('links.destroy', $link->id) }}" method="POST"
                                        class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button" class="delete-btn p-0 border-0 bg-transparent">
                                            <i class="bi bi-trash3 text-danger fs-5"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <p><i class="bi bi-arrow-return-right"></i><a class="text-dark text-decoration-none"
                                    href="{{ url($link->original_url) }}" target="_blank">
                                    {{ $link->original_url }}
                                </a></p>
                            <footer class="text-secondary"><i
                                    class="bi bi-calendar mx-1"></i>{{ $link->created_at->format('d-m-Y') }}</footer>

                        </div>
                    </div>
                @endforeach
                @if ($links->hasPages())
                    <nav>
                        <ul class="pagination justify-content-center">
                            {{-- Previous --}}
                            <li class="page-item {{ $links->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $links->previousPageUrl() }}">«</a>
                            </li>

                            {{-- Pages --}}
                            @foreach ($links->getUrlRange(1, $links->lastPage()) as $page => $url)
                                <li class="page-item {{ $links->currentPage() == $page ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endforeach

                            {{-- Next --}}
                            <li class="page-item {{ $links->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $links->nextPageUrl() }}">»</a>
                            </li>
                        </ul>
                    </nav>
                @endif
            @endrole
            @role('admin')
                <div class="">
                    <table class="table table-striped table-hover">
                        <thead class="text-center">
                            <th>#</th>
                            <th>User</th>
                            <th>Manage</th>
                        </thead>
                        <tbody>
                            @foreach ($users as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }} </td>
                                    <td>{{ $item->email }} </td>
                                    <td class="text-center">
                                        <a href="{{ route('links.detailUser', $item->id) }}" class="text-decoration-none">
                                            <i class="bi bi-file-text"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                            @if ($users->hasPages())
                                <nav>
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
                                            <a class="page-link" href="{{ $users->previousPageUrl() }}">«</a>
                                        </li>

                                        @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                                            <li class="page-item {{ $users->currentPage() == $page ? 'active' : '' }}">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endforeach

                                        <li class="page-item {{ $links->hasMorePages() ? '' : 'disabled' }}">
                                            <a class="page-link" href="{{ $links->nextPageUrl() }}">»</a>
                                        </li>
                                    </ul>
                                </nav>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        @endrole
        @role('user')
            <div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Share this link</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body text-center">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="shareLink" readonly>

                                <span class="input-group-text" style="cursor:pointer">
                                    <i class="bi  bi-copy" style="cursor:pointer" onclick="copyIcon(this)"></i>
                                </span>
                            </div>

                            <div class="d-flex justify-content-center gap-3">
                                <a id="share-facebook" target="_blank" class="btn btn-primary">
                                    <i class="bi bi-facebook"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endrole
    </div>
@endsection

@push('js')
    <script>
        function openShareModal(shortUrl, originalUrl) {
            document.getElementById('shareLink').value = shortUrl;

            document.getElementById('share-facebook').href =
                `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(originalUrl)}`;
        }

        function copyIcon(icon) {
            const input = document.getElementById('shareLink');
            input.select();
            input.setSelectionRange(0, 99999);

            navigator.clipboard.writeText(input.value);

            icon.classList.remove('bi-copy');
            icon.classList.add('bi-check-lg', 'text-success');

            setTimeout(() => {
                icon.classList.remove('bi-check-lg', 'text-success');
                icon.classList.add('bi-copy');
            }, 1500);
        }
    </script>
@endpush
