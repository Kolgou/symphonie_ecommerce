<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Security\EmailVerifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    public function __construct(private readonly EmailVerifier $emailVerifier)
    {
    }

    #[Route('/register', name: 'app_register', methods: ['GET', 'POST'])]
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword($passwordHasher->hashPassword($user, (string) $form->get('plainPassword')->getData()));
            $user->setRoles(['ROLE_CLIENT']);

            $entityManager->persist($user);
            $entityManager->flush();

            $email = (new TemplatedEmail())
                ->from('stubborn@blabla.com')
                ->to((string) $user->getEmail())
                ->subject('Confirmez votre inscription')
                ->htmlTemplate('registration/confirmation_email.html.twig')
                ->context(['user' => $user]);

            $this->emailVerifier->sendEmailConfirmation('app_verify_email', $user, $email);

            return $this->render('registration/check_email.html.twig');
        }

        return $this->render('registration/register.html.twig', ['registrationForm' => $form->createView()]);
    }

    #[Route('/verify/email', name: 'app_verify_email', methods: ['GET'])]
    public function verifyUserEmail(Request $request, EntityManagerInterface $entityManager): Response
    {
        $id = $request->query->get('id');
        if (!$id) {
            return $this->redirectToRoute('app_home');
        }

        $user = $entityManager->getRepository(User::class)->find($id);
        if (!$user instanceof User) {
            return $this->redirectToRoute('app_home');
        }

        try {
            $this->emailVerifier->handleEmailConfirmation($request, $user);
        } catch (\Throwable) {
            return $this->redirectToRoute('app_home');
        }

        $this->loginUser($user);

        return $this->redirectToRoute('app_home');
    }
}