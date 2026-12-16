<?php

namespace App\Entity;

use App\Enum\Difficulte;
use App\Enum\Langage;
use App\Enum\Niveau;
use App\Repository\CoursRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: CoursRepository::class)]
class Cours
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'string', enumType: Niveau::class)]
    private ?Niveau $niveau = null;

    #[ORM\Column(type: 'string', enumType: Difficulte::class)]
    private ?Difficulte $difficulte = null;

    #[ORM\Column(type: 'string', enumType: Langage::class)]
    private ?Langage $langage = null;

    #[ORM\Column]
    private ?int $duree = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $question = null;

    /** @var list<array{texte: string, valide: bool}> */
    #[ORM\Column(type: Types::JSON)]
    private array $reponses = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNiveau(): ?Niveau
    {
        return $this->niveau;
    }

    public function setNiveau(Niveau $niveau): static
    {
        $this->niveau = $niveau;

        return $this;
    }

    public function getDifficulte(): ?Difficulte
    {
        return $this->difficulte;
    }

    public function setDifficulte(Difficulte $difficulte): static
    {
        $this->difficulte = $difficulte;

        return $this;
    }

    public function getLangage(): ?Langage
    {
        return $this->langage;
    }

    public function setLangage(Langage $langage): static
    {
        $this->langage = $langage;

        return $this;
    }

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(int $duree): static
    {
        $this->duree = $duree;

        return $this;
    }

    public function getQuestion(): ?string
    {
        return $this->question;
    }

    public function setQuestion(string $question): static
    {
        $this->question = $question;

        return $this;
    }

    /** @return list<array{texte: string, valide: bool}> */
    public function getReponses(): array
    {
        return $this->reponses;
    }

    /** @param array<array{texte: string, valide: bool}> $reponses */
    public function setReponses(array $reponses): static
    {
        $this->reponses = array_values($reponses);

        return $this;
    }

    #[Assert\Callback]
    public function validateReponses(ExecutionContextInterface $context): void
    {
        if ([] === $this->reponses) {
            return;
        }

        if (1 !== count(array_filter($this->reponses, static fn (array $reponse): bool => $reponse['valide']))) {
            $context->buildViolation('Cochez une seule réponse valide.')
                ->atPath('reponses')
                ->addViolation();
        }
    }
}
