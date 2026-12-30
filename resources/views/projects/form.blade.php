@extends('layouts.admin')

@section('page_title', $project->exists ? 'Edit Proyek' : 'Tambah Proyek')

@section('content')
    <div class="max-w-2xl bg-slate-900 border border-slate-800 rounded-2xl p-6">
        <form method="POST" action="{{ $project->exists ? route('projects.update', $project) : route('projects.store') }}" class="space-y-4">
            @csrf
            @if ($project->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Kode Proyek *</label>
                    <input type="text" name="code" value="{{ old('code', $project->code) }}" required
                        class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Klien *</label>
                    <select name="client_id" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                        <option value="">-- Pilih Klien --</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id', $project->client_id) == $client->id)>{{ $client->company_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Proyek *</label>
                <input type="text" name="name" value="{{ old('name', $project->name) }}" required
                    class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}"
                        class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}"
                        class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Status *</label>
                    <select name="status" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                        <option value="planning" @selected(old('status', $project->status) === 'planning')>Perencanaan</option>
                        <option value="active" @selected(old('status', $project->status) === 'active')>Berjalan</option>
                        <option value="completed" @selected(old('status', $project->status) === 'completed')>Selesai</option>
                        <option value="cancelled" @selected(old('status', $project->status) === 'cancelled')>Dibatalkan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nilai Budget (Rp)</label>
                <input type="number" step="0.01" min="0" name="budget" value="{{ old('budget', $project->budget ?? 0) }}"
                    class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Deskripsi / Ruang Lingkup</label>
                <textarea name="description" rows="3" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-sm">Simpan Proyek</button>
                <a href="{{ route('projects.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 text-slate-300 text-sm font-semibold">Batal</a>
            </div>
        </form>
    </div>
@endsection
