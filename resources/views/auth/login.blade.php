@extends('layouts.guest')

@section('content')

<style>
    .school-logo {
    max-height: 50px;
    max-width: 200px;
}

</style>

<div class="card login-card">
    <div class="card-body">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong>
                <div>{{ session('success') }}</div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Login Gagal!</strong>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <form class="user" method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            <div class="form-group mb-2">
                <input type="text" class="form-control form-control-user" id="username" name="username" placeholder="Username" value="{{ old('username') }}" required>
            </div>
            <div class="form-group mb-2">
                <input type="password" class="form-control form-control-user" id="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit"
                    class="btn btn-secondary btn-user btn-block mt-3"
                id="loginBtn"
                style="pointer-events: auto; opacity: 1;"
                onclick="this.disabled=false; return true;">
                Login
            </button>

            

        </form>
    </div>
</div>

{{-- ================= SCRIPT (LOGIC TIDAK DIUBAH) ================= --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loginBtn = document.getElementById('loginBtn');

    // Ensure login button available
    if (loginBtn) {
        loginBtn.disabled = false;
        loginBtn.style.pointerEvents = 'auto';
        loginBtn.style.opacity = 1;
    }

    // Basic submit-time validation: require username and password
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            if (!document.getElementById('username').value.trim() || !document.getElementById('password').value.trim()) {
                e.preventDefault();
                alert('Silakan isi username dan password.');
                return false;
            }
        });
    }

    // Debug helper: confirm button is receiving clicks in the browser
    if (loginBtn) {
        loginBtn.addEventListener('click', function(e) {
            // Non-blocking debug: use console log only so we don't interrupt the submit flow
            console.log('DEBUG: Login button clicked, role=', document.getElementById('roleHidden').value);
        });
    }

    // Restore previous selection if validation failed, otherwise default to admin
    // nothing to restore; simple login form
});
</script>

{{-- ================= STYLE (HANYA UI) ================= --}}
<style>
.login-card {
    background-color: #f5f5f5;
    max-width: 380px;
    margin: 4rem auto;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,.08);
}

body {
    background: linear-gradient(135deg,#e9ecef,#d3d3d3);
}

.card-body {
    padding: 1rem;
}

.form-control-user {
    border-radius: 20px;
    padding: .45rem .75rem;
    font-size: .85rem;
}

.form-group {
    margin-bottom: .35rem;
}

.btn-group .btn {
    border-radius: 20px;
    padding: .35rem 1.2rem;
    font-weight: 600;
}

.btn-user {
    border-radius: 20px;
}

.fade-hide {
    display: none;
}

/* Fallback: pastikan tidak ada overlay yang menutupi tombol login */
#loginBtn[disabled] {
    pointer-events: auto !important;
    opacity: 1 !important;
}
</style>

@endsection
