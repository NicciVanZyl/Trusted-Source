<?php
/* ============================================================
 *  includes/functions.php  —  SHARED HELPERS
 * ------------------------------------------------------------
 *  Small tools every page reuses: starting the session,
 *  checking who is logged in, guarding admin-only pages,
 *  escaping output (to stop XSS) and redirecting.
 * ============================================================ */

// --- Start the session -------------------------------------
// A "session" is how PHP remembers a user AFTER they log in,
// across every page they visit. It stores data server-side and
// gives the browser a small cookie to identify itself.
// session_start() must run before ANY HTML is sent, so this
// file is included at the very top of every page.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ------------------------------------------------------------
 *  e()  —  ESCAPE OUTPUT  (Cross-Site Scripting / XSS defence)
 * ------------------------------------------------------------
 *  NEVER print raw user text straight into a page. If someone
 *  saved  <script>...</script>  as their username, printing it
 *  as-is would run their code in other users' browsers.
 *  htmlspecialchars() turns < > " & into harmless symbols.
 *  So instead of  echo $row['title'];  we always write
 *  echo e($row['title']);
 * ---------------------------------------------------------- */
function e($text)
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

/* ------------------------------------------------------------
 *  redirect()  —  send the browser to another page and stop.
 *  Used after a successful login, post, like, etc. The exit
 *  is important: it prevents the rest of the script running.
 * ---------------------------------------------------------- */
function redirect($page)
{
    header('Location: ' . $page);
    exit;
}

/* ------------------------------------------------------------
 *  is_logged_in()  —  true if a member id is stored in the
 *  session (i.e. they logged in successfully earlier).
 * ---------------------------------------------------------- */
function is_logged_in()
{
    return isset($_SESSION['userID']);
}

/* ------------------------------------------------------------
 *  is_moderator()  —  true only if the logged-in user's role
 *  is 2 (moderator). We stored role_id in the session at login.
 *  This is what protects the "approve posts" screen.
 * ---------------------------------------------------------- */
function is_moderator()
{
    return is_logged_in() && $_SESSION['role'] == "admin";
}

/* ------------------------------------------------------------
 *  require_login()  —  drop this at the top of any page that
 *  should only work when signed in (posting, liking, etc).
 *  If they're not logged in, bounce them to the login page.
 * ---------------------------------------------------------- */
function require_login()
{
    if (!is_logged_in()) {
        redirect('../index.php');
    }
}

/* ------------------------------------------------------------
 *  require_moderator()  —  same idea, but ALSO requires the
 *  moderator role. Guards the moderation screen server-side so
 *  a citizen can't reach it just by typing the URL.
 * ---------------------------------------------------------- */
function require_moderator()
{
    if (!is_moderator()) {
        redirect('../pages/home.php');
    }
}
