<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Latihan 1</title>
</head>
<body>

  <form enctype="multipart/form-data" action="simpanform.php" method="POST">
  Nama            : <input type="text" name="Nama"> <br><br>
  Tempat Lahir    : <input type="text" name="Tempat"> <br><br>
  Tanggal Lahir   : <input type="date" name="Tanggal"> <br><br>
  Jenis Kelamin   : <input type="radio" name="JenisKelamin" value="Laki-laki"> Laki-laki <input type="radio" name="JenisKelamin" value = "Perempuan"> Perempuan <br><br>
  Agama           : <select name="Agama" id="">
    <option value="Islam">Islam</option>
    <option value="Kristen">Kristen</option>
    <option value="Budha">Budha</option>
    <option value="Kongguchu">Kongguchu</option>
    <option value="Hindu">Hindu</option>
  </select> <br><br>
  Alamat          : <textarea name="Alamat" id=""></textarea> <br><br>
  Hobi            : <br>
  <input type="checkbox" name="Hobi1" id="" value="Berenang"> Berenang <br>
  <input type="checkbox" name="Hobi2" id="" value="Berlari"> Berlari <br>
  <input type="checkbox" name="Hobi3" id="" value="Memancing"> Memancing <br>
  <input type="checkbox" name="Hobi4" id="" value="Lainnya"> Lainnya <br><br>
  Masukkan Foto : <input type="file" name="file"> <br><br>
  <input type="submit" value="Kirim">
  </form>
  
</body>
</html>