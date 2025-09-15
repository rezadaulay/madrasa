<x-filament::page>
    {{ $this->form }}

    @if($this->attendanceData)
        <div class="mt-6">
            <form wire:submit.prevent="save">
                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2">Nama Siswa</th>
                            <th class="p-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($this->attendanceData as $index => $row)
                            <tr class="border-t">
                                <td class="p-2">{{ $row['name'] }}</td>
                                <td class="p-2">
                                    <select wire:model="attendanceData.{{ $index }}.status" class="border rounded p-1">
                                        <option value="hadir">Hadir</option>
                                        <option value="izin">Izin</option>
                                        <option value="alpa">Alpa</option>
                                        <option value="tanpa_keterangan">Tanpa Keterangan</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <x-filament::button type="submit" style="margin-top: 10px;">
                    Simpan Absensi
                </x-filament::button>
            </form>
        </div>
    @endif
</x-filament::page>
