<?php

class Organism
{
    public $name;
    public function breed($name)
    {
        echo "Halo $name, nama saya adalah $this->name <br>";
    }
}

class Human extends Organism {}

$a = new Organism();
$a->name = "Alfaya";
$a->breed("Wikel");

$vp = new  Human();
$vp->name = "Max";
$v p->breed("Farhan");