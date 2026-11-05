<?php

class Product
{
    private string $name;
    private float $price;
    private float $tax = 0.14;

    public function __construct(string $name, float $price)
    {
        $this->name = $name;
        $this->price = $price;
    }

    public function getFinalPrice(): float
    {
        return $this->price + ($this->price * $this->tax);
    }
}

$product = new Product("Laptop", 25000);

echo "Product: " . $product->getFinalPrice();

// Test Operators:
$x = 10;
$y = 20;

$result = ($x >= $y) ? "Greater" : "Smaller";

echo $result;