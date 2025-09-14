<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lending Print</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="container flex flex-col h-screen mx-auto">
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
                        <div class="text-md">PEGADILAN NEGERI SINJAI</div>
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
                <table class="w-full">
                    <tr>
                        <td class="w-1/4">Nama</td>
                        <td class="px-1">:</td>
                        <td class="w-full border-dotted border-b-2">{{ $data['user']['name'] }}</td>
                    </tr>
                    <tr>
                        <td class="w-1/4">NIP</td>
                        <td class="px-1">:</td>
                        <td class="w-full border-dotted border-b-2">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="w-1/4">BAGIAN</td>
                        <td class="px-1">:</td>
                        <td class="w-full border-dotted border-b-2">{{ $data['division']['name'] }}</td>
                    </tr>
                    <tr>
                        <td class="w-1/4">NOMOR PERKARA</td>
                        <td class="px-1">:</td>
                        <td class="w-full border-dotted border-b-2">{{ $data['nomor_perkara'] }}</td>
                    </tr>
                    <tr>
                        <td class="w-1/4">TUJUAN PEMINJAMAN</td>
                        <td class="px-1">:</td>
                        <td class="w-full border-dotted border-b-2">{{ $data['tujuan_peminjaman'] }}</td>
                    </tr>
                </table>
    
    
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
                            <td class="border border-black px-2 py-1 text-center">{{ \Carbon\Carbon::parse($data['tanggal_pengembalian'])->translatedFormat('d F Y') }}</td>
                        </tr>
                </table>
            </div>

            <div class="flex flex-col gap-10 pb-20">
                <table class="w-full">
                    <tr class="w-full">
                        <td class="text-center">Peminjam</td>
                        <td class="text-center">Meneliti<br>Panitera Muda Hukum</td>
                        <td class="text-center">Menyetujui<br>Panitera</td>
                    </tr>
                    <tr class="w-full">
                        <td class="h-[3cm]"></td>
                        <td class="h-[3cm]"></td>
                        <td class="h-[3cm]"></td>
                    </tr>
                    <tr class="w-full">
                        <td class="text-center">{{ $data['user']['name'] }}</td>
                        <td class="text-center">ABDUL RAHIM, S.H</td>
                        <td class="text-center">HJ. WAHIDA ACHMAD, S.H</td>
                    </tr>
                </table>
    
    
                <table class="w-full">
                    <tr>
                        <td class="text-center">Mengetahui,<br>Ketua Pengadilan Negeri Sinjai Kelas II</td>
                    </tr>
                    <tr>
                        <td class="h-[3cm]"></td>
                    </tr>
                    <tr>
                        <td class="text-center">ANTHONIE SPILKAM MONA,S.H.,M.H.</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>