<?php
/* ============================================================
 *  logout.php  —  END THE SESSION
 * ------------------------------------------------------------
 *  Logging out just means forgetting the session data. We wipe
 *  it and destroy the session, then send them back to the feed.
 * ============================================================ */

require_once 'functions.php';  // this also calls session_start()

$_SESSION = [];        // empty every stored value
session_destroy();     // throw the session away entirely

redirect('../index.php'); // back to the public feed, now logged out
