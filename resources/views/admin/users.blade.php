@extends('admin.layouts.app')

@section('title', __('Pengguna'))

@section('content')
    <div class="mx-auto w-full max-w-[1400px]">
        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">CMS / Administrasi / Pengguna</p>
        <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Manajemen Pengguna') }}</h1>
        <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ __('Daftar akun yang memiliki akses ke panel admin.') }}</p>

        <div class="mt-5 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white">
            <div class="flex items-center justify-between gap-3 border-b border-[#EEF3F0] px-5 py-4">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Daftar Pengguna') }}</h2>
                <span class="rounded-full bg-forest-50 px-2.5 py-1 text-[10px] font-bold text-forest-700">{{ $users->count() }} {{ __('pengguna') }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-xs">
                    <thead class="bg-[#F8FAF9] text-[10px] font-bold uppercase tracking-[0.12em] text-[#8C9B94]">
                        <tr>
                            <th class="px-5 py-3 font-bold">{{ __('Pengguna') }}</th>
                            <th class="px-5 py-3 font-bold">{{ __('Email') }}</th>
                            <th class="px-5 py-3 font-bold">{{ __('Peran') }}</th>
                            <th class="px-5 py-3 font-bold">{{ __('Terdaftar') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEF3F0]">
                        @foreach ($users as $user)
                            <tr class="transition hover:bg-[#FAFCFB]">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-forest-100 text-xs font-extrabold text-forest-800">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        <span class="font-bold text-[#21362D]">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-[#5F7068]">{{ $user->email }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($user->is_admin)
                                        <span class="inline-flex rounded-full bg-forest-50 px-2.5 py-1 text-[10px] font-bold text-forest-700">{{ __('Administrator') }}</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-[#F2F5F3] px-2.5 py-1 text-[10px] font-bold text-[#6B7F77]">{{ __('Pengguna') }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-[#8C9B94]">{{ $user->created_at->translatedFormat('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
