<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lending Print</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</head>
<body>
    <div class="container max-w-3xl flex flex-col h-screen mx-auto">
        <header class="flex flex-col">
            <div class="grid grid-cols-6 items-center">
                <div class="text-center">
                    <img src="https://www.pn-sinjai.go.id/images/logo_low.png" alt="Logo" class="mx-auto mb-4" style="width: 100px; height: auto;">
                </div>
                <div class="col-span-5 flex flex-col">
                    <h1 class="text-sm font-bold text-center">
                        MAHKAMAH AGUNG REPUBLIK INDONESIA<br>
                        DIREKTORAT JENDERAL BADAN PERADILAN UMUM<br>
                        PENGADILAN TINGGI MAKASSAR<br>
                        <div class="text-md">PENGADILAN NEGERI SINJAI</div>
                    </h1>
                    <div class="text-xs">
                        <p class="text-center">Jl.Jenderal Sudirman No. 1 Balangnipa, Sinjai Utara, Kabupaten Sinjai, Sulawesi Selatan</p>
                        <p class="text-center">Telepon/Fax: (0482) 21125 - 21053, 22471 Website : https://pn-sinjai.go.id 92612</p>
                    </div>
                </div>
            </div>
    
            <div class="relative">
                <hr class="border-t-2 border-black">
                <hr class="border-t-2 border-black absolute top-1 w-full">
            </div>
        </header>

        <div class="flex flex-col h-full [font-family:'Times_New_Roman']">
            <h2 class="text-lg text-center font-bold my-4 underline">FORMULIR PEMINJAMAN BERKAS</h2>

            <div class="flex flex-grow flex-col h-full w-full">
                <div class="flex flex-row w-full gap-4">
                <table class="w-full">
                    <tr>
                        <td class="w-2/7">Nama</td>
                        <td class="px-1">:</td>
                        <td class="w-full border-dotted border-b-2">{{ $data->user->person->name }}</td>
                    </tr>
                    <tr>
                        <td class="w-2/7">NIP</td>
                        <td class="px-1">:</td>
                        <td class="w-full border-dotted border-b-2">{{ $data->user->person->employee->employee_number }}</td>
                    </tr>
                    <tr>
                        <td class="w-2/7">BAGIAN</td>
                        <td class="px-1">:</td>
                        <td class="w-full border-dotted border-b-2">{{ $data->user->person->employee->division->name }}</td>
                    </tr>
                    <tr>
                        <td class="w-2/7">NOMOR PERKARA</td>
                        <td class="px-1">:</td>
                        <td class="w-full border-dotted border-b-2">{{ $data['nomor_perkara'] }}</td>
                    </tr>
                    <tr>
                        <td class="w-2/7">TUJUAN PEMINJAMAN</td>
                        <td class="px-1">:</td>
                        <td class="w-full border-dotted border-b-2">{{ $data['tujuan_peminjaman'] }}</td>
                    </tr>
                </table>
                    
                    <div class="w-1/4">
                        <img src="data:image/png;base64,{{ $qr_code }}" alt="Logo" class="mx-auto mb-4 w-full">
                    </div>
                </div>
    
    
                <table class="w-full border border-collapse border-black mt-4">
                    <thead>
                        <tr>
                            <th class="border border-black px-2 py-1">NO</th>
                            <th class="border border-black px-2 py-1">NAMA PEMINJAM</th>
                            <th class="border border-black px-2 py-1">TANGGAL PEMINJAMAN</th>
                            <th class="border border-black px-2 py-1">TANGGAL PENGEMBALIAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-black px-2 py-1 text-center">1</td>
                            <td class="border border-black px-2 py-1">{{ $data['user']['name'] }}</td>
                            <td class="border border-black px-2 py-1 text-center">{{ \Carbon\Carbon::parse($data['tanggal_peminjaman'])->translatedFormat('d F Y') }}</td>
                            <td class="border border-black px-2 py-1 text-center">{{ $data['tanggal_pengembalian'] ? \Carbon\Carbon::parse($data['tanggal_pengembalian'])->translatedFormat('d F Y') : '' }}</td>
                        </tr>
                </table>
            </div>

            <div class="grid grid-cols-2 gap-10 pb-20 text-center">
                @php
                    $panmud_hukum = $data->workflow_histories->where('state.state_name', 'approved_by_panmud_hukum')->last()?->signatory;
                    $panitera = $data->workflow_histories->where('state.state_name', 'approved_by_panitera')->last()?->signatory;
                    $ketua_pengadilan = $data->workflow_histories->where('state.state_name', 'approved_by_ketua_pengadilan')->last()?->signatory;
                @endphp
                <div class="flex flex-col">
                    <div>Meneliti</div>
                    <div>Panitera Muda Hukum</div>
                    <div class="h-[3cm]">
                        <img class="max-h-[3cm] w-full" src="{{ url($panmud_hukum?->person?->signature_image_url ?? '') }}" />
                    </div>
                    <div>{{ $panmud_hukum?->person->name }}</div>
                    <div>{{ strtoupper($panmud_hukum?->employee_number_type) }} : {{ $panmud_hukum?->employee_number }}</div>
                </div>
                <div class="flex flex-col">
                    <div>Menyetujui</div>
                    <div>Panitera</div>
                    <div class="h-[3cm] text-center">
                        <img class="max-h-[3cm] w-full" src="{{ url($panitera?->person?->signature_image_url ?? '') }}" />
                    </div>
                    <div>{{ $panitera?->person?->name }}</div>
                    <div>{{ strtoupper($panitera?->employee_number_type) }} : {{ $panitera?->employee_number }}</div>
                </div>
                <div class="col-span-full">
                    <div class="flex flex-col w-1/2 m-auto">
                        <div>Mengetahui</div>
                        <div>Ketua Pengadilan Negeri Sinjai Kelas II</div>
                        <div class="h-[3cm]">
                            <img class="max-h-[3cm] w-full" src="{{ url($ketua_pengadilan?->person->signature_image_url ?? '') }}" />
                        </div>
                        <div>{{ $ketua_pengadilan?->person->name }}</div>
                        <div>{{ strtoupper($ketua_pengadilan?->employee_number_type) }} : {{ $ketua_pengadilan?->employee_number }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>