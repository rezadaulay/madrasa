<x-filament-panels::page>

    <x-filament::section>
        {{-- <x-slot name="heading">
            Input Absensi
        </x-slot> --}}
        <div class="space-y-6">


    {{ $this->form }}

    @if($this->attendanceData)
        <div class="mt-6">
            <form wire:submit.prevent="save">
                <div class="overflow-x-auto border rounded-xl">
                  <table class="min-w-full divide-y divide-gray-200" style="width: 100%;">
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
                                    <x-filament::input.wrapper>
                                        <x-filament::input.select wire:model="attendanceData.{{ $index }}.status">
                                            <option value="hadir">Hadir</option>
                                            <option value="izin">Izin</option>
                                            <option value="alpa">Alpa</option>
                                            {{-- <option value="tanpa_keterangan">Tanpa Keterangan</option> --}}
                                        </x-filament::input.select>
                                    </x-filament::input.wrapper>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>

                <x-filament::button wire:click="save" type="button" style="margin-top: 10px;" wire:confirm="Apakah Anda yakin ingin menyimpan absensi?">
                    Simpan Absensi
                </x-filament::button>
            </form>
        </div>
    @endif

        </div>
    </x-filament::section>
</x-filament-panels::page>
