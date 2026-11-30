<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t): void {
            $t->id(); $t->string('name'); $t->string('email')->unique();
            $t->string('password'); $t->string('role', 20); $t->rememberToken(); $t->timestamps();
        });
        Schema::create('sessions', function (Blueprint $t): void {
            $t->string('id')->primary(); $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable(); $t->text('user_agent')->nullable();
            $t->longText('payload'); $t->integer('last_activity')->index();
        });
        Schema::create('cache', function (Blueprint $t): void {
            $t->string('key')->primary(); $t->mediumText('value'); $t->integer('expiration')->index();
        });
        Schema::create('cache_locks', function (Blueprint $t): void {
            $t->string('key')->primary(); $t->string('owner'); $t->integer('expiration')->index();
        });
        Schema::create('projects', function (Blueprint $t): void {
            $t->id(); $t->string('code', 50)->unique(); $t->string('name', 160);
            foreach (['client', 'contractor', 'laboratory', 'address', 'contract', 'engineer'] as $field) {
                $t->string($field)->nullable();
            }
            $t->date('project_date')->nullable(); $t->foreignId('created_by')->constrained('users'); $t->timestamps();
        });
        Schema::create('boreholes', function (Blueprint $t): void {
            $t->id(); $t->foreignId('project_id')->constrained(); $t->string('code', 50);
            $t->decimal('latitude', 10, 7)->nullable(); $t->decimal('longitude', 10, 7)->nullable();
            $t->unique(['project_id', 'code']); $t->timestamps();
        });
        Schema::create('samples', function (Blueprint $t): void {
            $t->id(); $t->foreignId('borehole_id')->constrained(); $t->string('code', 50)->unique();
            $t->decimal('depth_from', 9, 3); $t->decimal('depth_to', 9, 3);
            $t->text('description')->nullable(); $t->string('sample_type', 100)->nullable();
            $t->date('sampled_at')->nullable(); $t->date('received_at')->nullable(); $t->timestamps();
        });
        Schema::create('standards', function (Blueprint $t): void {
            $t->id(); $t->string('code', 80); $t->string('edition', 50); $t->string('method', 30);
            $t->string('reference_clause')->nullable(); $t->json('rules'); $t->timestamps();
            $t->unique(['code', 'edition', 'method']);
        });
        Schema::create('equipment', function (Blueprint $t): void {
            $t->id(); $t->string('code',50)->unique(); $t->string('name',120);
            $t->date('calibrated_at'); $t->date('valid_until'); $t->timestamps();
        });
        Schema::create('tests', function (Blueprint $t): void {
            $t->id(); $t->foreignId('sample_id')->constrained(); $t->foreignId('created_by')->constrained('users');
            $t->foreignId('equipment_id')->nullable()->constrained('equipment');
            $t->foreignId('standard_id')->nullable()->constrained('standards');
            $t->uuid('request_key'); $t->string('request_hash',64); $t->unique(['created_by','request_key']);
            $t->foreignId('previous_id')->nullable()->unique()->constrained('tests');
            $t->unsignedInteger('revision')->default(1); $t->unsignedInteger('version')->default(1);
            $t->string('method',30); $t->string('status',20)->default('draft')->index();
            $t->date('tested_at'); $t->json('measurements'); $t->json('result')->nullable(); $t->timestamps();
        });
        Schema::create('audit_logs', function (Blueprint $t): void {
            $t->id(); $t->foreignId('test_id')->constrained('tests'); $t->foreignId('user_id')->constrained();
            $t->string('action',25); $t->unsignedInteger('revision'); $t->text('reason')->nullable();
            $t->json('before')->nullable(); $t->json('after'); $t->timestamp('created_at');
        });
    }

    public function down(): void
    {
        foreach (['audit_logs','tests','equipment','standards','samples','boreholes','projects','cache_locks','cache','sessions','users'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
