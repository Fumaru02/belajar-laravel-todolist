<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    public function testLogin()
    {
        $this->get('/login')
            ->assertSeeText('Login');
    }

    public function testLoginSuccesful()
    {
        $this->post('/login', [
            "user" => "fadilah",
            "password" => "umar",
        ])->assertRedirect('/')->assertSessionHas("user", "fadilah");
    }


    public function testLoginvalidationError()
    {
        $this->post("/login", [])->assertSeeText("User or password is required");
    }

    public function testLoginFailed()
    {
        $this->post("/login", [
            "user" => "wrong",
            "password" => "wrong"
        ])->assertSeeText("user or password is wrong");
    }

    public function testLoginPageForMember()
    {
        $this->session(["user" => "fadilah"])->get("/login")->assertRedirect('/');
    }

    public function testLoginForUserAlreadyLogin()
    {
        $this->withSession(['user' => 'fadilah'])->post('/login', [
            'user' => "fadilah",
            'password' => "umar"
        ])->assertRedirect("/");
    }

    public function testLogout()
    {

        $this->withSession(['user' => 'fadilah'])->post(
            '/logout'
        )->assertRedirect("/")->assertSessionMissing("user");
    }

    public function testLogoutGuest()
    {

        $this->post(
            '/logout'
        )->assertRedirect("/");
    }
}
