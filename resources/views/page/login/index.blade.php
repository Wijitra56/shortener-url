@extends('layout.auth')

@section('content')
    <section class="min-vh-100 gradient-custom d-flex align-items-center">
        <div class="container h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                    <div class="card bg-dark text-white" style="border-radius: 1rem;">
                        <div class="card-body p-5">

                            <h2 class="fw-bold mb-2 text-uppercase text-center">Login</h2>
                            <p class="text-white-50 mb-5 text-center">
                                Please enter your login and password!
                            </p>
                            <form method="POST" action="{{ route('login.submit') }}">
                                @csrf
                                <div class="form-outline form-white mb-4">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-outline form-white mb-4">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="password"
                                            class="form-control form-control-lg @error('password') is-invalid @enderror"
                                            required>
                                        <span class="input-group-text" style="cursor:pointer" onclick="togglePassword()">
                                            <i id="toggleIcon" class="bi bi-eye"></i>
                                        </span>
                                    </div>

                                    @error('password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button class="btn btn-outline-light btn-lg w-100" type="submit">
                                    Login
                                </button>
                            </form>

                            <div class="mt-4 text-center">
                                <p class="mb-0">
                                    Don't have an account?
                                    <a href="{{ route('registerForm') }}" class="text-white-50 fw-bold">Sign Up</a>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('js')
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
@endpush
