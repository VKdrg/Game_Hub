<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use SymfonyCasts\Bundle\VerifyEmail\VerifyEmailHelperInterface;

final class RegisterService
{
    public function __construct(
        private UserRepository $userRepository,
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher,
        private EmailService $emailservice,
        private VerifyEmailHelperInterface $verifyEmailHelper
    ) {}

    public function RegisterUser(
        string $firstName, string $lastName, string $email, string $password
    ): bool 
    {
        // si user existe deja
        if ($this->userRepository->findOneBy(['email' => $email])) {
            return false;
        }

        $user = new User;
        $user->setFirstName($firstName);
        $user->setLastName($lastName);
        $user->setEmail($email);
        $hashedPassword = $this->passwordHasher->hashPassword(
            $user,
            $password
        );
        $user->setPassword($hashedPassword);
        $user->setRole(['ROLE_USER']);
        $user->setIsConfirmed(false);

        $this->em->persist($user);
        $this->em->flush();

        $urlConfirmation = $this->generateConfirationLink($user);
        $this->emailservice->sendCofirmationEmail($user->getEmail(), $urlConfirmation);

        return true;
    }

    private function generateConfirationLink(User $user) : string
    {
        $signatureComponents = $this->verifyEmailHelper->generateSignature(
            'email_verify',
            (string) $user->getId(),
            $user->getEmail(),
            ['id' => $user->getId()]
        );

        return $signatureComponents->getSignedUrl();
    }
}//                          ↑
// check this if time allows |