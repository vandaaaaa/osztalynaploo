<?php

class SchoolClass
{
    private $name;
    private $students = [];

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function generateStudents($data)
    {
        $count = rand(10, 15);

        for ($i = 0; $i < $count; $i++) {

            if (rand(0, 1) == 1) {
                $gender = 'male';
                $firstname = $data['firstnames']['men'][array_rand($data['firstnames']['men'])];
            } else {
                $gender = 'female';
                $firstname = $data['firstnames']['women'][array_rand($data['firstnames']['women'])];
            }

            $lastname = $data['lastnames'][array_rand($data['lastnames'])];

            $this->students[] = new Student(
                $firstname,
                $lastname,
                $gender,
                $this->name,
                $data['subjects']
            );
        }
    }

    public function getStudents()
    {
        return $this->students;
    }

    public function getName()
    {
        return $this->name;
    }
}
