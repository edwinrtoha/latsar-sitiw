<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sikep = [
            [
                "employee_number" => "198110172006041001",
                "name" => "ANTHONIE SPILKAM MONA, S.H.,M.H",
                "Jabatan" => "Ketua Pengadilan Tingkat Pertama Klas II",
                "division" => "Ketua Pengadilan",
            ],
            [
                "employee_number" => "197801062003122001",
                "name" => "SUCI ASTRI PRAMAWATI, S.H., M.Hum.",
                "Jabatan" => "Wakil Ketua Tingkat Pertama",
                "division" => "Wakil Ketua Pengadilan",
            ],
            [
                "employee_number" => "197306301993032003",
                "name" => "WAHIDA ACHMAD, S.H.",
                "Jabatan" => "Panitera Tingkat Pertama Klas II",
                "division" => "Panitera",
            ],
            [
                "employee_number" => "196605251990031005",
                "name" => "SYAPARUDDIN BURANGA, S.H.",
                "Jabatan" => "Panitera Muda Tingkat Pertama Klas II",
                "division" => "Panitera Muda Pidana",
            ],
            [
                "employee_number" => "196604151986031001",
                "name" => "SUDIRMAN, S.H.",
                "Jabatan" => "Panitera Muda Tingkat Pertama Klas II",
                "division" => "Panitera Muda Perdata",
            ],
            [
                "employee_number" => "196712311991031035",
                "name" => "ABDUL RAHIM, S.H.",
                "Jabatan" => "Panitera Muda Tingkat Pertama Klas II",
                "division" => "Panitera Muda Hukum",
            ],
            [
                "employee_number" => "198802102011012013",
                "name" => "NURFADHILAH, S.H.",
                "Jabatan" => "Panitera Pengganti Tingkat Pertama",
                "division" => "Panitera",
            ],
            [
                "employee_number" => "200012142025062021",
                "name" => "SOFIA RAMADHANA, A.Md.M.",
                "Jabatan" => "Klerek - Dokumentalis Hukum",
                "division" => "Panitera Muda Pidana",
            ],
            [
                "employee_number" => "199901292022031005",
                "name" => "FERRY YOSUA JANUARISMAN SINAGA, A.Md.A.B.",
                "Jabatan" => "Klerek - Pengelola Penanganan Perkara",
                "division" => "Panitera Muda Perdata",
            ],
            [
                "employee_number" => "199807292025062017",
                "name" => "SITI WIJAYANTI, A.Md.Kom.",
                "Jabatan" => "Klerek - Dokumentalis Hukum",
                "division" => "Panitera Muda Hukum",
            ],
            [
                "employee_number" => "197606112025212013",
                "name" => "EVI SUSANTI, S.H.",
                "Jabatan" => "Penata Layanan Operasional",
                "division" => "Panitera Muda Hukum",
            ],
            [
                "employee_number" => "198311012025211032",
                "name" => "AHCMAD YANI TASWIN",
                "Jabatan" => "Operator Layanan Operasional",
                "division" => "Panitera Muda Pidana",
            ],
            [
                "employee_number" => "198601012025212084",
                "name" => "RAHMAWATI",
                "Jabatan" => "Operator Layanan Operasional",
                "division" => "Panitera Muda Perdata",
            ],
            [
                "employee_number" => "198202182025212025",
                "name" => "SARI BULAN",
                "Jabatan" => "Operator Layanan Operasional",
                "division" => "Panitera Muda Hukum",
            ],
        ];

        $sikep = collect($sikep);

        DB::beginTransaction();

        try {
            // create role employee if not exists
            if (!\Spatie\Permission\Models\Role::where('name', 'Employee')->exists()) {
                $roleEmployee = \App\Models\Role::create(['name' => 'Employee']);
                /*
                    give role employee permission to lending
                        'view',
                        'view_any',
                        'view_all',
                        'create',
                        'update',
                        'update_all',
                        'delete',
                        'delete_any',
                        'delete_all',
                */
                $roleEmployee->givePermissionTo([
                    'view_lending',
                    'view_any_lending',
                    'view_all_lending',
                    'create_lending',
                    'update_lending',
                    'update_all_lending',
                    'delete_lending',
                    'delete_any_lending',
                    'delete_all_lending',
                ]);
            }
            $sikep->each(function ($item) {
                $division = \App\Models\Division::firstOrCreate(
                    ['name' => $item['division']],
                );

                $person = \App\Models\Person::firstOrCreate(
                    ['name' => $item['name']],
                );

                \App\Models\Employee::firstOrCreate(
                    [
                        'employee_number' => $item['employee_number'],
                        'employee_number_type' => 'nip',
                        'person_id' => $person->id
                    ],
                    [
                        'person_id' => $person->id,
                        'division_id' => $division->id,
                    ]
                );

                $user = \App\Models\User::firstOrCreate(
                    ['name' => $item['name']],
                    [
                        'name' => $item['name'],
                        'email' => strtolower(explode(' ', $item['name'])[0]) . '@spam4.me',
                        'password' => bcrypt('password'),
                        'person_id' => $person->id,
                    ]
                );

                // assign user to role employee
                $user->assignRole('Employee');
                
                // if division exists as role, assign it
                if (\Spatie\Permission\Models\Role::where('name', $item['division'])->exists()) {
                    $user->assignRole($item['division']);
                }
                else {
                    \Spatie\Permission\Models\Role::create(['name' => $item['division']]);
                }
                $user->assignRole($item['division']);
            });

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

    }
}
