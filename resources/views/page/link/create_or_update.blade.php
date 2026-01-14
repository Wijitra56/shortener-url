@extends('layout.app')

@push('css')
    <style>
        /* ตั้งค่า container ให้ card อยู่ตรงกลาง */
        .center-card {
            display: flex;
            justify-content: center;
            /* จัดแนวนอนตรงกลาง */
            align-items: center;
            /* จัดแนวตั้งตรงกลาง */
            /* min-height: 80vh;         ให้สูงพอเหมาะ */
        }

        /* ตั้งค่า card ขนาดพอเหมาะ */
        .center-card .card {
            width: 100%;
            max-width: 800px;
            /* ความกว้างสูงสุด */
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <div class="">
            <h1 class="orb-typography h1">
                {{ isset($data) != null ? 'Update a new link' : 'Create a new link' }}
            </h1>
            <div class="pt-5 mt-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="{{ isset($data) ? route('links.update', ['id' => $data->id]) : route('links.store') }}"
                            method="POST">
                            @csrf
                            <div class="mb-3">
                                <input type="text" id="user_id" name="user_id"
                                    value="{{ isset($data) ? $data->user_id : auth()->id() }}" hidden>
                                <label for="original_url" class="form-label">URL</label>
                                <input type="text" class="form-control" id="original_url" name="original_url"
                                    placeholder="https://example.com/my-long-url" required
                                    value="{{ isset($data) ? $data->original_url : null }}"
                                    {{ isset($data) ? 'readonly' : '' }}>
                                @error('original_url')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="back_half_link" class="form-label">Short Link</label>
                                <input type="text" class="form-control" id="back_half_link" name="back_half_link"
                                    value="{{ isset($data) ? $data->back_half_link : null }}">
                            </div>
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title"
                                    value="{{ isset($data) ? $data->title : null }}">
                            </div>
                            <div class="row mb-3">
                                <div class="col-12 d-flex justify-content-end gap-2">
                                    <a href="{{ route('links.index') }}" class="btn btn-secondary ">
                                        Cancel
                                    </a>
                                    <button class="btn btn-primary" type="submit">
                                        {{ isset($data) != null ? 'Update Link' : 'Create Link' }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script></script>
@endpush
