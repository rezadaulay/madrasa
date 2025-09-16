<div class="space-y-4">
    <h3 class="font-bold">Detail Penilaian per Item</h3>

    @foreach ($structure as $group)
        <div>
            <h4 class="font-semibold mt-2">{{ $group['group'] }} (Bobot {{ $group['weight'] }}%)</h4>
            <table class="w-full text-sm border mt-1">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-2 py-1 text-left">Item</th>
                        @if($useDaily)
                            <th class="px-2 py-1">Harian</th>
                        @endif
                        <th class="px-2 py-1">Ujian</th>
                        <th class="px-2 py-1">Rata-rata Item</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($group['items'] as $item)
                        @php
                            $vals = $assessment->scores[$item['code']] ?? [];
                            $daily = $vals['daily'] ?? null;
                            $exam = $vals['exam'] ?? null;
                            $avg = null;
                            if($useDaily && $daily !== null && $exam !== null){
                                $avg = round(($daily + $exam) / 2, 2);
                            } else {
                                $avg = $exam ?? $daily;
                            }
                        @endphp
                        <tr>
                            <td class="border px-2 py-1">{{ $item['label'] }}</td>
                            @if($useDaily)
                                <td class="border px-2 py-1 text-center">{{ $daily ?? '-' }}</td>
                            @endif
                            <td class="border px-2 py-1 text-center">{{ $exam ?? '-' }}</td>
                            <td class="border px-2 py-1 text-center">{{ $avg ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</div>
