<?php
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

Artisan::command('lab:user {email} {--role=admin}', function (): int {
    $data = [
        'email' => $this->argument('email'),
        'name' => $this->ask('Name'),
        'password' => $this->secret('Password (minimum 14 characters)'),
        'role' => $this->option('role'),
    ];
    $validator = Validator::make($data, [
        'email' => 'required|email|max:254|unique:users',
        'name' => 'required|string|max:120',
        'password' => 'required|string|min:14|max:128',
        'role' => ['required', Rule::in(['admin', 'technician', 'engineer', 'viewer'])],
    ]);
    if ($validator->fails()) {
        $this->error($validator->errors()->first());
        return 1;
    }

    User::create($validator->validated());
    $this->info('Account created.');
    return 0;
});
