<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(): void
    {
        $tasks = Task::all();
        $this->view('tasks', ['tasks' => $tasks]);
    }

    public function store(): void
    {
        $title = trim($_POST['title'] ?? '');
        if ($title !== '') {
            Task::create(htmlspecialchars($title, ENT_QUOTES, 'UTF-8'));
        }
        $this->redirect('/');
    }

    public function toggle(): void
    {
        if (!empty($_POST['id'])) {
            Task::toggle((int)$_POST['id']);
        }
        $this->redirect('/');
    }

    public function delete(): void
    {
        if (!empty($_POST['id'])) {
            Task::delete((int)$_POST['id']);
        }
        $this->redirect('/');
    }
}