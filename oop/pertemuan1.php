<?php

class product
{
    public $name;
    public $price;

    public function info()
    {
        return "Produk: $this->name, Harga: $this->price";
    }
}

$p = new Product();
$p->name = "Laptop";
$p->price = 3500000;
echo $p->info();