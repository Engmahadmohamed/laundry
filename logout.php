<?php
// Logout: deletes the session, the session cookie and the "remember me" cookie.
require_once 'includes/functions.php';

end_session(true);
redirect('login.php?logout=1');
