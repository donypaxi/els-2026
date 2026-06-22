@extends('layouts.app')

@section('content')
<div class="container d-flex align-items-center justify-content-center vh-100">
    <div class="row w-100">
        <div class="col-md-5 col-lg-4 mx-auto">
            
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">

                    <div class="text-center mb-4">
                        <h3 class="fw-bold">Iniciar Sesión</h3>
                        <p class="text-muted small">Accede a tu sistema</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email -->
                        <div class="form-floating mb-3">
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   placeholder="correo@ejemplo.com" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus>
                            <label for="email">Correo electrónico</label>

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="form-floating mb-3">
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Contraseña" 
                                   required>
                            <label for="password">Contraseña</label>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Remember -->
                        <div class="form-check mb-3">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="remember" 
                                   id="remember">
                            <label class="form-check-label" for="remember">
                                Recordarme
                            </label>
                        </div>

                        <!-- Button -->
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg rounded-3">
                                Ingresar
                            </button>
                        </div>

                        <!-- Forgot password -->
                        @if (Route::has('password.request'))
                            <div class="text-center">
                                <a class="small text-decoration-none" href="{{ route('password.request') }}">
                                    ¿Olvidaste tu contraseña?
                                </a>
                            </div>
                        @endif

                    </form>

                </div>
            </div>

            <div class="text-center mt-4">
                <small class="text-muted">© {{ date('Y') }} Sistema de jhonson</small>
            </div>

        </div>
    </div>
</div>
@endsection