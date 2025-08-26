<div style="color:blue;font-weight:bold;">DEBUG: Partial loaded</div>
<section>
    <header>
        <h2>Edit Biodata</h2>
        <p>Perbarui data diri dan foto profil Anda.</p>
    </header>
    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('patch')
        <div>
            <label for="name">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name ?? '') }}" required>
        </div>
        <div>
            <label for="username">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username', $user->username ?? '') }}" required>
        </div>
        <div>
            <label for="nim">NIM</label>
            <input id="nim" name="nim" type="text" value="{{ old('nim', $user->nim ?? '') }}" required>
        </div>
        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email ?? '') }}" required>
        </div>
        <!-- Tambahkan field lain sesuai kebutuhan -->
        <div>
            <button type="submit">Simpan Perubahan</button>
        </div>
    </form>
</section>