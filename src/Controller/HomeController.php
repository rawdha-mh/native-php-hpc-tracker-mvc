<?php
namespace App\Controller;
use App\Core\View;
use App\Core\Auth;
final class HomeController {
    public function index(): string {
        return View::render('home', ['loggedIn' => Auth::check()]);
    }
}
