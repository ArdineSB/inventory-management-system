<section class="space-y-4">
    <p class="text-sm text-slate-500">
        Menghapus akun bersifat permanen — semua data akun tidak bisa dikembalikan.
    </p>

    <button type="button"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="rounded-lg border border-red-200 bg-red-50 text-red-600 hover:bg-red-100 text-xs font-bold uppercase tracking-widest px-4 py-2 transition">
        Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-slate-900">
                Yakin mau hapus akun?
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Semua data akun akan dihapus permanen. Masukkan password kamu untuk konfirmasi.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ 'Password' }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="{{ 'Password' }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button"
                        x-on:click="$dispatch('close')"
                        class="rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-bold uppercase tracking-widest px-4 py-2 transition">
                    Batal
                </button>

                <button type="submit"
                        class="rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-bold uppercase tracking-widest px-4 py-2 transition">
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
