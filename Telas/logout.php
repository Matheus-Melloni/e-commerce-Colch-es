<?php
session_start();
session_unset();
session_destroy();

header("Location: loginCliente.php");
?>
<script>
    window.location.href = "loginCliente.php";
</script>