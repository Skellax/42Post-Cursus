<?php

namespace App\Entity;

use App\Repository\AdressEx09Repository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdressEx09Repository::class)]
class AdressEx09
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $city = null;

    #[ORM\Column(length: 255)]
    private ?string $street = null;

    #[ORM\Column(length: 20)]
    private ?string $postalCode = null;

    #[ORM\Column(length: 255)]
    private ?string $country = null;

    #[ORM\ManyToOne(targetEntity: PersonsEx09::class, inversedBy: 'addresses')]
    #[ORM\JoinColumn(name: 'person_id', referencedColumnName: 'id')]
    private ?PersonsEx09 $person = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(string $street): static
    {
        $this->street = $street;

        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(string $postalCode): static
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function getPerson(): ?PersonsEx09
    {
        return $this->person;
    }

    public function setPerson(?PersonsEx09 $person): static
    {
        $this->person = $person;

        return $this;
    }
}
