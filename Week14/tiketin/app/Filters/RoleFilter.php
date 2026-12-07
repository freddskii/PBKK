<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * RBAC filter. Usage: 'role' (any logged-in user) or 'role:admin,organizer'.
 * Guests are redirected to /login, logged-in users with the wrong role get 403.
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (! $session->get('user_id')) {
            $session->set('redirect_to', current_url());

            return redirect()->to('/login')->with('error', 'Please log in first.');
        }
        if ($arguments && ! in_array($session->get('role'), $arguments, true)) {
            return service('response')->setStatusCode(403)
                ->setBody('<h1>403 Forbidden</h1><p>You do not have access to this page. <a href="' . base_url() . '">Home</a></p>');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
