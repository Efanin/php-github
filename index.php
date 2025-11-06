<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
    
    <?php
    function show_dir($dir, $current,$tab){
        foreach($dir as $el){
            if($el == '.' || $el == '..' ) continue;
            if(is_dir(__DIR__ . $current . $el)){
                echo "$tab--$el </br>";
                $curr_dir = scandir(__DIR__ . $current . $el);
                show_dir($curr_dir, "/$current/$el/","$tab----");
                continue;
            }
            $el = __DIR__ . $current . $el;
            echo "
            $tab
            <form method='post'>
            <input value='$el' name='file' type='submit'>
            </form>
            </br>
            ";
        }
    }
    $dir = scandir(__DIR__ . '/files/');
    show_dir($dir, '/files/','');
    ?>
    <iframe src="<?php echo $_POST['file'] ?>"></iframe>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
