<!doctype html><html><body><form method="post"><input name="str"><button>Submit</button></form><?php
function lengthOwn($s) {
    $n=0;
    while(isset($s[$n]))$n++;
    return $n;
}
function vowels($s) {
    $c=0;
    for($i=0;$i<strlen($s);$i++)if(strpos('aeiou',strtolower($s[$i]))!==false)$c++;
    return $c;
}
if(isset($_POST['str'])) {
    $s=$_POST['str'];
    echo "Length: ".lengthOwn($s)."<br>Vowels: ".vowels($s)."<br>Title: ".ucwords(strtolower($s))."<br>Padding: ".str_pad($s,strlen($s)+2,'*',STR_PAD_BOTH)."<br>Trim: ".ltrim($s)."<br>Reverse: ".strrev($s);
}
?>
</body></html>