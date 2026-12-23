<?php

namespace App\Models;

use CodeIgniter\Model;

class AuthModel extends Model
{
    public const SESSION_KEY = 'user_id';

    protected $table            = 'user';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['avatar', 'last_login'];

    /** Login memakai username atau email. */
    public function login(string $username, string $password): bool
    {
        $user = $this->groupStart()->where('email', $username)->orWhere('username', $username)->groupEnd()->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return false;
        }

        session()->regenerate(true); // cegah session fixation
        session()->set(self::SESSION_KEY, $user['id']);
        $this->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

        return true;
    }

    public function currentUser(): ?array
    {
        $id = session(self::SESSION_KEY);

        return $id ? $this->find($id) : null;
    }

    public function logout(): void
    {
        session()->remove(self::SESSION_KEY);
        session()->regenerate(true);
    }
}
