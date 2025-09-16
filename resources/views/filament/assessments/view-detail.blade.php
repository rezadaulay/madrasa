@foreach ($getRecord()->level->assessment_structure as $key => $group)
    <div class="{{ $key > 0 ? 'mt-3' : '' }}">
        <h4 class="font-semibold">{{ $group['group'] }} (Bobot {{ $group['weight'] }}%)</h4>
        <div class="overflow-x-auto border rounded-xl mt-1">
            <table class="min-w-full divide-y divide-gray-200" style="width: 100%;">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-2 py-1 text-left">Item</th>
                        @if($getRecord()->examSession->level->use_daily_score)
                            <th class="px-2 py-1">Harian</th>
                        @endif
                        <th class="px-2 py-1">Ujian</th>
                        <th class="px-2 py-1">Rata-rata</th>
                        <th class="px-2 py-1">Predikat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($group['items'] as $item)
                        @php
                            $vals = $getRecord()->scores[$item['code']] ?? [];
                            $daily = $vals['daily'] ?? null;
                            $exam = $vals['exam'] ?? null;
                            $avg = null;
                            if($getRecord()->examSession->level->use_daily_score && $daily !== null && $exam !== null){
                                $avg = round(($daily + $exam) / 2, 2);
                            } else {
                                $avg = $exam ?? $daily;
                            }
                        @endphp
                        <tr>
                            <td class="border px-2 py-1">{{ $item['label'] }}</td>
                            @if($getRecord()->examSession->level->use_daily_score)
                                <td class="border px-2 py-1 text-center">{{ $daily ?? '-' }}</td>
                            @endif
                            <td class="border px-2 py-1 text-center">{{ $exam ?? '-' }}</td>
                            <td class="border px-2 py-1 text-center">{{ $avg ?? '-' }}</td>
                            <td class="border px-2 py-1 text-center">{{ \App\Models\Assessment::getPredicate($avg) ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endforeach

