<?php
namespace App\Controller;

use App\Entity\Track;
use App\Service\TrackService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/tracks')]
final class TrackController extends AbstractController
{
    public function __construct(private TrackService $trackService) {}

    #[Route('', name: 'track_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): JsonResponse
    {
        $tracks = $em->getRepository(Track::class)->findAll();
        return $this->json($tracks);
    }

    #[Route('', name: 'track_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $result = $this->trackService->create($data);

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], 400);
        }

        return $this->json($result['track'], 201);
    }

    #[Route('/{id}', name: 'track_update', methods: ['PUT'])]
    public function update(int $id, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $track = $em->getRepository(Track::class)->find($id);
        if (!$track) {
            return $this->json(['error' => 'Track not found'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $result = $this->trackService->update($track, $data);

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], 400);
        }

        return $this->json($result['track']);
    }
}

