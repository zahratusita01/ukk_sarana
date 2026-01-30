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
            <input type="hidden" name="role" id="roleHidden" value="admin">

            {{-- ROLE --}}
            <div class="text-center mb-3">
                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                    <label class="btn btn-outline-primary active" id="adminBtn">
                        <input type="radio" name="role" id="adminRole" value="admin" checked> Admin
                    </label>
                    <label class="btn btn-outline-primary" id="siswaBtn">
                        <input type="radio" name="role" id="siswaRole" value="siswa"> Siswa
                    </label>
                </div>
            </div>

            {{-- SISWA --}}
            <div id="siswaFields" class="fade-hide">


                <div class="form-row">
                    <div class="col-6">
                        <div class="form-group mb-2">
                            <input type="number" class="form-control form-control-user"
                                id="siswaNis" name="nis"
                                placeholder="NIS" value="{{ old('nis') }}">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group mb-2">
                          
                            <select class="form-control form-control-user" id="siswaKelas" name="kelas">
                                <option value="">-- Pilih Kelas --</option>
                                <option value="10" {{ old('kelas') == '10' ? 'selected' : '' }}>Kelas 10</option>
                                <option value="11" {{ old('kelas') == '11' ? 'selected' : '' }}>Kelas 11</option>
                                <option value="12" {{ old('kelas') == '12' ? 'selected' : '' }}>Kelas 12</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-2">
                    <input type="text" class="form-control form-control-user"
                        id="siswaJurusan" name="jurusan"
                        placeholder="Jurusan" value="{{ old('jurusan') }}">
                </div>
            </div>

            {{-- ADMIN --}}
            <div id="adminFields">
                <div class="form-group mb-2">
                    <input type="text" class="form-control form-control-user"
                        id="adminUsername" name="username"
                        placeholder="Username" value="{{ old('username') }}">
                </div>
                <div class="form-group mb-2">
                    <input type="password" class="form-control form-control-user"
                        id="adminPassword" name="password"
                        placeholder="Password">
                </div>
            </div>

            <button type="submit"
                class="btn btn-primary btn-user btn-block mt-3"
                id="loginBtn"
                style="pointer-events: auto; opacity: 1;"
                onclick="this.disabled=false; return true;">
                Login
            </button>

            @if (Route::has('password.request'))
                <div class="text-center mt-2">
                    <a class="small" href="{{ route('password.request') }}">Lupa Password?</a>
                </div>
            @endif

        </form>
    </div>
</div>

{{-- ================= SCRIPT (LOGIC TIDAK DIUBAH) ================= --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const adminBtn = document.getElementById('adminBtn');
    const siswaBtn = document.getElementById('siswaBtn');
    const adminFields = document.getElementById('adminFields');
    const siswaFields = document.getElementById('siswaFields');
    const adminUsername = document.getElementById('adminUsername');
    const adminPassword = document.getElementById('adminPassword');
    const siswaNis = document.getElementById('siswaNis');
    const siswaKelas = document.getElementById('siswaKelas');
    const siswaJurusan = document.getElementById('siswaJurusan');
    const loginBtn = document.getElementById('loginBtn');

    // Fallback: pastikan tombol login selalu aktif
    if (loginBtn) {
        loginBtn.disabled = false;
        loginBtn.style.pointerEvents = 'auto';
        loginBtn.style.opacity = 1;
    }

    function showAdminFields() {
        adminFields.style.display = 'block';
        siswaFields.style.display = 'none';
        document.getElementById('roleHidden').value = 'admin';
        loginBtn.textContent = 'Login Admin';
        adminBtn.classList.add('active');
        siswaBtn.classList.remove('active');
        document.getElementById('adminRole').checked = true;
        document.getElementById('siswaRole').checked = false;
        // Reset siswa fields saja
        // Jangan reset NIS agar user tidak perlu ketik ulang jika gagal login
        if (siswaKelas) siswaKelas.value = '';
        if (siswaJurusan) siswaJurusan.value = '';
        checkFormValidity();
    }

    function showSiswaFields() {
        adminFields.style.display = 'none';
        siswaFields.style.display = 'block';
        document.getElementById('roleHidden').value = 'siswa';
        loginBtn.textContent = 'Login Siswa';
        siswaBtn.classList.add('active');
        adminBtn.classList.remove('active');
        document.getElementById('siswaRole').checked = true;
        document.getElementById('adminRole').checked = false;
        // Reset admin fields saja
        if (adminUsername) adminUsername.value = '';
        if (adminPassword) adminPassword.value = '';
        checkFormValidity();
    }

    function checkFormValidity() {
        // Keep UI responsive but do not disable the login button.
        // Client-side validation is performed on submit instead to ensure the button is always clickable.
        // Optionally: show visual hints, but do not prevent clicks.
    }



    adminBtn.addEventListener('click', showAdminFields);
    siswaBtn.addEventListener('click', showSiswaFields);

    // Kelas quick buttons: set kelas select and active state on click
    const kelasButtons = document.getElementById('kelasButtons');
    if (kelasButtons) {
        kelasButtons.querySelectorAll('label').forEach(btn => {
            btn.addEventListener('click', function() {
                const k = this.dataset.kelas;
                document.getElementById('siswaKelas').value = k;
                // mark active style
                kelasButtons.querySelectorAll('label').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                checkFormValidity();
            });
        });
    }

    document.querySelectorAll('input').forEach(el => el.addEventListener('input', checkFormValidity));
    document.querySelectorAll('select').forEach(el => el.addEventListener('change', function() {
        // Keep button state in sync when select changed manually
        const v = this.value;
        if (kelasButtons) {
            kelasButtons.querySelectorAll('label').forEach(b => {
                if (b.dataset.kelas === v) b.classList.add('active'); else b.classList.remove('active');
            });
        }
        checkFormValidity();
    }));

    // Fallback submit validation so button is always clickable but form won't submit invalid data
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const roleVal = document.getElementById('roleHidden').value;
            if (roleVal === 'siswa') {
                if (!document.getElementById('siswaNis').value.trim()) {
                    e.preventDefault();
                    alert('Silakan isi NIS untuk login sebagai siswa.');
                    return false;
                }
            } else {
                if (!document.getElementById('adminUsername').value.trim() || !document.getElementById('adminPassword').value.trim()) {
                    e.preventDefault();
                    alert('Silakan isi username dan password untuk login sebagai admin.');
                    return false;
                }
            }
            // allow submit
        });
    }

    // Debug helper: confirm button is receiving clicks in the browser
    if (loginBtn) {
        loginBtn.addEventListener('click', function(e) {
            // Non-blocking debug: use console log only so we don't interrupt the submit flow
            console.log('DEBUG: Login button clicked, role=', document.getElementById('roleHidden').value);
        });
    }

    showAdminFields();
});
</script>

{{-- ================= STYLE (HANYA UI) ================= --}}
<style>
body {
    background: linear-gradient(135deg,#f8f9fc,#fff);
}

.login-card {
    max-width: 380px;
    margin: 4rem auto;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,.08);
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
