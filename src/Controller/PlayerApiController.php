<?php

namespace App\Controller;

use App\Entity\Player;
use App\Repository\PlayerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/players', name: 'api_players_')]
class PlayerApiController extends AbstractController
{
    private const API_KEY = '99c0f805-3f9c-4790-a53e-6a039af714d5';

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Request $request, PlayerRepository $repository): JsonResponse
    {
        $limit = max(1, min(1000, (int) $request->query->get('limit', 50)));
        $offset = max(0, (int) $request->query->get('offset', 0));
        $search = $request->query->get('search', '');

        $players = $repository->findWithPagination($limit, $offset, $search);
        $total = $repository->countAll($search);

        $data = array_map(function (Player $player) {
            return $this->serializePlayer($player);
        }, $players);

        return $this->json([
            'success' => true,
            'data' => $data,
            'pagination' => [
                'total' => $total,
                'limit' => $limit,
                'offset' => $offset,
                'count' => count($data)
            ]
        ]);
    }

    #[Route('', name: 'create_update', methods: ['POST'])]
    public function createOrUpdate(
        Request $request,
        EntityManagerInterface $em,
        PlayerRepository $repository
    ): JsonResponse {
        if (!$this->checkAuth($request)) {
            return $this->json([
                'success' => false,
                'error' => 'Token d\'authentification invalide',
                'code' => 401
            ], Response::HTTP_UNAUTHORIZED);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data || !isset($data['pseudo']) || !isset($data['uuid'])) {
            return $this->json([
                'success' => false,
                'error' => 'Données manquantes (pseudo et uuid requis)',
                'code' => 400
            ], Response::HTTP_BAD_REQUEST);
        }

        $player = $repository->findOneBy(['uuid' => $data['uuid']]);
        $isNew = false;

        if (!$player) {
            $player = new Player();
            $player->setCreatedAt(new \DateTime());
            $isNew = true;
        }

        $player->setPseudo($data['pseudo'])
            ->setUuid($data['uuid'])
            ->setClasse($data['classe'] ?? 'Inconnu')
            ->setClasseLevel($data['classe_level'] ?? 0)
            ->setClasseExp($data['classe_exp'] ?? 0)
            ->setSkillsData($data['skills'] ?? [])
            ->setLastConnection(
                isset($data['last_connection']) 
                    ? new \DateTime($data['last_connection']) 
                    : new \DateTime()
            )
            ->setUpdatedAt(new \DateTime());

        $em->persist($player);
        $em->flush();

        return $this->json([
            'success' => true,
            'message' => $isNew ? 'Joueur créé avec succès' : 'Joueur mis à jour avec succès',
            'player_id' => $player->getId(),
            'data' => $this->serializePlayer($player)
        ], $isNew ? Response::HTTP_CREATED : Response::HTTP_OK);
    }

    #[Route('/test', name: 'test', methods: ['GET'])]
    public function test(): JsonResponse
    {
        return $this->json([
            'success' => true,
            'message' => 'API fonctionnelle',
            'timestamp' => (new \DateTime())->format('Y-m-d H:i:s')
        ]);
    }

    private function checkAuth(Request $request): bool
    {
        $authHeader = $request->headers->get('Authorization', '');
        
        if (!str_starts_with($authHeader, 'Bearer ')) {
            return false;
        }

        $token = substr($authHeader, 7);
        return $token === self::API_KEY;
    }

    private function serializePlayer(Player $player): array
    {
        return [
            'id' => $player->getId(),
            'pseudo' => $player->getPseudo(),
            'uuid' => $player->getUuid(),
            'classe' => $player->getClasse(),
            'classe_level' => $player->getClasseLevel(),
            'classe_exp' => $player->getClasseExp(),
            'skills' => $player->getSkillsData(),
            'last_connection' => $player->getLastConnection()?->format('Y-m-d H:i:s'),
            'created_at' => $player->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updated_at' => $player->getUpdatedAt()?->format('Y-m-d H:i:s')
        ];
    }
}