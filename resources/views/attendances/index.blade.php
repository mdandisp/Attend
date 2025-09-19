@extends('layouts.app')

@section('title', 'Data Presensi')

@section('content')
<h2 class="text-2xl font-bold text-gray-800 mb-6">Data Presensi</h2>

<div class="dropdown mb-3">
  <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
    Export PDF
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
    <li>
      <a class="dropdown-item" href="{{ route('attendances.viewPdf') }}" target="_blank">
        📄 Lihat PDF
      </a>
    </li>
    <li>
      <a class="dropdown-item" href="{{ route('attendances.exportPdf') }}">
        ⬇️ Download PDF
      </a>
    </li>
  </ul>
</div>

<div class="overflow-x-auto">
    <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
        <thead class="bg-gradient-to-r from-blue-700 to-blue-900 p-4 justify-between shadow text-white text-left">
            <tr>
                <th class="py-3 px-4">No.</th>
                <th class="py-3 px-4">Nama</th>
                <th class="py-3 px-4">Tanggal</th>
                <th class="py-3 px-4">Check In</th>
                <th class="py-3 px-4">Check Out</th>
                <th class="py-3 px-4">Status</th>
            </tr>
        </thead>
        <tbody class="text-gray-700">
            @foreach ($attendances as $att)
                <tr class="border-b hover:bg-gray-100" data-bs-toggle="modal" 
            data-bs-target="#detailModal{{ $att->id }}">
                    <td class="py-2 px-4">{{ $loop->iteration }}</td>
                    <td class="py-2 px-4">{{ $att->user->name }}</td>
                    <td class="py-2 px-4">{{ $att->date }}</td>
                    <td class="py-2 px-4">
                        @if($att->status === 'Hadir' && $att->check_in)
                            {{ $att->check_in }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="py-2 px-4">
                        @if($att->status === 'Hadir' && $att->check_out)
                            {{ $att->check_out }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="py-2 px-4">
                        @php
                            $statusClasses = [
                                'Hadir' => 'bg-green-500',
                                'Izin' => 'bg-blue-500 text-gray-800',
                                'Sakit' => 'bg-orange-500',
                                'Alpha' => 'bg-red-500'
                            ];
                            $class = $statusClasses[$att->status] ?? 'bg-gray-400';
                        @endphp
                        <span class="px-3 py-1 rounded-full text-white font-semibold {{ $class }}">
                            {{ $att->status }}
                        </span>
                    </td>
                </tr>
                <!-- Modal Detail -->
            <div class="modal fade" id="detailModal{{ $att->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content dark:bg-gray-800 dark:text-gray-100 shadow-lg rounded-lg">
                <div class="modal-header bg-gradient-to-r from-blue-900 to-blue-700 text-white">
                    <h5 class="modal-title font-semibold">Detail Presensi - {{ $att->user->name }}</h5>
                    <button type="button" class="btn-close bg-white rounded-full p-2" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body space-y-3">
                    <div class="flex justify-between p-3 bg-gray-100 dark:bg-gray-700 rounded">
                    <span class="font-semibold">👤 Nama</span>
                    <span>{{ $att->user->name }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-gray-100 dark:bg-gray-700 rounded">
                    <span class="font-semibold">📅 Tanggal</span>
                    <span>{{ $att->date }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-gray-100 dark:bg-gray-700 rounded">
                    <span class="font-semibold">⏰ Check In</span>
                    <span>{{ $att->check_in ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-gray-100 dark:bg-gray-700 rounded">
                    <span class="font-semibold">⏰ Check Out</span>
                    <span>{{ $att->check_out ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between p-3 bg-gray-100 dark:bg-gray-700 rounded">
                    <span class="font-semibold">📌 Status</span>
                    @php
                        $statusClasses = [
                            'Hadir' => 'bg-green-500',
                            'Izin' => 'bg-blue-500',
                            'Sakit' => 'bg-orange-500',
                            'Alpha' => 'bg-red-500'
                        ];
                        $class = $statusClasses[$att->status] ?? 'bg-gray-400';
                    @endphp
                    <span class="px-3 py-1 rounded-full text-white text-sm font-semibold {{ $class }}">
                        {{ $att->status }}
                    </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
                </div>
            </div>
            </div>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
