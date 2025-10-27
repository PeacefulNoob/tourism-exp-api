<?php

namespace App\Domain\Experience\Entity;

use App\Domain\Booking\Entity\Booking;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Domain\User\Entity\User;
use App\Domain\Experience\Repository\ExperienceRepository;
use Symfony\Component\Validator\Constraints as Assert;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Doctrine\Orm\Filter\RangeFilter;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Infrastructure\DataPersister\State\ExperienceHostProcessor;

#[ORM\Entity(repositoryClass: ExperienceRepository::class)]

#[ApiResource(
    routePrefix: '/v1',
    // security: "is_granted('EDIT', object)",
    operations: [
        new GetCollection(),                    
        new Get(), 
        new Post(processor: ExperienceHostProcessor::class), 
        new Put(security: "is_granted('EDIT', object)"),
        new Delete(security: "is_granted('EDIT', object)") 
    ]
)]

#[ApiFilter(SearchFilter::class, properties: ['title' => 'partial', 'type' => 'exact'])]
#[ApiFilter(RangeFilter::class, properties: ['price', 'duration'])]
#[ApiFilter(OrderFilter::class, properties: ['price', 'duration', 'title'])]

class Experience
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['experience:read', 'experience:write'])]
    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column]
    private ?float $price = null;

    #[ORM\Column]
    private ?int $duration = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    #[ApiProperty(readable: true)]
    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'experiences')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $host;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(
        max: 255,
        maxMessage: 'Location cannot be longer than {{ limit }} characters.'
    )]
    private ?string $location = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Positive(
        message: 'Max participants must be a positive number.'
    )]
    #[Assert\LessThanOrEqual(
        value: 100,
        message: 'Max participants cannot exceed {{ compared_value }}.'
    )]
    private ?int $maxParticipants = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Type(
        type: 'bool',
        message: 'Published must be true or false.'
    )]
    private ?bool $published = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Range(
        notInRangeMessage: 'Rating must be between {{ min }} and {{ max }}.',
        min: 0,
        max: 5
    )]
    private ?float $rating = null;

    #[ORM\Column(type: 'json', nullable: true)]
    #[Assert\Type(
        type: 'array',
        message: 'Tags must be an array of strings.'
    )]
    private ?array $tags = null;

    /**
     * @var Collection<int, Booking>
     */
    #[ORM\OneToMany(targetEntity: Booking::class, mappedBy: 'experience')]
    private Collection $bookings;

    public function __construct()
    {
        $this->bookings = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getDuration(): ?int
    {
        return $this->duration;
    }

    public function setDuration(int $duration): static
    {
        $this->duration = $duration;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getHost(): ?User
    {
        return $this->host;
    }

    public function setHost(?User $host): static
    {
        $this->host = $host;

        return $this;
    }

    /**
     * @return Collection<int, Booking>
     */
    public function getBookings(): Collection
    {
        return $this->bookings;
    }

    public function addBooking(Booking $booking): static
    {
        if (!$this->bookings->contains($booking)) {
            $this->bookings->add($booking);
            $booking->setExperience($this);
        }

        return $this;
    }

    public function removeBooking(Booking $booking): static
    {
        if ($this->bookings->removeElement($booking)) {
            if ($booking->getExperience() === $this) {
                $booking->setExperience(null);
            }
        }

        return $this;
    }
    

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(string $location): static
    {
        $this->location = $location;

        return $this;
    }

    public function getMaxParticipants(): ?int
    {
        return $this->maxParticipants;
    }

    public function setMaxParticipants(?int $maxParticipants): static
    {
        $this->maxParticipants = $maxParticipants;

        return $this;
    }

    public function isPublished(): ?bool
    {
        return $this->published;
    }

    public function setPublished(?bool $published): static
    {
        $this->published = $published;

        return $this;
    }

    public function getRating(): ?float
    {
        return $this->rating;
    }

    public function setRating(?float $rating): static
    {
        $this->rating = $rating;

        return $this;
    }

    public function getTags(): ?array
    {
        return $this->tags;
    }

    public function setTags(?array $tags): static
    {
        $this->tags = $tags;

        return $this;
    }
}
