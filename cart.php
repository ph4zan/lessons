<?php

interface ProductInterface {
    public function getPrice();

    public function getName();
}

class PhysicalProduct implements ProductInterface {
    private $name;
    private $price;
    private $weight;

    public function __construct($name, $price, $weight) {
        $this->name = $name;
        $this->price = $price;
        $this->weight = $weight;
    }

    public function getPrice() {
        return $this->price;
    }
        
    public function getName() {
        return $this->name;
    }

    public function getWeight() {
        return $this->weight;
    }
}

class DigitalProduct implements ProductInterface {
    private $name;
    private $price;
    private $link;

    public function __construct($name, $price, $link) {
        $this->name = $name;
        $this->price = $price;
        $this->link = $link;
    }

    public function getPrice() {
        return $this->price;
    }
        
    public function getName() {
        return $this->name;
    }

    public function getLink() {
        return $this->link;
    }
}

class Cart {
    private array $products = [];

    public function addProduct(ProductInterface $product) {
        $this->products[] = $product;
    }

    public function removeProduct(string $productName) {
        foreach($this->products as $key => $value) {
            if(strtolower($productName) == strtolower($value->getName())) {
                unset($this->products[$key]);
            }
        }
        $this->products = array_values($this->products);
    }

    public function getTotalPrice(): float {
        $sum = 0;
        foreach($this->products as $product) {
            $sum += $product->getPrice();
        }

        return $sum;
    }

    public function getCheckoutInfo(): array {
        $info = [];
        $info['total']=$this->getTotalPrice();
        foreach($this->products as $product) {
            $info['list'][] = $product->getName();
        }
        return $info;
    }
}

$laptop = new PhysicalProduct('Laptop', 15000, 2);
$tv = new PhysicalProduct('TV', 10000, 10.5);
$game = new DigitalProduct("Minecraft", 300, "https://download-link.com");

$cart = new Cart;

$cart->addProduct($laptop);
$cart->addProduct($tv);
$cart->addProduct($game);

echo $cart->getTotalPrice() . "\n";

$cart->removeProduct('laptop');
print_r($cart->getCheckoutInfo());