<?php
namespace APP\Service;

use APP\Entity\Users;
use APP\Repository\UserRepository;

final class UserService{
    private function __construct()
    {
        
    }

    public static function getUserByEmail(string $email):?Users{
        $users = UserRepository::getInstance();
        return $users->selectUserByEmail($email);
    }

    public static function inscription(Users $user){
        $users = UserRepository::getInstance();
        $users->insert($user);
    }

    public static function ListAllAdherent():?array{
        $users = UserRepository::getInstance();
        $data = $users->selectAllBy("role", "ADHERENT");
        return $data;
    }
}