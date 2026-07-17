 <x-app-layout>

     <x-slot name="header">
         <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
             Detail Laporan
         </h2>
     </x-slot>

     <div class="py-8">

         <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

             <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-8">

                 <div class="mb-6">
                     <a href="{{ route('reports.index') }}" class="text-blue-600 hover:underline">
                         ← Kembali ke Laporan Saya
                     </a>
                 </div>

                 <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                     {{-- FOTO --}}
                     <div>

                         <img src="{{ asset('storage/' . $report->photo) }}" alt="Foto Laporan"
                             class="rounded-lg shadow w-full object-cover">

                     </div>

                     {{-- DETAIL --}}
                     <div>

                         <div class="mb-5">

                             <h3 class="text-sm text-gray-500 dark:text-gray-400">
                                 Lokasi
                             </h3>

                             <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                 {{ $report->location }}
                             </p>

                         </div>

                         <div class="mb-5">

                             <h3 class="text-sm text-gray-500 dark:text-gray-400">
                                 Kategori
                             </h3>

                             <p class="text-lg text-gray-900 dark:text-gray-100">
                                 {{ $report->category }}
                             </p>

                         </div>

                         <div class="mb-5">

                             <h3 class="text-sm text-gray-500 dark:text-gray-400">
                                 Status
                             </h3>

                             @if ($report->status == 'Menunggu')
                                 <div class="mt-8">

                                     <a href="{{ route('reports.edit', $report) }}"
                                         class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded">
                                         Edit Laporan
                                     </a>

                                 </div>

                                 @if ($report->status === 'Menunggu')
                                     <form action="{{ route('reports.destroy', $report) }}" method="POST"
                                         class="mt-3" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">

                                         @csrf
                                         @method('DELETE')

                                         <button type="submit"
                                             class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded">
                                             Hapus Laporan
                                         </button>

                                     </form>
                                 @endif
                                 <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                     {{ $report->status }}
                                 </span>
                             @elseif($report->status == 'Diproses')
                                 <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                     {{ $report->status }}
                                 </span>
                             @else
                                 <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                     {{ $report->status }}
                                 </span>
                             @endif

                         </div>

                         <div class="mb-5">

                             <h3 class="text-sm text-gray-500 dark:text-gray-400">
                                 Tanggal Laporan
                             </h3>

                             <p class="text-gray-900 dark:text-gray-100">
                                 {{ $report->created_at->format('d F Y') }}
                             </p>

                         </div>

                     </div>

                 </div>

                 <div class="mt-8">

                     <h3 class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                         Deskripsi
                     </h3>

                     <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4">

                         <p class="text-gray-900 dark:text-gray-100">
                             {{ $report->description }}
                         </p>

                     </div>

                 </div>

             </div>

         </div>

     </div>

 </x-app-layout>
