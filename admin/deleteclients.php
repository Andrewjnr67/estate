<?php

require_once 'connect.php';
$id = $_GET['adminid']; 
$stmt2 = $DB_con->prepare("DELETE from tenants WHERE id=$id");
                                $stmt2->execute();
                                ?>
                                <script>
                                alert(" User has been sucessfully deleted ");
                                location.replace("viewclients.php");
                                </script>
                                <?php
                                ?>
                                