<?php
class Report
{
    public static function recent($n = 5)
    {
        return DB::all('SELECT id, title, status, owner, created_at FROM reports ORDER BY id DESC LIMIT ' . (int)$n);
    }

    public static function all_reports()
    {
        return DB::all('SELECT id, title, status, owner, created_at FROM reports ORDER BY id ASC');
    }

    public static function by_status($status)
    {
        return DB::all(
            'SELECT id, title, status, owner, created_at FROM reports WHERE status = ? ORDER BY id ASC',
            's',
            $status
        );
    }

    public static function by_id($id)
    {
        $rows = DB::all(
            'SELECT id, title, body, status, owner, created_at FROM reports WHERE id = ?',
            'i',
            (int)$id
        );
        return $rows ? $rows[0] : null;
    }

    public static function search($term)
    {
        $clean = normalize_term($term);
        $sql = "SELECT id, title, status, owner FROM reports WHERE title LIKE '%" . $clean . "%' ORDER BY id ASC";
        return DB::run($sql);
    }
}
