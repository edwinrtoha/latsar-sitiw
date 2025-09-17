<?php
// database/migrations/2025_09_17_000002_fix_spatie_model_id_uuid_cross_db.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'])) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            // ===== model_has_roles =====
            Schema::table('model_has_roles', function (Blueprint $table) {
                // FK default Spatie: model_has_roles_role_id_foreign
                // Drop via kolom agar nama index otomatis terselesaikan
                try { $table->dropForeign(['role_id']); } catch (\Throwable $e) {}
                // Nama PK default: model_has_roles_role_model_type_primary
                try { $table->dropPrimary('model_has_roles_role_model_type_primary'); } catch (\Throwable $e) { $table->dropPrimary(); }
            });
            DB::statement('ALTER TABLE model_has_roles MODIFY model_id CHAR(36) NOT NULL');
            Schema::table('model_has_roles', function (Blueprint $table) {
                $table->primary(['role_id', 'model_id', 'model_type'], 'model_has_roles_role_model_type_primary');
                // Re-create FK
                $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();
            });

            // ===== model_has_permissions =====
            Schema::table('model_has_permissions', function (Blueprint $table) {
                try { $table->dropForeign(['permission_id']); } catch (\Throwable $e) {}
                try { $table->dropPrimary('model_has_permissions_permission_model_type_primary'); } catch (\Throwable $e) { $table->dropPrimary(); }
            });
            DB::statement('ALTER TABLE model_has_permissions MODIFY model_id CHAR(36) NOT NULL');
            Schema::table('model_has_permissions', function (Blueprint $table) {
                $table->primary(['permission_id', 'model_id', 'model_type'], 'model_has_permissions_permission_model_type_primary');
                $table->foreign('permission_id')->references('id')->on('permissions')->cascadeOnDelete();
            });

            DB::statement('SET FOREIGN_KEY_CHECKS=1');
            return;
        }

        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');

            // DROP index global lama supaya tidak bentrok
            DB::statement('DROP INDEX IF EXISTS model_has_roles_model_id_model_type_index');
            DB::statement('DROP INDEX IF EXISTS model_has_permissions_model_id_model_type_index');

            // ===== model_has_roles =====
            Schema::create('model_has_roles_new', function (Blueprint $table) {
                $table->unsignedBigInteger('role_id');
                $table->string('model_type');
                $table->char('model_id', 36);
                // boleh pakai nama index yang sama sekarang karena yang lama sudah di-drop
                $table->index(['model_id', 'model_type'], 'model_has_roles_model_id_model_type_index');
                $table->primary(['role_id', 'model_id', 'model_type'], 'model_has_roles_role_model_type_primary');
            });

            DB::statement("
                INSERT INTO model_has_roles_new (role_id, model_type, model_id)
                SELECT role_id, model_type, CAST(model_id AS TEXT)
                FROM model_has_roles
            ");

            Schema::drop('model_has_roles');
            Schema::rename('model_has_roles_new', 'model_has_roles');

            // ===== model_has_permissions =====
            Schema::create('model_has_permissions_new', function (Blueprint $table) {
                $table->unsignedBigInteger('permission_id');
                $table->string('model_type');
                $table->char('model_id', 36);
                $table->index(['model_id', 'model_type'], 'model_has_permissions_model_id_model_type_index');
                $table->primary(['permission_id', 'model_id', 'model_type'], 'model_has_permissions_permission_model_type_primary');
            });

            DB::statement("
                INSERT INTO model_has_permissions_new (permission_id, model_type, model_id)
                SELECT permission_id, model_type, CAST(model_id AS TEXT)
                FROM model_has_permissions
            ");

            Schema::drop('model_has_permissions');
            Schema::rename('model_has_permissions_new', 'model_has_permissions');

            DB::statement('PRAGMA foreign_keys = ON');
            return;
        }


        // Postgres (opsional): alter type menggunakan USING
        if ($driver === 'pgsql') {
            // Drop PK dulu
            Schema::table('model_has_roles', function (Blueprint $table) {
                $table->dropPrimary();
            });
            DB::statement('ALTER TABLE model_has_roles ALTER COLUMN model_id TYPE CHAR(36) USING model_id::text');
            Schema::table('model_has_roles', function (Blueprint $table) {
                $table->primary(['role_id', 'model_id', 'model_type'], 'model_has_roles_role_model_type_primary');
            });

            Schema::table('model_has_permissions', function (Blueprint $table) {
                $table->dropPrimary();
            });
            DB::statement('ALTER TABLE model_has_permissions ALTER COLUMN model_id TYPE CHAR(36) USING model_id::text');
            Schema::table('model_has_permissions', function (Blueprint $table) {
                $table->primary(['permission_id', 'model_id', 'model_type'], 'model_has_permissions_permission_model_type_primary');
            });

            return;
        }

        // Fallback: lempar error agar tidak silent
        throw new RuntimeException("Unsupported driver: {$driver}");
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'])) {
            Schema::table('model_has_roles', function (Blueprint $table) {
                $table->dropPrimary();
            });
            DB::statement('ALTER TABLE model_has_roles MODIFY model_id BIGINT UNSIGNED NOT NULL');
            Schema::table('model_has_roles', function (Blueprint $table) {
                $table->primary(['role_id', 'model_id', 'model_type'], 'model_has_roles_role_model_type_primary');
            });

            Schema::table('model_has_permissions', function (Blueprint $table) {
                $table->dropPrimary();
            });
            DB::statement('ALTER TABLE model_has_permissions MODIFY model_id BIGINT UNSIGNED NOT NULL');
            Schema::table('model_has_permissions', function (Blueprint $table) {
                $table->primary(['permission_id', 'model_id', 'model_type'], 'model_has_permissions_permission_model_type_primary');
            });

            return;
        }

        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');

            // Balikkan lagi ke BIGINT (rebuild balik)
            Schema::create('model_has_roles_old', function (Blueprint $table) {
                $table->unsignedBigInteger('role_id');
                $table->string('model_type');
                $table->unsignedBigInteger('model_id');
                $table->index(['model_id', 'model_type'], 'model_has_roles_model_id_model_type_index');
                $table->primary(['role_id', 'model_id', 'model_type'], 'model_has_roles_role_model_type_primary');
            });
            DB::statement("
                INSERT INTO model_has_roles_old (role_id, model_type, model_id)
                SELECT role_id, model_type, CAST(model_id AS INTEGER)
                FROM model_has_roles
            ");
            Schema::drop('model_has_roles');
            Schema::rename('model_has_roles_old', 'model_has_roles');

            Schema::create('model_has_permissions_old', function (Blueprint $table) {
                $table->unsignedBigInteger('permission_id');
                $table->string('model_type');
                $table->unsignedBigInteger('model_id');
                $table->index(['model_id', 'model_type'], 'model_has_permissions_model_id_model_type_index');
                $table->primary(['permission_id', 'model_id', 'model_type'], 'model_has_permissions_permission_model_type_primary');
            });
            DB::statement("
                INSERT INTO model_has_permissions_old (permission_id, model_type, model_id)
                SELECT permission_id, model_type, CAST(model_id AS INTEGER)
                FROM model_has_permissions
            ");
            Schema::drop('model_has_permissions');
            Schema::rename('model_has_permissions_old', 'model_has_permissions');

            DB::statement('PRAGMA foreign_keys = ON');

            return;
        }

        if ($driver === 'pgsql') {
            Schema::table('model_has_roles', function (Blueprint $table) {
                $table->dropPrimary();
            });
            DB::statement('ALTER TABLE model_has_roles ALTER COLUMN model_id TYPE BIGINT USING model_id::bigint');
            Schema::table('model_has_roles', function (Blueprint $table) {
                $table->primary(['role_id', 'model_id', 'model_type'], 'model_has_roles_role_model_type_primary');
            });

            Schema::table('model_has_permissions', function (Blueprint $table) {
                $table->dropPrimary();
            });
            DB::statement('ALTER TABLE model_has_permissions ALTER COLUMN model_id TYPE BIGINT USING model_id::bigint');
            Schema::table('model_has_permissions', function (Blueprint $table) {
                $table->primary(['permission_id', 'model_id', 'model_type'], 'model_has_permissions_permission_model_type_primary');
            });

            return;
        }

        throw new RuntimeException("Unsupported driver: {$driver}");
    }
};
