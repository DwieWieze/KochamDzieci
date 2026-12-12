<?php
// Usuwa sesję i wraca na stronę główną
session_start();
session_destroy();
header('Location: ../Index/Index.html');
exit;
