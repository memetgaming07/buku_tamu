<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>crud laravel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
  <h1 class="text-center mb-4">Tambah Data Pegawai</h1>

  <div class="container">

    <div class="row justify-content-center">
        <div class="col-8">
        <div class="car">
            <div class="card-body">
                <form action="/insertdata" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                      <label for="exampleInputEmail1" class="form-label">nama</label>
                      <input type="text" name="nama"class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email</label>
                        <input type="text" name="email"class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                      <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">jenis kelamin</label>
                        <select class="form-select"name="jeniskelamin" aria-label="Default select example">
                            <option selected>pilih jenis kelamin</option>
                            <option value="ikhwan">Ikhwan</option>
                            <option value="akhwat">Akhwat</option>
                            <option value="tak ingin memberi tahu">tak ingin memberi tahu</option>
                            <option value="spesial">spesial</option>

                          </select>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">no tlp</label>
                            <input type="number"name="notlp" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">lembaga</label>
                                <input type="text"name="lembaga" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                                </div>

                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">keperluan</label>
                                    <input type="text"name="keperluan" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                                    </div>

                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">masukan foto</label>
                                <input type="file"name="foto" class="form-control">
                                </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </form>
                </div>
            </div>
        </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
