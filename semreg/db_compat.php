<?php
/* PHP 8 database helpers backed by mysqli. */
if (!isset($GLOBALS['semreg_db_error'])) {
    $GLOBALS['semreg_db_error'] = '';
}

function db_connect($host = null, $user = null, $password = null)
{
    global $db_host, $db_user, $db_pass;
    if ($host === null) {
        if (isset($GLOBALS['semreg_db_connection']) && $GLOBALS['semreg_db_connection'] instanceof mysqli) {
            return $GLOBALS['semreg_db_connection'];
        }
        $host = isset($db_host) ? $db_host : 'localhost';
        $user = isset($db_user) ? $db_user : '';
        $password = isset($db_pass) ? $db_pass : '';
    }

    if (!extension_loaded('mysqli')) {
        $GLOBALS['semreg_db_error'] = 'The PHP mysqli extension is required.';
        return false;
    }

    mysqli_report(MYSQLI_REPORT_OFF);
    $connection = @new mysqli($host, $user, $password);
    if ($connection->connect_errno) {
        $GLOBALS['semreg_db_error'] = $connection->connect_error;
        return false;
    }
    $connection->set_charset('latin1');
    $GLOBALS['semreg_db_connection'] = $connection;
    $GLOBALS['semreg_db_error'] = '';
    return $connection;
}

function db_select_db($database, $connection = null)
{
    $connection = db_connection($connection);
    if (!$connection) return false;
    $ok = $connection->select_db($database);
    if (!$ok) $GLOBALS['semreg_db_error'] = $connection->error;
    return $ok;
}

function db_query($sql, $connection = null)
{
    $connection = db_connection($connection);
    if (!$connection) return false;
    $result = $connection->query($sql);
    if ($result === false) $GLOBALS['semreg_db_error'] = $connection->error;
    return $result;
}

function db_real_escape_string($value, $connection = null)
{
    $connection = db_connection($connection);
    if (!$connection) return addslashes((string)$value);
    return $connection->real_escape_string((string)$value);
}

function db_fetch_row($result)
{
    return ($result instanceof mysqli_result) ? $result->fetch_row() : false;
}

function db_fetch_array($result)
{
    return ($result instanceof mysqli_result) ? $result->fetch_array(MYSQLI_BOTH) : false;
}

function db_num_rows($result)
{
    return ($result instanceof mysqli_result) ? $result->num_rows : 0;
}

function db_error($connection = null)
{
    $connection = db_connection($connection);
    if ($connection && $connection->error !== '') return $connection->error;
    return isset($GLOBALS['semreg_db_error']) ? $GLOBALS['semreg_db_error'] : '';
}

function db_close($connection = null)
{
    $connection = db_connection($connection);
    if (!$connection) return false;
    $ok = $connection->close();
    if (isset($GLOBALS['semreg_db_connection']) && $GLOBALS['semreg_db_connection'] === $connection) {
        $GLOBALS['semreg_db_connection'] = null;
    }
    return $ok;
}

function db_connection($connection = null)
{
    if ($connection instanceof mysqli) return $connection;
    return isset($GLOBALS['semreg_db_connection']) && $GLOBALS['semreg_db_connection'] instanceof mysqli
        ? $GLOBALS['semreg_db_connection']
        : false;
}

function db_bind_params($statement, &$values)
{
    if (!$statement) return false;
    $parameters = array(str_repeat('s', count($values)));
    foreach (array_keys($values) as $key) $parameters[] = &$values[$key];
    return call_user_func_array(array($statement, 'bind_param'), $parameters);
}

function db_affected_rows($connection = null)
{
    $connection = db_connection($connection);
    return $connection ? $connection->affected_rows : 0;
}
