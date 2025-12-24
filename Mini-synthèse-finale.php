<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    trait HasRole
    {
        public function hasRole($role)
        {
            return in_array($role, $this->roles);
        }
    }

    class User
    {
        use HasRole;

        public string $name;
        public array $roles;

        public function __construct($name, $roles)
        {
            $this->name = $name;
            $this->roles = $roles;
        }
    }

    $users = [
        new User("Ali", ["user"]),
        new User("Sara", ["admin"])
    ];

    foreach ($users as $user) {
        if ($user->hasRole("admin")) {
            echo $user->name . " est admin<br>";
        }
    }

    ?>
</body>

</html>