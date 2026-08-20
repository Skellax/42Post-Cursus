<?php

namespace App\Entity;

use App\Repository\PersonsEx09Repository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

enum MartialStatus: string
{
    case Single = 'Single';
    case Married = 'Married';
    case Divorced = 'Divorced';
    case Widowed = 'Widowed';
}

#[ORM\Entity(repositoryClass: PersonsEx09Repository::class)]
class PersonsEx09
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $username = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private ?bool $enable = null;

    #[ORM\Column]
    private ?\DateTime $birthdate = null;

    #[ORM\Column(length: 255, enumType: MartialStatus::class)]
    private ?string $martialStatus = null;

    #[ORM\OneToOne(mappedBy: 'idPerson', cascade: ['persist', 'remove'])]
    private ?BankAccountEx09 $bankAccountEx09 = null;

    /**
     * @var Collection<int, AdressEx09>
     */
    #[ORM\OneToMany(targetEntity: AdressEx09::class, mappedBy: 'person')]
    private Collection $addresses;

    public function __construct()
    {
        $this->addresses = new ArrayCollection();
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function isEnable(): ?bool
    {
        return $this->enable;
    }

    public function setEnable(bool $enable): static
    {
        $this->enable = $enable;

        return $this;
    }

    public function getBirthdate(): ?\DateTime
    {
        return $this->birthdate;
    }

    public function setBirthdate(\DateTime $birthdate): static
    {
        $this->birthdate = $birthdate;

        return $this;
    }

    public function getMartialStatus(): ?string
    {
        return $this->martialStatus;
    }

    public function setMartialStatus(string $martialStatus): static
    {
        $this->martialStatus = $martialStatus;

        return $this;
    }

    public function getBankAccountEx09(): ?BankAccountEx09
    {
        return $this->bankAccountEx09;
    }

    public function setBankAccountEx09(?BankAccountEx09 $bankAccountEx09): static
    {
        // unset the owning side of the relation if necessary
        if ($bankAccountEx09 === null && $this->bankAccountEx09 !== null) {
            $this->bankAccountEx09->setIdPerson(null);
        }

        // set the owning side of the relation if necessary
        if ($bankAccountEx09 !== null && $bankAccountEx09->getIdPerson() !== $this) {
            $bankAccountEx09->setIdPerson($this);
        }

        $this->bankAccountEx09 = $bankAccountEx09;

        return $this;
    }

    /**
     * @return Collection<int, AdressEx09>
     */
    public function getAddresses(): Collection
    {
        return $this->addresses;
    }

    public function addAddress(AdressEx09 $address): static
    {
        if (!$this->addresses->contains($address)) {
            $this->addresses->add($address);
            $address->setPerson($this);
        }

        return $this;
    }

    public function removeAddress(AdressEx09 $address): static
    {
        if ($this->addresses->removeElement($address)) {
            // set the owning side to null (unless already changed)
            if ($address->getPerson() === $this) {
                $address->setPerson(null);
            }
        }

        return $this;
    }
}
