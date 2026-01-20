<?php
namespace App\Service;

use App\Entity\Track;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class TrackService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator
    ) {}

    public function create(array $data): array
    {
        $track = new Track();
        $track->setTitle($data['title'] ?? '');
        $track->setArtist($data['artist'] ?? '');
        $track->setDuration($data['duration'] ?? 0);
        $track->setIsrc($data['isrc'] ?? null);

        $errors = $this->validator->validate($track);
        if (count($errors) > 0) {
            return ['errors' => $this->formatErrors($errors)];
        }

        $this->em->persist($track);
        $this->em->flush();

        return ['track' => $track];
    }

    public function update(Track $track, array $data): array
    {
        $track->setTitle($data['title'] ?? $track->getTitle());
        $track->setArtist($data['artist'] ?? $track->getArtist());
        $track->setDuration($data['duration'] ?? $track->getDuration());
        $track->setIsrc($data['isrc'] ?? $track->getIsrc());

        $errors = $this->validator->validate($track);
        if (count($errors) > 0) {
            return ['errors' => $this->formatErrors($errors)];
        }

        $this->em->flush();

        return ['track' => $track];
    }

    private function formatErrors($errors): array
    {
        $messages = [];
        foreach ($errors as $error) {
            $messages[$error->getPropertyPath()] = $error->getMessage();
        }
        return $messages;
    }
}