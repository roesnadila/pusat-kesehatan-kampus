@props(['user' => null])

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="block text-sm font-semibold text-slate-700">Nama Lengkap <span class="text-rose-500">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $user?->name) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
        @error('name')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-semibold text-slate-700">Email <span class="text-rose-500">*</span></label>
        <input id="email" name="email" type="email" value="{{ old('email', $user?->email) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
        @error('email')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="phone" class="block text-sm font-semibold text-slate-700">Nomor Telepon</label>
        <input id="phone" name="phone" type="text" value="{{ old('phone', $user?->phone) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
    </div>

    <div>
        <label for="role" class="block text-sm font-semibold text-slate-700">Role Hak Akses <span class="text-rose-500">*</span></label>
        <select id="role" name="role" required class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
            <option value="editor" @selected(old('role', $user?->role ?? 'editor') === 'editor')>Editor (Konten &amp; Modul Khusus)</option>
            <option value="admin" @selected(old('role', $user?->role) === 'admin')>Admin (Akses Penuh)</option>
        </select>
        @error('role')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-semibold text-slate-700">Password @if (!$user)<span class="text-rose-500">*</span>@endif</label>
        <input id="password" name="password" type="password" {{ $user ? '' : 'required' }} class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="{{ $user ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}">
        @error('password')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" {{ $user ? '' : 'required' }} class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user?->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-health-600">
            Akun Aktif (diizinkan login)
        </label>
        @error('is_active')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>
</div>
