<?php
class Company {
    public $name;
    public $location;
    public $tot_employees;
    public static $avg_salary = 1500;
    public static $total=0;

    public function __construct($name, $location, $tot_employees)
    {
        $this->name = $name;
        $this->location = $location;
        $this->tot_employees = $tot_employees;
    }

    public function checkGreater($number, $number2){
        if ($number > $number2) {
            return true;
        }
        return false;
    }

    public function checkEmployees($num = 0) {
        if ($this->checkGreater($this->tot_employees, $num)) {
            echo "L’ufficio $this->name con sede in $this->location ha ben $this->tot_employees dipendenti \n";
        } else{
            echo "L’ufficio $this->name con sede in $this->location non ha dipendenti \n";
        }
    }

    public function annualCost($month =12){
        $cost = $this->tot_employees * (self::$avg_salary * $month);
        echo "$this->name \n";
        echo "Il costo annuale è ".$cost." euro \n";
        return $cost;
    }

    public function calculateTotalAmount($month =12){
        return self::$total += $this->annualCost($month);
    }

    public static function printTotal() {
        echo "la spesa totale è di ". self::$total ."\n";
    }

}


$company1 = new Company('Aulab', 'Italia', 50);
$company2 = new Company('Ferrari', 'Italia', 5000);
$company3 = new Company('yamaha', 'giappone', 1000);
$company4 = new Company('Juventus', 'Italia', 2000);
$company5 = new Company('fiat', 'Italia', 5000);



$company2->checkEmployees();
$company2->calculateTotalAmount();

$company1->calculateTotalAmount();
Company::printTotal();

