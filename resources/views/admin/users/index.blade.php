<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Users</h2>
            <p class="mt-1 text-sm text-slate-500">Toggle administrator access for support accounts.</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl px-6 lg:px-8">
            <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-lg shadow-slate-200/60">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-[0.2em] text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Name</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex flex-wrap items-center gap-3">
                                        @csrf
                                        @method('PATCH')
                                        <select name="is_admin" class="rounded-2xl border border-slate-300 px-3 py-2 text-sm text-slate-800">
                                            <option value="0" @selected(! $user->is_admin)>Customer</option>
                                            <option value="1" @selected($user->is_admin)>Administrator</option>
                                        </select>
                                        <button class="rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold text-slate-800 hover:border-amber-400">Save</button>
                                    </form>
                                    <x-input-error :messages="$errors->get('is_admin')" class="mt-2" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
