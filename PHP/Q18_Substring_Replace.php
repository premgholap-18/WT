<!doctype html><html><body><form method="post">Main string <input name="big"><br>Small string <input name="small"><br>Position <input name="pos" type="number"><br>Length <input name="len" type="number"><br><button>Submit</button></form><?php
if(isset($_POST['big'],$_POST['small'])) {
    $b=$_POST['big'];
    $s=$_POST['small'];
    $p=(int)$_POST['pos'];
    $l=(int)$_POST['len'];
    echo "Delete: ".substr_replace($b,'',$p,$l)."<br>Insert: ".substr_replace($b,$s,$p,0)."<br>Replace: ".substr_replace($b,$s,$p,$l)."<br>Replace after position: ".substr_replace($b,$s,$p);
}
?>
</body></html>