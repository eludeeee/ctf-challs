<?php

class DB
{
    private static $link = null;

    public static function link()
    {
        if (self::$link === null) {
            $link = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if (!$link) {
                throw new RuntimeException('portal storage unreachable');
            }
            mysqli_set_charset($link, 'utf8mb4');
            self::$link = $link;
        }
        return self::$link;
    }

    
    public static function all($sql, $types = '')
    {
        $params = array_slice(func_get_args(), 2);
        $stmt = mysqli_prepare(self::link(), $sql);
        if (!$stmt) {
            throw new RuntimeException(mysqli_error(self::link()));
        }
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    
    public static function run($sql)
    {
        $res = mysqli_query(self::link(), $sql);
        if ($res === false) {
            throw new RuntimeException(mysqli_error(self::link()));
        }
        if (!is_object($res)) {
            
            return array();
        }
        $rows = $res->fetch_all(MYSQLI_ASSOC);
        return $rows;
    }
}
