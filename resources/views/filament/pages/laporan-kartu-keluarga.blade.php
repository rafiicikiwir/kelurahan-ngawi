<x-filament-panels::page>
    @php
        $stats = $this->getStatistik();
        $user = auth()->user();
        $bebasWilayah = $user->rt_id === null && $user->rw_id === null;
        $totalAktif = $stats['total_aktif'] > 0 ? $stats['total_aktif'] : 1;
    @endphp

    <div class="space-y-6">
        {{-- FILTER WILAYAH --}}
        @if ($bebasWilayah)
            <x-filament::section
                heading="Filter Wilayah"
                description="Gunakan filter untuk melihat data per RW atau RT."
                icon="heroicon-o-funnel"
                collapsible
                collapsed
            >
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-200">Rukun Warga (RW)</label>
                        <x-filament::input.wrapper>
                            <x-filament::input.select wire:model.live="rw_id">
                                <option value="">Semua RW</option>
                                @foreach ($this->getRwOptions() as $id => $nomor)
                                    <option value="{{ $id }}">RW {{ $nomor }}</option>
                                @endforeach
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-200">Rukun Tetangga (RT)</label>
                        <x-filament::input.wrapper>
                            <x-filament::input.select wire:model.live="rt_id">
                                <option value="">Semua RT</option>
                                @foreach ($this->getRtOptions() as $id => $nomor)
                                    <option value="{{ $id }}">RT {{ $nomor }}</option>
                                @endforeach
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>
                </div>
            </x-filament::section>
        @endif

        {{-- RINGKASAN UTAMA --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-filament::section>
                <div class="flex items-center gap-3.5">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-white/10 dark:text-gray-200">
                        <x-filament::icon icon="heroicon-o-home" class="h-6 w-6" />
                    </div>
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Total KK Aktif</div>
                        <div class="mt-0.5 text-2xl font-bold tabular-nums tracking-tight text-gray-950 dark:text-white">
                            {{ number_format($stats['total_aktif']) }} <span class="text-xs font-normal text-gray-500">keluarga</span>
                        </div>
                    </div>
                </div>
            </x-filament::section>

            <x-filament::section>
                <div class="flex items-center gap-3.5">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-white/10 dark:text-gray-200">
                        <x-filament::icon icon="heroicon-o-home-modern" class="h-6 w-6" />
                    </div>
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">KK Nonaktif</div>
                        <div class="mt-0.5 text-2xl font-bold tabular-nums tracking-tight text-gray-950 dark:text-white">
                            {{ number_format($stats['per_status']['nonaktif'] ?? 0) }} <span class="text-xs font-normal text-gray-500">keluarga</span>
                        </div>
                    </div>
                </div>
            </x-filament::section>

            <x-filament::section>
                <div class="flex items-center gap-3.5">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-white/10 dark:text-gray-200">
                        <x-filament::icon icon="heroicon-o-user-group" class="h-6 w-6" />
                    </div>
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Rata-rata Anggota / KK</div>
                        <div class="mt-0.5 text-2xl font-bold tabular-nums tracking-tight text-gray-950 dark:text-white">
                            {{ number_format($stats['rata_rata_anggota'], 1) }} <span class="text-xs font-normal text-gray-500">jiwa</span>
                        </div>
                    </div>
                </div>
            </x-filament::section>
        </div>

        {{-- RINCIAN --}}
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <x-filament::section heading="Berdasarkan Jenis Kartu Keluarga" icon="heroicon-o-identification">
                <div class="overflow-x-auto">
                    <table class="sikel-table w-full text-start text-sm divide-y divide-gray-200 dark:divide-white/5">
                        <thead>
                            <tr class="text-xs uppercase text-gray-500 dark:text-gray-400">
                                <th class="py-2.5 px-3 font-semibold text-start">Jenis Kartu Keluarga</th>
                                <th class="py-2.5 px-3 font-semibold text-end">Jumlah KK</th>
                                <th class="py-2.5 px-3 font-semibold text-end">Porsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-white/5">
                            @forelse ($stats['per_status_kk'] as $jenisKk => $total)
                                @php $persen = round(($total / $totalAktif) * 100, 1); @endphp
                                <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="py-2.5 px-3 font-medium text-gray-900 dark:text-white">
                                        {{ $jenisKk === 'kelurahan' ? 'KK Asli Kelurahan Ngawi' : 'KK Luar Domisili' }}
                                    </td>
                                    <td class="py-2.5 px-3 text-end font-semibold tabular-nums text-gray-900 dark:text-white">
                                        {{ number_format($total) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-end tabular-nums text-xs text-gray-500 dark:text-gray-400">
                                        {{ $persen }}%
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-4 text-center text-gray-400">Belum ada data kartu keluarga.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>

            <x-filament::section heading="Berdasarkan Status Keaktifan KK" icon="heroicon-o-document-check">
                <div class="overflow-x-auto">
                    <table class="sikel-table w-full text-start text-sm divide-y divide-gray-200 dark:divide-white/5">
                        <thead>
                            <tr class="text-xs uppercase text-gray-500 dark:text-gray-400">
                                <th class="py-2.5 px-3 font-semibold text-start">Status Keaktifan</th>
                                <th class="py-2.5 px-3 font-semibold text-end">Jumlah KK</th>
                                <th class="py-2.5 px-3 font-semibold text-end">Porsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-white/5">
                            @forelse ($stats['per_status'] as $status => $total)
                                @php
                                    $totalKkSemua = array_sum($stats['per_status']) ?: 1;
                                    $persen = round(($total / $totalKkSemua) * 100, 1);
                                @endphp
                                <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="py-2.5 px-3 capitalize font-medium text-gray-900 dark:text-white">
                                        {{ ucfirst($status) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-end font-semibold tabular-nums text-gray-900 dark:text-white">
                                        {{ number_format($total) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-end tabular-nums text-xs text-gray-500 dark:text-gray-400">
                                        {{ $persen }}%
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-4 text-center text-gray-400">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        </div>
    </div>
</x-filament-panels::page>
