<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

//#[ORM\Entity]
//#[ORM\Table(name: "product")]
class Product
{
    //#[ORM\Id]
    //#[ORM\Column(type: "integer")]
    //#[ORM\GeneratedValue]
    private $id;

    //#[ORM\Column(type: "string")]
    private $name;

    //#[ORM\Column(type: "float")]
    private $price;

    //#[ORM\Column(type: "text")]
    private $description;

    //#[ORM\Column(type: "string")]
    private $image;

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getPrice() { return $this->price; }
    public function getDescription() { return $this->description; }
    public function getImage() { return $this->image; }
}