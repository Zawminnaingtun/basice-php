<?php
// $myfile = fopen("example.txt", "w");
// fwrite($myfile, "Hello, World!\n");
// fwrite($myfile, "Hello, PHP!\n");
// fread($myfile, filesize("example.txt"));
// fclose($myfile);



if(file_exists("example.txt")){
    echo "The file exists";
    unlink("example.txt");   //file deletion
    echo "The file has been deleted";
}else{
    echo "The file does not exist";
}