<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class SuperadminAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('is_super_admin')) {
            return redirect()->to('/superadmin/login')->with('error', 'Superadmin access required.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        
    }
}
public $aliases = [
    'superadminAuth' => \App\Filters\SuperadminAuth::class,
];

public $globals = [
    'before' => [
        'superadminAuth' => ['superadmin/*'],
    ],
];