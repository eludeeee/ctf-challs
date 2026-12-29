<?php

function h($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function normalize_term($term)
{
    $term = trim((string)$term);
    if ($term === '') {
        return '';
    }
    $term = str_replace(' ', '', $term);
    $term = preg_replace('/union/i', '', $term);
    $term = str_replace(array(';', '--'), '', $term);
    return $term;
}
