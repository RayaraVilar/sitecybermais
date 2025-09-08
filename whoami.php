<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
header('Content-Type: text/plain; charset=utf-8');
var_dump($_SESSION);