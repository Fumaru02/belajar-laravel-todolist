<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TodolistControllerTest extends TestCase
{
    public function testTodolist()
    {
        $this->withSession([
            "user" => "fadilah",
            "todolist" => [
                [
                    "id" => '1',
                    "todo" => "Fadilah",
                ],
                [
                    "id" => '2',
                    "todo" => "Umar",
                ]
            ]
        ])->get("/todolist")->assertSeeText("1")->assertSeeText("Fadilah")->assertSeeText("2")->assertSeeText("Umar");
    }

    public function testAddTodoFailed()
    {
        $this->withSession([
            "user" =>  "fadilah"
        ])->post("/todolist", [])->assertSeeText("Todo is required");
    }

    public function testAddTodoSuccess()
    {
        $this->withSession([
            "user" => "fadilah"
        ])->post('/todolist', ["todo" => "fadilah"])->assertRedirect("/todolist");
    }

    public function testRemoveTodolist()
    {
        $this->withSession([
            "user" => "fadilah",
            "todolist" => [
                [
                    "id" => '1',
                    "todo" => "Fadilah",
                ],
                [
                    "id" => '2',
                    "todo" => "Umar",
                ]
            ]
        ])->post("/todolist/1/delete")->assertRedirect("/todolist");
    }
}
