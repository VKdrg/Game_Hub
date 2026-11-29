<?php

namespace App\Controller;

use App\Entity\Party;
use App\Entity\User;
use App\Service\ResaService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ResaController extends AbstractController
{
    #[Route('/party/{id}/booking', name: 'app_resa', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function index(Request $request, Party $party, ResaService $resaService): Response
    {
        // verif token
        if (!$this->isCsrfTokenValid(
            'resa_' . $party->getId(),
            $request->request->get('_token')
        )) {
            $this->addFlash('error', 'Invalid token.');
            return $this->redirectToRoute('detail_party', ['id' => $party->getId()]);
        }

        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('Access denied. Please log in to book a party.');
        }

        try {
            $resaService->reserveParty($user, $party);
            $this->addFlash('success', 'Reservation confirmed.');
        } catch (\RuntimeException $e) {
            $this->addFlash('error', 'Error: ' . $e->getMessage());
        }

        return $this->redirectToRoute('detail_party', ['id' => $party->getId()]);
    }
}
