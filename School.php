<?php

class School
{
    private $classes = [];

    public function __construct($data)
    {
        foreach ($data['classes'] as $className) {
            $s = new SchoolClass($className);
            $s->generateStudents($data);
            $this->classes[] = $s; 
        }
    }
    public function getClasses()
    {
        return $this->classes;
    }

    public function getClass($name)
    {
        foreach ($this->classes as $class) {
            if ($class->getName() == $name) {
                return $class;
            }
        }
        return null;
    }
}
