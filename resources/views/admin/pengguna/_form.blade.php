@php
    $pengguna = $pengguna ?? null;
    $isEdit = $isEdit ?? $pengguna !== null;
    $fotoProfilUrl = $fotoProfilUrl ?? null;
    $isSelf = $isSelf ?? false;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
        <input
            type="text"
            class="form-control @error('nama') is-invalid @enderror"
            id="nama"
            name="nama"
            value="{{ old('nama', $isEdit ? $pengguna->nama : '') }}"
            maxlength="100"
            required
            autocomplete="name"
        >
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
        <input
            type="text"
            class="form-control @error('username') is-invalid @enderror"
            id="username"
            name="username"
            value="{{ old('username', $isEdit ? $pengguna->username : '') }}"
            maxlength="50"
            pattern="[A-Za-z0-9_.-]+"
            required
            autocomplete="username"
        >
        <div class="form-text">Hanya huruf, angka, titik, garis bawah, atau tanda hubung.</div>
        @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="password" class="form-label fw-semibold">
            Password
            @if (! $isEdit)
                <span class="text-danger">*</span>
            @endif
        </label>
        <div class="input-group">
            <input
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                id="password"
                name="password"
                minlength="8"
                @if (! $isEdit) required @endif
                autocomplete="new-password"
            >
            <button
                type="button"
                class="btn btn-outline-secondary"
                data-password-toggle
                data-password-target="password"
                data-password-label="password"
                aria-label="Tampilkan password"
                aria-controls="password"
                aria-pressed="false"
            >
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-text">
            @if ($isEdit)
                Kosongkan jika tidak ingin mengubah password.
            @else
                Minimal 8 karakter.
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <label for="password_confirmation" class="form-label fw-semibold">
            Konfirmasi Password
            @if (! $isEdit)
                <span class="text-danger">*</span>
            @endif
        </label>
        <div class="input-group">
            <input
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                id="password_confirmation"
                name="password_confirmation"
                minlength="8"
                @if (! $isEdit) required @endif
                autocomplete="new-password"
            >
            <button
                type="button"
                class="btn btn-outline-secondary"
                data-password-toggle
                data-password-target="password_confirmation"
                data-password-label="konfirmasi password"
                aria-label="Tampilkan konfirmasi password"
                aria-controls="password_confirmation"
                aria-pressed="false"
            >
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <label for="role" class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
        @if ($isSelf)
            <input type="hidden" name="role" value="{{ old('role', $pengguna->role) }}">
        @endif
        <select
            class="form-select @error('role') is-invalid @enderror"
            id="role"
            name="role"
            required
            @disabled($isSelf)
        >
            @foreach ($roleOptions as $value => $label)
                <option value="{{ $value }}"
                        @selected(old('role', $isEdit ? $pengguna->role : 'kasir') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if ($isSelf)
            <div class="form-text">Role akun sendiri tidak dapat diubah.</div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="status_akun" class="form-label fw-semibold">Status Akun <span class="text-danger">*</span></label>
        @if ($isSelf)
            <input type="hidden" name="status_akun" value="{{ old('status_akun', $pengguna->status_akun) }}">
        @endif
        <select
            class="form-select @error('status_akun') is-invalid @enderror"
            id="status_akun"
            name="status_akun"
            required
            @disabled($isSelf)
        >
            @foreach ($statusOptions as $value => $label)
                <option value="{{ $value }}"
                        @selected(old('status_akun', $isEdit ? $pengguna->status_akun : 'aktif') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('status_akun')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if ($isSelf)
            <div class="form-text">Status akun sendiri tidak dapat dinonaktifkan.</div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="no_telp" class="form-label fw-semibold">Nomor Telepon</label>
        <input
            type="tel"
            class="form-control @error('no_telp') is-invalid @enderror"
            id="no_telp"
            name="no_telp"
            value="{{ old('no_telp', $isEdit ? $pengguna->no_telp : '') }}"
            maxlength="20"
            inputmode="tel"
            autocomplete="tel"
        >
        <div class="form-text">Boleh menggunakan angka, spasi, tanda +, -, (, atau ).</div>
        @error('no_telp')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="foto_profil" class="form-label fw-semibold">Foto Profil</label>
        <input
            type="file"
            class="form-control @error('foto_profil') is-invalid @enderror"
            id="foto_profil"
            name="foto_profil"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
        >
        <div class="form-text">JPEG, JPG, PNG, atau WebP. Ukuran maksimal 2 MB.</div>
        @error('foto_profil')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <img
                id="foto_profil_preview"
                src="{{ $fotoProfilUrl ?? '' }}"
                alt="Preview foto profil"
                class="rounded-circle object-fit-cover border {{ $fotoProfilUrl ? '' : 'd-none' }}"
                width="96"
                height="96"
            >
            <div id="foto_profil_placeholder"
                 class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center fw-bold {{ $fotoProfilUrl ? 'd-none' : '' }}"
                 style="width: 96px; height: 96px;">
                <i class="bi bi-person fs-2"></i>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(button.dataset.passwordTarget);
                const icon = button.querySelector('i');

                if (!input || !icon) {
                    return;
                }

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('bi-eye', !isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);
                button.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                button.setAttribute(
                    'aria-label',
                    isPassword
                        ? `Sembunyikan ${button.dataset.passwordLabel}`
                        : `Tampilkan ${button.dataset.passwordLabel}`,
                );
            });
        });

        const input = document.getElementById('foto_profil');
        const preview = document.getElementById('foto_profil_preview');
        const placeholder = document.getElementById('foto_profil_placeholder');

        if (!input || !preview || !placeholder) {
            return;
        }

        input.addEventListener('change', function () {
            const file = input.files && input.files[0];

            if (!file) {
                return;
            }

            const reader = new FileReader();
            reader.addEventListener('load', function () {
                preview.src = reader.result;
                preview.classList.remove('d-none');
                placeholder.classList.add('d-none');
            });
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
