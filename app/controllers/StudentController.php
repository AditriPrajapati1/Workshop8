<?php

require __DIR__.'/../models/Student.php';
require __DIR__.'/../../vendor/autoload.php';

use Jenssegers\Blade\Blade;

class StudentController {

    private Student $student;
    private Blade $blade;

    public function __construct(Blade $blade){
        require __DIR__.'/../../db.php';
        $this->student = new Student($pdo);
        $this->blade = $blade;
    }

    // READ
    public function index(){
        $students = $this->student->all();
        echo $this->blade->render('students.index', compact('students'));
    }

    // SHOW CREATE FORM
    public function create(){
        echo $this->blade->render('students.create');
    }

    // STORE
    public function store(){
        $this->student->create(
            $_POST['name'],
            $_POST['email'],
            $_POST['course']
        );
        header("Location: index.php");
        exit;
    }

    // SHOW EDIT FORM
    public function edit($id){
        $student = $this->student->find($id);
        echo $this->blade->render('students.edit', compact('student'));
    }

    // UPDATE
    public function update($id){
        $this->student->update(
            $id,
            $_POST['name'],
            $_POST['email'],
            $_POST['course']
        );
        header("Location: index.php");
        exit;
    }

    // DELETE
    public function delete($id){
        $this->student->delete($id);
        header("Location: index.php");
        exit;
    }
}
