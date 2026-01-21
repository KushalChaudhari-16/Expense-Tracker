<?php
session_start();
if(($_SESSION['E_T_userlogged']==true) and isset(($_SESSION['E_T_email'])))
{

}
else{
header("Location:login.php");
}

class User {
    private static $userid;

    private static function getid() {
        return self::$userid;
    }

    private static function setid($newid) {
        self::$userid = $newid;
    }

    public static function getUserid() {
        return self::getid();
    }

    public static function setUserid($conn, $email) {
        $query = "select userid from users where email='$email'";
        if ($result = $conn->query($query)) {
            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                self::setid($row['userid']);
            } else {
                header("Location: error.php");
            }
        }
    }
}
User::setUserid($conn,$_SESSION['E_T_email']);
$userid=User::getUserid();


?>