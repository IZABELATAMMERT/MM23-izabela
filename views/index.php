<?php

class Box {
    public $height = 0;
    private $width = 0;
    protected $length = 0;

    public static $count = 0;

    public static function cool (){
        var_dump(self::$count);
        var_dump(self::class);
        var_dump(static::class);   
}

    public function __construct($height=0, $width=0, $length=0) {
        self::$count++;
        $this->height = $height;
        $this->width = $width;
        $this->length = $length;
    }

    public function test(){
        var_dump($this->width);
    }

    public function setWidth($width){
        if(is_numeric($width) && $width > 0){
            $this->width = $width;
        } else {
            throw new Exception('width needs to be number and bigger than 0');
        }
    }

    public function volume() {
        return $this->height * $this->width * $this->length;
    }

    public function __toString() {
        return "Im a box!"
    }

    public function __destruct()
    {
        var_dump("Object was destroyed");
    }

    public function --get($name){
        var_dump("Trying to get $name");
        return"Some cool value"

    }

    public function --set($name, $value){
        var_dump("Trying to get $name with value $value");
    }

       public function --callStatic($name, $args){
        var_dump("Trying to call function $name with value $args");
}

   public function --invoke($args){
        var_dump("I was called as fnction with args", $args);
}


class MetalBox extends Box {
    public $material = "Metal";
    public $weighPerUnit =2;

public function test(){
    var_dump($this->lenght);
}

    public function mass(){
        return $this->volume() * $this->weightPerUnit;
    }
}

class Ironbox extends MetalBox {
public $material = "Iron";
public $weighperUnit =3;
}

trait Colorful extends Metalbox {
    public $material = "Iron";
    public $weightPerUnit = 3;
}

class Cat {
    use Colorful, Smelly;
}

trait Colorful {
    public $color;

    public function setColor($color){
        $this->color = $color;
    }
}

trait Smelly {
    public $smell;
}

function makeBox(){
    $box1 = new Box();
    var_dump($Bbox1->potato);
    var_dump($box1->asldlasdlashn);
    $box1->kakajunn =123;
    echo $box1;
}
makeBox();
//unset()
$box1 = 1;
var_dump("End of program");


$box1 = new Box();

echo $box1;
unset($box1);
var_dump("End of program");


Box1::$count = 1;
var_dump(Box ::)

$box1 = new Box();




$metalBox = new MetalBox(10, 20, 40);
var_dump($metalBox);
var_dump($metalBox->volume();)
var_dump($metalBox->mass())





Box1::$count = 1;
var_dump()
$volume = $box1->volume();
var_dump($box1);
var_dump($volume);
var_dump($box1->volume());



Box2::$count = 2;
var_dump($box2);
var_dump($box2->volume());
var_dump($box1);