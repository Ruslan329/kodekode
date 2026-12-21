<?php

namespace classes;


class TestClass extends DB{
    
  public $db;

 
  public function add($data){
    return json_encode($data);       
  }  
}