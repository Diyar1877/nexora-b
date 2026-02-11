<?php

namespace App\Controller\Api;

use App\Entity\ContactRequest;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api', name: 'api_')]
class ContactController extends AbstractController
{
    #[Route('/contact', name: 'contact', methods: ['POST'])]
    public function contact(
        Request $request, 
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator
    ): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (!$data) {
                return $this->json(['error' => 'Invalid JSON'], 400);
            }

            $contactRequest = new ContactRequest();
            $contactRequest->setName($data['name'] ?? '');
            $contactRequest->setEmail($data['email'] ?? '');
            $contactRequest->setPhoneNumber($data['phoneNumber'] ?? null);
            $contactRequest->setSubject($data['subject'] ?? '');
            $contactRequest->setMessage($data['message'] ?? '');
            $contactRequest->setStatus('new');
            $contactRequest->setCreatedAt(new \DateTimeImmutable());

            $errors = $validator->validate($contactRequest);

            if (count($errors) > 0) {
                $errorMessages = [];
                foreach ($errors as $error) {
                    $errorMessages[] = $error->getMessage();
                }
                return $this->json(['errors' => $errorMessages], 400);
            }

            $entityManager->persist($contactRequest);
            $entityManager->flush();

            return $this->json(['message' => 'Anfrage erfolgreich gesendet!'], 201);
        } catch (\Throwable $e) {
            return $this->json([
                'error' => 'Internal Server Error',
                'details' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
}
