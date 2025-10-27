<?php

namespace App\Domain\Booking\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Domain\Booking\Repository\BookingRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Domain\User\Entity\User;
use App\Domain\Experience\Entity\Experience;
use Symfony\Component\Validator\Constraints as Assert;
use App\Infrastructure\DataPersister\State\BookingCreatorProcessor;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Domain\Booking\Validator as BookingAssert;

#[BookingAssert\BookingNumberOfPeople]
#[ORM\Entity(repositoryClass: BookingRepository::class)]
#[ApiResource(
    routePrefix: '/v1',
    operations: [
        new GetCollection(),                    
        new Get(), 
        new Post(processor: BookingCreatorProcessor::class), 
        new Put(security: "is_granted('EDIT', object)"),
        new Delete(security: "is_granted('EDIT', object)") 
    ]
)]
class Booking
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ApiProperty(readable: true)]
    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'bookings')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user;

    #[ORM\ManyToOne(inversedBy: 'bookings')]
    #[Assert\NotNull(message: 'Experience is required')]
    private ?Experience $experience = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Date is required')]
    #[Assert\Type(\DateTime::class)]
    private ?\DateTime $date = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Number of people is required')]
    #[Assert\Positive(message: 'Number of people must be positive')]
    private ?int $numPeople = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Created at is required')]
    #[Assert\Type(\DateTime::class)]
    private ?\DateTime $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getExperience(): ?Experience
    {
        return $this->experience;
    }

    public function setExperience(?Experience $experience): static
    {
        $this->experience = $experience;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getNumPeople(): ?int
    {
        return $this->numPeople;
    }

    public function setNumPeople(int $numPeople): static
    {
        $this->numPeople = $numPeople;

        return $this;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTime $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
