<?php
session_start();

// destroy the session
session_destroy();
header('Location: /blog_project/13_sessions.php');