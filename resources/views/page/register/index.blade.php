@extends('layout.auth')

@section('content')
    <section class="vh-100 gradient-custom">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                    <div class="card bg-dark text-white" style="border-radius: 1rem;">
                        <div class="card-body p-5">

                            <h2 class="fw-bold mb-2 text-uppercase text-center">Create Account</h2>
                            <p class="text-white-50 mb-5 text-center">
                                Please enter your login and password!
                            </p>

                            <form method="POST" action="{{ route('register.submit') }}">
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

                                    <ul class="small mt-2 text-white-50" id="password-rules">
                                        <li id="rule-length"> At least 9 characters</li>
                                        <li id="rule-letter"> At least one letter</li>
                                        <li id="rule-number"> At least one number</li>
                                        <li id="rule-special"> At least one special character</li>
                                    </ul>
                                </div>
                                <button class="btn btn-outline-light btn-lg w-100" type="submit" id="submit" disabled>
                                    Create Account
                                </button>
                            </form>

                            <div class="mt-4 text-center">
                                <p class="mb-0">
                                    Already have an account?
                                    <a href="{{ route('loginForm') }}" class="text-white-50 fw-bold">Sign In</a>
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

        const passwordInput = document.getElementById('password');
        const submitBtn = document.getElementById('submit');

        const rules = {
            length: {
                el: document.getElementById('rule-length'),
                test: v => v.length >= 9,
                text: 'At least 9 characters'
            },
            letter: {
                el: document.getElementById('rule-letter'),
                test: v => /[A-Za-z]/.test(v),
                text: 'At least one letter'
            },
            number: {
                el: document.getElementById('rule-number'),
                test: v => /[0-9]/.test(v),
                text: 'At least one number'
            },
            special: {
                el: document.getElementById('rule-special'),
                test: v => /[@$!%*#?&]/.test(v),
                text: 'At least one special character'
            }
        };

        function updateRule(element, passed, text) {
            element.textContent = `${passed ? '✅' : ''} ${text}`;
            element.classList.toggle('text-success', passed);
            element.classList.toggle('text-white-50', !passed);
        }

        function checkPassword(value) {
            let passedCount = 0;

            Object.values(rules).forEach(rule => {
                const passed = rule.test(value);
                updateRule(rule.el, passed, rule.text);
                if (passed) passedCount++;
            });

            submitBtn.disabled = passedCount !== Object.keys(rules).length;
            return passedCount === Object.keys(rules).length;
        }

        // realtime validation
        passwordInput.addEventListener('input', function() {
            checkPassword(this.value);
        });

    </script>
@endpush
