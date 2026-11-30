<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php

    require_once "functions.php";

        //Exercise 1

        $categories = ["Laptops", "Phones", "Accessories", "Audio"];
        echo implode(", ", $categories);
        foreach ($categories as $category) {
           echo $category . "<br>";
        }

        //Exercise 2

        $product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];

    // echo $product["name"];

    foreach($product as $productkey => $productvalue){
        echo "{$productkey} : {$productvalue} <br>";
    }


        //Exercise 3

    $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
     ["id"=>103, "name"=>"Wired Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>104, "name"=>"USB-A Cable", "category"=>"Accessories", "price"=>750, "stock"=>29],
     ["id"=>105, "name"=>"Micro USB Cable", "category"=>"Accessories", "price"=>150, "stock"=>55]
];

    foreach($products as $i){
        foreach ($i as $key => $value) {
            echo "{$key} : {$value} <br>";
        }
    } 
    
    //Exercise 4

    $filteredproducts = array_filter($products, fn ($value) =>$value["price"]>500 );
    print_r($filteredproducts);


    $filteredstock = array_filter($products, fn ($value) => $value["stock"]<10 );
    print_r($filteredstock);

    //Exercise 5
    $mappedarray = array_map(fn ($value) =>$value["name"], $products);
    print_r($mappedarray);

     //Exercise 6
    $reducedProduct = array_reduce($products, fn ($sum, $value) => $sum +($value["price"]*$value["stock"]), 0);
    echo $reducedProduct  ." <br>";

     //Exercise 8
    $reversed = array_reverse($products);
    print_r($reversed);


foreach ($products as $product) {
    echo $product["name"] . " : " . formatPrice($product["price"]) . "<br>";
}

    $under1000 = getProductsUnderPrice($products, 1000);

    foreach ($under1000 as $product) {
        echo "Name: " . $product["name"] . "<br>";
        echo "Price: " . formatPrice($product["price"]) . "<br>";
        echo "Stock: " . $product["stock"] . "<br><br>";
    }


    ?>
</body>
</html>
