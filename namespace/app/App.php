<?php

namespace App;

include '../models/Model.php';

//karna class table ada juga di classfile App.php
//maka kita harus menggunkan alias untuk menggunaka class table dari
//classfile Model.php
use Models\Table as ModelTable;

class Table
{
    public static function get(){
        echo "App.Table.get() <br>";
    }
}

Table::get();
ModelTable::get();