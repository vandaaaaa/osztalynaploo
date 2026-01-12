<?php

class Student
{
    private $firstname;
    private $lastname;
    private $gender;
    private $class;
    private $grades = [];

    public function __construct($firstname, $lastname, $gender, $class, $subjects)
    {
        $this->firstname = $firstname;
        $this->gender = $gender;
        $this->lastname = $lastname;
        $this->class = $class;

        $this->generateGrades($subjects);
    }
    private function generateGrades($subjects)
    {
        foreach ($subjects as $subject) {
            $this->grades[$subject] = [];

            $num = rand(0, 5);
            for ($i = 0; $i < $num; $i++) {
                $this->grades[$subject][] = rand(1, 5);
            }
        }
    }
    public function getFullName()
    {
        return $this->lastname . ' ' . $this->firstname;
    }

    public function getGender()
    {
        return $this->gender;
    }

    public function getGrades()
    {
        return $this->grades;
    }
}
