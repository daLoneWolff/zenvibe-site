<?php
namespace App\Models;
class User extends \Illuminate\Foundation\Auth\User {
 protected $fillable=['name','email','password'];
 protected $hidden=['password','remember_token'];
}
