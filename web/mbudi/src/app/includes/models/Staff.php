<?php
class Staff
{
    public static function all()
    {
        return DB::all('SELECT name, role, email FROM staff ORDER BY id ASC');
    }
}
