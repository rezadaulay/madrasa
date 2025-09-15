<x-filament-panels::page>
        {{-- <div class="text-right">
            <x-filament::button href="{{ \App\Filament\Pages\AttendanceSessionPage::getUrl() }}" tag="a">
                Input Absensi
            </x-filament::button>
        </div> --}}
        <x-filament::section>
            {{-- <x-slot name="heading">
                Rekap Absensi
            </x-slot> --}}
            <div class="space-y-6">


                {{ $this->form }}

                @if ($mode === 'sessions')
                    <div class="overflow-x-auto border rounded-xl">
                        <table class="min-w-full divide-y divide-gray-200" style="width: 100%;">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Tanggal</th>
                                    <th class="px-4 py-2 text-center">Hadir</th>
                                    <th class="px-4 py-2 text-center">Izin</th>
                                    <th class="px-4 py-2 text-center">Alpa</th>
                                    {{-- <th class="px-4 py-2 text-center">Tanpa Ket.</th> --}}
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($recapData as $row)
                                    <tr>
                                        <td class="px-4 py-2">{{ $row['session_date'] }}</td>
                                        <td class="px-4 py-2 text-center">{{ $row['hadir_count'] }}</td>
                                        <td class="px-4 py-2 text-center">{{ $row['izin_count'] }}</td>
                                        <td class="px-4 py-2 text-center">{{ $row['alpa_count'] }}</td>
                                        {{-- <td class="px-4 py-2 text-center">{{ $row['tanpa_count'] }}</td> --}}
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @elseif ($mode === 'detail_student' && $student_id)
                    <div class="overflow-x-auto border rounded-xl">
                        <table class="min-w-full divide-y divide-gray-200" style="width: 100%;">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Tanggal</th>
                                    <th class="px-4 py-2 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($recapData as $row)
                                    <tr>
                                        <td class="px-4 py-2">{{ $row['session_date'] }}</td>
                                        <td class="px-4 py-2 text-center">
                                            @php
                                                $colors = [
                                                    'hadir' => 'bg-green-100 text-green-800',
                                                    'izin' => 'bg-yellow-100 text-yellow-800',
                                                    'alpa' => 'bg-red-100 text-red-800',
                                                    'tanpa_keterangan' => 'bg-gray-100 text-gray-800',
                                                ];
                                            @endphp
                                            <span class="px-2 py-1 rounded {{ $colors[$row['status']] ?? 'bg-gray-100' }}">
                                                {{ ucfirst($row['status']) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="overflow-x-auto border rounded-xl">
                        <table class="min-w-full divide-y divide-gray-200" style="width: 100%;">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Nama Siswa</th>
                                    <th class="px-4 py-2 text-center">Hadir</th>
                                    <th class="px-4 py-2 text-center">Izin</th>
                                    <th class="px-4 py-2 text-center">Alpa</th>
                                    <th class="px-4 py-2 text-center">Tanpa Ket.</th>
                                    <th class="px-4 py-2 text-center">Persentase Hadir</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($recapData as $row)
                                    <tr>
                                        <td class="px-4 py-2">{{ $row['name'] }}</td>
                                        <td class="px-4 py-2 text-center">{{ $row['hadir'] }}</td>
                                        <td class="px-4 py-2 text-center">{{ $row['izin'] }}</td>
                                        <td class="px-4 py-2 text-center">{{ $row['alpa'] }}</td>
                                        <td class="px-4 py-2 text-center">{{ $row['tanpa'] }}</td>
                                        <td class="px-4 py-2 text-center font-bold">{{ $row['percent'] }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </x-filament::section>
</x-filament-panels::page>
