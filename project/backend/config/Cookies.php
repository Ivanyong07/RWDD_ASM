<?php

// =================================
// * Filename : logout.php
// * Date : 03/12/2026
// * Author : Ivan Yong
// * Description : Logout user
// =================================

session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "httponly" => true, // to avoid js read the cookies e.g. console.log(document.cookie)
    "samesite" => "Lax"

    // Value	Behaviour
    // Strict	Cookies are generally only sent in same-site contexts.
    // Lax	    Allows certain cross-site navigations, such as top-level GET requests.
    // None	    Allows cross-site cookie usage, but requires Secure (HTTPS).
]);

session_start();
