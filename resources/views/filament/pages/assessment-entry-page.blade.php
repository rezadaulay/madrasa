<x-filament-panels::page>
    {{ $this->form }}

    @if($this->templateStructure && $this->scores)
        <form wire:submit.prevent="save" class="mt-6">
            <table class="w-full border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2">Nama Siswa</th>
                        @foreach($this->templateStructure as $group)
                            @foreach($group['items'] as $item)
                                <th class="p-2">{{ $item['label'] }}</th>
                            @endforeach
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($this->scores as $studentId => $row)
                        <tr class="border-t">
                            <td class="p-2">{{ $row['student_name'] }}</td>
                            @foreach($this->templateStructure as $group)
                                @foreach($group['items'] as $item)
                                    <td class="p-2">
                                        <input type="number" min="0" max="100"
                                               wire:model="scores.{{ $studentId }}.items.{{ $item['code'] }}"
                                               class="border rounded p-1 w-20" />
                                    </td>
                                @endforeach
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <x-filament::button type="submit" style="margin-top: 10px;">
                Simpan Nilai
            </x-filament::button>
        </form>
    @endif
</x-filament-panels::page>
