<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController
{
    public function __construct(
        private readonly KernelInterface $kernel,
    ) {
    }

    #[Route('/', name: 'app_home')]
    public function __invoke(): Response
    {
        $html = file_get_contents($this->kernel->getProjectDir().'/resources/pages/index.html');

        return new Response($html, Response::HTTP_OK, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }
}
