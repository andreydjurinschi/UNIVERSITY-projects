<?php
    require 'utils.php';
    /**
     * Creates a new user and adds it to the users.json file.
     *
     * @param string $name The first name of the user.
     * @param string $surname The surname of the user.
     * @param string $password The password of the user.
     * @return array The newly created user.
     */
    function createUser(string $username, string $password) : array{
        $users = decodeFile('data/users.json');
        $user = [
            'username' => $username,
            'password' => $password,
        ];
        $users[] = $user;
        encodeFile('data/users.json', $users);
        return $user;
    }

    /**
     * 
     * Checks the registration form submission.
     *
     * This function checks if the 'username', 'password' are set in the POST request.
     * If all fields are set and not empty, it creates a user.
     * If any of the fields are missing or empty, it returns false.
     *
     * @return bool returns true if the user is successfully registered, false otherwise.
     */
    function checkRegistration() : bool{
        if(isset($_POST['username']) && isset($_POST['password'])){
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);
            if(!empty($username) && !empty($password)){
                $user = createUser($username, $password);
                echo 'Пользователь: ' . $user['username'] . ' успешно зарегистрирован';
                return true;
            }
        }
        else{
            return false;
        }
        echo 'Заполните все поля!';
        return false;
    }
?>