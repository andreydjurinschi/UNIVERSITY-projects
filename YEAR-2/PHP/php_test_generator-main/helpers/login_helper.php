<?php 
    require_once 'utils.php';
    /**
     * Logs in a user by checking the provided username and password in stored user data
     *
     * @param string $username The username provided by the user
     * @param string $password The password provided by the user
     *
     * @return void
     */
    function logIn(string $username, string $password) : void{
        $users = decodeFile('data/users.json');
        if(isset($_POST['username']) && isset($_POST['password'])){
            $username = $_POST['username'];
            $password = $_POST['password'];
            foreach($users as $user){
                if($user['username'] == $username && $user['password'] == $password){
                    header('Location: test.php');
                    exit;
                }
            }
        }else{
            echo 'Неверный логин или пароль';
        }
    }

    if(isset($_POST['username']) && isset($_POST['password'])){
       logIn($_POST['username'], $_POST['password']);
    }

?>