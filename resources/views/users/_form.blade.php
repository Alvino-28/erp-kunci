<div class="space-y-6">
    <section class="form-section">
        <div class="mb-5">
            <h3 class="form-section-title">Informasi akun</h3>
            <p class="form-section-description">Lengkapi nama, email, role, dan status pengguna secara jelas.</p>
        </div>

        <div class="form-grid">
            <div>
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="input" value="{{ old('name', $user->name ?? '') }}" placeholder="Nama pengguna" required>
            </div>

            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" class="input" value="{{ old('email', $user->email ?? '') }}" placeholder="email@domain.com" required>
            </div>
        </div>

        <div class="form-grid">
            <div>
                <label class="form-label">Role</label>
                <select name="role" class="select" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->value }}" @selected(old('role', $user->role->value ?? 'Staff') === $role->value)>{{ $role->value }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label">Password {{ isset($user) ? '(kosongkan jika tidak ganti)' : '' }}</label>
                <input type="password" name="password" class="input" {{ isset($user) ? '' : 'required' }}>
                <p class="form-hint">{{ isset($user) ? 'Biarkan kosong untuk mempertahankan password lama.' : 'Gunakan password yang mudah diingat tim internal namun tetap aman.' }}</p>
            </div>
        </div>

        <label class="checkbox-label">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true))>
            <span>User aktif</span>
        </label>
    </section>
</div>

<div class="page-actions mt-6">
    <button class="btn-primary">Simpan</button>
    <a href="{{ route('users.index') }}" class="btn-secondary">Kembali</a>
</div>
