<?php

namespace App\Traits;

trait HandlesModelFields
{


     public function SetsModelFields(object $model, array $data, array $fields)
    {
        
        foreach ($fields as $field) {
            if (isset($data[$field])) {
              
                $model->$field = $data[$field];
            }
        }
    }
}
