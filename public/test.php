<?php
$path = 'C:\\xampp\\htdocs\\recipe-site\\writable\\session';
echo 'Session path: ' . $path . '<br>';
echo 'Directory exists: ' . (is_dir($path) ? 'YES' : 'NO') . '<br>';
echo 'Is writable: ' . (is_writable($path) ? 'YES' : 'NO') . '<br>';
echo 'PHP running as: ' . get_current_user() . '<br>';