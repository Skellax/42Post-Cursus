<?php

namespace App\Entity;

use App\Enum\Hours;
use App\Enum\Position;
use App\Repository\EmployeeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmployeeRepository::class)]
class Employee
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $firstname = null;

    #[ORM\Column(length: 255)]
    private ?string $lastname = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private ?\DateTime $birthdate = null;

    #[ORM\Column]
    private ?bool $active = null;

    #[ORM\Column]
    private ?\DateTime $employed_since = null;

    #[ORM\Column]
    private ?\DateTime $employed_until = null;

    #[ORM\Column(enumType: Hours::class)]
    private ?Hours $Hours = null;

    #[ORM\Column]
    private ?int $salary = null;

    #[ORM\Column(enumType: Position::class)]
    private ?Position $position = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'managerId')]
    private ?self $employee = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'employee')]
    private Collection $managerId;

    public function __construct()
    {
        $this->managerId = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): static
    {
        $this->lastname = $lastname;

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

    public function getBirthdate(): ?\DateTime
    {
        return $this->birthdate;
    }

    public function setBirthdate(\DateTime $birthdate): static
    {
        $this->birthdate = $birthdate;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->active;
    }

    public function setActive(bool $active): static
    {
        $this->active = $active;

        return $this;
    }

    public function getEmployedSince(): ?\DateTime
    {
        return $this->employed_since;
    }

    public function setEmployedSince(\DateTime $employed_since): static
    {
        $this->employed_since = $employed_since;

        return $this;
    }

    public function getEmployedUntil(): ?\DateTime
    {
        return $this->employed_until;
    }

    public function setEmployedUntil(\DateTime $employed_until): static
    {
        $this->employed_until = $employed_until;

        return $this;
    }

    public function getHours(): ?Hours
    {
        return $this->Hours;
    }

    public function setHours(Hours $Hours): static
    {
        $this->Hours = $Hours;

        return $this;
    }

    public function getSalary(): ?int
    {
        return $this->salary;
    }

    public function setSalary(int $salary): static
    {
        $this->salary = $salary;

        return $this;
    }

    public function getPosition(): ?Position
    {
        return $this->position;
    }

    public function setPosition(Position $position): static
    {
        $this->position = $position;

        return $this;
    }

    public function getEmployee(): ?self
    {
        return $this->employee;
    }

    public function setEmployee(?self $employee): static
    {
        $this->employee = $employee;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getManagerId(): Collection
    {
        return $this->managerId;
    }

    public function addManagerId(self $managerId): static
    {
        if (!$this->managerId->contains($managerId)) {
            $this->managerId->add($managerId);
            $managerId->setEmployee($this);
        }

        return $this;
    }

    public function removeManagerId(self $managerId): static
    {
        if ($this->managerId->removeElement($managerId)) {
            // set the owning side to null (unless already changed)
            if ($managerId->getEmployee() === $this) {
                $managerId->setEmployee(null);
            }
        }

        return $this;
    }
}
