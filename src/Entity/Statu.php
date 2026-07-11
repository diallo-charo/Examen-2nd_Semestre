<?php
namespace APP\Entity;
enum Statu : string  {
    case ACCECPTER = "ACCEPTER";
    case ATTENTE = "ATTENTE";
    case REFUSER = "REFUSER";
}