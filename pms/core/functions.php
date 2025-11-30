<?php
    session_start();
    $usersPath = __DIR__ ."/../data/users.json";
    $productsPath = __DIR__."/../data/products.json";
    $contactsPath = __DIR__."/../data/contacts.json";
    $ordersPath = __DIR__."/../data/orders.json";

    function check_request_method($method) {
        return $_SERVER["REQUEST_METHOD"] == $method;
    }

    function check_post_values($post_values) {
        foreach($post_values as $value) {

            if(!isset($_POST[$value])) {

                return false;
            }
        }

        return true;
    }

    function check_session_exists($session){
        return isset($_SESSION[$session]);
    }

    function input_sanitize($input){
        return trim(htmlspecialchars(htmlentities($input)));
    }

    function get_user($email) {
        global $usersPath;

        $users = file_exists($usersPath)? json_decode(file_get_contents($usersPath), true) : [];

            foreach($users as $user) {

                if($user['email'] == $email) {

                    return $user;
                }
            }

        return null;
    }

    function check_email_exists($email) {
        return is_null(get_user($email)) ? false: true;
    }

    function set_message($content, $type) {
        $message = [
            "message"=> $content,
            "type"=> $type
        ];

        $_SESSION["message"] = $message;
    }

    function show_message(){
        if(isset($_SESSION["message"])) {

            $message = $_SESSION["message"]['message'];
            $type = $_SESSION['message']['type'];

            echo "<div class='alert alert-$type'>$message</div>";

            unset($_SESSION['message']);
        }
    }

    function user_json_add($user){
        global $usersPath;

        $users = file_exists($usersPath)? json_decode(file_get_contents($usersPath), true): [];   
        $users[] = $user;

        file_put_contents($usersPath, json_encode($users, JSON_PRETTY_PRINT));
    }

    function user_session_add($user){
        $_SESSION['user'] = $user;
    }

    function user_register($name, $email, $phone, $password){
        global $usersPath;
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $users = file_exists($usersPath)? json_decode(file_get_contents($usersPath), true) : [];

        $user = [
            'name'=> $name,
            'email'=> $email,
            'phone'=> $phone,
            'password'=> $hashed_password
        ];

        user_json_add($user);
        user_session_add($user);
    }

    function user_login($email){
        $user = get_user($email);

        user_session_add($user);
    }

    function user_logout(){
        unset($_SESSION['user']);
    }

    function get_products() {
        global $productsPath;

        $products = file_exists($productsPath)? json_decode(file_get_contents($productsPath), true) : [];

        return $products;
    }

    function get_product($id){
        $products = get_products();

        foreach($products as $product){
            if($product['product-id'] == $id){

                return $product;
            }
        }

        return null;
    }

    function get_cart(){
        if(check_session_exists('cart')){

            return $_SESSION['cart'];
        }
        return null;
    }


    function add_to_cart($id, $quantity){
        $cart = get_cart();

        $product = get_product($id);

        if($product['sale']){

            $price = $product['price_after_discount'];
        }
        else{

            $price = $product['price'];
        }

        $total = $quantity * $price;

        $name = $product['name'];
        $currency = $product['currency'];

        $cartItem = [
            "product-id"=> $id,
            "name"=> $name,
            "price"=> $price,
            "quantity"=> $quantity,
        ];

        if(!is_null($cart)){

            $cart['total'] += $total;

            $cart['quantity'] += $quantity;

            $cartItems = $cart['cartItems'];

            $in_cart = false;

            foreach($cartItems as &$item){

                if($item['product-id'] == $id){

                    $item['quantity'] += $cartItem['quantity'];

                    $in_cart = true;

                    break;
                }
            }

            if(!$in_cart){

                $cartItems[] = $cartItem;
            }

            $cart['cartItems'] = $cartItems;
        }
        else{

            $cart = [
                'total'=> $total,
                'currency'=> $currency,
                'quantity'=> $quantity,
                'cartItems'=> [$cartItem]
            ];
        }

        $_SESSION['cart'] = $cart;
    }

    function get_cart_quantity(){

        $cart = get_cart();

        if(is_null($cart)){
            return 0;
        }

        return $cart['quantity'];
    }

    function remove_from_cart($id){
        $cart = get_cart();

        if(!is_null($cart)){
            $items = $cart['cartItems'];
            
            foreach($items as $key => $item) {

                if($item['product-id'] == $id) {

                    $quantity = $item['quantity'];
                    $price = $item['price'];
                    unset($items[$key]);
                    break;
                }
            }

            $items = array_values($items);

            $cart['cartItems'] = $items;

            $cart['quantity'] -= $quantity;
            $cart['total'] -= ($price * $quantity);

            if($cart['quantity'] == 0){
                unset($_SESSION['cart']);
            }

            else{
                $_SESSION['cart'] = $cart;
            }
        }

    }

    function contact_json_add($contact){
        global $contactsPath;

        $contacts = file_exists($contactsPath)? json_decode(file_get_contents($contactsPath), true): [];   
        
        $id = 0;
        
        if(!is_null($contacts)){
            $ids = array_column($contacts,'contact-id');

            $id = max($ids) + 1;
        }

        $contact['contact-id'] = $id;
        
        $contacts[] = $contact;

        file_put_contents($contactsPath, json_encode($contacts, JSON_PRETTY_PRINT));
    }

    function contact_create($name, $email, $message){
        $contact = [
            'name'=> $name,
            'email'=> $email,
            'message'=> $message
        ];

        contact_json_add($contact);
    }

    function get_contacts(){
        global $contactsPath;

        $contacts = file_exists($contactsPath)? json_decode(file_get_contents($contactsPath), true) : [];

        if($contacts == []){
            return false;
        }

        return $contacts;
    }

    function remove_from_contacts($id){
        global $contactsPath;

        $contacts = file_exists($contactsPath)? json_decode(file_get_contents($contactsPath), true): [];

        $found = false;
        
        foreach($contacts as $key => $contact){

            if($contact['contact-id'] == $id){

                unset($contacts[$key]);
                array_values($contacts);

                $found = true;
                break;
            }
        }

        if($found){
            file_put_contents($contactsPath, json_encode($contacts, JSON_PRETTY_PRINT));
        }
    }

    function cart_quantity_change($id, $newQuantity){
        $cart = get_cart();

        if(!is_null($cart)){
             $items = $cart['cartItems'];

             $itemKey = -1;
            
            foreach($items as $key => $item) {

                if($item['product-id'] == $id) {

                    $quantity = $item['quantity'];
                    $price = $item['price'];
                    $itemKey = $key;
                    break;
                }
            }

            if($itemKey != -1){
                $items[$itemKey]['quantity'] = $newQuantity;
            }

            $cart['cartItems'] = $items;

            $cart['quantity'] += ($newQuantity - $quantity);

            $cart['total'] += ($price) * ($newQuantity - $quantity);

            $_SESSION['cart'] = $cart;
        }
    }

    function order_json_add($order){
        global $ordersPath;

        $orders = file_exists($ordersPath)? json_decode(file_get_contents($ordersPath), true): [];   
        
        $id = 0;
        
        if($orders){
            $ids = array_column($orders,'order-id');

            $id = max($ids) + 1;
        }

        $order['order-id'] = $id;
        $order['status'] = 'pending';
        
        $orders[] = $order;

        file_put_contents($ordersPath, json_encode($orders, JSON_PRETTY_PRINT));
    }

    function order_create($name, $email, $address, $phone, $notes, $cart){
        $order = [
            'name'=> $name,
            'email'=> $email,
            'address'=> $address,
            'phone'=> $phone,
            'notes'=> $notes,
            'order-details'=> $cart
        ];

        order_json_add($order);

        unset($_SESSION['cart']);
    }

    function sanitize_array($data){
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = sanitize_array($value);
            } else {
                $data[$key] = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
            }
        }
        return $data;
    }

    function get_orders(){
        global $ordersPath;

        $orders = file_exists($ordersPath)? json_decode(file_get_contents($ordersPath), true) : [];

        if($orders == []){
            return false;
        }

        return $orders;
    }

    function order_accept($id){
        global $ordersPath;

        $orders = file_exists($ordersPath)? json_decode(file_get_contents($ordersPath), true): [];   
        
        if(!is_null($orders)){
            
            foreach($orders as &$order) {

                if($order['order-id'] == $id) {

                    $order['status'] = 'accepted';
                    file_put_contents($ordersPath, json_encode($orders, JSON_PRETTY_PRINT));
                    break;
                }
            }
        }
    }

    function order_cancel($id){
        global $ordersPath;

        $orders = file_exists($ordersPath)? json_decode(file_get_contents($ordersPath), true): [];

        $found = false;
        
        foreach($orders as $key => $order){

            if($order['order-id'] == $id){

                unset($orders[$key]);
                $orders = array_values($orders);

                $found = true;
                break;
            }
        }

        if($found){
            file_put_contents($ordersPath, json_encode($orders, JSON_PRETTY_PRINT));
        }
    }

    function product_create($name, $price, $currency, $description, $discount){
        if($image = image_add()){

            $product = [
                'name'=> $name,
                'price'=> $price,
                'currency'=> $currency,
                'rate'=> 0,
                'description'=>$description,
                'image'=> $image,
                'sale'=> false
            ];

            if($discount > 0){
                $product['sale'] = true;
                $product['discount'] = $discount;
                $product['price_after_discount'] = $price - $discount;
            }

            product_json_add($product);

            return true;
        }

        return false;
    }

    function product_json_add($product){
        global $productsPath;

        $products = file_exists($productsPath)? json_decode(file_get_contents($productsPath), true): [];   
        
        $id = 0;
        
        if($products){
            $ids = array_column($products,'product-id');

            $id = max($ids) + 1;
        }

        $product['product-id'] = $id;
        
        $products[] = $product;

        file_put_contents($productsPath, json_encode($products, JSON_PRETTY_PRINT));
    }

    function image_add(){
        if(!empty($_FILES['image']['name'])){

            $name = basename($_FILES['image']['name']);
            $target = "../assets/images/products/".$name;

            if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
                return $name;
            }
        }

        return false;
    }

    function product_delete($id){
        global $productsPath;

        $products = file_exists($productsPath)? json_decode(file_get_contents($productsPath), true): [];

        $found = false;
        
        foreach($products as $key => $product){

            if($product['product-id'] == $id){

                unset($products[$key]);
                $products = array_values($products);

                $found = true;
                break;
            }
        }

        if($found){
            file_put_contents($productsPath, json_encode($products, JSON_PRETTY_PRINT));
            return true;
        }

        return false;
    }

    function product_edit($id, $name, $price, $currency, $description, $discount){
        global $productsPath;

        $products = file_exists($productsPath)? json_decode(file_get_contents($productsPath), true): [];

        $found = false;
        
        foreach($products as &$product){

            if($product['product-id'] == $id){

                $product['name'] = $name;
                $product['price'] = $price;
                $product['currency'] = $currency;
                $product['description'] = $description;

                if($product['sale']){
                    $product['sale'] = false;
                    unset($product['discount']);
                    unset($product['price_after_discount']);
                }

                if($discount > 0){
                    $product['sale'] = true;
                    $product['discount'] = $discount;
                    $product['price_after_discount'] = $price - $discount;
                }

                $found = true;

                break;
            }
        }

        if($found){

            file_put_contents($productsPath, json_encode($products, JSON_PRETTY_PRINT));
            
            return true;
        }

        return false;
    }
?>