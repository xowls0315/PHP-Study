<html>
    <body>
        <?php
        $a = 100;
        echo gettype($a);
        echo " ".$a;
        settype($a, 'double');
        echo "<br />";
        echo gettype($a);
        echo " ".$a;
        ?>
    </body>
</html>