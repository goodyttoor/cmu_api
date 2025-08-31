<?php
session_start();
session_destroy();
header("location: ".getenv('LOGOUT_URL'));