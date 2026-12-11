<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\InscriptionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class InscriptionController extends AbstractController
{
    #[Route('/inscription', name: 'app_inscription')]
    public function index(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        $utilisateur = new Utilisateur();
        $form = $this->createForm(InscriptionType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            $utilisateur->setMotDePasse($passwordHasher->hashPassword($utilisateur, $plainPassword));

            $utilisateur->setRole('ROLE_USER');
            $utilisateur->setDateInscription(new \DateTime());

            $em->persist($utilisateur);
            $em->flush();

            $this->addFlash('success', 'Vous êtes inscrit !');
            return $this->redirectToRoute('app_login');
        }
        elseif ($form->isSubmitted()) 
        {
            $this->addFlash('error', 'NOK !');
        }

        return $this->render('inscription/index.html.twig', [
            'controller_name' => 'InscriptionController',
            'form' => $form,
        ]);
    }
}
