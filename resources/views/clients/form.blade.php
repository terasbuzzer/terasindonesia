@extends('layouts.admin')

@section('page_title', $client->exists ? 'Edit Klien' : 'Tambah Klien')

@section('content')
    <div class="max-w-2xl bg-slate-900 border border-slate-800 rounded-2xl p-6">
        <form method="POST" action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}" class="space-y-4">
            @csrf
            @if ($client->exists) @method('PUT') @endif

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Perusahaan *</label>
                <input type="text" name="company_name" value="{{ old('company_name', $client->company_name) }}" required
                    class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white focus:border-cyan-400 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nama PIC *</label>
                    <input type="text" name="pic_name" value="{{ old('pic_name', $client->pic_name) }}" required
                        class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nomor Telepon / WA *</label>
                    <input type="text" name="phone" value="{{ old('phone', $client->phone) }}" required
                        class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white focus:border-cyan-400 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $client->email) }}"
                    class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white focus:border-cyan-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Alamat Lengkap</label>
                <textarea name="address" rows="3" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white focus:border-cyan-400 focus:outline-none">{{ old('address', $client->address) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Catatan</label>
                <textarea name="notes" rows="2" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white focus:border-cyan-400 focus:outline-none">{{ old('notes', $client->notes) }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-sm">Simpan</button>
                <a href="{{ route('clients.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 text-slate-300 text-sm font-semibold">Batal</a>
            </div>
        </form>
    </div>
@endsection
