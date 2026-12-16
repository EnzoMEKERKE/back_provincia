<?php

namespace App\Controller\Api;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Security\AccessTokenHandler;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class AuthController extends AbstractController
{
    #[Route('/inscription', name: 'api_register', methods: ['POST'])]
    public function register(Request $request, UserRepository $users, EntityManagerInterface $entityManager, UserPasswordHasherInterface $hasher): JsonResponse
    {
        $data = $this->body($request);
        if ($data === null) {
            return $this->json(['error' => 'Corps JSON invalide.'], 400);
        }

        foreach (['pseudo', 'nom', 'prenom', 'email', 'password'] as $field) {
            if (!isset($data[$field]) || !is_string($data[$field])) {
                return $this->json(['error' => sprintf('Champ %s manquant ou invalide.', $field)], 422);
            }
        }

        $email = strtolower(trim($data['email']));
        foreach (['pseudo', 'nom', 'prenom'] as $field) {
            $data[$field] = trim($data[$field]);
            if ($data[$field] === '' || mb_strlen($data[$field]) > 255) {
                return $this->json(['error' => sprintf('Champ %s invalide.', $field)], 422);
            }
        }
        if (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json(['error' => 'Adresse email invalide.'], 422);
        }
        if (strlen($data['password']) < 12) {
            return $this->json(['error' => 'Le mot de passe doit contenir au moins 12 caractères.'], 422);
        }
        if ($users->findOneBy(['email' => $email]) !== null) {
            return $this->json(['error' => 'Cette adresse email est déjà utilisée.'], 409);
        }

        $user = (new User())
            ->setPseudo($data['pseudo'])
            ->setNom($data['nom'])
            ->setPrenom($data['prenom'])
            ->setEmail($email)
            ->setNiveau(1);
        $user->setPassword($hasher->hashPassword($user, $data['password']));

        try {
            $entityManager->persist($user);
            $entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            return $this->json(['error' => 'Cette adresse email est déjà utilisée.'], 409);
        }

        return $this->json(['id' => $user->getId(), 'email' => $email], 201);
    }

    #[Route('/connexion', name: 'api_login', methods: ['POST'])]
    public function login(Request $request, UserRepository $users, UserPasswordHasherInterface $hasher, AccessTokenHandler $tokens): JsonResponse
    {
        $data = $this->body($request);
        if ($data === null || !is_string($data['email'] ?? null) || !is_string($data['password'] ?? null)) {
            return $this->json(['error' => 'Email ou mot de passe manquant.'], 400);
        }

        $user = $users->findOneBy(['email' => strtolower(trim($data['email']))]);
        if (!$user instanceof User || !$hasher->isPasswordValid($user, $data['password'])) {
            return $this->json(['error' => 'Identifiants invalides.'], 401);
        }

        return $this->json([
            'access_token' => $tokens->issue($user->getId()),
            'token_type' => 'Bearer',
            'expires_in' => AccessTokenHandler::LIFETIME,
        ]);
    }

    #[Route('/moi', name: 'api_me', methods: ['GET'])]
    public function me(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Non authentifié.'], 401);
        }

        return $this->json([
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'pseudo' => $user->getPseudo(),
            'nom' => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'niveau' => $user->getNiveau(),
        ]);
    }

    #[Route('/deconnexion', name: 'api_logout', methods: ['POST'])]
    public function logout(Request $request, AccessTokenHandler $tokens): JsonResponse
    {
        if (preg_match('/^Bearer (\S+)$/i', (string) $request->headers->get('Authorization'), $matches)) {
            $tokens->revoke($matches[1]);
        }

        return $this->json(null, 204);
    }

    private function body(Request $request): ?array
    {
        try {
            $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }

        return is_array($data) && array_is_list($data) === false ? $data : null;
    }
}
