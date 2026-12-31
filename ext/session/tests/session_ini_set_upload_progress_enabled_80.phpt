--TEST--
ini_set() for session.use_trans_sid and session.lazy_write is not allowed when session.upload_progress.enabled is On
--SKIPIF--
<?php include('skipif.inc'); ?>
--INI--
session.upload_progress.enabled=1
session.use_trans_sid=0
session.lazy_write=1
--FILE--
<?php
/* PHP 8.0 has dedicated INI handlers for these settings, which later
 * branches route through OnUpdateSessionBool. */
foreach (["session.use_trans_sid" => "1", "session.lazy_write" => "0"] as $name => $value) {
    try {
        var_dump(ini_set($name, $value));
    } catch (\Throwable $e) {
        echo get_class($e), ": ", $e->getMessage(), "\n";
    }
    var_dump(ini_get($name));
}
?>
--EXPECT--
Error: Session ini settings cannot be changed at runtime when session.upload_progress.enabled is On
string(1) "0"
Error: Session ini settings cannot be changed at runtime when session.upload_progress.enabled is On
string(1) "1"
