<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background-color: black;
            color: white;
        }
    </style>
</head>
<body >
    <?php
        $nom = "Mohamed";
        $age = 20;
        $statut = true;

        echo "Nom : $nom, Age : $age, Activf : " . ($statut? "oui" : "non") . "<br>";
   
        if( $age >= 18){
            echo "Majeur<br>";
        } else {
            echo "Mineur<br>";
        }

        $role = "admin";

        switch ($role) {
            case "admin":
                echo "Administrateur";
                break;
            case "user":
                echo "Utilisateur";
                break;
            default:
                echo "Invité";
        }

        echo "<br>";
        $prenoms = ["Ali", "Sara", "Omar"];

        foreach ($prenoms as $index => $prenom) {
            echo ($index + 1) . " - " . $prenom . "<br>";
        }
        echo "<br>";

        $phrase = "Mohamed ELGarouani";
        echo strlen($phrase);
        echo "<br>";
        echo strtoupper($phrase);
        echo "<br>";
        $parts = explode(" ", $phrase);
        echo "Prénom : $parts[0], Nom : $parts[1]";

        echo "<br>";

        $notes = [15, 16, 10, 19, 9];

        $sum = 0;
        $c = 0;
        foreach($notes as $note){
            $sum += $note;
            $c += 1;
        }
        $avg = $sum / $c ;
        echo $avg . "<br>";

        foreach($notes as $note){
            if  ($note >= 10){
                echo $note . "<br>";
            }
        }
        echo "<br>";

        $user = [
            'id' => 1,
            'name' => 'Sara',
            'email' => 'sara@mail.com',
            'roles' => ['admin', 'editor']
        ];
        
        echo $user['name'] . "<br>";
        echo $user['email'] . "<br>";


        if ( in_array('admin', $user['roles']) ){
            echo "Utilisateur admin<br>";
        }

        $user['roles'][] = 'user';

        
        echo "<pre>";
        print_r($user);
        echo "</pre>";

        function isAdult(int $age): bool{
            return $age > 18;
        }

        if(isAdult(20)){
            echo "Adult" . "<br>";
        }

        $ages = [18, 21, 9, 45, 33];

        $majeurs = array_filter($ages, fn($age) => $age >= 18 );
        
        foreach($majeurs as $majeur){
            echo $majeur . "<br>";
        }

        class User{
            public string $name;
            public string $email;

            public function __construct($name, $email){
                $this->name = $name;
                $this->email = $email;
            }

            public function display(){
                echo $this->name . " - " . $this->email . "<br>";
            }
        }
        
        $user1 = new User("Mohamed", "elgarouani@gmail.com");
        $user2 = new User("sara", "sara@gmail.com");

        $user1->display();
        $user2->display();

        /*class User{
            private string $email;

            public function setEmail(){
                if (strpos($email, '@') !== false){
                    $this->email = $email;
                }
            }
            public function getEmail(){
                return $this->email;
            }
        }*/

        class Admin extends User{
            public function isSuperAdmin(): bool{
                return true;
            }
        }

        trait Timestampable {
            public function createdAt(){
                return date('Y-m-d H:i:s');
            }
        }
        class User {
            Use Timestampable;
        }
        class Admin extends User {
            Use Timestampable;
        }

    ?>
</body>
</html>