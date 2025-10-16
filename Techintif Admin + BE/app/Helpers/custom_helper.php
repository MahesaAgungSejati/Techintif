<?php
function usersLogin () {
    $db = \Config\Database::connect();
    return $db->table('users')->where('user_id', session('user_id'))->get()->getRow();
}

function countData($table) {
    $db = \Config\Database::connect();
    return $db->table($table)->countAllResults();
}
?>