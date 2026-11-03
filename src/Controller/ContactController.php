<?php

namespace App\Controller;

use App\Repository\ContactRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(ContactRepository $contactRepository): Response
    {
        $contacts = $contactRepository->findBy([], ['lastname' => 'ASC', 'firstname' => 'ASC']);

        return $this->render('contact/index.html.twig',
            ['contacts' => $contacts,
            ]);
    }

    #[Route('/contact/{contactId}', name: 'app_contact_show')]
    public function show(int $contactId, ContactRepository $contactRepository): Response
    {
        $contact = $contactRepository->find($contactId);
        if (!$contact) {
            throw new NotFoundHttpException("L'identifiant du contact n'existe pas");
        }
        return $this->render('contact/show.html.twig',
            ['contactId' => $contactId,
            ]);
    }
}
