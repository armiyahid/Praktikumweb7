<?php
  $Nama = $_POST['Nama'];
  $Tempat = $_POST['Tempat'];
  $Tanggal = $_POST['Tanggal'];
  $JenisKelamin = $_POST['JenisKelamin'];
  $Agama = $_POST['Agama'];
  $Alamat = $_POST['Alamat'];

  echo "<strong> Nama : </strong>".$Nama. "<br>";
  echo "<strong> Tempat Lahir  : </strong> ".$Tempat. "<br>";
  echo "<strong> Tanggal Lahir : </strong> ".$Tanggal. "<br>";
  echo "<strong> Jenis Kelamin : </strong> ".$JenisKelamin. "<br>";
  echo "<strong> Alamat : </strong> ".$Alamat. "<br>";
  echo "<strong> Hobi : </strong> <br>";

    if (isset($_POST['Hobi1'])){
    echo "-".$Hobi1=$_POST['Hobi1']."<br>";}
    if (isset($_POST['Hobi2'])){
    echo "-".$Hobi2=$_POST['Hobi2']."<br>";}
    if (isset($_POST['Hobi3'])){
    echo "-".$Hobi3=$_POST['Hobi3']."<br>";}
    if (isset($_POST['Hobi4'])){
    echo "-".$Hobi4=$_POST['Hobi4']."<br>";}
 
    $dir_upload = "img/";
    $uploadfile = $dir_upload . $_FILES['file']['name'];

    if (is_uploaded_file($_FILES['file']['tmp_name'])) {

    $kirim = move_uploaded_file($_FILES['file']['tmp_name'], $uploadfile);

    if ($kirim) {
        echo "File berhasil diupload ke server pada folder <b>$uploadfile</b>";
    } else {
        echo "File gagal diupload";
        echo "error : ", $_FILES['file']['error'];
    }

}
?>