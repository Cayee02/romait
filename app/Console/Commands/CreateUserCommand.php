<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

#[Signature('user:create {--name= : Nombre del usuario} {--email= : Correo electrónico} {--password= : Contraseña (mínimo 8 caracteres)} {--role=viewer : Rol: admin, it_manager o viewer}')]
#[Description('Crea el primer usuario interno o un usuario nuevo desde consola')]
class CreateUserCommand extends Command
{
    public function handle(): int
    {
        $data = [
            'name' => $this->option('name'),
            'email' => $this->option('email'),
            'password' => $this->option('password'),
            'role' => $this->option('role'),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'it_manager', 'viewer'])],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => true,
        ]);

        $this->info('Usuario creado: '.$data['email'].' ('.$data['role'].')');

        return self::SUCCESS;
    }
}
