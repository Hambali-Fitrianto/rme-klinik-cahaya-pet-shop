<div class="card">
    <div class="card-header sikado-header">
        <h5>{{ $title }}</h5>
    </div>
    <form id="formData">
        <input type="hidden" name="id" id="id" class="form-control" value="{{ $data ? $data->id : '' }}">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-check-label">Level</label>
                        <div class="col mt-2">
                            @foreach ($roles as $role)
                                <div class="form-check form-check-inline">
                                    <input name="role_id" class="form-check-input roles" type="radio"
                                        value="{{ $role->id }}" id="role-{{ $role->id }}"
                                        {{ $data && $data->roles->first()->id == $role->id ? 'checked' : '' }}>
                                    <label class="form-check-label"
                                        for="role-{{ $role->id }}">{{ ucfirst($role->name) }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="nama">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control"
                            placeholder="Tulis Nama di sini..." value="{{ $data ? $data->name : '' }}"
                            autocomplete="off" required>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                            placeholder="Tulis Email di sini..." value="{{ $data ? $data->email : '' }}" required>
                    </div>
                </div>
                <div class="col-lg-{{ $data ? '12' : '6' }}">
                    <div class="mb-3">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" class="form-control"
                            placeholder="Tulis Username di sini..." value="{{ $data ? $data->username : '' }}"
                            required>
                    </div>
                </div>
                @if (!$data)
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label for="password">Password</label>
                            <div class="form-password-toggle">
                                <div class="input-group input-group-merge">
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="Tulis Password Baru di sini..." autocomplete="new-password"
                                        required>
                                    <span class="input-group-text cursor-pointer"><i
                                            class="mdi mdi-eye-off-outline"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('pengaturan') }}" class="" style="color: red">Ubah password ada di menu
                        pengaturan !</a>
                @endif
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <button type="submit" class="btn btn-warning btn-save">Simpan</button>
            <button type="button" class="btn btn-secondary" onclick="hide_form_content()">Kembali</button>
        </div>
    </form>
</div>

<script>
    // Toggle show/hide password icon
    const toggler = document.querySelectorAll('.form-password-toggle i')
    if (toggler.length) {
        toggler.forEach(el => {
            el.addEventListener('click', e => {
                e.preventDefault()
                const formPasswordToggle = el.closest('.form-password-toggle')
                const formPasswordToggleIcon = formPasswordToggle.querySelector('i')
                const formPasswordToggleInput = formPasswordToggle.querySelector('input')

                if (formPasswordToggleInput.getAttribute('type') === 'text') {
                    formPasswordToggleInput.setAttribute('type', 'password')
                    formPasswordToggleIcon.classList.replace('mdi-eye-outline', 'mdi-eye-off-outline')
                } else {
                    formPasswordToggleInput.setAttribute('type', 'text')
                    formPasswordToggleIcon.classList.replace('mdi-eye-off-outline', 'mdi-eye-outline')
                }
            })
        })
    }
</script>
