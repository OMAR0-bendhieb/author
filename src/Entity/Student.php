<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Student
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(mappedBy: 'student', targetEntity: Book::class, cascade: ['persist', 'remove'])]
    private ?Book $book = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBook(): ?Book
    {
        return $this->book;
    }

    public function setBook(?Book $book): static
    {
        // set the owning side of the relation if necessary
        if ($book !== null && $book->getStudent() !== $this) {
            $book->setStudent($this);
        }

        $this->book = $book;

        return $this;
    }
}
