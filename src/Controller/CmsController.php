<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

final class CmsController extends AbstractController
{
    public function contact(string $bodyId): Response
    {
        return $this->render('cms/contact.html.twig', [
            'bodyId' => $bodyId,
        ]);
    }

    public function aPropos(string $bodyId): Response
    {
        return $this->render('cms/apropos.html.twig', [
            'bodyId' => $bodyId,
        ]);
    }
}
