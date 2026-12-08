<?php

namespace App\Controller;

use App\Entity\Party;
use App\Repository\PartyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PartyController extends AbstractController
{
//_________     DISPLAY PARTIES     ___
    #[Route('/party', name: 'app_party')]
    public function index(PartyRepository $partyRepository): Response
    {
        $party = $partyRepository->findAll();

        return $this->render('party/index.html.twig', [
            'Party' => $party,
        ]);
    }

//_________     DISPLAY PARTY       ___
    #[Route('/party/{id}', name: 'detail_party', requirements:['id' => '\d+'])]
    public function displayParty(int $id, PartyRepository $partyRepository) : Response {
        // chercher dans la DB
        $party = $partyRepository->find($id);

        // vérifier que ça existe
        if (!$party) {
            throw $this->createNotFoundException('Party not found.');
        }

        // envoyer à Twig
        return $this->render('party/displayParty.html.twig', [
            'party' => $party,
        ]);
    }

//_________     SEARCH PARTY       ___
    #[Route('/party/search', name: 'search_party', methods:['GET'])]
    public function searchParty(Request $request, PartyRepository $partyRepository) : Response 
    {
        // chercher dans la DB
        $nameParty = $request->query->get('name_party');

        // verifier que la party existe
        if ($nameParty) {
            $foundParties = $partyRepository->searchParty($nameParty);
        }

        // envoyer a twig
        return $this->render('party/searchParty.html.twig', [
            'Party' => $nameParty,
            'name_party' => $nameParty
        ]);
    }

//_________     EDIT PARTY      ___
    #[Route('/party/{id}/edit', name: 'edit_party', requirements: ['id' => '\d+'] , methods: ['GET', 'POST'])]
    public function editParty(int $id, Request $request, EntityManagerInterface $em, PartyRepository $partyRepository) : Response 
    {
        // chercher dans la DB
        $party = $partyRepository->find($id);

        // checker que ça existe
        if (!$party) {
            $this->createNotFoundException('Party not found.');
        }

        // verif form & token
        $form = $this->createForm(Party::class, $party);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) 
        {
            $em->flush();
            $this->redirectToRoute('display_party');
        }

        // envoyer à twig
        return $this->render('party/editParty.html.twig', [
            'form' => $form->createView(),
            'Party' => $party
        ]);
    }

//_________     CREATE PARTY    ___
    #[Route('/party/create', name: 'create_party', methods: ['POST'])]
    public function FunctionName(Request $request, EntityManagerInterface $em, PartyRepository $partyRepository) : Response 
    {
        $party = new Party();

        // verif form & token
        $form = $this->createForm(Party::class, $party);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($party);
            $em->flush();
            $this->addFlash('success', 'Party created successfully !');
            return $this->redirectToRoute('app_party');
        }
        elseif ($form->isSubmitted()) {
            $this->addFlash('error', 'Invalid Token.');
        }

        // render twig
        return $this->render('party/createParty.html.twig', [
            'form' => $form->createView(),
            'Party' => $party
        ]);
    }

//_________     DELETE PARTY    ___
    #[Route('/party/delete', name: 'delete_party', requirements:['id' => '\d+'], methods:['POST'])]
    public function deleteParty(int $id, Request $request, EntityManagerInterface $em, PartyRepository $partyRepository) : Response 
    {
        // chercher dans la DB
        $party = $partyRepository->find($id);

        // verifier form & token
        $form = $this->createForm(Party::class, $party);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Party deleted successfully.');
            return $this->redirectToRoute('app_party');
        }
        elseif ($form->isSubmitted()) {
            $this->addFlash('error', 'Invalid Token.');
            return $this->redirectToRoute('app_game');
        }

        // verifier que ça existe
        if (!$party) {
            $this->addFlash('error', 'Party not found.');
            return $this->redirectToRoute('app_game');
        }

        // render twig
        return $this->render('party/deleteParty.html.twig', [
            'form' => $form->createView(),
            'Party' => $party
        ]);
    }
}