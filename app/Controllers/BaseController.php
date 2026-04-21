<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['url', 'form', 'text'];
    protected $session;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->session = \Config\Services::session();
    }

    protected function isLoggedIn()
    {
        return $this->session->has('user_id');
    }

    protected function getUserData()
    {
        return [
            'user_id' => $this->session->get('user_id'),
            'nama' => $this->session->get('nama'),
            'email' => $this->session->get('email'),
            'role' => $this->session->get('role'),
        ];
    }

    protected function hasRole($roles)
    {
        $userRole = $this->session->get('role');
        if (is_array($roles)) {
            return in_array($userRole, $roles);
        }
        return $userRole === $roles;
    }
}
