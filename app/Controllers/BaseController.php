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
    protected $helpers = ['form', 'url', 'app'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    protected function page(string $view, array $data = []): string
    {
        $data['contentView'] = $view;
        $data['currentUser'] = [
            'id' => (int) session()->get('id_pengguna'),
            'name' => (string) session()->get('nama_pengguna'),
            'username' => (string) session()->get('username'),
            'role' => (string) session()->get('role'),
        ];
        $data['title'] = $data['title'] ?? 'WEB KASIR MR.DIY';
        return view('layouts/app', $data);
    }

    protected function isAdmin(): bool
    {
        return session()->get('role') === 'admin';
    }
}
