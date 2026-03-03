<?php

namespace Tests\Feature;

use App\Services\TodolistService;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class TodolistServiceTest extends TestCase
{
    private todolistService $todolistService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->todolistService = $this->app->make(TodolistService::class);
    }

    public function testTodolistNotNull()
    {
        self::assertNotNull($this->todolistService);
    }

    public function testSaveTodo()
    {
        $this->todolistService->saveTodo("1", "Umar");

        $todolist = Session::get('todolist');
        foreach ($todolist as $value) {
            self::assertEquals("1", $value['id']);
            self::assertEquals("Umar", $value['todo']);
        }
    }

    public function testGetTodolistEmpty()
    {
        self::assertEquals([], $this->todolistService->getTodolist());
    }

    public function testGetTodolistNotEmpty()
    {
        $expected = [
            [
                'id' => '1',
                'todo' => 'Umar',
            ],
            [
                'id' => '2',
                'todo' => 'Fadilah',
            ]

        ];

        $this->todolistService->saveTodo('1', 'Umar');
        $this->todolistService->saveTodo('2', 'Fadilah');

        self::assertEquals($expected, $this->todolistService->getTodolist());
    }

    public function testRemoveTodo()
    {
        $this->todolistService->saveTodo('1', 'Umar');
        $this->todolistService->saveTodo('2', 'Fadilah');

        self::assertEquals(2, sizeof($this->todolistService->getTodolist()));

        $this->todolistService->removeTodo('3');

        self::assertEquals(2, sizeof($this->todolistService->getTodolist()));

        $this->todolistService->removeTodo('1');

        self::assertEquals(1, sizeof($this->todolistService->getTodolist()));


        $this->todolistService->removeTodo('2');

        self::assertEquals(0, sizeof($this->todolistService->getTodolist()));
    }
}
