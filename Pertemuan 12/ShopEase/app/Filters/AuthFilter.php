<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($arguments && ! in_array(session()->get('role'), $arguments, true)) {
            $role = session()->get('role');
            $target = match ($role) {
                'admin'    => '/admin/dashboard',
                'operator' => '/operator/dashboard',
                default    => '/customer/dashboard',
            };
            return redirect()->to($target)->with('error', 'Akses ditolak! Anda tidak memiliki izin untuk halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
