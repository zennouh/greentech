<?php

namespace App;

enum RoleEnum: string
{
    case OWNER = "owner";
    case ADMIN = "admin";
    case CLIENT = "client";
    case EDITOR = "editor";
    case MANAGER = "manager";
}
